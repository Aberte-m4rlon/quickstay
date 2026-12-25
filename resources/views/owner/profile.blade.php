@extends('layouts.owner')

@section('title', 'Host Profile — QuickStay')
@section('page-title', 'Host Profile')

@section('content')
    <div class="max-w-2xl">
        <div class="qs-card p-6 sm:p-8 space-y-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h1 class="font-display text-2xl font-extrabold text-charcoal-900">Host Account Details</h1>
                    <p class="text-sm text-taupe-500 mt-1">Manage your public host profile and contact preferences.</p>
                </div>
                <x-status-badge :type="$user->is_verified ? 'verified' : 'pending'" />
            </div>

            <form action="{{ route('owner.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div class="flex flex-col sm:flex-row sm:items-center gap-5 p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                    @if($user->avatar_url)
                        <img id="ownerAvatarPreview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover border-2 border-white shadow shrink-0">
                    @else
                        <div class="relative w-20 h-20 shrink-0">
                            <img id="ownerAvatarPreview" src="" alt="Preview" class="hidden absolute inset-0 z-10 w-20 h-20 rounded-full object-cover border-2 border-white shadow">
                            <div class="w-20 h-20 rounded-full bg-charcoal-900 text-gold-400 text-2xl font-bold flex items-center justify-center shadow">
                                {{ $user->initials }}
                            </div>
                        </div>
                    @endif
                    <div class="space-y-1.5 min-w-0">
                        <label for="profile_photo" class="block text-sm font-semibold text-charcoal-900">Profile Photo</label>
                        <input id="profile_photo" type="file" name="profile_photo" accept="image/*" data-image-preview-input="ownerAvatarPreview" class="w-full text-xs text-taupe-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-gold-500 file:text-charcoal-900 hover:file:bg-gold-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Phone</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                    <div>
                        <label for="address" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Primary Operating Area</label>
                        <input id="address" type="text" name="address" value="{{ old('address', $user->address) }}"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                </div>

                <div>
                    <label for="bio" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Host Bio</label>
                    <textarea id="bio" name="bio" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-beige-100" x-data="{ pw: '', confirm: '', showPw: false }">
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="owner-password" class="block text-sm font-semibold text-charcoal-900">New Password (optional)</label>
                            <button type="button" @click="showPw = !showPw" class="text-xs font-semibold text-gold-700 hover:text-charcoal-900" x-text="showPw ? 'Hide' : 'Show'"></button>
                        </div>
                        <input id="owner-password" :type="showPw ? 'text' : 'password'" x-model="pw" name="password" autocomplete="new-password"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                    <div>
                        <label for="owner-password-confirm" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Confirm New Password</label>
                        <input id="owner-password-confirm" :type="showPw ? 'text' : 'password'" x-model="confirm" name="password_confirmation" autocomplete="new-password"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        <p x-show="pw.length > 0 && confirm.length > 0" x-cloak class="mt-1.5 text-xs font-semibold"
                           :class="pw === confirm ? 'text-success-700' : 'text-danger-600'"
                           x-text="pw === confirm ? 'Passwords match' : 'Passwords do not match yet'"></p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 pt-2 border-t border-beige-100">
                    <a href="{{ route('owner.dashboard') }}" class="qs-btn-cream inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-full text-sm">Back</a>
                    <button type="submit" class="qs-shine qs-btn-gold inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-full text-sm shadow-sm">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        <div class="qs-card mt-5 p-5 flex flex-wrap items-center justify-between gap-4 border-danger-200/70">
            <div>
                <h2 class="font-bold text-sm text-charcoal-900">Session &amp; Security</h2>
                <p class="text-xs text-taupe-500 mt-0.5">Signed in as {{ $user->email }} (Boarding House Owner).</p>
            </div>
            <button type="button" data-open-dialog="logoutConfirmModal" class="px-5 py-2.5 rounded-full bg-danger-50 hover:bg-danger-100 border border-danger-200 text-danger-700 text-xs font-bold inline-flex items-center gap-1.5 transition active:scale-95">
                <x-icon name="log-out" class="w-4 h-4" />
                <span>Sign Out</span>
            </button>
        </div>
    </div>
@endsection
