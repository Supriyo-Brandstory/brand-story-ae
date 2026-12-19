<style>
    #careers-form {
        --cf-border: #d5dce0;
        --cf-focus: #855BFF;
        --cf-text: #111827;
        --cf-label: #1f2937;
        --cf-muted: #6b7280;
        --cf-bg: #ffffff;
        --cf-radius: 8px;
        text-align: left;
    }

    #careers-form .cf-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 16px;
    }

    #careers-form .cf-full {
        grid-column: 1 / -1;
    }

    #careers-form .cf-field {
        display: flex;
        flex-direction: column;
        margin-bottom: 0;
    }

    #careers-form .cf-field label {
        font-size: 13px;
        font-weight: 600;
        color: var(--cf-label);
        margin-bottom: 6px;
        line-height: 1.3;
        display: block;
    }

    #careers-form .cf-field .required_lable {
        color: #dc2626;
        margin-left: 2px;
    }

    #careers-form input.banner-form-field,
    #careers-form select.banner-form-field,
    #careers-form textarea.banner-form-field {
        width: 100%;
        background-color: var(--cf-bg) !important;
        border: 1px solid var(--cf-border) !important;
        border-radius: var(--cf-radius) !important;
        color: var(--cf-text) !important;
        font-size: 14px !important;
        line-height: 1.4 !important;
        padding: 10px 14px !important;
        margin: 0 !important;
        box-shadow: none !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    #careers-form input.banner-form-field,
    #careers-form select.banner-form-field {
        height: 44px !important;
    }

    #careers-form select.banner-form-field {
        appearance: none;
        -webkit-appearance: none;
        padding-right: 36px !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%234b5563' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        cursor: pointer;
    }

    #careers-form textarea.banner-form-field {
        min-height: 78px;
        resize: vertical;
    }

    #careers-form input.banner-form-field:focus,
    #careers-form select.banner-form-field:focus,
    #careers-form textarea.banner-form-field:focus {
        border-color: var(--cf-focus) !important;
        box-shadow: 0 0 0 3px rgba(133, 91, 255, 0.14) !important;
        outline: none !important;
    }

    #careers-form input.banner-form-field::placeholder,
    #careers-form textarea.banner-form-field::placeholder {
        color: #9ca3af;
        font-size: 13px;
    }

    /* Align intl-tel-input cleanly with adjacent inputs */
    #careers-form .iti {
        width: 100%;
        display: block;
    }

    #careers-form .iti__selected-flag {
        border-radius: var(--cf-radius) 0 0 var(--cf-radius);
        padding: 0 8px 0 10px;
    }

    /* File upload boxes */
    #careers-form .cf-file-wrap {
        background: var(--cf-bg);
        border: 1px dashed #bfc9d0;
        border-radius: var(--cf-radius);
        padding: 9px 12px;
        min-height: 44px;
        display: flex;
        align-items: center;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    #careers-form .cf-file-wrap:hover,
    #careers-form .cf-file-wrap:focus-within {
        border-color: var(--cf-focus);
        background: #faf8ff;
    }

    #careers-form .resume_input {
        width: 100%;
        font-size: 13px;
        color: #374151;
        cursor: pointer;
    }

    #careers-form .resume_input::file-selector-button {
        background: #f3f0ff;
        color: #5b32d6;
        border: 1px solid #ddd6fe;
        border-radius: 6px;
        padding: 5px 10px;
        margin-right: 10px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    #careers-form .resume_input::file-selector-button:hover {
        background: #e9e2ff;
    }

    #careers-form .cf-hint {
        font-size: 11.5px;
        color: var(--cf-muted);
        margin-top: 5px;
        line-height: 1.35;
    }

    #careers-form .cf-submit-wrap {
        margin-top: 6px;
    }

    #careers-form #submit-btn {
        width: 100%;
        height: 48px;
        background: #855BFF !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: var(--cf-radius) !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        letter-spacing: 0.2px;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.1s ease, box-shadow 0.2s ease;
        box-shadow: 0 6px 16px rgba(133, 91, 255, 0.22);
    }

    #careers-form #submit-btn:hover:not(:disabled) {
        background: #6f42f5 !important;
        transform: translateY(-1px);
    }

    #careers-form #submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    #careers-form #form-message {
        margin-top: 12px;
        text-align: center;
        font-size: 14px;
        font-weight: 500;
        min-height: 20px;
    }

    @media (max-width: 575px) {
        #careers-form .cf-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }
</style>

<form id="careers-form" enctype="multipart/form-data">
    <?= csrf_token() ?>
    <input type="hidden" name="country_code" value="971">
    <input type="text" name="email_sp" style="display: none;" tabindex="-1" autocomplete="off">

    <div class="cf-grid">
        <div class="cf-field cf-full">
            <label for="career_name">Full Name<span class="required_lable">*</span></label>
            <input type="text" id="career_name" name="name" placeholder="Enter your full name" class="form-control banner-form-field" required>
        </div>

        <div class="cf-field">
            <label for="career_phone">Mobile Phone<span class="required_lable">*</span></label>
            <input type="tel" id="career_phone" name="phone" class="form-control banner-form-field phone-input" maxlength="15" minlength="7" pattern="[0-9\s\-\+]{7,15}" required>
        </div>

        <div class="cf-field">
            <label for="career_email">Email<span class="required_lable">*</span></label>
            <input type="email" id="career_email" name="email" placeholder="you@example.com" onkeyup="this.value = this.value.toLowerCase();" class="form-control banner-form-field" required>
        </div>

        <div class="cf-field">
            <label for="career_gender">Gender<span class="required_lable">*</span></label>
            <select id="career_gender" name="gender" class="form-control banner-form-field" required>
                <option value="" selected disabled>Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
                <option value="Prefer not to say">Prefer not to say</option>
            </select>
        </div>

        <div class="cf-field">
            <label for="career_nationality">Nationality</label>
            <select id="career_nationality" name="nationality" class="form-control banner-form-field">
                <option value="">Select Nationality</option>
                <option value="AE|United Arab Emirates">United Arab Emirates</option>
                <option value="IN|India">India</option>
                <option value="SA|Saudi Arabia">Saudi Arabia</option>
                <option value="PK|Pakistan">Pakistan</option>
                <option value="EG|Egypt">Egypt</option>
                <option value="PH|Philippines">Philippines</option>
                <option value="GB|United Kingdom">United Kingdom</option>
                <option value="US|United States">United States</option>
                <option value="CA|Canada">Canada</option>
                <option value="AU|Australia">Australia</option>
                <option value="BD|Bangladesh">Bangladesh</option>
                <option value="LK|Sri Lanka">Sri Lanka</option>
                <option value="NP|Nepal">Nepal</option>
                <option value="JO|Jordan">Jordan</option>
                <option value="LB|Lebanon">Lebanon</option>
                <option value="OM|Oman">Oman</option>
                <option value="QA|Qatar">Qatar</option>
                <option value="KW|Kuwait">Kuwait</option>
                <option value="BH|Bahrain">Bahrain</option>
                <option value="ZA|South Africa">South Africa</option>
                <option value="NG|Nigeria">Nigeria</option>
                <option value="KE|Kenya">Kenya</option>
                <option value="DE|Germany">Germany</option>
                <option value="FR|France">France</option>
                <option value="IT|Italy">Italy</option>
                <option value="ES|Spain">Spain</option>
                <option value="SG|Singapore">Singapore</option>
                <option value="MY|Malaysia">Malaysia</option>
                <option value="ID|Indonesia">Indonesia</option>
            </select>
        </div>

        <div class="cf-field">
            <label for="career_resume">Resume<span class="required_lable">*</span></label>
            <div class="cf-file-wrap">
                <input type="file" id="career_resume" name="resume" accept=".doc,.docx,.pdf,.rtf,.odt,.txt" class="form-control-file resume_input" required>
            </div>
            <span class="cf-hint">Accepted: .doc, .pdf, .docx, .rtf, .odt (max 10MB)</span>
        </div>

        <div class="cf-field">
            <label for="career_additional_docs">Additional Documents</label>
            <div class="cf-file-wrap">
                <input type="file" id="career_additional_docs" name="additional_documents" accept=".doc,.docx,.pdf,.rtf,.odt,.txt,.png,.jpg,.jpeg" class="form-control-file resume_input">
            </div>
            <span class="cf-hint">Portfolio, cover letter, etc. (optional)</span>
        </div>

        <div class="cf-field cf-full">
            <label for="career_dob">Date of Birth</label>
            <input type="date" id="career_dob" name="dob" class="form-control banner-form-field">
        </div>

        <div class="cf-field">
            <label for="career_exp_years">Experience – Years</label>
            <input type="number" id="career_exp_years" name="experience_years" min="0" max="60" step="1" placeholder="e.g. 3" class="form-control banner-form-field">
        </div>

        <div class="cf-field">
            <label for="career_exp_months">Experience – Months</label>
            <input type="number" id="career_exp_months" name="experience_months" min="0" max="11" step="1" placeholder="0–11" class="form-control banner-form-field">
        </div>

        <div class="cf-field">
            <label for="career_current_salary">Current Salary (INR)</label>
            <input type="number" id="career_current_salary" name="current_salary" min="0" step="any" placeholder="e.g. 600000" class="form-control banner-form-field">
        </div>

        <div class="cf-field">
            <label for="career_expected_salary">Expected Salary (INR)</label>
            <input type="number" id="career_expected_salary" name="expected_salary" min="0" step="any" placeholder="e.g. 800000" class="form-control banner-form-field">
        </div>

        <div class="cf-field">
            <label for="career_available_to_join">Available To Join (in days)</label>
            <input type="number" id="career_available_to_join" name="available_to_join" min="0" step="1" placeholder="e.g. 30" class="form-control banner-form-field">
        </div>

        <div class="cf-field">
            <label for="career_location">Current Location</label>
            <input type="text" id="career_location" name="current_location" placeholder="City, Country" class="form-control banner-form-field">
        </div>

        <div class="cf-field cf-full">
            <label for="career_exp_details">Experience Details</label>
            <textarea id="career_exp_details" name="experience_details" rows="2" placeholder="Companies, roles, dates" class="form-control banner-form-field"></textarea>
        </div>

        <div class="cf-field cf-full">
            <label for="career_edu_details">Education Details</label>
            <textarea id="career_edu_details" name="education_details" rows="2" placeholder="Degree, institution, year" class="form-control banner-form-field"></textarea>
        </div>

        <div class="cf-field cf-full">
            <label for="career_skills">Skills</label>
            <textarea id="career_skills" name="skills" rows="2" placeholder="List your key skills, separated by commas" class="form-control banner-form-field"></textarea>
        </div>

        <div class="cf-field cf-full cf-submit-wrap">
            <button type="submit" id="submit-btn" class="get-quote-btn btn btn-all btn-blue">Submit Application</button>
        </div>
    </div>

    <div id="form-message"></div>
</form>

<script>
    document.getElementById('careers-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const formData = new FormData(form);
        const submitBtn = document.getElementById('submit-btn');
        const messageDiv = document.getElementById('form-message');

        submitBtn.disabled = true;
        submitBtn.innerText = 'Submitting...';
        messageDiv.innerText = '';

        fetch('<?= route('careers.submit') ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    messageDiv.style.color = 'green';
                    messageDiv.innerText = data.message;
                    form.reset();
                } else {
                    messageDiv.style.color = 'red';
                    messageDiv.innerText = data.message;
                }
            })
            .catch(error => {
                messageDiv.style.color = 'red';
                messageDiv.innerText = 'An error occurred. Please try again.';
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerText = 'Submit Application';
            });
    });
</script>