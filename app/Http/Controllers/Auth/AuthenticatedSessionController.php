<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Menangani proses login.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Autentikasi pengguna
        $request->authenticate();

        // Regenerasi session untuk keamanan
        $request->session()->regenerate();

        // Arahkan ke dashboard setelah login sukses
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Proses logout dan hapus sesi.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout(); // Logout user

        $request->session()->invalidate(); // Hapus sesi
        $request->session()->regenerateToken(); // Buat token baru

        return redirect('/login'); // Redirect ke halaman login
    }
}
