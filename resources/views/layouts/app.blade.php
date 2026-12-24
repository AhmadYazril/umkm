@php
    $layoutBrand = $brand ?? (class_exists(\App\Http\Controllers\NucomuController::class) ? \App\Http\Controllers\NucomuController::resolveBrandSettings() : config('nucomu.brand', []));
    $layoutBrandName = $layoutBrand['name'] ?? config('nucomu.brand.name', 'Nucomu Cafe');
    $activeTheme = ($siteTheme ?? \App\Models\Setting::getSiteTheme()) === 'dark' ? 'dark' : 'light';
    $isDarkTheme = $activeTheme === 'dark';
    $isHomeRoute = request()->routeIs('home') || request()->is('/');
    $hasMobileBottomNav = $isHomeRoute || request()->routeIs('menu', 'menu.*', 'gallery', 'services', 'contact', 'facilities', 'reservation', 'events');
    $initialMobileTab = in_array(request()->query('tab'), ['home', 'menu', 'galeri', 'layanan', 'info'], true)
        ? request()->query('tab')
        : 'home';
@endphp
<!DOCTYPE html>
<html lang="id" data-theme="{{ $activeTheme }}" @if($isHomeRoute) data-mobile-page="{{ $initialMobileTab }}" @endif class="scroll-smooth {{ $isDarkTheme ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ $isDarkTheme ? '#0C0C0C' : '#F9F9F9' }}">
    <meta name="color-scheme" content="{{ $activeTheme }}">
    <style>
        :root{color-scheme:light;}
        [data-theme="dark"],.dark{color-scheme:dark;}
        html,body{background-color:{{ $isDarkTheme ? '#0C0C0C' : '#F9F9F9' }};color:{{ $isDarkTheme ? '#F5F5F5' : '#191919' }};}
        @media (min-width:1024px){html{font-size:80%;}}
    </style>
    <title>@yield('title', $layoutBrandName . ' — Tempat Kembali, Rasa yang Dirindukan | Tulungagung')</title>
    <meta name="description" content="@yield('meta_description', $layoutBrandName . ' (Nucomu) — Kafe bernuansa monokrom hangat di Tulungagung untuk menikmati kopi single origin, dessert artisanal, dan waktu yang tenang.')">
    <meta name="keywords" content="@yield('meta_keywords', 'nucomu, nucomu cafe, nucomu tulungagung, kopi nucomu, menu nucomu, cafe plosokandang tulungagung')">
    <meta name="application-name" content="{{ $layoutBrandName }}">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-image-preview:large')">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $layoutBrandName }}">
    <meta property="og:title" content="@yield('title', $layoutBrandName . ' — Tempat Kembali, Rasa yang Dirindukan | Tulungagung')">
    <meta property="og:description" content="@yield('meta_description', $layoutBrandName . ' — Kafe bernuansa monokrom hangat di Tulungagung untuk menikmati kopi single origin, dessert artisanal, dan waktu yang tenang.')">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/nucomu/hero_flatlay_bg.jpg'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $layoutBrandName . ' — Tempat Kembali, Rasa yang Dirindukan | Tulungagung')">
    <meta name="twitter:description" content="@yield('meta_description', $layoutBrandName . ' — Kafe bernuansa monokrom hangat di Tulungagung untuk menikmati kopi single origin, dessert artisanal, dan waktu yang tenang.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/nucomu/hero_flatlay_bg.jpg'))">
    @if(!empty($layoutBrand['favicon_url']))
        <link rel="icon" href="{{ $layoutBrand['favicon_url'] }}">
    @endif
    @stack('seo_schema')

    <!-- Anti-flicker Early State Resolver for Nucomu Opening Intro & Mobile Page (Main Page Only) -->
    @if($isHomeRoute)
    <script>
        (function() {
            try {
                if (sessionStorage.getItem('nucomu_intro_seen') === '1') {
                    document.documentElement.classList.add('nucomu-intro-seen');
                } else {
                    document.documentElement.classList.add('nucomu-intro-active');
                }
            } catch (e) {
                document.documentElement.classList.add('nucomu-intro-seen');
            }

            try {
                var sectionToPage = {
                    home: 'home',
                    about: 'home',
                    'our-story-section': 'home',
                    facilities: 'home',
                    'facilities-interactive-gallery': 'home',
                    menu: 'menu',
                    galeri: 'galeri',
                    gallery: 'galeri',
                    reviews: 'galeri',
                    layanan: 'layanan',
                    info: 'info',
                    contact: 'info'
                };
                var params = new URLSearchParams(window.location.search);
                var queryTab = (params.get('tab') || '').toLowerCase();
                var rawHash = (window.location.hash || '').replace(/^#/, '').toLowerCase();
                var resolved = sectionToPage[queryTab] || sectionToPage[rawHash] || 'home';
                document.documentElement.setAttribute('data-mobile-page', resolved);
            } catch (e) {}
        })();
    </script>
    <style>
        html.nucomu-intro-seen #nucomu-intro-overlay { display: none !important; }
        html.nucomu-intro-active { overflow: hidden !important; }
        html.nucomu-intro-active body { overflow: hidden !important; }
        html.nucomu-intro-active #nucomu-intro-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            background-color: {{ $isDarkTheme ? '#0C0C0C' : '#F9F9F9' }};
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
    </style>
    <noscript>
        <style>
            #nucomu-intro-overlay { display: none !important; }
            html.nucomu-intro-active, html.nucomu-intro-active body { overflow: auto !important; }
        </style>
    </noscript>

    <!-- LCP Preload for First Hero Coffee Variant -->
    <link rel="preload" as="image" href="{{ asset('images/hero/drink.webp') }}" type="image/webp" fetchpriority="high">
    @endif

    <!-- Google Fonts: Unified Landing Page Typography (Cormorant Garamond + DM Sans + Manrope fallback) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=DM+Sans:ital,opsz,wght@0,9..40,300..900;1,9..40,400..700&family=Manrope:wght@400..700&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=DM+Sans:ital,opsz,wght@0,9..40,300..900;1,9..40,400..700&family=Manrope:wght@400..700&display=swap" rel="stylesheet">

    <!-- Font Awesome (6.5.1 for full brand icon support including X/Twitter) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Material Symbols Outlined -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <!-- Leaflet Map CSS & JS -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>

    <!-- Tailwind CSS CDN with Nucomu Palette Configuration -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'bg-page': 'var(--bg-page)',
                        'bg-section-alt': 'var(--bg-section-alt)',
                        'accent-solid': 'var(--accent-solid)',
                        'ink-black': 'var(--ink-black)',
                        'charcoal': 'var(--charcoal)',
                        'warm-ivory': 'var(--warm-ivory)',
                        'pure-white': 'var(--pure-white)',
                        'light-gray': 'var(--light-gray)',
                        'medium-gray': 'var(--medium-gray)',
                        'soft-beige': 'var(--soft-beige)',
                        'warm-stone': 'var(--warm-stone)',
                        'espresso-brown': 'var(--espresso-brown)',
                        'espresso-dark': 'var(--espresso-dark)',
                        'accent-gold': 'var(--accent-gold)',
                    },
                    fontFamily: {
                        sans: ['var(--font-sans)', 'system-ui', '-apple-system', 'sans-serif'],
                        body: ['var(--font-sans)', 'system-ui', '-apple-system', 'sans-serif'],
                        heading: ['var(--font-heading)', 'Georgia', 'serif'],
                        display: ['var(--font-heading)', 'Georgia', 'serif'],
                        editorial: ['var(--font-heading)', 'Georgia', 'serif'],
                        serif: ['var(--font-heading)', 'Georgia', 'serif'],
                        script: ['var(--font-heading)', 'Georgia', 'serif'],
                    },
                    letterSpacing: {
                        'editorial-widest': '0.15em',
                        'editorial-tighter': '-0.01em',
                    }
                }
            }
        }
    </script>

    <!-- Custom Nucomu CSS -->
    <link rel="stylesheet" href="{{ asset('css/nucomu.css') }}?v={{ filemtime(public_path('css/nucomu.css')) }}">

    <!-- Page-specific styles -->
    @stack('styles')
