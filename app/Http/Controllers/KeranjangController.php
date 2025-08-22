<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);

        return view('keranjang.index', compact('keranjang'));
    }

    public function tambah(Request $request)
    {
        $produk = Produk::findOrFail($request->produk_id);
        $jumlah = max(1, intval($request->jumlah));

        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$produk->id])) {
            $keranjang[$produk->id]['jumlah'] += $jumlah;
        } else {
            $keranjang[$produk->id] = [
                'nama'  => $produk->nama,
                'harga' => $produk->harga,
                'foto'  => $produk->foto,
                'jumlah'=> $jumlah
            ];
        }

        session()->put('keranjang', $keranjang);
        $totalItem = array_sum(array_column($keranjang, 'jumlah'));
        session()->put('keranjang_total', $totalItem);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan ke keranjang.',
            'total'   => $totalItem
        ]);
    }

    public function hapus(Request $request)
{
    $index = $request->input('index');
    $keranjang = session()->get('keranjang', []);

    if (isset($keranjang[$index])) {
        unset($keranjang[$index]);
        $keranjang = array_values($keranjang);
        session()->put('keranjang', $keranjang);

        // Hitung jumlah total item terbaru
        $jumlah_total = array_sum(array_column($keranjang, 'jumlah'));

        return response()->json([
            'success' => true,
            'jumlah_total' => $jumlah_total,
        ]);
    }

    return response()->json(['success' => false, 'message' => 'Item tidak ditemukan'], 404);
}

    // Untuk AJAX hapus item berdasarkan index array
    public function delete(Request $request)
    {
        $index = $request->input('index');
        $keranjang = session()->get('keranjang', []);
        $keys = array_keys($keranjang);
        if (isset($keys[$index])) {
            $id = $keys[$index];
            unset($keranjang[$id]);
            if (empty($keranjang)) {
                session()->forget('keranjang');
                session()->forget('keranjang_total');
            } else {
                session()->put('keranjang', $keranjang);
                $totalItem = array_sum(array_column($keranjang, 'jumlah'));
                session()->put('keranjang_total', $totalItem);
            }
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    // Update kuantitas barang di keranjang
    public function update(Request $request)
    {
        $id = $request->input('id');
        $jumlah = max(1, intval($request->input('jumlah')));
        $keranjang = session()->get('keranjang', []);
        if (isset($keranjang[$id])) {
            $keranjang[$id]['jumlah'] = $jumlah;
            session()->put('keranjang', $keranjang);
            $totalItem = array_sum(array_column($keranjang, 'jumlah'));
            session()->put('keranjang_total', $totalItem);
            return response()->json(['success' => true, 'jumlah' => $jumlah, 'total' => $totalItem]);
        }
        return response()->json(['success' => false]);
    }

    
}

