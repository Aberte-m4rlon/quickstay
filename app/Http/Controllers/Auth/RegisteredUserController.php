<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SupabaseStorageService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request, SupabaseStorageService $storage): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:renter,owner'],
        ];

        if ($request->role === 'owner') {
            $rules['phone'] = ['required', 'string', 'max:25'];
            $rules['valid_id'] = ['required', 'file', 'mimes:jpeg,png,jpg,webp,pdf', 'max:4096'];
        }

        $validated = $request->validate($rules);

        $validIdPath = null;
        $veriffSessionId = null;

        if ($request->role === 'owner' && $request->hasFile('valid_id')) {
            try {
                $validIdPath = $storage->upload($request->file('valid_id'), 'valid_ids', true);
            } catch (\Throwable $e) {
                return back()->withErrors(['valid_id' => 'Failed to upload ID. Please try again.'])->withInput();
            }

            // Only call Veriff if API key is explicitly configured
            if (config('services.veriff.api_key')) {
                try {
                    $response = Http::timeout(3)->withHeaders([
                        'X-AUTH-CLIENT' => config('services.veriff.api_key'),
                        'Content-Type' => 'application/json',
                    ])->post(config('services.veriff.base_url') . '/sessions', [
                        'verification' => [
                            'type' => 'document',
                            'document' => ['type' => 'id_card'],
                        ],
                    ]);

                    $veriffData = $response->json();
                    if (!$response->failed() && isset($veriffData['verification']['id'])) {
                        $veriffSessionId = $veriffData['verification']['id'];
                    }
                } catch (\Throwable $e) {
                    Log::warning('Veriff API skipped: ' . $e->getMessage());
                }
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_verified' => $validated['role'] === 'renter',
            'phone' => $validated['role'] === 'owner' ? ($validated['phone'] ?? null) : null,
            'contact_number' => $validated['role'] === 'owner' ? ($validated['phone'] ?? null) : null,
            'valid_id' => $validated['role'] === 'owner' ? $validIdPath : null,
            'veriff_session_id' => $veriffSessionId,
        ]);

        event(new Registered($user));
        Auth::login($user);

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard')->with('success', 'Welcome Admin! Registration successful.'),
            'owner' => redirect()->route('owner.dashboard')->with('success', 'Welcome Owner! Registration successful. ID verification is queued for review.'),
            default => redirect()->route('renter.dashboard')->with('success', 'Welcome to MindoroStay! Your boarder account is ready.'),
        };
    }
}