</head>
<body class="bg-[var(--bg-page)] text-[var(--text)] font-body antialiased selection:bg-[var(--accent-solid)] selection:text-[var(--accent-solid-text)] {{ $isHomeRoute ? 'mobile-tab-mode' : '' }} {{ $hasMobileBottomNav ? 'has-mobile-bottom-nav' : '' }}" @if($isHomeRoute) data-mobile-home-page="{{ $initialMobileTab }}" @endif>

    <!-- Opening Intro / Preloader (Main Page Only) -->
    @if(request()->routeIs('home') || request()->is('/'))
        @include('home.partials.intro')
    @endif

    <!-- Header Navigation -->
    @include('components.navbar')

    <!-- Main Content Flow -->
    <main>
        @yield('content')
    </main>

    <!-- Global Footer (Homepage merender footer di container Info; standalone /layanan tidak menampilkan footer) -->
    @if(! $isHomeRoute && ! request()->routeIs('services'))
        @include('components.footer')
    @endif

    <!-- Persistent Mobile Bottom Navigation (4 Pages: Home, Menu, Galeri, Info) -->
    @include('components.mobile-bottom-nav')

    <!-- Global Interactive Modals & Cart Drawer -->
    @include('home.modals.lightbox-modal')
    @include('home.modals.service-detail-modal')
    @include('home.modals.reservation-modal')
    @include('components.cart-drawer')

    <!-- Global Client Script Config & Bundle -->
    @php
        $globalContact = \App\Http\Controllers\NucomuController::getContactSettings();
    @endphp
    <script>
        window.NUCOMU_SITE_THEME = "{{ $activeTheme }}";
        window.NUCOMU_WA_NUMBER = "{{ $globalContact['whatsapp_clean'] ?? config('nucomu.contact.whatsapp_number', '6281234567890') }}";
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" defer></script>
    <script src="{{ asset('js/nucomu-barcode.js') }}" defer></script>
    <script>
        window.__SERVER_UPLOAD_LIMITS__ = {
            uploadMaxBytes: {{ \App\Support\FileUploadHelper::getServerUploadLimits()['upload_max_filesize_bytes'] }},
            uploadMaxRaw: '{{ \App\Support\FileUploadHelper::getServerUploadLimits()['upload_max_filesize_raw'] }}',
            postMaxBytes: {{ \App\Support\FileUploadHelper::getServerUploadLimits()['post_max_size_bytes'] }},
            postMaxRaw: '{{ \App\Support\FileUploadHelper::getServerUploadLimits()['post_max_size_raw'] }}'
        };
    </script>
    <script src="{{ asset('js/file-upload-validator.js') }}" defer></script>
    @if(request()->routeIs('home') || request()->is('/'))
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
    @endif
    <script src="{{ asset('js/nucomu.js') }}?v={{ filemtime(public_path('js/nucomu.js')) }}" defer></script>

    <!-- Page-specific scripts -->
    @stack('scripts')
</body>
</html>
