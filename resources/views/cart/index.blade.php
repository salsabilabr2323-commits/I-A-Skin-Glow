
@extends('layouts.app')

@section('title', 'Keranjang Belanja - Lumière Skincare')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-14">

    <div class="mb-10">
        <p class="text-rose-400 text-sm uppercase tracking-widest">
            Your Shopping Bag
        </p>
        <h1 class="heading-font text-4xl mt-2">
            Keranjang Belanja
        </h1>
        <p class="text-gray-500 mt-3">
            Periksa kembali produk pilihanmu sebelum checkout.
        </p>
    </div>

    @php
        $subtotal = 0;
    @endphp

    @if(count($cart) > 0)

        <div class="grid lg:grid-cols-3 gap-10">

            <!-- DAFTAR PRODUK -->
            <div class="lg:col-span-2 space-y-5">

                @foreach($cart as $id => $item)

                    @php
                        $product = $products->get($id);
                    @endphp

                    @if($product)

                        @php
                            $quantity = $item['quantity'];
                            $lineTotal = $product->price * $quantity;
                            $subtotal += $lineTotal;
                        @endphp

                        <div class="bg-white border border-rose-100 rounded-2xl p-5 flex flex-col sm:flex-row gap-5">

                            <!-- GAMBAR -->
                            <div class="w-full sm:w-36 h-36 bg-rose-50 rounded-xl overflow-hidden flex-shrink-0">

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

                            <!-- INFORMASI -->
                            <div class="flex-1">

                                <p class="text-xs text-rose-400">
                                    {{ $product->category->name ?? 'Skincare' }}
                                </p>

                                <h3 class="font-semibold text-lg mt-1">
                                    {{ $product->name }}
                                </h3>

                                <p class="text-rose-500 font-bold mt-2">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </p>

                                <div class="flex flex-wrap items-center justify-between gap-4 mt-5">

                                    <!-- UBAH JUMLAH -->
                                    <form
                                        action="{{ route('cart.update', $product->id) }}"
                                        method="POST"
                                        class="flex items-center gap-2"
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
                                            class="w-20 border border-rose-200 rounded-lg px-3 py-2"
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

                            <!-- TOTAL ITEM -->
                            <div class="sm:text-right">
                                <p class="text-xs text-gray-400">
                                    Total
                                </p>

                                <p class="font-bold text-gray-700 mt-1">
                                    Rp{{ number_format($lineTotal, 0, ',', '.') }}
                                </p>
                            </div>

                        </div>

                    @endif

                @endforeach

            </div>

            <!-- RINGKASAN BELANJA -->
            <div class="lg:col-span-1">

                <div class="bg-rose-50 rounded-2xl p-7 sticky top-28">

                    <h2 class="heading-font text-2xl">
                        Ringkasan Belanja
                    </h2>

                    <div class="flex justify-between mt-7 text-sm">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-semibold">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between mt-4 text-sm">
                        <span class="text-gray-500">Diskon</span>
                        <span class="text-rose-400">
                            Dihitung saat checkout
                        </span>
                    </div>

                    <div class="border-t border-rose-200 my-6"></div>

                    <div class="flex justify-between font-bold">
                        <span>Total sementara</span>
                        <span class="text-rose-500">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <a
                        href="{{ route('checkout.index') }}"
                        class="block text-center mt-7 bg-rose-400 text-white py-4 rounded-full hover:bg-rose-500 transition"
                    >
                        Lanjut Checkout
                    </a>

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

        <div class="bg-rose-50 rounded-3xl text-center py-20 px-6">

            <h2 class="heading-font text-3xl">
                Keranjangmu Masih Kosong
            </h2>

            <p class="text-gray-500 mt-4">
                Yuk, temukan produk skincare favoritmu!
            </p>

            <a
                href="{{ route('home') }}"
                class="inline-block mt-7 bg-rose-400 text-white px-8 py-3 rounded-full hover:bg-rose-500"
            >
                Mulai Belanja
            </a>

        </div>

    @endif

</section>

@endsection
