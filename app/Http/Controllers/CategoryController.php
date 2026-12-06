<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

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
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $products = Product::with('discount')
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->latest()
            ->paginate(12);

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('products.index', compact(
            'products',
            'categories',
            'category'
        ));
    }
}
