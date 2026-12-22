<style>
    .career-form-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06);
        padding: 32px;
        font-family: 'Roboto', sans-serif;
    }
    .career-form-header {
        border-bottom: 1px solid #eef0f3;
        padding-bottom: 18px;
        margin-bottom: 24px;
    }
    .career-form-header h2 {
        font-family: 'Lora', serif;
        font-size: 25px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 6px;
    }
    .career-form-header p {
        color: #6b7280;
        margin: 0;
        font-size: 14px;
    }
    .career-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 20px;
    }
    .career-field {
        display: flex;
        flex-direction: column;
    }
    .career-field.full-width {
        grid-column: 1 / -1;
    }
    .career-label {
        font-size: 14px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 6px;
    }
    .career-label .req {
        color: #dc2626;
        margin-left: 2px;
    }
    .career-hint {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
    }
    .career-input,
    .career-select,
    .career-textarea {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 0 14px;
        font-size: 14px;
        color: #111827;
        background-color: #ffffff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .career-input,
    .career-select {
        height: 46px;
    }
    .career-textarea {
        padding: 12px 14px;
        min-height: 98px;
        resize: vertical;
    }
    .career-input:focus,
    .career-select:focus,
    .career-textarea:focus {
        outline: none;
        border-color: #E43D12;
        box-shadow: 0 0 0 3px rgba(228, 61, 18, 0.12);
    }
    .career-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 38px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%234b5563' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px 16px;
    }
    .career-phone-group {
        display: flex;
        align-items: stretch;
        width: 100%;
    }
    .career-phone-code {
        width: 118px;
        flex-shrink: 0;
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
        border-right: 0;
        background-color: #f9fafb;
        font-weight: 500;
    }
    .career-phone-number {
        flex: 1;
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }
    .career-file-box {
        position: relative;
        border: 1.5px dashed #cbd5e1;
        border-radius: 10px;
        background: #f8fafc;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        min-height: 54px;
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease;
    }
    .career-file-box:hover {
        border-color: #E43D12;
        background: #fff7f5;
    }
    .career-file-box input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }
    .career-file-info {
        display: flex;
        align-items: center;
        gap: 10px;
        overflow: hidden;
        min-width: 0;
    }
    .career-file-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #fff0eb;
        color: #E43D12;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .career-file-name {
        font-size: 13px;
        color: #374151;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .career-file-btn {
        font-size: 12px;
        font-weight: 600;
        color: #E43D12;
        background: #ffffff;
        border: 1px solid #f8c6b8;
        padding: 5px 10px;
        border-radius: 6px;
        flex-shrink: 0;
    }
    .career-submit-btn {
        background: #E43D12;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 13px 28px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s ease;
        min-width: 210px;
    }
    .career-submit-btn:hover {
        background: #c7320d;
    }
    .career-submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }
    .career-hp {
        position: absolute;
        left: -9999px;
        width: 1px;
        height: 1px;
        overflow: hidden;
    }
    .career-alert {
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 20px;
        font-size: 14px;
        display: none;
    }
    .career-alert.success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }
    .career-alert.error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }
    .career-field-error {
        display: none;
        color: #dc2626;
        font-size: 12.5px;
        font-weight: 500;
        margin-top: 5px;
    }
    .career-input.is-invalid,
    .career-select.is-invalid,
    .career-textarea.is-invalid,
    .career-file-box.is-invalid {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
    }
    @media (max-width: 767px) {
        .career-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
        .career-form-card {
            padding: 20px 16px;
        }
        .career-form-header h2 {
            font-size: 22px;
        }
        .career-submit-btn {
            width: 100%;
            min-width: 0;
        }
    }
    @media (max-width: 480px) {
        .career-phone-code {
            width: 96px;
            padding-left: 10px;
            padding-right: 28px;
            font-size: 13px;
        }
        .career-file-box {
            padding: 10px 12px;
        }
    }
</style>

