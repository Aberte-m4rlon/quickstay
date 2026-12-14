@extends('layouts.admin')

@section('title', 'Feedback Moderation — QuickStay Admin')
@section('page-title', 'Resident Feedback & Ratings')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div data-reveal data-reveal-delay="0" class="qs-card qs-card-hover p-5 flex items-start justify-between gap-3">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Platform Average Rating</div>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-3xl font-extrabold font-mono text-charcoal-900" data-count-to="{{ number_format($avgRating ?? 0, 1) }}" data-decimals="1">{{ number_format($avgRating ?? 0, 1) }}</span>
                        <x-icon name="star" class="w-6 h-6 text-gold-500 fill-gold-400" />
                    </div>
                </div>
                <span class="w-9 h-9 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="star" class="w-4 h-4 fill-gold-400" />
                </span>
            </div>
            <div data-reveal data-reveal-delay="80" class="qs-card qs-card-hover p-5 flex items-start justify-between gap-3">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Total Reviews (<span data-filter-count="admin-fb">{{ $feedbacks->count() }}</span> shown)</div>
                    <div class="text-3xl font-extrabold font-mono text-charcoal-900 mt-1" data-count-to="{{ $totalFeedbacks ?? 0 }}">{{ $totalFeedbacks ?? 0 }}</div>
                </div>
                <span class="w-9 h-9 rounded-xl bg-cream-100 border border-beige-200 text-charcoal-900 flex items-center justify-center shrink-0">
                    <x-icon name="message-square" class="w-4 h-4 text-gold-600" />
                </span>
            </div>
        </div>

        @if($feedbacks->isNotEmpty())
            <div data-filter-group="admin-fb" class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter reviews by rating">
                <button type="button" data-filter-value="all" aria-pressed="true" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-charcoal-900 text-ivory-100 border-charcoal-900 transition active:scale-95">All Shown</button>
                <button type="button" data-filter-value="star-5" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">5-Star Top Rated</button>
                <button type="button" data-filter-value="star-4" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">4-Star Good</button>
                <button type="button" data-filter-value="low" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">3 Stars &amp; Below</button>
            </div>
        @endif

        <div data-filter-empty="admin-fb" class="hidden qs-card p-8 text-center text-sm text-taupe-500">
            No reviews match the selected rating filter.
        </div>

        <div data-filter-list="admin-fb" data-reveal tabindex="0" role="region" aria-label="User feedbacks table" class="qs-table-wrap shadow-soft">
            <table class="qs-table qs-table-responsive text-sm">
                <thead>
                    <tr>
                        <th scope="col">Resident</th>
                        <th scope="col">Property</th>
                        <th scope="col">Rating</th>
                        <th scope="col">Comment</th>
                        <th scope="col" class="text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feedbacks as $feedback)
                        @php
                            $fbTags = 'star-' . (int) $feedback->rating . ((int) $feedback->rating <= 3 ? ' low' : '');
                        @endphp
                        <tr data-filter-item="admin-fb" data-filter-tags="{{ $fbTags }}">
                            <th scope="row" class="font-semibold text-charcoal-900 text-left">
                                {{ $feedback->user->name ?? 'Anonymous' }}
                            </th>
                            <td data-label="Property" class="font-medium text-gold-700">
                                {{ $feedback->property->title ?? 'Deleted Listing' }}
                            </td>
                            <td data-label="Rating">
                                <span class="inline-flex items-center gap-1 whitespace-nowrap px-2.5 py-1 rounded-full bg-gold-50 border border-gold-200 text-charcoal-900 text-xs font-bold">
                                    <x-icon name="star" class="w-3.5 h-3.5 text-gold-500 fill-gold-400" />
                                    <span>{{ $feedback->rating }}/5</span>
                                </span>
                            </td>
                            <td data-label="Comment" class="text-charcoal-800 max-w-md">
                                {{ $feedback->comment }}
                            </td>
                            <td data-label="Moderation" class="text-right">
                                <button
                                    type="button"
                                    data-open-dialog="confirmActionModal"
                                    data-form-action="{{ route('admin.feedbacks.destroy', $feedback->id) }}"
                                    data-dialog-title="Delete this review?"
                                    data-dialog-subtitle="This permanently removes the review from the property listing."
                                    class="px-3 py-1.5 rounded-full bg-danger-50 hover:bg-danger-100 border border-danger-200 text-danger-700 text-xs font-semibold"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-10 text-taupe-500">No feedbacks submitted yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $feedbacks->links() }}
        </div>

        @if(isset($tenantReviews) && $tenantReviews->isNotEmpty())
            <section class="space-y-3 pt-4">
                <h2 class="font-display text-lg font-extrabold text-charcoal-900">Verified Tenant Reviews Moderation ({{ $tenantReviews->count() }})</h2>
                <div class="qs-table-wrap shadow-soft">
                    <table class="qs-table qs-table-responsive text-sm">
                        <thead>
                            <tr>
                                <th scope="col">Tenant</th>
                                <th scope="col">Boarding House</th>
                                <th scope="col">Rating</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tenantReviews as $rev)
                                <tr>
                                    <th scope="row" class="text-left font-semibold text-charcoal-900">{{ $rev->user->name ?? 'Tenant' }}</th>
                                    <td data-label="Boarding House">{{ $rev->property->title ?? 'Boarding House' }}</td>
                                    <td data-label="Rating" class="font-mono font-bold">{{ $rev->rating }}/5</td>
                                    <td data-label="Status"><x-status-badge :type="$rev->status ?? 'published'" /></td>
                                    <td data-label="Action" class="text-right">
                                        <form method="POST" action="{{ route('admin.reviews.moderate', $rev->id) }}" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            <select name="status" class="min-h-[34px] px-2.5 py-1 rounded-full border border-beige-200 bg-white text-xs text-charcoal-900">
                                                <option value="published" @selected(($rev->status ?? 'published') === 'published')>Published</option>
                                                <option value="flagged" @selected($rev->status === 'flagged')>Flagged</option>
                                                <option value="hidden" @selected($rev->status === 'hidden')>Hidden</option>
                                            </select>
                                            <button type="submit" class="qs-btn-cream px-3 py-1 rounded-full text-xs">Save</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
@endsection
