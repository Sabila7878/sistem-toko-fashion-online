@extends('layouts.app')

@section('title', $produk->nama)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-50 via-indigo-50 to-purple-50 py-8 px-4">
    <div class="max-w-6xl mx-auto">
        <!-- Tombol Kembali yang Diperbaiki -->
        <div class="mb-6">
            <a href="{{ route('produk') }}"
                class="inline-flex items-center gap-3 bg-white/80 backdrop-blur-sm
                       border border-purple-200 text-purple-700 font-medium text-sm 
                       px-6 py-3 rounded-full shadow-lg 
                       transition-all duration-300 
                       hover:bg-white hover:shadow-xl hover:scale-105 hover:border-purple-300
                       group">
                <svg class="w-4 h-4 transform transition-transform duration-300 group-hover:-translate-x-1" 
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" 
                          d="M15 19l-7-7 7-7" />
                </svg>
                <span>Kembali ke Produk</span>
            </a>
        </div>

        <!-- Card Produk yang Diperbaiki -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-8 md:p-12">
                <div class="flex flex-col lg:flex-row gap-12 items-start">
                    <!-- Gambar Produk -->
                    <div class="w-full lg:w-1/2">
                        <div class="relative group">
                            <div class="absolute inset-0 bg-gradient-to-r from-pink-200 via-purple-200 to-indigo-200 rounded-2xl blur opacity-30 group-hover:opacity-50 transition-opacity duration-300"></div>
                            <img src="{{ asset($produk->foto) }}" alt="{{ $produk->nama }}"
                                class="relative w-full h-96 object-contain rounded-2xl bg-gradient-to-br from-gray-50 to-white p-6 shadow-lg group-hover:shadow-xl transition-shadow duration-300">
                        </div>
                    </div>

                    <!-- Info Produk -->
                    <div class="w-full lg:w-1/2 space-y-6">
                        <!-- Header Produk -->
                        <div class="space-y-4">
                            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent">
                                {{ $produk->nama }}
                            </h1>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                <p class="text-2xl font-bold text-purple-700">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </p>
                            </div>
                            
                            <!-- Kategori -->
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-600">Kategori:</span>
                                <span class="px-3 py-1 bg-gradient-to-r from-purple-100 to-pink-100 text-purple-700 text-sm font-medium rounded-full">
                                    {{ $produk->kategori->nama ?? 'Umum' }}
                                </span>
                            </div>
                        </div>

                        <!-- Status Stok -->
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <span class="text-sm font-medium text-gray-600">Stok:</span>
                            @if ($produk->stok > 0)
                                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                    Tersedia ({{ $produk->stok }} pcs)
                                </span>
                            @else
                                <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">
                                    Habis
                                </span>
                            @endif
                        </div>

                        <!-- Deskripsi -->
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h3 class="font-semibold text-gray-800 mb-2">Deskripsi Produk</h3>
                            <p class="text-sm text-gray-700 leading-relaxed">
                                {!! nl2br(e($produk->deskripsi)) !!}
                            </p>
                        </div>

                        <!-- Tombol Aksi yang Diperbaiki -->
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <!-- Masukkan Keranjang -->
                                <button onclick="handleAddToCart({{ $produk->id }}, {{ $produk->stok }})"
                                    class="group bg-gradient-to-r from-indigo-500 via-purple-500 to-indigo-600 
                                           hover:from-indigo-600 hover:via-purple-600 hover:to-indigo-700 
                                           text-white font-semibold px-6 py-4 rounded-2xl shadow-lg 
                                           hover:shadow-xl transform hover:scale-105 
                                           transition-all duration-300 flex items-center justify-center gap-3
                                           disabled:opacity-50 disabled:cursor-not-allowed"
                                    {{ $produk->stok <= 0 ? 'disabled' : '' }}>
                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform duration-300" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.1 5H17M9 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM20.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                                    </svg>
                                    <span>Keranjang</span>
                                </button>

                                <!-- Beli Sekarang -->
                                <a href="{{ route('checkout.index', ['produk_id' => $produk->id, 'jumlah' => 1]) }}" 
                                   class="group bg-gradient-to-r from-pink-500 via-rose-500 to-pink-600 
                                          hover:from-pink-600 hover:via-rose-600 hover:to-pink-700 
                                          text-white font-semibold px-6 py-4 rounded-2xl shadow-lg 
                                          hover:shadow-xl transform hover:scale-105 
                                          transition-all duration-300 flex items-center justify-center gap-3">
                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform duration-300" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <span>Beli Sekarang</span>
                                </a>
                            </div>

                            <!-- Chat WhatsApp -->
                            <a href="https://wa.me/6285840339180?text=Halo%20saya%20ingin%20membeli%20produk%20{{ urlencode($produk->nama) }}"
                               class="group w-full bg-gradient-to-r from-green-500 via-emerald-500 to-green-600 
                                      hover:from-green-600 hover:via-emerald-600 hover:to-green-700 
                                      text-white font-semibold px-6 py-4 rounded-2xl shadow-lg 
                                      hover:shadow-xl transform hover:scale-105 
                                      transition-all duration-300 flex items-center justify-center gap-3">
                                <svg class="w-6 h-6 group-hover:scale-110 transition-transform duration-300" 
                                     fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488" />
                                </svg>
                                <span>Chat dengan Penjual</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function handleAddToCart(productId, stok) {
        if (stok <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Stok Habis',
                text: 'Maaf, stok produk ini sudah habis.',
                confirmButtonColor: '#8B5CF6'
            });
            return;
        }
        addToCart(productId);
    }

    function addToCart(productId) {
        // Show loading state
        const button = event.target;
        const originalText = button.innerHTML;
        button.innerHTML = '<svg class="animate-spin w-5 h-5 mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
        button.disabled = true;

        let formData = new FormData();
        formData.append('produk_id', productId);
        formData.append('jumlah', 1);

        fetch('/keranjang/tambah', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(response => {
                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Produk berhasil ditambahkan ke keranjang',
                        confirmButtonColor: '#8B5CF6',
                        timer: 2000,
                        timerProgressBar: true
                    }).then(() => {
                        window.location.href = "{{ route('keranjang.index') }}";
                    });
                } else {
                    throw new Error('Network response was not ok');
                }
            })
            .catch(error => {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Terjadi kesalahan saat menambahkan ke keranjang',
                    confirmButtonColor: '#EF4444'
                });
            })
            .finally(() => {
                // Restore button state
                button.innerHTML = originalText;
                button.disabled = false;
            });
    }
</script>

<!-- SweetAlert2 CDN (jika belum ada) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection