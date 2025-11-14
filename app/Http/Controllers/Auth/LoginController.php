<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Panggil Auth

class LoginController extends Controller
{
    // Tampilkan halaman form login
    public function showLoginForm()
    {
        return view('auth.login'); //
    }

    // Proses data login
    public function login(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Coba login
        // Kita tambahkan cek 'role' agar admin tidak bisa login di sini
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'role' => 'user'], $request->filled('remember'))) {
            
            $request->session()->regenerate();

       // 3. (DIUBAH) Arahkan ke halaman paket belajar
            return redirect()->intended(route('packages.index.public'));
        }

        // 4. Jika gagal
        return back()->withErrors([
            'email' => 'Email atau Password salah.',
        ])->onlyInput('email');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}