@extends('layouts.admin')

@section('title', 'Edit Produk - Lumière')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-12">

    <div class="mb-8">
        <a href="{{ route('admin.products.index') }}"
            class="text-sm text-pink-600 hover:underline">
            ← Kembali ke Kelola Produk
        </a>

        <h1 class="text-3xl font-bold text-gray-800 mt-4">
            Edit Produk
        </h1>

        <p class="text-gray-500 mt-2">
            Perbarui informasi produk skincare.
        </p>
    </div>

    @if ($errors->any())
    <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}"
        method="POST"
        enctype="multipart/form-data"
        class="bg-white rounded-2xl shadow-sm border p-8 space-y-5">

        @csrf
        @method('PUT')

        <!-- NAMA PRODUK -->
        <div>
            <label class="block text-sm font-medium mb-2">
                Nama Produk
            </label>
            <input type="text" name="name"
                value="{{ old('name', $product->name) }}" required
                class="w-full border rounded-xl px-4 py-3">
        </div>

        <!-- KATEGORI PRODUK -->
        <div>
            <label class="block text-sm font-medium mb-2">
                Kategori Produk
            </label>

            <div class="flex items-center gap-2">
                <select id="categorySelect"
                    class="flex-1 min-w-0 border rounded-xl px-4 py-3">

                    <option value="">Pilih kategori</option>

                    @foreach ($allCategories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $product->category_id) == $category->id)>
                        {{ $category->name }}
                        {{ !$category->is_active ? '(Nonaktif)' : '' }}
                    </option>
                    @endforeach

                    <option value="__new__"
                        @selected(old('new_category'))>
                        + Tambah Kategori Baru
                    </option>
                </select>

                <!-- TOMBOL EDIT DAN HAPUS KATEGORI -->
                <div id="categoryActions"
                    class="hidden items-center gap-2">

                    <button type="button"
                        onclick="editSelectedCategory()"
                        title="Edit kategori"
                        class="p-3 rounded-lg text-blue-600 hover:bg-blue-50">
                        ✏️
                    </button>

                    <button type="button"
                        onclick="deleteSelectedCategory()"
                        title="Hapus kategori"
                        class="p-3 rounded-lg text-red-600 hover:bg-red-50">
                        🗑️
                    </button>

                </div>
            </div>

            <input type="hidden"
                name="category_id"
                id="selectedCategoryId"
                value="{{ old('category_id', $product->category_id) }}">
        </div>

        <!-- TAMBAH KATEGORI BARU -->
        <div id="newCategoryWrapper"
            class="{{ old('new_category') ? '' : 'hidden' }}">

            <label class="block text-sm font-medium mb-2">
                Nama Kategori Baru
            </label>

            <input type="text"
                name="new_category"
                id="newCategoryInput"
                value="{{ old('new_category') }}"
                placeholder="Contoh: Sunscreen"
                class="w-full border border-pink-200 rounded-xl px-4 py-3">

            <p class="text-xs text-gray-400 mt-2">
                Kategori akan disimpan ketika perubahan produk berhasil disimpan.
            </p>
        </div>

        <!-- DESKRIPSI -->
        <div>
            <label class="block text-sm font-medium mb-2">
                Deskripsi
            </label>
            <textarea name="description" rows="4"
                class="w-full border rounded-xl px-4 py-3">{{ old('description', $product->description) }}</textarea>
        </div>

        <!-- HARGA DAN STOK -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium mb-2">
                    Harga (Rp)
                </label>
                <input type="number" name="price" min="0"
                    value="{{ old('price', $product->price) }}" required
                    class="w-full border rounded-xl px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Stok
                </label>
                <input type="number" name="stock" min="0"
                    value="{{ old('stock', $product->stock) }}" required
                    class="w-full border rounded-xl px-4 py-3">
            </div>
        </div>


        <!-- DISKON PRODUK -->
        <div>
            <label class="block text-sm font-medium mb-2">
                Diskon Produk
            </label>

            <select name="discount_id"
                class="w-full border rounded-xl px-4 py-3">

                <option value="">Tidak menggunakan diskon</option>

                @foreach ($discounts as $discount)
                <option value="{{ $discount->id }}"
                    @selected(old('discount_id', $product->discount_id) == $discount->id)>
                    {{ $discount->name }} -
                    @if ($discount->type === 'percentage')
                    {{ $discount->value }}%
                    @else
                    Rp{{ number_format($discount->value, 0, ',', '.') }}
                    @endif
                </option>
                @endforeach

            </select>

            <p class="text-xs text-gray-400 mt-2">
                Pilih diskon yang ingin diterapkan pada produk ini.
            </p>
        </div>


        <!-- GAMBAR -->
        <div>
            <label class="block text-sm font-medium mb-2">
                Gambar Produk
            </label>

            @if ($product->image)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="w-32 h-32 object-cover rounded-xl">
                <p class="text-xs text-gray-400 mt-2">
                    Gambar saat ini
                </p>
            </div>
            @endif

            <input type="file" name="image"
                accept="image/jpeg,image/png,image/webp"
                class="w-full border rounded-xl px-4 py-3">

            <p class="text-xs text-gray-400 mt-2">
                Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.
            </p>
        </div>

        <!-- STATUS -->
        <div class="flex items-center gap-3">
            <input type="hidden" name="is_active" value="0">

            <input type="checkbox" name="is_active" value="1"
                @checked(old('is_active', $product->is_active) == '1')
            class="accent-pink-600 w-4 h-4">

            <label class="text-sm text-gray-700">
                Aktifkan produk
            </label>
        </div>

        <!-- TOMBOL -->
        <div class="flex gap-3 pt-4">
            <button type="submit"
                class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-xl font-medium">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.products.index') }}"
                class="border px-6 py-3 rounded-xl text-gray-600 hover:bg-gray-50">
                Batal
            </a>
        </div>

    </form>


    <!-- FORM EDIT KATEGORI -->
    <form id="categoryUpdateForm" method="POST" class="hidden">
        @csrf
        @method('PUT')

        <input type="hidden" name="name" id="editCategoryName">
        <input type="hidden" name="is_active" id="editCategoryStatus" value="1">
    </form>

    <!-- FORM HAPUS KATEGORI -->
    <form id="categoryDeleteForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>


    <!-- KELOLA KATEGORI: DI LUAR FORM PRODUK -->
    <div id="categoryManager" class="hidden mt-4">
        @include('admin.products.partials.category-manager')
    </div>

