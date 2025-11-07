<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\WelcomeEmail; // Import WelcomeEmail
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail; // Import Mail facade

class RegisterController extends Controller
{
    // Tampilkan halaman form registrasi
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Proses data registrasi
    public function register(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:1000',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Buat User baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        // 3. Kirim Welcome Email
        try {
            Mail::to($user->email)->send(new WelcomeEmail($user));
        } catch (\Exception $e) {
            // Jika email gagal, log error tapi tetap lanjutkan registrasi
            \Log::error('Failed to send welcome email: ' . $e->getMessage());
        }

        // 4. Login-kan user tersebut
        Auth::login($user);

        // 5. Arahkan ke halaman paket belajar dengan pesan sukses
        return redirect()->route('packages.index.public')->with('success', 'Selamat datang! Kode verifikasi telah dikirim ke ' . $user->email);
    }
}