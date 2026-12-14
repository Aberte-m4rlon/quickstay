@extends('layouts.app')

@section('title', 'Frequently Asked Questions — QuickStay')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-6">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cream-100 border border-beige-200 text-xs font-bold uppercase tracking-wider text-gold-700">
            <x-icon name="help-circle" class="w-3.5 h-3.5" />
            <span>Help &amp; FAQ</span>
        </span>
        <h1 class="font-display text-3xl font-extrabold text-charcoal-900 mt-2">Frequently Asked Questions</h1>
        <p class="text-sm text-taupe-500 mt-1">Common questions for boarders, landlords, and Mindoro tenants using QuickStay.</p>
    </div>

    <div class="space-y-3">
        @php
            $faqs = [
                ['Is QuickStay a hotel or vacation booking app?', 'No. QuickStay is built exclusively for monthly boarding houses, student dormitories, private boarding rooms, and bedspace rentals across Oriental Mindoro and Occidental Mindoro.'],
                ['How do I apply for a specific room or bedspace?', 'Open any verified boarding house, sign in with your free Tenant account, review room rates and curfew rules, pick an available room or bedspace, and submit your rental application with target move-in date.'],
                ['Why do unauthenticated visitors see a barangay circle instead of the exact pin?', 'To safeguard current boarders and property owners, exact street addresses, full photo galleries, and housemate details are unlocked only after signing in.'],
                ['Are online or GCash rent payments marked paid automatically?', 'Never automatically. Either the landlord confirms your submitted reference receipt from Rent Collection, or records an authorized cash/transfer manual receipt—keeping ledgers auditable.'],
                ['How do boarding house owners publish listings?', 'Register as a Boarding House Owner, submit your government ID under Verification, add your boarding house with rooms and bedspaces, and wait for QuickStay admin approval before going live.'],
                ['Which Mindoro municipalities are supported?', 'QuickStay covers all 15 LGUs of Oriental Mindoro (including Calapan City, Puerto Galera, Victoria, Pinamalayan, Naujan, Roxas, Bongabong, Bulalacao) and all 11 LGUs of Occidental Mindoro (including San Jose, Mamburao, Sablayan, Abra de Ilog).'],
            ];
        @endphp

        @foreach($faqs as [$q, $a])
            <details class="qs-card p-5 group" @if($loop->first) open @endif>
                <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-charcoal-900 text-sm sm:text-base">
                    <span>{{ $q }}</span>
                    <x-icon name="chevron-down" class="w-4 h-4 text-gold-600 shrink-0 transition-transform group-open:rotate-180" />
                </summary>
                <p class="mt-3 text-sm text-taupe-600 leading-relaxed">{{ $a }}</p>
            </details>
        @endforeach
    </div>

    <div class="qs-card p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-cream-100">
        <div>
            <h2 class="font-bold text-charcoal-900">Still have a question or listing concern?</h2>
            <p class="text-sm text-taupe-600">Send a message directly to our Mindoro support administrators.</p>
        </div>
        <a href="{{ route('contact') }}" class="qs-btn-gold px-5 py-2.5 rounded-full text-sm whitespace-nowrap inline-flex items-center gap-2 self-start sm:self-auto">
            <x-icon name="mail" class="w-4 h-4" />
            <span>Contact QuickStay</span>
        </a>
    </div>
</div>
@endsection
