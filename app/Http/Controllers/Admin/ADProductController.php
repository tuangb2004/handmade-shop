<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Str;

class ADProductController extends Controller
{
    // ==========================================================================================================
    // ===                                                     API                                            ===
    // ==========================================================================================================
    // API: Danh sách sản phẩm
    public function apiIndex(Request $request)
    {
        $query = Product::with('category')
            ->withSum('details as total_stock', 'stock');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    // API: Thêm sản phẩm
    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'image_main' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'material' => 'nullable|string|max:255',
            'variant.*' => 'nullable|string|max:50',
            'color.*' => 'nullable|string|max:50',
            'stock.*' => 'nullable|integer|min:0',
            'benefit' => 'nullable|array',
            'tags' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Tạo slug
        $slug = Str::slug($request->name);

        // Tạo SKU tự động theo category
        $prefix = str_pad($request->category_id, 2, '0', STR_PAD_LEFT);
        $lastProduct = Product::where('category_id', $request->category_id)
            ->orderBy('id', 'desc')
            ->first();
        $skuSuffix = $lastProduct && $lastProduct->sku ? intval(substr($lastProduct->sku, 2)) + 1 : 1;
        $sku = $prefix . str_pad($skuSuffix, 4, '0', STR_PAD_LEFT);

        // Upload ảnh chính
        $mainImagePath = null;
        if ($request->hasFile('image_main')) {
            $file = $request->file('image_main');
            $filename = $file->getClientOriginalName();
            $mainImagePath = $file->storeAs('images', $filename, 'public');
        }

        // Tạo product
        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $slug,
            'sku' => $sku,
            'price' => $request->price,
            'sale_price' => $request->sale_price ?? $request->price,
            'material' => $request->material,
            'image' => $mainImagePath,
            'description' => $request->description,
            'tags' => $request->tags,
            'benefit' => isset($request->benefit) ? implode(',', $request->benefit) : null,
            'is_active' => true,
        ]);

        // Biến thể
        $colors = $request->input('color', []);
        $variants = $request->input('variant', []);
        $stocks = $request->input('stock', []);
        if (!empty($colors)) {
            foreach ($colors as $i => $color) {
                ProductDetail::create([
                    'product_id' => $product->id,
                    'color' => $color,
                    'variant' => $variants[$i] ?? null,
                    'stock' => $stocks[$i] ?? 0,
                ]);
            }
        }

        // Ảnh phụ
        if ($request->hasFile('images')) {
            $imageFields = [];
            foreach ($request->file('images') as $i => $file) {
                if ($i >= 8) break;
                $filename = $file->getClientOriginalName();
                $path = $file->storeAs('images', $filename, 'public');
                $imageFields['image_' . ($i + 1)] = $path;
            }
            if (!empty($imageFields)) {
                ProductImage::create(array_merge(['product_id' => $product->id], $imageFields));
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Tạo sản phẩm thành công',
            'data' => $product
        ]);
    }

    // API: Xem chi tiết sản phẩm
    public function apiShow($id)
    {
        $product = Product::with(['category', 'details', 'images'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    // API: Cập nhật sản phẩm
    public function apiUpdate(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'image_main' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'material' => 'nullable|string|max:255',
            'tags' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'benefit' => 'nullable|array',
        ]);

        $slug = Str::slug($request->name);

        $data = [
            'name' => $request->name,
            'slug' => $slug,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'sale_price' => $request->sale_price ?? $request->price,
            'material' => $request->material,
            'tags' => $request->tags,
            'description' => $request->description,
            'benefit' => isset($request->benefit) ? implode(',', $request->benefit) : null,
        ];

        if ($request->hasFile('image_main')) {
            $file = $request->file('image_main');
            $filename = time() . '_' . $file->getClientOriginalName();
            $data['image'] = $file->storeAs('images', $filename, 'public');
        }

        $product->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật sản phẩm thành công',
            'data' => $product
        ]);
    }

    // API: Xóa sản phẩm
    public function apiDestroy($id)
    {
        $product = Product::findOrFail($id);

        $hasOrder = $product->orders()->exists();

        if ($hasOrder) {
            $product->is_active = false;
            $product->save();
            $message = 'Sản phẩm đã được ẩn vì đã có đơn hàng.';
        } else {
            $product->delete();
            $message = 'Sản phẩm đã được xóa thành công.';
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    // ==========================================================================================================
    // ===                                                     WEB                                            ===
    // ==========================================================================================================
    public function __construct()
    {
        $this->middleware(['auth', AdminMiddleware::class]);
    }

    // Trang danh sách sản phẩm
    public function index(Request $request)
    {
        $categories = Category::whereNull('parent_id')->get();

        // Query sản phẩm kèm category và tổng stock từ product_details
        $query = Product::with('category')
            ->withSum('details as total_stock', 'stock'); // tổng hợp stock

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products', 'categories'));
    }


    // Trang tạo sản phẩm
    public function create()
    {
        $categories = Category::all();
        $benefits = ['Free Ship', 'Giá tốt nhất trong 30 ngày', 'Miễn phí đổi trả', 'Bảo hành 12 tháng'];
        return view('admin.products.create', compact('categories', 'benefits'));
    }

    // Lưu sản phẩm mới
    public function store(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'image_main' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'material' => 'nullable|string|max:255',
            'variant.*' => 'nullable|string|max:50',
            'color.*' => 'nullable|string|max:50',
            'stock.*' => 'nullable|integer|min:0',
            'benefit' => 'nullable|array',
            'tags' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Tạo slug từ tên
        $slug = Str::slug($request->name);

        // Tạo SKU theo danh mục, tăng dần
        $prefix = str_pad($request->category_id, 2, '0', STR_PAD_LEFT);
        $lastProduct = Product::where('category_id', $request->category_id)
            ->orderBy('id', 'desc')
            ->first();
        $skuSuffix = $lastProduct && $lastProduct->sku ? intval(substr($lastProduct->sku, 2)) + 1 : 1;
        $sku = $prefix . str_pad($skuSuffix, 4, '0', STR_PAD_LEFT);

        // Upload ảnh chính
        $mainImagePath = null;
        if ($request->hasFile('image_main')) {
            $file = $request->file('image_main');
            $filename = $file->getClientOriginalName(); // giữ nguyên tên file
            $mainImagePath = $file->storeAs('images', $filename, 'public'); // lưu vào folder images
        }


        // Tạo sản phẩm (bỏ stock)
        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $slug,
            'sku' => $sku,
            'price' => $request->price,
            'sale_price' => $request->sale_price ?? $request->price,
            'material' => $request->material,
            'image' => $mainImagePath,
            'description' => $request->description,
            'tags' => $request->tags,
            'benefit' => isset($request->benefit) ? implode(',', $request->benefit) : null,
        ]);

        // Tạo biến thể sản phẩm nếu người dùng nhập
        $colors = $request->input('color', []);
        $variants = $request->input('variant', []);
        $stocks = $request->input('stock', []);

        if (!empty($colors)) {
            foreach ($colors as $i => $color) {
                $variant = $variants[$i] ?? null;
                $stock = $stocks[$i] ?? null;

                ProductDetail::create([
                    'product_id' => $product->id,
                    'color' => $color,
                    'variant' => $variant,
                    'stock' => $stock,
                    'length' => null,
                    'width' => null,
                    'height' => null,
                    'weight' => null,
                ]);
            }
        }

        // Upload ảnh phụ tối đa 8
        if ($request->hasFile('images')) {
            $imageFields = [];
            foreach ($request->file('images') as $i => $file) {
                if ($i >= 8) break; // chỉ lưu tối đa 8 ảnh phụ
                $filename = $file->getClientOriginalName(); // giữ nguyên tên file
                $path = $file->storeAs('images', $filename, 'public');
                $imageFields['image_' . ($i + 1)] = $path;
            }
            if (!empty($imageFields)) {
                ProductImage::create(array_merge(['product_id' => $product->id], $imageFields));
            }
        }


        return redirect()->route('admin.products.index')
            ->with('success', 'Sản phẩm đã được thêm thành công!');
    }

    // Trang chi tiết sản phẩm
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    // Trang chỉnh sửa sản phẩm
    public function edit(Product $product)
    {
        $categories = Category::all();
        $benefits = ['Free Ship', 'Giá tốt nhất trong 30 ngày', 'Miễn phí đổi trả', 'Bảo hành 12 tháng'];
        return view('admin.products.edit', compact('product', 'categories', 'benefits'));
    }

    // Cập nhật sản phẩm
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'image_main' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'material' => 'nullable|string|max:255',
            'tags' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'benefit' => 'nullable|array',
        ]);

        $slug = Str::slug($request->name);

        $data = [
            'name' => $request->name,
            'slug' => $slug,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'sale_price' => $request->sale_price ?? $request->price,
            'material' => $request->material,
            'tags' => $request->tags,
            'description' => $request->description,
            'benefit' => isset($request->benefit) ? implode(',', $request->benefit) : null,
        ];

        // Upload ảnh chính
        if ($request->hasFile('image_main')) {
            $file = $request->file('image_main');
            $filename = time() . '_' . $file->getClientOriginalName();
            $data['image'] = $file->storeAs('images', $filename, 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Sản phẩm đã được cập nhật thành công!');
    }

    // Xóa sản phẩm
    public function destroy(Product $product)
    {
        // Kiểm tra sản phẩm đã có đơn hàng chưa
        $hasOrder = $product->orders()->exists();

        if ($hasOrder) {
            // Sản phẩm đã có đơn hàng → ẩn
            $product->is_active = false;
            $product->save();
            $message = 'Sản phẩm đã được ẩn vì đã có đơn hàng.';
        } else {
            // Sản phẩm chưa có đơn → xóa thật
            $product->delete();
            $message = 'Sản phẩm đã được xóa thành công.';
        }

        return redirect()->route('admin.products.index')
            ->with('success', $message);
    }
}
