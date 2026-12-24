<!-- SECTION 6: UNIFIED REVIEWS SECTION (3D STAGE ANIMATION WITH GOOGLE MAPS CARDS STYLE) -->
@php
    $allReviewsCollection = collect($dynamicReviews ?? []);
    if ($allReviewsCollection->isEmpty()) {
        $allReviewsCollection = collect(config('nucomu.reviews', []))->map(function (array $review) {
            $rawImages = $review['review_images'] ?? (! empty($review['review_image']) ? [$review['review_image']] : []);
            $resolvedImages = collect($rawImages)->filter()->map(function (string $img) {
                return (! str_starts_with($img, 'http://') && ! str_starts_with($img, 'https://')) ? asset(ltrim($img, '/')) : $img;
            })->values()->all();

            return [
                'id' => $review['id'] ?? null,
                'name' => $review['name'] ?? 'Pengunjung Nucomu',
                'handle' => $review['handle'] ?? 'Local Guide · Ulasan',
                'avatar_url' => $review['avatar'] ?? null,
                'rating' => (int) ($review['rating'] ?? 5),
                'content' => $review['comment'] ?? '',
                'order_tag' => $review['order_tag'] ?? 'Menu Nucomu',
                'time_ago' => $review['time_ago'] ?? 'Baru-baru ini',
                'review_image' => $resolvedImages[0] ?? null,
                'review_images' => $resolvedImages,
                'source' => 'google_maps',
            ];
        });
    }
    $reviewsArray = $allReviewsCollection->values()->all();

    $isDarkReviewsTheme = ($siteTheme ?? 'light') === 'dark';

    // Mapping avatar letter background colors (Google Reviews palette for light, monochrome dark slate for dark)
    $avatarPalette = $isDarkReviewsTheme
        ? [
            'D' => '#2A2A2A',
            'K' => '#262626',
            'T' => '#2E2E2E',
            'R' => '#242424',
            'M' => '#303030',
            'A' => '#2B2B2B',
            'F' => '#282828',
            'B' => '#323232',
            'N' => '#252525',
        ]
        : [
            'D' => '#171717',
            'K' => '#303030',
            'T' => '#454545',
            'R' => '#202020',
            'M' => '#686868',
            'A' => '#303030',
            'F' => '#171717',
            'B' => '#454545',
            'N' => '#202020',
        ];
    $defaultAvatarBg = $isDarkReviewsTheme ? '#202020' : '#303030';
@endphp

