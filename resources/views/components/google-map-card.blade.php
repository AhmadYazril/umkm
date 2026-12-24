@props([
    'mapsEmbedSrc',
    'mapsDirectUrl',
    'address' => 'Jl. Mayor Sujadi, Manggisan, Plosokandang, Kec. Kedungwaru, Kabupaten Tulungagung, Jawa Timur 66221',
    'radiusPreset' => 'home',
])

@php
    $isHome = $radiusPreset === 'home';
    $backplateRadius = $isHome
        ? 'rounded-[2.25rem] sm:rounded-[2.75rem] lg:rounded-[3rem]'
        : 'rounded-[34px] sm:rounded-[42px] lg:rounded-[46px]';
    $shellRadius = $isHome
        ? 'rounded-[2rem] sm:rounded-[2.5rem] lg:rounded-[2.75rem]'
        : 'rounded-[30px] sm:rounded-[38px] lg:rounded-[42px]';
    $cardRadius = $isHome
        ? 'rounded-[1.825rem] sm:rounded-[2.325rem] lg:rounded-[2.575rem]'
        : 'rounded-[27px] sm:rounded-[35px] lg:rounded-[39px]';
    $viewportRadius = $isHome
        ? 'rounded-[1.25rem] sm:rounded-[1.65rem] lg:rounded-[1.85rem]'
        : 'rounded-[19px] sm:rounded-[26px] lg:rounded-[29px]';
@endphp

@once
<style>
    .nu-map-frame-wrap {
        --map-backplate: #D6D6D8;
        --map-border-base: rgba(24, 24, 27, 0.14);
        --map-cursor-glow: rgba(24, 24, 27, 0.42);
        --map-cursor-accent: rgba(24, 24, 27, 0.16);
        --map-badge-bg: rgba(255, 255, 255, 0.97);
        --map-badge-border: rgba(24, 24, 27, 0.1);
        --map-badge-shadow: 0 14px 32px -8px rgba(0, 0, 0, 0.18), 0 4px 12px -4px rgba(0, 0, 0, 0.08);
        --map-rx: 0deg;
        --map-ry: 0deg;
        --map-px: 0px;
        --map-py: 0px;
        --map-mx: 50%;
        --map-my: 50%;
        --map-glow-opacity: 0;
    }

    [data-theme="dark"] .nu-map-frame-wrap,
    .dark .nu-map-frame-wrap {
        --map-backplate: #1F1F23;
        --map-border-base: rgba(255, 255, 255, 0.16);
        --map-cursor-glow: rgba(255, 255, 255, 0.55);
        --map-cursor-accent: rgba(255, 255, 255, 0.22);
        --map-badge-bg: rgba(24, 24, 27, 0.94);
        --map-badge-border: rgba(255, 255, 255, 0.14);
        --map-badge-shadow: 0 18px 36px -8px rgba(0, 0, 0, 0.72);
    }

    .nu-map-stage-3d {
        perspective: 1200px;
    }

    .nu-map-backplate {
        background-color: var(--map-backplate);
        border: 1px solid var(--map-border-base);
        box-shadow: 0 22px 48px -18px rgba(0, 0, 0, 0.2);
        transform: translate3d(calc(var(--map-px) * -1.35), calc(var(--map-py) * -1.35), 0) rotate(-2.5deg);
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.3s ease;
        will-change: transform;
    }

    .nu-map-border-shell {
        background-color: var(--map-border-base);
        transform: perspective(1200px) rotateX(var(--map-rx)) rotateY(var(--map-ry)) translate3d(calc(var(--map-px) * 0.45), calc(var(--map-py) * 0.45), 0);
        transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
        will-change: transform;
    }

    .nu-map-cursor-sheen {
        opacity: var(--map-glow-opacity);
        background:
            radial-gradient(260px circle at var(--map-mx) var(--map-my), var(--map-cursor-glow), transparent 70%),
            radial-gradient(420px circle at var(--map-mx) var(--map-my), var(--map-cursor-accent), transparent 75%);
        transition: opacity 0.25s ease;
    }

    .nu-map-corner-badge {
        background-color: var(--map-badge-bg);
        border-color: var(--map-badge-border);
        box-shadow: var(--map-badge-shadow);
        transform: translate3d(calc(var(--map-px) * 0.85), calc(var(--map-py) * 0.85), 0);
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }

    .nu-map-pin-badge {
        transform: translate3d(calc(var(--map-px) * 1.1), calc(var(--map-py) * 1.1), 0);
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }

    .nu-map-pin-badge:hover {
        transform: translate3d(calc(var(--map-px) * 1.1), calc(var(--map-py) * 1.1), 0) scale(1.08);
    }

    .nu-map-pin-badge:active {
        transform: translate3d(calc(var(--map-px) * 1.1), calc(var(--map-py) * 1.1), 0) scale(0.95);
    }

    @media (prefers-reduced-motion: reduce) {
        .nu-map-backplate {
            transform: rotate(-2.5deg);
            transition: none;
        }
        .nu-map-border-shell,
        .nu-map-corner-badge,
        .nu-map-pin-badge {
            transform: none;
            transition: none;
        }
        .nu-map-cursor-sheen {
            display: none;
        }
    }
    @media (max-width: 767px) {
        .nu-map-frame-wrap {
            margin-top: 0.75rem !important;
            margin-bottom: 0 !important;
        }
        .nu-map-border-shell {
            background-color: #E5E4E0 !important;
            padding: 1px !important;
            border-radius: 12px !important;
            box-shadow: none !important;
            transform: none !important;
        }
        .nu-map-card-inner {
            padding: 0 !important;
            border-radius: 11px !important;
            background-color: #F6F5F1 !important;
        }
        .nu-map-viewport-box {
            height: auto !important;
            aspect-ratio: 16 / 10;
            min-height: 190px;
            max-height: 224px;
            border-radius: 11px !important;
            border: 0 !important;
            box-shadow: none !important;
        }
        #contact-google-map-iframe {
            border-radius: 11px !important;
        }
    }
