<?php

namespace App\Controllers\Admin;

use App\Models\Backup;
use App\Models\Setting;
use App\Core\BackupService;
use App\Core\Database;

class AdminBackupController extends AdminBaseController
{
    public function index()
    {
        $this->requireAdminAuth();

        $backupModel = new Backup();
        $page = (int)($_GET['page'] ?? 1);
        $perPage = 20;
        $backups = $backupModel->paginate($perPage, $page);

        $backupService = new BackupService();
        $backupDir = $backupService->backupDir;

        // Calculate storage stats from disk
        $totalDiskUsage = 0;
        $diskFiles = [];
        if (is_dir($backupDir)) {
            $files = glob($backupDir . '/*');
            if ($files) {
                foreach ($files as $file) {
                    if (is_file($file)) {
                        $size = filesize($file);
                        $totalDiskUsage += $size;
                        $diskFiles[basename($file)] = $size;
                    }
                }
            }
        }

        // Check file presence and size for paginated items
        if (!empty($backups['data'])) {
            foreach ($backups['data'] as &$backup) {
                $filename = $backup['filename'];
                if (isset($diskFiles[$filename])) {
                    $backup['file_exists'] = true;
                    $backup['file_size'] = $this->formatSizeUnits($diskFiles[$filename]);
                    $backup['file_size_bytes'] = $diskFiles[$filename];
                } else {
                    $backup['file_exists'] = false;
                    $backup['file_size'] = 'Missing';
                    $backup['file_size_bytes'] = 0;
                }
            }
            unset($backup);
        }

        // Check for orphaned files on disk (files on server not linked to DB)
        $db = Database::connect();
        $allDbFilenames = $db->query("SELECT filename FROM backups")->fetchAll(\PDO::FETCH_COLUMN);
        $allDbSet = array_flip($allDbFilenames ?: []);

        $orphanFilesCount = 0;
        $orphanBytes = 0;
        foreach ($diskFiles as $diskFile => $bytes) {
            if (!isset($allDbSet[$diskFile])) {
                $orphanFilesCount++;
                $orphanBytes += $bytes;
            }
        }

        $totalRecords = (int)$db->query("SELECT COUNT(*) FROM backups")->fetchColumn();

        $emailsJson = Setting::get('backup_emails', '[]');
        $emails = json_decode($emailsJson, true);

        return $this->adminView('backups/index', [
            'backups' => $backups['data'] ?? [],
            'pagination' => $backups,
            'emails' => $emails,
            'totalRecords' => $totalRecords,
            'totalFilesOnDisk' => count($diskFiles),
            'totalDiskUsage' => $this->formatSizeUnits($totalDiskUsage),
            'orphanFilesCount' => $orphanFilesCount,
            'orphanDiskUsage' => $this->formatSizeUnits($orphanBytes)
        ]);
    }

    public function storeSettings()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $emailsInput = $_POST['emails'] ?? '';
        $emailsArray = array_filter(array_map('trim', explode(',', $emailsInput)));

