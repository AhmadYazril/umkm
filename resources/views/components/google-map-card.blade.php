@props([
    'mapsEmbedSrc',
    'mapsDirectUrl',
    'address' => 'Jl. Mayor Sujadi, Manggisan, Plosokandang, Kec. Kedungwaru, Kabupaten Tulungagung, Jawa Timur 66221',
    'radiusPreset' => 'home',
])

@php
    $isHome = $radiusPreset === 'home';
    $backplateRadius = $isHome
        ? 'rounded-[2rem] sm:rounded-[2.5rem] lg:rounded-[2.75rem]'
        : 'rounded-[30px] sm:rounded-[38px] lg:rounded-[42px]';
    $shellRadius = $isHome
        ? 'rounded-[1.875rem] sm:rounded-[2.375rem] lg:rounded-[2.625rem]'
        : 'rounded-[28px] sm:rounded-[36px] lg:rounded-[40px]';
    $cardRadius = $isHome
        ? 'rounded-[1.7rem] sm:rounded-[2.2rem] lg:rounded-[2.45rem]'
        : 'rounded-[25px] sm:rounded-[33px] lg:rounded-[37px]';
    $viewportRadius = $isHome
        ? 'rounded-[1.35rem] sm:rounded-[1.8rem] lg:rounded-[2rem]'
        : 'rounded-[21px] sm:rounded-[29px] lg:rounded-[31px]';
@endphp

@once
<style>
    .nu-map-frame-wrap {
        --map-backplate: #DCDCDC;
        --map-border-base: rgba(24, 24, 27, 0.14);
        --map-beam-primary: rgba(24, 24, 27, 0.78);
        --map-beam-secondary: rgba(16, 185, 129, 0.55);
        --map-beam-highlight: rgba(255, 255, 255, 0.92);
        --map-badge-bg: rgba(255, 255, 255, 0.96);
        --map-badge-border: rgba(24, 24, 27, 0.1);
        --map-badge-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.18), 0 4px 10px -4px rgba(0, 0, 0, 0.08);
    }

    [data-theme="dark"] .nu-map-frame-wrap,
    .dark .nu-map-frame-wrap {
        --map-backplate: #1E1E22;
        --map-border-base: rgba(255, 255, 255, 0.14);
        --map-beam-primary: rgba(255, 255, 255, 0.85);
        --map-beam-secondary: rgba(52, 211, 153, 0.58);
        --map-beam-highlight: rgba(255, 255, 255, 1);
        --map-badge-bg: rgba(24, 24, 27, 0.94);
        --map-badge-border: rgba(255, 255, 255, 0.14);
        --map-badge-shadow: 0 16px 34px -8px rgba(0, 0, 0, 0.72);
    }

    .nu-map-backplate {
        background-color: var(--map-backplate);
        border: 1px solid var(--map-border-base);
        transform: rotate(-2.2deg) scale(1.015);
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.3s ease;
    }

    .nu-map-frame-wrap:hover .nu-map-backplate {
        transform: rotate(-3deg) scale(1.022);
    }

    .nu-map-border-shell {
        background-color: var(--map-border-base);
    }

    .nu-map-border-shell::before {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 170%;
        aspect-ratio: 1 / 1;
        transform: translate(-50%, -50%) rotate(25deg);
        background: conic-gradient(
            from 0deg,
            transparent 0deg 215deg,
            var(--map-beam-secondary) 265deg,
            var(--map-beam-primary) 315deg,
            var(--map-beam-highlight) 340deg,
            transparent 360deg
        );
        pointer-events: none;
        z-index: 0;
        will-change: transform;
    }

    .nu-map-corner-badge {
        background-color: var(--map-badge-bg);
        border-color: var(--map-badge-border);
        box-shadow: var(--map-badge-shadow);
    }

    @keyframes nuMapBorderOrbit {
        0% {
            transform: translate(-50%, -50%) rotate(0deg);
        }
        100% {
            transform: translate(-50%, -50%) rotate(360deg);
        }
    }

    @keyframes nuMapBackplateFloat {
        0% {
            transform: rotate(-2.4deg) translate3d(0, 0, 0) scale(1.015);
        }
        100% {
            transform: rotate(-1.5deg) translate3d(2px, -3px, 0) scale(1.02);
        }
    }

    @keyframes nuMapBadgeFloat {
        0% {
            transform: translate3d(0, 0, 0);
        }
        100% {
            transform: translate3d(0, -4px, 0);
        }
    }

    @media (prefers-reduced-motion: no-preference) {
        .nu-map-border-shell::before {
            animation: nuMapBorderOrbit 5.5s linear infinite;
        }

        .nu-map-frame-wrap:hover .nu-map-border-shell::before {
            animation-duration: 3.4s;
        }

        .nu-map-backplate {
            animation: nuMapBackplateFloat 7s ease-in-out infinite alternate;
        }

        .nu-map-corner-badge--float {
            animation: nuMapBadgeFloat 4.8s ease-in-out infinite alternate;
        }

        .nu-map-corner-badge--float-delayed {
            animation: nuMapBadgeFloat 5.4s ease-in-out -2.2s infinite alternate;
        }
    }
</style>
@endonce

