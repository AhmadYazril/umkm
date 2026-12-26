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
@php
    $cinematicVideoUrl = $aboutData['cinematic_video_url'] ?? asset('videos/nucomu_cafe_about_bg.mp4');
    $cinematicVideoName = $aboutData['cinematic_video_name'] ?? 'nucomu_cafe_about_bg.mp4';
    $cinematicIsCustom = (bool) ($aboutData['cinematic_is_custom'] ?? false);
    $cinematicPosterUrl = $aboutData['cinematic_poster_url'] ?? asset('images/nucomu/nucomu_about_poster.jpg');
    $cinematicPosterName = $aboutData['cinematic_poster_name'] ?? null;
    $cinematicHasCustomPoster = (bool) ($aboutData['cinematic_has_custom_poster'] ?? false);
    $cinematicLimitBytes = $cinematicVideoLimits['bytes'] ?? 209715200;
    $cinematicLimitLabel = $cinematicVideoLimits['formatted'] ?? '200 MB';
    $cinematicPosterLimitBytes = $cinematicPosterLimits['bytes'] ?? 209715200;
    $cinematicPosterLimitLabel = $cinematicPosterLimits['formatted'] ?? '200 MB';

    $defaultAboutLabel = 'OUR STORY / TENTANG KAMI';
    $defaultAboutTagline = 'Find your favorite taste.';
    $currentAboutLabel = old('about_label', $aboutData['about_label'] ?? $defaultAboutLabel);
    $currentAboutTagline = old('about_tagline', $aboutData['about_tagline'] ?? $defaultAboutTagline);

    $isLabelModified = trim((string) $currentAboutLabel) !== $defaultAboutLabel;
    $isTaglineModified = trim((string) $currentAboutTagline) !== $defaultAboutTagline;
    $hasExtraModified = $isLabelModified || $isTaglineModified;
    $hasExtraErrors = $errors->has('about_label') || $errors->has('about_tagline');
    $accordionOpen = $hasExtraErrors || $hasExtraModified;
@endphp

