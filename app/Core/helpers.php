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

if (!function_exists('is_arabic_route')) {
    function is_arabic_route(): bool
    {
        if (!empty($_SERVER['IS_ARABIC_SITE'])) {
            return true;
        }
        $path = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? ''), '/');
        return $path === 'ar' || str_starts_with($path, 'ar/');
    }
}

if (!function_exists('arabic_internal_url')) {
    function arabic_internal_url(string $url): string
    {
        $url = trim($url);
        if ($url === '' || $url[0] === '#' || preg_match('#^(?:javascript:|mailto:|tel:|data:)#i', $url)) {
            return $url;
        }

        $prefixHost = '';
        $pathAndQuery = $url;

        if (preg_match('#^(https?://[^/]+)(/.*)?$#i', $url, $m)) {
            $host = strtolower(parse_url($m[1], PHP_URL_HOST) ?? '');
            $currentHost = strtolower($_SERVER['HTTP_HOST'] ?? 'www.brandstory.ae');
            if ($host !== 'www.brandstory.ae' && $host !== 'brandstory.ae' && $host !== $currentHost) {
                return $url;
            }
            $prefixHost = $m[1];
            $pathAndQuery = $m[2] ?? '/';
        } elseif (str_starts_with($url, '//')) {
            return $url;
        }

        if (!str_starts_with($pathAndQuery, '/')) {
            return $url;
        }

        $clean = ltrim($pathAndQuery, '/');
        $skipPrefixes = ['ar/', 'admin/', 'api/', 'assets/', 'uploads/', 'downloads/', 'clear-cache'];
        if ($clean === 'ar' || $clean === 'admin' || $clean === 'robots.txt' || str_contains($clean, 'sitemap')) {
            return $url;
        }
        foreach ($skipPrefixes as $sp) {
            if (str_starts_with($clean, $sp)) {
                return $url;
            }
        }

        if ($pathAndQuery === '/') {
            return $prefixHost . '/ar/';
        }
        return $prefixHost . '/ar/' . $clean;
    }
}

if (!function_exists('rewrite_links_for_arabic')) {
    function rewrite_links_for_arabic(string $html): string
    {
        return preg_replace_callback(
            '/<a\b([^>]*?)\bhref=(["\'])([^"\']+)\2([^>]*)>/i',
            function ($m) {
                $before = $m[1];
                $quote = $m[2];
                $href = $m[3];
                $after = $m[4];
                if (stripos($before . $after, 'data-no-ar-rewrite') !== false) {
                    return $m[0];
                }
                $newHref = arabic_internal_url($href);
                return '<a' . $before . 'href=' . $quote . $newHref . $quote . $after . '>';
            },
            $html
        );
    }
}

if (!function_exists('switch_lang_url')) {
    function switch_lang_url(string $targetLang = 'ar'): string
    {
        $path = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? ''), '/');
        if ($targetLang === 'ar') {
            if ($path === '' || $path === 'index.php') {
                return '/ar/';
            }
            if ($path === 'ar' || str_starts_with($path, 'ar/')) {
                return '/' . $path . '/';
            }
            return '/ar/' . $path . '/';
        }

        if ($path === 'ar' || $path === '') {
            return '/';
        }
        if (str_starts_with($path, 'ar/')) {
            $en = substr($path, 3);
            return $en === '' ? '/' : '/' . trim($en, '/') . '/';
        }
        return '/' . $path . '/';
    }
}

