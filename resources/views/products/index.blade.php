@extends('layouts.app')

@section('title', 'Lumière Skincare - Beauty Begins With You')

@section('content')

@if(!isset($category) && !($isShop ?? false))

{{-- ================= HERO BANNER ================= --}}
<section class="bg-[#f9eee9] relative overflow-hidden">

    @if($banners->isNotEmpty())
    <div id="bannerCarousel">

        @foreach($banners as $index => $banner)
        <div class="banner-slide {{ $index === 0 ? '' : 'hidden' }}">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-12 md:py-16">
                <div class="grid md:grid-cols-2 gap-6 sm:gap-8 md:gap-10 items-center">

                    <div class="order-2 md:order-1">
                        <p class="text-[10px] sm:text-xs tracking-[3px] sm:tracking-[4px] uppercase text-[#b77e80] mb-3 sm:mb-5">
                            Discover Your Natural Beauty
                        </p>

                        <h1 class="heading-font text-3xl sm:text-4xl md:text-6xl text-[#493735] leading-tight mb-3 sm:mb-5">
                            {{ $banner->title }}
                        </h1>

                        @if($banner->subtitle)
                        <p class="text-sm sm:text-base text-gray-600 leading-relaxed mb-5 sm:mb-8 max-w-lg">
                            {{ $banner->subtitle }}
                        </p>
                        @endif

                        @if($banner->button_text && $banner->button_link)
                        <a href="{{ $banner->button_link }}"
                            class="inline-block bg-[#b77e80] hover:bg-[#a86f75] text-white px-7 sm:px-8 py-3 rounded-full text-sm transition">
                            {{ $banner->button_text }}
                        </a>
                        @endif
                    </div>

                    <div class="order-1 md:order-2">
                        <img
                            src="{{ asset('storage/' . $banner->image) }}"
                            alt="{{ $banner->title }}"
                            class="w-full h-48 sm:h-64 md:h-[420px] object-cover rounded-2xl sm:rounded-3xl shadow-lg">
                    </div>

                </div>
            </div>

        </div>
        @endforeach

        @if($banners->count() > 1)
        <button id="prevBanner" type="button"
            class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white w-8 h-8 sm:w-10 sm:h-10 rounded-full shadow">
            &#10094;
        </button>

        <button id="nextBanner" type="button"
            class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white w-8 h-8 sm:w-10 sm:h-10 rounded-full shadow">
            &#10095;
        </button>

        <div class="absolute bottom-5 left-0 right-0 flex justify-center gap-2">
            @foreach($banners as $index => $banner)
            <button type="button"
                class="banner-dot w-2.5 h-2.5 rounded-full {{ $index === 0 ? 'bg-[#a86f75]' : 'bg-white' }}"
                data-index="{{ $index }}">
            </button>
            @endforeach
        </div>
        @endif

    </div>
    @else
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-16 sm:py-20 md:py-24 text-center">
        <p class="text-xs tracking-[4px] uppercase text-[#b77e80] mb-4">
            Welcome to Lumière
        </p>
        <h1 class="heading-font text-3xl sm:text-4xl md:text-6xl text-[#493735] mb-4 sm:mb-5">
            Radiant Skin, Real Confidence.
        </h1>
        <p class="text-gray-600 mb-8">
            Temukan perawatan terbaik untuk kulitmu.
        </p>
        <a href="#produk"
            class="bg-[#b77e80] text-white px-8 py-3 rounded-full">
            Shop Now
        </a>
    </div>
    @endif

</section>


