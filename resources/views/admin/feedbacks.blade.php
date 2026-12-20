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
                                        <button type="button"
                                            data-open-dialog="adminModerateReviewModal"
                                            data-dialog-action="{{ route('admin.reviews.moderate', $rev->id) }}"
                                            data-dialog-badge="Review #{{ $rev->id }} · {{ $rev->rating }}/5"
                                            data-dialog-title="Moderate Review · {{ $rev->user->name ?? 'Tenant' }}"
                                            data-dialog-subtitle="Boarding House: {{ $rev->property->title ?? 'Boarding House' }}"
                                            data-dialog-values="{{ json_encode(["status" => $rev->status ?? "published", "moderation_notes" => $rev->moderation_notes ?? ""]) }}"
                                            class="qs-btn-cream px-3.5 py-1.5 rounded-full text-xs font-bold inline-flex items-center gap-1.5">
                                            <x-icon name="sliders-horizontal" class="w-3.5 h-3.5 text-gold-600" />
                                            <span>Moderate</span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>

    <dialog id="adminModerateReviewModal" class="qs-dialog" closedby="any" aria-labelledby="adminModerateReviewTitle">
        <div class="p-6 sm:p-7 space-y-5">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                        <x-icon name="star" class="w-5 h-5" />
                    </div>
                    <div class="min-w-0">
                        <span data-dialog-badge-target class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Review Moderation</span>
                        <h2 id="adminModerateReviewTitle" data-dialog-title-target class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Moderate Tenant Review</h2>
                        <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5">Set public visibility and record moderation justification if flagged or hidden.</p>
                    </div>
                </div>
                <button type="button" data-close-dialog aria-label="Close review moderation modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>

            <form method="POST" action="{{ old('_form_action') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="amr-status" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Visibility Status</label>
                    <select id="amr-status" name="status" class="qs-input">
                        <option value="published">Published (Visible on Listing)</option>
                        <option value="flagged">Flagged (Under Review)</option>
                        <option value="hidden">Hidden (Removed from Public)</option>
                    </select>
                </div>
                <div>
                    <label for="amr-notes" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Moderation Notes (Optional)</label>
                    <textarea id="amr-notes" name="moderation_notes" rows="2" placeholder="Audit note explaining flag or hide decision..." class="qs-input text-sm"></textarea>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                    <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                    <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Save Moderation</button>
                </div>
            </form>
        </div>
    </dialog>
@endsection
