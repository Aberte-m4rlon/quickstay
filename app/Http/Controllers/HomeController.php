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
        $isAuthenticated = auth()->check();

        $query = Property::with(['owner', 'feedbacks'])
            ->where('is_verified', true);

        if ($search = trim((string) $request->input('search', ''))) {
            $op = \DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $op, $isAuthenticated) {
                $q->where('title', $op, "%{$search}%")
                  ->orWhere('city', $op, "%{$search}%")
                  ->orWhere('property_type', $op, "%{$search}%");
                if ($isAuthenticated) {
                    $q->orWhere('address', $op, "%{$search}%");
                }
            });
        }

        if ($city = trim((string) $request->input('city', ''))) {
            if ($city !== 'all') {
                $query->where('city', $city);
            }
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

        if ($maxPrice = $request->input('max_price')) {
            if (is_numeric($maxPrice) && (float) $maxPrice > 0) {
                $query->where('price', '<=', (float) $maxPrice);
            }
        }

        $properties = $query->orderByDesc('is_featured')->latest()->get();

        // Scrollable showcase always presents verified listings (or current matches when filtered)
        $hasActiveFilter = (bool) (
            trim((string) $request->input('search', '')) ||
            ($request->filled('city') && $request->input('city') !== 'all') ||
            ($request->filled('type') && $request->input('type') !== 'all') ||
            $request->filled('status') ||
            $request->filled('max_price')
        );

        $carouselProperties = $hasActiveFilter
            ? $properties
            : Property::with(['owner', 'feedbacks'])
                ->where('is_verified', true)
                ->orderByDesc('is_featured')
                ->latest()
                ->get();

        // Guests get a limited catalog preview slice below the scrollable showcase; members see all
        $guestPreviewLimit = 4;
        $visibleProperties = $isAuthenticated ? $properties : $properties->take($guestPreviewLimit);
        $lockedPropertiesCount = $isAuthenticated ? 0 : max(0, $properties->count() - $guestPreviewLimit);

        $featuredProperties = Property::published()
            ->with(['owner', 'feedbacks', 'rooms.bedspaces'])
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        $recentProperties = Property::published()
            ->with(['owner', 'feedbacks', 'rooms.bedspaces'])
            ->latest()
            ->take(4)
            ->get();

        $propertyTypes = Property::published()->distinct()->pluck('property_type')->filter()->values();
        $cities = Property::published()->whereNotNull('city')->distinct()->orderBy('city')->pluck('city')->filter()->values();
        $provinces = \App\Support\Mindoro::provinceNames();
        $mindoroMunicipalities = \App\Support\Mindoro::municipalities();

        $avgRatingRaw = PropertyFeedback::avg('rating');
        $stats = [
            'verified_stays' => Property::published()->count(),
            'cities' => $cities->count(),
            'avg_rating' => $avgRatingRaw !== null ? round((float) $avgRatingRaw, 1) : 0.0,
            'total_reviews' => PropertyFeedback::count(),
            'verified_owners' => User::where('role', 'owner')->where('is_verified', true)->count(),
            'available_bedspaces' => \App\Models\Bedspace::where('status', 'available')->whereNull('active_tenant_id')->count(),
        ];

        return view('welcome', compact(
            'properties',
            'visibleProperties',
            'lockedPropertiesCount',
            'carouselProperties',
            'featuredProperties',
            'recentProperties',
            'propertyTypes',
            'cities',
            'provinces',
            'mindoroMunicipalities',
            'stats',
            'hasActiveFilter'
        ));
    }

    public function show($id)
    {
        $property = Property::with([
            'owner',
            'feedbacks.user',
            'images',
            'roommates',
            'rooms.bedspaces',
            'houseRulesList',
            'houseAmenities',
        ])->findOrFail($id);

        if (!$property->is_verified) {
            $user = auth()->user();
            abort_unless($user && ($user->isAdmin() || $user->id === $property->owner_id), 404);
        }

        return view('renter.show', compact('property'));
    }
}
