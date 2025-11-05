<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserProfileController extends Controller
{
 /**
     * Tampilkan halaman formulir profil.
     */
    public function index()
    {
        $user = Auth::user();

        // ==========================================================
        // (REVISI) Logika disamakan dengan UserDashboardController
        // ==========================================================
        // 1. Ambil ID grup yang diikuti user
        $userGroupIds = $user->groups()->pluck('id');

        // 2. Cek apakah ada ScheduledExam yang 'ongoing' DAN
        //    di-assign ke salah satu grup user
        $showScheduledExamLink = \App\Models\ScheduledExam::where('status', 'ongoing')
                                    ->whereHas('assignedGroups', function ($query) use ($userGroupIds) {
                                        $query->whereIn('groups.id', $userGroupIds);
                                    })
                                    ->exists();
        // ==========================================================
        // AKHIR REVISI
        // ==========================================================

        return view('user.profile', compact('user', 'showScheduledExamLink'));
    }

    /**
     * Update data profil dasar (nama, email, dll).
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validasi
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            // Pastikan email unik, KECUALI untuk email user itu sendiri
          //  'email' => [
          //      'required',
            //    'string',
              //  'email',
               // 'max:255',
               // Rule::unique('users')->ignore($user->id),
            //],
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:1000',
        ]);

        // Update data user
        $user->update($validatedData);

        return back()->with('success_profile', 'Profil Anda berhasil diperbarui.');
    }

    /**
     * Update password user.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        // Validasi
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', Password::min(8), 'confirmed'],
        ]);

        // 1. Cek apakah password lama (current_password) benar
        if (!Hash::check($request->current_password, $user->password)) {
            // Jika salah, kembalikan dengan error
            return back()->withErrors([
                'current_password' => 'Password lama yang Anda masukkan salah.'
            ])->withInput();
        }

        // 2. Jika benar, update password baru
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success_password', 'Password Anda berhasil diubah.');
    }
}