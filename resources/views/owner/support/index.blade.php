@extends('layouts.owner')

@section('title', 'Owner Support — QuickStay')
@section('page-title', 'Owner Support & Help Desk')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form method="POST" action="{{ route('owner.support.store') }}" class="lg:col-span-5 qs-card p-6 space-y-4 h-fit">
        @csrf
        <h2 class="font-display text-lg font-extrabold text-charcoal-900">Contact QuickStay Support</h2>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Boarding House (Optional)</label>
            <select name="property_id" class="qs-input text-xs">
                <option value="">General Account Inquiry</option>
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}">{{ $prop->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Category</label>
                <select name="category" class="qs-input text-xs">
                    <option value="billing_help">Billing &amp; Invoicing</option>
                    <option value="verification">Owner Verification</option>
                    <option value="dispute">Tenant Dispute</option>
                    <option value="technical">Technical Support</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Priority</label>
                <select name="priority" class="qs-input text-xs">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Subject</label>
            <input type="text" name="subject" required class="qs-input text-xs" placeholder="Brief summary...">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Details</label>
            <textarea name="description" rows="4" required class="qs-input text-xs" placeholder="Describe how our team can assist..."></textarea>
        </div>
        <button type="submit" class="qs-btn-gold w-full py-2.5 rounded-full text-xs font-bold">Submit Support Ticket</button>
    </form>

    <div class="lg:col-span-7 space-y-3">
        @forelse($tickets as $tkt)
            <div class="qs-card p-5 space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-xs font-bold text-gold-700">{{ $tkt->ticket_number }}</span>
                    <x-status-badge :type="$tkt->status" />
                </div>
                <div class="font-bold text-sm text-charcoal-900">{{ $tkt->subject }}</div>
                <p class="text-xs text-taupe-600">{{ $tkt->description }}</p>
                @if($tkt->resolution_notes)
                    <div class="p-3 rounded-xl bg-cream-50 border border-beige-200 text-xs"><strong>Admin Response:</strong> {{ $tkt->resolution_notes }}</div>
                @endif
            </div>
        @empty
            <div class="qs-card p-10 text-center text-sm text-taupe-500">No owner support tickets submitted yet.</div>
        @endforelse
    </div>
</div>
@endsection
