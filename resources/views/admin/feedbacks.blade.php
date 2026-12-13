@extends('layouts.admin')

@section('title', 'Feedback Moderation — QuickStay Admin')
@section('page-title', 'Resident Feedback & Ratings')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="qs-card p-5 border-t-4 border-amber-500">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Platform Average Rating</div>
                <div class="text-3xl font-extrabold font-mono text-forest-900 mt-1">{{ number_format($avgRating ?? 0, 1) }} ★</div>
            </div>
            <div class="qs-card p-5 border-t-4 border-forest-700">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Reviews</div>
                <div class="text-3xl font-extrabold font-mono text-forest-900 mt-1">{{ $totalFeedbacks ?? 0 }}</div>
            </div>
        </div>

        <div tabindex="0" role="region" aria-label="User feedbacks table" class="qs-table-wrap shadow-soft">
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
                        <tr>
                            <th scope="row" class="font-semibold text-forest-900 text-left">
                                {{ $feedback->user->name ?? 'Anonymous' }}
                            </th>
                            <td data-label="Property" class="font-medium text-forest-700">
                                {{ $feedback->property->title ?? 'Deleted Listing' }}
                            </td>
                            <td data-label="Rating">
                                <span class="inline-flex items-center gap-1 whitespace-nowrap px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold">
                                    <span aria-hidden="true">★</span>
                                    <span>{{ $feedback->rating }}/5</span>
                                </span>
                            </td>
                            <td data-label="Comment" class="text-slate-700 max-w-md">
                                {{ $feedback->comment }}
                            </td>
                            <td data-label="Moderation" class="text-right">
                                <button
                                    type="button"
                                    data-open-dialog="confirmActionModal"
                                    data-form-action="{{ route('admin.feedbacks.destroy', $feedback->id) }}"
                                    data-dialog-title="Delete this review?"
                                    data-dialog-subtitle="This permanently removes the review from the property listing."
                                    class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-800 text-xs font-semibold"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-10 text-slate-500">No feedbacks submitted yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $feedbacks->links() }}
        </div>
    </div>
@endsection
