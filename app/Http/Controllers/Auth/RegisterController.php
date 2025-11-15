<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\VerificationCodeEmail; // Import VerificationCodeEmail
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail; // Import Mail facade
use Carbon\Carbon;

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
            //'password' => Hash::make($request->password),
            'password' => $request->password,
           // 'role' => 'user',
        ]);

        $user->role = 'user';

        // 3. Generate 6-digit OTP code
        $verificationCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // SIMPAN HASH ke database
        $user->verification_code = Hash::make($verificationCode); // <-- INI PERBAIKANNYA
        $user->verification_code_expires_at = Carbon::now()->addMinutes(15);
        $user->save();

        // 5. Kirim Email Kode Verifikasi
        try {
            Mail::to($user->email)->send(new VerificationCodeEmail($user, $verificationCode));
        } catch (\Exception $e) {
            // Jika email gagal, log error tapi tetap lanjutkan registrasi
            \Log::error('Failed to send verification email: ' . $e->getMessage());
        }

        // 6. Login-kan user tersebut
        Auth::login($user);

        // 7. Arahkan ke halaman verifikasi email
        return redirect()->route('verification.notice')->with('success', 'Registrasi berhasil! Kode verifikasi telah dikirim ke ' . $user->email);
    }
}