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
        // BANNER AKTIF UNTUK BERANDA
        $banners = $this->activeBanners();

        // BERANDA MENAMPILKAN PRODUK PILIHAN
        $products = Product::with(['category', 'discount'])
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->latest()
            ->simplePaginate(8);

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $cartDiscounts = $this->activeCartDiscounts();

        $isShop = false;

        return view('products.index', compact(
            'banners',
            'products',
            'categories',
            'cartDiscounts',
            'isShop'
        ));
    }

    public function shop(Request $request)
    {
        // HALAMAN SHOP MENAMPILKAN SELURUH PRODUK AKTIF
        $products = Product::with(['category', 'discount'])
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $banners = collect();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $cartDiscounts = collect();

        $isShop = true;

        return view('products.index', compact(
            'banners',
            'products',
            'categories',
            'cartDiscounts',
            'isShop'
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

    // ========================================
    // RESTFUL API PRODUK
    // ========================================

    // API: MENAMPILKAN DAFTAR PRODUK
    public function apiIndex()
    {
        $products = Product::with(['category', 'discount'])
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil diambil',
            'data' => $products
        ], 200);
    }

    // API: MENAMPILKAN DETAIL PRODUK
    public function apiShow($id)
    {
        $product = Product::with(['category', 'discount'])
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil',
            'data' => $product
        ], 200);
    }

    // ========================================
    // HELPER BANNER DAN DISKON
    // ========================================

    private function activeBanners()
    {
        return Banner::where('is_active', true)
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
    }

    private function activeCartDiscounts()
    {
        return Discount::where('scope', 'cart')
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
    }
}
