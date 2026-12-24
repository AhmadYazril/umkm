@php
    $navBrand = $brand ?? (class_exists(\App\Http\Controllers\NucomuController::class) ? \App\Http\Controllers\NucomuController::resolveBrandSettings() : config('nucomu.brand', []));
    $navContact = $contact ?? (class_exists(\App\Http\Controllers\NucomuController::class) ? \App\Http\Controllers\NucomuController::getContactSettings() : []);
    $navLogoUrl = !empty($navBrand['has_custom_logo']) ? $navBrand['logo_url'] : asset('images/nucomu/nucomu_logo_brand.png');
    $navBrandName = $navBrand['name'] ?? config('nucomu.brand.name', 'Nucomu Cafe');
    $navTxSettings = $txSettings ?? (class_exists(\App\Http\Controllers\NucomuController::class) ? (new \App\Http\Controllers\NucomuController())->getTransactionSettings() : []);
    $isAnyOrderModeActive = (bool) ($navTxSettings['is_any_mode_active'] ?? true);
    $isDarkTheme = ($siteTheme ?? \App\Models\Setting::getSiteTheme()) === 'dark';
    $isHomeWithHero = request()->routeIs('home') || request()->is('/');
    $hasHeroBanners = isset($activeBanners) && $activeBanners->count() > 0;
    $firstHeroBannerMode = $hasHeroBanners ? ($activeBanners->first()->layout_mode ?: 'poster') : null;
    $isInitialHeroDark = $isHomeWithHero && (!$hasHeroBanners || $firstHeroBannerMode === 'overlay' || $isDarkTheme);
    $initialHeroNavbarBg = !$isHomeWithHero
        ? ($isDarkTheme ? '#0C0C0C' : '#FFFFFF')
        : ($hasHeroBanners ? ($firstHeroBannerMode === 'overlay' ? '#191919' : ($isDarkTheme ? '#0C0C0C' : '#F9F9F9')) : '#140E0A');
    $initialNavbarThemeClass = $isHomeWithHero
        ? ($isInitialHeroDark ? 'navbar--over-hero navbar--flush-hero' : 'navbar--scrolled navbar--flush-hero')
        : ($isDarkTheme ? 'navbar--over-hero' : 'navbar--scrolled');
    $activeMobileDest = match (true) {
        request()->routeIs('menu', 'menu.*', 'cart', 'checkout', 'order.*', 'nucomu.order*') => 'menu',
        request()->routeIs('gallery', 'events') => 'galeri',
        request()->routeIs('services', 'contact', 'facilities', 'reservation') => 'info',
        default => in_array(request()->query('tab'), ['home', 'menu', 'galeri', 'info'], true)
            ? request()->query('tab')
            : 'home',
    };
@endphp
@if($isHomeWithHero)
<script>
    document.documentElement.style.setProperty('--hero-bg-color', @json($initialHeroNavbarBg));
