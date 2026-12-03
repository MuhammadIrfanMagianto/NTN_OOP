<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::middleware('jwt.verify')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    // Read produk (bisa diakses semua user terautentikasi)
    Route::get('/products', [ProductController::class, 'index'])->name('api.products');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('api.products.show');

    // Create, Update, Delete + Upload Gambar (khusus Admin)
    Route::middleware('admin')->group(function () {
        Route::post('/products', [ProductController::class, 'store'])->name('api.products.store');
        Route::put('/products/{id}', [ProductController::class, 'update'])->name('api.products.update');
        Route::patch('/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('api.products.destroy');
    });
});
