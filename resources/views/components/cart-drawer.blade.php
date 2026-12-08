<!-- =========================================================================
     NUCOMU SLIDE-OVER CART DRAWER & CHECKOUT ENGINE
     Palette: Warm Monochrome (Deep Espresso #2c2825, Warm Stone #ded8ce, Krem #faf8f5, Pure White #ffffff, Peach Accent #e8b49a)
     Features:
       - Right-side slide-over drawer (~30% screen, max 420px, 90% mobile)
       - Smooth 300ms ease-in-out slide & backdrop blur
       - Floating white capsule pill in bottom-right (appears when cart > 0)
       - Item list with quantity stepper (- 1 +), option chips, trash delete
       - Subtotal, Promo (green), and Final Total with lining-nums
       - Integrated Checkout supporting Modul 8 (Kasir & Zendo Courier)
       - Full accessibility: focus trap, Esc to close, aria-live announcer, prefers-reduced-motion
     ========================================================================= -->

@php
    $txSettings = $txSettings ?? (class_exists(\App\Http\Controllers\NucomuController::class) ? (new \App\Http\Controllers\NucomuController())->getTransactionSettings() : []);
    $orderModeDineIn = (bool) ($txSettings['order_mode_dine_in'] ?? true);
    $orderModeZendoChat = (bool) ($txSettings['order_mode_zendo_chat'] ?? ($txSettings['order_mode_zendo'] ?? false));
    $orderModeZendo = $orderModeZendoChat;
    $orderModeGrabfood = (bool) ($txSettings['order_mode_grabfood'] ?? false);
    $grabfoodUrl = trim((string) ($txSettings['grabfood_url'] ?? config('nucomu.contact.grabfood_url', '')));
    $isAnyOrderModeActive = (bool) ($txSettings['is_any_mode_active'] ?? ($orderModeDineIn || $orderModeZendo || $orderModeGrabfood));
    $orderDineInCash = (bool) ($txSettings['order_dine_in_cash'] ?? true);
    $orderDineInQris = (bool) ($txSettings['order_dine_in_qris'] ?? true);
    $qrisImage = $txSettings['qris_image'] ?? null;
    $transactionMode = $transactionMode ?? ($txSettings['transaction_mode'] ?? 'both');
    $zendoWhatsapp = $zendoWhatsapp ?? ($txSettings['zendo_whatsapp_clean'] ?? '6281234567890');
    $cafeLat = (float) ($txSettings['cafe_lat'] ?? -8.0765099);
    $cafeLng = (float) ($txSettings['cafe_lng'] ?? 111.918712);
    $zendoTariff = $txSettings['zendo_tariff'] ?? [
        'tier_0_3' => 10000,
        'tier_3_4' => 12000,
        'tier_4_5' => 15000,
        'tier_5_6' => 17000,
        'tier_6_7' => 18000,
        'extra_per_km' => 2500,
    ];
    $zendoCouriers = $txSettings['zendo_couriers'] ?? [
        ['index' => 1, 'name' => 'Kurir Zendo 1', 'phone' => $zendoWhatsapp, 'clean_phone' => $zendoWhatsapp]
    ];
    $initialProcessMethod = ($orderModeDineIn) ? 'kasir' : ($orderModeZendo ? 'zendo' : 'kasir');
@endphp

<style>
    :root {
        --menu-avatar-border: #FFFFFF;
        --menu-avatar-shadow: 0 6px 16px rgba(0, 0, 0, 0.14), 0 14px 28px -6px rgba(0, 0, 0, 0.16);
        --menu-avatar-hover-shadow: 0 18px 36px -6px rgba(0, 0, 0, 0.24);
        --menu-card-hover-shadow: 0 22px 44px -12px rgba(0, 0, 0, 0.16);
        --menu-card-open-shadow: 0 26px 52px -12px rgba(0, 0, 0, 0.20);
        --floating-cart-hover-shadow: 0 18px 40px -8px rgba(0, 0, 0, 0.22);
    }

    [data-theme="dark"],
    .dark {
        --menu-avatar-border: #1E1E1E;
        --menu-avatar-shadow: 0 6px 16px rgba(0, 0, 0, 0.55), 0 16px 32px -4px rgba(0, 0, 0, 0.65);
        --menu-avatar-hover-shadow: 0 22px 42px rgba(0, 0, 0, 0.75);
        --menu-card-hover-shadow: 0 24px 54px rgba(0, 0, 0, 0.72);
        --menu-card-open-shadow: 0 28px 60px rgba(0, 0, 0, 0.78);
        --floating-cart-hover-shadow: 0 22px 52px rgba(0, 0, 0, 0.72);
    }

    /* Typography: Tabular numbers for price consistency */
    .menu-card-price-row, .card-price, .font-editorial-num, .lining-nums {
        font-variant-numeric: tabular-nums;
        -moz-font-feature-settings: "tnum" 1;
        -webkit-font-feature-settings: "tnum" 1;
        font-feature-settings: "tnum" 1;
    }

    /* N-Column Vertical Flex Layout Container */
    .menu-columns-container {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        gap: 12px;
        width: 100%;
    }
    @media (min-width: 640px) {
        .menu-columns-container {
            gap: 24px;
        }
    }

    /* Independent Vertical Flex Column: expanding a card in this column pushes cards below it without affecting other columns */
    .menu-column {
        flex: 1 1 0%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 74px; /* Compact mobile vertical gap */
    }
    @media (min-width: 640px) {
        .menu-column {
            gap: 112px; /* 7rem gap-y-28 on desktop/tablet */
        }
    }

    /* Card Wrapper: in normal document flow */
    .menu-card-wrapper {
        width: 100%;
        position: relative;
    }

    /* Menu Card: In-flow glass/surface card with rounded corners, soft glow, and smooth border transitions */
    .menu-card {
        position: relative;
        width: 100%;
        background-color: var(--surface-solid);
        background-image: var(--glow);
        border-radius: 24px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
        padding: 56px 11px 14px 11px;
        text-align: center;
        box-sizing: border-box;
        transition: border-color 0.28s ease, box-shadow 0.28s ease, background-color 0.28s ease;
    }
    @supports ((backdrop-filter: blur(10px)) or (-webkit-backdrop-filter: blur(10px))) {
        .menu-card {
            background-color: var(--surface);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
    }
    @media (min-width: 640px) {
        .menu-card {
            border-radius: 28px;
            box-shadow: var(--shadow);
            padding: 72px 16px 20px 16px;
        }
    }

    /* Header Trigger Button: Encompasses Avatar, Title, Price and triggers full expansion */
    .menu-card-header-btn {
        display: block;
        width: 100%;
        background: transparent;
        border: none;
        padding: 0;
        margin: 0;
        cursor: pointer;
        text-align: center;
        outline: none;
        user-select: none;
    }
    .menu-card-header-btn:focus-visible {
        outline: 2px solid var(--field-focus);
        outline-offset: 4px;
        border-radius: 16px;
    }

    /* Overhanging Large Circular Photo */
    .menu-card-avatar {
        position: absolute;
        top: -44px;
        left: 50%;
        transform: translateX(-50%) translateY(0) scale(1);
        transform-origin: center center;
        width: 94px;
        height: 94px;
        border-radius: 50%;
        border: 4px solid var(--menu-avatar-border);
        box-shadow: var(--menu-avatar-shadow);
        overflow: hidden;
        background-color: var(--media-bg);
        padding: 0;
        margin: 0;
        display: block;
        cursor: pointer;
        outline: none;
        transition: transform 280ms ease-out, box-shadow 280ms ease-out;
        z-index: 10;
        pointer-events: auto;
        will-change: transform, box-shadow;
    }
    .menu-card-avatar:focus-visible {
        outline: 2px solid var(--field-focus);
        outline-offset: 3px;
    }
    @media (min-width: 640px) {
        .menu-card-avatar {
            top: -62px;
            width: 126px;
            height: 126px;
            border-width: 5px;
            box-shadow: var(--menu-avatar-shadow);
        }
    }
    .menu-card-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* Menu Title: bold with consistent min-height for clean row alignment */
    .menu-card-name {
        font-family: var(--font-sans), sans-serif;
        font-size: 0.92rem;
        font-weight: 700;
        line-height: 1.22;
        color: var(--text);
        margin-bottom: 4px;
        min-height: 2.3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        word-break: break-word;
        text-align: center;
    }
    @media (min-width: 640px) {
        .menu-card-name {
            font-size: 1.15rem;
            min-height: 2.8rem;
        }
    }

    /* Price & Unit Row (font-variant-numeric: tabular-nums) */
    .menu-card-price-row {
        display: flex;
        align-items: baseline;
        justify-content: center;
        gap: 3px;
        font-family: var(--font-sans), sans-serif;
        font-size: 0.94rem;
        font-weight: 700;
        color: var(--text);
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }
    @media (min-width: 640px) {
        .menu-card-price-row {
            gap: 4px;
            font-size: 1.05rem;
        }
    }
    .menu-card-unit {
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--text-muted);
    }

    /* Drawer Container: in-flow collapsible section */
    .menu-card-drawer {
        height: 0px;
        overflow: hidden;
        box-sizing: border-box;
        transition: height 380ms cubic-bezier(0.16, 1, 0.3, 1);
        will-change: height;
    }

    /* Divider Line: becomes visible inside drawer when opened */
    .menu-card-divider {
        height: 1px;
        background-color: var(--border);
        margin: 10px auto 10px auto;
        width: 80%;
        opacity: 0.9;
    }

    /* Drawer Inner Content: options, description, and action button */
    .menu-card-drawer-content {
        opacity: 0;
        pointer-events: none;
        transition: opacity 280ms ease 100ms;
        padding-top: 2px;
    }

    /* Keadaan 1: HOVER */
    @media (hover: hover) and (pointer: fine) {
        .menu-card:hover {
            z-index: 25;
            cursor: pointer;
        }
        .menu-card:not(.is-open):hover {
            border-color: var(--card-hover-border);
            box-shadow: var(--menu-card-hover-shadow);
        }
        /* Foto bulat membesar mendekat ke depan dan bayangan lebih tegas */
        .menu-card:hover .menu-card-avatar {
            transform: translateX(-50%) translateY(-3px) scale(1.10);
            box-shadow: var(--menu-avatar-hover-shadow);
            z-index: 30;
        }
    }

    /* Fokus Keyboard (:has(:focus-visible)) */
    .menu-card:has(:focus-visible):not(.is-open) {
        border-color: var(--border-strong);
        box-shadow: var(--menu-card-hover-shadow);
        z-index: 25;
    }
    .menu-card:has(:focus-visible) .menu-card-avatar {
        transform: translateX(-50%) translateY(-3px) scale(1.10);
        box-shadow: var(--menu-avatar-hover-shadow);
        z-index: 30;
    }

    /* Keadaan 2: KLIK (Kartu terbuka penuh) */
    .menu-card.is-open {
        z-index: 35;
        background-color: var(--surface-elevated);
        border-color: var(--border-strong) !important;
        box-shadow: var(--menu-card-open-shadow) !important;
    }
    .menu-card.is-open .menu-card-avatar {
        transform: translateX(-50%) translateY(-3px) scale(1.10);
        box-shadow: var(--menu-avatar-hover-shadow);
        z-index: 30;
    }
    .menu-card.is-open .menu-card-drawer-content {
        opacity: 1;
        pointer-events: auto;
    }

    /* Radio Options 2-Columns (1-Col on ultra-narrow mobile < 390px) */
    .options-columns {
        display: grid;
        grid-template-columns: 1fr;
        gap: 6px;
        text-align: left;
    }
    @media (min-width: 390px) {
        .options-columns {
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
    }
    .option-group-title {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text);
        margin-bottom: 4px;
        display: block;
    }
    .radio-pill-label {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.72rem;
        color: var(--text-muted);
        cursor: pointer;
        padding: 1.5px 0;
        transition: color 0.15s ease;
        user-select: none;
    }
    .radio-pill-label:hover {
        color: var(--text);
    }
    .radio-pill-label input[type="radio"] {
        accent-color: var(--accent-solid);
        width: 12px;
        height: 12px;
        cursor: pointer;
        margin: 0;
        flex-shrink: 0;
    }

    /* Short Description for Menu without Options */
    .menu-card-desc {
        font-size: 0.72rem;
        color: var(--text-muted);
        line-height: 1.35;
        margin: 6px 0 10px 0;
        text-align: center;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Add to Cart Button */
    .btn-add-cart {
        width: 100%;
        padding: 8px 12px;
        border-radius: 9999px;
        background-color: var(--accent-solid);
        color: var(--accent-solid-text);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border: none;
        cursor: pointer;
        box-shadow: var(--shadow-soft);
        transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }
    .btn-add-cart:hover {
        background-color: var(--accent-solid-hover);
        box-shadow: var(--shadow);
    }
    .btn-add-cart:active {
        transform: scale(0.97);
    }
    .btn-add-cart.is-added {
        background-color: #15803d !important;
        color: #ffffff !important;
    }
    .btn-add-cart.disabled {
        background-color: var(--badge-bg) !important;
        color: var(--text-faint) !important;
        cursor: not-allowed;
        box-shadow: none;
    }

    /* Floating Cart Pill (Full-width sleek bar on mobile < 640px, bottom-right pill on desktop >= 640px) */
    .floating-cart-pill {
        position: fixed;
        bottom: 14px;
        left: 14px;
        right: 14px;
        z-index: 45;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        background-color: var(--glass-surface-bg);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 11px 16px;
        box-shadow: var(--shadow);
        cursor: pointer;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.2s ease, opacity 0.3s ease;
        color: var(--text);
    }
    @media (min-width: 640px) {
        .floating-cart-pill {
            bottom: 24px;
            left: auto;
            right: 24px;
            justify-content: flex-start;
            gap: 8px;
            border-radius: 9999px;
            padding: 8px 18px 8px 12px;
        }
    }
    .floating-cart-pill:hover {
        transform: translateY(-2px);
        border-color: var(--border-strong);
        box-shadow: var(--floating-cart-hover-shadow);
    }
    .floating-cart-pill:active {
        transform: scale(0.97);
    }

    /* Pop bump animation for cart badges */
    @keyframes cartBadgeBump {
        0% { transform: scale(1); }
        40% { transform: scale(1.35); }
        100% { transform: scale(1); }
    }
    .cart-bump {
        animation: cartBadgeBump 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    /* Drawer Scrollbar */
    .drawer-scroll {
        scrollbar-width: thin;
        scrollbar-color: var(--scrollbar-thumb) var(--surface-solid);
    }
    .drawer-scroll::-webkit-scrollbar { width: 5px; }
    .drawer-scroll::-webkit-scrollbar-track { background: var(--surface-solid); }
    .drawer-scroll::-webkit-scrollbar-thumb { background: var(--scrollbar-thumb); border-radius: 9999px; }

    /* Accessible Top-Layer Stock & Cart Notification Toast */
    @supports not selector(:popover-open) {
        .nucomu-stock-toast[popover]:not(.\:popover-open):not(.is-toast-visible) {
            display: none;
        }
    }
    .nucomu-stock-toast {
        position: fixed;
        inset: auto;
        top: 5.25rem;
        right: 1rem;
        margin: 0;
        inline-size: min(25rem, calc(100vw - 2rem));
        max-inline-size: calc(100vw - 2rem);
        padding: 0.875rem 1rem;
        border-radius: 1rem;
        border: 1px solid var(--border-strong);
        background-color: var(--surface-solid);
        color: var(--text);
        box-shadow: 0 18px 40px -12px rgba(0, 0, 0, 0.28);
        opacity: 0;
        transform: translateY(-0.5rem);
        transition: opacity 220ms ease, transform 220ms ease;
        transition-behavior: allow-discrete;
        z-index: 60;
    }
    .nucomu-stock-toast[data-variant="warning"] {
        border-color: rgba(217, 119, 6, 0.45);
        background-color: #fffbeb;
        color: #78350f;
    }
    .dark .nucomu-stock-toast[data-variant="warning"],
    [data-theme="dark"] .nucomu-stock-toast[data-variant="warning"] {
        border-color: rgba(245, 158, 11, 0.45);
        background-color: #291d09;
        color: #fde68a;
    }
    .nucomu-stock-toast:is(:popover-open, .\:popover-open),
    .nucomu-stock-toast.is-toast-visible {
        display: flex;
        align-items: flex-start;
        gap: 0.625rem;
        opacity: 1;
        transform: translateY(0);
    }
    @starting-style {
        .nucomu-stock-toast:is(:popover-open, .\:popover-open),
        .nucomu-stock-toast.is-toast-visible {
            opacity: 0;
            transform: translateY(-0.5rem);
        }
    }

    /* Reduced Motion: matikan zoom dan gerak naik, ganti dengan perubahan garis tepi dan bayangan saja */
    @media (prefers-reduced-motion: reduce) {
        .menu-card, .menu-card-drawer, #cart-drawer-panel, .floating-cart-pill, .nucomu-stock-toast {
            transition: none !important;
            animation: none !important;
        }
        .nucomu-stock-toast:is(:popover-open, .\:popover-open),
        .nucomu-stock-toast.is-toast-visible {
            transform: none !important;
        }
        .menu-card-avatar {
            transition: box-shadow 0.2s ease !important;
            transform: translateX(-50%) translateY(0) scale(1) !important;
        }
        .menu-card:hover .menu-card-avatar,
        .menu-card:has(:focus-visible) .menu-card-avatar,
        .menu-card.is-open .menu-card-avatar {
            transform: translateX(-50%) translateY(0) scale(1) !important;
        }
    }
</style>

<!-- Accessibility Announcer for Screen Readers -->
<div id="cart-aria-announcer" class="sr-only" aria-live="polite" aria-atomic="true"></div>

<!-- Persistent Non-Intrusive Toast Region (Outside Drawer) -->
<div id="nucomu-toast-region" role="region" aria-label="Notifikasi Stok dan Keranjang">
    <div id="nucomu-stock-toast"
         popover="manual"
         class="nucomu-stock-toast"
         data-variant="warning">
        <span class="material-symbols-outlined text-lg shrink-0 mt-0.5 text-amber-600 dark:text-amber-400" aria-hidden="true">warning</span>
        <p id="nucomu-stock-toast-msg" class="text-xs sm:text-[13px] font-semibold leading-snug flex-1 min-w-0 break-words"></p>
        <button type="button"
                id="nucomu-stock-toast-close"
                popovertarget="nucomu-stock-toast"
                popovertargetaction="hide"
                class="shrink-0 w-7 h-7 rounded-full flex items-center justify-center hover:bg-black/10 dark:hover:bg-white/10 transition-colors cursor-pointer"
                aria-label="Tutup notifikasi">
            <span class="material-symbols-outlined text-base" aria-hidden="true">close</span>
        </button>
    </div>
</div>

<!-- =========================================================================
     1. FLOATING BOTTOM-RIGHT CAPSULE BUTTON
     Pill with thin border, shopping cart icon, count badge, and "My cart: Rp [total]"
     ========================================================================= -->
@if($isAnyOrderModeActive)
<button type="button" 
        id="floating-cart-btn"
        onclick="openCartDrawer()" 
        class="floating-cart-pill opacity-0 pointer-events-none translate-y-4"
        aria-label="Lihat Keranjang Belanja">
    <div class="flex items-center gap-2.5 sm:gap-2">
        <div class="relative flex items-center">
            <span class="material-symbols-outlined text-[var(--text)] text-xl">shopping_cart</span>
            <span id="floating-cart-badge" 
                  class="absolute -top-2 -right-2 bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-[10px] font-black w-4 h-4 rounded-full flex items-center justify-center shadow-xs">
                0
            </span>
        </div>
        <span class="font-body text-xs font-bold sm:font-semibold text-[var(--text-muted)] tracking-wide">
            My cart:
        </span>
    </div>
    <div class="flex items-center gap-1.5">
        <span id="floating-cart-total" class="font-editorial-num text-xs font-bold text-[var(--text)]">
            Rp 0
        </span>
        <span class="material-symbols-outlined text-base text-[var(--text-muted)] sm:hidden">chevron_right</span>
    </div>
</button>
@endif

<!-- =========================================================================
     2. BACKDROP OVERLAY & SLIDE-OVER DRAWER
     ========================================================================= -->
<div id="cart-drawer-backdrop" 
     class="fixed inset-0 bg-black/70 backdrop-blur-xs z-50 opacity-0 pointer-events-none transition-opacity duration-300"
     onclick="closeCartDrawer()"
     aria-hidden="true">
</div>

<aside id="cart-drawer-panel" 
       class="fixed top-0 right-0 h-full max-h-[100dvh] w-full max-w-[26.25rem] bg-[var(--surface-solid)] z-50 shadow-2xl flex flex-col transform translate-x-full transition-transform duration-300 ease-in-out border-l border-[var(--border)]"
       role="dialog"
       aria-modal="true"
       aria-labelledby="drawer-cart-title">
    
    <!-- DRAWER HEADER -->
    <div class="p-4 sm:p-5 border-b border-[var(--border)] flex items-center justify-between bg-[var(--surface-strong-solid)] shrink-0">
        <!-- View 1: Cart Header -->
        <div id="cart-header-items" class="flex items-center space-x-2.5">
            <span class="material-symbols-outlined text-[var(--text)] text-2xl">shopping_cart</span>
            <h3 id="drawer-cart-title" class="font-editorial text-2xl font-bold text-[var(--text)] tracking-tight">
                My cart
            </h3>
            <span id="cart-header-count" class="px-2 py-0.5 text-xs font-bold rounded-full bg-[var(--badge-bg)] border border-[var(--border)] text-[var(--text)]">
                0
            </span>
        </div>

        <!-- View 2: Checkout Header (Initially hidden) -->
        <div id="cart-header-checkout" class="hidden items-center space-x-2.5">
            <button type="button" 
                    onclick="switchCartView('items')" 
                    class="w-8 h-8 rounded-full bg-[var(--badge-bg)] hover:bg-[var(--btn-outline-hover-bg)] border border-[var(--border)] text-[var(--text)] flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="Kembali ke keranjang">
                <span class="material-symbols-outlined text-base">arrow_back</span>
            </button>
            <h3 class="font-editorial text-xl font-bold text-[var(--text)] tracking-tight">
                Checkout Pesanan
            </h3>
        </div>

        <!-- View 3: Success Header (Initially hidden) -->
        <div id="cart-header-success" class="hidden items-center space-x-2.5">
            <span class="material-symbols-outlined text-emerald-600 dark:text-emerald-400 text-2xl">check_circle</span>
            <h3 class="font-editorial text-xl font-bold text-[var(--text)] tracking-tight">
                Pesanan Berhasil
            </h3>
        </div>

        <!-- Close Button -->
        <button type="button" 
                id="cart-drawer-close-btn"
                onclick="closeCartDrawer()" 
                class="w-9 h-9 rounded-full bg-[var(--badge-bg)] hover:bg-[var(--accent-solid)] hover:text-[var(--accent-solid-text)] text-[var(--text-muted)] flex items-center justify-center transition-colors focus:outline-none cursor-pointer"
                aria-label="Tutup Keranjang">
            <span class="material-symbols-outlined text-xl">close</span>
        </button>
    </div>

    <!-- =========================================================================
         VIEW 1: CART ITEMS LIST
         ========================================================================= -->
    <div id="cart-view-items" class="flex flex-col flex-1 min-h-0 overflow-hidden">
        <!-- Scrollable Items Area -->
        <div class="flex-1 min-h-0 overflow-y-auto p-4 sm:p-5 space-y-3 drawer-scroll" id="cart-scroll-area">

            <!-- Inline Stock Limit / Low Stock Notice (inside drawer when open) -->
            <div id="cart-stock-alert"
                 role="status"
                 aria-live="polite"
                 class="hidden items-start gap-2.5 p-3 rounded-xl border border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-700/70 dark:bg-amber-950/55 dark:text-amber-200 text-xs font-medium leading-snug">
                <span class="material-symbols-outlined text-base shrink-0 text-amber-600 dark:text-amber-400 mt-0.5" aria-hidden="true">warning</span>
                <p id="cart-stock-alert-msg" class="flex-1 min-w-0 break-words"></p>
                <button type="button"
                        onclick="hideDrawerStockAlert()"
                        class="shrink-0 w-6 h-6 rounded-full flex items-center justify-center hover:bg-black/10 dark:hover:bg-white/10 transition-colors cursor-pointer"
                        aria-label="Tutup pemberitahuan stok">
                    <span class="material-symbols-outlined text-sm" aria-hidden="true">close</span>
                </button>
            </div>
            
            <!-- Empty State -->
            <div id="cart-empty-state" class="py-16 text-center">
                <div class="w-16 h-16 mx-auto rounded-full bg-[var(--badge-bg)] border border-[var(--border-soft)] flex items-center justify-center text-[var(--text-faint)] mb-3">
                    <span class="material-symbols-outlined text-3xl">remove_shopping_cart</span>
                </div>
                <h4 class="font-editorial text-lg font-bold text-[var(--text)]">Keranjang Masih Kosong</h4>
                <p class="font-body text-xs text-[var(--text-muted)] max-w-xs mx-auto mt-1 leading-relaxed">
                    Pilih sajian favorit Anda di daftar menu untuk mulai memesan.
                </p>
            </div>

            <!-- Populated Cart Items List Container -->
            <div id="cart-items-list" class="space-y-3">
                <!-- Dynamically populated by JS renderCartDrawer() -->
            </div>
        </div>

        <!-- Cart View Footer: Pricing Breakdown & Checkout Button -->
        <div id="cart-footer-panel" class="p-4 sm:p-5 border-t border-[var(--border)] bg-[var(--surface-strong-solid)] space-y-3 shrink-0">
            <div class="space-y-1.5 text-xs sm:text-sm">
                <div class="flex items-center justify-between text-[var(--text-muted)] font-medium">
                    <span>Subtotal Menu</span>
                    <span id="cart-subtotal" class="font-semibold text-[var(--text)] font-editorial-num">Rp 0</span>
                </div>
                <div class="flex items-center justify-between text-[var(--text-muted)] text-[11px] sm:text-xs">
                    <span>Diskon / Promo</span>
                    <span class="font-medium text-emerald-600 dark:text-emerald-400 font-editorial-num">Rp 0</span>
                </div>
                <div class="pt-2 border-t border-[var(--border-soft)] flex items-baseline justify-between">
                    <span class="font-bold text-sm sm:text-base text-[var(--text)]">Final Total</span>
                    <span id="cart-final-total" class="font-editorial text-xl font-bold text-[var(--text)] font-editorial-num">
                        Rp 0
                    </span>
                </div>
            </div>

            @if($isAnyOrderModeActive)
                @if($orderModeDineIn || $orderModeZendo)
                <!-- Monochromatic Checkout Button (Switches to in-drawer checkout) -->
                <button type="button" 
                        id="cart-checkout-btn"
                        onclick="switchCartView('checkout')" 
                        class="w-full py-3.5 px-5 rounded-2xl bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] font-bold text-sm tracking-wide shadow-md active:scale-98 transition-all flex items-center justify-center space-x-2 cursor-pointer">
                    <span>Checkout / Pesan Sekarang</span>
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </button>
                @endif

                @if($orderModeGrabfood && !empty($grabfoodUrl))
                <!-- Tombol Pesan via GrabFood Langsung -->
                <a href="{{ $grabfoodUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full py-3 px-4 rounded-2xl bg-[#00B14F] hover:bg-[#008C3E] text-white font-bold text-xs tracking-wide shadow-xs active:scale-98 transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <img src="{{ asset('images/logos/grabfood.png') }}" alt="GrabFood" class="w-4 h-4 object-contain">
                    <span>Pesan Menu di GrabFood</span>
                    <span class="material-symbols-outlined text-sm">open_in_new</span>
                </a>
                @endif
            @else
                <div class="p-3.5 rounded-2xl bg-amber-500/10 border border-amber-500/25 text-amber-700 dark:text-amber-400 text-xs text-center leading-relaxed">
                    <i class="fa-solid fa-store-slash text-base mb-1 block"></i>
                    <strong>Pemesanan Sedang Tutup</strong><br>
                    Semua saluran pemesanan (Di Tempat, Zendo, dan GrabFood) sedang dinonaktifkan sementara oleh kafe.
                </div>
            @endif
        </div>
    </div>

    <!-- =========================================================================
         VIEW 2: IN-DRAWER CHECKOUT FORM
         ========================================================================= -->
    <div id="cart-view-checkout" class="hidden flex-col flex-1 min-h-0 overflow-hidden">
        <form id="drawer-checkout-form" onsubmit="submitDrawerCheckout(event)" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            <!-- Scrollable Form Body -->
            <div class="flex-1 min-h-0 overflow-y-auto p-4 sm:p-5 space-y-4 drawer-scroll">
                
                <!-- 1. METODE PROSES TRANSAKSI (Kasir vs Zendo Courier) -->
                @if($orderModeDineIn || $orderModeZendo)
                <div class="space-y-2">
                    <label class="text-xs font-bold text-[var(--text)] uppercase tracking-wider flex items-center gap-1.5">
                        <span>1. Metode Pesanan</span>
                    </label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div id="method-card-kasir" 
                             @if($orderModeDineIn) onclick="selectDrawerMethod('kasir')" @endif
                             class="drawer-method-card {{ $initialProcessMethod === 'kasir' && $orderModeDineIn ? 'active bg-[var(--surface-strong)] border-2 border-[var(--accent-solid)] shadow-xs' : 'bg-[var(--surface)] border-2 border-[var(--border)]' }} p-3 rounded-2xl transition-all {{ $orderModeDineIn ? 'cursor-pointer hover:border-[var(--border-strong)]' : 'opacity-45 cursor-not-allowed bg-[var(--surface-muted)]' }}">
                            <div class="flex items-start justify-between">
                                <span class="material-symbols-outlined {{ $orderModeDineIn ? 'text-[var(--text)]' : 'text-[var(--text-muted)]' }} text-xl">store</span>
                                <span class="method-dot w-2.5 h-2.5 rounded-full {{ $initialProcessMethod === 'kasir' && $orderModeDineIn ? 'bg-[var(--accent-solid)]' : 'bg-[var(--border-strong)]' }}"></span>
                            </div>
                            <h5 class="text-xs font-bold text-[var(--text)] mt-2">Kasir Kafe</h5>
                            <p class="text-[10px] text-[var(--text-muted)] mt-0.5">
                                {{ $orderModeDineIn ? 'Dine-In / Takeaway' : '🔴 Tutup Sementara' }}
                            </p>
                        </div>
                        <div id="method-card-zendo" 
                             @if($orderModeZendo) onclick="selectDrawerMethod('zendo')" @endif
                             class="drawer-method-card {{ $initialProcessMethod === 'zendo' && $orderModeZendo ? 'active bg-[var(--surface-strong)] border-2 border-[var(--accent-solid)] shadow-xs' : 'bg-[var(--surface)] border-2 border-[var(--border)]' }} p-3 rounded-2xl transition-all {{ $orderModeZendo ? 'cursor-pointer hover:border-[var(--border-strong)]' : 'opacity-45 cursor-not-allowed bg-[var(--surface-muted)]' }}">
                            <div class="flex items-start justify-between">
                                <span class="material-symbols-outlined {{ $orderModeZendo ? 'text-[var(--text)]' : 'text-[var(--text-muted)]' }} text-xl">two_wheeler</span>
                                <span class="method-dot w-2.5 h-2.5 rounded-full {{ $initialProcessMethod === 'zendo' && $orderModeZendo ? 'bg-[var(--accent-solid)]' : 'bg-[var(--border-strong)]' }}"></span>
                            </div>
                            <h5 class="text-xs font-bold text-[var(--text)] mt-2">Kurir Zendo</h5>
                            <p class="text-[10px] text-[var(--text-muted)] mt-0.5">
                                {{ $orderModeZendo ? count($zendoCouriers).' Kurir Siaga' : '🔴 Tutup Sementara' }}
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                @if($orderModeGrabfood && !empty($grabfoodUrl))
                <!-- Opsi Tambahan / Alternatif Pesan GrabFood -->
                <div class="p-2.5 rounded-xl bg-emerald-500/10 border border-emerald-500/25 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <img src="{{ asset('images/logos/grabfood.png') }}" alt="GrabFood" class="w-5 h-5 object-contain shrink-0">
                        <div class="min-w-0">
                            <span class="text-[11px] font-bold text-[var(--text)] block truncate">Mau pesan via GrabFood?</span>
                            <span class="text-[9.5px] text-[var(--text-muted)] block truncate">Menu kami juga dapat dipesan langsung di aplikasi Grab.</span>
                        </div>
                    </div>
                    <a href="{{ $grabfoodUrl }}" target="_blank" rel="noopener noreferrer" class="shrink-0 px-2.5 py-1 rounded-lg bg-[#00B14F] hover:bg-[#008C3E] text-white text-[10.5px] font-bold flex items-center gap-1 transition">
                        <span>Buka Grab</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                    </a>
                </div>
                @endif

                <!-- 2. DATA PEMESAN -->
                <div class="space-y-3">
                    <div>
                        <label for="drawer-customer-name" class="block text-xs font-bold text-[var(--text)] uppercase tracking-wider mb-1">
                            Nama Pemesan <span class="text-[var(--error-text)]">*</span>
                        </label>
                        <input type="text" 
                               id="drawer-customer-name" 
                               required 
                               placeholder="Nama lengkap atau panggilan..." 
                               class="w-full py-2.5 px-3 rounded-xl bg-[var(--field-bg)] border border-[var(--field-border)] text-[var(--text)] text-xs focus:outline-none focus:border-[var(--field-focus)] transition-all placeholder:text-[var(--text-faint)]">
                    </div>
                    <div>
                        <label for="drawer-customer-phone" class="block text-xs font-bold text-[var(--text)] uppercase tracking-wider mb-1">
                            Nomor WhatsApp <span class="text-[var(--error-text)]">*</span>
                        </label>
                        <input type="tel" 
                               id="drawer-customer-phone" 
                               required 
                               placeholder="08xxxxxxxxxx" 
                               class="w-full py-2.5 px-3 rounded-xl bg-[var(--field-bg)] border border-[var(--field-border)] text-[var(--text)] text-xs focus:outline-none focus:border-[var(--field-focus)] transition-all placeholder:text-[var(--text-faint)]">
                    </div>

                    <!-- Kasir Specific: Nomor Meja & Pilihan Format Barcode -->
                    <div id="drawer-field-table" class="space-y-3 {{ $initialProcessMethod === 'zendo' ? 'hidden' : '' }}">
                        <div>
                            <label for="drawer-customer-table" class="block text-xs font-bold text-[var(--text)] uppercase tracking-wider mb-1">
                                Nomor Meja <span class="text-[var(--text-muted)] font-normal">(Kosongkan jika Take Away)</span>
                            </label>
                            <input type="text" 
                                   id="drawer-customer-table" 
                                   placeholder="Contoh: Meja 05 / Take Away" 
                                   class="w-full py-2.5 px-3 rounded-xl bg-[var(--field-bg)] border border-[var(--field-border)] text-[var(--text)] text-xs focus:outline-none focus:border-[var(--field-focus)] transition-all placeholder:text-[var(--text-faint)]">
                        </div>

                        <div id="drawer-field-barcode-type" class="space-y-1.5">
                            <label class="block text-xs font-bold text-[var(--text)] uppercase tracking-wider">
                                Format Kode Slip Kasir
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button"
                                        id="drawer-barcode-opt-qr"
                                        onclick="selectDrawerBarcodeType('qr')"
                                        class="p-2.5 rounded-xl border-2 border-[var(--accent-solid)] bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-left transition-all cursor-pointer flex items-center gap-2">
                                    <i class="fa-solid fa-qrcode text-sm shrink-0"></i>
                                    <div class="min-w-0">
                                        <span class="block text-[11px] font-bold leading-tight">QR Code</span>
                                        <span class="block text-[9.5px] opacity-80 leading-tight">Kamera HP / Kasir</span>
                                    </div>
                                </button>
                                <button type="button"
                                        id="drawer-barcode-opt-barcode"
                                        onclick="selectDrawerBarcodeType('barcode')"
                                        class="p-2.5 rounded-xl border-2 border-[var(--field-border)] bg-[var(--field-bg)] text-[var(--text)] hover:border-[var(--field-focus)] text-left transition-all cursor-pointer flex items-center gap-2">
                                    <i class="fa-solid fa-barcode text-sm shrink-0"></i>
                                    <div class="min-w-0">
                                        <span class="block text-[11px] font-bold leading-tight">Barcode Garis</span>
                                        <span class="block text-[9.5px] text-[var(--text-muted)] leading-tight">Alat Scanner Kasir</span>
                                    </div>
                                </button>
                            </div>
                            <p class="text-[10px] text-[var(--text-muted)]">Bisa diubah kapan saja saat menunjukkan slip ke kasir.</p>
                        </div>
                    </div>

                    <!-- Kasir Specific: Metode Pembayaran (Dine-In / Take Away) -->
                    <div id="drawer-field-payment" class="space-y-2 {{ $initialProcessMethod === 'zendo' ? 'hidden' : '' }}">
                        <label class="block text-xs font-bold text-[var(--text)] uppercase tracking-wider">
                            Metode Pembayaran
                        </label>
                        <input type="hidden" id="drawer-payment-method" value="{{ $orderDineInCash ? 'cash' : ($orderDineInQris ? 'qris' : 'transfer') }}">
                        <div class="grid grid-cols-3 gap-2">
                            @if($orderDineInCash)
                                <button type="button"
                                        data-drawer-pay="cash"
                                        onclick="selectDrawerPaymentMethod('cash')"
                                        class="drawer-pay-btn py-2.5 px-2 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-[var(--accent-solid)] text-[var(--accent-solid-text)] border-[var(--accent-solid)]">
                                    Tunai
                                </button>
                            @endif
                            @if($orderDineInQris)
                                <button type="button"
                                        data-drawer-pay="qris"
                                        onclick="selectDrawerPaymentMethod('qris')"
                                        class="drawer-pay-btn py-2.5 px-2 rounded-xl text-xs font-bold border transition-all cursor-pointer {{ ! $orderDineInCash ? 'bg-[var(--accent-solid)] text-[var(--accent-solid-text)] border-[var(--accent-solid)]' : 'bg-[var(--field-bg)] text-[var(--text-muted)] border-[var(--field-border)] hover:text-[var(--text)]' }}">
                                    QRIS
                                </button>
                            @endif
                            <button type="button"
                                    data-drawer-pay="transfer"
                                    onclick="selectDrawerPaymentMethod('transfer')"
                                    class="drawer-pay-btn py-2.5 px-2 rounded-xl text-xs font-bold border transition-all cursor-pointer {{ ! $orderDineInCash && ! $orderDineInQris ? 'bg-[var(--accent-solid)] text-[var(--accent-solid-text)] border-[var(--accent-solid)]' : 'bg-[var(--field-bg)] text-[var(--text-muted)] border-[var(--field-border)] hover:text-[var(--text)]' }}">
                                Transfer
                            </button>
                        </div>
                    </div>

                    <!-- Zendo Specific: Alamat Pengiriman -->
                    <div id="drawer-field-address" class="hidden space-y-2">
                        <div class="flex items-center gap-2.5 p-2.5 rounded-xl bg-rose-500/10 border border-rose-500/25">
                            <img src="{{ asset('images/logos/zendo-courier.png') }}" alt="Kurir Zendo" class="w-8 h-8 rounded-full object-cover shrink-0 bg-white">
                            <p class="text-[10.5px] text-[var(--text-muted)] leading-snug">
                                <strong class="text-[var(--text)]">Kurir Zendo (Tanpa Barcode):</strong> Pesanan langsung dikirim ke WhatsApp Zendo, lalu kurir menyampaikan rincian ke kasir.
                            </p>
                        </div>
                        <label for="drawer-customer-address" class="block text-xs font-bold text-[var(--text)] uppercase tracking-wider mb-1">
                            Alamat Pengantaran Zendo <span class="text-[var(--error-text)]">*</span>
                        </label>
                        <textarea id="drawer-customer-address" 
                                  rows="2" 
                                  placeholder="Nama jalan, nomor rumah, patokan..." 
                                  class="w-full py-2.5 px-3 rounded-xl bg-[var(--field-bg)] border border-[var(--field-border)] text-[var(--text)] text-xs focus:outline-none focus:border-[var(--field-focus)] transition-all placeholder:text-[var(--text-faint)]"></textarea>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div>
                        <label for="drawer-order-notes" class="block text-xs font-bold text-[var(--text)] uppercase tracking-wider mb-1">
                            Catatan Tambahan <span class="text-[var(--text-muted)] font-normal">(opsional)</span>
                        </label>
                        <input type="text" 
                               id="drawer-order-notes" 
                               placeholder="Contoh: Kurangi es, saus dipisah..." 
                               class="w-full py-2.5 px-3 rounded-xl bg-[var(--field-bg)] border border-[var(--field-border)] text-[var(--text)] text-xs focus:outline-none focus:border-[var(--field-focus)] transition-all placeholder:text-[var(--text-faint)]">
                    </div>

                    <!-- Error Banner -->
                    <div id="drawer-checkout-error" class="hidden p-3 rounded-xl bg-[var(--error-bg)] border border-[var(--error-border)] text-[var(--error-text)] text-xs"></div>
                </div>

            </div>

            <!-- Checkout View Footer: Submit & Back -->
            <div class="p-4 sm:p-5 border-t border-[var(--border)] bg-[var(--surface-strong-solid)] space-y-2 shrink-0">
                <button type="submit" 
                        id="drawer-submit-btn" 
                        class="w-full py-3.5 px-5 rounded-2xl bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] font-bold text-sm tracking-wide shadow-md active:scale-98 transition-all flex items-center justify-center space-x-2 cursor-pointer">
                    <span id="drawer-submit-text">Konfirmasi Pesanan</span>
                    <span id="drawer-submit-spinner" class="hidden animate-spin material-symbols-outlined text-base">progress_activity</span>
                </button>
                <button type="button" 
                        onclick="switchCartView('items')" 
                        class="w-full py-2 text-center text-xs font-semibold text-[var(--text-muted)] hover:text-[var(--text)] transition-colors cursor-pointer">
                    ← Kembali ke Daftar Menu
                </button>
            </div>
        </form>
    </div>

    <!-- =========================================================================
         VIEW 3: SUCCESS & ORDER SLIP QR
         ========================================================================= -->
    <div id="cart-view-success" class="hidden flex-col flex-1 min-h-0 p-5 sm:p-6 text-center space-y-4 drawer-scroll overflow-y-auto">
        <div class="w-16 h-16 mx-auto rounded-full bg-emerald-500/15 border border-emerald-500/35 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
            <span class="material-symbols-outlined text-3xl">check_circle</span>
        </div>

        <div>
            <span class="text-[11px] font-bold uppercase tracking-widest text-[var(--text-muted)] block">PESANAN DITERIMA</span>
            <h4 class="font-editorial text-2xl font-bold text-[var(--text)] mt-0.5" id="success-order-code">NCM-ORDER</h4>
            <p class="text-xs text-[var(--text-muted)] mt-1" id="success-subtext">
                Tunjukkan QR code ini ke kasir untuk proses pembayaran.
            </p>
        </div>

        <!-- Zendo Partner Banner (Shown only for Zendo — NO barcode) -->
        <div id="drawer-zendo-partner-badge" class="hidden mx-auto w-full p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/25 flex items-center gap-3 text-left">
            <img src="{{ asset('images/logos/zendo-courier.png') }}" alt="Logo Zendo" class="w-11 h-11 rounded-full object-cover shrink-0 shadow-xs bg-white">
            <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400 block">Kurir Zendo &bull; Tanpa Barcode</span>
                <p class="text-xs text-[var(--text-muted)] leading-snug mt-0.5">
                    Cukup kirim detail pesanan ke WhatsApp Zendo. Kurir akan menyampaikan pesanan langsung ke kasir.
                </p>
            </div>
        </div>

        <!-- QR / Linear Barcode Plate (White quiet-zone preserved for reliable camera & scanner reading) -->
        <div class="bg-white p-4 rounded-3xl border border-[var(--border)] shadow-md mx-auto w-full max-w-[320px] flex flex-col items-center justify-center space-y-3" id="drawer-qr-container">
            <!-- Switcher QR Code <-> Barcode Garis -->
            <div class="grid grid-cols-2 gap-1 bg-stone-100 p-1 rounded-xl w-full">
                <button type="button"
                        id="drawer-success-tab-qr"
                        onclick="switchDrawerBarcodeMode('qr')"
                        class="py-1.5 px-2.5 rounded-lg text-[11px] font-bold transition-all cursor-pointer flex items-center justify-center gap-1.5 bg-neutral-900 text-white shadow-2xs">
                    <i class="fa-solid fa-qrcode text-xs"></i>
                    <span>QR Code</span>
                </button>
                <button type="button"
                        id="drawer-success-tab-barcode"
                        onclick="switchDrawerBarcodeMode('barcode')"
                        class="py-1.5 px-2.5 rounded-lg text-[11px] font-bold transition-all cursor-pointer flex items-center justify-center gap-1.5 text-neutral-600 hover:text-neutral-900">
                    <i class="fa-solid fa-barcode text-xs"></i>
                    <span>Barcode Garis</span>
                </button>
            </div>

            <div id="drawer-qr-mode-panel" class="flex flex-col items-center justify-center">
                <div id="drawer-qrcode-target"></div>
                <img id="drawer-qr-fallback" class="hidden w-40 h-40 object-contain rounded" alt="QR Code">
            </div>

            <div id="drawer-barcode-mode-panel" class="hidden w-full flex flex-col items-center justify-center bg-white py-1">
                <div id="drawer-linear-barcode-target" class="w-full overflow-hidden"></div>
            </div>

            <span class="text-[10px] text-[#191919] font-bold uppercase tracking-wider block" id="success-qr-label">
                SCAN DI KASIR
            </span>
        </div>

        <!-- Summary Details -->
        <div class="p-3.5 rounded-2xl bg-[var(--surface)] border border-[var(--border)] text-xs text-left space-y-1.5">
            <div class="flex justify-between text-[var(--text-muted)]">
                <span>Pemesan:</span>
                <span id="success-customer-name" class="font-bold text-[var(--text)]">-</span>
            </div>
            <div class="flex justify-between text-[var(--text-muted)]">
                <span>Tipe:</span>
                <span id="success-order-type" class="font-bold text-[var(--text)]">-</span>
            </div>
            <div class="flex justify-between text-[var(--text-muted)] pt-1.5 border-t border-[var(--border-soft)]">
                <span>Total:</span>
                <span id="success-total-amount" class="font-bold text-emerald-600 dark:text-emerald-400 text-sm font-editorial-num">Rp 0</span>
            </div>
        </div>

        <!-- Actions -->
        <div class="space-y-2 pt-2">
            <a id="success-wa-link" 
               href="#" 
               target="_blank" 
               class="hidden w-full py-3.5 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center justify-center space-x-2 transition-all shadow-md shadow-emerald-600/20 active:scale-98">
                <i class="fa-brands fa-whatsapp text-base"></i>
                <span>Kirim Pesanan ke WhatsApp Kurir Zendo</span>
            </a>
            <a id="success-slip-link" 
               href="#" 
               target="_blank" 
               class="w-full py-3 px-4 rounded-xl bg-[var(--badge-bg)] hover:bg-[var(--btn-outline-hover-bg)] text-[var(--text)] border border-[var(--border)] font-bold text-xs flex items-center justify-center space-x-1.5 transition-colors">
                <span class="material-symbols-outlined text-sm">receipt_long</span>
                <span>Buka Slip Lengkap & Cetak Struk</span>
            </a>
            <button type="button" 
                    onclick="resetDrawerToCart()" 
                    class="w-full py-3 px-4 rounded-xl bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] font-bold text-xs shadow-md transition-all cursor-pointer">
                Selesai / Pesan Menu Lain
            </button>
        </div>
    </div>

</aside>

<!-- =========================================================================
     3. CLIENT JAVASCRIPT ENGINE (DRAWER, CART STATE, HOVER & TOUCH)
     ========================================================================= -->
<script>
    window.nucomuCart = {};
    window.nucomuMenuStocks = window.nucomuMenuStocks || {};
    window.currentDrawerMethod = '{{ $initialProcessMethod }}';
    window.currentDrawerBarcodeType = 'qr';
    window.lastSuccessOrderCode = '';
    window.lastSuccessSlipUrl = '';
    let previousActiveElement = null;
    let stockToastTimer = null;
    let stockToastPreviousFocus = null;
    const supportsPopoverApi = typeof HTMLElement !== 'undefined' && Object.hasOwn(HTMLElement.prototype, 'popover');

    function escapeCartHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function hydrateMenuStocksFromDom() {
        document.querySelectorAll('[data-id][data-stock]').forEach(el => {
            const rawId = el.dataset.id;
            const rawMenuId = el.dataset.menuId;
            const parsedStock = parseInt(el.dataset.stock, 10);
            if (!Number.isNaN(parsedStock) && parsedStock >= 0) {
                if (rawId) window.nucomuMenuStocks[String(rawId)] = parsedStock;
                if (rawMenuId) window.nucomuMenuStocks[String(rawMenuId)] = parsedStock;
            }
        });
        if (Array.isArray(window.nucomuBestMenuItems)) {
            window.nucomuBestMenuItems.forEach(item => {
                if (!item || item.stock === undefined || item.stock === null) return;
                const parsedStock = parseInt(item.stock, 10);
                if (!Number.isNaN(parsedStock) && parsedStock >= 0) {
                    if (item.id) window.nucomuMenuStocks[String(item.id)] = parsedStock;
                    if (item.menu_id) window.nucomuMenuStocks[String(item.menu_id)] = parsedStock;
                }
            });
        }
    }

    function resolveMenuStock(itemId, fallbackStock) {
        const key = String(itemId ?? '');
        if (key && Object.prototype.hasOwnProperty.call(window.nucomuMenuStocks, key)) {
            const mapped = parseInt(window.nucomuMenuStocks[key], 10);
            if (!Number.isNaN(mapped) && mapped >= 0) return mapped;
        }
        const domCard = key ? document.querySelector(`[data-id="${CSS.escape ? CSS.escape(key) : key}"][data-stock]`) : null;
        if (domCard && domCard.dataset.stock !== undefined) {
            const domStock = parseInt(domCard.dataset.stock, 10);
            if (!Number.isNaN(domStock) && domStock >= 0) {
                window.nucomuMenuStocks[key] = domStock;
                return domStock;
            }
        }
        if (fallbackStock !== undefined && fallbackStock !== null && fallbackStock !== '') {
            const parsedFallback = parseInt(fallbackStock, 10);
            if (!Number.isNaN(parsedFallback) && parsedFallback >= 0) {
                if (key) window.nucomuMenuStocks[key] = parsedFallback;
                return parsedFallback;
            }
        }
        return null;
    }

    function getTotalQtyForMenu(itemId) {
        const targetId = String(itemId ?? '');
        return Object.values(window.nucomuCart || {}).reduce((sum, it) => {
            if (it && String(it.id ?? '') === targetId) {
                return sum + (parseInt(it.qty, 10) || 0);
            }
            return sum;
        }, 0);
    }

    function announceCartMessage(message) {
        if (!message) return;
        if (typeof document.ariaNotify === 'function') {
            try {
                document.ariaNotify(message);
                return;
            } catch (e) {}
        }
        const announcer = document.getElementById('cart-aria-announcer');
        if (announcer) {
            announcer.textContent = '';
            setTimeout(() => {
                announcer.textContent = message;
            }, 20);
        }
    }

    window.hideDrawerStockAlert = function() {
        const alertBox = document.getElementById('cart-stock-alert');
        if (alertBox) {
            alertBox.classList.add('hidden');
            alertBox.classList.remove('flex');
        }
    };

    function showDrawerStockAlert(message) {
        const alertBox = document.getElementById('cart-stock-alert');
        const alertMsg = document.getElementById('cart-stock-alert-msg');
        if (alertBox && alertMsg) {
            alertMsg.textContent = message;
            alertBox.classList.remove('hidden');
            alertBox.classList.add('flex');
        }
        announceCartMessage(message);
    }

    function hideStockToast(restoreFocus = false) {
        const toast = document.getElementById('nucomu-stock-toast');
        if (!toast) return;
        if (stockToastTimer) {
            clearTimeout(stockToastTimer);
            stockToastTimer = null;
        }
        const wasFocusedInside = toast.contains(document.activeElement);
        if (supportsPopoverApi) {
            try {
                if (toast.matches(':popover-open')) {
                    toast.hidePopover();
                }
            } catch (e) {}
        }
        toast.classList.remove('is-toast-visible');
        if (restoreFocus && wasFocusedInside && stockToastPreviousFocus && typeof stockToastPreviousFocus.focus === 'function' && document.contains(stockToastPreviousFocus)) {
            stockToastPreviousFocus.focus();
        }
    }

    function scheduleStockToastDismiss() {
        const toast = document.getElementById('nucomu-stock-toast');
        if (!toast) return;
        if (stockToastTimer) clearTimeout(stockToastTimer);
        stockToastTimer = setTimeout(() => {
            if (toast.matches(':hover') || toast.contains(document.activeElement)) {
                scheduleStockToastDismiss();
                return;
            }
            hideStockToast(false);
        }, 4200);
    }

    window.showStockNotification = function(message, variant = 'warning') {
        if (!message) return;
        const panel = document.getElementById('cart-drawer-panel');
        const isDrawerOpen = panel && panel.classList.contains('translate-x-0');

        if (isDrawerOpen) {
            showDrawerStockAlert(message);
            return;
        }

        const toast = document.getElementById('nucomu-stock-toast');
        const msgEl = document.getElementById('nucomu-stock-toast-msg');
        if (!toast || !msgEl) {
            announceCartMessage(message);
            return;
        }

        stockToastPreviousFocus = document.activeElement;
        toast.setAttribute('data-variant', variant);
        msgEl.textContent = message;

        if (supportsPopoverApi) {
            try {
                if (!toast.matches(':popover-open')) {
                    toast.showPopover();
                }
            } catch (e) {
                toast.classList.add('is-toast-visible');
            }
        } else {
            toast.classList.add('is-toast-visible');
        }

        announceCartMessage(message);
        scheduleStockToastDismiss();
    };

    // Load cart from localStorage
    try {
        const stored = localStorage.getItem('nucomu_cart');
        if (stored) {
            window.nucomuCart = JSON.parse(stored);
        }
    } catch (e) {
        window.nucomuCart = {};
    }

    // ============================================
    // DRAWER OPEN & CLOSE CONTROLLERS
    // ============================================
    window.openCartDrawer = function() {
        const panel = document.getElementById('cart-drawer-panel');
        const backdrop = document.getElementById('cart-drawer-backdrop');
        if (!panel || !backdrop) return;

        previousActiveElement = document.activeElement;

        backdrop.classList.remove('opacity-0', 'pointer-events-none');
        backdrop.classList.add('opacity-100', 'pointer-events-auto');
        panel.classList.remove('translate-x-full');
        panel.classList.add('translate-x-0');
        document.body.style.overflow = 'hidden';

        renderCartDrawer();

        // Focus trap initial focus
        const closeBtn = document.getElementById('cart-drawer-close-btn');
        if (closeBtn) closeBtn.focus();
        hideStockToast(false);
    };

    window.closeCartDrawer = function() {
        const panel = document.getElementById('cart-drawer-panel');
        const backdrop = document.getElementById('cart-drawer-backdrop');
        if (!panel || !backdrop) return;

        panel.classList.add('translate-x-full');
        panel.classList.remove('translate-x-0');
        backdrop.classList.add('opacity-0', 'pointer-events-none');
        backdrop.classList.remove('opacity-100', 'pointer-events-auto');
        document.body.style.overflow = '';

        if (previousActiveElement && typeof previousActiveElement.focus === 'function') {
            previousActiveElement.focus();
        }
    };

    // Alias for modal backwards compatibility
    window.openCartModal = window.openCartDrawer;
    window.closeCartModal = window.closeCartDrawer;
    window.toggleCartDrawer = function() {
        const panel = document.getElementById('cart-drawer-panel');
        if (panel && panel.classList.contains('translate-x-0')) {
            window.closeCartDrawer();
        } else {
            window.openCartDrawer();
        }
    };

    // Escape Key to close drawer
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const panel = document.getElementById('cart-drawer-panel');
            if (panel && panel.classList.contains('translate-x-0')) {
                window.closeCartDrawer();
            }
            // Close touched cards on mobile
            document.querySelectorAll('.menu-card.is-expanded').forEach(c => c.classList.remove('is-expanded'));
        }
    });

    // Touch support: Tap on mobile expands card, tap outside closes
    document.addEventListener('click', function(e) {
        const isCard = e.target.closest('.menu-card-slot');
        if (!isCard) {
            document.querySelectorAll('.menu-card.is-expanded').forEach(c => c.classList.remove('is-expanded'));
        }
    });

    // ============================================
    // CART STATE: ADD, UPDATE, REMOVE
    // ============================================
    window.addToCart = function(itemId, name, price, options, image, stock) {
        const optArray = Array.isArray(options) ? options.filter(Boolean) : [];
        const optKey = optArray.slice().sort().join('__');
        const key = itemId + (optKey ? '::' + optKey : '');

        const maxStock = resolveMenuStock(itemId, stock);
        const currentTotalForMenu = getTotalQtyForMenu(itemId);

        if (maxStock !== null && maxStock <= 0) {
            window.showStockNotification(`Maaf, stok ${name} sedang habis.`, 'warning');
            return false;
        }

        if (maxStock !== null && currentTotalForMenu >= maxStock) {
            window.showStockNotification(`Stok ${name} tinggal ${maxStock} lagi. Jumlah di keranjang sudah mencapai batas maksimal.`, 'warning');
            return false;
        }

        if (!window.nucomuCart[key]) {
            window.nucomuCart[key] = {
                id: itemId,
                name: name,
                price: parseInt(price, 10) || 0,
                options: optArray,
                optionsStr: optArray.join(', '),
                image: image || '',
                stock: maxStock,
                qty: 1
            };
        } else {
            window.nucomuCart[key].qty += 1;
            if (maxStock !== null) {
                window.nucomuCart[key].stock = maxStock;
            }
        }

        try {
            localStorage.setItem('nucomu_cart', JSON.stringify(window.nucomuCart));
        } catch (e) {}

        const updatedTotalForMenu = currentTotalForMenu + 1;
        if (maxStock !== null && maxStock > 0 && maxStock <= 5) {
            if (updatedTotalForMenu >= maxStock) {
                window.showStockNotification(`Stok ${name} tinggal ${maxStock} lagi — seluruh stok tersisa sudah ada di keranjang.`, 'warning');
            } else {
                window.showStockNotification(`Perhatian: Stok ${name} tinggal ${maxStock} lagi.`, 'warning');
            }
        } else {
            announceCartMessage(`${name} berhasil ditambahkan ke keranjang.`);
        }

        // Pop bump animation on header and floating badge
        triggerCartBadgeBump();
        renderCartDrawer();
        return true;
    };

    function triggerCartBadgeBump() {
        const navBadge = document.getElementById('nav-cart-badge');
        const mobileNavBadge = document.getElementById('mobile-nav-cart-badge');
        const drawerBadge = document.getElementById('drawer-cart-badge');
        const floatingBadge = document.getElementById('floating-cart-badge');

        [navBadge, mobileNavBadge, drawerBadge, floatingBadge].forEach(b => {
            if (b) {
                b.classList.remove('cart-bump');
                void b.offsetWidth; // force reflow
                b.classList.add('cart-bump');
            }
        });
    }

    window.updateDrawerQty = function(key, delta) {
        if (!window.nucomuCart[key]) return;
        const item = window.nucomuCart[key];

        if (delta > 0) {
            const maxStock = resolveMenuStock(item.id, item.stock);
            const currentTotalForMenu = getTotalQtyForMenu(item.id);
            if (maxStock !== null && currentTotalForMenu + delta > maxStock) {
                window.showStockNotification(`Stok ${item.name} hanya tersisa ${maxStock}. Tidak dapat menambah melebihi stok tersedia.`, 'warning');
                return;
            }
        }

        item.qty += delta;
        if (item.qty <= 0) {
            delete window.nucomuCart[key];
            window.hideDrawerStockAlert();
        }
        try {
            localStorage.setItem('nucomu_cart', JSON.stringify(window.nucomuCart));
        } catch (e) {}
        renderCartDrawer();
    };
    window.updateModalQty = window.updateDrawerQty;

    window.removeDrawerCartItem = function(key) {
        if (window.nucomuCart[key]) {
            delete window.nucomuCart[key];
            try {
                localStorage.setItem('nucomu_cart', JSON.stringify(window.nucomuCart));
            } catch (e) {}
            renderCartDrawer();
        }
    };
    window.removeModalCartItem = window.removeDrawerCartItem;

    // ============================================
    // MENU CARD RESPONSIVE N-COLUMN, PAGINATED CAROUSEL & EXPANSION ENGINE
    // ============================================
    window.getMenuBreakpointColumns = function() {
        if (window.innerWidth >= 1280) return 5;
        if (window.innerWidth >= 768) return 3;
        return 2;
    };

    const buildMenuColumns = (parentEl, cards, numCols) => {
        const columns = [];
        for (let c = 0; c < numCols; c++) {
            const col = document.createElement('div');
            col.className = 'menu-column flex-1 flex flex-col gap-y-24 sm:gap-y-28 min-w-0';
            parentEl.appendChild(col);
            columns.push(col);
        }

        cards.forEach((wrap, idx) => {
            columns[idx % numCols].appendChild(wrap);
        });
    };

    const syncOpenMenuCard = (container, openCardId, allowedParent = null) => {
        if (!openCardId) {
            return;
        }
        const restoredCard = container.querySelector(`.menu-card[data-card-id="${openCardId}"]`);
        if (!restoredCard) {
            return;
        }
        if (allowedParent && !allowedParent.contains(restoredCard)) {
            if (typeof window.closeMenuCard === 'function') {
                window.closeMenuCard(restoredCard);
            } else {
                restoredCard.classList.remove('is-open');
            }
            return;
        }
        restoredCard.classList.add('is-open');
        const drawer = restoredCard.querySelector('.menu-card-drawer');
        if (drawer) {
            drawer.style.height = drawer.scrollHeight + 'px';
        }
    };

    const bindMenuViewportSwipe = () => {
        const viewport = document.getElementById('recommendations-viewport');
        if (!viewport || viewport.dataset.swipeBound === 'true') {
            return;
        }
        viewport.dataset.swipeBound = 'true';

        let startX = 0;
        let startY = 0;
        let tracking = false;

        viewport.addEventListener('touchstart', (e) => {
            if (!e.touches || e.touches.length !== 1) {
                tracking = false;
                return;
            }
            if (e.target && e.target.closest('input, label, select, textarea')) {
                tracking = false;
                return;
            }
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
            tracking = true;
        }, { passive: true });

        viewport.addEventListener('touchcancel', () => {
            tracking = false;
        }, { passive: true });

        viewport.addEventListener('touchend', (e) => {
            if (!tracking || !e.changedTouches || e.changedTouches.length !== 1) {
                tracking = false;
                return;
            }
            tracking = false;
            const dx = e.changedTouches[0].clientX - startX;
            const dy = e.changedTouches[0].clientY - startY;
            if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.2) {
                if (dx < 0) {
                    window.nextMenuPage();
                } else {
                    window.prevMenuPage();
                }
            }
        }, { passive: true });
    };

    window.updateMenuCarouselControls = function(currentPage, totalPages) {
        const controls = document.getElementById('recommendations-carousel-controls');
        if (!controls) {
            return;
        }

        const prevBtn = document.getElementById('rec-prev-btn');
        const nextBtn = document.getElementById('rec-next-btn');
        const dotsContainer = document.getElementById('rec-page-dots');
        const counter = document.getElementById('rec-page-counter');

        if (totalPages <= 1) {
            controls.classList.add('hidden');
            controls.classList.remove('flex');
            if (dotsContainer) {
                dotsContainer.innerHTML = '';
            }
            if (counter) {
                counter.textContent = '';
            }
            if (prevBtn) {
                prevBtn.disabled = true;
            }
            if (nextBtn) {
                nextBtn.disabled = true;
            }
            return;
        }

        controls.classList.remove('hidden');
        controls.classList.add('flex');

        if (prevBtn) {
            prevBtn.disabled = currentPage <= 0;
        }
        if (nextBtn) {
            nextBtn.disabled = currentPage >= totalPages - 1;
        }
        if (counter) {
            const activeStr = String(currentPage + 1).padStart(2, '0');
            const totalStr = String(totalPages).padStart(2, '0');
            counter.textContent = `${activeStr} / ${totalStr}`;
        }

        if (dotsContainer) {
            dotsContainer.innerHTML = '';
            for (let p = 0; p < totalPages; p++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'nucomu-menu-dot' + (p === currentPage ? ' is-active' : '');
                dot.setAttribute('aria-label', `Halaman menu ${p + 1} dari ${totalPages}`);
                dot.setAttribute('aria-current', p === currentPage ? 'true' : 'false');
                dot.addEventListener('click', () => {
                    if (typeof window.goToMenuPage === 'function') {
                        window.goToMenuPage(p);
                    }
                });
                dotsContainer.appendChild(dot);
            }
        }
    };

    window.goToMenuPage = function(targetIndex) {
        const container = document.getElementById('recommendations-columns-container');
        if (!container) {
            return;
        }
        const track = container.querySelector('.menu-slide-track');
        if (!track) {
            return;
        }

        const slides = Array.from(track.querySelectorAll('.menu-page-slide'));
        const totalPages = slides.length;
        if (totalPages <= 1) {
            return;
        }

        const currentPage = parseInt(container.dataset.currentPage || '0', 10);
        const parsedTarget = parseInt(targetIndex, 10);
        const safeTarget = Number.isNaN(parsedTarget) ? 0 : parsedTarget;
        const clampedTarget = Math.max(0, Math.min(totalPages - 1, safeTarget));

        if (clampedTarget === currentPage) {
            return;
        }

        container.querySelectorAll('.menu-card.is-open').forEach(openCard => {
            if (typeof window.closeMenuCard === 'function') {
                window.closeMenuCard(openCard);
            } else {
                openCard.classList.remove('is-open');
            }
        });

        if (container._collapseTimer) {
            clearTimeout(container._collapseTimer);
            container._collapseTimer = null;
        }

        const minIdx = Math.min(currentPage, clampedTarget);
        const maxIdx = Math.max(currentPage, clampedTarget);

        slides.forEach((slide, idx) => {
            const isTarget = idx === clampedTarget;
            if (idx >= minIdx && idx <= maxIdx) {
                slide.classList.remove('is-collapsed-page');
            }
            slide.setAttribute('aria-hidden', isTarget ? 'false' : 'true');
            slide.inert = !isTarget;
        });

        void track.offsetWidth;

        container.dataset.currentPage = String(clampedTarget);
        track.style.transform = clampedTarget === 0
            ? 'translate3d(0, 0, 0)'
            : `translate3d(calc(-${clampedTarget} * (100% + 24px)), 0, 0)`;

        window.updateMenuCarouselControls(clampedTarget, totalPages);

        const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const finalizeSlides = () => {
            const settledPage = parseInt(container.dataset.currentPage || '0', 10);
            slides.forEach((slide, idx) => {
                if (idx !== settledPage) {
                    slide.classList.add('is-collapsed-page');
                } else {
                    slide.classList.remove('is-collapsed-page');
                }
            });
            container._collapseTimer = null;
        };

        if (prefersReducedMotion) {
            finalizeSlides();
        } else {
            container._collapseTimer = setTimeout(finalizeSlides, 480);
        }
    };

    window.nextMenuPage = function() {
        const container = document.getElementById('recommendations-columns-container');
        if (!container) {
            return;
        }
        const currentPage = parseInt(container.dataset.currentPage || '0', 10);
        const totalPages = parseInt(container.dataset.totalPages || '1', 10);
        if (currentPage < totalPages - 1) {
            window.goToMenuPage(currentPage + 1);
        }
    };

    window.prevMenuPage = function() {
        const container = document.getElementById('recommendations-columns-container');
        if (!container) {
            return;
        }
        const currentPage = parseInt(container.dataset.currentPage || '0', 10);
        if (currentPage > 0) {
            window.goToMenuPage(currentPage - 1);
        }
    };

    window.distributeMenuCards = function(poolId, containerId, categoryFilter = 'all') {
        const pool = document.getElementById(poolId);
        const container = document.getElementById(containerId);
        if (!container) return;

        const isHomepageCarousel = containerId === 'recommendations-columns-container';
        const numCols = window.getMenuBreakpointColumns();
        const previousCategory = container.dataset.activeCategory || null;
        const categoryChanged = previousCategory !== null && previousCategory !== categoryFilter;
        container.dataset.activeCategory = categoryFilter;

        // Collect all card wrappers from pool and container
        let wrappers = [];
        if (pool) {
            wrappers = wrappers.concat(Array.from(pool.querySelectorAll('.menu-card-wrapper')));
        }
        wrappers = wrappers.concat(Array.from(container.querySelectorAll('.menu-card-wrapper')));

        if (wrappers.length === 0) {
            if (isHomepageCarousel) {
                window.updateMenuCarouselControls(0, 0);
            }
            return;
        }

        // Deduplicate wrappers by dataset index and id
        const seen = new Set();
        const uniqueWrappers = [];
        wrappers.forEach(w => {
            const id = (w.dataset.index || '0') + '-' + (w.dataset.id || '');
            if (!seen.has(id)) {
                seen.add(id);
                uniqueWrappers.push(w);
            }
        });

        // Always sort by original data-index to guarantee consistent row order (i mod N)
        uniqueWrappers.sort((a, b) => parseInt(a.dataset.index || '0', 10) - parseInt(b.dataset.index || '0', 10));

        // Preserve open card ID if any card is currently open
        const currentlyOpen = container.querySelector('.menu-card.is-open');
        const openCardId = currentlyOpen ? currentlyOpen.dataset.cardId : null;

        // Filter cards matching active category
        const visibleCards = [];
        uniqueWrappers.forEach(w => {
            const cat = w.dataset.category || '';
            const cats = cat.split(' ');
            const isMatch = (categoryFilter === 'all') || cats.includes(categoryFilter);
            if (isMatch) {
                w.style.display = 'block';
                visibleCards.push(w);
            } else {
                w.style.display = 'none';
                const cardEl = w.querySelector('.menu-card.is-open');
                if (cardEl && typeof window.closeMenuCard === 'function') {
                    window.closeMenuCard(cardEl);
                }
                if (pool) pool.appendChild(w);
            }
        });

        // Empty state toggling
        const emptyStateId = isHomepageCarousel
            ? 'recommendations-empty-state'
            : (containerId === 'catalog-columns-container' ? 'catalog-empty-state' : null);
        if (emptyStateId) {
            const emptyState = document.getElementById(emptyStateId);
            if (emptyState) {
                if (visibleCards.length === 0) {
                    emptyState.classList.remove('hidden');
                    container.classList.add('hidden');
                } else {
                    emptyState.classList.add('hidden');
                    container.classList.remove('hidden');
                }
            }
        }

        if (isHomepageCarousel) {
            if (container._collapseTimer) {
                clearTimeout(container._collapseTimer);
                container._collapseTimer = null;
            }

            container.innerHTML = '';
            container.dataset.renderedCols = String(numCols);

            const pageSize = numCols * 2;
            const totalPages = visibleCards.length > 0 ? Math.ceil(visibleCards.length / pageSize) : 0;

            if (totalPages === 0) {
                container.dataset.currentPage = '0';
                container.dataset.totalPages = '0';
                window.updateMenuCarouselControls(0, 0);
                return;
            }

            let currentPage = categoryChanged ? 0 : parseInt(container.dataset.currentPage || '0', 10);
            if (Number.isNaN(currentPage)) {
                currentPage = 0;
            }

            if (!categoryChanged && openCardId) {
                const openMatchIndex = visibleCards.findIndex(wrap => {
                    return Boolean(wrap.querySelector(`.menu-card[data-card-id="${openCardId}"]`));
                });
                if (openMatchIndex !== -1) {
                    currentPage = Math.floor(openMatchIndex / pageSize);
                }
            }

            currentPage = Math.max(0, Math.min(totalPages - 1, currentPage));
            container.dataset.currentPage = String(currentPage);
            container.dataset.totalPages = String(totalPages);

            const track = document.createElement('div');
            track.className = 'menu-slide-track';
            track.style.transition = 'none';
            track.style.transform = currentPage === 0
                ? 'translate3d(0, 0, 0)'
                : `translate3d(calc(-${currentPage} * (100% + 24px)), 0, 0)`;
            container.appendChild(track);

            let activeSlide = null;
            for (let pageIdx = 0; pageIdx < totalPages; pageIdx++) {
                const isActivePage = pageIdx === currentPage;
                const slide = document.createElement('div');
                slide.className = 'menu-page-slide menu-columns-container' + (isActivePage ? '' : ' is-collapsed-page');
                slide.dataset.pageIndex = String(pageIdx);
                slide.setAttribute('aria-hidden', isActivePage ? 'false' : 'true');
                slide.inert = !isActivePage;
                track.appendChild(slide);

                if (isActivePage) {
                    activeSlide = slide;
                }

                const pageItems = visibleCards.slice(pageIdx * pageSize, (pageIdx + 1) * pageSize);
                buildMenuColumns(slide, pageItems, numCols);
            }

            void track.offsetWidth;
            track.style.transition = '';

            syncOpenMenuCard(container, openCardId, activeSlide);
            window.updateMenuCarouselControls(currentPage, totalPages);
            bindMenuViewportSwipe();
            return;
        }

        // Rebuild independent vertical flex columns (/menu full catalog)
        container.innerHTML = '';
        container.dataset.renderedCols = String(numCols);
        buildMenuColumns(container, visibleCards, numCols);
        syncOpenMenuCard(container, openCardId);
    };

    window.openMenuCard = function(cardEl) {
        if (!cardEl) return;

        // 1. Close any currently open card first (only 1 open at a time)
        const currentlyOpen = document.querySelector('.menu-card.is-open');
        if (currentlyOpen && currentlyOpen !== cardEl) {
            window.closeMenuCard(currentlyOpen);
        }

        // 2. Open target card
        cardEl.classList.add('is-open');
        const btn = cardEl.querySelector('.menu-card-header-btn');
        if (btn) btn.setAttribute('aria-expanded', 'true');

        const drawer = cardEl.querySelector('.menu-card-drawer');
        if (drawer) {
            drawer.style.height = drawer.scrollHeight + 'px';
        }

        // 3. Smooth scroll into view if bottom of open card goes below screen
        setTimeout(() => {
            const rect = cardEl.getBoundingClientRect();
            if (rect.bottom > window.innerHeight) {
                cardEl.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            }
        }, 180);
    };

    window.closeMenuCard = function(cardEl) {
        if (!cardEl) return;
        cardEl.classList.remove('is-open');
        const btn = cardEl.querySelector('.menu-card-header-btn');
        if (btn) btn.setAttribute('aria-expanded', 'false');

        const drawer = cardEl.querySelector('.menu-card-drawer');
        if (drawer) {
            drawer.style.height = '0px';
            setTimeout(() => {
                if (!cardEl.classList.contains('is-open')) {
                    drawer.style.height = '';
                }
            }, 400);
        }
    };

    window.toggleMenuCard = function(cardEl) {
        if (!cardEl) return;
        if (cardEl.classList.contains('is-open')) {
            window.closeMenuCard(cardEl);
        } else {
            window.openMenuCard(cardEl);
        }
    };

    // Close open card when clicking outside
    document.addEventListener('click', function(e) {
        const openCard = document.querySelector('.menu-card.is-open');
        if (!openCard) return;
        if (!openCard.contains(e.target)) {
            window.closeMenuCard(openCard);
        }
    });

    // Close open card when pressing Escape and return focus (unless photo lightbox is currently open)
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' || e.key === 'Esc') {
            const lightbox = document.getElementById('lightbox-modal');
            if (lightbox && !lightbox.classList.contains('pointer-events-none')) {
                return;
            }
            const openCard = document.querySelector('.menu-card.is-open');
            if (openCard) {
                window.closeMenuCard(openCard);
                const btn = openCard.querySelector('.menu-card-header-btn');
                if (btn) btn.focus();
            }
        }
    });

    // Responsive redistribution on breakpoint change
    let lastMenuBreakpointCols = window.getMenuBreakpointColumns();
    window.addEventListener('resize', function() {
        const newCols = window.getMenuBreakpointColumns();
        if (newCols !== lastMenuBreakpointCols) {
            lastMenuBreakpointCols = newCols;
            if (document.getElementById('catalog-columns-container')) {
                window.distributeMenuCards('catalog-cards-pool', 'catalog-columns-container');
            }
            if (document.getElementById('recommendations-columns-container')) {
                const activeCat = window.activeRecommendationCategory || 'all';
                window.distributeMenuCards('recommendations-cards-pool', 'recommendations-columns-container', activeCat);
            }
        }
    });

    // ============================================
    // MENU CARD ORDER SUBMISSION (Add to Cart button with 1.5s visual feedback)
    // ============================================
    window.submitMenuCardOrder = function(cardOrSlotEl, name, priceFormatted) {
        if (!cardOrSlotEl) return;
        const cardEl = cardOrSlotEl.closest('.menu-card') || cardOrSlotEl;
        const wrapperEl = cardEl.closest('.menu-card-wrapper') || cardEl;
        const itemId = cardEl.dataset.id || wrapperEl.dataset.id || name.toLowerCase().replace(/[^a-z0-9]/g, '-');
        
        let numericPrice = 0;
        if (cardEl.dataset.price) {
            numericPrice = parseInt(cardEl.dataset.price, 10);
        } else if (wrapperEl.dataset.price) {
            numericPrice = parseInt(wrapperEl.dataset.price, 10);
        } else if (priceFormatted) {
            numericPrice = parseInt(String(priceFormatted).replace(/[^0-9]/g, ''), 10) || 0;
        }

        const checkedRadios = cardEl.querySelectorAll('input[type="radio"]:checked');
        const options = [];
        checkedRadios.forEach(r => {
            if (r.value) options.push(r.value);
        });

        const imgEl = cardEl.querySelector('img');
        const imgSrc = imgEl ? imgEl.src : '';
        const rawStock = cardEl.dataset.stock ?? wrapperEl.dataset.stock;
        const itemStock = rawStock !== undefined && rawStock !== '' ? parseInt(rawStock, 10) : null;

        const added = window.addToCart(itemId, name, numericPrice, options, imgSrc, itemStock) !== false;
        if (!added) {
            return;
        }

        // Visual feedback on button (Exact match to video Scene 3: "Masuk Keranjang!" for 1.5s)
        const btn = cardEl.querySelector('.btn-add-cart');
        if (btn && !btn.classList.contains('is-added')) {
            const originalHtml = btn.innerHTML;
            btn.innerHTML = `<span class="material-symbols-outlined text-sm">check</span><span>Masuk Keranjang!</span>`;
            btn.classList.add('is-added');

            setTimeout(() => {
                btn.innerHTML = originalHtml;
                btn.classList.remove('is-added');
            }, 1500);
        }
        // Notice: Card stays open after adding to cart, as requested
    };
    window.submitPopularDishOrder = window.submitMenuCardOrder;
    window.toggleSlotTouch = function(slotEl) {
        const card = slotEl?.querySelector('.menu-card') || slotEl;
        window.toggleMenuCard(card);
    };

    // ============================================
    // RENDER CART DRAWER ITEMS & TOTALS
    // ============================================
    window.renderCartDrawer = function() {
        const itemsContainer = document.getElementById('cart-items-list');
        const emptyState = document.getElementById('cart-empty-state');
        const headerCount = document.getElementById('cart-header-count');
        const subtotalEl = document.getElementById('cart-subtotal');
        const finalTotalEl = document.getElementById('cart-final-total');
        const floatingBtn = document.getElementById('floating-cart-btn');
        const floatingBadge = document.getElementById('floating-cart-badge');
        const floatingTotal = document.getElementById('floating-cart-total');
        const navBadge = document.getElementById('nav-cart-badge');
        const mobileNavBadge = document.getElementById('mobile-nav-cart-badge');
        const drawerBadge = document.getElementById('drawer-cart-badge');

        const keys = Object.keys(window.nucomuCart);
        let subtotal = 0;
        let totalQty = 0;

        const resetEmptyDrawerUi = () => {
            if (emptyState) emptyState.classList.remove('hidden');
            if (itemsContainer) itemsContainer.innerHTML = '';
            if (headerCount) headerCount.innerText = '0';
            if (subtotalEl) subtotalEl.innerText = 'Rp 0';
            if (finalTotalEl) finalTotalEl.innerText = 'Rp 0';

            if (floatingBtn) {
                floatingBtn.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
                floatingBtn.classList.remove('opacity-100', 'pointer-events-auto', 'translate-y-0');
            }
            if (floatingBadge) floatingBadge.innerText = '0';
            if (floatingTotal) floatingTotal.innerText = 'Rp 0';
            if (navBadge) {
                navBadge.innerText = '0';
                navBadge.classList.add('hidden');
            }
            if (mobileNavBadge) {
                mobileNavBadge.innerText = '0';
                mobileNavBadge.classList.add('hidden');
            }
            if (drawerBadge) drawerBadge.innerText = '0';
        };

        if (keys.length === 0) {
            resetEmptyDrawerUi();
            return;
        }

        if (emptyState) emptyState.classList.add('hidden');

        let html = '';
        let adjustedNotice = '';
        let cartMutated = false;

        // Clamp stale localStorage quantities against current stock limits
        keys.forEach(key => {
            const item = window.nucomuCart[key];
            if (!item) return;
            const maxStock = resolveMenuStock(item.id, item.stock);
            if (maxStock === null) return;
            item.stock = maxStock;
            if (maxStock <= 0) {
                adjustedNotice = `Menu ${item.name} dihapus dari keranjang karena stok sedang habis.`;
                delete window.nucomuCart[key];
                cartMutated = true;
                return;
            }
            const totalForMenu = getTotalQtyForMenu(item.id);
            if (totalForMenu > maxStock) {
                const excess = totalForMenu - maxStock;
                item.qty = Math.max(0, item.qty - excess);
                if (item.qty <= 0) {
                    delete window.nucomuCart[key];
                }
                adjustedNotice = `Jumlah ${item.name} disesuaikan menjadi ${maxStock} sesuai sisa stok tersedia.`;
                cartMutated = true;
            }
        });

        if (cartMutated) {
            try {
                localStorage.setItem('nucomu_cart', JSON.stringify(window.nucomuCart));
            } catch (e) {}
            if (adjustedNotice) {
                window.showStockNotification(adjustedNotice, 'warning');
            }
        }

        const activeKeys = Object.keys(window.nucomuCart);
        if (activeKeys.length === 0) {
            resetEmptyDrawerUi();
            return;
        }

        activeKeys.forEach(key => {
            const item = window.nucomuCart[key];
            const lineTotal = item.price * item.qty;
            subtotal += lineTotal;
            totalQty += item.qty;

            const maxStock = resolveMenuStock(item.id, item.stock);
            const totalForMenu = getTotalQtyForMenu(item.id);
            const atMaxStock = maxStock !== null && totalForMenu >= maxStock;
            const isLowStock = maxStock !== null && maxStock > 0 && maxStock <= 5;

            let stockBadgeHtml = '';
            if (atMaxStock) {
                stockBadgeHtml = `<p class="text-[10px] font-semibold text-amber-700 dark:text-amber-400 mt-1">Stok tinggal ${maxStock} (maks. di keranjang)</p>`;
            } else if (isLowStock) {
                stockBadgeHtml = `<p class="text-[10px] font-semibold text-amber-700 dark:text-amber-400 mt-1">Stok tinggal ${maxStock}</p>`;
            }

            // Render option chips
            let chipsHtml = '';
            if (item.options && item.options.length > 0) {
                chipsHtml = '<div class="flex flex-wrap gap-1 mt-1">';
                item.options.forEach(opt => {
                    chipsHtml += `<span class="inline-block px-2 py-0.5 rounded-full bg-[var(--badge-bg)] text-[var(--text-muted)] text-[10px] font-medium leading-none">${escapeCartHtml(opt)}</span>`;
                });
                chipsHtml += '</div>';
            }

            const plusBtnClasses = atMaxStock
                ? 'w-6 h-6 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] text-[var(--text-muted)] opacity-55 text-xs flex items-center justify-center font-bold transition-all cursor-not-allowed'
                : 'w-6 h-6 rounded-full bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs flex items-center justify-center font-bold transition-all cursor-pointer';
            const plusBtnAriaDisabled = atMaxStock ? ' aria-disabled="true"' : '';
            const plusBtnLabel = atMaxStock
                ? `Batas stok ${escapeCartHtml(item.name)} (${maxStock}) tercapai`
                : `Tambah jumlah ${escapeCartHtml(item.name)}`;

            html += `
            <div class="flex items-center gap-3 p-3 rounded-2xl bg-[var(--surface)] border border-[var(--border)] transition-all">
                <img src="${item.image || 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&q=80&w=200'}" 
                     alt="${escapeCartHtml(item.name)}" 
                     class="w-12 h-12 rounded-xl object-cover shrink-0 border border-[var(--border)] shadow-xs">
                
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-[var(--text)] leading-tight truncate">
                        ${item.qty}× ${escapeCartHtml(item.name)}
                    </p>
                    ${chipsHtml}
                    ${stockBadgeHtml}
                    <p class="text-[11px] font-bold text-[var(--text-muted)] font-editorial-num mt-1">
                        Rp ${lineTotal.toLocaleString('id-ID')}
                    </p>
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button" 
                            onclick="updateDrawerQty('${key}', -1)" 
                            class="w-6 h-6 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] hover:border-[var(--border-strong)] text-[var(--text)] text-xs flex items-center justify-center font-bold transition-all cursor-pointer" 
                            aria-label="Kurangi jumlah ${escapeCartHtml(item.name)}">−</button>
                    <span class="text-xs font-bold text-[var(--text)] w-4 text-center font-mono">${item.qty}</span>
                    <button type="button" 
                            onclick="updateDrawerQty('${key}', 1)" 
                            class="${plusBtnClasses}"${plusBtnAriaDisabled}
                            aria-label="${plusBtnLabel}">+</button>
                    <button type="button" 
                            onclick="removeDrawerCartItem('${key}')" 
                            class="w-6 h-6 rounded-full text-[var(--text-faint)] hover:text-[var(--error-text)] flex items-center justify-center ml-1 text-xs transition-colors cursor-pointer" 
                            title="Hapus menu" 
                            aria-label="Hapus ${escapeCartHtml(item.name)}">
                        <span class="material-symbols-outlined text-sm">delete</span>
                    </button>
                </div>
            </div>`;
        });

        if (itemsContainer) itemsContainer.innerHTML = html;
        if (headerCount) headerCount.innerText = totalQty;
        if (subtotalEl) subtotalEl.innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
        if (finalTotalEl) finalTotalEl.innerText = 'Rp ' + subtotal.toLocaleString('id-ID');

        // Show floating capsule when totalQty > 0
        if (floatingBtn) {
            floatingBtn.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
            floatingBtn.classList.add('opacity-100', 'pointer-events-auto', 'translate-y-0');
        }
        if (floatingBadge) floatingBadge.innerText = totalQty;
        if (floatingTotal) floatingTotal.innerText = 'Rp ' + subtotal.toLocaleString('id-ID');

        if (navBadge) {
            navBadge.innerText = totalQty;
            navBadge.classList.remove('hidden');
        }
        if (mobileNavBadge) {
            mobileNavBadge.innerText = totalQty;
            mobileNavBadge.classList.remove('hidden');
        }
        if (drawerBadge) drawerBadge.innerText = totalQty;
    };
    window.renderModalCart = window.renderCartDrawer;

    // ============================================
    // DRAWER VIEWS SWITCHER (Items <-> Checkout <-> Success)
    // ============================================
    window.switchCartView = function(viewName) {
        const viewItems = document.getElementById('cart-view-items');
        const viewCheckout = document.getElementById('cart-view-checkout');
        const viewSuccess = document.getElementById('cart-view-success');

        const headItems = document.getElementById('cart-header-items');
        const headCheckout = document.getElementById('cart-header-checkout');
        const headSuccess = document.getElementById('cart-header-success');

        const toggleFlexSection = (el, show) => {
            if (!el) return;
            el.classList.toggle('hidden', !show);
            el.classList.toggle('flex', show);
        };

        toggleFlexSection(viewItems, viewName === 'items');
        toggleFlexSection(viewCheckout, viewName === 'checkout');
        toggleFlexSection(viewSuccess, viewName === 'success');

        toggleFlexSection(headItems, viewName === 'items');
        toggleFlexSection(headCheckout, viewName === 'checkout');
        toggleFlexSection(headSuccess, viewName === 'success');
    };

    window.selectDrawerBarcodeType = function(type) {
        const normalized = type === 'barcode' ? 'barcode' : 'qr';
        window.currentDrawerBarcodeType = normalized;
        const qrBtn = document.getElementById('drawer-barcode-opt-qr');
        const barBtn = document.getElementById('drawer-barcode-opt-barcode');

        if (qrBtn) {
            qrBtn.className = normalized === 'qr'
                ? 'p-2.5 rounded-xl border-2 border-[var(--accent-solid)] bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-left transition-all cursor-pointer flex items-center gap-2'
                : 'p-2.5 rounded-xl border-2 border-[var(--field-border)] bg-[var(--field-bg)] text-[var(--text)] hover:border-[var(--field-focus)] text-left transition-all cursor-pointer flex items-center gap-2';
        }
        if (barBtn) {
            barBtn.className = normalized === 'barcode'
                ? 'p-2.5 rounded-xl border-2 border-[var(--accent-solid)] bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-left transition-all cursor-pointer flex items-center gap-2'
                : 'p-2.5 rounded-xl border-2 border-[var(--field-border)] bg-[var(--field-bg)] text-[var(--text)] hover:border-[var(--field-focus)] text-left transition-all cursor-pointer flex items-center gap-2';
        }
    };

    window.switchDrawerBarcodeMode = function(mode) {
        const normalized = mode === 'barcode' ? 'barcode' : 'qr';
        const qrPanel = document.getElementById('drawer-qr-mode-panel');
        const barPanel = document.getElementById('drawer-barcode-mode-panel');
        const tabQr = document.getElementById('drawer-success-tab-qr');
        const tabBar = document.getElementById('drawer-success-tab-barcode');
        const labelEl = document.getElementById('success-qr-label');
        const subtextEl = document.getElementById('success-subtext');
        const slipLink = document.getElementById('success-slip-link');

        if (qrPanel) qrPanel.classList.toggle('hidden', normalized !== 'qr');
        if (barPanel) barPanel.classList.toggle('hidden', normalized !== 'barcode');

        if (tabQr) {
            tabQr.className = normalized === 'qr'
                ? 'py-1.5 px-2.5 rounded-lg text-[11px] font-bold transition-all cursor-pointer flex items-center justify-center gap-1.5 bg-neutral-900 text-white shadow-2xs'
                : 'py-1.5 px-2.5 rounded-lg text-[11px] font-bold transition-all cursor-pointer flex items-center justify-center gap-1.5 text-neutral-600 hover:text-neutral-900';
        }
        if (tabBar) {
            tabBar.className = normalized === 'barcode'
                ? 'py-1.5 px-2.5 rounded-lg text-[11px] font-bold transition-all cursor-pointer flex items-center justify-center gap-1.5 bg-neutral-900 text-white shadow-2xs'
                : 'py-1.5 px-2.5 rounded-lg text-[11px] font-bold transition-all cursor-pointer flex items-center justify-center gap-1.5 text-neutral-600 hover:text-neutral-900';
        }

        if (normalized === 'barcode') {
            if (window.NucomuBarcode && window.lastSuccessOrderCode) {
                window.NucomuBarcode.renderCode128Svg('#drawer-linear-barcode-target', window.lastSuccessOrderCode, {
                    barHeight: 62,
                    moduleWidth: 2,
                    fontSize: 13,
                });
            }
            if (labelEl) labelEl.innerText = 'SCAN DENGAN ALAT BARCODE KASIR';
            if (subtextEl) subtextEl.innerText = 'Scan barcode garis ini pakai alat scanner kasir agar kode otomatis masuk pencarian.';
        } else {
            if (window.lastSuccessOrderCode) {
                generateDrawerQrCode(window.lastSuccessOrderCode, window.lastSuccessSlipUrl);
            }
            if (labelEl) labelEl.innerText = 'SCAN QR DI KASIR';
            if (subtextEl) subtextEl.innerText = 'Tunjukkan QR code ini ke kasir untuk proses pembayaran.';
        }

        if (slipLink && window.lastSuccessSlipUrl) {
            try {
                const u = new URL(window.lastSuccessSlipUrl, window.location.origin);
                u.searchParams.set('barcode_mode', normalized);
                slipLink.href = u.toString();
            } catch (e) {}
        }
    };

    window.selectDrawerPaymentMethod = function(payMethod) {
        const input = document.getElementById('drawer-payment-method');
        if (input) input.value = payMethod;
        document.querySelectorAll('.drawer-pay-btn').forEach(btn => {
            const m = btn.getAttribute('data-drawer-pay');
            btn.className = m === payMethod
                ? 'drawer-pay-btn py-2.5 px-2 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-[var(--accent-solid)] text-[var(--accent-solid-text)] border-[var(--accent-solid)]'
                : 'drawer-pay-btn py-2.5 px-2 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-[var(--field-bg)] text-[var(--text-muted)] border-[var(--field-border)] hover:text-[var(--text)]';
        });
    };

    const isDineInActive = @json($orderModeDineIn);
    const isZendoActive = @json($orderModeZendo);

    window.selectDrawerMethod = function(method) {
        if (method === 'kasir' && !isDineInActive) {
            alert('Layanan pemesanan makan di kafe / pesan di tempat sedang dinonaktifkan sementara oleh kafe.');
            return;
        }
        if (method === 'zendo' && !isZendoActive) {
            alert('Layanan pemesanan via Kurir Zendo sedang dinonaktifkan sementara oleh kafe.');
            return;
        }
        window.currentDrawerMethod = method;
        const cardKasir = document.getElementById('method-card-kasir');
        const cardZendo = document.getElementById('method-card-zendo');
        const fieldTable = document.getElementById('drawer-field-table');
        const fieldPayment = document.getElementById('drawer-field-payment');
        const fieldAddress = document.getElementById('drawer-field-address');
        const submitText = document.getElementById('drawer-submit-text');

        const dotKasir = cardKasir ? cardKasir.querySelector('.method-dot') : null;
        const dotZendo = cardZendo ? cardZendo.querySelector('.method-dot') : null;
        const iconKasir = cardKasir ? cardKasir.querySelector('.material-symbols-outlined') : null;
        const iconZendo = cardZendo ? cardZendo.querySelector('.material-symbols-outlined') : null;

        if (method === 'kasir') {
            if (cardKasir) {
                cardKasir.classList.add('border-[var(--accent-solid)]');
                cardKasir.classList.remove('border-[var(--border)]');
            }
            if (cardZendo) {
                cardZendo.classList.remove('border-[var(--accent-solid)]');
                cardZendo.classList.add('border-[var(--border)]');
            }
            if (dotKasir) { dotKasir.className = 'method-dot w-2.5 h-2.5 rounded-full bg-[var(--accent-solid)]'; }
            if (dotZendo) { dotZendo.className = 'method-dot w-2.5 h-2.5 rounded-full bg-[var(--border-strong)]'; }
            if (iconKasir) { iconKasir.className = 'material-symbols-outlined text-[var(--text)] text-xl'; }
            if (iconZendo) { iconZendo.className = 'material-symbols-outlined text-[var(--text-muted)] text-xl'; }

            if (fieldTable) fieldTable.classList.remove('hidden');
            if (fieldPayment) fieldPayment.classList.remove('hidden');
            if (fieldAddress) fieldAddress.classList.add('hidden');
            if (submitText) submitText.innerText = 'Konfirmasi Pesanan (Kasir)';
        } else {
            if (cardZendo) {
                cardZendo.classList.add('border-[var(--accent-solid)]');
                cardZendo.classList.remove('border-[var(--border)]');
            }
            if (cardKasir) {
                cardKasir.classList.remove('border-[var(--accent-solid)]');
                cardKasir.classList.add('border-[var(--border)]');
            }
            if (dotZendo) { dotZendo.className = 'method-dot w-2.5 h-2.5 rounded-full bg-[var(--accent-solid)]'; }
            if (dotKasir) { dotKasir.className = 'method-dot w-2.5 h-2.5 rounded-full bg-[var(--border-strong)]'; }
            if (iconZendo) { iconZendo.className = 'material-symbols-outlined text-[var(--text)] text-xl'; }
            if (iconKasir) { iconKasir.className = 'material-symbols-outlined text-[var(--text-muted)] text-xl'; }

            if (fieldTable) fieldTable.classList.add('hidden');
            if (fieldPayment) fieldPayment.classList.add('hidden');
            if (fieldAddress) fieldAddress.classList.remove('hidden');
            if (submitText) submitText.innerText = 'Konfirmasi Pesanan (Kurir Zendo)';
        }
    };
    window.setModalProcessMethod = window.selectDrawerMethod;

    // ============================================
    // CHECKOUT FORM SUBMISSION
    // ============================================
    window.submitDrawerCheckout = async function(e) {
        e.preventDefault();

        const nameInput = document.getElementById('drawer-customer-name');
        const phoneInput = document.getElementById('drawer-customer-phone');
        const tableInput = document.getElementById('drawer-customer-table');
        const addressInput = document.getElementById('drawer-customer-address');
        const notesInput = document.getElementById('drawer-order-notes');
        const errorEl = document.getElementById('drawer-checkout-error');
        const submitBtn = document.getElementById('drawer-submit-btn');
        const submitSpinner = document.getElementById('drawer-submit-spinner');
        const submitText = document.getElementById('drawer-submit-text');

        if (errorEl) errorEl.classList.add('hidden');

        const customerName = (nameInput ? nameInput.value : '').trim();
        const customerPhone = (phoneInput ? phoneInput.value : '').trim();
        const isZendo = window.currentDrawerMethod === 'zendo';
        const address = (addressInput ? addressInput.value : '').trim();
        const tableNumber = (tableInput ? tableInput.value : '').trim();
        const notes = (notesInput ? notesInput.value : '').trim();

        if (!isZendo && !isDineInActive) {
            if (errorEl) {
                errorEl.innerText = 'Layanan pemesanan makan di kafe / pesan di tempat sedang dinonaktifkan sementara oleh kafe.';
                errorEl.classList.remove('hidden');
            }
            return;
        }

        if (isZendo && !isZendoActive) {
            if (errorEl) {
                errorEl.innerText = 'Layanan pemesanan via Kurir Zendo sedang dinonaktifkan sementara oleh kafe.';
                errorEl.classList.remove('hidden');
            }
            return;
        }

        if (!customerName || !customerPhone) {
            if (errorEl) {
                errorEl.innerText = 'Mohon lengkapi Nama Pemesan dan Nomor WhatsApp.';
                errorEl.classList.remove('hidden');
            }
            return;
        }

        if (isZendo && !address) {
            if (errorEl) {
                errorEl.innerText = 'Mohon masukkan alamat lengkap pengantaran Zendo.';
                errorEl.classList.remove('hidden');
            }
            return;
        }

        const items = Object.values(window.nucomuCart);
        if (items.length === 0) {
            if (errorEl) {
                errorEl.innerText = 'Keranjang Anda masih kosong.';
                errorEl.classList.remove('hidden');
            }
            return;
        }

        // Format items for payload with complete keys matching server validation
        const payloadItems = items.map(it => {
            const qty = parseInt(it.qty, 10) || 1;
            const price = parseInt(it.price, 10) || 0;
            return {
                id: it.id,
                menu_id: it.id,
                name: it.name,
                menu_name: it.name,
                qty: qty,
                price: price,
                unit_price: price,
                line_total: price * qty,
                options: it.options || [],
                notes: it.optionsStr || ''
            };
        });

        let subtotal = 0;
        payloadItems.forEach(it => subtotal += it.line_total);

        const selectedPayMethod = isZendo
            ? 'cash'
            : (document.getElementById('drawer-payment-method')?.value || 'cash');

        const payload = {
            process_method: isZendo ? 'zendo' : 'kasir',
            barcode_type: isZendo ? null : window.currentDrawerBarcodeType,
            customer_name: customerName,
            customer_phone: customerPhone,
            table_no: tableNumber,
            table_number: tableNumber,
            dine_type: tableNumber ? 'dine_in' : 'take_away',
            delivery_address: address,
            notes: notes,
            payment_method: selectedPayMethod,
            items: payloadItems,
            total: subtotal,
            subtotal: subtotal,
            grand_total: subtotal
        };

        // UI loading state
        if (submitBtn) submitBtn.disabled = true;
        if (submitSpinner) submitSpinner.classList.remove('hidden');
        if (submitText) submitText.innerText = 'Memproses Pesanan...';

        try {
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.content : '{{ csrf_token() }}';

            // Resolve endpoints dynamically so it works seamlessly on root domain or subdirectory (Laragon /umkm/public)
            const primaryEndpoint = '{{ route("api.transactions.process", [], false) }}';
            const fallbackEndpoint = '{{ route("nucomu.order.store", [], false) }}';

            let res;
            try {
                res = await fetch(primaryEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });
            } catch (fetchErr) {
                console.warn('Primary endpoint network error, falling back to /pesan:', fetchErr);
            }

            // Fallback to /pesan if primary endpoint returned 404 or failed
            if (!res || res.status === 404) {
                res = await fetch(fallbackEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });
            }

            const data = await res.json();

            if (!res.ok || !data.success) {
                if ((data.code === 'INSUFFICIENT_STOCK' || data.code === 'OUT_OF_STOCK') && data.menu_id !== undefined && data.available_stock !== undefined) {
                    const updatedStock = Math.max(0, parseInt(data.available_stock, 10) || 0);
                    window.nucomuMenuStocks[String(data.menu_id)] = updatedStock;
                    Object.values(window.nucomuCart || {}).forEach(it => {
                        if (it && String(it.id) === String(data.menu_id)) {
                            it.stock = updatedStock;
                        }
                    });
                    renderCartDrawer();
                }
                throw new Error(data.message || 'Gagal memproses pesanan.');
            }

            // Clear Cart
            window.nucomuCart = {};
            try { localStorage.removeItem('nucomu_cart'); } catch (err) {}
            renderCartDrawer();

            // Populate Success View
            const codeEl = document.getElementById('success-order-code');
            const nameEl = document.getElementById('success-customer-name');
            const typeEl = document.getElementById('success-order-type');
            const totalEl = document.getElementById('success-total-amount');
            const slipLink = document.getElementById('success-slip-link');
            const waLink = document.getElementById('success-wa-link');
            const subtextEl = document.getElementById('success-subtext');
            const qrContainer = document.getElementById('drawer-qr-container');
            const zendoBadge = document.getElementById('drawer-zendo-partner-badge');

            const resolvedOrderCode = data.order_code || 'NCM-ORDER';
            window.lastSuccessOrderCode = resolvedOrderCode;
            window.lastSuccessSlipUrl = data.slip_url || '';

            if (codeEl) codeEl.innerText = resolvedOrderCode;
            if (nameEl) nameEl.innerText = customerName;
            if (typeEl) typeEl.innerText = isZendo ? 'Kurir Zendo' : (tableNumber ? `Kasir (Meja ${tableNumber})` : 'Kasir (Take Away)');
            if (totalEl) totalEl.innerText = 'Rp ' + (data.grand_total || subtotal).toLocaleString('id-ID');

            if (isZendo) {
                if (subtextEl) {
                    subtextEl.innerText = data.courier_name 
                        ? `Pesanan Anda akan diantar oleh ${data.courier_name}. Klik tombol di bawah untuk konfirmasi WhatsApp (tanpa barcode).`
                        : 'Pesanan Kurir Zendo berhasil dibuat. Silakan kirim ke WhatsApp kurir (tanpa barcode).';
                }
                if (qrContainer) qrContainer.classList.add('hidden');
                if (zendoBadge) zendoBadge.classList.remove('hidden');
                if (slipLink) slipLink.classList.add('hidden');
                if (waLink && data.whatsapp_url) {
                    waLink.href = data.whatsapp_url;
                    waLink.classList.remove('hidden');
                }
            } else {
                if (zendoBadge) zendoBadge.classList.add('hidden');
                if (qrContainer) qrContainer.classList.remove('hidden');
                if (waLink) waLink.classList.add('hidden');
                if (slipLink) {
                    if (data.slip_url) {
                        slipLink.href = data.slip_url;
                        slipLink.classList.remove('hidden');
                    } else {
                        slipLink.classList.add('hidden');
                    }
                }
                const initialMode = data.barcode_type === 'barcode' ? 'barcode' : (window.currentDrawerBarcodeType || 'qr');
                switchDrawerBarcodeMode(initialMode);
            }

            // Switch to success view
            switchCartView('success');

        } catch (err) {
            if (errorEl) {
                const msg = err.message || 'Terjadi kesalahan sistem saat memproses pesanan.';
                const notFoundMatch = msg.match(/Menu '(.*?)' tidak ditemukan/i);
                if (notFoundMatch && notFoundMatch[1]) {
                    const missingName = notFoundMatch[1].trim();
                    errorEl.innerHTML = '';
                    const p = document.createElement('p');
                    p.innerText = msg;
                    errorEl.appendChild(p);

                    const actionRow = document.createElement('div');
                    actionRow.className = 'mt-2 pt-2 border-t border-[var(--error-border)]/50 flex flex-wrap gap-2';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-600 text-white hover:bg-red-700 active:scale-95 transition-all shadow-sm';
                    removeBtn.innerHTML = `<span>Hapus "${missingName}" dari Keranjang</span>`;
                    removeBtn.onclick = function() {
                        const lower = missingName.toLowerCase();
                        Object.keys(window.nucomuCart || {}).forEach(k => {
                            const itm = window.nucomuCart[k];
                            if (itm && itm.name && itm.name.toLowerCase().trim() === lower) {
                                delete window.nucomuCart[k];
                            }
                        });
                        try { localStorage.setItem('nucomu_cart', JSON.stringify(window.nucomuCart)); } catch (e) {}
                        renderCartDrawer();
                        errorEl.classList.add('hidden');
                        switchCartView('cart');
                    };
                    actionRow.appendChild(removeBtn);
                    errorEl.appendChild(actionRow);
                } else {
                    errorEl.innerText = msg;
                }
                errorEl.classList.remove('hidden');
            }
        } finally {
            if (submitBtn) submitBtn.disabled = false;
            if (submitSpinner) submitSpinner.classList.add('hidden');
            if (submitText) submitText.innerText = isZendo ? 'Konfirmasi Pesanan (Kurir Zendo)' : 'Konfirmasi Pesanan (Kasir)';
        }
    };

    function generateDrawerQrCode(orderCode, slipUrl) {
        const target = document.getElementById('drawer-qrcode-target');
        const fallback = document.getElementById('drawer-qr-fallback');
        if (!target) return;

        target.innerHTML = '';
        const qrContent = slipUrl || orderCode;

        if (typeof QRCode !== 'undefined') {
            try {
                new QRCode(target, {
                    text: qrContent,
                    width: 150,
                    height: 150,
                    colorDark: '#191919',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.M
                });
                return;
            } catch (e) {}
        }

        if (fallback) {
            fallback.src = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(qrContent)}&color=191919`;
            fallback.classList.remove('hidden');
        }
    }

    window.resetDrawerToCart = function() {
        switchCartView('items');
        closeCartDrawer();
    };

    // Initial render on page load
    document.addEventListener('DOMContentLoaded', () => {
        hydrateMenuStocksFromDom();
        renderCartDrawer();

        const toastCloseBtn = document.getElementById('nucomu-stock-toast-close');
        if (toastCloseBtn) {
            toastCloseBtn.addEventListener('click', () => {
                hideStockToast(true);
            });
        }
    });
</script>
