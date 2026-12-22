@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#faf7f5] py-6 sm:py-12 px-4 pb-28 md:pb-12">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm p-5 sm:p-8 text-center">

        @if ($order->payment_status === 'paid')
            <div class="text-green-600 text-4xl sm:text-5xl mb-4 sm:mb-5">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                Pembayaran Berhasil!
            </h1>
            <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                Terima kasih! Pembayaran pesanan kamu telah berhasil.
            </p>

        @elseif ($order->payment_status === 'pending')
            <div class="text-yellow-500 text-4xl sm:text-5xl mb-4 sm:mb-5">
                <i class="fa-solid fa-clock"></i>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                Menunggu Pembayaran
            </h1>
            <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                Pesanan kamu sudah dibuat. Silakan selesaikan pembayaran.
            </p>

        @elseif ($order->payment_status === 'expired')
            <div class="text-red-500 text-4xl sm:text-5xl mb-4 sm:mb-5">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                Pembayaran Kedaluwarsa
            </h1>
            <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                Batas waktu pembayaran pesanan ini telah berakhir.
            </p>

        @elseif ($order->payment_status === 'failed')
            <div class="text-red-500 text-4xl sm:text-5xl mb-4 sm:mb-5">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                Pembayaran Gagal
            </h1>
            <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                Pembayaran belum berhasil diproses.
            </p>

        @else
            <div class="text-gray-500 text-4xl sm:text-5xl mb-4 sm:mb-5">
                <i class="fa-solid fa-circle-info"></i>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                Status Pesanan
            </h1>
            <p class="text-sm sm:text-base text-gray-600 leading-relaxed break-words">
                Status pembayaran: {{ $order->payment_status }}
            </p>
        @endif

        <div class="border-t border-gray-200 my-5 sm:my-7"></div>

        <div class="text-left space-y-4 sm:space-y-3">

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-4">
                <span class="text-xs sm:text-sm text-gray-500">Nomor Pesanan</span>
                <span class="font-semibold text-sm sm:text-base text-gray-800 sm:text-right break-all">
                    {{ $order->order_number }}
                </span>
            </div>

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-4">
                <span class="text-xs sm:text-sm text-gray-500">Nama Pelanggan</span>
                <span class="font-semibold text-sm sm:text-base text-gray-800 sm:text-right break-words">
                    {{ $order->customer_name }}
                </span>
            </div>

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-4">
                <span class="text-xs sm:text-sm text-gray-500">Total Pembayaran</span>
                <span class="font-semibold text-sm sm:text-base text-gray-800 sm:text-right">
                    Rp{{ number_format($order->grand_total, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-4">
                <span class="text-xs sm:text-sm text-gray-500">Status Pembayaran</span>
                <span class="font-semibold text-sm sm:text-base text-gray-800 sm:text-right">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>

        </div>

        <a href="{{ route('home') }}"
           class="block sm:inline-block w-full sm:w-auto mt-6 sm:mt-8 bg-[#b77e80] hover:bg-[#a86f75] text-white px-8 py-3.5 sm:py-3 rounded-full font-semibold text-sm sm:text-base transition">
            Kembali ke Beranda
        </a>

    </div>
</div>

@endsection
