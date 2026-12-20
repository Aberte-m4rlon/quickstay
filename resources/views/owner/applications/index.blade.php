@extends('layouts.owner')

@section('title', 'Rental Applications — QuickStay')
@section('page-title', 'Tenant Rental Applications')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center gap-2">
        @foreach(['all' => 'All', 'pending' => 'Pending Review', 'approved' => 'Approved', 'rejected' => 'Rejected', 'converted' => 'Active Stay'] as $k => $lbl)
            <a href="{{ route('owner.applications.index', ['status' => $k]) }}"
               class="px-4 py-2 rounded-full text-xs font-semibold border transition {{ $status === $k ? 'bg-charcoal-900 text-gold-400 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                {{ $lbl }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse($applications as $app)
            <article class="qs-card p-5 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono text-xs font-bold text-gold-700">{{ $app->application_number }}</span>
                            <x-status-badge :type="$app->status === 'approved' ? 'confirmed' : $app->status" />
                        </div>
                        <h2 class="font-display text-lg font-bold text-charcoal-900">
                            {{ $app->tenant?->name }} &rarr; {{ $app->property?->title }}
                        </h2>
                        <div class="text-xs text-taupe-600 flex flex-wrap gap-x-4 gap-y-1">
                            <span>Room/Bed: <strong>{{ $app->room?->room_number ?? 'Any Room' }}</strong> {{ $app->bedspace ? '• ' . $app->bedspace->bed_code : '' }}</span>
                            <span>Move-in: <strong>{{ $app->requested_move_in?->format('M j, Y') }}</strong> ({{ $app->duration_months }} mos)</span>
                            <span>Phone: {{ $app->applicant_phone }}</span>
                            @if($app->occupation_or_school)<span>Profile: {{ $app->occupation_or_school }}</span>@endif
                        </div>
                        @if($app->message)
                            <p class="text-xs text-charcoal-800 italic mt-1">"{{ $app->message }}"</p>
                        @endif
                    </div>

                    @if($app->status === 'approved')
                        <a href="{{ route('owner.tenants.index') }}" class="qs-btn-gold px-4 py-2 rounded-full text-xs shrink-0 self-start md:self-center">Assign Tenant &amp; Activate Contract &rarr;</a>
                    @endif
                </div>

                @if($app->status === 'pending')
                    <div class="pt-3 border-t border-beige-100 flex flex-wrap items-center justify-between gap-2.5">
                        <span class="text-xs text-taupe-500">Ready for landlord approval &amp; slot reservation</span>
                        <button type="button"
                            data-open-dialog="ownerReviewAppModal"
                            data-dialog-action="{{ route('owner.applications.review', $app->id) }}"
                            data-dialog-badge="{{ $app->application_number ?? ('APP #' . $app->id) }}"
                            data-dialog-title="Review Tenant Application"
                            data-dialog-subtitle="Applicant: {{ $app->tenant?->name ?? 'Applicant' }}{{ $app->preferred_move_in_date ? ' · Move-in ' . $app->preferred_move_in_date : '' }}"
                            class="qs-btn-gold px-4 py-2 rounded-full text-xs font-bold inline-flex items-center gap-1.5">
                            <x-icon name="clipboard-check" class="w-3.5 h-3.5" />
                            <span>Review Application</span>
                        </button>
                    </div>
                @endif
            </article>
        @empty
            <div class="qs-card p-10 text-center text-sm text-taupe-500">No applications found in this filter.</div>
        @endforelse
    </div>
</div>

<dialog id="ownerReviewAppModal" class="qs-dialog" closedby="any" aria-labelledby="ownerReviewAppTitle">
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="clipboard-check" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span data-dialog-badge-target class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Application Review</span>
                    <h2 id="ownerReviewAppTitle" data-dialog-title-target class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Review Tenant Application</h2>
                    <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5">Approve to lock a reservation slot, or decline with clear feedback.</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close application review modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <form method="POST" action="{{ old('_form_action') }}" class="space-y-4">
            @csrf
            <div>
                <label for="ora-reason" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Decision Note or Welcome Instructions</label>
                <textarea id="ora-reason" name="decision_reason" rows="3" placeholder="e.g. Approved! Please prepare ₱2,500 deposit before move-in or explain why slot cannot be accommodated..." class="qs-input text-sm"></textarea>
            </div>
            <div class="flex flex-wrap items-center justify-end gap-2.5 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" name="decision" value="rejected" class="px-4 py-2.5 rounded-xl border border-danger-200 bg-danger-50 hover:bg-danger-100 text-danger-700 text-sm font-bold min-h-[42px]">Decline</button>
                <button type="submit" name="decision" value="approved" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Approve &amp; Reserve Slot</button>
            </div>
        </form>
    </div>
</dialog>
@endsection
