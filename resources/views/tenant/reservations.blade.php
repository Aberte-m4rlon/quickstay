@extends('layouts.renter')

@section('title', 'My Reservations — QuickStay')
@section('page-title', 'Room & Bedspace Reservations')

@section('content')
<div class="space-y-4">
    @forelse($reservations as $res)
        <article class="qs-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-mono text-xs font-bold text-gold-700">{{ $res->reservation_code }}</span>
                    <x-status-badge :type="$res->status" />
                    <span class="text-xs px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-charcoal-800">Fee: {{ ucfirst($res->payment_status) }}</span>
                </div>
                <h2 class="font-display text-lg font-bold text-charcoal-900">{{ $res->property?->title }}</h2>
                <div class="text-xs text-taupe-600 flex flex-wrap gap-x-4 gap-y-1">
                    <span>Unit: <strong>{{ $res->room?->room_number }}</strong> {{ $res->bedspace ? '• ' . $res->bedspace->bed_code : '' }}</span>
                    <span>Dates: {{ $res->reserved_from?->format('M j, Y') }} &ndash; {{ $res->reserved_until?->format('M j, Y') }}</span>
                    @if($res->expires_at)
                        <span>Hold Expiry: {{ $res->expires_at->format('M j, Y g:i A') }}</span>
                    @endif
                </div>
                @if($res->cancellation_reason)
                    <p class="text-xs text-danger-700">Reason: {{ $res->cancellation_reason }}</p>
                @endif
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @if(in_array($res->status, ['pending_payment', 'confirmed'], true))
                    <form method="POST" action="{{ route('tenant.reservations.cancel', $res->id) }}" class="flex items-center gap-2">
                        @csrf
                        <input type="hidden" name="cancellation_reason" value="Cancelled by tenant">
                        <button type="submit" class="px-4 py-2 rounded-full border border-danger-200 bg-danger-50 hover:bg-danger-100 text-danger-700 text-xs font-semibold">
                            Cancel Reservation
                        </button>
                    </form>
                @endif
            </div>
        </article>
    @empty
        <div class="qs-card p-10 text-center space-y-2">
            <x-icon name="calendar" class="w-8 h-8 text-taupe-400 mx-auto" />
            <h3 class="font-bold text-charcoal-900">No reservations yet</h3>
            <p class="text-sm text-taupe-500">When an owner approves your room or bedspace application, your reservation hold appears here.</p>
        </div>
    @endforelse
</div>
@endsection
