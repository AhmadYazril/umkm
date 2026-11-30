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
                $aboutMediaType = $brand['about_media_type'] ?? 'video';
                $aboutMediaUrl = $brand['about_media_url'] ?? asset('videos/nucomu_3d_map.mp4');
                if (str_ends_with((string) $aboutMediaUrl, 'videos/nucomu_3d_map.mp4') && file_exists(public_path('videos/nucomu_3d_map.mp4'))) {
                    $aboutMediaUrl .= '?v='.filemtime(public_path('videos/nucomu_3d_map.mp4'));
                } elseif (str_ends_with((string) $aboutMediaUrl, 'videos/room-tour.mp4') && file_exists(public_path('videos/room-tour.mp4'))) {
                    $aboutMediaUrl .= '?v='.filemtime(public_path('videos/room-tour.mp4'));
                }
                $aboutBrandName = $brand['name'] ?? 'Nucomu Cafe';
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
                    <p>Nucomu Cafe menghadirkan ruang yang tenang dan nyaman di Tulungagung untuk menikmati kopi, dessert, makanan, serta waktu bersama orang-orang terdekat.</p>
                    <p>Dengan paduan estetika monokrom hangat dan material alami, setiap sudut dirancang agar Anda dapat beristirahat sejenak dari kesibukan harian dan menikmati obrolan yang mengalir perlahan.</p>
                    @if(!empty($brand['cafe_story_p1']))
                        <p>{{ $brand['cafe_story_p1'] }}</p>
                    @endif
                    @if(!empty($brand['cafe_story_p2']))
                        <p>{{ $brand['cafe_story_p2'] }}</p>
                    @endif
                    @if(!empty($brand['about_tagline']))
                        <p>{{ $brand['about_tagline'] }}</p>
                    @endif
                    <span>{{ $aboutMediaType === 'image' ? 'Foto Cafe' : 'Room Tour 3D' }}</span>
                    <img src="{{ asset('images/nucomu/nucomu_story_1.png') }}" alt="Nucomu Cafe Story" />
                    <img src="{{ asset('images/nucomu/nucomu_logo_icon.png') }}" alt="Nucomu Cafe Logo Icon" />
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

                {{-- 2. VISUAL 5-CARD OVERLAPPING PHOTO & ROOM TOUR VIDEO FAN (MUNCUL SATU PER SATU) --}}
                <div id="about-photo-fan"
                     class="relative flex items-center justify-center pt-4 pb-8 sm:pt-6 sm:pb-10 mb-7 sm:mb-9 lg:mb-10">

                    {{-- Card 1 (Far Left): Monochrome Lounge & Monstera --}}
                    <div class="about-fan-slot story-anim-fan relative z-10 shrink-0 w-[4.875rem] sm:w-[9.5rem] md:w-[11.25rem] lg:w-[13rem] xl:w-[14rem] aspect-square select-none"
                         style="--fan-delay: 0.22s;">
                        <div class="about-fan-card w-full h-full rounded-[1rem] sm:rounded-[1.375rem] overflow-hidden border-[3px] sm:border-[4px] bg-neutral-900"
                             style="--fan-rot: -3.5deg; --fan-y: 4px;">
                            <img src="{{ asset('images/nucomu/nucomu_story_2.png') }}"
                                 alt="Area Indoor Lounge {{ $aboutBrandName }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover">
                        </div>
                    </div>

                    {{-- Card 2 (Mid Left): Artisanal Latte Art --}}
                    <div class="about-fan-slot story-anim-fan relative z-20 shrink-0 -ml-5 sm:-ml-7 lg:-ml-9 w-[5.25rem] sm:w-[9.75rem] md:w-[11.5rem] lg:w-[13.25rem] xl:w-[14.25rem] aspect-square select-none"
                         style="--fan-delay: 0.38s;">
                        <div class="about-fan-card w-full h-full rounded-[1rem] sm:rounded-[1.375rem] overflow-hidden border-[3px] sm:border-[4px] bg-neutral-900"
                             style="--fan-rot: 2deg; --fan-y: 16px;">
                            <img src="{{ asset('images/nucomu/latte_grabfood.jpg') }}"
                                 alt="Kopi Pilihan {{ $aboutBrandName }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover object-center">
                        </div>
                    </div>

                    {{-- Card 3 (CENTER HERO CARD): Dynamic Admin Media (Video Room Tour 3D atau Foto Pilihan Admin) --}}
                    <div class="about-fan-slot story-anim-fan relative z-30 shrink-0 -ml-5 sm:-ml-7 lg:-ml-9 w-[6.75rem] sm:w-[11.25rem] md:w-[13.25rem] lg:w-[15rem] xl:w-[16rem] aspect-square select-none"
                         style="--fan-delay: 0.54s;">
                        <div id="about-video-container"
                             class="about-fan-card relative w-full h-full rounded-[1.125rem] sm:rounded-[1.5rem] overflow-hidden border-[3.5px] sm:border-[5px] bg-neutral-950"
                             style="--fan-rot: -1.5deg; --fan-y: -8px;">
                            @if($aboutMediaType === 'image')
                                <img id="about-room-tour-image"
                                     src="{{ $aboutMediaUrl }}"
                                     alt="{{ $aboutHeadline }}"
                                     class="w-full h-full object-cover">
                            @else
                                <video id="about-room-tour-video"
                                       class="w-full h-full object-cover"
                                       muted
                                       loop
                                       playsinline
                                       poster="{{ asset('images/nucomu/nucomu_story_1.png') }}"
                                       preload="metadata">
                                    <source src="{{ $aboutMediaUrl }}" type="video/mp4">
                                </video>
                            @endif

                            {{-- Subtle Bottom Gradient & Corner Controls --}}
                            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-black/65 to-transparent" aria-hidden="true"></div>
                            <div class="hidden sm:inline-flex absolute bottom-2.5 left-2.5 items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-black/55 backdrop-blur-md border border-white/15 text-[0.5625rem] font-semibold uppercase tracking-[0.14em] text-white/95 font-body">
                                <span id="about-status-dot" class="w-1.5 h-1.5 rounded-full bg-white {{ $aboutMediaType !== 'image' ? 'animate-pulse' : '' }}"></span>
                                <span>{{ $aboutMediaType === 'image' ? 'Foto Cafe' : 'Room Tour 3D' }}</span>
                            </div>

                            @if($aboutMediaType !== 'image')
                                <button id="about-video-play-btn"
                                        type="button"
                                        aria-label="Jeda Video Room Tour 3D"
                                        title="Putar / Jeda Video"
                                        class="absolute bottom-2 right-2 z-20 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/90 hover:bg-white text-[#191919] shadow-md flex items-center justify-center transition-transform duration-200 hover:scale-105 active:scale-95 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                                    <svg id="about-icon-pause" class="w-3 h-3 sm:w-3.5 sm:h-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                                    </svg>
                                    <svg id="about-icon-play" class="w-3 h-3 sm:w-3.5 sm:h-3.5 ml-0.5 hidden" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Card 4 (Mid Right): Monochrome Espresso Bar --}}
                    <div class="about-fan-slot story-anim-fan relative z-20 shrink-0 -ml-5 sm:-ml-7 lg:-ml-9 w-[5.25rem] sm:w-[9.75rem] md:w-[11.5rem] lg:w-[13.25rem] xl:w-[14.25rem] aspect-square select-none"
                         style="--fan-delay: 0.70s;">
                        <div class="about-fan-card w-full h-full rounded-[1rem] sm:rounded-[1.375rem] overflow-hidden border-[3px] sm:border-[4px] bg-neutral-900"
                             style="--fan-rot: 4deg; --fan-y: 8px;">
                            <img src="{{ asset('images/nucomu/nucomu_story_1.png') }}"
                                 alt="Bar Espresso {{ $aboutBrandName }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover">
                        </div>
                    </div>

                    {{-- Card 5 (Far Right): Artisanal Tiramisu Dessert --}}
                    <div class="about-fan-slot story-anim-fan relative z-10 shrink-0 -ml-5 sm:-ml-7 lg:-ml-9 w-[4.875rem] sm:w-[9.5rem] md:w-[11.25rem] lg:w-[13rem] xl:w-[14rem] aspect-square select-none"
                         style="--fan-delay: 0.86s;">
                        <div class="about-fan-card w-full h-full rounded-[1rem] sm:rounded-[1.375rem] overflow-hidden border-[3px] sm:border-[4px] bg-neutral-900"
                             style="--fan-rot: -2.5deg; --fan-y: 16px;">
                            <img src="{{ asset('images/reviews/febry-1.jpg') }}"
                                 alt="Dessert Artisanal {{ $aboutBrandName }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover object-center">
                        </div>
                    </div>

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
                    <div class="story-anim-right story-delay-text-2 max-w-[48rem] mx-auto mt-4 sm:mt-5 space-y-3 font-body">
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

                </div>

            </div>

        </div>
    </div>

    <!-- SUBSECTION 2B: FASILITAS CAFE (MODERN ELEGANT MONOCHROME — FLOATING GALLERY) -->
    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 pb-20 sm:pb-28 lg:pb-32">
        <div id="facilities" class="relative overflow-hidden pt-14 sm:pt-18 lg:pt-22">

            {{-- Faded Watermark Background Text --}}
            <div class="absolute top-1/2 -translate-y-1/2 right-0 pointer-events-none select-none z-0" aria-hidden="true">
                <span style="font-family: var(--font-sans); font-size: clamp(5.625rem, 16vw, 16.25rem); font-weight: 800; line-height: 1; letter-spacing: -0.01em; color: var(--color-about-watermark); opacity: var(--color-about-watermark-opacity); white-space: nowrap; display: block;">NUCOMU</span>
            </div>
            
            <!-- 1. Introduction Header (Vertikal & Rata Tengah) -->
            <div class="mb-8 sm:mb-12 pb-6 sm:pb-8 border-b border-[var(--color-about-divider)] reveal-fade-up">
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

            <!-- 2. Interactive Floating Gallery (Carousel Fasilitas Dinamis) -->
            @include('home.sections.facilities.gallery')

        </div>

    </div>
