@extends('layouts.owner')

@section('title', 'Reservations — QuickStay')
@section('page-title', 'Room & Bedspace Reservations')

@section('content')
<div class="space-y-4">
    @forelse($reservations as $res)
        <article class="qs-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-mono text-xs font-bold text-gold-700">{{ $res->reservation_code }}</span>
                    <x-status-badge :type="$res->status" />
                    <span class="text-xs px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200">Fee: ₱{{ number_format($res->reservation_fee, 0) }} ({{ ucfirst($res->payment_status) }})</span>
                </div>
                <h2 class="font-bold text-base text-charcoal-900">{{ $res->tenant?->name }} &bull; {{ $res->property?->title }}</h2>
                <div class="text-xs text-taupe-600">
                    Unit: <strong>{{ $res->room?->room_number }}</strong> {{ $res->bedspace ? '• ' . $res->bedspace->bed_code : '' }}
                    &bull; Starts {{ $res->reserved_from?->format('M j, Y') }}
                    @if($res->expires_at) &bull; Expires {{ $res->expires_at->format('M j, Y g:i A') }} @endif
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if($res->status === 'pending_payment')
                    <button type="button"
                        data-open-dialog="confirmActionModal"
                        data-dialog-action="{{ route('owner.reservations.confirm', $res->id) }}"
                        data-dialog-method="POST"
                        data-dialog-badge="Confirm Reservation"
                        data-dialog-title="Confirm slot reservation {{ $res->reservation_code ?? ('#' . $res->id) }}?"
                        data-dialog-subtitle="Confirming locks the reserved room/bedspace for this tenant so contract activation can proceed."
                        data-dialog-confirm-label="Confirm Reservation"
                        data-dialog-confirm-variant="gold"
                        class="qs-btn-gold px-4 py-2 rounded-full text-xs">
                        Confirm Reservation
                    </button>
                @endif
                @if(in_array($res->status, ['pending_payment', 'confirmed'], true))
                    <a href="{{ route('owner.tenants.index') }}" class="qs-btn-dark px-4 py-2 rounded-full text-xs">Assign Tenant</a>
                    <button type="button"
                        data-open-dialog="confirmActionModal"
                        data-dialog-action="{{ route('owner.reservations.cancel', $res->id) }}"
                        data-dialog-method="POST"
                        data-dialog-badge="Cancel Reservation"
                        data-dialog-title="Cancel reservation {{ $res->reservation_code ?? ('#' . $res->id) }}?"
                        data-dialog-subtitle="This cancels the reservation hold and restores room/bedspace availability."
                        data-dialog-confirm-label="Cancel Reservation"
                        data-dialog-confirm-variant="danger"
                        class="px-4 py-2 rounded-full border border-danger-200 bg-danger-50 hover:bg-danger-100 text-danger-700 text-xs font-semibold">
                        Cancel
                    </button>
                @endif
            </div>
        </article>
    @empty
        <div class="qs-card p-10 text-center text-sm text-taupe-500">No reservations found yet.</div>
    @endforelse
</div>
@endsection
