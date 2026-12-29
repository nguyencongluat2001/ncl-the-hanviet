<style>
    .unit-edit span {
        font-size: 19px;
    }
</style>
@php
use Modules\System\Dashboard\Blog\Models\BlogImagesModel;

@endphp
<div class="table-responsive pmd-card pmd-z-depth ">
    <table id="table-data" class="table table-bordered table-striped table-condensed dataTable no-footer">
        <thead>
            <tr>
                <td class="product-select-column" align="center"><input type="checkbox" name="chk_all_item_id"
                        onclick="checkbox_all_item_id(document.forms[0].chk_item_id);"></td>
                <td class="product-number-column" align="center"><b>STT</b></td>
                <!-- <td align="center"><b>Ngày thêm</b></td> -->
                <td class="product-name-column" align="center"><b>Tên</b></td>
                <td class="product-cover-column" align="center"><b>Ảnh đại diện</b></td>
                <!-- <td align="center"><b>Trạng thái</b></td> -->
                <td class="product-actions-column" align="center"><b>#</b></td>
            </tr>
        </thead>
        <tbody>
        @foreach ($datas as $key => $data)
                <tr>
                    <td class="product-select-column" style="vertical-align: middle;" align="center"><input type="checkbox" name="chk_item_id"
                            value="{{ $data['id'] }}"></td>
                    <td class="product-number-column" style="vertical-align: middle;" align="center">{{ ($datas->currentPage() - 1) * $datas->perPage() + $key + 1 }}</td>
                    <!-- <td style="width:5% ;vertical-align: middle;" align="center">{{ $data['created_at']}}</td> -->
                    <td class="product-name-column" style="white-space: inherit;vertical-align: middle;">{{ $data['name'] }}</td>
                    <td class="product-cover-column" style="vertical-align: middle;" align="center"><img src="{{url('/file-image-client/product/')}}/{{ !empty($data['image'])?$data['image']:'' }}" alt="Ảnh đại diện {{ $data['name'] }}" class="product-cover-thumbnail"></td>
                    <!-- <td style="width:5% ;vertical-align: middle;" align="center">{{($data['status'] == '1') ? 'Hoạt động' : 'Không hoạt động'}}</td> -->
                    <td class="product-actions-column" style="vertical-align: middle;" align="center">
                        <div class="product-row-actions">
                        <button onclick="JS_Product.editOne('form#frmProduct_index', '{{ $data['id'] }}')" class="btn btn-light product-row-action" type="button" title="Sửa sản phẩm">
                            <i class="far fa-edit"></i>
                        </button>
                        <button onclick="JS_Product.wordsList('{{ $data['id'] }}')" class="btn btn-light product-row-action" type="button" title="Quản lý chữ của sản phẩm">
                            <i style="color:#344767" class="far fa-list-alt"></i>
                        </button>
                         <button onclick="JS_Product.previewProductImage(this)" data-image="{{ asset('file-image-client/product/' . ($data['image'] ?? '')) }}" data-title="{{ $data['name'] }}" class="btn btn-light product-row-action" type="button" title="Xem ảnh sản phẩm" aria-label="Xem ảnh sản phẩm">
                              <i style="" class="far fa-eye"></i>
                        </button>
                        @if(!empty($canDeleteProducts))
                            <button onclick="JS_Product.deleteOne('form#frmProduct_index', '{{ $data['id'] }}')" class="btn btn-light product-row-action" type="button" title="Xóa sản phẩm">
                                <i class="far fa-trash-alt"></i>
                            </button>
                        @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div style="width:100%" class="row">
    <tfoot>
        <tr>
            <td colspan="5">
                {{$datas->links('pagination.phantrang')}}
            </td>
        </tr>
    </tfoot>
    </div>
</div>
<style>
    #table-data { width: 100%; table-layout: fixed; }
    #table-data .product-select-column { width: 5%; }
    #table-data .product-number-column { width: 5%; }
    #table-data .product-name-column { width: 15%; }
    #table-data .product-cover-column { width: 70%; }
    #table-data .product-actions-column { width: 10%; }
    #table-data .product-cover-thumbnail { display: block; width: auto; max-width: 100%; height: 220px; object-fit: contain; }
    #table-data td { vertical-align: middle; }
    #table-data .product-row-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 4px; }
    #table-data .product-row-action { flex: 0 0 30px; width: 30px; height: 30px; margin: 0; padding: 0; border: 0; border-radius: 7px; color: #202b3d; background: #f1f4f8; box-shadow: none; }
    #table-data .product-row-action:hover { background: #e2e8f0; }
    @media (max-width: 575.98px) {
        #table-data .product-select-column { width: 8%; }
        #table-data .product-number-column { width: 8%; }
        #table-data .product-name-column { width: 22%; overflow-wrap: anywhere; }
        #table-data .product-cover-column { width: 50%; }
        #table-data .product-actions-column { width: 20%; min-width: 72px; }
        #table-data .product-cover-thumbnail { height: 150px; }
        #table-data .product-row-actions { gap: 4px; }
        #table-data .product-row-action { flex-basis: 30px; width: 30px; height: 34px; min-width: 30px; min-height: 34px; font-size: 15px; border-radius: 8px; }
    }
</style>
