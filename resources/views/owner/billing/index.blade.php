@extends('layouts.owner')

@section('title', 'Billing & Rent Collection — QuickStay')
@section('page-title', 'Billing, Invoices & Rent Collection')

@section('topbar-actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('owner.balances.index') }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="wallet" class="w-3.5 h-3.5 text-gold-600" />
            <span>Outstanding Balances</span>
        </a>
        <a href="{{ route('owner.settings') }}" class="qs-btn-dark px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="settings" class="w-3.5 h-3.5 text-gold-400" />
            <span>Billing Schedule</span>
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-8">
    {{-- KPI Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="qs-card p-5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Confirmed Rent Collected</div>
            <div class="font-mono text-2xl font-extrabold text-success-700 mt-1">₱{{ number_format((float) $collectedTotal, 2) }}</div>
            <div class="text-xs text-taupe-500 mt-0.5">Verified owner &amp; manual payments only</div>
        </div>
        <div class="qs-card p-5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Open Receivables (Filtered)</div>
            <div class="font-mono text-2xl font-extrabold text-charcoal-900 mt-1">₱{{ number_format((float) $outstandingTotal, 2) }}</div>
            <div class="text-xs text-taupe-500 mt-0.5">Includes partial balances still owed</div>
        </div>
        <div class="qs-card p-5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Overdue Balances</div>
            <div class="font-mono text-2xl font-extrabold text-danger-600 mt-1">₱{{ number_format((float) $overdueTotal, 2) }}</div>
            <div class="text-xs text-danger-700 font-semibold mt-0.5">{{ $pendingPayments->count() }} proof(s) awaiting review</div>
        </div>
    </div>

    {{-- Generate Monthly Invoices & Custom Statement Builder --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <form method="POST" action="{{ route('owner.invoices.generate') }}" class="lg:col-span-5 qs-card p-6 space-y-4">
            @csrf
            <div>
                <h2 class="font-display text-lg font-extrabold text-charcoal-900">Generate Monthly Rent Invoices</h2>
                <p class="text-xs text-taupe-500 mt-0.5">Automatically uses contract rates, carries forward previous unpaid balances, and prevents duplicates.</p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Month</label>
                    <select name="month" class="qs-input text-xs">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @selected((int) $month === $m)>{{ \Carbon\Carbon::createFromDate(2026, $m, 1)->format('F') }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Year</label>
                    <input type="number" name="year" value="{{ $year }}" min="2024" max="2035" class="qs-input text-xs font-mono">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Boarding House Scope</label>
                <select name="property_id" class="qs-input text-xs">
                    <option value="">All My Boarding Houses</option>
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}" @selected((int) $propertyId === $prop->id)>{{ $prop->title }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="qs-btn-gold w-full py-2.5 rounded-full text-xs font-bold">Run Monthly Billing Batch</button>
        </form>

        <form method="POST" action="{{ route('owner.invoices.store') }}" class="lg:col-span-7 qs-card p-6 space-y-4">
            @csrf
            <div>
                <h2 class="font-display text-lg font-extrabold text-charcoal-900">Issue Custom / Utility Statement</h2>
                <p class="text-xs text-taupe-500 mt-0.5">Create an itemized statement with Electricity, Water, Wi-Fi, Maintenance, Discounts, or Advance credit.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Active Tenant Contract</label>
                    <select name="contract_id" required class="qs-input text-xs">
                        @forelse($activeContracts as $ctr)
                            <option value="{{ $ctr->id }}">{{ $ctr->tenant?->name }} — {{ $ctr->property?->title }} ({{ $ctr->room?->room_number }}{{ $ctr->bedspace ? ' • ' . $ctr->bedspace->bed_code : '' }}) • ₱{{ number_format((float) $ctr->monthly_rent, 0) }}</option>
                        @empty
                            <option value="">No active contracts found</option>
                        @endforelse
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Due Date</label>
                    <input type="date" name="due_date" value="{{ now()->addDays(5)->toDateString() }}" required class="qs-input text-xs">
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Period Label</label>
                    <input type="text" name="billing_period" value="{{ now()->format('F Y') }} Extra" required class="qs-input text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Rent (₱)</label>
                    <input type="number" name="rent_amount" step="0.01" min="0" value="0" required class="qs-input text-xs font-mono">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Electricity (₱)</label>
                    <input type="number" name="electricity_charge" step="0.01" min="0" value="0" class="qs-input text-xs font-mono">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Water + Wi-Fi (₱)</label>
                    <input type="number" name="utilities_amount" step="0.01" min="0" value="0" class="qs-input text-xs font-mono">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Discount (₱)</label>
                    <input type="number" name="discount_amount" step="0.01" min="0" value="0" class="qs-input text-xs font-mono">
                </div>
                <div class="sm:col-span-2 flex items-center gap-2">
                    <input type="text" name="notes" placeholder="Statement description or meter notes..." class="qs-input text-xs flex-1">
                    <button type="submit" class="qs-btn-dark px-5 py-2.5 rounded-full text-xs font-bold shrink-0" @disabled($activeContracts->isEmpty())>Issue</button>
                </div>
            </div>
        </form>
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

                        @if($pay->proof_url)
                            <div>
                                <a href="{{ $pay->proof_url }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-gold-700 hover:underline">
                                    <x-icon name="eye" class="w-3.5 h-3.5" />
                                    <span>Inspect Uploaded Payment Screenshot</span>
                                </a>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('owner.payments.verify', $pay->id) }}" class="pt-2 border-t border-beige-100 flex flex-wrap items-center gap-2">
                            @csrf
                            <input type="text" name="notes" placeholder="Optional verification note or rejection reason..." class="qs-input text-xs flex-1 min-w-[160px]">
                            <button type="submit" name="action" value="approve" class="qs-btn-gold px-4 py-2 rounded-full text-xs font-bold">Verify &amp; Credit</button>
                            <button type="submit" name="action" value="reject" class="px-3.5 py-2 rounded-full bg-danger-50 border border-danger-200 text-danger-700 text-xs font-bold hover:bg-danger-100">Reject</button>
                        </form>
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
            <form method="GET" action="{{ route('owner.billing.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search INV or tenant..." class="qs-input text-xs w-44">
                <select name="status" class="qs-input text-xs w-36">
                    <option value="all" @selected(($statusFilter ?? 'all') === 'all')>All Statuses</option>
                    <option value="unpaid" @selected(($statusFilter ?? '') === 'unpaid')>Unpaid</option>
                    <option value="partially_paid" @selected(($statusFilter ?? '') === 'partially_paid')>Partially Paid</option>
                    <option value="pending" @selected(($statusFilter ?? '') === 'pending')>Pending Proof</option>
                    <option value="overdue" @selected(($statusFilter ?? '') === 'overdue')>Overdue</option>
                    <option value="paid" @selected(($statusFilter ?? '') === 'paid')>Paid</option>
                </select>
                <button type="submit" class="qs-btn-dark px-4 py-2 rounded-full text-xs font-bold">Filter</button>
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
                            </td>
                            <td data-label="Actions" class="text-right">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <a href="{{ route('owner.invoices.show', $inv->id) }}" class="qs-btn-cream px-3 py-1 rounded-full text-xs">Open / Collect</a>
                                    @if($rem > 0 && !$inv->carried_into_invoice_id)
                                        <form method="POST" action="{{ route('owner.invoices.remind', $inv->id) }}">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-full border border-beige-200 bg-white text-xs font-semibold hover:bg-cream-100">Remind</button>
                                        </form>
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
@endsection
