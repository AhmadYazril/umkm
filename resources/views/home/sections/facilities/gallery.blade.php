@php
$facilityCategories = [];

$isAuthenticFacilityPhoto = static function (string $key, array $photos): bool {
    $lowerKey = strtolower($key);
    $isPrayerRoom = str_contains($lowerKey, 'mushol') || str_contains($lowerKey, 'musala');
    if (! $isPrayerRoom) {
        return ! empty($photos);
    }

    foreach ($photos as $photoItem) {
        $rawPath = strtolower((string) ($photoItem['image'] ?? $photoItem['src'] ?? ''));
        $isCoffeePlaceholder = str_ends_with($rawPath, 'nucomu_story_1.png')
            || str_ends_with($rawPath, 'nucomu_story_2.png')
            || str_ends_with($rawPath, 'latte_grabfood.jpg');
        if ($rawPath !== '' && ! $isCoffeePlaceholder) {
            return true;
        }
    }

    return false;
};

$renderFeatureIconSvg = static function (string $featureText): string {
    $text = strtolower($featureText);

    if (str_contains($text, 'wi-fi') || str_contains($text, 'wifi') || str_contains($text, 'internet')) {
        return '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>';
    }
    if (str_contains($text, 'stopkontak') || str_contains($text, 'colokan') || str_contains($text, 'listrik')) {
        return '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>';
    }
    if (str_contains($text, 'ac') || str_contains($text, 'suhu') || str_contains($text, 'sirkulasi') || str_contains($text, 'sejuk') || str_contains($text, 'pendingin')) {
        return '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2"/><path d="M9.6 4.6A2 2 0 1 1 11 8H2"/><path d="M12.6 19.4A2 2 0 1 0 14 16H2"/></svg>';
    }
    if (str_contains($text, 'cahaya') || str_contains($text, 'lampu') || str_contains($text, 'hangat') || str_contains($text, 'silau')) {
        return '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>';
    }
    if (str_contains($text, 'smoking') || str_contains($text, 'hijau') || str_contains($text, 'teduh') || str_contains($text, 'atmosfer') || str_contains($text, 'taman')) {
        return '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>';
    }
    if (str_contains($text, 'wudhu')) {
        return '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>';
    }
    if (str_contains($text, 'mukena') || str_contains($text, 'sajadah') || str_contains($text, 'ibadah') || str_contains($text, 'salat')) {
        return '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 3c-2.5 2.5-5 4.8-5 8v9h10v-9c0-3.2-2.5-5.5-5-8Z"/><path d="M4 20h16"/></svg>';
    }

    return '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4.5 12.75l6 6 9-13.5"/></svg>';
};

if (isset($dbFacilities) && $dbFacilities->isNotEmpty()) {
    foreach ($dbFacilities as $f) {
        $key = $f->slug ?: (\Illuminate\Support\Str::slug($f->tab_name) ?: 'cat-' . $f->id);
        $formattedPhotos = array_map(static function (array $p): array {
            $rawCap = trim((string) ($p['caption'] ?? ''));
            $p['caption'] = trim((string) preg_split('/\s*[—–-]\s*/u', $rawCap, 2)[0]);

            return $p;
        }, $f->formatted_photos);
        $isPrayerRoom = str_contains(strtolower($key), 'mushol') || str_contains(strtolower($key), 'musala');
        $rawTabName = $f->tab_name ?: strtoupper($key);
        $facilityCategories[$key] = [
            'id' => $key,
            'tab_name' => $rawTabName,
            'mobile_label' => $isPrayerRoom ? 'Mushola' : \Illuminate\Support\Str::title(strtolower($rawTabName)),
            'badge' => $f->badge ?: (str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) . ' / ' . strtoupper($rawTabName)),
            'title' => $f->title ?: ($f->label ?: 'Nucomu Space'),
            'room_label' => $f->badge ?: (str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) . ' / ' . strtoupper($rawTabName)),
            'subtitle' => $f->subtitle ?: ($f->title ?: 'Fasilitas Unggulan'),
            'description' => $f->description ?: '',
            'features' => is_array($f->features) ? $f->features : [],
            'photos' => $formattedPhotos,
            'has_authentic_photo' => $isAuthenticFacilityPhoto($key, $formattedPhotos),
            'desktop_hidden' => false,
            'info_card_tag' => $isPrayerRoom ? 'Area Ibadah Khusus' : 'Informasi Fasilitas',
            'info_card_title' => $isPrayerRoom ? 'Ruang Ibadah Bersih & Nyaman' : ($f->title ?: 'Fasilitas Nucomu'),
            'info_card_body' => $isPrayerRoom
                ? 'Disiapkan khusus bagi pengunjung Nucomu Cafe agar dapat beribadah dengan tenang dan bersih selama berkunjung.'
                : ($f->description ?: 'Foto asli fasilitas ini belum tersedia di database.'),
            'info_card_icon' => $isPrayerRoom ? 'musholla' : 'info',
        ];
    }
}

