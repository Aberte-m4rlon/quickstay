@extends('layouts.renter')

@section('title', 'Active Stay & Rental Contract — QuickStay')
@section('page-title', 'Active Stay & Contract')

@section('content')
<div class="space-y-6">
    @if($activeContract)
        <section class="qs-card p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-beige-100 pb-4">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-mono text-xs font-bold text-gold-700">{{ $activeContract->contract_number }}</span>
                        <x-status-badge :type="$activeContract->status" />
                    </div>
                    <h2 class="font-display text-2xl font-extrabold text-charcoal-900 mt-1">{{ $activeContract->property?->title }}</h2>
                    <p class="text-sm text-taupe-500">{{ $activeContract->property?->address }}</p>
                </div>
                <a href="{{ route('tenant.contract.print', $activeContract->id) }}" target="_blank" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5 self-start sm:self-auto">
                    <x-icon name="printer" class="w-4 h-4 text-gold-600" />
                    <span>Print / Save PDF Contract</span>
                </a>
            </div>

            <dl class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 text-xs sm:text-sm">
                <div class="p-3.5 sm:p-4 rounded-2xl bg-ivory-100 border border-beige-200 min-w-0">
                    <dt class="text-[11px] sm:text-xs text-taupe-500">Assigned Room &amp; Bed</dt>
                    <dd class="font-bold text-charcoal-900 mt-1 flex flex-wrap items-center gap-x-1">
                        <span class="whitespace-nowrap">{{ $activeContract->room?->room_number }}</span>
                        @if($activeContract->bedspace)
                            <span class="whitespace-nowrap">&bull; {{ $activeContract->bedspace->bed_code }}</span>
                        @endif
                    </dd>
                </div>
                <div class="p-3.5 sm:p-4 rounded-2xl bg-ivory-100 border border-beige-200 min-w-0">
                    <dt class="text-[11px] sm:text-xs text-taupe-500">Monthly Rent</dt>
                    <dd class="font-mono font-bold text-charcoal-900 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) $activeContract->monthly_rent, 2) }}</dd>
                </div>
                <div class="p-3.5 sm:p-4 rounded-2xl bg-ivory-100 border border-beige-200 min-w-0">
                    <dt class="text-[11px] sm:text-xs text-taupe-500">Deposit / Advance</dt>
                    <dd class="font-mono font-bold text-charcoal-900 mt-1 flex flex-wrap items-center gap-x-1 tabular-nums">
                        <span class="whitespace-nowrap">₱{{ number_format((float) $activeContract->security_deposit, 0) }}</span>
                        <span class="text-taupe-400">/</span>
                        <span class="whitespace-nowrap">₱{{ number_format((float) $activeContract->advance_payment, 0) }}</span>
                    </dd>
                </div>
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                    <dt class="text-xs text-taupe-500">Term Dates (Due Day {{ $activeContract->due_day }})</dt>
                    <dd class="font-bold text-charcoal-900 mt-1">{{ $activeContract->start_date->format('M j, Y') }} &ndash; {{ $activeContract->end_date->format('M j, Y') }}</dd>
                </div>
            </dl>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-2xl bg-cream-50 border border-beige-200 space-y-1">
                    <div class="font-bold text-charcoal-900">Utilities &amp; Billing Policy</div>
                    <p class="text-taupe-600 text-xs sm:text-sm">{{ $activeContract->utilities_terms ?: 'Standard boarding house utilities agreement applies.' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-cream-50 border border-beige-200 space-y-1">
                    <div class="font-bold text-charcoal-900">House Rules Snapshot</div>
                    <p class="text-taupe-600 text-xs sm:text-sm">{{ $activeContract->house_rules_snapshot ?: 'Observe curfew and quiet study hours.' }}</p>
                </div>
            </div>

            {{-- Owner Contact + Tenant Actions --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pt-4 border-t border-beige-100">
                <div class="text-xs sm:text-sm text-taupe-600">
                    Owner: <strong class="text-charcoal-900">{{ $activeContract->owner?->name }}</strong>
                    @if($activeContract->owner?->phone)
                        &bull; {{ $activeContract->owner->phone }}
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if($activeContract->property_id)
                        <a href="{{ route('renter.messages.chat', $activeContract->property_id) }}" class="qs-btn-dark px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
                            <x-icon name="message-circle" class="w-3.5 h-3.5 text-gold-400" />
                            <span>Message Owner</span>
                        </a>
                    @endif

                    @if($activeContract->status === 'active')
                        <button type="button"
                            data-open-dialog="confirmActionModal"
                            data-form-action="{{ route('tenant.contract.renewal', $activeContract->id) }}"
                            data-dialog-method="POST"
                            data-dialog-badge="{{ $activeContract->contract_number }}"
                            data-dialog-title="Request lease contract renewal?"
                            data-dialog-subtitle="Your landlord will be notified to issue an updated boarding contract term."
                            data-dialog-confirm-label="Yes, Request Renewal"
                            data-dialog-confirm-variant="gold"
                            class="qs-btn-gold px-4 py-2 rounded-full text-xs">
                            Request Renewal
                        </button>
                    @endif

                    @if(!$activeContract->move_out_notice_at)
                        <button type="button"
                            data-open-dialog="tenantMoveOutModal"
                            class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
                            <x-icon name="log-out" class="w-3.5 h-3.5 text-danger-600" />
                            <span>Submit Move-Out Notice</span>
                        </button>
                    @endif
                </div>
            </div>

            @if($activeContract->move_out_notice_at)
                <div class="p-4 rounded-2xl bg-gold-50 border border-gold-200 text-xs text-charcoal-800">
                    <strong>Move-Out Notice Submitted ({{ $activeContract->move_out_notice_at->format('M j, Y') }}):</strong> {{ $activeContract->move_out_reason }}
                </div>
            @endif
        </section>

        @if(!$activeContract->move_out_notice_at)
            <dialog id="tenantMoveOutModal" class="qs-dialog" closedby="any" aria-labelledby="tenantMoveOutModalTitle">
                <div class="p-6 sm:p-7 space-y-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-danger-50 border border-danger-200 text-danger-600 flex items-center justify-center shrink-0">
                                <x-icon name="log-out" class="w-5 h-5" />
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">{{ $activeContract->contract_number }}</span>
                                <h2 id="tenantMoveOutModalTitle" class="font-display text-lg font-extrabold text-charcoal-900 mt-1">Planning to Move Out?</h2>
                                <p class="text-xs text-taupe-500 mt-0.5">Notify your boarding house owner of your target departure date so deposit settlement can be scheduled.</p>
                            </div>
                        </div>
                        <button type="button" data-close-dialog aria-label="Close move-out modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                            <x-icon name="x" class="w-4 h-4" />
                        </button>
                    </div>
                    <form method="POST" action="{{ route('tenant.contract.move_out_notice', $activeContract->id) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="move-out-reason" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Target Move-Out Date &amp; Reason</label>
                            <textarea id="move-out-reason" name="move_out_reason" rows="3" required maxlength="500" placeholder="e.g. Moving out on June 30, 2026 after semester finals..." class="qs-input"></textarea>
                        </div>
                        <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                            <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-danger-600 hover:bg-danger-700 text-white text-sm font-bold shadow-sm min-h-[42px]">Send Move-Out Notice</button>
                        </div>
                    </form>
                </div>
            </dialog>
        @endif
    @else
        <div class="qs-card p-10 text-center space-y-3">
            <x-icon name="file-text" class="w-8 h-8 text-taupe-400 mx-auto" />
            <h2 class="text-lg font-bold text-charcoal-900">No active rental contract yet</h2>
            <p class="text-sm text-taupe-500">Once a landlord assigns you to a bedspace and activates your lease agreement, it appears here.</p>
            <a href="{{ route('renter.dashboard') }}" class="qs-btn-gold inline-flex px-5 py-2.5 rounded-full text-xs">Browse Boarding Houses</a>
        </div>
    @endif

    @if($pastContracts->isNotEmpty())
        <section class="qs-card p-5 sm:p-6 space-y-3">
            <h3 class="font-bold text-base text-charcoal-900">Past Rental History</h3>
            <div class="space-y-2.5">
                @foreach($pastContracts as $past)
                    <div class="p-3.5 rounded-xl bg-ivory-100 border border-beige-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div>
                            <span class="font-mono font-bold text-charcoal-900">{{ $past->contract_number }}</span>
                            &bull; {{ $past->property?->title }} ({{ $past->room?->room_number }})
                            &bull; {{ $past->start_date->format('M Y') }} &ndash; {{ ($past->ended_at ?? $past->end_date)->format('M Y') }}
                        </div>
                        <x-status-badge :type="$past->status" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
