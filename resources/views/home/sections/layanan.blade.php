<!-- SECTION 7: LAYANAN & PEMESANAN (MODERN ELEGANT MONOCHROME EDITORIAL) -->
@php
    $txSettings = $txSettings ?? (class_exists(\App\Http\Controllers\NucomuController::class) ? (new \App\Http\Controllers\NucomuController())->getTransactionSettings() : []);
    $orderModeZendo = (bool) ($txSettings['order_mode_zendo'] ?? ($txSettings['order_mode_zendo_chat'] ?? false));
    $orderModeGrabfood = (bool) ($txSettings['order_mode_grabfood'] ?? false);
    $rawGrabfoodUrl = $contact['grabfood_url'] ?? ($txSettings['grabfood_url'] ?? config('nucomu.contact.grabfood_url', ''));
    $trimmedGrabfoodUrl = trim((string) $rawGrabfoodUrl);
    $hasValidGrabfoodUrl = $trimmedGrabfoodUrl !== ''
        && filter_var($trimmedGrabfoodUrl, FILTER_VALIDATE_URL) !== false
        && preg_match('#^https?://#i', $trimmedGrabfoodUrl) === 1;
    $layananGrabfoodUrl = $hasValidGrabfoodUrl ? $trimmedGrabfoodUrl : null;