</section>

<!-- SCRIPT: ABOUT SECTION 3D ROOM TOUR VIDEO CONTROLLER -->
<script>
    (function() {
        const video = document.getElementById('about-room-tour-video');
        const playBtn = document.getElementById('about-video-play-btn');
        const iconPlay = document.getElementById('about-icon-play');
        const iconPause = document.getElementById('about-icon-pause');
        const statusDot = document.getElementById('about-status-dot');
        const aboutCard = document.getElementById('about-video-container');
        const storySection = document.getElementById('our-story-section') || aboutCard;

        if (!video) return;

        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let isVisible = false;
        let isManuallyPaused = false;

        function updateUI(isPlaying) {
            if (iconPlay && iconPause) {
                if (isPlaying) {
                    iconPlay.classList.add('hidden');
                    iconPause.classList.remove('hidden');
                    if (playBtn) playBtn.setAttribute('aria-label', 'Jeda Video Room Tour 3D');
                } else {
                    iconPlay.classList.remove('hidden');
                    iconPause.classList.add('hidden');
                    if (playBtn) playBtn.setAttribute('aria-label', 'Putar Video Room Tour 3D');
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

        function isIntroBlocking() {
            return document.documentElement.classList.contains('nucomu-intro-active') && !window.nucomuIntroIsDone;
        }

        function maybeAutoplay() {
            if (isVisible && !prefersReduced && !isManuallyPaused && !document.hidden && !isIntroBlocking()) {
                playVideo();
            }
        }

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    isVisible = entry.isIntersecting;
                    if (isVisible) {
                        maybeAutoplay();
                    } else {
                        pauseVideo();
                    }
                });
            }, { threshold: 0.2, rootMargin: '0px 0px -10% 0px' });

            observer.observe(storySection || aboutCard);
        } else {
            isVisible = true;
            maybeAutoplay();
        }

        if (isIntroBlocking()) {
            window.addEventListener('nucomu:intro-done', maybeAutoplay, { once: true });
        }

        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                pauseVideo();
            } else {
                maybeAutoplay();
            }
        });
    })();
</script>
