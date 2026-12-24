<!-- SECTION 2: ABOUT NUCOMU CAFE -->
<section id="about"
         class="relative overflow-x-clip border-b border-[var(--color-about-divider,#E5E5E5)]"
         style="background-color: var(--color-about-bg, #FFFFFF); transition: background-color 0.8s ease;">

    <style>
        #about {
            --color-about-bg: #FFFFFF;
            --color-about-band-bg: linear-gradient(180deg, #FAFAFA 0%, #FFFFFF 48%, #F8F8F8 100%);
            --color-about-backplate: #E4E4E4;
            --color-about-badge-dot: #242424;
            --color-about-label: #737373;
            --color-about-divider: #E5E5E5;
            --color-about-focus-ring: #1C1C1C;
            --color-about-title: #191919;
            --color-about-title-accent: #6E6E6E;
            --color-about-meta: #666666;
            --color-about-body: #525252;
            --color-about-body-sub: #666666;
            --color-about-fan-border: #FFFFFF;
            --color-about-fan-shadow: 0 18px 38px -12px rgba(0, 0, 0, 0.24), 0 6px 16px -6px rgba(0, 0, 0, 0.10);
            --color-about-fan-hover-shadow: 0 28px 54px -12px rgba(0, 0, 0, 0.34);
            --color-about-watermark: #1C1C1C;
            --color-about-watermark-opacity: 0.04;
        }

        [data-theme="dark"] #about,
        .dark #about {
            --color-about-bg: #0A0A0A;
            --color-about-band-bg: linear-gradient(180deg, #0E0E0E 0%, #0A0A0A 50%, #0D0D0D 100%);
            --color-about-backplate: #1A1A1A;
            --color-about-badge-dot: #FFFFFF;
            --color-about-label: #969696;
            --color-about-divider: #262626;
            --color-about-focus-ring: #F5F2EE;
            --color-about-title: #FFFFFF;
            --color-about-title-accent: #A8A8A8;
            --color-about-meta: #A0A0A0;
            --color-about-body: #B8B8B8;
            --color-about-body-sub: #A3A3A3;
            --color-about-fan-border: #262626;
            --color-about-fan-shadow: 0 22px 44px -10px rgba(0, 0, 0, 0.82);
            --color-about-fan-hover-shadow: 0 32px 62px -10px rgba(0, 0, 0, 0.92);
            --color-about-watermark: #FFFFFF;
            --color-about-watermark-opacity: 0.02;
        }

        #about .about-story-band {
            background-color: var(--color-about-bg);
            background-image: var(--color-about-band-bg);
        }

        #about .about-fan-slot {
            transition: transform 0.68s cubic-bezier(0.22, 1, 0.36, 1) var(--fan-delay, 0.22s),
                        opacity 0.56s ease-out var(--fan-delay, 0.22s);
        }

        #about .about-fan-slot:hover,
        #about .about-fan-slot:focus-within {
            z-index: 40 !important;
        }

        #about .about-fan-card {
            border-color: var(--color-about-fan-border);
            box-shadow: var(--color-about-fan-shadow);
            transform: translate3d(0, var(--fan-y, 0px), 0) rotate(var(--fan-rot, 0deg));
            transition: transform 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.38s ease;
            will-change: transform;
        }

        #about .about-fan-slot:hover .about-fan-card,
        #about .about-fan-slot:focus-within .about-fan-card {
            transform: translate3d(0, calc(var(--fan-y, 0px) - 12px), 0) rotate(0deg) scale(1.06);
            box-shadow: var(--color-about-fan-hover-shadow);
        }
    </style>

    {{-- NoScript Accessibility Fallback: Ensures content is visible if JS is disabled --}}
    <noscript>
        <style>
            .story-anim-fan,
            .story-anim-right,
            .facility-anim-left,
            .facility-anim-right,
            .reveal-on-scroll,
            .reveal-from-left,
            .reveal-from-right,
            .reveal-fade-up {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
            .story-typing-cursor,
            #story-typewriter-cursor {
                display: none !important;
            }
        </style>
    </noscript>

    <!-- SUBSECTION 2A: OUR STORY / ABOUT NUCOMU (CENTERED EDITORIAL MANIFESTO + 3 INTERACTIVE PILLARS) -->
    <div id="our-story-band" class="about-story-band relative w-full pt-16 sm:pt-20 lg:pt-24 pb-16 sm:pb-20 lg:pb-24 overflow-x-clip border-b border-[var(--color-about-divider)]">

        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">

            @php
                $aboutMediaSlots = $aboutMedia ?? null;
                if (!$aboutMediaSlots) {
                    try {
                        $aboutMediaSlots = \App\Models\AboutMedia::orderedSlots();
                    } catch (\Throwable $e) {
                        $aboutMediaSlots = collect();
                    }
                }

                $slot1 = $aboutMediaSlots->firstWhere('slot', 1);
                $slot2 = $aboutMediaSlots->firstWhere('slot', 2);
                $slot3 = $aboutMediaSlots->firstWhere('slot', 3);
                $slot4 = $aboutMediaSlots->firstWhere('slot', 4);
                $slot5 = $aboutMediaSlots->firstWhere('slot', 5);

                $aboutBrandName = $brand['name'] ?? 'Nucomu Cafe';

                $slot1Url = $slot1 ? $slot1->media_url : asset('images/nucomu/nucomu_story_2.png');
                $slot1Alt = $slot1 && !empty($slot1->alt_text) ? $slot1->alt_text : ('Area Indoor Lounge ' . $aboutBrandName);

                $slot2Url = $slot2 ? $slot2->media_url : asset('images/nucomu/latte_grabfood.jpg');
                $slot2Alt = $slot2 && !empty($slot2->alt_text) ? $slot2->alt_text : ('Kopi Pilihan ' . $aboutBrandName);

                $useBrandOverrideForSlot3 = ! empty($brand['about_media_override_slot3']);
                $aboutMediaType = $useBrandOverrideForSlot3
                    ? ($brand['about_media_type'] ?? 'video')
                    : ($slot3 ? $slot3->type : ($brand['about_media_type'] ?? 'video'));
                $aboutMediaUrl = $useBrandOverrideForSlot3
                    ? ($brand['about_media_url'] ?? asset('videos/nucomu_3d_map.mp4'))
                    : ($slot3 ? $slot3->media_url : ($brand['about_media_url'] ?? asset('videos/nucomu_3d_map.mp4')));
                $slot3Badge = $slot3 && !empty($slot3->label) ? $slot3->label : 'ROOM TOUR 3D';
                $slot3Alt = $slot3 && !empty($slot3->alt_text) ? $slot3->alt_text : 'Room Tour 3D Nucomu Cafe';
                $slot3Poster = $slot3 ? $slot3->poster_url : asset('images/nucomu/nucomu_3d_map_poster.jpg');

                $slot4Url = $slot4 ? $slot4->media_url : asset('images/nucomu/nucomu_story_1.png');
                $slot4Alt = $slot4 && !empty($slot4->alt_text) ? $slot4->alt_text : ('Bar Espresso ' . $aboutBrandName);

                $slot5Url = $slot5 ? $slot5->media_url : asset('images/reviews/febry-1.jpg');
                $slot5Alt = $slot5 && !empty($slot5->alt_text) ? $slot5->alt_text : ('Dessert Artisanal ' . $aboutBrandName);

                $aboutLabel = !empty($brand['about_label']) ? $brand['about_label'] : 'OUR STORY / TENTANG KAMI';
                $aboutHeadline = !empty($brand['cafe_story_headline'])
                    ? $brand['cafe_story_headline']
                    : 'Berawal dari Rasa, Kembali karena Rindu.';
                $aboutP1 = $brand['cafe_story_p1'] ?? 'Nucomu Cafe menghadirkan ruang yang tenang dan nyaman di Tulungagung untuk menikmati kopi, dessert, makanan, serta waktu bersama orang-orang terdekat.';
                $aboutP2 = $brand['cafe_story_p2'] ?? 'Dengan paduan estetika monokrom hangat dan material alami, setiap sudut dirancang agar Anda dapat beristirahat sejenak dari kesibukan harian dan menikmati obrolan yang mengalir perlahan.';
            @endphp

            <div id="our-story-section" class="relative overflow-visible">

                {{-- Screen Reader Content for Accessibility & Dynamic Content Indexing --}}
                <div class="sr-only">
                    <h2>OUR STORY / TENTANG KAMI</h2>
                    @if(!empty($brand['about_label']))
                        <h2>{{ $brand['about_label'] }}</h2>
                    @endif
                    <h3>Berawal dari Rasa, Kembali karena Rindu.</h3>
                    @if(!empty($brand['cafe_story_headline']))
                        <h2>{{ $brand['cafe_story_headline'] }}</h2>
                    @endif
                    <p>{{ $aboutP1 }}</p>
                    @if(!empty($aboutP2))
                        <p>{{ $aboutP2 }}</p>
                    @endif
                    @if(!empty($brand['about_tagline']))
                        <p>{{ $brand['about_tagline'] }}</p>
                    @endif
                    <span>{{ $aboutMediaType === 'image' ? 'Foto Cafe' : $slot3Badge }}</span>
                </div>

                {{-- 1. TOP HEADER: EYEBROW + "SELAMAT DATANG DI CERITA KAMI" --}}
                <div class="max-w-3xl mx-auto text-center mb-10 sm:mb-12 lg:mb-14">
                    <div class="story-anim-right story-delay-1 mb-3">
                        <span class="text-[0.6875rem] font-semibold uppercase tracking-[0.22em] font-body pl-[0.22em]"
                              style="color: var(--color-about-meta);">
                            {{ $aboutLabel }}
                        </span>
                    </div>
                    <h2 class="story-anim-right story-delay-2 font-editorial text-3xl sm:text-4xl lg:text-[2.625rem] xl:text-[2.875rem] font-semibold tracking-tight leading-tight"
                        style="color: var(--color-about-title);">
                        Selamat Datang di Cerita Kami
                    </h2>
                </div>

                {{-- 2. VISUAL 5-CARD OVERLAPPING PHOTO & VIDEO FAN (MUNCUL SATU PER SATU) --}}
                @php
                    $fanCardConfigs = [
                        1 => [
                            'slotClass' => 'z-10 w-[3.75rem] sm:w-[9.5rem] md:w-[11.25rem] lg:w-[13rem] xl:w-[14rem]',
                            'cardClass' => 'rounded-[0.875rem] sm:rounded-[1.375rem] border-[3px] sm:border-[4px] bg-neutral-900',
                            'fanDelay' => '0.22s',
                            'fanRot' => '-3.5deg',
                            'fanY' => '4px',
                            'fallbackImg' => asset('images/nucomu/nucomu_story_2.png'),
                            'defaultAlt' => 'Area Indoor Lounge ' . $aboutBrandName,
                            'defaultLabel' => 'Area Indoor Lounge',
                            'imgObjectClass' => '',
                        ],
                        2 => [
                            'slotClass' => 'z-20 -ml-4 sm:-ml-7 lg:-ml-9 w-[4.125rem] sm:w-[9.75rem] md:w-[11.5rem] lg:w-[13.25rem] xl:w-[14.25rem]',
                            'cardClass' => 'rounded-[0.875rem] sm:rounded-[1.375rem] border-[3px] sm:border-[4px] bg-neutral-900',
                            'fanDelay' => '0.38s',
                            'fanRot' => '2deg',
                            'fanY' => '14px',
                            'fallbackImg' => asset('images/nucomu/latte_grabfood.jpg'),
                            'defaultAlt' => 'Kopi Pilihan ' . $aboutBrandName,
                            'defaultLabel' => 'Kopi Pilihan',
                            'imgObjectClass' => 'object-center',
                        ],
                        3 => [
                            'slotClass' => 'z-30 -ml-4 sm:-ml-7 lg:-ml-9 w-[5.5rem] sm:w-[11.25rem] md:w-[13.25rem] lg:w-[15rem] xl:w-[16rem]',
                            'cardClass' => 'rounded-[1rem] sm:rounded-[1.5rem] border-[3px] sm:border-[5px] bg-neutral-950',
                            'fanDelay' => '0.54s',
                            'fanRot' => '-1.5deg',
                            'fanY' => '-8px',
                            'fallbackImg' => asset('images/nucomu/nucomu_story_1.png'),
                            'defaultAlt' => 'Room Tour 3D ' . $aboutBrandName,
                            'defaultLabel' => 'ROOM TOUR 3D',
                            'imgObjectClass' => '',
                        ],
                        4 => [
                            'slotClass' => 'z-20 -ml-4 sm:-ml-7 lg:-ml-9 w-[4.125rem] sm:w-[9.75rem] md:w-[11.5rem] lg:w-[13.25rem] xl:w-[14.25rem]',
                            'cardClass' => 'rounded-[0.875rem] sm:rounded-[1.375rem] border-[3px] sm:border-[4px] bg-neutral-900',
                            'fanDelay' => '0.70s',
                            'fanRot' => '4deg',
                            'fanY' => '8px',
                            'fallbackImg' => asset('images/nucomu/nucomu_story_1.png'),
                            'defaultAlt' => 'Bar Espresso ' . $aboutBrandName,
                            'defaultLabel' => 'Bar Espresso',
                            'imgObjectClass' => '',
                        ],
                        5 => [
                            'slotClass' => 'z-10 -ml-4 sm:-ml-7 lg:-ml-9 w-[3.75rem] sm:w-[9.5rem] md:w-[11.25rem] lg:w-[13rem] xl:w-[14rem]',
                            'cardClass' => 'rounded-[0.875rem] sm:rounded-[1.375rem] border-[3px] sm:border-[4px] bg-neutral-900',
                            'fanDelay' => '0.86s',
                            'fanRot' => '-2.5deg',
                            'fanY' => '14px',
                            'fallbackImg' => asset('images/reviews/febry-1.jpg'),
                            'defaultAlt' => 'Dessert Artisanal ' . $aboutBrandName,
                            'defaultLabel' => 'Dessert Artisanal',
                            'imgObjectClass' => 'object-center',
                        ],
                    ];
                @endphp

                <div id="about-photo-fan"
                     class="relative flex items-center justify-center pt-4 pb-8 sm:pt-6 sm:pb-10 mb-7 sm:mb-9 lg:mb-10">

                    @foreach($fanCardConfigs as $slotNumber => $cfg)
                        @php
                            $slotModel = $aboutMediaSlots->firstWhere('slot', $slotNumber);
                            $isCenterCard = ($slotNumber === 3);

                            if ($isCenterCard) {
                                $slotType = $aboutMediaType;
                                $slotMediaUrl = $aboutMediaUrl;
                                $slotAlt = $slot3Alt;
                                $slotBadge = $slot3Badge;
                                $slotPoster = $slot3Poster;
                            } else {
                                $slotType = $slotModel ? $slotModel->type : 'image';
                                $slotMediaUrl = $slotModel ? $slotModel->media_url : $cfg['fallbackImg'];
                                $slotAlt = ($slotModel && !empty($slotModel->alt_text)) ? $slotModel->alt_text : $cfg['defaultAlt'];
                                $slotBadge = ($slotModel && !empty($slotModel->label)) ? $slotModel->label : $cfg['defaultLabel'];
                                $slotPoster = $slotModel ? $slotModel->poster_url : asset('images/nucomu/nucomu_3d_map_poster.jpg');
                            }

                            $isSlotVideo = ($slotType === 'video');
                            $videoMime = str_ends_with(strtolower((string) parse_url($slotMediaUrl, PHP_URL_PATH)), '.webm')
                                ? 'video/webm'
                                : 'video/mp4';
                        @endphp

                        <div class="about-fan-slot story-anim-fan relative shrink-0 aspect-square select-none {{ $cfg['slotClass'] }}"
                             style="--fan-delay: {{ $cfg['fanDelay'] }};">
                            <div @if($isCenterCard) id="about-video-container" @endif
                                 data-about-card-slot="{{ $slotNumber }}"
                                 class="about-fan-card relative w-full h-full overflow-hidden {{ $cfg['cardClass'] }}"
                                 style="--fan-rot: {{ $cfg['fanRot'] }}; --fan-y: {{ $cfg['fanY'] }};">

                                @if($isSlotVideo)
                                    <video id="{{ $isCenterCard ? 'about-room-tour-video' : 'about-slot-' . $slotNumber . '-video' }}"
                                           data-about-video
                                           data-slot="{{ $slotNumber }}"
                                           class="w-full h-full object-cover"
                                           muted
                                           loop
                                           playsinline
                                           poster="{{ $slotPoster }}"
                                           preload="metadata"
                                           aria-label="{{ $slotAlt }}">
                                        <source src="{{ $slotMediaUrl }}" type="{{ $videoMime }}">
                                    </video>
                                @else
                                    <img @if($isCenterCard) id="about-room-tour-image" @endif
                                         src="{{ $slotMediaUrl }}"
                                         alt="{{ $slotAlt }}"
                                         loading="{{ $isCenterCard ? 'eager' : 'lazy' }}"
                                         onerror="this.onerror=null;this.src='{{ $cfg['fallbackImg'] }}';"
                                         class="w-full h-full object-cover {{ $cfg['imgObjectClass'] }}">
                                @endif

                                @if($isSlotVideo || $isCenterCard)
                                    {{-- Subtle Bottom Gradient & Corner Controls --}}
                                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-black/65 to-transparent" aria-hidden="true"></div>
                                    <div class="hidden sm:inline-flex absolute bottom-2.5 left-2.5 items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-black/55 backdrop-blur-md border border-white/15 text-[0.5625rem] font-semibold uppercase tracking-[0.14em] text-white/95 font-body">
                                        <span @if($isCenterCard) id="about-status-dot" @endif
                                              data-status-dot
                                              class="w-1.5 h-1.5 rounded-full bg-white {{ $isSlotVideo ? 'animate-pulse' : '' }}"></span>
                                        <span @if($isCenterCard) id="about-badge-label" @endif
                                              data-badge-label>{{ $isSlotVideo ? ($slotBadge ?: 'VIDEO') : ($slotBadge ?: 'Foto Cafe') }}</span>
                                    </div>
                                @endif

                                @if($isSlotVideo)
                                    <button id="{{ $isCenterCard ? 'about-video-play-btn' : 'about-slot-' . $slotNumber . '-play-btn' }}"
                                            data-about-play-btn
                                            type="button"
                                            aria-label="Jeda Video {{ $slotBadge }}"
                                            title="Putar / Jeda Video"
                                            class="absolute bottom-1 right-1 sm:bottom-2 sm:right-2 z-20 w-10 h-10 sm:w-9 sm:h-9 rounded-full bg-white/95 hover:bg-white text-[#171717] shadow-md flex items-center justify-center transition-transform duration-200 hover:scale-105 active:scale-95 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                                        <svg @if($isCenterCard) id="about-icon-pause" @endif data-icon-pause class="w-3 h-3 sm:w-3.5 sm:h-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                                        </svg>
                                        <svg @if($isCenterCard) id="about-icon-play" @endif data-icon-play class="w-3 h-3 sm:w-3.5 sm:h-3.5 ml-0.5 hidden" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>

                {{-- 3. CENTERED EDITORIAL SERIF MANIFESTO & SUPPORTING STORY (MUNCUL SETELAH FOTO & VIDEO SELESAI) --}}
                <div class="max-w-[60rem] mx-auto text-center px-1 sm:px-2">

                    {{-- Centered Editorial Serif Statement (Font Editorial Cormorant Garamond Medium) --}}
                    <p class="story-anim-right story-delay-text-1 font-editorial text-[1.375rem] sm:text-[1.625rem] lg:text-[1.875rem] xl:text-[2.0625rem] font-medium leading-[1.42] tracking-tight"
                       style="color: var(--color-about-title); text-wrap: balance;">
                        <span id="about-headline">{{ $aboutHeadline }}</span>
                        {{ $aboutP1 }}
                    </p>

                    {{-- Centered Supporting Narrative (Font Body DM Sans Normal) --}}
                    @if(!empty($aboutP2) || !empty($brand['cafe_story_p3']))
                    <div id="about-story-extended" class="story-anim-right story-delay-text-2 hidden sm:block max-w-[48rem] mx-auto mt-4 sm:mt-5 space-y-3 font-body">
                        @if(!empty($aboutP2))
                            <p class="font-body text-xs sm:text-sm lg:text-[0.9375rem] leading-relaxed font-normal"
                               style="color: var(--color-about-label);">
                                {{ $aboutP2 }}
                            </p>
                        @endif

                        @if(!empty($brand['cafe_story_p3']))
                            <p class="font-body text-xs sm:text-sm lg:text-[0.9375rem] leading-relaxed font-normal"
                               style="color: var(--color-about-body-sub);">
                                {{ $brand['cafe_story_p3'] }}
                            </p>
                        @endif
                    </div>

                    <div class="sm:hidden mt-4 flex justify-center">
                        <button type="button"
                                id="about-read-more-btn"
                                aria-expanded="false"
                                aria-controls="about-story-extended"
                                onclick="const ext=document.getElementById('about-story-extended'); if(!ext) return; const isHidden=ext.classList.contains('hidden'); ext.classList.toggle('hidden', !isHidden); this.setAttribute('aria-expanded', isHidden ? 'true' : 'false'); this.querySelector('span:first-child').textContent = isHidden ? 'Sembunyikan Cerita' : 'Baca Cerita Lengkap'; const ico=this.querySelector('span:last-child'); if(ico) ico.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';"
                                class="min-h-[44px] inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full border border-[var(--border-strong)] bg-[var(--surface-solid)] text-xs font-semibold uppercase tracking-wider text-[var(--text)] hover:bg-[var(--surface-hover)] transition-colors cursor-pointer">
                            <span>Baca Cerita Lengkap</span>
                            <span class="material-symbols-outlined text-base transition-transform duration-200" aria-hidden="true">expand_more</span>
                        </button>
                    </div>
                    @endif

                </div>

            </div>

        </div>
    </div>

    <!-- SUBSECTION 2B: FASILITAS CAFE (MODERN ELEGANT MONOCHROME — FLOATING GALLERY & MOBILE EDITORIAL) -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 pb-16 sm:pb-28 lg:pb-32">
        <div id="facilities" class="relative overflow-hidden pt-10 md:pt-16 lg:pt-22">

            {{-- Faded Watermark Background Text --}}
            <div class="hidden sm:block absolute top-1/2 -translate-y-1/2 right-0 pointer-events-none select-none z-0" aria-hidden="true">
                <span style="font-family: var(--font-sans); font-size: clamp(5.625rem, 16vw, 16.25rem); font-weight: 800; line-height: 1; letter-spacing: -0.01em; color: var(--color-about-watermark); opacity: var(--color-about-watermark-opacity); white-space: nowrap; display: block;">NUCOMU</span>
            </div>

            <!-- 1A. Mobile Editorial Opening (< 768px): Unified Left-Aligned Typography Lead -->
            <div class="md:hidden mb-4 pb-3 border-b border-[var(--fac-soft-gray)] reveal-fade-up text-left">
                <span class="font-body block text-[10px] font-semibold uppercase tracking-[0.18em] text-[#8A8A86] dark:text-[var(--fac-medium-gray)] mb-2">
                    Fasilitas Nucomu
                </span>
                <h2 class="font-editorial text-[clamp(1.875rem,7.8vw,2.25rem)] font-semibold tracking-[-0.02em] leading-[1.05] text-[var(--fac-ink)]">
                    Setiap Sudut, Punya Cerita.
                </h2>
                <p class="font-body text-[13.5px] leading-[1.55] font-normal text-[#686868] dark:text-[var(--fac-charcoal)] mt-2 max-w-[34ch]">
                    Pilihan ruang dan fasilitas untuk bekerja, santai, hingga singgah dengan nyaman.
                </p>
            </div>

            <!-- 1B. Desktop & Tablet Introduction Header (>= 768px — Preserved) -->
            <div class="hidden md:block mb-8 sm:mb-12 pb-6 sm:pb-8 border-b border-[var(--color-about-divider)] reveal-fade-up">
                <div class="max-w-4xl mx-auto text-center flex flex-col items-center">
                    <span class="text-[0.6875rem] font-semibold uppercase tracking-[0.22em] font-body block mb-3 pl-[0.22em]" style="color: var(--color-about-meta);">
                        OUR SPACE / FASILITAS NUCOMU
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[2.625rem] font-semibold tracking-tight font-editorial leading-tight mx-auto" style="color: var(--color-about-title);">
                        Setiap Sudut, Punya Cerita.
                    </h2>
                    <p class="font-body text-xs sm:text-sm max-w-3xl font-normal leading-relaxed mx-auto mt-3.5" style="color: var(--color-about-label);">
                        Dirancang dengan cermat untuk kenyamanan bekerja, kehangatan bercengkerama, hingga ketenangan beribadah.
                    </p>
                </div>
            </div>

            <!-- 2. Interactive Floating Gallery (Desktop) & Editorial Photo-First Tabs (Mobile) -->
            @include('home.sections.facilities.gallery')

        </div>

    </div>
