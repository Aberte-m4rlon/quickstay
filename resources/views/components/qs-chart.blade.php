@props([
    'type' => 'bar-grouped',
    'title' => '',
    'subtitle' => '',
    'labels' => [],
    'series' => [],
    'segments' => [],
    'centerLabel' => '',
    'centerValue' => '',
    'height' => 210,
])

<div data-qs-chart data-chart-visible="false" class="qs-card p-5 flex flex-col justify-between gap-4" x-data="{ hoverIdx: null }">
    @if($title || $subtitle)
        <div class="flex flex-wrap items-start justify-between gap-2">
            <div>
                @if($title)
                    <h3 class="font-display text-sm sm:text-base font-extrabold text-charcoal-900">{{ $title }}</h3>
                @endif
                @if($subtitle)
                    <p class="text-xs text-taupe-500 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @if($type === 'bar-grouped' && !empty($series))
                <div class="flex flex-wrap items-center gap-3 text-[11px] font-semibold text-taupe-600">
                    @foreach($series as $s)
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm" style="background-color: {{ $s['color'] ?? '#C99642' }}"></span>
                            <span>{{ $s['name'] }}</span>
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    @if($type === 'bar-grouped')
        @php
            $allValues = collect($series)->flatMap(fn ($s) => $s['data'] ?? [])->all();
            $maxVal = max(1, (float) (count($allValues) ? max($allValues) : 1));
            $colCount = max(1, count($labels));
            $w = 560;
            $h = (int) $height;
            $padL = 12;
            $padR = 12;
            $padT = 14;
            $padB = 28;
            $plotW = $w - $padL - $padR;
            $plotH = $h - $padT - $padB;
            $groupW = $plotW / $colCount;
            $seriesCount = max(1, count($series));
        @endphp
        <div class="relative w-full">
            <svg viewBox="0 0 {{ $w }} {{ $h }}" class="w-full h-auto overflow-visible" role="img" aria-label="{{ $title ?: 'Monthly chart' }}">
                @for($g = 0; $g <= 3; $g++)
                    @php $gy = $padT + ($plotH * ($g / 3)); @endphp
                    <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $w - $padR }}" y2="{{ $gy }}" stroke="#E8E0D5" stroke-dasharray="3 3" stroke-width="1" />
                @endfor

                @foreach($labels as $idx => $lbl)
                    @php
                        $groupX = $padL + ($idx * $groupW);
                        $barSlotW = min(22, ($groupW * 0.68) / $seriesCount);
                        $totalGroupBarsW = $barSlotW * $seriesCount + max(0, $seriesCount - 1) * 4;
                        $startX = $groupX + ($groupW - $totalGroupBarsW) / 2;
                    @endphp
                    <g @mouseenter="hoverIdx = {{ $idx }}" @mouseleave="hoverIdx = null" class="qs-chart-col cursor-pointer">
                        <rect x="{{ $groupX + 2 }}" y="{{ $padT }}" width="{{ max(1, $groupW - 4) }}" height="{{ $plotH }}" rx="6"
                              fill="#F3EEE5" opacity="0" :opacity="hoverIdx === {{ $idx }} ? 0.65 : 0" class="transition-opacity duration-150" />
                        @foreach($series as $sIdx => $s)
                            @php
                                $val = (float) ($s['data'][$idx] ?? 0);
                                $barH = $maxVal > 0 ? max($val > 0 ? 4 : 0, ($val / $maxVal) * $plotH) : 0;
                                $bx = $startX + ($sIdx * ($barSlotW + 4));
                                $by = $padT + ($plotH - $barH);
                            @endphp
                            <rect x="{{ round($bx, 2) }}" y="{{ round($by, 2) }}" width="{{ round($barSlotW, 2) }}" height="{{ round($barH, 2) }}"
                                  rx="4" fill="{{ $s['color'] ?? '#C99642' }}"
                                  data-chart-bar
                                  style="--bar-idx: {{ $idx }}; --series-idx: {{ $sIdx }};"
                                  class="qs-chart-bar" />
                        @endforeach
                        <text x="{{ round($groupX + $groupW / 2, 2) }}" y="{{ $h - 8 }}" text-anchor="middle" font-size="10.5" font-weight="600" fill="#77736B">
                            {{ \Illuminate\Support\Str::limit($lbl, 8, '') }}
                        </text>
                    </g>
                @endforeach
            </svg>

            <div class="mt-2 min-h-[28px] px-3 py-1 rounded-xl bg-ivory-100 border border-beige-200 text-xs flex flex-wrap items-center justify-between gap-2 transition-colors duration-200">
                @foreach($labels as $idx => $lbl)
                    <div x-show="hoverIdx === {{ $idx }}" x-cloak x-transition.opacity.duration.150ms class="flex flex-wrap items-center gap-3 w-full">
                        <span class="font-bold text-charcoal-900">{{ $lbl }}</span>
                        @foreach($series as $s)
                            <span class="font-mono text-charcoal-800">{{ $s['name'] }}: <strong>₱{{ number_format((float) ($s['data'][$idx] ?? 0), 0) }}</strong></span>
                        @endforeach
                    </div>
                @endforeach
                <span x-show="hoverIdx === null" class="text-taupe-500">Hover or tap any month bar to inspect peso totals.</span>
            </div>
        </div>
    @elseif($type === 'donut')
        @php
            $totalSeg = max(1, collect($segments)->sum('value'));
            $rawTotal = collect($segments)->sum('value');
            $radius = 58;
            $circumference = 2 * M_PI * $radius;
            $offset = 0;
        @endphp
        <div class="flex flex-col sm:flex-row items-center gap-6">
            <div class="relative w-36 h-36 shrink-0 flex items-center justify-center">
                <svg viewBox="0 0 150 150" class="w-36 h-36 -rotate-90 qs-donut-svg" role="img" aria-label="{{ $title ?: 'Occupancy breakdown' }}">
                    <circle cx="75" cy="75" r="{{ $radius }}" fill="none" stroke="#F3EEE5" stroke-width="18" />
                    @if($rawTotal > 0)
                        @foreach($segments as $sIdx => $seg)
                            @php
                                $frac = $seg['value'] / $totalSeg;
                                $dash = $frac * $circumference;
                                $gap = $circumference - $dash;
                                $currentOffset = $offset;
                                $offset += $dash;
                            @endphp
                            @if($seg['value'] > 0)
                                <circle cx="75" cy="75" r="{{ $radius }}" fill="none"
                                        stroke="{{ $seg['color'] ?? '#C99642' }}"
                                        stroke-width="18"
                                        :stroke-width="hoverIdx === {{ $sIdx }} ? 21 : 18"
                                        stroke-dasharray="{{ round($dash, 2) }} {{ round($gap, 2) }}"
                                        stroke-dashoffset="{{ round(-$currentOffset, 2) }}"
                                        @mouseenter="hoverIdx = {{ $sIdx }}" @mouseleave="hoverIdx = null"
                                        data-donut-seg
                                        class="transition-all duration-200 cursor-pointer"
                                        :opacity="hoverIdx === null || hoverIdx === {{ $sIdx }} ? 1 : 0.4" />
                            @endif
                        @endforeach
                    @endif
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
                    <span class="font-display text-xl font-extrabold text-charcoal-900 leading-none">{{ $centerValue }}</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-taupe-500 mt-1">{{ $centerLabel }}</span>
                </div>
            </div>
            <div class="flex-1 w-full space-y-2">
                @foreach($segments as $sIdx => $seg)
                    <div @mouseenter="hoverIdx = {{ $sIdx }}" @mouseleave="hoverIdx = null"
                         :class="hoverIdx === {{ $sIdx }} ? 'border-gold-300 bg-ivory-100 translate-x-0.5' : 'border-transparent'"
                         class="flex items-center justify-between text-xs px-2.5 py-1.5 rounded-xl border hover:border-beige-200 hover:bg-ivory-100 transition-all duration-150 cursor-pointer">
                        <span class="inline-flex items-center gap-2 font-semibold text-charcoal-800">
                            <span class="w-2.5 h-2.5 rounded-full transition-transform duration-150" :class="hoverIdx === {{ $sIdx }} ? 'scale-125' : ''" style="background-color: {{ $seg['color'] ?? '#C99642' }}"></span>
                            <span>{{ $seg['label'] }}</span>
                        </span>
                        <span class="font-mono font-bold text-charcoal-900">
                            {{ $seg['value'] }}
                            <span class="text-taupe-400 font-normal">({{ $rawTotal > 0 ? round(($seg['value'] / $rawTotal) * 100) : 0 }}%)</span>
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        @php
            $items = collect($segments);
            $maxH = max(1, (float) ($items->max('value') ?? 1));
        @endphp
        <div class="space-y-3">
            @forelse($items as $item)
                <div class="space-y-1 group">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-charcoal-800 truncate pr-3 group-hover:text-charcoal-950 transition-colors">{{ $item['label'] }}</span>
                        <span class="font-mono font-bold text-charcoal-900 shrink-0">₱{{ number_format((float) $item['value'], 0) }}</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-cream-100 overflow-hidden">
                        @php $pct = ((float) $item['value'] > 0 && $maxH > 0) ? min(100, max(4, round(($item['value'] / $maxH) * 100))) : 0; @endphp
                        <div data-hbar-fill
                             class="qs-hbar-fill h-full rounded-full"
                             style="--bar-idx: {{ $loop->index }}; width: {{ $pct }}%; background-color: {{ $item['color'] ?? '#C99642' }};"></div>
                    </div>
                </div>
            @empty
                <div class="py-6 text-center text-xs text-taupe-500">No financial entries recorded in this filter period yet.</div>
            @endforelse
        </div>
    @endif
</div>
