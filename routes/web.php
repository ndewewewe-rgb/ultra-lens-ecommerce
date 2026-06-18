<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\MaintenanceRequestController as AdminMaintenanceRequestController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\HeroSlideController;

// ===== Frontend Routes =====
Route::get('/', function () {
    return view('index');
});

Route::get('/checkout', function () {
    return view('checkout');
});

Route::get('/product', function () {
    return view('product');
});

// ===== API Routes (Frontend) =====
Route::prefix('api')->group(function () {
    Route::get('/categories', [CategoryController::class, 'getCategories']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
});

// ===== Maintenance Request =====
Route::post('/maintenance-request', [MaintenanceRequestController::class, 'store']);

// ===== Admin Routes =====
Route::prefix('admin')->name('admin.')->group(function () {

    // Auth (guest only)
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
    });

    // Protected (authenticated admin only)
    Route::middleware('auth:admin')->group(function () {
        
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', fn () => redirect()->route('admin.orders.index'))->name('home');

        // Orders
        Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

        // Maintenance Requests
        Route::resource('maintenance', AdminMaintenanceRequestController::class)->only(['index', 'show']);
        Route::patch('maintenance/{maintenance}/status', [AdminMaintenanceRequestController::class, 'updateStatus'])->name('maintenance.status');

        // Products (Admin)
        Route::resource('products', AdminProductController::class)->except('show');

        // Categories (Admin)
        Route::resource('categories', AdminCategoryController::class)->except('show');

        // Hero Slider
        Route::resource('hero', HeroSlideController::class)->except('show')->parameters(['hero' => 'slide']);
    });
});