<style>
    /* ======================================================================
       PALET WARNA SECTION REVIEWS (STRICT MONOCHROME: LIGHT BASIS & DARK OVERRIDE)
       ====================================================================== */
    :root {
        --nucomu-review-star-color: #171717;
        --nucomu-review-star-inactive: #D0D0CE;
    }

    [data-theme="dark"],
    .dark {
        --nucomu-review-star-color: #FFFFFF;
        --nucomu-review-star-inactive: rgba(255, 255, 255, 0.25);
    }

    #reviews {
        --nucomu-bg-page: #FFFFFF;
        --nucomu-bg-container: #FFFFFF;
        --nucomu-fade-edge: #FFFFFF;
        --nucomu-bg-container-fade: rgba(255, 255, 255, 0.78);
        --nucomu-bg-container-transparent: rgba(255, 255, 255, 0);
        --nucomu-border: rgba(17, 17, 17, 0.08);
        --nucomu-container-shadow: 0 2px 10px rgba(17, 17, 17, 0.03);
        --nucomu-text: #171717;
        --nucomu-accent: #454545;
        --nucomu-star: var(--nucomu-review-star-color);
        --nucomu-card-bg: #FFFFFF;
        --nucomu-card-border: #E0E0DE;
        --nucomu-card-shadow: 0 3px 10px rgba(17, 17, 17, 0.07), 0 12px 28px -4px rgba(17, 17, 17, 0.14), 0 20px 38px -8px rgba(17, 17, 17, 0.12);
        --nucomu-card-shadow-active: 0 2px 8px rgba(17, 17, 17, 0.08), 0 14px 30px -4px rgba(17, 17, 17, 0.18), 0 26px 50px -10px rgba(17, 17, 17, 0.18);
        --nucomu-card-shadow-hover: 0 6px 14px rgba(17, 17, 17, 0.10), 0 20px 38px -4px rgba(17, 17, 17, 0.22), 0 32px 60px -10px rgba(17, 17, 17, 0.22);
        --nucomu-btn-secondary-bg: #FFFFFF;
        --nucomu-btn-secondary-border: #D0D0CE;
        --nucomu-btn-secondary-hover: #F5F5F3;
        --nucomu-btn-primary-bg: #171717;
        --nucomu-btn-primary-text: #FFFFFF;
        --nucomu-btn-primary-hover: #303030;

        background-color: var(--nucomu-bg-page);
        color: var(--nucomu-text);
    }

    [data-theme="dark"] #reviews,
    .dark #reviews {
        --nucomu-bg-page: var(--bg-page, #0C0C0C);
        --nucomu-bg-container: rgba(255, 255, 255, 0.03);
        --nucomu-fade-edge: #0E0E0E;
        --nucomu-bg-container-fade: rgba(14, 14, 14, 0.78);
        --nucomu-bg-container-transparent: rgba(14, 14, 14, 0);
        --nucomu-border: var(--border-soft, rgba(255, 255, 255, 0.08));
        --nucomu-container-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
        --nucomu-text: var(--text, #F5F5F5);
        --nucomu-accent: var(--text, #F5F5F5);
        --nucomu-star: var(--nucomu-review-star-color);
        --nucomu-card-bg: #151515;
        --nucomu-card-border: var(--border, rgba(255, 255, 255, 0.14));
        --nucomu-card-shadow: 0 20px 50px rgba(0, 0, 0, 0.60);
        --nucomu-card-shadow-active: 0 24px 56px rgba(0, 0, 0, 0.72);
        --nucomu-card-shadow-hover: 0 28px 64px rgba(0, 0, 0, 0.80);
        --nucomu-btn-secondary-bg: transparent;
        --nucomu-btn-secondary-border: var(--btn-outline, rgba(255, 255, 255, 0.50));
        --nucomu-btn-secondary-hover: rgba(255, 255, 255, 0.08);
        --nucomu-btn-primary-bg: var(--accent-solid, #F5F2EE);
        --nucomu-btn-primary-text: var(--accent-solid-text, #111111);
        --nucomu-btn-primary-hover: var(--accent-solid-hover, #FFFFFF);
    }

    /* ======================================================================
       STAGE CONTAINER & EDGE FADES (BORDER SAMAR AGAR KARTU TERASA LEGA)
       ====================================================================== */
    #reviews .nucomu-reviews-stage {
        background-color: var(--nucomu-bg-container);
        border: 1px solid var(--nucomu-border);
        padding-top: 18px;
        padding-bottom: 18px;
        box-shadow: var(--nucomu-container-shadow);
    }

    #reviews .nucomu-reviews-fade-left {
        background: linear-gradient(
            to right,
            var(--nucomu-fade-edge) 0%,
            var(--nucomu-bg-container-fade) 48%,
            var(--nucomu-bg-container-transparent) 100%
        );
    }

    #reviews .nucomu-reviews-fade-right {
        background: linear-gradient(
            to left,
            var(--nucomu-fade-edge) 0%,
            var(--nucomu-bg-container-fade) 48%,
            var(--nucomu-bg-container-transparent) 100%
        );
    }

    @media (min-width: 640px) {
        #reviews .nucomu-reviews-stage {
            padding-top: 18px;
            padding-bottom: 20px;
        }
    }

    @media (min-width: 1024px) {
        #reviews .nucomu-reviews-stage {
            padding-top: 20px;
            padding-bottom: 22px;
        }
    }

    /* ======================================================================
       REVIEWS CAROUSEL STAGE (3 KARTU AKTIF DEPAN + KARTU SAMPING RINGAN)
       ====================================================================== */
    #reviews .nucomu-3d-viewport {
        perspective: none;
    }

    #reviews .nucomu-stage-card {
        background-color: var(--nucomu-card-bg);
        background-image: var(--glow);
        border: 1px solid var(--nucomu-card-border);
        box-shadow: var(--nucomu-card-shadow);
        color: var(--nucomu-text);
        transition:
            transform 300ms ease,
            opacity 300ms ease,
            filter 300ms ease,
            box-shadow 300ms ease;
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    #reviews .nucomu-stage-card:only-child {
        transform: translate3d(0%, 0px, 0px) !important;
    }

    /* 1. ACTIVE CENTER CARD (Kartu Aktif Tengah) */
    #reviews .nucomu-stage-card.is-front-center {
        z-index: 32;
        opacity: 1;
        filter: none;
        transform: translate3d(0%, 0px, 0px) scale(1);
        box-shadow: var(--nucomu-card-shadow-active);
    }

    /* 2. FRONT LEFT CARD (Kartu Aktif Kiri - Pop Up Sejajar) */
    #reviews .nucomu-stage-card.is-front-left {
        z-index: 30;
        opacity: 1;
        filter: none;
        transform: translate3d(calc(-100% - 20px), 0px, 0px) scale(1);
        box-shadow: var(--nucomu-card-shadow-active);
    }

    /* 3. FRONT RIGHT CARD (Kartu Aktif Kanan - Pop Up Sejajar) */
    #reviews .nucomu-stage-card.is-front-right {
        z-index: 30;
        opacity: 1;
        filter: none;
        transform: translate3d(calc(100% + 20px), 0px, 0px) scale(1);
        box-shadow: var(--nucomu-card-shadow-active);
    }

    /* 4. STACKED LEFT CARD (Kartu Tepi Kiri - Tanpa Blur) */
    #reviews .nucomu-stage-card.is-stack-left {
        z-index: 15;
        opacity: 0.35;
        filter: none;
        transform: translate3d(calc(-193% - 36px), 0px, 0px) scale(0.86);
        box-shadow: var(--nucomu-card-shadow);
    }

    /* 5. STACKED RIGHT CARD (Kartu Tepi Kanan - Tanpa Blur) */
    #reviews .nucomu-stage-card.is-stack-right {
        z-index: 15;
        opacity: 0.35;
        filter: none;
        transform: translate3d(calc(193% + 36px), 0px, 0px) scale(0.86);
        box-shadow: var(--nucomu-card-shadow);
    }

    /* HOVER INTERACTION ON DESKTOP ONLY */
    @media (hover: hover) and (min-width: 1024px) {
        #reviews .nucomu-stage-card.is-front-center:hover {
            transform: translate3d(0%, -4px, 0px) scale(1.01);
            box-shadow: var(--nucomu-card-shadow-hover);
        }
        #reviews .nucomu-stage-card.is-front-left:hover {
            opacity: 1;
            transform: translate3d(calc(-100% - 20px), -4px, 0px) scale(1.01);
            box-shadow: var(--nucomu-card-shadow-hover);
        }
        #reviews .nucomu-stage-card.is-front-right:hover {
            opacity: 1;
            transform: translate3d(calc(100% + 20px), -4px, 0px) scale(1.01);
            box-shadow: var(--nucomu-card-shadow-hover);
        }
        #reviews .nucomu-stage-card.is-stack-left:hover {
            opacity: 0.65;
            transform: translate3d(calc(-193% - 36px), -3px, 0px) scale(0.88);
        }
        #reviews .nucomu-stage-card.is-stack-right:hover {
            opacity: 0.65;
            transform: translate3d(calc(193% + 36px), -3px, 0px) scale(0.88);
        }
    }

    /* ALL OTHER CARDS HIDDEN IN BACKGROUND */
    #reviews .nucomu-stage-card.is-hidden-left,
    #reviews .nucomu-stage-card.is-hidden-right {
        z-index: 1;
        opacity: 0;
        pointer-events: none;
        transform: translate3d(0%, 15px, 0px) scale(0.7);
    }

    /* RESPONSIVE ON TABLET */
    @media (max-width: 1023px) {
        #reviews .nucomu-stage-card.is-front-center {
            transform: translate3d(0%, 0px, 0px) scale(1);
            z-index: 32;
            opacity: 1;
            filter: none;
        }
        #reviews .nucomu-stage-card.is-front-left {
            transform: translate3d(calc(-100% - 14px), 0px, 0px) scale(1);
            z-index: 30;
            opacity: 1;
            filter: none;
        }
        #reviews .nucomu-stage-card.is-front-right {
            transform: translate3d(calc(100% + 14px), 0px, 0px) scale(1);
            z-index: 30;
            opacity: 1;
            filter: none;
        }
        #reviews .nucomu-stage-card.is-stack-left,
        #reviews .nucomu-stage-card.is-stack-right {
            opacity: 0;
            pointer-events: none;
            transform: translate3d(0%, 15px, 0px) scale(0.7);
        }
    }

    /* RESPONSIVE ON MOBILE (1 KARTU UTAMA RAPI DI TENGAH + PEEK KIRI KANAN) */
    @media (max-width: 767px) {
        #reviews .nucomu-stage-card.is-front-center {
            transform: translate3d(0%, 0px, 0px) scale(1);
            z-index: 30;
            opacity: 1;
            filter: none;
        }
        #reviews .nucomu-stage-card.is-front-right {
            transform: translate3d(calc(100% + 14px), 0px, 0px) scale(0.94);
            z-index: 20;
            opacity: 0.55;
            filter: none;
        }
        #reviews .nucomu-stage-card.is-front-left {
            transform: translate3d(calc(-100% - 14px), 0px, 0px) scale(0.94);
            z-index: 20;
            opacity: 0.55;
            filter: none;
        }
        #reviews .nucomu-stage-card.is-stack-left,
        #reviews .nucomu-stage-card.is-stack-right {
            opacity: 0;
            pointer-events: none;
            transform: translate3d(0%, 15px, 0px) scale(0.7);
        }
    }

    /* ======================================================================
       SECTION HEADER EDITORIAL (SPLIT DESKTOP 1 BARIS, STACK RATA KIRI MOBILE)
       ====================================================================== */
    #reviews .nucomu-reviews-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 0;
        margin: 0 auto 1.75rem auto;
        padding: 0;
        position: relative;
        z-index: 10;
        opacity: 1;
        filter: none;
        max-width: 65rem;
        width: 100%;
    }

    #reviews .nucomu-reviews-header-left {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        min-width: 0;
        width: 100%;
    }

    #reviews .nucomu-reviews-eyebrow {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        padding-left: 0.12em;
        text-transform: uppercase;
        line-height: 1.2;
        color: var(--text-muted, #B5B5B5);
        margin-bottom: 0.875rem;
    }

    #reviews .nucomu-reviews-header-title {
        font-family: var(--font-heading), Georgia, serif;
        font-size: clamp(2rem, 4vw, 3.25rem);
        font-weight: 700;
        font-style: normal;
        line-height: 1.15;
        letter-spacing: -0.01em;
        color: var(--nucomu-text);
        opacity: 1;
        filter: none;
        margin: 0 auto;
        max-width: none;
        width: 100%;
    }

    #reviews .nucomu-reviews-header-title-accent {
        font-style: italic;
        font-weight: 700;
        color: var(--nucomu-accent);
    }

    #reviews .nucomu-reviews-header-right {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 0.75rem;
        margin-top: 1.125rem;
        width: 100%;
    }

    #reviews .nucomu-review-stars {
        color: var(--nucomu-star);
    }

    #reviews .nucomu-reviews-header-actions {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 0.625rem;
        width: 100%;
    }

    #reviews .nucomu-reviews-btn-secondary,
    #reviews .nucomu-reviews-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4375rem;
        width: auto;
        min-height: 2.5rem;
        padding: 0.5rem 0.875rem;
        border-radius: 9999px;
        font-size: 0.8125rem;
        line-height: 1.25;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition:
            background-color 180ms ease,
            border-color 180ms ease,
            color 180ms ease,
            transform 180ms ease,
            box-shadow 180ms ease;
    }

    #reviews .nucomu-reviews-btn-secondary {
        background-color: var(--nucomu-btn-secondary-bg);
        border: 1px solid var(--nucomu-btn-secondary-border);
        color: var(--nucomu-text);
        font-weight: 500;
    }

    #reviews .nucomu-reviews-btn-secondary:hover {
        background-color: var(--nucomu-btn-secondary-hover);
        border-color: var(--nucomu-btn-secondary-border);
    }

    #reviews .nucomu-reviews-btn-primary {
        background-color: var(--nucomu-btn-primary-bg);
        border: 1px solid var(--nucomu-btn-primary-bg);
        color: var(--nucomu-btn-primary-text);
        font-weight: 600;
        box-shadow: 0 4px 16px -4px rgba(0, 0, 0, 0.45);
    }

    #reviews .nucomu-reviews-btn-primary:hover {
        background-color: var(--nucomu-btn-primary-hover);
        border-color: var(--nucomu-btn-primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 10px 24px -6px rgba(0, 0, 0, 0.55);
    }

    #reviews .nucomu-reviews-btn-primary:active {
        transform: translateY(0);
    }

    #reviews .nucomu-reviews-btn-secondary:focus-visible,
    #reviews .nucomu-reviews-btn-primary:focus-visible,
    #reviews .nucomu-reviews-nav-arrow:focus-visible,
    #reviews .nucomu-reviews-dot:focus-visible,
    #reviews .nucomu-review-readmore:focus-visible {
        outline: 2px solid var(--nucomu-accent);
        outline-offset: 2px;
    }

    #reviews .nucomu-review-readmore {
        color: var(--nucomu-accent);
        background: transparent;
        border: 0;
        padding: 0;
        text-decoration: underline;
        text-underline-offset: 2px;
        border-radius: 3px;
        transition: color 180ms ease;
    }

    #reviews .nucomu-review-readmore:hover {
        color: var(--nucomu-text);
    }

    /* ======================================================================
       KONTROL NAVIGASI CAROUSEL (PANAH OUTLINE + DOTS)
       ====================================================================== */
    #reviews .nucomu-reviews-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-top: 12px;
        padding: 0 16px;
        position: relative;
        z-index: 45;
    }

    #reviews .nucomu-reviews-nav-arrow {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background-color: var(--nucomu-btn-secondary-bg);
        border: 1px solid var(--nucomu-btn-secondary-border);
        color: var(--nucomu-text);
        cursor: pointer;
        transition:
            background-color 180ms ease,
            border-color 180ms ease,
            color 180ms ease,
            transform 180ms ease;
    }

    #reviews .nucomu-reviews-nav-arrow:hover {
        background-color: var(--nucomu-btn-secondary-hover);
        border-color: var(--nucomu-text);
    }

    #reviews .nucomu-reviews-nav-arrow:active {
        transform: scale(0.95);
    }

    #reviews .nucomu-reviews-dots {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 2px;
    }

    #reviews .nucomu-reviews-dot {
        width: 22px;
        height: 36px;
        padding: 0;
        border: 0;
        border-radius: 9999px;
        background: transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    #reviews .nucomu-reviews-dot::before {
        content: "";
        display: block;
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        background-color: var(--nucomu-btn-secondary-border);
        transition: width 220ms ease, background-color 220ms ease;
    }

    #reviews .nucomu-reviews-dot:hover::before {
        background-color: var(--nucomu-text);
    }

    #reviews .nucomu-reviews-dot.is-active {
        width: 28px;
    }

    #reviews .nucomu-reviews-dot.is-active::before {
        width: 18px;
        background-color: var(--nucomu-accent);
    }

    @media (min-width: 640px) {
        #reviews .nucomu-reviews-btn-secondary,
        #reviews .nucomu-reviews-btn-primary {
            min-height: 2.625rem;
            padding: 0.5625rem 1.125rem;
            font-size: 0.84375rem;
        }
    }

    @media (min-width: 768px) {
        #reviews .nucomu-reviews-header {
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 0;
            margin-bottom: 2.25rem;
        }

        #reviews .nucomu-reviews-header-right {
            align-items: center;
            text-align: center;
            width: auto;
            flex-shrink: 0;
        }

        #reviews .nucomu-reviews-header-actions {
            width: auto;
            justify-content: center;
            flex-wrap: nowrap;
        }
    }

    @media (min-width: 1024px) {
        #reviews .nucomu-reviews-header {
            margin-bottom: 2.5rem;
        }

        #reviews .nucomu-reviews-header-title {
            white-space: nowrap;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #reviews .nucomu-stage-card {
            transition: opacity 0.25s ease;
        }
        #reviews .nucomu-reviews-btn-secondary,
        #reviews .nucomu-reviews-btn-primary,
        #reviews .nucomu-reviews-nav-arrow,
        #reviews .nucomu-reviews-dot::before {
            transition: background-color 180ms ease, border-color 180ms ease;
        }
        #reviews .nucomu-reviews-btn-primary:hover,
        #reviews .nucomu-reviews-nav-arrow:active {
            transform: none;
        }
    }

    /* ======================================================================
       MOBILE DUAL-ROW OPPOSITE MARQUEE (< 768px ONLY, STRICT MONOCHROME)
       Desktop stage (>= 768px) remains completely untouched.
       ====================================================================== */
    #reviews .nucomu-reviews-mobile-marquee {
        display: none;
        position: relative;
        width: 100%;
        overflow: hidden;
        border-radius: 1rem;
        border: 1px solid var(--nucomu-border);
        background-color: var(--nucomu-bg-container);
        box-shadow: var(--nucomu-container-shadow);
        padding: 0.625rem 0;
    }

    #reviews .nucomu-mobile-marquee-fade-left,
    #reviews .nucomu-mobile-marquee-fade-right {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 1rem;
        z-index: 20;
        pointer-events: none;
    }

    #reviews .nucomu-mobile-marquee-fade-left {
        left: 0;
        background: linear-gradient(
            to right,
            var(--nucomu-fade-edge) 0%,
            var(--nucomu-bg-container-fade) 45%,
            var(--nucomu-bg-container-transparent) 100%
        );
    }

    #reviews .nucomu-mobile-marquee-fade-right {
        right: 0;
        background: linear-gradient(
            to left,
            var(--nucomu-fade-edge) 0%,
            var(--nucomu-bg-container-fade) 45%,
            var(--nucomu-bg-container-transparent) 100%
        );
    }

    #reviews .nucomu-marquee-rows {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    #reviews .nucomu-marquee-viewport {
        width: 100%;
        overflow: hidden;
    }

    #reviews .nucomu-marquee-track {
        display: flex;
        align-items: stretch;
        width: max-content;
        will-change: transform;
    }

    #reviews .nucomu-marquee-track--left {
        animation: nucomuMarqueeLeft 64s linear infinite;
    }

    #reviews .nucomu-marquee-track--right {
        animation: nucomuMarqueeRight 70s linear infinite;
    }

    #reviews .nucomu-reviews-mobile-marquee.is-paused .nucomu-marquee-track {
        animation-play-state: paused !important;
    }

    #reviews .nucomu-marquee-group {
        display: flex;
        align-items: stretch;
        flex-shrink: 0;
        gap: 0.75rem;
        padding-right: 0.75rem;
    }

    #reviews .nucomu-mobile-marquee-card {
        width: clamp(18rem, 84vw, 21.5rem);
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        border-radius: 0.75rem;
        padding: 0.625rem 0.875rem;
        background-color: #FFFFFF;
        border: 1px solid #E6E6E6;
        box-shadow: 0 2px 8px -4px rgba(36, 36, 36, 0.08);
        color: #242424;
        text-align: left;
    }

    [data-theme="dark"] #reviews .nucomu-mobile-marquee-card,
    .dark #reviews .nucomu-mobile-marquee-card {
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.45);
    }

    @keyframes nucomuMarqueeLeft {
        0% {
            transform: translate3d(0, 0, 0);
        }
        100% {
            transform: translate3d(-50%, 0, 0);
        }
    }

    @keyframes nucomuMarqueeRight {
        0% {
            transform: translate3d(-50%, 0, 0);
        }
        100% {
            transform: translate3d(0, 0, 0);
        }
    }

    @media (hover: hover) {
        #reviews .nucomu-marquee-viewport:hover .nucomu-marquee-track {
            animation-play-state: paused;
        }
    }

    #reviews .nucomu-marquee-viewport:has(:focus-visible) .nucomu-marquee-track {
        animation-play-state: paused;
    }

    @media (max-width: 767px) {
        #reviews {
            --nucomu-bg-page: #FAFAF9;
            --nucomu-fade-edge: #FAFAF9;
            --nucomu-bg-container: #FAFAF9;
            --nucomu-bg-container-fade: rgba(250, 250, 249, 0.85);
            --nucomu-bg-container-transparent: rgba(250, 250, 249, 0);
            padding-top: 2rem;
            border-top: 1px solid #E5E4E0;
        }

        [data-theme="dark"] #reviews,
        .dark #reviews {
            --nucomu-bg-page: var(--bg-page);
            --nucomu-fade-edge: #111111;
            --nucomu-bg-container: var(--bg-section-alt);
            --nucomu-bg-container-fade: rgba(17, 17, 17, 0.85);
            --nucomu-bg-container-transparent: rgba(17, 17, 17, 0);
            border-top-color: var(--border-soft);
        }

        #reviews .nucomu-reviews-header {
            align-items: flex-start;
            text-align: left;
            margin-bottom: 1.125rem;
        }

        #reviews .nucomu-reviews-header-left {
            align-items: flex-start;
            text-align: left;
        }

        #reviews .nucomu-reviews-eyebrow {
            font-size: 0.625rem;
            font-weight: 600;
            letter-spacing: 0.18em;
            padding-left: 0;
            color: #8A8A86;
            margin-bottom: 0.5rem;
        }

        #reviews .nucomu-reviews-header-title {
            font-size: clamp(1.875rem, 7.8vw, 2.25rem);
            font-weight: 600;
            line-height: 1.05;
            letter-spacing: -0.02em;
            margin: 0;
        }

        #reviews .nucomu-reviews-header-title-accent {
            font-style: normal;
            font-weight: 600;
            color: inherit;
        }

        #reviews .nucomu-reviews-header-right {
            align-items: flex-start;
            text-align: left;
            margin-top: 0.875rem;
            gap: 0.5rem;
        }

        #reviews .nucomu-reviews-header-actions {
            justify-content: flex-start;
            gap: 0.5rem;
        }

        #reviews .nucomu-reviews-btn-secondary,
        #reviews .nucomu-reviews-btn-primary {
            min-height: 2.75rem;
            padding: 0.5625rem 0.9375rem;
            font-size: 0.78125rem;
            gap: 0.375rem;
        }

        #reviews .nucomu-reviews-header-actions svg {
            width: 0.875rem;
            height: 0.875rem;
        }

        #reviews .nucomu-reviews-mobile-marquee {
            border: 0;
            border-top: 1px solid #E6E6E6;
            border-bottom: 1px solid #E6E6E6;
            background-color: #FFFFFF;
            box-shadow: none;
            border-radius: 0;
            margin-inline: -1rem;
            width: calc(100% + 2rem);
            padding: 0.875rem 0;
            overflow: hidden;
        }

        [data-theme="dark"] #reviews .nucomu-reviews-mobile-marquee,
        .dark #reviews .nucomu-reviews-mobile-marquee {
            background-color: #111111;
            border-color: rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }

        #reviews #homeReviewStageWrapper {
            display: none !important;
        }

        #reviews .nucomu-reviews-mobile-marquee {
            display: block;
        }

        #reviews .nucomu-review-photo-attachments,
        #singleReviewModal #singleReviewPhotosWrap,
        #allReviewsModal .nucomu-review-photo-attachments {
            display: none !important;
        }
    }

    @media (min-width: 768px) {
        #reviews .nucomu-reviews-mobile-marquee {
            display: none !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #reviews .nucomu-marquee-track {
            animation: none !important;
            transform: none !important;
            width: auto;
        }

        #reviews .nucomu-marquee-group--clone {
            display: none !important;
        }

        #reviews .nucomu-marquee-viewport {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scroll-snap-type: x proximity;
            padding-left: 0.75rem;
        }

        #reviews .nucomu-mobile-marquee-card {
            scroll-snap-align: start;
        }
    }
