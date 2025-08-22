@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
<div class="max-w-xl mx-auto py-12">
    <div class="bg-white shadow-xl rounded-2xl p-8 border border-pink-200">
        <h2 class="text-3xl font-bold text-center bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent mb-8">
            Tambah Kategori Baru
        </h2>
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Nama Kategori -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input
                    type="text"
                    name="nama"
                    class="w-full border border-pink-300 focus:ring-2 focus:ring-pink-400 focus:outline-none rounded-xl px-4 py-2 text-gray-700 shadow-sm"
                    placeholder="Masukkan nama kategori"
                    required
                >
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.kategori.index') }}"
                   class="px-4 py-2 rounded-xl border border-pink-400 text-pink-600 hover:bg-pink-50 transition font-medium">
                    Batal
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
