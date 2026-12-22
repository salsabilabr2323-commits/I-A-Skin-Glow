@extends('layouts.app')

@section('title', 'Kategori Produk - I & A Skin Glow')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-12">
    <div class="text-center mb-12">
        <p class="text-pink-500 uppercase tracking-widest text-sm mb-3">
            Discover Your Beauty
        </p>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800">
            Kategori Produk
        </h1>
        <p class="text-gray-500 mt-3">
            Temukan produk perawatan kulit sesuai kebutuhanmu.
        </p>
    </div>

    @if($categories->isEmpty())
        <div class="text-center py-16">
            <p class="text-gray-500">Belum ada kategori tersedia.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category->slug) }}"
                   class="group bg-white rounded-2xl overflow-hidden shadow-sm border hover:shadow-lg transition">

                    <div class="h-56 bg-pink-50 overflow-hidden">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}"
                                 alt="{{ $category->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-pink-300">
                                <span class="text-5xl">✿</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-6">
                        <h2 class="text-xl font-semibold text-gray-800 group-hover:text-pink-600">
                            {{ $category->name }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-2">
                            {{ $category->description ?: 'Temukan produk pilihan kami.' }}
                        </p>

                        <p class="text-sm text-pink-600 mt-4">
                            {{ $category->products_count }} Produk →
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>
@endsection
```