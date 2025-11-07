<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Subject;
use App\Models\TestResult;
// use App\Models\Package; // <-- (DIHAPUS) Tidak perlu lagi
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // (Tambahan)

class ExamController extends Controller
{
    /**
     * Menampilkan daftar semua template ujian.
     */
    public function index()
    {
        // (REVISI) Hapus relasi 'package'
        $exams = Exam::withCount('questions')->latest()->paginate(15);
        return view('admin.exams.index', compact('exams'));
    }
    /**
     * Menampilkan form untuk membuat template ujian baru.
     */
    public function create()
    {
        // (REVISI) Hapus $packages
        return view('admin.exams.create');
    }

    /**
     * Menyimpan template ujian baru ke database.
     */
    public function store(Request $request)
    {
        // (REVISI) Hapus validasi 'package_id'
        $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'nullable|integer|min:1',
            'instructions' => 'nullable|string',
        ]);

        // (REVISI) Hapus 'package_id' dari create
        $exam = Exam::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'instructions' => $request->instructions,
        ]);

        return redirect()->route('admin.exams.index')->with('success', 'Template Ujian "' . $exam->title . '" berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail ujian (laporan mandiri).
     */
    public function show(Exam $exam)
    {
        $results = TestResult::where('exam_id', $exam->id)
                             ->whereNull('scheduled_exam_id')
                             ->with('user')
                             ->orderBy('score', 'desc')
                             ->get();
        
        return view('admin.exams.show', compact('exam', 'results'));
    }

    /**
     * Menampilkan form untuk mengedit template ujian.
     */
    public function edit(Exam $exam)
    {
        // (REVISI) Hapus $packages
        return view('admin.exams.edit', compact('exam'));
    }

    /**
     * Memperbarui detail template ujian di database.
     */
    public function update(Request $request, Exam $exam)
    {
        // (REVISI) Hapus validasi 'package_id'
        $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'nullable|integer|min:1',
            'instructions' => 'nullable|string',
        ]);

        // (REVISI) Hapus 'package_id' dari update
        $exam->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'instructions' => $request->instructions,
        ]);

        return redirect()->route('admin.exams.index')->with('success', 'Template Ujian "' . $exam->title . '" berhasil diperbarui!');
    }

    /**
     * Menghapus template ujian dari database.
     */
    public function destroy(Exam $exam)
    {
        // (Tambahan) Hapus relasi di pivot table dulu
        $exam->questions()->detach();
        $examTitle = $exam->title;
        $exam->delete();
        return redirect()->route('admin.exams.index')->with('success', 'Template Ujian "' . $examTitle . '" berhasil dihapus!');
    }

    /**
     * Menampilkan form untuk mengelola soal di dalam ujian.
     */
    public function manageQuestions(Exam $exam)
    {
        // Get attached questions with their current order
        $attachedQuestions = $exam->questions()->with('subject')->get();
        $attachedQuestionIds = $attachedQuestions->pluck('id')->toArray();
        
        $availableQuestions = Question::whereNotIn('id', $attachedQuestionIds)
                                    ->with('subject')
                                    ->orderBy('subject_id')
                                    ->get();
        
        // Get subjects sorted by priority
        $subjects = Subject::orderBy('priority', 'asc')->orderBy('name', 'asc')->get(); 

        return view('admin.exams.manage_questions', compact('exam', 'attachedQuestions', 'attachedQuestionIds', 'availableQuestions', 'subjects'));
    }

    /**
     * Menyinkronkan soal-soal terpilih ke ujian.
     * Order berdasarkan subject priority, dalam setiap subject bisa diatur manual
     */
    public function syncQuestions(Request $request, Exam $exam)
    {
        $request->validate([
            'questions' => 'nullable|array', 
            'questions.*' => 'exists:questions,id',
            'subject_orders' => 'nullable|string' // JSON: {subject_id: [question_ids]}
        ]);

        $questionIds = $request->input('questions', []);
        $subjectOrdersJson = $request->input('subject_orders', null);
        
        if (empty($questionIds)) {
            $exam->questions()->sync([]);
            return redirect()->route('admin.exams.manageQuestions', $exam->id)
                           ->with('success', 'Semua soal telah dihapus dari ujian.');
        }

        // Parse subject orders from UI
        $subjectOrders = [];
        if ($subjectOrdersJson) {
            $subjectOrders = json_decode($subjectOrdersJson, true) ?: [];
        }
        
        // Get all selected questions with their subjects
        $questions = \App\Models\Question::with('subject')
                                        ->whereIn('id', $questionIds)
                                        ->get();
        
        // Group questions by subject and assign global order
        $syncData = [];
        $globalOrder = 1;
        
        // Get subjects sorted by priority
        $subjects = \App\Models\Subject::orderBy('priority', 'asc')->orderBy('name', 'asc')->get();
        
        foreach ($subjects as $subject) {
            $subjectId = $subject->id;
            
            // Get questions for this subject
            $subjectQuestions = $questions->where('subject_id', $subjectId);
            
            if ($subjectQuestions->isEmpty()) {
                continue;
            }
            
            // Check if we have custom order for this subject
            if (isset($subjectOrders[$subjectId]) && is_array($subjectOrders[$subjectId])) {
                // Use custom order from drag-and-drop
                $orderedIds = $subjectOrders[$subjectId];
                
                foreach ($orderedIds as $questionId) {
                    if (in_array($questionId, $questionIds)) {
                        $syncData[$questionId] = ['order' => $globalOrder++];
                    }
                }
                
                // Add any questions from this subject not in custom order
                foreach ($subjectQuestions as $question) {
                    if (!isset($syncData[$question->id])) {
                        $syncData[$question->id] = ['order' => $globalOrder++];
                    }
                }
            } else {
                // No custom order, use question ID order
                foreach ($subjectQuestions->sortBy('id') as $question) {
                    $syncData[$question->id] = ['order' => $globalOrder++];
                }
            }
        }
        
        // Add any remaining questions (subjects not found)
        foreach ($questionIds as $questionId) {
            if (!isset($syncData[$questionId])) {
                $syncData[$questionId] = ['order' => $globalOrder++];
            }
        }

        $exam->questions()->sync($syncData);
        
        return redirect()->route('admin.exams.manageQuestions', $exam->id)
                       ->with('success', 'Soal-soal untuk ujian "' . $exam->title . '" berhasil diperbarui dengan urutan yang Anda tentukan!');
    }
}