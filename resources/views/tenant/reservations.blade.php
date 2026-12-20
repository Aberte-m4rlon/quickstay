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
                    <button type="button"
                        data-open-dialog="tenantCancelResModal"
                        data-form-action="{{ route('tenant.reservations.cancel', $res->id) }}"
                        data-dialog-badge="{{ $res->reservation_code }}"
                        data-dialog-title="Cancel Reservation?"
                        data-dialog-subtitle="{{ $res->property?->title }} • {{ $res->room?->room_number }}"
                        class="px-4 py-2 rounded-full border border-danger-200 bg-danger-50 hover:bg-danger-100 text-danger-700 text-xs font-semibold">
                        Cancel Reservation
                    </button>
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

<dialog id="tenantCancelResModal" class="qs-dialog" closedby="any" aria-labelledby="tenantCancelResTitle">
    <div class="p-6 space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <span data-dialog-badge-target class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200"></span>
                <h2 id="tenantCancelResTitle" data-dialog-title-target class="font-display text-lg font-extrabold text-charcoal-900 mt-1">Cancel Reservation?</h2>
                <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5"></p>
            </div>
            <button type="button" data-close-dialog aria-label="Close modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>
        <form method="POST" action="" class="space-y-4">
            @csrf
            <div>
                <label for="cancel-res-reason" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Reason for Cancellation</label>
                <input id="cancel-res-reason" type="text" name="cancellation_reason" value="Cancelled by tenant" maxlength="300" required class="qs-input text-xs">
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-xl border border-beige-200 bg-white text-xs font-semibold text-charcoal-800">Keep Hold</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-danger-600 hover:bg-danger-700 text-white text-xs font-bold">Confirm Cancel</button>
            </div>
        </form>
    </div>
</dialog>
@endsection
