<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request, $propertyId)
    {
        $property = Property::where('is_verified', true)->findOrFail($propertyId);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'preferred_move_in' => ['nullable', 'date', 'after_or_equal:today'],
            'occupants' => ['nullable', 'integer', 'min:1', 'max:20'],
            'contact_number' => ['nullable', 'string', 'max:30'],
        ]);

        Inquiry::create([
            'property_id' => $property->id,
            'user_id' => auth()->id(),
            'message' => $data['message'],
            'preferred_move_in' => $data['preferred_move_in'] ?? null,
            'occupants' => (int) ($data['occupants'] ?? 1),
            'contact_number' => $data['contact_number'] ?? auth()->user()?->phone ?? auth()->user()?->contact_number,
            'status' => 'new',
            'decision' => 'pending',
        ]);

        return back()->with('success', 'Viewing & booking inquiry sent to the host.');
    }

    public function destroy($inquiryId)
    {
        $inquiry = Inquiry::where('user_id', auth()->id())->findOrFail($inquiryId);
        $inquiry->delete();

        return back()->with('success', 'Your inquiry has been cancelled.');
    }
}
