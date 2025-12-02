<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Product management
    Route::resource('products', \App\Http\Controllers\ProductController::class)->names([
        'index' => 'admin.products.index',
        'create' => 'admin.products.create',
        'store' => 'admin.products.store',
        'show' => 'admin.products.show',
        'edit' => 'admin.products.edit',
        'update' => 'admin.products.update',
        'destroy' => 'admin.products.destroy',
    ]);

    // Category management
    Route::resource('categories', \App\Http\Controllers\CategoryController::class)->names([
        'index' => 'admin.categories.index',
        'create' => 'admin.categories.create',
        'store' => 'admin.categories.store',
        'show' => 'admin.categories.show',
        'edit' => 'admin.categories.edit',
        'update' => 'admin.categories.update',
        'destroy' => 'admin.categories.destroy',
    ]);

    // User management
    Route::resource('users', \App\Http\Controllers\UserManagementController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'show' => 'admin.users.show',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);

    // Order approval
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/orders/{transaction}/approve', [AdminController::class, 'approveOrder'])->name('admin.orders.approve');
    Route::post('/orders/{transaction}/reject', [AdminController::class, 'rejectOrder'])->name('admin.orders.reject');

    // POS
    Route::get('/pos', [AdminController::class, 'pos'])->name('admin.pos');
    Route::post('/pos', [AdminController::class, 'processPos'])->name('admin.pos.process');
});

// User Routes
Route::prefix('user')->middleware(['auth', 'verified', 'role:user'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');

    // Cart management
    Route::get('/cart', [UserController::class, 'cart'])->name('user.cart');
    Route::post('/cart/add/{product}', [UserController::class, 'addToCart'])->name('user.cart.add');
    Route::post('/cart/update/{product}', [UserController::class, 'updateCart'])->name('user.cart.update');
    Route::post('/cart/remove/{product}', [UserController::class, 'removeFromCart'])->name('user.cart.remove');
    Route::post('/cart/clear', [UserController::class, 'clearCart'])->name('user.cart.clear');

    // Checkout and orders
    Route::get('/checkout', [UserController::class, 'checkout'])->name('user.checkout');
    Route::post('/checkout', [UserController::class, 'processCheckout'])->name('user.checkout.process');
    Route::get('/orders', [UserController::class, 'orders'])->name('user.orders');
    Route::get('/orders/{transaction}', [UserController::class, 'showOrder'])->name('user.orders.show');
    Route::get('/orders/{transaction}/invoice', [UserController::class, 'invoice'])->name('user.orders.invoice');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
