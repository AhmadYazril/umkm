<!-- SECTION 02: ABOUT NUCOMU CAFE (CINEMATIC STORYTELLING — INSPIRED BY NOC COFFEE) -->
@php
    $aboutBrandName = $brand['name'] ?? 'Nucomu Cafe';
    $aboutLabel = !empty($brand['about_label']) ? $brand['about_label'] : 'OUR STORY / TENTANG KAMI';
    $aboutHeadline = !empty($brand['cafe_story_headline'])
        ? $brand['cafe_story_headline']
        : 'Berawal dari Rasa, Kembali karena Rindu.';
    $aboutP1 = $brand['cafe_story_p1'] ?? 'Nucomu Cafe menghadirkan ruang yang tenang dan nyaman di Tulungagung untuk menikmati kopi, dessert, makanan, serta waktu bersama orang-orang terdekat.';
    $aboutP2 = $brand['cafe_story_p2'] ?? 'Dengan paduan estetika monokrom hangat dan material alami, setiap sudut dirancang agar Anda dapat beristirahat sejenak dari kesibukan harian dan menikmati obrolan yang mengalir perlahan.';

    $aboutVideoRelPath = 'videos/nucomu_cafe_about_bg.mp4';
    $aboutVideoAbsPath = public_path($aboutVideoRelPath);
    $defaultAboutVideoUrl = file_exists($aboutVideoAbsPath)
        ? asset($aboutVideoRelPath) . '?v=' . filemtime($aboutVideoAbsPath)
        : asset($aboutVideoRelPath);
    $aboutVideoUrl = !empty($brand['about_cinematic_video_url'])
        ? $brand['about_cinematic_video_url']
        : $defaultAboutVideoUrl;
    $aboutMobileVideoUrl = !empty($brand['about_cinematic_mobile_video_url'])
        ? $brand['about_cinematic_mobile_video_url']
        : $aboutVideoUrl;
    $isAboutMobileUa = preg_match('/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile/i', (string) request()->header('User-Agent', '')) === 1;
    $initialAboutVideoUrl = $isAboutMobileUa ? $aboutMobileVideoUrl : $aboutVideoUrl;
    $aboutVideoMime = !empty($brand['about_cinematic_video_mime'])
        ? $brand['about_cinematic_video_mime']
        : 'video/mp4';
    $aboutIsCustomVideo = (bool) ($brand['about_cinematic_is_custom'] ?? false);
    $aboutHasCustomPoster = (bool) ($brand['about_cinematic_has_custom_poster'] ?? false);
    $aboutThemeMode = ($siteTheme ?? \App\Models\Setting::getSiteTheme()) === 'dark' ? 'dark' : 'light';

    $aboutPosterRelPath = 'images/nucomu/nucomu_about_poster.jpg';
    $defaultAboutPosterUrl = file_exists(public_path($aboutPosterRelPath))
        ? asset($aboutPosterRelPath) . '?v=' . filemtime(public_path($aboutPosterRelPath))
        : asset('images/nucomu/nucomu_story_1.png');
    $aboutPosterUrl = array_key_exists('about_cinematic_poster_url', $brand ?? [])
        ? (string) $brand['about_cinematic_poster_url']
        : $defaultAboutPosterUrl;
    $aboutHasVisiblePoster = $aboutPosterUrl !== '';
    $aboutLegacyFallbackImgUrl = asset('images/nucomu/nucomu_story_1.png');
    $aboutFallbackImgUrl = !empty($brand['about_cinematic_fallback_url'])
        ? $brand['about_cinematic_fallback_url']
        : ($aboutHasVisiblePoster ? $aboutPosterUrl : $aboutLegacyFallbackImgUrl);
@endphp

