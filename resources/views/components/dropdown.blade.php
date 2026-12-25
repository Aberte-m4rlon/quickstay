@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1.5 bg-white'])

@php
$alignmentClasses = match ($align) {
    'left' => 'ltr:origin-top-left rtl:origin-top-right start-0',
    'top' => 'origin-top',
    default => 'ltr:origin-top-right rtl:origin-top-left end-0',
};

$width = match ($width) {
    '48' => 'w-52',
    '56' => 'w-56',
    '64' => 'w-64',
    default => $width,
};
@endphp

<div class="relative qs-dropdown" x-data="{ open: false }" :data-dropdown-open="open ? 'true' : 'false'" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open" class="qs-dropdown-trigger">
        {{ $trigger }}
    </div>

    <div x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 -translate-y-1.5"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-120"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
            class="absolute z-50 mt-2 {{ $width }} rounded-2xl shadow-elevated {{ $alignmentClasses }}"
            style="display: none;"
            @click="open = false">
        <div class="qs-dropdown-panel rounded-2xl border border-beige-200 {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
