<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class VerificationController extends Controller
{
    /**
     * Tampilkan halaman verifikasi email
     */
    public function notice()
    {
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
        ]);

        $user = Auth::user();
        $inputCode = trim($request->code);

        // Wajib: cek kode & cek hash
        if (!$user->verification_code || !Hash::check($inputCode, $user->verification_code)) {
            return back()->with('error', 'Kode verifikasi salah atau tidak valid.');
        }

        // Cek kadaluarsa
        if (!$user->verification_code_expires_at 
            || Carbon::now()->greaterThan($user->verification_code_expires_at)) {
            return back()->with('error', 'Kode verifikasi kadaluarsa. Silakan kirim ulang.');
        }

        // Berhasil
        $user->email_verified_at = Carbon::now();
        $user->verification_code = null;
        $user->verification_code_expires_at = null;
        $user->save();

        return redirect()->route('packages.index.public')
            ->with('success', 'Email berhasil diverifikasi!');
    }

    /**
     * Kirim ulang kode verifikasi
     */
    public function resend()
    {
        $user = Auth::user();

        if ($user->email_verified_at) {
            return redirect()->route('packages.index.public');
        }

        // Generate dan hash kode
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->verification_code = Hash::make($code); // <-- HARUS HASH
        $user->verification_code_expires_at = Carbon::now()->addMinutes(15);
        $user->save();

        try {
            Mail::to($user->email)->send(new VerificationCodeEmail($user, $code));
            return back()->with('success', 'Kode verifikasi telah dikirim ulang ke email.');
        } catch (\Exception $e) {
            \Log::error('Failed resend verification email: '.$e->getMessage());
            return back()->with('error', 'Gagal mengirim email. Coba lagi.');
        }
    }
}
