@props(['dark' => false, 'size' => 'md', 'showTagline' => true])

@php
    $iconWrap = match($size) {
        'lg' => 'w-10 h-10 rounded-xl',
        'sm' => 'w-8 h-8 rounded-xl',
        default => 'w-9 h-9 rounded-xl',
    };
    $titleSize = match($size) {
        'lg' => 'text-lg sm:text-xl',
        'sm' => 'text-sm sm:text-base',
        default => 'text-base sm:text-lg',
    };
    $textColor = $dark ? 'text-ivory-100' : 'text-charcoal-900';
    $subColor = $dark ? 'text-taupe-400' : 'text-taupe-500';
    $iconColor = $dark ? 'text-gold-400' : 'text-gold-600';
    $ringStyle = $dark ? 'bg-charcoal-800 border-charcoal-700' : 'bg-gold-50 border-gold-200';
@endphp

<span class="inline-flex items-center gap-2.5 select-none">
    <span class="{{ $iconWrap }} {{ $ringStyle }} border flex items-center justify-center shrink-0 shadow-sm">
        <svg class="w-5 h-5 {{ $iconColor }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M15 21v-7a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v7" />
            <path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z" />
        </svg>
    </span>
    <span class="flex flex-col leading-none">
        <span class="font-display font-extrabold tracking-tight uppercase {{ $titleSize }} {{ $textColor }}">
            QUICK<span class="{{ $dark ? 'text-gold-400' : 'text-gold-600' }}">STAY</span>
        </span>
        @if($showTagline)
            <span class="text-[10px] font-medium tracking-wide {{ $subColor }} mt-0.5 whitespace-nowrap">
                Stay Better. Live Brighter.
            </span>
        @endif
    </span>
</span>
