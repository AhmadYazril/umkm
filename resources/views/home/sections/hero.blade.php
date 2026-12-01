<<<<<<< HEAD
<!-- SECTION 1: HOME / HERO (PROMOTIONAL BANNERS + CURATED NUCOMU HERO SLIDES) -->
=======
<!-- SECTION 1: HOME / HERO (4 SLIDES: SLIDE 1 GLACE COFFEE VARIANTS + SLIDES 2-4 PRODUCT POSTERS) -->
>>>>>>> 0c55c543b42e2f1cb4195490f0e9407571b915a7
@php
    $activeBanners = $activeBanners ?? ($banners ?? collect());
    $isDarkTheme = ($siteTheme ?? \App\Models\Setting::getSiteTheme()) === 'dark';
    $heroContact = $contact ?? config('nucomu.contact', []);
    $heroInstagramUrl = $heroContact['instagram_url'] ?? 'https://www.instagram.com/nucomu.cafe';
    $heroTiktokUrl = $heroContact['tiktok_url'] ?? 'https://www.tiktok.com/@nucomu.cafe';

<<<<<<< HEAD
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
=======
    // Lookup live menu prices from controller data when available
    $menuLookup = collect($allMenu ?? [])->keyBy('id');

    $resolveVariantPrice = function (string $slug, int $fallbackPrice) use ($menuLookup): array {
        $found = $menuLookup->get($slug);
        $price = isset($found['price']) && is_numeric($found['price'])
            ? (int) $found['price']
            : $fallbackPrice;

        return [
            'price' => $price,
            'price_formatted' => 'Rp ' . number_format($price, 0, ',', '.'),
        ];
    };

    $rawVariants = [
        [
            'id' => 'nucomu-coffee',
            'name' => 'Nucomu Coffee',
            'title_html' => 'Nucomu Coffee<br>&amp; Signature Blend',
            'watermark' => 'Signature Blend',
            'description' => 'Espresso pilihan Sendang Tulungagung berpadu susu segar dingin dan racikan manis seimbang khas Nucomu Cafe.',
            'tagline' => 'Slow Brewed, Served Cold',
            'tagline_sub' => 'Racikan espresso pilihan di atas es kristal jernih. Lembut, segar, dan diracik langsung saat dipesan.',
            'fallback_price' => 25000,
            'image' => 'images/hero/drink.webp',
            'bg_color' => '#140E0A',
            'spotlight_color' => 'rgba(210, 145, 90, 0.25)',
        ],
        [
            'id' => 'butterscloud',
            'name' => 'Butterscloud',
            'title_html' => 'Butterscloud<br>Velvet Espresso',
            'watermark' => 'Butterscloud',
            'description' => 'Perpaduan espresso pekat, susu dingin creamy, dan lapisan butter cloud foam lembut dengan taburan kakao hangat.',
            'tagline' => 'Velvet Foam, Bold Shot',
            'tagline_sub' => 'Tekstur cloud foam gurih manis menyatu perlahan dengan double-shot espresso dingin yang kaya aroma.',
            'fallback_price' => 28000,
            'image' => 'images/hero/coffee-butterscloud.webp',
            'bg_color' => '#16100A',
            'spotlight_color' => 'rgba(232, 185, 110, 0.26)',
        ],
        [
            'id' => 'caramel-latte',
            'name' => 'Caramel Latte',
            'title_html' => 'Iced Caramel<br>&amp; Creamy Latte',
            'watermark' => 'Caramel Latte',
            'description' => 'Double espresso dingin berpadu susu lembut dan pita saus karamel keemasan yang manis beraroma panggang.',
            'tagline' => 'Golden Swirl, Silky Finish',
            'tagline_sub' => 'Aliran karamel hangat bertemu dinginnya susu segar dan espresso berkarakter lembut di setiap tegukan.',
            'fallback_price' => 26000,
            'image' => 'images/hero/coffee-caramel.webp',
            'bg_color' => '#150E09',
            'spotlight_color' => 'rgba(220, 155, 75, 0.25)',
        ],
        [
            'id' => 'cold-brew',
            'name' => 'Cold Brew',
            'title_html' => 'Cold Brew<br>Dark Reserve',
            'watermark' => 'Cold Brew',
            'description' => 'Seduhan dingin 12 jam biji kopi pilihan dengan rasa halus, rendah asam, dan kejernihan aroma dark chocolate.',
            'tagline' => 'Steeped Slow, Crisp Finish',
            'tagline_sub' => 'Ekstraksi perlahan tanpa panas di atas bongkahan es jernih untuk rasa kopi hitam yang bersih dan menyegarkan.',
            'fallback_price' => 27000,
            'image' => 'images/hero/coffee-coldbrew.webp',
            'bg_color' => '#110B08',
            'spotlight_color' => 'rgba(185, 115, 65, 0.24)',
        ],
    ];

    $coffeeVariants = array_map(function (array $variant) use ($resolveVariantPrice): array {
        $pricing = $resolveVariantPrice($variant['id'], $variant['fallback_price']);

        return array_merge($variant, $pricing, [
            'image_url' => asset($variant['image']),
        ]);
    }, $rawVariants);

    $initialVariant = $coffeeVariants[0];

    // Ambient floating coffee beans for Slide 1
    $glaceBeans = [
        ['src' => 'images/hero/bean-5.webp', 'pos' => '-left-6 sm:-left-4 top-[14%]', 'size' => 'w-14 sm:w-20 lg:w-24', 'rot' => -28, 'blur' => 2.6, 'opacity' => 0.88, 'z' => 'z-25', 'anim' => 'hero-bean-anim-1', 'depth' => 26],
        ['src' => 'images/hero/bean-1.webp', 'pos' => 'left-[48%] -translate-x-1/2 top-[6%]', 'size' => 'w-8 sm:w-10 lg:w-11', 'rot' => 15, 'blur' => 1.2, 'opacity' => 0.78, 'z' => 'z-15', 'anim' => 'hero-bean-anim-3', 'depth' => 16],
        ['src' => 'images/hero/bean-2.webp', 'pos' => 'left-[31%] top-[28%] hidden md:block', 'size' => 'w-10 lg:w-12', 'rot' => -18, 'blur' => 0, 'opacity' => 0.95, 'z' => 'z-25', 'anim' => 'hero-bean-anim-2', 'depth' => 20],
        ['src' => 'images/hero/bean-4.webp', 'pos' => 'right-[27%] top-[27%] hidden md:block', 'size' => 'w-11 lg:w-14', 'rot' => 24, 'blur' => 0, 'opacity' => 0.95, 'z' => 'z-25', 'anim' => 'hero-bean-anim-4', 'depth' => 22],
        ['src' => 'images/hero/bean-3.webp', 'pos' => '-right-5 sm:-right-3 top-[11%]', 'size' => 'w-14 sm:w-18 lg:w-22', 'rot' => -16, 'blur' => 2.2, 'opacity' => 0.88, 'z' => 'z-25', 'anim' => 'hero-bean-anim-2', 'depth' => 30],
        ['src' => 'images/hero/bean-6.webp', 'pos' => 'left-[10%] sm:left-[12%] bottom-[6%] hidden sm:block', 'size' => 'w-14 sm:w-16 lg:w-20', 'rot' => 32, 'blur' => 2.8, 'opacity' => 0.82, 'z' => 'z-25', 'anim' => 'hero-bean-anim-4', 'depth' => 32],
    ];

    $rawSlides = [
        [
            'id' => 'glace-coffee',
            'type' => 'variants',
            'label' => '01 / SIGNATURE ICED COFFEE',
            'giant_headline' => $initialVariant['watermark'],
            'product_image' => $initialVariant['image'],
            'bg_color' => $initialVariant['bg_color'],
            'theme' => 'dark',
        ],
        [
            'id' => 'nasi-goreng',
            'type' => 'product',
            'label' => "02 / CHEF'S SIGNATURE MEAL",
            'giant_headline' => 'NASI GORENG',
            'title_main' => 'Nasi Goreng',
            'title_italic' => 'Kampung Nucomu',
            'description' => 'Nasi goreng bumbu rempah klasik dengan potongan ayam gurih, kacang polong, jagung manis, dan sayuran segar pilihan.',
            'tagline' => 'Wok-Fired to Order',
            'notes' => [
                'Bumbu Rempah Tradisional',
                'Ayam Gurih & Sayuran Segar',
                'Disajikan Hangat Setiap Pesanan',
            ],
            'product_image' => 'images/hero/nasi-goreng.webp',
            'product_name' => 'Nasi Goreng Signature Nucomu Cafe',
            'img_width' => 1024,
            'img_height' => 759,
            'bg_color' => '#FFFFFF',
            'theme' => 'light',
            'floaters' => [
                // 1. Subtle blurred foreground basil leaf (top-left edge bokeh)
                [
                    'src' => 'images/hero/garnish-leaf.webp',
                    'wrapper_class' => 'absolute -left-10 sm:-left-16 lg:-left-20 -top-4 sm:-top-6 w-8 sm:w-10 lg:w-12 z-25 hero-bean-anim-1 opacity-90 blur-[1.2px] drop-shadow-[0_12px_18px_rgba(20,16,12,0.18)]',
                    'img_class' => 'w-full h-auto object-contain transform -rotate-25',
                    'depth' => 28,
                ],
                // 2. Crisp mid-left red chili ring
                [
                    'src' => 'images/hero/garnish-chili.webp',
                    'wrapper_class' => 'absolute -left-4 sm:-left-10 lg:-left-12 top-16 sm:top-20 w-5 sm:w-6 lg:w-7 z-25 hero-bean-anim-3 drop-shadow-[0_8px_14px_rgba(20,16,12,0.18)]',
                    'img_class' => 'w-full h-auto object-contain transform rotate-18',
                    'depth' => 20,
                ],
                // 3. Crisp top-right scallion ring
                [
                    'src' => 'images/hero/garnish-scallion.webp',
                    'wrapper_class' => 'absolute right-6 sm:right-10 -top-6 sm:-top-8 w-5 sm:w-6 lg:w-7 z-25 hero-bean-anim-2 drop-shadow-[0_8px_14px_rgba(20,16,12,0.18)]',
                    'img_class' => 'w-full h-auto object-contain transform rotate-35',
                    'depth' => 22,
                ],
                // 4. Crisp mid-right basil leaf
                [
                    'src' => 'images/hero/garnish-leaf.webp',
                    'wrapper_class' => 'absolute -right-6 sm:-right-12 lg:-right-16 top-14 sm:top-16 w-6 sm:w-7 lg:w-8 z-25 hero-bean-anim-4 drop-shadow-[0_8px_16px_rgba(20,16,12,0.18)]',
                    'img_class' => 'w-full h-auto object-contain transform rotate-45',
                    'depth' => 18,
                ],
                // 5. Soft blurred foreground chili ring (bottom-right bokeh)
                [
                    'src' => 'images/hero/garnish-chili.webp',
                    'wrapper_class' => 'absolute -right-8 sm:-right-14 lg:-right-18 -bottom-6 sm:-bottom-8 w-8 sm:w-9 lg:w-11 z-30 hero-bean-anim-1 opacity-90 blur-[1.4px] drop-shadow-[0_14px_20px_rgba(20,16,12,0.20)]',
                    'img_class' => 'w-full h-auto object-contain transform -rotate-20',
                    'depth' => 30,
                ],
                // 6. Crisp lower-left scallion ring
                [
                    'src' => 'images/hero/garnish-scallion.webp',
                    'wrapper_class' => 'absolute left-4 sm:left-8 -bottom-5 sm:-bottom-7 w-5 sm:w-6 lg:w-7 z-25 hero-bean-anim-3 drop-shadow-[0_8px_14px_rgba(20,16,12,0.18)]',
                    'img_class' => 'w-full h-auto object-contain transform -rotate-18',
                    'depth' => 17,
                ],
            ],
        ],
        [
            'id' => 'sweet-moment',
            'type' => 'product',
            'label' => '03 / ARTISANAL PASTRY',
            'giant_headline' => 'SWEET MOMENT',
            'giant_headline_size' => 'text-[clamp(51.2px,11vw,156.8px)] tracking-tight',
            'giant_headline_class' => 'hero-giant-headline-text',
            'subtext' => null,
            'cta_primary' => [
                'text' => 'Lihat Menu',
                'url' => route('home') . '#menu',
            ],
            'product_image' => 'images/hero/dessert.webp',
            'product_name' => 'Strawberry Basque Cheesecake',
            'img_width' => 730,
            'img_height' => 667,
            'aspect_ratio' => 'auto',
            'bg_color' => $isDarkTheme ? '#1E1B1C' : '#FAFAFA',
            'theme' => $isDarkTheme ? 'dark' : 'light',
            'floaters' => [],
        ],
        [
            'id' => 'pistachio',
            'type' => 'product',
            'label' => '04 / ARTISANAL PASTRY',
            'giant_headline' => 'PISTACHIO',
            'giant_headline_size' => 'text-[clamp(3.8rem,15.5vw,15.2rem)] tracking-[-0.02em]',
            'giant_headline_class' => 'hero-giant-headline-text',
            'subtext' => null,
            'cta_primary' => [
                'text' => 'Lihat Menu',
                'url' => route('home') . '#menu',
            ],
            'product_image' => 'images/hero/pistachio-donut.webp',
            'product_name' => 'Pistachio Donut',
            'img_width' => 585,
            'img_height' => 510,
            'aspect_ratio' => 'auto',
            'bg_color' => '#121212',
            'theme' => 'dark',
            'floaters' => [],
        ],
    ];

    $slides = array_filter($rawSlides, function ($slide) {
        if (app()->isLocal()) {
            return true;
        }

        return file_exists(public_path($slide['product_image']));
    });
    $slides = array_values($slides);
