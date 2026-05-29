<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\CustomerController;
use Illuminate\Support\Facades\Route;

// ==================== ROUTE DASHBOARD REDIRECT ====================
Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// ==================== HALAMAN UTAMA ====================
// Admin bisa mengakses beranda (tidak langsung redirect)
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categories/{category}', [ProductController::class, 'byCategory'])->name('products.category');

// ==================== ROUTE UNTUK CUSTOMER (LOGIN) ====================
Route::middleware(['auth'])->group(function () {
    
    // ========== PROFILE LENGKAP ==========
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::get('/transactions', [ProfileController::class, 'transactions'])->name('transactions');
        Route::get('/change-password', [ProfileController::class, 'changePasswordForm'])->name('change-password');
        Route::put('/change-password', [ProfileController::class, 'changePassword'])->name('change-password.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });
    
    // ========== KERANJANG BELANJA ==========
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
        Route::put('/update/{cart}', [CartController::class, 'update'])->name('update');
        Route::delete('/remove/{cart}', [CartController::class, 'remove'])->name('remove');
    });
    
    // ========== WISHLIST ==========
    Route::prefix('wishlist')->name('wishlist.')->group(function () {
        Route::get('/', [WishlistController::class, 'index'])->name('index');
        Route::post('/toggle/{product}', [WishlistController::class, 'toggle'])->name('toggle');
    });
    
    // ========== CHECKOUT ==========
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('index');
        Route::post('/process', [CheckoutController::class, 'process'])->name('process');
    });
    
    // ========== INVOICE ==========
    Route::prefix('invoice')->name('invoice.')->group(function () {
        Route::get('/{transaction}', [InvoiceController::class, 'show'])->name('show');
        Route::get('/{transaction}/print', [InvoiceController::class, 'print'])->name('print');
    });
});

// ==================== ROUTE UNTUK ADMIN ====================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    
    Route::resource('products', AdminProductController::class);
    
    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [AdminTransactionController::class, 'index'])->name('index');
        Route::get('/{transaction}', [AdminTransactionController::class, 'show'])->name('show');
        Route::put('/{transaction}/status', [AdminTransactionController::class, 'updateStatus'])->name('status');
        Route::get('/{transaction}/invoice', [AdminTransactionController::class, 'printInvoice'])->name('invoice');
    });
    
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::post('/{user}/reset-password', [CustomerController::class, 'resetPassword'])->name('reset-password');
    });
});

// ==================== ROUTE BAWAHAN LARAVEL BREEZE ====================
require __DIR__.'/auth.php';