@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-6xl mx-auto py-10">
    <h1 class="text-2xl font-bold mb-5">Keranjang Belanja</h1>

    @if(count($keranjang) > 0)
    <form id="keranjang-form">
        <!-- Header Table -->
        <div class="bg-gray-50 p-4 rounded-t-lg">
            <div class="grid grid-cols-12 gap-4 items-center font-semibold text-gray-700">
                <div class="col-span-1">
                    <input type="checkbox" id="select-all" class="w-4 h-4 text-green-600 bg-gray-100 border-gray-300 rounded focus:ring-green-500">
                </div>
                <div class="col-span-4">Produk</div>
                <div class="col-span-2 text-center">Harga Satuan</div>
                <div class="col-span-2 text-center">Kuantitas</div>
                <div class="col-span-2 text-center">Total Harga</div>
                <div class="col-span-1 text-center">Aksi</div>
            </div>
        </div>

        <!-- Cart Items -->
        <div class="bg-white shadow rounded-b-lg">
            @foreach($keranjang as $keyProduk => $item)
            <div class="grid grid-cols-12 gap-4 items-center p-4 border-b border-gray-200 cart-item" data-price="{{ $item['harga'] }}" data-id="{{ $keyProduk }}">
                <!-- Checkbox -->
                <div class="col-span-1">
                    <input type="checkbox" name="selected_items[]" value="{{ $keyProduk }}" class="item-checkbox w-4 h-4 text-green-600 bg-gray-100 border-gray-300 rounded focus:ring-green-500">
                </div>

                <!-- Product Info -->
                <div class="col-span-4 flex items-center">
                    <img src="{{ asset($item['foto']) }}" alt="{{ $item['nama'] }}" class="w-16 h-16 object-cover rounded-lg mr-3">
                    <div>
                        <h3 class="font-semibold text-gray-800">{{ $item['nama'] }}</h3>
                        <p class="text-sm text-gray-500">{{ $item['deskripsi'] ?? '' }}</p>
                    </div>
                </div>

                <!-- Unit Price -->
                <div class="col-span-2 text-center">
                    <span class="font-medium">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                </div>

                <!-- Quantity -->
                <div class="col-span-2 text-center">
                    <div class="flex items-center justify-center">
                        <button type="button" class="qty-btn minus bg-gray-200 hover:bg-gray-300 text-gray-800 w-8 h-8 rounded-l-lg flex items-center justify-center" data-id="{{ $keyProduk }}">
                            <span class="text-sm">−</span>
                        </button>
                        <input type="number" name="quantity[{{ $keyProduk }}]" value="{{ $item['jumlah'] }}" min="1" class="quantity-input w-16 h-8 text-center border-t border-b border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500">
                        <button type="button" class="qty-btn plus bg-gray-200 hover:bg-gray-300 text-gray-800 w-8 h-8 rounded-r-lg flex items-center justify-center" data-id="{{ $keyProduk }}">
                            <span class="text-sm">+</span>
                        </button>
                    </div>
                </div>

                <!-- Total Price -->
                <div class="col-span-2 text-center">
                    <span class="font-semibold text-green-600 item-total">Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</span>
                </div>

                <!-- Action (Delete) -->
                <div class="col-span-1 text-center">
                    <button type="button" class="delete-item text-red-500 hover:text-red-700 p-2" data-id="{{ $keyProduk }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </form>

    <!-- Total Section -->
    <div class="mt-6 bg-white p-6 rounded-lg shadow">
        <div class="flex justify-between items-center text-xl font-bold">
            <span>Total Harga Terpilih:</span>
            <span id="selected-total" class="text-green-600">Rp 0</span>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-between mt-6">
        <a href="{{ url()->previous() }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg inline-flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
        <form id="checkout-form" method="POST" action="{{ route('checkout.proses') }}">
    @csrf
    <input type="hidden" name="selected_items" id="selected-items-input">

    <button type="submit" id="checkout-btn" 
        class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg inline-flex items-center disabled:bg-gray-300 disabled:cursor-not-allowed"
        disabled>
        Checkout
        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </button>
