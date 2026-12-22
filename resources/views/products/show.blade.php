
@extends('layouts.app')

@section('title', $product->name . ' - Lumière Skincare')

@section('content')

@php
    $discount = $product->discount;

    $discountActive = $discount
        && $discount->is_active
        && $discount->scope === 'product'
        && (!$discount->start_date || $discount->start_date <= today()->toDateString())
        && (!$discount->end_date || $discount->end_date >= today()->toDateString());

    $finalPrice = $product->price;

    if ($discountActive) {
        if ($discount->type === 'percentage') {
            $finalPrice = $product->price - ($product->price * $discount->value / 100);
        } else {
            $finalPrice = $product->price - $discount->value;
        }

        $finalPrice = max(0, $finalPrice);
    }
@endphp

<section class="max-w-7xl mx-auto px-6 py-12">

    {{-- PESAN ERROR --}}
    @if(session('error'))
        <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-600 border border-red-200">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-600 border border-red-200">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- BREADCRUMB --}}
    <div class="text-sm text-gray-400 mb-8">
        <a href="{{ route('home') }}" class="hover:text-[#b77e80]">
            Beranda
        </a>

        <span class="mx-2">/</span>

        <a href="{{ route('home') }}#produk" class="hover:text-[#b77e80]">
            Produk
        </a>

        <span class="mx-2">/</span>

        <span class="text-[#493735]">{{ $product->name }}</span>
    </div>

    <div class="grid md:grid-cols-2 gap-10 lg:gap-16 items-start">

        {{-- GAMBAR PRODUK --}}
        <div class="relative bg-[#f9eee9] rounded-3xl overflow-hidden">

            @if($discountActive)
                <span class="absolute top-5 left-5 z-10 bg-[#b77e80] text-white text-xs px-4 py-2 rounded-full">
                    PROMO
                </span>
            @endif

            @if($product->image)
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="w-full aspect-square object-cover">
            @else
                <div class="aspect-square flex items-center justify-center text-[#b77e80]">
                    <i class="fa-solid fa-spa text-6xl"></i>
                </div>
            @endif

        </div>

        {{-- INFORMASI PRODUK --}}
        <div class="py-2">

            <p class="text-xs uppercase tracking-[0.25em] text-[#b77e80]">
                {{ $product->category->name ?? 'Skincare' }}
            </p>

            <h1 class="text-3xl md:text-4xl font-semibold text-[#493735] mt-4">
                {{ $product->name }}
            </h1>

            {{-- HARGA --}}
            <div class="mt-6">

                @if($discountActive)
                    <p class="text-sm text-gray-400 line-through">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <p class="text-3xl font-bold text-[#b77e80] mt-1">
                        Rp{{ number_format($finalPrice, 0, ',', '.') }}
                    </p>
                @else
                    <p class="text-3xl font-bold text-[#b77e80]">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </p>
                @endif

            </div>

            {{-- DESKRIPSI --}}
            <div class="border-y border-[#f1e6e2] py-6 mt-7">

                <h2 class="text-sm font-semibold text-[#493735] mb-3">
                    Deskripsi Produk
                </h2>

                <p class="text-sm text-gray-500 leading-7">
                    {{ $product->description ?? 'Belum ada deskripsi untuk produk ini.' }}
                </p>

                <div class="mt-6 flex items-center justify-between text-sm">

                    <span class="text-gray-500">Ketersediaan</span>

                    @if($product->stock > 0)
                        <span class="text-green-600 font-semibold">
                            <i class="fa-solid fa-circle-check mr-1"></i>
                            Tersedia
                        </span>
                    @else
                        <span class="text-red-500 font-semibold">
                            Stok Habis
                        </span>
                    @endif

                </div>

                <p class="text-sm text-gray-500 mt-3">
                    Stok tersedia: {{ $product->stock }}
                </p>

            </div>

            {{-- TAMBAH KE KERANJANG --}}
            @if($product->stock > 0)

                @auth

                    @if(!auth()->user()->is_admin)

                        <form
                            action="{{ route('cart.store', $product->id) }}"
                            method="POST"
                            class="mt-7">

                            @csrf

                            <label class="block text-sm font-semibold text-[#493735] mb-3">
                                Jumlah Produk
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                value="1"
                                min="1"
                                max="{{ $product->stock }}"
                                required
                                class="w-28 border border-[#eadbd7] rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b8b3]">

                            <button
                                type="submit"
                                class="w-full mt-5 bg-[#b77e80] hover:bg-[#a86f75] text-white py-4 rounded-full text-sm font-semibold transition">

                                <i class="fa-solid fa-bag-shopping mr-2"></i>
                                Add cart

                            </button>

                        </form>

                    @else

                        <button
                            type="button"
                            disabled
                            class="w-full mt-7 bg-gray-300 text-white py-4 rounded-full cursor-not-allowed">

                            Khusus Customer

                        </button>

                    @endif

                @else

                    <a
                        href="{{ route('customer.login') }}"
                        class="block text-center mt-7 bg-[#b77e80] hover:bg-[#a86f75] text-white py-4 rounded-full text-sm font-semibold transition">

                        <i class="fa-solid fa-user mr-2"></i>
                        Masuk untuk Belanja

                    </a>

                @endauth

            @else

                <button
                    type="button"
                    disabled
                    class="w-full mt-7 bg-gray-300 text-white py-4 rounded-full cursor-not-allowed">

                    Stok Habis

                </button>

            @endif

            {{-- KEMBALI KE PRODUK --}}
            <a
                href="{{ route('home') }}#produk"
                class="block text-center mt-6 text-sm text-[#b77e80] hover:text-[#a86f75]">

                <i class="fa-solid fa-arrow-left mr-2"></i>
                Kembali ke Produk

            </a>

        </div>

    </div>

</section>

@endsection
