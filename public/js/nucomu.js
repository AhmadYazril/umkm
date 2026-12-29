/**
 * Nucomu Cafe — Interactive Client-Side Engine
 * Handles Navbar scroll-hide/show, active spy, carousels, category filtering,
 * Lightbox, Service detail modal, and WhatsApp reservation validation.
 */

let deferredSectionsInitialized = false;

function initDeferredSections() {
    if (deferredSectionsInitialized) return;
    deferredSectionsInitialized = true;

    initScrollSpy();
    initScrollReveal();
    initOurStory();
    initFacilitiesGallery();
    initBestMenuCarousel();
    initGalleryLightbox();
    initLayananSection();
    initMenuVideoLazyLoading();
}

let nucomuInitialHomeHash = '';

document.addEventListener('DOMContentLoaded', () => {
    nucomuInitialHomeHash = (window.location.hash || '').replace(/^#/, '').trim();
    initNucomuIntro();
    initAboutStageExperience();
    initMobileHomePages();
    initHeroSlider();
    initNavbarScroll();
    initKeyboardShortcuts();

    const isIntroPending = document.documentElement.classList.contains('nucomu-intro-active') && !window.nucomuIntroIsDone;
    if (isIntroPending) {
        window.addEventListener('nucomu:intro-done', () => {
            initDeferredSections();
        }, { once: true });
    } else {
        initDeferredSections();
    }
});

/* ==========================================================================
   00. NUCOMU OPENING INTRO / PRELOADER ENGINE
   ========================================================================== */
window.nucomuIntroIsDone = false;
window.__nucomuIntroUnlockedAt = 0;
let introTimerPortal = null;
let introTimerVideoFallback = null;
let introTimerFinish = null;
let introRafId = null;
let introIsFinished = false;
let introIsLeaving = false;
let introInteractiveAt = 0;
let detachOpeningListeners = null;

function cleanupOpeningListeners() {
    if (introTimerVideoFallback) {
        clearTimeout(introTimerVideoFallback);
        introTimerVideoFallback = null;
    }
    if (typeof detachOpeningListeners === 'function') {
        detachOpeningListeners();
        detachOpeningListeners = null;
    }
}

function warmUpAboutVideo() {
    const aboutVid = document.getElementById('about-cinematic-video');
    if (!aboutVid) return;

    const aboutSource = aboutVid.querySelector('source');
    if (aboutSource && !aboutSource.getAttribute('src')) {
        const isMobile = window.innerWidth < 768;
        const deferredSrc = (isMobile ? aboutVid.getAttribute('data-mobile-src') : aboutVid.getAttribute('data-desktop-src'))
            || aboutSource.getAttribute('data-deferred-src');
        if (deferredSrc) {
            aboutSource.setAttribute('src', deferredSrc);
            aboutVid.preload = 'auto';
            aboutVid.load();
        }
    } else if (aboutVid.preload !== 'auto') {
        aboutVid.preload = 'auto';
    }

    if (aboutVid.paused) {
        const ap = aboutVid.play();
        if (ap && typeof ap.catch === 'function') ap.catch(() => {});
    }
}

function syncAboutIdentityUrl() {
    if (!document.getElementById('about') || document.getElementById('home')) return;
    const currentPath = (window.location.pathname || '/').replace(/\/+$/, '') || '/';
    const rawHash = (window.location.hash || '').replace(/^#/, '').trim();
    if (currentPath === '/' && (!rawHash || rawHash === 'about' || rawHash === 'our-story-section') && window.history && typeof window.history.replaceState === 'function') {
        try {
            window.history.replaceState(null, '', '/about');
        } catch (e) {}
    }
}

window.enterNucomuAboutFromOpening = function() {
    if (introIsFinished || introIsLeaving) return;
    introIsLeaving = true;
    cleanupOpeningListeners();

    if (introRafId) {
        cancelAnimationFrame(introRafId);
        introRafId = null;
    }
    if (introTimerPortal) clearTimeout(introTimerPortal);
    if (introTimerFinish) clearTimeout(introTimerFinish);

    const overlay = document.getElementById('nucomu-intro-overlay');
    if (!overlay) {
        finishNucomuIntro();
        return;
    }

    document.documentElement.classList.add('nucomu-intro-leaving');
    warmUpAboutVideo();
    syncAboutIdentityUrl();

    let done = false;
    const completeOutro = () => {
        if (done) return;
        done = true;
        overlay.removeEventListener('transitionend', onOutroEnd);
        finishNucomuIntro();
    };
    const onOutroEnd = (e) => {
        if (e.target === overlay && e.propertyName === 'opacity') {
            completeOutro();
        }
    };

    const outroMs = window.innerWidth < 768 ? 500 : 720;
    overlay.addEventListener('transitionend', onOutroEnd);
    overlay.classList.add('is-leaving');
    introTimerFinish = setTimeout(completeOutro, outroMs);
};

window.skipNucomuIntro = function() {
    if (introIsFinished || introIsLeaving) return;
    introIsLeaving = true;
    window.nucomuIntroIsDone = true;
    cleanupOpeningListeners();

    if (introRafId) {
        cancelAnimationFrame(introRafId);
        introRafId = null;
    }
    if (introTimerPortal) clearTimeout(introTimerPortal);
    if (introTimerFinish) clearTimeout(introTimerFinish);

    const overlay = document.getElementById('nucomu-intro-overlay');
    if (!overlay) {
        finishNucomuIntro();
        return;
    }

    document.documentElement.classList.add('nucomu-intro-leaving');
    warmUpAboutVideo();
    syncAboutIdentityUrl();

    let done = false;
    const completeSkip = () => {
        if (done) return;
        done = true;
        overlay.removeEventListener('transitionend', onSkipEnd);
        finishNucomuIntro();
    };
    const onSkipEnd = (e) => {
        if (e.target === overlay && e.propertyName === 'opacity') {
            completeSkip();
        }
    };

    overlay.addEventListener('transitionend', onSkipEnd);
    overlay.classList.add('is-fading');
    introTimerFinish = setTimeout(completeSkip, 380);
};

window.unlockAboutStage = function(options = {}) {
    const opts = options || {};
    const root = document.documentElement;
    if (root.classList.contains('about-stage-locked')) {
        root.classList.remove('about-stage-locked');
        root.style.overflow = '';
        root.style.height = '';
        if (document.body) {
            document.body.style.overflow = '';
            document.body.style.height = '';
        }
        window.dispatchEvent(new CustomEvent('nucomu:about-unlocked'));
    }

    if (opts.targetId) {
        const targetEl = document.getElementById(opts.targetId);
        if (targetEl) {
            requestAnimationFrame(() => {
                targetEl.scrollIntoView({ behavior: opts.instant ? 'auto' : 'smooth', block: 'start' });
                setTimeout(() => {
                    if (typeof window.updateNavbarTheme === 'function') {
                        window.updateNavbarTheme();
                    }
                }, 120);
            });
        }
    }
};

function finishNucomuIntro() {
    if (introIsFinished) return;
    introIsFinished = true;
    window.nucomuIntroIsDone = true;
    window.__nucomuIntroUnlockedAt = performance.now();
    cleanupOpeningListeners();

    if (introRafId) {
        cancelAnimationFrame(introRafId);
        introRafId = null;
    }
    if (introTimerPortal) clearTimeout(introTimerPortal);
    if (introTimerFinish) clearTimeout(introTimerFinish);

    const introVideo = document.getElementById('nucomu-intro-video');
    if (introVideo && !introVideo.paused) {
        try { introVideo.pause(); } catch (e) {}
    }

    try {
        sessionStorage.setItem('nucomu_intro_seen', '1');
    } catch (e) {
        // Fallback for private browsing
    }

    const overlay = document.getElementById('nucomu-intro-overlay');
    if (overlay) {
        overlay.setAttribute('aria-hidden', 'true');
        overlay.remove();
    }

    document.documentElement.classList.remove('nucomu-intro-active', 'nucomu-intro-play', 'nucomu-intro-portal-open', 'nucomu-intro-leaving');
    document.documentElement.classList.add('nucomu-intro-seen');
    warmUpAboutVideo();

    // Restore hash anchor target after overflow unlock (if user opened a direct section URL like /#menu or /#home)
    const rawHash = (window.location.hash || '').replace(/^#/, '').trim();
    const hasNonAboutHash = Boolean(rawHash && rawHash !== 'about' && rawHash !== 'our-story-section');
    if (hasNonAboutHash) {
        window.unlockAboutStage({
            targetId: window.innerWidth >= 768 ? rawHash : null,
            instant: true
        });
    } else {
        syncAboutIdentityUrl();
        if (!document.documentElement.classList.contains('about-stage-locked')) {
            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
        }
    }

    // Dispatch immediately and also via microtask/event queue so late listeners catch it
    window.dispatchEvent(new CustomEvent('nucomu:intro-done'));
    setTimeout(() => {
        window.dispatchEvent(new CustomEvent('nucomu:intro-done'));
    }, 0);
}

function attachOpeningExitListeners() {
    if (detachOpeningListeners) return;

    let touchY = null;
    let touchStartedReady = false;
    const isGestureReady = () => performance.now() >= introInteractiveAt;
    window.__nucomuOpeningTouchReady = isGestureReady;

    const onWheel = (e) => {
        if (!document.documentElement.classList.contains('nucomu-intro-active')) return;
        e.preventDefault();
        if (introIsLeaving || !isGestureReady()) return;
        if (Math.abs(e.deltaY) >= 8) {
            window.enterNucomuAboutFromOpening();
        }
    };

    const onTouchStart = (e) => {
        if (!document.documentElement.classList.contains('nucomu-intro-active')) return;
        touchStartedReady = !introIsLeaving && isGestureReady();
        if (touchStartedReady && e.touches && e.touches.length === 1) {
            touchY = e.touches[0].clientY;
        } else {
            touchY = null;
        }
        if (document.documentElement.classList.contains('nucomu-intro-portal-open')) {
            warmUpAboutVideo();
        }
    };

    const onTouchMove = (e) => {
        if (!document.documentElement.classList.contains('nucomu-intro-active')) return;
        e.preventDefault();
        if (introIsLeaving || !touchStartedReady || !isGestureReady() || touchY === null || !e.touches || e.touches.length !== 1) return;
        const dy = touchY - e.touches[0].clientY;
        if (Math.abs(dy) >= 40) {
            touchY = null;
            touchStartedReady = false;
            window.enterNucomuAboutFromOpening();
        }
    };

    const onTouchEnd = () => {
        touchY = null;
        touchStartedReady = false;
    };

    const onKeyDown = (e) => {
        if (!document.documentElement.classList.contains('nucomu-intro-active')) return;
        if (e.key === 'Escape') {
            e.preventDefault();
            window.skipNucomuIntro();
            return;
        }
        if (!isGestureReady()) return;
        if (['ArrowDown', 'PageDown', ' ', 'Enter'].includes(e.key)) {
            e.preventDefault();
            window.enterNucomuAboutFromOpening();
        }
    };

    window.addEventListener('wheel', onWheel, { passive: false });
    window.addEventListener('touchstart', onTouchStart, { passive: true });
    window.addEventListener('touchmove', onTouchMove, { passive: false });
    window.addEventListener('touchend', onTouchEnd, { passive: true });
    window.addEventListener('keydown', onKeyDown);

    detachOpeningListeners = () => {
        window.removeEventListener('wheel', onWheel);
        window.removeEventListener('touchstart', onTouchStart);
        window.removeEventListener('touchmove', onTouchMove);
        window.removeEventListener('touchend', onTouchEnd);
        window.removeEventListener('keydown', onKeyDown);
        delete window.__nucomuOpeningTouchReady;
    };
}

function initNucomuIntro() {
    const overlay = document.getElementById('nucomu-intro-overlay');
    if (!overlay) {
        window.nucomuIntroIsDone = true;
        window.dispatchEvent(new CustomEvent('nucomu:intro-done'));
        return;
    }

    let hasSeen = false;
    try {
        hasSeen = sessionStorage.getItem('nucomu_intro_seen') === '1';
    } catch (e) {
        hasSeen = true;
    }

    if (hasSeen || document.documentElement.classList.contains('nucomu-intro-seen')) {
        finishNucomuIntro();
        return;
    }

    const introVideo = document.getElementById('nucomu-intro-video');
    const introPoster = document.getElementById('nucomu-intro-poster');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isMobileViewport = window.innerWidth < 768;

    let videoIsActivelyPlaying = false;
    let portalReadyToReveal = false;

    const isPosterVisuallyReady = () => {
        if (!introPoster || introPoster.dataset.errorOnly === '1') return false;
        return introPoster.complete && introPoster.naturalWidth > 0;
    };

    const revealPortalSmoothly = () => {
        if (introIsFinished || introIsLeaving || window.nucomuIntroIsDone) return;
        if (document.documentElement.classList.contains('nucomu-intro-portal-open')) return;
        document.documentElement.classList.add('nucomu-intro-portal-open');
        // Let visitors actually enjoy the mist reveal & moving video before swipe-scroll can dismiss it
        introInteractiveAt = performance.now() + (isMobileViewport ? 700 : 620);
        attachOpeningExitListeners();
        setTimeout(() => {
            if (!introIsFinished) warmUpAboutVideo();
        }, isMobileViewport ? 450 : 250);
    };

    const markVideoActivelyPlaying = () => {
        if (videoIsActivelyPlaying) return;
        if (introVideo && !introVideo.paused && introVideo.readyState >= 2) {
            videoIsActivelyPlaying = true;
            if (portalReadyToReveal) {
                requestAnimationFrame(revealPortalSmoothly);
            }
        }
    };

    if (introVideo) {
        introVideo.muted = true;
        introVideo.loop = true;
        introVideo.playsInline = true;

        const isErrorOnlyPoster = introPoster && introPoster.dataset.errorOnly === '1';
        const hideIntroPoster = () => {
            if (introPoster) {
                introPoster.classList.add('opacity-0');
            }
        };
        const fallbackIntroPosterOnly = () => {
            introVideo.classList.add('opacity-0');
            if (introPoster) {
                introPoster.classList.remove('opacity-0');
            }
            videoIsActivelyPlaying = true;
            if (portalReadyToReveal) {
                revealPortalSmoothly();
            }
            try { introVideo.pause(); } catch (e) {}
        };

        if (!isErrorOnlyPoster) {
            introVideo.addEventListener('playing', hideIntroPoster, { once: true });
            introVideo.addEventListener('timeupdate', hideIntroPoster, { once: true });
            if (introVideo.readyState >= 3 && !introVideo.paused) {
                hideIntroPoster();
            }
        }
        introVideo.addEventListener('playing', markVideoActivelyPlaying);
        introVideo.addEventListener('timeupdate', markVideoActivelyPlaying);
        introVideo.addEventListener('canplay', markVideoActivelyPlaying);
        introVideo.addEventListener('error', fallbackIntroPosterOnly);
        const introSource = introVideo.querySelector('source');
        if (introSource) {
            introSource.addEventListener('error', fallbackIntroPosterOnly);
        }

        // Defensive loop guard so opening video always completes and restarts cleanly
        introVideo.addEventListener('ended', () => {
            if (introIsFinished || introIsLeaving || prefersReducedMotion) return;
            try {
                introVideo.currentTime = 0;
                const rp = introVideo.play();
                if (rp && typeof rp.catch === 'function') rp.catch(() => {});
            } catch (e) {}
        });

        if (!prefersReducedMotion) {
            const ensureIntroPlay = () => {
                if (introIsFinished || introIsLeaving || document.hidden) return;
                const p = introVideo.play();
                if (p && typeof p.catch === 'function') {
                    p.catch(() => {});
                }
            };
            introVideo.addEventListener('canplay', ensureIntroPlay, { once: true });
            window.addEventListener('touchstart', ensureIntroPlay, { once: true, passive: true });
            ensureIntroPlay();
            markVideoActivelyPlaying();
        } else {
            introVideo.pause();
        }
    } else {
        videoIsActivelyPlaying = true;
    }

    if (prefersReducedMotion) {
        document.documentElement.classList.add('nucomu-intro-portal-open');
        introInteractiveAt = performance.now();
        attachOpeningExitListeners();
        return;
    }

    // Warm DM Sans non-blocking in background so logo & video transitions never stall waiting for fonts
    if ('fonts' in document) {
        document.fonts.load('600 14px "DM Sans"').catch(() => {});
    }

    // Keep touch/scroll guards active immediately during Opening so premature swipes never leak into About
    introInteractiveAt = Infinity;
    attachOpeningExitListeners();

    // Respect inline Frame-0 nucomu-intro-play start time so external scripts never add a second startup wait
    const logoPlayMs = isMobileViewport ? 780 : 960;
    const maxFallbackMs = isMobileViewport ? 480 : 600;
    const alreadyElapsed = Math.max(0, performance.now() - (window.__nucomuIntroStartTime || performance.now()));
    const remainingLogoMs = document.documentElement.classList.contains('nucomu-intro-play')
        ? Math.max(120, logoPlayMs - alreadyElapsed)
        : logoPlayMs;

    introRafId = requestAnimationFrame(() => {
        introRafId = null;
        if (introIsFinished || window.nucomuIntroIsDone) return;

        document.documentElement.classList.add('nucomu-intro-play');

        introTimerPortal = setTimeout(() => {
            if (introIsFinished || window.nucomuIntroIsDone) return;
            portalReadyToReveal = true;
            markVideoActivelyPlaying();

            if (videoIsActivelyPlaying || isPosterVisuallyReady()) {
                requestAnimationFrame(revealPortalSmoothly);
            } else {
                introTimerVideoFallback = setTimeout(revealPortalSmoothly, maxFallbackMs);
            }
        }, remainingLogoMs);
    });
}

/* ==========================================================================
   0. HERO 4-SLIDE SLIDER ENGINE (7s Auto-Transition & Editorial Controls)
   ========================================================================== */
/**
 * WAKTU PERGANTIAN SLIDE OTOMATIS (Milidetik)
 * Nilai 7000 = 7 detik sesuai spesifikasi.
 */
const SLIDE_INTERVAL = 7000;

/**
 * PALET WARNA BACKGROUND HERO
 * [0] Slide 0 (Fresh Beans)      -> #242424 (Dark Charcoal Canvas)
 * [1] Slide 1 (Fresh Brew)       -> #141414 (Dark Charcoal)
 * [2] Slide 2 (Sweet Moment)     -> #1A1A1A (Dark Slate)
 */
const HERO_BG_COLORS = [
    '#140E0A',
    '#FFFFFF',
    '#1A1113',
    '#121212'
];

let heroCurrentIndex = 0;
let heroTimerId = null;
let heroIsPaused = false;
let heroIsVisibleOnScreen = true;

function getActiveHeroSlides() {
    const isDesktop = window.matchMedia('(min-width: 768px)').matches;
    const desktopWrapper = document.getElementById('desktop-hero-banners-wrapper');
    const mobileWrapper = document.getElementById('mobile-hero-fallback-wrapper');

    if (desktopWrapper && isDesktop) {
        return desktopWrapper.querySelectorAll('.hero-slide-item');
    }
    if (mobileWrapper && !isDesktop) {
        return mobileWrapper.querySelectorAll('.hero-slide-item');
    }

    const defaultWrapper = document.getElementById('default-hero-slides-wrapper');
    if (defaultWrapper) {
        return defaultWrapper.querySelectorAll('.hero-slide-item');
    }

    return document.querySelectorAll('.hero-slide-item');
}

function getActiveHeroDots() {
    const isDesktop = window.matchMedia('(min-width: 768px)').matches;
    const desktopDots = document.getElementById('desktop-hero-dots');
    const mobileDots = document.getElementById('mobile-hero-dots');

    if (desktopDots && isDesktop) {
        return desktopDots.querySelectorAll('.hero-dot-btn');
    }
    if (mobileDots && !isDesktop) {
        return mobileDots.querySelectorAll('.hero-dot-btn');
    }

    const defaultDots = document.getElementById('default-hero-dots');
    if (defaultDots) {
        return defaultDots.querySelectorAll('.hero-dot-btn');
    }

    return document.querySelectorAll('.hero-dot-btn');
}

function sampleBannerMediaTopColor(mediaEl, isOverlay) {
    try {
        const srcW = mediaEl.naturalWidth || mediaEl.videoWidth || 0;
        const srcH = mediaEl.naturalHeight || mediaEl.videoHeight || 0;
        if (!srcW || !srcH) return null;

        const canvas = document.createElement('canvas');
        canvas.width = 16;
        canvas.height = 4;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        if (!ctx) return null;

        const sampleHeight = Math.max(1, Math.round(srcH * 0.14));
        ctx.drawImage(mediaEl, 0, 0, srcW, sampleHeight, 0, 0, 16, 4);
        const pixels = ctx.getImageData(0, 0, 16, 4).data;

        let rSum = 0;
        let gSum = 0;
        let bSum = 0;
        const pixelCount = pixels.length / 4;
        for (let i = 0; i < pixels.length; i += 4) {
            rSum += pixels[i];
            gSum += pixels[i + 1];
            bSum += pixels[i + 2];
        }

        let r = Math.round(rSum / pixelCount);
        let g = Math.round(gSum / pixelCount);
        let b = Math.round(bSum / pixelCount);

        if (isOverlay) {
            // Mode overlay memakai gradient gelap di atas media
            const tint = 0.45;
            return {
                color: `rgb(${Math.round(r * tint)}, ${Math.round(g * tint)}, ${Math.round(b * tint)})`,
                theme: 'dark'
            };
        }

        const brightness = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
        const theme = brightness < 0.52 ? 'dark' : 'light';

        // Jaga kontras teks/logo navbar pada area banner bernuansa medium
        if (theme === 'dark' && brightness > 0.28) {
            const factor = 0.65;
            r = Math.round(r * factor + 20 * (1 - factor));
            g = Math.round(g * factor + 14 * (1 - factor));
            b = Math.round(b * factor + 10 * (1 - factor));
        } else if (theme === 'light' && brightness < 0.78) {
            const factor = 0.55;
            r = Math.round(r * factor + 249 * (1 - factor));
            g = Math.round(g * factor + 249 * (1 - factor));
            b = Math.round(b * factor + 249 * (1 - factor));
        }

        return {
            color: `rgb(${r}, ${g}, ${b})`,
            theme
        };
    } catch (e) {
        return null;
    }
}

function applyBannerTopThemeFromMedia(slide, mediaEl) {
    if (!slide || !mediaEl) return;
    const layoutMode = slide.getAttribute('data-layout-mode') || 'poster';
    if (layoutMode === 'split') return;

    const sampled = sampleBannerMediaTopColor(mediaEl, layoutMode === 'overlay');
    if (!sampled) return;

    slide.setAttribute('data-bg-color', sampled.color);
    slide.setAttribute('data-theme', sampled.theme);

    const activeSlides = getActiveHeroSlides();
    if (activeSlides[heroCurrentIndex] === slide) {
        syncHeroThemeAndColor(slide, heroCurrentIndex);
    }
}

function bindBannerTopSampler(mediaEl, readyProp, readyEvent) {
    const slide = mediaEl.closest('.hero-banner-slide');
    if (!slide) return;
    const layoutMode = slide.getAttribute('data-layout-mode') || 'poster';
    if (layoutMode === 'split') return;

    if (!mediaEl.dataset.topSampleBound) {
        mediaEl.dataset.topSampleBound = '1';
        mediaEl.addEventListener(readyEvent, () => {
            if (readyProp === 'complete' && (!mediaEl.naturalWidth || mediaEl.src.startsWith('data:image/svg'))) {
                return;
            }
            applyBannerTopThemeFromMedia(slide, mediaEl);
        });
    }

    const isReady = readyProp === 'complete'
        ? (mediaEl.complete && mediaEl.naturalWidth > 0 && !mediaEl.src.startsWith('data:image/svg'))
        : (mediaEl.readyState >= 2);
    if (isReady) {
        applyBannerTopThemeFromMedia(slide, mediaEl);
    }
}

function loadDesktopBannerMedia() {
    const isDesktop = window.matchMedia('(min-width: 768px)').matches;
    if (!isDesktop) return;

    const desktopWrapper = document.getElementById('desktop-hero-banners-wrapper');
    if (!desktopWrapper) return;

    // Load images only on desktop (avoid re-fetching when already loaded)
    desktopWrapper.querySelectorAll('img[data-desktop-src]').forEach(img => {
        const src = img.getAttribute('data-desktop-src');
        if (src && img.dataset.loadedDesktopSrc !== src) {
            img.dataset.loadedDesktopSrc = src;
            img.src = src;
        }
        bindBannerTopSampler(img, 'complete', 'load');
    });

    // Load and play videos only on desktop
    desktopWrapper.querySelectorAll('video[data-desktop-src]').forEach(video => {
        const src = video.getAttribute('data-desktop-src');
        const source = video.querySelector('source');
        if (source && src && source.dataset.loadedDesktopSrc !== src) {
            source.dataset.loadedDesktopSrc = src;
            source.src = src;
            video.load();
        }
        bindBannerTopSampler(video, 'readyState', 'loadeddata');
    });
}

function initHeroPromoCountdown() {
    const countdownEl = document.getElementById('hero-promo-countdown');
    if (!countdownEl) return;

    const initialSeconds = parseInt(countdownEl.getAttribute('data-duration-seconds') || '6312', 10);
    let remaining = Number.isFinite(initialSeconds) && initialSeconds > 0 ? initialSeconds : 6312;

    const formatCountdown = (totalSeconds) => {
        const hrs = Math.floor(totalSeconds / 3600);
        const mins = Math.floor((totalSeconds % 3600) / 60);
        const secs = totalSeconds % 60;
        return `${String(hrs).padStart(2, '0')}H : ${String(mins).padStart(2, '0')}M : ${String(secs).padStart(2, '0')}S`;
    };

    countdownEl.textContent = formatCountdown(remaining);
    if (window.__heroPromoCountdownTimer) {
        clearInterval(window.__heroPromoCountdownTimer);
    }

    window.__heroPromoCountdownTimer = setInterval(() => {
        if (document.hidden) return;
        remaining = remaining > 1 ? remaining - 1 : initialSeconds;
        countdownEl.textContent = formatCountdown(remaining);
    }, 1000);
}

window.copyHeroPromoCode = function(code, btn) {
    const applyCopiedFeedback = () => {
        if (!btn) return;
        const originalCode = btn.getAttribute('data-code') || code;
        btn.textContent = 'TERSALIN!';
        btn.classList.add('!border-[#E5C595]/60', '!text-[#F6DFA2]');
        if (btn.__copyResetTimer) clearTimeout(btn.__copyResetTimer);
        btn.__copyResetTimer = setTimeout(() => {
            btn.textContent = originalCode;
            btn.classList.remove('!border-[#E5C595]/60', '!text-[#F6DFA2]');
        }, 1800);
    };

    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
        navigator.clipboard.writeText(code).then(applyCopiedFeedback).catch(() => {
            fallbackCopyText(code);
            applyCopiedFeedback();
        });
    } else {
        fallbackCopyText(code);
        applyCopiedFeedback();
    }
};

function fallbackCopyText(text) {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    try {
        document.execCommand('copy');
    } catch (e) {}
    document.body.removeChild(textarea);
}

let heroCoffeeVariants = [];
let heroCoffeeVariantIndex = 0;
let heroCoffeeSwapOutTimer = null;
let heroCoffeeSwapInTimer = null;
let heroOrderFeedbackTimer = null;

function initHeroCoffeeShowcase() {
    const showcase = document.getElementById('hero-coffee-showcase');
    if (!showcase) return false;

    try {
        heroCoffeeVariants = JSON.parse(showcase.getAttribute('data-variants') || '[]');
    } catch (e) {
        heroCoffeeVariants = [];
    }

    if (!Array.isArray(heroCoffeeVariants) || !heroCoffeeVariants.length) return false;

    // Preload all variant cup images so clicking any thumbnail animates without image lag
    heroCoffeeVariants.forEach((variant) => {
        if (variant && variant.image_url) {
            const preloadImg = new Image();
            preloadImg.src = variant.image_url;
        }
    });

    return true;
}

window.selectHeroCoffeeVariant = function(index) {
    if (!Array.isArray(heroCoffeeVariants) || !heroCoffeeVariants.length) return;
    if (index < 0 || index >= heroCoffeeVariants.length || index === heroCoffeeVariantIndex) return;

    const showcase = document.getElementById('hero-coffee-showcase');
    if (!showcase) return;

    heroCoffeeVariantIndex = index;
    const variant = heroCoffeeVariants[index];
    resetHeroTimerIfActive();

    // Update thumbnail active border/glow state immediately
    showcase.querySelectorAll('.hero-variant-thumb').forEach((btn, idx) => {
        const isActive = idx === index;
        btn.classList.toggle('is-active', isActive);
        btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });

    const cupImg = document.getElementById('hero-variant-cup-img');
    const watermarkEl = document.getElementById('hero-variant-watermark');
    const titleEl = document.getElementById('hero-variant-title');
    const descEl = document.getElementById('hero-variant-desc');
    const priceEl = document.getElementById('hero-variant-price');
    const taglineEl = document.getElementById('hero-variant-tagline');
    const taglineSubEl = document.getElementById('hero-variant-tagline-sub');
    const spotlightEl = document.getElementById('hero-variant-spotlight');
    const heroSection = document.getElementById('home');
    const heroOffset = document.getElementById('hero-navbar-offset');
    const slideZero = showcase.closest('.hero-slide-item') || document.getElementById('hero-slide-0');
    const textAnimBlocks = showcase.querySelectorAll('.hero-glace-text-anim');

    const applyVariantContent = () => {
        if (cupImg) {
            cupImg.src = variant.image_url;
            cupImg.alt = variant.name;
        }
        if (watermarkEl) watermarkEl.textContent = variant.watermark;
        if (titleEl) titleEl.innerHTML = variant.title_html;
        if (descEl) descEl.textContent = variant.description;
        if (priceEl) priceEl.textContent = variant.price_formatted;
        if (taglineEl) taglineEl.textContent = variant.tagline;
        if (taglineSubEl) taglineSubEl.textContent = variant.tagline_sub;

        if (spotlightEl && variant.spotlight_color) {
            spotlightEl.style.background = `radial-gradient(circle 440px at 50% 56%, ${variant.spotlight_color} 0%, rgba(90, 48, 24, 0.12) 45%, transparent 74%)`;
        }
        if (variant.bg_color) {
            if (slideZero) slideZero.setAttribute('data-bg-color', variant.bg_color);
            if (!slideZero || slideZero.classList.contains('active')) {
                if (heroSection) heroSection.style.backgroundColor = variant.bg_color;
                if (heroOffset) heroOffset.style.backgroundColor = variant.bg_color;
                document.documentElement.style.setProperty('--hero-bg-color', variant.bg_color);
                if (typeof window.updateNavbarTheme === 'function') {
                    window.updateNavbarTheme();
                }
            }
        }
    };

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
        applyVariantContent();
        return;
    }

    if (heroCoffeeSwapOutTimer) clearTimeout(heroCoffeeSwapOutTimer);
    if (heroCoffeeSwapInTimer) clearTimeout(heroCoffeeSwapInTimer);

    const animTargets = [cupImg, watermarkEl, ...textAnimBlocks].filter(Boolean);
    animTargets.forEach((el) => {
        el.classList.remove('is-swapping-in');
        el.classList.add('is-swapping-out');
    });

    heroCoffeeSwapOutTimer = setTimeout(() => {
        applyVariantContent();

        animTargets.forEach((el) => {
            el.classList.remove('is-swapping-out');
            void el.offsetWidth;
            el.classList.add('is-swapping-in');
        });

        heroCoffeeSwapInTimer = setTimeout(() => {
            animTargets.forEach((el) => el.classList.remove('is-swapping-in'));
        }, 560);
    }, 170);
};

window.orderActiveHeroCoffee = function() {
    const variant = heroCoffeeVariants[heroCoffeeVariantIndex];
    if (!variant) {
        const menuSection = document.getElementById('menu');
        if (menuSection) menuSection.scrollIntoView({ behavior: 'smooth' });
        return;
    }

    if (typeof window.addToCart === 'function') {
        window.addToCart(variant.id, variant.name, variant.price, [], variant.image_url);
        const labelEl = document.getElementById('hero-variant-order-label');
        const btnEl = document.getElementById('hero-variant-order-btn');
        if (labelEl && btnEl) {
            labelEl.textContent = 'Masuk Keranjang ✓';
            btnEl.classList.add('!bg-white', '!text-[#140E0A]', '!border-white');
            if (heroOrderFeedbackTimer) clearTimeout(heroOrderFeedbackTimer);
            heroOrderFeedbackTimer = setTimeout(() => {
                labelEl.textContent = 'Pesan Sekarang';
                btnEl.classList.remove('!bg-white', '!text-[#140E0A]', '!border-white');
            }, 1600);
        }
    } else {
        const menuSection = document.getElementById('menu');
        if (menuSection) menuSection.scrollIntoView({ behavior: 'smooth' });
    }
};

function initHeroSlider() {
    const heroSection = document.getElementById('home');
    if (!heroSection) return;

    initHeroPromoCountdown();

    // Load desktop banner media if screen width >= 768px
    loadDesktopBannerMedia();

    // Sync carousel control visibility per active viewport (desktop vs mobile)
    const syncBreakpointControls = () => {
        const activeSlides = getActiveHeroSlides();
        const isDesktop = window.matchMedia('(min-width: 768px)').matches;
        const desktopArrows = heroSection.querySelectorAll('.hero-nav-arrow');
        const desktopDots = document.getElementById('desktop-hero-dots');
        const mobileDots = document.getElementById('mobile-hero-dots');
        const defaultDots = document.getElementById('default-hero-dots');

        if (desktopDots || mobileDots) {
            const desktopHasMultiple = isDesktop && activeSlides.length > 1;
            desktopArrows.forEach(arrow => arrow.style.display = desktopHasMultiple ? '' : 'none');
            if (desktopDots) desktopDots.style.display = desktopHasMultiple ? '' : 'none';
            if (mobileDots) mobileDots.style.display = (!isDesktop && activeSlides.length > 1) ? '' : 'none';
        } else if (defaultDots) {
            const hasMultiple = activeSlides.length > 1;
            desktopArrows.forEach(arrow => arrow.style.display = hasMultiple ? '' : 'none');
            defaultDots.style.display = hasMultiple ? '' : 'none';
        }
    };

    // Initialize click-only coffee variants showcase inside Slide 1
    initHeroCoffeeShowcase();

    // Listen for screen resize across mobile/desktop breakpoint
    const mql = window.matchMedia('(min-width: 768px)');
    if (mql && mql.addEventListener) {
        mql.addEventListener('change', (e) => {
            heroCurrentIndex = 0;
            if (e.matches) {
                loadDesktopBannerMedia();
            }
            syncBreakpointControls();
            renderHeroSlide(heroCurrentIndex);
            resetHeroTimerIfActive();
        });
    }

    syncBreakpointControls();
    const slides = getActiveHeroSlides();
    if (!slides.length) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Set initial slide
    renderHeroSlide(heroCurrentIndex);

    function startHeroTimer() {
        if (!prefersReducedMotion && !heroIsPaused) {
            startHeroAutoSlide();
        }
    }

    const isIntroPending = document.documentElement.classList.contains('nucomu-intro-active') && !window.nucomuIntroIsDone;

    if (isIntroPending) {
        window.addEventListener('nucomu:intro-done', () => {
            startHeroTimer();
        }, { once: true });
        // Fallback safety in case event was missed
        setTimeout(() => {
            if (!heroTimerId && !heroIsPaused && heroIsVisibleOnScreen) {
                startHeroTimer();
            }
        }, 5000);
    } else {
        startHeroTimer();
    }

    // Pause on desktop hover, resume on mouse leave
    heroSection.addEventListener('mouseenter', () => {
        if (!heroIsPaused) {
            clearHeroAutoSlide();
        }
    });

    heroSection.addEventListener('mouseleave', () => {
        if (!prefersReducedMotion && !heroIsPaused && heroIsVisibleOnScreen) {
            startHeroAutoSlide();
        }
    });

    // Pastikan klik mouse pada kontrol tidak meninggalkan fokus yang menempel
    heroSection.querySelectorAll('.hero-nav-arrow, .hero-dot-btn, #hero-pause-btn').forEach(btn => {
        btn.addEventListener('mouseup', function() {
            this.blur();
        });
    });

    // Pause when hero receives focus, resume on blur
    heroSection.addEventListener('focusin', () => {
        if (!heroIsPaused) {
            clearHeroAutoSlide();
        }
    });

    heroSection.addEventListener('focusout', () => {
        if (!prefersReducedMotion && !heroIsPaused && heroIsVisibleOnScreen) {
            startHeroAutoSlide();
        }
    });

    // Keyboard navigation when hero section is focused
    heroSection.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') {
            e.preventDefault();
            window.nextHeroSlide();
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            window.prevHeroSlide();
        }
    });

    // Subtle 3D parallax effect on desktop fine pointers
    if (window.matchMedia('(pointer: fine)').matches && !prefersReducedMotion) {
        heroSection.addEventListener('mousemove', (e) => {
            const rect = heroSection.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            const activeSlide = getActiveHeroSlides()[heroCurrentIndex];
            if (!activeSlide) return;

            const productEl = activeSlide.querySelector('.hero-product-layer');
            const headlineEl = activeSlide.querySelector('.hero-giant-headline');
            const floaters = activeSlide.querySelectorAll('.hero-floater');

            if (productEl) {
                productEl.style.transform = `translate(${x * 12}px, ${y * 12}px)`;
            }
            if (headlineEl) {
                headlineEl.style.transform = `translate(${x * -8}px, ${y * -8}px)`;
            }
            floaters.forEach((floater) => {
                const depth = parseFloat(floater.dataset.depth || '20');
                floater.style.transform = `translate(${x * depth}px, ${y * depth}px)`;
            });

            // 3D Vortex Scene Parallax & Tilt
            const vortexScene = activeSlide.querySelector('.hero-vortex-scene');
            if (vortexScene) {
                vortexScene.style.transform = `rotateY(${x * 14}deg) rotateX(${-y * 10}deg)`;
            }
            const vortexNodes = activeSlide.querySelectorAll('.vortex-bean-node[data-depth]');
            vortexNodes.forEach((node) => {
                const depth = parseFloat(node.dataset.depth || '20');
                node.style.marginLeft = `${x * depth * 1.4}px`;
                node.style.marginTop = `${y * depth * 1.4}px`;
            });

            // Slide 1 Background Headline (PARTNER / RICH AROMA) Parallax
            const partnerEl = activeSlide.querySelector('.hero-partner-text, .hero-rich-aroma');
            if (partnerEl) {
                partnerEl.style.transform = `translate(${x * -8}px, ${y * -8}px)`;
            }
        });

        heroSection.addEventListener('mouseleave', () => {
            const activeSlide = getActiveHeroSlides()[heroCurrentIndex];
            if (!activeSlide) return;
            const productEl = activeSlide.querySelector('.hero-product-layer');
            const headlineEl = activeSlide.querySelector('.hero-giant-headline');
            const floaters = activeSlide.querySelectorAll('.hero-floater');
            if (productEl) productEl.style.transform = '';
            if (headlineEl) headlineEl.style.transform = '';
            floaters.forEach((floater) => {
                floater.style.transform = '';
            });

            const vortexScene = activeSlide.querySelector('.hero-vortex-scene');
            if (vortexScene) vortexScene.style.transform = '';
            const vortexNodes = activeSlide.querySelectorAll('.vortex-bean-node[data-depth]');
            vortexNodes.forEach((node) => {
                node.style.marginLeft = '';
                node.style.marginTop = '';
            });

            const partnerEl = activeSlide.querySelector('.hero-partner-text, .hero-rich-aroma');
            if (partnerEl) partnerEl.style.transform = '';
        });
    }

    // Pause when browser tab is not active / hidden
    document.addEventListener('visibilitychange', () => {
        const currentSlides = getActiveHeroSlides();
        const activeVideo = currentSlides[heroCurrentIndex]?.querySelector('video');
        if (document.hidden) {
            clearHeroAutoSlide();
            if (activeVideo && !activeVideo.paused) {
                activeVideo.pause();
            }
        } else {
            if (activeVideo && heroIsVisibleOnScreen) {
                activeVideo.play().catch(() => {});
            }
            if (!prefersReducedMotion && !heroIsPaused && heroIsVisibleOnScreen) {
                startHeroAutoSlide();
            }
        }
    });

    // Pause auto-slide when hero is scrolled out of viewport
    if ('IntersectionObserver' in window) {
        const heroObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                heroIsVisibleOnScreen = entry.isIntersecting;
                const currentSlides = getActiveHeroSlides();
                const activeVideo = currentSlides[heroCurrentIndex]?.querySelector('video');
                if (entry.isIntersecting) {
                    if (activeVideo && activeVideo.paused) {
                        activeVideo.play().catch(() => {});
                    }
                    if (!prefersReducedMotion && !heroIsPaused) {
                        startHeroAutoSlide();
                    }
                } else {
                    clearHeroAutoSlide();
                    if (activeVideo && !activeVideo.paused) {
                        activeVideo.pause();
                    }
                }
            });
        }, { threshold: 0.25 });

        heroObserver.observe(heroSection);
    }

    // Touch swipe support for mobile
    let touchStartX = 0;
    let touchStartY = 0;

    heroSection.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
    }, { passive: true });

    heroSection.addEventListener('touchend', (e) => {
        const touchEndX = e.changedTouches[0].clientX;
        const touchEndY = e.changedTouches[0].clientY;
        const diffX = touchStartX - touchEndX;
        const diffY = touchStartY - touchEndY;

        if (Math.abs(diffX) > 40 && Math.abs(diffX) > Math.abs(diffY)) {
            if (diffX > 0) {
                window.nextHeroSlide();
            } else {
                window.prevHeroSlide();
            }
        }
    }, { passive: true });
}

