<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\PasswordResetCodeEmail; // Kita akan buat Mailable ini
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    /**
     * Tampilkan halaman untuk memasukkan email (Lupa Password).
     */
    public function showRequestForm()
    {
        return view('auth.passwords.email'); // Kita akan buat view ini
    }

    /**
     * Kirim kode verifikasi ke email pengguna.
     */
    public function sendResetCode(Request $request)
    {
        // 1. Validasi email
        $request->validate(['email' => 'required|email|exists:users,email']);

        // 2. Cari user
        $user = User::where('email', $request->email)->first();

        // 3. Generate kode 6 digit
        $verificationCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        // 4. Simpan kode dan waktu kadaluarsa (kita reuse field dari verifikasi email)
      // SIMPAN HASH ke database
        $user->verification_code = Hash::make($verificationCode); // <-- INI PERBAIKANNYA
        $user->verification_code_expires_at = Carbon::now()->addMinutes(15);
        $user->save();

        // 5. Kirim email (menggunakan Mailable baru)
        try {
            Mail::to($user->email)->send(new PasswordResetCodeEmail($user, $verificationCode));
        } catch (\Exception $e) {
            \Log::error('Failed to send password reset email: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim email. Coba lagi nanti.');
        }

        // 6. Redirect ke halaman input kode
        // Kita kirim email-nya via query param agar form reset tahu user-nya
        return redirect()->route('password.reset.form', ['email' => $user->email])
                         ->with('success', 'Kode reset password telah dikirim ke ' . $user->email);
    }

    /**
     * Tampilkan halaman untuk memasukkan kode dan password baru.
     */
    public function showResetForm(Request $request)
    {
        // Ambil email dari query param dan kirim ke view
        $email = $request->query('email');
        if (!$email) {
            return redirect()->route('password.request')->with('error', 'Email tidak ditemukan.');
        }

        return view('auth.passwords.reset', ['email' => $email]); // Kita akan buat view ini
    }

    /**
     * Proses reset password.
     */
    public function resetPassword(Request $request)
    {
        // 1. Validasi semua input
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string|size:6|regex:/^[0-9]{6}$/',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'code.required' => 'Kode verifikasi harus diisi.',
            'code.size' => 'Kode verifikasi harus 6 digit.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::where('email', $request->email)->first();

        // 2. Cek apakah user ada
        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan.');
        }

        // 3. Cek apakah kode ada
        if (!$user->verification_code) {
            return back()->with('error', 'Silakan minta kode baru.');
        }

        // 4. Cek apakah kode kadaluarsa
        if (Carbon::now()->greaterThan($user->verification_code_expires_at)) {
            return back()->with('error', 'Kode verifikasi kadaluarsa. Silakan kirim ulang kode.');
        }

        // 5. Cek apakah kode cocok
        if (!Hash::check($request->code, $user->verification_code)) {
            return back()->withInput()->with('error', 'Kode verifikasi salah.');
        }

        // 6. Semua lolos! Update password
        $user->password = Hash::make($request->password);
        
        // 7. Hapus kode verifikasi
        $user->verification_code = null;
        $user->verification_code_expires_at = null;
        $user->email_verified_at = $user->email_verified_at ?? Carbon::now(); // Verifikasi email jika belum
        $user->save();

        // 8. Redirect ke login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Password Anda telah berhasil direset! Silakan login.');
    }
}