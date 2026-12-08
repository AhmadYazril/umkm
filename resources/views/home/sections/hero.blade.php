<!-- SECTION 1: HOME / HERO (5 MAIN NUCOMU HERO SLIDES) -->
@php
    $isDarkTheme = ($siteTheme ?? \App\Models\Setting::getSiteTheme()) === 'dark';
    $heroContact = is_array($contact ?? null) ? $contact : config('nucomu.contact', []);
    $heroInstagramUrl = array_key_exists('instagram_url', $heroContact)
        ? $heroContact['instagram_url']
        : ($heroContact['instagram'] ?? null);
    $heroTiktokUrl = array_key_exists('tiktok_url', $heroContact)
        ? $heroContact['tiktok_url']
        : ($heroContact['tiktok'] ?? null);

    $slides = \App\Models\Banner::getBuiltInHeroSlides($isDarkTheme, true, $allMenu ?? []);
    if (empty($slides)) {
        $slides = \App\Models\Banner::getBuiltInHeroSlides($isDarkTheme, false, $allMenu ?? []);
    }
    $totalSlides = count($slides);

    $initialHeroBgColor = $slides[0]['bg_color'] ?? '#140E0A';
    $initialHeroNavbarTheme = $slides[0]['theme'] ?? 'dark';
@endphp

<div id="hero-navbar-offset"
     class="pt-16 sm:pt-20 transition-colors duration-[800ms]"
     style="background-color: var(--hero-bg-color, {{ $initialHeroBgColor }}); transition: background-color 0.8s cubic-bezier(0.16, 1, 0.3, 1);">
<section id="home"
         data-navbar-theme="{{ $initialHeroNavbarTheme }}"
         class="relative min-h-[560px] sm:min-h-[580px] lg:min-h-[600px] flex items-center justify-center overflow-hidden border-b border-[var(--border-soft)] select-none group/hero"
         style="background-color: {{ $initialHeroBgColor }}; transition: background-color 0.8s ease;">

    <!-- Soft feathered ambient glow for subtle dark depth -->
    <div class="absolute inset-0 pointer-events-none z-1"
         style="background: radial-gradient(ellipse 70% 70% at 50% 50%, rgba(255, 255, 255, 0.04) 0%, rgba(255, 255, 255, 0.01) 60%, transparent 100%);">
    </div>

    <div class="w-full h-full absolute inset-0" id="default-hero-slides-wrapper">
        @foreach($slides as $index => $slide)
            <div id="hero-slide-{{ $index }}"
                 class="hero-slide-item absolute inset-0 w-full h-full flex items-center justify-center {{ $index === 0 ? 'active z-10 opacity-100' : 'opacity-0 pointer-events-none z-0' }}"
                 data-slide-index="{{ $index }}"
                 data-bg-color="{{ $slide['bg_color'] }}"
                 data-theme="{{ $slide['theme'] }}"
                 role="group"
                 aria-roledescription="slide"
                 aria-label="{{ $index + 1 }} dari {{ $totalSlides }}: {{ $slide['label'] ?? $slide['giant_headline'] }}"
                 aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                 {!! $index !== 0 ? 'inert' : '' !!}>
                @include('home.sections.hero-builtin-slide-content', [
                    'slide' => $slide,
                    'isDarkTheme' => $isDarkTheme,
                    'heroInstagramUrl' => $heroInstagramUrl,
                    'heroTiktokUrl' => $heroTiktokUrl,
                    'slideIndex' => $index,
                ])
            </div>
        @endforeach
    </div>

    @if($totalSlides > 1)
        <!-- Left Carousel Arrow -->
        <button type="button"
                onclick="prevHeroSlide()"
                class="hero-nav-arrow hero-prev-arrow hidden sm:flex items-center justify-center w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md shadow-[0_4px_16px_rgba(0,0,0,0.45)] absolute left-2.5 lg:left-4 top-1/2 -translate-y-1/2 z-30 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
                aria-label="Slide Sebelumnya">
            <span class="material-symbols-outlined text-xl lg:text-[20px]">chevron_left</span>
        </button>

        <!-- Right Carousel Arrow -->
        <button type="button"
                onclick="nextHeroSlide()"
                class="hero-nav-arrow hero-next-arrow hidden sm:flex items-center justify-center w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-black/65 hover:bg-black/85 text-[#F5F5F5] border border-white/25 backdrop-blur-md shadow-[0_4px_16px_rgba(0,0,0,0.45)] absolute right-2.5 lg:right-4 top-1/2 -translate-y-1/2 z-30 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F5F5F5]"
                aria-label="Slide Berikutnya">
            <span class="material-symbols-outlined text-xl lg:text-[20px]">chevron_right</span>
        </button>

        <!-- Bottom Controls Bar: Dots, Pause/Play -->
        <div class="hero-controls-bar absolute bottom-[76px] md:bottom-4 left-1/2 -translate-x-1/2 z-30 flex items-center gap-2.5 sm:gap-3 bg-black/55 hover:bg-black/70 backdrop-blur-md pl-3.5 pr-2.5 py-1.5 sm:py-2 rounded-full border border-white/20 text-white select-none shadow-md" id="default-hero-dots">
            <div class="flex items-center gap-1.5" role="tablist" aria-label="Indikator Slide Hero">
                @foreach($slides as $idx => $s)
                    <button type="button"
                            onclick="goToHeroSlide({{ $idx }})"
                            class="hero-dot-btn h-1.5 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-6 bg-white' : 'w-2 bg-white/35 hover:bg-white/70' }}"
                            role="tab"
                            id="hero-tab-{{ $idx }}"
                            aria-controls="hero-slide-{{ $idx }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            aria-label="Ke slide {{ $idx + 1 }}"></button>
                @endforeach
            </div>

            <span class="w-px h-3.5 bg-white/25" aria-hidden="true"></span>

            <button type="button"
                    id="hero-pause-btn"
                    onclick="toggleHeroAutoplay()"
                    class="hero-pause-btn w-6 h-6 flex items-center justify-center text-white/80 hover:text-white transition-colors focus:outline-none focus-visible:ring-1 focus-visible:ring-white/50 rounded-full cursor-pointer"
                    aria-label="Jeda tayangan slide otomatis"
                    title="Jeda / Putar tayangan otomatis">
                <span id="hero-pause-icon" class="hero-pause-icon material-symbols-outlined text-base">pause</span>
            </button>
        </div>
    @endif

</section>
</div>
