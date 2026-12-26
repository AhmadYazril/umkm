@extends('layouts.admin')
@section('title', 'Animasi Pembukaan — Nucomu Cafe')

@section('content')
@php
    $openingVideoUrl = $openingData['opening_video_url'] ?? asset('videos/nucomu_opening_motion.mp4');
    $openingVideoName = $openingData['opening_video_name'] ?? 'nucomu_opening_motion.mp4';
    $openingIsCustom = (bool) ($openingData['opening_is_custom'] ?? false);
    $openingPosterUrl = $openingData['opening_poster_url'] ?? asset('images/nucomu/nucomu_opening_poster.jpg');
    $openingPosterName = $openingData['opening_poster_name'] ?? null;
    $openingHasCustomPoster = (bool) ($openingData['opening_has_custom_poster'] ?? false);
    $openingLimitBytes = $openingVideoLimits['bytes'] ?? 209715200;
    $openingLimitLabel = $openingVideoLimits['formatted'] ?? '200 MB';
    $openingPosterLimitBytes = $openingPosterLimits['bytes'] ?? 209715200;
    $openingPosterLimitLabel = $openingPosterLimits['formatted'] ?? '200 MB';
@endphp

<div class="space-y-6 max-w-7xl mx-auto">

    {{-- 1. Header Halaman Standar --}}
    <x-page-header title="Animasi Pembukaan">
        <x-slot name="actions">
            <button type="button"
                    class="admin-help-link btn-press"
                    id="opening-help-trigger"
                    aria-expanded="false"
                    aria-controls="opening-help-panel-content"
                    onclick="toggleHelpPanel('opening-help-panel')">
                <i class="fa-regular fa-circle-question text-[13px]" aria-hidden="true"></i>
                <span class="toggle-label" data-open="? Petunjuk" data-close="Tutup petunjuk">? Petunjuk</span>
                <i class="fa-solid fa-chevron-down text-[10px] toggle-chevron" aria-hidden="true"></i>
            </button>
        </x-slot>

        {{-- Panel Petunjuk Penggunaan --}}
        <x-slot name="help">
            <x-help-panel id="opening-help-panel" :trigger="false">
                <div class="space-y-4">
                    <div>
                        <h3 class="text-[15px] font-bold tracking-tight" style="color: var(--admin-text-main, #1B1F1D); font-family: var(--font-heading);">
                            Panduan Mengelola Animasi Pembukaan
                        </h3>
                        <p class="text-[12.5px] mt-0.5" style="color: var(--admin-text-sub, #555D58);">
                            Halaman ini khusus mengatur video animasi pembuka layar penuh yang langsung tampil saat pengunjung membuka website (<code>/</code>) sebelum masuk ke halaman Tentang Cafe.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                        <div class="p-3 rounded-xl border bg-white space-y-1.5" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center"
                                  style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">1</span>
                            <div class="font-bold text-[13px]" style="color: var(--admin-text-main, #1B1F1D);">Video Pembukaan 16:9</div>
                            <p class="text-[12px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Unggah video suasana kafe berasio landscape 16:9. Video diputar berulang otomatis di belakang animasi pembuka Nucomu.
                            </p>
                        </div>
                        <div class="p-3 rounded-xl border bg-white space-y-1.5" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center"
                                  style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">2</span>
                            <div class="font-bold text-[13px]" style="color: var(--admin-text-main, #1B1F1D);">Poster Cadangan (Opsional)</div>
                            <p class="text-[12px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Gambar statis sementara saat video pembukaan masih dimuat di koneksi lambat. Jika dikosongkan, sistem menggunakan frame video baru.
                            </p>
                        </div>
                        <div class="p-3 rounded-xl border bg-white space-y-1.5" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center"
                                  style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">3</span>
                            <div class="font-bold text-[13px]" style="color: var(--admin-text-main, #1B1F1D);">Simpan Perubahan</div>
                            <p class="text-[12px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Klik tombol hijau "Simpan perubahan" untuk langsung menerapkan video pembukaan baru ke website.
                            </p>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl border text-[12.5px] leading-relaxed space-y-2"
                         style="background-color: var(--admin-bg-sidebar-hover, #F0F4F1); border-color: var(--admin-border-card, #E6E8E4);">
                        <div class="font-semibold flex items-center gap-2" style="color: var(--admin-text-main, #1B1F1D);">
                            <i class="fa-solid fa-sliders text-xs" style="color: var(--admin-btn-primary-bg, #2F6B4F);" aria-hidden="true"></i>
                            <span>Batas Ukuran &amp; Format Media Saat Ini</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div>
                                <span class="font-semibold block" style="color: var(--admin-text-main, #1B1F1D);">Video Animasi Pembukaan:</span>
                                <span style="color: var(--admin-text-sub, #555D58);">Rasio disarankan 16:9 (landscape) &bull; Format: MP4, WebM, atau MOV &bull; Maksimal <strong>{{ $openingLimitLabel }}</strong> (loop otomatis tanpa suara).</span>
                            </div>
                            <div>
                                <span class="font-semibold block" style="color: var(--admin-text-main, #1B1F1D);">Poster Pembukaan (Opsional):</span>
                                <span style="color: var(--admin-text-sub, #555D58);">Format: JPG, PNG, atau WebP &bull; Rasio 16:9 &bull; Maksimal <strong>{{ $openingPosterLimitLabel }}</strong>.</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-[12px] pt-1"
                         style="color: var(--admin-text-sub, #555D58);">
                        <p class="m-0">
                            <strong>Tips Praktis:</strong> Gunakan tombol "Kembalikan ke bawaan" jika ingin mengembalikan video pembukaan ke berkas awal Nucomu Cafe.
                        </p>
                        <p class="m-0 sm:text-right shrink-0">
                            <em>Video &amp; teks halaman Tentang Cafe kini diatur terpisah di menu <strong>Tentang Cafe</strong>.</em>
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
            <a href="{{ route('about') }}" target="_blank" rel="noopener noreferrer"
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
                onclick="NucomuStageMediaAdmin.switchMobileTab('openingFormCol', 'openingPreviewCol', 'form')"
                id="mobileTabBtnForm"
                class="flex-1 py-2 px-3 rounded-lg text-[13px] font-semibold text-center transition flex items-center justify-center gap-2"
                style="background-color: var(--admin-btn-primary-bg, #2F6B4F); color: #FFFFFF;">
            <i class="fa-solid fa-pen-to-square text-xs" aria-hidden="true"></i>
            <span>Isi Formulir</span>
        </button>
        <button type="button"
                onclick="NucomuStageMediaAdmin.switchMobileTab('openingFormCol', 'openingPreviewCol', 'preview')"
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
        <div class="lg:col-span-7 space-y-6" id="openingFormCol">
            <form action="{{ route('admin.opening.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="openingForm"
                  class="space-y-6">
                @csrf

                {{-- KARTU LANGKAH 1: Video Animasi Pembukaan --}}
                <x-form-section step="1"
                                title="Video Animasi Pembukaan"
                                description="Atur video latar layar penuh saat animasi pembukaan Nucomu Cafe diputar di halaman depan (/).">

                    <div class="p-4 sm:p-5 rounded-2xl border space-y-4 shadow-xs"
                         id="openingVideoEditorCard"
                         style="background: linear-gradient(180deg, #F6FAF7 0%, #FFFFFF 100%); border-color: #C3DCD0;">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b"
                             style="border-color: #DCE8E1;">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 text-white"
                                      style="background-color: var(--admin-btn-primary-bg, #2F6B4F);">
                                    <i class="fa-solid fa-play text-xs" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-bold text-[14px]" style="color: var(--admin-text-main, #1B1F1D);">
                                            Video Pembukaan (Layar Penuh)
                                        </span>
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                            Sedang tampil di Pembukaan (/)
                                        </span>
                                        <span id="openingStatusBadge"
                                              class="px-2 py-0.5 rounded text-[11px] font-medium {{ $openingIsCustom ? 'bg-amber-100 text-amber-900 border border-amber-200' : 'bg-zinc-100 text-zinc-700' }}">
                                            {{ $openingIsCustom ? 'Kustom' : 'Bawaan' }}
                                        </span>
                                    </div>
                                    <p class="text-[12px] m-0 mt-0.5" style="color: var(--admin-text-sub, #555D58);">
                                        Tampil layar penuh setelah animasi logo Nucomu dan berulang otomatis sampai pengunjung mengklik Lewati atau menggulir layar ke halaman Tentang Cafe.
                                    </p>
                                </div>
                            </div>

                            <button type="button"
                                    id="btnResetOpeningVideo"
                                    class="text-[12px] font-medium text-emerald-800 hover:text-emerald-950 hover:underline flex items-center gap-1.5 transition cursor-pointer py-1 px-2 rounded hover:bg-emerald-50 focus:outline-none focus:ring-1 focus:ring-emerald-600"
                                    title="Kembalikan video animasi pembukaan ke video bawaan Nucomu Cafe">
                                <i class="fa-solid fa-arrow-rotate-left text-[11px]" aria-hidden="true"></i>
                                <span>Kembalikan ke bawaan</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                            <div class="md:col-span-6 space-y-2">
                                <div class="w-full aspect-video rounded-xl overflow-hidden border bg-[#141210] relative shadow-inner">
                                    <video id="openingVideoPreview"
                                           src="{{ $openingVideoUrl }}"
                                           @if(!$openingIsCustom || $openingHasCustomPoster) poster="{{ $openingPosterUrl }}" @endif
                                           autoplay muted loop playsinline preload="metadata"
                                           class="w-full h-full object-cover"></video>
                                    <div class="absolute bottom-2 left-2 px-2 py-0.5 rounded-full bg-black/65 backdrop-blur-xs text-[10px] font-semibold text-white tracking-wide pointer-events-none">
                                        16:9 &bull; Loop Otomatis
                                    </div>
                                </div>
                                <div class="flex items-center justify-between gap-2 text-[11.5px]">
                                    <span id="openingVideoFileName" class="font-mono text-zinc-600 truncate" title="{{ $openingVideoName }}">
                                        {{ $openingVideoName }}
                                    </span>
                                    <span class="shrink-0 text-zinc-500">Maks {{ $openingLimitLabel }}</span>
                                </div>
                            </div>

                            <div class="md:col-span-6 space-y-3">
                                <div class="space-y-1.5">
                                    <label for="openingVideoFile" class="block text-[12.5px] font-semibold" style="color: var(--admin-text-main, #1B1F1D);">
                                        Ganti Video Pembukaan
                                    </label>
                                    <input type="file"
                                           id="openingVideoFile"
                                           name="opening_video_file"
                                           class="hidden"
                                           data-skip-global-validator="true"
                                           accept="video/mp4,video/webm,video/quicktime,.mp4,.webm,.mov">
                                    <button type="button"
                                            onclick="document.getElementById('openingVideoFile')?.click()"
                                            class="w-full min-h-[38px] px-3.5 py-2 rounded-xl border text-[12.5px] font-semibold transition flex items-center justify-center gap-2 hover:bg-emerald-50 cursor-pointer"
                                            style="background-color: #FFFFFF; border-color: #2F6B4F; color: #164E33;">
                                        <i class="fa-solid fa-clapperboard text-xs" aria-hidden="true"></i>
                                        <span>Pilih Video Pembukaan (MP4 / WebM / MOV)</span>
                                    </button>
                                    <p class="text-[11px] text-zinc-500 m-0 leading-relaxed">
                                        Rasio ideal <strong>landscape 16:9</strong> (1920&times;1080 atau 1280&times;720). Diputar otomatis tanpa suara &bull; Maksimal <strong>{{ $openingLimitLabel }}</strong>.
                                    </p>
                                    @error('opening_video_file')
                                        <p class="text-[11.5px] font-medium text-rose-600 m-0 flex items-center gap-1.5">
                                            <i class="fa-solid fa-circle-exclamation text-xs" aria-hidden="true"></i>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>

                                <div class="pt-3 border-t space-y-1.5" style="border-color: #E6E8E4;">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="openingPosterFile" class="block text-[12.5px] font-semibold" style="color: var(--admin-text-main, #1B1F1D);">
                                            Poster Pembukaan (Opsional)
                                        </label>
                                        <span id="openingPosterStatus" class="text-[10.5px] font-medium px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600">
                                            {{ $openingHasCustomPoster ? 'Kustom' : ($openingIsCustom ? 'Otomatis' : 'Bawaan') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-16 h-9 rounded-lg overflow-hidden border bg-neutral-900 shrink-0 flex items-center justify-center">
                                            <img id="openingPosterPreview"
                                                 src="{{ $openingPosterUrl }}"
                                                 alt="Poster Video Pembukaan"
                                                 class="w-full h-full object-cover {{ (!$openingIsCustom || $openingHasCustomPoster) && !empty($openingPosterUrl) ? '' : 'hidden' }}">
                                            <i id="openingPosterEmptyIcon"
                                               class="fa-solid fa-film text-[11px] text-zinc-400 {{ (!$openingIsCustom || $openingHasCustomPoster) && !empty($openingPosterUrl) ? 'hidden' : '' }}"
                                               aria-hidden="true"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <input type="file"
                                                   id="openingPosterFile"
                                                   name="opening_poster_file"
                                                   class="hidden"
                                                   data-skip-global-validator="true"
                                                   accept="image/jpeg,image/png,image/webp">
                                            <button type="button"
                                                    onclick="document.getElementById('openingPosterFile')?.click()"
                                                    class="w-full min-h-[34px] px-3 py-1.5 rounded-lg border text-[12px] font-semibold transition flex items-center justify-center gap-1.5 hover:bg-neutral-50 cursor-pointer"
                                                    style="background-color: #FFFFFF; border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                                                <i class="fa-regular fa-image text-xs" aria-hidden="true"></i>
                                                <span>Ganti Poster Pembukaan</span>
                                            </button>
                                        </div>
                                    </div>
                                    <span id="openingPosterFileName" class="text-[11px] font-mono text-zinc-500 block truncate">
                                        {{ $openingPosterName ?: ($openingIsCustom ? 'Mengikuti frame video pembukaan kustom' : 'nucomu_opening_poster.jpg') }}
                                    </span>
                                    <p class="text-[11px] text-zinc-500 m-0">
                                        Tampil saat video masih dimuat atau gagal diputar. JPG/PNG/WebP &bull; Maks {{ $openingPosterLimitLabel }}.
                                    </p>
                                    @error('opening_poster_file')
                                        <p class="text-[11.5px] font-medium text-rose-600 m-0 flex items-center gap-1.5">
                                            <i class="fa-solid fa-circle-exclamation text-xs" aria-hidden="true"></i>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                </x-form-section>

                {{-- INDIKATOR PROGRES UNGGAH VIDEO REAL-TIME --}}
                <div id="openingUploadProgressWrap"
                     class="hidden p-3.5 sm:p-4 rounded-xl border bg-emerald-50/70 border-emerald-200 text-emerald-950 space-y-2 shadow-2xs">
                    <div class="flex items-center justify-between gap-2 text-[12.5px] font-semibold">
                        <span id="openingUploadProgressLabel" class="flex items-center gap-2 min-w-0 truncate">
                            <i class="fa-solid fa-cloud-arrow-up text-emerald-700" aria-hidden="true"></i>
                            <span>Menyiapkan unggahan...</span>
                        </span>
                        <span id="openingUploadProgressPct" class="font-mono text-emerald-800 shrink-0">0%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-emerald-200/75 overflow-hidden">
                        <div id="openingUploadProgressBar"
                             class="h-full rounded-full transition-all duration-150"
                             style="width: 0%; background-color: var(--admin-btn-primary-bg, #2F6B4F);"></div>
                    </div>
                </div>

                {{-- BARIS TOMBOL AKSI FORMULIR --}}
                <x-form-actions formId="openingForm"
                                saveText="Simpan perubahan"
                                cancelText="Batalkan"
                                unsavedMessage="Ada perubahan yang belum disimpan" />

            </form>
        </div>

        {{-- KOLOM CONTOH TAMPILAN WEBSITE (5 Kolom pada Desktop, Sticky) --}}
        <div class="lg:col-span-5 sticky top-20 space-y-4" id="openingPreviewCol">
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
                            Berubah saat Anda memilih video
                        </p>
                    </div>
                    <span class="text-[11.5px] font-semibold px-2 py-0.5 rounded-full"
                          style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">
                        Layar Penuh Pembukaan
                    </span>
                </div>

                {{-- Simulasi Layar Penuh Animasi Pembukaan --}}
                <div class="rounded-2xl overflow-hidden border relative select-none shadow-sm"
                     id="simOpeningCard"
                     style="background-color: #141210; color: #FAF7F2; border-color: var(--admin-border-card, #E6E8E4);">
                    <div class="relative aspect-[16/10] w-full overflow-hidden">
                        <video id="simOpeningVideo"
                               src="{{ $openingVideoUrl }}"
                               @if(!$openingIsCustom || $openingHasCustomPoster) poster="{{ $openingPosterUrl }}" @endif
                               autoplay muted loop playsinline preload="metadata"
                               class="w-full h-full object-cover object-center"></video>
                        <div class="absolute inset-0 bg-black/25 flex flex-col items-center justify-center pointer-events-none">
                            <span class="w-11 h-11 rounded-full border border-white/55 flex items-center justify-center text-[10px] font-bold tracking-widest text-[#FAF7F2]">
                                nu
                            </span>
                            <span class="text-[9px] font-semibold uppercase tracking-[0.26em] text-[#FAF7F2] mt-2">
                                NUCOMU CAFE
                            </span>
                        </div>
                        <div class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-black/55 backdrop-blur-xs text-[10px] font-semibold text-white/95 pointer-events-none">
                            Pembukaan (/) &bull; Layar Penuh
                        </div>
                        <div class="absolute bottom-2.5 right-2.5 px-2 py-0.5 rounded-full border border-white/25 bg-black/45 text-[8px] font-semibold uppercase tracking-widest text-white/90 pointer-events-none">
                            Lewati
                        </div>
                        <div class="absolute inset-x-0 bottom-2.5 flex flex-col items-center gap-1 pointer-events-none">
                            <span class="text-[7.5px] uppercase tracking-[0.2em] text-white/90 drop-shadow">Masuk ke Cerita Kami</span>
                            <span class="w-px h-3.5 bg-white/80"></span>
                        </div>
                    </div>
                </div>

                <p class="text-[12px] m-0 text-center" style="color: var(--admin-text-sub, #555D58);">
                    Tampilan di atas mensimulasikan panggung animasi pembukaan layar penuh saat pengunjung pertama kali membuka website (<code>/</code>).
                </p>
            </div>
        </div>

    </div>

</div>

<div id="openingPageConfig"
     class="hidden"
     data-max-video-bytes="{{ $openingLimitBytes }}"
     data-max-video-label="{{ $openingLimitLabel }}"
     data-max-poster-bytes="{{ $openingPosterLimitBytes }}"
     data-max-poster-label="{{ $openingPosterLimitLabel }}"
     data-reset-url="{{ route('admin.opening.reset') }}"
     data-chunk-upload-url="{{ route('admin.opening.media.chunk') }}"
     data-initial-video-url="{{ $openingVideoUrl }}"
     data-initial-video-name="{{ $openingVideoName }}"
     data-initial-is-custom="{{ $openingIsCustom ? 'true' : 'false' }}"
     data-initial-poster-url="{{ $openingPosterUrl }}"
     data-initial-poster-name="{{ $openingPosterName ?? '' }}"
     data-initial-has-custom-poster="{{ $openingHasCustomPoster ? 'true' : 'false' }}"></div>

@push('scripts')
<script src="{{ asset('js/admin-stage-media.js') }}?v={{ filemtime(public_path('js/admin-stage-media.js')) }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.NucomuStageMediaAdmin) return;
        window.NucomuStageMediaAdmin.init({
            configElementId: 'openingPageConfig',
            formId: 'openingForm',
            mediaLabel: 'video pembukaan',
            videoFieldName: 'opening_video_file',
            uploadIdFieldName: 'opening_video_upload_id',
            uploadStageLabel: 'Mengunggah video pembukaan',
            editorVideoId: 'openingVideoPreview',
            simVideoId: 'simOpeningVideo',
            fileNameId: 'openingVideoFileName',
            statusBadgeId: 'openingStatusBadge',
            posterPreviewId: 'openingPosterPreview',
            emptyIconId: 'openingPosterEmptyIcon',
            posterNameId: 'openingPosterFileName',
            posterStatusId: 'openingPosterStatus',
            videoInputId: 'openingVideoFile',
            posterInputId: 'openingPosterFile',
            resetBtnId: 'btnResetOpeningVideo',
            progressWrapId: 'openingUploadProgressWrap',
            progressLabelId: 'openingUploadProgressLabel',
            progressPctId: 'openingUploadProgressPct',
            progressBarId: 'openingUploadProgressBar',
            defaultVideoName: 'nucomu_opening_motion.mp4',
            defaultPosterName: 'nucomu_opening_poster.jpg',
            readyMessage: 'Video pembukaan siap diunggah. Klik "Simpan perubahan" untuk menerapkan ke website.',
            confirmText: 'Kembalikan video animasi pembukaan ke video bawaan Nucomu Cafe?',
            errorMessage: 'Gagal mengembalikan video pembukaan.',
            successMessage: 'Video animasi pembukaan dikembalikan ke bawaan.',
            savedFallbackMessage: 'Video Animasi Pembukaan berhasil diperbarui.',
        });
    });
</script>
@endpush
@endsection
