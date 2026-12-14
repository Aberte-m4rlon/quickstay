@extends('layouts.admin')

@section('title', 'Users & Host Verification — MindoroStay Admin')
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
                    <a href="{{ $href }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ $active ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100' }}">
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
                        class="min-w-0 flex-1 min-h-[40px] px-3.5 py-1.5 rounded-full border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    <button type="submit" class="qs-shine qs-btn-gold shrink-0 whitespace-nowrap min-h-[40px] px-4 py-1.5 rounded-full text-xs">Search</button>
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
                                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full object-cover border border-beige-200 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-charcoal-900 text-gold-400 text-xs font-bold flex items-center justify-center shrink-0">
                                            {{ $user->initials }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-bold text-charcoal-900 truncate">{{ $user->name }}</div>
                                        <div class="text-xs text-taupe-500 truncate">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </th>
                            <td data-label="Role">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-cream-100 border border-beige-200 text-charcoal-900 capitalize">
                                    {{ $user->role ?? 'renter' }}
                                </span>
                            </td>
                            <td data-label="Contact" class="text-xs text-taupe-600">
                                {{ $user->phone ?: ($user->contact_number ?: '—') }}
                            </td>
                            <td data-label="Listings" class="font-mono font-semibold text-charcoal-900">
                                {{ $user->properties_count ?? 0 }}
                            </td>
                            <td data-label="Status">
                                <x-status-badge :type="$user->is_verified ? 'verified' : 'pending'" />
                            </td>
                            <td data-label="Action" class="text-right whitespace-nowrap">
                                @if($user->id === auth()->id())
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-semibold border border-gold-300 bg-gold-50 text-charcoal-900">
                                        <x-icon name="shield-check" class="w-3.5 h-3.5 text-gold-600" />
                                        <span>Current Admin</span>
                                    </span>
                                @else
                                    <form action="{{ route('admin.users.verify', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $user->is_verified ? 'border-beige-200 bg-white text-charcoal-800 hover:bg-cream-100' : 'qs-btn-gold' }}">
                                            {{ $user->is_verified ? 'Set Pending' : 'Verify Account' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-taupe-500">No users found.</td>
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