<div class="space-y-6 max-w-7xl mx-auto">

    {{-- 1. Header Halaman Standar --}}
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

        {{-- Panel Petunjuk Penggunaan --}}
        <x-slot name="help">
            <x-help-panel id="about-help-panel" :trigger="false">
                <div class="space-y-4">
                    <div>
                        <h3 class="text-[15px] font-bold tracking-tight" style="color: var(--admin-text-main, #1B1F1D); font-family: var(--font-heading);">
                            Panduan Mengelola Halaman Tentang Cafe
                        </h3>
                        <p class="text-[12.5px] mt-0.5" style="color: var(--admin-text-sub, #555D58);">
                            Halaman ini mengatur video cinematic layar penuh dan cerita pembuka Nucomu Cafe pada halaman depan (<code>/</code> &amp; <code>/about</code>).
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-1">
                        <div class="p-3 rounded-xl border bg-white space-y-1.5" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center"
                                  style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">1</span>
                            <div class="font-bold text-[13px]" style="color: var(--admin-text-main, #1B1F1D);">Video Cinematic 16:9</div>
                            <p class="text-[12px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Unggah video suasana kafe berasio landscape 16:9 sebagai latar belakang layar penuh beserta poster cadangan opsional.
                            </p>
                        </div>
                        <div class="p-3 rounded-xl border bg-white space-y-1.5" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center"
                                  style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">2</span>
                            <div class="font-bold text-[13px]" style="color: var(--admin-text-main, #1B1F1D);">Cerita Kafe</div>
                            <p class="text-[12px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Isi kalimat pembuka dan paragraf cerita kafe. Di website, pengunjung dapat menggulir paragraf cerita secara bertahap.
                            </p>
                        </div>
                        <div class="p-3 rounded-xl border bg-white space-y-1.5" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center"
                                  style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">+</span>
                            <div class="font-bold text-[13px]" style="color: var(--admin-text-main, #1B1F1D);">Pengaturan Tambahan</div>
                            <p class="text-[12px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Bersifat opsional. Buka bagian lipat ini jika ingin mengubah teks label di atas judul besar atau tagline SEO.
                            </p>
                        </div>
                        <div class="p-3 rounded-xl border bg-white space-y-1.5" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <span class="w-6 h-6 rounded-md font-bold text-xs flex items-center justify-center"
                                  style="background-color: var(--admin-bg-sidebar-active, #E6F0EA); color: var(--admin-btn-primary-bg, #2F6B4F);">3</span>
                            <div class="font-bold text-[13px]" style="color: var(--admin-text-main, #1B1F1D);">Simpan Perubahan</div>
                            <p class="text-[12px] leading-relaxed m-0" style="color: var(--admin-text-sub, #555D58);">
                                Klik tombol hijau "Simpan perubahan" di bawah formulir untuk langsung menerapkan video dan teks baru ke website.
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
                                <span class="font-semibold block" style="color: var(--admin-text-main, #1B1F1D);">Video Cinematic Utama:</span>
                                <span style="color: var(--admin-text-sub, #555D58);">Rasio disarankan 16:9 (landscape) &bull; Format: MP4, WebM, atau MOV &bull; Maksimal <strong>{{ $cinematicLimitLabel }}</strong> (berulang otomatis tanpa suara).</span>
                            </div>
                            <div>
                                <span class="font-semibold block" style="color: var(--admin-text-main, #1B1F1D);">Poster Cadangan (Opsional):</span>
                                <span style="color: var(--admin-text-sub, #555D58);">Format: JPG, PNG, atau WebP &bull; Rasio 16:9 &bull; Maksimal <strong>{{ $cinematicPosterLimitLabel }}</strong>.</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-[12px] pt-1"
                         style="color: var(--admin-text-sub, #555D58);">
                        <p class="m-0">
                            <strong>Tips Praktis:</strong> Gunakan tombol "Kembalikan ke bawaan" jika ingin mengembalikan video cinematic ke berkas awal Nucomu Cafe.
                        </p>
                        <p class="m-0 sm:text-right shrink-0">
                            <em>Jika tidak diubah, video &amp; teks bawaan Nucomu Cafe tetap tampil di website.</em>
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

                {{-- KARTU LANGKAH 1: Video Cinematic Halaman About --}}
                <x-form-section step="1"
                                title="Video Cinematic"
                                description="Atur video cinematic latar belakang layar penuh untuk halaman About (/ &amp; /about).">

                    {{-- Video Cinematic Utama Halaman About --}}
                    <div class="p-4 sm:p-5 rounded-2xl border space-y-4 shadow-xs"
                         id="cinematicVideoEditorCard"
                         style="background: linear-gradient(180deg, #F6FAF7 0%, #FFFFFF 100%); border-color: #C3DCD0;">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b"
                             style="border-color: #DCE8E1;">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 text-white"
                                      style="background-color: var(--admin-btn-primary-bg, #2F6B4F);">
                                    <i class="fa-solid fa-film text-xs" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-bold text-[14px]" style="color: var(--admin-text-main, #1B1F1D);">
                                            Video Cinematic Utama (Layar Penuh)
                                        </span>
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                            Sedang tampil di halaman About
                                        </span>
                                        <span id="cinematicStatusBadge"
                                              class="px-2 py-0.5 rounded text-[11px] font-medium {{ $cinematicIsCustom ? 'bg-amber-100 text-amber-900 border border-amber-200' : 'bg-zinc-100 text-zinc-700' }}">
                                            {{ $cinematicIsCustom ? 'Kustom' : 'Bawaan' }}
                                        </span>
                                    </div>
                                    <p class="text-[12px] m-0 mt-0.5" style="color: var(--admin-text-sub, #555D58);">
                                        Video latar layar penuh 16:9 pada halaman About (<code>/</code> &amp; <code>/about</code>). Berulang otomatis tanpa suara.
                                    </p>
                                </div>
                            </div>

                            <button type="button"
                                    id="btnResetCinematicVideo"
                                    class="text-[12px] font-medium text-emerald-800 hover:text-emerald-950 hover:underline flex items-center gap-1.5 transition cursor-pointer py-1 px-2 rounded hover:bg-emerald-50 focus:outline-none focus:ring-1 focus:ring-emerald-600"
                                    title="Kembalikan video cinematic About ke video bawaan kafe">
                                <i class="fa-solid fa-arrow-rotate-left text-[11px]" aria-hidden="true"></i>
                                <span>Kembalikan ke bawaan</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                            {{-- Preview Video 16:9 --}}
                            <div class="md:col-span-6 space-y-2">
                                <div class="w-full aspect-video rounded-xl overflow-hidden border bg-[#141210] relative shadow-inner">
                                    <video id="cinematicVideoPreview"
                                           src="{{ $cinematicVideoUrl }}"
                                           @if(!$cinematicIsCustom || $cinematicHasCustomPoster) poster="{{ $cinematicPosterUrl }}" @endif
                                           autoplay muted loop playsinline preload="metadata"
                                           class="w-full h-full object-cover"></video>
                                    <div class="absolute bottom-2 left-2 px-2 py-0.5 rounded-full bg-black/65 backdrop-blur-xs text-[10px] font-semibold text-white tracking-wide pointer-events-none">
                                        16:9 &bull; Loop Otomatis
                                    </div>
                                </div>
                                <div class="flex items-center justify-between gap-2 text-[11.5px]">
                                    <span id="cinematicVideoFileName" class="font-mono text-zinc-600 truncate" title="{{ $cinematicVideoName }}">
                                        {{ $cinematicVideoName }}
                                    </span>
                                    <span class="shrink-0 text-zinc-500">Maks {{ $cinematicLimitLabel }}</span>
                                </div>
                            </div>

                            {{-- Upload Video & Poster Cadangan --}}
                            <div class="md:col-span-6 space-y-3">
                                <div class="space-y-1.5">
                                    <label for="cinematicVideoFile" class="block text-[12.5px] font-semibold" style="color: var(--admin-text-main, #1B1F1D);">
                                        Ganti Video Cinematic
                                    </label>
                                    <input type="file"
                                           id="cinematicVideoFile"
                                           name="cinematic_video_file"
                                           class="hidden"
                                           data-skip-global-validator="true"
                                           accept="video/mp4,video/webm,video/quicktime,.mp4,.webm,.mov">
                                    <button type="button"
                                            onclick="document.getElementById('cinematicVideoFile')?.click()"
                                            class="w-full min-h-[38px] px-3.5 py-2 rounded-xl border text-[12.5px] font-semibold transition flex items-center justify-center gap-2 hover:bg-emerald-50 cursor-pointer"
                                            style="background-color: #FFFFFF; border-color: #2F6B4F; color: #164E33;">
                                        <i class="fa-solid fa-cloud-arrow-up text-xs" aria-hidden="true"></i>
                                        <span>Pilih Video Baru (MP4 / WebM / MOV)</span>
                                    </button>
                                    <p class="text-[11px] text-zinc-500 m-0 leading-relaxed">
                                        Rasio ideal <strong>landscape 16:9</strong> (1920&times;1080 atau 1280&times;720). Durasi 10&ndash;30 detik &bull; Maksimal <strong>{{ $cinematicLimitLabel }}</strong>.
                                    </p>
                                    @error('cinematic_video_file')
                                        <p class="text-[11.5px] font-medium text-rose-600 m-0 flex items-center gap-1.5">
                                            <i class="fa-solid fa-circle-exclamation text-xs" aria-hidden="true"></i>
                                            <span>{{ $message }}</span>
                                        </p>
                                    @enderror
                                </div>

                                <div class="pt-3 border-t space-y-1.5" style="border-color: #E6E8E4;">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="cinematicPosterFile" class="block text-[12.5px] font-semibold" style="color: var(--admin-text-main, #1B1F1D);">
                                            Poster Cadangan (Opsional)
                                        </label>
                                        <span id="cinematicPosterStatus" class="text-[10.5px] font-medium px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600">
                                            {{ $cinematicHasCustomPoster ? 'Kustom' : ($cinematicIsCustom ? 'Otomatis' : 'Bawaan') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-16 h-9 rounded-lg overflow-hidden border bg-neutral-900 shrink-0 flex items-center justify-center">
                                            <img id="cinematicPosterPreview"
                                                 src="{{ $cinematicPosterUrl }}"
                                                 alt="Poster Video About"
                                                 class="w-full h-full object-cover {{ (!$cinematicIsCustom || $cinematicHasCustomPoster) && !empty($cinematicPosterUrl) ? '' : 'hidden' }}">
                                            <i id="cinematicPosterEmptyIcon"
                                               class="fa-solid fa-film text-[11px] text-zinc-400 {{ (!$cinematicIsCustom || $cinematicHasCustomPoster) && !empty($cinematicPosterUrl) ? 'hidden' : '' }}"
                                               aria-hidden="true"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <input type="file"
                                                   id="cinematicPosterFile"
                                                   name="cinematic_poster_file"
                                                   class="hidden"
                                                   data-skip-global-validator="true"
                                                   accept="image/jpeg,image/png,image/webp">
                                            <button type="button"
                                                    onclick="document.getElementById('cinematicPosterFile')?.click()"
                                                    class="w-full min-h-[34px] px-3 py-1.5 rounded-lg border text-[12px] font-semibold transition flex items-center justify-center gap-1.5 hover:bg-neutral-50 cursor-pointer"
                                                    style="background-color: #FFFFFF; border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                                                <i class="fa-regular fa-image text-xs" aria-hidden="true"></i>
                                                <span>Ganti Poster</span>
                                            </button>
                                        </div>
                                    </div>
                                    <span id="cinematicPosterFileName" class="text-[11px] font-mono text-zinc-500 block truncate">
                                        {{ $cinematicPosterName ?: ($cinematicIsCustom ? 'Mengikuti frame video kustom (opsional)' : 'nucomu_about_poster.jpg') }}
                                    </span>
                                    <p class="text-[11px] text-zinc-500 m-0">
                                        Tampil saat video masih dimuat atau gagal diputar. JPG/PNG/WebP &bull; Maks {{ $cinematicPosterLimitLabel }}.
                                    </p>
                                    @error('cinematic_poster_file')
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

                {{-- KARTU LANGKAH 2: Cerita cafe --}}
                <x-form-section step="2"
                                title="Cerita cafe"
                                description="Tuliskan kalimat pembuka dan paragraf cerita mengenai suasana serta racikan Nucomu Cafe.">

                    {{-- 2a. Judul besar / kalimat pembuka --}}
                    <x-field for="cafe_story_headline"
                             label="Judul besar"
                             :required="true"
                             hint="Tampil tajam di baris pertama sisi kanan halaman About sebagai pembuka cerita kafe."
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
                               oninput="liveSyncText('simCinematicHeadline', this.value)"
                               class="w-full px-3.5 py-2 rounded-xl border text-[13.5px] font-bold transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)]"
                               style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                    </x-field>

                    {{-- 2b. Cerita cafe (paragraf 1) --}}
                    <x-field for="cafe_story_p1"
                             label="Cerita cafe (paragraf 1)"
                             :required="true"
                             hint="Paragraf pengantar filosofi ruang dan sajian kafe. Muncul bertahap saat pengunjung menggulir cerita."
                             recommendation="Saran: 2–3 kalimat (100–250 huruf)"
                             :defaultValue="'Nucomu Cafe menghadirkan ruang yang tenang dan nyaman di Tulungagung untuk menikmati kopi, dessert, makanan, serta waktu bersama orang-orang terdekat.'"
                             :counter="true"
                             :max="1500">
                        <textarea name="cafe_story_p1"
                                  id="cafe_story_p1"
                                  rows="3"
                                  required
                                  maxlength="1500"
                                  placeholder="Tuliskan cerita pembuka kafe Anda..."
                                  oninput="liveSyncText('simCinematicP1', this.value)"
                                  class="w-full px-3.5 py-2.5 rounded-xl border text-[13.5px] leading-relaxed transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] resize-none"
                                  style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">{{ old('cafe_story_p1', $aboutData['cafe_story_p1']) }}</textarea>
                    </x-field>

                    {{-- 2c. Cerita cafe (paragraf 2) --}}
                    <x-field for="cafe_story_p2"
                             label="Cerita cafe (paragraf 2)"
                             :required="false"
                             hint="Paragraf lanjutan mengenai estetika dan ketenangan suasana kafe."
                             recommendation="Saran: 2–3 kalimat (100–250 huruf) • Opsional"
                             :defaultValue="'Dengan paduan estetika monokrom hangat dan material alami, setiap sudut dirancang agar Anda dapat beristirahat sejenak dari kesibukan harian dan menikmati obrolan yang mengalir perlahan.'"
                             :counter="true"
                             :max="1500">
                        <textarea name="cafe_story_p2"
                                  id="cafe_story_p2"
                                  rows="3"
                                  maxlength="1500"
                                  placeholder="Tuliskan paragraf kedua cerita kafe (opsional)..."
                                  oninput="liveSyncText('simCinematicP2', this.value)"
                                  class="w-full px-3.5 py-2.5 rounded-xl border text-[13.5px] leading-relaxed transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] resize-none"
                                  style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">{{ old('cafe_story_p2', $aboutData['cafe_story_p2']) }}</textarea>
                    </x-field>

                    {{-- 2d. Cerita cafe (paragraf 3) --}}
                    <x-field for="cafe_story_p3"
                             label="Cerita cafe (paragraf 3)"
                             :required="false"
                             hint="Paragraf penutup opsional jika ingin menambahkan lanjutan cerita untuk digulir pengunjung."
                             recommendation="Saran: 1–2 kalimat (80–200 huruf) • Opsional"
                             :defaultValue="''"
                             :counter="true"
                             :max="1500">
                        <textarea name="cafe_story_p3"
                                  id="cafe_story_p3"
                                  rows="2"
                                  maxlength="1500"
                                  placeholder="Tuliskan paragraf penutup kafe Anda (opsional)..."
                                  oninput="liveSyncText('simCinematicP3', this.value)"
                                  class="w-full px-3.5 py-2.5 rounded-xl border text-[13.5px] leading-relaxed transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] resize-none"
                                  style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">{{ old('cafe_story_p3', $aboutData['cafe_story_p3'] ?? '') }}</textarea>
                    </x-field>
                </x-form-section>

                {{-- BAGIAN LIPAT (ACCORDION): Pengaturan tambahan --}}
                <div id="extraAccordionCard"
                     class="admin-card overflow-hidden border rounded-2xl transition-all shadow-xs {{ $hasExtraErrors ? 'about-card-error' : '' }}"
                     style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4);">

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

                    <div id="accordionExtraContent"
                         class="{{ $accordionOpen ? '' : 'hidden' }} px-4 sm:px-5 pb-5 pt-3 border-t space-y-5"
                         style="border-color: var(--admin-border-card, #E6E8E4);">

                        {{-- 1. Judul kecil di atas judul --}}
                        <x-field for="about_label"
                                 label="Judul kecil di atas judul"
                                 :required="true"
                                 hint="Tampil kecil di atas judul 'Selamat Datang di Cerita Kami'. Contoh: OUR STORY / TENTANG KAMI"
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
                                   oninput="liveSyncText('simCinematicLabel', this.value); checkExtraModifiedStatus();"
                                   class="w-full px-3.5 py-2 rounded-xl border text-[13.5px] font-semibold transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] uppercase tracking-wider {{ $errors->has('about_label') ? 'border-rose-400 bg-rose-50/20 about-input-error' : '' }}"
                                   style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                        </x-field>

                        {{-- 2. Tagline SEO / Meta About --}}
                        <div class="pt-4 border-t" style="border-color: var(--admin-border-card, #E6E8E4);">
                            <x-field for="about_tagline"
                                     label="Slogan / Tagline (SEO & Pembaca Layar)"
                                     :required="false"
                                     hint="Disematkan secara halus untuk deskripsi mesin pencari dan aksesibilitas."
                                     recommendation="Saran: 3–6 kata • Opsional"
                                     :defaultValue="'Find your favorite taste.'"
                                     :counter="true"
                                     :max="200">
                                <input type="text"
                                       name="about_tagline"
                                       id="about_tagline"
                                       value="{{ old('about_tagline', $aboutData['about_tagline'] ?? 'Find your favorite taste.') }}"
                                       maxlength="200"
                                       placeholder="Contoh: Find your favorite taste."
                                       oninput="checkExtraModifiedStatus()"
                                       class="w-full px-3.5 py-2 rounded-xl border text-[13.5px] italic font-semibold transition focus:outline-none focus:ring-2 focus:ring-[var(--admin-btn-primary-bg,#2F6B4F)] {{ $errors->has('about_tagline') ? 'border-rose-400 bg-rose-50/20 about-input-error' : '' }}"
                                       style="background-color: var(--admin-bg-card, #FFFFFF); border-color: var(--admin-border-card, #E6E8E4); color: var(--admin-text-main, #1B1F1D);">
                            </x-field>
                        </div>

                    </div>
                </div>

                {{-- INDKATOR PROGRES UNGGAH VIDEO REAL-TIME --}}
                <div id="aboutUploadProgressWrap"
                     class="hidden p-3.5 sm:p-4 rounded-xl border bg-emerald-50/70 border-emerald-200 text-emerald-950 space-y-2 shadow-2xs">
                    <div class="flex items-center justify-between gap-2 text-[12.5px] font-semibold">
                        <span id="aboutUploadProgressLabel" class="flex items-center gap-2 min-w-0 truncate">
                            <i class="fa-solid fa-cloud-arrow-up text-emerald-700" aria-hidden="true"></i>
                            <span>Menyiapkan unggahan...</span>
                        </span>
                        <span id="aboutUploadProgressPct" class="font-mono text-emerald-800 shrink-0">0%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-emerald-200/75 overflow-hidden">
                        <div id="aboutUploadProgressBar"
                             class="h-full rounded-full transition-all duration-150"
                             style="width: 0%; background-color: var(--admin-btn-primary-bg, #2F6B4F);"></div>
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
                        Layar Penuh About
                    </span>
                </div>

                {{-- Simulasi Layar Penuh Video Cinematic About --}}
                <div class="rounded-2xl overflow-hidden border relative select-none shadow-sm"
                     style="background-color: #141210; color: #FAF7F2; border-color: var(--admin-border-card, #E6E8E4);">
                    <div class="relative aspect-[16/10] w-full overflow-hidden">
                        <video id="simCinematicVideo"
                               src="{{ $cinematicVideoUrl }}"
                               @if(!$cinematicIsCustom || $cinematicHasCustomPoster) poster="{{ $cinematicPosterUrl }}" @endif
                               autoplay muted loop playsinline preload="metadata"
                               class="w-full h-full object-cover object-center"></video>

                        {{-- Mini Simulasi Navbar Transparan dengan Blur Background (NOC Centered Logo + Hamburger) --}}
                        <div class="absolute inset-x-0 top-0 px-3.5 py-2 grid grid-cols-3 items-center border-b border-white/15 backdrop-blur-md"
                             style="background-color: transparent; color: rgba(255,255,255,0.96);">
                            <span></span>
                            <span class="text-center text-[8px] font-bold tracking-widest uppercase">NUCOMU CAFE</span>
                            <span class="flex justify-end">
                                <span class="inline-flex flex-col gap-[2px] w-3">
                                    <span class="h-[1px] w-full block bg-white/95"></span>
                                    <span class="h-[1px] w-full block bg-white/95"></span>
                                    <span class="h-[1px] w-full block bg-white/95"></span>
                                </span>
                            </span>
                        </div>

                        <div class="absolute inset-x-0 bottom-0 p-4 flex items-end justify-between gap-3">
                            <div class="w-[44%] text-left min-w-0">
                                <span id="simCinematicLabel" class="block text-[7px] font-semibold uppercase tracking-[0.2em] truncate text-[#FAF7F2]/90">
                                    {{ $aboutData['about_label'] }}
                                </span>
                                <div class="text-[15px] font-medium leading-[1.06] mt-0.5 text-[#FAF7F2]" style="font-family: 'Cormorant Garamond', Georgia, serif;">
                                    Selamat Datang<br>di Cerita Kami
                                </div>
                            </div>
                            <div class="w-[52%] text-left min-w-0">
                                <div id="simCinematicHeadline" class="text-[11px] font-medium leading-tight line-clamp-2 text-[#FAF7F2]" style="font-family: 'Cormorant Garamond', Georgia, serif;">
                                    {{ $aboutData['cafe_story_headline'] }}
                                </div>
                                <p id="simCinematicP1" class="text-[8.5px] leading-snug line-clamp-2 mt-1 m-0 text-[#F5EFE8]/95" style="font-family: 'DM Sans', 'Manrope', sans-serif;">
                                    {{ $aboutData['cafe_story_p1'] }}
                                </p>
                                <p id="simCinematicP2" class="text-[8px] leading-snug line-clamp-1 mt-1 m-0 text-[#F0EAE2]/75 {{ empty($aboutData['cafe_story_p2']) ? 'hidden' : '' }}" style="font-family: 'DM Sans', 'Manrope', sans-serif;">
                                    {{ $aboutData['cafe_story_p2'] }}
                                </p>
                                <p id="simCinematicP3" class="text-[8px] leading-snug line-clamp-1 mt-0.5 m-0 text-[#E2DBD2]/60 {{ empty($aboutData['cafe_story_p3'] ?? '') ? 'hidden' : '' }}" style="font-family: 'DM Sans', 'Manrope', sans-serif;">
                                    {{ $aboutData['cafe_story_p3'] ?? '' }}
                                </p>
                                <div class="text-[8.5px] mt-2 opacity-90 text-[#FAF7F2]">
                                    Jelajahi Beranda Nucomu &rarr;
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="text-[12px] m-0 text-center" style="color: var(--admin-text-sub, #555D58);">
                    Tampilan di atas mensimulasikan halaman About layar penuh (<code>/</code>) dengan video latar dan cerita di sisi kanan.
                </p>
            </div>
        </div>

    </div>

</div>

<div id="aboutPageConfig"
     class="hidden"
     data-max-video-bytes="{{ $cinematicLimitBytes }}"
     data-max-video-label="{{ $cinematicLimitLabel }}"
     data-max-poster-bytes="{{ $cinematicPosterLimitBytes }}"
     data-max-poster-label="{{ $cinematicPosterLimitLabel }}"
     data-cinematic-max-bytes="{{ $cinematicLimitBytes }}"
     data-cinematic-max-label="{{ $cinematicLimitLabel }}"
     data-cinematic-poster-max-bytes="{{ $cinematicPosterLimitBytes }}"
     data-cinematic-poster-max-label="{{ $cinematicPosterLimitLabel }}"
     data-reset-url="{{ route('admin.about.cinematic.reset') }}"
     data-cinematic-reset-url="{{ route('admin.about.cinematic.reset') }}"
     data-chunk-upload-url="{{ route('admin.about.media.chunk') }}"
     data-initial-video-url="{{ $cinematicVideoUrl }}"
     data-initial-video-name="{{ $cinematicVideoName }}"
     data-initial-is-custom="{{ $cinematicIsCustom ? 'true' : 'false' }}"
     data-initial-poster-url="{{ $cinematicPosterUrl }}"
     data-initial-poster-name="{{ $cinematicPosterName ?? '' }}"
     data-initial-has-custom-poster="{{ $cinematicHasCustomPoster ? 'true' : 'false' }}"></div>

@push('scripts')
<script src="{{ asset('js/admin-stage-media.js') }}?v={{ filemtime(public_path('js/admin-stage-media.js')) }}"></script>
<script>
    function liveSyncText(targetId, value) {
        const el = document.getElementById(targetId);
        if (!el) return;
        el.textContent = value;

        if (targetId === 'simCinematicP2' || targetId === 'simCinematicP3') {
            el.classList.toggle('hidden', !(value && value.trim()));
        }
    }

    const defaultExtraValues = {
        about_label: 'OUR STORY / TENTANG KAMI',
        about_tagline: 'Find your favorite taste.'
    };

    function checkExtraModifiedStatus() {
        const labelVal = (document.getElementById('about_label')?.value || '').trim();
        const taglineVal = (document.getElementById('about_tagline')?.value || '').trim();

        const isModified = (
            labelVal !== defaultExtraValues.about_label ||
            taglineVal !== defaultExtraValues.about_tagline
        );

        const badge = document.getElementById('extraModifiedBadge');
        if (badge) {
            badge.classList.toggle('hidden', !isModified);
            badge.classList.toggle('inline-flex', isModified);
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
        content.classList.toggle('hidden', !isClosed);
        if (chevron) chevron.classList.toggle('rotate-180', isClosed);
        if (trigger) trigger.setAttribute('aria-expanded', isClosed ? 'true' : 'false');
        if (statusText) statusText.textContent = isClosed ? 'Tutup' : 'Buka';
    }

    function switchMobileViewTab(tab) {
        if (window.NucomuStageMediaAdmin) {
            window.NucomuStageMediaAdmin.switchMobileTab('aboutFormCol', 'aboutPreviewCol', tab);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const stageAdmin = window.NucomuStageMediaAdmin
            ? window.NucomuStageMediaAdmin.init({
                configElementId: 'aboutPageConfig',
                formId: 'aboutForm',
                mediaLabel: 'video cinematic',
                videoFieldName: 'cinematic_video_file',
                uploadIdFieldName: 'cinematic_video_upload_id',
                uploadStageLabel: 'Mengunggah video About',
                editorVideoId: 'cinematicVideoPreview',
                simVideoId: 'simCinematicVideo',
                fileNameId: 'cinematicVideoFileName',
                statusBadgeId: 'cinematicStatusBadge',
                posterPreviewId: 'cinematicPosterPreview',
                emptyIconId: 'cinematicPosterEmptyIcon',
                posterNameId: 'cinematicPosterFileName',
                posterStatusId: 'cinematicPosterStatus',
                videoInputId: 'cinematicVideoFile',
                posterInputId: 'cinematicPosterFile',
                resetBtnId: 'btnResetCinematicVideo',
                progressWrapId: 'aboutUploadProgressWrap',
                progressLabelId: 'aboutUploadProgressLabel',
                progressPctId: 'aboutUploadProgressPct',
                progressBarId: 'aboutUploadProgressBar',
                defaultVideoName: 'nucomu_cafe_about_bg.mp4',
                defaultPosterName: 'nucomu_about_poster.jpg',
                readyMessage: 'Video cinematic siap diunggah. Klik "Simpan perubahan" untuk menerapkan ke website.',
                confirmText: 'Kembalikan video cinematic halaman About ke video bawaan Nucomu Cafe?',
                errorMessage: 'Gagal mengembalikan video cinematic.',
                successMessage: 'Video cinematic dikembalikan ke bawaan.',
                savedFallbackMessage: 'Konten About berhasil diperbarui.',
            })
            : null;

        window.syncAllPreviews = function () {
            liveSyncText('simCinematicLabel', document.getElementById('about_label')?.value || '');
            liveSyncText('simCinematicHeadline', document.getElementById('cafe_story_headline')?.value || '');
            liveSyncText('simCinematicP1', document.getElementById('cafe_story_p1')?.value || '');
            liveSyncText('simCinematicP2', document.getElementById('cafe_story_p2')?.value || '');
            liveSyncText('simCinematicP3', document.getElementById('cafe_story_p3')?.value || '');
            checkExtraModifiedStatus();
            if (stageAdmin) {
                stageAdmin.restoreMediaFromSavedState();
            }
        };

        const form = document.getElementById('aboutForm');
        if (form) {
            form.addEventListener('input', checkExtraModifiedStatus);
            form.addEventListener('change', checkExtraModifiedStatus);

            form.addEventListener('invalid', function(e) {
                const content = document.getElementById('accordionExtraContent');
                if (content && content.contains(e.target) && content.classList.contains('hidden')) {
                    toggleExtraAccordion();
                }
            }, true);
        }

        checkExtraModifiedStatus();
    });
</script>
@endpush
@endsection
