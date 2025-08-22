@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-100 via-indigo-100 to-purple-100 pt-20">
    <div class="max-w-xl mx-auto bg-white shadow-xl rounded-2xl p-8">
        <h2 class="text-2xl font-bold text-indigo-600 text-center mb-6">Edit Kategori</h2>

        <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Kategori</label>
                <input type="text" name="nama" value="{{ $kategori->nama }}" class="w-full border border-pink-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-300" required>
            </div>

            <div class="flex justify-between mt-4">
                <a href="{{ route('admin.kategori.index') }}" class="bg-gray-200 text-gray-700 font-semibold px-4 py-2 rounded-xl hover:bg-gray-300">Batal</a>
                <button type="submit" class="bg-pink-500 hover:bg-pink-600 text-white font-semibold px-6 py-2 rounded-xl">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
