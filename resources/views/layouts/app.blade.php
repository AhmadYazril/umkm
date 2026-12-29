@php
    $layoutBrand = $brand ?? (class_exists(\App\Http\Controllers\NucomuController::class) ? \App\Http\Controllers\NucomuController::resolveBrandSettings() : config('nucomu.brand', []));
    $layoutBrandName = $layoutBrand['name'] ?? config('nucomu.brand.name', 'Nucomu Cafe');
    $activeTheme = ($siteTheme ?? \App\Models\Setting::getSiteTheme()) === 'dark' ? 'dark' : 'light';
    $isDarkTheme = $activeTheme === 'dark';
@endphp
<!DOCTYPE html>
<html lang="id" data-theme="{{ $activeTheme }}" class="scroll-smooth {{ $isDarkTheme ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    @if(config('nucomu.integrations.google_site_verification'))
        <meta name="google-site-verification" content="{{ config('nucomu.integrations.google_site_verification') }}">
    @endif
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
    <link rel="icon" href="{{ !empty($layoutBrand['favicon_url']) ? $layoutBrand['favicon_url'] : asset('favicon.ico') }}">
    @stack('seo_schema')

    <!-- Anti-flicker Early State Resolver for Nucomu Opening Intro & Standalone About Gate -->
    @php
        $isIntroAboutRoute = request()->routeIs('about', 'about.page') || request()->is('/');
        $isHomeMainRoute = request()->routeIs('home');
    @endphp
    @if($isIntroAboutRoute)
    <script>
        (function() {
            var root = document.documentElement;
            try {
                if (sessionStorage.getItem('nucomu_intro_seen') === '1') {
                    root.classList.add('nucomu-intro-seen');
                } else {
                    root.classList.add('nucomu-intro-active');
                }
            } catch (e) {
                root.classList.add('nucomu-intro-seen');
            }
            root.classList.add('about-stage-locked');
        })();
    </script>
    <style>
        html.nucomu-intro-seen #nucomu-intro-overlay { display: none !important; }
        html.nucomu-intro-active,
        html.nucomu-intro-active body,
        html.about-stage-locked,
        html.about-stage-locked body {
            overflow: hidden !important;
            height: 100vh !important;
            height: 100dvh !important;
            overscroll-behavior: none;
        }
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

    <!-- Preload Opening Poster & About Poster when available so custom videos never flash old frames -->
    @if(!empty($layoutBrand['opening_poster_url']) && (!($layoutBrand['opening_is_custom'] ?? false) || !empty($layoutBrand['opening_has_custom_poster']) || str_contains((string) $layoutBrand['opening_poster_url'], '_poster.jpg')))
        <link rel="preload" as="image" href="{{ $layoutBrand['opening_poster_url'] }}" fetchpriority="high">
    @elseif(!($layoutBrand['opening_is_custom'] ?? false) || !empty($layoutBrand['opening_has_custom_poster']))
        <link rel="preload" as="image" href="{{ asset('images/nucomu/nucomu_opening_poster.jpg') }}" fetchpriority="high">
    @endif
    @if(!empty($layoutBrand['about_cinematic_poster_url']))
        <link rel="preload" as="image" href="{{ $layoutBrand['about_cinematic_poster_url'] }}">
    @endif
    @elseif($isHomeMainRoute)
    <link rel="preload" as="image" href="{{ asset('images/hero/drink.webp') }}" type="image/webp">
    @endif

    <!-- Google Fonts: Unified Landing Page Typography (Cormorant Garamond + DM Sans + Manrope fallback) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=DM+Sans:ital,opsz,wght@0,9..40,300..900;1,9..40,400..700&family=Manrope:wght@400..700&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=DM+Sans:ital,opsz,wght@0,9..40,300..900;1,9..40,400..700&family=Manrope:wght@400..700&display=swap" rel="stylesheet">

    <!-- Font Awesome & Material Symbols (Non-render-blocking load on slow mobile networks) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    </noscript>

    @unless($isIntroAboutRoute)
    <!-- Leaflet Map CSS & JS (Skipped on Intro/About stage to keep initial mobile load fast) -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
    @endunless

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
<body class="bg-[var(--bg-page)] text-[var(--text)] font-body antialiased selection:bg-[var(--accent-solid)] selection:text-[var(--accent-solid-text)]">

    <!-- Opening Intro / Preloader (Standalone Intro & About Page Only) -->
    @if(request()->routeIs('about', 'about.page') || request()->is('/'))
        @include('home.partials.intro')
    @endif

    <!-- Header Navigation -->
    @include('components.navbar')

    <!-- Main Content Flow -->
    <main>
        @yield('content')
    </main>

    @unless(View::hasSection('hide_footer'))
        <!-- Global Footer -->
        @include('components.footer')
    @endunless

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
    <script src="{{ asset('js/nucomu.js') }}?v={{ filemtime(public_path('js/nucomu.js')) }}" defer></script>

    <!-- Page-specific scripts -->
    @stack('scripts')
</body>
</html>
