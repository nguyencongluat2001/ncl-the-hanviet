<div class="modal-dialog modal-xl product-edit-dialog">
    <div class="modal-content card">
        <div class="modal-header">
            <h5 class="modal-title">{{ ($data['reading_mode'] ?? '') === 'quan_hoa' ? 'Cập nhật Quan Hỏa' : 'Cập nhật bài viết' }}</h5>
            <span type="button" class="btn btn-sm" data-bs-dismiss="modal" style="background: #f1f2f2;">
                X
            </span>
        </div>
        <div class="card-body">
            <form id="frmAdd" role="form" action="" method="POST" enctype="multipart/form-data"
                data-reading-mode="{{ $data['reading_mode'] ?? 'han_viet' }}"
                data-quan-hoa-save-url="{{ url('/system/product/words/quan-hoa/save') }}"
                data-quan-hoa-suggestions-url="{{ url('/system/product/words/quan-hoa/suggestions') }}"
                data-word-sync-url="{{ url('/system/product/words/sync') }}"
                data-word-lookup-url="{{ url('/system/product/words/lookup') }}"
                data-word-suggestions-url="{{ url('/system/product/words/suggestions') }}">
                <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="id" id="id" value="{{!empty($data['id'])?$data['id']:''}}">
                @if(($data['reading_mode'] ?? '') === 'quan_hoa')
                    <textarea id="quanHoaValueMap" hidden>{{ json_encode($data['quan_hoa_map'] ?? [], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) }}</textarea>
                @endif
                <div class="row product-edit-layout">
                    <div class="col-md-3 product-image-column">
                        <div class="product-image-panel">
                            <span class="control-label required">Chọn ảnh đại diện</span>
                            <label for="upload_image" class="label-upload">Chọn ảnh</label>
                            <input type="file" hidden name="upload_image" id="upload_image" onchange="readURL(this)">
                            <div class="product-image-zoom-controls">
                                <label for="productImageZoomRange">Zoom ảnh</label>
                                <input id="productImageZoomRange" type="range" min="100" max="300" step="5" value="100" oninput="setProductImageZoom(this.value)" aria-label="Phóng to ảnh">
                                <span id="productImageZoomLabel">100%</span>
                                <button type="button" onclick="setProductImageZoom(100)">Đặt lại</button>
                            </div>
                            <div class="product-image-zoom" id="productImageViewerStage">
                                @if(!empty($data['image']))
                                <img id="show_img" src="{{url('/file-image-client/product/')}}/{{$data['image']}}" alt="Ảnh đại diện sản phẩm">
                                @else
                                <img id="show_img" hidden alt="Ảnh đại diện sản phẩm">
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-9 product-info-column">
                    <div class="product-edit-actions-top">
                        @if(($data['reading_mode'] ?? '') !== 'quan_hoa')
                            <button id="btn_sync_dictionary" class="btn btn-success btn-sm" style="background: #3f9635;color: #ffffff;" type="button" onclick="syncProductDictionaryWords()">Syn từ mới</button>
                            <button id="btn_fill_hanzi" class="btn btn-primary btn-sm" type="button" style="background: #2e4aff;color: #ffffff;" onclick="fillHanziFromDictionary()">Lấy dữ liệu</button>
                        @else
                            <button id="btn_fill_quan_hoa" class="btn btn-primary btn-sm" style="background: #2e4aff;color: #ffffff;" type="button" onclick="fillQuanHoaFromDictionary()">Lấy dữ liệu Quan Hỏa</button>
                        @endif
                        <button id="btn_export_product_word" class="btn btn-outline-primary btn-sm" type="button" onclick="exportProductWordDocument()">Xuất Word</button>
                        <div class="hanzi-copy-actions">
                            <select id="hanzi_copy_type" class="form-control form-control-sm" aria-label="Chọn loại chữ để sao chép">
                                <option value="hanzi">Chữ Hán</option>
                                <option value="hanviet">{{ ($data['reading_mode'] ?? '') === 'quan_hoa' ? 'Quan Hỏa' : 'Hán Việt' }}</option>
                                <option value="both">Chữ Hán + {{ ($data['reading_mode'] ?? '') === 'quan_hoa' ? 'Quan Hỏa' : 'Hán Việt' }}</option>
                            </select>
                            <select id="hanzi_copy_column" class="form-control form-control-sm" aria-label="Chọn cột để sao chép">
                                <option value="all">Tất cả cột</option>
                                <option value="1">Cột 1</option><option value="2">Cột 2</option><option value="3">Cột 3</option>
                                <option value="4">Cột 4</option><option value="5">Cột 5</option><option value="6">Cột 6</option>
                            </select>
                            <button id="btn_copy_hanzi_column" class="btn btn-outline-secondary btn-sm" type="button" onclick="copyHanziColumn()">Sao chép</button>
                        </div>
                        <div class="hanzi-font-actions" aria-label="Định dạng chữ Hán trong bảng">
                            <select id="hanzi_font_family" class="form-control form-control-sm" aria-label="Chọn font chữ Hán">
                                <option value="">Font chữ Hán</option>
                                <option value="'AR PL UKai TW', serif" selected>AR PL UKai TW</option>
                                <option value="serif">Serif</option>
                                <option value="sans-serif">Sans-serif</option>
                            </select>
                            <select id="hanzi_font_size" class="form-control form-control-sm" aria-label="Chọn cỡ chữ Hán">
                                <option value="">Cỡ chữ</option>
                                <option value="12px">12</option><option value="16px">16</option>
                                <option value="20px">20</option><option value="24px">24</option>
                                <option value="28px">28</option><option value="32px">32</option>
                                <option value="36px">36</option><option value="48px">48</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <p for="example-text-input" class="form-control-label required">Thể loại</p>
                            <select class="form-control input-sm chzn-select" name="code_category" id="code_category">
                                <option value=''>-- Chọn thể loại --</option>
                                @foreach($data['category'] as $item)

                                <option @if((isset($data['code']) && $data['code'] == $item['code_category']) || 
                                        (isset($data['code_category']) && $data['code_category'] == $item['code_category'])) selected @endif 
                                        value="{{$item['code_category']}}">{{$item['name_category']}}</option>
                                
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <p for="example-text-input" class="form-control-label required">Tên </p>
                            <input class="form-control" type="text" value="{{!empty($data['name'])?$data['name']:''}}" name="name" id="name" placeholder="Nhập Tên..." />
                        </div>
                    </div>
                    {{-- trạng thái --}}
                    <!-- <div class="col-md-6">
                        <div class="row form-group" id="div_hinhthucgiai">
                            <span class="control-label">Trạng thái</span><br>
                            <div>
                                <input type="checkbox" name="status" id="status" {{(empty($data['id']) || (isset($data['status']) && $data['status'] == '1')) ? 'checked' : ''}} />
                                <label for="status">Hoạt động</label> <br>
                            </div>
                        </div>
                    </div> -->
                    <!-- <br> -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <!-- <p for="example-text-input" class="form-control-label">Thông tin sản phẩm</p> -->
                            <textarea class="form-control" type="text" rows="10" cols="30" name="decision" id="decision" placeholder="Thông tin sản phẩm...">{{!empty($data['decision'])?$data['decision']:''}}</textarea>
                        </div>
                    </div>
                </div>
                    </div>
                    <div class="modal-footer product-edit-footer">
                        <!-- <button id="btn_sync_dictionary" class="btn btn-outline-success btn-sm" type="button" onclick="syncProductDictionaryWords()">Đồng bộ</button>
                        <button id="btn_fill_hanzi" class="btn btn-outline-primary btn-sm" type="button" onclick="fillHanziFromDictionary()">Lấy dữ liệu</button> -->
                        <button id='btn_create' class="btn btn-primary btn-sm" type="button">{{ ($data['reading_mode'] ?? '') === 'quan_hoa' ? 'Lưu Quan Hỏa' : 'Cập nhật' }}</button>
                        <button type="button" class="btn btn-default btn-sm" data-bs-dismiss="modal" style="background: #f1f2f2;">Đóng</button>
                    </div>
            </form>
        </div>
    </div>
