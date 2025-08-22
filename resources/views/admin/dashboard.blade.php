@extends('layouts.admin')

@section('title', 'Dashboard Admin - Ilmaa Collections')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-100 via-indigo-100 to-purple-100">
    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-sm shadow-lg border-b-2 border-pink-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <!-- Logo dan Nama Toko -->
                    <div class="flex-shrink-0 flex items-center">
                        <div class="h-10 w-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-lg flex items-center justify-center shadow-md transform hover:scale-105 transition-all duration-200">
                            <span class="text-white font-bold text-lg">IC</span>
                        </div>
                        <h1 class="ml-3 text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                            Ilmaa Collections
                        </h1>
                    </div>
                </div>

                <!-- User Info with Dropdown -->
                <div x-data="{ open: false }" class="relative flex items-center space-x-4">
                    <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none hover:bg-gray-50 rounded-lg p-2 transition-all duration-200">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium text-gray-700">Admin</p>
                            <p class="text-xs text-gray-500">Panel Administrator</p>
                        </div>
                        <div class="h-8 w-8 bg-gradient-to-r from-pink-400 to-purple-500 rounded-full flex items-center justify-center shadow-md">
                            <span class="text-white text-sm font-semibold">A</span>
                        </div>
                        <svg class="w-4 h-4 text-gray-600 transform transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div
                        x-show="open"
                        @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-12 w-48 bg-white/80 backdrop-blur-sm border border-gray-200 rounded-lg shadow-xl z-50"
                    >
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="block px-4 py-2 text-gray-700 hover:bg-pink-50 hover:text-pink-600 transition-colors duration-200 rounded-lg m-1">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Logout
                            </div>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Content Area -->
            <main class="flex-1 p-8">
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500 rounded-2xl p-8 mb-8 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 opacity-20">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <div class="relative z-10">
                        <h2 class="text-3xl font-bold mb-2 animate-fade-in">
                            Selamat Datang, Admin! 👋
                        </h2>
                        <p class="text-pink-100 text-lg">
                            Kelola toko Ilmaa Collections dengan mudah dari dashboard ini
                        </p>
                    </div>
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-pink-400 to-purple-400"></div>
                </div>

                <div class="bg-white/70 backdrop-blur-sm rounded-2xl shadow-xl border border-white/50 p-8">
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Total Produk -->
                        <div class="group bg-gradient-to-r from-pink-500 to-pink-600 rounded-2xl p-6 text-white transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-pink-100 text-sm font-medium">Total Produk</p>
                                    <p class="text-3xl font-bold mt-2 animate-pulse">{{ $totalProduk ?? 0 }}</p>
                                    <div class="flex items-center mt-2">
                                        <span class="text-xs text-pink-200">Produk aktif</span>
                                    </div>
                                </div>
                                <div class="bg-pink-400/30 rounded-2xl p-3 group-hover:bg-pink-300/40 transition-colors duration-300">
                                    <svg class="w-8 h-8 transform group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Total Kategori -->
                        <div class="group bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl p-6 text-white transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-purple-100 text-sm font-medium">Total Kategori</p>
                                    <p class="text-3xl font-bold mt-2 animate-pulse">{{ $totalKategori ?? 0 }}</p>
                                    <div class="flex items-center mt-2">
                                        <span class="text-xs text-purple-200">Kategori tersedia</span>
                                    </div>
                                </div>
                                <div class="bg-purple-400/30 rounded-2xl p-3 group-hover:bg-purple-300/40 transition-colors duration-300">
                                    <svg class="w-8 h-8 transform group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Pesanan Hari Ini -->
                        <div class="group bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-2xl p-6 text-white transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-emerald-100 text-sm font-medium">Pesanan Hari Ini</p>
                                    <p class="text-3xl font-bold mt-2 animate-pulse">{{ $pesananHariIni ?? 0 }}</p>
                                    <div class="flex items-center mt-2">
                                        <span class="text-xs text-emerald-200">Pesanan masuk</span>
                                    </div>
                                </div>
                                <div class="bg-emerald-400/30 rounded-2xl p-3 group-hover:bg-emerald-300/40 transition-colors duration-300">
                                    <svg class="w-8 h-8 transform group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Pendapatan Hari Ini -->
                        <div class="group bg-gradient-to-r from-amber-500 to-amber-600 rounded-2xl p-6 text-white transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-amber-100 text-sm font-medium">Pendapatan Hari Ini</p>
                                    <p class="text-2xl font-bold mt-2 animate-pulse">Rp {{ number_format($pendapatanHariIni ?? 0, 0, ',', '.') }}</p>
                                    <div class="flex items-center mt-2">
                                        <svg class="w-3 h-3 text-amber-200 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3.293 9.707a1 1 0 010-1.414l6-6a1 1 0 011.414 0l6 6a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L4.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-xs text-amber-200">+12% dari kemarin</span>
                                    </div>
                                </div>
                                <div class="bg-amber-400/30 rounded-2xl p-3 group-hover:bg-amber-300/40 transition-colors duration-300">
                                    <svg class="w-8 h-8 transform group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-gradient-to-r from-pink-50 to-purple-50 rounded-2xl p-8 border border-pink-100/50">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h3 class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                                    Quick Actions ⚡
                                </h3>
                                <p class="text-gray-600 mt-1">Aksi cepat untuk mengelola toko Anda</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Tambah Produk -->
                            <a href="{{ route('admin.produk.create') }}" class="group bg-white hover:bg-pink-50 border-2 border-pink-200 hover:border-pink-300 rounded-2xl p-6 text-center transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg block">
                                <div class="text-pink-600 mb-4 transform group-hover:scale-110 transition-transform duration-300">
                                    <div class="bg-pink-100 group-hover:bg-pink-200 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-2 transition-colors duration-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="font-semibold text-gray-700 text-lg">Tambah Produk</span>
                                <p class="text-sm text-gray-500 mt-2">Tambahkan produk baru ke koleksi</p>
                                <div class="mt-3 flex items-center justify-center text-pink-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <span class="text-sm mr-1">Klik untuk mulai</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </a>

                            <!-- Tambah Kategori -->
                            <a href="{{ route('admin.kategori.create') }}" class="group bg-white hover:bg-purple-50 border-2 border-purple-200 hover:border-purple-300 rounded-2xl p-6 text-center transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg block">
                                <div class="text-purple-600 mb-4 transform group-hover:scale-110 transition-transform duration-300">
                                    <div class="bg-purple-100 group-hover:bg-purple-200 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-2 transition-colors duration-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10l-4 12H7l4-12z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="font-semibold text-gray-700 text-lg">Tambah Kategori</span>
                                <p class="text-sm text-gray-500 mt-2">Buat kategori produk baru</p>
                                <div class="mt-3 flex items-center justify-center text-purple-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <span class="text-sm mr-1">Klik untuk mulai</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </a>

                            <!-- Lihat Laporan -->
                            <a href="/#" class="group bg-white hover:bg-indigo-50 border-2 border-indigo-200 hover:border-indigo-300 rounded-2xl p-6 text-center transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg block">
                                <div class="text-indigo-600 mb-4 transform group-hover:scale-110 transition-transform duration-300">
                                    <div class="bg-indigo-100 group-hover:bg-indigo-200 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-2 transition-colors duration-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="font-semibold text-gray-700 text-lg">Lihat Laporan</span>
                                <p class="text-sm text-gray-500 mt-2">Analisis dan laporan penjualan</p>
                                <div class="mt-3 flex items-center justify-center text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <span class="text-sm mr-1">Klik untuk mulai</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Recent Activity Section -->
                    <div class="mt-8 bg-gradient-to-r from-indigo-50 to-pink-50 rounded-2xl p-8 border border-indigo-100/50">
                        <h3 class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-pink-600 bg-clip-text text-transparent mb-6">
                            📊 Ringkasan Aktivitas
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-white/70 backdrop-blur-sm rounded-xl p-4 border border-white/50">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3 animate-pulse"></div>
                                    <span class="text-sm text-gray-600">Sistem berjalan normal</span>
                                </div>
                            </div>
                            <div class="bg-white/70 backdrop-blur-sm rounded-xl p-4 border border-white/50">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-3 animate-pulse"></div>
                                    <span class="text-sm text-gray-600">Database tersinkronisasi</span>
                                </div>
                            </div>
                            <div class="bg-white/70 backdrop-blur-sm rounded-xl p-4 border border-white/50">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-purple-500 rounded-full mr-3 animate-pulse"></div>
                                    <span class="text-sm text-gray-600">Backup terbaru: Hari ini</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Enhanced Footer -->
            <footer class="bg-white/80 backdrop-blur-sm border-t border-gray-200 mt-auto">
                <div class="max-w-7xl mx-auto py-6 px-8">
                    <div class="flex flex-col md:flex-row justify-center items-center text-center">
                        <div>
                            <p class="text-sm text-gray-600 flex items-center justify-center">
                                © 2025 Ilmaa Collections. All rights reserved.
                                <span class="ml-2 text-pink-500">❤️</span>
                            </p>
                            <p class="text-xs text-gray-500 mt-1 flex items-center justify-center">
                                Admin Panel v1.0 
                                <span class="ml-2 w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                <span class="ml-1 text-green-600">Online</span>
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</div>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fade-in 0.6s ease-out;
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #ec4899, #8b5cf6);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(to bottom, #db2777, #7c3aed);
}
</style>

@endsection