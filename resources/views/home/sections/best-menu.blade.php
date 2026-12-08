<!-- SECTION 3: MENU SHOWCASE (EDITORIAL FOOD GALLERY, CATEGORIES & BEST MENU) -->
<section id="menu" class="pt-16 sm:pt-20 lg:pt-24 pb-12 sm:pb-16 lg:pb-20 bg-[#FFFFFF] dark:bg-[var(--bg-page)] border-t border-b border-[var(--border)] relative overflow-x-clip">

    <!-- =========================================================================
         PART 0: BEST MENU INTERACTIVE SHOWCASE (EDITORIAL MONOCHROME — LIGHT & DARK)
         ========================================================================= -->
    <div class="relative z-10 max-w-7xl xl:max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 mb-12 sm:mb-14 lg:mb-16">
        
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
                        'stock' => 25,
                    ];
                    $firstBestStock = isset($firstBestMenu['stock']) ? max(0, (int) $firstBestMenu['stock']) : 25;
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
                    <div class="mt-6 sm:-mt-5 relative z-20 flex flex-col items-center gap-2">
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
                        <span id="best-hero-stock-badge"
                              class="{{ ($firstBestStock > 0 && $firstBestStock <= 5) ? '' : 'hidden' }} nucomu-sans inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800/70">
                            <span class="material-symbols-outlined text-[13px]" aria-hidden="true">inventory_2</span>
                            <span id="best-hero-stock-text">Stok tinggal {{ $firstBestStock }}</span>
                        </span>
                    </div>

                    <!-- Slide Dots Indicator -->
                    <div class="flex items-center space-x-1.5 mt-4 sm:mt-6" id="best-dots-container">
                        @foreach($bestMenu as $idx => $m)
                            <button type="button" 
                                    onclick="switchBestMenuItem({{ $idx }})" 
                                    class="best-menu-dot {{ $idx === 0 ? 'w-5 h-1.5 bg-[var(--menu-ink)]' : 'w-1.5 h-1.5 bg-[var(--menu-dot-idle)] hover:opacity-80' }} rounded-full transition-all duration-300" 
                                    aria-label="Menu {{ $idx + 1 }}">
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- 3. RIGHT COLUMN: Interactive Vertical Stack of Pills on Desktop, Compact 2x2 Grid on Mobile -->
                <div class="lg:col-span-3 grid grid-cols-2 gap-2.5 lg:flex lg:flex-col lg:gap-0 lg:space-y-2.5 lg:-mr-14">
                    @foreach($bestMenu as $idx => $m)
                        <div onclick="switchBestMenuItem({{ $idx }})" 
                             class="best-menu-pill {{ $idx === 0 ? 'active bg-[var(--menu-ink)] text-[var(--menu-btn-text)] shadow-md' : 'bg-[var(--menu-white)] hover:bg-[var(--menu-surface-subtle)] text-[var(--menu-ink)] border border-[var(--menu-border)]' }} flex items-center justify-between p-2 sm:p-2.5 pl-2.5 sm:pl-4 rounded-2xl lg:rounded-l-full transition-all duration-300 cursor-pointer group hover:-translate-x-1">
                            
                            <!-- Left: Thumbnail -->
                            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-full overflow-hidden p-0.5 bg-[var(--menu-white)] border border-[var(--menu-border)] shadow-2xs shrink-0">
                                <img src="{{ $m['image'] }}" 
                                     alt="{{ $m['name'] }}" 
                                     class="w-full h-full object-cover rounded-full group-hover:scale-[1.06] transition-transform duration-300">
                            </div>

                            <!-- Right Info: Title & Price -->
                            <div class="flex-1 ml-2 sm:ml-3 mr-1 sm:mr-2 text-left min-w-0">
                                <span class="pill-title nucomu-sans text-[10px] sm:text-xs font-bold uppercase tracking-wider block leading-tight truncate {{ $idx === 0 ? 'text-[var(--menu-btn-text)]' : 'text-[var(--menu-ink)]' }}">
                                    {{ $m['name'] }}
                                </span>
                                <span class="pill-price nucomu-sans text-[11px] sm:text-[13px] font-medium block mt-0.5 tabular-nums {{ $idx === 0 ? 'text-[var(--menu-btn-price)]' : 'text-[var(--menu-muted)]' }}">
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
            background-color: #15803d !important;
            color: #ffffff !important;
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
            font-size: clamp(2.625rem, 4.6vw, 3.5rem);
            font-weight: 600;
            font-style: italic;
            line-height: 1.02;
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

        /* Circular Category Navigation */
        #menu .nucomu-cat-scroll {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        #menu .nucomu-cat-scroll::-webkit-scrollbar {
            display: none;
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
            width: 2.125rem;
            height: 2.125rem;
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
        <!-- 1. Menu Navigation: Editorial Food Gallery -->
        <div class="text-center max-w-2xl mx-auto reveal-on-scroll flex flex-col items-center">
            <h2 class="nucomu-explore-title mx-auto flex flex-col items-center" aria-label="Explore Our Menu">
                <span class="nucomu-explore-kicker">Explore Our</span> <span class="nucomu-explore-display">Menu</span>
            </h2>
            <svg class="w-24 sm:w-28 h-2.5 mt-1.5 text-[var(--menu-ink)] opacity-35" viewBox="0 0 120 10" fill="none" aria-hidden="true">
                <path d="M4 7.5C36 2 84 2 116 7.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="max-w-4xl mx-auto">
            <div class="nucomu-cat-scroll mt-6 sm:mt-8 flex flex-nowrap items-start justify-start sm:justify-center overflow-x-auto sm:overflow-visible gap-5 sm:gap-8 md:gap-10 lg:gap-12 -mx-4 px-4 sm:mx-0 sm:px-0 py-3 reveal-on-scroll"
                 role="tablist"
                 aria-label="Kategori Menu">
                @foreach($menuCategories as $cat)
                    <button type="button"
                            onclick="handleCircularCategoryClick('{{ $cat['id'] }}', this)"
                            class="cat-circle-btn group shrink-0 flex flex-col items-center cursor-pointer focus:outline-none rounded-2xl transition-transform duration-300 hover:-translate-y-1"
                            data-cat-id="{{ $cat['id'] }}">
                        <div class="cat-circle-img-wrap w-[4.875rem] h-[4.875rem] sm:w-[5.625rem] sm:h-[5.625rem] md:w-[6rem] md:h-[6rem] lg:w-[6.25rem] lg:h-[6.25rem] shrink-0 rounded-full overflow-hidden p-[0.25rem] bg-[var(--menu-white)] border border-[var(--menu-border)] transition-all duration-300">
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

        <!-- 2. Top Checkout Guide & Slide Controls Bar (Above Menu Cards) -->
        <div class="w-full mt-7 sm:mt-9 pb-3.5 border-b border-[var(--menu-border)] flex items-center justify-between gap-3 sm:gap-4 reveal-on-scroll">
            <!-- Left: Checkout Guide Toggle Trigger -->
            <div class="flex items-center shrink-0">
                @if($guideActive)
                    <button type="button"
                            id="cara-pemesanan-trigger"
                            onclick="window.toggleCaraPemesananGuide(this)"
                            aria-controls="cara-pemesanan-panel"
                            aria-expanded="false"
                            class="nucomu-sans group shrink-0 inline-flex items-center gap-1.5 bg-transparent p-0 border-0 text-[13px] font-medium text-[var(--menu-charcoal)] hover:text-[var(--menu-ink)] transition-colors duration-200 cursor-pointer">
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
                    <span class="nucomu-sans text-[13px] font-medium text-[var(--menu-muted)] shrink-0">
                        Pemesanan langsung di kasir
                    </span>
                @endif
            </div>

            <!-- Right: Editorial Horizontal Pager Controls (Counter + Arrows + Capsule Dots) -->
            <div id="recommendations-carousel-controls"
                 class="hidden items-center gap-2 sm:gap-2.5 ml-auto shrink-0"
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
                    $itemStock = isset($item['stock']) ? max(0, (int) $item['stock']) : (($item['is_available'] ?? true) ? 25 : 0);
                    $isAvailable = ($item['is_available'] ?? true) && $itemStock > 0;
                @endphp
                <div class="menu-card-wrapper rec-card" 
                     data-index="{{ $index }}"
                     data-category="{{ $item['filter_categories'] ?? $item['category'] ?? '' }}"
                     data-id="{{ $item['id'] ?? $itemSlug }}"
                     data-menu-id="{{ $item['menu_id'] ?? '' }}"
                     data-name="{{ $item['name'] }}"
                     data-price="{{ $item['price'] }}"
                     data-stock="{{ $itemStock }}">
                    
                    <article class="menu-card {{ !$isAvailable ? 'opacity-65 grayscale-[30%]' : '' }}"
                             data-card-id="rec-{{ $itemSlug }}-{{ $index }}"
                             data-id="{{ $item['id'] ?? $itemSlug }}"
                             data-menu-id="{{ $item['menu_id'] ?? '' }}"
                             data-name="{{ $item['name'] }}"
                             data-price="{{ $item['price'] }}"
                             data-stock="{{ $itemStock }}">
                        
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
                            @if($isAvailable && $itemStock > 0 && $itemStock <= 5)
                                <p class="nucomu-sans mt-1.5 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800/70">
                                    <span>Stok tinggal {{ $itemStock }}</span>
                                </p>
                            @endif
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

        <!-- Dynamic 2-Row Paginated Horizontal Carousel Viewport -->
        <div id="recommendations-viewport" class="relative w-full overflow-x-clip">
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

        <!-- Empty State Fallback -->
        <div id="recommendations-empty-state" class="hidden text-center py-12 bg-[var(--menu-white)] rounded-2xl border border-[var(--menu-border)] mt-6 mb-8 p-8 shadow-[var(--menu-card-shadow)]">
            <span class="material-symbols-outlined text-[var(--menu-muted)] text-4xl mb-2">restaurant_menu</span>
            <p class="nucomu-serif-display text-2xl font-semibold text-[var(--menu-ink)]">Sajian Sedang Disiapkan</p>
            <p class="nucomu-sans text-[13px] text-[var(--menu-muted)] mt-1">Daftar sajian untuk kategori ini sedang diperbarui bersama barista kami.</p>
        </div>

        <!-- Mobile Shortcut to Full Menu Catalog -->
        <div class="md:hidden text-center pb-4">
            <a href="{{ route('menu.all') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs font-bold uppercase tracking-wider shadow-md active:scale-95 transition-transform">
                <span class="material-symbols-outlined text-base">menu_book</span>
                <span>Buka Katalog Menu Lengkap</span>
            </a>
        </div>
    </div>
</section>
