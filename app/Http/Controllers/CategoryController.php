<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /* ================== WEB ================== */

    // Trang danh sách tất cả danh mục (WEB)
    public function index()
    {
        $categories = Category::where('is_active', 1)->orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    // Trang chi tiết danh mục theo slug (WEB)
    public function showBySlug($slug)
    {
        $danhMuc = Category::where('slug', $slug)->where('is_active', 1)->firstOrFail();

        $sanPhams = $danhMuc->products()
            ->with(['images', 'details', 'variants', 'category.parent.parent'])
            ->where('is_active', 1)
            ->get();

        return view('category', compact('danhMuc', 'sanPhams'));
    }

    /* ================== API ================== */

    // API: Danh sách danh mục
    public function apiIndex()
    {
        $categories = Category::where('is_active', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'description']);

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    // API: Chi tiết danh mục theo slug
    public function apiShowBySlug($slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', 1)->first();

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy danh mục'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $category
        ]);
    }

    // API: Sản phẩm theo danh mục
    public function apiProducts($slug, Request $request)
    {
        $category = Category::where('slug', $slug)->where('is_active', 1)->first();

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy danh mục'
            ], 404);
        }

        $query = $category->products()->where('is_active', 1);

        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $perPage = min($request->get('limit', 10), 50);
        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'category' => $category->only(['id','name','slug']),
            'products' => $products
        ]);
    }
}
