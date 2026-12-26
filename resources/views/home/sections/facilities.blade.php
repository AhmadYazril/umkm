<!-- SECTION 04: FASILITAS NUCOMU (MODERN ELEGANT MONOCHROME — INTERACTIVE FLOATING GALLERY) -->
@php
    $isDarkFac = ($siteTheme ?? \App\Models\Setting::getSiteTheme()) === 'dark';
@endphp

<section id="facilities"
         data-navbar-theme="{{ $isDarkFac ? 'dark' : 'light' }}"
         class="relative overflow-x-clip border-t border-b border-[var(--color-facilities-divider,#E5E5E5)]"
         style="background-color: var(--color-facilities-bg, #FFFFFF); transition: background-color 0.8s ease;">

    <style>
        #facilities {
            --color-facilities-bg: #FFFFFF;
            --color-facilities-divider: #E5E5E5;
            --color-facilities-title: #191919;
            --color-facilities-meta: #666666;
            --color-facilities-label: #737373;
            --color-facilities-watermark: #1C1C1C;
            --color-facilities-watermark-opacity: 0.04;
        }

        [data-theme="dark"] #facilities,
        .dark #facilities {
            --color-facilities-bg: #0A0A0A;
            --color-facilities-divider: #262626;
            --color-facilities-title: #FFFFFF;
            --color-facilities-meta: #A0A0A0;
            --color-facilities-label: #969696;
            --color-facilities-watermark: #FFFFFF;
            --color-facilities-watermark-opacity: 0.02;
        }
    </style>

    <noscript>
        <style>
            #facilities .facility-anim-left,
            #facilities .facility-anim-right,
            #facilities .reveal-fade-up {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        </style>
    </noscript>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 pt-16 sm:pt-20 lg:pt-24 pb-20 sm:pb-24 lg:pb-28">
        <div class="relative overflow-visible">

            {{-- Faded Watermark Background Text --}}
            <div class="absolute top-1/2 -translate-y-1/2 right-0 pointer-events-none select-none z-0 overflow-hidden" aria-hidden="true">
                <span style="font-family: var(--font-sans); font-size: clamp(5.625rem, 16vw, 16.25rem); font-weight: 800; line-height: 1; letter-spacing: -0.01em; color: var(--color-facilities-watermark); opacity: var(--color-facilities-watermark-opacity); white-space: nowrap; display: block;">NUCOMU</span>
            </div>

            {{-- 1. Introduction Header --}}
            <div class="relative z-10 mb-8 sm:mb-12 pb-6 sm:pb-8 border-b border-[var(--color-facilities-divider)] reveal-fade-up">
                <div class="max-w-4xl mx-auto text-center flex flex-col items-center">
                    <span class="text-[0.6875rem] font-semibold uppercase tracking-[0.22em] font-body block mb-3 pl-[0.22em]" style="color: var(--color-facilities-meta);">
                        OUR SPACE / FASILITAS NUCOMU
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[2.625rem] font-semibold tracking-tight font-editorial leading-tight mx-auto" style="color: var(--color-facilities-title);">
                        Setiap Sudut, Punya Cerita.
                    </h2>
                    <p class="font-body text-xs sm:text-sm max-w-3xl font-normal leading-relaxed mx-auto mt-3.5" style="color: var(--color-facilities-label);">
                        Dirancang dengan cermat untuk kenyamanan bekerja, kehangatan bercengkerama, hingga ketenangan beribadah.
                    </p>
                </div>
            </div>

            {{-- 2. Interactive Floating Gallery (Indoor, Outdoor, Musholla) --}}
            <div class="relative z-10">
                @include('home.sections.facilities.gallery')
            </div>

        </div>
    </div>
</section>
