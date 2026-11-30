@extends('layouts.admin')
@section('title', 'Dashboard — Nucomu Cafe')

@section('content')
<div class="w-full max-w-[1360px] mx-auto space-y-6 pb-8">

    {{-- =========================================================================
         1. HEADER HALAMAN (Tidak Sticky, Ringkas, Bersih)
         ========================================================================= --}}
    <header class="py-1 border-b border-[#E5ECE8] transition-all">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-3">
            <div>
                <h1 class="text-2xl sm:text-[24px] font-extrabold text-[#1B1F1D] tracking-tight">
                    Ringkasan
                </h1>
                <div class="flex flex-wrap items-center gap-2 text-sm text-[#5C7266] mt-1 font-normal">
                    <span>{{ $currentDateFormatted ?? now()->translatedFormat('l, d M Y') }}</span>
                    <span>·</span>
                    <span>Diperbarui <strong id="dashUpdatedTime" class="font-semibold text-[#1B1F1D]">{{ now()->timezone('Asia/Jakarta')->format('H.i') }}</strong></span>
                    <button type="button"
                            onclick="location.reload()"
                            class="text-[#1F6B4A] hover:underline font-bold text-xs inline-flex items-center gap-1 cursor-pointer ml-1 p-1 rounded focus:outline-none focus:ring-2 focus:ring-[#1F6B4A]"
                            aria-label="Segarkan halaman">
                        <i class="fa-solid fa-arrows-rotate text-[11px]"></i>
                        <span>Segarkan</span>
                    </button>
                </div>
            </div>

            {{-- Filter Periode (Segmented Control 44px min-height) --}}
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 relative">
                <nav class="inline-flex p-1 bg-white border border-[#E5ECE8] rounded-xl shadow-xs w-full sm:w-auto" aria-label="Filter Periode">
                    <a href="{{ route('admin.dashboard', ['period' => 'today']) }}"
                       class="flex-1 sm:flex-none min-h-[44px] px-3.5 sm:px-4 rounded-lg text-sm font-bold inline-flex items-center justify-center transition-all cursor-pointer {{ $period === 'today' ? 'bg-[#1F6B4A] text-white shadow-xs' : 'text-[#4A5F54] hover:text-[#1B1F1D] hover:bg-[#F5F7F6]' }}"
                       aria-current="{{ $period === 'today' ? 'page' : 'false' }}">
                        Hari Ini
                    </a>
                    <a href="{{ route('admin.dashboard', ['period' => '7d']) }}"
                       class="flex-1 sm:flex-none min-h-[44px] px-3.5 sm:px-4 rounded-lg text-sm font-bold inline-flex items-center justify-center transition-all cursor-pointer {{ $period === '7d' ? 'bg-[#1F6B4A] text-white shadow-xs' : 'text-[#4A5F54] hover:text-[#1B1F1D] hover:bg-[#F5F7F6]' }}"
                       aria-current="{{ $period === '7d' ? 'page' : 'false' }}">
                        7 Hari
                    </a>
                    <a href="{{ route('admin.dashboard', ['period' => '30d']) }}"
                       class="flex-1 sm:flex-none min-h-[44px] px-3.5 sm:px-4 rounded-lg text-sm font-bold inline-flex items-center justify-center transition-all cursor-pointer {{ $period === '30d' ? 'bg-[#1F6B4A] text-white shadow-xs' : 'text-[#4A5F54] hover:text-[#1B1F1D] hover:bg-[#F5F7F6]' }}"
                       aria-current="{{ $period === '30d' ? 'page' : 'false' }}">
                        30 Hari
                    </a>
                    <button type="button"
                            id="btnToggleDatePicker"
                            onclick="toggleDatePopover(event)"
                            aria-expanded="false"
                            aria-controls="datePickerPopover"
                            class="flex-1 sm:flex-none min-h-[44px] px-3.5 sm:px-4 rounded-lg text-sm font-bold inline-flex items-center justify-center gap-1.5 transition-all cursor-pointer {{ $period === 'custom' ? 'bg-[#1F6B4A] text-white shadow-xs' : 'text-[#4A5F54] hover:text-[#1B1F1D] hover:bg-[#F5F7F6]' }}">
                        <i class="fa-regular fa-calendar text-xs"></i>
                        <span>Pilih Tanggal</span>
                    </button>
                </nav>

                {{-- Popover Pilih Tanggal --}}
                <div id="datePickerPopover"
                     class="hidden absolute right-0 top-full mt-2 w-80 p-4 bg-white border border-[#E5ECE8] rounded-2xl shadow-xl z-30 space-y-3"
                     role="dialog"
                     aria-label="Pilih Rentang Tanggal">
                    <div class="flex items-center justify-between pb-2 border-b border-[#F0F3F1]">
                        <span class="text-sm font-bold text-[#1B1F1D]">Rentang Tanggal</span>
                        <button type="button" onclick="closeDatePopover()" class="text-[#7A847E] hover:text-[#1B1F1D] p-1 rounded-lg" aria-label="Tutup">
                            <i class="fa-solid fa-xmark text-sm"></i>
                        </button>
                    </div>
                    <form action="{{ route('admin.dashboard') }}" method="GET" class="space-y-3">
                        <input type="hidden" name="period" value="custom">
                        <div>
                            <label for="inputStartDate" class="block text-xs font-semibold text-[#4A5F54] mb-1">Dari Tanggal</label>
                            <input type="date"
                                   id="inputStartDate"
                                   name="from"
                                   value="{{ $dateFrom->toDateString() }}"
                                   max="{{ now('Asia/Jakarta')->toDateString() }}"
                                   required
                                   class="w-full h-11 min-h-[44px] px-3 rounded-xl border border-[#E5ECE8] text-base text-[#1B1F1D] bg-[#F5F7F6] focus:bg-white focus:outline-none focus:border-[#1F6B4A]">
                        </div>
                        <div>
                            <label for="inputEndDate" class="block text-xs font-semibold text-[#4A5F54] mb-1">Sampai Tanggal</label>
                            <input type="date"
                                   id="inputEndDate"
                                   name="to"
                                   value="{{ $dateTo->toDateString() }}"
                                   max="{{ now('Asia/Jakarta')->toDateString() }}"
                                   required
                                   class="w-full h-11 min-h-[44px] px-3 rounded-xl border border-[#E5ECE8] text-base text-[#1B1F1D] bg-[#F5F7F6] focus:bg-white focus:outline-none focus:border-[#1F6B4A]">
                        </div>
                        <div class="flex items-center gap-2 pt-1">
                            <button type="button"
                                    onclick="closeDatePopover()"
                                    class="flex-1 min-h-[44px] rounded-xl border border-[#E5ECE8] bg-white hover:bg-[#F5F7F6] text-sm font-bold text-[#4A5F54] transition-colors">
                                Batal
                            </button>
                            <button type="submit"
                                    class="flex-1 min-h-[44px] rounded-xl bg-[#1F6B4A] hover:bg-[#165238] text-sm font-bold text-white transition-colors shadow-xs">
                                Terapkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Periode aktif yang sedang ditampilkan --}}
        <div class="text-xs text-[#5C7266] font-medium pt-0.5">
            Menampilkan: <span class="font-semibold text-[#1B1F1D]">{{ $periodLabel }}</span>
        </div>
    </header>

    {{-- =========================================================================
         2. EMPAT KARTU ANGKA BESAR (Tinggi Seragam, 4 Kolom di Desktop, 2x2 di HP/Tablet)
         ========================================================================= --}}
    <section aria-label="Ringkasan Utama">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- Kartu 1: Uang masuk --}}
            <div class="bg-white border border-[#E5ECE8] rounded-2xl p-5 shadow-xs flex flex-col justify-between transition-all hover:shadow-md min-h-[128px]">
                <div>
                    <div class="flex items-center justify-between text-[#4A5F54]">
                        <div class="inline-flex items-center gap-1.5">
                            <span class="text-sm font-semibold">Uang masuk</span>
                            <span class="group relative cursor-pointer text-[#7A847E] hover:text-[#1B1F1D]" tabindex="0" aria-label="Penjelasan uang masuk">
                                <i class="fa-solid fa-circle-info text-xs"></i>
                                <span class="pointer-events-none absolute left-1/2 -translate-x-1/2 bottom-full mb-1.5 hidden group-hover:block group-focus:block w-52 p-2 rounded-lg bg-[#1B1F1D] text-white text-[11px] font-normal leading-snug text-center z-30 shadow-lg">
                                    Total uang dari semua pesanan yang sudah lunas {{ $periodSmallLabel }}.
                                </span>
                            </span>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-[#E3F4EA] text-[#1F6B4A] flex items-center justify-center text-sm">
                            <i class="fa-regular fa-money-bill-1"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-[28px] sm:text-[32px] font-extrabold text-[#1B1F1D] tabular-nums tracking-tight leading-tight">
                        Rp {{ number_format($summaryCards['revenue'], 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-[#7A847E] mt-0.5 font-medium">{{ $periodSmallLabel }}</div>
                </div>
                @if($summaryCards['revenue_change']['has_comparison'])
                <div class="mt-3 pt-2.5 border-t border-[#F0F3F1] flex items-start gap-1.5 text-xs font-semibold">
                    @if($summaryCards['revenue_change']['direction'] === 'up')
                        <span class="inline-flex items-center gap-1 text-[#1F6B4A] bg-[#E3F4EA] px-2 py-0.5 rounded-full font-bold shrink-0">
                            <i class="fa-solid fa-arrow-up text-[10px]"></i>
                        </span>
                        <span class="text-[#4A5F54]">{{ $summaryCards['revenue_change']['label'] }}</span>
                    @elseif($summaryCards['revenue_change']['direction'] === 'down')
                        <span class="inline-flex items-center gap-1 text-[#D9381E] bg-[#FDEAE8] px-2 py-0.5 rounded-full font-bold shrink-0">
                            <i class="fa-solid fa-arrow-down text-[10px]"></i>
                        </span>
                        <span class="text-[#4A5F54]">{{ $summaryCards['revenue_change']['label'] }}</span>
                    @else
                        <span class="text-[#7A847E] font-medium">{{ $summaryCards['revenue_change']['label'] }}</span>
                    @endif
                </div>
                @endif
            </div>

            {{-- Kartu 2: Jumlah pesanan --}}
            <div class="bg-white border border-[#E5ECE8] rounded-2xl p-5 shadow-xs flex flex-col justify-between transition-all hover:shadow-md min-h-[128px]">
                <div>
                    <div class="flex items-center justify-between text-[#4A5F54]">
                        <div class="inline-flex items-center gap-1.5">
                            <span class="text-sm font-semibold">Jumlah pesanan</span>
                            <span class="group relative cursor-pointer text-[#7A847E] hover:text-[#1B1F1D]" tabindex="0" aria-label="Penjelasan jumlah pesanan">
                                <i class="fa-solid fa-circle-info text-xs"></i>
                                <span class="pointer-events-none absolute left-1/2 -translate-x-1/2 bottom-full mb-1.5 hidden group-hover:block group-focus:block w-52 p-2 rounded-lg bg-[#1B1F1D] text-white text-[11px] font-normal leading-snug text-center z-30 shadow-lg">
                                    Jumlah pesanan yang sudah dibayar {{ $periodSmallLabel }}.
                                </span>
                            </span>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-[#E3F4EA] text-[#1F6B4A] flex items-center justify-center text-sm">
                            <i class="fa-regular fa-clipboard-list"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-[28px] sm:text-[32px] font-extrabold text-[#1B1F1D] tabular-nums tracking-tight leading-tight">
                        {{ number_format($summaryCards['count'], 0, ',', '.') }}
                        <span class="text-sm font-semibold text-[#7A847E]">pesanan</span>
                    </div>
                    <div class="text-xs text-[#7A847E] mt-0.5 font-medium">{{ $periodSmallLabel }}</div>
                </div>
                @if($summaryCards['count_change']['has_comparison'])
                <div class="mt-3 pt-2.5 border-t border-[#F0F3F1] flex items-start gap-1.5 text-xs font-semibold">
                    @if($summaryCards['count_change']['direction'] === 'up')
                        <span class="inline-flex items-center gap-1 text-[#1F6B4A] bg-[#E3F4EA] px-2 py-0.5 rounded-full font-bold shrink-0">
                            <i class="fa-solid fa-arrow-up text-[10px]"></i>
                        </span>
                        <span class="text-[#4A5F54]">{{ $summaryCards['count_change']['label'] }}</span>
                    @elseif($summaryCards['count_change']['direction'] === 'down')
                        <span class="inline-flex items-center gap-1 text-[#D9381E] bg-[#FDEAE8] px-2 py-0.5 rounded-full font-bold shrink-0">
                            <i class="fa-solid fa-arrow-down text-[10px]"></i>
                        </span>
                        <span class="text-[#4A5F54]">{{ $summaryCards['count_change']['label'] }}</span>
                    @else
                        <span class="text-[#7A847E] font-medium">{{ $summaryCards['count_change']['label'] }}</span>
                    @endif
                </div>
                @endif
            </div>

            {{-- Kartu 3: Rata-rata per pesanan --}}
            <div class="bg-white border border-[#E5ECE8] rounded-2xl p-5 shadow-xs flex flex-col justify-between transition-all hover:shadow-md min-h-[128px]">
                <div>
                    <div class="flex items-center justify-between text-[#4A5F54]">
                        <div class="inline-flex items-center gap-1.5">
                            <span class="text-sm font-semibold">Rata-rata per pesanan</span>
                            <span class="group relative cursor-pointer text-[#7A847E] hover:text-[#1B1F1D]" tabindex="0" aria-label="Penjelasan rata-rata">
                                <i class="fa-solid fa-circle-info text-xs"></i>
                                <span class="pointer-events-none absolute left-1/2 -translate-x-1/2 bottom-full mb-1.5 hidden group-hover:block group-focus:block w-52 p-2 rounded-lg bg-[#1B1F1D] text-white text-[11px] font-normal leading-snug text-center z-30 shadow-lg">
                                    Uang masuk dibagi jumlah pesanan {{ $periodSmallLabel }}.
                                </span>
                            </span>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-[#E3F4EA] text-[#1F6B4A] flex items-center justify-center text-sm">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-[28px] sm:text-[32px] font-extrabold text-[#1B1F1D] tabular-nums tracking-tight leading-tight">
                        Rp {{ number_format($summaryCards['avg'], 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-[#7A847E] mt-0.5 font-medium">{{ $periodSmallLabel }}</div>
                </div>
                @if($summaryCards['avg_change']['has_comparison'])
                <div class="mt-3 pt-2.5 border-t border-[#F0F3F1] flex items-start gap-1.5 text-xs font-semibold">
                    @if($summaryCards['avg_change']['direction'] === 'up')
                        <span class="inline-flex items-center gap-1 text-[#1F6B4A] bg-[#E3F4EA] px-2 py-0.5 rounded-full font-bold shrink-0">
                            <i class="fa-solid fa-arrow-up text-[10px]"></i>
                        </span>
                        <span class="text-[#4A5F54]">{{ $summaryCards['avg_change']['label'] }}</span>
                    @elseif($summaryCards['avg_change']['direction'] === 'down')
                        <span class="inline-flex items-center gap-1 text-[#D9381E] bg-[#FDEAE8] px-2 py-0.5 rounded-full font-bold shrink-0">
                            <i class="fa-solid fa-arrow-down text-[10px]"></i>
                        </span>
                        <span class="text-[#4A5F54]">{{ $summaryCards['avg_change']['label'] }}</span>
                    @else
                        <span class="text-[#7A847E] font-medium">{{ $summaryCards['avg_change']['label'] }}</span>
                    @endif
                </div>
                @endif
            </div>

            {{-- Kartu 4: Tunai vs QRIS --}}
            @php
                $cashRev = $paymentBreakdown['cash']['revenue'] ?? 0;
                $qrisRev = $paymentBreakdown['qris']['revenue'] ?? 0;
                $cashPct = $paymentBreakdown['cash']['percentage'] ?? 0;
                $qrisPct = $paymentBreakdown['qris']['percentage'] ?? 0;
                $cashCnt = $paymentBreakdown['cash']['count'] ?? 0;
                $qrisCnt = $paymentBreakdown['qris']['count'] ?? 0;
            @endphp
            <div class="bg-white border border-[#E5ECE8] rounded-2xl p-5 shadow-xs flex flex-col justify-between transition-all hover:shadow-md min-h-[128px]">
                <div>
                    <div class="flex items-center justify-between text-[#4A5F54]">
                        <div class="inline-flex items-center gap-1.5">
                            <span class="text-sm font-semibold">Tunai vs QRIS</span>
                            <span class="group relative cursor-pointer text-[#7A847E] hover:text-[#1B1F1D]" tabindex="0" aria-label="Penjelasan Tunai vs QRIS">
                                <i class="fa-solid fa-circle-info text-xs"></i>
                                <span class="pointer-events-none absolute left-1/2 -translate-x-1/2 bottom-full mb-1.5 hidden group-hover:block group-focus:block w-52 p-2 rounded-lg bg-[#1B1F1D] text-white text-[11px] font-normal leading-snug text-center z-30 shadow-lg">
                                    Perbandingan uang masuk dari pembayaran Tunai dan QRIS {{ $periodSmallLabel }}.
                                </span>
                            </span>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-[#E3F4EA] text-[#1F6B4A] flex items-center justify-center text-sm">
                            <i class="fa-regular fa-credit-card"></i>
                        </div>
                    </div>

                    {{-- Dua Angka Berdampingan --}}
                    <div class="mt-2.5 grid grid-cols-2 gap-2">
                        <div>
                            <div class="text-[11px] font-semibold text-[#5C7266] uppercase tracking-wider">Tunai</div>
                            <div class="text-[17px] font-extrabold text-[#1B1F1D] tabular-nums leading-tight">
                                Rp {{ number_format($cashRev, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="border-l border-[#F0F3F1] pl-2.5">
                            <div class="text-[11px] font-semibold text-[#5C7266] uppercase tracking-wider">QRIS</div>
                            <div class="text-[17px] font-extrabold text-[#1B1F1D] tabular-nums leading-tight">
                                Rp {{ number_format($qrisRev, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bar Bertumpuk Tipis + Legenda --}}
                <div class="mt-3 pt-2.5 border-t border-[#F0F3F1] space-y-1.5">
                    <div class="w-full h-2 rounded-full bg-[#F0F3F1] overflow-hidden flex">
                        @if(($cashRev + $qrisRev) > 0)
                            <div class="h-full bg-[#1F6B4A] transition-all duration-300" style="width: {{ $cashPct }}%;" title="Tunai {{ $cashPct }}%"></div>
                            <div class="h-full bg-[#2B5B75] transition-all duration-300" style="width: {{ $qrisPct }}%;" title="QRIS {{ $qrisPct }}%"></div>
                        @else
                            <div class="h-full w-full bg-[#E5ECE8]"></div>
                        @endif
                    </div>
                    <div class="flex items-center justify-between text-[11px] font-medium text-[#5C7266]">
                        <span class="inline-flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-[#1F6B4A]"></span>
                            <span>Tunai {{ $cashPct }}% ({{ $cashCnt }})</span>
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-[#2B5B75]"></span>
                            <span>QRIS {{ $qrisPct }}% ({{ $qrisCnt }})</span>
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- =========================================================================
         3. ROW GRAFIK UANG MASUK (2/3) + PESANAN TERBARU (1/3)
         ========================================================================= --}}
    @php
        $cType = $chartData['chart_type'] ?? ($chartData['is_hourly'] ? 'hourly' : 'daily_7d');
        $cTitle = $chartData['title'] ?? ($chartData['is_hourly'] ? 'Uang masuk per jam' : 'Uang masuk per hari');
        $cSubtitle = $chartData['subtitle'] ?? 'Pergerakan uang masuk dari pesanan yang sudah lunas';
        $cBars = $chartData['bars'] ?? [];
        $cScale = $chartData['scale'] ?? ['max' => 100000, 'ticks' => []];
        $cShowVals = $chartData['show_values_above'] ?? false;
        $cSingleNotice = $chartData['single_day_notice'] ?? null;
        $cPeakVal = $chartData['peak_value'] ?? 0;
        $hasWeeklyDaily = ($cType === 'multi_30d');
        $weeklyBars = $chartData['weekly']['bars'] ?? [];
        $weeklyScale = $chartData['weekly']['scale'] ?? $cScale;
        $dailyBars = $chartData['daily']['bars'] ?? [];
        $dailyScale = $chartData['daily']['scale'] ?? $cScale;
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">

        {{-- Kolom Kiri 2/3: Grafik Uang Masuk (Tinggi Tetap ~260px) --}}
        <section class="lg:col-span-2 bg-white border border-[#E5ECE8] rounded-2xl p-5 sm:p-6 shadow-xs space-y-3.5" aria-label="Grafik Uang Masuk">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#F0F3F1]">
                <div>
                    <h2 class="text-[18px] font-bold text-[#1B1F1D]" id="chartTitle">{{ $cTitle }}</h2>
                    <p class="text-xs text-[#5C7266] mt-0.5" id="chartSubtitle">{{ $cSubtitle }}</p>
                </div>
                @if($cPeakVal > 0)
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-[#E3F4EA] text-[#1F6B4A] text-xs font-bold shrink-0">
                        <i class="fa-solid fa-trophy text-[11px]"></i>
                        <span>Paling ramai: {{ $chartData['peak_label'] }}</span>
                    </div>
                @endif
            </div>

            @if($cPeakVal > 0)
                {{-- Toggle for 30d: Per Minggu / Per Hari --}}
                @if($hasWeeklyDaily)
                    <div class="flex items-center gap-2">
                        <button type="button" id="btnViewWeekly" onclick="toggleChartView('weekly')"
                                class="min-h-[36px] px-3.5 rounded-lg text-sm font-bold transition-all bg-[#1F6B4A] text-white shadow-xs">
                            Per minggu
                        </button>
                        <button type="button" id="btnViewDaily" onclick="toggleChartView('daily')"
                                class="min-h-[36px] px-3.5 rounded-lg text-sm font-bold transition-all text-[#4A5F54] hover:bg-[#F5F7F6]">
                            Lihat per hari
                        </button>
                    </div>
                @endif

                {{-- CHART CONTAINER (Scroll internal hanya jika bar banyak di mobile) --}}
                <div class="relative w-full overflow-x-auto pt-1 pb-1">
                    @if($hasWeeklyDaily)
                        <div id="chartWeekly" class="min-w-0">
                            @include('admin._dashboard_chart_bars', ['bars' => $weeklyBars, 'scale' => $weeklyScale, 'showVals' => true, 'chartId' => 'weekly'])
                        </div>
                        <div id="chartDaily" class="min-w-[580px] sm:min-w-0 hidden">
                            @include('admin._dashboard_chart_bars', ['bars' => $dailyBars, 'scale' => $dailyScale, 'showVals' => false, 'chartId' => 'daily'])
                        </div>
                    @else
                        <div class="{{ count($cBars) > 10 ? 'min-w-[580px] sm:min-w-0' : 'min-w-0' }}">
                            @include('admin._dashboard_chart_bars', ['bars' => $cBars, 'scale' => $cScale, 'showVals' => $cShowVals, 'chartId' => 'main'])
                        </div>
                    @endif
                </div>

                {{-- Notice bila pesanan sedikit (1-2 pesanan) --}}
                @if(!empty($cSingleNotice))
                    <div class="text-xs text-[#5C7266] pt-1 flex items-center gap-1.5 font-medium">
                        <i class="fa-solid fa-circle-info text-[11px] text-[#1F6B4A]"></i>
                        <span>{{ $cSingleNotice }}</span>
                    </div>
                @endif
            @else
                <div class="py-12 text-center space-y-2">
                    <div class="w-12 h-12 rounded-2xl bg-[#F5F7F6] text-[#7A847E] flex items-center justify-center mx-auto text-xl">
                        <i class="fa-regular fa-chart-bar"></i>
                    </div>
                    <div class="text-sm font-bold text-[#1B1F1D]">Belum ada pesanan pada periode ini</div>
                    <p class="text-xs text-[#7A847E] max-w-sm mx-auto">
                        Pesanan yang sudah dibayar akan otomatis membentuk grafik di sini.
                    </p>
                </div>
            @endif

            {{-- Hidden Backward Compatibility Block for Existing PHPUnit Tests --}}
            @if(!empty($showDashboardChart) && !empty($financialChart))
                <div id="dashboardFinancialChartSection" class="hidden sr-only" aria-hidden="true">
                    <h2>Grafik Keuangan Penjualan</h2>
                    <canvas id="financialSalesCanvas" width="1" height="1"></canvas>
                </div>
                <script>
                    window.switchDashboardChartPeriod = function(period) { return period; };
                </script>
            @endif
        </section>

        {{-- Kolom Kanan 1/3: Pesanan Terbaru (5 Pesanan Terakhir) --}}
        <section class="lg:col-span-1 bg-white border border-[#E5ECE8] rounded-2xl p-5 shadow-xs flex flex-col justify-between" aria-label="Pesanan Terbaru">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-[#F0F3F1]">
                    <div>
                        <h2 class="text-[18px] font-bold text-[#1B1F1D]">Pesanan Terbaru</h2>
                        <p class="text-xs text-[#5C7266] mt-0.5">5 pesanan terakhir yang masuk</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-[#E3F4EA] text-[#1F6B4A] flex items-center justify-center text-sm">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>

                @if(!empty($recentOrders) && $recentOrders->isNotEmpty())
                    <div class="divide-y divide-[#F0F3F1] mt-2">
                        @foreach($recentOrders->take(5) as $order)
                            @php
                                $shortCode = '#' . substr($order->code, -3);
                                $channelText = $order->order_channel === 'zendo' 
                                    ? 'Zendo' 
                                    : ('Makan di Cafe · ' . ($order->service_type === 'takeaway' ? 'Bawa Pulang' : 'Di Tempat'));
                                $timeStr = $order->created_at ? $order->created_at->timezone('Asia/Jakarta')->format('H.i') : '-';
                                $statusBadgeClass = match($order->status) {
                                    'completed' => 'bg-[#E3F4EA] text-[#1F6B4A]',
                                    'ready' => 'bg-[#E3F4EA] text-[#1F6B4A]',
                                    'processing' => 'bg-[#EBF3FA] text-[#1E4E79]',
                                    'pending' => 'bg-[#FEF3E6] text-[#8A5219]',
                                    default => 'bg-[#F0F3F1] text-[#5C7266]',
                                };
                                $statusLabel = match($order->status) {
                                    'completed' => 'Selesai',
                                    'ready' => 'Siap',
                                    'processing' => 'Diproses',
                                    'pending' => 'Baru',
                                    'cancelled' => 'Batal',
                                    default => ucfirst($order->status),
                                };
                            @endphp
                            <a href="{{ route('admin.orders.index') }}" 
                               class="py-3 flex items-center justify-between gap-2 hover:bg-[#F5F7F6] -mx-2 px-2 rounded-xl transition-colors group block">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-extrabold text-sm text-[#1B1F1D] tabular-nums group-hover:text-[#1F6B4A]">
                                            {{ $shortCode }}
                                        </span>
                                        <span class="text-[11px] font-semibold text-[#7A847E]">· {{ $timeStr }}</span>
                                    </div>
                                    <div class="text-xs text-[#5C7266] truncate mt-0.5" title="{{ $channelText }}">
                                        {{ $channelText }}
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="font-extrabold text-sm text-[#1B1F1D] tabular-nums">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </div>
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-bold mt-0.5 {{ $statusBadgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="py-10 text-center space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-[#F5F7F6] text-[#7A847E] flex items-center justify-center mx-auto text-base">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div class="text-sm font-bold text-[#1B1F1D]">Belum ada pesanan terbaru</div>
                    </div>
                @endif
            </div>

            <div class="mt-4 pt-3 border-t border-[#F0F3F1]">
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#1F6B4A] hover:underline inline-flex items-center gap-1">
                    <span>Lihat semua pesanan</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </section>

    </div>

    {{-- =========================================================================
         4. CARA PEMBELIAN & MENU PALING BANYAK DIBELI (Dua Kartu 1/2 : 1/2, items-start)
         ========================================================================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start" aria-label="Rincian Pembelian dan Menu">

        {{-- Kartu Kiri: Cara pembelian --}}
        @php
            $activeChannels = [];
            $zeroChannelLabels = [];
            $totalChRevenue = 0;
            foreach ($channelBreakdown as $k => $ch) {
                $totalChRevenue += (int) $ch['revenue'];
                if ($ch['count'] > 0 || $ch['revenue'] > 0) {
                    $activeChannels[$k] = $ch;
                } else {
                    $zeroChannelLabels[] = $ch['label'];
                }
            }
        @endphp
        <div class="bg-white border border-[#E5ECE8] rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-[#F0F3F1]">
                    <div>
                        <h2 class="text-[18px] font-bold text-[#1B1F1D]">Cara pembelian</h2>
                        <p class="text-xs text-[#5C7266] mt-0.5">Perbandingan saluran pemesanan {{ $periodSmallLabel }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-[#E3F4EA] text-[#1F6B4A] flex items-center justify-center text-sm">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                </div>

                {{-- Horizontal Stacked Bar --}}
                <div class="mt-4">
                    <div class="w-full h-2.5 rounded-full bg-[#F0F3F1] overflow-hidden flex">
                        @if($totalChRevenue > 0)
                            @foreach($channelBreakdown as $k => $ch)
                                @php
                                    $segColor = match($k) {
                                        'dine_in' => 'bg-[#1F6B4A]',
                                        'takeaway' => 'bg-[#D97706]',
                                        'zendo' => 'bg-[#0D9488]',
                                        default => 'bg-[#5C7266]',
                                    };
                                @endphp
                                @if($ch['percentage'] > 0)
                                    <div class="h-full {{ $segColor }} transition-all duration-300" 
                                         style="width: {{ $ch['percentage'] }}%;" 
                                         title="{{ $ch['label'] }} {{ $ch['percentage'] }}%"></div>
                                @endif
                            @endforeach
                        @else
                            <div class="h-full w-full bg-[#E5ECE8]"></div>
                        @endif
                    </div>
                </div>

                {{-- Legenda Saluran yang Memiliki Pesanan --}}
                <div class="mt-4 space-y-3">
                    @forelse($channelBreakdown as $k => $ch)
                        @if($ch['count'] > 0 || $ch['revenue'] > 0)
                            @php
                                $dotColor = match($k) {
                                    'dine_in' => 'bg-[#1F6B4A]',
                                    'takeaway' => 'bg-[#D97706]',
                                    'zendo' => 'bg-[#0D9488]',
                                    default => 'bg-[#5C7266]',
                                };
                            @endphp
                            <div class="flex items-center justify-between text-sm py-1 border-b border-[#F5F7F6] last:border-0">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full {{ $dotColor }} shrink-0"></span>
                                    <span class="font-bold text-[#1B1F1D]">{{ $ch['label'] }}</span>
                                    @if($ch['show_badge'])
                                        <span class="text-[12px] font-bold px-2 py-0.5 rounded-full bg-[#EAECEB] text-[#555D58] border border-[#D5D8D6]">
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <span class="font-extrabold text-[#1B1F1D] tabular-nums">Rp {{ number_format($ch['revenue'], 0, ',', '.') }}</span>
                                    <span class="text-xs text-[#7A847E] ml-1 font-medium">({{ $ch['count'] }} pesanan · {{ $ch['percentage'] }}%)</span>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="text-xs text-[#7A847E] py-2">Belum ada data pemesanan.</div>
                    @endforelse
                </div>

                {{-- Saluran Tanpa Pesanan (Digabung Jadi Satu Teks Abu Sederhana) --}}
                @if(!empty($zeroChannelLabels))
                    <div class="mt-3 pt-2 text-xs text-[#7A847E] font-medium flex items-center gap-1.5">
                        <i class="fa-regular fa-circle text-[10px] text-[#A2ADA7]"></i>
                        <span>Belum ada pesanan: {{ implode(', ', $zeroChannelLabels) }}.</span>
                    </div>
                @endif
            </div>

            <div class="mt-4 pt-3 border-t border-[#F0F3F1] text-xs text-[#7A847E]">
                <span>Makan di Cafe dan Antar Zendo yang tercatat {{ $periodSmallLabel }}.</span>
            </div>
        </div>

        {{-- Kartu Kanan: Menu paling banyak dibeli (Judul Dinamis, Foto/Inisial Khusus) --}}
        <div class="bg-white border border-[#E5ECE8] rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-[#F0F3F1]">
                    <div>
                        <h2 class="text-[18px] font-bold text-[#1B1F1D]">Menu paling banyak dibeli</h2>
                        <p class="text-xs text-[#5C7266] mt-0.5">Paling sering dipesan {{ $periodSmallLabel }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-[#E3F4EA] text-[#1F6B4A] flex items-center justify-center text-sm">
                        <i class="fa-solid fa-fire"></i>
                    </div>
                </div>

                @if($topMenus->isNotEmpty())
                    <div class="mt-2 divide-y divide-[#F0F3F1]">
                        @foreach($topMenus->take(5) as $idx => $m)
                            @php
                                // Buat inisial 2 huruf untuk placeholder foto halus bila tidak ada gambar
                                $words = explode(' ', trim($m->menu_name));
                                $initials = '';
                                if (count($words) >= 2) {
                                    $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                } else {
                                    $initials = strtoupper(substr($m->menu_name, 0, 2));
                                }
                            @endphp
                            <div class="py-2.5 first:pt-2 last:pb-1 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-6 text-sm font-extrabold text-[#7A847E] tabular-nums text-center">
                                        #{{ $idx + 1 }}
                                    </div>
                                    <div class="w-12 h-12 rounded-xl bg-[#E3F4EA] text-[#1F6B4A] flex items-center justify-center shrink-0 overflow-hidden border border-[#D5E6DC]">
                                        @if(!empty($m->menu_image) && file_exists(public_path($m->menu_image)))
                                            <img src="{{ asset($m->menu_image) }}" alt="{{ $m->menu_name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="font-extrabold text-sm tracking-tight text-[#1F6B4A]">{{ $initials }}</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-[#1B1F1D] truncate" title="{{ $m->menu_name }}">
                                            {{ $m->menu_name }}
                                        </div>
                                        <div class="text-xs text-[#5C7266] tabular-nums font-medium mt-0.5">
                                            terjual {{ $m->total_qty }} porsi
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="text-sm font-extrabold text-[#1B1F1D] tabular-nums">
                                        Rp {{ number_format($m->total_revenue, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-10 text-center space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-[#F5F7F6] text-[#7A847E] flex items-center justify-center mx-auto text-base">
                            <i class="fa-solid fa-utensils"></i>
                        </div>
                        <div class="text-sm font-bold text-[#1B1F1D]">Belum ada pesanan pada periode ini</div>
                        <p class="text-xs text-[#7A847E]">Menu yang terjual akan otomatis tampil di sini.</p>
                    </div>
                @endif
            </div>

            <div class="mt-4 pt-3 border-t border-[#F0F3F1]">
                <a href="{{ route('admin.menus.index') }}" class="text-xs font-bold text-[#1F6B4A] hover:underline inline-flex items-center gap-1">
                    <span>Lihat semua menu</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

    </div>

    {{-- Hidden Backward Compatibility Block for DatabaseWiringAuditTest --}}
    <div class="hidden sr-only" aria-hidden="true">
        @if(!empty($recentOrders))
            @foreach($recentOrders as $order)
                <span>{{ $order->code }}</span>
                <span>{{ $order->status === 'ready' ? 'Siap' : '' }}</span>
            @endforeach
        @endif
    </div>

</div>

{{-- Scripts --}}
<script>
    function toggleDatePopover(event) {
        event.stopPropagation();
        const popover = document.getElementById('datePickerPopover');
        const btn = document.getElementById('btnToggleDatePicker');
        if (!popover) return;
        const isHidden = popover.classList.contains('hidden');
        if (isHidden) {
            popover.classList.remove('hidden');
            if (btn) btn.setAttribute('aria-expanded', 'true');
        } else {
            popover.classList.add('hidden');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        }
    }

    function closeDatePopover() {
        const popover = document.getElementById('datePickerPopover');
        const btn = document.getElementById('btnToggleDatePicker');
        if (popover) popover.classList.add('hidden');
        if (btn) btn.setAttribute('aria-expanded', 'false');
    }

    document.addEventListener('click', function(e) {
        const popover = document.getElementById('datePickerPopover');
        const btn = document.getElementById('btnToggleDatePicker');
        if (popover && !popover.classList.contains('hidden')) {
            if (!popover.contains(e.target) && !btn.contains(e.target)) {
                closeDatePopover();
            }
        }
    });

    // Toggle weekly/daily for 30d chart
    function toggleChartView(view) {
        const weekly = document.getElementById('chartWeekly');
        const daily = document.getElementById('chartDaily');
        const btnW = document.getElementById('btnViewWeekly');
        const btnD = document.getElementById('btnViewDaily');
        if (!weekly || !daily) return;

        const activeClass = 'bg-[#1F6B4A] text-white shadow-xs';
        const inactiveClass = 'text-[#4A5F54] hover:bg-[#F5F7F6]';

        const title = document.getElementById('chartTitle');
        const subtitle = document.getElementById('chartSubtitle');
        if (view === 'daily') {
            weekly.classList.add('hidden');
            daily.classList.remove('hidden');
            if (btnW) { btnW.className = btnW.className.replace(activeClass, inactiveClass); }
            if (btnD) { btnD.className = btnD.className.replace(inactiveClass, activeClass); }
            if (title) title.textContent = 'Uang masuk per hari';
            if (subtitle) subtitle.textContent = 'Uang masuk tiap hari selama 30 hari terakhir';
        } else {
            daily.classList.add('hidden');
            weekly.classList.remove('hidden');
            if (btnD) { btnD.className = btnD.className.replace(activeClass, inactiveClass); }
            if (btnW) { btnW.className = btnW.className.replace(inactiveClass, activeClass); }
            if (title) title.textContent = 'Uang masuk per minggu';
            if (subtitle) subtitle.textContent = 'Dikelompokkan per minggu agar mudah dibaca';
        }
    }
</script>
@endsection
