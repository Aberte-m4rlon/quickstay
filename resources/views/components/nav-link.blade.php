@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold text-charcoal-900 bg-gold-100 border border-gold-300 transition'
            : 'inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium text-taupe-600 hover:text-charcoal-900 hover:bg-cream-100 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
