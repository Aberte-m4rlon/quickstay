@extends('layouts.admin')

@section('title', 'System & Database Telemetry — QuickStay Admin')
@section('page-title', 'System & Supabase Status')

@section('content')
    <div class="space-y-8">
        {{-- Database Engine Banner --}}
        <div data-reveal class="rounded-2xl p-6 sm:p-7 bg-forest-950 text-white shadow-elevated border border-forest-800 qs-spotlight">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-forest-900 border border-forest-700 text-xs font-semibold text-moss-400">
                        <span class="qs-beacon bg-moss-400" aria-hidden="true"></span>
                        <span>{{ $isSupabase ? 'Supabase Managed PostgreSQL' : 'PostgreSQL Engine (' . strtoupper($driver) . ')' }}</span>
                    </div>
                    <h1 class="text-2xl font-bold mt-3">Database & Platform Health</h1>
                    <p class="text-xs font-mono text-forest-200 mt-1">{{ Str::limit($dbVersion, 110) }}</p>
                </div>
                <div class="text-sm text-forest-200 font-mono">
                    <div>PHP {{ PHP_VERSION }}</div>
                    <div>Laravel {{ app()->version() }}</div>
                </div>
            </div>
        </div>

        {{-- Metrics --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div data-reveal data-reveal-delay="0" class="qs-card qs-card-hover p-5">
                <div class="text-xs font-semibold uppercase text-slate-500">Total Users</div>
                <div class="text-2xl font-bold font-mono text-forest-900 mt-1" data-count-to="{{ $totalUsers }}">{{ $totalUsers }}</div>
            </div>
            <div data-reveal data-reveal-delay="50" class="qs-card qs-card-hover p-5">
                <div class="text-xs font-semibold uppercase text-slate-500">Properties</div>
                <div class="text-2xl font-bold font-mono text-forest-900 mt-1" data-count-to="{{ $totalProperties }}">{{ $totalProperties }}</div>
            </div>
            <div data-reveal data-reveal-delay="100" class="qs-card qs-card-hover p-5">
                <div class="text-xs font-semibold uppercase text-slate-500">Verified</div>
                <div class="text-2xl font-bold font-mono text-emerald-700 mt-1" data-count-to="{{ $verifiedProperties }}">{{ $verifiedProperties }}</div>
            </div>
            <div data-reveal data-reveal-delay="150" class="qs-card qs-card-hover p-5">
                <div class="text-xs font-semibold uppercase text-slate-500">Inquiries</div>
                <div class="text-2xl font-bold font-mono text-forest-900 mt-1" data-count-to="{{ $totalInquiries }}">{{ $totalInquiries }}</div>
            </div>
            <div data-reveal data-reveal-delay="200" class="qs-card qs-card-hover p-5 col-span-2 lg:col-span-1">
                <div class="text-xs font-semibold uppercase text-slate-500">Chat Messages</div>
                <div class="text-2xl font-bold font-mono text-forest-900 mt-1" data-count-to="{{ $totalMessages }}">{{ $totalMessages }}</div>
            </div>
        </div>

        {{-- Recent Accounts Table --}}
        <section class="space-y-3">
            <h2 class="text-xl font-bold text-forest-900">Recent Accounts</h2>
            <div tabindex="0" role="region" aria-label="Recent accounts table" class="qs-table-wrap shadow-soft">
                <table class="qs-table qs-table-responsive text-sm">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                            <tr>
                                <th scope="row" class="font-semibold text-forest-900 text-left">{{ $u->name }}</th>
                                <td data-label="Email" class="text-slate-600">{{ $u->email }}</td>
                                <td data-label="Role" class="capitalize">{{ $u->role ?? 'renter' }}</td>
                                <td data-label="Status"><x-status-badge :type="$u->is_verified ? 'verified' : 'pending'" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>{{ $users->links() }}</div>
        </section>
    </div>
@endsection
