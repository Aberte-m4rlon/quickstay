@extends('layouts.admin')

@section('title', 'Admin Management & Permissions — QuickStay Super Admin')
@section('page-title', 'Admins & Permissions')

@section('topbar-actions')
    <button type="button" data-open-dialog="createAdminModal" class="qs-btn-gold px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
        <x-icon name="user-plus" class="w-3.5 h-3.5" />
        <span>Provision Admin</span>
    </button>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Admin Provisioning Summary Card --}}
    <section class="qs-card p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4 border-gold-200 bg-cream-50/70">
        <div class="min-w-0">
            <h2 class="font-display text-lg font-extrabold text-charcoal-900">Administrator Access &amp; Role Permissions</h2>
            <p class="text-xs text-taupe-500 mt-0.5">Provision new System or Super Administrators and configure role-based access scopes below.</p>
        </div>
        <button type="button" data-open-dialog="createAdminModal" class="qs-btn-gold px-4 py-2.5 rounded-full text-xs font-bold shrink-0 inline-flex items-center gap-1.5">
            <x-icon name="user-plus" class="w-4 h-4" />
            <span>+ Provision Admin</span>
        </button>
    </section>

    {{-- Current Admin Directory --}}
    <section class="qs-card p-5 sm:p-6 space-y-3">
        <h2 class="font-bold text-base text-charcoal-900">Active Platform Administrators</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($admins as $adm)
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 flex items-center justify-between gap-2 text-xs">
                    <div>
                        <div class="font-bold text-sm text-charcoal-900">{{ $adm->name }}</div>
                        <div class="text-taupe-500">{{ $adm->email }}</div>
                    </div>
                    <x-status-badge :type="$adm->role === 'super_admin' ? 'super_admin' : 'verified'" />
                </div>
            @endforeach
        </div>
    </section>

    {{-- Role Permission Matrix --}}
    <div class="space-y-4">
        @foreach($roles as $role)
            @php
                $assignedIds = $role->permissions->pluck('id')->all();
            @endphp
            <form method="POST" action="{{ route('admin.roles.permissions.update', $role->id) }}" class="qs-card p-5 sm:p-6 space-y-4">
                @csrf
                <div class="flex items-center justify-between gap-3 flex-wrap border-b border-beige-100 pb-3">
                    <div>
                        <h3 class="font-bold text-base text-charcoal-900">{{ $role->name }} <span class="font-mono text-xs text-taupe-500">({{ $role->slug }})</span></h3>
                        <p class="text-xs text-taupe-500">{{ $role->description }}</p>
                    </div>
                    @if($role->slug !== 'super_admin')
                        <button type="submit" class="qs-btn-dark px-4 py-2 rounded-full text-xs">Save Permissions</button>
                    @else
                        <span class="px-3 py-1 rounded-full bg-charcoal-900 text-gold-400 text-[11px] font-bold">Full Immutable Access</span>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 text-xs">
                    @foreach($permissions as $perm)
                        <label class="flex items-start gap-2 p-2.5 rounded-xl bg-ivory-100 border border-beige-200 cursor-pointer">
                            <input type="checkbox"
                                name="permissions[]"
                                value="{{ $perm->id }}"
                                @checked(in_array($perm->id, $assignedIds, true))
                                @disabled($role->slug === 'super_admin')
                                class="mt-0.5 rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                            <span>
                                <span class="font-bold text-charcoal-900 block">{{ $perm->name }}</span>
                                <span class="font-mono text-[10px] text-taupe-500">{{ $perm->slug }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </form>
        @endforeach
    </div>
</div>

<dialog id="createAdminModal" class="qs-dialog" closedby="any" aria-labelledby="createAdminModalTitle" @if(old('_modal') === 'createAdminModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="shield-alert" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Super Admin</span>
                    <h2 id="createAdminModalTitle" class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Provision Administrator Account</h2>
                    <p class="text-xs text-taupe-500 mt-0.5">Grant platform governance permissions to an authorized team member.</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close provision admin modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        @if(old('_modal') === 'createAdminModal' && $errors->any())
            <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.admins.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="createAdminModal">
            <div>
                <label for="admin-create-name" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Full Name</label>
                <input id="admin-create-name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Staff Full Name" class="qs-input">
            </div>
            <div>
                <label for="admin-create-email" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Email Address</label>
                <input id="admin-create-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" spellcheck="false" placeholder="admin.staff@quickstay.ph" class="qs-input">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="admin-create-password" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Temporary Password</label>
                    <input id="admin-create-password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Min. 8 characters" class="qs-input">
                </div>
                <div>
                    <label for="admin-create-role" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Role Level</label>
                    <select id="admin-create-role" name="role" class="qs-input">
                        <option value="admin" @selected(old('role') === 'admin')>System Administrator</option>
                        <option value="super_admin" @selected(old('role') === 'super_admin')>Super Administrator</option>
                    </select>
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Create Admin</button>
            </div>
        </form>
    </div>
</dialog>
@endsection
