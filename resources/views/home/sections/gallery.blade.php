<!-- =========================================================================
     SECTION 04: GALERI NUCOMU (3D CURVED CYLINDER CAROUSEL)
     Efek lengkung 3D (dinding silinder), perspective CSS 3D, seamless auto-scroll,
     touch swipe, mouse drag, momentum inertia, dan lightbox detail modal.
     ========================================================================= -->
@php
    // Prioritaskan data galeri aktif dari database/Admin Galeri ($stories dari controller)
    $sourceStories = collect($stories ?? []);

    if ($sourceStories->isEmpty()) {
        try {
            $sourceStories = \App\Models\GalleryItem::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->orderBy('id', 'desc')
                ->get();
        } catch (\Throwable $e) {
            $sourceStories = collect();
        }
    }

    $fallbackGalleryList = [
        [
            'id' => 1,
            'image' => 'images/gallery/interior.jpg',
            'caption' => 'Interior Nucomu Cafe',
            'description' => 'Suasana ruang utama yang tenang dan estetis dengan sentuhan arsitektur monokrom minimalis.',
            'category' => '#AMBIENCE',
            'alt' => 'Interior Nucomu Cafe dengan arsitektur monokrom dan suasana nyaman',
        ],
        [
            'id' => 2,
            'image' => 'images/gallery/area-duduk.jpg',
            'caption' => 'Area duduk nyaman dengan banyak colokan',
            'description' => 'Sudut santai yang luas dan tenang, ideal untuk bekerja, membaca buku, atau berdiskusi.',
            'category' => '#AMBIENCE',
            'alt' => 'Area duduk santai Nucomu Cafe yang nyaman dengan fasilitas colokan listrik',
        ],
        [
            'id' => 3,
            'image' => 'images/gallery/banoffee.jpg',
            'caption' => 'Banoffee — dessert ikonik Nucomu',
            'description' => 'Perpaduan manis pisang segar, saus toffee karamel lembut, dan taburan cokelat artisanal.',
            'category' => '#MENU',
            'alt' => 'Banoffee dessert ikonik Nucomu Cafe dengan lapisan pisang manis dan krim toffee',
        ],
        [
            'id' => 4,
            'image' => 'images/gallery/cheesecake.jpg',
            'caption' => 'Cheesecake creamy favorit pelanggan',
            'description' => 'Kue keju panggang lembut dengan tekstur creamy dan crust renyah gurih.',
            'category' => '#MENU',
            'alt' => 'Cheesecake creamy lembut favorit pelanggan Nucomu Cafe',
        ],
        [
            'id' => 5,
            'image' => 'images/gallery/foto5.jpg',
            'caption' => 'Seduhan Manual Brew Kopi Pilihan',
            'description' => 'Proses ekstraksi manual pour-over menggunakan biji kopi single origin beraroma kaya.',
            'category' => '#COFFEE',
            'alt' => 'Proses seduh manual brew pour-over kopi pilihan oleh barista Nucomu Cafe',
        ],
        [
            'id' => 6,
            'image' => 'images/gallery/foto6.jpg',
            'caption' => 'Signature Latte Art Hangat',
            'description' => 'Espresso bold berpadu dengan susu berbusa lembut berpola seni latte art elegan.',
            'category' => '#COFFEE',
            'alt' => 'Secangkir hot caffe latte dengan seni latte art elegan di Nucomu Cafe',
        ],
        [
            'id' => 7,
            'image' => 'images/gallery/foto7.jpg',
            'caption' => 'Area Terbuka Outdoor Teduh',
            'description' => 'Ruang terbuka berangin sejuk di bawah naungan teduh untuk bersantai di sore hari.',
            'category' => '#SPACE',
            'alt' => 'Sudut ruang outdoor Nucomu Cafe yang teduh, sejuk, dan santai',
        ],
        [
            'id' => 8,
            'image' => 'images/gallery/foto8.jpg',
            'caption' => 'Atmosfer Malam Hangat & Tenang',
            'description' => 'Pencahayaan warm tone temaram menyajikan atmosfer syahdu untuk obrolan malam hari.',
            'category' => '#VIBES',
            'alt' => 'Suasana malam hari yang hangat dan syahdu di Nucomu Cafe',
        ],
    ];

    $rawGalleryCollection = $sourceStories->isNotEmpty()
        ? $sourceStories
        : collect($fallbackGalleryList);

    $resolvedGallery = $rawGalleryCollection->values()->map(function ($rawItem, $index) {
        $rawImage = data_get($rawItem, 'image_url') ?? data_get($rawItem, 'image', '');
        $path = is_string($rawImage) ? trim($rawImage) : '';

        $src = ($path !== '' && ! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://'))
            ? asset(ltrim($path, '/'))
            : $path;

        $caption = trim((string) (data_get($rawItem, 'caption') ?? data_get($rawItem, 'title') ?? 'Nucomu Cafe'));
        if ($caption === '') {
            $caption = 'Nucomu Cafe';
        }

        $description = trim((string) data_get($rawItem, 'description', ''));
        if ($description === '') {
            $description = 'Momen dan suasana hangat yang terekam di Nucomu Cafe Tulungagung.';
        }

        $rawCategory = data_get($rawItem, 'category_badge') ?: data_get($rawItem, 'category', 'NUCOMU');
        $category = '#' . ltrim(strtoupper(trim((string) $rawCategory)), '#');

        $alt = trim((string) data_get($rawItem, 'alt', ''));
        if ($alt === '') {
            $alt = $caption . ' — Nucomu Cafe Tulungagung';
        }

        return [
            'id' => (int) (data_get($rawItem, 'id') ?? ($index + 1)),
            'image' => $path,
            'src' => $src,
            'local_path' => $path,
            'caption' => $caption,
            'description' => $description,
            'category' => $category,
            'alt' => $alt,
        ];
    })->all();

    $totalPhotos = count($resolvedGallery);
    $galleryArray = $resolvedGallery;

    // Duplikasi minimal 3 siklus (atau cukup agar track penuh) untuk perputaran infinite loop yang mulus
    $loopRepeats = $totalPhotos > 0 ? max(3, (int) ceil(12 / $totalPhotos)) : 3;
    $flatCards = [];
    for ($r = 0; $r < $loopRepeats; $r++) {
        foreach ($galleryArray as $origIdx => $item) {
            $flatCards[] = [
                'item' => $item,
                'origIdx' => $origIdx,
                'cardKey' => $r . '_' . $origIdx,
            ];
        }
    }
@endphp

<style>
    /* ======================================================================
       PALET & SECTION HEADER EDITORIAL (LIGHT BASIS + DARK OVERRIDE)
       ====================================================================== */
    #gallery {
        --nucomu-text: #171717;
        --nucomu-accent: #454545;
        --nucomu-subtitle: #686868;
        --nucomu-btn-secondary-bg: #FFFFFF;
        --nucomu-btn-secondary-border: #D0D0CE;
        --nucomu-btn-secondary-hover: #F5F5F3;
        --nucomu-btn-hover-shadow: 0 4px 12px rgba(17, 17, 17, 0.10);
        --nucomu-card-border: 3px solid #FFFFFF;
        --nucomu-card-border-hover: #FFFFFF;
        --nucomu-card-bg: #FFFFFF;
        --nucomu-card-shadow:
            0 2px 8px rgba(17, 17, 17, 0.08),
            0 12px 26px -4px rgba(17, 17, 17, 0.16),
            0 24px 48px -10px rgba(17, 17, 17, 0.18);
        --nucomu-card-shadow-hover:
            0 4px 12px rgba(17, 17, 17, 0.12),
            0 18px 34px -4px rgba(17, 17, 17, 0.22),
            0 30px 58px -10px rgba(17, 17, 17, 0.26);
        --nucomu-feather-start: #FFFFFF;
        --nucomu-feather-mid: rgba(255, 255, 255, 0.55);
    }

    [data-theme="dark"] #gallery,
    .dark #gallery {
        --nucomu-text: var(--text, #F5F5F5);
        --nucomu-accent: var(--text, #F5F5F5);
        --nucomu-subtitle: var(--text-muted, #B5B5B5);
        --nucomu-btn-secondary-bg: transparent;
        --nucomu-btn-secondary-border: var(--btn-outline, rgba(255, 255, 255, 0.50));
        --nucomu-btn-secondary-hover: rgba(255, 255, 255, 0.08);
        --nucomu-btn-hover-shadow: 0 4px 12px rgba(0, 0, 0, 0.45);
        --nucomu-card-border: 1.5px solid rgba(255, 255, 255, 0.22);
        --nucomu-card-border-hover: rgba(255, 255, 255, 0.48);
        --nucomu-card-bg: #141414;
        --nucomu-card-shadow:
            0 2px 10px rgba(0, 0, 0, 0.35),
            0 12px 26px -4px rgba(0, 0, 0, 0.55),
            0 24px 48px -10px rgba(0, 0, 0, 0.65);
        --nucomu-card-shadow-hover:
            0 4px 14px rgba(0, 0, 0, 0.45),
            0 18px 34px -4px rgba(0, 0, 0, 0.65),
            0 30px 58px -10px rgba(0, 0, 0, 0.75);
        --nucomu-feather-start: #101010;
        --nucomu-feather-mid: rgba(16, 16, 16, 0.55);
    }

    #gallery .nucomu-gallery-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 0;
        margin: 0 auto 1.75rem auto;
        padding: 0;
        position: relative;
        z-index: 10;
        max-width: 65rem;
        width: 100%;
    }

    #gallery .nucomu-gallery-header-left {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        min-width: 0;
        width: 100%;
    }

    #gallery .nucomu-gallery-eyebrow {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        padding-left: 0.14em;
        text-transform: uppercase;
        line-height: 1.2;
        color: var(--nucomu-accent);
        margin-bottom: 0.75rem;
    }

    #gallery .nucomu-gallery-header-title {
        font-family: var(--font-heading), Georgia, serif;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        font-style: normal;
        line-height: 1.15;
        letter-spacing: -0.01em;
        color: var(--nucomu-text);
        margin: 0 auto;
        max-width: none;
        width: 100%;
    }

    #gallery .nucomu-gallery-header-title-accent {
        font-style: italic;
        font-weight: 700;
        color: var(--nucomu-accent);
    }

    #gallery .nucomu-gallery-header-subtitle {
        font-size: clamp(0.875rem, 1.1vw, 0.9375rem);
        line-height: 1.55;
        color: var(--nucomu-subtitle);
        max-width: 51.25rem;
        margin: 0.875rem auto 0 auto;
        font-weight: 400;
        text-align: center;
    }

    #gallery .nucomu-gallery-header-right {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 0.75rem;
        margin-top: 1.125rem;
        width: 100%;
    }

    #gallery .nucomu-gallery-header-actions {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 0.625rem;
        width: 100%;
    }

    #gallery .nucomu-gallery-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4375rem;
        width: auto;
        min-height: 2.5rem;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.8125rem;
        line-height: 1.25;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        background-color: var(--nucomu-btn-secondary-bg);
        border: 1px solid var(--nucomu-btn-secondary-border);
        color: var(--nucomu-text);
        font-weight: 500;
        transition:
            background-color 180ms ease,
            border-color 180ms ease,
            color 180ms ease,
            transform 180ms ease,
            box-shadow 180ms ease;
    }

    #gallery .nucomu-gallery-btn-secondary:hover {
        background-color: var(--nucomu-btn-secondary-hover);
        border-color: var(--nucomu-text);
        transform: translateY(-1px);
        box-shadow: var(--nucomu-btn-hover-shadow);
    }

    @media (min-width: 640px) {
        #gallery .nucomu-gallery-badge,
        #gallery .nucomu-gallery-btn-secondary {
            min-height: 2.625rem;
            padding: 0.5625rem 1.125rem;
            font-size: 0.84375rem;
        }
    }

    @media (min-width: 768px) {
        #gallery .nucomu-gallery-header {
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 0;
            margin-bottom: 2.25rem;
        }

        #gallery .nucomu-gallery-header-title {
            white-space: nowrap;
        }

        #gallery .nucomu-gallery-header-right {
            align-items: center;
            text-align: center;
            width: auto;
            flex-shrink: 0;
        }

        #gallery .nucomu-gallery-header-actions {
            width: auto;
            justify-content: center;
            flex-wrap: nowrap;
        }
    }

    @media (min-width: 1024px) {
        #gallery .nucomu-gallery-header {
            margin-bottom: 2.5rem;
        }

        #gallery .nucomu-gallery-header-title {
            white-space: nowrap;
        }
    }

    /* ======================================================================
       MOBILE EDITORIAL PHOTO GALLERY (< 768px ONLY)
       Desktop 3D stage & header (>= 768px) remain completely untouched.
       ====================================================================== */
    #gallery .nucomu-mobile-gallery-carousel {
        display: none;
    }

    #gallery .nucomu-mobile-gallery-track {
        position: relative;
        display: flex;
        overflow-x: auto;
        overflow-y: hidden;
        scroll-snap-type: x mandatory;
        scroll-padding-inline-start: 1rem;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior-x: contain;
        touch-action: pan-x pan-y;
        gap: 0.75rem;
        padding: 0 1.5rem 0.25rem 1rem;
        margin-inline: -1rem;
        scrollbar-width: none;
    }

    #gallery .nucomu-mobile-gallery-track::-webkit-scrollbar {
        display: none;
    }

    #gallery .nucomu-mobile-gallery-slide {
        flex: 0 0 auto;
        width: clamp(13.5rem, 64vw, 16rem);
        scroll-snap-align: start;
        display: flex;
        flex-direction: column;
        text-align: left;
        background: transparent;
        border: 0;
        padding: 0;
        cursor: pointer;
    }

    #gallery .nucomu-mobile-gallery-frame {
        position: relative;
        width: 100%;
        aspect-ratio: 3 / 4;
        border-radius: 0.875rem;
        overflow: hidden;
        background-color: var(--surface-muted, #F5F5F3);
        border: 1px solid rgba(17, 17, 17, 0.08);
        transition:
            transform 320ms cubic-bezier(0.22, 1, 0.36, 1),
            opacity 280ms ease;
    }

    #gallery .nucomu-mobile-gallery-slide:not(.is-current) .nucomu-mobile-gallery-frame {
        opacity: 0.88;
        transform: scale(0.985);
    }

    #gallery .nucomu-mobile-gallery-slide.is-current .nucomu-mobile-gallery-frame {
        opacity: 1;
        transform: scale(1);
    }

    [data-theme="dark"] #gallery .nucomu-mobile-gallery-frame,
    .dark #gallery .nucomu-mobile-gallery-frame {
        background-color: #161616;
        border-color: rgba(255, 255, 255, 0.10);
    }

    #gallery .nucomu-mobile-gallery-slide:active .nucomu-mobile-gallery-frame {
        transform: scale(0.985);
    }

    #gallery .nucomu-mobile-gallery-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    #gallery .nucomu-mobile-gallery-meta {
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
        padding-top: 0.5625rem;
        padding-inline: 0.125rem;
    }

    #gallery .nucomu-mobile-gallery-num {
        font-size: 0.625rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        font-variant-numeric: tabular-nums;
        color: var(--nucomu-subtitle);
        flex-shrink: 0;
    }

    #gallery .nucomu-mobile-gallery-caption {
        font-size: 0.8125rem;
        font-weight: 500;
        line-height: 1.38;
        color: var(--nucomu-text);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    #gallery .nucomu-mobile-gallery-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-top: 0.75rem;
        padding-inline: 0.125rem;
    }

    #gallery .nucomu-mobile-gallery-dots {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    #gallery .nucomu-mobile-gallery-dot {
        width: 0.3125rem;
        height: 0.3125rem;
        padding: 0;
        border: 0;
        border-radius: 9999px;
        background-color: #D0D0CE;
        cursor: pointer;
        transition: width 220ms ease, background-color 220ms ease;
    }

    [data-theme="dark"] #gallery .nucomu-mobile-gallery-dot,
    .dark #gallery .nucomu-mobile-gallery-dot {
        background-color: rgba(255, 255, 255, 0.24);
    }

    #gallery .nucomu-mobile-gallery-dot.is-active {
        width: 1.125rem;
        background-color: var(--nucomu-text);
    }

    #gallery .nucomu-mobile-gallery-counter {
        font-size: 0.6875rem;
        font-weight: 500;
        letter-spacing: 0.08em;
        font-variant-numeric: tabular-nums;
        color: var(--nucomu-subtitle);
        flex-shrink: 0;
    }

    @media (max-width: 767px) {
        #gallery {
            padding-top: calc(4.5rem + env(safe-area-inset-top, 0px));
            padding-bottom: 2rem;
        }

        #gallery .nucomu-gallery-header {
            align-items: flex-start;
            text-align: left;
            margin-bottom: 1.25rem;
        }

        #gallery .nucomu-gallery-header-left {
            align-items: flex-start;
            text-align: left;
        }

        #gallery .nucomu-gallery-eyebrow {
            font-size: 0.625rem;
            font-weight: 600;
            letter-spacing: 0.18em;
            padding-left: 0;
            color: #8A8A86;
            margin-bottom: 0.5rem;
        }

        #gallery .nucomu-gallery-header-title {
            font-size: clamp(1.875rem, 7.8vw, 2.25rem);
            font-weight: 600;
            line-height: 1.05;
            letter-spacing: -0.02em;
            margin: 0;
        }

        #gallery .nucomu-gallery-header-title-accent {
            font-style: normal;
            font-weight: 600;
            color: inherit;
        }

        #gallery .nucomu-gallery-header-subtitle {
            font-size: 0.84375rem;
            line-height: 1.55;
            text-align: left;
            max-width: 34ch;
            margin: 0.5rem 0 0 0;
            color: #686868;
        }

        #gallery .nucomu-gallery-header-right {
            display: none !important;
        }

        #gallery .nucomu-mobile-gallery-carousel {
            display: block;
        }

        #gallery #circularGalleryStage {
            display: none !important;
        }

        #galleryDetailModal .nucomu-gallery-modal-cat-wrap {
            display: none !important;
        }

        /* Mobile Scroll Reveal Choreography (runs once when first entering viewport) */
        #gallery.is-mobile-reveal-ready .nucomu-gallery-eyebrow,
        #gallery.is-mobile-reveal-ready .nucomu-gallery-header-title,
        #gallery.is-mobile-reveal-ready .nucomu-gallery-header-subtitle,
        #gallery.is-mobile-reveal-ready .nucomu-mobile-gallery-slide,
        #gallery.is-mobile-reveal-ready .nucomu-mobile-gallery-footer {
            opacity: 0;
        }

        #gallery.is-mobile-reveal-ready .nucomu-gallery-header-subtitle {
            transform: translate3d(0, 8px, 0);
        }

        #gallery.is-mobile-reveal-ready .nucomu-mobile-gallery-slide {
            transform: translate3d(0, 14px, 0);
        }

        #gallery.is-mobile-reveal-ready .nucomu-gallery-eyebrow,
        #gallery.is-mobile-reveal-ready .nucomu-gallery-header-title {
            transition: opacity 500ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        #gallery.is-mobile-reveal-ready .nucomu-gallery-header-subtitle {
            transition:
                opacity 520ms cubic-bezier(0.22, 1, 0.36, 1) 90ms,
                transform 520ms cubic-bezier(0.22, 1, 0.36, 1) 90ms;
        }

        #gallery.is-mobile-reveal-ready .nucomu-mobile-gallery-slide {
            transition:
                opacity 560ms cubic-bezier(0.22, 1, 0.36, 1) calc(140ms + min(var(--mobile-slide-idx, 0), 3) * 75ms),
                transform 560ms cubic-bezier(0.22, 1, 0.36, 1) calc(140ms + min(var(--mobile-slide-idx, 0), 3) * 75ms);
        }

        #gallery.is-mobile-reveal-ready .nucomu-mobile-gallery-footer {
            transition: opacity 480ms cubic-bezier(0.22, 1, 0.36, 1) 260ms;
        }

        #gallery.is-mobile-reveal-ready.nucomu-mobile-gallery-in-view .nucomu-gallery-eyebrow,
        #gallery.is-mobile-reveal-ready.nucomu-mobile-gallery-in-view .nucomu-gallery-header-title,
        #gallery.is-mobile-reveal-ready.nucomu-mobile-gallery-in-view .nucomu-gallery-header-subtitle,
        #gallery.is-mobile-reveal-ready.nucomu-mobile-gallery-in-view .nucomu-mobile-gallery-slide,
        #gallery.is-mobile-reveal-ready.nucomu-mobile-gallery-in-view .nucomu-mobile-gallery-footer {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    @media (min-width: 768px) {
        #gallery .nucomu-mobile-gallery-carousel {
            display: none !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #gallery.is-mobile-reveal-ready .nucomu-gallery-eyebrow,
        #gallery.is-mobile-reveal-ready .nucomu-gallery-header-title,
        #gallery.is-mobile-reveal-ready .nucomu-gallery-header-subtitle,
        #gallery.is-mobile-reveal-ready .nucomu-mobile-gallery-slide,
        #gallery.is-mobile-reveal-ready .nucomu-mobile-gallery-footer {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }

        #gallery .nucomu-mobile-gallery-track {
            scroll-behavior: auto;
        }

        #gallery .nucomu-mobile-gallery-frame,
        #gallery .nucomu-mobile-gallery-dot,
        #gallery .nucomu-mobile-gallery-slide:not(.is-current) .nucomu-mobile-gallery-frame,
        #gallery .nucomu-mobile-gallery-slide.is-current .nucomu-mobile-gallery-frame,
        #gallery .nucomu-mobile-gallery-slide:active .nucomu-mobile-gallery-frame {
            transition: none;
            transform: none;
            opacity: 1;
        }
    }

    /* ======================================================================
       CIRCULAR 3D GALLERY STAGE (FRAMELESS STAGE ON WHITE BACKGROUND)
       Tanpa kotak/border/shadow pembungkus; clipping horizontal dijaga tetap rapi
       ====================================================================== */
    #circularGalleryStage {
        position: relative;
        background-color: transparent;
        overflow-x: clip;
        overflow-y: visible;
        user-select: none;
        -webkit-user-select: none;
        touch-action: pan-y;
    }

    /* Direct Parent Track: Memberikan perspective 3D (1200px) TANPA overflow: hidden */
    .gallery-3d-viewport {
        position: relative;
        z-index: 10;
        width: 100%;
        height: 100%;
        perspective: 1200px;
        -webkit-perspective: 1200px;
        perspective-origin: 50% 50%;
        cursor: default;
    }
    .gallery-3d-viewport.is-dragging {
        cursor: grabbing;
    }

    /* 3D Track: transform-style preserve-3d TANPA overflow: hidden */
    .gallery-3d-track {
        position: relative;
        width: 100%;
        height: 100%;
        transform-style: preserve-3d;
        -webkit-transform-style: preserve-3d;
        will-change: transform;
    }

    /* Kartu 3D Silinder (Rasio Seragam 3:4 agar tidak gepeng) */
    .carousel-3d-card {
        position: absolute;
        top: 50%;
        left: 0;
        aspect-ratio: 3 / 4;
        cursor: pointer;
        transform-origin: center center;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        will-change: transform, filter, opacity;
        border-radius: 18px;
        overflow: hidden;
        border: var(--nucomu-card-border);
        box-shadow: var(--nucomu-card-shadow);
        background-color: var(--nucomu-card-bg);
        transition: border-color 220ms ease, box-shadow 220ms ease;
    }
    .carousel-3d-card:hover {
        border-color: var(--nucomu-card-border-hover);
        box-shadow: var(--nucomu-card-shadow-hover);
    }
    @media (min-width: 640px) {
        .carousel-3d-card {
            border-radius: 20px;
        }
    }

    /* Side Feathers untuk pembauran visual tepi kiri & kanan sesuai tema aktif */
    .circular-gallery-feather-left {
        position: absolute;
        inset-block: 0;
        left: 0;
        width: 32px;
        background: linear-gradient(to right, var(--nucomu-feather-start) 0%, var(--nucomu-feather-mid) 50%, transparent 100%);
        pointer-events: none;
        z-index: 20;
    }
    .circular-gallery-feather-right {
        position: absolute;
        inset-block: 0;
        right: 0;
        width: 32px;
        background: linear-gradient(to left, var(--nucomu-feather-start) 0%, var(--nucomu-feather-mid) 50%, transparent 100%);
        pointer-events: none;
        z-index: 20;
    }
    @media (min-width: 640px) {
        .circular-gallery-feather-left,
        .circular-gallery-feather-right {
            width: 64px;
        }
    }

