<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminTransactionController;
use Illuminate\Support\Facades\Route;

// ==================== CUSTOMER ROUTES (PUBLIC) ====================
Route::get('/', [CustomerController::class, 'home'])->name('home');
Route::get('/menu', [CustomerController::class, 'menu'])->name('menu');
Route::get('/products/{id}', [CustomerController::class, 'productDetail'])->name('products.detail');

// ==================== CUSTOMER ROUTES (AUTHENTICATED) ====================
Route::middleware('auth')->group(function () {
    // Shopping Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    
    // Checkout
    Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/checkout/store', [CartController::class, 'storeOrder'])->name('cart.storeOrder');
    
    // Order History & Details
    Route::get('/orders', [OrderController::class, 'history'])->name('order.history');
    Route::get('/orders/{id}', [OrderController::class, 'detail'])->name('order.detail');
    
    // Profile (Laravel Breeze defaults)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==================== ADMIN ROUTES (AUTHENTICATED & ROLE ADMIN) ====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Overview
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // CRUD User Management
    Route::resource('users', AdminUserController::class);
    
    // CRUD Category Management
    Route::resource('categories', AdminCategoryController::class);
    
    // CRUD Product Management
    Route::resource('products', AdminProductController::class);
    
    // Transactions Management (List, Detail & Status update)
    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [AdminTransactionController::class, 'show'])->name('transactions.show');
    Route::patch('/transactions/{id}/status', [AdminTransactionController::class, 'updateStatus'])->name('transactions.status');
});

require __DIR__.'/auth.php';
