@extends('layouts.owner')

@section('title', 'Add & Assign Tenant — QuickStay')
@section('page-title', 'Assign Boarding House Tenant')

@section('topbar-actions')
    <a href="{{ route('owner.tenants.index') }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
        <x-icon name="arrow-left" class="w-3.5 h-3.5" />
        <span>All Tenants</span>
    </a>
@endsection

@section('content')
@php
    $roomOptions = [];
    foreach ($properties as $p) {
        foreach ($p->rooms as $r) {
            $openBeds = $r->bedspaces->filter(fn ($b) => in_array($b->status, ['available', 'reserved'], true) && $b->active_tenant_id === null);
            if ($openBeds->isEmpty()) {
                continue;
            }
            $roomOptions[] = [
                'id' => $r->id,
                'property_id' => $p->id,
                'label' => $p->title . ' — ' . $r->room_number . ' (' . $r->roomTypeLabel() . ' • ₱' . number_format($r->monthly_rate, 0) . ')',
                'rate' => (float) $r->monthly_rate,
                'deposit' => (float) ($r->deposit_amount ?: $r->monthly_rate),
                'advance' => (float) ($r->advance_amount ?: $r->monthly_rate),
                'due_day' => (int) ($p->due_day_of_month ?? 5),
                'beds' => $openBeds->map(fn ($b) => [
                    'id' => $b->id,
                    'label' => $b->bed_code . ($b->status === 'reserved' ? ' [Reserved]' : '') . ' (₱' . number_format($b->monthly_rate, 0) . ')',
                    'rate' => (float) $b->monthly_rate,
                ])->values()->all(),
            ];
        }
    }
@endphp

