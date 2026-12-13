@props(['type' => 'available'])

@php
    $map = [
        'available' => ['label' => 'Available', 'classes' => 'bg-emerald-50 text-emerald-800 border-emerald-200', 'dot' => 'bg-emerald-600'],
        'partial'   => ['label' => 'Partial Slots', 'classes' => 'bg-amber-50 text-amber-800 border-amber-200', 'dot' => 'bg-amber-500'],
        'full'      => ['label' => 'Full', 'classes' => 'bg-rose-50 text-rose-800 border-rose-200', 'dot' => 'bg-rose-600'],
        'verified'  => ['label' => 'Verified', 'classes' => 'bg-forest-50 text-forest-800 border-forest-200', 'dot' => 'bg-forest-600'],
        'pending'   => ['label' => 'Pending Review', 'classes' => 'bg-amber-50 text-amber-900 border-amber-200', 'dot' => 'bg-amber-500'],
        'new'       => ['label' => 'New', 'classes' => 'bg-sky-50 text-sky-800 border-sky-200', 'dot' => 'bg-sky-600'],
        'read'      => ['label' => 'Viewed', 'classes' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'],
        'responded' => ['label' => 'Responded', 'classes' => 'bg-emerald-50 text-emerald-800 border-emerald-200', 'dot' => 'bg-emerald-600'],
    ];
    $cfg = $map[strtolower((string) $type)] ?? ['label' => ucfirst((string) $type), 'classes' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {$cfg['classes']}"]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $cfg['dot'] }}" aria-hidden="true"></span>
    <span>{{ $cfg['label'] }}</span>
</span>
