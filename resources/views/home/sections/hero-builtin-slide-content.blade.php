@if($slide['id'] === 'glace-coffee')
    @php
        $coffeeVariants = $slide['variants'] ?? [];
        $initialVariant = $slide['initial_variant'] ?? ($coffeeVariants[0] ?? []);
        $glaceBeans = $slide['glace_beans'] ?? [];
        $glaceHeadingTag = ($slideIndex ?? 0) === 0 ? 'h1' : 'h2';
    @endphp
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
             style="background: radial-gradient(circle 440px at 50% 56%, {{ $initialVariant['spotlight_color'] ?? 'rgba(210, 145, 90, 0.25)' }} 0%, rgba(90, 48, 24, 0.12) 45%, transparent 74%);"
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
        <div class="hero-giant-headline absolute inset-x-0 top-[20%] sm:top-[25%] md:top-[30%] -translate-y-1/2 flex items-center justify-center z-10 pointer-events-none select-none px-2">
            <span id="hero-variant-watermark"
                  class="hero-glace-watermark font-editorial font-medium whitespace-nowrap text-[clamp(2.8rem,12.5vw,13rem)] leading-none tracking-[-0.02em] text-white/[0.08] text-center">
                {{ $initialVariant['watermark'] ?? 'Signature Blend' }}
            </span>
        </div>

        <!-- 3-Column Editorial Stage: Left Info — Center Cup — Right Variant Boxes -->
        <div class="relative z-20 max-w-7xl lg:max-w-[1320px] mx-auto px-5 sm:px-10 lg:px-16 w-full h-full grid grid-cols-1 md:grid-cols-12 items-center gap-3 md:gap-4 pt-5 pb-10 md:py-0">

            <!-- LEFT COLUMN: Active Variant Title & Description (Display Only) -->
            <div class="hero-glace-text-anim md:col-span-4 z-30 order-2 md:order-1 text-center md:text-left flex flex-col items-center md:items-start justify-center">
                <{{ $glaceHeadingTag }} id="hero-variant-title"
                    class="font-editorial font-semibold text-white text-[1.85rem] sm:text-[2.5rem] lg:text-[3.1rem] leading-[1.06] tracking-[-0.015em] mb-2.5 sm:mb-3.5">
                    {!! $initialVariant['title_html'] ?? 'Nucomu Coffee<br>&amp; Signature Blend' !!}
                </{{ $glaceHeadingTag }}>

                <p id="hero-variant-desc"
                   class="font-body text-xs sm:text-[13.5px] text-[#E0E0DE]/85 leading-relaxed max-w-[330px] mb-4">
                    {{ $initialVariant['description'] ?? '' }}
                </p>

                <a href="{{ $slide['cta_primary']['url'] ?? '#menu' }}"
                   class="min-h-[44px] inline-flex items-center gap-2 font-semibold text-xs sm:text-sm uppercase tracking-wider px-5 sm:px-6 py-2.5 sm:py-3 rounded-full bg-white text-[#111111] hover:bg-[#EEEEEC] transition-all duration-200 active:scale-95 shadow-[0_12px_28px_rgba(0,0,0,0.38)] group/btn cursor-pointer">
                    <span>{{ $slide['cta_primary']['text'] ?? 'Lihat Menu' }}</span>
                    <span class="material-symbols-outlined text-base transition-transform duration-200 group-hover/btn:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <!-- CENTER COLUMN: Tall Isolated Iced Coffee Cup Anchored at Bottom -->
            <div class="hero-product-layer md:col-span-4 z-20 order-1 md:order-2 flex items-end justify-center md:self-end h-full pointer-events-none">
                <div class="hero-glace-cup-stage relative flex items-end justify-center w-full">
                    <div class="hero-glace-cup-halo" aria-hidden="true"></div>
                    <img id="hero-variant-cup-img"
                         src="{{ $initialVariant['image_url'] ?? asset('images/hero/drink.webp') }}"
                         alt="{{ $initialVariant['name'] ?? 'Nucomu Coffee' }}"
                         loading="eager"
                         decoding="async"
                         class="hero-glace-cup-img w-auto h-[190px] sm:h-[320px] md:h-[435px] lg:h-[495px] xl:h-[525px] object-contain select-none">
                </div>
            </div>

            <!-- RIGHT COLUMN: Editorial Italic Tagline & 4 Small Variant Selector Boxes -->
            <div class="md:col-span-4 z-30 order-3 flex flex-col items-center md:items-start justify-center md:pl-4 lg:pl-8">
                <div class="hero-glace-text-anim w-full flex flex-col items-center md:items-start">
                    <h2 id="hero-variant-tagline"
                        class="font-editorial italic font-medium text-lg sm:text-2xl lg:text-[1.75rem] text-[#F5F5F3] leading-snug mb-1.5 sm:mb-2 text-center md:text-left">
                        {{ $initialVariant['tagline'] ?? 'Slow Brewed, Served Cold' }}
                    </h2>
                    <p id="hero-variant-tagline-sub"
                       class="font-body text-xs sm:text-[13px] text-[#B8B8B6]/85 leading-relaxed max-w-[310px] mb-4 sm:mb-5 text-center md:text-left">
                        {{ $initialVariant['tagline_sub'] ?? '' }}
                    </p>
                </div>

                <!-- 4 Small Rounded-Square Coffee Variant Boxes (Click-Only Switcher) -->
                <div class="grid grid-cols-4 gap-2 sm:gap-3 w-full max-w-[300px] sm:max-w-[356px]"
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
                                class="hero-variant-thumb {{ $idx === 0 ? 'is-active' : '' }} min-h-[48px] group relative aspect-square rounded-[14px] p-1.5 sm:p-2 flex items-center justify-center overflow-hidden cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            <img src="{{ $variant['image_url'] }}"
                                 alt="{{ $variant['name'] }}"
                                 loading="eager"
                                 decoding="async"
                                 class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105 pointer-events-none select-none">
                        </button>
                    @endforeach
                </div>
            </div>

        </div>

    </div>

