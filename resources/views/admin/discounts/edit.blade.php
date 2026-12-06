
@extends('layouts.admin')

@section('title', 'Edit Diskon - Lumière')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">

    <div class="mb-8">
        <a href="{{ route('admin.discounts.index') }}"
           class="text-sm text-pink-600 hover:underline">
            ← Kembali ke Kelola Diskon
        </a>

        <h1 class="text-3xl font-bold text-gray-800 mt-4">
            Edit Diskon
        </h1>

        <p class="text-gray-500 mt-2">
            Perbarui informasi promo Lumière Skincare.
        </p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.discounts.update', $discount) }}"
          method="POST"
          class="bg-white rounded-2xl shadow-sm border p-8 space-y-5">

        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-2">
                Nama Diskon
            </label>
            <input type="text" name="name"
                   value="{{ old('name', $discount->name) }}"
                   required
                   class="w-full border rounded-xl px-4 py-3">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">
                Jenis Promo
            </label>
            <select name="scope" required
                    class="w-full border rounded-xl px-4 py-3">
                <option value="product"
                    @selected(old('scope', $discount->scope) === 'product')>
                    Diskon Produk
                </option>
                <option value="cart"
                    @selected(old('scope', $discount->scope) === 'cart')>
                    Diskon Keranjang
                </option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">
                Tipe Diskon
            </label>
            <select name="type" id="discountType" required
                    class="w-full border rounded-xl px-4 py-3">
                <option value="percentage"
                    @selected(old('type', $discount->type) === 'percentage')>
                    Persentase (%)
                </option>
                <option value="fixed"
                    @selected(old('type', $discount->type) === 'fixed')>
                    Potongan Nominal (Rp)
                </option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">
                Nilai Diskon
            </label>
            <input type="number" name="value"
                   value="{{ old('value', $discount->value) }}"
                   min="0.01" step="0.01"
                   required
                   class="w-full border rounded-xl px-4 py-3">

            <p id="discountHint" class="text-xs text-gray-400 mt-2">
                Masukkan persentase antara 0,01 sampai 100.
            </p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">
                Minimal Pembelian (Rp)
            </label>
            <input type="number" name="min_purchase"
                   value="{{ old('min_purchase', $discount->min_purchase) }}"
                   min="0" step="0.01"
                   class="w-full border rounded-xl px-4 py-3">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium mb-2">
                    Tanggal Mulai
                </label>
                <input type="date" name="start_date"
                       value="{{ old('start_date', $discount->start_date ? \Carbon\Carbon::parse($discount->start_date)->format('Y-m-d') : '') }}"
                       class="w-full border rounded-xl px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Tanggal Berakhir
                </label>
                <input type="date" name="end_date"
                       value="{{ old('end_date', $discount->end_date ? \Carbon\Carbon::parse($discount->end_date)->format('Y-m-d') : '') }}"
                       class="w-full border rounded-xl px-4 py-3">
            </div>
        </div>

        <div class="flex items-center gap-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1"
                   @checked(old('is_active', $discount->is_active ? '1' : '0') == '1')
                   class="accent-pink-600 w-4 h-4">

            <label class="text-sm text-gray-700">
                Aktifkan diskon
            </label>
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-xl">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.discounts.index') }}"
               class="border px-6 py-3 rounded-xl text-gray-600">
                Batal
            </a>
        </div>

    </form>
</div>

<script>
    const discountType = document.getElementById('discountType');
    const discountHint = document.getElementById('discountHint');

    function updateDiscountHint() {
        discountHint.textContent =
            discountType.value === 'percentage'
                ? 'Masukkan persentase antara 0,01 sampai 100.'
                : 'Masukkan nominal potongan dalam Rupiah.';
    }

    discountType.addEventListener('change', updateDiscountHint);
    updateDiscountHint();
</script>
@endsection