</style>

<section id="reviews"
         data-anim-mode="stacked-3d"
         class="pt-12 sm:pt-14 lg:pt-16 pb-16 sm:pb-20 lg:pb-24 relative z-10 overflow-hidden border-b border-[var(--border-soft)] select-none">

    <!-- =========================================================================
         SECTION HEADER (SPLIT 1 BARIS DESKTOP) & STAGE CONTAINER
         ========================================================================= -->
    <div class="w-full max-w-[115rem] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Section Header (Kiri: Eyebrow & Judul 1 Baris Desktop | Kanan: Aksi) -->
        <div class="nucomu-reviews-header">
            <div class="nucomu-reviews-header-left">
                <span class="nucomu-reviews-eyebrow font-body">ULASAN PELANGGAN</span>
                <h2 class="nucomu-reviews-header-title">
                    Kata Mereka Tentang <span class="nucomu-reviews-header-title-accent">Nucomu</span>
                </h2>
            </div>

            <div class="nucomu-reviews-header-right">
                <div class="nucomu-reviews-header-actions font-body">
                    <a href="{{ $contact['maps_url'] ?? config('nucomu.contact.google_maps_url') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Lihat semua ulasan Nucomu Cafe di Google Maps (buka di tab baru)"
                       class="nucomu-reviews-btn-secondary">
                        <span>Lihat semua ulasan</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="shrink-0" aria-hidden="true">
                            <path d="M7 17L17 7"/>
                            <path d="M7 7h10v10"/>
                        </svg>
                    </a>

                    <button type="button"
                            onclick="openHomeReviewModal()"
                            aria-label="Tulis ulasan baru tentang Nucomu Cafe"
                            class="nucomu-reviews-btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="shrink-0" aria-hidden="true">
                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                            <path d="m15 5 4 4"/>
                        </svg>
                        <span>Tulis Ulasan</span>
                    </button>
                </div>
            </div>
        </div>

        @if(session('review_success'))
            <div class="max-w-3xl mx-auto mb-6 p-4 rounded-2xl nu-glass-card text-[var(--text)] text-xs sm:text-sm flex items-center justify-between gap-3 shadow-sm font-body">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-[var(--text)] text-base" aria-hidden="true"></i>
                    <span>{{ session('review_success') }}</span>
                </div>
            </div>
        @endif

        @if(count($reviewsArray) > 0)
            @php
                $indexedMobileReviews = collect($reviewsArray)
                    ->map(fn (array $review, int $origIndex): array => [
                        'origIndex' => $origIndex,
                        'review' => $review,
                    ])
                    ->values();

                $marqueeRow1 = $indexedMobileReviews
                    ->filter(fn (array $item, int $pos): bool => $pos % 2 === 0)
                    ->values();

                $marqueeRow2 = $indexedMobileReviews
                    ->filter(fn (array $item, int $pos): bool => $pos % 2 === 1)
                    ->values();

                $marqueeRows = collect([
                    ['items' => $marqueeRow1, 'direction' => 'left'],
                ]);

                if ($marqueeRow2->isNotEmpty()) {
                    $marqueeRows->push(['items' => $marqueeRow2, 'direction' => 'right']);
                }
            @endphp

            <div class="mb-2.5 flex items-center justify-between gap-2 md:hidden font-body">
                <span class="text-[11px] font-medium text-[#686868] dark:text-[var(--text-muted)]">
                    {{ count($reviewsArray) }} Ulasan Google Maps
                </span>
                <button type="button"
                        id="homeReviewMarqueeToggle"
                        onclick="window.toggleMobileReviewMarquee()"
                        aria-pressed="false"
                        aria-controls="homeReviewMobileMarquee"
                        class="min-h-[44px] inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#FFFFFF] dark:bg-[var(--surface-solid)] border border-[#D0D0CE] dark:border-[var(--border)] text-[#191919] dark:text-[var(--text)] text-[11.5px] font-semibold cursor-pointer transition-colors">
                    <span class="material-symbols-outlined text-[15px]" id="homeReviewMarqueeToggleIcon" aria-hidden="true">pause</span>
                    <span id="homeReviewMarqueeToggleLabel">Jeda Ulasan</span>
                </button>
            </div>

            <div id="homeReviewMobileMarquee"
                 role="region"
                 aria-label="Ulasan pelanggan Nucomu Cafe"
                 class="nucomu-reviews-mobile-marquee md:hidden select-none">
                <div class="nucomu-mobile-marquee-fade-left" aria-hidden="true"></div>
                <div class="nucomu-mobile-marquee-fade-right" aria-hidden="true"></div>

                <div class="nucomu-marquee-rows">
                    @foreach($marqueeRows as $rowConfig)
                        @php
                            $rowItems = $rowConfig['items'];
                            $rowDir = $rowConfig['direction'];
                            $repeatInsideGroup = $rowItems->count() === 1 ? 2 : 1;
                        @endphp
                        <div class="nucomu-marquee-viewport">
                            <div class="nucomu-marquee-track nucomu-marquee-track--{{ $rowDir }}">
                                @foreach([false, true] as $isCloneGroup)
                                    <div class="nucomu-marquee-group {{ $isCloneGroup ? 'nucomu-marquee-group--clone' : '' }}"
                                         @if($isCloneGroup) aria-hidden="true" inert @endif>
                                        @for($rep = 0; $rep < $repeatInsideGroup; $rep++)
                                            @php
                                                $isDuplicatePass = $isCloneGroup || $rep > 0;
                                            @endphp
                                            @foreach($rowItems as $entry)
                                                @php
                                                    $origIdx = $entry['origIndex'];
                                                    $mCard = $entry['review'];
                                                    $mName = trim((string) ($mCard['name'] ?? 'Pengunjung Nucomu'));
                                                    $mInitial = strtoupper(substr($mName, 0, 1)) ?: 'P';
                                                    $mAvatarBg = $avatarPalette[$mInitial] ?? $defaultAvatarBg;
                                                    $mIsLetterAvatar = in_array($mName, ['Dya slma', 'Karina Wulan Cahyani'], true)
                                                        || empty($mCard['avatar_url'])
                                                        || str_contains($mCard['avatar_url'] ?? '', 'placeholder')
                                                        || str_contains($mCard['avatar_url'] ?? '', 'unsplash');
                                                    $mCommentText = trim((string) ($mCard['content'] ?? ''));
                                                    $mRatingCount = max(1, min(5, (int) ($mCard['rating'] ?? 5)));
                                                @endphp
                                                <article class="nucomu-mobile-marquee-card"
                                                         data-mobile-review-index="{{ $origIdx }}"
                                                         @if($isDuplicatePass && ! $isCloneGroup) aria-hidden="true" @endif>
                                                    <div>
                                                        <div class="flex items-center gap-2.5 mb-2">
                                                            @if($mIsLetterAvatar)
                                                                <div class="w-7 h-7 rounded-full shrink-0 flex items-center justify-center text-white border border-white/15 font-bold text-[11px] shadow-sm select-none"
                                                                     style="background-color: {{ $mAvatarBg }};">
                                                                    {{ $mInitial }}
                                                                </div>
                                                            @else
                                                                <img src="{{ $mCard['avatar_url'] }}"
                                                                     alt="{{ $isDuplicatePass ? '' : $mName }}"
                                                                     referrerpolicy="no-referrer"
                                                                     loading="lazy"
                                                                     class="w-7 h-7 rounded-full object-cover shrink-0 border border-[var(--border)] bg-[var(--media-bg)] shadow-sm select-none"
                                                                     onerror="this.outerHTML='<div class=\'w-7 h-7 rounded-full shrink-0 flex items-center justify-center text-white border border-white/15 font-bold text-[11px] shadow-sm select-none\' style=\'background-color: {{ $mAvatarBg }};\'>{{ $mInitial }}</div>'">
                                                            @endif

                                                            <div class="min-w-0 flex-1">
                                                                <h4 class="text-[13.5px] font-semibold text-[var(--text)] leading-tight font-body truncate">
                                                                    {{ $mName }}
                                                                </h4>
                                                            </div>
                                                        </div>

                                                        <div class="flex items-center gap-1.5 mb-2">
                                                            <div class="nucomu-review-stars flex items-center gap-0.5 text-xs"
                                                                 @if(! $isDuplicatePass) aria-label="Rating {{ $mRatingCount }} dari 5 bintang" @endif>
                                                                @for($s = 0; $s < $mRatingCount; $s++)
                                                                    <i class="fa-solid fa-star text-[10px]" aria-hidden="true"></i>
                                                                @endfor
                                                            </div>
                                                            <span class="text-[11px] text-[var(--text-muted)] font-body truncate">
                                                                {{ $mCard['time_ago'] ?? 'Baru-baru ini' }}
                                                            </span>
                                                        </div>

                                                        <p class="text-[13px] text-[var(--text-secondary)] leading-[1.45] line-clamp-2 font-body whitespace-pre-line mb-0.5">{{ $mCommentText }}</p>

                                                        @if(mb_strlen($mCommentText) > 65)
                                                            @if($isDuplicatePass)
                                                                <span class="nucomu-review-readmore inline-flex items-center min-h-[44px] text-[12px] font-semibold font-body py-1">
                                                                    Baca selengkapnya
                                                                </span>
                                                            @else
                                                                <button type="button"
                                                                        onclick="openSingleReviewModal({{ $origIdx }}, this)"
                                                                        aria-label="Baca selengkapnya ulasan dari {{ $mName }}"
                                                                        class="nucomu-review-readmore inline-flex items-center min-h-[44px] text-[12px] font-semibold font-body py-1 cursor-pointer">
                                                                    Baca selengkapnya
                                                                </button>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </article>
                                            @endforeach
                                        @endfor
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div id="homeReviewStageWrapper"
             role="region"
             aria-roledescription="carousel"
             aria-label="Ulasan pelanggan Nucomu Cafe"
             class="nucomu-reviews-stage hidden md:block relative rounded-[1.25rem] sm:rounded-[1.625rem] overflow-hidden select-none">

            <!-- Soft Edge Fades di tepi dalam kontainer agar kartu samping menyatu halus -->
            <div class="nucomu-reviews-fade-left pointer-events-none hidden md:block absolute inset-y-0 left-0 w-8 lg:w-10 xl:w-14 z-40" aria-hidden="true"></div>
            <div class="nucomu-reviews-fade-right pointer-events-none hidden md:block absolute inset-y-0 right-0 w-8 lg:w-10 xl:w-14 z-40" aria-hidden="true"></div>

            <!-- Viewport: Menampung Kartu Aktif Utama + Kartu Samping -->
            <div id="nucomuStageViewport"
                 class="nucomu-3d-viewport relative h-[28rem] sm:h-[29.25rem] flex items-center justify-center mx-auto w-full">
                @foreach($reviewsArray as $idx => $rev)
                    @php
                        $cardImages = !empty($rev['review_images']) && is_array($rev['review_images'])
                            ? array_slice($rev['review_images'], 0, 4)
                            : (!empty($rev['review_image']) ? [$rev['review_image']] : []);

                        // Avatar determination matching Google Reviews
                        $nameClean = trim($rev['name'] ?? 'Pengunjung');
                        $initial = strtoupper(substr($nameClean, 0, 1));
                        $avatarBg = $avatarPalette[$initial] ?? $defaultAvatarBg;

                        // Specific checks: Dya slma and Karina Wulan Cahyani use colored letter circle, Febry has photo
                        $reviewerNameKey = trim((string) ($rev['name'] ?? ''));
                        $isLetterAvatar = in_array($reviewerNameKey, ['Dya slma', 'Karina Wulan Cahyani'], true) || empty($rev['avatar_url']) || str_contains($rev['avatar_url'] ?? '', 'placeholder') || str_contains($rev['avatar_url'] ?? '', 'unsplash');
                    @endphp

                    <!-- 1 Stage Card Article (Tampilan Google Reviews Card Bersih) -->
                    <article data-stage-index="{{ $idx }}"
                             data-order-tag="{{ $rev['order_tag'] ?? 'Menu Nucomu' }}"
                             onclick="focusStageCard({{ $idx }})"
                             class="nucomu-stage-card absolute w-[82%] max-w-[17.8125rem] sm:max-w-none sm:w-[17.1875rem] md:w-[16.875rem] lg:w-[18.4375rem] xl:w-[20rem] 2xl:w-[20.625rem] rounded-[1.125rem] sm:rounded-[1.25rem] p-4 sm:p-5 cursor-pointer flex flex-col justify-between min-h-[26rem] sm:min-h-[27.25rem]">

                    <div>
                        <!-- 1. Reviewer Header (Avatar + Name + Subtitle) -->
                        <div class="flex items-center gap-2.5 mb-2">
                            @if($isLetterAvatar)
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full shrink-0 flex items-center justify-center text-white border border-white/15 font-bold text-sm shadow-sm select-none"
                                     style="background-color: {{ $avatarBg }};">
                                    {{ $initial }}
                                </div>
                            @else
                                <img src="{{ $rev['avatar_url'] }}"
                                     alt="{{ $rev['name'] }}"
                                     referrerpolicy="no-referrer"
                                     loading="lazy"
                                     class="w-9 h-9 sm:w-10 sm:h-10 rounded-full object-cover shrink-0 border border-[var(--border)] bg-[var(--media-bg)] shadow-sm select-none"
                                     onerror="this.outerHTML='<div class=\'w-9 h-9 sm:w-10 sm:h-10 rounded-full shrink-0 flex items-center justify-center text-white border border-white/15 font-bold text-sm shadow-sm select-none\' style=\'background-color: {{ $avatarBg }};\'>{{ $initial }}</div>'">
                            @endif

                            <div class="min-w-0 flex-1">
                                <h4 class="text-sm sm:text-[15px] font-bold text-[var(--text)] leading-snug font-body truncate">
                                    {{ $rev['name'] }}
                                </h4>
                                <p class="text-[11px] text-[var(--text-muted)] mt-0.5 font-body truncate">
                                    {{ $rev['handle'] ?? 'Pengunjung Google Maps' }}
                                </p>
                            </div>
                        </div>

                        <!-- 2. 5 Rating Stars & Relative Time Ago -->
                        <div class="flex items-center gap-2 mb-2">
                            <div class="nucomu-review-stars flex items-center gap-0.5 text-xs"
                                 aria-label="Rating {{ $rev['rating'] ?? 5 }} dari 5 bintang">
                                @for($s = 0; $s < ($rev['rating'] ?? 5); $s++)
                                    <i class="fa-solid fa-star text-[10px]" aria-hidden="true"></i>
                                @endfor
                            </div>
                            <span class="text-[11px] text-[var(--text-muted)] font-body">{{ $rev['time_ago'] ?? 'Baru-baru ini' }}</span>
                        </div>

                        <!-- 3. Review Comment Text + Link Baca Selengkapnya (muncul otomatis jika teks terpotong) -->
                        <div class="mb-2.5 min-h-[4.25rem] flex flex-col items-start">
                            <p data-review-comment="{{ $idx }}"
                               class="nucomu-review-comment text-[12.5px] sm:text-[13px] text-[var(--text-secondary)] leading-snug line-clamp-3 font-body whitespace-pre-line">{{ trim($rev['content']) }}</p>
                            <button type="button"
                                    data-readmore-for="{{ $idx }}"
                                    onclick="event.stopPropagation(); openSingleReviewModal({{ $idx }}, this)"
                                    aria-label="Baca selengkapnya ulasan dari {{ $rev['name'] }}"
                                    class="nucomu-review-readmore hidden mt-1 text-[11.5px] font-semibold font-body cursor-pointer">
                                Baca selengkapnya
                            </button>
                        </div>

                        <!-- 4. Attached Photo Grid (2x2 Grid for 4 photos, 1x2 for 2 photos) -->
                        @php $reviewFallbackImg = asset('images/nucomu/latte_grabfood.jpg'); @endphp
                        @if(count($cardImages) >= 4)
                            <div class="nucomu-review-photo-attachments grid grid-cols-2 grid-rows-2 gap-[3px] h-[8.5rem] sm:h-[8.875rem] rounded-lg sm:rounded-xl overflow-hidden bg-[var(--media-bg)] border border-[var(--border)] mb-2.5">
                                @foreach(array_slice($cardImages, 0, 4) as $imgIdx => $imgUrl)
                                    <div class="relative group cursor-pointer overflow-hidden w-full h-full bg-[var(--surface-muted)]"
                                         onclick="event.stopPropagation(); openReviewImagePreview('{{ $imgUrl }}', '{{ addslashes($rev['name']) }}')"
                                         title="Klik untuk memperbesar">
                                        <img src="{{ $imgUrl }}"
                                             alt="Foto ulasan {{ $rev['name'] }}"
                                             referrerpolicy="no-referrer"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ $reviewFallbackImg }}';"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        {{-- Video duration badges on Dya slma first two videos --}}
                                        @if($reviewerNameKey === 'Dya slma' && in_array($imgIdx, [0, 1]))
                                            <span class="absolute bottom-1.5 right-1.5 bg-black/65 text-white text-[9.5px] px-1.5 py-0.5 rounded font-body font-medium backdrop-blur-[2px] flex items-center gap-1 shadow-sm pointer-events-none">
                                                0:02
                                            </span>
                                        @endif
                                        <span class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs">
                                            <i class="fa-solid fa-expand"></i>
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @elseif(count($cardImages) === 2)
                            <div class="nucomu-review-photo-attachments grid grid-cols-2 gap-[3px] h-[8.5rem] sm:h-[8.875rem] rounded-lg sm:rounded-xl overflow-hidden bg-[var(--media-bg)] border border-[var(--border)] mb-2.5">
                                @foreach($cardImages as $imgUrl)
                                    <div class="relative group cursor-pointer overflow-hidden w-full h-full bg-[var(--surface-muted)]"
                                         onclick="event.stopPropagation(); openReviewImagePreview('{{ $imgUrl }}', '{{ addslashes($rev['name']) }}')"
                                         title="Klik untuk memperbesar">
                                        <img src="{{ $imgUrl }}"
                                             alt="Foto ulasan {{ $rev['name'] }}"
                                             referrerpolicy="no-referrer"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ $reviewFallbackImg }}';"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        <span class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs">
                                            <i class="fa-solid fa-expand"></i>
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @elseif(count($cardImages) === 3)
                            <div class="nucomu-review-photo-attachments grid grid-cols-2 gap-[3px] h-[8.5rem] sm:h-[8.875rem] rounded-lg sm:rounded-xl overflow-hidden bg-[var(--media-bg)] border border-[var(--border)] mb-2.5">
                                <div class="relative group cursor-pointer overflow-hidden w-full h-full bg-[var(--surface-muted)]"
                                     onclick="event.stopPropagation(); openReviewImagePreview('{{ $cardImages[0] }}', '{{ addslashes($rev['name']) }}')">
                                    <img src="{{ $cardImages[0] }}"
                                         alt="Foto ulasan {{ $rev['name'] }}"
                                         referrerpolicy="no-referrer"
                                         loading="lazy"
                                         onerror="this.onerror=null;this.src='{{ $reviewFallbackImg }}';"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="grid grid-rows-2 gap-[3px] w-full h-full">
                                    @foreach(array_slice($cardImages, 1, 2) as $imgUrl)
                                        <div class="relative group cursor-pointer overflow-hidden w-full h-full bg-[var(--surface-muted)]"
                                             onclick="event.stopPropagation(); openReviewImagePreview('{{ $imgUrl }}', '{{ addslashes($rev['name']) }}')">
                                            <img src="{{ $imgUrl }}"
                                                 alt="Foto ulasan {{ $rev['name'] }}"
                                                 referrerpolicy="no-referrer"
                                                 loading="lazy"
                                                 onerror="this.onerror=null;this.src='{{ $reviewFallbackImg }}';"
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @elseif(count($cardImages) === 1)
                            <div class="nucomu-review-photo-attachments h-[8.5rem] sm:h-[8.875rem] rounded-lg sm:rounded-xl overflow-hidden bg-[var(--media-bg)] border border-[var(--border)] mb-2.5 relative group cursor-pointer"
                                 onclick="event.stopPropagation(); openReviewImagePreview('{{ $cardImages[0] }}', '{{ addslashes($rev['name']) }}')">
                                <img src="{{ $cardImages[0] }}"
                                     alt="Foto ulasan {{ $rev['name'] }}"
                                     referrerpolicy="no-referrer"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='{{ $reviewFallbackImg }}';"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                        @else
                            <div class="h-2 mb-2.5"></div>
                        @endif
                    </div>

                    <!-- 5. Card Footer: Menu Favorit Pill -->
                    <div class="pt-2.5 border-t border-[var(--border-soft)] flex items-center gap-1.5 mt-auto">
                        <span class="text-[11px] text-[var(--text-muted)] font-body shrink-0">Menu Favorit:</span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[var(--badge-bg)] text-[var(--text)] border border-[var(--border)] truncate font-body">
                            <i class="fa-solid fa-mug-saucer text-[9px] text-[var(--text)]" aria-hidden="true"></i>
                            <span class="truncate">{{ $rev['order_tag'] ?? 'Menu Nucomu' }}</span>
                        </span>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- Kontrol Navigasi Carousel (Panah Kiri/Kanan Outline + Dot Indicators) -->
            @if(count($reviewsArray) > 1)
                <div class="nucomu-reviews-nav font-body" role="group" aria-label="Navigasi carousel ulasan">
                    <button type="button"
                            id="reviewsPrevBtn"
                            onclick="prevHomeReview()"
                            aria-label="Ulasan sebelumnya"
                            class="nucomu-reviews-nav-arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6"/>
                        </svg>
                    </button>

                    <div class="nucomu-reviews-dots" role="group" aria-label="Pilih ulasan">
                        @foreach($reviewsArray as $dotIdx => $dotRev)
                            <button type="button"
                                    class="nucomu-reviews-dot {{ $dotIdx === 0 ? 'is-active' : '' }}"
                                    data-dot-index="{{ $dotIdx }}"
                                    onclick="focusStageCard({{ $dotIdx }})"
                                    aria-label="Tampilkan ulasan {{ $dotIdx + 1 }} dari {{ count($reviewsArray) }} oleh {{ $dotRev['name'] ?? 'Pengunjung Nucomu' }}"
                                    aria-current="{{ $dotIdx === 0 ? 'true' : 'false' }}"></button>
                        @endforeach
                    </div>

                    <button type="button"
                            id="reviewsNextBtn"
                            onclick="nextHomeReview()"
                            aria-label="Ulasan berikutnya"
                            class="nucomu-reviews-nav-arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </button>
                </div>
            @endif

        </div>

    </div>

