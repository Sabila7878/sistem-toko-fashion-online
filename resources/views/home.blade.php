@extends('layouts.app')

@section('title', 'home')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-pink-50 to-indigo-100 relative overflow-hidden">
    <!-- Background decorative elements -->
    <div class="absolute top-0 left-0 w-72 h-72 bg-gradient-to-br from-pink-400/20 to-purple-400/20 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-gradient-to-br from-indigo-400/20 to-cyan-400/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
    
    <div class="relative z-10 py-16 px-4">
        <!-- Hero Section -->
        <div class="text-center mb-20 animate-fade-in">
            <div class="mb-6">
                <h1 class="text-6xl md:text-7xl font-black bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent mb-4 leading-tight">
                    Fashion
                    <span class="block text-5xl md:text-6xl">Collection</span>
                </h1>
                <div class="w-24 h-1 bg-gradient-to-r from-pink-500 to-purple-500 mx-auto mb-6 rounded-full"></div>
            </div>
            <p class="text-gray-600 text-xl md:text-2xl font-light max-w-2xl mx-auto leading-relaxed">
                Temukan gaya terdepan dan ekspresikan kepribadian unikmu dengan koleksi fashion terbaru kami
            </p>
            <div class="mt-8">
                <button class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-8 py-4 rounded-full font-semibold text-lg shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 hover:from-pink-600 hover:to-purple-700">
                    Jelajahi Koleksi ✨
                </button>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-20 max-w-4xl mx-auto">
            @php
                $stats = [
                    ['number' => '1000+', 'label' => 'Produk Fashion'],
                    ['number' => '50K+', 'label' => 'Pelanggan Puas'],
                    ['number' => '99%', 'label' => 'Rating Kepuasan'],
                    ['number' => '24/7', 'label' => 'Customer Support']
                ];
            @endphp
            @foreach ($stats as $stat)
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 text-center shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 border border-white/50">
                    <div class="text-3xl font-black text-purple-600 mb-2">{{ $stat['number'] }}</div>
                    <div class="text-gray-600 font-medium text-sm">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>

        <!-- Kategori Produk -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Kategori 
                    <span class="bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Pilihan</span>
                </h2>
                <p class="text-gray-600 text-lg">Pilih kategori yang sesuai dengan gaya hidupmu</p>
            </div>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">
                @php
                    $kategori = [
                        ['name' => 'Baju Pria', 'icon' => '👔', 'color' => 'from-blue-500 to-cyan-500'],
                        ['name' => 'Baju Wanita', 'icon' => '👗', 'color' => 'from-pink-500 to-rose-500'],
                        ['name' => 'Jaket', 'icon' => '🧥', 'color' => 'from-gray-500 to-slate-600'],
                        ['name' => 'Jam Tangan', 'icon' => '⌚', 'color' => 'from-amber-500 to-orange-500'],
                        ['name' => 'Sepatu', 'icon' => '👟', 'color' => 'from-green-500 to-emerald-500'],
                        ['name' => 'Kacamata', 'icon' => '🕶️', 'color' => 'from-purple-500 to-violet-500'],
                        ['name' => 'Dompet', 'icon' => '👛', 'color' => 'from-red-500 to-pink-500'],
                        ['name' => 'Aksesoris', 'icon' => '💍', 'color' => 'from-indigo-500 to-purple-500']
                    ];
                @endphp
                @foreach ($kategori as $item)
                    <a href="#" class="group relative bg-white/80 backdrop-blur-sm border border-white/50 shadow-lg hover:shadow-2xl transition-all duration-500 rounded-3xl p-8 text-center overflow-hidden transform hover:scale-105 hover:-rotate-1">
                        <!-- Background gradient on hover -->
                        <div class="absolute inset-0 bg-gradient-to-br {{ $item['color'] }} opacity-0 group-hover:opacity-10 transition-opacity duration-500 rounded-3xl"></div>
                        
                        <!-- Content -->
                        <div class="relative z-10">
                            <div class="text-4xl mb-4 transform group-hover:scale-110 transition-transform duration-300">
                                {{ $item['icon'] }}
                            </div>
                            <h3 class="font-bold text-gray-800 text-lg mb-2 group-hover:text-transparent group-hover:bg-gradient-to-r group-hover:{{ $item['color'] }} group-hover:bg-clip-text transition-all duration-300">
                                {{ $item['name'] }}
                            </h3>
                            <div class="w-8 h-0.5 bg-gradient-to-r {{ $item['color'] }} mx-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Newsletter Section -->
        <div class="mb-20 max-w-4xl mx-auto">
            <div class="bg-gradient-to-r from-pink-500 via-purple-600 to-indigo-600 rounded-3xl p-8 md:p-12 text-center text-white shadow-2xl">
                <h3 class="text-3xl md:text-4xl font-bold mb-4">Dapatkan Update Terbaru!</h3>
                <p class="text-pink-100 text-lg mb-8 max-w-2xl mx-auto">
                    Jadilah yang pertama tahu tentang koleksi terbaru, diskon eksklusif, dan fashion tips dari para ahli
                </p>
                <div class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                    <input type="email" placeholder="Masukkan email kamu..." class="flex-1 px-6 py-4 rounded-full text-gray-800 font-medium focus:outline-none focus:ring-4 focus:ring-white/30">
                    <button class="bg-white text-purple-600 px-8 py-4 rounded-full font-bold hover:bg-gray-100 transform hover:scale-105 transition-all duration-300 shadow-lg">
                        Subscribe 💌
                    </button>
                </div>
            </div>  
        </div>
    </div>
</div>

<style>
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 1s ease-out;
}
</style>
@endsection
