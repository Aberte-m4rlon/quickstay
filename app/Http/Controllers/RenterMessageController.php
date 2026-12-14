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

        $threads = collect();
        $grouped = $messages->groupBy(function ($m) use ($renterId) {
            $otherId = $m->user_id === $renterId ? $m->receiver_id : $m->user_id;
            return ($m->property_id ?: 'direct') . ':' . $otherId;
        });

        foreach ($grouped as $msgs) {
            $last = $msgs->last();
            $otherId = $last->user_id === $renterId ? $last->receiver_id : $last->user_id;
            $owner = User::find($otherId);
            if (!$owner) {
                continue;
            }
            $property = $msgs->pluck('property')->filter()->first()
                ?? Property::where('owner_id', $owner->id)->where('is_verified', true)->first();
            if (!$property || !$property->is_verified) {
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

        $messages = $this->scopedThreadMessages($renterId, $owner->id, $property->id);

        Message::where('user_id', $owner->id)
            ->where('receiver_id', $renterId)
            ->where(function ($q) use ($property) {
                $q->where('property_id', $property->id)->orWhereNull('property_id');
            })
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('renter.messages.chat', compact('property', 'owner', 'messages'));
    }

    public function feed(Request $request, Property $property)
    {
        $property->load('owner');
        $owner = $property->owner;
        abort_unless($property->is_verified && $owner !== null, 404);

        $renterId = auth()->id();
        $afterId = (int) $request->query('after_id', 0);

        $messages = $this->scopedThreadMessages($renterId, $owner->id, $property->id, $afterId);

        Message::where('user_id', $owner->id)
            ->where('receiver_id', $renterId)
            ->where(function ($q) use ($property) {
                $q->where('property_id', $property->id)->orWhereNull('property_id');
            })
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'messages' => $messages->map(fn (Message $m) => [
                'id' => $m->id,
                'user_id' => $m->user_id,
                'sender_name' => $m->user_id === $renterId ? 'You' : $owner->name,
                'content' => $m->content,
                'time' => $m->created_at?->format('M j, g:i A') ?? 'Just now',
                'is_mine' => $m->user_id === $renterId,
            ])->values(),
        ]);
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
        abort_unless($receiverId !== null && (int) $receiverId !== (int) auth()->id(), 422);

        $message = Message::create([
            'user_id' => auth()->id(),
            'receiver_id' => $receiverId,
            'property_id' => $property->id,
            'content' => $validated['content'],
            'is_read' => false,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => [
                    'id' => $message->id,
                    'user_id' => $message->user_id,
                    'sender_name' => 'You',
                    'content' => $message->content,
                    'time' => $message->created_at?->format('M j, g:i A') ?? 'Just now',
                    'is_mine' => true,
                ],
            ], 201);
        }

        return redirect()->route('renter.messages.chat', $property->id)
            ->with('success', 'Message sent to property owner.');
    }

    private function scopedThreadMessages(int $renterId, int $ownerId, int $propertyId, int $afterId = 0)
    {
        $query = Message::where(function ($q) use ($renterId, $ownerId) {
            $q->where(function ($pair) use ($renterId, $ownerId) {
                $pair->where('user_id', $renterId)->where('receiver_id', $ownerId);
            })->orWhere(function ($pair) use ($renterId, $ownerId) {
                $pair->where('user_id', $ownerId)->where('receiver_id', $renterId);
            });
        })->where(function ($q) use ($propertyId) {
            $q->where('property_id', $propertyId)->orWhereNull('property_id');
        });

        if ($afterId > 0) {
            $query->where('id', '>', $afterId);
        }

        return $query->orderBy('created_at', 'asc')->orderBy('id', 'asc')->get();
    }
}
