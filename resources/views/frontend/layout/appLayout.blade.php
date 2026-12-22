<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="facebook-domain-verification" content="9jgbtmdbnbnkf3atsnd1oiornuwjrt" />
    <link rel="icon" href="https://brandsignages.com/favicon-32x32.ico" sizes="32x32" type="image/x-icon" />
    <link rel="icon" href="https://brandsignages.com/favicon.ico" sizes="48x48" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="https://brandsignages.com/favicon-180x180.ico">


    @php
        if (empty($blogSeoData) && !empty($blogseodata)) {
            $blogSeoData = $blogseodata;
        }
    @endphp

    @if (!empty($blogSeoData))
        <title>{{ $blogSeoData['title'] ?? 'Brand Signages' }}</title>
        <meta name="description"
            content="{{ $blogSeoData['meta_description'] ?? 'Discover why acrylic signage is the perfect choice for indoor and outdoor branding. Explore its durability, customization options, and cost-effective benefits for businesses.' }}">
        <link rel="canonical" href="{{ $blogSeoData['canonical_url'] ?? url()->current() }}">
        <meta name="author" content="Manoj Kaliyannan" />
        <meta property="og:title" content="{{ $blogSeoData['title'] ?? 'Brand Signages' }}" />
        <meta property="og:description"
            content="{{ $blogSeoData['meta_description'] ?? 'Discover why acrylic signage is the perfect choice for indoor and outdoor branding. Explore its durability, customization options, and cost-effective benefits for businesses.' }}" />
        <meta property="og:type" content="article" />
        <meta property="og:url" content="{{ $blogSeoData['canonical_url'] ?? url()->current() }}" />
        @php
            $seoImage = !empty($blogSeoData['image'])
                ? asset('storage/' . $blogSeoData['image'])
                : asset('storage/blogs/default-image.webp');
        @endphp
        <meta property="og:image" content="{{ $seoImage }}" />

        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BlogPosting",
            "headline": "{{ $blogSeoData['title'] ?? 'Brand Signages' }}",
            "description": "{{ $blogSeoData['meta_description'] ?? 'Discover why acrylic signage is the perfect choice for indoor and outdoor branding. Explore its durability, customization options, and cost-effective benefits for businesses.' }}",
            "image": "{{ $seoImage }}",
            "author": {
                "@type": "Person",
                "name": "Manoj Kaliyannan",
                "url": "https://in.linkedin.com/in/manojkaliyannan"
            },
            "publisher": {
                "@type": "Organization",
                "name": "Brand Signages",
                "logo": {
                    "@type": "ImageObject",
                    "url": "{{ asset('frontend/Images/Brand-Signages-logo.png') }}"
                }
            },
            "datePublished": "{{ $blogSeoData['published_at'] ?? '2025-01-28' }}",
            "dateModified": "{{ $blogSeoData['updated_at'] ?? '2025-01-28' }}",
            "mainEntityOfPage": {
                "@type": "WebPage",
                "@id": "{{ $blogSeoData['canonical_url'] ?? url()->current() }}"
            }
        }
    </script>
    @else
        {!! $seo->script ?? '<title>#1 Sign Board Manufacturer in Bangalore | Brand Signages</title>' !!}
    @endif

    @if (!empty($blogSeoData['style']))
        {!! $blogSeoData['style'] !!}
    @endif

    <meta name="google-site-verification" content="k2zT6vzjGmv5Qj_C5YPVg4YbcQNoHooAF5smISxk2qA" />
    <meta name="p:domain_verify" content="cc033e9186a2749560bbbcb4d4d906ad" />
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PMB37QHX');
    </script>

    <!-- End Google Tag Manager -->






    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@300;400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/services.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/megamenu.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lightgallery@2.3.0-beta.4/css/lightgallery.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />


    @stack('styles')

