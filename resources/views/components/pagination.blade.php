@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Pagination Navigation">
        @if ($paginator->onFirstPage())
            <span class="page-link disabled" aria-disabled="true">&lsaquo; Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="page-link">&lsaquo; Previous</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-link disabled">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-link active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="page-link">Next &rsaquo;</a>
        @else
            <span class="page-link disabled" aria-disabled="true">Next &rsaquo;</span>
        @endif
    </nav>
@endif