if (!function_exists('has_arabic_version')) {
    function has_arabic_version(): bool
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        if (is_arabic_route()) {
            return $cached = true;
        }

        $cleanPath = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? ''), '/');
        if ($cleanPath === 'admin' || str_starts_with($cleanPath, 'admin/')) {
            return $cached = false;
        }

        try {
            $db = \App\Core\Database::connect();
            if ($cleanPath === '' || $cleanPath === 'index.php') {
                $stmt = $db->query("SELECT 1 FROM pages WHERE slug IN ('ar', '/ar', 'ar/', '/ar/') LIMIT 1");
                return $cached = (bool)$stmt->fetchColumn();
            }

            if ($cleanPath === 'blogs' || $cleanPath === 'blog') {
                return $cached = true;
            }

            $candidates = [
                'ar/' . $cleanPath,
                '/ar/' . $cleanPath,
                'ar/' . $cleanPath . '/',
                '/ar/' . $cleanPath . '/',
            ];
            $ph = implode(',', array_fill(0, count($candidates), '?'));
            $stmt = $db->prepare("SELECT 1 FROM pages WHERE slug IN ($ph) LIMIT 1");
            $stmt->execute($candidates);
            if ($stmt->fetchColumn()) {
                return $cached = true;
            }

            if (str_starts_with($cleanPath, 'blogs/')) {
                $blogSlug = basename($cleanPath);
                $bStmt = $db->prepare("SELECT 1 FROM blogs WHERE slug = ? AND is_arabic = 1 LIMIT 1");
                $bStmt->execute([$blogSlug]);
                return $cached = (bool)$bStmt->fetchColumn();
            }
        } catch (\Throwable $e) {
            return $cached = false;
        }

        return $cached = false;
    }
}

if (!function_exists('has_english_version')) {
    function has_english_version(): bool
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        if (!is_arabic_route()) {
            return $cached = true;
        }

        $cleanPath = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? ''), '/');
        $enPath = trim(preg_replace('#^ar(?:/|$)#', '', $cleanPath), '/');

        if ($enPath === '' || $enPath === 'blogs' || $enPath === 'blog') {
            return $cached = true;
        }

        try {
            $db = \App\Core\Database::connect();

            if (str_starts_with($enPath, 'blogs/')) {
                $blogSlug = basename($enPath);
                $bStmt = $db->prepare("SELECT 1 FROM blogs WHERE slug = ? AND (is_arabic = 0 OR is_arabic IS NULL) LIMIT 1");
                $bStmt->execute([$blogSlug]);
                if ($bStmt->fetchColumn()) {
                    return $cached = true;
                }
            }

            // Check static English routes
            $routes = Route::getRoutes('GET');
            foreach ($routes as $route => $data) {
                if ($route === 'ar' || $route === 'ar/{slug*}' || $route === '{slug*}') continue;
                if (str_starts_with($route, 'admin') || str_starts_with($route, 'api/') || str_contains($route, 'sitemap') || $route === 'robots.txt' || $route === 'clear-cache') continue;
                $pattern = preg_replace('/\{([^\/]+)\*\}/', '(.+)', $route);
                $pattern = preg_replace('/\{([^\/]+)\}/', '([^/]+)', $pattern);
                if (preg_match('#^' . $pattern . '$#', $enPath)) {
                    // For blog/{path*} or blogs/{path*}, DB check above already verified existence
                    if (!str_starts_with($route, 'blog')) {
                        return $cached = true;
                    }
                }
            }

            // Check English pages table
            $candidates = [
                $enPath,
                '/' . $enPath,
                $enPath . '/',
                '/' . $enPath . '/',
            ];
            $ph = implode(',', array_fill(0, count($candidates), '?'));
            $stmt = $db->prepare("SELECT 1 FROM pages WHERE slug IN ($ph) AND (lang = 'en' OR lang IS NULL) LIMIT 1");
            $stmt->execute($candidates);
            return $cached = (bool)$stmt->fetchColumn();
        } catch (\Throwable $e) {
            return $cached = false;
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
        if (is_arabic_route() && !str_starts_with($uri, 'ar/') && $uri !== 'ar' && !str_starts_with($uri, 'admin') && !str_starts_with($uri, 'api/')) {
            $uri = $uri === '' ? 'ar/' : 'ar/' . $uri;
        }
        return $base . ($uri !== '' ? '/' . $uri : '/');
    }
}

