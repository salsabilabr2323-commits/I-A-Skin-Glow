@extends('layouts.app')

@section('title', 'About Us - I & A Skin Glow')

@section('content')

    {{-- HERO --}}
    <section class="bg-[#f9eee9] py-16 md:py-24">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <p class="text-xs tracking-[4px] uppercase text-[#b77e80] mb-4">
                Get to Know Us
            </p>

            <h1 class="heading-font text-4xl md:text-6xl text-[#493735] mb-6">
                About I &amp; A Skin Glow
            </h1>

            <p class="max-w-2xl mx-auto text-sm md:text-base leading-relaxed text-gray-600">
                Temukan cerita, nilai, dan komitmen kami dalam menghadirkan pengalaman
                berbelanja skincare yang nyaman untuk menemani perjalanan perawatan kulitmu.
            </p>
        </div>
    </section>

    {{-- OUR STORY --}}
    <section class="max-w-6xl mx-auto px-6 py-16">
        <div class="grid md:grid-cols-2 gap-10 items-center">
            <div class="bg-[#f9eee9] rounded-3xl min-h-[280px] md:min-h-[380px] flex items-center justify-center">
                <div class="text-center text-[#b77e80] px-8">
                    <i class="fa-solid fa-spa text-6xl mb-5"></i>
                    <p class="heading-font text-2xl">I &amp; A Skin Glow</p>
                </div>
            </div>

            <div>
                <p class="text-xs tracking-[4px] uppercase text-[#b77e80] mb-3">
                    Our Story
                </p>

                <h2 class="heading-font text-3xl md:text-4xl text-[#493735] mb-5">
                    Beauty Begins With Care
                </h2>

                <p class="text-sm text-gray-600 leading-8">
                    I &amp; A Skin Glow hadir sebagai toko skincare yang menyediakan
                    berbagai pilihan produk perawatan kulit untuk menemani kebutuhan
                    perawatan sehari-hari. Kami percaya bahwa setiap orang memiliki
                    kebutuhan kulit yang berbeda dan setiap perjalanan merawat kulit
                    layak dijalani dengan nyaman.
                </p>

                <p class="text-sm text-gray-600 leading-8 mt-4">
                    Melalui pilihan produk yang beragam dan pengalaman belanja yang
                    praktis, kami ingin membantu pelanggan menemukan produk perawatan
                    kulit yang sesuai dengan kebutuhan mereka.
                </p>
            </div>
        </div>
    </section>

    {{-- VISION AND COMMITMENT --}}
    <section class="bg-[#fff9f6] py-16">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-10">
                <p class="text-xs tracking-[4px] uppercase text-[#b77e80] mb-3">
                    What We Believe
                </p>
                <h2 class="heading-font text-3xl md:text-4xl text-[#493735]">
                    Our Values
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white border border-[#f1e6e2] rounded-2xl p-7 text-center">
                    <i class="fa-solid fa-heart text-3xl text-[#b77e80] mb-4"></i>
                    <h3 class="font-semibold text-[#493735] mb-3">Care</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Mengutamakan kepedulian terhadap kebutuhan pelanggan dalam
                        memilih produk perawatan kulit.
                    </p>
                </div>

                <div class="bg-white border border-[#f1e6e2] rounded-2xl p-7 text-center">
                    <i class="fa-solid fa-shield-heart text-3xl text-[#b77e80] mb-4"></i>
                    <h3 class="font-semibold text-[#493735] mb-3">Trust</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Berusaha memberikan informasi produk dan pelayanan yang jelas
                        agar pelanggan berbelanja dengan nyaman.
                    </p>
                </div>

                <div class="bg-white border border-[#f1e6e2] rounded-2xl p-7 text-center">
                    <i class="fa-solid fa-leaf text-3xl text-[#b77e80] mb-4"></i>
                    <h3 class="font-semibold text-[#493735] mb-3">Confidence</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Mendukung setiap individu untuk merawat kulit dan merasa
                        percaya diri dengan dirinya sendiri.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- STORE INFORMATION --}}
    <section class="max-w-6xl mx-auto px-6 py-16">
        <div class="text-center mb-10">
            <p class="text-xs tracking-[4px] uppercase text-[#b77e80] mb-3">
                Visit &amp; Connect
            </p>
            <h2 class="heading-font text-3xl md:text-4xl text-[#493735]">
                Find Our Store
            </h2>
            <p class="text-sm text-gray-500 mt-3">
                Informasi lokasi dan kanal resmi I &amp; A Skin Glow.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            {{-- ADDRESS --}}
            <div class="border border-[#f1e6e2] rounded-2xl p-7">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 rounded-full bg-[#f9eee9] flex items-center justify-center text-[#b77e80]">
                        <i class="fa-solid fa-location-dot text-lg"></i>
                    </div>
                    <h3 class="font-semibold text-[#493735]">Store Address</h3>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Dusun VI Tanjung Jaya, RT 019/RW 006,<br>
                    Kecamatan Bangun Rejo,<br>
                    Kabupaten Lampung Tengah, Lampung.
                </p>
                <a href="https://www.google.com/maps/search/?api=1&query=Dusun+VI+Tanjung+Jaya+RT+019+RW+006+Kecamatan+Bangun+Rejo+Kabupaten+Lampung+Tengah+Lampung"
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 mt-5 rounded-xl bg-[#fff9f6] border border-[#f1e6e2] px-4 py-3 text-sm font-medium text-[#b77e80] hover:bg-[#f9eee9] transition">
                    <i class="fa-solid fa-map-location-dot"></i>
                    Lihat lokasi di Google Maps
                </a>
            </div>

            {{-- CONTACT --}}
            <div class="border border-[#f1e6e2] rounded-2xl p-7">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 rounded-full bg-[#f9eee9] flex items-center justify-center text-[#b77e80]">
                        <i class="fa-solid fa-headset text-lg"></i>
                    </div>
                    <h3 class="font-semibold text-[#493735]">Customer Service</h3>
                </div>
                <p class="text-sm text-gray-500 leading-relaxed">
                    Informasi layanan pelanggan dan kontak resmi akan diperbarui
                    melalui halaman ini apabila sudah tersedia.
                </p>
            </div>
        </div>
    </section>

    {{-- SOCIAL MEDIA --}}
    <section class="bg-[#f9eee9] py-16">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <p class="text-xs tracking-[4px] uppercase text-[#b77e80] mb-3">
                Stay Connected
            </p>
            <h2 class="heading-font text-3xl md:text-4xl text-[#493735] mb-4">
                Follow Our Journey
            </h2>
            <p class="text-sm text-gray-600 max-w-xl mx-auto leading-relaxed mb-9">
                Ikuti I &amp; A Skin Glow melalui media sosial dan marketplace untuk
                mendapatkan informasi produk, koleksi, serta kabar terbaru dari toko kami.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left max-w-2xl mx-auto">
                {{-- INSTAGRAM --}}
                <div class="bg-white rounded-xl p-5 border border-[#f1e6e2]">
                    <i class="fa-brands fa-instagram text-2xl text-[#b77e80] mb-3"></i>
                    <h3 class="text-sm font-semibold text-[#493735]">Instagram</h3>
                    <p class="text-xs text-gray-500 mt-1">Ikuti akun resmi I &amp; A Skin Glow.</p>
                    <a href="https://www.instagram.com/i.a_skinglow?bqrl=MWZycmRrc3Z3MHVvdg=="
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 mt-5 rounded-xl bg-[#fff9f6] border border-[#f1e6e2] px-4 py-3 text-sm font-medium text-[#b77e80] hover:bg-[#f9eee9] transition">
                        <i class="fa-brands fa-instagram"></i>
                        Kunjungi Instagram
                    </a>
                </div>

                {{-- SHOPEE --}}
                <div class="bg-white rounded-xl p-5 border border-[#f1e6e2]">
                    <i class="fa-solid fa-bag-shopping text-2xl text-[#b77e80] mb-3"></i>
                    <h3 class="text-sm font-semibold text-[#493735]">Shopee</h3>
                    <p class="text-xs text-gray-500 mt-1">Lihat produk I &amp; A Skin Glow di Shopee.</p>
                    <a href="https://s.shopee.co.id/1VzpK5h5IA?share_channel_code=1"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 mt-5 rounded-xl bg-[#fff9f6] border border-[#f1e6e2] px-4 py-3 text-sm font-medium text-[#b77e80] hover:bg-[#f9eee9] transition">
                        <i class="fa-solid fa-bag-shopping"></i>
                        Kunjungi Shopee
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection