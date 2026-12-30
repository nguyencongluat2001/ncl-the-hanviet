@extends('dashboard.layouts.index')

@section('body')
    <div class="container-fluid quan-hoa-page">
        <section class="content-wrapper">
            <div class="panel panel-default">
                <div class="panel-heading d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Danh sách Quan Hỏa</h4>
                    <a class="btn btn-outline-secondary btn-sm" href="{{ url('/system/urlsearch/index') }}">Danh sách từ</a>
                </div>
                <div class="panel-body">
                    @if(session('status'))
                        <div class="alert alert-success py-2">{{ session('status') }}</div>
                    @endif
                    <form class="quan-hoa-filter" method="GET" action="{{ route('quanhoa.index') }}">
                        <select name="search_by" class="form-control" aria-label="Tìm theo">
                            <option value="name_chu_han" @selected($searchBy === 'name_chu_han')>Chữ Hán</option>
                            <option value="name_quan_hoa" @selected($searchBy === 'name_quan_hoa')>Quan Hỏa</option>
                        </select>
                        <input class="form-control" name="search" value="{{ $search }}" placeholder="Tìm Chữ Hán hoặc Quan Hỏa">
                        <button class="btn btn-primary" type="submit" aria-label="Tìm kiếm"><i class="fas fa-search"></i></button>
                    </form>
                    <div class="quan-hoa-table-wrap">
                        <table class="table table-bordered table-striped quan-hoa-table">
                            <thead><tr>
                                <th class="quan-hoa-order">STT</th>
                                <th class="quan-hoa-hanzi">Chữ Hán</th>
                                <th>Quan Hỏa</th>
                                <th class="quan-hoa-save">Lưu</th>
                            </tr></thead>
                            <tbody>
                                @forelse($details as $detail)
                                    <tr>
                                        <td class="quan-hoa-order">{{ $details->firstItem() + $loop->index }}</td>
                                        <td class="quan-hoa-hanzi">{{ $detail->name_chu_han }}</td>
                                        <td>
                                            <form id="quan-hoa-form-{{ $detail->id }}" class="quan-hoa-row-form" method="POST" action="{{ url('/system/quanhoa/update') }}">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $detail->id }}">
                                                <input type="hidden" name="search_by" value="{{ $searchBy }}">
                                                <input type="hidden" name="search" value="{{ $search }}">
                                                <input type="hidden" name="page" value="{{ $details->currentPage() }}">
                                                <input class="form-control" name="name_quan_hoa" value="{{ $detail->name_quan_hoa }}" aria-label="Quan Hỏa cho {{ $detail->name_chu_han }}">
                                            </form>
                                        </td>
                                        <td class="quan-hoa-save"><button class="btn btn-primary btn-sm" type="submit" form="quan-hoa-form-{{ $detail->id }}">Lưu</button></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center">{{ $search ? 'Không tìm thấy chữ phù hợp.' : 'Chưa có chữ Hán trong từ điển.' }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $details->links('pagination.product-details') }}
                </div>
            </div>
        </section>
    </div>
@endsection

<style>
    .quan-hoa-filter { display: grid; grid-template-columns: 140px minmax(180px, 360px) 42px; justify-content: end; gap: 7px; margin: 12px 0 16px; }
    .quan-hoa-filter .form-control, .quan-hoa-filter .btn { height: 38px; }
    .quan-hoa-table-wrap { max-height: min(72vh, 760px); overflow: auto; }
    .quan-hoa-table { margin: 0; background: #fff; }
    .quan-hoa-table thead th { position: sticky; top: 0; z-index: 1; background: #f1f3f6; }
    .quan-hoa-table td { vertical-align: middle; }
    .quan-hoa-order, .quan-hoa-save { width: 72px; text-align: center; }
    .quan-hoa-hanzi { width: 130px; text-align: center; font-family: 'Noto Serif TC', 'Noto Serif CJK TC', serif; font-size: 34px; }
    .quan-hoa-row-form { margin: 0; }
    @media (max-width: 575.98px) {
        .quan-hoa-filter { grid-template-columns: 100px minmax(0, 1fr) 36px; gap: 5px; }
        .quan-hoa-table { min-width: 440px; }
        .quan-hoa-table th, .quan-hoa-table td { padding: 6px; }
    }
</style>
