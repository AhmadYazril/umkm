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