// Fallback jika belum ada data di database
if (empty($facilityCategories)) {
    $facilityCategories = [
        'indoor' => [
            'id' => 'indoor',
            'tab_name' => 'INDOOR',
            'mobile_label' => 'Indoor',
            'badge' => '01 / WORKSPACE & LOUNGE',
            'title' => 'Indoor Lounge Work Space',
            'room_label' => '01 / INDOOR LOUNGE',
            'subtitle' => 'Workspace & Lounge',
            'description' => 'Area dalam ruangan ber-AC yang tenang dengan meja ergonomis, stopkontak melimpah di setiap sudut, serta koneksi internet cepat. Ideal untuk WFC (Work From Cafe) maupun rapat santai.',
            'features' => [
                'Suhu ruangan sejuk & sirkulasi udara bersih',
                'Pencahayaan hangat bebas silau untuk kenyamanan mata',
                'Stopkontak di setiap meja & Wi-Fi berkecepatan tinggi',
            ],
            'photos' => [
                [
                    'src' => asset('images/facilities/indoor-1.png'),
                    'alt' => 'Area Indoor Nucomu Cafe — Meja dan kursi kayu dengan dinding poster minimalis',
                    'caption' => 'Area Indoor Utama',
                    'image' => 'images/facilities/indoor-1.png',
                ],
                [
                    'src' => asset('images/facilities/indoor-2.png'),
                    'alt' => 'Sudut Sofa Indoor Nucomu Cafe — Sofa empuk, meja kayu, dan jendela',
                    'caption' => 'Sudut Sofa Indoor',
                    'image' => 'images/facilities/indoor-2.png',
                ],
            ],
            'has_authentic_photo' => true,
            'desktop_hidden' => false,
        ],
        'outdoor' => [
            'id' => 'outdoor',
            'tab_name' => 'OUTDOOR',
            'mobile_label' => 'Outdoor',
            'badge' => '02 / OUTDOOR TERRACE',
            'title' => 'Outdoor Garden Terrace',
            'room_label' => '02 / OUTDOOR TERRACE',
            'subtitle' => 'Garden Terrace',
            'description' => 'Taman terbuka bersuasana asri dengan naungan pepohonan rindang dan pencahayaan malam yang temaram romantis. Tempat favorit untuk menikmati senja, angin sepoi-sepoi, dan obrolan santai tanpa sekat kaku.',
            'features' => [
                'Smoking area yang lega dan asri',
                'Suasana hijau teduh dengan bangku taman nyaman',
                'Atmosfer santai untuk bercengkerama sore hingga malam',
            ],
            'photos' => [
                [
                    'src' => asset('images/facilities/outdoor-1.png'),
                    'alt' => 'Area Outdoor Nucomu Cafe — Halaman terbuka berpaving dengan meja dan tanaman hijau',
                    'caption' => 'Area Outdoor Terbuka',
                    'image' => 'images/facilities/outdoor-1.png',
                ],
                [
                    'src' => asset('images/facilities/outdoor-2.png'),
                    'alt' => 'Area Semi-Outdoor Nucomu Cafe — Teras beratap dengan meja kayu dan meja bar',
                    'caption' => 'Area Semi-Outdoor',
                    'image' => 'images/facilities/outdoor-2.png',
                ],
            ],
            'has_authentic_photo' => true,
            'desktop_hidden' => false,
        ],
        'musholla' => [
            'id' => 'musholla',
            'tab_name' => 'MUSHOLLA',
            'mobile_label' => 'Mushola',
            'badge' => '03 / KENYAMANAN IBADAH',
            'title' => 'Musala Bersih & Terpisah',
            'room_label' => '03 / KENYAMANAN IBADAH',
            'subtitle' => 'Kenyamanan Ibadah',
            'description' => 'Fasilitas musala khusus lengkap dengan sarana wudhu yang selalu terjaga kebersihannya, sajadah, mukena wangi, serta pendingin udara untuk kenyamanan dan ketenangan ibadah Anda.',
            'features' => [
                'Sarana Wudhu Bersih',
                'Mukena & Sajadah',
                'Sejuk & Tenang',
            ],
            'photos' => [],
            'has_authentic_photo' => false,
            'desktop_hidden' => false,
            'info_card_tag' => 'Area Ibadah Khusus',
            'info_card_title' => 'Ruang Ibadah Bersih & Nyaman',
            'info_card_body' => 'Disiapkan khusus bagi pengunjung Nucomu Cafe agar dapat beribadah dengan tenang dan bersih selama berkunjung.',
            'info_card_icon' => 'musholla',
        ],
    ];
}

