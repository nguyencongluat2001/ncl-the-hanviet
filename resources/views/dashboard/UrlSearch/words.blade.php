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
                            <div class="d-flex justify-content-end mb-2">
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('quanhoa.index') }}">Mở trang Quan Hỏa</a>
                            </div>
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
                                <table class="table table-bordered table-striped word-search-table">
                                    <thead><tr>
                                        <th class="word-search-number-column">STT</th>
                                        <th>Chữ Hán</th>
                                        <th>Hán Việt</th>
                                        <th>Quan Hỏa</th>
                                        <th class="word-search-edit-column">Sửa</th>
                                    </tr></thead>
                                    <tbody>
                                    @forelse($details as $detail)
                                        <tr>
                                            <td class="word-search-number">{{ $details->firstItem() + $loop->index }}</td>
                                            <td class="word-search-hanzi">{{ $detail->name_chu_han }}</td>
                                            <td>{{ $detail->name_han_viet }}</td>
                                            <td>{{ $detail->name_quan_hoa }}</td>
                                            <td><button type="button" class="word-search-edit" onclick="JS_Product.wordForm('{{ $detail->product_id }}', '{{ $detail->id }}')" title="Sửa" aria-label="Sửa"><i class="far fa-edit"></i></button></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="word-search-empty">{{ $search !== '' ? 'Không tìm thấy chữ phù hợp.' : 'Chưa có chữ nào trong product_details.' }}</td></tr>
                                    @endforelse
                                    </tbody>
                                </table>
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
    .word-search-table { margin: 0; background: #fff; }
    .word-search-table th { position: sticky; top: 0; z-index: 1; background: #f1f3f6; color: #34445c; white-space: nowrap; }
    .word-search-table td { vertical-align: middle; }
    .word-search-number-column, .word-search-number { width: 70px; text-align: center; color: #647080; }
    .word-search-hanzi { width: 120px; font-family: 'Noto Serif TC', 'Noto Serif CJK TC', serif; font-size: 30px; line-height: 1.2; text-align: center; }
    .word-search-edit-column, .word-search-edit { width: 55px; text-align: center; }
    .word-search-edit { border: 0; background: transparent; color: #263449; font-size: 17px; cursor: pointer; }
    .word-search-empty { padding: 36px 12px; color: #647080; text-align: center; }

    @media (max-width: 575.98px) {
        .word-search-scroll { max-height: 65vh; overflow: auto; border-radius: 10px; scrollbar-gutter: auto; }
        .word-search-page-filter { grid-template-columns: 104px minmax(0, 1fr) 36px; gap: 5px; margin: 8px 0 12px; }
        .word-search-page-filter .form-control { height: 35px; padding: 6px 7px; font-size: 11px; }
        .word-search-page-button { width: 36px; height: 35px; font-size: 12px; }
        .word-search-table { min-width: 560px; font-size: 12px; }
        .word-search-table th, .word-search-table td { padding: 7px 6px; }
        .word-search-hanzi { width: 72px; font-size: 26px; }
    }
</style>
