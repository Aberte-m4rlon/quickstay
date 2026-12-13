<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;

class RenterMessageController extends Controller
{
    public function index()
    {
        $renterId = auth()->id();

        $messages = Message::with(['user', 'receiver', 'property.owner'])
            ->where(function ($q) use ($renterId) {
                $q->where('user_id', $renterId)
                  ->orWhere('receiver_id', $renterId);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // Build threads grouped by property (falling back to owner's first property)
        $threads = collect();
        $grouped = $messages->groupBy(function ($m) use ($renterId) {
            $otherId = $m->user_id === $renterId ? $m->receiver_id : $m->user_id;
            return ($m->property_id ?: 'direct') . ':' . $otherId;
        });

        foreach ($grouped as $key => $msgs) {
            $last = $msgs->last();
            $otherId = $last->user_id === $renterId ? $last->receiver_id : $last->user_id;
            $owner = User::find($otherId);
            if (!$owner) {
                continue;
            }
            $property = $msgs->pluck('property')->filter()->first()
                ?? Property::where('owner_id', $owner->id)->first();
            if (!$property) {
                continue;
            }

            $threads->push([
                'owner' => $owner,
                'property' => $property,
                'last_message' => $last,
                'count' => $msgs->count(),
                'unread_count' => $msgs->where('receiver_id', $renterId)->where('is_read', false)->count(),
            ]);
        }

        $threads = $threads->sortByDesc(fn ($t) => optional($t['last_message'])->created_at)->values();

        return view('renter.messages.index', compact('threads'));
    }

    public function chat(Property $property)
    {
        $property->load('owner');
        $owner = $property->owner;
        abort_unless($property->is_verified && $owner !== null, 404);
        $renterId = auth()->id();

        $messages = Message::where(function ($q) use ($owner, $renterId) {
            $q->where('user_id', $renterId)
              ->where('receiver_id', $owner->id);
        })->orWhere(function ($q) use ($owner, $renterId) {
            $q->where('user_id', $owner->id)
              ->where('receiver_id', $renterId);
        })->orderBy('created_at', 'asc')->get();

        // Mark unread messages from this owner as read
        Message::where('user_id', $owner->id)
            ->where('receiver_id', $renterId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('renter.messages.chat', compact('property', 'owner', 'messages'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'nullable|exists:users,id',
            'property_id' => 'required|exists:properties,id',
            'content' => 'required|string|max:1500',
        ]);

        $property = Property::where('is_verified', true)->findOrFail($validated['property_id']);
        $receiverId = $property->owner_id ?: $validated['receiver_id'];
        abort_unless($receiverId !== null, 404);

        Message::create([
            'user_id' => auth()->id(),
            'receiver_id' => $receiverId,
            'property_id' => $property->id,
            'content' => $validated['content'],
            'is_read' => false,
        ]);

        return redirect()->route('renter.messages.chat', $property->id)
            ->with('success', 'Message sent to property owner.');
    }
}
