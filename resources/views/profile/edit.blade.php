@extends('layouts.app')

@section('title', 'My Profile — QuickStay')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4 sm:px-6">
    <h1 class="font-display text-2xl sm:text-3xl font-extrabold mb-6 text-charcoal-900">My Profile</h1>

    <div class="qs-card p-6 sm:p-8">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2 flex flex-col sm:flex-row sm:items-center gap-5 p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                    @if ($user->avatar_url)
                        <img id="sharedAvatarPreview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover border-2 border-white shadow shrink-0">
                    @else
                        <div class="relative w-20 h-20 shrink-0">
                            <img id="sharedAvatarPreview" src="" alt="Preview" class="hidden absolute inset-0 z-10 w-20 h-20 rounded-full object-cover border-2 border-white shadow">
                            <div class="w-20 h-20 rounded-full bg-charcoal-900 text-gold-400 text-2xl font-bold flex items-center justify-center shadow">
                                {{ $user->initials }}
                            </div>
                        </div>
                    @endif
                    <label class="block flex-1 min-w-0">
                        <span class="block text-sm font-semibold text-charcoal-900 mb-1.5">Profile Photo</span>
                        <input type="file" name="profile_photo" accept="image/*" data-image-preview-input="sharedAvatarPreview" class="w-full text-xs text-taupe-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-gold-500 file:text-charcoal-900 hover:file:bg-gold-400">
                        <x-input-error :messages="$errors->get('profile_photo')" class="mt-1" />
                    </label>
                </div>

                <div>
                    <label for="name" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div class="sm:col-span-2">
                    <label for="contact_number" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Contact Number</label>
                    <input id="contact_number" type="text" name="contact_number" value="{{ old('contact_number', $user->contact_number) }}" class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    <x-input-error :messages="$errors->get('contact_number')" class="mt-1" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-charcoal-900 mb-1.5">New Password</label>
                    <input id="password" type="password" name="password" class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                </div>
            </div>

            <div class="flex justify-end pt-3 border-t border-beige-100">
                <button type="submit" class="qs-shine qs-btn-gold px-6 py-2.5 rounded-full text-sm shadow-sm">
                    Update Profile
                </button>
            </div>
        </form>
    </div>

    <div class="qs-card mt-5 p-5 flex flex-wrap items-center justify-between gap-4 border-danger-200/70">
        <div>
            <h2 class="font-bold text-sm text-charcoal-900">Account Session</h2>
            <p class="text-xs text-taupe-500 mt-0.5">Signed in as {{ $user->email }}.</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-5 py-2.5 rounded-full bg-danger-50 hover:bg-danger-100 border border-danger-200 text-danger-700 text-xs font-bold inline-flex items-center gap-1.5 transition active:scale-95">
                <x-icon name="log-out" class="w-4 h-4" />
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</div>
@endsection
