@extends('layouts.owner')

@section('title', 'Billing & Rent Collection — QuickStay')
@section('page-title', 'Billing, Invoices & Rent Collection')

@section('topbar-actions')
    <div class="flex flex-wrap items-center gap-2">
        <button type="button" data-open-dialog="generateBillingModal" class="qs-btn-gold px-3.5 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="calendar-clock" class="w-3.5 h-3.5" />
            <span>Generate Batch</span>
        </button>
        <button type="button" data-open-dialog="customInvoiceModal" class="qs-btn-cream px-3.5 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="file-plus" class="w-3.5 h-3.5 text-gold-600" />
            <span>New Statement</span>
        </button>
        <a href="{{ route('owner.balances.index') }}" class="qs-btn-cream px-3.5 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="wallet" class="w-3.5 h-3.5 text-gold-600" />
            <span>Balances</span>
        </a>
        <a href="{{ route('owner.settings') }}" class="qs-btn-dark px-3.5 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="settings" class="w-3.5 h-3.5 text-gold-400" />
            <span>Billing Schedule</span>
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-8">
    {{-- KPI Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Confirmed Rent Collected</div>
            <div class="font-mono text-xl sm:text-2xl font-extrabold text-success-700 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) $collectedTotal, 2) }}</div>
            <div class="text-xs text-taupe-500 mt-0.5">Verified owner &amp; manual payments only</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Open Receivables (Filtered)</div>
            <div class="font-mono text-xl sm:text-2xl font-extrabold text-charcoal-900 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) $outstandingTotal, 2) }}</div>
            <div class="text-xs text-taupe-500 mt-0.5">Includes partial balances still owed</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Overdue Balances</div>
            <div class="font-mono text-xl sm:text-2xl font-extrabold text-danger-600 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) $overdueTotal, 2) }}</div>
            <div class="text-xs text-danger-700 font-semibold mt-0.5">{{ $pendingPayments->count() }} proof(s) awaiting review</div>
        </div>
    </div>

    {{-- Quick Actions for Monthly Batch & Custom Statement --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="qs-card p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 border-gold-200 bg-cream-50/70">
            <div class="min-w-0">
                <h2 class="font-display text-base font-extrabold text-charcoal-900">Monthly Rent Billing Batch</h2>
                <p class="text-xs text-taupe-500 mt-0.5">Auto-generate invoices from active contracts and carry forward unpaid balances without duplicates.</p>
            </div>
            <button type="button" data-open-dialog="generateBillingModal" class="qs-btn-gold px-4 py-2.5 rounded-full text-xs font-bold shrink-0 w-full sm:w-auto justify-center inline-flex items-center gap-1.5">
                <x-icon name="calendar-clock" class="w-3.5 h-3.5" />
                <span>Generate Batch</span>
            </button>
        </div>

        <div class="qs-card p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
            <div class="min-w-0">
                <h2 class="font-display text-base font-extrabold text-charcoal-900">Custom / Utility Statement</h2>
                <p class="text-xs text-taupe-500 mt-0.5">Issue an itemized bill with electricity, water, Wi-Fi, maintenance, discounts, or advance credits.</p>
            </div>
            <button type="button" data-open-dialog="customInvoiceModal" class="qs-btn-dark px-4 py-2.5 rounded-full text-xs font-bold shrink-0 w-full sm:w-auto justify-center inline-flex items-center gap-1.5">
                <x-icon name="file-plus" class="w-3.5 h-3.5 text-gold-400" />
                <span>New Statement</span>
            </button>
        </div>
    </div>

    {{-- Pending Tenant Proof Verification Queue --}}
    <section id="pending-verifications" class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-lg font-extrabold text-charcoal-900">Pending Payment Verification ({{ $pendingPayments->count() }})</h2>
            <span class="text-xs text-taupe-500">Pending submissions never reduce confirmed balances until approved</span>
        </div>

        @if($pendingPayments->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($pendingPayments as $pay)
                    <div class="qs-card p-5 space-y-3 border-gold-300">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="font-mono text-xs font-bold text-gold-700">{{ $pay->receipt_number }} &bull; {{ $pay->invoice?->invoice_number }}</div>
                                <div class="font-bold text-base text-charcoal-900">{{ $pay->tenant?->name }}</div>
                                <div class="text-xs text-taupe-500">{{ $pay->property?->title }} &bull; {{ strtoupper($pay->method) }} Ref: <strong class="font-mono text-charcoal-900">{{ $pay->reference_number }}</strong></div>
                            </div>
                            <div class="font-mono text-lg font-extrabold text-charcoal-900">₱{{ number_format((float) $pay->amount, 2) }}</div>
                        </div>

                        <div class="pt-2 border-t border-beige-100 flex flex-wrap items-center justify-between gap-2.5">
                            @if($pay->proof_url)
                                <button type="button"
                                    data-open-dialog="imagePreviewModal"
                                    data-dialog-title="Payment Proof · #{{ $pay->id }}"
                                    data-dialog-image="{{ $pay->proof_url }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-bold text-gold-700 hover:text-gold-800 px-3 py-1.5 rounded-full bg-cream-100 border border-beige-200 transition">
                                    <x-icon name="eye" class="w-3.5 h-3.5" />
                                    <span>View Screenshot</span>
                                </button>
                            @else
                                <span class="text-xs text-taupe-500">No screenshot attached</span>
                            @endif

                            <button type="button"
                                data-open-dialog="ownerVerifyPaymentModal"
                                data-dialog-action="{{ route('owner.payments.verify', $pay->id) }}"
                                data-dialog-badge="Payment #{{ $pay->id }}"
                                data-dialog-title="Verify Tenant Payment Proof"
                                data-dialog-subtitle="Amount submitted: ₱{{ number_format((float) ($pay->amount ?? 0), 2) }}{{ $pay->reference_number ? ' · Ref: ' . $pay->reference_number : '' }}"
                                class="qs-btn-gold px-4 py-2 rounded-full text-xs font-bold inline-flex items-center gap-1.5">
                                <x-icon name="shield-check" class="w-3.5 h-3.5" />
                                <span>Review &amp; Verify</span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="qs-card p-6 text-xs text-taupe-500">No pending tenant payment proofs right now.</div>
        @endif
    </section>

    {{-- Filterable Rent Invoices Table --}}
    <section class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="font-display text-lg font-extrabold text-charcoal-900">Rent Invoices Ledger</h2>
            <form method="GET" action="{{ route('owner.billing.index') }}" class="grid grid-cols-1 sm:flex sm:flex-wrap items-center gap-2 w-full sm:w-auto">
                <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search INV or tenant..." class="qs-input text-xs w-full sm:w-44">
                <div class="flex items-center gap-2">
                    <select name="status" class="qs-input text-xs flex-1 sm:w-36">
                        <option value="all" @selected(($statusFilter ?? 'all') === 'all')>All Statuses</option>
                        <option value="unpaid" @selected(($statusFilter ?? '') === 'unpaid')>Unpaid</option>
                        <option value="partially_paid" @selected(($statusFilter ?? '') === 'partially_paid')>Partially Paid</option>
                        <option value="pending" @selected(($statusFilter ?? '') === 'pending')>Pending Proof</option>
                        <option value="overdue" @selected(($statusFilter ?? '') === 'overdue')>Overdue</option>
                        <option value="paid" @selected(($statusFilter ?? '') === 'paid')>Paid</option>
                    </select>
                    <button type="submit" class="qs-btn-dark px-4 py-2 rounded-full text-xs font-bold shrink-0">Filter</button>
                </div>
            </form>
        </div>

        <div class="qs-table-wrap shadow-soft">
            <table class="qs-table qs-table-responsive text-sm">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Tenant &amp; House</th>
                        <th>Period &amp; Due</th>
                        <th>Total Due</th>
                        <th>Paid</th>
                        <th>Remaining</th>
                        <th>Status</th>
                        <th class="text-right">Collect &amp; Manage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        @php $rem = $inv->remainingBalance(); @endphp
                        <tr>
                            <th scope="row" class="text-left font-mono text-xs font-bold">
                                <a href="{{ route('owner.invoices.show', $inv->id) }}" class="hover:text-gold-700 underline">{{ $inv->invoice_number }}</a>
                            </th>
                            <td data-label="Tenant">
                                <div class="font-bold text-charcoal-900">{{ $inv->tenant?->name }}</div>
                                <div class="text-xs text-taupe-500">{{ $inv->property?->title }} {{ $inv->room ? '• ' . $inv->room->room_number : '' }}</div>
                            </td>
                            <td data-label="Period" class="text-xs">
                                <div class="font-semibold">{{ $inv->billing_period }}</div>
                                <div class="text-taupe-500">Due {{ $inv->due_date?->format('M j, Y') }}</div>
                            </td>
                            <td data-label="Total" class="font-mono font-bold">
                                ₱{{ number_format((float) $inv->total_amount, 2) }}
                                @if((float) $inv->previous_balance > 0)
                                    <span class="block text-[10px] text-taupe-500 font-sans">Incl. ₱{{ number_format((float) $inv->previous_balance, 0) }} prev</span>
                                @endif
                            </td>
                            <td data-label="Paid" class="font-mono font-bold text-success-700">₱{{ number_format((float) $inv->paid_amount, 2) }}</td>
                            <td data-label="Remaining" class="font-mono font-extrabold {{ $rem > 0 ? 'text-danger-600' : 'text-success-700' }}">₱{{ number_format($rem, 2) }}</td>
                            <td data-label="Status">
                                <x-status-badge :type="$inv->status" />
                                @if($inv->carried_into_invoice_id)
                                    <span class="block text-[10px] text-taupe-500 mt-0.5">Rolled forward</span>
                                @endif
                            </td>
                            <td data-label="Actions" class="text-right">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    @if($rem > 0 && !$inv->carried_into_invoice_id && !in_array($inv->status, ['cancelled', 'refunded'], true))
                                        <button type="button"
                                            data-open-dialog="ownerCollectPaymentModal"
                                            data-dialog-action="{{ route('owner.invoices.manual_payment', $inv->id) }}"
                                            data-dialog-badge="{{ $inv->invoice_number ?? ('INV #' . $inv->id) }}"
                                            data-dialog-title="Record Payment · {{ $inv->tenant->name ?? ($inv->tenant->full_name ?? 'Tenant') }}"
                                            data-dialog-subtitle="Remaining balance: ₱{{ number_format((float) $rem, 2) }}"
                                            data-dialog-values="{{ json_encode(["amount" => round((float) $rem, 2)]) }}"
                                            data-dialog-max="{{ json_encode(["amount" => round((float) $rem, 2)]) }}"
                                            class="qs-btn-gold px-3 py-1 rounded-full text-xs">
                                            Collect Pay
                                        </button>
                                    @endif
                                    <a href="{{ route('owner.invoices.show', $inv->id) }}" class="qs-btn-cream px-3 py-1 rounded-full text-xs">Statement</a>
                                    @if($rem > 0 && !$inv->carried_into_invoice_id)
                                        <button type="button"
                                            data-open-dialog="confirmActionModal"
                                            data-dialog-action="{{ route('owner.invoices.remind', $inv->id) }}"
                                            data-dialog-method="POST"
                                            data-dialog-badge="Payment Reminder"
                                            data-dialog-title="Send rent reminder for {{ $inv->invoice_number ?? ('INV #' . $inv->id) }}?"
                                            data-dialog-subtitle="An in-app and email reminder will be sent to the tenant for the remaining ₱{{ number_format((float) $rem, 2) }} balance."
                                            data-dialog-confirm-label="Send Reminder"
                                            data-dialog-confirm-variant="gold"
                                            class="px-2.5 py-1 rounded-full border border-beige-200 bg-white text-xs font-semibold hover:bg-cream-100">
                                            Remind
                                        </button>
                                    @endif
                                    <a href="{{ route('owner.invoices.print', $inv->id) }}" target="_blank" class="px-2.5 py-1 rounded-full border border-beige-200 bg-white text-xs font-semibold">PDF</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-10 text-taupe-500">No invoices match the selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<dialog id="ownerVerifyPaymentModal" class="qs-dialog" closedby="any" aria-labelledby="ownerVerifyModalTitle">
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="shield-check" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span data-dialog-badge-target class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Payment Verification</span>
                    <h2 id="ownerVerifyModalTitle" data-dialog-title-target class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Verify Tenant Payment Proof</h2>
                    <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5">Confirming credits the tenant invoice balance and issues an official receipt.</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close verification modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <form method="POST" action="{{ old('_form_action') }}" class="space-y-4">
            @csrf
            <div>
                <label for="ovp-notes" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Verification Note or Rejection Reason</label>
                <textarea id="ovp-notes" name="notes" rows="3" placeholder="Optional confirmation memo or clear explanation if rejecting..." class="qs-input text-sm"></textarea>
            </div>
            <div class="flex flex-wrap items-center justify-end gap-2.5 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" name="action" value="reject" class="px-4 py-2.5 rounded-xl border border-danger-200 bg-danger-50 hover:bg-danger-100 text-danger-700 text-sm font-bold min-h-[42px]">Reject</button>
                <button type="submit" name="action" value="approve" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Verify &amp; Credit</button>
            </div>
        </form>
    </div>
</dialog>

<x-owner-collect-payment-modal />
<x-image-preview-modal />

<dialog id="generateBillingModal" class="qs-dialog" closedby="any" aria-labelledby="generateBillingTitle" @if(old('_modal') === 'generateBillingModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="calendar-clock" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Automated Batch</span>
                    <h2 id="generateBillingTitle" class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Generate Monthly Rent Invoices</h2>
                    <p class="text-xs text-taupe-500 mt-0.5">Uses contract rates, carries forward unpaid balances, and skips duplicate periods.</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close monthly batch modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        @if(old('_modal') === 'generateBillingModal' && $errors->any())
            <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('owner.invoices.generate') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="generateBillingModal">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="gb-month" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Billing Month</label>
                    <select id="gb-month" name="month" class="qs-input">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @selected((int) old('month', $month) === $m)>{{ \Carbon\Carbon::createFromDate(2026, $m, 1)->format('F') }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label for="gb-year" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Year</label>
                    <input id="gb-year" type="number" name="year" value="{{ old('year', $year) }}" min="2024" max="2035" class="qs-input font-mono">
                </div>
            </div>
            <div>
                <label for="gb-prop" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Boarding House Scope</label>
                <select id="gb-prop" name="property_id" class="qs-input">
                    <option value="">All My Boarding Houses</option>
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}" @selected((int) old('property_id', $propertyId) === $prop->id)>{{ $prop->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Run Monthly Billing Batch</button>
            </div>
        </form>
    </div>
</dialog>

<dialog id="customInvoiceModal" class="qs-dialog qs-dialog-lg" closedby="any" aria-labelledby="customInvoiceTitle" @if(old('_modal') === 'customInvoiceModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-charcoal-900 text-gold-400 flex items-center justify-center shrink-0">
                    <x-icon name="file-plus" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Custom Statement</span>
                    <h2 id="customInvoiceTitle" class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Issue Custom / Utility Statement</h2>
                    <p class="text-xs text-taupe-500 mt-0.5">Create an itemized bill with rent, electricity, water, Wi-Fi, maintenance, or discounts.</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close custom statement modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        @if(old('_modal') === 'customInvoiceModal' && $errors->any())
            <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('owner.invoices.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="customInvoiceModal">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div class="sm:col-span-2">
                    <label for="ci-contract" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Active Tenant Contract</label>
                    <select id="ci-contract" name="contract_id" required class="qs-input text-xs">
                        @forelse($activeContracts as $ctr)
                            <option value="{{ $ctr->id }}" @selected((int) old('contract_id') === $ctr->id)>{{ $ctr->tenant?->name }} — {{ $ctr->property?->title }} ({{ $ctr->room?->room_number }}{{ $ctr->bedspace ? ' • ' . $ctr->bedspace->bed_code : '' }}) • ₱{{ number_format((float) $ctr->monthly_rent, 0) }}</option>
                        @empty
                            <option value="">No active contracts found</option>
                        @endforelse
                    </select>
                </div>
                <div>
                    <label for="ci-due" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Due Date</label>
                    <input id="ci-due" type="date" name="due_date" value="{{ old('due_date', now()->addDays(5)->toDateString()) }}" required class="qs-input text-xs">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="ci-period" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Period Label</label>
                    <input id="ci-period" type="text" name="billing_period" value="{{ old('billing_period', now()->format('F Y') . ' Extra') }}" required class="qs-input text-xs">
                </div>
                <div>
                    <label for="ci-rent" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Monthly Rent (₱)</label>
                    <input id="ci-rent" type="number" name="rent_amount" step="0.01" min="0" value="{{ old('rent_amount', 0) }}" required class="qs-input text-xs font-mono">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div>
                    <label for="ci-elec" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Electricity (₱)</label>
                    <input id="ci-elec" type="number" name="electricity_charge" step="0.01" min="0" value="{{ old('electricity_charge', 0) }}" class="qs-input text-xs font-mono">
                </div>
                <div>
                    <label for="ci-util" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Water + Wi-Fi (₱)</label>
                    <input id="ci-util" type="number" name="utilities_amount" step="0.01" min="0" value="{{ old('utilities_amount', 0) }}" class="qs-input text-xs font-mono">
                </div>
                <div>
                    <label for="ci-disc" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Discount (₱)</label>
                    <input id="ci-disc" type="number" name="discount_amount" step="0.01" min="0" value="{{ old('discount_amount', 0) }}" class="qs-input text-xs font-mono">
                </div>
            </div>
            <div>
                <label for="ci-notes" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Notes / Meter Breakdown</label>
                <input id="ci-notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Statement description or sub-meter notes..." class="qs-input text-xs">
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="qs-btn-dark px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]" @disabled($activeContracts->isEmpty())>Issue Statement</button>
            </div>
        </form>
    </div>
</dialog>
@endsection
