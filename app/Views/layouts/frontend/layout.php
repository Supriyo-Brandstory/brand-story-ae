<?php $isArabic = function_exists('is_arabic_route') && is_arabic_route(); ?>
<!DOCTYPE html>
<html lang="<?= $isArabic ? 'ar' : 'en' ?>"<?= $isArabic ? ' dir="rtl"' : '' ?>>
<?php
// Fetch Dynamic SEO Data
$seoData = getSeoForPage();
if ($seoData) {
    if (!empty($seoData['meta_title'])) {
        $meta['title'] = $seoData['meta_title'];
    }
    if (!empty($seoData['meta_description'])) {
        $meta['description'] = $seoData['meta_description'];
    }
}
// Page-specific meta description (overrides the admin SEO value for this URL)
if (trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '', '/') === 'instagram-growth-agency-uae') {
    $meta['description'] = 'BrandStory, an Instagram growth agency in the UAE, grows real GCC followers with viral Reels, verified influencers and ROI tracking. Book a strategy call.';
}
?>

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($meta['title'] ?? 'BrandStoryAE') ?></title>
    <meta name="description" content="<?= htmlspecialchars($meta['description'] ?? '') ?>">
    <link rel="icon" type="image/png" href="https://www.brandstory.ae/assets/images/favicon.png">

    <!-- Preload LCP Image - Moved to Top to eliminate Resource Load Delay -->
    <?php
    $current_url = $_SERVER['REQUEST_URI'] ?? '/';
    $clean_path = trim(parse_url($current_url, PHP_URL_PATH) ?? '', '/');
    $lcp_path = $isArabic ? ltrim(preg_replace('#^ar(?:/|$)#', '', $clean_path), '/') : $clean_path;
    $lcp_image = '';
    $lcp_mobile = '';

    if ($lcp_path === '' || $lcp_path === 'index.php') {
        $lcp_image = base_url('assets/images/email/banner02.webp');
        $lcp_mobile = base_url('assets/images/email/banner02-mobile.webp');
    } elseif (strpos($current_url, 'seo-services-company-in-dubai') !== false) {
        $lcp_image = '/assets/images/seo-lp/dubai/our-capabilities.png';
    } elseif (strpos($current_url, 'social-media-marketing-agency-in-dubai') !== false) {
        $lcp_image = '/assets/images/social-media/social-media-1.webp';
        $lcp_mobile = '/assets/images/social-media/social-media-1.webp';
    } elseif (strpos($current_url, 'branding-agency-in-dubai') !== false) {
        $lcp_image = '/assets/images/branding-agency-in-dubai-new-banner-3.webp';
        $lcp_mobile = '/assets/images/branding-agency-in-dubai-new-banner-mobile-1.webp';
    } elseif (strpos($current_url, 'website-development-company-in-dubai') !== false) {
        $lcp_image = '/assets/images/new-website-design-company-in-dubai/website-dubai.webp';
        $lcp_mobile = '/assets/images/new-website-design-company-in-dubai/bnr-sld-mbl1.jpg';
    } elseif (strpos($current_url, 'website-design-company-in-dubai') !== false) {
        $lcp_image = '/assets/images/web-design-banner.webp';
        $lcp_mobile = '/assets/images/web-design-banner.webp';
    } elseif (strpos($current_url, 'ui-ux-design-company-in-dubai') !== false) {
        $lcp_image = '/assets/images/ui-ux-banner.webp';
        $lcp_mobile = '/assets/images/ui-ux-banner.webp';
    } elseif (strpos($current_url, 'logo-designing-dubai') !== false || strpos($current_url, 'logo-designing-company-in-dubai') !== false) {
        $lcp_image = '/assets/images/logo-banner.webp';
        $lcp_mobile = '/assets/images/logo-banner.webp';
    } elseif (strpos($current_url, 'creative-advertising-agency-in-dubai') !== false) {
        $lcp_image = '/assets/images/advertising-banner.webp';
        $lcp_mobile = '/assets/images/advertising-banner.webp';
    } elseif (strpos($current_url, 'wordpress-development-company-in-dubai') !== false) {
        $lcp_image = '/assets/images/wordpress-bg.webp';
        $lcp_mobile = '/assets/images/wordpress-bg.webp';
    } elseif (strpos($current_url, 'magento-website-development-dubai') !== false) {
        $lcp_image = '/assets/images/magento-bg.webp';
        $lcp_mobile = '/assets/images/magento-bg.webp';
    } elseif (strpos($current_url, 'drupal-website-development-company-in-dubai') !== false) {
        $lcp_image = '/assets/images/drupal-bg.webp';
        $lcp_mobile = '/assets/images/drupal-bg.webp';
    } elseif (strpos($current_url, 'laravel-development-company-in-dubai') !== false) {
        $lcp_image = '/assets/images/laravel-banner.webp';
        $lcp_mobile = '/assets/images/laravel-banner.webp';
    } elseif (strpos($current_url, 'ecommerce-development-company-dubai') !== false) {
        $lcp_image = '/assets/images/ecommerce-bg.webp';
        $lcp_mobile = '/assets/images/ecommerce-bg.webp';
    } elseif (strpos($current_url, 'about') !== false) {
        $lcp_image = '/assets/images/banners/new-about-us-banner.webp';
        $lcp_mobile = '/assets/images/banners/new-about-us-banner.webp';
    } elseif (strpos($current_url, 'pay-per-click-ppc-services-in-dubai') !== false) {
        $lcp_image = '/assets/images/pr-banner.webp';
        $lcp_mobile = '/assets/images/pr-banner.webp';
    } elseif (strpos($current_url, 'video-marketing-agency-dubai') !== false) {
        $lcp_image = '/assets/images/video-marketing-01.webp';
        $lcp_mobile = '/assets/images/video-marketing-01.webp';
    } elseif (strpos($current_url, 'instagram-advertising-agency-in-dubai') !== false) {
        $lcp_image = '/assets/images/in-banner.webp';
        $lcp_mobile = '/assets/images/in-banner.webp';
    } elseif (strpos($current_url, 'twitter-advertising-dubai') !== false) {
        $lcp_image = '/assets/images/twiter-background.webp';
        $lcp_mobile = '/assets/images/twiter-background.webp';
    } elseif (strpos($current_url, 'pinterest-advertising-services-in-dubai') !== false) {
        $lcp_image = '/assets/images/pinterest-banner.webp';
        $lcp_mobile = '/assets/images/pinterest-banner.webp';
    } elseif (strpos($current_url, 'tiktok-marketing-agency-in-dubai') !== false) {
        $lcp_image = '/assets/images/tik-banner.webp';
        $lcp_mobile = '/assets/images/tik-banner.webp';
    } elseif (strpos($current_url, 'facebook-marketing-agency-in-dubai') !== false) {
        $lcp_image = '/assets/images/fb-banner.webp';
        $lcp_mobile = '/assets/images/fb-banner.webp';
    } elseif (strpos($current_url, 'seo-audit-services-in-dubai') !== false) {
        $lcp_image = '/assets/images/seo-lp/redes-1-banner.jpg';
        $lcp_mobile = '/assets/images/seo-lp/redes-1-banner.jpg';
    } elseif (strpos($current_url, 'technical-seo-dubai') !== false) {
        $lcp_image = '/assets/images/new-seo/technical-seo-1.webp';
        $lcp_mobile = '/assets/images/new-seo/technical-seo-mob.webp';
    } elseif (strpos($current_url, 'on-page-seo-dubai') !== false) {
        $lcp_image = '/assets/images/new-seo/on-page-1.webp';
        $lcp_mobile = '/assets/images/new-seo/on-page-mob.webp';
    } elseif (strpos($current_url, 'off-page-seo-dubai') !== false) {
        $lcp_image = '/assets/images/new-seo/off-page-1.webp';
        $lcp_mobile = '/assets/images/new-seo/off-page-mob.webp';
    } elseif (strpos($current_url, 'keyword-research-dubai') !== false) {
        $lcp_image = '/assets/images/new-seo/keyword-res-1.webp';
        $lcp_mobile = '/assets/images/new-seo/keyword-res-mob.webp';
    } elseif (strpos($current_url, 'local-seo-services-in-dubai') !== false) {
        $lcp_image = '/assets/images/local-seo-banner.webp';
        $lcp_mobile = '/assets/images/local-seo-banner.webp';
    } elseif (strpos($current_url, 'e-commerce-marketing-service') !== false) {
        $lcp_image = '/assets/images/industries/E-commerce-Marketing-Agency-banner.webp';
        $lcp_mobile = '/assets/images/industries/E-commerce-Marketing-Agency-banner.webp';
    } elseif (strpos($current_url, 'healthcare-marketing-services') !== false) {
        $lcp_image = '/assets/images/industries/Best-Healthcare-Marketing-Agency-banner.webp';
        $lcp_mobile = '/assets/images/industries/Best-Healthcare-Marketing-Agency-banner.webp';
    } elseif (strpos($current_url, 'education-marketing-services') !== false) {
        $lcp_image = '/assets/images/industries/Best-Healthcare-Marketing-Agency-banner.webp';
        $lcp_mobile = '/assets/images/industries/Best-Healthcare-Marketing-Agency-banner.webp';
    } elseif (strpos($current_url, 'b2b-corporate-marketing-services') !== false) {
        $lcp_image = '/assets/images/industries/b2b-corporate-marketing-services-banner.webp';
        $lcp_mobile = '/assets/images/industries/b2b-corporate-marketing-services-banner.webp';
    } elseif (strpos($current_url, 'travel-agency-marketing-services') !== false) {
        $lcp_image = '/assets/images/industries/travel-agency-marketing-services-banner.webp';
        $lcp_mobile = '/assets/images/industries/travel-agency-marketing-services-banner.webp';
    } elseif (strpos($current_url, 'digital-marketing-for-dentists') !== false) {
        $lcp_image = '/assets/images/industries/Digital-Marketing-for-Dentists-banner.webp';
        $lcp_mobile = '/assets/images/industries/Digital-Marketing-for-Dentists-banner.webp';
    } elseif (strpos($current_url, 'digital-marketing-for-automotive') !== false) {
        $lcp_image = '/assets/images/industries/automotive-1.webp';
        $lcp_mobile = '/assets/images/industries/automotive-1.webp';
    } elseif (strpos($current_url, 'digital-marketing-agency-in-abu-dhabi') !== false) {
        $lcp_image = '/assets/images/banner-abudhabi.webp';
        $lcp_mobile = '/assets/images/banner-abudhabi.webp';
    } elseif (strpos($current_url, 'digital-marketing-agency-in-sharjah') !== false) {
        $lcp_image = '/assets/images/seo/dm/dm-banner-sharjah.jpg';
        $lcp_mobile = '/assets/images/seo/dm/dm-banner-sharjah.jpg';
    } elseif (strpos($current_url, 'digital-marketing-agency-in-ajman') !== false) {
        $lcp_image = '/assets/images/seo/dm/dm-banner-ajman.jpg';
        $lcp_mobile = '/assets/images/seo/dm/dm-banner-ajman.jpg';
    } elseif (strpos($current_url, 'digital-marketing-agency-in-fujairah') !== false) {
        $lcp_image = '/assets/images/seo/dm/dm-banner-fujairah.jpg';
        $lcp_mobile = '/assets/images/seo/dm/dm-banner-fujairah.jpg';
    } elseif (strpos($current_url, 'digital-marketing-agency-in-ras-al-khaimah') !== false) {
        $lcp_image = '/assets/images/seo/dm/dm-banner-alkhaimah.jpg';
        $lcp_mobile = '/assets/images/seo/dm/dm-banner-alkhaimah.jpg';
    }

    if ($lcp_image): ?>
        <link rel="preload" as="image" href="<?= $lcp_image ?>" fetchpriority="high" media="(min-width: 768px)">
    <?php endif;
    if ($lcp_mobile): ?>
        <link rel="preload" as="image" href="<?= $lcp_mobile ?>" fetchpriority="high" media="(max-width: 767px)">
    <?php endif; ?>

    <?php if (!empty($seoData['other_script_or_tag'])): ?>
        <!-- Dynamic SEO Scripts/Tags (canonical tags removed here; one self-referencing canonical is printed below) -->
        <?= preg_replace('/<link\b[^>]*\brel\s*=\s*["\']?canonical["\']?[^>]*>\s*/i', '', $seoData['other_script_or_tag']) ?>
        <!-- End Dynamic SEO Scripts/Tags -->
    <?php endif; ?>

    <?php if ($clean_path === 'instagram-growth-agency-uae'): ?>
    <!-- Page schema: Instagram Growth Agency UAE -->
    <script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"Organization","@id":"https://www.brandstory.ae/#organization","name":"BrandStory","url":"https://www.brandstory.ae/","logo":"https://www.brandstory.ae/assets/images/logo.svg","email":"info@brandstory.ae","telephone":"+971522831655","address":{"@type":"PostalAddress","streetAddress":"G5, Al Meheri Plaza, opp DBC building, Al Khabaisi Area, Deira","addressLocality":"Dubai","postalCode":"81577","addressRegion":"Dubai","addressCountry":"AE"},"sameAs":["https://www.facebook.com/brandstoryuae/","https://www.instagram.com/brandstorydubai/","https://www.linkedin.com/company/brandstoryae/","https://www.youtube.com/@brandstoryuae7649","https://x.com/BrandStory_UAE"]},{"@type":"WebPage","@id":"https://www.brandstory.ae/instagram-growth-agency-uae/#webpage","url":"https://www.brandstory.ae/instagram-growth-agency-uae/","name":"Instagram Growth Agency in UAE | BrandStory","description":"BrandStory, an Instagram growth agency in the UAE, grows real GCC followers with viral Reels, verified influencers and ROI tracking. Book a strategy call.","inLanguage":"en","isPartOf":{"@type":"WebSite","@id":"https://www.brandstory.ae/#website","url":"https://www.brandstory.ae/","name":"BrandStory","publisher":{"@id":"https://www.brandstory.ae/#organization"}},"about":{"@id":"https://www.brandstory.ae/instagram-growth-agency-uae/#service"},"breadcrumb":{"@id":"https://www.brandstory.ae/instagram-growth-agency-uae/#breadcrumb"},"mainEntity":{"@id":"https://www.brandstory.ae/instagram-growth-agency-uae/#faq"}},{"@type":"Service","@id":"https://www.brandstory.ae/instagram-growth-agency-uae/#service","name":"Instagram Growth Agency UAE","serviceType":"Instagram growth and marketing","url":"https://www.brandstory.ae/instagram-growth-agency-uae/","description":"Organic GCC follower acquisition, viral short-form Reels production, verified UAE creator seeding, paid social amplification, and revenue-focused Instagram marketing for brands in the UAE.","provider":{"@id":"https://www.brandstory.ae/#organization"},"areaServed":[{"@type":"Country","name":"United Arab Emirates"},{"@type":"City","name":"Dubai"},{"@type":"City","name":"Abu Dhabi"},{"@type":"City","name":"Sharjah"}],"hasOfferCatalog":{"@type":"OfferCatalog","name":"Instagram Growth Packages","itemListElement":[{"@type":"Offer","itemOffered":{"@type":"Service","name":"Starter Growth","description":"8 custom 4K Reels per month, Dubai and Northern Emirates targeting, basic profile optimization and monthly reporting."}},{"@type":"Offer","itemOffered":{"@type":"Service","name":"Growth Accelerator","description":"16 high-production Reels per month, UAE and GCC-wide targeting, 4 vetted UAE creators per month, full Meta Ads setup and 1 studio day in the UAE."}},{"@type":"Offer","itemOffered":{"@type":"Service","name":"Enterprise Dominance","description":"28+ cinema Reels and carousels per month, global and GCC high-net-worth targeting, 10+ creators per month, advanced Meta Ads and 2-3 on-site filming days per month."}}]}},{"@type":"BreadcrumbList","@id":"https://www.brandstory.ae/instagram-growth-agency-uae/#breadcrumb","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://www.brandstory.ae/"},{"@type":"ListItem","position":2,"name":"Instagram Growth Agency UAE","item":"https://www.brandstory.ae/instagram-growth-agency-uae/"}]},{"@type":"FAQPage","@id":"https://www.brandstory.ae/instagram-growth-agency-uae/#faq","mainEntity":[{"@type":"Question","name":"What makes BrandStory the best Instagram growth agency in the UAE?","acceptedAnswer":{"@type":"Answer","text":"Unlike agencies that rely on dangerous third-party bots, engagement pods, or foreign click-farms, BrandStory focuses strictly on organic, algorithmic distribution, viral short-form video production, and verified UAE creator partnerships. We combine high-end Dubai studio production with performance marketing analytics to deliver real followers who actually buy."}},{"@type":"Question","name":"Do you use bots, automation scripts, or follow-unfollow tactics?","acceptedAnswer":{"@type":"Answer","text":"Absolutely not. We maintain a strict zero-tolerance policy against bots, mass follow-unfollow automation, and fake follower purchases. These outdated tactics violate Meta's terms, damage your engagement rate, and inevitably lead to shadowbans or permanent account termination. Every follower we generate is 100% human and acquired through authentic content discovery."}},{"@type":"Question","name":"How quickly can our brand expect to see measurable growth?","acceptedAnswer":{"@type":"Answer","text":"Most clients experience noticeable improvements in engagement, Reels views, and profile visits within the first 14 to 21 days as we optimize profile SEO and deploy retention-engineered Reels. Substantial audience compounding typically accelerates between months 2 and 4 as the Instagram algorithm recognizes your account's consistent watch time and share signals."}},{"@type":"Question","name":"Can you target local Emirati and GCC national audiences specifically?","acceptedAnswer":{"@type":"Answer","text":"Yes. We have specialized Arabic creative directors and bilingual copywriters who craft content tailored to Khaleeji culture, dialect nuances, and regional consumer aesthetics. By leveraging local trending audios, Emirati creator collaborations, and geo-targeted paid boosts, we attract high-net-worth GCC nationals."}},{"@type":"Question","name":"Do your packages include on-site filming and video production in Dubai?","acceptedAnswer":{"@type":"Answer","text":"Yes. Our Growth Accelerator and Enterprise packages include dedicated filming days in Dubai, Abu Dhabi, and the Northern Emirates. Our video production crew provides cinema-grade cameras, professional studio lighting, audio engineering, and on-camera talent direction to capture high-converting visual assets."}},{"@type":"Question","name":"How do you measure ROI and sales conversion beyond follower numbers?","acceptedAnswer":{"@type":"Answer","text":"We implement full-funnel tracking utilizing Meta Conversions API (CAPI), UTM parameters, custom promotional codes, and direct-message automation funnels. You will see exactly how many website visits, lead form submissions, WhatsApp chats, and revenue dirhams were generated directly from your Instagram growth campaigns."}}]}]}</script>
    <?php endif; ?>

    <?php 
    // Self-referencing canonical for every page: https://www.brandstory.ae + path + trailing slash (query strings dropped).
    // Canonical tags saved in the admin SEO field are ignored (removed above).
    $canonicalUrl = \App\Services\SitemapService::formatUrl($_SERVER['REQUEST_URI'] ?? '/');
    $canonicalUrl = preg_replace('#^https?://[^/]+#i', 'https://www.brandstory.ae', $canonicalUrl);
    echo '<link rel="canonical" href="' . htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
    $enHref = 'https://www.brandstory.ae' . switch_lang_url('en');
    $arHref = 'https://www.brandstory.ae' . switch_lang_url('ar');
    echo '<link rel="alternate" hreflang="en-AE" href="' . htmlspecialchars($enHref, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
    echo '<link rel="alternate" hreflang="ar-AE" href="' . htmlspecialchars($arHref, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
    echo '<link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($enHref, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
    ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php if ($lcp_path === '' || $lcp_path === 'index.php'): ?>
    <!-- Preload the two Poppins files used in the hero (600 title/button, 400 text) so the font swap happens before first paint -->
    <link rel="preload" as="font" type="font/woff2" href="https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLEj6Z1xlFQ.woff2" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="https://fonts.gstatic.com/s/poppins/v24/pxiEyp8kv8JHgFVrJJfecg.woff2" crossorigin>
    <?php endif; ?>
    <link rel="preconnect" href="https://www.googletagmanager.com">
    <link rel="preconnect" href="https://www.gstatic.com">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://www.google.com">

    <?php
    $robots_content = 'INDEX, FOLLOW';
    if (isset($_SERVER['REQUEST_URI'])) {
        $uri = $_SERVER['REQUEST_URI'];
        if (strpos($uri, '/admin/pages/preview') !== false || strpos($uri, '/home-2') !== false) {
            $robots_content = 'NOINDEX, NOFOLLOW';
        }
    }
    ?>
    <meta name="robots" content="<?= $robots_content ?>">
    <meta name="yandex-verification" content="cbb48369db52693e">
    <meta property="business:contact_data:street_address"
        content="G5, Al Meheri Plaza, opp DBC building, Al Khabaisi Area, Deira Dubai - 81577, United Arab Emirates">
    <meta property="business:contact_data:locality" content=" Al Khabaisi Area">
    <meta property="business:contact_data:region" content="Dubai">
    <meta property="business:contact_data:country_name" content="United Arab Emirates">
    <meta name="category" content="digital marketing" />
    <meta name="classification" content="Digital Marketing" />
    <meta name="author" content="Brandstory">
    <meta name="geo.region" content="AE-DU">
    <meta name="geo.placename" content="Dubai">
    <meta name="geo.position" content="25.262923; 55.3329919">
    <meta name="copyright" content="Brandstory Digital Marketing Agency">
    <meta name="Distribution" content="global">
    <meta name="audience" content="all">
    <meta name="google-site-verification" content="tfc8yiIbjwFNQYRcPeVYpyeNyThCNDZcJ3fwq1jkuAM">
    <meta name="business-profile-verification" content="qJ0zLOrNti3odTNBNF8o1LWNi9Etcmfb8zXuASmVn2U">

    <!-- Critical & Core CSS -->
    <?php if (!($clean_path === '' || $clean_path === 'index.php')): ?>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"></noscript>
    <?php endif; ?>
    <!-- Homepage: Poppins is declared inline below (hero weights 400/600 use font-display:optional + preload = no font-swap layout shift); Hanken Grotesk still comes from global.min.css -->

    <?php if ($lcp_path === '' || $lcp_path === 'index.php'): ?>
        <style id="critical-hero-css">
            *,::after,::before{box-sizing:border-box}
            @font-face{font-family:'Poppins';font-style:normal;font-weight:300;font-display:swap;src:url(https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLDz8Z1xlFQ.woff2) format('woff2');unicode-range:U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD}
            @font-face{font-family:'Poppins';font-style:normal;font-weight:400;font-display:optional;src:url(https://fonts.gstatic.com/s/poppins/v24/pxiEyp8kv8JHgFVrJJfecg.woff2) format('woff2');unicode-range:U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD}
            @font-face{font-family:'Poppins';font-style:normal;font-weight:500;font-display:swap;src:url(https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLGT9Z1xlFQ.woff2) format('woff2');unicode-range:U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD}
            @font-face{font-family:'Poppins';font-style:normal;font-weight:600;font-display:optional;src:url(https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLEj6Z1xlFQ.woff2) format('woff2');unicode-range:U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD}
            @font-face{font-family:'Poppins';font-style:normal;font-weight:700;font-display:swap;src:url(https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLCz7Z1xlFQ.woff2) format('woff2');unicode-range:U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD}
            :root{--font-main:'Poppins',sans-serif;--font-size-h1:26px;--line-height-h1:38px}
            @media(min-width:992px){:root{--font-size-h1:42px;--line-height-h1:58px}}
            @media(min-width:1336px){:root{--font-size-h1:48px;--line-height-h1:60px}}
            body{margin:0;font-family:'Poppins',sans-serif;background:#0f0f10;color:#fff;overflow-x:hidden}
            h1{font-family:var(--font-main);font-size:var(--font-size-h1);line-height:var(--line-height-h1);font-weight:600;margin-top:0}
            p{margin-top:0}
            .container{width:100%;padding-right:12px;padding-left:12px;margin-right:auto;margin-left:auto}
            @media(min-width:576px){.container{max-width:540px}}
            @media(min-width:768px){.container{max-width:720px}}
            @media(min-width:992px){.container{max-width:960px}}
            @media(min-width:1200px){.container{max-width:1140px}}
            @media(min-width:1400px){.container{max-width:1320px}}
            .row{display:flex;flex-wrap:wrap;margin-right:-12px;margin-left:-12px}
            .row>*{flex-shrink:0;width:100%;max-width:100%;padding-right:12px;padding-left:12px}
            .col-5{flex:0 0 auto;width:41.66666667%}.col-7{flex:0 0 auto;width:58.33333333%}
            @media(min-width:768px){.col-md-3{flex:0 0 auto;width:25%}.col-md-9{flex:0 0 auto;width:75%}.d-md-block{display:block!important}.d-md-none{display:none!important}}
            @media(min-width:992px){.col-lg-2{flex:0 0 auto;width:16.66666667%}.col-lg-10{flex:0 0 auto;width:83.33333333%}}
            @media(min-width:1200px){.col-xl-3{flex:0 0 auto;width:25%}.col-xl-9{flex:0 0 auto;width:75%}}
            .d-none{display:none!important}.d-flex{display:flex!important}.d-block{display:block!important}.align-items-center{align-items:center!important}.img-fluid{max-width:100%;height:auto}
            .sticky-top{position:sticky;top:0;z-index:1020}
            header.header{background:#0f0f10;padding:10px 0;position:sticky;top:0;z-index:1020}
            .header .header-logo img,.header-logo img{max-width:165px;width:100%;height:auto;aspect-ratio:165/46}
            @media(max-width:767px){.header .header-logo img,.header-logo img{max-width:135px;aspect-ratio:135/38}}
            .menu-container{width:100%;margin:0 auto}.menu>ul{margin:0;padding:0;list-style:none;display:flex;align-items:center}.menu>ul>li>div>a,.menu>ul>li>a{color:#fff;text-decoration:none}
            .m-menu-submenu,.register-submenu{display:none}
            .cnt-btn{position:absolute;right:80px;display:inline-block;width:auto!important;z-index:9}
            .cnt-btn .btn{background:#2E63D8;border-radius:0;color:#fff;font-weight:700;font-size:12px;padding:5px 10px;text-decoration:none;display:inline-block}
            @media(max-width:767px){.cnt-btn{top:10px}.mobile--menu{position:absolute;right:15px;top:12px}}
            .premium-hero-slider{position:relative;width:100%;height:90vh;min-height:600px;overflow:hidden;background-color:#0f0f10}
            .premium-slider-container{width:100%;height:100%;position:relative}
            .premium-slide{position:absolute;top:0;left:0;width:100%;height:100%;opacity:0;visibility:hidden;background-size:cover;background-position:center;background-repeat:no-repeat;display:flex;align-items:center;z-index:1}
            .premium-slide-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;z-index:0;pointer-events:none}
            .premium-slide.active{opacity:1;visibility:visible;z-index:2}
            .premium-slide .container{position:relative;z-index:3}
            .premium-slide-content{max-width:900px;padding:0 15px;text-align:left}
            .premium-slide-title{line-height:1.25;color:#fff;margin-bottom:25px;text-transform:none}
            .premium-purple-highlight,.premium-slide-title .premium-purple-highlight{color:#855BFF}
            .premium-slide-subtitle{font-size:20px;line-height:1.6;color:rgba(255,255,255,.85);margin-bottom:40px;max-width:680px}
            .premium-slide-subtitle strong{color:#fff;font-weight:600}
            .premium-pill-btn{display:inline-flex;align-items:center;justify-content:space-between;background-color:#fff;color:#0f0f10;font-family:inherit;font-size:20px;font-weight:600;padding:8px 8px 8px 26px;border-radius:50px;text-decoration:none;box-shadow:0 4px 25px rgba(0,0,0,.3);gap:15px;border:none}
            .premium-pill-btn span{color:#0f0f10}
            .premium-pill-btn .btn-arrow-circle{display:flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:50%;background-color:#855BFF;color:#fff}
            .premium-pill-btn .btn-arrow-svg{width:16px;height:16px;fill:none}
            .premium-slider-dots{position:absolute;bottom:40px;left:50%;transform:translateX(-50%);display:flex;gap:12px;z-index:10}
            .slider-dot{width:12px;height:12px;border-radius:50%;background-color:rgba(255,255,255,.35)}
            .slider-dot.active{background-color:#855BFF;width:32px;border-radius:10px}
            @media(max-width:767px){
                .premium-hero-slider{height:auto;min-height:520px;padding-top:15px;padding-bottom:70px;position:relative}
                .premium-slider-container{display:grid;grid-template-columns:1fr;grid-template-rows:1fr;height:auto;min-height:440px;width:100%;position:relative}
                .premium-slide{grid-column:1/2;grid-row:1/2;position:relative;display:flex;align-items:center;width:100%;height:100%;min-height:440px;padding:40px 0}
                .premium-slide-bg{object-position:left}
                .premium-slide-subtitle{margin-bottom:30px;font-size:16px!important}
                .premium-slide-title{font-size:34px!important}
                .premium-slider-dots{bottom:25px}
            }
        </style>
        <!-- Layout CSS is render-blocking on the homepage: loading it async made the header and hero jump when it arrived (mobile CLS up to 0.97) -->
        <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/menu.min.css?v=1.2') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/global.min.css?v=1.5') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/style.min.css?v=2.9') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/home-2.min.css?v=2.6') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/skin.min.css?v=2.0') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/dev.min.css?v=2.0') ?>" rel="stylesheet" media="print" onload="this.media='all'">
    <?php elseif ($clean_path === 'digital-marketing-agency-in-sharjah' || $clean_path === 'digital-marketing-agency-in-ajman' || $clean_path === 'digital-marketing-agency-in-fujairah'): ?>
        <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/menu.min.css?v=1.2') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/global.min.css?v=1.5') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/style.min.css?v=2.9') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/home-2.min.css?v=2.6') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/skin.min.css?v=2.0') ?>" rel="stylesheet" media="print" onload="this.media='all'">
        <link href="<?= base_url('assets/css/dev.min.css?v=2.0') ?>" rel="stylesheet" media="print" onload="this.media='all'">
    <?php else: ?>
        <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/menu.min.css?v=1.2') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/global.min.css?v=1.5') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/style.min.css?v=2.9') ?>" rel="stylesheet">
        <link href="<?= base_url('assets/css/skin.min.css?v=2.0') ?>" rel="stylesheet" media="print" onload="this.media='all'">
        <link href="<?= base_url('assets/css/dev.min.css?v=2.0') ?>" rel="stylesheet" media="print" onload="this.media='all'">
    <?php endif; ?>
    <?php if ($isArabic): ?>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="<?= base_url('assets/css/rtl.css?v=1.5') ?>" rel="stylesheet">
    <?php endif; ?>
    <!-- Non-critical CSS loaded asynchronously -->
    <link href="<?= base_url('assets/css/swiper.css') ?>" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="<?= base_url('assets/css/slick.css') ?>" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="<?= base_url('assets/css/ionicons.min.css') ?>" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.16/css/intlTelInput.css"
        integrity="sha512-gxWow8Mo6q6pLa1XH/CcH8JyiSDEtiwJV78E+D+QP0EVasFs8wKXq16G8CLD4CJ2SnonHr4Lm/yY2fSI2+cbmw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" media="print" onload="this.media='all'" />

    <!-- Deferred Scripts for fast initial mobile rendering & better INP -->
    <script>
        var recapLoaded = false;
        function loadRecaptcha() {
            if (recapLoaded) return;
            recapLoaded = true;
            var script = document.createElement('script');
            script.src = 'https://www.google.com/recaptcha/api.js?render=6Ld7FY4fAAAAAJIzIpBe4GUTv7OaTldVzpFc9qJY';
            script.async = true;
            script.onload = function() {
                recap();
                setInterval(recap, 2 * 60 * 1000);
            };
            document.head.appendChild(script);
        }

        function recap() {
            if (typeof grecaptcha !== 'undefined') {
                grecaptcha.ready(function() {
                    grecaptcha.execute('6Ld7FY4fAAAAAJIzIpBe4GUTv7OaTldVzpFc9qJY', {
                        action: 'contact'
                    }).then(function(token) {
                        var recaptchaResponse = document.getElementById('recaptchaResponse');
                        if (recaptchaResponse) recaptchaResponse.value = token;
                    });
                });
            }
        }

        // Trigger reCAPTCHA on first user interaction or when hovering/focusing forms
        ['touchstart', 'scroll', 'mousemove', 'keydown', 'click'].forEach(function(evt) {
            window.addEventListener(evt, loadRecaptcha, { once: true, passive: true });
        });
        document.addEventListener('DOMContentLoaded', function() {
            var formTriggers = document.querySelectorAll('input, textarea, select, .uniq-contact-lead-btn, .cnt-btn');
            formTriggers.forEach(function(el) {
                el.addEventListener('focus', loadRecaptcha, { once: true });
                el.addEventListener('mouseenter', loadRecaptcha, { once: true });
            });
            // Fallback: load after 7 seconds if no interaction (skipped on interaction-only pages)
            <?php if ($clean_path !== 'instagram-growth-agency-uae'): ?>
            setTimeout(loadRecaptcha, 7000);
            <?php endif; ?>
        });
    </script>

    <!-- Global site tag (gtag.js) & GTM with deferred execution -->
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'AW-932195052', { 'anonymize_ip': true });
        gtag('config', 'G-4PYR3E31JS');

        var analyticsLoaded = false;
        function loadAnalytics() {
            if (analyticsLoaded) return;
            analyticsLoaded = true;

            var s = document.createElement('script');
            s.async = true;
            s.src = 'https://www.googletagmanager.com/gtag/js?id=AW-932195052';
            document.head.appendChild(s);

            (function(w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true;
                j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-PRDD8D7');
        }

        // Load analytics on user interaction or idle fallback (idle fallback skipped on interaction-only pages)
        ['touchstart', 'scroll', 'mousemove', 'keydown', 'click'].forEach(function(evt) {
            window.addEventListener(evt, loadAnalytics, { once: true, passive: true });
        });
        <?php if ($clean_path !== 'instagram-growth-agency-uae'): ?>
        if (window.requestIdleCallback) {
            requestIdleCallback(function() { setTimeout(loadAnalytics, 4000); });
        } else {
            window.addEventListener('load', function() { setTimeout(loadAnalytics, 5000); });
        }
        <?php endif; ?>
    </script>
<script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "100za7asqcp");
</script>
</head>

<body class="<?= isset($meta['classname']) ? $meta['classname'] : 'dm-agency-dubai' ?><?= $isArabic ? ' rtl-ar' : '' ?>">


    <div class="page-content" id="content">


        <?php include __DIR__ . '/header.php'; ?>

        <?php include __DIR__ . '/../../component/breadcrumb.php'; ?>

        <div>
            <main>
                <?= $content ?>

            </main>
        </div>
        <?php include __DIR__ . '/../../component/related-services.php'; ?>
        <?php include __DIR__ . ($isArabic ? '/footer-ar.php' : '/footer.php'); ?>



    </div>

    <!-- Voice Command Floating Button -->
    <!-- <div id="voice-command-btn" class="voice-command-btn">
        <div class="voice-waves"></div>
        <i class="ion-mic-a"></i>
    </div>

    <style>
        .voice-command-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 9999;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .voice-command-btn:hover {
            transform: scale(1.1);
        }

        .voice-command-btn i {
            color: white;
            font-size: 24px;
        }

        .voice-command-btn.listening .voice-waves {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            animation: pulse-ring 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }

        @keyframes pulse-ring {
            0% {
                transform: translate(-50%, -50%) scale(0.5);
                opacity: 0;
            }

            50% {
                opacity: 1;
            }

            100% {
                transform: translate(-50%, -50%) scale(2.5);
                opacity: 0;
            }
        }
    </style>


    <script src="<?= base_url('assets/js/voice-control.js?v=' . time()) ?>"></script> -->
    <!-- Reusable Popup Form -->
    <?php include __DIR__ . '/../../component/popup-contact-form.php'; ?>
</body>

</html>