@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-100 via-purple-100 to-indigo-100 py-12 px-4">
    <div class="max-w-3xl mx-auto bg-white shadow-xl rounded-2xl p-8 border border-pink-200">
        <h2 class="text-3xl font-bold text-center bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent mb-8">
            Tambah Produk Baru
        </h2>

        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Nama Produk -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                <input type="text" name="nama"
                    class="w-full border border-pink-300 rounded-xl px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                    placeholder="Masukkan nama produk" required>
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select name="kategori_id"
                    class="w-full border border-pink-300 rounded-xl px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                    required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Harga -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
                <input type="number" name="harga"
                    class="w-full border border-pink-300 rounded-xl px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                    placeholder="Masukkan harga produk" required>
            </div>

            <!-- Kapasitas / Jumlah Stok -->
            <div>
            <label for="stok" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Stok</label>
            <input type="number" name="stok" id="stok" min="0"
                class="w-full border border-pink-300 rounded-xl px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                placeholder="Masukkan jumlah stok (contoh: 20 pcs)" required>
            </div>

            <!-- Foto Produk -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Produk</label>
                <input type="file" name="foto" accept="image/*"
                    class="w-full border border-pink-300 rounded-xl px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                    required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="4"
                    class="w-full border border-pink-300 rounded-xl px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                    placeholder="Deskripsi singkat tentang produk..."></textarea>
            </div>

            <!-- Tombol -->
            <div class="flex justify-between pt-4">
                <a href="{{ route('admin.produk.index') }}"
                    class="px-4 py-2 rounded-xl border border-pink-400 text-pink-600 hover:bg-pink-50 transition font-medium">
                    Kembali
                </a>
                <button type="submit"
                    class="px-4 py-2 bg-gradient-to-r from-pink-500 to-purple-500 hover:from-pink-600 hover:to-purple-600 text-white rounded-xl font-semibold shadow-md transition-all">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
