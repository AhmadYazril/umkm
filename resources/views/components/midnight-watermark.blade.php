@props([
    'variant' => 'dark', // 'dark' (for dark #global-footer) | 'auto' (adapts to light/dark page theme)
    'divider' => true,
])

@php
    $isAuto = $variant === 'auto';
    $gradId = 'mt-' . \Illuminate\Support\Str::random(6);
    $defaultClasses = $divider
        ? 'mt-5 md:mt-6 pt-5 md:pt-6 relative flex flex-col items-center justify-center text-center select-none'
        : 'relative flex flex-col items-center justify-center text-center select-none';
@endphp

<div {{ $attributes->merge(['class' => $defaultClasses]) }}
     aria-label="Watermark Midnight Team">
    @if($divider)
        {{-- Delicate Gradient Hairline Divider --}}
        <div class="w-full max-w-xs sm:max-w-sm h-px mb-5 md:mb-6 {{ $isAuto ? 'bg-gradient-to-r from-transparent via-zinc-900/12 dark:via-white/12 to-transparent' : 'bg-gradient-to-r from-transparent via-white/12 to-transparent' }}"
             aria-hidden="true"></div>
    @endif

    {{-- Aesthetic Centered Watermark: Official Midnight Team Logo on Top, "Midnight Team" Below --}}
    <div class="group/mt relative inline-flex flex-col items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1 sm:py-1.5 rounded-2xl transition-all duration-500 opacity-85 hover:opacity-100">
        {{-- Subtle Midnight Ambient Glow Behind Logo --}}
        <span class="pointer-events-none absolute -top-1 left-1/2 -translate-x-1/2 w-14 h-14 rounded-full blur-xl transition-all duration-500 {{ $isAuto ? 'bg-sky-500/10 dark:bg-sky-400/15 group-hover/mt:bg-sky-500/20 dark:group-hover/mt:bg-sky-400/25' : 'bg-sky-400/12 group-hover/mt:bg-sky-400/25' }}"
              aria-hidden="true"></span>

        {{-- Official Midnight Team Crescent + 3D M Logo (Top) --}}
        <div class="relative z-10 w-9 h-9 sm:w-10 sm:h-10 transition-transform duration-500 ease-out motion-safe:group-hover/mt:scale-105 motion-safe:group-hover/mt:-translate-y-0.5 drop-shadow-[0_4px_14px_rgba(59,130,246,0.28)]">
            <svg class="w-full h-full overflow-visible" viewBox="0 0 82 82" width="40" height="40" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo Midnight Team">
                <defs>
                    <linearGradient id="{{ $gradId }}-crescGrad" x1="18" y1="12" x2="62" y2="70" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#89D4FF"/>
                        <stop offset="26%" stop-color="#3C91EC"/>
                        <stop offset="58%" stop-color="#194FA3"/>
                        <stop offset="85%" stop-color="#0B275C"/>
                        <stop offset="100%" stop-color="#06173B"/>
                    </linearGradient>

                    <linearGradient id="{{ $gradId }}-crescRim" x1="30" y1="11" x2="24" y2="58" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#DFF4FF" stop-opacity="0.95"/>
                        <stop offset="45%" stop-color="#7CC8FF" stop-opacity="0.65"/>
                        <stop offset="100%" stop-color="#2268C7" stop-opacity="0"/>
                    </linearGradient>

                    <linearGradient id="{{ $gradId }}-mLeftStem" x1="25" y1="26" x2="36" y2="57" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#05173D"/>
                        <stop offset="52%" stop-color="#0A2861"/>
                        <stop offset="100%" stop-color="#14408A"/>
                    </linearGradient>

                    <linearGradient id="{{ $gradId }}-mLeftDiag" x1="30" y1="20" x2="47" y2="41" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#4A97EA"/>
                        <stop offset="38%" stop-color="#2364C0"/>
                        <stop offset="78%" stop-color="#0D2F6E"/>
                        <stop offset="100%" stop-color="#061942"/>
                    </linearGradient>

                    <linearGradient id="{{ $gradId }}-mRightStem" x1="66" y1="26" x2="66" y2="59" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#103E8A"/>
                        <stop offset="32%" stop-color="#2B7AD9"/>
                        <stop offset="72%" stop-color="#6EBFF9"/>
                        <stop offset="100%" stop-color="#ADE0FF"/>
                    </linearGradient>

                    <linearGradient id="{{ $gradId }}-mRightDiag" x1="66" y1="20" x2="45" y2="49" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#A1DCFF"/>
                        <stop offset="34%" stop-color="#53AEFA"/>
                        <stop offset="74%" stop-color="#267EE2"/>
                        <stop offset="100%" stop-color="#1860C2"/>
                    </linearGradient>

                    <linearGradient id="{{ $gradId }}-ribbonShine" x1="66" y1="21" x2="43" y2="43" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#E6F7FF" stop-opacity="0.82"/>
                        <stop offset="60%" stop-color="#8AD4FF" stop-opacity="0.35"/>
                        <stop offset="100%" stop-color="#3B93EE" stop-opacity="0"/>
                    </linearGradient>
                </defs>

                <!-- 1. OUTER CRESCENT MOON -->
                <path d="
                    M 35.5 10.2
                    C 19.2 13.4, 9.8 27.6, 10.4 43.2
                    C 11.1 60.4, 25.4 73.2, 43.4 73.0
                    C 56.4 72.8, 67.2 65.4, 72.6 54.6
                    C 66.2 61.8, 56.2 65.6, 45.4 64.6
                    C 30.2 63.2, 19.6 51.0, 20.4 36.2
                    C 21.1 24.4, 27.0 15.4, 35.5 10.2 Z
                " fill="url(#{{ $gradId }}-crescGrad)"/>

                <!-- Crescent Inner Specular Rim Highlight -->
                <path d="
                    M 34.4 10.8
                    C 25.0 16.0, 18.6 25.4, 18.0 37.0
                    C 17.4 48.2, 22.8 57.6, 31.8 62.6
                    C 24.2 56.6, 20.0 47.4, 20.6 36.6
                    C 21.3 25.2, 26.8 16.4, 34.4 10.8 Z
                " fill="url(#{{ $gradId }}-crescRim)"/>

                <!-- 2. M FACET 1: LEFT VERTICAL STEM -->
                <path d="
                    M 25.2 26.4
                    L 25.2 44.8
                    C 25.2 48.8, 30.6 54.6, 35.6 56.8
                    L 35.6 36.6
                    Z
                " fill="url(#{{ $gradId }}-mLeftStem)"/>

                <!-- 3. M FACET 2: LEFT DIAGONAL DOWN-STROKE -->
                <path d="
                    M 25.2 26.4
                    C 26.8 22.8, 30.2 20.4, 33.4 20.6
                    C 35.8 20.7, 37.6 22.2, 39.4 24.4
                    L 49.6 36.6
                    L 42.2 44.4
                    L 25.2 26.4 Z
                " fill="url(#{{ $gradId }}-mLeftDiag)"/>

                <!-- 4. M FACET 4: RIGHT VERTICAL STEM -->
                <path d="
                    M 71.8 26.4
                    L 71.8 48.2
                    C 71.8 51.6, 66.4 56.8, 61.4 59.0
                    L 61.4 36.6
                    Z
                " fill="url(#{{ $gradId }}-mRightStem)"/>

                <!-- 5. M FACET 3: RIGHT DIAGONAL FOREGROUND RIBBON -->
                <path d="
                    M 40.6 42.6
                    L 46.0 48.4
                    C 48.2 50.6, 51.4 50.6, 53.6 48.4
                    L 71.8 26.4
                    C 70.2 22.8, 66.8 20.4, 63.6 20.6
                    C 61.2 20.7, 59.4 22.2, 57.6 24.4
                    L 44.2 39.6
                    C 42.8 41.2, 41.6 42.0, 40.6 42.6 Z
                " fill="url(#{{ $gradId }}-mRightDiag)"/>

                <!-- Subtle Glossy Specular Edge on Right Diagonal Ribbon -->
                <path d="
                    M 63.6 20.6
                    C 61.2 20.7, 59.4 22.2, 57.6 24.4
                    L 44.2 39.6
                    C 43.2 40.7, 42.2 41.5, 41.3 42.1
                    L 42.3 42.9
                    C 43.3 42.2, 44.4 41.2, 45.4 40.0
                    L 58.6 25.2
                    C 60.4 23.0, 62.2 21.8, 64.6 21.8
                    C 66.6 21.8, 68.4 22.7, 69.8 24.2
                    C 68.2 21.9, 65.9 20.5, 63.6 20.6 Z
                " fill="url(#{{ $gradId }}-ribbonShine)"/>
            </svg>
        </div>

        {{-- Midnight Team Name (Bottom) with Flanking Hairlines --}}
        <div class="relative z-10 flex items-center justify-center gap-2.5">
            <span class="w-4 sm:w-5 h-px transition-all duration-500 group-hover/mt:w-7 {{ $isAuto ? 'bg-gradient-to-r from-transparent to-sky-500/40 dark:to-sky-300/40' : 'bg-gradient-to-r from-transparent to-sky-300/40' }}"
                  aria-hidden="true"></span>
            <span class="font-sans text-[12px] sm:text-[13px] font-semibold tracking-[0.16em] leading-none transition-all duration-300 {{ $isAuto ? 'text-zinc-700 dark:bg-gradient-to-r dark:from-zinc-300 dark:via-sky-100 dark:to-zinc-300 dark:bg-clip-text dark:text-transparent' : 'bg-gradient-to-r from-zinc-300 via-sky-100 to-zinc-300 bg-clip-text text-transparent group-hover/mt:from-white group-hover/mt:via-sky-200 group-hover/mt:to-white' }}">
                Midnight Team
            </span>
            <span class="w-4 sm:w-5 h-px transition-all duration-500 group-hover/mt:w-7 {{ $isAuto ? 'bg-gradient-to-l from-transparent to-sky-500/40 dark:to-sky-300/40' : 'bg-gradient-to-l from-transparent to-sky-300/40' }}"
                  aria-hidden="true"></span>
        </div>
    </div>
</div>
