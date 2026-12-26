@extends('layouts.renter')

@section('title', 'Rent Invoices & Payments — QuickStay')
@section('page-title', 'Rent Billing & Payment History')

@section('content')
<div class="space-y-6">
    {{-- Top Billing Balance Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-taupe-500">Outstanding</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold {{ $outstandingBalance > 0 ? 'text-danger-600' : 'text-success-700' }} mt-1 whitespace-nowrap tabular-nums">
                ₱{{ number_format((float) $outstandingBalance, 2) }}
            </div>
            <div class="text-[11px] sm:text-xs text-taupe-500 mt-0.5">Derived from receipts</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-taupe-500">Overdue Due</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold {{ ($overdueAmount ?? 0) > 0 ? 'text-danger-700' : 'text-charcoal-900' }} mt-1 whitespace-nowrap tabular-nums">
                ₱{{ number_format((float) ($overdueAmount ?? 0), 2) }}
            </div>
            <div class="text-[11px] sm:text-xs text-taupe-500 mt-0.5">Philippine Time (PHT)</div>
        </div>
        <div class="col-span-2 sm:col-span-1 qs-card p-4 sm:p-5 min-w-0 flex sm:block items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-taupe-500">Next Scheduled Due</div>
                <div class="font-display text-base sm:text-lg font-extrabold text-charcoal-900 mt-0.5">
                    {{ $nextDueInvoice?->due_date?->format('M j, Y') ?? 'All Caught Up' }}
                </div>
            </div>
            <div class="text-xs text-taupe-500 sm:mt-0.5 shrink-0 text-right sm:text-left font-mono">{{ $nextDueInvoice ? $nextDueInvoice->invoice_number . ' • ₱' . number_format($nextDueInvoice->remainingBalance(), 2) : 'No open statements' }}</div>
        </div>
    </div>

    {{-- Invoices List --}}
    <section class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <h2 class="font-display text-lg font-extrabold text-charcoal-900">
                Monthly Rent Statements (<span data-filter-count="tenant-invoices">{{ $invoices->count() }}</span>)
            </h2>
        </div>

        @if($invoices->isNotEmpty())
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div data-filter-group="tenant-invoices" class="qs-pill-scroll gap-2 sm:flex-wrap pb-1 sm:pb-0" role="group" aria-label="Filter rent statements">
                    <button type="button" data-filter-value="all" aria-pressed="true" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-charcoal-900 text-ivory-100 border-charcoal-900 transition active:scale-95">All</button>
                    <button type="button" data-filter-value="open" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Open / Unpaid</button>
                    <button type="button" data-filter-value="partially_paid" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Partially Paid</button>
                    <button type="button" data-filter-value="overdue" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Overdue</button>
                    <button type="button" data-filter-value="paid" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Paid</button>
                </div>
                <div class="relative w-full md:w-64">
                    <x-icon name="search" class="w-3.5 h-3.5 text-taupe-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="search" data-filter-search="tenant-invoices" placeholder="Search statement, house, INV..."
                        class="w-full min-h-[36px] pl-8 pr-3 py-1.5 rounded-full border border-beige-200 bg-white text-xs text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                </div>
            </div>
            <div data-filter-empty="tenant-invoices" class="hidden qs-card p-8 text-center text-sm text-taupe-500">
                No rent statements match your filter.
            </div>
        @endif

        <div data-filter-list="tenant-invoices" class="space-y-4">
            @forelse($invoices as $inv)
                @php
                    $rem = $inv->remainingBalance();
                    $invTags = strtolower((string) $inv->status) . ($rem > 0 ? ' open' : '');
                @endphp
                <article data-filter-item="tenant-invoices" data-filter-tags="{{ $invTags }}" class="qs-card p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-beige-100 pb-3.5">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold text-gold-700">{{ $inv->invoice_number }}</span>
                                <x-status-badge :type="$inv->status" />
                                @if($inv->carried_into_invoice_id)
                                    <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[10px] font-semibold text-taupe-600">Carried Forward</span>
                                @endif
                            </div>
                            <h3 class="font-display text-lg font-extrabold text-charcoal-900 mt-1">{{ $inv->billing_period }} &bull; {{ $inv->property?->title }}</h3>
                            <div class="text-xs text-taupe-500">Due {{ $inv->due_date?->format('M j, Y') }} (PHT) &bull; {{ $inv->room?->room_number }} {{ $inv->bedspace ? '• ' . $inv->bedspace->bed_code : '' }}</div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('tenant.invoices.show', $inv->id) }}" class="qs-btn-cream px-3.5 py-1.5 rounded-full text-xs">View Breakdown</a>
                            <a href="{{ route('tenant.invoices.print', $inv->id) }}" target="_blank" class="px-3 py-1.5 rounded-full border border-beige-200 bg-white text-xs font-semibold">Print / PDF</a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                            <div class="text-taupe-500">Previous Bal</div>
                            <div class="font-mono font-bold">₱{{ number_format((float) $inv->previous_balance, 2) }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                            <div class="text-taupe-500">Total Billed</div>
                            <div class="font-mono font-bold">₱{{ number_format((float) $inv->total_amount, 2) }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-success-50 border border-success-200">
                            <div class="text-success-700">Confirmed Paid</div>
                            <div class="font-mono font-bold text-success-800">₱{{ number_format((float) $inv->paid_amount, 2) }}</div>
                        </div>
                        <div class="p-3 rounded-xl {{ $rem > 0 ? 'bg-danger-50 border-danger-200' : 'bg-ivory-100 border-beige-200' }}">
                            <div class="{{ $rem > 0 ? 'text-danger-700' : 'text-taupe-500' }}">Remaining Due</div>
                            <div class="font-mono font-extrabold {{ $rem > 0 ? 'text-danger-700' : 'text-charcoal-900' }}">₱{{ number_format($rem, 2) }}</div>
                        </div>
                    </div>

                    @if($rem > 0 && !$inv->carried_into_invoice_id && !in_array($inv->status, ['cancelled', 'refunded'], true))
                        @php
                            $payInstr = ($paymentInstructionsMap ?? [])[(int) $inv->owner_id . ':' . (int) $inv->property_id] ?? '';
                        @endphp
                        <div class="pt-3 border-t border-beige-100 flex flex-wrap items-center justify-between gap-3">
                            <span class="text-xs text-taupe-500 max-w-xl">
                                {{ $payInstr !== '' ? $payInstr : 'Ready to settle? Submit GCash, Maya, Bank Transfer, or Cash proof for landlord verification.' }}
                            </span>
                            <button type="button"
                                data-open-dialog="tenantPayInvoiceModal"
                                data-form-action="{{ route('tenant.invoices.pay', $inv->id) }}"
                                data-dialog-badge="{{ $inv->invoice_number }}"
                                data-dialog-title="Pay {{ $inv->billing_period }}"
                                data-dialog-subtitle="{{ $inv->property?->title }} • Remaining: ₱{{ number_format($rem, 2) }}{{ $payInstr !== '' ? ' • ' . \Illuminate\Support\Str::limit($payInstr, 90) : '' }}"
                                data-dialog-values="{{ json_encode(["amount" => number_format($rem, 2, ".", "")]) }}"
                                data-dialog-max="{{ json_encode(["amount" => number_format($rem, 2, ".", "")]) }}"
                                class="qs-shine qs-btn-gold px-5 py-2 rounded-full text-xs font-bold inline-flex items-center gap-1.5 shadow-sm shrink-0">
                                <x-icon name="wallet" class="w-3.5 h-3.5" />
                                <span>Pay Rent / Submit Proof</span>
                            </button>
                        </div>
                    @endif
                </article>
            @empty
                <div class="qs-card p-10 text-center text-sm text-taupe-500">No rent statements have been issued to your account yet.</div>
            @endforelse
        </div>
    </section>

    {{-- Verified & Pending Payment History --}}
    <section class="space-y-3">
        <h2 class="font-display text-lg font-extrabold text-charcoal-900">Payment History &amp; Receipts</h2>
        <div class="qs-table-wrap shadow-soft">
            <table class="qs-table qs-table-responsive text-sm" data-sortable-table>
                <thead>
                    <tr><th>Receipt #</th><th>Statement</th><th>Method &amp; Ref</th><th>Amount</th><th>Status</th><th>Date</th><th class="text-right">Receipt</th></tr>
                </thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <th scope="row" class="text-left font-mono text-xs font-bold">{{ $pay->receipt_number }}</th>
                            <td class="font-mono text-xs">{{ $pay->invoice?->invoice_number ?? 'Direct' }}</td>
                            <td class="text-xs">{{ strtoupper($pay->method) }} {{ $pay->reference_number ? '• ' . $pay->reference_number : '' }}</td>
                            <td class="font-mono font-bold">₱{{ number_format((float) $pay->amount, 2) }}</td>
                            <td><x-status-badge :type="$pay->status" /></td>
                            <td class="text-xs">{{ ($pay->paid_at ?? $pay->created_at)?->format('M j, Y') }}</td>
                            <td class="text-right"><a href="{{ route('tenant.receipts.show', $pay->id) }}" target="_blank" class="qs-btn-cream px-3 py-1 rounded-full text-xs">View / PDF</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-8 text-taupe-500">No payment receipts logged yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<x-tenant-pay-modal />
@endsection
