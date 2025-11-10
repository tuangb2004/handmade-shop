<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Http\Middleware\AdminMiddleware;
use App\Models\Order;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', AdminMiddleware::class]);
    }

    public function dashboard()
    {
        // Tổng đơn hàng
        $totalOrders = Order::count();

        // Tổng sản phẩm
        $totalProducts = Product::count();

        // Tổng người dùng
        $totalUsers = User::count();

        // Tổng doanh thu (giả sử cột 'total' trong bảng orders)
        $totalRevenue = Order::sum('total_amount');

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalProducts',
            'totalUsers',
            'totalRevenue'
        ));
    }

    public function manageCategories()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function manageProducts()
    {
        $products = Product::with('category')->get();
        return view('admin.products.index', compact('products'));
    }

    public function manageUsers()
    {
        $users = User::where('role', 'user')->get();
        return view('admin.users.index', compact('users'));
    }
}
