@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-100 via-indigo-100 to-purple-100 py-12 px-4">
    <div class="max-w-7xl mx-auto">

        <!-- Judul -->
        <h1 class="text-3xl font-bold text-center text-pink-600 mb-8">Daftar Produk Fashion</h1>

        <!-- Filter dan Pencarian -->
        <div class="flex flex-col md:flex-row justify-center items-center gap-4 mb-10">

            <!-- Filter Kategori -->
            <form method="GET" action="{{ route('produk') }}">
                <div class="relative inline-block">
                    <select name="kategori" onchange="this.form.submit()"
                        class="appearance-none pr-10 pl-4 py-2 rounded-xl border border-pink-300 bg-white text-gray-700 shadow">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ $kategoriId == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                        @endforeach
                    </select>
                    <!-- Ikon panah -->
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-pink-400">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M5.23 7.21a.75.75 0 011.06.02L10 11.584l3.71-4.354a.75.75 0 111.14.976l-4.25 5a.75.75 0 01-1.14 0l-4.25-5a.75.75 0 01.02-1.06z"
                                  clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </form>

            <!-- Form Pencarian -->
            <form method="GET" action="{{ route('produk') }}" class="flex items-center">
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Cari produk..."
                       class="px-4 py-2 rounded-l-xl border-t border-l border-b border-pink-300 bg-white text-gray-700 shadow focus:outline-none focus:ring-2 focus:ring-pink-300">
                <button type="submit"
                        class="px-4 py-2 bg-pink-500 text-white rounded-r-xl hover:bg-pink-600 transition shadow">
                    Cari
                </button>
            </form>
        </div>

        <!-- Grid Produk -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse ($produks as $produk)
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl hover:scale-105 transition transform duration-300">
                <img src="{{ asset($produk->foto) }}" alt="Foto Produk"
                class="w-full h-48 object-contain bg-white p-2 rounded-t-2xl">
                <div class="p-4">
                    <h2 class="text-xl font-semibold text-pink-600 mb-1">{{ $produk->nama }}</h2>
                    <p class="text-sm text-gray-600 mb-2">Kategori: {{ $produk->kategori->nama ?? '-' }}</p>
                    <p class="text-lg font-bold text-purple-700 mb-2">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                    <p class="inline-block text-xs font-semibold px-3 py-1 rounded-full mb-3
                    {{ $produk->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    @if ($produk->stok > 0)
                        Stok: Tersedia ({{ $produk->stok }} pcs)
                    @else
                        Stok: Habis
                    @endif
                </p>

                    <a href="{{ route('produk.show', $produk->id) }}"
                       class="inline-block bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600 transition text-sm">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @empty
            <p class="col-span-3 text-center text-gray-600 text-lg">Tidak ada produk ditemukan.</p>
            @endforelse
        </div>
        <!-- Pagination -->
         <div class="mt-10 flex justify-center">
         {{ $produks->links('pagination::tailwind') }}
         </div>
        </div>
    </div>
</div>
@endsection
