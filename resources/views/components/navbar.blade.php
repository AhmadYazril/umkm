@php
    $navBrand = $brand ?? (class_exists(\App\Http\Controllers\NucomuController::class) ? \App\Http\Controllers\NucomuController::resolveBrandSettings() : config('nucomu.brand', []));
    $navContact = $contact ?? (class_exists(\App\Http\Controllers\NucomuController::class) ? \App\Http\Controllers\NucomuController::getContactSettings() : []);
    $navLogoUrl = !empty($navBrand['has_custom_logo']) ? $navBrand['logo_url'] : asset('images/nucomu/nucomu_logo_brand.png');
    $navBrandName = $navBrand['name'] ?? config('nucomu.brand.name', 'Nucomu Cafe');
    $navTxSettings = $txSettings ?? (class_exists(\App\Http\Controllers\NucomuController::class) ? (new \App\Http\Controllers\NucomuController())->getTransactionSettings() : []);
    $isAnyOrderModeActive = (bool) ($navTxSettings['is_any_mode_active'] ?? true);
    $isDarkTheme = ($siteTheme ?? \App\Models\Setting::getSiteTheme()) === 'dark';
    $isAboutLandingPage = request()->routeIs('about', 'about.page') || request()->is('/');
    $isHomeWithHero = request()->routeIs('home');
    $isAllMenuPage = request()->routeIs('menu', 'menu.all', 'menu.show');
    $hasHeroBanners = isset($activeBanners) && $activeBanners->count() > 0;
    $firstHeroBannerMode = $hasHeroBanners ? ($activeBanners->first()->layout_mode ?: 'poster') : null;
    $isHeroLightPoster = $isHomeWithHero && $hasHeroBanners && $firstHeroBannerMode !== 'overlay' && !$isDarkTheme;
    $initialHeroNavbarBg = $isAboutLandingPage
        ? ($isDarkTheme ? '#0C0C0C' : '#F9F9F9')
        : (!$isHomeWithHero
            ? ($isDarkTheme ? '#0C0C0C' : '#FFFFFF')
            : ($isHeroLightPoster ? '#F9F9F9' : ($hasHeroBanners ? '#191919' : '#140E0A')));
    $initialNavbarThemeClass = $isAboutLandingPage
        ? ($isDarkTheme ? 'navbar--noc navbar--over-hero navbar--over-about' : 'navbar--noc navbar--scrolled navbar--over-about')
        : ($isHomeWithHero
            ? ($isHeroLightPoster ? 'navbar--scrolled navbar--flush-hero' : 'navbar--over-hero navbar--flush-hero')
            : ($isDarkTheme ? 'navbar--over-hero' : 'navbar--scrolled'));
    $navInstagramUrl = $navContact['instagram'] ?? null;
    $navTiktokUrl = $navContact['tiktok'] ?? null;
    $isFacilitiesActive = request()->routeIs('facilities');
    $isGalleryActive = request()->routeIs('gallery', 'gallery.alias');
    $isServicesActive = request()->routeIs('services');
    $isContactActive = request()->routeIs('contact', 'contact.alias');
@endphp
@if($isHomeWithHero)
<script>
    document.documentElement.style.setProperty('--hero-bg-color', @json($hasHeroBanners ? ($firstHeroBannerMode === 'overlay' ? '#191919' : ($isDarkTheme ? '#0C0C0C' : '#F9F9F9')) : '#140E0A'));
</script>
@endif

