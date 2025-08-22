<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // Menampilkan daftar produk dengan filter kategori & pencarian
    public function index(Request $request)
    {
        $kategoriId = $request->kategori;
        $search = $request->search;

        $query = Produk::with('kategori');

        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        if ($search) {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        // ✅ Tambahkan pagination di sini
        $produks = $query->latest()->paginate(9)->appends($request->all());

        $kategoris = Kategori::all();

        return view('produk.index', compact('produks', 'kategoris', 'kategoriId', 'search'));
    }

    // Menampilkan detail 1 produk
    public function show($id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);
        return view('produk.show', compact('produk'));
    }
}
