@extends('layouts.admin')

@section('title', 'Dashboard Admin - I & A Skin Glow')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-12">

    <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-10">

        <div>
            <p class="text-rose-400 uppercase tracking-widest text-sm">
                Administration
            </p>

            <h1 class="heading-font text-4xl mt-2">
                Dashboard Admin
            </h1>

            <p class="text-gray-500 mt-2">
                Selamat datang di panel pengelolaan  I & A Skin Glow.
            </p>
        </div>

        <a href="{{ route('home') }}"
            class="border border-rose-300 text-rose-400 px-6 py-3 rounded-full hover:bg-rose-400 hover:text-white transition text-center">
            Lihat Website
        </a>

    </div>

    {{-- STATISTIK --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <div class="bg-white border border-rose-100 rounded-2xl p-6">
            <p class="text-gray-500 text-sm">Total Produk</p>
            <h2 class="text-3xl font-bold mt-3">{{ $totalProducts }}</h2>
            <p class="text-xs text-rose-400 mt-2">Produk terdaftar</p>
        </div>

        <div class="bg-white border border-rose-100 rounded-2xl p-6">
            <p class="text-gray-500 text-sm">Total Kategori</p>
            <h2 class="text-3xl font-bold mt-3">{{ $totalCategories }}</h2>
            <p class="text-xs text-rose-400 mt-2">Kategori produk</p>
        </div>

        <div class="bg-white border border-rose-100 rounded-2xl p-6">
            <p class="text-gray-500 text-sm">Total Pesanan</p>
            <h2 class="text-3xl font-bold mt-3">{{ $totalOrders }}</h2>
            <p class="text-xs text-rose-400 mt-2">Seluruh pesanan</p>
        </div>

        <div class="bg-white border border-rose-100 rounded-2xl p-6">
            <p class="text-gray-500 text-sm">Menunggu Konfirmasi</p>
            <h2 class="text-3xl font-bold mt-3 text-orange-500">
                {{ $pendingOrders }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">Pesanan pending</p>
        </div>

        <div class="bg-white border border-rose-100 rounded-2xl p-6">
            <p class="text-gray-500 text-sm">Total Pendapatan</p>
            <h2 class="text-2xl font-bold mt-3 text-rose-500">
                Rp{{ number_format($totalRevenue, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">
                Tidak termasuk pesanan yang sedang atau sudah direfund
            </p>
        </div>

        <div class="bg-white border border-rose-100 rounded-2xl p-6">
            <p class="text-gray-500 text-sm">Refund Diproses</p>
            <h2 class="text-3xl font-bold mt-3 text-amber-600">
                {{ $refundOrders }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">Menunggu konfirmasi refund</p>
        </div>

        <div class="bg-white border border-rose-100 rounded-2xl p-6">
            <p class="text-gray-500 text-sm">Total Diskon</p>
            <h2 class="text-3xl font-bold mt-3">{{ $totalDiscounts }}</h2>
            <p class="text-xs text-rose-400 mt-2">Program diskon terdaftar</p>
        </div>

    </div>

    {{-- MENU ADMIN --}}
    <div class="mt-12">

        <h2 class="heading-font text-2xl mb-6">
            Kelola Toko
        </h2>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

            <a href="{{ route('admin.products.index') }}"
                class="bg-rose-50 rounded-2xl p-6 hover:bg-rose-100 transition">
                <h3 class="font-semibold text-lg">Kelola Produk</h3>
                <p class="text-sm text-gray-500 mt-2">
                    Tambah, edit, dan hapus produk skincare.
                </p>
            </a>

            <a href="{{ route('admin.categories.index') }}"
                class="bg-rose-50 rounded-2xl p-6 hover:bg-rose-100 transition">
                <h3 class="font-semibold text-lg">Kelola Kategori</h3>
                <p class="text-sm text-gray-500 mt-2">
                    Tambah, edit, dan hapus kategori produk.
                </p>
            </a>

            <a href="{{ route('admin.discounts.index') }}"
                class="bg-rose-50 rounded-2xl p-6 hover:bg-rose-100 transition">
                <h3 class="font-semibold text-lg">Kelola Diskon</h3>
                <p class="text-sm text-gray-500 mt-2">
                    Atur diskon produk dan diskon keranjang.
                </p>
            </a>

        </div>

    </div>

    {{-- PESANAN TERBARU --}}
    <div class="mt-12">

        <h2 class="heading-font text-2xl mb-6">
            Pesanan Terbaru
        </h2>

        <div class="bg-white border border-rose-100 rounded-2xl overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-rose-50 text-gray-600">
                    <tr>
                        <th class="p-4">Nomor Pesanan</th>
                        <th class="p-4">Nama Pembeli</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($latestOrders as $order)

                    <tr class="border-t border-rose-50">

                        <td class="p-4 font-semibold">
                            {{ $order->order_number }}
                        </td>

                        <td class="p-4">
                            {{ $order->customer_name }}
                        </td>

                        <td class="p-4">
                            Rp{{ number_format($order->grand_total, 0, ',', '.') }}
                        </td>

                        <td class="p-4">
                            @if($order->refund_status === 'processing')
                                <span class="bg-amber-50 text-amber-700 px-3 py-1 rounded-full text-xs whitespace-nowrap">
                                    Refund Sedang Diproses
                                </span>
                            @elseif($order->refund_status === 'refunded')
                                <span class="bg-purple-50 text-purple-700 px-3 py-1 rounded-full text-xs whitespace-nowrap">
                                    Refund Berhasil
                                </span>
                            @else
                                <span class="bg-orange-50 text-orange-500 px-3 py-1 rounded-full text-xs">
                                    {{ ucfirst($order->status) }}
                                </span>
                            @endif
                        </td>

                        <td class="p-4 text-gray-500">
                            {{ $order->created_at->format('d/m/Y') }}
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-400">
                            Belum ada pesanan.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</section>

@endsection
