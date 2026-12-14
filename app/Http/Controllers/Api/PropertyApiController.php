<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyApiController extends Controller
{
    /**
     * Cross-driver geospatial boarding house search API (PostgreSQL, MySQL, SQLite).
     */
    public function index(Request $req)
    {
        $validated = $req->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'radius' => ['nullable', 'numeric', 'min:0.5', 'max:150'],
        ]);

        $lat = (float) $validated['lat'];
        $lng = (float) $validated['lng'];
        $radius = (float) ($validated['radius'] ?? 25);

        $properties = Property::with('feedbacks')
            ->where('is_verified', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function (Property $property) use ($lat, $lng) {
                $distanceKm = $this->haversineKm($lat, $lng, (float) $property->latitude, (float) $property->longitude);

                return [
                    'id' => $property->id,
                    'title' => $property->title,
                    'property_type' => $property->property_type,
                    'city' => $property->city,
                    'price' => (float) $property->price,
                    'status' => $property->status,
                    'latitude' => (float) $property->latitude,
                    'longitude' => (float) $property->longitude,
                    'image' => $property->display_image,
                    'rating' => $property->average_rating,
                    'distance_km' => round($distanceKm, 2),
                    'url' => route('stays.show', $property->id),
                ];
            })
            ->filter(fn (array $item) => $item['distance_km'] <= $radius)
            ->sortBy('distance_km')
            ->values();

        return response()->json([
            'center' => ['lat' => $lat, 'lng' => $lng],
            'radius_km' => $radius,
            'count' => $properties->count(),
            'data' => $properties,
        ]);
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(max(0.0, 1 - $a)));

        return $earthRadiusKm * $c;
    }
}
