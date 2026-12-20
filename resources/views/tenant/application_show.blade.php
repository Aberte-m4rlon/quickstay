@extends('layouts.renter')

@section('title', 'Application ' . $application->application_number . ' — QuickStay')
@section('page-title', 'Application Details')

@section('content')
<div class="max-w-3xl space-y-6">
    <a href="{{ route('tenant.applications') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-charcoal-800 hover:text-gold-700">
        <x-icon name="arrow-left" class="w-4 h-4 text-gold-600" />
        <span>Back to My Applications</span>
    </a>

    <div class="qs-card p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="font-mono text-xs font-bold text-gold-700">{{ $application->application_number }}</div>
                <h2 class="font-display text-2xl font-extrabold text-charcoal-900 mt-1">{{ $application->property?->title }}</h2>
                <p class="text-sm text-taupe-500">{{ $application->property?->address }}</p>
            </div>
            <x-status-badge :type="$application->status === 'approved' ? 'confirmed' : $application->status" />
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div class="p-3.5 rounded-xl bg-ivory-100 border border-beige-200">
                <dt class="text-xs text-taupe-500">Selected Room</dt>
                <dd class="font-bold text-charcoal-900 mt-0.5">{{ $application->room?->room_number ?? 'Any Available Room' }}</dd>
            </div>
            <div class="p-3.5 rounded-xl bg-ivory-100 border border-beige-200">
                <dt class="text-xs text-taupe-500">Selected Bedspace</dt>
                <dd class="font-bold text-charcoal-900 mt-0.5">{{ $application->bedspace?->bed_code ?? 'To be assigned' }}</dd>
            </div>
            <div class="p-3.5 rounded-xl bg-ivory-100 border border-beige-200">
                <dt class="text-xs text-taupe-500">Requested Move-In Date</dt>
                <dd class="font-bold text-charcoal-900 mt-0.5">{{ $application->requested_move_in?->format('M j, Y') }}</dd>
            </div>
            <div class="p-3.5 rounded-xl bg-ivory-100 border border-beige-200">
                <dt class="text-xs text-taupe-500">Planned Duration</dt>
                <dd class="font-bold text-charcoal-900 mt-0.5">{{ $application->duration_months }} months</dd>
            </div>
        </dl>

        @if($application->decision_reason)
            <div class="p-4 rounded-2xl bg-cream-100 border border-beige-200 space-y-1">
                <div class="text-xs font-bold uppercase tracking-wider text-gold-700">Owner Decision Note</div>
                <p class="text-sm text-charcoal-900">{{ $application->decision_reason }}</p>
            </div>
        @endif

        @if($application->reservation)
            <div class="p-4 rounded-2xl bg-gold-50 border border-gold-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="text-xs font-bold text-gold-700">Linked Reservation Hold ({{ $application->reservation->reservation_code }})</div>
                    <p class="text-xs text-taupe-600">Hold expires: {{ $application->reservation->expires_at?->format('M j, Y g:i A') ?? 'Pending confirmation' }}</p>
                </div>
                <a href="{{ route('tenant.reservations') }}" class="qs-btn-gold px-4 py-2 rounded-full text-xs">View Reservation</a>
            </div>
        @endif

        <div class="flex flex-wrap items-center gap-3 pt-3 border-t border-beige-100">
            <a href="{{ route('renter.messages.chat', $application->property_id) }}" class="qs-btn-dark px-5 py-2.5 rounded-full text-xs inline-flex items-center gap-1.5">
                <x-icon name="message-circle" class="w-4 h-4 text-gold-400" />
                <span>Message Owner</span>
            </a>
            @if(in_array($application->status, ['pending', 'approved'], true))
                <button type="button"
                    data-open-dialog="confirmActionModal"
                    data-form-action="{{ route('tenant.applications.withdraw', $application->id) }}"
                    data-dialog-method="POST"
                    data-dialog-badge="{{ $application->application_number }}"
                    data-dialog-title="Withdraw this rental application?"
                    data-dialog-subtitle="This cancels your request for {{ $application->property?->title }}."
                    data-dialog-confirm-label="Yes, Withdraw"
                    data-dialog-confirm-variant="danger"
                    class="px-5 py-2.5 rounded-full border border-danger-200 bg-danger-50 hover:bg-danger-100 text-danger-700 text-xs font-semibold">
                    Withdraw Application
                </button>
            @endif
        </div>
    </div>
</div>
@endsection
