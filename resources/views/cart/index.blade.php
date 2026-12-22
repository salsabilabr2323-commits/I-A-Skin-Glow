
@extends('layouts.app')

@section('title', 'Keranjang Belanja -  I & A Skin Glow')

@section('content')

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-14 pb-28 md:pb-14">

    <!-- HEADER -->
    <div class="mb-6 sm:mb-10">
        <p class="text-rose-400 text-sm uppercase tracking-widest">
            Your Shopping Bag
        </p>

        <h1 class="heading-font text-3xl sm:text-4xl mt-2">
            Keranjang Belanja
        </h1>

        <p class="text-gray-500 mt-3">
            Periksa kembali produk pilihanmu sebelum checkout.
        </p>
    </div>

    <!-- PESAN NOTIFIKASI -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-green-50 text-green-700 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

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

    @if(count($cartItems) > 0)

        <div class="grid lg:grid-cols-3 gap-5 sm:gap-10">

            <!-- DAFTAR PRODUK -->
            <div class="lg:col-span-2 space-y-3 sm:space-y-5">

                @foreach($cartItems as $id => $item)

                    @php
                        $product = $item['product'];
                        $quantity = $item['quantity'];
                        $price = $item['price'];
                        $discount = $item['discount'];
                        $lineTotal = $item['line_total'];

                        $finalUnitPrice = $price - ($discount / $quantity);
                    @endphp

                    <div class="bg-white border border-rose-100 rounded-2xl p-3 sm:p-5 flex flex-wrap sm:flex-nowrap items-start gap-3 sm:gap-5">

                        <!-- GAMBAR PRODUK -->
                        <div class="w-24 h-24 sm:w-36 sm:h-36 bg-rose-50 rounded-xl overflow-hidden flex-shrink-0">

                            @if($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    class="w-full h-full object-cover"
                                    alt="{{ $product->name }}"
                                >
                            @else
                                <div class="h-full flex items-center justify-center text-rose-300 text-xs">
                                    No Image
                                </div>
                            @endif

                        </div>

                        <!-- INFORMASI PRODUK -->
                        <div class="flex-1 min-w-0">

                            <p class="text-xs text-rose-400">
                                {{ $product->category->name ?? 'Skincare' }}
                            </p>

                            <h3 class="font-semibold text-base sm:text-lg mt-1 leading-snug break-words">
                                {{ $product->name }}
                            </h3>

                            <!-- HARGA PRODUK -->
                            @if($discount > 0)

                                <div class="mt-2">
                                    <p class="text-xs text-gray-400 line-through">
                                        Rp{{ number_format($price, 0, ',', '.') }}
                                    </p>

                                    <p class="text-rose-500 font-bold">
                                        Rp{{ number_format($finalUnitPrice, 0, ',', '.') }}
                                    </p>

                                    <p class="text-xs text-green-600 mt-1">
                                        Hemat Rp{{ number_format($discount / $quantity, 0, ',', '.') }} / produk
                                    </p>
                                </div>

                            @else

                                <p class="text-rose-500 font-bold mt-2">
                                    Rp{{ number_format($price, 0, ',', '.') }}
                                </p>

                            @endif

                            <!-- INFORMASI STOK -->
                            <p class="text-xs text-gray-400 mt-2">
                                Stok tersedia: {{ $product->stock }}
                            </p>

                            <div class="flex flex-wrap items-center justify-between gap-3 mt-3 sm:mt-5">

                                <!-- UBAH JUMLAH -->
                                <form
                                    action="{{ route('cart.update', $product->id) }}"
                                    method="POST"
                                    class="flex items-center gap-2 flex-wrap"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="number"
                                        name="quantity"
                                        value="{{ $quantity }}"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        required
                                        class="w-16 sm:w-20 border border-rose-200 rounded-lg px-2 sm:px-3 py-2 text-sm sm:text-base focus:outline-none focus:ring-2 focus:ring-rose-300"
                                    >

                                    <button
                                        type="submit"
                                        class="text-sm text-rose-500 hover:text-rose-700"
                                    >
                                        Perbarui
                                    </button>
                                </form>

                                <!-- HAPUS PRODUK -->
                                <form
                                    action="{{ route('cart.destroy', $product->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus produk ini dari keranjang?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="text-sm text-red-400 hover:text-red-600"
                                    >
                                        Hapus
                                    </button>
                                </form>

                            </div>

                        </div>

                        <!-- TOTAL HARGA ITEM -->
                        <div class="w-full sm:w-auto sm:min-w-28 sm:text-right border-t border-rose-100 sm:border-0 pt-2 sm:pt-0 flex sm:block items-center justify-between">

                            <p class="text-xs text-gray-400">
                                Total produk
                            </p>

                            <p class="font-bold text-gray-700 mt-1">
                                Rp{{ number_format($lineTotal, 0, ',', '.') }}
                            </p>

                            @if($discount > 0)
                                <p class="text-xs text-green-600 mt-1">
                                    Hemat Rp{{ number_format($discount, 0, ',', '.') }}
                                </p>
                            @endif

                        </div>

                    </div>

                @endforeach

                <!-- KOSONGKAN KERANJANG -->
                <form
                    action="{{ route('cart.clear') }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin mengosongkan seluruh keranjang?')"
                    class="text-right"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="text-sm text-red-400 hover:text-red-600"
                    >
                        Kosongkan Keranjang
                    </button>
                </form>

            </div>

            <!-- RINGKASAN BELANJA -->
            <div class="lg:col-span-1">

                <div class="bg-rose-50 rounded-2xl p-5 sm:p-7 lg:sticky lg:top-28">

                    <h2 class="heading-font text-xl sm:text-2xl">
                        Ringkasan Belanja
                    </h2>

                    <!-- SUBTOTAL -->
                    <div class="flex justify-between mt-7 text-sm gap-4">
                        <span class="text-gray-500">
                            Subtotal
                        </span>

                        <span class="font-semibold">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- DISKON PRODUK -->
                    <div class="flex justify-between mt-4 text-sm gap-4">
                        <span class="text-gray-500">
                            Diskon Produk
                        </span>

                        <span class="text-green-600">
                            - Rp{{ number_format($productDiscountTotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- DISKON KERANJANG -->
                    <div class="flex justify-between mt-4 text-sm gap-4">
                        <span class="text-gray-500">
                            Diskon Keranjang
                        </span>

                        <span class="text-green-600">
                            - Rp{{ number_format($cartDiscountTotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="border-t border-rose-200 my-6"></div>

                    <!-- TOTAL -->
                    <div class="flex justify-between font-bold gap-4">
                        <span>Total Belanja</span>

                        <span class="text-rose-500 text-right">
                            Rp{{ number_format($grandTotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- CHECKOUT -->
                    <a
                        href="{{ route('checkout.index') }}"
                        class="block text-center mt-5 sm:mt-7 bg-rose-400 text-white py-3.5 sm:py-4 rounded-full hover:bg-rose-500 transition"
                    >
                        Lanjut Checkout
                    </a>

                    <!-- LANJUT BELANJA -->
                    <a
                        href="{{ route('home') }}"
                        class="block text-center mt-4 text-sm text-rose-400 hover:text-rose-600"
                    >
                        ← Lanjut Belanja
                    </a>

                </div>

            </div>

        </div>

    @else

        <!-- KERANJANG KOSONG -->
        <div class="bg-rose-50 rounded-3xl text-center py-14 sm:py-20 px-5 sm:px-6">

            <div class="text-5xl text-rose-300 mb-5">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>

            <h2 class="heading-font text-2xl sm:text-3xl">
                Keranjangmu Masih Kosong
            </h2>

            <p class="text-gray-500 mt-4">
                Yuk, temukan produk skincare favoritmu!
            </p>

            <a
                href="{{ route('home') }}"
                class="inline-block mt-7 bg-rose-400 text-white px-8 py-3 rounded-full hover:bg-rose-500 transition"
            >
                Mulai Belanja
            </a>

        </div>

    @endif

</section>

@endsection
