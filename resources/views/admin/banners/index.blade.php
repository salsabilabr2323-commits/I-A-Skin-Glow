
@extends('layouts.admin')

@section('content')
<div class="p-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Banner</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola banner promosi yang ditampilkan di halaman utama toko.
            </p>
        </div>

        <a href="{{ route('admin.banners.create') }}"
            class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-3 rounded-xl text-sm font-medium">
            + Tambah Banner
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Banner</th>
                        <th class="px-5 py-4">Judul</th>
                        <th class="px-5 py-4">Urutan</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Periode</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($banners as $banner)
                        <tr>
                            <td class="px-5 py-4">
                                {{ $banners->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <img
                                    src="{{ asset('storage/' . $banner->image) }}"
                                    alt="{{ $banner->title }}"
                                    class="w-28 h-16 object-cover rounded-lg"
                                >
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $banner->title }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $banner->sort_order }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($banner->is_active)
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                <div>
                                    Mulai:
                                    {{ $banner->start_at?->format('d/m/Y') ?? '-' }}
                                </div>
                                <div>
                                    Selesai:
                                    {{ $banner->end_at?->format('d/m/Y') ?? '-' }}
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.banners.edit', $banner) }}"
                                        class="bg-blue-100 text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-200">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.banners.destroy', $banner) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus banner ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-100 text-red-600 px-3 py-2 rounded-lg hover:bg-red-200">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-500">
                                Belum ada banner. Silakan tambahkan banner pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4">
            {{ $banners->links() }}
        </div>
    </div>

</div>
@endsection