// Lengkapi dukungan kategori mobile agar 5 kategori tersedia tanpa mengarang data fiktif atau mengubah DB/desktop
$hasParkiranKey = collect(array_keys($facilityCategories))->first(fn ($k) => str_contains(strtolower((string) $k), 'parkir'));
if (! $hasParkiranKey) {
    $facilityCategories['parkiran'] = [
        'id' => 'parkiran',
        'tab_name' => 'PARKIRAN',
        'mobile_label' => 'Parkiran',
        'badge' => '04 / AREA PARKIR',
        'title' => 'Area Parkir Nucomu',
        'room_label' => '04 / AREA PARKIR',
        'subtitle' => 'Informasi Area Parkir',
        'description' => 'Area parkir tersedia di sekitar kafe untuk memudahkan pengunjung yang datang menggunakan kendaraan pribadi.',
        'features' => [],
        'photos' => [],
        'has_authentic_photo' => false,
        'desktop_hidden' => true,
        'info_card_tag' => '',
        'info_card_title' => '',
        'info_card_body' => '',
        'info_card_icon' => 'parking',
    ];
}

$hasBathroomKey = collect(array_keys($facilityCategories))->first(fn ($k) => str_contains(strtolower((string) $k), 'kamar-mandi') || str_contains(strtolower((string) $k), 'toilet') || str_contains(strtolower((string) $k), 'mandi'));
if (! $hasBathroomKey) {
    $cfgToilet = collect(config('nucomu.facilities', []))->first(fn ($item) => in_array(strtolower((string) ($item['id'] ?? '')), ['toilet', 'kamar-mandi'], true));
    $toiletDesc = is_array($cfgToilet) && ! empty($cfgToilet['description'])
        ? $cfgToilet['description']
        : 'Kamar mandi tersedia untuk menunjang kenyamanan pengunjung selama berada di kafe.';
    $facilityCategories['kamar-mandi'] = [
        'id' => 'kamar-mandi',
        'tab_name' => 'KAMAR MANDI',
        'mobile_label' => 'Kamar Mandi',
        'badge' => '05 / RESTROOM',
        'title' => 'Restroom',
        'room_label' => '05 / RESTROOM',
        'subtitle' => is_array($cfgToilet) ? ($cfgToilet['subtitle'] ?? 'Bersih & Nyaman') : 'Bersih & Nyaman',
        'description' => $toiletDesc,
        'features' => [],
        'photos' => [],
        'has_authentic_photo' => false,
        'desktop_hidden' => true,
        'info_card_tag' => '',
        'info_card_title' => '',
        'info_card_body' => '',
        'info_card_icon' => 'restroom',
    ];
}

$firstKey = array_key_first($facilityCategories);
$firstCat = $facilityCategories[$firstKey];
$firstPhotoCount = count($firstCat['photos']);
$firstHasAuthenticPhoto = (bool) ($firstCat['has_authentic_photo'] ?? true);
$desktopTabCount = count(array_filter($facilityCategories, static fn (array $item): bool => empty($item['desktop_hidden'])));
@endphp

