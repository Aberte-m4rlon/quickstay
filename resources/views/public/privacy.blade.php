@extends('layouts.app')

@section('title', 'Privacy Policy — QuickStay')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <article class="qs-card p-6 sm:p-10 space-y-5">
        <span class="inline-flex items-center px-3 py-1 rounded-full bg-cream-100 border border-beige-200 text-xs font-bold uppercase tracking-wider text-gold-700">Privacy &amp; Safety</span>
        <h1 class="font-display text-3xl font-extrabold text-charcoal-900">QuickStay Privacy Policy</h1>
        <p class="text-xs text-taupe-500">Effective Date: {{ date('F Y') }} &bull; QuickStay Mindoro Data Protection</p>

        <div class="space-y-4 text-sm text-taupe-600 leading-relaxed">
            <h2 class="text-base font-bold text-charcoal-900">1. Resident &amp; Address Protection</h2>
            <p>Public visitors only view municipality/barangay approximation circles on the Mindoro boarding house map. Exact street coordinates, complete room galleries, and resident housemate rosters remain restricted to signed-in members.</p>

            <h2 class="text-base font-bold text-charcoal-900">2. Verification Documents &amp; Tenant Isolation</h2>
            <p>Owner verification IDs are inspected exclusively by authorized administrators. Tenants only access their own rental applications, contracts, rent invoices, receipts, and direct conversations.</p>

            <h2 class="text-base font-bold text-charcoal-900">3. Audit &amp; Retention</h2>
            <p>Critical administrative, verification, assignment, contract, and billing actions are logged for platform safety and financial reconciliation integrity.</p>
        </div>
    </article>
</div>
@endsection