</section>

<!-- MODAL DETAIL 1 ULASAN LENGKAP BESERTA FOTONYA -->
<div id="singleReviewModal"
     class="fixed inset-0 z-[90] flex items-center justify-center p-3 sm:p-6 bg-black/75 backdrop-blur-md opacity-0 pointer-events-none transition-opacity duration-300"
     onclick="closeSingleReviewModal()">
    <div id="singleReviewModalContent"
         class="bg-[var(--surface-solid)] text-[var(--text)] w-full max-w-lg rounded-[14px] sm:rounded-[20px] border border-[var(--border)] shadow-[var(--shadow)] relative transform scale-95 transition-transform duration-300 max-h-[90vh] flex flex-col overflow-hidden font-body"
         onclick="event.stopPropagation()">

        <!-- Modal Header: Reviewer Info -->
        <div class="p-5 sm:p-6 border-b border-[var(--border-soft)] flex items-center justify-between gap-3 bg-[var(--surface-strong-solid)]">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="relative shrink-0">
                    <img id="singleReviewAvatar"
                         src=""
                         alt="Avatar Pengunjung"
                         referrerpolicy="no-referrer"
                         class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover border-2 border-[var(--border)] bg-[var(--media-bg)] shadow-sm">
                    <div id="singleReviewAvatarFallback"
                         class="hidden w-12 h-12 sm:w-14 sm:h-14 rounded-full items-center justify-center text-white border border-white/15 font-bold text-lg shadow-sm select-none"></div>
                </div>
                <div class="min-w-0">
                    <h3 id="singleReviewName" class="font-editorial text-xl sm:text-2xl font-semibold text-[var(--text)] truncate"></h3>
                    <span id="singleReviewHandle" class="text-xs text-[var(--text-muted)] block truncate"></span>
                </div>
            </div>

            <button type="button"
                    onclick="closeSingleReviewModal()"
                    aria-label="Tutup ulasan lengkap"
                    class="w-11 h-11 rounded-full bg-[var(--surface)] border border-[var(--border)] hover:bg-[var(--accent-solid)] hover:text-[var(--accent-solid-text)] flex items-center justify-center text-[var(--text)] transition-colors shadow-sm shrink-0 cursor-pointer">
                <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
            </button>
        </div>

        <!-- Modal Body: Full Review & Photos for 1 Review Only -->
        <div class="p-5 sm:p-6 overflow-y-auto flex-1 space-y-4">
            <!-- Rating Stars & Time Ago -->
            <div class="flex items-center justify-between gap-2">
                <div class="inline-flex items-center gap-1.5 bg-[var(--badge-bg)] border border-[var(--border)] text-[var(--text)] px-3 py-1 rounded-full text-xs">
                    <div id="singleReviewStars" class="flex items-center gap-0.5 text-[11px]" style="color: var(--nucomu-review-star-color);"></div>
                    <span id="singleReviewRatingNum" class="font-bold text-[11px] ml-0.5">5.0</span>
                </div>
                <span id="singleReviewTimeAgo" class="text-xs text-[var(--text-muted)] font-medium"></span>
            </div>

            <!-- Full Review Content -->
            <div class="rounded-[14px] bg-[var(--bg-subtle)] border border-[var(--border)] p-4 sm:p-5">
                <p id="singleReviewText" class="text-sm sm:text-[15px] text-[var(--text-secondary)] leading-relaxed whitespace-pre-line"></p>
            </div>

            <!-- Review Photos Container -->
            <div id="singleReviewPhotosWrap" class="hidden space-y-2">
                <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
                    <span class="font-semibold text-[var(--text)] flex items-center gap-1.5">
                        <i class="fa-solid fa-camera"></i>
                        <span>Foto Ulasan Pengunjung</span>
                    </span>
                    <span class="text-[11px] text-[var(--text-faint)]">Klik foto untuk memperbesar</span>
                </div>
                <div id="singleReviewPhotosGrid" class="grid gap-2"></div>
            </div>
        </div>

        <!-- Modal Footer: Menu Order Tag & Close Button -->
        <div class="px-5 sm:px-6 py-4 bg-[var(--surface-strong-solid)] border-t border-[var(--border-soft)] flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 min-w-0">
                <span class="text-xs text-[var(--text-faint)] shrink-0">Menu Favorit:</span>
                <span id="singleReviewOrderTag" class="text-xs font-semibold text-[var(--text)] bg-[var(--badge-bg)] border border-[var(--border)] px-3 py-1 rounded-full truncate"></span>
            </div>

            <button type="button"
                    onclick="closeSingleReviewModal()"
                    class="px-4 py-2 rounded-full bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs font-bold transition-all shrink-0 cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- MODAL VIEW ALL ULASAN -->
