@extends(auth()->check() && auth()->user()->role === 'renter' ? 'layouts.renter' : 'layouts.app')

@section('title', $property->title . ' — QuickStay')
@section('page-title', $property->title)

@php
    $avg = round((float) ($property->feedbacks->avg('rating') ?? 0), 1);
    $totalReviews = $property->feedbacks->count();
    $amenities = is_array($property->amenities) ? $property->amenities : [];
    $gallery = $property->images->pluck('url')->filter()->values();
    if ($gallery->isEmpty()) {
        $gallery = collect([$property->display_image]);
    } elseif (!$gallery->contains($property->display_image)) {
        $gallery->prepend($property->display_image);
    }
    $isWrapperPublic = !(auth()->check() && auth()->user()->role === 'renter');
@endphp

@section('content')
<div class="{{ $isWrapperPublic ? 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8' : '' }} space-y-8">
    {{-- Breadcrumb / Back --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ auth()->check() && auth()->user()->role === 'renter' ? route('renter.dashboard') : route('home') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-forest-700 hover:text-forest-900">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Back to listings</span>
        </a>

        <div class="flex items-center gap-2">
            <x-status-badge :type="$property->status" />
            <x-status-badge :type="$property->is_verified ? 'verified' : 'pending'" />
        </div>
    </div>

    {{-- Photo Showcase --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="lg:col-span-8 rounded-3xl overflow-hidden bg-ivory-200 aspect-[16/10] border border-slate-200 shadow-soft">
            <img id="mainPropertyPhoto" src="{{ $property->display_image }}" alt="{{ $property->title }}" fetchpriority="high" class="w-full h-full object-cover">
        </div>
        <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-4">
            @foreach($gallery->take(2) as $gIdx => $photoUrl)
                <button type="button" data-swap-photo="{{ $photoUrl }}" class="rounded-2xl overflow-hidden border-2 border-transparent hover:border-forest-600 focus-visible:border-forest-700 aspect-[16/10] bg-ivory-200 transition text-left">
                    <img src="{{ $photoUrl }}" alt="{{ $property->title }} photo {{ $gIdx + 1 }}" class="w-full h-full object-cover">
                </button>
            @endforeach
        </div>
    </div>

    {{-- Two-Column Detail + Action Sidebar --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Main Details --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="qs-card p-6 sm:p-8 space-y-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-forest-50 text-forest-800 text-xs font-semibold mb-2">
                            {{ $property->property_type ?? 'Apartment' }}
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900">{{ $property->title }}</h1>
                        <p class="text-sm text-slate-600 mt-1 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-forest-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1112 0c0 4.67-6 10-6 10z" />
                                <circle cx="12" cy="11" r="2.2" />
                            </svg>
                            <span>{{ $property->address }}</span>
                        </p>
                    </div>

                    <div class="px-4 py-2.5 rounded-2xl bg-amber-50 border border-amber-200 text-right">
                        <div class="flex items-center gap-1.5 font-bold text-amber-900">
                            <span class="text-amber-500 text-lg" aria-hidden="true">★</span>
                            <span>{{ $avg > 0 ? number_format($avg, 1) : 'New' }}</span>
                            <span class="text-xs font-normal text-amber-800">({{ $totalReviews }} {{ Str::plural('review', $totalReviews) }})</span>
                        </div>
                    </div>
                </div>

                {{-- Capacity Metrics --}}
                <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-slate-100">
                    <div class="p-3.5 rounded-xl bg-ivory-100">
                        <dt class="text-xs font-semibold text-slate-500 uppercase">Monthly Rate</dt>
                        <dd class="text-lg font-bold font-mono text-forest-900 mt-0.5">₱{{ number_format($property->price, 0) }}</dd>
                    </div>
                    <div class="p-3.5 rounded-xl bg-ivory-100">
                        <dt class="text-xs font-semibold text-slate-500 uppercase">Max Capacity</dt>
                        <dd class="text-lg font-bold font-mono text-forest-900 mt-0.5">{{ $property->capacity ?? 1 }} {{ Str::plural('guest', $property->capacity ?? 1) }}</dd>
                    </div>
                    <div class="p-3.5 rounded-xl bg-ivory-100">
                        <dt class="text-xs font-semibold text-slate-500 uppercase">Open Units / Beds</dt>
                        <dd class="text-lg font-bold font-mono text-forest-900 mt-0.5">{{ $property->available_rooms ?? 0 }} open</dd>
                    </div>
                </dl>

                <div class="space-y-2 pt-2">
                    <h2 class="text-lg font-bold text-forest-900">About this stay</h2>
                    <p class="text-slate-700 leading-relaxed">{{ $property->description ?: 'Clean, comfortable urban accommodation listed on QuickStay.' }}</p>
                </div>

                @if(count($amenities) > 0)
                    <div class="space-y-3 pt-2">
                        <h2 class="text-lg font-bold text-forest-900">Included Amenities</h2>
                        <ul class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach($amenities as $item)
                                <li class="flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-ivory-100 border border-ivory-200 text-sm font-medium text-forest-900">
                                    <svg class="w-4 h-4 text-forest-600 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(!empty($property->rules))
                    <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 space-y-1">
                        <h2 class="text-sm font-bold text-amber-950">House Rules & Lease Terms</h2>
                        <p class="text-sm text-amber-900">{{ $property->rules }}</p>
                    </div>
                @endif

                @if($property->roommates->isNotEmpty())
                    <div class="space-y-3 pt-2">
                        <h2 class="text-lg font-bold text-forest-900">Current Housemates</h2>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach($property->roommates as $mate)
                                <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-forest-50 border border-forest-100 text-sm">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                    <span class="font-medium text-forest-900">{{ $mate->name }}</span>
                                    <span class="text-xs text-forest-700">• {{ $mate->status }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Feedbacks & Reviews --}}
            <section class="qs-card p-6 sm:p-8 space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-forest-900">Resident Reviews ({{ $totalReviews }})</h2>
                    @if($avg > 0)
                        <span class="text-sm font-bold text-amber-700">{{ number_format($avg, 1) }} / 5.0 average</span>
                    @endif
                </div>

                <div class="space-y-4">
                    @forelse($property->feedbacks as $f)
                        <article class="p-4 rounded-2xl bg-ivory-100 border border-ivory-200 space-y-2">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-full bg-forest-700 text-white text-xs font-bold flex items-center justify-center">
                                        {{ $f->user?->initials ?? 'R' }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-sm text-forest-900">{{ $f->user->name ?? 'Verified Resident' }}</div>
                                        <div class="text-xs text-slate-500">{{ $f->created_at?->diffForHumans() }}</div>
                                    </div>
                                </div>
                                <div class="text-amber-500 text-sm font-bold" aria-label="{{ $f->rating }} out of 5 stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $f->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-sm text-slate-700 leading-relaxed">{{ $f->comment }}</p>
                        </article>
                    @empty
                        <p class="text-sm text-slate-500 italic">No resident feedback posted yet. Be the first to share your experience!</p>
                    @endforelse
                </div>

                @auth
                    <div class="pt-6 border-t border-slate-200">
                        <h3 class="text-lg font-bold text-forest-900 mb-3">Leave Feedback</h3>
                        <form action="{{ route('property.feedback.store', $property->id) }}" method="POST" class="space-y-4">
                            @csrf
                            <fieldset>
                                <legend class="block text-sm font-semibold text-forest-900 mb-1.5">Your Rating</legend>
                                <div class="qs-stars-input">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="star-{{ $i }}" name="rating" value="{{ $i }}" required>
                                        <label for="star-{{ $i }}" aria-label="{{ $i }} {{ Str::plural('star', $i) }}">★</label>
                                    @endfor
                                </div>
                            </fieldset>

                            <div>
                                <label for="feedback-comment" class="block text-sm font-semibold text-forest-900 mb-1.5">Your Review</label>
                                <textarea id="feedback-comment" name="comment" rows="3" required placeholder="Share what stood out about the space, Wi-Fi, and host..."
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600"></textarea>
                            </div>

                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition min-h-[44px]">
                                Submit Feedback
                            </button>
                        </form>
                    </div>
                @endauth
            </section>
        </div>

        {{-- Right Sticky Booking & Host Card --}}
        <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
            <div class="qs-card p-6 space-y-5">
                <div class="flex items-baseline justify-between border-b border-slate-100 pb-4">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Monthly Rent</div>
                        <div class="text-3xl font-extrabold font-mono text-forest-900">₱{{ number_format($property->price, 0) }}</div>
                    </div>
                    <x-status-badge :type="$property->status" />
                </div>

                {{-- Host Summary --}}
                <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-ivory-100 border border-ivory-200">
                    <div class="w-11 h-11 rounded-full bg-forest-800 text-white font-bold flex items-center justify-center shrink-0">
                        {{ $property->owner?->initials ?? 'H' }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-sm text-forest-900 truncate">{{ $property->owner->name ?? 'Property Owner' }}</div>
                        <div class="text-xs text-forest-700 flex items-center gap-1">
                            @if($property->owner?->is_verified)
                                <span>✓ ID-Verified Host</span>
                            @else
                                <span>Registered Host</span>
                            @endif
                        </div>
                    </div>
                </div>

                @auth
                    @if(auth()->user()->role === 'renter')
                        <a href="{{ route('renter.messages.chat', $property->id) }}"
                           class="w-full min-h-[46px] px-5 py-3 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold flex items-center justify-center gap-2 shadow-sm transition">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>Message Owner Directly</span>
                        </a>

                        <form action="{{ route('renter.inquiries.store', $property->id) }}" method="POST" class="space-y-3 pt-3 border-t border-slate-100">
                            @csrf
                            <label for="sidebar-inquiry" class="block text-sm font-semibold text-forest-900">Send Viewing Inquiry</label>
                            <textarea id="sidebar-inquiry" name="message" rows="3" required placeholder="Share your target move-in date or questions..."
                                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600"></textarea>
                            <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-ivory-200 hover:bg-forest-100 text-forest-900 text-sm font-semibold transition">
                                Send Booking Inquiry
                            </button>
                        </form>
                    @endif
                @else
                    <div class="space-y-3 pt-2">
                        <a href="{{ route('login') }}" class="w-full min-h-[46px] px-5 py-3 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold flex items-center justify-center shadow-sm transition">
                            Sign In to Inquire & Chat
                        </a>
                        <a href="{{ route('register') }}" class="w-full min-h-[44px] px-5 py-2.5 rounded-xl border border-slate-300 hover:bg-ivory-100 text-forest-900 text-sm font-semibold flex items-center justify-center transition">
                            Create Free Renter Account
                        </a>
                    </div>
                @endauth
            </div>
        </aside>
    </div>
</div>

<script>
    document.querySelectorAll('[data-swap-photo]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const main = document.getElementById('mainPropertyPhoto');
            if (main) main.src = btn.getAttribute('data-swap-photo');
        });
    });
</script>
@endsection
