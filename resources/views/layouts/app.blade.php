<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'I & A Skin Glow')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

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
        /* MOBILE BOTTOM NAVIGATION */
        @media (max-width: 1023px) {
            nav[aria-label="Navigasi utama mobile"] .mobile-bottom-link {
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: center !important;
                width: 100%;
                min-width: 0;
                gap: 4px !important;
                padding: 10px 2px !important;
                text-align: center !important;
                white-space: nowrap;
            }

            nav[aria-label="Navigasi utama mobile"] .mobile-bottom-link i,
            nav[aria-label="Navigasi utama mobile"] .mobile-bottom-link span {
                display: block !important;
                margin: 0 !important;
                line-height: 1.35;
            }

            nav[aria-label="Navigasi utama mobile"] .mobile-bottom-link i {
                font-size: 20px;
            }

            nav[aria-label="Navigasi utama mobile"] .mobile-bottom-link span {
                font-size: 11px;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="pb-20 lg:pb-0">

    {{-- ANNOUNCEMENT BAR --}}
    <div class="bg-[#a86f75] text-white text-center py-2 px-4 text-[10px] md:text-xs tracking-wide">
        <i class="fa-solid fa-gift mr-2"></i>
        Welcome to I & A Skin Glow — Discover Your Natural Beauty
    </div>


    {{-- NAVBAR --}}
    <header class="bg-white sticky top-0 z-50 border-b border-[#f3e5e1]">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 sm:py-4">

            <div class="flex items-center justify-between gap-3 sm:gap-5">

                {{-- LOGO --}}
                <a href="{{ route('home') }}" class="shrink-0">
                    <h1 class="heading-font text-xl sm:text-2xl md:text-3xl font-bold tracking-wide text-[#493735]">
                        I & A
                    </h1>
                    <p class="text-[8px] sm:text-[9px] tracking-[4px] sm:tracking-[5px] text-[#b77e80] text-center">
                        Skin Glow
                    </p>
                </a>


                {{-- DESKTOP NAVIGATION --}}
                <nav class="hidden lg:flex items-center gap-8 text-xs font-semibold tracking-wide">

                    <a href="{{ route('home') }}#bannerCarousel" class="hover:text-[#b77e80] transition">
                        BERANDA
                    </a>

                    <a href="{{ route('shop') }}" class="hover:text-[#b77e80] transition">
                        SHOP
                    </a>

                    <a href="{{ route('home') }}#category" class="hover:text-[#b77e80] transition">
                        COLLECTIONS
                    </a>

                    <a href="{{ route('about') }}" class="hover:text-[#b77e80] transition">
                        ABOUT US
                    </a>

                </nav>

                {{-- ACTIONS --}}
                <div class="flex items-center gap-3 sm:gap-5">

                    <a href="{{ route('cart.index') }}"
                        class="relative whitespace-nowrap text-[#493735] hover:text-[#b77e80] transition"
                        aria-label="Keranjang">
                        <i class="fa-solid fa-bag-shopping text-lg"></i>
                        <span class="hidden sm:inline text-xs ml-1">Keranjang</span>
                    </a>

                    {{-- AKUN CUSTOMER --}}
                    @auth
                        @if (!auth()->user()->is_admin)
                            <div class="relative group">
                                <button type="button"
                                    class="flex items-center gap-2 text-[#493735] hover:text-[#b77e80] text-sm">
                                    <i class="fa-regular fa-user text-lg"></i>
                                    <span class="hidden sm:inline">
                                        {{ auth()->user()->name }}
                                    </span>
                                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                </button>

                                <div
                                    class="hidden group-hover:block group-focus-within:block absolute right-0 top-full pt-3 w-48 z-50">

                                    <div class="bg-white border border-[#f1e6e2] rounded-xl shadow-lg p-2">

                                        {{-- PROFIL SAYA --}}
                                        <a href="{{ route('customer.profile') }}"
                                            class="flex items-center px-4 py-3 text-sm text-[#493735] hover:bg-[#fdf5f3] rounded-lg transition">
                                            <i class="fa-regular fa-user mr-3"></i>
                                            Profil Saya
                                        </a>

                                        {{-- PESANAN SAYA --}}
                                        <a href="{{ route('orders.index') }}"
                                            class="flex items-center px-4 py-3 text-sm text-[#493735] hover:bg-[#fdf5f3] rounded-lg transition">
                                            <i class="fa-solid fa-clipboard-list mr-3"></i>
                                            Pesanan Saya
                                        </a>

                                        {{-- LOGOUT --}}
                                        <form action="{{ route('customer.logout') }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="flex items-center w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 rounded-lg transition">
                                                <i class="fa-solid fa-right-from-bracket mr-3"></i>
                                                Logout
                                            </button>
                                        </form>

                                    </div>

                                </div>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('customer.login') }}"
                            class="text-sm font-semibold text-[#493735] hover:text-[#b77e80] whitespace-nowrap"
                            aria-label="Masuk atau daftar">
                            <i class="fa-regular fa-user sm:mr-1"></i>
                            <span class="hidden sm:inline">Masuk / Daftar</span>
                        </a>
                    @endauth


                </div>


            </div>



        </div>
    </header>


    {{-- MAIN CONTENT --}}
    <main>
        @yield('content')
    </main>


    {{-- FOOTER --}}
    <footer class="hidden md:block bg-[#493735] text-white mt-12 sm:mt-16">

        {{-- FOOTER CONTENT --}}
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10">

            {{-- BRAND --}}
            <div>
                <h2 class="heading-font text-2xl sm:text-3xl font-bold text-[#e8b8b3]">
                    I & A Skin Glow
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
                        <a href="{{ route('shop') }}" class="hover:text-[#e8b8b3]">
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
                    Dapatkan informasi produk dan promo terbaru dari I & A Skin Glow.
                </p>

                <p class="text-xs text-[#e8b8b3] mt-4">
                    Follow our journey and discover your beauty.
                </p>
            </div>

        </div>


        {{-- COPYRIGHT --}}
        <div class="border-t border-white/10">
            <div
                class="max-w-7xl mx-auto px-4 sm:px-6 py-5 flex flex-col md:flex-row justify-between items-center text-center md:text-left gap-3">

                <p class="text-xs text-white/50">
                    © {{ date('Y') }} I & A Skin Glow. All rights reserved.
                </p>

                <p class="text-xs text-white/50">
                    Made with care for your beautiful skin.
                </p>

            </div>
        </div>

    </footer>


    {{-- MOBILE BOTTOM NAVIGATION --}}
    <nav aria-label="Navigasi utama mobile"
        class="lg:hidden fixed bottom-0 inset-x-0 z-[60] bg-white/95 backdrop-blur-md border-t border-[#f1e6e2] shadow-[0_-4px_18px_rgba(73,55,53,0.08)]"
        style="padding-bottom: env(safe-area-inset-bottom);">
        <div class="max-w-xl mx-auto grid grid-cols-4">
            <a href="{{ route('home') }}#bannerCarousel"
                class="mobile-bottom-link flex flex-col items-center justify-center gap-1 py-2.5 text-[#b77e80] transition"
                data-nav="home" aria-label="Beranda">
                <i class="fa-solid fa-house text-lg"></i>
                <span class="text-[10px] font-semibold">Beranda</span>
            </a>

            <a href="{{ route('shop') }}"
                class="mobile-bottom-link flex flex-col items-center justify-center gap-1 py-2.5 text-[#8f817e] hover:text-[#b77e80] transition"
                data-nav="shop" aria-label="Shop">
                <i class="fa-solid fa-bag-shopping text-lg"></i>
                <span class="text-[10px] font-semibold">Shop</span>
            </a>

            <a href="{{ route('home') }}#category"
                class="mobile-bottom-link flex flex-col items-center justify-center gap-1 py-2.5 text-[#8f817e] hover:text-[#b77e80] transition"
                data-nav="collections" aria-label="Collections">
                <i class="fa-solid fa-layer-group text-lg"></i>
                <span class="text-[10px] font-semibold">Collections</span>
            </a>

            <a href="{{ route('about') }}"
                class="mobile-bottom-link flex flex-col items-center justify-center gap-1 py-2.5 text-[#8f817e] hover:text-[#b77e80] transition"
                data-nav="about" aria-label="About Us">
                <i class="fa-solid fa-circle-info text-lg"></i>
                <span class="text-[10px] font-semibold">About Us</span>
            </a>
        </div>
    </nav>



    {{-- MOBILE BOTTOM NAVIGATION SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const currentPath = window.location.pathname;
            const links = document.querySelectorAll(
                'nav[aria-label="Navigasi utama mobile"] .mobile-bottom-link'
            );

            links.forEach(function (link) {
                const navType = link.dataset.nav;
                let isActive = false;

                if (navType === 'home') {
                    isActive = currentPath === '/';
                } else if (navType === 'shop') {
                    isActive = currentPath === '/shop' || currentPath.startsWith('/produk/');
                } else if (navType === 'collections') {
                    isActive = currentPath.startsWith('/kategori');
                } else if (navType === 'about') {
                    isActive = currentPath === '/about';
                }

                if (isActive) {
                    link.classList.remove('text-[#8f817e]');
                    link.classList.add('text-[#b77e80]');
                } else {
                    link.classList.remove('text-[#b77e80]');
                    link.classList.add('text-[#8f817e]');
                }
            });
        });
    </script>

    @stack('scripts')

</body>

</html>