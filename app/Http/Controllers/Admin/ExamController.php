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
        $attachedQuestionIds = $exam->questions()->pluck('id')->toArray();
        $availableQuestions = Question::whereNotIn('id', $attachedQuestionIds)
                                    ->with('subject')
                                    ->orderBy('subject_id')
                                    ->get();
        $subjects = Subject::orderBy('name')->get(); 

        return view('admin.exams.manage_questions', compact('exam', 'attachedQuestionIds', 'availableQuestions', 'subjects'));
    }

    /**
     * Menyinkronkan soal-soal terpilih ke ujian.
     * Auto-assign order berdasarkan subject priority (TWK=1, TIU=2, TKP=3, dll)
     */
    public function syncQuestions(Request $request, Exam $exam)
    {
        $request->validate([
            'questions' => 'nullable|array', 
            'questions.*' => 'exists:questions,id'
        ]);

        $questionIds = $request->input('questions', []);
        
        if (empty($questionIds)) {
            $exam->questions()->sync([]);
            return redirect()->route('admin.exams.manageQuestions', $exam->id)
                           ->with('success', 'Semua soal telah dihapus dari ujian.');
        }

        // Load questions dengan subject untuk sorting
        $questions = \App\Models\Question::with('subject')
                                        ->whereIn('id', $questionIds)
                                        ->get();

        // Define subject priority (TWK=1, TIU=2, TKP=3, dst)
        $subjectPriority = [
            'TWK' => 1,
            'TIU' => 2,
            'TKP' => 3,
            'Teknis' => 4,
            'Manajerial' => 5,
            'Sosiokul' => 6,
        ];

        // Sort questions by subject priority, then by id
        $sortedQuestions = $questions->sort(function($a, $b) use ($subjectPriority) {
            $priorityA = $subjectPriority[$a->subject->abbreviation] ?? 999;
            $priorityB = $subjectPriority[$b->subject->abbreviation] ?? 999;
            
            if ($priorityA === $priorityB) {
                return $a->id <=> $b->id; // Sort by ID if same subject
            }
            return $priorityA <=> $priorityB;
        });

        // Build sync array with order
        $syncData = [];
        $order = 1;
        foreach ($sortedQuestions as $question) {
            $syncData[$question->id] = ['order' => $order++];
        }

        $exam->questions()->sync($syncData);
        
        return redirect()->route('admin.exams.manageQuestions', $exam->id)
                       ->with('success', 'Soal-soal untuk ujian "' . $exam->title . '" berhasil diperbarui! Urutan soal: TWK → TIU → TKP');
    }
}