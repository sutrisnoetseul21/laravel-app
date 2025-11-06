<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TestResult;
use Carbon\Carbon;

class AutoFinishExpiredTests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tests:auto-finish-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto-finish test results yang sudah lebih dari 3 jam atau waktu habis';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired test results...');
        
        // Ambil semua test results yang masih ongoing
        $ongoingTests = TestResult::where('status', 'ongoing')->get();
        
        $finishedCount = 0;
        $now = Carbon::now();
        
        foreach ($ongoingTests as $test) {
            $shouldFinish = false;
            $reason = '';
            
            // Cek 1: Apakah sudah lebih dari 3 jam sejak mulai
            $elapsedHours = $test->started_at->diffInHours($now);
            if ($elapsedHours >= 3) {
                $shouldFinish = true;
                $reason = "Lebih dari 3 jam ({$elapsedHours} jam)";
            }
            
            // Cek 2: Apakah waktu ujian sudah habis (started_at + duration)
            if ($test->exam && $test->exam->duration) {
                $endTime = $test->started_at->copy()->addMinutes($test->exam->duration);
                if ($now->greaterThan($endTime)) {
                    $shouldFinish = true;
                    $reason = "Waktu ujian habis";
                }
            }
            
            // Jika harus diselesaikan
            if ($shouldFinish) {
                // Hitung score jika ada jawaban
                $this->calculateAndFinishTest($test);
                
                $finishedCount++;
                $this->line("✓ Test Result ID {$test->id} - User: {$test->user->name} - Reason: {$reason}");
            }
        }
        
        if ($finishedCount > 0) {
            $this->info("Total {$finishedCount} test result(s) auto-finished.");
        } else {
            $this->info('No expired test results found.');
        }
        
        return 0;
    }
    
    /**
     * Calculate score and finish the test
     */
    private function calculateAndFinishTest(TestResult $testResult)
    {
        $answers = $testResult->answers ?? [];
        $totalScore = 0;
        $scoreBreakdown = [];
        
        // Load exam with questions
        $exam = $testResult->exam->load('questions.options');
        
        foreach ($exam->questions as $question) {
            $questionId = $question->id;
            $subject = $question->subject ? $question->subject->name : 'Umum';
            
            // Inisialisasi breakdown per subject
            if (!isset($scoreBreakdown[$subject])) {
                $scoreBreakdown[$subject] = [
                    'correct' => 0,
                    'incorrect' => 0,
                    'unanswered' => 0,
                    'score' => 0
                ];
            }
            
            // Cek jawaban user
            if (isset($answers[$questionId]) && $answers[$questionId]['answer_id']) {
                $answerId = $answers[$questionId]['answer_id'];
                $correctOption = $question->options->where('is_correct', true)->first();
                
                if ($correctOption && $correctOption->id == $answerId) {
                    // Jawaban benar
                    $scoreBreakdown[$subject]['correct']++;
                    $scoreBreakdown[$subject]['score'] += 5;
                    $totalScore += 5;
                } else {
                    // Jawaban salah
                    $scoreBreakdown[$subject]['incorrect']++;
                }
            } else {
                // Tidak dijawab
                $scoreBreakdown[$subject]['unanswered']++;
            }
        }
        
        // Update test result
        $testResult->update([
            'status' => 'timeout',
            'finished_at' => Carbon::now(),
            'score' => $totalScore,
            'score_breakdown' => $scoreBreakdown,
        ]);
    }
}
