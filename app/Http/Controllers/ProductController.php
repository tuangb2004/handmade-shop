<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderDetail;

class ProductController extends Controller
{

    // =========================
    // API Danh sách sản phẩm
    // =========================
    public function apiIndex(Request $request)
    {
        $query = Product::query();
        $query = $this->applySort($query, $request, 'list');
        $products = $query->paginate(10);

        return response()->json($products);
    }

     public function apiShowById($id)
    {
        $product = Product::with(['images', 'details', 'variants', 'category'])
            ->findOrFail($id);

        return response()->json($product);
    }

    // API Chi tiết sản phẩm theo slug
    public function apiShowBySlug($slug)
    {
        $product = Product::with(['images', 'details', 'variants', 'category.parent.parent'])
            ->where('slug', $slug)->firstOrFail();

        return response()->json($product);
    }

    // ==================================================================================================================

    // =========================
    // Chi tiết sản phẩm theo slug
    // =========================
    public function showBySlug($slug)
    {
        $product = Product::with([
            'images',
            'details',
            'variants',
            'category.parent.parent'
        ])->where('slug', $slug)->firstOrFail();

        $productImages   = $product->images ?? collect();
        $productVariants = $product->variants ?? collect();

        $variantData = $productVariants->map(function ($v) {
            return [
                'color'   => $v->color,
                'variant' => $v->variant,
                'stock'   => $v->stock,
            ];
        });

        // 🟢 Thêm kiểm tra đã mua hay chưa
        $userHasBought = false;
        if (Auth::check()) {
            $userHasBought = OrderDetail::whereHas('order', function ($q) {
                $q->where('user_id', Auth::id())
                    ->where('status', 'completed'); // status = completed = đã nhận hàng
            })->where('product_id', $product->id)->exists();
        }

        return view('product', compact(
            'product',
            'productImages',
            'productVariants',
            'variantData',
            'userHasBought' // 🟢 đừng quên thêm biến này
        ));
    }


    // Chi tiết sản phẩm theo ID
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('product', compact('product'));
    }

    // =========================
    // Danh sách sản phẩm
    // =========================
    public function list(Request $request)
    {
        $query = Product::query();
        $query = $this->applySort($query, $request, 'list');
        $products = $query->paginate(10);
        $categories = $this->getCategories();

        return view('list', [
            'products' => $products,
            'title' => 'Danh sách sản phẩm',
            'categories' => $categories
        ]);
    }

    // =========================
    // Tìm kiếm sản phẩm
    // =========================
    public function search(Request $request)
    {
        $q = $request->input('q');

        $query = Product::with('category')
            ->where('name', 'LIKE', "%{$q}%")
            ->orWhereHas('category', function ($queryCat) use ($q) {
                $queryCat->where('name', 'LIKE', "%{$q}%");
            });

        $query = $this->applySort($query, $request, 'search', $q);
        $products = $query->paginate(20);
        $categories = Category::all();

        return view('list', [
            'products' => $products,
            'categories' => $categories,
            'title' => 'Kết quả tìm kiếm: ' . $q,
        ]);
    }

    // =========================
    // Danh mục sản phẩm theo slug
    // =========================
    public function category($slug, Request $request)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $query = Product::where('category_id', $category->id);

        $query = $this->applySort($query, $request, 'category', $category->id);
        $products = $query->paginate(10);
        $categories = $this->getCategories();

        return view('list', [
            'products' => $products,
            'title' => 'Danh mục: ' . $category->name,
            'categories' => $categories,
        ]);
    }

    // =========================
    // Trang top filter /s?q=...
    // =========================
    public function top(Request $request)
    {
        $q = $request->input('q', '');

        $query = Product::query();

        switch (strtolower($q)) {
            case 'new':
                $query->where('created_at', '>=', now()->subDays(30));
                break;
            case 'top sale':
                $threshold = Product::max('sold_count') * 0.5;
                $query->where('sold_count', '>', $threshold);
                break;
            case 'vải lanh':
                $query->whereIn('material', ['Vải', 'Cotton', 'Jean']);
                break;
            case 'gốm':
                $query->where('material', 'Gốm');
                break;
            case 'thiên nhiên':
                $query->whereIn('material', ['Sáp ong', 'Thảo mộc', 'Da bò', 'Gỗ']);
                break;
            default:
                // Xử lý tags cho sở thích nổi bật
                $tags = array_map('trim', explode(',', $q));
                $query->where(function ($qBuilder) use ($tags) {
                    foreach ($tags as $tag) {
                        $qBuilder->orWhereJsonContains('tags', $tag);
                    }
                });
                break;
        }

        // Áp dụng sort cho top
        $query = $this->applySort($query, $request, 'top', $q);

        $products = $query->paginate(20);

        return view('list', [
            'products' => $products,
            'title' => 'Top: ' . ucfirst($q),
            'categories' => Category::all(),
        ]);
    }

    // =========================
    // Sắp xếp sản phẩm
    // =========================
    private function applySort($query, Request $request, $context = null, $param = null)
    {
        switch ($request->sort ?? '') {
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'best_selling':
                $query->orderBy('sold_count', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('sale_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('sale_price', 'desc');
                break;
            case 'relevant':
            default:
                if (($context === 'search' || $context === 'top') && $param) {
                    $paramLike = "%{$param}%";
                    $query->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", [$paramLike]);
                } elseif ($context === 'category' && $param) {
                    $query->orderByRaw("CASE WHEN category_id = ? THEN 0 ELSE 1 END", [$param]);
                } else {
                    $query->orderBy('id', 'desc'); // mặc định: mới nhất
                }
        }

        return $query;
    }

    // =========================
    // Lấy danh mục cấp 1
    // =========================
    private function getCategories()
    {
        return Category::where('parent_id', null)
            ->orderBy('name')
            ->get();
    }
}
