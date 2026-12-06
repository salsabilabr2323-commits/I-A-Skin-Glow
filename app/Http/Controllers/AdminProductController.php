<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'discount'])
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        // Kategori aktif untuk dropdown produk
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Semua kategori untuk fitur edit dan hapus
        $allCategories = Category::orderBy('name')->get();

        // Hanya mengambil diskon khusus produk
        $discounts = Discount::where('scope', 'product')
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact(
            'categories',
            'allCategories',
            'discounts'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'nullable',
                'required_without:new_category',
                'exists:categories,id'
            ],
            'new_category' => [
                'nullable',
                'required_without:category_id',
                'string',
                'max:255',
                'unique:categories,name'
            ],
            'discount_id' => [
                'nullable',
                Rule::exists('discounts', 'id')
                    ->where('scope', 'product'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        // Jika admin membuat kategori baru
        if (!empty($validated['new_category'])) {
            $categoryName = trim($validated['new_category']);

            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName)
                    . '-' . Str::lower(Str::random(5)),
                'is_active' => true,
            ]);

            $validated['category_id'] = $category->id;
        }

        // Hapus field yang bukan kolom products
        unset($validated['new_category']);

        // Membuat slug produk
        $validated['slug'] = Str::slug($validated['name'])
            . '-' . Str::lower(Str::random(5));

        // Upload gambar
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $allCategories = Category::orderBy('name')->get();

        // Hanya mengambil diskon khusus produk
        $discounts = Discount::where('scope', 'product')
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact(
            'product',
            'categories',
            'allCategories',
            'discounts'
        ));
    }


    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => [
                'nullable',
                'required_without:new_category',
                'exists:categories,id'
            ],
            'new_category' => [
                'nullable',
                'required_without:category_id',
                'string',
                'max:255',
                'unique:categories,name'
            ],
            'discount_id' => [
                'nullable',
                Rule::exists('discounts', 'id')
                    ->where('scope', 'product'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        // MEMBUAT KATEGORI BARU
        if (!empty($validated['new_category'])) {
            $categoryName = trim($validated['new_category']);

            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName)
                    . '-' . Str::lower(Str::random(5)),
                'is_active' => true,
            ]);

            $validated['category_id'] = $category->id;
        }

        unset($validated['new_category']);

        // MEMPERBARUI SLUG PRODUK
        if ($product->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name'])
                . '-' . Str::lower(Str::random(5));
        }

        // UPLOAD GAMBAR BARU
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        // SIMPAN PERUBAHAN
        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }


    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
