@extends('layouts.owner')

@section('title', ($record->user?->name ?? 'Tenant') . ' Profile — QuickStay')
@section('page-title', 'Tenant Profile: ' . ($record->user?->name ?? 'Boarder'))

@section('topbar-actions')
    <div class="flex items-center gap-2">
        <form method="POST" action="{{ route('owner.tenants.remind', $record->id) }}">
            @csrf
            <button type="submit" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
                <x-icon name="bell" class="w-3.5 h-3.5 text-gold-600" />
                <span>Send Due Reminder</span>
            </button>
        </form>
        <a href="{{ route('owner.tenants.index') }}" class="qs-btn-dark px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" /><span>All Tenants</span>
        </a>
    </div>
@endsection

@section('content')
@php
    $tabs = [
        'overview' => '1. Overview',
        'rental' => '2. Rental Info',
        'billing' => '3. Billing & Invoices',
        'payments' => '4. Payment History',
        'contract' => '5. Rental Contract',
        'charges' => '6. Additional Charges',
        'notifications' => '7. Notifications',
    ];
    $monthlyRentVal = (float) ($record->monthly_rent ?: ($activeContract?->monthly_rent ?? $record->bedspace?->monthly_rate ?? 0));
@endphp

<div class="space-y-6">
    {{-- Tenant Identity Header & Financial Summary Strip --}}
    <section class="qs-card p-5 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-start gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gold-100 border border-gold-300 text-gold-700 font-display font-extrabold text-xl flex items-center justify-center shrink-0">
                    {{ $record->user?->initials ?? 'T' }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-bold text-gold-700">{{ $record->tenant_code ?? ('TNT-' . $record->id) }}</span>
                        <x-status-badge :type="$record->status" />
                    </div>
                    <h2 class="font-display text-xl sm:text-2xl font-extrabold text-charcoal-900 mt-0.5">{{ $record->user?->name }}</h2>
                    <div class="text-xs text-taupe-600 mt-1 flex flex-wrap gap-x-4 gap-y-1">
                        <span>{{ $record->user?->email }}</span>
                        @if($record->user?->phone)
                            <span>{{ $record->user->phone }}</span>
                        @endif
                        <span>{{ $record->property?->title }} &bull; {{ $record->room?->room_number }} {{ $record->bedspace ? '• ' . $record->bedspace->bed_code : '' }}</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                    <div class="text-[10px] font-bold uppercase text-taupe-500">Monthly Rent</div>
                    <div class="font-mono font-extrabold text-sm text-charcoal-900 mt-0.5">₱{{ number_format($monthlyRentVal, 0) }}</div>
                </div>
                <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                    <div class="text-[10px] font-bold uppercase text-taupe-500">Total Billed</div>
                    <div class="font-mono font-extrabold text-sm text-charcoal-900 mt-0.5">₱{{ number_format($totalDue, 0) }}</div>
                </div>
                <div class="p-3 rounded-xl bg-success-50 border border-success-200">
                    <div class="text-[10px] font-bold uppercase text-success-700">Confirmed Paid</div>
                    <div class="font-mono font-extrabold text-sm text-success-800 mt-0.5">₱{{ number_format($totalPaidConfirmed, 0) }}</div>
                </div>
                <div class="p-3 rounded-xl {{ $totalRemaining > 0 ? 'bg-danger-50 border-danger-200' : 'bg-ivory-100 border-beige-200' }}">
                    <div class="text-[10px] font-bold uppercase {{ $totalRemaining > 0 ? 'text-danger-700' : 'text-taupe-500' }}">Remaining Balance</div>
                    <div class="font-mono font-extrabold text-sm {{ $totalRemaining > 0 ? 'text-danger-700' : 'text-charcoal-900' }} mt-0.5">₱{{ number_format($totalRemaining, 2) }}</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 7-Tab Navigation Strip (Responsive Horizontal Scroll on Mobile) --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        @foreach($tabs as $key => $label)
            <a href="{{ route('owner.tenants.show', ['id' => $record->id, 'tab' => $key]) }}"
               class="shrink-0 whitespace-nowrap px-4 py-2 rounded-full text-xs font-bold border transition {{ $activeTab === $key ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900 shadow-sm' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- TAB 1: OVERVIEW & PROFILE EDIT --}}
    @if($activeTab === 'overview')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form method="POST" action="{{ route('owner.tenants.update', $record->id) }}" class="lg:col-span-7 qs-card p-6 space-y-4">
                @csrf
                @method('PUT')
                <h3 class="font-display text-lg font-extrabold text-charcoal-900">Edit Tenant Information &amp; Status</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Tenant Status</label>
                        <select name="status" class="qs-input">
                            @foreach(['pending', 'active', 'overdue', 'inactive', 'notice_given', 'moved_out'] as $st)
                                <option value="{{ $st }}" @selected($record->status === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Contact Phone</label>
                        <input type="text" name="phone" value="{{ $record->user?->phone }}" class="qs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Emergency Contact Name</label>
                        <input type="text" name="emergency_contact_name" value="{{ $record->emergency_contact_name }}" class="qs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Emergency Phone</label>
                        <input type="text" name="emergency_contact_phone" value="{{ $record->emergency_contact_phone ?: $record->emergency_contact }}" class="qs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">School / Workplace</label>
                        <input type="text" name="school_or_workplace" value="{{ $record->school_or_workplace }}" class="qs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Billing Due Day (1-28)</label>
                        <input type="number" name="due_day" min="1" max="28" value="{{ $record->due_day ?? $activeContract?->due_day ?? 5 }}" class="qs-input font-mono">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Billing &amp; Tenancy Notes</label>
                    <textarea name="notes" rows="3" class="qs-input">{{ $record->notes }}</textarea>
                </div>
                <button type="submit" class="qs-btn-gold px-6 py-2.5 rounded-full text-xs font-bold">Save Tenant Profile</button>
            </form>

            <div class="lg:col-span-5 space-y-4">
                <div class="qs-card p-6 space-y-3">
                    <h3 class="font-display text-lg font-extrabold text-charcoal-900">Deposits &amp; Advance Summary</h3>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex justify-between py-2 border-b border-beige-100">
                            <dt class="text-taupe-500">Security Deposit Held</dt>
                            <dd class="font-mono font-bold text-charcoal-900">₱{{ number_format((float) ($record->security_deposit ?: $activeContract?->security_deposit ?? 0), 2) }}</dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-beige-100">
                            <dt class="text-taupe-500">Initial Advance Payment</dt>
                            <dd class="font-mono font-bold text-charcoal-900">₱{{ number_format((float) ($record->advance_payment ?: $activeContract?->advance_payment ?? 0), 2) }}</dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-beige-100">
                            <dt class="text-taupe-500">Available Advance Credit</dt>
                            <dd class="font-mono font-bold text-success-700">₱{{ number_format((float) $record->advance_balance, 2) }}</dd>
                        </div>
                        <div class="flex justify-between py-2">
                            <dt class="text-taupe-500">Pending Payment Proof</dt>
                            <dd class="font-mono font-bold text-gold-700">₱{{ number_format($pendingProofSum, 2) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

    {{-- TAB 2: RENTAL INFORMATION --}}
    @elseif($activeTab === 'rental')
        <section class="qs-card p-6 space-y-4">
            <h3 class="font-display text-lg font-extrabold text-charcoal-900">Assigned Unit &amp; Stay Timeline</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                    <dt class="text-xs text-taupe-500">Assigned Boarding House</dt>
                    <dd class="font-bold text-charcoal-900 mt-1">{{ $record->property?->title }}</dd>
                    <dd class="text-xs text-taupe-500">{{ $record->property?->address }}</dd>
                </div>
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                    <dt class="text-xs text-taupe-500">Room &amp; Bedspace</dt>
                    <dd class="font-bold text-charcoal-900 mt-1">{{ $record->room?->room_number ?? 'N/A' }} ({{ $record->room?->roomTypeLabel() ?? '' }})</dd>
                    <dd class="text-xs text-gold-700 font-semibold">{{ $record->bedspace?->bed_code ?? 'Whole Room' }}</dd>
                </div>
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                    <dt class="text-xs text-taupe-500">Move-In &amp; Expected Move-Out</dt>
                    <dd class="font-bold text-charcoal-900 mt-1">{{ $record->move_in_date?->format('M j, Y') ?? 'N/A' }}</dd>
                    <dd class="text-xs text-taupe-500">Until {{ $record->expected_move_out_date?->format('M j, Y') ?? 'Open' }}</dd>
                </div>
            </dl>
        </section>

    {{-- TAB 3: BILLING & INVOICES --}}
    @elseif($activeTab === 'billing')
        <div class="space-y-4">
            @if($activeContract && in_array($activeContract->status, ['active', 'pending_renewal'], true))
                <div class="qs-card p-5 flex flex-wrap items-center justify-between gap-4 border-gold-200 bg-cream-50/70">
                    <div class="min-w-0">
                        <h4 class="font-display text-base font-extrabold text-charcoal-900">Issue Custom / Extra Statement</h4>
                        <p class="text-xs text-taupe-500 mt-0.5">Generate an itemized rent or utility invoice for active contract <span class="font-mono font-semibold text-charcoal-800">{{ $activeContract->contract_number }}</span>.</p>
                    </div>
                    <button type="button" data-open-dialog="tenantCustomInvoiceModal" class="qs-btn-gold px-4 py-2.5 rounded-full text-xs font-bold shrink-0 inline-flex items-center gap-1.5">
                        <x-icon name="file-plus" class="w-3.5 h-3.5" />
                        <span>Issue Invoice</span>
                    </button>
                </div>
            @endif

            <div class="qs-table-wrap shadow-soft">
                <table class="qs-table qs-table-responsive text-sm">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Period &amp; Due Date</th>
                            <th>Prev Bal</th>
                            <th>Rent &amp; Charges</th>
                            <th>Paid</th>
                            <th>Remaining</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $inv)
                            <tr>
                                <th scope="row" class="text-left font-mono text-xs font-bold">{{ $inv->invoice_number }}</th>
                                <td data-label="Period">
                                    <div class="font-semibold">{{ $inv->billing_period }}</div>
                                    <div class="text-xs text-taupe-500">Due {{ $inv->due_date?->format('M j, Y') }}</div>
                                </td>
                                <td data-label="Previous" class="font-mono text-xs">₱{{ number_format((float) $inv->previous_balance, 2) }}</td>
                                <td data-label="Total" class="font-mono font-bold">₱{{ number_format((float) $inv->total_amount, 2) }}</td>
                                <td data-label="Paid" class="font-mono text-success-700 font-bold">₱{{ number_format((float) $inv->paid_amount, 2) }}</td>
                                <td data-label="Remaining" class="font-mono font-bold {{ $inv->remainingBalance() > 0 ? 'text-danger-600' : 'text-charcoal-900' }}">₱{{ number_format($inv->remainingBalance(), 2) }}</td>
                                <td data-label="Status">
                                    <x-status-badge :type="$inv->status" />
                                    @if($inv->carried_into_invoice_id)
                                        <span class="block text-[10px] text-taupe-500 mt-0.5">Rolled forward</span>
                                    @endif
                                </td>
                                <td data-label="Actions" class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($inv->remainingBalance() > 0 && !$inv->carried_into_invoice_id && !in_array($inv->status, ['cancelled', 'refunded'], true))
                                            <button type="button"
                                                data-open-dialog="ownerCollectPaymentModal"
                                                data-dialog-action="{{ route('owner.invoices.manual_payment', $inv->id) }}"
                                                data-dialog-badge="{{ $inv->invoice_number }}"
                                                data-dialog-title="Record Payment · {{ $record->user?->name ?? 'Tenant' }}"
                                                data-dialog-subtitle="Remaining balance: ₱{{ number_format($inv->remainingBalance(), 2) }}"
                                                data-dialog-values="{{ json_encode(["amount" => round((float) $inv->remainingBalance(), 2)]) }}"
                                                data-dialog-max="{{ json_encode(["amount" => round((float) $inv->remainingBalance(), 2)]) }}"
                                                class="qs-btn-gold px-3 py-1 rounded-full text-xs">
                                                Collect Pay
                                            </button>
                                        @endif
                                        <a href="{{ route('owner.invoices.show', $inv->id) }}" class="qs-btn-cream px-3 py-1 rounded-full text-xs">Details</a>
                                        <a href="{{ route('owner.invoices.print', $inv->id) }}" target="_blank" class="px-2.5 py-1 rounded-full border border-beige-200 bg-white text-xs font-semibold">PDF</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-8 text-taupe-500">No invoices generated for this tenant yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- TAB 4: PAYMENT HISTORY --}}
    @elseif($activeTab === 'payments')
        <div class="qs-table-wrap shadow-soft">
            <table class="qs-table qs-table-responsive text-sm">
                <thead>
                    <tr>
                        <th>Receipt #</th>
                        <th>Invoice</th>
                        <th>Date</th>
                        <th>Method &amp; Ref</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th class="text-right">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <th scope="row" class="text-left font-mono text-xs font-bold">{{ $pay->receipt_number }}</th>
                            <td data-label="Invoice" class="font-mono text-xs">{{ $pay->invoice?->invoice_number ?? 'Direct' }}</td>
                            <td data-label="Date" class="text-xs text-taupe-600">{{ ($pay->paid_at ?? $pay->created_at)?->format('M j, Y g:i A') }}</td>
                            <td data-label="Method" class="text-xs">{{ strtoupper($pay->method) }} {{ $pay->reference_number ? '• ' . $pay->reference_number : '' }}</td>
                            <td data-label="Amount" class="font-mono font-bold text-charcoal-900">₱{{ number_format((float) $pay->amount, 2) }}</td>
                            <td data-label="Status"><x-status-badge :type="$pay->status" /></td>
                            <td data-label="Receipt" class="text-right">
                                <a href="{{ route('owner.receipts.show', $pay->id) }}" target="_blank" class="qs-btn-cream px-3 py-1 rounded-full text-xs">View Receipt</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-8 text-taupe-500">No payment transactions recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    {{-- TAB 5: RENTAL CONTRACT & MOVE-OUT SETTLEMENT --}}
    @elseif($activeTab === 'contract')
        <div class="space-y-6">
            @foreach($contracts as $ctr)
                <section class="qs-card p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-beige-100 pb-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs font-bold text-gold-700">{{ $ctr->contract_number }}</span>
                                <x-status-badge :type="$ctr->status" />
                            </div>
                            <div class="font-bold text-base text-charcoal-900 mt-0.5">{{ $ctr->start_date->format('M j, Y') }} &ndash; {{ $ctr->end_date->format('M j, Y') }}</div>
                        </div>
                        <a href="{{ route('owner.contracts.show', $ctr->id) }}" target="_blank" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
                            <x-icon name="printer" class="w-3.5 h-3.5 text-gold-600" />
                            <span>Print / PDF Contract</span>
                        </a>
                    </div>

                    @if($ctr->move_out_settlement_notes)
                        <div class="p-4 rounded-2xl bg-cream-50 border border-beige-200 text-xs text-charcoal-800">
                            <strong>Move-Out Settlement Record:</strong> {{ $ctr->move_out_settlement_notes }}
                        </div>
                    @endif

                    @if(in_array($ctr->status, ['active', 'pending_renewal'], true))
                        <div class="pt-3 border-t border-beige-200 flex flex-wrap items-center justify-between gap-3">
                            <p class="text-xs text-taupe-600">
                                Held Deposit: <strong class="font-mono text-charcoal-900">₱{{ number_format((float) $ctr->security_deposit, 2) }}</strong> &bull;
                                Open Balance: <strong class="font-mono text-charcoal-900">₱{{ number_format($totalRemaining, 2) }}</strong>
                            </p>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <button type="button"
                                    data-open-dialog="renewContractModal"
                                    data-dialog-action="{{ route('owner.contracts.renew', $ctr->id) }}"
                                    data-dialog-badge="{{ $ctr->contract_number ?? ('CTR #' . $ctr->id) }}"
                                    data-dialog-title="Renew Rental Contract"
                                    data-dialog-subtitle="Tenant: {{ $record->user?->name ?? 'Tenant' }} · Current rent ₱{{ number_format((float) $ctr->monthly_rent, 2) }}/mo"
                                    data-dialog-values="{{ json_encode(["start_date" => $ctr->end_date?->copy()->addDay()->toDateString() ?? now()->toDateString(), "end_date" => ($ctr->end_date ?? now())->copy()->addMonths(6)->toDateString(), "monthly_rent" => round((float) $ctr->monthly_rent, 2), "due_day" => (int) $ctr->due_day]) }}"
                                    class="qs-btn-dark px-4 py-2 rounded-full text-xs font-bold inline-flex items-center gap-1.5">
                                    <x-icon name="refresh-cw" class="w-3.5 h-3.5 text-gold-400" />
                                    <span>Renew Contract</span>
                                </button>
                                <button type="button"
                                    data-open-dialog="moveOutSettlementModal"
                                    data-dialog-action="{{ route('owner.contracts.settle_move_out', $ctr->id) }}"
                                    data-dialog-badge="Deposit ₱{{ number_format((float) $ctr->security_deposit, 2) }} · Bal ₱{{ number_format($totalRemaining, 2) }}"
                                    data-dialog-title="Process Move-Out &amp; Deposit Settlement"
                                    data-dialog-subtitle="Contract {{ $ctr->contract_number ?? ('#' . $ctr->id) }} · Bedspace availability releases upon settlement"
                                    data-dialog-values="{{ json_encode(["move_out_date" => now()->toDateString(), "final_charges" => 0, "deposit_deductions" => 0]) }}"
                                    class="px-4 py-2 rounded-full bg-danger-600 hover:bg-danger-700 text-white text-xs font-bold inline-flex items-center gap-1.5">
                                    <x-icon name="log-out" class="w-3.5 h-3.5" />
                                    <span>Process Move-Out</span>
                                </button>
                            </div>
                        </div>
                    @endif
                </section>
            @endforeach
        </div>

    {{-- TAB 6: ADDITIONAL CHARGES & ADJUSTMENTS --}}
    @elseif($activeTab === 'charges')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 qs-card p-6 space-y-4 flex flex-col justify-between">
                <div class="space-y-2">
                    <h3 class="font-display text-lg font-extrabold text-charcoal-900">One-Time Charges &amp; Discounts</h3>
                    @php $latestOpen = $invoices->firstWhere('status', '!=', 'cancelled'); @endphp
                    @if($latestOpen)
                        <p class="text-xs text-taupe-500">Add electricity sub-meter, water, Wi-Fi, maintenance fees, or discounts to statement <strong class="font-mono text-charcoal-900">{{ $latestOpen->invoice_number }}</strong> and automatically recalculate balance.</p>
                    @else
                        <p class="text-xs text-taupe-500">Create an invoice under Tab 3 before appending charges.</p>
                    @endif
                </div>
                @if($latestOpen)
                    <button type="button"
                        data-open-dialog="addInvoiceItemModal"
                        data-dialog-action="{{ route('owner.invoices.items.store', $latestOpen->id) }}"
                        data-dialog-badge="{{ $latestOpen->invoice_number }}"
                        data-dialog-title="Add Charge or Discount"
                        data-dialog-subtitle="Tenant: {{ $record->user?->name ?? 'Tenant' }} · Immediately recalculates balance"
                        class="qs-btn-gold w-full py-2.5 rounded-full text-xs font-bold inline-flex items-center justify-center gap-1.5">
                        <x-icon name="plus-circle" class="w-4 h-4" />
                        <span>Add Utility / Charge / Discount</span>
                    </button>
                @endif
            </div>

            <div class="lg:col-span-7 qs-card p-6 space-y-3">
                <h3 class="font-display text-lg font-extrabold text-charcoal-900">Charges &amp; Adjustments Audit</h3>
                @forelse($extraCharges as $item)
                    <div class="p-3.5 rounded-xl bg-ivory-100 border border-beige-200 flex items-center justify-between text-xs">
                        <div>
                            <div class="font-bold text-charcoal-900">{{ $item->description }}</div>
                            <div class="text-taupe-500">{{ $item->categoryLabel() }} &bull; Invoice {{ $item->invoice?->invoice_number }}</div>
                        </div>
                        <div class="font-mono font-bold text-charcoal-900">{{ $item->category === 'discount' || $item->category === 'advance_credit' ? '-' : '+' }}₱{{ number_format((float) $item->amount, 2) }}</div>
                    </div>
                @empty
                    <p class="text-xs text-taupe-500 py-4">No additional utility/discount items recorded yet.</p>
                @endforelse
            </div>
        </div>

    {{-- TAB 7: NOTIFICATIONS --}}
    @elseif($activeTab === 'notifications')
        <div class="qs-card p-6 space-y-4">
            <div class="flex items-center justify-between gap-3">
                <h3 class="font-display text-lg font-extrabold text-charcoal-900">Tenant Notification History</h3>
                <form method="POST" action="{{ route('owner.tenants.remind', $record->id) }}">
                    @csrf
                    <button type="submit" class="qs-btn-gold px-4 py-2 rounded-full text-xs font-bold">Dispatch Due Reminder</button>
                </form>
            </div>
            <div class="space-y-2.5">
                @forelse($notifications as $notif)
                    <div class="p-4 rounded-xl border border-beige-200 bg-ivory-100 flex items-start justify-between gap-3 text-xs">
                        <div>
                            <div class="font-bold text-charcoal-900">{{ $notif->title }}</div>
                            <div class="text-taupe-600 mt-0.5">{{ $notif->body }}</div>
                        </div>
                        <span class="text-taupe-400 whitespace-nowrap">{{ $notif->created_at?->diffForHumans() }}</span>
                    </div>
                @empty
            <p class="text-xs text-taupe-500">No billing or contract notifications sent yet.</p>
                @endforelse
            </div>
        </div>
    @endif
</div>

<x-owner-collect-payment-modal />

@if($activeContract)
<dialog id="tenantCustomInvoiceModal" class="qs-dialog" closedby="any" aria-labelledby="tenantCustomInvTitle" @if(old('_modal') === 'tenantCustomInvoiceModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="file-plus" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">{{ $activeContract->contract_number }}</span>
                    <h2 id="tenantCustomInvTitle" class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Issue Custom / Extra Statement</h2>
                    <p class="text-xs text-taupe-500 mt-0.5">Bill monthly rent or additional electric/water charges to {{ $record->user?->name ?? 'tenant' }}.</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close statement modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        @if(old('_modal') === 'tenantCustomInvoiceModal' && $errors->any())
            <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('owner.invoices.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="tenantCustomInvoiceModal">
            <input type="hidden" name="contract_id" value="{{ $activeContract->id }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="tci-period" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Billing Period Label</label>
                    <input id="tci-period" type="text" name="billing_period" value="{{ old('billing_period', now()->format('F Y')) }}" required placeholder="e.g. January 2027 Rent" class="qs-input">
                </div>
                <div>
                    <label for="tci-due" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Due Date</label>
                    <input id="tci-due" type="date" name="due_date" value="{{ old('due_date', now()->addDays(5)->toDateString()) }}" required class="qs-input">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="tci-rent" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Monthly Rent (₱)</label>
                    <input id="tci-rent" type="number" name="rent_amount" step="0.01" min="0" value="{{ old('rent_amount', $monthlyRentVal) }}" required class="qs-input font-mono">
                </div>
                <div>
                    <label for="tci-util" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Electric + Water (₱)</label>
                    <input id="tci-util" type="number" name="utilities_amount" step="0.01" min="0" value="{{ old('utilities_amount', 0) }}" class="qs-input font-mono">
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Issue Invoice</button>
            </div>
        </form>
    </div>
</dialog>
@endif

<dialog id="renewContractModal" class="qs-dialog" closedby="any" aria-labelledby="renewContractTitle" @if(old('_modal') === 'renewContractModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-charcoal-900 text-gold-400 flex items-center justify-center shrink-0">
                    <x-icon name="refresh-cw" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span data-dialog-badge-target class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Contract Renewal</span>
                    <h2 id="renewContractTitle" data-dialog-title-target class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Renew Rental Contract</h2>
                    <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5">Issue a fresh contract term retaining room and bedspace assignment.</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close renew contract modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        @if(old('_modal') === 'renewContractModal' && $errors->any())
            <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ old('_form_action') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="renewContractModal">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="rc-start" class="block text-xs font-bold uppercase text-taupe-500 mb-1">New Start Date</label>
                    <input id="rc-start" type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" required class="qs-input">
                </div>
                <div>
                    <label for="rc-end" class="block text-xs font-bold uppercase text-taupe-500 mb-1">New End Date</label>
                    <input id="rc-end" type="date" name="end_date" value="{{ old('end_date', now()->addMonths(6)->toDateString()) }}" required class="qs-input">
                </div>
                <div>
                    <label for="rc-rent" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Monthly Rent (₱)</label>
                    <input id="rc-rent" type="number" name="monthly_rent" step="0.01" min="0" value="{{ old('monthly_rent', $monthlyRentVal) }}" required class="qs-input font-mono">
                </div>
                <div>
                    <label for="rc-due" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Due Day of Month</label>
                    <input id="rc-due" type="number" name="due_day" min="1" max="28" value="{{ old('due_day', 5) }}" required class="qs-input font-mono">
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="qs-btn-dark px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Issue Renewed Contract</button>
            </div>
        </form>
    </div>
</dialog>

<dialog id="moveOutSettlementModal" class="qs-dialog qs-dialog-lg" closedby="any" aria-labelledby="moveOutModalTitle" @if(old('_modal') === 'moveOutSettlementModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-danger-50 border border-danger-200 text-danger-700 flex items-center justify-center shrink-0">
                    <x-icon name="log-out" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span data-dialog-badge-target class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-danger-50 text-danger-700 border border-danger-200">Move-Out Settlement</span>
                    <h2 id="moveOutModalTitle" data-dialog-title-target class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Process Move-Out &amp; Deposit Settlement</h2>
                    <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5">Finalizes outstanding charges, reconciles deposit deductions, and releases bedspace.</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close move-out settlement modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        @if(old('_modal') === 'moveOutSettlementModal' && $errors->any())
            <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ old('_form_action') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="moveOutSettlementModal">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="mo-date" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Move-Out Date</label>
                    <input id="mo-date" type="date" name="move_out_date" value="{{ old('move_out_date', now()->toDateString()) }}" required class="qs-input">
                </div>
                <div>
                    <label for="mo-charges" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Final Utility / Extra Charge (₱)</label>
                    <input id="mo-charges" type="number" name="final_charges" step="0.01" min="0" value="{{ old('final_charges', 0) }}" class="qs-input font-mono">
                </div>
                <div>
                    <label for="mo-deduct" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Deposit Deduction (₱)</label>
                    <input id="mo-deduct" type="number" name="deposit_deductions" step="0.01" min="0" value="{{ old('deposit_deductions', 0) }}" class="qs-input font-mono">
                </div>
                <div>
                    <label for="mo-reason" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Deduction Reason</label>
                    <input id="mo-reason" type="text" name="deduction_reason" value="{{ old('deduction_reason') }}" placeholder="Room keys / final utility share" class="qs-input text-xs">
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-charcoal-800">
                <input type="checkbox" name="record_refund" value="1" checked class="rounded text-gold-600">
                <span>Log remaining security deposit refund entry in ledger</span>
            </label>
            <div>
                <label for="mo-notes" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Inspection &amp; Settlement Remarks</label>
                <input id="mo-notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Room inspection and key turnover notes..." class="qs-input text-xs">
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-danger-600 hover:bg-danger-700 text-white text-sm font-bold shadow-sm min-h-[42px]">Finalize Move-Out &amp; Release Bedspace</button>
            </div>
        </form>
    </div>
</dialog>

<dialog id="addInvoiceItemModal" class="qs-dialog" closedby="any" aria-labelledby="addItemModalTitle" @if(old('_modal') === 'addInvoiceItemModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="plus-circle" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span data-dialog-badge-target class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Invoice Item</span>
                    <h2 id="addItemModalTitle" data-dialog-title-target class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Add One-Time Charge or Discount</h2>
                    <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5">Immediately adds the item and recalculates remaining balance.</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close invoice item modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        @if(old('_modal') === 'addInvoiceItemModal' && $errors->any())
            <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ old('_form_action') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="addInvoiceItemModal">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="aii-cat" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Category</label>
                    <select id="aii-cat" name="category" class="qs-input">
                        <option value="electricity">Electricity Sub-Meter</option>
                        <option value="water">Water Share</option>
                        <option value="wifi">Internet / Wi-Fi</option>
                        <option value="maintenance">Maintenance / Repair</option>
                        <option value="other">Other Charge</option>
                        <option value="discount">Discount (Reduces Total)</option>
                    </select>
                </div>
                <div>
                    <label for="aii-amt" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Amount (₱)</label>
                    <input id="aii-amt" type="number" name="unit_price" step="0.01" min="0.01" value="{{ old('unit_price') }}" placeholder="0.00" required class="qs-input font-mono">
                </div>
            </div>
            <div>
                <label for="aii-desc" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Description</label>
                <input id="aii-desc" type="text" name="description" value="{{ old('description') }}" required placeholder="e.g. Electric sub-meter reading (42 kWh)" class="qs-input">
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Add to Invoice &amp; Recalculate</button>
            </div>
        </form>
    </div>
</dialog>
@endsection
