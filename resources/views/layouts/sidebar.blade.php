<style>
    /* Efek transisi background & border yang lebih smooth */
    .menu-active {
        background-size: 200% auto;
        transition: all 0.3s ease-in-out;
    }
    .menu-inactive:hover {
        background-size: 200% auto;
        transition: all 0.3s ease-in-out;
    }
</style>

<div class="w-64 bg-white shadow-lg min-h-screen">
    <div class="p-6">
        <div class="space-y-2">
            <!-- Dashboard Menu -->
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center px-4 py-3 rounded-lg border-l-4 transition-all duration-300 ease-in-out
               {{ request()->is('admin/dashboard') 
                   ? 'menu-active bg-gradient-to-r from-pink-50 to-purple-50 text-pink-600 border-pink-500' 
                   : 'menu-inactive text-gray-700 border-transparent hover:bg-gradient-to-r hover:from-pink-50 hover:to-purple-50 hover:text-pink-600 hover:border-pink-300' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 5a2 2 0 012-2h4a2 2 0 012 2v3H8V5z" />
                </svg>
                Dashboard
            </a>

            <!-- Produk Menu -->
            <a href="{{ url('admin/produk') }}"
               class="flex items-center px-4 py-3 rounded-lg border-l-4 transition-all duration-300 ease-in-out
               {{ request()->is('admin/produk*') 
                   ? 'menu-active bg-gradient-to-r from-pink-50 to-purple-50 text-pink-600 border-pink-500' 
                   : 'menu-inactive text-gray-700 border-transparent hover:bg-gradient-to-r hover:from-pink-50 hover:to-purple-50 hover:text-pink-600 hover:border-pink-300' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                Produk
            </a>

            <!-- Kategori Menu -->
            <a href="{{ url('admin/kategori') }}"
               class="flex items-center px-4 py-3 rounded-lg border-l-4 transition-all duration-300 ease-in-out
               {{ request()->is('admin/kategori*') 
                   ? 'menu-active bg-gradient-to-r from-pink-50 to-purple-50 text-pink-600 border-pink-500' 
                   : 'menu-inactive text-gray-700 border-transparent hover:bg-gradient-to-r hover:from-pink-50 hover:to-purple-50 hover:text-pink-600 hover:border-pink-300' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                Kategori
                </a>

                <!-- Pesanan Menu -->
                <a href="{{ route('admin.pesanan.index') }}"
                   class="flex items-center px-4 py-3 rounded-lg border-l-4 transition-all duration-300 ease-in-out
                   {{ request()->is('admin/pesanan*') 
                       ? 'menu-active bg-gradient-to-r from-pink-50 to-purple-50 text-pink-600 border-pink-500' 
                       : 'menu-inactive text-gray-700 border-transparent hover:bg-gradient-to-r hover:from-pink-50 hover:to-purple-50 hover:text-pink-600 hover:border-pink-300' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h18M9 7h6m-9 4h12m-9 4h6m-9 4h12" />
                    </svg>
                    Data Pesanan
                </a>

            <!-- Divider -->
            <div class="pt-4 mt-4 border-t border-gray-200"></div>
        </div>
    </div>
</div>
