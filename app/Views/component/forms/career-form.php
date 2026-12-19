<form id="careers-form" enctype="multipart/form-data">
    <?= csrf_token() ?>
    <input type="hidden" name="country_code" value="971">
    <input type="text" name="email_sp" style="display: none;" tabindex="-1" autocomplete="off">

    <div class="form-group">
        <label for="career_name">Full Name<span class="required_lable">*</span></label>
        <input type="text" id="career_name" name="name" class="form-control banner-form-field" required>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="career_phone">Mobile Phone<span class="required_lable">*</span></label>
                <input type="tel" id="career_phone" name="phone" class="form-control banner-form-field phone-input" maxlength="15" minlength="7" pattern="[0-9\s\-\+]{7,15}" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="career_email">Email<span class="required_lable">*</span></label>
                <input type="email" id="career_email" name="email" onkeyup="this.value = this.value.toLowerCase();" class="form-control banner-form-field" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="career_gender">Gender<span class="required_lable">*</span></label>
                <select id="career_gender" name="gender" class="form-control banner-form-field" required>
                    <option value="" selected disabled>Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                    <option value="Prefer not to say">Prefer not to say</option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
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
        </div>
    </div>

    <div class="form-group">
        <label for="career_resume">Resume<span class="required_lable">*</span></label>
        <input type="file" id="career_resume" name="resume" accept=".doc,.docx,.pdf,.rtf,.odt,.txt" class="form-control-file resume_input" required>
        <small class="form-text text-muted d-block mt-1">Upload resume (.doc, .pdf, .docx, .rtf, .odt), max 10MB</small>
    </div>

    <div class="form-group">
        <label for="career_additional_docs">Additional Documents</label>
        <input type="file" id="career_additional_docs" name="additional_documents" accept=".doc,.docx,.pdf,.rtf,.odt,.txt,.png,.jpg,.jpeg" class="form-control-file resume_input">
    </div>

    <div class="form-group">
        <label for="career_dob">Date of Birth</label>
        <input type="date" id="career_dob" name="dob" class="form-control banner-form-field">
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="career_exp_years">Experience – Years</label>
                <input type="number" id="career_exp_years" name="experience_years" min="0" max="60" step="1" class="form-control banner-form-field">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="career_exp_months">Experience – Months</label>
                <input type="number" id="career_exp_months" name="experience_months" min="0" max="11" step="1" placeholder="0–11" class="form-control banner-form-field">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="career_current_salary">Current Salary (INR)</label>
                <input type="number" id="career_current_salary" name="current_salary" min="0" step="any" class="form-control banner-form-field">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="career_expected_salary">Expected Salary (INR)</label>
                <input type="number" id="career_expected_salary" name="expected_salary" min="0" step="any" class="form-control banner-form-field">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="career_available_to_join">Available To Join (in days)</label>
                <input type="number" id="career_available_to_join" name="available_to_join" min="0" step="1" class="form-control banner-form-field">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="career_location">Current Location</label>
                <input type="text" id="career_location" name="current_location" class="form-control banner-form-field">
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="career_exp_details">Experience Details</label>
        <textarea id="career_exp_details" name="experience_details" rows="2" placeholder="Companies, roles, dates" class="form-control banner-form-field"></textarea>
    </div>

    <div class="form-group">
        <label for="career_edu_details">Education Details</label>
        <textarea id="career_edu_details" name="education_details" rows="2" placeholder="Degree, institution, year" class="form-control banner-form-field"></textarea>
    </div>

    <div class="form-group">
        <label for="career_skills">Skills</label>
        <textarea id="career_skills" name="skills" rows="2" placeholder="List your key skills, separated by commas" class="form-control banner-form-field"></textarea>
    </div>

    <div class="form-group text-center">
        <button type="submit" id="submit-btn" class="get-quote-btn btn btn-all btn-blue">Submit</button>
    </div>
    <div id="form-message" style="margin-top: 10px; text-align: center;"></div>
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
                submitBtn.innerText = 'Submit';
            });
    });
</script>