@extends('layouts.app')

@section('title', 'Contact & Listing Reports — QuickStay')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-5 space-y-5">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cream-100 border border-beige-200 text-xs font-bold uppercase tracking-wider text-gold-700">
            <x-icon name="headphones" class="w-3.5 h-3.5" />
            <span>Support Desk</span>
        </span>
        <h1 class="font-display text-3xl font-extrabold text-charcoal-900">Contact QuickStay Mindoro</h1>
        <p class="text-sm text-taupe-600 leading-relaxed">
            Need assistance verifying an owner account, reporting inaccurate boarding house details, or resolving a tenant payment concern? Send our Mindoro operations team a message below.
        </p>

        <div class="qs-card p-5 space-y-3 text-sm">
            <div class="flex items-center gap-3">
                <x-icon name="mail" class="w-4 h-4 text-gold-600" />
                <span class="font-semibold text-charcoal-900">{{ $supportEmail }}</span>
            </div>
            <div class="flex items-center gap-3">
                <x-icon name="phone" class="w-4 h-4 text-gold-600" />
                <span class="font-semibold text-charcoal-900">{{ $supportPhone }}</span>
            </div>
            <div class="flex items-center gap-3">
                <x-icon name="map-pin" class="w-4 h-4 text-gold-600" />
                <span class="text-taupe-600">Calapan City, Oriental Mindoro &amp; San Jose, Occidental Mindoro</span>
            </div>
        </div>
    </div>

    <div class="lg:col-span-7">
        <form method="POST" action="{{ route('contact.submit') }}" class="qs-card p-6 sm:p-7 space-y-4">
            @csrf
            <h2 class="text-lg font-bold text-charcoal-900">Submit Inquiry or Listing Report</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="c-cat" class="block text-xs font-bold uppercase tracking-wider text-taupe-500 mb-1">Category</label>
                    <select id="c-cat" name="category" class="qs-input" required>
                        <option value="general">General Inquiry</option>
                        <option value="listing_report">Report a Boarding House Listing</option>
                        <option value="complaint">Tenant / Landlord Complaint</option>
                        <option value="payment_issue">Payment / Invoice Support</option>
                        <option value="safety">Safety Concern</option>
                    </select>
                </div>

                <div>
                    <label for="c-prop" class="block text-xs font-bold uppercase tracking-wider text-taupe-500 mb-1">Related Boarding House (Optional)</label>
                    <select id="c-prop" name="property_id" class="qs-input">
                        <option value="">None / General</option>
                        @foreach($userProperties as $p)
                            <option value="{{ $p->id }}">{{ $p->title }} ({{ $p->city }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @guest
                <div>
                    <label for="c-email" class="block text-xs font-bold uppercase tracking-wider text-taupe-500 mb-1">Your Email Address</label>
                    <input id="c-email" type="email" name="contact_email" required placeholder="you@example.com" class="qs-input">
                </div>
            @endguest

            <div>
                <label for="c-sub" class="block text-xs font-bold uppercase tracking-wider text-taupe-500 mb-1">Subject</label>
                <input id="c-sub" type="text" name="subject" required maxlength="160" placeholder="Short summary of your inquiry or report" class="qs-input">
            </div>

            <div>
                <label for="c-desc" class="block text-xs font-bold uppercase tracking-wider text-taupe-500 mb-1">Details</label>
                <textarea id="c-desc" name="description" rows="4" required maxlength="2000" placeholder="Provide dates, boarding house name, or specific details..." class="qs-input"></textarea>
            </div>

            <button type="submit" class="qs-shine qs-btn-gold w-full sm:w-auto px-6 py-3 rounded-full text-sm inline-flex items-center justify-center gap-2">
                <x-icon name="send" class="w-4 h-4" />
                <span>Send Message</span>
            </button>
        </form>
    </div>
</div>
@endsection
