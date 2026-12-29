<?php

require_once __DIR__ . '/../vendor/autoload.php';

$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        if (strpos($line, '=') !== false) {
            [$name, $value] = explode('=', $line, 2);
            $name = trim($name);
            $value = trim(trim($value), "\"'");
            if (!getenv($name)) {
                putenv("{$name}={$value}");
                $_ENV[$name] = $value;
            }
        }
    }
}

$tsvFile = $argv[1] ?? (__DIR__ . '/../add.md');
if (!file_exists($tsvFile)) {
    fwrite(STDERR, "File not found: {$tsvFile}\n");
    exit(1);
}

$normalizePageUrl = static function (string $url): string {
    $url = trim($url);
    if (preg_match('#^https?://#i', $url)) {
        $url = parse_url($url, PHP_URL_PATH) ?: '/';
    }
    $url = '/' . ltrim($url, '/');
    return $url !== '/' ? rtrim($url, '/') : '/';
};

$normalizeLinkUrl = static function (string $url): string {
    $url = trim($url);
    if (preg_match('#^https?://(?:www\.)?brandstory\.ae(/.*)$#i', $url, $m)) {
        return $m[1];
    }
    return $url;
};

$db = \App\Core\Database::connect();
$db->beginTransaction();

$stmt = $db->prepare("
    INSERT INTO `related_services` (`page_url`, `section_title`, `services_json`, `is_active`)
    VALUES (?, 'Explore Related Services', ?, 1)
    ON DUPLICATE KEY UPDATE
        `section_title` = VALUES(`section_title`),
        `services_json` = VALUES(`services_json`),
        `is_active` = 1
");

$handle = fopen($tsvFile, 'r');
$imported = 0;
$skipped = 0;

while (($line = fgets($handle)) !== false) {
    $line = rtrim($line, "\r\n");
    if ($line === '') {
        continue;
    }

    $cols = explode("\t", $line);
    $rawPageUrl = trim((string)($cols[1] ?? ''));
    if ($rawPageUrl === '' || stripos($rawPageUrl, 'Page URL') === 0 || !preg_match('#^(https?://|/)#i', $rawPageUrl)) {
        $skipped++;
        continue;
    }

    $pageUrl = $normalizePageUrl($rawPageUrl);
    $services = [];
    for ($i = 8; $i <= 18; $i += 2) {
        $title = trim((string)($cols[$i] ?? ''));
        $url = $normalizeLinkUrl((string)($cols[$i + 1] ?? ''));
        if ($title !== '' && $url !== '') {
            $services[] = ['title' => $title, 'url' => $url];
        }
    }

    if (empty($services)) {
        $skipped++;
        continue;
    }

    $stmt->execute([
        $pageUrl,
        json_encode($services, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
    ]);
    $imported++;
}

fclose($handle);
$db->commit();

$totalCount = (int)$db->query("SELECT COUNT(*) FROM `related_services`")->fetchColumn();
echo "Processed rows: {$imported}, Skipped header/empty: {$skipped}, Total rows in related_services: {$totalCount}\n";