>>>>>>> 0c55c543b42e2f1cb4195490f0e9407571b915a7
    $totalSlides = count($slides);

    $combineHeroWithBuiltIn = \App\Models\Banner::shouldCombineWithBuiltIn();
    $desktopBuiltInSlides = ($hasActiveHeroBanners && $combineHeroWithBuiltIn) ? $slides : [];
    $desktopTotalSlideCount = ($hasActiveHeroBanners ? $activeBanners->count() : 0) + count($desktopBuiltInSlides);

    $firstBannerLayout = $hasActiveHeroBanners ? ($activeBanners->first()->layout_mode ?: 'poster') : null;
    $initialHeroBgColor = $hasActiveHeroBanners
        ? ($firstBannerLayout === 'split' && ! $isDarkTheme ? '#F9F9F9' : '#0C0C0C')
        : ($slides[0]['bg_color'] ?? $initialVariant['bg_color']);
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
<<<<<<< HEAD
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
=======
                     data-theme="{{ $bannerSlideTheme }}">

                    @if(($banner->layout_mode ?: 'poster') === 'poster')
                        @if(!empty($banner->button_link))
                            <a href="{{ $banner->button_link }}" class="group/poster relative w-full h-full flex items-center justify-center overflow-hidden block cursor-pointer" title="{{ $banner->title }}">
