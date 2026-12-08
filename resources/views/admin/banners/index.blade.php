@extends('layouts.admin')

@section('title', 'Banner Utama Website — Nucomu Cafe')

@section('content')
<div class="space-y-5">

    {{-- Header Halaman --}}
    <x-page-header title="Banner Utama Website">
        <x-slot:actions>
            {{-- Tautan Teks Kecil "? Petunjuk" --}}
            <button type="button"
                    id="banner-help-panel-trigger"
                    class="admin-help-link btn-press"
                    aria-expanded="false"
                    aria-controls="banner-help-panel-content"
                    onclick="toggleHelpPanel('banner-help-panel')">
                <i class="fa-regular fa-circle-question text-[12.5px] shrink-0" aria-hidden="true"></i>
                <span class="toggle-label" data-open="Petunjuk" data-close="Tutup petunjuk">Petunjuk</span>
            </button>

            {{-- Tombol Lihat Website --}}
            <a href="{{ route('home') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="admin-btn-primary shadow-xs btn-press">
                <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                <span>Lihat Website</span>
            </a>
        </x-slot:actions>

        {{-- Panel Petunjuk --}}
        <x-slot:help>
            <x-help-panel id="banner-help-panel">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-7">
                    {{-- Bagian 1: Cara Mengelola Banner Utama --}}
                    <div class="space-y-2">
                        <h4 class="text-[13.5px] font-bold flex items-center gap-1.5" style="color: var(--admin-text-main);">
                            <i class="fa-solid fa-list-ol text-[11px] shrink-0" style="color: var(--admin-btn-primary-bg);"></i>
                            <span>Cara Mengatur Banner Utama</span>
                        </h4>
                        <ol class="list-decimal list-inside space-y-1.5 text-[13px] leading-relaxed" style="color: var(--admin-text-sub);">
                            <li>Kelima slide di halaman ini merupakan <strong class="font-semibold" style="color: var(--admin-text-main);">banner utama</strong> yang tampil di bagian paling atas beranda website.</li>
                            <li>Klik <strong class="font-semibold" style="color: var(--admin-text-main);">Sembunyikan</strong> pada slide yang sedang tidak ingin ditampilkan.</li>
                            <li>Klik <strong class="font-semibold" style="color: var(--admin-text-main);">Tampilkan</strong> kapan saja untuk memunculkan kembali slide ke halaman depan.</li>
                        </ol>
                    </div>

                    {{-- Bagian 2: Ketentuan Penayangan --}}
                    <div class="space-y-2">
                        <h4 class="text-[13.5px] font-bold flex items-center gap-1.5" style="color: var(--admin-text-main);">
                            <i class="fa-regular fa-lightbulb text-[11px] shrink-0" style="color: var(--admin-status-expiring-text);"></i>
                            <span>Ketentuan Penayangan</span>
                        </h4>
                        <ul class="space-y-1.5 text-[13px] leading-relaxed" style="color: var(--admin-text-sub);">
                            <li class="flex items-start gap-1.5">
                                <span class="inline-block w-1.5 h-1.5 rounded-full mt-1.5 shrink-0" style="background-color: var(--admin-status-active-bg-solid);"></span>
                                <span>Banner utama tampil baik di <strong class="font-semibold" style="color: var(--admin-text-main);">layar komputer maupun HP</strong> pada bagian hero beranda.</span>
                            </li>
                            <li class="flex items-start gap-1.5">
                                <span class="inline-block w-1.5 h-1.5 rounded-full mt-1.5 shrink-0" style="background-color: var(--admin-status-expiring-bg-solid);"></span>
                                <span>Minimal <strong class="font-semibold" style="color: var(--admin-text-main);">1 slide banner utama</strong> harus tetap aktif agar bagian atas website selalu tampil rapi.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </x-help-panel>
        </x-slot:help>
    </x-page-header>

    {{-- Ringkasan Singkat Status Banner Utama --}}
    <div class="flex flex-wrap items-center gap-2 text-[13px]">
        <span class="min-h-[34px] px-3.5 py-1.5 rounded-xl font-semibold flex items-center gap-1.5 shadow-2xs"
              style="background-color: var(--admin-chip-active-bg); color: var(--admin-chip-active-text);">
            <span>Total Banner Utama ({{ $totalSlidesCount }})</span>
        </span>
        <span class="min-h-[34px] px-3.5 py-1.5 rounded-xl font-medium border flex items-center gap-1.5"
              style="background-color: var(--admin-chip-inactive-bg); border-color: var(--admin-chip-inactive-border); color: var(--admin-chip-inactive-text);">
            <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--admin-status-active-bg-solid);"></span>
            <span>Tampil di Web ({{ $activeSlidesCount }})</span>
        </span>
        @if($hiddenSlidesCount > 0)
            <span class="min-h-[34px] px-3.5 py-1.5 rounded-xl font-medium border flex items-center gap-1.5"
                  style="background-color: var(--admin-chip-inactive-bg); border-color: var(--admin-chip-inactive-border); color: var(--admin-chip-inactive-text);">
                <span>Disembunyikan ({{ $hiddenSlidesCount }})</span>
            </span>
        @endif
    </div>

    {{-- Daftar 5 Banner Utama Website Nucomu Cafe --}}
    @if(!empty($builtInSlides))
        <div class="admin-card p-5 sm:p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 border-b" style="border-color: var(--admin-border-card);">
                <div class="space-y-0.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-bold" style="color: var(--admin-text-main);">
                            Banner Utama Website Nucomu Cafe ({{ count($builtInSlides) }} Slide)
                        </h2>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"
                              style="background-color: var(--admin-bg-active); border-color: var(--admin-border-card); color: var(--admin-text-sub);">
                            Tampil di Beranda
                        </span>
                    </div>
                    <p class="text-[12.5px]" style="color: var(--admin-text-sub);">
                        Lima slide hero utama yang ditampilkan di bagian paling atas halaman depan website. Pilih slide mana yang tampil atau disembunyikan.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 {{ count($builtInSlides) >= 5 ? 'xl:grid-cols-5' : 'xl:grid-cols-4' }} gap-3.5">
                @foreach($builtInSlides as $bSlide)
                    <div class="p-3.5 rounded-xl border flex flex-col justify-between gap-3 transition {{ empty($bSlide['is_enabled']) ? 'opacity-70' : '' }}"
                         style="background-color: var(--admin-bg-page); border-color: var(--admin-border-card);">
                        <div class="flex items-center gap-3">
                            <div class="w-16 h-16 rounded-xl overflow-hidden border shrink-0 flex items-center justify-center p-1.5"
                                 style="background-color: {{ $bSlide['bg_color'] ?? '#141414' }}; border-color: var(--admin-border-card);">
                                <img src="{{ asset($bSlide['product_image']) }}"
                                     alt="{{ $bSlide['admin_title'] ?? $bSlide['giant_headline'] }}"
                                     class="w-full h-full object-contain">
                            </div>
                            <div class="min-w-0 flex-1 space-y-0.5">
                                <span class="block text-[10px] font-semibold uppercase tracking-wider truncate" style="color: var(--admin-text-muted);">
                                    {{ $bSlide['label'] }}
                                </span>
                                <h3 class="text-[14px] font-bold truncate" style="color: var(--admin-text-main);">
                                    {{ $bSlide['admin_title'] ?? $bSlide['giant_headline'] }}
                                </h3>
                                <span class="inline-flex items-center gap-1 text-[11px]" style="color: var(--admin-text-sub);">
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                                    <span class="truncate">{{ $bSlide['cta_primary']['text'] ?? 'Lihat Menu' }} ({{ $bSlide['cta_primary']['url'] ?? '#menu' }})</span>
                                </span>
                            </div>
                        </div>

                        <div class="pt-2.5 border-t flex items-center justify-between gap-2" style="border-top-color: var(--admin-border-card);">
                            @if(!empty($bSlide['is_enabled']))
                                <span class="admin-status-badge status-active">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--admin-status-active-bg-solid);"></span>
                                    <span>Tampil di Web</span>
                                </span>
                            @else
                                <span class="admin-status-badge status-expired">
                                    <span>Disembunyikan</span>
                                </span>
                            @endif

                            <form action="{{ route('admin.banners.toggleBuiltIn', $bSlide['id']) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="admin-btn-secondary btn-press !h-[30px] !min-h-[30px] !px-2.5 !rounded-lg !text-[11.5px]">
                                    <i class="fa-solid {{ !empty($bSlide['is_enabled']) ? 'fa-eye-slash' : 'fa-eye' }} text-[10.5px]"></i>
                                    <span>{{ !empty($bSlide['is_enabled']) ? 'Sembunyikan' : 'Tampilkan' }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
