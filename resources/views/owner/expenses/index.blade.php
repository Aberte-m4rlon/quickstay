@extends('layouts.owner')

@section('title', 'Expense Management — QuickStay')
@section('page-title', 'Property Expenses & Operating Cost')

@section('topbar-actions')
    <button type="button" data-open-dialog="ownerExpenseModal" class="qs-shine qs-btn-gold px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5 shadow-sm">
        <x-icon name="plus" class="w-3.5 h-3.5" />
        <span>Record Expense</span>
    </button>
@endsection

@section('content')
@php
    $netCashMonth = round((float) $confirmedIncomeMonth - (float) $monthlyTotal, 2);
@endphp
<div class="space-y-6">
    {{-- Financial Summary Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-taupe-500">Today's Expenses</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-charcoal-900 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) $dailyTotal, 2) }}</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-taupe-500">Month Expenses</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-charcoal-900 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) $monthlyTotal, 2) }}</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-taupe-500">Annual ({{ now('Asia/Manila')->year }})</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-charcoal-900 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) $annualTotal, 2) }}</div>
        </div>
        <div class="qs-card p-4 sm:p-5 bg-charcoal-900 text-ivory-100 border-charcoal-800 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-gold-400">Net Cash (Month)</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-ivory-100 mt-1 whitespace-nowrap tabular-nums">{{ $netCashMonth < 0 ? '-₱' . number_format(abs($netCashMonth), 2) : '₱' . number_format($netCashMonth, 2) }}</div>
            <div class="text-[11px] text-ivory-200/75 truncate">Collected ₱{{ number_format($confirmedIncomeMonth, 0) }} minus exp.</div>
        </div>
    </div>

    {{-- Filter Bar & Action Trigger --}}
    <div class="qs-card p-4 sm:p-5 flex flex-col lg:flex-row lg:items-end justify-between gap-3">
        <form method="GET" action="{{ route('owner.expenses.index') }}" class="flex-1 grid grid-cols-2 sm:grid-cols-5 gap-2.5 items-end">
            <div>
                <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">House</label>
                <select name="property_id" class="qs-input text-xs">
                    <option value="">All Houses</option>
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}" @selected((int) $propertyId === $prop->id)>{{ $prop->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">Category</label>
                <select name="category" class="qs-input text-xs">
                    <option value="all" @selected($categoryFilter === 'all')>All Categories</option>
                    @foreach(['electricity', 'water', 'internet', 'repairs', 'maintenance', 'cleaning', 'improvements', 'utilities', 'supplies', 'tax', 'other'] as $cat)
                        <option value="{{ $cat }}" @selected($categoryFilter === $cat)>{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">From</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="qs-input text-xs">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">To</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="qs-input text-xs">
            </div>
            <button type="submit" class="col-span-2 sm:col-span-1 qs-btn-dark py-2.5 rounded-xl text-xs font-bold">Filter</button>
        </form>

        <button type="button" data-open-dialog="ownerExpenseModal" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-full text-xs font-bold inline-flex items-center justify-center gap-1.5 shrink-0 shadow-sm">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Record Expense</span>
        </button>
    </div>

    <x-qs-chart
        type="bars-horizontal"
        title="Expenses by Category"
        subtitle="Filtered total: ₱{{ number_format((float) $expenses->sum('amount'), 2) }}"
        :segments="$categorySummary"
    />

    <div class="qs-table-wrap shadow-soft">
        <table class="qs-table qs-table-responsive text-sm">
            <thead>
                <tr><th>Date</th><th>Expense</th><th>Property</th><th>Category &amp; Method</th><th>Amount</th><th class="text-right">Action</th></tr>
            </thead>
            <tbody>
                @forelse($expenses as $exp)
                    <tr>
                        <td class="text-xs whitespace-nowrap">{{ $exp->expense_date?->format('M j, Y') }}</td>
                        <th scope="row" class="text-left font-normal">
                            <div class="font-bold text-charcoal-900">{{ $exp->title }}</div>
                            <div class="text-[11px] text-taupe-500 font-mono">{{ $exp->expense_number ?? ('EXP-' . $exp->id) }} {{ $exp->vendor_name ? '• ' . $exp->vendor_name : '' }}</div>
                            @if($exp->receipt_url)
                                <button type="button" data-open-dialog="imagePreviewModal" data-dialog-image="{{ $exp->receipt_url }}" data-dialog-title="{{ $exp->title }}" class="text-[11px] font-bold text-gold-700 underline">View Receipt</button>
                            @endif
                        </th>
                        <td class="text-xs">{{ $exp->property?->title }}</td>
                        <td class="text-xs"><span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 font-semibold">{{ ucfirst($exp->category) }}</span> <span class="text-taupe-500">{{ strtoupper($exp->payment_method ?? 'CASH') }}</span></td>
                        <td class="font-mono font-bold text-charcoal-900">₱{{ number_format((float) $exp->amount, 2) }}</td>
                        <td class="text-right">
                            <button type="button"
                                data-open-dialog="confirmActionModal"
                                data-form-action="{{ route('owner.expenses.destroy', $exp->id) }}"
                                data-dialog-method="DELETE"
                                data-dialog-badge="{{ $exp->expense_number ?? ('EXP-' . $exp->id) }}"
                                data-dialog-title="Remove expense record?"
                                data-dialog-subtitle="Delete {{ $exp->title }} (₱{{ number_format((float) $exp->amount, 2) }}) from operating costs?"
                                class="px-3 py-1 rounded-full bg-danger-50 hover:bg-danger-100 border border-danger-200 text-xs font-semibold text-danger-700">
                                Remove
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-8 text-taupe-500">No expenses logged for this selection yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<dialog id="ownerExpenseModal" class="qs-dialog" closedby="any" aria-labelledby="ownerExpenseModalTitle" @if(old('_modal') === 'ownerExpenseModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="trending-down" class="w-5 h-5" />
                </div>
                <div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Operating Ledger</span>
                    <h2 id="ownerExpenseModalTitle" class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Record Operating Expense</h2>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close expense modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <form method="POST" action="{{ route('owner.expenses.store') }}" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            <input type="hidden" name="_modal" value="ownerExpenseModal">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Boarding House</label>
                <select name="property_id" required class="qs-input text-xs">
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}">{{ $prop->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Category</label>
                    <select name="category" required class="qs-input text-xs">
                        <option value="electricity">Electricity</option>
                        <option value="water">Water</option>
                        <option value="internet">Internet / Wi-Fi</option>
                        <option value="repairs">Repairs</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="cleaning">Cleaning Supplies</option>
                        <option value="improvements">Property Improvements</option>
                        <option value="utilities">General Utilities</option>
                        <option value="supplies">Supplies</option>
                        <option value="tax">Taxes &amp; Permits</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Method</label>
                    <select name="payment_method" class="qs-input text-xs">
                        <option value="cash">Cash</option>
                        <option value="gcash">GCash</option>
                        <option value="maya">Maya</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Expense Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. ORMECO Electric Bill / Plumber Repair" class="qs-input text-xs">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Amount (₱)</label>
                    <input type="number" name="amount" step="0.01" min="1" value="{{ old('amount') }}" required class="qs-input text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Date</label>
                    <input type="date" name="expense_date" value="{{ old('expense_date', now('Asia/Manila')->toDateString()) }}" required class="qs-input text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Vendor / Payee (Optional)</label>
                <input type="text" name="vendor_name" value="{{ old('vendor_name') }}" placeholder="e.g. ORMECO / Calapan Hardware" class="qs-input text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Notes</label>
                <textarea name="description" rows="2" placeholder="Receipt details or unit coverage..." class="qs-input text-xs">{{ old('description') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Receipt Attachment (Optional)</label>
                <input type="file" name="receipt" accept="image/*"
                    data-image-optimize
                    data-image-status="ownerExpenseUploadStatus"
                    data-max-dimension="1400"
                    data-max-kb="550"
                    class="w-full px-3 py-2 rounded-xl border border-beige-200 bg-ivory-100 text-xs text-taupe-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gold-500 file:text-charcoal-900">
                <p id="ownerExpenseUploadStatus" class="mt-1 text-[11px] font-medium text-taupe-500 hidden"></p>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Record Expense</button>
            </div>
        </form>
    </div>
</dialog>

<x-image-preview-modal />
@endsection
