@if ($paginator->hasPages())
    <nav aria-label="Pagination des {{ $entryName }}" class="ui-card mt-5 flex flex-wrap items-center justify-between gap-3 p-3 sm:p-4">
        <p class="text-sm font-medium text-muted">
            {{ $paginator->firstItem() ?? 0 }} à {{ $paginator->lastItem() ?? 0 }} sur {{ $paginator->total() }} {{ $entryName }}
        </p>
        <ul class="flex flex-wrap items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <li><span class="ui-button ui-button-small text-muted" aria-disabled="true">Précédent</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" class="ui-button ui-button-secondary ui-button-small" rel="prev">Précédent</a></li>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="px-1 text-muted">{{ $element }}</span></li>
                @else
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page === $paginator->currentPage())
                                <span aria-current="page" aria-label="Page {{ $page }}" class="ui-button ui-button-small min-w-8 justify-center bg-brand-700 text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="Page {{ $page }}" class="ui-button ui-button-secondary ui-button-small min-w-8 justify-center">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" class="ui-button ui-button-secondary ui-button-small" rel="next">Suivant</a></li>
            @else
                <li><span class="ui-button ui-button-small text-muted" aria-disabled="true">Suivant</span></li>
            @endif
        </ul>
    </nav>
@endif
