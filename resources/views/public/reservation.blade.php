@extends('layouts.app')
@section('title', 'Reservasi Meja & Paket Acara — Nucomu Cafe')

@section('content')
<section class="py-12 sm:py-16 bg-[var(--bg-page)] min-h-screen text-[var(--text)]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-4xl mx-auto mb-10 flex flex-col items-center">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[var(--badge-bg)] border border-[var(--border)] text-[var(--text)] text-xs font-bold uppercase tracking-widest mb-3 pl-[0.1em]">
                <span class="material-symbols-outlined text-sm">celebration</span>
                <span>Formulir Kunjungan &amp; Paket Acara</span>
            </div>
            <h1 class="font-editorial text-3xl sm:text-5xl font-bold text-[var(--text)] leading-tight mx-auto">
                Reservasi Meja &amp; Paket Acara
            </h1>
            <p class="text-[var(--text-muted)] text-xs sm:text-sm max-w-3xl mx-auto mt-3.5 leading-relaxed">
                Pilih paket dekorasi untuk momen spesial <strong>Bridal</strong> atau <strong>Birthday</strong> di Nucomu Cafe Tulungagung.
            </p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/35 text-emerald-700 dark:text-emerald-200 p-4 rounded-2xl mb-8 text-center text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any() || session('error'))
            <div class="bg-[var(--error-bg)] border border-[var(--error-border)] text-[var(--error-text)] p-4 rounded-2xl mb-6 text-xs space-y-1">
                <div class="font-bold flex items-center gap-1.5 text-[var(--error-text)] mb-1">
                    <span class="material-symbols-outlined text-sm">error</span>
                    <span>{{ session('error') ? 'Terjadi kesalahan unggah:' : 'Terdapat kesalahan pada formulir:' }}</span>
                </div>
                @if(session('error'))
                    <p class="leading-relaxed">{{ session('error') }}</p>
                @endif
                @if($errors->any())
                    @foreach($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                @endif
            </div>
        @endif

        @php
            $formFields = $fields ?? $reservationFields ?? \App\Models\ReservationField::active()->get();
            $publicAreas = $areas ?? (\Illuminate\Support\Facades\Schema::hasTable('reservation_areas') ? \App\Models\ReservationArea::active()->get() : collect());
            $pageAreaRendered = false;
            $pageEventBundle = isset($eventCategories)
                ? ['categories' => $eventCategories, 'packages' => $eventPackages ?? collect()]
                : \App\Models\ReservationEventPackage::loadPublicBundle();
            $pageEventCategories = $pageEventBundle['categories'] ?? collect();
            $pageAllPackages = $pageEventBundle['packages'] ?? collect();
        @endphp

        <div class="nu-glass-card bg-[var(--surface)] border border-[var(--border)] rounded-3xl p-6 sm:p-10 shadow-[var(--shadow)]">
            <form id="public-reservation-form" action="{{ route('reservation.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Dynamic Form Builder Fields --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($formFields as $field)
                        @if(! $pageAreaRendered && in_array($field->field_key, ['notes', 'catatan', 'catatan_tambahan', 'catatan_khusus'], true))
                            @include('partials.reservation-area-selector', ['areas' => $publicAreas, 'prefix' => 'page'])
                            @php $pageAreaRendered = true; @endphp
                        @endif

                        @if($field->type === 'photo')
                            @php
                                $resPhotoLimits = \App\Support\FileUploadHelper::getEffectiveLimit(2048 * 1024, 'foto reservasi');
                            @endphp
                            <div class="col-span-full">
                                <label for="field-{{ $field->field_key }}" class="block text-sm font-bold text-[var(--text)] mb-1.5">
                                    {{ $field->label }} @if($field->is_required)<span class="text-rose-600">*</span>@endif
                                </label>
                                <div class="p-4 bg-[var(--surface)] border border-[var(--border)] rounded-2xl space-y-2.5">
                                    <input type="file"
                                           name="{{ $field->field_key }}"
                                           id="field-{{ $field->field_key }}"
                                           accept=".jpg,.jpeg,.png,.webp"
                                           data-max-bytes="{{ $resPhotoLimits['effective_bytes'] ?? $resPhotoLimits['limit_bytes'] ?? 2097152 }}"
                                           data-allowed-ext="jpg,jpeg,png,webp"
                                           data-feedback-target="#field-{{ $field->field_key }}-feedback"
                                           {{ $field->is_required ? 'required' : '' }}
                                           class="block w-full text-sm text-[var(--text)] file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[var(--accent-solid)] file:text-[var(--accent-solid-text)] hover:file:bg-[var(--accent-solid-hover)] cursor-pointer">
                                    <div id="field-{{ $field->field_key }}-feedback" class="text-left"></div>
                                    <p class="text-sm text-[var(--text-muted)] font-medium">
                                        <span class="inline-block font-semibold text-[var(--text)]">Panduan Ukuran:</span> Format JPG, PNG, atau WebP (Maksimal {{ $resPhotoLimits['formatted'] ?? $resPhotoLimits['limit_formatted'] ?? '2 MB' }}).
                                    </p>
                                    @if(!empty($resPhotoLimits['is_throttled'] ?? $resPhotoLimits['is_limited_by_server']))
                                        <p class="text-sm text-amber-600 dark:text-amber-300 font-medium">
                                            ⚠️ Batas server PHP saat ini ({{ $resPhotoLimits['server_limit_formatted'] ?? '2 MB' }}) lebih kecil dari batas aplikasi (2 MB).
                                        </p>
                                    @endif
                                    <p class="text-sm text-[var(--text-muted)] bg-[var(--badge-bg)] border border-[var(--border-soft)] rounded-lg p-2.5 leading-relaxed">
                                        💡 <strong>Catatan:</strong> Foto akan tersimpan di sistem kami dan tautan link disertakan pada pesan WhatsApp. Anda juga dapat melampirkan foto secara langsung di obrolan chat WhatsApp saat percakapan terbuka.
                                    </p>
                                </div>
                            </div>
                        @elseif($field->type === 'checkbox')
                            <div class="col-span-full">
                                <label class="block text-sm font-bold text-[var(--text)] mb-1.5">
                                    {{ $field->label }} @if($field->is_required)<span class="text-rose-600">*</span>@endif
                                </label>
                                @if(!empty($field->options) && is_array($field->options))
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 p-4 bg-[var(--surface)] border border-[var(--border)] rounded-2xl">
                                        @foreach($field->options as $optVal)
                                            <label class="flex items-center gap-2.5 min-h-[48px] p-2.5 bg-[var(--surface-strong-solid)] rounded-xl border border-[var(--border-soft)] hover:border-[var(--border-strong)] cursor-pointer transition-colors text-sm text-[var(--text)] font-medium">
                                                <input type="checkbox"
                                                       name="{{ $field->field_key }}[]"
                                                       value="{{ $optVal }}"
                                                       {{ is_array(old($field->field_key)) && in_array($optVal, old($field->field_key)) ? 'checked' : '' }}
                                                       class="w-5 h-5 rounded accent-[var(--accent-solid)] bg-[var(--field-bg)] border-[var(--field-border)] focus:ring-[var(--field-ring)]">
                                                <span>{{ $optVal }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-sm text-[var(--text-faint)] italic">Belum ada pilihan opsi yang dikonfigurasi.</p>
                                @endif
                            </div>
                        @elseif($field->type === 'textarea')
                            <div class="col-span-full">
                                <label for="field-{{ $field->field_key }}" class="block text-sm font-bold text-[var(--text)] mb-1.5">
                                    {{ $field->label }} @if($field->is_required)<span class="text-rose-600">*</span>@endif
                                </label>
                                <textarea name="{{ $field->field_key }}"
                                          id="field-{{ $field->field_key }}"
                                          rows="3"
                                          placeholder="{{ $field->placeholder ?: 'Tuliskan ' . strtolower($field->label) . '...' }}"
                                          {{ $field->is_required ? 'required' : '' }}
                                          class="w-full min-h-[48px] bg-[var(--field-bg)] border border-[var(--field-border)] rounded-xl px-4 py-3 text-base text-[var(--text)] placeholder:text-[var(--text-faint)] placeholder:text-base focus:outline-none focus:border-[#1F6B4A] focus:ring-2 focus:ring-[#1F6B4A]/30 transition-colors">{{ old($field->field_key) }}</textarea>
                            </div>
                        @elseif($field->type === 'date')
                            <div>
                                <label for="field-{{ $field->field_key }}" class="block text-sm font-bold text-[var(--text)] mb-1.5">
                                    {{ $field->label }} @if($field->is_required)<span class="text-rose-600">*</span>@endif
                                </label>
                                <input type="date"
                                       name="{{ $field->field_key }}"
                                       id="field-{{ $field->field_key }}"
                                       min="{{ date('Y-m-d') }}"
                                       value="{{ old($field->field_key, date('Y-m-d')) }}"
                                       {{ $field->is_required ? 'required' : '' }}
                                       class="w-full min-h-[48px] bg-[var(--field-bg)] border border-[var(--field-border)] rounded-xl px-4 py-3 text-base text-[var(--text)] focus:outline-none focus:border-[#1F6B4A] focus:ring-2 focus:ring-[#1F6B4A]/30 transition-colors">
                            </div>
                        @elseif($field->type === 'time')
                            <div>
                                <label for="field-{{ $field->field_key }}" class="block text-sm font-bold text-[var(--text)] mb-1.5">
                                    {{ $field->label }} @if($field->is_required)<span class="text-rose-600">*</span>@endif
                                </label>
                                <input type="time"
                                       name="{{ $field->field_key }}"
                                       id="field-{{ $field->field_key }}"
                                       value="{{ old($field->field_key, '15:00') }}"
                                       {{ $field->is_required ? 'required' : '' }}
                                       class="w-full min-h-[48px] bg-[var(--field-bg)] border border-[var(--field-border)] rounded-xl px-4 py-3 text-base text-[var(--text)] focus:outline-none focus:border-[#1F6B4A] focus:ring-2 focus:ring-[#1F6B4A]/30 transition-colors">
                            </div>
                        @else
                            {{-- text, tel, number --}}
                            @php
                                $isPageGuests = in_array($field->field_key, ['guests', 'guestCount', 'jumlah_tamu', 'tamu'], true);
                            @endphp
                            <div>
                                <label for="field-{{ $field->field_key }}" class="block text-sm font-bold text-[var(--text)] mb-1.5">
                                    {{ $field->label }} @if($field->is_required)<span class="text-rose-600">*</span>@endif
                                </label>
                                <input type="{{ $field->type === 'number' ? 'number' : ($field->type === 'tel' ? 'tel' : 'text') }}"
                                       name="{{ $field->field_key }}"
                                       id="field-{{ $field->field_key }}"
                                       value="{{ old($field->field_key) }}"
                                       @if($isPageGuests) min="1" step="1" @endif
                                       placeholder="{{ $field->placeholder ?: ($field->type === 'number' ? 'Contoh: 4' : ($field->type === 'tel' ? '08xxxxxxxxxx' : 'Masukkan ' . strtolower($field->label))) }}"
                                       {{ $field->is_required ? 'required' : '' }}
                                       class="w-full min-h-[48px] bg-[var(--field-bg)] border border-[var(--field-border)] rounded-xl px-4 py-3 text-base text-[var(--text)] placeholder:text-[var(--text-faint)] placeholder:text-base focus:outline-none focus:border-[#1F6B4A] focus:ring-2 focus:ring-[#1F6B4A]/30 transition-colors">
                                @if($isPageGuests)
                                    <div id="page-guests-error"
                                         role="alert"
                                         class="hidden mt-1.5 text-sm font-medium text-rose-800 bg-rose-50 border border-rose-200 rounded-xl px-3 py-2 leading-snug"></div>
                                @endif
                            </div>
                        @endif

                        @if(! $pageAreaRendered && in_array($field->field_key, ['guests', 'guestCount', 'jumlah_tamu', 'tamu'], true))
                            @include('partials.reservation-area-selector', ['areas' => $publicAreas, 'prefix' => 'page'])
                            @php $pageAreaRendered = true; @endphp
                        @endif
                    @empty
                        <div class="col-span-full text-center py-6 text-[var(--text-muted)] text-sm">
                            Belum ada kolom formulir reservasi yang diaktifkan oleh admin.
                        </div>
                    @endforelse

                    @if(! $pageAreaRendered)
                        @include('partials.reservation-area-selector', ['areas' => $publicAreas, 'prefix' => 'page'])
                        @php $pageAreaRendered = true; @endphp
                    @endif
                </div>

                <input type="hidden" id="page-serviceType" name="serviceType" value="">
                <input type="hidden" id="page-eventSection" name="eventSection" value="">
                <input type="hidden" id="page-eventPackage" name="eventPackage" value="">

                @if($pageEventCategories->isNotEmpty() && $pageAllPackages->isNotEmpty())
                <!-- PAKET ACARA: DINAMIS DARI ADMIN (OPSIONAL TAMBAHAN) -->
                <div class="rounded-2xl bg-[var(--badge-bg)] border border-[var(--border)] p-5 space-y-5">
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--text)]">
                            Paket Dekorasi Acara Spesial (Opsional)
                        </h3>
                        <p class="text-xs text-[var(--text-muted)] mt-0.5">
                            Jika Anda ingin merayakan momen spesial, silakan pilih kategori &amp; paket dekorasi di bawah ini:
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        @foreach($pageEventCategories as $cat)
                            @php
                                $catSlug = $cat->slug;
                                $catNum = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                            @endphp
                            <button type="button"
                                    id="page-btn-cat-{{ $catSlug }}"
                                    data-page-cat-btn="{{ $catSlug }}"
                                    data-page-cat-name="{{ $cat->name }}"
                                    onclick="choosePageEventCategory('{{ $catSlug }}')"
                                    class="page-cat-btn text-left rounded-2xl p-4 border-2 border-[var(--border)] hover:border-[var(--border-strong)] bg-[var(--surface-solid)] transition-all flex items-center justify-between gap-3 shadow-2xs">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-2xl bg-[var(--badge-bg)] border border-[var(--border)] text-[var(--text)] flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-xl">{{ $cat->icon ?: 'celebration' }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-widest text-[var(--text-muted)] block">Kategori {{ $catNum }}</span>
                                        <span class="font-editorial text-lg font-bold text-[var(--text)] block">{{ $cat->title }}</span>
                                        @if($cat->subtitle)
                                            <span class="text-[11px] text-[var(--text-muted)] block">{{ $cat->subtitle }}</span>
                                        @endif
                                    </div>
                                </div>
                                <span data-page-cat-check id="page-check-cat-{{ $catSlug }}" class="w-6 h-6 rounded-full border border-[var(--border)] bg-transparent flex items-center justify-center text-xs font-bold text-transparent shrink-0">✓</span>
                            </button>
                        @endforeach
                    </div>

                    <div id="page-empty-cat-prompt" class="rounded-xl border border-dashed border-[var(--border)] bg-[var(--surface-solid)] px-4 py-4 text-center">
                        <span class="material-symbols-outlined text-[var(--text)] text-xl mb-1 block">touch_app</span>
                        <p class="text-xs font-semibold text-[var(--text)]">
                            Klik salah satu kategori di atas jika Anda menginginkan paket dekorasi (opsional)
                        </p>
                    </div>

                    @foreach($pageEventCategories as $cat)
                        @php
                            $catSlug = $cat->slug;
                            $catPackages = $cat->relationLoaded('applicablePackages')
                                ? $cat->getRelation('applicablePackages')
                                : $cat->filterApplicablePackages($pageAllPackages);
                        @endphp
                        <div id="page-sec-{{ $catSlug }}"
                             data-page-sec-box="{{ $catSlug }}"
                             class="page-package-section hidden rounded-2xl bg-[var(--surface)] border border-[var(--border)] p-4 sm:p-5">
                            <div class="flex items-center gap-2.5 mb-3.5">
                                <div class="w-9 h-9 rounded-xl bg-[var(--badge-bg)] border border-[var(--border)] text-[var(--text)] flex items-center justify-center">
                                    <span class="material-symbols-outlined text-lg">{{ $cat->icon ?: 'celebration' }}</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-[var(--text-muted)] block">Pilihan Paket Dekorasi {{ $cat->name }}</span>
                                    <h4 class="font-editorial text-xl font-bold text-[var(--text)]">{{ $cat->title }}</h4>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                @foreach($catPackages as $pkg)
                                    @php
                                        $pkgPrice = $pkg->display_price;
                                        $pkgDesc = $pkg->description ?: '';
                                        $pkgCode = $pkg->code ?: (string) $loop->iteration;
                                        $badgeLower = strtolower((string) $pkg->badge);
                                        $badgeStyle = str_contains($badgeLower, 'best')
                                            ? 'bg-[var(--accent-solid)] text-[var(--accent-solid-text)] border-[var(--accent-solid)]'
                                            : (str_contains($badgeLower, 'populer')
                                                ? 'bg-[var(--surface-strong)] text-[var(--text)] border-[var(--border-strong)]'
                                                : 'bg-[var(--badge-bg)] text-[var(--text-secondary)] border-[var(--border)]');
                                    @endphp
                                    <div onclick="selectPagePackage('{{ addslashes($cat->name) }}', '{{ addslashes($pkg->name) }}', '{{ addslashes($pkgPrice) }}', '{{ addslashes($pkgDesc) }}', this)"
                                         data-page-sec="{{ $cat->name }}"
                                         data-page-code="{{ $pkgCode }}"
                                         data-page-pkg-name="{{ $pkg->name }}"
                                         data-page-pkg-price="{{ $pkgPrice }}"
                                         data-page-pkg-desc="{{ $pkgDesc }}"
                                         class="page-pkg-card cursor-pointer rounded-xl p-4 border border-[var(--border)] bg-[var(--surface-solid)] hover:border-[var(--border-strong)] transition-all duration-200 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center justify-between mb-2">
                                                @if($pkg->badge)
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $badgeStyle }}">{{ $pkg->badge }}</span>
                                                @else
                                                    <span></span>
                                                @endif
                                                <span class="text-sm font-extrabold text-[var(--text)] tabular-nums">{{ $pkgPrice }}</span>
                                            </div>
                                            <h5 class="text-xs font-bold text-[var(--text)] mb-1">{{ $pkg->name }}</h5>
                                            @if($pkgDesc !== '')
                                                <p class="text-[11px] text-[var(--text-muted)] leading-snug mb-3">{{ $pkgDesc }}</p>
                                            @endif
                                        </div>
                                        @if(!empty($pkg->highlight_list))
                                            <div class="pt-2 border-t border-[var(--border-soft)] flex flex-wrap gap-1">
                                                @foreach($pkg->highlight_list as $hl)
                                                    <span class="text-[10px] px-2 py-0.5 rounded bg-[var(--badge-bg)] text-[var(--text-secondary)] font-medium">{{ $hl }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <div id="page-summary-bar" class="hidden rounded-xl bg-[var(--surface-solid)] border border-[var(--border)] text-[var(--text)] px-4 py-3 flex-wrap items-center justify-between gap-2 text-xs">
                        <div>
                            <span class="text-[var(--text-muted)]">Paket Terpilih:</span>
                            <strong id="page-selected-summary" class="text-[var(--text)] ml-1">Belum dipilih</strong>
                        </div>
                        <span id="page-selected-desc" class="text-[11px] text-[var(--text-muted)] italic"></span>
                    </div>
                </div>
                @endif

                <div class="pt-2">
                    <button type="submit" id="public-res-submit-btn" class="w-full min-h-[48px] bg-[#1F6B4A] hover:bg-[#185339] text-white font-bold text-sm tracking-wide py-3.5 px-4 rounded-xl transition-all shadow-lg flex items-center justify-center gap-2">
                        <span>Lanjutkan Kirim via WhatsApp</span>
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">send</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>

<script>
    document.getElementById('public-reservation-form')?.addEventListener('submit', function(e) {
        if (window.__nucomuAreaValidators && window.__nucomuAreaValidators.page) {
            const res = window.__nucomuAreaValidators.page.validate();
            if (!res.valid) {
                e.preventDefault();
                if (res.firstInvalid) {
                    res.firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (typeof res.firstInvalid.focus === 'function') {
                        res.firstInvalid.focus({ preventScroll: true });
                    }
                }
            }
        }
    });
    function choosePageEventCategory(categoryKey) {
        const key = (categoryKey || '').toLowerCase();
        const promptEl = document.getElementById('page-empty-cat-prompt');
        const summaryBar = document.getElementById('page-summary-bar');

        if (promptEl) promptEl.classList.add('hidden');
        if (summaryBar) {
            summaryBar.classList.remove('hidden');
            summaryBar.classList.add('flex');
        }

        document.querySelectorAll('.page-package-section[data-page-sec-box]').forEach((sec) => {
            const isMatch = (sec.dataset.pageSecBox || '').toLowerCase() === key;
            sec.classList.toggle('hidden', !isMatch);
        });

        let matchedCatName = categoryKey;
        document.querySelectorAll('.page-cat-btn[data-page-cat-btn]').forEach((btn) => {
            const isMatch = (btn.dataset.pageCatBtn || '').toLowerCase() === key;
            if (isMatch && btn.dataset.pageCatName) {
                matchedCatName = btn.dataset.pageCatName;
            }
            btn.className = isMatch
                ? 'page-cat-btn text-left rounded-2xl p-4 border-2 border-[var(--accent-solid)] ring-2 ring-[var(--field-ring)] bg-[var(--surface-strong)] transition-all flex items-center justify-between gap-3 shadow-md'
                : 'page-cat-btn text-left rounded-2xl p-4 border-2 border-[var(--border)] hover:border-[var(--border-strong)] bg-[var(--surface-solid)] transition-all flex items-center justify-between gap-3 shadow-2xs';

            const checkEl = btn.querySelector('[data-page-cat-check]');
            if (checkEl) {
                checkEl.className = isMatch
                    ? 'w-6 h-6 rounded-full bg-[var(--accent-solid)] text-[var(--accent-solid-text)] flex items-center justify-center text-xs font-bold shrink-0'
                    : 'w-6 h-6 rounded-full border border-[var(--border)] bg-transparent flex items-center justify-center text-xs font-bold text-transparent shrink-0';
            }
        });

        const targetSection = document.querySelector(`.page-package-section[data-page-sec-box="${CSS.escape(key)}"]`)
            || document.querySelector(`.page-package-section[data-page-sec-box="${key}"]`);
        const firstCard = targetSection ? targetSection.querySelector('.page-pkg-card') : null;
        if (firstCard) {
            selectPagePackage(
                firstCard.dataset.pageSec || matchedCatName,
                firstCard.dataset.pagePkgName || 'Paket Acara',
                firstCard.dataset.pagePkgPrice || '',
                firstCard.dataset.pagePkgDesc || '',
                firstCard
            );
        }
    }

    function selectPagePackage(section, pkgName, price, desc, cardEl) {
        document.getElementById('page-serviceType').value = `${section} - ${pkgName} (${price})`;
        document.getElementById('page-eventSection').value = section;
        document.getElementById('page-eventPackage').value = `${pkgName} : ${price} (${desc})`;
        document.getElementById('page-selected-summary').innerText = `${section} — ${pkgName} : ${price}`;
        document.getElementById('page-selected-desc').innerText = desc;

        document.querySelectorAll('.page-pkg-card').forEach(c => {
            c.className = 'page-pkg-card cursor-pointer rounded-xl p-4 border border-[var(--border)] bg-[var(--surface-solid)] hover:border-[var(--border-strong)] transition-all duration-200 flex flex-col justify-between';
        });

        if (cardEl) {
            cardEl.className = 'page-pkg-card cursor-pointer rounded-xl p-4 border-2 border-[var(--accent-solid)] bg-[var(--surface-strong)] ring-2 ring-[var(--field-ring)] shadow-md transition-all duration-200 flex flex-col justify-between';
        }
    }
</script>
@endsection
