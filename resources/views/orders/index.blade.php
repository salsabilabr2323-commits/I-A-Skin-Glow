@extends('layouts.app')

@section('title', 'Pesanan Saya - I & A Skin Glow')

@section('content')

@php
$tabs = [
'belum-bayar' => 'Belum Bayar',
'dikemas' => 'Dikemas',
'dikirim' => 'Dikirim',
'selesai' => 'Selesai',
'dibatalkan' => 'Dibatalkan',
];
@endphp

<section class="bg-[#fffdfb] min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-5 md:px-8">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <p class="text-xs tracking-[3px] text-[#b77e80] uppercase mb-2">
                    Account
                </p>

                <h2 class="heading-font text-3xl md:text-4xl font-bold text-[#493735]">
                    Pesanan Saya
                </h2>

                <p class="text-sm text-gray-500 mt-2">
                    Pantau status pesanan dan riwayat belanja kamu.
                </p>
            </div>

            <a href="{{ route('home') }}"
                class="inline-flex items-center justify-center gap-2 border border-[#b77e80] text-[#8f5c62] px-5 py-3 rounded-lg text-sm hover:bg-[#a86f75] hover:text-white transition">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Beranda
            </a>
        </div>

        {{-- TAB STATUS --}}
        <div class="bg-white rounded-xl border border-[#f0e4e0] shadow-sm mb-7 overflow-x-auto">
            <div class="flex min-w-max">
                @foreach ($tabs as $key => $label)
                <a href="{{ route('orders.index', ['tab' => $key]) }}"
                    class="px-6 py-5 text-sm font-semibold border-b-2 transition
                        {{ $tab === $key
                            ? 'border-[#a86f75] text-[#a86f75] bg-[#fff9f7]'
                            : 'border-transparent text-gray-500 hover:text-[#a86f75] hover:bg-[#fffaf9]' }}">
                    {{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- DAFTAR PESANAN --}}
        <div class="space-y-5">

            @forelse ($orders as $order)

            <div class="bg-white border border-[#f0e4e0] rounded-xl shadow-sm overflow-hidden">

                {{-- HEADER PESANAN --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-[#f3eae7]">

                    <div>
                        <p class="text-xs text-gray-400 mb-1">
                            Nomor Pesanan
                        </p>

                        <p class="font-bold text-[#493735]">
                            {{ $order->order_number }}
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center px-4 py-2 rounded-full text-xs font-semibold
                            {{ $tab === 'belum-bayar' ? 'bg-yellow-50 text-yellow-700' : '' }}
                            {{ $tab === 'dikemas' ? 'bg-blue-50 text-blue-700' : '' }}
                            {{ $tab === 'dikirim' ? 'bg-purple-50 text-purple-700' : '' }}
                            {{ $tab === 'selesai' ? 'bg-green-50 text-green-700' : '' }}
                            {{ $tab === 'dibatalkan' ? 'bg-red-50 text-red-700' : '' }}">

                        @switch($tab)
                        @case('belum-bayar')
                        Menunggu Pembayaran
                        @break
                        @case('dikemas')
                        Sedang Dikemas
                        @break
                        @case('dikirim')
                        Sedang Dikirim
                        @break
                        @case('selesai')
                        Pesanan Selesai
                        @break
                        @case('dibatalkan')
                        Dibatalkan
                        @break
                        @endswitch
                    </span>
                </div>

                {{-- PRODUK --}}
                <div class="p-5">

                    @foreach ($order->orderItems as $item)

                    <div class="flex items-center gap-4 py-2">

                        @if ($item->product && $item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}"
                            alt="{{ $item->product_name }}"
                            class="w-20 h-20 object-cover rounded-lg border border-[#f0e4e0]">
                        @else
                        <div class="w-20 h-20 rounded-lg bg-[#faf3f1] flex items-center justify-center text-[#b77e80]">
                            <i class="fa-regular fa-image text-2xl"></i>
                        </div>
                        @endif

                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-[#493735]">
                                {{ $item->product_name }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Jumlah: {{ $item->quantity }}
                            </p>

                            <p class="text-sm font-medium text-[#8f5c62] mt-1">
                                Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                            </p>
                        </div>

                    </div>

                    @endforeach

                </div>

                {{-- TOTAL DAN TOMBOL --}}
                <div class="px-5 py-4 bg-[#fffaf9] border-t border-[#f3eae7]">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                        <div>
                            <p class="text-xs text-gray-500">
                                Total Pembayaran
                            </p>

                            <p class="text-xl font-bold text-[#a86f75] mt-1">
                                Rp{{ number_format($order->grand_total, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex gap-3">


                            @if ($tab === 'belum-bayar')
                            <a href="{{ route('payment.show', $order->id) }}"
                                class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-[#a86f75] text-white text-sm font-semibold hover:bg-[#8f5c62] transition">
                                Bayar Sekarang
                            </a>

                            <form action="{{ route('orders.cancel', $order->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                @csrf

                                <button type="submit"
                                    class="inline-flex items-center justify-center px-6 py-3 rounded-lg border border-red-300 text-red-600 text-sm font-semibold hover:bg-red-50 transition">
                                    Batalkan Pesanan
                                </button>
                            </form>

                            @elseif ($tab === 'selesai')
                            <span class="inline-flex items-center gap-2 text-sm text-green-700 font-medium">
                                <i class="fa-solid fa-circle-check"></i>
                                Pesanan Selesai
                            </span>
                            @endif


                        </div>

                    </div>

                </div>

            </div>

            @empty

            {{-- KETIKA BELUM ADA PESANAN --}}
            <div class="bg-white border border-[#f0e4e0] rounded-xl text-center px-6 py-16">

                <div class="w-20 h-20 rounded-full bg-[#fbefed] flex items-center justify-center mx-auto mb-5">
                    <i class="fa-solid fa-bag-shopping text-3xl text-[#b77e80]"></i>
                </div>

                <h3 class="heading-font text-2xl font-bold text-[#493735]">
                    Belum Ada Pesanan
                </h3>

                <p class="text-sm text-gray-500 mt-2 mb-6">
                    Belum ada pesanan pada kategori ini.
                </p>

                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-[#a86f75] text-white text-sm font-semibold hover:bg-[#8f5c62] transition">
                    Mulai Belanja
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if ($orders->hasPages())
        <div class="mt-7">
            {{ $orders->links() }}
        </div>
        @endif

    </div>
</section>

@endsection