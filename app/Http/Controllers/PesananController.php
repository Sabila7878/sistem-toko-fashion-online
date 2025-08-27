<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
class PesananController extends Controller
{
    public function index()
    {
        // Ambil pesanan milik user yang sedang login
        $pesanan = Pesanan::where('user_id', Auth::id())->latest()->get();
        return view('pesanan.index', compact('pesanan'));
    }

    public function store(Request $request)
    {
        // Simpan pesanan ke database
        Pesanan::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'produk' => $request->produk,
            'jumlah' => $request->jumlah,
            'total' => $request->total,
        ]);
        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dibuat!');
    }
}
