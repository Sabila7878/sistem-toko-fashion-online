<nav class="bg-gradient-to-r from-pink-50 to-purple-50 shadow-lg border-b border-pink-100 backdrop-blur-sm" 
     x-data="{ open: false }">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            <!-- Logo dan Judul -->
            <div class="flex items-center space-x-3">
                <div class="h-10 w-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-lg">IC</span>
                </div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                    Ilmaa Collections
                </h1>
            </div>

            <!-- Menu Navigasi Desktop -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="/" class="relative group px-4 py-2 text-gray-700 font-semibold hover:text-pink-600 transition-all duration-300">
                    <span class="relative z-10">Beranda</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-pink-100 to-purple-100 rounded-full opacity-0 group-hover:opacity-100 scale-0 group-hover:scale-100 transition-all duration-300"></div>
                </a>
                <a href="/produk" class="relative group px-4 py-2 text-gray-700 font-semibold hover:text-pink-600 transition-all duration-300">
                    <span class="relative z-10">Produk</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-pink-100 to-purple-100 rounded-full opacity-0 group-hover:opacity-100 scale-0 group-hover:scale-100 transition-all duration-300"></div>
                </a>
                <a href="/tentang-kami" class="relative group px-4 py-2 text-gray-700 font-semibold hover:text-pink-600 transition-all duration-300">
                    <span class="relative z-10">Tentang Kami</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-pink-100 to-purple-100 rounded-full opacity-0 group-hover:opacity-100 scale-0 group-hover:scale-100 transition-all duration-300"></div>
                </a>

                <!-- Icon Keranjang Desktop -->
                <a href="/keranjang" class="relative text-gray-700 hover:text-pink-600 transition-colors">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <span id="cart-count" class="absolute -top-2 -right-2 bg-pink-500 text-white text-xs rounded-full px-1.5">
                        {{ session('keranjang_total', 0) }}
                    </span>
                </a>
            </div>

            <!-- Hamburger & Keranjang Mobile -->
            <div class="md:hidden flex items-center space-x-4">
                <!-- Icon Keranjang Mobile -->
                <a href="/keranjang" class="relative text-gray-700 hover:text-pink-600 transition-colors">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <span id="cart-count" class="absolute -top-2 -right-2 bg-pink-500 text-white text-xs rounded-full px-1.5">
                        {{ array_sum(array_column(session('keranjang', []), 'jumlah')) }}
                    </span>
                </a>
                <!-- Hamburger -->
                <button @click="open = !open" class="text-pink-500 hover:text-pink-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-transition 
         class="md:hidden px-6 pb-6 pt-4 space-y-4 bg-white border-t border-pink-100 shadow-inner" 
         @click.away="open = false">
        <a href="/" class="block text-gray-700 font-semibold hover:text-pink-600">Beranda</a>
        <a href="/produk" class="block text-gray-700 font-semibold hover:text-pink-600">Produk</a>
        <a href="/tentang-kami" class="block text-gray-700 font-semibold hover:text-pink-600">Tentang Kami</a>

        <!-- Sosial Media Mobile -->
        <div class="pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600 font-semibold mb-2">Ikuti kami:</p>
            <div class="flex space-x-6">
                <a href="https://instagram.com/ilmaa.collection" target="_blank" class="text-pink-500 hover:text-pink-700">
                    <i class="fab fa-instagram text-xl"></i>
                </a>
                <a href="https://wa.me/6285840339180" target="_blank" class="text-green-500 hover:text-green-600">
                    <i class="fab fa-whatsapp text-xl"></i>
                </a>
            </div>
        </div>
    </div>
</nav>
