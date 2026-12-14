<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Message;
use App\Models\Property;
use App\Services\SupabaseStorageService;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $properties = Property::with('feedbacks')
            ->where('owner_id', $user->id)
            ->latest()
            ->get();

        $available = $properties->where('status', 'available')->count();
        $partial = $properties->where('status', 'partial')->count();
        $full = $properties->where('status', 'full')->count();
        $verifiedCount = $properties->where('is_verified', true)->count();

        $propertyIds = $properties->pluck('id');

        $unreadMessages = Message::whereIn('property_id', $propertyIds)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->count();

        $inquiries = Inquiry::with(['user', 'property'])
            ->whereIn('property_id', $propertyIds)
            ->latest()
            ->take(10)
            ->get();

        $newInquiriesCount = $inquiries->where('status', 'new')->count();

        return view('owner.dashboard', compact(
            'properties',
            'available',
            'partial',
            'full',
            'verifiedCount',
            'unreadMessages',
            'inquiries',
            'newInquiriesCount'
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
            'address' => 'required|string|max:255',
            'city' => 'nullable|string|max:120',
            'price' => 'required|numeric|min:0',
            'capacity' => 'nullable|integer|min:1|max:50',
            'available_rooms' => 'nullable|integer|min:0|max:50',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|in:available,partial,full',
            'description' => 'nullable|string|max:3000',
            'rules' => 'nullable|string|max:1500',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:80',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $cityName = $validated['city'] ?? 'Calapan City';
        $muniFallback = config("oriental_mindoro.municipalities.{$cityName}", ['lat' => 13.4149, 'lng' => 121.1788]);

        $imageUrl = '/images/properties/studio-bgc.jpg';
        if ($request->hasFile('image')) {
            $imageUrl = $storage->upload($request->file('image'), 'properties', true);
        }

        Property::create([
            'owner_id' => auth()->id(),
            'title' => $validated['title'],
            'property_type' => $validated['property_type'] ?? 'Single Room',
            'address' => $validated['address'],
            'city' => $cityName,
            'latitude' => $validated['latitude'] ?? $muniFallback['lat'],
            'longitude' => $validated['longitude'] ?? $muniFallback['lng'],
            'description' => $validated['description'] ?? null,
            'rules' => $validated['rules'] ?? null,
            'amenities' => $validated['amenities'] ?? [],
            'price' => $validated['price'],
            'capacity' => $validated['capacity'] ?? 1,
            'available_rooms' => $validated['available_rooms'] ?? ($validated['status'] === 'full' ? 0 : 1),
            'status' => $validated['status'],
            'is_verified' => false,
            'image_url' => $imageUrl,
        ]);

        return redirect()->route('owner.dashboard')
            ->with('success', 'Boarding house added! It is now queued for admin verification.');
    }

    public function edit($id)
    {
        $property = Property::where('owner_id', auth()->id())->findOrFail($id);
        return view('owner.properties.edit', compact('property'));
    }

    public function update(Request $request, $id, SupabaseStorageService $storage)
    {
        $property = Property::where('owner_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'property_type' => 'nullable|string|max:100',
            'address' => 'required|string|max:255',
            'city' => 'nullable|string|max:120',
            'price' => 'required|numeric|min:0',
            'capacity' => 'nullable|integer|min:1|max:50',
            'available_rooms' => 'nullable|integer|min:0|max:50',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|in:available,partial,full',
            'description' => 'nullable|string|max:3000',
            'rules' => 'nullable|string|max:1500',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:80',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $storage->upload($request->file('image'), 'properties', true);
        }

        $cityName = $validated['city'] ?? ($property->city ?: 'Calapan City');
        $muniFallback = config("oriental_mindoro.municipalities.{$cityName}", ['lat' => 13.4149, 'lng' => 121.1788]);

        $property->update([
            'title' => $validated['title'],
            'property_type' => $validated['property_type'] ?? $property->property_type,
            'address' => $validated['address'],
            'city' => $cityName,
            'latitude' => $validated['latitude'] ?? $property->latitude ?? $muniFallback['lat'],
            'longitude' => $validated['longitude'] ?? $property->longitude ?? $muniFallback['lng'],
            'price' => $validated['price'],
            'capacity' => $validated['capacity'] ?? $property->capacity,
            'available_rooms' => $validated['available_rooms'] ?? $property->available_rooms,
            'status' => $validated['status'],
            'description' => $validated['description'] ?? $property->description,
            'rules' => $validated['rules'] ?? $property->rules,
            'amenities' => $request->has('amenities') ? ($validated['amenities'] ?? []) : $property->amenities,
            'image_url' => $validated['image_url'] ?? $property->image_url,
        ]);

        return redirect()->route('owner.dashboard')->with('success', 'Boarding house updated successfully!');
    }

    public function destroy($id)
    {
        $property = Property::where('owner_id', auth()->id())->findOrFail($id);
        $property->delete();

        return redirect()->route('owner.dashboard')->with('success', 'Property deleted successfully!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:available,partial,full',
        ]);

        $property = Property::where('owner_id', auth()->id())->findOrFail($id);
        $property->status = $request->status;
        if ($request->status === 'full') {
            $property->available_rooms = 0;
        } elseif ((int) $property->available_rooms === 0) {
            $property->available_rooms = 1;
        }
        $property->save();

        return redirect()->route('owner.dashboard')->with('success', 'Availability status updated.');
    }

    public function updateInquiryStatus(Request $request, $inquiryId)
    {
        $request->validate([
            'status' => 'required|in:new,read,responded',
        ]);

        $inquiry = Inquiry::whereHas('property', function ($q) {
            $q->where('owner_id', auth()->id());
        })->findOrFail($inquiryId);

        $inquiry->status = $request->status;
        $inquiry->save();

        return redirect()->back()->with('success', 'Inquiry status updated.');
    }
}
