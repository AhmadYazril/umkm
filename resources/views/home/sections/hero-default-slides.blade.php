@php
    $isDarkHeroDefault = ($siteTheme ?? \App\Models\Setting::getSiteTheme()) === 'dark';
    $defaultSlideTheme = $isDarkHeroDefault ? 'dark' : 'light';
@endphp
<!-- =========================================================================
     SLIDE 0: TIRAMISU
     ========================================================================= -->
<div class="hero-slide-item hero-default-slide absolute inset-0 w-full h-full flex items-center justify-center active z-10"
     data-slide-index="0"
     data-bg-color="{{ $isDarkHeroDefault ? '#0C0C0C' : '#F9F9F9' }}"
     data-theme="{{ $defaultSlideTheme }}">
    
    <div class="relative z-20 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 pt-6 pb-10 sm:py-12 lg:py-14 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-8 lg:gap-12 items-center">
            
            <!-- Text Column (Left) -->
            <div class="hero-text-content lg:col-span-7 text-left order-2 lg:order-1">
                <p class="font-script text-xl sm:text-3xl lg:text-4xl text-[var(--text-muted)] mb-1 leading-tight">
                    Signature Artisanal Dessert
                </p>

                <h1 class="font-editorial text-[2rem] sm:text-5xl lg:text-6xl font-bold text-[var(--text)] leading-[1.08] mb-2.5 sm:mb-3 tracking-tight">
                    Classic Italian<br>
                    Tiramisu Nucomu
                </h1>

                <div class="inline-flex items-center space-x-2 mb-2.5 sm:mb-3 bg-[var(--surface-strong)] backdrop-blur-sm px-3.5 py-1 rounded-full border border-[var(--border)] shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-editorial-widest text-[var(--text-muted)]">
                        Nucomu Cafe • Tulungagung
                    </span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                </div>

                <p class="font-body text-xs sm:text-sm text-[var(--text-muted)] max-w-lg leading-relaxed mb-4 sm:mb-6 font-normal line-clamp-2 sm:line-clamp-none">
                    Lapisan ladyfingers berpadu espresso Sendang Tulungagung, krim mascarpone lembut, dan taburan cocoa powder murni pilihan untuk momen santai yang memikat rasa.
                </p>

                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                    <span class="font-editorial text-2xl sm:text-3xl font-bold text-[var(--text)] mr-1 tabular-nums">Rp 32.000</span>
                    <button type="button" onclick="addToCart('tiramisu-nucomu', 'Classic Tiramisu', 32000, null, 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&q=80&w=800')" 
                       class="min-h-[44px] inline-flex items-center justify-center bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs font-bold uppercase tracking-widest px-6 sm:px-7 py-3 rounded-full shadow-md transition-all duration-200 active:scale-95 cursor-pointer">
                        PESAN SEKARANG
                    </button>
                    <a href="#menu" 
                       class="min-h-[44px] inline-flex items-center justify-center bg-transparent hover:bg-[var(--btn-outline-hover-bg)] text-[var(--text)] border border-[var(--btn-outline)] text-xs font-bold uppercase tracking-widest px-5 sm:px-6 py-3 rounded-full shadow-sm hover:shadow transition-all duration-200 active:scale-95">
                        DAFTAR MENU
                    </a>
                </div>
            </div>

            <!-- Video Column (Right) -->
            <div class="hero-video-container lg:col-span-5 flex justify-center lg:justify-end order-1 lg:order-2">
                <div class="relative w-full max-w-[200px] sm:max-w-sm lg:max-w-md aspect-square overflow-hidden bg-transparent group">
                    @if(file_exists(public_path('videos/tiramisu.mp4')))
                        <video class="hero-slide-video w-full h-full object-contain rounded-[20px]"
                               autoplay muted loop playsinline preload="metadata"
                               poster="{{ asset('images/reviews/dya-3.jpg') }}">
                            <source src="{{ asset('videos/tiramisu.mp4') }}" type="video/mp4">
                        </video>
                    @else
                        <img src="{{ asset('images/reviews/dya-3.jpg') }}"
                             alt="Classic Italian Tiramisu Nucomu"
                             class="hero-slide-video w-full h-full object-cover rounded-[20px]"
                             loading="eager">
                    @endif
                    <div class="absolute bottom-3 left-3 bg-[var(--overlay-pill-bg)] backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider text-[var(--overlay-pill-text)] border border-[var(--overlay-pill-border)] shadow-sm flex items-center space-x-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                        <span>Menu 01 • Tiramisu</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- =========================================================================
     SLIDE 1: CHEESECAKE
     ========================================================================= -->
