
@extends('layouts.admin')

@section('title', 'Edit Kategori - Lumière')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-12">

    <div class="mb-8">
        <a href="{{ route('admin.categories.index') }}"
           class="text-sm text-pink-600 hover:underline">
            ← Kembali ke Kelola Kategori
        </a>

        <h1 class="text-3xl font-bold text-gray-800 mt-4">
            Edit Kategori
        </h1>

        <p class="text-gray-500 mt-2">
            Perbarui informasi kategori {{ $category->name }}.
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

    <form action="{{ route('admin.categories.update', $category->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white border rounded-2xl shadow-sm p-8 space-y-5">

        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-2">
                Nama Kategori
            </label>

            <input type="text"
                   name="name"
                   value="{{ old('name', $category->name) }}"
                   required
                   class="w-full border rounded-xl px-4 py-3">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">
                Deskripsi
            </label>

            <textarea name="description"
                      rows="4"
                      class="w-full border rounded-xl px-4 py-3">{{ old('description', $category->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">
                Gambar Kategori
            </label>

            @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}"
                     class="w-32 h-32 object-cover rounded-xl mb-3"
                     alt="Gambar kategori">
            @endif

            <input type="file"
                   name="image"
                   accept="image/jpeg,image/png,image/webp"
                   class="w-full border rounded-xl px-4 py-3">

            <p class="text-xs text-gray-400 mt-2">
                Kosongkan jika tidak ingin mengganti gambar.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <input type="hidden" name="is_active" value="0">

            <input type="checkbox"
                   name="is_active"
                   value="1"
                   @checked(old('is_active', $category->is_active) == 1)
                   class="accent-pink-600 w-4 h-4">

            <label class="text-sm">
                Aktifkan kategori
            </label>
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-xl">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.categories.index') }}"
               class="border px-6 py-3 rounded-xl">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection
