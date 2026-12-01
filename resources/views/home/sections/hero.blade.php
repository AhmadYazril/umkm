<!-- SECTION 1: HOME / HERO (PROMOTIONAL BANNERS + CURATED NUCOMU HERO SLIDES) -->
@php
    $activeBanners = $activeBanners ?? ($banners ?? collect());
    $isDarkTheme = ($siteTheme ?? \App\Models\Setting::getSiteTheme()) === 'dark';

    // Curated 3D Coffee Beans for Slide 1 matching the depth-of-field mockup composition
    $vortexBeans = [
        ['src' => 'images/hero/bean-5.webp', 'x' => -175, 'y' => -112, 'z' => -20, 'w' => 72, 'rot' => -12, 'blur' => 2.2, 'opacity' => 0.90, 'zIndex' => 14, 'animType' => 1, 'animDur' => 6.2, 'animDelay' => -0.6, 'entranceDelay' => 0.14, 'depth' => 18, 'extraClass' => 'max-sm:scale-75'],
        ['src' => 'images/hero/bean-5.webp', 'x' => -162, 'y' => 36, 'z' => 30, 'w' => 72, 'rot' => 10, 'blur' => 0, 'opacity' => 1.0, 'zIndex' => 26, 'animType' => 2, 'animDur' => 5.4, 'animDelay' => -1.3, 'entranceDelay' => 0.18, 'depth' => 26, 'extraClass' => ''],
        ['src' => 'images/hero/bean-1.webp', 'x' => 190, 'y' => -172, 'z' => 20, 'w' => 88, 'rot' => -10, 'blur' => 0.4, 'opacity' => 0.98, 'zIndex' => 24, 'animType' => 3, 'animDur' => 5.8, 'animDelay' => -2.0, 'entranceDelay' => 0.22, 'depth' => 24, 'extraClass' => ''],
        ['src' => 'images/hero/bean-2.webp', 'x' => 242, 'y' => -16, 'z' => 40, 'w' => 84, 'rot' => -16, 'blur' => 0, 'opacity' => 1.0, 'zIndex' => 26, 'animType' => 4, 'animDur' => 5.1, 'animDelay' => -2.6, 'entranceDelay' => 0.24, 'depth' => 28, 'extraClass' => ''],
        ['src' => 'images/hero/bean-1.webp', 'x' => 110, 'y' => 120, 'z' => 55, 'w' => 80, 'rot' => -6, 'blur' => 0, 'opacity' => 1.0, 'zIndex' => 28, 'animType' => 1, 'animDur' => 5.0, 'animDelay' => -0.9, 'entranceDelay' => 0.16, 'depth' => 32, 'extraClass' => ''],
        ['src' => 'images/hero/bean-3.webp', 'x' => 305, 'y' => 112, 'z' => 10, 'w' => 58, 'rot' => -24, 'blur' => 3.0, 'opacity' => 0.85, 'zIndex' => 16, 'animType' => 2, 'animDur' => 5.9, 'animDelay' => -1.7, 'entranceDelay' => 0.28, 'depth' => 24, 'extraClass' => 'max-md:hidden'],
        ['src' => 'images/hero/bean-6.webp', 'x' => 395, 'y' => 42, 'z' => 20, 'w' => 78, 'rot' => 20, 'blur' => 2.5, 'opacity' => 0.88, 'zIndex' => 22, 'animType' => 3, 'animDur' => 6.0, 'animDelay' => -2.3, 'entranceDelay' => 0.30, 'depth' => 34, 'extraClass' => 'max-md:hidden'],
    ];

    $hasActiveHeroBanners = isset($activeBanners) && $activeBanners->count() > 0;
    $slides = \App\Models\Banner::getBuiltInHeroSlides($isDarkTheme, true);
    if (empty($slides) && ! $hasActiveHeroBanners) {
        $slides = \App\Models\Banner::getBuiltInHeroSlides($isDarkTheme, false);
    }
    $totalSlides = count($slides);

    $combineHeroWithBuiltIn = \App\Models\Banner::shouldCombineWithBuiltIn();
    $desktopBuiltInSlides = ($hasActiveHeroBanners && $combineHeroWithBuiltIn) ? $slides : [];
    $desktopTotalSlideCount = ($hasActiveHeroBanners ? $activeBanners->count() : 0) + count($desktopBuiltInSlides);

    $firstBannerLayout = $hasActiveHeroBanners ? ($activeBanners->first()->layout_mode ?: 'poster') : null;
    $initialHeroBgColor = $hasActiveHeroBanners
        ? ($firstBannerLayout === 'split' && ! $isDarkTheme ? '#F9F9F9' : '#0C0C0C')
        : ($slides[0]['bg_color'] ?? '#242424');
    $initialHeroNavbarTheme = $hasActiveHeroBanners
        ? ($firstBannerLayout === 'split' && ! $isDarkTheme ? 'light' : 'dark')
        : ($slides[0]['theme'] ?? 'dark');