function startHeroAutoSlide() {
    clearHeroAutoSlide();
    const slides = getActiveHeroSlides();
    if (slides.length <= 1) return;

    heroTimerId = setInterval(() => {
        window.nextHeroSlide();
    }, SLIDE_INTERVAL);
}

function clearHeroAutoSlide() {
    if (heroTimerId) {
        clearInterval(heroTimerId);
        heroTimerId = null;
    }
}

window.toggleHeroAutoplay = function() {
    const pauseBtns = document.querySelectorAll('#hero-pause-btn, .hero-pause-btn');
    const pauseIcons = document.querySelectorAll('#hero-pause-icon, .hero-pause-icon');

    if (heroIsPaused) {
        heroIsPaused = false;
        pauseIcons.forEach(icon => { icon.textContent = 'pause'; });
        pauseBtns.forEach(btn => btn.setAttribute('aria-label', 'Jeda tayangan slide otomatis'));
        startHeroAutoSlide();
    } else {
        heroIsPaused = true;
        pauseIcons.forEach(icon => { icon.textContent = 'play_arrow'; });
        pauseBtns.forEach(btn => btn.setAttribute('aria-label', 'Lanjutkan tayangan slide otomatis'));
        clearHeroAutoSlide();
    }
};

window.nextHeroSlide = function() {
    const slides = getActiveHeroSlides();
    if (slides.length <= 1) return;
    heroCurrentIndex = (heroCurrentIndex + 1) % slides.length;
    renderHeroSlide(heroCurrentIndex);
    resetHeroTimerIfActive();
};

