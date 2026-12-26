<!-- INTRO / OPENING EXPERIENCE — NOC COFFEE INSPIRED FULLSCREEN LIQUID PORTAL & MOVING IMAGERY -->
@php
    $openingBrandName = $brand['name'] ?? config('nucomu.brand.name', 'Nucomu Cafe');
    $openingVideoRel = 'videos/nucomu_opening_motion.mp4';
    $defaultOpeningVideoUrl = file_exists(public_path($openingVideoRel))
        ? asset($openingVideoRel).'?v='.filemtime(public_path($openingVideoRel))
        : asset($openingVideoRel);
    $openingVideoUrl = !empty($brand['opening_video_url'])
        ? $brand['opening_video_url']
        : $defaultOpeningVideoUrl;
    $openingMobileVideoUrl = !empty($brand['opening_mobile_video_url'])
        ? $brand['opening_mobile_video_url']
        : $openingVideoUrl;
    $isMobileUa = preg_match('/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile/i', (string) request()->header('User-Agent', '')) === 1;
    $initialOpeningVideoUrl = $isMobileUa ? $openingMobileVideoUrl : $openingVideoUrl;
    $openingVideoMime = !empty($brand['opening_video_mime'])
        ? $brand['opening_video_mime']
        : 'video/mp4';

    $openingIsCustomVideo = (bool) ($brand['opening_is_custom'] ?? false);
    $openingHasCustomPoster = (bool) ($brand['opening_has_custom_poster'] ?? false);

    $openingPosterRel = 'images/nucomu/nucomu_opening_poster.jpg';
    $defaultOpeningPosterUrl = file_exists(public_path($openingPosterRel))
        ? asset($openingPosterRel).'?v='.filemtime(public_path($openingPosterRel))
        : asset('images/nucomu/nucomu_about_poster.jpg');
    $openingPosterUrl = array_key_exists('opening_poster_url', $brand ?? [])
        ? (string) $brand['opening_poster_url']
        : $defaultOpeningPosterUrl;
    $openingHasVisiblePoster = $openingPosterUrl !== '';
    $openingFallbackImgUrl = !empty($brand['opening_fallback_url'])
        ? $brand['opening_fallback_url']
        : ($openingHasVisiblePoster ? $openingPosterUrl : asset('images/nucomu/nucomu_about_poster.jpg'));
    $openingLogoUrl = !empty($brand['has_custom_logo'])
        ? ($brand['logo_url'] ?? asset('images/nucomu/nucomu_logo_brand.png'))
        : asset('images/nucomu/nucomu_logo_brand.png');
@endphp

