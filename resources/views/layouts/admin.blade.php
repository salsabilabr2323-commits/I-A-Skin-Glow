
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Lumière')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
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
            <a href="{{ route('admin.dashboard') }}"
               class="heading-font text-2xl font-bold text-rose-400">
                Lumière. <span class="text-sm text-gray-500">Admin</span>
            </a>

            <nav class="flex items-center gap-6 text-sm">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.products.index') }}">Produk</a>
                <a href="{{ route('admin.categories.index') }}">Kategori</a>
                <a href="{{ route('admin.discounts.index') }}">Diskon</a>
                <a href="{{ route('admin.banners.index') }}">Banner</a>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-rose-400 text-white px-4 py-2 rounded-full">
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
