<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\FavouriteController;

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ADProductController;
use App\Http\Controllers\Admin\ADCategoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\FlashSaleController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ChartController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ==================== AUTH API ====================
Route::post('login', [AuthController::class, 'apiLogin'])->name('api.login');
Route::post('register', [AuthController::class, 'apiRegister'])->name('api.register');

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'apiLogout'])->name('api.logout');
    Route::get('profile', [AuthController::class, 'apiProfile'])->name('api.profile');
});

// Các route cần token
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'apiLogout']);
});

// ==================== PRODUCT API ====================
Route::prefix('products')->group(function () {
    // Danh sách sản phẩm
    Route::get('/', [ProductController::class, 'apiIndex'])->name('api.products.index');

    // Lấy sản phẩm theo ID
    Route::get('/id/{id}', [ProductController::class, 'apiShowById'])->name('api.products.showById');

    // Lấy sản phẩm theo slug
    Route::get('/{slug}', [ProductController::class, 'apiShowBySlug'])
        ->where('slug', '[A-Za-z0-9\-]+')
        ->name('api.products.showBySlug');
});

// ==================== CATEGORY ====================
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'apiIndex'])->name('api.categories.index');
    Route::get('/{slug}', [CategoryController::class, 'apiShowBySlug'])->name('api.categories.show');
    Route::get('/{slug}/products', [CategoryController::class, 'apiProducts'])->name('api.categories.products');
});

// ==================== USER ====================
Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'apiIndex']);
    Route::get('/{id}', [UserController::class, 'apiShow']);
    Route::post('/', [UserController::class, 'apiStore']);
    Route::put('/{id}', [UserController::class, 'apiUpdate']);
    Route::delete('/{id}', [UserController::class, 'apiDestroy']);
    Route::patch('/{id}/activate', [UserController::class, 'apiActivate']);
});

// ==================== ORDER API ====================
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user/orders', [OrderController::class, 'apiIndex']);
    Route::get('/user/orders/{order}', [OrderController::class, 'apiShow']);
});

// ==================== CART API ====================
Route::middleware('auth:sanctum')->prefix('user/cart')->group(function () {
    Route::get('/', [CartController::class, 'index']); // Lấy giỏ hàng (API)
    Route::post('/add/{slug}', [CartController::class, 'add']); 
    Route::put('/update/{id}', [CartController::class, 'update']);
    Route::delete('/remove/{id}', [CartController::class, 'remove']);
    Route::post('/update-field/{id}', [CartController::class, 'updateField']);
});

// ==================== FAVOURITES ====================
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user/favourites', [FavouriteController::class, 'apiIndex']);
    Route::post('/user/favourites/toggle/{productId}', [FavouriteController::class, 'apiToggle']);
});


// ==================== CHATBOT API ====================


// ==============================================================================================================
// ===                                                  ADMIN                                                 ===
// ==============================================================================================================
// Đơn hàng
Route::prefix('admin')->group(function () {
    Route::get('/orders', [AdminOrderController::class, 'apiIndex']);
    Route::post('/orders/{id}/update-status', [AdminOrderController::class, 'apiUpdateStatus']);
});

// Sản phẩm
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/products', [ADProductController::class, 'apiIndex']);
    Route::post('/products', [ADProductController::class, 'apiStore']);
    Route::get('/products/{id}', [ADProductController::class, 'apiShow']);
    Route::put('/products/{id}', [ADProductController::class, 'apiUpdate']);
    Route::delete('/products/{id}', [ADProductController::class, 'apiDestroy']);
});

// Danh mục
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/categories', [ADCategoryController::class, 'apiIndex']);
    Route::post('/categories', [ADCategoryController::class, 'apiStore']);
    Route::get('/categories/{id}', [ADCategoryController::class, 'apiShow']);
    Route::put('/categories/{id}', [ADCategoryController::class, 'apiUpdate']);
    Route::delete('/categories/{id}', [ADCategoryController::class, 'apiDestroy']);
});

// Người dùng
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    // Users
    Route::get('/users', [AdminUserController::class, 'apiIndex']);
    Route::post('/users', [AdminUserController::class, 'apiStore']);
    Route::get('/users/{id}', [AdminUserController::class, 'apiShow']);
    Route::put('/users/{id}', [AdminUserController::class, 'apiUpdate']);
    Route::delete('/users/{id}', [AdminUserController::class, 'apiDestroy']);
    Route::patch('/users/{id}/activate', [AdminUserController::class, 'apiActivate']);
});

// Flash sale
Route::prefix('admin')->group(function () {
    Route::get('/flashsale', [FlashSaleController::class, 'apiIndex']);
    Route::get('/flashsale/{id}', [FlashSaleController::class, 'apiShow']);
    Route::put('/flashsale/{id}', [FlashSaleController::class, 'apiUpdate']);
});

// Báo cáo
Route::prefix('admin/reports')->group(function () {
    Route::get('/summary', [ReportController::class, 'apiSummary']);
    Route::get('/categories', [ReportController::class, 'apiCategoryRevenue']);
    Route::get('/daily', [ReportController::class, 'apiRevenueByDate']);
    Route::get('/monthly', [ReportController::class, 'apiRevenueByMonth']);
    Route::get('/yearly', [ReportController::class, 'apiRevenueByYear']);
});

// Biểu đồ
Route::prefix('admin/charts')->group(function () {
    Route::get('/categories', [ChartController::class, 'apiRevenueByCategory']);
    Route::get('/daily', [ChartController::class, 'apiRevenueByDate']);
    Route::get('/monthly', [ChartController::class, 'apiRevenueByMonth']);
    Route::get('/yearly', [ChartController::class, 'apiRevenueByYear']);
    Route::get('/payment', [ChartController::class, 'apiRevenueByPaymentMethod']);
});