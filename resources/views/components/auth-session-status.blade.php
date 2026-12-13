@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-success-700 bg-success-50 border border-success-200 px-3.5 py-2.5 rounded-xl']) }}>
        {{ $status }}
    </div>
@endif