{{-- ================= BENEFIT BAR ================= --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-7">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-x-3 gap-y-5 sm:gap-5 text-center">

        <div>
            <i class="fa-solid fa-leaf text-2xl text-[#b77e80] mb-2"></i>
            <h3 class="text-[10px] sm:text-xs font-semibold">QUALITY PRODUCTS</h3>
            <p class="text-[10px] text-gray-400 mt-1">Pilihan produk berkualitas</p>
        </div>

        <div>
            <i class="fa-solid fa-flask text-2xl text-[#b77e80] mb-2"></i>
            <h3 class="text-[10px] sm:text-xs font-semibold">SKINCARE ESSENTIALS</h3>
            <p class="text-[10px] text-gray-400 mt-1">Perawatan kulit pilihan</p>
        </div>

        <div>
            <i class="fa-solid fa-heart text-2xl text-[#b77e80] mb-2"></i>
            <h3 class="text-[10px] sm:text-xs font-semibold">CARE FOR YOUR SKIN</h3>
            <p class="text-[10px] text-gray-400 mt-1">Rawat kulit dengan cinta</p>
        </div>

        <div>
            <i class="fa-solid fa-shield-heart text-2xl text-[#b77e80] mb-2"></i>
            <h3 class="text-[10px] sm:text-xs font-semibold">SECURE SHOPPING</h3>
            <p class="text-[10px] text-gray-400 mt-1">Belanja dengan nyaman</p>
        </div>

    </div>
</section>


{{-- ================= SHOP BY CATEGORY ================= --}}
<section id="category" class="max-w-7xl mx-auto w-full px-4 sm:px-6 py-7 sm:py-12 scroll-mt-24">

    <div class="text-center mb-5 sm:mb-8">
        <p class="text-[10px] sm:text-xs tracking-[3px] sm:tracking-[4px] uppercase text-[#b77e80] mb-2">
            Explore Our Collection
        </p>

        <h2 class="heading-font text-2xl sm:text-3xl text-[#493735]">
            Shop by Category
        </h2>
    </div>

    <div class="grid grid-cols-3 md:grid-cols-6 gap-2.5 sm:gap-5">

        @forelse($categories->take(6) as $category)
        <a href="{{ route('categories.show', $category->slug) }}"
            class="text-center group">

            <div class="w-full aspect-square rounded-full overflow-hidden bg-[#f9eee9] mb-2 sm:mb-3 border border-[#f3e5e1]">

                @if($category->image)
                <img
                    src="{{ asset('storage/' . $category->image) }}"
                    alt="{{ $category->name }}"
                    class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <i class="fa-solid fa-spa text-3xl text-[#b77e80]"></i>
                </div>
                @endif

            </div>

            <h3 class="text-[11px] sm:text-xs font-semibold text-[#493735] group-hover:text-[#b77e80] break-words">
                {{ $category->name }}
            </h3>

        </a>
        @empty
        <div class="col-span-full text-center text-gray-400 py-8">
            Belum ada kategori produk.
        </div>
        @endforelse

    </div>

</section>

{{-- ================= SPECIAL DISCOUNT ================= --}}
<section class="max-w-7xl mx-auto w-full px-4 sm:px-6 py-5 sm:py-8">

    @php
    $promoImage = $products->getCollection()->firstWhere('image');
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-6 items-stretch">

        {{-- DISCOUNT CAROUSEL --}}
        <div class="min-w-0 bg-[#b77e80] rounded-2xl p-5 sm:p-8 md:p-12 flex flex-col justify-center text-white relative">

            <p class="text-[10px] sm:text-xs tracking-[2px] sm:tracking-[3px] uppercase mb-3 sm:mb-4 text-white/80">
                Limited Time Offer
            </p>

            @if($cartDiscounts->isNotEmpty())

            <div id="promoCarousel">

                @foreach($cartDiscounts as $index => $cartDiscount)
                <div class="promo-slide {{ $index === 0 ? '' : 'hidden' }}">

                    <h2 class="heading-font text-2xl sm:text-4xl md:text-5xl mb-3 sm:mb-5">
                        @if($cartDiscount->type === 'percentage')
                        {{ rtrim(rtrim(number_format($cartDiscount->value, 2, ',', '.'), '0'), ',') }}% OFF
                        @else
                        Hemat Rp{{ number_format($cartDiscount->value, 0, ',', '.') }}
                        @endif
                    </h2>

                    <p class="text-white/90 text-sm leading-relaxed mb-3">
                        {{ $cartDiscount->name }}
                    </p>

                    @if($cartDiscount->min_purchase > 0)
                    <p class="text-xs text-white/80 mb-6">
                        Minimal pembelian Rp{{ number_format($cartDiscount->min_purchase, 0, ',', '.') }}
                    </p>
                    @endif

                </div>
                @endforeach

            </div>

            @else

            <div>
                <h2 class="heading-font text-2xl sm:text-4xl md:text-5xl mb-3 sm:mb-5">
                    Love Your Skin
                </h2>

                <p class="text-white/90 text-sm leading-relaxed mb-6">
                    Temukan rangkaian perawatan kulit favoritmu di Lumière.
                </p>
            </div>

            @endif

            <a href="#produk"
                class="inline-block w-fit bg-white text-[#a86f75] hover:bg-[#fff5f2] px-6 py-3 text-xs font-semibold rounded-full mt-4">
                SHOP THE SALE
            </a>

            {{-- PROMO INDICATORS --}}
            @if($cartDiscounts->count() > 1)
            <div class="flex gap-2 mt-8" id="promoDots">
                @foreach($cartDiscounts as $index => $cartDiscount)
                <button type="button"
                    class="promo-dot w-2.5 h-2.5 rounded-full {{ $index === 0 ? 'bg-white' : 'bg-white/40' }}"
                    data-index="{{ $index }}">
                </button>
                @endforeach
            </div>
            @endif

        </div>

        {{-- PROMO IMAGE --}}
        <div class="hidden md:flex w-full h-full min-h-[360px] md:min-h-[480px] rounded-2xl overflow-hidden bg-[#f9eee9] items-center justify-center">

            @if($promoImage)
            <img
                src="{{ asset('storage/' . $promoImage->image) }}"
                alt="Lumière Skincare Collection"
                class="w-full h-full object-cover object-center">
            @else
            <div class="w-full h-full flex flex-col items-center justify-center text-[#b77e80]">
                <i class="fa-solid fa-spa text-6xl mb-4"></i>
                <p class="heading-font text-2xl">Lumière Skincare</p>
            </div>
            @endif

        </div>

    </div>

</section>



@endif


{{-- ================= PRODUCTS ================= --}}
<section id="produk" class="max-w-7xl mx-auto w-full px-3 sm:px-6 py-7 sm:py-14">

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end mb-5 sm:mb-8 gap-3 sm:gap-4">

        <div>
            <p class="text-[10px] sm:text-xs tracking-[3px] sm:tracking-[4px] uppercase text-[#b77e80] mb-2">
                {{ isset($category) ? 'Explore Our Collection' : (($isShop ?? false) ? 'Discover Our Products' : 'Our Collection') }}
            </p>

            <h1 class="heading-font text-2xl sm:text-4xl md:text-5xl text-[#493735]">
                @if(isset($category))
                    {{ $category->name }} Collection
                @elseif($isShop ?? false)
                    Semua Produk
                @else
                    Produk Pilihan
                @endif
            </h1>

            @if(isset($category))
            <p class="text-xs sm:text-sm text-gray-500 mt-2 sm:mt-3">
                Temukan produk {{ $category->name }} pilihan untuk perawatan kulitmu.
            </p>
            @elseif($isShop ?? false)
            <p class="text-xs sm:text-sm text-gray-500 mt-2 sm:mt-3">
                Jelajahi seluruh koleksi produk I &amp; A Skin Glow.
            </p>
            @endif
        </div>

        @if(!($isShop ?? false))
        <a href="{{ isset($category) ? route('categories.index') : route('shop') }}"
            class="text-xs text-[#b77e80] hover:underline">
            {{ isset($category) ? 'LIHAT KATEGORI LAIN' : 'VIEW ALL PRODUCTS →' }}
        </a>
        @endif

    </div>


@unless(isset($category))
    {{-- SEARCH --}}
    <form action="{{ route('shop') }}" method="GET"
        class="flex flex-col sm:flex-row gap-2 sm:gap-3 mb-6 sm:mb-8">
<input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari produk skincare..."
            class="w-full sm:flex-1 min-w-0 border border-[#eadbd7] rounded-full px-5 sm:px-6 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b8b3]">

        <button type="submit"
            class="bg-[#b77e80] hover:bg-[#a86f75] text-white px-8 py-3 rounded-full text-sm">
            Cari Produk
        </button>

        @if(request('search') || request('category'))
        <a href="{{ route('shop') }}"
            class="bg-[#f9eee9] text-[#493735] px-6 py-3 rounded-full text-sm text-center">
            Reset
        </a>
        @endif

    </form>


@endif

    {{-- PRODUCT GRID --}}
    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-4 md:gap-5">

        @forelse($products as $product)

        @php
        $discount = $product->discount;

        $discountActive = $discount
        && $discount->is_active
        && $discount->scope === 'product'
        && (!$discount->start_date || $discount->start_date <= today()->toDateString())
            && (!$discount->end_date || $discount->end_date >= today()->toDateString());

            $discountedPrice = $product->price;

            if ($discountActive) {
            if ($discount->type === 'percentage') {
            $discountedPrice = $product->price -
            ($product->price * $discount->value / 100);
            } else {
            $discountedPrice = $product->price - $discount->value;
            }

            $discountedPrice = max(0, $discountedPrice);
            }
            @endphp

            <div class="group min-w-0 bg-white border border-[#f1e6e2] rounded-xl overflow-hidden hover:shadow-lg transition">

                {{-- PRODUCT IMAGE --}}
                <a href="{{ route('products.show', $product->slug) }}"
                    class="block relative overflow-hidden bg-[#f9eee9] aspect-square">

                    @if($product->image)
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        class="w-full h-full object-contain p-2 sm:p-3 group-hover:scale-105 transition duration-500">
                    @else
                    <div class="w-full h-full min-h-0 flex items-center justify-center text-[#b77e80]">
                        <i class="fa-solid fa-spa text-4xl"></i>
                    </div>
                    @endif

                    @if($discountActive)
                    <span class="absolute top-3 left-3 bg-[#b77e80] text-white text-[10px] px-3 py-1 rounded-full">
                        SALE
                    </span>
                    @endif

                </a>


                {{-- PRODUCT DETAILS --}}
                <div class="p-2.5 sm:p-4">

                    <p class="text-[10px] text-gray-400 mb-1 uppercase tracking-wide">
                        {{ $product->category->name ?? 'Skincare' }}
                    </p>

                    <a href="{{ route('products.show', $product->slug) }}">
                        <h3 class="text-xs sm:text-base font-semibold text-[#493735] hover:text-[#b77e80] line-clamp-2 min-h-9 sm:min-h-10 break-words">
                            {{ $product->name }}
                        </h3>
                    </a>

                    <div class="mt-3">

                        @if($discountActive)
                        <p class="text-[11px] text-gray-400 line-through">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        <p class="text-xs sm:text-base font-bold text-[#b77e80] break-words">
                            Rp{{ number_format($discountedPrice, 0, ',', '.') }}
                        </p>
                        @else
                        <p class="text-xs sm:text-base font-bold text-[#b77e80] break-words">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        @endif

                    </div>

                    <p class="text-[10px] text-gray-400 mt-2">
                        Stok: {{ $product->stock }}
                    </p>



                    @if($product->stock > 0)

                    @auth
                    @if(!auth()->user()->is_admin)

                    <form action="{{ route('cart.store', $product) }}"
                        method="POST"
                        class="mt-3 sm:mt-4">

                        @csrf

                        <input type="hidden" name="quantity" value="1">

                        <button type="submit"
                            class="w-full bg-[#b77e80] hover:bg-[#a86f75] text-white text-xs py-3 sm:py-3 rounded-full transition">
                            <i class="fa-solid fa-bag-shopping mr-1"></i>
                            ADD TO CART
                        </button>

                    </form>

                    @else

                    <button type="button" disabled
                        class="w-full mt-4 bg-gray-300 text-white text-xs py-3 rounded-full cursor-not-allowed">
                        Khusus Customer
                    </button>

                    @endif

                    @else

                    <a href="{{ route('customer.login') }}"
                        class="block text-center mt-4 bg-[#b77e80] hover:bg-[#a86f75] text-white text-xs py-3 rounded-full transition">
                        <i class="fa-solid fa-user mr-1"></i>
                        Add Cart
                    </a>

                    @endauth

                    @else

                    <button type="button" disabled
                        class="w-full mt-4 bg-gray-300 text-white text-xs py-3 rounded-full cursor-not-allowed">
                        Stok Habis
                    </button>

                    @endif



                </div>

            </div>

            @empty
            <div class="col-span-full text-center py-16">
                <i class="fa-solid fa-box-open text-4xl text-[#d8b5b1] mb-4"></i>

                <h3 class="heading-font text-2xl text-[#493735]">
                    Produk Belum Ditemukan
                </h3>

                <p class="text-sm text-gray-400 mt-2">
                    Coba kata kunci pencarian yang berbeda.
                </p>

                <a href="{{ route('home') }}"
                    class="inline-block mt-5 bg-[#b77e80] text-white px-6 py-3 rounded-full text-sm">
                    Lihat Semua Produk
                </a>
            </div>
            @endforelse

    </div>


    {{-- PAGINATION: SHOP DAN HALAMAN KATEGORI --}}
    @if(($isShop ?? false) || isset($category))
    <div class="mt-10">
        {{ $products->links() }}
    </div>
    @endif

</section>


@if(!isset($category) && !($isShop ?? false))

{{-- ================= ABOUT ================= --}}
<section id="tentang" class="bg-[#f9eee9] py-12 sm:py-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">

        <p class="text-xs tracking-[4px] uppercase text-[#b77e80] mb-3">
            About Lumière
        </p>

        <h2 class="heading-font text-2xl sm:text-3xl md:text-4xl text-[#493735] mb-4 sm:mb-5">
            Beauty Begins With Care
        </h2>

        <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
            Lumière hadir untuk menemani perjalanan perawatan kulitmu.
            Temukan produk pilihan dan jadikan perawatan kulit sebagai
            bagian dari mencintai diri sendiri.
        </p>

    </div>
</section>


@endif


{{-- ================= CAROUSEL SCRIPT ================= --}}
@if($banners->count() > 1)
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const slides = document.querySelectorAll('.banner-slide');
        const dots = document.querySelectorAll('.banner-dot');

        const nextButton = document.getElementById('nextBanner');
        const prevButton = document.getElementById('prevBanner');

        let currentIndex = 0;
        let timer;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.toggle('hidden', i !== index);
            });

            dots.forEach((dot, i) => {
                dot.classList.toggle('bg-[#a86f75]', i === index);
                dot.classList.toggle('bg-white', i !== index);
            });

            currentIndex = index;
        }

        function nextSlide() {
            showSlide((currentIndex + 1) % slides.length);
        }

        function previousSlide() {
            showSlide((currentIndex - 1 + slides.length) % slides.length);
        }

        function restartTimer() {
            clearInterval(timer);
            timer = setInterval(nextSlide, 5000);
        }

        nextButton.addEventListener('click', function() {
            nextSlide();
            restartTimer();
        });

        prevButton.addEventListener('click', function() {
            previousSlide();
            restartTimer();
        });

        dots.forEach((dot, index) => {
            dot.addEventListener('click', function() {
                showSlide(index);
                restartTimer();
            });
        });

        restartTimer();

    });
</script>
@endif


@if($cartDiscounts->count() > 1)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.promo-slide');
        const dots = document.querySelectorAll('.promo-dot');

        let currentIndex = 0;

        function showPromo(index) {
            slides.forEach((slide, i) => {
                slide.classList.toggle('hidden', i !== index);
            });

            dots.forEach((dot, i) => {
                dot.classList.toggle('bg-white', i === index);
                dot.classList.toggle('bg-white/40', i !== index);
            });

            currentIndex = index;
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', function() {
                showPromo(index);
            });
        });

        setInterval(function() {
            showPromo((currentIndex + 1) % slides.length);
        }, 5000);
    });
</script>
@endif


@endsection