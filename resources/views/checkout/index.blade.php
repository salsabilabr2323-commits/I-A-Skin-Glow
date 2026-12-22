@extends('layouts.app')

@section('title', 'Checkout - I & A Skin Glow')

@section('content')

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-12 pb-28 md:pb-12">

    <div class="mb-6 sm:mb-8">
        <p class="text-xs sm:text-sm uppercase tracking-widest text-[#b77e80] mb-2">
            Secure Checkout
        </p>

        <h1 class="text-2xl sm:text-3xl font-semibold text-[#493735] mb-2">
            Checkout
        </h1>

        <p class="text-gray-500 text-sm">
            Lengkapi informasi berikut untuk menyelesaikan pesanan.
        </p>
    </div>

    {{-- PESAN ERROR --}}
    @if(session('error'))
        <div class="bg-red-50 text-red-600 p-3 sm:p-4 rounded-xl mb-5 sm:mb-6 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 text-red-600 p-3 sm:p-4 rounded-xl mb-5 sm:mb-6 text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-5 sm:gap-10 items-start">

        {{-- FORM DATA PEMBELI --}}
        <div class="bg-white border border-[#f1e6e2] rounded-2xl p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-semibold text-[#493735] mb-5 sm:mb-6">
                Informasi Pembeli
            </h2>

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="mb-4 sm:mb-5">
                    <label class="block text-sm font-medium mb-2 text-[#493735]">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="customer_name"
                        value="{{ old('customer_name', auth()->user()->name) }}"
                        required
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm sm:text-base focus:outline-none focus:border-[#b77e80] focus:ring-2 focus:ring-[#b77e80]/20"
                        placeholder="Masukkan nama lengkap">
                </div>

                <div class="mb-4 sm:mb-5">
                    <label class="block text-sm font-medium mb-2 text-[#493735]">
                        Nomor HP / WhatsApp
                    </label>

                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone') }}"
                        required
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm sm:text-base focus:outline-none focus:border-[#b77e80] focus:ring-2 focus:ring-[#b77e80]/20"
                        placeholder="08xxxxxxxxxx">
                </div>

                <div class="mb-5 sm:mb-6">
                    <label class="block text-sm font-medium mb-2 text-[#493735]">
                        Alamat Lengkap
                    </label>

                    <textarea
                        name="address"
                        rows="4"
                        required
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm sm:text-base focus:outline-none focus:border-[#b77e80] focus:ring-2 focus:ring-[#b77e80]/20 resize-y"
                        placeholder="Masukkan alamat pengiriman">{{ old('address') }}</textarea>
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#b77e80] hover:bg-[#a86f75] text-white py-3.5 sm:py-4 rounded-full font-semibold text-sm sm:text-base transition">
                    Buat Pesanan
                </button>
            </form>
        </div>

        {{-- RINGKASAN PESANAN --}}
        <div class="bg-[#fdf8f6] border border-[#f1e6e2] rounded-2xl p-4 sm:p-6 h-fit md:sticky md:top-28">

            <div class="flex items-center justify-between gap-3 mb-4 sm:mb-6">
                <h2 class="text-lg sm:text-xl font-semibold text-[#493735]">
                    Ringkasan Pesanan
                </h2>

                <span class="text-xs text-[#b77e80] bg-white px-3 py-1.5 rounded-full">
                    {{ count($cartItems) }} produk
                </span>
            </div>

            @forelse($cartItems as $item)

                <div class="flex justify-between items-start gap-3 py-3 sm:py-4 border-b border-[#eadbd7]">

                    <div class="min-w-0">
                        <p class="font-medium text-sm sm:text-base text-[#493735] break-words">
                            {{ $item['product']->name }}
                        </p>

                        <p class="text-xs sm:text-sm text-gray-500 mt-1">
                            {{ $item['quantity'] }} x
                            Rp{{ number_format($item['price'], 0, ',', '.') }}
                        </p>

                        @if($item['discount'] > 0)
                            <p class="text-xs text-green-600 mt-1">
                                Diskon: Rp{{ number_format($item['discount'], 0, ',', '.') }}
                            </p>
                        @endif
                    </div>

                    <div class="text-right flex-shrink-0">
                        <p class="font-semibold text-sm sm:text-base text-[#493735] whitespace-nowrap">
                            Rp{{ number_format($item['line_total'], 0, ',', '.') }}
                        </p>
                    </div>

                </div>

            @empty

                <p class="text-gray-500 text-sm">
                    Keranjang belanja kosong.
                </p>

            @endforelse

            {{-- PERHITUNGAN --}}
            <div class="space-y-3 sm:space-y-4 mt-5 sm:mt-6">

                <div class="flex justify-between text-sm gap-3">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-medium text-right">
                        Rp{{ number_format($subtotal, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between text-sm gap-3">
                    <span class="text-gray-500">Diskon Produk</span>
                    <span class="text-green-600 text-right">
                        - Rp{{ number_format($productDiscountTotal, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between text-sm gap-3">
                    <span class="text-gray-500">Diskon Keranjang</span>
                    <span class="text-green-600 text-right">
                        - Rp{{ number_format($cartDiscountTotal, 0, ',', '.') }}
                    </span>
                </div>

                <div class="border-t border-[#eadbd7] pt-4 sm:pt-5 flex justify-between items-start gap-3 text-base sm:text-lg font-bold text-[#493735]">
                    <span>Total Belanja</span>

                    <span class="text-[#b77e80] text-right whitespace-nowrap">
                        Rp{{ number_format($grandTotal, 0, ',', '.') }}
                    </span>
                </div>

            </div>

            <a href="{{ route('cart.index') }}"
                class="block text-center mt-5 sm:mt-6 text-sm text-[#b77e80] hover:text-[#a86f75] py-2">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                Kembali ke Keranjang
            </a>

        </div>

    </div>

</section>

@endsection
