@extends('layouts.app')

@section('title', 'About QuickStay — Mindoro Boarding House Platform')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">
    <section class="qs-card p-7 sm:p-10 space-y-5">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold-50 border border-gold-200 text-xs font-bold uppercase tracking-wider text-gold-700">
            <x-icon name="shield-check" class="w-3.5 h-3.5" />
            <span>About QuickStay Mindoro</span>
        </span>
        <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-charcoal-900">
            Built exclusively for boarding houses, rooms, and bedspaces across Mindoro.
        </h1>
        <p class="text-base text-taupe-600 leading-relaxed">
            QuickStay helps college students, reviewees, apprentices, and professionals across <strong>Oriental Mindoro</strong> and <strong>Occidental Mindoro</strong> discover verified boarding accommodations near campuses, hospitals, ports, and town centers—while equipping landlords with room, bedspace, contract, and rent-collection workflows.
        </p>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-3">
            <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 qs-card-hover">
                <div class="font-display text-2xl font-extrabold text-charcoal-900" data-count-to="{{ $stats['verifiedHouses'] }}" data-format="comma">{{ $stats['verifiedHouses'] }}</div>
                <div class="text-xs text-taupe-500 mt-0.5">Published Houses</div>
            </div>
            <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 qs-card-hover">
                <div class="font-display text-2xl font-extrabold text-charcoal-900" data-count-to="{{ $stats['totalBedspaces'] }}" data-format="comma">{{ $stats['totalBedspaces'] }}</div>
                <div class="text-xs text-taupe-500 mt-0.5">Tracked Bedspaces</div>
            </div>
            <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 qs-card-hover">
                <div class="font-display text-2xl font-extrabold text-charcoal-900" data-count-to="{{ $stats['verifiedOwners'] }}" data-format="comma">{{ $stats['verifiedOwners'] }}</div>
                <div class="text-xs text-taupe-500 mt-0.5">Verified Owners</div>
            </div>
            <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 qs-card-hover">
                <div class="font-display text-2xl font-extrabold text-charcoal-900" data-count-to="{{ $stats['municipalitiesCovered'] }}" data-format="comma">{{ $stats['municipalitiesCovered'] }}</div>
                <div class="text-xs text-taupe-500 mt-0.5">Mindoro Towns</div>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="qs-card qs-card-hover p-6 space-y-2.5">
            <div class="w-10 h-10 rounded-xl bg-gold-100 border border-gold-300 text-gold-700 flex items-center justify-center">
                <x-icon name="bed-double" class="w-5 h-5" />
            </div>
            <h2 class="font-bold text-lg text-charcoal-900">Real Room &amp; Bed Inventory</h2>
            <p class="text-sm text-taupe-600 leading-relaxed">
                Every room and bedspace tracks live occupancy state (Available, Reserved, Occupied, Maintenance) so tenants never apply for filled units.
            </p>
        </div>

        <div class="qs-card qs-card-hover p-6 space-y-2.5">
            <div class="w-10 h-10 rounded-xl bg-gold-100 border border-gold-300 text-gold-700 flex items-center justify-center">
                <x-icon name="shield-check" class="w-5 h-5" />
            </div>
            <h2 class="font-bold text-lg text-charcoal-900">Verified Mindoro Landlords</h2>
            <p class="text-sm text-taupe-600 leading-relaxed">
                Administrators inspect owner government IDs and boarding house details before approving listings for public search.
            </p>
        </div>

        <div class="qs-card qs-card-hover p-6 space-y-2.5">
            <div class="w-10 h-10 rounded-xl bg-gold-100 border border-gold-300 text-gold-700 flex items-center justify-center">
                <x-icon name="file-text" class="w-5 h-5" />
            </div>
            <h2 class="font-bold text-lg text-charcoal-900">Contracts &amp; Rent Ledger</h2>
            <p class="text-sm text-taupe-600 leading-relaxed">
                Transparent deposits, advances, monthly due dates, verified payment receipts, and clean move-out handovers in one ledger.
            </p>
        </div>
    </section>
</div>
@endsection
