<!-- SECTION 1: HOME / HERO (PROMOTIONAL BANNERS + CURATED NUCOMU HERO SLIDES) -->
@php
    $activeBanners = $activeBanners ?? ($banners ?? collect());
    $isDarkTheme = ($siteTheme ?? \App\Models\Setting::getSiteTheme()) === 'dark';
    $heroContact = is_array($contact ?? null) ? $contact : config('nucomu.contact', []);
    $heroInstagramUrl = array_key_exists('instagram_url', $heroContact)
        ? $heroContact['instagram_url']
        : ($heroContact['instagram'] ?? null);
    $heroTiktokUrl = array_key_exists('tiktok_url', $heroContact)
        ? $heroContact['tiktok_url']
        : ($heroContact['tiktok'] ?? null);

    $hasActiveHeroBanners = isset($activeBanners) && $activeBanners->count() > 0;
    $slides = \App\Models\Banner::getBuiltInHeroSlides($isDarkTheme, true, $allMenu ?? []);
    if (empty($slides) && ! $hasActiveHeroBanners) {
        $slides = \App\Models\Banner::getBuiltInHeroSlides($isDarkTheme, false, $allMenu ?? []);
    }
    $totalSlides = count($slides);

    $combineHeroWithBuiltIn = \App\Models\Banner::shouldCombineWithBuiltIn();
    $desktopBuiltInSlides = ($hasActiveHeroBanners && $combineHeroWithBuiltIn) ? $slides : [];
    $desktopTotalSlideCount = ($hasActiveHeroBanners ? $activeBanners->count() : 0) + count($desktopBuiltInSlides);

    $firstBannerLayout = $hasActiveHeroBanners ? ($activeBanners->first()->layout_mode ?: 'poster') : null;
    $initialHeroBgColor = $hasActiveHeroBanners
        ? ($firstBannerLayout === 'split' && ! $isDarkTheme ? '#F9F9F9' : '#0C0C0C')
        : ($slides[0]['bg_color'] ?? '#140E0A');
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

                                    <div class="inline-flex items-center space-x-2 mb-3 bg-[var(--pill-bg)] px-3.5 py-1 rounded-full border border-[var(--border)] shadow-2xs">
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
                        'heroInstagramUrl' => $heroInstagramUrl,
                        'heroTiktokUrl' => $heroTiktokUrl,
                        'slideIndex' => $combinedIdx,
                    ])
                </div>
            @endforeach
        </div>

        <div class="block md:hidden w-full h-full absolute inset-0" id="mobile-hero-fallback-wrapper">
            @include('home.sections.hero-default-slides')
        </div>

    @else
        <!-- =========================================================================
             TIDAK ADA BANNER AKTIF: TAMPILKAN HERO BAWAAN KAFE (4 SLIDE)
             Slide 1: Glace-Inspired Interactive Coffee Variants (Click-Only)
             Slide 2: Nasi Goreng | Slide 3: Sweet Moment | Slide 4: Pistachio
             ========================================================================= -->
        <div class="w-full h-full absolute inset-0" id="default-hero-slides-wrapper">
            @foreach($slides as $index => $slide)
