@if ($paginator->hasPages())
<nav class="ct-pagination">
    <div class="ct-pag-info">
        Mostrando <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
        de <strong>{{ $paginator->total() }}</strong> registros
    </div>
    <div class="ct-pag-pages">
        {{-- Anterior --}}
        @if ($paginator->onFirstPage())
            <span class="ct-pag-btn ct-pag-disabled"><i class="fas fa-chevron-left"></i></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="ct-pag-btn"><i class="fas fa-chevron-left"></i></a>
        @endif

        {{-- Números de página --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="ct-pag-btn ct-pag-dots">···</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="ct-pag-btn ct-pag-active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="ct-pag-btn">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Siguiente --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="ct-pag-btn"><i class="fas fa-chevron-right"></i></a>
        @else
            <span class="ct-pag-btn ct-pag-disabled"><i class="fas fa-chevron-right"></i></span>
        @endif
    </div>
</nav>
@endif
