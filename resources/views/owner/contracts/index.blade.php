@extends('layouts.owner')

@section('title', 'Rental Contracts — QuickStay')
@section('page-title', 'Rental Contracts')

@section('content')
<div class="space-y-4">
    @forelse($contracts as $ctr)
        <article class="qs-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-mono text-xs font-bold text-gold-700">{{ $ctr->contract_number }}</span>
                    <x-status-badge :type="$ctr->status" />
                    @if($ctr->move_out_notice_at)
                        <span class="px-2 py-0.5 rounded-full bg-gold-100 text-charcoal-900 text-[11px] font-bold">Move-out Notice Sent</span>
                    @endif
                </div>
                <h2 class="font-bold text-base text-charcoal-900">{{ $ctr->tenant?->name }} &bull; {{ $ctr->property?->title }}</h2>
                <div class="text-xs text-taupe-600">
                    Unit: {{ $ctr->room?->room_number }} {{ $ctr->bedspace ? '• ' . $ctr->bedspace->bed_code : '' }}
                    &bull; Start {{ $ctr->start_date->format('M j, Y') }} &ndash; End {{ $ctr->end_date->format('M j, Y') }}
                    &bull; Rent ₱{{ number_format($ctr->monthly_rent, 0) }}/mo (Deposit ₱{{ number_format($ctr->security_deposit, 0) }})
                </div>
            </div>

            @if(in_array($ctr->status, ['active', 'pending_renewal'], true))
                <form method="POST" action="{{ route('owner.contracts.move_out', $ctr->id) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-full border border-danger-200 bg-danger-50 text-danger-700 text-xs font-semibold">
                        Process Move-Out
                    </button>
                </form>
            @endif
        </article>
    @empty
        <div class="qs-card p-10 text-center text-sm text-taupe-500">No contracts found yet.</div>
    @endforelse
</div>
@endsection
