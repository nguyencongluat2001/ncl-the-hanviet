<?php

namespace Modules\System\Dashboard\Product\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\System\Dashboard\Product\Models\ProductModel;
use Modules\System\Dashboard\Product\Models\ProductDetailModel;
use Modules\System\Dashboard\Product\Services\ProductDetailService;

class ProductDetailController extends Controller
{
    private const IMAGE_DIRECTORY = 'file-image-client/product-details';

    public function __construct(private ProductDetailService $detailService)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search_by' => ['nullable', 'in:name_chu_han,name_quan_hoa,name_han_viet'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $product = ProductModel::findOrFail($request->query('product_id'));
        return view('dashboard.product.word.index', [
            'product' => $product,
            'details' => $this->detailService->listForProduct(
                $product->id,
                $filters['search_by'] ?? 'name_han_viet',
                $filters['search'] ?? null
            ),
            'searchBy' => $filters['search_by'] ?? 'name_han_viet',
            'search' => $filters['search'] ?? '',
        ]);
    }

    public function suggestions(Request $request)
    {
        $validated = $request->validate([
            'keyword' => ['required', 'string', 'max:255'],
        ]);

        $keyword = trim($validated['keyword']);
        $unique = [];
        $addHanzi = static function ($hanzi, $hanViet = null, $quanHoa = null) use (&$unique): void {
            $hanzi = trim((string) $hanzi);
            $key = preg_replace('/\s+/u', '', $hanzi);
            if ($key === '' || isset($unique[$key])) {
                return;
            }
            $unique[$key] = [
                'name_chu_han' => $hanzi,
                'name_han_viet' => $hanViet,
                'name_quan_hoa' => $quanHoa,
            ];
        };

        $details = ProductDetailModel::query()
            ->whereNotNull('name_chu_han')
            ->where('name_chu_han', '!=', '')
            ->where('name_han_viet', 'like', '%' . $keyword . '%')
            ->orderBy('sort_order')
            ->orderBy('created_at')
            ->get(['name_chu_han', 'name_han_viet', 'name_quan_hoa']);

        // Một số chữ chỉ được lưu trong HTML của bài (product.decision),
        // không có bản ghi riêng trong product_details. Quét các bảng ở mọi trang.
        // Không lọc HTML bằng SQL LIKE: nội dung CKEditor có thể được lưu
        // dưới nhiều dạng mã hóa/markup khác nhau. Đọc mọi bài rồi so ô Hán Việt.
        $products = ProductModel::query()
            ->whereNotNull('decision')
            ->select('decision')
            ->orderBy('id')
            ->cursor();

        $previousLibxmlSetting = libxml_use_internal_errors(true);
        foreach ($products as $product) {
            $html = (string) $product->decision;
            if ($html === '') continue;

            $document = new \DOMDocument('1.0', 'UTF-8');
            $document->loadHTML('<?xml encoding="UTF-8">' . $html);
            $xpath = new \DOMXPath($document);
            foreach ($xpath->query('//tr') as $row) {
                $cells = [];
                foreach ($row->childNodes as $child) {
                    if ($child instanceof \DOMElement && in_array(strtolower($child->tagName), ['td', 'th'], true)) {
                        $cells[] = $child;
                    }
                }
                for ($index = 0; $index + 1 < count($cells); $index += 2) {
                    if (strtolower($cells[$index]->tagName) !== 'td' || strtolower($cells[$index + 1]->tagName) !== 'td') continue;
                    $hanViet = trim(preg_replace('/\s+/u', ' ', $cells[$index + 1]->textContent));
                    if (mb_strtolower($hanViet, 'UTF-8') !== mb_strtolower($keyword, 'UTF-8')) continue;
                    $hanzi = trim(preg_replace('/\s+/u', '', $cells[$index]->textContent));
                    $addHanzi($hanzi, $hanViet);
                    if (count($unique) >= 10) break 2;
                }
            }
        }
        libxml_clear_errors();
        libxml_use_internal_errors($previousLibxmlSetting);

        foreach ($details as $detail) {
            $addHanzi($detail->name_chu_han, $detail->name_han_viet, $detail->name_quan_hoa);
            if (count($unique) >= 10) break;
        }

        return response()->json(array_values($unique));
    }

    public function lookupByHanViet(Request $request)
    {
        $validated = $request->validate([
            'keyword' => ['required', 'string', 'max:255'],
        ]);
        $keyword = mb_strtolower(trim($validated['keyword']), 'UTF-8');
        $unique = [];
        $details = ProductDetailModel::query()
            ->whereNotNull('name_chu_han')
            ->where('name_chu_han', '!=', '')
            ->where('name_han_viet', 'like', '%' . trim($validated['keyword']) . '%')
            ->orderBy('sort_order')
            ->orderBy('created_at')
            ->get(['name_chu_han', 'name_han_viet']);

        foreach ($details as $detail) {
            if (mb_strtolower(trim((string) $detail->name_han_viet), 'UTF-8') !== $keyword) continue;
            $hanzi = trim((string) $detail->name_chu_han);
            $key = preg_replace('/\s+/u', '', $hanzi);
            if ($key === '' || isset($unique[$key])) continue;
            $unique[$key] = ['name_chu_han' => $hanzi];
            if (count($unique) >= 10) break;
        }

        return response()->json(array_values($unique));
    }

    public function suggestionsByHanzi(Request $request)
    {
        $validated = $request->validate(['hanzi' => ['required', 'string', 'max:255']]);
        $normalize = static fn ($value) => mb_strtolower(preg_replace('/\\s+/u', '', trim((string) $value)), 'UTF-8');
        $needle = $normalize($validated['hanzi']);
        $readings = ProductDetailModel::query()
            ->whereNotNull('name_quan_hoa')->where('name_quan_hoa', '!=', '')
            ->where('name_chu_han', 'like', '%' . trim($validated['hanzi']) . '%')
            ->orderBy('created_at')->get(['name_chu_han', 'name_quan_hoa']);
        $unique = [];
        foreach ($readings as $detail) {
            if ($normalize($detail->name_chu_han) !== $needle) continue;
            $reading = trim((string) $detail->name_quan_hoa);
            $key = mb_strtolower($reading, 'UTF-8');
            if ($key === '' || isset($unique[$key])) continue;
            $unique[$key] = ['name_chu_han' => $detail->name_chu_han, 'name_quan_hoa' => $reading];
            if (count($unique) >= 10) break;
        }
        return response()->json(array_values($unique));
    }

    public function syncFromProductTable(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'uuid', 'exists:product,id'],
            'entries' => ['required', 'array', 'max:500'],
            'entries.*.name_chu_han' => ['required', 'string', 'max:255'],
            'entries.*.name_han_viet' => ['required', 'string', 'max:255'],
        ]);

        $productId = $validated['product_id'];
        // Khử trùng theo chữ Hán, tuyệt đối không theo âm Hán Việt:
        // nhiều chữ Hán có thể cùng một âm và mỗi chữ cần bản ghi riêng.
        $existing = ProductDetailModel::whereNotNull('name_chu_han')
            ->where('name_chu_han', '!=', '')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get(['id', 'name_chu_han']);
        $normalize = static fn ($value) => mb_strtolower(preg_replace('/\s+/u', '', trim((string) $value)), 'UTF-8');
        $dictionaryEntryByHanzi = [];
        foreach ($existing as $detail) {
            $key = $normalize($detail->name_chu_han);
            if ($key !== '' && !isset($dictionaryEntryByHanzi[$key])) {
                $dictionaryEntryByHanzi[$key] = $detail->id;
            }
        }

        $nextOrder = (int) ProductDetailModel::where('product_id', $productId)->max('sort_order');
        $created = 0;
        $incremented = 0;
        DB::transaction(function () use ($validated, $productId, $normalize, &$dictionaryEntryByHanzi, &$nextOrder, &$created, &$incremented) {
            foreach ($validated['entries'] as $entry) {
                $hanzi = trim($entry['name_chu_han']);
                $hanViet = trim($entry['name_han_viet']);
                if ($hanzi === '' || $hanViet === '') continue;

                $key = $normalize($hanzi);
                if (isset($dictionaryEntryByHanzi[$key])) {
                    ProductDetailModel::whereKey($dictionaryEntryByHanzi[$key])->increment('occurrence_count');
                    $incremented++;
                    continue;
                }

                // Chưa có chữ Hán này thì luôn tạo bản ghi mới, kể cả khi
                // name_han_viet đã tồn tại trên một chữ Hán khác.
                $detail = ProductDetailModel::create([
                    'id' => (string) Str::uuid(),
                    'product_id' => $productId,
                    'sort_order' => ++$nextOrder,
                    'occurrence_count' => 1,
                    'name_chu_han' => $hanzi,
                    'name_han_viet' => $hanViet,
                    'name_quan_hoa' => null,
                    'created_at' => now(),
                ]);
                $dictionaryEntryByHanzi[$key] = $detail->id;
                $created++;
            }
        });

        return response()->json([
            'success' => true,
            'created' => $created,
            'incremented' => $incremented,
            'skipped' => 0,
        ]);
    }

    public function saveQuanHoaFromProductTable(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'uuid', 'exists:product,id'],
            'entries' => ['required', 'array', 'max:1000'],
            'entries.*.name_chu_han' => ['required', 'string', 'max:255'],
            'entries.*.name_quan_hoa' => ['nullable', 'string', 'max:255'],
        ]);
        $normalize = static fn ($value) => mb_strtolower(preg_replace('/\\s+/u', '', trim((string) $value)), 'UTF-8');
        $existing = ProductDetailModel::query()->whereNotNull('name_chu_han')->where('name_chu_han', '!=', '')
            ->orderBy('created_at')->orderBy('id')->get(['id', 'name_chu_han']);
        $byHanzi = [];
        foreach ($existing as $detail) {
            $key = $normalize($detail->name_chu_han);
            if ($key !== '' && !isset($byHanzi[$key])) $byHanzi[$key] = $detail->id;
        }
        // Một chữ Hán có thể xuất hiện ở nhiều cột/hàng trong cùng bảng.
        // Giữ giá trị Quan Hỏa có chữ để ô trùng đang trống không xóa dữ liệu.
        $entriesByHanzi = [];
        foreach ($validated['entries'] as $entry) {
            $hanzi = trim($entry['name_chu_han']);
            if ($hanzi === '') continue;
            $key = $normalize($hanzi);
            $reading = trim((string) ($entry['name_quan_hoa'] ?? ''));
            if (!isset($entriesByHanzi[$key]) || $reading !== '') {
                $entriesByHanzi[$key] = ['name_chu_han' => $hanzi, 'name_quan_hoa' => $reading];
            }
        }
        $created = 0;
        $updated = 0;
        DB::transaction(function () use ($validated, $entriesByHanzi, $normalize, &$byHanzi, &$created, &$updated) {
            foreach ($entriesByHanzi as $entry) {
                $hanzi = trim($entry['name_chu_han']);
                $reading = trim((string) ($entry['name_quan_hoa'] ?? ''));
                if ($hanzi === '' || $reading === '') continue;
                if ($reading !== '') {
                    $firstCharacter = mb_substr($reading, 0, 1, 'UTF-8');
                    $reading = mb_strtoupper($firstCharacter, 'UTF-8') . mb_substr($reading, 1, null, 'UTF-8');
                }
                $key = $normalize($hanzi);
                if (isset($byHanzi[$key])) {
                    ProductDetailModel::whereKey($byHanzi[$key])->update(['name_quan_hoa' => $reading === '' ? null : $reading]);
                    $updated++;
                    continue;
                }
                $detail = ProductDetailModel::create([
                    'id' => (string) Str::uuid(), 'product_id' => $validated['product_id'],
                    'sort_order' => (int) ProductDetailModel::where('product_id', $validated['product_id'])->max('sort_order') + 1,
                    'occurrence_count' => 0, 'name_chu_han' => $hanzi,
                    'name_han_viet' => null, 'name_quan_hoa' => $reading === '' ? null : $reading,
                    'created_at' => now(),
                ]);
                $byHanzi[$key] = $detail->id;
                $created++;
            }
        });
        return response()->json(['success' => true, 'created' => $created, 'updated' => $updated]);
    }

    public function form(Request $request)
    {
        $product = ProductModel::findOrFail($request->input('product_id'));
        $detail = null;
        if ($request->filled('id')) {
            $detail = $this->detailService->where('product_id', $product->id)->where('id', $request->input('id'))->firstOrFail();
        }
        $returnToAll = $request->boolean('return_to_all');
        $currentEmail = auth()->user()?->email ?: ($_SESSION['email'] ?? '');
        $canDeleteWord = strcasecmp($currentEmail, 'nguyencongluat092001@gmail.com') === 0;
        return view('dashboard.product.word.form', compact('product', 'detail', 'returnToAll', 'canDeleteWord'));
    }

    public function save(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'uuid', 'exists:product,id'],
            'id' => ['nullable', 'uuid'],
            'code' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
            'name_chu_han' => ['nullable', 'string', 'max:255'],
            'name_han_viet' => ['nullable', 'string', 'max:255'],
            'name_quan_hoa' => ['nullable', 'string', 'max:255'],
            'decision' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        foreach (['name_han_viet', 'name_quan_hoa'] as $readingField) {
            if (!empty($validated[$readingField])) {
                $firstCharacter = mb_substr($validated[$readingField], 0, 1, 'UTF-8');
                $validated[$readingField] = mb_strtoupper($firstCharacter, 'UTF-8')
                    . mb_substr($validated[$readingField], 1, null, 'UTF-8');
            }
        }

        $oldImage = null;
        if (!empty($validated['id'])) {
            $oldImage = $this->detailService->where('product_id', $validated['product_id'])->where('id', $validated['id'])->value('image');
        }

        $imageName = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = (string) Str::uuid() . '.' . $image->extension();
            File::ensureDirectoryExists(public_path(self::IMAGE_DIRECTORY));
            $image->move(public_path(self::IMAGE_DIRECTORY), $imageName);
        }

        $detail = $this->detailService->save($validated, $imageName);
        if ($imageName !== null && $oldImage) {
            File::delete(public_path(self::IMAGE_DIRECTORY . '/' . basename($oldImage)));
        }

        return response()->json(['success' => true, 'id' => $detail->id]);
    }

    public function delete(Request $request)
    {
        $currentEmail = auth()->user()?->email ?: ($_SESSION['email'] ?? '');
        if (strcasecmp($currentEmail, 'nguyencongluat092001@gmail.com') !== 0) {
            return response()->json(['message' => 'Tài khoản này không có quyền xóa chữ.'], 403);
        }

        $validated = $request->validate([
            'product_id' => ['required', 'uuid', 'exists:product,id'],
            'id' => ['required', 'uuid'],
        ]);
        $image = $this->detailService->deleteForProduct($validated['product_id'], $validated['id']);
        if ($image) {
            File::delete(public_path(self::IMAGE_DIRECTORY . '/' . basename($image)));
        }

        return response()->json(['success' => true]);
    }
}
