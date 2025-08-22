<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Toko Online Fashion
|--------------------------------------------------------------------------
*/

// ========================== HALAMAN UMUM ==========================

// Halaman Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Halaman Produk (Frontend)
Route::get('/produk', [ProdukController::class, 'index'])->name('produk');
Route::get('/produk/{produk}', [ProdukController::class, 'show'])->name('produk.show');

// Halaman Tentang Kami
Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang');

// Halaman Keranjang
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::post('/keranjang/update', [KeranjangController::class, 'update'])->name('keranjang.update');
// Hapus item keranjang
Route::post('/keranjang/delete', [App\Http\Controllers\KeranjangController::class, 'delete'])->name('keranjang.delete');

// Hapus item keranjang
Route::post('/keranjang/hapus', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

// Halaman Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/beli', [CheckoutController::class, 'beliSekarang'])->name('checkout.beli');
Route::post('/checkout/proses', [CheckoutController::class, 'prosesCheckout'])->name('checkout.proses');

// Halaman Riwayat Pesanan
Route::get('/pesanan', [App\Http\Controllers\PesananController::class, 'index'])->name('pesanan.index');


// ========================== AUTH DAN DASHBOARD ==========================

// Dashboard untuk user login (menggunakan AdminController)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
});


// ========================== ADMIN PANEL ==========================

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // Manajemen Profil Admin
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Kategori & Produk
    Route::resource('/kategori', KategoriController::class);
    Route::resource('/produk', AdminProdukController::class);

    // Admin: Data Pesanan
    Route::get('/pesanan', [App\Http\Controllers\Admin\PesananController::class, 'index'])->name('pesanan.index');
});


// ========================== AUTH (Breeze / Jetstream) ==========================

require __DIR__.'/auth.php';
