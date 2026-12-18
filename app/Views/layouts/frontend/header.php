<?php $isArabicHeader = function_exists('is_arabic_route') && is_arabic_route(); ?>
<header class="header sticky-top">
      <div class="container">
          <div class="row align-items-center">
              <div class="col-5 col-md-3 col-lg-2 col-xl-3">
                  <div class="header-logo">
                      <a href="<?= $isArabicHeader ? '/ar/' : route('home') ?>">
                          <img src="<?= base_url('assets/images/logo.svg') ?>" width="165" height="46" class="img-fluid" alt="BrandStory">
                      </a>
                  </div>
              </div>
              <div class="col-7 col-md-9 col-lg-10 col-xl-9 d-none d-md-block">
                  <?php include $isArabicHeader ? 'menu-ar.php' : 'menu.php'; ?>
              </div>
              <div class="cnt-btn">
                  <?php if ($isArabicHeader): ?>
                      <?php if (function_exists('has_english_version') && has_english_version()): ?>
                          <a href="<?= htmlspecialchars(switch_lang_url('en')) ?>" class="ar-lang-switch" data-no-ar-rewrite="1" title="English">EN</a>
                      <?php endif; ?>
                  <?php elseif (function_exists('has_arabic_version') && has_arabic_version()): ?>
                      <a href="<?= htmlspecialchars(switch_lang_url('ar')) ?>" class="ar-lang-switch" title="العربية">العربية</a>
                  <?php endif; ?>
                  <a href="<?= $isArabicHeader ? '/ar/contact/' : route('contact') ?>" class="btn kwi2"><?= $isArabicHeader ? 'تواصل معنا' : 'Contact Us' ?></a>
              </div>

              <div class="mobile--menu"><?php include $isArabicHeader ? 'menu-ar.php' : 'menu.php'; ?></div>
          </div>
      </div>
  </header>