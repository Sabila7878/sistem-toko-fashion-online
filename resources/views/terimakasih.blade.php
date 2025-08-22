@extends('layouts.app')

@section('title', 'Terima Kasih')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-100 via-indigo-100 to-purple-100 flex items-center justify-center px-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-8 text-center">

        <!-- Icon -->
        <div class="mb-6">
            <svg class="mx-auto w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2l4 -4m6 2a9 9 0 1 1 -18 0a9 9 0 0 1 18 0z" />
            </svg>
        </div>

        <!-- Title -->
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Pembayaran Berhasil!</h1>
        <p class="text-gray-600 mb-6">Terima kasih sudah berbelanja di <strong>Fashion Store</strong>. Pesanan kamu sedang diproses.</p>

        <!-- Ringkasan Pesanan -->
        @if(session('order'))
        <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left">
            <p class="text-sm text-gray-500 mb-2">Ringkasan Pesanan:</p>
            <ul class="text-gray-700 text-sm space-y-1">
                <li><strong>No. Pesanan:</strong> {{ session('order')->id }}</li>
                <li><strong>Tanggal:</strong> {{ session('order')->created_at->format('d M Y') }}</li>
                <li><strong>Total:</strong> Rp{{ number_format(session('order')->total, 0, ',', '.') }}</li>
            </ul>
        </div>
        @endif

        <!-- Tombol Aksi -->
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('produk.index') }}"
                class="w-full bg-pink-500 hover:bg-pink-600 text-white py-2 px-4 rounded-lg font-medium transition">
                Lanjut Belanja
            </a>
            <a href="{{ route('pesanan.index') }}"
                class="w-full bg-indigo-500 hover:bg-indigo-600 text-white py-2 px-4 rounded-lg font-medium transition">
                Lihat Pesanan
            </a>
        </div>
    </div>
</div>
@endsection
