<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Lumière Skincare')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #fffdfb;
            color: #39302f;
        }

        .heading-font {
            font-family: 'Playfair Display', serif;
        }

        html {
            scroll-behavior: smooth;
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- ANNOUNCEMENT BAR --}}
    <div class="bg-[#a86f75] text-white text-center py-2 px-4 text-[10px] md:text-xs tracking-wide">
        <i class="fa-solid fa-gift mr-2"></i>
        Welcome to Lumière Skincare — Discover Your Natural Beauty
    </div>


    {{-- NAVBAR --}}
    <header class="bg-white sticky top-0 z-50 border-b border-[#f3e5e1]">

        <div class="max-w-7xl mx-auto px-6 py-4">

            <div class="flex items-center justify-between gap-5">

                {{-- LOGO --}}
                <a href="{{ route('home') }}" class="shrink-0">
                    <h1 class="heading-font text-2xl md:text-3xl font-bold tracking-wide text-[#493735]">
                        Lumière
                    </h1>
                    <p class="text-[9px] tracking-[5px] text-[#b77e80] text-center">
                        SKINCARE
                    </p>
                </a>


                {{-- DESKTOP NAVIGATION --}}
                <nav class="hidden lg:flex items-center gap-8 text-xs font-semibold tracking-wide">

                    <a href="{{ route('home') }}#bannerCarousel"
                        class="hover:text-[#b77e80] transition">
                        BERANDA
                    </a>

                    <a href="{{ route('home') }}#produk"
                        class="hover:text-[#b77e80] transition">
                        SHOP
                    </a>

                    <a href="{{ route('home') }}#category"
                        class="hover:text-[#b77e80] transition">
                        COLLECTIONS
                    </a>

                    <a href="{{ route('home') }}#tentang"
                        class="hover:text-[#b77e80] transition">
                        ABOUT US
                    </a>

                </nav>


                {{-- ACTIONS --}}
                <div class="flex items-center gap-5">

                    <a href="{{ route('cart.index') }}"
                        class="relative text-[#493735] hover:text-[#b77e80] transition"
                        aria-label="Keranjang">
                        <i class="fa-solid fa-bag-shopping text-lg"></i>
                        <span class="hidden sm:inline text-xs ml-1">Keranjang</span>
                    </a>

                    {{-- MOBILE MENU BUTTON --}}
                    <button id="mobileMenuButton"
                        type="button"
                        class="lg:hidden text-[#493735] text-xl"
                        aria-label="Buka menu">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                </div>

            </div>


            {{-- MOBILE NAVIGATION --}}
            <nav id="mobileMenu"
                class="hidden lg:hidden border-t border-[#f3e5e1] mt-4 pt-4 pb-2">

                <div class="flex flex-col gap-4 text-sm">

                    <a href="{{ route('home') }}" class="hover:text-[#b77e80]">
                        Beranda
                    </a>

                    <a href="{{ route('home') }}#produk" class="hover:text-[#b77e80]">
                        Shop
                    </a>

                    <a href="{{ route('home') }}#category"
                        class="hover:text-[#b77e80]">
                        Collections
                    </a>

                    <a href="{{ route('home') }}#tentang" class="hover:text-[#b77e80]">
                        About Us
                    </a>

                    <a href="{{ route('cart.index') }}" class="hover:text-[#b77e80]">
                        Keranjang
                    </a>

                </div>
            </nav>

        </div>
    </header>


    {{-- MAIN CONTENT --}}
    <main>
        @yield('content')
    </main>


    {{-- FOOTER --}}
    <footer class="bg-[#493735] text-white mt-16">

        {{-- FOOTER CONTENT --}}
        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">

            {{-- BRAND --}}
            <div>
                <h2 class="heading-font text-3xl font-bold text-[#e8b8b3]">
                    Lumière.
                </h2>

                <p class="text-sm text-white/65 leading-relaxed mt-4">
                    Your skin deserves the best care.
                    Temukan perawatan kulit yang tepat untuk
                    memancarkan kecantikan alami.
                </p>
            </div>


            {{-- QUICK LINKS --}}
            <div>
                <h3 class="font-semibold text-sm mb-5">QUICK LINKS</h3>

                <ul class="space-y-3 text-sm text-white/65">
                    <li>
                        <a href="{{ route('home') }}" class="hover:text-[#e8b8b3]">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('home') }}#produk" class="hover:text-[#e8b8b3]">
                            Semua Produk
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('categories.index') }}" class="hover:text-[#e8b8b3]">
                            Kategori
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('cart.index') }}" class="hover:text-[#e8b8b3]">
                            Keranjang
                        </a>
                    </li>
                </ul>
            </div>


            {{-- CUSTOMER CARE --}}
            <div>
                <h3 class="font-semibold text-sm mb-5">CUSTOMER CARE</h3>

                <ul class="space-y-3 text-sm text-white/65">
                    <li>Informasi Pengiriman</li>
                    <li>Kebijakan Pengembalian</li>
                    <li>Panduan Belanja</li>
                    <li>Hubungi Kami</li>
                </ul>
            </div>


            {{-- NEWSLETTER --}}
            <div>
                <h3 class="font-semibold text-sm mb-5">STAY CONNECTED</h3>

                <p class="text-sm text-white/65 leading-relaxed">
                    Dapatkan informasi produk dan promo terbaru dari Lumière.
                </p>

                <p class="text-xs text-[#e8b8b3] mt-4">
                    Follow our journey and discover your beauty.
                </p>
            </div>

        </div>


        {{-- COPYRIGHT --}}
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-6 py-5 flex flex-col md:flex-row justify-between items-center gap-3">

                <p class="text-xs text-white/50">
                    © {{ date('Y') }} Lumière Skincare. All rights reserved.
                </p>

                <p class="text-xs text-white/50">
                    Made with care for your beautiful skin.
                </p>

            </div>
        </div>

    </footer>


    {{-- MOBILE MENU SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const button = document.getElementById('mobileMenuButton');
            const menu = document.getElementById('mobileMenu');

            button.addEventListener('click', function() {
                menu.classList.toggle('hidden');

                const icon = button.querySelector('i');

                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-xmark');
            });
        });
    </script>

    @stack('scripts')

</body>

</html>