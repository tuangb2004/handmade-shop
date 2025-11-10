<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\FavouriteController;


use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ADCategoryController;
use App\Http\Controllers\Admin\ADProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ChartController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FlashSaleController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
// ==============================================================================================================================================
// Trang chủ (welcome)
// ==============================================================================================================================================
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// ==============================================================================================================================================
// Auth Routes (User)
// ==============================================================================================================================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('auth.showLogin');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('auth.showRegister');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Trang user sau khi login
Route::match(['get', 'post'], '/userpage', function (Request $request) {
    if ($request->isMethod('post')) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
    return view('auth.userpage');
})->name('user.page');
Route::get('/profile', [AuthController::class, 'index'])->name('user.profile');

Route::prefix('user')->middleware(['auth'])->group(function () {
    // Trang danh sách đơn hàng
    Route::get('/orders', [OrderController::class, 'orderHistory'])->name('user.orders.index');

    // Chi tiết đơn hàng
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('user.orders.show');

    // Thanh toán lại qua MoMo
    Route::get('/orders/{order}/pay/momo', [OrderController::class, 'payAgain'])->name('user.orders.momo.pay');
});



Route::post('/user/orders/complete/{order}', [App\Http\Controllers\User\OrderController::class, 'markCompleted'])
    ->name('user.orders.complete');

// ==============================================================================================================================================
// Email Verification
// ==============================================================================================================================================
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    Auth::logout();
    return redirect()->route('auth.showLogin')
        ->with('success', 'Xác thực thành công! Mời bạn đăng nhập.');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('success', 'Liên kết xác thực mới đã được gửi đến email của bạn.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// ==============================================================================================================================================

// ==============================================================================================================================================
// GIỎ HÀNG
// ==============================================================================================================================================
Route::prefix('user')->name('user.')->middleware('auth')->group(function () {
    // Giỏ hàng
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{slug}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/update-field/{id}', [CartController::class, 'updateField'])->name('cart.updateField');
});


// ===== Nhóm route categories =====
Route::prefix('categories')->name('user.categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('/{id}', [CategoryController::class, 'show'])->name('show');
});

// =============================================================================================================================================
// YÊU THÍCH
// =============================================================================================================================================
Route::prefix('user')->middleware('auth')->group(function() {
    Route::post('/favourites/toggle/{product}', [FavouriteController::class, 'toggle'])->name('user.favourites.toggle');
    Route::get('/favourites', [FavouriteController::class, 'index'])->name('user.favourites');
});


// ==============================================================================================================================================
// Thanh toán (OrderController xử lý cả COD & MoMo)
// ==============================================================================================================================================
Route::middleware('auth')->as('user.')->group(function () {
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

    // MoMo
    Route::post('/momo_payment', [CheckoutController::class, 'momo_payment']);
    Route::get('/momo/return', [CheckoutController::class, 'momo_return'])->name('momo.return');
    Route::post('/momo/ipn',  [CheckoutController::class, 'momo_ipn'])->name('momo.ipn');

    // Orders
    Route::get('/orders', [OrderController::class, 'orderHistory'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});


// ==============================================================================================================================================
// Admin Routes
// ==============================================================================================================================================
Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // CRUD
        Route::resource('orders', AdminOrderController::class);
        Route::post('/orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

        Route::resource('products', ADProductController::class);
        Route::resource('categories', ADCategoryController::class);

        Route::resource('users', UserController::class);
        Route::patch('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');


        Route::resource('flashsale', FlashSaleController::class);

        // Route xuất báo cáo PDF/Excel
        Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::resource('reports', ReportController::class);

        // Charts
        Route::get('charts', [ChartController::class, 'index'])->name('charts.index');
    });


// ==========================================================================================================================================================================================================================================================================================================================================================================================================================================-----------------------
// Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('welcome');

// Trang danh sách sản phẩm
Route::get('/list', [ProductController::class, 'list'])->name('list');

// FLASH SALE
Route::get('/flashsale', [ProductController::class, 'flashSale'])->name('flashsale');

// Tìm kiếm sản phẩm
Route::get('/search', [ProductController::class, 'search'])->name('products.search');

// Danh mục sản phẩm
Route::get('/category/{slug}', [ProductController::class, 'category'])->name('products.category');

// Trang top filter
Route::get('/s', [ProductController::class, 'top'])->name('products.top');

// Danh mục theo slug
Route::get('/danh-muc/{slug}', [CategoryController::class, 'showBySlug'])->name('category.showSlug');

// Route sản phẩm theo slug (phải đặt cuối cùng)
Route::get('/{slug}', [ProductController::class, 'showBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('sanpham.showSlug');

// CHI TIẾT SẢN PHẨM


// Đánh giá sản phẩm
use App\Http\Controllers\ReviewController;

Route::middleware(['auth'])->group(function () {
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store');
});