<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Discount;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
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

        // PRODUK
        $products = Product::with(['category', 'discount'])
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->when($request->category, function ($query, $category) {
                $query->whereHas('category', function ($q) use ($category) {
                    $q->where('slug', $category);
                });
            })
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        // KATEGORI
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
            'cartDiscounts'
        ));
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'discount'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('products.show', compact('product'));
    }
}