</section>

<!-- SCRIPT: ABOUT SECTION MULTI-SLOT VIDEO CONTROLLER -->
<script>
    (function() {
        const videoElements = Array.from(document.querySelectorAll('#about-photo-fan [data-about-video]'));
        if (!videoElements.length) return;

        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const storySection = document.getElementById('our-story-section') || document.getElementById('about-photo-fan');
        let isVisible = false;

        function isIntroBlocking() {
            return document.documentElement.classList.contains('nucomu-intro-active') && !window.nucomuIntroIsDone;
        }

        const controllers = videoElements.map(function(video) {
            const card = video.closest('[data-about-card-slot]') || video.parentElement;
            const playBtn = card ? card.querySelector('[data-about-play-btn]') : null;
            const iconPlay = card ? card.querySelector('[data-icon-play]') : null;
            const iconPause = card ? card.querySelector('[data-icon-pause]') : null;
            const statusDot = card ? card.querySelector('[data-status-dot]') : null;
            const badgeLabelEl = card ? card.querySelector('[data-badge-label]') : null;
            const badgeTitle = badgeLabelEl ? badgeLabelEl.textContent.trim() : 'Video Cafe';
            let isManuallyPaused = false;

            function updateUI(isPlaying) {
                if (iconPlay && iconPause) {
                    if (isPlaying) {
                        iconPlay.classList.add('hidden');
                        iconPause.classList.remove('hidden');
                        if (playBtn) playBtn.setAttribute('aria-label', 'Jeda Video ' + badgeTitle);
                    } else {
                        iconPlay.classList.remove('hidden');
                        iconPause.classList.add('hidden');
                        if (playBtn) playBtn.setAttribute('aria-label', 'Putar Video ' + badgeTitle);
                    }
                }
                if (statusDot) {
                    statusDot.classList.toggle('animate-pulse', Boolean(isPlaying));
                }
            }

            function playVideo() {
                if (video.paused) {
                    video.play().then(function() {
                        updateUI(true);
                    }).catch(function() {
                        updateUI(false);
                    });
                } else {
                    updateUI(true);
                }
            }

            function pauseVideo() {
                if (!video.paused) {
                    video.pause();
                }
                updateUI(false);
            }

            if (playBtn) {
                playBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (video.paused) {
                        isManuallyPaused = false;
                        playVideo();
                    } else {
                        isManuallyPaused = true;
                        pauseVideo();
                    }
                });
            }

            video.addEventListener('play', function() { updateUI(true); });
            video.addEventListener('pause', function() { updateUI(false); });

            return {
                maybeAutoplay: function() {
                    if (isVisible && !prefersReduced && !isManuallyPaused && !document.hidden && !isIntroBlocking()) {
                        playVideo();
                    }
                },
                pause: pauseVideo
            };
        });

        function maybeAutoplayAll() {
            controllers.forEach(function(ctrl) { ctrl.maybeAutoplay(); });
        }

        function pauseAll() {
            controllers.forEach(function(ctrl) { ctrl.pause(); });
        }

        if ('IntersectionObserver' in window && storySection) {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    isVisible = entry.isIntersecting;
                    if (isVisible) {
                        maybeAutoplayAll();
                    } else {
                        pauseAll();
                    }
                });
            }, { threshold: 0.2, rootMargin: '0px 0px -10% 0px' });

            observer.observe(storySection);
        } else {
            isVisible = true;
            maybeAutoplayAll();
        }

        if (isIntroBlocking()) {
            window.addEventListener('nucomu:intro-done', maybeAutoplayAll, { once: true });
        }

        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                pauseAll();
            } else {
                maybeAutoplayAll();
            }
        });
    })();
</script>
