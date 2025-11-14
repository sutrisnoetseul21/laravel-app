<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ScheduledExam;
use App\Models\TestResult;

// (BARU) Tambahkan use statements ini
use App\Exports\TestResultsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str; // <-- TAMBAHKAN BARIS INI

class TestResultController extends Controller
{
    /**
     * Menampilkan halaman laporan hasil & peringkat.
     */
    public function index(Request $request)
    {
        $scheduledExam = null;
        $results = collect(); 
        $searchCode = $request->input('search_code');

        if ($searchCode) {
            $scheduledExam = ScheduledExam::where('unique_code', $searchCode)->with('exam')->first();
            if ($scheduledExam) {
                $results = TestResult::where('scheduled_exam_id', $scheduledExam->id)
                                     ->with('user')
                                     ->orderBy('score', 'desc')
                                     ->orderBy('finished_at', 'asc')
                                     ->get();
                
                // ✅ AUTO-FINISH: Jika aktivitas terakhir > 3 jam dan status masih 'ongoing'
                foreach ($results as $result) {
                    if ($result->status === 'ongoing' && $result->last_activity_at) {
                        $hoursSinceLastActivity = now()->diffInHours($result->last_activity_at);
                        
                        // Jika sudah lebih dari 3 jam sejak aktivitas terakhir
                        if ($hoursSinceLastActivity >= 3) {
                            // Update status menjadi completed
                            $result->status = 'completed';
                            $result->finished_at = $result->last_activity_at; // Set finished_at ke waktu aktivitas terakhir
                            $result->save();
                            
                            \Log::info("Auto-finished test result ID: {$result->id} for user: {$result->user_id} (last activity: {$hoursSinceLastActivity} hours ago)");
                        }
                    }
                }
                
                // Refresh data setelah auto-finish
                $results = TestResult::where('scheduled_exam_id', $scheduledExam->id)
                                     ->with('user')
                                     ->orderBy('score', 'desc')
                                     ->orderBy('finished_at', 'asc')
                                     ->get();
            } else {
                return redirect()->route('admin.test-results.index')
                                 ->with('error', 'Kode Ujian Serentak tidak ditemukan.');
            }
        }
        
        // ✅ AJAX Request untuk live update
        if ($request->ajax() || $request->input('ajax')) {
            return response()->json([
                'results' => $results->map(function($result) {
                    return [
                        'user_id' => $result->user_id,
                        'user_name' => $result->user->name ?? 'User Dihapus',
                        'user_initials' => strtoupper(substr($result->user->name ?? 'U', 0, 2)),
                        'score' => $result->score,
                        'score_formatted' => number_format($result->score, 0),
                        'status' => $result->status,
                        'started_at_formatted' => $result->started_at ? $result->started_at->isoFormat('DD MMM, HH:mm') : '-',
                        'finished_at_formatted' => $result->finished_at ? $result->finished_at->isoFormat('DD MMM, HH:mm') : null,
                        'last_activity_human' => $result->last_activity_at ? $result->last_activity_at->diffForHumans() : null,
                    ];
                })
            ]);
        }
        
        return view('admin.test_results.index', compact('scheduledExam', 'results', 'searchCode'));
    }

    /**
     * (MODIFIKASI) Method untuk Ekspor Excel.
     */
    public function exportExcel(Request $request)
    {
        $searchCode = $request->input('search_code');
        if (!$searchCode) {
            return redirect()->route('admin.test-results.index')->with('error', 'Kode Ujian tidak ditemukan.');
        }
        
        // Ambil data (logika sama seperti index)
        $scheduledExam = ScheduledExam::where('unique_code', $searchCode)->first();
        if (!$scheduledExam) {
             return redirect()->route('admin.test-results.index')->with('error', 'Kode Ujian tidak ditemukan.');
        }
        $results = TestResult::where('scheduled_exam_id', $scheduledExam->id)
                             ->with('user')
                             ->orderBy('score', 'desc')
                             ->orderBy('finished_at', 'asc')
                             ->get();
        
        // Buat nama file
        $fileName = 'hasil-' . Str::slug($searchCode) . '.xlsx';
        
        // Panggil Export Class
        return Excel::download(new TestResultsExport($results, $scheduledExam), $fileName);
    }

    /**
     * (MODIFIKASI) Method untuk Ekspor PDF.
     */
    public function exportPdf(Request $request)
    {
         $searchCode = $request->input('search_code');
         if (!$searchCode) {
            return redirect()->route('admin.test-results.index')->with('error', 'Kode Ujian tidak ditemukan.');
        }

        // Ambil data (logika sama seperti index)
        $scheduledExam = ScheduledExam::where('unique_code', $searchCode)->with('exam')->first();
         if (!$scheduledExam) {
             return redirect()->route('admin.test-results.index')->with('error', 'Kode Ujian tidak ditemukan.');
        }
        $results = TestResult::where('scheduled_exam_id', $scheduledExam->id)
                             ->with('user')
                             ->orderBy('score', 'desc')
                             ->orderBy('finished_at', 'asc')
                             ->get();
        
        // Buat nama file
        $fileName = 'hasil-' . Str::slug($searchCode) . '.pdf';

        // Load view PDF
        $pdf = Pdf::loadView('admin.test_results.pdf', compact('scheduledExam', 'results'));
        
        // Download PDF
        return $pdf->download($fileName);
    }

    /**
     * Force finish a test result (admin action)
     */
    public function forceFinish(TestResult $testResult)
    {
        // Only finish if status is ongoing
        if ($testResult->status === 'ongoing') {
            $testResult->status = 'completed';
            $testResult->finished_at = $testResult->last_activity_at ?? now();
            $testResult->save();

            \Log::info("Admin force-finished test result ID: {$testResult->id} for user: {$testResult->user_id}");

            return back()->with('success', 'Ujian peserta ' . ($testResult->user->name ?? 'ini') . ' berhasil diselesaikan.');
        }

        return back()->with('error', 'Ujian peserta ini sudah selesai.');
    }

    /**
     * Prevent user from retrying the test
     */
    public function preventRetry(TestResult $testResult)
    {
        // Tandai test result agar tidak bisa diulang
        // Kita bisa menggunakan flag khusus atau mengubah status
        // Untuk saat ini kita akan set finished_at jika belum ada
        
        if ($testResult->status === 'ongoing') {
            $testResult->status = 'completed';
            $testResult->finished_at = $testResult->last_activity_at ?? now();
        }
        
        // Set flag khusus untuk mencegah retry
        // Note: Jika kolom 'can_retry' tidak ada, bisa skip atau tambahkan ke migration
        // $testResult->can_retry = false;
        
        $testResult->save();

        \Log::info("Admin prevented retry for test result ID: {$testResult->id} for user: {$testResult->user_id}");

        return back()->with('success', 'Peserta ' . ($testResult->user->name ?? 'ini') . ' tidak dapat mengulang ujian ini lagi.');
    }
}