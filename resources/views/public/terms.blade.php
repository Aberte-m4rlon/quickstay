@extends('layouts.app')

@section('title', 'Terms of Service — QuickStay')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <article class="qs-card p-6 sm:p-10 space-y-5">
        <span class="inline-flex items-center px-3 py-1 rounded-full bg-cream-100 border border-beige-200 text-xs font-bold uppercase tracking-wider text-gold-700">Platform Policy</span>
        <h1 class="font-display text-3xl font-extrabold text-charcoal-900">QuickStay Terms of Service</h1>
        <p class="text-xs text-taupe-500">Effective Date: {{ date('F Y') }} &bull; Mindoro Boarding House Rental &amp; Management Platform</p>

        <div class="space-y-4 text-sm text-taupe-600 leading-relaxed">
            <h2 class="text-base font-bold text-charcoal-900">1. Platform Scope</h2>
            <p>QuickStay operates strictly as a boarding house, dormitory, private room, and bedspace rental marketplace and property management system across Oriental Mindoro and Occidental Mindoro, Philippines.</p>

            <h2 class="text-base font-bold text-charcoal-900">2. Owner Verification &amp; Accurate Listings</h2>
            <p>Boarding house owners must submit valid government identification and provide truthful monthly rental pricing, deposit/advance terms, curfew/house rules, and room/bedspace availability. Only admin-approved listings are published to public search.</p>

            <h2 class="text-base font-bold text-charcoal-900">3. Applications, Contracts &amp; Payments</h2>
            <p>A bedspace holds at most one active tenant at a time. Monthly invoices reflect active contract terms, and payment records require verified gateway confirmation or authorized manual confirmation by the boarding house owner or platform administrator.</p>
        </div>
    </article>
</div>
@endsection
