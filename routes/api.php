
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;

// ========================================
// RESTFUL API PRODUK
// ========================================

// Menampilkan seluruh produk
Route::get('/products', [ProductController::class, 'apiIndex']);

// Menampilkan detail produk berdasarkan ID
Route::get('/products/{id}', [ProductController::class, 'apiShow']);


// ========================================
// API AUTENTIKASI PELANGGAN
// ========================================

// Login API
Route::post('/login', [AuthController::class, 'login']);


// ========================================
// API YANG MEMBUTUHKAN TOKEN SANCTUM
// ========================================

Route::middleware('auth:sanctum')->group(function () {

    // Informasi pelanggan yang sedang login
    Route::get('/me', [AuthController::class, 'me']);

    // Logout API
    Route::post('/logout', [AuthController::class, 'logout']);


    // ========================================
    // API ORDER PELANGGAN
    // ========================================

    // Menampilkan riwayat pesanan
    Route::get('/orders', [OrderController::class, 'index']);

    // Menampilkan detail pesanan berdasarkan ID
    Route::get('/orders/{id}', [OrderController::class, 'show']);

});
