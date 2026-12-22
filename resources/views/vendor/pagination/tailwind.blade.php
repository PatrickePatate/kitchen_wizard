@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-2">
        @if ($paginator->onFirstPage())
            <span class="mi-btn mi-btn-secondary mi-btn-sm" aria-disabled="true">{!! __('pagination.previous') !!}</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="mi-btn mi-btn-secondary mi-btn-sm">{!! __('pagination.previous') !!}</a>
        @endif

        <p class="md:hidden text-sm text-ink-muted tabular-nums">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</p>

        <div class="hidden md:flex items-center gap-1">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-1 text-ink-muted" aria-hidden="true">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="mi-btn mi-btn-primary mi-btn-sm min-w-9 px-2 tabular-nums">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}" class="mi-btn mi-btn-sm min-w-9 px-2 tabular-nums hover:bg-surface-muted">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="mi-btn mi-btn-secondary mi-btn-sm">{!! __('pagination.next') !!}</a>
        @else
            <span class="mi-btn mi-btn-secondary mi-btn-sm" aria-disabled="true">{!! __('pagination.next') !!}</span>
        @endif
    </nav>
@endif
