<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\Page;
use App\Models\Sitemap;
use DOMDocument;
use DOMXPath;

class SitemapService
{
    /**
     * Format URL to ensure valid protocol, consistent domain, canonical /blogs/ prefix, and trailing slash.
     */
    public static function formatUrl(string $slugOrUrl): string
    {
        $slugOrUrl = trim($slugOrUrl);
        if (empty($slugOrUrl)) {
            $base = function_exists('base_url') ? base_url('') : '/';
            return rtrim($base, '/') . '/';
        }

        $path = parse_url($slugOrUrl, PHP_URL_PATH) ?? '';
        $cleanPath = trim($path, '/');

        // Standardize any singular blog/ to blogs/
        if (preg_match('#^blog/(.+)$#i', $cleanPath, $m)) {
            $cleanPath = 'blogs/' . $m[1];
        } elseif (strtolower($cleanPath) === 'blog') {
            $cleanPath = 'blogs';
        }

        $url = function_exists('base_url') ? base_url($cleanPath) : '/' . $cleanPath;

        // Only append trailing slash if it is not a file extension like .xml, .pdf, .jpg
        if (empty($cleanPath) || !preg_match('/\.[a-zA-Z0-9]{2,5}$/', $cleanPath)) {
            $url = rtrim($url, '/') . '/';
        }

        return $url;
    }

