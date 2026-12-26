@if ($paginator->hasPages())
    <nav class="zzz-pagination" role="navigation" aria-label="Pagination">
        <p class="zzz-pagination-meta">
            Page <span>{{ $paginator->currentPage() }}</span>
            of <span>{{ $paginator->lastPage() }}</span>
        </p>

        <div class="zzz-pagination-bar">
            @if ($paginator->onFirstPage())
                <span class="zzz-page zzz-page--dir is-disabled" aria-disabled="true">
                    <span aria-hidden="true">←</span>
                    <span class="zzz-page-label">Prev</span>
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    class="zzz-page zzz-page--dir"
                    rel="prev"
                    aria-label="Previous page"
                >
                    <span aria-hidden="true">←</span>
                    <span class="zzz-page-label">Prev</span>
                </a>
            @endif

            <ul class="zzz-page-list">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="zzz-page-item" aria-hidden="true">
                            <span class="zzz-page zzz-page--ellipsis">{{ $element }}</span>
                        </li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            <li class="zzz-page-item">
                                @if ($page == $paginator->currentPage())
                                    <span class="zzz-page is-current" aria-current="page">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="zzz-page" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                                @endif
                            </li>
                        @endforeach
                    @endif
                @endforeach
            </ul>

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    class="zzz-page zzz-page--dir"
                    rel="next"
                    aria-label="Next page"
                >
                    <span class="zzz-page-label">Next</span>
                    <span aria-hidden="true">→</span>
                </a>
            @else
                <span class="zzz-page zzz-page--dir is-disabled" aria-disabled="true">
                    <span class="zzz-page-label">Next</span>
                    <span aria-hidden="true">→</span>
                </span>
            @endif
        </div>
    </nav>
@endif