<section id="about"
         data-navbar-theme="{{ $aboutThemeMode }}"
         class="about-cinema-section relative overflow-hidden bg-[var(--about-stage-bg)] text-[var(--about-title-color)] border-b border-[var(--about-border)]">

    {{-- NoScript Fallback: Show complete story and CTA immediately without JS scroll progressive mask --}}
    <noscript>
        <style>
            #about .about-story-beat,
            #about .about-enter-cta-wrap {
                opacity: 1 !important;
                filter: none !important;
                transform: none !important;
                pointer-events: auto !important;
            }
        </style>
    </noscript>

    {{-- =====================================================================
         FULL-SCREEN 100VH CINEMATIC VIDEO STAGE (EDGE-TO-EDGE BEHIND NAVBAR)
         ===================================================================== --}}
    <div class="about-cinema-media">
        <div class="about-cinema-frame relative overflow-hidden bg-[var(--about-stage-bg)]">

            {{-- Poster / Error Fallback Layer (Hidden immediately for custom videos without an extracted/custom poster so old video frame never flashes) --}}
            <img id="about-video-fallback"
                 src="{{ $aboutFallbackImgUrl }}"
                 alt="Suasana {{ $aboutBrandName }} — Kopi &amp; Ruang Hangat di Tulungagung"
                 loading="{{ $aboutHasVisiblePoster ? 'eager' : 'lazy' }}"
                 decoding="async"
                 data-error-only="{{ $aboutHasVisiblePoster ? '0' : '1' }}"
                 onerror="this.onerror=null;this.src='{{ $aboutLegacyFallbackImgUrl }}';"
                 class="about-cinema-poster absolute inset-0 w-full h-full object-cover object-[50%_45%] select-none pointer-events-none {{ $aboutHasVisiblePoster ? '' : 'opacity-0' }}">

            {{-- Primary Full-Viewport Looping Video (Muted, Autoplay, Loop, PlaysInline, No Controls) --}}
            <video id="about-cinematic-video"
                   class="about-cinema-video relative z-[1] w-full h-full object-cover object-[50%_45%] select-none pointer-events-none"
                   autoplay
                   muted
                   loop
                   playsinline
                   webkit-playsinline="true"
                   preload="{{ $isAboutMobileUa ? 'metadata' : 'auto' }}"
                   @if($aboutPosterUrl !== '') poster="{{ $aboutPosterUrl }}" @endif
                   data-is-custom="{{ $aboutIsCustomVideo ? '1' : '0' }}"
                   data-desktop-src="{{ $aboutVideoUrl }}"
                   data-mobile-src="{{ $aboutMobileVideoUrl }}"
                   aria-label="Video Cinematic Suasana {{ $aboutBrandName }}">
                <source src="{{ $initialAboutVideoUrl }}" type="{{ $aboutVideoMime }}">
            </video>
            <script>
                (function() {
                    var v = document.getElementById('about-cinematic-video');
                    if (!v) return;
                    var isMobile = window.innerWidth < 768;
                    var mSrc = v.getAttribute('data-mobile-src');
                    var s = v.querySelector('source');
                    var chosen = (isMobile && mSrc) ? mSrc : (s ? s.getAttribute('src') : '');
                    if (isMobile && mSrc && s && s.getAttribute('src') !== mSrc) {
                        s.setAttribute('src', mSrc);
                    }
                    // While Opening intro is playing on top, defer About video download so Opening video loads with 100% bandwidth
                    if (document.documentElement.classList.contains('nucomu-intro-active') && !document.documentElement.classList.contains('nucomu-intro-seen')) {
                        v.preload = 'none';
                        v.removeAttribute('autoplay');
                        if (s && chosen) {
                            s.setAttribute('data-deferred-src', chosen);
                            s.removeAttribute('src');
                        }
                        try { v.pause(); } catch (e) {}
                    } else if (isMobile && mSrc) {
                        v.load();
                    }
                })();
            </script>

            {{-- Subtle Mobile Bottom Scrim for Comfortable Text Legibility over Fullscreen Video --}}
            <div class="about-mobile-scrim" aria-hidden="true"></div>
        </div>
    </div>

    {{-- =====================================================================
         EDITORIAL STORYTELLING LAYER (LEFT TITLE / FAR-RIGHT SCROLLABLE STORY)
         ===================================================================== --}}
    <div id="our-story-section" class="about-cinema-content relative z-10 w-full h-full flex flex-col justify-end px-6 sm:px-10 lg:px-14 xl:px-20 pt-24 pb-10 sm:pb-12 lg:pb-14">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 sm:gap-8 lg:gap-12 w-full">

            {{-- LEFT EDGE: Eyebrow + Editorial Serif Display Heading (Immediate Display) --}}
            <div class="lg:w-[40%] xl:w-[42%] text-left shrink-0">
                <div class="mb-2.5 sm:mb-3.5">
                    <span class="inline-block text-[0.75rem] sm:text-[0.8125rem] lg:text-[0.875rem] font-semibold uppercase tracking-[0.24em] font-body text-[var(--about-eyebrow-color)]">
                        {{ $aboutLabel }}
                    </span>
                </div>

                <h2 class="font-editorial text-[2.5rem] sm:text-[3.375rem] lg:text-[4.5rem] xl:text-[5rem] font-medium leading-[1.03] tracking-[-0.015em] text-[var(--about-title-color)] [text-wrap:balance]">
                    Selamat Datang<br class="hidden sm:inline"> di Cerita Kami
                </h2>
            </div>

            {{-- FAR RIGHT EDGE: Minimalist NOC-Style Optical Fade & Blur Scroll Story + Scrolled Entry CTA --}}
            <div class="lg:w-[48%] xl:w-[46%] lg:ml-auto text-left flex flex-col justify-end">

                {{-- Scrollable Story Viewport (Clean borderless mist fade; CTA follows at bottom on scroll down) --}}
                <div id="about-story-scroller"
                     tabindex="0"
                     aria-label="Cerita Nucomu Cafe — gulir untuk membaca selengkapnya"
                     class="about-story-scroller relative overflow-y-auto overscroll-contain h-[29dvh] sm:h-[33dvh] lg:h-[38vh] pr-1">

                    {{-- Immediate Opening Statement (Sharp immediately on open) --}}
                    <p class="about-story-beat font-editorial text-[1.75rem] sm:text-[2.125rem] lg:text-[2.5rem] xl:text-[2.875rem] leading-[1.3] font-medium text-[var(--about-headline-color)]"
                       data-story-beat="0"
                       aria-label="{{ $aboutHeadline }}">
                        <span id="about-headline">{{ $aboutHeadline }}</span>
                    </p>

                    {{-- Enlarged Narrative Paragraphs (Focus smoothly through top/bottom mist as user scrolls) --}}
                    <p class="about-story-beat font-body text-[1.25rem] sm:text-[1.5rem] lg:text-[1.75rem] xl:text-[2rem] leading-[1.52] font-normal text-[var(--about-p1-color)] mt-6 sm:mt-8"
                       data-story-beat="1"
                       aria-label="{{ $aboutP1 }}">{{ $aboutP1 }}</p>

                    @if(!empty($aboutP2))
                        <p class="about-story-beat font-body text-[1.25rem] sm:text-[1.5rem] lg:text-[1.75rem] xl:text-[2rem] leading-[1.52] font-normal text-[var(--about-p2-color)] mt-6 sm:mt-8"
                           data-story-beat="2"
                           aria-label="{{ $aboutP2 }}">{{ $aboutP2 }}</p>
                    @endif

                    @if(!empty($brand['cafe_story_p3']))
                        <p class="about-story-beat font-body text-[1.125rem] sm:text-[1.375rem] lg:text-[1.625rem] xl:text-[1.75rem] leading-[1.56] font-normal text-[var(--about-p3-color)] mt-6 sm:mt-8"
                           data-story-beat="3"
                           aria-label="{{ $brand['cafe_story_p3'] }}">{{ $brand['cafe_story_p3'] }}</p>
                    @endif

                    @if(!empty($brand['about_tagline']))
                        <p class="sr-only">{{ $brand['about_tagline'] }}</p>
                    @endif

                    {{-- Minimalist Entry Link: Follows story flow & emerges cleanly as user scrolls down --}}
                    <div id="about-enter-home-wrap"
                         data-story-cta
                         class="about-enter-cta-wrap mt-8 sm:mt-10 pb-3 flex items-center justify-start">
                        <a id="about-enter-home-btn"
                           href="{{ route('home') }}"
                           class="about-enter-cta group inline-flex items-center gap-3 no-underline text-[1.0625rem] sm:text-[1.1875rem] lg:text-[1.375rem] font-body font-medium text-[var(--about-cta-color)] hover:text-[var(--about-cta-hover-color)] transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)] rounded-sm">
                            <span>
                                Jelajahi Beranda Nucomu
                            </span>
                            <span class="material-symbols-outlined text-[20px] transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">
                                arrow_forward
                            </span>
                        </a>
                    </div>

                    <div class="h-3 sm:h-4" aria-hidden="true"></div>
                </div>
            </div>

        </div>
    </div>
</section>
