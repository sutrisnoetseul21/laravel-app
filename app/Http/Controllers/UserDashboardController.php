<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TestResult;

class UserDashboardController extends Controller
{
/**
     * Tampilkan halaman dashboard "Paket Belajar Saya".
     */
    public function index()
    {
        $user = Auth::user();
        $myPackages = $user->packages()->latest()->get();

        // ==========================================================
        // (REVISI) Logika disamakan dengan ScheduledExamUserController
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

        return view('user.dashboard', compact('myPackages', 'showScheduledExamLink'));
    }
    /**
     * Tampilkan halaman Riwayat Ujian.
     */
    public function showHistory(Request $request) // <-- Tambahkan Request $request
    {
        $user = Auth::user();
        
        // Logika untuk $showScheduledExamLink (tetap sama)
        $userGroupIds = $user->groups()->pluck('id');
        $showScheduledExamLink = \App\Models\ScheduledExam::where('status', 'ongoing')
                                    ->whereHas('assignedGroups', function ($query) use ($userGroupIds) {
                                        $query->whereIn('groups.id', $userGroupIds);
                                    })
                                    ->exists();
        
        // ==========================================================
        // (BARU) LOGIKA SORTIR & PENCARIAN
        // ==========================================================
        $query = TestResult::where('user_id', $user->id)
                           ->with(['exam', 'scheduledExam']); // Eager load relasi

        // Pencarian
        $search = $request->query('search');
        if ($search) {
            // Cari berdasarkan judul ujian (dari relasi 'exam')
            $query->whereHas('exam', function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%');
            });
            // Anda bisa tambahkan pencarian di kolom lain jika perlu
            // $query->orWhere('status', 'like', '%' . $search . '%');
        }

        // Sortir
        $sortBy = $request->query('sort_by', 'created_at'); // Default: tanggal dikerjakan
        $sortDirection = $request->query('sort_direction', 'desc'); // Default: terbaru

        // Validasi kolom sortir (opsional tapi bagus)
        $allowedSortColumns = ['created_at', 'score', 'status']; // Kolom yg boleh disortir
        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'created_at'; // Kembali ke default jika tidak valid
        }
         // Jika sortir berdasarkan judul, kita perlu join
        if ($sortBy == 'exam_title') {
            $query->join('exams', 'test_results.exam_id', '=', 'exams.id')
                  ->orderBy('exams.title', $sortDirection)
                  ->select('test_results.*'); // Pilih semua kolom dari test_results
        } else {
             $query->orderBy($sortBy, $sortDirection);
        }

        // Ambil hasil dengan paginasi
        $testHistory = $query->paginate(15)->withQueryString(); // withQueryString() penting!
        // ==========================================================
        // AKHIR BLOK BARU
        // ==========================================================

        // Kirim data ke view, termasuk parameter sortir/cari
        return view('user.history', compact(
            'testHistory',
            'showScheduledExamLink',
            'search', // <-- Kirim search
            'sortBy', // <-- Kirim sortBy
            'sortDirection' // <-- Kirim sortDirection
        ));
    }

}