@extends('layouts.renter')

@section('title', 'Maintenance Requests — QuickStay')
@section('page-title', 'Room Maintenance Requests')

@section('topbar-actions')
    @if($activeContract)
        <button type="button" data-open-dialog="tenantMaintenanceModal" class="qs-shine qs-btn-gold px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5 shadow-sm">
            <x-icon name="wrench" class="w-3.5 h-3.5" />
            <span>Report Issue</span>
        </button>
    @endif
@endsection

@section('content')
<div class="space-y-6">
    @if($activeContract)
        <div class="qs-card p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-lg font-extrabold text-charcoal-900">Facility &amp; Room Maintenance</h2>
                <p class="text-xs sm:text-sm text-taupe-500 mt-0.5">Linked Stay: {{ $activeContract->property?->title }} &bull; {{ $activeContract->room?->room_number }}</p>
            </div>
            <button type="button" data-open-dialog="tenantMaintenanceModal" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold inline-flex items-center gap-2 shrink-0 self-start sm:self-auto">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Report Room / Facility Issue</span>
            </button>
        </div>
    @else
        <div class="qs-card p-6 text-sm text-taupe-500">
            Maintenance reporting activates once you have an active boarding contract.
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($requests as $req)
            <article class="qs-card p-5 space-y-2.5">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div class="font-bold text-base text-charcoal-900">{{ $req->title }}</div>
                    <x-status-badge :type="$req->status" />
                </div>
                <p class="text-xs sm:text-sm text-taupe-600">{{ $req->description }}</p>
                <div class="text-[11px] text-taupe-400">
                    {{ ucfirst($req->category ?? 'general') }} &bull; Priority: {{ ucfirst($req->priority) }} &bull; Submitted {{ $req->created_at->format('M j, Y') }}
                </div>
                @if($req->photo_url)
                    <div>
                        <button type="button" data-open-dialog="imagePreviewModal" data-dialog-image="{{ $req->photo_url }}" data-dialog-title="{{ $req->title }}" class="text-xs font-bold text-gold-700 underline inline-flex items-center gap-1">
                            <x-icon name="camera" class="w-3.5 h-3.5" />
                            <span>View Attached Photo</span>
                        </button>
                    </div>
                @endif
                @if($req->resolution_notes)
                    <div class="p-3 rounded-xl bg-cream-100 border border-beige-200 text-xs text-charcoal-800">
                        <strong>Owner Update:</strong> {{ $req->resolution_notes }}
                    </div>
                @endif
            </article>
        @empty
            <div class="md:col-span-2 qs-card p-10 text-center space-y-3">
                <x-icon name="wrench" class="w-8 h-8 text-taupe-400 mx-auto" />
                <div class="text-sm text-taupe-500">No maintenance requests logged yet.</div>
                @if($activeContract)
                    <button type="button" data-open-dialog="tenantMaintenanceModal" class="qs-btn-gold inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-xs font-bold">
                        <x-icon name="plus" class="w-4 h-4" />
                        <span>Submit First Request</span>
                    </button>
                @endif
            </div>
        @endforelse
    </div>
</div>

@if($activeContract)
<dialog id="tenantMaintenanceModal" class="qs-dialog" closedby="any" aria-labelledby="tenantMaintModalTitle" @if(old('_modal') === 'tenantMaintenanceModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="wrench" class="w-5 h-5" />
                </div>
                <div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Maintenance Request</span>
                    <h2 id="tenantMaintModalTitle" class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Report Room / Facility Issue</h2>
                    <p class="text-xs text-taupe-500 mt-0.5">{{ $activeContract->property?->title }} &bull; {{ $activeContract->room?->room_number }}</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close maintenance modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0 transition">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <form method="POST" action="{{ route('tenant.maintenance.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="tenantMaintenanceModal">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="tm-category" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Issue Category</label>
                    <select id="tm-category" name="category" class="qs-input text-xs">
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
                    <label for="tm-priority" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Priority</label>
                    <select id="tm-priority" name="priority" class="qs-input text-xs">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent (Safety / Utility)</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="tm-title" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Issue Title</label>
                <input id="tm-title" type="text" name="title" value="{{ old('title') }}" required maxlength="160" placeholder="e.g. Leaking faucet in restroom" class="qs-input">
            </div>
            <div>
                <label for="tm-desc" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Description</label>
                <textarea id="tm-desc" name="description" rows="4" required maxlength="1500" placeholder="Describe the room/bedspace location and problem..." class="qs-input">{{ old('description') }}</textarea>
            </div>
            <div>
                <label for="tm-photo" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Photo Attachment (Optional)</label>
                <input id="tm-photo" type="file" name="photo" accept="image/*"
                    data-image-optimize
                    data-image-status="tenantMaintPhotoStatus"
                    data-max-dimension="1400"
                    data-max-kb="550"
                    class="w-full px-3 py-2 rounded-xl border border-beige-200 bg-ivory-100 text-xs text-taupe-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gold-500 file:text-charcoal-900">
                <p id="tenantMaintPhotoStatus" class="mt-1 text-[11px] font-medium text-taupe-500 hidden"></p>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[44px]">Cancel</button>
                <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[44px]">Submit Request</button>
            </div>
        </form>
    </div>
</dialog>
@endif

<x-image-preview-modal />
@endsection
