<div class="product-details-pagination">
    <div class="product-details-pagination__count">
        Có {{ $paginator->count() }}/{{ $paginator->total() }} bản ghi
    </div>

    @if ($paginator->hasPages())
        <nav aria-label="Phân trang danh sách chữ">
            <ul class="pagination pagination-sm">
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled"><span class="page-link" aria-hidden="true"><i class="fas fa-arrow-alt-circle-left fa-2x"></i></span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Trang trước"><i class="fas fa-arrow-alt-circle-left fa-2x"></i></a></li>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                    @elseif (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Trang sau"><i class="fas fa-arrow-alt-circle-right fa-2x"></i></a></li>
                @else
                    <li class="page-item disabled"><span class="page-link" aria-hidden="true"><i class="fas fa-arrow-alt-circle-right fa-2x"></i></span></li>
                @endif
            </ul>
        </nav>
    @endif
</div>

<style>
    .product-details-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 12px;
    }
    .product-details-pagination nav { max-width: 100%; overflow-x: auto; }
    .product-details-pagination .pagination { width: max-content; flex-wrap: nowrap; margin: 0; }
    .product-details-pagination .page-link { color: #263449; cursor: pointer; }
    .product-details-pagination .page-item.active .page-link { color: #111; background: #6edf64; }
    .product-details-pagination .fa-arrow-alt-circle-left,
    .product-details-pagination .fa-arrow-alt-circle-right { color: steelblue; }
    @media (max-width: 767.98px) {
        .product-details-pagination { align-items: flex-start; flex-direction: column; }
        .product-details-pagination nav { width: 100%; }
    }
</style>