@if($isAboutLandingPage)
    <!-- =========================================================================
         NAVBAR KHUSUS HALAMAN ABOUT (NOC COFFEE INSPIRED FROSTED BAR & DRAWER)
         ========================================================================= -->
    <header id="main-navbar" class="fixed top-0 left-0 right-0 z-40 navbar-visible {{ $initialNavbarThemeClass }}">
        <div class="max-w-7xl lg:max-w-[1280px] mx-auto px-5 sm:px-8 lg:px-[48px] h-16 sm:h-20 lg:h-[80px] grid grid-cols-3 items-center">

            {{-- Left Spacer Column (Keeps logo optically centered like NOC Coffee) --}}
            <div class="flex items-center justify-start"></div>

            {{-- Center Brand Logo & Wordmark --}}
            <div class="flex items-center justify-center">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center group focus:outline-none"
                   aria-label="{{ $navBrandName }}">
                    <img src="{{ $navLogoUrl }}"
                         alt="{{ strtoupper($navBrandName) }}"
                         id="navbar-brand-logo"
                         class="h-6 sm:h-7 md:h-8 lg:h-[32px] w-auto object-contain transition-transform duration-200 group-hover:scale-[1.03]">
                </a>
            </div>

            {{-- Right Minimalist Controls (Cart Trigger + NOC 3-Line Hamburger Trigger) --}}
            <div class="flex items-center justify-end gap-2 sm:gap-3">
                @if($isAnyOrderModeActive)
                    <button type="button"
                            onclick="openCartModal()"
                            id="nav-cart-btn"
                            class="nav-cart-btn inline-flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3.5 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer active:scale-95"
                            aria-label="Buka Keranjang Pesanan">
                        <i class="fa-solid fa-bag-shopping text-[11px]" aria-hidden="true"></i>
                        <span class="hidden sm:inline text-[11px] tracking-wide">Keranjang</span>
                        <span id="nav-cart-badge" class="px-1.5 py-0.5 rounded-full text-[10px] font-black leading-none">0</span>
                    </button>
                @endif

                <button type="button"
                        id="noc-drawer-trigger"
                        onclick="toggleMobileDrawer()"
                        class="mobile-hamburger-btn p-2 -mr-2 rounded-lg focus:outline-none transition-all duration-200 hover:opacity-80 active:scale-95 cursor-pointer"
                        aria-label="Buka Menu Navigasi"
                        aria-expanded="false"
                        aria-controls="mobile-drawer">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" aria-hidden="true">
                        <line x1="3.5" y1="6.5" x2="20.5" y2="6.5" />
                        <line x1="3.5" y1="12" x2="20.5" y2="12" />
                        <line x1="3.5" y1="17.5" x2="20.5" y2="17.5" />
                    </svg>
                </button>
            </div>

        </div>
    </header>