window.prevHeroSlide = function() {
    const slides = getActiveHeroSlides();
    if (slides.length <= 1) return;
    heroCurrentIndex = (heroCurrentIndex - 1 + slides.length) % slides.length;
    renderHeroSlide(heroCurrentIndex);
    resetHeroTimerIfActive();
};

window.goToHeroSlide = function(index) {
    const slides = getActiveHeroSlides();
    if (index < 0 || index >= slides.length || index === heroCurrentIndex) return;
    heroCurrentIndex = index;
    renderHeroSlide(heroCurrentIndex);
    resetHeroTimerIfActive();
};

function resetHeroTimerIfActive() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReducedMotion && !heroIsPaused && heroIsVisibleOnScreen && !document.hidden) {
        startHeroAutoSlide();
    }
}

function syncHeroThemeAndColor(activeSlide, index) {
    const heroSection = document.getElementById('home');
    if (!heroSection || !activeSlide) return;

    const bgColor = activeSlide.getAttribute('data-bg-color') || HERO_BG_COLORS[index] || '#140E0A';
    heroSection.style.backgroundColor = bgColor;
    document.documentElement.style.setProperty('--hero-bg-color', bgColor);

    const heroOffset = document.getElementById('hero-navbar-offset');
    if (heroOffset) {
        heroOffset.style.backgroundColor = bgColor;
    }

    // Sinkronisasi data-navbar-theme pada hero section dengan tema slide/banner aktif
    const slideTheme = activeSlide.getAttribute('data-theme');
    const navTheme = slideTheme === 'gold' ? 'gold' : (slideTheme === 'light' ? 'light' : 'dark');
    heroSection.setAttribute('data-navbar-theme', navTheme);

    if (typeof window.updateNavbarTheme === 'function') {
        window.updateNavbarTheme();
    }
}

function renderHeroSlide(index) {
    const slides = getActiveHeroSlides();
    const dots = getActiveHeroDots();
    if (!slides.length) return;

    if (index >= slides.length) {
        index = 0;
        heroCurrentIndex = 0;
    }

    // 1. Dynamic Smooth Background & Navbar Color Transition
    syncHeroThemeAndColor(slides[index], index);

    // 2. Switch Slides & Update Accessibility (also pause off-slide videos to keep mobile lightweight)
    slides.forEach((slide, idx) => {
        const slideVid = slide.querySelector('video');
        if (idx === index) {
            slide.classList.remove('opacity-0', 'pointer-events-none', 'z-0');
            slide.classList.add('active', 'opacity-100', 'z-10');
            slide.setAttribute('aria-hidden', 'false');
            slide.removeAttribute('inert');
            if (slideVid && slideVid.paused && heroIsVisibleOnScreen && !document.hidden) {
                slideVid.play().catch(() => {});
            }
        } else {
            slide.classList.add('opacity-0', 'pointer-events-none', 'z-0');
            slide.classList.remove('active', 'opacity-100', 'z-10');
            slide.setAttribute('aria-hidden', 'true');
            slide.setAttribute('inert', '');
            if (slideVid && !slideVid.paused) {
                slideVid.pause();
            }
        }
    });

    // 4. Update Indicator Dots
    dots.forEach((dot, idx) => {
        const isBanner = slides[index]?.classList.contains('hero-banner-slide');
        if (idx === index) {
            dot.className = isBanner
                ? 'hero-dot-btn w-6 h-1.5 rounded-full bg-[#F5F2EE] transition-all duration-300'
                : 'hero-dot-btn h-1.5 rounded-full transition-all duration-300 w-6 bg-white';
            dot.setAttribute('aria-selected', 'true');
            dot.setAttribute('aria-current', 'true');
        } else {
            dot.className = isBanner
                ? 'hero-dot-btn w-2 h-1.5 rounded-full bg-white/35 hover:bg-white/70 transition-all duration-300'
                : 'hero-dot-btn h-1.5 rounded-full transition-all duration-300 w-2 bg-white/35 hover:bg-white/70';
            dot.setAttribute('aria-selected', 'false');
            dot.removeAttribute('aria-current');
        }
    });
}

/* ==========================================================================
   1. NAVBAR SCROLL & SECTION-BASED ADAPTIVE FROSTED GLASS
   - Deteksi tema section yang berada tepat di bawah navbar (probe di titik tengah navbar)
   - Section gelap (hero slide gelap, footer) -> .navbar--over-hero (kaca gelap, teks & logo terang)
   - Section terang (hero slide kue strawberry/terang, about, menu, dll) -> .navbar--scrolled (putih transparan 78%, teks & logo gelap)
   - Sembunyi saat scroll ke bawah (navbar-hidden), muncul saat scroll ke atas (navbar-visible)
   - Update tema berjalan konsisten meskipun navbar sedang tersembunyi
   ========================================================================== */
function initNavbarScroll() {
    const navbar = document.getElementById('main-navbar');
    if (!navbar) return;

    let lastScrollY = Math.max(0, window.scrollY);
    let ticking = false;
    const scrollThreshold = 10;

    /**
     * Menentukan tema ('dark' atau 'light') dan apakah hero berada tepat di bawah navbar.
     * Ketika hero berada tepat di bawah navbar (belum ter-scroll ke belakang navbar),
     * navbar menyesuaikan warna penuh dengan slide/banner hero aktif.
     */
    function parseRgbColor(colorStr) {
        if (!colorStr || colorStr === 'transparent') return null;
        const match = colorStr.match(/^rgba?\(\s*([\d.]+)[,\s]+([\d.]+)[,\s]+([\d.]+)(?:[,/\s]+([\d.]+))?\s*\)$/i);
        if (!match) return null;
        const alpha = match[4] !== undefined ? parseFloat(match[4]) : 1;
        if (Number.isNaN(alpha) || alpha < 0.85) return null;
        return {
            r: Math.round(parseFloat(match[1])),
            g: Math.round(parseFloat(match[2])),
            b: Math.round(parseFloat(match[3]))
        };
    }

    function parseHexColor(hex) {
        const clean = (hex || '').trim();
        const match = clean.match(/^#([0-9a-f]{3}|[0-9a-f]{6})$/i);
        if (!match) return null;
        let digits = match[1];
        if (digits.length === 3) {
            digits = digits.split('').map(c => c + c).join('');
        }
        return {
            r: parseInt(digits.slice(0, 2), 16),
            g: parseInt(digits.slice(2, 4), 16),
            b: parseInt(digits.slice(4, 6), 16)
        };
    }

    function isDarkRgb(rgb) {
        if (!rgb) return false;
        const brightness = (rgb.r * 299 + rgb.g * 587 + rgb.b * 114) / 1000;
        return brightness < 145;
    }

    function resolveSectionBackground(el) {
        if (el && el.id === 'home') {
            const heroBg = getComputedStyle(document.documentElement).getPropertyValue('--hero-bg-color').trim();
            const rgb = parseHexColor(heroBg) || parseRgbColor(heroBg);
            if (rgb) {
                return { rgb, css: `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})` };
            }
        }

        let node = el;
        while (node && node !== document.documentElement) {
            const rgb = parseRgbColor(getComputedStyle(node).backgroundColor);
            if (rgb) {
                return { rgb, css: `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})` };
            }
            node = node.parentElement;
        }
        return null;
    }

    function findSectionAtProbeY(probeY) {
        const selectors = ['section, footer, [data-navbar-theme]', 'main > div, main'];
        for (let s = 0; s < selectors.length; s++) {
            const candidates = document.querySelectorAll(selectors[s]);
            let matched = null;
            for (let i = 0; i < candidates.length; i++) {
                const el = candidates[i];
                const rect = el.getBoundingClientRect();
                if (rect.width <= 0 || rect.height < 24) continue;
                if (rect.top <= probeY && rect.bottom > probeY && getComputedStyle(el).visibility !== 'hidden') {
                    matched = el;
                }
            }
            if (matched) return matched;
        }
        return null;
    }

    function getNavbarStateAtScroll() {
        const navHeight = navbar.offsetHeight || 70;
        const probeY = Math.max(12, navHeight * 0.5);
        const heroSection = document.getElementById('home');

        if (heroSection) {
            const heroRect = heroSection.getBoundingClientRect();
            if (heroRect.top > 0 && heroRect.top <= navHeight + 12 && heroRect.bottom > navHeight) {
                const heroTheme = heroSection.getAttribute('data-navbar-theme');
                return {
                    theme: heroTheme === 'gold' ? 'gold' : (heroTheme === 'dark' ? 'dark' : 'light'),
                    flushHero: true,
                    overAbout: false,
                    bgColor: null
                };
            }
        }

        const isDarkDoc = document.documentElement.classList.contains('dark') || document.documentElement.getAttribute('data-theme') === 'dark';
        const matchedSection = findSectionAtProbeY(probeY);
        if (!matchedSection) {
            return {
                theme: isDarkDoc ? 'dark' : 'light',
                flushHero: false,
                overAbout: false,
                bgColor: null
            };
        }

        const resolvedBg = resolveSectionBackground(matchedSection);
        const overAbout = matchedSection.id === 'about';
        let theme = isDarkDoc ? 'dark' : 'light';
        if (matchedSection.hasAttribute('data-navbar-theme')) {
            const attrTheme = matchedSection.getAttribute('data-navbar-theme');
            theme = attrTheme === 'gold' ? 'gold' : (attrTheme === 'dark' ? 'dark' : 'light');
        } else if (resolvedBg) {
            theme = isDarkRgb(resolvedBg.rgb) ? 'dark' : 'light';
        }

        let bgColor = null;
        if (!overAbout && resolvedBg) {
            const bgIsDark = isDarkRgb(resolvedBg.rgb);
            if ((theme === 'dark' && bgIsDark) || (theme === 'light' && !bgIsDark)) {
                bgColor = resolvedBg.css;
            }
        }

        return {
            theme,
            flushHero: false,
            overAbout,
            bgColor
        };
    }

    /**
     * Terapkan tema navbar secara eksklusif (hanya satu kondisi aktif pada satu waktu)
     */
    function applyNavbarTheme() {
        const { theme, flushHero, overAbout, bgColor } = getNavbarStateAtScroll();

        navbar.classList.toggle('navbar--flush-hero', flushHero);
        navbar.classList.toggle('navbar--over-about', Boolean(overAbout));

        if (!flushHero && bgColor) {
            navbar.style.setProperty('--navbar-section-bg', bgColor);
        } else {
            navbar.style.removeProperty('--navbar-section-bg');
        }

        if (theme === 'gold') {
            navbar.classList.add('navbar--over-hero-gold');
            navbar.classList.remove('navbar--over-hero', 'navbar--scrolled', 'navbar-scrolled', 'navbar--past-hero');
        } else if (theme === 'dark') {
            navbar.classList.add('navbar--over-hero');
            navbar.classList.remove('navbar--over-hero-gold', 'navbar--scrolled', 'navbar-scrolled', 'navbar--past-hero');
        } else {
            navbar.classList.add('navbar--scrolled');
            navbar.classList.remove('navbar--over-hero', 'navbar--over-hero-gold');
        }
    }

    // Ekspor fungsi agar dapat dipanggil oleh slider hero atau event lain
    window.updateNavbarTheme = applyNavbarTheme;

    function updateNavbar() {
        const currentScrollY = Math.max(0, window.scrollY);
        const scrollDifference = currentScrollY - lastScrollY;

        // 1. Selalu perbarui tema navbar (tetap sinkron meskipun navbar sedang tersembunyi)
        applyNavbarTheme();

        // 2. Perilaku Sembunyi/Muncul saat Scroll (Hide on Scroll Down, Show on Scroll Up)
        if (currentScrollY < 80) {
            // Dekat puncak halaman: selalu tampilkan navbar
            navbar.classList.remove('navbar-hidden');
            navbar.classList.add('navbar-visible');
        } else if (scrollDifference > scrollThreshold) {
            // Scrolling ke BAWAH: sembunyikan navbar dengan transisi translateY
            navbar.classList.add('navbar-hidden');
            navbar.classList.remove('navbar-visible');
        } else if (scrollDifference < -scrollThreshold) {
            // Scrolling ke ATAS: tampilkan navbar kembali dengan transisi translateY
            navbar.classList.remove('navbar-hidden');
            navbar.classList.add('navbar-visible');
        }

        lastScrollY = currentScrollY;
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                updateNavbar();
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });

    window.addEventListener('resize', () => {
        updateNavbar();
    }, { passive: true });

    window.addEventListener('nucomu:intro-done', () => {
        updateNavbar();
    }, { passive: true });

    window.addEventListener('load', () => {
        updateNavbar();
    }, { passive: true });

    // Set status awal saat fungsi dijalankan
    updateNavbar();
}

/* ==========================================================================
   2. SCROLL SPY & URL IDENTITY SYNC (Active Nav Link & Visible Path Indicator)
   ========================================================================== */
const HOME_SECTION_PATHS = {
    home: '/home',
    facilities: '/fasilitas',
    menu: '/menu',
    gallery: '/gallery',
    reviews: '/gallery',
    layanan: '/layanan',
    contact: '/contact',
};

const MOBILE_PAGE_DEFAULT_SECTION = {
    'home-about': 'home',
    'menu': 'menu',
    'gallery-reviews': 'gallery',
    'layanan-contact': 'layanan',
};

let homeManualScrollLockUntil = 0;

function isMainHomeLandingPage() {
    return Boolean(
        document.getElementById('home') &&
        document.getElementById('facilities') &&
        document.getElementById('menu')
    );
}

function syncVisibleSectionIdentity(sectionId) {
    if (!isMainHomeLandingPage()) return;
    const targetPath = HOME_SECTION_PATHS[sectionId];
    if (!targetPath || !window.history || typeof window.history.replaceState !== 'function') return;
    if (window.location.pathname !== targetPath || window.location.hash) {
        try {
            window.history.replaceState(null, '', targetPath);
        } catch (e) {}
    }
}

function setActiveNavSection(activeId) {
    const navLinks = document.querySelectorAll('.desktop-nav-link');
    const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
    const navHighlightId = activeId === 'reviews' ? 'gallery' : activeId;

    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === `#${navHighlightId}` || (href && href.endsWith(`#${navHighlightId}`))) {
            link.classList.add('active', 'is-active');
        } else {
            link.classList.remove('active', 'is-active');
        }
    });

    mobileNavLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === `#${navHighlightId}` || (href && href.endsWith(`#${navHighlightId}`))) {
            link.classList.add('active', 'is-active');
        } else if (href && href.includes('#')) {
            link.classList.remove('active', 'is-active');
        }
    });
}

function initScrollSpy() {
    const sections = ['home', 'facilities', 'menu', 'gallery', 'reviews', 'layanan', 'contact'];

    const sectionElements = sections.map(id => document.getElementById(id)).filter(Boolean);
    if (!sectionElements.length) return;

    const initialHash = nucomuInitialHomeHash || (window.location.hash || '').replace(/^#/, '').trim();

    function syncActiveSectionFromPosition() {
        const visibleSections = sectionElements.filter((el) => {
            if (el.offsetParent === null) return false;
            const rect = el.getBoundingClientRect();
            return rect.height > 0 && rect.width > 0;
        });
        if (!visibleSections.length) return;

        const probeY = window.innerHeight * 0.35;
        let currentId = visibleSections[0].id;
        for (let i = 0; i < visibleSections.length; i++) {
            const rect = visibleSections[i].getBoundingClientRect();
            if (rect.top <= probeY) {
                currentId = visibleSections[i].id;
            }
        }
        if ((window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 24)) {
            currentId = visibleSections[visibleSections.length - 1].id;
        }

        setActiveNavSection(currentId);
        if (performance.now() >= homeManualScrollLockUntil) {
            syncVisibleSectionIdentity(currentId);
        }
    }

    if (isMainHomeLandingPage() && initialHash && HOME_SECTION_PATHS[initialHash]) {
        homeManualScrollLockUntil = performance.now() + 750;
        setActiveNavSection(initialHash);
        syncVisibleSectionIdentity(initialHash);
        if (window.innerWidth >= 768) {
            const initialTarget = document.getElementById(initialHash);
            if (initialTarget) {
                requestAnimationFrame(() => {
                    initialTarget.scrollIntoView({ behavior: 'auto', block: 'start' });
                    setActiveNavSection(initialHash);
                    syncVisibleSectionIdentity(initialHash);
                });
            }
        }
    }

    const observerOptions = {
        root: null,
        rootMargin: '-20% 0px -65% 0px',
        threshold: 0
    };

    const spyObserver = new IntersectionObserver((entries) => {
        if (performance.now() < homeManualScrollLockUntil) return;
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                syncActiveSectionFromPosition();
            }
        });
    }, observerOptions);

    sectionElements.forEach(section => spyObserver.observe(section));

    let spyScrollRaf = null;
    window.addEventListener('scroll', () => {
        if (spyScrollRaf) return;
        spyScrollRaf = requestAnimationFrame(() => {
            spyScrollRaf = null;
            if (performance.now() >= homeManualScrollLockUntil) {
                syncActiveSectionFromPosition();
            }
        });
    }, { passive: true });

    if (performance.now() >= homeManualScrollLockUntil) {
        syncActiveSectionFromPosition();
    }

    window.addEventListener('hashchange', () => {
        const hashId = (window.location.hash || '').replace(/^#/, '').trim();
        if (sections.includes(hashId)) {
            setActiveNavSection(hashId);
            syncVisibleSectionIdentity(hashId);
        }
    });

    // Keep anchor & brand home links within /home smooth on Desktop & Mobile even after replaceState changes pathname
    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || !isMainHomeLandingPage()) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;

        const link = e.target.closest('a[href]');
        if (!link) return;

        const rawHref = link.getAttribute('href') || '';
        if (!rawHref || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:') || rawHref.startsWith('javascript:')) return;

        let parsedUrl = null;
        try {
            parsedUrl = new URL(rawHref, window.location.origin);
        } catch (err) {
            return;
        }
        if (parsedUrl.origin !== window.location.origin) return;

        const linkPath = (parsedUrl.pathname || '/').replace(/\/+$/, '') || '/';
        const currentPath = (window.location.pathname || '/').replace(/\/+$/, '') || '/';
        const targetId = (parsedUrl.hash || '').replace(/^#/, '').trim();

        const isHomeBrandReset = !targetId && (linkPath === '/home' || linkPath === '/beranda');
        const effectiveTarget = isHomeBrandReset ? 'home' : targetId;

        if (!HOME_SECTION_PATHS[effectiveTarget]) return;

        const isInHomeRoutes = linkPath === '/home' || linkPath === '/beranda' || linkPath === currentPath;
        if (!isInHomeRoutes) return;

        e.preventDefault();

        if (link.closest('#mobile-drawer') && typeof window.toggleMobileDrawer === 'function') {
            window.toggleMobileDrawer(false);
        }

        if (window.innerWidth < 768 && MOBILE_SECTION_TO_PAGE[effectiveTarget] && typeof window.switchMobileHomePage === 'function') {
            window.switchMobileHomePage(MOBILE_SECTION_TO_PAGE[effectiveTarget], effectiveTarget, true);
            return;
        }

        const targetEl = document.getElementById(effectiveTarget);
        if (targetEl) {
            homeManualScrollLockUntil = performance.now() + 750;
            setActiveNavSection(effectiveTarget);
            syncVisibleSectionIdentity(effectiveTarget);
            targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            setTimeout(() => {
                if (typeof window.updateNavbarTheme === 'function') {
                    window.updateNavbarTheme();
                }
            }, 140);
        }
    });
}

/* ==========================================================================
   3. SLIDE-OUT TRANSLUCENT DRAWER NAVIGATION (NOC COFFEE INSPIRED)
   ========================================================================== */
window.toggleMobileDrawer = function(forceOpen = null) {
    const drawer = document.getElementById('mobile-drawer');
    const panel = document.getElementById('mobile-drawer-panel');
    const trigger = document.getElementById('noc-drawer-trigger');
    if (!drawer || !panel) return;

    const currentlyOpen = !drawer.classList.contains('pointer-events-none');
    const shouldOpen = forceOpen === null ? !currentlyOpen : Boolean(forceOpen);

    if (!shouldOpen) {
        drawer.classList.add('opacity-0', 'pointer-events-none');
        drawer.classList.remove('opacity-100');
        drawer.setAttribute('aria-hidden', 'true');
        panel.classList.add('translate-x-full');
        document.body.classList.remove('overflow-hidden');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
    } else {
        drawer.classList.remove('opacity-0', 'pointer-events-none');
        drawer.classList.add('opacity-100');
        drawer.setAttribute('aria-hidden', 'false');
        panel.classList.remove('translate-x-full');
        document.body.classList.add('overflow-hidden');
        if (trigger) trigger.setAttribute('aria-expanded', 'true');
    }
};

