@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\ReservationArea> $areas */
    $prefix = $prefix ?? 'modal';
    $activeAreas = $areas ?? collect();
    $oldAreaId = old('reservation_area_id');
    $autoSingleId = $activeAreas->count() === 1 ? $activeAreas->first()->id : null;
    $selectedId = $oldAreaId !== null && $oldAreaId !== '' ? (int) $oldAreaId : $autoSingleId;
@endphp

@if($activeAreas->isNotEmpty())
    <div class="col-span-full space-y-2.5" id="{{ $prefix }}-area-section">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label id="{{ $prefix }}-area-group-label" class="block text-sm font-bold text-[var(--text)]">
                Pilihan Area <span class="text-rose-600" aria-hidden="true">*</span>
            </label>
            <span class="text-sm text-[var(--text-muted)]">Pilih salah satu area tempat</span>
        </div>

        <div role="radiogroup"
             aria-labelledby="{{ $prefix }}-area-group-label"
             aria-required="true"
             id="{{ $prefix }}-area-radiogroup"
             class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach($activeAreas as $area)
                @php
                    $isChecked = $selectedId !== null && (int) $selectedId === (int) $area->id;
                @endphp
                <label data-area-card="{{ $prefix }}"
                       data-area-id="{{ $area->id }}"
                       role="radio"
                       aria-checked="{{ $isChecked ? 'true' : 'false' }}"
                       class="relative flex items-start justify-between gap-3 min-h-[64px] p-4 rounded-2xl cursor-pointer transition-all duration-150 focus-within:ring-2 focus-within:ring-[#1F6B4A] focus-within:ring-offset-2 {{ $isChecked ? 'border-2 border-[#1F6B4A] bg-emerald-50/60 dark:bg-emerald-950/30 shadow-sm' : 'border border-[var(--border)] bg-[var(--surface-solid)] hover:border-[#1F6B4A]/50' }}">
                    <input type="radio"
                           name="reservation_area_id"
                           value="{{ $area->id }}"
                           data-area-name="{{ $area->name }}"
                           data-max-guests="{{ $area->max_guests ?? '' }}"
                           data-label="Pilihan Area"
                           required
                           @checked($isChecked)
                           class="sr-only">
                    <div class="min-w-0 space-y-1 flex-1">
                        <span class="block text-base font-bold text-[var(--text)] leading-snug">
                            {{ $area->name }}
                        </span>
                        @if(filled($area->description))
                            <span class="block text-sm text-[var(--text-muted)] leading-snug">
                                {{ $area->description }}
                            </span>
                        @endif
                        @if($area->max_guests !== null && $area->max_guests > 0)
                            <span class="inline-flex items-center gap-1 text-sm font-semibold text-[#1F6B4A] pt-0.5">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                                <span>Maksimal {{ $area->max_guests }} orang</span>
                            </span>
                        @endif
                    </div>

                    <span data-area-check
                          aria-hidden="true"
                          class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5 transition-colors {{ $isChecked ? 'bg-[#1F6B4A] text-white border border-[#1F6B4A]' : 'border border-[var(--border)] bg-transparent text-transparent' }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </span>
                </label>
            @endforeach
        </div>

        <div id="{{ $prefix }}-area-error"
             role="alert"
             class="hidden mt-2 text-sm font-medium text-rose-800 bg-rose-50 border border-rose-200 rounded-xl px-3.5 py-2.5 leading-snug"></div>
    </div>

    @php
        $areasPayload = $activeAreas->map(function ($a) {
            return [
                'id' => (int) $a->id,
                'name' => (string) $a->name,
                'max_guests' => $a->max_guests !== null ? (int) $a->max_guests : null,
            ];
        })->values();
    @endphp
    <script>
        (function () {
            const areasData = @json($areasPayload);

            const prefix = @json($prefix);
            const formId = prefix === 'modal' ? 'reservation-form' : 'public-reservation-form';

            function setupAreaValidation() {
                const form = document.getElementById(formId);
                if (!form) return;

                const areaErrorEl = document.getElementById(`${prefix}-area-error`);
                const guestsErrorEl = document.getElementById(`${prefix}-guests-error`);
                const submitBtn = prefix === 'modal'
                    ? document.getElementById('res-submit-btn')
                    : document.getElementById('public-res-submit-btn');

                const guestsInput = form.querySelector('input[name="guests"], input[name="fields[guests]"], input[name="guestCount"]');
                const areaRadios = Array.from(form.querySelectorAll('input[name="reservation_area_id"]'));
                const areaCards = Array.from(form.querySelectorAll(`[data-area-card="${prefix}"]`));

                function syncAreaCardStyles() {
                    areaCards.forEach(card => {
                        const radio = card.querySelector('input[name="reservation_area_id"]');
                        const checkEl = card.querySelector('[data-area-check]');
                        const checked = Boolean(radio && radio.checked);
                        card.setAttribute('aria-checked', checked ? 'true' : 'false');
                        if (checked) {
                            card.className = 'relative flex items-start justify-between gap-3 min-h-[64px] p-4 rounded-2xl cursor-pointer transition-all duration-150 focus-within:ring-2 focus-within:ring-[#1F6B4A] focus-within:ring-offset-2 border-2 border-[#1F6B4A] bg-emerald-50/60 dark:bg-emerald-950/30 shadow-sm';
                            if (checkEl) {
                                checkEl.className = 'w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5 transition-colors bg-[#1F6B4A] text-white border border-[#1F6B4A]';
                            }
                        } else {
                            card.className = 'relative flex items-start justify-between gap-3 min-h-[64px] p-4 rounded-2xl cursor-pointer transition-all duration-150 focus-within:ring-2 focus-within:ring-[#1F6B4A] focus-within:ring-offset-2 border border-[var(--border)] bg-[var(--surface-solid)] hover:border-[#1F6B4A]/50';
                            if (checkEl) {
                                checkEl.className = 'w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5 transition-colors border border-[var(--border)] bg-transparent text-transparent';
                            }
                        }
                    });
                }

                function setSubmitDisabled(disabled) {
                    if (!submitBtn) return;
                    submitBtn.disabled = disabled;
                    if (disabled) {
                        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    } else {
                        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    }
                }

                function validateCapacity(requireAreaSelected = false) {
                    let hasGuestFormatError = false;
                    let hasCapacityError = false;
                    let hasMissingArea = false;
                    let firstInvalidEl = null;

                    if (guestsErrorEl) {
                        guestsErrorEl.classList.add('hidden');
                        guestsErrorEl.innerText = '';
                    }
                    if (areaErrorEl) {
                        areaErrorEl.classList.add('hidden');
                        areaErrorEl.innerText = '';
                    }

                    let parsedGuests = null;
                    if (guestsInput) {
                        const rawVal = (guestsInput.value || '').trim();
                        if (rawVal !== '') {
                            if (/^\d+$/.test(rawVal) && parseInt(rawVal, 10) >= 1) {
                                parsedGuests = parseInt(rawVal, 10);
                            } else {
                                hasGuestFormatError = true;
                                firstInvalidEl = guestsInput;
                                if (guestsErrorEl) {
                                    guestsErrorEl.innerText = 'Jumlah tamu minimal 1 dan harus bilangan bulat.';
                                    guestsErrorEl.classList.remove('hidden');
                                }
                            }
                        }
                    }

                    const checkedRadio = areaRadios.find(r => r.checked);
                    if (!checkedRadio && requireAreaSelected && areasData.length > 0) {
                        hasMissingArea = true;
                        if (!firstInvalidEl) {
                            firstInvalidEl = document.getElementById(`${prefix}-area-radiogroup`);
                        }
                        if (areaErrorEl) {
                            areaErrorEl.innerText = 'Pilihan area tempat wajib dipilih.';
                            areaErrorEl.classList.remove('hidden');
                        }
                    }

                    if (checkedRadio && parsedGuests !== null && !hasGuestFormatError) {
                        const areaObj = areasData.find(a => String(a.id) === String(checkedRadio.value));
                        if (areaObj && areaObj.max_guests !== null && parsedGuests > areaObj.max_guests) {
                            hasCapacityError = true;
                            if (!firstInvalidEl) {
                                firstInvalidEl = guestsInput || document.getElementById(`${prefix}-area-radiogroup`);
                            }

                            const areaTitle = areaObj.name.toLowerCase().startsWith('area ')
                                ? areaObj.name
                                : `Area ${areaObj.name}`;
                            const alternatives = areasData.filter(
                                a => a.id !== areaObj.id && (a.max_guests === null || a.max_guests >= parsedGuests)
                            );
                            const msg = alternatives.length > 0
                                ? `${areaTitle} maksimal ${areaObj.max_guests} orang. Kurangi jumlah tamu atau pilih ${alternatives.map(a => a.name).join(' atau ')}.`
                                : `${areaTitle} maksimal ${areaObj.max_guests} orang. Silakan kurangi jumlah tamu.`;

                            if (guestsErrorEl) {
                                guestsErrorEl.innerText = msg;
                                guestsErrorEl.classList.remove('hidden');
                            }
                            if (areaErrorEl) {
                                areaErrorEl.innerText = msg;
                                areaErrorEl.classList.remove('hidden');
                            }
                        }
                    }

                    const invalidLive = hasGuestFormatError || hasCapacityError;
                    setSubmitDisabled(invalidLive);

                    return {
                        valid: !invalidLive && !hasMissingArea,
                        firstInvalid: firstInvalidEl
                    };
                }

                if (guestsInput) {
                    guestsInput.addEventListener('input', () => validateCapacity(false));
                    guestsInput.addEventListener('change', () => validateCapacity(false));
                }

                areaRadios.forEach(radio => {
                    radio.addEventListener('change', () => {
                        syncAreaCardStyles();
                        validateCapacity(false);
                    });
                });

                // Expose validator for form submit handler
                window.__nucomuAreaValidators = window.__nucomuAreaValidators || {};
                window.__nucomuAreaValidators[prefix] = {
                    validate: () => validateCapacity(true),
                    sync: syncAreaCardStyles
                };

                syncAreaCardStyles();
                validateCapacity(false);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', setupAreaValidation);
            } else {
                setupAreaValidation();
            }
        })();
    </script>
@endif
