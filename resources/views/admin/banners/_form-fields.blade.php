@props([
    'banner' => null,
    'startTimeValue',
    'endTimeValue',
])

@php
    $isEdit = $banner !== null;
    $selectedLayout = old('layout_mode', $banner?->layout_mode ?: 'poster');
    $selectedMediaType = old('media_type', $banner?->media_type ?: 'image');
    $selectedIsActive = old('is_active', $banner ? $banner->is_active : true);
    $imageLimits = \App\Support\FileUploadHelper::getEffectiveLimit(5 * 1024 * 1024, 'foto banner');
    $videoLimits = \App\Support\FileUploadHelper::getEffectiveLimit(20 * 1024 * 1024, 'video banner');
    $existingMediaUrl = $banner?->media_url ?? '';
@endphp

@once
<style>
    .banner-option-card {
        background-color: var(--admin-bg-card);
        border-color: var(--admin-border-card);
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
    }

    .peer:checked ~ .banner-option-card {
        border-color: var(--admin-btn-primary-bg, #2F6B4F) !important;
        background-color: var(--admin-bg-active, #EEF5F0) !important;
        box-shadow: 0 0 0 1px var(--admin-btn-primary-bg, #2F6B4F), 0 8px 18px -10px rgba(47, 107, 79, 0.35);
    }

    .banner-option-check {
        opacity: 0;
        transform: scale(0.85);
        transition: opacity 0.18s ease, transform 0.18s ease;
    }

    .peer:checked ~ .banner-option-card .banner-option-check {
        opacity: 1;
        transform: scale(1);
    }

    .peer:focus-visible ~ .banner-option-card {
        outline: 2px solid var(--admin-btn-primary-bg, #2F6B4F);
        outline-offset: 2px;
    }
</style>
@endonce

{{-- Card 1: Pilihan Mode Tampilan Banner --}}
<div class="admin-card p-6 sm:p-7 space-y-5">
    <div class="flex items-center gap-2.5 pb-3.5 border-b" style="border-color: var(--admin-border-card);">
        <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs border"
             style="background-color: var(--admin-bg-active); border-color: var(--admin-border-card); color: var(--admin-text-main);">
            <i class="fa-solid fa-table-columns"></i>
        </div>
        <div>
            <h2 class="text-base font-bold" style="color: var(--admin-text-main);">Mode Tampilan Banner</h2>
            <p class="text-[13px]" style="color: var(--admin-text-sub);">Pilih bagaimana gambar dan teks promo ditampilkan di layar komputer</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
        {{-- Mode 1: Poster --}}
        <label class="cursor-pointer relative block">
            <input type="radio" name="layout_mode" value="poster"
                   {{ $selectedLayout === 'poster' ? 'checked' : '' }}
                   onchange="handleLayoutModeChange('poster')" class="peer sr-only">
            <div class="banner-option-card h-full p-4 rounded-xl border-2 flex flex-col justify-between gap-3">
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[14px] font-bold" style="color: var(--admin-text-main);">Mode Poster</span>
                        <div class="flex items-center gap-1.5">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider"
                                  style="background-color: var(--admin-bg-active); color: var(--admin-btn-primary-bg);">Default</span>
                            <span class="banner-option-check w-5 h-5 rounded-full flex items-center justify-center text-white text-[10px]"
                                  style="background-color: var(--admin-btn-primary-bg, #2F6B4F);">
                                <i class="fa-solid fa-check"></i>
                            </span>
                        </div>
                    </div>
                    <p class="text-[12.5px] leading-relaxed" style="color: var(--admin-text-sub);">
                        Gambar utuh edge-to-edge tanpa teks tambahan yang menimpa. Seluruh poster menjadi tautan link yang dapat diklik.
                    </p>
                </div>
                <div class="w-full aspect-[21/9] rounded-lg border flex items-center justify-center overflow-hidden"
                     style="background: linear-gradient(135deg, #2F6B4F 0%, #1D4332 100%); border-color: rgba(255,255,255,0.15);">
                    <span class="text-[10.5px] text-white/90 font-medium flex items-center gap-1.5">
                        <i class="fa-regular fa-image text-xs"></i> Full Poster Image
                    </span>
                </div>
            </div>
        </label>

        {{-- Mode 2: Teks di atas gambar (Overlay) --}}
        <label class="cursor-pointer relative block">
            <input type="radio" name="layout_mode" value="overlay"
                   {{ $selectedLayout === 'overlay' ? 'checked' : '' }}
                   onchange="handleLayoutModeChange('overlay')" class="peer sr-only">
            <div class="banner-option-card h-full p-4 rounded-xl border-2 flex flex-col justify-between gap-3">
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[14px] font-bold" style="color: var(--admin-text-main);">Teks di Atas Gambar</span>
                        <span class="banner-option-check w-5 h-5 rounded-full flex items-center justify-center text-white text-[10px]"
                              style="background-color: var(--admin-btn-primary-bg, #2F6B4F);">
                            <i class="fa-solid fa-check"></i>
                        </span>
                    </div>
                    <p class="text-[12.5px] leading-relaxed" style="color: var(--admin-text-sub);">
                        Gambar sebagai latar belakang penuh dengan judul, subjudul, dan tombol promo menimpa di atasnya.
                    </p>
                </div>
                <div class="w-full aspect-[21/9] rounded-lg border relative flex items-center px-3 overflow-hidden"
                     style="background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.65)), #3E342F; border-color: rgba(0,0,0,0.1);">
                    <div class="space-y-1 text-left">
                        <span class="block text-[8px] text-amber-300 font-bold uppercase tracking-wider">Promo Khusus</span>
                        <span class="block text-[11px] text-white font-bold leading-tight">Judul di Atas Banner</span>
                    </div>
                </div>
            </div>
        </label>

        {{-- Mode 3: Terbagi (Split) --}}
        <label class="cursor-pointer relative block">
            <input type="radio" name="layout_mode" value="split"
                   {{ $selectedLayout === 'split' ? 'checked' : '' }}
                   onchange="handleLayoutModeChange('split')" class="peer sr-only">
            <div class="banner-option-card h-full p-4 rounded-xl border-2 flex flex-col justify-between gap-3">
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[14px] font-bold" style="color: var(--admin-text-main);">Terbagi (Split)</span>
                        <span class="banner-option-check w-5 h-5 rounded-full flex items-center justify-center text-white text-[10px]"
                              style="background-color: var(--admin-btn-primary-bg, #2F6B4F);">
                            <i class="fa-solid fa-check"></i>
                        </span>
                    </div>
                    <p class="text-[12.5px] leading-relaxed" style="color: var(--admin-text-sub);">
                        Kolom teks dan tombol di sisi kiri, kartu foto/video di sisi kanan (tampilan promo asli).
                    </p>
                </div>
                <div class="w-full aspect-[21/9] rounded-lg border grid grid-cols-2 gap-1.5 p-2 items-center"
                     style="background-color: var(--admin-bg-active); border-color: var(--admin-border-card);">
                    <div class="space-y-0.5">
                        <span class="block h-1.5 w-10 rounded" style="background-color: var(--admin-text-sub); opacity: 0.5;"></span>
                        <span class="block h-2.5 w-14 rounded" style="background-color: var(--admin-text-main);"></span>
                        <span class="block h-1.5 w-8 rounded" style="background-color: var(--admin-btn-primary-bg);"></span>
                    </div>
                    <div class="h-full rounded border flex items-center justify-center text-[8px] text-white"
                         style="background-color: #3E342F; border-color: var(--admin-border-card);">
                        Kartu Foto
                    </div>
                </div>
            </div>
        </label>
    </div>
</div>

{{-- Card 2: Informasi Utama Banner --}}
<div class="admin-card p-6 sm:p-7 space-y-5">
    <div class="flex items-center justify-between gap-2.5 pb-3.5 border-b" style="border-color: var(--admin-border-card);">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs border"
                 style="background-color: var(--admin-bg-active); border-color: var(--admin-border-card); color: var(--admin-text-main);">
                <i class="fa-solid fa-pen-nib"></i>
            </div>
            <div>
                <h2 class="text-base font-bold" style="color: var(--admin-text-main);">Informasi Banner</h2>
                <p class="text-[13px]" style="color: var(--admin-text-sub);">Teks judul, label promo, dan penjelasan isi banner</p>
            </div>
        </div>
        <span id="posterModeInfoBadge"
              class="{{ $selectedLayout === 'poster' ? '' : 'hidden' }} px-2.5 py-1 rounded-full text-[11px] font-medium border"
              style="background-color: var(--admin-bg-active); border-color: var(--admin-border-card); color: var(--admin-text-sub);">
            Mode Poster: hanya Judul &amp; Link yang dipakai
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="sm:col-span-2">
            <label for="title" class="block text-[14px] font-semibold mb-1.5" style="color: var(--admin-text-main);">
                Judul Banner <span style="color: var(--admin-status-danger-text); font-weight: bold;">* (Wajib)</span>
            </label>
            <input type="text" name="title" id="title" value="{{ old('title', $banner?->title ?? '') }}" required
                   oninput="updateLivePreview()"
                   placeholder="Contoh: Weekend Coffee Fest - Buy 1 Get 1 Tiramisu"
                   class="w-full rounded-xl px-4 py-2.5 text-[14.5px] font-medium border focus:outline-none transition min-h-[44px]"
                   style="background-color: var(--admin-bg-page); border-color: var(--admin-border-card); color: var(--admin-text-main);">
            <span class="text-[12.5px] mt-1.5 block" style="color: var(--admin-text-sub);">
                Nama banner untuk identifikasi di panel admin dan judul promosi di layar.
            </span>
        </div>

        <div id="subtitleFieldGroup">
            <label for="subtitle" class="block text-[14px] font-semibold mb-1.5" style="color: var(--admin-text-main);">
                Label Kecil / Subjudul <span class="text-[12px] font-normal" style="color: var(--admin-text-sub);">(Mode Overlay &amp; Terbagi)</span>
            </label>
            <input type="text" name="subtitle" id="subtitle" value="{{ old('subtitle', $banner?->subtitle ?? '') }}"
                   oninput="updateLivePreview()"
                   placeholder="Contoh: Promo Spesial, Event Musik, Menu Baru"
                   class="w-full rounded-xl px-4 py-2.5 text-[14.5px] border focus:outline-none transition min-h-[44px]"
                   style="background-color: var(--admin-bg-page); border-color: var(--admin-border-card); color: var(--admin-text-main);">
            <span class="text-[12.5px] mt-1.5 block" style="color: var(--admin-text-sub);">Teks kecil yang tampil di atas judul.</span>
        </div>

        <div>
            <label for="sort_order" class="block text-[14px] font-semibold mb-1.5" style="color: var(--admin-text-main);">
                Urutan Tampil
            </label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $banner?->sort_order ?? 0) }}" min="0"
                   class="w-full rounded-xl px-4 py-2.5 text-[14.5px] border focus:outline-none transition min-h-[44px]"
                   style="background-color: var(--admin-bg-page); border-color: var(--admin-border-card); color: var(--admin-text-main);">
            <span class="text-[12.5px] mt-1.5 block" style="color: var(--admin-text-sub);">Angka lebih kecil tampil lebih awal (0, 1, 2, ...).</span>
        </div>

        <div class="sm:col-span-2" id="descriptionFieldGroup">
            <label for="description" class="block text-[14px] font-semibold mb-1.5" style="color: var(--admin-text-main);">
                Keterangan Tambahan <span class="text-[12px] font-normal" style="color: var(--admin-text-sub);">(Mode Overlay &amp; Terbagi)</span>
            </label>
            <textarea name="description" id="description" rows="3"
                      oninput="updateLivePreview()"
                      placeholder="Tuliskan keterangan detail promo, ketentuan penukaran voucher, atau info event..."
                      class="w-full rounded-xl px-4 py-2.5 text-[14.5px] border focus:outline-none transition resize-none"
                      style="background-color: var(--admin-bg-page); border-color: var(--admin-border-card); color: var(--admin-text-main);">{{ old('description', $banner?->description ?? '') }}</textarea>
            <span class="text-[12.5px] mt-1.5 block" style="color: var(--admin-text-sub);">Penjelasan singkat yang muncul di bawah judul banner.</span>
        </div>
    </div>
</div>

{{-- Card 3: Upload Media & Pratinjau Komputer Live --}}
<div class="admin-card p-6 sm:p-7 space-y-5">
    <div class="flex items-center gap-2.5 pb-3.5 border-b" style="border-color: var(--admin-border-card);">
        <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs border"
             style="background-color: var(--admin-bg-active); border-color: var(--admin-border-card); color: var(--admin-text-main);">
            <i class="fa-solid fa-photo-film"></i>
        </div>
        <div>
            <h2 class="text-base font-bold" style="color: var(--admin-text-main);">
                {{ $isEdit ? 'Media Banner (Foto atau Video)' : 'Upload Foto atau Video Komputer' }}
            </h2>
            <p class="text-[13px]" style="color: var(--admin-text-sub);">File media banner untuk layar komputer</p>
        </div>
    </div>

    {{-- Media Type Selector --}}
    <div>
        <label class="block text-[14px] font-semibold mb-2" style="color: var(--admin-text-main);">
            Pilih Tipe Media <span style="color: var(--admin-status-danger-text); font-weight: bold;">* (Wajib)</span>
        </label>
        <div class="grid grid-cols-2 gap-3 max-w-md">
            <label class="cursor-pointer block">
                <input type="radio" name="media_type" value="image" {{ $selectedMediaType === 'image' ? 'checked' : '' }} onchange="toggleMediaTypeUI('image')" class="peer sr-only">
                <div class="banner-option-card min-h-[44px] p-3 rounded-xl border-2 text-center font-semibold text-[14px] flex items-center justify-center gap-2"
                     style="color: var(--admin-text-main);">
                    <i class="fa-regular fa-image text-sm"></i>
                    <span>Foto / Gambar</span>
                </div>
            </label>
            <label class="cursor-pointer block">
                <input type="radio" name="media_type" value="video" {{ $selectedMediaType === 'video' ? 'checked' : '' }} onchange="toggleMediaTypeUI('video')" class="peer sr-only">
                <div class="banner-option-card min-h-[44px] p-3 rounded-xl border-2 text-center font-semibold text-[14px] flex items-center justify-center gap-2"
                     style="color: var(--admin-text-main);">
                    <i class="fa-solid fa-video text-sm"></i>
                    <span>Video Pendek</span>
                </div>
            </label>
        </div>
    </div>

    {{-- Panduan Ukuran Khusus Komputer --}}
    <div class="p-4 rounded-xl border text-[13.5px] space-y-1.5 transition-all" id="mediaGuideBox"
         style="background-color: var(--admin-bg-active); border-color: var(--admin-border-card);">
        <div class="font-semibold flex items-center gap-2" style="color: var(--admin-text-main);">
            <i class="fa-solid fa-circle-info" style="color: var(--admin-btn-primary-bg);"></i>
            <span id="guideTitle">Panduan Ukuran Foto Komputer</span>
        </div>
        <p class="leading-relaxed text-[13px]" id="guideDesc" style="color: var(--admin-text-sub);">
            Rasio landscape disarankan <strong>1920 &times; 800 px</strong> atau <strong>1920 &times; 1080 px</strong>, minimal lebar <strong>1600 px</strong>. Format: JPG, PNG, atau WebP. Ukuran file maksimal <strong id="guideLimitBadge">{{ $imageLimits['formatted'] ?? $imageLimits['limit_formatted'] ?? '5 MB' }}</strong>.
        </p>
        <div id="guideServerNote" class="{{ !empty($imageLimits['is_throttled'] ?? $imageLimits['is_limited_by_server']) ? '' : 'hidden' }} pt-1 text-[12px] font-medium text-amber-800 flex items-center gap-1.5">
            <i class="fa-solid fa-triangle-exclamation text-amber-600"></i>
            <span>Batas unggah server PHP saat ini ({{ $imageLimits['server_limit_formatted'] ?? '2 MB' }}) lebih kecil dari batas aplikasi banner (5 MB).</span>
        </div>
    </div>

    {{-- Dropzone Upload --}}
    <div>
        <label for="media_file" class="block text-[14px] font-semibold mb-2" style="color: var(--admin-text-main);">
            {{ $isEdit ? 'Ganti File Foto atau Video (Opsional)' : 'Pilih File Foto atau Video' }}
            @if(! $isEdit)
                <span style="color: var(--admin-status-danger-text); font-weight: bold;">* (Wajib)</span>
            @endif
        </label>

        <div class="relative border-2 border-dashed rounded-2xl p-5 sm:p-6 text-center cursor-pointer transition group"
             style="background-color: var(--admin-bg-page); border-color: var(--admin-border-card);"
             onclick="document.getElementById('media_file').click()">
            <input type="file" name="media_file" id="media_file" class="sr-only" {{ $isEdit ? '' : 'required' }}
                   data-max-bytes="{{ $imageLimits['effective_bytes'] ?? $imageLimits['limit_bytes'] ?? 5242880 }}"
                   data-allowed-ext="jpg,jpeg,png,webp"
                   data-feedback-target="#bannerFileFeedback"
                   onchange="handleMediaPreview(event)">

            <div id="dropzonePrompt" class="space-y-1.5">
                <div class="w-11 h-11 rounded-xl border flex items-center justify-center mx-auto transition group-hover:scale-105"
                     style="background-color: var(--admin-bg-card); border-color: var(--admin-border-card); color: var(--admin-text-sub);">
                    <i class="fa-solid fa-cloud-arrow-up text-base"></i>
                </div>
                <div class="text-[14px] font-semibold" style="color: var(--admin-text-main);">
                    {{ $isEdit ? 'Klik atau Seret Berkas Baru ke Sini untuk Mengganti' : 'Klik atau Seret Berkas ke Sini' }}
                </div>
                <p class="text-[12.5px]" id="fileRequirementLabel" style="color: var(--admin-text-sub);">
                    Landscape min. 1600 px (Maks {{ $imageLimits['formatted'] ?? $imageLimits['limit_formatted'] ?? '5 MB' }}) atau Video MP4 (Maks {{ $videoLimits['formatted'] ?? $videoLimits['limit_formatted'] ?? '20 MB' }})
                </p>
                @if($isEdit)
                    <p class="text-[12px]" style="color: var(--admin-text-muted);">
                        Media saat ini: <strong class="font-medium">{{ $banner->media_path }}</strong> (biarkan kosong jika tidak ingin mengganti)
                    </p>
                @endif
            </div>
        </div>

        <div id="bannerFileFeedback" class="mt-2 text-left"></div>
    </div>

    {{-- Live Interactive Preview Box (Always Available Across All 3 Modes) --}}
    <div id="previewContainer" class="relative rounded-2xl overflow-hidden border shadow-sm"
         style="border-color: var(--admin-border-card); background-color: #111;">

        <div class="px-3.5 py-2 border-b flex items-center justify-between text-[11.5px] text-white/85"
             style="background-color: #1f2421; border-color: rgba(255,255,255,0.1);">
            <span class="font-medium flex items-center gap-1.5">
                <i class="fa-solid fa-desktop text-xs" style="color: var(--admin-btn-primary-bg);"></i>
                <span>Pratinjau: Tampilan Komputer</span>
            </span>
            <div class="flex items-center gap-2">
                <span class="text-white/70 text-[11px]" id="previewModeLabel">Mode Poster</span>
                <button type="button" id="btnResetSelectedMedia" onclick="clearMediaPreview()"
                        class="hidden px-2 py-0.5 rounded bg-white/10 hover:bg-rose-600/80 text-white text-[10.5px] transition">
                    Reset File Baru
                </button>
            </div>
        </div>

        {{-- Mode 1 & 2 Canvas (Poster / Overlay) --}}
        <div id="previewCanvasPosterOverlay" class="relative w-full aspect-[21/9] flex items-center justify-center overflow-hidden bg-zinc-900">
            <div id="previewEmptyState" class="{{ $isEdit ? 'hidden' : '' }} flex flex-col items-center justify-center gap-1.5 text-zinc-400 text-xs px-4 text-center">
                <i class="fa-regular fa-image text-2xl text-zinc-500"></i>
                <span>Pilih foto atau video di atas untuk melihat pratinjau penuh</span>
            </div>
            <img id="imgPreview"
                 src="{{ ($isEdit && $banner->media_type !== 'video') ? $existingMediaUrl : '' }}"
                 alt="Preview"
                 class="w-full h-full object-cover {{ ($isEdit && $banner->media_type !== 'video') ? '' : 'hidden' }}">
            <video id="videoPreview"
                   src="{{ ($isEdit && $banner->media_type === 'video') ? $existingMediaUrl : '' }}"
                   muted loop playsinline controls
                   class="w-full h-full object-cover {{ ($isEdit && $banner->media_type === 'video') ? '' : 'hidden' }}"></video>

            {{-- Overlay Text Mockup --}}
            <div id="overlayMockup" class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-transparent p-6 sm:p-8 text-left flex flex-col justify-center hidden pointer-events-none">
                <span id="mockSubtitle" class="text-[12px] font-semibold text-amber-300 uppercase tracking-wider mb-1">Subjudul Promo</span>
                <h3 id="mockTitle" class="text-lg sm:text-2xl font-bold text-white leading-tight max-w-md drop-shadow">Judul Banner</h3>
                <p id="mockDesc" class="text-[11px] sm:text-xs text-stone-200 mt-1.5 max-w-sm line-clamp-2">Keterangan promo akan tampil di sini...</p>
                <div class="mt-3.5 flex items-center gap-2">
                    <span id="mockBtnText" class="inline-block px-3.5 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-zinc-900 bg-[#F5F2EE]">PESAN SEKARANG</span>
                    <span class="inline-block px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-white border border-white/40 bg-black/40">DAFTAR MENU</span>
                </div>
            </div>
        </div>

        {{-- Mode 3 Canvas (Split) --}}
        <div id="previewCanvasSplit" class="hidden w-full p-5 sm:p-6 bg-[#F9F9F9] text-zinc-900">
            <div class="grid grid-cols-12 gap-5 items-center">
                <div class="col-span-7 space-y-2 text-left">
                    <span id="splitMockSubtitle" class="block text-xs font-medium text-zinc-500">Subjudul Promo</span>
                    <h3 id="splitMockTitle" class="text-xl font-bold leading-tight text-zinc-900">Judul Banner</h3>
                    <p id="splitMockDesc" class="text-xs text-zinc-600 line-clamp-2">Keterangan promo akan tampil di sini...</p>
                    <div class="pt-1 flex items-center gap-2">
                        <span id="splitMockBtnText" class="inline-block px-3.5 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-zinc-900 text-white">PESAN SEKARANG</span>
                        <span class="inline-block px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider border border-zinc-300 text-zinc-800">DAFTAR MENU</span>
                    </div>
                </div>
                <div class="col-span-5">
                    <div class="w-full aspect-[16/10] rounded-2xl overflow-hidden bg-zinc-200 border border-zinc-300/70 flex items-center justify-center">
                        <span id="splitPreviewEmpty" class="{{ $isEdit ? 'hidden' : '' }} text-[11px] text-zinc-500">Media Banner</span>
                        <img id="splitImgPreview"
                             src="{{ ($isEdit && $banner->media_type !== 'video') ? $existingMediaUrl : '' }}"
                             alt="Split Preview"
                             class="w-full h-full object-cover {{ ($isEdit && $banner->media_type !== 'video') ? '' : 'hidden' }}">
                        <video id="splitVideoPreview"
                               src="{{ ($isEdit && $banner->media_type === 'video') ? $existingMediaUrl : '' }}"
                               muted loop playsinline
                               class="w-full h-full object-cover {{ ($isEdit && $banner->media_type === 'video') ? '' : 'hidden' }}"></video>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Card 4: Jadwal Tayang Otomatis & Tautan --}}