window.handleNocDrawerNav = function(event, mobilePage, targetSectionId) {
    if (event && (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0)) {
        return;
    }

    const link = event ? event.currentTarget : null;
    window.toggleMobileDrawer(false);

    if (!link) return;

    const rawHref = link.getAttribute('href') || '';
    if (!rawHref) return;

    let parsedUrl = null;
    try {
        parsedUrl = new URL(rawHref, window.location.origin);
    } catch (e) {
        return;
    }
    if (parsedUrl.origin !== window.location.origin) {
        return;
    }

    const normalizePath = (p) => (p.replace(/\/+$/, '') || '/');
    const linkPath = normalizePath(parsedUrl.pathname);
    const currentPath = normalizePath(window.location.pathname);

    const onHomeLanding = isMainHomeLandingPage();
    const onAboutStage = Boolean(document.getElementById('about') && !onHomeLanding);
    const isHomeLandingTarget = linkPath === '/home' || linkPath === '/beranda';
    const isAboutTarget = linkPath === '/' || linkPath === '/about';
    const isCatalogMenuTarget = linkPath === '/menu' || linkPath === '/daftar-menu';

    let samePage = false;
    if (onHomeLanding) {
        samePage = isHomeLandingTarget && Boolean(targetSectionId);
    } else if (onAboutStage) {
        samePage = isAboutTarget;
    } else {
        samePage = linkPath === currentPath || (isCatalogMenuTarget && Boolean(document.getElementById('catalog-menu-page')));
    }

    if (!samePage) {
        return;
    }

    if (!targetSectionId) {
        event.preventDefault();
        if (onAboutStage) {
            syncAboutIdentityUrl();
        }
        return;
    }

    const targetEl = document.getElementById(targetSectionId);
    if (!targetEl && !(window.innerWidth < 768 && mobilePage && typeof window.switchMobileHomePage === 'function')) {
        return;
    }

    event.preventDefault();

    if (window.innerWidth < 768 && mobilePage && typeof window.switchMobileHomePage === 'function') {
        window.switchMobileHomePage(mobilePage, targetSectionId, true);
    } else if (targetEl) {
        homeManualScrollLockUntil = performance.now() + 750;
        setActiveNavSection(targetSectionId);
        syncVisibleSectionIdentity(targetSectionId);
        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        setTimeout(() => {
            if (typeof window.updateNavbarTheme === 'function') {
                window.updateNavbarTheme();
            }
        }, 120);
    }
};

/* ==========================================================================
   3B. MOBILE PER-PAGE SWITCHER & GLASS BOTTOM LAY-UP BAR (< 768px)
   Mengelompokkan beranda mobile menjadi 4 halaman:
     1. home-about      -> Home + About & Fasilitas
     2. menu            -> Menu (Sendiri)
     3. gallery-reviews -> Galeri 3D + Ulasan Pelanggan
     4. layanan-contact -> Layanan & Reservasi + Lokasi & Kontak
   ========================================================================== */
const MOBILE_SECTION_TO_PAGE = {
    'home': 'home-about',
    'about': 'home-about',
    'our-story-section': 'home-about',
    'facilities': 'home-about',
    'menu': 'menu',
    'gallery': 'gallery-reviews',
    'reviews': 'gallery-reviews',
    'layanan': 'layanan-contact',
    'contact': 'layanan-contact'
};

window.switchMobileHomePage = function(pageKey, targetSectionId = null, shouldScroll = true) {
    const pages = document.querySelectorAll('.mobile-home-page');
    if (!pages.length) return;

    const validPages = ['home-about', 'menu', 'gallery-reviews', 'layanan-contact'];
    const resolvedPage = validPages.includes(pageKey) ? pageKey : 'home-about';

    if (resolvedPage !== 'home-about' || (targetSectionId && targetSectionId !== 'about' && targetSectionId !== 'our-story-section')) {
        if (typeof window.unlockAboutStage === 'function') {
            window.unlockAboutStage();
        }
    }

    document.body.setAttribute('data-mobile-home-page', resolvedPage);

    const isMobileViewport = window.innerWidth < 768;
    const isExplicitSectionJump = Boolean(targetSectionId && targetSectionId !== 'about');

    pages.forEach(pageEl => {
        const isMatch = pageEl.getAttribute('data-mobile-page') === resolvedPage;
        pageEl.classList.toggle('is-active-mobile-page', isMatch);

        if (isMatch && isMobileViewport && (resolvedPage !== 'home-about' || isExplicitSectionJump)) {
            // Pastikan elemen animasi reveal di halaman mobile yang baru dibuka langsung tampil saat pindah tab / lompat section
            pageEl.querySelectorAll('.reveal-on-scroll, .reveal-from-left, .reveal-from-right, .reveal-fade-up').forEach(el => {
                el.classList.add('is-visible');
            });
            const layananSec = pageEl.querySelector('#layanan');
            if (layananSec) layananSec.classList.add('layanan-in-view');
            const storySec = pageEl.querySelector('#our-story-section, #about');
            if (storySec && (!targetSectionId || targetSectionId === 'about' || targetSectionId === 'our-story-section')) {
                storySec.classList.add('story-in-view');
            }
            const facSec = pageEl.querySelector('[data-facilities-gallery], #facilities');
            if (facSec && (!targetSectionId || targetSectionId === 'facilities')) {
                facSec.classList.add('facility-in-view');
            }
        }
    });

    // Update tombol aktif pada Glass Lay-Up Bar bawah
    document.querySelectorAll('#mobile-glass-layup-nav [data-mobile-page-btn]').forEach(btn => {
        const isBtnActive = btn.getAttribute('data-mobile-page-btn') === resolvedPage;
        btn.classList.toggle('is-active', isBtnActive);
        if (isBtnActive) {
            btn.setAttribute('aria-current', 'page');
        } else {
            btn.removeAttribute('aria-current');
        }
        const labelSpan = btn.querySelector('span:last-child');
        if (labelSpan) {
            labelSpan.classList.toggle('font-bold', isBtnActive);
            labelSpan.classList.toggle('font-semibold', !isBtnActive);
        }
    });

    // Rekalkulasi komponen dinamis sesuai halaman yang dibuka
    if (resolvedPage === 'menu' && typeof window.distributeMenuCards === 'function') {
        setTimeout(() => {
            const activeCat = window.activeRecommendationCategory || 'all';
            window.distributeMenuCards('recommendations-cards-pool', 'recommendations-columns-container', activeCat);
        }, 20);
    } else if (resolvedPage === 'gallery-reviews') {
        setTimeout(() => {
            if (typeof window.refreshNucomu3DGallery === 'function') {
                window.refreshNucomu3DGallery();
            }
            window.dispatchEvent(new Event('resize'));
        }, 30);
    } else if (resolvedPage === 'layanan-contact') {
        const footerNavList = document.getElementById('footer-nav-list');
        if (footerNavList) {
            footerNavList.classList.add('footer-nav-visible');
        }
        setTimeout(() => {
            window.dispatchEvent(new Event('resize'));
        }, 30);
    }

    // Pastikan navbar atas terlihat dan temanya sesuai dengan halaman baru
    const navbar = document.getElementById('main-navbar');
    if (navbar) {
        navbar.classList.remove('navbar-hidden');
        navbar.classList.add('navbar-visible');
    }

    const activeUrlSection = (targetSectionId && HOME_SECTION_PATHS[targetSectionId])
        ? targetSectionId
        : (MOBILE_PAGE_DEFAULT_SECTION[resolvedPage] || 'home');

    if (shouldScroll && window.innerWidth < 768) {
        homeManualScrollLockUntil = performance.now() + 450;
        setActiveNavSection(activeUrlSection);
        syncVisibleSectionIdentity(activeUrlSection);

        if (targetSectionId && !['about', 'home', 'menu', 'gallery', 'layanan'].includes(targetSectionId)) {
            setTimeout(() => {
                const targetEl = document.getElementById(targetSectionId);
                if (targetEl) {
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                } else {
                    window.scrollTo({ top: 0, behavior: 'auto' });
                }
                if (typeof window.updateNavbarTheme === 'function') window.updateNavbarTheme();
            }, 40);
        } else {
            window.scrollTo({ top: 0, behavior: 'auto' });
            setTimeout(() => {
                if (typeof window.updateNavbarTheme === 'function') window.updateNavbarTheme();
            }, 60);
        }
    } else {
        if (window.innerWidth < 768) {
            setActiveNavSection(activeUrlSection);
            syncVisibleSectionIdentity(activeUrlSection);
        }
        if (typeof window.updateNavbarTheme === 'function') {
            setTimeout(() => window.updateNavbarTheme(), 40);
        }
    }
};

function initMobileHomePages() {
    const layupNav = document.getElementById('mobile-glass-layup-nav');
    if (!layupNav) return;

    // Set halaman awal berdasarkan URL hash jika ada
    const rawHash = (window.location.hash || '').replace(/^#/, '').trim();
    const initialPage = MOBILE_SECTION_TO_PAGE[rawHash] || 'home-about';
    if (window.innerWidth < 768 && rawHash && HOME_SECTION_PATHS[rawHash]) {
        homeManualScrollLockUntil = performance.now() + 500;
    }
    window.switchMobileHomePage(initialPage, rawHash || null, Boolean(rawHash));

    // Saat ukuran layar berubah dari mobile ke desktop (atau sebaliknya), segarkan tata letak
    let wasMobileViewport = window.innerWidth < 768;
    window.addEventListener('resize', () => {
        const isNowMobile = window.innerWidth < 768;
        if (wasMobileViewport !== isNowMobile) {
            wasMobileViewport = isNowMobile;
            if (!isNowMobile) {
                if (typeof window.distributeMenuCards === 'function') {
                    window.distributeMenuCards('recommendations-cards-pool', 'recommendations-columns-container', window.activeRecommendationCategory || 'all');
                }
                if (typeof window.refreshNucomu3DGallery === 'function') {
                    window.refreshNucomu3DGallery();
                }
            }
        }
    });
}

/* ==========================================================================
   4. SCROLL REVEAL OBSERVER
   ========================================================================== */
function initScrollReveal() {
    const reveals = document.querySelectorAll('.reveal-on-scroll, .reveal-from-left, .reveal-from-right, .reveal-fade-up');
    if (!reveals.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        reveals.forEach(el => el.classList.add('is-visible'));
        return;
    }

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && (entry.intersectionRatio >= 0.14 || entry.intersectionRect.height >= 64)) {
                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: [0, 0.08, 0.14, 0.25],
        rootMargin: '0px 0px -12% 0px'
    });

    reveals.forEach(el => revealObserver.observe(el));
}

/**
 * Trigger an element's entrance CSS class only when the user scrolls or navigates it into view.
 */
function observeSectionEntrance(element, {
    activeClass,
    rootMargin = '0px 0px -22% 0px',
    minRatio = 0.16,
    minVisibleHeight = 96,
    topViewportRatio = 0.6,
    hashes = []
}) {
    if (!element) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const triggerEntrance = () => element.classList.add(activeClass);

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        triggerEntrance();
        return;
    }

    const shouldTrigger = (entry) => {
        if (!entry.isIntersecting) return false;
        return entry.intersectionRatio >= minRatio
            || entry.intersectionRect.height >= minVisibleHeight
            || entry.boundingClientRect.top <= window.innerHeight * topViewportRatio;
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (shouldTrigger(entry)) {
                triggerEntrance();
                observer.unobserve(element);
            }
        });
    }, {
        threshold: [0, 0.05, 0.1, 0.14, 0.18, 0.25, 0.35, 0.5],
        rootMargin
    });
    observer.observe(element);

    if (hashes.length > 0) {
        window.addEventListener('hashchange', () => {
            if (!hashes.includes(location.hash)) return;
            setTimeout(() => {
                if (element.classList.contains(activeClass)) return;
                const rect = element.getBoundingClientRect();
                if (rect.top < window.innerHeight * 0.8 && rect.bottom > 80) {
                    triggerEntrance();
                    observer.unobserve(element);
                }
            }, 650);
        });
    }
}

/* ==========================================================================
   4B. OUR STORY / ABOUT US SECTION (SCROLL REVEAL, CAROUSEL & TYPEWRITER)
   ========================================================================== */
function initOurStory() {
    const storySection = document.getElementById('our-story-section') || document.getElementById('about');
    const quoteWrapper = document.getElementById('story-quote-wrapper');
    const typewriterTextEl = document.getElementById('story-typewriter-text');
    const typewriterCursor = document.getElementById('story-typewriter-cursor');

    if (!storySection) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Entrance animation for Our Story section (Trigger immediately when visible after intro, or when scrolled into view)
    const aboutRect = storySection.getBoundingClientRect();
    if (prefersReducedMotion || (aboutRect.top < window.innerHeight * 0.9 && aboutRect.bottom > 40)) {
        storySection.classList.add('story-in-view');
    } else {
        observeSectionEntrance(storySection, {
            activeClass: 'story-in-view',
            rootMargin: '0px 0px -15% 0px',
            minRatio: 0.14,
            minVisibleHeight: 90,
            topViewportRatio: 0.65,
            hashes: ['#about', '#our-story-section']
        });
    }

    // 1B. Cinematic Background Video & Scroll-Story Controller (initialized in DOMContentLoaded too)
    initAboutStageExperience();

    // 2. Automatic Image Carousel with Smooth Crossfade & Manual Controls
    initStoryCarousel(prefersReducedMotion);

    // 3. Typewriter animation for Quote (Single timer, layout shift free, threshold 0.4, 28-34ms)
    if (!quoteWrapper || !typewriterTextEl) return;

    const quoteFullText = typewriterTextEl.getAttribute('data-quote') ||
                          typewriterTextEl.textContent.trim() ||
                          '“Ruang ramah di Tulungagung di mana aroma kopi yang baru diseduh menyapa hangat, dan setiap cangkir disajikan dengan ketulusan tangan.”';

    // Reduced Motion: Teks tampil utuh langsung, kursor dihapus
    if (prefersReducedMotion) {
        typewriterTextEl.textContent = quoteFullText;
        if (typewriterCursor && typewriterCursor.parentNode) {
            typewriterCursor.remove();
        }
        return;
    }

    // Reset teks target saat JS aktif (tinggi kartu tetap terjaga penuh oleh phantom element)
    typewriterTextEl.textContent = '';
    if (typewriterCursor) {
        typewriterCursor.classList.remove('hidden');
        typewriterCursor.style.opacity = '1';
    }

    let quoteTimer = null;
    let charIndex = 0;
    let isTyping = false;
    let hasFinished = false;
    let hasStarted = false;

    function clearQuoteTimer() {
        if (quoteTimer) {
            clearTimeout(quoteTimer);
            quoteTimer = null;
        }
    }

    function typeNextChar() {
        if (document.hidden) return; // Tab tidak aktif, tunda sampai visibilitychange aktif kembali

        if (charIndex < quoteFullText.length) {
            typewriterTextEl.textContent = quoteFullText.slice(0, charIndex + 1);
            charIndex++;
            // Kecepatan 22ms per karakter agar kutipan terasa mengalir lembut & tidak terburu-buru
            quoteTimer = setTimeout(typeNextChar, 22);
        } else {
            // Pengetikan selesai utuh (termasuk tanda kutip dan tanda baca)
            isTyping = false;
            hasFinished = true;
            clearQuoteTimer();

            // Kursor tampil sesaat setelahnya (±0.8 detik), lalu memudar dan dihapus dari DOM
            setTimeout(() => {
                if (typewriterCursor && typewriterCursor.parentNode) {
                    typewriterCursor.style.transition = 'opacity 0.35s ease-out';
                    typewriterCursor.style.opacity = '0';
                    setTimeout(() => {
                        if (typewriterCursor && typewriterCursor.parentNode) {
                            typewriterCursor.remove();
                        }
                    }, 350);
                }
            }, 800);
        }
    }

    // Trigger IntersectionObserver segera saat kartu kutipan mendekati viewport
    if ('IntersectionObserver' in window) {
        const quoteObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                // Ketik SEKALI saja per kunjungan halaman (statis, tidak mengulang saat scroll naik-turun)
                if (entry.isIntersecting && !hasStarted) {
                    hasStarted = true;
                    isTyping = true;
                    quoteObserver.unobserve(quoteWrapper);
                    typeNextChar();
                }
            });
        }, {
            threshold: 0.01,
            rootMargin: '0px 0px 120px 0px'
        });

        quoteObserver.observe(quoteWrapper);
    } else {
        typewriterTextEl.textContent = quoteFullText;
        if (typewriterCursor && typewriterCursor.parentNode) {
            typewriterCursor.remove();
        }
    }

    // Pause saat tab browser tidak aktif, lanjutkan saat aktif lagi (cegah timer ganda)
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            clearQuoteTimer();
        } else {
            if (isTyping && !hasFinished) {
                clearQuoteTimer();
                typeNextChar();
            }
        }
    });
}

/**
 * Story Frame Image Carousel (Smooth Crossfade, 5.5s interval, Touch Swipe & Desktop Controls)
 */
function initStoryCarousel(prefersReducedMotion) {
    const frame = document.getElementById('story-carousel-frame');
    if (!frame) return;

    const slides = frame.querySelectorAll('.story-carousel-slide');
    if (!slides || slides.length <= 1) return;

    const prevBtn = document.getElementById('story-carousel-prev');
    const nextBtn = document.getElementById('story-carousel-next');

    let currentIndex = 0;
    const totalSlides = slides.length;
    const intervalMs = 5500; // 5.5s autoplay cycle
    let autoplayTimer = null;
    let isUserInteracting = false;

    function showSlide(newIndex) {
        if (newIndex === currentIndex) return;

        const normalizedIndex = (newIndex + totalSlides) % totalSlides;
        const currentSlide = slides[currentIndex];
        const nextSlide = slides[normalizedIndex];

        // Smooth Crossfade: Fade out current, Fade in next
        currentSlide.classList.remove('active', 'opacity-100', 'z-10');
        currentSlide.classList.add('opacity-0', 'z-0', 'pointer-events-none');
        currentSlide.setAttribute('aria-hidden', 'true');

        nextSlide.classList.add('active', 'opacity-100', 'z-10');
        nextSlide.classList.remove('opacity-0', 'z-0', 'pointer-events-none');
        nextSlide.setAttribute('aria-hidden', 'false');

        currentIndex = normalizedIndex;
    }

    function advanceNext() {
        showSlide(currentIndex + 1);
    }

    function advancePrev() {
        showSlide(currentIndex - 1);
    }

    function startAutoplay() {
        if (prefersReducedMotion) return;
        stopAutoplay();
        autoplayTimer = setInterval(() => {
            if (!isUserInteracting) {
                advanceNext();
            }
        }, intervalMs);
    }

    function stopAutoplay() {
        if (autoplayTimer) {
            clearInterval(autoplayTimer);
            autoplayTimer = null;
        }
    }

    // Desktop hover & focus controls
    frame.addEventListener('mouseenter', () => {
        isUserInteracting = true;
        stopAutoplay();
    });

    frame.addEventListener('mouseleave', () => {
        isUserInteracting = false;
        startAutoplay();
    });

    frame.addEventListener('focusin', () => {
        isUserInteracting = true;
        stopAutoplay();
    });

    frame.addEventListener('focusout', () => {
        isUserInteracting = false;
        startAutoplay();
    });

    // Keyboard navigation (ArrowLeft & ArrowRight)
    frame.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            e.preventDefault();
            advancePrev();
            stopAutoplay();
            startAutoplay();
        } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            advanceNext();
            stopAutoplay();
            startAutoplay();
        }
    });

    // Manual navigation buttons
    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            advancePrev();
            stopAutoplay();
            startAutoplay();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            advanceNext();
            stopAutoplay();
            startAutoplay();
        });
    }

    // Mobile touch swipe gestures
    let touchStartX = 0;
    let touchStartY = 0;

    frame.addEventListener('touchstart', (e) => {
        if (e.changedTouches && e.changedTouches.length > 0) {
            touchStartX = e.changedTouches[0].clientX;
            touchStartY = e.changedTouches[0].clientY;
            isUserInteracting = true;
            stopAutoplay();
        }
    }, { passive: true });

    frame.addEventListener('touchend', (e) => {
        if (e.changedTouches && e.changedTouches.length > 0) {
            const touchEndX = e.changedTouches[0].clientX;
            const touchEndY = e.changedTouches[0].clientY;
            const diffX = touchEndX - touchStartX;
            const diffY = touchEndY - touchStartY;

            // Threshold of 35px horizontal travel, ensuring horizontal intent > vertical scroll
            if (Math.abs(diffX) > 35 && Math.abs(diffX) > Math.abs(diffY)) {
                if (diffX < 0) {
                    advanceNext(); // Swiped left -> next
                } else {
                    advancePrev(); // Swiped right -> prev
                }
            }

            isUserInteracting = false;
            startAutoplay();
        }
    }, { passive: true });

    // Initial autoplay start
    startAutoplay();
}

/**
 * Full-Viewport Optical Mist Scroll Story & Video Loop Engine for Standalone About Page (/)
 * Runs immediately on DOMContentLoaded so copy, wheel-to-scroll story, optical blur focus, and loop video are ready right away.
 */
