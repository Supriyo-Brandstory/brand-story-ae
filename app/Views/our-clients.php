<?php
$isAr = function_exists('is_arabic_route') && is_arabic_route();

$clientsList = [
    [
        'name' => 'HashedIn',
        'logo' => 'assets/images/clients/logo-1.webp',
        'category' => 'tech',
        'industry' => $isAr ? 'التقنية والبرمجيات' : 'Tech & Engineering',
    ],
    [
        'name' => 'Amazon Flex',
        'logo' => 'assets/images/clients/logo-2.webp',
        'category' => 'consumer',
        'industry' => $isAr ? 'اللوجستيات والتجارة' : 'Logistics & E-Commerce',
    ],
    [
        'name' => 'Unicare Services',
        'logo' => 'assets/images/clients/logo-3.webp',
        'category' => 'b2b',
        'industry' => $isAr ? 'الخدمات المؤسسية' : 'Facility & Enterprise',
    ],
    [
        'name' => 'ALP Consulting',
        'logo' => 'assets/images/clients/logo-4.webp',
        'category' => 'b2b',
        'industry' => $isAr ? 'الاستشارات والموارد البشرية' : 'HR & Consulting',
    ],
    [
        'name' => 'ICCA Dubai',
        'logo' => 'assets/images/clients/logo-5.webp',
        'category' => 'consumer',
        'industry' => $isAr ? 'التعليم والضيافة' : 'Culinary & Education',
    ],
    [
        'name' => 'MySyara',
        'logo' => 'assets/images/clients/logo-6.webp',
        'category' => 'consumer',
        'industry' => $isAr ? 'السيارات والتنقل' : 'Automotive Tech',
    ],
    [
        'name' => 'TakeLeap',
        'logo' => 'assets/images/clients/logo-7.webp',
        'category' => 'tech',
        'industry' => $isAr ? 'الواقع الافتراضي والتقنية' : 'AR / VR & Tech',
    ],
    [
        'name' => 'Sherpa Communications',
        'logo' => 'assets/images/clients/logo-8.webp',
        'category' => 'b2b',
        'industry' => $isAr ? 'العلاقات العامة والاتصال' : 'PR & Communications',
    ],
    [
        'name' => 'FourNxt',
        'logo' => 'assets/images/clients/logo-9.webp',
        'category' => 'tech',
        'industry' => $isAr ? 'التحول الرقمي' : 'Digital Transformation',
    ],
    [
        'name' => 'Spectrum Accounts',
        'logo' => 'assets/images/clients/logo-10.webp',
        'category' => 'finance',
        'industry' => $isAr ? 'المحاسبة والتدقيق' : 'Accounting & Advisory',
    ],
    [
        'name' => 'CoverB',
        'logo' => 'assets/images/clients/logo-11.webp',
        'category' => 'finance',
        'industry' => $isAr ? 'التأمين والتقنية المالية' : 'InsurTech & Finance',
    ],
    [
        'name' => 'The Electronics Group',
        'logo' => 'assets/images/clients/logo-12.webp',
        'category' => 'consumer',
        'industry' => $isAr ? 'الإلكترونيات والتجزئة' : 'Consumer Electronics',
    ],
    [
        'name' => 'Uno Capital',
        'logo' => 'assets/images/clients/logo-13.webp',
        'category' => 'finance',
        'industry' => $isAr ? 'الاستثمار والتمويل' : 'Capital & Investments',
    ],
    [
        'name' => 'BHIVE Workspace',
        'logo' => 'assets/images/clients/bhive.jpg',
        'light_bg' => true,
        'category' => 'b2b',
        'industry' => $isAr ? 'مساحات العمل المشتركة' : 'Coworking & Real Estate',
    ],
    [
        'name' => 'Chargebee',
        'logo' => 'assets/images/clients/chargebee.jpg',
        'light_bg' => true,
        'category' => 'tech',
        'industry' => $isAr ? 'البرمجيات السحابية' : 'Global SaaS & FinTech',
    ],
    [
        'name' => 'Dcube',
        'logo' => 'assets/images/clients/dcube.jpg',
        'light_bg' => true,
        'category' => 'tech',
        'industry' => $isAr ? 'البيانات والتحليلات' : 'Data & Analytics',
    ],
    [
        'name' => 'Innoviti',
        'logo' => 'assets/images/clients/innoviti.jpg',
        'light_bg' => true,
        'category' => 'finance',
        'industry' => $isAr ? 'المدفوعات الرقمية' : 'Payments & FinTech',
    ],
];
?>

