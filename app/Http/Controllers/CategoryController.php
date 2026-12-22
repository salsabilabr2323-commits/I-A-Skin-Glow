<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Banner;
use App\Models\Discount;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount([
            'products' => function ($query) {
                $query->where('is_active', true)
                    ->where('stock', '>', 0);
            }
        ])
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

        return view('categories.index', compact('categories'));
    }

    public function show(string $slug)
    {
        // BANNER AKTIF
        $banners = Banner::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('start_at')
                    ->orWhere('start_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('end_at')
                    ->orWhere('end_at', '>=', now());
            })
            ->orderBy('sort_order')
            ->latest()
            ->get();

        // KATEGORI YANG DIPILIH
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // PRODUK BERDASARKAN KATEGORI
        $products = Product::with(['category', 'discount'])
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        // DAFTAR KATEGORI AKTIF
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        // DISKON KERANJANG AKTIF
        $cartDiscounts = Discount::where('scope', 'cart')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhereDate('start_date', '<=', today());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', today());
            })
            ->orderByDesc('value')
            ->get();

        return view('products.index', compact(
            'banners',
            'products',
            'categories',
            'cartDiscounts',
            'category'
        ));
    }
}