<div class="admin-card p-6 sm:p-7 space-y-5">
    <div class="flex items-center gap-2.5 pb-3.5 border-b" style="border-color: var(--admin-border-card);">
        <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs border"
             style="background-color: var(--admin-bg-active); border-color: var(--admin-border-card); color: var(--admin-text-main);">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <div>
            <h2 class="text-base font-bold" style="color: var(--admin-text-main);">Jadwal Tayang Otomatis (WIB)</h2>
            <p class="text-[13px]" style="color: var(--admin-text-sub);">Banner hanya akan tampil di komputer selama rentang tanggal dan jam WIB ini</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="start_time" class="block text-[14px] font-semibold mb-1.5" style="color: var(--admin-text-main);">
                Mulai Ditampilkan Pada <span style="color: var(--admin-status-danger-text); font-weight: bold;">* (Wajib)</span>
            </label>
            <input type="datetime-local" name="start_time" id="start_time" required
                   value="{{ old('start_time', $startTimeValue) }}"
                   class="w-full rounded-xl px-4 py-2.5 text-[14px] border focus:outline-none transition min-h-[44px]"
                   style="background-color: var(--admin-bg-page); border-color: var(--admin-border-card); color: var(--admin-text-main);">
            <span class="text-[12.5px] mt-1.5 block" style="color: var(--admin-text-sub);">Banner otomatis muncul di komputer tepat pada jam ini (WIB).</span>
        </div>

        <div>
            <label for="end_time" class="block text-[14px] font-semibold mb-1.5" style="color: var(--admin-text-main);">
                Berhenti Ditampilkan Pada <span style="color: var(--admin-status-danger-text); font-weight: bold;">* (Wajib)</span>
            </label>
            <input type="datetime-local" name="end_time" id="end_time" required
                   value="{{ old('end_time', $endTimeValue) }}"
                   class="w-full rounded-xl px-4 py-2.5 text-[14px] border focus:outline-none transition min-h-[44px]"
                   style="background-color: var(--admin-bg-page); border-color: var(--admin-border-card); color: var(--admin-text-main);">
            <span class="text-[12.5px] mt-1.5 block" style="color: var(--admin-text-sub);">Setelah jam ini lewat, banner otomatis berhenti tampil.</span>
        </div>

        <div>
            <label for="button_link" class="block text-[14px] font-semibold mb-1.5" style="color: var(--admin-text-main);">
                Link Tujuan Poster / Tombol (Opsional)
            </label>
            <input type="text" name="button_link" id="button_link"
                   value="{{ old('button_link', $banner?->button_link ?? '#menu') }}"
                   placeholder="Contoh: #menu, #layanan, #contact, atau /pesan"
                   class="w-full rounded-xl px-4 py-2.5 text-[14.5px] border focus:outline-none transition min-h-[44px]"
                   style="background-color: var(--admin-bg-page); border-color: var(--admin-border-card); color: var(--admin-text-main);">
            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                @foreach([
                    '#menu' => 'Bagian Menu',
                    '#layanan' => 'Layanan & Reservasi',
                    '#contact' => 'Alamat & Kontak',
                    '/menu' => 'Katalog Menu',
                    '/pesan' => 'Pesan Online',
                ] as $presetLink => $presetLabel)
                    <button type="button"
                            onclick="document.getElementById('button_link').value='{{ $presetLink }}'"
                            class="px-2.5 py-1 rounded-lg border text-[11px] font-medium transition hover:opacity-80 cursor-pointer"
                            style="background-color: var(--admin-bg-page); border-color: var(--admin-border-card); color: var(--admin-text-sub);">
                        {{ $presetLabel }}
                    </button>
                @endforeach
            </div>
        </div>

        <div id="buttonTextFieldGroup">
            <label for="button_text" class="block text-[14px] font-semibold mb-1.5" style="color: var(--admin-text-main);">
                Tulisan Tombol Aksi <span class="text-[12px] font-normal" style="color: var(--admin-text-sub);">(Mode Overlay &amp; Terbagi)</span>
            </label>
            <input type="text" name="button_text" id="button_text"
                   value="{{ old('button_text', $banner?->button_text ?? 'Pesan Sekarang') }}"
                   oninput="updateLivePreview()"
                   placeholder="Contoh: Pesan Sekarang, Cek Promo, Reservasi Meja"
                   class="w-full rounded-xl px-4 py-2.5 text-[14.5px] border focus:outline-none transition min-h-[44px]"
                   style="background-color: var(--admin-bg-page); border-color: var(--admin-border-card); color: var(--admin-text-main);">
            <span class="text-[12.5px] mt-1.5 block" style="color: var(--admin-text-sub);">Teks tombol yang tampil di banner.</span>
        </div>

        <div class="sm:col-span-2 pt-2">
            <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ $selectedIsActive ? 'checked' : '' }}
                       class="rounded border text-[#2F6B4F] focus:ring-0 w-4 h-4"
                       style="border-color: var(--admin-border-card);">
                <div>
                    <span class="text-[14.5px] font-semibold block" style="color: var(--admin-text-main);">
                        {{ $isEdit ? 'Aktifkan banner ini di website' : 'Aktifkan banner ini saat jadwal tiba' }}
                    </span>
                    <span class="text-[12.5px]" style="color: var(--admin-text-sub);">Jika tidak dicentang, banner disimpan sebagai draf tanpa tayang.</span>
                </div>
            </label>
        </div>
    </div>