    /**
     * Pretty print / structure XML with proper indentation and normalize loc trailing slashes.
     */
    public static function formatXml(string $xmlContent): string
    {
        if (empty(trim($xmlContent))) {
            return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n</urlset>\n";
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;

        libxml_use_internal_errors(true);
        if (!@$dom->loadXML(trim($xmlContent))) {
            libxml_clear_errors();
            return $xmlContent;
        }
        libxml_clear_errors();

        // Normalize trailing slashes on all <loc> nodes (except sitemap index sub-sitemaps like .xml)
        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $locNodes = $xpath->query('//s:loc | //loc');
        if ($locNodes) {
            foreach ($locNodes as $loc) {
                $val = trim($loc->nodeValue);
                if (!empty($val)) {
                    $loc->nodeValue = self::formatUrl($val);
                }
            }
        }

        return $dom->saveXML();
    }

    /**
     * Get sitemap XML content for a specific type ('pages' or 'blogs').
     */
    public static function getSitemapContent(string $type = 'pages'): string
    {
        try {
            $sitemapModel = new Sitemap();
            $record = $sitemapModel->getByType($type);
            $content = $record['content'] ?? '';

            if (empty(trim($content))) {
                // If not found in type-specific record, check first record for backward compatibility
                if ($type === 'pages') {
                    $all = $sitemapModel->findAll();
                    if (!empty($all[0]['content']) && empty($all[0]['type'])) {
                        $content = $all[0]['content'];
                    }
                }
            }

            if (empty(trim($content))) {
                return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n</urlset>\n";
            }

            return self::formatXml($content);
        } catch (\Throwable $e) {
            error_log('SitemapService::getSitemapContent error: ' . $e->getMessage());
            return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n</urlset>\n";
        }
    }

    /**
     * Save sitemap XML content for a specific type ('pages' or 'blogs').
     */
    public static function saveSitemapContent(string $type, string $xmlContent): bool
    {
        try {
            $formattedXml = self::formatXml($xmlContent);
            $sitemapModel = new Sitemap();
            return $sitemapModel->saveByType($type, $formattedXml);
        } catch (\Throwable $e) {
            error_log('SitemapService::saveSitemapContent error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate Main Sitemap Index XML connecting page-sitemap.xml and post-sitemap.xml.
     */
    public static function generateIndexXml(): string
    {
        $entries = [
            ['type' => 'pages', 'file' => 'page-sitemap.xml'],
            ['type' => 'blogs', 'file' => 'post-sitemap.xml'],
            ['type' => 'ar_pages', 'file' => 'ar-page-sitemap.xml'],
            ['type' => 'ar_blogs', 'file' => 'ar-post-sitemap.xml'],
        ];
        $today = date('Y-m-d');

        try {
            $sitemapModel = new Sitemap();

            $dom = new DOMDocument('1.0', 'UTF-8');
            $dom->preserveWhiteSpace = false;
            $dom->formatOutput = true;

            $root = $dom->createElementNS('http://www.sitemaps.org/schemas/sitemap/0.9', 'sitemapindex');
            $dom->appendChild($root);

            foreach ($entries as $entry) {
                $record = $sitemapModel->getByType($entry['type']);
                $lastMod = !empty($record['updated_at']) ? date('Y-m-d', strtotime($record['updated_at'])) : $today;
                $url = function_exists('base_url') ? base_url($entry['file']) : '/' . $entry['file'];

                $sitemapNode = $dom->createElement('sitemap');
                $sitemapNode->appendChild($dom->createElement('loc', htmlspecialchars($url, ENT_XML1, 'UTF-8')));
                $sitemapNode->appendChild($dom->createElement('lastmod', $lastMod));
                $root->appendChild($sitemapNode);
            }

            return $dom->saveXML();
        } catch (\Throwable $e) {
            error_log('SitemapService::generateIndexXml error: ' . $e->getMessage());
            $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<sitemapindex xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
            foreach ($entries as $entry) {
                $url = function_exists('base_url') ? base_url($entry['file']) : '/' . $entry['file'];
                $xml .= "  <sitemap>\n    <loc>{$url}</loc>\n    <lastmod>{$today}</lastmod>\n  </sitemap>\n";
            }
            return $xml . "</sitemapindex>\n";
        }
    }

    /**
     * Add or update page URLs in the sitemap XML.
     * Automatically separates blog slugs and page slugs if type is not specified.
     *
     * @param array $slugs Array of page/blog slugs or full URLs
     * @param string|null $type 'pages', 'blogs', or null for auto-detect
     * @param bool $updateExistingLastmod Whether to update lastmod for existing URLs (default true for individual additions)
     * @return bool
     */
    public static function addPages(array $slugs, ?string $type = null, bool $updateExistingLastmod = true): bool
    {
        if (empty($slugs)) {
            return true;
        }

        if ($type === null) {
            $buckets = ['pages' => [], 'blogs' => [], 'ar_pages' => [], 'ar_blogs' => []];

            foreach ($slugs as $slug) {
                $trimmed = trim($slug);
                $pathOnly = trim((string)(parse_url($trimmed, PHP_URL_PATH) ?? $trimmed), '/');
                if (preg_match('#^ar/blogs?(/|$)#i', $pathOnly)) {
                    $buckets['ar_blogs'][] = $slug;
                } elseif ($pathOnly === 'ar' || str_starts_with(strtolower($pathOnly), 'ar/')) {
                    $buckets['ar_pages'][] = $slug;
                } elseif (preg_match('#^blogs?(/|$)#i', $pathOnly)) {
                    $buckets['blogs'][] = $slug;
                } else {
                    $buckets['pages'][] = $slug;
                }
            }

            $success = true;
            foreach ($buckets as $bucketType => $bucketSlugs) {
                if (!empty($bucketSlugs)) {
                    $success = (bool)self::addPagesToType($bucketSlugs, $bucketType, $updateExistingLastmod) && $success;
                }
            }
            return $success;
        }

        return (bool)self::addPagesToType($slugs, $type, $updateExistingLastmod);
    }

    /**
     * Add or update page URLs into a specific sitemap type.
     *
     * @param array $slugs Slugs or URLs to add or sync
     * @param string $type 'pages' or 'blogs'
     * @param bool $updateExistingLastmod If true, update lastmod on existing URLs to today/mapDate. If false, preserve existing lastmod.
     * @param array $urlDateMap Optional map of normalized URL => 'Y-m-d' date from DB
     * @return int Total number of unique URLs in this sitemap XML
     */
    private static function addPagesToType(array $slugs, string $type, bool $updateExistingLastmod = true, array $urlDateMap = [], bool $pruneNotInSlugs = false): int
    {
        try {
            $xmlContent = self::getSitemapContent($type);

            $dom = new DOMDocument('1.0', 'UTF-8');
            $dom->preserveWhiteSpace = false;
            $dom->formatOutput = true;

            libxml_use_internal_errors(true);
            $loaded = @$dom->loadXML($xmlContent);
            libxml_clear_errors();

            if (!$loaded) {
                $dom->loadXML("<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n</urlset>");
            }

            $xpath = new DOMXPath($dom);
            $xpath->registerNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');

            $root = $dom->getElementsByTagName('urlset')->item(0);
            if (!$root) {
                $root = $dom->createElementNS('http://www.sitemaps.org/schemas/sitemap/0.9', 'urlset');
                $dom->appendChild($root);
            }

            $today = date('Y-m-d');
            $priority = ($type === 'blogs') ? '0.8' : '0.8';
            $changefreq = ($type === 'blogs') ? 'weekly' : 'weekly';

            // Index and normalize existing nodes to avoid duplicates
            $allowedUrls = $pruneNotInSlugs ? array_flip(array_map([self::class, 'formatUrl'], array_filter($slugs, fn($s) => !empty(trim((string)$s))))) : [];
            $existingMap = [];
            $nodes = $xpath->query('//s:url | //url');
            if ($nodes) {
                foreach ($nodes as $node) {
                    $locNodes = $xpath->query('s:loc | loc', $node);
                    if ($locNodes && $locNodes->length > 0) {
                        $rawLoc = trim($locNodes->item(0)->nodeValue ?? '');
                        if (!empty($rawLoc)) {
                            $normLoc = self::formatUrl($rawLoc);
                            $locNodes->item(0)->nodeValue = $normLoc;
                            if (isset($existingMap[$normLoc]) || ($pruneNotInSlugs && !isset($allowedUrls[$normLoc]))) {
                                $node->parentNode->removeChild($node);
                            } else {
                                $existingMap[$normLoc] = $node;
                            }
                        }
                    }
                }
            }

            foreach ($slugs as $slug) {
                if (empty(trim($slug))) continue;

                $urlWithSlash = self::formatUrl($slug);

                if (isset($existingMap[$urlWithSlash])) {
                    $urlNode = $existingMap[$urlWithSlash];
                    $lastmodNodes = $xpath->query('s:lastmod | lastmod', $urlNode);
                    $hasExistingLastmod = ($lastmodNodes && $lastmodNodes->length > 0 && !empty(trim($lastmodNodes->item(0)->nodeValue)));

                    if ($updateExistingLastmod) {
                        // Explicit update (e.g. single page/post edited or created)
                        $dateToSet = $urlDateMap[$urlWithSlash] ?? $today;
                        if ($hasExistingLastmod) {
                            $lastmodNodes->item(0)->nodeValue = $dateToSet;
                        } else {
                            $lastmodElem = $dom->createElement('lastmod', $dateToSet);
                            $urlNode->appendChild($lastmodElem);
                        }
                    } else {
                        // General sync: DO NOT overwrite existing lastmod with today's date!
                        // If DB provides a real timestamp, apply the DB timestamp.
                        // If no DB timestamp, keep the existing lastmod.
                        // Only initialize lastmod if the node completely lacks one.
                        if (isset($urlDateMap[$urlWithSlash])) {
                            $dbDate = $urlDateMap[$urlWithSlash];
                            if ($hasExistingLastmod) {
                                $lastmodNodes->item(0)->nodeValue = $dbDate;
                            } else {
                                $lastmodElem = $dom->createElement('lastmod', $dbDate);
                                $urlNode->appendChild($lastmodElem);
                            }
                        } elseif (!$hasExistingLastmod) {
                            $lastmodElem = $dom->createElement('lastmod', $today);
                            $urlNode->appendChild($lastmodElem);
                        }
                    }
                } else {
                    // Create new <url> entry
                    $urlNode = $dom->createElement('url');

                    $locElem = $dom->createElement('loc', htmlspecialchars($urlWithSlash, ENT_XML1, 'UTF-8'));
                    $urlNode->appendChild($locElem);

                    $dateToSet = $urlDateMap[$urlWithSlash] ?? $today;
                    $lastmodElem = $dom->createElement('lastmod', $dateToSet);
                    $urlNode->appendChild($lastmodElem);

                    $changefreqElem = $dom->createElement('changefreq', $changefreq);
                    $urlNode->appendChild($changefreqElem);

                    $priorityElem = $dom->createElement('priority', $priority);
                    $urlNode->appendChild($priorityElem);

                    $root->appendChild($urlNode);
                    $existingMap[$urlWithSlash] = $urlNode;
                }
            }

            self::saveSitemapContent($type, $dom->saveXML());
            return count($existingMap);
        } catch (\Throwable $e) {
            error_log("SitemapService::addPagesToType ({$type}) error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Remove page URLs from the sitemap XML.
     *
     * @param array $slugs Array of page/blog slugs or full URLs
     * @param string|null $type 'pages', 'blogs', or null to remove from matching/both
     * @return bool
     */
    public static function removePages(array $slugs, ?string $type = null): bool
    {
        if (empty($slugs)) {
            return true;
        }

        $types = $type !== null ? [$type] : ['pages', 'blogs', 'ar_pages', 'ar_blogs'];
        $success = true;

        foreach ($types as $t) {
            try {
                $xmlContent = self::getSitemapContent($t);
                $dom = new DOMDocument('1.0', 'UTF-8');
                $dom->preserveWhiteSpace = false;
                $dom->formatOutput = true;

                libxml_use_internal_errors(true);
                $loaded = @$dom->loadXML($xmlContent);
                libxml_clear_errors();

                if (!$loaded) {
                    continue;
                }

                $xpath = new DOMXPath($dom);
                $xpath->registerNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');

                $modified = false;
                foreach ($slugs as $slug) {
                    if (empty(trim($slug))) continue;

                    $urlWithSlash = self::formatUrl($slug);
                    $urlWithoutSlash = rtrim($urlWithSlash, '/');

                    $urlQuery = "//s:url[s:loc=" . self::xpathEscape($urlWithSlash) . " or s:loc=" . self::xpathEscape($urlWithoutSlash) . "] | //url[loc=" . self::xpathEscape($urlWithSlash) . " or loc=" . self::xpathEscape($urlWithoutSlash) . "]";
                    $nodes = $xpath->query($urlQuery);

                    if ($nodes && $nodes->length > 0) {
                        foreach ($nodes as $node) {
                            $node->parentNode->removeChild($node);
                            $modified = true;
                        }
                    }
                }

                if ($modified) {
                    self::saveSitemapContent($t, $dom->saveXML());
                }
            } catch (\Throwable $e) {
                error_log("SitemapService::removePages ({$t}) error: " . $e->getMessage());
                $success = false;
            }
        }

        return $success;
    }

    /**
     * Update an existing page slug in the sitemap in-place without creating duplicates.
     *
     * @param string $oldSlug The previous slug
     * @param string $newSlug The new updated slug
     * @param string|null $type 'pages', 'blogs', or null for auto-detect
     * @return bool
     */
    public static function updatePageSlug(string $oldSlug, string $newSlug, ?string $type = null): bool
    {
        if (empty(trim($oldSlug)) || empty(trim($newSlug))) {
            return false;
        }

        if ($type === null) {
            $isOldBlog = preg_match('#^(/?blogs?)(/|$)#i', trim($oldSlug));
            $isNewBlog = preg_match('#^(/?blogs?)(/|$)#i', trim($newSlug));
            $type = ($isOldBlog || $isNewBlog) ? 'blogs' : 'pages';
        }

        if (trim($oldSlug) === trim($newSlug)) {
            return (bool)self::addPages([$newSlug], $type);
        }

        try {
            $xmlContent = self::getSitemapContent($type);
            $dom = new DOMDocument('1.0', 'UTF-8');
            $dom->preserveWhiteSpace = false;
            $dom->formatOutput = true;

            libxml_use_internal_errors(true);
            $loaded = @$dom->loadXML($xmlContent);
            libxml_clear_errors();

            if (!$loaded) {
                return (bool)self::addPages([$newSlug], $type);
            }

            $xpath = new DOMXPath($dom);
            $xpath->registerNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');

            $oldUrlWithSlash = self::formatUrl($oldSlug);
            $oldUrlWithoutSlash = rtrim($oldUrlWithSlash, '/');
            $newUrlWithSlash = self::formatUrl($newSlug);
            $today = date('Y-m-d');

            // Find existing node with old slug
            $oldQuery = "//s:url[s:loc=" . self::xpathEscape($oldUrlWithSlash) . " or s:loc=" . self::xpathEscape($oldUrlWithoutSlash) . "] | //url[loc=" . self::xpathEscape($oldUrlWithSlash) . " or loc=" . self::xpathEscape($oldUrlWithoutSlash) . "]";
            $oldNodes = $xpath->query($oldQuery);

            if ($oldNodes && $oldNodes->length > 0) {
                $urlNode = $oldNodes->item(0);

                // Update <loc>
                $locNodes = $xpath->query('s:loc | loc', $urlNode);
                if ($locNodes && $locNodes->length > 0) {
                    $locNodes->item(0)->nodeValue = $newUrlWithSlash;
                } else {
                    $locElem = $dom->createElement('loc', htmlspecialchars($newUrlWithSlash, ENT_XML1, 'UTF-8'));
                    $urlNode->appendChild($locElem);
                }

                // Update <lastmod>
                $lastmodNodes = $xpath->query('s:lastmod | lastmod', $urlNode);
                if ($lastmodNodes && $lastmodNodes->length > 0) {
                    $lastmodNodes->item(0)->nodeValue = $today;
                } else {
                    $lastmodElem = $dom->createElement('lastmod', $today);
                    $urlNode->appendChild($lastmodElem);
                }

                // Remove any duplicate old nodes if they existed
                for ($i = 1; $i < $oldNodes->length; $i++) {
                    $extraNode = $oldNodes->item($i);
                    $extraNode->parentNode->removeChild($extraNode);
                }

                return self::saveSitemapContent($type, $dom->saveXML());
            } else {
                // If old node not found, add the new page URL
                return (bool)self::addPages([$newSlug], $type);
            }
        } catch (\Throwable $e) {
            error_log("SitemapService::updatePageSlug error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Sync all dynamic & static pages into the pages sitemap XML.
     *
     * @return int Number of page URLs synced
     */
    public static function syncPagesSitemap(): int
    {
        try {
            $slugs = ['/']; // Home page
            $urlDateMap = [];

            // 1. English dynamic pages from DB (exclude Arabic /ar/... pages)
            try {
                $pageModel = new Page();
                $pages = $pageModel->query("SELECT slug, created_at, updated_at FROM pages WHERE (lang = 'en' OR lang IS NULL) AND slug != 'ar' AND slug NOT LIKE 'ar/%'");
                foreach ($pages as $p) {
                    if (!empty($p['slug'])) {
                        $norm = self::formatUrl($p['slug']);
                        $slugs[] = $norm;
                        $date = !empty($p['updated_at']) ? date('Y-m-d', strtotime($p['updated_at'])) : (!empty($p['created_at']) ? date('Y-m-d', strtotime($p['created_at'])) : null);
                        if ($date) {
                            $urlDateMap[$norm] = $date;
                        }
                    }
                }
            } catch (\Throwable $e) {}

            // 2. Gather English SEO URLs for pages (exclude /ar and /blogs)
            try {
                $seoModel = new \App\Models\Seo();
                $seoUrls = $seoModel->query("SELECT page_url, created_at, updated_at FROM seo");
                foreach ($seoUrls as $row) {
                    $u = trim($row['page_url'] ?? '');
                    $cleanU = trim((string)(parse_url($u, PHP_URL_PATH) ?? $u), '/');
                    if (!empty($u) && !preg_match('#^blogs?(/|$)#i', $cleanU) && $cleanU !== 'ar' && !str_starts_with(strtolower($cleanU), 'ar/')) {
                        $norm = self::formatUrl($u);
                        $slugs[] = $norm;
                        $date = !empty($row['updated_at']) ? date('Y-m-d', strtotime($row['updated_at'])) : (!empty($row['created_at']) ? date('Y-m-d', strtotime($row['created_at'])) : null);
                        if ($date) {
                            if (!isset($urlDateMap[$norm]) || $date > $urlDateMap[$norm]) {
                                $urlDateMap[$norm] = $date;
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {}

            // 3. Existing non-Arabic, non-blog URLs in the current pages sitemap
            try {
                $currentXml = self::getSitemapContent('pages');
                $dom = new DOMDocument();
                libxml_use_internal_errors(true);
                if ($dom->loadXML($currentXml)) {
                    $xpath = new DOMXPath($dom);
                    $xpath->registerNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');
                    $nodes = $xpath->query('//s:loc | //loc');
                    foreach ($nodes as $node) {
                        $val = trim($node->nodeValue ?? '');
                        $cleanVal = trim((string)(parse_url($val, PHP_URL_PATH) ?? ''), '/');
                        if (!empty($val) && !preg_match('#/(blogs?)(/|$)#i', $val) && $cleanVal !== 'ar' && !str_starts_with(strtolower($cleanVal), 'ar/')) {
                            $slugs[] = self::formatUrl($val);
                        }
                    }
                }
                libxml_clear_errors();
            } catch (\Throwable $e) {}

            $slugs = array_values(array_unique($slugs));
            return self::addPagesToType($slugs, 'pages', false, $urlDateMap, true);
        } catch (\Throwable $e) {
            error_log('SitemapService::syncPagesSitemap error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Sync English blog posts into the post sitemap XML using canonical /blogs/ URLs.
     *
     * @return int Number of blog URLs synced
     */
    public static function syncBlogsSitemap(): int
    {
        try {
            $slugs = [self::formatUrl('blogs/')]; // Canonical English blog index page
            $urlDateMap = [];

            // 1. English blogs from database (exclude is_arabic = 1)
            try {
                $blogModel = new Blog();
                $blogs = $blogModel->query("SELECT slug, created_at, updated_at FROM blogs WHERE is_arabic = 0 OR is_arabic IS NULL");
                foreach ($blogs as $b) {
                    if (!empty($b['slug'])) {
                        $norm = self::formatUrl('blogs/' . ltrim($b['slug'], '/'));
                        $slugs[] = $norm;
                        $date = !empty($b['updated_at']) ? date('Y-m-d', strtotime($b['updated_at'])) : (!empty($b['created_at']) ? date('Y-m-d', strtotime($b['created_at'])) : null);
                        if ($date) {
                            $urlDateMap[$norm] = $date;
                        }
                    }
                }
            } catch (\Throwable $e) {}

            // 2. English blog SEO records (exclude Arabic blog slugs)
            try {
                $seoModel = new \App\Models\Seo();
                $seoUrls = $seoModel->query("SELECT page_url, created_at, updated_at FROM seo WHERE page_url LIKE '/blog%' OR page_url LIKE '/blogs%'");
                $arSlugs = [];
                try {
                    $arRows = (new Blog())->query("SELECT slug FROM blogs WHERE is_arabic = 1");
                    $arSlugs = array_flip(array_column($arRows, 'slug'));
                } catch (\Throwable $e) {}
                foreach ($seoUrls as $row) {
                    $u = trim($row['page_url'] ?? '');
                    $clean = trim($u, '/');
                    if (preg_match('#^blogs?/(.+)$#i', $clean, $m) && !isset($arSlugs[$m[1]])) {
                        $norm = self::formatUrl('blogs/' . $m[1]);
                        $slugs[] = $norm;
                        $date = !empty($row['updated_at']) ? date('Y-m-d', strtotime($row['updated_at'])) : (!empty($row['created_at']) ? date('Y-m-d', strtotime($row['created_at'])) : null);
                        if ($date) {
                            if (!isset($urlDateMap[$norm]) || $date > $urlDateMap[$norm]) {
                                $urlDateMap[$norm] = $date;
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {}

            $slugs = array_values(array_unique($slugs));
            return self::addPagesToType($slugs, 'blogs', false, $urlDateMap, true);
        } catch (\Throwable $e) {
            error_log('SitemapService::syncBlogsSitemap error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Sync Arabic pages (/ar/ and /ar/...) into ar_pages sitemap.
     */
    public static function syncArPagesSitemap(): int
    {
        try {
            $slugs = [self::formatUrl('ar/')];
            $urlDateMap = [];

            // 1. Arabic pages from DB
            try {
                $pageModel = new Page();
                $pages = $pageModel->query("SELECT slug, created_at, updated_at FROM pages WHERE lang = 'ar' OR slug = 'ar' OR slug LIKE 'ar/%'");
                foreach ($pages as $p) {
                    if (!empty($p['slug'])) {
                        $clean = trim($p['slug'], '/');
                        if (preg_match('#^ar/blogs?(/|$)#i', $clean)) continue;
                        $norm = self::formatUrl($clean);
                        $slugs[] = $norm;
                        $date = !empty($p['updated_at']) ? date('Y-m-d', strtotime($p['updated_at'])) : (!empty($p['created_at']) ? date('Y-m-d', strtotime($p['created_at'])) : null);
                        if ($date) {
                            $urlDateMap[$norm] = $date;
                        }
                    }
                }
            } catch (\Throwable $e) {}

            // 2. Arabic page SEO URLs
            try {
                $seoModel = new \App\Models\Seo();
                $seoUrls = $seoModel->query("SELECT page_url, created_at, updated_at FROM seo WHERE page_url = '/ar' OR page_url LIKE '/ar/%'");
                foreach ($seoUrls as $row) {
                    $clean = trim($row['page_url'] ?? '', '/');
                    if (preg_match('#^ar/blogs?(/|$)#i', $clean)) continue;
                    $norm = self::formatUrl($clean);
                    $slugs[] = $norm;
                    $date = !empty($row['updated_at']) ? date('Y-m-d', strtotime($row['updated_at'])) : (!empty($row['created_at']) ? date('Y-m-d', strtotime($row['created_at'])) : null);
                    if ($date && (!isset($urlDateMap[$norm]) || $date > $urlDateMap[$norm])) {
                        $urlDateMap[$norm] = $date;
                    }
                }
            } catch (\Throwable $e) {}

            $slugs = array_values(array_unique($slugs));
            return self::addPagesToType($slugs, 'ar_pages', false, $urlDateMap, true);
        } catch (\Throwable $e) {
            error_log('SitemapService::syncArPagesSitemap error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Sync Arabic blog posts (/ar/blogs/...) into ar_blogs sitemap.
     */
    public static function syncArBlogsSitemap(): int
    {
        try {
            $slugs = [self::formatUrl('ar/blogs/')];
            $urlDateMap = [];

            // 1. Arabic blogs from database (is_arabic = 1)
            try {
                $blogModel = new Blog();
                $blogs = $blogModel->query("SELECT slug, created_at, updated_at FROM blogs WHERE is_arabic = 1");
                foreach ($blogs as $b) {
                    if (!empty($b['slug'])) {
                        $norm = self::formatUrl('ar/blogs/' . ltrim($b['slug'], '/'));
                        $slugs[] = $norm;
                        $date = !empty($b['updated_at']) ? date('Y-m-d', strtotime($b['updated_at'])) : (!empty($b['created_at']) ? date('Y-m-d', strtotime($b['created_at'])) : null);
                        if ($date) {
                            $urlDateMap[$norm] = $date;
                        }
                    }
                }
            } catch (\Throwable $e) {}

            // 2. Arabic blog SEO records (/ar/blogs/...)
            try {
                $seoModel = new \App\Models\Seo();
                $seoUrls = $seoModel->query("SELECT page_url, created_at, updated_at FROM seo WHERE page_url LIKE '/ar/blog%'");
                foreach ($seoUrls as $row) {
                    $clean = trim($row['page_url'] ?? '', '/');
                    if (preg_match('#^ar/blogs?/(.+)$#i', $clean, $m)) {
                        $norm = self::formatUrl('ar/blogs/' . $m[1]);
                        $slugs[] = $norm;
                        $date = !empty($row['updated_at']) ? date('Y-m-d', strtotime($row['updated_at'])) : (!empty($row['created_at']) ? date('Y-m-d', strtotime($row['created_at'])) : null);
                        if ($date && (!isset($urlDateMap[$norm]) || $date > $urlDateMap[$norm])) {
                            $urlDateMap[$norm] = $date;
                        }
                    }
                }
            } catch (\Throwable $e) {}

            $slugs = array_values(array_unique($slugs));
            return self::addPagesToType($slugs, 'ar_blogs', false, $urlDateMap, true);
        } catch (\Throwable $e) {
            error_log('SitemapService::syncArBlogsSitemap error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Sync all 4 sitemaps (English Pages, English Posts, Arabic Pages, Arabic Posts).
     *
     * @return int Total number of URLs synced
     */
    public static function syncAllPages(): int
    {
        $pagesCount = self::syncPagesSitemap();
        $blogsCount = self::syncBlogsSitemap();
        $arPagesCount = self::syncArPagesSitemap();
        $arBlogsCount = self::syncArBlogsSitemap();
        return $pagesCount + $blogsCount + $arPagesCount + $arBlogsCount;
    }

    /**
     * Generate canonical link HTML tag for a given slug or URL.
     */
    public static function generateCanonicalTag(string $slugOrUrl): string
    {
        $url = self::formatUrl($slugOrUrl);
        return '<link rel="canonical" href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" />';
    }

    /**
     * Ensure canonical link HTML tag exists and is up to date in custom head tags/scripts.
     */
    public static function syncCanonicalInTags(?string $existingTags, string $slugOrUrl): string
    {
        $canonicalTag = self::generateCanonicalTag($slugOrUrl);
        $tags = trim($existingTags ?? '');

        if (preg_match('/<link\s+[^>]*rel=["\']canonical["\'][^>]*>/is', $tags)) {
            // Replace existing canonical tag
            $tags = preg_replace('/<link\s+[^>]*rel=["\']canonical["\'][^>]*>/is', $canonicalTag, $tags);
        } else {
            // Prepend canonical tag
            $tags = $canonicalTag . ($tags !== '' ? "\n" . $tags : '');
        }

        return $tags;
    }

    /**
     * Helper to escape strings in XPath queries.
     */
    private static function xpathEscape(string $value): string
    {
        if (!str_contains($value, "'")) {
            return "'" . $value . "'";
        }
        if (!str_contains($value, '"')) {
            return '"' . $value . '"';
        }
        return "concat('" . str_replace("'", "', \"'\", '", $value) . "')";
    }
}

