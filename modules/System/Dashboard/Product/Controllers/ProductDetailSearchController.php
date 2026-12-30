<?php

namespace Modules\System\Dashboard\Product\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\System\Dashboard\Product\Models\ProductDetailModel;

class ProductDetailSearchController extends Controller
{
    public function quanHoaIndex(Request $request)
    {
        $filters = $request->validate([
            'search_by' => ['nullable', 'in:name_chu_han,name_quan_hoa'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $searchBy = $filters['search_by'] ?? 'name_chu_han';
        $search = trim($filters['search'] ?? '');
        $query = ProductDetailModel::query()
            ->whereNotNull('name_chu_han')
            ->where('name_chu_han', '!=', '')
            ->select(['id', 'product_id', 'sort_order', 'name_chu_han', 'name_quan_hoa']);
        if ($search !== '') {
            $query->whereRaw("LOWER(`{$searchBy}`) COLLATE utf8mb4_bin LIKE LOWER(?)", ['%' . $search . '%']);
        }
        $details = $query->orderBy('sort_order')->orderBy('created_at')->orderBy('id')
            ->paginate(100)->withQueryString();
        return view('dashboard.QuanHoa.index', compact('details', 'searchBy', 'search'));
    }

    public function updateQuanHoa(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'uuid', 'exists:product_details,id'],
            'name_quan_hoa' => ['nullable', 'string', 'max:255'],
            'search_by' => ['nullable', 'in:name_chu_han,name_quan_hoa'],
            'search' => ['nullable', 'string', 'max:255'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
        $reading = trim((string) ($validated['name_quan_hoa'] ?? ''));
        if ($reading !== '') {
            $firstCharacter = mb_substr($reading, 0, 1, 'UTF-8');
            $reading = mb_strtoupper($firstCharacter, 'UTF-8') . mb_substr($reading, 1, null, 'UTF-8');
        }
        ProductDetailModel::whereKey($validated['id'])->update(['name_quan_hoa' => $reading === '' ? null : $reading]);
        return redirect()->route('quanhoa.index', array_filter([
            'search_by' => $validated['search_by'] ?? null,
            'search' => $validated['search'] ?? null,
            'page' => $validated['page'] ?? null,
        ]))->with('status', 'Đã lưu Quan Hỏa.');
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search_by' => ['nullable', 'in:name_chu_han,name_quan_hoa,name_han_viet'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $searchBy = $filters['search_by'] ?? 'name_han_viet';
        $search = trim($filters['search'] ?? '');
        // The dictionary search is backed only by product_details.
        $query = ProductDetailModel::query();

        if ($search !== '') {
            // The database's default utf8mb4_unicode_ci collation ignores Vietnamese
            // diacritics, so "thụ" also matches unrelated readings such as "Thượng".
            $query->whereRaw("LOWER(`{$searchBy}`) COLLATE utf8mb4_bin LIKE LOWER(?)", ['%' . $search . '%']);
        }

        $details = $query->orderByDesc('occurrence_count')
            ->orderBy('sort_order')
            ->orderBy('created_at')
            ->orderBy('id')
            ->paginate(100)
            ->withQueryString();

        return view('dashboard.UrlSearch.words', compact('details', 'searchBy', 'search'));
    }
}
