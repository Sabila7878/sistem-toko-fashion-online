@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Checkout</h1>
        <nav class="flex mt-3" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700">Home</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('keranjang.index') }}" class="ml-1 text-gray-500 hover:text-gray-700">Keranjang</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-700 font-medium">Checkout</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Informasi Pembeli & Pengiriman -->
        <div class="lg:col-span-2">
            <form id="checkoutForm" action="{{ route('checkout.beli') }}" method="POST">
                @csrf
                
                <!-- Informasi Kontak -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h2 class="text-xl font-semibold mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Informasi Kontak
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                            <input type="text" name="nama_lengkap" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ old('nama_lengkap', auth()->user()->name ?? '') }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input type="email" name="email" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ old('email', auth()->user()->email ?? '') }}">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon *</label>
                            <input type="tel" name="telepon" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="08xxxxxxxxx" value="{{ old('telepon') }}">
                        </div>
                    </div>
                </div>

                <!-- Alamat Pengiriman -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h2 class="text-xl font-semibold mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Alamat Pengiriman
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap *</label>
                            <textarea name="alamat" rows="3" required 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Jalan, RT/RW, Nomor Rumah">{{ old('alamat') }}</textarea>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi *</label>
                                <select name="provinsi" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Pilih Provinsi</option>
                                    <option value="lampung" {{ old('provinsi') == 'lampung' ? 'selected' : '' }}>Lampung</option>
                                    <!-- Tambahkan provinsi lainnya -->
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten *</label>
                                <select name="kota" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Pilih Kota</option>
                                    <option value="bandar-lampung" {{ old('kota') == 'bandar-lampung' ? 'selected' : '' }}>Bandar Lampung</option>
                                    <!-- Tambahkan kota lainnya -->
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
                                <input type="text" name="kecamatan" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       value="{{ old('kecamatan') }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Pos *</label>
                                <input type="text" name="kode_pos" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="35xxx" value="{{ old('kode_pos') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Metode Pengiriman -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h2 class="text-xl font-semibold mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                        Metode Pengiriman
                    </h2>
                    <div class="space-y-3">
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-blue-300 cursor-pointer">
                            <input type="radio" name="metode_pengiriman" value="reguler" class="mr-3" checked>
                            <div class="flex-1">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium">Reguler (3-4 hari)</p>
                                        <p class="text-sm text-gray-500">Pengiriman standar</p>
                                    </div>
                                    <span class="font-medium text-green-600">Rp 10.000</span>
                                </div>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-blue-300 cursor-pointer">
                            <input type="radio" name="metode_pengiriman" value="express" class="mr-3">
                            <div class="flex-1">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium">Express (1-2 hari)</p>
                                        <p class="text-sm text-gray-500">Pengiriman cepat</p>
                                    </div>
                                    <span class="font-medium text-green-600">Rp 25.000</span>
                                </div>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-blue-300 cursor-pointer">
                            <input type="radio" name="metode_pengiriman" value="same-day" class="mr-3">
                            <div class="flex-1">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium">Same Day (Hari ini)</p>
                                        <p class="text-sm text-gray-500">Khusus area Bandar Lampung</p>
                                    </div>
                                    <span class="font-medium text-green-600">Rp 35.000</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        Metode Pembayaran
                    </h2>
                    <div class="space-y-3">
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-blue-300 cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="transfer" class="mr-3" checked>
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded mr-3 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm0 2h12v8H4V6z"></path>
                                    </svg>
                                </div>
                                <span class="font-medium">Transfer Bank</span>
                            </div>
                        </label>
                        
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-blue-300 cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="cod" class="mr-3">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-orange-100 rounded mr-3 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm0 2h12v8H4V6z"></path>
                                    </svg>
                                </div>
                                <span class="font-medium">Cash on Delivery (COD)</span>
                            </div>
                        </label>
                    </div>
                </div>
            </form>
        </div>

        <!-- Ringkasan Pesanan -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h2 class="text-xl font-semibold mb-4">Ringkasan Pesanan</h2>
                
                <!-- Item yang dibeli -->
                <div class="space-y-3 mb-6">
                    @php
                        $subtotal = 0;
                    @endphp
                    @foreach($keranjang as $item)
                        @php
                            $subtotal += $item['harga'] * $item['jumlah'];
                        @endphp
                        <div class="flex items-center">
                            <img src="{{ asset($item['foto']) }}" alt="{{ $item['nama'] }}" 
                                 class="w-12 h-12 object-cover rounded">
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $item['nama'] }}</p>
                                <p class="text-sm text-gray-500">{{ $item['jumlah'] }}x</p>
                            </div>
                            <span class="text-sm font-medium">
                                Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <hr class="my-4">

                <!-- Kalkulasi harga -->
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span>Subtotal ({{ count($keranjang) }} item)</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>Ongkos Kirim</span>
                        <span id="ongkir">Rp 10.000</span>
                    </div>
                    <div class="flex justify-between text-sm text-green-600">
                        <span>Diskon</span>
                        <span>- Rp 0</span>
                    </div>
                    <hr class="my-2">
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span id="total">Rp {{ number_format($subtotal + 10000, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Kode Promo -->
                <div class="mt-6">
                    <div class="flex">
                        <input type="text" placeholder="Kode promo" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="button" 
                                class="px-4 py-2 bg-gray-200 text-gray-700 border border-gray-300 border-l-0 rounded-r-md hover:bg-gray-300">
                            Terapkan
                        </button>
                    </div>
                </div>

               <!-- Tombol Checkout -->
                <button type="button" id="btnBayar"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg mt-6 transition duration-200">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-4a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Bayar Sekarang
                </button>

                <!-- Garansi -->
                <div class="mt-4 text-center">
                    <div class="flex items-center justify-center text-xs text-gray-500">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        Transaksi aman & terpercaya
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const pengirimanInputs = document.querySelectorAll('input[name="metode_pengiriman"]');
    const ongkirElement = document.getElementById('ongkir');
    const totalElement = document.getElementById('total');
    const subtotal = {{ $subtotal }};

    const ongkirRates = {
        'reguler': 10000,
        'express': 25000,
        'same-day': 35000
    };

    pengirimanInputs.forEach(input => {
        input.addEventListener('change', function() {
            const ongkir = ongkirRates[this.value];
            ongkirElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(ongkir);
            totalElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal + ongkir);
        });
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('btnBayar').addEventListener('click', function () {
    Swal.fire({
        icon: 'success',
        title: 'Pembayaran Berhasil!',
        text: 'Pesanan kamu sedang diproses.',
        confirmButtonColor: '#3085d6',
    }).then(() => {
        window.location.href = "{{ route('pesanan.index') }}";
    });
});
</script>
@endsection