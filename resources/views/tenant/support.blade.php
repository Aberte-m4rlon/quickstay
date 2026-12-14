@extends('layouts.renter')

@section('title', 'Support & Complaints — QuickStay')
@section('page-title', 'Support Desk')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form method="POST" action="{{ route('tenant.support.store') }}" class="lg:col-span-5 qs-card p-6 space-y-4">
        @csrf
        <h2 class="font-bold text-base text-charcoal-900">Open Support Ticket or Report Listing</h2>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Category</label>
            <select name="category" class="qs-input">
                <option value="general">General Question</option>
                <option value="listing_report">Report Inaccurate Listing</option>
                <option value="complaint">Landlord / Boarding Complaint</option>
                <option value="payment_issue">Payment / Receipt Issue</option>
                <option value="safety">Safety Alert</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Boarding House (Optional)</label>
            <select name="property_id" class="qs-input">
                <option value="">None</option>
                @foreach($properties as $p)
                    <option value="{{ $p->id }}">{{ $p->title }} ({{ $p->city }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Subject</label>
            <input type="text" name="subject" required maxlength="160" class="qs-input">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Details</label>
            <textarea name="description" rows="4" required maxlength="2000" class="qs-input"></textarea>
        </div>
        <button type="submit" class="qs-btn-gold w-full py-2.5 rounded-full text-sm">Submit Support Ticket</button>
    </form>

    <div class="lg:col-span-7 space-y-3">
        @forelse($tickets as $t)
            <div class="qs-card p-5 space-y-2">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <span class="font-mono text-xs font-bold text-gold-700">{{ $t->ticket_number }}</span>
                    <x-status-badge :type="$t->status" />
                </div>
                <div class="font-bold text-sm text-charcoal-900">{{ $t->subject }}</div>
                <p class="text-xs text-taupe-600">{{ $t->description }}</p>
                @if($t->resolution_notes)
                    <div class="p-3 rounded-xl bg-success-50 border border-success-200 text-xs text-success-800">
                        <strong>Admin Resolution:</strong> {{ $t->resolution_notes }}
                    </div>
                @endif
            </div>
        @empty
            <div class="qs-card p-8 text-center text-sm text-taupe-500">No support tickets opened yet.</div>
        @endforelse
    </div>
</div>
@endsection
