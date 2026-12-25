@props(['dark' => false, 'size' => 'md', 'showTagline' => true])

@php
    $iconWrap = match($size) {
        'lg' => 'w-11 h-11 rounded-xl',
        'sm' => 'w-8 h-8 rounded-xl',
        default => 'w-10 h-10 rounded-xl',
    };
    $svgSize = match($size) {
        'lg' => 'w-6 h-6',
        'sm' => 'w-5 h-5',
        default => 'w-6 h-6',
    };
    $titleSize = match($size) {
        'lg' => 'text-lg sm:text-xl',
        'sm' => 'text-[0.875rem] sm:text-base',
        default => 'text-base sm:text-lg',
    };
    $textColor = $dark ? 'text-ivory-100' : 'text-charcoal-900';
    $subColor = $dark ? 'text-taupe-400' : 'text-taupe-500';
    $ringStyle = $dark
        ? 'bg-charcoal-900 border-gold-400/50 shadow-gold'
        : 'bg-charcoal-900 border-gold-500/70 shadow-sm';
@endphp

<span class="group/brand inline-flex items-center gap-2 sm:gap-2.5 select-none min-w-0">
    <span class="qs-brand-mark {{ $iconWrap }} {{ $ringStyle }} border flex items-center justify-center shrink-0 transition-transform duration-200 group-hover/brand:-translate-y-0.5">
        <svg class="{{ $svgSize }} transition-transform duration-300 group-hover/brand:scale-105" viewBox="0 0 36 36" fill="none" aria-hidden="true">
            <path d="M8.5 16L18 8L27.5 16" stroke="#E6B45E" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M25 16.2C25 21.3 18 28.2 18 28.2C18 28.2 11 21.3 11 16.2C11 12.334 14.134 9.2 18 9.2C21.866 9.2 25 12.334 25 16.2Z" fill="#C99642" fill-opacity="0.24" stroke="#FAF8F3" stroke-width="1.9" stroke-linejoin="round" />
            <circle cx="18" cy="16" r="2.5" fill="#E6B45E" />
        </svg>
    </span>
    <span class="flex flex-col leading-none min-w-0">
        <span class="font-display font-extrabold tracking-tight uppercase {{ $titleSize }} {{ $textColor }} whitespace-nowrap">
            QUICK<span class="{{ $dark ? 'text-gold-400' : 'text-gold-600' }}">STAY</span>
        </span>
        @if($showTagline)
            <span class="text-[9.5px] sm:text-[10px] font-semibold tracking-wide {{ $subColor }} mt-0.5 truncate">
                <span class="sm:hidden">Mindoro</span>
                <span class="hidden sm:inline">Mindoro Boarding Houses</span>
            </span>
        @endif
    </span>
</span>
