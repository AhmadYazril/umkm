@php
    $catalogJsMap = $catalogItems->mapWithKeys(fn ($item) => [
        (string) $item['id'] => [
            'id' => (int) $item['id'],
            'name' => (string) $item['name'],
            'price' => (int) $item['price'],
            'image' => (string) $item['image'],
            'group_key' => (string) $item['group_key'],
            'group_label' => (string) $item['group_label'],
            'sub_category' => (string) $item['sub_category'],
            'stock' => max(0, (int) $item['stock']),
            'is_available' => (bool) $item['is_available'] && (int) $item['stock'] > 0,
            'options' => $item['options'] ?? [],
        ],
    ])->all();

    $categoryPills = collect([
        ['key' => 'semua', 'label' => 'Semua'],
    ])->merge(
        $groupedCategories->map(fn ($cat) => [
            'key' => (string) $cat['key'],
            'label' => (string) $cat['label'],
        ])
    )->values();

    $newOrdersCount = $newOrdersCount ?? $recentOrders->filter(fn ($o) => $o->status === 'pending' && ($o->created_at?->isToday() ?? false))->count();
    $stockAmanCount = $catalogItems->filter(fn ($i) => (bool) $i['is_available'] && (int) $i['stock'] > 5)->count();
    $stockHampirCount = $catalogItems->filter(fn ($i) => (bool) $i['is_available'] && (int) $i['stock'] > 0 && (int) $i['stock'] <= 5)->count();
    $stockHabisCount = $catalogItems->filter(fn ($i) => ! (bool) $i['is_available'] || (int) $i['stock'] <= 0)->count();

    $receiptBrand = \App\Http\Controllers\NucomuController::resolveBrandSettings();
    $receiptContact = \App\Http\Controllers\NucomuController::getContactSettings();
    $receiptCafeName = $receiptBrand['name'] ?? config('nucomu.brand.name', 'Nucomu Cafe');
    $receiptAddress = $receiptContact['address'] ?? config('nucomu.contact.address', '');
    $receiptPhone = $receiptContact['whatsapp_display'] ?? ($settings['phone'] ?? '');
    $kasirAuthUser = \Illuminate\Support\Facades\Auth::guard(\App\Http\Controllers\KasirController::KASIR_GUARD)->user();
    if (! ($kasirAuthUser instanceof \App\Models\User && $kasirAuthUser->isKasir())) {
        $webAuthUser = Auth::user();
        $kasirAuthUser = ($webAuthUser instanceof \App\Models\User && $webAuthUser->isKasir()) ? $webAuthUser : null;
    }
    $cashierName = $kasirAuthUser?->name ?? 'Kasir Nucomu';

    $cafeOperatingStatus = $cafeOperatingStatus ?? [
        'phase' => 'open',
        'is_open' => true,
        'is_grace_period' => false,
        'is_fully_closed' => false,
        'can_transact' => true,
        'can_update_order_status' => true,
        'grace_minutes' => 10,
        'close_time' => '21:00',
        'grace_end_time' => '21:10',
        'next_open_label' => 'buka besok 11:00 WIB',
        'status_message' => 'Kafe sedang buka',
        'current_time_wib' => '--:--:--',
    ];
    $cafeInitPhase = (string) ($cafeOperatingStatus['phase'] ?? 'open');
    $cafeInitIsOpen = (bool) ($cafeOperatingStatus['is_open'] ?? true);
    $cafeInitIsGrace = (bool) ($cafeOperatingStatus['is_grace_period'] ?? false);
    $cafeInitCanTransact = (bool) ($cafeOperatingStatus['can_transact'] ?? true);
    $cafeInitCanUpdateOrder = (bool) ($cafeOperatingStatus['can_update_order_status'] ?? true);
    $cafeInitShowBanner = ! $cafeInitIsOpen || (($cafeOperatingStatus['seconds_until_close'] ?? 9999) <= 900);
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NUCOMU KASIR — Nucomu Cafe</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Pemindai Barcode & QR Kamera --}}
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script src="{{ asset('js/nucomu-barcode.js') }}"></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'canvas': '#F5F7F6',
                        'surface': '#FFFFFF',
                        'ink': '#16251D',
                        'sub': '#5C7266',
                        'muted': '#7B8F84',
                        'line': '#E5ECE8',
                        'forest': '#1F6B4A',
                        'forest-dark': '#17543A',
                        'forest-soft': '#E7F3ED',
                        'danger': '#DC2626',
                        'danger-soft': '#FEE2E2',
                        'warning': '#D97706',
                        'warning-soft': '#FEF3C7',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --receipt-width: 58mm;
        }

        #receiptPrintArea {
            display: none;
        }

        @media print {
            @page {
                size: var(--receipt-width, 58mm) auto;
                margin: 0;
            }

            html, body {
                width: var(--receipt-width, 58mm) !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #000 !important;
            }

            body > *:not(#receiptPrintArea) {
                display: none !important;
            }

            #receiptPrintArea {
                display: block !important;
                position: absolute !important;
                left: 0 !important;
                top: 0 !important;
                width: var(--receipt-width, 58mm) !important;
                padding: 3mm !important;
                margin: 0 !important;
                box-sizing: border-box !important;
                font-family: 'Courier New', Courier, monospace, sans-serif !important;
                font-size: 11px !important;
                line-height: 1.35 !important;
                color: #000 !important;
                background: #fff !important;
            }

            .receipt-item-row {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }
        }

        html {
            font-size: 16px;
            overflow-x: clip;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            overflow-x: clip;
            background-color: #F6F7F5;
            color: #1B1F1D;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            font-variant-numeric: lining-nums tabular-nums;
            -webkit-font-smoothing: antialiased;
        }

        .min-h-dvh {
            min-height: 100vh;
            min-height: 100dvh;
        }

        .tabular-nums {
            font-variant-numeric: lining-nums tabular-nums;
        }

        .fa, .fas, .far, .fa-solid, .fa-regular {
            font-family: "Font Awesome 6 Free" !important;
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CFD6D0; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #1F6B4A; }

        button:focus-visible,
        a:focus-visible,
        input:focus-visible,
        select:focus-visible {
            outline: 2px solid #1F6B4A;
            outline-offset: 2px;
        }

        /* Safe-area bottom bar padding on mobile */
        .kasir-safe-bottom {
            padding-bottom: calc(12px + env(safe-area-inset-bottom, 0px));
        }

        .kasir-sheet-safe-bottom {
            padding-bottom: calc(16px + env(safe-area-inset-bottom, 0px));
        }

        /* Html5Qrcode video fill clean inside viewfinder */
        #kasirBarcodeReader video {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
        }

        #kasirBarcodeReader > div,
        #kasirBarcodeReader__dashboard,
        #kasirBarcodeReader__scan_region > img {
            border: none !important;
        }

        /* Tablet landscape QRIS layout: QRIS di kiri, nominal di kanan */
        @media (min-width: 640px) and (orientation: landscape) {
            .qris-landscape-grid {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                align-items: center;
                gap: 1.25rem;
                text-align: left;
            }
        }

        @keyframes sheetUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-sheet-up {
            animation: sheetUp 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.97); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-modal-pop {
            animation: modalPop 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes orderHighlightPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(31, 107, 74, 0); }
            50% { box-shadow: 0 0 0 4px rgba(31, 107, 74, 0.35); }
        }
        .order-new-pulse {
            animation: orderHighlightPulse 2s ease-in-out 3;
        }

        /* Umpan balik halus di tempat kejadian (Batch Redesain) */
        @keyframes badgeBounce {
            0% { transform: scale(1); }
            50% { transform: scale(1.25); }
            100% { transform: scale(1); }
        }
        .badge-bounce {
            animation: badgeBounce 200ms ease-out !important;
        }

        @keyframes cartRowHighlight {
            0% { background-color: #E3F4EA; border-color: #A3D9BE; }
            70% { background-color: #E3F4EA; border-color: #A3D9BE; }
            100% { background-color: rgba(245, 247, 246, 0.7); border-color: #E5ECE8; }
        }
        .cart-row-highlight {
            animation: cartRowHighlight 600ms ease-out !important;
        }

        @keyframes totalFlashGreen {
            0% { color: #1F6B4A; }
            50% { color: #1F6B4A; }
            100% { color: #1B1F1D; }
        }
        .total-flash {
            animation: totalFlashGreen 400ms ease-out !important;
        }

        @keyframes bottomBarBounce {
            0% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
            100% { transform: translateY(0); }
        }
        .bottom-bar-bounce {
            animation: bottomBarBounce 250ms ease-out !important;
        }

        /* Mode Aksesibilitas Prefers Reduced Motion (Batch C: Mematikan animasi & transisi) */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.001ms !important;
                scroll-behavior: auto !important;
            }

            .animate-pulse,
            .animate-spin,
            .animate-sheet-up,
            .animate-modal-pop,
            .order-new-pulse,
            .badge-bounce,
            .bottom-bar-bounce {
                animation: none !important;
            }

            .cart-row-highlight {
                animation: none !important;
                background-color: #E3F4EA !important;
                transition: background-color 600ms ease !important;
            }

            .total-flash {
                animation: none !important;
                color: #1F6B4A !important;
                transition: color 400ms ease !important;
            }
        }

        @media (min-width: 768px) {
            .kasir-transaksi-layout {
                height: calc(100dvh - 64px - var(--kasir-operating-banner-h, 0px));
            }
        }
    </style>
</head>
<body class="min-h-dvh bg-canvas text-ink antialiased flex flex-col">
    {{-- Elemen Struk Tersembunyi untuk Pencetakan (window.print) --}}
    <div id="receiptPrintArea" aria-hidden="true"></div>

    {{-- =========================================================================
         BANNER KONEKSI (Sticky di paling atas, offline merah / online hijau auto-dismiss)
         ========================================================================= --}}
    <div
        id="kasirNetworkBanner"
        class="hidden w-full px-4 py-2 text-center text-xs sm:text-sm font-bold transition-all sticky top-0 z-40 shadow-xs"
        role="alert"
        aria-live="assertive"
    >
        <span id="kasirNetworkBannerContent" class="inline-flex items-center justify-center gap-2"></span>
    </div>

    {{-- =========================================================================
         HEADER KASIR (Sticky di atas, tanpa hamburger/sidebar, 3 tab selalu terlihat)
         ========================================================================= --}}
    <header class="sticky top-0 z-30 bg-white border-b border-line shadow-xs">
        <div class="w-full px-2.5 sm:px-4 lg:px-6 h-14 sm:h-16 flex items-center justify-between gap-1.5 sm:gap-3">

            {{-- Brand Logo --}}
            <div class="flex items-center gap-2 shrink-0">
                <span class="w-9 h-9 rounded-xl bg-forest text-white flex items-center justify-center font-extrabold text-sm sm:text-base shadow-xs shrink-0">
                    N
                </span>
                <span class="hidden md:inline text-sm lg:text-base font-extrabold tracking-tight text-ink whitespace-nowrap">
                    NUCOMU KASIR
                </span>
            </div>

            {{-- Segmented Tab Navigation: Transaksi | Stok Makanan | Pesanan | Riwayat & Rekap --}}
            <nav aria-label="Menu Utama Kasir" class="inline-flex p-0.5 sm:p-1 bg-canvas rounded-xl border border-line max-w-full overflow-x-auto no-scrollbar">
                <button
                    type="button"
                    id="kasirTabBtn-transaksi"
                    onclick="switchKasirTab('transaksi')"
                    aria-current="{{ $activeTab === 'transaksi' ? 'page' : 'false' }}"
                    class="kasir-nav-tab h-8 sm:h-9 px-2 sm:px-3.5 rounded-lg text-xs sm:text-sm font-bold flex items-center justify-center gap-1 cursor-pointer transition-all whitespace-nowrap {{ $activeTab === 'transaksi' ? 'bg-forest text-white shadow-xs' : 'text-sub hover:text-ink' }}"
                >
                    <span>Transaksi</span>
                </button>

                <button
                    type="button"
                    id="kasirTabBtn-stok"
                    onclick="switchKasirTab('stok')"
                    aria-current="{{ $activeTab === 'stok' ? 'page' : 'false' }}"
                    class="kasir-nav-tab h-8 sm:h-9 px-2 sm:px-3.5 rounded-lg text-xs sm:text-sm font-bold flex items-center justify-center gap-1 cursor-pointer transition-all whitespace-nowrap {{ $activeTab === 'stok' ? 'bg-forest text-white shadow-xs' : 'text-sub hover:text-ink' }}"
                >
                    <span>Stok<span class="hidden sm:inline"> Makanan</span></span>
                </button>

                <button
                    type="button"
                    id="kasirTabBtn-pesanan"
                    onclick="switchKasirTab('pesanan')"
                    aria-current="{{ $activeTab === 'pesanan' ? 'page' : 'false' }}"
                    class="kasir-nav-tab h-8 sm:h-9 px-2 sm:px-3.5 rounded-lg text-xs sm:text-sm font-bold flex items-center justify-center gap-1 cursor-pointer transition-all whitespace-nowrap {{ $activeTab === 'pesanan' ? 'bg-forest text-white shadow-xs' : 'text-sub hover:text-ink' }}"
                >
                    <span>Pesanan</span>
                    <span
                        id="headerNewOrdersBadge"
                        class="{{ $newOrdersCount > 0 ? 'inline-flex' : 'hidden' }} min-w-[18px] h-[18px] px-1 rounded-full text-[11px] font-bold items-center justify-center tabular-nums {{ $activeTab === 'pesanan' ? 'bg-white/25 text-white' : 'bg-forest text-white' }}"
                    >{{ $newOrdersCount }}</span>
                </button>

                <button
                    type="button"
                    id="kasirTabBtn-riwayat"
                    onclick="switchKasirTab('riwayat')"
                    aria-current="{{ $activeTab === 'riwayat' ? 'page' : 'false' }}"
                    class="kasir-nav-tab h-8 sm:h-9 px-2 sm:px-3.5 rounded-lg text-xs sm:text-sm font-bold flex items-center justify-center gap-1.5 cursor-pointer transition-all whitespace-nowrap {{ $activeTab === 'riwayat' ? 'bg-forest text-white shadow-xs' : 'text-sub hover:text-ink' }}"
                >
                    <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                    <span>Riwayat<span class="hidden sm:inline"> & Rekap</span></span>
                </button>
            </nav>

            {{-- Tombol Utilitas Seragam 40x40px, Jarak 8px (gap-2), Radius 12px (rounded-xl) --}}
            <div class="flex items-center gap-2 shrink-0">
                {{-- Pill Jam Operasional Real-Time WIB (Desktop >=1024px) --}}
                <div
                    id="kasirHeaderHoursPill"
                    class="hidden lg:inline-flex items-center gap-2 h-10 px-3 rounded-xl border text-xs font-bold shrink-0 tabular-nums transition-colors {{ $cafeInitIsOpen ? 'border-line bg-canvas text-ink' : ($cafeInitIsGrace ? 'border-warning/40 bg-warning-soft text-amber-950' : 'border-danger/30 bg-danger-soft text-danger') }}"
                    title="{{ $cafeOperatingStatus['status_message'] ?? 'Status operasional kafe real-time (WIB)' }}"
                >
                    <span id="kasirHeaderHoursDot" class="w-2 h-2 rounded-full shrink-0 {{ $cafeInitIsOpen ? 'bg-forest animate-pulse' : ($cafeInitIsGrace ? 'bg-warning animate-pulse' : 'bg-danger') }}"></span>
                    <span id="kasirHeaderClockText" class="tabular-nums">{{ $cafeOperatingStatus['current_time_wib'] ?? '--:--:--' }} WIB</span>
                    <span class="opacity-40">•</span>
                    <span id="kasirHeaderPhaseText" class="whitespace-nowrap">
                        @if($cafeInitIsOpen)
                            Tutup {{ $cafeOperatingStatus['close_time'] ?? '21:00' }}
                        @elseif($cafeInitIsGrace)
                            Toleransi s.d. {{ $cafeOperatingStatus['grace_end_time'] ?? '' }}
                        @else
                            Kafe Tutup
                        @endif
                    </span>
                </div>

                {{-- Bantuan 40x40px --}}
                <button
                    type="button"
                    id="btnKasirHelp"
                    onclick="openHelpModal(this)"
                    aria-label="Bantuan"
                    title="Bantuan panduan kasir"
                    class="hidden sm:flex w-10 h-10 min-w-[40px] min-h-[40px] rounded-xl border border-line bg-white hover:bg-canvas text-forest text-sm font-bold items-center justify-center cursor-pointer transition-colors shadow-xs"
                >
                    <i class="fa-solid fa-question text-base"></i>
                </button>

                <button
                    type="button"
                    id="btnKasirHelpMobile"
                    onclick="openHelpModal(this)"
                    aria-label="Bantuan"
                    title="Bantuan panduan kasir"
                    class="sm:hidden w-10 h-10 min-w-[40px] min-h-[40px] rounded-xl border border-line bg-white hover:bg-canvas text-forest text-sm font-bold flex items-center justify-center cursor-pointer transition-colors shadow-xs"
                >
                    <i class="fa-solid fa-question text-base"></i>
                </button>

                {{-- Suara 40x40px (Hanya Ikon, Tanpa Teks) --}}
                <button
                    type="button"
                    id="btnToggleKasirSound"
                    onclick="toggleKasirSound()"
                    aria-label="Suara notifikasi aktif"
                    title="Suara notifikasi aktif"
                    class="hidden sm:flex w-10 h-10 min-w-[40px] min-h-[40px] rounded-xl border border-line bg-white hover:bg-canvas text-forest text-sm font-bold items-center justify-center cursor-pointer transition-colors shadow-xs"
                >
                    <i id="kasirSoundIcon" class="fa-solid fa-volume-high text-base"></i>
                    <span class="sr-only" id="kasirSoundLabel">Suara Aktif</span>
                </button>

                <button
                    type="button"
                    id="btnToggleKasirSoundMobile"
                    onclick="toggleKasirSound()"
                    aria-label="Suara notifikasi aktif"
                    title="Suara notifikasi aktif"
                    class="sm:hidden w-10 h-10 min-w-[40px] min-h-[40px] rounded-xl border border-line bg-white hover:bg-canvas text-forest text-sm font-bold flex items-center justify-center cursor-pointer transition-colors shadow-xs"
                >
                    <i id="kasirSoundIconMobile" class="fa-solid fa-volume-high text-base"></i>
                </button>

                {{-- Keluar: Ikon + Teks di Desktop, Ikon Saja di HP (Tinggi sama 40px) --}}
                <form method="POST" action="{{ route('kasir.logout') }}" class="shrink-0 m-0">
                    @csrf
                    <button
                        type="submit"
                        title="Keluar dari akun kasir"
                        aria-label="Keluar"
                        class="h-10 min-h-[40px] w-10 sm:w-auto sm:px-3.5 rounded-xl border border-line bg-white hover:bg-danger-soft hover:border-danger/30 hover:text-danger text-sub text-xs sm:text-sm font-bold flex items-center justify-center gap-1.5 cursor-pointer transition-colors shadow-xs"
                    >
                        <i class="fa-solid fa-arrow-right-from-bracket text-xs sm:text-sm"></i>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>

        </div>
    </header>

    {{-- =========================================================================
         KONTEN UTAMA
         ========================================================================= --}}
    <main class="w-full flex-1 flex flex-col min-h-0">

        {{-- =====================================================================
             BANNER REAL-TIME JAM OPERASIONAL & MASA TOLERANSI 10 MENIT
             ===================================================================== --}}
        <div
            id="kasirOperatingBanner"
            role="status"
            aria-live="polite"
            class="{{ $cafeInitShowBanner ? 'flex' : 'hidden' }} w-full px-3 sm:px-6 py-2.5 border-b items-center justify-between gap-3 text-xs sm:text-sm font-bold shrink-0 {{ $cafeInitIsGrace ? 'bg-warning-soft border-warning/30 text-amber-950' : ($cafeInitIsOpen ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-danger text-white border-danger') }}"
        >
            <div class="flex items-center gap-2.5 min-w-0">
                <i id="kasirOperatingBannerIcon" class="fa-solid {{ $cafeInitIsGrace ? 'fa-hourglass-half text-warning' : ($cafeInitIsOpen ? 'fa-clock text-amber-600' : 'fa-store-slash text-white') }} text-sm sm:text-base shrink-0"></i>
                <div class="min-w-0">
                    <span id="kasirOperatingBannerText" class="leading-snug block">{{ $cafeOperatingStatus['status_message'] ?? '' }}</span>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span
                    id="kasirOperatingCountdownBadge"
                    class="{{ ($cafeInitIsGrace || ($cafeInitIsOpen && ($cafeOperatingStatus['seconds_until_close'] ?? 9999) <= 900)) ? 'inline-flex' : 'hidden' }} items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-extrabold tabular-nums {{ $cafeInitIsGrace ? 'bg-amber-950/10 text-amber-950' : 'bg-amber-900/10 text-amber-900' }}"
                >
                    <i class="fa-regular fa-clock text-[11px]"></i>
                    <span id="kasirOperatingCountdownText">--:--</span>
                </span>
                <button
                    type="button"
                    id="btnBannerGoToPesanan"
                    onclick="switchKasirTab('pesanan')"
                    class="{{ ($cafeInitIsGrace && $activeTab !== 'pesanan') ? 'inline-flex' : 'hidden' }} h-8 px-3 rounded-lg bg-amber-950 hover:bg-black text-white text-xs font-extrabold items-center gap-1.5 cursor-pointer transition-colors whitespace-nowrap"
                >
                    <span>Selesaikan Pesanan</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </button>
            </div>
        </div>

        {{-- =====================================================================
             TAB 1: MENU TRANSAKSI (POS Profesional setara Moka/Square/Toast)
             - Desktop: 2 kolom setinggi layar (h-[calc(100dvh-64px)]), independen scroll
             - HP: 1 kolom kompak dengan bottom bar & bottom sheet
             ===================================================================== --}}
        <section id="kasirPanel-transaksi" class="{{ $activeTab === 'transaksi' ? '' : 'hidden' }} w-full kasir-transaksi-layout md:overflow-hidden flex flex-col md:flex-row pb-28 md:pb-0">

            {{-- KOLOM KIRI (sekitar 64% di Desktop): Toolbar + Grid Menu --}}
            <div class="flex-1 min-w-0 flex flex-col h-full md:overflow-hidden bg-canvas">

                @if(!$orderModeDineIn && !$orderModeZendo)
                    <div class="p-4 m-3 sm:m-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm font-bold flex items-center gap-3 shadow-xs">
                        <i class="fa-solid fa-triangle-exclamation text-amber-600 text-lg shrink-0"></i>
                        <span>Belum ada metode transaksi aktif. Hubungi admin.</span>
                    </div>
                @endif

                {{-- Toolbar Atas Kasir: Segmented Control, Meja/Pelanggan, Pencarian, & Scan --}}
                <div class="shrink-0 bg-white border-b border-line px-3 py-3 sm:px-4 sm:py-3.5 lg:px-6 space-y-2.5 shadow-xs">

                    {{-- Baris 1: Segmented Control Jenis Transaksi & Parameter Meja/Zendo --}}
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
                        {{-- Segmented Control: Makan di Cafe | Zendo (44px) --}}
                        <div class="h-11 min-h-[44px] inline-flex p-1 bg-canvas rounded-xl border border-line shrink-0" role="radiogroup" aria-label="Pilih jenis transaksi">
                            <span class="sr-only">Pilih jenis transaksi</span>
                            <button
                                type="button"
                                id="txTypeCard-direct"
                                onclick="selectTransactionChannel('direct')"
                                role="radio"
                                aria-checked="true"
                                class="h-full px-3.5 sm:px-4 rounded-lg text-xs sm:text-sm font-bold inline-flex items-center gap-2 cursor-pointer transition-all bg-forest text-white shadow-xs"
                            >
                                <i class="fa-solid fa-mug-hot text-xs"></i>
                                <span>Makan di Cafe</span>
                                <span id="txCheck-direct" class="w-4 h-4 rounded-full bg-white/20 text-white flex items-center justify-center text-[10px]"><i class="fa-solid fa-check"></i></span>
                            </button>
                            <button
                                type="button"
                                id="txTypeCard-zendo"
                                onclick="selectTransactionChannel('zendo')"
                                role="radio"
                                aria-checked="false"
                                class="h-full px-3.5 sm:px-4 rounded-lg text-xs sm:text-sm font-bold inline-flex items-center gap-2 cursor-pointer transition-all text-sub hover:text-ink"
                            >
                                <i class="fa-solid fa-motorcycle text-xs"></i>
                                <span>Zendo</span>
                                <span class="hidden" aria-hidden="true" data-legacy-logo="{{ asset('images/logos/zendo-courier.png') }}"></span>
                                <span id="txCheck-zendo" class="hidden w-4 h-4 rounded-full bg-forest text-white items-center justify-center text-[10px]"><i class="fa-solid fa-check"></i></span>
                            </button>
                        </div>

                        {{-- Parameter Makan di Cafe: Layanan (Di Tempat | Bawa Pulang), Nomor Meja, & Nama Pelanggan --}}
                        <div id="channelBox-direct" class="flex items-center gap-2 w-full lg:w-auto flex-wrap sm:flex-nowrap">
                            <span class="sr-only">Pelanggan punya barcode?</span>

                            {{-- Segmented Layanan: Di Tempat | Bawa Pulang (tinggi 44px, teks 15px) --}}
                            <div id="serviceTypeSegmented" class="h-11 min-h-[44px] inline-flex p-1 bg-canvas rounded-xl border border-line shrink-0" role="radiogroup" aria-label="Pilih layanan">
                                <button
                                    type="button"
                                    id="serviceTypeBtn-dine_in"
                                    onclick="selectServiceType('dine_in')"
                                    role="radio"
                                    aria-checked="true"
                                    class="h-full px-3.5 rounded-lg text-[15px] font-bold inline-flex items-center justify-center cursor-pointer transition-all bg-forest text-white shadow-xs"
                                >
                                    Di Tempat
                                </button>
                                <button
                                    type="button"
                                    id="serviceTypeBtn-takeaway"
                                    onclick="selectServiceType('takeaway')"
                                    role="radio"
                                    aria-checked="false"
                                    class="h-full px-3.5 rounded-lg text-[15px] font-bold inline-flex items-center justify-center cursor-pointer transition-all text-sub hover:text-ink bg-transparent"
                                >
                                    Bawa Pulang
                                </button>
                            </div>

                            <select
                                id="kasirTableNo"
                                onchange="handleDraftMetaChange()"
                                aria-label="Nomor meja"
                                class="h-11 min-h-[44px] bg-canvas border border-line rounded-xl px-3 text-xs sm:text-sm font-semibold text-ink focus:outline-none focus:border-forest cursor-pointer shrink-0"
                            >
                                <option value="">Tanpa meja</option>
                                @foreach($tables as $tbl)
                                    <option value="{{ $tbl->number }}">Meja {{ $tbl->number }}</option>
                                @endforeach
                            </select>
                            <input
                                type="text"
                                id="kasirCustomerNameDirect"
                                oninput="handleDraftMetaChange()"
                                placeholder="Nama pelanggan (opsional)"
                                class="h-11 min-h-[44px] min-w-[200px] flex-1 lg:flex-initial lg:w-[250px] bg-canvas border border-line rounded-xl px-3.5 text-base text-ink placeholder-muted focus:outline-none focus:border-forest"
                            >
                        </div>

                        {{-- Banner Ringkas Zendo --}}
                        <div id="channelBox-zendo" class="hidden items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-forest-soft text-forest text-xs font-bold border border-forest/20">
                                <i class="fa-solid fa-motorcycle text-xs"></i>
                                <span>Kurir Zendo sudah datang? Pilih menu yang dipesan kurir</span>
                            </span>
                        </div>
                    </div>

                    {{-- Baris 2: Pencarian Menu & Tombol Scan Barcode --}}
                    <div class="flex items-center gap-2 sm:gap-2.5">
                        <div class="relative flex-1 min-w-0">
                            <i class="fa-solid fa-magnifying-glass text-muted text-xs sm:text-sm absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <input
                                type="search"
                                id="kasirMenuSearch"
                                oninput="filterMenuGrid()"
                                placeholder="Cari nama menu..."
                                class="w-full h-11 bg-canvas border border-line rounded-xl pl-10 pr-4 text-xs sm:text-sm text-ink placeholder-muted focus:outline-none focus:border-forest focus:bg-white transition-colors"
                            >
                        </div>
                        <button
                            type="button"
                            id="btnOpenBarcodeScanner"
                            onclick="openBarcodeScanner('order')"
                            title="Scan barcode pesanan pelanggan"
                            class="h-11 px-4 rounded-xl bg-forest hover:bg-forest-dark text-white text-xs sm:text-sm font-bold inline-flex items-center justify-center gap-2 cursor-pointer transition-colors shrink-0 shadow-xs active:scale-[0.98]"
                        >
                            <i class="fa-solid fa-barcode text-sm"></i>
                            <span class="hidden sm:inline">Scan Barcode</span>
                        </button>
                    </div>

                    {{-- Baris 3: Filter Kategori (Horizontal Chips) --}}
                    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pt-0.5" role="tablist" aria-label="Kategori Menu">
                        @foreach($categoryPills as $pillIndex => $pill)
                            <button
                                type="button"
                                role="tab"
                                data-cat-pill="{{ $pill['key'] }}"
                                onclick="selectMenuCategory('{{ $pill['key'] }}')"
                                class="kasir-cat-pill shrink-0 h-8 sm:h-9 px-3 sm:px-3.5 rounded-full text-xs sm:text-sm font-bold cursor-pointer transition-all {{ $pillIndex === 0 ? 'bg-forest text-white shadow-xs' : 'bg-canvas text-sub hover:text-ink hover:bg-line/40' }}"
                            >
                                {{ $pill['label'] }}
                            </button>
                        @endforeach
                    </div>

                    {{-- Banner Tipis Barcode Terbaca --}}
                    <div id="scannedBarcodeBanner" class="hidden rounded-xl border border-forest/30 bg-forest-soft px-3 py-2 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <i class="fa-solid fa-circle-check text-forest text-sm shrink-0"></i>
                            <span id="scannedBarcodeBannerText" class="text-xs sm:text-sm font-bold text-forest-dark truncate">
                                Barcode terbaca: pesanan sudah masuk keranjang
                            </span>
                        </div>
                        <button
                            type="button"
                            onclick="unlinkScannedOrder()"
                            class="h-7 px-2.5 rounded-lg bg-white border border-forest/20 text-xs font-bold text-forest hover:bg-forest hover:text-white cursor-pointer shrink-0 transition-colors"
                        >
                            Lepas
                        </button>
                    </div>

                </div>

                {{-- Area Menu Utama: Scrollable --}}
                <div class="flex-1 overflow-y-auto p-3 sm:p-4 lg:p-5 space-y-4">
                    <span class="sr-only">Ketuk menu untuk menambah</span>

                    {{-- Skeleton Loading Grid Menu --}}
                    <div id="kasirMenuSkeleton" class="hidden grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3" aria-hidden="true">
                        @for($sk = 0; $sk < 8; $sk++)
                            <div class="rounded-xl border border-line bg-white p-2.5 space-y-2 animate-pulse">
                                <div class="w-full aspect-[4/3] rounded-lg bg-canvas"></div>
                                <div class="h-3.5 bg-canvas rounded w-3/4"></div>
                                <div class="h-3.5 bg-canvas rounded w-1/2"></div>
                            </div>
                        @endfor
                    </div>

                    {{-- Grid Kartu Menu: 2 kolom (HP), 3 kolom (tablet), 4 kolom (>=1280px) --}}
                    <div id="kasirMenuGrid" class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-2.5 sm:gap-3 lg:gap-3.5">
                        @foreach($catalogItems as $menu)
                            @php
                                $stockVal = max(0, (int) $menu['stock']);
                                $isAvail = (bool) $menu['is_available'] && $stockVal > 0;
                                $hasOptions = ! empty($menu['options']);
                            @endphp
                            <button
                                type="button"
                                id="menuCard-{{ $menu['id'] }}"
                                data-menu-id="{{ $menu['id'] }}"
                                data-menu-group="{{ $menu['group_key'] }}"
                                data-menu-search="{{ strtolower($menu['name'] . ' ' . $menu['sub_category'] . ' ' . $menu['group_label']) }}"
                                onclick="handleTapMenuCard({{ (int) $menu['id'] }})"
                                class="kasir-menu-card group relative rounded-xl border p-2.5 text-left flex flex-col justify-between gap-2 transition-all cursor-pointer min-w-0 {{ $isAvail ? 'bg-white border-line hover:border-forest hover:shadow-sm active:scale-[0.98]' : 'bg-[#EEF1EE] border-line opacity-65 grayscale cursor-not-allowed' }}"
                            >
                                {{-- Lencana Jumlah di Keranjang --}}
                                <span
                                    id="menuCardQtyBadge-{{ $menu['id'] }}"
                                    class="hidden absolute top-2 right-2 z-10 min-w-[24px] h-[24px] px-1.5 rounded-full bg-forest text-white text-xs font-extrabold items-center justify-center shadow-xs tabular-nums"
                                >0</span>

                                {{-- Foto 4:3 dengan Placeholder Bersih --}}
                                <div class="w-full aspect-[4/3] rounded-lg overflow-hidden bg-[#E3F4EA] shrink-0 relative flex items-center justify-center border border-line">
                                    @if(!empty($menu['image']))
                                        <img
                                            src="{{ $menu['image'] }}"
                                            alt="{{ $menu['name'] }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover group-hover:scale-102 transition-transform duration-200"
                                            onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.classList.remove('hidden');"
                                        >
                                        <div class="hidden w-full h-full bg-[#E3F4EA] text-[#1F6B4A] font-extrabold text-2xl flex items-center justify-center select-none">
                                            {{ mb_strtoupper(mb_substr($menu['name'], 0, 1)) }}
                                        </div>
                                    @else
                                        <div class="w-full h-full bg-[#E3F4EA] text-[#1F6B4A] font-extrabold text-2xl flex items-center justify-center select-none">
                                            {{ mb_strtoupper(mb_substr($menu['name'], 0, 1)) }}
                                        </div>
                                    @endif
                                </div>

                                {{-- Informasi Menu --}}
                                <div class="space-y-1 min-w-0 w-full">
                                    <h3 class="text-xs sm:text-sm font-bold text-ink leading-snug line-clamp-2 break-words">
                                        {{ $menu['name'] }}
                                    </h3>
                                    <div class="text-xs sm:text-sm font-extrabold text-forest tabular-nums">
                                        {{ $menu['price_formatted'] }}
                                    </div>
                                    <div class="flex items-center justify-between gap-1 pt-0.5">
                                        <span
                                            id="menuCardStockText-{{ $menu['id'] }}"
                                            class="text-[11px] sm:text-xs font-semibold tabular-nums {{ ! $isAvail ? 'text-danger font-bold' : ($stockVal <= 5 ? 'text-warning font-bold' : 'text-sub') }}"
                                        >
                                            {{ $isAvail ? 'Stok: ' . $stockVal : 'Habis' }}
                                        </span>
                                        @if($hasOptions)
                                            <span class="text-[11px] font-bold text-forest shrink-0 bg-forest-soft px-1.5 py-0.5 rounded">+opsi</span>
                                        @endif
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    {{-- Empty Search State --}}
                    <div id="kasirMenuEmptySearch" class="hidden py-12 text-center space-y-1">
                        <p class="text-sm sm:text-base font-bold text-ink">Menu tidak ditemukan</p>
                        <p class="text-xs sm:text-sm text-sub">Coba kata kunci lain atau pilih tab Semua.</p>
                    </div>
                </div>

            </div>

            {{-- KOLOM KANAN (sekitar 36% di Desktop & Tablet Landscape >=768px): Panel Keranjang Sticky --}}
            <aside
                aria-label="Keranjang Pesanan"
                class="hidden md:flex md:flex-col md:w-[350px] lg:w-[380px] xl:w-[420px] shrink-0 h-full bg-white border-l border-line min-w-0 shadow-xs"
            >
                {{-- Header Panel Keranjang --}}
                <div class="p-4 border-b border-line bg-white shrink-0 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="sr-only">Periksa dan bayar</span>
                            <h2 class="text-base font-extrabold text-ink">Pesanan</h2>
                            <span id="desktopCartChannelSummary" class="text-xs font-bold text-forest bg-forest-soft px-2.5 py-0.5 rounded-full truncate">
                                Makan di Cafe
                            </span>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span id="desktopCartCountText" class="text-xs font-semibold text-sub tabular-nums">
                                0 item
                            </span>
                            <button
                                type="button"
                                id="btnClearCartDesktop"
                                onclick="openClearCartConfirm()"
                                class="hidden text-xs font-bold text-danger hover:underline cursor-pointer"
                            >
                                Kosongkan
                            </button>
                        </div>
                    </div>

                    {{-- Input Nama Kurir / Pemesan (Hanya Tampil Saat Mode Zendo) --}}
                    <div id="zendoCourierInputWrapper" class="hidden">
                        <input
                            type="text"
                            id="kasirCustomerNameZendo"
                            oninput="handleDraftMetaChange()"
                            placeholder="Nama kurir atau pemesan (opsional)..."
                            class="w-full h-9 bg-canvas border border-line rounded-lg px-3 text-xs text-ink placeholder-muted focus:outline-none focus:border-forest"
                        >
                    </div>
                </div>

                {{-- Daftar Item Keranjang (Scroll di sini) --}}
                <div class="flex-1 overflow-y-auto min-h-0 p-4">
                    <div id="desktopCartEmpty" class="py-16 text-center space-y-2">
                        <div class="w-12 h-12 mx-auto rounded-full bg-canvas text-sub flex items-center justify-center">
                            <i class="fa-solid fa-basket-shopping text-xl"></i>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-sub max-w-[200px] mx-auto">
                            Ketuk menu untuk menambahkan pesanan
                        </p>
                    </div>
                    <div id="desktopCartItemsList" class="hidden space-y-2.5"></div>
                </div>

                {{-- Footer Keranjang Sticky Bawah: Total + Bayar 56px Selalu Terlihat --}}
                <div class="p-4 border-t border-line bg-white shrink-0 space-y-3 shadow-[0_-4px_12px_rgba(0,0,0,0.03)]">
                    <div
                        id="desktopTransaksiLockNotice"
                        class="{{ ! $cafeInitCanTransact ? 'flex' : 'hidden' }} rounded-xl border border-danger/25 bg-danger-soft px-3 py-2.5 text-xs font-bold text-danger items-start gap-2"
                    >
                        <i class="fa-solid fa-lock text-xs mt-0.5 shrink-0"></i>
                        <span id="desktopTransaksiLockText">
                            {{ $cafeInitIsGrace
                                ? 'Kafe sudah tutup. Transaksi baru dikunci; selesaikan pesanan aktif di Tab Pesanan.'
                                : ($cafeOperatingStatus['status_message'] ?? 'Kafe sedang tutup. Transaksi dikunci.') }}
                        </span>
                    </div>

                    <div class="flex items-baseline justify-between gap-2">
                        <span class="text-xs sm:text-sm font-semibold text-sub uppercase tracking-wider">Total</span>
                        <span id="desktopCartTotalText" class="text-2xl lg:text-3xl font-extrabold text-ink tabular-nums text-right">
                            Rp 0
                        </span>
                    </div>

                    <button
                        type="button"
                        id="btnOpenPayDesktop"
                        onclick="openPaymentPopup()"
                        disabled
                        class="w-full min-h-[56px] rounded-xl bg-forest hover:bg-forest-dark disabled:bg-[#DCE2DE] disabled:text-muted text-white text-base font-extrabold flex items-center justify-center gap-2 cursor-pointer disabled:cursor-not-allowed transition-all shadow-sm active:scale-[0.99]"
                    >
                        <span id="btnPayDesktopText">Pilih menu dulu</span>
                        <span class="sr-only">Bayar</span>
                    </button>
                </div>
            </aside>

        </section>

        {{-- =====================================================================
             TAB 2: STOK MAKANAN (Grid 2 Kolom >=1024px, Konten Maks 1280px,
             Tinggi Kartu >=96px, Foto 72px, Stepper 56x56px, Aksen Kiri, Status 13px)
             ===================================================================== --}}
        <section id="kasirPanel-stok" class="{{ $activeTab === 'stok' ? '' : 'hidden' }} w-full">
            <div class="max-w-[1280px] mx-auto w-full px-2 sm:px-4 lg:px-6 space-y-4">

                {{-- Aksesibilitas & Judul Halaman (sr-only agar tidak memakan ruang vertikal) --}}
                <div class="sr-only">
                    <h1>Stok Makanan</h1>
                    <p>Tekan + atau - untuk mengubah jumlah stok hari ini. Tersimpan otomatis.</p>
                </div>

                {{-- Toolbar Sticky di bawah Header: Search Bar (Baris 1) + Filter Kategori (Baris 2) + Status Stok Segmented (Baris 3) --}}
                <div class="sticky top-[56px] sm:top-[64px] z-20 bg-canvas/95 backdrop-blur-md pt-2 pb-3.5 space-y-3 border-b border-line/60">
                    {{-- Baris 1: Kolom Pencarian Menu (Lebar Penuh) & Teks Jumlah Hasil di Kanan --}}
                    <div class="flex items-center gap-2.5 sm:gap-3">
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-muted">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </span>
                            <input
                                type="search"
                                id="kasirStockSearch"
                                oninput="filterStockRows()"
                                placeholder="Cari nama menu..."
                                title="Tekan + atau - untuk mengubah jumlah stok hari ini. Tersimpan otomatis."
                                aria-label="Cari nama menu di daftar stok"
                                class="w-full min-h-[52px] h-[52px] bg-white border border-line rounded-xl pl-12 pr-10 py-2.5 text-base text-ink placeholder-muted focus:outline-none focus:border-forest shadow-xs"
                            >
                            <button
                                type="button"
                                id="btnClearStockSearch"
                                onclick="clearStockSearch()"
                                class="hidden absolute inset-y-0 right-3 items-center text-muted hover:text-ink cursor-pointer"
                                aria-label="Bersihkan pencarian"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <div class="shrink-0">
                            <span id="stockResultCount" class="h-[52px] min-h-[52px] px-4 rounded-xl text-sm font-bold text-sub bg-white border border-line flex items-center justify-center tabular-nums whitespace-nowrap shadow-xs">
                                {{ count($catalogItems) }} menu
                            </span>
                        </div>
                    </div>

                    {{-- Baris 2 & 3: Filter Kategori & Filter Status Stok (Sejajar di >=1280px dengan Jarak 24px, Tumpuk di Bawahnya) --}}
                    <div class="flex flex-col xl:flex-row xl:items-center gap-2.5 xl:gap-6">
                        {{-- Baris 2: Label Kategori (13px, #5C7266, 700) + Chip Pill (Tinggi 44px, Radius Penuh) --}}
                        <div class="flex items-center gap-2.5 overflow-x-auto no-scrollbar py-0.5 shrink-0">
                            <span class="text-[13px] font-bold text-[#5C7266] uppercase tracking-wider shrink-0 select-none">
                                Kategori
                            </span>
                            <div class="flex items-center gap-1.5 shrink-0" role="group" aria-label="Filter kategori menu">
                                @foreach($categoryPills as $cat)
                                    <button
                                        type="button"
                                        data-stock-cat="{{ $cat['key'] }}"
                                        onclick="selectStockCategory('{{ $cat['key'] }}')"
                                        aria-pressed="{{ $cat['key'] === 'semua' ? 'true' : 'false' }}"
                                        class="stock-cat-pill h-11 min-h-[44px] px-4 rounded-full text-[14px] sm:text-[15px] font-bold flex items-center justify-center whitespace-nowrap cursor-pointer transition-all shrink-0 focus-visible:outline-2 focus-visible:outline-forest {{ $cat['key'] === 'semua' ? 'bg-[#1F6B4A] text-white shadow-xs' : 'bg-white border border-line text-ink hover:border-forest/40' }}"
                                    >
                                        <span>{{ $cat['label'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Baris 3: Label Status stok (13px, #5C7266, 700) + Segmented Control Satu Kotak Bersekat (Radius 12px) --}}
                        <div class="flex items-center gap-2.5 overflow-x-auto no-scrollbar py-0.5 shrink-0">
                            <span class="text-[13px] font-bold text-[#5C7266] uppercase tracking-wider shrink-0 select-none">
                                Status stok
                            </span>
                            <div class="inline-flex items-center rounded-xl border border-line bg-white shadow-xs overflow-hidden divide-x divide-line shrink-0" role="group" aria-label="Filter status stok">
                                {{-- Status: Semua (Default Aktif) --}}
                                <button
                                    type="button"
                                    id="stockFilterChip-semua"
                                    onclick="setStockStatusFilter('semua')"
                                    aria-pressed="true"
                                    class="stock-status-btn h-11 min-h-[44px] px-3.5 sm:px-4 text-[14px] sm:text-[15px] font-bold flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer transition-all shrink-0 bg-[#E3F4EA] text-[#1F6B4A] focus-visible:outline-2 focus-visible:outline-forest"
                                >
                                    <span>Semua</span>
                                </button>

                                {{-- Status: Aman N --}}
                                <button
                                    type="button"
                                    id="stockFilterChip-aman"
                                    onclick="setStockStatusFilter('aman')"
                                    aria-pressed="false"
                                    class="stock-status-btn h-11 min-h-[44px] px-3 sm:px-4 text-[14px] sm:text-[15px] font-bold flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer transition-all shrink-0 bg-white text-ink hover:bg-canvas focus-visible:outline-2 focus-visible:outline-forest"
                                >
                                    <span class="w-2.5 h-2.5 rounded-full bg-forest shrink-0"></span>
                                    <span>Aman</span>
                                    <span id="stockCount-aman" class="px-2 py-0.5 rounded-md bg-forest-soft text-forest-dark text-xs font-extrabold tabular-nums">{{ $stockAmanCount }}</span>
                                </button>

                                {{-- Status: Hampir habis N --}}
                                <button
                                    type="button"
                                    id="stockFilterChip-hampir"
                                    onclick="setStockStatusFilter('hampir')"
                                    aria-pressed="false"
                                    class="stock-status-btn h-11 min-h-[44px] px-3 sm:px-4 text-[14px] sm:text-[15px] font-bold flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer transition-all shrink-0 bg-white text-ink hover:bg-canvas focus-visible:outline-2 focus-visible:outline-forest"
                                >
                                    <span class="w-2.5 h-2.5 rounded-full bg-warning shrink-0"></span>
                                    <span>Hampir habis</span>
                                    <span id="stockCount-hampir" class="px-2 py-0.5 rounded-md bg-warning-soft text-warning text-xs font-extrabold tabular-nums">{{ $stockHampirCount }}</span>
                                </button>

                                {{-- Status: Habis N --}}
                                <button
                                    type="button"
                                    id="stockFilterChip-habis"
                                    onclick="setStockStatusFilter('habis')"
                                    aria-pressed="false"
                                    class="stock-status-btn h-11 min-h-[44px] px-3 sm:px-4 text-[14px] sm:text-[15px] font-bold flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer transition-all shrink-0 bg-white text-ink hover:bg-canvas focus-visible:outline-2 focus-visible:outline-forest"
                                >
                                    <span class="w-2.5 h-2.5 rounded-full bg-danger shrink-0"></span>
                                    <span>Habis</span>
                                    <span id="stockCount-habis" class="px-2 py-0.5 rounded-md bg-danger-soft text-danger text-xs font-extrabold tabular-nums">{{ $stockHabisCount }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Grid Kartu Stok Menu: 2 Kolom di >=1024px, 1 Kolom di bawahnya, Gap 16px --}}
                <div id="kasirStockList" class="grid grid-cols-1 lg:grid-cols-2 gap-4 pb-24 md:pb-12 pt-1">
                    @foreach($catalogItems as $menu)
                        @php
                            $sQty = max(0, (int) ($menu['stock'] ?? 0));
                            $sAvail = (bool) ($menu['is_available'] ?? false) && $sQty > 0;
                            $statusKey = ! $sAvail ? 'habis' : ($sQty <= 5 ? 'hampir' : 'aman');
                            $statusLabel = match ($statusKey) {
                                'habis' => 'Habis',
                                'hampir' => 'Hampir habis',
                                default => 'Aman',
                            };
                            $badgeClass = match ($statusKey) {
                                'habis' => 'bg-danger-soft text-danger border border-danger/20',
                                'hampir' => 'bg-warning-soft text-warning border border-warning/20',
                                default => 'bg-forest-soft text-forest-dark border border-forest/20',
                            };
                            $borderAccent = match ($statusKey) {
                                'habis' => 'border-l-[3px] border-l-danger',
                                'hampir' => 'border-l-[3px] border-l-warning',
                                default => 'border-l-[3px] border-l-transparent',
                            };
                            $initialChar = mb_strtoupper(mb_substr($menu['name'] ?? 'M', 0, 1));
                        @endphp
                        <div
                            id="stockRow-{{ $menu['id'] }}"
                            data-stock-row="{{ strtolower($menu['name']) }}"
                            data-menu-id="{{ $menu['id'] }}"
                            data-menu-category="{{ $menu['group_key'] }}"
                            data-stock-status="{{ $statusKey }}"
                            class="bg-white border border-line {{ $borderAccent }} rounded-2xl p-4 sm:px-5 sm:py-4 flex items-center justify-between gap-3 sm:gap-4 shadow-xs hover:bg-[#F5F9F6] hover:border-[#A3D9BE] active:bg-[#F5F9F6] active:border-[#A3D9BE] transition-all min-h-[96px]"
                        >
                            {{-- Kiri: Foto 72px (HP 56px) + Nama menu (18px bobot 700, max 2 baris), Pill Status 13px, Kategori (14px #4A5F54) --}}
                            <div class="flex items-center gap-3 sm:gap-4 min-w-0 flex-1">
                                <div class="w-14 h-14 min-w-[56px] sm:w-[72px] sm:h-[72px] sm:min-w-[72px] rounded-xl overflow-hidden bg-[#E3F4EA] shrink-0 relative flex items-center justify-center border border-line">
                                    @if(!empty($menu['image']))
                                        <img
                                            src="{{ asset($menu['image']) }}"
                                            alt="{{ $menu['name'] }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover"
                                            onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.classList.remove('hidden');"
                                        >
                                        <div class="hidden w-full h-full bg-[#E3F4EA] text-[#1F6B4A] font-extrabold text-xl sm:text-[28px] flex items-center justify-center select-none">
                                            {{ $initialChar }}
                                        </div>
                                    @else
                                        <div class="w-full h-full bg-[#E3F4EA] text-[#1F6B4A] font-extrabold text-xl sm:text-[28px] flex items-center justify-center select-none">
                                            {{ $initialChar }}
                                        </div>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h2 class="text-base sm:text-[18px] font-bold text-ink leading-snug line-clamp-2 break-words" title="{{ $menu['name'] }}">
                                            {{ $menu['name'] }}
                                        </h2>
                                        <span
                                            id="stockBadge-{{ $menu['id'] }}"
                                            class="{{ $statusKey === 'aman' ? 'hidden' : 'inline-flex' }} items-center px-2 sm:px-2.5 py-0.5 rounded-md text-xs sm:text-[13px] font-bold {{ $badgeClass }} whitespace-nowrap leading-none"
                                        >
                                            {{ $statusLabel }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-[14px] text-[#4A5F54] font-medium truncate mt-1 leading-none">
                                        {{ $menu['group_label'] ?? $menu['sub_category'] ?? 'Menu' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Kanan: Stepper (- input +): Tombol 56x56px, Angka 72px font 24px, Gap 10px --}}
                            <div class="shrink-0 flex items-center gap-2 sm:gap-2.5 flex-nowrap select-none">
                                <span id="stockSyncSpinner-{{ $menu['id'] }}" class="hidden text-xs text-sub items-center gap-1">
                                    <svg class="w-4 h-4 animate-spin text-forest" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    <span class="sr-only">Menyimpan...</span>
                                </span>

                                {{-- Tombol Minus: 56x56px radius 14px ikon 24px (HP 48x48px) --}}
                                <button
                                    type="button"
                                    onclick="stepStock({{ (int) $menu['id'] }}, -1)"
                                    aria-label="Kurangi stok {{ $menu['name'] }}"
                                    class="w-12 h-12 sm:w-14 sm:h-14 min-w-[48px] min-h-[48px] sm:min-w-[56px] sm:min-h-[56px] rounded-xl sm:rounded-[14px] bg-canvas hover:bg-[#E2E8E4] border border-line active:scale-95 text-ink text-xl sm:text-[24px] font-bold flex items-center justify-center cursor-pointer transition-all"
                                >
                                    <span class="leading-none select-none">−</span>
                                </button>

                                {{-- Input Angka Langsung: Lebar 72px (HP 56px) font 24px bobot 800 tabular-nums --}}
                                <div class="relative">
                                    <input
                                        type="number"
                                        id="stockInput-{{ $menu['id'] }}"
                                        value="{{ $sQty }}"
                                        min="0"
                                        max="9999"
                                        step="1"
                                        inputmode="numeric"
                                        data-menu-id="{{ $menu['id'] }}"
                                        data-menu-name="{{ $menu['name'] }}"
                                        aria-label="Jumlah stok {{ $menu['name'] }}"
                                        onfocus="handleStockFocus(this)"
                                        onblur="handleStockBlur(this)"
                                        onkeydown="handleStockKeyDown(event, this)"
                                        class="w-14 sm:w-[72px] h-12 sm:h-14 min-h-[48px] sm:min-h-[56px] text-center font-extrabold text-lg sm:text-[24px] text-ink bg-canvas border border-line rounded-xl sm:rounded-[14px] px-1 py-1 tabular-nums focus:bg-white focus:border-forest focus:ring-2 focus:ring-forest/20 focus:outline-none transition-colors"
                                    >
                                </div>

                                {{-- Tombol Plus: 56x56px radius 14px ikon 24px gaya lembut (HP 48x48px) --}}
                                <button
                                    type="button"
                                    onclick="stepStock({{ (int) $menu['id'] }}, 1)"
                                    aria-label="Tambah stok {{ $menu['name'] }}"
                                    class="w-12 h-12 sm:w-14 sm:h-14 min-w-[48px] min-h-[48px] sm:min-w-[56px] sm:min-h-[56px] rounded-xl sm:rounded-[14px] bg-[#E3F4EA] hover:bg-forest active:bg-forest-dark text-forest hover:text-white active:text-white active:scale-95 text-xl sm:text-[24px] font-bold flex items-center justify-center cursor-pointer transition-all shadow-xs"
                                >
                                    <span class="leading-none select-none">+</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Status Kosong Pencarian & Filter --}}
                <div id="stockSearchEmpty" class="hidden text-center py-12 px-4 bg-white border border-line rounded-2xl space-y-3">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-canvas flex items-center justify-center text-muted">
                        <i class="fa-solid fa-magnifying-glass text-lg"></i>
                    </div>
                    <div>
                        <p class="text-base font-bold text-ink">Tidak ada menu yang cocok.</p>
                        <p class="text-sm text-sub mt-0.5">Coba gunakan kata kunci atau ubah kombinasi filter.</p>
                    </div>
                    <div>
                        <button
                            type="button"
                            id="btnResetStockFilter"
                            onclick="resetStockFilters()"
                            class="h-11 min-h-[44px] px-5 rounded-xl bg-forest hover:bg-forest-dark active:scale-95 text-white text-sm font-bold inline-flex items-center gap-2 cursor-pointer transition-all shadow-xs"
                        >
                            <i class="fa-solid fa-arrow-rotate-left text-xs"></i>
                            <span>Hapus filter</span>
                        </button>
                    </div>
                </div>

            </div>
        </section>

        {{-- =====================================================================
             TAB 3: PESANAN (Tahap 3: Filter Tab Sticky, Grid Responsif 1/2/3 Kolom,
             Urutan Baru & Diproses di atas FIFO, Selesai di bawah, Tombol 56px)
             ===================================================================== --}}
        <section id="kasirPanel-pesanan" class="{{ $activeTab === 'pesanan' ? '' : 'hidden' }} w-full">
            <div class="max-w-[1280px] mx-auto w-full px-4 sm:px-6 pt-5 pb-8 space-y-4">
                {{-- Header Pola Halaman: Judul + 1 Kalimat Petunjuk (Aksesibilitas & Pengujian) --}}
                <div class="sr-only">
                    <h1>Pesanan</h1>
                    <p>Ketuk tombol di tiap pesanan untuk mengubah statusnya.</p>
                </div>

                {{-- Banner Penjelasan Pesanan Hari Ini + Tautan ke Riwayat --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 bg-white border border-line rounded-xl px-4 py-3 text-xs sm:text-sm shadow-2xs">
                    <div class="flex items-center gap-2.5 text-ink min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full bg-forest shrink-0 animate-pulse"></span>
                        <span class="truncate">Menampilkan pesanan aktif <strong>Hari Ini ({{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y') }})</strong></span>
                    </div>
                    <button
                        type="button"
                        onclick="switchKasirTab('riwayat')"
                        class="inline-flex items-center gap-1.5 font-bold text-forest hover:text-forest-dark hover:underline cursor-pointer self-start sm:self-auto shrink-0"
                    >
                        <span>Buka Riwayat & Rekap Pesanan</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </div>

                {{-- Banner Status Masa Toleransi / Kunci Pesanan di Tab Pesanan --}}
                <div
                    id="pesananOperatingNotice"
                    class="{{ (! $cafeInitCanUpdateOrder || $cafeInitIsGrace) ? 'flex' : 'hidden' }} flex-col sm:flex-row sm:items-center justify-between gap-2.5 rounded-xl px-4 py-3 text-xs sm:text-sm font-bold border shadow-2xs {{ $cafeInitIsGrace ? 'bg-warning-soft border-warning/35 text-amber-950' : 'bg-danger-soft border-danger/30 text-danger' }}"
                >
                    <div class="flex items-start sm:items-center gap-2.5 min-w-0">
                        <i id="pesananOperatingNoticeIcon" class="fa-solid {{ $cafeInitIsGrace ? 'fa-hourglass-half text-warning' : 'fa-lock text-danger' }} text-base shrink-0 mt-0.5 sm:mt-0"></i>
                        <span id="pesananOperatingNoticeText" class="leading-snug">
                            {{ $cafeOperatingStatus['status_message'] ?? '' }}
                        </span>
                    </div>
                    <span
                        id="pesananGraceCountdownPill"
                        class="{{ $cafeInitIsGrace ? 'inline-flex' : 'hidden' }} items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-950 text-white text-xs font-extrabold tabular-nums shrink-0 self-start sm:self-auto"
                    >
                        <i class="fa-regular fa-clock text-[11px]"></i>
                        <span>Sisa Toleransi: <span id="pesananGraceCountdownText">--:--</span></span>
                    </span>
                </div>

                {{-- Toolbar Filter Tab Sticky: Menempel di bawah header, latar #F5F7F6, padding vertikal 12px --}}
                <div class="sticky top-[56px] sm:top-[64px] z-20 bg-[#F5F7F6]/95 backdrop-blur-md py-3 border-b border-line/60">
                    <nav class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5" aria-label="Filter status pesanan">
                        <button
                            type="button"
                            id="orderFilterBtn-semua"
                            onclick="setOrderFilter('semua')"
                            class="h-12 min-h-[48px] px-5 rounded-xl border text-base font-extrabold flex items-center gap-2 whitespace-nowrap cursor-pointer transition-colors shrink-0 bg-forest text-white border-forest shadow-xs"
                        >
                            <span>Semua</span>
                            <span id="orderFilterCount-semua" class="tabular-nums">0</span>
                        </button>
                        <button
                            type="button"
                            id="orderFilterBtn-baru"
                            onclick="setOrderFilter('baru')"
                            class="h-12 min-h-[48px] px-5 rounded-xl border text-base font-bold flex items-center gap-2 whitespace-nowrap cursor-pointer transition-colors shrink-0 bg-white hover:bg-forest-soft text-ink border-line"
                        >
                            <span>Baru</span>
                            <span id="orderFilterCount-baru" class="tabular-nums">0</span>
                        </button>
                        <button
                            type="button"
                            id="orderFilterBtn-diproses"
                            onclick="setOrderFilter('diproses')"
                            class="h-12 min-h-[48px] px-5 rounded-xl border text-base font-bold flex items-center gap-2 whitespace-nowrap cursor-pointer transition-colors shrink-0 bg-white hover:bg-forest-soft text-ink border-line"
                        >
                            <span>Diproses</span>
                            <span id="orderFilterCount-diproses" class="tabular-nums">0</span>
                        </button>
                        <button
                            type="button"
                            id="orderFilterBtn-selesai"
                            onclick="setOrderFilter('selesai')"
                            class="h-12 min-h-[48px] px-5 rounded-xl border text-base font-bold flex items-center gap-2 whitespace-nowrap cursor-pointer transition-colors shrink-0 bg-white hover:bg-forest-soft text-ink border-line"
                        >
                            <span>Selesai</span>
                            <span id="orderFilterCount-selesai" class="tabular-nums">0</span>
                        </button>
                    </nav>
                </div>

                {{-- Skeleton Shimmer Loading Pesanan --}}
                <div id="kasirOrdersSkeleton" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pb-6" aria-hidden="true">
                    @for($sk = 0; $sk < 3; $sk++)
                        <div class="border border-line rounded-2xl p-4 sm:p-5 bg-white space-y-4 animate-pulse">
                            <div class="flex justify-between items-center">
                                <div class="h-5 bg-canvas rounded w-24"></div>
                                <div class="h-6 bg-canvas rounded-full w-20"></div>
                            </div>
                            <div class="h-16 bg-canvas rounded-xl w-full"></div>
                            <div class="h-12 bg-canvas rounded-xl w-full"></div>
                        </div>
                    @endfor
                </div>

                {{-- Grid Kartu Pesanan: HP 1 Kolom, Tablet 2 Kolom, Desktop 3 Kolom (gap 16px / gap-4) --}}
                <div id="kasirOrdersGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pb-24 md:pb-12">
                    {{-- Dirender otomatis oleh Vanilla JS --}}
                </div>

                {{-- Keadaan Kosong yang Ramah --}}
                <div id="kasirOrdersEmptyState" class="hidden bg-white border border-line rounded-2xl p-10 sm:p-14 text-center space-y-2">
                    <div class="w-14 h-14 mx-auto rounded-full bg-forest-soft text-forest flex items-center justify-center mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <p id="kasirOrdersEmptyStateText" class="text-base sm:text-lg font-bold text-ink">Belum ada pesanan.</p>
                    <p id="kasirOrdersEmptyStateSubtext" class="text-sm sm:text-base text-sub max-w-md mx-auto">Pesanan baru akan muncul di sini.</p>
                </div>
            </div>
        </section>

        {{-- =====================================================================
             TAB 4: RIWAYAT & REKAP PESANAN (Slide Terpisah untuk Arsip & Rekapan)
             ===================================================================== --}}
        <section id="kasirPanel-riwayat" class="{{ $activeTab === 'riwayat' ? '' : 'hidden' }} w-full">
            <div class="max-w-[1280px] mx-auto w-full px-4 sm:px-6 pt-5 pb-12 space-y-5">
                {{-- Header Riwayat & Rekap --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg bg-forest-soft text-forest flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-clock-rotate-left text-sm"></i>
                            </span>
                            <h1 class="text-xl sm:text-2xl font-extrabold text-ink tracking-tight">Riwayat & Rekap Pesanan</h1>
                        </div>
                        <p class="text-xs sm:text-sm text-sub mt-1">Rekapitulasi omset penjualan, statistik pesanan, dan riwayat seluruh transaksi kasir.</p>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap">
                        <button
                            type="button"
                            id="btnRiwayatRefresh"
                            onclick="pollOrdersUpdate(true)"
                            class="h-10 px-3.5 rounded-xl border border-line bg-white hover:bg-forest-soft text-ink hover:text-forest text-xs sm:text-sm font-bold inline-flex items-center gap-1.5 cursor-pointer transition-colors shadow-2xs"
                            title="Segarkan data riwayat"
                        >
                            <i id="riwayatRefreshIcon" class="fa-solid fa-arrows-rotate text-xs"></i>
                            <span>Segarkan</span>
                        </button>
                        <a
                            id="btnRiwayatExport"
                            href="{{ route('kasir.orders.recap') }}"
                            class="h-10 px-4 rounded-xl bg-forest hover:bg-forest-dark text-white text-xs sm:text-sm font-bold inline-flex items-center gap-2 transition-colors shadow-2xs"
                            title="Unduh laporan rekapitulasi pesanan ke file Excel (CSV)"
                        >
                            <i class="fa-solid fa-file-excel text-sm"></i>
                            <span>Unduh Rekap Excel</span>
                        </a>
                    </div>
                </div>

                {{-- Rekapan Stat Cards (4 Kartu) --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    {{-- Total Omset --}}
                    <div class="bg-white border border-line rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-2xs space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs sm:text-sm font-bold text-sub">Total Omset</span>
                            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </span>
                        </div>
                        <div>
                            <span id="riwayatStatOmset" class="text-lg sm:text-2xl font-extrabold text-forest tabular-nums block leading-tight">Rp 0</span>
                            <span id="riwayatStatMetode" class="text-[11px] text-muted font-medium block truncate mt-1">Cash Rp 0 • QRIS Rp 0</span>
                        </div>
                    </div>

                    {{-- Total Transaksi --}}
                    <div class="bg-white border border-line rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-2xs space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs sm:text-sm font-bold text-sub">Total Pesanan</span>
                            <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-receipt"></i>
                            </span>
                        </div>
                        <div>
                            <span id="riwayatStatTotalCount" class="text-lg sm:text-2xl font-extrabold text-ink tabular-nums block leading-tight">0</span>
                            <span class="text-[11px] text-muted font-medium block truncate mt-1">Pesanan terfilter</span>
                        </div>
                    </div>

                    {{-- Pesanan Selesai --}}
                    <div class="bg-white border border-line rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-2xs space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs sm:text-sm font-bold text-sub">Selesai</span>
                            <span class="w-8 h-8 rounded-lg bg-forest-soft text-forest flex items-center justify-center text-sm">
                                <i class="fa-solid fa-circle-check"></i>
                            </span>
                        </div>
                        <div>
                            <span id="riwayatStatSelesaiCount" class="text-lg sm:text-2xl font-extrabold text-emerald-700 tabular-nums block leading-tight">0</span>
                            <span class="text-[11px] text-muted font-medium block truncate mt-1">Transaksi tuntas</span>
                        </div>
                    </div>

                    {{-- Pesanan Lainnya --}}
                    <div class="bg-white border border-line rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-2xs space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs sm:text-sm font-bold text-sub">Dalam Proses / Baru</span>
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-clock"></i>
                            </span>
                        </div>
                        <div>
                            <span id="riwayatStatPendingCount" class="text-lg sm:text-2xl font-extrabold text-blue-700 tabular-nums block leading-tight">0</span>
                            <span id="riwayatStatBatalCount" class="text-[11px] text-muted font-medium block truncate mt-1">0 dibatalkan</span>
                        </div>
                    </div>
                </div>

                {{-- Filter & Search Toolbar --}}
                <div class="bg-white border border-line rounded-2xl p-3.5 sm:p-4 shadow-2xs space-y-3">
                    {{-- Baris Filter Periode Cepat --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-line/60 pb-3">
                        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-0.5">
                            <span class="text-xs font-bold text-sub shrink-0 mr-1 flex items-center gap-1">
                                <i class="fa-solid fa-calendar-days text-forest"></i>
                                <span>Periode:</span>
                            </span>
                            <button
                                type="button"
                                id="riwayatPeriodBtn-semua"
                                onclick="setRiwayatPeriod('semua')"
                                class="h-8 px-3 rounded-lg text-xs font-bold shrink-0 cursor-pointer transition-colors bg-forest text-white shadow-2xs"
                            >Semua</button>
                            <button
                                type="button"
                                id="riwayatPeriodBtn-hari_ini"
                                onclick="setRiwayatPeriod('hari_ini')"
                                class="h-8 px-3 rounded-lg text-xs font-bold shrink-0 cursor-pointer transition-colors bg-canvas hover:bg-forest-soft text-ink border border-line"
                            >Hari Ini</button>
                            <button
                                type="button"
                                id="riwayatPeriodBtn-kemarin"
                                onclick="setRiwayatPeriod('kemarin')"
                                class="h-8 px-3 rounded-lg text-xs font-bold shrink-0 cursor-pointer transition-colors bg-canvas hover:bg-forest-soft text-ink border border-line"
                            >Kemarin</button>
                            <button
                                type="button"
                                id="riwayatPeriodBtn-7_hari"
                                onclick="setRiwayatPeriod('7_hari')"
                                class="h-8 px-3 rounded-lg text-xs font-bold shrink-0 cursor-pointer transition-colors bg-canvas hover:bg-forest-soft text-ink border border-line"
                            >7 Hari</button>
                            <button
                                type="button"
                                id="riwayatPeriodBtn-30_hari"
                                onclick="setRiwayatPeriod('30_hari')"
                                class="h-8 px-3 rounded-lg text-xs font-bold shrink-0 cursor-pointer transition-colors bg-canvas hover:bg-forest-soft text-ink border border-line"
                            >30 Hari</button>
                        </div>

                        {{-- Kotak Pencarian --}}
                        <div class="relative w-full sm:w-72 shrink-0">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-muted text-xs"></i>
                            <input
                                type="text"
                                id="riwayatSearchInput"
                                oninput="onRiwayatSearch(this.value)"
                                placeholder="Cari kode, nama, meja..."
                                class="w-full h-9 pl-9 pr-8 rounded-xl border border-line bg-canvas hover:border-forest/50 focus:border-forest focus:bg-white focus:outline-none text-xs font-medium transition-colors"
                            >
                            <button
                                type="button"
                                id="riwayatSearchClearBtn"
                                onclick="clearRiwayatSearch()"
                                class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-muted hover:text-ink text-xs p-1"
                            >
                                <i class="fa-solid fa-circle-xmark"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Baris Filter Status & Saluran --}}
                    <div class="flex items-center gap-2 flex-wrap text-xs">
                        <span class="text-sub font-bold mr-1">Status:</span>
                        <button
                            type="button"
                            id="riwayatStatusBtn-semua"
                            onclick="setRiwayatStatus('semua')"
                            class="h-7 px-2.5 rounded-lg text-xs font-bold cursor-pointer transition-colors bg-forest text-white shadow-2xs"
                        >Semua Status</button>
                        <button
                            type="button"
                            id="riwayatStatusBtn-selesai"
                            onclick="setRiwayatStatus('selesai')"
                            class="h-7 px-2.5 rounded-lg text-xs font-bold cursor-pointer transition-colors bg-canvas hover:bg-forest-soft text-ink border border-line"
                        >Selesai</button>
                        <button
                            type="button"
                            id="riwayatStatusBtn-diproses"
                            onclick="setRiwayatStatus('diproses')"
                            class="h-7 px-2.5 rounded-lg text-xs font-bold cursor-pointer transition-colors bg-canvas hover:bg-forest-soft text-ink border border-line"
                        >Diproses</button>
                        <button
                            type="button"
                            id="riwayatStatusBtn-baru"
                            onclick="setRiwayatStatus('baru')"
                            class="h-7 px-2.5 rounded-lg text-xs font-bold cursor-pointer transition-colors bg-canvas hover:bg-forest-soft text-ink border border-line"
                        >Baru</button>
                        <button
                            type="button"
                            id="riwayatStatusBtn-batal"
                            onclick="setRiwayatStatus('batal')"
                            class="h-7 px-2.5 rounded-lg text-xs font-bold cursor-pointer transition-colors bg-canvas hover:bg-forest-soft text-ink border border-line"
                        >Batal</button>

                        <div class="h-4 w-px bg-line/80 mx-1 hidden sm:block"></div>

                        <span class="text-sub font-bold mr-1 hidden sm:inline">Layanan:</span>
                        <select
                            id="riwayatChannelSelect"
                            onchange="setRiwayatChannel(this.value)"
                            class="h-7 px-2 rounded-lg border border-line bg-canvas text-xs font-semibold text-ink focus:outline-none focus:border-forest"
                        >
                            <option value="semua">Semua Layanan</option>
                            <option value="direct">Makan di Cafe</option>
                            <option value="takeaway">Take Away</option>
                            <option value="zendo">Zendo Delivery</option>
                        </select>
                    </div>
                </div>

                {{-- Tampilan Tabel Riwayat Desktop / Kartu Mobile --}}
                <div class="bg-white border border-line rounded-2xl shadow-2xs overflow-hidden">
                    {{-- Tampilan Desktop (>=768px): Tabel Bersih --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <thead>
                                <tr class="bg-canvas/70 border-b border-line text-sub text-[11px] font-extrabold uppercase tracking-wider">
                                    <th class="py-3 px-4">No / Kode</th>
                                    <th class="py-3 px-4">Waktu</th>
                                    <th class="py-3 px-4">Pelanggan & Layanan</th>
                                    <th class="py-3 px-4">Item Menu</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Metode Bayar</th>
                                    <th class="py-3 px-4 text-right">Total</th>
                                    <th class="py-3 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="riwayatTableBody" class="divide-y divide-line/60">
                                {{-- Dirender oleh Vanilla JS --}}
                            </tbody>
                        </table>
                    </div>

                    {{-- Tampilan Mobile (<768px): Daftar Kartu Kompak --}}
                    <div id="riwayatMobileCards" class="md:hidden divide-y divide-line/60 p-3 space-y-3">
                        {{-- Dirender oleh Vanilla JS --}}
                    </div>

                    {{-- Empty State Riwayat --}}
                    <div id="riwayatEmptyState" class="hidden py-14 px-6 text-center space-y-2">
                        <div class="w-14 h-14 mx-auto rounded-full bg-forest-soft text-forest flex items-center justify-center mb-3">
                            <i class="fa-solid fa-clock-rotate-left text-2xl"></i>
                        </div>
                        <h4 class="text-base sm:text-lg font-bold text-ink">Tidak ada riwayat pesanan</h4>
                        <p id="riwayatEmptySubtext" class="text-xs sm:text-sm text-sub max-w-sm mx-auto">Tidak ditemukan pesanan pada filter periode atau kata kunci yang dipilih.</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    {{-- =========================================================================
         BAR TETAP BAWAH HP & TABLET PORTRAIT (<768px)
         Berisi "N item" + total + tombol hijau besar "Lihat Keranjang"
         ========================================================================= --}}
    <div
        id="mobileCartBottomBar"
        class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-line shadow-[0_-6px_24px_rgba(27,31,29,0.10)] px-4 pt-3 kasir-safe-bottom {{ $activeTab === 'transaksi' ? '' : 'hidden' }}"
    >
        <div class="flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span id="mobileBarItemCount" class="block text-sm font-semibold text-sub tabular-nums">0 item</span>
                <span id="mobileBarTotalText" class="block text-lg font-extrabold text-ink tabular-nums truncate">Rp 0</span>
            </div>
            <button
                type="button"
                id="btnOpenMobileCartSheet"
                onclick="openMobileCartSheet()"
                class="min-h-[56px] px-5 rounded-xl bg-forest hover:bg-forest-dark text-white text-sm sm:text-base font-extrabold inline-flex items-center justify-center gap-2 shrink-0 cursor-pointer transition-colors active:scale-[0.98]"
            >
                <span>Lihat Keranjang</span>
            </button>
        </div>
    </div>

    {{-- =========================================================================
         BOTTOM SHEET KERANJANG HP (<768px) — Tinggi sampai 85% layar
         ========================================================================= --}}
    <div
        id="mobileCartSheetOverlay"
        onclick="if (event.target === this) closeMobileCartSheet()"
        class="md:hidden fixed inset-0 z-40 hidden items-end bg-black/50 backdrop-blur-[2px]"
    >
        <div class="w-full max-h-[85dvh] bg-white rounded-t-[20px] shadow-2xl flex flex-col overflow-hidden animate-sheet-up">
            {{-- Drag Indicator & Header --}}
            <div class="px-4 pt-3 pb-3 border-b border-line shrink-0 space-y-2">
                <div class="w-12 h-1.5 rounded-full bg-line mx-auto"></div>
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <span class="sr-only">Periksa dan bayar</span>
                        <h2 class="text-base font-extrabold text-ink truncate">Pesanan</h2>
                        <p id="mobileSheetChannelSummary" class="text-xs font-semibold text-sub truncate">Makan di Cafe • 0 item</p>
                    </div>
                    <button
                        type="button"
                        onclick="closeMobileCartSheet()"
                        aria-label="Tutup keranjang"
                        class="w-10 h-10 min-w-[40px] min-h-[40px] rounded-xl bg-canvas text-ink flex items-center justify-center cursor-pointer shrink-0 hover:bg-line/40 transition-colors"
                    >
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>

                {{-- Input Kurir Zendo di Mobile Sheet --}}
                <div id="zendoCourierInputMobileWrapper" class="hidden pt-1">
                    <input
                        type="text"
                        placeholder="Nama kurir atau pemesan (opsional)..."
                        oninput="const d = document.getElementById('kasirCustomerNameZendo'); if(d){ d.value = this.value; handleDraftMetaChange(); }"
                        class="w-full h-9 bg-canvas border border-line rounded-lg px-3 text-xs text-ink placeholder-muted focus:outline-none focus:border-forest"
                    >
                </div>
            </div>

            {{-- Daftar Item Scroll Di Dalam Bottom Sheet --}}
            <div class="flex-1 overflow-y-auto min-h-0 p-4">
                <div id="mobileSheetEmpty" class="py-12 text-center space-y-2">
                    <div class="w-12 h-12 mx-auto rounded-full bg-canvas text-sub flex items-center justify-center">
                        <i class="fa-solid fa-basket-shopping text-xl"></i>
                    </div>
                    <p class="text-xs sm:text-sm font-semibold text-sub max-w-[200px] mx-auto">
                        Ketuk menu untuk menambahkan pesanan
                    </p>
                </div>
                <div id="mobileSheetItemsList" class="hidden space-y-2.5"></div>
            </div>

            {{-- Footer Menempel Bawah Bottom Sheet --}}
            <div class="p-4 kasir-sheet-safe-bottom border-t border-line bg-white shrink-0 space-y-3">
                <div
                    id="mobileTransaksiLockNotice"
                    class="{{ ! $cafeInitCanTransact ? 'flex' : 'hidden' }} rounded-xl border border-danger/25 bg-danger-soft px-3 py-2 text-xs font-bold text-danger items-start gap-2"
                >
                    <i class="fa-solid fa-lock text-xs mt-0.5 shrink-0"></i>
                    <span id="mobileTransaksiLockText">
                        {{ $cafeInitIsGrace
                            ? 'Kafe sudah tutup. Transaksi baru dikunci; selesaikan pesanan aktif di Tab Pesanan.'
                            : ($cafeOperatingStatus['status_message'] ?? 'Kafe sedang tutup. Transaksi dikunci.') }}
                    </span>
                </div>

                <div class="flex items-center justify-between gap-2">
                    <button
                        type="button"
                        id="btnClearCartMobile"
                        onclick="openClearCartConfirm()"
                        class="hidden text-xs font-bold text-danger hover:underline cursor-pointer"
                    >
                        Kosongkan keranjang
                    </button>
                    <div class="ml-auto text-right">
                        <span class="block text-xs font-semibold text-sub uppercase tracking-wider">Total</span>
                        <span id="mobileSheetTotalText" class="text-2xl font-extrabold text-ink tabular-nums">Rp 0</span>
                    </div>
                </div>

                <button
                    type="button"
                    id="btnOpenPayMobile"
                    onclick="openPaymentPopup()"
                    disabled
                    class="w-full min-h-[56px] rounded-xl bg-forest hover:bg-forest-dark disabled:bg-[#DCE2DE] disabled:text-muted text-white text-base font-extrabold flex items-center justify-center cursor-pointer disabled:cursor-not-allowed transition-colors shadow-xs active:scale-[0.99]"
                >
                    <span id="btnPayMobileText">Pilih menu dulu</span>
                    <span class="sr-only">Bayar</span>
                </button>
            </div>
        </div>
    </div>

    {{-- =========================================================================
         OVERLAY / MODAL SCAN BARCODE
         HP (<640px): FULLSCREEN | Tablet/Desktop (>=640px): Modal Tengah Maks 480px
         ========================================================================= --}}
    <div
        id="kasirBarcodeModal"
        onclick="if (event.target === this) closeBarcodeScanner()"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black sm:bg-black/60 sm:backdrop-blur-[2px] sm:p-4"
    >
        <div class="w-full h-full sm:h-auto sm:max-w-[480px] sm:max-h-[92dvh] bg-ink sm:bg-white sm:rounded-[20px] flex flex-col overflow-hidden sm:shadow-2xl">

            {{-- Header Scanner --}}
            <div class="px-4 py-3.5 flex items-center justify-between gap-3 bg-black/80 sm:bg-white sm:border-b sm:border-line shrink-0">
                <h3 id="barcodeModalTitle" class="text-base sm:text-lg font-extrabold text-white sm:text-ink">
                    Scan Barcode
                </h3>
                <div class="flex items-center gap-2">
                    {{-- Tombol Senter (Otomatis muncul jika perangkat mendukung torch) --}}
                    <button
                        type="button"
                        id="btnToggleTorch"
                        onclick="toggleBarcodeTorch()"
                        class="hidden min-h-[44px] px-3.5 rounded-xl bg-white/15 sm:bg-canvas text-white sm:text-ink text-sm font-bold items-center gap-2 cursor-pointer"
                    >
                        <i class="fa-solid fa-bolt"></i>
                        <span id="btnToggleTorchText">Senter</span>
                    </button>
                    <button
                        type="button"
                        onclick="closeBarcodeScanner()"
                        aria-label="Tutup pemindai barcode"
                        class="hidden sm:flex w-11 h-11 min-w-[44px] min-h-[44px] rounded-xl bg-canvas text-ink items-center justify-center cursor-pointer"
                    >
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>
            </div>

            {{-- Area Kamera + Bingkai Penuntun Tengah --}}
            <div class="flex-1 overflow-y-auto flex flex-col bg-black sm:bg-white">
                <div id="barcodeCameraStage" class="relative flex-1 min-h-[300px] sm:min-h-[320px] sm:max-h-[360px] bg-black flex items-center justify-center overflow-hidden">
                    <div id="kasirBarcodeReader" class="w-full h-full"></div>
                    <div id="kasirBarcodeFileReaderHidden" class="hidden"></div>

                    {{-- Bingkai Kotak Penuntun Tengah --}}
                    <div id="barcodeGuideOverlay" class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center px-6">
                        <div class="w-[250px] sm:w-[270px] h-[168px] rounded-2xl border-2 border-white shadow-[0_0_0_9999px_rgba(0,0,0,0.48)] relative">
                            <span class="absolute -top-0.5 -left-0.5 w-7 h-7 border-t-4 border-l-4 border-[#4ADE80] rounded-tl-xl"></span>
                            <span class="absolute -top-0.5 -right-0.5 w-7 h-7 border-t-4 border-r-4 border-[#4ADE80] rounded-tr-xl"></span>
                            <span class="absolute -bottom-0.5 -left-0.5 w-7 h-7 border-b-4 border-l-4 border-[#4ADE80] rounded-bl-xl"></span>
                            <span class="absolute -bottom-0.5 -right-0.5 w-7 h-7 border-b-4 border-r-4 border-[#4ADE80] rounded-br-xl"></span>
                        </div>
                        <p class="mt-4 px-4 py-1.5 rounded-full bg-black/65 text-white text-sm sm:text-base font-bold text-center">
                            Arahkan kamera ke barcode
                        </p>
                    </div>

                    {{-- Pesan Ramah Jika Kamera Gagal / Tidak Diizinkan --}}
                    <div id="barcodeCameraFallback" class="hidden absolute inset-0 bg-canvas p-5 flex flex-col items-center justify-center text-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-warning-soft text-warning flex items-center justify-center">
                            <i class="fa-solid fa-camera-rotate text-xl"></i>
                        </div>
                        <div class="space-y-1 max-w-sm">
                            <h4 class="text-base font-extrabold text-ink">Kamera tidak dapat dibuka</h4>
                            <p id="barcodeCameraFallbackText" class="text-sm text-sub leading-relaxed">
                                Izin kamera belum aktif atau perangkat tidak mendukung kamera langsung. Anda bisa foto barcode, ketik kode pesanan di bawah, atau pilih menu secara manual.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center justify-center gap-2 pt-1 w-full max-w-sm">
                            <label
                                for="kasirBarcodePhotoInput"
                                class="flex-1 min-h-[48px] px-4 rounded-xl bg-forest text-white text-sm font-bold inline-flex items-center justify-center gap-2 cursor-pointer"
                            >
                                <i class="fa-solid fa-camera"></i>
                                <span>Foto Barcode</span>
                            </label>
                            <button
                                type="button"
                                onclick="closeBarcodeScanner()"
                                class="flex-1 min-h-[48px] px-4 rounded-xl bg-white border border-line text-ink text-sm font-bold cursor-pointer"
                            >
                                Input Manual
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Input Alternatif (Foto Barcode & Ketik Kode Manual) --}}
                <div class="p-4 bg-white space-y-3 border-t border-line shrink-0">
                    <input
                        type="file"
                        id="kasirBarcodePhotoInput"
                        accept="image/*"
                        capture="environment"
                        onchange="handleBarcodePhotoUpload(this)"
                        class="hidden"
                    >
                    <form onsubmit="handleManualBarcodeSubmit(event)" class="flex items-center gap-2">
                        <input
                            type="text"
                            id="manualBarcodeInput"
                            autocomplete="off"
                            placeholder="Atau ketik kode pesanan (contoh: NCM-...)"
                            class="flex-1 min-w-0 min-h-[48px] bg-canvas border border-line rounded-xl px-3.5 py-2 text-sm font-semibold text-ink uppercase placeholder:normal-case placeholder-muted focus:outline-none focus:border-forest focus:bg-white"
                        >
                        <button
                            type="submit"
                            class="min-h-[48px] px-4 rounded-xl bg-forest hover:bg-forest-dark text-white text-sm font-bold cursor-pointer shrink-0"
                        >
                            Cari
                        </button>
                    </form>
                    <label
                        for="kasirBarcodePhotoInput"
                        class="w-full min-h-[44px] px-4 rounded-xl border border-line bg-canvas hover:bg-forest-soft text-sm font-bold text-ink flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <i class="fa-solid fa-image text-forest"></i>
                        <span>Pilih / Ambil Foto Barcode</span>
                    </label>
                </div>
            </div>

            {{-- Tombol Batal Besar Di Bawah --}}
            <div class="p-4 kasir-sheet-safe-bottom bg-black/90 sm:bg-white sm:border-t sm:border-line shrink-0">
                <button
                    type="button"
                    onclick="closeBarcodeScanner()"
                    class="w-full min-h-[56px] rounded-xl bg-white sm:bg-canvas sm:border sm:border-line text-ink text-base font-extrabold cursor-pointer transition-colors hover:bg-line/40"
                >
                    Batal
                </button>
            </div>
        </div>
    </div>

    {{-- =========================================================================
         POPUP PEMBAYARAN
         HP (<640px): Bottom Sheet penuh lebar sampai 90% layar
         Tablet/Desktop (>=640px): Modal tengah lebar 520px, sudut 20px
         ========================================================================= --}}
    <div
        id="kasirPaymentModal"
        onclick="if (event.target === this && !isSubmittingPayment) closePaymentPopup()"
        class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-black/55 backdrop-blur-[2px] p-0 sm:p-4"
    >
        <div class="w-full sm:w-[520px] sm:max-w-[calc(100vw-32px)] max-h-[90dvh] bg-white rounded-t-[20px] sm:rounded-[20px] shadow-2xl flex flex-col overflow-hidden animate-sheet-up sm:animate-modal-pop">

            {{-- STATE 1: FORM PEMBAYARAN --}}
            <div id="paymentFormView" class="flex flex-col max-h-[90dvh]">
                {{-- Header dengan Tombol Kembali --}}
                <div class="px-5 py-3.5 border-b border-line flex items-center justify-between gap-3 shrink-0">
                    <button
                        type="button"
                        id="btnPaymentBack"
                        onclick="closePaymentPopup()"
                        class="min-h-[40px] px-3.5 rounded-xl border border-line bg-canvas hover:bg-line/40 text-ink text-xs sm:text-sm font-bold inline-flex items-center gap-1.5 cursor-pointer transition-colors"
                    >
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                        <span>Kembali</span>
                    </button>
                    <h3 class="text-base sm:text-lg font-extrabold text-ink">Pembayaran</h3>
                    <div class="w-10 shrink-0"></div>
                </div>

                {{-- Body Scrollable --}}
                <div class="flex-1 overflow-y-auto min-h-0 p-5 space-y-4">

                    {{-- Total Tagihan Besar di Atas Layar Pembayaran --}}
                    <div class="rounded-2xl bg-canvas border border-line p-4 text-center space-y-0.5">
                        <span class="text-xs font-bold text-sub uppercase tracking-wider block">Total Tagihan</span>
                        <div class="flex items-center justify-center">
                            <span id="payCashTotalText" class="text-3xl sm:text-4xl font-extrabold text-forest tabular-nums">
                                Rp 0
                            </span>
                        </div>
                    </div>

                    {{-- Pilihan Metode Bayar: Segmented Control Rapi (Cash | QRIS) --}}
                    <div class="space-y-1.5">
                        <span class="block text-xs font-bold text-sub uppercase tracking-wider">Pilih Metode Pembayaran</span>
                        <div class="grid grid-cols-2 gap-2 p-1 bg-canvas rounded-xl border border-line" role="radiogroup" aria-label="Metode pembayaran">
                            <button
                                type="button"
                                id="payMethodCard-cash"
                                onclick="selectPaymentMethod('cash')"
                                role="radio"
                                aria-checked="true"
                                class="min-h-[48px] px-3.5 rounded-lg border-2 border-forest bg-forest-soft text-forest text-sm font-extrabold flex items-center justify-center gap-2 cursor-pointer transition-all shadow-xs"
                            >
                                <i class="fa-solid fa-money-bill-wave text-base"></i>
                                <span>Cash</span>
                            </button>

                            <button
                                type="button"
                                id="payMethodCard-qris"
                                onclick="selectPaymentMethod('qris')"
                                role="radio"
                                aria-checked="false"
                                class="min-h-[48px] px-3.5 rounded-lg border border-transparent bg-transparent text-sub hover:text-ink text-sm font-bold flex items-center justify-center gap-2 cursor-pointer transition-all"
                            >
                                <i class="fa-solid fa-qrcode text-base"></i>
                                <span>QRIS</span>
                            </button>
                        </div>
                    </div>

                    {{-- PANEL METODE A: CASH --}}
                    <div id="paymentPanel-cash" class="space-y-4">
                        {{-- Input Uang Diterima --}}
                        <div class="space-y-1.5">
                            <label for="payCashReceivedInput" class="block text-xs sm:text-sm font-bold text-ink">
                                Uang Diterima
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-base sm:text-lg font-extrabold text-sub pointer-events-none">Rp</span>
                                <input
                                    type="text"
                                    inputmode="numeric"
                                    id="payCashReceivedInput"
                                    oninput="handleCashInput(this)"
                                    placeholder="0"
                                    class="w-full min-h-[52px] bg-white border-2 border-line focus:border-forest rounded-xl pl-12 pr-4 py-2 text-2xl sm:text-3xl font-extrabold text-ink text-right tabular-nums focus:outline-none transition-colors"
                                >
                            </div>

                            {{-- Tombol Cepat Nominal: Uang pas, 20.000, 50.000, 100.000 --}}
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-1">
                                <button
                                    type="button"
                                    onclick="setQuickCashAmount('exact')"
                                    class="min-h-[44px] px-2.5 rounded-xl border border-forest/30 bg-forest-soft hover:bg-forest hover:text-white text-forest text-xs sm:text-sm font-extrabold cursor-pointer transition-colors"
                                >
                                    Uang pas
                                </button>
                                <button
                                    type="button"
                                    onclick="setQuickCashAmount(20000)"
                                    class="min-h-[44px] px-2.5 rounded-xl border border-line bg-canvas hover:bg-forest-soft text-ink text-xs sm:text-sm font-extrabold tabular-nums cursor-pointer transition-colors"
                                >
                                    20.000
                                </button>
                                <button
                                    type="button"
                                    onclick="setQuickCashAmount(50000)"
                                    class="min-h-[44px] px-2.5 rounded-xl border border-line bg-canvas hover:bg-forest-soft text-ink text-xs sm:text-sm font-extrabold tabular-nums cursor-pointer transition-colors"
                                >
                                    50.000
                                </button>
                                <button
                                    type="button"
                                    onclick="setQuickCashAmount(100000)"
                                    class="min-h-[44px] px-2.5 rounded-xl border border-line bg-canvas hover:bg-forest-soft text-ink text-xs sm:text-sm font-extrabold tabular-nums cursor-pointer transition-colors"
                                >
                                    100.000
                                </button>
                            </div>
                        </div>

                        {{-- Kembalian Otomatis --}}
                        <div id="payCashChangeBox" class="rounded-xl border border-line bg-canvas p-3.5 flex items-baseline justify-between gap-3">
                            <span id="payCashChangeLabel" class="text-xs sm:text-sm font-semibold text-sub">Kembalian</span>
                            <span id="payCashChangeText" class="text-2xl sm:text-3xl font-extrabold text-forest tabular-nums text-right">
                                Rp 0
                            </span>
                        </div>
                    </div>

                    {{-- PANEL METODE B: QRIS --}}
                    <div id="paymentPanel-qris" class="hidden space-y-4">
                        {{-- Di HP/Portrait: vertikal rata tengah. Di Tablet Landscape: QRIS di kiri, nominal di kanan --}}
                        <div class="qris-landscape-grid flex flex-col items-center gap-4 text-center">
                            <div class="w-full flex justify-center">
                                @if($qrisImageUrl)
                                    <div class="w-full max-w-[280px] rounded-2xl border border-line bg-white p-3 flex items-center justify-center">
                                        <img
                                            src="{{ $qrisImageUrl }}"
                                            alt="QRIS Nucomu Cafe"
                                            class="w-full max-w-[260px] max-h-[260px] object-contain mx-auto"
                                        >
                                    </div>
                                @else
                                    <div class="w-full max-w-[280px] rounded-2xl border-2 border-dashed border-line bg-canvas p-6 text-center space-y-2">
                                        <i class="fa-solid fa-qrcode text-4xl text-forest"></i>
                                        <p class="text-sm font-bold text-ink">QRIS Nucomu Cafe</p>
                                        <p class="text-sm text-sub">Tunjukkan QRIS meja kasir ke pelanggan untuk dipindai.</p>
                                    </div>
                                @endif
                            </div>

                            <div class="w-full space-y-3">
                                <div class="rounded-2xl bg-canvas border border-line p-4">
                                    <span class="block text-sm font-semibold text-sub">Total bayar QRIS</span>
                                    <span id="payQrisTotalText" class="block text-2xl sm:text-3xl font-extrabold text-ink tabular-nums mt-1">
                                        Rp 0
                                    </span>
                                </div>

                                <p class="text-sm text-sub leading-relaxed">
                                    Cek pembayaran masuk dari pelanggan.
                                </p>
                                <p id="qrisSlipVerifiedNote" class="hidden"></p>
                            </div>
                        </div>

                        {{-- Checkbox Wajib Sebelum Tombol Aktif --}}
                        <label
                            for="payQrisConfirmCheck"
                            class="min-h-[54px] p-4 rounded-2xl border-2 border-line hover:border-forest bg-canvas flex items-center gap-3 cursor-pointer select-none"
                        >
                            <input
                                type="checkbox"
                                id="payQrisConfirmCheck"
                                onchange="updatePaymentPrimaryButton()"
                                class="w-6 h-6 rounded accent-[#1F6B4A] shrink-0 cursor-pointer"
                            >
                            <span class="text-sm sm:text-base font-bold text-ink">
                                Saya sudah cek pembayaran masuk
                            </span>
                        </label>
                    </div>

                    {{-- Pesan Error Server --}}
                    <div id="paymentErrorBox" class="hidden rounded-xl border border-danger/30 bg-danger-soft px-4 py-3 text-sm font-bold text-danger"></div>
                </div>

                {{-- Footer CTA Utama Menempel Di Bawah (Minimal 56px) --}}
                <div class="p-5 kasir-sheet-safe-bottom border-t border-line bg-white shrink-0">
                    <button
                        type="button"
                        id="btnPaymentConfirm"
                        onclick="submitKasirPayment()"
                        disabled
                        class="w-full min-h-[56px] rounded-xl bg-forest hover:bg-forest-dark disabled:bg-[#DCE2DE] disabled:text-muted text-white text-base font-extrabold flex items-center justify-center gap-2 cursor-pointer disabled:cursor-not-allowed transition-colors"
                    >
                        <span id="btnPaymentConfirmText">Selesaikan</span>
                    </button>
                </div>
            </div>

            {{-- STATE 2: LAYAR SUKSES TRANSAKSI / LIHAT DETAIL PESANAN --}}
            <div id="paymentSuccessView" class="hidden flex-col max-h-[90dvh] relative">
                {{-- Area Konten Scrollable (Tanpa scroll di dalam scroll) --}}
                <div class="flex-1 overflow-y-auto min-h-0 p-6 text-center space-y-5">
                    <div id="successIconContainer" class="w-16 h-16 rounded-full bg-forest-soft text-forest flex items-center justify-center mx-auto shrink-0">
                        <i id="successIcon" class="fa-solid fa-check text-3xl"></i>
                    </div>

                    <div class="space-y-1.5">
                        <h3 id="successTitleText" class="text-2xl font-extrabold text-ink">Berhasil!</h3>
                        <p id="successMessageText" class="text-base font-semibold text-sub leading-snug">
                            Pesanan #001 masuk ke menu Pesanan
                        </p>
                    </div>

                    <div class="rounded-2xl bg-canvas border border-line p-4 space-y-2.5 text-sm sm:text-base text-left">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sub">Jenis transaksi</span>
                            <span id="successChannelText" class="font-bold text-ink text-right">Makan di Cafe</span>
                        </div>
                        <div id="successServiceTypeRow" class="flex items-center justify-between gap-2">
                            <span class="text-sub">Layanan</span>
                            <span id="successServiceTypeText" class="font-bold text-ink text-right">Di Tempat</span>
                        </div>
                        <div id="successMethodRow" class="flex items-center justify-between gap-2">
                            <span class="text-sub">Metode bayar</span>
                            <span id="successMethodText" class="font-bold text-ink text-right">Cash</span>
                        </div>
                        <div class="flex items-center justify-between gap-2 pt-2 border-t border-line">
                            <span class="text-sub">Total</span>
                            <span id="successTotalText" class="text-lg font-extrabold text-ink tabular-nums text-right">Rp 0</span>
                        </div>
                        <div id="successCashSummary" class="space-y-2 pt-2 border-t border-line">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sub">Uang diterima</span>
                                <span id="successCashReceivedText" class="font-bold text-ink tabular-nums text-right">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sub">Kembalian</span>
                                <span id="successChangeText" class="text-lg font-extrabold text-forest tabular-nums text-right">Rp 0</span>
                            </div>
                        </div>

                        {{-- Daftar Item dan Catatan di Layar Sukses / Detail (Scroll internal dihapus) --}}
                        <div id="successItemsContainer" class="hidden space-y-2 pt-2.5 border-t border-line text-left">
                            <span class="text-xs font-bold text-sub uppercase tracking-wider block">Daftar Item</span>
                            <ul id="successItemsList" class="space-y-2 text-ink"></ul>
                        </div>
                    </div>
                </div>

                {{-- Footer Tombol Sticky Menempel di Bawah --}}
                <div class="sticky bottom-0 z-10 p-5 bg-white border-t border-line space-y-2.5 kasir-sheet-safe-bottom shrink-0 shadow-[0_-4px_12px_rgba(0,0,0,0.05)]">
                    {{-- Tombol Sekunder: Cetak Struk (Tinggi 56px, latar putih, border hijau, teks hijau) --}}
                    <button
                        type="button"
                        id="btnSuccessPrintReceipt"
                        onclick="handlePrintReceiptClick()"
                        class="w-full h-14 min-h-[56px] rounded-xl bg-white border-2 border-forest hover:bg-forest-soft text-forest text-base font-extrabold flex items-center justify-center gap-2 cursor-pointer transition-colors shadow-xs"
                    >
                        <i class="fa-solid fa-print text-base"></i>
                        <span>Cetak Struk</span>
                    </button>

                    {{-- Tombol Utama: Transaksi Baru (Tinggi 60px, hijau pekat) --}}
                    <button
                        type="button"
                        id="btnNewTransaction"
                        onclick="startNewTransaction()"
                        class="w-full h-[60px] min-h-[60px] rounded-xl bg-forest hover:bg-forest-dark text-white text-base font-extrabold flex items-center justify-center cursor-pointer transition-colors shadow-xs"
                    >
                        Transaksi Baru
                    </button>

                    {{-- Tombol Utama Alternatif pada mode Lihat Detail: Tutup (Tinggi 60px, hijau pekat) --}}
                    <button
                        type="button"
                        id="btnDetailClose"
                        onclick="closePaymentPopup()"
                        class="hidden w-full h-[60px] min-h-[60px] rounded-xl bg-forest hover:bg-forest-dark text-white text-base font-extrabold flex items-center justify-center cursor-pointer transition-colors shadow-xs"
                    >
                        Tutup
                    </button>

                    {{-- Tautan cetak lama disematkan tersembunyi untuk kompatibilitas tes --}}
                    <a id="btnSuccessReceiptLink" href="#" class="hidden" aria-hidden="true">Cetak Struk</a>
                </div>
            </div>

        </div>
    </div>

    {{-- =========================================================================
         MODAL BANTUAN KASIR (Batch C: Panduan 3 Langkah - Modal di Desktop/Tablet, Bottom Sheet di HP)
         ========================================================================= --}}
    <div
        id="kasirHelpModal"
        onclick="if (event.target === this) closeHelpModal()"
        class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-black/50 backdrop-blur-[2px] p-0 sm:p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="kasirHelpModalTitle"
    >
        <div class="w-full sm:max-w-md max-h-[88dvh] bg-white rounded-t-[20px] sm:rounded-[20px] shadow-2xl flex flex-col overflow-hidden animate-sheet-up sm:animate-modal-pop">
            {{-- Header Modal --}}
            <div class="p-4 sm:p-5 border-b border-line flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2.5">
                    <span class="w-10 h-10 rounded-xl bg-forest-soft text-forest flex items-center justify-center font-extrabold text-lg shrink-0">
                        <i class="fa-solid fa-question"></i>
                    </span>
                    <div>
                        <h3 id="kasirHelpModalTitle" class="text-base sm:text-lg font-extrabold text-ink leading-snug">Panduan Kasir</h3>
                        <p class="text-xs sm:text-sm text-sub">Cara cepat menggunakan aplikasi</p>
                    </div>
                </div>
                <button
                    type="button"
                    onclick="closeHelpModal()"
                    aria-label="Tutup bantuan"
                    class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-xl bg-canvas text-ink flex items-center justify-center cursor-pointer shrink-0 hover:bg-line/40 transition-colors"
                >
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            {{-- Isi Panduan 3 Langkah --}}
            <div class="p-5 overflow-y-auto space-y-3.5 text-sm text-ink flex-1">
                {{-- Langkah 1 --}}
                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl border border-line bg-canvas/60">
                    <span class="w-8 h-8 rounded-full bg-forest text-white font-extrabold text-sm flex items-center justify-center shrink-0">1</span>
                    <div class="space-y-1 min-w-0">
                        <h4 class="font-extrabold text-base text-ink">Transaksi</h4>
                        <p class="text-sm text-sub leading-relaxed">
                            Pilih jenis transaksi (Makan di Cafe atau Zendo), ketuk menu untuk menambah pesanan ke keranjang, lalu tekan tombol <strong>Bayar</strong>.
                        </p>
                    </div>
                </div>

                {{-- Langkah 2 --}}
                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl border border-line bg-canvas/60">
                    <span class="w-8 h-8 rounded-full bg-forest text-white font-extrabold text-sm flex items-center justify-center shrink-0">2</span>
                    <div class="space-y-1 min-w-0">
                        <h4 class="font-extrabold text-base text-ink">Stok Makanan</h4>
                        <p class="text-sm text-sub leading-relaxed">
                            Tekan tombol <strong>+</strong> atau <strong>-</strong> (atau ketuk angka stok) untuk mengubah jumlah stok hari ini. Tersimpan otomatis.
                        </p>
                    </div>
                </div>

                {{-- Langkah 3 --}}
                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl border border-line bg-canvas/60">
                    <span class="w-8 h-8 rounded-full bg-forest text-white font-extrabold text-sm flex items-center justify-center shrink-0">3</span>
                    <div class="space-y-1 min-w-0">
                        <h4 class="font-extrabold text-base text-ink">Pesanan</h4>
                        <p class="text-sm text-sub leading-relaxed">
                            Ketuk tombol <strong>Mulai Proses</strong> saat pesanan mulai disiapkan, lalu ketuk <strong>Tandai Selesai</strong> setelah pesanan diserahkan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Footer: Tombol Mengerti Besar --}}
            <div class="p-4 sm:p-5 kasir-sheet-safe-bottom border-t border-line bg-white shrink-0">
                <button
                    type="button"
                    onclick="closeHelpModal()"
                    class="w-full min-h-[56px] rounded-xl bg-forest hover:bg-forest-dark text-white text-base font-extrabold flex items-center justify-center cursor-pointer transition-colors shadow-xs"
                >
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    {{-- =========================================================================
         MODAL PILIH VARIAN MENU (Hanya muncul untuk menu yang punya opsi/varian)
         ========================================================================= --}}
    <div
        id="kasirVariantModal"
        onclick="if (event.target === this) closeVariantModal()"
        class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-black/50 backdrop-blur-[2px] p-0 sm:p-4"
    >
        <div class="w-full sm:max-w-md max-h-[88dvh] bg-white rounded-t-[20px] sm:rounded-[20px] shadow-2xl flex flex-col overflow-hidden animate-sheet-up sm:animate-modal-pop">
            <div class="p-4 border-b border-line flex items-center justify-between gap-3 shrink-0">
                <div class="min-w-0">
                    <h3 id="variantModalTitle" class="text-base font-extrabold text-ink truncate">Nama Menu</h3>
                    <p id="variantModalPrice" class="text-sm font-bold text-forest tabular-nums">Rp 0</p>
                </div>
                <button
                    type="button"
                    onclick="closeVariantModal()"
                    aria-label="Tutup pilihan varian"
                    class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-xl bg-canvas text-ink flex items-center justify-center cursor-pointer shrink-0"
                >
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            <div id="variantModalBody" class="p-4 overflow-y-auto min-h-0 space-y-4 flex-1"></div>

            <div class="p-4 kasir-sheet-safe-bottom border-t border-line bg-white flex items-center gap-3 shrink-0">
                <div class="flex items-center gap-2 bg-canvas rounded-xl p-1">
                    <button
                        type="button"
                        onclick="adjustVariantQty(-1)"
                        aria-label="Kurangi jumlah"
                        class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-lg bg-white border border-line text-ink text-lg font-extrabold flex items-center justify-center cursor-pointer"
                    >-</button>
                    <span id="variantModalQty" class="min-w-[28px] text-center text-base font-extrabold text-ink tabular-nums">1</span>
                    <button
                        type="button"
                        onclick="adjustVariantQty(1)"
                        aria-label="Tambah jumlah"
                        class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-lg bg-white border border-line text-ink text-lg font-extrabold flex items-center justify-center cursor-pointer"
                    >+</button>
                </div>

                <button
                    type="button"
                    onclick="confirmAddVariantItem()"
                    class="flex-1 min-h-[56px] px-4 rounded-xl bg-forest hover:bg-forest-dark text-white text-sm sm:text-base font-extrabold cursor-pointer tabular-nums"
                >
                    <span id="variantConfirmBtnText">Tambah • Rp 0</span>
                </button>
            </div>
        </div>
    </div>

    {{-- =========================================================================
         MODAL KONFIRMASI PINDAH TAB (Saat Keranjang Masih Berisi)
         ========================================================================= --}}
    <div
        id="kasirTabSwitchConfirmModal"
        onclick="if (event.target === this) closeTabSwitchConfirmModal()"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-[2px] p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="tabSwitchConfirmTitle"
    >
        <div class="w-full max-w-sm bg-white rounded-[20px] p-5 shadow-2xl space-y-4 animate-modal-pop">
            <div class="w-12 h-12 rounded-2xl bg-forest-soft text-forest flex items-center justify-center">
                <i class="fa-solid fa-cart-shopping text-xl"></i>
            </div>
            <div class="space-y-1.5">
                <h3 id="tabSwitchConfirmTitle" class="text-lg font-extrabold text-ink leading-snug">
                    Keranjang masih berisi pesanan. Pindah halaman?
                </h3>
                <p class="text-sm text-sub leading-relaxed">
                    Pesanan yang ada di keranjang belum selesai dibayar. Anda dapat tetap di sini atau melanjutkan pindah halaman tanpa kehilangan keranjang.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-3 pt-1">
                <button
                    type="button"
                    onclick="confirmTabSwitch()"
                    class="min-h-[48px] px-4 rounded-xl bg-canvas border border-line text-ink text-sm font-bold cursor-pointer hover:bg-line/40 transition-colors"
                >
                    Pindah
                </button>
                <button
                    type="button"
                    onclick="closeTabSwitchConfirmModal()"
                    class="min-h-[48px] px-4 rounded-xl bg-forest hover:bg-forest-dark text-white text-sm font-bold cursor-pointer transition-colors shadow-xs"
                >
                    Tetap di sini
                </button>
            </div>
        </div>
    </div>

    {{-- =========================================================================
         MODAL KONFIRMASI CASH BERLEBIH (> 10x Total Tagihan)
         ========================================================================= --}}
    <div
        id="kasirExcessCashModal"
        onclick="if (event.target === this) closeExcessCashModal()"
        class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/50 backdrop-blur-[2px] p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="excessCashModalTitle"
    >
        <div class="w-full max-w-sm bg-white rounded-[20px] p-5 shadow-2xl space-y-4 animate-modal-pop">
            <div class="w-12 h-12 rounded-2xl bg-warning-soft text-warning flex items-center justify-center">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            </div>
            <div class="space-y-1.5">
                <h3 id="excessCashModalTitle" class="text-lg font-extrabold text-ink leading-snug">
                    Uang diterima Rp 0, benar?
                </h3>
                <p id="excessCashModalDesc" class="text-sm text-sub leading-relaxed">
                    Jumlah uang diterima lebih dari 10 kali total tagihan. Pastikan nominal uang tunai sudah tepat sebelum transaksi disimpan.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-3 pt-1">
                <button
                    type="button"
                    onclick="fixExcessCash()"
                    class="min-h-[48px] px-4 rounded-xl bg-canvas border border-line text-ink text-sm font-bold cursor-pointer hover:bg-line/40 transition-colors"
                >
                    Perbaiki
                </button>
                <button
                    type="button"
                    onclick="confirmExcessCashAndSubmit()"
                    class="min-h-[48px] px-4 rounded-xl bg-forest hover:bg-forest-dark text-white text-sm font-bold cursor-pointer transition-colors shadow-xs"
                >
                    Ya, benar
                </button>
            </div>
        </div>
    </div>

    {{-- =========================================================================
         MODAL KONFIRMASI KOSONGKAN KERANJANG (Aksi Berbahaya Wajib Konfirmasi)
         ========================================================================= --}}
    <div
        id="kasirConfirmClearModal"
        onclick="if (event.target === this) closeClearCartConfirm()"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-[2px] p-4"
    >
        <div class="w-full max-w-sm bg-white rounded-[20px] p-5 shadow-2xl space-y-4 animate-modal-pop">
            <div class="space-y-1.5">
                <h3 class="text-lg font-extrabold text-ink">Kosongkan keranjang?</h3>
                <p class="text-sm text-sub leading-relaxed">
                    Semua menu yang sudah dimasukkan ke keranjang akan dihapus.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-3 pt-1">
                <button
                    type="button"
                    onclick="closeClearCartConfirm()"
                    class="min-h-[48px] px-4 rounded-xl bg-canvas border border-line text-ink text-sm font-bold cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="button"
                    onclick="confirmClearCart()"
                    class="min-h-[48px] px-4 rounded-xl bg-danger text-white text-sm font-bold cursor-pointer"
                >
                    Ya, Kosongkan
                </button>
            </div>
        </div>
    </div>

    {{-- =========================================================================
         TOAST UMPAN BALIK JELAS
         ========================================================================= --}}
    <div
        id="kasirToastContainer"
        aria-live="polite"
        class="fixed z-[60] pointer-events-none flex flex-col items-center gap-2 bottom-20 left-1/2 -translate-x-1/2 w-[calc(100%-32px)] max-w-sm md:bottom-6 md:left-[calc((100vw-350px)/2)] lg:left-[calc((100vw-380px)/2)] xl:left-[calc((100vw-420px)/2)] md:max-w-md"
    ></div>

    {{-- =========================================================================
         VANILLA JAVASCRIPT MURNI (Tanpa Alpine.js / React)
         ========================================================================= --}}
    <script>
        (function () {
            'use strict';

            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const ROUTES = {
                storeOrder: @json(route('kasir.orders.store')),
                lookupOrder: @json(route('kasir.orders.lookup')),
                updateStock: @json(route('kasir.stock.update')),
                sync: @json(route('kasir.sync')),
                syncData: @json(route('kasir.sync')),
                recap: @json(route('kasir.orders.recap')),
                login: @json(route('kasir.login')),
            };

            function handleKasirUnauthorized(res, errBox = null) {
                if (!res || (res.status !== 401 && res.status !== 419)) {
                    return false;
                }
                const msg = res.status === 419
                    ? 'Sesi halaman kedaluwarsa. Memuat ulang halaman...'
                    : 'Sesi kasir tidak valid atau sudah berakhir. Mengalihkan ke halaman login kasir...';
                if (errBox) {
                    errBox.textContent = msg;
                    errBox.classList.remove('hidden');
                }
                showToast(msg, 'error');
                setTimeout(() => {
                    window.location.href = res.status === 419 ? window.location.href : ROUTES.login;
                }, 900);
                return true;
            }

            const STORAGE_KEY = 'nucomu_kasir_draft_v1';
            const INITIAL_TAB = @json($activeTab);
            const INITIAL_SCANNED_ORDER = @json($scannedOrderPayload);
            let cafeOperatingStatus = @json($cafeOperatingStatus);
            let cafeClockOffsetMs = (cafeOperatingStatus && cafeOperatingStatus.server_timestamp)
                ? (Number(cafeOperatingStatus.server_timestamp) * 1000) - Date.now()
                : 0;
            let lastBoundarySyncPhase = null;

            // State global kasir
            const catalogMap = @json($catalogJsMap);
            let recentOrders = @json($recentOrdersPayload);

            let activeTab = INITIAL_TAB || 'transaksi';
            let activeCategory = 'semua';
            let transactionChannel = 'direct'; // 'direct' (Makan di Cafe) | 'zendo'
            let serviceType = 'dine_in'; // 'dine_in' (Di Tempat) | 'takeaway' (Bawa Pulang)
            let scannedOrder = null; // { id, code, table_number, customer_name }
            let cart = []; // [{ key, menu_id, menu_name, unit_price, qty, options, notes }]

            // Data Pengaturan Cafe untuk Struk Cetak
            const CAFE_INFO = {
                name: @json($receiptCafeName),
                address: @json($receiptAddress),
                phone: @json($receiptPhone),
                cashierName: @json($cashierName),
            };
            let currentReceiptOrder = null;

            // State UX Batch A
            let pendingTabSwitchTarget = null;
            let isExcessCashConfirmed = false;
            let isOffline = typeof navigator !== 'undefined' && !navigator.onLine;
            let isSoundMuted = localStorage.getItem('nucomu_kasir_sound_muted') === 'true';
            let audioCtx = null;
            let userHasInteracted = false;
            const cashierCreatedOrderIds = new Set();
            const knownOrderIds = new Set();
            let onlineBannerDismissTimer = null;

            // State modal pembayaran
            let selectedPaymentMethod = 'cash'; // 'cash' | 'qris'
            let cashReceivedAmount = 0;
            let isSubmittingPayment = false;

            // State modal varian
            let activeVariantMenuId = null;
            let activeVariantQty = 1;
            let activeVariantSelected = [];

            // State scanner kamera
            let barcodeScannerMode = 'order'; // 'order' | 'qris_slip'
            let html5QrInstance = null;
            let torchEnabled = false;
            let isProcessingBarcode = false;

            // Expose flag for modal backdrop guard
            Object.defineProperty(window, 'isSubmittingPayment', {
                get: () => isSubmittingPayment,
            });

            // -----------------------------------------------------------------
            // Helpers
            // -----------------------------------------------------------------
            function formatRupiah(amount) {
                const num = Math.max(0, Math.round(Number(amount) || 0));
                return 'Rp ' + num.toLocaleString('id-ID');
            }

            function formatPlainNumber(amount) {
                const num = Math.max(0, Math.round(Number(amount) || 0));
                return num.toLocaleString('id-ID');
            }

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            // -----------------------------------------------------------------
            // Real-Time Jam Operasional Kafe (WIB) & Kunci Toleransi 10 Menit
            // -----------------------------------------------------------------
            function pad2(num) {
                return String(Math.max(0, Math.floor(num))).padStart(2, '0');
            }

            function getServerNowSec() {
                return Math.floor((Date.now() + cafeClockOffsetMs) / 1000);
            }

            function formatWibClockFromEpochSec(epochSec) {
                const wib = new Date((epochSec + (7 * 3600)) * 1000);
                return `${pad2(wib.getUTCHours())}:${pad2(wib.getUTCMinutes())}:${pad2(wib.getUTCSeconds())}`;
            }

            function formatCountdownMmSs(totalSeconds) {
                const s = Math.max(0, Math.floor(Number(totalSeconds) || 0));
                const mins = Math.floor(s / 60);
                const secs = s % 60;
                return `${pad2(mins)}:${pad2(secs)}`;
            }

            function isCafeOpenForTransaction() {
                if (!cafeOperatingStatus || typeof cafeOperatingStatus !== 'object') return true;
                return Boolean(cafeOperatingStatus.can_transact);
            }

            function canUpdateOrderStatusNow() {
                if (!cafeOperatingStatus || typeof cafeOperatingStatus !== 'object') return true;
                return Boolean(cafeOperatingStatus.can_update_order_status);
            }

            function getCafeTransactionClosedMessage() {
                if (!cafeOperatingStatus) return 'Kafe sedang tutup. Transaksi baru dikunci.';
                if (cafeOperatingStatus.is_grace_period) {
                    const closeStr = cafeOperatingStatus.close_time || '22:00';
                    const graceEndStr = cafeOperatingStatus.grace_end_time || '';
                    const graceMins = cafeOperatingStatus.grace_minutes || 10;
                    return `Kafe sudah tutup pukul ${closeStr} WIB. Transaksi baru dikunci; masa toleransi ${graceMins} menit hanya untuk menyelesaikan pesanan aktif hingga ${graceEndStr} WIB.`;
                }
                return cafeOperatingStatus.status_message || 'Kafe sedang tutup. Transaksi dikunci.';
            }

            function getCafeOrderLockMessage() {
                if (!cafeOperatingStatus) return 'Kafe sudah tutup. Perubahan status pesanan dikunci.';
                if (cafeOperatingStatus.phase === 'closed_after_grace') {
                    const closeStr = cafeOperatingStatus.close_time || '22:00';
                    const graceEndStr = cafeOperatingStatus.grace_end_time || '';
                    const graceMins = cafeOperatingStatus.grace_minutes || 10;
                    const nextOpen = cafeOperatingStatus.next_open_label || 'jam buka berikutnya';
                    return `Waktu toleransi ${graceMins} menit setelah tutup (${closeStr} WIB) berakhir pukul ${graceEndStr} WIB. Status pesanan dikunci hingga ${nextOpen}.`;
                }
                return cafeOperatingStatus.status_message || 'Kafe sedang tutup. Status pesanan dikunci.';
            }

            function renderOperatingHoursUI() {
                const st = cafeOperatingStatus || {};
                const phase = st.phase || 'open';
                const isOpen = Boolean(st.is_open);
                const isGrace = Boolean(st.is_grace_period);
                const canTransact = Boolean(st.can_transact);
                const canUpdateOrders = Boolean(st.can_update_order_status);
                const secsToClose = st.seconds_until_close !== null && st.seconds_until_close !== undefined
                    ? Number(st.seconds_until_close)
                    : null;
                const secsToGraceEnd = st.seconds_until_grace_end !== null && st.seconds_until_grace_end !== undefined
                    ? Number(st.seconds_until_grace_end)
                    : null;
                const isClosingSoon = isOpen && secsToClose !== null && secsToClose <= 900;

                // 1. Header live clock pill
                const pill = document.getElementById('kasirHeaderHoursPill');
                const dot = document.getElementById('kasirHeaderHoursDot');
                const clockText = document.getElementById('kasirHeaderClockText');
                const phaseText = document.getElementById('kasirHeaderPhaseText');

                if (clockText) {
                    clockText.textContent = `${formatWibClockFromEpochSec(getServerNowSec())} WIB`;
                }
                if (pill && dot && phaseText) {
                    pill.title = st.status_message || 'Status operasional kafe real-time (WIB)';
                    if (isOpen) {
                        pill.className = isClosingSoon
                            ? 'hidden lg:inline-flex items-center gap-2 h-10 px-3 rounded-xl border border-warning/40 bg-warning-soft text-amber-950 text-xs font-bold shrink-0 tabular-nums transition-colors'
                            : 'hidden lg:inline-flex items-center gap-2 h-10 px-3 rounded-xl border border-line bg-canvas text-ink text-xs font-bold shrink-0 tabular-nums transition-colors';
                        dot.className = isClosingSoon
                            ? 'w-2 h-2 rounded-full bg-warning animate-pulse shrink-0'
                            : 'w-2 h-2 rounded-full bg-forest animate-pulse shrink-0';
                        phaseText.textContent = isClosingSoon
                            ? `Tutup dlm ${formatCountdownMmSs(secsToClose)}`
                            : `Tutup ${st.close_time || '21:00'}`;
                    } else if (isGrace) {
                        pill.className = 'hidden lg:inline-flex items-center gap-2 h-10 px-3 rounded-xl border border-warning/40 bg-warning-soft text-amber-950 text-xs font-bold shrink-0 tabular-nums transition-colors';
                        dot.className = 'w-2 h-2 rounded-full bg-warning animate-pulse shrink-0';
                        phaseText.textContent = `Toleransi ${formatCountdownMmSs(secsToGraceEnd || 0)}`;
                    } else {
                        pill.className = 'hidden lg:inline-flex items-center gap-2 h-10 px-3 rounded-xl border border-danger/30 bg-danger-soft text-danger text-xs font-bold shrink-0 tabular-nums transition-colors';
                        dot.className = 'w-2 h-2 rounded-full bg-danger shrink-0';
                        phaseText.textContent = 'Kafe Tutup';
                    }
                }

                // 2. Global operating banner
                const banner = document.getElementById('kasirOperatingBanner');
                const bannerIcon = document.getElementById('kasirOperatingBannerIcon');
                const bannerText = document.getElementById('kasirOperatingBannerText');
                const countdownBadge = document.getElementById('kasirOperatingCountdownBadge');
                const countdownText = document.getElementById('kasirOperatingCountdownText');
                const goToPesananBtn = document.getElementById('btnBannerGoToPesanan');

                if (banner) {
                    const showBanner = !isOpen || isClosingSoon;
                    banner.classList.toggle('hidden', !showBanner);
                    banner.classList.toggle('flex', showBanner);

                    if (showBanner) {
                        if (isGrace) {
                            banner.className = 'flex w-full px-3 sm:px-6 py-2.5 border-b items-center justify-between gap-3 text-xs sm:text-sm font-bold shrink-0 bg-warning-soft border-warning/30 text-amber-950';
                            if (bannerIcon) bannerIcon.className = 'fa-solid fa-hourglass-half text-warning text-sm sm:text-base shrink-0';
                            if (bannerText) {
                                bannerText.textContent = `Kafe sudah tutup pukul ${st.close_time || '22:00'} WIB. Transaksi baru dikunci; toleransi ${st.grace_minutes || 10} menit s.d. ${st.grace_end_time || ''} WIB untuk menyelesaikan pesanan aktif.`;
                            }
                            if (countdownBadge && countdownText) {
                                countdownBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-extrabold tabular-nums bg-amber-950/10 text-amber-950';
                                countdownText.textContent = `Tersisa ${formatCountdownMmSs(secsToGraceEnd || 0)}`;
                            }
                            if (goToPesananBtn) {
                                const showBtn = activeTab !== 'pesanan';
                                goToPesananBtn.classList.toggle('hidden', !showBtn);
                                goToPesananBtn.classList.toggle('inline-flex', showBtn);
                            }
                        } else if (isClosingSoon) {
                            banner.className = 'flex w-full px-3 sm:px-6 py-2.5 border-b items-center justify-between gap-3 text-xs sm:text-sm font-bold shrink-0 bg-amber-50 border-amber-200 text-amber-900';
                            if (bannerIcon) bannerIcon.className = 'fa-solid fa-clock text-amber-600 text-sm sm:text-base shrink-0';
                            if (bannerText) {
                                bannerText.textContent = `Perhatian: Kafe akan tutup pukul ${st.close_time || '22:00'} WIB (otomatis kunci transaksi tepat jam tutup, toleransi ${st.grace_minutes || 10} menit untuk pesanan aktif).`;
                            }
                            if (countdownBadge && countdownText) {
                                countdownBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-extrabold tabular-nums bg-amber-900/10 text-amber-900';
                                countdownText.textContent = formatCountdownMmSs(secsToClose || 0);
                            }
                            if (goToPesananBtn) {
                                goToPesananBtn.classList.add('hidden');
                                goToPesananBtn.classList.remove('inline-flex');
                            }
                        } else {
                            banner.className = 'flex w-full px-3 sm:px-6 py-2.5 border-b items-center justify-between gap-3 text-xs sm:text-sm font-bold shrink-0 bg-danger text-white border-danger';
                            if (bannerIcon) bannerIcon.className = 'fa-solid fa-store-slash text-white text-sm sm:text-base shrink-0';
                            if (bannerText) {
                                bannerText.textContent = getCafeOrderLockMessage();
                            }
                            if (countdownBadge) {
                                countdownBadge.classList.add('hidden');
                                countdownBadge.classList.remove('inline-flex');
                            }
                            if (goToPesananBtn) {
                                goToPesananBtn.classList.add('hidden');
                                goToPesananBtn.classList.remove('inline-flex');
                            }
                        }
                    }

                    const bannerHeight = showBanner ? banner.offsetHeight : 0;
                    document.documentElement.style.setProperty('--kasir-operating-banner-h', `${bannerHeight}px`);
                }

                // 3. Transaksi Cart Lock Notices (Desktop & Mobile) & Menu Grid Dimming
                const lockMsg = getCafeTransactionClosedMessage();
                const dLock = document.getElementById('desktopTransaksiLockNotice');
                const dLockTxt = document.getElementById('desktopTransaksiLockText');
                const mLock = document.getElementById('mobileTransaksiLockNotice');
                const mLockTxt = document.getElementById('mobileTransaksiLockText');
                const menuGrid = document.getElementById('kasirMenuGrid');

                if (dLock) {
                    dLock.classList.toggle('hidden', canTransact);
                    dLock.classList.toggle('flex', !canTransact);
                }
                if (dLockTxt && !canTransact) dLockTxt.textContent = lockMsg;

                if (mLock) {
                    mLock.classList.toggle('hidden', canTransact);
                    mLock.classList.toggle('flex', !canTransact);
                }
                if (mLockTxt && !canTransact) mLockTxt.textContent = lockMsg;

                if (menuGrid) {
                    menuGrid.classList.toggle('opacity-60', !canTransact);
                }

                // 4. Pesanan Tab Notice (Grace Period Countdown / Full Lock)
                const pesananNotice = document.getElementById('pesananOperatingNotice');
                const pesananNoticeIcon = document.getElementById('pesananOperatingNoticeIcon');
                const pesananNoticeText = document.getElementById('pesananOperatingNoticeText');
                const pesananCountdownPill = document.getElementById('pesananGraceCountdownPill');
                const pesananCountdownText = document.getElementById('pesananGraceCountdownText');

                if (pesananNotice) {
                    const showPesananNotice = isGrace || !canUpdateOrders;
                    pesananNotice.classList.toggle('hidden', !showPesananNotice);
                    pesananNotice.classList.toggle('flex', showPesananNotice);

                    if (showPesananNotice) {
                        if (isGrace) {
                            pesananNotice.className = 'flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 rounded-xl px-4 py-3 text-xs sm:text-sm font-bold border shadow-2xs bg-warning-soft border-warning/35 text-amber-950';
                            if (pesananNoticeIcon) pesananNoticeIcon.className = 'fa-solid fa-hourglass-half text-warning text-base shrink-0 mt-0.5 sm:mt-0';
                            if (pesananNoticeText) {
                                pesananNoticeText.textContent = `Kafe sudah tutup (${st.close_time || '22:00'} WIB). Gunakan waktu toleransi ${st.grace_minutes || 10} menit (s.d. ${st.grace_end_time || ''} WIB) untuk menyelesaikan pesanan yang belum terselesaikan.`;
                            }
                            if (pesananCountdownPill && pesananCountdownText) {
                                pesananCountdownPill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-950 text-white text-xs font-extrabold tabular-nums shrink-0 self-start sm:self-auto';
                                pesananCountdownText.textContent = formatCountdownMmSs(secsToGraceEnd || 0);
                            }
                        } else {
                            pesananNotice.className = 'flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 rounded-xl px-4 py-3 text-xs sm:text-sm font-bold border shadow-2xs bg-danger-soft border-danger/30 text-danger';
                            if (pesananNoticeIcon) pesananNoticeIcon.className = 'fa-solid fa-lock text-danger text-base shrink-0 mt-0.5 sm:mt-0';
                            if (pesananNoticeText) {
                                pesananNoticeText.textContent = getCafeOrderLockMessage();
                            }
                            if (pesananCountdownPill) {
                                pesananCountdownPill.classList.add('hidden');
                                pesananCountdownPill.classList.remove('inline-flex');
                            }
                        }
                    }
                }
            }

            function applyCafeOperatingStatus(newStatus) {
                if (!newStatus || typeof newStatus !== 'object') return;
                const prevPhase = cafeOperatingStatus ? cafeOperatingStatus.phase : null;
                const prevCanTransact = cafeOperatingStatus ? Boolean(cafeOperatingStatus.can_transact) : null;
                const prevCanUpdate = cafeOperatingStatus ? Boolean(cafeOperatingStatus.can_update_order_status) : null;

                cafeOperatingStatus = { ...newStatus };
                if (newStatus.server_timestamp) {
                    cafeClockOffsetMs = (Number(newStatus.server_timestamp) * 1000) - Date.now();
                }

                renderOperatingHoursUI();

                if (
                    prevPhase !== cafeOperatingStatus.phase
                    || prevCanTransact !== Boolean(cafeOperatingStatus.can_transact)
                    || prevCanUpdate !== Boolean(cafeOperatingStatus.can_update_order_status)
                ) {
                    updateCartUI();
                    updatePaymentPrimaryButton();
                    renderOrdersTab();
                }
            }

            function tickCafeOperatingStatus() {
                if (!cafeOperatingStatus || typeof cafeOperatingStatus !== 'object') return;

                const nowSec = getServerNowSec();
                const openTs = cafeOperatingStatus.open_at_timestamp ? Number(cafeOperatingStatus.open_at_timestamp) : null;
                const closeTs = cafeOperatingStatus.close_at_timestamp ? Number(cafeOperatingStatus.close_at_timestamp) : null;
                const graceEndTs = cafeOperatingStatus.grace_end_at_timestamp ? Number(cafeOperatingStatus.grace_end_at_timestamp) : null;
                const prevPhase = cafeOperatingStatus.phase || 'open';

                if (cafeOperatingStatus.phase === 'open' && closeTs !== null) {
                    const diffClose = closeTs - nowSec;
                    if (diffClose <= 0) {
                        if (graceEndTs !== null && nowSec < graceEndTs) {
                            cafeOperatingStatus.phase = 'grace_period';
                            cafeOperatingStatus.is_open = false;
                            cafeOperatingStatus.is_grace_period = true;
                            cafeOperatingStatus.is_fully_closed = false;
                            cafeOperatingStatus.can_transact = false;
                            cafeOperatingStatus.can_update_order_status = true;
                            cafeOperatingStatus.seconds_until_close = null;
                            cafeOperatingStatus.minutes_until_close = null;
                            cafeOperatingStatus.seconds_until_grace_end = graceEndTs - nowSec;
                            cafeOperatingStatus.minutes_until_grace_end = Math.ceil((graceEndTs - nowSec) / 60);
                        } else {
                            cafeOperatingStatus.phase = 'closed_after_grace';
                            cafeOperatingStatus.is_open = false;
                            cafeOperatingStatus.is_grace_period = false;
                            cafeOperatingStatus.is_fully_closed = true;
                            cafeOperatingStatus.can_transact = false;
                            cafeOperatingStatus.can_update_order_status = false;
                            cafeOperatingStatus.seconds_until_close = null;
                            cafeOperatingStatus.seconds_until_grace_end = 0;
                        }
                    } else {
                        cafeOperatingStatus.seconds_until_close = diffClose;
                        cafeOperatingStatus.minutes_until_close = Math.ceil(diffClose / 60);
                    }
                } else if (cafeOperatingStatus.phase === 'grace_period' && graceEndTs !== null) {
                    const diffGrace = graceEndTs - nowSec;
                    if (diffGrace <= 0) {
                        cafeOperatingStatus.phase = 'closed_after_grace';
                        cafeOperatingStatus.is_open = false;
                        cafeOperatingStatus.is_grace_period = false;
                        cafeOperatingStatus.is_fully_closed = true;
                        cafeOperatingStatus.can_transact = false;
                        cafeOperatingStatus.can_update_order_status = false;
                        cafeOperatingStatus.seconds_until_grace_end = 0;
                        cafeOperatingStatus.minutes_until_grace_end = 0;
                    } else {
                        cafeOperatingStatus.seconds_until_grace_end = diffGrace;
                        cafeOperatingStatus.minutes_until_grace_end = Math.ceil(diffGrace / 60);
                    }
                } else if (cafeOperatingStatus.phase === 'closed_before_open' && openTs !== null && nowSec >= openTs && (closeTs === null || nowSec < closeTs)) {
                    cafeOperatingStatus.phase = 'open';
                    cafeOperatingStatus.is_open = true;
                    cafeOperatingStatus.is_grace_period = false;
                    cafeOperatingStatus.is_fully_closed = false;
                    cafeOperatingStatus.can_transact = true;
                    cafeOperatingStatus.can_update_order_status = true;
                    if (closeTs !== null) {
                        cafeOperatingStatus.seconds_until_close = closeTs - nowSec;
                        cafeOperatingStatus.minutes_until_close = Math.ceil((closeTs - nowSec) / 60);
                    }
                }

                renderOperatingHoursUI();

                if (prevPhase !== cafeOperatingStatus.phase) {
                    if (cafeOperatingStatus.phase === 'grace_period') {
                        showToast(
                            `Kafe tutup pukul ${cafeOperatingStatus.close_time || '22:00'} WIB. Transaksi baru dikunci; masa toleransi 10 menit untuk menyelesaikan pesanan aktif.`,
                            'warning'
                        );
                        playNewOrderSound();
                    } else if (cafeOperatingStatus.phase === 'closed_after_grace') {
                        showToast(
                            'Masa toleransi 10 menit berakhir. Semua transaksi dan perubahan status pesanan kini dikunci.',
                            'error'
                        );
                    } else if (cafeOperatingStatus.phase === 'open') {
                        showToast('Kafe sudah buka! Kasir siap menerima transaksi.', 'success');
                    }

                    updateCartUI();
                    updatePaymentPrimaryButton();
                    renderOrdersTab();

                    if (lastBoundarySyncPhase !== cafeOperatingStatus.phase) {
                        lastBoundarySyncPhase = cafeOperatingStatus.phase;
                        pollOrdersUpdate(false);
                    }
                }
            }

            let activeToastTimer = null;

            function dismissActiveToast() {
                if (activeToastTimer) {
                    clearTimeout(activeToastTimer);
                    activeToastTimer = null;
                }
                const container = document.getElementById('kasirToastContainer');
                if (container) {
                    container.innerHTML = '';
                }
            }

            function updateToastContainerPosition() {
                const container = document.getElementById('kasirToastContainer');
                if (!container) return;
                if (activeTab === 'transaksi') {
                    container.className = 'fixed z-[60] pointer-events-none flex flex-col items-center gap-2 bottom-20 left-1/2 -translate-x-1/2 w-[calc(100%-32px)] max-w-sm md:bottom-6 md:left-[calc((100vw-350px)/2)] lg:left-[calc((100vw-380px)/2)] xl:left-[calc((100vw-420px)/2)] md:max-w-md';
                } else {
                    container.className = 'fixed z-[60] pointer-events-none flex flex-col items-center gap-2 bottom-6 left-1/2 -translate-x-1/2 w-[calc(100%-32px)] max-w-sm md:max-w-md';
                }
            }

            function triggerCartFeedback(menuId, itemKey) {
                // a) Badge jumlah di pojok kartu menu memantul singkat (scale 1 -> 1.25 -> 1, 200ms)
                if (menuId) {
                    const badge = document.getElementById(`menuCardQtyBadge-${menuId}`);
                    if (badge) {
                        badge.classList.remove('badge-bounce');
                        void badge.offsetWidth;
                        badge.classList.add('badge-bounce');
                        setTimeout(() => {
                            badge.classList.remove('badge-bounce');
                        }, 250);
                    }
                }

                // b) Baris item di keranjang yang berubah disorot hijau muda (#E3F4EA) 600ms & otomatis scroll
                if (itemKey) {
                    ['desktop', 'mobile'].forEach((ctx) => {
                        const idx = cart.findIndex((i) => i.key === itemKey);
                        if (idx >= 0) {
                            const row = document.getElementById(`cartItemRow-${ctx}-${idx}`);
                            if (row) {
                                row.classList.remove('cart-row-highlight');
                                void row.offsetWidth;
                                row.classList.add('cart-row-highlight');
                                row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                                setTimeout(() => {
                                    row.classList.remove('cart-row-highlight');
                                }, 700);
                            }
                        }
                    });
                }

                // c) Nominal total di panel keranjang berkedip singkat (hijau lalu kembali)
                ['desktopCartTotalText', 'mobileSheetTotalText', 'mobileBarTotalText'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (el) {
                        el.classList.remove('total-flash');
                        void el.offsetWidth;
                        el.classList.add('total-flash');
                        setTimeout(() => {
                            el.classList.remove('total-flash');
                        }, 450);
                    }
                });

                // d) Di HP, bar bawah keranjang ikut memantul singkat
                const bottomBar = document.getElementById('mobileCartBottomBar');
                if (bottomBar && !bottomBar.classList.contains('hidden')) {
                    bottomBar.classList.remove('bottom-bar-bounce');
                    void bottomBar.offsetWidth;
                    bottomBar.classList.add('bottom-bar-bounce');
                    setTimeout(() => {
                        bottomBar.classList.remove('bottom-bar-bounce');
                    }, 300);
                }
            }

            function showToast(message, type) {
                const container = document.getElementById('kasirToastContainer');
                if (!container) return;

                dismissActiveToast();
                updateToastContainerPosition();

                const palette = type === 'error'
                    ? 'bg-danger text-white'
                    : type === 'warning'
                        ? 'bg-warning text-white'
                        : 'bg-forest text-white';

                const icon = type === 'error'
                    ? 'fa-circle-exclamation'
                    : type === 'warning'
                        ? 'fa-triangle-exclamation'
                        : 'fa-circle-check';

                const el = document.createElement('div');
                el.className = `${palette} rounded-2xl px-4 py-3 shadow-xl text-sm sm:text-base font-bold flex items-center gap-2.5 pointer-events-auto cursor-pointer animate-modal-pop border border-white/10 max-w-full`;
                el.setAttribute('role', 'alert');
                el.title = 'Ketuk untuk menutup';
                el.innerHTML = `<i class="fa-solid ${icon} shrink-0 text-base"></i><span class="truncate leading-snug">${escapeHtml(message)}</span>`;

                el.addEventListener('click', () => {
                    dismissActiveToast();
                });

                container.appendChild(el);

                activeToastTimer = setTimeout(() => {
                    el.style.opacity = '0';
                    el.style.transition = 'opacity 0.25s ease';
                    setTimeout(() => {
                        if (el.parentNode) el.remove();
                    }, 260);
                }, 2500);
            }

            function showUndoToast(message, onUndo) {
                const container = document.getElementById('kasirToastContainer');
                if (!container) return;

                dismissActiveToast();
                updateToastContainerPosition();

                const el = document.createElement('div');
                el.className = 'bg-ink text-white rounded-2xl px-4 py-3 shadow-xl text-sm sm:text-base font-bold flex items-center justify-between gap-3 pointer-events-auto cursor-pointer animate-modal-pop border border-white/10 w-full max-w-md';
                el.setAttribute('role', 'alert');
                el.innerHTML = `
                    <div class="flex items-center gap-2.5 min-w-0">
                        <i class="fa-solid fa-trash-can text-danger-soft shrink-0"></i>
                        <span class="truncate">${escapeHtml(message)}</span>
                    </div>
                    <button type="button" class="undo-btn shrink-0 min-h-[38px] px-3.5 rounded-xl bg-forest hover:bg-forest-dark text-white text-xs sm:text-sm font-extrabold cursor-pointer transition-colors shadow-xs">
                        Urungkan
                    </button>
                `;

                const dismiss = () => {
                    el.style.opacity = '0';
                    el.style.transition = 'opacity 0.25s ease';
                    setTimeout(() => {
                        if (el.parentNode) el.remove();
                    }, 260);
                };

                el.addEventListener('click', (e) => {
                    if (!e.target.closest('.undo-btn')) {
                        clearTimeout(activeToastTimer);
                        dismiss();
                    }
                });

                const undoBtn = el.querySelector('.undo-btn');
                if (undoBtn) {
                    undoBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        clearTimeout(activeToastTimer);
                        dismiss();
                        if (typeof onUndo === 'function') {
                            onUndo();
                        }
                    });
                }

                container.appendChild(el);

                activeToastTimer = setTimeout(dismiss, 5000);
            }

            // -----------------------------------------------------------------
            // Manajemen Modal & Tombol Escape (Batch C: Menutup Top-Most & Return Focus)
            // -----------------------------------------------------------------
            let modalTriggerStack = [];

            window.registerModalOpen = function (modalId, triggerEl, closeFn) {
                modalTriggerStack = modalTriggerStack.filter((entry) => entry.modalId !== modalId);
                modalTriggerStack.push({
                    modalId,
                    triggerEl: triggerEl || document.activeElement,
                    closeFn,
                });
            };

            window.handleModalClosed = function (modalId) {
                const entry = modalTriggerStack.find((e) => e.modalId === modalId);
                modalTriggerStack = modalTriggerStack.filter((e) => e.modalId !== modalId);
                if (entry && entry.triggerEl && typeof entry.triggerEl.focus === 'function') {
                    try {
                        entry.triggerEl.focus();
                    } catch (e) {}
                }
            };

            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' || e.key === 'Esc' || e.keyCode === 27) {
                    handleEscapeKey();
                }
            });

            function handleEscapeKey() {
                // 1. Modal Bantuan
                const helpModal = document.getElementById('kasirHelpModal');
                if (helpModal && !helpModal.classList.contains('hidden')) {
                    closeHelpModal();
                    return;
                }

                // 2. Modal Konfirmasi Pindah Tab (Esc = Tetap di sini / pilihan aman)
                const tabModal = document.getElementById('kasirTabSwitchConfirmModal');
                if (tabModal && !tabModal.classList.contains('hidden')) {
                    closeTabSwitchConfirmModal();
                    return;
                }

                // 3. Modal Konfirmasi Kosongkan Keranjang (Esc = Batal / pilihan aman)
                const clearModal = document.getElementById('kasirConfirmClearModal');
                if (clearModal && !clearModal.classList.contains('hidden')) {
                    closeClearCartConfirm();
                    return;
                }

                // 4. Modal Konfirmasi Cash Berlebih (Esc = Perbaiki / pilihan aman)
                const excessModal = document.getElementById('kasirExcessCashModal');
                if (excessModal && !excessModal.classList.contains('hidden')) {
                    closeExcessCashModal();
                    return;
                }

                // 5. Modal Pilih Varian Menu
                const variantModal = document.getElementById('kasirVariantModal');
                if (variantModal && !variantModal.classList.contains('hidden')) {
                    closeVariantModal();
                    return;
                }

                // 6. Modal Barcode Scanner (Esc = WAJIB mematikan kamera secara bersih via closeBarcodeScanner)
                const barcodeModal = document.getElementById('kasirBarcodeModal');
                if (barcodeModal && !barcodeModal.classList.contains('hidden')) {
                    closeBarcodeScanner();
                    return;
                }

                // 7. Modal Pembayaran / Layar Sukses / Detail Pesanan
                const payModal = document.getElementById('kasirPaymentModal');
                if (payModal && !payModal.classList.contains('hidden')) {
                    closePaymentPopup();
                    return;
                }

                // 8. Bottom Sheet Keranjang Mobile
                const mobileCart = document.getElementById('mobileCartSheetOverlay');
                if (mobileCart && !mobileCart.classList.contains('hidden')) {
                    closeMobileCartSheet();
                    return;
                }
            }

            // Modal Bantuan Kasir (Batch C: Panduan 3 Langkah)
            window.openHelpModal = function (triggerBtn) {
                registerModalOpen('kasirHelpModal', triggerBtn || document.getElementById('btnKasirHelp') || document.getElementById('btnKasirHelpMobile'), closeHelpModal);
                const modal = document.getElementById('kasirHelpModal');
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                }
            };

            window.closeHelpModal = function () {
                const modal = document.getElementById('kasirHelpModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
                if (document.getElementById('kasirPaymentModal')?.classList.contains('hidden') &&
                    document.getElementById('kasirBarcodeModal')?.classList.contains('hidden')) {
                    document.body.style.overflow = '';
                }
                handleModalClosed('kasirHelpModal');
            };

            // -----------------------------------------------------------------
            // Audio Synth & Notifikasi Suara Web Audio API (Tanpa File Eksternal)
            // -----------------------------------------------------------------
            function initAudioContext() {
                if (!audioCtx && (window.AudioContext || window.webkitAudioContext)) {
                    try {
                        const AudioCtxClass = window.AudioContext || window.webkitAudioContext;
                        audioCtx = new AudioCtxClass();
                    } catch (e) {}
                }
                if (audioCtx && audioCtx.state === 'suspended') {
                    audioCtx.resume();
                }
            }

            function playNewOrderSound() {
                if (isSoundMuted || !userHasInteracted) return;
                try {
                    initAudioContext();
                    if (!audioCtx) return;

                    const now = audioCtx.currentTime;
                    const osc1 = audioCtx.createOscillator();
                    const osc2 = audioCtx.createOscillator();
                    const gain = audioCtx.createGain();

                    // Melodi ramah dua nada: D5 (587.33Hz) -> A5 (880Hz)
                    osc1.type = 'sine';
                    osc1.frequency.setValueAtTime(587.33, now);

                    osc2.type = 'sine';
                    osc2.frequency.setValueAtTime(880, now + 0.12);

                    gain.gain.setValueAtTime(0.001, now);
                    gain.gain.exponentialRampToValueAtTime(0.2, now + 0.04);
                    gain.gain.exponentialRampToValueAtTime(0.05, now + 0.12);
                    gain.gain.exponentialRampToValueAtTime(0.25, now + 0.16);
                    gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.45);

                    osc1.connect(gain);
                    osc2.connect(gain);
                    gain.connect(audioCtx.destination);

                    osc1.start(now);
                    osc1.stop(now + 0.14);
                    osc2.start(now + 0.12);
                    osc2.stop(now + 0.45);
                } catch (e) {}
            }

            window.toggleKasirSound = function () {
                isSoundMuted = !isSoundMuted;
                localStorage.setItem('nucomu_kasir_sound_muted', String(isSoundMuted));
                updateSoundToggleUI();
                showToast(isSoundMuted ? 'Suara notifikasi dimatikan' : 'Suara notifikasi diaktifkan', 'success');
                if (!isSoundMuted && userHasInteracted) {
                    playNewOrderSound();
                }
            };

            function updateSoundToggleUI() {
                const btnDesktop = document.getElementById('btnToggleKasirSound');
                const iconDesktop = document.getElementById('kasirSoundIcon');
                const labelDesktop = document.getElementById('kasirSoundLabel');
                const btnMobile = document.getElementById('btnToggleKasirSoundMobile');
                const iconMobile = document.getElementById('kasirSoundIconMobile');

                const labelText = isSoundMuted ? 'Suara Mati' : 'Suara Aktif';
                const ariaText = isSoundMuted ? 'Suara notifikasi mati' : 'Suara notifikasi aktif';
                const iconClass = isSoundMuted ? 'fa-solid fa-volume-xmark text-muted text-base' : 'fa-solid fa-volume-high text-forest text-base';

                if (btnDesktop) {
                    btnDesktop.setAttribute('aria-label', ariaText);
                    btnDesktop.title = ariaText;
                    btnDesktop.classList.toggle('bg-forest-soft', !isSoundMuted);
                    btnDesktop.classList.toggle('bg-canvas', isSoundMuted);
                }
                if (iconDesktop) iconDesktop.className = iconClass;
                if (labelDesktop) {
                    labelDesktop.textContent = labelText;
                    labelDesktop.className = 'sr-only';
                }

                if (btnMobile) {
                    btnMobile.setAttribute('aria-label', ariaText);
                    btnMobile.title = ariaText;
                    btnMobile.classList.toggle('bg-forest-soft', !isSoundMuted);
                    btnMobile.classList.toggle('bg-canvas', isSoundMuted);
                }
                if (iconMobile) iconMobile.className = iconClass;
            }

            // -----------------------------------------------------------------
            // Banner Status Jaringan / Koneksi (Offline & Online)
            // -----------------------------------------------------------------
            function setNetworkStatus(offline) {
                isOffline = Boolean(offline);
                const banner = document.getElementById('kasirNetworkBanner');
                const content = document.getElementById('kasirNetworkBannerContent');
                if (!banner || !content) return;

                clearTimeout(onlineBannerDismissTimer);

                if (isOffline) {
                    banner.className = 'w-full px-4 py-2.5 text-center text-xs sm:text-sm font-bold bg-danger text-white transition-all sticky top-0 z-40 shadow-xs flex items-center justify-center';
                    content.innerHTML = '<i class="fa-solid fa-wifi-slash text-sm shrink-0"></i><span>Koneksi terputus. Transaksi belum bisa disimpan</span>';
                    banner.classList.remove('hidden');
                } else {
                    banner.className = 'w-full px-4 py-2 text-center text-xs sm:text-sm font-bold bg-forest text-white transition-all sticky top-0 z-40 shadow-xs flex items-center justify-center';
                    content.innerHTML = '<i class="fa-solid fa-circle-check text-sm shrink-0"></i><span>Tersambung kembali</span>';
                    banner.classList.remove('hidden');
                    onlineBannerDismissTimer = setTimeout(() => {
                        banner.classList.add('hidden');
                    }, 3000);
                }

                updateCartUI();
                updatePaymentPrimaryButton();
            }

            window.addEventListener('offline', () => setNetworkStatus(true));
            window.addEventListener('online', () => setNetworkStatus(false));

            function getCartTotal() {
                return cart.reduce((sum, item) => sum + (item.unit_price * item.qty), 0);
            }

            function getCartItemCount() {
                return cart.reduce((sum, item) => sum + item.qty, 0);
            }

            function getMenuQtyInCart(menuId) {
                const mid = Number(menuId);
                return cart.reduce((sum, item) => sum + (Number(item.menu_id) === mid ? item.qty : 0), 0);
            }

            function getMenuAvailableStock(menuId) {
                const item = catalogMap[String(menuId)];
                if (!item) return 999;
                const baseStock = item.is_available ? Math.max(0, Number(item.stock) || 0) : 0;
                // Jika sedang membayar pesanan dari scan barcode, stok milik pesanan tersebut sudah dicadangkan
                if (scannedOrder && scannedOrder.originalQtys && scannedOrder.originalQtys[String(menuId)]) {
                    return baseStock + Number(scannedOrder.originalQtys[String(menuId)]);
                }
                return baseStock;
            }

            // -----------------------------------------------------------------
            // SessionStorage Persistence (Aman dari refresh tidak sengaja)
            // -----------------------------------------------------------------
            function saveDraftToSession() {
                try {
                    const tableEl = document.getElementById('kasirTableNo');
                    const nameDirectEl = document.getElementById('kasirCustomerNameDirect');
                    const nameZendoEl = document.getElementById('kasirCustomerNameZendo');
                    const payload = {
                        channel: transactionChannel,
                        serviceType: serviceType,
                        tableNo: tableEl ? tableEl.value : '',
                        customerNameDirect: nameDirectEl ? nameDirectEl.value : '',
                        customerNameZendo: nameZendoEl ? nameZendoEl.value : '',
                        scannedOrder: scannedOrder,
                        cart: cart,
                    };
                    sessionStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
                } catch (e) {}
            }

            function clearDraftSession() {
                try {
                    const payload = {
                        channel: transactionChannel,
                        serviceType: serviceType,
                        tableNo: '',
                        customerNameDirect: '',
                        customerNameZendo: '',
                        scannedOrder: null,
                        cart: [],
                    };
                    sessionStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
                } catch (e) {}
            }

            function restoreDraftFromSession() {
                try {
                    const raw = sessionStorage.getItem(STORAGE_KEY);
                    if (!raw) return;
                    const parsed = JSON.parse(raw);
                    if (!parsed || typeof parsed !== 'object') return;

                    transactionChannel = parsed.channel === 'zendo' ? 'zendo' : 'direct';
                    if (parsed.serviceType === 'takeaway' || parsed.serviceType === 'dine_in') {
                        serviceType = parsed.serviceType;
                    }
                    scannedOrder = parsed.scannedOrder || null;

                    const tableEl = document.getElementById('kasirTableNo');
                    const nameDirectEl = document.getElementById('kasirCustomerNameDirect');
                    const nameZendoEl = document.getElementById('kasirCustomerNameZendo');
                    if (tableEl && parsed.tableNo) tableEl.value = parsed.tableNo;
                    if (nameDirectEl && parsed.customerNameDirect) nameDirectEl.value = parsed.customerNameDirect;
                    if (nameZendoEl && parsed.customerNameZendo) nameZendoEl.value = parsed.customerNameZendo;

                    if (Array.isArray(parsed.cart)) {
                        const restored = [];
                        for (const row of parsed.cart) {
                            if (!row || !row.menu_name || !row.qty) continue;
                            const mid = row.menu_id ? Number(row.menu_id) : null;
                            if (mid && catalogMap[String(mid)]) {
                                const maxStock = getMenuAvailableStock(mid);
                                if (maxStock <= 0) continue;
                                const clampedQty = Math.min(Number(row.qty) || 1, maxStock);
                                restored.push({
                                    key: String(row.key || `${mid}::`),
                                    menu_id: mid,
                                    menu_name: catalogMap[String(mid)].name,
                                    unit_price: Number(row.unit_price) || catalogMap[String(mid)].price,
                                    qty: Math.max(1, clampedQty),
                                    options: Array.isArray(row.options) ? row.options : [],
                                    notes: row.notes ? String(row.notes).substring(0, 100) : null,
                                });
                            } else {
                                restored.push({
                                    key: String(row.key || `custom::${row.menu_name}`),
                                    menu_id: mid,
                                    menu_name: String(row.menu_name),
                                    unit_price: Math.max(0, Number(row.unit_price) || 0),
                                    qty: Math.max(1, Number(row.qty) || 1),
                                    options: Array.isArray(row.options) ? row.options : [],
                                    notes: row.notes ? String(row.notes).substring(0, 100) : null,
                                });
                            }
                        }
                        cart = restored;
                    }
                } catch (e) {}
            }

            window.handleDraftMetaChange = function () {
                saveDraftToSession();
                updateCartUI();
            };

            // -----------------------------------------------------------------
            // Navigasi 4 Tab Utama: Transaksi | Stok Makanan | Pesanan | Riwayat & Rekap
            // Ditambah Konfirmasi Pindah Tab saat Keranjang Masih Berisi
            // -----------------------------------------------------------------
            window.switchKasirTab = function (tabName) {
                const targetTab = ['transaksi', 'stok', 'pesanan', 'riwayat'].includes(tabName) ? tabName : 'transaksi';

                // Jika keranjang masih terisi dan kasir ingin pindah dari Transaksi ke Stok/Pesanan/Riwayat
                if (activeTab === 'transaksi' && targetTab !== 'transaksi' && cart.length > 0) {
                    pendingTabSwitchTarget = targetTab;
                    openTabSwitchConfirmModal();
                    return;
                }

                doSwitchKasirTab(targetTab);
            };

            function openTabSwitchConfirmModal() {
                const targetBtn = document.getElementById(`kasirTabBtn-${pendingTabSwitchTarget}`);
                registerModalOpen('kasirTabSwitchConfirmModal', targetBtn, closeTabSwitchConfirmModal);
                const modal = document.getElementById('kasirTabSwitchConfirmModal');
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                }
            }

            window.closeTabSwitchConfirmModal = function () {
                const modal = document.getElementById('kasirTabSwitchConfirmModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
                pendingTabSwitchTarget = null;
                handleModalClosed('kasirTabSwitchConfirmModal');
            };

            window.confirmTabSwitch = function () {
                const dest = pendingTabSwitchTarget || 'transaksi';
                closeTabSwitchConfirmModal();
                doSwitchKasirTab(dest);
            };

            function doSwitchKasirTab(targetTab) {
                activeTab = ['transaksi', 'stok', 'pesanan', 'riwayat'].includes(targetTab) ? targetTab : 'transaksi';

                ['transaksi', 'stok', 'pesanan', 'riwayat'].forEach((key) => {
                    const panel = document.getElementById(`kasirPanel-${key}`);
                    const btn = document.getElementById(`kasirTabBtn-${key}`);
                    const isActive = key === activeTab;

                    if (panel) {
                        panel.classList.toggle('hidden', !isActive);
                    }
                    if (btn) {
                        btn.setAttribute('aria-current', isActive ? 'page' : 'false');
                        btn.classList.toggle('bg-forest', isActive);
                        btn.classList.toggle('text-white', isActive);
                        btn.classList.toggle('shadow-xs', isActive);
                        btn.classList.toggle('bg-canvas', !isActive);
                        btn.classList.toggle('text-sub', !isActive);
                        btn.classList.toggle('hover:text-ink', !isActive);
                        btn.classList.remove('text-ink');
                    }
                });

                const badge = document.getElementById('headerNewOrdersBadge');
                if (badge) {
                    const isOrdersActive = activeTab === 'pesanan';
                    badge.classList.toggle('bg-white/25', isOrdersActive);
                    badge.classList.remove('bg-white/20');
                    badge.classList.toggle('bg-forest', !isOrdersActive);
                }

                const mobileBar = document.getElementById('mobileCartBottomBar');
                if (mobileBar) {
                    mobileBar.classList.toggle('hidden', activeTab !== 'transaksi');
                }

                if (activeTab === 'pesanan') {
                    renderOrdersTab();
                } else if (activeTab === 'riwayat') {
                    renderRiwayatTab();
                }

                renderOperatingHoursUI();
                updateToastContainerPosition();

                try {
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', activeTab);
                    window.history.replaceState({}, '', url.toString());
                } catch (e) {}
            }

            // Peringatan browser saat tab/halaman ditutup/refresh dengan keranjang terisi
            window.addEventListener('beforeunload', (e) => {
                if (cart && cart.length > 0) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });

            // -----------------------------------------------------------------
            // Langkah 1: Jenis Transaksi (Makan di Cafe / Zendo)
            // -----------------------------------------------------------------
            window.selectTransactionChannel = function (channel) {
                transactionChannel = channel === 'zendo' ? 'zendo' : 'direct';

                const directCard = document.getElementById('txTypeCard-direct');
                const zendoCard = document.getElementById('txTypeCard-zendo');
                const directCheck = document.getElementById('txCheck-direct');
                const zendoCheck = document.getElementById('txCheck-zendo');
                const directBox = document.getElementById('channelBox-direct');
                const zendoBox = document.getElementById('channelBox-zendo');
                const zendoWrapper = document.getElementById('zendoCourierInputWrapper');
                const zendoMobileWrapper = document.getElementById('zendoCourierInputMobileWrapper');

                const isDirect = transactionChannel === 'direct';

                if (directCard) {
                    directCard.setAttribute('aria-checked', String(isDirect));
                    directCard.className = isDirect
                        ? 'h-full px-3.5 sm:px-4 rounded-lg text-xs sm:text-sm font-bold inline-flex items-center gap-2 cursor-pointer transition-all bg-forest text-white shadow-xs'
                        : 'h-full px-3.5 sm:px-4 rounded-lg text-xs sm:text-sm font-bold inline-flex items-center gap-2 cursor-pointer transition-all text-sub hover:text-ink';
                }
                if (zendoCard) {
                    zendoCard.setAttribute('aria-checked', String(!isDirect));
                    zendoCard.className = !isDirect
                        ? 'h-full px-3.5 sm:px-4 rounded-lg text-xs sm:text-sm font-bold inline-flex items-center gap-2 cursor-pointer transition-all bg-forest text-white shadow-xs'
                        : 'h-full px-3.5 sm:px-4 rounded-lg text-xs sm:text-sm font-bold inline-flex items-center gap-2 cursor-pointer transition-all text-sub hover:text-ink';
                }

                if (directCheck) {
                    directCheck.classList.toggle('hidden', !isDirect);
                    directCheck.classList.toggle('inline-flex', isDirect);
                }
                if (zendoCheck) {
                    zendoCheck.classList.toggle('hidden', isDirect);
                    zendoCheck.classList.toggle('inline-flex', !isDirect);
                }

                if (directBox) directBox.classList.toggle('hidden', !isDirect);
                if (zendoBox) {
                    zendoBox.classList.toggle('hidden', isDirect);
                    zendoBox.classList.toggle('flex', !isDirect);
                }
                if (zendoWrapper) zendoWrapper.classList.toggle('hidden', isDirect);
                if (zendoMobileWrapper) zendoMobileWrapper.classList.toggle('hidden', isDirect);

                // Sembunyikan tombol scan barcode saat mode Zendo
                const btnScan = document.getElementById('btnOpenBarcodeScanner');
                if (btnScan) {
                    btnScan.classList.toggle('hidden', !isDirect);
                    btnScan.classList.toggle('inline-flex', isDirect);
                }

                if (isDirect) {
                    selectServiceType(serviceType);
                }

                if (!isDirect && scannedOrder) {
                    scannedOrder = null;
                    renderScannedOrderBanner();
                }

                saveDraftToSession();
                updateCartUI();
            };

            window.selectServiceType = function (type) {
                serviceType = type === 'takeaway' ? 'takeaway' : 'dine_in';
                const isTakeaway = serviceType === 'takeaway';

                const dineInBtn = document.getElementById('serviceTypeBtn-dine_in');
                const takeawayBtn = document.getElementById('serviceTypeBtn-takeaway');
                const tableEl = document.getElementById('kasirTableNo');

                if (dineInBtn) {
                    dineInBtn.setAttribute('aria-checked', String(!isTakeaway));
                    dineInBtn.className = !isTakeaway
                        ? 'h-full px-3.5 rounded-lg text-[15px] font-bold inline-flex items-center justify-center cursor-pointer transition-all bg-forest text-white shadow-xs'
                        : 'h-full px-3.5 rounded-lg text-[15px] font-bold inline-flex items-center justify-center cursor-pointer transition-all text-sub hover:text-ink bg-transparent';
                }
                if (takeawayBtn) {
                    takeawayBtn.setAttribute('aria-checked', String(isTakeaway));
                    takeawayBtn.className = isTakeaway
                        ? 'h-full px-3.5 rounded-lg text-[15px] font-bold inline-flex items-center justify-center cursor-pointer transition-all bg-forest text-white shadow-xs'
                        : 'h-full px-3.5 rounded-lg text-[15px] font-bold inline-flex items-center justify-center cursor-pointer transition-all text-sub hover:text-ink bg-transparent';
                }

                if (tableEl) {
                    if (isTakeaway) {
                        tableEl.value = '';
                        tableEl.classList.add('hidden');
                    } else {
                        tableEl.classList.remove('hidden');
                    }
                }

                saveDraftToSession();
                updateCartUI();
            };

            function renderScannedOrderBanner() {
                const banner = document.getElementById('scannedBarcodeBanner');
                const textEl = document.getElementById('scannedBarcodeBannerText');
                if (!banner || !textEl) return;

                if (!scannedOrder) {
                    banner.classList.add('hidden');
                    return;
                }

                const tableLabel = scannedOrder.table_number
                    ? `pesanan Meja ${scannedOrder.table_number}`
                    : `pesanan #${scannedOrder.code}`;
                textEl.textContent = `Barcode terbaca: ${tableLabel} sudah masuk keranjang`;
                banner.classList.remove('hidden');
            }

            window.unlinkScannedOrder = function () {
                scannedOrder = null;
                renderScannedOrderBanner();
                saveDraftToSession();
                showToast('Tautan barcode dilepas.', 'success');
            };

            // -----------------------------------------------------------------
            // Langkah 2: Filter Kategori, Pencarian, & Ketuk Menu
            // -----------------------------------------------------------------
            window.selectMenuCategory = function (catKey) {
                activeCategory = catKey || 'semua';
                document.querySelectorAll('.kasir-cat-pill').forEach((btn) => {
                    const isActive = btn.getAttribute('data-cat-pill') === activeCategory;
                    btn.classList.toggle('bg-forest', isActive);
                    btn.classList.toggle('text-white', isActive);
                    btn.classList.toggle('bg-canvas', !isActive);
                    btn.classList.toggle('text-ink', !isActive);
                });
                filterMenuGrid();
            };

            window.filterMenuGrid = function () {
                const searchEl = document.getElementById('kasirMenuSearch');
                const q = (searchEl ? searchEl.value : '').trim().toLowerCase();
                const cards = document.querySelectorAll('.kasir-menu-card');
                let visibleCount = 0;

                cards.forEach((card) => {
                    const group = card.getAttribute('data-menu-group') || '';
                    const haystack = card.getAttribute('data-menu-search') || '';
                    const matchCat = activeCategory === 'semua' || group === activeCategory;
                    const matchSearch = q === '' || haystack.includes(q);
                    const show = matchCat && matchSearch;
                    card.classList.toggle('hidden', !show);
                    if (show) visibleCount++;
                });

                const emptyEl = document.getElementById('kasirMenuEmptySearch');
                if (emptyEl) {
                    emptyEl.classList.toggle('hidden', visibleCount > 0);
                }
            };

            window.handleTapMenuCard = function (menuId) {
                if (!isCafeOpenForTransaction()) {
                    showToast(getCafeTransactionClosedMessage(), 'error');
                    return;
                }

                const menu = catalogMap[String(menuId)];
                if (!menu) return;

                const availableStock = getMenuAvailableStock(menuId);
                if (!menu.is_available || availableStock <= 0) {
                    showToast(`${menu.name} sedang habis`, 'error');
                    return;
                }

                const alreadyInCart = getMenuQtyInCart(menuId);
                if (alreadyInCart >= availableStock) {
                    showToast(`Stok ${menu.name} hanya tersisa ${availableStock}`, 'warning');
                    return;
                }

                if (Array.isArray(menu.options) && menu.options.length > 0) {
                    openVariantModal(menu);
                    return;
                }

                addItemToCart(menu, 1, []);
            };

            function addItemToCart(menu, qtyToAdd, chosenOptions) {
                const availableStock = getMenuAvailableStock(menu.id);
                const currentQty = getMenuQtyInCart(menu.id);

                if (availableStock <= 0) {
                    showToast(`${menu.name} sedang habis`, 'error');
                    return false;
                }
                if (currentQty + qtyToAdd > availableStock) {
                    showToast(`Stok ${menu.name} hanya tersisa ${availableStock}`, 'warning');
                    return false;
                }

                const cleanOpts = (chosenOptions || []).map((o) => ({
                    name: String(o.name),
                    price: Math.max(0, Number(o.price) || 0),
                }));
                const extraPrice = cleanOpts.reduce((s, o) => s + o.price, 0);
                const unitPrice = Number(menu.price) + extraPrice;
                const optKey = cleanOpts.map((o) => o.name).sort().join('|');
                const key = `${menu.id}::${optKey}`;

                const existing = cart.find((item) => item.key === key);
                if (existing) {
                    existing.qty += qtyToAdd;
                } else {
                    cart.push({
                        key,
                        menu_id: Number(menu.id),
                        menu_name: menu.name,
                        unit_price: unitPrice,
                        qty: qtyToAdd,
                        options: cleanOpts,
                    });
                }

                saveDraftToSession();
                updateCartUI();
                triggerCartFeedback(menu.id, key);
                return true;
            }

            // -----------------------------------------------------------------
            // Modal Varian Menu
            // -----------------------------------------------------------------
            function openVariantModal(menu) {
                registerModalOpen('kasirVariantModal', document.getElementById(`menuCard-${menu.id}`), closeVariantModal);
                activeVariantMenuId = menu.id;
                activeVariantQty = 1;
                activeVariantSelected = [];

                document.getElementById('variantModalTitle').textContent = menu.name;
                document.getElementById('variantModalPrice').textContent = formatRupiah(menu.price);
                document.getElementById('variantModalQty').textContent = '1';

                const body = document.getElementById('variantModalBody');
                const variants = menu.options.filter((o) => (o.type || 'variant') !== 'addon');
                const addons = menu.options.filter((o) => o.type === 'addon');

                let html = '';
                if (variants.length > 0) {
                    activeVariantSelected.push({
                        id: variants[0].id,
                        name: variants[0].name,
                        price: Number(variants[0].price) || 0,
                        type: 'variant',
                    });
                    html += `<div class="space-y-2">
                        <span class="block text-sm font-bold text-ink">Pilih varian</span>
                        <div class="grid grid-cols-2 gap-2">`;
                    variants.forEach((v, idx) => {
                        const extra = Number(v.price) > 0 ? ` (+${formatRupiah(v.price)})` : '';
                        html += `<button type="button" data-variant-id="${v.id}" onclick="toggleVariantOption(${v.id}, 'variant')" class="variant-opt-btn min-h-[46px] px-3 rounded-xl border text-sm font-bold text-left cursor-pointer ${idx === 0 ? 'border-forest bg-forest-soft text-forest-dark' : 'border-line bg-white text-ink'}">
                            ${escapeHtml(v.name)}${escapeHtml(extra)}
                        </button>`;
                    });
                    html += `</div></div>`;
                }

                if (addons.length > 0) {
                    html += `<div class="space-y-2">
                        <span class="block text-sm font-bold text-ink">Tambahan (opsional)</span>
                        <div class="grid grid-cols-2 gap-2">`;
                    addons.forEach((a) => {
                        const extra = Number(a.price) > 0 ? ` (+${formatRupiah(a.price)})` : '';
                        html += `<button type="button" data-addon-id="${a.id}" onclick="toggleVariantOption(${a.id}, 'addon')" class="addon-opt-btn min-h-[46px] px-3 rounded-xl border border-line bg-white text-ink text-sm font-bold text-left cursor-pointer">
                            ${escapeHtml(a.name)}${escapeHtml(extra)}
                        </button>`;
                    });
                    html += `</div></div>`;
                }

                body.innerHTML = html;
                refreshVariantConfirmText();

                const modal = document.getElementById('kasirVariantModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            window.toggleVariantOption = function (optId, type) {
                const menu = catalogMap[String(activeVariantMenuId)];
                if (!menu) return;
                const opt = (menu.options || []).find((o) => Number(o.id) === Number(optId));
                if (!opt) return;

                if (type === 'variant') {
                    activeVariantSelected = activeVariantSelected.filter((o) => o.type !== 'variant');
                    activeVariantSelected.push({
                        id: opt.id,
                        name: opt.name,
                        price: Number(opt.price) || 0,
                        type: 'variant',
                    });
                    document.querySelectorAll('.variant-opt-btn').forEach((btn) => {
                        const active = Number(btn.getAttribute('data-variant-id')) === Number(optId);
                        btn.className = `variant-opt-btn min-h-[46px] px-3 rounded-xl border text-sm font-bold text-left cursor-pointer ${active ? 'border-forest bg-forest-soft text-forest-dark' : 'border-line bg-white text-ink'}`;
                    });
                } else {
                    const idx = activeVariantSelected.findIndex((o) => Number(o.id) === Number(optId));
                    if (idx >= 0) {
                        activeVariantSelected.splice(idx, 1);
                    } else {
                        activeVariantSelected.push({
                            id: opt.id,
                            name: opt.name,
                            price: Number(opt.price) || 0,
                            type: 'addon',
                        });
                    }
                    document.querySelectorAll('.addon-opt-btn').forEach((btn) => {
                        const id = Number(btn.getAttribute('data-addon-id'));
                        const active = activeVariantSelected.some((o) => Number(o.id) === id);
                        btn.className = `addon-opt-btn min-h-[46px] px-3 rounded-xl border text-sm font-bold text-left cursor-pointer ${active ? 'border-forest bg-forest-soft text-forest-dark' : 'border-line bg-white text-ink'}`;
                    });
                }

                refreshVariantConfirmText();
            };

            window.adjustVariantQty = function (delta) {
                const maxAllowed = Math.max(1, getMenuAvailableStock(activeVariantMenuId) - getMenuQtyInCart(activeVariantMenuId));
                const next = activeVariantQty + delta;
                if (next < 1) return;
                if (next > maxAllowed) {
                    const menu = catalogMap[String(activeVariantMenuId)];
                    showToast(`Stok ${menu ? menu.name : 'menu'} hanya tersisa ${getMenuAvailableStock(activeVariantMenuId)}`, 'warning');
                    return;
                }
                activeVariantQty = next;
                document.getElementById('variantModalQty').textContent = String(activeVariantQty);
                refreshVariantConfirmText();
            };

            function refreshVariantConfirmText() {
                const menu = catalogMap[String(activeVariantMenuId)];
                if (!menu) return;
                const extra = activeVariantSelected.reduce((s, o) => s + (Number(o.price) || 0), 0);
                const total = (Number(menu.price) + extra) * activeVariantQty;
                document.getElementById('variantConfirmBtnText').textContent = `Tambah • ${formatRupiah(total)}`;
            }

            window.confirmAddVariantItem = function () {
                if (!isCafeOpenForTransaction()) {
                    closeVariantModal();
                    showToast(getCafeTransactionClosedMessage(), 'error');
                    return;
                }
                const menu = catalogMap[String(activeVariantMenuId)];
                if (!menu) return;
                if (addItemToCart(menu, activeVariantQty, activeVariantSelected)) {
                    closeVariantModal();
                }
            };

            window.closeVariantModal = function () {
                const modal = document.getElementById('kasirVariantModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
                activeVariantMenuId = null;
                handleModalClosed('kasirVariantModal');
            };

            // -----------------------------------------------------------------
            // Langkah 3: Keranjang (Desktop Sticky + HP Bottom Bar & Bottom Sheet)
            // Fitur Batch A: Urungkan Hapus (5 Detik) & Peringatan Sisa Stok
            // -----------------------------------------------------------------
            window.adjustCartItemQty = function (index, delta) {
                const item = cart[index];
                if (!item) return;

                if (delta > 0 && !isCafeOpenForTransaction()) {
                    showToast(getCafeTransactionClosedMessage(), 'error');
                    return;
                }

                if (delta > 0 && item.menu_id) {
                    const maxStock = getMenuAvailableStock(item.menu_id);
                    const totalInCart = getMenuQtyInCart(item.menu_id);
                    if (totalInCart + delta > maxStock) {
                        showToast(`Stok ${item.menu_name} hanya tersisa ${maxStock}`, 'warning');
                        return;
                    }
                }

                if (item.qty + delta <= 0) {
                    const removedItem = { ...item };
                    const originalQty = item.qty;
                    const targetIndex = index;

                    cart.splice(index, 1);
                    saveDraftToSession();
                    updateCartUI();

                    // Urungkan hapus item selama 5 detik
                    showUndoToast(`${removedItem.menu_name} dihapus`, () => {
                        const restored = { ...removedItem, qty: originalQty };
                        if (restored.menu_id) {
                            const avail = getMenuAvailableStock(restored.menu_id);
                            restored.qty = Math.min(originalQty, Math.max(1, avail));
                        }
                        cart.splice(Math.min(targetIndex, cart.length), 0, restored);
                        saveDraftToSession();
                        updateCartUI();
                        showToast(`${restored.menu_name} dikembalikan ke keranjang`, 'success');
                    });
                    return;
                }

                item.qty += delta;
                saveDraftToSession();
                updateCartUI();
                triggerCartFeedback(delta > 0 ? item.menu_id : null, item.key);
            };

            function buildCartRowsHtml(context = 'desktop') {
                return cart.map((item, idx) => {
                    const optNames = (item.options || [])
                        .map((o) => (typeof o === 'string' ? o : (o && o.name ? o.name : '')))
                        .filter(Boolean)
                        .join(', ');

                    const availStock = item.menu_id ? getMenuAvailableStock(item.menu_id) : 999;
                    const totalInCart = item.menu_id ? getMenuQtyInCart(item.menu_id) : item.qty;
                    const remaining = Math.max(0, availStock - totalInCart);
                    const isMaxReached = item.menu_id && remaining <= 0;
                    const showRemainingWarning = item.menu_id && remaining <= 3;
                    const hasNote = Boolean(item.notes && item.notes.trim() !== '');

                    return `
                        <div id="cartItemRow-${context}-${idx}" data-menu-id="${item.menu_id || ''}" class="cart-item-row rounded-2xl border border-line bg-canvas/70 p-3 flex flex-col justify-between gap-2 transition-colors">
                            {{-- Baris 1: Nama Menu (Kiri) dan Subtotal (Kanan) --}}
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <p class="text-base font-bold text-ink leading-snug break-words">${escapeHtml(item.menu_name)}</p>
                                        ${showRemainingWarning ? `<span class="inline-flex items-center text-[11px] font-bold text-warning bg-warning-soft px-1.5 py-0.5 rounded-md border border-warning/20">Sisa ${remaining}</span>` : ''}
                                    </div>
                                    ${optNames ? `<p class="text-xs text-sub leading-tight mt-0.5 truncate">${escapeHtml(optNames)}</p>` : ''}
                                </div>
                                <span class="text-base font-extrabold text-ink tabular-nums shrink-0 text-right">
                                    ${formatRupiah(item.unit_price * item.qty)}
                                </span>
                            </div>

                            {{-- Baris 2: Harga Satuan + Tautan "+ Catatan" (Kiri) dan Stepper Minimal 48px (Kanan) --}}
                            <div class="flex items-center justify-between gap-2 pt-0.5">
                                <div class="min-w-0 flex items-center gap-2 flex-wrap text-xs text-sub">
                                    <span class="tabular-nums font-semibold">${formatRupiah(item.unit_price)}</span>
                                    <span class="text-line">•</span>
                                    ${hasNote ? `
                                        <button
                                            type="button"
                                            onclick="toggleCartItemNoteInput(${idx}, '${context}')"
                                            class="font-bold text-forest hover:underline inline-flex items-center gap-1 cursor-pointer truncate max-w-[140px]"
                                            title="${escapeHtml(item.notes)}"
                                        >
                                            <i class="fa-regular fa-comment-dots text-xs shrink-0"></i>
                                            <span class="truncate">${escapeHtml(item.notes)}</span>
                                        </button>
                                    ` : `
                                        <button
                                            type="button"
                                            onclick="toggleCartItemNoteInput(${idx}, '${context}')"
                                            class="font-bold text-sub hover:text-forest inline-flex items-center gap-1 cursor-pointer transition-colors"
                                        >
                                            <i class="fa-solid fa-plus text-[10px]"></i>
                                            <span>Catatan</span>
                                        </button>
                                    `}
                                </div>

                                {{-- Stepper Minimal 48px --}}
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button
                                        type="button"
                                        onclick="adjustCartItemQty(${idx}, -1)"
                                        aria-label="Kurangi ${escapeHtml(item.menu_name)}"
                                        class="w-12 h-12 min-w-[48px] min-h-[48px] rounded-xl bg-white border border-line hover:border-danger hover:text-danger text-ink text-lg font-extrabold flex items-center justify-center cursor-pointer transition-colors active:scale-95 shadow-2xs"
                                    >-</button>
                                    <span class="w-8 text-center text-base font-extrabold text-ink tabular-nums">${item.qty}</span>
                                    <button
                                        type="button"
                                        onclick="adjustCartItemQty(${idx}, 1)"
                                        ${isMaxReached ? 'disabled' : ''}
                                        aria-label="Tambah ${escapeHtml(item.menu_name)}"
                                        class="w-12 h-12 min-w-[48px] min-h-[48px] rounded-xl bg-forest hover:bg-forest-dark disabled:bg-[#DCE2DE] disabled:text-muted disabled:cursor-not-allowed text-white text-lg font-extrabold flex items-center justify-center cursor-pointer transition-colors active:scale-95 shadow-2xs"
                                    >+</button>
                                </div>
                            </div>

                            {{-- Kolom Input Catatan (collapsible) --}}
                            <div id="cartItemNoteRow-${context}-${idx}" class="hidden pt-2 border-t border-line/60">
                                <div class="flex items-center gap-2">
                                    <input
                                        type="text"
                                        id="cartItemNoteInput-${context}-${idx}"
                                        maxlength="100"
                                        value="${escapeHtml(item.notes || '')}"
                                        placeholder="Contoh: tanpa gula, pedas (maks 100 huruf)"
                                        class="flex-1 min-h-[40px] px-3 py-1.5 text-xs sm:text-sm bg-white border border-line rounded-xl text-ink placeholder-muted focus:outline-none focus:border-forest"
                                        oninput="updateCartItemNoteValue(${idx}, this.value)"
                                        onchange="saveCartItemNote(${idx}, '${context}')"
                                        onkeydown="if(event.key === 'Enter') saveCartItemNote(${idx}, '${context}')"
                                    >
                                    <button
                                        type="button"
                                        onclick="saveCartItemNote(${idx}, '${context}')"
                                        class="min-h-[40px] px-3.5 rounded-xl bg-forest hover:bg-forest-dark text-white text-xs font-bold cursor-pointer transition-colors shrink-0"
                                    >
                                        Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            window.toggleCartItemNoteInput = function (idx, context) {
                const row = document.getElementById(`cartItemNoteRow-${context}-${idx}`);
                if (!row) return;
                const isHidden = row.classList.contains('hidden');
                row.classList.toggle('hidden', !isHidden);
                if (isHidden) {
                    const input = document.getElementById(`cartItemNoteInput-${context}-${idx}`);
                    if (input) {
                        input.focus();
                        input.select();
                    }
                }
            };

            window.updateCartItemNoteValue = function (idx, val) {
                if (!cart[idx]) return;
                const cleanNote = String(val ?? '').trim().substring(0, 100);
                cart[idx].notes = cleanNote || null;
                saveDraftToSession();
            };

            function syncAllPendingCartNotes() {
                cart.forEach((item, idx) => {
                    const desktopInput = document.getElementById(`cartItemNoteInput-desktop-${idx}`);
                    const mobileInput = document.getElementById(`cartItemNoteInput-mobile-${idx}`);
                    const input = desktopInput || mobileInput;
                    if (input) {
                        const clean = input.value.trim().substring(0, 100);
                        item.notes = clean || null;
                    }
                });
                saveDraftToSession();
            }

            window.saveCartItemNote = function (idx, context) {
                const input = document.getElementById(`cartItemNoteInput-${context}-${idx}`);
                if (!input || !cart[idx]) return;
                const cleanNote = input.value.trim().substring(0, 100);
                cart[idx].notes = cleanNote || null;
                saveDraftToSession();
                updateCartUI();
            };

            function updateCartUI() {
                const total = getCartTotal();
                const count = getCartItemCount();
                const hasItems = count > 0;
                const dRowsHtml = hasItems ? buildCartRowsHtml('desktop') : '';
                const mRowsHtml = hasItems ? buildCartRowsHtml('mobile') : '';

                const tableEl = document.getElementById('kasirTableNo');
                let channelSummary = '';
                if (transactionChannel === 'zendo') {
                    channelSummary = 'Zendo';
                } else if (serviceType === 'takeaway') {
                    channelSummary = 'Makan di Cafe · Bawa Pulang';
                } else if (tableEl && tableEl.value) {
                    channelSummary = `Makan di Cafe · Di Tempat · Meja ${tableEl.value}`;
                } else {
                    channelSummary = 'Makan di Cafe · Di Tempat';
                }

                // Desktop Sticky Panel
                const dCount = document.getElementById('desktopCartCountText');
                const dChan = document.getElementById('desktopCartChannelSummary');
                const dEmpty = document.getElementById('desktopCartEmpty');
                const dList = document.getElementById('desktopCartItemsList');
                const dTotal = document.getElementById('desktopCartTotalText');
                const dClear = document.getElementById('btnClearCartDesktop');
                const dPay = document.getElementById('btnOpenPayDesktop');

                if (dCount) dCount.textContent = `${count} item`;
                if (dChan) dChan.textContent = channelSummary;
                if (dEmpty) dEmpty.classList.toggle('hidden', hasItems);
                if (dList) {
                    dList.classList.toggle('hidden', !hasItems);
                    dList.innerHTML = dRowsHtml;
                }
                if (dTotal) dTotal.textContent = formatRupiah(total);
                if (dClear) dClear.classList.toggle('hidden', !hasItems);
                const cafeLocked = !isCafeOpenForTransaction();
                const cafeLockTitle = cafeLocked ? getCafeTransactionClosedMessage() : '';
                const payLockedLabel = cafeOperatingStatus && cafeOperatingStatus.is_grace_period
                    ? 'Tutup (Toleransi Pesanan)'
                    : 'Kafe Tutup (Dikunci)';

                if (dPay) {
                    dPay.disabled = !hasItems || isOffline || cafeLocked;
                    dPay.title = isOffline
                        ? 'Koneksi terputus. Transaksi belum bisa disimpan'
                        : cafeLockTitle;
                    const dPayText = document.getElementById('btnPayDesktopText');
                    if (dPayText) {
                        if (cafeLocked) {
                            dPayText.textContent = payLockedLabel;
                        } else {
                            dPayText.textContent = hasItems ? `Bayar ${formatRupiah(total)}` : 'Pilih menu dulu';
                        }
                    }
                }

                // Mobile Bottom Bar
                const mBarCount = document.getElementById('mobileBarItemCount');
                const mBarTotal = document.getElementById('mobileBarTotalText');
                if (mBarCount) mBarCount.textContent = `${count} item`;
                if (mBarTotal) mBarTotal.textContent = formatRupiah(total);

                // Mobile Bottom Sheet
                const mChan = document.getElementById('mobileSheetChannelSummary');
                const mEmpty = document.getElementById('mobileSheetEmpty');
                const mList = document.getElementById('mobileSheetItemsList');
                const mTotal = document.getElementById('mobileSheetTotalText');
                const mClear = document.getElementById('btnClearCartMobile');
                const mPay = document.getElementById('btnOpenPayMobile');

                if (mChan) mChan.textContent = `${channelSummary} • ${count} item`;
                if (mEmpty) mEmpty.classList.toggle('hidden', hasItems);
                if (mList) {
                    mList.classList.toggle('hidden', !hasItems);
                    mList.innerHTML = mRowsHtml;
                }
                if (mTotal) mTotal.textContent = formatRupiah(total);
                if (mClear) mClear.classList.toggle('hidden', !hasItems);
                if (mPay) {
                    mPay.disabled = !hasItems || isOffline || cafeLocked;
                    mPay.title = isOffline
                        ? 'Koneksi terputus. Transaksi belum bisa disimpan'
                        : cafeLockTitle;
                    const mPayText = document.getElementById('btnPayMobileText');
                    if (mPayText) {
                        if (cafeLocked) {
                            mPayText.textContent = payLockedLabel;
                        } else {
                            mPayText.textContent = hasItems ? `Bayar ${formatRupiah(total)}` : 'Pilih menu dulu';
                        }
                    }
                }

                // Update badge jumlah & status sisa stok di kartu menu secara dinamis
                Object.keys(catalogMap).forEach((idKey) => {
                    const badge = document.getElementById(`menuCardQtyBadge-${idKey}`);
                    const stockText = document.getElementById(`menuCardStockText-${idKey}`);
                    const availStock = getMenuAvailableStock(idKey);
                    const inCart = getMenuQtyInCart(idKey);
                    const remaining = Math.max(0, availStock - inCart);

                    if (badge) {
                        badge.textContent = String(inCart);
                        badge.classList.toggle('hidden', inCart <= 0);
                        badge.classList.toggle('inline-flex', inCart > 0);
                    }

                    if (stockText) {
                        if (availStock <= 0) {
                            stockText.textContent = 'Habis';
                            stockText.className = 'text-sm font-semibold tabular-nums text-danger';
                        } else if (inCart > 0 && remaining <= 0) {
                            stockText.textContent = 'Maks di keranjang';
                            stockText.className = 'text-sm font-bold tabular-nums text-warning';
                        } else if (inCart > 0 && remaining <= 3) {
                            stockText.textContent = `Sisa ${remaining} lagi`;
                            stockText.className = 'text-sm font-bold tabular-nums text-warning';
                        } else if (availStock <= 5) {
                            stockText.textContent = `Stok: ${availStock}`;
                            stockText.className = 'text-sm font-semibold tabular-nums text-warning';
                        } else {
                            stockText.textContent = `Stok: ${availStock}`;
                            stockText.className = 'text-sm font-semibold tabular-nums text-sub';
                        }
                    }
                });
            }

            window.openMobileCartSheet = function () {
                registerModalOpen('mobileCartSheetOverlay', document.getElementById('mobileCartBottomBar') || document.getElementById('btnMobileCartSheetClose'), closeMobileCartSheet);
                const overlay = document.getElementById('mobileCartSheetOverlay');
                if (!overlay) return;
                overlay.classList.remove('hidden');
                overlay.classList.add('flex');
                document.body.style.overflow = 'hidden';
            };

            window.closeMobileCartSheet = function () {
                const overlay = document.getElementById('mobileCartSheetOverlay');
                if (!overlay) return;
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
                document.body.style.overflow = '';
                handleModalClosed('mobileCartSheetOverlay');
            };

            window.openClearCartConfirm = function () {
                if (cart.length === 0) return;
                registerModalOpen('kasirConfirmClearModal', document.getElementById('btnClearCartDesktop') || document.getElementById('btnClearCartMobile'), closeClearCartConfirm);
                const modal = document.getElementById('kasirConfirmClearModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            window.closeClearCartConfirm = function () {
                const modal = document.getElementById('kasirConfirmClearModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
                handleModalClosed('kasirConfirmClearModal');
            };

            window.confirmClearCart = function () {
                cart = [];
                scannedOrder = null;
                renderScannedOrderBanner();
                clearDraftSession();
                updateCartUI();
                closeClearCartConfirm();
                closeMobileCartSheet();
                showToast('Berhasil mengosongkan keranjang.', 'success');
            };

            // -----------------------------------------------------------------
            // Scan Barcode (Kamera Fullscreen di HP, Modal Tengah <=480px di Tablet/Desktop)
            // -----------------------------------------------------------------
            window.openBarcodeScanner = function (mode) {
                barcodeScannerMode = mode === 'qris_slip' ? 'qris_slip' : 'order';
                if (barcodeScannerMode === 'order' && !isCafeOpenForTransaction()) {
                    showToast(getCafeTransactionClosedMessage(), 'error');
                    return;
                }
                if (barcodeScannerMode === 'order' && transactionChannel !== 'direct') {
                    return;
                }
                isProcessingBarcode = false;
                torchEnabled = false;

                const defaultTrigger = barcodeScannerMode === 'qris_slip'
                    ? document.getElementById('btnScanQrisSlipModal')
                    : document.getElementById('btnOpenBarcodeScanner');
                registerModalOpen('kasirBarcodeModal', defaultTrigger, closeBarcodeScanner);

                const titleEl = document.getElementById('barcodeModalTitle');
                if (titleEl) {
                    titleEl.textContent = barcodeScannerMode === 'qris_slip'
                        ? 'Scan Barcode Slip QRIS'
                        : 'Scan Barcode Pesanan';
                }

                const manualInput = document.getElementById('manualBarcodeInput');
                if (manualInput) manualInput.value = '';

                const fallback = document.getElementById('barcodeCameraFallback');
                const guide = document.getElementById('barcodeGuideOverlay');
                const torchBtn = document.getElementById('btnToggleTorch');
                if (fallback) fallback.classList.add('hidden');
                if (guide) guide.classList.remove('hidden');
                if (torchBtn) {
                    torchBtn.classList.add('hidden');
                    torchBtn.classList.remove('inline-flex');
                }

                const modal = document.getElementById('kasirBarcodeModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';

                startCameraStream();
            };

            async function startCameraStream() {
                await stopCameraStream();

                if (!window.NucomuBarcode || typeof window.NucomuBarcode.startSmartCamera !== 'function') {
                    showCameraFallback('Pemindai kamera belum siap. Silakan foto barcode, ketik kode pesanan, atau input menu manual.');
                    return;
                }

                try {
                    html5QrInstance = await window.NucomuBarcode.startSmartCamera(
                        'kasirBarcodeReader',
                        (decodedText) => {
                            handleDecodedBarcode(decodedText);
                        },
                        { fps: 12 }
                    );

                    // Cek apakah perangkat mendukung lampu senter (torch)
                    setTimeout(() => {
                        if (html5QrInstance && window.NucomuBarcode.isTorchSupported(html5QrInstance, 'kasirBarcodeReader')) {
                            const torchBtn = document.getElementById('btnToggleTorch');
                            if (torchBtn) {
                                torchBtn.classList.remove('hidden');
                                torchBtn.classList.add('inline-flex');
                            }
                        }
                    }, 400);
                } catch (err) {
                    const friendly = (err && err.code === 'INSECURE_CONTEXT')
                        ? 'Kamera langsung tidak tersedia di alamat ini. Gunakan tombol Foto Barcode, ketik kode pesanan, atau input menu manual.'
                        : 'Izin kamera belum diaktifkan atau kamera tidak tersedia. Gunakan Foto Barcode, ketik kode pesanan, atau input menu manual.';
                    showCameraFallback(friendly);
                }
            }

            function showCameraFallback(message) {
                const fallback = document.getElementById('barcodeCameraFallback');
                const text = document.getElementById('barcodeCameraFallbackText');
                const guide = document.getElementById('barcodeGuideOverlay');
                if (text) text.textContent = message;
                if (fallback) fallback.classList.remove('hidden');
                if (guide) guide.classList.add('hidden');
            }

            async function stopCameraStream() {
                if (!html5QrInstance) return;
                const inst = html5QrInstance;
                html5QrInstance = null;
                torchEnabled = false;
                try {
                    await inst.stop();
                } catch (e) {}
                try {
                    inst.clear();
                } catch (e) {}
            }

            window.toggleBarcodeTorch = async function () {
                if (!html5QrInstance || !window.NucomuBarcode) return;
                const next = !torchEnabled;
                const ok = await window.NucomuBarcode.setTorchEnabled(html5QrInstance, next, 'kasirBarcodeReader');
                if (ok) {
                    torchEnabled = next;
                    const textEl = document.getElementById('btnToggleTorchText');
                    if (textEl) textEl.textContent = torchEnabled ? 'Matikan Senter' : 'Senter';
                } else {
                    showToast('Senter tidak didukung di perangkat ini.', 'warning');
                }
            };

            window.closeBarcodeScanner = function () {
                stopCameraStream();
                const modal = document.getElementById('kasirBarcodeModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
                if (document.getElementById('kasirPaymentModal')?.classList.contains('hidden') &&
                    document.getElementById('kasirHelpModal')?.classList.contains('hidden')) {
                    document.body.style.overflow = '';
                }
                handleModalClosed('kasirBarcodeModal');
            };

            window.handleBarcodePhotoUpload = async function (inputEl) {
                const file = inputEl && inputEl.files ? inputEl.files[0] : null;
                if (!file) return;
                inputEl.value = '';

                try {
                    const decoded = await window.NucomuBarcode.scanImageFile('kasirBarcodeFileReaderHidden', file);
                    handleDecodedBarcode(decoded);
                } catch (e) {
                    showToast('Barcode tidak terbaca dari foto. Coba foto lebih jelas atau ketik kode manual.', 'error');
                }
            };

            window.handleManualBarcodeSubmit = function (event) {
                event.preventDefault();
                const input = document.getElementById('manualBarcodeInput');
                const val = (input ? input.value : '').trim();
                if (!val) {
                    showToast('Masukkan kode pesanan terlebih dahulu.', 'warning');
                    return;
                }
                handleDecodedBarcode(val);
            };

            async function handleDecodedBarcode(rawText) {
                if (isProcessingBarcode) return;
                isProcessingBarcode = true;

                // Getar singkat jika didukung perangkat
                try {
                    if (navigator.vibrate) {
                        navigator.vibrate(120);
                    }
                } catch (e) {}

                const cleanCode = window.NucomuBarcode
                    ? window.NucomuBarcode.extractOrderCode(rawText)
                    : String(rawText || '').trim().toUpperCase();

                closeBarcodeScanner();

                // Mode verifikasi slip QRIS
                if (barcodeScannerMode === 'qris_slip') {
                    const noteEl = document.getElementById('qrisSlipVerifiedNote');
                    if (noteEl) {
                        noteEl.textContent = `Barcode slip terbaca: ${cleanCode || rawText}`;
                        noteEl.classList.remove('hidden');
                    }
                    showToast('Barcode slip QRIS terbaca. Silakan centang konfirmasi pembayaran.', 'success');
                    isProcessingBarcode = false;
                    return;
                }

                // Mode scan barcode pesanan pelanggan -> isi keranjang otomatis
                await lookupAndPopulateOrder(cleanCode);
                isProcessingBarcode = false;
            }

            async function lookupAndPopulateOrder(code) {
                if (!code) {
                    showToast('Kode barcode tidak valid.', 'error');
                    return;
                }

                try {
                    const res = await fetch(`${ROUTES.lookupOrder}?code=${encodeURIComponent(code)}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (handleKasirUnauthorized(res)) return;
                    const data = await res.json();

                    if (!res.ok || !data.success || !data.order) {
                        showToast(data.message || `Pesanan ${code} tidak ditemukan.`, 'error');
                        return;
                    }

                    applyScannedOrderToCart(data.order);
                } catch (e) {
                    showToast('Gagal mencari pesanan. Periksa sambungan lalu coba lagi.', 'error');
                }
            }

            function applyScannedOrderToCart(orderData) {
                if (!orderData) return;

                if (!isCafeOpenForTransaction()) {
                    showToast(getCafeTransactionClosedMessage(), 'error');
                    return;
                }

                if (orderData.status === 'cancelled') {
                    showToast(`Pesanan #${orderData.code} sudah dibatalkan.`, 'error');
                    return;
                }
                if (orderData.payment_status === 'paid') {
                    showToast(`Pesanan #${orderData.code} sudah dibayar sebelumnya.`, 'warning');
                    return;
                }

                // Pastikan jenis transaksi adalah Makan di Cafe dan layanan Di Tempat
                selectTransactionChannel('direct');
                selectServiceType('dine_in');

                const originalQtys = {};
                const loadedItems = [];

                (orderData.items || []).forEach((it) => {
                    const mid = it.menu_id ? Number(it.menu_id) : null;
                    const qty = Math.max(1, Number(it.qty) || 1);
                    if (mid) {
                        originalQtys[String(mid)] = (originalQtys[String(mid)] || 0) + qty;
                    }
                    const opts = Array.isArray(it.options) ? it.options : [];
                    const optKey = opts.map((o) => (typeof o === 'string' ? o : o.name)).sort().join('|');
                    loadedItems.push({
                        key: `${mid || it.menu_name}::${optKey}`,
                        menu_id: mid,
                        menu_name: String(it.menu_name || 'Menu'),
                        unit_price: Math.max(0, Number(it.unit_price) || 0),
                        qty,
                        options: opts,
                        notes: it.notes ? String(it.notes).substring(0, 100) : null,
                    });
                });

                scannedOrder = {
                    id: Number(orderData.id),
                    code: String(orderData.code),
                    table_number: orderData.table_number ? String(orderData.table_number) : '',
                    customer_name: orderData.customer_name ? String(orderData.customer_name) : '',
                    originalQtys,
                };

                cart = loadedItems;

                const tableEl = document.getElementById('kasirTableNo');
                if (tableEl && scannedOrder.table_number) {
                    tableEl.value = scannedOrder.table_number;
                }
                const nameEl = document.getElementById('kasirCustomerNameDirect');
                if (nameEl && scannedOrder.customer_name && scannedOrder.customer_name !== 'Pelanggan Cafe') {
                    nameEl.value = scannedOrder.customer_name;
                }

                renderScannedOrderBanner();
                saveDraftToSession();
                updateCartUI();

                const msg = scannedOrder.table_number
                    ? `Berhasil! Pesanan Meja ${scannedOrder.table_number} masuk keranjang.`
                    : `Berhasil! Pesanan #${scannedOrder.code} masuk keranjang.`;
                showToast(msg, 'success');
            }

            // -----------------------------------------------------------------
            // Popup Pembayaran (Cash | QRIS)
            // -----------------------------------------------------------------
            window.openPaymentPopup = function () {
                if (!isCafeOpenForTransaction()) {
                    showToast(getCafeTransactionClosedMessage(), 'error');
                    return;
                }
                syncAllPendingCartNotes();
                if (cart.length === 0) {
                    showToast('Pilih minimal 1 menu terlebih dahulu.', 'warning');
                    return;
                }

                registerModalOpen('kasirPaymentModal', document.getElementById('btnOpenPayDesktop') || document.getElementById('btnOpenPayMobile'), closePaymentPopup);

                closeMobileCartSheet();

                const total = getCartTotal();
                selectedPaymentMethod = 'cash';
                cashReceivedAmount = 0;
                isSubmittingPayment = false;

                document.getElementById('paymentFormView').classList.remove('hidden');
                document.getElementById('paymentSuccessView').classList.add('hidden');
                document.getElementById('paymentSuccessView').classList.remove('flex');
                document.getElementById('paymentErrorBox').classList.add('hidden');

                document.getElementById('payCashTotalText').textContent = formatRupiah(total);
                document.getElementById('payQrisTotalText').textContent = formatRupiah(total);

                const cashInput = document.getElementById('payCashReceivedInput');
                if (cashInput) cashInput.value = '';

                const qrisCheck = document.getElementById('payQrisConfirmCheck');
                if (qrisCheck) qrisCheck.checked = false;

                const qrisSlipNote = document.getElementById('qrisSlipVerifiedNote');
                if (qrisSlipNote) {
                    qrisSlipNote.textContent = '';
                    qrisSlipNote.classList.add('hidden');
                }

                selectPaymentMethod('cash');

                const modal = document.getElementById('kasirPaymentModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';

                setTimeout(() => {
                    if (cashInput) cashInput.focus();
                }, 120);
            };

            window.closePaymentPopup = function () {
                if (isSubmittingPayment) return;
                const modal = document.getElementById('kasirPaymentModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
                document.body.style.overflow = '';
                handleModalClosed('kasirPaymentModal');
            };

            window.selectPaymentMethod = function (method) {
                selectedPaymentMethod = method === 'qris' ? 'qris' : 'cash';
                const isCash = selectedPaymentMethod === 'cash';

                const cashCard = document.getElementById('payMethodCard-cash');
                const qrisCard = document.getElementById('payMethodCard-qris');
                const cashPanel = document.getElementById('paymentPanel-cash');
                const qrisPanel = document.getElementById('paymentPanel-qris');

                if (cashCard) {
                    cashCard.setAttribute('aria-checked', String(isCash));
                    cashCard.className = isCash
                        ? 'min-h-[48px] px-3.5 rounded-lg border-2 border-forest bg-forest-soft text-forest text-sm font-extrabold flex items-center justify-center gap-2 cursor-pointer transition-all shadow-xs'
                        : 'min-h-[48px] px-3.5 rounded-lg border border-transparent bg-transparent text-sub hover:text-ink text-sm font-bold flex items-center justify-center gap-2 cursor-pointer transition-all';
                }
                if (qrisCard) {
                    qrisCard.setAttribute('aria-checked', String(!isCash));
                    qrisCard.className = !isCash
                        ? 'min-h-[48px] px-3.5 rounded-lg border-2 border-forest bg-forest-soft text-forest text-sm font-extrabold flex items-center justify-center gap-2 cursor-pointer transition-all shadow-xs'
                        : 'min-h-[48px] px-3.5 rounded-lg border border-transparent bg-transparent text-sub hover:text-ink text-sm font-bold flex items-center justify-center gap-2 cursor-pointer transition-all';
                }

                if (cashPanel) cashPanel.classList.toggle('hidden', !isCash);
                if (qrisPanel) qrisPanel.classList.toggle('hidden', isCash);

                if (isCash) {
                    setTimeout(() => {
                        const cashInput = document.getElementById('payCashReceivedInput');
                        if (cashInput) cashInput.focus();
                    }, 50);
                }

                document.getElementById('paymentErrorBox').classList.add('hidden');
                updatePaymentPrimaryButton();
            };

            window.handleCashInput = function (inputEl) {
                const digits = String(inputEl.value || '').replace(/\D/g, '');
                cashReceivedAmount = digits ? parseInt(digits, 10) : 0;
                inputEl.value = digits ? formatPlainNumber(cashReceivedAmount) : '';
                updatePaymentPrimaryButton();
            };

            window.setQuickCashAmount = function (val) {
                const total = getCartTotal();
                cashReceivedAmount = val === 'exact' ? total : Number(val) || 0;
                const cashInput = document.getElementById('payCashReceivedInput');
                if (cashInput) {
                    cashInput.value = cashReceivedAmount > 0 ? formatPlainNumber(cashReceivedAmount) : '';
                }
                updatePaymentPrimaryButton();
            };

            window.updatePaymentPrimaryButton = function () {
                const total = getCartTotal();
                const btn = document.getElementById('btnPaymentConfirm');
                const btnText = document.getElementById('btnPaymentConfirmText');
                const changeBox = document.getElementById('payCashChangeBox');
                const changeLabel = document.getElementById('payCashChangeLabel');
                const changeText = document.getElementById('payCashChangeText');

                if (!btn || !btnText) return;
                if (isSubmittingPayment) return;

                if (isOffline) {
                    btn.disabled = true;
                    btnText.textContent = 'Koneksi terputus';
                    return;
                }

                if (!isCafeOpenForTransaction()) {
                    btn.disabled = true;
                    btnText.textContent = cafeOperatingStatus && cafeOperatingStatus.is_grace_period
                        ? 'Kafe Tutup (Toleransi Pesanan)'
                        : 'Kafe Tutup (Transaksi Dikunci)';
                    return;
                }

                if (selectedPaymentMethod === 'cash') {
                    const diff = cashReceivedAmount - total;
                    if (diff < 0) {
                        const shortfall = formatRupiah(Math.abs(diff));
                        if (changeLabel) changeLabel.textContent = 'Kekurangan';
                        if (changeText) {
                            changeText.textContent = `Uang kurang ${shortfall}`;
                            changeText.className = 'text-xl sm:text-2xl font-extrabold text-danger tabular-nums text-right';
                        }
                        if (changeBox) {
                            changeBox.className = 'rounded-2xl border border-danger/30 bg-danger-soft p-4 flex items-baseline justify-between gap-3';
                        }
                        btn.disabled = true;
                        btnText.textContent = `Uang kurang ${shortfall}`;
                    } else {
                        if (changeLabel) changeLabel.textContent = 'Kembalian';
                        if (changeText) {
                            changeText.textContent = formatRupiah(diff);
                            changeText.className = 'text-2xl sm:text-3xl font-extrabold text-forest tabular-nums text-right';
                        }
                        if (changeBox) {
                            changeBox.className = 'rounded-2xl border border-forest/30 bg-forest-soft p-4 flex items-baseline justify-between gap-3';
                        }
                        btn.disabled = false;
                        btnText.textContent = 'Selesaikan';
                    }
                } else {
                    const checked = Boolean(document.getElementById('payQrisConfirmCheck')?.checked);
                    btn.disabled = !checked;
                    btnText.textContent = 'Pembayaran sudah diterima';
                }
            };

            function openExcessCashModal(cashAmount, totalBill) {
                registerModalOpen('kasirExcessCashModal', document.getElementById('btnPaymentConfirm'), closeExcessCashModal);
                const modal = document.getElementById('kasirExcessCashModal');
                const titleEl = document.getElementById('excessCashModalTitle');
                const descEl = document.getElementById('excessCashModalDesc');
                if (titleEl) {
                    titleEl.textContent = `Uang diterima ${formatRupiah(cashAmount)}, benar?`;
                }
                if (descEl) {
                    descEl.textContent = `Jumlah uang diterima (${formatRupiah(cashAmount)}) lebih dari 10 kali total tagihan (${formatRupiah(totalBill)}). Pastikan nominal uang tunai sudah tepat sebelum transaksi disimpan.`;
                }
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                }
            }

            window.closeExcessCashModal = function () {
                const modal = document.getElementById('kasirExcessCashModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
                handleModalClosed('kasirExcessCashModal');
            };

            window.fixExcessCash = function () {
                closeExcessCashModal();
                const input = document.getElementById('payCashReceivedInput');
                if (input) {
                    input.focus();
                    input.select();
                }
            };

            window.confirmExcessCashAndSubmit = function () {
                closeExcessCashModal();
                isExcessCashConfirmed = true;
                submitKasirPayment();
            };

            window.submitKasirPayment = async function () {
                if (isSubmittingPayment) return;
                if (cart.length === 0) return;

                if (!isCafeOpenForTransaction()) {
                    const closedMsg = getCafeTransactionClosedMessage();
                    const errBoxEarly = document.getElementById('paymentErrorBox');
                    if (errBoxEarly) {
                        errBoxEarly.textContent = closedMsg;
                        errBoxEarly.classList.remove('hidden');
                    }
                    showToast(closedMsg, 'error');
                    updatePaymentPrimaryButton();
                    return;
                }

                const total = getCartTotal();

                // Peringatan konfirmasi cash berlebih (> 10x total tagihan)
                if (selectedPaymentMethod === 'cash' && cashReceivedAmount > total * 10 && !isExcessCashConfirmed) {
                    openExcessCashModal(cashReceivedAmount, total);
                    return;
                }

                if (selectedPaymentMethod === 'cash' && cashReceivedAmount < total) {
                    updatePaymentPrimaryButton();
                    return;
                }
                if (selectedPaymentMethod === 'qris' && !document.getElementById('payQrisConfirmCheck')?.checked) {
                    updatePaymentPrimaryButton();
                    return;
                }

                // Cegah klik ganda (nonaktifkan tombol selama memproses)
                isSubmittingPayment = true;
                const btn = document.getElementById('btnPaymentConfirm');
                const btnText = document.getElementById('btnPaymentConfirmText');
                const backBtn = document.getElementById('btnPaymentBack');
                const errBox = document.getElementById('paymentErrorBox');

                if (btn) btn.disabled = true;
                if (backBtn) backBtn.disabled = true;
                if (btnText) btnText.textContent = 'Menyimpan transaksi...';
                if (errBox) errBox.classList.add('hidden');

                const tableEl = document.getElementById('kasirTableNo');
                const nameEl = transactionChannel === 'zendo'
                    ? document.getElementById('kasirCustomerNameZendo')
                    : document.getElementById('kasirCustomerNameDirect');

                syncAllPendingCartNotes();

                const payload = {
                    source_order_id: scannedOrder ? scannedOrder.id : null,
                    order_channel: transactionChannel,
                    service_type: transactionChannel === 'direct' ? serviceType : null,
                    order_type: transactionChannel === 'zendo' ? 'take_away' : 'dine_in',
                    table_no: (transactionChannel === 'direct' && serviceType !== 'takeaway' && tableEl) ? tableEl.value : '',
                    customer_name: nameEl ? nameEl.value.trim() : '',
                    payment_method: selectedPaymentMethod,
                    payment_status: 'paid',
                    cash_received: selectedPaymentMethod === 'cash' ? cashReceivedAmount : total,
                    qris_verified: selectedPaymentMethod === 'qris'
                        ? Boolean(document.getElementById('payQrisConfirmCheck')?.checked)
                        : null,
                    items: cart.map((item) => ({
                        menu_id: item.menu_id,
                        menu_name: item.menu_name,
                        unit_price: item.unit_price,
                        qty: item.qty,
                        options: item.options || [],
                        notes: item.notes ? String(item.notes).substring(0, 100) : null,
                    })),
                };

                try {
                    const res = await fetch(ROUTES.storeOrder, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                        body: JSON.stringify(payload),
                    });

                    if (handleKasirUnauthorized(res, errBox)) {
                        isSubmittingPayment = false;
                        if (backBtn) backBtn.disabled = false;
                        updatePaymentPrimaryButton();
                        return;
                    }

                    const data = await res.json();

                    if (data && data.cafe_status) {
                        applyCafeOperatingStatus(data.cafe_status);
                    }

                    if (!res.ok || !data.success) {
                        const msg = data.message
                            || (data.errors ? Object.values(data.errors).flat()[0] : null)
                            || 'Transaksi belum bisa disimpan. Periksa kembali data pesanan.';
                        if (errBox) {
                            errBox.textContent = msg;
                            errBox.classList.remove('hidden');
                        }
                        showToast(msg, 'error');
                        isSubmittingPayment = false;
                        if (backBtn) backBtn.disabled = false;
                        updatePaymentPrimaryButton();
                        return;
                    }

                    // Reset flag konfirmasi cash berlebih
                    isExcessCashConfirmed = false;

                    // Catat ID order kasir agar tidak mentrigger notifikasi suara buatan sendiri
                    if (data.order && data.order.id) {
                        cashierCreatedOrderIds.add(Number(data.order.id));
                        knownOrderIds.add(Number(data.order.id));
                    }

                    // Perbarui stok lokal & tampilan kartu menu
                    if (data.stocks && typeof data.stocks === 'object') {
                        applyStockUpdates(data.stocks);
                    }

                    // Masukkan pesanan baru ke daftar menu Pesanan & Riwayat secara langsung
                    if (data.order) {
                        const existingIdx = recentOrders.findIndex((o) => Number(o.id) === Number(data.order.id));
                        if (existingIdx >= 0) {
                            recentOrders[existingIdx] = data.order;
                        } else {
                            recentOrders.unshift(data.order);
                        }
                        renderOrdersTab();
                        renderRiwayatTab();
                        updateNewOrdersBadge(data.stats?.new_orders_count);
                    }

                    // Bersihkan draft keranjang
                    cart = [];
                    scannedOrder = null;
                    clearDraftSession();
                    renderScannedOrderBanner();
                    updateCartUI();

                    // Tampilkan layar sukses
                    showPaymentSuccessScreen(data);
                    showToast(data.message || 'Berhasil menyimpan transaksi.', 'success');
                } catch (e) {
                    const msg = 'Koneksi terputus saat menyimpan transaksi. Silakan coba lagi.';
                    if (errBox) {
                        errBox.textContent = msg;
                        errBox.classList.remove('hidden');
                    }
                    showToast(msg, 'error');
                } finally {
                    isSubmittingPayment = false;
                    if (backBtn) backBtn.disabled = false;
                }
            };

            // -----------------------------------------------------------------
            // Shared Item List Renderer & Cetak Struk (Batch C)
            // Digunakan bersama oleh: Layar Sukses, Lihat Detail, Kartu Pesanan, & Struk Cetak
            // -----------------------------------------------------------------
            function extractNoteFromItem(item) {
                if (!item) return '';
                if (item.notes && String(item.notes).trim() !== '') {
                    return String(item.notes).trim();
                }
                if (item.item_notes && String(item.item_notes).trim() !== '') {
                    return String(item.item_notes).trim();
                }
                if (Array.isArray(item.options)) {
                    for (const opt of item.options) {
                        if (typeof opt === 'string' && opt.startsWith('Catatan: ')) {
                            return opt.replace('Catatan: ', '').trim();
                        }
                        if (typeof opt === 'object' && opt !== null && opt.note) {
                            return String(opt.note).trim();
                        }
                    }
                }
                return '';
            }

            function renderKasirItemsList(items, context = 'success') {
                if (!Array.isArray(items) || items.length === 0) return '';

                if (context === 'receipt') {
                    return items.map((i) => {
                        const note = extractNoteFromItem(i);
                        const subtotal = i.line_total || (i.unit_price * i.qty);
                        return `
                            <div class="receipt-item-row" style="margin-bottom: 4px; break-inside: avoid;">
                                <div style="font-weight: 700; word-break: break-word;">${escapeHtml(i.menu_name)}</div>
                                <div style="text-align: right; font-variant-numeric: tabular-nums;">${i.qty} x ${formatRupiah(i.unit_price)} = ${formatRupiah(subtotal)}</div>
                                ${note ? `<div style="font-style: italic; color: #000; margin-top: 1px; word-break: break-word;">Catatan: ${escapeHtml(note)}</div>` : ''}
                            </div>
                        `;
                    }).join('');
                }

                if (context === 'card') {
                    return items.map((i) => {
                        const note = extractNoteFromItem(i);
                        return `
                            <li class="py-2 first:pt-0 last:pb-0">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="text-base font-semibold text-ink leading-snug">${escapeHtml(i.menu_name)}</span>
                                    <span class="text-base font-bold text-ink shrink-0 tabular-nums">x${i.qty}</span>
                                </div>
                                ${note ? `<p class="text-sm italic text-[#4A5F54] mt-0.5">Catatan: ${escapeHtml(note)}</p>` : ''}
                            </li>
                        `;
                    }).join('');
                }

                // Default: 'success' / 'detail' modal item list
                return items.map((it) => {
                    const note = extractNoteFromItem(it);
                    const subtotal = it.line_total || (it.unit_price * it.qty);
                    return `
                        <li class="py-2 border-b border-line/40 last:border-0">
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-bold text-ink text-sm sm:text-base leading-snug">${escapeHtml(it.menu_name)} x${it.qty}</span>
                                <span class="tabular-nums font-semibold text-sm sm:text-base shrink-0">${formatRupiah(subtotal)}</span>
                            </div>
                            ${note ? `<p class="text-sm italic text-[#4A5F54] mt-1">Catatan: ${escapeHtml(note)}</p>` : ''}
                        </li>
                    `;
                }).join('');
            }

            window.printReceipt = function (orderData) {
                const order = orderData || currentReceiptOrder;
                if (!order) {
                    showToast('Data pesanan tidak ditemukan.', 'error');
                    return;
                }

                const printArea = document.getElementById('receiptPrintArea');
                if (!printArea) {
                    showToast('Struk belum bisa dicetak, coba lagi', 'error');
                    return;
                }

                const code = order.code || '001';
                const isZendo = order.order_channel === 'zendo' || order.channel === 'zendo' || Boolean(order.is_zendo);
                const isTakeaway = !isZendo && (order.service_type === 'takeaway' || order.service_type_key === 'take_away' || order.order_type === 'take_away');
                const tableSuffix = (!isTakeaway && (order.table_no || order.table_number))
                    ? ` (Meja ${order.table_no || order.table_number})`
                    : '';
                const channelLabel = isZendo
                    ? (order.channel_display_label || 'Zendo')
                    : `Makan di Cafe${tableSuffix}`;
                const isCash = String(order.payment_method || '').toLowerCase() === 'cash';
                const methodLabel = isCash ? 'Cash' : 'QRIS';

                let timeStr = order.created_at || '';
                if (!timeStr) {
                    const now = new Date();
                    timeStr = now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })
                        + ', ' + String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
                }
                if (!timeStr.includes('WIB')) {
                    timeStr += ' WIB';
                }

                const customerName = order.customer_name && order.customer_name !== 'Pelanggan Cafe'
                    ? order.customer_name
                    : '';

                const itemsHtml = renderKasirItemsList(order.items || [], 'receipt');

                printArea.innerHTML = `
                    <div style="text-align: left; margin-bottom: 4px;">
                        <div style="font-size: 14px; font-weight: 800; letter-spacing: 0.5px;">${escapeHtml(CAFE_INFO.name)}</div>
                        ${CAFE_INFO.address ? `<div style="font-size: 10px; color: #333; margin-top: 2px;">${escapeHtml(CAFE_INFO.address)}</div>` : ''}
                        ${CAFE_INFO.phone ? `<div style="font-size: 10px; color: #333;">Telp/WA: ${escapeHtml(CAFE_INFO.phone)}</div>` : ''}
                    </div>
                    <div style="border-bottom: 1px dashed #000; margin: 6px 0;"></div>
                    <div style="font-size: 10.5px; line-height: 1.4;">
                        <div>No. Pesanan : #${escapeHtml(code)}</div>
                        <div>Waktu       : ${escapeHtml(timeStr)}</div>
                        ${CAFE_INFO.cashierName ? `<div>Kasir       : ${escapeHtml(CAFE_INFO.cashierName)}</div>` : ''}
                        <div>Transaksi   : ${escapeHtml(channelLabel)}</div>
                        ${isZendo ? '' : (isTakeaway
                            ? `<div style="font-size: 11px; font-weight: 800; margin-top: 1px;">Layanan     : <strong>BAWA PULANG</strong></div>`
                            : `<div>Layanan     : Di Tempat</div>`
                        )}
                        ${customerName ? `<div>Pelanggan   : ${escapeHtml(customerName)}</div>` : ''}
                    </div>
                    <div style="border-bottom: 1px dashed #000; margin: 6px 0;"></div>
                    <div style="margin: 4px 0;">
                        ${itemsHtml}
                    </div>
                    <div style="border-bottom: 1px dashed #000; margin: 6px 0;"></div>
                    <div style="font-size: 11px; line-height: 1.4;">
                        <div style="font-weight: 800; font-size: 13px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 3px;">
                            <span>TOTAL</span>
                            <span style="font-variant-numeric: tabular-nums;">${formatRupiah(order.total || order.payable_amount || 0)}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2px;">
                            <span>Metode Bayar</span>
                            <span style="font-weight: 700;">${methodLabel}</span>
                        </div>
                        ${isCash ? `
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2px;">
                            <span>Uang Diterima</span>
                            <span style="font-variant-numeric: tabular-nums;">${formatRupiah(order.cash_received || 0)}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2px;">
                            <span>Kembalian</span>
                            <span style="font-variant-numeric: tabular-nums;">${formatRupiah(order.change_amount || 0)}</span>
                        </div>
                        ` : ''}
                    </div>
                    <div style="border-bottom: 1px dashed #000; margin: 6px 0;"></div>
                    <div style="text-align: center; margin-top: 6px; font-weight: 600;">Terima kasih, selamat menikmati!</div>
                    <div style="height: 10mm;"></div>
                `;

                try {
                    window.print();
                } catch (err) {
                    showToast('Struk belum bisa dicetak, coba lagi', 'error');
                }
            };

            window.handlePrintReceiptClick = function () {
                printReceipt(currentReceiptOrder);
            };

            function showPaymentSuccessScreen(data) {
                const order = data.order || {};
                currentReceiptOrder = order;
                const code = order.code || '001';
                const isZendo = order.order_channel === 'zendo' || order.channel === 'zendo' || Boolean(order.is_zendo);
                const isTakeaway = !isZendo && (order.service_type === 'takeaway' || order.service_type_key === 'take_away' || order.order_type === 'take_away');
                const tableSuffix = (!isTakeaway && (order.table_no || order.table_number))
                    ? ` (Meja ${order.table_no || order.table_number})`
                    : '';
                const channelLabel = isZendo
                    ? (order.channel_display_label || 'Zendo')
                    : `Makan di Cafe${tableSuffix}`;
                const methodLabel = order.payment_method === 'qris' ? 'QRIS' : 'Cash';

                const titleEl = document.getElementById('successTitleText');
                const iconEl = document.getElementById('successIcon');
                const iconContainer = document.getElementById('successIconContainer');
                if (titleEl) titleEl.textContent = 'Berhasil!';
                if (iconEl) iconEl.className = 'fa-solid fa-check text-3xl';
                if (iconContainer) iconContainer.className = 'w-16 h-16 rounded-full bg-forest-soft text-forest flex items-center justify-center mx-auto';

                document.getElementById('successMessageText').textContent = `Pesanan #${code} masuk ke menu Pesanan`;
                document.getElementById('successChannelText').textContent = channelLabel;

                const serviceRow = document.getElementById('successServiceTypeRow');
                const serviceText = document.getElementById('successServiceTypeText');
                if (serviceRow && serviceText) {
                    if (isZendo) {
                        serviceRow.classList.add('hidden');
                    } else {
                        serviceRow.classList.remove('hidden');
                        serviceText.textContent = isTakeaway ? 'Bawa Pulang' : 'Di Tempat';
                    }
                }

                const methodRow = document.getElementById('successMethodRow');
                const methodText = document.getElementById('successMethodText');
                if (methodRow) methodRow.classList.remove('hidden');
                if (methodText) methodText.textContent = methodLabel;

                document.getElementById('successTotalText').textContent = formatRupiah(order.total || 0);

                const cashSummary = document.getElementById('successCashSummary');
                if (order.payment_method === 'cash') {
                    cashSummary.classList.remove('hidden');
                    document.getElementById('successCashReceivedText').textContent = formatRupiah(order.cash_received || 0);
                    document.getElementById('successChangeText').textContent = formatRupiah(order.change_amount || 0);
                } else {
                    cashSummary.classList.add('hidden');
                }

                const btnNew = document.getElementById('btnNewTransaction');
                const btnClose = document.getElementById('btnDetailClose');
                if (btnNew) btnNew.classList.remove('hidden');
                if (btnClose) btnClose.classList.add('hidden');

                const printBtn = document.getElementById('btnSuccessPrintReceipt');
                if (printBtn) printBtn.classList.remove('hidden');

                const receiptLink = document.getElementById('btnSuccessReceiptLink');
                if (receiptLink) {
                    if (data.receipt_url) {
                        receiptLink.href = data.receipt_url;
                    }
                    receiptLink.onclick = function (e) {
                        e.preventDefault();
                        printReceipt(order);
                    };
                }

                // Render daftar item & catatan di ringkasan sukses
                const itemsList = document.getElementById('successItemsList');
                const itemsContainer = document.getElementById('successItemsContainer');
                if (itemsList && Array.isArray(order.items) && order.items.length > 0) {
                    if (itemsContainer) itemsContainer.classList.remove('hidden');
                    itemsList.innerHTML = renderKasirItemsList(order.items, 'success');
                } else if (itemsContainer) {
                    itemsContainer.classList.add('hidden');
                }

                document.getElementById('paymentFormView').classList.add('hidden');
                const successView = document.getElementById('paymentSuccessView');
                successView.classList.remove('hidden');
                successView.classList.add('flex');
            }

            // Batch C: Buka detail pesanan dari kartu Pesanan (memakai ulang komponen ringkasan layar sukses)
            window.showOrderDetailModal = function (orderId, triggerBtn) {
                const order = (recentOrders || []).find((o) => Number(o.id) === Number(orderId));
                if (!order) {
                    showToast('Data pesanan tidak ditemukan.', 'error');
                    return;
                }

                currentReceiptOrder = order;

                registerModalOpen('kasirPaymentModal', triggerBtn || document.getElementById(`btnViewOrderDetail-${orderId}`), closePaymentPopup);

                const code = order.code || '001';
                const isZendo = order.order_channel === 'zendo' || order.channel === 'zendo' || Boolean(order.is_zendo);
                const isTakeaway = !isZendo && (order.service_type === 'takeaway' || order.service_type_key === 'take_away' || order.order_type === 'take_away');
                const tableSuffix = (!isTakeaway && (order.table_no || order.table_number))
                    ? ` (Meja ${order.table_no || order.table_number})`
                    : '';
                const channelLabel = isZendo
                    ? (order.channel_display_label || 'Zendo')
                    : `Makan di Cafe${tableSuffix}`;

                const titleEl = document.getElementById('successTitleText');
                const iconEl = document.getElementById('successIcon');
                const iconContainer = document.getElementById('successIconContainer');
                if (titleEl) titleEl.textContent = 'Detail Pesanan';
                if (iconEl) iconEl.className = 'fa-solid fa-receipt text-3xl';
                if (iconContainer) iconContainer.className = 'w-16 h-16 rounded-full bg-forest-soft text-forest flex items-center justify-center mx-auto';

                const statusLabel = order.kasir_status_label || order.status_label || 'Baru';
                document.getElementById('successMessageText').textContent = `Pesanan #${code} • ${statusLabel}`;
                document.getElementById('successChannelText').textContent = channelLabel;

                const serviceRow = document.getElementById('successServiceTypeRow');
                const serviceText = document.getElementById('successServiceTypeText');
                if (serviceRow && serviceText) {
                    if (isZendo) {
                        serviceRow.classList.add('hidden');
                    } else {
                        serviceRow.classList.remove('hidden');
                        serviceText.textContent = isTakeaway ? 'Bawa Pulang' : 'Di Tempat';
                    }
                }

                const methodRow = document.getElementById('successMethodRow');
                const methodText = document.getElementById('successMethodText');
                const cashSummary = document.getElementById('successCashSummary');

                const isPaid = order.payment_status === 'paid';
                if (isPaid && order.payment_method) {
                    if (methodRow) methodRow.classList.remove('hidden');
                    if (methodText) methodText.textContent = order.payment_method === 'qris' ? 'QRIS' : 'Cash';

                    if (order.payment_method === 'cash' && Number(order.cash_received) > 0) {
                        cashSummary.classList.remove('hidden');
                        document.getElementById('successCashReceivedText').textContent = formatRupiah(order.cash_received || 0);
                        document.getElementById('successChangeText').textContent = formatRupiah(order.change_amount || 0);
                    } else {
                        cashSummary.classList.add('hidden');
                    }
                } else {
                    if (methodRow) {
                        methodRow.classList.remove('hidden');
                        if (methodText) methodText.textContent = 'Belum dibayar';
                    }
                    cashSummary.classList.add('hidden');
                }

                document.getElementById('successTotalText').textContent = formatRupiah(order.total || order.payable_amount || 0);

                // Render item pesanan dengan catatan
                const itemsList = document.getElementById('successItemsList');
                const itemsContainer = document.getElementById('successItemsContainer');
                if (itemsList && Array.isArray(order.items) && order.items.length > 0) {
                    if (itemsContainer) itemsContainer.classList.remove('hidden');
                    itemsList.innerHTML = renderKasirItemsList(order.items, 'detail');
                } else if (itemsContainer) {
                    itemsContainer.classList.add('hidden');
                }

                // Tombol di bagian bawah: Tampilkan "Tutup", sembunyikan "Transaksi Baru"
                const btnNew = document.getElementById('btnNewTransaction');
                const btnClose = document.getElementById('btnDetailClose');
                if (btnNew) btnNew.classList.add('hidden');
                if (btnClose) btnClose.classList.remove('hidden');

                const printBtn = document.getElementById('btnSuccessPrintReceipt');
                if (printBtn) printBtn.classList.remove('hidden');

                const receiptLink = document.getElementById('btnSuccessReceiptLink');
                if (receiptLink) {
                    if (order.receipt_url) {
                        receiptLink.href = order.receipt_url;
                    }
                    receiptLink.onclick = function (e) {
                        e.preventDefault();
                        printReceipt(order);
                    };
                }

                document.getElementById('paymentFormView').classList.add('hidden');
                const successView = document.getElementById('paymentSuccessView');
                successView.classList.remove('hidden');
                successView.classList.add('flex');

                const modal = document.getElementById('kasirPaymentModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            };

            window.startNewTransaction = function () {
                const tableEl = document.getElementById('kasirTableNo');
                const nameDirectEl = document.getElementById('kasirCustomerNameDirect');
                const nameZendoEl = document.getElementById('kasirCustomerNameZendo');
                if (tableEl) tableEl.value = '';
                if (nameDirectEl) nameDirectEl.value = '';
                if (nameZendoEl) nameZendoEl.value = '';

                closePaymentPopup();
                // Ingat jenis transaksi dan pilihan layanan terakhir (direct/zendo dan dine_in/takeaway)
                selectTransactionChannel(transactionChannel || 'direct');
                selectServiceType(serviceType || 'dine_in');
                updateCartUI();

                // Fokus kembali ke pencarian menu hanya di desktop/tablet lebar (>= 768px)
                // agar tidak memicu keyboard virtual HP muncul otomatis
                if (window.innerWidth >= 768) {
                    setTimeout(() => {
                        const searchInput = document.getElementById('kasirMenuSearch');
                        if (searchInput) searchInput.focus();
                    }, 100);
                }
            };

            // =================================================================
            // TAHAP 2: MANAJEMEN STOK MAKANAN
            // =================================================================
            const stockDebounceTimers = {};
            const stockPendingRollback = {};
            let activeStockCategory = 'semua';
            let activeStockStatus = 'semua'; // 'semua' | 'aman' | 'hampir' | 'habis'

            // A. Kategori Filter Stok
            window.selectStockCategory = function (catKey) {
                activeStockCategory = catKey || 'semua';
                updateStockCategoryUI();
                refreshStockSummaryCounts();
                filterStockRows();
            };

            function updateStockCategoryUI() {
                const basePill = 'stock-cat-pill h-11 min-h-[44px] px-4 rounded-full text-[14px] sm:text-[15px] font-bold flex items-center justify-center whitespace-nowrap cursor-pointer transition-all shrink-0 focus-visible:outline-2 focus-visible:outline-forest';
                document.querySelectorAll('.stock-cat-pill').forEach((btn) => {
                    const catKey = btn.getAttribute('data-stock-cat');
                    const isActive = activeStockCategory === catKey;
                    if (isActive) {
                        btn.className = `${basePill} bg-[#1F6B4A] text-white shadow-xs`;
                        btn.setAttribute('aria-pressed', 'true');
                    } else {
                        btn.className = `${basePill} bg-white border border-line text-ink hover:border-forest/40`;
                        btn.setAttribute('aria-pressed', 'false');
                    }
                });
            }

            // B. Filter Status Stok Segmented (Semua | Aman | Hampir habis | Habis)
            window.setStockStatusFilter = function (statusKey) {
                activeStockStatus = statusKey || 'semua';
                updateStockFilterSegmentedUI();
                filterStockRows();
            };

            // Alias kompatibilitas jika dipanggil dengan nama toggleStockStatusFilter
            window.toggleStockStatusFilter = function (statusKey) {
                window.setStockStatusFilter(statusKey);
            };

            function updateStockFilterSegmentedUI() {
                const cfgs = {
                    semua: {
                        id: 'stockFilterChip-semua',
                        activeClass: 'bg-[#E3F4EA] text-[#1F6B4A]',
                        inactiveClass: 'bg-white text-ink hover:bg-canvas'
                    },
                    aman: {
                        id: 'stockFilterChip-aman',
                        activeClass: 'bg-[#E3F4EA] text-[#1F6B4A]',
                        inactiveClass: 'bg-white text-ink hover:bg-canvas'
                    },
                    hampir: {
                        id: 'stockFilterChip-hampir',
                        activeClass: 'bg-[#FEF3C7] text-[#B45309]',
                        inactiveClass: 'bg-white text-ink hover:bg-canvas'
                    },
                    habis: {
                        id: 'stockFilterChip-habis',
                        activeClass: 'bg-[#FEE2E2] text-[#B91C1C]',
                        inactiveClass: 'bg-white text-ink hover:bg-canvas'
                    }
                };

                const baseClass = 'stock-status-btn h-11 min-h-[44px] px-3.5 sm:px-4 text-[14px] sm:text-[15px] font-bold flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer transition-all shrink-0 focus-visible:outline-2 focus-visible:outline-forest';

                Object.entries(cfgs).forEach(([key, cfg]) => {
                    const btn = document.getElementById(cfg.id);
                    if (!btn) return;
                    const isActive = activeStockStatus === key;
                    btn.className = `${baseClass} ${isActive ? cfg.activeClass : cfg.inactiveClass}`;
                    btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });
            }

            // C. Hitung Ulang Angka Dinamis pada Chip Ringkasan Status
            // Dihitung dari seluruh menu pada kategori yang sedang aktif
            function refreshStockSummaryCounts() {
                let aman = 0;
                let hampir = 0;
                let habis = 0;

                Object.values(catalogMap).forEach((item) => {
                    const itemCat = String(item.group_key || '');
                    if (activeStockCategory !== 'semua' && itemCat !== activeStockCategory) {
                        return;
                    }

                    const qty = Math.max(0, Number(item.stock) || 0);
                    const avail = Boolean(item.is_available) && qty > 0;
                    if (!avail || qty === 0) {
                        habis++;
                    } else if (qty <= 5) {
                        hampir++;
                    } else {
                        aman++;
                    }
                });

                const countAmanEl = document.getElementById('stockCount-aman');
                const countHampirEl = document.getElementById('stockCount-hampir');
                const countHabisEl = document.getElementById('stockCount-habis');
                if (countAmanEl) countAmanEl.textContent = String(aman);
                if (countHampirEl) countHampirEl.textContent = String(hampir);
                if (countHabisEl) countHabisEl.textContent = String(habis);
            }

            // D. Reset Kedua Filter ke 'Semua' dan Kosongkan Pencarian
            window.resetStockFilters = function () {
                const searchInput = document.getElementById('kasirStockSearch');
                if (searchInput) searchInput.value = '';
                activeStockCategory = 'semua';
                activeStockStatus = 'semua';
                updateStockCategoryUI();
                updateStockFilterSegmentedUI();
                refreshStockSummaryCounts();
                filterStockRows();
                if (searchInput) searchInput.focus();
            };

            // 1. Filter Pencarian Stok & Kategori & Status (Kombinasi Logika AND)
            window.filterStockRows = function () {
                const searchInput = document.getElementById('kasirStockSearch');
                const clearBtn = document.getElementById('btnClearStockSearch');
                const emptyState = document.getElementById('stockSearchEmpty');
                const q = (searchInput?.value || '').trim().toLowerCase();

                if (clearBtn) {
                    clearBtn.classList.toggle('hidden', q === '');
                    clearBtn.classList.toggle('inline-flex', q !== '');
                }

                let visibleCount = 0;
                document.querySelectorAll('#kasirStockList [data-stock-row]').forEach((row) => {
                    const name = row.getAttribute('data-stock-row') || '';
                    const cat = row.getAttribute('data-menu-category') || '';
                    const status = row.getAttribute('data-stock-status') || '';

                    const matchSearch = q === '' || name.includes(q);
                    const matchCategory = activeStockCategory === 'semua' || cat === activeStockCategory;
                    const matchStatus = activeStockStatus === 'semua' || status === activeStockStatus;

                    const isVisible = matchSearch && matchCategory && matchStatus;
                    row.classList.toggle('hidden', !isVisible);
                    if (isVisible) visibleCount++;
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
                const resultCountEl = document.getElementById('stockResultCount');
                if (resultCountEl) {
                    resultCountEl.textContent = `${visibleCount} menu`;
                }
            };

            window.clearStockSearch = function () {
                const searchInput = document.getElementById('kasirStockSearch');
                if (searchInput) {
                    searchInput.value = '';
                    filterStockRows();
                    searchInput.focus();
                }
            };

            // 2. Update Tampilan Stok Lokal (Optimistic UI & Sinkronisasi Dua Arah)
            function updateStockDisplayLocally(idKey, newStock) {
                const validStock = Math.max(0, Number(newStock) || 0);
                const isAvail = validStock > 0;
                const statusKey = !isAvail ? 'habis' : (validStock <= 5 ? 'hampir' : 'aman');

                // A. Update Input & Badge & Border Aksen di Tab Stok
                const input = document.getElementById(`stockInput-${idKey}`);
                if (input && document.activeElement !== input) {
                    input.value = String(validStock);
                }

                const badge = document.getElementById(`stockBadge-${idKey}`);
                if (badge) {
                    if (statusKey === 'habis') {
                        badge.textContent = 'Habis';
                        badge.className = 'inline-flex items-center px-2 sm:px-2.5 py-0.5 rounded-md text-xs sm:text-[13px] font-bold bg-danger-soft text-danger border border-danger/20 whitespace-nowrap leading-none';
                    } else if (statusKey === 'hampir') {
                        badge.textContent = 'Hampir habis';
                        badge.className = 'inline-flex items-center px-2 sm:px-2.5 py-0.5 rounded-md text-xs sm:text-[13px] font-bold bg-warning-soft text-warning border border-warning/20 whitespace-nowrap leading-none';
                    } else {
                        badge.textContent = 'Aman';
                        badge.className = 'hidden items-center px-2 sm:px-2.5 py-0.5 rounded-md text-xs sm:text-[13px] font-bold bg-forest-soft text-forest-dark border border-forest/20 whitespace-nowrap leading-none';
                    }
                }

                const row = document.getElementById(`stockRow-${idKey}`);
                if (row) {
                    row.setAttribute('data-stock-status', statusKey);
                    row.classList.remove('border-l-danger', 'border-l-warning', 'border-l-transparent');
                    if (statusKey === 'habis') {
                        row.classList.add('border-l-danger');
                    } else if (statusKey === 'hampir') {
                        row.classList.add('border-l-warning');
                    } else {
                        row.classList.add('border-l-transparent');
                    }
                }

                // B. Update Data Katalog di JavaScript
                if (catalogMap[idKey]) {
                    catalogMap[idKey].stock = validStock;
                    catalogMap[idKey].is_available = isAvail;
                }

                // C. Sinkronisasi Langsung ke Tab Transaksi (Menu Card & Stock Text)
                const card = document.getElementById(`menuCard-${idKey}`);
                const stockText = document.getElementById(`menuCardStockText-${idKey}`);
                if (card) {
                    if (isAvail) {
                        card.classList.remove('bg-[#EEF1EE]', 'opacity-65', 'grayscale');
                        card.classList.add('bg-white', 'hover:border-forest', 'hover:shadow-sm');
                    } else {
                        card.classList.remove('bg-white', 'hover:border-forest', 'hover:shadow-sm');
                        card.classList.add('bg-[#EEF1EE]', 'opacity-65', 'grayscale');
                    }
                }
                if (stockText) {
                    stockText.textContent = isAvail ? `Stok: ${validStock}` : 'Habis';
                    stockText.className = `text-sm font-semibold tabular-nums ${!isAvail ? 'text-danger' : (validStock <= 5 ? 'text-warning' : 'text-sub')}`;
                }

                // D. Perbarui Angka Ringkasan Status
                refreshStockSummaryCounts();

                // E. Jika ada filter status aktif, sinkronkan visibilitas baris
                if (activeStockStatus) {
                    filterStockRows();
                }
            }

            // Fungsi global untuk menerima update stok massal (misal setelah order selesai)
            function applyStockUpdates(stocksObj) {
                if (!stocksObj || typeof stocksObj !== 'object') return;
                Object.entries(stocksObj).forEach(([idKey, rawVal]) => {
                    const newStock = typeof rawVal === 'object' && rawVal !== null
                        ? Math.max(0, Number(rawVal.stock) || 0)
                        : Math.max(0, Number(rawVal) || 0);
                    updateStockDisplayLocally(idKey, newStock);
                });
            }

            // 3. Rollback UI jika request server gagal
            function rollbackStockDisplay(idKey, menuName, errorMessage) {
                const prevStock = idKey in stockPendingRollback
                    ? stockPendingRollback[idKey]
                    : (catalogMap[idKey] ? Number(catalogMap[idKey].stock) : 0);
                delete stockPendingRollback[idKey];

                updateStockDisplayLocally(idKey, prevStock);
                showToast(errorMessage || 'Stok belum tersimpan, coba lagi', 'error');
            }

            // 4. Kirim Update Stok ke Server via AJAX (fetch)
            async function sendStockUpdateToServer(idKey, targetStock, menuName) {
                const spinner = document.getElementById(`stockSyncSpinner-${idKey}`);
                if (spinner) {
                    spinner.classList.remove('hidden');
                    spinner.classList.add('inline-flex');
                }

                try {
                    const res = await fetch(ROUTES.updateStock, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                        body: JSON.stringify({
                            menu_id: isNaN(Number(idKey)) ? idKey : Number(idKey),
                            stock: targetStock,
                        }),
                    });

                    if (handleKasirUnauthorized(res)) return;

                    const data = await res.json();

                    if (data && data.cafe_status) {
                        applyCafeOperatingStatus(data.cafe_status);
                    }

                    if (res.ok && data.success) {
                        const confirmedStock = Number(data.stock);
                        delete stockPendingRollback[idKey];
                        updateStockDisplayLocally(idKey, confirmedStock);

                        // Sesuai aturan spesifikasi: Toast "Stok [nama menu] jadi [jumlah]"
                        const finalName = data.name || menuName || catalogMap[idKey]?.name || 'Menu';
                        showToast(`Stok ${finalName} jadi ${confirmedStock}`, 'success');
                    } else {
                        rollbackStockDisplay(idKey, menuName, data.message || 'Stok belum tersimpan, coba lagi');
                    }
                } catch (e) {
                    rollbackStockDisplay(idKey, menuName, 'Stok belum tersimpan, coba lagi');
                } finally {
                    if (spinner) {
                        spinner.classList.add('hidden');
                        spinner.classList.remove('inline-flex');
                    }
                }
            }

            // 5. Tombol + dan - dengan Perlindungan Ketukan Beruntun (Debounce)
            window.stepStock = function (menuId, delta) {
                const idKey = String(menuId);
                const item = catalogMap[idKey];
                const input = document.getElementById(`stockInput-${idKey}`);
                const currentDisplay = input ? parseInt(input.value, 10) : Number(item?.stock ?? 0);
                const baseVal = isNaN(currentDisplay) ? Number(item?.stock ?? 0) : currentDisplay;

                // Batas minimal: tidak boleh kurang dari 0
                const nextVal = Math.max(0, baseVal + delta);
                if (nextVal === baseVal && delta < 0 && baseVal === 0) {
                    return; // Sudah 0, tidak bisa berkurang lagi
                }

                // Catat nilai awal untuk rollback jika belum ada
                if (!(idKey in stockPendingRollback)) {
                    stockPendingRollback[idKey] = Number(item?.stock ?? baseVal);
                }

                // Optimistic UI seketika
                updateStockDisplayLocally(idKey, nextVal);

                // Debounce 300ms untuk menampung ketukan beruntun
                if (stockDebounceTimers[idKey]) {
                    clearTimeout(stockDebounceTimers[idKey]);
                }

                stockDebounceTimers[idKey] = setTimeout(() => {
                    delete stockDebounceTimers[idKey];
                    sendStockUpdateToServer(idKey, nextVal, item?.name || 'Menu');
                }, 300);
            };

            // Alias mundur jika ada panggilan lama
            window.quickAdjustStock = function (menuId, delta) {
                window.stepStock(menuId, delta);
            };

            // 6. Pengetikan Langsung di Kolom Input Angka (Ketuk untuk Mengetik)
            window.handleStockFocus = function (input) {
                const idKey = input.dataset.menuId;
                if (stockDebounceTimers[idKey]) {
                    clearTimeout(stockDebounceTimers[idKey]);
                    delete stockDebounceTimers[idKey];
                }
                input.dataset.previousValue = input.value;
                input.select();
            };

            window.handleStockKeyDown = function (event, input) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    input.blur();
                }
                if (['e', 'E', '+', '-', '.'].includes(event.key)) {
                    event.preventDefault();
                }
            };

            window.handleStockBlur = function (input) {
                const idKey = input.dataset.menuId;
                const menuName = input.dataset.menuName || catalogMap[idKey]?.name || 'Menu';
                const rawVal = input.value.trim();
                const prevVal = parseInt(input.dataset.previousValue || '0', 10);

                // Validasi: hanya angka bulat >= 0
                if (rawVal === '' || !/^\d+$/.test(rawVal)) {
                    input.value = String(prevVal);
                    showToast('Jumlah stok harus berupa angka bulat 0 atau lebih.', 'error');
                    return;
                }

                let parsedVal = parseInt(rawVal, 10);
                if (parsedVal < 0) {
                    parsedVal = 0;
                } else if (parsedVal > 9999) {
                    parsedVal = 9999;
                }
                input.value = String(parsedVal);

                if (parsedVal === prevVal) {
                    return; // Tidak ada perubahan
                }

                stockPendingRollback[idKey] = prevVal;
                updateStockDisplayLocally(idKey, parsedVal);
                sendStockUpdateToServer(idKey, parsedVal, menuName);
            };

            // =================================================================
            // TAHAP 3: MANAJEMEN MENU PESANAN
            // =================================================================
            let currentOrderFilter = 'semua';
            let isAdvancingOrder = {};
            let isPollingOrders = false;
            let newlyArrivedOrderIds = new Set();

            function getOrderStatusKey(ord) {
                if (ord.kasir_status_key) return ord.kasir_status_key;
                if (ord.status === 'completed') return 'selesai';
                if (ord.status === 'processing' || ord.status === 'ready') return 'diproses';
                if (ord.status === 'cancelled') return 'batal';
                return 'baru';
            }

            function getShortOrderCode(code) {
                if (!code) return '#---';
                const str = String(code).trim();
                const match = str.match(/(\d{3})$/);
                if (match) return '#' + match[1];
                return '#' + (str.length > 3 ? str.slice(-3) : str);
            }

            function formatOrderDateTime(ord) {
                if (!ord) return '';
                let dateObj = null;
                if (ord.created_at_timestamp) {
                    dateObj = new Date(Number(ord.created_at_timestamp) * 1000);
                } else if (ord.created_at_iso) {
                    dateObj = new Date(ord.created_at_iso);
                }

                if (!dateObj || isNaN(dateObj.getTime())) {
                    return ord.created_at_time_plain || ord.created_at_time || ord.created_at_short || '';
                }

                const now = new Date();
                const isToday = dateObj.getFullYear() === now.getFullYear() &&
                                dateObj.getMonth() === now.getMonth() &&
                                dateObj.getDate() === now.getDate();

                const hours = String(dateObj.getHours()).padStart(2, '0');
                const minutes = String(dateObj.getMinutes()).padStart(2, '0');
                const timeStr = `${hours}:${minutes}`;

                if (isToday) {
                    return timeStr;
                }

                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                const day = dateObj.getDate();
                const month = months[dateObj.getMonth()];
                return `${day} ${month} ${timeStr}`;
            }

            function updateNewOrdersBadge(countVal) {
                const count = typeof countVal === 'number'
                    ? countVal
                    : recentOrders.filter((o) => isOrderToday(o) && getOrderStatusKey(o) === 'baru').length;
                const badge = document.getElementById('headerNewOrdersBadge');
                if (!badge) return;
                badge.textContent = String(count);
                badge.classList.toggle('hidden', count <= 0);
                badge.classList.toggle('inline-flex', count > 0);
            }

            window.setOrderFilter = function (filterKey) {
                currentOrderFilter = filterKey;

                const filters = ['semua', 'baru', 'diproses', 'selesai'];
                filters.forEach((key) => {
                    const btn = document.getElementById(`orderFilterBtn-${key}`);
                    if (!btn) return;
                    const isActive = key === filterKey;
                    if (isActive) {
                        btn.className = 'h-12 min-h-[48px] px-5 rounded-xl border text-base font-extrabold flex items-center gap-2 whitespace-nowrap cursor-pointer transition-colors shrink-0 bg-forest text-white border-forest shadow-xs';
                    } else {
                        btn.className = 'h-12 min-h-[48px] px-5 rounded-xl border text-base font-bold flex items-center gap-2 whitespace-nowrap cursor-pointer transition-colors shrink-0 bg-white hover:bg-forest-soft text-ink border-line';
                    }
                });

                renderOrdersTab();
            };

            function renderSingleOrderCard(ord) {
                const statusKey = getOrderStatusKey(ord);
                const statusLabel = ord.kasir_status_label || (statusKey === 'selesai' ? 'Selesai' : (statusKey === 'diproses' ? 'Diproses' : 'Baru'));

                // Pill status berwarna (13px/700 dengan teks + latar):
                // Baru kuning, Diproses biru, Selesai hijau
                const pillClass = statusKey === 'selesai'
                    ? 'bg-[#E7F3ED] text-[#1F6B4A] border-[#C2E3D4]'
                    : (statusKey === 'diproses'
                        ? 'bg-[#EAF2FD] text-[#1E60B5] border-[#CCE0FB]'
                        : 'bg-[#FEF3E6] text-[#C26D1F] border-[#F3DFC6]');

                const isZendo = ord.order_channel === 'zendo' || ord.channel === 'zendo' || Boolean(ord.is_zendo);
                const isTakeaway = !isZendo && (ord.service_type === 'takeaway' || ord.service_type_key === 'take_away' || ord.order_type === 'take_away');
                const courierOrCustomer = ord.courier_name || ord.customer_name || '';

                let sourceText = '';
                if (isZendo) {
                    sourceText = 'Zendo' + (courierOrCustomer ? ' · ' + escapeHtml(courierOrCustomer) : '');
                } else if (isTakeaway) {
                    sourceText = 'Makan di Cafe · Bawa Pulang';
                } else {
                    const tableNum = ord.table_no || ord.table_number;
                    sourceText = `Makan di Cafe${tableNum ? ' · Meja ' + escapeHtml(tableNum) : ''}`;
                }

                const takeawayPill = isTakeaway
                    ? `<span class="px-2.5 py-1 rounded-full text-[13px] font-bold bg-[#FEF3E6] text-[#C26D1F] border border-[#F3DFC6] whitespace-nowrap">BAWA PULANG</span>`
                    : '';

                const dateTimeText = formatOrderDateTime(ord);
                const methodText = (String(ord.payment_method || '').toLowerCase() === 'qris') ? 'QRIS' : 'Cash';
                const shortCode = getShortOrderCode(ord.code);

                // Daftar item tanpa kotak abu bertingkat (memakai komponen render bersama renderKasirItemsList)
                const itemsHtml = renderKasirItemsList(ord.items || [], 'card');

                // Tombol aksi footer: tinggi 60px, teks 18px/700
                // Baru -> "Mulai Proses" (hijau pekat), Diproses -> "Tandai Selesai" (biru)
                // Selesai -> tanpa tombol aksi
                let actionBtnHtml = '';
                const isSaving = Boolean(isAdvancingOrder[ord.id]);
                const orderLockActive = !canUpdateOrderStatusNow();

                if (statusKey === 'baru') {
                    if (orderLockActive) {
                        actionBtnHtml = `
                            <button
                                type="button"
                                id="btnAdvanceOrder-${ord.id}"
                                onclick="advanceOrderStatus(${ord.id}, 'baru', '${escapeHtml(ord.code)}')"
                                title="${escapeHtml(getCafeOrderLockMessage())}"
                                class="w-full h-[60px] min-h-[60px] px-4 rounded-xl bg-[#DCE2DE] text-muted font-bold text-base flex items-center justify-center gap-2 cursor-not-allowed transition-colors"
                            >
                                <i class="fa-solid fa-lock text-sm"></i>
                                <span>Terkunci • Kafe Tutup</span>
                            </button>`;
                    } else {
                        actionBtnHtml = `
                            <button
                                type="button"
                                id="btnAdvanceOrder-${ord.id}"
                                onclick="advanceOrderStatus(${ord.id}, 'baru', '${escapeHtml(ord.code)}')"
                                ${isSaving ? 'disabled' : ''}
                                class="w-full h-[60px] min-h-[60px] px-4 rounded-xl bg-forest hover:bg-forest-dark active:scale-[0.99] disabled:opacity-60 disabled:cursor-not-allowed text-white font-bold text-lg flex items-center justify-center gap-2 cursor-pointer transition-colors shadow-xs"
                            >
                                ${isSaving ? '<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg><span>Menyimpan...</span>' : '<span>Mulai Proses</span>'}
                            </button>`;
                    }
                } else if (statusKey === 'diproses') {
                    if (orderLockActive) {
                        actionBtnHtml = `
                            <button
                                type="button"
                                id="btnAdvanceOrder-${ord.id}"
                                onclick="advanceOrderStatus(${ord.id}, 'diproses', '${escapeHtml(ord.code)}')"
                                title="${escapeHtml(getCafeOrderLockMessage())}"
                                class="w-full h-[60px] min-h-[60px] px-4 rounded-xl bg-[#DCE2DE] text-muted font-bold text-base flex items-center justify-center gap-2 cursor-not-allowed transition-colors"
                            >
                                <i class="fa-solid fa-lock text-sm"></i>
                                <span>Terkunci • Kafe Tutup</span>
                            </button>`;
                    } else {
                        actionBtnHtml = `
                            <button
                                type="button"
                                id="btnAdvanceOrder-${ord.id}"
                                onclick="advanceOrderStatus(${ord.id}, 'diproses', '${escapeHtml(ord.code)}')"
                                ${isSaving ? 'disabled' : ''}
                                class="w-full h-[60px] min-h-[60px] px-4 rounded-xl bg-[#1E60B5] hover:bg-[#17529c] active:scale-[0.99] disabled:opacity-60 disabled:cursor-not-allowed text-white font-bold text-lg flex items-center justify-center gap-2 cursor-pointer transition-colors shadow-xs"
                            >
                                ${isSaving ? '<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg><span>Menyimpan...</span>' : '<span>Tandai Selesai</span>'}
                            </button>`;
                    }
                }

                // Selesai: kartu memudar (opacity-65) dan tidak ada tombol aksi
                const cardThemeClass = statusKey === 'selesai'
                    ? 'opacity-65 bg-gray-50/80 border-line'
                    : 'bg-white border-line shadow-sm hover:border-forest/40';

                // Sorotan pesanan baru (juga menghormati prefers-reduced-motion via CSS)
                const pulseClass = (statusKey === 'baru' && newlyArrivedOrderIds.has(Number(ord.id))) ? 'order-new-pulse ring-2 ring-forest' : '';

                return `
                <article id="orderCard-${ord.id}" class="rounded-2xl border ${cardThemeClass} ${pulseClass} p-4 sm:px-5 sm:py-4 flex flex-col h-full justify-between transition-all">
                    {{-- Bagian Atas: Header, Info, & Item List --}}
                    <div class="flex flex-col flex-1">
                        {{-- Header Kartu: Kiri nomor singkat 24px/800 + kode lengkap 13px, Kanan pill status 13px/700 + ikon Lihat Detail 44x44px --}}
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-2xl font-extrabold text-ink tabular-nums block leading-tight whitespace-nowrap">${escapeHtml(shortCode)}</span>
                                <span class="text-[13px] text-[#5C7266] font-medium block truncate mt-0.5">${escapeHtml(ord.code)}</span>
                            </div>
                            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0 flex-wrap sm:flex-nowrap justify-end">
                                ${takeawayPill}
                                <span class="px-3 py-1 rounded-full text-[13px] font-bold border ${pillClass}">${escapeHtml(statusLabel)}</span>
                                <button
                                    type="button"
                                    id="btnViewOrderDetail-${ord.id}"
                                    onclick="showOrderDetailModal(${ord.id}, this)"
                                    title="Lihat Detail"
                                    aria-label="Lihat detail pesanan"
                                    class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-xl border border-line bg-canvas hover:bg-forest-soft text-sub hover:text-forest flex items-center justify-center cursor-pointer transition-colors shrink-0"
                                >
                                    <i class="fa-regular fa-file-lines text-base"></i>
                                    <span class="sr-only">Lihat Detail</span>
                                </button>
                            </div>
                        </div>

                        {{-- Baris Info: Sumber 15px/600 dan Tanggal/Jam di Kanan --}}
                        <div class="flex items-center justify-between gap-2 mt-3 pt-2.5 border-t border-line/60">
                            <span class="text-[15px] font-semibold text-ink truncate">${escapeHtml(sourceText)}</span>
                            <span class="text-sm text-sub shrink-0 tabular-nums font-medium">${escapeHtml(dateTimeText)}</span>
                        </div>

                        {{-- Daftar Item Pesanan (Daftar sederhana tanpa kotak abu bertingkat) --}}
                        <ul class="divide-y divide-line/60 my-3 flex-1">
                            ${itemsHtml}
                        </ul>
                    </div>

                    {{-- Bagian Bawah (Menempel di Dasar): Baris Total Sejajar + Footer Tombol Aksi --}}
                    <div class="mt-auto pt-3 border-t border-line space-y-3">
                        {{-- Baris Total: Kiri pill metode bayar 13px/700, Kanan Total 14px + nominal 22px/800 --}}
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-lg text-[13px] font-bold bg-[#E5ECE8] text-ink">
                                ${escapeHtml(methodText)}
                            </span>
                            <div class="text-right flex items-baseline justify-end gap-1.5">
                                <span class="text-sm text-sub">Total</span>
                                <span class="text-[22px] font-extrabold text-ink tabular-nums leading-none">${formatRupiah(ord.total || ord.payable_amount || 0)}</span>
                            </div>
                        </div>

                        {{-- Tombol Aksi Utama --}}
                        ${actionBtnHtml}
                    </div>
                </article>`;
            }

            // Cek apakah pesanan dibuat HARI INI
            window.isOrderToday = function (ord) {
                if (!ord) return false;
                if (typeof ord.is_today === 'boolean') return ord.is_today;
                if (ord.created_date) {
                    const now = new Date();
                    const localToday = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
                    if (ord.created_date === localToday) return true;
                }
                if (ord.created_at_timestamp) {
                    const d = new Date(Number(ord.created_at_timestamp) * 1000);
                    const now = new Date();
                    return d.getFullYear() === now.getFullYear() &&
                           d.getMonth() === now.getMonth() &&
                           d.getDate() === now.getDate();
                }
                return false;
            };

            function renderOrdersTab() {
                const grid = document.getElementById('kasirOrdersGrid');
                const emptyState = document.getElementById('kasirOrdersEmptyState');
                if (!grid) return;

                // Tab Pesanan hanya menampilkan pesanan aktif HARI INI
                const rawOrders = Array.isArray(recentOrders) ? recentOrders : [];
                const allOrders = rawOrders.filter(isOrderToday);

                // Hitung jumlah tiap filter tab
                let countBaru = 0;
                let countDiproses = 0;
                let countSelesai = 0;
                allOrders.forEach((ord) => {
                    const k = getOrderStatusKey(ord);
                    if (k === 'baru') countBaru++;
                    else if (k === 'diproses') countDiproses++;
                    else if (k === 'selesai') countSelesai++;
                });

                const countElSemua = document.getElementById('orderFilterCount-semua');
                const countElBaru = document.getElementById('orderFilterCount-baru');
                const countElDiproses = document.getElementById('orderFilterCount-diproses');
                const countElSelesai = document.getElementById('orderFilterCount-selesai');
                if (countElSemua) countElSemua.textContent = String(allOrders.length);
                if (countElBaru) countElBaru.textContent = String(countBaru);
                if (countElDiproses) countElDiproses.textContent = String(countDiproses);
                if (countElSelesai) countElSelesai.textContent = String(countSelesai);

                updateNewOrdersBadge(countBaru);

                // Urutan sesuai aturan spesifikasi Tahap 3:
                // 1. Baru: yang paling lama di atas (FIFO)
                const baruOrders = allOrders.filter((o) => getOrderStatusKey(o) === 'baru');
                baruOrders.sort((a, b) => {
                    const timeA = Number(a.created_at_timestamp) || 0;
                    const timeB = Number(b.created_at_timestamp) || 0;
                    return timeA - timeB; // FIFO
                });

                // 2. Diproses: yang paling lama di atas (FIFO)
                const diprosesOrders = allOrders.filter((o) => getOrderStatusKey(o) === 'diproses');
                diprosesOrders.sort((a, b) => {
                    const timeA = Number(a.created_at_timestamp) || 0;
                    const timeB = Number(b.created_at_timestamp) || 0;
                    return timeA - timeB; // FIFO
                });

                // 3. Selesai: terbaru di atas
                const selesaiOrders = allOrders.filter((o) => getOrderStatusKey(o) === 'selesai');
                selesaiOrders.sort((a, b) => {
                    const timeA = Number(a.created_at_timestamp) || 0;
                    const timeB = Number(b.created_at_timestamp) || 0;
                    return timeB - timeA; // Selesai: terbaru di atas
                });

                let cardsHtml = '';
                let totalShown = 0;

                if (currentOrderFilter === 'semua') {
                    totalShown = baruOrders.length + diprosesOrders.length + selesaiOrders.length;
                    if (totalShown > 0) {
                        const sections = [];
                        if (baruOrders.length > 0) {
                            sections.push(`
                                <div class="col-span-full pt-2 pb-1 flex items-center gap-2">
                                    <span class="text-[13px] font-bold text-[#5C7266] uppercase tracking-wider">BARU ${baruOrders.length}</span>
                                    <div class="flex-1 h-px bg-line/80"></div>
                                </div>
                                ${baruOrders.map(renderSingleOrderCard).join('')}
                            `);
                        }
                        if (diprosesOrders.length > 0) {
                            sections.push(`
                                <div class="col-span-full pt-3 pb-1 flex items-center gap-2">
                                    <span class="text-[13px] font-bold text-[#5C7266] uppercase tracking-wider">DIPROSES ${diprosesOrders.length}</span>
                                    <div class="flex-1 h-px bg-line/80"></div>
                                </div>
                                ${diprosesOrders.map(renderSingleOrderCard).join('')}
                            `);
                        }
                        if (selesaiOrders.length > 0) {
                            sections.push(`
                                <div class="col-span-full pt-3 pb-1 flex items-center gap-2">
                                    <span class="text-[13px] font-bold text-[#5C7266] uppercase tracking-wider">SELESAI ${selesaiOrders.length}</span>
                                    <div class="flex-1 h-px bg-line/80"></div>
                                </div>
                                ${selesaiOrders.map(renderSingleOrderCard).join('')}
                            `);
                        }
                        cardsHtml = sections.join('');
                    }
                } else if (currentOrderFilter === 'baru') {
                    totalShown = baruOrders.length;
                    cardsHtml = baruOrders.map(renderSingleOrderCard).join('');
                } else if (currentOrderFilter === 'diproses') {
                    totalShown = diprosesOrders.length;
                    cardsHtml = diprosesOrders.map(renderSingleOrderCard).join('');
                } else if (currentOrderFilter === 'selesai') {
                    totalShown = selesaiOrders.length;
                    cardsHtml = selesaiOrders.map(renderSingleOrderCard).join('');
                }

                if (totalShown === 0) {
                    grid.innerHTML = '';
                    grid.classList.add('hidden');
                    if (emptyState) {
                        const statusLabelMap = {
                            semua: '',
                            baru: ' baru',
                            diproses: ' yang sedang diproses',
                            selesai: ' yang selesai',
                        };
                        const emptyTextEl = document.getElementById('kasirOrdersEmptyStateText');
                        const emptySubtextEl = document.getElementById('kasirOrdersEmptyStateSubtext');
                        if (emptyTextEl) {
                            if (currentOrderFilter === 'semua') {
                                emptyTextEl.textContent = 'Belum ada pesanan hari ini.';
                                if (emptySubtextEl) emptySubtextEl.textContent = 'Pesanan baru hari ini akan muncul di sini.';
                            } else {
                                emptyTextEl.textContent = `Belum ada pesanan${statusLabelMap[currentOrderFilter] || ''} hari ini.`;
                                if (emptySubtextEl) emptySubtextEl.textContent = '';
                            }
                        }
                        emptyState.classList.remove('hidden');
                    }
                    return;
                }

                if (emptyState) emptyState.classList.add('hidden');
                grid.classList.remove('hidden');
                grid.innerHTML = cardsHtml;
            }

            // -----------------------------------------------------------------
            // TAHAP 4: RIWAYAT & REKAP PESANAN (Filter Periode, Status, Saluran, Search, Stats, Table/Cards)
            // -----------------------------------------------------------------
            let riwayatPeriodFilter = 'semua';
            let riwayatStatusFilter = 'semua';
            let riwayatChannelFilter = 'semua';
            let riwayatSearchQuery = '';

            window.setRiwayatPeriod = function (period) {
                riwayatPeriodFilter = period;
                ['semua', 'hari_ini', 'kemarin', '7_hari', '30_hari'].forEach((p) => {
                    const btn = document.getElementById(`riwayatPeriodBtn-${p}`);
                    if (!btn) return;
                    if (p === period) {
                        btn.className = 'h-8 px-3 rounded-lg text-xs font-bold shrink-0 cursor-pointer transition-colors bg-forest text-white shadow-2xs';
                    } else {
                        btn.className = 'h-8 px-3 rounded-lg text-xs font-bold shrink-0 cursor-pointer transition-colors bg-canvas hover:bg-forest-soft text-ink border border-line';
                    }
                });
                renderRiwayatTab();
            };

            window.setRiwayatStatus = function (st) {
                riwayatStatusFilter = st;
                ['semua', 'selesai', 'diproses', 'baru', 'batal'].forEach((s) => {
                    const btn = document.getElementById(`riwayatStatusBtn-${s}`);
                    if (!btn) return;
                    if (s === st) {
                        btn.className = 'h-7 px-2.5 rounded-lg text-xs font-bold cursor-pointer transition-colors bg-forest text-white shadow-2xs';
                    } else {
                        btn.className = 'h-7 px-2.5 rounded-lg text-xs font-bold cursor-pointer transition-colors bg-canvas hover:bg-forest-soft text-ink border border-line';
                    }
                });
                renderRiwayatTab();
            };

            window.setRiwayatChannel = function (ch) {
                riwayatChannelFilter = ch;
                renderRiwayatTab();
            };

            window.onRiwayatSearch = function (q) {
                riwayatSearchQuery = (q || '').trim().toLowerCase();
                const clearBtn = document.getElementById('riwayatSearchClearBtn');
                if (clearBtn) clearBtn.classList.toggle('hidden', riwayatSearchQuery === '');
                renderRiwayatTab();
            };

            window.clearRiwayatSearch = function () {
                const input = document.getElementById('riwayatSearchInput');
                if (input) input.value = '';
                riwayatSearchQuery = '';
                const clearBtn = document.getElementById('riwayatSearchClearBtn');
                if (clearBtn) clearBtn.classList.add('hidden');
                renderRiwayatTab();
            };

            function filterRiwayatOrders(list) {
                const now = new Date();
                const yesterday = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 1);
                const startOf7Days = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 6);
                const startOf30Days = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 29);

                return list.filter((ord) => {
                    if (!ord) return false;

                    // 1. Filter Periode
                    if (riwayatPeriodFilter === 'hari_ini') {
                        if (!isOrderToday(ord)) return false;
                    } else if (riwayatPeriodFilter === 'kemarin') {
                        const ordTs = Number(ord.created_at_timestamp) || 0;
                        if (!ordTs) return false;
                        const d = new Date(ordTs * 1000);
                        const isYesterday = d.getFullYear() === yesterday.getFullYear() &&
                                            d.getMonth() === yesterday.getMonth() &&
                                            d.getDate() === yesterday.getDate();
                        if (!isYesterday) return false;
                    } else if (riwayatPeriodFilter === '7_hari') {
                        const ordTs = Number(ord.created_at_timestamp) || 0;
                        if (!ordTs) return false;
                        const d = new Date(ordTs * 1000);
                        if (d < startOf7Days) return false;
                    } else if (riwayatPeriodFilter === '30_hari') {
                        const ordTs = Number(ord.created_at_timestamp) || 0;
                        if (!ordTs) return false;
                        const d = new Date(ordTs * 1000);
                        if (d < startOf30Days) return false;
                    }

                    // 2. Filter Status
                    const stKey = getOrderStatusKey(ord);
                    if (riwayatStatusFilter === 'selesai' && stKey !== 'selesai') return false;
                    if (riwayatStatusFilter === 'diproses' && stKey !== 'diproses') return false;
                    if (riwayatStatusFilter === 'baru' && stKey !== 'baru') return false;
                    if (riwayatStatusFilter === 'batal' && ord.status !== 'cancelled' && stKey !== 'batal') return false;

                    // 3. Filter Layanan/Saluran (konsisten dengan lencana baris & kartu)
                    const isZ = Boolean(ord.is_zendo) || ord.order_channel === 'zendo' || ord.channel === 'zendo';
                    const isTa = !isZ && (ord.service_type === 'takeaway' || ord.service_type_key === 'take_away' || ord.order_type === 'take_away');
                    if (riwayatChannelFilter === 'direct') {
                        if (isZ || isTa) return false;
                    } else if (riwayatChannelFilter === 'takeaway') {
                        if (!isTa) return false;
                    } else if (riwayatChannelFilter === 'zendo') {
                        if (!isZ) return false;
                    }

                    // 4. Filter Pencarian
                    if (riwayatSearchQuery) {
                        const codeStr = (ord.code || '').toLowerCase();
                        const custStr = (ord.customer_name || '').toLowerCase();
                        const tableStr = (ord.table_no || ord.table_number || '').toString().toLowerCase();
                        const itemsStr = Array.isArray(ord.items)
                            ? ord.items.map((i) => (i.menu_name || '').toLowerCase()).join(' ')
                            : '';
                        const matches = codeStr.includes(riwayatSearchQuery) ||
                                        custStr.includes(riwayatSearchQuery) ||
                                        tableStr.includes(riwayatSearchQuery) ||
                                        itemsStr.includes(riwayatSearchQuery);
                        if (!matches) return false;
                    }

                    return true;
                });
            }

            function updateRiwayatStats(filteredOrders) {
                let omset = 0;
                let cashTotal = 0;
                let qrisTotal = 0;
                let transferTotal = 0;
                let selesaiCount = 0;
                let pendingCount = 0;
                let batalCount = 0;

                filteredOrders.forEach((o) => {
                    const st = getOrderStatusKey(o);
                    const totalVal = Number(o.total || o.payable_amount || 0);

                    if (o.status === 'cancelled' || st === 'batal') {
                        batalCount++;
                        return;
                    }

                    if (st === 'selesai') {
                        selesaiCount++;
                    } else {
                        pendingCount++;
                    }

                    if (st === 'selesai' || o.payment_status === 'paid') {
                        omset += totalVal;
                        const pm = (o.payment_method || '').toLowerCase();
                        if (pm === 'cash') cashTotal += totalVal;
                        else if (pm === 'qris') qrisTotal += totalVal;
                        else if (pm === 'transfer') transferTotal += totalVal;
                    }
                });

                const omsetEl = document.getElementById('riwayatStatOmset');
                const metodeEl = document.getElementById('riwayatStatMetode');
                const totalCountEl = document.getElementById('riwayatStatTotalCount');
                const selesaiCountEl = document.getElementById('riwayatStatSelesaiCount');
                const pendingCountEl = document.getElementById('riwayatStatPendingCount');
                const batalCountEl = document.getElementById('riwayatStatBatalCount');

                if (omsetEl) omsetEl.textContent = formatRupiah(omset);
                if (metodeEl) {
                    const breakdown = [`Cash ${formatRupiah(cashTotal)}`, `QRIS ${formatRupiah(qrisTotal)}`];
                    if (transferTotal > 0) {
                        breakdown.push(`Transfer ${formatRupiah(transferTotal)}`);
                    }
                    metodeEl.textContent = breakdown.join(' • ');
                }
                if (totalCountEl) totalCountEl.textContent = String(filteredOrders.length);
                if (selesaiCountEl) selesaiCountEl.textContent = String(selesaiCount);
                if (pendingCountEl) pendingCountEl.textContent = String(pendingCount);
                if (batalCountEl) batalCountEl.textContent = `${batalCount} dibatalkan`;
            }

            function renderRiwayatTableRows(filteredOrders) {
                const tbody = document.getElementById('riwayatTableBody');
                const mobileCards = document.getElementById('riwayatMobileCards');
                const emptyState = document.getElementById('riwayatEmptyState');

                if (!tbody) return;

                if (filteredOrders.length === 0) {
                    tbody.innerHTML = '';
                    if (mobileCards) mobileCards.innerHTML = '';
                    if (emptyState) emptyState.classList.remove('hidden');
                    return;
                }

                if (emptyState) emptyState.classList.add('hidden');

                // Urutkan riwayat: waktu terbaru di atas
                const sorted = [...filteredOrders].sort((a, b) => {
                    const tA = Number(a.created_at_timestamp) || 0;
                    const tB = Number(b.created_at_timestamp) || 0;
                    return tB - tA;
                });

                // Baris Tabel Desktop (>=768px)
                tbody.innerHTML = sorted.map((ord) => {
                    const shortCode = (ord.code || '').slice(-3) || '---';
                    const stKey = getOrderStatusKey(ord);
                    let pillClass = 'bg-gray-100 text-gray-700 border-gray-200';
                    let stLabel = 'Baru';
                    if (stKey === 'baru') {
                        pillClass = 'bg-[#FEF3C7] text-[#92400E] border-[#FCD34D]';
                        stLabel = 'Baru';
                    } else if (stKey === 'diproses') {
                        pillClass = 'bg-[#DBEAFE] text-[#1E40AF] border-[#93C5FD]';
                        stLabel = 'Diproses';
                    } else if (stKey === 'selesai') {
                        pillClass = 'bg-[#DCFCE7] text-[#166534] border-[#86EFAC]';
                        stLabel = 'Selesai';
                    } else if (ord.status === 'cancelled') {
                        pillClass = 'bg-[#FEE2E2] text-[#991B1B] border-[#FCA5A5]';
                        stLabel = 'Batal';
                    }

                    const isZendo = ord.order_channel === 'zendo' || ord.channel === 'zendo' || Boolean(ord.is_zendo);
                    const isTakeaway = !isZendo && (ord.service_type === 'takeaway' || ord.service_type_key === 'take_away' || ord.order_type === 'take_away');
                    let serviceBadge = '<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-100 text-sub">Cafe</span>';
                    if (isZendo) {
                        serviceBadge = '<span class="px-2 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-800">Zendo</span>';
                    } else if (isTakeaway) {
                        serviceBadge = '<span class="px-2 py-0.5 rounded text-[11px] font-bold bg-indigo-100 text-indigo-800">Bungkus</span>';
                    } else if (ord.table_no || ord.table_number) {
                        serviceBadge = `<span class="px-2 py-0.5 rounded text-[11px] font-bold bg-forest-soft text-forest">Meja ${escapeHtml(ord.table_no || ord.table_number)}</span>`;
                    }

                    const itemsSummary = Array.isArray(ord.items) && ord.items.length > 0
                        ? ord.items.map((i) => `${escapeHtml(i.menu_name)} <span class="font-bold text-forest">x${i.qty}</span>`).join(', ')
                        : '-';

                    const pm = (ord.payment_method || 'cash').toUpperCase();
                    const isPaid = ord.payment_status === 'paid';
                    const payBadge = isPaid
                        ? `<span class="inline-flex items-center gap-1 font-bold text-forest text-xs"><i class="fa-solid fa-circle-check text-[10px]"></i> ${pm} (Lunas)</span>`
                        : `<span class="inline-flex items-center gap-1 font-medium text-amber-700 text-xs"><i class="fa-solid fa-clock text-[10px]"></i> ${pm}</span>`;

                    return `
                    <tr class="hover:bg-canvas/50 transition-colors">
                        <td class="py-3 px-4 font-extrabold text-ink tabular-nums">
                            <span class="block">#${escapeHtml(shortCode)}</span>
                            <span class="text-[11px] font-normal text-sub">${escapeHtml(ord.code || '')}</span>
                        </td>
                        <td class="py-3 px-4 text-xs text-sub whitespace-nowrap tabular-nums">
                            <span class="font-medium text-ink block">${escapeHtml(ord.created_date_formatted || ord.created_at_short || '-')}</span>
                            <span class="text-[11px] text-muted">${escapeHtml(ord.created_at_time || '')}</span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-semibold text-ink truncate max-w-[160px]">${escapeHtml(ord.customer_name || 'Pelanggan')}</div>
                            <div class="mt-0.5">${serviceBadge}</div>
                        </td>
                        <td class="py-3 px-4 text-xs text-ink max-w-[260px] truncate" title="${itemsSummary.replace(/<[^>]+>/g, '')}">
                            ${itemsSummary}
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold border ${pillClass}">${escapeHtml(stLabel)}</span>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            ${payBadge}
                        </td>
                        <td class="py-3 px-4 text-right font-extrabold text-ink tabular-nums whitespace-nowrap">
                            ${formatRupiah(ord.total || ord.payable_amount || 0)}
                        </td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <button
                                    type="button"
                                    onclick="showOrderDetailModal(${ord.id}, this)"
                                    class="h-8 px-2.5 rounded-lg border border-line bg-white hover:bg-forest-soft hover:text-forest text-xs font-bold inline-flex items-center gap-1 cursor-pointer transition-colors shadow-2xs"
                                    title="Lihat Detail Pesanan"
                                >
                                    <i class="fa-regular fa-file-lines text-xs"></i>
                                    <span>Detail</span>
                                </button>
                                <button
                                    type="button"
                                    onclick="printOrderReceiptById(${Number(ord.id)})"
                                    class="h-8 px-2.5 rounded-lg border border-line bg-white hover:bg-forest hover:text-white text-xs font-bold inline-flex items-center gap-1 cursor-pointer transition-colors shadow-2xs"
                                    title="Cetak Ulang Struk"
                                >
                                    <i class="fa-solid fa-print text-xs"></i>
                                    <span>Struk</span>
                                </button>
                            </div>
                        </td>
                    </tr>`;
                }).join('');

                // Kartu Mobile (<768px)
                if (mobileCards) {
                    mobileCards.innerHTML = sorted.map((ord) => {
                        const shortCode = (ord.code || '').slice(-3) || '---';
                        const stKey = getOrderStatusKey(ord);
                        let pillClass = 'bg-gray-100 text-gray-700 border-gray-200';
                        let stLabel = 'Baru';
                        if (stKey === 'baru') {
                            pillClass = 'bg-[#FEF3C7] text-[#92400E] border-[#FCD34D]';
                            stLabel = 'Baru';
                        } else if (stKey === 'diproses') {
                            pillClass = 'bg-[#DBEAFE] text-[#1E40AF] border-[#93C5FD]';
                            stLabel = 'Diproses';
                        } else if (stKey === 'selesai') {
                            pillClass = 'bg-[#DCFCE7] text-[#166534] border-[#86EFAC]';
                            stLabel = 'Selesai';
                        } else if (ord.status === 'cancelled') {
                            pillClass = 'bg-[#FEE2E2] text-[#991B1B] border-[#FCA5A5]';
                            stLabel = 'Batal';
                        }

                        const itemsCount = Array.isArray(ord.items) ? ord.items.reduce((acc, i) => acc + (Number(i.qty) || 1), 0) : 0;
                        const pm = (ord.payment_method || 'cash').toUpperCase();

                        return `
                        <div class="bg-white rounded-xl border border-line p-3.5 space-y-2.5 shadow-2xs">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-base font-extrabold text-ink tabular-nums">#${escapeHtml(shortCode)}</span>
                                    <span class="text-xs text-sub block">${escapeHtml(ord.customer_name || 'Pelanggan')} • ${escapeHtml(ord.code || '')}</span>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border ${pillClass}">${escapeHtml(stLabel)}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-sub border-t border-b border-line/60 py-2">
                                <span>${escapeHtml(ord.created_date_formatted || ord.created_at_short || '-')} ${escapeHtml(ord.created_at_time || '')}</span>
                                <span>${itemsCount} item • ${pm}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 pt-0.5">
                                <span class="text-base font-extrabold text-forest tabular-nums">${formatRupiah(ord.total || ord.payable_amount || 0)}</span>
                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        onclick="showOrderDetailModal(${ord.id}, this)"
                                        class="h-8 px-2.5 rounded-lg border border-line bg-canvas hover:bg-forest-soft text-ink hover:text-forest text-xs font-bold inline-flex items-center gap-1 cursor-pointer"
                                    >
                                        <i class="fa-regular fa-file-lines text-xs"></i>
                                        <span>Detail</span>
                                    </button>
                                    <button
                                        type="button"
                                        onclick="printOrderReceiptById(${Number(ord.id)})"
                                        class="h-8 px-2.5 rounded-lg border border-line bg-canvas hover:bg-forest hover:text-white text-ink text-xs font-bold inline-flex items-center gap-1 cursor-pointer"
                                    >
                                        <i class="fa-solid fa-print text-xs"></i>
                                        <span>Struk</span>
                                    </button>
                                </div>
                            </div>
                        </div>`;
                    }).join('');
                }
            }

            window.printOrderReceiptById = function (orderId) {
                const ord = (recentOrders || []).find((o) => Number(o.id) === Number(orderId));
                if (!ord) {
                    showToast('Data pesanan tidak ditemukan.', 'error');
                    return;
                }
                printReceipt(ord);
            };

            function updateRiwayatExportUrl() {
                const exportBtn = document.getElementById('btnRiwayatExport');
                if (!exportBtn || !ROUTES.recap) return;
                try {
                    const url = new URL(ROUTES.recap, window.location.origin);
                    url.searchParams.set('period', riwayatPeriodFilter || 'semua');
                    url.searchParams.set('status', riwayatStatusFilter || 'semua');
                    url.searchParams.set('channel', riwayatChannelFilter || 'semua');
                    if (riwayatSearchQuery) {
                        url.searchParams.set('search', riwayatSearchQuery);
                    }
                    exportBtn.href = url.toString();
                } catch (e) {}
            }

            window.renderRiwayatTab = function () {
                const rawOrders = Array.isArray(recentOrders) ? recentOrders : [];
                const filtered = filterRiwayatOrders(rawOrders);
                updateRiwayatStats(filtered);
                renderRiwayatTableRows(filtered);
                updateRiwayatExportUrl();
            };

            // Transisi Status Pesanan Satu Arah (Baru -> Diproses -> Selesai) via AJAX
            window.advanceOrderStatus = async function (orderId, currentStatusKey, orderCode) {
                if (!canUpdateOrderStatusNow()) {
                    showToast(getCafeOrderLockMessage(), 'error');
                    renderOrdersTab();
                    return;
                }
                if (isAdvancingOrder[orderId]) return;
                isAdvancingOrder[orderId] = true;

                const targetStatus = currentStatusKey === 'baru' ? 'processing' : 'completed';

                // Simpan state awal untuk rollback jika gagal
                const idx = recentOrders.findIndex((o) => Number(o.id) === Number(orderId));
                const originalOrder = idx >= 0 ? { ...recentOrders[idx] } : null;

                // Tampilkan status memuat seketika pada tombol
                const btn = document.getElementById(`btnAdvanceOrder-${orderId}`);
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = `<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg><span>Menyimpan...</span>`;
                }

                try {
                    const res = await fetch(`/kasir/pesanan/${orderId}/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                        body: JSON.stringify({ status: targetStatus }),
                    });

                    if (handleKasirUnauthorized(res)) return;

                    const data = await res.json();

                    if (data && data.cafe_status) {
                        applyCafeOperatingStatus(data.cafe_status);
                    }

                    if (res.ok && data.success) {
                        delete isAdvancingOrder[orderId];
                        newlyArrivedOrderIds.delete(Number(orderId));

                        if (data.order && idx >= 0) {
                            recentOrders[idx] = data.order;
                        } else if (idx >= 0) {
                            recentOrders[idx].status = targetStatus;
                            recentOrders[idx].kasir_status_key = targetStatus === 'completed' ? 'selesai' : 'diproses';
                            recentOrders[idx].kasir_status_label = targetStatus === 'completed' ? 'Selesai' : 'Diproses';
                        }

                        // Notifikasi toast sesuai aturan spesifikasi Tahap 3
                        if (targetStatus === 'processing') {
                            showToast(`Pesanan #${orderCode} sedang diproses`, 'success');
                        } else {
                            showToast(`Pesanan #${orderCode} selesai`, 'success');
                        }

                        renderOrdersTab();
                        renderRiwayatTab();
                    } else {
                        delete isAdvancingOrder[orderId];
                        if (originalOrder && idx >= 0) {
                            recentOrders[idx] = originalOrder;
                        }
                        showToast(data.message || 'Status belum tersimpan, coba lagi', 'error');
                        renderOrdersTab();
                    }
                } catch (err) {
                    delete isAdvancingOrder[orderId];
                    if (originalOrder && idx >= 0) {
                        recentOrders[idx] = originalOrder;
                    }
                    showToast('Status belum tersimpan, coba lagi', 'error');
                    renderOrdersTab();
                }
            };

            // Polling Berkala 30 Detik (Memuat Pesanan Baru / Barcode Tanpa Mereset Posisi Scroll)
            // Ditambah Notifikasi Suara Web Audio API & Vibrasi untuk Pesanan Baru
            window.pollOrdersUpdate = async function (isManual = false) {
                if (isPollingOrders) return;
                isPollingOrders = true;

                const refreshIcon = document.getElementById('riwayatRefreshIcon');
                const refreshBtn = document.getElementById('btnRiwayatRefresh');
                if (isManual && refreshIcon) refreshIcon.classList.add('animate-spin');
                if (isManual && refreshBtn) refreshBtn.disabled = true;

                try {
                    const res = await fetch(ROUTES.sync || ROUTES.syncData, {
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                    });
                    if (handleKasirUnauthorized(res)) return;
                    if (!res.ok) return;
                    const data = await res.json();

                    if (data && data.cafe_status) {
                        applyCafeOperatingStatus(data.cafe_status);
                    }

                    const ordersList = data.recent_orders || data.recentOrders;
                    if (data.success && Array.isArray(ordersList)) {
                        // Deteksi pesanan baru masuk hari ini dari pelanggan/online yang belum pernah diketahui
                        // dan BUKAN pesanan yang baru saja dibuat oleh kasir ini
                        const newIncoming = ordersList.filter((o) => {
                            const id = Number(o.id);
                            const isBaru = isOrderToday(o) && getOrderStatusKey(o) === 'baru';
                            return isBaru && !knownOrderIds.has(id) && !cashierCreatedOrderIds.has(id);
                        });

                        if (newIncoming.length > 0) {
                            newIncoming.forEach((o) => newlyArrivedOrderIds.add(Number(o.id)));
                            playNewOrderSound();
                            try {
                                if (navigator.vibrate) {
                                    navigator.vibrate([150, 100, 150]);
                                }
                            } catch (e) {}
                            showToast(`Pesanan baru masuk (${newIncoming.length})`, 'success');
                        }

                        // Catat semua ID pesanan yang sudah diterima
                        ordersList.forEach((o) => knownOrderIds.add(Number(o.id)));

                        const currentHash = recentOrders.map((o) => `${o.id}:${o.status}:${o.payment_status}:${o.payment_method}:${o.total}`).join('|');
                        const newHash = ordersList.map((o) => `${o.id}:${o.status}:${o.payment_status}:${o.payment_method}:${o.total}`).join('|');

                        if (currentHash !== newHash || isManual) {
                            const prevScrollY = window.scrollY;
                            recentOrders = ordersList;
                            renderOrdersTab();
                            renderRiwayatTab();
                            window.scrollTo(0, prevScrollY);
                        }

                        if (data.stocks) {
                            applyStockUpdates(data.stocks);
                        }
                        if (data.stats) {
                            updateNewOrdersBadge(data.stats.new_orders_count);
                        }

                        if (isManual) {
                            showToast('Data riwayat & pesanan diperbarui.', 'success');
                        }
                    }
                } catch (e) {
                    if (isManual) {
                        showToast('Gagal menyegarkan data. Periksa koneksi Anda.', 'error');
                    }
                } finally {
                    isPollingOrders = false;
                    if (refreshIcon) refreshIcon.classList.remove('animate-spin');
                    if (refreshBtn) refreshBtn.disabled = false;
                }
            };

            // -----------------------------------------------------------------
            // Inisialisasi Halaman
            // -----------------------------------------------------------------
            function init() {
                // Catat daftar awal pesanan ke knownOrderIds
                (recentOrders || []).forEach((o) => {
                    if (o && o.id) knownOrderIds.add(Number(o.id));
                });

                // Deteksi interaksi pertama pengguna untuk membebaskan kebijakan autoplay Web Audio browser
                ['click', 'touchstart', 'keydown'].forEach((evt) => {
                    document.addEventListener(evt, () => {
                        userHasInteracted = true;
                        initAudioContext();
                    }, { once: true, passive: true });
                });

                restoreDraftFromSession();

                if (INITIAL_SCANNED_ORDER) {
                    applyScannedOrderToCart(INITIAL_SCANNED_ORDER);
                } else {
                    selectTransactionChannel(transactionChannel);
                    selectServiceType(serviceType);
                    renderScannedOrderBanner();
                    updateCartUI();
                }

                switchKasirTab(activeTab);
                renderOrdersTab();
                renderRiwayatTab();
                updateNewOrdersBadge();
                updateSoundToggleUI();
                updateToastContainerPosition();
                renderOperatingHoursUI();

                // Cek status koneksi awal jika sedang offline saat dibuka
                if (typeof navigator !== 'undefined' && !navigator.onLine) {
                    setNetworkStatus(true);
                }

                // Ticker real-time per detik untuk jam WIB, hitungan mundur toleransi 10 menit, dan kunci otomatis
                setInterval(tickCafeOperatingStatus, 1000);

                // Polling background berkala tiap 30 detik (memuat pesanan baru / barcode tanpa lompat scroll)
                setInterval(() => pollOrdersUpdate(false), 30000);

                // Dukungan alat barcode scanner USB/Bluetooth (keyboard wedge) saat di tab Transaksi
                if (window.NucomuBarcode && typeof window.NucomuBarcode.attachHardwareScanner === 'function') {
                    window.NucomuBarcode.attachHardwareScanner({
                        getInput: () => document.getElementById('manualBarcodeInput'),
                        isActive: () => activeTab === 'transaksi' && transactionChannel === 'direct' && !isSubmittingPayment,
                        onScan: (cleanCode) => {
                            lookupAndPopulateOrder(cleanCode);
                        },
                    });
                }
            }

            document.addEventListener('DOMContentLoaded', init);
        })();
    </script>
</body>
</html>
