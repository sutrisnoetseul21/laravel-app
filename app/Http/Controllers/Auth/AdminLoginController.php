<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    /**
     * Menampilkan form login admin.
     */
    public function showLoginForm()
    {
        return view('auth.admin-login');
    }

    /**
     * Memproses permintaan login admin.
     */
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba lakukan otentikasi
        if (Auth::attempt($credentials)) {
            
            // Cek apakah role user adalah 'admin'
            if (Auth::user()->role == 'admin') {
                $request->session()->regenerate();
                // Arahkan ke dashboard admin jika berhasil
                return redirect()->intended(route('admin.dashboard'));
            }

            // Jika role bukan admin, logout paksa
            Auth::logout();
        }

        // Jika otentikasi gagal, kembali ke form login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * (TAMBAHKAN ATAU PERBAIKI BAGIAN INI)
     * Memproses permintaan logout admin.
     */
    public function logout(Request $request)
    {
        // Hapus sesi otentikasi
        Auth::logout();

        // Batalkan sesi
        $request->session()->invalidate();

        // Buat ulang token CSRF
        $request->session()->regenerateToken();

        // Arahkan kembali ke halaman utama
        return redirect('/');
    }
}