<div id="nucomu-intro-overlay"
     class="nucomu-intro-overlay fixed inset-0 z-[99999] bg-[var(--intro-bg)] flex flex-col items-center justify-center select-none overflow-hidden"
     role="dialog"
     aria-modal="true"
     aria-label="Pembukaan {{ $openingBrandName }}">

    {{-- Top Minimalist Frosted Continuity Bar (Aligns seamlessly with #main-navbar.navbar--noc) --}}
    <div class="nucomu-intro-topbar pointer-events-none absolute top-0 inset-x-0 z-20 h-16 sm:h-20 lg:h-[80px] flex items-center justify-center px-5"
         aria-hidden="true">
        <span class="nucomu-intro-topbar-label text-[10px] sm:text-[11px] font-body font-medium uppercase tracking-[0.28em]">
            Tulungagung &middot; Espresso Craft
        </span>
    </div>

    {{-- Layer 1: Fullscreen Composited Video Stage (Always playing smoothly behind monochrome liquid-drop curtain) --}}
    <div id="nucomu-intro-portal"
         class="nucomu-intro-portal pointer-events-none absolute inset-0 z-10 overflow-hidden"
         aria-hidden="true">
        <img id="nucomu-intro-poster"
             src="{{ $openingFallbackImgUrl }}"
             alt=""
             loading="{{ $openingHasVisiblePoster ? 'eager' : 'lazy' }}"
             decoding="async"
             data-error-only="{{ $openingHasVisiblePoster ? '0' : '1' }}"
             onerror="this.style.opacity='0';"
             class="nucomu-intro-poster absolute inset-0 w-full h-full object-cover object-[50%_48%] select-none pointer-events-none {{ $openingHasVisiblePoster ? '' : 'opacity-0' }}">

        <video id="nucomu-intro-video"
               class="nucomu-intro-video relative z-[1] w-full h-full object-cover object-[50%_48%] select-none pointer-events-none"
               autoplay
               muted
               loop
               playsinline
               webkit-playsinline="true"
               preload="auto"
               data-is-custom="{{ $openingIsCustomVideo ? '1' : '0' }}"
               data-desktop-src="{{ $openingVideoUrl }}"
               data-mobile-src="{{ $openingMobileVideoUrl }}"
               @if($openingPosterUrl !== '') poster="{{ $openingPosterUrl }}" @endif>
            <source src="{{ $initialOpeningVideoUrl }}" type="{{ $openingVideoMime }}">
        </video>
        <script>
            (function() {
                var v = document.getElementById('nucomu-intro-video');
                if (!v || document.documentElement.classList.contains('nucomu-intro-seen')) return;
                var mSrc = v.getAttribute('data-mobile-src');
                var s = v.querySelector('source');
                if (window.innerWidth < 768 && mSrc && s && s.getAttribute('src') !== mSrc) {
                    s.setAttribute('src', mSrc);
                    v.load();
                }
                v.muted = true;
                v.playsInline = true;
                var p = v.play();
                if (p && typeof p.catch === 'function') p.catch(function() {});
            })();
        </script>

        {{-- Subtle warm monochrome-neutral vignette for crisp logo & scroll cue contrast --}}
        <div class="nucomu-intro-portal-scrim absolute inset-0 z-[2]" aria-hidden="true"></div>

        {{-- Soft Feathered Radial Mist + Base Curtain (Dissolves gently once video is already running) --}}
        <div class="nucomu-intro-mist" aria-hidden="true"></div>
        <div id="nucomu-intro-curtain" class="nucomu-intro-curtain absolute inset-0 z-[4]" aria-hidden="true"></div>
    </div>

    {{-- Layer 2: Nucomu Signature Animated Emblem & Editorial Typography --}}
    <div class="nucomu-intro-content relative z-20 flex flex-col items-center justify-center text-center px-4">
        <!-- SVG Logo Animasi Nucomu (Geometri presisi n-u kongruen & titik kanan tengah) -->
        <svg id="nucomu-intro-svg"
             class="nucomu-intro-svg"
             viewBox="0 0 216 236"
             shape-rendering="geometricPrecision"
             aria-label="{{ $openingBrandName }}"
             role="img">
            <circle class="intro-ring" cx="109" cy="118" r="81" pathLength="1000"/>

            <g class="intro-logo">
                <path class="intro-mark" data-part="n" pathLength="1000" d="M88 116V88.5A10.5 10.5 0 0 1 109 88.5V116"/>
                <path class="intro-mark" data-part="u" pathLength="1000" d="M109 120V147.5A10.5 10.5 0 0 0 130 147.5V120"/>
                <circle class="intro-dot" cx="130" cy="110.5" r="5.5"/>
            </g>
        </svg>

        <!-- Teks Branding "NUCOMU CAFE" -->
        <span class="intro-text mt-3 sm:mt-4 text-[13px] sm:text-[14px] font-semibold uppercase tracking-[0.30em] font-body">
            {{ strtoupper($openingBrandName) }}
        </span>

        <span class="intro-subtext mt-1.5 text-[10.5px] sm:text-[11px] font-body font-light tracking-[0.18em] uppercase">
            Ruang Tenang &amp; Kopi Hangat
        </span>
    </div>

    {{-- Layer 3: NOC-Inspired Minimalist Traveling Hairline Cue (Clickable & Scroll-Ready) --}}
    <button type="button"
            id="nucomu-intro-cue-btn"
            onclick="window.enterNucomuAboutFromOpening?.()"
            class="nucomu-intro-cue absolute bottom-8 left-1/2 -translate-x-1/2 z-30 flex flex-col items-center gap-2.5 bg-transparent border-0 p-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)] rounded-md"
            aria-label="Masuk ke Cerita Kami">
        <span class="nucomu-intro-cue-label text-[10.5px] sm:text-[11px] font-body tracking-[0.16em] uppercase whitespace-nowrap">
            Masuk ke Cerita Kami
        </span>
        <span class="nucomu-intro-cue-track" aria-hidden="true">
            <span class="nucomu-intro-cue-segment"></span>
        </span>
    </button>

    {{-- Hidden prewarm for smooth About logo visual continuity --}}
    <img src="{{ $openingLogoUrl }}" alt="" class="hidden" aria-hidden="true">
</div>

<!-- Instant Inline Fallback & Key Handler (Ensures Skip & Esc work even before external JS finishes loading) -->
<script>
    (function() {
        var root = document.documentElement;
        if (!window.__nucomuIntroStartTime) {
            window.__nucomuIntroStartTime = performance.now();
        }
        if (root.classList.contains('nucomu-intro-active') && !root.classList.contains('nucomu-intro-seen')) {
            requestAnimationFrame(function() {
                if (root.classList.contains('nucomu-intro-active') && !window.nucomuIntroIsDone) {
                    root.classList.add('nucomu-intro-play');
                }
            });
            // Block accidental background scroll/momentum before external JS initializes
            function guardPreInitTouchMove(e) {
                if (!root.classList.contains('nucomu-intro-active') || window.nucomuIntroIsDone) {
                    window.removeEventListener('touchmove', guardPreInitTouchMove);
                    return;
                }
                if (typeof window.__nucomuOpeningTouchReady !== 'function') {
                    e.preventDefault();
                }
            }
            window.addEventListener('touchmove', guardPreInitTouchMove, { passive: false });
        }
        if (!window.skipNucomuIntro) {
            window.skipNucomuIntro = function() {
                var overlay = document.getElementById('nucomu-intro-overlay');
                if (!overlay || overlay.dataset.finished === 'true') return;
                overlay.dataset.finished = 'true';
                window.nucomuIntroIsDone = true;
                overlay.classList.add('is-fading');
                setTimeout(function() {
                    try { sessionStorage.setItem('nucomu_intro_seen', '1'); } catch (e) {}
                    if (overlay && overlay.parentNode) {
                        overlay.parentNode.removeChild(overlay);
                    }
                    document.documentElement.classList.remove('nucomu-intro-active', 'nucomu-intro-play', 'nucomu-intro-portal-open', 'nucomu-intro-leaving');
                    document.documentElement.classList.add('nucomu-intro-seen');
                    document.documentElement.style.overflow = '';
                    document.body.style.overflow = '';
                    if (document.getElementById('about') && window.location.pathname === '/' && !window.location.hash && window.history && typeof window.history.replaceState === 'function') {
                        try { window.history.replaceState(null, '', '/about'); } catch (err) {}
                    }
                    window.dispatchEvent(new CustomEvent('nucomu:intro-done'));
                }, 360);
            };
        }
        if (!window.enterNucomuAboutFromOpening) {
            window.enterNucomuAboutFromOpening = window.skipNucomuIntro;
        }
        function handleIntroEarlyEsc(e) {
            if (e.key === 'Escape') {
                var isActive = document.documentElement.classList.contains('nucomu-intro-active') && !window.nucomuIntroIsDone;
                var overlay = document.getElementById('nucomu-intro-overlay');
                if (isActive && overlay && !overlay.classList.contains('is-fading') && !overlay.classList.contains('is-leaving')) {
                    window.skipNucomuIntro();
                    window.removeEventListener('keydown', handleIntroEarlyEsc);
                }
            }
        }
        window.addEventListener('keydown', handleIntroEarlyEsc);
    })();
</script>