>>>>>>> 0c55c543b42e2f1cb4195490f0e9407571b915a7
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

<<<<<<< HEAD
                    @elseif($bannerLayoutMode === 'overlay')
                        <!-- MODE 2: OVERLAY - Background Media with Text on Top -->
=======
                    @elseif($banner->layout_mode === 'overlay')
>>>>>>> 0c55c543b42e2f1cb4195490f0e9407571b915a7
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
<<<<<<< HEAD
                                    <a href="{{ $resolvedBannerLink ?: '#menu' }}"
                                       @if($isExternalBannerLink) target="_blank" rel="noopener noreferrer" @endif
=======
                                    <a href="{{ $banner->button_link ?: '#menu' }}"
>>>>>>> 0c55c543b42e2f1cb4195490f0e9407571b915a7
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
<<<<<<< HEAD
                        <!-- MODE 3: TERBAGI (SPLIT) - Left Text + Right Media Card -->
                        <div class="relative z-20 max-w-6xl lg:max-w-[1152px] mx-auto px-5 sm:px-8 lg:px-[48px] py-10 sm:py-12 lg:py-[56px] w-full">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-[48px] items-center">

                                <div class="hero-text-content lg:col-span-6 text-left order-2 lg:order-1">
=======
                        <div class="relative z-20 max-w-6xl lg:max-w-[1152px] mx-auto px-5 sm:px-8 lg:px-[48px] py-10 sm:py-12 lg:py-[56px] w-full">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-[48px] items-center">
                                <div class="hero-text-content lg:col-span-7 text-left order-2 lg:order-1">
>>>>>>> 0c55c543b42e2f1cb4195490f0e9407571b915a7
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
<<<<<<< HEAD
                                        <a href="{{ $resolvedBannerLink ?: '#menu' }}"
                                           @if($isExternalBannerLink) target="_blank" rel="noopener noreferrer" @endif
=======
                                        <a href="{{ $banner->button_link ?: '#menu' }}"
>>>>>>> 0c55c543b42e2f1cb4195490f0e9407571b915a7
                                           class="inline-flex items-center justify-center bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs lg:text-[12px] font-bold uppercase tracking-widest px-7 lg:px-[28px] py-3 lg:py-[12px] rounded-full shadow-md transition-all duration-200 active:scale-95 cursor-pointer">
                                            {{ $banner->button_text ?: 'PESAN SEKARANG' }}
                                        </a>
                                        <a href="#menu"
                                           class="inline-flex items-center justify-center bg-transparent hover:bg-[var(--btn-outline-hover-bg)] text-[var(--text)] border border-[var(--btn-outline)] text-xs lg:text-[12px] font-bold uppercase tracking-widest px-6 lg:px-[24px] py-3 lg:py-[12px] rounded-full shadow-sm hover:shadow transition-all duration-200 active:scale-95">
                                            DAFTAR MENU
                                        </a>
                                    </div>
                                </div>

<<<<<<< HEAD
                                <div class="hero-video-container lg:col-span-6 flex justify-center lg:justify-end order-1 lg:order-2">
                                    <div class="relative w-full max-w-sm sm:max-w-md lg:max-w-[500px] aspect-[16/10] overflow-hidden bg-transparent group rounded-[24px] shadow-card border border-[var(--border)]">
=======
                                <div class="hero-video-container lg:col-span-5 flex justify-center lg:justify-end order-1 lg:order-2">
                                    <div class="relative w-full max-w-xs sm:max-w-sm lg:max-w-[448px] aspect-square overflow-hidden bg-transparent group rounded-[24px] shadow-card">
>>>>>>> 0c55c543b42e2f1cb4195490f0e9407571b915a7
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

        <div class="block md:hidden w-full h-full absolute inset-0" id="mobile-hero-fallback-wrapper">
            @include('home.sections.hero-default-slides')
        </div>

<<<<<<< HEAD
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
=======
        @if($activeBanners->count() > 1)
            <button type="button"
                    onclick="prevHeroSlide()"
                    class="hero-nav-arrow hero-prev-arrow hidden md:flex items-center justify-center w-10 h-10 rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md absolute left-4 lg:left-8 top-1/2 -translate-y-1/2 z-30 shadow-[0_4px_16px_rgba(0,0,0,0.45)] cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
>>>>>>> 0c55c543b42e2f1cb4195490f0e9407571b915a7
                    aria-label="Slide Sebelumnya">
                <span class="material-symbols-outlined text-xl">chevron_left</span>
            </button>
            <button type="button"
                    onclick="nextHeroSlide()"
<<<<<<< HEAD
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
=======
                    class="hero-nav-arrow hero-next-arrow hidden md:flex items-center justify-center w-10 h-10 rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md absolute right-4 lg:right-8 top-1/2 -translate-y-1/2 z-30 shadow-[0_4px_16px_rgba(0,0,0,0.45)] cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
                    aria-label="Slide Berikutnya">
                <span class="material-symbols-outlined text-xl">chevron_right</span>
            </button>
            <div class="hero-controls-bar hidden md:flex absolute bottom-4 left-1/2 -translate-x-1/2 z-30 items-center space-x-2 bg-black/60 hover:bg-black/75 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/20 shadow-md text-white select-none" id="desktop-hero-dots">
                @foreach($activeBanners as $b)
                    <button type="button" onclick="goToHeroSlide({{ $loop->index }})" class="hero-dot-btn {{ $loop->first ? 'w-6 bg-white' : 'w-2 bg-white/35 hover:bg-white/70' }} h-1.5 rounded-full transition-all duration-300" aria-label="Slide {{ $loop->iteration }}"></button>
                @endforeach
            </div>
        @endif

        <div class="hero-controls-bar flex md:hidden absolute bottom-4 left-1/2 -translate-x-1/2 z-30 items-center space-x-2 bg-black/60 hover:bg-black/75 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/20 shadow-md text-white select-none" id="mobile-hero-dots">
            <button type="button" onclick="goToHeroSlide(0)" class="hero-dot-btn w-6 h-1.5 rounded-full bg-white transition-all duration-300" aria-label="Slide 1"></button>
            <button type="button" onclick="goToHeroSlide(1)" class="hero-dot-btn w-2 h-1.5 rounded-full bg-white/35 hover:bg-white/70 transition-all duration-300" aria-label="Slide 2"></button>
            <button type="button" onclick="goToHeroSlide(2)" class="hero-dot-btn w-2 h-1.5 rounded-full bg-white/35 hover:bg-white/70 transition-all duration-300" aria-label="Slide 3"></button>
            <button type="button" onclick="goToHeroSlide(3)" class="hero-dot-btn w-2 h-1.5 rounded-full bg-white/35 hover:bg-white/70 transition-all duration-300" aria-label="Slide 4"></button>
            <button type="button" onclick="goToHeroSlide(4)" class="hero-dot-btn w-2 h-1.5 rounded-full bg-white/35 hover:bg-white/70 transition-all duration-300" aria-label="Slide 5"></button>
