@extends('layouts.admin')

@section('title', 'Admin Settings — QuickStay')
@section('page-title', 'Account Settings')

@section('content')
    <div class="max-w-2xl">
        <div class="qs-card p-6 sm:p-8 space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-forest-900">Account Settings</h1>
                <p class="text-sm text-slate-600 mt-1">Update your administrator credentials and contact information.</p>
            </div>

            <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-forest-900 mb-1.5">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-forest-900 mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-forest-900 mb-1.5">Phone</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    </div>
                    <div>
                        <label for="address" class="block text-sm font-semibold text-forest-900 mb-1.5">Address</label>
                        <input id="address" type="text" name="address" value="{{ old('address', $user->address) }}"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-forest-900 mb-1.5">New Password (optional)</label>
                        <input id="password" type="password" name="password" autocomplete="new-password"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-forest-900 mb-1.5">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('admin.profile') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