@elseif($slide['id'] === 'iced-matcha')
    @php
        $matchaHeadingTag = ($slideIndex ?? 0) === 0 ? 'h1' : 'h2';
        $matchaFetchPriority = ($slideIndex ?? 0) === 0 ? 'high' : 'low';
        $matchaLeaves = [
            // 1. Upper-left crisp focal leaf above glass rim
            [
                'src' => 'images/hero/matcha-leaf-2.webp',
                'w' => 320,
                'h' => 293,
                'pos' => '-left-10 sm:-left-18 lg:-left-24 -top-2 sm:-top-4',
                'size' => 'w-9 sm:w-11 lg:w-12',
                'z' => 'z-25',
                'depth' => 22,
                'pose' => 'transform: perspective(600px) rotateZ(-34deg) rotateY(18deg) rotateX(8deg);',
                'anim' => 'hero-leaf-anim-1',
                'style' => 'filter: drop-shadow(0 14px 20px rgba(2, 12, 5, 0.58)) saturate(1.04); opacity: 0.96;',
            ],
            // 2. Foreground crisp leaf resting inside the upper-right surface of the Matcha glass
            [
                'src' => 'images/hero/matcha-leaf-2.webp',
                'w' => 320,
                'h' => 293,
                'pos' => 'right-[7%] sm:right-[9%] top-[27%]',
                'size' => 'w-9 sm:w-11 lg:w-12',
                'z' => 'z-30',
                'depth' => 28,
                'pose' => 'transform: perspective(600px) rotateZ(-14deg) rotateX(16deg) rotateY(-20deg);',
                'anim' => 'hero-leaf-anim-2',
                'style' => 'filter: drop-shadow(0 12px 18px rgba(2, 14, 6, 0.55)) brightness(1.06); opacity: 0.92;',
            ],
            // 3. Foreground 3D foreshortened leaf slicing diagonally across lower-left swirl of glass
            [
                'src' => 'images/hero/matcha-leaf-1.webp',
                'w' => 320,
                'h' => 258,
                'pos' => 'left-[7%] sm:left-[9%] bottom-[27%]',
                'size' => 'w-11 sm:w-13 lg:w-15',
                'z' => 'z-30',
                'depth' => 31,
                'pose' => 'transform: perspective(460px) rotateZ(76deg) rotateX(52deg) rotateY(-12deg);',
                'anim' => 'hero-leaf-anim-3',
                'style' => 'filter: drop-shadow(0 10px 16px rgba(2, 14, 6, 0.52)) brightness(1.05); opacity: 0.92;',
            ],
            // 4. Crisp small leaf perched near M/A inner valley
            [
                'src' => 'images/hero/matcha-leaf-2.webp',
                'w' => 320,
                'h' => 293,
                'pos' => '-left-20 sm:-left-36 lg:-left-48 top-[34%]',
                'size' => 'w-6 sm:w-7 lg:w-8',
                'z' => 'z-25',
                'depth' => 19,
                'pose' => 'transform: perspective(600px) rotateZ(14deg) rotateY(22deg) rotateX(12deg);',
                'anim' => 'hero-leaf-anim-4',
                'style' => 'filter: drop-shadow(0 12px 18px rgba(2, 12, 5, 0.52)); opacity: 0.94;',
            ],
            // 5. Close foreground motion-blurred leaf sweeping across the letter A
            [
                'src' => 'images/hero/matcha-leaf-1.webp',
                'w' => 320,
                'h' => 258,
                'pos' => '-left-18 sm:-left-32 lg:-left-44 top-[48%]',
                'size' => 'w-12 sm:w-14 lg:w-[70px]',
                'z' => 'z-30',
                'depth' => 38,
                'pose' => 'transform: perspective(600px) rotateZ(-14deg) rotateX(26deg) rotateY(-10deg);',
                'anim' => 'hero-leaf-anim-5',
                'style' => 'filter: blur(1.6px) drop-shadow(0 18px 26px rgba(2, 12, 5, 0.52)) brightness(1.08); opacity: 0.90;',
            ],
            // 6. Slim 3D tilted diagonal leaf crossing the left leg of M (desktop/tablet)
            [
                'src' => 'images/hero/matcha-leaf-1.webp',
                'w' => 320,
                'h' => 258,
                'pos' => 'hidden sm:block -left-40 md:-left-56 lg:-left-72 top-[46%]',
                'size' => 'w-7 lg:w-10',
                'z' => 'z-25',
                'depth' => 24,
                'pose' => 'transform: perspective(460px) rotateZ(54deg) rotateX(52deg);',
                'anim' => 'hero-leaf-anim-6',
                'style' => 'filter: drop-shadow(0 10px 16px rgba(2, 12, 5, 0.50)); opacity: 0.92;',
            ],
            // 7. Upper-right small leaf hovering above H
            [
                'src' => 'images/hero/matcha-leaf-2.webp',
                'w' => 320,
                'h' => 293,
                'pos' => '-right-10 sm:-right-40 lg:-right-54 top-[22%]',
                'size' => 'w-5 sm:w-6 lg:w-7',
                'z' => 'z-25',
                'depth' => 17,
                'pose' => 'transform: perspective(550px) rotateZ(12deg) rotateX(32deg) rotateY(16deg);',
                'anim' => 'hero-leaf-anim-3',
                'style' => 'filter: drop-shadow(0 10px 16px rgba(2, 12, 5, 0.50)); opacity: 0.94;',
            ],
            // 8. Lower-right crisp small leaf below C/H
            [
                'src' => 'images/hero/matcha-leaf-2.webp',
                'w' => 320,
                'h' => 293,
                'pos' => '-right-12 sm:-right-22 lg:-right-32 bottom-[17%]',
                'size' => 'w-5 sm:w-6 lg:w-7',
                'z' => 'z-25',
                'depth' => 21,
                'pose' => 'transform: perspective(600px) rotateZ(-42deg) rotateY(22deg);',
                'anim' => 'hero-leaf-anim-1',
                'style' => 'filter: drop-shadow(0 10px 16px rgba(2, 12, 5, 0.55)); opacity: 0.95;',
            ],
            // 9. Lower-right tiny angled sliver leaf
            [
                'src' => 'images/hero/matcha-leaf-1.webp',
                'w' => 320,
                'h' => 258,
                'pos' => 'hidden sm:block -right-8 sm:-right-14 lg:-right-20 bottom-[10%]',
                'size' => 'w-6 lg:w-8',
                'z' => 'z-25',
                'depth' => 26,
                'pose' => 'transform: perspective(440px) rotateZ(30deg) rotateX(54deg);',
                'anim' => 'hero-leaf-anim-4',
                'style' => 'filter: blur(0.5px) drop-shadow(0 10px 14px rgba(2, 12, 5, 0.48)); opacity: 0.88;',
            ],
        ];
    @endphp
    <!-- -----------------------------------------------------------------
         SLIDE 2: ICED MATCHA LATTE (CEREMONIAL EMERALD STUDIO SHOWCASE)
         ----------------------------------------------------------------- -->
    <div class="hero-matcha-canvas relative w-full h-full flex items-center justify-center overflow-hidden select-none">

        <!-- Radial studio emerald spotlight behind center glass -->
        <div class="hero-glow-matcha" aria-hidden="true"></div>

        <!-- Subtle floating ambient matcha dust bokeh specks -->
        <div class="hero-matcha-dust absolute inset-0 pointer-events-none overflow-hidden z-5" aria-hidden="true">
            <span class="hero-matcha-speck hero-matcha-speck-1"></span>
            <span class="hero-matcha-speck hero-matcha-speck-2"></span>
            <span class="hero-matcha-speck hero-matcha-speck-3"></span>
            <span class="hero-matcha-speck hero-matcha-speck-4"></span>
            <span class="hero-matcha-speck hero-matcha-speck-5"></span>
            <span class="hero-matcha-speck hero-matcha-speck-6"></span>
        </div>

        <!-- Giant Bold Sans Headline Behind Glass: MATCHA (z-10) -->
        <div class="hero-giant-headline absolute inset-0 flex items-center justify-center z-10 pointer-events-none select-none px-4 max-md:pb-16 transition-transform duration-300">
            <{{ $matchaHeadingTag }} class="hero-matcha-headline-text font-sans font-black uppercase text-[clamp(2.8rem,15.5vw,16.5rem)] leading-[0.86] tracking-[0.035em] text-center whitespace-nowrap select-none">
                {{ $slide['giant_headline'] ?? 'MATCHA' }}
            </{{ $matchaHeadingTag }}>
        </div>

        <!-- Center Stage: Iced Matcha Latte Glass + Layered Realistic 3D Matcha Leaves -->
        <div class="hero-product-layer relative z-20 flex flex-col items-center justify-center px-4 transition-transform duration-300 max-md:mb-12 max-md:-mt-4">
            <div class="relative flex items-center justify-center">

                <!-- Glass-anchored 3D Floating Matcha Leaves (Midground & Foreground Planes) -->
                @foreach($matchaLeaves as $leaf)
                    <div class="hero-floater absolute {{ $leaf['pos'] }} {{ $leaf['size'] }} {{ $leaf['z'] }} pointer-events-none select-none"
                         data-depth="{{ $leaf['depth'] }}"
                         aria-hidden="true">
                        <div class="hero-matcha-leaf-pose" style="{{ $leaf['pose'] }}">
                            <img src="{{ asset($leaf['src']) }}"
                                 alt=""
                                 width="{{ $leaf['w'] }}"
                                 height="{{ $leaf['h'] }}"
                                 loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}"
                                 decoding="async"
                                 fetchpriority="low"
                                 class="w-full h-auto object-contain hero-matcha-leaf {{ $leaf['anim'] }}"
                                 style="{{ $leaf['style'] }}">
                        </div>
                    </div>
                @endforeach

                <!-- Central Iced Matcha Latte Glass -->
                <div class="relative z-20 select-none">
                    <img src="{{ asset($slide['product_image']) }}"
                         alt="{{ $slide['product_name'] ?? 'Iced Matcha Latte' }}"
                         width="{{ $slide['img_width'] ?? 667 }}"
                         height="{{ $slide['img_height'] ?? 857 }}"
                         loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}"
                         decoding="async"
                         fetchpriority="{{ $matchaFetchPriority }}"
                         class="hero-matcha-glass w-auto h-[195px] sm:h-[275px] md:h-[320px] lg:h-[360px] xl:h-[390px] object-contain select-none">
                </div>

                <!-- Grounded ambient glass shadow -->
                <div class="hero-matcha-shadow" aria-hidden="true"></div>
            </div>
        </div>

        <!-- Bottom-Left Product Label & Pill CTA (Exact Mockup Composition) -->
        <div class="hero-product-info absolute max-md:bottom-7 bottom-10 lg:bottom-[56px] left-5 sm:left-8 lg:left-[56px] z-30 text-left max-w-xs sm:max-w-sm lg:max-w-[384px] pointer-events-auto">
            <div class="flex items-center gap-2.5 sm:gap-3 mb-2 sm:mb-3.5">
                <p class="text-[11px] sm:text-xs lg:text-[12px] font-semibold uppercase tracking-[0.20em] sm:tracking-[0.25em] text-white/75">
                    {{ $slide['label'] ?? '02 / ICED MATCHA LATTE' }}
                </p>
                <span class="hidden sm:block w-16 lg:w-[96px] h-[1px] bg-white/25" aria-hidden="true"></span>
            </div>

            <div>
                <a href="{{ $slide['cta_primary']['url'] ?? '#menu' }}"
                   class="min-h-[44px] inline-flex items-center gap-2 font-semibold text-xs sm:text-sm lg:text-[14px] uppercase tracking-wider px-5 sm:px-7 lg:px-[28px] py-2.5 sm:py-3.5 lg:py-[14px] rounded-full bg-white text-[#111111] hover:bg-[#EEEEEC] transition-all duration-200 active:scale-95 shadow-[0_12px_28px_rgba(0,0,0,0.38)] group/btn cursor-pointer">
                    <span>{{ $slide['cta_primary']['text'] ?? 'Lihat Menu' }}</span>
                    <span class="material-symbols-outlined text-base lg:text-[16px] transition-transform duration-200 group-hover/btn:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>

    </div>

