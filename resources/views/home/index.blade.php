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
    ]));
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
                'image' => asset('images/nucomu/hero_flatlay_bg.jpg'),
                'telephone' => $schemaPhone !== '' ? '+'.ltrim((string) $schemaPhone, '+') : null,
                'servesCuisine' => ['Coffee', 'Dessert', 'Indonesian'],
                'priceRange' => '$',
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
    @php
        $initialMobilePage = in_array(request()->query('tab'), ['home', 'menu', 'galeri', 'info'], true)
            ? request()->query('tab')
            : 'home';
    @endphp

    <!-- MOBILE PAGE 1: HOME (Hero + About + Fasilitas) -->
    <div class="mobile-home-page {{ $initialMobilePage === 'home' ? 'is-active-mobile-page' : '' }}"
         data-mobile-page="home">
        <!-- 1. Section Home / Hero -->
        @include('home.sections.hero')

        <!-- 2. Section About & Fasilitas -->
        @include('home.sections.about')
    </div>

    <!-- MOBILE PAGE 2: MENU (Kategori, Daftar Menu, Varian, Add to Cart) -->
    <div class="mobile-home-page {{ $initialMobilePage === 'menu' ? 'is-active-mobile-page' : '' }}"
         data-mobile-page="menu">
        <!-- 3. Section Menu (Kategori & Daftar Menu) -->
        @include('home.sections.best-menu')
    </div>

    <!-- MOBILE PAGE 3: GALERI & ULASAN (Galeri Foto + Review + Form Ulasan) -->
    <div class="mobile-home-page {{ $initialMobilePage === 'galeri' ? 'is-active-mobile-page' : '' }}"
         data-mobile-page="galeri">
        <!-- 4. Section Gallery -->
        @include('home.sections.gallery')

        <!-- 5. Section Reviews -->
        @include('home.sections.reviews')
    </div>

    <!-- MOBILE PAGE 4: LAYANAN & RESERVASI (Layanan & Pemesanan saja — tanpa footer) -->
    <div class="mobile-home-page {{ $initialMobilePage === 'layanan' ? 'is-active-mobile-page' : '' }}"
         data-mobile-page="layanan">
        <!-- 6. Section Layanan & Reservasi -->
        @include('home.sections.layanan')
    </div>

    <!-- MOBILE PAGE 5: INFO (Kontak, Jam Operasional, Lokasi + Footer) -->
    <div class="mobile-home-page {{ $initialMobilePage === 'info' ? 'is-active-mobile-page' : '' }}"
         data-mobile-page="info">
        <!-- 7. Section Contact & Lokasi -->
        @include('home.sections.contact')

        <!-- 8. Global Footer (Khusus di halaman Info pada mobile; penutup halaman penuh pada desktop) -->
        @include('components.footer')
    </div>
@endsection
