@extends('layouts.renter')

@section('title', 'My Applications — QuickStay')
@section('page-title', 'My Rental Applications')

@section('content')
<div class="space-y-6">
    {{-- Status Filter Tabs --}}
    <div class="qs-pill-scroll gap-2 sm:flex-wrap pb-1 sm:pb-0">
        @foreach(['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'withdrawn' => 'Withdrawn', 'converted' => 'Active Stay'] as $key => $label)
            <a href="{{ route('tenant.applications', ['status' => $key]) }}"
               class="px-4 py-2 rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition {{ $status === $key ? 'bg-charcoal-900 text-gold-400 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse($applications as $app)
            <article class="qs-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1.5 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-mono text-xs font-bold text-gold-700">{{ $app->application_number }}</span>
                        <x-status-badge :type="$app->status === 'approved' ? 'confirmed' : $app->status" />
                    </div>
                    <h2 class="font-display text-lg font-bold text-charcoal-900 truncate">{{ $app->property?->title }}</h2>
                    <div class="text-xs text-taupe-600 flex flex-wrap items-center gap-x-4 gap-y-1">
                        <span>Unit: <strong>{{ $app->room?->room_number ?? 'Any Open Room' }}</strong> {{ $app->bedspace ? '• ' . $app->bedspace->bed_code : '' }}</span>
                        <span>Move-in: <strong>{{ $app->requested_move_in?->format('M j, Y') }}</strong> ({{ $app->duration_months }} mos)</span>
                        <span>Submitted {{ $app->created_at->format('M j, Y') }}</span>
                    </div>
                    @if($app->decision_reason)
                        <p class="text-xs text-charcoal-800 bg-cream-100 border border-beige-200 px-3 py-2 rounded-xl mt-2">
                            <strong>Owner Note:</strong> {{ $app->decision_reason }}
                        </p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('tenant.applications.show', $app->id) }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs">View Details</a>
                    @if(in_array($app->status, ['pending', 'approved'], true))
                        <button type="button"
                            data-open-dialog="confirmActionModal"
                            data-form-action="{{ route('tenant.applications.withdraw', $app->id) }}"
                            data-dialog-method="POST"
                            data-dialog-badge="{{ $app->application_number }}"
                            data-dialog-title="Withdraw this rental application?"
                            data-dialog-subtitle="This cancels your pending boarding house request for {{ $app->property?->title }}."
                            data-dialog-confirm-label="Yes, Withdraw"
                            data-dialog-confirm-variant="danger"
                            class="px-4 py-2 rounded-full border border-danger-200 bg-danger-50 hover:bg-danger-100 text-danger-700 text-xs font-semibold">
                            Withdraw
                        </button>
                    @endif
                </div>
            </article>
        @empty
            <div class="qs-card p-10 text-center space-y-3">
                <x-icon name="clipboard-check" class="w-8 h-8 text-taupe-400 mx-auto" />
                <h3 class="font-bold text-charcoal-900">No applications in this status</h3>
                <p class="text-sm text-taupe-500">Pick a verified room or bedspace across Mindoro to submit a rental application.</p>
                <a href="{{ route('renter.dashboard') }}" class="qs-btn-gold inline-flex items-center px-5 py-2.5 rounded-full text-xs">Browse Boarding Houses</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