<<<<<<< HEAD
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

            @if($slide['id'] === 'fresh-beans')
                <!-- -----------------------------------------------------------------
                     SLIDE 1: PROMO PENGGUNA BARU - KOPI PACK (EXACT MOCKUP COMPOSITION)
                     ----------------------------------------------------------------- -->
                <div class="relative w-full h-full flex items-center justify-center overflow-hidden hero-coffee-pack-canvas select-none">

                    <!-- Subtle Warm Ambient Glow Behind Center Coffee Pack -->
                    <div class="hero-glow-amber-center absolute inset-0 pointer-events-none z-10" aria-hidden="true"></div>

                    <!-- 1. Giant Embossed Black Headline Behind Both Card & Pack: DISKON 20% -->
                    <div class="hero-giant-headline absolute inset-x-0 top-[41%] md:top-[42%] -translate-y-1/2 flex items-center justify-center z-10 pointer-events-none select-none px-2 transition-transform duration-300">
                        <span class="font-sans font-extrabold uppercase text-[clamp(3.6rem,14.5vw,13.5rem)] leading-[0.9] tracking-[-0.025em] text-center whitespace-nowrap hero-giant-headline-embossed select-none">
                            {{ $slide['giant_headline'] }}
                        </span>
                    </div>

                    <!-- 2. Delicate Sweeping Golden Swoosh Trajectory Lines -->
                    <svg class="hero-golden-swoosh absolute inset-0 w-full h-full pointer-events-none z-15 select-none" viewBox="0 0 1440 620" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="none">
                        <path d="M -90 480 C 180 420, 420 510, 740 465 C 1020 425, 1180 215, 1520 145"
                              stroke="url(#goldSwooshGrad1)" stroke-width="1.4" stroke-linecap="round" />
                        <path d="M -90 500 C 200 445, 445 525, 765 480 C 1045 438, 1205 240, 1520 175"
                              stroke="url(#goldSwooshGrad2)" stroke-width="1.1" opacity="0.85" stroke-linecap="round" />
                        <path d="M 380 515 C 620 505, 920 445, 1180 275 C 1300 195, 1410 155, 1520 132"
                              stroke="url(#goldSwooshGrad1)" stroke-width="0.9" opacity="0.65" stroke-linecap="round" />
                        <defs>
                            <linearGradient id="goldSwooshGrad1" x1="0" y1="0.8" x2="1" y2="0.2">
                                <stop offset="0%" stop-color="#C8A97E" stop-opacity="0.15" />
                                <stop offset="20%" stop-color="#E5C595" stop-opacity="0.8" />
                                <stop offset="55%" stop-color="#D4AF37" stop-opacity="0.92" />
                                <stop offset="88%" stop-color="#E5C595" stop-opacity="0.8" />
                                <stop offset="100%" stop-color="#A88555" stop-opacity="0.1" />
                            </linearGradient>
                            <linearGradient id="goldSwooshGrad2" x1="0" y1="0.8" x2="1" y2="0.2">
                                <stop offset="0%" stop-color="#C8A97E" stop-opacity="0.1" />
                                <stop offset="25%" stop-color="#E5C595" stop-opacity="0.65" />
                                <stop offset="65%" stop-color="#D4AF37" stop-opacity="0.78" />
                                <stop offset="100%" stop-color="#A88555" stop-opacity="0.05" />
                            </linearGradient>
                        </defs>
                    </svg>

                    <!-- 3. Stage Container: Dead-Center Coffee Pack + Left Floating Glass Promo Card -->
                    <div class="relative z-20 max-w-7xl lg:max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-14 w-full h-full flex flex-col md:flex-row items-center justify-center gap-4 md:gap-0 pb-14 sm:pb-14 md:pb-8 pt-2">

                        <!-- Center Stage: Nucomu Coffee Pack + Orbiting Beans (Dead Center horizontally on md+) -->
                        <div class="hero-vortex-scene relative flex items-center justify-center pointer-events-none md:mt-2">
                            <div class="relative flex items-center justify-center">
                                <img src="{{ asset($slide['product_image']) }}"
                                     alt="{{ $slide['product_name'] }}"
                                     width="{{ $slide['img_width'] ?? 900 }}"
                                     height="{{ $slide['img_height'] ?? 1389 }}"
                                     loading="eager"
                                     decoding="async"
                                     class="w-auto h-auto max-h-[155px] sm:max-h-[240px] md:max-h-[340px] lg:max-h-[385px] xl:max-h-[415px] object-contain hero-pack-3d relative z-20 select-none">
                                <div class="hero-pack-shadow-warm max-sm:!w-[130px] max-sm:!h-[18px]" aria-hidden="true"></div>

                                <!-- 3D Orbiting Coffee Beans -->
                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none max-md:scale-[0.65] max-sm:scale-[0.45] origin-center" style="transform-style: preserve-3d;">
                                    @foreach($vortexBeans as $vIdx => $vBean)
                                        <div class="vortex-bean-node {{ $vBean['extraClass'] ?? '' }}"
                                             data-depth="{{ $vBean['depth'] }}"
                                             style="--target-x: {{ $vBean['x'] }}px; --target-y: {{ $vBean['y'] }}px; --target-z: {{ $vBean['z'] }}px; --target-rot: {{ $vBean['rot'] }}deg; --target-opacity: {{ $vBean['opacity'] }}; transform: translate3d({{ $vBean['x'] }}px, {{ $vBean['y'] }}px, {{ $vBean['z'] }}px) rotate({{ $vBean['rot'] }}deg); z-index: {{ $vBean['zIndex'] }}; opacity: {{ $vBean['opacity'] }}; width: {{ $vBean['w'] }}px; animation-delay: {{ $vBean['entranceDelay'] }}s;"
                                             aria-hidden="true">
                                            <div class="-translate-x-1/2 -translate-y-1/2 w-full">
                                                <img src="{{ asset($vBean['src']) }}"
                                                     alt=""
                                                     loading="eager"
                                                     decoding="async"
                                                     class="vortex-bean-img hero-bean-orbit-{{ $vBean['animType'] }}"
                                                     style="{{ !empty($vBean['blur']) ? 'filter: blur('.$vBean['blur'].'px) brightness(0.95) contrast(1.06) drop-shadow(0 12px 24px rgba(0,0,0,0.68));' : 'filter: brightness(0.96) contrast(1.06) drop-shadow(0 10px 20px rgba(0,0,0,0.62));' }} animation-duration: {{ $vBean['animDur'] }}s; animation-delay: {{ $vBean['animDelay'] }}s;">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Left Floating Translucent Glass Card (Exact Match to Mockup) -->
                        <div class="hero-product-info hero-text-content md:absolute md:left-8 lg:left-14 xl:left-20 md:top-1/2 md:-translate-y-[42%] w-full max-w-[290px] sm:max-w-[305px] lg:max-w-[320px] z-30 pointer-events-auto">
                            <!-- Foreground/Edge Bokeh Coffee Bean Peeking at Bottom-Left Corner of Glass Card (Mockup Match) -->
                            <div class="hero-floater hidden md:block absolute -left-14 bottom-5 w-[108px] z-0 pointer-events-none select-none"
                                 data-depth="42"
                                 aria-hidden="true">
                                <div style="transform: rotate(-26deg);">
                                    <img src="{{ asset('images/hero/bean-4.webp') }}"
                                         alt=""
                                         loading="eager"
                                         decoding="async"
                                         class="w-full h-auto object-contain hero-bean-anim-2"
                                         style="filter: blur(3.4px) brightness(0.92) drop-shadow(0 14px 26px rgba(0,0,0,0.7)); opacity: 0.94;">
                                </div>
                            </div>

                            <div class="hero-promo-glass-card relative z-10 rounded-2xl sm:rounded-[20px] px-5 py-4 sm:px-6 sm:py-6 text-left">
                                <span class="hero-glass-edge-right" aria-hidden="true"></span>
                                <span class="hero-glass-edge-left" aria-hidden="true"></span>

                                <!-- Top Label -->
                                <span class="font-body block text-[10px] sm:text-[10.5px] font-medium uppercase tracking-[0.14em] text-white/75 mb-2">
                                    {{ $slide['label'] }}
                                </span>

                                <!-- Two-Line Bold Heading -->
                                <h2 class="font-editorial text-[1.625rem] sm:text-[1.8125rem] lg:text-[2rem] font-bold text-white leading-[1.12] tracking-tight mb-4">
                                    Pesan Pertamamu<br>Lebih Hemat
                                </h2>

                                <!-- Promo Code Pill (Click to Copy) -->
                                <div class="mb-3.5 sm:mb-4">
                                    <span class="font-body block text-[10px] font-medium uppercase tracking-[0.12em] text-white/70 mb-1.5">
                                        PROMO CODE:
                                    </span>
                                    <button type="button"
                                            onclick="copyHeroPromoCode('{{ $slide['promo_code'] }}', this)"
                                            data-code="{{ $slide['promo_code'] }}"
                                            title="Klik untuk menyalin kode promo {{ $slide['promo_code'] }}"
                                            class="font-body w-full px-4 py-2 sm:py-2.5 rounded-xl bg-white/[0.16] hover:bg-white/[0.24] border border-white/15 text-left text-base sm:text-lg font-bold tracking-[0.04em] text-white transition-all duration-200 active:scale-[0.98] cursor-pointer">
                                        {{ $slide['promo_code'] }}
                                    </button>
                                </div>

                                <!-- Countdown with Left/Right Warm Ray Sparkles -->
                                <div class="mb-4 sm:mb-5">
                                    <span class="font-body block text-[10px] font-medium uppercase tracking-[0.12em] text-white/70 mb-1.5">
                                        BERAKHIR DALAM:
                                    </span>
                                    <div class="flex items-center justify-center gap-2 text-white">
                                        <svg class="w-3.5 h-3.5 text-[#F6DFA2] shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                            <path d="M13 8H9M12.5 4.5L9.5 6.5M12.5 11.5L9.5 9.5"/>
                                        </svg>
                                        <span id="hero-promo-countdown"
                                              class="font-body text-lg sm:text-[1.25rem] font-bold tracking-[0.04em] tabular-nums text-white"
                                              data-duration-seconds="6312">
                                            01H : 45M : 12S
                                        </span>
                                        <svg class="w-3.5 h-3.5 text-[#F6DFA2] shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                            <path d="M3 8H7M3.5 4.5L6.5 6.5M3.5 11.5L6.5 9.5"/>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Pure White Rounded Pill CTA Button -->
                                <a href="{{ $slide['cta_primary']['url'] }}"
                                   onclick="copyHeroPromoCode('{{ $slide['promo_code'] }}')"
                                   class="font-body w-full inline-flex items-center justify-center bg-white hover:bg-neutral-100 text-[#111111] font-semibold text-sm sm:text-[15px] px-6 py-2.5 sm:py-3 rounded-full shadow-lg transition-all duration-200 hover:-translate-y-0.5 active:scale-95 cursor-pointer">
                                    <span>{{ $slide['cta_primary']['text'] }}</span>
                                </a>
                            </div>
                        </div>

                    </div>

                    <!-- Large Bottom-Right Foreground Bokeh Hero Coffee Bean (Mockup Corner Anchor) -->
                    <div class="hero-floater hidden md:block absolute right-[2.5%] lg:right-[4%] bottom-[7%] w-[clamp(115px,12vw,176px)] z-30 pointer-events-none select-none"
                         data-depth="46"
                         aria-hidden="true">
                        <div style="transform: rotate(18deg);">
                            <img src="{{ asset('images/hero/bean-3.webp') }}"
                                 alt=""
                                 loading="eager"
                                 decoding="async"
                                 class="w-full h-auto object-contain hero-bean-anim-1"
                                 style="filter: blur(2.1px) brightness(0.93) contrast(1.06) drop-shadow(0 18px 36px rgba(0,0,0,0.75));">
                        </div>
                    </div>

                    <!-- 4. Bottom Solid Pitch-Black Marquee Ticker -->
                    <div class="hero-marquee pointer-events-none" aria-label="Promo Pengguna Baru Nucomu Cafe">
                        <div class="marquee-track-hero">
                            <div class="marquee-item-hero">
                                @for ($i = 0; $i < 14; $i++)
                                    <span>DISKON 20% UNTUK PENGGUNA BARU</span><span class="marquee-sep-hero" aria-hidden="true">|</span>
                                @endfor
                            </div>
                            <div class="marquee-item-hero" aria-hidden="true">
                                @for ($i = 0; $i < 14; $i++)
                                    <span>DISKON 20% UNTUK PENGGUNA BARU</span><span class="marquee-sep-hero" aria-hidden="true">|</span>
                                @endfor
                            </div>
                        </div>
                    </div>

