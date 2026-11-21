<?php
// Layout is handled by AdminBaseController via adminView
?>

<div class="container-fluid py-4">
    <!-- Top Page Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="bi bi-cloud-arrow-up text-primary me-2"></i>Database & Storage Backups
            </h1>
            <p class="text-muted small mb-0">Manage automatic database dumps, public upload archives, and disk cleanup.</p>
        </div>
        <div class="btn-toolbar gap-2 mt-3 mt-md-0">
            <a href="<?= route('admin.backups.run') ?>" class="btn btn-sm btn-primary shadow-sm d-flex align-items-center gap-1" id="btnRunManualBackup">
                <i class="bi bi-play-circle-fill"></i>
                <span id="btnRunText">Run Manual Backup</span>
            </a>

            <?php if (($data['totalRecords'] ?? 0) > 0 || ($data['totalFilesOnDisk'] ?? 0) > 0): ?>
                <button type="button" class="btn btn-sm btn-danger shadow-sm d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#deleteAllModal">
                    <i class="bi bi-trash3-fill"></i> Delete All Backups
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Feedback Alerts -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Orphan Files Banner (if unlinked files exist on disk) -->
    <?php if (!empty($data['orphanFilesCount']) && $data['orphanFilesCount'] > 0): ?>
        <div class="alert alert-warning alert-dismissible fade show shadow-sm d-flex justify-content-between align-items-center flex-wrap gap-2" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-disc-fill text-warning fs-5"></i>
                <div>
                    <strong>Unlinked Storage Detected:</strong> Found <strong><?= $data['orphanFilesCount'] ?></strong> orphan backup file(s) on disk consuming <strong><?= $data['orphanDiskUsage'] ?></strong> that are not linked to any database record.
                </div>
            </div>
            <form action="<?= route('admin.backups.cleanOrphans') ?>" method="POST" class="d-inline" onsubmit="return confirm('Clean up all unlinked orphan backup files from server storage?');">
                <?= csrf_token() ?>
                <button type="submit" class="btn btn-sm btn-outline-dark">
                    <i class="bi bi-brush me-1"></i> Clean Up Orphan Files
                </button>
            </form>
        </div>
    <?php endif; ?>

    <!-- Overview Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 bg-white">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 bg-primary bg-opacity-10 p-3 me-3 text-primary">
                        <i class="bi bi-database-fill-check fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Total History Records</div>
                        <div class="h4 mb-0 fw-bold text-dark"><?= number_format($data['totalRecords'] ?? 0) ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 bg-white">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 bg-success bg-opacity-10 p-3 me-3 text-success">
                        <i class="bi bi-hdd-network-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Disk Storage Used</div>
                        <div class="h4 mb-0 fw-bold text-dark">
                            <?= $data['totalDiskUsage'] ?? '0 B' ?>
                            <span class="fs-6 fw-normal text-muted">(<?= number_format($data['totalFilesOnDisk'] ?? 0) ?> files)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-xl-4">
            <div class="card border-0 shadow-sm h-100 bg-white">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 bg-info bg-opacity-10 p-3 me-3 text-info">
                        <i class="bi bi-folder2-open fs-3"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-muted small fw-semibold text-uppercase">Server Storage Path</div>
                        <div class="text-truncate font-monospace small text-dark mt-1" title="public/uploads/backups">
                            <code>public/uploads/backups</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Settings Panel -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-envelope-at text-primary"></i> Automated Email Settings
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= route('admin.backups.settings') ?>" method="POST">
                        <?= csrf_token() ?>
                        <div class="mb-3">
                            <label for="emails" class="form-label fw-semibold small text-muted">Recipient Email Addresses</label>
                            <textarea name="emails" id="emails" class="form-control" rows="4" placeholder="admin@example.com, tech@example.com"><?= implode(', ', $data['emails'] ?? []) ?></textarea>
                            <div class="form-text small">
                                Separate multiple emails with commas. Automatic end-of-day backups will be dispatched to these addresses whenever database changes occur.
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 shadow-sm">
                            <i class="bi bi-save me-1"></i> Save Email Settings
                        </button>
                    </form>
                </div>
            </div>

            <!-- Danger Zone Card -->
            <div class="card border-danger border-opacity-25 shadow-sm">
                <div class="card-header bg-danger bg-opacity-10 py-3 border-bottom border-danger border-opacity-25">
                    <h5 class="card-title mb-0 fw-bold text-danger d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-octagon-fill"></i> Cleanup Options
                    </h5>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">
                        Need to free up server disk space or reset your backup history? You can purge all backup files and records at once.
                    </p>
                    <button type="button" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#deleteAllModal">
                        <i class="bi bi-trash3-fill"></i> Delete All Backup Files & History
                    </button>
                </div>
            </div>
        </div>

        <!-- History & Table Panel -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="card-title mb-0 fw-bold text-dark">Backup History</h5>
                        <span class="badge bg-secondary rounded-pill"><?= number_format($data['totalRecords'] ?? 0) ?></span>
                    </div>

                    <!-- Bulk Actions Bar -->
                    <div class="d-flex align-items-center gap-2" id="bulkActionsBar">
                        <button type="button" class="btn btn-sm btn-outline-danger d-none d-flex align-items-center gap-1" id="btnBulkDelete" onclick="submitBulkDelete()">
                            <i class="bi bi-trash"></i> Delete Selected (<span id="selectedCountBadge">0</span>)
                        </button>
                    </div>
                </div>

                <div class="card-body p-0">
                    <form id="bulkDeleteForm" action="<?= route('admin.backups.bulkDelete') ?>" method="POST">
                        <?= csrf_token() ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light border-top-0">
                                    <tr>
                                        <th style="width: 42px;" class="text-center">
                                            <input type="checkbox" class="form-check-input" id="checkAllBackups" title="Select All on This Page">
                                        </th>
                                        <th>Date & Time</th>
                                        <th>Archive Filename</th>
                                        <th>File Size</th>
                                        <th>Status</th>
                                        <th class="text-end pe-3">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($data['backups'])): ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="bi bi-archive fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                                <div class="fw-semibold">No backup archives found</div>
                                                <small class="text-muted">Click "Run Manual Backup" above to generate your first archive.</small>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($data['backups'] as $backup): ?>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" name="ids[]" value="<?= $backup['id'] ?>" class="form-check-input backup-row-check" onchange="updateBulkDeleteState()">
                                                </td>
                                                <td class="text-nowrap small">
                                                    <div class="fw-semibold text-dark"><?= date('M d, Y', strtotime($backup['created_at'])) ?></div>
                                                    <div class="text-muted small"><?= date('h:i A', strtotime($backup['created_at'])) ?></div>
                                                </td>
                                                <td>
                                                    <code class="text-primary small text-break"><?= e($backup['filename']) ?></code>
                                                </td>
                                                <td class="text-nowrap">
                                                    <?php if (!empty($backup['file_exists'])): ?>
                                                        <span class="badge bg-light text-dark border">
                                                            <i class="bi bi-file-earmark-zip text-secondary me-1"></i><?= $backup['file_size'] ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning bg-opacity-25 text-warning-emphasis border border-warning-subtle" title="Physical file removed or missing from disk">
                                                            <i class="bi bi-exclamation-circle me-1"></i>Missing on disk
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($backup['status'] === 'success'): ?>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                            <i class="bi bi-check-circle-fill me-1"></i>Success
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                                            <i class="bi bi-x-circle-fill me-1"></i>Failed
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end pe-3 text-nowrap">
                                                    <div class="btn-group btn-group-sm">
                                                        <?php if ($backup['status'] === 'success' && !empty($backup['file_exists'])): ?>
                                                            <a href="<?= route('admin.backups.download', ['id' => $backup['id']]) ?>" class="btn btn-outline-primary" title="Download ZIP file">
                                                                <i class="bi bi-download"></i>
                                                            </a>
                                                            <a href="<?= route('admin.backups.send', ['id' => $backup['id']]) ?>" class="btn btn-outline-info" title="Send to configured emails" onclick="return confirm('Send this backup archive to the configured email recipients?')">
                                                                <i class="bi bi-envelope"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        
                                                        <button type="button" class="btn btn-outline-danger" title="Delete this backup" onclick="confirmSingleDelete(<?= $backup['id'] ?>, '<?= e($backup['filename']) ?>')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>

                    <!-- Pagination -->
                    <?php if (isset($data['pagination']) && $data['pagination']['last_page'] > 1): ?>
                        <div class="card-footer bg-white border-top py-3">
                            <nav aria-label="Backup pagination">
                                <ul class="pagination pagination-sm justify-content-center mb-0">
                                    <!-- Previous Page Link -->
                                    <li class="page-item <?= ($data['pagination']['current_page'] <= 1) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?page=<?= max(1, $data['pagination']['current_page'] - 1) ?>">
                                            <i class="bi bi-chevron-left"></i>
                                        </a>
                                    </li>

                                    <?php
                                    $currentPage = $data['pagination']['current_page'];
                                    $lastPage = $data['pagination']['last_page'];
                                    $start = max(1, $currentPage - 2);
                                    $end = min($lastPage, $currentPage + 2);
                                    if ($start > 1) {
                                        echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                                        if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                    }
                                    for ($i = $start; $i <= $end; $i++):
                                    ?>
                                        <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                        </li>
                                    <?php
                                    endfor;
                                    if ($end < $lastPage) {
                                        if ($end < $lastPage - 1) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        echo '<li class="page-item"><a class="page-link" href="?page=' . $lastPage . '">' . $lastPage . '</a></li>';
                                    }
                                    ?>

                                    <!-- Next Page Link -->
                                    <li class="page-item <?= ($data['pagination']['current_page'] >= $lastPage) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?page=<?= min($lastPage, $currentPage + 1) ?>">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Delete All Backups -->
