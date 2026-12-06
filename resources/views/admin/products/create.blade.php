@extends('layouts.admin')

@section('title', 'Tambah Produk - Lumière')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-12">

    <!-- HEADER -->
    <div class="mb-8">
        <a href="{{ route('admin.products.index') }}"
            class="text-sm text-pink-600 hover:underline">
            ← Kembali ke Kelola Produk
        </a>

        <h1 class="text-3xl font-bold text-gray-800 mt-4">
            Tambah Produk
        </h1>

        <p class="text-gray-500 mt-2">
            Masukkan informasi produk skincare baru.
        </p>
    </div>

    <!-- ERROR VALIDASI -->
    @if ($errors->any())
    <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- FORM PRODUK -->
    <form action="{{ route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="bg-white rounded-2xl shadow-sm border p-8 space-y-5">

        @csrf

        <!-- NAMA PRODUK -->
        <div>
            <label class="block text-sm font-medium mb-2">
                Nama Produk
            </label>

            <input type="text"
                name="name"
                value="{{ old('name') }}"
                required
                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-300 outline-none">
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

                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id')==$category->id)>
                        {{ $category->name }}
                    </option>
                    @endforeach

                    <option value="__new__"
                        @selected(old('new_category'))>
                        + Tambah Kategori Baru
                    </option>
                </select>

                <!-- AKSI KATEGORI -->
                <div id="categoryActions"
                    class="hidden items-center gap-2">

                    <button type="button"
                        onclick="editSelectedCategory()"
                        title="Edit kategori"
                        class="p-3 rounded-lg text-blue-600 hover:bg-blue-50">
                        <icon-placeholder></icon-placeholder>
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
                value="{{ old('category_id') }}">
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
                Kategori akan disimpan ketika produk berhasil ditambahkan.
            </p>
        </div>

        <!-- DESKRIPSI -->
        <div>
            <label class="block text-sm font-medium mb-2">
                Deskripsi
            </label>

            <textarea name="description"
                rows="4"
                class="w-full border rounded-xl px-4 py-3">{{ old('description') }}</textarea>
        </div>

        <!-- HARGA DAN STOK -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-medium mb-2">
                    Harga (Rp)
                </label>

                <input type="number"
                    name="price"
                    min="0"
                    value="{{ old('price') }}"
                    required
                    class="w-full border rounded-xl px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Stok
                </label>

                <input type="number"
                    name="stock"
                    min="0"
                    value="{{ old('stock', 0) }}"
                    required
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
                    @selected(old('discount_id')==$discount->id)>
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

            <input type="file"
                name="image"
                accept="image/jpeg,image/png,image/webp"
                class="w-full border rounded-xl px-4 py-3">

            <p class="text-xs text-gray-400 mt-2">
                Format JPG, PNG, atau WEBP. Maksimal 2 MB.
            </p>
        </div>

        <!-- STATUS -->
        <div class="flex items-center gap-3">

            <input type="hidden" name="is_active" value="0">

            <input type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', '1' )=='1' )
                class="accent-pink-600 w-4 h-4">

            <label class="text-sm text-gray-700">
                Aktifkan produk
            </label>

        </div>

        <!-- TOMBOL SIMPAN -->
        <div class="flex gap-3 pt-4">

            <button type="submit"
                class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-xl font-medium">
                Simpan Produk
            </button>

            <a href="{{ route('admin.products.index') }}"
                class="border px-6 py-3 rounded-xl text-gray-600 hover:bg-gray-50">
                Batal
            </a>

        </div>

    </form>

    <!-- FORM EDIT KATEGORI -->
    <form id="categoryUpdateForm"
        method="POST"
        class="hidden">

        @csrf
        @method('PUT')

        <input type="hidden" name="name" id="editCategoryName">
        <input type="hidden" name="is_active" value="1">

    </form>

    <!-- FORM HAPUS KATEGORI -->
    <form id="categoryDeleteForm"
        method="POST"
        class="hidden">

        @csrf
        @method('DELETE')

    </form>

</div>

<!-- JAVASCRIPT -->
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

        selectedCategoryId.value = hasCategory ? value : '';

        if (isNew) {
            newCategoryInput.focus();
        } else {
            newCategoryInput.value = '';
        }
    }

    categorySelect.addEventListener('change', toggleNewCategory);

    // Jalankan saat halaman dibuka
    toggleNewCategory();

    // EDIT KATEGORI
    function editSelectedCategory() {
        const id = categorySelect.value;

        if (!id || id === '__new__') {
            alert('Pilih kategori terlebih dahulu.');
            return;
        }

        const option = categorySelect.options[categorySelect.selectedIndex];
        const newName = prompt('Edit nama kategori:', option.textContent.trim());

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

        if (!confirm(`Yakin ingin menghapus kategori "${option.textContent.trim()}"?`)) {
            return;
        }

        const form = document.getElementById('categoryDeleteForm');
        form.action = `/admin/categories/${id}`;
        form.submit();
    }
</script>

@endsection