@endphp
<style>
    /* ======================================================================
       MOBILE PREMIUM EDITORIAL CAFE EXPERIENCE (< 768px ONLY)
       Tonal monochrome layering · Photography-led · Zero colored UI icons
       Desktop layout (>= 768px) remains completely untouched.
       ====================================================================== */
    @media (max-width: 767px) {
        #layanan {
            padding-top: calc(4.5rem + env(safe-area-inset-top, 0px)) !important;
            padding-bottom: 0 !important;
            background-color: #F6F5F1 !important;
            color: #191919;
            border-bottom: 0;
        }

        #layanan .layanan-desktop-wrap {
            display: none !important;
        }

        #layanan .nu-ed-mobile {
            display: block;
            width: 100%;
        }

        /* 1. Editorial Intro (Unified Global Page Opening) */
        #layanan .nu-ed-intro {
            padding: 0.25rem 1rem 1.25rem 1rem;
        }

        #layanan .nu-ed-kicker {
            display: block;
            font-size: 0.625rem;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #8A8A86;
            line-height: 1.2;
        }

        #layanan .nu-ed-main-title {
            font-family: var(--font-heading), Georgia, serif;
            font-size: clamp(1.875rem, 7.8vw, 2.25rem);
            font-weight: 600;
            line-height: 1.05;
            letter-spacing: -0.02em;
            color: #191919;
            margin-top: 0.5rem;
        }

        #layanan .nu-ed-main-title-sub {
            display: inline;
            font-weight: 600;
            color: #191919;
        }

        #layanan .nu-ed-main-desc {
            font-size: 0.875rem;
            line-height: 1.55;
            color: #686868;
            max-width: 34ch;
            margin-top: 0.5rem;
        }

        /* 2. Featured Reservation (Warm Ivory mat + atmospheric photo focal point) */
        #layanan .nu-ed-reservasi {
            padding: 0 1rem 1.75rem 1rem;
        }

        #layanan .nu-ed-media-surface {
            position: relative;
            overflow: hidden;
            border-radius: 0.875rem;
            background-color: #E5E1D8;
            border: 1px solid #E2DFD8;
        }

        #layanan .nu-ed-reservasi-frame {
            aspect-ratio: 16 / 10;
            width: 100%;
        }

        #layanan .nu-ed-reservasi-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 50% 58%;
            display: block;
        }

        #layanan .nu-ed-photo-caption {
            position: absolute;
            left: 0.75rem;
            bottom: 0.75rem;
            z-index: 2;
            padding: 0.3125rem 0.6875rem;
            border-radius: 9999px;
            background-color: rgba(25, 25, 25, 0.72);
            color: #FAFAF9;
            font-size: 0.65625rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }

        #layanan .nu-ed-reservasi-body {
            padding-top: 1rem;
            margin-top: 0.25rem;
        }

        #layanan .nu-ed-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.3125rem;
        }

        #layanan .nu-ed-index {
            font-size: 0.6875rem;
            font-weight: 500;
            letter-spacing: 0.11em;
            text-transform: uppercase;
            color: #6E6D6A;
        }

        #layanan .nu-ed-subtag {
            font-size: 0.6875rem;
            font-weight: 500;
            color: #8A8A86;
        }

        #layanan .nu-ed-title-serif {
            font-family: var(--font-heading), Georgia, serif;
            font-size: clamp(1.5625rem, 6.4vw, 1.875rem);
            font-weight: 600;
            line-height: 1.08;
            letter-spacing: -0.015em;
            color: #191919;
        }

        #layanan .nu-ed-copy {
            font-size: 0.84375rem;
            line-height: 1.5;
            color: #4D4C48;
            max-width: 21rem;
            margin-top: 0.375rem;
        }

        #layanan .nu-ed-link-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.5625rem;
            min-height: 2.75rem;
            margin-top: 0.625rem;
            padding: 0.25rem 0;
            background: transparent;
            border: 0;
            border-bottom: 1px solid #191919;
            font-size: 0.8125rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            color: #191919;
            cursor: pointer;
            transition: opacity 220ms ease;
        }

        #layanan .nu-ed-link-cta svg {
            transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        #layanan .nu-ed-link-cta:active {
            opacity: 0.7;
        }

        #layanan .nu-ed-link-cta:active svg {
            transform: translateX(4px);
        }

        /* 3. Zendo Delivery Band (Cohesive Warm Charcoal plane, strict monochrome emblem) */
        #layanan .nu-ed-zendo {
            background-color: #272725;
            color: #F6F5F1;
            padding: 1.5rem 1rem;
            border-top: 1px solid #DFDCD4;
            border-bottom: 1px solid #1E1E1C;
        }

        #layanan .nu-ed-zendo-grid {
            display: grid;
            grid-template-columns: 3.75rem minmax(0, 1fr);
            gap: 1rem;
            align-items: start;
        }

        #layanan .nu-ed-zendo-emblem {
            width: 3.75rem;
            height: 3.75rem;
            border-radius: 9999px;
            overflow: hidden;
            background-color: #ECEAE4;
            border: 1px solid rgba(246, 245, 241, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            margin-top: 0.125rem;
        }

        #layanan .nu-ed-zendo-emblem img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.03);
            display: block;
        }

        #layanan .nu-ed-zendo .nu-ed-index {
            color: #B8B6AF;
        }

        #layanan .nu-ed-zendo .nu-ed-title-serif {
            color: #F6F5F1;
            font-size: clamp(1.4375rem, 5.8vw, 1.6875rem);
            margin-top: 0.25rem;
        }

        #layanan .nu-ed-zendo .nu-ed-copy {
            color: #D6D3CB;
            font-size: 0.8125rem;
        }

        #layanan .nu-ed-zendo-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            min-height: 2.75rem;
            margin-top: 0.875rem;
            padding: 0 1.125rem;
            border-radius: 9999px;
            border: 1px solid #F6F5F1;
            background-color: #F6F5F1;
            color: #191919;
            font-size: 0.78125rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: background-color 220ms ease, color 220ms ease, border-color 220ms ease;
        }

        #layanan .nu-ed-zendo-cta svg {
            transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        #layanan .nu-ed-zendo-cta:active {
            background-color: #E0DDD4;
            border-color: #E0DDD4;
        }

        #layanan .nu-ed-zendo-cta:active svg {
            transform: translateX(3px);
        }

        /* 4. GrabFood Online Order Band (Light Warm Grey plane transitioning to Contact) */
        #layanan .nu-ed-grab {
            background-color: #EEEEEC;
            color: #191919;
            padding: 1.75rem 1.25rem 1.875rem 1.25rem;
        }

        #layanan .nu-ed-grab-split {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 7.75rem;
            gap: 1rem;
            align-items: center;
        }

        @media (min-width: 375px) {
            #layanan .nu-ed-grab-split {
                grid-template-columns: minmax(0, 1fr) 8.75rem;
                gap: 1.125rem;
            }
        }

        #layanan .nu-ed-grab-frame {
            aspect-ratio: 4 / 5;
            width: 100%;
            border-radius: 0.875rem;
            background-color: #E2DFD9;
            border: 1px solid #DAD7D0;
            padding: 0.25rem;
        }

        #layanan .nu-ed-grab-frame img {
            width: 100%;
            height: 100%;
            border-radius: 0.6875rem;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        #layanan .nu-ed-grab .nu-ed-title-serif {
            font-size: clamp(1.4375rem, 5.8vw, 1.6875rem);
            margin-top: 0.25rem;
        }

        #layanan .nu-ed-grab-copy {
            font-size: 0.8125rem;
            line-height: 1.5;
            color: #4D4C48;
            margin-top: 0.4375rem;
        }

        #layanan .nu-ed-grab-note {
            margin-top: 0.625rem;
            padding-top: 0.5rem;
            border-top: 1px solid #D8D5CD;
            font-size: 0.75rem;
            line-height: 1.45;
            color: #5C5B57;
        }

        /* Subtle Single-Run Scroll Reveal (< 768px) — safe opacity + transform ONLY (no clip-path!) */
        #layanan.nu-ed-anim-ready [data-nu-ed-band] {
            opacity: 0;
            transform: translate3d(0, 12px, 0);
            transition: opacity 460ms cubic-bezier(0.22, 1, 0.36, 1), transform 460ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        #layanan.nu-ed-anim-ready [data-nu-ed-band].is-ed-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        /* Dark Mode Editorial Tonal Planes */
        [data-theme="dark"] #layanan,
        .dark #layanan {
            background-color: #111111 !important;
            color: #F6F5F1;
        }

        [data-theme="dark"] #layanan .nu-ed-kicker,
        .dark #layanan .nu-ed-kicker,
        [data-theme="dark"] #layanan .nu-ed-index,
        .dark #layanan .nu-ed-index {
            color: #9A9892;
        }

        [data-theme="dark"] #layanan .nu-ed-kicker::before,
        .dark #layanan .nu-ed-kicker::before {
            background-color: #686868;
        }

        [data-theme="dark"] #layanan .nu-ed-main-title,
        .dark #layanan .nu-ed-main-title,
        [data-theme="dark"] #layanan .nu-ed-title-serif,
        .dark #layanan .nu-ed-title-serif {
            color: #FAFAF9;
        }

        [data-theme="dark"] #layanan .nu-ed-main-title-sub,
        .dark #layanan .nu-ed-main-title-sub {
            color: #D0CEC8;
        }

        [data-theme="dark"] #layanan .nu-ed-main-desc,
        .dark #layanan .nu-ed-main-desc,
        [data-theme="dark"] #layanan .nu-ed-copy,
        .dark #layanan .nu-ed-copy,
        [data-theme="dark"] #layanan .nu-ed-grab-copy,
        .dark #layanan .nu-ed-grab-copy {
            color: #C8C6C0;
        }

        [data-theme="dark"] #layanan .nu-ed-media-surface,
        .dark #layanan .nu-ed-media-surface {
            background-color: #20201E;
            border-color: rgba(255, 255, 255, 0.1);
        }

        [data-theme="dark"] #layanan .nu-ed-link-cta,
        .dark #layanan .nu-ed-link-cta {
            color: #FAFAF9;
            border-bottom-color: #FAFAF9;
        }

        [data-theme="dark"] #layanan .nu-ed-zendo,
        .dark #layanan .nu-ed-zendo {
            background-color: #1B1B19;
            border-color: rgba(255, 255, 255, 0.08);
        }

        [data-theme="dark"] #layanan .nu-ed-grab,
        .dark #layanan .nu-ed-grab {
            background-color: #151514;
            color: #FAFAF9;
        }

        [data-theme="dark"] #layanan .nu-ed-grab-frame,
        .dark #layanan .nu-ed-grab-frame {
            background-color: #222220;
            border-color: rgba(255, 255, 255, 0.1);
        }

        [data-theme="dark"] #layanan .nu-ed-grab-note,
        .dark #layanan .nu-ed-grab-note {
            border-top-color: rgba(255, 255, 255, 0.12);
            color: #A09E98;
        }

        @media (prefers-reduced-motion: reduce) {
            #layanan.nu-ed-anim-ready [data-nu-ed-band] {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    }

    @media (min-width: 768px) {
        #layanan .nu-ed-mobile {
            display: none !important;
        }

        #layanan-mobile-sheet {
            display: none !important;
        }
    }

    /* Mobile Bottom Sheet Animations & Staggered Content */
    #layanan-mobile-sheet.is-sheet-open #layanan-mobile-sheet-backdrop {
        opacity: 1;
        pointer-events: auto;
    }

    #layanan-mobile-sheet.is-sheet-open #layanan-mobile-sheet-panel {
        transform: translate3d(0, 0, 0);
    }

    #layanan-mobile-sheet .nu-sheet-stagger {
        opacity: 0;
        transform: translate3d(0, 8px, 0);
        transition: opacity 380ms cubic-bezier(0.22, 1, 0.36, 1), transform 380ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    #layanan-mobile-sheet.is-sheet-open .nu-sheet-stagger:nth-child(1) { transition-delay: 80ms; opacity: 1; transform: translate3d(0, 0, 0); }
    #layanan-mobile-sheet.is-sheet-open .nu-sheet-stagger:nth-child(2) { transition-delay: 130ms; opacity: 1; transform: translate3d(0, 0, 0); }
    #layanan-mobile-sheet.is-sheet-open .nu-sheet-stagger:nth-child(3) { transition-delay: 180ms; opacity: 1; transform: translate3d(0, 0, 0); }
    #layanan-mobile-sheet.is-sheet-open .nu-sheet-stagger:nth-child(4) { transition-delay: 230ms; opacity: 1; transform: translate3d(0, 0, 0); }

    @media (prefers-reduced-motion: reduce) {
        #layanan-mobile-sheet .nu-sheet-stagger {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }
</style>
<section id="layanan" class="py-16 sm:py-20 lg:py-24 bg-[#FFFFFF] dark:bg-[var(--bg-page)] relative border-b border-[var(--border-soft)] overflow-hidden">
    @php
        $layananEventBundle = isset($reservationEventCategories)
            ? ['categories' => $reservationEventCategories, 'packages' => $reservationEventPackages ?? collect()]
            : \App\Models\ReservationEventPackage::loadPublicBundle();
        $layananEventCategories = $layananEventBundle['categories'] ?? collect();
        $layananAllPackages = $layananEventBundle['packages'] ?? collect();
        $layananPkgList = $layananAllPackages->map(fn ($p) => $p->name . ' (' . $p->display_price . ')')->values();
    @endphp

    <!-- =========================================================================
         MOBILE PREMIUM EDITORIAL CAFE EXPERIENCE (< 768px ONLY)
         Photography-led · Tonal monochrome · Concise hierarchy · Monochrome Zendo
         ========================================================================= -->
    <div class="nu-ed-mobile md:hidden relative z-1 font-body">
        <!-- Editorial Intro -->
        <div class="nu-ed-intro" data-nu-ed-band="intro">
            <p class="nu-ed-kicker">
                Layanan Nucomu
            </p>
            <h2 class="nu-ed-main-title">
                Mau Datang<span class="nu-ed-main-title-sub">atau Pesan?</span>
            </h2>
            <p class="nu-ed-main-desc">
                Reservasi meja, antar WhatsApp, atau pesan menu favorit secara online.
            </p>
        </div>

        <!-- Reservasi Meja & Acara Privat (Warm Ivory canvas + swipeable Indoor/Outdoor carousel) -->
        @php
            $mobileResSlides = [
                ['src' => asset('images/facilities/indoor-1.png'), 'alt' => 'Area Indoor Nucomu Cafe', 'area' => 'Indoor'],
                ['src' => asset('images/facilities/indoor-2.png'), 'alt' => 'Sudut Sofa Indoor Nucomu Cafe', 'area' => 'Indoor'],
                ['src' => asset('images/facilities/outdoor-1.png'), 'alt' => 'Area Outdoor Nucomu Cafe', 'area' => 'Outdoor'],
                ['src' => asset('images/facilities/outdoor-2.png'), 'alt' => 'Area Semi-Outdoor Nucomu Cafe', 'area' => 'Outdoor'],
            ];
        @endphp
        <article class="nu-ed-reservasi" data-nu-ed-band="reservasi">
            <div class="nu-ed-media-surface nu-ed-reservasi-frame relative">
                <div id="nu-ed-reservasi-carousel"
                     class="flex w-full h-full overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar touch-pan-x"
                     role="region"
                     aria-roledescription="carousel"
                     aria-label="Foto Area Indoor dan Outdoor Nucomu Cafe">
                    @foreach($mobileResSlides as $idx => $slide)
                        <div class="snap-center shrink-0 w-full h-full relative" data-area-label="{{ $slide['area'] }}" data-slide-idx="{{ $idx }}">
                            <img src="{{ $slide['src'] }}"
                                 alt="{{ $slide['alt'] }}"
                                 class="w-full h-full object-cover object-center"
                                 loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                                 decoding="async">
                        </div>
                    @endforeach
                </div>
                <span id="nu-ed-reservasi-area-label" class="nu-ed-photo-caption transition-opacity duration-200">Indoor</span>
                <div id="nu-ed-reservasi-dots" class="absolute bottom-3 right-3 z-10 flex items-center gap-1.5" aria-hidden="true">
                    @foreach($mobileResSlides as $idx => $slide)
                        <span class="h-1.5 rounded-full transition-all duration-250 {{ $idx === 0 ? 'w-4 bg-white' : 'w-1.5 bg-white/50' }}" data-dot-idx="{{ $idx }}"></span>
                    @endforeach
                </div>
            </div>
            <script>
                (function () {
                    const track = document.getElementById('nu-ed-reservasi-carousel');
                    const labelEl = document.getElementById('nu-ed-reservasi-area-label');
                    const dotsWrap = document.getElementById('nu-ed-reservasi-dots');
                    if (!track || !labelEl) return;
                    const slides = Array.from(track.querySelectorAll('[data-area-label]'));
                    const dots = dotsWrap ? Array.from(dotsWrap.querySelectorAll('[data-dot-idx]')) : [];
                    let activeIdx = 0;
                    let ticking = false;
                    function syncState() {
                        ticking = false;
                        const w = track.clientWidth || 1;
                        const idx = Math.max(0, Math.min(slides.length - 1, Math.round(track.scrollLeft / w)));
                        if (idx === activeIdx) return;
                        activeIdx = idx;
                        const nextLabel = slides[idx].getAttribute('data-area-label') || 'Indoor';
                        labelEl.textContent = nextLabel;
                        dots.forEach((d, i) => {
                            d.className = 'h-1.5 rounded-full transition-all duration-250 ' + (i === idx ? 'w-4 bg-white' : 'w-1.5 bg-white/50');
                        });
                    }
                    track.addEventListener('scroll', () => {
                        if (!ticking) {
                            ticking = true;
                            requestAnimationFrame(syncState);
                        }
                    }, { passive: true });
                })();
            </script>

            <div class="nu-ed-reservasi-body">
                <div class="nu-ed-label-row">
                    <span class="nu-ed-index">Reservasi</span>
                    <span class="nu-ed-subtag">Dine-in &amp; Acara</span>
                </div>
                <h3 class="nu-ed-title-serif">
                    Reservasi Meja &amp; Acara Privat
                </h3>
                <p class="nu-ed-copy">
                    Atur meja untuk kumpul santai, bridal, atau ulang tahun.
                </p>
                <button type="button"
                        id="btn-mobile-ed-reservasi"
                        onclick="openLayananMobileSheet()"
                        aria-haspopup="dialog"
                        aria-controls="layanan-mobile-sheet"
                        class="nu-ed-link-cta">
                    <span>Lihat detail reservasi</span>
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </button>
            </div>
        </article>

        <!-- Delivery via WhatsApp (Zendo — Warm Charcoal tonal band + Monochrome Courier) -->
        @if($orderModeZendo)
        <article class="nu-ed-zendo" data-nu-ed-band="zendo">
            <div class="nu-ed-zendo-grid">
                <div class="nu-ed-zendo-emblem" aria-hidden="true">
                    <img src="{{ asset('images/logos/courier_monochrome.png') }}"
                         alt=""
                         loading="eager"
                         decoding="async">
                </div>

                <div class="min-w-0">
                    <span class="nu-ed-index block">Delivery &middot; WhatsApp</span>
                    <h3 class="nu-ed-title-serif">
                        Pesan dari Rumah
                    </h3>
                    <p class="nu-ed-copy">
                        Pesan lewat WhatsApp resmi dan diantar kurir Zendo.
                    </p>
                    <button type="button"
                            id="btn-mobile-ed-zendo"
                            onclick="setModalProcessMethod('zendo'); openCartModal();"
                            class="nu-ed-zendo-cta">
                        <span>Pesan melalui Zendo</span>
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </button>
                </div>
            </div>
        </article>
        @endif

        <!-- Online Order / GrabFood (Light Warm Grey band + crisp eager product photography) -->
        <article class="nu-ed-grab" data-nu-ed-band="grabfood">
            <div class="nu-ed-grab-split">
                <div class="min-w-0">
                    <span class="nu-ed-index block">Online Order &middot; GrabFood</span>
                    <h3 class="nu-ed-title-serif">
                        Nucomu, di Genggamanmu
                    </h3>
                    <p class="nu-ed-grab-copy">
                        Pesan menu favorit Nucomu langsung dari aplikasi.
                    </p>

                    @if($orderModeGrabfood && $hasValidGrabfoodUrl)
                        <a href="{{ $layananGrabfoodUrl }}"
                           id="btn-mobile-ed-grabfood"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="nu-ed-link-cta">
                            <span>Pesan melalui GrabFood</span>
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    @elseif($orderModeGrabfood)
                        <p id="mobile-grabfood-unavailable-note" class="nu-ed-grab-note">
                            <strong class="block font-semibold text-[var(--text)] mb-0.5">Tautan Belum Tersedia</strong>
                            URL toko GrabFood belum diatur di konfigurasi admin.
                        </p>
                    @else
                        <p class="nu-ed-grab-note">
                            Pemesanan via GrabFood sedang tutup sementara.
                        </p>
                    @endif
                </div>

                <div class="nu-ed-grab-frame">
                    <img src="{{ asset('images/nucomu/latte_grabfood.jpg') }}"
                         alt="Sajian kopi latte Nucomu Cafe di GrabFood"
                         loading="eager"
                         decoding="async">
                </div>
            </div>
        </article>
    </div>

    <!-- DESKTOP LAYOUT (>= 768px — Completely Preserved) -->
    <div class="layanan-desktop-wrap hidden md:block">
    <!-- Background Ambient Glow & Blueprint Dot Matrix Texture -->
    <div class="hidden md:block absolute inset-0 pointer-events-none opacity-30 [background-size:24px_24px] [mask-image:radial-gradient(ellipse_70%_60%_at_50%_35%,#000_60%,transparent_100%)]" style="background-image: radial-gradient(var(--dot-pattern-color) 1px, transparent 1px);" aria-hidden="true"></div>
    <div class="hidden md:block absolute -top-32 left-1/2 -translate-x-1/2 w-[650px] h-[320px] rounded-full blur-3xl pointer-events-none" style="background: linear-gradient(to bottom, var(--ambient-glow-top), transparent);" aria-hidden="true"></div>

    <div class="layanan-container relative max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 z-1">
        
        <!-- Section Header (Vertikal & Rata Tengah) -->
        <div class="layanan-anim-header mb-8 sm:mb-12 pb-6 sm:pb-8 border-b border-[var(--border-soft)]">
            <div class="max-w-4xl mx-auto text-center flex flex-col items-center">
                <div class="layanan-eyebrow-pill inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.2em] font-body mb-3">
                    <span class="hidden md:inline-block w-1.5 h-1.5 rounded-full bg-[var(--accent-solid)] animate-pulse" aria-hidden="true"></span>
                    <span>Kemudahan Akses &amp; Reservasi</span>
                </div>
                <h2 class="layanan-heading-title text-3xl sm:text-4xl lg:text-[2.625rem] font-semibold text-[var(--text)] tracking-tight font-heading leading-tight mx-auto">
                    Layanan &amp; Pemesanan
                </h2>
                <p class="layanan-heading-desc font-body text-xs sm:text-sm text-[var(--text-muted)] max-w-3xl font-normal leading-relaxed mx-auto mt-3">
                    Pilih cara terbaik untuk menikmati sajian kopi dan suasana hangat Nucomu Cafe sesuai kebutuhan Anda.
                </p>
            </div>
        </div>

        <!-- 3-KARTU SEJAJAR & PANEL DETAIL RESERVASI (CSS GRID BERBASIS ORDER) -->
        <div class="layanan-cards-grid grid grid-cols-1 md:grid-cols-2 {{ $orderModeZendo ? 'lg:grid-cols-3' : 'lg:grid-cols-2' }} gap-5 lg:gap-6 items-stretch relative">
            
            <!-- KARTU 1 (01 / RESERVASI) -->
            <div id="layanan-card-reservasi" 
                 class="layanan-card-reservasi layanan-interactive-card layanan-anim-card-1 relative nu-glass-card-strong text-[var(--text)] rounded-[1.375rem] p-6 sm:p-7 shadow-[var(--shadow)] flex flex-col justify-between text-left group overflow-hidden order-1 {{ $orderModeZendo ? 'md:col-span-2 lg:col-span-1' : 'md:col-span-1 lg:col-span-1' }} lg:order-1">
                
                <!-- Watermark Nomor Cantik 01 (Desktop Only) -->
                <span class="hidden md:block absolute top-2 right-4 text-5xl sm:text-6xl font-heading font-extrabold opacity-[0.04] group-hover:opacity-[0.09] transition-opacity duration-500 select-none pointer-events-none" style="color: var(--watermark-color);" aria-hidden="true">01</span>

                <div class="h-full flex flex-col justify-between relative z-1">
                    <!-- Header Kartu: Label Nomor & Badge Minimalis -->
                    <div class="layanan-card-top flex items-center justify-between mb-3">
                        <span class="layanan-card-num text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block">
                            01 / RESERVASI
                        </span>
                        <span class="layanan-card-badge text-[9.5px] font-medium text-[var(--text-secondary)] bg-[var(--badge-bg)] px-2.5 py-0.5 rounded-full border border-[var(--badge-border)] uppercase tracking-wider">
                            Dine-in &amp; Event
                        </span>
                    </div>

                    <!-- Body Row: Teks & Aksi di Kiri + Foto Organik Meja Cafe di Kanan -->
                    <div class="layanan-card-body flex items-start justify-between gap-3 sm:gap-4 flex-1">
                        <div class="layanan-card-left flex-1 min-w-0 flex flex-col justify-between h-full">
                            <div class="layanan-card-copy">
                                <!-- Ikon Kalender (Desktop Only) -->
                                <div class="hidden md:flex w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[var(--badge-bg)] border border-[var(--border)] items-center justify-center text-[var(--text)] shrink-0 shadow-sm group-hover:scale-105 group-hover:border-[var(--card-hover-border)] transition-all duration-300 mb-2.5" aria-hidden="true">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[var(--text)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                    </svg>
                                </div>
                                <!-- Accent line (Desktop Only) -->
                                <div class="hidden md:block w-6 h-[2px] bg-[var(--border-strong)] group-hover:w-12 group-hover:bg-[var(--accent-solid)] transition-all duration-300 rounded-full mb-2" aria-hidden="true"></div>
                                <h3 class="layanan-card-title font-body text-lg sm:text-xl font-semibold text-[var(--text)] leading-snug tracking-tight mb-2">
                                    Reservasi Meja &amp; Acara Privat
                                    <span class="sr-only">Reservasi Tempat &amp; Acara</span>
                                </h3>
                                <p class="layanan-card-desc font-body text-xs text-[var(--text-muted)] leading-relaxed font-normal">
                                    <span class="md:hidden">Pesan meja untuk pertemuan, ulang tahun, hingga acara privat lainnya.</span>
                                    <span class="hidden md:inline">{{ $brand['services_reservasi_desc'] ?? 'Pesan meja khusus untuk kebutuhan acara spesial, mulai dari pertemuan, ulang tahun, hingga acara privat lainnya.' }}</span>
                                </p>
                            </div>

                            <!-- Tombol Lihat Detail -->
                            <div class="layanan-card-cta-wrap pt-4 mt-auto">
                                <button type="button" 
                                        id="btn-toggle-layanan-detail"
                                        onclick="toggleLayananDetailPanel()" 
                                        aria-expanded="false" 
                                        aria-controls="layanan-detail-panel"
                                        class="layanan-btn-action layanan-btn-primary min-h-[44px] inline-flex items-center gap-2 bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full shadow-sm hover:shadow-md transition-all duration-200 active:scale-95 focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--bg-page)] cursor-pointer">
                                    <span id="btn-toggle-layanan-text">Lihat Detail</span>
                                    <svg id="btn-toggle-layanan-icon" class="w-3.5 h-3.5 text-current transform transition-transform duration-300 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Visual Kanan: Foto Cafe Nucomu -->
                        <div class="layanan-card-media w-[5.9375rem] h-[8.4375rem] sm:w-[6.875rem] sm:h-[9.6875rem] rounded-l-full overflow-hidden shrink-0 ring-1 ring-[var(--border)] ring-offset-2 ring-offset-[var(--surface-solid)] shadow-sm group-hover:scale-105 group-hover:rotate-1 transition-all duration-500 self-center">
                            <img src="{{ asset('images/facilities/outdoor-1.png') }}" 
                                 alt="Area Meja Reservasi Nucomu" 
                                 class="w-full h-full object-cover object-center" 
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>

            @if($orderModeZendo)
            <!-- KARTU 2 (02 / DELIVERY) -->
            <div class="layanan-anim-card-2 layanan-interactive-card relative nu-glass-card text-[var(--text)] rounded-[1.375rem] p-6 sm:p-7 shadow-[var(--shadow)] flex flex-col justify-between text-left group overflow-hidden order-3 md:col-span-1 lg:order-2">
                
                <!-- Watermark Nomor Cantik 02 (Desktop Only) -->
                <span class="hidden md:block absolute top-2 right-4 text-5xl sm:text-6xl font-heading font-extrabold opacity-[0.04] group-hover:opacity-[0.09] transition-opacity duration-500 select-none pointer-events-none" style="color: var(--watermark-color);" aria-hidden="true">02</span>

                <div class="h-full flex flex-col justify-between relative z-1">
                    <!-- Header Kartu: Label Nomor & Badge Minimalis -->
                    <div class="layanan-card-top flex items-center justify-between mb-3">
                        <span class="layanan-card-num text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block">
                            02 / DELIVERY
                        </span>
                        @if($orderModeZendo)
                        <span class="layanan-card-badge text-[10px] font-semibold text-[var(--text)] bg-[var(--badge-bg)] px-2.5 py-0.5 rounded-full border border-[var(--border)] uppercase tracking-wider flex items-center gap-1.5">
                            <span class="hidden md:inline-block w-1.5 h-1.5 rounded-full bg-[var(--accent-solid)] animate-pulse" aria-hidden="true"></span>
                            <span>Kurir Nucomu</span>
                        </span>
                        @else
                        <span class="layanan-card-badge text-[10px] font-semibold text-[var(--text-muted)] bg-[var(--badge-bg)] px-2.5 py-0.5 rounded-full border border-[var(--border)] uppercase tracking-wider flex items-center gap-1.5">
                            <span class="hidden md:inline-block w-1.5 h-1.5 rounded-full border border-current" aria-hidden="true"></span>
                            <span>Tutup Sementara</span>
                        </span>
                        @endif
                    </div>

                    <!-- Body Row -->
                    <div class="layanan-card-body flex items-start justify-between gap-3 sm:gap-4 flex-1">
                        <div class="layanan-card-left flex-1 min-w-0 flex flex-col justify-between h-full">
                            <div class="layanan-card-copy">
                                <!-- Ikon WhatsApp Monokrom (Desktop Only) -->
                                <div class="hidden md:flex w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[var(--badge-bg)] border border-[var(--border)] items-center justify-center text-[var(--text)] shrink-0 shadow-sm group-hover:scale-105 group-hover:border-[var(--card-hover-border)] transition-all duration-300 mb-2.5" aria-hidden="true">
                                    <svg class="w-5 h-5 text-[var(--text)] fill-current" viewBox="0 0 24 24">
                                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.694.067-2.228-.567-1.78-.737-2.909-2.544-2.998-2.663-.088-.119-.724-.962-.724-1.834 0-.872.457-1.302.62-1.479.163-.177.356-.222.475-.222.119 0 .238.002.341.008.109.006.255-.041.399.305.148.356.505 1.233.549 1.322.044.089.073.193.015.311-.059.119-.089.193-.178.297-.089.104-.187.232-.267.311-.089.089-.182.185-.078.363.104.178.462.763.992 1.235.684.609 1.261.798 1.439.887.178.089.282.074.386-.044.104-.119.444-.518.563-.696.119-.178.238-.148.399-.089.163.059 1.034.488 1.212.577.178.089.297.133.341.207.044.074.044.43-.1.835z"/>
                                    </svg>
                                </div>
                                <!-- Accent line (Desktop Only) -->
                                <div class="hidden md:block w-6 h-[2px] bg-[var(--border-strong)] group-hover:w-12 group-hover:bg-[var(--accent-solid)] transition-all duration-300 rounded-full mb-2" aria-hidden="true"></div>
                                <h4 class="layanan-card-title font-body text-lg sm:text-xl font-semibold text-[var(--text)] leading-snug tracking-tight mb-2">
                                    Delivery via WhatsApp (Zendo)
                                </h4>
                                <p class="layanan-card-desc font-body text-xs text-[var(--text-muted)] leading-relaxed font-normal">
                                    <span class="md:hidden">Nikmati menu favoritmu dengan mudah melalui WhatsApp.</span>
                                    <span class="hidden md:inline">{{ $brand['services_delivery_desc'] ?? 'Nikmati menu favoritmu dengan mudah melalui WhatsApp. Pesanan akan segera diproses dan diantar ke lokasi kamu.' }}</span>
                                </p>
                            </div>

                            <!-- Tombol Pesan Sekarang -->
                            <div class="layanan-card-cta-wrap pt-4 mt-auto">
                                @if($orderModeZendo)
                                <button type="button" onclick="setModalProcessMethod('zendo'); openCartModal();" 
                                   class="layanan-btn-action layanan-btn-secondary min-h-[44px] inline-flex items-center gap-2 bg-[var(--badge-bg)] hover:bg-[var(--accent-solid)] text-[var(--text)] hover:text-[var(--accent-solid-text)] border border-[var(--border)] hover:border-[var(--accent-solid)] font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full shadow-sm transition-all duration-200 active:scale-95 focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--bg-page)] cursor-pointer">
                                    <span>Pesan Sekarang</span>
                                    <svg class="w-3.5 h-3.5 text-current group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </button>
                                @else
                                <button type="button" disabled 
                                   class="layanan-btn-action min-h-[44px] inline-flex items-center gap-2 bg-[var(--surface-muted)] text-[var(--text-muted)] border border-[var(--border)] font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full opacity-60 cursor-not-allowed">
                                    <span>Sedang Tutup</span>
                                </button>
                                @endif
                            </div>
                        </div>

                        <!-- Visual Kanan: Kurir Zendo -->
                        <div class="layanan-card-media layanan-card-media--square w-[5.9375rem] h-[5.9375rem] sm:w-[6.875rem] sm:h-[6.875rem] rounded-full overflow-hidden shrink-0 ring-1 ring-[var(--border)] ring-offset-2 ring-offset-[var(--surface-solid)] shadow-sm group-hover:scale-105 group-hover:-rotate-2 transition-all duration-500 self-center">
                            <img src="{{ asset('images/logos/courier_monochrome.png') }}" 
                                 alt="Kurir Zendo" 
                                 class="w-full h-full object-cover rounded-full" 
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- KARTU 3 (03 / ONLINE ORDER) -->
            <div class="layanan-anim-card-3 layanan-interactive-card relative nu-glass-card text-[var(--text)] rounded-[1.375rem] p-6 sm:p-7 shadow-[var(--shadow)] flex flex-col justify-between text-left group overflow-hidden order-4 md:col-span-1 lg:order-3">
                
                <!-- Watermark Nomor Cantik Dinamis (Desktop Only) -->
                <span class="hidden md:block absolute top-2 right-4 text-5xl sm:text-6xl font-heading font-extrabold opacity-[0.04] group-hover:opacity-[0.09] transition-opacity duration-500 select-none pointer-events-none" style="color: var(--watermark-color);" aria-hidden="true">{{ $orderModeZendo ? '03' : '02' }}</span>

                <div class="h-full flex flex-col justify-between relative z-1">
                    <!-- Header Kartu -->
                    <div class="layanan-card-top flex items-center justify-between mb-3">
                        <span class="layanan-card-num text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block">
                            {{ $orderModeZendo ? '03 / ONLINE ORDER' : '02 / ONLINE ORDER' }}
                        </span>
                        @if($orderModeGrabfood && $hasValidGrabfoodUrl)
                        <span class="layanan-card-badge text-[10px] font-semibold text-[var(--text)] bg-[var(--badge-bg)] px-2.5 py-0.5 rounded-full border border-[var(--border)] uppercase tracking-wider flex items-center gap-1.5">
                            <span class="hidden md:inline-block w-1.5 h-1.5 rounded-full bg-[var(--accent-solid)] animate-pulse" aria-hidden="true"></span>
                            <span>GrabFood</span>
                        </span>
                        @elseif($orderModeGrabfood)
                        <span class="layanan-card-badge text-[10px] font-semibold text-[var(--text-muted)] bg-[var(--badge-bg)] px-2.5 py-0.5 rounded-full border border-[var(--border)] uppercase tracking-wider flex items-center gap-1.5">
                            <span>Segera Hadir</span>
                        </span>
                        @else
                        <span class="layanan-card-badge text-[10px] font-semibold text-[var(--text-muted)] bg-[var(--badge-bg)] px-2.5 py-0.5 rounded-full border border-[var(--border)] uppercase tracking-wider flex items-center gap-1.5">
                            <span class="hidden md:inline-block w-1.5 h-1.5 rounded-full border border-current" aria-hidden="true"></span>
                            <span>Tutup Sementara</span>
                        </span>
                        @endif
                    </div>

                    <!-- Body Row -->
                    <div class="layanan-card-body flex items-start justify-between gap-3 sm:gap-4 flex-1">
                        <div class="layanan-card-left flex-1 min-w-0 flex flex-col justify-between h-full">
                            <div class="layanan-card-copy">
                                <!-- Ikon Online Order Monokrom (Desktop Only) -->
                                <div class="hidden md:flex w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[var(--badge-bg)] border border-[var(--border)] items-center justify-center text-[var(--text)] shrink-0 shadow-sm group-hover:scale-105 group-hover:border-[var(--card-hover-border)] transition-all duration-300 mb-2.5" aria-hidden="true">
                                    <svg class="w-5 h-5 text-[var(--text)] fill-current" viewBox="0 0 24 24">
                                        <path d="M19 17h2c.55 0 1-.45 1-1v-3c0-.55-.45-1-1-1h-1V9c0-.55-.45-1-1-1h-4V6c0-.55-.45-1-1-1H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h1.18c.41 1.16 1.52 2 2.82 2s2.41-.84 2.82-2h4.36c.41 1.16 1.52 2 2.82 2s2.41-.84 2.82-2H19c.55 0 1-.45 1-1s-.45-1-1-1zm-11 2c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm10 0c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zM4 8h10v6H4V8zm12 2h3v4h-3v-4z"/>
                                    </svg>
                                </div>
                                <!-- Accent line (Desktop Only) -->
                                <div class="hidden md:block w-6 h-[2px] bg-[var(--border-strong)] group-hover:w-12 group-hover:bg-[var(--accent-solid)] transition-all duration-300 rounded-full mb-2" aria-hidden="true"></div>
                                <h4 class="layanan-card-title font-body text-lg sm:text-xl font-semibold text-[var(--text)] leading-snug tracking-tight mb-2">
                                    Pesan Menu Favoritmu di GrabFood
                                </h4>
                                <p class="layanan-card-desc font-body text-xs text-[var(--text-muted)] leading-relaxed font-normal">
                                    <span class="md:hidden">Nikmati menu Nucomu melalui layanan pemesanan online.</span>
                                    <span class="hidden md:inline">{{ $brand['services_online_desc'] ?? 'Dapatkan menu Nucomu favoritmu melalui aplikasi GrabFood dengan proses yang praktis dan cepat.' }}</span>
                                </p>
                            </div>

                            <!-- Tombol Pesan Sekarang -->
                            <div class="layanan-card-cta-wrap pt-4 mt-auto">
                                @if($orderModeGrabfood && $hasValidGrabfoodUrl)
                                <a href="{{ $layananGrabfoodUrl }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="layanan-btn-action layanan-btn-secondary min-h-[44px] inline-flex items-center gap-2 bg-[var(--badge-bg)] hover:bg-[var(--accent-solid)] text-[var(--text)] hover:text-[var(--accent-solid-text)] border border-[var(--border)] hover:border-[var(--accent-solid)] font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full shadow-sm transition-all duration-200 active:scale-95 focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--bg-page)] cursor-pointer">
                                    <span>Pesan Sekarang</span>
                                    <svg class="w-3.5 h-3.5 text-current group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </a>
                                @elseif($orderModeGrabfood)
                                <button type="button" disabled
                                   aria-disabled="true"
                                   class="layanan-btn-action min-h-[44px] inline-flex items-center gap-2 bg-[var(--surface-muted)] text-[var(--text-muted)] border border-[var(--border)] font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full opacity-70 cursor-not-allowed">
                                    <span>Tautan Belum Tersedia</span>
                                </button>
                                <p class="w-full text-[11px] text-[var(--text-muted)] font-body leading-snug">
                                    Tautan toko GrabFood Nucomu belum diatur di pengaturan admin.
                                </p>
                                @else
                                <button type="button" disabled 
                                   class="layanan-btn-action min-h-[44px] inline-flex items-center gap-2 bg-[var(--surface-muted)] text-[var(--text-muted)] border border-[var(--border)] font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full opacity-60 cursor-not-allowed">
                                    <span>Sedang Tutup</span>
                                </button>
                                @endif
                            </div>
                        </div>

                        <!-- Visual Kanan: Foto Arch/Dome Kopi Latte -->
                        <div class="layanan-card-media w-[5.9375rem] h-[8.4375rem] sm:w-[6.875rem] sm:h-[9.6875rem] rounded-l-full overflow-hidden shrink-0 ring-1 ring-[var(--border)] ring-offset-2 ring-offset-[var(--surface-solid)] shadow-sm group-hover:scale-105 group-hover:rotate-1 transition-all duration-500 self-center">
                            <img src="{{ asset('images/nucomu/latte_grabfood.jpg') }}" 
                                 alt="Kopi Latte Nucomu di GrabFood" 
                                 class="w-full h-full object-cover" 
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL DETAIL RESERVASI -->
            <div id="layanan-detail-panel" 
                 role="region" 
                 aria-labelledby="layanan-detail-title"
                 aria-hidden="true"
                 class="layanan-detail-wrapper hidden col-span-1 md:col-span-2 {{ $orderModeZendo ? 'lg:col-span-3' : 'lg:col-span-2' }} order-2 lg:order-4 transition-all duration-400 ease-out overflow-hidden">
                
                <div id="layanan-detail-card" 
                     class="relative bg-[var(--surface-solid)] bg-[image:var(--glow)] rounded-[20px] p-6 sm:p-7 lg:p-7 border border-[var(--border)] shadow-[var(--shadow)]">
                    
                    <!-- Notch Penunjuk ke Kartu 1 -->
                    <div id="layanan-panel-notch" 
                         class="absolute -top-2.5 w-5 h-5 bg-[var(--surface-solid)] border-t border-l border-[var(--border)] transform rotate-45 -translate-x-1/2 z-10 transition-all duration-300" 
                         aria-hidden="true"></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6 lg:gap-5 xl:gap-7 items-start">
                        
                        <!-- KOLOM 1: JUDUL & AKSI FORM RESERVASI -->
                        <div class="lg:col-span-3 space-y-3.5 pr-0 lg:pr-3.5 xl:pr-5 lg:border-r lg:border-[var(--border-soft)] flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block mb-1.5">
                                    01 / RESERVASI
                                </span>
                                <h3 id="layanan-detail-title" class="font-body text-xl sm:text-[22px] font-semibold text-[var(--text)] leading-snug tracking-tight">
                                    Reservasi Meja &amp; Acara Privat
                                </h3>
                                <p class="font-body text-xs text-[var(--text-muted)] leading-relaxed font-normal mt-2">
                                    Pesan meja khusus untuk kebutuhan kerja tim, ulang tahun, gathering, atau momen intim bersama pasangan agar kepastian tempat terjaga tanpa perlu khawatir kehabisan area favorit.
                                </p>
                            </div>

                            <div class="pt-1">
                                <button type="button" 
                                        id="btn-layanan-open-reservation"
                                        onclick="openReservationWithCurrentCategory()" 
                                        class="w-full min-h-[2.625rem] inline-flex items-center justify-center gap-2 bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-full shadow-md hover:shadow-lg transition-all duration-200 active:scale-95 focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--surface-solid)]">
                                    <span>Buka Form Reservasi Meja</span>
                                    <svg class="w-4 h-4 text-current" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                    </svg>
                                </button>
                                <span class="text-[10.5px] text-[var(--text-muted)] font-medium font-body flex items-center justify-center gap-1.5 mt-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]" aria-hidden="true"></span>
                                    <span>Konfirmasi cepat via WhatsApp</span>
                                </span>
                            </div>
                        </div>

                        <!-- KOLOM 2: PILIHAN KATEGORI ACARA & CHECKLIST -->
                        <div class="lg:col-span-3 space-y-3 pt-6 md:pt-0 px-0 md:px-4 lg:px-3.5 xl:px-5 lg:border-r lg:border-[var(--border-soft)]">
                            <div>
                                <span class="text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block mb-2">
                                    PILIHAN KATEGORI ACARA
                                </span>

                                @if($layananEventCategories->isNotEmpty())
                                    <div class="grid grid-cols-2 gap-1.5 sm:gap-2 mb-2.5" role="tablist" aria-label="Pilihan Kategori Acara">
                                        @foreach($layananEventCategories as $cat)
                                            @php
                                                $catSlug = $cat->slug;
                                                $isFirstCat = $loop->first;
                                            @endphp
                                            <button type="button"
                                                    id="layanan-chip-{{ $catSlug }}"
                                                    data-layanan-cat="{{ $catSlug }}"
                                                    data-layanan-name="{{ $cat->name }}"
                                                    role="tab"
                                                    aria-selected="{{ $isFirstCat ? 'true' : 'false' }}"
                                                    aria-controls="layanan-desc-{{ $catSlug }}"
                                                    onclick="selectLayananCategoryChip('{{ $catSlug }}')"
                                                    class="layanan-chip w-full min-h-[2.25rem] sm:min-h-[2.375rem] px-1 sm:px-2 py-1.5 sm:py-2 rounded-full text-[9.5px] sm:text-[11px] xl:text-xs font-semibold tracking-tight sm:tracking-normal uppercase transition-all duration-200 {{ $isFirstCat ? 'bg-[var(--accent-solid)] text-[var(--accent-solid-text)] shadow-sm' : 'bg-[var(--badge-bg)] border border-[var(--border)] text-[var(--text-muted)] hover:border-[var(--card-hover-border)] hover:text-[var(--text)]' }} focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--surface-solid)] inline-flex items-center justify-center text-center whitespace-nowrap">
                                                Paket {{ $cat->name }}
                                            </button>
                                        @endforeach
                                    </div>

                                    <div class="rounded-xl bg-[var(--badge-bg)] border border-[var(--border-soft)] p-2.5 sm:p-3 transition-all duration-300 mb-2.5">
                                        @foreach($layananEventCategories as $cat)
                                            @php
                                                $catSlug = $cat->slug;
                                                $isFirstCat = $loop->first;
                                            @endphp
                                            <div id="layanan-desc-{{ $catSlug }}"
                                                 data-layanan-desc="{{ $catSlug }}"
                                                 class="layanan-cat-desc transition-opacity duration-300 {{ $isFirstCat ? '' : 'hidden opacity-0' }}">
                                                <p class="text-[11px] sm:text-xs text-[var(--text-secondary)] font-body leading-snug">
                                                    {{ $cat->description ?: ($cat->subtitle ?: $cat->title) }}
                                                </p>
                                            </div>
                                        @endforeach
                                        @if($layananPkgList->isNotEmpty())
                                            <span class="block text-[10px] text-[var(--text-muted)] font-body mt-1.5">
                                                Rincian dan pilihan {{ $layananPkgList->implode(', ') }} dapat dipilih langsung di formulir reservasi.
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <ul class="space-y-2 text-[11px] sm:text-xs text-[var(--text-secondary)] font-body" aria-label="Keunggulan Reservasi">
                                    <li class="flex items-center gap-2">
                                        <span class="w-4 h-4 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] flex items-center justify-center text-[var(--text)] shrink-0" aria-hidden="true">
                                            <svg class="w-2.5 h-2.5 text-current" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                        </span>
                                        <span>Bebas pilih area Indoor AC sejuk atau Outdoor Garden asri</span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="w-4 h-4 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] flex items-center justify-center text-[var(--text)] shrink-0" aria-hidden="true">
                                            <svg class="w-2.5 h-2.5 text-current" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                        </span>
                                        <span>Dukungan penataan meja, bunga, &amp; ucapan personal khusus</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- KOLOM 3: CARA RESERVASI -->
                        <div class="lg:col-span-3 space-y-3 pt-6 md:pt-0 px-0 md:px-4 lg:px-3.5 xl:px-5 lg:border-r lg:border-[var(--border-soft)]">
                            <div>
                                <span class="text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block mb-2.5">
                                    CARA RESERVASI
                                </span>
                                
                                <div class="relative pl-6 space-y-3">
                                    <div class="absolute left-2.5 top-2.5 bottom-2.5 w-[1px] bg-[var(--border)]" aria-hidden="true"></div>

                                    <div class="relative flex items-start gap-2.5">
                                        <span class="absolute -left-6 top-0.5 w-5 h-5 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-[10px] font-bold flex items-center justify-center shrink-0 font-body z-10 shadow-sm">
                                            1
                                        </span>
                                        <div>
                                            <h4 class="text-xs font-semibold text-[var(--text)] font-body">Pilih Paket</h4>
                                            <p class="text-[10.5px] text-[var(--text-muted)] font-body leading-snug mt-0.5">
                                                Tentukan kebutuhan momen Bridal, Birthday, atau Meja Reguler.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="relative flex items-start gap-2.5">
                                        <span class="absolute -left-6 top-0.5 w-5 h-5 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-[10px] font-bold flex items-center justify-center shrink-0 font-body z-10 shadow-sm">
                                            2
                                        </span>
                                        <div>
                                            <h4 class="text-xs font-semibold text-[var(--text)] font-body">Isi Formulir</h4>
                                            <p class="text-[10.5px] text-[var(--text-muted)] font-body leading-snug mt-0.5">
                                                Lengkapi data nama, WhatsApp, tanggal, jam, &amp; jumlah tamu.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="relative flex items-start gap-2.5">
                                        <span class="absolute -left-6 top-0.5 w-5 h-5 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-[10px] font-bold flex items-center justify-center shrink-0 font-body z-10 shadow-sm">
                                            3
                                        </span>
                                        <div>
                                            <h4 class="text-xs font-semibold text-[var(--text)] font-body">Konfirmasi WhatsApp</h4>
                                            <p class="text-[10.5px] text-[var(--text-muted)] font-body leading-snug mt-0.5">
                                                Rincian terkirim ke WhatsApp resmi Nucomu untuk finalisasi meja.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- KOLOM 4: FOTO MEJA CAFE NUCOMU -->
                        <div class="lg:col-span-3 pt-6 md:pt-0 w-full flex items-center justify-center self-center">
                            <div class="relative w-full aspect-square max-w-[13.75rem] sm:max-w-[17.5rem] lg:max-w-none rounded-[1.375rem] overflow-hidden border border-[var(--border)] shadow-sm group select-none bg-[var(--media-bg)]">
                                
                                <img id="layanan-photo-img"
                                     src="{{ asset('images/facilities/indoor-1.png') }}" 
                                     alt="Area Indoor Nucomu Cafe — Meja dan kursi kayu dengan dinding poster minimalis" 
                                     class="w-full h-full object-cover object-center select-none pointer-events-none" 
                                     loading="lazy">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-black/20 pointer-events-none" aria-hidden="true"></div>

                                <div class="absolute top-2.5 sm:top-3 left-2.5 sm:left-3 z-10 bg-[var(--glass-surface-bg)] backdrop-blur-[2px] rounded-xl sm:rounded-2xl p-1.5 sm:p-2 border border-[var(--border)] shadow-sm flex flex-col items-center justify-center pointer-events-none" aria-hidden="true">
                                    <img src="{{ asset('images/nucomu/nucomu_logo_icon.png') }}" alt="Nucomu Logo" class="w-4 h-4 sm:w-5 sm:h-5 object-contain dark:brightness-0 dark:invert">
                                    <span class="text-[7.5px] sm:text-[8px] font-black text-[var(--text)] tracking-[0.16em] uppercase mt-0.5 font-body leading-none">NUCOMU</span>
                                </div>

                                <button type="button"
                                        id="btn-layanan-photo-prev"
                                        onclick="event.stopPropagation(); prevLayananPhoto()"
                                        aria-label="Foto Sebelumnya"
                                        title="Foto Sebelumnya"
                                        class="absolute left-2.5 sm:left-3 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-9 sm:h-9 rounded-full bg-black/60 hover:bg-black/85 text-white flex items-center justify-center backdrop-blur-[2px] transition-all duration-200 cursor-pointer shadow-md active:scale-90 focus:outline-none focus:ring-2 focus:ring-white">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                                    </svg>
                                </button>

                                <button type="button"
                                        id="btn-layanan-photo-next"
                                        onclick="event.stopPropagation(); nextLayananPhoto()"
                                        aria-label="Foto Berikutnya"
                                        title="Foto Berikutnya"
                                        class="absolute right-2.5 sm:right-3 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-9 sm:h-9 rounded-full bg-black/60 hover:bg-black/85 text-white flex items-center justify-center backdrop-blur-[2px] transition-all duration-200 cursor-pointer shadow-md active:scale-90 focus:outline-none focus:ring-2 focus:ring-white">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                    </svg>
                                </button>

                                <div role="button"
                                     tabindex="0"
                                     onclick="toggleLayananPhotoArea()"
                                     onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();toggleLayananPhotoArea();}"
                                     class="group/pill min-h-[48px] w-[calc(100%-1.25rem)] sm:w-[calc(100%-1.5rem)] text-left absolute bottom-2.5 sm:bottom-3 left-2.5 sm:left-3 z-20 bg-[var(--glass-surface-bg)] backdrop-blur-[2px] rounded-[14px] p-2 sm:p-2.5 shadow-md border border-[var(--border)] flex items-center justify-between gap-2 cursor-pointer transition-all duration-200"
                                     aria-label="Ganti ke Area Outdoor">
                                    
                                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                                        <div class="w-7 h-7 sm:w-7.5 sm:h-7.5 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] flex items-center justify-center shrink-0 shadow-sm group-hover/pill:scale-105 transition-transform" aria-hidden="true">
                                            <svg class="w-3.5 h-3.5 text-current" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8h13a3 3 0 013 3v2a3 3 0 01-3 3H3m0-8v8m0-8h-1a1 1 0 00-1 1v6a1 1 0 001 1h1m0 0v2a1 1 0 001 1h11a1 1 0 001-1v-2M6 4v2m4-2v2m4-2v2"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5">
                                                <h5 id="layanan-photo-title" class="text-xs sm:text-[12.5px] font-bold text-[var(--text)] font-body leading-tight truncate">
                                                    Area Indoor
                                                </h5>
                                                <span id="layanan-photo-counter" class="text-[9.5px] text-[var(--text-muted)] font-semibold font-body">1/2</span>
                                            </div>
                                            <p id="layanan-photo-subtitle" class="text-[10px] text-[var(--text-muted)] font-body leading-tight truncate">
                                                Bebas pilih area Indoor AC sejuk
                                            </p>
                                        </div>
                                    </div>

                                    <button type="button" 
                                            id="btn-toggle-layanan-area"
                                            onclick="event.stopPropagation(); toggleLayananPhotoArea()"
                                            title="Ganti ke Area Outdoor"
                                            aria-label="Ganti ke Area Outdoor"
                                            class="w-7 h-7 sm:w-7.5 sm:h-7.5 rounded-full bg-[var(--badge-bg)] group-hover/pill:bg-[var(--accent-solid)] text-[var(--text)] group-hover/pill:text-[var(--accent-solid-text)] border border-[var(--border)] group-hover/pill:border-[var(--accent-solid)] flex items-center justify-center shrink-0 transition-all duration-200 cursor-pointer shadow-sm active:scale-90 focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)]">
                                        <svg id="icon-toggle-layanan-area" class="w-3.5 h-3.5 transition-transform duration-200 group-hover/pill:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
    </div><!-- /.layanan-desktop-wrap -->

    <!-- MOBILE RESERVATION BOTTOM SHEET (< 768px ONLY — Editorial Art Direction) -->
    <div id="layanan-mobile-sheet"
         role="dialog"
         aria-modal="true"
         aria-labelledby="layanan-sheet-title"
         aria-hidden="true"
         class="fixed inset-0 z-[85] hidden md:hidden pointer-events-none">
        <div id="layanan-mobile-sheet-backdrop"
             onclick="closeLayananMobileSheet()"
             class="fixed inset-0 bg-black/55 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-250"></div>

        <div id="layanan-mobile-sheet-panel"
             class="fixed inset-x-0 bottom-0 z-10 w-full max-h-[88dvh] bg-[#FAFAF9] dark:bg-[var(--surface-solid)] text-[#191919] dark:text-[var(--text)] rounded-t-[24px] border-t border-[#E0E0DE] dark:border-[var(--border)] shadow-[0_-16px_40px_rgba(25,25,25,0.16)] flex flex-col overflow-hidden transform translate-y-full transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] font-body pointer-events-auto">
            <!-- Handle & Editorial Sheet Header -->
            <div class="pt-3 pb-3.5 px-5 border-b border-[#E5E4E0] dark:border-[var(--border-soft)] bg-[#F5F5F3] dark:bg-[var(--surface-strong-solid)] shrink-0">
                <div class="w-8 h-[3px] rounded-full bg-[#D0D0CE] dark:bg-[var(--border-strong)] mx-auto mb-3" aria-hidden="true"></div>
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-[#686868] dark:text-[var(--text-muted)]">
                            01 &middot; RESERVASI MEJA
                        </span>
                        <h3 id="layanan-sheet-title" class="font-heading text-[24px] font-semibold text-[#191919] dark:text-[var(--text)] leading-[1.12] mt-1">
                            Reservasi Meja &amp; Acara Privat
                        </h3>
                    </div>
                    <button type="button"
                            id="btn-layanan-sheet-close"
                            onclick="closeLayananMobileSheet()"
                            aria-label="Tutup detail reservasi"
                            class="w-11 h-11 -mr-1 rounded-full border border-[#E0E0DE] dark:border-[var(--border)] text-[#191919] dark:text-[var(--text)] hover:bg-[#191919] hover:text-white flex items-center justify-center shrink-0 transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">close</span>
                    </button>
                </div>
            </div>

            <!-- Scrollable Editorial Sheet Content -->
            <div class="flex-1 min-h-0 overflow-y-auto px-5 py-4 space-y-5">
                <div class="nu-sheet-stagger">
                    <p class="text-[13.5px] text-[#454545] dark:text-[var(--text-muted)] leading-relaxed">
                        Siapkan meja khusus untuk kerja tim, ulang tahun, bridal, gathering, maupun momen intim di ruang Nucomu yang nyaman.
                    </p>
                </div>

                <!-- Keunggulan Reservasi (Hairline Editorial List — no boxes) -->
                <div class="nu-sheet-stagger pt-4 border-t border-[#E5E4E0] dark:border-[var(--border-soft)] space-y-2">
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-[#686868] dark:text-[var(--text-muted)]">
                        Keunggulan Layanan
                    </span>
                    <ul class="space-y-2 text-[13px] text-[#30302D] dark:text-[var(--text-secondary)]">
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#191919] dark:text-[var(--text)] font-semibold shrink-0" aria-hidden="true">&mdash;</span>
                            <span>Bebas pilih area Indoor AC sejuk atau Outdoor Garden asri</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#191919] dark:text-[var(--text)] font-semibold shrink-0" aria-hidden="true">&mdash;</span>
                            <span>Dukungan penataan meja, bunga, &amp; ucapan personal khusus</span>
                        </li>
                    </ul>
                </div>

                <!-- Pilihan Kategori Acara & Paket Harga -->
                @if($layananEventCategories->isNotEmpty())
                <div class="nu-sheet-stagger pt-4 border-t border-[#E5E4E0] dark:border-[var(--border-soft)] space-y-3">
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-[#686868] dark:text-[var(--text-muted)]">
                        Kategori Acara &amp; Paket
                    </span>
                    <div class="flex items-center gap-2 border-b border-[#E5E4E0] dark:border-[var(--border-soft)] pb-2.5" role="tablist" aria-label="Pilih Kategori Acara">
                        @foreach($layananEventCategories as $cat)
                            @php
                                $catSlug = $cat->slug;
                                $isFirstCat = $loop->first;
                            @endphp
                            <button type="button"
                                    id="layanan-sheet-chip-{{ $catSlug }}"
                                    data-layanan-cat="{{ $catSlug }}"
                                    data-layanan-name="{{ $cat->name }}"
                                    role="tab"
                                    aria-selected="{{ $isFirstCat ? 'true' : 'false' }}"
                                    onclick="selectLayananCategoryChip('{{ $catSlug }}')"
                                    class="layanan-sheet-chip min-h-[44px] px-4 py-1.5 rounded-full text-xs font-semibold tracking-wide transition-colors {{ $isFirstCat ? 'bg-[#191919] text-[#FAFAF9] dark:bg-[var(--accent-solid)] dark:text-[var(--accent-solid-text)]' : 'bg-transparent border border-[#E0E0DE] dark:border-[var(--border)] text-[#686868] dark:text-[var(--text-muted)]' }} cursor-pointer">
                                Paket {{ $cat->name }}
                            </button>
                        @endforeach
                    </div>

                    @foreach($layananEventCategories as $cat)
                        @php
                            $catSlug = $cat->slug;
                            $isFirstCat = $loop->first;
                            $sheetPackages = $cat->relationLoaded('applicablePackages')
                                ? $cat->getRelation('applicablePackages')
                                : $cat->filterApplicablePackages($layananAllPackages);
                        @endphp
                        <div data-layanan-sheet-desc="{{ $catSlug }}"
                             class="layanan-sheet-cat-panel space-y-2.5 {{ $isFirstCat ? '' : 'hidden' }}">
                            <p class="text-[12.5px] text-[#454545] dark:text-[var(--text-secondary)] leading-snug">
                                {{ $cat->description ?: ($cat->subtitle ?: $cat->title) }}
                            </p>
                            @if($sheetPackages->isNotEmpty())
                                <div class="divide-y divide-[#E5E4E0] dark:divide-[var(--border-soft)] border-t border-[#E5E4E0] dark:border-[var(--border-soft)]">
                                    @foreach($sheetPackages as $pkg)
                                        <div class="py-2.5 flex items-baseline justify-between gap-3">
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <span class="text-[13px] font-semibold text-[#191919] dark:text-[var(--text)]">{{ $pkg->name }}</span>
                                                    @if($pkg->badge)
                                                        <span class="text-[10px] font-medium text-[#686868] dark:text-[var(--text-muted)]">&middot; {{ $pkg->badge }}</span>
                                                    @endif
                                                </div>
                                                @if($pkg->description)
                                                    <p class="text-[11.5px] text-[#686868] dark:text-[var(--text-muted)] leading-snug mt-0.5">{{ $pkg->description }}</p>
                                                @endif
                                            </div>
                                            <span class="text-[13px] font-semibold text-[#191919] dark:text-[var(--text)] shrink-0 tabular-nums">{{ $pkg->display_price }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @endif

                <!-- Cara Reservasi Ringkas 3 Langkah -->
                <div class="nu-sheet-stagger pt-4 border-t border-[#E5E4E0] dark:border-[var(--border-soft)] space-y-2">
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-[#686868] dark:text-[var(--text-muted)]">
                        Cara Reservasi
                    </span>
                    <ol class="space-y-1.5 text-[12.5px] leading-snug">
                        <li class="flex items-baseline gap-2.5">
                            <span class="text-[10px] font-semibold tabular-nums text-[#8A8A86]">01</span>
                            <span><strong class="text-[#191919] dark:text-[var(--text)] font-semibold">Pilih Paket</strong> <span class="text-[#686868] dark:text-[var(--text-muted)]">&mdash; Bridal, Birthday, atau Meja Reguler.</span></span>
                        </li>
                        <li class="flex items-baseline gap-2.5">
                            <span class="text-[10px] font-semibold tabular-nums text-[#8A8A86]">02</span>
                            <span><strong class="text-[#191919] dark:text-[var(--text)] font-semibold">Isi Formulir</strong> <span class="text-[#686868] dark:text-[var(--text-muted)]">&mdash; Data tamu, tanggal, jam, &amp; pilihan area.</span></span>
                        </li>
                        <li class="flex items-baseline gap-2.5">
                            <span class="text-[10px] font-semibold tabular-nums text-[#8A8A86]">03</span>
                            <span><strong class="text-[#191919] dark:text-[var(--text)] font-semibold">Konfirmasi WhatsApp</strong> <span class="text-[#686868] dark:text-[var(--text-muted)]">&mdash; Rincian otomatis dikirim ke WhatsApp resmi.</span></span>
                        </li>
                    </ol>
                </div>
            </div>

            <!-- Sticky Bottom CTA with Safe Area -->
            <div class="shrink-0 px-5 pt-3 border-t border-[#E5E4E0] dark:border-[var(--border-soft)] bg-[#FAFAF9] dark:bg-[var(--surface-solid)]"
                 style="padding-bottom: max(1rem, env(safe-area-inset-bottom, 0px));">
                <button type="button"
                        id="btn-layanan-sheet-open-reservation"
                        onclick="openReservationFromMobileSheet()"
                        class="w-full min-h-[46px] inline-flex items-center justify-center gap-2.5 bg-[#191919] hover:bg-[#30302D] dark:bg-[var(--accent-solid)] dark:text-[var(--accent-solid-text)] text-[#FAFAF9] text-xs font-semibold tracking-wider uppercase px-5 py-3 rounded-full active:scale-98 transition-all cursor-pointer">
                    <span>Buka Form Reservasi Meja</span>
                    <svg class="w-4 h-4 text-current" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Data Foto Asli Nucomu untuk Galeri Area Indoor & Outdoor (Sinkron Database Fasilitas) -->
    @php
        $defaultLayananIndoor = [
            [
                'src' => asset('images/facilities/indoor-1.png'),
                'alt' => 'Area Indoor Nucomu Cafe — Meja dan kursi kayu dengan dinding poster minimalis',
                'title' => 'Area Indoor',
                'subtitle' => 'Area Indoor Utama — Meja & Kursi Kayu',
            ],
            [
                'src' => asset('images/facilities/indoor-2.png'),
                'alt' => 'Sudut Sofa Indoor Nucomu Cafe — Sofa empuk, meja kayu, dan jendela',
                'title' => 'Area Indoor',
                'subtitle' => 'Sudut Sofa Indoor — Area Santai & Nyaman',
            ],
        ];
        $defaultLayananOutdoor = [
            [
                'src' => asset('images/facilities/outdoor-1.png'),
                'alt' => 'Area Outdoor Nucomu Cafe — Halaman terbuka berpaving dengan meja dan tanaman hijau',
                'title' => 'Area Outdoor',
                'subtitle' => 'Area Outdoor Terbuka — Halaman & Tanaman Hijau',
            ],
            [
                'src' => asset('images/facilities/outdoor-2.png'),
                'alt' => 'Area Semi-Outdoor Nucomu Cafe — Teras beratap dengan meja kayu dan meja bar',
                'title' => 'Area Outdoor',
                'subtitle' => 'Area Semi-Outdoor — Teras Beratap & Bar Tinggi',
            ],
        ];

        $layananIndoorPhotos = $defaultLayananIndoor;
        $layananOutdoorPhotos = $defaultLayananOutdoor;

        if (isset($dbFacilities) && $dbFacilities->isNotEmpty()) {
            $indoorFacility = $dbFacilities->first(fn ($f) => strtolower((string) ($f->slug ?? $f->tab_name ?? '')) === 'indoor');
            if ($indoorFacility && ! empty($indoorFacility->formatted_photos)) {
                $layananIndoorPhotos = array_map(static fn (array $p): array => [
                    'src' => $p['src'],
                    'alt' => $p['alt'],
                    'title' => $indoorFacility->title ?: 'Area Indoor',
                    'subtitle' => $p['caption'] ?: 'Bebas pilih area Indoor AC sejuk',
                ], $indoorFacility->formatted_photos);
            }

            $outdoorFacility = $dbFacilities->first(fn ($f) => strtolower((string) ($f->slug ?? $f->tab_name ?? '')) === 'outdoor');
            if ($outdoorFacility && ! empty($outdoorFacility->formatted_photos)) {
                $layananOutdoorPhotos = array_map(static fn (array $p): array => [
                    'src' => $p['src'],
                    'alt' => $p['alt'],
                    'title' => $outdoorFacility->title ?: 'Area Outdoor',
                    'subtitle' => $p['caption'] ?: 'Bebas pilih area Outdoor Garden asri',
                ], $outdoorFacility->formatted_photos);
            }
        }
    @endphp
    <script>
        window.NUCOMU_LAYANAN_PHOTOS = @json([
            'indoor' => $layananIndoorPhotos,
            'outdoor' => $layananOutdoorPhotos,
        ]);
    </script>

    <!-- Interactive Card Click Ripple & Tactile Feedback Animation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.layanan-interactive-card');
            
            function triggerCardRipple(e, card) {
                const rect = card.getBoundingClientRect();
                const x = (e && typeof e.clientX === 'number' && e.clientX > 0) ? (e.clientX - rect.left) : (rect.width / 2);
                const y = (e && typeof e.clientY === 'number' && e.clientY > 0) ? (e.clientY - rect.top) : (rect.height / 2);
                const size = Math.max(rect.width, rect.height) * 2.2;
                
                const ripple = document.createElement('span');
                ripple.className = 'layanan-card-ripple';
                ripple.style.width = size + 'px';
                ripple.style.height = size + 'px';
                ripple.style.left = (x - size / 2) + 'px';
                ripple.style.top = (y - size / 2) + 'px';
                
                card.appendChild(ripple);
                card.classList.add('is-clicked');
                
                setTimeout(function() {
                    if (ripple.parentNode) {
                        ripple.remove();
                    }
                    card.classList.remove('is-clicked');
                }, 650);
            }

            cards.forEach(function(card) {
                card.addEventListener('click', function(e) {
                    const isInsideAction = e.target.closest('button, a, input, select, textarea');
                    if (isInsideAction) return;

                    // On mobile (< 768px), only CTA buttons/links trigger navigation/modals to prevent accidental triggers while scrolling
                    if (window.innerWidth < 768) return;

                    triggerCardRipple(e, this);

                    // Card-level primary actions on desktop when clicking the card itself
                    if (this.id === 'layanan-card-reservasi') {
                        if (typeof window.toggleLayananDetailPanel === 'function') {
                            window.toggleLayananDetailPanel();
                        }
                    } else if (this.classList.contains('layanan-anim-card-2')) {
                        if (typeof window.setModalProcessMethod === 'function' && typeof window.openCartModal === 'function') {
                            window.setModalProcessMethod('zendo');
                            window.openCartModal();
                        }
                    } else if (this.classList.contains('layanan-anim-card-3')) {
                        var link = this.querySelector('a');
                        if (link && link.href) {
                            window.open(link.href, link.target || '_blank');
                        }
                    }
                });

                // Keyboard accessible (Enter or Space)
                card.addEventListener('keydown', function(e) {
                    if (window.innerWidth < 768) return;
                    if (e.key === 'Enter' || e.key === ' ') {
                        if (e.target.closest('button, a, input, select, textarea')) return;
                        e.preventDefault();
                        this.click();
                    }
                });
            });

            // Tactile Button Ripple & Press Animation on all 3 action buttons
            const actionBtns = document.querySelectorAll('.layanan-btn-action');
            actionBtns.forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    const rect = btn.getBoundingClientRect();
                    const x = (e && typeof e.clientX === 'number' && e.clientX > 0) ? (e.clientX - rect.left) : (rect.width / 2);
                    const y = (e && typeof e.clientY === 'number' && e.clientY > 0) ? (e.clientY - rect.top) : (rect.height / 2);
                    const size = Math.max(rect.width, rect.height) * 2.2;
                    
                    const ripple = document.createElement('span');
                    ripple.className = 'btn-action-ripple';
                    ripple.style.width = size + 'px';
                    ripple.style.height = size + 'px';
                    ripple.style.left = (x - size / 2) + 'px';
                    ripple.style.top = (y - size / 2) + 'px';
                    
                    btn.appendChild(ripple);
                    setTimeout(function() {
                        if (ripple.parentNode) {
                            ripple.remove();
                        }
                    }, 550);
                });
            });

            // Mobile Editorial Bands: Single-Run Entrance & Scroll Reveal (< 768px)
            const layananSection = document.getElementById('layanan');
            const editorialBands = layananSection
                ? Array.from(layananSection.querySelectorAll('[data-nu-ed-band]'))
                : [];
            const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (layananSection && editorialBands.length > 0 && window.innerWidth < 768 && !reducedMotion) {
                layananSection.classList.add('nu-ed-anim-ready');

                const revealBandOnce = (band) => {
                    if (!band || band.classList.contains('is-ed-visible')) return;
                    requestAnimationFrame(() => {
                        band.classList.add('is-ed-visible');
                    });
                };

                const revealVisibleBandsInViewport = () => {
                    const vh = window.innerHeight || document.documentElement.clientHeight || 800;
                    editorialBands.forEach((band) => {
                        if (band.classList.contains('is-ed-visible')) return;
                        const r = band.getBoundingClientRect();
                        if (r.height > 0 && r.top < vh * 0.96 && r.bottom > 0) {
                            revealBandOnce(band);
                        }
                    });
                };

                if ('IntersectionObserver' in window) {
                    const bandObserver = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting && (entry.intersectionRatio >= 0.04 || entry.intersectionRect.height >= 24)) {
                                revealBandOnce(entry.target);
                                bandObserver.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: [0, 0.04, 0.16],
                        rootMargin: '0px 0px -2% 0px',
                    });

                    editorialBands.forEach((band) => bandObserver.observe(band));

                    const infoPage = layananSection.closest('.mobile-home-page[data-mobile-page="info"]');
                    if (infoPage && 'MutationObserver' in window) {
                        const infoObserver = new MutationObserver(() => {
                            if (infoPage.classList.contains('is-active-mobile-page')) {
                                requestAnimationFrame(() => {
                                    revealVisibleBandsInViewport();
                                });
                            }
                        });
                        infoObserver.observe(infoPage, { attributes: true, attributeFilter: ['class'] });
                    }

                    // Passive scroll fallback so fast programmatic or touch scrolls never leave bands unrevealed
                    window.addEventListener('scroll', () => {
                        if (document.documentElement.getAttribute('data-mobile-page') === 'info') {
                            revealVisibleBandsInViewport();
                        }
                    }, { passive: true });

                    if (document.documentElement.getAttribute('data-mobile-page') === 'info') {
                        requestAnimationFrame(revealVisibleBandsInViewport);
                    }
                } else {
                    editorialBands.forEach(revealBandOnce);
                }
            }
        });
    </script>
</section>
