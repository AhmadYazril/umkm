@extends('layouts.app')
@section('title', 'Galeri Arsitektur & Momen — Nucomu Cafe')

@section('content')
<!-- Architectural Showcase Carousel Section (Dengan Efek Paralaks & Sapuan Tirai) -->
@include('home.sections.gallery', ['stories' => $gallery])

<!-- Grid Arsip Visual Nucomu (Museum Exhibition Index) -->
<section id="arsip-lengkap" class="py-10 sm:py-20 pb-28 md:pb-20 relative bg-[#FAFAF9] dark:bg-[var(--bg-page)] border-t border-[var(--border-soft)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="mb-8 sm:mb-10 pb-5 border-b border-[var(--border-soft)]">
            <div class="max-w-4xl md:mx-auto text-left md:text-center flex flex-col items-start md:items-center">
                <span class="nu-eyebrow mb-2">Koleksi Visual Lengkap</span>
                <h2 class="nu-section-title sm:text-4xl font-semibold md:mx-auto">
                    Arsip Foto &amp; Dokumentasi
                </h2>
                <p class="text-[13.5px] sm:text-sm text-[#686868] dark:text-[var(--text-muted)] max-w-[34ch] md:max-w-3xl font-body leading-relaxed md:mx-auto mt-2">
                    Eksplorasi sudut ruang, detail material, dan suasana yang terekam di Nucomu Cafe Tulungagung.
                </p>
            </div>
        </div>

        @if($gallery->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-8">
                @foreach($gallery as $idx => $item)
                    @php
                        $imgSrc = $item->image_url ?? ($item->image ?? '');
                        $caption = $item->caption ?? ($item->title ?? 'Nucomu Cafe');
                        $cat = $item->category_badge ?? ($item->category ?? 'Nucomu');
                    @endphp
                    <div class="group relative bg-[#FFFFFF] dark:bg-[var(--surface)] border border-[#E5E4E0] dark:border-[var(--border)] rounded-[14px] p-3 hover:border-[var(--border-strong)] transition-all duration-300 cursor-pointer"
                         onclick="openPublicModal('{{ $imgSrc }}', '{{ addslashes($caption) }}', '{{ addslashes($item->description ?? '') }}', '{{ addslashes($cat) }}', '{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}')">
                        
                        <!-- Inner Photo Frame (Natural color matching #gallery mobile & clean 10px radius) -->
                        <div class="relative aspect-[4/3] rounded-[10px] overflow-hidden bg-[var(--media-bg)] border border-[var(--border-soft)]">
                            <img src="{{ $imgSrc }}"
                                 alt="{{ $caption }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                 loading="lazy">

                            <!-- Corner Mark -->
                            <div class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-black/70 backdrop-blur-[2px] text-white font-body font-editorial-num text-[10px] font-semibold tracking-wider border border-white/15">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </div>
                        </div>

                        <!-- Technical Caption Strip -->
                        <div class="mt-3 pt-2.5 border-t border-[var(--border-soft)] flex items-center justify-between text-[11px] font-body">
                            <span class="text-[#8A8A86] dark:text-[var(--text-muted)] uppercase tracking-[0.14em] font-semibold truncate">{{ $cat }}</span>
                            <span class="text-[var(--text-faint)] group-hover:text-[var(--text)] transition-colors">&rarr;</span>
                        </div>
                        <h3 class="text-[13px] font-semibold text-[var(--text)] truncate mt-1">
                            {{ $caption }}
                        </h3>
                    </div>
                @endforeach
            </div>

            <!-- Bottom Back Navigation -->
            <div class="mt-10 sm:mt-16 text-center">
                <a href="{{ route('home') }}?tab=galeri#gallery"
                   onclick="if (window.history.length > 1 && document.referrer && document.referrer.includes(window.location.host)) { event.preventDefault(); window.history.back(); }"
                   class="min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full text-xs font-semibold uppercase tracking-wider border border-[var(--border)] bg-[var(--surface-solid)] text-[var(--text)] hover:bg-[var(--surface-hover)] hover:border-[var(--border-strong)] transition-all shadow-sm group"
                   aria-label="Kembali ke Beranda">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 transition-transform duration-200 group-hover:-translate-x-1" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        @else
            <div class="text-center py-16 bg-[var(--surface-solid)] border border-[var(--border)] rounded-[14px] p-8">
                <svg class="w-16 h-16 text-[var(--text-faint)] mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h3 class="font-editorial text-xl font-semibold text-[var(--text)] mb-2">Galeri Foto Belum Tersedia</h3>
                <p class="text-[var(--text-muted)] text-sm mb-6">Foto galeri akan segera diperbarui oleh Admin Nucomu Cafe.</p>
                <a href="{{ route('home') }}?tab=galeri#gallery"
                   onclick="if (window.history.length > 1 && document.referrer && document.referrer.includes(window.location.host)) { event.preventDefault(); window.history.back(); }"
                   class="min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider border border-[var(--border)] bg-[var(--surface-solid)] text-[var(--text)] hover:bg-[var(--surface-hover)] hover:border-[var(--border-strong)] transition-all shadow-sm group"
                   aria-label="Kembali ke Beranda">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 transition-transform duration-200 group-hover:-translate-x-1" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        @endif

    </div>
</section>

<!-- Lightbox Modal for Grid -->
<div id="publicGalleryModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="pubModalTitle"
     class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-4 sm:p-6 opacity-0 pointer-events-none transition-opacity duration-300"
     onclick="closePublicModal()">
    <div class="relative max-w-4xl w-full bg-[#171717] border border-white/20 p-4 sm:p-6 shadow-2xl rounded-[14px]"
         onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 border-b border-white/10 mb-3 text-white">
            <div class="flex items-center gap-2 font-body text-xs font-editorial-num">
                <span id="pubModalIdx" class="text-neutral-300"></span>
                <span class="text-neutral-600">|</span>
                <span id="pubModalCat" class="uppercase tracking-widest text-neutral-200"></span>
            </div>
            <button type="button"
                    onclick="closePublicModal()"
                    aria-label="Tutup pratinjau"
                    class="w-11 h-11 rounded-full bg-white/10 hover:bg-white hover:text-black text-white transition-colors flex items-center justify-center text-base cursor-pointer">
                &times;
            </button>
        </div>
        <div class="max-h-[70vh] overflow-hidden flex items-center justify-center bg-black rounded-[10px]">
            <img id="pubModalImg" src="" alt="" class="max-w-full max-h-[70vh] object-contain">
        </div>
        <div class="pt-3 border-t border-zinc-800 mt-3 text-left">
            <h4 id="pubModalTitle" class="text-xl font-semibold text-white font-editorial"></h4>
            <p id="pubModalDesc" class="text-xs sm:text-[13.5px] text-zinc-400 mt-1 font-body"></p>
        </div>
    </div>
</div>

<script>
function openPublicModal(src, title, desc, cat, idx) {
    const modal = document.getElementById('publicGalleryModal');
    if (!modal) return;
    document.getElementById('pubModalImg').src = src;
    document.getElementById('pubModalTitle').textContent = title;
    document.getElementById('pubModalDesc').textContent = desc;
    document.getElementById('pubModalCat').textContent = cat;
    document.getElementById('pubModalIdx').textContent = idx;
    modal.classList.remove('opacity-0', 'pointer-events-none');
    document.body.style.overflow = 'hidden';
}

function closePublicModal() {
    const modal = document.getElementById('publicGalleryModal');
    if (!modal) return;
    modal.classList.add('opacity-0', 'pointer-events-none');
    document.body.style.overflow = '';
}
</script>
@endsection
