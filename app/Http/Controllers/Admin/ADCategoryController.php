<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ADCategoryController extends Controller
{
    // ==========================================================================================================
    // ===                                                     API                                            ===
    // ==========================================================================================================
    // Danh sách category (có phân trang)
    public function apiIndex(Request $request)
    {
        $query = Category::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    // Tạo category mới
    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = 1;

        $category = Category::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tạo danh mục thành công',
            'data' => $category
        ]);
    }

    // Xem chi tiết category
    public function apiShow($id)
    {
        $category = Category::with('products')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $category
        ]);
    }

    // Cập nhật category
    public function apiUpdate(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật danh mục thành công',
            'data' => $category
        ]);
    }

    // Xóa (ẩn) category
    public function apiDestroy($id)
    {
        $category = Category::findOrFail($id);

        // Lấy danh mục mặc định "Khác"
        $defaultCategory = Category::firstOrCreate(
            ['slug' => 'khac'],
            ['name' => 'Khác', 'is_active' => 1]
        );

        // Chuyển sản phẩm sang danh mục mặc định
        $category->products()->update(['category_id' => $defaultCategory->id]);

        // Ẩn danh mục
        $category->is_active = false;
        $category->save();

        return response()->json([
            'success' => true,
            'message' => 'Danh mục đã được ẩn, sản phẩm đã được chuyển sang "Khác".'
        ]);
    }
    // ==========================================================================================================
    // ===                                                     WEB                                            ===
    // ==========================================================================================================
    /**
     * Hiển thị danh sách category với phân trang.
     */
    public function index()
    {
        $categories = Category::paginate(10); // 10 bản ghi / trang
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Hiển thị form tạo mới category.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Lưu category mới.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        // Chỉ mass-assign trường 'name'
        Category::create($request->only('name'));

        return redirect()->route('admin.categories.index');
    }

    /**
     * Hiển thị chi tiết category.
     */
    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Hiển thị form edit category.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Cập nhật category.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $category->update($request->only('name')); // chỉ update 'name'

        return redirect()->route('admin.categories.index');
    }

    /**
     * Xóa category.
     */
    public function destroy(Category $category)
{
    // Lấy danh mục mặc định "Khác"
    $defaultCategory = Category::firstOrCreate(
        ['slug' => 'khac'], // nếu chưa có sẽ tạo
        ['name' => 'Khác', 'is_active' => 1]
    );

    // Chuyển sản phẩm sang danh mục mặc định
    $category->products()->update(['category_id' => $defaultCategory->id]);

    // Ẩn danh mục
    $category->is_active = false;
    $category->save();

    return redirect()->route('admin.categories.index')
        ->with('success', 'Danh mục đã được ẩn, sản phẩm đã được chuyển sang danh mục Khác.');
}

}
