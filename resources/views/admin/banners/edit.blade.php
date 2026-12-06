@extends('layouts.admin')

@section('content')
<div class="p-6 max-w-4xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Banner</h1>
        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi banner promosi toko.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6">

        <form action="{{ route('admin.banners.update', $banner) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- JUDUL -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Judul Banner *
                </label>

                <input type="text"
                    name="title"
                    value="{{ old('title', $banner->title) }}"
                    class="w-full border rounded-xl px-4 py-3"
                    required>

                @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- SUBJUDUL -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Subjudul
                </label>

                <textarea name="subtitle"
                    rows="3"
                    class="w-full border rounded-xl px-4 py-3">{{ old('subtitle', $banner->subtitle) }}</textarea>

                @error('subtitle')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- GAMBAR LAMA -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Gambar Banner Saat Ini
                </label>

                <img
                    src="{{ asset('storage/' . $banner->image) }}"
                    alt="{{ $banner->title }}"
                    class="w-full max-w-md h-48 object-cover rounded-xl mb-3">

                <label class="block text-sm font-medium mb-2">
                    Ganti Gambar (Opsional)
                </label>

                <input type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full border rounded-xl px-4 py-3">

                <p class="text-xs text-gray-400 mt-2">
                    JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB, Ukuran kanvas: 1200 × 840 px.
                    Kosongkan jika tidak ingin mengganti gambar.
                </p>

                @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- TOMBOL -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Teks Tombol
                    </label>

                    <input type="text"
                        name="button_text"
                        value="{{ old('button_text', $banner->button_text) }}"
                        placeholder="Contoh: Belanja Sekarang"
                        class="w-full border rounded-xl px-4 py-3">

                    @error('button_text')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Link Tombol
                    </label>

                    <input type="text"
                        name="button_link"
                        value="{{ old('button_link', $banner->button_link) }}"
                        placeholder="/kategori"
                        class="w-full border rounded-xl px-4 py-3">

                    @error('button_link')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- URUTAN -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Urutan Banner
                </label>

                <input type="number"
                    name="sort_order"
                    value="{{ old('sort_order', $banner->sort_order) }}"
                    min="0"
                    class="w-full border rounded-xl px-4 py-3"
                    required>

                @error('sort_order')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- PERIODE -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Tanggal Mulai
                    </label>

                    <input type="datetime-local"
                        name="start_at"
                        value="{{ old('start_at', $banner->start_at?->format('Y-m-d\TH:i')) }}"
                        class="w-full border rounded-xl px-4 py-3">

                    @error('start_at')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Tanggal Berakhir
                    </label>

                    <input type="datetime-local"
                        name="end_at"
                        value="{{ old('end_at', $banner->end_at?->format('Y-m-d\TH:i')) }}"
                        class="w-full border rounded-xl px-4 py-3">

                    @error('end_at')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- STATUS -->
            <div class="mb-7">
                <label class="block text-sm font-medium mb-2">
                    Status Banner
                </label>

                <select name="is_active"
                    class="w-full border rounded-xl px-4 py-3"
                    required>

                    <option value="1"
                        {{ old('is_active', (string) (int) $banner->is_active) === '1' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0"
                        {{ old('is_active', (string) (int) $banner->is_active) === '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>

                @error('is_active')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- AKSI -->
            <div class="flex flex-wrap gap-3">
                <button type="submit"
                    class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-xl font-medium">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.banners.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-medium">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>
@endsection