        // Validate emails
        $validEmails = [];
        foreach ($emailsArray as $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $validEmails[] = $email;
            }
        }

        Setting::set('backup_emails', json_encode($validEmails));

        $_SESSION['success'] = "Backup email settings saved successfully";
        header('Location: ' . route('admin.backups.index'));
        exit;
    }

    public function runBackup()
    {
        $this->requireAdminAuth();

        $backupService = new BackupService();
        $result = $backupService->run();

        if ($result['status'] === 'success') {
            $_SESSION['success'] = "Backup archive (" . htmlspecialchars($result['filename']) . ") created successfully.";
        } else {
            $_SESSION['error'] = "Backup failed: " . htmlspecialchars($result['message'] ?? 'Unknown error');
        }

        header('Location: ' . route('admin.backups.index'));
        exit;
    }

    public function download($id)
    {
        $this->requireAdminAuth();

        $backupModel = new Backup();
        $backup = $backupModel->find($id);

        if (!$backup) {
            die("Backup record not found");
        }

        $filePath = (new BackupService())->backupDir . '/' . $backup['filename'];

        if (file_exists($filePath)) {
            // Clean output buffer before sending file
            while (ob_get_level()) {
                ob_end_clean();
            }
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . $backup['filename'] . '"');
            header('Content-Length: ' . filesize($filePath));
            header('Pragma: no-cache');
            header('Expires: 0');
            readfile($filePath);
            exit;
        } else {
            $_SESSION['error'] = "Backup file not found on disk: " . htmlspecialchars($backup['filename']);
            header('Location: ' . route('admin.backups.index'));
            exit;
        }
    }

    public function sendEmail($id)
    {
        $this->requireAdminAuth();

        $backupModel = new Backup();
        $backup = $backupModel->find($id);

        if (!$backup) {
            $_SESSION['error'] = "Backup not found";
            header('Location: ' . route('admin.backups.index'));
            exit;
        }

        $backupService = new BackupService();
        $filePath = $backupService->backupDir . '/' . $backup['filename'];

        if (file_exists($filePath)) {
            try {
                $backupService->sendBackupEmail($filePath, $backup['filename']);
                $_SESSION['success'] = "Backup sent to configured email addresses successfully.";
            } catch (\Exception $e) {
                $_SESSION['error'] = "Email sending failed: " . $e->getMessage();
            }
        } else {
            $_SESSION['error'] = "Backup file does not exist on server.";
        }

        header('Location: ' . route('admin.backups.index'));
        exit;
    }

    public function destroy($id)
    {
        $this->requireAdminAuth();
        csrf_verify();

        $backupModel = new Backup();
        $backup = $backupModel->find($id);

        if ($backup) {
            $filePath = (new BackupService())->backupDir . '/' . $backup['filename'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
            $backupModel->delete($id);
            $_SESSION['success'] = "Backup file and record deleted successfully.";
        } else {
            $_SESSION['error'] = "Backup record not found.";
        }

        header('Location: ' . route('admin.backups.index'));
        exit;
    }

    /**
     * Delete all backup files on disk and clear all database history.
     */
    public function deleteAll()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $backupService = new BackupService();
        $backupDir = $backupService->backupDir;
        $deletedFiles = 0;

        // 1. Delete all physical files in backup directory
        if (is_dir($backupDir)) {
            $files = glob($backupDir . '/*');
            if ($files) {
                foreach ($files as $file) {
                    if (is_file($file)) {
                        if (@unlink($file)) {
                            $deletedFiles++;
                        }
                    }
                }
            }
        }

        // 2. Clear all records from backups table
        $db = Database::connect();
        $stmt = $db->query("DELETE FROM backups");
        $deletedRows = $stmt->rowCount();

        $_SESSION['success'] = "All backup files ({$deletedFiles} file(s) removed from disk) and {$deletedRows} history records have been completely deleted.";
        header('Location: ' . route('admin.backups.index'));
        exit;
    }

    /**
     * Bulk delete selected backups by IDs.
     */
    public function bulkDelete()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $ids = $_POST['ids'] ?? [];
        if (!is_array($ids) || empty($ids)) {
            $_SESSION['error'] = "Please select at least one backup to delete.";
            header('Location: ' . route('admin.backups.index'));
            exit;
        }

        $backupModel = new Backup();
        $backupService = new BackupService();
        $backupDir = $backupService->backupDir;
        $deletedFiles = 0;
        $deletedRecords = 0;

        foreach ($ids as $id) {
            $id = (int)$id;
            if ($id <= 0) continue;

            $backup = $backupModel->find($id);
            if ($backup) {
                if (!empty($backup['filename'])) {
                    $filePath = $backupDir . '/' . $backup['filename'];
                    if (file_exists($filePath)) {
                        if (@unlink($filePath)) {
                            $deletedFiles++;
                        }
                    }
                }
                $backupModel->delete($id);
                $deletedRecords++;
            }
        }

        $_SESSION['success'] = "Successfully deleted {$deletedRecords} backup record(s) and {$deletedFiles} physical file(s).";
        header('Location: ' . route('admin.backups.index'));
        exit;
    }

    /**
     * Clean up orphaned backup files from disk that are not registered in the database.
     */
    public function cleanOrphans()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $backupService = new BackupService();
        $backupDir = $backupService->backupDir;

        $db = Database::connect();
        $allDbFilenames = $db->query("SELECT filename FROM backups")->fetchAll(\PDO::FETCH_COLUMN);
        $allDbSet = array_flip($allDbFilenames ?: []);

        $deletedOrphans = 0;
        if (is_dir($backupDir)) {
            $files = glob($backupDir . '/*');
            if ($files) {
                foreach ($files as $file) {
                    if (is_file($file)) {
                        $basename = basename($file);
                        if (!isset($allDbSet[$basename])) {
                            if (@unlink($file)) {
                                $deletedOrphans++;
                            }
                        }
                    }
                }
            }
        }

        $_SESSION['success'] = "Cleaned up {$deletedOrphans} unlinked orphan file(s) from server disk.";
        header('Location: ' . route('admin.backups.index'));
        exit;
    }

    /**
     * Helper to format bytes to human readable string.
     */
    private function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            return $bytes . ' bytes';
        } elseif ($bytes == 1) {
            return '1 byte';
        } else {
            return '0 B';
        }
    }
}
