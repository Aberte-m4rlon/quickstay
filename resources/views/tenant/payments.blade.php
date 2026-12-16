@extends('layouts.renter')

@section('title', 'Rent Invoices & Payments — QuickStay')
@section('page-title', 'Rent Billing & Payment History')

@section('content')
<div class="space-y-6">
    {{-- Top Billing Balance Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="qs-card p-5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Total Outstanding Balance</div>
            <div class="font-mono text-2xl font-extrabold {{ $outstandingBalance > 0 ? 'text-danger-600' : 'text-success-700' }} mt-1">
                ₱{{ number_format((float) $outstandingBalance, 2) }}
            </div>
            <div class="text-xs text-taupe-500 mt-0.5">Derived from confirmed landlord receipts</div>
        </div>
        <div class="qs-card p-5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Overdue Amount</div>
            <div class="font-mono text-2xl font-extrabold {{ ($overdueAmount ?? 0) > 0 ? 'text-danger-700' : 'text-charcoal-900' }} mt-1">
                ₱{{ number_format((float) ($overdueAmount ?? 0), 2) }}
            </div>
            <div class="text-xs text-taupe-500 mt-0.5">All dates shown in Philippine Time (PHT)</div>
        </div>
        <div class="qs-card p-5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Next Scheduled Due Date</div>
            <div class="font-display text-lg font-extrabold text-charcoal-900 mt-1">
                {{ $nextDueInvoice?->due_date?->format('M j, Y') ?? 'All Caught Up' }}
            </div>
            <div class="text-xs text-taupe-500 mt-0.5">{{ $nextDueInvoice ? $nextDueInvoice->invoice_number . ' • ₱' . number_format($nextDueInvoice->remainingBalance(), 2) : 'No open statements' }}</div>
        </div>
    </div>

    {{-- Invoices List --}}
    <section class="space-y-3">
        <h2 class="font-display text-lg font-extrabold text-charcoal-900">Monthly Rent Statements</h2>
        <div class="space-y-4">
            @forelse($invoices as $inv)
                @php $rem = $inv->remainingBalance(); @endphp
                <article class="qs-card p-5 sm:p-6 space-y-4">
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

                    @if($rem > 0 && !$inv->carried_into_invoice_id && $inv->status !== 'cancelled')
                        <form method="POST" action="{{ route('tenant.invoices.pay', $inv->id) }}" enctype="multipart/form-data" class="pt-3 border-t border-beige-100 grid grid-cols-1 sm:grid-cols-5 gap-2.5 items-end">
                            @csrf
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">Amount (₱)</label>
                                <input type="number" name="amount" step="0.01" min="1" max="{{ $rem }}" value="{{ $rem }}" required class="qs-input text-xs font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">Method</label>
                                <select name="method" class="qs-input text-xs">
                                    <option value="gcash">GCash</option>
                                    <option value="maya">Maya</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="cash">Cash</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">Reference #</label>
                                <input type="text" name="reference_number" required placeholder="GCash / Ref No." class="qs-input text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">Proof Image</label>
                                <input type="file" name="proof" accept="image/*" data-image-optimize data-max-dimension="1400" data-max-kb="550" class="text-[11px] w-full text-taupe-600">
                            </div>
                            <button type="submit" class="qs-btn-gold py-2.5 rounded-xl text-xs font-bold">Submit Proof</button>
                        </form>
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
            <table class="qs-table qs-table-responsive text-sm">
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
@endsection
