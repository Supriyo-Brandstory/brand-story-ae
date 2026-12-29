<?php
$rsRecord = function_exists('getRelatedServicesForPage') ? getRelatedServicesForPage() : null;
if (!$rsRecord || empty($rsRecord['services_json'])) {
    return;
}

$rsItems = json_decode((string)$rsRecord['services_json'], true);
if (!is_array($rsItems) || empty($rsItems)) {
    return;
}

$rsIsArabic = function_exists('is_arabic_route') && is_arabic_route();
$rsTitle = trim((string)($rsRecord['section_title'] ?? ''));
if ($rsTitle === '') {
    $rsTitle = $rsIsArabic ? 'استكشف الخدمات ذات الصلة' : 'Explore Related Services';
}
?>
<section class="bs-related-services-section" aria-labelledby="bsRelatedServicesHeading">
    <div class="container">
        <div class="bs-rs-header">
            <h2 id="bsRelatedServicesHeading" class="bs-rs-title"><?= htmlspecialchars($rsTitle) ?></h2>
        </div>
        <div class="bs-rs-grid">
            <?php foreach ($rsItems as $item):
                $label = trim((string)($item['title'] ?? ''));
                $href  = trim((string)($item['url'] ?? ''));
                if ($label === '' || $href === '') {
                    continue;
                }
            ?>
                <a href="<?= htmlspecialchars($href) ?>" class="bs-rs-card">
                    <span class="bs-rs-card-label"><?= htmlspecialchars($label) ?></span>
                    <span class="bs-rs-card-arrow" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 5l7 7-7 7"/>
                        </svg>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
    .bs-related-services-section {
        background: #07040F;
        padding: 54px 0 60px;
        border-top: 1px solid rgba(133, 91, 255, 0.18);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        position: relative;
        z-index: 2;
    }

    .bs-rs-header {
        margin-bottom: 26px;
    }

    .bs-rs-title {
        font-size: clamp(22px, 2.5vw, 30px);
        font-weight: 600;
        color: #ffffff;
        margin: 0;
        line-height: 1.25;
    }

    .bs-rs-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .bs-rs-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 18px 20px;
        border-radius: 12px;
        background: linear-gradient(145deg, rgba(29, 18, 58, 0.85) 0%, rgba(16, 10, 32, 0.92) 100%);
        border: 1px solid rgba(133, 91, 255, 0.25);
        color: #f3f0ff;
        text-decoration: none;
        transition: border-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
    }

    .bs-rs-card:hover {
        border-color: #a855f7;
        background: linear-gradient(145deg, rgba(133, 91, 255, 0.22) 0%, rgba(25, 15, 52, 0.98) 100%);
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(133, 91, 255, 0.2);
    }

    .bs-rs-card-label {
        font-size: 15px;
        font-weight: 500;
        line-height: 1.4;
    }

    .bs-rs-card-arrow {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(133, 91, 255, 0.16);
        color: #c4b5fd;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
    }

    .bs-rs-card:hover .bs-rs-card-arrow {
        background: #855BFF;
        color: #ffffff;
        transform: translateX(3px);
    }

    body.rtl-ar .bs-rs-card:hover .bs-rs-card-arrow {
        transform: translateX(-3px);
    }

    body.rtl-ar .bs-rs-card-arrow svg {
        transform: scaleX(-1);
    }

    @media (max-width: 991px) {
        .bs-rs-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575px) {
        .bs-related-services-section {
            padding: 40px 0 46px;
        }
        .bs-rs-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .bs-rs-card {
            padding: 15px 16px;
        }
    }
</style>
