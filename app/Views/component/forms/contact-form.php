<?php $isArForm = function_exists('is_arabic_route') && is_arabic_route(); ?>
<div class="site-form form-light">
    <form id="contact" action="<?= route('contact.submit') ?>" method="post">
        <?= csrf_token() ?>
        <div class="row">
            <div class="col-12">
                <label for="name"><?= $isArForm ? 'الاسم*' : 'Name*' ?></label>
                <input type="text" name="name" id="name" class="form-control" <?= $isArForm ? '' : 'pattern="[a-zA-Z ]*"' ?> required>
            </div>

            <div class="col-12 col-md-6">
                <label for="email"><?= $isArForm ? 'البريد الإلكتروني*' : 'Email*' ?></label>
                <input type="email" name="email" id="email" class="form-control"
                    pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,63}$"
                    oninvalid="this.setCustomValidity('<?= $isArForm ? 'يرجى إدخال بريد إلكتروني صحيح' : 'Please enter a valid work e-mail ID' ?>')"
                    onchange="this.setCustomValidity('')" required>
            </div>
            <div class="col-12 col-md-6">
                <label for="phone"><?= $isArForm ? 'رقم الهاتف*' : 'Phone number*' ?></label>
                <input type="tel" name="phone" id="phone" class="form-control phone-input" maxlength="15" minlength="7"
                    pattern="[0-9]{7,15}" required>
            </div>
            <div class="col-12 col-md-6">
                <label for="company"><?= $isArForm ? 'الشركة*' : 'Company*' ?></label>
                <input type="text" name="company" id="company" class="form-control" required>
            </div>
            <div class="col-12 col-md-6">
                <label for="designation"><?= $isArForm ? 'المسمى الوظيفي' : 'Designation' ?></label>
                <input type="text" name="designation" id="designation" class="form-control">
            </div>

            <div class="col-12 col-md-6">
                <label for="services"><?= $isArForm ? 'كيف يمكننا مساعدتك؟ *' : 'How can we help you? *' ?></label>
                <?php
                $servicesdata = $servicesdata ?? '';
                ?>

                <select name="services[]" id="services" title="<?= $isArForm ? 'اختر الخدمة' : 'Select Service' ?>" class="form-select">
                    <option selected="true" disabled <?= empty($servicesdata) ? 'selected' : '' ?>><?= $isArForm ? 'اختر الخدمة' : 'Select Service' ?></option>

                    <option value="Social Media" <?= ($servicesdata === 'Social Media') ? 'selected' : '' ?>>
                        <?= $isArForm ? 'التسويق عبر التواصل الاجتماعي' : 'Social Media' ?>
                    </option>

                    <option value="Digital Marketing" <?= ($servicesdata === 'Digital Marketing') ? 'selected' : '' ?>>
                        <?= $isArForm ? 'التسويق الرقمي' : 'Digital Marketing' ?>
                    </option>

                    <option value="Website Development" <?= ($servicesdata === 'Website Development') ? 'selected' : '' ?>>
                        <?= $isArForm ? 'تطوير المواقع الإلكترونية' : 'Website Development' ?>
                    </option>

                    <option value="SEO" <?= ($servicesdata === 'SEO') ? 'selected' : '' ?>>
                        <?= $isArForm ? 'تحسين محركات البحث (SEO)' : 'SEO' ?>
                    </option>

                    <option value="Content Marketing" <?= ($servicesdata === 'Content Marketing') ? 'selected' : '' ?>>
                        <?= $isArForm ? 'تسويق المحتوى' : 'Content Marketing' ?>
                    </option>

                    <option value="Performance Marketing" <?= ($servicesdata === 'Performance Marketing') ? 'selected' : '' ?>>
                        <?= $isArForm ? 'التسويق القائم على الأداء' : 'Performance Marketing' ?>
                    </option>

                    <option value="Others" <?= ($servicesdata === 'Others') ? 'selected' : '' ?>>
                        <?= $isArForm ? 'أخرى' : 'Others' ?>
                    </option>
                </select>

            </div>
            <div class="col-12 col-md-6">
                <label for="budget"><?= $isArForm ? 'الميزانية*' : 'Budget*' ?></label>
                <select name="budget" id="budget" class="form-select">
                    <option selected disabled><?= $isArForm ? 'اختر الميزانية' : 'Select Budget' ?></option>
                    <option value="AED 3000 - 5000"><?= $isArForm ? '3000 - 5000 درهم' : 'AED 3000 - 5000' ?></option>
                    <option value="AED 5000 - 10000"><?= $isArForm ? '5000 - 10000 درهم' : 'AED 5000 - 10000' ?></option>
                    <option value="AED 10000 - 15000"><?= $isArForm ? '10000 - 15000 درهم' : 'AED 10000 - 15000' ?></option>
                    <option value="AED 15000 - 20000"><?= $isArForm ? '15000 - 20000 درهم' : 'AED 15000 - 20000' ?></option>
                    <option value="Above AED 20000"><?= $isArForm ? 'أكثر من 20000 درهم' : 'Above AED 20000' ?></option>
                </select>

            </div>

            <div class="col-md-12">
                <hr class="form-hr">
            </div>
            <div class="col-12">
                <label for="message"><?= $isArForm ? 'أي تفاصيل أخرى؟ (اختياري)' : 'Anything else? (optional)' ?></label>
                <textarea type="text" name="message" id="message" class="form-control" rows="<?php echo $textrow ?? 2; ?>"></textarea>
            </div>
            <div class="contact-btn mt-2">
                <input type="hidden" id="country" name="country" value="" />
                <input type="hidden" id="country_code" name="country_code" value="" />
                <input type="hidden" name="valid_email" id="valid_email" value="0">
                <input type="hidden" name="recaptcha_response" id="recaptchaResponse">
                <input type="hidden" name="page_url" class="page-url-field" value="">
                <input type="text" name="honeypot" id="honeypot" style="display:none;">
                <button id="api_btn" class="btn btn-blue" type="submit"><?= $isArForm ? 'إرسال' : 'Submit' ?></button>
            </div>
            <div class="col-12 d-flex justify-content-center">
                <p class="form-messege"></p>
            </div>
        </div>
    </form>