<section class="bs-clients-hero">
    <div class="bs-clients-grid-bg" aria-hidden="true"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="bs-clients-hero-inner text-center">
            <span class="bs-clients-eyebrow"><?= $isAr ? 'شركاء النجاح' : 'OUR CLIENTS &amp; PARTNERS' ?></span>
            <h1 class="bs-clients-h1">
                <?= $isAr
                    ? 'شركاء موثوقون لأكثر من <span class="bs-clients-highlight">950+ علامة تجارية</span> في دبي والإمارات'
                    : 'Trusted by <span class="bs-clients-highlight">950+ Brands</span> Across Dubai, UAE &amp; Beyond' ?>
            </h1>
            <p class="bs-clients-sub">
                <?= $isAr
                    ? 'من الشركات الناشئة سريعة النمو إلى المؤسسات العالمية، نساعد العلامات التجارية على تحقيق نمو قابل للقياس عبر تحسين محركات البحث والإعلانات المدفوعة وتطوير المواقع.'
                    : 'From fast-growing UAE startups to global enterprise leaders, we build high-converting digital ecosystems across SEO, paid media, branding, and web engineering.' ?>
            </p>
            <div class="bs-clients-hero-actions">
                <a href="javascript:void(0);" class="bs-clients-primary-btn uniq-contact-lead-btn">
                    <span><?= $isAr ? 'تحدث مع خبرائنا' : 'Work With Us' ?></span>
                    <span class="bs-clients-btn-arrow" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M5 19L19 5M19 5H9M19 5V15" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </a>
                <a href="<?= $isAr ? '/ar/case-study/' : '/case-study/' ?>" class="bs-clients-outline-btn">
                    <?= $isAr ? 'استكشف دراسات الحالة' : 'Explore Case Studies' ?>
                </a>
            </div>
        </div>

        <div class="bs-clients-stats">
            <div class="bs-c-stat">
                <strong>950+</strong>
                <span><?= $isAr ? 'عميل نشط وسعيد' : 'Brands Served' ?></span>
            </div>
            <div class="bs-c-stat">
                <strong>14+</strong>
                <span><?= $isAr ? 'سنة خبرة في دبي' : 'Years in Dubai' ?></span>
            </div>
            <div class="bs-c-stat">
                <strong>10+</strong>
                <span><?= $isAr ? 'قطاعات متنوعة' : 'Industries Covered' ?></span>
            </div>
            <div class="bs-c-stat">
                <strong>AED 40M+</strong>
                <span><?= $isAr ? 'ميزانيات إعلانية مُدارة' : 'Ad Spend Managed' ?></span>
            </div>
        </div>
    </div>
</section>

