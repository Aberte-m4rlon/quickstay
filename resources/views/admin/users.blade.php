@extends('layouts.admin')

@section('title', 'Users & Host Verification — QuickStay Admin')
@section('page-title', 'User Directory & Host Verification')

@section('content')
    <div class="space-y-6">
        <div data-reveal class="qs-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                @foreach(['all' => 'All Users', 'pending_owners' => 'Pending IDs', 'owner' => 'Owners', 'renter' => 'Renters', 'admin' => 'Admins'] as $key => $label)
                    @php
                        $active = ($key === 'all' && !request('role')) || request('role') === $key;
                        $href = $key === 'all' ? route('admin.users') : route('admin.users', ['role' => $key]);
                    @endphp
                    <a href="{{ $href }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ $active ? ($key === 'pending_owners' ? 'bg-gold-500 text-charcoal-900 border-gold-600' : 'bg-charcoal-900 text-ivory-100 border-charcoal-900') : 'bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100' }}">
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
                        <th scope="col">ID Document</th>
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
                            <td data-label="ID Document" class="whitespace-nowrap">
                                @if(!empty($user->valid_id))
                                    <button
                                        type="button"
                                        data-open-dialog="idInspectionModal"
                                        data-id-doc-url="{{ route('admin.users.valid_id', $user->id) }}"
                                        data-form-action="{{ route('admin.users.verify', $user->id) }}"
                                        data-dialog-title="{{ $user->name }} — Uploaded Host ID"
                                        data-dialog-subtitle="Email: {{ $user->email }} • Contact: {{ $user->phone ?: ($user->contact_number ?: 'None') }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-ivory-100 hover:bg-cream-100 border border-beige-200 text-xs font-semibold text-charcoal-900 transition"
                                    >
                                        <x-icon name="file-text" class="w-3.5 h-3.5 text-gold-600" />
                                        <span>View ID</span>
                                    </button>
                                @else
                                    <span class="text-xs text-taupe-400">None</span>
                                @endif
                            </td>
                            <td data-label="Listings" class="font-mono font-semibold text-charcoal-900">
                                {{ $user->properties_count ?? 0 }}
                            </td>
                            <td data-label="Status">
                                <div class="flex flex-wrap items-center gap-1">
                                    <x-status-badge :type="$user->is_verified ? 'verified' : 'pending'" />
                                    @if(($user->account_status ?? 'active') === 'suspended')
                                        <x-status-badge type="suspended" />
                                    @endif
                                </div>
                            </td>
                            <td data-label="Action" class="text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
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
                                        @if(($user->account_status ?? 'active') === 'suspended')
                                            <form action="{{ route('admin.users.restore', $user->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-full text-xs font-semibold border border-success-200 bg-success-50 text-success-700">Restore</button>
                                            </form>
                                        @elseif($user->role !== 'super_admin')
                                            <button type="button"
                                                data-open-dialog="confirmActionModal"
                                                data-dialog-action="{{ route('admin.users.suspend', $user->id) }}"
                                                data-dialog-method="POST"
                                                data-dialog-badge="Suspend Account"
                                                data-dialog-title="Suspend {{ $user->name }}?"
                                                data-dialog-subtitle="Account {{ $user->email }} will immediately lose sign-in access until restored by an administrator."
                                                data-dialog-confirm-label="Suspend Account"
                                                data-dialog-confirm-variant="danger"
                                                class="px-3 py-1.5 rounded-full text-xs font-semibold border border-danger-200 bg-danger-50 hover:bg-danger-100 text-danger-700">
                                                Suspend
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-10 text-taupe-500">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $users->links() }}
        </div>
    </div>

    {{-- Host Government ID Inspection Modal --}}
    <dialog id="idInspectionModal" class="qs-dialog max-w-2xl w-[94vw]" closedby="any" aria-labelledby="idInspectionTitle">
        <div class="p-6 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">
                        Host Verification Review
                    </span>
                    <h2 id="idInspectionTitle" data-dialog-title-target class="text-lg font-bold text-charcoal-900 mt-1 truncate">Host ID Document</h2>
                    <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5 truncate"></p>
                </div>
                <button type="button" data-close-dialog aria-label="Close ID inspection" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>

            <div class="rounded-2xl border border-beige-200 bg-ivory-100 overflow-hidden min-h-[260px] flex items-center justify-center">
                <iframe id="idDocPreviewFrame" src="about:blank" title="Uploaded Government ID preview" class="w-full h-80 bg-white border-0"></iframe>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-beige-100">
                <a id="idDocOpenTab" href="#" target="_blank" rel="noopener noreferrer" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
                    <span>Open Full File</span>
                    <x-icon name="arrow-right" class="w-3.5 h-3.5" />
                </a>
                <form method="POST" action="" class="inline-flex items-center gap-2">
                    @csrf
                    <button type="button" data-close-dialog class="px-4 py-2 rounded-full border border-beige-200 bg-white text-xs font-semibold text-charcoal-800 hover:bg-cream-100">
                        Close
                    </button>
                    <button type="submit" class="qs-btn-gold px-4 py-2 rounded-full text-xs shadow-sm">
                        Toggle Verification Status
                    </button>
                </form>
            </div>
        </div>
    </dialog>
@endsection