<div class="hero-slide-item hero-default-slide absolute inset-0 w-full h-full flex items-center justify-center opacity-0 pointer-events-none z-0"
     data-slide-index="1"
     data-bg-color="{{ $isDarkHeroDefault ? '#101010' : '#F7F7F7' }}"
     data-theme="{{ $defaultSlideTheme }}">
    
    <div class="relative z-20 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 pt-6 pb-10 sm:py-12 lg:py-14 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-8 lg:gap-12 items-center">
            
            <!-- Text Column (Left) -->
            <div class="hero-text-content lg:col-span-7 text-left order-2 lg:order-1">
                <p class="font-script text-xl sm:text-3xl lg:text-4xl text-[var(--text-muted)] mb-1 leading-tight">
                    Best Seller Artisanal Dairy
                </p>

                <h2 class="font-editorial text-[2rem] sm:text-5xl lg:text-6xl font-bold text-[var(--text)] leading-[1.08] mb-2.5 sm:mb-3 tracking-tight">
                    Basque Burnt<br>
                    Cheesecake
                </h2>

                <div class="inline-flex items-center space-x-2 mb-2.5 sm:mb-3 bg-[var(--surface-strong)] backdrop-blur-sm px-3.5 py-1 rounded-full border border-[var(--border)] shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-editorial-widest text-[var(--text-muted)]">
                        Fresh Baked Daily • Nucomu
                    </span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                </div>

                <p class="font-body text-xs sm:text-sm text-[var(--text-muted)] max-w-lg leading-relaxed mb-4 sm:mb-6 font-normal line-clamp-2 sm:line-clamp-none">
                    Creamy baked basque cheesecake dengan burnt caramelized top yang gurih harum dan filling vanilla beans lumer di lidah, favorit sepanjang masa di Nucomu Cafe.
                </p>

                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                    <span class="font-editorial text-2xl sm:text-3xl font-bold text-[var(--text)] mr-1 tabular-nums">Rp 36.000</span>
                    <button type="button" onclick="addToCart('basque-burnt-cheesecake', 'Basque Burnt Cheesecake', 36000, null, 'https://lh3.googleusercontent.com/aida-public/AB6AXuCtV8I5EXKu32uYEfKT4WGrWx_ff9JizVDKZYhlBHCpPLkHuYNRdUSoSHGp-Zc4SAAiAjs61tKPWurUmdfI68at-x7a_kiGj4N31Jq8H5rp694k2LcQxExxSptiRnuOudGmFpYVd0rs5YGiZHpPTj5bT-jbZZn5e5gO1l-yYRPKTtp38UzHxVvuLIeBro1FMw5JE-8LnB_Tud6NaQV-TeSFgc40dMGLJpGB2IhhyKBoPCsN5mKB4yZW')" 
                       class="min-h-[44px] inline-flex items-center justify-center bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs font-bold uppercase tracking-widest px-6 sm:px-7 py-3 rounded-full shadow-md transition-all duration-200 active:scale-95 cursor-pointer">
                        PESAN SEKARANG
                    </button>
                    <a href="#menu" 
                       class="min-h-[44px] inline-flex items-center justify-center bg-transparent hover:bg-[var(--btn-outline-hover-bg)] text-[var(--text)] border border-[var(--btn-outline)] text-xs font-bold uppercase tracking-widest px-5 sm:px-6 py-3 rounded-full shadow-sm hover:shadow transition-all duration-200 active:scale-95">
                        DAFTAR MENU
                    </a>
                </div>
            </div>

            <!-- Video Column (Right) -->
            <div class="hero-video-container lg:col-span-5 flex justify-center lg:justify-end order-1 lg:order-2">
                <div class="relative w-full max-w-[200px] sm:max-w-sm lg:max-w-md aspect-square overflow-hidden bg-transparent group">
                    @if(file_exists(public_path('videos/chescake.mp4')))
                        <video class="hero-slide-video w-full h-full object-contain rounded-[20px]"
                               autoplay muted loop playsinline preload="metadata"
                               poster="https://lh3.googleusercontent.com/aida-public/AB6AXuCtV8I5EXKu32uYEfKT4WGrWx_ff9JizVDKZYhlBHCpPLkHuYNRdUSoSHGp-Zc4SAAiAjs61tKPWurUmdfI68at-x7a_kiGj4N31Jq8H5rp694k2LcQxExxSptiRnuOudGmFpYVd0rs5YGiZHpPTj5bT-jbZZn5e5gO1l-yYRPKTtp38UzHxVvuLIeBro1FMw5JE-8LnB_Tud6NaQV-TeSFgc40dMGLJpGB2IhhyKBoPCsN5mKB4yZW">
                            <source src="{{ asset('videos/chescake.mp4') }}" type="video/mp4">
                        </video>
                    @else
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCtV8I5EXKu32uYEfKT4WGrWx_ff9JizVDKZYhlBHCpPLkHuYNRdUSoSHGp-Zc4SAAiAjs61tKPWurUmdfI68at-x7a_kiGj4N31Jq8H5rp694k2LcQxExxSptiRnuOudGmFpYVd0rs5YGiZHpPTj5bT-jbZZn5e5gO1l-yYRPKTtp38UzHxVvuLIeBro1FMw5JE-8LnB_Tud6NaQV-TeSFgc40dMGLJpGB2IhhyKBoPCsN5mKB4yZW"
                             alt="Basque Burnt Cheesecake Nucomu"
                             class="hero-slide-video w-full h-full object-cover rounded-[20px]"
                             loading="lazy">
                    @endif
                    <div class="absolute bottom-3 left-3 bg-[var(--overlay-pill-bg)] backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider text-[var(--overlay-pill-text)] border border-[var(--overlay-pill-border)] shadow-sm flex items-center space-x-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                        <span>Menu 02 • Cheesecake</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- =========================================================================
     SLIDE 2: SPAGHETTI
     ========================================================================= -->
