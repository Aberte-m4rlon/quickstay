<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, $propertyId)
    {
        $property = Property::where('is_verified', true)->findOrFail($propertyId);
        $userId = auth()->id();

        $existing = Favorite::where('user_id', $userId)
            ->where('property_id', $property->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $favorited = false;
        } else {
            Favorite::create([
                'user_id' => $userId,
                'property_id' => $property->id,
            ]);
            $favorited = true;
        }

        $count = Favorite::where('user_id', $userId)
            ->whereHas('property', fn ($q) => $q->where('is_verified', true))
            ->count();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'favorited' => $favorited,
                'count' => $count,
                'property_id' => $property->id,
                'message' => $favorited
                    ? "Saved {$property->title} to your favorites."
                    : "Removed {$property->title} from favorites.",
            ]);
        }

        return back()->with('success', $favorited
            ? "Saved {$property->title} to your favorites."
            : "Removed {$property->title} from favorites.");
    }
}
