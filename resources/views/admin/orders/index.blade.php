@extends('layouts.admin')
@section('title', 'Transaksi — Nucomu Cafe')

@section('content')
<div class="max-w-[1360px] mx-auto space-y-6 pb-10">

    {{-- =====================================================================
         HEADER HALAMAN
         ===================================================================== --}}
    <x-page-header title="Transaksi">
        <x-slot name="actions">
            <div class="flex items-center gap-2.5">
                {{-- Tombol POS Kasir --}}
                <a href="{{ route('kasir.index') }}" target="_blank"
                   class="min-h-[44px] px-3.5 py-2 rounded-xl text-sm font-semibold border bg-white hover:bg-stone-50 transition flex items-center gap-2 shadow-sm btn-press"
                   style="border-color: var(--admin-border-card, #E5ECE8); color: var(--admin-text-main, #1B1F1D);"
                   title="Buka POS Kasir">
                    <i class="fa-solid fa-cash-register text-xs" aria-hidden="true"></i>
                    <span>POS Kasir</span>
                </a>

                {{-- Tombol Scan QR --}}
                <a href="{{ route('admin.orders.scan') }}"
                   class="min-h-[44px] px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 shadow-sm btn-press"
                   style="background-color: #1F6B4A; color: #FFFFFF;"
                   title="Buka pemindai slip QR pesanan kasir">
                    <i class="fa-solid fa-qrcode text-xs" aria-hidden="true"></i>
                    <span>Scan QR</span>
                </a>
            </div>
        </x-slot>
    </x-page-header>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm flex items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-circle-check text-emerald-600" aria-hidden="true"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold text-lg leading-none">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-sm flex items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-circle-exclamation text-rose-600" aria-hidden="true"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 font-bold text-lg leading-none">&times;</button>
        </div>
    @endif

    {{-- =====================================================================
         TAB NAVIGATION (Riwayat Pesanan / Pengaturan Metode)
         ===================================================================== --}}
    <div class="bg-white border rounded-2xl overflow-hidden shadow-sm" style="border-color: var(--admin-border-card, #E5ECE8);">
        <div role="tablist" aria-label="Tab halaman Transaksi"
             class="flex border-b" style="border-color: var(--admin-border-card, #E5ECE8);">
            {{-- Tab Riwayat Pesanan --}}
            <button id="tab-btn-riwayat"
                    role="tab"
                    aria-selected="{{ $activeTab === 'riwayat' ? 'true' : 'false' }}"
                    aria-controls="tab-panel-riwayat"
                    onclick="switchOrdersTab('riwayat', event)"
                    class="tab-btn flex-1 sm:flex-none px-5 sm:px-8 py-4 text-[15px] font-bold border-b-2 transition-colors whitespace-nowrap
                           {{ $activeTab === 'riwayat'
                               ? 'border-[#1F6B4A] text-[#1F6B4A] bg-[#F0F7F4]'
                               : 'border-transparent text-[#5C7266] hover:text-[#1F6B4A] hover:bg-[#F5F7F6]' }}">
                <i class="fa-solid fa-list-ul text-xs mr-2" aria-hidden="true"></i>Riwayat Pesanan
                @if($activeTab === 'riwayat' && $pendingOrders > 0)
                    <span class="ml-2 inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">{{ $pendingOrders }}</span>
                @endif
            </button>

            {{-- Tab Pengaturan Metode --}}
            <button id="tab-btn-pengaturan"
                    role="tab"
                    aria-selected="{{ $activeTab === 'pengaturan' ? 'true' : 'false' }}"
                    aria-controls="tab-panel-pengaturan"
                    onclick="switchOrdersTab('pengaturan', event)"
                    class="tab-btn flex-1 sm:flex-none px-5 sm:px-8 py-4 text-[15px] font-bold border-b-2 transition-colors whitespace-nowrap
                           {{ $activeTab === 'pengaturan'
                               ? 'border-[#1F6B4A] text-[#1F6B4A] bg-[#F0F7F4]'
                               : 'border-transparent text-[#5C7266] hover:text-[#1F6B4A] hover:bg-[#F5F7F6]' }}">
                <i class="fa-solid fa-sliders text-xs mr-2" aria-hidden="true"></i>Pengaturan Metode
            </button>
        </div>

        {{-- ================================================================
             TAB PANEL: RIWAYAT PESANAN
             ================================================================ --}}
        <div id="tab-panel-riwayat"
             role="tabpanel"
             aria-labelledby="tab-btn-riwayat"
             class="{{ $activeTab === 'riwayat' ? '' : 'hidden' }} p-5 sm:p-6 space-y-6">

            {{-- Banner: Metode nonaktif --}}
            @if(count($disabledMethods) > 0)
                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm flex items-center gap-2.5">
                    <i class="fa-solid fa-triangle-exclamation text-amber-600 shrink-0" aria-hidden="true"></i>
                    <span>Metode nonaktif: <strong>{{ implode(', ', $disabledMethods) }}</strong>. Atur di
                        <button type="button" onclick="switchOrdersTab('pengaturan')"
                                class="font-bold underline text-amber-800 hover:text-amber-900 cursor-pointer">tab Pengaturan Metode</button>.
                    </span>
                </div>
            @endif

            {{-- Banner: Semua metode nonaktif --}}
            @if(! $orderModeDineIn && ! $orderModeZendoTracking && ! $orderModeZendoChat)
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm flex items-start gap-3">
                    <i class="fa-solid fa-store-slash text-rose-600 mt-0.5 shrink-0" aria-hidden="true"></i>
                    <div>
                        <strong class="block font-bold">Semua cara pemesanan sedang dimatikan.</strong>
                        <p class="text-rose-800 mt-0.5 m-0">Pelanggan tidak dapat memesan melalui website. Aktifkan minimal satu metode di tab Pengaturan Metode.</p>
                    </div>
                </div>
            @endif

            {{-- ============================================================
                 4 KARTU RINGKASAN (Pesanan Masuk, Pending, Diproses, Uang Masuk)
                 ============================================================ --}}
            <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
                {{-- Kartu: Total Pesanan --}}
                <div class="bg-white border rounded-2xl p-5 shadow-xs flex flex-col gap-1" style="border-color: var(--admin-border-card, #E5ECE8);">
                    <span class="text-[13px] font-semibold text-[#4A5F54]">Total Pesanan</span>
                    <span class="text-[32px] font-extrabold tabular-nums leading-tight" style="color: var(--admin-text-main, #1B1F1D);">{{ number_format($totalOrders, 0, ',', '.') }}</span>
                    <span class="text-sm text-[#5C7266]">{{ $completedOrders }} selesai · {{ $cancelledOrders }} batal</span>
                </div>

                {{-- Kartu: Pending --}}
                <div class="bg-white border rounded-2xl p-5 shadow-xs flex flex-col gap-1 {{ $pendingOrders > 0 ? 'border-amber-300' : '' }}" style="{{ $pendingOrders > 0 ? '' : 'border-color: var(--admin-border-card, #E5ECE8);' }}">
                    <span class="text-[13px] font-semibold {{ $pendingOrders > 0 ? 'text-amber-700' : 'text-[#4A5F54]' }}">Menunggu Proses</span>
                    <span class="text-[32px] font-extrabold tabular-nums leading-tight {{ $pendingOrders > 0 ? 'text-amber-900' : '' }}" style="{{ $pendingOrders > 0 ? '' : 'color: var(--admin-text-main, #1B1F1D);' }}">{{ number_format($pendingOrders, 0, ',', '.') }}</span>
                    <span class="text-sm text-[#5C7266]">{{ $processingOrders }} sedang diproses</span>
                </div>

                {{-- Kartu: Siap/Selesai --}}
                <div class="bg-white border rounded-2xl p-5 shadow-xs flex flex-col gap-1" style="border-color: var(--admin-border-card, #E5ECE8);">
                    <span class="text-[13px] font-semibold text-[#4A5F54]">Siap & Selesai</span>
                    <span class="text-[32px] font-extrabold tabular-nums leading-tight text-[#1F6B4A]">{{ number_format($readyOrders + $completedOrders, 0, ',', '.') }}</span>
                    <span class="text-sm text-[#5C7266]">{{ $readyOrders }} siap saji · {{ $completedOrders }} selesai</span>
                </div>

                {{-- Kartu: Uang Masuk --}}
                <div class="bg-white border rounded-2xl p-5 shadow-xs flex flex-col gap-1" style="border-color: var(--admin-border-card, #E5ECE8);">
                    <span class="text-[13px] font-semibold text-[#4A5F54]">Uang Masuk</span>
                    <span class="text-xl sm:text-2xl font-extrabold tabular-nums leading-tight text-[#1F6B4A] truncate">Rp&nbsp;{{ number_format($totalRevenue, 0, ',', '.') }}</span>
                    <span class="text-sm text-[#5C7266]">dari pesanan selesai</span>
                </div>
            </div>

            {{-- ============================================================
                 REKAP & UNDUH LAPORAN
                 ============================================================ --}}
            <div id="rekap-laporan-section" class="bg-white border rounded-2xl p-5 sm:p-6 shadow-xs space-y-4" style="border-color: var(--admin-border-card, #E5ECE8);">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-[18px] font-bold m-0" style="color: var(--admin-text-main, #1B1F1D);">Unduh Laporan</h3>
                        <p class="text-sm text-[#5C7266] mt-0.5 m-0">Unduh rekap penjualan dalam format PDF, cetak, atau CSV/Excel.</p>
                    </div>
                    {{-- Quick download buttons --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.orders.export', ['period' => 'daily', 'date' => now()->toDateString(), 'format' => 'pdf']) }}"
                           class="min-h-[44px] px-4 py-2 rounded-xl bg-[#F5F7F6] hover:bg-[#E5ECE8] text-[#1B1F1D] border border-[#E5ECE8] text-sm font-semibold transition flex items-center gap-2 btn-press"
                           title="PDF rekap hari ini">
                            <i class="fa-solid fa-file-arrow-down text-[#1F6B4A]" aria-hidden="true"></i>
                            <span>Hari Ini</span>
                        </a>
                        <a href="{{ route('admin.orders.export', ['period' => 'weekly', 'week_date' => now()->toDateString(), 'format' => 'pdf']) }}"
                           class="min-h-[44px] px-4 py-2 rounded-xl bg-[#F5F7F6] hover:bg-[#E5ECE8] text-[#1B1F1D] border border-[#E5ECE8] text-sm font-semibold transition flex items-center gap-2 btn-press"
                           title="PDF rekap minggu ini">
                            <i class="fa-solid fa-file-arrow-down text-[#1F6B4A]" aria-hidden="true"></i>
                            <span>Minggu Ini</span>
                        </a>
                        <a href="{{ route('admin.orders.export', ['period' => 'monthly', 'month' => now()->format('Y-m'), 'format' => 'pdf']) }}"
                           class="min-h-[44px] px-4 py-2 rounded-xl bg-[#F5F7F6] hover:bg-[#E5ECE8] text-[#1B1F1D] border border-[#E5ECE8] text-sm font-semibold transition flex items-center gap-2 btn-press"
                           title="PDF rekap bulan ini">
                            <i class="fa-solid fa-file-arrow-down text-[#1F6B4A]" aria-hidden="true"></i>
                            <span>Bulan Ini</span>
                        </a>
                    </div>
                </div>

                {{-- Form export kustom --}}
                <form action="{{ route('admin.orders.export') }}" method="GET" id="recapExportForm" class="pt-4 border-t space-y-4" style="border-color: var(--admin-border-card, #E5ECE8);">
                    <input type="hidden" name="format" id="recapFormatInput" value="pdf">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                        {{-- Periode --}}
                        <div>
                            <label for="recapPeriodSelect" class="block text-[13px] font-semibold mb-1.5 text-[#4A5F54]">Periode</label>
                            <select name="period" id="recapPeriodSelect"
                                    onchange="toggleRecapPeriodInputs(this.value)"
                                    class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E5ECE8] bg-white text-sm font-semibold text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] transition cursor-pointer">
                                <option value="daily">Per Hari</option>
                                <option value="weekly">Per Minggu</option>
                                <option value="monthly">Per Bulan</option>
                            </select>
                        </div>

                        {{-- Input Tanggal (menyesuaikan pilihan periode) --}}
                        <div>
                            <div id="recapInputWrap_daily">
                                <label for="recapDateInput" class="block text-[13px] font-semibold mb-1.5 text-[#4A5F54]">Pilih Tanggal</label>
                                <input type="date" name="date" id="recapDateInput"
                                       value="{{ request('date', now()->toDateString()) }}"
                                       class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E5ECE8] bg-white text-sm font-mono font-semibold text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] transition">
                            </div>
                            <div id="recapInputWrap_weekly" class="hidden">
                                <label for="recapWeekDateInput" class="block text-[13px] font-semibold mb-1.5 text-[#4A5F54]">Tanggal Acuan Minggu</label>
                                <input type="date" name="week_date" id="recapWeekDateInput"
                                       value="{{ now()->toDateString() }}"
                                       class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E5ECE8] bg-white text-sm font-mono font-semibold text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] transition">
                            </div>
                            <div id="recapInputWrap_monthly" class="hidden">
                                <label for="recapMonthInput" class="block text-[13px] font-semibold mb-1.5 text-[#4A5F54]">Pilih Bulan</label>
                                <input type="month" name="month" id="recapMonthInput"
                                       value="{{ now()->format('Y-m') }}"
                                       class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E5ECE8] bg-white text-sm font-mono font-semibold text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] transition">
                            </div>
                        </div>

                        {{-- Filter Status --}}
                        <div>
                            <label for="recapStatusSelect" class="block text-[13px] font-semibold mb-1.5 text-[#4A5F54]">Status Pesanan</label>
                            <select name="status" id="recapStatusSelect"
                                    class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E5ECE8] bg-white text-sm font-semibold text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] transition cursor-pointer">
                                <option value="all">Semua Status</option>
                                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Sedang Diproses</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Batal</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-2.5">
                        <button type="button" onclick="submitRecapExport('csv', false)"
                                class="min-h-[44px] px-4 py-2 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-[#1B1F1D] text-sm font-semibold transition flex items-center gap-2 cursor-pointer btn-press">
                            <i class="fa-solid fa-file-csv text-[#1F6B4A]" aria-hidden="true"></i>
                            <span>CSV / Excel</span>
                        </button>
                        <button type="button" onclick="submitRecapExport('print', true)"
                                class="min-h-[44px] px-4 py-2 rounded-xl border border-[#E5ECE8] bg-[#F5F7F6] hover:bg-[#E5ECE8] text-[#1B1F1D] text-sm font-semibold transition flex items-center gap-2 cursor-pointer btn-press">
                            <i class="fa-solid fa-print" aria-hidden="true"></i>
                            <span>Cetak</span>
                        </button>
                        <button type="submit"
                                onclick="document.getElementById('recapFormatInput').value = 'pdf'; document.getElementById('recapExportForm').removeAttribute('target');"
                                class="min-h-[44px] px-5 py-2 rounded-xl font-bold text-sm transition shadow-sm flex items-center gap-2 cursor-pointer btn-press"
                                style="background-color: #1F6B4A; color: #FFFFFF;">
                            <i class="fa-solid fa-file-pdf text-xs" aria-hidden="true"></i>
                            <span>Unduh PDF</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- ============================================================
                 FILTER BARIS TUNGGAL + PENCARIAN
                 ============================================================ --}}
            <div id="transaction-history-section" class="space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">

                    {{-- Filter: Cara Pembelian + Status --}}
                    <div class="flex items-center gap-1.5 flex-wrap">
                        {{-- Semua --}}
                        <a href="{{ route('admin.orders.index', array_merge(request()->except('channel', 'kind', 'status', 'page'), ['tab' => 'riwayat'])) }}"
                           class="min-h-[44px] px-4 py-2 rounded-xl text-sm font-semibold transition whitespace-nowrap flex items-center
                                  {{ (! request('channel') && ! request('kind') && ! request('status')) ? 'bg-[#1B1F1D] text-white' : 'text-[#5C7266] hover:text-[#1B1F1D] hover:bg-[#F5F7F6] border border-[#E5ECE8]' }}">
                            Semua ({{ $totalOrders }})
                        </a>

                        {{-- Makan di Cafe --}}
                        <a href="{{ route('admin.orders.index', array_merge(request()->except('kind', 'page'), ['channel' => 'direct', 'tab' => 'riwayat'])) }}"
                           class="min-h-[44px] px-4 py-2 rounded-xl text-sm font-semibold transition whitespace-nowrap flex items-center gap-2
                                  {{ request('channel') === 'direct' ? 'bg-[#1F6B4A] text-white' : 'text-[#5C7266] hover:text-[#1B1F1D] hover:bg-[#F5F7F6] border border-[#E5ECE8]' }}
                                  {{ ! $orderModeDineIn ? 'opacity-60' : '' }}">
                            <i class="fa-solid fa-store text-xs" aria-hidden="true"></i>
                            <span>Makan di Cafe ({{ $totalChannelDirect }})</span>
                        </a>

                        {{-- Zendo --}}
                        <a href="{{ route('admin.orders.index', array_merge(request()->except('kind', 'page'), ['channel' => 'zendo', 'tab' => 'riwayat'])) }}"
                           class="min-h-[44px] px-4 py-2 rounded-xl text-sm font-semibold transition whitespace-nowrap flex items-center gap-2
                                  {{ request('channel') === 'zendo' ? 'bg-[#1F6B4A] text-white' : 'text-[#5C7266] hover:text-[#1B1F1D] hover:bg-[#F5F7F6] border border-[#E5ECE8]' }}
                                  {{ ! $orderModeZendo ? 'opacity-60' : '' }}">
                            <img src="{{ asset('images/logos/zendo-courier.png') }}" alt="" class="w-4 h-4 rounded-full object-cover {{ request('channel') === 'zendo' ? '' : ($orderModeZendo ? '' : 'grayscale') }}">
                            <span>Zendo ({{ $totalChannelZendo }})</span>
                        </a>
                    </div>

                    {{-- Filter: Status (tabs bergaris bawah) --}}
                    <div class="flex items-center gap-1 overflow-x-auto no-scrollbar sm:ml-auto">
                        @php
                            $statusLinks = [
                                null => ['label' => 'Semua Status', 'count' => $totalOrders],
                                'pending' => ['label' => 'Pending', 'count' => $pendingOrders],
                                'processing' => ['label' => 'Diproses', 'count' => $processingOrders],
                                'ready' => ['label' => 'Siap', 'count' => $readyOrders],
                                'completed' => ['label' => 'Selesai', 'count' => $completedOrders],
                                'cancelled' => ['label' => 'Batal', 'count' => $cancelledOrders],
                            ];
                        @endphp
                        @foreach($statusLinks as $sv => $sd)
                            @php
                                $isActive = $sv === null ? ! request('status') : request('status') === $sv;
                                $params = $sv ? array_merge(request()->except('page'), ['status' => $sv, 'tab' => 'riwayat']) : array_merge(request()->except('status', 'page'), ['tab' => 'riwayat']);
                                $colors = [
                                    'pending' => 'text-amber-900 bg-amber-100 border-amber-300',
                                    'processing' => 'text-blue-900 bg-blue-100 border-blue-300',
                                    'ready' => 'text-purple-900 bg-purple-100 border-purple-300',
                                    'completed' => 'text-emerald-900 bg-emerald-100 border-emerald-300',
                                    'cancelled' => 'text-rose-900 bg-rose-100 border-rose-300',
                                ];
                                $activeClass = $isActive ? ($colors[$sv] ?? 'bg-[#1B1F1D] text-white border-transparent') : 'text-[#5C7266] hover:text-[#1B1F1D] hover:bg-[#F5F7F6] border border-[#E5ECE8]';
                            @endphp
                            <a href="{{ route('admin.orders.index', $params) }}"
                               class="min-h-[44px] px-3.5 py-2 rounded-xl text-[13px] font-bold transition whitespace-nowrap flex items-center border {{ $activeClass }}">
                                {{ $sd['label'] }}
                                @if($sd['count'] > 0)
                                    <span class="ml-1.5 text-xs font-mono">{{ $sd['count'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Baris pencarian + filter tanggal --}}
                <div class="flex flex-col sm:flex-row gap-3">
                    {{-- Search --}}
                    <form action="{{ route('admin.orders.index') }}" method="GET" class="relative flex-1">
                        <input type="hidden" name="tab" value="riwayat">
                        @if(request('channel'))<input type="hidden" name="channel" value="{{ request('channel') }}">@endif
                        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari kode pesanan, nama, atau nomor HP…"
                               class="w-full min-h-[44px] pl-10 pr-9 py-2.5 rounded-xl border border-[#E5ECE8] bg-white text-sm text-[#1B1F1D] placeholder-[#9BA8A2] focus:outline-none focus:border-[#1F6B4A] transition shadow-xs">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#9BA8A2]">
                            <i class="fa-solid fa-magnifying-glass text-sm" aria-hidden="true"></i>
                        </span>
                        @if(request('search'))
                            <a href="{{ route('admin.orders.index', array_merge(request()->except('search', 'page'), ['tab' => 'riwayat'])) }}"
                               class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#9BA8A2] hover:text-rose-500 transition"
                               title="Hapus pencarian">
                                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                            </a>
                        @endif
                    </form>

                    {{-- Filter Tanggal --}}
                    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex gap-2 items-center">
                        <input type="hidden" name="tab" value="riwayat">
                        @if(request('channel'))<input type="hidden" name="channel" value="{{ request('channel') }}">@endif
                        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                        <input type="date" name="date" value="{{ request('date', '') }}"
                               class="min-h-[44px] px-3 py-2 rounded-xl border border-[#E5ECE8] bg-white text-sm font-mono text-[#1B1F1D] focus:outline-none focus:border-[#1F6B4A] transition">
                        <button type="submit"
                                class="min-h-[44px] px-4 py-2 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-sm font-semibold text-[#1B1F1D] transition btn-press">
                            Cari
                        </button>
                        @if(request('date'))
                            <a href="{{ route('admin.orders.index', array_merge(request()->except('date', 'page'), ['tab' => 'riwayat'])) }}"
                               class="min-h-[44px] px-3 py-2 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-sm text-[#5C7266] transition btn-press flex items-center gap-1.5">
                                <i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i>Hapus
                            </a>
                        @endif
                    </form>
                </div>

                {{-- Note: pesanan deprecated tidak ditampilkan --}}
                @if($deprecatedOrdersCount > 0)
                    <p class="text-sm text-[#5C7266]">
                        {{ $deprecatedOrdersCount }} pesanan lama dari metode yang sudah tidak dipakai tidak ditampilkan.
                    </p>
                @endif

                {{-- ========================================================
                     TABEL PESANAN
                     ======================================================== --}}
                <div class="bg-white border rounded-2xl overflow-hidden shadow-xs" style="border-color: var(--admin-border-card, #E5ECE8);">

                    {{-- Mobile Card List (< 768px) --}}
                    <div class="md:hidden divide-y" style="border-color: var(--admin-border-card, #E5ECE8);">
                        @forelse($orders as $order)
                            <div class="p-4 space-y-3 hover:bg-[#F5F7F6] transition-colors">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-mono font-extrabold text-sm" style="color: var(--admin-text-main, #1B1F1D);">{{ $order->code }}</span>
                                            <span class="text-[13px] text-[#5C7266] font-mono">{{ $order->created_at->format('d/m H:i') }} WIB</span>
                                        </div>
                                        <p class="font-bold text-sm mt-0.5 truncate" style="color: var(--admin-text-main, #1B1F1D);">{{ $order->customer_name }}</p>
                                        <span class="text-[13px] text-[#5C7266] font-mono block">{{ $order->customer_phone && $order->customer_phone !== '-' ? $order->customer_phone : 'Kasir' }}</span>
                                        @if($order->delivery_address)
                                            <span class="text-[13px] text-[#5C7266] line-clamp-1 mt-0.5 block">📍 {{ $order->delivery_address }}</span>
                                        @endif
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <span class="font-mono font-extrabold text-sm block" style="color: var(--admin-text-main, #1B1F1D);">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                        <span class="text-[13px] font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">
                                            {{ $order->payment_status === 'paid' ? '● Lunas' : '○ Belum Bayar' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t" style="border-color: var(--admin-border-card, #E5ECE8);">
                                    <div>
                                        @if($order->channel === 'zendo')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F0F7F4] text-[#1F6B4A] border border-[#C5DCCE] text-[13px] font-bold">
                                                <img src="{{ asset('images/logos/zendo-courier.png') }}" alt="Zendo" class="w-3.5 h-3.5 rounded-full object-cover">
                                                Zendo
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F5F7F6] text-[#1B1F1D] border border-[#E5ECE8] text-[13px] font-bold">
                                                <i class="fa-solid fa-store text-[#1F6B4A] text-xs" aria-hidden="true"></i>
                                                {{ $order->order_type === 'take_away' ? 'Bawa Pulang' : 'Makan di Cafe' }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            <select name="status"
                                                    data-prev="{{ $order->status }}"
                                                    onchange="handleQuickStatusChange(this, '{{ $order->code }}')"
                                                    class="text-[13px] font-bold rounded-lg border px-2 py-1 cursor-pointer transition shadow-xs focus:outline-none
                                                           {{ $order->status === 'completed' ? 'bg-emerald-50 text-emerald-900 border-emerald-300' : ($order->status === 'processing' ? 'bg-blue-50 text-blue-900 border-blue-300' : ($order->status === 'ready' ? 'bg-purple-50 text-purple-900 border-purple-300' : ($order->status === 'cancelled' ? 'bg-rose-50 text-rose-900 border-rose-300' : 'bg-amber-50 text-amber-900 border-amber-300'))) }}">
                                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Diproses</option>
                                                <option value="ready" {{ $order->status === 'ready' ? 'selected' : '' }}>Siap Saji</option>
                                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Batal</option>
                                            </select>
                                        </form>
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                           class="min-h-[36px] px-3 py-1.5 rounded-lg bg-[#F5F7F6] hover:bg-[#E5ECE8] text-[#1B1F1D] text-[13px] font-bold transition btn-press">
                                            Detail
                                        </a>
                                        <a href="{{ route('admin.orders.receipt', $order->id) }}"
                                           target="_blank"
                                           class="p-1.5 rounded-lg bg-[#F5F7F6] hover:bg-[#E5ECE8] text-[#5C7266] transition btn-press"
                                           title="Cetak Nota">
                                            <i class="fa-solid fa-print text-sm" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-12 text-center text-[#5C7266]">
                                <div class="w-12 h-12 rounded-2xl bg-[#F5F7F6] flex items-center justify-center mx-auto mb-3 text-[#9BA8A2]">
                                    <i class="fa-solid fa-receipt text-xl" aria-hidden="true"></i>
                                </div>
                                <p class="font-bold text-sm text-[#1B1F1D]">Tidak ada pesanan ditemukan</p>
                                <p class="text-sm mt-1">Coba ubah filter atau kata kunci pencarian.</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Desktop Table (>= 768px) --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left text-sm text-[#1B1F1D]">
                            <thead class="bg-[#F5F7F6] text-[13px] font-semibold text-[#4A5F54] border-b" style="border-color: var(--admin-border-card, #E5ECE8);">
                                <tr>
                                    <th class="px-5 py-3.5 font-semibold">Kode & Waktu</th>
                                    <th class="px-5 py-3.5 font-semibold">Pemesan</th>
                                    <th class="px-5 py-3.5 font-semibold">Cara Pembelian</th>
                                    <th class="px-5 py-3.5 font-semibold">Total</th>
                                    <th class="px-5 py-3.5 font-semibold">Pembayaran</th>
                                    <th class="px-5 py-3.5 font-semibold">Status</th>
                                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y" style="border-color: var(--admin-border-card, #E5ECE8);">
                                @forelse($orders as $order)
                                    <tr class="hover:bg-[#F5F7F6] transition-colors">
                                        {{-- Kode & Waktu --}}
                                        <td class="px-5 py-4">
                                            <span class="font-mono font-bold block text-[15px]" style="color: var(--admin-text-main, #1B1F1D);">{{ $order->code }}</span>
                                            <span class="text-[13px] text-[#5C7266] font-mono">{{ $order->created_at->format('d/m/Y H:i') }} WIB</span>
                                        </td>

                                        {{-- Pemesan --}}
                                        <td class="px-5 py-4">
                                            <span class="font-bold block" style="color: var(--admin-text-main, #1B1F1D);">{{ $order->customer_name }}</span>
                                            <span class="text-[13px] text-[#5C7266] font-mono">{{ $order->customer_phone && $order->customer_phone !== '-' ? $order->customer_phone : 'Kasir' }}</span>
                                            @if($order->delivery_address)
                                                <span class="text-[13px] text-[#5C7266] line-clamp-1 mt-0.5 block" title="{{ $order->delivery_address }}">📍 {{ $order->delivery_address }}</span>
                                            @endif
                                        </td>

                                        {{-- Cara Pembelian --}}
                                        <td class="px-5 py-4">
                                            @if($order->channel === 'zendo')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F0F7F4] text-[#1F6B4A] border border-[#C5DCCE] text-[13px] font-bold">
                                                    <img src="{{ asset('images/logos/zendo-courier.png') }}" alt="Zendo" class="w-4 h-4 rounded-full object-cover">
                                                    Zendo
                                                </span>
                                                @if($order->delivery_fee > 0)
                                                    <span class="text-[13px] text-[#5C7266] font-mono block mt-1">Ongkir: Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                                                @endif
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F5F7F6] text-[#1B1F1D] border border-[#E5ECE8] text-[13px] font-bold">
                                                    <i class="fa-solid fa-store text-[#1F6B4A] text-xs" aria-hidden="true"></i>
                                                    {{ $order->order_type === 'take_away' ? 'Makan di Cafe – Bawa Pulang' : 'Makan di Cafe – Di Tempat' }}
                                                </span>
                                                <span class="text-[13px] text-[#5C7266] font-mono block mt-1">
                                                    {{ $order->effective_barcode_type === 'barcode' ? 'Barcode Garis' : 'QR Code' }}@if($order->table) · Meja #{{ $order->table->number }}@endif
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Total --}}
                                        <td class="px-5 py-4">
                                            <span class="font-mono font-bold block text-[15px]" style="color: var(--admin-text-main, #1B1F1D);">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                            @php $cnt = $order->items_count ?? $order->items->count(); @endphp
                                            @if($cnt)
                                                <span class="text-[13px] text-[#5C7266] font-mono">{{ $cnt }} item</span>
                                            @endif
                                        </td>

                                        {{-- Pembayaran --}}
                                        <td class="px-5 py-4">
                                            <span class="text-sm font-semibold block uppercase" style="color: var(--admin-text-main, #1B1F1D);">{{ $order->payment_method_label }}</span>
                                            <span class="text-[13px] font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">
                                                {{ $order->payment_status === 'paid' ? '● Lunas' : '○ Belum Bayar' }}
                                            </span>
                                        </td>

                                        {{-- Status & Ubah Cepat --}}
                                        <td class="px-5 py-4">
                                            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                <select name="status"
                                                        data-prev="{{ $order->status }}"
                                                        onchange="handleQuickStatusChange(this, '{{ $order->code }}')"
                                                        title="Ubah status pesanan"
                                                        class="text-[13px] font-bold rounded-xl border px-2.5 py-1.5 cursor-pointer transition shadow-xs focus:outline-none
                                                               {{ $order->status === 'completed' ? 'bg-emerald-50 text-emerald-900 border-emerald-300' : ($order->status === 'processing' ? 'bg-blue-50 text-blue-900 border-blue-300' : ($order->status === 'ready' ? 'bg-purple-50 text-purple-900 border-purple-300' : ($order->status === 'cancelled' ? 'bg-rose-50 text-rose-900 border-rose-300' : 'bg-amber-50 text-amber-900 border-amber-300'))) }}">
                                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Diproses</option>
                                                    <option value="ready" {{ $order->status === 'ready' ? 'selected' : '' }}>Siap Saji</option>
                                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Batal</option>
                                                </select>
                                            </form>
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="px-5 py-4 text-right">
                                            <div class="inline-flex items-center gap-1.5">
                                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                                   class="min-h-[36px] px-3 py-1.5 rounded-lg bg-[#F5F7F6] hover:bg-[#E5ECE8] text-[#1B1F1D] text-[13px] font-bold transition btn-press">
                                                    Detail
                                                </a>
                                                <a href="{{ route('admin.orders.receipt', $order->id) }}"
                                                   target="_blank"
                                                   class="p-1.5 rounded-lg bg-[#F5F7F6] hover:bg-[#E5ECE8] text-[#5C7266] transition btn-press"
                                                   title="Cetak Nota">
                                                    <i class="fa-solid fa-print text-sm" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-14 text-center text-[#5C7266]">
                                            @if($channelIsDisabled ?? false)
                                                <div class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center mx-auto mb-3">
                                                    <i class="fa-solid fa-eye-slash text-xl" aria-hidden="true"></i>
                                                </div>
                                                <p class="font-bold text-sm text-amber-900">Metode ini sedang nonaktif</p>
                                                <p class="text-sm text-amber-800/80 mt-1 max-w-sm mx-auto">Aktifkan di <button type="button" onclick="switchOrdersTab('pengaturan')" class="font-bold underline">tab Pengaturan Metode</button> untuk melihat riwayat.</p>
                                            @else
                                                <div class="w-12 h-12 rounded-2xl bg-[#F5F7F6] flex items-center justify-center mx-auto mb-3">
                                                    <i class="fa-solid fa-receipt text-xl" aria-hidden="true"></i>
                                                </div>
                                                <p class="font-bold text-sm text-[#1B1F1D]">Tidak ada pesanan ditemukan</p>
                                                <p class="text-sm mt-1">Coba ubah filter atau kata kunci pencarian.</p>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="p-4 border-t bg-[#F5F7F6]/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-[13px] text-[#5C7266]" style="border-color: var(--admin-border-card, #E5ECE8);">
                        <div>
                            @if($orders->total() > 0)
                                Menampilkan <span class="font-bold text-[#1B1F1D]">{{ $orders->firstItem() }}</span>–<span class="font-bold text-[#1B1F1D]">{{ $orders->lastItem() }}</span> dari <span class="font-bold text-[#1B1F1D]">{{ $orders->total() }}</span> pesanan
                            @else
                                Menampilkan 0 pesanan
                            @endif
                        </div>
                        @if($orders->hasPages())
                            <div class="flex items-center gap-1">
                                @if($orders->onFirstPage())
                                    <span class="px-3 py-1.5 rounded-lg border border-[#E5ECE8] bg-neutral-100 text-neutral-400 text-[13px] font-semibold cursor-not-allowed">&laquo; Sebelumnya</span>
                                @else
                                    <a href="{{ $orders->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-[#1B1F1D] text-[13px] font-semibold transition">&laquo; Sebelumnya</a>
                                @endif
                                <span class="px-3 py-1.5 rounded-lg bg-white border border-[#E5ECE8] text-[13px] font-bold text-[#1B1F1D]">
                                    Hal {{ $orders->currentPage() }} / {{ $orders->lastPage() }}
                                </span>
                                @if($orders->hasMorePages())
                                    <a href="{{ $orders->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-[#1B1F1D] text-[13px] font-semibold transition">Berikutnya &raquo;</a>
                                @else
                                    <span class="px-3 py-1.5 rounded-lg border border-[#E5ECE8] bg-neutral-100 text-neutral-400 text-[13px] font-semibold cursor-not-allowed">Berikutnya &raquo;</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>{{-- /#transaction-history-section --}}
        </div>{{-- /#tab-panel-riwayat --}}

        {{-- ================================================================
             TAB PANEL: PENGATURAN METODE
             ================================================================ --}}
        <div id="tab-panel-pengaturan"
             role="tabpanel"
             aria-labelledby="tab-btn-pengaturan"
             class="{{ $activeTab === 'pengaturan' ? '' : 'hidden' }} p-5 sm:p-6 space-y-6">

            {{-- Banner jika semua metode OFF --}}
            @if(! $orderModeDineIn && ! $orderModeZendoTracking && ! $orderModeZendoChat)
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-950 text-sm flex items-start gap-3">
                    <i class="fa-solid fa-triangle-exclamation text-amber-600 mt-0.5 shrink-0" aria-hidden="true"></i>
                    <div>
                        <strong class="block font-bold">Semua cara pemesanan sedang dimatikan.</strong>
                        <p class="text-amber-900 mt-0.5 m-0">Pelanggan tidak dapat memesan melalui website. Aktifkan minimal satu metode di bawah.</p>
                    </div>
                </div>
            @endif

            {{-- Form Pengaturan --}}
            <form action="{{ route('admin.orders.updateSettings') }}" method="POST" enctype="multipart/form-data" id="orderSettingsForm" class="space-y-6">
                @csrf
                <input type="hidden" name="tab" value="pengaturan">
                <input type="hidden" name="last_changed_mode" id="last_changed_mode" value="">

                {{-- Header form --}}
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-4 border-b" style="border-color: var(--admin-border-card, #E5ECE8);">
                    <div>
                        <h3 class="text-[18px] font-bold m-0" style="color: var(--admin-text-main, #1B1F1D);">Cara Pemesanan Kafe</h3>
                        <p class="text-sm text-[#5C7266] mt-0.5 m-0">Aktifkan atau nonaktifkan cara pemesanan yang tersedia untuk pelanggan.</p>
                    </div>
                </div>

                {{-- 2 Kartu Mode (grid 2 kolom) --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                    {{-- KARTU MODE 1: Makan di Cafe (Kasir) --}}
                    <div id="card_mode_dine_in"
                         class="p-5 rounded-2xl border transition-all space-y-4 flex flex-col justify-between {{ $orderModeDineIn ? 'bg-[#FAFDFB] border-[#1F6B4A]/40' : 'bg-[#F5F7F6] border-[#E5ECE8]' }}">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-xl bg-[#1F6B4A] text-white flex items-center justify-center text-base shadow-xs shrink-0">
                                        <i class="fa-solid fa-store" aria-hidden="true"></i>
                                    </span>
                                    <div>
                                        <h4 class="text-[15px] font-extrabold m-0" style="color: var(--admin-text-main, #1B1F1D);">Makan di Cafe</h4>
                                        <span id="badge_mode_dine_in"
                                              class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5
                                                     {{ $orderModeDineIn ? 'bg-[#E3F4EA] text-[#1F6B4A]' : 'bg-[#EAECEB] text-[#5C7266]' }}">
                                            {{ $orderModeDineIn ? '● Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>
                                </div>
                                {{-- Toggle --}}
                                <label class="relative inline-flex items-center cursor-pointer shrink-0 mt-0.5">
                                    <input type="checkbox" name="order_mode_dine_in" id="order_mode_dine_in" value="1"
                                           class="sr-only peer" {{ $orderModeDineIn ? 'checked' : '' }}
                                           onchange="handleModeSwitchChange('dine_in', this)">
                                    <div class="w-11 h-6 bg-neutral-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#1F6B4A]"></div>
                                </label>
                            </div>
                            <p class="text-sm text-[#5C7266] leading-relaxed m-0">
                                Pelanggan memesan makan di tempat atau bawa pulang dan mendapat slip dengan barcode/QR. Kasir memindai slip untuk konfirmasi lunas.
                            </p>
                        </div>

                        {{-- Sub-pengaturan: Pilihan Pembayaran & QRIS --}}
                        <div class="pt-4 border-t space-y-3" style="border-color: var(--admin-border-card, #E5ECE8);">
                            <span class="text-[13px] font-bold block" style="color: var(--admin-text-main, #1B1F1D);">Pilihan Pembayaran Kasir:</span>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="flex items-center gap-2 p-3 rounded-xl bg-white border border-[#E5ECE8] cursor-pointer hover:border-neutral-400 select-none">
                                    <input type="checkbox" name="order_dine_in_cash" value="1" class="accent-[#1F6B4A] w-4 h-4" {{ $orderDineInCash ? 'checked' : '' }}>
                                    <span class="font-semibold text-sm" style="color: var(--admin-text-main, #1B1F1D);">Tunai (Cash)</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 rounded-xl bg-white border border-[#E5ECE8] cursor-pointer hover:border-neutral-400 select-none">
                                    <input type="checkbox" name="order_dine_in_qris" id="order_dine_in_qris" value="1" class="accent-[#1F6B4A] w-4 h-4" {{ $orderDineInQris ? 'checked' : '' }} onchange="toggleQrisUploadWrap(this.checked)">
                                    <span class="font-semibold text-sm" style="color: var(--admin-text-main, #1B1F1D);">QRIS</span>
                                </label>
                            </div>

                            {{-- Upload Foto QRIS --}}
                            <div id="qris_upload_wrap" class="space-y-2">
                                <label class="block text-[13px] font-bold" style="color: var(--admin-text-main, #1B1F1D);">
                                    Foto Kode QRIS Kafe <span class="text-[#5C7266] font-normal">(opsional)</span>
                                </label>
                                @if(!empty($qrisImage) && file_exists(public_path($qrisImage)))
                                    <div class="p-3 rounded-xl bg-white border border-[#E5ECE8] flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <img src="{{ asset($qrisImage) }}" alt="QRIS Kafe" class="w-10 h-10 object-contain rounded border border-[#E5ECE8] bg-white shrink-0">
                                            <div class="min-w-0">
                                                <span class="text-[13px] font-bold block truncate" style="color: var(--admin-text-main, #1B1F1D);">QRIS Aktif</span>
                                                <span class="text-[13px] text-emerald-700 block">Tersimpan</span>
                                            </div>
                                        </div>
                                        <label class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-rose-600 hover:text-rose-800 cursor-pointer">
                                            <input type="checkbox" name="remove_qris_image" value="1" class="accent-rose-600">
                                            <span>Hapus</span>
                                        </label>
                                    </div>
                                @endif
                                <input type="file" name="qris_image" accept="image/png,image/jpeg,image/webp"
                                       class="w-full text-sm text-[#5C7266] file:mr-2 file:py-2 file:px-3 file:rounded-lg file:border file:border-[#E5ECE8] file:bg-[#F5F7F6] file:text-[13px] file:font-bold file:text-[#1B1F1D] hover:file:bg-[#E5ECE8] cursor-pointer">
                                <p class="text-[13px] text-[#5C7266] m-0">Format PNG/JPG/WebP, rasio 1:1, maks 2 MB.</p>
                            </div>
                        </div>
                    </div>

                    {{-- KARTU MODE 2: Antar via Zendo (Pelacakan Kurir) --}}
                    <div id="card_mode_zendo_tracking"
                         class="p-5 rounded-2xl border transition-all space-y-4 flex flex-col justify-between {{ $orderModeZendoTracking ? 'bg-[#FAFDFB] border-[#1F6B4A]/40' : 'bg-[#F5F7F6] border-[#E5ECE8]' }}">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-xl bg-[#1F6B4A] text-white flex items-center justify-center text-base shadow-xs shrink-0">
                                        <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>
                                    </span>
                                    <div>
                                        <h4 class="text-[15px] font-extrabold m-0" style="color: var(--admin-text-main, #1B1F1D);">Antar via Zendo</h4>
                                        <span id="badge_mode_zendo_tracking"
                                              class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5
                                                     {{ $orderModeZendoTracking ? 'bg-[#E3F4EA] text-[#1F6B4A]' : 'bg-[#EAECEB] text-[#5C7266]' }}">
                                            {{ $orderModeZendoTracking ? '● Aktif (Pelacakan)' : 'Nonaktif' }}
                                        </span>
                                    </div>
                                </div>
                                {{-- Toggle --}}
                                <label class="relative inline-flex items-center cursor-pointer shrink-0 mt-0.5">
                                    <input type="checkbox" name="order_mode_zendo_tracking" id="order_mode_zendo_tracking" value="1"
                                           class="sr-only peer" {{ $orderModeZendoTracking ? 'checked' : '' }}
                                           onchange="handleModeSwitchChange('tracking', this)">
                                    <div class="w-11 h-6 bg-neutral-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#1F6B4A]"></div>
                                </label>
                            </div>
                            <p class="text-sm text-[#5C7266] leading-relaxed m-0">
                                Pengantaran pesanan oleh kurir Zendo dengan pemantauan posisi kurir di peta interaktif secara langsung (live tracking GPS).
                            </p>
                            <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200 text-amber-900 text-[13px] flex items-start gap-2">
                                <i class="fa-solid fa-lock text-amber-700 mt-0.5 shrink-0 text-xs" aria-hidden="true"></i>
                                <span><strong>Saling mengunci:</strong> Menyalakan mode ini otomatis mematikan mode Chat Zendo di bawah.</span>
                            </div>
                        </div>

                        {{-- Pengaturan Nomor WA & Tarif --}}
                        <div class="pt-4 border-t space-y-3" style="border-color: var(--admin-border-card, #E5ECE8);">
                            <details class="group rounded-xl border bg-white overflow-hidden" style="border-color: var(--admin-border-card, #E5ECE8);">
                                <summary class="px-4 py-3 flex items-center justify-between font-bold text-[13px] cursor-pointer select-none hover:bg-[#F5F7F6] transition-colors" style="color: var(--admin-text-main, #1B1F1D);">
                                    <span class="flex items-center gap-2">
                                        <i class="fa-solid fa-sliders text-[#5C7266] text-xs" aria-hidden="true"></i>
                                        Pengaturan Pelacakan
                                    </span>
                                    <i class="fa-solid fa-chevron-down text-xs text-[#5C7266] group-open:rotate-180 transition-transform" aria-hidden="true"></i>
                                </summary>
                                <div class="p-4 border-t space-y-3 bg-[#FAFDFB]/60" style="border-color: var(--admin-border-card, #E5ECE8);">
                                    <div>
                                        <label for="zendo_whatsapp_mode2" class="block text-[13px] font-bold mb-1" style="color: var(--admin-text-main, #1B1F1D);">
                                            Nomor WhatsApp Zendo <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="text" id="zendo_whatsapp_mode2"
                                               value="{{ old('zendo_whatsapp', $zendoWhatsapp) }}"
                                               placeholder="085707300240"
                                               class="zendo-wa-input w-full min-h-[44px] px-3 py-2 rounded-xl border border-[#E5ECE8] bg-white text-sm font-mono font-semibold focus:outline-none focus:border-[#1F6B4A] transition">
                                        <span class="text-[13px] text-[#5C7266] mt-0.5 block">Tersinkronisasi dengan Kontak & Mode Chat (key: <code>zendo_whatsapp</code>).</span>
                                    </div>
                                    <div class="p-3 rounded-xl bg-[#F5F7F6] border border-[#E5ECE8] space-y-1 text-[13px]">
                                        <div class="flex justify-between text-[#5C7266]">
                                            <span>Tarif 0–3 km:</span>
                                            <strong class="font-mono text-[#1B1F1D]">Rp {{ number_format($zendoTariff['tier_0_3'] ?? 10000, 0, ',', '.') }}</strong>
                                        </div>
                                        <div class="flex justify-between text-[#5C7266]">
                                            <span>Tarif 3,1–4 km:</span>
                                            <strong class="font-mono text-[#1B1F1D]">Rp {{ number_format($zendoTariff['tier_3_4'] ?? 12000, 0, ',', '.') }}</strong>
                                        </div>
                                        <div class="flex justify-between text-[#5C7266]">
                                            <span>Tarif &gt;7 km:</span>
                                            <strong class="font-mono text-[#1B1F1D]">+Rp {{ number_format($zendoTariff['extra_per_km'] ?? 2500, 0, ',', '.') }}/km</strong>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.zendo.index') }}"
                                           class="inline-flex items-center gap-1.5 font-bold text-sm hover:underline"
                                           style="color: #1F6B4A;">
                                            <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
                                            Buka Pengaturan Armada & Tarif Zendo
                                        </a>
                                    </div>
                                </div>
                            </details>
                        </div>
                    </div>

                    {{-- KARTU MODE 3: Hanya Chat ke Zendo (WhatsApp) --}}
                    <div id="card_mode_zendo_chat"
                         class="p-5 rounded-2xl border transition-all space-y-4 flex flex-col justify-between {{ $orderModeZendoChat ? 'bg-[#FAFDFB] border-[#1F6B4A]/40' : 'bg-[#F5F7F6] border-[#E5ECE8]' }}">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-base shadow-xs shrink-0">
                                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                    </span>
                                    <div>
                                        <h4 class="text-[15px] font-extrabold m-0" style="color: var(--admin-text-main, #1B1F1D);">Hanya Chat ke Zendo</h4>
                                        <span id="badge_mode_zendo_chat"
                                              class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5
                                                     {{ $orderModeZendoChat ? 'bg-[#E3F4EA] text-[#1F6B4A]' : 'bg-[#EAECEB] text-[#5C7266]' }}">
                                            {{ $orderModeZendoChat ? '● Aktif (Chat WA)' : 'Nonaktif' }}
                                        </span>
                                    </div>
                                </div>
                                {{-- Toggle --}}
                                <label class="relative inline-flex items-center cursor-pointer shrink-0 mt-0.5">
                                    <input type="checkbox" name="order_mode_zendo_chat" id="order_mode_zendo_chat" value="1"
                                           class="sr-only peer" {{ $orderModeZendoChat ? 'checked' : '' }}
                                           onchange="handleModeSwitchChange('chat', this)">
                                    <div class="w-11 h-6 bg-neutral-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#1F6B4A]"></div>
                                </label>
                            </div>
                            <p class="text-sm text-[#5C7266] leading-relaxed m-0">
                                Pesanan langsung dikirim lewat WhatsApp ke nomor Zendo dengan draf pesan otomatis tanpa peta pelacakan kurir.
                            </p>
                            <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200 text-amber-900 text-[13px] flex items-start gap-2">
                                <i class="fa-solid fa-lock text-amber-700 mt-0.5 shrink-0 text-xs" aria-hidden="true"></i>
                                <span><strong>Saling mengunci:</strong> Menyalakan mode ini otomatis mematikan mode Pelacakan Kurir di atas.</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t space-y-2" style="border-color: var(--admin-border-card, #E5ECE8);">
                            <label for="zendo_whatsapp" class="block text-[13px] font-bold" style="color: var(--admin-text-main, #1B1F1D);">
                                Nomor WhatsApp Zendo <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="zendo_whatsapp" name="zendo_whatsapp"
                                   value="{{ old('zendo_whatsapp', $zendoWhatsapp) }}"
                                   placeholder="085707300240"
                                   class="zendo-wa-input w-full min-h-[44px] px-3 py-2 rounded-xl border border-[#E5ECE8] bg-white text-sm font-mono font-semibold focus:outline-none focus:border-[#1F6B4A] transition">
                            <span class="text-[13px] text-[#5C7266] block">Tersinkronisasi dengan halaman Kontak (key: <code>zendo_whatsapp</code>).</span>
                        </div>
                    </div>

                    {{-- KARTU MODE 4: GrabFood (Mitra Pesanan) — tetap ada di pengaturan saja --}}
                    <div id="card_mode_grabfood"
                         class="p-5 rounded-2xl border transition-all space-y-4 flex flex-col justify-between {{ $orderModeGrabfood ? 'bg-[#FAFDFB] border-[#00B14F]/40' : 'bg-[#F5F7F6] border-[#E5ECE8]' }}">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-xl bg-white border border-emerald-200 text-[#00B14F] flex items-center justify-center text-base shadow-xs shrink-0 p-1">
                                        <img src="{{ asset('images/logos/grabfood.png') }}" alt="GrabFood" class="w-7 h-7 object-contain">
                                    </span>
                                    <div>
                                        <h4 class="text-[15px] font-extrabold m-0" style="color: var(--admin-text-main, #1B1F1D);">GrabFood</h4>
                                        <span id="badge_mode_grabfood"
                                              class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5
                                                     {{ $orderModeGrabfood ? 'bg-emerald-50 text-[#008C3E]' : 'bg-[#EAECEB] text-[#5C7266]' }}">
                                            {{ $orderModeGrabfood ? '● Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>
                                </div>
                                {{-- Toggle --}}
                                <label class="relative inline-flex items-center cursor-pointer shrink-0 mt-0.5">
                                    <input type="checkbox" name="order_mode_grabfood" id="order_mode_grabfood" value="1"
                                           class="sr-only peer" {{ $orderModeGrabfood ? 'checked' : '' }}
                                           onchange="handleModeSwitchChange('grabfood', this)">
                                    <div class="w-11 h-6 bg-neutral-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#00B14F]"></div>
                                </label>
                            </div>
                            <p class="text-sm text-[#5C7266] leading-relaxed m-0">
                                Pelanggan memesan via GrabFood melalui link outlet kafe. Driver Grab menyampaikan pesanan langsung ke kasir (tanpa barcode).
                            </p>
                            <p class="text-[13px] text-[#5C7266] bg-[#F5F7F6] border border-[#E5ECE8] rounded-xl p-3 m-0">
                                <i class="fa-solid fa-circle-info text-xs mr-1" aria-hidden="true"></i>
                                Pesanan GrabFood dicatat secara terpisah dan tidak muncul di tab Riwayat Pesanan.
                            </p>
                        </div>

                        <div class="pt-4 border-t space-y-2" style="border-color: var(--admin-border-card, #E5ECE8);">
                            <label for="grabfood_url" class="block text-[13px] font-bold" style="color: var(--admin-text-main, #1B1F1D);">Tautan Resto GrabFood Kafe</label>
                            <input type="url" id="grabfood_url" name="grabfood_url"
                                   value="{{ old('grabfood_url', $grabfoodUrl) }}"
                                   placeholder="https://food.grab.com/id/id/restaurant/..."
                                   class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-[#E5ECE8] bg-white text-sm font-mono font-semibold focus:outline-none focus:border-[#1F6B4A] transition">
                            @if(!empty($grabfoodUrl))
                                <a href="{{ $grabfoodUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 font-bold text-[13px] text-[#008C3E] hover:underline">
                                    <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
                                    Tes Buka Outlet GrabFood
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Template Chat WhatsApp Zendo --}}
                <div class="p-5 rounded-2xl border space-y-3" style="border-color: var(--admin-border-card, #E5ECE8); background-color: #FAFDFB;">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                        <div>
                            <label for="zendoChatTemplateTextarea" class="text-[15px] font-bold flex items-center gap-1.5 m-0" style="color: var(--admin-text-main, #1B1F1D);">
                                <i class="fa-solid fa-comment-dots text-emerald-600" aria-hidden="true"></i>
                                Template Pesan WhatsApp ke Zendo
                            </label>
                            <p class="text-[13px] mt-0.5 m-0 text-[#5C7266]">Draf teks ini otomatis tersusun saat pelanggan mengirim pesanan ke WhatsApp Zendo.</p>
                        </div>
                        <button type="button"
                                onclick="document.getElementById('resetTemplateForm').submit();"
                                class="min-h-[44px] px-4 py-2 rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-[#1B1F1D] text-[13px] font-bold transition flex items-center gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-rotate-left text-xs" aria-hidden="true"></i>
                            Reset ke Bawaan
                        </button>
                    </div>

                    {{-- Chip variabel --}}
                    <div>
                        <span class="text-[13px] font-semibold text-[#5C7266] block mb-1.5">Klik variabel untuk menyisipkan ke template:</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach(['{kode_pesanan}', '{nama}', '{telepon}', '{alamat}', '{daftar_pesanan}', '{total}', '{subtotal}', '{ongkir}', '{catatan}'] as $var)
                                <button type="button" onclick="insertVariable('{{ $var }}')"
                                        class="px-2.5 py-1 rounded-lg bg-white hover:bg-[#F5F7F6] border border-[#E5ECE8] text-[13px] font-mono font-bold text-[#1B1F1D] transition cursor-pointer">
                                    {{ $var }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <textarea id="zendoChatTemplateTextarea" name="zendo_chat_template" rows="6"
                              class="w-full p-3 rounded-xl border border-[#E5ECE8] bg-white text-sm font-mono text-[#1B1F1D] leading-relaxed focus:outline-none focus:border-[#1F6B4A] transition resize-y">{{ old('zendo_chat_template', $zendoChatTemplate) }}</textarea>
                </div>

                {{-- Tombol Simpan --}}
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-3 border-t" style="border-color: var(--admin-border-card, #E5ECE8);">
                    <div id="unsavedSettingsNotice" class="hidden text-sm font-semibold text-amber-900 bg-amber-50 border border-amber-300 px-4 py-2.5 rounded-xl flex items-center gap-2 shadow-xs">
                        <i class="fa-solid fa-circle-exclamation text-amber-600 shrink-0" aria-hidden="true"></i>
                        <span>Ada perubahan yang belum disimpan.</span>
                    </div>
                    <div class="flex items-center justify-end gap-3 ml-auto">
                        <button type="submit" id="btnSaveOrderSettings"
                                class="min-h-[44px] px-6 py-2.5 rounded-xl font-bold text-sm uppercase tracking-wide transition shadow-sm flex items-center justify-center gap-2 cursor-pointer btn-press"
                                style="background-color: #1F6B4A; color: #FFFFFF;">
                            <i class="fa-solid fa-floppy-disk text-xs" aria-hidden="true"></i>
                            <span>Simpan Pengaturan</span>
                        </button>
                    </div>
                </div>
            </form>

            {{-- Form Reset Template (tersembunyi) --}}
            <form id="resetTemplateForm" action="{{ route('admin.orders.resetTemplate') }}" method="POST" class="hidden"
                  onsubmit="return confirm('Kembalikan format pesan chat WhatsApp ke format standar bawaan?');">
                @csrf
            </form>
        </div>{{-- /#tab-panel-pengaturan --}}
    </div>{{-- /.tab-container --}}

</div>

{{-- =========================================================================
     JAVASCRIPT
     ========================================================================= --}}
<script>
    // ── Tab switching ──────────────────────────────────────────────────────────
    function switchOrdersTab(tab, event) {
        if (event) { event.preventDefault(); }

        const panels = { riwayat: 'tab-panel-riwayat', pengaturan: 'tab-panel-pengaturan' };
        const btns   = { riwayat: 'tab-btn-riwayat',   pengaturan: 'tab-btn-pengaturan' };

        Object.keys(panels).forEach(t => {
            const panel = document.getElementById(panels[t]);
            const btn   = document.getElementById(btns[t]);
            if (!panel || !btn) return;

            const isActive = t === tab;
            panel.classList.toggle('hidden', !isActive);
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');

            const activeClass  = ['border-[#1F6B4A]', 'text-[#1F6B4A]', 'bg-[#F0F7F4]'];
            const inactiveClass = ['border-transparent', 'text-[#5C7266]'];
            if (isActive) {
                activeClass.forEach(c => btn.classList.add(c));
                inactiveClass.forEach(c => btn.classList.remove(c));
            } else {
                activeClass.forEach(c => btn.classList.remove(c));
                inactiveClass.forEach(c => btn.classList.add(c));
            }
        });

        // Update URL without reload
        try {
            const url = new URL(window.location.href);
            url.searchParams.set('tab', tab);
            history.pushState({}, '', url.toString());
        } catch (e) {}
    }

    // ── Mode switch handlers ───────────────────────────────────────────────────
    function confirmDisableLastMode(inputEl) {
        if (!inputEl.checked) {
            const dineIn   = document.getElementById('order_mode_dine_in')?.checked || false;
            const tracking = document.getElementById('order_mode_zendo_tracking')?.checked || false;
            const chat     = document.getElementById('order_mode_zendo_chat')?.checked || false;
            const grab     = document.getElementById('order_mode_grabfood')?.checked || false;
            const totalActive = [dineIn, tracking, chat, grab].filter(Boolean).length;
            if (totalActive === 0) {
                const confirmed = confirm(
                    'Perhatian: Ini adalah saluran pesanan terakhir yang masih aktif.\n\n' +
                    'Jika Anda mematikannya, semua cara pemesanan akan dinonaktifkan.\n\n' +
                    'Apakah Anda yakin ingin mematikan saluran ini?'
                );
                if (!confirmed) { inputEl.checked = true; return false; }
            }
        }
        return true;
    }

    function handleModeSwitchChange(mode, inputEl) {
        if (!confirmDisableLastMode(inputEl)) {
            if (mode === 'dine_in') updateDineInState(true);
            else if (mode === 'tracking') toggleZendoMode('tracking', true);
            else if (mode === 'chat') toggleZendoMode('chat', true);
            else if (mode === 'grabfood') updateGrabfoodState(true);
            return;
        }
        if (mode === 'dine_in')  updateDineInState(inputEl.checked);
        else if (mode === 'tracking' || mode === 'chat') toggleZendoMode(mode, inputEl.checked);
        else if (mode === 'grabfood') updateGrabfoodState(inputEl.checked);
        markSettingsAsUnsaved();
    }

    function markSettingsAsUnsaved() {
        const notice = document.getElementById('unsavedSettingsNotice');
        const btn    = document.getElementById('btnSaveOrderSettings');
        if (notice) notice.classList.remove('hidden');
        if (btn)    btn.classList.add('ring-4', 'ring-[#1F6B4A]/30');
    }

    function updateDineInState(checked) {
        const card  = document.getElementById('card_mode_dine_in');
        const badge = document.getElementById('badge_mode_dine_in');
        if (!card || !badge) return;
        const activeCard  = ['bg-[#FAFDFB]', 'border-[#1F6B4A]/40'];
        const inactiveCard = ['bg-[#F5F7F6]', 'border-[#E5ECE8]'];
        if (checked) {
            activeCard.forEach(c => card.classList.add(c));
            inactiveCard.forEach(c => card.classList.remove(c));
            badge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5 bg-[#E3F4EA] text-[#1F6B4A]';
            badge.innerText = '● Aktif';
        } else {
            inactiveCard.forEach(c => card.classList.add(c));
            activeCard.forEach(c => card.classList.remove(c));
            badge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5 bg-[#EAECEB] text-[#5C7266]';
            badge.innerText = 'Nonaktif';
        }
    }

    function updateGrabfoodState(checked) {
        const card  = document.getElementById('card_mode_grabfood');
        const badge = document.getElementById('badge_mode_grabfood');
        if (!card || !badge) return;
        if (checked) {
            card.classList.remove('bg-[#F5F7F6]', 'border-[#E5ECE8]');
            card.classList.add('bg-[#FAFDFB]', 'border-[#00B14F]/40');
            badge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5 bg-emerald-50 text-[#008C3E]';
            badge.innerText = '● Aktif';
        } else {
            card.classList.remove('bg-[#FAFDFB]', 'border-[#00B14F]/40');
            card.classList.add('bg-[#F5F7F6]', 'border-[#E5ECE8]');
            badge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5 bg-[#EAECEB] text-[#5C7266]';
            badge.innerText = 'Nonaktif';
        }
    }

    function toggleZendoMode(toggledMode, isChecked) {
        const trackingInput = document.getElementById('order_mode_zendo_tracking');
        const chatInput     = document.getElementById('order_mode_zendo_chat');
        const lastChanged   = document.getElementById('last_changed_mode');
        const trackingCard  = document.getElementById('card_mode_zendo_tracking');
        const trackingBadge = document.getElementById('badge_mode_zendo_tracking');
        const chatCard      = document.getElementById('card_mode_zendo_chat');
        const chatBadge     = document.getElementById('badge_mode_zendo_chat');

        if (toggledMode === 'tracking' && isChecked) { chatInput.checked = false; lastChanged.value = 'tracking'; }
        else if (toggledMode === 'chat' && isChecked) { trackingInput.checked = false; lastChanged.value = 'chat'; }
        else { lastChanged.value = ''; }

        const activeCard   = ['bg-[#FAFDFB]', 'border-[#1F6B4A]/40'];
        const inactiveCard = ['bg-[#F5F7F6]', 'border-[#E5ECE8]'];

        // Tracking card
        if (trackingInput.checked) {
            activeCard.forEach(c => trackingCard.classList.add(c));
            inactiveCard.forEach(c => trackingCard.classList.remove(c));
            trackingBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5 bg-[#E3F4EA] text-[#1F6B4A]';
            trackingBadge.innerText = '● Aktif (Pelacakan)';
        } else {
            inactiveCard.forEach(c => trackingCard.classList.add(c));
            activeCard.forEach(c => trackingCard.classList.remove(c));
            trackingBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5 bg-[#EAECEB] text-[#5C7266]';
            trackingBadge.innerText = 'Nonaktif';
        }
        // Chat card
        if (chatInput.checked) {
            activeCard.forEach(c => chatCard.classList.add(c));
            inactiveCard.forEach(c => chatCard.classList.remove(c));
            chatBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5 bg-[#E3F4EA] text-[#1F6B4A]';
            chatBadge.innerText = '● Aktif (Chat WA)';
        } else {
            inactiveCard.forEach(c => chatCard.classList.add(c));
            activeCard.forEach(c => chatCard.classList.remove(c));
            chatBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[13px] font-bold mt-0.5 bg-[#EAECEB] text-[#5C7266]';
            chatBadge.innerText = 'Nonaktif';
        }
    }

    function toggleQrisUploadWrap(checked) {
        const wrap = document.getElementById('qris_upload_wrap');
        if (wrap) wrap.style.display = checked ? 'block' : 'none';
    }

    // ── Rekap export helpers ──────────────────────────────────────────────────
    function toggleRecapPeriodInputs(period) {
        ['daily', 'weekly', 'monthly'].forEach(p => {
            const el = document.getElementById('recapInputWrap_' + p);
            if (el) { if (p === period) el.classList.remove('hidden'); else el.classList.add('hidden'); }
        });
    }

    function submitRecapExport(format, newTab) {
        const form     = document.getElementById('recapExportForm');
        const fmtInput = document.getElementById('recapFormatInput');
        if (!form || !fmtInput) return;
        fmtInput.value = format;
        if (newTab) form.setAttribute('target', '_blank');
        else form.removeAttribute('target');
        form.submit();
    }

    // ── Template variable insert ──────────────────────────────────────────────
    function insertVariable(tag) {
        const textarea = document.getElementById('zendoChatTemplateTextarea');
        if (!textarea) return;
        const start = textarea.selectionStart;
        const end   = textarea.selectionEnd;
        textarea.value = textarea.value.substring(0, start) + tag + textarea.value.substring(end);
        textarea.focus();
        textarea.selectionStart = textarea.selectionEnd = start + tag.length;
    }

    // ── Quick status change ───────────────────────────────────────────────────
    function handleQuickStatusChange(selectEl, orderCode) {
        const newStatus  = selectEl.value;
        const prevStatus = selectEl.getAttribute('data-prev') || selectEl.defaultValue;
        if (newStatus === 'cancelled') {
            if (!confirm(`Konfirmasi: Batalkan pesanan ${orderCode}?`)) { selectEl.value = prevStatus; return false; }
        } else if (newStatus === 'completed') {
            if (!confirm(`Konfirmasi: Tandai pesanan ${orderCode} sebagai Selesai?`)) { selectEl.value = prevStatus; return false; }
        }
        selectEl.setAttribute('data-prev', newStatus);
        selectEl.form.submit();
    }

    // ── DOMContentLoaded ──────────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', () => {
        // Pulihkan posisi scroll setelah simpan pengaturan
        try {
            const savedScroll = sessionStorage.getItem('admin_orders_scroll');
            if (savedScroll !== null) {
                sessionStorage.removeItem('admin_orders_scroll');
                requestAnimationFrame(() => window.scrollTo({ top: Number(savedScroll), behavior: 'instant' }));
            }
        } catch (e) {}

        // Tandai belum disimpan saat ada perubahan di form
        const settingsForm = document.getElementById('orderSettingsForm');
        if (settingsForm) {
            settingsForm.addEventListener('change', e => {
                if (e.target && e.target.type !== 'submit') markSettingsAsUnsaved();
            });
            settingsForm.addEventListener('submit', () => {
                try { sessionStorage.setItem('admin_orders_scroll', window.scrollY.toString()); } catch (e) {}
                const btn = document.getElementById('btnSaveOrderSettings');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-xs"></i><span>Menyimpan...</span>';
                }
            });
        }

        // Sinkronisasi dua-arah nomor WhatsApp Zendo
        const waInputs = document.querySelectorAll('.zendo-wa-input');
        waInputs.forEach(input => {
            input.addEventListener('input', function() {
                waInputs.forEach(other => { if (other !== this) other.value = this.value; });
            });
        });
    });
</script>
@endsection
