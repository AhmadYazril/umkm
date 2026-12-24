@php
    $itemSlug = \Illuminate\Support\Str::slug($item['id'] ?? $item['name']);
    $catSlug = strtolower((string) ($item['category'] ?? 'coffee'));
    $unit = $item['unit'] ?? match ($catSlug) {
        'coffee', 'kopi', 'non-coffee', 'non-kopi', 'beverages' => '/cup',
        'dessert' => '/slice',
        'snack', 'snacks', 'makanan', 'meals' => '/porsi',
        default => '/porsi',
    };
    $isAvailable = (bool) ($item['is_available'] ?? true);

    $optionGroups = $item['option_groups'] ?? [];
    if (empty($optionGroups) && !empty($item['options']) && is_array($item['options'])) {
        foreach ($item['options'] as $legacyIdx => $legacyGroup) {
            $titleText = (string) ($legacyGroup['title'] ?? 'Pilihan Varian');
            $isOptionalGroup = str_contains(strtolower($titleText), 'tambahan');
            $choices = [];
            foreach (($legacyGroup['choices'] ?? []) as $choiceLabel) {
                $choiceStr = trim((string) $choiceLabel);
                if ($choiceStr === '' || ($isOptionalGroup && strtolower($choiceStr) === 'tanpa tambahan')) {
                    continue;
                }
                $choices[] = [
                    'name' => $choiceStr,
                    'price' => 0,
                    'type' => $legacyIdx === 0 ? 'variant' : 'addon',
                ];
            }
            if (!empty($choices)) {
                $optionGroups[] = [
                    'key' => $isOptionalGroup ? 'addon' : ($legacyIdx === 0 ? 'variant' : 'sugar'),
                    'title' => $titleText,
                    'required' => !$isOptionalGroup,
                    'selection_mode' => $isOptionalGroup ? 'multi' : 'single',
                    'choices' => $choices,
                ];
            }
        }
    }

    $hasOptions = !empty($item['options']);
    $opt1 = $hasOptions ? ($item['options'][0] ?? null) : null;
    $opt2 = $hasOptions ? ($item['options'][1] ?? null) : null;
    $optionPriceLookup = [];
    foreach (($item['option_groups'] ?? []) as $og) {
        foreach (($og['choices'] ?? []) as $ch) {
            $optionPriceLookup[$ch['name']] = (int) ($ch['price'] ?? 0);
        }
    }

    $headingTag = ($contextPrefix ?? 'rec') === 'cat' ? 'h3' : 'h4';
    $ctxPrefix = $contextPrefix ?? 'rec';
    $drawerId = "drawer-mob-{$ctxPrefix}-{$itemSlug}-{$index}";
    $descToggleId = "desc-toggle-mob-{$ctxPrefix}-{$itemSlug}-{$index}";
    $descText = trim((string) ($item['short_info'] ?? 'Sajian pilihan Nucomu Cafe.'));
    if ($descText === '') {
        $descText = 'Sajian pilihan Nucomu Cafe.';
    }
    $isLongDesc = mb_strlen($descText) > 68;
    $searchText = strtolower(trim((string) ($item['name'] ?? '').' '.($item['category_label'] ?? '').' '.$descText));

    $menuPayload = [
        'id' => (string) ($item['id'] ?? $itemSlug),
        'menu_id' => $item['menu_id'] ?? null,
        'name' => (string) ($item['name'] ?? ''),
        'category_label' => (string) ($item['category_label'] ?? ucfirst($catSlug)),
        'price' => (int) ($item['price'] ?? 0),
        'price_formatted' => (string) ($item['price_formatted'] ?? 'Rp 0'),
        'unit' => $unit,
        'short_info' => (string) ($item['short_info'] ?? 'Sajian pilihan Nucomu Cafe.'),
        'image' => (string) ($item['image'] ?? ''),
        'stock' => isset($item['stock']) ? (int) $item['stock'] : null,
        'is_available' => $isAvailable,
        'can_order' => (bool) ($txSettings['is_any_mode_active'] ?? true),
        'option_groups' => $optionGroups,
    ];
@endphp