</style>

<section id="gallery"
         class="{{ request()->routeIs('gallery') ? 'pt-24 sm:pt-28 lg:pt-32' : 'pt-10 sm:pt-12 lg:pt-14' }} pb-12 sm:pb-14 lg:pb-16 relative z-10 bg-[#FFFFFF] dark:bg-[var(--bg-section-alt)] text-[var(--text)] border-b border-[var(--border-soft)] overflow-hidden select-none">

    <div class="w-full max-w-[115rem] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Section Header (Split 1 Baris Desktop: Kiri Eyebrow, Judul Cormorant Garamond & Subjudul | Kanan Aksi - Serasi dengan Ulasan) -->
        <div class="nucomu-gallery-header">
            <div class="nucomu-gallery-header-left">
                <span class="nucomu-gallery-eyebrow font-body">GALERI NUCOMU</span>
                <h2 class="nucomu-gallery-header-title">
                    Sudut &amp; Momen <span class="block md:inline">di <span class="nucomu-gallery-header-title-accent">Nucomu</span></span>
                </h2>
                <p class="nucomu-gallery-header-subtitle font-body">
                    Potret sudut arsitektur monokrom, detail seduhan kopi artisanal, dan kehangatan ruang kami di Tulungagung.
                </p>
            </div>

            <div class="nucomu-gallery-header-right hidden md:flex">
                <div class="nucomu-gallery-header-actions font-body">
                    @if(request()->routeIs('gallery'))
                        <a href="{{ route('home') }}#gallery"
                           onclick="if (window.history.length > 1 && document.referrer && document.referrer.includes(window.location.host)) { event.preventDefault(); window.history.back(); }"
                           class="nucomu-gallery-btn-secondary group"
                           aria-label="Kembali ke Beranda Nucomu Cafe">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 transition-transform duration-200 group-hover:-translate-x-0.5" aria-hidden="true">
                                <path d="M19 12H5"/>
                                <path d="M12 19l-7-7 7-7"/>
                            </svg>
                            <span>Kembali ke Beranda</span>
                        </a>
                    @else
                        <a href="{{ route('gallery') }}"
                           class="nucomu-gallery-btn-secondary group"
                           aria-label="Buka arsip galeri lengkap Nucomu Cafe">
                            <span>Buka Arsip Galeri</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">
                                <path d="M7 17L17 7"/>
                                <path d="M7 7h10v10"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        @if($totalPhotos > 0)
        <!-- MOBILE EDITORIAL PHOTO CAROUSEL (< 768px — Minimalist monochrome swipe + peek) -->
        <div id="mobileGalleryCarousel"
             class="nucomu-mobile-gallery-carousel md:hidden"
             role="region"
             aria-roledescription="carousel"
             aria-label="Galeri Foto Nucomu Mobile">
            <div id="mobileGalleryTrack" class="nucomu-mobile-gallery-track">
                @foreach($galleryArray as $mIdx => $mItem)
                    <button type="button"
                            data-mobile-gallery-slide="{{ $mIdx }}"
                            style="--mobile-slide-idx: {{ $mIdx }};"
                            onclick="openGalleryModalFromIndex({{ $mIdx }})"
                            aria-label="Lihat foto {{ $mIdx + 1 }} dari {{ $totalPhotos }}: {{ $mItem['caption'] }}"
                            class="nucomu-mobile-gallery-slide {{ $mIdx === 0 ? 'is-current' : '' }} focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)] rounded-xl">
                        <div class="nucomu-mobile-gallery-frame">
                            <img src="{{ $mItem['src'] }}"
                                 alt="{{ $mItem['alt'] }}"
                                 loading="{{ $mIdx < 2 ? 'eager' : 'lazy' }}"
                                 draggable="false"
                                 onerror="window.handleGalleryImgError(this, '{{ $mItem['local_path'] }}', {{ $mItem['id'] }}, @js($mItem['caption']), @js($mItem['category']))">
                        </div>
                        <div class="nucomu-mobile-gallery-meta font-body">
                            <span class="nucomu-mobile-gallery-num">{{ str_pad((string) ($mIdx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="nucomu-mobile-gallery-caption">{{ $mItem['caption'] }}</span>
                        </div>
                    </button>
                @endforeach
            </div>

            @if($totalPhotos > 1)
                <div class="nucomu-mobile-gallery-footer font-body">
                    <div class="nucomu-mobile-gallery-dots" role="tablist" aria-label="Pilih foto galeri">
                        @foreach($galleryArray as $dotIdx => $dotItem)
                            <button type="button"
                                    class="nucomu-mobile-gallery-dot {{ $dotIdx === 0 ? 'is-active' : '' }}"
                                    data-mobile-gallery-dot="{{ $dotIdx }}"
                                    onclick="scrollMobileGalleryToIndex({{ $dotIdx }})"
                                    aria-label="Foto {{ $dotIdx + 1 }} dari {{ $totalPhotos }}"
                                    aria-current="{{ $dotIdx === 0 ? 'true' : 'false' }}"></button>
                        @endforeach
                    </div>
                    <span id="mobileGalleryCounter" class="nucomu-mobile-gallery-counter">
                        01 / {{ str_pad((string) $totalPhotos, 2, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
            @endif
        </div>

        <!-- ==============================================================
             CIRCULAR 3D GALLERY STAGE (DESKTOP >= 768px)
             ============================================================== -->
        <div id="circularGalleryStage"
             class="hidden md:block relative w-full mt-0 mb-1 sm:mb-2"
             style="height: clamp(21.25rem, 48vh, 29.75rem);">

            <!-- Soft Edge Fade Gradients -->
            <div class="circular-gallery-feather-left" aria-hidden="true"></div>
            <div class="circular-gallery-feather-right" aria-hidden="true"></div>

            <!-- Direct Track Parent Viewport (Perspective 1200px) -->
            <div id="gallery3DViewport" class="gallery-3d-viewport">
                <!-- 3D Track (transform-style: preserve-3d) -->
                <div id="gallery3DTrack" class="gallery-3d-track">
                    @foreach($flatCards as $idx => $cardData)
                        @php
                            $it = $cardData['item'];
                            $origIdx = $cardData['origIdx'];
                        @endphp
                        <div class="carousel-3d-card group/c"
                             data-orig-idx="{{ $origIdx }}"
                             style="width: clamp(11.875rem, 46vw, 17.1875rem);">
                            <!-- Foto Tiap Item dengan src lokal berbeda, alt deskriptif, loading lazy, object-fit cover, dan onerror fallback -->
                            <img src="{{ $it['src'] }}"
                                 alt="{{ $it['alt'] }}"
                                 loading="lazy"
                                 draggable="false"
                                 onerror="window.handleGalleryImgError(this, '{{ addslashes($it['local_path']) }}', {{ (int) $it['id'] }}, '{{ addslashes($it['caption']) }}', '{{ addslashes($it['category']) }}')"
                                 class="w-full h-full object-cover pointer-events-none select-none">
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
        @else
        <div class="text-center py-20 nu-glass-card rounded-3xl max-w-xl mx-auto p-8 shadow-[var(--shadow)]">
            <i class="fa-solid fa-images text-3xl text-[var(--text-muted)] mb-3 block"></i>
            <h3 class="text-base font-bold text-[var(--text)] mb-1">Galeri Foto Belum Tersedia</h3>
            <p class="text-xs text-[var(--text-muted)]">Foto galeri akan segera diperbarui di Nucomu Cafe.</p>
        </div>
        @endif

    </div>

</section>

<!-- =========================================================================
     LIGHTBOX / DETAIL MODAL UNTUK GALERI FOTO 3D
     ========================================================================= -->
<div id="galleryDetailModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="galleryModalTitle"
     class="fixed inset-0 z-[90] flex items-center justify-center p-3 sm:p-6 bg-black/80 backdrop-blur-md opacity-0 pointer-events-none transition-opacity duration-300"
     onclick="closeGalleryDetailModal()">
    <div id="galleryDetailModalContent"
         class="bg-[#171717] w-full max-w-2xl rounded-[14px] sm:rounded-[20px] border border-white/20 shadow-2xl relative transform scale-95 transition-transform duration-300 max-h-[92vh] flex flex-col overflow-hidden font-body text-white"
         onclick="event.stopPropagation()">

        <!-- Modal Header -->
        <div class="p-4 sm:p-5 border-b border-white/10 flex items-center justify-between gap-3 bg-[#202020]">
            <div class="flex items-center gap-2.5">
                <span class="nucomu-gallery-modal-cat-wrap inline-flex items-center gap-2.5">
                    <span id="galleryModalCategory" class="px-2.5 py-0.5 rounded-full bg-white/15 text-[11px] font-mono uppercase tracking-wider text-white"></span>
                    <span class="text-white/40 font-mono text-xs">|</span>
                </span>
                <span id="galleryModalCounter" class="font-mono text-xs text-white/70"></span>
            </div>

            <button type="button"
                    onclick="closeGalleryDetailModal()"
                    aria-label="Tutup pratinjau"
                    class="w-11 h-11 rounded-full bg-white/10 hover:bg-white hover:text-black text-white flex items-center justify-center transition-colors cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Modal Image Area with Prev/Next Navigation -->
        <div class="relative w-full max-h-[58vh] overflow-hidden flex items-center justify-center bg-black">
            <img id="galleryModalImg"
                 src=""
                 alt=""
                 class="max-w-full max-h-[58vh] object-contain mx-auto filter contrast-105">

            <button type="button"
                    onclick="galleryModalStep(-1)"
                    class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/65 hover:bg-white hover:text-black text-white border border-white/20 flex items-center justify-center transition-all cursor-pointer"
                    aria-label="Foto Sebelumnya">
                <i class="fa-solid fa-chevron-left text-xs"></i>
            </button>

            <button type="button"
                    onclick="galleryModalStep(1)"
                    class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/65 hover:bg-white hover:text-black text-white border border-white/20 flex items-center justify-center transition-all cursor-pointer"
                    aria-label="Foto Selanjutnya">
                <i class="fa-solid fa-chevron-right text-xs"></i>
            </button>
        </div>

        <!-- Modal Footer: Title & Full Description -->
        <div class="p-4 sm:p-5 border-t border-white/10 bg-[#1A1A1A] text-left">
            <h4 id="galleryModalTitle" class="text-xl sm:text-2xl font-semibold leading-tight font-editorial text-white"></h4>
            <p id="galleryModalDesc" class="text-xs sm:text-[13.5px] text-neutral-300 mt-1.5 font-body leading-relaxed"></p>
        </div>
    </div>
</div>

<!-- =========================================================================
     JAVASCRIPT CONTROLLER: CIRCULAR 3D CURVED CYLINDER (REQUESTANIMATIONFRAME)
     ========================================================================= -->
<script>
// Handler Global Onerror: Menampilkan placeholder abu-abu gelap unik per kartu jika gambar gagal dimuat
window.handleGalleryImgError = function(imgEl, fileName, cardNum, caption, category) {
    console.warn(`[Galeri Nucomu] Gagal memuat file gambar: "${fileName}" (Kartu #${cardNum} - ${caption})`);

    // Hentikan rekursi jika SVG placeholder di bawah ini memicu error
    imgEl.onerror = null;

    // Palet warna abu-abu gelap elegan monokrom yang berbeda per kartu
    const darkPalettes = [
        { bg: '#141414', border: '#2B2B2B', accent: '#B5B5B5' },
        { bg: '#1A1A1A', border: '#333333', accent: '#D4D4D4' },
        { bg: '#181818', border: '#2E2E2E', accent: '#C8C8C8' },
        { bg: '#1E1E1E', border: '#363636', accent: '#F5F5F5' },
        { bg: '#191919', border: '#2F2F2F', accent: '#A8A8A8' },
        { bg: '#161616', border: '#2B2B2B', accent: '#CCCCCC' },
        { bg: '#1B1B1B', border: '#333333', accent: '#E0E0E0' },
        { bg: '#121212', border: '#262626', accent: '#B5B5B5' }
    ];

    const theme = darkPalettes[(cardNum - 1) % darkPalettes.length];
    const safeCaption = (caption || 'Nucomu Cafe').replace(/[<>&"]/g, (c) => ({ '<': '&lt;', '>': '&gt;', '&': '&amp;', '"': '&quot;' })[c]);
    const safeCategory = (category || '#GALLERY').replace(/[<>&"]/g, '');
    const cleanFileName = (fileName || '').split('/').pop();

    // SVG Placeholder potret 3:4 (600x800)
    const svgContent = `
        <svg xmlns="http://www.w3.org/2000/svg" width="600" height="800" viewBox="0 0 600 800">
            <rect width="600" height="800" fill="${theme.bg}"/>
            <rect x="24" y="24" width="552" height="752" rx="28" fill="none" stroke="${theme.border}" stroke-width="2" stroke-dasharray="8 6"/>
            <rect x="210" y="240" width="180" height="36" rx="18" fill="#222222" stroke="${theme.border}" stroke-width="1.5"/>
            <text x="300" y="263" text-anchor="middle" fill="${theme.accent}" font-family="'DM Sans', sans-serif" font-size="13" font-weight="700" letter-spacing="2">${safeCategory} · #${cardNum}</text>
            <circle cx="300" cy="370" r="54" fill="#202020" stroke="${theme.border}" stroke-width="2"/>
            <path d="M280 358h40l8 12h18c4.4 0 8 3.6 8 8v40c0 4.4-3.6 8-8 8H254c-4.4 0-8-3.6-8-8v-40c0-4.4 3.6-8 8-8h18l8-12z" fill="none" stroke="#666666" stroke-width="3" stroke-linejoin="round"/>
            <circle cx="300" cy="390" r="14" fill="none" stroke="#666666" stroke-width="3"/>
            <text x="300" y="480" text-anchor="middle" fill="#E8E8E8" font-family="'Cormorant Garamond', Georgia, serif" font-size="24" font-weight="600">${safeCaption}</text>
            <text x="300" y="520" text-anchor="middle" fill="#888888" font-family="monospace" font-size="14">${cleanFileName}</text>
            <text x="300" y="555" text-anchor="middle" fill="#555555" font-family="'DM Sans', sans-serif" font-size="12">File belum ditemukan di ${fileName}</text>
        </svg>
    `.trim();

    imgEl.src = 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(svgContent);
};

(function() {
    const rawGalleryItems = @json($galleryArray);
    if (!rawGalleryItems || rawGalleryItems.length === 0) return;

    // --- Konfigurasi 3D Silinder & Gerakan ---
    const CONFIG = {
        autoSpeed: 0.65,         // Kecepatan auto-scroll ke kiri (pixel per frame)
        gap: 16,                 // Jarak horizontal antar kartu (pixel)
        maxAngle: 38,            // Sudut rotasi maksimum (derajat) ke arah tepi
        maxDepth: 220,           // Jarak kedalaman maksimum translateZ negatif (pixel)
        minScale: 0.88,          // Skala kartu saat berada di tepi paling luar
        dimmingFactor: 0.15,     // Redup sangat halus saat kartu mundur ke tepi
        lerpEase: 0.085,         // Kehalusan transisi gerakan lerp (0.05 - 0.12)
    };

    let galleryModalIndex = 0;
    const modalEl = document.getElementById('galleryDetailModal');
    const modalContent = document.getElementById('galleryDetailModalContent');
    if (modalEl && modalEl.parentElement !== document.body) {
        document.body.appendChild(modalEl);
    }

    // Mobile Horizontal Carousel Indicator & Snap Sync
    const mobileGalleryTrack = document.getElementById('mobileGalleryTrack');
    const mobileGallerySlides = mobileGalleryTrack
        ? Array.from(mobileGalleryTrack.querySelectorAll('[data-mobile-gallery-slide]'))
        : [];
    const mobileGalleryDots = Array.from(document.querySelectorAll('[data-mobile-gallery-dot]'));
    const mobileGalleryCounter = document.getElementById('mobileGalleryCounter');
    const totalMobileSlides = mobileGallerySlides.length;

    function updateMobileGalleryIndicator(activeIndex) {
        if (totalMobileSlides === 0) return;
        const safeIdx = Math.max(0, Math.min(totalMobileSlides - 1, activeIndex));
        mobileGallerySlides.forEach((slide, idx) => {
            slide.classList.toggle('is-current', idx === safeIdx);
        });
        mobileGalleryDots.forEach((dot) => {
            const dotIdx = parseInt(dot.getAttribute('data-mobile-gallery-dot') || '-1', 10);
            const isActive = dotIdx === safeIdx;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-current', isActive ? 'true' : 'false');
        });
        if (mobileGalleryCounter) {
            const padIdx = String(safeIdx + 1).padStart(2, '0');
            const padTotal = String(totalMobileSlides).padStart(2, '0');
            mobileGalleryCounter.textContent = padIdx + ' / ' + padTotal;
        }
    }

    // Mobile-Only Scroll Reveal (triggers once on first viewport entry)
    const galleryRootEl = document.getElementById('gallery');
    const prefersReducedMotionEarly = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (galleryRootEl && window.innerWidth < 768 && !prefersReducedMotionEarly) {
        let hasRevealedMobileGallery = false;
        const revealMobileGalleryOnce = () => {
            if (hasRevealedMobileGallery) return;
            hasRevealedMobileGallery = true;
            requestAnimationFrame(() => {
                galleryRootEl.classList.add('nucomu-mobile-gallery-in-view');
            });
        };

        galleryRootEl.classList.add('is-mobile-reveal-ready');

        if ('IntersectionObserver' in window) {
            const mobileGalleryRevealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting && (entry.intersectionRatio >= 0.12 || entry.intersectionRect.height >= 48)) {
                        revealMobileGalleryOnce();
                        mobileGalleryRevealObserver.disconnect();
                    }
                });
            }, {
                threshold: [0, 0.12, 0.25],
                rootMargin: '0px 0px -6% 0px',
            });
            mobileGalleryRevealObserver.observe(galleryRootEl);

            const mobileGaleriPage = galleryRootEl.closest('.mobile-home-page[data-mobile-page="galeri"]');
            if (mobileGaleriPage && 'MutationObserver' in window) {
                const tabMutationObserver = new MutationObserver(() => {
                    if (mobileGaleriPage.classList.contains('is-active-mobile-page')) {
                        const rect = galleryRootEl.getBoundingClientRect();
                        if (rect.height > 0 && rect.top < window.innerHeight && rect.bottom > 0) {
                            revealMobileGalleryOnce();
                            mobileGalleryRevealObserver.disconnect();
                            tabMutationObserver.disconnect();
                        }
                    }
                });
                tabMutationObserver.observe(mobileGaleriPage, { attributes: true, attributeFilter: ['class'] });
            }
        } else {
            revealMobileGalleryOnce();
        }
    }

    window.scrollMobileGalleryToIndex = function(index) {
        if (!mobileGalleryTrack || totalMobileSlides === 0) return;
        const safeIdx = Math.max(0, Math.min(totalMobileSlides - 1, index));
        const targetSlide = mobileGallerySlides[safeIdx];
        if (!targetSlide) return;

        const padStart = parseFloat(getComputedStyle(mobileGalleryTrack).paddingLeft || '12') || 12;
        const targetLeft = Math.max(0, targetSlide.offsetLeft - padStart);
        mobileGalleryTrack.scrollTo({
            left: targetLeft,
            behavior: window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
        });
        updateMobileGalleryIndicator(safeIdx);
    };

    if (mobileGalleryTrack && totalMobileSlides > 1) {
        let mobileScrollRaf = null;
        mobileGalleryTrack.addEventListener('scroll', () => {
            if (mobileScrollRaf) return;
            mobileScrollRaf = requestAnimationFrame(() => {
                mobileScrollRaf = null;
                const padStart = parseFloat(getComputedStyle(mobileGalleryTrack).paddingLeft || '12') || 12;
                const currentLeft = mobileGalleryTrack.scrollLeft + padStart;
                let closestIdx = 0;
                let closestDist = Infinity;

                mobileGallerySlides.forEach((slide, idx) => {
                    const dist = Math.abs(slide.offsetLeft - currentLeft);
                    if (dist < closestDist) {
                        closestDist = dist;
                        closestIdx = idx;
                    }
                });

                updateMobileGalleryIndicator(closestIdx);
            });
        }, { passive: true });
    }
    const modalImg = document.getElementById('galleryModalImg');
    const modalCategory = document.getElementById('galleryModalCategory');
    const modalCounter = document.getElementById('galleryModalCounter');
    const modalTitle = document.getElementById('galleryModalTitle');
    const modalDesc = document.getElementById('galleryModalDesc');

    // 1. Lightbox Modal Controller
    window.openGalleryModalFromIndex = function(idx) {
        if (!modalEl || !modalContent) return;
        galleryModalIndex = ((idx % rawGalleryItems.length) + rawGalleryItems.length) % rawGalleryItems.length;
        updateModalData();
        modalEl.classList.remove('opacity-0', 'pointer-events-none');
        modalContent.classList.remove('scale-95');
        modalContent.classList.add('scale-100');
        document.body.style.overflow = 'hidden';
    };

    window.closeGalleryDetailModal = function() {
        if (!modalEl || !modalContent) return;
        modalEl.classList.add('opacity-0', 'pointer-events-none');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95');
        document.body.style.overflow = '';
    };

    function updateModalData() {
        const item = rawGalleryItems[galleryModalIndex];
        if (!item) return;
        if (modalImg) {
            modalImg.src = item.src || item.image;
            modalImg.alt = item.alt || item.caption;
            modalImg.onerror = function() {
                window.handleGalleryImgError(modalImg, item.local_path || item.image, item.id || (galleryModalIndex + 1), item.caption, item.category);
            };
        }
        if (modalCategory) modalCategory.textContent = item.category;
        if (modalCounter) modalCounter.textContent = (galleryModalIndex + 1) + ' / ' + rawGalleryItems.length;
        if (modalTitle) modalTitle.textContent = item.caption;
        if (modalDesc) modalDesc.textContent = item.description;
    }

    window.galleryModalStep = function(step) {
        galleryModalIndex = (galleryModalIndex + step + rawGalleryItems.length) % rawGalleryItems.length;
        updateModalData();
    };

    window.addEventListener('keydown', function(e) {
        if (modalEl && !modalEl.classList.contains('pointer-events-none')) {
            if (e.key === 'Escape') closeGalleryDetailModal();
            if (e.key === 'ArrowRight') galleryModalStep(1);
            if (e.key === 'ArrowLeft') galleryModalStep(-1);
        }
    });

    // 2. Inisialisasi Carousel 3D Lengkung
    const stageEl = document.getElementById('circularGalleryStage');
    const viewportEl = document.getElementById('gallery3DViewport');
    const trackEl = document.getElementById('gallery3DTrack');
    if (!stageEl || !viewportEl || !trackEl) return;

    const cards = Array.from(trackEl.querySelectorAll('.carousel-3d-card'));
    const totalCards = cards.length;
    if (totalCards === 0) return;

    let viewportWidth = viewportEl.clientWidth || stageEl.clientWidth || 1000;
    let cardWidth = cards[0].offsetWidth || 250;
    let cardStride = cardWidth + CONFIG.gap;
    let totalTrackWidth = totalCards * cardStride;

    // Posisi dasar tiap kartu dalam track
    cards.forEach((card, idx) => {
        card.baseX = idx * cardStride;
    });

    function recalculateLayout() {
        viewportWidth = viewportEl.clientWidth || stageEl.clientWidth || window.innerWidth || 1000;
        if (cards[0]) {
            cardWidth = cards[0].offsetWidth || 210;
            cardStride = cardWidth + CONFIG.gap;
            totalTrackWidth = totalCards * cardStride;
            cards.forEach((card, idx) => {
                card.baseX = idx * cardStride;
            });
        }
        if (typeof renderFrame === 'function') {
            renderFrame();
        }
    }
    let galleryResizeTimer = null;
    window.addEventListener('resize', () => {
        if (galleryResizeTimer) clearTimeout(galleryResizeTimer);
        galleryResizeTimer = setTimeout(recalculateLayout, 120);
    }, { passive: true });
    window.refreshNucomu3DGallery = function() {
        recalculateLayout();
        if (typeof startGalleryLoop === 'function' && window.innerWidth >= 768) {
            isGalleryInViewport = true;
            startGalleryLoop();
        }
    };

    // Variabel gerak & interaksi
    let scrollX = 0;
    let targetScrollX = 0;
    let isDragging = false;
    let dragStartX = 0;
    let dragStartY = 0;
    let dragStartScrollX = 0;
    let lastDragX = 0;
    let velocity = 0;
    let hasMoved = false;
    let isHovered = false;
    let isDown = false;

    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Event Hover
    stageEl.addEventListener('mouseenter', () => { isHovered = true; });
    stageEl.addEventListener('mouseleave', () => { isHovered = false; });

    // Pointer Drag (hanya aktif saat benar-benar ditarik horizontal, tidak mengganggu scroll halaman)
    viewportEl.addEventListener('pointerdown', (e) => {
        // Abaikan tombol kanan mouse
        if (e.pointerType === 'mouse' && e.button !== 0) return;

        isDown = true;
        isDragging = false;
        hasMoved = false;
        dragStartX = e.clientX;
        dragStartY = e.clientY;
        lastDragX = e.clientX;
        dragStartScrollX = targetScrollX;
        velocity = 0;
    });

    viewportEl.addEventListener('pointermove', (e) => {
        if (!isDown) return;

        const deltaX = e.clientX - dragStartX;
        const deltaY = e.clientY - dragStartY;

        if (!isDragging && Math.abs(deltaY) > Math.abs(deltaX) && Math.abs(deltaY) > 6) {
            isDown = false;
            return;
        }

        if (Math.abs(deltaX) > 6 && Math.abs(deltaX) > Math.abs(deltaY)) {
            hasMoved = true;
            if (!isDragging) {
                isDragging = true;
                viewportEl.classList.add('is-dragging');
                try {
                    viewportEl.setPointerCapture(e.pointerId);
                } catch (_) {}
            }
        }

        if (isDragging) {
            const stepX = e.clientX - lastDragX;
            velocity = stepX;
            lastDragX = e.clientX;
            targetScrollX -= stepX;
        }
    });

    function handlePointerEnd(e) {
        if (!isDown) return;
        isDown = false;
        viewportEl.classList.remove('is-dragging');

        try {
            if (viewportEl.hasPointerCapture && viewportEl.hasPointerCapture(e.pointerId)) {
                viewportEl.releasePointerCapture(e.pointerId);
            }
        } catch (_) {}

        if (isDragging) {
            isDragging = false;
            // Momentum inertia throw
            targetScrollX -= velocity * 6;
        }
    }

    viewportEl.addEventListener('pointerup', handlePointerEnd);
    viewportEl.addEventListener('pointercancel', handlePointerEnd);

    // Klik Kartu untuk Membuka Detail Modal (Hanya jika bukan hasil drag)
    cards.forEach((card) => {
        card.addEventListener('click', (e) => {
            if (hasMoved) return; // Mencegah klik saat menggeser
            const origIdx = parseInt(card.getAttribute('data-orig-idx'), 10);
            if (!isNaN(origIdx)) {
                openGalleryModalFromIndex(origIdx);
            }
        });
    });

    // 3. Render Loop via requestAnimationFrame (Paused when offscreen to keep mobile lightweight)
    let rafId = null;
    let isGalleryInViewport = false;

    function renderFrame() {
        const isMobileScreen = viewportWidth < 768;
        const halfWidth = viewportWidth / 2;
        const centerX = halfWidth;

        for (let i = 0; i < totalCards; i++) {
            const card = cards[i];

            // Jarak horizontal relatif terhadap titik tengah container dalam loop modular
            let offset = ((card.baseX - scrollX) % totalTrackWidth);
            if (offset > totalTrackWidth / 2) offset -= totalTrackWidth;
            if (offset < -totalTrackWidth / 2) offset += totalTrackWidth;

            // Jarak ternormalisasi (0 = tengah tepat, 1 = di tepi kanan, -1 = di tepi kiri)
            const u = offset / halfWidth;
            const distAbs = Math.abs(u);

            // Skip expensive 3D composition for cards far outside the viewport
            if (distAbs > 1.45) {
                if (card.style.visibility !== 'hidden') {
                    card.style.visibility = 'hidden';
                    card.style.pointerEvents = 'none';
                }
                continue;
            }
            if (card.style.visibility === 'hidden') {
                card.style.visibility = 'visible';
            }

            // 1. Lengkung 3D Silinder (rotateY): Kartu di kanan condong ke kiri, kartu di kiri condong ke kanan
            const rotY = Math.max(-CONFIG.maxAngle, Math.min(CONFIG.maxAngle, -u * CONFIG.maxAngle));

            // 2. Kedalaman 3D (translateZ negatif): Semakin ke tepi semakin jauh ke belakang
            const transZ = -Math.pow(Math.min(distAbs, 1.8), 1.5) * CONFIG.maxDepth;

            // 3. Skala: Kartu tengah paling besar (1.0), makin ke tepi mengecil (0.88)
            const scale = Math.max(CONFIG.minScale, 1.0 - Math.min(distAbs, 1.0) * (1.0 - CONFIG.minScale));

            // 4. Opacity penuh untuk kartu terlihat agar foto jernih, hanya memudar di tepi terluar
            const opacity = distAbs > 0.90 ? Math.max(0, 1.0 - (distAbs - 0.90) * 2.2) : 1;

            // Posisi X di layar
            const cardLeft = centerX + offset - (cardWidth / 2);

            card.style.transform = `translate3d(${cardLeft.toFixed(1)}px, -50%, ${transZ.toFixed(1)}px) rotateY(${rotY.toFixed(1)}deg) scale(${scale.toFixed(3)})`;
            card.style.opacity = opacity.toFixed(2);

            // Di mobile, hindari filter brightness per-frame agar GPU 60fps ringan
            if (isMobileScreen || distAbs < 0.25) {
                if (card.style.filter !== 'none') card.style.filter = 'none';
            } else {
                const brightness = Math.max(0.85, 1.0 - Math.min(distAbs, 1.2) * CONFIG.dimmingFactor);
                card.style.filter = `brightness(${brightness.toFixed(2)})`;
            }

            card.style.pointerEvents = opacity < 0.1 ? 'none' : 'auto';
        }
    }

    function render() {
        if (!isGalleryInViewport || document.hidden || window.innerWidth < 768) {
            rafId = null;
            return;
        }

        // Auto-scroll pelan ke kiri (loop tanpa putus)
        if (!isDown && !prefersReducedMotion) {
            const currentAutoSpeed = isHovered ? (CONFIG.autoSpeed * 0.25) : CONFIG.autoSpeed;
            targetScrollX += currentAutoSpeed;
        }

        // Kehalusan transisi (lerp)
        scrollX += (targetScrollX - scrollX) * CONFIG.lerpEase;

        renderFrame();

        rafId = requestAnimationFrame(render);
    }

    function startGalleryLoop() {
        if (window.innerWidth < 768) return;
        if (!rafId && isGalleryInViewport && !document.hidden) {
            rafId = requestAnimationFrame(render);
        }
    }

    // Initial static frame render
    renderFrame();

    if ('IntersectionObserver' in window) {
        const gallerySectionEl = document.getElementById('gallery') || stageEl;
        const galleryObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                isGalleryInViewport = entry.isIntersecting;
                if (isGalleryInViewport) {
                    startGalleryLoop();
                } else if (rafId) {
                    cancelAnimationFrame(rafId);
                    rafId = null;
                }
            });
        }, { rootMargin: '120px 0px' });
        galleryObserver.observe(gallerySectionEl);
    } else {
        isGalleryInViewport = true;
        startGalleryLoop();
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden && rafId) {
            cancelAnimationFrame(rafId);
            rafId = null;
        } else if (!document.hidden && isGalleryInViewport) {
            startGalleryLoop();
        }
    });

})();
</script>
