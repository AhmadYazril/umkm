<!-- SECTION 7: LAYANAN & PEMESANAN (MODERN ELEGANT MONOCHROME EDITORIAL) -->
@php
    $txSettings = $txSettings ?? (class_exists(\App\Http\Controllers\NucomuController::class) ? (new \App\Http\Controllers\NucomuController())->getTransactionSettings() : []);
    $orderModeZendoChat = (bool) ($txSettings['order_mode_zendo_chat'] ?? true);
    $orderModeGrabfood = (bool) ($txSettings['order_mode_grabfood'] ?? false);
    $rawGrabfoodUrl = $contact['grabfood_url'] ?? ($txSettings['grabfood_url'] ?? config('nucomu.contact.grabfood_url', ''));
    $layananGrabfoodUrl = !empty(trim((string) $rawGrabfoodUrl)) ? trim((string) $rawGrabfoodUrl) : 'https://food.grab.com';

    $rawZendoWa = trim((string) ($contact['zendo_whatsapp'] ?? ($txSettings['zendo_whatsapp_clean'] ?? config('nucomu.contact.zendo_whatsapp', ''))));
    $zendoWaDigits = preg_replace('/[^0-9]/', '', $rawZendoWa);
    if (str_starts_with($zendoWaDigits, '08')) {
        $zendoWaDigits = '628'.substr($zendoWaDigits, 2);
    } elseif (str_starts_with($zendoWaDigits, '8')) {
        $zendoWaDigits = '628'.substr($zendoWaDigits, 1);
    }
    if ($zendoWaDigits === '') {
        $fallbackCafeWa = preg_replace('/[^0-9]/', '', (string) ($contact['whatsapp_clean'] ?? config('nucomu.contact.whatsapp_number', '6285934960910')));
        $zendoWaDigits = $fallbackCafeWa !== '' ? $fallbackCafeWa : '6285934960910';
    }
    $zendoWhatsappUrl = 'https://wa.me/'.$zendoWaDigits.'?text='.rawurlencode('Halo Zendo, saya ingin memesan menu Nucomu Cafe untuk delivery.');
