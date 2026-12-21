<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Message;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::published()
            ->with(['owner:id,name,is_verified'])
            ->withCount('feedbacks')
            ->withAvg('feedbacks', 'rating');

        if ($search = trim((string) $request->input('search', ''))) {
            $op = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $op) {
                $q->where('title', $op, "%{$search}%")
                  ->orWhere('address', $op, "%{$search}%")
                  ->orWhere('city', $op, "%{$search}%")
                  ->orWhere('barangay', $op, "%{$search}%")
                  ->orWhere('province', $op, "%{$search}%")
                  ->orWhere('property_type', $op, "%{$search}%")
                  ->orWhere('description', $op, "%{$search}%");
            });
        }

        if ($province = trim((string) $request->input('province', ''))) {
            if ($province !== 'all') {
                $query->where('province', $province);
            }
        }

        if ($status = $request->input('status')) {
            if (in_array($status, ['available', 'partial', 'full', 'reserved', 'maintenance'], true)) {
                $query->where('status', $status);
            }
        }

        if ($type = $request->input('type')) {
            if ($type !== 'all') {
                $query->where('property_type', $type);
            }
        }

        if ($request->boolean('wifi')) {
            $query->where('has_wifi', true);
        }
        if ($request->boolean('ac')) {
            $query->where('has_ac', true);
        }
        if ($request->boolean('furnished')) {
            $query->where('furnished', true);
        }

        if ($maxPrice = $request->input('max_price')) {
            if (is_numeric($maxPrice) && (float) $maxPrice > 0) {
                $query->where('price', '<=', (float) $maxPrice);
            }
        }

        if ($request->boolean('saved')) {
            $query->whereHas('favoritedBy', fn ($q) => $q->where('users.id', auth()->id()));
        }

        $sort = $request->input('sort', 'featured');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'newest' => $query->latest(),
            default => $query->orderByDesc('is_featured')->latest(),
        };

        $properties = $query->get();

        $hasActiveFilter = (bool) (
            trim((string) $request->input('search', '')) ||
            ($request->filled('province') && $request->input('province') !== 'all') ||
            $request->filled('status') ||
            ($request->filled('type') && $request->input('type') !== 'all') ||
            $request->boolean('wifi') ||
            $request->boolean('ac') ||
            $request->boolean('furnished') ||
            $request->filled('max_price') ||
            $request->boolean('saved')
        );

        if (!$hasActiveFilter) {
            $featuredProperties = $properties
                ->sortByDesc(fn ($p) => ($p->is_featured ? 1 : 0) * 10000000000 + ($p->created_at?->timestamp ?? 0))
                ->take(5)
                ->values();

            $propertyTypes = $properties->pluck('property_type')->filter()->unique()->values();
        } else {
            $featuredProperties = Property::published()
                ->with(['owner:id,name,is_verified'])
                ->withCount('feedbacks')
                ->withAvg('feedbacks', 'rating')
                ->orderByDesc('is_featured')
                ->latest()
                ->take(5)
                ->get();

            $propertyTypes = Property::published()
                ->distinct()
                ->pluck('property_type')
                ->filter()
                ->values();
        }

        $myInquiries = Inquiry::with(['property:id,owner_id,title', 'property.owner:id,name,is_verified'])
            ->where('user_id', auth()->id())
            ->latest()
            ->take(10)
            ->get();

        $unreadMessagesCount = auth()->user()->unreadMessagesCount();

        $respondedInquiriesCount = Inquiry::where('user_id', auth()->id())
            ->where(function ($q) {
                $q->where('status', 'responded')
                  ->orWhereIn('decision', ['approved', 'declined']);
            })
            ->count();

        return view('renter.dashboard', compact(
            'properties',
            'featuredProperties',
            'propertyTypes',
            'myInquiries',
            'unreadMessagesCount',
            'respondedInquiriesCount'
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

        abort_unless($property->is_verified, 404);

        return view('renter.show', compact('property'));
    }
}