<div class="relative w-full max-w-[35rem] sm:max-w-[36.875rem] lg:max-w-[38.75rem] mx-auto mt-6 mb-4 sm:mt-8 sm:mb-5 nu-map-frame-wrap contact-map-perspective-wrap contact-map-zoom-target"
     id="contact-map-container">

    <div class="relative">
        <!-- Ambient Glow -->
        <div class="absolute -inset-4 sm:-inset-6 rounded-[2.75rem] pointer-events-none -z-10"
             style="background: var(--glow); filter: blur(28px);"
             aria-hidden="true"></div>

        <!-- Tilted Layered Backplate Frame -->
        <div class="nu-map-backplate absolute inset-0 {{ $backplateRadius }} pointer-events-none z-0"
             aria-hidden="true"></div>

        <!-- Top-Left Brand Corner Badge -->
        <div class="nu-map-corner-badge nu-map-corner-badge--float absolute -top-7 -left-2 sm:-top-8 sm:-left-3 z-20 w-12 h-12 sm:w-14 sm:h-14 rounded-2xl border backdrop-blur-md flex flex-col items-center justify-center gap-0.5 pointer-events-none select-none"
             aria-hidden="true">
            <img src="{{ asset('images/nucomu/nucomu_logo_icon.png') }}"
                 alt=""
                 class="w-4 h-4 sm:w-5 sm:h-5 object-contain dark:brightness-0 dark:invert">
            <span class="text-[7px] sm:text-[8px] font-bold tracking-[0.2em] uppercase text-[var(--text)] leading-none">
                NUCOMU
            </span>
        </div>

        <!-- Top-Right Location Pill Badge -->
        <div class="nu-map-corner-badge nu-map-corner-badge--float-delayed absolute -top-5 right-3 sm:-top-6 sm:right-5 z-20 px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-2xl border backdrop-blur-md pointer-events-none select-none max-w-[14rem] sm:max-w-none"
             aria-hidden="true">
            <span class="block text-[7px] sm:text-[8px] font-bold tracking-[0.18em] uppercase text-[var(--text-muted)] leading-tight">
                LOKASI / TULUNGAGUNG
            </span>
            <span class="block text-[10px] sm:text-[11px] font-bold text-[var(--text)] leading-snug truncate">
                Plosokandang, Kedungwaru
            </span>
        </div>

        <!-- Animated Orbiting Border Shell -->
        <div class="nu-map-border-shell relative z-10 w-full {{ $shellRadius }} p-[3px] overflow-hidden shadow-[var(--shadow)]">
            <div id="contact-google-map-card"
                 class="relative z-10 block w-full {{ $cardRadius }} p-2 sm:p-2.5 bg-[var(--surface-solid)]">

                <div class="relative w-full h-[290px] sm:h-auto sm:aspect-[16/10] {{ $viewportRadius }} overflow-hidden bg-[var(--media-bg)] shadow-inner">
                    <!-- Loading Placeholder Behind Iframe -->
                    <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-[var(--text-muted)] pointer-events-none z-0" aria-hidden="true">
                        <svg class="w-6 h-6 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="text-xs font-medium tracking-wide">Memuat Google Maps...</span>
                    </div>

                    <iframe
                        id="contact-google-map-iframe"
                        src="{{ $mapsEmbedSrc }}"
                        title="Peta Lokasi Nucomu Cafe di Google Maps"
                        class="relative z-10 w-full h-full border-0 block {{ $viewportRadius }}"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>

            </div>
        </div>

        <!-- Bottom-Right Circular Pin Shortcut Badge -->
        <a href="{{ $mapsDirectUrl }}"
           target="_blank"
           rel="noopener noreferrer"
           class="absolute -bottom-3.5 -right-2 sm:-bottom-4 sm:-right-3 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] border-2 border-[var(--surface-solid)] shadow-xl flex items-center justify-center transition-transform duration-300 hover:scale-110 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)]"
           title="Buka Nucomu Cafe di Google Maps"
           aria-label="Buka lokasi Nucomu Cafe di Google Maps">
            <span class="relative flex items-center justify-center">
                <span class="absolute -inset-1.5 rounded-full bg-emerald-500/25 animate-ping motion-reduce:hidden" aria-hidden="true"></span>
                <svg class="w-5 h-5 relative" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </span>
        </a>
    </div>

    <!-- Bottom Address & Directions Quick Bar -->
    <div class="mt-5 px-2 sm:px-3 flex flex-wrap sm:flex-nowrap items-center justify-between gap-2 text-xs sm:text-[0.8125rem] text-[var(--text-muted)] font-body">
        <div class="flex items-center gap-1.5">
            <svg class="w-4 h-4 text-[var(--text)] shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
            </svg>
            <span class="font-medium text-[var(--text)]">{{ $address }}</span>
        </div>
        <a href="{{ $mapsDirectUrl }}"
           target="_blank"
           rel="noopener noreferrer"
           class="inline-flex items-center gap-1 text-xs sm:text-[0.8125rem] font-semibold text-[var(--text)] hover:opacity-75 transition-opacity group/petunjuk shrink-0">
            <span class="group-hover/petunjuk:underline">Petunjuk Arah</span>
            <svg class="w-3.5 h-3.5 group-hover/petunjuk:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>
</div>