</div>

{{-- Submit Buttons --}}
<div class="flex items-center justify-end gap-3 pt-2">
    <a href="{{ route('admin.banners.index') }}"
       class="min-h-[44px] px-5 py-2.5 rounded-xl border text-[14px] font-medium transition btn-press flex items-center"
       style="border-color: var(--admin-border-card); color: var(--admin-text-sub);">
        Batal
    </a>
    <button type="submit"
            class="admin-btn-primary min-h-[44px] px-6 py-2.5 rounded-xl text-[14px] font-semibold transition shadow-xs btn-press flex items-center gap-2">
        <i class="fa-solid {{ $isEdit ? 'fa-floppy-disk' : 'fa-paper-plane' }} text-xs"></i>
        <span>{{ $isEdit ? 'Simpan Perubahan Banner' : 'Simpan & Terbitkan Banner' }}</span>
    </button>
</div>

@php
    $bannerFormConfigPayload = [
        'selectedLayout' => $selectedLayout,
        'existingMediaUrl' => $existingMediaUrl,
        'initialMediaType' => $banner?->media_type ?? 'image',
        'isEditMode' => $isEdit,
        'limits' => [
            'image' => $imageLimits,
            'video' => $videoLimits,
        ],
    ];
@endphp
<div id="bannerFormConfig"
     class="hidden"
     data-config="{{ json_encode($bannerFormConfigPayload) }}"></div>

