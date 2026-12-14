<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyFeedback;
use App\Models\Review;
use Illuminate\Http\Request;

class PropertyFeedbackController extends Controller
{
    public function store(Request $request, $propertyId)
    {
        $property = Property::where('is_verified', true)->findOrFail($propertyId);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        PropertyFeedback::updateOrCreate(
            ['property_id' => $property->id, 'user_id' => auth()->id()],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null]
        );

        Review::updateOrCreate(
            ['property_id' => $property->id, 'user_id' => auth()->id()],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null]
        );

        return back()->with('success', 'Thank you! Your resident review has been saved.');
    }

    public function destroy($propertyId, $feedbackId)
    {
        $feedback = PropertyFeedback::where('property_id', $propertyId)->findOrFail($feedbackId);
        $user = auth()->user();

        abort_unless($user && ($feedback->user_id === $user->id || $user->role === 'admin'), 403);

        Review::where('property_id', $propertyId)
            ->where('user_id', $feedback->user_id)
            ->delete();

        $feedback->delete();

        return back()->with('success', 'Review removed.');
    }
}