@elseif($slide['id'] === 'sweet-moment')
    <!-- -----------------------------------------------------------------
         SLIDE 3: ARTISANAL PASTRY - SWEET MOMENT
         ----------------------------------------------------------------- -->
    <div class="relative w-full h-full flex items-center justify-center overflow-hidden select-none"
         style="background: {{ $isDarkTheme ? 'linear-gradient(145deg, #202020 0%, #171717 55%, #111111 100%)' : 'linear-gradient(145deg, #FFFFFF 0%, #FAFAF9 55%, #F5F5F3 100%)' }};">

        <!-- Monochrome Spotlight Glow (subtle) -->
        <div class="absolute inset-0 pointer-events-none z-5" style="background: {{ $isDarkTheme ? 'radial-gradient(circle 480px at 50% 48%, rgba(255,255,255,0.10) 0%, rgba(184,184,182,0.04) 45%, transparent 72%)' : 'radial-gradient(circle 480px at 50% 48%, rgba(17,17,17,0.06) 0%, rgba(104,104,104,0.03) 45%, transparent 72%)' }};" aria-hidden="true"></div>

        <!-- 1. Giant Headline Behind Product: SWEET MOMENT (z-10) -->
        <div class="hero-giant-headline absolute inset-0 flex items-center justify-center z-10 pointer-events-none select-none px-4 max-md:pb-16 transition-transform duration-300">
            <span class="font-sans font-extrabold uppercase {{ $slide['giant_headline_size'] ?? 'text-[clamp(2.35rem,9.5vw,9.8rem)]' }} leading-none tracking-tight text-center whitespace-nowrap {{ $isDarkTheme ? 'hero-giant-headline-text' : 'text-[#171717]/12' }} select-none">
                SWEET MOMENT
            </span>
        </div>

        <!-- 2 & 3. Central Cheesecake + Scattered Strawberries -->
        <div class="hero-product-layer relative z-20 flex flex-col items-center justify-center px-4 transition-transform duration-300 max-md:mb-12 max-md:-mt-4">
            <div class="relative flex items-center justify-center">
                <div class="hero-floater absolute -left-16 sm:-left-28 lg:-left-36 top-4 sm:top-8 w-10 sm:w-14 lg:w-16 z-25 hero-bean-anim-1 drop-shadow-[0_8px_18px_rgba(0,0,0,0.3)] pointer-events-none select-none" data-depth="24" aria-hidden="true">
                    <img src="{{ asset('images/hero/strawberry-1.webp') }}" alt="" loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}" decoding="async" class="w-full h-auto object-contain transform -rotate-12">
                </div>
                <div class="hero-floater absolute -right-10 sm:-right-18 lg:-right-24 top-8 sm:top-12 w-9 sm:w-12 lg:w-14 z-25 hero-bean-anim-3 drop-shadow-[0_6px_14px_rgba(0,0,0,0.28)] pointer-events-none select-none" data-depth="20" aria-hidden="true">
                    <img src="{{ asset('images/hero/strawberry-4.webp') }}" alt="" loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}" decoding="async" class="w-full h-auto object-contain transform rotate-20">
                </div>
                <div class="hero-floater absolute left-1/2 translate-x-10 sm:translate-x-16 -top-10 sm:-top-14 w-7 sm:w-9 lg:w-11 z-25 hero-bean-anim-4 drop-shadow-[0_8px_16px_rgba(0,0,0,0.22)] pointer-events-none select-none" data-depth="22" aria-hidden="true">
                    <img src="{{ asset('images/hero/strawberry-2.webp') }}" alt="" loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}" decoding="async" class="w-full h-auto object-contain transform -rotate-25">
                </div>
                <div class="hero-floater absolute -right-16 sm:-right-26 lg:-right-34 top-1/2 w-9 sm:w-12 lg:w-14 z-25 hero-bean-anim-2 drop-shadow-[0_6px_14px_rgba(0,0,0,0.25)] pointer-events-none select-none" data-depth="16" aria-hidden="true">
                    <img src="{{ asset('images/hero/strawberry-5.webp') }}" alt="" loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}" decoding="async" class="w-full h-auto object-contain transform rotate-40">
                </div>
                <div class="hero-floater absolute -right-12 sm:-right-20 lg:-right-28 -bottom-8 sm:-bottom-12 w-10 sm:w-13 lg:w-15 z-20 hero-bean-anim-4 drop-shadow-[0_10px_20px_rgba(0,0,0,0.25)] pointer-events-none select-none" data-depth="19" aria-hidden="true">
                    <img src="{{ asset('images/hero/strawberry-3.webp') }}" alt="" loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}" decoding="async" class="w-full h-auto object-contain transform rotate-15">
                </div>
                <div class="hero-floater absolute -left-8 sm:-left-14 lg:-left-18 -bottom-6 sm:-bottom-10 w-9 sm:w-12 lg:w-14 z-25 hero-bean-anim-1 drop-shadow-[0_8px_16px_rgba(0,0,0,0.28)] pointer-events-none select-none" data-depth="17" aria-hidden="true">
                    <img src="{{ asset('images/hero/strawberry-1.webp') }}" alt="" loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}" decoding="async" class="w-full h-auto object-contain transform -rotate-30">
                </div>
                <div class="hero-floater absolute -left-20 sm:-left-34 lg:-left-42 bottom-10 sm:bottom-16 w-12 sm:w-15 lg:w-17 z-30 hero-bean-anim-3 drop-shadow-[0_14px_28px_rgba(0,0,0,0.35)] blur-[0.5px] opacity-85 pointer-events-none select-none" data-depth="32" aria-hidden="true">
                    <img src="{{ asset('images/hero/strawberry-2.webp') }}" alt="" loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}" decoding="async" class="w-full h-auto object-contain transform -rotate-10">
                </div>

                <!-- Central Cheesecake with Float Animation -->
                <div class="relative z-20 select-none">
                    <img src="{{ asset($slide['product_image']) }}"
                         alt="{{ $slide['product_name'] }}"
                         width="{{ $slide['img_width'] ?? 730 }}"
                         height="{{ $slide['img_height'] ?? 667 }}"
                         loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}"
                         decoding="async"
                         class="w-auto max-h-[195px] sm:max-h-[300px] lg:max-h-[360px] xl:max-h-[400px] object-contain hero-float-cake select-none">
                </div>
                <div class="hero-cake-shadow-warm" aria-hidden="true"></div>
            </div>
        </div>

        <!-- 4. Left Product Information & CTA in Bottom Left -->
        <div class="hero-product-info absolute max-md:bottom-7 bottom-10 lg:bottom-[56px] left-5 sm:left-8 lg:left-[56px] z-30 text-left max-w-xs sm:max-w-sm lg:max-w-[384px] pointer-events-auto">
            <div class="flex items-center gap-2.5 sm:gap-3 mb-2 sm:mb-3.5">
                <p class="text-[11px] sm:text-xs lg:text-[12px] font-semibold uppercase tracking-[0.20em] sm:tracking-[0.25em] {{ $isDarkTheme ? 'text-white/70' : 'text-[#454545]' }}">
                    {{ $slide['label'] }}
                </p>
                <span class="hidden sm:block w-16 lg:w-[96px] h-[1px] {{ $isDarkTheme ? 'bg-white/20' : 'bg-black/20' }}"></span>
            </div>

            <div>
                <a href="{{ $slide['cta_primary']['url'] }}"
                   class="min-h-[44px] inline-flex items-center gap-2 font-semibold text-xs sm:text-sm lg:text-[14px] uppercase tracking-wider px-5 sm:px-7 lg:px-[28px] py-2.5 sm:py-3.5 lg:py-[14px] rounded-full {{ $isDarkTheme ? 'bg-white text-[#111111] hover:bg-[#EEEEEC]' : 'bg-[#171717] text-white hover:bg-[#303030]' }} transition-all duration-200 active:scale-95 shadow-lg group/btn cursor-pointer">
                    <span>{{ $slide['cta_primary']['text'] }}</span>
                    <span class="material-symbols-outlined text-base lg:text-[16px] transition-transform duration-200 group-hover/btn:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>

    </div>

