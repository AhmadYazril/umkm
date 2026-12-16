@extends('layouts.app')

@section('title', 'Nucomu Cafe (Nucomu) — Coffee & Dessert Tulungagung | Website Resmi')
@section('meta_description', 'Nucomu (Nucomu Cafe) Tulungagung — Website resmi ruang santai monokrom hangat untuk menikmati seduhan kopi single origin, dessert artisanal, daftar menu, dan reservasi meja di Plosokandang, Tulungagung.')

@push('seo_schema')
@php
    $schemaBrandName = $brand['name'] ?? config('nucomu.brand.name', 'Nucomu Cafe');
    $schemaAddress = $contact['address'] ?? config('nucomu.contact.address', '');
    $schemaPhone = $contact['whatsapp_clean'] ?? config('nucomu.contact.whatsapp_number', '');
    $schemaSameAs = array_values(array_filter([
        $contact['instagram_url'] ?? null,
        $contact['tiktok_url'] ?? null,
        $contact['google_maps_url'] ?? null,
    ]));
    $schemaDayNames = [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
    ];
    $openingHoursSpec = [];
    foreach (($operatingHours['days'] ?? []) as $dow => $dayEntry) {
        if (! empty($dayEntry['is_closed'])) {
            continue;
        }
        $dayName = $schemaDayNames[(int) $dow] ?? null;
        if ($dayName === null) {
            continue;
        }
        $openingHoursSpec[] = [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => $dayName,
            'opens' => $dayEntry['open_time'] ?? '11:00',
            'closes' => $dayEntry['close_time'] ?? '21:00',
        ];
    }
    $cafeSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                'name' => $schemaBrandName,
                'alternateName' => ['Nucomu', 'Nucomu Cafe Tulungagung'],
                'url' => url('/'),
            ],
            [
                '@type' => 'CafeOrCoffeeShop',
                'name' => $schemaBrandName,
                'alternateName' => ['Nucomu', 'Nucomu Coffee', 'Nucomu Cafe Tulungagung'],
                'description' => 'Nucomu (Nucomu Cafe) adalah kafe bernuansa monokrom hangat di Plosokandang, Tulungagung untuk menikmati seduhan kopi single origin, dessert artisanal, dan obrolan bermakna.',
                'url' => url('/'),
                'hasMenu' => url('/daftar-menu'),
                'hasMap' => $contact['google_maps_url'] ?? null,
                'image' => asset('images/nucomu/hero_flatlay_bg.jpg'),
                'telephone' => $schemaPhone !== '' ? '+'.ltrim((string) $schemaPhone, '+') : null,
                'servesCuisine' => ['Coffee', 'Dessert', 'Indonesian'],
                'priceRange' => '$',
                'currenciesAccepted' => 'IDR',
                'openingHoursSpecification' => $openingHoursSpec,
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $schemaAddress,
                    'addressLocality' => 'Tulungagung',
                    'addressRegion' => 'Jawa Timur',
                    'postalCode' => '66221',
                    'addressCountry' => 'ID',
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => (float) config('nucomu.contact.cafe_lat', -8.0765099),
                    'longitude' => (float) config('nucomu.contact.cafe_lng', 111.918712),
                ],
                'sameAs' => $schemaSameAs,
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($cafeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    {{-- =====================================================================
         HALAMAN MOBILE 1: HOME & ABOUT (2 Section: Hero + About & Fasilitas)
         Di Desktop (md:): tampil berurutan normal seperti biasa
         ===================================================================== --}}
    <div id="mobile-page-home-about"
         class="mobile-home-page is-active-mobile-page"
         data-mobile-page="home-about">
        <!-- 1. Section Home / Hero (Flat-lay Overhead Composition) -->
        @include('home.sections.hero')

        <!-- 2. Section About (Cerita, Konsep & Fasilitas: Indoor, Outdoor, Musala, Toilet) -->
        @include('home.sections.about')
    </div>

    {{-- =====================================================================
         HALAMAN MOBILE 2: MENU (1 Section Khusus Menu Sendiri)
         Di Desktop (md:): tampil berurutan normal seperti biasa
         ===================================================================== --}}
    <div id="mobile-page-menu"
         class="mobile-home-page"
         data-mobile-page="menu">
        <div class="md:hidden h-14 bg-[var(--bg-page)]" aria-hidden="true"></div>
        <!-- 3. Section Menu (Signature Best Menu Switcher & Categories) -->
        @include('home.sections.best-menu')
    </div>

    {{-- =====================================================================
         HALAMAN MOBILE 3: GALERI & ULASAN (2 Section: Gallery 3D + Reviews)
         Di Desktop (md:): tampil berurutan normal seperti biasa
         ===================================================================== --}}
    <div id="mobile-page-gallery-reviews"
         class="mobile-home-page"
         data-mobile-page="gallery-reviews">
        <div class="md:hidden h-14 bg-[var(--bg-page)]" aria-hidden="true"></div>
        <!-- 4. Section Gallery (Asymmetric Editorial Collage & Lightbox) -->
        @include('home.sections.gallery')

        <!-- 6. Section Reviews (Google Reviews Hub with Honest Fallback, After Gallery & Before Layanan) -->
        @include('home.sections.reviews')
    </div>

    {{-- =====================================================================
         HALAMAN MOBILE 4: LAYANAN & KONTAK (2 Section: Layanan + Contact)
         Di Desktop (md:): tampil berurutan normal seperti biasa
         ===================================================================== --}}
    <div id="mobile-page-layanan-contact"
         class="mobile-home-page"
         data-mobile-page="layanan-contact">
        <div class="md:hidden h-14 bg-[var(--bg-page)]" aria-hidden="true"></div>
        <!-- 7. Section Layanan (Detail Layanan & Modal Reservasi WhatsApp) -->
        @include('home.sections.layanan')

        <!-- 8. Section Contact (Lokasi, Jam Operasional & Petunjuk Arah) -->
        @include('home.sections.contact')
    </div>

    {{-- =====================================================================
         FLOATING GLASS BOTTOM LAY-UP NAVIGATION BAR (KHUSUS MOBILE < 768px)
         Membagi halaman menjadi 4 Page:
           1. Home & About (2 section)
           2. Menu (Sendiri)
           3. Galeri & Ulasan (2 section)
           4. Layanan & Kontak (2 section)
         ===================================================================== --}}
    <nav id="mobile-glass-layup-nav"
         class="md:hidden fixed bottom-3 left-3 right-3 z-40 select-none"
         aria-label="Navigasi Halaman Mobile">
        <div class="mobile-glass-layup-dock grid grid-cols-4 gap-1 p-1.5 rounded-[22px]">
            <button type="button"
                    onclick="switchMobileHomePage('home-about')"
                    data-mobile-page-btn="home-about"
                    aria-current="page"
                    class="mobile-glass-layup-btn is-active flex flex-col items-center justify-center gap-0.5 py-2 px-1 rounded-[16px] transition-all cursor-pointer">
                <span class="material-symbols-outlined text-[20px] leading-none">home</span>
                <span class="text-[10px] font-bold tracking-tight leading-tight truncate max-w-full">Home &amp; About</span>
            </button>

            <button type="button"
                    onclick="switchMobileHomePage('menu')"
                    data-mobile-page-btn="menu"
                    class="mobile-glass-layup-btn flex flex-col items-center justify-center gap-0.5 py-2 px-1 rounded-[16px] transition-all cursor-pointer">
                <span class="material-symbols-outlined text-[20px] leading-none">restaurant_menu</span>
                <span class="text-[10px] font-semibold tracking-tight leading-tight truncate max-w-full">Menu</span>
            </button>

            <button type="button"
                    onclick="switchMobileHomePage('gallery-reviews')"
                    data-mobile-page-btn="gallery-reviews"
                    class="mobile-glass-layup-btn flex flex-col items-center justify-center gap-0.5 py-2 px-1 rounded-[16px] transition-all cursor-pointer">
                <span class="material-symbols-outlined text-[20px] leading-none">photo_library</span>
                <span class="text-[10px] font-semibold tracking-tight leading-tight truncate max-w-full">Galeri &amp; Ulas</span>
            </button>

            <button type="button"
                    onclick="switchMobileHomePage('layanan-contact')"
                    data-mobile-page-btn="layanan-contact"
                    class="mobile-glass-layup-btn flex flex-col items-center justify-center gap-0.5 py-2 px-1 rounded-[16px] transition-all cursor-pointer">
                <span class="material-symbols-outlined text-[20px] leading-none">concierge</span>
                <span class="text-[10px] font-semibold tracking-tight leading-tight truncate max-w-full">Layanan &amp; Info</span>
            </button>
        </div>
    </nav>
@endsection