@else
    <!-- =========================================================================
         NAVBAR KLASIK HALAMAN UTAMA (/beranda) & HALAMAN LAINNYA
         (Logo Kiri + Menu Horizontal Desktop + Drawer Mobile)
         ========================================================================= -->
    <header id="main-navbar" class="fixed top-0 left-0 right-0 z-40 navbar-visible {{ $initialNavbarThemeClass }}">
        <div class="max-w-7xl lg:max-w-[1280px] mx-auto px-5 sm:px-8 lg:px-[48px] h-16 sm:h-20 lg:h-[80px] flex items-center justify-between gap-4">

            <!-- Official Brand Logo & Wordmark (Far Left) -->
            <a href="{{ route('home') }}" class="flex items-center space-x-3 lg:space-x-[12px] group shrink-0" aria-label="{{ $navBrandName }}">
                <img src="{{ $navLogoUrl }}"
                     alt="{{ strtoupper($navBrandName) }}"
                     id="navbar-brand-logo"
                     class="h-6 sm:h-7 md:h-8 lg:h-[32px] w-auto object-contain transition-transform duration-200 group-hover:scale-105">
            </a>

            <!-- Desktop Navigation Items (Classic Monochrome Horizontal Bar) -->
            <nav class="hidden md:flex items-center space-x-5 lg:space-x-[26px]" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}#home"
                   class="desktop-nav-link nav-link {{ $isHomeWithHero ? 'active' : '' }} font-body text-sm lg:text-[15.5px] font-semibold transition-colors whitespace-nowrap">
                    Home
                </a>
                <a href="{{ route('about.page') }}"
                   class="desktop-nav-link nav-link {{ $isAboutLandingPage ? 'active' : '' }} font-body text-sm lg:text-[15.5px] font-semibold transition-colors whitespace-nowrap">
                    About
                </a>
                <a href="{{ route('home') }}#facilities"
                   class="desktop-nav-link nav-link {{ $isFacilitiesActive ? 'active' : '' }} font-body text-sm lg:text-[15.5px] font-semibold transition-colors whitespace-nowrap">
                    Fasilitas
                </a>
                <a href="{{ route('home') }}#menu"
                   class="desktop-nav-link nav-link {{ $isAllMenuPage ? 'active' : '' }} font-body text-sm lg:text-[15.5px] font-semibold transition-colors whitespace-nowrap">
                    Menu
                </a>
                <a href="{{ route('home') }}#gallery"
                   class="desktop-nav-link nav-link {{ $isGalleryActive ? 'active' : '' }} font-body text-sm lg:text-[15.5px] font-semibold transition-colors whitespace-nowrap">
                    Gallery
                </a>
                <a href="{{ route('home') }}#layanan"
                   class="desktop-nav-link nav-link {{ $isServicesActive ? 'active' : '' }} font-body text-sm lg:text-[15.5px] font-semibold transition-colors whitespace-nowrap">
                    Layanan
                </a>
                <a href="{{ route('home') }}#contact"
                   class="desktop-nav-link nav-link {{ $isContactActive ? 'active' : '' }} font-body text-sm lg:text-[15.5px] font-semibold transition-colors whitespace-nowrap">
                    Contact
                </a>
                @if($isAnyOrderModeActive)
                    <button type="button"
                            onclick="openCartModal()"
                            id="nav-cart-btn"
                            class="nav-cart-btn inline-flex items-center gap-2 lg:gap-[8px] px-4 lg:px-[16px] py-1.5 lg:py-[6px] rounded-full text-xs lg:text-[12px] font-bold transition-all cursor-pointer shadow-sm shrink-0">
                        <i class="fa-solid fa-bag-shopping text-[11px]" aria-hidden="true"></i>
                        <span>Keranjang</span>
                        <span id="nav-cart-badge" class="px-1.5 lg:px-[6px] py-0.5 lg:py-[2px] rounded-full text-[10px] font-black leading-none">0</span>
                    </button>
                @endif
            </nav>

            <!-- Mobile Quick Cart & Hamburger Button (Only on small screens < md) -->
            <div class="md:hidden flex items-center gap-2">
                @if($isAnyOrderModeActive)
                    <button type="button"
                            onclick="openCartModal()"
                            id="mobile-nav-cart-btn"
                            class="nav-cart-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer shadow-xs active:scale-95"
                            aria-label="Buka Keranjang Pesanan">
                        <i class="fa-solid fa-bag-shopping text-[11px]" aria-hidden="true"></i>
                        <span id="mobile-nav-cart-badge" class="nav-cart-badge-el px-1.5 py-0.5 rounded-full text-[10px] font-black leading-none">0</span>
                    </button>
                @endif
                <button type="button"
                        id="noc-drawer-trigger"
                        onclick="toggleMobileDrawer()"
                        class="mobile-hamburger-btn p-2 rounded-xl focus:outline-none transition-colors active:scale-95"
                        aria-label="Buka Menu Navigasi"
                        aria-expanded="false"
                        aria-controls="mobile-drawer">
                    <span class="material-symbols-outlined text-2xl leading-none">menu</span>
                </button>
            </div>

        </div>
    </header>
@endif

