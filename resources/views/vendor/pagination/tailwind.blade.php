@if ($paginator->hasPages())
    <nav class="pagination-nav" role="navigation" aria-label="Paginación">
        <p class="pagination-summary">
            @if ($paginator->firstItem())
                Mostrando {{ $paginator->firstItem() }} a {{ $paginator->lastItem() }} de {{ $paginator->total() }} resultados
            @else
                Mostrando {{ $paginator->count() }} de {{ $paginator->total() }} resultados
            @endif
        </p>

        <div class="pagination-controls">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Página anterior">Anterior</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior">Anterior</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="pagination-ellipsis" aria-label="Más páginas">{{ $element }}</span>
                @elseif (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Ir a la página {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Página siguiente">Siguiente</a>
            @else
                <span aria-disabled="true" aria-label="Página siguiente">Siguiente</span>
            @endif
        </div>
    </nav>
@endif
