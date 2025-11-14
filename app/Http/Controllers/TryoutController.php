<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Package;
use App\Models\Exam;
use App\Models\TestResult;
use App\Models\Question;
use Illuminate\Support\Str;

class TryoutController extends Controller
{

    /**
     * Tampilkan daftar Ujian (Exam) dalam 1 Paket.
     */
    public function showPackage(Package $package)
    {
        $user = Auth::user(); 

        // Cek 1: Apakah user punya paket ini?
        $userPackage = $user->packages()->where('packages.id', $package->id)->first();
        if (!$userPackage) {
            abort(403, 'Anda tidak memiliki akses ke paket ini.');
        }

        // Cek 2: Cek masa berlaku paket ini
        $expires_at = $userPackage->pivot->expires_at;
        $isExpired = $expires_at && Carbon::parse($expires_at)->isPast();

        if ($isExpired) {
            return redirect()->route('user.dashboard')->with('error', 'Paket ' . $package->title . ' sudah kedaluwarsa.');
        }

        // Ambil data sidebar
        $userGroupIds = $user->groups()->pluck('id');
        $showScheduledExamLink = \App\Models\ScheduledExam::where('status', 'ongoing')
                                    ->whereHas('assignedGroups', function ($query) use ($userGroupIds) {
                                        $query->whereIn('groups.id', $userGroupIds);
                                    })
                                    ->exists();
                                    
        $package->load('exams.questions');

        return view('user.package_show', compact('package', 'showScheduledExamLink'));
    }
    
    /**
     * Tampilkan halaman Pre-Tryout.
     */
    public function showExam(Exam $exam)
    {
        $user = Auth::user();
        $exam->loadCount('questions');

        // ==========================================================
        // (PERBAIKAN LOGIKA)
        // Cek apakah user memiliki akses ke ujian ini & BELUM KEDALUWARSA
        // ==========================================================
        
        // 1. Ambil semua ID paket AKTIF yang dimiliki user
        $userActivePackageIds = $user->packages()
            ->where(function($query) {
                // Cek 1: Paketnya lifetime (expires_at is NULL)
                $query->whereNull('package_user.expires_at') 
                      // Cek 2: ATAU Paketnya belum kedaluwarsa (masih valid)
                      ->orWhere('package_user.expires_at', '>', Carbon::now()); 
            })
            ->pluck('packages.id');

        // 2. Cek apakah ujian (exam) ini ada di DALAM salah satu paket AKTIF tersebut
        // (PENTING) Pastikan Model Exam Anda punya relasi packages()
        $ownsPackage = $exam->packages()->whereIn('packages.id', $userActivePackageIds)->exists();

        // 3. Cek apakah user pernah mengerjakan ini sebagai tes serentak
        $hasCompletedScheduled = $user->testResults()
                                      ->where('exam_id', $exam->id)
                                      ->whereNotNull('scheduled_exam_id')
                                      ->whereIn('status', ['completed', 'timeout'])
                                      ->exists();

        if (!$ownsPackage && !$hasCompletedScheduled) {
             abort(403, 'Anda tidak memiliki akses ke ujian ini. Paket Anda mungkin sudah kedaluwarsa.');
        }
        // ==========================================================
        // AKHIR PERBAIKAN
        // ==========================================================

        $testHistory = TestResult::where('user_id', $user->id)
                                 ->where('exam_id', $exam->id)
                                 ->orderBy('created_at', 'asc')
                                 ->get();
        $firstAttempt = $testHistory->first();
        $latestAttempt = $testHistory->last();

        $showScheduledExamLink = $user->allowedScheduledExams() 
                                    ->where('status', 'ongoing')
                                    ->exists();

        return view('user.tryout_show', compact(
            'exam', 
            'firstAttempt', 
            'latestAttempt', 
            'showScheduledExamLink' 
        ));
    }