let aboutStageExperienceInitialized = false;
function initAboutStageExperience() {
    if (aboutStageExperienceInitialized) return;
    aboutStageExperienceInitialized = true;

    window.addEventListener('pageshow', () => {
        document.body.style.opacity = '';
        document.body.style.transition = '';
    });

    const aboutSection = document.getElementById('about');
    if (!aboutSection) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    initAboutCinematicVideo(aboutSection, prefersReducedMotion);

    const scroller = document.getElementById('about-story-scroller');
    const enterHomeBtn = document.getElementById('about-enter-home-btn');

    // Smooth dark dissolve transition into Halaman Utama (/beranda) when clicking Jelajahi Beranda Nucomu
    if (enterHomeBtn) {
        enterHomeBtn.addEventListener('click', (e) => {
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
            const href = enterHomeBtn.getAttribute('href');
            if (!href || href.startsWith('#')) return;
            if (!prefersReducedMotion) {
                e.preventDefault();
                document.body.style.transition = 'opacity 180ms ease';
                document.body.style.opacity = '0';
                setTimeout(() => {
                    window.location.href = href;
                }, 175);
            }
        });
    }

    if (!scroller) return;

    // Split beats into lightweight span tokens for continuous NOC-style optical blur/focus gradient on scroll
    const beats = Array.from(scroller.querySelectorAll('.about-story-beat[data-story-beat]'));
    const ctaWrap = scroller.querySelector('[data-story-cta]');
    const wordTokens = [];

    if (!prefersReducedMotion) {
        beats.forEach((beat) => {
            const targetHost = beat.querySelector('#about-headline') || beat;
            const rawText = (targetHost.textContent || '').replace(/\s+/g, ' ').trim();
            if (!rawText) return;
            targetHost.textContent = '';
            const parts = rawText.split(' ');
            parts.forEach((word, idx) => {
                const span = document.createElement('span');
                span.className = 'about-word';
                span.textContent = word;
                targetHost.appendChild(span);
                wordTokens.push(span);
                if (idx < parts.length - 1) {
                    targetHost.appendChild(document.createTextNode(' '));
                }
            });
            beat.classList.add('is-js-ready');
        });
    }

    let opticalRaf = null;
    function scheduleOpticalUpdate() {
        if (opticalRaf) return;
        opticalRaf = requestAnimationFrame(() => {
            opticalRaf = null;
            updateStoryScrollState();
        });
    }

    function updateStoryScrollState() {
        const scrollTop = Math.max(0, scroller.scrollTop);
        const maxScroll = Math.max(0, scroller.scrollHeight - scroller.clientHeight);
        const isScrolled = scrollTop > 6;
        const isAtEnd = maxScroll <= 2 || scrollTop >= maxScroll - 8;

        scroller.classList.toggle('is-scrolled', isScrolled);
        scroller.classList.toggle('is-at-end', isAtEnd);

        if (prefersReducedMotion || wordTokens.length === 0) {
            if (ctaWrap) {
                ctaWrap.style.setProperty('--cta-opacity', '1');
                ctaWrap.style.setProperty('--cta-blur', '0px');
                ctaWrap.style.setProperty('--cta-y', '0px');
                ctaWrap.style.pointerEvents = 'auto';
            }
            return;
        }

        // Batch DOM geometry reads first, then apply CSS variables cleanly (zero layout thrashing)
        const sRect = scroller.getBoundingClientRect();
        const sHeight = Math.max(1, sRect.height);
        const sWidth = Math.max(1, sRect.width);
        const wordRects = wordTokens.map((w) => w.getBoundingClientRect());
        const ctaRect = ctaWrap ? ctaWrap.getBoundingClientRect() : null;

        for (let i = 0; i < wordTokens.length; i++) {
            const wRect = wordRects[i];
            const centerRelY = (wRect.top + wRect.height * 0.5 - sRect.top) / sHeight;
            const relX = Math.max(0, Math.min(1, (wRect.left - sRect.left) / sWidth));

            let opacity = 1;
            let blurPx = 0;

            if (isScrolled && centerRelY < 0.20) {
                // Upper mist zone as lines exit upward
                const ratio = Math.max(0, Math.min(1, centerRelY / 0.20));
                opacity = ratio;
                blurPx = (1 - ratio) * 4.2;
            } else if (!isAtEnd) {
                // Lower mist & horizontal soft tail feather matching NOC optical reading zone
                const effectiveY = centerRelY + Math.max(0, centerRelY - 0.34) * 0.24 * relX;
                if (effectiveY > 0.52) {
                    const tail = Math.max(0, Math.min(1, (effectiveY - 0.52) / 0.36));
                    opacity = 1 - tail * 0.80;
                    blurPx = tail * 5.0;
                }
            }

            const clampedOpacity = Math.max(0.05, Math.min(1, opacity));
            const effectiveBlur = blurPx < 0.35 ? 0 : blurPx;
            wordTokens[i].style.setProperty('--word-opacity', clampedOpacity.toFixed(3));
            wordTokens[i].style.setProperty('--word-blur', effectiveBlur === 0 ? '0px' : `${effectiveBlur.toFixed(2)}px`);
        }

        // Reveal "Jelajahi Beranda Nucomu ->" progressively as the user scrolls down to it
        if (ctaWrap && ctaRect) {
            if (maxScroll <= 16 || isAtEnd) {
                ctaWrap.style.setProperty('--cta-opacity', '1');
                ctaWrap.style.setProperty('--cta-blur', '0px');
                ctaWrap.style.setProperty('--cta-y', '0px');
                ctaWrap.style.pointerEvents = 'auto';
            } else if (!isScrolled || ctaRect.top >= sRect.bottom) {
                ctaWrap.style.setProperty('--cta-opacity', '0');
                ctaWrap.style.setProperty('--cta-blur', '4.50px');
                ctaWrap.style.setProperty('--cta-y', '12px');
                ctaWrap.style.pointerEvents = 'none';
            } else {
                const ctaCenterRelY = (ctaRect.top + ctaRect.height * 0.5 - sRect.top) / sHeight;
                const progress = Math.max(0, Math.min(1, (0.94 - ctaCenterRelY) / 0.24));
                const ctaBlur = (1 - progress) * 4.5;
                const ctaY = (1 - progress) * 12;
                ctaWrap.style.setProperty('--cta-opacity', progress.toFixed(3));
                ctaWrap.style.setProperty('--cta-blur', `${ctaBlur.toFixed(2)}px`);
                ctaWrap.style.setProperty('--cta-y', `${ctaY.toFixed(1)}px`);
                ctaWrap.style.pointerEvents = progress >= 0.45 ? 'auto' : 'none';
            }
        }
    }

    if (enterHomeBtn) {
        enterHomeBtn.addEventListener('focus', () => {
            scroller.scrollTop = Math.max(0, scroller.scrollHeight - scroller.clientHeight);
            scheduleOpticalUpdate();
        });
    }

    scroller.addEventListener('scroll', scheduleOpticalUpdate, { passive: true });
    window.addEventListener('resize', scheduleOpticalUpdate, { passive: true });
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(scheduleOpticalUpdate).catch(() => {});
    }

    // Route wheel & swipe gestures anywhere on standalone locked About page smoothly into #about-story-scroller
    function isOverlayModalOpen() {
        if (document.documentElement.classList.contains('nucomu-intro-active')) return true;
        const drawer = document.getElementById('mobile-drawer');
        if (drawer && !drawer.classList.contains('pointer-events-none')) return true;
        const cartDrawer = document.getElementById('cart-drawer');
        if (cartDrawer && !cartDrawer.classList.contains('pointer-events-none')) return true;
        const resModal = document.getElementById('reservation-modal');
        if (resModal && !resModal.classList.contains('hidden')) return true;
        return false;
    }

    function onLockedWheel(e) {
        if (!document.documentElement.classList.contains('about-stage-locked')) return;
        if (isOverlayModalOpen()) return;
        if (window.__nucomuIntroUnlockedAt && performance.now() - window.__nucomuIntroUnlockedAt < 550) {
            e.preventDefault();
            return;
        }

        e.preventDefault();
        const pixelDelta = e.deltaMode === 1 ? e.deltaY * 32 : (e.deltaMode === 2 ? e.deltaY * scroller.clientHeight : e.deltaY);
        const maxScroll = Math.max(0, scroller.scrollHeight - scroller.clientHeight);
        scroller.scrollTop = Math.max(0, Math.min(maxScroll, scroller.scrollTop + pixelDelta));
        scheduleOpticalUpdate();
    }

    let touchStartY = 0;
    let touchTracking = false;

    function onLockedTouchStart(e) {
        if (!document.documentElement.classList.contains('about-stage-locked') || isOverlayModalOpen()) return;
        if (!e.touches || e.touches.length !== 1) return;
        if (e.target.closest('a, button, #about-story-scroller, #main-navbar')) return;
        touchTracking = true;
        touchStartY = e.touches[0].clientY;
    }

    function onLockedTouchMove(e) {
        if (!touchTracking || !document.documentElement.classList.contains('about-stage-locked')) return;
        if (!e.touches || e.touches.length !== 1) return;
        if (window.__nucomuIntroUnlockedAt && performance.now() - window.__nucomuIntroUnlockedAt < 550) {
            e.preventDefault();
            return;
        }
        const currentY = e.touches[0].clientY;
        const dy = touchStartY - currentY;
        touchStartY = currentY;
        if (Math.abs(dy) > 0) {
            e.preventDefault();
            const maxScroll = Math.max(0, scroller.scrollHeight - scroller.clientHeight);
            scroller.scrollTop = Math.max(0, Math.min(maxScroll, scroller.scrollTop + dy));
            scheduleOpticalUpdate();
        }
    }

    function onLockedTouchEnd() {
        touchTracking = false;
    }

    if (document.documentElement.classList.contains('about-stage-locked')) {
        window.addEventListener('wheel', onLockedWheel, { passive: false });
        document.addEventListener('touchstart', onLockedTouchStart, { passive: true });
        document.addEventListener('touchmove', onLockedTouchMove, { passive: false });
        document.addEventListener('touchend', onLockedTouchEnd, { passive: true });
    }

    window.addEventListener('nucomu:intro-done', scheduleOpticalUpdate, { once: true });
    scheduleOpticalUpdate();
}

/**
 * Cinematic Background Video Controller for About Section
 * Handles continuous infinite looping, viewport playback, reduced-motion, and clean poster fallback on error.
 */
function initAboutCinematicVideo(sectionEl, prefersReducedMotion) {
    const video = document.getElementById('about-cinematic-video');
    if (!video) return;
    const fallbackImg = document.getElementById('about-video-fallback');

    video.loop = true;
    video.muted = true;
    video.playsInline = true;

    const hideFallbackLayer = () => {
        if (fallbackImg) {
            fallbackImg.classList.add('opacity-0');
        }
        video.classList.remove('opacity-0', 'pointer-events-none');
    };

    const showFallbackOnly = () => {
        video.classList.add('opacity-0', 'pointer-events-none');
        if (fallbackImg) {
            fallbackImg.classList.remove('opacity-0');
        }
        video.pause();
    };

    video.addEventListener('loadeddata', hideFallbackLayer, { once: true });
    video.addEventListener('playing', hideFallbackLayer, { once: true });
    if (video.readyState >= 2) {
        hideFallbackLayer();
    }

    video.addEventListener('error', showFallbackOnly);
    const sourceEl = video.querySelector('source');
    if (sourceEl) {
        sourceEl.addEventListener('error', showFallbackOnly);
    }

    if (prefersReducedMotion) {
        if (video.readyState >= 2) {
            video.pause();
        } else {
            video.addEventListener('loadeddata', () => video.pause(), { once: true });
        }
        video.removeAttribute('autoplay');
        return;
    }

    const playVideoSafely = () => {
        if (document.hidden) return;
        const p = video.play();
        if (p && typeof p.catch === 'function') {
            p.catch(() => {});
        }
    };

    // Defensive replay if any browser fires ended despite loop=true
    video.addEventListener('ended', () => {
        video.currentTime = 0;
        playVideoSafely();
    });

    if ('IntersectionObserver' in window && sectionEl) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    playVideoSafely();
                } else if (!video.paused && !document.documentElement.classList.contains('about-stage-locked')) {
                    video.pause();
                }
            });
        }, { threshold: 0.05 });
        observer.observe(sectionEl);
    } else {
        playVideoSafely();
    }

    playVideoSafely();
    video.addEventListener('canplay', playVideoSafely, { once: true });
    window.addEventListener('touchstart', playVideoSafely, { once: true, passive: true });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            if (!video.paused) video.pause();
        } else {
            const rect = sectionEl ? sectionEl.getBoundingClientRect() : null;
            if (!rect || (rect.bottom > 0 && rect.top < window.innerHeight)) {
                playVideoSafely();
            }
        }
    });
}

/* ==========================================================================
   4C. INTERACTIVE FLOATING GALLERY (INDOOR / OUTDOOR — 2-SLOT ASYMMETRIC)
   ========================================================================== */
function initFacilitiesGallery() {
    const galleryEl = document.querySelector('[data-facilities-gallery]');
    if (!galleryEl) return;

    const data = window.NUCOMU_FACILITIES_DATA;
    if (!data) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Elements
    const tabButtons = galleryEl.querySelectorAll('[data-facility-category-trigger]');
    const arrowPrev = document.getElementById('facility-category-prev');
    const arrowNext = document.getElementById('facility-category-next');
    const infoPane = document.getElementById('facility-info-pane');
    const infoLabel = document.getElementById('facility-info-label');
    const infoTitle = document.getElementById('facility-info-title');
    const infoDesc = document.getElementById('facility-info-desc');
    const infoFeatures = document.getElementById('facility-info-features');

    const photoStack = document.getElementById('facility-photo-stack');
    const categoryStacks = galleryEl.querySelectorAll('[data-facility-category-stack]');

    // Floating Cards A (Top-Right) & B (Bottom-Left)
    const cardA = document.getElementById('facility-card-a');
    const cardABadge = document.getElementById('facility-card-a-badge');
    const cardASubtitle = document.getElementById('facility-card-a-subtitle');

    const cardB = document.getElementById('facility-card-b');
    const cardBCaption = document.getElementById('facility-card-b-caption');
    const cardBMeta = document.getElementById('facility-card-b-meta');
    const cardBCounter = document.getElementById('facility-card-b-counter');
    const cardBDots = document.getElementById('facility-card-b-dots');

    const initialKeys = Object.keys(data);
    let currentCategory = initialKeys.length > 0 ? initialKeys[0] : 'indoor';
    let currentPhotoIndex = 0;
    let autoplayTimer = null;
    let isPaused = false;
    let pauseResumeTimeout = null;

    const AUTOPLAY_INTERVAL = 6000; // 6 detik per foto sesuai rancangan
    const MANUAL_PAUSE_DURATION = 8000; // Jeda 8 detik setelah klik manual sebelum lanjut autoplay

    // 0. Entrance Animation: Sisi Kiri (Teks) dari Kiri, Sisi Kanan (Foto) dari Kanan (Trigger saat scroll masuk layar)
    observeSectionEntrance(galleryEl, {
        activeClass: 'facility-in-view',
        rootMargin: '0px 0px -20% 0px',
        minRatio: 0.14,
        minVisibleHeight: 90,
        topViewportRatio: 0.62,
        hashes: ['#facilities', '#facilities-interactive-gallery']
    });

    // 1. Crossfade slide assignment logic for 2-slot asymmetric floating photo frames
    function updatePhotoSlots(categoryKey, activeIndex) {
        const stack = galleryEl.querySelector(`[data-facility-category-stack="${categoryKey}"]`);
        if (!stack) return;

        const catData = data[categoryKey];
        if (!catData || !catData.photos) return;
        const total = catData.photos.length;
        if (total === 0) return;

        const subIndex = total > 1 ? (activeIndex + 1) % total : 0;

        // A. Update Main Slides (Smooth Crossfade Fade In / Fade Out)
        const mainSlides = stack.querySelectorAll('.facility-slide-main');
        mainSlides.forEach((slide) => {
            const idx = parseInt(slide.getAttribute('data-slide-index'), 10);
            if (idx === activeIndex) {
                slide.classList.add('active', 'opacity-100', 'z-10');
                slide.classList.remove('opacity-0', 'z-0', 'pointer-events-none');
                slide.setAttribute('aria-hidden', 'false');
            } else {
                slide.classList.remove('active', 'opacity-100', 'z-10');
                slide.classList.add('opacity-0', 'z-0', 'pointer-events-none');
                slide.setAttribute('aria-hidden', 'true');
            }
        });

        // B. Update Sub Slides (Smooth Crossfade Fade In / Fade Out)
        const subSlides = stack.querySelectorAll('.facility-slide-sub');
        subSlides.forEach((slide) => {
            const idx = parseInt(slide.getAttribute('data-slide-index'), 10);
            if (idx === subIndex) {
                slide.classList.add('active', 'opacity-100', 'z-10');
                slide.classList.remove('opacity-0', 'z-0', 'pointer-events-none');
                slide.setAttribute('aria-hidden', 'false');
                const img = slide.querySelector('img');
                if (img && img.loading === 'lazy') {
                    img.loading = 'eager';
                }
            } else {
                slide.classList.remove('active', 'opacity-100', 'z-10');
                slide.classList.add('opacity-0', 'z-0', 'pointer-events-none');
                slide.setAttribute('aria-hidden', 'true');
            }
        });

        // Preload foto antrean berikutnya agar transisi tetap instan tanpa jeda load
        if (total > 2) {
            const nextQueuedIdx = (activeIndex + 2) % total;
            const queuedSlide = stack.querySelector(`.facility-slide-sub[data-slide-index="${nextQueuedIdx}"]`);
            if (queuedSlide) {
                const img = queuedSlide.querySelector('img');
                if (img && img.loading === 'lazy') {
                    img.loading = 'eager';
                }
            }
        }

        // C. Update Floating Card B (Caption & Penghitung/Dots)
        const activePhoto = catData.photos[activeIndex];
        if (activePhoto && cardBCaption) {
            cardBCaption.textContent = activePhoto.caption || '';
        }

        if (cardBMeta) {
            if (total <= 1) {
                cardBMeta.classList.add('hidden');
            } else {
                cardBMeta.classList.remove('hidden');
                if (cardBCounter) {
                    cardBCounter.textContent = `${activeIndex + 1} / ${total}`;
                }
                if (cardBDots) {
                    cardBDots.innerHTML = '';
                    for (let i = 0; i < total; i++) {
                        const dot = document.createElement('span');
                        dot.className = `facility-counter-dot transition-all duration-300 ${
                            i === activeIndex
                                ? 'w-3.5 h-1.5 bg-[var(--accent-solid)] rounded-full'
                                : 'w-1.5 h-1.5 bg-[var(--border-strong)] rounded-full'
                        }`;
                        cardBDots.appendChild(dot);
                    }
                }
            }
        }
    }

    // 2. Select specific photo within active category (circular queue)
    function selectPhoto(targetIndex, isManual = true) {
        const catData = data[currentCategory];
        if (!catData || !catData.photos) return;
        const total = catData.photos.length;
        if (total <= 1) return;

        currentPhotoIndex = (targetIndex + total) % total;
        updatePhotoSlots(currentCategory, currentPhotoIndex);

        if (isManual) {
            // Jeda autoplay ±8 detik setelah interaksi manual
            pauseAutoplay();
            if (pauseResumeTimeout) clearTimeout(pauseResumeTimeout);
            pauseResumeTimeout = setTimeout(() => {
                if (!isPaused) {
                    startAutoplay();
                }
            }, MANUAL_PAUSE_DURATION);
        }
    }

    // 3. Category Switching logic (Indoor <-> Outdoor)
    function switchCategory(targetCategory) {
        if (!data[targetCategory] || targetCategory === currentCategory) return;

        stopAutoplay();
        if (pauseResumeTimeout) clearTimeout(pauseResumeTimeout);

        currentCategory = targetCategory;
        currentPhotoIndex = 0;

        // A. Update Tabs Styling & ARIA
        tabButtons.forEach(btn => {
            const isTarget = btn.getAttribute('data-facility-category-trigger') === targetCategory;
            btn.setAttribute('aria-selected', isTarget ? 'true' : 'false');
            if (isTarget) {
                btn.className = 'facility-category-tab px-3.5 sm:px-5 py-2 rounded-full text-[11px] sm:text-xs font-semibold tracking-wider uppercase transition-all duration-300 cursor-pointer bg-[var(--accent-solid)] text-[var(--accent-solid-text)] shadow-xs focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--bg-page)]';
            } else {
                btn.className = 'facility-category-tab px-3.5 sm:px-5 py-2 rounded-full text-[11px] sm:text-xs font-semibold tracking-wider uppercase transition-all duration-300 cursor-pointer bg-transparent text-[var(--text-muted)] hover:text-[var(--text)] focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--bg-page)]';
            }
        });

        // B. Update Information Pane with subtle crossfade
        if (infoPane) {
            infoPane.classList.remove('opacity-100', 'translate-y-0');
            infoPane.classList.add('opacity-0', 'translate-y-2');

            setTimeout(() => {
                const catData = data[targetCategory];
                if (infoLabel) infoLabel.textContent = catData.badge;
                if (infoTitle) infoTitle.textContent = catData.title;
                if (infoDesc) infoDesc.textContent = catData.description;

                if (infoFeatures) {
                    infoFeatures.innerHTML = '';
                    (catData.features || []).forEach(feat => {
                        const li = document.createElement('li');
                        li.className = 'flex items-center gap-3';
                        const iconWrap = document.createElement('span');
                        iconWrap.className = 'w-5 h-5 rounded-full bg-[var(--surface-strong)] border border-[var(--border)] flex items-center justify-center text-[var(--text)] shrink-0';
                        iconWrap.setAttribute('aria-hidden', 'true');
                        iconWrap.innerHTML = '<svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>';
                        const textSpan = document.createElement('span');
                        textSpan.textContent = feat;
                        li.appendChild(iconWrap);
                        li.appendChild(textSpan);
                        infoFeatures.appendChild(li);
                    });
                }

                infoPane.classList.remove('opacity-0', 'translate-y-2');
                infoPane.classList.add('opacity-100', 'translate-y-0');
            }, 180);
        }

        // C. Update Floating Card A (Kanan Atas) with smooth fade
        if (cardA) {
            cardA.classList.remove('opacity-100', 'translate-y-0');
            cardA.classList.add('opacity-0', '-translate-y-1');

            setTimeout(() => {
                const catData = data[targetCategory];
                if (cardABadge) {
                    cardABadge.textContent = catData.room_label;
                }
                if (cardASubtitle) {
                    cardASubtitle.textContent = catData.subtitle || catData.title;
                }
                cardA.classList.remove('opacity-0', '-translate-y-1');
                cardA.classList.add('opacity-100', 'translate-y-0');
            }, 180);
        }

        // D. Switch Category Photo Stacks
        categoryStacks.forEach(stack => {
            const isTarget = stack.getAttribute('data-facility-category-stack') === targetCategory;
            if (isTarget) {
                stack.classList.remove('opacity-0', 'pointer-events-none', 'z-0');
                stack.classList.add('opacity-100', 'pointer-events-auto', 'z-10');
                stack.setAttribute('aria-hidden', 'false');
            } else {
                stack.classList.remove('opacity-100', 'pointer-events-auto', 'z-10');
                stack.classList.add('opacity-0', 'pointer-events-none', 'z-0');
                stack.setAttribute('aria-hidden', 'true');
            }
        });

        // E. Reset photo slots for newly activated category
        updatePhotoSlots(targetCategory, 0);

        // F. Restart autoplay if category has multiple photos
        const total = data[targetCategory].photos ? data[targetCategory].photos.length : 0;
        if (total > 1 && !prefersReducedMotion && !isPaused) {
            startAutoplay();
        }
    }

    // 4. Autoplay Handlers (±6 detik)
    function startAutoplay() {
        if (prefersReducedMotion) return;
        stopAutoplay();

        const catData = data[currentCategory];
        if (!catData || !catData.photos || catData.photos.length <= 1) return;

        autoplayTimer = setInterval(() => {
            if (!isPaused && !document.hidden) {
                selectPhoto(currentPhotoIndex + 1, false);
            }
        }, AUTOPLAY_INTERVAL);
    }

    function pauseAutoplay() {
        if (autoplayTimer) {
            clearInterval(autoplayTimer);
            autoplayTimer = null;
        }
    }

    function stopAutoplay() {
        pauseAutoplay();
    }

    // 5. Wire Category Tab Click Events
    tabButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const targetCat = btn.getAttribute('data-facility-category-trigger');
            switchCategory(targetCat);
        });
    });

    // 6. Wire Category Arrow Buttons (Berpindah Kategori Sesuai Daftar Slide Admin)
    if (arrowPrev) {
        arrowPrev.addEventListener('click', (e) => {
            e.preventDefault();
            const catKeys = Object.keys(data);
            if (catKeys.length === 0) return;
            const currIdx = catKeys.indexOf(currentCategory);
            const prevIdx = (currIdx - 1 + catKeys.length) % catKeys.length;
            switchCategory(catKeys[prevIdx]);
        });
    }

    if (arrowNext) {
        arrowNext.addEventListener('click', (e) => {
            e.preventDefault();
            const catKeys = Object.keys(data);
            if (catKeys.length === 0) return;
            const currIdx = catKeys.indexOf(currentCategory);
            const nextIdx = (currIdx + 1) % catKeys.length;
            switchCategory(catKeys[nextIdx]);
        });
    }

    // 7. Wire Photo Card Click Delegation (Hanya Frame SUB yang memicu pergantian ke foto berikutnya)
    if (photoStack) {
        photoStack.addEventListener('click', (e) => {
            const subFrame = e.target.closest('.facility-frame-sub');
            if (subFrame) {
                e.preventDefault();
                selectPhoto(currentPhotoIndex + 1, true);
            }
        });

        // Hover & Focus Autoplay Pause
        photoStack.addEventListener('mouseenter', () => {
            isPaused = true;
            pauseAutoplay();
        });

        photoStack.addEventListener('mouseleave', () => {
            isPaused = false;
            startAutoplay();
        });

        photoStack.addEventListener('focusin', () => {
            isPaused = true;
            pauseAutoplay();
        });

        photoStack.addEventListener('focusout', () => {
            isPaused = false;
            startAutoplay();
        });

        // Mobile Touch Gestures (Swipe Left / Right)
        let touchStartX = 0;
        let touchStartY = 0;

        photoStack.addEventListener('touchstart', (e) => {
            if (e.touches && e.touches.length > 0) {
                touchStartX = e.touches[0].clientX;
                touchStartY = e.touches[0].clientY;
                isPaused = true;
                pauseAutoplay();
            }
        }, { passive: true });

        photoStack.addEventListener('touchend', (e) => {
            if (e.changedTouches && e.changedTouches.length > 0) {
                const touchEndX = e.changedTouches[0].clientX;
                const touchEndY = e.changedTouches[0].clientY;
                const diffX = touchEndX - touchStartX;
                const diffY = touchEndY - touchStartY;

                // Threshold 35px horizontal travel, memastikan intensi horizontal > scroll vertikal
                if (Math.abs(diffX) > 35 && Math.abs(diffX) > Math.abs(diffY)) {
                    if (diffX < 0) {
                        selectPhoto(currentPhotoIndex + 1, true); // Swipe kiri -> foto berikutnya
                    } else {
                        selectPhoto(currentPhotoIndex - 1, true); // Swipe kanan -> foto sebelumnya
                    }
                }

                isPaused = false;
                startAutoplay();
            }
        }, { passive: true });
    }

    // 8. Document Visibility Change (Pause saat tab browser tidak aktif)
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            pauseAutoplay();
        } else {
            if (!isPaused) {
                startAutoplay();
            }
        }
    });

    // 9. Inisialisasi awal kategori pertama
    updatePhotoSlots(currentCategory, 0);
    startAutoplay();

    // 10. Expose API
    window.nucomuGallery = {
        selectPhoto,
        switchCategory,
        getState: () => ({ currentCategory, currentPhotoIndex })
    };
}

