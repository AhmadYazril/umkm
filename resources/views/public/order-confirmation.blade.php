@extends('layouts.app')
@section('title', 'Konfirmasi Pesanan #' . $order->code . ' — Nucomu Cafe')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<section class="nu-page-shell md:pt-28 pb-16 bg-[#FAFAF9] dark:bg-[var(--bg-page)] text-[var(--text)] min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-[var(--surface-solid)] border border-[var(--border)] rounded-[14px] p-5 sm:p-10 text-center relative overflow-hidden shadow-[var(--shadow-soft)]">
            
            {{-- Success Badge --}}
            <div class="w-14 h-14 bg-[var(--accent-solid)] text-[var(--accent-solid-text)] rounded-full flex items-center justify-center mx-auto mb-5 shadow-md">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h1 class="font-editorial text-[clamp(1.875rem,7.8vw,2.25rem)] sm:text-4xl font-semibold text-[var(--text)] leading-[1.05] tracking-tight mb-2">
                Pesanan Berhasil Dibuat
            </h1>
            <p class="text-[var(--text-muted)] text-[13.5px] sm:text-sm max-w-md mx-auto mb-6">
                Terima kasih, <strong class="text-[var(--text)]">{{ $order->customer_name }}</strong>! Pesanan Anda telah tercatat di sistem kami.
            </p>

            {{-- Order Code Box --}}
            <div class="bg-[var(--bg-subtle)] border border-[var(--border)] rounded-[10px] p-4 max-w-md mx-auto mb-7">
                <span class="nu-eyebrow mb-1">Kode Pesanan Anda</span>
                <span class="text-2xl sm:text-3xl font-bold text-[var(--text)] tracking-wider font-body font-editorial-num select-all">
                    {{ $order->code }}
                </span>
                <p class="text-xs text-[var(--text-muted)] mt-1">Simpan kode ini untuk memeriksa status pesanan Anda.</p>
            </div>

            {{-- Summary Details --}}
            <div class="text-left bg-[var(--bg-subtle)] border border-[var(--border)] rounded-[10px] p-4 sm:p-6 mb-7 space-y-4 text-xs">
                <div class="flex justify-between border-b border-[var(--border)] pb-3">
                    <span class="text-[var(--text-muted)]">Tipe Pesanan</span>
                    <span class="text-[var(--text)] font-bold uppercase">{{ str_replace('_', ' ', $order->order_type) }} @if($order->table) (Meja {{ $order->table->number }}) @endif</span>
                </div>
                <div class="flex justify-between border-b border-[var(--border)] pb-3">
                    <span class="text-[var(--text-muted)]">Metode Pembayaran</span>
                    <span class="text-[var(--text)] font-bold uppercase">{{ $order->payment_method }} ({{ ucfirst($order->payment_status) }})</span>
                </div>
                <div class="flex justify-between border-b border-[var(--border)] pb-3">
                    <span class="text-[var(--text-muted)]">Nomor Telepon</span>
                    <span class="text-[var(--text)] font-body font-editorial-num font-medium">{{ $order->masked_phone }}</span>
                </div>

                {{-- Items Table --}}
                <div class="pt-2">
                    <span class="text-[var(--text-muted)] font-bold block mb-2 uppercase">Rincian Menu:</span>
                    <div class="space-y-2">
                        @foreach($order->items as $item)
                            <div class="flex justify-between text-[var(--text-secondary)]">
                                <div>
                                    <span>{{ $item->menu_name }}</span>
                                    <span class="text-[var(--text-faint)]"> &times; {{ $item->qty }}</span>
                                    @if($item->options && is_array($item->options) && count($item->options) > 0)
                                        <div class="text-[11px] text-[var(--text-muted)]">
                                            @foreach($item->options as $opt)
                                                + {{ is_array($opt) ? $opt['name'] : $opt }}
                                            @endforeach
                                        </div>
                                    @elseif(!empty($item->notes))
                                        <div class="text-[11px] text-[var(--text-muted)] italic">
                                            - {{ $item->notes }}
                                        </div>
                                    @endif
                                </div>
                                <span class="font-body font-editorial-num font-semibold text-[var(--text)]">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-between border-t border-[var(--border)] pt-3 text-sm font-bold font-editorial-num text-[var(--text)]">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                @if(isset($waUrl))
                    <a href="{{ $waUrl }}" target="_blank" class="min-h-[48px] w-full sm:w-auto bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] font-semibold text-xs tracking-wide px-8 py-3.5 rounded-full transition-all flex items-center justify-center space-x-2 shadow-md">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l.006.012-1.162 4.24 4.341-1.139.006.007z"/>
                        </svg>
                        <span>Kirim Struk via WhatsApp</span>
                    </a>
                @endif

                <a href="{{ route('order.track', ['code' => $order->code]) }}" class="min-h-[48px] w-full sm:w-auto bg-[var(--badge-bg)] hover:bg-[var(--surface-hover)] text-[var(--text)] font-semibold text-xs tracking-wide px-6 py-3.5 rounded-full transition-all border border-[var(--border)] flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span>Lacak Status</span>
                </a>
            </div>

        </div>

    </div>
</section>
@endsection