    /**
     * 1. Membuat sesi pengerjaan (TestResult) baru.
     */
    public function startExam(Request $request, Exam $exam)
    {
        $user = Auth::user();

        // ==========================================================
        // (PERBAIKAN LOGIKA)
        // Gunakan logika pengecekan yang sama dengan showExam
        // ==========================================================
        $userActivePackageIds = $user->packages()
            ->where(function($query) {
                $query->whereNull('package_user.expires_at') 
                      ->orWhere('package_user.expires_at', '>', Carbon::now()); 
            })
            ->pluck('packages.id');

        $hasAccess = $exam->packages()->whereIn('packages.id', $userActivePackageIds)->exists();
        // ==========================================================
        
        if (!$hasAccess) {
             abort(403, 'Anda tidak memiliki akses untuk memulai ujian ini. Paket Anda mungkin sudah kedaluwarsa.');
        }
        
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
            'scheduled_exam_id' => null,
            'started_at' => Carbon::now(),
            'score' => 0,
            'status' => 'ongoing',
            'answers' => $initialAnswers,
            'score_breakdown' => [],
        ]);

        return redirect()->route('tryout.page', [
            'testResult' => $testResult->id,
        ]);
    }

    /**
     * 2. Menampilkan halaman pengerjaan soal.
     */
    public function showQuestionPage(Request $request, TestResult $testResult)
    {
        if ($testResult->user_id != Auth::id() || $testResult->status != 'ongoing') {
            return redirect()->route('user.tryout.show', $testResult->exam_id)->with('error', 'Sesi ujian ini tidak valid.');
        }

        // Load user data for displaying name
        $testResult->load('user');

        $exam = $testResult->exam->load([
            'questions' => function($q) {
                $q->with(['options', 'subject']); 
            }
        ]);
        
        $allQuestions = $exam->questions;
        $totalQuestions = $allQuestions->count();
        
        if ($totalQuestions == 0) {
            $testResult->status = 'completed';
            $testResult->finished_at = Carbon::now();
            $testResult->score = 0;
            $testResult->save();
            return redirect()->route('user.tryout.show', $testResult->exam_id)->with('error', 'Ujian ini belum memiliki soal.');
        }

        $questionsForJs = $allQuestions->map(function ($question) {
            return [
                'id' => $question->id,
                'text' => safe_html($question->content), // ✅ Sanitasi HTML
                'image' => $question->image ? asset('storage/' . $question->image) : null,
                'subject' => $question->subject->abbreviation ?? $question->subject->name ?? 'Umum',
                'subject_full' => $question->subject->name ?? 'Umum',
                'options' => $question->options->map(function ($option) {
                    return [
                        'id' => $option->id,
                        'text' => safe_html($option->content), // ✅ Sanitasi HTML
                        'image' => $option->image ? asset('storage/' . $option->image) : null,
                    ];
                }),
            ];
        });

        $savedAnswers = $testResult->answers ?? [];
        $endTime = $testResult->started_at->addMinutes($exam->duration);
        
        return view('user.tryout_page', compact(
            'testResult', 
            'exam', 
            'questionsForJs', 
            'totalQuestions', 
            'savedAnswers',   
            'endTime'         
        ));
    }

    /**
     * 3. Menyimpan jawaban per soal (Multi-Page - Tidak dipakai di SPA).
     */
    public function saveAnswer(Request $request, TestResult $testResult)
    {
        // ... (Fungsi ini tidak terpakai oleh SPA baru, tapi biarkan saja)
    }

    /**
     * 3. (BARU) Menyimpan jawaban via AJAX.
     */
    public function saveAnswerAjax(Request $request, TestResult $testResult)
    {
        if ($testResult->user_id != Auth::id() || $testResult->status != 'ongoing') {
            return response()->json(['error' => 'Sesi tidak valid'], 403);
        }

        $questionId = $request->input('question_id');
        $answerId = $request->input('answer_id');
        $isFlagged = $request->input('is_flagged'); 

        $answers = $testResult->answers ?? [];
        
        $answers[$questionId] = [
            'answer_id' => $answerId,
            'is_flagged' => $isFlagged, 
        ];

        $testResult->answers = $answers;
        
        // ✅ LIVE SCORING - Hitung score real-time
        $this->calculateLiveScore($testResult);
        
        $testResult->save();

        return response()->json([
            'success' => 'Jawaban disimpan',
            'current_score' => $testResult->score, // Kirim score terbaru
        ]);
    }
    
    /**
     * (BARU) Hitung score secara live setiap kali user menjawab
     */
    private function calculateLiveScore(TestResult $testResult)
    {
        $savedAnswers = $testResult->answers ?? [];
        $allQuestions = $testResult->exam->load('questions.options', 'questions.subject')->questions; 

        $totalScore = 0;
        $scoreBreakdown = [];

        foreach ($allQuestions as $question) {
            $subjectName = $question->subject->name ?? 'Lain-lain'; 
            $passingGrade = $question->subject->passing_grade ?? 0;

            if (!isset($scoreBreakdown[$subjectName])) {
                $scoreBreakdown[$subjectName] = ['score' => 0, 'passing_grade' => $passingGrade]; 
            }

            $userAnswerId = $savedAnswers[$question->id]['answer_id'] ?? null;

            if ($userAnswerId) {
                $selectedOption = $question->options->firstWhere('id', $userAnswerId);
                if ($selectedOption) {
                    $scoreBreakdown[$subjectName]['score'] += $selectedOption->score;
                    $totalScore += $selectedOption->score;
                }
            }
        }

        $testResult->score = $totalScore;
        $testResult->score_breakdown = $scoreBreakdown;
        
        // Update finished_at untuk live monitoring (jangan ubah status)
        if ($testResult->status === 'ongoing') {
            $testResult->last_activity_at = now();
        }
    }

    /**
     * 4. Mengakhiri ujian dan menghitung skor.
     */
    public function finishExam(Request $request, TestResult $testResult)
    {
        if ($testResult->user_id != Auth::id() || $testResult->status != 'ongoing') {
            if ($testResult->scheduled_exam_id) {
                return redirect()->route('scheduled_exam.show_reattempt', $testResult->scheduled_exam_id);
            }
            return redirect()->route('user.tryout.show', $testResult->exam_id)->with('error', 'Sesi ujian ini tidak valid.');
        }

        $savedAnswers = $testResult->answers ?? [];
        $allQuestions = $testResult->exam->load('questions.options', 'questions.subject')->questions; 

        $totalScore = 0;
        $scoreBreakdown = [];

        foreach ($allQuestions as $question) {
            $subjectName = $question->subject->name ?? 'Lain-lain'; 
            $passingGrade = $question->subject->passing_grade ?? 0;

            if (!isset($scoreBreakdown[$subjectName])) {
                $scoreBreakdown[$subjectName] = ['score' => 0, 'passing_grade' => $passingGrade]; 
            }

            if (isset($savedAnswers[$question->id]) && $savedAnswers[$question->id]['answer_id'] != null) {
                
                $userAnswerId = $savedAnswers[$question->id]['answer_id']; 
                $option = $question->options->find($userAnswerId);
                
                if ($option && $option->score > 0) {
                    $questionScore = $option->score;
                    $totalScore += $questionScore;
                    $scoreBreakdown[$subjectName]['score'] += $questionScore; 
                }
            }
        }

        $testResult->status = 'completed';
        $testResult->finished_at = Carbon::now();
        $testResult->score = $totalScore;
        $testResult->score_breakdown = $scoreBreakdown;
        $testResult->save();

        if ($testResult->scheduled_exam_id) {
            return redirect()->route('scheduled_exam.show_reattempt', [
                'scheduledExam' => $testResult->scheduled_exam_id
            ])->with('success', 'Ujian serentak telah selesai. Ini adalah hasil Anda.');
        } else {
            return redirect()->route('user.tryout.show', $testResult->exam_id)
                             ->with('success', 'Ujian telah selesai. Ini adalah hasil Anda.');
        }
    }
    
    /**
     * Menampilkan halaman Pembahasan Ujian.
     */
