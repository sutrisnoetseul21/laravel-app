<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User; // <-- Panggil Model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // <-- Untuk enkripsi password
use Illuminate\Support\Facades\Auth; // <-- Untuk login otomatis

class RegisterController extends Controller
{
    // Tampilkan halaman form registrasi
    public function showRegistrationForm()
    {
        return view('auth.register'); //
    }

    // Proses data registrasi
    public function register(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'no_hp' => 'nullable|string|max:20', // (BARU) Boleh kosong, tapi jika diisi maks 20
            'alamat' => 'nullable|string|max:1000', // (BARU) Boleh kosong
            'password' => 'required|string|min:8|confirmed', // 'confirmed' akan cek 'password_confirmation'
        ]);

        // 2. Buat User baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,     // (BARU)
            'alamat' => $request->alamat,   // (BARU)
            'password' => Hash::make($request->password),
            'role' => 'user', // Otomatis set role sebagai 'user' (Sekarang ini akan berhasil)
        ]);

        // 3. Login-kan user tersebut
        Auth::login($user);

        // 4. Arahkan ke halaman dashboard user
        return redirect()->route('user.dashboard');
    }
}