</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PMB37QHX" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <header class="custom-header sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light px-4">
            <a class="navbar-brand" href="{{ route('index') }}">
                <img src="{{ asset('frontend/Images/Brand-Signages-logo.png') }}" class="company-logo"
                    alt="BrandSignages" width="175">
            </a>

            <button class="navbar-toggler" type="button" data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    @foreach ($headerMenus as $menu)
                        @php
                            $menuUrl = str_starts_with($menu->url, 'javascript') ? $menu->url : url($menu->url);
                        @endphp
                        @if ($menu->menu_type == 'standard')
                            @if ($menu->children->count() > 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle {{ Request::is(trim($menu->url, '/')) ||$menu->children->contains(function ($child) {return Request::is(trim($child->url, '/'));})? 'active': '' }}"
                                        href="{{ $menuUrl }}" id="navbarDropdown-{{ $menu->id }}"
                                        role="button" aria-expanded="false">
                                        {{ $menu->title }} <i
                                            class="fas fa-chevron-down dropdown__arrow js-mobile-toggle"
                                            style="font-size: 12px;margin-left: 4px; margin-bottom: 3px; cursor: pointer;"></i>
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown-{{ $menu->id }}">
                                        @foreach ($menu->children as $child)
                                            <li><a class="dropdown-item {{ Request::is(trim($child->url, '/')) ? 'active' : '' }}"
                                                    href="{{ str_starts_with($child->url, 'javascript') ? $child->url : url($child->url) }}">{{ $child->title }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::is(trim($menu->url, '/')) ? 'active' : '' }}"
                                        aria-current="page" href="{{ $menuUrl }}">{{ $menu->title }}</a>
                                </li>
                            @endif
                        @elseif($menu->menu_type == 'mega-parent')
                            <li class="nav-item dropdown dropdown-mega position-static">
                                <a class="nav-link dropdown-toggle" href="{{ $menuUrl }}"
                                    id="menu-target-{{ $menu->id }}" role="button">
                                    {{ $menu->title }} <i class="fas fa-chevron-down dropdown__arrow"
                                        style="font-size: 12px;margin-left: 4px; margin-bottom: 3px;"></i>
                                </a>
                                <div class="dropdown-menu mega-menu-container {{ $menu->title == 'Our Locations' ? 'location-mega-wrapper' : '' }} border-0 p-0"
                                    aria-labelledby="menu-target-{{ $menu->id }}">
                                    <div class="mega-split-container">
                                        <!-- Column 1: Categories (Left) -->
                                        <div class="mega-col mega-col-1">
                                            <div class="mega-col-header">
                                                <span
                                                    class="mega-col-label">{{ $menu->title == 'Signages' ? 'Explore Catalog' : 'Choose Your City' }}</span>
                                            </div>

                                            <div class="mega-category-items">
                                                @foreach ($menu->children as $category)
                                                    <a href="{{ str_starts_with($category->url, 'javascript') ? $category->url : url($category->url) }}"
                                                        class="mega-item-entry {{ $loop->first ? 'active' : '' }}"
                                                        data-target="menu-target-{{ $category->id }}">
                                                        @if ($category->tag)
                                                            <span class="entry-tag">{{ $category->tag }}</span>
                                                        @endif
                                                        <span class="entry-title">{{ $category->title }}</span>
                                                        @if ($category->description)
                                                            <span
                                                                class="entry-desc">{{ $category->description }}</span>
                                                        @endif
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Column 2: Items (Right) -->
                                        <div class="mega-col mega-col-2">
                                            <div class="mega-col-header">
                                                <span
                                                    class="mega-col-label">{{ $menu->title == 'Signages' ? 'Specialties' : 'Localized Services' }}</span>
                                            </div>

                                            @foreach ($menu->children as $category)
                                                <div class="specialties-pane {{ $loop->first ? 'active' : '' }}"
                                                    id="menu-target-{{ $category->id }}">

                                                    <!-- Category title for mobile -->
                                                    <div class="mobile-mega-section-header d-lg-none">
                                                        <a href="{{ str_starts_with($category->url, 'javascript') ? 'javascript:void(0)' : url($category->url) }}"
                                                            class="mobile-cat-title">
                                                            {{ $category->title }}
                                                        </a>
                                                        <div class="mobile-cat-toggle">
                                                            <i class="fas fa-chevron-down"></i>
                                                        </div>
                                                    </div>

                                                    <div class="mobile-mega-collapsible">
                                                        @if ($menu->title == 'Our Locations')
                                                            <div class="specialty-grid-links"
                                                                style="display: grid; grid-template-columns: 1fr 1fr; gap: 4px;">
                                                                @foreach ($category->children as $locItem)
                                                                    <a href="{{ str_starts_with($locItem->url, 'javascript') ? $locItem->url : url($locItem->url) }}"
                                                                        class="specialty-link">{{ $locItem->title }}</a>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <div class="specialty-list">
                                                                @foreach ($category->children as $item)
                                                                    @if ($item->children->count() > 0)
                                                                        <div class="specialty-item-wrapper has-flyout">
                                                                            <a href="{{ str_starts_with($item->url, 'javascript') ? $item->url : url($item->url) }}"
                                                                                class="specialty-link">
                                                                                <div class="specialty-icon-box"><i
                                                                                        class="{{ $item->icon }}"></i>
                                                                                </div>
                                                                                <div class="specialty-content">
                                                                                    <span
                                                                                        class="specialty-title">{{ $item->title }}</span>
                                                                                    <span
                                                                                        class="specialty-desc">{{ $item->description }}</span>
                                                                                </div>
                                                                                <i
                                                                                    class="fas fa-chevron-right flyout-indicator"></i>
                                                                            </a>
                                                                            <div class="mega-flyout-menu">
                                                                                <ul class="flyout-list">
                                                                                    @foreach ($item->children as $subItem)
                                                                                        <li><a
                                                                                                href="{{ str_starts_with($subItem->url, 'javascript') ? $subItem->url : url($subItem->url) }}">{{ $subItem->title }}</a>
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        <a href="{{ str_starts_with($item->url, 'javascript') ? $item->url : url($item->url) }}"
                                                                            class="specialty-link">
                                                                            <div class="specialty-icon-box"><i
                                                                                    class="{{ $item->icon }}"></i>
                                                                            </div>
                                                                            <div class="specialty-content">
                                                                                <span
                                                                                    class="specialty-title">{{ $item->title }}</span>
                                                                                <span
                                                                                    class="specialty-desc">{{ $item->description }}</span>
                                                                            </div>
                                                                        </a>
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div> <!-- End mobile-mega-collapsible -->
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endif
                    @endforeach
                    <li class="nav-item ms-3">
                        <a href="{{ route('contact_us') }}" class="contact-btn text-decoration-none d-inline-block">Contact Us</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <main id="main-content">
        @yield('content')
    </main>



    {{-- <section class="footer pb-2">
        <div class="container">
            <div class="row align-items-start text-start justify-content-between">

                <!-- Logo -->
                <div class="col-12 col-md-4 mb-5 mb-md-0 d-flex justify-content-center justify-content-md-start">
                    <a href="{{ route('index') }}">
                        <img src="{{ asset('frontend/Images/Brand-Signages-logo.png') }}" alt="Brand Signages Logo"
                            class="img-fluid" style="max-width: 200px;">
                    </a>
                </div>

                <!-- Contact Info + Address -->
                <div
                    class="col-12 col-md-8 d-flex flex-column flex-md-row gap-4 align-items-start justify-content-md-center text-start">

                    <!-- Contact Info -->
                    <div>
                        <a href="tel:+918006606080" class="mb-1" style="color: #E43D12; text-decoration: none;">
                            <i class="fas fa-mobile-screen-button icon" style="color: #E43D12; font-size: 20px;"></i>
                            <strong>Call :</strong> +918006606080
                        </a><br>
                        <a href="mailto:sales@brandsignages.com" class="mb-0"
                            style="color: #E43D12; text-decoration: none;">
                            <i class="fas fa-envelope icon" style="color: #E43D12; font-size: 20px;"></i>
                            <strong>Email :</strong> sales@brandsignages.com
                        </a>
                    </div>

                    <!-- Address -->
                    <div class="d-flex gap-2 align-items-start text-start">
                        <i class="fas fa-map-marker-alt icon fa-2x mt-1" style="color: #E43D12; font-size: 20px;"></i>
                        <a href="https://www.google.com/maps/dir//Brand+Signages-+Sign+Board+Manufacturers+in+Bangalore+%7C+LED+Sign+Board+Makers,+5th+Floor,+Brand+Signages,+BrandStory+Ventures,+Surya+Chambers,+34,+K.R.Colony,+Domlur+I+Stage,+Amarjyoti+Layout,+Domlur,+Bengaluru,+Karnataka+560071"
                            class="mb-0" style="color: #E43D12; text-decoration: none;">
                            Brand Signages, 5th Floor, BrandStory Ventures, Surya Chambers,<br>
                            34, Domlur I Stage, Amarjyoti Layout, Domlur, Bengaluru, <br>Karnataka 560071
                        </a>
                    </div>
                </div>
            </div>

            <hr style="color: #E43D12;" class="my-4">

            <div class="row mb-4 text-start">
                <!-- About Section -->
                <div class="col-12 col-md-6 col-lg-3 mb-4 mb-lg-0">
                    <h5 class="fw-bold">Brand Signages</h5>
                    <p>
                        Brand Signages is a premier signage manufacturing company serving
                        clients across Bangalore and India for 10+ years. We have a vast
                        portfolio and client base across different industries.
                    </p>
                    <div class='d-flex justify-content-left' style="gap: 10px;">
                        <a href="https://www.youtube.com/@BrandSignages" target="_blank"><i
                                class="fab fa-youtube fa-2x" style="color: red;"></i></a>
                        <a href="https://www.facebook.com/BrandSignagesIndia/" target="_blank"><i
                                class="fab fa-facebook fa-2x" style="color: #1216e4ff;"></i></a>
                        <a href="https://in.pinterest.com/brandsignages/" target="_blank"><i
                                class="fab fa-pinterest fa-2x" style="color: #E43D12;"></i></a>
                    </div>
                </div>

                @foreach ($footerMenus as $footerMenu)
                    <div class="col-12 col-md-6 col-lg-3 mb-4 mb-lg-0">
                        <h5 class="fw-bold">{{ $footerMenu->title }}</h5>
                        <ul class="list-unstyled">
                            @foreach ($footerMenu->children as $child)
                                <li>
                                    <a href="{{ str_starts_with($child->url, 'http') ? $child->url : url($child->url) }}"
                                        class="text-decoration-none">{{ $child->title }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <div class="row justify-content-center justify-content-md-between text-start text-md-start">
                <div class="col-12 text-center">
                    <span>© 2026 Brand Signages. All Rights Reserved.</span>
                </div>
            </div>
        </div>
    </section> --}}

    <section class="specialized-solutions-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="text-center new_custom-heading">Our Specialized Solutions</h2>
            </div>

            <div class="swiper specialized-solutions-swiper">
                <div class="swiper-wrapper">
                    <!-- Card 0: Sign Board Design -->
                    <div class="swiper-slide">
                        <a href="{{ url('/sign-board-design-bangalore') }}" class="office-mag-card specialized-card">
                            <img src="{{ asset('frontend/Images/signage-board-23.webp') }}" alt="Sign Board Design"
                                class="office-mag-bg">
                            <div class="office-mag-content">
                                <h4 class="office-mag-title">Sign Board Design</h4>
                                <p class="text-white">Professional sign board designs for all industries</p>
                                <div class="office-mag-cta">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- Card 1: Large Graphics -->
                    <div class="swiper-slide">
                        <a href="{{ url('/name-board-design-bangalore') }}" class="office-mag-card specialized-card">
                            <img src="{{ asset('frontend/Images/name-boards.webp') }}" alt="Large Graphics"
                                class="office-mag-bg">
                            <div class="office-mag-content">
                                <h4 class="office-mag-title">Name Board </h4>
                                <p class="text-white">Exclusive name boards for home, office, shop</p>
                                <div class="office-mag-cta">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card 2: Digital/Offset Printing -->
                    <div class="swiper-slide">
                        <a href="{{ url('/name-board-designs-for-shops-bangalore') }}"
                            class="office-mag-card specialized-card">
                            <img src="{{ asset('frontend/Images/shop-name-boards.webp') }}"
                                alt="Digital and Offset printing" class="office-mag-bg">
                            <div class="office-mag-content">
                                <h4 class="office-mag-title">Shop Name Board</h4>
                                <p class="text-white">Shop name boards with modern designs</p>
                                <div class="office-mag-cta">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card 3: Signages -->
                    <div class="swiper-slide">
                        <a href="{{ url('/name-board-design-for-office-bangalore') }}"
                            class="office-mag-card specialized-card">
                            <img src="{{ asset('frontend/Images/office-name-boards.webp') }}" alt="Signages"
                                class="office-mag-bg">
                            <div class="office-mag-content">
                                <h4 class="office-mag-title">Office Name Board</h4>
                                <p class="text-white">Premium office name board largest collection</p>
                                <div class="office-mag-cta">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card 4: Corporate Gifting -->
                    <div class="swiper-slide">
                        <a href="{{ url('/led-acrylic-3d-glow-sign-board') }}" class="office-mag-card specialized-card">
                            <img src="{{ asset('frontend/Images/led-name-boards.webp') }}" alt="Corporate Gifting"
                                class="office-mag-bg">
                            <div class="office-mag-content">
                                <h4 class="office-mag-title">LED Sign Board</h4>
                                <p class="text-white">Advanced 2nd gen LED sign board (2-Year Warranty)</p>
                                <div class="office-mag-cta">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card 5: 3D Printing -->
                    <div class="swiper-slide">
                        <a href="{{ url('/led-name-board-for-shop') }}" class="office-mag-card specialized-card">
                            <img src="{{ asset('frontend/Images/led-shop-name-board.webp') }}" alt="3D Printing"
                                class="office-mag-bg">
                            <div class="office-mag-content">
                                <h4 class="office-mag-title">LED Shop Name Board</h4>
                                <p class="text-white">Premium range of LED name boards for shops</p>
                                <div class="office-mag-cta">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- Card 1: Large Graphics -->
                    <div class="swiper-slide">
                        <a href="{{ url('/name-board-design-bangalore') }}" class="office-mag-card specialized-card">
                            <img src="{{ asset('frontend/Images/name-boards.webp') }}" alt="Large Graphics"
                                class="office-mag-bg">
                            <div class="office-mag-content">
                                <h4 class="office-mag-title">Name Board </h4>
                                <p class="text-white">Exclusive name boards for home, office, shop</p>
                                <div class="office-mag-cta">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card 2: Digital/Offset Printing -->
                    <div class="swiper-slide">
                        <a href="{{ url('/name-board-designs-for-shops-bangalore') }}"
                            class="office-mag-card specialized-card">
                            <img src="{{ asset('frontend/Images/shop-name-boards.webp') }}"
                                alt="Digital and Offset printing" class="office-mag-bg">
                            <div class="office-mag-content">
                                <h4 class="office-mag-title">Shop Name Board</h4>
                                <p class="text-white">Shop name boards with modern designs</p>
                                <div class="office-mag-cta">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card 3: Signages -->
                    <div class="swiper-slide">
                        <a href="{{ url('/name-board-design-for-office-bangalore') }}"
                            class="office-mag-card specialized-card">
                            <img src="{{ asset('frontend/Images/office-name-boards.webp') }}" alt="Signages"
                                class="office-mag-bg">
                            <div class="office-mag-content">
                                <h4 class="office-mag-title">Office Name Board</h4>
                                <p class="text-white">Premium office name board largest collection</p>
                                <div class="office-mag-cta">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card 4: Corporate Gifting -->
                    <div class="swiper-slide">
                        <a href="{{ url('/led-name-board-design') }}" class="office-mag-card specialized-card">
                            <img src="{{ asset('frontend/Images/led-name-boards.webp') }}" alt="Corporate Gifting"
                                class="office-mag-bg">
                            <div class="office-mag-content">
                                <h4 class="office-mag-title">LED Name Board</h4>
                                <p class="text-white">Advanced 2nd gen LED name boards available</p>
                                <div class="office-mag-cta">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card 5: 3D Printing -->
                    <div class="swiper-slide">
                        <a href="{{ url('/led-name-board-for-shop') }}" class="office-mag-card specialized-card">
                            <img src="{{ asset('frontend/Images/led-shop-name-board.webp') }}" alt="3D Printing"
                                class="office-mag-bg">
                            <div class="office-mag-content">
                                <h4 class="office-mag-title">LED Shop Name Board</h4>
                                <p class="text-white">Premium range of LED name boards for shops</p>
                                <div class="office-mag-cta">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>


            </div>
        </div>
    </section>

    <section class="footer pb-2">
        <div class="container">
            <div class="row align-items-start text-start justify-content-between">

                <!-- Logo -->
                <div class="col-12 col-md-4 mb-5 mb-md-0 d-flex justify-content-center justify-content-md-start">
                    <a href="{{ route('index') }}">
                        <img src="{{ asset('frontend/Images/Brand-Signages-logo.png') }}" alt="Brand Signages Logo"
                            class="img-fluid" style="max-width: 200px;">
                    </a>
                </div>

                <!-- Contact Info + Address -->
                <div
                    class="col-12 col-md-8 d-flex flex-column flex-md-row gap-4 align-items-start justify-content-md-center text-start">

                    <!-- Contact Info -->
                    <div>
                        <a href="tel:+918006606080" class="mb-1" style="color: #E43D12; text-decoration: none;">
                            <i class="fas fa-mobile-screen-button icon" style="color: #E43D12; font-size: 20px;"></i>
                            <strong>Call :</strong> +918006606080
                        </a><br>
                        <a href="mailto:sales@brandsignages.com" class="mb-0"
                            style="color: #E43D12; text-decoration: none;">
                            <i class="fas fa-envelope icon" style="color: #E43D12; font-size: 20px;"></i>
                            <strong>Email :</strong> sales@brandsignages.com
                        </a>
                    </div>

                    <!-- Address -->
                    <div class="d-flex gap-2 align-items-start text-start">
                        <i class="fas fa-map-marker-alt icon fa-2x mt-1" style="color: #E43D12; font-size: 20px;"></i>
                        <a href="https://www.google.com/maps/dir//Brand+Signages-+Sign+Board+Manufacturers+in+Bangalore+%7C+LED+Sign+Board+Makers,+5th+Floor,+Brand+Signages,+BrandStory+Ventures,+Surya+Chambers,+34,+K.R.Colony,+Domlur+I+Stage,+Amarjyoti+Layout,+Domlur,+Bengaluru,+Karnataka+560071"
                            class="mb-0" style="color: #E43D12; text-decoration: none;">
                            Brand Signages, 5th Floor, BrandStory Ventures, Surya Chambers,<br>
                            34, Domlur I Stage, Amarjyoti Layout, Domlur, Bengaluru, <br>Karnataka 560071
                        </a>
                    </div>
                </div>
            </div>

            <hr style="color: #E43D12;" class="my-4">

            <div class="row mb-4 text-start">
                <!-- About Section -->
                <div class="col-12 col-md-6 col-lg-3 mb-4 mb-lg-0">
                    <h5 class="fw-bold">Brand Signages</h5>
                    <p>
                        Brand Signages is a premier signage manufacturing company serving
                        clients across Bangalore and India for 12+ years. We have a vast
                        portfolio and client base across different industries.
                    </p>
                    <div class='d-flex justify-content-left' style="gap: 10px;">
                        <a href="https://www.youtube.com/@BrandSignages" target="_blank" aria-label="Brand Signages YouTube Channel"><i
                                class="fab fa-youtube fa-2x" style="color: red;" aria-hidden="true"></i></a>
                        <a href="https://www.facebook.com/BrandSignagesIndia/" target="_blank" aria-label="Brand Signages Facebook Page"><i
                                class="fab fa-facebook fa-2x" style="color: #1216e4ff;" aria-hidden="true"></i></a>
                        <a href="https://in.pinterest.com/brandsignages/" target="_blank" aria-label="Brand Signages Pinterest Page"><i
                                class="fab fa-pinterest fa-2x" style="color: #E43D12;" aria-hidden="true"></i></a>
                    </div>
                </div>

                <!-- Service Locations -->
                <div class="col-12 col-md-6 col-lg-3 mb-4 mb-lg-0">
                    <h5 class="fw-bold">Service Locations</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('index') }}" class="text-decoration-none">Signages in
                                Bangalore</a></li>
                        <li><a href="{{ route('leading_signage_company_in_mumbai') }}"
                                class="text-decoration-none">Signages in Mumbai</a></li>
                        <li><a href="{{ route('signage_company_in_chennai') }}" class="text-decoration-none">Signages
                                in
                                Chennai</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="col-12 col-md-6 col-lg-3 mb-4 mb-lg-0">
                    <h5 class="fw-bold">Products</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('led_acrylic_glow_sign') }}" class="text-decoration-none">LED Sign
                                Board</a></li>
                        <li><a href="{{ route('digital_signages') }}" class="text-decoration-none">Digital
                                Signage</a>
                        </li>
                        <li><a href="{{ route('arcylic_signages') }}" class="text-decoration-none">Acrylic
                                Signage</a></li>
                        <li><a href="{{ route('acrylic_letters') }}" class="text-decoration-none">Acrylic Letter</a>
                        </li>
                        <li><a href="{{ route('neon_signages') }}" class="text-decoration-none">Neon Sign</a></li>
                        <li><a href="{{ route('metal_signages') }}" class="text-decoration-none">Metal Signage</a>
                        </li>
                        <li><a href="{{ route('indoor_signages') }}" class="text-decoration-none">Indoor Signage</a>
                        </li>
                    </ul>
                </div>

                <!-- Quick Links -->
                <div class="col-12 col-md-6 col-lg-3 mb-4 mb-lg-0">
                    <h5 class="fw-bold">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="/" class="text-decoration-none">Home</a></li>
                        <li><a href="{{ route('careers') }}" class="text-decoration-none">Careers</a></li>
                        <li><a href="/contact-us" class="text-decoration-none">Contact Us</a></li>
                        <li><a href="/services" class="text-decoration-none">Our Services</a></li>
                        <li><a href="/case-studies" class="text-decoration-none">Recent Projects</a></li>
                        <li><a href="/faq" class="text-decoration-none">Questions & Answers</a></li>
                        <li><a href="/terms-and-conditions" class="text-decoration-none">Terms & Conditions</a></li>
                        <li><a href="/privacy-policy" class="text-decoration-none">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>

            <div class="row justify-content-center justify-content-md-between text-start text-md-start">
                <div class="col-12 text-center">
                    <span>© 2026 Brand Signages. All Rights Reserved.</span>
                </div>
            </div>
        </div>
    </section>





    <a href="tel:+918006606080" class="call-btn" aria-label="Call Brand Signages"><i class="fas fa-phone" aria-hidden="true"></i></a>






    <style>
        .footer a {
            color: #E43D12;
        }

        .specialized-solutions-section {
            background: #fff !important;
        }

        .specialized-solutions-swiper {
            padding: 30px 0 !important;
        }

        .specialized-card {
            height: 260px !important;
            border-radius: 10px;
            transition: all 0.3s ease-in-out;
        }

        .specialized-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .specialized-card .office-mag-cta {
            border-radius: 10px;
        }

        .specialized-card .office-mag-bg {
            height: 100% !important;
            object-fit: cover;
        }

        .call-btn {
            position: fixed;
            bottom: 80px;
            right: 20px;
            width: 67px;
            height: 67px;
            background: #E43D12;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            text-decoration: none;
            z-index: 999;
        }

        .call-btn:hover {
            background: #bf3310;
            color: #fff;
            text-decoration: none;
        }

        @media (max-width:768px) {
            .call-btn {
                bottom: 100px;
                right: 15px;
            }
        }

        /* Compact Mobile Popup Modal */
        #globalContactPopup .modal-dialog {
            max-width: 480px;
            margin: 1.25rem auto;
        }

        #globalContactPopup .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }

        #globalContactPopup .modal-header {
            position: absolute;
            right: 12px;
            top: 12px;
            z-index: 10;
            padding: 0;
        }

        #globalContactPopup .popup-card-inner {
            padding: 24px 24px 28px;
        }

        #globalContactPopup h3.popup-title {
            font-family: 'Lora', serif;
            color: #E43D12;
            font-size: 22px;
            margin-bottom: 4px !important;
            font-weight: 700;
        }

        #globalContactPopup p.popup-subtitle {
            font-size: 13.5px;
            color: #4b5563;
            margin-bottom: 14px !important;
            line-height: 1.45;
        }

        #globalContactPopup .form-control {
            height: 40px !important;
            min-height: 40px !important;
            font-size: 13.5px !important;
            padding: 6px 12px !important;
            border-radius: 8px !important;
            border: 1px solid #d1d5db !important;
        }

        #globalContactPopup textarea.form-control {
            height: 60px !important;
            min-height: 60px !important;
            resize: none !important;
        }

        #globalContactPopup .mb-3 {
            margin-bottom: 10px !important;
        }

        #globalContactPopup #popup-captcha-image {
            height: 40px !important;
            width: calc(78% - 4px) !important;
            flex: 0 0 calc(78% - 4px) !important;
            max-width: none !important;
            object-fit: fill !important;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid #d1d5db;
        }

        #globalContactPopup .btn-refresh-captcha {
            height: 40px !important;
            width: calc(22% - 4px) !important;
            flex: 0 0 calc(22% - 4px) !important;
            min-width: unset !important;
            padding: 0 !important;
            border-radius: 8px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        #globalContactPopup .btn-submit-popup {
            background-color: #E43D12;
            color: #ffffff;
            font-weight: 700;
            font-size: 15px;
            padding: 10px 24px;
            border-radius: 8px;
            border: none;
            width: 100%;
            max-width: 240px;
            transition: background 0.2s ease;
        }

        #globalContactPopup .btn-submit-popup:hover {
            background-color: #c8320b;
        }

        @media (max-width: 576px) {
            #globalContactPopup .modal-dialog {
                margin: 10px auto;
                max-width: 94%;
            }

            #globalContactPopup .popup-card-inner {
                padding: 16px 14px 20px !important;
            }

            #globalContactPopup h3.popup-title {
                font-size: 19px;
            }

            #globalContactPopup p.popup-subtitle {
                font-size: 12.5px;
                margin-bottom: 10px !important;
            }

            #globalContactPopup .form-control {
                height: 36px !important;
                min-height: 36px !important;
                font-size: 13px !important;
                padding: 4px 10px !important;
            }

            #globalContactPopup textarea.form-control {
                height: 52px !important;
                min-height: 52px !important;
            }

            #globalContactPopup .mb-3 {
                margin-bottom: 8px !important;
            }

            #globalContactPopup #popup-captcha-image {
                height: 48px !important;
                width: calc(78% - 4px) !important;
                flex: 0 0 calc(78% - 4px) !important;
            }

            #globalContactPopup .btn-refresh-captcha {
                height: 48px !important;
                width: calc(22% - 4px) !important;
                flex: 0 0 calc(22% - 4px) !important;
                min-width: unset !important;
            }

            #globalContactPopup .btn-submit-popup {
                font-size: 14px;
                padding: 8px 18px;
                max-width: 100%;
            }
        }
    </style>

    @if (
        (!isset($exception) || (method_exists($exception, 'getStatusCode') && $exception->getStatusCode() !== 404)) &&
            !Request::is('privacy-policy*') &&
            !Request::is('sitemap*') &&
            !Request::is('terms-and-conditions*') &&
            !Request::is('contact-us*') &&
            !Request::is('about-us*') &&
            !Request::is('blogs*') &&
            !Request::is('careers*'))
        <!-- Popup Modal -->
        <div class="modal fade" id="globalContactPopup" tabindex="-1" aria-labelledby="globalContactPopupLabel"
            aria-label="Request a Quote" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="row g-0 ">
                            <div class="col-md-12 popup-card-inner">
                                <h3 class="popup-title" id="globalContactPopupLabel">Request a Quote</h3>
                                <p class="popup-subtitle">Need More Info? Please Contact Us and We'll Do Our Best to Help.</p>

                                <form id="globalPopupForm" action="{{ route('contact.store') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <input type="text" class="form-control" name="first_name" placeholder="Full Name*" required>
                                    </div>
                                    <div class="mb-3">
                                        <input type="tel" class="form-control" name="phone_number" placeholder="Phone Number*" required>
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" name="location" placeholder="City*" required>
                                    </div>
                                    <div class="mb-3">
                                        <textarea class="form-control" name="message" rows="2" placeholder="Your Requirements..." required></textarea>
                                    </div>

                                    <!-- Honeypot -->
                                    <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                                        <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                                    </div>

                                    <div id="popup-msg" class="alert alert-success d-none py-2 px-3 small">Thank you! Your message has
                                        been sent.</div>
                                    <div id="popup-err" class="alert alert-danger d-none py-2 px-3 small">Something went wrong. Please
                                        try again.</div>
                                    <div class="text-center mt-2">
                                        <button type="submit" class="btn btn-submit-popup">Get in Touch</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function refreshPopupCaptcha() {
                var timestamp = Date.now();
                var img = document.getElementById('popup-captcha-image');
                if (img) {
                    img.src = '{{ captcha_src() }}?' + timestamp;
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                var globalPopupEl = document.getElementById('globalContactPopup');
                if (globalPopupEl) {
                    var myModal = new bootstrap.Modal(globalPopupEl, {
                        keyboard: false
                    });

                    @if (!isset($disableAutoPopup) || !$disableAutoPopup)
                        setTimeout(function() {
                            myModal.show();
                        }, 3000);
                    @endif
                }

                // AJAX Submission for Global Popup
                $('#globalPopupForm').submit(function(e) {
                    e.preventDefault();
                    var form = $(this);
                    var submitBtn = form.find('button[type="submit"]');
                    var originalBtnText = submitBtn.text();

                    // Reset errors
                    form.find('.form-control').removeClass('is-invalid');
                    $('#popup-msg, #popup-err').addClass('d-none');

                    submitBtn.prop('disabled', true).text('Submitting...');

                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: new FormData(this),
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.success) {
                                $('#popup-msg').removeClass('d-none').text(response.message);
                                form[0].reset();
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Thank You!',
                                        text: response.message,
                                        confirmButtonColor: '#E43D12'
                                    });
                                }
                                setTimeout(function() {
                                    if (myModal) myModal.hide();
                                }, 2000);
                            }
                        },
                        error: function(xhr) {
                            var errMsg = 'Something went wrong. Please check your inputs.';
                            if (xhr.status === 429) {
                                errMsg = 'Too many requests. Please wait a minute and try again.';
                            }
                            $('#popup-err').removeClass('d-none').text(errMsg);

                            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                                var errors = xhr.responseJSON.errors;
                                $.each(errors, function(key, value) {
                                    var input = form.find('[name="' + key + '"]');
                                    input.addClass('is-invalid');
                                });
                            }
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Submission Failed',
                                    text: errMsg,
                                    confirmButtonColor: '#E43D12'
                                });
                            }
                        },
                        complete: function() {
                            submitBtn.prop('disabled', false).text(originalBtnText);
                        }
                    });
                });
            });
        </script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/lightgallery@2.3.0-beta.4/lightgallery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="{{ asset('frontend/script.js') }}" defer></script>


    <script>
        lightGallery(document.getElementById("gallery-container"), {
            speed: 500,
            selector: "a",
            download: false
        });
    </script>
    <script>
        $(document).ready(function() {
            var popupModalEl = document.getElementById('popupModal');
            var modal = null;

            if (popupModalEl) {
                modal = new bootstrap.Modal(popupModalEl);
            }

            $('#getStarted').click(function() {
                var isValid = true;

                // Validate all input fields
                $('#mainForm .form-control, #mainForm .form-select').each(function() {
                    if (!$(this).val()) {
                        $(this).addClass('is-invalid');
                        $(this).next('.invalid-feedback').show();
                        isValid = false;
                    } else {
                        $(this).removeClass('is-invalid');
                        $(this).next('.invalid-feedback').hide();
                    }
                });

                // If validation fails, don't show the modal
                if (!isValid || !modal) {
                    return;
                }

                // Set values in the modal
                $('#modalTitle').val($('#title').val());
                $('#modalHeight').val($('#height').val());
                $('#modalWidth').val($('#width').val());

                // Show the modal
                modal.show();
            });

            // Remove error highlight when input is changed
            $('#mainForm .form-control, #mainForm .form-select').on('input change', function() {
                if ($(this).val()) {
                    $(this).removeClass('is-invalid');
                    $(this).next('.invalid-feedback').hide();
                }
            });

            // Show/Hide upload field based on type selection
            $('input[name="type"]').change(function() {
                if ($(this).val() === 'upload') {
                    $('#imageField').show();
                } else {
                    $('#imageField').hide();
                }
            });

            $('#popupForm').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);

                $.ajax({
                    url: "{{ route('custom-inquiry.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.message) {
                            if (modal) modal.hide();
                            $('#successMessage').fadeIn().delay(3000).fadeOut();
                            $('#mainForm')[0].reset();
                            $('#popupForm')[0].reset();
                            $('.form-control, .form-select').removeClass(
                                'is-invalid'); // Reset validation styles
                        }
                    },
                    error: function(xhr) {
                        alert('Something went wrong! Please try again.');
                    }
                });
            });
        });
    </script>
</body>

</html>
