
@extends('layouts.admin')

@section('title', 'Kelola Produk - Lumière')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h1 class="heading-font text-3xl font-bold text-gray-800">
                Kelola Produk
            </h1>
            <p class="text-gray-500 mt-2">
                Kelola seluruh produk Lumière Skincare.
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="bg-rose-400 hover:bg-rose-500 text-white px-6 py-3 rounded-xl">
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-pink-100 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-rose-50 text-gray-600">
                <tr>
                    <th class="px-6 py-4">No.</th>
                    <th class="px-6 py-4">Nama Produk</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4">Stok</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($products as $product)
                    <tr>
                        <td class="px-6 py-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-4 font-semibold">
                            {{ $product->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $product->category->name ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $product->stock }}
                        </td>

                        <td class="px-6 py-4">
                            @if($product->is_active)
                                <span class="text-green-600">Aktif</span>
                            @else
                                <span class="text-red-500">Nonaktif</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex gap-3">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="text-blue-600 hover:underline">
                                    Edit
                                </a>

                                <form action="{{ route('admin.products.destroy', $product) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-500 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                            Belum ada produk. Silakan tambahkan produk pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>

</div>
@endsection
