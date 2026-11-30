{{-- Reusable chart bars partial for dashboard --}}
@php
    $bars = $bars ?? [];
    $scale = $scale ?? ['max' => 100000, 'ticks' => []];
    $showVals = $showVals ?? false;
    $chartId = $chartId ?? 'main';
    $barCount = count($bars);
@endphp

<div class="flex gap-0" id="chartBars_{{ $chartId }}">
    {{-- Y-axis labels --}}
    <div class="shrink-0 flex flex-col justify-between h-48 pr-2 pt-0 pb-0" style="min-width: 56px;">
        @foreach($scale['ticks'] as $tick)
            <div class="text-[13px] text-[#7A847E] tabular-nums text-right font-medium leading-none" style="line-height: 1;">
                {{ $tick['label'] }}
            </div>
        @endforeach
    </div>

    {{-- Bars area --}}
    <div class="flex-1 relative">
        {{-- Grid lines --}}
        <div class="absolute inset-0 flex flex-col justify-between pointer-events-none" style="height: 192px;">
            @foreach($scale['ticks'] as $tick)
                <div class="border-b border-dashed border-[#E5ECE8]" style="height: 0;"></div>
            @endforeach
        </div>

        {{-- Bar columns --}}
        <div class="h-48 flex items-end {{ $barCount <= 8 ? 'gap-3' : ($barCount <= 15 ? 'gap-1.5' : 'gap-0.5') }} relative z-10">
            @foreach($bars as $idx => $bar)
                @php
                    $isPeak = $bar['is_peak'] ?? false;
                    $heightPct = $bar['height_pct'] ?? 0;
                    $val = $bar['value'] ?? 0;
                    $valShort = $bar['value_short'] ?? '';
                    $cnt = $bar['count'] ?? 0;
                    $fullLabel = $bar['full_label'] ?? ($bar['label'] ?? '');
                @endphp
                <div class="flex-1 flex flex-col items-center h-full justify-end group relative" tabindex="0">
                    {{-- Value above bar (only if <= 8 bars and showVals) --}}
                    @if($showVals && $barCount <= 8 && $val > 0)
                        <div class="text-[13px] font-bold text-[#1B1F1D] tabular-nums mb-1 whitespace-nowrap">
                            {{ $valShort }}
                        </div>
                    @endif

                    {{-- Tooltip (hover/focus) --}}
                    <div class="pointer-events-none absolute bottom-full mb-2 hidden group-hover:block group-focus:block z-30 p-2.5 rounded-xl bg-[#1B1F1D] text-white text-xs whitespace-nowrap shadow-xl">
                        <div class="font-bold text-[#E3F4EA]">{{ $fullLabel }}</div>
                        <div class="text-sm font-extrabold tabular-nums mt-0.5">Rp {{ number_format($val, 0, ',', '.') }}</div>
                        <div class="text-[11px] text-[#A2ADA7]">{{ $cnt }} pesanan</div>
                    </div>

                    {{-- Bar --}}
                    @if($val > 0)
                        <div class="w-full {{ $barCount <= 8 ? 'max-w-[48px]' : ($barCount <= 15 ? 'max-w-[36px]' : 'max-w-[20px]') }} rounded-t-lg transition-all duration-300 {{ $isPeak ? 'bg-[#1F6B4A]' : 'bg-[#4A9D77] hover:bg-[#1F6B4A]' }}"
                             style="height: {{ $heightPct }}%;"></div>
                    @else
                        {{-- Empty bar: thin line at base --}}
                        <div class="w-full {{ $barCount <= 8 ? 'max-w-[48px]' : ($barCount <= 15 ? 'max-w-[36px]' : 'max-w-[20px]') }} bg-[#E5ECE8] rounded-t"
                             style="height: 2px;"></div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- X-axis labels --}}
        <div class="flex {{ $barCount <= 8 ? 'gap-3' : ($barCount <= 15 ? 'gap-1.5' : 'gap-0.5') }} mt-2">
            @foreach($bars as $idx => $bar)
                @php
                    $lbl = $bar['label'] ?? '';
                    $hasLabel = $bar['has_label'] ?? true;
                    // For 7d charts, split "Sen\n23 Nov" into two lines
                    $lblLines = explode("\n", $lbl);
                @endphp
                <div class="flex-1 text-center {{ $barCount > 15 ? 'text-[11px]' : 'text-[13px]' }} font-medium text-[#7A847E] leading-tight"
                     title="{{ $bar['full_label'] ?? $lbl }}">
                    @if($hasLabel && !empty(trim($lbl)))
                        @foreach($lblLines as $line)
                            <div class="truncate">{{ $line }}</div>
                        @endforeach
                    @else
                        &nbsp;
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
