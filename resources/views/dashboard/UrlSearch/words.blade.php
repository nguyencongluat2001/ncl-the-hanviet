@extends('dashboard.layouts.index')

@section('body')
    <script type="text/javascript" src="{{ URL::asset('dist/js/backend/pages/JS_Product.js') }}"></script>
    <div class="container-fluid all-product-words" id="all-product-words">
        <input type="hidden" id="_token" value="{{ csrf_token() }}">
        <div class="row">
            <div class="col-12">
                <section class="content-wrapper">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <form id="word-search-page-filter" class="word-search-page-filter" method="GET" action="{{ url('/system/urlsearch/index') }}">
                                <select name="search_by" class="form-control" aria-label="Chọn cột để lọc">
                                    <option value="name_chu_han" @selected($searchBy === 'name_chu_han')>Chữ Hán</option>
                                    <option value="name_quan_hoa" @selected($searchBy === 'name_quan_hoa')>Quan hỏa</option>
                                    <option value="name_han_viet" @selected($searchBy === 'name_han_viet')>Hán Việt</option>
                                </select>
                                <input name="search" class="form-control" type="search" value="{{ $search }}" placeholder="Nhập nội dung cần tìm..." aria-label="Nội dung cần tìm">
                                <button type="submit" class="btn btn-primary word-search-page-button" title="Tìm kiếm" aria-label="Tìm kiếm"><i class="fas fa-search"></i></button>
                            </form>

                            <div class="word-search-scroll">
                                <div class="word-search-grid">
                                    @forelse($details as $detail)
                                        <article class="word-search-item" role="button" tabindex="0" onclick="JS_Product.wordForm('{{ $detail->product_id }}', '{{ $detail->id }}')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();JS_Product.wordForm('{{ $detail->product_id }}', '{{ $detail->id }}')}">
                                            <span class="word-search-number">{{ $details->firstItem() + $loop->index }}</span>
                                            <span class="word-search-hanzi">{{ $detail->name_chu_han }}</span>
                                            <div class="word-search-reading">
                                                <strong>{{ $detail->name_quan_hoa }}</strong>
                                                <span>{{ $detail->name_han_viet }}</span>
                                            </div>
                                        </article>
                                    @empty
                                        <div class="word-search-empty">{{ $search !== '' ? 'Không tìm thấy chữ phù hợp.' : 'Chưa có chữ nào trong product_details.' }}</div>
                                    @endforelse
                                </div>
                            </div>
                            {{ $details->links('pagination.product-details') }}
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <div class="modal fade" id="wordsmodal" role="dialog" aria-hidden="true"></div>

    <script>
        var baseUrl = '{{ url('') }}';
        var JS_Product = new JS_Product(baseUrl, 'system', 'product');
        $(function () {
            $('.link-product').removeClass('active');
            NclLib.active('.link-urlsearch');
        });
    </script>
@endsection

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+TC:wght@400;500&display=swap" rel="stylesheet">
<style>
    .word-search-scroll { max-height: min(72vh, 760px); overflow: auto; border: 1px solid #e6e3df; border-radius: 12px; background: #fbfaf8; scrollbar-gutter: stable; -webkit-overflow-scrolling: touch; }
    .word-search-page-filter { display: grid; grid-template-columns: 145px minmax(200px, 320px) 42px; justify-content: end; gap: 8px; margin: 12px 0 18px; }
    .word-search-page-filter .form-control { height: 38px; min-width: 0; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; }
    .word-search-page-button { height: 38px; margin: 0; padding: 0; border-radius: 10px; }
    .word-search-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 4px 10px; padding: 12px; }
    .word-search-item { display: flex; min-width: 0; min-height: 66px; align-items: center; gap: 10px; padding: 7px 8px; border-radius: 9px; color: #171717; cursor: pointer; transition: background .15s ease; }
    .word-search-item:hover { background: #f1efec; }
    .word-search-item:focus-visible { outline: 2px solid #7c8da5; outline-offset: -2px; }
    .word-search-number { flex: 0 0 20px; color: #647080; font-size: 13px; text-align: right; }
    .word-search-hanzi { display: grid; flex: 0 0 50px; width: 50px; height: 50px; place-items: center; border-radius: 9px; background: #ffe3c5; color: #111; font-family: 'Noto Serif TC', 'Noto Serif CJK TC', serif; font-size: 34px; font-weight: 400; line-height: 1; user-select: text; }
    .word-search-reading { display: flex; min-width: 0; flex: 1; flex-direction: column; gap: 2px; overflow: hidden; }
    .word-search-reading strong { overflow: hidden; font-size: 16px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .word-search-reading span { overflow: hidden; color: #68717c; font-size: 11px; font-weight: 400; text-overflow: ellipsis; white-space: nowrap; }
    .word-search-empty { grid-column: 1 / -1; padding: 36px 12px; color: #647080; text-align: center; }

    @media (max-width: 575.98px) {
        .word-search-scroll { max-height: 65vh; overflow: auto; border-radius: 10px; scrollbar-gutter: auto; }
        .word-search-page-filter { grid-template-columns: 104px minmax(0, 1fr) 36px; gap: 5px; margin: 8px 0 12px; }
        .word-search-page-filter .form-control { height: 35px; padding: 6px 7px; font-size: 11px; }
        .word-search-page-button { width: 36px; height: 35px; font-size: 12px; }
        .word-search-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 2px; padding: 7px; }
        .word-search-item { min-height: 58px; gap: 6px; padding: 5px 3px; }
        .word-search-number { flex-basis: 17px; font-size: 11px; }
        .word-search-hanzi { flex-basis: 40px; width: 40px; height: 40px; font-size: 28px; }
        .word-search-reading strong { font-size: 13px; }
        .word-search-reading span { font-size: 10px; }
    }
</style>
