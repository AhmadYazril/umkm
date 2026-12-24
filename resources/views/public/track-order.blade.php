@extends('layouts.app')
@section('title', 'Lacak Pesanan — Nucomu Cafe')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<section class="nu-page-shell md:pt-28 pb-16 bg-[#FAFAF9] dark:bg-[var(--bg-page)] min-h-screen text-[var(--text)]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-left md:text-center max-w-xl md:mx-auto mb-8 sm:mb-10">
            <span class="nu-eyebrow mb-2">Status Pesanan</span>
            <h1 class="nu-page-title !mt-0 md:text-5xl md:mx-auto">
                Lacak Pesanan
            </h1>
            <p class="nu-page-subtitle md:mx-auto">
                Masukkan Kode Pesanan Anda (contoh: NCM-20261009-001) untuk memantau status pesanan secara real-time.
            </p>

            <form action="{{ route('order.track') }}" method="GET" class="mt-6 flex items-center bg-[var(--surface-solid)] border border-[var(--border)] rounded-[10px] p-1 focus-within:border-[var(--field-focus)] transition-all">
                <input type="text" name="code" value="{{ request('code') }}" placeholder="Masukkan Kode Pesanan..." required
                    class="w-full min-h-[44px] bg-transparent px-3.5 sm:px-4 py-2 text-base sm:text-sm text-[var(--text)] placeholder:text-[var(--text-faint)] focus:outline-none uppercase font-body font-editorial-num font-semibold tracking-wider">
                <button type="submit" class="min-h-[44px] bg-[var(--accent-solid)] text-[var(--accent-solid-text)] font-semibold px-5 py-2 rounded-[8px] hover:bg-[var(--accent-solid-hover)] transition-colors flex items-center space-x-2 shrink-0 text-xs sm:text-sm cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span>Lacak</span>
                </button>
            </form>
        </div>

        @if(isset($order) && $order)
            <div class="bg-[var(--surface-solid)] border border-[var(--border)] rounded-[14px] p-5 sm:p-8 space-y-6 shadow-[var(--shadow-soft)]">
                
                {{-- Status Header --}}
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between border-b border-[var(--border)] pb-5 gap-4">
                    <div>
                        <span class="nu-eyebrow mb-1">Kode Pesanan</span>
                        <h2 class="text-xl sm:text-2xl font-bold text-[var(--text)] font-body font-editorial-num tracking-wide">{{ $order->code }}</h2>
                        <p class="text-xs text-[var(--text-muted)] mt-1">Pemesan: {{ $order->customer_name }} ({{ $order->masked_phone }})</p>
                    </div>

                    <div>
                        @if($order->status === 'pending')
                            <span class="inline-flex items-center px-4 py-2 rounded-full bg-[var(--badge-bg)] text-[var(--text)] border border-[var(--border)] text-xs font-bold uppercase tracking-wider">
                                Menunggu Konfirmasi
                            </span>
                        @elseif($order->status === 'processing')
                            <span class="inline-flex items-center px-4 py-2 rounded-full bg-[var(--badge-bg)] text-[var(--text)] border border-[var(--border-strong)] text-xs font-bold uppercase tracking-wider">
                                Sedang Diproses Barista / Dapur
                            </span>
                        @elseif($order->status === 'ready')
                            <span class="inline-flex items-center px-4 py-2 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-xs font-bold uppercase tracking-wider">
                                Siap Diambil / Disajikan
                            </span>
                        @elseif($order->status === 'completed')
                            <span class="inline-flex items-center px-4 py-2 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-xs font-bold uppercase tracking-wider">
                                Selesai / Siap Diambil
                            </span>
                        @elseif($order->status === 'cancelled')
                            <span class="inline-flex items-center px-4 py-2 rounded-full bg-[var(--error-bg)] text-[var(--error-text)] border border-[var(--error-border)] text-xs font-bold uppercase tracking-wider">
                                Dibatalkan
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Status Timeline Progress --}}
                @if($order->status !== 'cancelled')
                    <div class="py-4">
                        <div class="grid grid-cols-3 gap-2 relative">
                            {{-- Step 1 --}}
                            <div class="text-center space-y-2">
                                <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center font-bold text-xs transition-all {{ in_array($order->status, ['pending', 'processing', 'ready', 'completed']) ? 'bg-[var(--accent-solid)] text-[var(--accent-solid-text)] shadow-sm' : 'bg-[var(--badge-bg)] text-[var(--text-faint)] border border-[var(--border)]' }}">
                                    1
                                </div>
                                <span class="block text-xs font-bold text-[var(--text)]">Diterima</span>
                                <span class="block text-[11px] text-[var(--text-muted)]">Pesanan masuk</span>
                            </div>

                            {{-- Step 2 --}}
                            <div class="text-center space-y-2">
                                <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center font-bold text-xs transition-all {{ in_array($order->status, ['processing', 'ready', 'completed']) ? 'bg-[var(--accent-solid)] text-[var(--accent-solid-text)] shadow-sm' : 'bg-[var(--badge-bg)] text-[var(--text-faint)] border border-[var(--border)]' }}">
                                    2
                                </div>
                                <span class="block text-xs font-bold text-[var(--text)]">Diproses</span>
                                <span class="block text-[11px] text-[var(--text-muted)]">Barista menyiapkan</span>
                            </div>

                            {{-- Step 3 --}}
                            <div class="text-center space-y-2">
                                <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center font-bold text-xs transition-all {{ in_array($order->status, ['ready', 'completed']) ? 'bg-[var(--accent-solid)] text-[var(--accent-solid-text)] shadow-sm' : 'bg-[var(--badge-bg)] text-[var(--text-faint)] border border-[var(--border)]' }}">
                                    3
                                </div>
                                <span class="block text-xs font-bold text-[var(--text)]">{{ $order->status === 'ready' ? 'Siap Diambil' : 'Selesai' }}</span>
                                <span class="block text-[11px] text-[var(--text-muted)]">Siap dinikmati</span>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Order Items Snapshot --}}
                <div class="bg-[var(--bg-subtle)] border border-[var(--border)] rounded-[10px] p-4 sm:p-5 space-y-3">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-muted)] border-b border-[var(--border)] pb-2">
                        Rincian Item
                    </h3>
                    <div class="space-y-2">
                        @foreach($order->items as $item)
                            <div class="flex justify-between text-xs text-[var(--text-secondary)]">
                                <div>
                                    <span class="font-medium text-[var(--text)]">{{ $item->menu_name }}</span>
                                    <span class="text-[var(--text-faint)]"> &times; {{ $item->qty }}</span>
                                </div>
                                <span class="font-body font-editorial-num font-semibold">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-between text-sm font-bold font-editorial-num text-[var(--text)] pt-3 border-t border-[var(--border)]">
                        <span>Total</span>
                        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>

            </div>
        @elseif(request('code'))
            <div class="text-center py-12 bg-[var(--surface-solid)] border border-[var(--border)] rounded-[14px] p-8">
                <svg class="w-12 h-12 text-[var(--text-faint)] mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="text-base font-bold text-[var(--text)] mb-1">Pesanan Tidak Ditemukan</h3>
                <p class="text-[var(--text-muted)] text-xs">Pastikan kode pesanan yang Anda masukkan sudah benar (contoh: NCM-20261009-001).</p>
            </div>
        @endif

    </div>
</section>
@endsection