<section class="bs-clients-grid-section">
    <div class="container">
        <div class="bs-clients-section-head text-center">
            <h2 class="bs-clients-h2"><?= $isAr ? 'علامات تجارية تثق بنا' : 'Brands That <span class="bs-clients-highlight">Grow With Us</span>' ?></h2>
            <p class="bs-clients-head-sub"><?= $isAr ? 'تصفح عملاءنا حسب القطاع' : 'Filter our client portfolio by industry vertical' ?></p>
        </div>

        <div class="bs-clients-filter-bar" role="tablist" aria-label="Filter clients by industry">
            <button type="button" class="bs-c-filter-btn active" data-filter="all"><?= $isAr ? 'الكل' : 'All Clients' ?> (<?= count($clientsList) ?>)</button>
            <button type="button" class="bs-c-filter-btn" data-filter="tech"><?= $isAr ? 'التقنية والبرمجيات' : 'Tech &amp; SaaS' ?></button>
            <button type="button" class="bs-c-filter-btn" data-filter="finance"><?= $isAr ? 'المالية والتأمين' : 'Finance &amp; FinTech' ?></button>
            <button type="button" class="bs-c-filter-btn" data-filter="consumer"><?= $isAr ? 'المستهلك والتجارة' : 'Consumer &amp; Retail' ?></button>
            <button type="button" class="bs-c-filter-btn" data-filter="b2b"><?= $isAr ? 'الشركات والاستشارات' : 'B2B &amp; Consulting' ?></button>
        </div>

        <div class="bs-clients-grid" id="bsClientsGrid">
            <?php foreach ($clientsList as $idx => $client): ?>
                <article class="bs-client-card" data-category="<?= htmlspecialchars($client['category']) ?>">
                    <div class="bs-client-card-top">
                        <span class="bs-client-index"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <span class="bs-client-industry"><?= htmlspecialchars($client['industry']) ?></span>
                    </div>
                    <div class="bs-client-logo-stage">
                        <?php if (!empty($client['light_bg'])): ?>
                            <div class="bs-client-light-pill">
                                <img src="<?= base_url($client['logo']) ?>"
                                     alt="<?= htmlspecialchars($client['name']) ?>"
                                     loading="lazy"
                                     decoding="async">
                            </div>
                        <?php else: ?>
                            <img src="<?= base_url($client['logo']) ?>"
                                 alt="<?= htmlspecialchars($client['name']) ?>"
                                 loading="lazy"
                                 decoding="async">
                        <?php endif; ?>
                    </div>
                    <div class="bs-client-footer">
                        <h3 class="bs-client-name"><?= htmlspecialchars($client['name']) ?></h3>
                        <span class="bs-client-verified" title="Active Growth Partner">
                            <span class="bs-client-dot"></span><?= $isAr ? 'شريك' : 'Partner' ?>
                        </span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Client CTA Banner -->
<section class="bs-clients-cta-band">
    <div class="container">
        <div class="bs-clients-cta-box">
            <div class="bs-clients-cta-copy">
                <h2><?= $isAr ? 'هل أنت مستعد لتكون قصة نجاحنا القادمة؟' : 'Ready to Become Our Next <span class="bs-clients-highlight">Success Story?</span>' ?></h2>
                <p><?= $isAr ? 'احصل على استراتيجية تسويق رقمي مخصصة لنمو أعمالك في دبي والإمارات.' : 'Get a tailored SEO, Paid Media, and Web Growth roadmap built for your brand in Dubai &amp; the UAE.' ?></p>
            </div>
            <div class="bs-clients-cta-action">
                <a href="javascript:void(0);" class="bs-clients-primary-btn uniq-contact-lead-btn">
                    <span><?= $isAr ? 'اطلب استشارة مجانية' : 'Get Free Consultation' ?></span>
                    <span class="bs-clients-btn-arrow" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M5 19L19 5M19 5H9M19 5V15" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/component/client-ratings.php'; ?>

