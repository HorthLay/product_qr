@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        <div class="flex justify-center items-center space-x-2 flex-wrap">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <button
                    class="px-3 py-2 bg-gray-200 text-gray-600 rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-700 dark:text-gray-500"
                    disabled aria-label="{{ __('pagination.previous') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                    class="px-3 py-2 bg-gray-200 text-gray-600 rounded-lg hover:bg-gray-300 transition dark:bg-gray-700 dark:text-gray-400 dark:hover:bg-gray-600"
                    aria-label="{{ __('pagination.previous') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="px-3 py-2 text-gray-600 dark:text-gray-400">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <button class="px-3 py-2 bg-blue-600 text-white rounded-lg font-semibold dark:bg-blue-600"
                                aria-current="page">
                                {{ $page }}
                            </button>
                        @else
                            <a href="{{ $url }}"
                                class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                                aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                    class="px-3 py-2 bg-gray-200 text-gray-600 rounded-lg hover:bg-gray-300 transition dark:bg-gray-700 dark:text-gray-400 dark:hover:bg-gray-600"
                    aria-label="{{ __('pagination.next') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @else
                <button
                    class="px-3 py-2 bg-gray-200 text-gray-600 rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-700 dark:text-gray-500"
                    disabled aria-label="{{ __('pagination.next') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            @endif
        </div>
    </nav>
@endif