</style>
@endonce

<div class="relative w-full max-w-[35rem] sm:max-w-[36.875rem] lg:max-w-[38.75rem] mx-auto mt-7 mb-5 sm:mt-9 sm:mb-6 nu-map-frame-wrap contact-map-perspective-wrap contact-map-zoom-target"
     id="contact-map-container">

    <div class="relative nu-map-stage-3d">
        <!-- Ambient Glow (Desktop Only) -->
        <div class="hidden md:block absolute -inset-6 sm:-inset-8 rounded-[3rem] pointer-events-none -z-10"
             style="background: var(--glow); filter: blur(30px);"
             aria-hidden="true"></div>

        <!-- Larger Tilted Layered Backplate Frame (Desktop Only) -->
        <div class="nu-map-backplate hidden md:block absolute -inset-2 sm:-inset-3 {{ $backplateRadius }} pointer-events-none z-0"
             aria-hidden="true"></div>

        <!-- Top-Left Brand Corner Badge (Desktop Only) -->
        <div class="nu-map-corner-badge hidden md:flex absolute -top-6 -left-3 sm:-top-7 sm:-left-4 z-20 w-14 h-14 sm:w-16 sm:h-16 rounded-2xl border backdrop-blur-md flex-col items-center justify-center gap-1 pointer-events-none select-none"
             aria-hidden="true">
            <img src="{{ asset('images/nucomu/nucomu_logo_icon.png') }}"
                 alt=""
                 class="w-5 h-5 sm:w-6 sm:h-6 object-contain dark:brightness-0 dark:invert">
            <span class="text-[7px] sm:text-[8px] font-bold tracking-[0.2em] uppercase text-[var(--text)] leading-none">
                NUCOMU
            </span>
        </div>

        <!-- Cursor-Reactive Border Shell (Desktop Thick Frame | Mobile Quiet 1px Hairline) -->
        <div class="nu-map-border-shell relative z-10 w-full {{ $shellRadius }} p-[4px] overflow-hidden shadow-[var(--shadow)]">
            <!-- Cursor-Following Spotlight Sheen Along Border -->
            <div class="nu-map-cursor-sheen hidden md:block absolute inset-0 pointer-events-none z-0" aria-hidden="true"></div>

            <div id="contact-google-map-card"
                 class="nu-map-card-inner relative z-10 block w-full {{ $cardRadius }} p-3.5 sm:p-4 lg:p-5 bg-[var(--surface-solid)]">

                <div class="nu-map-viewport-box relative w-full h-[290px] sm:h-auto sm:aspect-[16/10] {{ $viewportRadius }} overflow-hidden bg-[var(--media-bg)] border border-[var(--border-soft)] shadow-inner">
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

        <!-- Bottom-Right Circular Pin Shortcut Badge (Desktop Only) -->
        <a href="{{ $mapsDirectUrl }}"
           target="_blank"
           rel="noopener noreferrer"
           class="nu-map-pin-badge hidden md:flex absolute -bottom-4 -right-3 sm:-bottom-5 sm:-right-4 z-20 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] border-[3px] border-[var(--surface-solid)] shadow-xl items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--field-focus)]"
           title="Buka Nucomu Cafe di Google Maps"
           aria-label="Buka lokasi Nucomu Cafe di Google Maps">
            <svg class="w-5 h-5 sm:w-6 sm:h-6 relative" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </a>
    </div>

    <!-- Bottom CTA & Desktop Address Bar -->
    <div class="mt-4 md:mt-6 px-0 md:px-3 flex flex-wrap sm:flex-nowrap items-center justify-start md:justify-between gap-2 text-xs sm:text-[0.8125rem] text-[var(--text-muted)] font-body">
        <div class="hidden md:flex items-center gap-1.5">
            <svg class="w-4 h-4 text-[var(--text)] shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
            </svg>
            <span class="font-medium text-[var(--text)]">{{ $address }}</span>
        </div>
        <a href="{{ $mapsDirectUrl }}"
           id="btn-mobile-maps-cta"
           target="_blank"
           rel="noopener noreferrer"
           class="min-h-[44px] inline-flex items-center gap-2 px-5 py-2.5 md:p-0 rounded-full md:rounded-none bg-[#191919] md:bg-transparent text-[#FAFAF9] md:text-[var(--text)] text-[12.5px] md:text-xs sm:text-[0.8125rem] font-medium md:font-semibold hover:bg-[#30302D] md:hover:bg-transparent md:hover:opacity-75 transition-all duration-250 active:scale-[0.98] group/petunjuk shrink-0">
            <span class="md:hidden">Buka di Google Maps</span>
            <span class="hidden md:inline group-hover/petunjuk:underline">Petunjuk Arah</span>
            <svg class="w-3.5 h-3.5 group-hover/petunjuk:translate-x-1 transition-transform duration-250" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>
