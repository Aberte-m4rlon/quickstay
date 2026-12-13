@props(['dark' => false, 'size' => 'md'])

@php
    $iconSize = $size === 'lg' ? 'w-10 h-10' : 'w-8 h-8';
    $textColor = $dark ? 'text-white' : 'text-forest-900';
    $subColor = $dark ? 'text-forest-200' : 'text-forest-600';
@endphp

<span class="inline-flex items-center gap-2.5 select-none">
    <span class="{{ $iconSize }} rounded-xl bg-gradient-to-br from-forest-600 to-forest-900 text-white flex items-center justify-center shadow-sm ring-1 ring-white/20 shrink-0">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
            <circle cx="12" cy="9.5" r="1.25" fill="currentColor" stroke="none" />
        </svg>
    </span>
    <span class="flex flex-col leading-none">
        <span class="font-bold tracking-tight text-lg {{ $textColor }}">Quick<span class="text-moss-600">Stay</span></span>
        @if($size === 'lg')
            <span class="text-[11px] font-medium tracking-wide uppercase {{ $subColor }} mt-0.5">Verified Urban Stays</span>
        @endif
    </span>
</span>
