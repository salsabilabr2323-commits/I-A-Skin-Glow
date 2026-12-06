
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Lumière Skincare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }

        .heading {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="min-h-screen bg-[#fdf8f6] flex items-center justify-center p-5">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-8 md:p-10">

        <div class="text-center mb-8">
            <h1 class="heading text-4xl text-[#b87982]">
                Lumière
            </h1>

            <p class="text-xs tracking-[5px] text-gray-400 mt-2">
                SKINCARE
            </p>

            <div class="w-12 h-1 bg-[#e9bdc2] mx-auto rounded-full mt-6"></div>

            <h2 class="text-2xl font-semibold text-gray-800 mt-6">
                Admin Login
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Silakan masuk ke akun administrator
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 text-red-600 p-3 rounded-xl text-sm mb-5">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email admin"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#d9a6ad]"
                >
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#d9a6ad]"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-[#c58c94] hover:bg-[#ae747d] text-white py-3 rounded-xl font-semibold transition duration-300"
            >
                Masuk sebagai Admin
            </button>
        </form>

        <div class="text-center mt-8">
            <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-[#b87982]">
                ← Kembali ke halaman toko
            </a>
        </div>

    </div>

</body>
</html>
