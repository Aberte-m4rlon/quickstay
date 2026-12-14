@extends('layouts.admin')

@section('title', 'System & Database Telemetry — QuickStay Admin')
@section('page-title', 'System & Supabase Status')

@section('content')
    <div class="space-y-8">
        {{-- Database Engine Banner --}}
        <div data-reveal class="rounded-2xl p-6 sm:p-7 bg-charcoal-900 text-ivory-100 shadow-elevated border border-charcoal-800">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-charcoal-800 border border-gold-500/40 text-xs font-semibold {{ $isPgSqlConnected ? 'text-gold-300' : 'text-danger-200' }}">
                        <span class="qs-beacon {{ $isPgSqlConnected ? 'bg-success-500' : 'bg-gold-400' }}" aria-hidden="true"></span>
                        <span>
                            @if($isSupabase)
                                Supabase Managed PostgreSQL (Live Persistent)
                            @elseif($isPgSqlConnected)
                                PostgreSQL Engine (Live Persistent)
                            @else
                                Ephemeral SQLite Fallback ({{ strtoupper($driver) }})
                            @endif
                        </span>
                    </div>
                    <h1 class="font-display text-2xl font-extrabold text-white mt-3">Database &amp; Platform Health</h1>
                    <p class="text-xs font-mono text-ivory-200/80 mt-1">{{ Str::limit($dbVersion, 110) }}</p>
                </div>
                <div class="text-sm text-gold-300 font-mono">
                    <div>PHP {{ PHP_VERSION }}</div>
                    <div>Laravel {{ app()->version() }}</div>
                </div>
            </div>
        </div>

        {{-- Production Readiness Audit --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="qs-card p-4 space-y-1.5 border-l-4 {{ $isPgSqlConnected ? 'border-l-success-600' : 'border-l-danger-600' }}">
                <div class="text-xs font-bold uppercase text-taupe-500">Primary Database</div>
                <div class="font-bold text-sm text-charcoal-900">{{ $isPgSqlConnected ? 'PostgreSQL Active' : 'SQLite Fallback Active' }}</div>
                <p class="text-xs text-taupe-500">
                    {{ $isPgSqlConnected ? 'Records persist across restarts.' : 'Set DB_PASSWORD or SUPABASE_DB_URL in Vercel env.' }}
                </p>
            </div>

            <div class="qs-card p-4 space-y-1.5 border-l-4 {{ $hasSupabaseStorage ? 'border-l-success-600' : 'border-l-gold-500' }}">
                <div class="text-xs font-bold uppercase text-taupe-500">Cloud Media Storage</div>
                <div class="font-bold text-sm text-charcoal-900">{{ $hasSupabaseStorage ? 'Supabase Bucket Ready' : 'Inline / Local Fallback' }}</div>
                <p class="text-xs text-taupe-500">
                    {{ $hasSupabaseStorage ? 'Uploads stored in Supabase Storage.' : 'Set SUPABASE_SERVICE_ROLE_KEY for CDN bucket uploads.' }}
                </p>
            </div>

            <div class="qs-card p-4 space-y-1.5 border-l-4 {{ $hasRealMailer ? 'border-l-success-600' : 'border-l-gold-500' }}">
                <div class="text-xs font-bold uppercase text-taupe-500">Transactional Email</div>
                <div class="font-bold text-sm text-charcoal-900">{{ $hasRealMailer ? strtoupper($mailDriver) . ' Mailer Active' : 'Log Mode (' . strtoupper($mailDriver) . ')' }}</div>
                <p class="text-xs text-taupe-500">
                    {{ $hasRealMailer ? 'Password resets deliver via email.' : 'Set MAIL_MAILER & SMTP/Resend keys for password reset emails.' }}
                </p>
            </div>

            <div class="qs-card p-4 space-y-1.5 border-l-4 {{ $hasCustomAppKey ? 'border-l-success-600' : 'border-l-gold-500' }}">
                <div class="text-xs font-bold uppercase text-taupe-500">Session Security Key</div>
                <div class="font-bold text-sm text-charcoal-900">{{ $hasCustomAppKey ? 'Custom APP_KEY Active' : 'Default App Key' }}</div>
                <p class="text-xs text-taupe-500">
                    {{ $hasCustomAppKey ? 'Dedicated encryption key set.' : 'Set unique APP_KEY in environment settings.' }}
                </p>
            </div>
        </section>

        {{-- Metrics --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div data-reveal data-reveal-delay="0" class="qs-card qs-card-hover p-5">
                <div class="text-xs font-bold uppercase text-taupe-500">Total Users</div>
                <div class="text-2xl font-extrabold font-mono text-charcoal-900 mt-1" data-count-to="{{ $totalUsers }}">{{ $totalUsers }}</div>
            </div>
            <div data-reveal data-reveal-delay="50" class="qs-card qs-card-hover p-5">
                <div class="text-xs font-bold uppercase text-taupe-500">Properties</div>
                <div class="text-2xl font-extrabold font-mono text-charcoal-900 mt-1" data-count-to="{{ $totalProperties }}">{{ $totalProperties }}</div>
            </div>
            <div data-reveal data-reveal-delay="100" class="qs-card qs-card-hover p-5">
                <div class="text-xs font-bold uppercase text-taupe-500">Verified</div>
                <div class="text-2xl font-extrabold font-mono text-success-700 mt-1" data-count-to="{{ $verifiedProperties }}">{{ $verifiedProperties }}</div>
            </div>
            <div data-reveal data-reveal-delay="150" class="qs-card qs-card-hover p-5">
                <div class="text-xs font-bold uppercase text-taupe-500">Inquiries</div>
                <div class="text-2xl font-extrabold font-mono text-charcoal-900 mt-1" data-count-to="{{ $totalInquiries }}">{{ $totalInquiries }}</div>
            </div>
            <div data-reveal data-reveal-delay="200" class="qs-card qs-card-hover p-5 col-span-2 lg:col-span-1">
                <div class="text-xs font-bold uppercase text-taupe-500">Chat Messages</div>
                <div class="text-2xl font-extrabold font-mono text-charcoal-900 mt-1" data-count-to="{{ $totalMessages }}">{{ $totalMessages }}</div>
            </div>
        </div>

        {{-- Recent Accounts Table --}}
        <section class="space-y-3">
            <h2 class="font-display text-xl font-extrabold text-charcoal-900">Recent Accounts</h2>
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
                                <th scope="row" class="font-semibold text-charcoal-900 text-left">{{ $u->name }}</th>
                                <td data-label="Email" class="text-taupe-600">{{ $u->email }}</td>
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
