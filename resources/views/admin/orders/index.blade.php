@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - I & A Skin Glow')

@section('content')

<section class="space-y-8">

    {{-- HEADER --}}
    <div>
        <p class="text-rose-400 uppercase tracking-widest text-sm">
            Order Management
        </p>

        <h1 class="heading-font text-4xl mt-2">
            Manajemen Pesanan
        </h1>

        <p class="text-gray-500 mt-2">
            Kelola dan pantau seluruh transaksi pelanggan I & A Skin Glow.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">

        @php
            $cards = [
                ['label' => 'Total Pesanan', 'value' => $statistics['total']],
                ['label' => 'Belum Dibayar', 'value' => $statistics['belum_dibayar']],
                ['label' => 'Perlu Diproses', 'value' => $statistics['perlu_diproses']],
                ['label' => 'Dikemas', 'value' => $statistics['dikemas']],
                ['label' => 'Dikirim', 'value' => $statistics['dikirim']],
                ['label' => 'Selesai', 'value' => $statistics['selesai']],
                ['label' => 'Dibatalkan', 'value' => $statistics['dibatalkan']],
                ['label' => 'Refund Diproses', 'value' => $statistics['refund_diproses'] ?? 0],
            ];
        @endphp

        @foreach($cards as $card)
            <div class="bg-white border border-rose-100 rounded-2xl p-5">
                <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
                <h2 class="text-3xl font-bold mt-3 text-[#493735]">
                    {{ $card['value'] }}
                </h2>
            </div>
        @endforeach

    </div>

    {{-- FILTER PESANAN --}}
    <div class="bg-white border border-rose-100 rounded-2xl p-5">

        <h2 class="font-semibold text-lg mb-4">
            Daftar Pesanan
        </h2>

        <div class="flex flex-wrap gap-2">

            @php
                $tabs = [
                    'semua' => 'Semua',
                    'belum-dibayar' => 'Belum Dibayar',
                    'perlu-diproses' => 'Perlu Diproses',
                    'dikemas' => 'Dikemas',
                    'dikirim' => 'Dikirim',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                    'refund-diproses' => 'Refund Diproses',
                ];
            @endphp

            @foreach($tabs as $key => $label)
                <a href="{{ route('admin.orders.index', ['tab' => $key]) }}"
                    class="px-4 py-2 rounded-full text-sm transition
                    {{ $tab === $key
                        ? 'bg-rose-400 text-white'
                        : 'bg-rose-50 text-gray-600 hover:bg-rose-100' }}">
                    {{ $label }}
                    @if($key === 'refund-diproses' && ($statistics['refund_diproses'] ?? 0) > 0)
                        <span class="ml-1">{{ $statistics['refund_diproses'] }}</span>
                    @endif
                </a>
            @endforeach

        </div>

    </div>

    {{-- TABEL PESANAN --}}
    <div class="bg-white border border-rose-100 rounded-2xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-rose-50 text-gray-600">
                    <tr>
                        <th class="p-4">Nomor Pesanan</th>
                        <th class="p-4">Pelanggan</th>
                        <th class="p-4">Produk</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Pembayaran</th>
                        <th class="p-4">Status Pesanan</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                        <tr class="border-t border-rose-50 hover:bg-rose-50/40">

                            <td class="p-4 font-semibold whitespace-nowrap">
                                {{ $order->order_number }}
                                <p class="text-xs text-gray-400 font-normal mt-1">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </p>
                            </td>

                            <td class="p-4">
                                <p class="font-medium">
                                    {{ $order->customer_name }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $order->phone }}
                                </p>
                            </td>

                            <td class="p-4">
                                {{ $order->orderItems->count() }} jenis produk
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $order->orderItems->sum('quantity') }} item
                                </p>
                            </td>

                            <td class="p-4 font-semibold whitespace-nowrap">
                                Rp{{ number_format($order->grand_total, 0, ',', '.') }}
                            </td>

                            {{-- STATUS PEMBAYARAN --}}
                            <td class="p-4">
                                @if($order->refund_status === 'processing')
                                    <span class="bg-amber-50 text-amber-700 px-3 py-1 rounded-full text-xs whitespace-nowrap">
                                        Refund Diproses
                                    </span>
                                @elseif($order->refund_status === 'refunded')
                                    <span class="bg-purple-50 text-purple-700 px-3 py-1 rounded-full text-xs whitespace-nowrap">
                                        Dana Dikembalikan
                                    </span>
                                @elseif($order->payment_status === 'paid')
                                    <span class="bg-green-50 text-green-700 px-3 py-1 rounded-full text-xs">
                                        Lunas
                                    </span>
                                @elseif($order->payment_status === 'pending')
                                    <span class="bg-orange-50 text-orange-600 px-3 py-1 rounded-full text-xs">
                                        Menunggu
                                    </span>
                                @else
                                    <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-xs">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                @endif
                            </td>

                            {{-- STATUS PESANAN --}}
                            <td class="p-4">
                                @if($order->refund_status === 'processing')
                                    <span class="bg-amber-50 text-amber-700 px-3 py-1 rounded-full text-xs whitespace-nowrap">
                                        Refund Sedang Diproses
                                    </span>
                                @elseif($order->refund_status === 'refunded')
                                    <span class="bg-purple-50 text-purple-700 px-3 py-1 rounded-full text-xs whitespace-nowrap">
                                        Refund Berhasil
                                    </span>
                                @else
                                    <span class="bg-rose-50 text-rose-600 px-3 py-1 rounded-full text-xs">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="p-4 text-center">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                    class="inline-block bg-rose-400 hover:bg-rose-500 text-white px-4 py-2 rounded-full text-xs transition">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="p-10 text-center text-gray-400">
                                Belum ada pesanan pada kategori ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="p-5 border-t border-rose-50">
            {{ $orders->links() }}
        </div>

    </div>

</section>

@endsection