</div>

@once
<script>
    (function() {
        const initCursorMapBorder = function() {
            const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const finePointer = !window.matchMedia || window.matchMedia('(pointer: fine)').matches;
            if (reducedMotion || !finePointer) return;

            const containers = document.querySelectorAll('.nu-map-frame-wrap');
            containers.forEach(function(container) {
                if (container.dataset.cursorMapInit === '1') return;
                container.dataset.cursorMapInit = '1';

                const stage = container.closest('section') || container;
                const borderShell = container.querySelector('.nu-map-border-shell');
                let rafId = null;

                const resetVars = function() {
                    if (rafId) cancelAnimationFrame(rafId);
                    rafId = requestAnimationFrame(function() {
                        container.style.setProperty('--map-rx', '0deg');
                        container.style.setProperty('--map-ry', '0deg');
                        container.style.setProperty('--map-px', '0px');
                        container.style.setProperty('--map-py', '0px');
                        container.style.setProperty('--map-glow-opacity', '0');
                    });
                };

                stage.addEventListener('mousemove', function(e) {
                    const rect = (borderShell || container).getBoundingClientRect();
                    if (!rect.width || !rect.height) return;

                    const normX = Math.max(-1, Math.min(1, ((e.clientX - (rect.left + rect.width / 2)) / (rect.width / 2))));
                    const normY = Math.max(-1, Math.min(1, ((e.clientY - (rect.top + rect.height / 2)) / (rect.height / 2))));
                    const localX = e.clientX - rect.left;
                    const localY = e.clientY - rect.top;

                    if (rafId) cancelAnimationFrame(rafId);
                    rafId = requestAnimationFrame(function() {
                        const tiltMax = 4.2;
                        const shiftMax = 7;
                        container.style.setProperty('--map-rx', (-normY * tiltMax).toFixed(2) + 'deg');
                        container.style.setProperty('--map-ry', (normX * tiltMax).toFixed(2) + 'deg');
                        container.style.setProperty('--map-px', (normX * shiftMax).toFixed(2) + 'px');
                        container.style.setProperty('--map-py', (normY * shiftMax).toFixed(2) + 'px');
                        container.style.setProperty('--map-mx', localX.toFixed(1) + 'px');
                        container.style.setProperty('--map-my', localY.toFixed(1) + 'px');
                        container.style.setProperty('--map-glow-opacity', '1');
                    });
                });

                stage.addEventListener('mouseleave', resetVars);
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCursorMapBorder);
        } else {
            initCursorMapBorder();
        }
    })();
</script>
@endonce
