<!-- SECTION 8: CONTACT & LOCATION (MODERN MONOCHROME EDITORIAL EXACT MATCH) -->
@php
    $contact = $contact ?? \App\Http\Controllers\NucomuController::getContactSettings();
    $operatingHours = $operatingHours ?? \App\Http\Controllers\NucomuController::getOperatingHoursSchedule();
    $mapsEmbedSrc = \App\Http\Controllers\NucomuController::resolveGoogleMapsEmbedUrl($contact['maps_embed'] ?? null);
    $mapsDirectUrl = !empty($contact['maps_url'])
        ? $contact['maps_url']
        : config('nucomu.contact.google_maps_url', 'https://maps.app.goo.gl/kgBscH5jTtSZnXtu7');
@endphp
<section id="contact" class="py-16 sm:py-20 lg:py-24 bg-[#FFFFFF] dark:bg-[var(--bg-section-alt)] border-b border-[var(--border-soft)] overflow-hidden relative">
    
    <!-- Subtle Elegant Watermark in Background (Desktop Only) -->
    <div class="hidden md:flex absolute inset-0 items-center justify-start pointer-events-none select-none overflow-hidden -z-0 opacity-[0.03]" aria-hidden="true">
        <span class="text-[7.5rem] sm:text-[11.25rem] lg:text-[14.375rem] font-serif font-black tracking-widest uppercase leading-none whitespace-nowrap pl-4 sm:pl-8" style="color: var(--watermark-color);">
            NUCOMU
        </span>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 xl:gap-20 items-center">
            
            <!-- Left Info Column (6 Cols) -->
            <div class="lg:col-span-6 reveal-on-scroll nu-contact-stagger-root">
                
                <!-- Category Label -->
                <span class="nu-contact-reveal nu-contact-d1 text-[10px] sm:text-[0.8125rem] font-semibold md:font-bold text-[#8A8A86] md:text-[var(--text-muted)] uppercase tracking-[0.18em] md:tracking-[0.22em] font-body block mb-2 md:mb-3">
                    <span class="md:hidden">LOKASI &amp; KONTAK</span>
                    <span class="hidden md:inline">LOKASI &amp; KONTAK RESMI</span>
                </span>

                <!-- Main Headline -->
                <h2 class="nu-contact-reveal nu-contact-d2 font-heading text-3xl sm:text-4xl lg:text-[2.75rem] font-semibold md:font-bold text-[var(--text)] leading-[1.05] md:leading-[1.15] tracking-tight mb-2 md:mb-8">
                    <span class="md:hidden">Mampir ke Nucomu</span>
                    <span class="hidden md:inline">Kunjungi Nucomu<br>di Tulungagung.</span>
                </h2>

                <!-- Mobile Quiet Editorial Lead -->
                <p class="nu-contact-reveal nu-contact-d3 md:hidden font-body text-[13.5px] leading-[1.55] text-[#686868] dark:text-[var(--text-muted)] max-w-[34ch] mb-5">
                    Temukan kami di Tulungagung dan rencanakan kunjunganmu.
                </p>

                <!-- 3-Tab Switcher (Mobile Simple Underline Navigation | Desktop Segmented Pill) -->
                <div class="nu-contact-reveal nu-contact-d4 flex flex-wrap sm:flex-nowrap items-center gap-2.5 sm:gap-3 mb-4 md:mb-6 sm:mb-8">
                    <!-- Segmented Tab Pill Group (Desktop) / Hairline Underline Nav (Mobile) -->
                    <div id="contact-tab-pill-container" class="relative inline-flex items-center p-0 md:p-1 bg-transparent md:bg-[var(--surface-muted)] border-b border-[#E5E4E0] md:border md:border-[var(--border)] rounded-none md:rounded-full md:shadow-sm select-none max-w-full gap-5 md:gap-0" role="tablist" aria-label="Pilih Informasi Kontak">
                        <!-- Sliding Highlight Indicator (Thin Underline on Mobile | Pill on Desktop) -->
                        <span id="contact-tab-slider" 
                              class="absolute bottom-0 md:top-1 md:bottom-1 h-[1.5px] md:h-auto rounded-full bg-[#191919] md:bg-[var(--accent-solid)] md:shadow-sm pointer-events-none transition-all duration-300 ease-[cubic-bezier(0.25,1,0.5,1)] will-change-[left,width] z-10 md:z-0"
                              style="left: 0px; width: 52px;"
                              aria-hidden="true">
                        </span>

                        <button type="button" 
                                id="contact-tab-btn-alamat"
                                onclick="switchContactTab('alamat')"
                                role="tab"
                                aria-selected="true"
                                aria-controls="contact-panel-alamat"
                                class="contact-tab-btn is-active relative z-10 min-h-[44px] md:min-w-[5.625rem] px-0.5 md:px-5 py-2.5 md:py-2.5 rounded-none md:rounded-full text-[13px] md:text-xs font-medium md:font-semibold md:tracking-wider md:uppercase text-left md:text-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)]">
                            <span class="md:hidden">Alamat</span>
                            <span class="hidden md:inline">ALAMAT</span>
                        </button>
                        <button type="button" 
                                id="contact-tab-btn-jam"
                                onclick="switchContactTab('jam')"
                                role="tab"
                                aria-selected="false"
                                aria-controls="contact-panel-jam"
                                class="contact-tab-btn is-inactive relative z-10 min-h-[44px] md:min-w-[5.625rem] px-0.5 md:px-5 py-2.5 md:py-2.5 rounded-none md:rounded-full text-[13px] md:text-xs font-medium md:font-semibold md:tracking-wider md:uppercase text-left md:text-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)]">
                            <span class="md:hidden">Jam</span>
                            <span class="hidden md:inline">JAM</span>
                        </button>
                        <button type="button" 
                                id="contact-tab-btn-whatsapp"
                                onclick="switchContactTab('whatsapp')"
                                role="tab"
                                aria-selected="false"
                                aria-controls="contact-panel-whatsapp"
                                class="contact-tab-btn is-inactive relative z-10 min-h-[44px] md:min-w-[5.625rem] px-0.5 md:px-5 py-2.5 md:py-2.5 rounded-none md:rounded-full text-[13px] md:text-xs font-medium md:font-semibold md:tracking-wider md:uppercase text-left md:text-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)]">
                            <span class="md:hidden">Contact</span>
                            <span class="hidden md:inline">WHATSAPP</span>
                        </button>
                    </div>

                    <!-- Category Arrows -->
                    <div class="hidden sm:flex items-center gap-1.5 ml-1" role="group" aria-label="Navigasi Tab Kontak">
                        <button type="button" 
                                onclick="navigateContactTab(-1)" 
                                class="w-11 h-11 sm:w-9 sm:h-9 rounded-full bg-[var(--surface-solid)] border border-[var(--border)] text-[var(--text)] hover:bg-[var(--accent-solid)] hover:text-[var(--accent-solid-text)] hover:border-[var(--accent-solid)] transition-all duration-200 flex items-center justify-center shadow-sm focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] active:scale-95"
                                aria-label="Tab sebelumnya"
                                title="Sebelumnya">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <button type="button" 
                                onclick="navigateContactTab(1)" 
                                class="w-11 h-11 sm:w-9 sm:h-9 rounded-full bg-[var(--surface-solid)] border border-[var(--border)] text-[var(--text)] hover:bg-[var(--accent-solid)] hover:text-[var(--accent-solid-text)] hover:border-[var(--accent-solid)] transition-all duration-200 flex items-center justify-center shadow-sm focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] active:scale-95"
                                aria-label="Tab berikutnya"
                                title="Berikutnya">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Tab Content Panels Container -->
                <div class="nu-contact-panels-wrap min-h-0 md:min-h-[10.9375rem] mb-4 md:mb-8 flex flex-col justify-center">
                    
                    <!-- TAB 1: ALAMAT -->
                    <div id="contact-panel-alamat" class="contact-tab-panel transition-all duration-300">
                        <span class="hidden md:block text-[11px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.2em] font-body mb-2">
                            01 / ALAMAT
                        </span>
                        <p class="font-body text-[15px] md:text-lg font-medium md:font-semibold text-[var(--text)] leading-[1.52] md:leading-snug tracking-tight mb-2 md:mb-3">
                            {{ $contact['address'] ?? config('nucomu.contact.address', 'Jl. Mayor Sujadi, Manggisan, Plosokandang, Kec. Kedungwaru, Kabupaten Tulungagung, Jawa Timur 66221') }}
                        </p>
                        <div class="flex items-start gap-2 text-[13px] sm:text-[0.8125rem] text-[#555450] md:text-[var(--text-muted)] font-body leading-relaxed">
                            <svg class="hidden md:block w-4 h-4 text-[var(--text-muted)] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                            </svg>
                            <span><strong class="font-medium text-[#30302D] md:font-normal md:text-[var(--text-muted)]">Patokan:</strong> {{ $contact['landmark'] ?? config('nucomu.contact.landmark', '200 meter ke timur dari Bravo Swalayan (sisi utara jalan sebelum perempatan).') }}</span>
                        </div>
                    </div>

                    <!-- TAB 2: JAM OPERASIONAL -->
                    <div id="contact-panel-jam" class="contact-tab-panel hidden transition-all duration-300">
                        <span class="hidden md:block text-[11px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.2em] font-body mb-2">
                            02 / JAM OPERASIONAL
                        </span>
                        
                        <!-- Status Indicator (Inline Editorial on Mobile | Badge on Desktop) -->
                        <div class="inline-flex items-center gap-2 md:px-3.5 md:py-1.5 md:rounded-full md:bg-[var(--badge-bg)] md:border md:border-[var(--border)] text-[12.5px] md:text-xs font-medium text-[var(--text)] mb-3 md:mb-3.5">
                            <span class="w-1.5 h-1.5 md:w-2 md:h-2 rounded-full bg-[var(--accent-solid)] shrink-0"></span>
                            <span id="contact-section-hours-status">{!! $operatingHours['status_text_middot'] !!}</span>
                        </div>

                        <!-- Schedule Rows -->
                        <div class="space-y-1.5 md:space-y-2 font-body text-[13.5px] md:text-sm text-[var(--text-muted)] mb-2">
                            @foreach($operatingHours['groups'] as $opGroup)
                                <div class="flex items-center justify-between sm:justify-start sm:gap-8 pb-1.5 md:pb-0 border-b border-[#E5E4E0] md:border-b-0 dark:border-white/10">
                                    <span class="w-28 text-[var(--text-muted)]">{{ $opGroup['label'] }}</span>
                                    <span class="font-semibold md:font-bold text-[var(--text)] tabular-nums">{{ $opGroup['hours'] }}</span>
                                </div>
                            @endforeach
                        </div>
                        <p class="font-body text-xs text-[var(--text-faint)]">
                            {{ $contact['hours_brew'] ?? config('nucomu.contact.hours_brew', 'Bar kopi & dine-in buka setiap hari.') }}
                        </p>
                    </div>

                    <!-- TAB 3: WHATSAPP / CONTACT -->
                    <div id="contact-panel-whatsapp" class="contact-tab-panel hidden transition-all duration-300">
                        <span class="hidden md:block text-[11px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.2em] font-body mb-2">
                            03 / LAYANAN WHATSAPP
                        </span>
                        <div class="hidden md:block mb-4">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact['whatsapp_number'] ?? config('nucomu.contact.whatsapp_number', '6285934960910')) }}" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="inline-block font-body text-2xl sm:text-3xl font-bold text-[var(--text)] pb-1 border-b-2 border-[var(--accent-solid)] hover:opacity-75 transition-opacity tracking-tight tabular-nums">
                                {{ $contact['whatsapp_display'] ?? config('nucomu.contact.whatsapp_display', '+62 859-3496-0910') }}
                            </a>
                        </div>
                        {{-- Mobile: Editorial copy + icon-only WhatsApp, Instagram, TikTok (no raw phone number text) --}}
                        <div class="md:hidden space-y-4">
                            <p class="font-body text-[13.5px] leading-relaxed text-[var(--text-muted)] max-w-[38ch]">
                                Hubungi kami untuk reservasi meja, pemesanan takeaway, atau informasi acara melalui kanal resmi berikut.
                            </p>
                            @php
                                $mobileWaNum = preg_replace('/[^0-9]/', '', $contact['whatsapp_number'] ?? config('nucomu.contact.whatsapp_number', '6285934960910'));
                                $mobileIgUrl = $contact['instagram'] ?? config('nucomu.contact.instagram_url', 'https://www.instagram.com/nucomu.cafe');
                                $mobileTtUrl = $contact['tiktok'] ?? config('nucomu.contact.tiktok_url', 'https://www.tiktok.com/@nucomu.cafe');
                            @endphp
                            <div class="flex flex-col gap-2 pt-1 max-w-[260px]">
                                <a href="https://wa.me/{{ $mobileWaNum }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="min-h-[44px] w-full px-4 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-xs font-semibold tracking-wide inline-flex items-center justify-center gap-2 shadow-sm active:scale-[0.98] transition-all">
                                    <i class="fa-brands fa-whatsapp text-base shrink-0" aria-hidden="true"></i>
                                    <span>Chat WhatsApp</span>
                                </a>
                                @if($mobileIgUrl)
                                <a href="{{ $mobileIgUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="min-h-[44px] w-full px-4 rounded-full bg-[#ECEBE7] dark:bg-white/10 text-[var(--text)] border border-[var(--border)] text-xs font-semibold tracking-wide inline-flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
                                    <i class="fa-brands fa-instagram text-sm shrink-0" aria-hidden="true"></i>
                                    <span>Follow Instagram</span>
                                </a>
                                @endif
                                @if($mobileTtUrl)
                                <a href="{{ $mobileTtUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="min-h-[44px] w-full px-4 rounded-full bg-[#ECEBE7] dark:bg-white/10 text-[var(--text)] border border-[var(--border)] text-xs font-semibold tracking-wide inline-flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
                                    <i class="fa-brands fa-tiktok text-sm shrink-0" aria-hidden="true"></i>
                                    <span>Follow TikTok</span>
                                </a>
                                @endif
                            </div>
                        </div>
                        {{-- Desktop checklist preserved --}}
                        <ul class="hidden md:block space-y-2 font-body text-xs sm:text-[0.8125rem] text-[var(--text-muted)]">
                            <li class="flex items-center gap-2.5">
                                <div class="flex w-5 h-5 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] items-center justify-center text-[var(--text)] shrink-0 text-xs font-bold">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <span>Pemesanan takeaway</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <div class="flex w-5 h-5 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] items-center justify-center text-[var(--text)] shrink-0 text-xs font-bold">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <span>Pesan hampers</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <div class="flex w-5 h-5 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] items-center justify-center text-[var(--text)] shrink-0 text-xs font-bold">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <span>Reservasi meja</span>
                            </li>
                        </ul>
                    </div>

                </div>

                <!-- Action Buttons (Desktop Only — Mobile puts single CTA cleanly below the map) -->
                <div id="contact-actions-before-map" class="hidden md:flex items-center gap-3.5 flex-wrap">
                    <!-- Button 1: Buka Rute Google Maps -->
                    <a href="{{ $mapsDirectUrl }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       id="btn-maps-cta"
                       class="min-h-[44px] relative overflow-hidden inline-flex items-center gap-2.5 px-6 sm:px-7 py-3 sm:py-3.5 bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs sm:text-[0.8125rem] font-semibold tracking-wide rounded-full shadow-sm hover:shadow-md transition-all duration-200 group active:scale-95 select-none">
                        <span class="contact-btn-shimmer absolute inset-0 -translate-x-full pointer-events-none bg-gradient-to-r from-transparent via-white/20 to-transparent skew-x-[-20deg]" aria-hidden="true"></span>
                        
                        <span class="relative z-10">Buka Rute Google Maps</span>
                        
                        <svg class="w-4 h-4 relative z-10 contact-arrow-icon transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>

                    <!-- Button 2: Reservasi (Desktop Only — on mobile Reservasi is primary Card 01 above) -->
                    <button type="button" 
                            id="btn-reservation-cta"
                            onclick="if(typeof openReservationModal === 'function') { openReservationModal(); } else { window.location.href='{{ route('home') }}#layanan'; }" 
                            class="hidden md:inline-flex min-h-[44px] relative overflow-hidden items-center gap-2 px-5 sm:px-6 py-3 sm:py-3.5 bg-transparent text-[var(--text)] text-xs sm:text-[0.8125rem] font-semibold tracking-wide rounded-full border border-[var(--btn-outline)] hover:border-[var(--accent-solid)] shadow-sm transition-all duration-300 group active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-[var(--field-ring)] select-none">
                        <span class="contact-invert-fill absolute inset-0 bg-[var(--accent-solid)] translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out z-0 pointer-events-none rounded-full" aria-hidden="true"></span>

                        <svg class="w-4 h-4 text-[var(--text)] group-hover:text-[var(--accent-solid-text)] transition-colors duration-300 relative z-10 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span class="relative z-10 text-[var(--text)] group-hover:text-[var(--accent-solid-text)] transition-colors duration-300">Reservasi</span>
                    </button>
                </div>

            </div>

            <!-- Right Visual Locator Frame (Google Maps Asli Nucomu Cafe + Quiet Editorial Summary on Mobile) -->
            <div class="lg:col-span-6 reveal-on-scroll nu-contact-map-reveal">
                <x-google-map-card
                    :mapsEmbedSrc="$mapsEmbedSrc"
                    :mapsDirectUrl="$mapsDirectUrl"
                    :address="$contact['address'] ?? config('nucomu.contact.address', 'Jl. Mayor Sujadi, Plosokandang, Tulungagung')"
                    radiusPreset="home" />

                {{-- Repeated mobile summary (Jam Buka & WhatsApp Resmi) below map removed as requested --}}
            </div>

        </div>
    </div>
</section>

<!-- Micro-Interactions & Quiet Editorial Location Styling -->
<style>
    @media (max-width: 767px) {
        #contact {
            padding-top: 2rem;
            padding-bottom: 2.25rem;
            background-color: #FAFAF9 !important;
            border-top: 1px solid #E5E4E0;
        }
        [data-theme="dark"] #contact,
        .dark #contact {
            background-color: var(--bg-section-alt) !important;
            border-top-color: rgba(255, 255, 255, 0.08);
        }
        #contact > .max-w-7xl {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        #contact > .max-w-7xl > .grid {
            gap: 1.25rem;
        }
        #contact h2 {
            margin-bottom: 0.5rem;
            font-size: clamp(1.875rem, 7.8vw, 2.25rem);
            font-weight: 600;
            line-height: 1.05;
            letter-spacing: -0.02em;
        }
        #contact .nu-contact-panels-wrap {
            min-height: 0;
            margin-bottom: 0.25rem;
        }
        #contact .contact-tab-btn.is-active,
        #contact .contact-tab-btn[aria-selected="true"] {
            color: #191919 !important;
            font-weight: 600;
        }
        #contact .contact-tab-btn.is-inactive,
        #contact .contact-tab-btn[aria-selected="false"] {
            color: #6E6D6A !important;
        }
        [data-theme="dark"] #contact .contact-tab-btn.is-active,
        .dark #contact .contact-tab-btn.is-active {
            color: #FAFAF9 !important;
        }
        [data-theme="dark"] #contact #contact-tab-slider,
        .dark #contact #contact-tab-slider {
            background-color: #FAFAF9;
        }
        #contact .nu-contact-reveal {
            opacity: 0;
            transform: translate3d(0, 10px, 0);
            transition: opacity 420ms cubic-bezier(0.22, 1, 0.36, 1), transform 420ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        #contact .is-visible .nu-contact-reveal,
        #contact .nu-contact-stagger-root.is-visible .nu-contact-reveal {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
        #contact .nu-contact-d1 { transition-delay: 40ms; }
        #contact .nu-contact-d2 { transition-delay: 110ms; }
        #contact .nu-contact-d3 { transition-delay: 170ms; }
        #contact .nu-contact-d4 { transition-delay: 230ms; }

        #contact .nu-contact-map-reveal {
            opacity: 0;
            transform: translate3d(0, 12px, 0);
            transition: opacity 520ms cubic-bezier(0.22, 1, 0.36, 1) 120ms, transform 520ms cubic-bezier(0.22, 1, 0.36, 1) 120ms;
        }
        #contact .nu-contact-map-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {
            #contact .nu-contact-reveal,
            #contact .nu-contact-map-reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    }

    /* 1. Button Arrow Constant Nudge Animation on Hover */
    @keyframes contactArrowNudge {
        0%, 100% {
            transform: translateX(0);
        }
        50% {
            transform: translateX(5px);
        }
    }
    #btn-maps-cta:hover .contact-arrow-icon {
        animation: contactArrowNudge 0.85s ease-in-out infinite;
    }

    /* 2. Button Shimmer / Glint Sweep Light Effect */
    @keyframes contactGlintSwipe {
        0% {
            transform: translateX(-160%) skewX(-20deg);
            opacity: 0;
        }
        20% {
            opacity: 1;
        }
        100% {
            transform: translateX(260%) skewX(-20deg);
            opacity: 0;
        }
    }
    .contact-btn-shimmer-active {
        animation: contactGlintSwipe 0.75s ease-out forwards;
    }

    /* 3. Tab Panel Fade Transition */
    .contact-tab-panel {
        transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.25, 1, 0.5, 1);
    }

    /* 4. Tab Pill Button Active/Inactive System */
    .contact-tab-btn {
        transition: color 0.25s ease-out;
        cursor: pointer;
        user-select: none;
        -webkit-user-select: none;
    }
    .contact-tab-btn.is-active,
    .contact-tab-btn[aria-selected="true"] {
        color: var(--accent-solid-text) !important;
    }
    .contact-tab-btn.is-inactive,
    .contact-tab-btn[aria-selected="false"] {
        color: var(--text-muted) !important;
    }
    .contact-tab-btn.is-inactive:hover,
    .contact-tab-btn[aria-selected="false"]:hover {
        color: var(--text) !important;
    }