<div class="max-w-3xl mx-auto">
    <form method="POST" action="{{ route('owner.tenants.store') }}" class="qs-card p-6 sm:p-8 space-y-6"
          x-data="{
              mode: 'existing',
              rooms: @js($roomOptions),
              propertyId: '{{ $properties->first()?->id }}',
              roomId: '',
              bedId: '',
              monthlyRent: '',
              deposit: '',
              advance: '',
              dueDay: 5,
              filteredRooms() { return this.rooms.filter(r => String(r.property_id) === String(this.propertyId)); },
              selectedRoom() { return this.rooms.find(r => String(r.id) === String(this.roomId)) || null; },
              syncRoom() {
                  const list = this.filteredRooms();
                  if (list.length && !list.some(r => String(r.id) === String(this.roomId))) {
                      this.roomId = String(list[0].id);
                  } else if (!list.length) {
                      this.roomId = '';
                  }
                  const rm = this.selectedRoom();
                  if (rm) {
                      this.monthlyRent = rm.rate;
                      this.deposit = rm.deposit;
                      this.advance = rm.advance;
                      this.dueDay = rm.due_day || 5;
                      const nextBed = rm.beds.length ? String(rm.beds[0].id) : '';
                      this.$nextTick(() => {
                          this.roomId = String(rm.id);
                          this.bedId = nextBed;
                      });
                  } else {
                      this.bedId = '';
                  }
              },
              syncBedRate() {
                  const rm = this.selectedRoom();
                  if (!rm) return;
                  const bed = rm.beds.find(b => String(b.id) === String(this.bedId));
                  if (bed) this.monthlyRent = bed.rate;
              }
          }" x-init="syncRoom()">
        @csrf

        <div class="border-b border-beige-100 pb-4">
            <h2 class="font-display text-xl font-extrabold text-charcoal-900">Tenant Move-In &amp; Contract Assignment</h2>
            <p class="text-xs text-taupe-500 mt-1">Assign a room and individual bedspace with verified contract rates, deposit tracking, and billing day.</p>
        </div>

        {{-- Account Mode Switcher --}}
        <div class="grid grid-cols-2 gap-3">
            <label class="p-3.5 rounded-2xl border cursor-pointer transition flex items-center gap-2.5 text-sm font-semibold"
                   :class="mode === 'existing' ? 'bg-gold-50 border-gold-400 text-charcoal-900' : 'bg-ivory-100 border-beige-200 text-taupe-600'">
                <input type="radio" name="account_mode" value="existing" x-model="mode" class="text-gold-600 focus:ring-gold-500">
                <span>Select Registered Tenant</span>
            </label>
            <label class="p-3.5 rounded-2xl border cursor-pointer transition flex items-center gap-2.5 text-sm font-semibold"
                   :class="mode === 'new' ? 'bg-gold-50 border-gold-400 text-charcoal-900' : 'bg-ivory-100 border-beige-200 text-taupe-600'">
                <input type="radio" name="account_mode" value="new" x-model="mode" class="text-gold-600 focus:ring-gold-500">
                <span>Register Walk-In Tenant</span>
            </label>
        </div>

        <div x-show="mode === 'existing'" class="space-y-4">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Registered QuickStay Tenant / Room Seeker</label>
                <select name="tenant_user_id" class="qs-input" :required="mode === 'existing'">
                    @foreach($existingSeekers as $seeker)
                        <option value="{{ $seeker->id }}">{{ $seeker->name }} ({{ $seeker->email }}{{ $seeker->phone ? ' • ' . $seeker->phone : '' }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div x-show="mode === 'new'" x-cloak class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 rounded-2xl bg-ivory-100 border border-beige-200">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Full Name</label>
                <input type="text" name="new_name" :required="mode === 'new'" placeholder="e.g. Carlo Dimaculangan" class="qs-input">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Email Address</label>
                <input type="email" name="new_email" :required="mode === 'new'" placeholder="carlo@mindoro.ph" class="qs-input">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Mobile Number</label>
                <input type="text" name="new_phone" :required="mode === 'new'" placeholder="+63 917 555 0199" class="qs-input">
            </div>
        </div>

        {{-- Boarding House, Room & Bedspace --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Boarding House</label>
                <select name="property_id" x-model="propertyId" @change="syncRoom()" required class="qs-input">
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}">{{ $prop->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Room</label>
                <select name="room_id" x-model="roomId" @change="syncRoom()" required class="qs-input">
                    <template x-for="r in filteredRooms()" :key="r.id">
                        <option :value="String(r.id)" :selected="String(r.id) === String(roomId)" x-text="r.label"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Available Bedspace</label>
                <select name="bedspace_id" x-model="bedId" @change="syncBedRate()" class="qs-input">
                    <option value="">Room-level / Any Open Bed</option>
                    <template x-for="b in (selectedRoom()?.beds || [])" :key="b.id">
                        <option :value="String(b.id)" :selected="String(b.id) === String(bedId)" x-text="b.label"></option>
                    </template>
                </select>
            </div>
        </div>

        {{-- Financials & Dates --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Monthly Rent (₱)</label>
                <input type="number" name="monthly_rent" step="0.01" min="0" x-model="monthlyRent" required class="qs-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Security Deposit (₱)</label>
                <input type="number" name="security_deposit" step="0.01" min="0" x-model="deposit" class="qs-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Advance Payment (₱)</label>
                <input type="number" name="advance_payment" step="0.01" min="0" x-model="advance" class="qs-input font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Move-In / Start Date</label>
                <input type="date" name="start_date" value="{{ now()->toDateString() }}" required class="qs-input">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Contract End Date</label>
                <input type="date" name="end_date" value="{{ now()->addMonths(6)->toDateString() }}" required class="qs-input">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Monthly Due Day (1-28)</label>
                <input type="number" name="due_day" min="1" max="28" x-model="dueDay" required class="qs-input font-mono">
            </div>
        </div>

        {{-- Emergency Contact & School/Work --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Emergency Contact Name</label>
                <input type="text" name="emergency_contact_name" placeholder="Parent / Guardian" class="qs-input">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Emergency Phone</label>
                <input type="text" name="emergency_contact_phone" placeholder="+63 9XX XXX XXXX" class="qs-input">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">School / Workplace</label>
                <input type="text" name="school_or_workplace" placeholder="e.g. MinSU / DWCC / Capitol" class="qs-input">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Contract &amp; Move-In Notes</label>
            <textarea name="notes" rows="2" placeholder="Optional orientation notes, key issuance, or utilities agreement..." class="qs-input"></textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-beige-100">
            <a href="{{ route('owner.tenants.index') }}" class="qs-btn-cream px-5 py-2.5 rounded-full text-xs font-bold">Cancel</a>
            <button type="submit" class="qs-btn-gold px-6 py-2.5 rounded-full text-sm font-bold shadow-sm">
                Assign Bedspace &amp; Activate Contract
            </button>
        </div>
    </form>
</div>
@endsection