<div class="career-form-card">
    <div class="career-form-header">
        <h2>{{ !empty($job) ? 'Apply for ' . $job->title : 'Job Application Form' }}</h2>
        <p>Fill in your details below to apply. Fields marked with <span class="text-danger">*</span> are required.</p>
    </div>

    <div id="careerAlertBox" class="career-alert"></div>

    <form id="careerApplicationForm" action="{{ route('careers.apply') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if (!empty($job))
            <input type="hidden" name="career_job_id" value="{{ $job->id }}">
        @endif

        <!-- Honeypot -->
        <div class="career-hp" aria-hidden="true">
            <label for="website_url">Leave this field empty</label>
            <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
        </div>

        <div class="career-grid">
            <!-- 1. Full Name * -->
            <div class="career-field">
                <label for="full_name" class="career-label">Full Name <span class="req">*</span></label>
                <input type="text" name="full_name" id="full_name" class="career-input" placeholder="Enter your full name" required>
                <div class="career-field-error" data-error-for="full_name"></div>
            </div>

            <!-- 2. Mobile Phone * -->
            <div class="career-field">
                <label for="phone" class="career-label">Mobile Phone <span class="req">*</span></label>
                <div class="career-phone-group">
                    <select name="phone_country_code" id="phone_country_code" class="career-select career-phone-code" aria-label="Country Code">
                        <option value="+91" data-iso="IN" selected>IN +91</option>
                        <option value="+971" data-iso="AE">AE +971</option>
                        <option value="+1" data-iso="US">US +1</option>
                        <option value="+44" data-iso="GB">UK +44</option>
                        <option value="+65" data-iso="SG">SG +65</option>
                        <option value="+61" data-iso="AU">AU +61</option>
                        <option value="+966" data-iso="SA">SA +966</option>
                        <option value="+974" data-iso="QA">QA +974</option>
                    </select>
                    <input type="hidden" name="phone_country_iso" id="phone_country_iso" value="IN">
                    <input type="tel" name="phone" id="phone" class="career-input career-phone-number" placeholder="98765 43210" required>
                </div>
                <div class="career-field-error" data-error-for="phone"></div>
            </div>

            <!-- 3. Email * -->
            <div class="career-field">
                <label for="email" class="career-label">Email <span class="req">*</span></label>
                <input type="email" name="email" id="email" class="career-input" placeholder="you@example.com" required>
                <div class="career-field-error" data-error-for="email"></div>
            </div>

            <!-- 4. Gender * -->
            <div class="career-field">
                <label for="gender" class="career-label">Gender <span class="req">*</span></label>
                <select name="gender" id="gender" class="career-select" required>
                    <option value="">Select gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                    <option value="Prefer not to say">Prefer not to say</option>
                </select>
                <div class="career-field-error" data-error-for="gender"></div>
            </div>

            <!-- 5. Nationality -->
            <div class="career-field full-width">
                <label for="nationality" class="career-label">Nationality</label>
                <select name="nationality" id="nationality" class="career-select">
                    <option value="">Select nationality</option>
                    <option value="India" data-code="IN">India</option>
                    <option value="United Arab Emirates" data-code="AE">United Arab Emirates</option>
                    <option value="United States" data-code="US">United States</option>
                    <option value="United Kingdom" data-code="GB">United Kingdom</option>
                    <option value="Singapore" data-code="SG">Singapore</option>
                    <option value="Australia" data-code="AU">Australia</option>
                    <option value="Canada" data-code="CA">Canada</option>
                    <option value="Saudi Arabia" data-code="SA">Saudi Arabia</option>
                    <option value="Qatar" data-code="QA">Qatar</option>
                    <option value="Malaysia" data-code="MY">Malaysia</option>
                    <option value="Nepal" data-code="NP">Nepal</option>
                    <option value="Bangladesh" data-code="BD">Bangladesh</option>
                    <option value="Sri Lanka" data-code="LK">Sri Lanka</option>
                </select>
                <input type="hidden" name="nationality_code" id="nationality_code" value="">
                <div class="career-field-error" data-error-for="nationality"></div>
            </div>

            <!-- 6. Resume * -->
            <div class="career-field">
                <label for="resume" class="career-label">Resume <span class="req">*</span></label>
                <div class="career-file-box" id="resumeBox">
                    <div class="career-file-info">
                        <span class="career-file-icon"><i class="fa-solid fa-file-arrow-up"></i></span>
                        <span class="career-file-name" id="resumeFileName">Choose resume file...</span>
                    </div>
                    <span class="career-file-btn">Browse</span>
                    <input type="file" name="resume" id="resume" accept=".doc,.pdf,.docx,.rtf,.odt" required>
                </div>
                <span class="career-hint">Upload resume (.doc, .pdf, .docx, .rtf, .odt), max 10MB</span>
                <div class="career-field-error" data-error-for="resume"></div>
            </div>

            <!-- 7. Additional Documents -->
            <div class="career-field">
                <label for="additional_documents" class="career-label">Additional Documents</label>
                <div class="career-file-box" id="additionalDocsBox">
                    <div class="career-file-info">
                        <span class="career-file-icon"><i class="fa-solid fa-paperclip"></i></span>
                        <span class="career-file-name" id="additionalFileName">Optional portfolio or certificates...</span>
                    </div>
                    <span class="career-file-btn">Browse</span>
                    <input type="file" name="additional_documents" id="additional_documents" accept=".doc,.pdf,.docx,.rtf,.odt,.jpg,.jpeg,.png,.webp,.zip">
                </div>
                <span class="career-hint">Optional (portfolio, certificates, etc.), max 10MB</span>
                <div class="career-field-error" data-error-for="additional_documents"></div>
            </div>

            <!-- 8. Date of Birth -->
            <div class="career-field">
                <label for="date_of_birth" class="career-label">Date of Birth</label>
                <input type="date" name="date_of_birth" id="date_of_birth" class="career-input">
                <div class="career-field-error" data-error-for="date_of_birth"></div>
            </div>

            <!-- 9. Experience – Years -->
            <div class="career-field">
                <label for="experience_years" class="career-label">Experience – Years</label>
                <input type="number" name="experience_years" id="experience_years" class="career-input" min="0" max="60" placeholder="e.g. 3">
                <div class="career-field-error" data-error-for="experience_years"></div>
            </div>

            <!-- 10. Experience – Months -->
            <div class="career-field">
                <label for="experience_months" class="career-label">Experience – Months</label>
                <input type="number" name="experience_months" id="experience_months" class="career-input" min="0" max="11" placeholder="0–11">
                <div class="career-field-error" data-error-for="experience_months"></div>
            </div>

            <!-- 11. Current Salary (INR) -->
            <div class="career-field">
                <label for="current_salary" class="career-label">Current Salary (INR)</label>
                <input type="number" name="current_salary" id="current_salary" class="career-input" min="0" placeholder="e.g. 450000">
                <div class="career-field-error" data-error-for="current_salary"></div>
            </div>

            <!-- 12. Expected Salary (INR) -->
            <div class="career-field">
                <label for="expected_salary" class="career-label">Expected Salary (INR)</label>
                <input type="number" name="expected_salary" id="expected_salary" class="career-input" min="0" placeholder="e.g. 600000">
                <div class="career-field-error" data-error-for="expected_salary"></div>
            </div>

            <!-- 13. Available To Join (in days) -->
            <div class="career-field">
                <label for="available_to_join_days" class="career-label">Available To Join (in days)</label>
                <input type="number" name="available_to_join_days" id="available_to_join_days" class="career-input" min="0" max="365" placeholder="e.g. 15">
                <div class="career-field-error" data-error-for="available_to_join_days"></div>
            </div>

            <!-- 14. Current Location -->
            <div class="career-field full-width">
                <label for="current_location" class="career-label">Current Location</label>
                <input type="text" name="current_location" id="current_location" class="career-input" placeholder="City, State">
                <div class="career-field-error" data-error-for="current_location"></div>
            </div>

            <!-- 15. Experience Details -->
            <div class="career-field full-width">
                <label for="experience_details" class="career-label">Experience Details</label>
                <textarea name="experience_details" id="experience_details" class="career-textarea" placeholder="Companies, roles, dates"></textarea>
                <div class="career-field-error" data-error-for="experience_details"></div>
            </div>

            <!-- 16. Education Details -->
            <div class="career-field full-width">
                <label for="education_details" class="career-label">Education Details</label>
                <textarea name="education_details" id="education_details" class="career-textarea" placeholder="Degree, institution, year"></textarea>
                <div class="career-field-error" data-error-for="education_details"></div>
            </div>

            <!-- 17. Skills -->
            <div class="career-field full-width">
                <label for="skills" class="career-label">Skills</label>
                <textarea name="skills" id="skills" class="career-textarea" placeholder="List your key skills, separated by commas"></textarea>
                <div class="career-field-error" data-error-for="skills"></div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            <button type="submit" id="careerSubmitBtn" class="career-submit-btn">
                Submit Application
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('careerApplicationForm');
    if (!form) return;

    const alertBox = document.getElementById('careerAlertBox');
    const submitBtn = document.getElementById('careerSubmitBtn');
    const phoneCodeSelect = document.getElementById('phone_country_code');
    const phoneIsoInput = document.getElementById('phone_country_iso');
    const nationalitySelect = document.getElementById('nationality');
    const nationalityCodeInput = document.getElementById('nationality_code');
    const resumeInput = document.getElementById('resume');
    const additionalInput = document.getElementById('additional_documents');

    if (phoneCodeSelect && phoneIsoInput) {
        phoneCodeSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            phoneIsoInput.value = selected.getAttribute('data-iso') || 'IN';
        });
    }

    if (nationalitySelect && nationalityCodeInput) {
        nationalitySelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            nationalityCodeInput.value = selected.getAttribute('data-code') || '';
        });
    }

    function clearFieldErrors() {
        form.querySelectorAll('.career-field-error').forEach(function (el) {
            el.textContent = '';
            el.style.display = 'none';
        });
        form.querySelectorAll('.is-invalid').forEach(function (el) {
            el.classList.remove('is-invalid');
        });
    }

    function clearSingleFieldError(fieldName) {
        const errEl = form.querySelector('[data-error-for="' + fieldName + '"]');
        if (errEl) {
            errEl.textContent = '';
            errEl.style.display = 'none';
        }
        const inputEl = form.querySelector('[name="' + fieldName + '"]');
        if (inputEl) {
            inputEl.classList.remove('is-invalid');
            const fileBox = inputEl.closest('.career-file-box');
            if (fileBox) fileBox.classList.remove('is-invalid');
        }
    }

    function setFieldError(fieldName, message) {
        const errEl = form.querySelector('[data-error-for="' + fieldName + '"]');
        if (errEl) {
            errEl.textContent = message;
            errEl.style.display = 'block';
        }
        const inputEl = form.querySelector('[name="' + fieldName + '"]');
        if (inputEl) {
            const fileBox = inputEl.closest('.career-file-box');
            if (fileBox) {
                fileBox.classList.add('is-invalid');
            } else {
                inputEl.classList.add('is-invalid');
            }
        }
    }

    function bindFileLabel(input, labelId, defaultText) {
        if (!input) return;
        const labelEl = document.getElementById(labelId);
        input.addEventListener('change', function () {
            clearSingleFieldError(this.name);
            const file = this.files && this.files[0];
            if (!file) {
                labelEl.textContent = defaultText;
                return;
            }
            if (file.size > 10 * 1024 * 1024) {
                setFieldError(this.name, 'File "' + file.name + '" exceeds the 10MB limit.');
                this.value = '';
                labelEl.textContent = defaultText;
                return;
            }
            labelEl.textContent = file.name;
        });
    }

    bindFileLabel(resumeInput, 'resumeFileName', 'Choose resume file...');
    bindFileLabel(additionalInput, 'additionalFileName', 'Optional portfolio or certificates...');

    form.querySelectorAll('input, select, textarea').forEach(function (el) {
        el.addEventListener('input', function () {
            if (this.name) clearSingleFieldError(this.name);
        });
        el.addEventListener('change', function () {
            if (this.name) clearSingleFieldError(this.name);
        });
    });

    function showAlert(type, html) {
        alertBox.className = 'career-alert ' + type;
        alertBox.innerHTML = html;
        alertBox.style.display = 'block';
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        alertBox.style.display = 'none';
        clearFieldErrors();

        const originalBtnText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Submitting...';

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async function (res) {
            const data = await res.json();
            if (!res.ok) {
                if (data.errors) {
                    let firstInvalid = null;
                    Object.keys(data.errors).forEach(function (field) {
                        const msg = Array.isArray(data.errors[field]) ? data.errors[field][0] : data.errors[field];
                        setFieldError(field, msg);
                        if (!firstInvalid) {
                            firstInvalid = form.querySelector('[data-error-for="' + field + '"]') || form.querySelector('[name="' + field + '"]');
                        }
                    });
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                } else {
                    const errMsg = data.message || 'Please check the form and try again.';
                    showAlert('error', errMsg);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Error', text: errMsg, confirmButtonColor: '#E43D12' });
                    }
                }
                return;
            }

            const successMsg = data.message || 'Your application has been submitted.';
            showAlert('success', '<strong>Success!</strong> ' + successMsg);
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'success', title: 'Application Submitted!', text: successMsg, confirmButtonColor: '#E43D12' });
            }
            form.reset();
            document.getElementById('resumeFileName').textContent = 'Choose resume file...';
            document.getElementById('additionalFileName').textContent = 'Optional portfolio or certificates...';
            if (phoneIsoInput) phoneIsoInput.value = 'IN';
            if (nationalityCodeInput) nationalityCodeInput.value = '';
        })
        .catch(function () {
            showAlert('error', 'Something went wrong while submitting your application. Please try again.');
        })
        .finally(function () {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        });
    });
});
</script>
