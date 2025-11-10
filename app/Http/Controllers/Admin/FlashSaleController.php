<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class FlashSaleController extends Controller
{
    // ==========================================================================================================
    // ===                                                     API                                            ===
    // ==========================================================================================================
    // API: danh sách sản phẩm Flash Sale
    public function apiIndex(Request $request)
    {
        $query = Product::query();

        // Lọc theo danh mục
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Tìm kiếm
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('sku', 'like', "%{$s}%")
                    ->orWhere('product_code', 'like', "%{$s}%");
            });
        }

        // Sắp xếp
        switch ($request->get('sort')) {
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'sale_price_desc':
                $query->orderBy('sale_price', 'desc');
                break;
            case 'sale_price_asc':
                $query->orderBy('sale_price', 'asc');
                break;
            case 'discount_desc':
                $query->orderByRaw('((price - sale_price) / price) * 100 DESC');
                break;
            case 'discount_asc':
                $query->orderByRaw('((price - sale_price) / price) * 100 ASC');
                break;
            case 'revenue_desc':
                $query->orderByRaw('(COALESCE(sale_price, price) * COALESCE(sold_count,0)) DESC');
                break;
            case 'revenue_asc':
                $query->orderByRaw('(COALESCE(sale_price, price) * COALESCE(sold_count,0)) ASC');
                break;
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        $products = $query->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    // API: chi tiết sản phẩm Flash Sale
    public function apiShow($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    // API: cập nhật giá / sale_price
    public function apiUpdate(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
        ]);

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật Flash Sale thành công!',
            'data' => $product
        ]);
    }

    // ==========================================================================================================
    // ===                                                     WEB                                            ===
    // ==========================================================================================================
    public function index(Request $request)
    {
        // Lấy danh mục để truyền xuống view (fix lỗi Undefined variable $categories)
        $categories = Category::orderBy('name')->get();

        // Build query sản phẩm
        $query = Product::query();

        // Lọc theo danh mục
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Tìm kiếm
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('sku', 'like', "%{$s}%")
                    ->orWhere('product_code', 'like', "%{$s}%");
            });
        }

        // Sắp xếp
        switch ($request->get('sort')) {
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'sale_price_desc':
                $query->orderBy('sale_price', 'desc');
                break;
            case 'sale_price_asc':
                $query->orderBy('sale_price', 'asc');
                break;
            case 'sale_price':
                // sắp theo giá sử dụng sale_price nếu có, else price
                $query->orderByRaw('COALESCE(sale_price, price) DESC');
                break;
            case 'discount_desc': // % giảm cao -> thấp
                $query->orderByRaw('((price - sale_price) / price) * 100 DESC');
                break;
            case 'discount_asc': // % giảm thấp -> cao
                $query->orderByRaw('((price - sale_price) / price) * 100 ASC');
                break;
            case 'revenue_desc':
                $query->orderByRaw('(COALESCE(sale_price, price) * COALESCE(sold_count,0)) DESC');
                break;
            case 'revenue_asc':
                $query->orderByRaw('(COALESCE(sale_price, price) * COALESCE(sold_count,0)) ASC');
                break;
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        // paginate và giữ query string
        $products = $query->paginate(15);
        $products->appends($request->query());

        return view('admin.flashsale.index', compact('products', 'categories'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        // truyền categories nếu cần chọn category trong edit
        $categories = Category::orderBy('name')->get();
        return view('admin.flashsale.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
        ]);

        $product->update([
            'price' => $request->price,
            'sale_price' => $request->sale_price,
        ]);

        return redirect()->route('admin.flashsale.index')->with('success', 'Cập nhật khuyến mãi thành công!');
    }
}
