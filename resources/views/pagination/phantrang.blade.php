<input type="hidden" name="_currentPage" id="_currentPage" value="{{$paginator->currentPage()}}">
<style>
    .search-pagination {
        display: grid;
        grid-template-columns: max-content minmax(0, 1fr) max-content;
        align-items: center;
        gap: .5rem;
        width: 100%;
    }
    .search-pagination .main_paginate {
        min-width: 0;
        overflow-x: auto;
        overscroll-behavior-x: contain;
    }
    .search-pagination .pagination {
        display: flex;
        flex-wrap: nowrap;
        justify-content: center;
        width: max-content;
        margin: 0 auto;
    }
    .search-pagination #cbo_nuber_record_page {
        width: 5rem;
    }
    @media (max-width: 767.98px) {
        .search-pagination {
            grid-template-columns: minmax(0, 1fr) max-content;
        }
        .search-pagination .dataTables_info {
            grid-column: 1 / -1;
        }
        .search-pagination .main_paginate {
            grid-column: 1 / -1;
            grid-row: 2;
        }
        .search-pagination > div:last-child {
            grid-column: 2;
            grid-row: 1;
        }
    }
</style>
<div class="search-pagination">
    <div>
        <div class="dataTables_info"><span class="page-link">Có {{$paginator->count()}}/ {{$paginator->total()}} bản ghi</span></div>
    </div>
    <div class="main_paginate">
            @if ($paginator->hasPages())
            <ul class="pagination pagination-sm">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                <li class="page-item disabled"><span class="page-link" style="color:black"><i class="fas fa-arrow-alt-circle-left fa-2x" style="color: steelblue;"></i></span></li>
                @else
                   <li class="page-item"><a href="{{ request()->fullUrlWithQuery(['offset' => $paginator->currentPage() - 1, 'limit' => request('limit', 15)]) }}" page="{{$paginator->currentPage() - 1}}" class="page-link" style="color:black !important" rel="prev"><i class="fas fa-arrow-alt-circle-left fa-2x" style="color: steelblue;"></i></a></li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                <li class="page-item disabled"><span class="page-link" style="color:black !important">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                <li class="page-item active"><span class="page-link" style="color:black !important;background-color:#6edf64">{{ $page }}</span></li>
                @else
                <li class="page-item"><a href="{{ request()->fullUrlWithQuery(['offset' => $page, 'limit' => request('limit', 15)]) }}" page="{{ $page }}" class="page-link" style="color:black !important">{{ $page }}</a></li>
                @endif
                @endforeach
                @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                <li class="page-item"><a href="{{ request()->fullUrlWithQuery(['offset' => $paginator->currentPage() + 1, 'limit' => request('limit', 15)]) }}" page="{{$paginator->currentPage() + 1}}" class="page-link" style="color:black !important" rel="next"><i class="fas fa-arrow-alt-circle-right fa-2x" style="color: steelblue;"></i></a></li>
                @else
                <li class="page-item disabled"><span class="page-link" style="color:black"><i class="fas fa-arrow-alt-circle-right fa-2x" style="color: steelblue;"></i></span></li>
                @endif
            </ul>
            @else
            <ul class="pagination pagination-sm">
                <li class="page-item disabled"><span class="page-link" style="color:black !important"><i class="fas fa-arrow-alt-circle-left fa-2x" style="color: steelblue;"></i></i></span></li>
                <li class="page-item active"><span class="page-link" style="color:black">1</span></li>
                <li class="page-item disabled"><span class="page-link" style="color:black"><i class="fas fa-arrow-alt-circle-right fa-2x" style="color: steelblue;"></i></span></li>
            </ul>
            @endif
        </div>
    </div>
    
    <div>
            <select id="cbo_nuber_record_page" class="form-control input-sm" name="cbo_nuber_record_page">
                <option id="15" name="15" value="15">15</option>
                <option id="30" name="30" value="30">30</option>
                <option id="50" name="50" value="50">50</option>
            </select>
        </div>
</div>
