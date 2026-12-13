@extends('layouts.renter')

@section('title', 'My Profile — QuickStay Renter')
@section('page-title', 'My Renter Profile')

@section('content')
    <div class="max-w-2xl">
        <div class="qs-card p-6 sm:p-8 space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-forest-900">Profile Settings</h1>
                <p class="text-sm text-slate-600 mt-1">Keep your contact details up to date so property owners can reach you.</p>
            </div>

            <form action="{{ route('renter.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div class="flex flex-col sm:flex-row sm:items-center gap-5 p-4 rounded-2xl bg-ivory-100 border border-ivory-200">
                    @if($user->avatar_url)
                        <img id="renterAvatarPreview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover border-2 border-white shadow shrink-0">
                    @else
                        <div class="relative w-20 h-20 shrink-0">
                            <img id="renterAvatarPreview" src="" alt="Preview" class="hidden absolute inset-0 z-10 w-20 h-20 rounded-full object-cover border-2 border-white shadow">
                            <div class="w-20 h-20 rounded-full bg-forest-700 text-white text-2xl font-bold flex items-center justify-center shadow">
                                {{ $user->initials }}
                            </div>
                        </div>
                    @endif
                    <div class="space-y-1.5 min-w-0">
                        <label for="profile_photo" class="block text-sm font-semibold text-forest-900">Profile Photo</label>
                        <input id="profile_photo" type="file" name="profile_photo" accept="image/*" data-image-preview-input="renterAvatarPreview" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-forest-700 file:text-white hover:file:bg-forest-800">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-forest-900 mb-1.5">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-forest-900 mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-forest-900 mb-1.5">Phone Number</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                    </div>
                    <div>
                        <label for="address" class="block text-sm font-semibold text-forest-900 mb-1.5">Current City / Area</label>
                        <input id="address" type="text" name="address" value="{{ old('address', $user->address) }}"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                    </div>
                </div>

                <div>
                    <label for="bio" class="block text-sm font-semibold text-forest-900 mb-1.5">Short Bio</label>
                    <textarea id="bio" name="bio" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100" x-data="{ pw: '', confirm: '', showPw: false }">
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="renter-password" class="block text-sm font-semibold text-forest-900">New Password (optional)</label>
                            <button type="button" @click="showPw = !showPw" class="text-xs font-semibold text-forest-700 hover:text-forest-900" x-text="showPw ? 'Hide' : 'Show'"></button>
                        </div>
                        <input id="renter-password" :type="showPw ? 'text' : 'password'" x-model="pw" name="password" autocomplete="new-password"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                    </div>
                    <div>
                        <label for="renter-password-confirm" class="block text-sm font-semibold text-forest-900 mb-1.5">Confirm New Password</label>
                        <input id="renter-password-confirm" :type="showPw ? 'text' : 'password'" x-model="confirm" name="password_confirmation" autocomplete="new-password"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                        <p x-show="pw.length > 0 && confirm.length > 0" x-cloak class="mt-1.5 text-xs font-semibold"
                           :class="pw === confirm ? 'text-emerald-700' : 'text-rose-600'"
                           x-text="pw === confirm ? 'Passwords match ✓' : 'Passwords do not match yet'"></p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                    <a href="{{ route('renter.dashboard') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition active:scale-95">Back</a>
                    <button type="submit" class="qs-shine inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition active:scale-95">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
