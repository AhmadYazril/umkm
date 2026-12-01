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
<section class="pt-24 sm:pt-28 pb-16 min-h-screen bg-[var(--bg-page)] text-[var(--text)] relative">
    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-4xl mx-auto mb-12 sm:mb-16 reveal flex flex-col items-center">
            <span class="text-xs font-mono tracking-widest text-[var(--text-muted)] uppercase block mb-3 pl-[0.1em]">Hubungi Kami</span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-[var(--text)] uppercase mx-auto">
                Kontak & <span class="text-[var(--text-faint)]">Lokasi</span>
            </h1>
            <p class="text-[var(--text-muted)] text-sm sm:text-base leading-relaxed max-w-3xl mx-auto mt-3.5">
                Kunjungi kami di Tulungagung atau hubungi tim Nucomu Cafe untuk pertanyaan, kerjasama, dan reservasi.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-16">
            
            {{-- Info Cards (Col 5) --}}
            <div class="lg:col-span-5 space-y-6">
                
                {{-- Alamat Card --}}
                <div class="nu-glass-card reveal bg-[var(--surface)] backdrop-blur-md border border-[var(--border)] rounded-3xl p-6 shadow-sm">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="p-2.5 bg-[var(--badge-bg)] border border-[var(--border)] rounded-xl text-[var(--text)] shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-base uppercase text-[var(--text)]">Alamat Cafe</h3>
                    </div>
                    <p class="text-[var(--text-muted)] text-xs leading-relaxed">
                        {{ $contact['address'] ?? config('nucomu.contact.address', 'Jl. Mayor Sujadi, Plosokandang, Kec. Kedungwaru, Kabupaten Tulungagung, Jawa Timur 66221') }}
                    </p>
                    @if(!empty($mapsDirectUrl))
                        <div class="mt-3 pt-3 border-t border-[var(--border-soft)]">
                            <a href="{{ $mapsDirectUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--text)] hover:text-[var(--text-muted)] underline-offset-4 hover:underline">
                                <span>Buka di Google Maps</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    @endif
                </div>

                {{-- WhatsApp / Telepon Card --}}
                <div class="nu-glass-card reveal bg-[var(--surface)] backdrop-blur-md border border-[var(--border)] rounded-3xl p-6 shadow-sm">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="p-2.5 bg-[var(--badge-bg)] border border-[var(--border)] rounded-xl text-[var(--text)] shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-base uppercase text-[var(--text)]">WhatsApp & CS</h3>
                    </div>
                    <p class="text-[var(--text-muted)] text-xs mb-2">Respon cepat via WhatsApp:</p>
                    <a href="https://wa.me/{{ $contact['whatsapp_clean'] ?? '6281234567890' }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center space-x-2 text-sm font-bold text-[var(--text)] hover:text-[var(--text-muted)] underline underline-offset-4">
                        <span>{{ $contact['whatsapp_display'] ?? '+62 812-3456-7890' }}</span>
                    </a>
                </div>

                {{-- Jam Operasional Card --}}
                <div class="nu-glass-card reveal bg-[var(--surface)] backdrop-blur-md border border-[var(--border)] rounded-3xl p-6 shadow-sm">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="p-2.5 bg-[var(--badge-bg)] border border-[var(--border)] rounded-xl text-[var(--text)] shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-base uppercase text-[var(--text)]">Jam Operasional</h3>
                    </div>
                    
                    <div class="space-y-2 text-xs">
                        @if(!empty($contact['opening_hours']))
                            <div class="p-2.5 rounded-xl bg-[var(--badge-bg)] border border-[var(--border-soft)] font-medium text-[var(--text)]">
                                {{ $contact['opening_hours'] }}
                            </div>
                        @endif
                        @foreach($operatingHours as $oh)
                            <div class="flex justify-between py-1 border-b border-[var(--border-soft)]">
                                <span class="text-[var(--text-muted)] font-medium">{{ $oh->day_name }}</span>
                                @if($oh->is_closed)
                                    <span class="text-[var(--error-text)] font-bold uppercase">LIBUR</span>
                                @else
                                    <span class="text-[var(--text)] font-mono tabular-nums">{{ date('H:i', strtotime($oh->open_time)) }} - {{ date('H:i', strtotime($oh->close_time)) }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- Interactive Google Maps Embed (Col 7 - Animated Border & Direct Maps Integration) --}}
            <div class="reveal lg:col-span-7 flex flex-col justify-center">
                <x-google-map-card
                    :mapsEmbedSrc="$mapsEmbedSrc"
                    :mapsDirectUrl="$mapsDirectUrl"
                    :address="$contact['address'] ?? 'Jl. Mayor Sujadi, Plosokandang, Kedungwaru, Tulungagung'"
                    radiusPreset="public" />
            </div>

        </div>

    </div>
</section>

@endsection
