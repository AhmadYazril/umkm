@extends('layouts.app')

@section('title', 'Katalog Lengkap Menu — Nucomu Cafe Tulungagung')
@section('meta_description', 'Jelajahi seluruh daftar menu minuman kopi, non-kopi, dessert artisanal, dan makanan ringan di Nucomu Cafe Tulungagung.')

@section('content')
<div id="catalog-menu-page" class="pt-28 pb-24 bg-[#FFFFFF] dark:bg-[var(--bg-page)] min-h-screen border-b border-[var(--border)] relative overflow-x-clip">

    <style>
        #catalog-menu-page {
            --menu-ink: #191919;
            --menu-charcoal: #30302D;
            --menu-ivory: #FFFFFF;
            --menu-white: #FFFFFF;
            --menu-border: #E5E4E0;
            --menu-muted: #8A8A86;
            --menu-btn-text: #FFFFFF;
            --menu-kicker-line: #D2D0CA;
            --menu-hover-border: rgba(25, 25, 25, 0.24);
            --menu-card-shadow: 0 2px 10px -2px rgba(25, 25, 25, 0.04), 0 12px 28px -10px rgba(25, 25, 25, 0.08);
            --menu-card-hover-shadow: 0 8px 18px -4px rgba(25, 25, 25, 0.06), 0 20px 36px -10px rgba(25, 25, 25, 0.12);
            --menu-card-open-shadow: 0 10px 22px -4px rgba(25, 25, 25, 0.07), 0 24px 44px -10px rgba(25, 25, 25, 0.14);
            --menu-avatar-shadow: 0 0 0 1px rgba(25, 25, 25, 0.06), 0 6px 16px rgba(25, 25, 25, 0.10), 0 12px 24px -6px rgba(25, 25, 25, 0.12);
            --menu-cta-shadow: 0 6px 16px -4px rgba(25, 25, 25, 0.22);
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
        }
        [data-theme="dark"] #catalog-menu-page,
        .dark #catalog-menu-page {
            --menu-ink: #F5F5F5;
            --menu-charcoal: #D4D4D4;
            --menu-ivory: #0C0C0C;
            --menu-white: #161616;
            --menu-border: rgba(255, 255, 255, 0.14);
            --menu-muted: #A3A3A3;
            --menu-btn-text: #111111;
            --menu-kicker-line: rgba(255, 255, 255, 0.24);
            --menu-hover-border: rgba(255, 255, 255, 0.30);
            --menu-card-shadow: 0 2px 10px -2px rgba(0, 0, 0, 0.45), 0 12px 28px -10px rgba(0, 0, 0, 0.62);
            --menu-card-hover-shadow: 0 10px 22px -4px rgba(0, 0, 0, 0.55), 0 22px 40px -10px rgba(0, 0, 0, 0.72);
            --menu-card-open-shadow: 0 12px 26px -4px rgba(0, 0, 0, 0.60), 0 26px 48px -10px rgba(0, 0, 0, 0.78);
            --menu-avatar-shadow: 0 0 0 1px rgba(255, 255, 255, 0.08), 0 8px 20px rgba(0, 0, 0, 0.55), 0 14px 28px -6px rgba(0, 0, 0, 0.65);
            --menu-cta-shadow: 0 8px 20px -4px rgba(0, 0, 0, 0.65);
        }
        #catalog-menu-page :focus-visible {
            outline: 2px solid var(--menu-ink);
            outline-offset: 3px;
        }
        #catalog-menu-page .nucomu-sans,
        #catalog-menu-page .font-body,
        #catalog-menu-page .option-group-title,
        #catalog-menu-page .radio-pill-label,
        #catalog-menu-page .menu-card-desc,
        #catalog-menu-page .btn-add-cart {
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
        }
        #catalog-menu-page .nucomu-catalog-kicker {
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
            font-size: 0.6875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.28em;
            color: var(--menu-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding-left: 0.28em;
        }
        #catalog-menu-page .nucomu-catalog-kicker::before,
        #catalog-menu-page .nucomu-catalog-kicker::after {
            content: '';
            width: 1.5rem;
            height: 1px;
            background-color: var(--menu-kicker-line);
        }
        #catalog-menu-page .nucomu-catalog-title {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(2.5rem, 5vw, 3.625rem);
            font-weight: 600;
            line-height: 1.06;
            letter-spacing: -0.02em;
            color: var(--menu-ink);
        }
        #catalog-menu-page .menu-columns-container {
            gap: 1rem;
        }
        @media (min-width: 640px) {
            #catalog-menu-page .menu-columns-container {
                gap: 1.5rem;
            }
        }
        @media (min-width: 1024px) {
            #catalog-menu-page .menu-columns-container {
                gap: 1.75rem;
            }
        }
        #catalog-menu-page .menu-column {
            gap: 5.75rem;
        }
        @media (min-width: 640px) {
            #catalog-menu-page .menu-column {
                gap: 6.75rem;
            }
        }
        #catalog-menu-page .menu-card {
            background-color: var(--menu-white);
            border: 1px solid var(--menu-border);
            border-radius: 1.25rem;
            box-shadow: var(--menu-card-shadow);
            padding: 3.125rem 0.875rem 1rem 0.875rem;
            transition:
                transform 280ms cubic-bezier(0.16, 1, 0.3, 1),
                border-color 280ms ease,
                box-shadow 280ms ease;
        }
        @media (min-width: 640px) {
            #catalog-menu-page .menu-card {
                border-radius: 1.5rem;
                padding: 3.875rem 1rem 1.125rem 1rem;
            }
        }
        @media (hover: hover) and (pointer: fine) {
            #catalog-menu-page .menu-card:not(.is-open):hover {
                transform: translateY(-3px);
                border-color: var(--menu-hover-border);
                box-shadow: var(--menu-card-hover-shadow);
            }
        }
        #catalog-menu-page .menu-card.is-open {
            border-color: var(--menu-hover-border) !important;
            box-shadow: var(--menu-card-open-shadow) !important;
        }
        #catalog-menu-page .menu-card-avatar {
            top: -2.625rem;
            width: 5.25rem;
            height: 5.25rem;
            border: 3px solid var(--menu-white);
            background-color: var(--menu-white);
            box-shadow: var(--menu-avatar-shadow);
        }
        @media (min-width: 640px) {
            #catalog-menu-page .menu-card-avatar {
                top: -3.625rem;
                width: 7.125rem;
                height: 7.125rem;
                border-width: 4px;
            }
        }
        #catalog-menu-page .menu-card-name {
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.28;
            letter-spacing: -0.01em;
            color: var(--menu-ink);
            min-height: 2.65rem;
            margin-bottom: 0.25rem;
        }
        #catalog-menu-page .menu-card-price-row,
        #catalog-menu-page .menu-card-price-row .font-editorial-num {
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
            font-size: 0.96875rem;
            font-weight: 700;
            line-height: 1.3;
            color: var(--menu-ink);
            gap: 0.25rem;
            font-variant-numeric: tabular-nums lining-nums;
        }
        @media (min-width: 1024px) {
            #catalog-menu-page .menu-card-price-row,
            #catalog-menu-page .menu-card-price-row .font-editorial-num {
                font-size: 1.03125rem;
            }
        }
        #catalog-menu-page .menu-card-unit {
            font-family: 'DM Sans', 'Manrope', system-ui, -apple-system, sans-serif;
            font-size: 0.78125rem;
            font-weight: 400;
            color: var(--menu-muted);
        }
        #catalog-menu-page .menu-card-divider {
            background-color: var(--menu-border);
        }
        #catalog-menu-page .option-group-title {
            color: var(--menu-ink);
            font-weight: 700;
            letter-spacing: 0.08em;
        }
        #catalog-menu-page .radio-pill-label {
            color: var(--menu-charcoal);
        }
        #catalog-menu-page .radio-pill-label:hover {
            color: var(--menu-ink);
        }
        #catalog-menu-page .radio-pill-label input[type="radio"] {
            accent-color: var(--menu-ink);
        }
        #catalog-menu-page .menu-card-desc {
            color: var(--menu-muted);
        }
        #catalog-menu-page .btn-add-cart {
            background-color: var(--menu-ink);
            color: var(--menu-btn-text);
            box-shadow: var(--menu-cta-shadow);
        }
        #catalog-menu-page .btn-add-cart:hover {
            background-color: var(--menu-charcoal);
            box-shadow: var(--menu-cta-shadow);
        }
        #catalog-menu-page .btn-add-cart.disabled {
            background-color: var(--menu-muted) !important;
        }
        @media (prefers-reduced-motion: reduce) {
            #catalog-menu-page .menu-card,
            #catalog-menu-page .menu-card-avatar {
                transition: none !important;
                transform: none !important;
            }
            #catalog-menu-page .menu-card:hover .menu-card-avatar,
            #catalog-menu-page .menu-card.is-open .menu-card-avatar {
                transform: translateX(-50%) !important;
            }
        }
    </style>

    <div class="relative z-10 max-w-7xl xl:max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs & Back Link -->
        <div class="mb-6">
            <a href="{{ route('home') }}#menu" class="nucomu-sans group inline-flex items-center space-x-2 text-xs uppercase tracking-[0.2em] font-semibold text-[var(--menu-muted)] hover:text-[var(--menu-ink)] transition-colors">
                <span class="material-symbols-outlined text-sm transition-transform duration-200 group-hover:-translate-x-0.5">arrow_back</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <!-- Page Header -->
        <div class="text-center max-w-3xl mx-auto mb-10 flex flex-col items-center">
            <span class="nucomu-catalog-kicker mb-3">KATALOG LENGKAP MENU</span>
            <h1 class="nucomu-catalog-title mx-auto">Katalog Sajian Nucomu</h1>
            <svg class="w-24 sm:w-28 h-2.5 mt-2 text-[var(--menu-ink)] opacity-30" viewBox="0 0 120 10" fill="none" aria-hidden="true">
                <path d="M4 7.5C36 2 84 2 116 7.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"/>
            </svg>
            <p class="nucomu-sans text-[13px] sm:text-sm text-[var(--menu-muted)] mt-4 leading-relaxed max-w-2xl mx-auto">
                Koleksi racikan kopi single origin Sendang Tulungagung, seduhan daun teh bergamot, ceremonial matcha, dan sajian hangat dapur Nucomu.
            </p>
        </div>

        <!-- 1. Baris Kategori Dinamis dari Database (Editorial Pills) -->
        <div class="flex items-center justify-center flex-wrap gap-2.5 sm:gap-3 mb-10 pb-6 border-b border-[var(--menu-border)]" role="tablist">
            @php
                $activeCategories = $dbCategories->filter(function($c) {
                    return (bool) $c->is_active;
                });
            @endphp

            <!-- Tab Semua Menu -->
            <a href="{{ route('menu.all', ['category' => 'all']) }}" 
               role="tab"
               aria-selected="{{ $selectedCategory === 'all' ? 'true' : 'false' }}"
               class="nucomu-sans inline-flex items-center justify-center rounded-full px-5 py-2 text-[12.5px] sm:text-[13px] font-semibold transition-all duration-200 border {{ $selectedCategory === 'all' ? 'bg-[var(--menu-ink)] text-[var(--menu-btn-text)] border-[var(--menu-ink)] shadow-[var(--menu-cta-shadow)]' : 'bg-[var(--menu-white)] text-[var(--menu-charcoal)] border-[var(--menu-border)] hover:border-[var(--menu-hover-border)] hover:text-[var(--menu-ink)]' }}">
                Semua Menu
            </a>

            <!-- Tab Kategori dari Database (Urutan Admin) -->
            @foreach($activeCategories as $catItem)
                @php
                    $isCurrentCatActive = ($selectedCategory === $catItem->slug);
                @endphp
                <a href="{{ route('menu.all', ['category' => $catItem->slug]) }}" 
                   role="tab"
                   aria-selected="{{ $isCurrentCatActive ? 'true' : 'false' }}"
                   class="nucomu-sans inline-flex items-center justify-center rounded-full px-5 py-2 text-[12.5px] sm:text-[13px] font-semibold transition-all duration-200 border {{ $isCurrentCatActive ? 'bg-[var(--menu-ink)] text-[var(--menu-btn-text)] border-[var(--menu-ink)] shadow-[var(--menu-cta-shadow)]' : 'bg-[var(--menu-white)] text-[var(--menu-charcoal)] border-[var(--menu-border)] hover:border-[var(--menu-hover-border)] hover:text-[var(--menu-ink)]' }}">
                    {{ $catItem->name }}
                </a>
            @endforeach
        </div>

        @if(! ($txSettings['is_any_mode_active'] ?? true))
            <div class="nucomu-sans max-w-2xl mx-auto mb-10 p-4 rounded-2xl bg-[var(--menu-white)] border border-[var(--menu-border)] text-[var(--menu-charcoal)] text-center text-xs sm:text-sm shadow-[var(--menu-card-shadow)]">
                <i class="fa-solid fa-circle-info mr-1.5 text-[var(--menu-ink)]"></i>
                Pemesanan online sedang tidak tersedia saat ini. Silakan berkunjung langsung ke kafe kami.
            </div>
        @endif

        <!-- 2 & 3. N-Column Layout (5 Kolom Desktop, 3 Kolom Tablet, 2 Kolom Mobile) -->
        @if(count($filteredMenu) > 0)
            <!-- Source Cards Pool (Rendered in Blade, distributed into N independent vertical columns via JS) -->
            <div id="catalog-cards-pool" style="display: none;" aria-hidden="true">
                @foreach($filteredMenu as $index => $item)
                    @php
                        $itemSlug = \Illuminate\Support\Str::slug($item['id'] ?? $item['name']);
                        $cat = $item['category'] ?? 'coffee';
                        // Tentukan satuan berdasarkan data atau kategori fallback tanpa menambah kolom DB
                        $unit = $item['unit'] ?? match(strtolower($cat)) {
                            'coffee', 'kopi', 'non-coffee', 'non-kopi', 'beverages' => '/cup',
                            'dessert' => '/slice',
                            'snack', 'snacks', 'makanan', 'meals' => '/porsi',
                            default => '/porsi'
                        };
                        $hasOptions = !empty($item['options']);
                        $opt1 = $hasOptions ? ($item['options'][0] ?? null) : null;
                        $opt2 = $hasOptions ? ($item['options'][1] ?? null) : null;
                        $itemStock = isset($item['stock']) ? max(0, (int) $item['stock']) : (($item['is_available'] ?? true) ? 25 : 0);
                        $isAvailable = ($item['is_available'] ?? true) && $itemStock > 0;
                    @endphp
                    <div class="menu-card-wrapper" 
                         data-index="{{ $index }}"
                         data-category="{{ $item['category'] ?? '' }}"
                         data-id="{{ $item['id'] ?? $itemSlug }}"
                         data-menu-id="{{ $item['menu_id'] ?? '' }}"
                         data-name="{{ $item['name'] }}"
                         data-price="{{ $item['price'] }}"
                         data-stock="{{ $itemStock }}">
                        
                        <article class="menu-card {{ !$isAvailable ? 'opacity-65 grayscale-[30%]' : '' }}"
                                 data-card-id="cat-{{ $itemSlug }}-{{ $index }}"
                                 data-id="{{ $item['id'] ?? $itemSlug }}"
                                 data-menu-id="{{ $item['menu_id'] ?? '' }}"
                                 data-name="{{ $item['name'] }}"
                                 data-price="{{ $item['price'] }}"
                                 data-stock="{{ $itemStock }}">
                            
                            <!-- Foto Bulat (Avatar) Menembus Tepi Atas Kartu (Klik untuk melihat foto menu) -->
                            <button type="button"
                                    class="menu-card-avatar"
                                    onclick="openMenuPhotoPreview(this)"
                                    aria-label="Lihat foto {{ $item['name'] }}"
                                    title="Klik untuk melihat foto">
                                <img src="{{ $item['image'] }}" 
                                     alt="{{ $item['name'] }}" 
                                     loading="lazy" 
                                     width="130" 
                                     height="130"
                                     class="w-full h-full object-cover">
                                @if(!$isAvailable)
                                    <span class="absolute inset-0 bg-black/60 text-white font-bold text-[10px] uppercase tracking-wider flex items-center justify-center">
                                        Habis
                                    </span>
                                @endif
                            </button>

                            <!-- Header Trigger: Klik nama/harga kartu untuk buka/tutup detail menu -->
                            <button type="button" 
                                    class="menu-card-header-btn" 
                                    onclick="toggleMenuCard(this.closest('.menu-card'))"
                                    aria-expanded="false"
                                    aria-controls="drawer-cat-{{ $itemSlug }}-{{ $index }}"
                                    title="Klik untuk membuka detail menu {{ $item['name'] }}">

                                <!-- Judul Menu Serif -->
                                <h3 class="menu-card-name" title="{{ $item['name'] }}">
                                    {{ $item['name'] }}
                                </h3>

                                <!-- Baris Harga & Satuan (font-variant-numeric: lining-nums) -->
                                <div class="menu-card-price-row">
                                    <span class="font-editorial-num">{{ $item['price_formatted'] }}</span>
                                    <span class="menu-card-unit">{{ $unit }}</span>
                                </div>
                                @if($isAvailable && $itemStock > 0 && $itemStock <= 5)
                                    <p class="nucomu-sans mt-1.5 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800/70">
                                        <span>Stok tinggal {{ $itemStock }}</span>
                                    </p>
                                @endif
                            </button>

                            <!-- Drawer yang Mengintip Saat Hover (18px) dan Terbuka Penuh Saat Klik -->
                            <div id="drawer-cat-{{ $itemSlug }}-{{ $index }}" 
                                 class="menu-card-drawer" 
                                 onclick="event.stopPropagation()">
                                
                                <!-- Garis Pemisah Tipis (Mengintip saat Hover) -->
                                <div class="menu-card-divider"></div>

                                <!-- Isi Menu (Opsi Varian / Deskripsi Singkat + Tombol Add to Cart) -->
                                <div class="menu-card-drawer-content">
                                    @if($hasOptions)
                                        <div class="options-columns mb-3">
                                            @if($opt1)
                                            <div>
                                                <span class="option-group-title">{{ $opt1['title'] }}</span>
                                                <div class="space-y-0.5">
                                                    @foreach($opt1['choices'] as $cIdx => $choice)
                                                        <label class="radio-pill-label">
                                                            <input type="radio" 
                                                                   name="opt1_cat_{{ $itemSlug }}_{{ $index }}" 
                                                                   value="{{ $choice }}" 
                                                                   {{ $cIdx === 0 ? 'checked' : '' }}>
                                                            <span class="truncate">{{ $choice }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                            @endif

                                            @if($opt2)
                                            <div>
                                                <span class="option-group-title">{{ $opt2['title'] }}</span>
                                                <div class="space-y-0.5">
                                                    @foreach($opt2['choices'] as $cIdx => $choice)
                                                        <label class="radio-pill-label">
                                                            <input type="radio" 
                                                                   name="opt2_cat_{{ $itemSlug }}_{{ $index }}" 
                                                                   value="{{ $choice }}" 
                                                                   {{ $cIdx === 0 ? 'checked' : '' }}>
                                                            <span class="truncate">{{ $choice }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    @else
                                        <!-- Menu Tanpa Varian: Deskripsi singkat maks 2 baris -->
                                        <p class="menu-card-desc">
                                            {{ $item['short_info'] ?? 'Sajian autentik barista pilihan Nucomu Cafe.' }}
                                        </p>
                                    @endif

                                    @if($txSettings['is_any_mode_active'] ?? true)
                                        @if($isAvailable)
                                            <button type="button" 
                                                    onclick="submitMenuCardOrder(this.closest('.menu-card'), '{{ addslashes($item['name']) }}', '{{ $item['price_formatted'] }}')"
                                                    class="btn-add-cart"
                                                    aria-label="Tambah {{ $item['name'] }} ke Keranjang">
                                                <span class="material-symbols-outlined text-sm">shopping_cart</span>
                                                <span>+ Add to Cart</span>
                                            </button>
                                        @else
                                            <button type="button" disabled class="btn-add-cart disabled">
                                                <span>Menu Habis</span>
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </div>

                        </article>
                    </div>
                @endforeach
            </div>

            <!-- Dynamic N-Column Flex Container -->
            <div id="catalog-columns-container" class="menu-columns-container pt-16 pb-16">
                <!-- Distributed dynamically into N columns by script -->
            </div>

            <!-- Inline Distribution Trigger -->
            <script>
                if (typeof window.distributeMenuCards === 'function') {
                    window.distributeMenuCards('catalog-cards-pool', 'catalog-columns-container');
                } else {
                    document.addEventListener('DOMContentLoaded', function() {
                        if (typeof window.distributeMenuCards === 'function') {
                            window.distributeMenuCards('catalog-cards-pool', 'catalog-columns-container');
                        }
                    });
                }
            </script>

            <!-- Noscript Fallback -->
            <noscript>
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-x-4 sm:gap-x-6 gap-y-24 sm:gap-y-28 pt-16 pb-16">
                    @foreach($filteredMenu as $index => $item)
                        @php
                            $itemSlug = \Illuminate\Support\Str::slug($item['id'] ?? $item['name']);
                            $cat = $item['category'] ?? 'coffee';
                            $unit = $item['unit'] ?? match(strtolower($cat)) {
                                'coffee', 'kopi', 'non-coffee', 'non-kopi', 'beverages' => '/cup',
                                'dessert' => '/slice',
                                'snack', 'snacks', 'makanan', 'meals' => '/porsi',
                                default => '/porsi'
                            };
                            $isAvailable = $item['is_available'] ?? true;
                        @endphp
                        <div class="menu-card">
                            <div class="menu-card-avatar">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                            </div>
                            <h3 class="menu-card-name">{{ $item['name'] }}</h3>
                            <div class="menu-card-price-row">
                                <span class="font-editorial-num">{{ $item['price_formatted'] }}</span>
                                <span class="menu-card-unit">{{ $unit }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </noscript>
        @else
            <!-- Empty State -->
            <div class="text-center py-16 bg-[var(--menu-white)] border border-[var(--menu-border)] rounded-2xl max-w-xl mx-auto p-8 shadow-[var(--menu-card-shadow)] my-10">
                <span class="material-symbols-outlined text-[var(--menu-muted)] text-5xl mb-3">coffee</span>
                <h3 class="nucomu-catalog-title text-2xl sm:text-3xl font-semibold text-[var(--menu-ink)]" style="font-size: clamp(24px, 2.5vw, 30px);">Menu Belum Tersedia</h3>
                <p class="nucomu-sans text-xs sm:text-[13px] text-[var(--menu-muted)] mt-1.5 leading-relaxed">
                    Daftar sajian untuk kategori ini sedang disiapkan oleh barista kami.
                </p>
                <a href="{{ route('menu.all', ['category' => 'all']) }}" class="nucomu-sans mt-5 inline-flex items-center gap-1.5 rounded-full bg-[var(--menu-ink)] hover:bg-[var(--menu-charcoal)] text-[var(--menu-btn-text)] px-5 py-2 text-xs font-semibold transition-colors">
                    <span>Kembali ke Semua Menu</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