<div class="nucomu-mobile-card-slot min-w-0"
     data-mobile-card-item="1"
     data-index="{{ $index }}"
     data-id="{{ $menuPayload['id'] }}"
     data-name="{{ $menuPayload['name'] }}"
     data-price="{{ $menuPayload['price'] }}"
     data-category="{{ $item['filter_categories'] ?? $catSlug }}"
     data-search="{{ $searchText }}"
     @if($menuPayload['stock'] !== null) data-stock="{{ $menuPayload['stock'] }}" @endif>

    <article class="menu-card {{ !$isAvailable ? 'opacity-65 grayscale-[30%]' : '' }}"
             data-card-id="mob-{{ $ctxPrefix }}-{{ $itemSlug }}-{{ $index }}"
             data-id="{{ $menuPayload['id'] }}"
             data-name="{{ $menuPayload['name'] }}"
             data-price="{{ $menuPayload['price'] }}"
             @if($menuPayload['stock'] !== null) data-stock="{{ $menuPayload['stock'] }}" @endif
             data-menu-payload="{{ json_encode($menuPayload, JSON_UNESCAPED_UNICODE) }}">

        {{-- Prominent Editorial 1:1 Product Photo (Tap opens Lightbox) --}}
        <button type="button"
                class="menu-card-photo"
                onclick="openMenuPhotoPreview(this)"
                aria-label="Lihat foto {{ $menuPayload['name'] }}"
                title="Klik untuk melihat foto">
            <img src="{{ $menuPayload['image'] }}"
                 alt="{{ $menuPayload['name'] }}"
                 loading="lazy"
                 width="320"
                 height="320"
                 class="w-full h-full object-cover transition-transform duration-300 ease-out">
            @if(!$isAvailable)
                <span class="absolute inset-0 bg-black/55 text-white font-semibold text-[10px] uppercase tracking-[0.14em] flex items-center justify-center">
                    Habis
                </span>
            @endif
        </button>

        {{-- Card Header Trigger (Balanced Editorial Typography — Tap expands inline drawer) --}}
        <button type="button"
                class="menu-card-header-btn"
                onclick="toggleMenuCard(this.closest('.menu-card'))"
                aria-expanded="false"
                aria-controls="{{ $drawerId }}"
                title="Klik untuk membuka detail menu {{ $menuPayload['name'] }}"
                aria-label="Buka detail menu {{ $menuPayload['name'] }}">
            <{{ $headingTag }} class="menu-card-name" title="{{ $menuPayload['name'] }}">
                {{ $menuPayload['name'] }}
            </{{ $headingTag }}>

            <div class="menu-card-price-row">
                <span class="font-editorial-num">{{ $menuPayload['price_formatted'] }}</span>
                <span class="menu-card-unit">{{ $unit }}</span>
            </div>
        </button>

        {{-- Inline Expanding Drawer (Grid row animation supports smooth dynamic Read More without JS) --}}
        <div id="{{ $drawerId }}"
             class="menu-card-drawer"
             onclick="event.stopPropagation()">
            <div class="menu-card-drawer-inner">
                <div class="menu-card-divider"></div>

                <div class="menu-card-drawer-content">
                    @if($hasOptions)
                        <div class="options-columns mb-2.5">
                            @if($opt1)
                                <div>
                                    <span class="option-group-title">{{ $opt1['title'] }}</span>
                                    <div class="space-y-0.5">
                                        @foreach($opt1['choices'] as $cIdx => $choice)
                                            <label class="radio-pill-label">
                                                <input type="radio"
                                                       name="opt1_mob_{{ $ctxPrefix }}_{{ $itemSlug }}_{{ $index }}"
                                                       value="{{ $choice }}"
                                                       data-option-price="{{ $optionPriceLookup[$choice] ?? 0 }}"
                                                       {{ $cIdx === 0 ? 'checked' : '' }}>
                                                <span class="truncate">{{ $choice }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($opt2)
                                <div>
                                    <span class="option-group-title">{{ $opt2['title'] }}</span>
                                    <div class="space-y-0.5">
                                        @foreach($opt2['choices'] as $cIdx => $choice)
                                            <label class="radio-pill-label">
                                                <input type="radio"
                                                       name="opt2_mob_{{ $ctxPrefix }}_{{ $itemSlug }}_{{ $index }}"
                                                       value="{{ $choice }}"
                                                       data-option-price="{{ $optionPriceLookup[$choice] ?? 0 }}"
                                                       {{ $cIdx === 0 ? 'checked' : '' }}>
                                                <span class="truncate">{{ $choice }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="menu-desc-progressive">
                            @if($isLongDesc)
                                <input type="checkbox"
                                       id="{{ $descToggleId }}"
                                       class="menu-desc-toggle-input sr-only">
                            @endif
                            <p class="menu-card-desc {{ $isLongDesc ? 'has-read-more' : '' }}">{{ $descText }}</p>
                            @if($isLongDesc)
                                <label for="{{ $descToggleId }}"
                                       class="menu-desc-toggle-btn">
                                    <span class="menu-desc-more-text">Baca selengkapnya</span>
                                    <span class="menu-desc-less-text">Lebih sedikit</span>
                                </label>
                            @endif
                        </div>
                    @endif

                    @if($txSettings['is_any_mode_active'] ?? true)
                        @if($isAvailable)
                            <button type="button"
                                    onclick="submitMenuCardOrder(this.closest('.menu-card'), '{{ addslashes($menuPayload['name']) }}', '{{ $menuPayload['price_formatted'] }}')"
                                    class="btn-add-cart"
                                    aria-label="Tambah {{ $menuPayload['name'] }} ke Keranjang">
                                <span class="material-symbols-outlined text-[13px]">shopping_cart</span>
                                <span>+ Add to Cart</span>
                            </button>
                        @else
                            <button type="button" disabled class="btn-add-cart disabled">
                                <span>Menu Habis</span>
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </article>
</div>
