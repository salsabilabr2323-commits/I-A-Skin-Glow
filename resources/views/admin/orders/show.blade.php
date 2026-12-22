@extends('layouts.admin')

@section('title', 'Detail Pesanan - I & A Skin Glow')

@section('content')
    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-rose-400 hover:text-rose-600">
                    ← Kembali ke Manajemen Pesanan
                </a>

                <h1 class="heading-font text-3xl font-bold mt-3">
                    Detail Pesanan
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Nomor Pesanan: {{ $order->order_number }}
                </p>
            </div>

                    
                @if($order->refund_status === 'processing')
                    <span class="px-4 py-2 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700">
                        Refund Sedang Diproses
                    </span>
                @elseif($order->refund_status === 'refunded')
                    <span class="px-4 py-2 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                        Refund Berhasil
                    </span>
                @else
                    <span class="px-4 py-2 rounded-full text-sm font-semibold
                        {{ $order->status === 'cancelled'
                            ? 'bg-red-100 text-red-600'
                            : ($order->status === 'completed'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-rose-100 text-rose-600') }}">
                        {{
                            [
                                'pending' => 'Menunggu Pembayaran',
                                'confirmed' => 'Perlu Diproses',
                                'processing' => 'Sedang Dikemas',
                                'shipped' => 'Dikirim',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ][$order->status] ?? ucfirst($order->status)
                        }}
                    </span>
        @endif

        </div>


        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif


        {{-- INFORMASI PELANGGAN DAN PEMBAYARAN --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- INFORMASI PELANGGAN --}}
            <div class="lg:col-span-2 bg-white border border-pink-100 rounded-2xl p-6 shadow-sm">

                <h2 class="heading-font text-xl font-semibold mb-5">
                    Informasi Pelanggan
                </h2>

                <div class="grid sm:grid-cols-2 gap-5 text-sm">

                    <div>
                        <p class="text-gray-400 mb-1">Nama Pelanggan</p>
                        <p class="font-semibold">{{ $order->customer_name }}</p>
                    </div>

                    <div>
                        <p class="text-gray-400 mb-1">Nomor Telepon</p>
                        <p class="font-semibold">{{ $order->phone }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-gray-400 mb-1">Alamat Pengiriman</p>
                        <p class="font-semibold">{{ $order->address }}</p>
                    </div>

                    <div>
                        <p class="text-gray-400 mb-1">Tanggal Pesanan</p>
                        <p class="font-semibold">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-400 mb-1">Metode Pembayaran</p>
                        <p class="font-semibold">
                            {{ $order->payment_method ?? '-' }}
                        </p>
                    </div>

                </div>
            </div>


            {{-- STATUS PEMBAYARAN --}}
            <div class="bg-white border border-pink-100 rounded-2xl p-6 shadow-sm">

                <h2 class="heading-font text-xl font-semibold mb-5">
                    Status Pembayaran
                </h2>

                <p class="text-sm text-gray-400 mb-1">Status</p>

                <span class="inline-block px-3 py-2 rounded-full text-sm font-semibold
                        {{ $order->payment_status === 'paid'
        ? 'bg-green-100 text-green-700'
        : ($order->payment_status === 'pending'
            ? 'bg-yellow-100 text-yellow-700'
            : 'bg-red-100 text-red-600') }}">

                    {{
        [
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Lunas',
            'expired' => 'Kedaluwarsa',
            'failed' => 'Gagal',
        ][$order->payment_status] ?? ucfirst($order->payment_status)
                        }}
                </span>

                @if($order->paid_at)
                    <p class="text-sm text-gray-500 mt-4">
                        Dibayar pada:
                        {{ $order->paid_at->format('d M Y, H:i') }}
                    </p>
                @endif

            </div>

        </div>


        {{-- DAFTAR PRODUK --}}
        <div class="bg-white border border-pink-100 rounded-2xl p-6 shadow-sm">

            <h2 class="heading-font text-xl font-semibold mb-5">
                Produk yang Dipesan
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">

                    <thead>
                        <tr class="border-b border-pink-100 text-gray-500">
                            <th class="text-left py-3">Produk</th>
                            <th class="text-center py-3">Jumlah</th>
                            <th class="text-right py-3">Harga Satuan</th>
                            <th class="text-right py-3">Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($order->orderItems as $item)
                            <tr class="border-b border-gray-100">

                                <td class="py-4 font-medium">
                                    {{ $item->product_name }}
                                </td>

                                <td class="py-4 text-center">
                                    {{ $item->quantity }}
                                </td>

                                <td class="py-4 text-right">
                                    Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                                </td>

                                <td class="py-4 text-right font-semibold">
                                    Rp{{ number_format($item->line_total, 0, ',', '.') }}
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>


        {{-- RINGKASAN PEMBAYARAN --}}
        <div class="flex justify-end">

            <div class="bg-white border border-pink-100 rounded-2xl p-6 shadow-sm w-full lg:w-96">

                <h2 class="heading-font text-xl font-semibold mb-5">
                    Ringkasan Pembayaran
                </h2>

                <div class="space-y-3 text-sm">

                    <div class="flex justify-between">
                        <span class="text-gray-500">Subtotal</span>
                        <span>
                            Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Diskon Produk</span>
                        <span>
                            -Rp{{ number_format($order->product_discount_total, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Diskon Keranjang</span>
                        <span>
                            -Rp{{ number_format($order->cart_discount_total, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="border-t border-pink-100 pt-4 flex justify-between font-bold text-base">
                        <span>Total Pembayaran</span>

                        <span class="text-rose-500">
                            Rp{{ number_format($order->grand_total, 0, ',', '.') }}
                        </span>
                    </div>

                </div>

            </div>
        </div>


        {{-- PENGELOLAAN REFUND --}}
        @if($order->payment_status === 'paid')

            <div class="bg-white border border-pink-100 rounded-2xl p-6 shadow-sm">

                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center">
                        <i class="fa-solid fa-rotate-left text-rose-500"></i>
                    </div>

                    <h2 class="font-semibold text-lg text-gray-800">
                        Pengembalian Dana (Refund)
                    </h2>
                </div>

                <p class="text-sm text-gray-500 mb-5">
                    Pengembalian dana dilakukan melalui Midtrans dengan nominal penuh.
                </p>


                {{-- STATUS REFUND --}}
                @if($order->refund_status)

                    <div class="mb-5 p-4 rounded-xl
                                    {{ $order->refund_status === 'refunded'
                        ? 'bg-green-50 border border-green-200'
                        : ($order->refund_status === 'processing'
                            ? 'bg-yellow-50 border border-yellow-200'
                            : 'bg-red-50 border border-red-200') }}">

                        <p class="text-sm font-semibold">

                            Status Refund:

                            @if($order->refund_status === 'processing')
                                <span class="text-yellow-700">
                                    Sedang Diproses
                                </span>

                            @elseif($order->refund_status === 'refunded')
                                <span class="text-green-700">
                                    Berhasil Dikonfirmasi
                                </span>

                            @else
                                <span class="text-red-700">
                                    {{ ucfirst($order->refund_status) }}
                                </span>
                            @endif

                        </p>

                        @if($order->refund_reason)
                            <p class="text-sm text-gray-600 mt-2">
                                Alasan: {{ $order->refund_reason }}
                            </p>
                        @endif

                        @if($order->refund_requested_at)
                            <p class="text-xs text-gray-500 mt-2">
                                Diajukan:
                                {{ $order->refund_requested_at->format('d M Y, H:i') }}
                            </p>
                        @endif

                        @if($order->refunded_at)
                            <p class="text-xs text-green-700 mt-2">
                                Dikonfirmasi:
                                {{ $order->refunded_at->format('d M Y, H:i') }}
                            </p>
                        @endif

                    </div>

                @endif


                {{-- FORM PENGAJUAN REFUND --}}
                @if(!$order->refund_status)

                    <div class="mb-5">

                        <p class="text-sm text-gray-500">
                            Nominal pengembalian dana
                        </p>

                        <p class="text-2xl font-bold text-rose-500 mt-1">
                            Rp{{ number_format($order->grand_total, 0, ',', '.') }}
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Full refund (seluruh nominal pembayaran).
                        </p>

                    </div>

                    <form action="{{ route('admin.orders.refund', $order) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin mengajukan full refund sebesar Rp{{ number_format($order->grand_total, 0, ',', '.') }}?')">

                        @csrf

                        <div class="mb-4">

                            <label for="refund_reason" class="block text-sm font-medium text-gray-700 mb-2">

                                Alasan Refund
                                <span class="text-red-500">*</span>

                            </label>

                            <textarea name="refund_reason" id="refund_reason" rows="3" required minlength="5" maxlength="255"
                                class="w-full border border-gray-300 rounded-xl p-3 text-sm focus:ring-2 focus:ring-rose-300 focus:border-rose-400"
                                placeholder="Tuliskan alasan pengembalian dana...">{{ old('refund_reason') }}</textarea>

                        </div>

                        <button type="submit"
                            class="px-5 py-3 bg-rose-500 hover:bg-rose-600 text-white rounded-xl text-sm font-semibold transition">

                            <i class="fa-solid fa-rotate-left mr-2"></i>
                            Ajukan Full Refund

                        </button>

                    </form>


                @elseif($order->refund_status === 'processing')

                    <p class="text-sm text-yellow-700">
                        <i class="fa-solid fa-clock mr-1"></i>
                        Permintaan refund sedang diproses. Jangan mengajukan refund ulang.
                    </p>


                @elseif($order->refund_status === 'refunded')

                    <p class="text-sm text-green-700 font-medium">
                        <i class="fa-solid fa-circle-check mr-1"></i>
                        Pengembalian dana telah dikonfirmasi.
                    </p>

                @endif

            </div>

        @endif


        {{-- PENGELOLAAN PESANAN --}}
        @if(
                $order->payment_status === 'paid' &&
                !$order->refund_status &&
                in_array($order->status, ['confirmed', 'processing', 'shipped', 'completed'], true)
            )

            @php
                $statusLabels = [
                    'confirmed' => 'Perlu Diproses',
                    'processing' => 'Sedang Dikemas',
                    'shipped' => 'Dikirim',
                    'completed' => 'Selesai',
                ];
            @endphp

            <div class="bg-white border border-rose-100 rounded-2xl p-6 shadow-sm">

                <h2 class="font-semibold text-lg text-gray-800">
                    Pengelolaan Pesanan
                </h2>

                <p class="text-sm text-gray-500 mt-2 mb-5">
                    Pilih status pesanan yang ingin diterapkan.
                </p>

                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin mengubah status pesanan?')">

                    @csrf
                    @method('PATCH')

                    <div class="mb-5">

                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            Status Pesanan
                        </label>

                        <select name="status" id="status" required
                            class="w-full border border-gray-300 rounded-xl p-3 text-sm focus:ring-2 focus:ring-rose-300 focus:border-rose-400">

                            @foreach($statusLabels as $value => $label)
                                <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach

                        </select>

                        <p class="text-xs text-gray-400 mt-2">
                            Status saat ini:
                            {{ $statusLabels[$order->status] }}
                        </p>

                    </div>

                    <button type="submit"
                        class="px-6 py-3 bg-[#b77e80] hover:bg-[#a86f75] text-white rounded-xl text-sm font-semibold transition">

                        <i class="fa-solid fa-floppy-disk mr-2"></i>
                        Simpan Perubahan

                    </button>

                </form>

            </div>

        @endif


        {{-- PEMBATALAN PESANAN BELUM DIBAYAR --}}
        @if(
                $order->status === 'pending' &&
                $order->payment_status === 'pending'
            )

            <div class="bg-white border border-red-100 rounded-2xl p-6 shadow-sm">

                <h2 class="font-semibold text-lg text-gray-800">
                    Tindakan Admin
                </h2>

                <p class="text-sm text-gray-500 mt-2 mb-5">
                    Admin dapat membatalkan pesanan yang belum dibayar.
                    Pembatalan wajib disertai alasan.
                </p>

                <form action="{{ route('admin.orders.cancel', $order) }}" method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pesanan ini?')">

                    @csrf
                    @method('PATCH')

                    <div class="mb-4">

                        <label for="cancellation_reason" class="block text-sm font-medium text-gray-700 mb-2">

                            Alasan Pembatalan
                            <span class="text-red-500">*</span>

                        </label>

                        <textarea name="cancellation_reason" id="cancellation_reason" rows="3" required maxlength="1000"
                            class="w-full border border-gray-300 rounded-xl p-3 text-sm focus:ring-2 focus:ring-rose-300 focus:border-rose-400"
                            placeholder="Tuliskan alasan pembatalan pesanan...">{{ old('cancellation_reason') }}</textarea>

                        @error('cancellation_reason')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <button type="submit"
                        class="px-5 py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-semibold transition">

                        <i class="fa-solid fa-ban mr-2"></i>
                        Batalkan Pesanan

                    </button>

                </form>

            </div>

        @endif


        {{-- INFORMASI PEMBATALAN --}}
        @if($order->status === 'cancelled' && $order->cancellation_reason)

            <div class="bg-red-50 border border-red-100 rounded-2xl p-6">

                <h2 class="font-semibold text-lg text-red-700">
                    Informasi Pembatalan
                </h2>

                <p class="text-sm text-gray-700 mt-2">
                    Alasan: {{ $order->cancellation_reason }}
                </p>

            </div>

        @endif

    </div>
@endsection