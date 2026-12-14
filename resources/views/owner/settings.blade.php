@extends('layouts.owner')

@section('title', 'Owner Portal Settings — QuickStay')
@section('page-title', 'Owner Settings')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="qs-card p-6 space-y-4">
        <h2 class="font-bold text-lg text-charcoal-900">Account &amp; Boarding House Operations</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <a href="{{ route('owner.profile.edit') }}" class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 hover:border-gold-400 transition space-y-1">
                <div class="font-bold text-charcoal-900 flex items-center gap-2"><x-icon name="user" class="w-4 h-4 text-gold-600" /><span>Host Profile &amp; Contact</span></div>
                <p class="text-xs text-taupe-500">Update phone, bio, password, and photo.</p>
            </a>
            <a href="{{ route('owner.verification') }}" class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 hover:border-gold-400 transition space-y-1">
                <div class="font-bold text-charcoal-900 flex items-center gap-2"><x-icon name="shield-check" class="w-4 h-4 text-gold-600" /><span>Verification Documents</span></div>
                <p class="text-xs text-taupe-500">Manage government ID and clearance uploads.</p>
            </a>
            <a href="{{ route('owner.billing.index') }}" class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 hover:border-gold-400 transition space-y-1">
                <div class="font-bold text-charcoal-900 flex items-center gap-2"><x-icon name="wallet" class="w-4 h-4 text-gold-600" /><span>Rent Collection Ledger</span></div>
                <p class="text-xs text-taupe-500">Monthly invoice schedules &amp; manual payments.</p>
            </a>
            <a href="{{ route('notifications.index') }}" class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 hover:border-gold-400 transition space-y-1">
                <div class="font-bold text-charcoal-900 flex items-center gap-2"><x-icon name="bell" class="w-4 h-4 text-gold-600" /><span>Notifications</span></div>
                <p class="text-xs text-taupe-500">Review application, invoice, and verification alerts.</p>
            </a>
        </div>
    </div>
</div>
@endsection