</div>
<style>
    .product-edit-layout { align-items: stretch; }
    .product-edit-actions-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 8px; margin-bottom: 10px; }
    .hanzi-copy-actions { display: inline-flex; flex: 0 0 auto; align-items: center; align-self: center; gap: 6px; white-space: nowrap; }
    .hanzi-font-actions { display: inline-flex; flex: 0 0 auto; align-items: center; gap: 6px; white-space: nowrap; }
    #hanzi_copy_type,
    #hanzi_copy_column,
    #btn_copy_hanzi_column,
    #hanzi_font_family,
    #hanzi_font_size {
        height: 32px !important;
        min-height: 32px !important;
        box-sizing: border-box;
        font-family: inherit;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.5;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        vertical-align: middle;
        display: inline-flex;
        align-items: center;
        position: relative;
        top: 0 !important;
        transform: none !important;
    }
    #hanzi_copy_type { width: 88px; min-width: 88px; padding: 4px 6px; }
    #hanzi_copy_column { width: 210px; min-width: 210px; padding: 4px 6px; }
    #hanzi_font_family { width: 150px; min-width: 150px; padding: 4px 6px; }
    #hanzi_font_size { width: 82px; min-width: 82px; padding: 4px 6px; }
    #btn_copy_hanzi_column { width: 100px; display: inline-flex; align-items: center; justify-content: center; padding: 0 6px !important; transform: none !important; }
    .product-edit-dialog { margin: 0 !important; }
    .product-edit-dialog .cke_top { display: none !important; }
    .product-edit-dialog .cke_chrome { border: 0 !important; box-shadow: none !important; }
    .product-edit-layout > .product-image-column,
    .product-edit-layout > .product-info-column { padding-left: 0 !important; padding-right: 0 !important; }
    .product-edit-layout .row > * { padding-left: 0 !important; padding-right: 0 !important; }
    .product-image-column { display: flex; }
    .product-image-panel { position: sticky; top: 12px; width: 100%; align-self: flex-start; }
    .product-image-panel .control-label { display: block; margin-bottom: 8px; }
    .product-image-panel .label-upload { display: inline-block; margin-bottom: 12px; }
    .product-image-zoom-controls { display: flex; align-items: center; gap: 8px; margin: 0 0 8px; font-size: 12px; }
    .product-image-zoom-controls label { margin: 0; white-space: nowrap; }
    .product-image-zoom-controls input { flex: 1; min-width: 50px; accent-color: #4f6ee8; }
    .product-image-zoom-controls button { padding: 4px 8px; border: 1px solid #d7deea; border-radius: 6px; background: #fff; font-size: 12px; }
    .product-image-zoom { display: block; width: 100%; height: min(62vh, 620px); min-height: 280px; padding: 0; overflow: auto; overscroll-behavior: contain; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; -webkit-overflow-scrolling: touch; }
    .product-image-zoom { cursor: grab; }
    .product-image-zoom.is-dragging { cursor: grabbing; user-select: none; }
    .product-image-zoom img { display: block; width: 100%; max-width: none; height: auto; object-fit: contain; }
    .product-image-zoom img[hidden] { display: none; }
    .product-edit-footer { grid-column: 1 / -1; width: 100%; justify-content: flex-end; gap: 8px; padding-bottom: 0; }
    @media (min-width: 992px) {
        .product-edit-dialog { width: 100vw; max-width: none; height: 100vh; margin: 0; }
        .product-edit-dialog .modal-content { display: flex; flex-direction: column; width: 100%; height: 100vh; border-radius: 0; }
        .product-edit-dialog .card-body { flex: 1 1 auto; min-height: 0; overflow: auto; }
        .product-image-column { display: block; }
        .product-info-column { min-width: 0; }
        .product-edit-dialog .product-edit-layout .cke_contents { min-height: calc(100vh - 460px); }
    }
    .product-edit-layout .cke_contents { min-height: 420px; }
    @media (max-width: 767.98px) {
        .product-edit-dialog input:not([type="range"]),
        .product-edit-dialog select,
        .product-edit-dialog textarea,
        .product-edit-dialog .chosen-container,
        .product-edit-dialog .chosen-container input {
            font-size: 16px !important;
            -webkit-text-size-adjust: 100%;
        }
        .product-edit-dialog {
            position: fixed;
            inset: 0 auto auto 0;
            width: 100vw !important;
            max-width: 100vw !important;
            height: 100vh;
            height: 100dvh;
            margin: 0 !important;
            transform: none !important;
        }
        .product-edit-dialog .modal-content {
            width: 100%;
            max-width: 100%;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
            border: 0;
            border-radius: 0;
        }
        .product-edit-dialog .card-body {
            min-height: 0;
            overflow-x: hidden;
            overflow-y: auto;
            padding-left: 12px;
            padding-right: 12px;
        }
        .product-edit-layout { display: flex; flex-direction: column; }
        .product-edit-layout > * { min-width: 0; max-width: 100%; }
        .product-edit-layout > .product-info-column { display: contents; }
        .product-info-column > .row { display: contents; }
        .product-edit-actions-top { order: 0; }
        .product-info-column > .row > .col-md-6:first-child { order: 1; width: 100%; }
        .product-info-column > .row > .col-md-6:nth-child(2) { order: 2; width: 100%; }
        .product-image-column { order: 3; width: 100%; }
        .product-info-column > .row > .col-md-12 { order: 4; width: 100%; }
        .product-edit-footer { order: 5; }
        .product-image-panel { position: static; margin-bottom: 18px; }
        .product-image-zoom {
            width: 92%;
            height: auto;
            min-height: 0;
            max-height: 72dvh;
            margin: 8px auto 12px;
        }
        .product-image-zoom-controls { gap: 6px; }
    }
</style>
<script src="{{ URL::asset('dist/js/backend/pages/product-edit.js') }}?v={{ filemtime(public_path('dist/js/backend/pages/product-edit.js')) }}"></script>
