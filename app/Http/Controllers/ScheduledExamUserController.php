<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScheduledExam;
use App\Models\TestResult;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ScheduledExamUserController extends Controller
{
    /**
     * Menampilkan halaman form untuk memasukkan token.
     */
    public function showTokenEntryForm()
    {
        return view('user.scheduled_exam.token_entry');
    }

    /**
     * Memverifikasi token dan memulai/melanjutkan ujian serentak.
     */
    public function verifyTokenAndStart(Request $request)
    {
        // 1. Validasi Input
        $request->validate(['token' => 'required|string|alpha_num|size:6']);

        // 2. Cek Login
        if (!Auth::check()) {
            session(['attempted_token' => $request->token]);
            return redirect()->route('login')->with('warning', 'Anda harus login terlebih dahulu.');
        }
        
        $user = Auth::user();
        $token = strtoupper($request->token);

        // 3. Cari Jadwal Ujian
        $scheduledExam = ScheduledExam::where('token', $token)->first();

        // 4. Pengecekan Dasar Jadwal Ujian
        if (!$scheduledExam) {
            return redirect()->route('user.dashboard', ['section' => 'tes-serentak'])
                           ->withInput()
                           ->with('error', 'Token ujian tidak valid. Periksa kembali token Anda.');
        }

        // Periksa Waktu & Status Sesi secara KESELURUHAN
        $now = Carbon::now();
        $isSessionActive = $scheduledExam->status == 'ongoing' 
                          && $now->isBetween($scheduledExam->start_time, $scheduledExam->end_time);

        // 5. Cek Kepesertaan User via GRUP
        $userGroupIds = $user->groups()->pluck('id');
        $isAllowed = $scheduledExam->assignedGroups()
                                  ->whereIn('groups.id', $userGroupIds)
                                  ->exists();

        if (!$isAllowed) {
            return redirect()->route('user.dashboard', ['section' => 'tes-serentak'])
                           ->withInput()
                           ->with('error', 'Anda tidak terdaftar (via grup) untuk mengikuti sesi ujian ini.');
        }

        // 6. Cek Riwayat Pengerjaan User untuk SESI INI
        $existingResult = TestResult::where('user_id', $user->id)
                                    ->where('scheduled_exam_id', $scheduledExam->id)
                                    ->latest('created_at')
                                    ->first();

        if ($existingResult) {
            // === USER SUDAH PERNAH MENGERJAKAN SESI INI ===
            if ($existingResult->status == 'ongoing') {
                $examDuration = $scheduledExam->exam->duration ?? 60;
                $attemptEndTime = Carbon::parse($existingResult->started_at)->addMinutes($examDuration);

                if ($isSessionActive && $now->lt($attemptEndTime)) {
                    // Lanjutkan ujian yang belum selesai
                    return redirect()->route('tryout.page', [
                        'testResult' => $existingResult->id,
                        'q' => 1
                    ]);
                } else {
                    // Waktu habis, update status
                    $existingResult->update([
                        'status' => 'timeout',
                        'finished_at' => $now
                    ]);
                    
                    return redirect()->route('scheduled_exam.show_reattempt', $scheduledExam->id)
                                   ->with('info', 'Sesi Anda sebelumnya telah berakhir.');
                }
            } else {
                // Sudah selesai, tampilkan halaman hasil
                return redirect()->route('scheduled_exam.show_reattempt', $scheduledExam->id);
            }

        } else {
            // === USER BELUM PERNAH MENGERJAKAN SESI INI (PERTAMA KALI) ===
            if (!$isSessionActive) {
                $message = $scheduledExam->status == 'pending' 
                          ? 'Ujian belum dimulai.' 
                          : 'Ujian sudah berakhir atau sedang tidak berlangsung.';
                
                return redirect()->route('user.dashboard', ['section' => 'tes-serentak'])
                               ->withInput()
                               ->with('error', $message);
            }

            // ARAHKAN KE HALAMAN KONFIRMASI (PERTAMA KALI)
            return redirect()->route('scheduled_exam.confirmation', $scheduledExam->id);
        }
    }


    /**
     * Menampilkan halaman konfirmasi sebelum memulai ujian serentak (pertama kali).
     */
    public function showConfirmation(ScheduledExam $scheduledExam)
    {
        $user = Auth::user();

        // Validasi kepesertaan via GRUP
        $userGroupIds = $user->groups()->pluck('id');
        $isAllowed = $scheduledExam->assignedGroups()
                                  ->whereIn('groups.id', $userGroupIds)
                                  ->exists();
        
        if (!$isAllowed) {
            return redirect()->route('user.dashboard', ['section' => 'tes-serentak'])
                           ->with('error', 'Anda tidak terdaftar (via grup) untuk sesi ujian ini.');
        }

        // Cek apakah user sudah pernah mengerjakan
        $existingResult = TestResult::where('user_id', $user->id)
                                    ->where('scheduled_exam_id', $scheduledExam->id)
                                    ->first();

        if ($existingResult) {
            // Jika sudah pernah, redirect ke halaman reattempt
            return redirect()->route('scheduled_exam.show_reattempt', $scheduledExam->id);
        }

        // Validasi status sesi
        $now = Carbon::now();
        $isSessionActive = $scheduledExam->status == 'ongoing' 
                          && $now->isBetween($scheduledExam->start_time, $scheduledExam->end_time);

        if (!$isSessionActive) {
            return redirect()->route('user.dashboard', ['section' => 'tes-serentak'])
                           ->with('error', 'Sesi ujian tidak aktif.');
        }

        $exam = $scheduledExam->exam;
        
        return view('user.scheduled_exam.confirmation', compact('scheduledExam', 'exam', 'user'));
    }

    /**
     * Memulai ujian setelah konfirmasi.
     */
    public function startConfirmedExam(ScheduledExam $scheduledExam)
    {
        $user = Auth::user();

        // Validasi kepesertaan via GRUP
        $userGroupIds = $user->groups()->pluck('id');
        $isAllowed = $scheduledExam->assignedGroups()
                                  ->whereIn('groups.id', $userGroupIds)
                                  ->exists();
        
        if (!$isAllowed) {
            return redirect()->route('user.dashboard', ['section' => 'tes-serentak'])
                           ->with('error', 'Anda tidak terdaftar untuk sesi ujian ini.');
        }

        // Cek apakah sudah ada test result
        $existingResult = TestResult::where('user_id', $user->id)
                                    ->where('scheduled_exam_id', $scheduledExam->id)
                                    ->first();

        if ($existingResult) {
            return redirect()->route('tryout.page', [
                'testResult' => $existingResult->id,
                'q' => 1
            ]);
        }

        // Validasi status sesi
        $now = Carbon::now();
        $isSessionActive = $scheduledExam->status == 'ongoing' 
                          && $now->isBetween($scheduledExam->start_time, $scheduledExam->end_time);

        if (!$isSessionActive) {
            return redirect()->route('user.dashboard', ['section' => 'tes-serentak'])
                           ->with('error', 'Sesi ujian sudah tidak aktif.');
        }

        $exam = $scheduledExam->exam;
        $questionIds = $exam->questions()->pluck('id');
        $initialAnswers = [];
        
        foreach ($questionIds as $id) {
            $initialAnswers[$id] = [
                'answer_id' => null,
                'is_flagged' => false,
            ];
        }

        $testResult = TestResult::create([
            'user_id' => $user->id,
            'exam_id' => $exam->id,
            'scheduled_exam_id' => $scheduledExam->id,
            'started_at' => Carbon::now(),
            'score' => 0,
            'status' => 'ongoing',
            'answers' => $initialAnswers,
            'score_breakdown' => [],
        ]);

        return redirect()->route('tryout.page', [
            'testResult' => $testResult->id,
            'q' => 1
        ])->with('success', 'Selamat mengerjakan! Waktu ujian dimulai sekarang.');
    }

    /**
     * Menampilkan halaman hasil sebelumnya & tombol Ulangi.
     */
    public function showReattemptPage(ScheduledExam $scheduledExam)
    {
        $user = Auth::user();

        // Validasi kepesertaan via GRUP
        $userGroupIds = $user->groups()->pluck('id');
        $isAllowed = $scheduledExam->assignedGroups()
                                  ->whereIn('groups.id', $userGroupIds)
                                  ->exists();
        
        if (!$isAllowed) {
            return redirect()->route('user.dashboard', ['section' => 'tes-serentak'])
                           ->with('error', 'Anda tidak terdaftar (via grup) untuk sesi ujian ini.');
        }

        $history = TestResult::where('user_id', $user->id)
                            ->where('scheduled_exam_id', $scheduledExam->id)
                            ->with('exam')
                            ->latest('created_at')
                            ->get();

        $latestResult = $history->first();
        $sessionStatus = $scheduledExam->status;

        // Hitung ranking attempt pertama
        $currentUserRank = 'N/A';
        $totalParticipants = 0;

        $allFirstAttempts = TestResult::select('id', 'user_id', 'exam_id', 'scheduled_exam_id', 'score', 'finished_at')
            ->where('scheduled_exam_id', $scheduledExam->id)
            ->whereIn('status', ['completed', 'timeout'])
            ->whereIn('id', function ($query) use ($scheduledExam) {
                $query->selectRaw('MIN(id)')
                      ->from('test_results')
                      ->where('scheduled_exam_id', $scheduledExam->id)
                      ->whereIn('status', ['completed', 'timeout'])
                      ->groupBy('user_id');
            })
            ->orderBy('score', 'desc')
            ->orderBy('finished_at', 'asc')
            ->get();
        
        $totalParticipants = $allFirstAttempts->count();

        $rankIndex = $allFirstAttempts->search(function($attempt) use ($user) {
            return $attempt->user_id == $user->id;
        });

        if ($rankIndex !== false) {
            $currentUserRank = $rankIndex + 1;
        }

        // Ambil semua peserta dengan detail score breakdown
        $allParticipants = TestResult::with('user')
            ->where('scheduled_exam_id', $scheduledExam->id)
            ->whereIn('status', ['completed', 'timeout'])
            ->whereIn('id', function ($query) use ($scheduledExam) {
                $query->selectRaw('MIN(id)')
                      ->from('test_results')
                      ->where('scheduled_exam_id', $scheduledExam->id)
                      ->whereIn('status', ['completed', 'timeout'])
                      ->groupBy('user_id');
            })
            ->orderBy('score', 'desc')
            ->orderBy('finished_at', 'asc')
            ->get()
            ->map(function($result, $index) {
                return [
                    'rank' => $index + 1,
                    'user_id' => $result->user_id,
                    'name' => $result->user->name,
                    'score' => $result->score,
                    'score_breakdown' => $result->score_breakdown,
                    'finished_at' => $result->finished_at,
                ];
            });

        return view('user.scheduled_exam.show_reattempt', compact(
            'scheduledExam',
            'latestResult',
            'history',
            'sessionStatus',
            'currentUserRank',
            'totalParticipants',
            'allParticipants'
        ));
    }

    /**
     * Memulai pengerjaan BARU untuk Tes Serentak.
     */
    public function startNewAttempt(Request $request, ScheduledExam $scheduledExam)
    {
        $user = Auth::user();

        // Validasi kepesertaan via GRUP dan status ongoing
        $userGroupIds = $user->groups()->pluck('id');
        $isAllowed = $scheduledExam->assignedGroups()
                                  ->whereIn('groups.id', $userGroupIds)
                                  ->exists();
        
        if (!$isAllowed || $scheduledExam->status != 'ongoing') {
            return redirect()->route('user.dashboard', ['section' => 'tes-serentak'])
                           ->with('error', 'Tidak bisa memulai ujian (tidak terdaftar atau sesi tidak aktif).');
        }

        $exam = $scheduledExam->exam;
        $questionIds = $exam->questions()->pluck('id');
        $initialAnswers = [];
        
        foreach ($questionIds as $id) {
            $initialAnswers[$id] = [
                'answer_id' => null,
                'is_flagged' => false,
            ];
        }

        $testResult = TestResult::create([
            'user_id' => $user->id,
            'exam_id' => $exam->id,
            'scheduled_exam_id' => $scheduledExam->id,
            'started_at' => Carbon::now(),
            'score' => 0,
            'status' => 'ongoing',
            'answers' => $initialAnswers,
            'score_breakdown' => [],
        ]);

        return redirect()->route('tryout.page', [
            'testResult' => $testResult->id,
            'q' => 1
        ])->with('success', 'Pengerjaan baru dimulai. Semangat!');
    }
}