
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
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminBannerController;
use App\Http\Controllers\MidtransWebhookController;

// HALAMAN TOKO
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/kategori/{slug}', [CategoryController::class, 'show'])->name('categories.show');

// KERANJANG
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/keranjang/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/keranjang', [CartController::class, 'clear'])->name('cart.clear');

// CHECKOUT
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// CHECKOUT
Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');

// PEMBAYARAN MIDTRANS
Route::get('/pembayaran/{order}', [CheckoutController::class, 'payment'])
    ->name('payment.show');

Route::get('/pembayaran/{order}/status', [CheckoutController::class, 'paymentStatus'])
    ->name('payment.status');

// WEBHOOK MIDTRANS
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])
    ->name('midtrans.webhook');

// LOGIN ADMIN
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

// HALAMAN ADMIN (WAJIB LOGIN)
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
    });