</script>
@endif
<!-- Main Top Navbar (Monochrome Editorial Header + Mobile Smart Hide/Show) -->
<header id="main-navbar" class="fixed top-0 left-0 right-0 z-40 navbar-visible {{ $initialNavbarThemeClass }}">
    <div class="navbar-inner max-w-7xl lg:max-w-[1280px] mx-auto px-4 sm:px-8 lg:px-[48px] h-14 md:h-20 lg:h-[80px] flex items-center justify-between gap-4">
        
        <!-- Official Brand Logo & Wordmark (Far Left) -->
        <a href="{{ route('home') }}#home" class="inline-flex items-center min-h-[44px] py-1 space-x-3 lg:space-x-[12px] group shrink-0" aria-label="{{ $navBrandName }}">
            <img src="{{ $navLogoUrl }}" 
                 alt="{{ strtoupper($navBrandName) }}" 
                 id="navbar-brand-logo"
                 class="h-[22px] sm:h-7 md:h-8 lg:h-[32px] w-auto object-contain transition-transform duration-200 group-hover:scale-105">
        </a>

        <!-- Desktop Navigation Items (Theme-consistent Monochrome) -->
        <nav class="hidden md:flex items-center space-x-6 lg:space-x-[32px]">
            <a href="{{ route('home') }}#home" 
               class="desktop-nav-link nav-link active font-body text-sm lg:text-[16px] font-semibold transition-colors">
                Home
            </a>
            <a href="{{ route('home') }}#about" 
               class="desktop-nav-link nav-link font-body text-sm lg:text-[16px] font-semibold transition-colors">
                About
            </a>
            <a href="{{ route('home') }}#menu" 
               class="desktop-nav-link nav-link font-body text-sm lg:text-[16px] font-semibold transition-colors">
                Menu
            </a>
            <a href="{{ route('home') }}#gallery" 
               class="desktop-nav-link nav-link font-body text-sm lg:text-[16px] font-semibold transition-colors">
                Gallery
            </a>
            <a href="{{ route('home') }}#layanan" 
               class="desktop-nav-link nav-link font-body text-sm lg:text-[16px] font-semibold transition-colors">
                Layanan
            </a>
            <a href="{{ route('home') }}#contact" 
               class="desktop-nav-link nav-link font-body text-sm lg:text-[16px] font-semibold transition-colors">
                Contact
            </a>
            @if($isAnyOrderModeActive)
            <button type="button" 
                    onclick="openCartModal()" 
                    id="nav-cart-btn"
                    class="nav-cart-btn inline-flex items-center gap-2 lg:gap-[8px] px-4 lg:px-[16px] py-1.5 lg:py-[6px] rounded-full text-xs lg:text-[12px] font-bold transition-all cursor-pointer shadow-sm">
                <i class="fa-solid fa-bag-shopping text-[11px]"></i>
                <span>Keranjang</span>
                <span id="nav-cart-badge" class="px-1.5 lg:px-[6px] py-0.5 lg:py-[2px] rounded-full text-[10px] font-black leading-none">0</span>
            </button>
            @endif
        </nav>

        <!-- Mobile Quick Actions: Reservasi & Keranjang with clear labels (Only on < 768px) -->
        <div class="md:hidden flex items-center gap-2 shrink-0">
            <a href="{{ route('reservation') }}"
               id="mobile-nav-reservation-btn"
               class="min-h-[44px] px-2.5 inline-flex flex-col items-center justify-center gap-0.5 rounded-xl text-current hover:bg-black/5 dark:hover:bg-white/10 transition-all duration-150 active:scale-95"
               aria-label="Reservasi Meja"
               title="Reservasi">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span class="font-body text-[9.5px] font-semibold leading-none tracking-[0.02em]">Reservasi</span>
            </a>
            @if($isAnyOrderModeActive)
            <button type="button"
                    id="mobile-nav-cart-btn"
                    onclick="openCartModal()"
                    class="relative min-h-[44px] px-2.5 -mr-1.5 inline-flex flex-col items-center justify-center gap-0.5 rounded-xl text-current hover:bg-black/5 dark:hover:bg-white/10 transition-all duration-150 active:scale-95 cursor-pointer"
                    aria-label="Buka Keranjang Pesanan"
                    title="Keranjang">
                <span class="relative inline-flex items-center justify-center">
                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span id="mobile-nav-cart-badge" class="hidden absolute -top-1.5 -right-2 min-w-[15px] h-[15px] px-1 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-[9px] font-bold leading-none items-center justify-center tabular-nums">0</span>
                </span>
                <span class="font-body text-[9.5px] font-semibold leading-none tracking-[0.02em]">Keranjang</span>
            </button>
            @endif
        </div>

    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div id="mobile-drawer"
     role="dialog"
     aria-modal="true"
     aria-labelledby="mobile-drawer-title"
     aria-hidden="true"
     inert
     class="fixed inset-0 z-50 md:hidden">
    <!-- Click backdrop to close -->
    <div id="mobile-drawer-backdrop"
         class="absolute inset-0 bg-black/55 backdrop-blur-[2px]"
         onclick="closeMobileDrawer()"></div>

    <!-- Slide-in Drawer Panel (Monochrome Editorial) -->
    <div id="mobile-drawer-panel"
         class="mobile-drawer-panel absolute top-0 right-0 w-[82%] max-w-[320px] h-full bg-[var(--surface-solid)] text-[var(--text)] shadow-2xl flex flex-col justify-between transform translate-x-full border-l border-[var(--border)] overflow-y-auto">
        <div>
            <!-- Drawer Header -->
            <div class="flex items-center justify-between pb-4 border-b border-[var(--border)]">
                <div class="flex items-center gap-2.5">
                    <img src="{{ $navLogoUrl }}" 
                         alt="{{ strtoupper($navBrandName) }}" 
                         class="h-5 w-auto object-contain dark:brightness-0 dark:invert">
                    <span id="mobile-drawer-title" class="sr-only">Menu Navigasi {{ $navBrandName }}</span>
                </div>
                <button type="button"
                        id="mobile-drawer-close-btn"
                        onclick="closeMobileDrawer()"
                        class="w-11 h-11 -mr-1.5 rounded-full bg-[var(--badge-bg)] hover:bg-[var(--surface-hover)] text-[var(--text)] inline-flex items-center justify-center transition-colors active:scale-95"
                        aria-label="Tutup menu navigasi">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true">
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                    </svg>
                </button>
            </div>

            <!-- Drawer Navigation Links (4 Focused Destinations) -->
            <nav class="flex flex-col space-y-1.5 mt-5" aria-label="Navigasi Mobile">
                <a href="{{ route('home') }}#home"
                   data-mobile-tab-target="home"
                   data-drawer-sections="home,about"
                   @if($activeMobileDest === 'home') aria-current="location" @endif
                   class="mobile-nav-link {{ $activeMobileDest === 'home' ? 'is-active' : '' }} min-h-[48px] flex items-center justify-between px-4 py-3 rounded-xl text-[15px] font-medium transition-colors">
                    <span>Home</span>
                    <span class="mobile-nav-dot w-1.5 h-1.5 rounded-full bg-current opacity-0 transition-opacity" aria-hidden="true"></span>
                </a>
                <a href="{{ route('home', ['tab' => 'menu']) }}"
                   data-mobile-tab-target="menu"
                   data-drawer-sections="menu"
                   @if($activeMobileDest === 'menu') aria-current="location" @endif
                   class="mobile-nav-link {{ $activeMobileDest === 'menu' ? 'is-active' : '' }} min-h-[48px] flex items-center justify-between px-4 py-3 rounded-xl text-[15px] font-medium transition-colors">
                    <span>Menu</span>
                    <span class="mobile-nav-dot w-1.5 h-1.5 rounded-full bg-current opacity-0 transition-opacity" aria-hidden="true"></span>
                </a>
                <a href="{{ route('home', ['tab' => 'galeri']) }}"
                   data-mobile-tab-target="galeri"
                   data-drawer-sections="gallery,reviews"
                   @if($activeMobileDest === 'galeri') aria-current="location" @endif
                   class="mobile-nav-link {{ $activeMobileDest === 'galeri' ? 'is-active' : '' }} min-h-[48px] flex items-center justify-between px-4 py-3 rounded-xl text-[15px] font-medium transition-colors">
                    <span>Galeri &amp; Ulasan</span>
                    <span class="mobile-nav-dot w-1.5 h-1.5 rounded-full bg-current opacity-0 transition-opacity" aria-hidden="true"></span>
                </a>
                <a href="{{ route('home', ['tab' => 'info']) }}"
                   data-mobile-tab-target="info"
                   data-drawer-sections="layanan,contact"
                   @if($activeMobileDest === 'info') aria-current="location" @endif
                   class="mobile-nav-link {{ $activeMobileDest === 'info' ? 'is-active' : '' }} min-h-[48px] flex items-center justify-between px-4 py-3 rounded-xl text-[15px] font-medium transition-colors">
                    <span>Layanan &amp; Kontak</span>
                    <span class="mobile-nav-dot w-1.5 h-1.5 rounded-full bg-current opacity-0 transition-opacity" aria-hidden="true"></span>
                </a>
            </nav>
        </div>

        <!-- Drawer Bottom Actions -->
        <div class="pt-5 mt-6 border-t border-[var(--border)] flex flex-col space-y-2.5">
            @if($isAnyOrderModeActive)
            <button type="button" 
                    onclick="closeMobileDrawer({ restoreFocus: false }); openCartModal();" 
                    class="w-full min-h-[44px] py-2.5 px-4 bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] border border-[var(--border)] text-xs font-bold uppercase tracking-wider rounded-xl text-center transition-all shadow-sm active:scale-95 flex items-center justify-between">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                    <span>Keranjang Pesanan</span>
                </span>
                <span id="drawer-cart-badge" class="px-2 py-0.5 rounded-full bg-[var(--accent-solid-text)] text-[var(--accent-solid)] text-[10px] font-black">0</span>
            </button>
            @endif
            <button type="button" 
                    onclick="closeMobileDrawer({ restoreFocus: false }); openReservationModal('Mobile Drawer');" 
                    class="w-full min-h-[44px] py-2.5 px-4 bg-[var(--badge-bg)] hover:bg-[var(--surface-hover)] text-[var(--text)] border border-[var(--border)] text-xs font-bold uppercase tracking-editorial-widest rounded-xl text-center transition-colors shadow-sm active:scale-95 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-base" aria-hidden="true">event_seat</span>
                <span>Reservasi Tempat</span>
            </button>
            <div class="pt-1.5 text-center text-[11px] leading-relaxed text-[var(--text-muted)] font-medium flex items-center justify-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-[var(--accent-solid)] shrink-0" aria-hidden="true"></span>
                <span>{{ $navContact['hours'] ?? config('nucomu.contact.hours') }}</span>
            </div>
        </div>
    </div>
</div>
