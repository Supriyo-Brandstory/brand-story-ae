<?php
/**
 * CLI script to translate English pages (static routes + DB pages) into Arabic
 * and store them in the `pages` table (with lang='ar' and slug='ar/...').
 *
 * Usage:
 *   php scripts/sync_arabic_pages.php --static --fast          (clone all static routes to AR without API)
 *   php scripts/sync_arabic_pages.php --db --fast --limit=5000 (clone all EN DB pages to AR without API)
 *   php scripts/sync_arabic_pages.php --static                 (with translation API)
 *   php scripts/sync_arabic_pages.php --slug=performance-marketing-agency-in-dubai-uae
 */

$root = dirname(__DIR__);
ini_set('memory_limit', '512M');
if (file_exists($root . '/.env')) {
    foreach (file($root . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (strpos($line, '=') !== false) {
            [$n, $v] = explode('=', $line, 2);
            $v = trim(trim($v), "\"'");
            putenv(trim($n) . '=' . $v);
            $_ENV[trim($n)] = $v;
            $_SERVER[trim($n)] = $v;
        }
    }
}

require $root . '/vendor/autoload.php';
require $root . '/app/Core/helpers.php';

use App\Core\Database;
use App\Core\Route;
use App\Models\Page;
use App\Services\ArabicTranslatorService;

$options = getopt('', ['static', 'db', 'limit:', 'slug:', 'force', 'fast']);
$doStatic = isset($options['static']);
$doDb = isset($options['db']);
$onlySlug = isset($options['slug']) ? trim($options['slug'], '/') : null;
$limit = isset($options['limit']) ? (int)$options['limit'] : 100;
$force = isset($options['force']);
$fastMode = isset($options['fast']);

if (!$doStatic && !$doDb && $onlySlug === null) {
    echo "Specify --static, --db [--limit=N], or --slug=SLUG\n";
    exit(1);
}

$pageModel = new Page();
$db = Database::connect();

// Helper to render a view directly without layout and capture $meta
function renderEnglishViewOnly(string $controllerAction, array $params = []): ?array
{
    [$controllerName, $methodName] = explode('@', $controllerAction);
    if ($controllerName !== 'FrontendController') return null;

    $ctrl = new class extends \App\Controllers\FrontendController {
        public ?array $captured = null;
        protected function view($view, $data = [])
        {
            extract($data, EXTR_SKIP);
            $viewPath = __DIR__ . '/../app/Views/' . $view . '.php';
            if (!file_exists($viewPath)) return;
            ob_start();
            include $viewPath;
            $html = ob_get_clean();
            $this->captured = [
                'html' => $html,
                'meta' => $meta ?? [],
            ];
        }
    };

    try {
        $ctrl->$methodName(...$params);
    } catch (\Throwable $e) {
        echo "  [ERR] {$controllerAction}: " . $e->getMessage() . "\n";
        return null;
    }
    return $ctrl->captured;
}

if ($doStatic || $onlySlug !== null) {
    require $root . '/routes/web.php';
    $routes = Route::getRoutes('GET');

    foreach ($routes as $route => $data) {
        if ($route === 'ar' || $route === 'ar/{slug*}' || $route === '{slug*}') continue;
        if (str_contains($route, '{')) continue;
        if (str_starts_with($route, 'admin') || str_starts_with($route, 'api/') || str_contains($route, 'sitemap') || $route === 'robots.txt' || $route === 'clear-cache' || str_starts_with($route, 'old-site') || $route === 'blog' || $route === 'blogs') continue;

        $cleanRoute = trim($route, '/');
        if ($onlySlug !== null && $cleanRoute !== $onlySlug) continue;

        $arSlug = $cleanRoute === '' ? 'ar' : 'ar/' . $cleanRoute;
        $existing = $pageModel->query("SELECT id FROM pages WHERE slug = ? LIMIT 1", [$arSlug]);
        if (!empty($existing) && !$force) {
            echo "[SKIP] /{$arSlug} already exists\n";
            continue;
        }

        $_SERVER['REQUEST_URI'] = '/' . $cleanRoute;
        $captured = renderEnglishViewOnly($data['action']);
        if (!$captured || empty($captured['html'])) {
            echo "[SKIP] /{$cleanRoute} (no view HTML)\n";
            continue;
        }

        $enTitle = $captured['meta']['title'] ?? ucwords(str_replace(['-', '/'], ' ', $cleanRoute ?: 'BrandStory Dubai'));
        $classname = $captured['meta']['classname'] ?? 'dm-agency-dubai';

        echo ($fastMode ? "Cloning" : "Translating") . " /{$cleanRoute} -> /{$arSlug} ... ";
        $arTitle = $fastMode ? $enTitle : ArabicTranslatorService::translateText($enTitle);
        // Strip HTML comments (e.g. commented-out sections/shortcodes) so dynamic_renderer won't expand them
        $cleanHtml = preg_replace('/<!--(?!\s*\?php)[\s\S]*?-->/', '', $captured['html']);
        $arHtml = $fastMode ? rewrite_links_for_arabic($cleanHtml) : ArabicTranslatorService::translateHtmlToArabic($cleanHtml);
        $arHtml = preg_replace('#https?://(?:brandstoryae\.test|www\.brandstory\.ae|brandstory\.ae)/(assets|uploads)/#i', '/$1/', $arHtml);

        $saveData = [
            'title' => $arTitle,
            'slug' => $arSlug,
            'lang' => 'ar',
            'template' => 'blank.php',
            'content' => $arHtml,
            'custom_class' => $classname
        ];
        if (!empty($existing)) {
            $saveData['id'] = $existing[0]['id'];
        }
        $pageModel->save($saveData);
        echo "DONE\n";
    }
}

if ($doDb) {
    $remaining = (int)$limit;
    $lastId = 0;
    $count = 0;
    while ($remaining > 0) {
        $batchSize = min(200, $remaining);
        $rows = $pageModel->query(
            "SELECT * FROM pages WHERE lang = 'en' AND slug NOT LIKE 'ar/%' AND slug != 'ar' AND id > ? ORDER BY id ASC LIMIT " . $batchSize,
            [$lastId]
        );
        if (empty($rows)) break;
        foreach ($rows as $row) {
            $lastId = (int)$row['id'];
            $remaining--;
            $arSlug = 'ar/' . ltrim($row['slug'], '/');
            $existing = $pageModel->query("SELECT id FROM pages WHERE slug = ? LIMIT 1", [$arSlug]);
            if (!empty($existing) && !$force) {
                continue;
            }
            if ($fastMode) {
                $arTitle = $row['title'];
                $cleanDbHtml = preg_replace('/<!--(?!\s*\?php)[\s\S]*?-->/', '', $row['content']);
                $arHtml = rewrite_links_for_arabic($cleanDbHtml);
            } else {
                echo "Translating DB page [{$row['id']}] {$row['slug']} -> {$arSlug} ... ";
                $arTitle = ArabicTranslatorService::translateText($row['title']);
                $cleanDbHtml = preg_replace('/<!--(?!\s*\?php)[\s\S]*?-->/', '', $row['content']);
                $arHtml = ArabicTranslatorService::translateHtmlToArabic($cleanDbHtml);
            }
            $saveData = [
                'title' => $arTitle,
                'slug' => $arSlug,
                'lang' => 'ar',
                'template' => $row['template'] ?: 'blank.php',
                'content' => $arHtml,
                'custom_class' => $row['custom_class'] ?? ''
            ];
            if (!empty($existing)) {
                $saveData['id'] = $existing[0]['id'];
            }
            $pageModel->save($saveData);
            $count++;
            if (!$fastMode) echo "DONE\n";
        }
    }
    echo ($fastMode ? "Cloned" : "Translated") . " {$count} DB pages.\n";
}