@endphp
<section id="layanan" class="py-16 sm:py-20 lg:py-24 bg-[#FFFFFF] dark:bg-[var(--bg-page)] relative border-b border-[var(--border-soft)] overflow-hidden">
    <!-- Background Ambient Glow & Blueprint Dot Matrix Texture -->
    <div class="absolute inset-0 pointer-events-none opacity-30 [background-size:24px_24px] [mask-image:radial-gradient(ellipse_70%_60%_at_50%_35%,#000_60%,transparent_100%)]" style="background-image: radial-gradient(var(--dot-pattern-color) 1px, transparent 1px);" aria-hidden="true"></div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[650px] h-[320px] rounded-full blur-3xl pointer-events-none" style="background: linear-gradient(to bottom, var(--ambient-glow-top), transparent);" aria-hidden="true"></div>

    <div class="relative max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 z-1">
        
        <!-- Section Header (Vertikal & Rata Tengah) -->
        <div class="layanan-anim-header mb-8 sm:mb-12 pb-6 sm:pb-8 border-b border-[var(--border-soft)]">
            <div class="max-w-4xl mx-auto text-center flex flex-col items-center">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.2em] font-body mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--accent-solid)] animate-pulse"></span>
                    <span>Kemudahan Akses &amp; Reservasi</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-[2.625rem] font-semibold text-[var(--text)] tracking-tight font-heading leading-tight mx-auto">
                    Layanan &amp; Pemesanan
                </h2>
                <p class="font-body text-xs sm:text-sm text-[var(--text-muted)] max-w-3xl font-normal leading-relaxed mx-auto mt-3">
                    Pilih cara terbaik untuk menikmati sajian kopi dan suasana hangat Nucomu Cafe sesuai kebutuhan Anda.
                </p>
            </div>
        </div>

        <!-- 3-KARTU SEJAJAR & PANEL DETAIL RESERVASI (CSS GRID BERBASIS ORDER) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6 items-stretch relative">
            
            <!-- KARTU 1 (01 / RESERVASI) -->
            <div id="layanan-card-reservasi" 
                 role="button"
                 tabindex="0"
                 aria-label="Reservasi Meja & Acara Privat"
                 class="layanan-card-reservasi layanan-interactive-card layanan-anim-card-1 relative nu-glass-card-strong text-[var(--text)] rounded-[1.375rem] p-6 sm:p-7 shadow-[var(--shadow)] flex flex-col justify-between text-left group overflow-hidden order-1 md:col-span-2 lg:col-span-1 lg:order-1">
                
                <!-- Watermark Nomor Cantik 01 -->
                <span class="absolute top-2 right-4 text-5xl sm:text-6xl font-heading font-extrabold opacity-[0.04] group-hover:opacity-[0.09] transition-opacity duration-500 select-none pointer-events-none" style="color: var(--watermark-color);" aria-hidden="true">01</span>

                <div class="h-full flex flex-col justify-between relative z-1">
                    <!-- Header Kartu: Label Nomor & Badge Minimalis -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block">
                            01 / RESERVASI
                        </span>
                        <span class="text-[9.5px] font-medium text-[var(--text-secondary)] bg-[var(--badge-bg)] px-2.5 py-0.5 rounded-full border border-[var(--badge-border)] uppercase tracking-wider">
                            Dine-in &amp; Event
                        </span>
                    </div>

                    <!-- Body Row: Teks & Aksi di Kiri + Foto Organik Meja Cafe di Kanan -->
                    <div class="flex items-start justify-between gap-3 sm:gap-4 flex-1">
                        <div class="flex-1 min-w-0 flex flex-col justify-between h-full">
                            <div>
                                <!-- Ikon Kalender -->
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[var(--badge-bg)] border border-[var(--border)] flex items-center justify-center text-[var(--text)] shrink-0 shadow-2xs group-hover:scale-105 group-hover:border-[var(--card-hover-border)] transition-all duration-300 mb-2.5" aria-hidden="true">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[var(--text)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                    </svg>
                                </div>
                                <!-- Accent line -->
                                <div class="w-6 h-[2px] bg-[var(--border-strong)] group-hover:w-12 group-hover:bg-[var(--accent-solid)] transition-all duration-300 rounded-full mb-2"></div>
                                <h3 class="font-body text-lg sm:text-xl font-semibold text-[var(--text)] leading-snug tracking-tight mb-2">
                                    Reservasi Meja &amp; Acara Privat
                                    <span class="sr-only">Reservasi Tempat &amp; Acara</span>
                                </h3>
                                <p class="font-body text-xs text-[var(--text-muted)] leading-relaxed font-normal">
                                    {{ $brand['services_reservasi_desc'] ?? 'Pesan meja khusus untuk kebutuhan acara spesial, mulai dari pertemuan, ulang tahun, hingga acara privat lainnya.' }}
                                </p>
                            </div>

                            <!-- Tombol Lihat Detail -->
                            <div class="pt-4 mt-auto">
                                <button type="button" 
                                        id="btn-toggle-layanan-detail"
                                        onclick="toggleLayananDetailPanel()" 
                                        aria-expanded="false" 
                                        aria-controls="layanan-detail-panel"
                                        class="layanan-btn-action inline-flex items-center gap-2 bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full shadow-xs hover:shadow-md transition-all duration-200 active:scale-95 focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--bg-page)] cursor-pointer">
                                    <span id="btn-toggle-layanan-text">Lihat Detail</span>
                                    <svg id="btn-toggle-layanan-icon" class="w-3.5 h-3.5 text-current transform transition-transform duration-300 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Visual Kanan: Foto Cafe Nucomu -->
                        <div class="w-[5.9375rem] h-[8.4375rem] sm:w-[6.875rem] sm:h-[9.6875rem] rounded-l-full overflow-hidden shrink-0 ring-1 ring-[var(--border)] ring-offset-2 ring-offset-[var(--surface-solid)] shadow-2xs group-hover:scale-105 group-hover:rotate-1 transition-all duration-500 self-center">
                            <img src="{{ asset('images/nucomu/nucomu_outdoor_2.png') }}" 
                                 alt="Area Meja Reservasi Nucomu" 
                                 class="w-full h-full object-cover" 
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>

            <!-- KARTU 2 (02 / DELIVERY — LANGSUNG KE WHATSAPP ZENDO) -->
            <div role="button"
                 tabindex="0"
                 aria-label="Delivery via WhatsApp (Zendo)"
                 class="layanan-anim-card-2 layanan-interactive-card relative nu-glass-card text-[var(--text)] rounded-[1.375rem] p-6 sm:p-7 shadow-[var(--shadow)] flex flex-col justify-between text-left group overflow-hidden order-3 md:col-span-1 lg:order-2">
                
                <!-- Watermark Nomor Cantik 02 -->
                <span class="absolute top-2 right-4 text-5xl sm:text-6xl font-heading font-extrabold opacity-[0.04] group-hover:opacity-[0.09] transition-opacity duration-500 select-none pointer-events-none" style="color: var(--watermark-color);" aria-hidden="true">02</span>

                <div class="h-full flex flex-col justify-between relative z-1">
                    <!-- Header Kartu: Label Nomor & Badge Minimalis -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block">
                            02 / DELIVERY
                        </span>
                        @if($orderModeZendoChat)
                        <span class="text-[9.5px] font-medium text-emerald-700 dark:text-emerald-400 bg-[#25D366]/10 px-2.5 py-0.5 rounded-full border border-[#25D366]/25 uppercase tracking-wider flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#25D366] animate-pulse"></span>
                            <span>Kurir Nucomu</span>
                        </span>
                        @else
                        <span class="text-[9.5px] font-medium text-rose-700 dark:text-rose-400 bg-rose-500/10 px-2.5 py-0.5 rounded-full border border-rose-500/25 uppercase tracking-wider flex items-center gap-1">
                            <span>🔴 Tutup Sementara</span>
                        </span>
                        @endif
                    </div>

                    <!-- Body Row -->
                    <div class="flex items-start justify-between gap-3 sm:gap-4 flex-1">
                        <div class="flex-1 min-w-0 flex flex-col justify-between h-full">
                            <div>
                                <!-- Ikon WhatsApp Hijau -->
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#25D366] flex items-center justify-center text-white shrink-0 shadow-xs group-hover:scale-105 group-hover:shadow-[#25D366]/30 transition-all duration-300 mb-2.5" aria-hidden="true">
                                    <svg class="w-5 h-5 text-white fill-current" viewBox="0 0 24 24">
                                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.694.067-2.228-.567-1.78-.737-2.909-2.544-2.998-2.663-.088-.119-.724-.962-.724-1.834 0-.872.457-1.302.62-1.479.163-.177.356-.222.475-.222.119 0 .238.002.341.008.109.006.255-.041.399.305.148.356.505 1.233.549 1.322.044.089.073.193.015.311-.059.119-.089.193-.178.297-.089.104-.187.232-.267.311-.089.089-.182.185-.078.363.104.178.462.763.992 1.235.684.609 1.261.798 1.439.887.178.089.282.074.386-.044.104-.119.444-.518.563-.696.119-.178.238-.148.399-.089.163.059 1.034.488 1.212.577.178.089.297.133.341.207.044.074.044.43-.1.835z"/>
                                    </svg>
                                </div>
                                <!-- Accent line -->
                                <div class="w-6 h-[2px] bg-[var(--border-strong)] group-hover:w-12 group-hover:bg-[var(--accent-solid)] transition-all duration-300 rounded-full mb-2"></div>
                                <h4 class="font-body text-lg sm:text-xl font-semibold text-[var(--text)] leading-snug tracking-tight mb-2">
                                    Delivery via WhatsApp (Zendo)
                                </h4>
                                <p class="font-body text-xs text-[var(--text-muted)] leading-relaxed font-normal">
                                    {{ $brand['services_delivery_desc'] ?? 'Nikmati menu favoritmu dengan mudah melalui WhatsApp. Pesanan akan segera diproses dan diantar ke lokasi kamu.' }}
                                </p>
                            </div>

                            <!-- Tombol Pesan Sekarang -> Direct WhatsApp Zendo -->
                            <div class="pt-4 mt-auto">
                                @if($orderModeZendoChat)
                                <a href="{{ $zendoWhatsappUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="layanan-btn-action inline-flex items-center gap-2 bg-[var(--badge-bg)] hover:bg-[var(--accent-solid)] text-[var(--text)] hover:text-[var(--accent-solid-text)] border border-[var(--border)] hover:border-[var(--accent-solid)] font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full shadow-2xs hover:shadow-sm transition-all duration-200 active:scale-95 focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--bg-page)] cursor-pointer">
                                    <span>Pesan Sekarang</span>
                                    <svg class="w-3.5 h-3.5 text-current group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </a>
                                @else
                                <button type="button" disabled
                                   class="inline-flex items-center gap-2 bg-[var(--surface-muted)] text-[var(--text-muted)] border border-[var(--border)] font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full opacity-60 cursor-not-allowed">
                                    <span>Sedang Tutup</span>
                                </button>
                                @endif
                            </div>
                        </div>

                        <!-- Visual Kanan: Kurir Zendo -->
                        <div class="w-[5.9375rem] h-[5.9375rem] sm:w-[6.875rem] sm:h-[6.875rem] rounded-full overflow-hidden shrink-0 ring-1 ring-[var(--border)] ring-offset-2 ring-offset-[var(--surface-solid)] shadow-2xs group-hover:scale-105 group-hover:-rotate-2 transition-all duration-500 self-center">
                            <img src="{{ asset('images/logos/courier_monochrome.png') }}" 
                                 alt="Kurir Zendo" 
                                 class="w-full h-full object-cover rounded-full" 
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>

            <!-- KARTU 3 (03 / ONLINE ORDER) -->
            <div role="button"
                 tabindex="0"
                 aria-label="Pesan Menu di GrabFood"
                 class="layanan-anim-card-3 layanan-interactive-card relative nu-glass-card text-[var(--text)] rounded-[1.375rem] p-6 sm:p-7 shadow-[var(--shadow)] flex flex-col justify-between text-left group overflow-hidden order-4 md:col-span-1 lg:order-3">
                
                <!-- Watermark Nomor Cantik 03 -->
                <span class="absolute top-2 right-4 text-5xl sm:text-6xl font-heading font-extrabold opacity-[0.04] group-hover:opacity-[0.09] transition-opacity duration-500 select-none pointer-events-none" style="color: var(--watermark-color);" aria-hidden="true">03</span>

                <div class="h-full flex flex-col justify-between relative z-1">
                    <!-- Header Kartu -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block">
                            03 / ONLINE ORDER
                        </span>
                        @if($orderModeGrabfood)
                        <span class="text-[9.5px] font-medium text-emerald-700 dark:text-emerald-400 bg-[#00B14F]/10 px-2.5 py-0.5 rounded-full border border-[#00B14F]/25 uppercase tracking-wider flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#00B14F] animate-pulse"></span>
                            <span>GrabFood</span>
                        </span>
                        @else
                        <span class="text-[9.5px] font-medium text-rose-700 dark:text-rose-400 bg-rose-500/10 px-2.5 py-0.5 rounded-full border border-rose-500/25 uppercase tracking-wider flex items-center gap-1">
                            <span>🔴 Tutup Sementara</span>
                        </span>
                        @endif
                    </div>

                    <!-- Body Row -->
                    <div class="flex items-start justify-between gap-3 sm:gap-4 flex-1">
                        <div class="flex-1 min-w-0 flex flex-col justify-between h-full">
                            <div>
                                <!-- Ikon GrabFood Hijau -->
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#00B14F] flex items-center justify-center text-white shrink-0 shadow-xs group-hover:scale-105 group-hover:shadow-[#00B14F]/30 transition-all duration-300 mb-2.5" aria-hidden="true">
                                    <svg class="w-5 h-5 text-white fill-current" viewBox="0 0 24 24">
                                        <path d="M19 17h2c.55 0 1-.45 1-1v-3c0-.55-.45-1-1-1h-1V9c0-.55-.45-1-1-1h-4V6c0-.55-.45-1-1-1H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h1.18c.41 1.16 1.52 2 2.82 2s2.41-.84 2.82-2h4.36c.41 1.16 1.52 2 2.82 2s2.41-.84 2.82-2H19c.55 0 1-.45 1-1s-.45-1-1-1zm-11 2c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm10 0c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zM4 8h10v6H4V8zm12 2h3v4h-3v-4z"/>
                                    </svg>
                                </div>
                                <!-- Accent line -->
                                <div class="w-6 h-[2px] bg-[var(--border-strong)] group-hover:w-12 group-hover:bg-[var(--accent-solid)] transition-all duration-300 rounded-full mb-2"></div>
                                <h4 class="font-body text-lg sm:text-xl font-semibold text-[var(--text)] leading-snug tracking-tight mb-2">
                                    Pesan Menu Favoritmu di GrabFood
                                </h4>
                                <p class="font-body text-xs text-[var(--text-muted)] leading-relaxed font-normal">
                                    {{ $brand['services_online_desc'] ?? 'Dapatkan menu Nucomu favoritmu melalui aplikasi GrabFood dengan proses yang praktis dan cepat.' }}
                                </p>
                            </div>

                            <!-- Tombol Pesan Sekarang -->
                            <div class="pt-4 mt-auto">
                                @if($orderModeGrabfood)
                                <a href="{{ $layananGrabfoodUrl }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="layanan-btn-action inline-flex items-center gap-2 bg-[var(--badge-bg)] hover:bg-[var(--accent-solid)] text-[var(--text)] hover:text-[var(--accent-solid-text)] border border-[var(--border)] hover:border-[var(--accent-solid)] font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full shadow-2xs hover:shadow-sm transition-all duration-200 active:scale-95 focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--bg-page)] cursor-pointer">
                                    <span>Pesan Sekarang</span>
                                    <svg class="w-3.5 h-3.5 text-current group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </a>
                                @else
                                <button type="button" disabled 
                                   class="inline-flex items-center gap-2 bg-[var(--surface-muted)] text-[var(--text-muted)] border border-[var(--border)] font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-full opacity-60 cursor-not-allowed">
                                    <span>Sedang Tutup</span>
                                </button>
                                @endif
                            </div>
                        </div>

                        <!-- Visual Kanan: Foto Arch/Dome Kopi Latte -->
                        <div class="w-[5.9375rem] h-[8.4375rem] sm:w-[6.875rem] sm:h-[9.6875rem] rounded-l-full overflow-hidden shrink-0 ring-1 ring-[var(--border)] ring-offset-2 ring-offset-[var(--surface-solid)] shadow-2xs group-hover:scale-105 group-hover:rotate-1 transition-all duration-500 self-center">
                            <img src="{{ asset('images/nucomu/latte_grabfood.jpg') }}" 
                                 alt="Kopi Latte Nucomu di GrabFood" 
                                 class="w-full h-full object-cover" 
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL DETAIL RESERVASI -->
            <div id="layanan-detail-panel" 
                 role="region" 
                 aria-labelledby="layanan-detail-title"
                 aria-hidden="true"
                 class="layanan-detail-wrapper hidden col-span-1 md:col-span-2 lg:col-span-3 order-2 lg:order-4 transition-all duration-400 ease-out overflow-hidden">
                
                <div id="layanan-detail-card" 
                     class="relative bg-[var(--surface-solid)] bg-[image:var(--glow)] rounded-[20px] p-6 sm:p-7 lg:p-7 border border-[var(--border)] shadow-[var(--shadow)]">
                    
                    <!-- Notch Penunjuk ke Kartu 1 -->
                    <div id="layanan-panel-notch" 
                         class="absolute -top-2.5 w-5 h-5 bg-[var(--surface-solid)] border-t border-l border-[var(--border)] transform rotate-45 -translate-x-1/2 z-10 transition-all duration-300" 
                         aria-hidden="true"></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6 lg:gap-5 xl:gap-7 items-start">
                        
                        <!-- KOLOM 1: JUDUL & AKSI FORM RESERVASI -->
                        <div class="lg:col-span-3 space-y-3.5 pr-0 lg:pr-3.5 xl:pr-5 lg:border-r lg:border-[var(--border-soft)] flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block mb-1.5">
                                    01 / RESERVASI
                                </span>
                                <h3 id="layanan-detail-title" class="font-body text-xl sm:text-[22px] font-semibold text-[var(--text)] leading-snug tracking-tight">
                                    Reservasi Meja &amp; Acara Privat
                                </h3>
                                <p class="font-body text-xs text-[var(--text-muted)] leading-relaxed font-normal mt-2">
                                    Pesan meja khusus untuk kebutuhan kerja tim, ulang tahun, gathering, atau momen intim bersama pasangan agar kepastian tempat terjaga tanpa perlu khawatir kehabisan area favorit.
                                </p>
                            </div>

                            <div class="pt-1">
                                <button type="button" 
                                        id="btn-layanan-open-reservation"
                                        onclick="openReservationWithCurrentCategory()" 
                                        class="w-full min-h-[2.625rem] inline-flex items-center justify-center gap-2 bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-full shadow-md hover:shadow-lg transition-all duration-200 active:scale-95 focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--surface-solid)]">
                                    <span>Buka Form Reservasi Meja</span>
                                    <svg class="w-4 h-4 text-current" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                    </svg>
                                </button>
                                <span class="text-[10.5px] text-[var(--text-muted)] font-medium font-body flex items-center justify-center gap-1.5 mt-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]" aria-hidden="true"></span>
                                    <span>Konfirmasi cepat via WhatsApp</span>
                                </span>
                            </div>
                        </div>

                        <!-- KOLOM 2: PILIHAN KATEGORI ACARA & CHECKLIST -->
                        @php
                            $layananEventBundle = isset($reservationEventCategories)
                                ? ['categories' => $reservationEventCategories, 'packages' => $reservationEventPackages ?? collect()]
                                : \App\Models\ReservationEventPackage::loadPublicBundle();
                            $layananEventCategories = $layananEventBundle['categories'] ?? collect();
                            $layananAllPackages = $layananEventBundle['packages'] ?? collect();
                            $layananPkgList = $layananAllPackages->map(fn ($p) => $p->name . ' (' . $p->display_price . ')')->values();
                        @endphp
                        <div class="lg:col-span-3 space-y-3 pt-6 md:pt-0 px-0 md:px-4 lg:px-3.5 xl:px-5 lg:border-r lg:border-[var(--border-soft)]">
                            <div>
                                <span class="text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block mb-2">
                                    PILIHAN KATEGORI ACARA
                                </span>

                                @if($layananEventCategories->isNotEmpty())
                                    <div class="grid grid-cols-2 gap-1.5 sm:gap-2 mb-2.5" role="tablist" aria-label="Pilihan Kategori Acara">
                                        @foreach($layananEventCategories as $cat)
                                            @php
                                                $catSlug = $cat->slug;
                                                $isFirstCat = $loop->first;
                                            @endphp
                                            <button type="button"
                                                    id="layanan-chip-{{ $catSlug }}"
                                                    data-layanan-cat="{{ $catSlug }}"
                                                    data-layanan-name="{{ $cat->name }}"
                                                    role="tab"
                                                    aria-selected="{{ $isFirstCat ? 'true' : 'false' }}"
                                                    aria-controls="layanan-desc-{{ $catSlug }}"
                                                    onclick="selectLayananCategoryChip('{{ $catSlug }}')"
                                                    class="layanan-chip w-full min-h-[2.25rem] sm:min-h-[2.375rem] px-1 sm:px-2 py-1.5 sm:py-2 rounded-full text-[9.5px] sm:text-[11px] xl:text-xs font-semibold tracking-tight sm:tracking-normal uppercase transition-all duration-200 {{ $isFirstCat ? 'bg-[var(--accent-solid)] text-[var(--accent-solid-text)] shadow-xs' : 'bg-[var(--badge-bg)] border border-[var(--border)] text-[var(--text-muted)] hover:border-[var(--card-hover-border)] hover:text-[var(--text)]' }} focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--surface-solid)] inline-flex items-center justify-center text-center whitespace-nowrap">
                                                Paket {{ $cat->name }}
                                            </button>
                                        @endforeach
                                    </div>

                                    <div class="rounded-xl bg-[var(--badge-bg)] border border-[var(--border-soft)] p-2.5 sm:p-3 transition-all duration-300 mb-2.5">
                                        @foreach($layananEventCategories as $cat)
                                            @php
                                                $catSlug = $cat->slug;
                                                $isFirstCat = $loop->first;
                                            @endphp
                                            <div id="layanan-desc-{{ $catSlug }}"
                                                 data-layanan-desc="{{ $catSlug }}"
                                                 class="layanan-cat-desc transition-opacity duration-300 {{ $isFirstCat ? '' : 'hidden opacity-0' }}">
                                                <p class="text-[11px] sm:text-xs text-[var(--text-secondary)] font-body leading-snug">
                                                    {{ $cat->description ?: ($cat->subtitle ?: $cat->title) }}
                                                </p>
                                            </div>
                                        @endforeach
                                        @if($layananPkgList->isNotEmpty())
                                            <span class="block text-[10px] text-[var(--text-muted)] font-body mt-1.5">
                                                Rincian dan pilihan {{ $layananPkgList->implode(', ') }} dapat dipilih langsung di formulir reservasi.
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <ul class="space-y-2 text-[11px] sm:text-xs text-[var(--text-secondary)] font-body" aria-label="Keunggulan Reservasi">
                                    <li class="flex items-center gap-2">
                                        <span class="w-4 h-4 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] flex items-center justify-center text-[var(--text)] shrink-0" aria-hidden="true">
                                            <svg class="w-2.5 h-2.5 text-current" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                        </span>
                                        <span>Bebas pilih area Indoor AC sejuk atau Outdoor Garden asri</span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="w-4 h-4 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] flex items-center justify-center text-[var(--text)] shrink-0" aria-hidden="true">
                                            <svg class="w-2.5 h-2.5 text-current" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                        </span>
                                        <span>Dukungan penataan meja, bunga, &amp; ucapan personal khusus</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- KOLOM 3: CARA RESERVASI -->
                        <div class="lg:col-span-3 space-y-3 pt-6 md:pt-0 px-0 md:px-4 lg:px-3.5 xl:px-5 lg:border-r lg:border-[var(--border-soft)]">
                            <div>
                                <span class="text-[10px] sm:text-[10.5px] font-semibold text-[var(--text-muted)] uppercase tracking-[0.16em] font-body block mb-2.5">
                                    CARA RESERVASI
                                </span>
                                
                                <div class="relative pl-6 space-y-3">
                                    <div class="absolute left-2.5 top-2.5 bottom-2.5 w-[1px] bg-[var(--border)]" aria-hidden="true"></div>

                                    <div class="relative flex items-start gap-2.5">
                                        <span class="absolute -left-6 top-0.5 w-5 h-5 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-[10px] font-bold flex items-center justify-center shrink-0 font-body z-10 shadow-2xs">
                                            1
                                        </span>
                                        <div>
                                            <h4 class="text-xs font-semibold text-[var(--text)] font-body">Pilih Paket</h4>
                                            <p class="text-[10.5px] text-[var(--text-muted)] font-body leading-snug mt-0.5">
                                                Tentukan kebutuhan momen Bridal, Birthday, atau Meja Reguler.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="relative flex items-start gap-2.5">
                                        <span class="absolute -left-6 top-0.5 w-5 h-5 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-[10px] font-bold flex items-center justify-center shrink-0 font-body z-10 shadow-2xs">
                                            2
                                        </span>
                                        <div>
                                            <h4 class="text-xs font-semibold text-[var(--text)] font-body">Isi Formulir</h4>
                                            <p class="text-[10.5px] text-[var(--text-muted)] font-body leading-snug mt-0.5">
                                                Lengkapi data nama, WhatsApp, tanggal, jam, &amp; jumlah tamu.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="relative flex items-start gap-2.5">
                                        <span class="absolute -left-6 top-0.5 w-5 h-5 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-[10px] font-bold flex items-center justify-center shrink-0 font-body z-10 shadow-2xs">
                                            3
                                        </span>
                                        <div>
                                            <h4 class="text-xs font-semibold text-[var(--text)] font-body">Konfirmasi WhatsApp</h4>
                                            <p class="text-[10.5px] text-[var(--text-muted)] font-body leading-snug mt-0.5">
                                                Rincian terkirim ke WhatsApp resmi Nucomu untuk finalisasi meja.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- KOLOM 4: FOTO MEJA CAFE NUCOMU -->
                        <div class="lg:col-span-3 pt-6 md:pt-0 w-full flex items-center justify-center self-center">
                            <div class="relative w-full aspect-square max-w-[13.75rem] sm:max-w-[17.5rem] lg:max-w-none rounded-[1.375rem] overflow-hidden border border-[var(--border)] shadow-xs group select-none bg-[var(--media-bg)]">
                                
                                <img id="layanan-photo-img"
                                     src="{{ asset('images/nucomu/nucomu_story_4.png') }}" 
                                     alt="Area Meja Indoor & Sudut Nucomu Cafe" 
                                     class="w-full h-full object-cover select-none pointer-events-none" 
                                     loading="lazy">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-black/20 pointer-events-none" aria-hidden="true"></div>

                                <div class="absolute top-2.5 sm:top-3 left-2.5 sm:left-3 z-10 bg-[var(--glass-surface-bg)] backdrop-blur-xs rounded-xl sm:rounded-2xl p-1.5 sm:p-2 border border-[var(--border)] shadow-sm flex flex-col items-center justify-center pointer-events-none" aria-hidden="true">
                                    <img src="{{ asset('images/nucomu/nucomu_logo_icon.png') }}" alt="Nucomu Logo" class="w-4 h-4 sm:w-5 sm:h-5 object-contain dark:brightness-0 dark:invert">
                                    <span class="text-[7.5px] sm:text-[8px] font-black text-[var(--text)] tracking-[0.16em] uppercase mt-0.5 font-body leading-none">NUCOMU</span>
                                </div>

                                <button type="button"
                                        id="btn-layanan-photo-prev"
                                        onclick="event.stopPropagation(); prevLayananPhoto()"
                                        aria-label="Foto Sebelumnya"
                                        title="Foto Sebelumnya"
                                        class="absolute left-2.5 sm:left-3 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-8.5 sm:h-8.5 rounded-full bg-black/55 hover:bg-black/85 text-white flex items-center justify-center backdrop-blur-xs transition-all duration-200 cursor-pointer shadow-md active:scale-90 focus:outline-none focus:ring-2 focus:ring-white">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                                    </svg>
                                </button>

                                <button type="button"
                                        id="btn-layanan-photo-next"
                                        onclick="event.stopPropagation(); nextLayananPhoto()"
                                        aria-label="Foto Berikutnya"
                                        title="Foto Berikutnya"
                                        class="absolute right-2.5 sm:right-3 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-8.5 sm:h-8.5 rounded-full bg-black/55 hover:bg-black/85 text-white flex items-center justify-center backdrop-blur-xs transition-all duration-200 cursor-pointer shadow-md active:scale-90 focus:outline-none focus:ring-2 focus:ring-white">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                    </svg>
                                </button>

                                <div onclick="toggleLayananPhotoArea()"
                                     class="group/pill absolute bottom-2.5 sm:bottom-3 left-2.5 sm:left-3 right-2.5 sm:right-3 z-20 bg-[var(--glass-surface-bg)] backdrop-blur-xs rounded-[14px] p-2 sm:p-2.5 shadow-md border border-[var(--border)] flex items-center justify-between gap-2 cursor-pointer transition-all duration-200"
                                     role="button"
                                     tabindex="0"
                                     aria-label="Ganti ke Area Outdoor"
                                     onkeydown="if(event.key==='Enter'||event.key===' ') { event.preventDefault(); toggleLayananPhotoArea(); }">
                                    
                                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                                        <div class="w-7 h-7 sm:w-7.5 sm:h-7.5 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] flex items-center justify-center shrink-0 shadow-2xs group-hover/pill:scale-105 transition-transform" aria-hidden="true">
                                            <svg class="w-3.5 h-3.5 text-current" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8h13a3 3 0 013 3v2a3 3 0 01-3 3H3m0-8v8m0-8h-1a1 1 0 00-1 1v6a1 1 0 001 1h1m0 0v2a1 1 0 001 1h11a1 1 0 001-1v-2M6 4v2m4-2v2m4-2v2"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5">
                                                <h5 id="layanan-photo-title" class="text-xs sm:text-[12.5px] font-bold text-[var(--text)] font-body leading-tight truncate">
                                                    Area Indoor
                                                </h5>
                                                <span id="layanan-photo-counter" class="text-[9.5px] text-[var(--text-muted)] font-semibold font-body">1/3</span>
                                            </div>
                                            <p id="layanan-photo-subtitle" class="text-[10px] text-[var(--text-muted)] font-body leading-tight truncate">
                                                Bebas pilih area Indoor AC sejuk
                                            </p>
                                        </div>
                                    </div>

                                    <button type="button" 
                                            id="btn-toggle-layanan-area"
                                            onclick="event.stopPropagation(); toggleLayananPhotoArea()"
                                            title="Ganti ke Area Outdoor"
                                            aria-label="Ganti ke Area Outdoor"
                                            class="w-7 h-7 sm:w-7.5 sm:h-7.5 rounded-full bg-[var(--badge-bg)] group-hover/pill:bg-[var(--accent-solid)] text-[var(--text)] group-hover/pill:text-[var(--accent-solid-text)] border border-[var(--border)] group-hover/pill:border-[var(--accent-solid)] flex items-center justify-center shrink-0 transition-all duration-200 cursor-pointer shadow-2xs active:scale-90 focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)]">
                                        <svg id="icon-toggle-layanan-area" class="w-3.5 h-3.5 transition-transform duration-200 group-hover/pill:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Data Foto Asli Nucomu untuk Galeri Area Indoor & Outdoor (Sinkron Database Fasilitas) -->
    @php
        $defaultLayananIndoor = [
            [
                'src' => asset('images/nucomu/nucomu_story_4.png'),
                'alt' => 'Area Meja Indoor & Sudut Nucomu Cafe',
                'title' => 'Area Indoor',
                'subtitle' => 'Bebas pilih area Indoor AC sejuk',
            ],
            [
                'src' => asset('images/nucomu/nucomu_story_2.png'),
                'alt' => 'Indoor Lounge & Meja Kerja Nucomu Cafe',
                'title' => 'Area Indoor',
                'subtitle' => 'Bebas pilih area Indoor AC sejuk',
            ],
            [
                'src' => asset('images/nucomu/nucomu_story_1.png'),
                'alt' => 'Espresso Bar & Counter Seduh Nucomu Cafe',
                'title' => 'Area Indoor',
                'subtitle' => 'Bebas pilih area Indoor AC sejuk',
            ],
        ];
        $defaultLayananOutdoor = [
            [
                'src' => asset('images/nucomu/nucomu_outdoor_2.png'),
                'alt' => 'Outdoor Garden Terrace Nucomu Cafe',
                'title' => 'Area Outdoor',
                'subtitle' => 'Bebas pilih area Outdoor Garden asri',
            ],
            [
                'src' => asset('images/nucomu/nucomu_outdoor_3.png'),
                'alt' => 'Outdoor Reserved Table Nucomu Cafe',
                'title' => 'Area Outdoor',
                'subtitle' => 'Bebas pilih area Outdoor Garden asri',
            ],
            [
                'src' => asset('images/nucomu/Beranda Kafe Nucomu yang Hangat.png'),
                'alt' => 'Teras Depan Kafe Nucomu',
                'title' => 'Area Outdoor',
                'subtitle' => 'Bebas pilih area Outdoor Garden asri',
            ],
        ];

        $layananIndoorPhotos = $defaultLayananIndoor;
        $layananOutdoorPhotos = $defaultLayananOutdoor;

        if (isset($dbFacilities) && $dbFacilities->isNotEmpty()) {
            $indoorFacility = $dbFacilities->first(fn ($f) => strtolower((string) ($f->slug ?? $f->tab_name ?? '')) === 'indoor');
            if ($indoorFacility && ! empty($indoorFacility->formatted_photos)) {
                $layananIndoorPhotos = array_map(static fn (array $p): array => [
                    'src' => $p['src'],
                    'alt' => $p['alt'],
                    'title' => $indoorFacility->title ?: 'Area Indoor',
                    'subtitle' => $p['caption'] ?: 'Bebas pilih area Indoor AC sejuk',
                ], $indoorFacility->formatted_photos);
            }

            $outdoorFacility = $dbFacilities->first(fn ($f) => strtolower((string) ($f->slug ?? $f->tab_name ?? '')) === 'outdoor');
            if ($outdoorFacility && ! empty($outdoorFacility->formatted_photos)) {
                $layananOutdoorPhotos = array_map(static fn (array $p): array => [
                    'src' => $p['src'],
                    'alt' => $p['alt'],
                    'title' => $outdoorFacility->title ?: 'Area Outdoor',
                    'subtitle' => $p['caption'] ?: 'Bebas pilih area Outdoor Garden asri',
                ], $outdoorFacility->formatted_photos);
            }
        }
    @endphp
    <script>
        window.NUCOMU_LAYANAN_PHOTOS = @json([
            'indoor' => $layananIndoorPhotos,
            'outdoor' => $layananOutdoorPhotos,
        ]);
    </script>

    <!-- Interactive Card Click Ripple & Tactile Feedback Animation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.layanan-interactive-card');
            
            function triggerCardRipple(e, card) {
                const rect = card.getBoundingClientRect();
                const x = (e && typeof e.clientX === 'number' && e.clientX > 0) ? (e.clientX - rect.left) : (rect.width / 2);
                const y = (e && typeof e.clientY === 'number' && e.clientY > 0) ? (e.clientY - rect.top) : (rect.height / 2);
                const size = Math.max(rect.width, rect.height) * 2.2;
                
                const ripple = document.createElement('span');
                ripple.className = 'layanan-card-ripple';
                ripple.style.width = size + 'px';
                ripple.style.height = size + 'px';
                ripple.style.left = (x - size / 2) + 'px';
                ripple.style.top = (y - size / 2) + 'px';
                
                card.appendChild(ripple);
                card.classList.add('is-clicked');
                
                setTimeout(function() {
                    if (ripple.parentNode) {
                        ripple.remove();
                    }
                    card.classList.remove('is-clicked');
                }, 650);
            }

            cards.forEach(function(card) {
                card.addEventListener('click', function(e) {
                    const isInsideAction = e.target.closest('button, a, input, select, textarea');
                    triggerCardRipple(e, this);
                    
                    if (isInsideAction) return;
                    
                    // Card-level primary actions when clicking the card itself
                    if (this.id === 'layanan-card-reservasi') {
                        if (typeof window.toggleLayananDetailPanel === 'function') {
                            window.toggleLayananDetailPanel();
                        }
                    } else if (this.classList.contains('layanan-anim-card-2') || this.classList.contains('layanan-anim-card-3')) {
                        var link = this.querySelector('a');
                        if (link && link.href) {
                            window.open(link.href, link.target || '_blank', 'noopener,noreferrer');
                        }
                    }
                });

                // Keyboard accessible (Enter or Space)
                card.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        if (e.target.closest('button, a, input, select, textarea')) return;
                        e.preventDefault();
                        this.click();
                    }
                });
            });

            // Tactile Button Ripple & Press Animation on all 3 action buttons
            const actionBtns = document.querySelectorAll('.layanan-btn-action');
            actionBtns.forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    const rect = btn.getBoundingClientRect();
                    const x = (e && typeof e.clientX === 'number' && e.clientX > 0) ? (e.clientX - rect.left) : (rect.width / 2);
                    const y = (e && typeof e.clientY === 'number' && e.clientY > 0) ? (e.clientY - rect.top) : (rect.height / 2);
                    const size = Math.max(rect.width, rect.height) * 2.2;
                    
                    const ripple = document.createElement('span');
                    ripple.className = 'btn-action-ripple';
                    ripple.style.width = size + 'px';
                    ripple.style.height = size + 'px';
                    ripple.style.left = (x - size / 2) + 'px';
                    ripple.style.top = (y - size / 2) + 'px';
                    
                    btn.appendChild(ripple);
                    setTimeout(function() {
                        if (ripple.parentNode) {
                            ripple.remove();
                        }
                    }, 550);
                });
            });
        });
    </script>
</section>
