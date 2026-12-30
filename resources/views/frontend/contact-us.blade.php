@extends('frontend.layout.appLayout')
@section('content')
    <style>
        .contact-container {
            padding: 52px 80px;
            background: #f8f9fa;
            font-family: 'Roboto', sans-serif;
        }
        .contact-info {
            padding: 0 24px 0 0;
            border-radius: 8px;
        }
        h2.card-heading {
            font-family: 'Lora', serif;
            text-align: left;
            margin-bottom: 16px;
        }
        i.fa {
            color: #E43D12;
            margin-right: 5px;
        }
        .ainfo {
            text-decoration: unset;
            color: #1f2937;
        }
        .contact-forms-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
            padding: 28px;
        }
        .contact-tabs-nav {
            display: flex;
            gap: 10px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 14px;
            margin-bottom: 22px;
        }
        .contact-tab-btn {
            flex: 1;
            border: 1px solid #d1d5db;
            background: #f9fafb;
            color: #374151;
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .contact-tab-btn.active {
            background: #E43D12;
            border-color: #E43D12;
            color: #ffffff;
        }
        .contact-form-panel {
            display: none;
        }
        .contact-form-panel.active {
            display: block;
        }
        .cf-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px 16px;
        }
        .cf-field {
            display: flex;
            flex-direction: column;
        }
        .cf-field.full {
            grid-column: 1 / -1;
        }
        .cf-label {
            font-size: 13.5px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 5px;
        }
        .cf-label .req {
            color: #dc2626;
        }
        .cf-input,
        .cf-select,
        .cf-textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 0 12px;
            font-size: 14px;
            color: #111827;
            background-color: #ffffff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .cf-input,
        .cf-select {
            height: 44px;
        }
        .cf-textarea {
            padding: 10px 12px;
            min-height: 92px;
            resize: vertical;
        }
        .cf-input:focus,
        .cf-select:focus,
        .cf-textarea:focus {
            outline: none;
            border-color: #E43D12;
            box-shadow: 0 0 0 3px rgba(228, 61, 18, 0.12);
        }
        .cf-input.is-invalid,
        .cf-select.is-invalid,
        .cf-textarea.is-invalid {
            border-color: #dc2626 !important;
        }
        .cf-error {
            display: none;
            color: #dc2626;
            font-size: 12px;
            margin-top: 4px;
        }
        .cf-section-divider {
            grid-column: 1 / -1;
            font-family: 'Lora', serif;
            font-size: 17px;
            font-weight: 700;
            color: #1a1a1a;
            border-top: 1px solid #eef0f3;
            padding-top: 14px;
            margin-top: 4px;
        }
        .cf-file-box {
            position: relative;
            border: 1.5px dashed #cbd5e1;
            border-radius: 8px;
            background: #f8fafc;
            padding: 11px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            cursor: pointer;
        }
        .cf-file-box:hover {
            border-color: #E43D12;
            background: #fff7f5;
        }
        .cf-file-box input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .cf-file-name {
            font-size: 13px;
            color: #374151;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .cf-file-btn {
            font-size: 12px;
            font-weight: 600;
            color: #E43D12;
            background: #ffffff;
            border: 1px solid #f8c6b8;
            padding: 4px 10px;
            border-radius: 6px;
            flex-shrink: 0;
        }
        .cf-hp {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }
        .contact-btn {
            background: #E43D12;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 13px 20px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .contact-btn:hover {
            background: #c7320d;
        }
        .contact-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        @media (max-width: 991px) {
            .contact-container {
                padding: 40px 24px;
            }
            .contact-info {
                padding: 0 0 28px 0;
            }
        }
        @media (max-width: 767px) {
            .contact-container {
                padding: 28px 16px;
            }
            .contact-forms-card {
                padding: 20px 16px;
            }
            .cf-grid {
                grid-template-columns: 1fr;
            }
            .contact-tabs-nav {
                flex-direction: column;
            }
        }
    </style>

    <section class="carousel-section">
        <div id="imageCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('frontend/Images/new/contact-1.webp') }}"
                        alt="Get in Touch with Brand Signages – Your Trusted Sign Board Manufacturer" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <div class="contact-container">
        <div class="row align-items-start g-4">
            <!-- Left: Contact Info -->
            <div class="col-lg-5 contact-info">
                <h2 class="card-heading">Get in Touch with Brand Signages</h2>
                <p class="brand-description">Contact Brand Signages, India's leading sign board manufacturer, for
                    high-quality custom acrylic, neon, metal, LED sign boards and digital signage solutions. Let’s bring
                    your brand to life!</p>
                <div class="process-card">
                    <h3>Contact Info</h3>
                    <p><a href="mailto:sales@brandsignages.com" class="ainfo"><i class="fa fa-envelope" aria-hidden="true"></i> sales@brandsignages.com</a></p>
                    <p><a href="tel:+91 8006606080" class="ainfo"><i class="fa fa-phone" aria-hidden="true"></i> +91 8006606080</a></p>
                    <p>
                        <a href="https://g.co/kgs/6RzVfm1" class="ainfo">
                            <span><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                            <span>Brand Signages, 5th Floor, BrandStory Ventures, Surya Chambers, 34, Domlur I Stage, Amarjyoti Layout, Domlur, Bengaluru, Karnataka 560071</span>
                        </a>
                    </p>
                </div>
            </div>

            <!-- Right: Two Contact Forms (Project Enquiry + Business Registration) -->
            <div class="col-lg-7">
                <div class="contact-forms-card">
                    <div class="contact-tabs-nav" role="tablist">
                        <button type="button" class="contact-tab-btn active" data-target="panel-enquiry">
                            Project Enquiry
                        </button>
                        <button type="button" class="contact-tab-btn" data-target="panel-partner">
                            Register Your Business
                        </button>
                    </div>

                    <!-- Form 1: Project Enquiry -->
                    <div id="panel-enquiry" class="contact-form-panel active">
                        <form class="js-contact-ajax-form" action="{{ route('contact.store') }}" method="POST" novalidate>
                            @csrf
                            <input type="hidden" name="form_type" value="enquiry">
                            <div class="cf-hp" aria-hidden="true">
                                <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="cf-grid">
                                <div class="cf-field">
                                    <label class="cf-label">Full Name <span class="req">*</span></label>
                                    <input type="text" class="cf-input" name="first_name" placeholder="Enter your full name" required>
                                    <div class="cf-error" data-error-for="first_name"></div>
                                </div>

                                <div class="cf-field">
                                    <label class="cf-label">Company / Brand Name</label>
                                    <input type="text" class="cf-input" name="company_name" placeholder="Company or brand name">
                                    <div class="cf-error" data-error-for="company_name"></div>
                                </div>

                                <div class="cf-field">
                                    <label class="cf-label">WhatsApp Number <span class="req">*</span></label>
                                    <input type="tel" class="cf-input" name="phone_number" placeholder="+91 98765 43210" required>
                                    <div class="cf-error" data-error-for="phone_number"></div>
                                </div>

                                <div class="cf-field">
                                    <label class="cf-label">Email Address</label>
                                    <input type="email" class="cf-input" name="email" placeholder="you@company.com">
                                    <div class="cf-error" data-error-for="email"></div>
                                </div>

                                <div class="cf-field">
                                    <label class="cf-label">Project Location <span class="req">*</span></label>
                                    <input type="text" class="cf-input" name="location" placeholder="City, State" required>
                                    <div class="cf-error" data-error-for="location"></div>
                                </div>

                                <div class="cf-field">
                                    <label class="cf-label">Estimated Budget (INR)</label>
                                    <select name="budget" class="cf-select">
                                        <option value="">Select estimated budget</option>
                                        <option value="Below ₹10,000">Below ₹10,000</option>
                                        <option value="₹10,000 – ₹25,000">₹10,000 – ₹25,000</option>
                                        <option value="₹25,000 – ₹50,000">₹25,000 – ₹50,000</option>
                                        <option value="₹50,000 – ₹1,00,000">₹50,000 – ₹1,00,000</option>
                                        <option value="₹1,00,000+">₹1,00,000+</option>
                                    </select>
                                    <div class="cf-error" data-error-for="budget"></div>
                                </div>

                                <div class="cf-field full">
                                    <label class="cf-label">Tell Us About Your Requirements <span class="req">*</span></label>
                                    <textarea class="cf-textarea" name="message" placeholder="Describe signage type, dimensions, quantity, and timeline..." required></textarea>
                                    <div class="cf-error" data-error-for="message"></div>
                                </div>
                            </div>

                            <button type="submit" class="contact-btn w-100 mt-3">Submit Enquiry</button>
                        </form>
                    </div>

                    <!-- Form 2: Business / Partner Registration -->
                    <div id="panel-partner" class="contact-form-panel">
                        <form class="js-contact-ajax-form" action="{{ route('contact.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf
                            <input type="hidden" name="form_type" value="partner">
                            <div class="cf-hp" aria-hidden="true">
                                <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="cf-grid">
                                <div class="cf-field">
                                    <label class="cf-label">Full Name <span class="req">*</span></label>
                                    <input type="text" class="cf-input" name="first_name" placeholder="Enter your full name" required>
                                    <div class="cf-error" data-error-for="first_name"></div>
                                </div>

                                <div class="cf-field">
                                    <label class="cf-label">Business Name <span class="req">*</span></label>
                                    <input type="text" class="cf-input" name="business_name" placeholder="Registered business name" required>
                                    <div class="cf-error" data-error-for="business_name"></div>
                                </div>

                                <div class="cf-field">
                                    <label class="cf-label">Phone / WhatsApp Number <span class="req">*</span></label>
                                    <input type="tel" class="cf-input" name="phone_number" placeholder="+91 98765 43210" required>
                                    <div class="cf-error" data-error-for="phone_number"></div>
                                </div>

                                <div class="cf-field">
                                    <label class="cf-label">Email Address <span class="req">*</span></label>
                                    <input type="email" class="cf-input" name="email" placeholder="business@example.com" required>
                                    <div class="cf-error" data-error-for="email"></div>
                                </div>

                                <div class="cf-field">
                                    <label class="cf-label">Business Location <span class="req">*</span></label>
                                    <input type="text" class="cf-input" name="location" placeholder="City, State" required>
                                    <div class="cf-error" data-error-for="location"></div>
                                </div>

                                <div class="cf-field">
                                    <label class="cf-label">Company Website</label>
                                    <input type="text" class="cf-input" name="company_website" placeholder="https://example.com">
                                    <div class="cf-error" data-error-for="company_website"></div>
                                </div>

                                <div class="cf-section-divider">Business Information</div>

                                <div class="cf-field">
                                    <label class="cf-label">Nature of Business <span class="req">*</span></label>
                                    <select name="nature_of_business" class="cf-select" required>
                                        <option value="">Select nature of business</option>
                                        <option value="Manufacturing & Fabrication">Manufacturing &amp; Fabrication</option>
                                        <option value="Material & Component Supply">Material &amp; Component Supply</option>
                                        <option value="Printing & Visual Branding">Printing &amp; Visual Branding</option>
                                        <option value="Digital Signage & Display Solutions">Digital Signage &amp; Display Solutions</option>
                                        <option value="Installation & Maintenance">Installation &amp; Maintenance</option>
                                        <option value="Dealership & Distribution">Dealership &amp; Distribution</option>
                                        <option value="Design & Advertising Services">Design &amp; Advertising Services</option>
                                        <option value="Other Business Services">Other Business Services</option>
                                    </select>
                                    <div class="cf-error" data-error-for="nature_of_business"></div>
                                </div>

                                <div class="cf-field">
                                    <label class="cf-label">Years in Business</label>
                                    <select name="years_in_business" class="cf-select">
                                        <option value="">Select experience</option>
                                        <option value="Less than 1 year">Less than 1 year</option>
                                        <option value="1–3 years">1–3 years</option>
                                        <option value="3–5 years">3–5 years</option>
                                        <option value="5–10 years">5–10 years</option>
                                        <option value="10–20 years">10–20 years</option>
                                        <option value="20+ years">20+ years</option>
                                    </select>
                                    <div class="cf-error" data-error-for="years_in_business"></div>
                                </div>

                                <div class="cf-field full">
                                    <label class="cf-label">Serviceable Locations <span class="req">*</span></label>
                                    <input type="text" class="cf-input" name="serviceable_locations" placeholder="e.g. Bengaluru, Karnataka, Pan-India" required>
                                    <div class="cf-error" data-error-for="serviceable_locations"></div>
                                </div>

                                <div class="cf-field full">
                                    <label class="cf-label">Tell Us About Your Business <span class="req">*</span></label>
                                    <textarea class="cf-textarea" name="message" placeholder="Share your capabilities, machinery, team size, and key clients..." required></textarea>
                                    <div class="cf-error" data-error-for="message"></div>
                                </div>

                                <div class="cf-field full">
                                    <label class="cf-label">Company Profile / Portfolio (Optional)</label>
                                    <div class="cf-file-box">
                                        <span class="cf-file-name" id="partnerFilesLabel">Choose Files</span>
                                        <span class="cf-file-btn">Browse</span>
                                        <input type="file" name="portfolio_files[]" id="partnerFilesInput" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp,.zip">
                                    </div>
                                    <div class="cf-error" data-error-for="portfolio_files"></div>
                                </div>

                                <div class="cf-field full">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="privacy_consent" value="1" id="privacy_consent" required>
                                        <label class="form-check-label small" for="privacy_consent">
                                            I agree to the <a href="{{ route('privacyPolicy') }}" target="_blank">Privacy Policy</a> and consent to being contacted regarding partnership opportunities. <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <div class="cf-error" data-error-for="privacy_consent"></div>
                                </div>
                            </div>

                            <button type="submit" class="contact-btn w-100 mt-3">Register Your Business</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.contact-tab-btn').forEach(function (tabBtn) {
                tabBtn.addEventListener('click', function () {
                    document.querySelectorAll('.contact-tab-btn').forEach(b => b.classList.remove('active'));
                    document.querySelectorAll('.contact-form-panel').forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    var target = document.getElementById(this.getAttribute('data-target'));
                    if (target) target.classList.add('active');
                });
            });

            var fileInput = document.getElementById('partnerFilesInput');
            var fileLabel = document.getElementById('partnerFilesLabel');
            if (fileInput && fileLabel) {
                fileInput.addEventListener('change', function () {
                    if (!this.files || this.files.length === 0) {
                        fileLabel.textContent = 'Choose Files';
                        return;
                    }
                    var names = Array.from(this.files).map(f => f.name);
                    fileLabel.textContent = names.length === 1 ? names[0] : names.length + ' files selected';
                });
            }

            document.querySelectorAll('.js-contact-ajax-form').forEach(function (form) {
                var btn = form.querySelector('button[type="submit"]');

                form.querySelectorAll('input, select, textarea').forEach(function (el) {
                    var clearFn = function () {
                        el.classList.remove('is-invalid');
                        var key = (el.name || '').replace(/\[\]$/, '');
                        var err = form.querySelector('[data-error-for="' + key + '"]');
                        if (err) {
                            err.textContent = '';
                            err.style.display = 'none';
                        }
                    };
                    el.addEventListener('input', clearFn);
                    el.addEventListener('change', clearFn);
                });

                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    if (form.dataset.submitting === '1') return;
                    form.dataset.submitting = '1';

                    form.querySelectorAll('.cf-error').forEach(el => {
                        el.textContent = '';
                        el.style.display = 'none';
                    });
                    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

                    var origText = btn.textContent;
                    btn.disabled = true;
                    btn.textContent = 'Submitting...';

                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: new FormData(form)
                    })
                    .then(async function (res) {
                        var data = await res.json();
                        if (!res.ok) {
                            if (data.errors) {
                                var firstErr = null;
                                Object.keys(data.errors).forEach(function (field) {
                                    var baseField = field.split('.')[0];
                                    var msg = Array.isArray(data.errors[field]) ? data.errors[field][0] : data.errors[field];
                                    var errEl = form.querySelector('[data-error-for="' + baseField + '"]');
                                    if (errEl) {
                                        errEl.textContent = msg;
                                        errEl.style.display = 'block';
                                        if (!firstErr) firstErr = errEl;
                                    }
                                    var inputEl = form.querySelector('[name="' + baseField + '"], [name="' + baseField + '[]"]');
                                    if (inputEl) inputEl.classList.add('is-invalid');
                                });
                                if (firstErr) {
                                    firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                }
                            } else if (typeof Swal !== 'undefined') {
                                Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Please check your inputs.', confirmButtonColor: '#E43D12' });
                            }
                            return;
                        }

                        form.reset();
                        if (fileLabel) fileLabel.textContent = 'Choose Files';
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'success', title: 'Thank You!', text: data.message || 'Submitted successfully!', confirmButtonColor: '#E43D12' });
                        }
                    })
                    .catch(function () {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong. Please try again.', confirmButtonColor: '#E43D12' });
                        }
                    })
                    .finally(function () {
                        form.dataset.submitting = '0';
                        btn.disabled = false;
                        btn.textContent = origText;
                    });
                });
            });
        });
    </script>
@endsection