<style>
    .bs-clients-hero {
        position: relative;
        overflow: hidden;
        background: #07040F;
        padding: 78px 0 60px;
        color: #ffffff;
        font-family: var(--font-main, 'Poppins', sans-serif);
    }

    .bs-clients-hero::before {
        content: "";
        position: absolute;
        top: -120px;
        left: 50%;
        transform: translateX(-50%);
        width: 760px;
        height: 420px;
        background: radial-gradient(ellipse at center, rgba(133, 91, 255, 0.28) 0%, rgba(133, 91, 255, 0) 70%);
        pointer-events: none;
        z-index: 0;
    }

    .bs-clients-grid-bg {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(167, 139, 250, 0.045) 1px, transparent 1px),
            linear-gradient(90deg, rgba(167, 139, 250, 0.045) 1px, transparent 1px);
        background-size: 48px 48px;
        mask-image: radial-gradient(ellipse 80% 70% at 50% 30%, #000 35%, transparent 100%);
        -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 30%, #000 35%, transparent 100%);
        pointer-events: none;
        z-index: 1;
    }

    .bs-clients-hero-inner {
        max-width: 820px;
        margin: 0 auto 48px;
    }

    .bs-clients-eyebrow {
        display: inline-block;
        padding: 6px 15px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.1em;
        color: #c4b5fd;
        background: rgba(133, 91, 255, 0.14);
        border: 1px solid rgba(167, 139, 250, 0.35);
        margin-bottom: 18px;
    }

    .bs-clients-h1 {
        font-size: clamp(30px, 4.2vw, 48px);
        line-height: 1.18;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 18px;
    }

    .bs-clients-highlight {
        color: #a78bfa;
    }

    .bs-clients-sub {
        font-size: 16px;
        line-height: 1.7;
        color: rgba(226, 222, 240, 0.78);
        margin: 0 auto 30px;
        max-width: 680px;
    }

    .bs-clients-hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 14px;
    }

    .bs-clients-primary-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: #855BFF;
        color: #ffffff;
        padding: 8px 10px 8px 22px;
        border-radius: 999px;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.25s ease, transform 0.2s ease, box-shadow 0.25s ease;
        box-shadow: 0 8px 22px rgba(133, 91, 255, 0.35);
        white-space: nowrap;
    }

    .bs-clients-primary-btn:hover {
        background: #7344f5;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .bs-clients-btn-arrow {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #ffffff;
        color: #855BFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .bs-clients-outline-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 26px;
        border-radius: 999px;
        border: 1px solid rgba(167, 139, 250, 0.45);
        color: #ffffff;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.25s ease, border-color 0.25s ease;
    }

    .bs-clients-outline-btn:hover {
        background: rgba(133, 91, 255, 0.2);
        border-color: #a855f7;
        color: #ffffff;
    }

    .bs-clients-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        max-width: 980px;
        margin: 0 auto;
    }

    .bs-c-stat {
        position: relative;
        overflow: hidden;
        background: linear-gradient(180deg, rgba(28, 17, 56, 0.9) 0%, rgba(15, 9, 30, 0.95) 100%);
        border: 1px solid rgba(133, 91, 255, 0.26);
        border-radius: 14px;
        padding: 22px 16px;
        text-align: center;
        transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .bs-c-stat::before {
        content: "";
        position: absolute;
        top: 0;
        left: 20%;
        right: 20%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #855BFF, transparent);
    }

    .bs-c-stat:hover {
        transform: translateY(-2px);
        border-color: rgba(167, 139, 250, 0.55);
    }

    .bs-c-stat strong {
        display: block;
        font-size: 28px;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.2;
        margin-bottom: 4px;
    }

    .bs-c-stat span {
        font-size: 13px;
        color: rgba(226, 222, 240, 0.72);
    }

    .bs-clients-grid-section {
        background: #07040F;
        padding: 28px 0 76px;
        font-family: var(--font-main, 'Poppins', sans-serif);
    }

    .bs-clients-section-head {
        margin-bottom: 26px;
    }

    .bs-clients-h2 {
        font-size: clamp(24px, 3vw, 36px);
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 8px;
    }

    .bs-clients-head-sub {
        font-size: 14.5px;
        color: rgba(226, 222, 240, 0.65);
        margin: 0;
    }

    .bs-clients-filter-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        margin-bottom: 36px;
    }

    .bs-c-filter-btn {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(133, 91, 255, 0.25);
        color: #d1d5db;
        border-radius: 999px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .bs-c-filter-btn:hover,
    .bs-c-filter-btn.active {
        background: #855BFF;
        border-color: #855BFF;
        color: #ffffff;
        box-shadow: 0 6px 18px rgba(133, 91, 255, 0.3);
    }

    .bs-clients-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .bs-client-card {
        background: linear-gradient(165deg, #1b1136 0%, #100921 68%, #0c0718 100%);
        border: 1px solid rgba(133, 91, 255, 0.24);
        border-radius: 16px;
        padding: 18px 18px 16px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        transition: border-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
    }

    .bs-client-card:hover {
        border-color: #a855f7;
        transform: translateY(-4px);
        box-shadow: 0 18px 36px rgba(133, 91, 255, 0.22);
    }

    .bs-client-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .bs-client-index {
        font-size: 11px;
        font-weight: 600;
        color: rgba(196, 181, 253, 0.5);
    }

    .bs-client-industry {
        display: inline-block;
        font-size: 11px;
        font-weight: 500;
        color: #c4b5fd;
        background: rgba(133, 91, 255, 0.14);
        border: 1px solid rgba(167, 139, 250, 0.25);
        padding: 3px 10px;
        border-radius: 999px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 190px;
    }

    .bs-client-logo-stage {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 12px;
        height: 112px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.25s ease, border-color 0.25s ease;
    }

    .bs-client-card:hover .bs-client-logo-stage {
        background: rgba(133, 91, 255, 0.07);
        border-color: rgba(167, 139, 250, 0.24);
    }

    .bs-client-logo-stage img {
        max-width: 100%;
        max-height: 68px;
        width: auto;
        height: auto;
        object-fit: contain;
        transition: transform 0.25s ease;
    }

    .bs-client-card:hover .bs-client-logo-stage img {
        transform: scale(1.04);
    }

    .bs-client-light-pill {
        background: #ffffff;
        border-radius: 10px;
        padding: 10px 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        max-width: 100%;
        max-height: 76px;
    }

    .bs-client-light-pill img {
        max-height: 54px;
    }

    .bs-client-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.07);
    }

    .bs-client-name {
        font-size: 15.5px;
        font-weight: 600;
        color: #ffffff;
        margin: 0;
        line-height: 1.3;
    }

    .bs-client-verified {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        color: rgba(226, 222, 240, 0.6);
        white-space: nowrap;
    }

    .bs-client-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 6px rgba(34, 197, 94, 0.75);
    }

    .bs-clients-cta-band {
        background: #07040F;
        padding: 0 0 72px;
        font-family: var(--font-main, 'Poppins', sans-serif);
    }

    .bs-clients-cta-box {
        background: linear-gradient(135deg, rgba(133, 91, 255, 0.22) 0%, rgba(25, 15, 52, 0.95) 55%, rgba(16, 10, 32, 0.98) 100%);
        border: 1px solid rgba(167, 139, 250, 0.35);
        border-radius: 20px;
        padding: 36px 40px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .bs-clients-cta-copy {
        max-width: 640px;
    }

    .bs-clients-cta-copy h2 {
        font-size: clamp(22px, 2.5vw, 30px);
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 8px;
    }

    .bs-clients-cta-copy p {
        font-size: 15px;
        color: rgba(226, 222, 240, 0.8);
        margin: 0;
        line-height: 1.6;
    }

    @media (max-width: 991px) {
        .bs-clients-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .bs-clients-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .bs-clients-hero {
            padding: 56px 0 42px;
        }
        .bs-clients-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .bs-clients-cta-box {
            padding: 28px 22px;
        }
    }

    @media (max-width: 480px) {
        .bs-clients-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    (function () {
        const buttons = document.querySelectorAll('.bs-c-filter-btn');
        const cards = document.querySelectorAll('#bsClientsGrid .bs-client-card');
        buttons.forEach(btn => {
            btn.addEventListener('click', function () {
                const filter = this.getAttribute('data-filter');
                buttons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                cards.forEach(card => {
                    const match = filter === 'all' || card.getAttribute('data-category') === filter;
                    card.style.display = match ? 'flex' : 'none';
                });
            });
        });
    })();
</script>