if (!function_exists('generateUniqueSlug')) {
    function generateUniqueSlug(string $text, object $modelInstance, $excludeId = null, ?int $isArabic = null): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text), '-'));
        $originalSlug = $slug;
        $counter = 1;

        $tableName = $modelInstance->getTableName();
        $isBlog = ($tableName === 'blogs');

        while (true) {
            $sql = "SELECT COUNT(*) FROM {$tableName} WHERE slug = ?";
            $params = [$slug];

            if ($isBlog && $isArabic !== null) {
                if ($isArabic === 1) {
                    $sql .= " AND is_arabic = 1";
                } else {
                    $sql .= " AND (is_arabic = 0 OR is_arabic IS NULL)";
                }
            }

            if ($excludeId) {
                $sql .= " AND id != ?";
                $params[] = $excludeId;
            }

            $inModel = $modelInstance->query($sql, $params)[0]['COUNT(*)'] > 0;
            $inPages = false;

            if ($isBlog) {
                // If creating a blog, also verify it doesn't conflict with custom pages in the same language
                $pageModel = new \App\Models\Page();
                if ($isArabic === 1) {
                    $pageCheck = $pageModel->query("SELECT id FROM pages WHERE (slug = ? OR slug = ?) AND lang = 'ar' LIMIT 1", [$slug, 'blogs/' . $slug]);
                } elseif ($isArabic === 0) {
                    $pageCheck = $pageModel->query("SELECT id FROM pages WHERE (slug = ? OR slug = ?) AND (lang = 'en' OR lang IS NULL OR lang = '') LIMIT 1", [$slug, 'blogs/' . $slug]);
                } else {
                    $pageCheck = $pageModel->query("SELECT id FROM pages WHERE slug = ? OR slug = ? LIMIT 1", [$slug, 'blogs/' . $slug]);
                }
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
if (!function_exists('getFooterContentForPage')) {
    function getFooterContentForPage()
    {
        try {
            $uri = $_SERVER['REQUEST_URI'] ?? '/';
            $parsedUrl = parse_url($uri);
            $path = $parsedUrl['path'] ?? '/';

            if ($path !== '/' && substr($path, -1) === '/') {
                $path = rtrim($path, '/');
            }
            if (substr($path, 0, 1) !== '/') {
                $path = '/' . $path;
            }

            $model = new \App\Models\FooterContent();
            $result = $model->query("SELECT * FROM footer_contents WHERE page_url = ? AND is_active = 1 LIMIT 1", [$path]);

            return $result[0] ?? null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
if (!function_exists('getRelatedServicesForPage')) {
    function getRelatedServicesForPage()
    {
        try {
            $uri = $_SERVER['REQUEST_URI'] ?? '/';
            $parsedUrl = parse_url($uri);
            $path = $parsedUrl['path'] ?? '/';

            if ($path !== '/' && substr($path, -1) === '/') {
                $path = rtrim($path, '/');
            }
            if (substr($path, 0, 1) !== '/') {
                $path = '/' . $path;
            }

            $model = new \App\Models\RelatedService();
            $result = $model->query("SELECT * FROM related_services WHERE page_url = ? AND is_active = 1 LIMIT 1", [$path]);

            return $result[0] ?? null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
if (!function_exists('getManualBreadcrumbForPage')) {
    function getManualBreadcrumbForPage()
    {
        try {
            $uri = $_SERVER['REQUEST_URI'] ?? '/';
            $parsedUrl = parse_url($uri);
            $path = $parsedUrl['path'] ?? '/';

            if ($path !== '/' && substr($path, -1) === '/') {
                $path = rtrim($path, '/');
            }
            if (substr($path, 0, 1) !== '/') {
                $path = '/' . $path;
            }

            $model = new \App\Models\Breadcrumb();
            $result = $model->query("SELECT * FROM breadcrumbs WHERE page_url = ? AND is_active = 1 LIMIT 1", [$path]);

            return $result[0] ?? null;
        } catch (\Throwable $e) {
            return null;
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
