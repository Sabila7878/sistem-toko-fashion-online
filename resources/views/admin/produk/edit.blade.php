@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-xl rounded-2xl p-8">
    <h2 class="text-2xl font-bold text-indigo-600 text-center mb-6">Edit Produk</h2>

    <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
            <input type="text" name="nama" value="{{ $produk->nama }}" class="w-full border border-pink-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-300" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Kategori</label>
            <select name="kategori_id" class="w-full border border-pink-300 rounded-xl px-4 py-2" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @if($produk->kategori_id == $kategori->id) selected @endif>{{ $kategori->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Harga</label>
                <input type="number" name="harga" value="{{ $produk->harga }}" class="w-full border border-pink-300 rounded-xl px-4 py-2" required>
            </div>

            <div>
            <label class="block text-sm font-medium text-gray-700">Jumlah Stok</label>
            <input type="number" name="stok" value="{{ $produk->stok }}" min="0"
                class="w-full border border-pink-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-300"
                required>
            </div>

        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Foto Produk</label>
            @if($produk->foto)
                <img src="/{{ $produk->foto }}" alt="Foto Produk" class="h-24 mb-2 rounded-md shadow">
            @endif
            <input type="file" name="foto" accept="image/*" class="w-full border border-pink-300 rounded-xl px-4 py-2">
            <small class="text-gray-500">Kosongkan jika tidak ingin mengganti foto.</small>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="w-full border border-pink-300 rounded-xl px-4 py-2">{{ $produk->deskripsi }}</textarea>
        </div>

        <div class="flex justify-between mt-4">
            <a href="{{ route('admin.produk.index') }}" class="bg-gray-200 text-gray-700 font-semibold px-4 py-2 rounded-xl hover:bg-gray-300">Batal</a>
            <button type="submit" class="bg-pink-500 hover:bg-pink-600 text-white font-semibold px-6 py-2 rounded-xl">Update</button>
        </div>
    </form>
</div>
@endsection
