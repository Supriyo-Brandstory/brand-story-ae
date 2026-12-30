<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$cleanPath = '/' . ltrim($currentPath, '/');

// Check if current page is a Page uploaded/created via Admin Pages (pages table)
$isPageFromPagesTable = !empty($page) && is_array($page);

if (!$isPageFromPagesTable) {
    // Also check if current route or slug matches a record in the pages table
    try {
        $slugToCheck = trim($cleanPath, '/');
        if (!empty($slugToCheck)) {
            $candidates = [
                $slugToCheck,
                '/' . $slugToCheck,
                $slugToCheck . '/',
                '/' . $slugToCheck . '/'
            ];
            if (strpos($slugToCheck, 'blogs/') === 0) {
                $candidates[] = substr($slugToCheck, 6);
            } else {
                $candidates[] = 'blogs/' . $slugToCheck;
            }
            $candidates = array_values(array_unique($candidates));
            $placeholders = implode(',', array_fill(0, count($candidates), '?'));
            $pageModel = new \App\Models\Page();
            $matchedPage = $pageModel->query("SELECT id FROM pages WHERE slug IN ($placeholders) LIMIT 1", $candidates);
            if (!empty($matchedPage)) {
                $isPageFromPagesTable = true;
            }
        }
    } catch (\Throwable $e) {
        // Continue safely if DB check fails
    }
}

// Do not include popup on admin
if (strpos($cleanPath, '/admin') === 0) {
    return;
}

// Normalize /ar prefix so both English and Arabic routes are matched
$normalizedPath = preg_replace('#^/ar(?=/|$)#', '', $cleanPath);
if ($normalizedPath === '') {
    $normalizedPath = '/';
}

// Do not include popup on career, blog, or case-study pages
$noPopupPrefixes = ['/career', '/blog', '/case-study', '/case-studies', '/casestudy'];
foreach ($noPopupPrefixes as $prefix) {
    if (strpos($normalizedPath, $prefix) === 0) {
        return;
    }
}
?>
<div class="custom-contact-popup-overlay" id="customContactPopup" style="display: none;">
    <div class="custom-contact-popup-content">
        <button class="custom-contact-popup-close" id="closeCustomPopup">&times;</button>
        <div class="popup-header text-center">
            <?php $isArPopup = function_exists('is_arabic_route') && is_arabic_route(); ?>
            <h3><?= $isArPopup ? 'احصل على استشارة مجانية' : 'Get a Free Consultation' ?></h3>
        </div>
        <div class="popup-form-wrapper">
            <?php 
            $textrow = 2; 
            include __DIR__ . '/forms/contact-form.php'; 
            ?>
        </div>
    </div>
</div>

<style>
    .custom-contact-popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(5px);
        display: none; 
        justify-content: center;
        align-items: center;
        z-index: 1000000 !important;
        padding: 16px;
    }

    .custom-contact-popup-content {
        background: #fff;
        width: 100%;
        max-width: 600px;
        max-height: 90vh;
        border-radius: 20px;
        position: relative;
        padding: 36px 32px;
        overflow-y: auto;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .custom-contact-popup-close {
        position: absolute;
        top: 16px;
        right: 16px;
        background: #f0f0f0;
        border: none;
        font-size: 26px;
        line-height: 1;
        cursor: pointer;
        color: #333;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        z-index: 10;
    }

    .custom-contact-popup-close:hover {
        background: #855BFF;
        color: #fff;
    }

    .popup-header h3 {
        font-weight: 700;
        margin-bottom: 18px;
        padding-right: 36px;
        padding-left: 36px;
        color: #000 !important;
    }

    @media (max-width: 575px) {
        .custom-contact-popup-overlay {
            padding: 12px;
        }
        .custom-contact-popup-content {
            padding: 26px 18px 22px;
            border-radius: 16px;
            max-height: 88vh;
        }
        .popup-header h3 {
            font-size: 20px;
            margin-bottom: 14px;
        }
        .custom-contact-popup-close {
            top: 12px;
            right: 12px;
            width: 34px;
            height: 34px;
            font-size: 24px;
        }
    }
    .iti {
      color: #000 !important;
}
</style>

<script>
    (function() {
        window.openContactPopup = function() {
            var popup = document.getElementById('customContactPopup');
            if (!popup) return;
            popup.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            // Initialize phone input once popup is visible
            if (typeof window.initPhoneInputs === 'function') {
                window.initPhoneInputs(popup);
            }

            // Ensure current page URL is updated in the popup form
            var pageUrlField = popup.querySelector('input[name="page_url"]');
            if (pageUrlField) {
                pageUrlField.value = window.location.href;
            }
        };

        window.closeContactPopup = function() {
            var popup = document.getElementById('customContactPopup');
            if (!popup) return;
            popup.style.display = 'none';
            document.body.style.overflow = 'auto';
        };

        document.addEventListener('click', function(e) {
            // Close button click
            if (e.target.closest('#closeCustomPopup')) {
                closeContactPopup();
                return;
            }

            // Backdrop click
            var popup = document.getElementById('customContactPopup');
            if (popup && e.target === popup) {
                closeContactPopup();
                return;
            }

            // Trigger on contact CTA buttons (including float CTAs and template buttons)
            var btn = e.target.closest('.uniq-contact-lead-btn, .open-popup-btn, .float-cta, .t5-float-cta, .btn-audit-sm, .t5-btn-primary, .t5-btn-secondary, .btn-primary-lg');
            if (btn) {
                e.preventDefault();
                openContactPopup();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeContactPopup();
        });

        // Scroll-triggered popup (appears after user scrolls down the page)
        <?php 
        $excludedPaths = ['/admin', '/contact', '/thankyou'];
        if (!$isPageFromPagesTable) {
            $excludedPaths[] = '/blogs';
            $excludedPaths[] = '/blog';
        }
        $shouldShowPopup = true;
        foreach ($excludedPaths as $path) {
            if (strpos($cleanPath, $path) === 0) {
                $shouldShowPopup = false;
                break;
            }
        }
        ?>
        <?php if ($shouldShowPopup): ?>
        var scrollTriggered = false;
        function handleScrollPopup() {
            if (scrollTriggered) return;
            var scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
            // Trigger after scrolling down 400px
            if (scrollY >= 400) {
                scrollTriggered = true;
                window.removeEventListener('scroll', handleScrollPopup);
                openContactPopup();
            }
        }
        window.addEventListener('scroll', handleScrollPopup, { passive: true });
        <?php endif; ?>
    })();
</script>
