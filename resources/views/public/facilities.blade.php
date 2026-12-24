@extends('layouts.app')
@section('title', 'Fasilitas Cafe — Nucomu Cafe')

@section('content')
@php
    $isAuthenticFacilityPhoto = static function (string $slugOrTab, array $photos): bool {
        $lowerKey = strtolower($slugOrTab);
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

    $renderFacilityFeatureIcon = static function (string $featureText): string {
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
@endphp

<section class="nu-page-shell facilities-editorial-scope md:pt-28 pb-28 md:pb-16 bg-[var(--bg-page)] min-h-screen text-[var(--text)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Mobile Editorial Opening (< 768px — Unified Left-Aligned Typography Lead matching #facilities) -->
        <div class="md:hidden mb-6 pb-4 border-b border-[var(--fac-soft-gray)] text-left">
            <span class="nu-eyebrow mb-2">
                Fasilitas Nucomu
            </span>
            <h1 class="nu-page-title !mt-0">
                Setiap Sudut, Punya Cerita.
            </h1>
            <p class="nu-page-subtitle">
                Pilihan ruang dan fasilitas untuk bekerja, santai, hingga singgah dengan nyaman.
            </p>
        </div>

        <!-- Desktop Header (>= 768px — Preserved) -->
        <div class="hidden md:flex flex-col text-center max-w-4xl mx-auto mb-10 sm:mb-14 items-center">
            <span class="text-xs font-body font-semibold tracking-widest text-[var(--text-muted)] uppercase block mb-3 pl-[0.1em]">Our Space &amp; Amenities</span>
            <h1 class="font-editorial text-3xl sm:text-5xl font-bold tracking-tight text-[var(--text)] mx-auto">
                Fasilitas <span class="italic font-normal text-[var(--text-muted)]">Nucomu</span>
            </h1>
            <p class="text-[var(--text-muted)] text-sm sm:text-base leading-relaxed max-w-3xl mx-auto mt-3.5">
                Dirancang khusus dengan cermat untuk kenyamanan bekerja (WFC), kehangatan berkumpul bersama teman, hingga ketenangan dalam beribadah.
            </p>
        </div>

        @if($facilities->count() > 0)
            @php
                $noPhotoKeywords = ['mushol', 'musala', 'parkir', 'kamar-mandi', 'kamar mandi', 'toilet', 'mandi'];
                $photoFacilities = $facilities->filter(function ($facility) use ($isAuthenticFacilityPhoto, $noPhotoKeywords): bool {
                    $slugKey = strtolower((string) ($facility->slug ?: $facility->tab_name ?: ''));
                    foreach ($noPhotoKeywords as $kw) {
                        if (str_contains($slugKey, $kw)) {
                            return false;
                        }
                    }

                    return $isAuthenticFacilityPhoto($slugKey, $facility->formatted_photos);
                });
                $textOnlyFacilities = $facilities->reject(fn ($f) => $photoFacilities->contains('id', $f->id));
            @endphp

            <div class="space-y-6 sm:space-y-14 mb-8 sm:mb-12">
                @foreach($photoFacilities as $facility)
                    @php
                        $stripCap = static fn (?string $c): string => trim((string) preg_split('/\s*[—–-]\s*/u', trim((string) $c), 2)[0]);
                        $photos = array_map(static function (array $p) use ($stripCap): array {
                            $p['caption'] = $stripCap($p['caption'] ?? '');

                            return $p;
                        }, $facility->formatted_photos);
                    @endphp
                    <div class="bg-[var(--fac-white)] md:bg-[var(--surface-solid)] border border-[var(--fac-soft-gray)] md:border-[var(--border)] rounded-[14px] p-4 sm:p-8 lg:p-10 shadow-[var(--shadow-soft)] hover:border-[var(--border-strong)] transition-all">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-8 items-center">

                            {{-- Foto Sisi Kanan Desktop / Photo-First Atas di Mobile --}}
                            <div class="order-1 lg:order-2 lg:col-span-6">
                                @if(count($photos) === 1)
                                    <div class="rounded-[10px] md:rounded-2xl overflow-hidden border border-[var(--fac-soft-gray)] md:border-[var(--border)] aspect-[4/3] md:aspect-[16/10] bg-[var(--media-bg)] group relative">
                                        <img src="{{ $photos[0]['src'] }}" alt="{{ $photos[0]['alt'] }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                    </div>
                                    <p class="md:hidden mt-2.5 font-body text-[12.5px] font-medium text-[var(--fac-charcoal)]">
                                        {{ $photos[0]['caption'] }}
                                    </p>
                                @else
                                    {{-- Mobile: clean horizontal snap 4:3 gallery without caption overlap --}}
                                    <div class="md:hidden flex overflow-x-auto snap-x snap-mandatory gap-3 no-scrollbar" aria-label="Galeri {{ $facility->title ?: $facility->label }}">
                                        @foreach($photos as $p)
                                            <div class="snap-center shrink-0 w-[86%]">
                                                <div class="rounded-[10px] overflow-hidden border border-[var(--fac-soft-gray)] aspect-[4/3] bg-[var(--media-bg)]">
                                                    <img src="{{ $p['src'] }}" alt="{{ $p['alt'] }}" class="w-full h-full object-cover object-center">
                                                </div>
                                                <p class="mt-2 font-body text-[12.5px] font-medium text-[var(--fac-charcoal)] truncate">
                                                    {{ $p['caption'] }}
                                                </p>
                                            </div>
                                        @endforeach
                                    </div>

                                    {{-- Desktop: preserved multi-photo layout --}}
                                    <div class="hidden md:block">
                                        @if(count($photos) === 2)
                                            <div class="grid grid-cols-2 gap-4">
                                                @foreach($photos as $p)
                                                    <div class="rounded-2xl overflow-hidden border border-[var(--border)] aspect-[4/3] bg-[var(--media-bg)] group relative">
                                                        <img src="{{ $p['src'] }}" alt="{{ $p['alt'] }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                                                        <span class="absolute bottom-2.5 left-3 text-[11px] font-semibold text-white drop-shadow-sm line-clamp-1">{{ $p['caption'] }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="grid grid-cols-12 gap-4">
                                                <div class="col-span-7 rounded-2xl overflow-hidden border border-[var(--border)] aspect-[4/3] bg-[var(--media-bg)] group relative">
                                                    <img src="{{ $photos[0]['src'] }}" alt="{{ $photos[0]['alt'] }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                                                    <span class="absolute bottom-2.5 left-3 text-xs font-semibold text-white drop-shadow-sm line-clamp-1">{{ $photos[0]['caption'] }}</span>
                                                </div>
                                                <div class="col-span-5 grid grid-cols-1 gap-4">
                                                    @foreach(array_slice($photos, 1, 2) as $p)
                                                        <div class="rounded-xl overflow-hidden border border-[var(--border)] aspect-video bg-[var(--media-bg)] group relative">
                                                            <img src="{{ $p['src'] }}" alt="{{ $p['alt'] }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                                                            <span class="absolute bottom-2 left-2 text-[10px] font-semibold text-white drop-shadow-sm line-clamp-1">{{ $p['caption'] }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            {{-- Info Sisi Kiri Desktop / Order 2 Mobile --}}
                            <div class="order-2 lg:order-1 lg:col-span-6 space-y-3.5 sm:space-y-5 text-left">
                                <span class="font-body text-[11px] font-semibold uppercase tracking-[0.2em] text-[var(--fac-medium-gray)] md:text-[var(--text-muted)] block">
                                    {{ str_pad($facility->sort_order, 2, '0', STR_PAD_LEFT) }} / {{ strtoupper($facility->tab_name ?: $facility->slug) }}
                                </span>

                                <h2 class="font-editorial text-[26px] sm:text-3xl font-semibold md:font-bold text-[var(--fac-ink)] md:text-[var(--text)] tracking-tight leading-tight">
                                    {{ $facility->title ?: $facility->label }}
                                </h2>

                                <p class="font-body text-[14px] sm:text-sm text-[var(--fac-charcoal)] md:text-[var(--text-muted)] leading-[1.6] md:leading-relaxed">
                                    {{ $facility->description }}
                                </p>

                                @if(!empty($facility->features) && is_array($facility->features))
                                    <div class="pt-1">
                                        <span class="text-[10px] font-body uppercase tracking-[0.18em] text-[var(--fac-medium-gray)] md:text-[var(--text-muted)] block mb-2.5 font-semibold md:font-bold">Keunggulan:</span>
                                        <ul class="space-y-2.5 text-[14px] sm:text-sm text-[var(--fac-ink)] md:text-[var(--text-secondary)]">
                                            @foreach($facility->features as $feat)
                                                <li class="flex items-center gap-3">
                                                    <span class="w-7 h-7 md:w-5 md:h-5 rounded-full bg-[var(--fac-ivory)] md:bg-[var(--badge-bg)] border border-[var(--fac-soft-gray)] md:border-[var(--border)] flex items-center justify-center text-[var(--fac-ink)] md:text-[var(--text)] shrink-0" aria-hidden="true">
                                                        {!! $renderFacilityFeatureIcon((string) $feat) !!}
                                                    </span>
                                                    <span class="leading-snug">{{ $feat }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Fasilitas Pendukung Tanpa Foto (Mushola, Parkiran, Kamar Mandi) — Teks Saja, Seimbang --}}
            @php
                $hasDbParkiran = $textOnlyFacilities->contains(fn ($f) => str_contains(strtolower((string) ($f->slug ?: $f->tab_name)), 'parkir'));
                $hasDbToilet = $textOnlyFacilities->contains(fn ($f) => str_contains(strtolower((string) ($f->slug ?: $f->tab_name)), 'mandi') || str_contains(strtolower((string) ($f->slug ?: $f->tab_name)), 'toilet'));
                $textCards = [];
                foreach ($textOnlyFacilities as $tf) {
                    $textCards[] = [
                        'title' => $tf->title ?: $tf->label,
                        'description' => $tf->description,
                    ];
                }
                if (! $hasDbParkiran) {
                    $textCards[] = [
                        'title' => 'Parkiran',
                        'description' => 'Area parkir tersedia di sekitar kafe untuk memudahkan pengunjung yang datang dengan kendaraan pribadi.',
                    ];
                }
                if (! $hasDbToilet) {
                    $cfgToilet = collect(config('nucomu.facilities', []))->first(fn ($item) => in_array(strtolower((string) ($item['id'] ?? '')), ['toilet', 'kamar-mandi'], true));
                    $textCards[] = [
                        'title' => 'Kamar Mandi',
                        'description' => is_array($cfgToilet) && ! empty($cfgToilet['description'])
                            ? $cfgToilet['description']
                            : 'Kamar mandi bersih dan nyaman tersedia untuk mendukung kenyamanan pengunjung selama berada di Nucomu Cafe.',
                    ];
                }
            @endphp

            @if(count($textCards) > 0)
                <div class="mb-10 sm:mb-16">
                    <div class="mb-5 text-left md:text-center">
                        <span class="font-body text-[11px] font-semibold uppercase tracking-[0.2em] text-[var(--fac-medium-gray)] md:text-[var(--text-muted)] block mb-1">Fasilitas Pendukung</span>
                        <h2 class="font-editorial text-2xl sm:text-3xl font-semibold md:font-bold text-[var(--fac-ink)] md:text-[var(--text)] tracking-tight">Kenyamanan Tambahan</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                        @foreach($textCards as $card)
                            <div class="bg-[var(--fac-white)] md:bg-[var(--surface-solid)] border border-[var(--fac-soft-gray)] md:border-[var(--border)] rounded-[14px] p-5 sm:p-6 shadow-[var(--shadow-soft)] flex flex-col justify-between text-left h-full">
                                <div class="space-y-2.5">
                                    <h3 class="font-editorial text-xl sm:text-2xl font-semibold text-[var(--fac-ink)] md:text-[var(--text)] leading-snug">
                                        {{ $card['title'] }}
                                    </h3>
                                    <p class="font-body text-[13.5px] sm:text-sm text-[var(--fac-charcoal)] md:text-[var(--text-muted)] leading-relaxed">
                                        {{ $card['description'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @else
            <div class="text-center py-16 bg-[var(--fac-ivory)] rounded-3xl border border-[var(--fac-soft-gray)]">
                <p class="text-[var(--fac-charcoal)] text-sm">Fasilitas sedang diperbarui.</p>
            </div>
        @endif

        {{-- WFC Friendly Banner --}}
        <div class="bg-[#272725] dark:bg-[var(--surface-solid)] border border-[var(--fac-soft-gray)] rounded-[14px] p-5 sm:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-5 text-white">
            <div>
                <span class="text-[11px] font-body uppercase tracking-[0.2em] text-[#8A8A86] block mb-2">Work From Cafe</span>
                <h2 class="font-editorial text-2xl sm:text-3xl font-semibold text-white mb-2">Bawa Laptopmu &amp; Fokus Bekerja</h2>
                <p class="text-[#DAD7D0] text-[13.5px] sm:text-sm max-w-xl leading-relaxed">Nucomu Cafe mendukung produktivitasmu dengan musik latar yang tidak terlalu bising dan pilihan kopi penambah energi.</p>
            </div>
            <a href="{{ route('reservation') }}" class="min-h-[44px] inline-flex items-center justify-center bg-white hover:bg-[var(--fac-ivory)] text-[#191919] font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-full transition-all shrink-0">
                Reservasi Meja WFC
            </a>
        </div>

    </div>
</section>
@endsection
