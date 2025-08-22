<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class PesananController extends Controller
{
    public function index()
    {
        // Contoh: ambil data pesanan dari database, di sini dummy
        $pesanan = session()->get('checkout_items', []);
        return view('pesanan.index', compact('pesanan'));
    }
}
