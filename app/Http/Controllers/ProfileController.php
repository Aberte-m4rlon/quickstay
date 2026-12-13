<?php

namespace App\Http\Controllers;

use App\Services\SupabaseStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        return view('admin.profile', ['user' => auth()->user()]);
    }

    public function edit(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'admin' => view('admin.profile', compact('user')),
            'owner' => view('owner.profile', compact('user')),
            default => view('renter.profile', compact('user')),
        };
    }

    public function update(Request $request, SupabaseStorageService $storage): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:800'],
            'password' => ['nullable', 'confirmed', 'min:8'],
            'profile_photo' => ['nullable', 'image', 'max:3072'],
            'avatar' => ['nullable', 'image', 'max:3072'],
        ]);

        if ($validated['email'] !== $user->email) {
            $user->email_verified_at = null;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['phone'])) {
            $user->phone = $validated['phone'];
            $user->contact_number = $validated['phone'];
        } elseif (!empty($validated['contact_number'])) {
            $user->contact_number = $validated['contact_number'];
            $user->phone = $validated['contact_number'];
        }

        if (array_key_exists('address', $validated)) {
            $user->address = $validated['address'];
        }
        if (array_key_exists('bio', $validated)) {
            $user->bio = $validated['bio'];
        }

        if ($request->hasFile('profile_photo')) {
            $url = $storage->upload($request->file('profile_photo'), 'profile_photos', true);
            $user->profile_photo = $url;
            $user->avatar = $url;
        } elseif ($request->hasFile('avatar')) {
            $url = $storage->upload($request->file('avatar'), 'profile_photos', true);
            $user->profile_photo = $url;
            $user->avatar = $url;
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully!');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
