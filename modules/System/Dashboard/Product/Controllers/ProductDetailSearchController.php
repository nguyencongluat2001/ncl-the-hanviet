<?php

namespace Modules\System\Dashboard\Product\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\System\Dashboard\Product\Models\ProductDetailModel;

class ProductDetailSearchController extends Controller
{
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
