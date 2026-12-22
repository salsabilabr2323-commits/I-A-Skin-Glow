
@extends('layouts.app')

@section('title', 'Profil Saya - I & A Skin Glow')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-12">

    <h1 class="text-3xl font-semibold text-[#493735] mb-2">
        Profil Saya
    </h1>

    <p class="text-gray-500 text-sm mb-8">
        Informasi akun I & A Skin Glow kamu.
    </p>

    <div class="bg-white border border-[#f1e6e2] rounded-2xl p-6">

        <div class="flex items-center gap-4 mb-8">
            <div class="w-16 h-16 rounded-full bg-[#f6e9e7] flex items-center justify-center">
                <i class="fa-regular fa-user text-2xl text-[#a86f75]"></i>
            </div>

            <div>
                <h2 class="text-xl font-semibold text-[#493735]">
                    {{ auth()->user()->name }}
                </h2>
                <p class="text-sm text-gray-500">
                    Customer I & A Skin Glow
                </p>
            </div>
        </div>

        <div class="space-y-5">
            <div>
                <p class="text-sm text-gray-500 mb-1">Nama Lengkap</p>
                <p class="font-medium text-[#493735]">
                    {{ auth()->user()->name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Email</p>
                <p class="font-medium text-[#493735]">
                    {{ auth()->user()->email }}
                </p>
            </div>
        </div>

    </div>

</section>
@endsection
