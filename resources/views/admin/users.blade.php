@extends('layouts.admin')

@section('title', 'Users & Host Verification — QuickStay Admin')
@section('page-title', 'User Directory & Host Verification')

@section('content')
    <div class="space-y-6">
        <div data-reveal class="qs-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                @foreach(['all' => 'All Users', 'owner' => 'Owners', 'renter' => 'Renters', 'admin' => 'Admins'] as $key => $label)
                    @php
                        $active = ($key === 'all' && !request('role')) || request('role') === $key;
                        $href = $key === 'all' ? route('admin.users') : route('admin.users', ['role' => $key]);
                    @endphp
                    <a href="{{ $href }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-semibold border transition active:scale-95 {{ $active ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-900 border-slate-200 hover:bg-forest-50' }}">
                        {{ $label }} ({{ $roleCounts[$key] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <search>
                <form method="GET" action="{{ route('admin.users') }}" class="flex items-center gap-2">
                    @if(request('role'))
                        <input type="hidden" name="role" value="{{ request('role') }}">
                    @endif
                    <label for="admin-user-search" class="visually-hidden">Search users</label>
                    <input id="admin-user-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
                        class="flex-1 min-h-[40px] px-3.5 py-1.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    <button type="submit" class="qs-shine shrink-0 whitespace-nowrap min-h-[40px] px-4 py-1.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-xs font-semibold active:scale-95 transition">Search</button>
                </form>
            </search>
        </div>

        <div tabindex="0" role="region" aria-label="Users table" class="qs-table-wrap shadow-soft">
            <table class="qs-table qs-table-responsive text-sm">
                <thead>
                    <tr>
                        <th scope="col">User</th>
                        <th scope="col">Role</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Listings</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <th scope="row" class="font-normal text-left">
                                <div class="flex items-center gap-3">
                                    @if($user->avatar_url)
                                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-forest-700 text-white text-xs font-bold flex items-center justify-center shrink-0">
                                            {{ $user->initials }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-bold text-forest-900 truncate">{{ $user->name }}</div>
                                        <div class="text-xs text-slate-500 truncate">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </th>
                            <td data-label="Role">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-ivory-200 text-forest-900 capitalize">
                                    {{ $user->role ?? 'renter' }}
                                </span>
                            </td>
                            <td data-label="Contact" class="text-xs text-slate-600">
                                {{ $user->phone ?: ($user->contact_number ?: '—') }}
                            </td>
                            <td data-label="Listings" class="font-mono font-semibold text-forest-900">
                                {{ $user->properties_count ?? 0 }}
                            </td>
                            <td data-label="Status">
                                <x-status-badge :type="$user->is_verified ? 'verified' : 'pending'" />
                            </td>
                            <td data-label="Action" class="text-right whitespace-nowrap">
                                @if($user->id === auth()->id())
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold border border-forest-200 bg-forest-50 text-forest-800">
                                        Current Admin
                                    </span>
                                @else
                                    <form action="{{ route('admin.users.verify', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition {{ $user->is_verified ? 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' : 'border-forest-700 bg-forest-700 text-white hover:bg-forest-800' }}">
                                            {{ $user->is_verified ? 'Set Pending' : 'Verify Account' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-slate-500">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $users->links() }}
        </div>
    </div>
@endsection