<div id="allReviewsModal"
     class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-black/75 backdrop-blur-md opacity-0 pointer-events-none transition-opacity duration-300"
     onclick="closeAllReviewsModal()">
    <div id="allReviewsModalContent"
         class="bg-[var(--surface-solid)] text-[var(--text)] w-full max-w-5xl rounded-[14px] sm:rounded-[20px] border border-[var(--border)] shadow-[var(--shadow)] relative transform scale-95 transition-transform duration-300 max-h-[90vh] flex flex-col overflow-hidden font-body"
         onclick="event.stopPropagation()">

        <!-- Modal Header -->
        <div class="p-5 sm:p-6 border-b border-[var(--border-soft)] flex flex-wrap items-center justify-between gap-4 bg-[var(--surface-strong-solid)] shrink-0">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-[10px] bg-[var(--badge-bg)] border border-[var(--border)] flex items-center justify-center text-[var(--nucomu-review-star-color)] text-lg shrink-0">
                    <i class="fa-solid fa-star"></i>
                </div>
                <div>
                    <h3 class="font-editorial text-xl sm:text-2xl font-semibold text-[var(--text)]">Semua Ulasan Pengunjung Nucomu Cafe</h3>
                    <div class="flex items-center gap-2 text-xs text-[var(--text-muted)] mt-0.5">
                        <span class="font-bold text-[var(--text)]">★ 4.9 / 5.0</span>
                        <span>&bull;</span>
                        <span>Menampilkan {{ $allReviewsCollection->count() }} Ulasan Pilihan &amp; Terbaru</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="button"
                        onclick="closeAllReviewsModal(); openHomeReviewModal();"
                        class="min-h-[44px] text-xs font-bold text-[var(--accent-solid-text)] bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] px-4 py-2 rounded-full inline-flex items-center gap-1.5 shadow-sm transition-all cursor-pointer">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Tulis Ulasan</span>
                </button>
                <button type="button"
                        onclick="closeAllReviewsModal()"
                        aria-label="Tutup semua ulasan"
                        class="w-11 h-11 rounded-full bg-[var(--surface)] border border-[var(--border)] hover:bg-[var(--accent-solid)] hover:text-[var(--accent-solid-text)] flex items-center justify-center text-[var(--text)] transition-colors shadow-sm cursor-pointer">
                    <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Filter Bar inside Modal -->
        <div class="px-5 sm:px-6 py-3 bg-[var(--bg-section-alt)] border-b border-[var(--border-soft)] flex flex-wrap items-center justify-between gap-3 shrink-0">
            <span class="text-xs font-semibold text-[var(--text-muted)]">Filter Ulasan:</span>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        id="filterReviewsAllBtn"
                        onclick="filterModalReviews('all')"
                        class="min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[var(--accent-solid)] text-[var(--accent-solid-text)] transition-all shadow-sm cursor-pointer">
                    Semua ({{ $allReviewsCollection->count() }})
                </button>
                <button type="button"
                        id="filterReviewsPhotoBtn"
                        onclick="filterModalReviews('with-photo')"
                        class="min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[var(--surface)] hover:bg-[var(--badge-bg)] text-[var(--text-muted)] border border-[var(--border)] transition-all cursor-pointer">
                    <i class="fa-solid fa-camera mr-1 text-[var(--text)]"></i> Dengan Foto
                </button>
            </div>
        </div>

        <!-- Modal Body (Grid of Reviews) -->
        <div class="p-5 sm:p-6 overflow-y-auto flex-1">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="allReviewsModalGrid">
                @foreach($allReviewsCollection as $mIdx => $mRev)
                    @php
                        $mImages = !empty($mRev['review_images']) && is_array($mRev['review_images'])
                            ? $mRev['review_images']
                            : (!empty($mRev['review_image']) ? [$mRev['review_image']] : []);
                        $hasPhotos = count($mImages) > 0;
                        $mInitial = strtoupper(substr(trim($mRev['name'] ?? 'P'), 0, 1));
                        $mAvatarBg = $avatarPalette[$mInitial] ?? $defaultAvatarBg;
                    @endphp
                    <div class="modal-review-item rounded-[14px] bg-[var(--bg-subtle)] border border-[var(--border)] p-4 sm:p-5 flex flex-col justify-between transition-colors"
                         data-has-photo="{{ $hasPhotos ? '1' : '0' }}">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <div class="flex items-center gap-2.5">
                                    @if(!empty($mRev['avatar_url']) && !in_array(trim((string) ($mRev['name'] ?? '')), ['Dya slma', 'Karina Wulan Cahyani'], true))
                                        <img src="{{ $mRev['avatar_url'] }}"
                                             alt="{{ $mRev['name'] }}"
                                             referrerpolicy="no-referrer"
                                             loading="lazy"
                                             class="w-10 h-10 rounded-full object-cover border border-[var(--border)] bg-[var(--media-bg)]">
                                    @else
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-white border border-white/15 font-bold text-sm shadow-sm"
                                             style="background-color: {{ $mAvatarBg }};">
                                            {{ $mInitial }}
                                        </div>
                                    @endif
                                    <div>
                                        <h5 class="text-xs sm:text-sm font-bold text-[var(--text)]">{{ $mRev['name'] }}</h5>
                                        <span class="text-[11px] text-[var(--text-muted)] block">{{ $mRev['handle'] ?? 'Pengunjung Nucomu' }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-0.5 text-xs" style="color: var(--nucomu-review-star-color);">
                                    @for($i = 0; $i < ($mRev['rating'] ?? 5); $i++)
                                        <i class="fa-solid fa-star text-[10px]"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-[13.5px] sm:text-sm text-[var(--text-secondary)] leading-relaxed whitespace-pre-line mb-3">
                                "{{ $mRev['content'] }}"
                            </p>
                            @if($hasPhotos)
                                <div class="nucomu-review-photo-attachments flex gap-2 overflow-x-auto pb-1 mb-2">
                                    @foreach($mImages as $img)
                                        <img src="{{ $img }}"
                                             alt="Foto ulasan {{ $mRev['name'] }}"
                                             referrerpolicy="no-referrer"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ asset('images/nucomu/latte_grabfood.jpg') }}';"
                                             onclick="openReviewImagePreview('{{ $img }}', '{{ addslashes($mRev['name']) }}')"
                                             class="w-16 h-16 rounded-xl object-cover border border-[var(--border)] cursor-pointer hover:opacity-90 transition-opacity shrink-0">
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="pt-2.5 border-t border-[var(--border-soft)] flex items-center justify-between text-[11px] text-[var(--text-muted)] mt-2">
                            <span><i class="fa-solid fa-mug-saucer mr-1 text-[var(--text)]"></i>{{ $mRev['order_tag'] ?? 'Menu Nucomu' }}</span>
                            <span>{{ $mRev['time_ago'] ?? 'Baru-baru ini' }}</span>
                        </div>
                    </div>
                @endforeach
                <!-- Empty State Message when Filter has no results -->
                <div id="allReviewsEmptyState" class="hidden col-span-full py-12 text-center font-body text-sm text-[var(--text-muted)]">
                    <i class="fa-regular fa-image text-2xl text-[var(--text-faint)] block mb-2"></i>
                    Belum ada ulasan dengan foto.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL FORM TULIS ULASAN BARU -->
