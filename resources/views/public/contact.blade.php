@extends('layouts.app')
@section('title', 'Kontak & Lokasi — Nucomu Cafe')

@section('content')
@php
    $contact = $contact ?? \App\Http\Controllers\NucomuController::getContactSettings();
    $mapsEmbedSrc = \App\Http\Controllers\NucomuController::resolveGoogleMapsEmbedUrl($contact['maps_embed'] ?? null);
    $mapsDirectUrl = !empty($contact['maps_url'])
        ? $contact['maps_url']
        : config('nucomu.contact.google_maps_url', 'https://maps.app.goo.gl/kgBscH5jTtSZnXtu7');
@endphp
<section class="nu-page-shell md:pt-28 pb-28 md:pb-16 min-h-screen bg-[#FAFAF9] dark:bg-[var(--bg-page)] text-[var(--text)] relative">
    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-left md:text-center max-w-4xl md:mx-auto mb-8 sm:mb-14 reveal flex flex-col items-start md:items-center pb-5 border-b border-[var(--border-soft)] md:border-b-0">
            <span class="nu-eyebrow mb-2">Lokasi &amp; Kontak</span>
            <h1 class="nu-page-title !mt-0 md:text-5xl md:mx-auto">
                Mampir ke Nucomu
            </h1>
            <p class="nu-page-subtitle md:mx-auto md:max-w-3xl">
                Kunjungi kami di Tulungagung atau hubungi tim Nucomu Cafe untuk pertanyaan, kerjasama, dan reservasi.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-10 md:mb-16">
            
            {{-- Editorial Contact Information (Col 5) --}}
            <div class="lg:col-span-5 divide-y divide-[var(--border-soft)] md:divide-y-0 md:space-y-5">
                
                {{-- Alamat --}}
                <div class="reveal py-5 md:p-6 md:bg-[var(--surface-solid)] md:border md:border-[var(--border)] md:rounded-[14px]">
                    <span class="nu-eyebrow mb-2">01 / Alamat Cafe</span>
                    <p class="text-[14px] md:text-sm font-medium text-[var(--text)] leading-relaxed">
                        {{ $contact['address'] ?? config('nucomu.contact.address', 'Jl. Mayor Sujadi, Plosokandang, Kec. Kedungwaru, Kabupaten Tulungagung, Jawa Timur 66221') }}
                    </p>
                    @if(!empty($mapsDirectUrl))
                        <div class="mt-3">
                            <a href="{{ $mapsDirectUrl }}" target="_blank" rel="noopener noreferrer" class="min-h-[44px] inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--text)] hover:opacity-75 underline underline-offset-4">
                                <span>Buka di Google Maps</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    @endif
                </div>

                {{-- WhatsApp / Telepon --}}
                <div class="reveal py-5 md:p-6 md:bg-[var(--surface-solid)] md:border md:border-[var(--border)] md:rounded-[14px]">
                    <span class="nu-eyebrow mb-2">02 / WhatsApp &amp; CS</span>
                    <p class="text-[var(--text-muted)] text-[13px] mb-1">Respon cepat via WhatsApp:</p>
                    <a href="https://wa.me/{{ $contact['whatsapp_clean'] ?? '6281234567890' }}" target="_blank" rel="noopener noreferrer" class="min-h-[44px] inline-flex items-center text-base font-semibold font-editorial-num text-[var(--text)] hover:opacity-75 underline underline-offset-4">
                        <span>{{ $contact['whatsapp_display'] ?? '+62 812-3456-7890' }}</span>
                    </a>
                </div>

                {{-- Jam Operasional --}}
                <div class="reveal py-5 md:p-6 md:bg-[var(--surface-solid)] md:border md:border-[var(--border)] md:rounded-[14px]">
                    <span class="nu-eyebrow mb-3">03 / Jam Operasional</span>
                    <div class="space-y-2 text-[13.5px] sm:text-xs">
                        @if(!empty($contact['opening_hours']))
                            <div class="p-3 rounded-[10px] bg-[#F5F2EC] dark:bg-[var(--badge-bg)] border border-[var(--border-soft)] font-medium text-[var(--text)] mb-3">
                                {{ $contact['opening_hours'] }}
                            </div>
                        @endif
                        @foreach($operatingHours as $oh)
                            <div class="flex justify-between py-1.5 border-b border-[var(--border-soft)]">
                                <span class="text-[var(--text-muted)] font-medium">{{ $oh->day_name }}</span>
                                @if($oh->is_closed)
                                    <span class="text-[var(--error-text)] font-bold uppercase">LIBUR</span>
                                @else
                                    <span class="text-[var(--text)] font-body font-editorial-num font-semibold tabular-nums">{{ date('H:i', strtotime($oh->open_time)) }} - {{ date('H:i', strtotime($oh->close_time)) }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- Interactive Google Maps Embed (Col 7) --}}
            <div class="reveal lg:col-span-7 flex flex-col justify-center">
                <x-google-map-card
                    :mapsEmbedSrc="$mapsEmbedSrc"
                    :mapsDirectUrl="$mapsDirectUrl"
                    :address="$contact['address'] ?? 'Jl. Mayor Sujadi, Plosokandang, Kedungwaru, Tulungagung'"
                    radiusPreset="home" />
            </div>

        </div>

    </div>
</section>

@endsection