<script>
    const bannerFormConfigEl = document.getElementById('bannerFormConfig');
    const bannerFormConfig = bannerFormConfigEl ? JSON.parse(bannerFormConfigEl.dataset.config || '{}') : {};
    let currentLayoutMode = bannerFormConfig.selectedLayout || 'overlay';
    const bannerInitialMediaUrl = bannerFormConfig.existingMediaUrl || '';
    const bannerInitialMediaType = bannerFormConfig.initialMediaType || 'image';
    const bannerIsEditMode = Boolean(bannerFormConfig.isEditMode);
    const bannerLimits = bannerFormConfig.limits || { image: {}, video: {} };

    function handleLayoutModeChange(mode) {
        currentLayoutMode = mode;
        updateLayoutUI(mode);
        updateLivePreview();
    }

    function updateLayoutUI(mode) {
        const modeLabelEl = document.getElementById('previewModeLabel');
        const overlayMockup = document.getElementById('overlayMockup');
        const posterOverlayCanvas = document.getElementById('previewCanvasPosterOverlay');
        const splitCanvas = document.getElementById('previewCanvasSplit');
        const posterBadge = document.getElementById('posterModeInfoBadge');

        if (posterBadge) {
            posterBadge.classList.toggle('hidden', mode !== 'poster');
        }

        if (mode === 'split') {
            if (modeLabelEl) modeLabelEl.textContent = 'Mode Terbagi (Split)';
            if (posterOverlayCanvas) posterOverlayCanvas.classList.add('hidden');
            if (splitCanvas) splitCanvas.classList.remove('hidden');
        } else {
            if (splitCanvas) splitCanvas.classList.add('hidden');
            if (posterOverlayCanvas) posterOverlayCanvas.classList.remove('hidden');

            if (mode === 'overlay') {
                if (modeLabelEl) modeLabelEl.textContent = 'Mode Teks di Atas Gambar';
                if (overlayMockup) overlayMockup.classList.remove('hidden');
            } else {
                if (modeLabelEl) modeLabelEl.textContent = 'Mode Poster (Full-width)';
                if (overlayMockup) overlayMockup.classList.add('hidden');
            }
        }
    }

    function updateLivePreview() {
        const titleVal = document.getElementById('title')?.value.trim() || 'Judul Banner';
        const subVal = document.getElementById('subtitle')?.value.trim() || 'Subjudul Promo';
        const descVal = document.getElementById('description')?.value.trim() || 'Keterangan promo akan tampil di sini...';
        const btnVal = document.getElementById('button_text')?.value.trim() || 'PESAN SEKARANG';

        const pairs = [
            ['mockTitle', titleVal],
            ['mockSubtitle', subVal],
            ['mockDesc', descVal],
            ['mockBtnText', btnVal.toUpperCase()],
            ['splitMockTitle', titleVal],
            ['splitMockSubtitle', subVal],
            ['splitMockDesc', descVal],
            ['splitMockBtnText', btnVal.toUpperCase()],
        ];
        pairs.forEach(function(item) {
            const el = document.getElementById(item[0]);
            if (el) el.textContent = item[1];
        });
    }

    function toggleMediaTypeUI(type) {
        const fileInput = document.getElementById('media_file');
        const guideTitle = document.getElementById('guideTitle');
        const guideDesc = document.getElementById('guideDesc');
        const reqLabel = document.getElementById('fileRequirementLabel');
        const serverNote = document.getElementById('guideServerNote');

        const activeLimit = bannerLimits[type] || bannerLimits.image;

        if (fileInput) {
            fileInput.dataset.maxBytes = activeLimit.effective_bytes;
        }

        if (type === 'video') {
            if (fileInput) {
                fileInput.accept = 'video/mp4,video/webm,video/quicktime';
                fileInput.dataset.allowedExt = 'mp4,webm,mov';
            }
            if (guideTitle) guideTitle.textContent = 'Panduan Video Komputer';
            if (guideDesc) guideDesc.innerHTML = 'Format <strong>MP4 (H.264)</strong>, WebM, atau MOV, rasio 16:9, durasi 10&ndash;30 detik, maksimal <strong>' + activeLimit.formatted + '</strong>. Video berputar otomatis tanpa suara di komputer.';
            if (reqLabel) reqLabel.textContent = 'Format MP4, WebM (Maksimal ' + activeLimit.formatted + ')';
            if (serverNote) {
                if (activeLimit.is_throttled) {
                    serverNote.classList.remove('hidden');
                    serverNote.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-amber-600"></i><span>Batas unggah server PHP saat ini (' + activeLimit.server_limit_formatted + ') lebih kecil dari batas aplikasi video (20 MB).</span>';
                } else {
                    serverNote.classList.add('hidden');
                }
            }
        } else {
            if (fileInput) {
                fileInput.accept = 'image/jpeg,image/png,image/webp,image/gif';
                fileInput.dataset.allowedExt = 'jpg,jpeg,png,webp,gif';
            }
            if (guideTitle) guideTitle.textContent = 'Panduan Ukuran Foto Komputer';
            if (guideDesc) guideDesc.innerHTML = 'Rasio landscape disarankan <strong>1920 &times; 800 px</strong> atau <strong>1920 &times; 1080 px</strong>, minimal lebar <strong>1600 px</strong>. Format: JPG, PNG, atau WebP. Maksimal <strong>' + activeLimit.formatted + '</strong>.';
            if (reqLabel) reqLabel.textContent = 'Landscape min. 1600 px, Maks ' + activeLimit.formatted;
            if (serverNote) {
                if (activeLimit.is_throttled) {
                    serverNote.classList.remove('hidden');
                    serverNote.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-amber-600"></i><span>Batas unggah server PHP saat ini (' + activeLimit.server_limit_formatted + ') lebih kecil dari batas aplikasi banner (5 MB).</span>';
                } else {
                    serverNote.classList.add('hidden');
                }
            }
        }
    }

    function applyPreviewMedia(src, isVideo) {
        const emptyEl = document.getElementById('previewEmptyState');
        const splitEmptyEl = document.getElementById('splitPreviewEmpty');
        const imgPreview = document.getElementById('imgPreview');
        const videoPreview = document.getElementById('videoPreview');
        const splitImgPreview = document.getElementById('splitImgPreview');
        const splitVideoPreview = document.getElementById('splitVideoPreview');

        if (!src) {
            if (emptyEl) emptyEl.classList.remove('hidden');
            if (splitEmptyEl) splitEmptyEl.classList.remove('hidden');
            [imgPreview, videoPreview, splitImgPreview, splitVideoPreview].forEach(function(el) {
                if (el) {
                    el.classList.add('hidden');
                    el.removeAttribute('src');
                }
            });
            return;
        }

        if (emptyEl) emptyEl.classList.add('hidden');
        if (splitEmptyEl) splitEmptyEl.classList.add('hidden');

        if (isVideo) {
            if (imgPreview) imgPreview.classList.add('hidden');
            if (splitImgPreview) splitImgPreview.classList.add('hidden');
            if (videoPreview) {
                videoPreview.src = src;
                videoPreview.classList.remove('hidden');
            }
            if (splitVideoPreview) {
                splitVideoPreview.src = src;
                splitVideoPreview.classList.remove('hidden');
            }
        } else {
            if (videoPreview) videoPreview.classList.add('hidden');
            if (splitVideoPreview) splitVideoPreview.classList.add('hidden');
            if (imgPreview) {
                imgPreview.src = src;
                imgPreview.classList.remove('hidden');
            }
            if (splitImgPreview) {
                splitImgPreview.src = src;
                splitImgPreview.classList.remove('hidden');
            }
        }
    }

    function validateClientImageDimensions(objectUrl) {
        const feedbackEl = document.getElementById('bannerFileFeedback');
        if (!feedbackEl) return;

        const probe = new Image();
        probe.onload = function() {
            const w = probe.naturalWidth || 0;
            const h = probe.naturalHeight || 0;
            if (w > 0 && (w < 1600 || w < h)) {
                const reason = w < h
                    ? `Foto berorientasi tegak (${w}×${h} px). Banner komputer wajib berbentuk landscape (melebar) minimal lebar 1600 px.`
                    : `Lebar foto hanya ${w} px (${w}×${h} px). Minimal lebar foto banner adalah 1600 px.`;
                feedbackEl.innerHTML = `<div class="p-3 rounded-xl border text-[12.5px] font-medium flex items-start gap-2 bg-rose-50 border-rose-200 text-rose-800"><i class="fa-solid fa-triangle-exclamation mt-0.5"></i><span>${reason}</span></div>`;
            } else if (w >= 1600) {
                feedbackEl.innerHTML = `<div class="p-3 rounded-xl border text-[12.5px] font-medium flex items-center gap-2 bg-emerald-50 border-emerald-200 text-emerald-800"><i class="fa-solid fa-circle-check"></i><span>Ukuran gambar memenuhi syarat (${w}&times;${h} px).</span></div>`;
            }
        };
        probe.src = objectUrl;
    }

    function handleMediaPreview(event) {
        const file = event.target.files[0];
        if (!file) return;

        const isVideo = file.type.startsWith('video/');
        const objectUrl = URL.createObjectURL(file);

        applyPreviewMedia(objectUrl, isVideo);

        const resetBtn = document.getElementById('btnResetSelectedMedia');
        if (resetBtn) resetBtn.classList.remove('hidden');

        if (isVideo) {
            const videoRadio = document.querySelector('input[name="media_type"][value="video"]');
            if (videoRadio) {
                videoRadio.checked = true;
                toggleMediaTypeUI('video');
            }
        } else {
            const imgRadio = document.querySelector('input[name="media_type"][value="image"]');
            if (imgRadio) {
                imgRadio.checked = true;
                toggleMediaTypeUI('image');
            }
            validateClientImageDimensions(objectUrl);
        }

        updateLayoutUI(currentLayoutMode);
        updateLivePreview();
    }

    function clearMediaPreview() {
        const fileInput = document.getElementById('media_file');
        const resetBtn = document.getElementById('btnResetSelectedMedia');
        const feedbackEl = document.getElementById('bannerFileFeedback');

        if (fileInput) fileInput.value = '';
        if (resetBtn) resetBtn.classList.add('hidden');
        if (feedbackEl) feedbackEl.innerHTML = '';

        if (bannerIsEditMode && bannerInitialMediaUrl) {
            applyPreviewMedia(bannerInitialMediaUrl, bannerInitialMediaType === 'video');
        } else {
            applyPreviewMedia('', false);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const initialType = document.querySelector('input[name="media_type"]:checked')?.value || 'image';
        toggleMediaTypeUI(initialType);
        updateLayoutUI(currentLayoutMode);
        updateLivePreview();
    });
</script>
