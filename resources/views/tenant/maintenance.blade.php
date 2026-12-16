@extends('layouts.renter')

@section('title', 'Maintenance Requests — QuickStay')
@section('page-title', 'Room Maintenance Requests')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5">
        @if($activeContract)
            <form method="POST" action="{{ route('tenant.maintenance.store') }}" enctype="multipart/form-data" class="qs-card p-6 space-y-4">
                @csrf
                <h2 class="font-bold text-base text-charcoal-900">Report a Room / Facility Issue</h2>
                <p class="text-xs text-taupe-500">Linked Stay: {{ $activeContract->property?->title }} &bull; {{ $activeContract->room?->room_number }}</p>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Issue Category</label>
                        <select name="category" class="qs-input text-xs">
                            <option value="general">General</option>
                            <option value="plumbing">Plumbing &amp; Water</option>
                            <option value="electrical">Electrical</option>
                            <option value="appliance">Appliance / AC</option>
                            <option value="furniture">Bed / Lock / Furniture</option>
                            <option value="internet">Wi-Fi / Network</option>
                            <option value="security">Security / Gate</option>
                            <option value="cleaning">Cleaning / Sanitation</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Priority</label>
                        <select name="priority" class="qs-input text-xs">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent (Safety / Utility)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Issue Title</label>
                    <input type="text" name="title" required maxlength="160" placeholder="e.g. Leaking faucet in restroom" class="qs-input">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Description</label>
                    <textarea name="description" rows="4" required maxlength="1500" placeholder="Describe the room/bedspace location and problem..." class="qs-input"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Photo Attachment (Optional)</label>
                    <input type="file" name="photo" accept="image/*" data-image-optimize data-max-dimension="1400" data-max-kb="550" class="text-xs w-full text-taupe-600">
                </div>
                <button type="submit" class="qs-btn-gold w-full py-2.5 rounded-full text-sm">Submit Maintenance Request</button>
            </form>
        @else
            <div class="qs-card p-6 text-sm text-taupe-500">
                Maintenance reporting activates once you have an active boarding contract.
            </div>
        @endif
    </div>

    <div class="lg:col-span-7 space-y-3">
        @forelse($requests as $req)
            <div class="qs-card p-5 space-y-2">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div class="font-bold text-sm text-charcoal-900">{{ $req->title }}</div>
                    <x-status-badge :type="$req->status" />
                </div>
                <p class="text-xs text-taupe-600">{{ $req->description }}</p>
                <div class="text-[11px] text-taupe-400">
                    {{ ucfirst($req->category ?? 'general') }} &bull; Priority: {{ ucfirst($req->priority) }} &bull; Submitted {{ $req->created_at->format('M j, Y') }}
                </div>
                @if($req->photo_url)
                    <div><a href="{{ $req->photo_url }}" target="_blank" class="text-xs font-bold text-gold-700 underline">View Attached Photo</a></div>
                @endif
                @if($req->resolution_notes)
                    <div class="p-3 rounded-xl bg-cream-100 border border-beige-200 text-xs text-charcoal-800">
                        <strong>Owner Update:</strong> {{ $req->resolution_notes }}
                    </div>
                @endif
            </div>
        @empty
            <div class="qs-card p-8 text-center text-sm text-taupe-500">No maintenance requests logged yet.</div>
        @endforelse
    </div>
</div>
@endsection
