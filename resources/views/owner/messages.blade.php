@extends('layouts.owner')

@section('title', 'Owner Conversations — MindoroStay')
@section('page-title', 'Owner Conversations')

@section('content')
<div class="space-y-6">
    @php
        $ownerId = auth()->id();
        $renterIds = $messages->where('user_id', '!=', $ownerId)->pluck('user_id')->unique()->values();
    @endphp

    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-extrabold text-charcoal-900">Owner Conversations</h1>
            <p class="text-sm text-taupe-500 mt-1">Manage chats with your renters.</p>
        </div>
        <a href="{{ route('owner.dashboard') }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs sm:text-sm inline-flex items-center gap-1.5">
            <x-icon name="arrow-left" class="w-4 h-4 text-gold-600" />
            <span>Back to Portfolio</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <aside class="qs-card p-4 space-y-3">
            <h2 class="text-sm font-bold uppercase tracking-wider text-taupe-500">Active Conversations</h2>
            @if($renterIds->isEmpty())
                <p class="text-sm text-taupe-500">No renter conversations yet.</p>
            @else
                <ul class="space-y-2">
                    @foreach($renterIds as $renterId)
                        @php
                            $repMsg = $messages->firstWhere('user_id', $renterId);
                            $renterName = optional($repMsg->user)->name ?? 'Renter #' . $renterId;
                            $count = $messages->where('user_id', $renterId)->count();
                        @endphp
                        <li>
                            <a href="#conversation-{{ $renterId }}" class="block px-4 py-3 rounded-xl border border-beige-200 bg-ivory-100 hover:bg-cream-100 transition">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <div class="font-bold text-sm text-charcoal-900">{{ $renterName }}</div>
                                        <div class="text-xs text-taupe-500">Messages: {{ $count }}</div>
                                    </div>
                                    <x-icon name="arrow-right" class="w-4 h-4 text-gold-600" />
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </aside>

        <div class="lg:col-span-2 space-y-6">
            @if($renterIds->isEmpty())
                <div class="qs-card p-8 text-center text-taupe-500 text-sm">
                    No renter messages found yet.
                </div>
            @else
                @foreach($renterIds as $renterId)
                    @php
                        $repMsg = $messages->firstWhere('user_id', $renterId);
                        $renterName = optional($repMsg->user)->name ?? 'Renter #' . $renterId;
                        $renterPropertyIds = $messages->where('user_id', $renterId)->pluck('property_id')->filter()->unique()->values();
                        $conversation = $messages->filter(function($m) use ($renterId, $ownerId, $renterPropertyIds) {
                            if($m->user_id == $renterId) return true;
                            if($m->user_id == $ownerId && $m->property_id && $renterPropertyIds->contains($m->property_id)) return true;
                            return false;
                        })->sortBy('created_at')->values();
                        $replyPropertyId = $renterPropertyIds->first() ?? null;
                    @endphp

                    <section id="conversation-{{ $renterId }}" class="qs-card overflow-hidden">
                        <div class="p-4 bg-charcoal-900 text-ivory-100 flex justify-between items-center">
                            <div>
                                <h3 class="font-bold text-base text-white">{{ $renterName }}</h3>
                                <div class="text-xs text-ivory-200/80">
                                    {{ $conversation->count() }} {{ Str::plural('message', $conversation->count()) }}
                                    @if($replyPropertyId) &bull; Property #{{ $replyPropertyId }} @endif
                                </div>
                            </div>
                        </div>

                        <div class="p-4 space-y-3 bg-ivory-100 max-h-80 overflow-y-auto">
                            @forelse($conversation as $msg)
                                @if($msg->user_id == $ownerId)
                                    <div class="flex justify-end">
                                        <div class="max-w-[75%] text-right">
                                            <div class="inline-block bg-charcoal-900 text-ivory-100 px-4 py-2 rounded-2xl rounded-br-sm text-sm break-words">
                                                {{ $msg->content }}
                                            </div>
                                            <div class="text-[11px] text-taupe-500 mt-1">{{ $msg->created_at->format('M j, g:i A') }}</div>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex justify-start">
                                        <div class="max-w-[75%]">
                                            <div class="inline-block bg-white border border-beige-200 text-charcoal-900 px-4 py-2 rounded-2xl rounded-bl-sm text-sm break-words">
                                                {{ $msg->content }}
                                            </div>
                                            <div class="text-[11px] text-taupe-500 mt-1">{{ $msg->created_at->format('M j, g:i A') }}</div>
                                        </div>
                                    </div>
                                @endif
                            @empty
                                <p class="text-sm text-taupe-500">No messages yet.</p>
                            @endforelse
                        </div>

                        <form class="p-3 bg-white border-t border-beige-200 flex gap-2" method="POST" action="{{ route('owner.messages.send') }}">
                            @csrf
                            <input type="hidden" name="receiver_id" value="{{ $renterId }}">
                            @if($replyPropertyId)
                                <input type="hidden" name="property_id" value="{{ $replyPropertyId }}">
                            @endif
                            <input type="text" name="content" placeholder="Type your reply..."
                                   class="min-w-0 flex-1 min-h-[44px] px-4 py-2 rounded-xl border border-beige-200 bg-ivory-100 text-sm text-charcoal-900" required>
                            <button type="submit" class="qs-btn-gold shrink-0 whitespace-nowrap px-5 py-2 rounded-full text-sm">Send</button>
                        </form>
                    </section>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection
