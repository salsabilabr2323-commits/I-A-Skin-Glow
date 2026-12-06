
@extends('layouts.admin')

@section('title', 'Kelola Kategori - Lumière')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-12">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <p class="text-pink-500 uppercase tracking-widest text-sm">
                Administration
            </p>

            <h1 class="text-3xl font-bold text-gray-800 mt-2">
                Kelola Kategori
            </h1>

            <p class="text-gray-500 mt-2">
                Cari dan kelola kategori produk Lumière Skincare.
            </p>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="bg-green-50 text-green-700 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- PENCARIAN DAN PENGURUTAN -->
    <form action="{{ route('admin.categories.index') }}"
          method="GET"
          class="bg-white border border-pink-100 rounded-2xl p-5 mb-6">

        <input type="hidden" name="letter" value="{{ $letter }}">

        <div class="flex flex-col md:flex-row gap-3">

            <div class="flex-1">
                <label class="block text-sm font-medium mb-2">
                    Cari Kategori
                </label>

                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari nama kategori..."
                       class="w-full border rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-pink-300">
            </div>

            <div class="md:w-48">
                <label class="block text-sm font-medium mb-2">
                    Urutkan
                </label>

                <select name="sort"
                        class="w-full border rounded-xl px-4 py-3">

                    <option value="asc" @selected($sort === 'asc')>
                        A - Z
                    </option>

                    <option value="desc" @selected($sort === 'desc')>
                        Z - A
                    </option>

                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-xl">
                    Cari
                </button>

                <a href="{{ route('admin.categories.index') }}"
                   class="border px-5 py-3 rounded-xl text-gray-600 hover:bg-gray-50">
                    Reset
                </a>
            </div>

        </div>
    </form>

    <!-- FILTER ALFABET -->
    <div class="bg-white border border-pink-100 rounded-2xl p-5 mb-6">

        <p class="font-medium text-gray-700 mb-4">
            Filter Berdasarkan Huruf
        </p>

        <div class="flex flex-wrap gap-2">

            <a href="{{ route('admin.categories.index', [
                'search' => $search,
                'sort' => $sort
            ]) }}"
               class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-medium
               {{ $letter === '' ? 'bg-pink-600 text-white' : 'bg-pink-50 text-pink-600 hover:bg-pink-100' }}">
                All
            </a>

            @foreach(range('A', 'Z') as $alphabet)

                <a href="{{ route('admin.categories.index', [
                    'search' => $search,
                    'letter' => $alphabet,
                    'sort' => $sort
                ]) }}"
                   class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-medium
                   {{ $letter === $alphabet ? 'bg-pink-600 text-white' : 'bg-pink-50 text-pink-600 hover:bg-pink-100' }}">
                    {{ $alphabet }}
                </a>

            @endforeach

        </div>
    </div>

    <!-- TABEL KATEGORI -->
    <div class="bg-white border border-pink-100 rounded-2xl shadow-sm overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-pink-50 text-gray-700">
                <tr>
                    <th class="p-4">No.</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Slug</th>
                    <th class="p-4">Jumlah Produk</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse($categories as $category)

                    <tr class="hover:bg-pink-50/40">

                        <td class="p-4">
                            {{ $categories->firstItem() + $loop->index }}
                        </td>

                        <td class="p-4 font-medium text-gray-800">
                            {{ $category->name }}
                        </td>

                        <td class="p-4 text-gray-500">
                            {{ $category->slug }}
                        </td>

                        <td class="p-4">
                            {{ $category->products_count }} produk
                        </td>

                        <td class="p-4">
                            @if($category->is_active)
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                    Aktif
                                </span>
                            @else
                                <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5"
                            class="p-10 text-center text-gray-500">

                            Tidak ada kategori yang ditemukan.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $categories->links() }}
    </div>

</div>

@endsection