<div class="hero-slide-item hero-default-slide absolute inset-0 w-full h-full flex items-center justify-center opacity-0 pointer-events-none z-0"
     data-slide-index="2"
     data-bg-color="{{ $isDarkHeroDefault ? '#141414' : '#F5F5F5' }}"
     data-theme="{{ $defaultSlideTheme }}">
    
    <div class="relative z-20 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 pt-6 pb-10 sm:py-12 lg:py-14 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-8 lg:gap-12 items-center">
            
            <!-- Text Column (Left) -->
            <div class="hero-text-content lg:col-span-7 text-left order-2 lg:order-1">
                <p class="font-script text-xl sm:text-3xl lg:text-4xl text-[var(--text-muted)] mb-1 leading-tight">
                    Hearty Italian Comfort Meal
                </p>

                <h2 class="font-editorial text-[2rem] sm:text-5xl lg:text-6xl font-bold text-[var(--text)] leading-[1.08] mb-2.5 sm:mb-3 tracking-tight">
                    Spaghetti Aglio<br>
                    Olio Con Peperoncino
                </h2>

                <div class="inline-flex items-center space-x-2 mb-2.5 sm:mb-3 bg-[var(--surface-strong)] backdrop-blur-sm px-3.5 py-1 rounded-full border border-[var(--border)] shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-editorial-widest text-[var(--text-muted)]">
                        Chef's Pick • Nucomu Kitchen
                    </span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                </div>

                <p class="font-body text-xs sm:text-sm text-[var(--text-muted)] max-w-lg leading-relaxed mb-4 sm:mb-6 font-normal line-clamp-2 sm:line-clamp-none">
                    Pasta spaghetti al dente berpadu tumisan bawang putih aromatik, cabai kering harum, minyak zaitun extra virgin, dan taburan peterseli segar untuk santap siang atau malam yang lezat.
                </p>

                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                    <span class="font-editorial text-2xl sm:text-3xl font-bold text-[var(--text)] mr-1 tabular-nums">Rp 34.000</span>
                    <button type="button" onclick="addToCart('spaghetti-aglio-olio', 'Spaghetti Aglio Olio', 34000, null, 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?auto=format&fit=crop&q=80&w=800')" 
                       class="min-h-[44px] inline-flex items-center justify-center bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs font-bold uppercase tracking-widest px-6 sm:px-7 py-3 rounded-full shadow-md transition-all duration-200 active:scale-95 cursor-pointer">
                        PESAN SEKARANG
                    </button>
                    <a href="#menu" 
                       class="min-h-[44px] inline-flex items-center justify-center bg-transparent hover:bg-[var(--btn-outline-hover-bg)] text-[var(--text)] border border-[var(--btn-outline)] text-xs font-bold uppercase tracking-widest px-5 sm:px-6 py-3 rounded-full shadow-sm hover:shadow transition-all duration-200 active:scale-95">
                        DAFTAR MENU
                    </a>
                </div>
            </div>

            <!-- Video Column (Right) -->
            <div class="hero-video-container lg:col-span-5 flex justify-center lg:justify-end order-1 lg:order-2">
                <div class="relative w-full max-w-[200px] sm:max-w-sm lg:max-w-md aspect-square overflow-hidden bg-transparent group">
                    @if(file_exists(public_path('videos/spagheti.mp4')))
                        <video class="hero-slide-video w-full h-full object-contain rounded-[20px]"
                               autoplay muted loop playsinline preload="metadata"
                               poster="https://images.unsplash.com/photo-1551183053-bf91a1d81141?auto=format&fit=crop&q=80&w=800">
                            <source src="{{ asset('videos/spagheti.mp4') }}" type="video/mp4">
                        </video>
                    @else
                        <img src="https://images.unsplash.com/photo-1551183053-bf91a1d81141?auto=format&fit=crop&q=80&w=800"
                             alt="Spaghetti Aglio Olio Nucomu"
                             class="hero-slide-video w-full h-full object-cover rounded-[20px]"
                             loading="lazy">
                    @endif
                    <div class="absolute bottom-3 left-3 bg-[var(--overlay-pill-bg)] backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider text-[var(--overlay-pill-text)] border border-[var(--overlay-pill-border)] shadow-sm flex items-center space-x-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                        <span>Menu 03 • Spaghetti</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- =========================================================================
     SLIDE 3: KOPI SUSU
     ========================================================================= -->
<div class="hero-slide-item hero-default-slide absolute inset-0 w-full h-full flex items-center justify-center opacity-0 pointer-events-none z-0"
     data-slide-index="3"
     data-bg-color="{{ $isDarkHeroDefault ? '#121212' : '#FAFAFA' }}"
     data-theme="{{ $defaultSlideTheme }}">
    
    <div class="relative z-20 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 pt-6 pb-10 sm:py-12 lg:py-14 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-8 lg:gap-12 items-center">
            
            <!-- Text Column (Left) -->
            <div class="hero-text-content lg:col-span-7 text-left order-2 lg:order-1">
                <p class="font-script text-xl sm:text-3xl lg:text-4xl text-[var(--text-muted)] mb-1 leading-tight">
                    Authentic Local Specialty Coffee
                </p>

                <h2 class="font-editorial text-[2rem] sm:text-5xl lg:text-6xl font-bold text-[var(--text)] leading-[1.08] mb-2.5 sm:mb-3 tracking-tight">
                    Es Kopi Susu<br>
                    Gula Aren Nucomu
                </h2>

                <div class="inline-flex items-center space-x-2 mb-2.5 sm:mb-3 bg-[var(--surface-strong)] backdrop-blur-sm px-3.5 py-1 rounded-full border border-[var(--border)] shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-editorial-widest text-[var(--text-muted)]">
                        Single Origin Sendang • Organic Aren
                    </span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                </div>

                <p class="font-body text-xs sm:text-sm text-[var(--text-muted)] max-w-lg leading-relaxed mb-4 sm:mb-6 font-normal line-clamp-2 sm:line-clamp-none">
                    Racikan espresso murni dari biji kopi arabika lereng Gunung Wilis Sendang Tulungagung, berpadu susu segar gurih dingin dan sirup gula aren organik yang memanjakan hari Anda.
                </p>

                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                    <span class="font-editorial text-2xl sm:text-3xl font-bold text-[var(--text)] mr-1 tabular-nums">Rp 22.000</span>
                    <button type="button" onclick="addToCart('nucomu-kopi-susu', 'Kopi Susu Nucomu', 22000, null, 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&q=80&w=800')" 
                       class="min-h-[44px] inline-flex items-center justify-center bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] text-xs font-bold uppercase tracking-widest px-6 sm:px-7 py-3 rounded-full shadow-md transition-all duration-200 active:scale-95 cursor-pointer">
                        PESAN SEKARANG
                    </button>
                    <a href="#menu" 
                       class="min-h-[44px] inline-flex items-center justify-center bg-transparent hover:bg-[var(--btn-outline-hover-bg)] text-[var(--text)] border border-[var(--btn-outline)] text-xs font-bold uppercase tracking-widest px-5 sm:px-6 py-3 rounded-full shadow-sm hover:shadow transition-all duration-200 active:scale-95">
                        DAFTAR MENU
                    </a>
                </div>
            </div>

            <!-- Video Column (Right) -->
            <div class="hero-video-container lg:col-span-5 flex justify-center lg:justify-end order-1 lg:order-2">
                <div class="relative w-full max-w-[200px] sm:max-w-sm lg:max-w-md aspect-square overflow-hidden bg-transparent group">
                    @if(file_exists(public_path('videos/kopsu.mp4')))
                        <video class="hero-slide-video w-full h-full object-contain rounded-[20px]"
                               autoplay muted loop playsinline preload="metadata"
                               poster="https://lh3.googleusercontent.com/aida-public/AB6AXuCPqLrA-TY5mFKhRtn4JKGIrRcBH3BdS1fNJjmW2YLU-LfY2vZYIA_IREh3dxqIRd_3_6MPxGC-J7zRVl8pKRzlzudFwVSwuU9vphdP0N_CE1PyBfm3Du_d5hJkNoLQixpClSDb4DslruxOf4KXQRbVYsb7BsgAoHgevN1ubGxFM6t1k9fceENXwk2soL3QsW9DfXM101g70CDkDFHiMpgGjdyd2NpQBTUZONVX29AZoUp8LvPw3fbk">
                            <source src="{{ asset('videos/kopsu.mp4') }}" type="video/mp4">
                        </video>
                    @else
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCPqLrA-TY5mFKhRtn4JKGIrRcBH3BdS1fNJjmW2YLU-LfY2vZYIA_IREh3dxqIRd_3_6MPxGC-J7zRVl8pKRzlzudFwVSwuU9vphdP0N_CE1PyBfm3Du_d5hJkNoLQixpClSDb4DslruxOf4KXQRbVYsb7BsgAoHgevN1ubGxFM6t1k9fceENXwk2soL3QsW9DfXM101g70CDkDFHiMpgGjdyd2NpQBTUZONVX29AZoUp8LvPw3fbk"
                             alt="Es Kopi Susu Gula Aren Nucomu"
                             class="hero-slide-video w-full h-full object-cover rounded-[20px]"
                             loading="lazy">
                    @endif
                    <div class="absolute bottom-3 left-3 bg-[var(--overlay-pill-bg)] backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider text-[var(--overlay-pill-text)] border border-[var(--overlay-pill-border)] shadow-sm flex items-center space-x-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--text-muted)]"></span>
                        <span>Menu 04 • Kopi Susu</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