<div class="modal fade" id="deleteAllModal" tabindex="-1" aria-labelledby="deleteAllModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold" id="deleteAllModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Delete All Backup Files?
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= route('admin.backups.deleteAll') ?>" method="POST">
                <?= csrf_token() ?>
                <div class="modal-body p-4">
                    <div class="text-center mb-3 text-danger">
                        <i class="bi bi-trash3-fill" style="font-size: 3rem;"></i>
                    </div>
                    <h6 class="fw-bold text-center text-dark mb-3">Are you sure you want to permanently delete ALL backups?</h6>
                    <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-25 small mb-0">
                        <ul class="mb-0 ps-3">
                            <li>All <strong>.zip backup files</strong> stored on the server disk (<code>public/uploads/backups</code>) will be permanently deleted.</li>
                            <li>All <strong><?= number_format($data['totalRecords'] ?? 0) ?> backup history records</strong> will be purged from the database.</li>
                            <li>This action is <strong>irreversible</strong> and will free up server disk space.</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm shadow-sm d-flex align-items-center gap-1">
                        <i class="bi bi-trash3-fill"></i> Yes, Delete All Backup Files & Records
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Hidden Single Delete Form -->
<form id="singleDeleteForm" action="" method="POST" style="display: none;">
    <?= csrf_token() ?>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkAll = document.getElementById('checkAllBackups');
        const rowChecks = document.querySelectorAll('.backup-row-check');
        const bulkDeleteBtn = document.getElementById('btnBulkDelete');
        const selectedCountBadge = document.getElementById('selectedCountBadge');
        const btnRunManualBackup = document.getElementById('btnRunManualBackup');
        const btnRunText = document.getElementById('btnRunText');

        // Master check/uncheck all
        if (checkAll) {
            checkAll.addEventListener('change', function () {
                rowChecks.forEach(cb => cb.checked = checkAll.checked);
                updateBulkDeleteState();
            });
        }

        // Row checkboxes state handler
        window.updateBulkDeleteState = function () {
            const checkedCount = document.querySelectorAll('.backup-row-check:checked').length;
            if (selectedCountBadge) {
                selectedCountBadge.textContent = checkedCount;
            }

            if (bulkDeleteBtn) {
                if (checkedCount > 0) {
                    bulkDeleteBtn.classList.remove('d-none');
                } else {
                    bulkDeleteBtn.classList.add('d-none');
                }
            }

            if (checkAll) {
                checkAll.checked = (checkedCount === rowChecks.length && rowChecks.length > 0);
                checkAll.indeterminate = (checkedCount > 0 && checkedCount < rowChecks.length);
            }
        };

        // Bulk delete submit with confirmation
        window.submitBulkDelete = function () {
            const checkedCount = document.querySelectorAll('.backup-row-check:checked').length;
            if (checkedCount === 0) return;

            if (confirm(`Are you sure you want to delete ${checkedCount} selected backup file(s) and their database records?`)) {
                document.getElementById('bulkDeleteForm').submit();
            }
        };

        // Single delete confirmation
        window.confirmSingleDelete = function (id, filename) {
            if (confirm(`Are you sure you want to delete backup file "${filename}"?`)) {
                const form = document.getElementById('singleDeleteForm');
                form.action = "<?= rtrim(base_url(), '/') ?>/admin/backups/" + id + "/delete";
                form.submit();
            }
        };

        // Loading state on manual backup button
        if (btnRunManualBackup) {
            btnRunManualBackup.addEventListener('click', function () {
                btnRunManualBackup.classList.add('disabled');
                if (btnRunText) {
                    btnRunText.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Creating Archive...';
                }
            });
        }
    });
</script>
