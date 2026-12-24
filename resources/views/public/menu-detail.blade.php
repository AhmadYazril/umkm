@extends('layouts.app')
@section('title', $menu->name . ' — Nucomu Cafe')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($menu->description ?: ($menu->name . ' di Nucomu Cafe Tulungagung.'))), 155))
@section('og_type', 'product')
@if($menu->image)
@section('og_image', $menu->image_url)
@endif

@section('content')
<section class="nu-page-shell md:pt-28 pb-36 md:pb-16 bg-[var(--bg-page)] text-[var(--text)] min-h-screen relative">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="flex items-center space-x-2 text-xs text-[var(--text-muted)] mb-5 sm:mb-8">
            <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center hover:text-[var(--text)] transition-colors py-1">Beranda</a>
            <span>/</span>
            <a href="{{ route('home') }}?tab=menu#menu" class="min-h-[44px] inline-flex items-center hover:text-[var(--text)] transition-colors py-1">Menu</a>
            <span>/</span>
            <span class="text-[var(--text)] font-medium truncate">{{ $menu->name }}</span>
        </nav>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-10 bg-[var(--surface-solid)] border border-[var(--border)] rounded-[14px] p-4 sm:p-8 shadow-[var(--shadow-soft)]">
            
            {{-- Image & Badges --}}
            <div class="space-y-4">
                <div class="relative rounded-[10px] overflow-hidden bg-[var(--media-bg)] aspect-square border border-[var(--border)] flex items-center justify-center">
                    @if($menu->image)
                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="flex flex-col items-center justify-center text-[var(--text-faint)] p-6 text-center">
                            <svg class="w-16 h-16 mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span class="text-xs uppercase tracking-widest font-body text-[var(--text-muted)]">Nucomu Signature Menu</span>
                        </div>
                    @endif

                    <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                        @if($menu->is_featured)
                            <span class="bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full shadow-md">
                                Unggulan
                            </span>
                        @endif
                        @if($menu->is_best_seller)
                            <span class="bg-[var(--surface-solid)] text-[var(--text)] border border-[var(--border)] text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full">
                                Best Seller
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Cafe Info Banner --}}
                <div class="bg-[var(--bg-subtle)] border border-[var(--border)] rounded-[10px] p-4 flex items-center space-x-3 text-xs text-[var(--text-muted)]">
                    <div class="p-2 bg-[var(--badge-bg)] border border-[var(--border)] rounded-[10px] text-[var(--text)]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-bold text-[var(--text)] block">Fresh &amp; Made to Order</span>
                        Disajikan segar saat pesanan Anda dibuat di meja atau takeaway.
                    </div>
                </div>
            </div>

            {{-- Product Form & Details --}}
            <div class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#8A8A86] dark:text-[var(--text-muted)]">
                            {{ $menu->category->name ?? 'Menu' }}
                        </span>
                        @if(!$menu->is_available)
                            <span class="bg-[var(--error-bg)] text-[var(--error-text)] border border-[var(--error-border)] text-xs px-3 py-1 rounded-full font-bold">
                                Habis / Tidak Tersedia
                            </span>
                        @endif
                    </div>

                    <h1 class="font-editorial text-[clamp(1.875rem,7.8vw,2.25rem)] sm:text-4xl font-semibold leading-[1.05] text-[var(--text)] tracking-tight mb-3">
                        {{ $menu->name }}
                    </h1>

                    <div class="text-xl sm:text-2xl font-bold font-editorial-num text-[var(--text)] mb-5">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </div>

                    <div class="max-w-none text-[var(--text-muted)] text-[13.5px] sm:text-sm leading-relaxed mb-7">
                        <p>{{ $menu->description ?? 'Nikmati racikan kelezatan istimewa khas Nucomu Cafe. Cocok menemani waktu santai maupun produktif Anda.' }}</p>
                    </div>

                    {{-- Form Tambah ke Keranjang --}}
                    <form action="{{ route('cart.add', $menu->slug) }}" method="POST" id="addCartForm" class="space-y-6">
                        @csrf

                        {{-- Options / Variants & Addons --}}
                        @if($menu->options->count() > 0)
                            <div class="border-t border-b border-[var(--border)] py-5 space-y-4">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-[var(--text-secondary)]">
                                    Pilih Opsi &amp; Varian Tambahan
                                </h3>

                                <div class="space-y-3">
                                    @foreach($menu->options as $option)
                                        <label class="min-h-[48px] flex items-center justify-between p-3 rounded-[10px] bg-[var(--bg-subtle)] border border-[var(--border)] hover:border-[var(--border-strong)] cursor-pointer transition-all">
                                            <div class="flex items-center space-x-3">
                                                <input type="checkbox" name="options[]" value="{{ $option->id }}" 
                                                    class="w-5 h-5 accent-[var(--accent-solid)] bg-[var(--field-bg)] border-[var(--field-border)] rounded focus:ring-[var(--field-ring)]">
                                                <span class="text-sm font-medium text-[var(--text)]">{{ $option->name }}</span>
                                            </div>
                                            <span class="text-xs font-body font-editorial-num font-semibold text-[var(--text-muted)]">
                                                +Rp {{ number_format($option->price, 0, ',', '.') }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Catatan Khusus --}}
                        <div>
                            <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] mb-2">
                                Catatan Khusus (Opsional)
                            </label>
                            <input type="text" name="notes" id="notes" placeholder="Contoh: Less sugar, extra ice, sambal dipisah..." 
                                class="w-full min-h-[44px] bg-[var(--field-bg)] border border-[var(--field-border)] rounded-[10px] px-4 py-2.5 text-base sm:text-sm text-[var(--text)] placeholder:text-[var(--text-faint)] focus:outline-none focus:border-[var(--field-focus)] transition-colors">
                        </div>

                        {{-- Jumlah / Qty --}}
                        <div class="flex items-center space-x-4 pt-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)]">Jumlah:</span>
                            <div class="flex items-center bg-[var(--bg-subtle)] border border-[var(--border)] rounded-full p-1">
                                <button type="button" onclick="decrementQty()" aria-label="Kurangi jumlah" class="w-11 h-11 rounded-full bg-[var(--surface-solid)] border border-[var(--border)] text-[var(--text)] font-bold hover:bg-[var(--surface-hover)] flex items-center justify-center transition-colors cursor-pointer">
                                    -
                                </button>
                                <input type="number" name="qty" id="qtyInput" value="1" min="1" max="{{ max(1, $menu->effectiveStock()) }}" 
                                    class="w-12 text-center bg-transparent text-base sm:text-sm font-bold text-[var(--text)] focus:outline-none border-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                <button type="button" onclick="incrementQty()" aria-label="Tambah jumlah" class="w-11 h-11 rounded-full bg-[var(--surface-solid)] border border-[var(--border)] text-[var(--text)] font-bold hover:bg-[var(--surface-hover)] flex items-center justify-center transition-colors cursor-pointer">
                                    +
                                </button>
                            </div>
                        </div>

                        {{-- Button Submit --}}
                        <div class="pt-4">
                            @if($menu->is_available)
                                <button type="submit" class="min-h-[48px] w-full bg-[var(--accent-solid)] hover:bg-[var(--accent-solid-hover)] text-[var(--accent-solid-text)] font-semibold text-sm tracking-wide py-3.5 rounded-full transition-all shadow-md flex items-center justify-center space-x-2 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                    <span>Tambah ke Pesanan</span>
                                </button>
                            @else
                                <button type="button" disabled class="min-h-[48px] w-full bg-[var(--badge-bg)] text-[var(--text-faint)] border border-[var(--border)] font-semibold text-sm tracking-wide py-3.5 rounded-full cursor-not-allowed">
                                    Stok Habis / Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
function incrementQty() {
    const input = document.getElementById('qtyInput');
    const max = parseInt(input.getAttribute('max') || '99', 10);
    const current = parseInt(input.value || '1', 10);
    if (current < max) {
        input.value = current + 1;
    }
}
function decrementQty() {
    const input = document.getElementById('qtyInput');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}
</script>
@endsection
