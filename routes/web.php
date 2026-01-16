<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\UserController;

// --- HALAMAN PUBLIC (Bisa diakses siapa saja) ---
// --- HALAMAN PUBLIC ---
Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::get('/product/{slug}', [UserController::class, 'show'])->name('user.show');

// --- HALAMAN SETELAH LOGIN ---
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()->role == 'admin'
            ? redirect()->route('products.index')
            : redirect()->route('orders.me');
    })->name('dashboard');

    // --- KHUSUS ADMIN ---
    Route::middleware(['admin'])->prefix('admin')->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
Route::put('/orders/{order}/cancel', [\App\Http\Controllers\Admin\OrderController::class, 'cancel'])->name('admin.orders.cancel');        
Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class)->only(['index','show','update']);
    });

    // --- PESANAN USER ---
    Route::prefix('orders')->group(function() {
        Route::get('/me', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.me');
        Route::post('/', [\App\Http\Controllers\OrderController::class, 'store'])->name('orders.store');
        // Pindahkan ke dalam group auth agar aman
        Route::delete('/{order}/cancel', [\App\Http\Controllers\OrderController::class, 'cancel'])->name('orders.cancel');
    });
});

require __DIR__.'/auth.php';