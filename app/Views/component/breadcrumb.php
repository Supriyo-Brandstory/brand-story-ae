<?php
$bcCurrentUrl = $_SERVER['REQUEST_URI'] ?? '/';
$bcCleanPath = trim(parse_url($bcCurrentUrl, PHP_URL_PATH) ?? '', '/');
$bcIsArabic = function_exists('is_arabic_route') && is_arabic_route();
$bcNormPath = $bcIsArabic ? ltrim(preg_replace('#^ar(?:/|$)#', '', $bcCleanPath), '/') : $bcCleanPath;

// Check for Admin-configured Manual Breadcrumb override first
$manualBcRecord = function_exists('getManualBreadcrumbForPage') ? getManualBreadcrumbForPage() : null;
$manualBcItems = null;
if ($manualBcRecord && !empty($manualBcRecord['items_json'])) {
    $decodedManual = json_decode((string)$manualBcRecord['items_json'], true);
    if (is_array($decodedManual) && !empty($decodedManual)) {
        $manualBcItems = $decodedManual;
    }
}

if ($manualBcItems === null) {
    // Exclude Home and Blog pages for automatic breadcrumbs
    $isHomePage = ($bcNormPath === '' || $bcNormPath === 'index.php');
    $isBlogPage = (
        $bcNormPath === 'blog'
        || $bcNormPath === 'blogs'
        || strpos($bcNormPath, 'blog/') === 0
        || strpos($bcNormPath, 'blogs/') === 0
    );

    if ($isHomePage || $isBlogPage) {
        return;
    }
}

$bcSegments = array_values(array_filter(explode('/', $bcNormPath), static fn($s) => $s !== ''));
if ($manualBcItems === null && empty($bcSegments)) {
    return;
}

$bcFormatSegment = static function (string $seg): string {
    $acronyms = [
        'seo'  => 'SEO',
        'ppc'  => 'PPC',
        'ui'   => 'UI',
        'ux'   => 'UX',
        'uae'  => 'UAE',
        'ai'   => 'AI',
        'b2b'  => 'B2B',
        'b2c'  => 'B2C',
        'crm'  => 'CRM',
        'pr'   => 'PR',
        'roi'  => 'ROI',
        'smm'  => 'SMM',
        'orm'  => 'ORM',
        'geo'  => 'GEO',
        'serp' => 'SERP',
    ];
    $words = explode('-', strtolower(rawurldecode($seg)));
    $out = [];
    foreach ($words as $w) {
        if ($w === '') {
            continue;
        }
        $out[] = $acronyms[$w] ?? ucfirst($w);
    }
    return implode(' ', $out);
};

$bcHomeLabel = $bcIsArabic ? 'الرئيسية' : 'Home';
$bcHomeUrl = $bcIsArabic ? '/ar/' : '/';
$bcPrefix = $bcIsArabic ? '/ar/' : '/';

// Menu hierarchy parent trail for single-segment service & location pages
$svcLabel = $bcIsArabic ? 'الخدمات' : 'Services';
$svcUrl   = $bcPrefix . 'services/';

$dmParent = [
    ['label' => $svcLabel, 'url' => $svcUrl],
];
$smParent = [
    ['label' => $svcLabel, 'url' => $svcUrl],
    ['label' => $bcIsArabic ? 'التواصل الاجتماعي' : 'Social Media', 'url' => $bcPrefix . 'social-media-marketing-agency-in-dubai/'],
];
$seoParent = [
    ['label' => $svcLabel, 'url' => $svcUrl],
    ['label' => $bcIsArabic ? 'خدمات تحسين محركات البحث' : 'SEO Services', 'url' => $bcPrefix . 'seo-services-company-in-dubai/'],
];
$brandParent = [
    ['label' => $svcLabel, 'url' => $svcUrl],
    ['label' => $bcIsArabic ? 'خدمات العلامة التجارية' : 'Branding Services', 'url' => $bcPrefix . 'branding-agency-in-dubai/'],
];
$webParent = [
    ['label' => $svcLabel, 'url' => $svcUrl],
    ['label' => $bcIsArabic ? 'تطوير المواقع' : 'Website Development', 'url' => $bcPrefix . 'website-development-company-in-dubai/'],
];
$svcOnlyParent = [
    ['label' => $svcLabel, 'url' => $svcUrl],
];
$locParent = [
    ['label' => $bcIsArabic ? 'المواقع' : 'Locations', 'url' => null],
];

