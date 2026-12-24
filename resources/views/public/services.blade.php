@extends('layouts.app')
@section('title', 'Layanan — Nucomu Cafe')

@section('content')
@php
    $services = config('nucomu.services');
    $contact = \App\Http\Controllers\NucomuController::getContactSettings();
    $wa = $contact['whatsapp_clean'] ?? config('nucomu.contact.whatsapp_number', '6281234567890');
    $hours = $contact['hours'] ?? config('nucomu.contact.hours');
    $steps = [
        ['Pilih layanan', 'Tentukan jenis acara atau area yang kamu butuhkan.'],
        ['Hubungi kami', 'Kirim tanggal, jumlah tamu, dan kebutuhanmu lewat WhatsApp.'],
        ['Terima konfirmasi', 'Kami cek ketersediaan area dan membalas dengan detail pelaksanaan.'],
    ];
@endphp

<div class="bg-[#FAFAF9] dark:bg-[var(--bg-page)] text-[var(--text)] pb-28 md:pb-0">

    {{-- Hero --}}
    <section class="pt-[calc(4.5rem+env(safe-area-inset-top,0px))] md:pt-36 pb-8 md:pb-16 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
        <span class="nu-eyebrow mb-2">Layanan Nucomu</span>
        <h1 class="font-editorial text-[clamp(1.875rem,7.8vw,2.25rem)] md:text-7xl lg:text-8xl font-semibold md:font-normal leading-[1.05] md:leading-[0.92] tracking-[-0.02em] md:tracking-editorial-tighter max-w-4xl text-[var(--text)]">
            Tempat untuk momen yang ingin kamu rayakan.
        </h1>
        <p class="mt-3 md:mt-8 max-w-[34ch] md:max-w-md text-[13.5px] sm:text-base leading-[1.55] text-[#686868] dark:text-[var(--text-muted)]">
            Dari ulang tahun kecil sampai workshop komunitas, Nucomu menyiapkan ruang, hidangan, dan suasana yang tenang.
        </p>
    </section>

    {{-- Daftar layanan: baris selang-seling --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        @foreach($services as $s)
            @php
                $msg = urlencode("Halo Nucomu Cafe, saya ingin bertanya tentang layanan {$s['title']}.");
                $link = "https://wa.me/{$wa}?text={$msg}";
            @endphp
            <article class="grid md:grid-cols-12 gap-5 md:gap-14 items-center py-8 md:py-12 border-t border-[var(--border-soft)]">
                <div class="md:col-span-6 {{ $loop->even ? 'md:order-2' : '' }}">
                    <div class="aspect-[16/10] md:aspect-[4/3] rounded-[14px] overflow-hidden border border-[var(--border)] bg-[var(--media-bg)]">
                        <img src="{{ $s['image'] }}" alt="{{ $s['title'] }}" loading="lazy"
                             class="w-full h-full object-cover md:grayscale md:hover:grayscale-0 md:hover:scale-105 transition duration-700">
                    </div>
                </div>
                <div class="md:col-span-6">
                    <p class="text-[10px] md:text-xs font-semibold uppercase tracking-[0.18em] text-[#8A8A86] dark:text-[var(--text-muted)]">{{ $s['category'] }}</p>
                    <h2 class="font-editorial text-[24px] md:text-4xl lg:text-5xl font-semibold mt-1.5 mb-2.5 md:mt-2 md:mb-4 leading-[1.1] text-[var(--text)]">{{ $s['title'] }}</h2>
                    <p class="text-[13.5px] md:text-sm leading-[1.55] text-[#454545] dark:text-[var(--text-muted)] max-w-md">{{ $s['full_desc'] }}</p>
                    <p class="mt-3.5 md:mt-5 text-[13px] md:text-sm text-[var(--text)]"><span class="text-[#686868] dark:text-[var(--text-muted)]">Area yang disarankan:</span> {{ $s['suggested_area'] }}</p>
                    <a href="{{ $link }}" target="_blank" rel="noopener"
                       class="min-h-[44px] inline-flex items-center justify-center mt-5 md:mt-6 px-6 py-2.5 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-xs sm:text-sm font-semibold hover:bg-[var(--accent-solid-hover)] transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--field-focus)]">
                        Tanya layanan ini
                    </a>
                </div>
            </article>
        @endforeach
    </section>

    {{-- Cara memesan: urutan nyata, jadi bernomor --}}
    <section class="bg-[#F5F2EC] dark:bg-[var(--bg-section-alt)] border-y border-[var(--border-soft)] text-[var(--text)] mt-4 md:mt-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
            <span class="nu-eyebrow mb-2">Alur Reservasi</span>
            <h2 class="font-editorial text-[26px] md:text-5xl font-semibold mb-8 md:mb-12 max-w-md text-[var(--text)]">Cara memesan</h2>
            <ol class="grid md:grid-cols-3 gap-7 md:gap-10">
                @foreach($steps as $i => [$title, $desc])
                    <li class="border-t border-[var(--border)] pt-4 md:pt-5">
                        <span class="font-editorial text-3xl md:text-6xl font-semibold text-[#8A8A86] dark:text-[var(--text-faint)] leading-none">0{{ $i + 1 }}</span>
                        <h3 class="font-editorial text-xl md:text-2xl font-semibold mt-2.5 md:mt-4 mb-1.5 text-[var(--text)]">{{ $title }}</h3>
                        <p class="text-[13.5px] md:text-sm leading-relaxed text-[#454545] dark:text-[var(--text-muted)]">{{ $desc }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Penutup --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div>
            <h2 class="font-editorial text-[24px] md:text-4xl font-semibold max-w-md text-[var(--text)]">Belum yakin acaranya cocok?</h2>
            <p class="mt-2 text-[13.5px] md:text-sm text-[#686868] dark:text-[var(--text-muted)]">Kami buka {{ $hours }}.</p>
        </div>
        <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener"
           class="min-h-[44px] inline-flex items-center justify-center px-6 py-2.5 rounded-full border border-[var(--btn-outline)] text-[var(--text)] text-xs sm:text-sm font-semibold text-center hover:bg-[var(--accent-solid)] hover:text-[var(--accent-solid-text)] hover:border-[var(--accent-solid)] transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--field-focus)]">
            Ngobrol lewat WhatsApp
        </a>
    </section>

</div>
@endsection