<div class="modal-dialog modal-xl product-edit-dialog">
    <div class="modal-content card">
        <div class="modal-header">
            <h5 class="modal-title">Cập nhật bài viết</h5>
            <span type="button" class="btn btn-sm" data-bs-dismiss="modal" style="background: #f1f2f2;">
                X
            </span>
        </div>
        <div class="card-body">
            <form id="frmAdd" role="form" action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="id" id="id" value="{{!empty($data['id'])?$data['id']:''}}">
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
                        <button id="btn_sync_dictionary" class="btn btn-success btn-sm" style="background: #3f9635;color: #ffffff;" type="button" onclick="syncProductDictionaryWords()">Syn từ mới</button>
                        <button id="btn_fill_hanzi" class="btn btn-primary btn-sm" type="button" style="background: #2e4aff;color: #ffffff;" onclick="fillHanziFromDictionary()">Lấy dữ liệu</button>
                        <div class="hanzi-copy-actions">
                            <select id="hanzi_copy_type" class="form-control form-control-sm" aria-label="Chọn loại chữ để sao chép">
                                <option value="hanzi">Chữ Hán</option>
                                <option value="hanviet">Hán Việt</option>
                            </select>
                            <select id="hanzi_copy_column" class="form-control form-control-sm" aria-label="Chọn cột để sao chép">
                                <option value="1">Cột 1</option><option value="2">Cột 2</option><option value="3">Cột 3</option>
                                <option value="4">Cột 4</option><option value="5">Cột 5</option><option value="6">Cột 6</option>
                            </select>
                            <button id="btn_copy_hanzi_column" class="btn btn-outline-secondary btn-sm" type="button" onclick="copyHanziColumn()">Sao chép</button>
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
                        <button id='btn_create' class="btn btn-primary btn-sm" type="button">Cập nhật</button>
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
    #hanzi_copy_type,
    #hanzi_copy_column,
    #btn_copy_hanzi_column {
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
    }
    #hanzi_copy_type { width: 88px; min-width: 88px; padding: 4px 6px; }
    #hanzi_copy_column { width: 72px; min-width: 72px; padding: 4px 6px; }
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
<script>
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#show_img').attr('src', e.target.result);
                setProductImageZoom(document.getElementById('productImageZoomRange').value);
            };
            $("#show_img").removeAttr('hidden');

            reader.readAsDataURL(input.files[0]);
        }
    }
    function setProductImageZoom(value) {
        var image = document.getElementById('show_img');
        var stage = document.getElementById('productImageViewerStage');
        var range = document.getElementById('productImageZoomRange');
        var zoom = Math.max(100, Math.min(300, Number(value) || 100));
        if (!image || !stage) return;
        range.value = zoom;
        document.getElementById('productImageZoomLabel').textContent = zoom + '%';
        image.style.width = (Math.max(1, stage.clientWidth - 2) * zoom / 100) + 'px';
    }
    window.addEventListener('resize', function() {
        var range = document.getElementById('productImageZoomRange');
        if (range) setProductImageZoom(range.value);
    });
    (function enableImageGestures() {
        var stage = document.getElementById('productImageViewerStage');
        var range = document.getElementById('productImageZoomRange');
        if (!stage || !range) return;
        stage.addEventListener('wheel', function(event) {
            event.preventDefault();
            var step = event.deltaY < 0 ? 10 : -10;
            setProductImageZoom(Number(range.value) + step);
        }, { passive: false });

        var dragging = false;
        var dragStartX = 0;
        var dragStartY = 0;
        var scrollStartLeft = 0;
        var scrollStartTop = 0;
        stage.addEventListener('mousedown', function(event) {
            if (event.button !== 0) return;
            dragging = true;
            dragStartX = event.clientX;
            dragStartY = event.clientY;
            scrollStartLeft = stage.scrollLeft;
            scrollStartTop = stage.scrollTop;
            stage.classList.add('is-dragging');
            event.preventDefault();
        });
        window.addEventListener('mousemove', function(event) {
            if (!dragging) return;
            stage.scrollLeft = scrollStartLeft - (event.clientX - dragStartX);
            stage.scrollTop = scrollStartTop - (event.clientY - dragStartY);
        });
        window.addEventListener('mouseup', function() {
            dragging = false;
            stage.classList.remove('is-dragging');
        });

        var pinchStartDistance = 0;
        var pinchStartZoom = 100;
        function touchDistance(touches) {
            var dx = touches[0].clientX - touches[1].clientX;
            var dy = touches[0].clientY - touches[1].clientY;
            return Math.sqrt(dx * dx + dy * dy);
        }
        stage.addEventListener('touchstart', function(event) {
            if (event.touches.length === 2) {
                pinchStartDistance = touchDistance(event.touches);
                pinchStartZoom = Number(range.value) || 100;
            }
        }, { passive: true });
        stage.addEventListener('touchmove', function(event) {
            if (event.touches.length !== 2 || !pinchStartDistance) return;
            event.preventDefault();
            var scale = touchDistance(event.touches) / pinchStartDistance;
            setProductImageZoom(pinchStartZoom * scale);
        }, { passive: false });
        stage.addEventListener('touchend', function(event) {
            if (event.touches.length < 2) pinchStartDistance = 0;
        }, { passive: true });
        stage.addEventListener('touchcancel', function() { pinchStartDistance = 0; }, { passive: true });
    })();
    CKEDITOR.on('dialogDefinition', function(event) {
        if (event.data.name !== 'table') return;
        var infoTab = event.data.definition.getContents('info');
        if (!infoTab) return;
        var rows = infoTab.get('txtRows');
        var columns = infoTab.get('txtCols');
        if (rows) rows['default'] = 21;
        if (columns) columns['default'] = 12;
    });

    window.syncProductDictionaryWords = function() {
        var editor = CKEDITOR.instances.decision;
        var productId = document.getElementById('id').value;
        if (!editor || !productId) {
            Swal.fire('Không thể đồng bộ', 'Hãy lưu bài viết trước khi đồng bộ từ.', 'warning');
            return;
        }

        var parsed = new DOMParser().parseFromString(editor.getData(), 'text/html');
        var targetTable = Array.prototype.find.call(parsed.querySelectorAll('table'), function(table) {
            var headerCells = table.querySelectorAll('tr:first-child th');
            if (headerCells.length < 12) return false;
            for (var index = 0; index + 1 < headerCells.length; index += 2) {
                var hanziHeading = headerCells[index].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
                var hanVietHeading = headerCells[index + 1].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
                if (hanziHeading === 'chữ hán' && hanVietHeading === 'hán việt') return true;
            }
            return false;
        });
        if (!targetTable) {
            Swal.fire('Không tìm thấy bảng', 'Bảng cần có các cột Chữ Hán và Hán Việt từ mục 1 đến 6.', 'warning');
            return;
        }

        var entries = [];
        var columnPairs = [];
        for (var column = 0; column + 1 < targetTable.rows[0].cells.length; column += 2) {
            var hanziHeading = targetTable.rows[0].cells[column];
            var hanVietHeading = targetTable.rows[0].cells[column + 1];
            if (!hanziHeading || !hanVietHeading) continue;
            var hanziLabel = hanziHeading.textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
            var hanVietLabel = hanVietHeading.textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
            var sectionNumber = parseInt(hanziHeading.textContent, 10);
            if (hanziLabel === 'chữ hán' && hanVietLabel === 'hán việt' && sectionNumber) {
                columnPairs.push({ column: column, section: sectionNumber });
            }
        }
        columnPairs.sort(function(a, b) { return a.section - b.section; });
        Array.prototype.forEach.call(targetTable.querySelectorAll('tbody tr'), function(row) {
            columnPairs.forEach(function(pair) {
                var column = pair.column;
                if (!row.cells[column] || !row.cells[column + 1]) return;
                var hanzi = row.cells[column].textContent.trim().replace(/\s+/g, '');
                var hanViet = row.cells[column + 1].textContent.trim().replace(/\s+/g, ' ');
                if (!hanzi || !hanViet) return;
                entries.push({ name_chu_han: hanzi, name_han_viet: hanViet });
            });
        });

        if (!entries.length) {
            Swal.fire('Chưa có từ để đồng bộ', 'Hãy điền đủ chữ Hán và Hán Việt trong ít nhất một ô cùng hàng.', 'info');
            return;
        }

        var button = document.getElementById('btn_sync_dictionary');
        button.disabled = true;
        fetch('{{ url('/system/product/words/sync') }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.getElementById('_token').value
            },
            body: JSON.stringify({ product_id: productId, entries: entries })
        }).then(function(response) {
            return response.json().then(function(data) {
                if (!response.ok) throw new Error(data.message || 'Không đồng bộ được dữ liệu.');
                return data;
            });
        }).then(function(result) {
            Swal.fire('Đồng bộ hoàn tất', 'Đã thêm ' + result.created + ' chữ Hán mới và cộng lượt xuất hiện cho ' + result.incremented + ' chữ đã có.', 'success');
        }).catch(function(error) {
            Swal.fire('Lỗi đồng bộ', error.message || 'Không kết nối được máy chủ.', 'error');
        }).finally(function() {
            button.disabled = false;
        });
    };

    window.fillHanziFromDictionary = function() {
        var editor = CKEDITOR.instances.decision;
        if (!editor) return;
        var editorDocument = editor.document.$;
        var table = Array.prototype.find.call(editorDocument.querySelectorAll('table'), function(candidate) {
            var headers = candidate.rows.length ? candidate.rows[0].cells : [];
            if (headers.length < 12) return false;
            for (var i = 0; i + 1 < headers.length; i += 2) {
                var hanziHeading = headers[i].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
                var hanVietHeading = headers[i + 1].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
                if (hanziHeading === 'chữ hán' && hanVietHeading === 'hán việt') return true;
            }
            return false;
        });
        if (!table) {
            Swal.fire('Không tìm thấy bảng', 'Bảng cần có các cột Chữ Hán và Hán Việt từ mục 1 đến 6.', 'warning');
            return;
        }

        var pairs = [];
        for (var column = 0; column + 1 < table.rows[0].cells.length; column += 2) {
            var leftHeading = table.rows[0].cells[column].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
            var rightHeading = table.rows[0].cells[column + 1].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
            if (leftHeading === 'chữ hán' && rightHeading === 'hán việt') pairs.push(column);
        }
        var targets = {};
        Array.prototype.forEach.call(table.querySelectorAll('tbody tr'), function(row) {
            pairs.forEach(function(columnIndex) {
                var hanziCell = row.cells[columnIndex];
                var hanVietCell = row.cells[columnIndex + 1];
                if (!hanziCell || !hanVietCell || hanziCell.textContent.replace(/[\s\u00a0\u200b\ufeff]/g, '')) return;
                var keyword = hanVietCell.textContent.trim();
                if (!keyword) return;
                var key = keyword.toLocaleLowerCase();
                if (!targets[key]) targets[key] = { keyword: keyword, cells: [] };
                targets[key].cells.push(hanziCell);
            });
        });

        var keywords = Object.keys(targets);
        if (!keywords.length) {
            Swal.fire('Không có ô cần điền', 'Các ô Chữ Hán đang trống cần có Hán Việt ở ô bên cạnh.', 'info');
            return;
        }
        var button = document.getElementById('btn_fill_hanzi');
        button.disabled = true;
        Promise.all(keywords.map(function(key) {
            var item = targets[key];
            return fetch('{{ url('/system/product/words/lookup') }}?keyword=' + encodeURIComponent(item.keyword), { credentials: 'same-origin' })
                .then(function(response) { return response.ok ? response.json() : []; })
                .then(function(matches) { return { key: key, matches: Array.isArray(matches) ? matches : [] }; });
        })).then(function(results) {
            var filled = 0;
            var ambiguous = 0;
            results.forEach(function(result) {
                if (!result.matches.length) return;
                if (result.matches.length > 1) {
                    ambiguous++;
                    return;
                }
                var hanzi = result.matches[0].name_chu_han;
                targets[result.key].cells.forEach(function(cell) {
                    if (cell.textContent.replace(/[\s\u00a0\u200b\ufeff]/g, '')) return;
                    cell.textContent = hanzi;
                    filled++;
                });
            });
            if (filled) editor.fire('change');
            Swal.fire('Đồng bộ từ khóa hoàn tất', 'Đã điền ' + filled + ' ô có kết quả duy nhất.' + (ambiguous ? ' Bỏ qua ' + ambiguous + ' âm Hán Việt có nhiều chữ Hán để tránh điền nhầm.' : ''), 'success');
        }).catch(function(error) {
            Swal.fire('Lỗi đồng bộ', error.message || 'Không tải được dữ liệu từ điển.', 'error');
        }).finally(function() {
            button.disabled = false;
        });
    };

    window.copyHanziColumn = function() {
        var editor = CKEDITOR.instances.decision;
        var section = Number(document.getElementById('hanzi_copy_column').value);
        var copyType = document.getElementById('hanzi_copy_type').value;
        var headingLabel = copyType === 'hanviet' ? 'Hán việt' : 'Chữ Hán';
        var table = editor && Array.prototype.find.call(editor.document.$.querySelectorAll('table'), function(candidate) {
            return candidate.rows.length && Array.prototype.some.call(candidate.rows[0].cells, function(cell) {
                var heading = cell.textContent.trim();
                return new RegExp('^\\d+\\s*' + headingLabel + '$', 'i').test(heading) && parseInt(heading, 10) === section;
            });
        });
        if (!table) {
            Swal.fire('Không tìm thấy bảng', 'Bảng cần có cột ' + headingLabel + ' tương ứng từ 1 đến 6.', 'warning');
            return;
        }

        var targetColumn = -1;
        Array.prototype.some.call(table.rows[0].cells, function(cell, index) {
            var heading = cell.textContent.trim();
            if (new RegExp('^\\d+\\s*' + headingLabel + '$', 'i').test(heading) && parseInt(heading, 10) === section) {
                targetColumn = index;
                return true;
            }
            return false;
        });
        var lines = [];
        Array.prototype.forEach.call(table.querySelectorAll('tbody tr'), function(row) {
            var cell = row.cells[targetColumn];
            var value = cell ? cell.textContent.trim().replace(/[\u00a0\u200b\ufeff]/g, ' ') : '';
            value = copyType === 'hanzi' ? value.replace(/\s+/g, '') : value.replace(/\s+/g, ' ');
            if (value) lines.push(value);
        });
        if (!lines.length) {
            Swal.fire('Cột đang trống', 'Không có nội dung ' + headingLabel + ' trong cột ' + section + '.', 'info');
            return;
        }

        var copiedText = lines.join('\n');
        var successMessage = 'Đã sao chép ' + lines.length + ' dòng ' + headingLabel + ' ở cột ' + section + '.';
        function fallbackCopy() {
            var input = document.createElement('textarea');
            var modal = document.querySelector('.product-edit-dialog');
            input.value = copiedText;
            input.setAttribute('readonly', '');
            input.setAttribute('aria-hidden', 'true');
            input.style.position = 'fixed';
            input.style.top = '0';
            input.style.left = '0';
            input.style.width = '2px';
            input.style.height = '2px';
            input.style.padding = '0';
            input.style.opacity = '0.01';
            // Keep the temporary selection inside the modal so its focus trap allows copying.
            (modal || document.body).appendChild(input);
            input.focus();
            input.select();
            input.setSelectionRange(0, input.value.length);
            var copied = false;
            try { copied = document.execCommand('copy'); } catch (error) {}
            input.remove();
            return copied;
        }

        // Gọi API đồng bộ ngay trong click để giữ user activation trên desktop/iOS.
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(copiedText).then(function() {
                Swal.fire('Đã sao chép', successMessage, 'success');
            }).catch(function() {
                if (fallbackCopy()) Swal.fire('Đã sao chép', successMessage, 'success');
                else Swal.fire('Không sao chép được', 'Trình duyệt không cho phép truy cập clipboard.', 'error');
            });
            return;
        }
        if (fallbackCopy()) Swal.fire('Đã sao chép', successMessage, 'success');
        else Swal.fire('Không sao chép được', 'Trình duyệt không cho phép truy cập clipboard.', 'error');
    };

    CKEDITOR.replace('decision', {
        filebrowserBrowseUrl: 'filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserUploadUrl: 'filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserImageBrowseUrl: 'filemanager/dialog.php?type=1&editor=ckeditor&fldr=',
        on: {
            instanceReady: function(event) {
                var editor = event.editor;
                var body = editor.document.getBody();
                editor.document.appendStyleText('html { width: 100% !important; overflow-x: hidden !important; } body { box-sizing: border-box; width: 100% !important; min-width: 0 !important; margin: 0 !important; padding: 0 !important; overflow-x: auto !important; -webkit-overflow-scrolling: touch; touch-action: pan-x pan-y; overscroll-behavior-x: contain; } table { margin: 0 !important; border-collapse: collapse; } table td, table th { border: 1px solid #555 !important; } table th { white-space: nowrap; text-align: center; } @media screen and (max-width: 767px) { body { font-size: 16px !important; -webkit-text-size-adjust: 100%; } table { width: 518px !important; min-width: 518px !important; max-width: none !important; table-layout: fixed !important; } table td, table th { min-width: 37px; } table td { padding-top: 0 !important; padding-bottom: 0 !important; } table td p { margin-top: 0 !important; margin-bottom: 0 !important; } }');

                // Gợi ý chữ Hán toàn hệ thống theo âm Hán Việt của ô kế bên.
                var wordSuggestions = [];
                var globalSuggestionCache = {};
                if (window.__hanvietSuggestionState && window.__hanvietSuggestionState.box) {
                    window.__hanvietSuggestionState.box.remove();
                }
                var suggestionBox = document.createElement('div');
                suggestionBox.className = 'hanviet-word-suggestions';
                suggestionBox.style.cssText = 'display:none;position:fixed;z-index:20000;max-height:240px;min-width:180px;max-width:320px;overflow:auto;background:#fff;border:1px solid #cbd5e1;border-radius:8px;box-shadow:0 8px 24px rgba(15,23,42,.18);padding:4px;font:14px Arial,sans-serif';
                document.body.appendChild(suggestionBox);
                var suggestionState = { editor: editor, box: suggestionBox, requestId: 0 };
                window.__hanvietSuggestionState = suggestionState;
                function hideWordSuggestions() {
                    if (window.__hanvietSuggestionState !== suggestionState) return;
                    suggestionBox.style.display = 'none';
                    suggestionBox.innerHTML = '';
                }
                var editorModal = editor.container && editor.container.$.closest('.modal');
                if (editorModal) {
                    var viewportMeta = document.querySelector('meta[name="viewport"]');
                    var originalViewport = viewportMeta && viewportMeta.getAttribute('content');
                    function lockModalViewport() {
                        if (viewportMeta) viewportMeta.setAttribute('content', 'width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no');
                    }
                    function restoreModalViewport() {
                        if (viewportMeta && originalViewport) viewportMeta.setAttribute('content', originalViewport);
                    }
                    editorModal.addEventListener('show.bs.modal', lockModalViewport);
                    editorModal.addEventListener('shown.bs.modal', lockModalViewport);
                    if (editorModal.classList.contains('show')) lockModalViewport();
                    editorModal.addEventListener('hidden.bs.modal', function() {
                        restoreModalViewport();
                        suggestionState.requestId++;
                        hideWordSuggestions();
                    });
                }
                function showWordSuggestions(cell, columnIndex, searchText, searchField, globalMatches) {
                    var query = (searchText === undefined ? cell.textContent : searchText || '').trim();
                    var field = searchField || (columnIndex % 2 === 0 ? 'name_chu_han' : 'name_han_viet');
                    if (!query) return hideWordSuggestions();
                    var normalizedQuery = query.toLocaleLowerCase();
                    var matches = globalMatches || wordSuggestions.filter(function(item) {
                        return (item[field] || '').toLocaleLowerCase().indexOf(normalizedQuery) !== -1;
                    });

                    // Khi rê lên ô chữ Hán, tìm thêm các cặp Hán Việt ↔ chữ Hán
                    // đang có trong bảng hiện tại, kể cả khi chúng chưa lưu thành danh sách từ.
                    if (searchField === 'name_han_viet') {
                        var table = cell.closest('table');
                        if (table) {
                            Array.prototype.forEach.call(table.rows, function(row) {
                                if (row.parentElement.tagName.toLowerCase() !== 'tbody') return;
                                for (var pairIndex = 0; pairIndex + 1 < row.cells.length; pairIndex += 2) {
                                    var hanziCell = row.cells[pairIndex];
                                    var hanVietCell = row.cells[pairIndex + 1];
                                    if (hanVietCell.textContent.trim().toLocaleLowerCase() !== normalizedQuery) continue;
                                    matches.push({
                                        name_chu_han: hanziCell.textContent.trim(),
                                        name_han_viet: hanVietCell.textContent.trim(),
                                        name_quan_hoa: ''
                                    });
                                }
                            });
                        }
                        matches = matches.filter(function(item) {
                            return (item.name_han_viet || '').trim().toLocaleLowerCase() === normalizedQuery;
                        });
                    }
                    var unique = {};
                    matches = matches.filter(function(item) {
                        var key = (item.name_chu_han || '').replace(/\s+/g, '');
                        if (!key || unique[key]) return false;
                        unique[key] = true;
                        return true;
                    }).slice(0, 10);
                    if (!matches.length) return hideWordSuggestions();

                    var frameRect = editor.window.$.frameElement.getBoundingClientRect();
                    var cellRect = cell.getBoundingClientRect();
                    suggestionBox.style.left = Math.max(8, frameRect.left + cellRect.left) + 'px';
                    suggestionBox.style.top = Math.min(window.innerHeight - 250, frameRect.top + cellRect.bottom) + 'px';
                    // Sự kiện mouseover nổi bọt từ các phần tử con trong ô;
                    // thay danh sách cũ thay vì nối thêm một bản sao mỗi lần.
                    suggestionBox.innerHTML = '';
                    suggestionBox.style.display = 'block';
                    matches.forEach(function(item) {
                        var option = document.createElement('button');
                        option.type = 'button';
                        option.style.cssText = 'display:block;width:100%;padding:9px 12px;border:0;border-radius:5px;background:#fff;text-align:left;cursor:pointer;color:#172033;font-size:28px;line-height:1.25';
                        var hanziOnly = searchField === 'name_han_viet';
                        option.textContent = hanziOnly ? (item.name_chu_han || '') : [item.name_chu_han, item.name_han_viet, item.name_quan_hoa].filter(Boolean).join(' · ');
                        option.addEventListener('mouseenter', function() { option.style.background = '#f1f5f9'; });
                        option.addEventListener('mouseleave', function() { option.style.background = '#fff'; });
                        function selectSuggestion(clickEvent) {
                            if (clickEvent) clickEvent.preventDefault();
                            if (hanziOnly) {
                                cell.textContent = item.name_chu_han || '';
                                hideWordSuggestions();
                                editor.fire('change');
                                return;
                            }
                            var row = cell.parentElement;
                            var cells = row.cells;
                            if (cells[columnIndex % 2 === 0 ? columnIndex : columnIndex - 1]) cells[columnIndex % 2 === 0 ? columnIndex : columnIndex - 1].textContent = item.name_chu_han || '';
                            if (cells[columnIndex % 2 === 0 ? columnIndex + 1 : columnIndex]) cells[columnIndex % 2 === 0 ? columnIndex + 1 : columnIndex].textContent = item.name_han_viet || '';
                            hideWordSuggestions();
                            editor.fire('change');
                        }
                        // Mobile Safari/Chrome do not reliably dispatch mousedown for taps.
                        option.addEventListener('mousedown', selectSuggestion);
                        option.addEventListener('touchend', selectSuggestion, { passive: false });
                        suggestionBox.appendChild(option);
                    });
                }
                function requestSuggestionsForCell(target) {
                    if (window.__hanvietSuggestionState !== suggestionState) return;
                    var cell = target && target.closest ? target.closest('td') : null;
                    if (!cell || cell.cellIndex % 2 !== 0 || !cell.parentElement || !cell.parentElement.parentElement || cell.parentElement.parentElement.tagName.toLowerCase() !== 'tbody') return hideWordSuggestions();
                    var hanVietCell = cell.parentElement.cells[cell.cellIndex + 1];
                    if (!hanVietCell) return hideWordSuggestions();
                    var keyword = hanVietCell.textContent.trim();
                    if (!keyword) return hideWordSuggestions();
                    var requestId = ++suggestionState.requestId;
                    var cacheKey = keyword.toLocaleLowerCase();
                    function displayGlobalMatches(items) {
                        if (window.__hanvietSuggestionState !== suggestionState || requestId !== suggestionState.requestId || !cell.isConnected) return;
                        showWordSuggestions(cell, cell.cellIndex, keyword, 'name_han_viet', items);
                    }
                    if (Object.prototype.hasOwnProperty.call(globalSuggestionCache, cacheKey)) {
                        displayGlobalMatches(globalSuggestionCache[cacheKey]);
                    } else {
                        fetch('{{ url('/system/product/words/suggestions') }}?keyword=' + encodeURIComponent(keyword), { credentials: 'same-origin' })
                            .then(function(response) { return response.ok ? response.json() : []; })
                            .then(function(items) {
                                globalSuggestionCache[cacheKey] = Array.isArray(items) ? items : [];
                                displayGlobalMatches(globalSuggestionCache[cacheKey]);
                            })
                            .catch(function() { globalSuggestionCache[cacheKey] = []; displayGlobalMatches([]); });
                    }
                }
                editor.document.on('mouseover', function(mouseEvent) {
                    var target = mouseEvent.data && mouseEvent.data.$.target;
                    requestSuggestionsForCell(target);
                });
                // Touch devices may not produce mouseover. Open suggestions on tap,
                // and keep them open until a choice is made or another area is tapped.
                editor.document.on('click', function(clickEvent) {
                    var target = clickEvent.data && clickEvent.data.$.target;
                    var cell = target && target.closest ? target.closest('td') : null;
                    if (cell && cell.cellIndex % 2 === 0) requestSuggestionsForCell(target);
                    else hideWordSuggestions();
                });
                editor.on('destroy', function() {
                    suggestionBox.remove();
                    if (window.__hanvietSuggestionState === suggestionState) window.__hanvietSuggestionState = null;
                });
                function sizeTranslationTableForViewport() {
                    var editableBody = editor.document.getBody();
                    var tables = editableBody.find('table');
                    var isMobile = window.matchMedia('(max-width: 767px)').matches;
                    var originalCellHeights = sizeTranslationTableForViewport.originalCellHeights ||
                        (sizeTranslationTableForViewport.originalCellHeights = new WeakMap());
                    editableBody.setStyle('margin', '0');
                    editableBody.setStyle('padding', '0');
                    for (var tableIndex = 0; tableIndex < tables.count(); tableIndex++) {
                        var translationTable = tables.getItem(tableIndex);
                        translationTable.setStyle('table-layout', 'fixed');
                        translationTable.setStyle('border-collapse', 'collapse');
                        translationTable.setStyle('border', '1px solid #555');
                        translationTable.setStyle('margin', '0');
                        translationTable.setStyle('width', isMobile ? '518px' : '100%');
                        translationTable.setStyle('min-width', isMobile ? '518px' : '0');
                        if (translationTable.$.rows.length && translationTable.$.rows[0].cells.length === 12) {
                            for (var headingIndex = 0; headingIndex < 12; headingIndex++) {
                                var headingCell = translationTable.$.rows[0].cells[headingIndex];
                                var headingText = headingCell.textContent.trim().replace(/^\d+\s+/, '').replace('Quan hỏa', 'Hán việt');
                                if (headingCell.tagName.toLowerCase() === 'th' && (headingText === 'Chữ Hán' || headingText === 'Hán việt')) {
                                    headingCell.textContent = (6 - Math.floor(headingIndex / 2)) + ' ' + headingText;
                                }
                            }
                        }
                        for (var rowIndex = 0; rowIndex < translationTable.$.rows.length; rowIndex++) {
                            var cells = translationTable.$.rows[rowIndex].cells;
                            for (var cellIndex = 0; cellIndex < cells.length; cellIndex++) {
                                if (cells[cellIndex].tagName.toLowerCase() === 'td') {
                                    if (!originalCellHeights.has(cells[cellIndex])) {
                                        originalCellHeights.set(cells[cellIndex], {
                                            inline: cells[cellIndex].style.height,
                                            computed: parseFloat(window.getComputedStyle(cells[cellIndex]).height) || 54
                                        });
                                    }
                                    var originalHeight = originalCellHeights.get(cells[cellIndex]);
                                    cells[cellIndex].style.height = isMobile
                                        ? Math.max(1, originalHeight.computed / 2) + 'px'
                                        : originalHeight.inline;
                                }
                                var mobileCellWidth = cellIndex % 2 === 0 ? 37 : 49.3;
                                cells[cellIndex].style.width = isMobile ? mobileCellWidth + 'px' : (100 / 12) + '%';
                                cells[cellIndex].style.minWidth = isMobile ? mobileCellWidth + 'px' : '0';
                                if (cells[cellIndex].tagName.toLowerCase() === 'th') {
                                    cells[cellIndex].style.whiteSpace = isMobile ? 'nowrap' : 'normal';
                                    cells[cellIndex].style.fontSize = isMobile ? '6px' : '12px';
                                    cells[cellIndex].style.lineHeight = isMobile ? '1' : '1.15';
                                    cells[cellIndex].style.padding = isMobile ? '2px 1px' : '5px 2px';
                                    cells[cellIndex].style.overflowWrap = 'anywhere';
                                } else {
                                    if (cellIndex % 2 === 0) {
                                        cells[cellIndex].style.fontSize = isMobile ? '20px' : '30px';
                                        cells[cellIndex].style.backgroundColor = '#fff268';
                                        cells[cellIndex].style.textAlign = 'center';
                                    } else {
                                        if (isMobile) {
                                            cells[cellIndex].style.fontSize = '11px';
                                            cells[cellIndex].style.fontWeight = '600';
                                        }
                                    }
                                }
                            }
                        }
                    }
                    editableBody.setStyle('width', '100%');
                    editableBody.setStyle('min-width', '0');
                    editableBody.setStyle('overflow-x', 'auto');
                    editableBody.setStyle('-webkit-overflow-scrolling', 'touch');
                    editableBody.setStyle('touch-action', 'pan-x pan-y');
                }
                // iOS Safari can leave CKEditor's iframe white for a few seconds
                // after returning from another app. Nudge WebKit to repaint the
                // existing editor layer without reloading or resetting its content.
                function repaintEditorAfterResume() {
                    if (document.visibilityState === 'hidden' || !editor.document) return;
                    window.requestAnimationFrame(function() {
                        if (!editor.document || !editor.window || !editor.window.$) return;
                        var frame = editor.window.$.frameElement;
                        if (!frame || !frame.isConnected) return;
                        var previousTransform = frame.style.webkitTransform;
                        frame.style.webkitTransform = 'translateZ(0)';
                        void frame.offsetHeight;
                        window.requestAnimationFrame(function() {
                            if (frame.isConnected) frame.style.webkitTransform = previousTransform;
                        });
                    });
                }
                document.addEventListener('visibilitychange', repaintEditorAfterResume);
                window.addEventListener('pageshow', repaintEditorAfterResume);
                editor.on('dataReady', sizeTranslationTableForViewport);
                window.addEventListener('resize', sizeTranslationTableForViewport);
                editor.on('destroy', function() {
                    window.removeEventListener('resize', sizeTranslationTableForViewport);
                    document.removeEventListener('visibilitychange', repaintEditorAfterResume);
                    window.removeEventListener('pageshow', repaintEditorAfterResume);
                });
                if (!body.getText().trim() && !body.findOne('table')) {
                    var table = '<table border="1" cellpadding="4" cellspacing="0" style="border-collapse:collapse;width:100%;table-layout:fixed;border:1px solid #555">';
                    table += '<thead><tr>';
                    for (var headingColumn = 0; headingColumn < 12; headingColumn++) {
                        var headingNumber = 6 - Math.floor(headingColumn / 2);
                        var heading = headingNumber + ' ' + (headingColumn % 2 === 0 ? 'Chữ Hán' : 'Hán việt');
                        table += '<th scope="col" style="width:8.33%;height:40px;border:1px solid #555;text-align:center;font-weight:bold">' + heading + '</th>';
                    }
                    table += '</tr></thead><tbody>';
                    for (var row = 0; row < 20; row++) {
                        table += '<tr>';
                        for (var column = 0; column < 12; column++) {
                            var hanStyle = column % 2 === 0 ? ';font-size:30px;background-color:#fff268;text-align:center' : '';
                            table += '<td style="width:8.33%;height:54px;border:1px solid #555' + hanStyle + '"><p>&nbsp;</p></td>';
                        }
                        table += '</tr>';
                    }
                    table += '</table><p>&nbsp;</p>';
                    editor.setData(table, sizeTranslationTableForViewport);
                }
                window.setTimeout(sizeTranslationTableForViewport, 0);
            }
        },
    });
</script>
