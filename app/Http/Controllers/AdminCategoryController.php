<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class AdminCategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $letter = strtoupper($request->query('letter', ''));
        $sort = $request->query('sort', 'asc');

        // Batasi nilai pengurutan
        if (!in_array($sort, ['asc', 'desc'])) {
            $sort = 'asc';
        }

        $query = Category::withCount('products');

        // Pencarian berdasarkan nama kategori
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Filter berdasarkan huruf awal
        if (preg_match('/^[A-Z]$/', $letter)) {
            $query->where('name', 'like', $letter . '%');
        } else {
            $letter = '';
        }

        $categories = $query
            ->orderBy('name', $sort)
            ->paginate(10)
            ->appends($request->query());

        return view('admin.categories.index', compact(
            'categories',
            'search',
            'letter',
            'sort'
        ));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:categories,name'
            ],
            'description' => ['nullable', 'string'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name'])
            . '-' . Str::lower(Str::random(5));

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('categories', 'public');
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }


    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($category->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name'])
                . '-' . Str::lower(Str::random(5));
        }

        $category->update($validated);

        return redirect()->back()
            ->with('success', 'Kategori berhasil diperbarui.');
    }



    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->back()
                ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh produk. Pindahkan produk ke kategori lain terlebih dahulu.');
        }

        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->back()
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