/* ==========================================================================
   5. BEST MENU CAROUSEL & CATEGORY FILTERING
   ========================================================================== */
let bestCurrentIndex = 0;
let bestSlideTimer = null;

function initBestMenuCarousel() {
    updateBestCarousel();
    startBestAutoSlide();

    const container = document.getElementById('best-carousel-track');
    if (container) {
        container.addEventListener('mouseenter', () => clearInterval(bestSlideTimer));
        container.addEventListener('mouseleave', () => startBestAutoSlide());

        // Touch swipe support
        let startX = 0;
        container.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
        }, { passive: true });

        container.addEventListener('touchend', (e) => {
            const endX = e.changedTouches[0].clientX;
            const diff = startX - endX;
            if (Math.abs(diff) > 40) {
                if (diff > 0) {
                    window.nextBestSlide();
                } else {
                    window.prevBestSlide();
                }
            }
        }, { passive: true });
    }
}

function startBestAutoSlide() {
    clearInterval(bestSlideTimer);
    bestSlideTimer = setInterval(() => {
        window.nextBestSlide();
    }, 6000);
}

window.nextBestSlide = function() {
    const visibleCards = getVisibleBestCards();
    if (visibleCards.length <= 1) return;
    bestCurrentIndex = (bestCurrentIndex + 1) % visibleCards.length;
    updateBestCarousel();
};

window.prevBestSlide = function() {
    const visibleCards = getVisibleBestCards();
    if (visibleCards.length <= 1) return;
    bestCurrentIndex = (bestCurrentIndex - 1 + visibleCards.length) % visibleCards.length;
    updateBestCarousel();
};

window.goToBestSlide = function(index) {
    bestCurrentIndex = index;
    updateBestCarousel();
    startBestAutoSlide();
};

function getVisibleBestCards() {
    return Array.from(document.querySelectorAll('.best-product-card')).filter(card => {
        return card.getAttribute('data-hidden') !== 'true';
    });
}

function updateBestCarousel() {
    const visibleCards = getVisibleBestCards();
    const track = document.getElementById('best-carousel-track');
    const dotsContainer = document.getElementById('best-carousel-dots');
    if (!track || !visibleCards.length) return;

    if (bestCurrentIndex >= visibleCards.length) {
        bestCurrentIndex = 0;
    }

    // On mobile (<768px), we slide card by card. On desktop, showcase displays grid or slide.
    const isMobile = window.innerWidth < 768;
    if (isMobile) {
        track.style.transform = `translateX(-${bestCurrentIndex * 100}%)`;
    } else {
        track.style.transform = 'none';
    }

    // Update dots
    if (dotsContainer) {
        dotsContainer.innerHTML = '';
        visibleCards.forEach((_, idx) => {
            const dot = document.createElement('button');
            dot.className = `h-2 rounded-full transition-all duration-300 ${
                idx === bestCurrentIndex ? 'w-8 bg-[var(--accent-solid)]' : 'w-2 bg-[var(--border-strong)] hover:bg-[var(--text-muted)]'
            }`;
            dot.setAttribute('aria-label', `Slide ${idx + 1}`);
            dot.onclick = () => window.goToBestSlide(idx);
            dotsContainer.appendChild(dot);
        });
    }
}

/* ==========================================================================
   4.5 BEST MENU HERO DISH SWITCHER (Matching Reference Layout)
   ========================================================================== */
let bestHeroOrderTimer = null;

function resetBestHeroOrderButtonState() {
    if (bestHeroOrderTimer) {
        clearTimeout(bestHeroOrderTimer);
        bestHeroOrderTimer = null;
    }
    const orderBtn = document.getElementById('best-hero-order-btn');
    const defaultLabel = document.getElementById('best-hero-order-default');
    const addedLabel = document.getElementById('best-hero-order-added');

    if (orderBtn) {
        orderBtn.classList.remove('is-added');
    }
    if (defaultLabel) {
        defaultLabel.classList.remove('hidden');
    }
    if (addedLabel) {
        addedLabel.classList.add('hidden');
    }
}

window.switchBestMenuItem = function(index) {
    const items = window.nucomuBestMenuItems;
    if (!items || !items[index]) return;
    
    const item = items[index];
    window.currentBestMenuIndex = index;
    resetBestHeroOrderButtonState();
    
    const titleEl = document.getElementById('best-hero-title');
    const catEl = document.getElementById('best-hero-category');
    const descEl = document.getElementById('best-hero-desc');
    const priceEl = document.getElementById('best-hero-price');
    const orderBtn = document.getElementById('best-hero-order-btn');
    const imgEl = document.getElementById('best-hero-img');
    const dishWrapper = document.getElementById('best-hero-dish-wrapper');

    if (dishWrapper) {
        dishWrapper.style.transform = 'scale(0.92) rotate(-6deg)';
        dishWrapper.style.opacity = '0.3';
    }
    if (titleEl) titleEl.style.opacity = '0.2';
    if (descEl) descEl.style.opacity = '0.2';

    setTimeout(() => {
        if (titleEl) {
            titleEl.innerHTML = item.display_title || item.name;
            titleEl.style.opacity = '1';
        }
        if (catEl) catEl.textContent = item.category_label || item.category;
        if (descEl) {
            descEl.textContent = item.description;
            descEl.style.opacity = '1';
        }
        if (priceEl) priceEl.textContent = item.price_formatted;
        window.currentBestMenuIndex = index;
        if (orderBtn) {
            orderBtn.setAttribute('aria-label', `Pesan ${item.name} ke Keranjang`);
        }

        const stockBadge = document.getElementById('best-hero-stock-badge');
        const stockText = document.getElementById('best-hero-stock-text');
        const itemStock = (item && item.stock !== undefined && item.stock !== null) ? parseInt(item.stock, 10) : null;
        if (stockBadge && stockText) {
            if (itemStock !== null && !Number.isNaN(itemStock) && itemStock > 0 && itemStock <= 5) {
                stockText.textContent = `Stok tinggal ${itemStock}`;
                stockBadge.classList.remove('hidden');
            } else {
                stockBadge.classList.add('hidden');
            }
        }

        const videoEl = document.getElementById('best-hero-video');
        if (item.video && videoEl) {
            const source = videoEl.querySelector('source');
            const videoSrc = item.video.startsWith('http') || item.video.startsWith('/') ? item.video : `/${item.video}`;
            if (source && source.getAttribute('src') !== videoSrc) {
                source.setAttribute('src', videoSrc);
                videoEl.load();
            }
            videoEl.poster = item.image;
            videoEl.classList.remove('hidden');
            videoEl.currentTime = 0;
            videoEl.play().catch(() => {});
            if (imgEl) imgEl.classList.add('hidden');
        } else {
            if (videoEl) {
                videoEl.pause();
                videoEl.classList.add('hidden');
            }
            if (imgEl) {
                imgEl.src = item.image;
                imgEl.alt = item.name;
                imgEl.classList.remove('hidden');
                const photoBtn = imgEl.closest('button');
                if (photoBtn) {
                    photoBtn.setAttribute('aria-label', `Lihat foto ${item.name}`);
                }
            }
        }

        if (dishWrapper) {
            dishWrapper.style.transform = 'scale(1) rotate(0deg)';
            dishWrapper.style.opacity = '1';
        }
    }, 180);

    // Update right pills styling
    document.querySelectorAll('.best-menu-pill').forEach((pill, idx) => {
        const titleSpan = pill.querySelector('.pill-title');
        const priceSpan = pill.querySelector('.pill-price');
        
        if (idx === index) {
            pill.className = 'best-menu-pill active bg-[var(--accent-solid)] text-[var(--accent-solid-text)] shadow-[var(--shadow)] flex items-center justify-between p-2 sm:p-2.5 pl-2.5 sm:pl-4 rounded-2xl lg:rounded-l-full transition-all duration-300 cursor-pointer group';
            if (titleSpan) titleSpan.className = 'pill-title text-[10px] sm:text-xs font-bold uppercase tracking-wider block leading-tight truncate text-[var(--accent-solid-text)]';
            if (priceSpan) priceSpan.className = 'pill-price text-[11px] sm:text-sm font-bold block mt-0.5 tabular-nums text-[var(--accent-solid-text)] opacity-85';
        } else {
            pill.className = 'best-menu-pill bg-[var(--surface)] text-[var(--text)] shadow-[var(--shadow)] hover:bg-[var(--surface-strong)] hover:border-[var(--border-strong)] hover:-translate-x-1 border border-[var(--border)] flex items-center justify-between p-2 sm:p-2.5 pl-2.5 sm:pl-4 rounded-2xl lg:rounded-l-full transition-all duration-300 cursor-pointer group';
            if (titleSpan) titleSpan.className = 'pill-title text-[10px] sm:text-xs font-bold uppercase tracking-wider block leading-tight truncate text-[var(--text)]';
            if (priceSpan) priceSpan.className = 'pill-price text-[11px] sm:text-sm font-medium block mt-0.5 tabular-nums text-[var(--text-muted)]';
        }
    });

    // Update dots
    document.querySelectorAll('.best-menu-dot').forEach((dot, idx) => {
        if (idx === index) {
            dot.className = 'best-menu-dot w-5 h-1.5 bg-[var(--accent-solid)] rounded-full transition-all duration-300';
        } else {
            dot.className = 'best-menu-dot w-1.5 h-1.5 bg-[var(--border-strong)] hover:bg-[var(--text-muted)] rounded-full transition-all duration-300';
        }
    });
};

window.orderCurrentBestMenuItem = function() {
    const items = Array.isArray(window.nucomuBestMenuItems) ? window.nucomuBestMenuItems : [];
    const parsedIndex = parseInt(window.currentBestMenuIndex, 10);
    const activeIndex = Number.isNaN(parsedIndex) ? 0 : parsedIndex;
    const activeItem = items[activeIndex] || items[0] || null;

    const titleEl = document.getElementById('best-hero-title');
    const priceEl = document.getElementById('best-hero-price');
    const imgEl = document.getElementById('best-hero-img');
    const orderBtn = document.getElementById('best-hero-order-btn');
    const defaultLabel = document.getElementById('best-hero-order-default');
    const addedLabel = document.getElementById('best-hero-order-added');

    const name = (activeItem && activeItem.name)
        ? String(activeItem.name).trim()
        : (titleEl ? titleEl.textContent.replace(/\s+/g, ' ').trim() : 'Menu Nucomu');

    const priceText = (activeItem && activeItem.price_formatted)
        ? String(activeItem.price_formatted)
        : (priceEl ? priceEl.textContent.trim() : '0');

    const numericPrice = (activeItem && typeof activeItem.price === 'number' && !Number.isNaN(activeItem.price))
        ? activeItem.price
        : (parseInt(String((activeItem && activeItem.price) ?? priceText).replace(/[^0-9]/g, ''), 10) || 0);

    const itemId = (activeItem && (activeItem.id || activeItem.menu_id))
        ? String(activeItem.id || activeItem.menu_id)
        : (name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'best-menu-item');

    const imgSrc = (activeItem && activeItem.image)
        ? activeItem.image
        : (imgEl ? (imgEl.currentSrc || imgEl.getAttribute('src') || '') : '');

    const itemStock = (activeItem && activeItem.stock !== undefined && activeItem.stock !== null)
        ? parseInt(activeItem.stock, 10)
        : null;

    if (typeof window.addToCart !== 'function') {
        return;
    }

    const added = window.addToCart(itemId, name, numericPrice, [], imgSrc, itemStock) !== false;
    if (!added) {
        return;
    }

    if (orderBtn) {
        orderBtn.classList.add('is-added');
        if (defaultLabel && addedLabel) {
            defaultLabel.classList.add('hidden');
            addedLabel.classList.remove('hidden');
        }
        if (bestHeroOrderTimer) {
            clearTimeout(bestHeroOrderTimer);
        }
        bestHeroOrderTimer = setTimeout(() => {
            resetBestHeroOrderButtonState();
        }, 1500);
    }
};

/* ==========================================================================
   5. MENU RECOMMENDATIONS & CIRCULAR CATEGORY FILTERING
   ========================================================================== */
