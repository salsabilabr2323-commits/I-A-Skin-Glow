<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin I & A Skin Glow')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #fffdfb;
            color: #39302f;
        }

        .heading-font {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body>
    <header class="bg-white border-b border-pink-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('admin.dashboard') }}" class="heading-font text-2xl font-bold text-rose-400">
                I & A Skin Glow. <span class="text-sm text-gray-500">Admin</span>
            </a>


            <nav class="flex items-center gap-6 text-sm font-medium text-gray-600">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-rose-400 transition">
                    Dashboard
                </a>

                <a href="{{ route('admin.products.index') }}" class="hover:text-rose-400 transition">
                    Produk
                </a>

                <a href="{{ route('admin.categories.index') }}" class="hover:text-rose-400 transition">
                    Kategori
                </a>

                <a href="{{ route('admin.discounts.index') }}" class="hover:text-rose-400 transition">
                    Diskon
                </a>

                <a href="{{ route('admin.orders.index') }}" class="hover:text-rose-400 transition">
                    Pesanan
                </a>

                <a href="{{ route('admin.banners.index') }}" class="hover:text-rose-400 transition">
                    Banner
                </a>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-rose-400 hover:bg-rose-500 text-white px-4 py-2 rounded-full transition">
                        Logout
                    </button>
                </form>
            </nav>

        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">
        @yield('content')
    </main>
</body>

</html>