<div id="homeReviewModal"
     class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-black/75 backdrop-blur-md opacity-0 pointer-events-none transition-opacity duration-300"
     onclick="closeHomeReviewModal()">
    <div id="homeModalContent"
         class="bg-[var(--surface-solid)] text-[var(--text)] w-full max-w-lg rounded-[14px] sm:rounded-[20px] border border-[var(--border)] shadow-[var(--shadow)] relative transform scale-95 transition-transform duration-300 max-h-[90vh] flex flex-col overflow-hidden font-body"
         onclick="event.stopPropagation()">

        <div class="p-5 sm:p-6 border-b border-[var(--border-soft)] flex items-center justify-between bg-[var(--surface-strong-solid)]">
            <div>
                <h3 class="font-editorial text-xl sm:text-2xl font-semibold text-[var(--text)]">Bagikan Pengalaman Anda</h3>
                <p class="text-xs text-[var(--text-muted)]">Ulasan Anda sangat berarti bagi pengembangan Nucomu Cafe</p>
            </div>
            <button type="button"
                    onclick="closeHomeReviewModal()"
                    aria-label="Tutup formulir ulasan"
                    class="w-11 h-11 rounded-full bg-[var(--surface)] border border-[var(--border)] hover:bg-[var(--accent-solid)] hover:text-[var(--accent-solid-text)] flex items-center justify-center text-[var(--text)] transition-colors shadow-sm cursor-pointer">
                <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
            </button>
        </div>

        <form action="{{ route('nucomu.review.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="p-5 sm:p-6 overflow-y-auto space-y-4 flex-1">
            @csrf

            @php
                $homeReviewHasErrors = $errors->hasAny(['name', 'content', 'comment', 'rating', 'handle', 'order_tag', 'review_image']);
                $homeReviewLimits = \App\Support\FileUploadHelper::getEffectiveLimit(5 * 1024 * 1024, 'foto ulasan');
            @endphp

            @if($homeReviewHasErrors || session('error'))
                <div class="p-3.5 bg-[var(--error-bg)] border border-[var(--error-border)] text-[var(--error-text)] rounded-xl text-xs space-y-1">
                    <div class="font-bold flex items-center gap-1.5 text-[var(--error-text)]">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>{{ session('error') ? 'Terjadi kesalahan unggah:' : 'Mohon periksa isian formulir:' }}</span>
                    </div>
                    @if(session('error'))
                        <p class="leading-relaxed">{{ session('error') }}</p>
                    @endif
                    @if($homeReviewHasErrors)
                        <ul class="list-disc list-inside space-y-0.5 pl-2 text-[11px]">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            <!-- Rating Stars Selection -->
            <div>
                <label class="block text-xs font-semibold text-[var(--text)] mb-1.5">Beri Bintang Kepuasan</label>
                <div class="flex items-center gap-1" id="homeStarRating">
                    @for($s = 1; $s <= 5; $s++)
                        <button type="button"
                                onclick="setHomeRating({{ $s }})"
                                aria-label="Beri {{ $s }} bintang"
                                class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-2xl text-[var(--nucomu-review-star-color)] hover:scale-110 transition-transform cursor-pointer">
                            <i class="fa-solid fa-star"></i>
                        </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="homeRatingInput" value="{{ (int) old('rating', 5) }}">
            </div>

            <!-- Name -->
            <div>
                <label for="homeReviewerName" class="block text-xs font-semibold text-[var(--text)] mb-1">Nama Lengkap *</label>
                <input type="text"
                       name="name"
                       id="homeReviewerName"
                       value="{{ old('name') }}"
                       required
                       placeholder="Contoh: Budi Santoso"
                       class="w-full min-h-[44px] bg-[var(--field-bg)] border border-[var(--field-border)] focus:border-[var(--field-focus)] focus:ring-1 focus:ring-[var(--field-ring)] rounded-[10px] px-3.5 py-2.5 text-base sm:text-xs text-[var(--text)] placeholder:text-[var(--text-faint)] outline-none">
            </div>

            <!-- Handle / Role -->
            <div>
                <label for="homeReviewerHandle" class="block text-xs font-semibold text-[var(--text)] mb-1">Status / Profesi (Opsional)</label>
                <input type="text"
                       name="handle"
                       id="homeReviewerHandle"
                       value="{{ old('handle') }}"
                       placeholder="Contoh: Pecinta Kopi Manual Brew · Tulungagung"
                       class="w-full min-h-[44px] bg-[var(--field-bg)] border border-[var(--field-border)] focus:border-[var(--field-focus)] focus:ring-1 focus:ring-[var(--field-ring)] rounded-[10px] px-3.5 py-2.5 text-base sm:text-xs text-[var(--text)] placeholder:text-[var(--text-faint)] outline-none">
            </div>

            <!-- Order Tag -->
            <div>
                <label for="homeReviewOrderTag" class="block text-xs font-semibold text-[var(--text)] mb-1">Menu yang Dipesan</label>
                <input type="text"
                       name="order_tag"
                       id="homeReviewOrderTag"
                       value="{{ old('order_tag') }}"
                       placeholder="Contoh: Kopi Susu Nucomu + Basque Cheesecake"
                       class="w-full min-h-[44px] bg-[var(--field-bg)] border border-[var(--field-border)] focus:border-[var(--field-focus)] focus:ring-1 focus:ring-[var(--field-ring)] rounded-[10px] px-3.5 py-2.5 text-base sm:text-xs text-[var(--text)] placeholder:text-[var(--text-faint)] outline-none">
            </div>

            <!-- Comment -->
            <div>
                <label for="homeReviewComment" class="block text-xs font-semibold text-[var(--text)] mb-1">Cerita / Komentar Anda *</label>
                <textarea name="content"
                          id="homeReviewComment"
                          rows="4"
                          required
                          placeholder="Ceritakan rasa kopi, kenyamanan suasana, atau keramahan barista kami..."
                          class="w-full bg-[var(--field-bg)] border border-[var(--field-border)] focus:border-[var(--field-focus)] focus:ring-1 focus:ring-[var(--field-ring)] rounded-[10px] px-3.5 py-2.5 text-base sm:text-xs text-[var(--text)] placeholder:text-[var(--text-faint)] outline-none">{{ old('content', old('comment')) }}</textarea>
            </div>

            <!-- Optional Image Upload -->
            <div>
                <label class="block text-xs font-semibold text-[var(--text)] mb-1">Foto Momen di Nucomu (Opsional, Maks {{ $homeReviewLimits['formatted'] ?? '5 MB' }})</label>
                <div class="relative border-2 border-dashed border-[var(--field-border)] hover:border-[var(--field-focus)] rounded-2xl p-4 text-center cursor-pointer transition-colors bg-[var(--field-bg)]">
                    <input type="file"
                           name="review_image"
                           accept=".jpg,.jpeg,.png,.webp,image/*"
                           data-max-bytes="{{ $homeReviewLimits['effective_bytes'] ?? $homeReviewLimits['limit_bytes'] ?? 5242880 }}"
                           data-allowed-ext="jpg,jpeg,png,webp"
                           data-feedback-target="#homeReviewImageFeedback"
                           onchange="previewHomeReviewUpload(this)"
                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                    <div class="space-y-1">
                        <i class="fa-solid fa-cloud-arrow-up text-xl text-[var(--text-faint)]"></i>
                        <p class="text-xs text-[var(--text-muted)] font-medium" id="homeReviewImageLabel">Pilih foto dari perangkat Anda</p>
                    </div>
                </div>
                <div id="homeReviewImageFeedback" class="mt-1.5 text-left"></div>
                <div id="homeReviewUploadPreviewWrap" class="mt-2 hidden">
                    <img id="homeReviewUploadPreviewImg" src="" alt="Pratinjau Foto" class="h-20 rounded-xl object-cover border border-[var(--border)]">
                </div>
            </div>

            <div class="pt-3 border-t border-[var(--border-soft)] flex items-center justify-end gap-2">
                <button type="button"
                        onclick="closeHomeReviewModal()"
                        class="min-h-[44px] px-4 py-2 rounded-full border border-[var(--btn-outline)] text-xs font-semibold text-[var(--text)] hover:bg-[var(--btn-outline-hover-bg)] transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="min-h-[44px] px-5 py-2 rounded-full bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs font-bold transition-all shadow-sm cursor-pointer">
                    Kirim Ulasan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- LIGHTBOX FOTO ULASAN -->
