<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class VerificationController extends Controller
{
    /**
     * Tampilkan halaman verifikasi email
     */
    public function notice()
    {
        // Redirect jika sudah terverifikasi
        if (Auth::user() && Auth::user()->email_verified_at) {
            return redirect()->route('packages.index.public');
        }

        return view('auth.verify-email');
    }

    /**
     * Proses verifikasi kode OTP
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6|regex:/^[0-9]{6}$/',
        ], [
            'code.required' => 'Kode verifikasi harus diisi.',
            'code.size' => 'Kode verifikasi harus 6 digit.',
            'code.regex' => 'Kode verifikasi harus berupa angka 6 digit.',
        ]);

        $user = Auth::user();
        $inputCode = trim($request->code);

        // Debug log
        \Log::info('Verification attempt', [
            'input_code' => $inputCode,
            'stored_code' => $user->verification_code,
            'expires_at' => $user->verification_code_expires_at,
            'now' => Carbon::now(),
        ]);

        // Cek apakah user punya kode
        if (!$user->verification_code) {
            return back()->with('error', 'Kode verifikasi tidak ditemukan. Silakan kirim ulang kode.');
        }

        // Cek apakah kode sudah kadaluarsa
        if (!$user->verification_code_expires_at || Carbon::now()->greaterThan($user->verification_code_expires_at)) {
            return back()->with('error', 'Kode verifikasi telah kadaluarsa. Silakan kirim ulang kode baru.');
        }

        // Cek apakah kode cocok (pastikan keduanya string)
        if ($user->verification_code !== $inputCode) {
            return back()
                ->withInput()
                ->with('error', 'Kode verifikasi salah. Silakan cek kembali email Anda. (Kode: ' . $inputCode . ')');
        }

        // Verifikasi berhasil
        $user->email_verified_at = Carbon::now();
        $user->verification_code = null;
        $user->verification_code_expires_at = null;
        $user->save();

        return redirect()->route('packages.index.public')->with('success', 'Email berhasil diverifikasi! Selamat datang di Bimbel Excellent 🎉');
    }

    /**
     * Kirim ulang kode verifikasi
     */
    public function resend()
    {
        $user = Auth::user();

        // Jika sudah terverifikasi, redirect
        if ($user->email_verified_at) {
            return redirect()->route('packages.index.public');
        }

        // Generate kode baru
        $verificationCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Update kode dan waktu kadaluarsa
        $user->verification_code = $verificationCode;
        $user->verification_code_expires_at = Carbon::now()->addMinutes(15);
        $user->save();

        // Kirim email
        try {
            Mail::to($user->email)->send(new VerificationCodeEmail($user, $verificationCode));
            return back()->with('success', 'Kode verifikasi baru telah dikirim ke email Anda!');
        } catch (\Exception $e) {
            \Log::error('Failed to resend verification email: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim email. Silakan coba lagi.');
        }
    }
}
