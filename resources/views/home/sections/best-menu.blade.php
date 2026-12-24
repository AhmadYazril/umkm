<!-- SECTION 3: MENU SHOWCASE (EDITORIAL FOOD GALLERY, CATEGORIES & BEST MENU) -->
<section id="menu" class="pt-16 sm:pt-20 lg:pt-24 pb-12 sm:pb-16 lg:pb-20 bg-[#FFFFFF] dark:bg-[var(--bg-page)] border-t border-b border-[var(--border)] relative overflow-x-clip">

    <!-- =========================================================================
         PART 0: BEST MENU INTERACTIVE SHOWCASE (DESKTOP & TABLET ONLY)
         ========================================================================= -->
    <div class="hidden md:block relative z-10 max-w-7xl xl:max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 mb-12 sm:mb-14 lg:mb-16">
        
        <!-- Section Title & Subtitle (Editorial Cormorant Garamond + DM Sans) -->
        <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10 reveal-on-scroll flex flex-col items-center">
            <h2 class="nucomu-best-title text-[var(--menu-ink)] uppercase mx-auto">
                BEST MENU
            </h2>
            <p class="nucomu-sans text-[0.8125rem] sm:text-sm text-[var(--menu-muted)] mt-2.5 max-w-xl mx-auto leading-relaxed">
                Explore our curated selection of fine artisanal coffees and gourmet delights.
            </p>
        </div>

        <!-- The Showcase Card (Crisp Elevated Surface — Adapts to Light & Dark Theme) -->
        <div class="relative bg-[var(--menu-white)] rounded-[1.75rem] sm:rounded-[2.25rem] shadow-[var(--menu-showcase-shadow)] border border-[var(--menu-border)] p-6 sm:p-10 lg:p-14 overflow-hidden">
            
            <!-- Subtle Editorial Watermark in Background -->
            <div class="nucomu-serif-display absolute -left-4 top-1/2 -translate-y-1/2 select-none pointer-events-none opacity-[0.035] font-semibold text-[6.875rem] sm:text-[10.625rem] lg:text-[13.125rem] leading-none text-[var(--menu-ink)] z-0 tracking-tight">
                FOOD<br>ZONE
            </div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                @php
                    $firstBestMenu = $bestMenu[0] ?? [
                        'name' => 'Nucomu Signature',
                        'display_title' => 'Nucomu<br>Signature',
                        'category_label' => 'Menu Pilihan',
                        'description' => 'Racikan pilihan terbaik dari dapur Nucomu Cafe.',
                        'image' => asset('images/nucomu-latte-hero.jpg'),
                        'price_formatted' => 'Rp 0',
                    ];
                @endphp
                
                <!-- 1. LEFT COLUMN: Editorial Display Typography & Menu Story (~4 cols) -->
                <div class="lg:col-span-4 flex flex-col justify-center text-left">
                    <span class="nucomu-sans text-[0.65625rem] uppercase tracking-[0.22em] font-semibold text-[var(--menu-muted)] block mb-2.5">
                        FOOD ZONE
                    </span>
                    <div class="flex items-center space-x-2 mb-2.5">
                        <span class="nucomu-sans text-[0.6875rem] uppercase tracking-[0.18em] font-semibold text-[var(--menu-ink)]">FEATURED</span>
                        <span class="material-symbols-outlined text-sm text-[var(--menu-muted)] font-light">restaurant</span>
                    </div>
                    <h3 id="best-hero-title" class="nucomu-serif-display text-4xl sm:text-5xl lg:text-[3.375rem] font-semibold text-[var(--menu-ink)] leading-[1.05] tracking-[-0.02em] transition-all duration-300">
                        {!! $firstBestMenu['display_title'] ?? e($firstBestMenu['name'] ?? '') !!}
                    </h3>

                    <div class="flex items-center space-x-3 my-4">
                        <span class="w-7 h-px bg-[var(--menu-ink)]"></span>
                        <span id="best-hero-category" class="nucomu-sans text-xs font-medium tracking-wide text-[var(--menu-charcoal)]">
                            {{ $firstBestMenu['category_label'] ?? 'Menu Pilihan' }}
                        </span>
                    </div>

                    <p id="best-hero-desc" class="nucomu-sans text-[0.8125rem] sm:text-sm text-[var(--menu-muted)] leading-relaxed max-w-sm transition-all duration-300 min-h-[3rem]">
                        {{ $firstBestMenu['description'] ?? '' }}
                    </p>

                    <div class="mt-8 flex items-center space-x-2 select-none opacity-60">
                        <span class="material-symbols-outlined text-sm text-[var(--menu-charcoal)]">verified</span>
                        <span class="nucomu-sans text-[0.59375rem] font-semibold tracking-[0.26em] uppercase text-[var(--menu-charcoal)]">NUCOMU</span>
                    </div>
                </div>

                <!-- 2. CENTER COLUMN: Prominent Circular Dish Plate, CTA Pill, and Slide Dots (~5 cols) -->
                <div class="lg:col-span-5 flex flex-col items-center justify-center my-4 lg:my-0">
                    <!-- Big Round Plate with Adaptive Editorial Frame -->
                    <div id="best-hero-dish-wrapper" class="relative w-64 h-64 sm:w-72 sm:h-72 md:w-80 md:h-80 rounded-full p-2.5 bg-[var(--menu-white)] shadow-[var(--menu-plate-shadow)] transition-all duration-500 ease-out border border-[var(--menu-border)] flex items-center justify-center">
                        <button type="button"
                                onclick="openCurrentBestMenuPhoto()"
                                aria-label="Lihat foto {{ $firstBestMenu['name'] }}"
                                title="Klik untuk melihat foto"
                                class="group relative w-full h-full rounded-full overflow-hidden cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)]">
                            <img id="best-hero-img" 
                                 src="{{ $firstBestMenu['image'] }}" 
                                 alt="{{ $firstBestMenu['name'] }}" 
                                 class="w-full h-full object-cover rounded-full shadow-inner transition-transform duration-500 ease-out group-hover:scale-[1.06]">
                        </button>
                    </div>

                    <!-- Primary Pill Order Button Underneath -->
                    <div class="mt-6 sm:-mt-5 relative z-20">
                        <button id="best-hero-order-btn" 
                                type="button" 
                                onclick="orderCurrentBestMenuItem()" 
                                aria-label="Pesan {{ $firstBestMenu['name'] }} ke Keranjang"
                                class="nucomu-sans group px-7 sm:px-8 py-2.5 rounded-full bg-[var(--menu-ink)] hover:bg-[var(--menu-charcoal)] text-[var(--menu-btn-text)] font-semibold text-xs sm:text-[13px] uppercase tracking-[0.12em] flex items-center space-x-2 shadow-[var(--menu-cta-shadow)] transition-all duration-200 hover:-translate-y-0.5 active:scale-95 cursor-pointer">
                            <span id="best-hero-order-default" class="inline-flex items-center space-x-2">
                                <span id="best-hero-price" class="font-bold tabular-nums">{{ $firstBestMenu['price_formatted'] }}</span>
                                <span class="font-semibold tracking-[0.14em]">ORDER</span>
                                <span class="material-symbols-outlined text-sm transition-transform duration-200 group-hover:translate-x-0.5">chevron_right</span>
                            </span>
                            <span id="best-hero-order-added" class="hidden inline-flex items-center space-x-1.5">
                                <span class="material-symbols-outlined text-sm">check</span>
                                <span class="font-semibold tracking-[0.1em]">Masuk Keranjang!</span>
                            </span>
                        </button>
                    </div>

                    <!-- Slide Dots Indicator -->
                    <div class="flex items-center space-x-2 mt-4 sm:mt-6" id="best-dots-container">
                        @foreach($bestMenu as $idx => $m)
                            <button type="button" 
                                    onclick="switchBestMenuItem({{ $idx }})" 
                                    class="min-h-[36px] min-w-[24px] inline-flex items-center justify-center px-0.5 cursor-pointer" 
                                    aria-label="Menu {{ $idx + 1 }}">
                                <span class="best-menu-dot {{ $idx === 0 ? 'w-5 h-1.5 bg-[var(--menu-ink)]' : 'w-1.5 h-1.5 bg-[var(--menu-dot-idle)] hover:opacity-80' }} rounded-full transition-all duration-300"></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- 3. RIGHT COLUMN: Interactive Vertical Stack of Pills on Desktop, Compact 2x2 Grid on Mobile -->
                <div class="lg:col-span-3 grid grid-cols-2 gap-2.5 lg:flex lg:flex-col lg:gap-0 lg:space-y-2.5 lg:-mr-14">
                    @foreach($bestMenu as $idx => $m)
                        <div onclick="switchBestMenuItem({{ $idx }})" 
                             class="best-menu-pill {{ $idx === 0 ? 'active bg-[var(--menu-ink)] text-[var(--menu-btn-text)] shadow-md' : 'bg-[var(--menu-white)] hover:bg-[var(--menu-surface-subtle)] text-[var(--menu-ink)] border border-[var(--menu-border)]' }} min-h-[52px] flex items-center justify-between p-2.5 sm:p-2.5 pl-3 sm:pl-4 rounded-2xl lg:rounded-l-full transition-all duration-300 cursor-pointer group lg:hover:-translate-x-1">
                            
                            <!-- Left: Thumbnail -->
                            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-full overflow-hidden p-0.5 bg-[var(--menu-white)] border border-[var(--menu-border)] shadow-sm shrink-0">
                                <img src="{{ $m['image'] }}" 
                                     alt="{{ $m['name'] }}" 
                                     class="w-full h-full object-cover rounded-full group-hover:scale-[1.06] transition-transform duration-300">
                            </div>

                            <!-- Right Info: Title & Price -->
                            <div class="flex-1 ml-2 sm:ml-3 mr-1 sm:mr-2 text-left min-w-0">
                                <span class="pill-title nucomu-sans text-xs font-bold uppercase tracking-wider block leading-tight truncate {{ $idx === 0 ? 'text-[var(--menu-btn-text)]' : 'text-[var(--menu-ink)]' }}">
                                    {{ $m['name'] }}
                                </span>
                                <span class="pill-price nucomu-sans text-xs sm:text-[13px] font-medium block mt-0.5 tabular-nums {{ $idx === 0 ? 'text-[var(--menu-btn-price)]' : 'text-[var(--menu-muted)]' }}">
                                    {{ $m['price_formatted'] }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>

    </div>

    <!-- Data Injection for Instant Reactive Switching -->
    <script>
        window.nucomuBestMenuItems = @json($bestMenu);
        window.currentBestMenuIndex = 0;
    </script>


    <!-- =========================================================================
         PART 1: EDITORIAL FOOD GALLERY — MENU NAVIGATION, CATEGORIES & FAVORITES
         ========================================================================= -->
    <style>
        #menu {
            --menu-ink: #191919;
            --menu-charcoal: #30302D;
            --menu-ivory: #FFFFFF;
            --menu-white: #FFFFFF;
            --menu-border: #E5E4E0;
            --menu-muted: #8A8A86;
            --menu-btn-text: #FFFFFF;
            --menu-btn-price: rgba(255, 255, 255, 0.78);
            --menu-surface-subtle: #F5F5F5;
            --menu-dot-idle: #D6D4CD;
            --menu-kicker-line: #D2D0CA;
            --menu-hover-border: rgba(25, 25, 25, 0.24);
            --menu-showcase-shadow: 0 14px 40px -14px rgba(25, 25, 25, 0.08);
            --menu-plate-shadow: 0 18px 44px -14px rgba(25, 25, 25, 0.16);
            --menu-cta-shadow: 0 10px 24px -6px rgba(25, 25, 25, 0.28);
            --menu-card-shadow: 0 2px 10px -2px rgba(25, 25, 25, 0.04), 0 12px 28px -10px rgba(25, 25, 25, 0.08);
            --menu-card-hover-shadow: 0 8px 18px -4px rgba(25, 25, 25, 0.06), 0 20px 36px -10px rgba(25, 25, 25, 0.12);
            --menu-card-open-shadow: 0 10px 22px -4px rgba(25, 25, 25, 0.07), 0 24px 44px -10px rgba(25, 25, 25, 0.14);
            --menu-avatar-shadow: 0 0 0 1px rgba(25, 25, 25, 0.06), 0 6px 16px rgba(25, 25, 25, 0.10), 0 12px 24px -6px rgba(25, 25, 25, 0.12);
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
        }
        [data-theme="dark"] #menu,
        .dark #menu {
            --menu-ink: #F5F5F5;
            --menu-charcoal: #D4D4D4;
            --menu-ivory: #0C0C0C;
            --menu-white: #161616;
            --menu-border: rgba(255, 255, 255, 0.14);
            --menu-muted: #A3A3A3;
            --menu-btn-text: #111111;
            --menu-btn-price: rgba(17, 17, 17, 0.72);
            --menu-surface-subtle: #202020;
            --menu-dot-idle: rgba(255, 255, 255, 0.24);
            --menu-kicker-line: rgba(255, 255, 255, 0.24);
            --menu-hover-border: rgba(255, 255, 255, 0.30);
            --menu-showcase-shadow: 0 18px 46px -14px rgba(0, 0, 0, 0.65);
            --menu-plate-shadow: 0 22px 50px -12px rgba(0, 0, 0, 0.75);
            --menu-cta-shadow: 0 12px 26px -6px rgba(0, 0, 0, 0.65);
            --menu-card-shadow: 0 2px 10px -2px rgba(0, 0, 0, 0.45), 0 12px 28px -10px rgba(0, 0, 0, 0.62);
            --menu-card-hover-shadow: 0 10px 22px -4px rgba(0, 0, 0, 0.55), 0 22px 40px -10px rgba(0, 0, 0, 0.72);
            --menu-card-open-shadow: 0 12px 26px -4px rgba(0, 0, 0, 0.60), 0 26px 48px -10px rgba(0, 0, 0, 0.78);
            --menu-avatar-shadow: 0 0 0 1px rgba(255, 255, 255, 0.08), 0 8px 20px rgba(0, 0, 0, 0.55), 0 14px 28px -6px rgba(0, 0, 0, 0.65);
        }
        #menu :focus-visible {
            outline: 2px solid var(--menu-ink);
            outline-offset: 3px;
        }
        #menu .nucomu-sans,
        #menu .font-body,
        #menu .font-manrope,
        #menu .option-group-title,
        #menu .radio-pill-label,
        #menu .menu-card-desc,
        #menu .btn-add-cart {
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
        }
        #menu .nucomu-serif-display,
        #menu .nucomu-best-title,
        #menu .nucomu-explore-display,
        #menu .nucomu-modal-title {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
        #menu .nucomu-best-title {
            font-size: clamp(1.75rem, 3vw, 2.375rem);
            font-weight: 600;
            line-height: 1.1;
            letter-spacing: 0.06em;
            color: var(--menu-ink);
        }

        /* Active BEST MENU Pill Contrast & Dot Override (Keeps nucomu.js switcher seamless) */
        #menu .best-menu-pill {
            background-color: var(--menu-white);
            border: 1px solid var(--menu-border);
            color: var(--menu-ink);
        }
        #menu .best-menu-pill:hover {
            border-color: var(--menu-hover-border);
        }
        #menu .best-menu-pill.active {
            background-color: var(--menu-ink) !important;
            border-color: var(--menu-ink) !important;
            color: var(--menu-btn-text) !important;
            box-shadow: var(--menu-cta-shadow) !important;
        }
        #menu .best-menu-pill.active .pill-title {
            color: var(--menu-btn-text) !important;
        }
        #menu .best-menu-pill.active .pill-price {
            color: var(--menu-btn-price) !important;
        }
        #menu .best-menu-dot.w-5 {
            background-color: var(--menu-ink) !important;
        }
        #menu #best-hero-order-btn.is-added {
            background-color: var(--menu-ink) !important;
            color: var(--menu-btn-text) !important;
            box-shadow: inset 0 0 0 2px var(--menu-border);
        }

        /* Editorial Food Gallery Heading: EXPLORE OUR / Menu */
        #menu .nucomu-explore-title {
            color: var(--menu-ink);
            margin-bottom: 0;
        }
        #menu .nucomu-explore-kicker {
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
            font-size: 0.6875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.28em;
            line-height: 1.2;
            color: var(--menu-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 0.25rem;
            padding-left: 0.28em;
        }
        #menu .nucomu-explore-kicker::before,
        #menu .nucomu-explore-kicker::after {
            content: '';
            width: 1.5rem;
            height: 1px;
            background-color: var(--menu-kicker-line);
        }
        #menu .nucomu-explore-display {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(2rem, 4.6vw, 3.5rem);
            font-weight: 600;
            font-style: italic;
            line-height: 1.04;
            letter-spacing: -0.02em;
            color: var(--menu-ink);
            display: block;
        }

        /* Modal Title */
        #menu .nucomu-modal-title {
            font-size: clamp(1.5rem, 2.2vw, 1.875rem);
            font-weight: 600;
            font-style: normal;
            line-height: 1.15;
            letter-spacing: -0.015em;
            color: var(--menu-ink);
        }

        #menu .nucomu-cat-scroll,
        .nucomu-pill-scroll {
            scrollbar-width: none;
            -ms-overflow-style: none;
            scroll-behavior: smooth;
        }
        #menu .nucomu-cat-scroll::-webkit-scrollbar,
        .nucomu-pill-scroll::-webkit-scrollbar {
            display: none;
        }
        .nucomu-pill-scroll-wrap {
            position: relative;
        }
        .nucomu-pill-scroll-wrap::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 1.75rem;
            background: linear-gradient(to left, var(--menu-ivory, #FFFFFF), rgba(255, 255, 255, 0));
            pointer-events: none;
            z-index: 2;
        }
        [data-theme="dark"] .nucomu-pill-scroll-wrap::after,
        .dark .nucomu-pill-scroll-wrap::after {
            background: linear-gradient(to left, #0C0C0C, rgba(12, 12, 12, 0));
        }
        @media (max-width: 767px) {
            #menu #recommendations-carousel-controls {
                display: none !important;
            }
        }
        #menu .cat-circle-img-wrap {
            background-color: var(--menu-white);
            border: 1px solid var(--menu-border);
            box-shadow: var(--menu-card-shadow);
        }
        #menu .cat-circle-label {
            position: relative;
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
            font-size: clamp(0.875rem, 1.05vw, 0.96875rem);
            font-weight: 500;
            line-height: 1.35;
            letter-spacing: -0.005em;
            color: var(--menu-charcoal);
            padding-bottom: 0.375rem;
        }
        #menu .cat-circle-label::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            width: 1.25rem;
            height: 1.5px;
            background-color: var(--menu-ink);
            transform: translateX(-50%) scaleX(0);
            transform-origin: center;
            opacity: 0;
            transition: transform 280ms cubic-bezier(0.16, 1, 0.3, 1), opacity 220ms ease;
        }
        #menu .cat-circle-btn.active-cat .cat-circle-img-wrap {
            border-color: var(--menu-ink) !important;
            box-shadow:
                0 0 0 2px var(--menu-ivory),
                0 0 0 3.5px var(--menu-ink),
                0 12px 24px -6px rgba(0, 0, 0, 0.22) !important;
        }
        #menu .cat-circle-btn.active-cat .cat-circle-label {
            color: var(--menu-ink) !important;
            font-weight: 700 !important;
        }
        #menu .cat-circle-btn.active-cat .cat-circle-label::after {
            transform: translateX(-50%) scaleX(1);
            opacity: 1;
        }

        /* Editorial Monochrome Carousel Controls (Placed cleanly ABOVE menu grid) */
        #menu .nucomu-menu-nav-arrow {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background-color: var(--menu-white);
            border: 1px solid var(--menu-border);
            color: var(--menu-ink);
            cursor: pointer;
            transition:
                background-color 180ms ease,
                border-color 180ms ease,
                color 180ms ease,
                transform 180ms ease,
                opacity 180ms ease;
        }
        #menu .nucomu-menu-nav-arrow:hover:not(:disabled) {
            background-color: var(--menu-ink);
            border-color: var(--menu-ink);
            color: var(--menu-btn-text);
        }
        #menu .nucomu-menu-nav-arrow:active:not(:disabled) {
            transform: scale(0.94);
        }
        #menu .nucomu-menu-nav-arrow:disabled {
            opacity: 0.35;
            cursor: not-allowed;
        }
        #menu .nucomu-menu-dots {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 2px;
        }
        #menu .nucomu-menu-dot {
            width: 18px;
            height: 24px;
            padding: 0;
            border: 0;
            border-radius: 9999px;
            background: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: width 220ms ease;
        }
        #menu .nucomu-menu-dot::before {
            content: '';
            display: block;
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background-color: var(--menu-dot-idle);
            transition: width 220ms cubic-bezier(0.22, 1, 0.36, 1), background-color 200ms ease;
        }
        #menu .nucomu-menu-dot:hover::before {
            background-color: var(--menu-charcoal);
        }
        #menu .nucomu-menu-dot.is-active {
            width: 26px;
        }
        #menu .nucomu-menu-dot.is-active::before {
            width: 18px;
            background-color: var(--menu-ink);
        }

        /* Paginated 2-Row Horizontal Slider Track */
        #menu #recommendations-viewport {
            overflow-x: clip;
            overflow-y: visible;
            touch-action: pan-y;
        }
        #menu #recommendations-columns-container {
            display: block;
            width: 100%;
        }
        #menu .menu-slide-track {
            display: flex;
            align-items: flex-start;
            gap: 24px;
            width: 100%;
            transition: transform 460ms cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }
        #menu .menu-page-slide {
            flex: 0 0 100%;
            width: 100%;
            min-width: 100%;
            box-sizing: border-box;
        }
        #menu .menu-page-slide.is-collapsed-page {
            height: 0 !important;
            min-height: 0 !important;
            overflow: hidden !important;
            visibility: hidden;
            pointer-events: none;
        }

        /* Editorial Monochrome 5-Column Grid & Elevated Card Surface */
        #menu .menu-columns-container {
            gap: 1rem;
        }
        @media (min-width: 640px) {
            #menu .menu-columns-container {
                gap: 1.5rem;
            }
        }
        @media (min-width: 1024px) {
            #menu .menu-columns-container {
                gap: 1.75rem;
            }
        }
        #menu .menu-column {
            gap: 5.75rem;
        }
        @media (min-width: 640px) {
            #menu .menu-column {
                gap: 6.75rem;
            }
        }
        #menu .menu-card {
            background-color: var(--menu-white);
            border: 1px solid var(--menu-border);
            border-radius: 1.25rem;
            box-shadow: var(--menu-card-shadow);
            padding: 3.125rem 0.875rem 1rem 0.875rem;
            transition:
                transform 280ms cubic-bezier(0.16, 1, 0.3, 1),
                border-color 280ms ease,
                box-shadow 280ms ease;
        }
        @media (min-width: 640px) {
            #menu .menu-card {
                border-radius: 1.5rem;
                padding: 3.875rem 1rem 1.125rem 1rem;
            }
        }
        @media (hover: hover) and (pointer: fine) {
            #menu .menu-card:not(.is-open):hover {
                transform: translateY(-3px);
                border-color: var(--menu-hover-border);
                box-shadow: var(--menu-card-hover-shadow);
            }
        }
        #menu .menu-card.is-open {
            border-color: var(--menu-hover-border) !important;
            box-shadow: var(--menu-card-open-shadow) !important;
        }
        #menu .menu-card-avatar {
            top: -2.625rem;
            width: 5.25rem;
            height: 5.25rem;
            border: 3px solid var(--menu-white);
            background-color: var(--menu-white);
            box-shadow: var(--menu-avatar-shadow);
        }
        @media (min-width: 640px) {
            #menu .menu-card-avatar {
                top: -3.625rem;
                width: 7.125rem;
                height: 7.125rem;
                border-width: 4px;
            }
        }
        #menu .menu-card-name {
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.28;
            letter-spacing: -0.01em;
            color: var(--menu-ink);
            min-height: 2.65rem;
            margin-bottom: 0.25rem;
        }
        #menu .menu-card-price-row {
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
            font-size: 0.96875rem;
            font-weight: 700;
            line-height: 1.3;
            color: var(--menu-ink);
            gap: 0.25rem;
            font-variant-numeric: tabular-nums lining-nums;
        }
        #menu .menu-card-price-row .font-editorial-num {
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
            font-size: 0.96875rem;
            font-weight: 700;
            line-height: 1.3;
            color: var(--menu-ink);
        }
        @media (min-width: 1024px) {
            #menu .menu-card-price-row,
            #menu .menu-card-price-row .font-editorial-num {
                font-size: 1.03125rem;
            }
        }
        #menu .menu-card-unit {
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
            font-size: 0.78125rem;
            font-weight: 400;
            line-height: 1.3;
            color: var(--menu-muted);
        }
        #menu .menu-card-divider {
            background-color: var(--menu-border);
        }
        #menu .option-group-title {
            color: var(--menu-ink);
            font-weight: 700;
            letter-spacing: 0.08em;
        }
        #menu .radio-pill-label {
            color: var(--menu-charcoal);
        }
        #menu .radio-pill-label:hover {
            color: var(--menu-ink);
        }
        #menu .radio-pill-label input[type="radio"] {
            accent-color: var(--menu-ink);
        }
        #menu .menu-card-desc {
            color: var(--menu-muted);
        }
        #menu .btn-add-cart {
            background-color: var(--menu-ink);
            color: var(--menu-btn-text);
            box-shadow: var(--menu-cta-shadow);
        }
        #menu .btn-add-cart:hover {
            background-color: var(--menu-charcoal);
            box-shadow: var(--menu-cta-shadow);
        }
        #menu .btn-add-cart.disabled {
            background-color: var(--menu-muted) !important;
        }

        /* Inline Collapsible Cara Pemesanan 3-Step Strip */
        #menu #cara-pemesanan-panel {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: 0;
            pointer-events: none;
            transition: grid-template-rows 280ms cubic-bezier(0.22, 1, 0.36, 1), opacity 220ms ease, margin-top 280ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        #menu #cara-pemesanan-panel.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 1.25rem;
            pointer-events: auto;
        }
        #menu #cara-pemesanan-panel > .cara-pemesanan-panel-inner {
            overflow: hidden;
            min-height: 0;
        }
        #menu #cara-pemesanan-trigger[aria-expanded="true"] .cara-arrow-icon {
            transform: rotate(90deg);
        }

        @media (prefers-reduced-motion: reduce) {
            #menu .menu-card,
            #menu .menu-card-avatar,
            #menu .cat-circle-btn,
            #menu .cat-circle-img-wrap img,
            #menu .cat-circle-label::after,
            #menu .menu-slide-track,
            #menu .nucomu-menu-dot,
            #menu .nucomu-menu-dot::before,
            #menu .best-menu-pill,
            #menu #cara-pemesanan-panel,
            #menu .cara-arrow-icon {
                transition: none !important;
                transform: none !important;
            }
            #menu .menu-slide-track {
                transition: none !important;
            }
            #menu .menu-card:hover .menu-card-avatar,
            #menu .menu-card.is-open .menu-card-avatar {
                transform: translateX(-50%) !important;
            }
        }
    </style>

    @php
        $guideDineIn = (bool) ($txSettings['order_mode_dine_in'] ?? true);
        $guideZendo = (bool) ($txSettings['order_mode_zendo_chat'] ?? ($txSettings['order_mode_zendo'] ?? false));
        $guideActive = (bool) ($txSettings['is_any_mode_active'] ?? ($guideDineIn || $guideZendo));
        $guideStep2Desc = match (true) {
            $guideDineIn && $guideZendo => 'Isi data & pilih Dine-In, Takeaway, atau Antar.',
            $guideZendo => 'Lengkapi alamat pengantaran Kurir Zendo.',
            default => 'Isi data & pilih Dine-In atau Takeaway.',
        };
        $guideStep3Desc = match (true) {
            $guideDineIn && $guideZendo => 'Tunjukkan QR slip ke kasir atau tunggu kurir.',
            $guideZendo => 'Konfirmasi pesanan & pantau pengantaran kurir.',
            default => 'Tunjukkan QR slip pesanan Anda di kasir.',
        };
    @endphp

    <div class="relative z-10 max-w-7xl xl:max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8">
        <!-- 1. Menu Navigation: Editorial Header (Desktop centered + Mobile compact left-aligned editorial) -->
        <div class="hidden md:flex text-center max-w-2xl mx-auto reveal-on-scroll flex-col items-center">
            <h2 class="nucomu-explore-title mx-auto flex flex-col items-center" aria-label="Explore Our Menu">
                <span class="nucomu-explore-kicker">Explore Our</span>
                <span class="nucomu-explore-display">Menu</span>
            </h2>
            <svg class="w-28 h-2.5 mt-1.5 text-[var(--menu-ink)] opacity-35" viewBox="0 0 120 10" fill="none" aria-hidden="true">
                <path d="M4 7.5C36 2 84 2 116 7.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"/>
            </svg>
        </div>

        <!-- MOBILE (< 768px): Editorial Top Header, Compact Search & Underline Category Tabs -->
        <div class="md:hidden pt-1 space-y-3">
            <!-- Harmonious Editorial Title (Full-width horizontal on mobile, count removed) -->
            <div class="w-full">
                <span class="nucomu-sans block text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8A8A86] dark:text-[var(--menu-muted)] mb-0.5">
                    Explore Our
                </span>
                <h2 class="nucomu-serif-display text-[32px] leading-[1.02] font-semibold tracking-[-0.02em] text-[#191919] dark:text-[var(--menu-ink)]">
                    Menu
                </h2>
            </div>

            <!-- Compact Search Bar (Clean Warm Ivory surface, subtle hairline border) -->
            <div class="relative flex items-center">
                <span class="pointer-events-none absolute left-3 text-[#8A8A86] dark:text-[var(--menu-muted)] flex items-center" aria-hidden="true">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7.5"/>
                        <path d="m20 20-3.5-3.5"/>
                    </svg>
                </span>
                <input type="search"
                       id="home-mobile-menu-search"
                       placeholder="Cari menu favoritmu..."
                       aria-label="Cari menu Nucomu"
                       oninput="window.updateHomeMobileMenuFilter({ query: this.value, resetPage: true })"
                       class="nucomu-sans w-full min-h-[44px] h-[44px] pl-9 pr-10 rounded-[10px] bg-[#F5F5F3] dark:bg-[var(--menu-surface-subtle)] border border-[#E5E4E0] dark:border-[var(--menu-border)] text-[16px] text-[#191919] dark:text-[var(--menu-ink)] placeholder:text-[#8A8A86] focus:outline-none focus:bg-[#FFFFFF] dark:focus:bg-[var(--menu-white)] focus:border-[#191919] dark:focus:border-[var(--menu-ink)] transition-colors">
                <button type="button"
                        id="home-mobile-search-clear"
                        onclick="window.clearHomeMobileSearch()"
                        aria-label="Hapus pencarian"
                        class="hidden absolute right-0.5 w-10 h-10 rounded-lg text-[#8A8A86] hover:text-[#191919] items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-base">close</span>
                </button>
            </div>

            <!-- Minimalist Editorial Underline Category Tabs (No Heavy Capsules) -->
            <div class="nucomu-pill-scroll-wrap -mx-4 border-b border-[#E5E4E0] dark:border-[var(--menu-border)]">
                <div id="home-mobile-cat-strip"
                     class="nucomu-pill-scroll flex flex-nowrap items-center gap-5 overflow-x-auto px-4 pr-8"
                     role="tablist"
                     aria-label="Filter Kategori Menu">
                    <button type="button"
                            role="tab"
                            aria-selected="true"
                            data-mobile-cat="all"
                            onclick="window.selectHomeMobileCategory('all', this)"
                            class="home-mobile-cat-pill is-active nucomu-sans min-h-[44px] px-0.5 border-b-2 border-[#191919] dark:border-[var(--menu-ink)] text-[#191919] dark:text-[var(--menu-ink)] text-[13px] font-semibold whitespace-nowrap shrink-0 cursor-pointer transition-colors">
                        Semua
                    </button>
                    @foreach($menuCategories as $cat)
                        <button type="button"
                                role="tab"
                                aria-selected="false"
                                data-mobile-cat="{{ $cat['id'] }}"
                                onclick="window.selectHomeMobileCategory('{{ $cat['id'] }}', this)"
                                class="home-mobile-cat-pill nucomu-sans min-h-[44px] px-0.5 border-b-2 border-transparent text-[#686868] dark:text-[var(--menu-muted)] text-[13px] font-medium whitespace-nowrap shrink-0 cursor-pointer transition-colors">
                            {{ $cat['name'] }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- DESKTOP & TABLET (>= 768px): Circular Category Navigation -->
        <div class="hidden md:block max-w-4xl mx-auto">
            <div class="nucomu-cat-scroll mt-8 flex flex-nowrap items-start justify-center overflow-visible gap-8 lg:gap-12 py-3 reveal-on-scroll"
                 role="tablist"
                 aria-label="Kategori Menu">
                @foreach($menuCategories as $cat)
                    <button type="button"
                            onclick="handleCircularCategoryClick('{{ $cat['id'] }}', this)"
                            class="cat-circle-btn group shrink-0 flex flex-col items-center cursor-pointer focus:outline-none rounded-2xl transition-transform duration-300 hover:-translate-y-1"
                            data-cat-id="{{ $cat['id'] }}">
                        <div class="cat-circle-img-wrap w-[5.625rem] h-[5.625rem] md:w-[6rem] md:h-[6rem] lg:w-[6.25rem] lg:h-[6.25rem] shrink-0 rounded-full overflow-hidden p-[0.25rem] bg-[var(--menu-white)] border border-[var(--menu-border)] transition-all duration-300">
                            <img src="{{ $cat['image'] }}"
                                 alt="{{ $cat['name'] }}"
                                 class="w-full h-full object-cover rounded-full group-hover:scale-[1.06] transition-transform duration-500 ease-out">
                        </div>
                        <span class="cat-circle-label nucomu-sans mt-3 text-center whitespace-nowrap group-hover:text-[var(--menu-ink)] transition-colors">
                            {{ $cat['name'] }}
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- 2. Top Checkout Guide & Slide Controls Bar (Shared trigger, Desktop carousel controls) -->
        <div class="w-full mt-3 md:mt-9 pb-2.5 md:pb-3.5 border-b border-[var(--menu-border)] flex items-center justify-between gap-3 sm:gap-4 reveal-on-scroll">
            <!-- Left: Checkout Guide Toggle Trigger -->
            <div class="flex items-center shrink-0">
                @if($guideActive)
                    <button type="button"
                            id="cara-pemesanan-trigger"
                            onclick="window.toggleCaraPemesananGuide(this)"
                            aria-controls="cara-pemesanan-panel"
                            aria-expanded="false"
                            class="nucomu-sans group shrink-0 min-h-[44px] inline-flex items-center gap-1.5 bg-transparent py-1 pr-2 pl-0 border-0 text-[13px] font-medium text-[var(--menu-charcoal)] hover:text-[var(--menu-ink)] transition-colors duration-200 cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-[var(--menu-muted)] group-hover:text-[var(--menu-ink)] transition-colors shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                        <span class="underline underline-offset-[4px] decoration-[var(--menu-border)] group-hover:decoration-[var(--menu-ink)]">Cara Pemesanan</span>
                        <svg class="cara-arrow-icon w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="m13 6 6 6-6 6"/>
                        </svg>
                    </button>
                @else
                    <span class="nucomu-sans min-h-[44px] inline-flex items-center text-[13px] font-medium text-[var(--menu-muted)] shrink-0">
                        Pemesanan langsung di kasir
                    </span>
                @endif
            </div>

            <!-- Mobile right count indicator removed -->

            <!-- Right (Desktop/Tablet >= 768px): Editorial Horizontal Pager Controls -->
            <div id="recommendations-carousel-controls"
                 class="hidden md:flex items-center gap-2.5 ml-auto shrink-0"
                 role="group"
                 aria-label="Navigasi halaman menu">
                <span id="rec-page-counter"
                      class="hidden sm:inline-block nucomu-sans text-[12px] font-medium text-[var(--menu-muted)] tabular-nums tracking-wide select-none">
                    01 / 01
                </span>

                <span class="hidden sm:inline-block w-px h-3.5 bg-[var(--menu-border)] mx-0.5" aria-hidden="true"></span>

                <button type="button"
                        id="rec-prev-btn"
                        onclick="if (typeof window.prevMenuPage === 'function') window.prevMenuPage();"
                        aria-label="Halaman menu sebelumnya"
                        class="nucomu-menu-nav-arrow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6"/>
                    </svg>
                </button>

                <div id="rec-page-dots"
                     class="nucomu-menu-dots"
                     role="group"
                     aria-label="Pilih halaman menu">
                </div>

                <button type="button"
                        id="rec-next-btn"
                        onclick="if (typeof window.nextMenuPage === 'function') window.nextMenuPage();"
                        aria-label="Halaman menu berikutnya"
                        class="nucomu-menu-nav-arrow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </button>
            </div>
        </div>

        @if($guideActive)
            <!-- Inline Minimalist 3-Step Guide Strip (Hidden Until Toggled) -->
            <div id="cara-pemesanan-panel"
                 role="region"
                 aria-label="Cara Pemesanan"
                 aria-hidden="true"
                 inert>
                <div class="cara-pemesanan-panel-inner">
                    <div class="pb-1.5">
                        <div class="w-full rounded-2xl bg-[var(--menu-white)] border border-[var(--menu-border)] shadow-[var(--menu-card-shadow)] overflow-hidden text-left">
                            <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-[var(--menu-border)]">
                                <div class="flex items-center gap-3.5 px-5 py-4 sm:px-6 sm:py-[18px]">
                                    <span class="w-9 h-9 rounded-full bg-[var(--menu-surface-subtle)] border border-[var(--menu-border)] text-[var(--menu-charcoal)] flex items-center justify-center shrink-0" aria-hidden="true">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path d="M12 8v8"/>
                                            <path d="M8 12h8"/>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="nucomu-sans text-[13.5px] font-semibold text-[var(--menu-ink)] leading-snug">
                                            01 &middot; Pilih Menu &amp; Varian
                                        </p>
                                        <p class="nucomu-sans text-[12px] text-[var(--menu-muted)] leading-snug mt-0.5">
                                            Ketuk kartu sajian lalu tambah ke keranjang.
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3.5 px-5 py-4 sm:px-6 sm:py-[18px]">
                                    <span class="w-9 h-9 rounded-full bg-[var(--menu-surface-subtle)] border border-[var(--menu-border)] text-[var(--menu-charcoal)] flex items-center justify-center shrink-0" aria-hidden="true">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                                            <path d="M3 6h18"/>
                                            <path d="M16 10a4 4 0 0 1-8 0"/>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="nucomu-sans text-[13.5px] font-semibold text-[var(--menu-ink)] leading-snug">
                                            02 &middot; Checkout di Keranjang
                                        </p>
                                        <p class="nucomu-sans text-[12px] text-[var(--menu-muted)] leading-snug mt-0.5">
                                            {{ $guideStep2Desc }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3.5 px-5 py-4 sm:px-6 sm:py-[18px]">
                                    <span class="w-9 h-9 rounded-full bg-[var(--menu-surface-subtle)] border border-[var(--menu-border)] text-[var(--menu-charcoal)] flex items-center justify-center shrink-0" aria-hidden="true">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                                            <path d="M14 14h3v3"/>
                                            <path d="M21 14v3h-3"/>
                                            <path d="M14 21h3"/>
                                            <path d="M21 21v-1"/>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="nucomu-sans text-[13.5px] font-semibold text-[var(--menu-ink)] leading-snug">
                                            03 &middot; Konfirmasi &amp; Bayar
                                        </p>
                                        <p class="nucomu-sans text-[12px] text-[var(--menu-muted)] leading-snug mt-0.5">
                                            {{ $guideStep3Desc }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                (function () {
                    const syncGuideState = function (isOpen, triggerEl) {
                        const panel = document.getElementById('cara-pemesanan-panel');
                        const trigger = triggerEl || document.getElementById('cara-pemesanan-trigger');
                        if (!panel) {
                            return;
                        }
                        panel.classList.toggle('is-open', isOpen);
                        panel.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
                        panel.inert = !isOpen;
                        if (trigger) {
                            trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                        }
                    };

                    window.toggleCaraPemesananGuide = function (triggerEl) {
                        const panel = document.getElementById('cara-pemesanan-panel');
                        if (!panel) {
                            return;
                        }
                        syncGuideState(!panel.classList.contains('is-open'), triggerEl);
                    };

                    window.closeCaraPemesananGuide = function () {
                        const panel = document.getElementById('cara-pemesanan-panel');
                        if (!panel || !panel.classList.contains('is-open')) {
                            return;
                        }
                        syncGuideState(false);
                    };

                    document.addEventListener('keydown', function (event) {
                        if (event.key === 'Escape') {
                            window.closeCaraPemesananGuide();
                        }
                    });
                })();
            </script>
        @endif

        <!-- 10 Menu Cards N-Column Layout (5 Kolom Desktop, 3 Kolom Tablet, 2 Kolom Mobile) -->
        <div id="recommendations-cards-pool" style="display: none;" aria-hidden="true">
            @foreach($recommendations as $index => $item)
                @php
                    $itemSlug = \Illuminate\Support\Str::slug($item['id'] ?? $item['name']);
                    $cat = $item['category'] ?? 'coffee';
                    $unit = $item['unit'] ?? match(strtolower($cat)) {
                        'coffee', 'kopi', 'non-coffee', 'non-kopi', 'beverages' => '/cup',
                        'dessert' => '/slice',
                        'snack', 'snacks', 'makanan', 'meals' => '/porsi',
                        default => '/porsi'
                    };
                    $hasOptions = !empty($item['options']);
                    $opt1 = $hasOptions ? ($item['options'][0] ?? null) : null;
                    $opt2 = $hasOptions ? ($item['options'][1] ?? null) : null;
                    $optionPriceLookup = [];
                    foreach (($item['option_groups'] ?? []) as $og) {
                        foreach (($og['choices'] ?? []) as $ch) {
                            $optionPriceLookup[$ch['name']] = (int) ($ch['price'] ?? 0);
                        }
                    }
                    $isAvailable = $item['is_available'] ?? true;
                @endphp
                <div class="menu-card-wrapper rec-card" 
                     data-index="{{ $index }}"
                     data-category="{{ $item['filter_categories'] ?? $item['category'] ?? '' }}"
                     data-id="{{ $item['id'] ?? $itemSlug }}"
                     data-name="{{ $item['name'] }}"
                     data-price="{{ $item['price'] }}"
                     @if(isset($item['stock'])) data-stock="{{ (int) $item['stock'] }}" @endif>
                    
                    <article class="menu-card {{ !$isAvailable ? 'opacity-65 grayscale-[30%]' : '' }}"
                             data-card-id="rec-{{ $itemSlug }}-{{ $index }}"
                             data-id="{{ $item['id'] ?? $itemSlug }}"
                             data-name="{{ $item['name'] }}"
                             data-price="{{ $item['price'] }}"
                             @if(isset($item['stock'])) data-stock="{{ (int) $item['stock'] }}" @endif>
                        
                        <!-- Foto Bulat Menembus Tepi Atas Kartu (Klik untuk melihat foto menu) -->
                        <button type="button"
                                class="menu-card-avatar"
                                onclick="openMenuPhotoPreview(this)"
                                aria-label="Lihat foto {{ $item['name'] }}"
                                title="Klik untuk melihat foto">
                            <img src="{{ $item['image'] }}" 
                                 alt="{{ $item['name'] }}" 
                                 loading="lazy" 
                                 width="130" 
                                 height="130"
                                 class="w-full h-full object-cover">
                            @if(!$isAvailable)
                                <span class="absolute inset-0 bg-black/60 text-white font-bold text-[10px] uppercase tracking-wider flex items-center justify-center">
                                    Habis
                                </span>
                            @endif
                        </button>

                        <!-- Header Trigger: Klik bagian nama & harga kartu untuk buka/tutup detail menu -->
                        <button type="button" 
                                class="menu-card-header-btn" 
                                onclick="toggleMenuCard(this.closest('.menu-card'))"
                                aria-expanded="false"
                                aria-controls="drawer-rec-{{ $itemSlug }}-{{ $index }}"
                                title="Klik untuk membuka detail menu {{ $item['name'] }}">

                            <!-- Judul Menu Serif -->
                            <h4 class="menu-card-name" title="{{ $item['name'] }}">
                                {{ $item['name'] }}
                            </h4>

                            <!-- Baris Harga & Satuan (font-variant-numeric: lining-nums) -->
                            <div class="menu-card-price-row">
                                <span class="font-editorial-num">{{ $item['price_formatted'] }}</span>
                                <span class="menu-card-unit">{{ $unit }}</span>
                            </div>
                        </button>

                        <!-- Drawer yang Mengintip Saat Hover (18px) dan Terbuka Penuh Saat Klik -->
                        <div id="drawer-rec-{{ $itemSlug }}-{{ $index }}" 
                             class="menu-card-drawer" 
                             onclick="event.stopPropagation()">
                            
                            <!-- Garis Pemisah Tipis (Mengintip saat Hover) -->
                            <div class="menu-card-divider"></div>

                            <!-- Isi Menu (Opsi Varian / Deskripsi Singkat + Tombol Add to Cart) -->
                            <div class="menu-card-drawer-content">
                                @if($hasOptions)
                                    <div class="options-columns mb-3">
                                        @if($opt1)
                                        <div>
                                            <span class="option-group-title">{{ $opt1['title'] }}</span>
                                            <div class="space-y-0.5">
                                                @foreach($opt1['choices'] as $cIdx => $choice)
                                                    <label class="radio-pill-label">
                                                        <input type="radio" 
                                                               name="opt1_rec_{{ $itemSlug }}_{{ $index }}" 
                                                               value="{{ $choice }}" 
                                                               data-option-price="{{ $optionPriceLookup[$choice] ?? 0 }}"
                                                               {{ $cIdx === 0 ? 'checked' : '' }}>
                                                        <span class="truncate">{{ $choice }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif

                                        @if($opt2)
                                        <div>
                                            <span class="option-group-title">{{ $opt2['title'] }}</span>
                                            <div class="space-y-0.5">
                                                @foreach($opt2['choices'] as $cIdx => $choice)
                                                    <label class="radio-pill-label">
                                                        <input type="radio" 
                                                               name="opt2_rec_{{ $itemSlug }}_{{ $index }}" 
                                                               value="{{ $choice }}" 
                                                               data-option-price="{{ $optionPriceLookup[$choice] ?? 0 }}"
                                                               {{ $cIdx === 0 ? 'checked' : '' }}>
                                                        <span class="truncate">{{ $choice }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                @else
                                    <!-- Menu Tanpa Varian: Deskripsi singkat maks 2 baris -->
                                    <p class="menu-card-desc">
                                        {{ $item['short_info'] ?? 'Sajian autentik barista pilihan Nucomu Cafe.' }}
                                    </p>
                                @endif

                                @if($txSettings['is_any_mode_active'] ?? true)
                                    @if($isAvailable)
                                        <button type="button" 
                                                onclick="submitMenuCardOrder(this.closest('.menu-card'), '{{ addslashes($item['name']) }}', '{{ $item['price_formatted'] }}')"
                                                class="btn-add-cart"
                                                aria-label="Tambah {{ $item['name'] }} ke Keranjang">
                                            <span class="material-symbols-outlined text-sm">shopping_cart</span>
                                            <span>+ Add to Cart</span>
                                        </button>
                                    @else
                                        <button type="button" disabled class="btn-add-cart disabled">
                                            <span>Menu Habis</span>
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>

                    </article>
                </div>
            @endforeach
        </div>

        <!-- MOBILE (< 768px): Editorial Independent 2-Column Masonry Cards + Working Pagination -->
        <div class="md:hidden mt-4">
            <div id="home-mobile-cards-pool" class="hidden" aria-hidden="true"></div>
            <div id="home-mobile-menu-list" class="nucomu-mobile-card-grid flex items-start gap-3">
                <div id="home-mobile-col-left" data-mobile-col="left" class="nucomu-mobile-col flex-1 min-w-0 flex flex-col gap-4">
                    @foreach($recommendations as $index => $item)
                        @if($index % 2 === 0)
                            @include('menu.partials.mobile-menu-card', [
                                'item' => $item,
                                'index' => $index,
                                'contextPrefix' => 'rec',
                                'txSettings' => $txSettings,
                            ])
                        @endif
                    @endforeach
                </div>
                <div id="home-mobile-col-right" data-mobile-col="right" class="nucomu-mobile-col flex-1 min-w-0 flex flex-col gap-4">
                    @foreach($recommendations as $index => $item)
                        @if($index % 2 === 1)
                            @include('menu.partials.mobile-menu-card', [
                                'item' => $item,
                                'index' => $index,
                                'contextPrefix' => 'rec',
                                'txSettings' => $txSettings,
                            ])
                        @endif
                    @endforeach
                </div>
            </div>

            <div id="home-mobile-menu-empty" class="hidden text-center py-8 px-4 rounded-2xl bg-[#FAFAF9] dark:bg-[var(--menu-white)] border border-[#E5E4E0] dark:border-[var(--menu-border)] mt-3">
                <p class="nucomu-serif-display text-xl font-semibold text-[#191919] dark:text-[var(--menu-ink)]">Menu Tidak Ditemukan</p>
                <p class="nucomu-sans text-xs text-[#8A8A86] dark:text-[var(--menu-muted)] mt-1">Coba kata kunci lain atau pilih kategori berbeda.</p>
                <button type="button"
                        onclick="window.resetHomeMobileFilters()"
                        class="nucomu-sans mt-3.5 min-h-[44px] px-4 rounded-full bg-[#191919] dark:bg-[var(--menu-ink)] text-[#FFFFFF] dark:text-[var(--menu-btn-text)] text-xs font-semibold cursor-pointer">
                    Tampilkan Semua Menu
                </button>
            </div>

            <!-- Mobile Unclipped Pagination Controls (44x44px touch targets) -->
            <div id="home-mobile-pagination"
                 class="mt-6 pt-3.5 border-t border-[#E5E4E0] dark:border-[var(--menu-border)] flex items-center justify-between gap-2"
                 role="group"
                 aria-label="Navigasi halaman menu">
                <button type="button"
                        id="home-mobile-prev-btn"
                        onclick="window.stepHomeMobilePage(-1)"
                        aria-label="Halaman menu sebelumnya"
                        class="w-11 h-11 rounded-full bg-[#FFFFFF] dark:bg-[var(--menu-white)] border border-[#E5E4E0] dark:border-[var(--menu-border)] text-[#191919] dark:text-[var(--menu-ink)] inline-flex items-center justify-center shrink-0 disabled:opacity-35 disabled:cursor-not-allowed active:scale-95 transition-all cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                </button>

                <div class="flex flex-col items-center justify-center min-w-0">
                    <span id="home-mobile-page-counter" class="nucomu-sans text-xs font-semibold text-[#30302D] dark:text-[var(--menu-charcoal)] tabular-nums">
                        Halaman 01 / 01
                    </span>
                </div>

                <button type="button"
                        id="home-mobile-next-btn"
                        onclick="window.stepHomeMobilePage(1)"
                        aria-label="Halaman menu berikutnya"
                        class="w-11 h-11 rounded-full bg-[#FFFFFF] dark:bg-[var(--menu-white)] border border-[#E5E4E0] dark:border-[var(--menu-border)] text-[#191919] dark:text-[var(--menu-ink)] inline-flex items-center justify-center shrink-0 disabled:opacity-35 disabled:cursor-not-allowed active:scale-95 transition-all cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>

            <script>
                (function () {
                    const MOBILE_PAGE_SIZE = 6;
                    const state = {
                        category: 'all',
                        query: '',
                        page: 0
                    };

                    const list = document.getElementById('home-mobile-menu-list');
                    const pool = document.getElementById('home-mobile-cards-pool');
                    const colLeft = document.getElementById('home-mobile-col-left');
                    const colRight = document.getElementById('home-mobile-col-right');
                    const allCards = list
                        ? Array.from(list.querySelectorAll('.nucomu-mobile-card-slot')).sort(
                            (a, b) => (parseInt(a.dataset.index || '0', 10) || 0) - (parseInt(b.dataset.index || '0', 10) || 0)
                        )
                        : [];

                    const closeSlotCardIfOpen = function (slotEl) {
                        const openInner = slotEl?.querySelector('.menu-card.is-open');
                        if (openInner && typeof window.closeMenuCard === 'function') {
                            window.closeMenuCard(openInner);
                        }
                    };

                    const renderHomeMobileMenuList = function () {
                        if (!list || !colLeft || !colRight) return;

                        const cards = allCards;
                        const emptyEl = document.getElementById('home-mobile-menu-empty');
                        const paginationEl = document.getElementById('home-mobile-pagination');
                        const prevBtn = document.getElementById('home-mobile-prev-btn');
                        const nextBtn = document.getElementById('home-mobile-next-btn');
                        const counterEl = document.getElementById('home-mobile-page-counter');
                        const countBadge = document.getElementById('home-mobile-menu-count');
                        const countSubBadge = document.getElementById('home-mobile-menu-count-sub');

                        const normalizedQuery = state.query.trim().toLowerCase();
                        const matched = [];
                        const hasSnacksCard = cards.some((c) => ((c.dataset.category || '').toLowerCase().split(/\s+/)).includes('snacks'));

                        cards.forEach((card) => {
                            const cats = (card.dataset.category || '').toLowerCase().split(/\s+/);
                            const searchHaystack = (card.dataset.search || '').toLowerCase();
                            const catMatches = state.category === 'all'
                                || cats.includes(state.category)
                                || (state.category === 'snacks' && !hasSnacksCard && cats.includes('meals'));
                            const queryMatches = !normalizedQuery || searchHaystack.includes(normalizedQuery);

                            if (catMatches && queryMatches) {
                                matched.push(card);
                            } else {
                                card.style.display = 'none';
                                closeSlotCardIfOpen(card);
                                if (pool) pool.appendChild(card);
                            }
                        });

                        const countLabel = `${matched.length} Sajian`;
                        if (countBadge) {
                            countBadge.textContent = countLabel;
                        }
                        if (countSubBadge) {
                            countSubBadge.textContent = countLabel;
                        }

                        if (matched.length === 0) {
                            if (emptyEl) emptyEl.classList.remove('hidden');
                            if (paginationEl) paginationEl.classList.add('hidden');
                            return;
                        }

                        if (emptyEl) emptyEl.classList.add('hidden');

                        const totalPages = Math.max(1, Math.ceil(matched.length / MOBILE_PAGE_SIZE));
                        if (state.page >= totalPages) state.page = totalPages - 1;
                        if (state.page < 0) state.page = 0;

                        const startIdx = state.page * MOBILE_PAGE_SIZE;
                        const endIdx = startIdx + MOBILE_PAGE_SIZE;

                        let visibleOrder = 0;
                        matched.forEach((card, idx) => {
                            const visible = (idx >= startIdx && idx < endIdx);
                            if (visible) {
                                card.style.display = 'block';
                                const targetCol = (visibleOrder % 2 === 0) ? colLeft : colRight;
                                if (card.parentElement !== targetCol || targetCol.children[Math.floor(visibleOrder / 2)] !== card) {
                                    targetCol.appendChild(card);
                                }
                                visibleOrder++;
                            } else {
                                card.style.display = 'none';
                                closeSlotCardIfOpen(card);
                                if (pool) pool.appendChild(card);
                            }
                        });

                        if (paginationEl) {
                            if (totalPages <= 1) {
                                paginationEl.classList.add('hidden');
                            } else {
                                paginationEl.classList.remove('hidden');
                                paginationEl.classList.add('flex');
                            }
                        }
                        if (prevBtn) prevBtn.disabled = state.page <= 0;
                        if (nextBtn) nextBtn.disabled = state.page >= totalPages - 1;
                        if (counterEl) {
                            counterEl.textContent = `Halaman ${String(state.page + 1).padStart(2, '0')} / ${String(totalPages).padStart(2, '0')}`;
                        }
                    };

                    window.updateHomeMobileMenuFilter = function (opts = {}) {
                        if (typeof opts.category === 'string') state.category = opts.category;
                        if (typeof opts.query === 'string') {
                            state.query = opts.query;
                            const clearBtn = document.getElementById('home-mobile-search-clear');
                            if (clearBtn) {
                                clearBtn.classList.toggle('hidden', state.query.trim().length === 0);
                                clearBtn.classList.toggle('inline-flex', state.query.trim().length > 0);
                            }
                        }
                        if (opts.resetPage) state.page = 0;
                        renderHomeMobileMenuList();
                    };

                    window.selectHomeMobileCategory = function (catId, btnEl) {
                        const normalized = (catId || 'all').toLowerCase();
                        document.querySelectorAll('#home-mobile-cat-strip .home-mobile-cat-pill').forEach((pill) => {
                            const active = pill.getAttribute('data-mobile-cat') === normalized;
                            pill.classList.toggle('is-active', active);
                            pill.setAttribute('aria-selected', active ? 'true' : 'false');
                            if (active) {
                                pill.className = 'home-mobile-cat-pill is-active nucomu-sans min-h-[44px] px-0.5 border-b-2 border-[#191919] dark:border-[var(--menu-ink)] text-[#191919] dark:text-[var(--menu-ink)] text-[13px] font-semibold whitespace-nowrap shrink-0 cursor-pointer transition-colors';
                            } else {
                                pill.className = 'home-mobile-cat-pill nucomu-sans min-h-[44px] px-0.5 border-b-2 border-transparent text-[#686868] dark:text-[var(--menu-muted)] text-[13px] font-medium whitespace-nowrap shrink-0 cursor-pointer transition-colors';
                            }
                        });
                        if (btnEl && typeof btnEl.scrollIntoView === 'function') {
                            btnEl.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                        }
                        window.updateHomeMobileMenuFilter({ category: normalized, resetPage: true });
                    };

                    window.clearHomeMobileSearch = function () {
                        const input = document.getElementById('home-mobile-menu-search');
                        if (input) {
                            input.value = '';
                            input.focus();
                        }
                        window.updateHomeMobileMenuFilter({ query: '', resetPage: true });
                    };

                    window.resetHomeMobileFilters = function () {
                        const input = document.getElementById('home-mobile-menu-search');
                        if (input) input.value = '';
                        const clearBtn = document.getElementById('home-mobile-search-clear');
                        if (clearBtn) {
                            clearBtn.classList.add('hidden');
                            clearBtn.classList.remove('inline-flex');
                        }
                        const allBtn = document.querySelector('#home-mobile-cat-strip .home-mobile-cat-pill[data-mobile-cat="all"]');
                        window.selectHomeMobileCategory('all', allBtn);
                    };

                    window.stepHomeMobilePage = function (delta) {
                        state.page += delta;
                        renderHomeMobileMenuList();
                        const anchor = document.getElementById('home-mobile-cat-strip') || document.getElementById('menu');
                        if (anchor && typeof anchor.scrollIntoView === 'function') {
                            anchor.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }
                    };

                    renderHomeMobileMenuList();
                })();
            </script>
        </div>

        <!-- DESKTOP & TABLET (>= 768px): Dynamic 2-Row Paginated Horizontal Carousel Viewport -->
        <div id="recommendations-viewport" class="hidden md:block relative w-full overflow-x-clip">
            <div id="recommendations-columns-container" class="mt-2 sm:mt-3 pt-14 sm:pt-16 pb-4 sm:pb-6 transition-opacity duration-200">
                <!-- Distributed into paginated 2-row horizontal slides by script -->
            </div>
        </div>

        <!-- Inline Distribution Trigger -->
        <script>
            if (typeof window.distributeMenuCards === 'function') {
                window.distributeMenuCards('recommendations-cards-pool', 'recommendations-columns-container');
            } else {
                document.addEventListener('DOMContentLoaded', function() {
                    if (typeof window.distributeMenuCards === 'function') {
                        window.distributeMenuCards('recommendations-cards-pool', 'recommendations-columns-container');
                    }
                });
            }
        </script>

        <!-- Empty State Fallback (Desktop/Tablet) -->
        <div id="recommendations-empty-state" class="hidden text-center py-12 bg-[var(--menu-white)] rounded-2xl border border-[var(--menu-border)] mt-6 mb-8 p-8 shadow-[var(--menu-card-shadow)]">
            <span class="material-symbols-outlined text-[var(--menu-muted)] text-4xl mb-2">restaurant_menu</span>
            <p class="nucomu-serif-display text-2xl font-semibold text-[var(--menu-ink)]">Sajian Sedang Disiapkan</p>
            <p class="nucomu-sans text-[13px] text-[var(--menu-muted)] mt-1">Daftar sajian untuk kategori ini sedang diperbarui bersama barista kami.</p>
        </div>
    </div>
</section>