<!-- SECTION 2: INTERACTIVE EDITORIAL FACILITIES (MOBILE HORIZONTAL PILL SELECTOR / DESKTOP FLOATING COLLAGE) -->
<div id="facilities-interactive-gallery" class="mt-4 md:mt-12 lg:mt-14 mb-4 md:mb-20 pb-2 md:pb-6" data-facilities-gallery>
    <div class="grid grid-cols-1 lg:grid-cols-12 lg:grid-rows-[auto_1fr] gap-4 md:gap-8 lg:gap-x-10 xl:gap-x-14 lg:gap-y-6 items-start">

        <!-- 1. CATEGORY TABS (Mobile Horizontal Scrollable Pill Strip | Desktop Left Header Row) -->
        <div class="order-1 lg:col-span-5 lg:col-start-1 lg:row-start-1 lg:self-end flex flex-col justify-center text-left min-w-0">
            <div class="facility-anim-left facility-delay-1 flex items-center gap-3 w-full md:w-auto min-w-0">

                <!-- Category Segmented Control (Mobile Lightweight Underline Strip | Desktop Compact Pill) -->
                <div class="facility-tablist-pill flex flex-nowrap overflow-x-auto no-scrollbar w-full md:w-auto md:p-1 md:rounded-full md:border md:shadow-sm md:inline-flex md:flex-wrap items-center md:gap-1"
                     role="tablist"
                     aria-label="Pilih Kategori Area Nucomu">
                    @foreach($facilityCategories as $catKey => $catData)
                        @php
                            $isDesktopHidden = ! empty($catData['desktop_hidden']);
                        @endphp
                        <button type="button"
                                id="facility-tab-{{ $catKey }}"
                                role="tab"
                                aria-selected="{{ $catKey === $firstKey ? 'true' : 'false' }}"
                                aria-controls="facility-photo-stack"
                                data-facility-category-trigger="{{ $catKey }}"
                                class="facility-category-tab {{ $isDesktopHidden ? 'md:hidden' : '' }} {{ $catKey === $firstKey ? 'is-active' : '' }} min-h-[44px] shrink-0 md:px-5 md:py-2 md:rounded-full font-body text-[13px] md:text-xs font-medium md:font-semibold md:tracking-wider md:uppercase text-left md:text-center whitespace-nowrap transition-all duration-200 focus:outline-none md:focus-visible:ring-2 md:focus-visible:ring-[var(--field-focus)] md:focus-visible:ring-offset-2 md:focus-visible:ring-offset-[var(--bg-page)]">
                            <span class="md:hidden">{{ $catData['mobile_label'] ?? \Illuminate\Support\Str::title(strtolower((string) ($catData['tab_name'] ?? $catKey))) }}</span>
                            <span class="hidden md:inline">{{ $catData['tab_name'] ?? strtoupper($catKey) }}</span>
                        </button>
                    @endforeach
                </div>

                <!-- Category Arrows (Desktop & Tablet Only — hidden on mobile so nav controls stay unambiguous) -->
                <div class="hidden md:flex items-center gap-2 shrink-0" role="group" aria-label="Pindah Kategori Fasilitas">
                    <button type="button"
                            id="facility-category-prev"
                            data-facility-arrow="prev"
                            class="w-9 h-9 rounded-full bg-[var(--surface-strong)] border border-[var(--border)] text-[var(--text)] hover:bg-[var(--accent-solid)] hover:text-[var(--accent-solid-text)] hover:border-[var(--accent-solid)] transition-all duration-200 flex items-center justify-center shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)]"
                            aria-label="Pindah ke kategori sebelumnya"
                            title="Kategori Sebelumnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <button type="button"
                            id="facility-category-next"
                            data-facility-arrow="next"
                            class="w-9 h-9 rounded-full bg-[var(--surface-strong)] border border-[var(--border)] text-[var(--text)] hover:bg-[var(--accent-solid)] hover:text-[var(--accent-solid-text)] hover:border-[var(--accent-solid)] transition-all duration-200 flex items-center justify-center shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)]"
                            aria-label="Pindah ke kategori berikutnya"
                            title="Kategori Berikutnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- 2. VISUAL STAGE (Mobile Order 2: Photo-First 4:3 Stage + Photo Controls OR Editorial Musholla Card | Desktop Right Col) -->
        <div class="order-2 md:order-3 lg:col-span-7 lg:col-start-6 lg:row-start-1 lg:row-span-2 lg:self-center">

            <!-- Photo Stack Container (Mobile: crisp 4:3 single hero frame | Desktop: 2-slot floating collage) -->
            <div id="facility-photo-stack"
                 class="facility-photo-stack-container facility-anim-right relative w-full aspect-[4/3] md:aspect-auto md:h-[28.75rem] lg:h-[30.625rem] select-none {{ !$firstHasAuthenticPhoto ? 'max-md:hidden' : '' }}"
                 role="region"
                 aria-label="Galeri Foto Fasilitas Nucomu"
                 tabindex="0">

                {{-- LOOP SETIAP SLIDE FASILITAS DINAMIS --}}
                @foreach($facilityCategories as $catKey => $catData)
                    @php
                        $photoCount = count($catData['photos']);
                        $isCurrent = ($catKey === $firstKey);
                    @endphp

                    <div class="facility-category-stack absolute inset-0 transition-opacity duration-500 {{ $isCurrent ? 'opacity-100 z-10 pointer-events-auto' : 'opacity-0 z-0 pointer-events-none' }}"
                         data-facility-category-stack="{{ $catKey }}"
                         aria-hidden="{{ $isCurrent ? 'false' : 'true' }}">

                        <!-- FRAME 1: SLOT MAIN (Mobile 100% 4:3 | Desktop Asymmetrical Upper-Left) -->
                        <div class="facility-frame-main absolute z-20 rounded-[14px] md:rounded-[1.25rem] overflow-hidden select-none">
                            <div class="facility-main-slides relative w-full h-full">
                                @foreach($catData['photos'] as $idx => $photo)
                                    <div class="facility-slide-main absolute inset-0 transition-opacity duration-500 ease-in-out {{ $idx === 0 ? 'active opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}"
                                         data-slide-index="{{ $idx }}"
                                         data-photo-caption="{{ $photo['caption'] }}"
                                         data-photo-alt="{{ $photo['alt'] }}"
                                         aria-hidden="{{ $idx === 0 ? 'false' : 'true' }}">
                                        <img src="{{ $photo['src'] }}"
                                             alt="{{ $photo['alt'] }}"
                                             class="w-full h-full object-cover object-center"
                                             loading="{{ ($isCurrent && $idx === 0) ? 'eager' : 'lazy' }}">
                                        <div class="hidden md:block absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-black/10 pointer-events-none" aria-hidden="true"></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- FRAME 2: SLOT SUB (Desktop Only — hidden on mobile so main photo stays full & unobstructed) -->
                        @if($photoCount >= 2)
                            <div class="facility-frame-sub hidden md:block absolute z-30 rounded-[1.25rem] overflow-hidden select-none group/sub cursor-pointer transition-all duration-300">
                                <button type="button"
                                        class="facility-sub-trigger relative w-full h-full block focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--bg-page)]"
                                        aria-label="Tampilkan foto berikutnya"
                                        title="Klik untuk tampilkan sebagai foto utama">
                                    <div class="facility-sub-slides relative w-full h-full">
                                        @foreach($catData['photos'] as $idx => $photo)
                                            <div class="facility-slide-sub absolute inset-0 transition-opacity duration-700 ease-in-out {{ $idx === 1 ? 'active opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}"
                                                 data-slide-index="{{ $idx }}"
                                                 data-photo-caption="{{ $photo['caption'] }}"
                                                 data-photo-alt="{{ $photo['alt'] }}"
                                                 aria-hidden="{{ $idx === 1 ? 'false' : 'true' }}">
                                                <img src="{{ $photo['src'] }}"
                                                     alt="{{ $photo['alt'] }}"
                                                     class="w-full h-full object-cover object-center group-hover/sub:scale-[1.03] transition-transform duration-700 ease-out"
                                                     loading="lazy">
                                                <div class="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-black/10 pointer-events-none" aria-hidden="true"></div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <!-- Visual Click Cue Pill (Desktop Hover) -->
                                    <div class="facility-photo-click-badge absolute bottom-3 right-3 z-20 bg-[var(--overlay-pill-bg)] backdrop-blur-md px-2.5 py-1 rounded-full text-[0.5625rem] font-bold text-[var(--overlay-pill-text)] border border-[var(--overlay-pill-border)] shadow-sm uppercase tracking-wider opacity-0 group-hover/sub:opacity-100 transition-opacity duration-200 pointer-events-none flex items-center gap-1.5" aria-hidden="true">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>Ganti</span>
                                    </div>
                                </button>
                            </div>
                        @endif

                    </div>
                @endforeach

                <!-- DESKTOP ONLY FLOATING CARDS A & B (Hidden on Mobile so photos never get covered) -->
                <div id="facility-card-a"
                     style="z-index: 60;"
                     class="hidden md:block absolute -top-4 left-[52%] lg:left-[54%] z-50 bg-[var(--glass-surface-bg)] backdrop-blur-md border border-[var(--border)] rounded-[1rem] px-4 py-2.5 shadow-[var(--shadow)] max-w-[15rem] pointer-events-none select-none transition-all duration-300"
                     aria-hidden="true">
                    <span id="facility-card-a-badge" class="text-[0.625rem] font-bold text-[var(--text-muted)] uppercase tracking-[0.16em] block font-body mb-0.5">
                        {{ $firstCat['room_label'] }}
                    </span>
                    <p id="facility-card-a-subtitle" class="text-[0.8125rem] font-bold text-[var(--text)] leading-snug font-body truncate">
                        {{ $firstCat['subtitle'] }}
                    </p>
                </div>

                <div id="facility-card-b"
                     style="z-index: 60;"
                     class="hidden md:block absolute -bottom-5 lg:-bottom-6 left-4 lg:left-6 z-50 bg-[var(--glass-surface-bg)] backdrop-blur-md border border-[var(--border)] rounded-[1rem] px-4 py-3 shadow-[var(--shadow)] max-w-[17.5rem] md:max-w-[20rem] pointer-events-none select-none transition-all duration-300"
                     aria-hidden="true">
                    <p id="facility-card-b-caption" class="text-[0.8125rem] font-bold text-[var(--text)] leading-snug font-body">
                        {{ $firstCat['photos'][0]['caption'] ?? '' }}
                    </p>
                    <div id="facility-card-b-meta" class="flex items-center gap-2.5 mt-1.5 {{ $firstPhotoCount <= 1 ? 'hidden' : '' }}">
                        <span id="facility-card-b-counter" class="text-[0.6875rem] font-medium text-[var(--text-muted)] font-body tracking-wide">
                            1 / {{ $firstPhotoCount }}
                        </span>
                        <div id="facility-card-b-dots" class="flex items-center gap-1" aria-hidden="true">
                            @foreach($firstCat['photos'] as $dotIdx => $dotPhoto)
                                <span class="facility-counter-dot transition-all duration-300 {{ $dotIdx === 0 ? 'w-3.5 h-1.5 bg-[var(--accent-solid)] rounded-full' : 'w-1.5 h-1.5 bg-[var(--border-strong)] rounded-full' }}"></span>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            <!-- MOBILE PHOTO NAVIGATION & CAPTION BAR (Below Photo, Zero Overlap) -->
            <div id="facility-mobile-photo-controls"
                 class="md:hidden mt-3 flex items-center justify-between gap-3 px-1 {{ !$firstHasAuthenticPhoto ? 'hidden' : '' }}">
                <div class="min-w-0 flex-1">
                    <p id="facility-mobile-photo-caption" class="font-body text-[13px] font-semibold text-[var(--fac-ink)] leading-snug truncate">
                        {{ $firstCat['photos'][0]['caption'] ?? '' }}
                    </p>
                    <div id="facility-mobile-photo-meta" class="flex items-center gap-2.5 mt-1 {{ $firstPhotoCount <= 1 ? 'hidden' : '' }}">
                        <span id="facility-mobile-photo-counter" class="font-body text-[11px] font-medium tabular-nums text-[var(--fac-medium-gray)]">
                            1 / {{ $firstPhotoCount }}
                        </span>
                        <div id="facility-mobile-photo-dots" class="flex items-center gap-1.5" aria-hidden="true">
                            @foreach($firstCat['photos'] as $dotIdx => $dotPhoto)
                                <span class="facility-counter-dot transition-all duration-300 {{ $dotIdx === 0 ? 'w-4 h-1.5 bg-[var(--fac-ink)] rounded-full' : 'w-1.5 h-1.5 bg-[var(--fac-soft-gray)] rounded-full' }}"></span>
                            @endforeach
                        </div>
                        <span class="font-body text-[10.5px] text-[var(--fac-medium-gray)] truncate">&middot; Geser foto</span>
                    </div>
                </div>

                <div id="facility-mobile-photo-arrows" class="flex items-center gap-1.5 shrink-0 {{ $firstPhotoCount <= 1 ? 'hidden' : '' }}" role="group" aria-label="Navigasi Foto Fasilitas">
                    <button type="button"
                            id="facility-photo-prev"
                            class="w-11 h-11 rounded-full bg-[var(--fac-offwhite)] border border-[var(--fac-soft-gray)] text-[var(--fac-ink)] hover:bg-[var(--fac-ink)] hover:text-[var(--fac-tab-active-text)] active:scale-95 transition-all duration-200 inline-flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)]"
                            aria-label="Foto sebelumnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <button type="button"
                            id="facility-photo-next"
                            class="w-11 h-11 rounded-full bg-[var(--fac-offwhite)] border border-[var(--fac-soft-gray)] text-[var(--fac-ink)] hover:bg-[var(--fac-ink)] hover:text-[var(--fac-tab-active-text)] active:scale-95 transition-all duration-200 inline-flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)]"
                            aria-label="Foto berikutnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Fasilitas tanpa foto (Mushola, Parkiran, Kamar Mandi): tidak menampilkan container kosong / cream box -->
            <div id="facility-musholla-info-card" class="hidden" aria-hidden="true"></div>

        </div>

        <!-- 3. FACILITY DETAILS (Mobile Order 3: Number & Title, Description, Features | Desktop Left Bottom Col) -->
        <div class="order-3 md:order-2 lg:col-span-5 lg:col-start-1 lg:row-start-2 lg:self-start flex flex-col justify-center text-left space-y-5">

            <div id="facility-info-pane" class="space-y-3 md:space-y-4 transition-all duration-250 transform opacity-100 translate-y-0">
                <!-- Category Number & Label -->
                <span id="facility-info-label" class="facility-anim-left facility-delay-2 font-body text-[11px] font-medium md:font-semibold text-[var(--fac-medium-gray)] md:text-[var(--text-muted)] uppercase tracking-[0.16em] md:tracking-[0.2em] block">
                    {{ $firstCat['badge'] }}
                </span>

                <!-- Facility Heading (Cormorant Garamond on Mobile, Consistent Clean Hierarchy on Desktop) -->
                <h3 id="facility-info-title" class="facility-anim-left facility-delay-3 font-editorial md:font-body text-[26px] md:text-3xl font-semibold text-[var(--fac-ink)] md:text-[var(--text)] tracking-tight leading-[1.12]">
                    {{ $firstCat['title'] }}
                </h3>

                <!-- Facility Description -->
                <p id="facility-info-desc" class="facility-anim-left facility-delay-4 font-body text-[14px] md:text-sm text-[var(--fac-charcoal)] md:text-[var(--text-muted)] leading-[1.6] md:leading-relaxed font-normal max-w-xl">
                    {{ $firstCat['description'] }}
                </p>

                <!-- Key Features Checklist -->
                <div id="facility-features-wrap" class="pt-1 {{ empty($firstCat['features']) ? 'hidden' : '' }}">
                    <span class="md:hidden block font-body text-[11px] font-medium uppercase tracking-[0.16em] text-[var(--fac-medium-gray)] mb-2.5">
                        Keunggulan
                    </span>
                    <ul id="facility-info-features" class="facility-anim-left facility-delay-5 space-y-2.5 font-body text-[14px] md:text-sm text-[var(--fac-ink)] md:text-[var(--text-secondary)]" aria-label="Keunggulan Fasilitas">
                        @foreach($firstCat['features'] as $feature)
                            <li class="flex items-center gap-3">
                                <span class="w-7 h-7 md:w-5 md:h-5 rounded-full bg-[var(--fac-ivory)] md:bg-[var(--surface-strong)] border border-[var(--fac-soft-gray)] md:border-[var(--border)] flex items-center justify-center text-[var(--fac-ink)] md:text-[var(--text)] shrink-0" aria-hidden="true">
                                    {!! $renderFeatureIconSvg($feature) !!}
                                </span>
                                <span class="leading-snug">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Accessibility Note / Hint (Desktop Only — hidden on mobile to avoid clutter) -->
            <div class="facility-anim-left facility-delay-6 hidden md:flex pt-2 items-center gap-2 text-[0.6875rem] text-[var(--text-muted)] font-body">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.042 21.672L13.684 16.6m0 0l-2.51 2.225.569-9.47 5.227 7.917-3.286-.672zM12 2.25V4.5m5.834.166l-1.591 1.591M20.25 10.5H18M7.757 14.743l-1.59 1.59M6 10.5H3.75m3.407-4.243L5.566 4.666" />
                </svg>
                <span>Pilih tab atau gunakan tombol panah untuk menjelajah fasilitas lainnya</span>
            </div>

        </div>

    </div>
</div>

{{-- Oper data lengkap ke window JS untuk interaktivitas instan tanpa re-render --}}
<script>
    window.NUCOMU_FACILITIES_DATA = @json($facilityCategories);
</script>
