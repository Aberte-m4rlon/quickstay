@extends('layouts.owner')

@section('title', 'Rental Applications — QuickStay')
@section('page-title', 'Tenant Rental Applications')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center gap-2">
        @foreach(['all' => 'All', 'pending' => 'Pending Review', 'approved' => 'Approved', 'rejected' => 'Rejected', 'converted' => 'Active Stay'] as $k => $lbl)
            <a href="{{ route('owner.applications.index', ['status' => $k]) }}"
               class="px-4 py-2 rounded-full text-xs font-semibold border transition {{ $status === $k ? 'bg-charcoal-900 text-gold-400 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                {{ $lbl }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse($applications as $app)
            <article class="qs-card p-5 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono text-xs font-bold text-gold-700">{{ $app->application_number }}</span>
                            <x-status-badge :type="$app->status === 'approved' ? 'confirmed' : $app->status" />
                        </div>
                        <h2 class="font-display text-lg font-bold text-charcoal-900">
                            {{ $app->tenant?->name }} &rarr; {{ $app->property?->title }}
                        </h2>
                        <div class="text-xs text-taupe-600 flex flex-wrap gap-x-4 gap-y-1">
                            <span>Room/Bed: <strong>{{ $app->room?->room_number ?? 'Any Room' }}</strong> {{ $app->bedspace ? '• ' . $app->bedspace->bed_code : '' }}</span>
                            <span>Move-in: <strong>{{ $app->requested_move_in?->format('M j, Y') }}</strong> ({{ $app->duration_months }} mos)</span>
                            <span>Phone: {{ $app->applicant_phone }}</span>
                            @if($app->occupation_or_school)<span>Profile: {{ $app->occupation_or_school }}</span>@endif
                        </div>
                        @if($app->message)
                            <p class="text-xs text-charcoal-800 italic mt-1">"{{ $app->message }}"</p>
                        @endif
                    </div>

                    @if($app->status === 'approved')
                        <a href="{{ route('owner.tenants.index') }}" class="qs-btn-gold px-4 py-2 rounded-full text-xs shrink-0 self-start md:self-center">Assign Tenant &amp; Activate Contract &rarr;</a>
                    @endif
                </div>

                @if($app->status === 'pending')
                    <form method="POST" action="{{ route('owner.applications.review', $app->id) }}" class="pt-3 border-t border-beige-100 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        @csrf
                        <input type="text" name="decision_reason" placeholder="Decision note or welcome instructions..." class="qs-input flex-1 text-xs">
                        <div class="flex items-center gap-2">
                            <button type="submit" name="decision" value="approved" class="qs-btn-gold px-4 py-2 rounded-full text-xs font-bold">Approve &amp; Reserve Slot</button>
                            <button type="submit" name="decision" value="rejected" class="px-4 py-2 rounded-full border border-danger-200 bg-danger-50 hover:bg-danger-100 text-danger-700 text-xs font-semibold">Decline</button>
                        </div>
                    </form>
                @endif
            </article>
        @empty
            <div class="qs-card p-10 text-center text-sm text-taupe-500">No applications found in this filter.</div>
        @endforelse
    </div>
</div>
@endsection