=======
                <div id="hero-slide-{{ $index }}"
                     class="hero-slide-item absolute inset-0 w-full h-full flex items-center justify-center {{ $index === 0 ? 'active z-10 opacity-100' : 'opacity-0 pointer-events-none z-0' }}"
                     data-slide-index="{{ $index }}"
                     data-bg-color="{{ $slide['bg_color'] }}"
                     data-theme="{{ $slide['theme'] }}"
                     role="group"
                     aria-roledescription="slide"
                     aria-label="{{ $index + 1 }} dari {{ $totalSlides }}: {{ $slide['label'] ?? $slide['giant_headline'] }}"
                     aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                     {!! $index !== 0 ? 'inert' : '' !!}>
                    @include('home.sections.hero-builtin-slide-content', [
                        'slide' => $slide,
                        'isDarkTheme' => $isDarkTheme,
                        'heroInstagramUrl' => $heroInstagramUrl,
                        'heroTiktokUrl' => $heroTiktokUrl,
                        'slideIndex' => $index,
                    ])
>>>>>>> 2421bd5732a6f38707337fe90919d102720fd919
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
                    class="hero-nav-arrow hero-prev-arrow hidden md:flex items-center justify-center w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md absolute left-2.5 lg:left-4 top-1/2 -translate-y-1/2 z-30 shadow-[0_4px_16px_rgba(0,0,0,0.45)] cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
                    aria-label="Slide Sebelumnya">
                <span class="material-symbols-outlined text-xl lg:text-[20px]">chevron_left</span>
            </button>
            <button type="button"
                    onclick="nextHeroSlide()"
                    class="hero-nav-arrow hero-next-arrow hidden md:flex items-center justify-center w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md absolute right-2.5 lg:right-4 top-1/2 -translate-y-1/2 z-30 shadow-[0_4px_16px_rgba(0,0,0,0.45)] cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
                    aria-label="Slide Berikutnya">
                <span class="material-symbols-outlined text-xl lg:text-[20px]">chevron_right</span>
            </button>

            <!-- Desktop Controls Bar: Dots + Pause/Play -->
            <div class="hero-controls-bar hidden md:flex absolute bottom-4 left-1/2 -translate-x-1/2 z-30 items-center gap-2.5 bg-black/60 hover:bg-black/75 backdrop-blur-md pl-3.5 pr-2.5 py-1.5 rounded-full border border-white/20 shadow-md text-white select-none" id="desktop-hero-dots">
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
                    class="hero-nav-arrow hero-prev-arrow hidden sm:flex items-center justify-center w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md shadow-[0_4px_16px_rgba(0,0,0,0.45)] absolute left-2.5 lg:left-4 top-1/2 -translate-y-1/2 z-30 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
                    aria-label="Slide Sebelumnya">
                <span class="material-symbols-outlined text-xl lg:text-[20px]">chevron_left</span>
            </button>

            <!-- Right Carousel Arrow -->
            <button type="button"
                    onclick="nextHeroSlide()"
                    class="hero-nav-arrow hero-next-arrow hidden sm:flex items-center justify-center w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md shadow-[0_4px_16px_rgba(0,0,0,0.45)] absolute right-2.5 lg:right-4 top-1/2 -translate-y-1/2 z-30 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
                    aria-label="Slide Berikutnya">
                <span class="material-symbols-outlined text-xl lg:text-[20px]">chevron_right</span>
            </button>

            <!-- Bottom Controls Bar: Dots, Pause/Play -->
            <div class="hero-controls-bar absolute bottom-[76px] md:bottom-4 left-1/2 -translate-x-1/2 z-30 flex items-center gap-2.5 sm:gap-3 bg-black/55 hover:bg-black/70 backdrop-blur-md pl-3.5 pr-2.5 py-1.5 sm:py-2 rounded-full border border-white/20 text-white select-none shadow-md" id="default-hero-dots">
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
