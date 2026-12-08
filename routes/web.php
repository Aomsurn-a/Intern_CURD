<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'index'])->name('storefront.index');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/products', [ProductController::class, 'index'])
        ->middleware('can:view products')
        ->name('products.index');

    Route::middleware('can:create products')->group(function (): void {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        });

    Route::post('/products/bulk-delete', [ProductController::class, 'bulkDelete'])
        ->middleware('can:delete products')
        ->name('products.bulk-delete');

    // เปิดหน้าแก้ไขสินค้า
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
        ->middleware('can:edit products')
        ->name('products.edit');

    // บันทึกการแก้ไขสินค้า
    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->middleware('can:edit products')
        ->name('products.update');
});