</style>

<!-- Micro-Interactions Script for Contact Section -->
<script>
    (function() {
        const contactTabs = ['alamat', 'jam', 'whatsapp'];
        let currentContactTabIndex = 0;

        // --- TAB SLIDING HIGHLIGHT LOGIC ---
        function updateTabHighlight(tabName) {
            const container = document.getElementById('contact-tab-pill-container');
            const slider = document.getElementById('contact-tab-slider');
            const activeBtn = document.getElementById('contact-tab-btn-' + tabName);
            if (!container || !slider || !activeBtn) return;

            // Pixel-accurate offset & width within the segmented container
            const containerRect = container.getBoundingClientRect();
            const btnRect = activeBtn.getBoundingClientRect();
            const left = Math.round(btnRect.left - containerRect.left);
            const width = Math.round(btnRect.width);

            slider.style.left = left + 'px';
            slider.style.width = width + 'px';

            contactTabs.forEach(function(tab) {
                const btn = document.getElementById('contact-tab-btn-' + tab);
                if (!btn) return;
                const isActive = (tab === tabName);
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                if (isActive) {
                    btn.classList.add('is-active');
                    btn.classList.remove('is-inactive');
                    btn.style.color = '';
                } else {
                    btn.classList.remove('is-active');
                    btn.classList.add('is-inactive');
                    btn.style.color = '';
                }
            });
        }

        window.switchContactTab = function(tabName) {
            const index = contactTabs.indexOf(tabName);
            if (index !== -1) {
                currentContactTabIndex = index;
            }
            renderContactTab();
        };

        window.navigateContactTab = function(direction) {
            currentContactTabIndex = (currentContactTabIndex + direction + contactTabs.length) % contactTabs.length;
            renderContactTab();
        };

        function renderContactTab() {
            const activeTab = contactTabs[currentContactTabIndex];
            updateTabHighlight(activeTab);

            contactTabs.forEach(function(tab) {
                const panel = document.getElementById('contact-panel-' + tab);
                if (!panel) return;
                if (tab === activeTab) {
                    panel.classList.remove('hidden');
                    // Reflow to smoothly trigger fade-in transition
                    void panel.offsetWidth;
                    panel.classList.add('opacity-100');
                    panel.classList.remove('opacity-0', 'translate-y-1');
                } else {
                    panel.classList.add('hidden');
                    panel.classList.remove('opacity-100');
                    panel.classList.add('opacity-0', 'translate-y-1');
                }
            });
        }

        window.renderNucomuContactTab = renderContactTab;

        // Initialize Slider position when loaded & on window resize
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderContactTab);
        } else {
            renderContactTab();
        }
        window.addEventListener('load', renderContactTab);
        window.addEventListener('resize', function() {
            const activeTab = contactTabs[currentContactTabIndex];
            updateTabHighlight(activeTab);
        });

        // --- BUTTON SHIMMER INTERACTION ---
        const mapsBtn = document.getElementById('btn-maps-cta');
        if (mapsBtn) {
            const shimmer = mapsBtn.querySelector('.contact-btn-shimmer');
            mapsBtn.addEventListener('mouseenter', function() {
                if (!shimmer) return;
                shimmer.classList.remove('contact-btn-shimmer-active');
                void shimmer.offsetWidth; // Reflow to reset and trigger animation
                shimmer.classList.add('contact-btn-shimmer-active');
            });
        }

        // Live Operational Hours Calculator (Database-backed)
        try {
            const scheduleDays = @json($operatingHours['days']);
            const parseTimeMins = function(str, fallback) {
                if (!str || str.indexOf(':') === -1) return fallback;
                const parts = str.split(':');
                return (parseInt(parts[0], 10) * 60) + parseInt(parts[1], 10);
            };
            const now = new Date();
            const utcTime = now.getTime() + (now.getTimezoneOffset() * 60000);
            const wibDate = new Date(utcTime + (3600000 * 7));
            const day = wibDate.getDay();
            const currentMins = (wibDate.getHours() * 60) + wibDate.getMinutes();

            const todayCfg = scheduleDays[day] || { open_time: '11:00', close_time: day === 0 ? '22:00' : '21:00', is_closed: false };
            const openMins = parseTimeMins(todayCfg.open_time, 11 * 60);
            const closeMins = parseTimeMins(todayCfg.close_time, (day === 0 ? 22 : 21) * 60);
            const isOpen = !todayCfg.is_closed && (currentMins >= openMins && currentMins < closeMins);

            const statusEl = document.getElementById('contact-section-hours-status');
            if (statusEl) {
                if (isOpen) {
                    statusEl.innerHTML = 'Buka sekarang &middot; tutup ' + (todayCfg.close_time || '21:00') + ' WIB';
                } else {
                    let reopenText = 'buka kembali ' + (todayCfg.open_time || '11:00') + ' WIB';
                    if (todayCfg.is_closed || currentMins >= closeMins) {
                        for (let offset = 1; offset <= 7; offset++) {
                            const nextCfg = scheduleDays[(day + offset) % 7];
                            if (nextCfg && !nextCfg.is_closed) {
                                reopenText = offset === 1
                                    ? 'buka besok ' + (nextCfg.open_time || '11:00') + ' WIB'
                                    : 'buka ' + (nextCfg.day_name || '') + ' ' + (nextCfg.open_time || '11:00') + ' WIB';
                                break;
                            }
                        }
                    }
                    statusEl.innerHTML = 'Tutup &middot; ' + reopenText;
                }
            }
        } catch(e) {}
    })();
</script>
