
@extends('layouts.admin')

@section('title', 'Kelola Diskon - Lumière')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Kelola Diskon
            </h1>
            <p class="text-gray-500 mt-2">
                Atur promo dan potongan harga Lumière Skincare.
            </p>
        </div>

        <a href="{{ route('admin.discounts.create') }}"
           class="bg-rose-400 hover:bg-rose-500 text-white px-6 py-3 rounded-xl">
            + Tambah Diskon
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-pink-100 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-rose-50 text-gray-600">
                <tr>
                    <th class="px-6 py-4">No.</th>
                    <th class="px-6 py-4">Nama Diskon</th>
                    <th class="px-6 py-4">Jenis Promo</th>
                    <th class="px-6 py-4">Nilai Diskon</th>
                    <th class="px-6 py-4">Minimal Belanja</th>
                    <th class="px-6 py-4">Periode</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($discounts as $discount)
                    <tr>
                        <td class="px-6 py-4">
                            {{ $discounts->firstItem() + $loop->index }}
                        </td>

                        <td class="px-6 py-4 font-semibold">
                            {{ $discount->name }}
                        </td>

                        <td class="px-6 py-4">
                            @if($discount->scope === 'product')
                                <span class="text-blue-600">Diskon Produk</span>
                            @else
                                <span class="text-purple-600">Diskon Keranjang</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if($discount->type === 'percentage')
                                {{ number_format($discount->value, 0, ',', '.') }}%
                            @else
                                Rp{{ number_format($discount->value, 0, ',', '.') }}
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            Rp{{ number_format($discount->min_purchase, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $discount->start_date ? \Carbon\Carbon::parse($discount->start_date)->format('d/m/Y') : '-' }}
                            -
                            {{ $discount->end_date ? \Carbon\Carbon::parse($discount->end_date)->format('d/m/Y') : '-' }}
                        </td>

                        <td class="px-6 py-4">
                            @if($discount->is_active)
                                <span class="text-green-600">Aktif</span>
                            @else
                                <span class="text-red-500">Nonaktif</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex gap-3">
                                <a href="{{ route('admin.discounts.edit', $discount) }}"
                                   class="text-blue-600 hover:underline">
                                    Edit
                                </a>

                                <form action="{{ route('admin.discounts.destroy', $discount) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus diskon ini?')">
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
                        <td colspan="8" class="px-6 py-12 text-center text-gray-400">
                            Belum ada diskon. Silakan tambahkan diskon pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $discounts->links() }}
    </div>

</div>
@endsection
