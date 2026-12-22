<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminDiscountController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminBannerController;

use App\Http\Controllers\MidtransWebhookController;

use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Middleware\CustomerMiddleware;

use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;

// ========================================
// HALAMAN TOKO
// ========================================

Route::get('/', [ProductController::class, 'index'])
    ->name('home');

Route::get('/shop', [ProductController::class, 'shop'])
    ->name('shop');

Route::view('/about', 'about')
    ->name('about');

Route::get('/produk/{slug}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/kategori', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::get('/kategori/{slug}', [CategoryController::class, 'show'])
    ->name('categories.show');

// ========================================
// KERANJANG BELANJA
// ========================================

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('cart.index');

Route::middleware(CustomerMiddleware::class)->group(function () {
    Route::post('/keranjang/{product}', [CartController::class, 'store'])
        ->name('cart.store');
});

Route::patch('/keranjang/{product}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/keranjang/{product}', [CartController::class, 'destroy'])
    ->name('cart.destroy');

Route::delete('/keranjang', [CartController::class, 'clear'])
    ->name('cart.clear');

// AUTENTIKASI CUSTOMER
Route::get('/login', [CustomerAuthController::class, 'showLogin'])
    ->name('customer.login');

Route::post('/login', [CustomerAuthController::class, 'login'])
    ->name('customer.login.submit');

Route::get('/register', [CustomerAuthController::class, 'showRegister'])
    ->name('customer.register');

Route::post('/register', [CustomerAuthController::class, 'register'])
    ->name('customer.register.submit');

Route::post('/logout', [CustomerAuthController::class, 'logout'])
    ->name('customer.logout');

Route::middleware(CustomerMiddleware::class)->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/pesanan-saya', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::post('/pesanan-saya/{order}/batalkan', [OrderController::class, 'cancel'])
        ->name('orders.cancel');

    Route::get('/profil', [CustomerAuthController::class, 'profile'])
        ->name('customer.profile');
});

// ========================================
// PEMBAYARAN MIDTRANS
// ========================================

Route::middleware(CustomerMiddleware::class)->group(function () {
    Route::get('/pembayaran/{order}', [CheckoutController::class, 'payment'])
        ->name('payment.show');

    Route::get('/pembayaran/{order}/status', [CheckoutController::class, 'paymentStatus'])
        ->name('payment.status');
});

// ========================================
// WEBHOOK MIDTRANS
// ========================================

Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])
    ->name('midtrans.webhook');

// ========================================
// LOGIN ADMIN DAN CUSTOMER (SATU HALAMAN)
// ========================================

Route::get('/admin/login', function () {
    return redirect()->route('customer.login');
})->name('admin.login');

Route::post('/admin/login', [CustomerAuthController::class, 'login'])
    ->name('admin.login.submit');

// ========================================
// HALAMAN ADMIN (WAJIB LOGIN)
// ========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(AdminMiddleware::class)
    ->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');

        Route::get('/', [AdminController::class, 'index'])
            ->name('dashboard');

        Route::resource('products', AdminProductController::class)
            ->except(['show']);

        Route::resource('categories', AdminCategoryController::class)
            ->except(['show']);

        Route::resource('discounts', AdminDiscountController::class)
            ->except(['show']);

        Route::resource('banners', AdminBannerController::class)
            ->except(['show']);

        // MANAJEMEN PESANAN
        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

        Route::patch('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])
            ->name('orders.cancel');

        Route::post('/orders/{order}/refund', [AdminOrderController::class, 'refund'])
            ->name('orders.refund');
    });
