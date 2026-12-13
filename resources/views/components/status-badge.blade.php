@props(['type' => 'available'])

@php
    $map = [
        'available' => [
            'label' => 'Available',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'dot' => 'bg-success-600',
        ],
        'partial' => [
            'label' => 'Partial Slots',
            'classes' => 'bg-gold-50 text-gold-700 border-gold-200',
            'dot' => 'bg-gold-500',
        ],
        'full' => [
            'label' => 'Full',
            'classes' => 'bg-danger-50 text-danger-700 border-danger-200',
            'dot' => 'bg-danger-600',
        ],
        'verified' => [
            'label' => 'Verified',
            'classes' => 'bg-gold-400 text-charcoal-900 border-gold-500/40',
            'icon' => 'shield-check',
        ],
        'pending' => [
            'label' => 'Pending Review',
            'classes' => 'bg-cream-100 text-charcoal-800 border-beige-200',
            'dot' => 'bg-gold-500',
        ],
        'new' => [
            'label' => 'New',
            'classes' => 'bg-gold-100 text-charcoal-900 border-gold-300',
            'dot' => 'bg-gold-600',
        ],
        'read' => [
            'label' => 'Viewed',
            'classes' => 'bg-cream-100 text-taupe-600 border-beige-200',
            'dot' => 'bg-taupe-400',
        ],
        'responded' => [
            'label' => 'Responded',
            'classes' => 'bg-success-50 text-success-700 border-success-200',
            'dot' => 'bg-success-600',
        ],
    ];
    $cfg = $map[strtolower((string) $type)] ?? [
        'label' => ucfirst((string) $type),
        'classes' => 'bg-cream-100 text-charcoal-800 border-beige-200',
        'dot' => 'bg-taupe-500',
    ];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border whitespace-nowrap {$cfg['classes']}"]) }}>
    @if(!empty($cfg['icon']))
        <x-icon :name="$cfg['icon']" class="w-3.5 h-3.5 text-charcoal-900" />
    @else
        <span class="w-1.5 h-1.5 rounded-full {{ $cfg['dot'] }}" aria-hidden="true"></span>
    @endif
    <span>{{ $cfg['label'] }}</span>
</span>
