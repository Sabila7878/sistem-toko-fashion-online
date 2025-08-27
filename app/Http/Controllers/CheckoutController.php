<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index(Request $request)
    {
        $produkId = $request->query('produk_id');
        $jumlah = $request->query('jumlah', 1);

        if ($produkId) {
            // Mode Beli Sekarang
            $produk = Produk::findOrFail($produkId);

            $keranjang = [
                [
                    "nama"   => $produk->nama,
                    "harga"  => $produk->harga,
                    "foto"   => $produk->foto,
                    "jumlah" => $jumlah
                ]
            ];

            // Simpan ke session biar form checkout bisa dipakai
            session()->put('checkout_items', $keranjang);
        } else {
            // Mode Checkout dari keranjang
            $keranjang = session()->get('checkout_items', []);
        }

        return view('checkout.index', compact('keranjang'));
    }

    // Proses checkout dari keranjang (multiple items)
    public function prosesCheckout(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string',
        ]);

        $checkoutItems = session()->get('checkout_items', []);
        foreach ($checkoutItems as $item) {
            \App\Models\Pesanan::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'produk' => $item['nama'],
                'jumlah' => $item['jumlah'],
                'total' => $item['harga'] * $item['jumlah'],
            ]);
        }

        // Hapus session checkout
        session()->forget('checkout_items');

        return redirect()->route('pesanan.index')->with('success', 'Checkout berhasil!');
    }

    // Proses submit checkout form
    public function process(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string',
        ]);

        $checkoutItems = session()->get('checkout_items', []);
        foreach ($checkoutItems as $item) {
            \App\Models\Pesanan::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'produk' => $item['nama'],
                'jumlah' => $item['jumlah'],
                'total' => $item['harga'] * $item['jumlah'],
            ]);
        }

        // Hapus session checkout
        session()->forget('checkout_items');

        return redirect()->route('pesanan.index')->with('success', 'Checkout berhasil!');
    }

    // Proses beli sekarang (single produk)
    public function beliSekarang(Request $request)
    {
        $produkId = $request->input('produk_id');
        $jumlah = $request->input('jumlah', 1);
        $produk = Produk::findOrFail($produkId);

        $keranjang = [
            [
                'nama' => $produk->nama,
                'harga' => $produk->harga,
                'foto' => $produk->foto,
                'jumlah' => $jumlah
            ]
        ];
        session()->put('checkout_items', $keranjang);
        // Simulasi pembayaran berhasil
        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil',
            'redirect' => route('pesanan.index')
        ]);
    }
}
