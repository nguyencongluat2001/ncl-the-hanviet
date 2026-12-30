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
    if (window.__productImageZoomResizeHandler) {
        window.removeEventListener('resize', window.__productImageZoomResizeHandler);
    }
    window.__productImageZoomResizeHandler = function() {
        var range = document.getElementById('productImageZoomRange');
        if (range) setProductImageZoom(range.value);
    };
    window.addEventListener('resize', window.__productImageZoomResizeHandler);
    (function enableImageGestures() {
        var stage = document.getElementById('productImageViewerStage');
        var range = document.getElementById('productImageZoomRange');
        if (!stage || !range) return;
        if (window.__productImageGestureCleanup) window.__productImageGestureCleanup();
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
        function moveImage(event) {
            if (!dragging) return;
            stage.scrollLeft = scrollStartLeft - (event.clientX - dragStartX);
            stage.scrollTop = scrollStartTop - (event.clientY - dragStartY);
        }
        function stopImageDrag() {
            dragging = false;
            stage.classList.remove('is-dragging');
        }
        window.addEventListener('mousemove', moveImage);
        window.addEventListener('mouseup', stopImageDrag);
        window.__productImageGestureCleanup = function() {
            window.removeEventListener('mousemove', moveImage);
            window.removeEventListener('mouseup', stopImageDrag);
            window.__productImageGestureCleanup = null;
        };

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
    if (!CKEDITOR.__productTableDialogDefaultsBound) {
        CKEDITOR.__productTableDialogDefaultsBound = true;
        CKEDITOR.on('dialogDefinition', function(event) {
            if (event.data.name !== 'table') return;
            var infoTab = event.data.definition.getContents('info');
            if (!infoTab) return;
            var rows = infoTab.get('txtRows');
            var columns = infoTab.get('txtCols');
            if (rows) rows['default'] = 21;
            if (columns) columns['default'] = 12;
        });
    }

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
        fetch(document.getElementById('frmAdd').dataset.wordSyncUrl, {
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
            return fetch(document.getElementById('frmAdd').dataset.wordLookupUrl + '?keyword=' + encodeURIComponent(item.keyword), { credentials: 'same-origin' })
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

    window.saveProductQuanHoaTable = function() {
        var form = document.getElementById('frmAdd');
        var editor = CKEDITOR.instances.decision;
        if (!form || !editor) return;
        var doc = new DOMParser().parseFromString(editor.getData(), 'text/html');
        var table = Array.prototype.find.call(doc.querySelectorAll('table'), function(candidate) {
            if (!candidate.rows.length) return false;
            for (var i = 0; i + 1 < candidate.rows[0].cells.length; i += 2) {
                var left = candidate.rows[0].cells[i].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
                var right = candidate.rows[0].cells[i + 1].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
                if (left === 'chữ hán' && right === 'quan hỏa') return true;
            }
            return false;
        });
        if (!table) {
            Swal.fire('Không tìm thấy bảng', 'Bảng cần có các cột Chữ Hán và Quan Hỏa.', 'warning');
            return;
        }
        var pairs = [];
        for (var column = 0; column + 1 < table.rows[0].cells.length; column += 2) {
            var left = table.rows[0].cells[column].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
            var right = table.rows[0].cells[column + 1].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
            if (left === 'chữ hán' && right === 'quan hỏa') pairs.push(column);
        }
        var entries = [];
        Array.prototype.forEach.call(table.querySelectorAll('tbody tr'), function(row) {
            pairs.forEach(function(column) {
                if (!row.cells[column] || !row.cells[column + 1]) return;
                var hanzi = row.cells[column].textContent.trim().replace(/\s+/g, '');
                if (!hanzi) return;
                entries.push({ name_chu_han: hanzi, name_quan_hoa: row.cells[column + 1].textContent.trim().replace(/\s+/g, ' ') });
            });
        });
        if (!entries.length) {
            Swal.fire('Không có chữ Hán', 'Bảng hiện chưa có chữ Hán để lưu Quan Hỏa.', 'info');
            return;
        }
        var button = document.getElementById('btn_create');
        button.disabled = true;
        fetch(form.dataset.quanHoaSaveUrl, {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.getElementById('_token').value },
            body: JSON.stringify({ product_id: document.getElementById('id').value, entries: entries })
        }).then(function(response) {
            return response.json().then(function(data) { if (!response.ok) throw new Error(data.message || 'Không lưu được Quan Hỏa.'); return data; });
        }).then(function(result) {
            Swal.fire('Đã lưu Quan Hỏa', 'Đã cập nhật ' + result.updated + ' chữ và thêm ' + result.created + ' chữ mới.', 'success');
        }).catch(function(error) {
            Swal.fire('Lỗi lưu Quan Hỏa', error.message || 'Không kết nối được máy chủ.', 'error');
        }).finally(function() { button.disabled = false; });
    };

    window.exportProductWordDocument = function() {
        var editor = CKEDITOR.instances.decision;
        var sourceHtml = editor && editor.getData();
        if (!sourceHtml) {
            Swal.fire('Không có nội dung', 'Chưa có bảng để xuất Word.', 'info');
            return;
        }
        var parsed = new DOMParser().parseFromString(sourceHtml, 'text/html');
        var table = Array.prototype.find.call(parsed.querySelectorAll('table'), function(candidate) {
            return candidate.rows.length && candidate.rows[0].cells.length === 12;
        });
        if (!table) {
            Swal.fire('Không tìm thấy bảng', 'Bảng cần có đủ 12 cột chữ Hán và Hán Việt.', 'warning');
            return;
        }
        var copyType = document.getElementById('hanzi_copy_type').value;
        var selectedIndexes = [];
        for (var sourceColumn = 0; sourceColumn < 12; sourceColumn++) {
            var isHanziColumn = sourceColumn % 2 === 0;
            var selectedType = copyType === 'both' || (copyType === 'hanzi' && isHanziColumn) || (copyType === 'hanviet' && !isHanziColumn);
            if (selectedType) selectedIndexes.push(sourceColumn);
        }
        if (!selectedIndexes.length) {
            Swal.fire('Không có cột để xuất', 'Không tìm thấy cột phù hợp với lựa chọn hiện tại.', 'warning');
            return;
        }
        var columnWidth = (100 / selectedIndexes.length).toFixed(3) + '%';
        var hanziOnlyExport = copyType === 'hanzi';
        Array.prototype.forEach.call(table.rows, function(row) {
            Array.prototype.forEach.call(Array.prototype.slice.call(row.cells), function(cell, index) {
                if (selectedIndexes.indexOf(index) === -1) {
                    cell.remove();
                    return;
                }
                var hanziCell = index % 2 === 0;
                var cellWidth = copyType === 'both' ? (hanziCell ? '5%' : '11.667%') : columnWidth;
                cell.removeAttribute('border');
                var cellFontSize = hanziCell ? '22pt' : '11pt';
                cell.setAttribute('style', 'width:' + cellWidth + ';height:10mm;padding:0;border:none;mso-border-alt:none;mso-border-top-alt:none;mso-border-right-alt:none;mso-border-bottom-alt:none;mso-border-left-alt:none;vertical-align:middle;text-align:' + (hanziCell ? 'center' : 'left') + ';white-space:nowrap;font-family:' + (hanziCell ? "'AR PL UKai TW', serif" : 'Arial, sans-serif') + ';font-size:' + cellFontSize + ';line-height:1;mso-height-rule:exactly;');
            });
        });
        Array.prototype.forEach.call(table.querySelectorAll('thead'), function(header) { header.remove(); });
        Array.prototype.forEach.call(table.rows, function(row) {
            if (row.cells.length && row.cells[0].tagName.toLowerCase() === 'th') row.remove();
        });
        Array.prototype.forEach.call(table.querySelectorAll('tbody tr'), function(row) {
            var isEmpty = Array.prototype.every.call(row.cells, function(cell) {
                return !cell.textContent.replace(/[\s\u00a0\u200b\ufeff]/g, '');
            });
            if (isEmpty) row.remove();
        });
        var rows = table.querySelectorAll('tbody tr');
        var rowHeight = Math.min(10, 278 / Math.max(1, rows.length));
        table.removeAttribute('border');
        Array.prototype.forEach.call(table.querySelectorAll('colgroup'), function(colgroup) { colgroup.remove(); });
        table.setAttribute('border', '0');
        table.setAttribute('frame', 'void');
        table.setAttribute('rules', 'none');
        table.setAttribute('width', '756');
        table.setAttribute('cellspacing', '0');
        table.setAttribute('cellpadding', '0');
        table.setAttribute('style', 'width:20cm;height:278mm;border:none;border-collapse:collapse;table-layout:fixed;mso-table-layout-alt:fixed;mso-width-alt:11339;mso-border-alt:none;');
        Array.prototype.forEach.call(rows, function(row) {
            row.setAttribute('style', 'height:' + rowHeight + 'mm;mso-height-rule:exactly;');
            Array.prototype.forEach.call(row.cells, function(cell, index) {
                var cellWidthPixels = copyType === 'both' ? Math.round(756 * (index % 2 === 0 ? 0.05 : 0.11667)) : Math.round(756 / selectedIndexes.length);
                cell.setAttribute('width', String(cellWidthPixels));
                cell.style.height = rowHeight + 'mm';
            });
        });
        var productName = (document.getElementById('name') && document.getElementById('name').value || 'bang-chu-han').trim();
        var safeName = productName.replace(/[\\/:*?"<>|]+/g, '-').replace(/\s+/g, '-');
        var wordHtml = '<!DOCTYPE html><html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40"><head><meta charset="utf-8"><style>@page Section1{size:21cm 29.7cm;margin:0.5cm;mso-page-orientation:portrait}div.Section1{page:Section1}table{width:100%;border-collapse:collapse}tr{page-break-inside:avoid}</style></head><body><div class="Section1">' + table.outerHTML + '</div></body></html>';
        var file = new Blob(['\ufeff', wordHtml], { type: 'application/msword;charset=utf-8' });
        var downloadUrl = URL.createObjectURL(file);
        var downloadLink = document.createElement('a');
        downloadLink.href = downloadUrl;
        downloadLink.download = safeName + '.doc';
        document.body.appendChild(downloadLink);
        downloadLink.click();
        downloadLink.remove();
        window.setTimeout(function() { URL.revokeObjectURL(downloadUrl); }, 1000);
    };

    window.copyHanziColumn = function() {
        var editor = CKEDITOR.instances.decision;
        var selectedColumn = document.getElementById('hanzi_copy_column').value;
        var section = Number(selectedColumn);
        var copyAllHanzi = selectedColumn === 'all_hanzi';
        var copyAllWithHanviet = selectedColumn === 'all';
        var copyAllColumns = copyAllHanzi || copyAllWithHanviet;
        var copyType = document.getElementById('hanzi_copy_type').value;
        var copyBoth = copyType === 'both';
        var headingLabels = copyBoth ? ['Chữ Hán', 'Hán việt'] : [copyType === 'hanviet' ? 'Hán việt' : 'Chữ Hán'];
        var headingLabel = headingLabels.join(' và ');
        var headingPattern = new RegExp('^\\d+\\s*(' + headingLabels.join('|') + ')$', 'i');
        var table = editor && Array.prototype.find.call(editor.document.$.querySelectorAll('table'), function(candidate) {
            return candidate.rows.length && Array.prototype.some.call(candidate.rows[0].cells, function(cell) {
                var heading = cell.textContent.trim();
                return headingPattern.test(heading)
                    && (copyAllColumns || parseInt(heading, 10) === section);
            });
        });
        if (!table) {
            Swal.fire('Không tìm thấy bảng', 'Bảng cần có cột ' + headingLabel + ' tương ứng từ 1 đến 6.', 'warning');
            return;
        }

        var targetColumns = [];
        Array.prototype.some.call(table.rows[0].cells, function(cell, index) {
            var heading = cell.textContent.trim();
            if (headingPattern.test(heading) && (copyAllColumns || parseInt(heading, 10) === section)) targetColumns.push(index);
            return false;
        });
        var lines = [];
        if (copyAllColumns) {
            Array.prototype.forEach.call(copyAllWithHanviet ? table.querySelectorAll('tbody tr') : table.rows, function(row) {
                var cells = [];
                targetColumns.forEach(function(targetColumn) {
                    var cell = row.cells[targetColumn];
                    cells.push(cell ? cell.textContent.trim().replace(/[\u00a0\u200b\ufeff]/g, ' ') : '');
                });
                lines.push(cells.join('\t'));
            });
        } else if (copyType === 'both') {
            Array.prototype.forEach.call(table.querySelectorAll('tbody tr'), function(row) {
                var values = targetColumns.map(function(targetColumn) {
                    var cell = row.cells[targetColumn];
                    return cell ? cell.textContent.trim().replace(/[\u00a0\u200b\ufeff]/g, ' ').replace(/\s+/g, ' ') : '';
                });
                if (values.some(function(value) { return value !== ''; })) lines.push(values.join('\t'));
            });
        } else {
            Array.prototype.forEach.call(table.querySelectorAll('tbody tr'), function(row) {
                targetColumns.forEach(function(targetColumn) {
                    var cell = row.cells[targetColumn];
                    var value = cell ? cell.textContent.trim().replace(/[\u00a0\u200b\ufeff]/g, ' ') : '';
                    value = copyType === 'hanzi' ? value.replace(/\s+/g, '') : value.replace(/\s+/g, ' ');
                    if (value) lines.push(value);
                });
            });
        }
        if (!lines.length) {
            Swal.fire('Cột đang trống', copyAllColumns ? 'Bảng không có nội dung để sao chép.' : 'Không có nội dung ' + headingLabel + ' trong cột ' + section + '.', 'info');
            return;
        }

        var copiedText = lines.map(function(line) {
            if (!copyBoth) return line;
            var values = line.split('\t');
            var pairs = [];
            for (var pairIndex = 0; pairIndex < values.length; pairIndex += 2) {
                pairs.push((values[pairIndex] || '') + '  ' + (values[pairIndex + 1] || ''));
            }
            return pairs.join('    ');
        }).join('\n');
        var copiedHtml = copyBoth ? '<div>' + lines.map(function(line) {
            var values = line.split('\t');
            var pairs = [];
            for (var pairIndex = 0; pairIndex < values.length; pairIndex += 2) {
                var hanzi = (values[pairIndex] || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                var hanviet = (values[pairIndex + 1] || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                pairs.push('<span style="font-size:16px;vertical-align:baseline">' + hanzi + '</span>&nbsp;&nbsp;<span style="font-size:11px;vertical-align:baseline">' + hanviet + '</span>&nbsp;&nbsp;&nbsp;&nbsp;');
            }
            return '<p style="margin:0 0 8px 0;line-height:1.8">' + pairs.join('') + '</p>';
        }).join('') + '</div>' : '';
        var successMessage = copyAllColumns
            ? (copyType === 'both'
                ? 'Đã sao chép tất cả cột Chữ Hán và Hán Việt, giữ nguyên hàng và ô trống.'
                : 'Đã sao chép tất cả cột ' + headingLabel + ', giữ nguyên hàng và ô trống.')
            : 'Đã sao chép ' + lines.length + ' dòng ' + headingLabel + ' ở cột ' + section + '.';
        function fallbackCopy() {
            var input = document.createElement(copyBoth ? 'div' : 'textarea');
            var modal = document.querySelector('.product-edit-dialog');
            if (copyBoth) {
                input.contentEditable = 'true';
                input.innerHTML = copiedHtml;
            } else {
                input.value = copiedText;
                input.setAttribute('readonly', '');
            }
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
            if (copyBoth) {
                var range = document.createRange();
                range.selectNodeContents(input);
                var selection = window.getSelection();
                selection.removeAllRanges();
                selection.addRange(range);
            } else {
                input.select();
                input.setSelectionRange(0, input.value.length);
            }
            var copied = false;
            try { copied = document.execCommand('copy'); } catch (error) {}
            input.remove();
            return copied;
        }

        // Gọi API đồng bộ ngay trong click để giữ user activation trên desktop/iOS.
        if (copyBoth && navigator.clipboard && navigator.clipboard.write && window.ClipboardItem && window.isSecureContext) {
            var clipboardPayload = new ClipboardItem({
                'text/plain': new Blob([copiedText], { type: 'text/plain' }),
                'text/html': new Blob([copiedHtml], { type: 'text/html' })
            });
            navigator.clipboard.write([clipboardPayload]).then(function() {
                Swal.fire('Đã sao chép', successMessage, 'success');
            }).catch(function() {
                if (fallbackCopy()) Swal.fire('Đã sao chép', successMessage, 'success');
                else Swal.fire('Không sao chép được', 'Trình duyệt không cho phép truy cập clipboard.', 'error');
            });
            return;
        }
        if (!copyBoth && navigator.clipboard && window.isSecureContext) {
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

    window.fillQuanHoaFromDictionary = function() {
        var form = document.getElementById('frmAdd');
        var editor = CKEDITOR.instances.decision;
        if (!form || !editor) return;
        var tables = editor.document.$.querySelectorAll('table');
        var targets = {};
        Array.prototype.forEach.call(tables, function(table) {
            if (!table.rows.length) return;
            var pairs = [];
            for (var column = 0; column + 1 < table.rows[0].cells.length; column += 2) {
                var left = table.rows[0].cells[column].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
                var right = table.rows[0].cells[column + 1].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
                if (left === 'chữ hán' && right === 'quan hỏa') pairs.push(column);
            }
            if (!pairs.length) return;
            Array.prototype.forEach.call(table.querySelectorAll('tbody tr'), function(row) {
                pairs.forEach(function(column) {
                    var hanziCell = row.cells[column];
                    var quanHoaCell = row.cells[column + 1];
                    if (!hanziCell || !quanHoaCell || quanHoaCell.textContent.replace(/[\s\u00a0\u200b\ufeff]/g, '')) return;
                    var hanzi = hanziCell.textContent.trim().replace(/\s+/g, '');
                    if (!hanzi) return;
                    var key = hanzi.toLocaleLowerCase();
                    if (!targets[key]) targets[key] = { hanzi: hanzi, cells: [] };
                    targets[key].cells.push(quanHoaCell);
                });
            });
        });
        var keys = Object.keys(targets);
        if (!keys.length) {
            Swal.fire('Không có ô cần điền', 'Các ô Quan Hỏa đang trống cần có Chữ Hán ở ô bên cạnh.', 'info');
            return;
        }
        var button = document.getElementById('btn_fill_quan_hoa');
        button.disabled = true;
        Promise.all(keys.map(function(key) {
            var item = targets[key];
            return fetch(form.dataset.quanHoaSuggestionsUrl + '?hanzi=' + encodeURIComponent(item.hanzi), { credentials: 'same-origin' })
                .then(function(response) { return response.ok ? response.json() : []; })
                .then(function(matches) { return { key: key, matches: Array.isArray(matches) ? matches : [] }; });
        })).then(function(results) {
            var filled = 0;
            var ambiguous = 0;
            results.forEach(function(result) {
                if (result.matches.length > 1) { ambiguous++; return; }
                if (!result.matches.length) return;
                targets[result.key].cells.forEach(function(cell) {
                    if (cell.textContent.replace(/[\s\u00a0\u200b\ufeff]/g, '')) return;
                    cell.textContent = result.matches[0].name_quan_hoa || '';
                    if (cell.textContent) filled++;
                });
            });
            if (filled) editor.fire('change');
            Swal.fire('Lấy dữ liệu Quan Hỏa hoàn tất', 'Đã điền ' + filled + ' ô.' + (ambiguous ? ' Bỏ qua ' + ambiguous + ' chữ có nhiều Quan Hỏa để tránh điền nhầm.' : ''), 'success');
        }).catch(function(error) {
            Swal.fire('Lỗi lấy dữ liệu', error.message || 'Không tải được dữ liệu Quan Hỏa.', 'error');
        }).finally(function() { button.disabled = false; });
    };

    if (CKEDITOR.instances.decision) CKEDITOR.instances.decision.destroy(true);
    CKEDITOR.replace('decision', {
        filebrowserBrowseUrl: 'filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserUploadUrl: 'filemanager/dialog.php?type=2&editor=ckeditor&fldr=',
        filebrowserImageBrowseUrl: 'filemanager/dialog.php?type=1&editor=ckeditor&fldr=',
        on: {
            instanceReady: function(event) {
                var editor = event.editor;
                var body = editor.document.getBody();
                if (document.getElementById('frmAdd').dataset.readingMode === 'quan_hoa') {
                    var mapNode = document.getElementById('quanHoaValueMap');
                    var valueMap = {};
                    try { valueMap = JSON.parse(mapNode ? mapNode.value : '{}') || {}; } catch (error) { valueMap = {}; }
                    var editorDoc = editor.document.$;
                    Array.prototype.forEach.call(editorDoc.querySelectorAll('table'), function(table) {
                        if (!table.rows.length) return;
                        var pairs = [];
                        for (var column = 0; column + 1 < table.rows[0].cells.length; column += 2) {
                            var hanziHeading = table.rows[0].cells[column].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
                            var readingHeading = table.rows[0].cells[column + 1].textContent.trim().replace(/^\d+\s*/, '').toLocaleLowerCase();
                            if (hanziHeading === 'chữ hán' && readingHeading === 'hán việt') {
                                pairs.push(column);
                                table.rows[0].cells[column + 1].textContent = table.rows[0].cells[column + 1].textContent.replace(/hán\s*việt/ig, 'Quan Hỏa');
                            }
                        }
                        if (!pairs.length) return;
                        Array.prototype.forEach.call(table.querySelectorAll('tbody tr'), function(row) {
                            pairs.forEach(function(column) {
                                if (!row.cells[column] || !row.cells[column + 1]) return;
                                var key = row.cells[column].textContent.trim().replace(/\s+/g, '').toLocaleLowerCase();
                                row.cells[column + 1].textContent = valueMap[key] || '';
                            });
                        });
                    });
                    editor.fire('change');
                }
                editor.document.appendStyleText('html { width: 100% !important; overflow-x: hidden !important; } body { box-sizing: border-box; width: 100% !important; min-width: 0 !important; margin: 0 !important; padding: 0 !important; overflow-x: auto !important; -webkit-overflow-scrolling: touch; touch-action: pan-x pan-y; overscroll-behavior-x: contain; } table { margin: 0 !important; border-collapse: collapse; } table td, table th { border: 1px solid #555 !important; } table th { white-space: nowrap; text-align: center; } @media screen and (max-width: 767px) { body { font-size: 16px !important; -webkit-text-size-adjust: 100%; } table { width: 518px !important; min-width: 518px !important; max-width: none !important; table-layout: fixed !important; } table td, table th { min-width: 37px; } table td { padding-top: 0 !important; padding-bottom: 0 !important; } table td p { margin-top: 0 !important; margin-bottom: 0 !important; } }');
                editor.document.appendStyleText('@media print { @page { size: A4 portrait; margin: 5mm; } html, body { width: 100% !important; height: auto !important; min-width: 0 !important; margin: 0 !important; padding: 0 !important; overflow: visible !important; } table { width: 100% !important; height: auto !important; min-width: 0 !important; max-width: 100% !important; table-layout: fixed !important; border: 0 !important; page-break-inside: avoid !important; break-inside: avoid !important; } thead { display: none !important; } tbody tr { height: var(--print-row-height, 14mm) !important; page-break-inside: avoid !important; break-inside: avoid !important; } table th, table td { border: 0 !important; } th { height: auto !important; padding: 2px 1px !important; font-size: 9px !important; line-height: 1.15 !important; vertical-align: middle !important; } td { height: auto !important; min-width: 0 !important; padding: 2px 1px !important; font-size: 10px !important; line-height: 1.2 !important; vertical-align: middle !important; } td:nth-child(odd) { font-size: 35px !important; } td p { margin: 0 !important; padding: 0 !important; line-height: 1.2 !important; } .hanviet-word-suggestions { display: none !important; } }');

                var hanziFontFamily = document.getElementById('hanzi_font_family');
                var hanziFontSize = document.getElementById('hanzi_font_size');
                function applyHanziFontSettings(markChanged) {
                    if (!hanziFontFamily || !hanziFontSize) return;
                    var family = hanziFontFamily.value;
                    var size = hanziFontSize.value;
                    Array.prototype.forEach.call(body.$.querySelectorAll('table'), function(table) {
                        if (!table.rows.length || table.rows[0].cells.length !== 12) return;
                        Array.prototype.forEach.call(table.querySelectorAll('tbody tr'), function(row) {
                            for (var cellIndex = 0; cellIndex < row.cells.length; cellIndex += 2) {
                                var cell = row.cells[cellIndex];
                                if (family) cell.style.fontFamily = family;
                                else cell.style.removeProperty('font-family');
                                if (size) cell.style.fontSize = size;
                                else cell.style.removeProperty('font-size');
                            }
                        });
                    });
                    if (markChanged !== false) editor.fire('change');
                }
                if (hanziFontFamily) hanziFontFamily.onchange = function() { applyHanziFontSettings(true); };
                if (hanziFontSize) hanziFontSize.onchange = function() { applyHanziFontSettings(true); };
                applyHanziFontSettings(false);

                // Gợi ý chữ Hán toàn hệ thống theo âm Hán Việt của ô kế bên.
                var wordSuggestions = [];
                var globalSuggestionCache = {};
                if (window.__hanvietSuggestionState && window.__hanvietSuggestionState.box) {
                    window.__hanvietSuggestionState.box.remove();
                }
                var suggestionBox = document.createElement('div');
                suggestionBox.className = 'hanviet-word-suggestions';
                suggestionBox.style.cssText = 'display:none;position:fixed;z-index:20000;max-height:240px;min-width:180px;max-width:320px;overflow:auto;background:#fff;border:1px solid #cbd5e1;border-radius:8px;box-shadow:0 8px 24px rgba(15,23,42,.18);padding:4px;font:14px Arial,sans-serif';
                var mobileSuggestions = window.matchMedia('(max-width: 767px)').matches;
                (mobileSuggestions ? editor.document.$.body : document.body).appendChild(suggestionBox);
                var suggestionState = { editor: editor, box: suggestionBox, requestId: 0 };
                window.__hanvietSuggestionState = suggestionState;
                function hideWordSuggestions() {
                    if (window.__hanvietSuggestionState !== suggestionState) return;
                    suggestionBox.style.display = 'none';
                    suggestionBox.innerHTML = '';
                }
                var closeSuggestionsButton = document.createElement('button');
                closeSuggestionsButton.type = 'button';
                closeSuggestionsButton.setAttribute('aria-label', 'Đóng gợi ý');
                closeSuggestionsButton.setAttribute('title', 'Đóng gợi ý');
                closeSuggestionsButton.textContent = '×';
                closeSuggestionsButton.style.cssText = 'position:sticky;top:0;z-index:1;float:right;width:26px;height:26px;margin:0 0 -26px 0;padding:0;border:0;border-radius:50%;background:#f1f5f9;color:#475569;font:22px/24px Arial,sans-serif;text-align:center;cursor:pointer';
                closeSuggestionsButton.addEventListener('click', function(clickEvent) {
                    clickEvent.preventDefault();
                    clickEvent.stopPropagation();
                    suggestionState.requestId++;
                    hideWordSuggestions();
                });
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
                        var key = searchField === 'name_quan_hoa'
                            ? (item.name_quan_hoa || '').toLocaleLowerCase()
                            : (item.name_chu_han || '').replace(/\s+/g, '');
                        if (!key || unique[key]) return false;
                        unique[key] = true;
                        return true;
                    }).slice(0, 10);
                    if (!matches.length) return hideWordSuggestions();

                    var cellRect = cell.getBoundingClientRect();
                    // Sự kiện mouseover nổi bọt từ các phần tử con trong ô;
                    // thay danh sách cũ thay vì nối thêm một bản sao mỗi lần.
                    suggestionBox.innerHTML = '';
                    suggestionBox.style.display = 'block';
                    suggestionBox.appendChild(closeSuggestionsButton);
                    matches.forEach(function(item) {
                        var option = document.createElement('button');
                        option.type = 'button';
                        option.style.cssText = 'display:block;width:100%;padding:9px 12px;border:0;border-radius:5px;background:#fff;text-align:left;cursor:pointer;color:#172033;font-size:28px;line-height:1.25';
                        var hanziOnly = searchField === 'name_han_viet';
                        option.textContent = searchField === 'name_quan_hoa'
                            ? (item.name_quan_hoa || '')
                            : (hanziOnly ? (item.name_chu_han || '') : [item.name_chu_han, item.name_han_viet, item.name_quan_hoa].filter(Boolean).join(' · '));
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
                            if (searchField === 'name_quan_hoa') {
                                cell.textContent = item.name_quan_hoa || '';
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
                    var viewportWidth = mobileSuggestions ? editor.window.$.innerWidth : window.innerWidth;
                    var viewportHeight = mobileSuggestions ? editor.window.$.innerHeight : window.innerHeight;
                    var frameRect = mobileSuggestions ? null : editor.window.$.frameElement.getBoundingClientRect();
                    var left = mobileSuggestions ? cellRect.left : frameRect.left + cellRect.left;
                    left = Math.max(8, Math.min(left, viewportWidth - suggestionBox.offsetWidth - 8));
                    var cellTop = mobileSuggestions ? cellRect.top : frameRect.top + cellRect.top;
                    var cellBottom = mobileSuggestions ? cellRect.bottom : frameRect.top + cellRect.bottom;
                    // Place the popup right against its source cell so the pointer
                    // does not cross the next translation cell on its way to a choice.
                    var top = cellBottom - 2;
                    if (top + suggestionBox.offsetHeight > viewportHeight - 8) {
                        top = cellTop - suggestionBox.offsetHeight - 4;
                    }
                    top = Math.max(8, Math.min(top, viewportHeight - suggestionBox.offsetHeight - 8));
                    suggestionBox.style.left = left + 'px';
                    suggestionBox.style.top = top + 'px';
                }
                function requestSuggestionsForCell(target) {
                    if (window.__hanvietSuggestionState !== suggestionState) return;
                    var cell = target && target.closest ? target.closest('td') : null;
                    var readingMode = document.getElementById('frmAdd').dataset.readingMode;
                    if (readingMode === 'quan_hoa') {
                        if (!cell || cell.cellIndex % 2 !== 1 || !cell.parentElement || !cell.parentElement.parentElement || cell.parentElement.parentElement.tagName.toLowerCase() !== 'tbody') return;
                        var hanzi = cell.parentElement.cells[cell.cellIndex - 1];
                        var hanziText = hanzi && hanzi.textContent.trim().replace(/\s+/g, '');
                        if (!hanziText) return;
                        var requestId = ++suggestionState.requestId;
                        var requestKey = hanziText.toLocaleLowerCase();
                        function displayQuanHoaSuggestions(items) {
                            if (window.__hanvietSuggestionState !== suggestionState || requestId !== suggestionState.requestId || !cell.isConnected) return;
                            showWordSuggestions(cell, cell.cellIndex, hanziText, 'name_quan_hoa', items);
                        }
                        if (Object.prototype.hasOwnProperty.call(globalSuggestionCache, 'quanhoa:' + requestKey)) {
                            displayQuanHoaSuggestions(globalSuggestionCache['quanhoa:' + requestKey]);
                        } else {
                            var suggestionUrl = document.getElementById('frmAdd').dataset.quanHoaSuggestionsUrl;
                            fetch(suggestionUrl + '?hanzi=' + encodeURIComponent(hanziText), { credentials: 'same-origin' })
                                .then(function(response) { return response.ok ? response.json() : []; })
                                .then(function(items) {
                                    globalSuggestionCache['quanhoa:' + requestKey] = Array.isArray(items) ? items : [];
                                    displayQuanHoaSuggestions(globalSuggestionCache['quanhoa:' + requestKey]);
                                })
                                .catch(function() { globalSuggestionCache['quanhoa:' + requestKey] = []; displayQuanHoaSuggestions([]); });
                        }
                        return;
                    }
                    // Keep the popup open while the pointer leaves the iframe cell
                    // and travels to the popup in the parent document.
                    if (!cell || cell.cellIndex % 2 !== 0 || !cell.parentElement || !cell.parentElement.parentElement || cell.parentElement.parentElement.tagName.toLowerCase() !== 'tbody') return;
                    var hanVietCell = cell.parentElement.cells[cell.cellIndex + 1];
                    if (!hanVietCell) return;
                    var keyword = hanVietCell.textContent.trim();
                    if (!keyword) return;
                    var requestId = ++suggestionState.requestId;
                    var cacheKey = keyword.toLocaleLowerCase();
                    function displayGlobalMatches(items) {
                        if (window.__hanvietSuggestionState !== suggestionState || requestId !== suggestionState.requestId || !cell.isConnected) return;
                        showWordSuggestions(cell, cell.cellIndex, keyword, 'name_han_viet', items);
                    }
                    if (Object.prototype.hasOwnProperty.call(globalSuggestionCache, cacheKey)) {
                        displayGlobalMatches(globalSuggestionCache[cacheKey]);
                    } else {
                        fetch(document.getElementById('frmAdd').dataset.wordSuggestionsUrl + '?keyword=' + encodeURIComponent(keyword), { credentials: 'same-origin' })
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
                    var readingMode = document.getElementById('frmAdd').dataset.readingMode;
                    if (cell && ((readingMode === 'quan_hoa' && cell.cellIndex % 2 === 1) || (readingMode !== 'quan_hoa' && cell.cellIndex % 2 === 0))) requestSuggestionsForCell(target);
                    else hideWordSuggestions();
                });
                editor.on('destroy', function() {
                    suggestionBox.remove();
                    if (window.__hanvietSuggestionState === suggestionState) window.__hanvietSuggestionState = null;
                });
                var printEmptyRowsStyle = editor.document.$.createElement('style');
                printEmptyRowsStyle.media = 'print';
                editor.document.$.head.appendChild(printEmptyRowsStyle);
                function sizeTranslationTableForViewport() {
                    var editableBody = editor.document.getBody();
                    var tables = editableBody.find('table');
                    var isMobile = window.matchMedia('(max-width: 767px)').matches;
                    var printableTable = Array.prototype.find.call(editableBody.$.querySelectorAll('table'), function(table) {
                        return table.rows.length && table.rows[0].cells.length === 12;
                    });
                    if (printableTable) {
                        var printableRows = printableTable.querySelectorAll('tbody tr').length || Math.max(1, printableTable.rows.length - 1);
                        editableBody.$.style.setProperty('--print-row-height', Math.max(6, (278 / printableRows)) + 'mm');
                        var tablePosition = Array.prototype.indexOf.call(editableBody.$.querySelectorAll('table'), printableTable) + 1;
                        var emptyRowRules = [];
                        Array.prototype.forEach.call(printableTable.querySelectorAll('tbody tr'), function(row, rowIndex) {
                            var isEmpty = Array.prototype.every.call(row.cells, function(cell) {
                                return !cell.textContent.replace(/[\s\u00a0\u200b\ufeff]/g, '');
                            });
                            if (isEmpty) emptyRowRules.push('table:nth-of-type(' + tablePosition + ') tbody tr:nth-child(' + (rowIndex + 1) + ')');
                        });
                        editableBody.$.style.setProperty('--print-row-height', Math.max(6, (278 / Math.max(1, printableRows - emptyRowRules.length))) + 'mm');
                        printEmptyRowsStyle.textContent = emptyRowRules.length ? emptyRowRules.join(',') + '{display:none!important}' : '';
                    }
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
