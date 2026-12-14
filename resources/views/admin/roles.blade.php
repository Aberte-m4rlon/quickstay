@extends('layouts.admin')

@section('title', 'Admin Management & Permissions — QuickStay Super Admin')
@section('page-title', 'Admins & Permissions')

@section('content')
<div class="space-y-6">
    {{-- Create Administrator / Super Admin --}}
    <form method="POST" action="{{ route('admin.admins.store') }}" class="qs-card p-5 sm:p-6 space-y-4">
        @csrf
        <h2 class="font-display text-lg font-bold text-charcoal-900">Provision Administrator Account</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label for="admin-create-name" class="visually-hidden">Administrator Full Name</label>
                <input id="admin-create-name" type="text" name="name" required autocomplete="name" placeholder="Full Name" class="qs-input text-xs">
            </div>
            <div>
                <label for="admin-create-email" class="visually-hidden">Administrator Email</label>
                <input id="admin-create-email" type="email" name="email" required autocomplete="email" spellcheck="false" placeholder="admin.staff@quickstay.ph" class="qs-input text-xs">
            </div>
            <div>
                <label for="admin-create-password" class="visually-hidden">Temporary Password (minimum 8 characters)</label>
                <input id="admin-create-password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Temporary Password" class="qs-input text-xs">
            </div>
            <div>
                <label for="admin-create-role" class="visually-hidden">Administrator Role</label>
                <select id="admin-create-role" name="role" class="qs-input text-xs">
                    <option value="admin">System Administrator</option>
                    <option value="super_admin">Super Administrator</option>
                </select>
            </div>
            <button type="submit" class="qs-btn-gold py-2.5 rounded-xl text-xs font-bold">Create Admin</button>
        </div>
    </form>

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
@endsection
