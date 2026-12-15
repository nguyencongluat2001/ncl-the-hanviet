<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="utf-8">
    <title>Danh sách bài viết</title>
    <style>
        @page Section1 { size: 21cm 29.7cm; margin: 0.5cm; mso-page-orientation: portrait; }
        div.Section1 { page: Section1; }
        body { font-family: Arial, sans-serif; }
        .product-word-item { page-break-before: always; break-before: page; }
        .product-word-item:first-child { page-break-before: auto; break-before: auto; }
        .product-word-title { margin: 0 0 6pt; font-size: 12pt; font-weight: bold; }
        .product-word-decision { width: 100%; }
        .product-word-decision table { width: 100% !important; min-width: 0 !important; max-width: 100% !important; table-layout: fixed !important; border-collapse: collapse !important; }
        .product-word-decision th, .product-word-decision td { min-width: 0 !important; overflow-wrap: anywhere; }
        .product-word-decision p { margin-top: 0; margin-bottom: 0; }
    </style>
</head>
<body>
    <div class="Section1">
        @forelse($products as $product)
            <div class="product-word-item">
                <h2 class="product-word-title">{{ $product->name }}</h2>
                <div class="product-word-decision">
                    @if(trim((string) $product->decision) !== '')
                        {!! $product->decision !!}
                    @else
                        <p>Chưa có nội dung bài viết.</p>
                    @endif
                </div>
            </div>
        @empty
            <p>Không có bài viết phù hợp với bộ lọc.</p>
        @endforelse
    </div>
</body>
</html>
