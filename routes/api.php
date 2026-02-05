<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\SellerController;
use App\Http\Controllers\Seller\AuthController as SellerAuthController;
use App\Http\Controllers\Seller\ProductController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/admin/login', [AdminAuthController::class, 'login']);

Route::post('/seller/login', [SellerAuthController::class, 'login']);

Route::middleware(['auth:admin', 'role:admin'])->group(function () {
    Route::post('admin/sellers', [SellerController::class, 'store']);
});

Route::middleware('auth:seller')->group(function () {
    Route::get('/seller/products', [ProductController::class, 'index']);
    Route::post('/seller/products', [ProductController::class, 'store']);
    Route::delete('/seller/products/{id}', [ProductController::class, 'destroy']);
    Route::get('/seller/products/{id}/pdf', [ProductController::class, 'viewPdf']);

});

