@extends('layouts.admin')
@section('title', 'Tentang Cafe — Nucomu Cafe')

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        .about-card-error {
            border-color: #F43F5E !important;
        }
        .about-input-error {
            border-color: #FB7185 !important;
        }
    </style>
@endpush

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    {{-- 1. Header Halaman Standar (x-page-header dengan Judul Tenang & Tombol ? Petunjuk) --}}
    <x-page-header title="Tentang Cafe">
        <x-slot name="actions">
            <button type="button"
                    class="admin-help-link btn-press"
                    id="about-help-trigger"
                    aria-expanded="false"
                    aria-controls="about-help-panel-content"
                    onclick="toggleHelpPanel('about-help-panel')">
                <i class="fa-regular fa-circle-question text-[13px]" aria-hidden="true"></i>
                <span class="toggle-label" data-open="? Petunjuk" data-close="Tutup petunjuk">? Petunjuk</span>
                <i class="fa-solid fa-chevron-down text-[10px] toggle-chevron" aria-hidden="true"></i>
            </button>
        </x-slot>

        {{-- Panel Petunjuk Penggunaan (x-help-panel) --}}
        <x-slot name="help">
            <x-help-panel id="about-help-panel" :trigger="false">
                <div class="space-y-4">
                    {{-- Judul Panel Petunjuk --}}
                    <div>
                        <h3 class="text-[15px] font-bold tracking-tight" style="color: var(--admin-text-main, #1B1F1D); font-family: var(--font-heading);">
                            Panduan Mengelola Halaman Tentang Cafe
                        </h3>
                        <p class="text-[12.5px] mt-0.5" style="color: var(--admin-text-sub, #555D58);">
                            Halaman ini mengatur 5 media visual berurutan dan cerita pengantar di bagian "Tentang Kami" pada website depan kafe.
                        </p>
                    </div>

                    {{-- 4 Langkah Singkat --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-1">
                        <div class="p-3 rounded-xl border bg-white space-y-1.5" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center"
                                  style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">1</span>
                            <div class="font-bold text-[13px]" style="color: var(--admin-text-main, #1B1F1D);">5 Slot Media Fleksibel</div>
                            <p class="text-[12px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Atur 5 kartu media (slot 1&ndash;5). Setiap slot bebas diisi Foto/Gambar maupun Video Pendek sesuai keinginan Anda.
                            </p>
                        </div>
                        <div class="p-3 rounded-xl border bg-white space-y-1.5" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center"
                                  style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">2</span>
                            <div class="font-bold text-[13px]" style="color: var(--admin-text-main, #1B1F1D);">Cerita Kafe</div>
                            <p class="text-[12px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Cukup isi judul besar dan cerita kafe. Bagian utama ini sudah memenuhi kebutuhan website Anda.
                            </p>
                        </div>
                        <div class="p-3 rounded-xl border bg-white space-y-1.5" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center"
                                  style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">+</span>
                            <div class="font-bold text-[13px]" style="color: var(--admin-text-main, #1B1F1D);">Pengaturan Tambahan</div>
                            <p class="text-[12px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Bersifat opsional. Buka bagian lipat ini hanya jika Anda ingin mengubah judul kecil, kutipan, atau tujuan tombol.
                            </p>
                        </div>
                        <div class="p-3 rounded-xl border bg-white space-y-1.5" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center"
                                  style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">3</span>
                            <div class="font-bold text-[13px]" style="color: var(--admin-text-main, #1B1F1D);">Simpan Perubahan</div>
                            <p class="text-[12px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Klik tombol hijau "Simpan perubahan" di bawah formulir untuk menerapkan konten baru ke website.
                            </p>
                        </div>
                    </div>

                    {{-- Spesifikasi & Batas Media Berdasarkan Batas Aktual Server --}}
                    <div class="p-3.5 rounded-xl border text-[12.5px] leading-relaxed space-y-2"
                         style="background-color: var(--admin-bg-sidebar-hover, #F0F4F1); border-color: var(--admin-border-card, #E6E8E4);">
                        <div class="font-semibold flex items-center gap-2" style="color: var(--admin-text-main, #1B1F1D);">
                            <i class="fa-solid fa-sliders text-xs" style="color: var(--admin-btn-primary-bg, #2F6B4F);" aria-hidden="true"></i>
                            <span>Batas Ukuran &amp; Format Media Saat Ini</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div>
                                <span class="font-semibold block" style="color: var(--admin-text-main, #1B1F1D);">Slot 1&ndash;5 (Jika Foto / Gambar):</span>
                                <span style="color: var(--admin-text-sub, #555D58);">Rasio disarankan 1:1 (persegi) &bull; Format: JPG, PNG, WebP &bull; Maksimal <strong>{{ $effectiveLimitFormatted }}</strong>.</span>
                            </div>
                            <div>
                                <span class="font-semibold block" style="color: var(--admin-text-main, #1B1F1D);">Slot 1&ndash;5 (Jika Video Pendek):</span>
                                <span style="color: var(--admin-text-sub, #555D58);">Format: MP4 atau WebM &bull; Durasi: 10&ndash;30 detik &bull; Maksimal <strong>{{ $effectiveLimitFormatted }}</strong> (otomatis berulang tanpa suara).</span>
                            </div>
                        </div>
                    </div>

                    {{-- Tips Menulis & Keterangan Bawaan --}}
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-[12px] pt-1"
                         style="color: var(--admin-text-sub, #555D58);">
                        <p class="m-0">
                            <strong>Tips Praktis:</strong> Mengubah media atau teks cerita kafe langsung tersinkronisasi ke website publik. Jika ingin mengembalikan ke media awal kafe, gunakan tombol "Kembalikan ke bawaan" per slot.
                        </p>
                        <p class="m-0 sm:text-right shrink-0">
                            <em>Jika tidak diubah, media &amp; teks bawaan Nucomu Cafe tetap tampil di website.</em>
                        </p>
                    </div>
                </div>
            </x-help-panel>
        </x-slot>
    </x-page-header>

    {{-- Alert Berhasil / Flash Notification --}}
    @if(session('success'))
        <div class="p-3.5 sm:p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-[13px] leading-relaxed anim-fade-up"
             style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); border-color: #C3DCD0; color: #164E33;">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-circle-check text-emerald-600 shrink-0 text-base" aria-hidden="true"></i>
                <div>
                    <span class="font-bold">Perubahan tersimpan.</span>
                    <span class="opacity-90 ml-1">{{ session('success') }}</span>
                </div>
            </div>
            <a href="{{ route('home') }}#about" target="_blank" rel="noopener noreferrer"
               class="font-bold underline hover:opacity-80 transition shrink-0 flex items-center gap-1.5 self-end sm:self-auto text-emerald-900">
                <span>Lihat hasilnya di website</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>
            </a>
        </div>
    @endif

    {{-- Alert Kesalahan Input / Validasi --}}
    @if($errors->any() || session('error'))
        <div class="p-4 rounded-xl border bg-rose-50 border-rose-200 text-rose-900 text-[13px] shadow-xs space-y-1.5 anim-fade-up">
            <div class="font-bold flex items-center gap-2 text-rose-800">
                <i class="fa-solid fa-circle-xmark text-rose-600" aria-hidden="true"></i>
                <span>{{ session('error') ? 'Terjadi kesalahan:' : 'Terdapat beberapa isian yang perlu diperiksa:' }}</span>
            </div>
            @if(session('error'))
                <p class="leading-relaxed pl-6 m-0 text-[12.5px] font-medium">{{ session('error') }}</p>
            @endif
            @if($errors->any())
                <ul class="list-disc list-inside space-y-0.5 pl-6 m-0 text-[12.5px]">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    {{-- Tab Switcher Khusus Layar HP / Mobile (< lg) --}}
    <div class="lg:hidden flex items-center p-1 rounded-xl border bg-white gap-1 select-none"
         style="border-color: var(--admin-border-card, #E6E8E4); background-color: var(--admin-bg-card, #FFFFFF);">
        <button type="button" 
                onclick="switchMobileViewTab('form')" 
                id="mobileTabBtnForm"
                class="flex-1 py-2 px-3 rounded-lg text-[13px] font-semibold text-center transition flex items-center justify-center gap-2"
                style="background-color: var(--admin-btn-primary-bg, #2F6B4F); color: #FFFFFF;">
            <i class="fa-solid fa-pen-to-square text-xs" aria-hidden="true"></i>
            <span>Isi Formulir</span>
        </button>
        <button type="button" 
                onclick="switchMobileViewTab('preview')" 
                id="mobileTabBtnPreview"
                class="flex-1 py-2 px-3 rounded-lg text-[13px] font-medium text-center transition flex items-center justify-center gap-2"
                style="color: var(--admin-text-sub, #555D58);">
            <i class="fa-solid fa-eye text-xs" aria-hidden="true"></i>
            <span>Contoh Tampilan</span>
        </button>
    </div>

    {{-- Main Grid: Kolom Formulir di Kiri & Contoh Tampilan di Kanan --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

        {{-- KOLOM FORMULIR (7 Kolom pada Desktop) --}}
        <div class="lg:col-span-7 space-y-6" id="aboutFormCol">
            <form action="{{ route('admin.about.update') }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  id="aboutForm" 
                  class="space-y-6">
                @csrf

                {{-- KARTU LANGKAH 1: Foto atau video --}}
                <x-form-section step="1" 
                                title="Foto atau video" 
                                description="Kelola 5 kartu media visual berurutan pada bagian Tentang Kami di website. Setiap slot bebas menggunakan Foto/Gambar maupun Video Pendek.">
                    
                    {{-- Panduan Format & Batas Ukuran Dinamis --}}
                    <div class="p-3.5 sm:p-4 rounded-xl border text-[13px] space-y-2 transition-all mb-4"
                         style="background-color: var(--admin-bg-sidebar-hover, #F0F4F1); border-color: var(--admin-border-card, #E6E8E4);">
                        <div class="font-semibold flex items-center gap-2" style="color: var(--admin-text-main, #1B1F1D);">
                            <i class="fa-solid fa-circle-info" style="color: var(--admin-btn-primary-bg, #2F6B4F);" aria-hidden="true"></i>
                            <span>Panduan Format &amp; Ukuran Media (Batas Server: {{ $effectiveLimitFormatted }})</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-[12px] leading-relaxed pt-1">
                            <div>
                                <span class="font-semibold block text-[12.5px]" style="color: var(--admin-text-main, #1B1F1D);">Jika memilih Foto / Gambar (Slot 1&ndash;5):</span>
                                <span style="color: var(--admin-text-sub, #555D58);">
                                    Format: JPG, PNG, WebP &bull; Rasio disarankan 1:1 (persegi) &bull; Maksimal <strong class="text-emerald-800">{{ $effectiveLimitFormatted }}</strong> per file.
                                </span>
                            </div>
                            <div>
                                <span class="font-semibold block text-[12.5px]" style="color: var(--admin-text-main, #1B1F1D);">Jika memilih Video Pendek (Slot 1&ndash;5):</span>
                                <span style="color: var(--admin-text-sub, #555D58);">
                                    Format: MP4 atau WebM &bull; Durasi disarankan 10&ndash;30 detik &bull; Maksimal <strong class="text-emerald-800">{{ $effectiveLimitFormatted }}</strong> (otomatis berulang tanpa suara).
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- 5 Slot Media Editor --}}
                    <div class="space-y-4" id="mediaSlotsList">
                        @foreach($mediaSlots as $item)
                            @php
                                $s = $item->slot;
                                $isCenter = ($s === 3);
                                $isVideoSlot = ($item->type === 'video');
                                $slotPositionLabel = match($s) {
                                    1 => 'Kiri Luar (Indoor Lounge)',
                                    2 => 'Kiri Tengah (Kopi Pilihan)',
                                    3 => 'Tengah Utama (Room Tour 3D)',
                                    4 => 'Kanan Tengah (Bar Espresso)',
                                    5 => 'Kanan Luar (Dessert Artisanal)',
                                    default => 'Kartu ' . $s,
                                };
                                $slotTitle = 'Slot ' . $s . ' &bull; ' . $slotPositionLabel;
                            @endphp

                            <div class="p-4 rounded-xl border bg-white space-y-3.5 transition shadow-xs hover:border-emerald-300"
                                 id="slotEditorCard_{{ $s }}"
                                 style="border-color: var(--admin-border-card, #E6E8E4); background-color: var(--admin-bg-card, #FFFFFF);">
                                
                                {{-- Baris Header Slot --}}
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b"
                                     style="border-color: var(--admin-border-card, #E6E8E4);">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center shrink-0"
                                              style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">
                                            {{ $s }}
                                        </span>
                                        <span class="font-bold text-[13.5px]" style="color: var(--admin-text-main, #1B1F1D);">
                                            {!! $slotTitle !!}
                                        </span>
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                            Sedang dipakai
                                        </span>
                                        <span id="slotStatusBadge_{{ $s }}" 
                                              class="px-2 py-0.5 rounded text-[11px] font-medium {{ $item->is_custom ? 'bg-amber-100 text-amber-900 border border-amber-200' : 'bg-zinc-100 text-zinc-700' }}">
                                            {{ $item->is_custom ? 'Kustom' : 'Bawaan' }}
                                        </span>
                                    </div>

                                    {{-- Tombol Kembalikan ke Bawaan Per Slot --}}
                                    <button type="button"
                                            data-slot="{{ $s }}"
                                            onclick="resetSlotToDefault(Number(this.dataset.slot))"
                                            id="btnResetSlot_{{ $s }}"
                                            class="text-[12px] font-medium text-emerald-800 hover:text-emerald-950 hover:underline flex items-center gap-1.5 transition cursor-pointer py-1 px-2 rounded hover:bg-emerald-50 focus:outline-none focus:ring-1 focus:ring-emerald-600"
                                            title="Kembalikan slot {{ $s }} ke media bawaan kafe">
                                        <i class="fa-solid fa-arrow-rotate-left text-[11px]" aria-hidden="true"></i>
                                        <span>Kembalikan ke bawaan</span>
                                    </button>
                                </div>

                                {{-- Baris Konten Slot: Kiri Thumbnail & Aksi, Kanan Formulir --}}
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-start">
                                    
                                    {{-- Thumbnail & Tombol Ganti File (4 Kolom) --}}
                                    <div class="sm:col-span-4 min-w-0 flex flex-col items-center sm:items-start gap-2">
                                        <div class="w-full aspect-square max-w-[130px] rounded-xl overflow-hidden border bg-neutral-950 relative shadow-inner flex items-center justify-center"
                                             style="border-color: var(--admin-border-card, #E6E8E4);">
                                            <video id="slotThumbVideo_{{ $s }}"
                                                   src="{{ $isVideoSlot ? $item->media_url : '' }}"
                                                   autoplay muted loop playsinline
                                                   class="w-full h-full object-cover {{ $isVideoSlot ? '' : 'hidden' }}"></video>
                                            <img id="slotThumbImg_{{ $s }}"
                                                 src="{{ $isVideoSlot ? $item->poster_url : $item->media_url }}"
                                                 alt="Slot {{ $s }}"
                                                 class="w-full h-full object-cover {{ $isVideoSlot ? 'hidden' : '' }}">

                                            <div class="absolute bottom-1 left-1 right-1 px-1.5 py-0.5 rounded bg-black/65 backdrop-blur-xs text-[9px] text-white text-center font-medium truncate pointer-events-none">
                                                <span id="slotThumbTypeText_{{ $s }}">{{ $isVideoSlot ? 'Video Pendek' : 'Foto' }}</span>
                                            </div>
                                        </div>

                                        {{-- Nama File & Tombol Ganti File --}}
                                        <div class="w-full space-y-1.5">
                                            <span id="slotFileName_{{ $s }}"
                                                  class="text-[11px] font-mono text-zinc-600 block truncate text-center sm:text-left"
                                                  title="{{ $item->file_path }}">
                                                {{ $item->file_path ? basename($item->file_path) : 'Berkas Bawaan' }}
                                            </span>

                                            <input type="file"
                                                   id="slotFile_{{ $s }}"
                                                   name="slot_{{ $s }}_file"
                                                   class="hidden"
                                                   data-skip-global-validator="true"
                                                   data-slot="{{ $s }}"
                                                   accept="{{ $isVideoSlot ? 'video/mp4,video/webm' : 'image/jpeg,image/png,image/webp' }}"
                                                   onchange="handleSlotFileSelection(Number(this.dataset.slot), this)">

                                            <button type="button"
                                                    data-slot="{{ $s }}"
                                                    onclick="triggerSlotFileInput(Number(this.dataset.slot))"
                                                    class="w-full min-h-[34px] px-3 py-1.5 rounded-lg border text-[12.5px] font-semibold transition flex items-center justify-center gap-1.5 hover:bg-neutral-50 active:scale-98 cursor-pointer"
                                                    style="background-color: var(--admin-btn-secondary-bg, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                                                <i class="fa-solid fa-cloud-arrow-up text-xs" aria-hidden="true"></i>
                                                <span>Ganti File</span>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Kolom Input Teks Alt & Badge (8 Kolom) --}}
                                    <div class="sm:col-span-8 min-w-0 space-y-3 w-full">
                                        {{-- Jenis Media Slot (Video / Foto) --}}
                                        <div class="space-y-1.5">
                                            <label class="block text-[12.5px] font-semibold" style="color: var(--admin-text-main, #1B1F1D);">
                                                Jenis Media Slot {{ $s }}{{ $isCenter ? ' (Tengah)' : '' }}
                                            </label>
                                            <div class="inline-flex p-0.5 rounded-lg border bg-white gap-1 select-none"
                                                 style="border-color: var(--admin-border-card, #E6E8E4);">
                                                <label class="cursor-pointer">
                                                    <input type="radio"
                                                           name="slot_{{ $s }}_type"
                                                           value="video"
                                                           id="slot{{ $s }}TypeVideo"
                                                           {{ $isVideoSlot ? 'checked' : '' }}
                                                           data-slot="{{ $s }}"
                                                           onchange="handleSlotTypeChange(Number(this.dataset.slot), 'video')"
                                                           class="sr-only peer">
                                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-[12px] font-medium transition cursor-pointer peer-checked:bg-[var(--admin-btn-primary-bg,#2F6B4F)] peer-checked:text-white">
                                                            <i class="fa-solid fa-video text-[10px]"></i>
                                                            <span>Video Pendek</span>
                                                        </span>
                                                    </label>
                                                <label class="cursor-pointer">
                                                    <input type="radio"
                                                           name="slot_{{ $s }}_type"
                                                           value="image"
                                                           id="slot{{ $s }}TypeImage"
                                                           {{ ! $isVideoSlot ? 'checked' : '' }}
                                                           data-slot="{{ $s }}"
                                                           onchange="handleSlotTypeChange(Number(this.dataset.slot), 'image')"
                                                           class="sr-only peer">
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-[12px] font-medium transition cursor-pointer peer-checked:bg-[var(--admin-btn-primary-bg,#2F6B4F)] peer-checked:text-white">
                                                        <i class="fa-regular fa-image text-[10px]"></i>
                                                        <span>Foto / Gambar</span>
                                                    </span>
                                                </label>
                                            </div>
                                            @if($isCenter)
                                                <input type="hidden" name="media_type" id="hidden_legacy_media_type" value="{{ $item->type }}">
                                            @endif
                                        </div>

                                        {{-- Teks Badge / Label Kartu --}}
                                        <div class="space-y-1 {{ ($isVideoSlot || $isCenter) ? '' : 'hidden' }}" id="slotBadgeGroup_{{ $s }}">
                                            <label for="slot_{{ $s }}_label" class="block text-[12.5px] font-semibold" style="color: var(--admin-text-main, #1B1F1D);">
                                                Teks Badge / Label Kartu
                                            </label>
                                            <input type="text"
                                                   id="slot_{{ $s }}_label"
                                                   name="slot_{{ $s }}_label"
                                                   value="{{ old('slot_'.$s.'_label', $item->label ?? ($isCenter ? 'ROOM TOUR 3D' : '')) }}"
                                                   maxlength="100"
                                                   placeholder="Contoh: ROOM TOUR 3D"
                                                   data-slot="{{ $s }}"
                                                   oninput="handleSlotBadgeLive(Number(this.dataset.slot), this.value)"
                                                   class="w-full px-3 py-1.5 rounded-lg border text-[13px] font-semibold transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)]"
                                                   style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                                            <p class="text-[11px] text-zinc-500 m-0">Teks label di pojok kiri bawah kartu saat menampilkan video atau kartu tengah.</p>
                                        </div>

                                        {{-- Input Alt Text Foto / Media --}}
                                        <div class="space-y-1">
                                            <label for="slot_{{ $s }}_alt" class="block text-[12.5px] font-semibold" style="color: var(--admin-text-main, #1B1F1D);">
                                                Alt Text / Deskripsi Media
                                            </label>
                                            <input type="text"
                                                   id="slot_{{ $s }}_alt"
                                                   name="slot_{{ $s }}_alt"
                                                   value="{{ old('slot_'.$s.'_alt', $item->alt_text) }}"
                                                   maxlength="255"
                                                   placeholder="Contoh: {{ $item->alt_text ?? 'Deskripsi foto atau video' }}"
                                                   data-slot="{{ $s }}"
                                                   oninput="handleSlotAltLive(Number(this.dataset.slot), this.value)"
                                                   class="w-full px-3 py-1.5 rounded-lg border text-[13px] transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)]"
                                                   style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                                            <p class="text-[11px] text-zinc-500 m-0">Membantu aksesibilitas (pembaca layar) dan optimasi SEO pencarian gambar.</p>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>

                </x-form-section>

                {{-- KARTU LANGKAH 2: Cerita cafe --}}
                <x-form-section step="2" 
                                title="Cerita cafe" 
                                description="Tuliskan judul utama dan 2 paragraf cerita mengenai suasana dan racikan kafe Anda">
                    
                    {{-- 2a. Judul besar --}}
                    <x-field for="cafe_story_headline"
                             label="Judul besar"
                             :required="true"
                             hint="Tampil paling menonjol sebagai pembuka cerita kafe. Contoh: Berawal dari Rasa, Kembali karena Rindu."
                             recommendation="Saran: 30–60 huruf"
                             :defaultValue="'Berawal dari Rasa, Kembali karena Rindu.'"
                             :counter="true"
                             :max="255">
                        <input type="text" 
                               name="cafe_story_headline" 
                               id="cafe_story_headline" 
                               value="{{ old('cafe_story_headline', $aboutData['cafe_story_headline']) }}" 
                               required
                               maxlength="255"
                               placeholder="Contoh: Berawal dari Rasa, Kembali karena Rindu."
                               oninput="liveSyncText('previewHeadline', this.value)"
                               class="w-full px-3.5 py-2 rounded-xl border text-[13.5px] font-bold transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)]"
                               style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                    </x-field>

                    {{-- 2b. Cerita cafe (paragraf 1) --}}
                    <x-field for="cafe_story_p1"
                             label="Cerita cafe (paragraf 1)"
                             :required="true"
                             hint="Paragraf pengantar filosofi rasa dan sajian kafe. Tampil tepat di bawah judul besar."
                             recommendation="Saran: 2–3 kalimat (100–250 huruf)"
                             :defaultValue="'Nucomu Cafe adalah tempat nongkrong yang nyaman di Tulungagung, Jawa Timur. Suasananya santai dan cocok untuk bersantai sendirian, ngobrol bareng teman, mengerjakan tugas, atau berkumpul bersama keluarga.'"
                             :counter="true"
                             :max="1500">
                        <textarea name="cafe_story_p1" 
                                  id="cafe_story_p1" 
                                  rows="3" 
                                  required
                                  maxlength="1500"
                                  placeholder="Tuliskan cerita pembuka kafe Anda..."
                                  oninput="liveSyncText('previewP1', this.value)"
                                  class="w-full px-3.5 py-2.5 rounded-xl border text-[13.5px] leading-relaxed transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] resize-none"
                                  style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">{{ old('cafe_story_p1', $aboutData['cafe_story_p1']) }}</textarea>
                    </x-field>

                    {{-- 2c. Cerita cafe (paragraf 2) --}}
                    <x-field for="cafe_story_p2"
                             label="Cerita cafe (paragraf 2)"
                             :required="false"
                             hint="Paragraf sajian menu dan fasilitas kafe."
                             recommendation="Saran: 2–3 kalimat (100–250 huruf) • Opsional"
                             :defaultValue="'Kafe ini menyajikan kopi, minuman non-kopi, makanan ringan, dan makanan berat dengan harga yang bersahabat. Tersedia area indoor/outdoor, Wi-Fi, colokan listrik, area parkir untuk menunjang kenyamanan pengunjung.'"
                             :counter="true"
                             :max="1500">
                        <textarea name="cafe_story_p2" 
                                  id="cafe_story_p2" 
                                  rows="3" 
                                  maxlength="1500"
                                  placeholder="Tuliskan paragraf kedua mengenai menu dan fasilitas (opsional)..."
                                  oninput="liveSyncText('previewP2', this.value)"
                                  class="w-full px-3.5 py-2.5 rounded-xl border text-[13.5px] leading-relaxed transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] resize-none"
                                  style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">{{ old('cafe_story_p2', $aboutData['cafe_story_p2']) }}</textarea>
                    </x-field>

                    {{-- 2d. Cerita cafe (paragraf 3) --}}
                    <x-field for="cafe_story_p3"
                             label="Cerita cafe (paragraf 3)"
                             :required="false"
                             hint="Paragraf penutup mengenai kehangatan suasana dan keramahan pelayanan kafe."
                             recommendation="Saran: 1–2 kalimat (80–200 huruf) • Opsional"
                             :defaultValue="'Dengan suasana yang hangat dan pelayanan yang ramah, Nucomu Cafe menjadi pilihan menarik untuk menghabiskan waktu, baik di siang hari maupun malam hari.'"
                             :counter="true"
                             :max="1500">
                        <textarea name="cafe_story_p3" 
                                  id="cafe_story_p3" 
                                  rows="2" 
                                  maxlength="1500"
                                  placeholder="Tuliskan paragraf penutup kafe Anda (opsional)..."
                                  oninput="liveSyncText('previewP3', this.value)"
                                  class="w-full px-3.5 py-2.5 rounded-xl border text-[13.5px] leading-relaxed transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] resize-none"
                                  style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">{{ old('cafe_story_p3', $aboutData['cafe_story_p3'] ?? '') }}</textarea>
                    </x-field>

                    {{-- 2e. Slogan / Tagline bawah --}}
                    <x-field for="about_tagline"
                             label="Slogan / Tagline (tampil miring di bawah)"
                             :required="false"
                             hint="Kalimat penutup miring berukuran besar di bawah cerita kafe. Contoh: Find your favorite taste."
                             recommendation="Saran: 3–6 kata (15–40 huruf) • Opsional"
                             :defaultValue="'Find your favorite taste.'"
                             :counter="true"
                             :max="200">
                        <input type="text" 
                               name="about_tagline" 
                               id="about_tagline" 
                               value="{{ old('about_tagline', $aboutData['about_tagline'] ?? 'Find your favorite taste.') }}" 
                               maxlength="200"
                               placeholder="Contoh: Find your favorite taste."
                               oninput="liveSyncText('previewTagline', this.value)"
                               class="w-full px-3.5 py-2 rounded-xl border text-[13.5px] italic font-semibold transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)]"
                               style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                    </x-field>
                </x-form-section>

                {{-- BAGIAN LIPAT (ACCORDION): Pengaturan tambahan --}}
                @php
                    $defaultAboutLabel = 'OUR STORY / TENTANG KAMI';
                    $defaultAboutQuote = 'Ruang ramah di Tulungagung di mana aroma kopi yang baru diseduh menyapa hangat, dan setiap cangkir disajikan dengan ketulusan tangan.';
                    $defaultAboutButtonText = 'Jelajahi Pilihan Menu';
                    $defaultAboutButtonLink = '#menu';

                    $currentAboutLabel = old('about_label', $aboutData['about_label'] ?? $defaultAboutLabel);
                    $currentAboutQuote = old('about_quote', $aboutData['about_quote'] ?? $defaultAboutQuote);
                    $currentAboutButtonText = old('about_button_text', $aboutData['about_button_text'] ?? $defaultAboutButtonText);
                    $currentAboutButtonLink = old('about_button_link', $aboutData['about_button_link'] ?? $defaultAboutButtonLink);

                    $isLabelModified = trim((string)$currentAboutLabel) !== $defaultAboutLabel;
                    $isQuoteModified = trim((string)$currentAboutQuote) !== $defaultAboutQuote;
                    $isButtonTextModified = trim((string)$currentAboutButtonText) !== $defaultAboutButtonText;
                    $isButtonLinkModified = trim((string)$currentAboutButtonLink) !== $defaultAboutButtonLink;

                    $hasExtraModified = $isLabelModified || $isQuoteModified || $isButtonTextModified || $isButtonLinkModified;
                    $hasExtraErrors = $errors->has('about_label') || $errors->has('about_quote') || $errors->has('about_button_text') || $errors->has('about_button_link');

                    $accordionOpen = $hasExtraErrors || $hasExtraModified;
                @endphp

                <div id="extraAccordionCard" 
                     class="admin-card overflow-hidden border rounded-2xl transition-all shadow-xs {{ $hasExtraErrors ? 'about-card-error' : '' }}"
                     style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4);">
                    
                    {{-- Tombol Pemicu Accordion --}}
                    <button type="button"
                            id="extraAccordionTrigger"
                            onclick="toggleExtraAccordion()"
                            aria-expanded="{{ $accordionOpen ? 'true' : 'false' }}"
                            aria-controls="accordionExtraContent"
                            class="w-full min-h-[48px] px-4 sm:px-5 py-3.5 flex items-center justify-between gap-3 text-left transition hover:bg-[#FAFBF9] cursor-pointer select-none">
                        
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border"
                                 style="background-color: var(--admin-bg-sidebar-hover, #F0F4F1); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-btn-primary-bg, #2F6B4F);">
                                <i class="fa-solid fa-sliders text-xs" aria-hidden="true"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-bold text-[14px]" style="color: var(--admin-text-main, #1B1F1D);">
                                        Pengaturan tambahan
                                    </span>
                                    <span id="extraModifiedBadge" 
                                          class="{{ $hasExtraModified ? 'inline-flex' : 'hidden' }} items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-900 border border-amber-200">
                                        <i class="fa-solid fa-circle-info text-[9.5px] text-amber-600"></i>
                                        <span>Sudah diubah</span>
                                    </span>
                                    @if($hasExtraErrors)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-800 border border-rose-200">
                                            <i class="fa-solid fa-circle-exclamation text-[9.5px] text-rose-600"></i>
                                            <span>Periksa isian</span>
                                        </span>
                                    @endif
                                </div>
                                <p class="text-[12px] m-0 line-clamp-1" style="color: var(--admin-text-sub, #555D58);">
                                    Opsional. Biasanya tidak perlu diubah.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <span id="extraAccordionStatusText" class="text-[12px] font-medium hidden sm:inline" style="color: var(--admin-text-sub, #555D58);">
                                {{ $accordionOpen ? 'Tutup' : 'Buka' }}
                            </span>
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center border bg-white"
                                 style="border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-sub, #555D58);">
                                <i id="extraAccordionChevron" class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200 {{ $accordionOpen ? 'rotate-180' : '' }}" aria-hidden="true"></i>
                            </div>
                        </div>
                    </button>

                    {{-- Konten Bagian Lipat --}}
                    <div id="accordionExtraContent" 
                         class="{{ $accordionOpen ? '' : 'hidden' }} px-4 sm:px-5 pb-5 pt-3 border-t space-y-5"
                         style="border-color: var(--admin-border-card, #E6E8E4);">
                        
                        {{-- 1. Judul kecil di atas judul --}}
                        <x-field for="about_label"
                                 label="Judul kecil di atas judul"
                                 :required="true"
                                 hint="Tampil kecil dengan garis pemisah tipis di atas judul besar. Contoh: OUR STORY / TENTANG KAMI"
                                 recommendation="Saran: 15–30 huruf"
                                 :defaultValue="'OUR STORY / TENTANG KAMI'"
                                 :counter="true"
                                 :max="100">
                            <input type="text" 
                                   name="about_label" 
                                   id="about_label" 
                                   value="{{ old('about_label', $aboutData['about_label']) }}" 
                                   required
                                   maxlength="100"
                                   placeholder="Contoh: OUR STORY / TENTANG KAMI"
                                   oninput="liveSyncText('previewLabel', this.value); checkExtraModifiedStatus();"
                                   class="w-full px-3.5 py-2 rounded-xl border text-[13.5px] font-semibold transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] uppercase tracking-wider {{ $errors->has('about_label') ? 'border-rose-400 bg-rose-50/20 about-input-error' : '' }}"
                                   style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                        </x-field>

                        {{-- 2. Kalimat pilihan --}}
                        <div class="pt-4 border-t" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <x-field for="about_quote"
                                     label="Kalimat pilihan (tampil di kotak bawah)"
                                     :required="false"
                                     hint="Bagian kartu kutipan ini tidak lagi ditampilkan di halaman publik."
                                     recommendation="Saran: 1–2 kalimat bermakna (80–180 huruf) • Opsional"
                                     :defaultValue="'Ruang ramah di Tulungagung di mana aroma kopi yang baru diseduh menyapa hangat, dan setiap cangkir disajikan dengan ketulusan tangan.'"
                                     :counter="true"
                                     :max="500">
                                <textarea name="about_quote" 
                                          id="about_quote" 
                                          rows="2" 
                                          maxlength="500"
                                          placeholder="Tuliskan kutipan atau kalimat pilihan berkesan..."
                                          oninput="liveSyncText('previewQuote', this.value); checkExtraModifiedStatus();"
                                          class="w-full px-3.5 py-2.5 rounded-xl border text-[13.5px] italic leading-relaxed transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] resize-none {{ $errors->has('about_quote') ? 'border-rose-400 bg-rose-50/20 about-input-error' : '' }}"
                                          style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">{{ old('about_quote', $aboutData['about_quote']) }}</textarea>
                            </x-field>
                        </div>

                        {{-- 3. Tulisan di tombol --}}
                        <div class="pt-4 border-t" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <x-field for="about_button_text"
                                     label="Tulisan di tombol"
                                     :required="false"
                                     hint="Tombol ini tidak lagi ditampilkan di halaman publik."
                                     recommendation="Saran: 15–30 huruf"
                                     :defaultValue="'Jelajahi Pilihan Menu'"
                                     :counter="true"
                                     :max="100">
                                <input type="text" 
                                       name="about_button_text" 
                                       id="about_button_text" 
                                       value="{{ old('about_button_text', $aboutData['about_button_text']) }}" 
                                       maxlength="100"
                                       placeholder="Contoh: Jelajahi Pilihan Menu"
                                       oninput="liveSyncText('previewBtnText', this.value); checkExtraModifiedStatus();"
                                       class="w-full px-3.5 py-2 rounded-xl border text-[13.5px] transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] {{ $errors->has('about_button_text') ? 'border-rose-400 bg-rose-50/20 about-input-error' : '' }}"
                                       style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                            </x-field>
                        </div>

                        {{-- 4. Tombol mengarah ke --}}
                        @php
                            $knownSections = [
                                '#menu' => 'menu',
                                '/menu' => 'menu',
                                '#all-menu' => 'menu',
                                '#reservasi' => 'reservasi',
                                '/reservasi' => 'reservasi',
                                '#reservation' => 'reservasi',
                                '#facilities' => 'facilities',
                                '#fasilitas' => 'facilities',
                                '#reviews' => 'reviews',
                                '#ulasan' => 'reviews',
                                '#contact' => 'contact',
                                '#kontak' => 'contact',
                            ];
                            $currentLinkVal = old('about_button_link', $aboutData['about_button_link'] ?? '#menu');
                            $matchedKey = $knownSections[$currentLinkVal] ?? 'custom';
                        @endphp

                        <div class="pt-4 border-t space-y-1.5 field-wrapper" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <div class="flex items-center justify-between gap-2 min-w-0">
                                <label for="aboutLinkSelector" class="block text-[13.5px] font-semibold select-none truncate" style="color: var(--admin-text-main, #1B1F1D);">
                                    Tombol mengarah ke
                                </label>
                                <button type="button"
                                        class="text-[12px] font-medium hover:underline transition shrink-0 whitespace-nowrap cursor-pointer flex items-center gap-1.5 py-0.5 px-1 rounded focus:outline-none focus:ring-1 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] ml-auto"
                                        style="color: var(--admin-btn-primary-bg, #2F6B4F);"
                                        onclick="resetAboutLinkToDefault()"
                                        title="Pilih kembali tujuan bawaan (Daftar menu)">
                                    <i class="fa-solid fa-arrow-rotate-left text-[10px]" aria-hidden="true"></i>
                                    <span>Kembalikan ke pilihan bawaan</span>
                                </button>
                            </div>
                            <p class="text-[12.5px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Pilih bagian halaman depan website yang dituju saat tombol diklik.
                            </p>

                            <select id="aboutLinkSelector"
                                    onchange="handleLinkSelectorChange(this.value)"
                                    class="w-full px-3.5 py-2 rounded-xl border text-[13.5px] transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] cursor-pointer {{ $errors->has('about_button_link') ? 'about-input-error' : '' }}"
                                    style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                                <option value="#menu" {{ $matchedKey === 'menu' ? 'selected' : '' }}>Daftar menu</option>
                                <option value="#reservasi" {{ $matchedKey === 'reservasi' ? 'selected' : '' }}>Reservasi meja</option>
                                <option value="#facilities" {{ $matchedKey === 'facilities' ? 'selected' : '' }}>Fasilitas kafe</option>
                                <option value="#reviews" {{ $matchedKey === 'reviews' ? 'selected' : '' }}>Ulasan pelanggan</option>
                                <option value="#contact" {{ $matchedKey === 'contact' ? 'selected' : '' }}>Kontak &amp; lokasi</option>
                                <option value="custom" {{ $matchedKey === 'custom' ? 'selected' : '' }}>Alamat web lain</option>
                            </select>

                            {{-- Kolom Input URL Kustom --}}
                            <div id="customLinkContainer" class="{{ $matchedKey === 'custom' ? '' : 'hidden' }} pt-2">
                                <label for="custom_url_input" class="block text-[12px] font-medium mb-1" style="color: var(--admin-text-sub, #555D58);">
                                    Ketikkan alamat web tujuan:
                                </label>
                                <input type="text"
                                       id="custom_url_input"
                                       value="{{ $matchedKey === 'custom' ? $currentLinkVal : '' }}"
                                       placeholder="https://... atau #bagian"
                                       oninput="handleCustomUrlInput(this.value)"
                                       class="w-full px-3.5 py-1.5 rounded-xl border text-[13px] transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)]"
                                       style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                                <p class="text-[11.5px] mt-1 m-0" style="color: var(--admin-text-muted, #7A847E);">
                                    Contoh: https://instagram.com/nucomucafe
                                </p>
                            </div>

                            <input type="hidden" 
                                   name="about_button_link" 
                                   id="about_button_link" 
                                   value="{{ $currentLinkVal }}">
                            @error('about_button_link')
                                <p class="text-[12px] font-medium text-rose-600 mt-1 flex items-center gap-1.5">
                                    <i class="fa-solid fa-circle-exclamation text-xs" aria-hidden="true"></i>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- BARIS TOMBOL AKSI FORMULIR --}}
                <x-form-actions formId="aboutForm" 
                                saveText="Simpan perubahan" 
                                cancelText="Batalkan" 
                                unsavedMessage="Ada perubahan yang belum disimpan" />

            </form>
        </div>

        {{-- KOLOM CONTOH TAMPILAN WEBSITE (5 Kolom pada Desktop, Sticky) --}}
        <div class="lg:col-span-5 sticky top-20 space-y-4" id="aboutPreviewCol">
            <div class="admin-card p-5 sm:p-6 shadow-card space-y-4"
                 style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); border-radius: var(--admin-radius-card, 12px);">
                
                {{-- Header Kartu Pratinjau --}}
                <div class="flex items-center justify-between pb-3.5 border-b"
                     style="border-color: var(--admin-border-card, #E6E8E4);">
                    <div class="space-y-0.5">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <h3 class="text-[14.5px] font-bold tracking-tight m-0" 
                                style="color: var(--admin-text-main, #1B1F1D); font-family: var(--font-heading);">
                                Contoh tampilan di website
                            </h3>
                        </div>
                        <p class="text-[12px] m-0" style="color: var(--admin-text-sub, #555D58);">
                            Berubah saat Anda mengetik
                        </p>
                    </div>
                    <span class="text-[11.5px] font-semibold px-2 py-0.5 rounded-full"
                          style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">
                        Sesuai Halaman Depan
                    </span>
                </div>

                {{-- Simulasi Kartu Nucomu Cafe (Selamat Datang + Kipas 5 Foto Dinamis di Atas Kalimat) --}}
                <div class="rounded-2xl border p-5 sm:p-6 space-y-5 select-none overflow-hidden text-center"
                     style="background: linear-gradient(180deg, #FAFAFA 0%, #FFFFFF 50%, #F8F8F8 100%); border-color: var(--admin-border-card, #E6E8E4);">

                    {{-- 1. Header Atas --}}
                    <div class="space-y-1.5">
                        <span id="previewLabel" class="block text-[9px] font-semibold uppercase tracking-[0.22em] text-[#666666]" style="font-family: 'DM Sans', 'Manrope', sans-serif;">
                            {{ $aboutData['about_label'] }}
                        </span>
                        <div class="text-[19px] font-semibold tracking-tight text-[#191919] leading-tight" style="font-family: 'Cormorant Garamond', Georgia, serif;">
                            Selamat Datang di Cerita Kami
                        </div>
                    </div>

                    {{-- 2. Mini 5-Card Overlapping Fan Dinamis --}}
                    @php
                        $previewCardClasses = [
                            1 => 'z-10 w-12 h-12 border-2 shadow-md bg-neutral-900 -rotate-3 translate-y-0.5',
                            2 => 'z-20 -ml-3 w-12 h-12 border-2 shadow-md bg-neutral-900 rotate-2 translate-y-2',
                            3 => 'z-30 -ml-3 w-16 h-16 border-[2.5px] shadow-lg bg-neutral-950 -rotate-1 -translate-y-1',
                            4 => 'z-20 -ml-3 w-12 h-12 border-2 shadow-md bg-neutral-900 rotate-3 translate-y-1',
                            5 => 'z-10 -ml-3 w-12 h-12 border-2 shadow-md bg-neutral-900 -rotate-2 translate-y-2',
                        ];
                    @endphp

                    <div class="flex items-center justify-center pt-2 pb-4">
                        @foreach($mediaSlots as $slotItem)
                            @php
                                $ps = $slotItem->slot;
                                $isPreviewVideo = ($slotItem->type === 'video');
                                $cardCls = $previewCardClasses[$ps] ?? 'z-10 -ml-3 w-12 h-12 border-2 shadow-md bg-neutral-900';
                            @endphp
                            <div class="relative rounded-xl overflow-hidden border-white transform shrink-0 transition-all duration-300 hover:scale-110 {{ $cardCls }}">
                                <div class="w-full h-full relative">
                                    <video id="simVideo{{ $ps }}"
                                           src="{{ $isPreviewVideo ? $slotItem->media_url : '' }}"
                                           autoplay muted loop playsinline
                                           class="w-full h-full object-cover {{ $isPreviewVideo ? '' : 'hidden' }}"></video>
                                    <img id="simImg{{ $ps }}"
                                         src="{{ $isPreviewVideo ? $slotItem->poster_url : $slotItem->media_url }}"
                                         alt="{{ $slotItem->alt_text ?? 'Slot '.$ps }}"
                                         class="w-full h-full object-cover {{ $isPreviewVideo ? 'hidden' : '' }}">
                                    <div id="simBadge{{ $ps }}"
                                         class="absolute bottom-1 left-1 px-1.5 py-0.5 rounded-full bg-black/60 text-[7px] text-white font-semibold uppercase tracking-wider scale-75 origin-bottom-left truncate max-w-[80px] {{ ($isPreviewVideo || $ps === 3) ? '' : 'hidden' }}">
                                        {{ $slotItem->label ?: ($ps === 3 ? 'ROOM TOUR 3D' : 'VIDEO') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- 3. Kalimat Manifesto Rata Tengah --}}
                    <div class="space-y-2.5">
                        <h4 class="text-[15.5px] font-medium text-[#191919] leading-snug tracking-tight m-0" style="font-family: 'Cormorant Garamond', Georgia, serif;">
                            <span id="previewHeadline">{{ $aboutData['cafe_story_headline'] }}</span>
                            <span id="previewP1" class="block mt-1 text-[14px] leading-relaxed">{{ $aboutData['cafe_story_p1'] }}</span>
                        </h4>

                        <p id="previewP2" class="text-[11px] text-[#525252] leading-relaxed line-clamp-3 max-w-xs mx-auto m-0 {{ empty($aboutData['cafe_story_p2']) ? 'hidden' : '' }}" style="font-family: 'DM Sans', 'Manrope', sans-serif;">
                            {{ $aboutData['cafe_story_p2'] }}
                        </p>

                        <p id="previewP3" class="text-[11px] text-[#666666] leading-relaxed line-clamp-2 max-w-xs mx-auto m-0 {{ empty($aboutData['cafe_story_p3'] ?? '') ? 'hidden' : '' }}" style="font-family: 'DM Sans', 'Manrope', sans-serif;">
                            {{ $aboutData['cafe_story_p3'] ?? '' }}
                        </p>
                    </div>

                </div>

                <p class="text-[12px] m-0 text-center" style="color: var(--admin-text-sub, #555D58);">
                    Tampilan di atas mensimulasikan tata letak 5 kartu media dan cerita di bagian Tentang Kami website depan.
                </p>
            </div>
        </div>

    </div>

</div>

<div id="aboutPageConfig"
     class="hidden"
     data-max-upload-bytes="{{ $effectiveLimitBytes ?? 2097152 }}"
     data-max-upload-label="{{ $effectiveLimitFormatted ?? '2 MB' }}"></div>

@push('scripts')
<script>
    // Batas Ukuran File Tunggal (2 MB)
    const aboutPageConfigEl = document.getElementById('aboutPageConfig');
    const MAX_UPLOAD_BYTES = Number(aboutPageConfigEl?.dataset.maxUploadBytes || 2097152);
    const MAX_UPLOAD_LABEL = aboutPageConfigEl?.dataset.maxUploadLabel || '2 MB';

    // Live Synchronizer untuk Teks Pratinjau
    function liveSyncText(targetId, value) {
        const el = document.getElementById(targetId);
        if (!el) return;
        el.textContent = value;

        // Khusus paragraf 2, paragraf 3: sembunyikan jika kosong
        if (targetId === 'previewP2' || targetId === 'previewP3') {
            if (value && value.trim()) {
                el.classList.remove('hidden');
            } else {
                el.classList.add('hidden');
            }
        }
    }

    // Trigger Klik Input File Per Slot
    function triggerSlotFileInput(slot) {
        const input = document.getElementById('slotFile_' + slot);
        if (input) input.click();
    }

    // Tangani Pemilihan File Media Per Slot dengan Validasi Klien
    function handleSlotFileSelection(slot, input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];

        // 1. Validasi Ukuran File (<= 2 MB)
        if (file.size > MAX_UPLOAD_BYTES) {
            const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
            if (typeof showAdminToast === 'function') {
                showAdminToast(
                    'Ukuran file slot ' + slot + ' (' + sizeMb + ' MB) melebihi batas maksimal server (' + MAX_UPLOAD_LABEL + '). Harap pilih file yang lebih kecil.',
                    'error',
                    'File Terlalu Besar'
                );
            } else {
                alert('Ukuran file slot ' + slot + ' melebihi batas maksimal ' + MAX_UPLOAD_LABEL + '.');
            }
            input.value = '';
            return;
        }

        // 2. Validasi Tipe/Format File Berdasarkan Radio Jenis Media Slot
        const slotIsVideo = Boolean(document.getElementById('slot' + slot + 'TypeVideo')?.checked);
        const fileType = file.type.toLowerCase();
        const fileName = file.name.toLowerCase();

        if (slotIsVideo) {
            const validVideo = fileType.includes('mp4') || fileType.includes('webm') || fileName.endsWith('.mp4') || fileName.endsWith('.webm');
            if (!validVideo) {
                if (typeof showAdminToast === 'function') {
                    showAdminToast('Format video slot ' + slot + ' tidak didukung. Harap gunakan format MP4 atau WebM.', 'error', 'Format Tidak Sesuai');
                } else {
                    alert('Format video slot ' + slot + ' tidak didukung. Harap gunakan format MP4 atau WebM.');
                }
                input.value = '';
                return;
            }
        } else {
            const validImg = fileType.includes('jpeg') || fileType.includes('jpg') || fileType.includes('png') || fileType.includes('webp')
                          || fileName.endsWith('.jpg') || fileName.endsWith('.jpeg') || fileName.endsWith('.png') || fileName.endsWith('.webp');
            if (!validImg) {
                if (typeof showAdminToast === 'function') {
                    showAdminToast('Format gambar slot ' + slot + ' tidak didukung. Harap gunakan format JPG, PNG, atau WebP.', 'error', 'Format Tidak Sesuai');
                } else {
                    alert('Format gambar slot ' + slot + ' tidak didukung. Harap gunakan format JPG, PNG, atau WebP.');
                }
                input.value = '';
                return;
            }
        }

        // 3. Update Thumbnail Editor & Pratinjau Langsung (Live Preview)
        const objectUrl = URL.createObjectURL(file);
        const thumbVid = document.getElementById('slotThumbVideo_' + slot);
        const thumbImg = document.getElementById('slotThumbImg_' + slot);
        const simVid = document.getElementById('simVideo' + slot);
        const simImg = document.getElementById('simImg' + slot);

        if (slotIsVideo) {
            if (thumbVid) {
                thumbVid.src = objectUrl;
                thumbVid.classList.remove('hidden');
                thumbVid.play().catch(() => {});
            }
            if (thumbImg) thumbImg.classList.add('hidden');

            if (simVid) {
                simVid.src = objectUrl;
                simVid.classList.remove('hidden');
                simVid.play().catch(() => {});
            }
            if (simImg) simImg.classList.add('hidden');
        } else {
            if (thumbImg) {
                thumbImg.src = objectUrl;
                thumbImg.classList.remove('hidden');
            }
            if (thumbVid) thumbVid.classList.add('hidden');

            if (simImg) {
                simImg.src = objectUrl;
                simImg.classList.remove('hidden');
            }
            if (simVid) simVid.classList.add('hidden');
        }

        // 4. Update Label Nama File & Badge Status
        const nameEl = document.getElementById('slotFileName_' + slot);
        if (nameEl) {
            const sizeKb = Math.round(file.size / 1024);
            nameEl.textContent = file.name + ' (' + sizeKb + ' KB - siap simpan)';
            nameEl.classList.add('text-emerald-700', 'font-semibold');
        }

        const badge = document.getElementById('slotStatusBadge_' + slot);
        if (badge) {
            badge.textContent = 'Kustom (Belum disimpan)';
            badge.className = 'px-2 py-0.5 rounded text-[11px] font-medium bg-amber-100 text-amber-900 border border-amber-200';
        }

        if (typeof showAdminToast === 'function') {
            showAdminToast('File slot ' + slot + ' siap diunggah. Klik "Simpan perubahan" untuk menerapkan.', 'info', 'File Terpilih', 3000);
        }
    }

    // Toggle Jenis Media Per Slot (Video Pendek / Foto)
    function handleSlotTypeChange(slot, type) {
        const isVideo = (type === 'video');
        const thumbVid = document.getElementById('slotThumbVideo_' + slot);
        const thumbImg = document.getElementById('slotThumbImg_' + slot);
        const simVid = document.getElementById('simVideo' + slot);
        const simImg = document.getElementById('simImg' + slot);
        const typeText = document.getElementById('slotThumbTypeText_' + slot);
        const badgeGroup = document.getElementById('slotBadgeGroup_' + slot);
        const simBadge = document.getElementById('simBadge' + slot);

        if (slot === 3) {
            const hiddenType = document.getElementById('hidden_legacy_media_type');
            if (hiddenType) hiddenType.value = type;
        }

        if (typeText) typeText.textContent = isVideo ? 'Video Pendek' : 'Foto';

        if (badgeGroup) {
            badgeGroup.classList.toggle('hidden', !isVideo && slot !== 3);
        }
        if (simBadge) {
            simBadge.classList.toggle('hidden', !isVideo && slot !== 3);
        }

        if (isVideo) {
            if (thumbVid) thumbVid.classList.remove('hidden');
            if (thumbImg) thumbImg.classList.add('hidden');
            if (simVid) simVid.classList.remove('hidden');
            if (simImg) simImg.classList.add('hidden');
        } else {
            if (thumbImg) thumbImg.classList.remove('hidden');
            if (thumbVid) thumbVid.classList.add('hidden');
            if (simImg) simImg.classList.remove('hidden');
            if (simVid) simVid.classList.add('hidden');
        }

        // Sesuaikan accept pada input file slot
        const fileInput = document.getElementById('slotFile_' + slot);
        if (fileInput) {
            fileInput.accept = isVideo
                ? 'video/mp4,video/webm'
                : 'image/jpeg,image/png,image/webp';
        }
    }

    // Live Synchronizer Badge Teks Per Slot
    function handleSlotBadgeLive(slot, val) {
        const badgeEl = document.getElementById('simBadge' + slot);
        if (badgeEl) {
            badgeEl.textContent = val && val.trim() ? val : (slot === 3 ? 'ROOM TOUR 3D' : 'VIDEO');
        }
    }

    // Live Synchronizer Alt Text Slot
    function handleSlotAltLive(slot, val) {
        const simImg = document.getElementById('simImg' + slot);
        if (simImg) simImg.alt = val;
    }

    // Kembalikan Slot ke Bawaan Melalui Endpoint Reset
    function resetSlotToDefault(slot) {
        if (!confirm('Kembalikan media slot ' + slot + ' ke berkas bawaan kafe?')) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                       || document.querySelector('input[name="_token"]')?.value;

        const btn = document.getElementById('btnResetSlot_' + slot);
        if (btn) btn.disabled = true;

        fetch('{{ url("admin/about/media") }}/' + slot + '/reset', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (btn) btn.disabled = false;

            if (data.success && data.media) {
                const media = data.media;
                const isVideo = (media.type === 'video');

                const radVid = document.getElementById('slot' + slot + 'TypeVideo');
                const radImg = document.getElementById('slot' + slot + 'TypeImage');
                if (isVideo && radVid) radVid.checked = true;
                if (!isVideo && radImg) radImg.checked = true;

                handleSlotTypeChange(slot, media.type);

                const thumbVid = document.getElementById('slotThumbVideo_' + slot);
                const thumbImg = document.getElementById('slotThumbImg_' + slot);
                const simVid = document.getElementById('simVideo' + slot);
                const simImg = document.getElementById('simImg' + slot);

                if (thumbVid) thumbVid.src = isVideo ? media.media_url : '';
                if (thumbImg) thumbImg.src = isVideo ? (media.poster_url || media.media_url) : media.media_url;
                if (simVid) simVid.src = isVideo ? media.media_url : '';
                if (simImg) simImg.src = isVideo ? (media.poster_url || media.media_url) : media.media_url;

                const labelInput = document.getElementById('slot_' + slot + '_label');
                if (labelInput) labelInput.value = media.label || (slot === 3 ? 'ROOM TOUR 3D' : '');
                handleSlotBadgeLive(slot, media.label);

                // Reset Alt Text
                const altInput = document.getElementById('slot_' + slot + '_alt');
                if (altInput) altInput.value = media.alt_text || '';

                // Reset Nama File & Status Badge
                const nameEl = document.getElementById('slotFileName_' + slot);
                if (nameEl) {
                    nameEl.textContent = media.file_path ? media.file_path.split('/').pop() : 'Berkas Bawaan';
                    nameEl.classList.remove('text-emerald-700', 'font-semibold');
                }

                const badge = document.getElementById('slotStatusBadge_' + slot);
                if (badge) {
                    badge.textContent = 'Bawaan';
                    badge.className = 'px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 text-zinc-700';
                }

                // Kosongkan File Input
                const fileInput = document.getElementById('slotFile_' + slot);
                if (fileInput) fileInput.value = '';

                if (typeof showAdminToast === 'function') {
                    showAdminToast(data.message || 'Slot ' + slot + ' dikembalikan ke bawaan.', 'success', 'Kembali ke Bawaan');
                }
            } else {
                if (typeof showAdminToast === 'function') {
                    showAdminToast(data.message || 'Gagal mengembalikan slot ke bawaan.', 'error');
                }
            }
        })
        .catch(err => {
            if (btn) btn.disabled = false;
            if (typeof showAdminToast === 'function') {
                showAdminToast('Gagal menghubungi server untuk mereset slot ' + slot + '.', 'error');
            }
        });
    }

    // Handler Dropdown "Tombol mengarah ke"
    function handleLinkSelectorChange(val) {
        const customContainer = document.getElementById('customLinkContainer');
        const customInput = document.getElementById('custom_url_input');
        const hiddenLink = document.getElementById('about_button_link');

        if (val === 'custom') {
            customContainer.classList.remove('hidden');
            if (hiddenLink) hiddenLink.value = customInput.value || '';
        } else {
            customContainer.classList.add('hidden');
            if (hiddenLink) hiddenLink.value = val;
        }

        if (hiddenLink) hiddenLink.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function handleCustomUrlInput(val) {
        const hiddenLink = document.getElementById('about_button_link');
        if (hiddenLink) {
            hiddenLink.value = val;
            hiddenLink.dispatchEvent(new Event('input', { bubbles: true }));
        }
    }

    function resetAboutLinkToDefault() {
        const sel = document.getElementById('aboutLinkSelector');
        if (sel) {
            sel.value = '#menu';
            handleLinkSelectorChange('#menu');
            checkExtraModifiedStatus();
            if (typeof showAdminToast === 'function') {
                showAdminToast('Tujuan tombol dikembalikan ke Daftar menu.', 'info', 'Pilihan Bawaan', 2000);
            }
        }
    }

    // Nilai Bawaan untuk Deteksi Status "Sudah diubah"
    const defaultExtraValues = {
        about_label: 'OUR STORY / TENTANG KAMI',
        about_quote: 'Ruang ramah di Tulungagung di mana aroma kopi yang baru diseduh menyapa hangat, dan setiap cangkir disajikan dengan ketulusan tangan.',
        about_button_text: 'Jelajahi Pilihan Menu',
        about_button_link: '#menu'
    };

    function checkExtraModifiedStatus() {
        const labelVal = (document.getElementById('about_label')?.value || '').trim();
        const quoteVal = (document.getElementById('about_quote')?.value || '').trim();
        const btnTextVal = (document.getElementById('about_button_text')?.value || '').trim();
        const linkVal = (document.getElementById('about_button_link')?.value || '').trim();

        const isModified = (
            labelVal !== defaultExtraValues.about_label ||
            quoteVal !== defaultExtraValues.about_quote ||
            btnTextVal !== defaultExtraValues.about_button_text ||
            linkVal !== defaultExtraValues.about_button_link
        );

        const badge = document.getElementById('extraModifiedBadge');
        if (badge) {
            if (isModified) {
                badge.classList.remove('hidden');
                badge.classList.add('inline-flex');
            } else {
                badge.classList.add('hidden');
                badge.classList.remove('inline-flex');
            }
        }

        return isModified;
    }

    function toggleExtraAccordion() {
        const content = document.getElementById('accordionExtraContent');
        const chevron = document.getElementById('extraAccordionChevron');
        const trigger = document.getElementById('extraAccordionTrigger');
        const statusText = document.getElementById('extraAccordionStatusText');
        if (!content) return;

        const isClosed = content.classList.contains('hidden');
        if (isClosed) {
            content.classList.remove('hidden');
            if (chevron) chevron.classList.add('rotate-180');
            if (trigger) trigger.setAttribute('aria-expanded', 'true');
            if (statusText) statusText.textContent = 'Tutup';
        } else {
            content.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
            if (statusText) statusText.textContent = 'Buka';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('aboutForm');
        if (form) {
            form.addEventListener('input', checkExtraModifiedStatus);
            form.addEventListener('change', checkExtraModifiedStatus);

            // Buka accordion otomatis jika terjadi invalid event pada HTML5 validation di kolom dalam accordion
            form.addEventListener('invalid', function(e) {
                const content = document.getElementById('accordionExtraContent');
                if (content && content.contains(e.target) && content.classList.contains('hidden')) {
                    toggleExtraAccordion();
                }
            }, true);

            // Loading state saat formulir disubmit
            form.addEventListener('submit', function() {
                const submitBtns = form.querySelectorAll('button[type="submit"]');
                submitBtns.forEach(btn => {
                    btn.disabled = true;
                    btn.dataset.originalHtml = btn.innerHTML;
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1.5" aria-hidden="true"></i>Menyimpan...';
                });
            });
        }

        checkExtraModifiedStatus();
    });

    // Mobile View Toggle Tab (< lg)
    function switchMobileViewTab(tab) {
        const formCol = document.getElementById('aboutFormCol');
        const previewCol = document.getElementById('aboutPreviewCol');
        const btnForm = document.getElementById('mobileTabBtnForm');
        const btnPreview = document.getElementById('mobileTabBtnPreview');

        if (tab === 'form') {
            formCol.classList.remove('hidden');
            previewCol.classList.add('hidden');
            btnForm.style.backgroundColor = 'var(--admin-btn-primary-bg, #2F6B4F)';
            btnForm.style.color = '#FFFFFF';
            btnForm.classList.add('font-semibold');
            btnPreview.style.backgroundColor = 'transparent';
            btnPreview.style.color = 'var(--admin-text-sub, #555D58)';
            btnPreview.classList.remove('font-semibold');
        } else {
            previewCol.classList.remove('hidden');
            formCol.classList.add('hidden');
            btnPreview.style.backgroundColor = 'var(--admin-btn-primary-bg, #2F6B4F)';
            btnPreview.style.color = '#FFFFFF';
            btnPreview.classList.add('font-semibold');
            btnForm.style.backgroundColor = 'transparent';
            btnForm.style.color = 'var(--admin-text-sub, #555D58)';
            btnForm.classList.remove('font-semibold');
        }
    }
</script>
@endpush
@endsection