window.filterRecommendations = function(category, buttonEl) {
    // 1. Update active tab button style
    document.querySelectorAll('.rec-tab-btn').forEach(btn => {
        btn.classList.remove('active', 'text-[var(--text)]');
        btn.classList.add('text-[var(--text-muted)]');
        const indicator = btn.querySelector('.tab-indicator');
        if (indicator) indicator.classList.add('hidden');
    });

    if (buttonEl) {
        buttonEl.classList.add('active', 'text-[var(--text)]');
        buttonEl.classList.remove('text-[var(--text-muted)]');
        const indicator = buttonEl.querySelector('.tab-indicator');
        if (indicator) indicator.classList.remove('hidden');
    }

    // 2. Filter recommendation cards with smooth opacity transition
    window.activeRecommendationCategory = category;
    const container = document.getElementById('recommendations-columns-container');
    const grid = document.getElementById('recommendations-grid');
    const emptyState = document.getElementById('recommendations-empty-state');
    const cards = document.querySelectorAll('.rec-card');

    if (container && typeof window.distributeMenuCards === 'function') {
        container.style.opacity = '0.2';
        container.style.transform = 'translateY(4px)';
        setTimeout(() => {
            window.distributeMenuCards('recommendations-cards-pool', 'recommendations-columns-container', category);
            container.style.opacity = '1';
            container.style.transform = 'translateY(0)';
        }, 180);
        return;
    }

    if (grid) {
        grid.style.opacity = '0.2';
        grid.style.transform = 'translateY(4px)';
    }

    setTimeout(() => {
        let matchCount = 0;
        cards.forEach(card => {
            const cardCat = card.getAttribute('data-category') || '';
            const categories = cardCat.split(' ');
            
            if (category === 'all' || categories.includes(category)) {
                card.style.display = 'flex';
                matchCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (emptyState) {
            if (matchCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }

        if (grid) {
            grid.style.opacity = '1';
            grid.style.transform = 'translateY(0)';
        }
    }, 180);
};

window.handleCircularCategoryClick = function(categoryId, buttonEl) {
    const isCurrentlyActive = buttonEl && buttonEl.classList.contains('active-cat');

    document.querySelectorAll('.cat-circle-btn').forEach(btn => {
        btn.classList.remove('active-cat');
        btn.querySelector('.cat-circle-img-wrap')?.classList.remove('border-[var(--accent-solid)]', 'ring-2', 'ring-[var(--field-ring)]', 'scale-105');
        btn.querySelector('.cat-circle-img-wrap')?.classList.add('border-[var(--border)]');
        btn.querySelector('.cat-circle-label')?.classList.remove('text-[var(--text)]', 'font-bold');
        btn.querySelector('.cat-circle-label')?.classList.add('text-[var(--text-muted)]');
    });

    let targetCategory = categoryId;
    if (isCurrentlyActive) {
        targetCategory = 'all';
    } else if (buttonEl) {
        buttonEl.classList.add('active-cat');
        buttonEl.querySelector('.cat-circle-img-wrap')?.classList.add('border-[var(--accent-solid)]', 'ring-2', 'ring-[var(--field-ring)]', 'scale-105');
        buttonEl.querySelector('.cat-circle-img-wrap')?.classList.remove('border-[var(--border)]');
        buttonEl.querySelector('.cat-circle-label')?.classList.add('text-[var(--text)]', 'font-bold');
        buttonEl.querySelector('.cat-circle-label')?.classList.remove('text-[var(--text-muted)]');
    }

    if (targetCategory === 'snacks' && !document.querySelector('#recommendations-cards-pool .rec-card[data-category~="snacks"]')) {
        targetCategory = 'meals';
    }
    if (targetCategory === 'specials') targetCategory = 'all';

    window.filterRecommendations(targetCategory);
};

/* ==========================================================================
   6. ALL MENU CATALOG FILTERING
   ========================================================================== */
window.filterAllMenuCategory = function(category, buttonEl) {
    // Update tab indicators
    document.querySelectorAll('.all-menu-cat-btn').forEach(btn => {
        btn.classList.remove('active-cat', 'border-[var(--accent-solid)]', 'text-[var(--text)]', 'font-bold');
        btn.classList.add('border-transparent', 'text-[var(--text-muted)]');
    });

    if (buttonEl) {
        buttonEl.classList.add('active-cat', 'border-[var(--accent-solid)]', 'text-[var(--text)]', 'font-bold');
        buttonEl.classList.remove('border-transparent', 'text-[var(--text-muted)]');
    }

    const catalogGrid = document.getElementById('all-menu-grid');
    const emptyState = document.getElementById('all-menu-empty-state');
    const items = document.querySelectorAll('.catalog-card-item');

    if (catalogGrid) {
        catalogGrid.style.opacity = '0.3';
    }

    setTimeout(() => {
        let matchCount = 0;

        items.forEach(item => {
            const itemCat = item.getAttribute('data-category');
            if (category === 'all' || itemCat === category) {
                item.style.display = 'flex';
                matchCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (emptyState) {
            if (matchCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }

        if (catalogGrid) {
            catalogGrid.style.opacity = '1';
        }
    }, 180);
};

/* ==========================================================================
   7. GALLERY LIGHTBOX MODAL
   ========================================================================== */
let galleryItems = [];
let currentGalleryIndex = 0;
let lightboxMode = 'gallery';
let lightboxReturnFocusEl = null;

function initGalleryLightbox() {
    const images = document.querySelectorAll('.gallery-trigger-img');
    galleryItems = Array.from(images).map(img => ({
        src: img.getAttribute('data-full-src') || img.getAttribute('src'),
        title: img.getAttribute('alt') || 'Nucomu Cafe'
    }));
}

function setLightboxChrome({ isGallery }) {
    const counterEl = document.getElementById('lightbox-counter');
    const prevBtn = document.getElementById('lightbox-prev-btn');
    const nextBtn = document.getElementById('lightbox-next-btn');
    const captionEl = document.getElementById('lightbox-caption');

    if (counterEl) counterEl.classList.toggle('hidden', !isGallery);
    if (prevBtn) prevBtn.classList.toggle('hidden', !isGallery);
    if (nextBtn) nextBtn.classList.toggle('hidden', !isGallery);
    if (captionEl) captionEl.classList.toggle('hidden', isGallery);
}

function captureKeyboardReturnFocus(el) {
    const active = el || document.activeElement;
    if (!active || active === document.body) {
        return null;
    }

    try {
        return active.matches(':focus-visible') ? active : null;
    } catch (_) {
        return null;
    }
}

window.openLightbox = function(index) {
    if (galleryItems.length === 0) {
        initGalleryLightbox();
    }
    lightboxMode = 'gallery';
    currentGalleryIndex = index;
    const modal = document.getElementById('lightbox-modal');
    const imgEl = document.getElementById('lightbox-image');
    const titleEl = document.getElementById('lightbox-title');
    const counterEl = document.getElementById('lightbox-counter');

    if (!modal || !imgEl) return;

    setLightboxChrome({ isGallery: true });

    const item = galleryItems[currentGalleryIndex];
    if (item) {
        imgEl.src = item.src;
        imgEl.alt = item.title || 'Nucomu Cafe Gallery Preview';
        if (titleEl) titleEl.textContent = item.title;
        if (counterEl) counterEl.textContent = `${currentGalleryIndex + 1} / ${galleryItems.length}`;
    }

    lightboxReturnFocusEl = captureKeyboardReturnFocus();
    modal.classList.remove('opacity-0', 'pointer-events-none');
    modal.classList.add('opacity-100');
    document.body.classList.add('overflow-hidden');
};

window.openImageLightbox = function(src, title = '', meta = '') {
    if (!src) return;
    lightboxMode = 'single';

    const modal = document.getElementById('lightbox-modal');
    const imgEl = document.getElementById('lightbox-image');
    const titleEl = document.getElementById('lightbox-title');
    const captionTitleEl = document.getElementById('lightbox-caption-title');
    const captionMetaEl = document.getElementById('lightbox-caption-meta');

    if (!modal || !imgEl) return;

    setLightboxChrome({ isGallery: false });

    imgEl.style.opacity = '1';
    imgEl.src = src;
    imgEl.alt = title || 'Foto Menu Nucomu Cafe';
    if (titleEl) titleEl.textContent = title || 'Foto Menu Nucomu Cafe';
    if (captionTitleEl) captionTitleEl.textContent = title || '';
    if (captionMetaEl) {
        captionMetaEl.textContent = meta || '';
        captionMetaEl.classList.toggle('hidden', !meta);
    }

    lightboxReturnFocusEl = captureKeyboardReturnFocus();
    modal.classList.remove('opacity-0', 'pointer-events-none');
    modal.classList.add('opacity-100');
    document.body.classList.add('overflow-hidden');
};

window.openMenuPhotoPreview = function(avatarBtnEl) {
    if (!avatarBtnEl) return;
    const imgEl = avatarBtnEl.querySelector('img');
    const src = imgEl?.getAttribute('data-full-src') || imgEl?.currentSrc || imgEl?.getAttribute('src');
    if (!src) return;

    const cardEl = avatarBtnEl.closest('.menu-card');
    const title = cardEl?.dataset?.name || imgEl?.getAttribute('alt') || '';
    const priceText = cardEl?.querySelector('.menu-card-price-row')?.textContent?.replace(/\s+/g, ' ').trim() || '';

    const keyboardTriggered = Boolean(captureKeyboardReturnFocus(avatarBtnEl));
    window.openImageLightbox(src, title, priceText);
    if (!keyboardTriggered) {
        avatarBtnEl.blur();
    }
};

window.openCurrentBestMenuPhoto = function() {
    const items = window.nucomuBestMenuItems || [];
    const activeItem = items[window.currentBestMenuIndex || 0] || null;
    const heroImg = document.getElementById('best-hero-img');
    const heroPrice = document.getElementById('best-hero-price');

    const src = activeItem?.image || heroImg?.currentSrc || heroImg?.getAttribute('src');
    const title = activeItem?.name || heroImg?.getAttribute('alt') || '';
    const price = activeItem?.price_formatted || heroPrice?.textContent?.trim() || '';

    if (src) {
        const heroBtn = heroImg?.closest('button');
        const keyboardTriggered = Boolean(captureKeyboardReturnFocus(heroBtn));
        window.openImageLightbox(src, title, price);
        if (heroBtn && !keyboardTriggered) {
            heroBtn.blur();
        }
    }
};

window.closeLightbox = function() {
    const modal = document.getElementById('lightbox-modal');
    if (!modal) return;
    const wasOpen = !modal.classList.contains('pointer-events-none');

    modal.classList.add('opacity-0', 'pointer-events-none');
    modal.classList.remove('opacity-100');
    document.body.classList.remove('overflow-hidden');

    if (wasOpen && lightboxReturnFocusEl && typeof lightboxReturnFocusEl.focus === 'function') {
        lightboxReturnFocusEl.focus();
    }
    lightboxReturnFocusEl = null;
};

window.nextLightbox = function(event) {
    if (event) event.stopPropagation();
    if (lightboxMode !== 'gallery' || !galleryItems.length) return;
    currentGalleryIndex = (currentGalleryIndex + 1) % galleryItems.length;
    updateLightboxContent();
};

window.prevLightbox = function(event) {
    if (event) event.stopPropagation();
    if (lightboxMode !== 'gallery' || !galleryItems.length) return;
    currentGalleryIndex = (currentGalleryIndex - 1 + galleryItems.length) % galleryItems.length;
    updateLightboxContent();
};

function updateLightboxContent() {
    const imgEl = document.getElementById('lightbox-image');
    const titleEl = document.getElementById('lightbox-title');
    const counterEl = document.getElementById('lightbox-counter');
    const item = galleryItems[currentGalleryIndex];
    if (!item || !imgEl) return;

    imgEl.style.opacity = '0.3';
    setTimeout(() => {
        imgEl.src = item.src;
        if (titleEl) titleEl.textContent = item.title;
        if (counterEl) counterEl.textContent = `${currentGalleryIndex + 1} / ${galleryItems.length}`;
        imgEl.style.opacity = '1';
    }, 150);
}

/* ==========================================================================
   8. SERVICE DETAIL MODAL
   ========================================================================== */
window.openServiceDetailModal = function(serviceJson) {
    try {
        const service = typeof serviceJson === 'string' ? JSON.parse(serviceJson) : serviceJson;
        const modal = document.getElementById('service-detail-modal');
        if (!modal) return;

        document.getElementById('service-modal-title').textContent = service.title || 'Layanan Nucomu';
        document.getElementById('service-modal-category').textContent = service.category || 'Layanan';
        document.getElementById('service-modal-desc').textContent = service.full_desc || service.short_desc || '';
        document.getElementById('service-modal-area').textContent = service.suggested_area || 'Indoor / Outdoor';
        
        const imgEl = document.getElementById('service-modal-image');
        if (imgEl && service.image) {
            imgEl.src = service.image;
        }

        const reserveBtn = document.getElementById('service-modal-reserve-btn');
        if (reserveBtn) {
            reserveBtn.onclick = () => {
                window.closeServiceDetailModal();
                window.openReservationModal(service.title);
            };
        }

        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100');
        document.body.classList.add('overflow-hidden');
    } catch (e) {
        console.error('Error opening service modal:', e);
    }
};

window.closeServiceDetailModal = function() {
    const modal = document.getElementById('service-detail-modal');
    if (!modal) return;
    modal.classList.add('opacity-0', 'pointer-events-none');
    modal.classList.remove('opacity-100');
    document.body.classList.remove('overflow-hidden');
};

/* ==========================================================================
   9. RESERVATION MODAL & LAYANAN DETAIL PANEL
   ========================================================================== */
let currentLayananCategory = 'Bridal';

window.selectLayananCategoryChip = function(category) {
    const targetSlug = (category || '').toLowerCase();
    currentLayananCategory = category;

    const activeClasses = 'layanan-chip w-full min-h-[36px] sm:min-h-[38px] px-1 sm:px-2 py-1.5 sm:py-2 rounded-full text-[9.5px] sm:text-[11px] xl:text-xs font-semibold tracking-tight sm:tracking-normal uppercase transition-all duration-200 bg-[var(--accent-solid)] text-[var(--accent-solid-text)] shadow-xs focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--bg-page)] inline-flex items-center justify-center text-center whitespace-nowrap';
    const inactiveClasses = 'layanan-chip w-full min-h-[36px] sm:min-h-[38px] px-1 sm:px-2 py-1.5 sm:py-2 rounded-full text-[9.5px] sm:text-[11px] xl:text-xs font-semibold tracking-tight sm:tracking-normal uppercase transition-all duration-200 bg-[var(--badge-bg)] border border-[var(--border)] text-[var(--text-muted)] hover:border-[var(--border-strong)] hover:text-[var(--text)] focus:outline-none focus:ring-2 focus:ring-[var(--field-focus)] focus:ring-offset-2 focus:ring-offset-[var(--bg-page)] inline-flex items-center justify-center text-center whitespace-nowrap';

    document.querySelectorAll('.layanan-chip[data-layanan-cat]').forEach((btn) => {
        const isMatch = (btn.dataset.layananCat || '').toLowerCase() === targetSlug;
        btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
        btn.className = isMatch ? activeClasses : inactiveClasses;
    });

    document.querySelectorAll('.layanan-cat-desc[data-layanan-desc]').forEach((desc) => {
        const isMatch = (desc.dataset.layananDesc || '').toLowerCase() === targetSlug;
        if (isMatch) {
            desc.classList.remove('hidden', 'opacity-0');
            desc.classList.add('opacity-100');
        } else {
            desc.classList.add('hidden', 'opacity-0');
            desc.classList.remove('opacity-100');
        }
    });
};

window.toggleLayananPackagePreview = window.selectLayananCategoryChip;

// Dukungan tombol panah / toggle cepat antar paket
window.toggleLayananCategory = function() {
    const chips = Array.from(document.querySelectorAll('.layanan-chip[data-layanan-cat]'));
    if (chips.length === 0) return;
    const currentIdx = chips.findIndex((c) => (c.dataset.layananCat || '').toLowerCase() === (currentLayananCategory || '').toLowerCase());
    const nextChip = chips[(currentIdx + 1) % chips.length];
    if (nextChip) {
        window.selectLayananCategoryChip(nextChip.dataset.layananName || nextChip.dataset.layananCat);
    }
};

/* ==========================================================================
   DETAIL PANEL TOGGLE & NOTCH POSITIONING
   ========================================================================== */
window.toggleLayananDetailPanel = function() {
    const panelWrapper = document.getElementById('layanan-detail-panel');
    const toggleBtn = document.getElementById('btn-toggle-layanan-detail');
    const toggleText = document.getElementById('btn-toggle-layanan-text');
    const toggleIcon = document.getElementById('btn-toggle-layanan-icon');
    const cardReservasi = document.getElementById('layanan-card-reservasi');

    if (!panelWrapper || !toggleBtn) return;

    const isOpen = panelWrapper.classList.contains('is-open');

    if (isOpen) {
        window.closeLayananDetailPanel();
    } else {
        panelWrapper.classList.remove('hidden');
        panelWrapper.setAttribute('aria-hidden', 'false');
        toggleBtn.setAttribute('aria-expanded', 'true');
        toggleBtn.classList.add('is-active', 'bg-[var(--accent-solid)]', 'text-[var(--accent-solid-text)]', 'border-[var(--accent-solid)]');
        toggleBtn.classList.remove('bg-[var(--badge-bg)]', 'text-[var(--text)]', 'border-[var(--border)]');
        if (toggleText) toggleText.textContent = 'Tutup Detail';
        if (toggleIcon) toggleIcon.classList.add('rotate-180');

        if (cardReservasi) {
            cardReservasi.classList.add('is-active');
        }

        requestAnimationFrame(() => {
            panelWrapper.classList.add('is-open');
            window.updateLayananNotchPosition();

            setTimeout(() => {
                const rect = panelWrapper.getBoundingClientRect();
                if (rect.bottom > window.innerHeight) {
                    panelWrapper.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }, 300);
        });
    }
};

window.openLayananDetailPanel = function() {
    const panelWrapper = document.getElementById('layanan-detail-panel');
    if (!panelWrapper || panelWrapper.classList.contains('is-open')) return;
    window.toggleLayananDetailPanel();
};

window.closeLayananDetailPanel = function() {
    const panelWrapper = document.getElementById('layanan-detail-panel');
    const toggleBtn = document.getElementById('btn-toggle-layanan-detail');
    const toggleText = document.getElementById('btn-toggle-layanan-text');
    const toggleIcon = document.getElementById('btn-toggle-layanan-icon');
    const cardReservasi = document.getElementById('layanan-card-reservasi');

    if (!panelWrapper) return;
    const isCurrentlyOpen = panelWrapper.classList.contains('is-open') || !panelWrapper.classList.contains('hidden');
    if (!isCurrentlyOpen) return;

    panelWrapper.classList.remove('is-open');
    panelWrapper.setAttribute('aria-hidden', 'true');
    if (toggleBtn) {
        toggleBtn.setAttribute('aria-expanded', 'false');
        toggleBtn.classList.remove('is-active', 'bg-[var(--accent-solid)]', 'text-[var(--accent-solid-text)]', 'border-[var(--accent-solid)]');
        toggleBtn.classList.add('bg-[var(--badge-bg)]', 'text-[var(--text)]', 'border-[var(--border)]');
        if (typeof toggleBtn.focus === 'function') {
            toggleBtn.focus();
        }
    }
    if (toggleText) toggleText.textContent = 'Lihat Detail';
    if (toggleIcon) toggleIcon.classList.remove('rotate-180');

    if (cardReservasi) {
        cardReservasi.classList.remove('is-active');
    }

    setTimeout(() => {
        if (!panelWrapper.classList.contains('is-open')) {
            panelWrapper.classList.add('hidden');
        }
    }, 400);
};

window.updateLayananNotchPosition = function() {
    const card = document.getElementById('layanan-card-reservasi');
    const panel = document.getElementById('layanan-detail-card');
    const notch = document.getElementById('layanan-panel-notch');
    if (!card || !panel || !notch) return;

    const cardRect = card.getBoundingClientRect();
    const panelRect = panel.getBoundingClientRect();
    const notchX = (cardRect.left + cardRect.width / 2) - panelRect.left;
    notch.style.left = `${Math.round(notchX)}px`;
};

window.addEventListener('resize', () => {
    const panel = document.getElementById('layanan-detail-panel');
    if (panel && panel.classList.contains('is-open')) {
        window.updateLayananNotchPosition();
    }
});

window.openReservationWithCurrentCategory = function() {
    const triggerBtn = document.getElementById('btn-layanan-open-reservation') || document.getElementById('btn-open-reservasi-layanan') || document.activeElement;
    window.openReservationModal(currentLayananCategory || 'Reservasi Meja & Acara Privat', triggerBtn);
};

window.pickLayananPackageAndOpenModal = function(pkgCode, pkgName, priceShort, pkgDesc) {
    const triggerEl = document.activeElement;
    window.openReservationModal(currentLayananCategory, triggerEl);
    const targetCard = document.querySelector(`.res-pkg-card[data-section="${currentLayananCategory}"][data-pkg-code="${pkgCode}"]`);
    if (targetCard) {
        window.selectReservationPackage(currentLayananCategory, pkgName, priceShort, pkgDesc, targetCard);
    }
};

/* ==========================================================================
   LAYANAN DETAIL PANEL - PHOTO GALLERY & AREA SWITCHER (INDOOR / OUTDOOR)
   ========================================================================== */
const DEFAULT_LAYANAN_PHOTOS = {
    indoor: [
        {
            src: '/images/nucomu/nucomu_story_4.png',
            alt: 'Area Meja Indoor & Sudut Nucomu Cafe',
            title: 'Area Indoor',
            subtitle: 'Bebas pilih area Indoor AC sejuk'
        },
        {
            src: '/images/nucomu/nucomu_story_2.png',
            alt: 'Indoor Lounge & Meja Kerja Nucomu Cafe',
            title: 'Area Indoor',
            subtitle: 'Bebas pilih area Indoor AC sejuk'
        },
        {
            src: '/images/nucomu/nucomu_story_1.png',
            alt: 'Espresso Bar & Counter Seduh Nucomu Cafe',
            title: 'Area Indoor',
            subtitle: 'Bebas pilih area Indoor AC sejuk'
        }
    ],
    outdoor: [
        {
            src: '/images/nucomu/nucomu_outdoor_2.png',
            alt: 'Outdoor Garden Terrace Nucomu Cafe',
            title: 'Area Outdoor',
            subtitle: 'Bebas pilih area Outdoor Garden asri'
        },
        {
            src: '/images/nucomu/nucomu_outdoor_3.png',
            alt: 'Outdoor Reserved Table Nucomu Cafe',
            title: 'Area Outdoor',
            subtitle: 'Bebas pilih area Outdoor Garden asri'
        },
        {
            src: '/images/nucomu/Beranda Kafe Nucomu yang Hangat.png',
            alt: 'Teras Depan Kafe Nucomu',
            title: 'Area Outdoor',
            subtitle: 'Bebas pilih area Outdoor Garden asri'
        }
    ]
};

let currentLayananArea = 'indoor';
let currentLayananPhotoIdx = 0;

function getLayananPhotosList() {
    const source = window.NUCOMU_LAYANAN_PHOTOS || DEFAULT_LAYANAN_PHOTOS;
    return source[currentLayananArea] || source.indoor;
}

window.renderLayananPhoto = function() {
    const list = getLayananPhotosList();
    if (!list || list.length === 0) return;

    if (currentLayananPhotoIdx >= list.length) currentLayananPhotoIdx = 0;
    if (currentLayananPhotoIdx < 0) currentLayananPhotoIdx = list.length - 1;

    const photo = list[currentLayananPhotoIdx];
    const imgEl = document.getElementById('layanan-photo-img');
    const titleEl = document.getElementById('layanan-photo-title');
    const subtitleEl = document.getElementById('layanan-photo-subtitle');
    const counterEl = document.getElementById('layanan-photo-counter');
    const toggleBtn = document.getElementById('btn-toggle-layanan-area');
    const pillEl = document.querySelector('.group\\/pill');

    if (imgEl && photo) {
        imgEl.src = photo.src;
        imgEl.alt = photo.alt;
    }
    if (titleEl && photo) {
        titleEl.textContent = photo.title;
    }
    if (subtitleEl && photo) {
        subtitleEl.textContent = photo.subtitle;
    }
    if (counterEl) {
        counterEl.textContent = `${currentLayananPhotoIdx + 1}/${list.length}`;
    }
    const nextAreaLabel = currentLayananArea === 'indoor' ? 'Area Outdoor' : 'Area Indoor';
    if (toggleBtn) {
        toggleBtn.setAttribute('title', `Ganti ke ${nextAreaLabel}`);
        toggleBtn.setAttribute('aria-label', `Ganti ke ${nextAreaLabel}`);
    }
    if (pillEl) {
        pillEl.setAttribute('aria-label', `Ganti ke ${nextAreaLabel}`);
    }
};

window.nextLayananPhoto = function() {
    const list = getLayananPhotosList();
    if (!list || list.length === 0) return;
    currentLayananPhotoIdx = (currentLayananPhotoIdx + 1) % list.length;
    window.renderLayananPhoto();
};

window.prevLayananPhoto = function() {
    const list = getLayananPhotosList();
    if (!list || list.length === 0) return;
    currentLayananPhotoIdx = (currentLayananPhotoIdx - 1 + list.length) % list.length;
    window.renderLayananPhoto();
};

window.toggleLayananPhotoArea = function() {
    currentLayananArea = (currentLayananArea === 'indoor') ? 'outdoor' : 'indoor';
    currentLayananPhotoIdx = 0;
    window.renderLayananPhoto();
};

function initLayananSection() {
    const section = document.getElementById('layanan');
    if (!section) return;

    // 1. Entrance animation on scroll into view
    function triggerEntrance() {
        section.classList.add('layanan-in-view');
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        triggerEntrance();
    } else {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    triggerEntrance();
                    observer.unobserve(section);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -30px 0px'
        });

        observer.observe(section);

        window.addEventListener('hashchange', () => {
            if (location.hash === '#layanan') {
                triggerEntrance();
            }
        });
    }

    // 2. Initialize photo display
    window.renderLayananPhoto();
}

let lastReservationTriggerElement = null;
let reservationFocusTrapHandler = null;

function setupReservationFocusTrap(modal) {
    teardownReservationFocusTrap(modal);

    const focusableSelectors = 'button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

    // Focus close button or first input shortly after modal opens
    setTimeout(() => {
        const firstInput = document.getElementById('res-name');
        if (firstInput && typeof firstInput.focus === 'function') {
            firstInput.focus();
        } else {
            const firstFocusable = modal.querySelector(focusableSelectors);
            if (firstFocusable && typeof firstFocusable.focus === 'function') {
                firstFocusable.focus();
            }
        }
    }, 60);

    reservationFocusTrapHandler = function(e) {
        if (e.key !== 'Tab') return;

        const focusables = Array.from(modal.querySelectorAll(focusableSelectors)).filter(
            el => el.offsetParent !== null && !el.closest('.hidden')
        );

        if (focusables.length === 0) return;

        const firstEl = focusables[0];
        const lastEl = focusables[focusables.length - 1];

        if (e.shiftKey) {
            if (document.activeElement === firstEl || !modal.contains(document.activeElement)) {
                e.preventDefault();
                lastEl.focus();
            }
        } else {
            if (document.activeElement === lastEl || !modal.contains(document.activeElement)) {
                e.preventDefault();
                firstEl.focus();
            }
        }
    };

    modal.addEventListener('keydown', reservationFocusTrapHandler);
}

function teardownReservationFocusTrap(modal) {
    if (reservationFocusTrapHandler && modal) {
        modal.removeEventListener('keydown', reservationFocusTrapHandler);
        reservationFocusTrapHandler = null;
    }
}

window.resetReservationEventCategory = function() {
    const promptEl = document.getElementById('res-empty-category-prompt');
    const summaryBar = document.getElementById('res-package-summary-bar');

    if (promptEl) promptEl.classList.remove('hidden');
    if (summaryBar) {
        summaryBar.classList.add('hidden');
        summaryBar.classList.remove('flex');
    }

    document.querySelectorAll('.res-package-section[data-package-section]').forEach((sec) => {
        sec.classList.add('hidden');
        sec.classList.remove('is-entered');
    });

    document.querySelectorAll('.res-section-tab-btn[data-section-tab]').forEach((btn) => {
        btn.className = 'res-section-tab-btn group text-left rounded-2xl p-4 border border-[var(--border)] hover:border-[var(--border-strong)] bg-[var(--surface)] transition-all duration-200 flex items-center justify-between gap-3 shadow-2xs focus:outline-none focus:ring-2 focus:ring-[var(--field-ring)]';
        const iconBox = btn.querySelector('[data-cat-icon-box]');
        const checkEl = btn.querySelector('[data-cat-check]');
        if (iconBox) {
            iconBox.className = 'w-11 h-11 rounded-xl bg-[var(--badge-bg)] border border-[var(--border)] text-[var(--text)] flex items-center justify-center shrink-0 transition-colors';
        }
        if (checkEl) {
            checkEl.className = 'w-6 h-6 rounded-full border border-[var(--border)] bg-transparent flex items-center justify-center text-xs font-bold text-transparent transition-all shrink-0';
        }
    });

    const serviceInput = document.getElementById('res-service-type');
    const sectionInput = document.getElementById('res-event-section');
    const packageInput = document.getElementById('res-event-package');
    if (serviceInput) serviceInput.value = '';
    if (sectionInput) sectionInput.value = '';
    if (packageInput) packageInput.value = '';
};

window.chooseReservationEventCategory = function(categoryKey) {
    const key = (categoryKey || '').toLowerCase();
    const promptEl = document.getElementById('res-empty-category-prompt');
    const summaryBar = document.getElementById('res-package-summary-bar');

    if (promptEl) promptEl.classList.add('hidden');
    if (summaryBar) {
        summaryBar.classList.remove('hidden');
        summaryBar.classList.add('flex');
    }

    document.querySelectorAll('.res-package-section[data-package-section]').forEach((sec) => {
        const isMatch = (sec.dataset.packageSection || '').toLowerCase() === key;
        if (isMatch) {
            sec.classList.remove('hidden');
            sec.classList.add('is-entering');
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    sec.classList.remove('is-entering');
                    sec.classList.add('is-entered');
                });
            });
        } else {
            sec.classList.add('hidden');
            sec.classList.remove('is-entered');
        }
    });

    let matchedCategoryName = categoryKey;
    document.querySelectorAll('.res-section-tab-btn[data-section-tab]').forEach((btn) => {
        const isMatch = (btn.dataset.sectionTab || '').toLowerCase() === key;
        if (isMatch && btn.dataset.categoryName) {
            matchedCategoryName = btn.dataset.categoryName;
        }
        btn.className = isMatch
            ? 'res-section-tab-btn group text-left rounded-2xl p-4 border-2 border-[var(--accent-solid)] ring-2 ring-[var(--field-ring)] bg-[var(--surface-strong)] text-[var(--text)] transition-all duration-200 flex items-center justify-between gap-3 shadow-md focus:outline-none focus:ring-2 focus:ring-[var(--field-ring)]'
            : 'res-section-tab-btn group text-left rounded-2xl p-4 border border-[var(--border)] hover:border-[var(--border-strong)] bg-[var(--surface)] transition-all duration-200 flex items-center justify-between gap-3 shadow-2xs focus:outline-none focus:ring-2 focus:ring-[var(--field-ring)]';

        const iconBox = btn.querySelector('[data-cat-icon-box]');
        const checkEl = btn.querySelector('[data-cat-check]');
        if (iconBox) {
            iconBox.className = isMatch
                ? 'w-11 h-11 rounded-xl bg-[var(--accent-solid)] border border-[var(--accent-solid)] text-[var(--accent-solid-text)] flex items-center justify-center shrink-0 transition-colors'
                : 'w-11 h-11 rounded-xl bg-[var(--badge-bg)] border border-[var(--border)] text-[var(--text)] flex items-center justify-center shrink-0 transition-colors';
        }
        if (checkEl) {
            checkEl.className = isMatch
                ? 'w-6 h-6 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] border border-[var(--accent-solid)] flex items-center justify-center text-xs font-bold transition-all shrink-0 res-check-pop'
                : 'w-6 h-6 rounded-full border border-[var(--border)] bg-transparent flex items-center justify-center text-xs font-bold text-transparent transition-all shrink-0';
        }
    });

    const targetSection = document.querySelector(`.res-package-section[data-package-section="${CSS.escape(key)}"]`)
        || document.querySelector(`.res-package-section[data-package-section="${key}"]`);
    const firstCard = targetSection ? targetSection.querySelector('.res-pkg-card') : null;
    if (firstCard) {
        window.selectReservationPackage(
            firstCard.dataset.section || matchedCategoryName,
            firstCard.dataset.pkgName || 'Paket Acara',
            firstCard.dataset.pkgPrice || '',
            firstCard.dataset.pkgDesc || '',
            firstCard
        );
    }
};

window.switchEventPackageSectionTab = window.chooseReservationEventCategory;

window.openReservationModal = function(preferredService = '', triggerEl = null) {
    const modal = document.getElementById('reservation-modal');
    if (!modal) return;

    if (triggerEl && typeof triggerEl.focus === 'function') {
        lastReservationTriggerElement = triggerEl;
    } else if (document.activeElement && typeof document.activeElement.focus === 'function') {
        lastReservationTriggerElement = document.activeElement;
    }

    const lower = (preferredService || '').toLowerCase();
    const tabBtns = Array.from(document.querySelectorAll('.res-section-tab-btn[data-section-tab]'));
    const matchedBtn = lower
        ? tabBtns.find((b) => {
            const tabSlug = (b.dataset.sectionTab || '').toLowerCase();
            const catName = (b.dataset.categoryName || '').toLowerCase();
            return lower === tabSlug || lower === catName || lower.includes(tabSlug) || (catName && lower.includes(catName));
        })
        : null;

    if (matchedBtn) {
        window.chooseReservationEventCategory(matchedBtn.dataset.sectionTab);
    } else if (lower === 'birthday' || lower.includes('ulang tahun') || lower.includes('paket birthday')) {
        window.chooseReservationEventCategory('birthday');
    } else if (lower === 'bridal' || lower.includes('paket bridal')) {
        window.chooseReservationEventCategory('bridal');
    } else {
        window.resetReservationEventCategory();
    }

    // Set minimum date to today
    const dateInput = document.getElementById('res-date');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
        if (!dateInput.value) dateInput.value = today;
    }

    modal.classList.remove('modal-closing');
    modal.classList.remove('opacity-0', 'pointer-events-none');
    modal.classList.add('opacity-100', 'modal-open');
    document.body.classList.add('overflow-hidden');

    setupReservationFocusTrap(modal);
};

window.selectReservationPackage = function(sectionName, packageName, priceShort, packageDesc, cardElement) {
    const serviceInput = document.getElementById('res-service-type');
    const sectionInput = document.getElementById('res-event-section');
    const packageInput = document.getElementById('res-event-package');
    const summaryEl = document.getElementById('res-selected-package-summary');
    const detailEl = document.getElementById('res-selected-package-detail');

    const fullServiceLabel = `${sectionName} - ${packageName} (${priceShort})`;
    const fullPackageLabel = `${packageName} : ${priceShort} (${packageDesc})`;

    if (serviceInput) serviceInput.value = fullServiceLabel;
    if (sectionInput) sectionInput.value = sectionName;
    if (packageInput) packageInput.value = fullPackageLabel;
    if (summaryEl) summaryEl.innerText = `${sectionName} — ${packageName} : ${priceShort}`;
    if (detailEl) detailEl.innerText = packageDesc;

    // Reset all package cards to monochrome default
    const allCards = document.querySelectorAll('.res-pkg-card');
    allCards.forEach(card => {
        card.className = 'res-pkg-card cursor-pointer rounded-xl p-3.5 border border-[var(--border)] bg-[var(--surface-solid)] hover:border-[var(--border-strong)] transition-all duration-200 flex flex-col justify-between relative shadow-2xs';
        const check = card.querySelector('.res-pkg-check');
        if (check) {
            check.className = 'res-pkg-check w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-bold transition-all bg-[var(--badge-bg)] text-transparent border border-[var(--border)]';
        }
    });

    // Highlight active card
    if (cardElement) {
        cardElement.className = 'res-pkg-card cursor-pointer rounded-xl p-3.5 border-2 border-[var(--accent-solid)] bg-[var(--surface-strong)] ring-2 ring-[var(--field-ring)] shadow-sm transition-all duration-200 flex flex-col justify-between relative';
        const activeCheck = cardElement.querySelector('.res-pkg-check');
        if (activeCheck) {
            activeCheck.className = 'res-pkg-check w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-bold transition-all bg-[var(--accent-solid)] text-[var(--accent-solid-text)] border border-[var(--accent-solid)] res-check-pop';
        }
    }

    // Highlight active section badge
    const bridalBadge = document.getElementById('badge-active-bridal');
    const birthdayBadge = document.getElementById('badge-active-birthday');

    if (sectionName.toLowerCase() === 'bridal') {
        if (bridalBadge) {
            bridalBadge.classList.remove('hidden');
            bridalBadge.classList.add('inline-flex');
        }
        if (birthdayBadge) {
            birthdayBadge.classList.add('hidden');
            birthdayBadge.classList.remove('inline-flex');
        }
    } else {
        if (birthdayBadge) {
            birthdayBadge.classList.remove('hidden');
            birthdayBadge.classList.add('inline-flex');
        }
        if (bridalBadge) {
            bridalBadge.classList.add('hidden');
            bridalBadge.classList.remove('inline-flex');
        }
    }
};

window.closeReservationModal = function() {
    const modal = document.getElementById('reservation-modal');
    if (!modal || modal.classList.contains('pointer-events-none')) return;

    teardownReservationFocusTrap(modal);

    modal.classList.remove('modal-open');
    modal.classList.add('modal-closing');

    setTimeout(() => {
        modal.classList.remove('opacity-100', 'modal-closing');
        modal.classList.add('opacity-0', 'pointer-events-none');
        document.body.classList.remove('overflow-hidden');

        if (lastReservationTriggerElement && typeof lastReservationTriggerElement.focus === 'function') {
            try {
                lastReservationTriggerElement.focus();
            } catch (err) {}
            lastReservationTriggerElement = null;
        }
    }, 280);
};

window.handleReservationSubmit = function(e) {
    e.preventDefault();

    const form = document.getElementById('reservation-form');
    if (!form) return false;

    const errorContainer = document.getElementById('res-error-box');
    const successToast = document.getElementById('res-success-toast');
    const submitBtn = document.getElementById('res-submit-btn');

    // Reset previous error outlines
    form.querySelectorAll('.res-field-error').forEach(el => el.classList.remove('res-field-error'));
    if (errorContainer) {
        errorContainer.innerHTML = '';
        errorContainer.classList.add('hidden');
    }

    let errors = [];
    let firstInvalidEl = null;

    // Validate area selection & guest capacity first
    if (window.__nucomuAreaValidators && window.__nucomuAreaValidators.modal) {
        const capResult = window.__nucomuAreaValidators.modal.validate();
        if (!capResult.valid) {
            if (!firstInvalidEl && capResult.firstInvalid) {
                firstInvalidEl = capResult.firstInvalid;
            }
        }
    }

    // Check required fields
    const requiredInputs = form.querySelectorAll('[required]');
    requiredInputs.forEach(input => {
        const label = input.getAttribute('data-label') || input.name || 'Kolom';
        if (input.type === 'radio') {
            const name = input.name;
            const anyChecked = form.querySelectorAll(`input[name="${name}"]:checked`).length > 0;
            if (!anyChecked && !errors.includes(`${label} wajib dipilih.`)) {
                errors.push(`${label} wajib dipilih.`);
                if (!firstInvalidEl) {
                    firstInvalidEl = document.getElementById('modal-area-radiogroup') || input;
                }
            }
        } else if (input.type === 'file') {
            if (!input.files || input.files.length === 0) {
                errors.push(`Foto ${label} wajib diunggah.`);
                input.classList.add('res-field-error');
                if (!firstInvalidEl) firstInvalidEl = input;
            }
        } else if (input.type === 'checkbox') {
            const name = input.name;
            const anyChecked = form.querySelectorAll(`input[name="${name}"]:checked`).length > 0;
            if (!anyChecked && !errors.includes(`Pilihan ${label} wajib dipilih.`)) {
                errors.push(`Pilihan ${label} wajib dipilih.`);
                input.classList.add('res-field-error');
                if (!firstInvalidEl) firstInvalidEl = input;
            }
        } else if (!input.value || !input.value.trim()) {
            errors.push(`${label} wajib diisi.`);
            input.classList.add('res-field-error');
            if (!firstInvalidEl) firstInvalidEl = input;
        } else if (input.type === 'tel' || input.name === 'phone' || input.name === 'whatsapp') {
            const clean = input.value.replace(/[^0-9]/g, '');
            if (clean.length < 8) {
                errors.push(`${label} tidak valid (minimal 8 digit).`);
                input.classList.add('res-field-error');
                if (!firstInvalidEl) firstInvalidEl = input;
            }
        }
    });

    // Check inline capacity/guest error state
    const modalGuestsError = document.getElementById('modal-guests-error');
    const modalAreaError = document.getElementById('modal-area-error');
    if (modalGuestsError && !modalGuestsError.classList.contains('hidden') && modalGuestsError.innerText.trim()) {
        if (!errors.includes(modalGuestsError.innerText.trim())) {
            errors.push(modalGuestsError.innerText.trim());
        }
    }
    if (modalAreaError && !modalAreaError.classList.contains('hidden') && modalAreaError.innerText.trim()) {
        if (!errors.includes(modalAreaError.innerText.trim())) {
            errors.push(modalAreaError.innerText.trim());
        }
    }

    if (errors.length > 0) {
        if (errorContainer) {
            const escErr = (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
            errorContainer.innerHTML = errors.map(err => `<div>• ${escErr(err)}</div>`).join('');
            errorContainer.classList.remove('hidden');
        } else {
            alert(errors.join("\n"));
        }
        if (firstInvalidEl) {
            try {
                firstInvalidEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } catch (scrollErr) {}
            if (typeof firstInvalidEl.focus === 'function') {
                firstInvalidEl.focus({ preventScroll: true });
            }
        } else if (errorContainer) {
            errorContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        return false;
    }

    // Prepare FormData
    const formData = new FormData(form);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    if (successToast) {
        successToast.classList.remove('hidden');
    }
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-70');
    }

    fetch('/reservasi', {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken || ''
        },
        body: formData
    }).then(res => {
        return res.json().then(data => ({ status: res.status, ok: res.ok, data }));
    }).then(({ ok, data }) => {
        if (!ok || !data.success) {
            const serverErrors = data.errors || [data.message || 'Gagal memproses reservasi. Silakan periksa formulir.'];
            if (data.field_errors) {
                if (data.field_errors.guests && modalGuestsError) {
                    modalGuestsError.innerText = data.field_errors.guests;
                    modalGuestsError.classList.remove('hidden');
                }
                if (data.field_errors.area && modalAreaError) {
                    modalAreaError.innerText = data.field_errors.area;
                    modalAreaError.classList.remove('hidden');
                }
            }
            if (errorContainer) {
                const escErr = (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
                errorContainer.innerHTML = serverErrors.map(err => `<div>• ${escErr(err)}</div>`).join('');
                errorContainer.classList.remove('hidden');
                errorContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                alert(serverErrors.join("\n"));
            }
            if (successToast) successToast.classList.add('hidden');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-70');
            }
            return;
        }

        const finalUrl = data.whatsapp_url;
        window.open(finalUrl, '_blank');
        if (typeof window.closeReservationModal === 'function') {
            window.closeReservationModal();
        }
        if (successToast) successToast.classList.add('hidden');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-70');
        }
    }).catch(err => {
        console.error('Reservation submission error:', err);
        // Fallback standard submit
        form.method = 'POST';
        form.action = '/reservasi';
        form.submit();
    });

    return false;
};

function formatDisplayDate(dateStr) {
    if (!dateStr) return '';
    try {
        const parts = dateStr.split('-');
        const dateObj = new Date(parts[0], parts[1] - 1, parts[2]);
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return `${dateObj.getDate()} ${months[dateObj.getMonth()]} ${dateObj.getFullYear()}`;
    } catch (e) {
        return dateStr;
    }
}

/* ==========================================================================
   10. KEYBOARD SHORTCUTS (Escape & Arrows)
   ========================================================================== */
function initKeyboardShortcuts() {
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            // 1. Bila intro overlay sedang aktif, Escape melewati intro
            const isIntroActive = document.documentElement.classList.contains('nucomu-intro-active') && !window.nucomuIntroIsDone;
            const introOverlay = document.getElementById('nucomu-intro-overlay');
            if (isIntroActive && introOverlay && !introOverlay.classList.contains('is-fading')) {
                window.skipNucomuIntro();
                return;
            }

            // 2. Bila modal reservasi sedang terbuka, Escape hanya menutup modal dulu, bukan panel detail
            const resModal = document.getElementById('reservation-modal');
            const isResModalOpen = resModal && !resModal.classList.contains('hidden') && (resModal.classList.contains('modal-open') || resModal.classList.contains('opacity-100')) && !resModal.classList.contains('pointer-events-none');
            
            if (isResModalOpen) {
                window.closeReservationModal();
                return;
            }

            window.closeLightbox();
            window.closeServiceDetailModal();
            if (typeof window.closeLayananDetailPanel === 'function') {
                window.closeLayananDetailPanel();
            }
            const drawer = document.getElementById('mobile-drawer');
            if (drawer && !drawer.classList.contains('pointer-events-none')) {
                window.toggleMobileDrawer();
            }
        } else if (e.key === 'ArrowRight') {
            const lightbox = document.getElementById('lightbox-modal');
            if (lightbox && !lightbox.classList.contains('pointer-events-none')) {
                window.nextLightbox();
            }
        } else if (e.key === 'ArrowLeft') {
            const lightbox = document.getElementById('lightbox-modal');
            if (lightbox && !lightbox.classList.contains('pointer-events-none')) {
                window.prevLightbox();
            }
        }
    });
}