/**
 * Menampilkan halaman Pembahasan Ujian.
 */
public function showPembahasan(TestResult $testResult, Request $request)
{
    if ($testResult->user_id != Auth::id() || ($testResult->status != 'completed' && $testResult->status != 'timeout')) {
        return redirect()->route('user.tryout.show', $testResult->exam_id)->with('error', 'Pembahasan belum tersedia atau sesi tidak valid.');
    }

    $exam = $testResult->exam;
    
    // Load semua pertanyaan dengan relasi yang diperlukan
    $allQuestions = $exam->questions()
                         ->with(['options', 'explanation', 'subject'])
                         ->get();

    // Ambil index soal dari query parameter, default 0 (soal pertama)
    $currentIndex = max(0, min((int)$request->get('soal', 0), $allQuestions->count() - 1));
    $currentQuestion = $allQuestions[$currentIndex];

    $userAnswers = $testResult->answers ?? [];

    // Ambil semua unique subjects dari pertanyaan
    $subjects = $allQuestions
        ->map(function($question) {
            return $question->subject;
        })
        ->filter() // Hapus null values
        ->unique('id') // Ambil unique berdasarkan ID
        ->sortBy('name') // Sort berdasarkan nama
        ->values(); // Reset keys array

    // Transform questions data untuk JavaScript
    $questionsData = $allQuestions->map(function($q) use ($userAnswers) {
        $userAnswerId = $userAnswers[$q->id]['answer_id'] ?? null;
        $correctOptionId = null;
        $maxScore = 0;
        
        foreach($q->options as $opt) {
            if ($opt->score > $maxScore) {
                $maxScore = $opt->score;
                $correctOptionId = $opt->id;
            }
        }
        
        return [
            'id' => $q->id,
            'content' => $q->content,
            'image' => $q->image,
            'subject' => $q->subject ? [
                'name' => $q->subject->name,
                'abbreviation' => $q->subject->abbreviation ?? $q->subject->name,
            ] : null,
            'subject_id' => $q->subject_id,
            'options' => $q->options->map(function($opt) use ($userAnswerId, $correctOptionId) {
                return [
                    'id' => $opt->id,
                    'content' => $opt->content,
                    'image' => $opt->image,
                    'is_user_answer' => $opt->id == $userAnswerId,
                    'is_correct' => $opt->id == $correctOptionId,
                ];
            })->values(),
            'explanation' => $q->explanation ? [
                'content' => $q->explanation->content,
                'image' => $q->explanation->image,
            ] : null,
            'user_answer_id' => $userAnswerId,
            'correct_option_id' => $correctOptionId,
        ];
    })->values();

    return view('user.tryout_pembahasan', compact(
        'testResult',
        'exam',
        'allQuestions',
        'currentQuestion',
        'currentIndex',
        'userAnswers',
        'subjects',
        'questionsData'
    ));
}
    
    /**
     * Menampilkan halaman Detail Perolehan (Ranking).
     */
    public function showRanking(Exam $exam)
    {
        $currentUser = Auth::user();
        $currentUserFirstAttempt = TestResult::where('user_id', $currentUser->id)
                                            ->where('exam_id', $exam->id)
                                            ->orderBy('created_at', 'asc')
                                            ->first();

        if (!$currentUserFirstAttempt) {
            return redirect()->route('user.tryout.show', $exam->id)->with('error', 'Anda harus mengerjakan ujian ini terlebih dahulu untuk melihat ranking.');
        }

        $firstAttempts = TestResult::select('id', 'user_id', 'exam_id', 'score', 'finished_at', 'created_at', 'score_breakdown')
            ->where('exam_id', $exam->id)
            ->whereIn('id', function ($query) use ($exam) {
                $query->selectRaw('MIN(id)')
                      ->from('test_results')
                      ->where('exam_id', $exam->id)
                      ->groupBy('user_id');
            })
            ->orderBy('score', 'desc')
            ->orderBy('finished_at', 'asc')
            ->get();

        $currentUserRank = -1;
        $totalParticipants = $firstAttempts->count();

        foreach ($firstAttempts as $index => $attempt) {
            if ($attempt->user_id == $currentUser->id) {
                $currentUserRank = $index + 1;
                break;
            }
        }

        return view('user.tryout_ranking', compact(
            'exam',
            'currentUserFirstAttempt',
            'currentUserRank',
            'totalParticipants'
        ));
    }
};