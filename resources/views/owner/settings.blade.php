@extends('layouts.owner')

@section('title', 'Owner & Billing Settings — QuickStay')
@section('page-title', 'Billing Schedule, Reminders & Account Settings')

@section('content')
<div class="space-y-6">
    {{-- Property Scope Selector --}}
    <form method="GET" action="{{ route('owner.settings') }}" class="qs-card p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="text-xs font-bold uppercase text-taupe-500">Configuration Scope</div>
            <p class="text-xs text-taupe-600 mt-0.5">Configure your global owner defaults or customize a specific boarding house.</p>
        </div>
        <div class="flex items-center gap-2">
            <select name="property_id" onchange="this.form.submit()" class="qs-input text-xs">
                <option value="">Default Owner Policy (All Houses)</option>
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}" @selected((int) $selectedPropertyId === $prop->id)>{{ $prop->title }}</option>
                @endforeach
            </select>
        </div>
    </form>

    {{-- Configurable Billing Schedule & Automation Policy --}}
    <form method="POST" action="{{ route('owner.settings.billing') }}" class="qs-card p-6 sm:p-8 space-y-6">
        @csrf
        <input type="hidden" name="property_id" value="{{ $selectedPropertyId }}">

        <div class="border-b border-beige-100 pb-4">
            <h2 class="font-display text-lg font-extrabold text-charcoal-900">Automated Monthly Billing Schedule &amp; Late Fee Policy</h2>
            <p class="text-xs text-taupe-500 mt-1">All dates run in Philippine Time (Asia/Manila). Late fees apply only if enabled here AND permitted in the tenant's contract.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Invoice Generation Day (1-28)</label>
                <input type="number" name="billing_day" min="1" max="28" value="{{ $billingSetting->billing_day }}" required class="qs-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Default Due Day (1-28)</label>
                <input type="number" name="due_day" min="1" max="28" value="{{ $billingSetting->due_day }}" required class="qs-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Grace Period (Days)</label>
                <input type="number" name="grace_period_days" min="0" max="30" value="{{ $billingSetting->grace_period_days }}" required class="qs-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Reservation Expiry (Hours)</label>
                <input type="number" name="reservation_expiry_hours" min="12" max="168" value="{{ $billingSetting->reservation_expiry_hours }}" required class="qs-input font-mono">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 rounded-2xl bg-ivory-100 border border-beige-200">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Recurring Electricity (₱)</label>
                <input type="number" name="default_electricity_fee" step="0.01" min="0" value="{{ $billingSetting->default_electricity_fee }}" class="qs-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Recurring Water (₱)</label>
                <input type="number" name="default_water_fee" step="0.01" min="0" value="{{ $billingSetting->default_water_fee }}" class="qs-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Recurring Internet / Wi-Fi (₱)</label>
                <input type="number" name="default_wifi_fee" step="0.01" min="0" value="{{ $billingSetting->default_wifi_fee }}" class="qs-input font-mono">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="flex items-center gap-2 pt-5">
                <input id="late_fee_enabled" type="checkbox" name="late_fee_enabled" value="1" @checked($billingSetting->late_fee_enabled) class="rounded text-gold-600">
                <label for="late_fee_enabled" class="text-xs font-bold text-charcoal-900">Enable Overdue Late Fee Policy</label>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Late Fee Type</label>
                <select name="late_fee_type" class="qs-input text-xs">
                    <option value="fixed" @selected($billingSetting->late_fee_type === 'fixed')>Fixed Amount (₱)</option>
                    <option value="percent" @selected($billingSetting->late_fee_type === 'percent')>Percentage of Rent (%)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Late Fee Value</label>
                <input type="number" name="late_fee_value" step="0.01" min="0" value="{{ $billingSetting->late_fee_value }}" class="qs-input font-mono">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2 border-t border-beige-100">
            <label class="flex items-center gap-2 text-xs font-semibold text-charcoal-800">
                <input type="checkbox" name="auto_generate_invoices" value="1" @checked($billingSetting->auto_generate_invoices) class="rounded text-gold-600">
                <span>Auto-generate monthly invoices</span>
            </label>
            <label class="flex items-center gap-2 text-xs font-semibold text-charcoal-800">
                <input type="checkbox" name="auto_apply_advance" value="1" @checked($billingSetting->auto_apply_advance) class="rounded text-gold-600">
                <span>Auto-apply tenant advance balance</span>
            </label>
            <label class="flex items-center gap-2 text-xs font-semibold text-charcoal-800">
                <input type="checkbox" name="send_in_app_reminders" value="1" @checked($billingSetting->send_in_app_reminders) class="rounded text-gold-600">
                <span>Send in-app due notifications</span>
            </label>
            <label class="flex items-center gap-2 text-xs font-semibold text-charcoal-800">
                <input type="checkbox" name="send_email_reminders" value="1" @checked($billingSetting->send_email_reminders) class="rounded text-gold-600">
                <span>Send email reminders (Resend)</span>
            </label>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Upcoming Reminder Lead Days</label>
                <input type="number" name="reminder_days_before" min="1" max="14" value="{{ $billingSetting->reminder_days_before }}" required class="qs-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Overdue Reminder Repeat Interval (Days)</label>
                <input type="number" name="overdue_reminder_frequency_days" min="1" max="14" value="{{ $billingSetting->overdue_reminder_frequency_days }}" required class="qs-input font-mono">
            </div>
        </div>

        <div class="border-t border-beige-100 pt-5 space-y-4">
            <h3 class="font-bold text-sm text-charcoal-900">Payment Channel Instructions Shown on Invoices &amp; Reminders</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">GCash Number</label>
                    <input type="text" name="gcash_number" value="{{ $billingSetting->gcash_number }}" placeholder="+63 9XX XXX XXXX" class="qs-input text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">GCash Account Name</label>
                    <input type="text" name="gcash_name" value="{{ $billingSetting->gcash_name }}" placeholder="Account Holder" class="qs-input text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Maya Number</label>
                    <input type="text" name="maya_number" value="{{ $billingSetting->maya_number }}" placeholder="+63 9XX XXX XXXX" class="qs-input text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Bank Transfer Details / Instructions</label>
                <textarea name="payment_instructions" rows="3" placeholder="Explain how tenants should send GCash/Maya/Bank transfers and upload payment reference..." class="qs-input text-xs">{{ $billingSetting->payment_instructions }}</textarea>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-beige-100">
            <div class="text-xs text-taupe-500">Account verification &amp; security settings are accessible anytime below.</div>
            <button type="submit" class="qs-btn-gold px-6 py-2.5 rounded-full text-xs font-bold">Save Billing Configuration</button>
        </div>
    </form>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('owner.profile.edit') }}" class="qs-card qs-card-hover p-5 hover:border-gold-400 transition block">
            <div class="font-bold text-sm text-charcoal-900">Host Profile &amp; Security</div>
            <p class="text-xs text-taupe-500 mt-1">Manage {{ $owner->name }}'s display profile, mobile contact, and login credentials.</p>
        </a>
        <a href="{{ route('owner.verification') }}" class="qs-card qs-card-hover p-5 hover:border-gold-400 transition block">
            <div class="font-bold text-sm text-charcoal-900">Owner Identity &amp; Permit Verification</div>
            <p class="text-xs text-taupe-500 mt-1">Status: {{ $owner->is_verified ? 'Verified Mindoro Host' : 'Pending Review' }}.</p>
        </a>
        <div class="qs-card p-5 flex items-center justify-between gap-3 border-danger-200/70">
            <div>
                <div class="font-bold text-sm text-charcoal-900">Account Session</div>
                <p class="text-xs text-taupe-500 mt-0.5">End your active owner session safely.</p>
            </div>
            <button type="button" data-open-dialog="logoutConfirmModal" class="px-4 py-2 rounded-full bg-danger-50 hover:bg-danger-100 border border-danger-200 text-danger-700 text-xs font-bold inline-flex items-center gap-1.5 shrink-0 transition active:scale-95">
                <x-icon name="log-out" class="w-4 h-4" />
                <span>Sign Out</span>
            </button>
        </div>
    </section>
</div>
@endsection
