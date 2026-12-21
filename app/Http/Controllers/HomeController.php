<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyFeedback;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $isAuthenticated = auth()->check();
        $hasActiveFilter = (bool) (
            trim((string) $request->input('search', '')) ||
            ($request->filled('city') && $request->input('city') !== 'all') ||
            ($request->filled('type') && $request->input('type') !== 'all') ||
            $request->filled('status') ||
            $request->filled('max_price')
        );

        $buildCatalogStats = static function (int $cityCountFallback = 0): array {
            $t = DB::connection()->getDriverName() === 'sqlite' ? '1' : 'true';
            $agg = DB::selectOne("
                SELECT
                    (SELECT COUNT(*) FROM properties WHERE is_verified = {$t} AND (publication_status = 'published' OR publication_status IS NULL)) AS verified_stays,
                    (SELECT COUNT(*) FROM property_feedback) AS total_reviews,
                    (SELECT AVG(rating) FROM property_feedback) AS avg_rating,
                    (SELECT COUNT(*) FROM users WHERE role = 'owner' AND is_verified = {$t}) AS verified_owners,
                    (SELECT COUNT(*) FROM bedspaces WHERE status = 'available' AND active_tenant_id IS NULL) AS available_bedspaces
            ");

            return [
                'verified_stays' => (int) ($agg->verified_stays ?? 0),
                'cities' => $cityCountFallback,
                'avg_rating' => $agg?->avg_rating !== null ? round((float) $agg->avg_rating, 1) : 0.0,
                'total_reviews' => (int) ($agg->total_reviews ?? 0),
                'verified_owners' => (int) ($agg->verified_owners ?? 0),
                'available_bedspaces' => (int) ($agg->available_bedspaces ?? 0),
            ];
        };

        $loadUnfilteredBundle = static function () use ($buildCatalogStats): array {
            $allVerified = Property::with(['owner:id,name,is_verified'])
                ->withCount('feedbacks')
                ->withAvg('feedbacks', 'rating')
                ->where('is_verified', true)
                ->orderByDesc('is_featured')
                ->latest()
                ->get();

            $published = $allVerified->filter(
                fn (Property $p) => $p->publication_status === 'published' || $p->publication_status === null
            );

            $propertyTypes = $published->pluck('property_type')->filter()->unique()->values();
            $cities = $published->pluck('city')->filter()->unique()->sort()->values();
            $stats = $buildCatalogStats($cities->count());

            return [
                'properties' => $published->values(),
                'featuredProperties' => $published->where('is_featured', true)->take(6)->values(),
                'recentProperties' => $published->sortByDesc('created_at')->take(4)->values(),
                'propertyTypes' => $propertyTypes,
                'cities' => $cities,
                'stats' => $stats,
            ];
        };

        if (!$hasActiveFilter) {
            $bundle = app()->runningUnitTests()
                ? $loadUnfilteredBundle()
                : Cache::remember('qs_home_public_v2', 45, $loadUnfilteredBundle);

            $properties = $bundle['properties'];
            $carouselProperties = $properties;
            $featuredProperties = $bundle['featuredProperties'];
            $recentProperties = $bundle['recentProperties'];
            $propertyTypes = $bundle['propertyTypes'];
            $cities = $bundle['cities'];
            $stats = $bundle['stats'];
        } else {
            $query = Property::published()
                ->with(['owner:id,name,is_verified'])
                ->withCount('feedbacks')
                ->withAvg('feedbacks', 'rating');

            if ($search = trim((string) $request->input('search', ''))) {
                $op = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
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
                if (in_array($status, ['available', 'partial', 'full', 'reserved', 'maintenance'], true)) {
                    $query->where('status', $status);
                }
            }

            if ($maxPrice = $request->input('max_price')) {
                if (is_numeric($maxPrice) && (float) $maxPrice > 0) {
                    $query->where('price', '<=', (float) $maxPrice);
                }
            }

            $properties = $query->orderByDesc('is_featured')->latest()->get();
            $carouselProperties = $properties;

            $metaBundle = app()->runningUnitTests()
                ? null
                : Cache::get('qs_home_public_v2');

            if (is_array($metaBundle)) {
                $featuredProperties = $metaBundle['featuredProperties'];
                $recentProperties = $metaBundle['recentProperties'];
                $propertyTypes = $metaBundle['propertyTypes'];
                $cities = $metaBundle['cities'];
                $stats = $metaBundle['stats'];
            } else {
                $metaRows = Property::published()->get(['property_type', 'city']);
                $propertyTypes = $metaRows->pluck('property_type')->filter()->unique()->values();
                $cities = $metaRows->pluck('city')->filter()->unique()->sort()->values();
                $featuredProperties = $properties->where('is_featured', true)->take(6)->values();
                $recentProperties = $properties->sortByDesc('created_at')->take(4)->values();
                $stats = $buildCatalogStats($cities->count());
            }
        }

        // Guests get a limited catalog preview slice below the scrollable showcase; members see all
        $guestPreviewLimit = 4;
        $visibleProperties = $isAuthenticated ? $properties : $properties->take($guestPreviewLimit);
        $lockedPropertiesCount = $isAuthenticated ? 0 : max(0, $properties->count() - $guestPreviewLimit);

        $provinces = \App\Support\Mindoro::provinceNames();
        $mindoroMunicipalities = \App\Support\Mindoro::municipalities();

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
            'owner:id,name,is_verified,phone,contact_number,avatar,profile_photo',
            'feedbacks.user:id,name,avatar,profile_photo',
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
