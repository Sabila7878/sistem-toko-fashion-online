<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Pesanan;
class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::latest()->get();
        return view('admin.pesanan.index', compact('pesanan'));
    }
}