</div>

<script>
    const categorySelect = document.getElementById('categorySelect');
    const selectedCategoryId = document.getElementById('selectedCategoryId');
    const newCategoryWrapper = document.getElementById('newCategoryWrapper');
    const newCategoryInput = document.getElementById('newCategoryInput');
    const categoryActions = document.getElementById('categoryActions');

    // TAMPILKAN TOMBOL SESUAI PILIHAN
    function toggleNewCategory() {
        const value = categorySelect.value;
        const isNew = value === '__new__';
        const hasCategory = value !== '' && !isNew;

        newCategoryWrapper.classList.toggle('hidden', !isNew);
        newCategoryInput.required = isNew;

        categoryActions.classList.toggle('hidden', !hasCategory);
        categoryActions.classList.toggle('flex', hasCategory);

        selectedCategoryId.value = hasCategory ? value : '';

        if (isNew) {
            newCategoryInput.focus();
        } else if (!isNew) {
            newCategoryInput.required = false;
        }
    }

    categorySelect.addEventListener('change', toggleNewCategory);

    // JALANKAN SAAT HALAMAN DIBUKA
    toggleNewCategory();

    // EDIT KATEGORI
    function editSelectedCategory() {
        const id = categorySelect.value;

        if (!id || id === '__new__') {
            alert('Pilih kategori terlebih dahulu.');
            return;
        }

        const option = categorySelect.options[categorySelect.selectedIndex];
        const newName = prompt(
            'Edit nama kategori:',
            option.textContent.trim()
        );

        if (newName === null) return;

        if (!newName.trim()) {
            alert('Nama kategori tidak boleh kosong.');
            return;
        }

        document.getElementById('editCategoryName').value = newName.trim();

        const form = document.getElementById('categoryUpdateForm');
        form.action = `/admin/categories/${id}`;
        form.submit();
    }

    // HAPUS KATEGORI
    function deleteSelectedCategory() {
        const id = categorySelect.value;

        if (!id || id === '__new__') {
            alert('Pilih kategori terlebih dahulu.');
            return;
        }

        const option = categorySelect.options[categorySelect.selectedIndex];

        if (!confirm(
                `Yakin ingin menghapus kategori "${option.textContent.trim()}"?`
            )) {
            return;
        }

        const form = document.getElementById('categoryDeleteForm');
        form.action = `/admin/categories/${id}`;
        form.submit();
    }
</script>


@endsection