@elseif($slide['id'] === 'pistachio')
    <!-- -----------------------------------------------------------------
         SLIDE 4: PISTACHIO PASTRY - PISTACHIO
         ----------------------------------------------------------------- -->
    <div class="relative w-full h-full flex items-center justify-center overflow-hidden select-none"
         style="background: radial-gradient(circle at 50% 48%, #1F261A 0%, #131610 55%, #0A0C09 100%);">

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

        <div class="hero-giant-headline absolute inset-0 flex items-center justify-center z-10 pointer-events-none select-none px-4 max-md:pb-16 transition-transform duration-300">
            <span class="font-sans font-extrabold uppercase {{ $slide['giant_headline_size'] ?? 'text-[clamp(2.5rem,13.5vw,15.2rem)] tracking-[-0.02em]' }} leading-[0.88] text-center whitespace-nowrap hero-giant-headline-text select-none">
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

        <div class="hero-product-layer relative z-20 flex flex-col items-center justify-center px-4 transition-transform duration-300 max-md:mb-12 max-md:-mt-4">
            <div class="relative flex items-center justify-center">
                <img src="{{ asset($slide['product_image']) }}"
                     alt="{{ $slide['product_name'] }}"
                     width="{{ $slide['img_width'] ?? 585 }}"
                     height="{{ $slide['img_height'] ?? 510 }}"
                     loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}"
                     decoding="async"
                     class="w-auto max-h-[195px] sm:max-h-[285px] lg:max-h-[340px] xl:max-h-[370px] object-contain hero-donut-3d select-none">
                <div class="hero-cake-shadow-warm" aria-hidden="true"></div>
            </div>
        </div>

        <div class="hero-product-info absolute max-md:bottom-7 bottom-10 lg:bottom-14 left-5 sm:left-8 lg:left-14 z-30 text-left max-w-xs sm:max-w-sm pointer-events-auto">
            <div class="flex items-center gap-2.5 sm:gap-3 mb-2 sm:mb-3.5">
                <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-[0.20em] sm:tracking-[0.25em] text-white/75">
                    {{ $slide['label'] }}
                </p>
                <span class="hidden sm:block w-16 lg:w-24 h-px bg-white/25"></span>
            </div>

            <div>
                <a href="{{ $slide['cta_primary']['url'] }}"
                   class="min-h-[44px] inline-flex items-center gap-2 font-semibold text-xs sm:text-sm uppercase tracking-wider px-5 sm:px-7 py-2.5 sm:py-3.5 rounded-full bg-white text-[#111111] hover:bg-[#EEEEEC] transition-all duration-200 active:scale-95 shadow-lg group/btn cursor-pointer">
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

        <!-- Soft Monochrome White Studio Spotlight -->
        <div class="absolute inset-0 pointer-events-none z-5"
             style="background: radial-gradient(circle 480px at 50% 48%, rgba(255, 255, 255, 0.95) 0%, rgba(224, 224, 222, 0.28) 48%, transparent 76%);"
             aria-hidden="true"></div>

        <!-- Subtle Monochrome Sweeping Culinary Arc -->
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
                    <stop offset="0%" stop-color="#929291" stop-opacity="0.06" />
                    <stop offset="30%" stop-color="#686868" stop-opacity="0.50" />
                    <stop offset="70%" stop-color="#454545" stop-opacity="0.55" />
                    <stop offset="100%" stop-color="#929291" stop-opacity="0.06" />
                </linearGradient>
            </defs>
        </svg>

        <!-- Giant Editorial Serif Backdrop: NASI GORENG (z-10) -->
        <div class="hero-giant-headline absolute inset-x-0 top-[20%] sm:top-[28%] md:top-[44%] -translate-y-1/2 flex flex-col items-center justify-center z-10 pointer-events-none select-none px-4 transition-transform duration-300">
            <span class="hidden sm:block font-body text-[10px] uppercase tracking-[0.42em] text-[#171717]/40 mb-2">
                SIGNATURE KITCHEN · NUCOMU CAFE
            </span>
            <span class="font-editorial font-semibold uppercase text-[clamp(2.2rem,10.5vw,11.2rem)] leading-[0.92] tracking-[-0.02em] text-center whitespace-nowrap text-[#171717]/[0.06] select-none">
                {{ $slide['giant_headline'] }}
            </span>
        </div>

        <!-- 3-Column Balanced Editorial Stage (Display Only) -->
        <div class="relative z-20 max-w-7xl lg:max-w-[1320px] mx-auto px-5 sm:px-10 lg:px-16 w-full h-full grid grid-cols-1 md:grid-cols-12 items-center gap-3 md:gap-4 pt-5 pb-10 md:py-0">

            <!-- LEFT COLUMN: Culinary Title & Story -->
            <div class="hero-product-info md:col-span-4 z-30 order-2 md:order-1 text-center md:text-left flex flex-col items-center md:items-start justify-center">
                <div class="flex items-center gap-2.5 mb-2.5 sm:mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#171717]"></span>
                    <p class="font-body text-[11px] font-semibold uppercase tracking-[0.22em] text-[#454545]">
                        {{ $slide['label'] }}
                    </p>
                </div>

                <h2 class="font-editorial font-semibold text-[#111111] text-[1.9rem] sm:text-[2.5rem] lg:text-[3.05rem] leading-[1.06] tracking-[-0.015em] mb-2.5 sm:mb-3">
                    {{ $slide['title_main'] ?? 'Nasi Goreng' }}<br>
                    <span class="italic font-medium text-[#454545]">{{ $slide['title_italic'] ?? 'Kampung Nucomu' }}</span>
                </h2>

                <p class="font-body text-xs sm:text-[13.5px] text-[#454545] leading-relaxed max-w-[330px] mb-4">
                    {{ $slide['description'] ?? '' }}
                </p>

                <a href="{{ $slide['cta_primary']['url'] ?? '#menu' }}"
                   class="min-h-[44px] inline-flex items-center gap-2 font-semibold text-xs sm:text-sm uppercase tracking-wider px-5 sm:px-6 py-2.5 sm:py-3 rounded-full bg-[#171717] text-white hover:bg-[#303030] transition-all duration-200 active:scale-95 shadow-md group/btn cursor-pointer">
                    <span>{{ $slide['cta_primary']['text'] ?? 'Lihat Menu' }}</span>
                    <span class="material-symbols-outlined text-base transition-transform duration-200 group-hover/btn:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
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
                                             loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}"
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
                             loading="{{ ($slideIndex ?? 0) === 0 ? 'eager' : 'lazy' }}"
                             decoding="async"
                             class="w-auto max-h-[185px] sm:max-h-[285px] lg:max-h-[345px] xl:max-h-[375px] object-contain relative z-20 hero-float-idle drop-shadow-[0_24px_38px_rgba(17,17,17,0.22)]">

                        <div class="hero-bistro-shadow" aria-hidden="true"></div>
                    </div>
                @endif
            </div>

            <!-- RIGHT COLUMN: Minimal Fine-Dining Tasting Notes (Desktop) -->
            <div class="hero-product-info hidden md:flex md:col-span-3 z-30 order-3 flex-col items-start justify-center pl-4 lg:pl-6">
                <h3 class="font-editorial italic font-medium text-2xl lg:text-[1.7rem] text-[#111111] leading-snug">
                    {{ $slide['tagline'] ?? 'Wok-Fired to Order' }}
                </h3>
                <span class="w-10 h-px bg-[#686868]/55 my-3.5" aria-hidden="true"></span>
                <ul class="space-y-2.5 text-left">
                    @foreach(($slide['notes'] ?? []) as $note)
                        <li class="flex items-center gap-2.5 font-body text-xs lg:text-[13px] text-[#454545]">
                            <span class="w-1 h-1 rounded-full bg-[#303030] shrink-0"></span>
                            <span>{{ $note }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

        </div>

    </div>
@endif
