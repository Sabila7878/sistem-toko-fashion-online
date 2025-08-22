<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;

class AdminController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin.
     */
    public function index()
    {
        $totalProduk = Produk::count();     // Hitung jumlah produk
        $totalKategori = Kategori::count(); // Hitung jumlah kategori

        return view('admin.dashboard', compact('totalProduk', 'totalKategori'));
    }
}
