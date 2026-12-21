<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Bedspace;
use App\Models\Inquiry;
use App\Models\Location;
use App\Models\Message;
use App\Models\Payment;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Room;
use App\Models\Roommate;
use App\Services\AuditLogService;
use App\Services\OwnerAnalyticsService;
use App\Services\SupabaseStorageService;
use App\Support\Mindoro;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request, OwnerAnalyticsService $analytics)
    {
        $user = auth()->user();
        $analyticsBundle = $analytics->buildDashboardMetrics($user, $request->only([
            'property_id',
            'month',
            'year',
            'payment_status',
        ]));

        $properties = $analyticsBundle['properties'];

        $available = $properties->where('status', 'available')->count();
        $partial = $properties->where('status', 'partial')->count();
        $full = $properties->where('status', 'full')->count();
        $verifiedCount = $properties->where('is_verified', true)->count();

        $propertyIds = $properties->pluck('id');

        $unreadMessages = Message::whereIn('property_id', $propertyIds)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->count();

        $inquiries = Inquiry::with(['user:id,name,email,phone,contact_number', 'property:id,title'])
            ->whereIn('property_id', $propertyIds)
            ->latest()
            ->take(20)
            ->get();

        $newInquiriesCount = $inquiries->where('status', 'new')->count();

        $totalRooms = $analyticsBundle['stats']['total_rooms'];
        $totalBeds = $analyticsBundle['stats']['total_bedspaces'];
        $occupiedBeds = $analyticsBundle['stats']['occupied_bedspaces'];
        $availableBeds = $analyticsBundle['stats']['available_bedspaces'];

        $pendingApplications = RentalApplication::whereIn('property_id', $propertyIds)
            ->where('status', 'pending')
            ->with(['tenant:id,name,email,phone', 'property:id,title', 'room:id,room_number', 'bedspace:id,bed_code'])
            ->latest()
            ->take(6)
            ->get();
        $pendingApplicationsCount = $pendingApplications->count() < 6
            ? $pendingApplications->count()
            : RentalApplication::whereIn('property_id', $propertyIds)->where('status', 'pending')->count();
        $monthlyCollected = $analyticsBundle['stats']['collected_payments'];
        $recentPayments = Payment::where('owner_id', $user->id)
            ->with(['tenant:id,name,email', 'invoice:id,invoice_number,total_amount,status', 'property:id,title'])
            ->latest()
            ->take(6)
            ->get();
        $overdueInvoicesCount = $analyticsBundle['stats']['overdue_count'];

        return view('owner.dashboard', compact(
            'properties',
            'available',
            'partial',
            'full',
            'verifiedCount',
            'unreadMessages',
            'inquiries',
            'newInquiriesCount',
            'totalRooms',
            'totalBeds',
            'occupiedBeds',
            'availableBeds',
            'pendingApplications',
            'pendingApplicationsCount',
            'monthlyCollected',
            'recentPayments',
            'overdueInvoicesCount',
            'analyticsBundle'
        ));
    }

    public function create()
    {
        return view('owner.properties.create');
    }

    public function store(Request $request, SupabaseStorageService $storage)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'property_type' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:120',
            'barangay' => 'nullable|string|max:120',
            'address' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'deposit_amount' => 'nullable|numeric|min:0',
            'advance_months' => 'nullable|integer|min:0|max:12',
            'capacity' => 'nullable|integer|min:1|max:100',
            'available_rooms' => 'nullable|integer|min:0|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|in:available,partial,full,reserved,maintenance',
            'description' => 'nullable|string|max:3000',
            'rules' => 'nullable|string|max:1500',
            'curfew_time' => 'nullable|string|max:80',
            'visitor_policy' => 'nullable|string|max:500',
            'quiet_hours' => 'nullable|string|max:120',
            'gender_policy' => 'nullable|string|max:80',
            'electricity_policy' => 'nullable|string|max:160',
            'water_policy' => 'nullable|string|max:160',
            'utilities_policy' => 'nullable|string|max:500',
            'due_day_of_month' => 'nullable|integer|min:1|max:28',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:80',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,avif|max:6144',
            'gallery' => 'nullable|array|max:6',
            'gallery.*' => 'image|mimes:jpeg,png,jpg,webp,gif,avif|max:6144',
        ]);

        $cityName = trim((string) ($validated['city'] ?? '')) ?: 'Calapan City';
        $muniInfo = Mindoro::findMunicipality($cityName);
        $provinceName = trim((string) ($validated['province'] ?? '')) ?: ($muniInfo['province'] ?? 'Oriental Mindoro');
        $muniFallback = $muniInfo ?: config("oriental_mindoro.municipalities.{$cityName}", ['lat' => 13.4149, 'lng' => 121.1788]);

        $lat = $validated['latitude'] ?? $muniFallback['lat'];
        $lng = $validated['longitude'] ?? $muniFallback['lng'];

        $location = Location::firstOrCreate(
            [
                'province' => $provinceName,
                'municipality' => $cityName,
                'barangay' => trim((string) ($validated['barangay'] ?? '')) ?: 'Poblacion',
            ],
            [
                'street_address' => $validated['address'],
                'latitude' => $lat,
                'longitude' => $lng,
            ]
        );

        $imageUrl = '/images/properties/studio-bgc.jpg';
        if ($request->hasFile('image')) {
            try {
                $imageUrl = $storage->upload($request->file('image'), 'properties', true);
            } catch (\Throwable $e) {
                report($e);

                return back()
                    ->withInput()
                    ->withErrors(['image' => 'Unable to process the cover photo. Please try a JPG or PNG image under 4 MB.']);
            }
        }

        $amenities = $validated['amenities'] ?? [];
        $flatAmenities = strtolower(implode(' ', $amenities));
        $isDraft = $request->boolean('save_draft');
        $capacity = (int) ($validated['capacity'] ?? 4);
        $avail = (int) ($validated['available_rooms'] ?? ($validated['status'] === 'full' ? 0 : min($capacity, 4)));

        $property = Property::create([
            'owner_id' => auth()->id(),
            'location_id' => $location->id,
            'title' => $validated['title'],
            'property_type' => $validated['property_type'] ?? 'Shared Room',
            'province' => $provinceName,
            'city' => $cityName,
            'barangay' => $validated['barangay'] ?? null,
            'address' => $validated['address'],
            'latitude' => $lat,
            'longitude' => $lng,
            'description' => $validated['description'] ?? null,
            'rules' => $validated['rules'] ?? null,
            'curfew_time' => $validated['curfew_time'] ?? '10:30 PM',
            'visitor_policy' => $validated['visitor_policy'] ?? null,
            'quiet_hours' => $validated['quiet_hours'] ?? '10:00 PM - 6:00 AM',
            'gender_policy' => $validated['gender_policy'] ?? 'Co-ed / Mixed',
            'advance_months' => $validated['advance_months'] ?? 1,
            'deposit_amount' => $validated['deposit_amount'] ?? $validated['price'],
            'electricity_policy' => $validated['electricity_policy'] ?? null,
            'water_policy' => $validated['water_policy'] ?? null,
            'utilities_policy' => $validated['utilities_policy'] ?? null,
            'due_day_of_month' => $validated['due_day_of_month'] ?? 5,
            'amenities' => $amenities,
            'has_wifi' => $request->boolean('has_wifi') || str_contains($flatAmenities, 'wi-fi'),
            'has_ac' => $request->boolean('has_ac') || str_contains($flatAmenities, 'air'),
            'furnished' => $request->boolean('furnished') || str_contains($flatAmenities, 'furnished'),
            'electricity_included' => $request->boolean('electricity_included') || str_contains($flatAmenities, 'electricity'),
            'water_included' => $request->boolean('water_included') || str_contains($flatAmenities, 'water'),
            'price' => $validated['price'],
            'capacity' => $capacity,
            'available_rooms' => $avail,
            'status' => $validated['status'],
            'publication_status' => $isDraft ? 'draft' : 'pending_verification',
            'is_verified' => false,
            'image_url' => $imageUrl,
        ]);

        // Auto-seed initial structured room and bedspaces for instant management
        $initialRoomType = match ($property->property_type) {
            'Private Room' => 'private_room',
            'Dormitory' => 'dormitory',
            'Bedspace' => 'bedspace_room',
            default => 'shared_room',
        };
        $initialCap = max(1, min(8, $avail > 0 ? $avail : 2));
        $room = Room::create([
            'property_id' => $property->id,
            'room_number' => 'Room 101',
            'room_type' => $initialRoomType,
            'capacity' => $initialCap,
            'monthly_rate' => $property->price,
            'deposit_amount' => $property->deposit_amount ?? $property->price,
            'advance_amount' => $property->price * max(1, (int) $property->advance_months),
            'status' => $avail > 0 ? 'available' : 'occupied',
            'floor_label' => 'Ground Floor',
        ]);
        $letters = range('A', 'Z');
        for ($i = 0; $i < $initialCap; $i++) {
            Bedspace::create([
                'room_id' => $room->id,
                'property_id' => $property->id,
                'bed_code' => $initialRoomType === 'private_room' ? 'Unit 101-A' : 'Bed ' . ($letters[$i] ?? ($i + 1)),
                'monthly_rate' => $property->price,
                'status' => $avail > 0 ? 'available' : 'occupied',
            ]);
        }

        if ($request->hasFile('image')) {
            PropertyImage::create([
                'property_id' => $property->id,
                'path' => $imageUrl,
            ]);
        }

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $galleryFile) {
                $galleryPath = $storage->upload($galleryFile, 'properties/gallery', true);
                PropertyImage::create([
                    'property_id' => $property->id,
                    'path' => $galleryPath,
                ]);
            }
        }

        AuditLogService::record(auth()->user(), 'listing.created', 'Property', $property->id, [
            'status' => $property->publication_status,
        ]);

        return redirect()->route('owner.dashboard')
            ->with('success', $isDraft ? 'Boarding house saved as draft.' : 'Boarding house added! It is now queued for admin verification.');
    }

    public function edit($id)
    {
        $property = Property::with(['images', 'roommates', 'rooms.bedspaces'])
            ->where('owner_id', auth()->id())
            ->findOrFail($id);

        return view('owner.properties.edit', compact('property'));
    }

    public function update(Request $request, $id, SupabaseStorageService $storage)
    {
        $property = Property::where('owner_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'property_type' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:120',
            'barangay' => 'nullable|string|max:120',
            'address' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'deposit_amount' => 'nullable|numeric|min:0',
            'advance_months' => 'nullable|integer|min:0|max:12',
            'capacity' => 'nullable|integer|min:1|max:100',
            'available_rooms' => 'nullable|integer|min:0|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|in:available,partial,full,reserved,maintenance',
            'description' => 'nullable|string|max:3000',
            'rules' => 'nullable|string|max:1500',
            'curfew_time' => 'nullable|string|max:80',
            'visitor_policy' => 'nullable|string|max:500',
            'quiet_hours' => 'nullable|string|max:120',
            'gender_policy' => 'nullable|string|max:80',
            'electricity_policy' => 'nullable|string|max:160',
            'water_policy' => 'nullable|string|max:160',
            'utilities_policy' => 'nullable|string|max:500',
            'due_day_of_month' => 'nullable|integer|min:1|max:28',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:80',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,avif|max:6144',
            'gallery' => 'nullable|array|max:6',
            'gallery.*' => 'image|mimes:jpeg,png,jpg,webp,gif,avif|max:6144',
        ]);

        if ($request->hasFile('image')) {
            $oldUrl = $property->image_url;
            try {
                $newCoverUrl = $storage->upload($request->file('image'), 'properties', true);
                $validated['image_url'] = $newCoverUrl;
                if ($oldUrl && $oldUrl !== $newCoverUrl) {
                    $property->images()->where('path', $oldUrl)->delete();
                    $storage->deleteByUrl($oldUrl);
                }
                PropertyImage::firstOrCreate([
                    'property_id' => $property->id,
                    'path' => $newCoverUrl,
                ]);
            } catch (\Throwable $e) {
                report($e);

                return back()
                    ->withInput()
                    ->withErrors(['image' => 'Unable to process the replacement cover photo. Please try a JPG or PNG image under 4 MB.']);
            }
        }

        $cityName = $validated['city'] ?? ($property->city ?: 'Calapan City');
        $muniInfo = Mindoro::findMunicipality($cityName);
        $provinceName = $validated['province'] ?? ($muniInfo['province'] ?? $property->province ?? 'Oriental Mindoro');
        $muniFallback = $muniInfo ?: config("oriental_mindoro.municipalities.{$cityName}", ['lat' => 13.4149, 'lng' => 121.1788]);

        $openRooms = $validated['available_rooms'] ?? $property->available_rooms;
        if ($validated['status'] === 'full') {
            $openRooms = 0;
        }

        $amenities = $request->has('amenities') ? ($validated['amenities'] ?? []) : [];
        $flatAmenities = strtolower(implode(' ', $amenities));

        $property->update([
            'title' => $validated['title'],
            'property_type' => $validated['property_type'] ?? $property->property_type,
            'province' => $provinceName,
            'city' => $cityName,
            'barangay' => $validated['barangay'] ?? $property->barangay,
            'address' => $validated['address'],
            'latitude' => $validated['latitude'] ?? $property->latitude ?? $muniFallback['lat'],
            'longitude' => $validated['longitude'] ?? $property->longitude ?? $muniFallback['lng'],
            'price' => $validated['price'],
            'deposit_amount' => $validated['deposit_amount'] ?? $property->deposit_amount,
            'advance_months' => $validated['advance_months'] ?? $property->advance_months,
            'capacity' => $validated['capacity'] ?? $property->capacity,
            'available_rooms' => $openRooms,
            'status' => $validated['status'],
            'description' => $validated['description'] ?? $property->description,
            'rules' => $validated['rules'] ?? $property->rules,
            'curfew_time' => $validated['curfew_time'] ?? $property->curfew_time,
            'visitor_policy' => $validated['visitor_policy'] ?? $property->visitor_policy,
            'quiet_hours' => $validated['quiet_hours'] ?? $property->quiet_hours,
            'gender_policy' => $validated['gender_policy'] ?? $property->gender_policy,
            'electricity_policy' => $validated['electricity_policy'] ?? $property->electricity_policy,
            'water_policy' => $validated['water_policy'] ?? $property->water_policy,
            'utilities_policy' => $validated['utilities_policy'] ?? $property->utilities_policy,
            'due_day_of_month' => $validated['due_day_of_month'] ?? $property->due_day_of_month,
            'amenities' => $amenities,
            'has_wifi' => $request->boolean('has_wifi') || str_contains($flatAmenities, 'wi-fi'),
            'has_ac' => $request->boolean('has_ac') || str_contains($flatAmenities, 'air'),
            'furnished' => $request->boolean('furnished') || str_contains($flatAmenities, 'furnished'),
            'electricity_included' => $request->boolean('electricity_included') || str_contains($flatAmenities, 'electricity'),
            'water_included' => $request->boolean('water_included') || str_contains($flatAmenities, 'water'),
            'image_url' => $validated['image_url'] ?? $property->image_url,
            'publication_status' => $property->is_verified ? 'published' : ($request->boolean('save_draft') ? 'draft' : 'pending_verification'),
        ]);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $galleryFile) {
                try {
                    $galleryPath = $storage->upload($galleryFile, 'properties/gallery', true);
                    PropertyImage::create([
                        'property_id' => $property->id,
                        'path' => $galleryPath,
                    ]);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }

        AuditLogService::record(auth()->user(), 'listing.updated', 'Property', $property->id);

        return redirect()->route('owner.properties.edit', $property->id)->with('success', 'Boarding house updated successfully!');
    }

    public function destroy($id, SupabaseStorageService $storage)
    {
        $property = Property::with('images')->where('owner_id', auth()->id())->findOrFail($id);

        $storage->deleteByUrl($property->image_url);
        foreach ($property->images as $img) {
            $storage->deleteByUrl($img->path);
        }

        $property->delete();

        return redirect()->route('owner.dashboard')->with('success', 'Property deleted successfully!');
    }

    public function destroyImage($propertyId, $imageId, SupabaseStorageService $storage)
    {
        $property = Property::where('owner_id', auth()->id())->findOrFail($propertyId);
        $image = PropertyImage::where('property_id', $property->id)->findOrFail($imageId);

        $storage->deleteByUrl($image->path);
        $image->delete();

        return back()->with('success', 'Gallery photo removed.');
    }

    public function storeRoommate(Request $request, $propertyId)
    {
        $property = Property::where('owner_id', auth()->id())->findOrFail($propertyId);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'status' => ['nullable', 'string', 'max:40'],
        ]);

        Roommate::create([
            'property_id' => $property->id,
            'name' => $validated['name'],
            'status' => $validated['status'] ?: 'Active',
        ]);

        return back()->with('success', 'Housemate entry added.');
    }

    public function destroyRoommate($propertyId, $roommateId)
    {
        $property = Property::where('owner_id', auth()->id())->findOrFail($propertyId);
        $roommate = Roommate::where('property_id', $property->id)->findOrFail($roommateId);
        $roommate->delete();

        return back()->with('success', 'Housemate entry removed.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:available,partial,full,reserved,maintenance',
        ]);

        $property = Property::where('owner_id', auth()->id())->findOrFail($id);
        $property->status = $request->status;
        if (in_array($request->status, ['full', 'reserved', 'maintenance'], true)) {
            $property->available_rooms = 0;
        } elseif ((int) $property->available_rooms === 0) {
            $openBeds = $property->bedspaces()->where('status', 'available')->whereNull('active_tenant_id')->count();
            $property->available_rooms = $openBeds > 0 ? $openBeds : 1;
        }
        $property->save();

        \Illuminate\Support\Facades\Cache::forget('qs_home_public_v2');
        \Illuminate\Support\Facades\Cache::forget('qs_about_stats_v1');

        return redirect()->route('owner.dashboard')->with('success', 'Availability status updated.');
    }

    public function updateInquiryStatus(Request $request, $inquiryId)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,read,responded'],
            'decision' => ['nullable', 'in:pending,approved,declined'],
            'host_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $inquiry = Inquiry::whereHas('property', function ($q) {
            $q->where('owner_id', auth()->id());
        })->findOrFail($inquiryId);

        $inquiry->status = $validated['status'];
        if (!empty($validated['decision'])) {
            $inquiry->decision = $validated['decision'];
            if (in_array($validated['decision'], ['approved', 'declined'], true) && $inquiry->status === 'new') {
                $inquiry->status = 'responded';
            }
        }
        if (array_key_exists('host_notes', $validated)) {
            $inquiry->host_notes = $validated['host_notes'];
        }
        if ($inquiry->status === 'responded' || ($inquiry->decision ?? 'pending') !== 'pending') {
            $inquiry->responded_at = now();
        }
        $inquiry->save();

        return redirect()->back()->with('success', 'Inquiry updated and synced with renter.');
    }
}
