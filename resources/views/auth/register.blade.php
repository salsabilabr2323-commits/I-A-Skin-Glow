
@extends('layouts.app')

@section('title', 'Registrasi -  I & A Skin Glow')

@section('content')
<section class="min-h-[75vh] flex items-center justify-center px-6 py-12">

    <div class="w-full max-w-md bg-white border border-[#f1e6e2] rounded-2xl p-8 shadow-sm">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-semibold text-[#493735]">
                Buat Akun
            </h1>
            <p class="text-sm text-gray-500 mt-2">
                Daftar untuk mulai berbelanja di I & A Skin Glow.
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-5 text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('customer.register.submit') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2 text-[#493735]">
                    Nama Lengkap
                </label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-[#b77e80]"
                    placeholder="Masukkan nama lengkap"
                >
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2 text-[#493735]">
                    Email
                </label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-[#b77e80]"
                    placeholder="Masukkan email"
                >
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2 text-[#493735]">
                    Password
                </label>
                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-[#b77e80]"
                    placeholder="Minimal 8 karakter"
                >
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-2 text-[#493735]">
                    Konfirmasi Password
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    required
                    minlength="8"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-[#b77e80]"
                    placeholder="Ulangi password"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-[#b77e80] hover:bg-[#a86f75] text-white py-3 rounded-full font-semibold transition"
            >
                Daftar
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Sudah punya akun?
            <a href="{{ route('customer.login') }}" class="text-[#a86f75] font-semibold">
                Login
            </a>
        </p>

    </div>
</section>
@endsection