/* ==========================================================================
   11. REVIEWS SLIDER (What Our Clients Say)
   ========================================================================== */
window.switchReviewSlide = function(slideIndex) {
    const slides = document.querySelectorAll('.review-slide');
    const dots = document.querySelectorAll('.review-dot');
    
    slides.forEach((slide, idx) => {
        if (idx === slideIndex) {
            slide.classList.remove('hidden');
            slide.style.opacity = '0';
            setTimeout(() => {
                slide.style.opacity = '1';
            }, 50);
        } else {
            slide.classList.add('hidden');
        }
    });

    dots.forEach((dot, idx) => {
        if (idx === slideIndex) {
            dot.className = 'review-dot w-6 h-2 bg-[var(--accent-solid)] rounded-full transition-all duration-300';
        } else {
            dot.className = 'review-dot w-2 h-2 bg-[var(--border-strong)] hover:bg-[var(--text-muted)] rounded-full transition-all duration-300';
        }
    });
};

/* ==========================================================================
   12. MENU VIDEO LAZY LOADING & VIEWPORT PLAYBACK CONTROL
   ========================================================================== */
function initMenuVideoLazyLoading() {
    if (!('IntersectionObserver' in window)) return;

    const menuVideos = document.querySelectorAll('video.menu-lazy-video');
    if (!menuVideos.length) return;

    const videoObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            const video = entry.target;
            // Never play hidden video elements (like hidden hero dish video)
            if (video.classList.contains('hidden') || video.closest('.hidden')) {
                video.pause();
                return;
            }

            if (entry.isIntersecting) {
                const playPromise = video.play();
                if (playPromise !== undefined) {
                    playPromise.catch(() => {});
                }
            } else {
                if (!video.paused) {
                    video.pause();
                }
            }
        });
    }, {
        rootMargin: '50px 0px 50px 0px',
        threshold: 0.15
    });

    menuVideos.forEach((v) => videoObserver.observe(v));
}