</div>
<style>
    .iti {
        position: relative;
        display: inline-block;
        width: 100% !important;
    }

    .iti--separate-dial-code .iti__selected-flag {
        background-color: rgb(242 242 242) !important;
        cursor: pointer;
    }

    .iti__country-list {
        z-index: 99999 !important;
    }

    .phone-input {
        padding-left: 95px !important;
    }
</style>
<script>
    // Real-time input restrictions and AJAX handler for multiple forms
    (function() {
        document.querySelectorAll('form').forEach(form => {
            if (form.id !== 'contact' || form.dataset.initialized) return;
            form.dataset.initialized = 'true';

            // Disable required attribute on any visually hidden inputs in this form to prevent blocking submission
            form.querySelectorAll('[required]').forEach(el => {
                if (window.getComputedStyle(el).display === 'none' || el.closest('[style*="display: none"], [style*="display:none"]') || window.getComputedStyle(el.parentElement).display === 'none') {
                    el.removeAttribute('required');
                }
            });

            // Input restrictions
            const inputRegex = {
                'name': /[^A-Za-z\s]/g,
                'company': /[^A-Za-z0-9\s&.,'-]/g,
                'designation': /[^A-Za-z\s&.,'-]/g,
                'phone': /[^0-9]/g
            };

            Object.keys(inputRegex).forEach(name => {
                const el = form.querySelector(`[name="${name}"]`);
                if (el) {
                    el.addEventListener('input', function() {
                        this.value = this.value.replace(inputRegex[name], '');
                    });
                }
            });

            // AJAX Submission
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const submitBtn = form.querySelector('button[type="submit"]');
                const messageEl = form.querySelector('.form-messege') || document.querySelector('.form-messege');

                if (!submitBtn) return;
                submitBtn.disabled = true;
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Submitting...';

                // Capture current page URL
                const currentUrl = window.location.href;
                const pageUrlField = form.querySelector('input[name="page_url"]');
                if (pageUrlField) {
                    pageUrlField.value = currentUrl;
                }

                const formData = new FormData(this);
                if (!formData.get('page_url')) {
                    formData.append('page_url', currentUrl);
                }

                if (form.closest('#customContactPopup')) {
                    formData.set('is_popup', '1');
                }

                // Append the current page URL to the end of the message
                let userMessage = (formData.get('message') || '').trim();
                const urlLine = 'Page URL: ' + currentUrl;
                if (!userMessage.includes(currentUrl)) {
                    userMessage = userMessage ? (userMessage + '\n\n' + urlLine) : urlLine;
                    formData.set('message', userMessage);
                }

                fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            if (messageEl) {
                                messageEl.textContent = data.message;
                                messageEl.className = 'form-messege success text-success alert alert-success mt-3';
                            }
                            form.reset();
                            if (data.redirect_url) setTimeout(() => window.location.href = data.redirect_url, 1500);
                        } else {
                            if (messageEl) {
                                messageEl.textContent = data.message || 'An error occurred.';
                                messageEl.className = 'form-messege error text-danger alert alert-danger mt-3';
                            }
                        }
                    })
                    .catch(err => {
                        if (messageEl) {
                            messageEl.textContent = 'Network error. Please try again.';
                            messageEl.className = 'form-messege error text-danger alert alert-danger mt-3';
                        }
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    });
            });
        });
    })();
</script>