>>>>>>> 0c55c543b42e2f1cb4195490f0e9407571b915a7
        </div>

    @else
<<<<<<< HEAD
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
=======
        <!-- =========================================================================
             TIDAK ADA BANNER AKTIF: TAMPILKAN HERO BAWAAN KAFE (4 SLIDE)
             Slide 1: Glace-Inspired Interactive Coffee Variants (Click-Only)
             Slide 2: Fresh Brew | Slide 3: Sweet Moment | Slide 4: Pistachio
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
                     aria-label="{{ $index + 1 }} dari {{ $totalSlides }}: {{ $slide['label'] }}"
                     aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                     {!! $index !== 0 ? 'inert' : '' !!}>

                    @if($slide['id'] === 'glace-coffee')
                        <!-- -----------------------------------------------------------------
                             SLIDE 1: GLACE-INSPIRED INTERACTIVE COFFEE VARIANTS (CLICK-ONLY)
                             ----------------------------------------------------------------- -->
                        <div id="hero-coffee-showcase"
                             class="hero-glace-canvas relative w-full h-full flex items-end md:items-center justify-center overflow-hidden"
                             data-variants='@json($coffeeVariants)'>

                            <!-- Subtle vertical espresso texture grain -->
                            <div class="hero-glace-grain absolute inset-0 pointer-events-none z-0" aria-hidden="true"></div>

                            <!-- Dynamic warm radial spotlight behind center coffee cup -->
                            <div id="hero-variant-spotlight"
                                 class="hero-glace-spotlight absolute inset-0 pointer-events-none z-5"
                                 style="background: radial-gradient(circle 440px at 50% 56%, {{ $initialVariant['spotlight_color'] }} 0%, rgba(90, 48, 24, 0.12) 45%, transparent 74%);"
                                 aria-hidden="true"></div>

                            <!-- Ambient floating coffee beans -->
                            <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
                                @foreach($glaceBeans as $bean)
                                    <div class="hero-floater absolute {{ $bean['pos'] }} {{ $bean['size'] }} {{ $bean['z'] }} select-none"
                                         data-depth="{{ $bean['depth'] }}">
                                        <div style="transform: rotate({{ $bean['rot'] }}deg);">
                                            <img src="{{ asset($bean['src']) }}"
                                                 alt=""
                                                 loading="eager"
                                                 decoding="async"
                                                 class="w-full h-auto object-contain {{ $bean['anim'] }}"
                                                 style="filter: {{ $bean['blur'] > 0 ? 'blur('.$bean['blur'].'px) ' : '' }}brightness(0.92) contrast(1.06) drop-shadow(0 14px 26px rgba(0,0,0,0.72)); opacity: {{ $bean['opacity'] }};">
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Giant Translucent Serif Watermark Behind Cup -->
                            <div class="hero-giant-headline absolute inset-x-0 top-[23%] sm:top-[25%] md:top-[30%] -translate-y-1/2 flex items-center justify-center z-10 pointer-events-none select-none px-2">
                                <span id="hero-variant-watermark"
                                      class="hero-glace-watermark font-editorial font-medium whitespace-nowrap text-[clamp(4.2rem,13.5vw,13rem)] leading-none tracking-[-0.02em] text-[#E8D5C4]/[0.11] text-center">
                                    {{ $initialVariant['watermark'] }}
                                </span>
                            </div>

                            <!-- 3-Column Editorial Stage: Left Info — Center Cup — Right Variant Boxes -->
                            <div class="relative z-20 max-w-7xl lg:max-w-[1320px] mx-auto px-5 sm:px-10 lg:px-16 w-full h-full grid grid-cols-1 md:grid-cols-12 items-center gap-4 md:gap-4 pt-6 pb-24 md:py-0">

                                <!-- LEFT COLUMN: Active Variant Title & Description (Display Only) -->
                                <div class="hero-glace-text-anim md:col-span-4 z-30 order-2 md:order-1 text-center md:text-left flex flex-col items-center md:items-start justify-center">
                                    <h1 id="hero-variant-title"
                                        class="font-editorial font-semibold text-white text-[2rem] sm:text-[2.5rem] lg:text-[3.1rem] leading-[1.06] tracking-[-0.015em] mb-3.5">
                                        {!! $initialVariant['title_html'] !!}
                                    </h1>

                                    <p id="hero-variant-desc"
                                       class="font-body text-xs sm:text-[13.5px] text-[#D7CCC2]/85 leading-relaxed max-w-[330px]">
                                        {{ $initialVariant['description'] }}
                                    </p>
                                </div>

                                <!-- CENTER COLUMN: Tall Isolated Iced Coffee Cup Anchored at Bottom -->
                                <div class="hero-product-layer md:col-span-4 z-20 order-1 md:order-2 flex items-end justify-center md:self-end h-full pointer-events-none">
                                    <div class="hero-glace-cup-stage relative flex items-end justify-center w-full">
                                        <div class="hero-glace-cup-halo" aria-hidden="true"></div>
                                        <img id="hero-variant-cup-img"
                                             src="{{ $initialVariant['image_url'] }}"
                                             alt="{{ $initialVariant['name'] }}"
                                             loading="eager"
                                             decoding="async"
                                             class="hero-glace-cup-img w-auto h-[250px] sm:h-[340px] md:h-[435px] lg:h-[495px] xl:h-[525px] object-contain select-none">
                                    </div>
                                </div>

                                <!-- RIGHT COLUMN: Editorial Italic Tagline & 4 Small Variant Selector Boxes -->
                                <div class="md:col-span-4 z-30 order-3 flex flex-col items-center md:items-start justify-center md:pl-4 lg:pl-8">
                                    <div class="hero-glace-text-anim w-full flex flex-col items-center md:items-start">
                                        <h2 id="hero-variant-tagline"
                                            class="font-editorial italic font-medium text-xl sm:text-2xl lg:text-[1.75rem] text-[#F5EFE9] leading-snug mb-2 text-center md:text-left">
                                            {{ $initialVariant['tagline'] }}
                                        </h2>
                                        <p id="hero-variant-tagline-sub"
                                           class="font-body text-xs sm:text-[13px] text-[#C8BCB2]/80 leading-relaxed max-w-[310px] mb-5 text-center md:text-left">
                                            {{ $initialVariant['tagline_sub'] }}
                                        </p>
                                    </div>

                                    <!-- 4 Small Rounded-Square Coffee Variant Boxes (Click-Only Switcher) -->
                                    <div class="grid grid-cols-4 gap-2.5 sm:gap-3 w-full max-w-[320px] sm:max-w-[356px]"
                                         role="tablist"
                                         aria-label="Pilih Varian Menu Kopi Nucomu">
                                        @foreach($coffeeVariants as $idx => $variant)
                                            <button type="button"
                                                    onclick="selectHeroCoffeeVariant({{ $idx }})"
                                                    data-variant-index="{{ $idx }}"
                                                    role="tab"
                                                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                                    aria-label="Pilih varian {{ $variant['name'] }}"
                                                    title="{{ $variant['name'] }} — {{ $variant['price_formatted'] }}"
                                                    class="hero-variant-thumb {{ $idx === 0 ? 'is-active' : '' }} group relative aspect-square rounded-[14px] p-1.5 sm:p-2 flex items-center justify-center overflow-hidden cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E6C59E]">
                                                <img src="{{ $variant['image_url'] }}"
                                                     alt="{{ $variant['name'] }}"
                                                     loading="eager"
                                                     decoding="async"
                                                     class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105 pointer-events-none select-none">
                                            </button>
                                        @endforeach
                                    </div>

                                    <!-- Subtle Social Links (Bottom-Right Anchor matching Reference) -->
                                    <div class="hidden md:flex items-center gap-4 mt-8 self-end mr-1">
                                        <a href="{{ $heroInstagramUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           aria-label="Instagram Nucomu Cafe"
                                           class="text-white/55 hover:text-[#E6C59E] transition-colors duration-200 text-base">
                                            <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                                        </a>
                                        <a href="{{ $heroTiktokUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           aria-label="TikTok Nucomu Cafe"
                                           class="text-white/55 hover:text-[#E6C59E] transition-colors duration-200 text-base">
                                            <i class="fa-brands fa-tiktok" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>

                    @elseif($slide['id'] === 'sweet-moment')
                        <!-- -----------------------------------------------------------------
                             SLIDE 3: ARTISANAL PASTRY - SWEET MOMENT (ADAPTIVE EDITORIAL POSTER + SCATTERED STRAWBERRIES)
                             ----------------------------------------------------------------- -->
                        <div class="relative w-full h-full flex items-center justify-center overflow-hidden select-none"
                             style="background: {{ $isDarkTheme ? 'linear-gradient(145deg, #1A1113 0%, #110C0E 55%, #0A0608 100%)' : 'linear-gradient(145deg, #FFFFFF 0%, #FAF7F6 55%, #F4EEEC 100%)' }};">

                            <!-- Crimson / Blush Spotlight Glow (subtle) -->
                            <div class="absolute inset-0 pointer-events-none z-5" style="background: {{ $isDarkTheme ? 'radial-gradient(circle 480px at 50% 48%, rgba(180,20,40,0.13) 0%, rgba(120,10,25,0.05) 45%, transparent 72%)' : 'radial-gradient(circle 480px at 50% 48%, rgba(215,65,85,0.09) 0%, rgba(180,40,60,0.03) 45%, transparent 72%)' }};" aria-hidden="true"></div>

                            <!-- 1. Giant Headline Behind Product: SWEET MOMENT (z-10) -->
                            <div class="hero-giant-headline absolute inset-0 flex items-center justify-center z-10 pointer-events-none select-none px-4 transition-transform duration-300">
                                <span class="font-sans font-extrabold uppercase {{ $slide['giant_headline_size'] ?? 'text-[clamp(3.2rem,11vw,9.8rem)]' }} leading-none tracking-tight text-center whitespace-nowrap {{ $isDarkTheme ? 'hero-giant-headline-text' : 'text-[#1C1C1C]/12' }} select-none">
                                    SWEET MOMENT
                                </span>
                            </div>

                            <!-- 2 & 3. Central Cheesecake + Scattered Strawberries (z-20) -->
                            <div class="hero-product-layer relative z-20 flex flex-col items-center justify-center px-4 transition-transform duration-300 max-md:mb-24 max-md:-mt-6">
                                <div class="relative flex items-center justify-center">
                                    <div class="hero-floater absolute -left-16 sm:-left-28 lg:-left-36 top-4 sm:top-8 w-10 sm:w-14 lg:w-16 z-25 hero-bean-anim-1 drop-shadow-[0_8px_18px_rgba(0,0,0,0.3)] pointer-events-none select-none" data-depth="24" aria-hidden="true">
                                        <img src="{{ asset('images/hero/strawberry-1.webp') }}" alt="" loading="eager" decoding="async" class="w-full h-auto object-contain transform -rotate-12">
                                    </div>
                                    <div class="hero-floater absolute -right-10 sm:-right-18 lg:-right-24 top-8 sm:top-12 w-9 sm:w-12 lg:w-14 z-25 hero-bean-anim-3 drop-shadow-[0_6px_14px_rgba(0,0,0,0.28)] pointer-events-none select-none" data-depth="20" aria-hidden="true">
                                        <img src="{{ asset('images/hero/strawberry-4.webp') }}" alt="" loading="eager" decoding="async" class="w-full h-auto object-contain transform rotate-20">
                                    </div>
                                    <div class="hero-floater absolute left-1/2 translate-x-10 sm:translate-x-16 -top-10 sm:-top-14 w-7 sm:w-9 lg:w-11 z-25 hero-bean-anim-4 drop-shadow-[0_8px_16px_rgba(0,0,0,0.22)] pointer-events-none select-none" data-depth="22" aria-hidden="true">
                                        <img src="{{ asset('images/hero/strawberry-2.webp') }}" alt="" loading="eager" decoding="async" class="w-full h-auto object-contain transform -rotate-25">
                                    </div>
                                    <div class="hero-floater absolute -right-16 sm:-right-26 lg:-right-34 top-1/2 w-9 sm:w-12 lg:w-14 z-25 hero-bean-anim-2 drop-shadow-[0_6px_14px_rgba(0,0,0,0.25)] pointer-events-none select-none" data-depth="16" aria-hidden="true">
                                        <img src="{{ asset('images/hero/strawberry-5.webp') }}" alt="" loading="eager" decoding="async" class="w-full h-auto object-contain transform rotate-40">
                                    </div>
                                    <div class="hero-floater absolute -right-12 sm:-right-20 lg:-right-28 -bottom-8 sm:-bottom-12 w-10 sm:w-13 lg:w-15 z-20 hero-bean-anim-4 drop-shadow-[0_10px_20px_rgba(0,0,0,0.25)] pointer-events-none select-none" data-depth="19" aria-hidden="true">
                                        <img src="{{ asset('images/hero/strawberry-3.webp') }}" alt="" loading="eager" decoding="async" class="w-full h-auto object-contain transform rotate-15">
                                    </div>
                                    <div class="hero-floater absolute -left-8 sm:-left-14 lg:-left-18 -bottom-6 sm:-bottom-10 w-9 sm:w-12 lg:w-14 z-25 hero-bean-anim-1 drop-shadow-[0_8px_16px_rgba(0,0,0,0.28)] pointer-events-none select-none" data-depth="17" aria-hidden="true">
                                        <img src="{{ asset('images/hero/strawberry-1.webp') }}" alt="" loading="eager" decoding="async" class="w-full h-auto object-contain transform -rotate-30">
                                    </div>
                                    <div class="hero-floater absolute -left-20 sm:-left-34 lg:-left-42 bottom-10 sm:bottom-16 w-12 sm:w-15 lg:w-17 z-30 hero-bean-anim-3 drop-shadow-[0_14px_28px_rgba(0,0,0,0.35)] blur-[0.5px] opacity-85 pointer-events-none select-none" data-depth="32" aria-hidden="true">
                                        <img src="{{ asset('images/hero/strawberry-2.webp') }}" alt="" loading="eager" decoding="async" class="w-full h-auto object-contain transform -rotate-10">
                                    </div>

                                    <!-- Central Cheesecake with Float Animation -->
                                    <div class="relative z-20 select-none">
                                        <img src="{{ asset($slide['product_image']) }}"
                                             alt="{{ $slide['product_name'] }}"
                                             width="{{ $slide['img_width'] ?? 730 }}"
                                             height="{{ $slide['img_height'] ?? 667 }}"
                                             loading="eager"
                                             decoding="async"
                                             class="w-auto max-h-[220px] sm:max-h-[300px] lg:max-h-[360px] xl:max-h-[400px] object-contain hero-float-cake select-none">
                                    </div>
                                    <div class="hero-cake-shadow-warm" aria-hidden="true"></div>
                                </div>
                            </div>

                            <!-- 4. Left Product Information & CTA in Bottom Left (z-30) -->
                            <div class="hero-product-info absolute max-md:bottom-[92px] bottom-10 lg:bottom-[56px] left-5 sm:left-8 lg:left-[56px] z-30 text-left max-w-xs sm:max-w-sm lg:max-w-[384px] pointer-events-auto">
                                <div class="flex items-center gap-2.5 sm:gap-3 mb-2.5 sm:mb-3.5">
                                    <p class="text-[10px] sm:text-xs lg:text-[12px] font-semibold uppercase tracking-[0.22em] sm:tracking-[0.25em] {{ $isDarkTheme ? 'text-white/70' : 'text-[#4A4A4A]' }}">
                                        {{ $slide['label'] }}
                                    </p>
                                    <span class="hidden sm:block w-16 lg:w-[96px] h-[1px] {{ $isDarkTheme ? 'bg-white/20' : 'bg-black/20' }}"></span>
                                </div>

                                <div>
                                    <a href="{{ $slide['cta_primary']['url'] }}"
                                       class="inline-flex items-center gap-2 font-semibold text-xs sm:text-sm lg:text-[14px] uppercase tracking-wider px-5 sm:px-7 lg:px-[28px] py-2.5 sm:py-3.5 lg:py-[14px] rounded-full {{ $isDarkTheme ? 'bg-white text-[#1C1C1C] hover:bg-neutral-100' : 'bg-[#1C1C1C] text-white hover:bg-[#333333]' }} transition-all duration-200 active:scale-95 shadow-lg group/btn cursor-pointer">
                                        <span>{{ $slide['cta_primary']['text'] }}</span>
                                        <span class="material-symbols-outlined text-base lg:text-[16px] transition-transform duration-200 group-hover/btn:translate-x-1" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                    @elseif($slide['id'] === 'pistachio')
                        <!-- -----------------------------------------------------------------
                             SLIDE 4: PISTACHIO PASTRY - PISTACHIO (DARK EDITORIAL POSTER + 3D DONUT & PISTACHIOS)
                             ----------------------------------------------------------------- -->
                        <div class="relative w-full h-full flex items-center justify-center overflow-hidden select-none"
                             style="background: radial-gradient(circle at 50% 48%, #1F261A 0%, #131610 55%, #0A0C09 100%);">

                            <!-- SVG 3D Definitions for Pistachio Nuts, Kernels & Glaze Drops -->
                            <svg width="1" height="1" class="absolute -left-[9999px] w-px h-px opacity-0 overflow-hidden pointer-events-none" aria-hidden="true">
                                <defs>
                                    <radialGradient id="pistaShellTopGrad" cx="38%" cy="28%" r="70%">
                                        <stop offset="0%" stop-color="#FDF5E6"/>
                                        <stop offset="42%" stop-color="#E6CEAA"/>
                                        <stop offset="78%" stop-color="#B08E5D"/>
                                        <stop offset="100%" stop-color="#6B4D27"/>
                                    </radialGradient>
                                    <radialGradient id="pistaShellBotGrad" cx="42%" cy="62%" r="68%">
                                        <stop offset="0%" stop-color="#F5E4C8"/>
                                        <stop offset="50%" stop-color="#CFAF7E"/>
                                        <stop offset="85%" stop-color="#8C6B3F"/>
                                        <stop offset="100%" stop-color="#533919"/>
                                    </radialGradient>
                                    <radialGradient id="pistaKernelGrad" cx="38%" cy="32%" r="64%">
                                        <stop offset="0%" stop-color="#ECFA9B"/>
                                        <stop offset="38%" stop-color="#9ECE38"/>
                                        <stop offset="76%" stop-color="#628A16"/>
                                        <stop offset="100%" stop-color="#37510A"/>
                                    </radialGradient>
                                    <linearGradient id="pistaInnerDark" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#2D1909"/>
                                        <stop offset="100%" stop-color="#120802"/>
                                    </linearGradient>
                                    <linearGradient id="pistaSkinAccent" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#8F3F52" stop-opacity="0.88"/>
                                        <stop offset="100%" stop-color="#4F1C28" stop-opacity="0.25"/>
                                    </linearGradient>

                                    <symbol id="pista-nut-3d" viewBox="0 0 110 80">
                                        <path d="M12 40 C 16 14, 48 6, 78 13 C 94 17, 102 28, 98 38 C 76 30, 34 30, 12 40 Z" fill="url(#pistaShellTopGrad)"/>
                                        <path d="M12 40 C 32 48, 74 49, 98 38 C 96 58, 72 72, 42 70 C 20 68, 10 55, 12 40 Z" fill="url(#pistaShellBotGrad)"/>
                                        <path d="M15 40 C 32 23, 76 22, 95 38 C 76 55, 32 56, 15 40 Z" fill="url(#pistaInnerDark)"/>
                                        <path d="M23 40 C 32 25, 68 23, 86 35 C 88 38, 86 43, 81 46 C 65 53, 35 52, 23 40 Z" fill="url(#pistaKernelGrad)"/>
                                        <path d="M32 32 C 44 26, 62 27, 72 32 C 58 34, 43 35, 32 32 Z" fill="url(#pistaSkinAccent)"/>
                                        <ellipse cx="52" cy="36" rx="15" ry="4.5" transform="rotate(-4 52 36)" fill="#F7FFD0" opacity="0.48"/>
                                        <path d="M22 25 C 38 14, 66 13, 84 19" stroke="#FFFDF8" stroke-width="1.8" opacity="0.42" stroke-linecap="round" fill="none"/>
                                        <path d="M22 57 C 40 66, 68 65, 84 54" stroke="#3B250D" stroke-width="1.4" opacity="0.35" stroke-linecap="round" fill="none"/>
                                    </symbol>

                                    <symbol id="pista-ker-3d" viewBox="0 0 100 68">
                                        <path d="M10 38 C 12 18, 38 9, 68 13 C 86 16, 94 28, 90 38 C 85 52, 58 60, 32 56 C 16 53, 9 47, 10 38 Z" fill="url(#pistaKernelGrad)"/>
                                        <path d="M20 26 C 36 16, 62 15, 76 21 C 62 24, 38 25, 20 26 Z" fill="url(#pistaSkinAccent)"/>
                                        <ellipse cx="47" cy="28" rx="19" ry="6.5" transform="rotate(-5 47 28)" fill="#F6FED6" opacity="0.52"/>
                                        <path d="M20 40 C 38 45, 64 44, 80 37" stroke="#2D4407" stroke-width="1.6" opacity="0.45" stroke-linecap="round" fill="none"/>
                                    </symbol>

                                    <radialGradient id="pistaDropGrad" cx="36%" cy="32%" r="65%">
                                        <stop offset="0%" stop-color="#EEF7D4"/>
                                        <stop offset="45%" stop-color="#B9CE8B"/>
                                        <stop offset="85%" stop-color="#7B9652"/>
                                        <stop offset="100%" stop-color="#4A5F2D"/>
                                    </radialGradient>
                                    <symbol id="pista-drop-3d" viewBox="0 0 40 56">
                                        <path d="M20 3 C29 20 36 30 36 39 A 16 16 0 0 1 4 39 C 4 30 11 20 20 3 Z" fill="url(#pistaDropGrad)"/>
                                        <ellipse cx="14" cy="36" rx="4" ry="7.5" transform="rotate(-12 14 36)" fill="#FFFFFF" opacity="0.65"/>
                                    </symbol>
                                </defs>
                            </svg>

                            <div class="hero-glow-pistachio" aria-hidden="true"></div>

                            <div class="hero-giant-headline absolute inset-0 flex items-center justify-center z-10 pointer-events-none select-none px-4 transition-transform duration-300">
                                <span class="font-sans font-extrabold uppercase {{ $slide['giant_headline_size'] ?? 'text-[clamp(3.8rem,15.5vw,15.2rem)] tracking-[-0.02em]' }} leading-[0.88] text-center whitespace-nowrap hero-giant-headline-text select-none">
                                    PISTACHIO
                                </span>
                            </div>

                            <div class="hero-pista-scatter absolute inset-0 pointer-events-none overflow-hidden z-[25]" aria-hidden="true">
                                <div class="hero-floater max-sm:scale-75" style="position:absolute;left:16%;top:15%;width:64px;filter:drop-shadow(0 10px 16px rgba(0,0,0,0.55));" data-depth="22">
                                    <svg viewBox="0 0 110 80" style="width:100%;height:auto;transform:rotate(-22deg)"><use href="#pista-nut-3d"/></svg>
                                </div>
                                <div class="hero-floater max-sm:hidden" style="position:absolute;left:36%;top:10%;width:44px;animation-delay:-1.4s;filter:drop-shadow(0 8px 14px rgba(0,0,0,0.45));" data-depth="26">
                                    <svg viewBox="0 0 100 68" style="width:100%;height:auto;transform:rotate(14deg)"><use href="#pista-ker-3d"/></svg>
                                </div>
                                <div class="hero-floater max-sm:scale-75" style="position:absolute;left:64%;top:13%;width:72px;animation-delay:-2.6s;filter:drop-shadow(0 12px 18px rgba(0,0,0,0.55));" data-depth="24">
                                    <svg viewBox="0 0 110 80" style="width:100%;height:auto;transform:rotate(18deg)"><use href="#pista-nut-3d"/></svg>
                                </div>
                                <div class="hero-floater max-sm:scale-75" style="position:absolute;left:77%;top:36%;width:52px;animation-delay:-0.9s;filter:drop-shadow(0 8px 14px rgba(0,0,0,0.5));" data-depth="20">
                                    <svg viewBox="0 0 100 68" style="width:100%;height:auto;transform:rotate(-32deg)"><use href="#pista-ker-3d"/></svg>
                                </div>
                                <div class="hero-floater max-sm:hidden" style="position:absolute;left:22%;top:46%;width:48px;animation-delay:-3.1s;filter:drop-shadow(0 8px 12px rgba(0,0,0,0.48));" data-depth="18">
                                    <svg viewBox="0 0 100 68" style="width:100%;height:auto;transform:rotate(28deg)"><use href="#pista-ker-3d"/></svg>
                                </div>
                                <div class="hero-floater max-md:hidden" style="position:absolute;left:76%;top:70%;width:84px;animation-delay:-1.8s;filter:blur(1.6px) drop-shadow(0 16px 24px rgba(0,0,0,0.65));opacity:0.92;" data-depth="34">
                                    <svg viewBox="0 0 110 80" style="width:100%;height:auto;transform:rotate(-16deg)"><use href="#pista-nut-3d"/></svg>
                                </div>
                                <div class="hero-floater max-sm:scale-75" style="position:absolute;left:61%;top:76%;width:54px;animation-delay:-2.2s;filter:drop-shadow(0 10px 16px rgba(0,0,0,0.5));" data-depth="20">
                                    <svg viewBox="0 0 100 68" style="width:100%;height:auto;transform:rotate(22deg)"><use href="#pista-ker-3d"/></svg>
                                </div>
                                <div class="hero-floater max-sm:hidden" style="position:absolute;left:56%;top:72%;width:20px;animation-delay:-3.6s;filter:drop-shadow(0 5px 8px rgba(0,0,0,0.4));" data-depth="15">
                                    <svg viewBox="0 0 40 56" style="width:100%;height:auto;transform:rotate(8deg)"><use href="#pista-drop-3d"/></svg>
                                </div>
                            </div>

                            <div class="hero-product-layer relative z-20 flex flex-col items-center justify-center px-4 transition-transform duration-300 max-md:mb-24 max-md:-mt-6">
                                <div class="relative flex items-center justify-center">
                                    <img src="{{ asset($slide['product_image']) }}"
                                         alt="{{ $slide['product_name'] }}"
                                         width="{{ $slide['img_width'] ?? 585 }}"
                                         height="{{ $slide['img_height'] ?? 510 }}"
                                         loading="eager"
                                         decoding="async"
                                         class="w-auto max-h-[210px] sm:max-h-[285px] lg:max-h-[340px] xl:max-h-[370px] object-contain hero-donut-3d select-none">
                                    <div class="hero-cake-shadow-warm" aria-hidden="true"></div>
                                </div>
                            </div>

                            <div class="hero-product-info absolute max-md:bottom-[92px] bottom-10 lg:bottom-14 left-5 sm:left-8 lg:left-14 z-30 text-left max-w-xs sm:max-w-sm pointer-events-auto">
                                <div class="flex items-center gap-2.5 sm:gap-3 mb-2.5 sm:mb-3.5">
                                    <p class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.22em] sm:tracking-[0.25em] text-white/75">
                                        {{ $slide['label'] }}
                                    </p>
                                    <span class="hidden sm:block w-16 lg:w-24 h-px bg-white/25"></span>
                                </div>

                                <div>
                                    <a href="{{ $slide['cta_primary']['url'] }}"
                                       class="inline-flex items-center gap-2 font-semibold text-xs sm:text-sm uppercase tracking-wider px-5 sm:px-7 py-2.5 sm:py-3.5 rounded-full bg-white text-[#1C1C1C] hover:bg-neutral-100 transition-all duration-200 active:scale-95 shadow-lg group/btn cursor-pointer">
                                        <span>{{ $slide['cta_primary']['text'] }}</span>
                                        <span class="material-symbols-outlined text-base transition-transform duration-200 group-hover/btn:translate-x-1" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                    @else
                        <!-- -----------------------------------------------------------------
                             SLIDE 2: CHEF'S SIGNATURE MEAL - NASI GORENG (PURE WHITE GALLERY EDITORIAL)
                             ----------------------------------------------------------------- -->
                        <div class="hero-bistro-canvas relative w-full h-full flex items-center justify-center overflow-hidden select-none">

                            <!-- Soft Warm White Studio Spotlight -->
                            <div class="absolute inset-0 pointer-events-none z-5"
                                 style="background: radial-gradient(circle 480px at 50% 48%, rgba(255, 255, 255, 0.95) 0%, rgba(235, 224, 210, 0.25) 48%, transparent 76%);"
                                 aria-hidden="true"></div>

                            <!-- Subtle Warm Champagne Sweeping Culinary Arc -->
                            <svg class="hero-golden-swoosh absolute inset-0 w-full h-full pointer-events-none z-8 opacity-40 select-none"
                                 viewBox="0 0 1440 620"
                                 fill="none"
                                 xmlns="http://www.w3.org/2000/svg"
                                 aria-hidden="true"
                                 preserveAspectRatio="none">
                                <path d="M -80 465 C 240 410, 520 500, 820 440 C 1100 385, 1280 215, 1520 155"
                                      stroke="url(#bistroGoldArc)" stroke-width="1.2" stroke-linecap="round" />
                                <defs>
                                    <linearGradient id="bistroGoldArc" x1="0" y1="0.8" x2="1" y2="0.2">
                                        <stop offset="0%" stop-color="#B89364" stop-opacity="0.05" />
                                        <stop offset="30%" stop-color="#A67E4E" stop-opacity="0.55" />
                                        <stop offset="70%" stop-color="#8B683E" stop-opacity="0.6" />
                                        <stop offset="100%" stop-color="#B89364" stop-opacity="0.05" />
                                    </linearGradient>
                                </defs>
                            </svg>

                            <!-- Giant Editorial Serif Backdrop: NASI GORENG (z-10) -->
                            <div class="hero-giant-headline absolute inset-x-0 top-[24%] sm:top-[28%] md:top-[44%] -translate-y-1/2 flex flex-col items-center justify-center z-10 pointer-events-none select-none px-4 transition-transform duration-300">
                                <span class="hidden sm:block font-body text-[10px] uppercase tracking-[0.42em] text-[#1A1A1A]/40 mb-2">
                                    SIGNATURE KITCHEN · NUCOMU CAFE
                                </span>
                                <span class="font-editorial font-semibold uppercase text-[clamp(3.3rem,12vw,11.2rem)] leading-[0.92] tracking-[-0.02em] text-center whitespace-nowrap text-[#1A1A1A]/[0.06] select-none">
                                    {{ $slide['giant_headline'] }}
                                </span>
                            </div>

                            <!-- 3-Column Balanced Editorial Stage (Display Only) -->
                            <div class="relative z-20 max-w-7xl lg:max-w-[1320px] mx-auto px-5 sm:px-10 lg:px-16 w-full h-full grid grid-cols-1 md:grid-cols-12 items-center gap-4 md:gap-4 pt-6 pb-24 md:py-0">

                                <!-- LEFT COLUMN: Culinary Title & Story -->
                                <div class="hero-product-info md:col-span-4 z-30 order-2 md:order-1 text-center md:text-left flex flex-col items-center md:items-start justify-center">
                                    <div class="flex items-center gap-2.5 mb-3">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#8B6F47]"></span>
                                        <p class="font-body text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.24em] text-[#7E6340]">
                                            {{ $slide['label'] }}
                                        </p>
                                    </div>

                                    <h2 class="font-editorial font-semibold text-[#161616] text-[2rem] sm:text-[2.5rem] lg:text-[3.05rem] leading-[1.06] tracking-[-0.015em] mb-3">
                                        {{ $slide['title_main'] }}<br>
                                        <span class="italic font-medium text-[#7A5B34]">{{ $slide['title_italic'] }}</span>
                                    </h2>

                                    <p class="font-body text-xs sm:text-[13.5px] text-[#4A4A4A] leading-relaxed max-w-[330px]">
                                        {{ $slide['description'] }}
                                    </p>
                                </div>

                                <!-- CENTER COLUMN: Floating Nasi Goreng Plate + Subtle Steam + Refined Garnishes -->
                                <div class="hero-product-layer md:col-span-5 z-20 order-1 md:order-2 flex items-center justify-center px-2 transition-transform duration-300">
                                    @if(file_exists(public_path($slide['product_image'])))
                                        <div class="relative flex items-center justify-center">
                                            <!-- Soft Rising Warm Culinary Steam Wisps -->
                                            <div class="hero-bistro-steam pointer-events-none select-none" aria-hidden="true">
                                                <span class="hero-steam-wisp hero-steam-wisp-1"></span>
                                                <span class="hero-steam-wisp hero-steam-wisp-2"></span>
                                                <span class="hero-steam-wisp hero-steam-wisp-3"></span>
                                            </div>

                                            <!-- Refined Floating Garnishes -->
                                            @if(!empty($slide['floaters']))
                                                @foreach($slide['floaters'] as $floater)
                                                    @if(file_exists(public_path($floater['src'])))
                                                        <div class="hero-floater {{ $floater['wrapper_class'] ?? '' }} pointer-events-none select-none"
                                                             data-depth="{{ $floater['depth'] ?? 18 }}"
                                                             aria-hidden="true">
                                                            <img src="{{ asset($floater['src']) }}"
                                                                 alt=""
                                                                 loading="eager"
                                                                 decoding="async"
                                                                 class="{{ $floater['img_class'] ?? 'w-full h-auto object-contain' }}">
                                                        </div>
                                                    @endif
                                                @endforeach
                                            @endif

                                            <img src="{{ asset($slide['product_image']) }}"
                                                 alt="{{ $slide['product_name'] }}"
                                                 width="{{ $slide['img_width'] ?? 1024 }}"
                                                 height="{{ $slide['img_height'] ?? 759 }}"
                                                 loading="eager"
                                                 decoding="async"
                                                 class="w-auto max-h-[210px] sm:max-h-[285px] lg:max-h-[345px] xl:max-h-[375px] object-contain relative z-20 hero-float-idle drop-shadow-[0_24px_38px_rgba(25,20,15,0.22)]">

                                            <div class="hero-bistro-shadow" aria-hidden="true"></div>
                                        </div>
                                    @endif
                                </div>

                                <!-- RIGHT COLUMN: Minimal Fine-Dining Tasting Notes (Desktop) -->
                                <div class="hero-product-info hidden md:flex md:col-span-3 z-30 order-3 flex-col items-start justify-center pl-4 lg:pl-6">
                                    <h3 class="font-editorial italic font-medium text-2xl lg:text-[1.7rem] text-[#161616] leading-snug">
                                        {{ $slide['tagline'] }}
                                    </h3>
                                    <span class="w-10 h-px bg-[#8B6F47]/55 my-3.5" aria-hidden="true"></span>
                                    <ul class="space-y-2.5 text-left">
                                        @foreach($slide['notes'] as $note)
                                            <li class="flex items-center gap-2.5 font-body text-xs lg:text-[13px] text-[#4A4A4A]">
                                                <span class="w-1 h-1 rounded-full bg-[#8B6F47] shrink-0"></span>
                                                <span>{{ $note }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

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
            <div class="hero-controls-bar absolute bottom-[76px] md:bottom-4 left-1/2 -translate-x-1/2 z-30 flex items-center gap-2.5 sm:gap-3 bg-black/55 hover:bg-black/70 backdrop-blur-md pl-3.5 pr-2.5 py-1.5 sm:py-2 rounded-full border border-white/20 text-white select-none shadow-md">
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
                        class="w-6 h-6 flex items-center justify-center text-white/80 hover:text-white transition-colors focus:outline-none focus-visible:ring-1 focus-visible:ring-white/50 rounded-full cursor-pointer"
                        aria-label="Jeda tayangan slide otomatis"
                        title="Jeda / Putar tayangan otomatis">
                    <span id="hero-pause-icon" class="material-symbols-outlined text-base">pause</span>
                </button>
            </div>
>>>>>>> 0c55c543b42e2f1cb4195490f0e9407571b915a7
        @endif
    @endif

</section>
</div>