<!-- Unified Slide-Out Translucent Smoked Frosted Navigation Sidebar (Shared Across About & All Mobile Pages) -->
<div id="mobile-drawer"
     class="fixed inset-0 z-50 opacity-0 pointer-events-none transition-opacity duration-300 {{ $isAboutLandingPage ? '' : 'md:hidden' }}"
     aria-hidden="true">
    <div class="noc-drawer-backdrop absolute inset-0 bg-black/20 transition-opacity duration-300" onclick="toggleMobileDrawer()"></div>

    <aside id="mobile-drawer-panel"
           aria-label="Navigasi Nucomu Cafe"
           class="noc-drawer-panel absolute top-0 right-0 w-[82%] max-w-[330px] sm:max-w-[360px] h-full flex flex-col justify-between transform translate-x-full transition-transform duration-350 ease-out overflow-y-auto">

        <div class="px-7 sm:px-8 pt-6 pb-4">
            <div class="flex items-center justify-end mb-4">
                <button type="button"
                        onclick="toggleMobileDrawer()"
                        class="noc-drawer-close w-9 h-9 rounded-full flex items-center justify-center transition-colors active:scale-95 cursor-pointer"
                        aria-label="Tutup Menu">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" aria-hidden="true">
                        <line x1="6" y1="6" x2="18" y2="18" />
                        <line x1="18" y1="6" x2="6" y2="18" />
                    </svg>
                </button>
            </div>

            <nav class="flex flex-col space-y-1.5" aria-label="Menu Utama">
                <a href="{{ route('about.page') }}"
                   onclick="handleNocDrawerNav(event, null, null)"
                   class="noc-drawer-link desktop-nav-link mobile-nav-link {{ $isAboutLandingPage ? 'active is-active' : '' }}">
                    <svg class="noc-drawer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 10h10.5v3.5a5.25 5.25 0 0 1-10.5 0V10Z" fill="currentColor" fill-opacity="0.18"/>
                        <path d="M15.5 11h1.75a2.25 2.25 0 0 1 0 4.5H15" />
                        <line x1="3.5" y1="19" x2="17" y2="19" />
                    </svg>
                    <span>About</span>
                </a>

                <a href="{{ route('home') }}#home"
                   onclick="handleNocDrawerNav(event, 'home-about', 'home')"
                   class="noc-drawer-link desktop-nav-link mobile-nav-link {{ $isHomeWithHero ? 'active is-active' : '' }}">
                    <svg class="noc-drawer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 10.5 12 4l8 6.5V19a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 19v-8.5Z" />
                        <path d="M9.5 20.5v-6h5v6" />
                    </svg>
                    <span>Home</span>
                </a>

                <a href="{{ route('home') }}#facilities"
                   onclick="handleNocDrawerNav(event, 'home-about', 'facilities')"
                   class="noc-drawer-link desktop-nav-link mobile-nav-link {{ $isFacilitiesActive ? 'active is-active' : '' }}">
                    <svg class="noc-drawer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19V7.5A1.5 1.5 0 0 1 5.5 6h13A1.5 1.5 0 0 1 20 7.5V19" />
                        <path d="M3 19h18" />
                        <path d="M9 19v-5h6v5" />
                        <path d="M8.5 10h.01M12 10h.01M15.5 10h.01" />
                    </svg>
                    <span>Fasilitas</span>
                </a>

                <a href="{{ route('home') }}#menu"
                   onclick="handleNocDrawerNav(event, 'menu', 'menu')"
                   class="noc-drawer-link desktop-nav-link mobile-nav-link">
                    <svg class="noc-drawer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6.5 4.5v5.5a2.5 2.5 0 0 0 5 0V4.5" />
                        <line x1="9" y1="4.5" x2="9" y2="20" />
                        <path d="M16.5 4.5v15.5" />
                        <path d="M16.5 4.5c2 0 3.2 1.8 3.2 4.6 0 2.1-1.2 3.4-3.2 3.4" />
                    </svg>
                    <span>Menu</span>
                </a>

                <a href="{{ route('menu.all') }}"
                   onclick="handleNocDrawerNav(event, null, null)"
                   class="noc-drawer-link mobile-nav-link {{ $isAllMenuPage ? 'active is-active' : '' }}">
                    <svg class="noc-drawer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 8.5h12l1 11.5H5L6 8.5Z" />
                        <path d="M9 8.5V7a3 3 0 0 1 6 0v1.5" />
                    </svg>
                    <span>Katalog Menu</span>
                </a>

                <a href="{{ route('home') }}#gallery"
                   onclick="handleNocDrawerNav(event, 'gallery-reviews', 'gallery')"
                   class="noc-drawer-link desktop-nav-link mobile-nav-link {{ $isGalleryActive ? 'active is-active' : '' }}">
                    <svg class="noc-drawer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="5.5" width="16" height="13" rx="2" />
                        <circle cx="9.2" cy="10.2" r="1.4" />
                        <path d="m20 15.5-4.5-4.2-4.8 4.7-2.4-2.1L4 17.5" />
                    </svg>
                    <span>Gallery</span>
                </a>

                <a href="{{ route('home') }}#layanan"
                   onclick="handleNocDrawerNav(event, 'layanan-contact', 'layanan')"
                   class="noc-drawer-link desktop-nav-link mobile-nav-link {{ $isServicesActive ? 'active is-active' : '' }}">
                    <svg class="noc-drawer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polygon points="6.5 5 17.5 5 21 10 12 19.5 3 10" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                        <polyline points="8.5 5 12 10 15.5 5" />
                        <polyline points="9.5 10 12 19.5 14.5 10" />
                    </svg>
                    <span>Layanan</span>
                </a>
            </nav>
        </div>

        <div class="px-7 sm:px-8 pb-7 pt-2">
            <div class="noc-drawer-hairline">
                <a href="{{ route('home') }}#contact"
                   onclick="handleNocDrawerNav(event, 'layanan-contact', 'contact')"
                   class="noc-drawer-sublink desktop-nav-link mobile-nav-link {{ $isContactActive ? 'active is-active' : '' }}">
                    <span>Contact Us</span>
                </a>
            </div>

            @if(!empty($navInstagramUrl) || !empty($navTiktokUrl))
                <div class="noc-drawer-hairline">
                    <div class="noc-drawer-sublink flex items-center justify-between gap-3">
                        <span>Follow Us</span>
                        <div class="noc-drawer-social-wrap flex items-center gap-3">
                            @if(!empty($navInstagramUrl))
                                <a href="{{ $navInstagramUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="Instagram {{ $navBrandName }}"
                                   class="noc-drawer-social-link transition-colors">
                                    <i class="fa-brands fa-instagram text-[15px]" aria-hidden="true"></i>
                                </a>
                            @endif
                            @if(!empty($navTiktokUrl))
                                <a href="{{ $navTiktokUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="TikTok {{ $navBrandName }}"
                                   class="noc-drawer-social-link transition-colors">
                                    <i class="fa-brands fa-tiktok text-[14px]" aria-hidden="true"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="noc-drawer-hairline">
                <button type="button"
                        onclick="toggleMobileDrawer(); openReservationModal('Navigation Drawer');"
                        class="noc-drawer-sublink w-full flex items-center justify-between text-left cursor-pointer">
                    <span>Reservasi Tempat</span>
                    <span class="material-symbols-outlined text-[16px] opacity-75" aria-hidden="true">arrow_outward</span>
                </button>
            </div>

            @if($isAnyOrderModeActive)
                <div class="noc-drawer-hairline border-b border-[var(--noc-drawer-hairline)]">
                    <button type="button"
                            onclick="toggleMobileDrawer(); openCartModal();"
                            class="noc-drawer-sublink w-full flex items-center justify-between text-left cursor-pointer">
                        <span>Keranjang Pesanan</span>
                        <span id="drawer-cart-badge" class="px-2 py-0.5 rounded-full bg-[var(--noc-nav-badge-bg)] text-[var(--noc-nav-badge-text)] text-[10px] font-black leading-none">0</span>
                    </button>
                </div>
            @endif

            <div class="noc-drawer-muted pt-4 text-[11px] font-body flex items-center gap-2 tracking-wide">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                <span class="truncate">{{ $navContact['hours'] ?? config('nucomu.contact.hours') }}</span>
            </div>
        </div>
    </aside>
</div>
