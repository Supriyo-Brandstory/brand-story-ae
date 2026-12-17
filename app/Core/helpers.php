<?php

use App\Core\Route;
use App\Core\Database; // Add Database use

if (!function_exists('base_url')) {
    function base_url($path = '')
    {
        if (preg_match('#^(?:https?:)?//#i', (string)$path)) {
            return $path;
        }
        $cfg = include __DIR__ . '/../../config/config.php';
        $base = rtrim($cfg['base_url'], '/');
        $path = ltrim((string)$path, '/');
        return $base . ($path ? '/' . $path : '');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return '<input type="hidden" name="_token" value="' . $_SESSION['csrf_token'] . '">';
    }
}

if (!function_exists('csrf_token_input')) {
    function csrf_token_input()
    {
        return csrf_token();
    }
}

if (!function_exists('csrf_token_value')) {
    function csrf_token_value()
    {
        return $_SESSION['csrf_token'] ?? '';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify()
    {
        if (empty($_POST['_token']) || $_POST['_token'] !== $_SESSION['csrf_token']) {
            // Token mismatch, handle the error (e.g., redirect, display error message)
            header('HTTP/1.0 403 Forbidden');
            echo 'CSRF token mismatch';
            exit;
        }
    }
}

if (!function_exists('route')) {
    function route($name, $params = [])
    {
        $cfg = include __DIR__ . '/../../config/config.php';
        $base = rtrim($cfg['base_url'], '/');
        $uri = Route::getNamed($name, $params);
        $uri = ltrim($uri, '/');
        if ($uri !== '') {
            $last_segment = basename($uri);
            if (!str_contains($last_segment, '.')) {
                $uri = rtrim($uri, '/') . '/';
            }
        }
        return $base . ($uri !== '' ? '/' . $uri : '/');
    }
}

if (!function_exists('generateUniqueSlug')) {
    function generateUniqueSlug(string $text, object $modelInstance, $excludeId = null): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text), '-'));
        $originalSlug = $slug;
        $counter = 1;

        $tableName = $modelInstance->getTableName();
        $isBlog = ($tableName === 'blogs');

        while (true) {
            $sql = "SELECT COUNT(*) FROM {$tableName} WHERE slug = ?";
            $params = [$slug];

            if ($excludeId) {
                $sql .= " AND id != ?";
                $params[] = $excludeId;
            }

            $inModel = $modelInstance->query($sql, $params)[0]['COUNT(*)'] > 0;
            $inPages = false;

            if ($isBlog) {
                // If creating a blog, also verify it doesn't conflict with custom pages
                $pageModel = new \App\Models\Page();
                $pageCheck = $pageModel->query("SELECT id FROM pages WHERE slug = ? OR slug = ? LIMIT 1", [$slug, 'blogs/' . $slug]);
                $inPages = !empty($pageCheck);
            }

            if (!$inModel && !$inPages) {
                return $slug;
            }

            $slug = $originalSlug . '-' . $counter++;
        }
    }
}

if (!function_exists('handleImageUpload')) {
    function handleImageUpload($file, $folder = 'blog')
    {
        $uploadPath = 'uploads/images/' . $folder . '/';
        $targetDir = __DIR__ . '/../../public/' . $uploadPath;

        // Ensure directory exists
        if (!is_dir($targetDir)) {
            if (!mkdir($targetDir, 0755, true)) {
                error_log("Failed to create directory: " . $targetDir);
                return null;
            }
        }

        // Validate file
        if ($file['error'] !== UPLOAD_ERR_OK) {
            error_log("Upload error code: " . $file['error']);
            return null;
        }

        $fileName = time() . '_' . basename($file['name']);
        $targetFilePath = $targetDir . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');
        if (in_array(strtolower($fileType), $allowTypes)) {
            if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
                return $uploadPath . $fileName;
            } else {
                error_log("Failed to move uploaded file to: " . $targetFilePath);
            }
        } else {
            error_log("Invalid file type attempted: " . $fileType);
        }
        return null;
    }
}

if (!function_exists('getSeoForPage')) {
    function getSeoForPage()
    {
        try {
            $uri = $_SERVER['REQUEST_URI'] ?? '/';
            // Parse URL to remove query strings
            $parsedUrl = parse_url($uri);
            $path = $parsedUrl['path'] ?? '/';

            // Ensure leading slash
            if ($path !== '/' && substr($path, -1) === '/') {
                $path = rtrim($path, '/');
            }
            if (substr($path, 0, 1) !== '/') {
                $path = '/' . $path;
            }

            // Use Seo Model
            $seoModel = new \App\Models\Seo();
            // Since find() works on ID, we use query() for custom where
            $result = $seoModel->query("SELECT * FROM seo WHERE page_url = ? LIMIT 1", [$path]);

            return $result[0] ?? null;
        } catch (Exception $e) {
            return null; // Fail silently on frontend
        }
    }
}
if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('current_url')) {
    function current_url()
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
        return $protocol . $_SERVER['HTTP_HOST'] . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }
}

if (!function_exists('pagination_url')) {
    function pagination_url($page)
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
        $url = $protocol . $_SERVER['HTTP_HOST'] . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        $params = $_GET;
        $params['page'] = $page;
        
        return $url . '?' . http_build_query($params);
    }
}

// Ensure session exists for CSRF
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.gc_maxlifetime', 86400);
    session_set_cookie_params(86400);
    session_start();
}
