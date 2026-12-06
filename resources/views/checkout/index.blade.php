
@extends('layouts.app')

@section('title', 'Checkout - Lumière Skincare')

@section('content')

<section class="max-w-6xl mx-auto px-6 py-12">

    <h1 class="text-3xl font-semibold text-[#493735] mb-2">
        Checkout
    </h1>

    <p class="text-gray-500 text-sm mb-8">
        Lengkapi informasi berikut untuk menyelesaikan pesanan.
    </p>

    @if ($errors->any())
        <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-10">

        {{-- FORM DATA PEMBELI --}}
        <div class="bg-white border border-[#f1e6e2] rounded-2xl p-6">

            <h2 class="text-xl font-semibold text-[#493735] mb-6">
                Informasi Pembeli
            </h2>

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2">
                        Nama Lengkap
                    </label>
                    <input
                        type="text"
                        name="customer_name"
                        value="{{ old('customer_name') }}"
                        required
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-[#b77e80]"
                        placeholder="Masukkan nama lengkap"
                    >
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2">
                        Nomor HP / WhatsApp
                    </label>
                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone') }}"
                        required
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-[#b77e80]"
                        placeholder="08xxxxxxxxxx"
                    >
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">
                        Alamat Lengkap
                    </label>
                    <textarea
                        name="address"
                        rows="4"
                        required
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-[#b77e80]"
                        placeholder="Masukkan alamat pengiriman"
                    >{{ old('address') }}</textarea>
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#b77e80] hover:bg-[#a86f75] text-white py-4 rounded-full font-semibold transition"
                >
                    Buat Pesanan
                </button>

            </form>
        </div>

        {{-- RINGKASAN PESANAN --}}
        <div class="bg-[#fdf8f6] rounded-2xl p-6 h-fit">

            <h2 class="text-xl font-semibold text-[#493735] mb-6">
                Ringkasan Pesanan
            </h2>

            @php
                $subtotal = 0;
            @endphp

            @foreach ($cart as $productId => $item)

                @php
                    $product = $products->get($productId);

                    if (!$product) {
                        continue;
                    }

                    $quantity = (int) $item['quantity'];
                    $lineTotal = $product->price * $quantity;
                    $subtotal += $lineTotal;
                @endphp

                <div class="flex justify-between gap-4 py-4 border-b border-[#eadbd7]">

                    <div>
                        <p class="font-medium text-[#493735]">
                            {{ $product->name }}
                        </p>
                        <p class="text-sm text-gray-500">
                            {{ $quantity }} x Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <p class="font-semibold text-[#493735] whitespace-nowrap">
                        Rp{{ number_format($lineTotal, 0, ',', '.') }}
                    </p>

                </div>

            @endforeach

            <div class="flex justify-between mt-6 text-lg font-bold text-[#493735]">
                <span>Subtotal</span>
                <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>

            <p class="text-xs text-gray-500 mt-4">
                Diskon produk dan diskon keranjang akan dihitung otomatis saat pesanan diproses.
            </p>

        </div>

    </div>

</section>

@endsection
