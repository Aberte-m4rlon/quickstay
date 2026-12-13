<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyFeedback;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['owner', 'feedbacks'])
            ->where('is_verified', true);

        if ($search = trim((string) $request->input('search', ''))) {
            $op = \DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $op) {
                $q->where('title', $op, "%{$search}%")
                  ->orWhere('address', $op, "%{$search}%")
                  ->orWhere('city', $op, "%{$search}%")
                  ->orWhere('property_type', $op, "%{$search}%");
            });
        }

        if ($type = $request->input('type')) {
            if ($type !== 'all') {
                $query->where('property_type', $type);
            }
        }

        if ($status = $request->input('status')) {
            if (in_array($status, ['available', 'partial', 'full'], true)) {
                $query->where('status', $status);
            }
        }

        $properties = $query->orderByDesc('is_featured')->latest()->get();
        $propertyTypes = Property::where('is_verified', true)->distinct()->pluck('property_type')->filter()->values();

        $stats = [
            'verified_stays' => Property::where('is_verified', true)->count(),
            'cities' => Property::where('is_verified', true)->whereNotNull('city')->distinct('city')->count('city'),
            'avg_rating' => round((float) (PropertyFeedback::avg('rating') ?? 4.8), 1),
            'verified_owners' => User::where('role', 'owner')->where('is_verified', true)->count(),
        ];

        return view('welcome', compact('properties', 'propertyTypes', 'stats'));
    }

    public function show($id)
    {
        $property = Property::with(['owner', 'feedbacks.user', 'images', 'roommates'])
            ->findOrFail($id);

        return view('renter.show', compact('property'));
    }
}
