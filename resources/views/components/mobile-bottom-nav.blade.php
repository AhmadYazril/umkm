@php
    $isHomeRoute = request()->routeIs('home') || request()->is('/');
    $showBottomNav = $isHomeRoute || request()->routeIs('menu', 'menu.*', 'gallery', 'gallery.*', 'services', 'contact', 'facilities', 'reservation', 'reservation.*', 'events');

    $activeTab = match (true) {
        request()->routeIs('menu', 'menu.*') || request()->is('menu/*', 'daftar-menu') => 'menu',
        request()->routeIs('gallery', 'gallery.*', 'events') || request()->is('galeri/*', 'event/*') => 'galeri',
        request()->routeIs('services', 'reservation', 'reservation.*') || request()->is('layanan', 'reservasi', 'reservasi/*') => 'layanan',
        request()->routeIs('contact', 'facilities') || request()->is('kontak', 'fasilitas') => 'info',
        default => in_array(request()->query('tab'), ['home', 'menu', 'galeri', 'layanan', 'info'], true)
            ? request()->query('tab')
            : 'home',
    };

    $bottomNavItems = [
        [
            'key' => 'home',
            'label' => 'Home',
            'aria' => 'Halaman Home',
            'url' => route('home'),
            'icon' => '<svg class="mobile-bottom-nav-svg w-[19px] h-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>',
        ],
        [
            'key' => 'menu',
            'label' => 'Menu',
            'aria' => 'Halaman Menu',
            'url' => route('home', ['tab' => 'menu']),
            'icon' => '<svg class="mobile-bottom-nav-svg w-[19px] h-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/></svg>',
        ],
        [
            'key' => 'galeri',
            'label' => 'Galeri',
            'aria' => 'Halaman Galeri dan Ulasan',
            'url' => route('home', ['tab' => 'galeri']),
            'icon' => '<svg class="mobile-bottom-nav-svg w-[19px] h-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>',
        ],
        [
            'key' => 'layanan',
            'label' => 'Layanan',
            'aria' => 'Halaman Layanan dan Reservasi',
            'url' => route('home', ['tab' => 'layanan']),
            'icon' => '<svg class="mobile-bottom-nav-svg w-[19px] h-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 20a1 1 0 0 1-1-1v-1a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v1a1 1 0 0 1-1 1Z"/><path d="M20 16a8 8 0 1 0-16 0"/><path d="M12 4v4"/><path d="M10 4h4"/></svg>',
        ],
        [
            'key' => 'info',
            'label' => 'Info',
            'aria' => 'Halaman Info Lokasi dan Kontak',
            'url' => route('home', ['tab' => 'info']),
            'icon' => '<svg class="mobile-bottom-nav-svg w-[19px] h-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>',
        ],
    ];
@endphp

@if($showBottomNav)
<nav id="mobile-bottom-nav"
     aria-label="Navigasi Utama Mobile"
     data-home-route="{{ route('home') }}"
     class="mobile-bottom-nav md:hidden fixed bottom-0 left-0 right-0 z-40">
    <div class="mobile-bottom-nav-inner relative grid grid-cols-5 items-center w-full max-w-[28rem] mx-auto px-1.5">
        <span id="mobile-bottom-nav-indicator" class="mobile-bottom-nav-pill" aria-hidden="true"></span>
        @foreach($bottomNavItems as $item)
            @php $isActive = $activeTab === $item['key']; @endphp
            <a href="{{ $item['url'] }}"
               data-mobile-tab="{{ $item['key'] }}"
               data-tab-index="{{ $loop->index }}"
               @if($isActive) aria-current="page" @endif
               aria-label="{{ $item['aria'] }}"
               class="mobile-bottom-nav-item {{ $isActive ? 'is-active' : '' }} relative z-10 min-h-[54px] min-w-0 flex flex-col items-center justify-center gap-1 py-1.5 px-0.5 select-none">
                <span class="mobile-bottom-nav-icon-wrap relative inline-flex items-center justify-center w-[44px] h-[28px] rounded-[14px]">
                    {!! $item['icon'] !!}
                </span>
                <span class="mobile-bottom-nav-label font-body text-[10.5px] leading-none tracking-[0.01em] whitespace-nowrap max-w-full">
                    {{ $item['label'] }}
                </span>
            </a>
        @endforeach
    </div>
</nav>
@endif
