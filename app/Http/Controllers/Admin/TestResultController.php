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
}