@extends('layouts.app')
@section('title', 'Keranjang Pesanan — Nucomu Cafe')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<section class="nu-page-shell md:pt-28 pb-16 bg-[#FAFAF9] dark:bg-[var(--bg-page)] text-[var(--text)] min-h-screen relative">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-4">
            <button type="button"
                    onclick="if (window.history.length > 1 && document.referrer && document.referrer.indexOf(window.location.origin) === 0) { window.history.back(); } else { window.location.href = '{{ route('home') }}#menu'; }"
                    class="min-h-[44px] inline-flex items-center gap-2 px-3 -ml-3 rounded-full text-xs sm:text-sm font-semibold text-[var(--text)] hover:bg-black/5 dark:hover:bg-white/10 active:scale-95 transition-all cursor-pointer"
                    aria-label="Kembali">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
                <span>Kembali</span>
            </button>
        </div>

        <div class="text-left md:text-center max-w-2xl md:mx-auto mb-8 sm:mb-10 pb-5 border-b border-[var(--border-soft)] md:border-b-0">
            <span class="nu-eyebrow mb-2">Ringkasan Belanja</span>
            <h1 class="nu-page-title !mt-0 md:text-5xl md:mx-auto">
                Keranjang Pesanan
            </h1>
            <p class="nu-page-subtitle md:mx-auto">
                Periksa daftar menu pilihan Anda sebelum melakukan konfirmasi pemesanan.
            </p>
        </div>

        @if(count($cart) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                {{-- Daftar Item Keranjang (Col 7) --}}
                <div class="lg:col-span-7 space-y-4">
                    <div class="flex items-center justify-between bg-[var(--surface-solid)] border border-[var(--border)] p-4 rounded-[14px] text-xs shadow-[var(--shadow-soft)]">
                        <span class="text-[var(--text-muted)] font-semibold uppercase tracking-wider">Item Dipilih ({{ count($cart) }})</span>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" onclick="return confirm('Kosongkan semua keranjang?')" class="min-h-[44px] inline-flex items-center px-2 text-[var(--error-text)] hover:opacity-75 font-semibold underline cursor-pointer">
                                Kosongkan Keranjang
                            </button>
                        </form>
                    </div>

                    @foreach($cart as $key => $item)
                        @php
                            $itemName  = $item['name'] ?? $item['menu_name'] ?? 'Menu';
                            $itemPrice = $item['price'] ?? $item['unit_price'] ?? 0;
                            $itemQty   = $item['qty'] ?? 1;
                            $lineTotal = $item['line_total'] ?? ($itemPrice * $itemQty);
                            $options   = $item['options'] ?? [];
                        @endphp
                        <div class="bg-[var(--surface-solid)] border border-[var(--border)] rounded-[14px] p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-[var(--shadow-soft)]">
                            <div class="flex-1">
                                <h3 class="font-semibold text-base text-[var(--text)]">
                                    {{ $itemName }}
                                </h3>
                                <div class="text-xs font-body font-editorial-num text-[var(--text-muted)] mt-1">
                                    Rp {{ number_format($itemPrice, 0, ',', '.') }} &times; {{ $itemQty }} pcs
                                </div>

                                @if(!empty($options))
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        @foreach($options as $opt)
                                            @if(is_array($opt))
                                                <span class="text-[11px] bg-[var(--badge-bg)] text-[var(--text-secondary)] border border-[var(--border)] px-2 py-0.5 rounded-full">
                                                    + {{ $opt['name'] ?? '' }} (Rp {{ number_format($opt['price'] ?? 0, 0, ',', '.') }})
                                                </span>
                                            @else
                                                <span class="text-[11px] bg-[var(--badge-bg)] text-[var(--text-secondary)] border border-[var(--border)] px-2 py-0.5 rounded-full">
                                                    + Option #{{ $opt }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif

                                @if(!empty($item['notes']))
                                    <p class="text-xs text-[var(--text-muted)] italic mt-2">
                                        Note: "{{ $item['notes'] }}"
                                    </p>
                                @endif
                            </div>

                            <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto space-x-4 border-t sm:border-t-0 border-[var(--border)] pt-3 sm:pt-0">
                                <div class="text-right">
                                    <span class="text-xs text-[var(--text-faint)] block">Subtotal</span>
                                    <span class="text-base font-bold font-editorial-num text-[var(--text)]">
                                        Rp {{ number_format($lineTotal, 0, ',', '.') }}
                                    </span>
                                </div>

                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $key }}">
                                    <input type="hidden" name="cart_key" value="{{ $key }}">
                                    <button type="submit" aria-label="Hapus item" class="w-11 h-11 bg-[var(--badge-bg)] hover:bg-[var(--accent-solid)] text-[var(--text-muted)] hover:text-[var(--accent-solid-text)] border border-[var(--border)] rounded-xl transition-colors flex items-center justify-center cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Form Checkout (Col 5) --}}
                <div class="lg:col-span-5">
                    <div class="bg-[#F3F2EE] dark:bg-[var(--surface-solid)] border border-[var(--border)] rounded-2xl p-5 sm:p-8 lg:sticky lg:top-24 shadow-[var(--shadow-soft)]">
                        <h2 class="font-editorial text-2xl font-semibold text-[var(--text)] mb-6 border-b border-[var(--border)] pb-4">
                            Informasi Pemesanan
                        </h2>

                        <form action="{{ route('order.store') }}" method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label for="customer_name" class="block text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] mb-1.5">
                                    Nama Pemesan <span class="text-[var(--error-text)]">*</span>
                                </label>
                                <input type="text" name="customer_name" id="customer_name" required placeholder="Masukkan nama Anda"
                                    class="w-full min-h-[44px] bg-[var(--field-bg)] border border-[var(--field-border)] rounded-xl px-4 py-2.5 text-base sm:text-sm text-[var(--text)] placeholder:text-[var(--text-faint)] focus:outline-none focus:border-[var(--field-focus)] transition-colors">
                            </div>

                            <div>
                                <label for="customer_phone" class="block text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] mb-1.5">
                                    Nomor WhatsApp <span class="text-[var(--error-text)]">*</span>
                                </label>
                                <input type="tel" name="customer_phone" id="customer_phone" required placeholder="08xxxxxxxxxx"
                                    class="w-full min-h-[44px] bg-[var(--field-bg)] border border-[var(--field-border)] rounded-xl px-4 py-2.5 text-base sm:text-sm text-[var(--text)] placeholder:text-[var(--text-faint)] focus:outline-none focus:border-[var(--field-focus)] transition-colors">
                            </div>

                            <div>
                                <label for="order_type" class="block text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] mb-1.5">
                                    Tipe Pesanan <span class="text-[var(--error-text)]">*</span>
                                </label>
                                <select name="order_type" id="order_type" required onchange="toggleTableInput(this.value)"
                                    class="w-full min-h-[44px] bg-[var(--field-bg)] border border-[var(--field-border)] rounded-xl px-4 py-2.5 text-base sm:text-sm text-[var(--text)] focus:outline-none focus:border-[var(--field-focus)] transition-colors">
                                    <option value="dine_in">Dine-In (Makan di Tempat)</option>
                                    <option value="take_away">Take-Away (Bawa Pulang)</option>
                                    <option value="pre_order">Pre-Order (Ambil Nanti)</option>
                                </select>
                            </div>

                            <div id="tableSection">
                                <label for="table_id" class="block text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] mb-1.5">
                                    Pilih Meja (Dine-In)
                                </label>
                                <select name="table_id" id="table_id"
                                    class="w-full min-h-[44px] bg-[var(--field-bg)] border border-[var(--field-border)] rounded-xl px-4 py-2.5 text-base sm:text-sm text-[var(--text)] focus:outline-none focus:border-[var(--field-focus)] transition-colors">
                                    <option value="">-- Pilih Meja --</option>
                                    @foreach($tables ?? [] as $table)
                                        <option value="{{ $table->id }}">
                                            Meja {{ $table->number }} (Kapasitas {{ $table->capacity }} orang)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="payment_method" class="block text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] mb-1.5">
                                    Metode Pembayaran <span class="text-[var(--error-text)]">*</span>
                                </label>
                                <select name="payment_method" id="payment_method" required
                                    class="w-full min-h-[44px] bg-[var(--field-bg)] border border-[var(--field-border)] rounded-xl px-4 py-2.5 text-base sm:text-sm text-[var(--text)] focus:outline-none focus:border-[var(--field-focus)] transition-colors">
                                    <option value="cash">Tunai (Kasir)</option>
                                    <option value="qris">QRIS (Scan di Kasir/WA)</option>
                                    <option value="transfer">Transfer Bank</option>
                                </select>
                            </div>

                            <div>
                                <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] mb-1.5">
                                    Catatan Pesanan Total
                                </label>
                                <textarea name="notes" id="notes" rows="2" placeholder="Catatan tambahan..."
                                    class="w-full bg-[var(--field-bg)] border border-[var(--field-border)] rounded-xl px-4 py-2.5 text-base sm:text-sm text-[var(--text)] placeholder:text-[var(--text-faint)] focus:outline-none focus:border-[var(--field-focus)] transition-colors"></textarea>
                            </div>

                            {{-- Total Calculation --}}
                            <div class="border-t border-[var(--border)] pt-4 mt-6 space-y-2">
                                <div class="flex justify-between text-xs text-[var(--text-muted)]">
                                    <span>Subtotal Menu</span>
                                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-xs text-[var(--text-muted)]">
                                    <span>Pajak &amp; Servis</span>
                                    <span class="text-[var(--text)] font-semibold">Termasuk</span>
                                </div>
                                <div class="flex justify-between text-base font-black text-[var(--text)] pt-2 border-t border-[var(--border)]">
                                    <span>Total Pembayaran</span>
                                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <p class="text-[11px] text-[var(--text-muted)] text-right">Belum termasuk ongkir</p>
                            </div>

                            <button type="submit" class="min-h-[48px] w-full mt-6 bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] font-semibold text-sm tracking-wide py-3.5 rounded-full transition-all shadow-md flex items-center justify-center space-x-2 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Buat Pesanan Sekarang</span>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        @else
            <div class="text-center py-16 bg-[var(--surface-solid)] border border-[var(--border)] rounded-[14px] p-8 max-w-xl mx-auto">
                <svg class="w-16 h-16 text-[var(--text-faint)] mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <h3 class="font-editorial text-xl font-bold text-[var(--text)] mb-2">Keranjang Pesanan Kosong</h3>
                <p class="text-[var(--text-muted)] text-sm max-w-md mx-auto mb-6">
                    Anda belum memilih menu apa pun. Silakan lihat katalog menu kami untuk mulai memesan.
                </p>
                <a href="{{ route('home') }}#menu" class="min-h-[44px] inline-flex items-center px-6 py-3 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] font-bold text-xs uppercase tracking-wider hover:bg-[var(--accent-solid-hover)] transition-colors">
                    Jelajahi Menu Nucomu
                </a>
            </div>
        @endif

    </div>
</section>

<script>
function toggleTableInput(val) {
    const section = document.getElementById('tableSection');
    if (val === 'dine_in') {
        section.style.display = 'block';
    } else {
        section.style.display = 'none';
    }
}
</script>
@endsection
