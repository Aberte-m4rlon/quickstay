@extends('layouts.owner')

@section('title', 'Property Expenses — QuickStay')
@section('page-title', 'Expenses Ledger')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form method="POST" action="{{ route('owner.expenses.store') }}" class="lg:col-span-4 qs-card p-5 space-y-3.5 self-start">
        @csrf
        <h2 class="font-bold text-base text-charcoal-900">Record Boarding House Expense</h2>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Boarding House</label>
            <select name="property_id" required class="qs-input">
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}">{{ $prop->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Category</label>
                <select name="category" class="qs-input">
                    <option value="utilities">Utilities (Power/Water)</option>
                    <option value="internet">Internet / Wi-Fi</option>
                    <option value="repairs">Repairs &amp; Maintenance</option>
                    <option value="cleaning">Cleaning &amp; Upkeep</option>
                    <option value="supplies">Supplies</option>
                    <option value="tax">Local Permits / Tax</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Amount (₱)</label>
                <input type="number" name="amount" min="1" step="0.01" required class="qs-input">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Title / Payee</label>
            <input type="text" name="title" required placeholder="e.g. ORMECO Electric Bill" class="qs-input">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Expense Date</label>
            <input type="date" name="expense_date" value="{{ now()->toDateString() }}" required class="qs-input">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Notes</label>
            <textarea name="description" rows="2" class="qs-input"></textarea>
        </div>
        <button type="submit" class="qs-btn-gold w-full py-2.5 rounded-full text-sm">Record Expense</button>
    </form>

    <div class="lg:col-span-8 space-y-3">
        @forelse($expenses as $exp)
            <article class="qs-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-bold uppercase text-taupe-600">{{ $exp->category }}</span>
                        <span class="text-xs text-taupe-500">{{ $exp->expense_date->format('M j, Y') }}</span>
                    </div>
                    <h3 class="font-bold text-sm text-charcoal-900 mt-1">{{ $exp->title }}</h3>
                    <p class="text-xs text-taupe-500">{{ $exp->property?->title }} @if($exp->description)&bull; {{ $exp->description }}@endif</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <span class="font-mono font-extrabold text-base text-charcoal-900">₱{{ number_format($exp->amount, 2) }}</span>
                    <form method="POST" action="{{ route('owner.expenses.destroy', $exp->id) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-full border border-danger-200 text-danger-700 text-xs font-semibold">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="qs-card p-10 text-center text-sm text-taupe-500">No expenses logged yet.</div>
        @endforelse
    </div>
</div>
@endsection
