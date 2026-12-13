@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-3 pt-2">
        <div class="flex justify-between flex-1 sm:hidden gap-2">
            @if ($paginator->onFirstPage())
                <span class="px-4 py-2 text-xs font-semibold text-taupe-400 bg-cream-100 border border-beige-200 rounded-full cursor-default">
                    Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-4 py-2 text-xs font-semibold text-charcoal-900 bg-white border border-beige-200 rounded-full hover:bg-cream-100 transition">
                    Previous
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-4 py-2 text-xs font-semibold qs-btn-gold rounded-full">
                    Next
                </a>
            @else
                <span class="px-4 py-2 text-xs font-semibold text-taupe-400 bg-cream-100 border border-beige-200 rounded-full cursor-default">
                    Next
                </span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-taupe-500">
                    Showing <span class="font-bold text-charcoal-900">{{ $paginator->firstItem() }}</span>
                    to <span class="font-bold text-charcoal-900">{{ $paginator->lastItem() }}</span>
                    of <span class="font-bold text-charcoal-900">{{ $paginator->total() }}</span> results
                </p>
            </div>

            <div>
                <span class="inline-flex items-center gap-1 rounded-full bg-white p-1 border border-beige-200 shadow-sm">
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" class="w-8 h-8 rounded-full flex items-center justify-center text-taupe-400 cursor-default">
                            <x-icon name="chevron-left" class="w-4 h-4" />
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page" class="w-8 h-8 rounded-full flex items-center justify-center text-charcoal-800 hover:bg-cream-100 transition">
                            <x-icon name="chevron-left" class="w-4 h-4" />
                        </a>
                    @endif

                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span class="px-2 text-xs font-semibold text-taupe-400">{{ $element }}</span>
                        @endif
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page" class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold bg-gold-500 text-charcoal-900 shadow-sm">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-semibold text-charcoal-800 hover:bg-cream-100 transition">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page" class="w-8 h-8 rounded-full flex items-center justify-center text-charcoal-800 hover:bg-cream-100 transition">
                            <x-icon name="chevron-right" class="w-4 h-4" />
                        </a>
                    @else
                        <span aria-disabled="true" class="w-8 h-8 rounded-full flex items-center justify-center text-taupe-400 cursor-default">
                            <x-icon name="chevron-right" class="w-4 h-4" />
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