@endphp

<div id="hero-navbar-offset"
     class="pt-16 sm:pt-20 transition-colors duration-[800ms]"
     style="background-color: var(--hero-bg-color, {{ $initialHeroBgColor }}); transition: background-color 0.8s cubic-bezier(0.16, 1, 0.3, 1);">
<section id="home"
         data-navbar-theme="{{ $initialHeroNavbarTheme }}"
         class="relative min-h-[560px] sm:min-h-[580px] lg:min-h-[600px] flex items-center justify-center overflow-hidden border-b border-[var(--border-soft)] select-none group/hero"
         style="background-color: {{ $initialHeroBgColor }}; transition: background-color 0.8s ease;">

    <!-- Soft feathered ambient glow for subtle dark depth -->
    <div class="absolute inset-0 pointer-events-none z-1"
         style="background: radial-gradient(ellipse 70% 70% at 50% 50%, rgba(255, 255, 255, 0.04) 0%, rgba(255, 255, 255, 0.01) 60%, transparent 100%);">
    </div>

    @if($hasActiveHeroBanners)
        <!-- =========================================================================
             1. DESKTOP ONLY: PROMOTIONAL BANNERS + OPTIONAL BUILT-IN NUCOMU SLIDES
             Di HP banner TIDAK ditampilkan dan media (gambar/video) TIDAK diunduh.
             ========================================================================= -->
        <div class="hidden md:block w-full h-full absolute inset-0" id="desktop-hero-banners-wrapper">
            @foreach($activeBanners as $banner)
                @php
                    $bannerLayoutMode = $banner->layout_mode ?: 'poster';
                    $bannerSlideBg = ($bannerLayoutMode === 'split' && ! $isDarkTheme) ? '#F9F9F9' : '#0C0C0C';
                    $bannerSlideTheme = ($bannerLayoutMode === 'split' && ! $isDarkTheme) ? 'light' : 'dark';
                    $resolvedBannerLink = ! empty($banner->button_link) ? \App\Models\Banner::normalizeButtonLink($banner->button_link) : '';
                    $isExternalBannerLink = $resolvedBannerLink !== '' && preg_match('/^https?:\/\//i', $resolvedBannerLink);
                    $bannerHeadingTag = $loop->first ? 'h1' : 'h2';
                @endphp
                <div class="hero-slide-item hero-banner-slide absolute inset-0 w-full h-full flex items-center justify-center {{ $loop->first ? 'active z-10' : 'opacity-0 pointer-events-none z-0' }}"
                     data-slide-index="{{ $loop->index }}"
                     data-layout-mode="{{ $bannerLayoutMode }}"
                     data-bg-color="{{ $bannerSlideBg }}"
                     data-theme="{{ $bannerSlideTheme }}"
                     role="group"
                     aria-roledescription="slide"
                     aria-label="{{ $loop->iteration }} dari {{ $desktopTotalSlideCount }}: {{ $banner->title }}"
                     aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
                     {!! $loop->first ? '' : 'inert' !!}>

                    @if($bannerLayoutMode === 'poster')
                        <!-- MODE 1: POSTER (Full Edge-to-Edge Desktop) -->
                        @if($resolvedBannerLink !== '')
                            <a href="{{ $resolvedBannerLink }}"
                               @if($isExternalBannerLink) target="_blank" rel="noopener noreferrer" @endif
                               class="group/poster relative w-full h-full flex items-center justify-center overflow-hidden block cursor-pointer"
                               title="{{ $banner->title }}">
                        @else
                            <div class="relative w-full h-full flex items-center justify-center overflow-hidden">
                        @endif
                            @if($banner->media_type === 'video')
                                <video class="w-full h-full object-cover desktop-banner-video"
                                       preload="none" muted loop playsinline
                                       data-desktop-src="{{ $banner->media_url }}">
                                    <source data-desktop-src="{{ $banner->media_url }}" type="video/mp4">
                                </video>
                            @else
                                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1920 800'%3E%3C/svg%3E"
                                     data-desktop-src="{{ $banner->media_url }}"
                                     alt="{{ $banner->title }}"
                                     class="w-full h-full object-cover desktop-banner-img transition-transform duration-700 ease-out group-hover/poster:scale-[1.015]">
                            @endif

                        @if($resolvedBannerLink !== '')
                            </a>
                        @else
                            </div>
                        @endif

                    @elseif($bannerLayoutMode === 'overlay')
                        <!-- MODE 2: OVERLAY - Background Media with Text on Top -->
                        <div class="relative w-full h-full flex items-center justify-center overflow-hidden">
                            <div class="absolute inset-0 z-0">
                                @if($banner->media_type === 'video')
                                    <video class="w-full h-full object-cover desktop-banner-video"
                                           preload="none" muted loop playsinline
                                           data-desktop-src="{{ $banner->media_url }}">
                                        <source data-desktop-src="{{ $banner->media_url }}" type="video/mp4">
                                    </video>
                                @else
                                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1920 800'%3E%3C/svg%3E"
                                         data-desktop-src="{{ $banner->media_url }}"
                                         alt="{{ $banner->title }}"
                                         class="w-full h-full object-cover desktop-banner-img">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/55 to-black/35 backdrop-blur-[0.5px]"></div>
                            </div>

                            <div class="relative z-20 max-w-6xl lg:max-w-[1152px] mx-auto px-6 sm:px-10 lg:px-[56px] py-12 lg:py-[64px] w-full text-left hero-text-content">
                                @if($banner->subtitle)
                                    <p class="font-script text-2xl sm:text-3xl lg:text-[36px] text-stone-300 mb-1.5 leading-tight">
                                        {{ $banner->subtitle }}
                                    </p>
                                @endif

                                <{{ $bannerHeadingTag }} class="font-editorial text-3xl sm:text-5xl lg:text-[60px] font-bold text-white leading-[1.08] mb-3 tracking-tight drop-shadow-sm max-w-2xl lg:max-w-[672px]">
                                    {{ $banner->title }}
                                </{{ $bannerHeadingTag }}>

                                <div class="inline-flex items-center space-x-2 mb-3 bg-white/15 backdrop-blur-md px-3.5 py-1 rounded-full border border-white/25 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#555555]"></span>
                                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-editorial-widest text-white">
                                        Nucomu Promo • Tulungagung
                                    </span>
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#555555]"></span>
                                </div>

                                @if($banner->description)
                                    <p class="font-body text-xs sm:text-sm lg:text-[14px] text-stone-200 max-w-lg lg:max-w-[512px] leading-relaxed mb-6 font-normal drop-shadow-xs">
                                        {{ $banner->description }}
                                    </p>
                                @endif

                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ $resolvedBannerLink ?: '#menu' }}"
                                       @if($isExternalBannerLink) target="_blank" rel="noopener noreferrer" @endif
                                       class="inline-flex items-center justify-center bg-[#F5F2EE] hover:bg-white text-[#111111] text-xs lg:text-[12px] font-bold uppercase tracking-widest px-7 lg:px-[28px] py-3 lg:py-[12px] rounded-full shadow-md transition-all duration-200 active:scale-95 cursor-pointer">
                                        {{ $banner->button_text ?: 'PESAN SEKARANG' }}
                                    </a>
                                    <a href="#menu"
                                       class="inline-flex items-center justify-center bg-black/40 hover:bg-white/15 text-[#F5F5F5] border border-white/45 text-xs lg:text-[12px] font-bold uppercase tracking-widest px-6 lg:px-[24px] py-3 lg:py-[12px] rounded-full shadow-sm hover:shadow transition-all duration-200 active:scale-95 backdrop-blur-xs">
                                        DAFTAR MENU
                                    </a>
                                </div>
                            </div>
                        </div>

                    @else
                        <!-- MODE 3: TERBAGI (SPLIT) - Left Text + Right Media Card -->
                        <div class="relative z-20 max-w-6xl lg:max-w-[1152px] mx-auto px-5 sm:px-8 lg:px-[48px] py-10 sm:py-12 lg:py-[56px] w-full">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-[48px] items-center">

                                <div class="hero-text-content lg:col-span-6 text-left order-2 lg:order-1">
                                    @if($banner->subtitle)
                                        <p class="font-script text-2xl sm:text-3xl lg:text-[36px] text-[var(--text-muted)] mb-1.5 leading-tight">
                                            {{ $banner->subtitle }}
                                        </p>
                                    @endif

                                    <{{ $bannerHeadingTag }} class="font-editorial text-3xl sm:text-5xl lg:text-[60px] font-bold text-[var(--text)] leading-[1.08] mb-3 tracking-tight">
                                        {{ $banner->title }}
                                    </{{ $bannerHeadingTag }}>

                                    <div class="inline-flex items-center space-x-2 mb-3 bg-[var(--surface-strong)] backdrop-blur-sm px-3.5 py-1 rounded-full border border-[var(--border)] shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-editorial-widest text-[var(--text-muted)]">
                                            Nucomu Promo • Tulungagung
                                        </span>
                                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                                    </div>

                                    @if($banner->description)
                                        <p class="font-body text-xs sm:text-sm lg:text-[14px] text-[var(--text-muted)] max-w-lg lg:max-w-[512px] leading-relaxed mb-6 font-normal">
                                            {{ $banner->description }}
                                        </p>
                                    @endif

                                    <div class="flex flex-wrap items-center gap-3">
                                        <a href="{{ $resolvedBannerLink ?: '#menu' }}"
                                           @if($isExternalBannerLink) target="_blank" rel="noopener noreferrer" @endif
                                           class="inline-flex items-center justify-center bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs lg:text-[12px] font-bold uppercase tracking-widest px-7 lg:px-[28px] py-3 lg:py-[12px] rounded-full shadow-md transition-all duration-200 active:scale-95 cursor-pointer">
                                            {{ $banner->button_text ?: 'PESAN SEKARANG' }}
                                        </a>
                                        <a href="#menu"
                                           class="inline-flex items-center justify-center bg-transparent hover:bg-[var(--btn-outline-hover-bg)] text-[var(--text)] border border-[var(--btn-outline)] text-xs lg:text-[12px] font-bold uppercase tracking-widest px-6 lg:px-[24px] py-3 lg:py-[12px] rounded-full shadow-sm hover:shadow transition-all duration-200 active:scale-95">
                                            DAFTAR MENU
                                        </a>
                                    </div>
                                </div>

                                <div class="hero-video-container lg:col-span-6 flex justify-center lg:justify-end order-1 lg:order-2">
                                    <div class="relative w-full max-w-sm sm:max-w-md lg:max-w-[500px] aspect-[16/10] overflow-hidden bg-transparent group rounded-[24px] shadow-card border border-[var(--border)]">
                                        @if($banner->media_type === 'video')
                                            <video class="hero-slide-video w-full h-full object-cover rounded-[24px] desktop-banner-video"
                                                   preload="none" muted loop playsinline
                                                   data-desktop-src="{{ $banner->media_url }}">
                                                <source data-desktop-src="{{ $banner->media_url }}" type="video/mp4">
                                            </video>
                                        @else
                                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1600 1000'%3E%3C/svg%3E"
                                                 data-desktop-src="{{ $banner->media_url }}"
                                                 alt="{{ $banner->title }}"
                                                 class="w-full h-full object-cover rounded-[24px] desktop-banner-img">
                                        @endif
                                        <div class="absolute bottom-3 left-3 bg-[var(--overlay-pill-bg)] backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider text-[var(--overlay-pill-text)] border border-[var(--overlay-pill-border)] shadow-sm flex items-center space-x-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                                            <span>{{ $banner->subtitle ?: 'Special Banner' }}</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endif

                </div>
            @endforeach

            @foreach($desktopBuiltInSlides as $bIdx => $slide)
                @php
                    $combinedIdx = $activeBanners->count() + $bIdx;
                @endphp
                <div class="hero-slide-item hero-banner-slide absolute inset-0 w-full h-full flex items-center justify-center opacity-0 pointer-events-none z-0"
                     data-slide-index="{{ $combinedIdx }}"
                     data-layout-mode="split"
                     data-bg-color="{{ $slide['bg_color'] }}"
                     data-theme="{{ $slide['theme'] }}"
                     role="group"
                     aria-roledescription="slide"
                     aria-label="{{ $combinedIdx + 1 }} dari {{ $desktopTotalSlideCount }}: {{ $slide['giant_headline'] }}"
                     aria-hidden="true"
                     inert>
                    @include('home.sections.hero-builtin-slide-content', [
                        'slide' => $slide,
                        'isDarkTheme' => $isDarkTheme,
                        'vortexBeans' => $vortexBeans,
                    ])
                </div>
            @endforeach
        </div>

        <!-- =========================================================================
             2. MOBILE ONLY (SCREEN WIDTH < 768px): HERO BAWAAN WEB
             Di HP banner tidak ditampilkan sama sekali dan tidak mengunduh berkas banner.
             ========================================================================= -->
        <div class="block md:hidden w-full h-full absolute inset-0" id="mobile-hero-fallback-wrapper">
            @include('home.sections.hero-default-slides')
        </div>

    @else
        <!-- =========================================================================
             TIDAK ADA BANNER PROMO AKTIF: TAMPILKAN HERO BAWAAN KAFE (SEMUA LAYAR)
             ========================================================================= -->
        <div class="w-full h-full absolute inset-0" id="default-hero-slides-wrapper">
            @foreach($slides as $index => $slide)
                <div id="hero-slide-{{ $index }}"
                     class="hero-slide-item absolute inset-0 w-full h-full flex items-center justify-center {{ $index === 0 ? 'active z-10 opacity-100' : 'opacity-0 pointer-events-none z-0' }}"
                     data-slide-index="{{ $index }}"
                     data-bg-color="{{ $slide['bg_color'] }}"
                     data-theme="{{ $slide['theme'] }}"
                     role="group"
                     aria-roledescription="slide"
                     aria-label="{{ $index + 1 }} dari {{ $totalSlides }}: {{ $slide['headline_line1'] ?? $slide['giant_headline'] }}"
                     aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                     {!! $index !== 0 ? 'inert' : '' !!}>
                    @include('home.sections.hero-builtin-slide-content', [
                        'slide' => $slide,
                        'isDarkTheme' => $isDarkTheme,
                        'vortexBeans' => $vortexBeans,
                    ])
                </div>
            @endforeach
        </div>
    @endif

    <!-- =========================================================================
         CAROUSEL CONTROLS: ARROWS, DOTS & PAUSE/PLAY
         ========================================================================= -->
    @if($hasActiveHeroBanners)
        <!-- Desktop Nav Arrows (Bila total slide desktop > 1) -->
        @if($desktopTotalSlideCount > 1)
            <button type="button"
                    onclick="prevHeroSlide()"
                    class="hero-nav-arrow hero-prev-arrow hidden md:flex items-center justify-center w-10 h-10 lg:w-[44px] lg:h-[44px] rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md absolute left-4 lg:left-8 top-1/2 -translate-y-1/2 z-30 shadow-[0_4px_16px_rgba(0,0,0,0.45)] cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
                    aria-label="Slide Sebelumnya">
                <span class="material-symbols-outlined text-xl">chevron_left</span>
            </button>
            <button type="button"
                    onclick="nextHeroSlide()"
                    class="hero-nav-arrow hero-next-arrow hidden md:flex items-center justify-center w-10 h-10 lg:w-[44px] lg:h-[44px] rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md absolute right-4 lg:right-8 top-1/2 -translate-y-1/2 z-30 shadow-[0_4px_16px_rgba(0,0,0,0.45)] cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
                    aria-label="Slide Berikutnya">
                <span class="material-symbols-outlined text-xl">chevron_right</span>
            </button>

            <!-- Desktop Controls Bar: Dots + Pause/Play -->
            <div class="hero-controls-bar hidden md:flex absolute bottom-10 lg:bottom-[46px] left-1/2 -translate-x-1/2 z-30 items-center gap-2.5 bg-black/60 hover:bg-black/75 backdrop-blur-md pl-3.5 pr-2.5 py-1.5 rounded-full border border-white/20 shadow-md text-white select-none" id="desktop-hero-dots">
                <div class="flex items-center gap-1.5" role="tablist" aria-label="Indikator Slide Banner">
                    @for($dIdx = 0; $dIdx < $desktopTotalSlideCount; $dIdx++)
                        <button type="button"
                                onclick="goToHeroSlide({{ $dIdx }})"
                                class="hero-dot-btn {{ $dIdx === 0 ? 'w-6 bg-white' : 'w-2 bg-white/35 hover:bg-white/70' }} h-1.5 rounded-full transition-all duration-300"
                                role="tab"
                                aria-selected="{{ $dIdx === 0 ? 'true' : 'false' }}"
                                aria-label="Ke slide {{ $dIdx + 1 }}"></button>
                    @endfor
                </div>
                <span class="w-px h-3.5 bg-white/25" aria-hidden="true"></span>
                <button type="button"
                        onclick="toggleHeroAutoplay()"
                        class="hero-pause-btn w-6 h-6 flex items-center justify-center text-white/80 hover:text-white transition-colors focus:outline-none focus-visible:ring-1 focus-visible:ring-white/50 rounded-full cursor-pointer"
                        aria-label="Jeda tayangan slide otomatis"
                        title="Jeda / Putar tayangan otomatis">
                    <span class="hero-pause-icon material-symbols-outlined text-base">pause</span>
                </button>
            </div>
        @endif

        <!-- Mobile Indicator Dots (4 Slide Hero Fallback: Tiramisu, Cheesecake, Spaghetti, Kopi Susu) -->
        <div class="hero-controls-bar flex md:hidden absolute bottom-4 left-1/2 -translate-x-1/2 z-30 items-center gap-2 bg-black/60 hover:bg-black/75 backdrop-blur-md pl-3.5 pr-2.5 py-1.5 rounded-full border border-white/20 shadow-md text-white select-none" id="mobile-hero-dots">
            <div class="flex items-center gap-1.5" role="tablist" aria-label="Indikator Slide Mobile">
                @for($mIdx = 0; $mIdx < 4; $mIdx++)
                    <button type="button"
                            onclick="goToHeroSlide({{ $mIdx }})"
                            class="hero-dot-btn {{ $mIdx === 0 ? 'w-6 bg-white' : 'w-2 bg-white/35 hover:bg-white/70' }} h-1.5 rounded-full transition-all duration-300"
                            role="tab"
                            aria-selected="{{ $mIdx === 0 ? 'true' : 'false' }}"
                            aria-label="Slide {{ $mIdx + 1 }}"></button>
                @endfor
            </div>
            <span class="w-px h-3.5 bg-white/25" aria-hidden="true"></span>
            <button type="button"
                    onclick="toggleHeroAutoplay()"
                    class="hero-pause-btn w-6 h-6 flex items-center justify-center text-white/80 hover:text-white transition-colors focus:outline-none focus-visible:ring-1 focus-visible:ring-white/50 rounded-full cursor-pointer"
                    aria-label="Jeda tayangan slide otomatis"
                    title="Jeda / Putar tayangan otomatis">
                <span class="hero-pause-icon material-symbols-outlined text-base">pause</span>
            </button>
        </div>
    @else
        @if($totalSlides > 1)
        <!-- Left Carousel Arrow -->
        <button type="button"
                onclick="prevHeroSlide()"
                class="hero-nav-arrow hero-prev-arrow hidden sm:flex items-center justify-center w-10 h-10 lg:w-[44px] lg:h-[44px] rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md shadow-[0_4px_16px_rgba(0,0,0,0.45)] absolute left-4 lg:left-[32px] top-1/2 -translate-y-1/2 z-30 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
                aria-label="Slide Sebelumnya">
            <span class="material-symbols-outlined text-xl lg:text-[20px]">chevron_left</span>
        </button>

        <!-- Right Carousel Arrow -->
        <button type="button"
                onclick="nextHeroSlide()"
                class="hero-nav-arrow hero-next-arrow hidden sm:flex items-center justify-center w-10 h-10 lg:w-[44px] lg:h-[44px] rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md shadow-[0_4px_16px_rgba(0,0,0,0.45)] absolute right-4 lg:right-[32px] top-1/2 -translate-y-1/2 z-30 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
                aria-label="Slide Berikutnya">
            <span class="material-symbols-outlined text-xl lg:text-[20px]">chevron_right</span>
        </button>

        <!-- Bottom Controls Bar: Dots, Pause/Play -->
        <div class="hero-controls-bar absolute bottom-10 sm:bottom-11 lg:bottom-[46px] left-1/2 -translate-x-1/2 z-30 flex items-center gap-2.5 sm:gap-3 bg-black/55 hover:bg-black/70 backdrop-blur-md pl-3.5 pr-2.5 py-1.5 sm:py-2 rounded-full border border-white/20 text-white select-none shadow-md" id="default-hero-dots">
            <div class="flex items-center gap-1.5" role="tablist" aria-label="Indikator Slide Hero">
                @foreach($slides as $idx => $s)
                    <button type="button"
                            onclick="goToHeroSlide({{ $idx }})"
                            class="hero-dot-btn h-1.5 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-6 bg-white' : 'w-2 bg-white/35 hover:bg-white/70' }}"
                            role="tab"
                            id="hero-tab-{{ $idx }}"
                            aria-controls="hero-slide-{{ $idx }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            aria-label="Ke slide {{ $idx + 1 }}"></button>
                @endforeach
            </div>

            <span class="w-px h-3.5 bg-white/25" aria-hidden="true"></span>

            <button type="button"
                    id="hero-pause-btn"
                    onclick="toggleHeroAutoplay()"
                    class="hero-pause-btn w-6 h-6 flex items-center justify-center text-white/80 hover:text-white transition-colors focus:outline-none focus-visible:ring-1 focus-visible:ring-white/50 rounded-full cursor-pointer"
                    aria-label="Jeda tayangan slide otomatis"
                    title="Jeda / Putar tayangan otomatis">
                <span id="hero-pause-icon" class="hero-pause-icon material-symbols-outlined text-base">pause</span>
            </button>
        </div>
        @endif
    @endif

</section>
</div>
