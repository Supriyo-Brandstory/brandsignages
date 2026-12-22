@extends('frontend.layout.appLayout')
@section('content')
    <style>
        .contact-container {

            padding: 40px 100px;
            background: #f8f9fa;
        }

        .contact-info {
            padding: 0 30px;
            border-radius: 8px;
        }

        h2.card-heading {
            text-align: left;
            margin-bottom: 20px;
        }

        i.fa {
            color: #e43d12;
            margin-right: 5px;
        }

        .ainfo {
            text-decoration: unset;
            color: black;
        }

        @media (max-width: 768px) {
            .contact-container {

                padding: 40px 20px;
                background: #f8f9fa;
            }

            @media (max-width: 576px) {
                .carousel-item {
                    height: auto;
                }
            }
        }
    </style>
    <section class="carousel-section">
        <div id="imageCarousel" class="carousel slide" data-bs-ride="carousel">

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('frontend/Images/new/contact-1.webp') }}"
                        alt="Get in Touch with Brand Signages – Your Trusted Sign Board  Manufacturer!s" class="img-fluid">

                </div>
            </div>
        </div>
    </section>
    <div class="contact-container">
        <div class="row">
            <!-- Contact Info -->
            <div class="col-md-6 contact-info">
                <h2 class="card-heading">Get in Touch with Brand Signages</h2>
                <p class="brand-description">Contact Brand Signages, India's leading sign board manufacturer, for
                    high-quality custom acrylic, neon, metal, LED sign boards and digital signage solutions. Let’s bring
                    your brand to life!</p>
                <div class="process-card">
                    <h3>Contact Info</h3>
                    <p> <a href="mailto:sales@brandsignages.com" class="ainfo"><i class="fa fa-envelope"
                                aria-hidden="true"></i> sales@brandsignages.com </a></p>
                    <p> <a href="tel:+91 8006606080" class="ainfo"><i class="fa fa-phone" aria-hidden="true"></i> +91
                            8006606080 </a></p>
                    <p> <a href="https://g.co/kgs/6RzVfm1" class="ainfo">

                            <span>
                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                            </span>
                            <span>Brand Signages, 5th Floor, BrandStory
                                Ventures, Surya Chambers, 34, Domlur I
                                Stage, Amarjyoti Layout, Domlur,
                                Bengaluru, Karnataka 560071
                            </span>
                        </a>
                    </p>
                </div>

            </div>

            <!-- Contact Form -->
            <div class="col-md-6">


                <form class="form-contact" action="{{ route('contact.store') }}" method="POST">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger py-2">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @csrf
                    <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                        <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                    </div>
                    <input type="text" class="form-control mb-3" name="first_name" value="{{ old('first_name') }}" placeholder="Full Name*" required>
                    <input type="email" class="form-control mb-3" name="email" value="{{ old('email') }}" placeholder="Email*" required>
                    <input type="tel" class="form-control mb-3" name="phone_number" value="{{ old('phone_number') }}" placeholder="Phone Number*"
                        required>
                    <textarea class="form-control mb-3" name="message" rows="3" placeholder="Your message..." required>{{ old('message') }}</textarea>

                    <button type="submit" class="contact-btn w-100" id="contactSubmitBtn">Send Message</button>
                </form>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var form = document.querySelector('form[action="{{ route('contact.store') }}"]');
                        var btn = document.getElementById('contactSubmitBtn');
                        if (!form || !btn) return;

                        form.addEventListener('submit', function (e) {
                            e.preventDefault();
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
                                    var msg = data.errors ? Object.values(data.errors).flat().join('\n') : (data.message || 'Please check your inputs.');
                                    if (typeof Swal !== 'undefined') {
                                        Swal.fire({ icon: 'error', title: 'Error', text: msg, confirmButtonColor: '#E43D12' });
                                    }
                                    return;
                                }
                                form.reset();
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({ icon: 'success', title: 'Thank You!', text: data.message || 'Your message has been sent successfully!', confirmButtonColor: '#E43D12' });
                                }
                            })
                            .catch(function () {
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong. Please try again.', confirmButtonColor: '#E43D12' });
                                }
                            })
                            .finally(function () {
                                btn.disabled = false;
                                btn.textContent = origText;
                            });
                        });
                    });
                </script>


            </div>
        </div>
    </div>
@endsection