$bcMenuParents = [
    // Digital Marketing
    'performance-marketing-agency-in-dubai-uae' => $dmParent,
    'email-marketing-company-in-dubai'          => $dmParent,
    'pay-per-click-ppc-services-in-dubai'       => $dmParent,
    'video-marketing-agency-dubai'              => $dmParent,
    'influencer-marketing-agency-in-dubai'      => $dmParent,
    'festive-season-marketing-agency-in-dubai'  => $dmParent,
    'digital-marketing-packages-in-dubai'       => $dmParent,

    // Social Media
    'social-media-marketing-agency-in-dubai'    => $svcOnlyParent,
    'facebook-marketing-agency-in-dubai'        => $smParent,
    'instagram-advertising-agency-in-dubai'     => $smParent,
    'twitter-advertising-dubai'                 => $smParent,
    'pinterest-advertising-services-in-dubai'   => $smParent,
    'tiktok-marketing-agency-in-dubai'          => $smParent,
    'instagram-growth-agency-uae'               => $smParent,

    // SEO Services
    'seo-services-company-in-dubai'             => $svcOnlyParent,
    'seo-services-in-dubai'                     => $svcOnlyParent,
    'seo-audit-services-in-dubai'               => $seoParent,
    'technical-seo-dubai'                       => $seoParent,
    'on-page-seo-dubai'                         => $seoParent,
    'off-page-seo-dubai'                        => $seoParent,
    'keyword-research-dubai'                    => $seoParent,
    'local-seo-services-in-dubai'               => $seoParent,
    'ecommerce-seo-services-in-dubai'           => $seoParent,

    // Branding Services
    'branding-agency-in-dubai'                  => $svcOnlyParent,
    'ui-ux-design-company-in-dubai'             => $brandParent,
    'logo-designing-dubai'                      => $brandParent,
    'logo-designing-company-in-dubai'           => $brandParent,
    'creative-advertising-agency-in-dubai'      => $brandParent,

    // Website Development
    'website-development-company-in-dubai'      => $svcOnlyParent,
    'website-design-company-in-dubai'           => $webParent,
    'wordpress-development-company-in-dubai'    => $webParent,
    'magento-website-development-dubai'         => $webParent,
    'drupal-website-development-company-in-dubai' => $webParent,
    'laravel-development-company-in-dubai'      => $webParent,
    'ecommerce-development-company-dubai'       => $webParent,

    // Locations
    'digital-marketing-agency-in-abu-dhabi'     => $locParent,
    'digital-marketing-agency-in-sharjah'       => $locParent,
    'digital-marketing-agency-in-ajman'         => $locParent,
    'digital-marketing-agency-in-fujairah'      => $locParent,
    'digital-marketing-agency-in-ras-al-khaimah' => $locParent,
];

if ($manualBcItems !== null) {
    $bcItems = $manualBcItems;
} else {
    $bcItems = [
        ['label' => $bcHomeLabel, 'url' => $bcHomeUrl],
    ];

    if (count($bcSegments) === 1 && isset($bcMenuParents[$bcNormPath])) {
        foreach ($bcMenuParents[$bcNormPath] as $parentItem) {
            $bcItems[] = $parentItem;
        }
    }

    $accPath = '';
    $bcSegCount = count($bcSegments);
    foreach ($bcSegments as $idx => $seg) {
        $accPath .= ($accPath === '' ? '' : '/') . $seg;
        $isLast = ($idx === $bcSegCount - 1);
        $label = $bcFormatSegment($seg);

        if ($isLast && $bcIsArabic) {
            $candidateTitle = !empty($page['title']) ? trim((string)$page['title']) : trim((string)($meta['title'] ?? ''));
            if ($candidateTitle !== '') {
                $candidateTitle = trim(explode('|', $candidateTitle)[0]);
                if (mb_strlen($candidateTitle) <= 70) {
                    $label = $candidateTitle;
                }
            }
        }

        $bcItems[] = [
            'label' => $label,
            'url'   => $isLast ? null : ($bcPrefix . $accPath . '/'),
        ];
    }
}
?>
<nav class="bs-global-breadcrumb" aria-label="Breadcrumb">
    <div class="container">
        <ol class="bs-global-bc-list" itemscope itemtype="https://schema.org/BreadcrumbList">
            <?php
            $totalItems = count($bcItems);
            foreach ($bcItems as $idx => $item):
                $isLast = ($idx === $totalItems - 1);
                $pos = $idx + 1;
            ?>
                <?php if ($idx > 0): ?>
                    <li class="bs-global-bc-sep" aria-hidden="true"><?= $bcIsArabic ? '‹' : '›' ?></li>
                <?php endif; ?>
                <li class="bs-global-bc-item<?= $isLast ? ' is-active' : '' ?>" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"<?= $isLast ? ' aria-current="page"' : '' ?>>
                    <?php if (!$isLast && !empty($item['url'])): ?>
                        <a href="<?= htmlspecialchars($item['url']) ?>" itemprop="item">
                            <span itemprop="name"><?= htmlspecialchars($item['label']) ?></span>
                        </a>
                    <?php else: ?>
                        <span itemprop="name"><?= htmlspecialchars($item['label']) ?></span>
                    <?php endif; ?>
                    <meta itemprop="position" content="<?= $pos ?>" />
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</nav>

<style>
    .bs-global-breadcrumb {
        background: #0b0714;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
        border-bottom: 1px solid rgba(133, 91, 255, 0.2);
        padding: 10px 0;
        font-size: 13px;
        line-height: 1.4;
    }

    .bs-global-bc-list {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px 8px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .bs-global-bc-item a {
        color: #c4b5fd;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s ease;
    }

    .bs-global-bc-item a:hover {
        color: #ffffff;
        text-decoration: underline;
    }

    .bs-global-bc-sep {
        color: rgba(167, 139, 250, 0.65);
        font-size: 15px;
        line-height: 1;
        user-select: none;
    }

    .bs-global-bc-item.is-active span {
        color: #ffffff;
        font-weight: 600;
    }

    @media (max-width: 575px) {
        .bs-global-breadcrumb {
            padding: 8px 0;
            font-size: 12px;
        }
    }
</style>
