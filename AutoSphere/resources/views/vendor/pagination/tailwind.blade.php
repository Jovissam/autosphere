@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="pagination-shell">
        <div class="pagination-list">
            @if ($paginator->onFirstPage())
                <span class="pagination-item is-disabled">{{ __('Previous') }}</span>
            @else
                <a class="pagination-item" href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('Previous') }}</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="pagination-item is-ellipsis">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pagination-item is-active">{{ $page }}</span>
                        @else
                            <a class="pagination-item" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="pagination-item" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('Next') }}</a>
            @else
                <span class="pagination-item is-disabled">{{ __('Next') }}</span>
            @endif
        </div>
    </nav>
@endif