<div id="reviewImageLightbox"
     class="fixed inset-0 z-[70] bg-black/90 backdrop-blur-md flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-300"
     onclick="closeReviewImagePreview()">
    <div class="relative max-w-3xl w-full flex flex-col items-center" onclick="event.stopPropagation()">
        <button type="button"
                onclick="closeReviewImagePreview()"
                aria-label="Tutup pratinjau foto ulasan"
                class="absolute -top-12 right-0 w-11 h-11 rounded-full bg-white/20 hover:bg-white text-white hover:text-black flex items-center justify-center transition-colors cursor-pointer">
            <i class="fa-solid fa-xmark text-base" aria-hidden="true"></i>
        </button>
        <img id="reviewLightboxImg" src="" alt="Pratinjau Foto Ulasan" class="max-h-[80vh] w-auto rounded-2xl object-contain border border-white/20 shadow-2xl">
        <p id="reviewLightboxCaption" class="text-xs text-white/80 mt-3 font-body text-center"></p>
    </div>
</div>

<!-- =========================================================================
     JAVASCRIPT: 3D STAGE CAROUSEL CONTROLLER
     Animasi panggung 3D: 3 kartu depan + kartu tumpuk samping kiri/kanan
     ========================================================================= -->
<script>
    const homeReviews = @json($reviewsArray);
    const homeReviewAvatarPalette = @json($avatarPalette);
    let homeReviewIndex = 0;
    const HOME_REVIEW_INTERVAL = 60000; // 1 menit per pergeseran ulasan otomatis
    let homeReviewTimer = null;
    let isHomeReviewPaused = false;
    let lastSingleReviewTrigger = null;

    // Deteksi ulasan yang terpotong line-clamp-3 dan tampilkan link "Baca selengkapnya"
    function updateReviewReadMoreButtons() {
        const comments = document.querySelectorAll('#nucomuStageViewport [data-review-comment]');
        comments.forEach((pEl) => {
            const idx = pEl.getAttribute('data-review-comment');
            const btnEl = document.querySelector(`#nucomuStageViewport [data-readmore-for="${idx}"]`);
            if (!btnEl) return;

            const isTruncated = pEl.scrollHeight > pEl.clientHeight + 2;
            btnEl.classList.toggle('hidden', !isTruncated);
        });
    }

    // Komposisi panggung: 3 kartu aktif di depan (kiri, tengah, kanan) + kartu tepi (opacity 0.35, scale 0.86)
    function updateStageCardsPositions() {
        const cards = document.querySelectorAll('#nucomuStageViewport .nucomu-stage-card');
        const total = cards.length;
        if (total === 0) return;

        cards.forEach((card, idx) => {
            card.classList.remove(
                'is-front-center',
                'is-front-left',
                'is-front-right',
                'is-stack-left',
                'is-stack-right',
                'is-hidden-left',
                'is-hidden-right'
            );

            let diff = idx - homeReviewIndex;
            if (diff > total / 2) diff -= total;
            if (diff < -total / 2) diff += total;

            if (diff === 0) {
                // Kartu Aktif Utama Tengah
                card.classList.add('is-front-center');
            } else if (diff === -1) {
                // Kartu Samping Kiri
                card.classList.add('is-front-left');
            } else if (diff === 1) {
                // Kartu Samping Kanan
                card.classList.add('is-front-right');
            } else if (diff === -2) {
                // Ditumpuk 1 di Samping Kiri (Peek)
                card.classList.add('is-stack-left');
            } else if (diff === 2) {
                // Ditumpuk 1 di Samping Kanan (Peek)
                card.classList.add('is-stack-right');
            } else if (diff < -2) {
                card.classList.add('is-hidden-left');
            } else {
                card.classList.add('is-hidden-right');
            }
        });

        const dots = document.querySelectorAll('#homeReviewStageWrapper .nucomu-reviews-dot');
        dots.forEach((dot) => {
            const dotIdx = parseInt(dot.getAttribute('data-dot-index') || '-1', 10);
            const isActive = dotIdx === homeReviewIndex;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-current', isActive ? 'true' : 'false');
        });
    }

    function focusStageCard(index) {
        if (!homeReviews || homeReviews.length === 0) return;
        homeReviewIndex = ((index % homeReviews.length) + homeReviews.length) % homeReviews.length;
        updateStageCardsPositions();
        startHomeReviewLoop();
    }

    function nextHomeReview() {
        if (!homeReviews || homeReviews.length <= 1) return;
        homeReviewIndex = (homeReviewIndex + 1) % homeReviews.length;
        updateStageCardsPositions();
        startHomeReviewLoop();
    }

    function prevHomeReview() {
        if (!homeReviews || homeReviews.length <= 1) return;
        homeReviewIndex = (homeReviewIndex - 1 + homeReviews.length) % homeReviews.length;
        updateStageCardsPositions();
        startHomeReviewLoop();
    }

    function startHomeReviewLoop() {
        if (homeReviewTimer) {
            clearInterval(homeReviewTimer);
        }
        homeReviewTimer = setInterval(() => {
            if (!isHomeReviewPaused && homeReviews && homeReviews.length > 1) {
                homeReviewIndex = (homeReviewIndex + 1) % homeReviews.length;
                updateStageCardsPositions();
            }
        }, HOME_REVIEW_INTERVAL);
    }

    function pauseHomeReview() { isHomeReviewPaused = true; }
    function resumeHomeReview() { isHomeReviewPaused = false; }

    // Autoplay berhenti saat hover / fokus & dukungan panah keyboard
    const reviewStageEl = document.getElementById('homeReviewStageWrapper');
    if (reviewStageEl) {
        reviewStageEl.addEventListener('mouseenter', pauseHomeReview);
        reviewStageEl.addEventListener('mouseleave', resumeHomeReview);
        reviewStageEl.addEventListener('focusin', pauseHomeReview);
        reviewStageEl.addEventListener('focusout', (e) => {
            if (!e.relatedTarget || !reviewStageEl.contains(e.relatedTarget)) {
                resumeHomeReview();
            }
        });
        reviewStageEl.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                prevHomeReview();
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                nextHomeReview();
            }
        });
    }

    // Touch Swipe Navigation for Mobile
    let reviewTouchStartX = 0;
    let reviewTouchEndX = 0;
    const reviewViewportEl = document.getElementById('nucomuStageViewport');
    if (reviewViewportEl) {
        reviewViewportEl.addEventListener('touchstart', e => {
            reviewTouchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        reviewViewportEl.addEventListener('touchend', e => {
            reviewTouchEndX = e.changedTouches[0].screenX;
            const diff = reviewTouchEndX - reviewTouchStartX;
            if (Math.abs(diff) > 40) {
                if (diff < 0) {
                    nextHomeReview();
                } else {
                    prevHomeReview();
                }
            }
        }, { passive: true });
    }

    // Lightbox & Modals Controller
    function openReviewImagePreview(imgUrl, reviewerName) {
        const modal = document.getElementById('reviewImageLightbox');
        const img = document.getElementById('reviewLightboxImg');
        const caption = document.getElementById('reviewLightboxCaption');
        if (modal && img) {
            img.src = imgUrl;
            if (caption) caption.innerText = reviewerName ? `Foto ulasan dari ${reviewerName}` : '';
            modal.classList.remove('opacity-0', 'pointer-events-none');
        }
    }

    function closeReviewImagePreview() {
        const modal = document.getElementById('reviewImageLightbox');
        if (modal) {
            modal.classList.add('opacity-0', 'pointer-events-none');
        }
    }

    function openSingleReviewModal(index, triggerEl = null) {
        if (!homeReviews || homeReviews.length === 0) return;
        const safeIdx = ((index % homeReviews.length) + homeReviews.length) % homeReviews.length;
        const rev = homeReviews[safeIdx];
        if (!rev) return;

        lastSingleReviewTrigger = triggerEl || document.activeElement;

        const modal = document.getElementById('singleReviewModal');
        const content = document.getElementById('singleReviewModalContent');
        const avatarEl = document.getElementById('singleReviewAvatar');
        const avatarFallbackEl = document.getElementById('singleReviewAvatarFallback');
        const nameEl = document.getElementById('singleReviewName');
        const handleEl = document.getElementById('singleReviewHandle');
        const starsEl = document.getElementById('singleReviewStars');
        const ratingNumEl = document.getElementById('singleReviewRatingNum');
        const timeAgoEl = document.getElementById('singleReviewTimeAgo');
        const textEl = document.getElementById('singleReviewText');
        const orderTagEl = document.getElementById('singleReviewOrderTag');
        const photosWrapEl = document.getElementById('singleReviewPhotosWrap');
        const photosGridEl = document.getElementById('singleReviewPhotosGrid');

        const reviewerName = (rev.name || 'Pengunjung Nucomu').trim();
        const initialChar = reviewerName.charAt(0).toUpperCase() || 'P';
        const avatarBg = homeReviewAvatarPalette[initialChar] || @json($defaultAvatarBg);
        const rawAvatarUrl = rev.avatar_url || '';
        const useLetterAvatar = ['Dya slma', 'Karina Wulan Cahyani'].includes(reviewerName) || !rawAvatarUrl || rawAvatarUrl.includes('placeholder') || rawAvatarUrl.includes('unsplash');

        if (avatarEl && avatarFallbackEl) {
            avatarFallbackEl.innerText = initialChar;
            avatarFallbackEl.style.backgroundColor = avatarBg;

            if (useLetterAvatar) {
                avatarEl.classList.add('hidden');
                avatarEl.removeAttribute('src');
                avatarFallbackEl.classList.remove('hidden');
                avatarFallbackEl.classList.add('flex');
            } else {
                avatarFallbackEl.classList.add('hidden');
                avatarFallbackEl.classList.remove('flex');
                avatarEl.classList.remove('hidden');
                avatarEl.onerror = function() {
                    avatarEl.classList.add('hidden');
                    avatarFallbackEl.classList.remove('hidden');
                    avatarFallbackEl.classList.add('flex');
                };
                avatarEl.src = rawAvatarUrl;
                avatarEl.alt = reviewerName;
            }
        }
        if (nameEl) nameEl.innerText = reviewerName;
        if (handleEl) handleEl.innerText = rev.handle || 'Pengunjung Google Maps';
        if (timeAgoEl) timeAgoEl.innerText = rev.time_ago || 'Baru-baru ini';
        if (textEl) textEl.innerText = `"${(rev.content || '').trim()}"`;
        if (orderTagEl) {
            orderTagEl.innerHTML = `<i class="fa-solid fa-mug-saucer mr-1 text-[10px] text-[var(--text)]" aria-hidden="true"></i> ${rev.order_tag || 'Menu Nucomu'}`;
        }

        const starsCount = parseInt(rev.rating || 5, 10) || 5;
        if (ratingNumEl) ratingNumEl.innerText = `${starsCount}.0`;
        if (starsEl) {
            starsEl.innerHTML = '';
            for (let i = 0; i < starsCount; i++) {
                starsEl.innerHTML += '<i class="fa-solid fa-star" aria-hidden="true"></i>';
            }
        }

        const rawPhotos = Array.isArray(rev.review_images) && rev.review_images.length > 0
            ? rev.review_images.slice(0, 4)
            : (rev.review_image ? [rev.review_image] : []);

        if (photosWrapEl && photosGridEl) {
            photosGridEl.innerHTML = '';
            if (rawPhotos.length > 0) {
                photosWrapEl.classList.remove('hidden');
                photosGridEl.className = rawPhotos.length === 1 ? 'grid grid-cols-1 gap-2' : 'grid grid-cols-2 gap-2';
                rawPhotos.forEach((imgUrl) => {
                    const item = document.createElement('div');
                    item.className = 'relative group cursor-pointer aspect-[4/3] rounded-2xl overflow-hidden border border-[var(--border)] bg-[var(--media-bg)]';
                    item.onclick = () => openReviewImagePreview(imgUrl, rev.name);
                    item.innerHTML = `<img src="${imgUrl}" alt="Foto ulasan" onerror="this.onerror=null;this.src='{{ asset('images/nucomu/latte_grabfood.jpg') }}';" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                      <span class="absolute inset-0 bg-black/25 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-semibold gap-1.5"><i class="fa-solid fa-expand"></i><span>Perbesar</span></span>`;
                    photosGridEl.appendChild(item);
                });
            } else {
                photosWrapEl.classList.add('hidden');
            }
        }

        if (modal && content) {
            pauseHomeReview();
            document.body.style.overflow = 'hidden';
            modal.classList.remove('opacity-0', 'pointer-events-none');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }
    }

    function closeSingleReviewModal() {
        const modal = document.getElementById('singleReviewModal');
        const content = document.getElementById('singleReviewModalContent');
        if (modal && content) {
            const wasOpen = !modal.classList.contains('pointer-events-none');
            modal.classList.add('opacity-0', 'pointer-events-none');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            if (wasOpen) {
                const allModal = document.getElementById('allReviewsModal');
                if (!allModal || allModal.classList.contains('pointer-events-none')) {
                    document.body.style.overflow = '';
                    resumeHomeReview();
                }
                if (lastSingleReviewTrigger && typeof lastSingleReviewTrigger.focus === 'function') {
                    lastSingleReviewTrigger.focus();
                }
                lastSingleReviewTrigger = null;
            }
        }
    }

    function openAllReviewsModal() {
        const modal = document.getElementById('allReviewsModal');
        const content = document.getElementById('allReviewsModalContent');
        if (modal && content) {
            pauseHomeReview();
            document.body.style.overflow = 'hidden';
            modal.classList.remove('opacity-0', 'pointer-events-none');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }
    }

    function closeAllReviewsModal() {
        const modal = document.getElementById('allReviewsModal');
        const content = document.getElementById('allReviewsModalContent');
        if (modal && content) {
            modal.classList.add('opacity-0', 'pointer-events-none');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            document.body.style.overflow = '';
            resumeHomeReview();
        }
    }

    function filterModalReviews(mode) {
        const items = document.querySelectorAll('#allReviewsModal .modal-review-item');
        const allBtn = document.getElementById('filterReviewsAllBtn');
        const photoBtn = document.getElementById('filterReviewsPhotoBtn');
        const emptyState = document.getElementById('allReviewsEmptyState');
        let visibleCount = 0;

        items.forEach(item => {
            if (mode === 'with-photo') {
                if (item.getAttribute('data-has-photo') === '1') {
                    item.classList.remove('hidden');
                    visibleCount++;
                } else {
                    item.classList.add('hidden');
                }
            } else {
                item.classList.remove('hidden');
                visibleCount++;
            }
        });

        if (emptyState) {
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }

        if (allBtn && photoBtn) {
            if (mode === 'with-photo') {
                photoBtn.className = 'min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[var(--accent-solid)] text-[var(--accent-solid-text)] transition-all shadow-sm cursor-pointer';
                allBtn.className = 'min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[var(--surface)] hover:bg-[var(--badge-bg)] text-[var(--text-muted)] border border-[var(--border)] transition-all cursor-pointer';
            } else {
                allBtn.className = 'min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[var(--accent-solid)] text-[var(--accent-solid-text)] transition-all shadow-sm cursor-pointer';
                photoBtn.className = 'min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[var(--surface)] hover:bg-[var(--badge-bg)] text-[var(--text-muted)] border border-[var(--border)] transition-all cursor-pointer';
            }
        }
    }

    function openHomeReviewModal() {
        const modal = document.getElementById('homeReviewModal');
        const modalContent = document.getElementById('homeModalContent');
        const ratingInput = document.getElementById('homeRatingInput');
        if (modal && modalContent) {
            pauseHomeReview();
            document.body.style.overflow = 'hidden';
            modal.classList.remove('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-95');
            modalContent.classList.add('scale-100');
            setHomeRating(parseInt(ratingInput?.value || '5', 10) || 5);
        }
    }

    function closeHomeReviewModal() {
        const modal = document.getElementById('homeReviewModal');
        const modalContent = document.getElementById('homeModalContent');
        if (modal && modalContent) {
            modal.classList.add('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            const allModal = document.getElementById('allReviewsModal');
            if (!allModal || allModal.classList.contains('pointer-events-none')) {
                document.body.style.overflow = '';
                resumeHomeReview();
            }
        }
    }

    let homeCurrentRating = 5;
    function setHomeRating(rating) {
        homeCurrentRating = rating;
        const ratingInput = document.getElementById('homeRatingInput');
        if (ratingInput) ratingInput.value = rating;
        const stars = document.getElementById('homeStarRating').children;
        for (let i = 0; i < stars.length; i++) {
            if (i < rating) {
                stars[i].classList.add('text-[var(--nucomu-review-star-color)]');
                stars[i].classList.remove('text-[var(--nucomu-review-star-inactive)]');
            } else {
                stars[i].classList.remove('text-[var(--nucomu-review-star-color)]');
                stars[i].classList.add('text-[var(--nucomu-review-star-inactive)]');
            }
        }
    }

    function previewHomeReviewUpload(input) {
        const label = document.getElementById('homeReviewImageLabel');
        const wrap = document.getElementById('homeReviewUploadPreviewWrap');
        const img = document.getElementById('homeReviewUploadPreviewImg');
        if (input.files && input.files[0]) {
            if (label) label.innerText = input.files[0].name;
            const reader = new FileReader();
            reader.onload = function(e) {
                if (img && wrap) {
                    img.src = e.target.result;
                    wrap.classList.remove('hidden');
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const imgLb = document.getElementById('reviewImageLightbox');
            const singleM = document.getElementById('singleReviewModal');
            const allM = document.getElementById('allReviewsModal');
            const homeM = document.getElementById('homeReviewModal');
            const hadOpenReviewModal = [imgLb, singleM, allM, homeM].some(
                (el) => el && !el.classList.contains('pointer-events-none') && !el.classList.contains('hidden')
            );
            if (!hadOpenReviewModal) return;

            closeReviewImagePreview();
            closeSingleReviewModal();
            closeAllReviewsModal();
            closeHomeReviewModal();
            document.body.style.overflow = '';
            resumeHomeReview();
        }
    });

    // Inisialisasi Panggung Ulasan & Deteksi Teks Terpotong
    let reviewReadMoreResizeTimer = null;
    function initNucomuHomeReviews() {
        // Portal modals directly to document.body so fixed positioning is never trapped by mobile page transforms
        ['singleReviewModal', 'allReviewsModal', 'homeReviewModal', 'reviewImageLightbox'].forEach((modalId) => {
            const modalEl = document.getElementById(modalId);
            if (modalEl && modalEl.parentElement !== document.body) {
                document.body.appendChild(modalEl);
            }
        });

        updateStageCardsPositions();
        updateReviewReadMoreButtons();
        startHomeReviewLoop();

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(updateReviewReadMoreButtons);
        }

        @if(session('open_review_modal') || $errors->hasAny(['name', 'content', 'comment', 'rating', 'handle', 'order_tag', 'review_image']) || session('error'))
            openHomeReviewModal();
        @endif
    }

    window.addEventListener('resize', () => {
        if (reviewReadMoreResizeTimer) clearTimeout(reviewReadMoreResizeTimer);
        reviewReadMoreResizeTimer = setTimeout(updateReviewReadMoreButtons, 120);
    });

    window.toggleMobileReviewMarquee = function () {
        const marqueeEl = document.getElementById('homeReviewMobileMarquee');
        const toggleBtn = document.getElementById('homeReviewMarqueeToggle');
        const iconEl = document.getElementById('homeReviewMarqueeToggleIcon');
        const labelEl = document.getElementById('homeReviewMarqueeToggleLabel');
        if (!marqueeEl || !toggleBtn) return;

        const isPaused = marqueeEl.classList.toggle('is-paused');
        toggleBtn.setAttribute('aria-pressed', isPaused ? 'true' : 'false');
        if (iconEl) iconEl.textContent = isPaused ? 'play_arrow' : 'pause';
        if (labelEl) labelEl.textContent = isPaused ? 'Putar Ulasan' : 'Jeda Ulasan';
    };

    window.updateReviewReadMoreButtons = updateReviewReadMoreButtons;
    window.updateStageCardsPositions = updateStageCardsPositions;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initNucomuHomeReviews);
    } else {
        initNucomuHomeReviews();
    }
</script>
