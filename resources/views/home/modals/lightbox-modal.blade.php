<!-- Lightbox Modal for Gallery Images -->
<div id="lightbox-modal" 
     class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-300"
     onclick="closeLightbox()">
    
    <!-- Top Bar Controls -->
    <div class="absolute top-5 right-5 z-20 flex items-center space-x-4" onclick="event.stopPropagation()">
        <span id="lightbox-counter" class="text-xs uppercase tracking-widest text-neutral-300 font-semibold">1 / 5</span>
        <button onclick="closeLightbox()" 
                class="w-11 h-11 rounded-full bg-white/10 border border-white/20 text-white flex items-center justify-center hover:bg-white hover:text-neutral-900 transition-colors cursor-pointer"
                aria-label="Tutup Lightbox">
            <span class="material-symbols-outlined text-xl">close</span>
        </button>
    </div>

    <!-- Navigation Arrows -->
    <button id="lightbox-prev-btn"
            onclick="prevLightbox(event)" 
            class="absolute left-4 sm:left-8 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-black/70 border border-white/20 text-white flex items-center justify-center hover:bg-white hover:text-neutral-900 transition-colors"
            aria-label="Foto Sebelumnya">
        <span class="material-symbols-outlined text-2xl">chevron_left</span>
    </button>
    <button id="lightbox-next-btn"
            onclick="nextLightbox(event)" 
            class="absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-black/70 border border-white/20 text-white flex items-center justify-center hover:bg-white hover:text-neutral-900 transition-colors"
            aria-label="Foto Berikutnya">
        <span class="material-symbols-outlined text-2xl">chevron_right</span>
    </button>

    <!-- Image Display Container (No captions displayed on photo as instructed) -->
    <div class="relative max-w-5xl max-h-[88vh] p-2 flex flex-col items-center justify-center" onclick="event.stopPropagation()">
        <img id="lightbox-image" 
             src="" 
             alt="Nucomu Cafe Gallery Preview" 
             class="max-w-full max-h-[78vh] object-contain rounded-[14px] shadow-2xl border border-white/10 transition-opacity duration-200">
        <p id="lightbox-title" class="sr-only"></p>
        <div id="lightbox-caption" class="hidden mt-4 text-center px-4">
            <h3 id="lightbox-caption-title" class="font-editorial text-xl sm:text-2xl font-semibold text-white tracking-tight"></h3>
            <p id="lightbox-caption-meta" class="font-body text-xs sm:text-sm text-neutral-300 mt-1"></p>
        </div>
    </div>
</div>