</form>
    </div>
    @else
    <div class="text-center py-20">
        <div class="mb-4">
            <svg class="w-24 h-24 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.293 2.293a1 1 0 00.293 1.707H19"></path>
            </svg>
        </div>
        <h2 class="text-2xl font-semibold text-gray-800 mb-2">Keranjang Belanja Kosong</h2>
        <p class="text-gray-600 mb-6">Tambahkan produk ke keranjang untuk memulai belanja</p>
        <a href="{{ route('home') }}" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg inline-flex items-center">
            Mulai Belanja
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
    </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('select-all');
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        const checkoutBtn = document.getElementById('checkout-btn');
        const selectedTotalEl = document.getElementById('selected-total');

        // Fungsi untuk update tombol checkout dan total
        function updateCheckoutStatus() {
            let total = 0;
            let anyChecked = false;
            itemCheckboxes.forEach(cb => {
                if (cb.checked) {
                    anyChecked = true;
                    const cartItem = cb.closest('.cart-item');
                    const price = parseInt(cartItem.dataset.price);
                    const quantity = parseInt(cartItem.querySelector('.quantity-input').value);
                    total += price * quantity;
                }
            });
            checkoutBtn.disabled = !anyChecked;
            selectedTotalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        // Select all checkbox
        selectAllCheckbox.addEventListener('change', function() {
            itemCheckboxes.forEach(cb => cb.checked = this.checked);
            updateCheckoutStatus();
        });

        // Checkbox individu
        itemCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateCheckoutStatus);
        });

        // Quantity change
        const quantityInputs = document.querySelectorAll('.quantity-input');
        quantityInputs.forEach(input => {
            input.addEventListener('change', updateCheckoutStatus);
        });

        // Tombol checkout
        checkoutBtn.addEventListener('click', function() {
            const selectedItems = [];
            itemCheckboxes.forEach(cb => {
                if (cb.checked) {
                    const cartItem = cb.closest('.cart-item');
                    const index = cb.value;
                    const name = cartItem.querySelector('h3').textContent;
                    const price = parseInt(cartItem.dataset.price);
                    const quantity = parseInt(cartItem.querySelector('.quantity-input').value);
                    selectedItems.push({
                        index,
                        name,
                        price,
                        quantity,
                        total: price * quantity
                    });
                }
            });

            if (selectedItems.length > 0) {
                console.log('Barang terpilih:', selectedItems);
                // Contoh: redirect ke halaman checkout dengan POST atau localStorage
                // localStorage.setItem('checkoutItems', JSON.stringify(selectedItems));
                alert('Barang terpilih:\n' + selectedItems.map(i => `${i.name} x${i.quantity} = Rp ${i.total.toLocaleString('id-ID')}`).join('\n'));
            } else {
                alert('Silakan pilih minimal 1 barang.');
            }
        });

    // Quantity buttons functionality
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const isPlus = this.classList.contains('plus');
            const input = isPlus ? this.previousElementSibling : this.nextElementSibling;
            let currentValue = parseInt(input.value);
            let newValue = isPlus ? currentValue + 1 : Math.max(1, currentValue - 1);
            input.value = newValue;
            updateItemTotal(input);
            updateSelectedTotal();
            // Kirim update ke backend pakai id produk
            const id = this.dataset.id;
            fetch(`{{ route('keranjang.update') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ id, jumlah: newValue })
            });
        });
    });
    // Quantity input change
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            if (parseInt(this.value) < 1) {
                this.value = 1;
            }
            updateItemTotal(this);
            updateSelectedTotal();
            // Kirim update ke backend pakai id produk
            const cartItem = this.closest('.cart-item');
            const id = cartItem.dataset.id;
            fetch(`{{ route('keranjang.update') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ id, jumlah: parseInt(this.value) })
            });
        });
    });
    });

    document.getElementById('checkout-btn').addEventListener('click', function(e) {
    e.preventDefault(); // mencegah submit langsung

    const selected = [];
    document.querySelectorAll('.item-checkbox:checked').forEach(cb => {
        const index = cb.value;
        const quantity = cb.closest('.cart-item').querySelector('.quantity-input').value;
        selected.push({index, quantity});
    });

    if(selected.length === 0){
        alert('Silakan pilih minimal 1 barang.');
        return;
    }

    document.getElementById('selected-items-input').value = JSON.stringify(selected);
    document.getElementById('checkout-form').submit();
});
</script>
@endsection