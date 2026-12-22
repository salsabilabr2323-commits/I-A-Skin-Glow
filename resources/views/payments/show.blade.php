@extends('layouts.app')

@section('title', 'Pembayaran - I & A Skin Glow')

@section('content')

<section class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-12 pb-28 md:pb-12">

    <div class="bg-white border border-[#f1e6e2] rounded-2xl sm:rounded-3xl p-5 sm:p-8 text-center">

        {{-- ICON PEMBAYARAN --}}
        <div class="w-14 h-14 sm:w-16 sm:h-16 mx-auto rounded-full bg-[#f9eee9] flex items-center justify-center">
            <i class="fa-solid fa-credit-card text-xl sm:text-2xl text-[#b77e80]"></i>
        </div>

        <h1 class="text-xl sm:text-2xl font-semibold text-[#493735] mt-4 sm:mt-5">
            Pembayaran Pesanan
        </h1>

        <p class="text-xs sm:text-sm text-gray-500 mt-2 break-words">
            Nomor Pesanan: {{ $order->order_number }}
        </p>

        {{-- TOTAL PEMBAYARAN --}}
        <div class="bg-[#fdf8f6] border border-[#f1e6e2] rounded-xl sm:rounded-2xl p-4 sm:p-5 mt-5 sm:mt-7">
            <p class="text-xs sm:text-sm text-gray-500">
                Total Pembayaran
            </p>

            <p class="text-2xl sm:text-3xl font-bold text-[#b77e80] mt-2 break-words">
                Rp{{ number_format($order->grand_total, 0, ',', '.') }}
            </p>
        </div>

        <p class="text-xs sm:text-sm text-gray-500 mt-5 sm:mt-6 leading-relaxed">
            Pilih metode pembayaran melalui halaman Midtrans.
        </p>

        {{-- COUNTDOWN PEMBAYARAN --}}
        <div class="mt-5 sm:mt-6 bg-[#fdf8f6] rounded-xl p-4">
            <p class="text-xs sm:text-sm text-gray-500">
                Selesaikan pembayaran sebelum waktu habis
            </p>

            <p id="payment-countdown" class="text-2xl sm:text-3xl font-bold text-[#b77e80] mt-2 tabular-nums">
                15:00
            </p>
        </div>

        {{-- TOMBOL BAYAR --}}
        <button
            type="button"
            id="pay-button"
            data-snap-token="{{ $snapToken }}"
            data-status-url="{{ route('payment.status', $order) }}"
            class="w-full mt-5 sm:mt-7 bg-[#b77e80] hover:bg-[#a86f75] active:scale-[0.99] text-white py-3.5 sm:py-4 px-4 rounded-full font-semibold text-sm sm:text-base transition">

            <i class="fa-solid fa-lock mr-2"></i>
            Bayar Sekarang
        </button>

        <p id="payment-message" class="text-xs sm:text-sm text-red-500 mt-4 leading-relaxed" aria-live="polite"></p>

        <a
            href="{{ route('cart.index') }}"
            class="inline-block mt-4 sm:mt-6 text-xs sm:text-sm text-[#b77e80] hover:text-[#a86f75] py-2">
            <i class="fa-solid fa-arrow-left mr-2"></i>
            Kembali ke Keranjang
        </a>

    </div>

</section>

@endsection

{{-- MIDTRANS SNAP --}}
@push('scripts')

    <script src="{{ config('services.midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('services.midtrans.client_key') }}">
    </script>

    <script>

        document.addEventListener('DOMContentLoaded', function () {
            const payButton = document.getElementById('pay-button');
            const paymentMessage = document.getElementById('payment-message');
            const countdown = document.getElementById('payment-countdown');

            const snapToken = payButton.dataset.snapToken;
            const paymentStatusUrl = payButton.dataset.statusUrl;
            const expiresAt = new Date(@json($expiresAt)).getTime();

            let snapOpened = false;
            let expired = false;

            function openSnap() {
                if (snapOpened || expired) return;

                if (!window.snap) {
                    paymentMessage.textContent = 'Layanan pembayaran belum tersedia. Silakan klik Bayar Sekarang.';
                    return;
                }

                snapOpened = true;

                window.snap.pay(snapToken, {
                    onSuccess: function () {
                        window.location.href = paymentStatusUrl;
                    },
                    onPending: function () {
                        window.location.href = paymentStatusUrl;
                    },
                    onError: function () {
                        snapOpened = false;
                        paymentMessage.textContent = 'Pembayaran gagal. Silakan coba kembali.';
                    },
                    onClose: function () {
                        snapOpened = false;
                        paymentMessage.textContent =
                            'Popup pembayaran ditutup. Kamu masih bisa melanjutkan pembayaran selama waktu belum habis.';
                    }
                });
            }

            function updateCountdown() {
                const remaining = expiresAt - Date.now();

                if (remaining <= 0) {
                    expired = true;
                    countdown.textContent = '00:00';
                    payButton.disabled = true;
                    payButton.textContent = 'Waktu Pembayaran Habis';
                    paymentMessage.textContent = 'Memeriksa status pembayaran...';

                    // Meminta server memeriksa status transaksi Midtrans.
                    window.location.href = paymentStatusUrl;
                    return;
                }

                const minutes = Math.floor(remaining / 60000);
                const seconds = Math.floor((remaining % 60000) / 1000);

                countdown.textContent =
                    String(minutes).padStart(2, '0') + ':' +
                    String(seconds).padStart(2, '0');
            }

            if (!Number.isFinite(expiresAt)) {
                countdown.textContent = '--:--';
                paymentMessage.textContent = 'Waktu pembayaran tidak ditemukan.';
                return;
            }

            updateCountdown();

            const timer = setInterval(function () {
                updateCountdown();

                if (expired) {
                    clearInterval(timer);
                }
            }, 1000);

            // Otomatis mencoba membuka popup Midtrans.
            // Tombol tetap menjadi alternatif jika browser memblokir popup.
            setTimeout(openSnap, 500);

            payButton.addEventListener('click', function () {
                if (Date.now() >= expiresAt) {
                    updateCountdown();
                    return;
                }

                openSnap();
            });
        });

    </script>

@endpush
