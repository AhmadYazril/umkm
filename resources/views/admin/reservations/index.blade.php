@extends('layouts.admin')
@section('title', 'Reservasi — Nucomu Cafe')

@section('content')
<div class="space-y-6 max-w-[1360px] mx-auto pb-12 font-sans p-4 sm:p-6 xl:p-8">
    
    {{-- Header Section (Sederhana & Lega) --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E5ECE8]">
        <div>
            <h1 class="text-2xl font-extrabold text-[#1B1F1D] tracking-tight font-sans">
                Reservasi
            </h1>
            <p class="text-sm text-[#5F6368] mt-1 font-normal">
                Pelanggan mengisi formulir di website lalu dihubungi lewat WhatsApp.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('reservation') }}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="min-h-[44px] px-4 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-sm font-semibold text-[#1B1F1D] transition flex items-center gap-2 shadow-xs focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A]">
                <span>Lihat formulir di website</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#5F6368]" aria-hidden="true">
                    <path d="M15 3h6v6"/>
                    <path d="M10 14 21 3"/>
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- Feedback Alerts --}}
    @if(session('success'))
        <div id="flash-success" class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl text-sm flex items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-2.5">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-emerald-600 shrink-0" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup pemberitahuan" class="min-w-[44px] min-h-[44px] flex items-center justify-center text-emerald-700 hover:text-emerald-900 text-sm font-bold rounded-xl">✕</button>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-2xl text-sm space-y-1 shadow-xs" role="alert">
            <div class="flex items-center gap-2 font-bold mb-1">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-rose-600 shrink-0" aria-hidden="true">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <span>Terjadi kendala:</span>
            </div>
            @foreach($errors->all() as $err)
                <div class="pl-7">• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    {{-- Dua Tab: "Daftar Reservasi" dan "Pengaturan Formulir" --}}
    <div class="border-b border-[#E5ECE8] flex items-center gap-6 text-base font-bold" role="tablist">
        <button type="button" 
                id="tab-btn-daftar" 
                role="tab"
                aria-selected="{{ $tab === 'daftar' ? 'true' : 'false' }}"
                onclick="switchTab('daftar')" 
                class="min-h-[44px] pb-3 -mb-px flex items-center gap-2.5 border-b-2 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A] {{ $tab === 'daftar' ? 'border-[#1F6B4A] text-[#1F6B4A]' : 'border-transparent text-[#5F6368] hover:text-[#1B1F1D]' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
                <path d="m9 16 2 2 4-4"/>
            </svg>
            <span class="text-base font-bold">Daftar Reservasi</span>
            <span id="tab-badge-new" class="px-2.5 py-0.5 rounded-full text-[13px] font-mono font-bold transition-all {{ $newCount > 0 ? 'bg-amber-100 text-amber-900 border border-amber-200' : 'hidden' }}">
                {{ $newCount }}
            </span>
        </button>

        <button type="button" 
                id="tab-btn-pengaturan" 
                role="tab"
                aria-selected="{{ $tab === 'pengaturan' ? 'true' : 'false' }}"
                onclick="switchTab('pengaturan')" 
                class="min-h-[44px] pb-3 -mb-px flex items-center gap-2.5 border-b-2 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A] {{ $tab === 'pengaturan' ? 'border-[#1F6B4A] text-[#1F6B4A]' : 'border-transparent text-[#5F6368] hover:text-[#1B1F1D]' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
            <span class="text-base font-bold">Pengaturan Formulir</span>
        </button>
    </div>

    {{-- TAB PANE 1: DAFTAR RESERVASI --}}
    <div id="tab-pane-daftar" class="space-y-6 {{ $tab === 'pengaturan' ? 'hidden' : '' }}">
        
        {{-- Satu Kartu Ringkasan (Strip Lebar) --}}
        <div id="summary-strip-container">
            @if($newCount > 0)
                <div id="summary-strip-card" class="bg-white border border-[#E5ECE8] rounded-2xl p-5 sm:p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-baseline gap-3">
                        <span id="strip-new-count" class="text-3xl sm:text-4xl font-extrabold text-[#1B1F1D] font-mono leading-none">
                            {{ $newCount }}
                        </span>
                        <span class="text-sm sm:text-base font-semibold text-[#4A5568]">
                            reservasi perlu dibalas
                        </span>
                    </div>
                    <div class="text-sm text-[#5F6368] font-medium">
                        Total reservasi: <span id="strip-total-count" class="font-bold text-[#1B1F1D] font-mono">{{ $totalCount }}</span>
                    </div>
                </div>
            @else
                <div id="summary-strip-card" class="bg-[#E6F4EA] border border-[#CEEAD6] text-[#137333] px-5 py-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-2.5 text-sm sm:text-base font-bold">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-[#137333] shrink-0" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>Semua reservasi sudah dibalas.</span>
                    </div>
                    <div class="text-sm text-[#137333]/90 font-medium">
                        Total reservasi: <span id="strip-total-count" class="font-bold font-mono">{{ $totalCount }}</span>
                    </div>
                </div>
            @endif
        </div>

        {{-- Filter (Satu Baris, Sederhana) --}}
        <div class="bg-white border border-[#E5ECE8] p-3 sm:p-4 rounded-2xl shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            
            {{-- Segmented Control: Semua | Baru | Sudah dibalas --}}
            @php
                $isAllActive = $status === 'all' || ! in_array($status, ['baru', 'pending', 'sudah_dibalas', 'confirmed', 'completed'], true);
                $isBaruActive = in_array($status, ['baru', 'pending'], true);
                $isDibalasActive = in_array($status, ['sudah_dibalas', 'confirmed', 'completed'], true);
            @endphp
            <div class="inline-flex flex-wrap p-1 bg-[#F0F4F2] rounded-xl border border-[#E5ECE8] text-sm font-semibold shrink-0">
                <a href="{{ route('admin.reservations.index', ['tab' => 'daftar', 'status' => 'all', 'q' => $q, 'date_filter' => $dateFilter]) }}" 
                   role="button"
                   aria-pressed="{{ $isAllActive ? 'true' : 'false' }}"
                   class="min-h-[44px] px-4 py-2 rounded-lg flex items-center transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A] {{ $isAllActive ? 'bg-[#1F6B4A] text-white shadow-xs font-bold' : 'text-[#4A5568] hover:text-[#1B1F1D]' }}">
                    <span>Semua</span>
                    <span class="ml-1 text-[13px] opacity-95 font-mono font-bold">({{ $totalCount }})</span>
                </a>
                <a href="{{ route('admin.reservations.index', ['tab' => 'daftar', 'status' => 'baru', 'q' => $q, 'date_filter' => $dateFilter]) }}" 
                   role="button"
                   aria-pressed="{{ $isBaruActive ? 'true' : 'false' }}"
                   class="min-h-[44px] px-4 py-2 rounded-lg flex items-center transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A] {{ $isBaruActive ? 'bg-[#1F6B4A] text-white shadow-xs font-bold' : 'text-[#4A5568] hover:text-[#1B1F1D]' }}">
                    <span>Baru</span>
                    <span id="filter-badge-baru" class="ml-1 text-[13px] opacity-95 font-mono font-bold">({{ $newCount }})</span>
                </a>
                <a href="{{ route('admin.reservations.index', ['tab' => 'daftar', 'status' => 'sudah_dibalas', 'q' => $q, 'date_filter' => $dateFilter]) }}" 
                   role="button"
                   aria-pressed="{{ $isDibalasActive ? 'true' : 'false' }}"
                   class="min-h-[44px] px-4 py-2 rounded-lg flex items-center transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A] {{ $isDibalasActive ? 'bg-[#1F6B4A] text-white shadow-xs font-bold' : 'text-[#4A5568] hover:text-[#1B1F1D]' }}">
                    <span>Sudah dibalas</span>
                    <span id="filter-badge-dibalas" class="ml-1 text-[13px] opacity-95 font-mono font-bold">({{ $repliedCount }})</span>
                </a>
            </div>

            {{-- Search & Date Dropdown & Reset Filter --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1 max-w-2xl justify-end">
                
                {{-- Search Box (Auto Submit on Enter & Debounce) --}}
                <form id="search-filter-form" action="{{ route('admin.reservations.index') }}" method="GET" class="relative flex-1">
                    <input type="hidden" name="tab" value="daftar">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <input type="hidden" name="date_filter" value="{{ $dateFilter }}">
                    <div class="relative w-full">
                        <input type="text" 
                               name="q" 
                               id="reservation-search-input"
                               value="{{ $q }}" 
                               aria-label="Cari reservasi"
                               placeholder="Cari nama, WhatsApp, catatan..." 
                               class="w-full min-h-[44px] h-11 pl-10 pr-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="absolute left-3 top-1/2 -translate-y-1/2 text-[#5F6368]" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.3-4.3"/>
                        </svg>
                    </div>
                </form>

                {{-- Dropdown Jadwal --}}
                <form action="{{ route('admin.reservations.index') }}" method="GET" class="shrink-0">
                    <input type="hidden" name="tab" value="daftar">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <input type="hidden" name="q" value="{{ $q }}">
                    <select name="date_filter" 
                            aria-label="Filter jadwal reservasi"
                            onchange="this.form.submit()" 
                            class="w-full sm:w-auto min-h-[44px] h-11 px-3.5 py-2 leading-normal rounded-xl border border-[#E5ECE8] bg-white text-base font-semibold text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] cursor-pointer shadow-2xs">
                        <option value="all" {{ $dateFilter === 'all' ? 'selected' : '' }}>Semua jadwal</option>
                        <option value="today" {{ $dateFilter === 'today' ? 'selected' : '' }}>Hari ini</option>
                        <option value="upcoming" {{ $dateFilter === 'upcoming' ? 'selected' : '' }}>Akan datang</option>
                        <option value="past" {{ $dateFilter === 'past' ? 'selected' : '' }}>Sudah lewat</option>
                    </select>
                </form>

                {{-- Tombol Hapus Filter (Hanya muncul saat filter aktif) --}}
                @if($q !== '' || $status !== 'all' || $dateFilter !== 'all')
                    <a href="{{ route('admin.reservations.index', ['tab' => 'daftar']) }}" 
                       class="min-h-[44px] h-11 px-4 rounded-xl bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-bold transition flex items-center justify-center gap-1.5 shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A]" 
                       title="Hapus filter">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                            <path d="M3 3v5h5"/>
                        </svg>
                        <span>Hapus filter</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- DAFTAR KARTU RESERVASI --}}
        <div id="reservations-list-container" class="space-y-3.5">
            @forelse($reservations as $res)
                @php
                    $waData = $res->buildCustomerWhatsAppUrl($waGreetingTemplate);
                    $isBaru = ($res->display_status === 'baru');
                    $isDibalas = ($res->display_status === 'sudah_dibalas');
                    $isDibatalkan = ($res->display_status === 'dibatalkan');
                    $areaVal = $res->resolved_area_name;
                    $serviceVal = $res->resolved_package_name;
                    $drawerPayload = [
                        'id' => $res->id,
                        'name' => $res->name,
                        'phone' => $res->phone,
                        'date' => $res->date ? $res->date->toDateString() : null,
                        'formatted_date' => $res->formatted_date,
                        'time' => $res->time,
                        'formatted_time' => $res->formatted_time,
                        'guests' => $res->guests,
                        'notes' => $res->notes,
                        'status' => $res->status,
                        'form_data' => $res->form_data,
                        'area_name' => $areaVal,
                        'package_name' => $serviceVal,
                        'created_at' => $res->created_at ? $res->created_at->toIso8601String() : null,
                    ];
                @endphp

                {{-- Satu Kartu Per Reservasi (Responsif Desktop Baris & HP Kartu Bertumpuk) --}}
                <div id="reservation-card-{{ $res->id }}" 
                     class="bg-white border border-[#E5ECE8] rounded-2xl p-4 sm:p-5 shadow-sm transition-all relative overflow-hidden {{ $isBaru ? 'border-l-[4px] border-l-amber-400' : ($isDibalas ? 'border-l-[4px] border-l-emerald-500/80 bg-white/90 opacity-95' : 'border-l-[4px] border-l-gray-300 opacity-80') }}">
                    
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        
                        {{-- KIRI: Jadwal, Nama Pelanggan (18px/700), Jumlah Tamu & Area/Layanan --}}
                        <div class="lg:w-[310px] shrink-0 space-y-1.5">
                            <div class="text-sm font-semibold text-[#5F6368] flex items-center gap-1.5 font-mono">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-[#1F6B4A] shrink-0" aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                <span>{{ $res->schedule_text }}</span>
                            </div>

                            <h3 class="text-[18px] font-bold text-[#1B1F1D] leading-tight">
                                {{ $res->name ?: 'Pelanggan' }}
                            </h3>

                            <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                <span class="px-2.5 py-0.5 rounded-lg bg-[#F0F4F2] text-[13px] font-bold text-[#1B1F1D] font-mono">
                                    {{ $res->guests }} orang
                                </span>
                                @if($areaVal)
                                    <span class="px-2.5 py-0.5 rounded-lg bg-stone-100 text-stone-800 text-[13px] font-bold">
                                        {{ $areaVal }}
                                    </span>
                                @endif
                                @if($serviceVal)
                                    <span class="px-2.5 py-0.5 rounded-lg bg-emerald-50 text-emerald-800 text-[13px] font-bold">
                                        {{ $serviceVal }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- TENGAH: Ringkasan isi formulir 2 baris & Waktu Masuk --}}
                        <div class="flex-1 min-w-0 space-y-1.5 py-1 lg:py-0 border-t lg:border-t-0 border-[#E5ECE8] pt-3 lg:pt-0">
                            <div class="text-[15px] text-[#4A5568] leading-relaxed line-clamp-2">
                                @if($res->notes)
                                    <span class="font-semibold text-[#1B1F1D]">Catatan:</span> {{ $res->notes }}
                                @else
                                    <span class="text-[#5F6368]">Tidak ada catatan tambahan</span>
                                @endif
                            </div>

                            <div class="text-sm text-[#5F6368] flex items-center gap-1.5 pt-0.5">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                <span>{{ $res->created_time_human }}</span>
                            </div>
                        </div>

                        {{-- KANAN: Pill Status & Dua Tombol (Tinggi 48px) --}}
                        <div class="lg:w-[340px] shrink-0 flex flex-col items-stretch lg:items-end justify-between gap-3 border-t lg:border-t-0 border-[#E5ECE8] pt-3 lg:pt-0">
                            
                            {{-- Status Pill --}}
                            <div class="flex items-center justify-between lg:justify-end gap-3 w-full">
                                <div id="card-status-badge-{{ $res->id }}">
                                    @if($isBaru)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-bold bg-amber-100 text-amber-900 border border-amber-200">
                                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                            <span>Baru</span>
                                        </span>
                                    @elseif($isDibalas)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-200">
                                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                            <span>Sudah dibalas</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                            <span>Dibatalkan</span>
                                        </span>
                                    @endif
                                </div>

                                {{-- Link Toggle Cepat Status (Batalkan tanda / Tandai belum dibalas) --}}
                                <div id="card-toggle-wrap-{{ $res->id }}" class="text-right">
                                    @if($isDibalas)
                                        <button type="button" 
                                                data-res-id="{{ $res->id }}"
                                                onclick="toggleReservationStatus(Number(this.dataset.resId), 'pending')" 
                                                class="text-sm text-[#5F6368] hover:text-amber-800 underline font-medium cursor-pointer py-1 focus-visible:outline-2 focus-visible:outline-[#1F6B4A]">
                                            Batalkan tanda
                                        </button>
                                    @elseif($isBaru)
                                        <button type="button" 
                                                data-res-id="{{ $res->id }}"
                                                onclick="toggleReservationStatus(Number(this.dataset.resId), 'confirmed')" 
                                                class="text-sm text-[#5F6368] hover:text-[#1F6B4A] underline font-medium cursor-pointer py-1 focus-visible:outline-2 focus-visible:outline-[#1F6B4A]">
                                            Tandai sudah dibalas
                                        </button>
                                    @endif
                                </div>
                            </div>

                            {{-- Tombol Aksi: Buka WhatsApp (48px) & Lihat Isi Formulir (48px) --}}
                            <div class="flex flex-col sm:flex-row items-stretch gap-2.5 w-full">
                                {{-- Tombol Buka WhatsApp --}}
                                @if($waData['valid'])
                                    <button type="button" 
                                            data-res-id="{{ $res->id }}"
                                            data-wa-url="{{ $waData['url'] }}"
                                            onclick="openCustomerWhatsApp(Number(this.dataset.resId), this.dataset.waUrl)" 
                                            class="w-full sm:flex-1 h-12 min-h-[48px] px-4 rounded-xl bg-[#1F6B4A] hover:bg-[#185339] text-white text-sm font-bold flex items-center justify-center gap-2 shadow-xs transition btn-press shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A]">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                        </svg>
                                        <span class="truncate">Buka WhatsApp</span>
                                    </button>
                                @else
                                    <button type="button" 
                                            disabled 
                                            class="w-full sm:flex-1 h-12 min-h-[48px] px-3 rounded-xl bg-gray-100 text-gray-500 text-sm font-semibold flex flex-col items-center justify-center cursor-not-allowed shrink-0 border border-gray-200" 
                                            title="Nomor WhatsApp tidak valid">
                                        <span class="font-bold">Buka WhatsApp</span>
                                        <span class="text-[13px] text-rose-700 font-semibold">Nomor WhatsApp tidak valid</span>
                                    </button>
                                @endif

                                {{-- Tombol Lihat Isi Formulir --}}
                                <button type="button" 
                                        data-payload="{{ json_encode($drawerPayload) }}"
                                        onclick="openReservationDetailDrawer(JSON.parse(this.dataset.payload))" 
                                        class="w-full sm:flex-1 h-12 min-h-[48px] px-4 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-[#1B1F1D] text-sm font-bold flex items-center justify-center gap-2 transition btn-press shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A]">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0" aria-hidden="true">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <span class="truncate">Lihat Isi Formulir</span>
                                </button>
                            </div>

                        </div>

                    </div>
                </div>
            @empty
                @if($q !== '' || $status !== 'all' || $dateFilter !== 'all')
                    <div class="bg-white border border-[#E5ECE8] rounded-2xl p-10 text-center space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-[#F0F4F2] flex items-center justify-center mx-auto text-[#5F6368]">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/>
                                <path d="m21 21-4.3-4.3"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-[#1B1F1D] text-base">Tidak ada reservasi yang cocok.</h4>
                        <p class="text-sm text-[#5F6368]">Coba sesuaikan kata kunci pencarian atau filter status Anda.</p>
                        <div class="pt-2">
                            <a href="{{ route('admin.reservations.index', ['tab' => 'daftar']) }}" 
                               class="inline-flex items-center gap-1.5 min-h-[44px] px-5 py-2.5 rounded-xl bg-[#1F6B4A] text-white text-sm font-bold transition btn-press">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                                    <path d="M3 3v5h5"/>
                                </svg>
                                <span>Hapus filter</span>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="bg-white border border-[#E5ECE8] rounded-2xl p-12 text-center space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-[#F0F4F2] flex items-center justify-center mx-auto text-[#1F6B4A]">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-[#1B1F1D] text-lg">Belum ada reservasi.</h4>
                        <p class="text-sm text-[#5F6368] max-w-md mx-auto">Reservasi dari website akan muncul di sini.</p>
                    </div>
                @endif
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($reservations->hasPages())
            <div class="p-4 bg-white border border-[#E5ECE8] rounded-2xl">
                {{ $reservations->links() }}
            </div>
        @endif

    </div>

    {{-- TAB PANE 2: PENGATURAN FORMULIR --}}
    <div id="tab-pane-pengaturan" class="space-y-6 {{ $tab === 'pengaturan' ? '' : 'hidden' }}">
        
        {{-- Bagian 1: Nomor WhatsApp Tujuan & Pesan Awal --}}
        <div class="bg-white border border-[#E5ECE8] rounded-2xl p-5 sm:p-7 shadow-sm space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-[#E5ECE8]">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-200 text-[#1F6B4A] flex items-center justify-center shrink-0">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-[#1B1F1D] text-lg">Nomor WhatsApp tujuan</h2>
                        <p class="text-sm text-[#5F6368] mt-0.5">
                            Pesan formulir reservasi pelanggan dari website akan diarahkan ke nomor WhatsApp ini.
                        </p>
                    </div>
                </div>
                <div class="text-sm font-mono bg-[#F0F4F2] px-4 py-2 rounded-full border border-[#E5ECE8] text-[#1B1F1D] shrink-0">
                    Aktif: <strong class="text-[#1F6B4A] font-bold">+{{ $destinationWhatsapp }}</strong>
                </div>
            </div>

            <form action="{{ route('admin.reservations.whatsapp.update') }}" method="POST" onsubmit="return validateWhatsappSettingForm(event)" class="space-y-3 max-w-2xl" novalidate>
                @csrf
                <div>
                    <label for="whatsapp_number" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                        Nomor WhatsApp Cafe <span class="text-rose-600">*</span>
                    </label>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        <input type="text" 
                               name="whatsapp_number" 
                               id="whatsapp_number" 
                               value="{{ old('whatsapp_number', $destinationWhatsapp) }}" 
                               required
                               placeholder="Contoh: 081234567890 atau 6281234567890" 
                               class="flex-1 min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base font-mono text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
                        <button type="submit" class="min-h-[44px] h-11 px-6 rounded-xl bg-[#1F6B4A] hover:bg-[#185339] text-white text-sm font-bold transition btn-press shrink-0">
                            Simpan
                        </button>
                    </div>
                    <div id="whatsapp_number_error" role="alert" class="hidden mt-2 text-sm font-medium text-rose-800 bg-rose-50 border border-rose-200 rounded-xl px-3.5 py-2"></div>
                    <p class="text-sm text-[#5F6368] mt-1.5">
                        Awalan 08 akan otomatis diubah menjadi 628 agar langsung terhubung ke WhatsApp.
                    </p>
                </div>
            </form>

            {{-- Pesan Awal WhatsApp Template --}}
            <div class="pt-5 border-t border-[#E5ECE8] max-w-2xl space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label for="wa_template_input" class="block text-sm font-bold text-[#1B1F1D]">
                        Pesan awal WhatsApp (saat admin membalas pelanggan)
                    </label>
                    <form action="{{ route('admin.reservations.whatsapp.update') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="reset_template" value="1">
                        <button type="submit" class="min-h-[44px] px-3 text-sm text-[#5F6368] hover:text-[#1F6B4A] underline font-semibold rounded-lg">
                            Kembalikan ke bawaan
                        </button>
                    </form>
                </div>
                <form action="{{ route('admin.reservations.whatsapp.update') }}" method="POST" class="space-y-3">
                    @csrf
                    <textarea name="wa_template" 
                              id="wa_template_input" 
                              rows="3" 
                              oninput="updateWaTemplatePreview(this.value)"
                              placeholder="Kosongkan untuk memakai pesan bawaan..."
                              class="w-full p-3.5 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">{{ $waGreetingTemplate }}</textarea>
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-sm text-[#5F6368] leading-relaxed">
                            Variabel: <code class="font-bold text-[#1F6B4A]">{nama}</code>, <code class="font-bold text-[#1F6B4A]">{tanggal}</code>, <code class="font-bold text-[#1F6B4A]">{jam}</code>, <code class="font-bold text-[#1F6B4A]">{jumlah}</code>, <code class="font-bold text-[#1F6B4A]">{area}</code>, <code class="font-bold text-[#1F6B4A]">{paket}</code>
                        </div>
                        <button type="submit" class="min-h-[44px] h-11 px-5 rounded-xl bg-[#1F6B4A] text-white text-sm font-bold hover:bg-[#185339] transition shrink-0">
                            Simpan Pesan
                        </button>
                    </div>

                    {{-- Live Preview Pesan --}}
                    <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-xl text-sm space-y-1.5">
                        <span class="font-bold text-emerald-900 block text-sm">Pratinjau Hasil Pesan:</span>
                        <p id="wa_template_preview" class="text-emerald-950 font-normal leading-relaxed whitespace-pre-line"></p>
                    </div>
                </form>
            </div>
        </div>

        {{-- Bagian 2: Area Tempat (Di atas Kolom Formulir) --}}
        <div id="section-area-tempat" class="bg-white border border-[#E5ECE8] rounded-2xl p-5 sm:p-7 shadow-sm space-y-5 scroll-mt-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E5ECE8]">
                <div>
                    <h2 class="font-bold text-[#1B1F1D] text-lg">Area tempat</h2>
                    <p class="text-sm text-[#5F6368] mt-0.5">
                        Atur pilihan area tempat duduk beserta batas maksimal tamu per reservasi.
                    </p>
                </div>
                <button type="button" 
                        onclick="openNewAreaModal()" 
                        class="min-h-[48px] h-12 px-5 rounded-xl bg-[#1F6B4A] hover:bg-[#185339] text-white text-sm font-bold transition btn-press flex items-center justify-center gap-2 shadow-xs shrink-0">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>Tambah Area</span>
                </button>
            </div>

            <div class="space-y-3">
                @forelse($areas as $areaIdx => $area)
                    @php
                        $areaIsUsed = $area->isUsedInReservations();
                    @endphp
                    <div class="border border-[#E5ECE8] rounded-2xl p-4 sm:p-5 bg-white flex flex-col lg:flex-row lg:items-center justify-between gap-4 transition-all {{ !$area->is_active ? 'opacity-70 bg-[#F5F7F6]' : '' }}">
                        <div class="space-y-1.5 min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="px-2.5 py-0.5 rounded-lg bg-[#F0F4F2] text-[13px] font-bold font-mono text-[#1B1F1D]">
                                    #{{ $loop->iteration }}
                                </span>
                                <h3 class="text-base font-bold text-[#1B1F1D]">
                                    {{ $area->name }}
                                </h3>
                                <span class="px-3 py-0.5 rounded-full text-[13px] font-bold border {{ $area->max_guests ? 'bg-amber-50 text-amber-900 border-amber-200' : 'bg-stone-100 text-stone-700 border-stone-200' }}">
                                    {{ $area->capacity_label }}
                                </span>
                            </div>
                            @if($area->description)
                                <p class="text-sm text-[#5F6368]">{{ $area->description }}</p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            {{-- Urutan Naik / Turun --}}
                            <form action="{{ route('admin.reservations.areas.move', $area->id) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="direction" value="up">
                                <button type="submit" 
                                        @disabled($loop->first)
                                        aria-label="Naikkan urutan {{ $area->name }}"
                                        title="Naikkan urutan"
                                        class="min-w-[44px] min-h-[44px] h-11 w-11 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-[#1B1F1D] flex items-center justify-center transition disabled:opacity-40 disabled:cursor-not-allowed">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="m18 15-6-6-6 6"/>
                                    </svg>
                                </button>
                            </form>

                            <form action="{{ route('admin.reservations.areas.move', $area->id) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="direction" value="down">
                                <button type="submit" 
                                        @disabled($loop->last)
                                        aria-label="Turunkan urutan {{ $area->name }}"
                                        title="Turunkan urutan"
                                        class="min-w-[44px] min-h-[44px] h-11 w-11 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-[#1B1F1D] flex items-center justify-center transition disabled:opacity-40 disabled:cursor-not-allowed">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"/>
                                    </svg>
                                </button>
                            </form>

                            {{-- Toggle Aktif --}}
                            <form action="{{ route('admin.reservations.areas.toggle', $area->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="min-h-[44px] h-11 px-4 rounded-xl text-[13px] font-bold border transition {{ $area->is_active ? 'bg-emerald-50 text-emerald-900 border-emerald-200 hover:bg-emerald-100' : 'bg-stone-100 text-[#5F6368] border-stone-200 hover:bg-stone-200' }}">
                                    {{ $area->is_active ? '✓ Aktif' : 'Nonaktif' }}
                                </button>
                            </form>

                            {{-- Ubah Area --}}
                            <button type="button" 
                                    data-area="{{ json_encode($area) }}"
                                    onclick="openEditAreaModal(JSON.parse(this.dataset.area))" 
                                    aria-label="Ubah area {{ $area->name }}"
                                    class="min-h-[44px] h-11 px-4 rounded-xl bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-bold transition flex items-center gap-1.5">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                    <path d="m15 5 4 4"/>
                                </svg>
                                <span>Ubah</span>
                            </button>

                            {{-- Hapus (hanya bila belum dipakai reservasi) --}}
                            @if(! $areaIsUsed)
                                <button type="button" 
                                        data-destroy-url="{{ route('admin.reservations.areas.destroy', $area->id) }}"
                                        data-area-name="{{ $area->name }}"
                                        onclick="confirmDeleteArea(this.dataset.destroyUrl, this.dataset.areaName)" 
                                        aria-label="Hapus area {{ $area->name }}"
                                        class="min-h-[44px] h-11 px-4 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-sm font-bold transition flex items-center gap-1.5">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            @else
                                <span class="text-sm text-[#5F6368] px-2" title="Area yang sudah pernah dipakai reservasi hanya dapat dinonaktifkan.">Sudah dipakai</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-sm text-[#5F6368] border border-dashed border-[#E5ECE8] rounded-2xl">
                        Belum ada area tempat yang diatur. Klik "Tambah Area" untuk menambahkan.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Bagian 3: Kolom Formulir (Daftar Kartu Kolom + Baris Info Area & Paket) --}}
        <div id="section-kolom-formulir" class="bg-white border border-[#E5ECE8] rounded-2xl p-5 sm:p-7 shadow-sm space-y-5 scroll-mt-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E5ECE8]">
                <div>
                    <h2 class="font-bold text-[#1B1F1D] text-lg">Kolom formulir</h2>
                    <p class="text-sm text-[#5F6368] mt-0.5">
                        Susunan seluruh kolom formulir pelanggan di website sesuai urutan tampilannya.
                    </p>
                </div>
                <button type="button" 
                        onclick="openNewFieldModal()" 
                        class="min-h-[48px] h-12 px-5 rounded-xl bg-[#1F6B4A] hover:bg-[#185339] text-white text-sm font-bold transition btn-press flex items-center justify-center gap-2 shadow-xs shrink-0">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>Tambah Kolom Formulir</span>
                </button>
            </div>

            @php
                $areaRowInserted = false;
                $typeLabelMap = [
                    'text' => 'Teks singkat',
                    'tel' => 'Nomor WhatsApp / Telepon',
                    'number' => 'Angka',
                    'date' => 'Tanggal',
                    'time' => 'Jam',
                    'textarea' => 'Teks panjang',
                    'photo' => 'Unggah foto',
                    'checkbox' => 'Pilihan centang',
                ];
                $rowOrderCounter = 1;
            @endphp

            <div class="space-y-3">
                @foreach($fields as $f)
                    @if(! $areaRowInserted && in_array($f->field_key, ['notes', 'catatan', 'catatan_tambahan', 'catatan_khusus'], true))
                        {{-- Baris Informasi Read-Only: Area Tempat --}}
                        <div class="border border-[#E5ECE8] rounded-2xl p-4 sm:p-5 bg-[#F5F7F6]/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="px-2.5 py-0.5 rounded-lg bg-white border border-[#E5ECE8] text-[13px] font-bold font-mono text-[#1B1F1D]">
                                        #{{ $rowOrderCounter++ }}
                                    </span>
                                    <h3 class="text-base font-bold text-[#1B1F1D]">Area Tempat</h3>
                                    <span class="px-3 py-0.5 rounded-full text-[13px] font-bold bg-stone-200 text-stone-800">
                                        Pilihan kartu
                                    </span>
                                    <span class="px-3 py-0.5 rounded-full text-[13px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Wajib
                                    </span>
                                </div>
                                <p class="text-sm text-[#5F6368]">Diatur di bagian Area tempat</p>
                            </div>
                            <a href="#section-area-tempat" 
                               class="min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F0F4F2] text-sm font-bold text-[#1F6B4A] transition flex items-center justify-center gap-1.5 shrink-0">
                                <span>Atur di Area tempat</span>
                                <span aria-hidden="true">↑</span>
                            </a>
                        </div>
                        @php $areaRowInserted = true; @endphp
                    @endif

                    {{-- Regular Form Builder Field Card --}}
                    <div class="border border-[#E5ECE8] rounded-2xl p-4 sm:p-5 bg-white flex flex-col lg:flex-row lg:items-center justify-between gap-4 transition-all {{ !$f->is_active ? 'opacity-65 bg-[#F5F7F6]' : '' }}">
                        <div class="space-y-1.5 min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="px-2.5 py-0.5 rounded-lg bg-[#F0F4F2] text-[13px] font-bold font-mono text-[#1B1F1D]">
                                    #{{ $rowOrderCounter++ }}
                                </span>
                                <h3 class="text-base font-bold text-[#1B1F1D]">{{ $f->label }}</h3>
                                <span class="px-3 py-0.5 rounded-full text-[13px] font-bold bg-stone-100 text-stone-800 border border-stone-200">
                                    {{ $typeLabelMap[$f->type] ?? ucfirst($f->type) }}
                                </span>
                                @if($f->is_required)
                                    <span class="px-3 py-0.5 rounded-full text-[13px] font-bold text-rose-700 bg-rose-50 border border-rose-200">Wajib</span>
                                @else
                                    <span class="px-3 py-0.5 rounded-full text-[13px] font-bold text-[#5F6368] bg-stone-100 border border-stone-200">Opsional</span>
                                @endif
                            </div>

                            <div class="text-sm text-[#5F6368]">
                                @if($f->type === 'checkbox' && !empty($f->options))
                                    <span>Pilihan: {{ implode(', ', $f->options) }}</span>
                                @elseif($f->type === 'photo')
                                    <span>Format JPG, PNG, WebP (Maksimal 2 MB)</span>
                                @elseif($f->placeholder)
                                    <span>Contoh isian: {{ $f->placeholder }}</span>
                                @else
                                    <span>Tanpa teks contoh</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <form action="{{ route('admin.reservations.fields.toggle', $f->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="min-h-[44px] h-11 px-4 rounded-xl text-[13px] font-bold border transition {{ $f->is_active ? 'bg-emerald-50 text-emerald-900 border-emerald-200 hover:bg-emerald-100' : 'bg-stone-100 text-[#5F6368] border-stone-200 hover:bg-stone-200' }}">
                                    {{ $f->is_active ? '✓ Tampil di web' : 'Disembunyikan' }}
                                </button>
                            </form>

                            <button type="button" 
                                    data-field="{{ json_encode($f) }}"
                                    onclick="openEditFieldModal(JSON.parse(this.dataset.field))" 
                                    aria-label="Ubah kolom {{ $f->label }}"
                                    class="min-h-[44px] h-11 px-4 rounded-xl bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-bold transition flex items-center gap-1.5 btn-press">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                    <path d="m15 5 4 4"/>
                                </svg>
                                <span>Ubah</span>
                            </button>

                            <button type="button" 
                                    data-destroy-url="{{ route('admin.reservations.fields.destroy', $f->id) }}"
                                    data-field-label="{{ $f->label }}"
                                    onclick="confirmDeleteField(this.dataset.destroyUrl, this.dataset.fieldLabel)"
                                    aria-label="Hapus kolom {{ $f->label }}"
                                    class="min-h-[44px] h-11 px-4 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-sm font-bold transition flex items-center gap-1.5 btn-press">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M3 6h18"/>
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                </svg>
                                <span>Hapus</span>
                            </button>
                        </div>
                    </div>

                    @if(! $areaRowInserted && in_array($f->field_key, ['guests', 'guestCount', 'jumlah_tamu', 'tamu'], true))
                        {{-- Baris Informasi Read-Only: Area Tempat tepat setelah Jumlah Tamu --}}
                        <div class="border border-[#E5ECE8] rounded-2xl p-4 sm:p-5 bg-[#F5F7F6]/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="px-2.5 py-0.5 rounded-lg bg-white border border-[#E5ECE8] text-[13px] font-bold font-mono text-[#1B1F1D]">
                                        #{{ $rowOrderCounter++ }}
                                    </span>
                                    <h3 class="text-base font-bold text-[#1B1F1D]">Area Tempat</h3>
                                    <span class="px-3 py-0.5 rounded-full text-[13px] font-bold bg-stone-200 text-stone-800">
                                        Pilihan kartu
                                    </span>
                                    <span class="px-3 py-0.5 rounded-full text-[13px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Wajib
                                    </span>
                                </div>
                                <p class="text-sm text-[#5F6368]">Diatur di bagian Area tempat</p>
                            </div>
                            <a href="#section-area-tempat" 
                               class="min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F0F4F2] text-sm font-bold text-[#1F6B4A] transition flex items-center justify-center gap-1.5 shrink-0">
                                <span>Atur di Area tempat</span>
                                <span aria-hidden="true">↑</span>
                            </a>
                        </div>
                        @php $areaRowInserted = true; @endphp
                    @endif
                @endforeach

                @if(! $areaRowInserted)
                    <div class="border border-[#E5ECE8] rounded-2xl p-4 sm:p-5 bg-[#F5F7F6]/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="px-2.5 py-0.5 rounded-lg bg-white border border-[#E5ECE8] text-[13px] font-bold font-mono text-[#1B1F1D]">
                                    #{{ $rowOrderCounter++ }}
                                </span>
                                <h3 class="text-base font-bold text-[#1B1F1D]">Area Tempat</h3>
                                <span class="px-3 py-0.5 rounded-full text-[13px] font-bold bg-stone-200 text-stone-800">
                                    Pilihan kartu
                                </span>
                                <span class="px-3 py-0.5 rounded-full text-[13px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    Wajib
                                </span>
                            </div>
                            <p class="text-sm text-[#5F6368]">Diatur di bagian Area tempat</p>
                        </div>
                        <a href="#section-area-tempat" 
                           class="min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F0F4F2] text-sm font-bold text-[#1F6B4A] transition flex items-center justify-center gap-1.5 shrink-0">
                            <span>Atur di Area tempat</span>
                            <span aria-hidden="true">↑</span>
                        </a>
                    </div>
                @endif

                {{-- Baris Informasi Read-Only: Paket Acara --}}
                <div class="border border-[#E5ECE8] rounded-2xl p-4 sm:p-5 bg-[#F5F7F6]/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="px-2.5 py-0.5 rounded-lg bg-white border border-[#E5ECE8] text-[13px] font-bold font-mono text-[#1B1F1D]">
                                #{{ $rowOrderCounter++ }}
                            </span>
                            <h3 class="text-base font-bold text-[#1B1F1D]">Paket Acara</h3>
                            <span class="px-3 py-0.5 rounded-full text-[13px] font-bold bg-stone-200 text-stone-800">
                                Kategori &amp; paket
                            </span>
                            <span class="px-3 py-0.5 rounded-full text-[13px] font-bold text-[#5F6368] bg-white border border-[#E5ECE8]">
                                Opsional
                            </span>
                        </div>
                        <p class="text-sm text-[#5F6368]">Diatur di bagian Paket acara</p>
                    </div>
                    <a href="#section-paket-acara" 
                       class="min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F0F4F2] text-sm font-bold text-[#1F6B4A] transition flex items-center justify-center gap-1.5 shrink-0">
                        <span>Diatur di bagian Paket acara</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Bagian 4: Paket Acara (Kategori Acara & Daftar Paket Dekorasi) --}}
        <div id="section-paket-acara" class="bg-white border border-[#E5ECE8] rounded-2xl p-5 sm:p-7 shadow-sm space-y-6 scroll-mt-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E5ECE8]">
                <div>
                    <h2 class="font-bold text-[#1B1F1D] text-lg">Paket acara</h2>
                    <p class="text-sm text-[#5F6368] mt-0.5">
                        Atur kategori acara dan pilihan paket dekorasi yang tampil di modal &amp; halaman reservasi website.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button type="button"
                            onclick="openNewEventCategoryModal()"
                            class="min-h-[44px] h-11 px-4 rounded-xl bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-bold transition btn-press flex items-center justify-center gap-1.5">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        <span>Tambah Kategori</span>
                    </button>
                    <button type="button"
                            onclick="openNewEventPackageModal()"
                            class="min-h-[48px] h-12 px-5 rounded-xl bg-[#1F6B4A] hover:bg-[#185339] text-white text-sm font-bold transition btn-press flex items-center justify-center gap-2 shadow-xs">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        <span>Tambah Paket</span>
                    </button>
                </div>
            </div>

            {{-- Sub-bagian: Kategori Acara --}}
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-[#4A5568]">
                        Kategori Acara ({{ $eventCategories->count() }})
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @forelse($eventCategories as $cat)
                        <div class="border border-[#E5ECE8] rounded-2xl p-4 bg-[#F5F7F6]/60 flex flex-col justify-between gap-3 transition-all {{ !$cat->is_active ? 'opacity-65' : '' }}">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-lg bg-white border border-[#E5ECE8] text-[13px] font-bold font-mono text-[#1B1F1D]">
                                        #{{ $loop->iteration }}
                                    </span>
                                    <span class="material-symbols-outlined text-lg text-[#1F6B4A]" aria-hidden="true">{{ $cat->icon ?: 'celebration' }}</span>
                                    <h4 class="text-base font-bold text-[#1B1F1D]">{{ $cat->title }}</h4>
                                </div>
                                @if($cat->subtitle)
                                    <p class="text-xs font-medium text-[#5F6368]">{{ $cat->subtitle }}</p>
                                @endif
                                @if($cat->description)
                                    <p class="text-xs text-[#5F6368] leading-relaxed line-clamp-2">{{ $cat->description }}</p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-[#E5ECE8]">
                                <form action="{{ route('admin.reservations.eventCategories.toggle', $cat->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="min-h-[40px] h-10 px-3.5 rounded-xl text-xs font-bold border transition {{ $cat->is_active ? 'bg-emerald-50 text-emerald-900 border-emerald-200 hover:bg-emerald-100' : 'bg-stone-100 text-[#5F6368] border-stone-200 hover:bg-stone-200' }}">
                                        {{ $cat->is_active ? '✓ Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>

                                <button type="button"
                                        data-category="{{ json_encode($cat) }}"
                                        onclick="openEditEventCategoryModal(JSON.parse(this.dataset.category))"
                                        aria-label="Ubah kategori {{ $cat->name }}"
                                        class="min-h-[40px] h-10 px-3.5 rounded-xl bg-white border border-[#E5ECE8] hover:bg-[#E5ECE8]/60 text-[#1B1F1D] text-xs font-bold transition flex items-center gap-1.5">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                        <path d="m15 5 4 4"/>
                                    </svg>
                                    <span>Ubah</span>
                                </button>

                                <button type="button"
                                        data-destroy-url="{{ route('admin.reservations.eventCategories.destroy', $cat->id) }}"
                                        data-cat-title="{{ $cat->title }}"
                                        onclick="confirmDeleteEventCategory(this.dataset.destroyUrl, this.dataset.catTitle)"
                                        aria-label="Hapus kategori {{ $cat->name }}"
                                        class="min-h-[40px] h-10 px-3.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition flex items-center gap-1.5">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full p-5 text-center text-sm text-[#5F6368] border border-dashed border-[#E5ECE8] rounded-2xl">
                            Belum ada kategori acara. Klik "Tambah Kategori" untuk menambahkan.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Sub-bagian: Daftar Paket Dekorasi --}}
            <div class="space-y-3 pt-2 border-t border-[#E5ECE8]">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-[#4A5568]">
                        Daftar Paket Dekorasi ({{ $eventPackages->count() }})
                    </h3>
                </div>

                <div class="space-y-3">
                    @forelse($eventPackages as $pkg)
                        @php
                            $pkgPayload = [
                                'id' => $pkg->id,
                                'category_id' => $pkg->category_id,
                                'code' => $pkg->code,
                                'name' => $pkg->name,
                                'price' => $pkg->price,
                                'price_label' => $pkg->price_label,
                                'badge' => $pkg->badge,
                                'description' => $pkg->description,
                                'highlights' => $pkg->highlight_list,
                            ];
                        @endphp
                        <div class="border border-[#E5ECE8] rounded-2xl p-4 sm:p-5 bg-white flex flex-col lg:flex-row lg:items-center justify-between gap-4 transition-all {{ !$pkg->is_active ? 'opacity-65 bg-[#F5F7F6]' : '' }}">
                            <div class="space-y-2 min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-lg bg-[#F0F4F2] text-[13px] font-bold font-mono text-[#1B1F1D]">
                                        #{{ $loop->iteration }}
                                    </span>
                                    <h4 class="text-base font-bold text-[#1B1F1D]">{{ $pkg->name }}</h4>
                                    <span class="px-3 py-0.5 rounded-full text-[13px] font-bold bg-emerald-50 text-emerald-900 border border-emerald-200 font-mono">
                                        {{ $pkg->display_price }} ({{ $pkg->formatted_price }})
                                    </span>
                                    @if($pkg->badge)
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200">
                                            {{ $pkg->badge }}
                                        </span>
                                    @endif
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200">
                                        {{ $pkg->category ? 'Khusus: ' . $pkg->category->name : 'Semua Kategori' }}
                                    </span>
                                </div>

                                @if($pkg->description)
                                    <p class="text-sm text-[#5F6368] leading-relaxed">{{ $pkg->description }}</p>
                                @endif

                                @if(!empty($pkg->highlight_list))
                                    <div class="flex flex-wrap gap-1.5 pt-0.5">
                                        @foreach($pkg->highlight_list as $hl)
                                            <span class="text-xs px-2.5 py-0.5 rounded-lg bg-[#F5F7F6] text-[#4A5568] border border-[#E5ECE8] font-medium">
                                                • {{ $hl }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                {{-- Urutan Naik / Turun --}}
                                <form action="{{ route('admin.reservations.eventPackages.move', $pkg->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit"
                                            @disabled($loop->first)
                                            aria-label="Naikkan urutan {{ $pkg->name }}"
                                            title="Naikkan urutan"
                                            class="min-w-[44px] min-h-[44px] h-11 w-11 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-[#1B1F1D] flex items-center justify-center transition disabled:opacity-40 disabled:cursor-not-allowed">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="m18 15-6-6-6 6"/>
                                        </svg>
                                    </button>
                                </form>

                                <form action="{{ route('admin.reservations.eventPackages.move', $pkg->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit"
                                            @disabled($loop->last)
                                            aria-label="Turunkan urutan {{ $pkg->name }}"
                                            title="Turunkan urutan"
                                            class="min-w-[44px] min-h-[44px] h-11 w-11 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-[#1B1F1D] flex items-center justify-center transition disabled:opacity-40 disabled:cursor-not-allowed">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="m6 9 6 6 6-6"/>
                                        </svg>
                                    </button>
                                </form>

                                {{-- Toggle Aktif --}}
                                <form action="{{ route('admin.reservations.eventPackages.toggle', $pkg->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="min-h-[44px] h-11 px-4 rounded-xl text-[13px] font-bold border transition {{ $pkg->is_active ? 'bg-emerald-50 text-emerald-900 border-emerald-200 hover:bg-emerald-100' : 'bg-stone-100 text-[#5F6368] border-stone-200 hover:bg-stone-200' }}">
                                        {{ $pkg->is_active ? '✓ Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>

                                {{-- Ubah Paket --}}
                                <button type="button"
                                        data-package="{{ json_encode($pkgPayload) }}"
                                        onclick="openEditEventPackageModal(JSON.parse(this.dataset.package))"
                                        aria-label="Ubah paket {{ $pkg->name }}"
                                        class="min-h-[44px] h-11 px-4 rounded-xl bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-bold transition flex items-center gap-1.5 btn-press">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                        <path d="m15 5 4 4"/>
                                    </svg>
                                    <span>Ubah</span>
                                </button>

                                {{-- Hapus Paket --}}
                                <button type="button"
                                        data-destroy-url="{{ route('admin.reservations.eventPackages.destroy', $pkg->id) }}"
                                        data-pkg-name="{{ $pkg->name }}"
                                        onclick="confirmDeleteEventPackage(this.dataset.destroyUrl, this.dataset.pkgName)"
                                        aria-label="Hapus paket {{ $pkg->name }}"
                                        class="min-h-[44px] h-11 px-4 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-sm font-bold transition flex items-center gap-1.5 btn-press">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-[#5F6368] border border-dashed border-[#E5ECE8] rounded-2xl">
                            Belum ada paket acara yang ditambahkan. Klik "Tambah Paket" untuk menambahkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>

{{-- DRAWER: LIHAT ISI FORMULIR RESERVASI (Slide-in Right on Desktop & Bottom Sheet on HP) --}}
<div id="drawer-reservation-detail" 
     class="fixed inset-0 z-50 overflow-hidden hidden" 
     aria-labelledby="drawer-customer-name" 
     role="dialog" 
     aria-modal="true">
    
    {{-- Backdrop --}}
    <div id="drawer-backdrop" 
         onclick="closeReservationDetailDrawer()" 
         class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity opacity-0 duration-300"></div>

    <div class="fixed inset-x-0 bottom-0 sm:inset-y-0 sm:left-auto sm:right-0 max-w-full flex items-end sm:items-stretch pl-0 sm:pl-10">
        <div id="drawer-panel" 
             class="w-full max-h-[90vh] rounded-t-3xl sm:rounded-none sm:max-h-none sm:h-full sm:w-screen sm:max-w-[480px] bg-white shadow-2xl flex flex-col transform translate-y-full sm:translate-y-0 sm:translate-x-full transition-transform duration-300 ease-in-out font-sans">
            
            {{-- Drawer Header --}}
            <div class="px-5 py-4 border-b border-[#E5ECE8] flex items-center justify-between shrink-0 bg-[#F5F7F6]/50 rounded-t-3xl sm:rounded-none">
                <div>
                    <span class="text-sm font-semibold text-[#5F6368] block mb-0.5">Rincian Formulir Reservasi</span>
                    <h3 id="drawer-customer-name" class="text-xl font-bold text-[#1B1F1D]">
                        Detail Pelanggan
                    </h3>
                </div>
                <button type="button" 
                        id="drawer-close-btn"
                        aria-label="Tutup panel rincian reservasi"
                        onclick="closeReservationDetailDrawer()" 
                        class="min-w-[44px] min-h-[44px] w-11 h-11 rounded-full bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] flex items-center justify-center text-base font-bold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A]">
                    ✕
                </button>
            </div>

            {{-- Drawer Body (Scrollable) --}}
            <div class="overflow-y-auto flex-1 p-5 sm:p-6 space-y-5">
                
                {{-- Status & Waktu Masuk --}}
                <div class="flex items-center justify-between gap-3 p-4 bg-[#F0F4F2] rounded-xl border border-[#E5ECE8]">
                    <div class="space-y-1">
                        <span class="text-sm text-[#5F6368] font-medium block">Status Reservasi</span>
                        <div id="drawer-status-badge"></div>
                    </div>
                    <div class="text-right space-y-1">
                        <span class="text-sm text-[#5F6368] font-medium block">Waktu Pengisian</span>
                        <span id="drawer-created-at" class="text-sm font-bold text-[#1B1F1D] font-mono block">-</span>
                    </div>
                </div>

                {{-- Nomor WhatsApp Customer dengan Tombol Salin --}}
                <div class="space-y-1.5">
                    <span class="text-sm font-bold text-[#1B1F1D]">Kontak WhatsApp Pelanggan</span>
                    <div class="flex items-center justify-between p-3 bg-white border border-[#E5ECE8] rounded-xl shadow-2xs gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="text-[#1F6B4A] shrink-0" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                            <span id="drawer-phone-text" class="font-mono text-base font-bold text-[#1B1F1D] truncate">-</span>
                        </div>
                        <button type="button" 
                                onclick="copyDrawerPhone()" 
                                id="btn-copy-phone"
                                class="min-h-[44px] h-11 px-3.5 rounded-lg bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0 focus-visible:outline-2 focus-visible:outline-[#1F6B4A]">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                                <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                            </svg>
                            <span id="copy-btn-text">Salin</span>
                        </button>
                    </div>
                </div>

                {{-- Rincian Jadwal & Tamu --}}
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="p-3.5 bg-[#F5F7F6] rounded-xl border border-[#E5ECE8]">
                        <span class="text-sm text-[#5F6368] font-bold block mb-0.5">Jadwal Kedatangan</span>
                        <span id="drawer-date-time" class="font-bold text-[#1B1F1D] text-sm font-mono">-</span>
                    </div>
                    <div class="p-3.5 bg-[#F5F7F6] rounded-xl border border-[#E5ECE8]">
                        <span class="text-sm text-[#5F6368] font-bold block mb-0.5">Jumlah Tamu</span>
                        <span id="drawer-guests" class="font-bold text-[#1B1F1D] text-sm font-mono">-</span>
                    </div>
                </div>

                {{-- SEMUA Kolom Formulir Dinamis dari Form Builder --}}
                <div class="space-y-2 pt-2 border-t border-[#E5ECE8]">
                    <span class="text-sm font-bold text-[#1B1F1D] block">
                        Isian Lengkap Formulir Website
                    </span>
                    <div class="border border-[#E5ECE8] rounded-2xl overflow-hidden divide-y divide-[#E5ECE8] bg-white">
                        <div id="drawer-dynamic-fields-container" class="divide-y divide-[#E5ECE8]">
                            {{-- Diinjeksi otomatis via JavaScript --}}
                        </div>
                    </div>
                </div>

                {{-- Catatan Tambahan --}}
                <div id="drawer-notes-box" class="p-4 bg-[#F5F7F6] border border-[#E5ECE8] rounded-xl space-y-1">
                    <span class="font-bold text-[#1B1F1D] block text-sm">Catatan Khusus:</span>
                    <p id="drawer-notes-text" class="text-base text-[#1B1F1D] leading-relaxed whitespace-pre-line font-normal">-</p>
                </div>

            </div>

            {{-- Sticky Drawer Footer --}}
            <div class="p-4 border-t border-[#E5ECE8] bg-white flex items-center justify-between gap-3 shrink-0">
                <button type="button" 
                        id="drawer-wa-btn" 
                        class="h-12 min-h-[48px] flex-1 rounded-xl bg-[#1F6B4A] hover:bg-[#185339] text-white text-sm font-bold flex items-center justify-center gap-2 shadow-xs transition btn-press focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A]">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                    </svg>
                    <span>Buka WhatsApp</span>
                </button>

                <button type="button" 
                        id="drawer-delete-btn" 
                        class="h-12 min-h-[48px] px-4 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-sm font-bold flex items-center justify-center gap-1.5 transition btn-press shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-600">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 6h18"/>
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                    </svg>
                    <span>Hapus reservasi</span>
                </button>
            </div>

        </div>
    </div>
</div>

{{-- MODAL TAMBAH / EDIT AREA TEMPAT --}}
<div id="modal-area-builder" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 hidden opacity-0 transition-opacity duration-200 font-sans" role="dialog" aria-modal="true" aria-labelledby="area-modal-title">
    <div class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-7 shadow-2xl border border-[#E5ECE8] relative max-h-[90vh] flex flex-col" onclick="event.stopPropagation()">
        
        <div class="flex items-center justify-between pb-4 border-b border-[#E5ECE8] shrink-0">
            <div>
                <span class="text-sm font-semibold text-[#5F6368] block mb-0.5">Area Tempat</span>
                <h3 id="area-modal-title" class="text-lg font-bold text-[#1B1F1D]">Tambah Area Baru</h3>
            </div>
            <button type="button" onclick="closeAreaModal()" aria-label="Tutup jendela area" class="min-w-[44px] min-h-[44px] w-11 h-11 rounded-full bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] flex items-center justify-center text-base font-bold transition">
                ✕
            </button>
        </div>

        <form id="area-modal-form" action="{{ route('admin.reservations.areas.store') }}" method="POST" class="overflow-y-auto flex-1 py-4 space-y-4 pr-1">
            @csrf

            <div>
                <label for="modal-area-name" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Nama Area <span class="text-rose-600">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       id="modal-area-name" 
                       required 
                       placeholder="Contoh: Indoor (AC & Working Space)" 
                       class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
            </div>

            <div>
                <label for="modal-area-description" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Keterangan Singkat (Opsional)
                </label>
                <input type="text" 
                       name="description" 
                       id="modal-area-description" 
                       placeholder="Contoh: Area dalam ruangan ber-AC dengan stopkontak" 
                       class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
            </div>

            <div>
                <label for="modal-area-max-guests" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Kapasitas Maksimal Tamu per Reservasi
                </label>
                <input type="number" 
                       name="max_guests" 
                       id="modal-area-max-guests" 
                       min="1" 
                       step="1"
                       placeholder="Kosongkan jika tanpa batas" 
                       class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base font-mono text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
                <p class="text-sm text-[#5F6368] mt-1.5">
                    Isi angka (misal 12) untuk membatasi jumlah tamu per pemesanan, atau kosongkan bila tanpa batas.
                </p>
            </div>

            <div class="pt-4 border-t border-[#E5ECE8] flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="closeAreaModal()" class="min-h-[44px] h-11 px-5 rounded-xl bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-bold transition">
                    Batal
                </button>
                <button type="submit" id="area-modal-submit-btn" class="min-h-[44px] h-11 px-6 rounded-xl bg-[#1F6B4A] hover:bg-[#185339] text-white text-sm font-bold transition btn-press">
                    Simpan Area
                </button>
            </div>
        </form>

    </div>
</div>

{{-- MODAL TAMBAH / EDIT KOLOM FORM BUILDER --}}
<div id="modal-field-builder" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 hidden opacity-0 transition-opacity duration-200 font-sans" role="dialog" aria-modal="true" aria-labelledby="builder-modal-title">
    <div class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-7 shadow-2xl border border-[#E5ECE8] relative max-h-[90vh] flex flex-col" onclick="event.stopPropagation()">
        
        <div class="flex items-center justify-between pb-4 border-b border-[#E5ECE8] shrink-0">
            <div>
                <span class="text-sm font-semibold text-[#5F6368] block mb-0.5">Kolom Formulir</span>
                <h3 id="builder-modal-title" class="text-lg font-bold text-[#1B1F1D]">Tambah Kolom Formulir Baru</h3>
            </div>
            <button type="button" onclick="closeFieldModal()" aria-label="Tutup jendela kolom formulir" class="min-w-[44px] min-h-[44px] w-11 h-11 rounded-full bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] flex items-center justify-center text-base font-bold transition">
                ✕
            </button>
        </div>

        <form id="builder-modal-form" action="{{ route('admin.reservations.fields.store') }}" method="POST" class="overflow-y-auto flex-1 py-4 space-y-4 pr-1">
            @csrf

            <div>
                <label for="modal-field-label" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Judul Kolom <span class="text-rose-600">*</span>
                </label>
                <input type="text" 
                       name="label" 
                       id="modal-field-label" 
                       required 
                       placeholder="Contoh: Pilihan Kursi Bayi, Foto Acuan Dekorasi" 
                       class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="modal-field-type" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                        Jenis Isian <span class="text-rose-600">*</span>
                    </label>
                    <select name="type" 
                            id="modal-field-type" 
                            onchange="handleFieldTypeChange(this.value)"
                            required
                            class="w-full min-h-[44px] h-11 px-3 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base font-semibold text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] cursor-pointer">
                        <option value="text">Teks singkat</option>
                        <option value="tel">Nomor telepon / WA</option>
                        <option value="number">Angka</option>
                        <option value="date">Tanggal</option>
                        <option value="time">Waktu / Jam</option>
                        <option value="textarea">Teks panjang</option>
                        <option value="photo">Unggah foto</option>
                        <option value="checkbox">Pilihan centang</option>
                    </select>
                </div>

                <div>
                    <label for="modal-field-order" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                        Urutan Tampilan
                    </label>
                    <input type="number" 
                           name="sort_order" 
                           id="modal-field-order" 
                           placeholder="Otomatis" 
                           class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base font-mono text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
                </div>
            </div>

            <div id="wrapper-field-placeholder">
                <label for="modal-field-placeholder" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Contoh Isian
                </label>
                <input type="text" 
                       name="placeholder" 
                       id="modal-field-placeholder" 
                       placeholder="Contoh: Khanzahamida" 
                       class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
            </div>

            <div id="wrapper-field-checkbox" class="hidden space-y-1.5">
                <label for="modal-field-options" class="block text-sm font-bold text-[#1B1F1D]">
                    Daftar Pilihan Centang <span class="text-rose-600">*</span>
                </label>
                <p class="text-sm text-[#5F6368]">Tuliskan minimal 2 pilihan, satu opsi per baris:</p>
                <textarea name="checkbox_options" 
                          id="modal-field-options" 
                          rows="4" 
                          placeholder="Pilihan 1&#10;Pilihan 2&#10;Pilihan 3" 
                          class="w-full p-3 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base font-mono text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors"></textarea>
            </div>

            <div id="wrapper-field-photo-info" class="hidden p-3.5 bg-amber-50/70 border border-amber-200 rounded-xl text-sm text-amber-900 leading-relaxed">
                📸 Format foto diterima adalah JPG, PNG, atau WebP (Maksimal 2 MB).
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-3 min-h-[44px] cursor-pointer">
                    <input type="checkbox" 
                           name="is_required" 
                           id="modal-field-required" 
                           value="1" 
                           class="w-5 h-5 rounded text-[#1F6B4A] border-stone-300 focus:ring-[#1F6B4A]">
                    <span class="text-sm font-bold text-[#1B1F1D]">Kolom ini wajib diisi oleh pelanggan</span>
                </label>
            </div>

            <div class="pt-4 border-t border-[#E5ECE8] flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="closeFieldModal()" class="min-h-[44px] h-11 px-5 rounded-xl bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-bold transition">
                    Batal
                </button>
                <button type="submit" id="builder-modal-submit-btn" class="min-h-[44px] h-11 px-6 rounded-xl bg-[#1F6B4A] hover:bg-[#185339] text-white text-sm font-bold transition btn-press">
                    Simpan Kolom
                </button>
            </div>
        </form>

    </div>
</div>

{{-- MODAL TAMBAH / EDIT KATEGORI ACARA --}}
<div id="modal-event-category-builder" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 hidden opacity-0 transition-opacity duration-200 font-sans" role="dialog" aria-modal="true" aria-labelledby="event-category-modal-title">
    <div class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-7 shadow-2xl border border-[#E5ECE8] relative max-h-[90vh] flex flex-col" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-4 border-b border-[#E5ECE8] shrink-0">
            <div>
                <span class="text-sm font-semibold text-[#5F6368] block mb-0.5">Paket Acara</span>
                <h3 id="event-category-modal-title" class="text-lg font-bold text-[#1B1F1D]">Tambah Kategori Acara</h3>
            </div>
            <button type="button" onclick="closeEventCategoryModal()" aria-label="Tutup jendela kategori acara" class="min-w-[44px] min-h-[44px] w-11 h-11 rounded-full bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] flex items-center justify-center text-base font-bold transition">
                ✕
            </button>
        </div>

        <form id="event-category-modal-form" action="{{ route('admin.reservations.eventCategories.store') }}" method="POST" class="overflow-y-auto flex-1 py-4 space-y-4 pr-1">
            @csrf

            <div>
                <label for="modal-cat-name" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Nama Kategori <span class="text-rose-600">*</span>
                </label>
                <input type="text"
                       name="name"
                       id="modal-cat-name"
                       required
                       placeholder="Contoh: Bridal, Birthday, Anniversary"
                       class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
            </div>

            <div>
                <label for="modal-cat-title" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Judul Tampilan di Website (Opsional)
                </label>
                <input type="text"
                       name="title"
                       id="modal-cat-title"
                       placeholder="Contoh: Paket Acara Bridal"
                       class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
            </div>

            <div>
                <label for="modal-cat-subtitle" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Subjudul Singkat (Opsional)
                </label>
                <input type="text"
                       name="subtitle"
                       id="modal-cat-subtitle"
                       placeholder="Contoh: Bridal Shower & Intimate Party"
                       class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
            </div>

            <div>
                <label for="modal-cat-icon" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Ikon Kategori
                </label>
                <select name="icon"
                        id="modal-cat-icon"
                        class="w-full min-h-[44px] h-11 px-3 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base font-semibold text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] cursor-pointer">
                    <option value="favorite">Hati / Bridal (favorite)</option>
                    <option value="cake">Kue / Ulang Tahun (cake)</option>
                    <option value="celebration">Perayaan / Pesta (celebration)</option>
                    <option value="groups">Komunitas / Gathering (groups)</option>
                    <option value="star">Spesial / VIP (star)</option>
                </select>
            </div>

            <div>
                <label for="modal-cat-description" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Deskripsi Singkat (Tampil di bagian Layanan Beranda)
                </label>
                <textarea name="description"
                          id="modal-cat-description"
                          rows="2"
                          placeholder="Tuliskan penjelasan singkat kategori acara ini..."
                          class="w-full p-3 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors"></textarea>
            </div>

            <div class="pt-4 border-t border-[#E5ECE8] flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="closeEventCategoryModal()" class="min-h-[44px] h-11 px-5 rounded-xl bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-bold transition">
                    Batal
                </button>
                <button type="submit" id="event-category-modal-submit-btn" class="min-h-[44px] h-11 px-6 rounded-xl bg-[#1F6B4A] hover:bg-[#185339] text-white text-sm font-bold transition btn-press">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH / EDIT PAKET DEKORASI --}}
<div id="modal-event-package-builder" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 hidden opacity-0 transition-opacity duration-200 font-sans" role="dialog" aria-modal="true" aria-labelledby="event-package-modal-title">
    <div class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-7 shadow-2xl border border-[#E5ECE8] relative max-h-[90vh] flex flex-col" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-4 border-b border-[#E5ECE8] shrink-0">
            <div>
                <span class="text-sm font-semibold text-[#5F6368] block mb-0.5">Paket Dekorasi Acara</span>
                <h3 id="event-package-modal-title" class="text-lg font-bold text-[#1B1F1D]">Tambah Paket Acara Baru</h3>
            </div>
            <button type="button" onclick="closeEventPackageModal()" aria-label="Tutup jendela paket acara" class="min-w-[44px] min-h-[44px] w-11 h-11 rounded-full bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] flex items-center justify-center text-base font-bold transition">
                ✕
            </button>
        </div>

        <form id="event-package-modal-form" action="{{ route('admin.reservations.eventPackages.store') }}" method="POST" class="overflow-y-auto flex-1 py-4 space-y-4 pr-1">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label for="modal-pkg-name" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                        Nama Paket <span class="text-rose-600">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           id="modal-pkg-name"
                           required
                           placeholder="Contoh: Paket Dekorasi A"
                           class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
                </div>
                <div>
                    <label for="modal-pkg-code" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                        Kode (Opsional)
                    </label>
                    <input type="text"
                           name="code"
                           id="modal-pkg-code"
                           maxlength="20"
                           placeholder="A / B / C"
                           class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base font-mono text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="modal-pkg-price" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                        Harga (Rp) <span class="text-rose-600">*</span>
                    </label>
                    <input type="number"
                           name="price"
                           id="modal-pkg-price"
                           min="0"
                           step="1000"
                           required
                           placeholder="Contoh: 35000"
                           class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base font-mono text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
                </div>
                <div>
                    <label for="modal-pkg-price-label" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                        Label Harga Singkat
                    </label>
                    <input type="text"
                           name="price_label"
                           id="modal-pkg-price-label"
                           placeholder="Otomatis, mis. 35K"
                           class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base font-mono text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="modal-pkg-category-id" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                        Berlaku untuk Kategori
                    </label>
                    <select name="category_id"
                            id="modal-pkg-category-id"
                            class="w-full min-h-[44px] h-11 px-3 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base font-semibold text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] cursor-pointer">
                        <option value="">Semua Kategori Acara</option>
                        @foreach($eventCategories as $catOption)
                            <option value="{{ $catOption->id }}">{{ $catOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="modal-pkg-badge" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                        Label Badge (Opsional)
                    </label>
                    <input type="text"
                           name="badge"
                           id="modal-pkg-badge"
                           placeholder="Contoh: Essential, Populer, Best Value"
                           class="w-full min-h-[44px] h-11 px-4 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors">
                </div>
            </div>

            <div>
                <label for="modal-pkg-description" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Deskripsi Paket
                </label>
                <textarea name="description"
                          id="modal-pkg-description"
                          rows="2"
                          placeholder="Contoh: Dekorasi meja, lilin, dipinjami korek, lettering ucapan"
                          class="w-full p-3 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-base text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors"></textarea>
            </div>

            <div>
                <label for="modal-pkg-highlights" class="block text-sm font-bold text-[#1B1F1D] mb-1.5">
                    Poin Fasilitas Paket (1 poin per baris)
                </label>
                <textarea name="highlights_text"
                          id="modal-pkg-highlights"
                          rows="3"
                          placeholder="Dekorasi Meja&#10;Lilin & Korek&#10;Lettering Ucapan"
                          class="w-full p-3 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] text-sm font-mono text-[#1B1F1D] placeholder-[#5F6368] focus:outline-none focus:border-[#1F6B4A] focus:bg-white transition-colors"></textarea>
            </div>

            <div class="pt-4 border-t border-[#E5ECE8] flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="closeEventPackageModal()" class="min-h-[44px] h-11 px-5 rounded-xl bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-bold transition">
                    Batal
                </button>
                <button type="submit" id="event-package-modal-submit-btn" class="min-h-[44px] h-11 px-6 rounded-xl bg-[#1F6B4A] hover:bg-[#185339] text-white text-sm font-bold transition btn-press">
                    Simpan Paket
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS --}}
<div id="modal-delete-confirm" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 hidden opacity-0 transition-opacity duration-200 font-sans" role="dialog" aria-modal="true" aria-labelledby="delete-confirm-title">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-[#E5ECE8] text-center space-y-4 font-sans" onclick="event.stopPropagation()">
        <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center mx-auto">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                <line x1="12" y1="9" x2="12" y2="13"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
        </div>
        <div>
            <h3 class="font-bold text-[#1B1F1D] text-lg" id="delete-confirm-title">Konfirmasi Hapus</h3>
            <p class="text-sm text-[#5F6368] mt-1.5 leading-relaxed" id="delete-confirm-message">
                Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak bisa dibatalkan.
            </p>
        </div>
        <form id="delete-confirm-form" method="POST" class="flex items-center justify-center gap-2.5 pt-2">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteConfirmModal()" class="min-h-[44px] h-11 px-5 rounded-xl bg-[#F0F4F2] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-bold transition">
                Batal
            </button>
            <button type="submit" class="min-h-[44px] h-11 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold transition btn-press">
                Ya, hapus
            </button>
        </form>
    </div>
</div>

{{-- TOAST NOTIFICATION CONTAINER --}}
<div id="toast-container" class="fixed bottom-5 right-5 z-50 pointer-events-none space-y-2"></div>

<div id="reservationPageConfig"
     class="hidden"
     data-wa-greeting="{{ $waGreetingTemplate }}"></div>

{{-- JAVASCRIPT LOGIC --}}
<script>
    const csrfToken = '{{ csrf_token() }}';
    const waGreetingTemplate = document.getElementById('reservationPageConfig')?.dataset.waGreeting || '';

    // 1. Tab Switching & URL Sync
    function switchTab(tab) {
        const paneDaftar = document.getElementById('tab-pane-daftar');
        const panePengaturan = document.getElementById('tab-pane-pengaturan');
        const btnDaftar = document.getElementById('tab-btn-daftar');
        const btnPengaturan = document.getElementById('tab-btn-pengaturan');

        if (tab === 'pengaturan') {
            paneDaftar.classList.add('hidden');
            panePengaturan.classList.remove('hidden');
            btnDaftar.setAttribute('aria-selected', 'false');
            btnPengaturan.setAttribute('aria-selected', 'true');
            btnDaftar.className = 'min-h-[44px] pb-3 -mb-px flex items-center gap-2.5 border-b-2 border-transparent text-[#5F6368] hover:text-[#1B1F1D] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A]';
            btnPengaturan.className = 'min-h-[44px] pb-3 -mb-px flex items-center gap-2.5 border-b-2 border-[#1F6B4A] text-[#1F6B4A] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A]';
            const url = new URL(window.location);
            url.searchParams.set('tab', 'pengaturan');
            window.history.replaceState({}, '', url);
        } else {
            panePengaturan.classList.add('hidden');
            paneDaftar.classList.remove('hidden');
            btnPengaturan.setAttribute('aria-selected', 'false');
            btnDaftar.setAttribute('aria-selected', 'true');
            btnPengaturan.className = 'min-h-[44px] pb-3 -mb-px flex items-center gap-2.5 border-b-2 border-transparent text-[#5F6368] hover:text-[#1B1F1D] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A]';
            btnDaftar.className = 'min-h-[44px] pb-3 -mb-px flex items-center gap-2.5 border-b-2 border-[#1F6B4A] text-[#1F6B4A] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A]';
            const url = new URL(window.location);
            url.searchParams.set('tab', 'daftar');
            window.history.replaceState({}, '', url);
        }
    }

    // 2. Debounced Search (300ms)
    let searchDebounceTimer = null;
    const searchInput = document.getElementById('reservation-search-input');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(() => {
                document.getElementById('search-filter-form').submit();
            }, 350);
        });
    }

    // 3. Open WhatsApp & Mark as "Sudah dibalas" via AJAX
    function openCustomerWhatsApp(id, waUrl) {
        // Open WhatsApp in new tab immediately
        window.open(waUrl, '_blank', 'noopener,noreferrer');

        // Update status asynchronously to 'confirmed' (Sudah dibalas)
        toggleReservationStatus(id, 'confirmed', true);
    }

    // 4. Toggle Status (Baru <-> Sudah dibalas) via AJAX
    function toggleReservationStatus(id, targetStatus, fromWaClick = false) {
        fetch(`/admin/reservasi/${id}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ status: targetStatus })
        })
        .then(response => {
            if (!response.ok) throw new Error('Network error');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Update Card UI
                const card = document.getElementById(`reservation-card-${id}`);
                const badgeEl = document.getElementById(`card-status-badge-${id}`);
                const toggleWrap = document.getElementById(`card-toggle-wrap-${id}`);

                if (targetStatus === 'confirmed') {
                    if (card) {
                        card.classList.remove('border-l-amber-400');
                        card.classList.add('border-l-emerald-500/80', 'bg-white/95');
                    }
                    if (badgeEl) {
                        badgeEl.innerHTML = `
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-200">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                <span>Sudah dibalas</span>
                            </span>
                        `;
                    }
                    if (toggleWrap) {
                        toggleWrap.innerHTML = `
                            <button type="button" 
                                    onclick="toggleReservationStatus(${id}, 'pending')" 
                                    class="text-sm text-[#5F6368] hover:text-amber-800 underline font-medium cursor-pointer py-1">
                                Batalkan tanda
                            </button>
                        `;
                    }
                } else if (targetStatus === 'pending') {
                    if (card) {
                        card.classList.remove('border-l-emerald-500/80', 'bg-white/95');
                        card.classList.add('border-l-amber-400');
                    }
                    if (badgeEl) {
                        badgeEl.innerHTML = `
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-bold bg-amber-100 text-amber-900 border border-amber-200">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                <span>Baru</span>
                            </span>
                        `;
                    }
                    if (toggleWrap) {
                        toggleWrap.innerHTML = `
                            <button type="button" 
                                    onclick="toggleReservationStatus(${id}, 'confirmed')" 
                                    class="text-sm text-[#5F6368] hover:text-[#1F6B4A] underline font-medium cursor-pointer py-1">
                                Tandai sudah dibalas
                            </button>
                        `;
                    }
                }

                // Update counts on top summary strip and filter pills
                updateSummaryCounts(data.new_count, data.replied_count, data.total_count);
            }
        })
        .catch(err => {
            console.error(err);
            if (fromWaClick) {
                showToast('Status belum tersimpan, namun WhatsApp tetap terbuka.', 'warning');
            } else {
                showToast('Gagal mengubah status. Silakan coba lagi.', 'error');
            }
        });
    }

    function updateSummaryCounts(newCount, repliedCount, totalCount) {
        // Tab badge
        const tabBadge = document.getElementById('tab-badge-new');
        if (tabBadge) {
            tabBadge.innerText = newCount;
            if (newCount > 0) {
                tabBadge.classList.remove('hidden');
            } else {
                tabBadge.classList.add('hidden');
            }
        }

        // Filter badges
        const filterBaru = document.getElementById('filter-badge-baru');
        if (filterBaru) filterBaru.innerText = `(${newCount})`;
        const filterDibalas = document.getElementById('filter-badge-dibalas');
        if (filterDibalas) filterDibalas.innerText = `(${repliedCount})`;

        // Strip card
        const stripContainer = document.getElementById('summary-strip-container');
        if (stripContainer) {
            if (newCount > 0) {
                stripContainer.innerHTML = `
                    <div id="summary-strip-card" class="bg-white border border-[#E5ECE8] rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-baseline gap-3">
                            <span id="strip-new-count" class="text-3xl sm:text-4xl font-extrabold text-[#1B1F1D] font-mono leading-none">
                                ${newCount}
                            </span>
                            <span class="text-sm sm:text-base font-semibold text-[#4A5568]">
                                reservasi perlu dibalas
                            </span>
                        </div>
                        <div class="text-sm text-[#5F6368] font-medium">
                            Total reservasi: <span id="strip-total-count" class="font-bold text-[#1B1F1D] font-mono">${totalCount}</span>
                        </div>
                    </div>
                `;
            } else {
                stripContainer.innerHTML = `
                    <div id="summary-strip-card" class="bg-[#E6F4EA] border border-[#CEEAD6] text-[#137333] px-5 py-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
                        <div class="flex items-center gap-2.5 text-sm sm:text-base font-bold">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-[#137333] shrink-0">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                            <span>Semua reservasi sudah dibalas.</span>
                        </div>
                        <div class="text-xs sm:text-sm text-[#137333]/90 font-medium">
                            Total reservasi: <span id="strip-total-count" class="font-bold font-mono">${totalCount}</span>
                        </div>
                    </div>
                `;
            }
        }

        // Update sidebar badge if exists in parent layout
        const sidebarBadge = document.querySelector('.admin-sidebar-badge');
        if (sidebarBadge) {
            if (newCount > 0) {
                sidebarBadge.innerText = newCount > 9 ? '9+' : newCount;
                sidebarBadge.style.display = '';
            } else {
                sidebarBadge.style.display = 'none';
            }
        }
    }

    // Helper format WhatsApp greeting with safe cleanup when {area} or {paket} is empty
    function buildFormattedWaMessage(tpl, vars) {
        let msg = tpl || 'Halo Kak {nama}, kami dari Nucomu Cafe. Terima kasih sudah reservasi untuk {tanggal} pukul {jam} untuk {jumlah} orang. Kami ingin mengonfirmasi reservasinya ya.';
        const areaText = (vars.area || '').trim();
        const paketText = (vars.paket || '').trim();

        if (areaText !== '') {
            msg = msg.replaceAll('{area}', areaText);
        } else {
            msg = msg.replace(/\b(?:di\s+)?area\s*:\s*\{area\}/gi, '');
            msg = msg.replace(/\b(?:di\s+)?area\s+\{area\}/gi, '');
            msg = msg.replaceAll('{area}', '');
        }

        if (paketText !== '') {
            msg = msg.replaceAll('{paket}', paketText);
        } else {
            msg = msg.replace(/\b(?:dengan\s+)?paket(?:\s+acara)?\s*:\s*\{paket\}/gi, '');
            msg = msg.replace(/\b(?:dengan\s+)?paket(?:\s+acara)?\s+\{paket\}/gi, '');
            msg = msg.replaceAll('{paket}', '');
        }

        msg = msg
            .replaceAll('{nama}', vars.nama || 'Pelanggan')
            .replaceAll('{hari, tanggal}', vars.tanggal || '-')
            .replaceAll('{tanggal}', vars.tanggal || '-')
            .replaceAll('{jam}', vars.jam || '-')
            .replaceAll('{jumlah}', String(vars.jumlah || 1));

        msg = msg
            .replace(/\(\s*[,;\s]*\)/g, '')
            .replace(/\(\s*,\s*/g, '(')
            .replace(/\s*,\s*\)/g, ')')
            .replace(/,\s*,+/g, ',')
            .replace(/\s+([,.!?])/g, '$1')
            .replace(/[ \t]{2,}/g, ' ')
            .replace(/\n{3,}/g, '\n\n')
            .trim();

        return msg;
    }

    // 5. Drawer Detail Logic
    let activeDrawerReservation = null;
    let lastActiveTriggerElement = null;

    function openReservationDetailDrawer(reservation) {
        if (!reservation) return;
        activeDrawerReservation = reservation;
        lastActiveTriggerElement = document.activeElement;

        document.getElementById('drawer-customer-name').innerText = reservation.name || 'Pelanggan';
        document.getElementById('drawer-phone-text').innerText = reservation.phone || '-';
        
        // Dates
        const dateDisplay = reservation.formatted_date || (reservation.date ? reservation.date.split('T')[0] : '-');
        const timeDisplay = reservation.formatted_time || (reservation.time ? reservation.time.substring(0, 5).replace(':', '.') + ' WIB' : '-');
        document.getElementById('drawer-date-time').innerText = `${dateDisplay} · ${timeDisplay}`;
        document.getElementById('drawer-guests').innerText = `${reservation.guests || 1} Orang`;

        // Kapan Masuk
        if (reservation.created_at) {
            const cd = new Date(reservation.created_at);
            document.getElementById('drawer-created-at').innerText = cd.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            }) + ' WIB';
        } else {
            document.getElementById('drawer-created-at').innerText = '-';
        }

        // Status badge in drawer
        const statusEl = document.getElementById('drawer-status-badge');
        const st = reservation.status;
        if (st === 'pending') {
            statusEl.innerHTML = `
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-bold bg-amber-100 text-amber-900 border border-amber-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span>Baru</span>
                </span>
            `;
        } else if (st === 'confirmed' || st === 'completed') {
            statusEl.innerHTML = `
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    <span>Sudah dibalas</span>
                </span>
            `;
        } else {
            statusEl.innerHTML = `
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-bold bg-gray-100 text-gray-700 border border-gray-200">
                    <span>Dibatalkan</span>
                </span>
            `;
        }

        // Dynamic Form Data Injections (16px answer text)
        const container = document.getElementById('drawer-dynamic-fields-container');
        container.innerHTML = '';

        if (Array.isArray(reservation.form_data) && reservation.form_data.length > 0) {
            reservation.form_data.forEach(item => {
                const row = document.createElement('div');
                row.className = 'p-4 flex flex-col sm:flex-row sm:items-start justify-between gap-2 hover:bg-[#F5F7F6]/50';

                const labelDiv = document.createElement('div');
                labelDiv.className = 'text-sm font-bold text-[#1B1F1D] sm:w-2/5 shrink-0';
                labelDiv.innerText = item.label || item.key || '-';

                const valDiv = document.createElement('div');
                valDiv.className = 'text-base text-[#1B1F1D] sm:w-3/5 leading-relaxed break-words';

                if (item.type === 'photo') {
                    if (item.url) {
                        valDiv.innerHTML = `
                            <div class="space-y-2">
                                <a href="${item.url}" target="_blank" rel="noopener noreferrer" class="inline-block border border-[#E5ECE8] rounded-xl overflow-hidden shadow-2xs hover:opacity-90">
                                    <img src="${item.url}" alt="${item.label}" class="w-36 h-28 object-cover">
                                </a>
                                <a href="${item.url}" target="_blank" rel="noopener noreferrer" class="block text-sm text-[#1F6B4A] font-bold hover:underline">
                                    ↗ Buka Foto Ukuran Penuh
                                </a>
                            </div>
                        `;
                    } else {
                        valDiv.innerHTML = '<span class="text-gray-400">-</span>';
                    }
                } else if (item.type === 'checkbox') {
                    const vals = Array.isArray(item.value) ? item.value : (item.value ? [item.value] : []);
                    if (vals.length > 0) {
                        valDiv.innerHTML = '<div class="flex flex-wrap gap-1.5">' + vals.map(v => `<span class="px-2.5 py-0.5 rounded-lg bg-stone-100 border border-stone-200 text-sm font-medium text-[#1B1F1D]">${v}</span>`).join('') + '</div>';
                    } else {
                        valDiv.innerHTML = '<span class="text-gray-400">-</span>';
                    }
                } else {
                    const textVal = Array.isArray(item.value) ? item.value.join(', ') : (item.value || '');
                    if (String(textVal).trim() !== '') {
                        valDiv.innerText = textVal;
                        valDiv.classList.add('whitespace-pre-line');
                    } else {
                        valDiv.innerHTML = '<span class="text-gray-400 font-normal">-</span>';
                    }
                }

                row.appendChild(labelDiv);
                row.appendChild(valDiv);
                container.appendChild(row);
            });
        } else {
            container.innerHTML = '<div class="p-4 text-center text-[#5F6368] text-sm">Tidak ada kolom data formulir khusus.</div>';
        }

        // Notes box
        const notesBox = document.getElementById('drawer-notes-box');
        const notesText = document.getElementById('drawer-notes-text');
        if (reservation.notes && reservation.notes.trim()) {
            notesText.innerText = reservation.notes;
            notesBox.classList.remove('hidden');
        } else {
            notesBox.classList.add('hidden');
        }

        // WhatsApp Button in Drawer
        const rawPhone = (reservation.phone || '').replace(/[^0-9]/g, '');
        let cleanPhone = rawPhone;
        if (cleanPhone.startsWith('08')) cleanPhone = '628' + cleanPhone.substring(2);
        else if (cleanPhone.startsWith('8')) cleanPhone = '628' + cleanPhone.substring(1);

        const waBtn = document.getElementById('drawer-wa-btn');
        if (cleanPhone.length >= 10 && cleanPhone.startsWith('62')) {
            const msg = buildFormattedWaMessage(waGreetingTemplate, {
                nama: reservation.name || 'Pelanggan',
                tanggal: dateDisplay,
                jam: timeDisplay,
                jumlah: reservation.guests || 1,
                area: reservation.area_name || '',
                paket: reservation.package_name || ''
            });

            const waDirect = `https://wa.me/${cleanPhone}?text=${encodeURIComponent(msg)}`;
            waBtn.disabled = false;
            waBtn.innerHTML = `
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                <span>Buka WhatsApp</span>
            `;
            waBtn.className = 'h-12 min-h-[48px] flex-1 rounded-xl bg-[#1F6B4A] hover:bg-[#185339] text-white text-sm font-bold flex items-center justify-center gap-2 shadow-xs transition btn-press focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F6B4A]';
            waBtn.onclick = () => {
                openCustomerWhatsApp(reservation.id, waDirect);
            };
        } else {
            waBtn.disabled = true;
            waBtn.className = 'h-12 min-h-[48px] flex-1 rounded-xl bg-gray-100 text-gray-500 text-sm font-semibold flex items-center justify-center cursor-not-allowed border border-gray-200';
            waBtn.innerText = 'Nomor WhatsApp tidak valid';
        }

        // Delete Button in Drawer
        const delBtn = document.getElementById('drawer-delete-btn');
        delBtn.onclick = () => {
            confirmDeleteReservation(`/admin/reservasi/${reservation.id}`, reservation.name || 'Pelanggan');
        };

        // Open Drawer Animation (Bottom Sheet on mobile, Slide-in Right on desktop)
        const drawer = document.getElementById('drawer-reservation-detail');
        const backdrop = document.getElementById('drawer-backdrop');
        const panel = document.getElementById('drawer-panel');

        drawer.classList.remove('hidden');
        setTimeout(() => {
            backdrop.classList.remove('opacity-0');
            panel.classList.remove('translate-y-full', 'sm:translate-x-full');
            panel.classList.add('translate-y-0', 'sm:translate-x-0');
            const closeBtn = document.getElementById('drawer-close-btn');
            if (closeBtn) closeBtn.focus();
        }, 10);
    }

    function closeReservationDetailDrawer() {
        const drawer = document.getElementById('drawer-reservation-detail');
        const backdrop = document.getElementById('drawer-backdrop');
        const panel = document.getElementById('drawer-panel');

        backdrop.classList.add('opacity-0');
        panel.classList.remove('translate-y-0', 'sm:translate-x-0');
        panel.classList.add('translate-y-full', 'sm:translate-x-full');

        setTimeout(() => {
            drawer.classList.add('hidden');
            if (lastActiveTriggerElement && typeof lastActiveTriggerElement.focus === 'function') {
                lastActiveTriggerElement.focus();
            }
        }, 300);
    }

    // Keyboard support: Esc closes drawer/modals + Tab focus trap inside open Drawer
    document.addEventListener('keydown', (e) => {
        const drawer = document.getElementById('drawer-reservation-detail');
        const drawerOpen = drawer && !drawer.classList.contains('hidden');

        if (e.key === 'Tab' && drawerOpen) {
            const focusables = drawer.querySelectorAll('button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])');
            if (focusables.length > 0) {
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        }

        if (e.key === 'Escape') {
            if (drawerOpen) {
                closeReservationDetailDrawer();
            }
            const modalArea = document.getElementById('modal-area-builder');
            if (modalArea && !modalArea.classList.contains('hidden')) {
                closeAreaModal();
            }
            const modalField = document.getElementById('modal-field-builder');
            if (modalField && !modalField.classList.contains('hidden')) {
                closeFieldModal();
            }
            const modalCat = document.getElementById('modal-event-category-builder');
            if (modalCat && !modalCat.classList.contains('hidden')) {
                closeEventCategoryModal();
            }
            const modalPkg = document.getElementById('modal-event-package-builder');
            if (modalPkg && !modalPkg.classList.contains('hidden')) {
                closeEventPackageModal();
            }
            const modalDelete = document.getElementById('modal-delete-confirm');
            if (modalDelete && !modalDelete.classList.contains('hidden')) {
                closeDeleteConfirmModal();
            }
        }
    });

    // 6. Copy WhatsApp phone number with Toast
    function copyDrawerPhone() {
        if (!activeDrawerReservation || !activeDrawerReservation.phone) return;
        const phone = activeDrawerReservation.phone;
        navigator.clipboard.writeText(phone).then(() => {
            showToast(`Nomor WhatsApp ${phone} berhasil disalin`, 'success');
            const btnText = document.getElementById('copy-btn-text');
            if (btnText) {
                btnText.innerText = 'Tersalin!';
                setTimeout(() => btnText.innerText = 'Salin', 2000);
            }
        }).catch(() => {
            showToast('Gagal menyalin nomor telepon.', 'error');
        });
    }

    // 7. Toast notification helper
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `p-3.5 rounded-xl shadow-lg border text-xs font-bold transition-all transform duration-300 flex items-center gap-2.5 max-w-sm ${
            type === 'success' ? 'bg-[#1F6B4A] text-white border-[#185339]' : (type === 'warning' ? 'bg-amber-600 text-white border-amber-700' : 'bg-rose-600 text-white border-rose-700')
        }`;
        toast.innerHTML = `
            <span>${message}</span>
        `;
        container.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // 8. Delete Confirmation Modal
    function confirmDeleteReservation(actionUrl, name) {
        document.getElementById('delete-confirm-title').innerText = 'Hapus Reservasi';
        document.getElementById('delete-confirm-message').innerText = `Hapus reservasi atas nama "${name}"? Tindakan ini tidak bisa dibatalkan.`;
        document.getElementById('delete-confirm-form').action = actionUrl;

        const modal = document.getElementById('modal-delete-confirm');
        modal.classList.remove('hidden');
        setTimeout(() => modal.classList.remove('opacity-0'), 10);
    }

    function confirmDeleteField(actionUrl, label) {
        document.getElementById('delete-confirm-title').innerText = 'Hapus Kolom Formulir';
        document.getElementById('delete-confirm-message').innerText = `Hapus kolom formulir "${label}"? Kolom tidak akan tampil lagi di website, namun isian reservasi lama tetap tersimpan.`;
        document.getElementById('delete-confirm-form').action = actionUrl;

        const modal = document.getElementById('modal-delete-confirm');
        modal.classList.remove('hidden');
        setTimeout(() => modal.classList.remove('opacity-0'), 10);
    }

    function confirmDeleteArea(actionUrl, name) {
        document.getElementById('delete-confirm-title').innerText = 'Hapus Area';
        document.getElementById('delete-confirm-message').innerText = `Hapus area "${name}"? Tindakan ini tidak bisa dibatalkan.`;
        document.getElementById('delete-confirm-form').action = actionUrl;

        const modal = document.getElementById('modal-delete-confirm');
        modal.classList.remove('hidden');
        setTimeout(() => modal.classList.remove('opacity-0'), 10);
    }

    function confirmDeleteEventCategory(actionUrl, name) {
        document.getElementById('delete-confirm-title').innerText = 'Hapus Kategori Acara';
        document.getElementById('delete-confirm-message').innerText = `Hapus kategori "${name}"? Paket yang hanya terikat kategori ini akan ikut berlaku untuk semua kategori.`;
        document.getElementById('delete-confirm-form').action = actionUrl;

        const modal = document.getElementById('modal-delete-confirm');
        modal.classList.remove('hidden');
        setTimeout(() => modal.classList.remove('opacity-0'), 10);
    }

    function confirmDeleteEventPackage(actionUrl, name) {
        document.getElementById('delete-confirm-title').innerText = 'Hapus Paket Acara';
        document.getElementById('delete-confirm-message').innerText = `Hapus paket "${name}"? Paket tidak akan tampil lagi di formulir reservasi website.`;
        document.getElementById('delete-confirm-form').action = actionUrl;

        const modal = document.getElementById('modal-delete-confirm');
        modal.classList.remove('hidden');
        setTimeout(() => modal.classList.remove('opacity-0'), 10);
    }

    function closeDeleteConfirmModal() {
        const modal = document.getElementById('modal-delete-confirm');
        modal.classList.add('opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 200);
    }

    // 8B. Area Tempat Modal & WhatsApp Validation
    function openNewAreaModal() {
        const form = document.getElementById('area-modal-form');
        form.action = "{{ route('admin.reservations.areas.store') }}";
        const methodPut = form.querySelector('input[name="_method"]');
        if (methodPut) methodPut.remove();

        document.getElementById('area-modal-title').innerText = 'Tambah Area Baru';
        document.getElementById('area-modal-submit-btn').innerText = 'Simpan Area';
        document.getElementById('modal-area-name').value = '';
        document.getElementById('modal-area-description').value = '';
        document.getElementById('modal-area-max-guests').value = '';

        const modal = document.getElementById('modal-area-builder');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            document.getElementById('modal-area-name').focus();
        }, 10);
    }

    function openEditAreaModal(area) {
        if (!area) return;

        const form = document.getElementById('area-modal-form');
        form.action = `/admin/reservasi/areas/${area.id}`;

        let methodPut = form.querySelector('input[name="_method"]');
        if (!methodPut) {
            methodPut = document.createElement('input');
            methodPut.type = 'hidden';
            methodPut.name = '_method';
            methodPut.value = 'PUT';
            form.appendChild(methodPut);
        }

        document.getElementById('area-modal-title').innerText = `Ubah Area: ${area.name}`;
        document.getElementById('area-modal-submit-btn').innerText = 'Simpan Perubahan';
        document.getElementById('modal-area-name').value = area.name || '';
        document.getElementById('modal-area-description').value = area.description || '';
        document.getElementById('modal-area-max-guests').value = area.max_guests !== null && area.max_guests !== undefined ? area.max_guests : '';

        const modal = document.getElementById('modal-area-builder');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            document.getElementById('modal-area-name').focus();
        }, 10);
    }

    function closeAreaModal() {
        const modal = document.getElementById('modal-area-builder');
        modal.classList.add('opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 200);
    }

    // 8C. Kategori & Paket Acara Modals
    function openNewEventCategoryModal() {
        const form = document.getElementById('event-category-modal-form');
        form.action = "{{ route('admin.reservations.eventCategories.store') }}";
        const methodPut = form.querySelector('input[name="_method"]');
        if (methodPut) methodPut.remove();

        document.getElementById('event-category-modal-title').innerText = 'Tambah Kategori Acara';
        document.getElementById('event-category-modal-submit-btn').innerText = 'Simpan Kategori';
        document.getElementById('modal-cat-name').value = '';
        document.getElementById('modal-cat-title').value = '';
        document.getElementById('modal-cat-subtitle').value = '';
        document.getElementById('modal-cat-icon').value = 'celebration';
        document.getElementById('modal-cat-description').value = '';

        const modal = document.getElementById('modal-event-category-builder');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            document.getElementById('modal-cat-name').focus();
        }, 10);
    }

    function openEditEventCategoryModal(cat) {
        if (!cat) return;

        const form = document.getElementById('event-category-modal-form');
        form.action = `/admin/reservasi/event-categories/${cat.id}`;

        let methodPut = form.querySelector('input[name="_method"]');
        if (!methodPut) {
            methodPut = document.createElement('input');
            methodPut.type = 'hidden';
            methodPut.name = '_method';
            methodPut.value = 'PUT';
            form.appendChild(methodPut);
        }

        document.getElementById('event-category-modal-title').innerText = `Ubah Kategori: ${cat.name}`;
        document.getElementById('event-category-modal-submit-btn').innerText = 'Simpan Perubahan';
        document.getElementById('modal-cat-name').value = cat.name || '';
        document.getElementById('modal-cat-title').value = cat.title || '';
        document.getElementById('modal-cat-subtitle').value = cat.subtitle || '';
        document.getElementById('modal-cat-icon').value = cat.icon || 'celebration';
        document.getElementById('modal-cat-description').value = cat.description || '';

        const modal = document.getElementById('modal-event-category-builder');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            document.getElementById('modal-cat-name').focus();
        }, 10);
    }

    function closeEventCategoryModal() {
        const modal = document.getElementById('modal-event-category-builder');
        modal.classList.add('opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 200);
    }

    function openNewEventPackageModal() {
        const form = document.getElementById('event-package-modal-form');
        form.action = "{{ route('admin.reservations.eventPackages.store') }}";
        const methodPut = form.querySelector('input[name="_method"]');
        if (methodPut) methodPut.remove();

        document.getElementById('event-package-modal-title').innerText = 'Tambah Paket Acara Baru';
        document.getElementById('event-package-modal-submit-btn').innerText = 'Simpan Paket';
        document.getElementById('modal-pkg-name').value = '';
        document.getElementById('modal-pkg-code').value = '';
        document.getElementById('modal-pkg-price').value = '';
        document.getElementById('modal-pkg-price-label').value = '';
        document.getElementById('modal-pkg-category-id').value = '';
        document.getElementById('modal-pkg-badge').value = '';
        document.getElementById('modal-pkg-description').value = '';
        document.getElementById('modal-pkg-highlights').value = '';

        const modal = document.getElementById('modal-event-package-builder');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            document.getElementById('modal-pkg-name').focus();
        }, 10);
    }

    function openEditEventPackageModal(pkg) {
        if (!pkg) return;

        const form = document.getElementById('event-package-modal-form');
        form.action = `/admin/reservasi/event-packages/${pkg.id}`;

        let methodPut = form.querySelector('input[name="_method"]');
        if (!methodPut) {
            methodPut = document.createElement('input');
            methodPut.type = 'hidden';
            methodPut.name = '_method';
            methodPut.value = 'PUT';
            form.appendChild(methodPut);
        }

        document.getElementById('event-package-modal-title').innerText = `Ubah Paket: ${pkg.name}`;
        document.getElementById('event-package-modal-submit-btn').innerText = 'Simpan Perubahan';
        document.getElementById('modal-pkg-name').value = pkg.name || '';
        document.getElementById('modal-pkg-code').value = pkg.code || '';
        document.getElementById('modal-pkg-price').value = pkg.price ?? '';
        document.getElementById('modal-pkg-price-label').value = pkg.price_label || '';
        document.getElementById('modal-pkg-category-id').value = pkg.category_id ? String(pkg.category_id) : '';
        document.getElementById('modal-pkg-badge').value = pkg.badge || '';
        document.getElementById('modal-pkg-description').value = pkg.description || '';
        document.getElementById('modal-pkg-highlights').value = Array.isArray(pkg.highlights) ? pkg.highlights.join("\n") : '';

        const modal = document.getElementById('modal-event-package-builder');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            document.getElementById('modal-pkg-name').focus();
        }, 10);
    }

    function closeEventPackageModal() {
        const modal = document.getElementById('modal-event-package-builder');
        modal.classList.add('opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 200);
    }

    function validateWhatsappSettingForm(e) {
        const input = document.getElementById('whatsapp_number');
        const errorBox = document.getElementById('whatsapp_number_error');
        if (!input || !errorBox) return true;

        const digits = (input.value || '').replace(/[^0-9]/g, '');
        if (digits.length < 9) {
            e.preventDefault();
            errorBox.innerText = 'Nomor WhatsApp minimal 9 digit angka (contoh: 081234567890).';
            errorBox.classList.remove('hidden');
            input.focus();
            return false;
        }
        errorBox.classList.add('hidden');
        return true;
    }

    // 9. Form Builder Field Modal
    function openNewFieldModal() {
        const form = document.getElementById('builder-modal-form');
        form.action = "{{ route('admin.reservations.fields.store') }}";
        const methodPut = form.querySelector('input[name="_method"]');
        if (methodPut) methodPut.remove();

        document.getElementById('builder-modal-title').innerText = 'Tambah Kolom Formulir Baru';
        document.getElementById('builder-modal-submit-btn').innerText = 'Tambah Kolom';
        document.getElementById('modal-field-label').value = '';
        document.getElementById('modal-field-type').value = 'text';
        document.getElementById('modal-field-order').value = '';
        document.getElementById('modal-field-placeholder').value = '';
        document.getElementById('modal-field-options').value = '';
        document.getElementById('modal-field-required').checked = false;

        handleFieldTypeChange('text');

        const modal = document.getElementById('modal-field-builder');
        modal.classList.remove('hidden');
        setTimeout(() => modal.classList.remove('opacity-0'), 10);
    }

    function openEditFieldModal(field) {
        if (!field) return;

        const form = document.getElementById('builder-modal-form');
        form.action = `/admin/reservations/fields/${field.id}`;
        
        let methodPut = form.querySelector('input[name="_method"]');
        if (!methodPut) {
            methodPut = document.createElement('input');
            methodPut.type = 'hidden';
            methodPut.name = '_method';
            methodPut.value = 'PUT';
            form.appendChild(methodPut);
        }

        document.getElementById('builder-modal-title').innerText = `Edit Kolom: ${field.label}`;
        document.getElementById('builder-modal-submit-btn').innerText = 'Perbarui Kolom';
        document.getElementById('modal-field-label').value = field.label || '';
        document.getElementById('modal-field-type').value = field.type || 'text';
        document.getElementById('modal-field-order').value = field.sort_order || '';
        document.getElementById('modal-field-placeholder').value = field.placeholder || '';
        document.getElementById('modal-field-required').checked = Boolean(field.is_required);

        if (Array.isArray(field.options)) {
            document.getElementById('modal-field-options').value = field.options.join("\n");
        } else {
            document.getElementById('modal-field-options').value = '';
        }

        handleFieldTypeChange(field.type);

        const modal = document.getElementById('modal-field-builder');
        modal.classList.remove('hidden');
        setTimeout(() => modal.classList.remove('opacity-0'), 10);
    }

    function closeFieldModal() {
        const modal = document.getElementById('modal-field-builder');
        modal.classList.add('opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 200);
    }

    function handleFieldTypeChange(type) {
        const wrapPlaceholder = document.getElementById('wrapper-field-placeholder');
        const wrapCheckbox = document.getElementById('wrapper-field-checkbox');
        const wrapPhoto = document.getElementById('wrapper-field-photo-info');

        if (type === 'checkbox') {
            wrapPlaceholder.classList.add('hidden');
            wrapPhoto.classList.add('hidden');
            wrapCheckbox.classList.remove('hidden');
            document.getElementById('modal-field-options').required = true;
        } else if (type === 'photo') {
            wrapPlaceholder.classList.add('hidden');
            wrapCheckbox.classList.add('hidden');
            wrapPhoto.classList.remove('hidden');
            document.getElementById('modal-field-options').required = false;
        } else {
            wrapPlaceholder.classList.remove('hidden');
            wrapCheckbox.classList.add('hidden');
            wrapPhoto.classList.add('hidden');
            document.getElementById('modal-field-options').required = false;
        }
    }

    // 10. WhatsApp Template Live Preview
    function updateWaTemplatePreview(tpl) {
        const previewEl = document.getElementById('wa_template_preview');
        if (!previewEl) return;
        previewEl.innerText = buildFormattedWaMessage(tpl, {
            nama: 'Khanzahamida',
            tanggal: 'Sabtu, 25 Okt 2026',
            jam: '16.00 WIB',
            jumlah: 4,
            area: 'Indoor (AC & Working Space)',
            paket: 'Birthday - Paket Dekorasi A'
        });
    }

    const tplInput = document.getElementById('wa_template_input');
    if (tplInput) {
        updateWaTemplatePreview(tplInput.value);
    }

    // 11. Background Auto-Update (Every 60s, pauses when document is hidden)
    let autoUpdateInterval = null;

    function startAutoUpdatePoll() {
        if (autoUpdateInterval) clearInterval(autoUpdateInterval);
        autoUpdateInterval = setInterval(() => {
            if (document.hidden) return; // Pause when tab not visible!

            fetch("{{ route('admin.reservations.index', ['poll' => 1]) }}", {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateSummaryCounts(data.new_count, data.replied_count, data.total_count);
                }
            })
            .catch(() => {});
        }, 60000);
    }

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            // Immediate check upon returning to tab
            fetch("{{ route('admin.reservations.index', ['poll' => 1]) }}", {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateSummaryCounts(data.new_count, data.replied_count, data.total_count);
                }
            })
            .catch(() => {});
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        startAutoUpdatePoll();
        // Check hash or query param for tab
        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get('tab');
        if (tabParam === 'pengaturan') {
            switchTab('pengaturan');
        } else if (window.location.hash === '#builder' || window.location.hash === '#pengaturan') {
            switchTab('pengaturan');
        }
    });
</script>
@endsection
