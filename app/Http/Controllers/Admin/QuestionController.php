<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Subject;
use App\Models\ExamCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File; // <-- Tambahkan ini untuk menghapus file
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\QuestionsImport;
use Illuminate\Support\Facades\Storage;




class QuestionController extends Controller
{
    // index(), create(), show(), edit() SAMA SEPERTI SEBELUMNYA

    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15); // Default 15 per halaman
        $subjectFilter = $request->get('subject');
        $tagFilter = $request->get('tag');

        $query = Question::with('subject')->latest();

        // Filter by subject
        if ($subjectFilter) {
            $query->whereHas('subject', function($q) use ($subjectFilter) {
                $q->where('id', $subjectFilter);
            });
        }

        // Filter by tag
        if ($tagFilter) {
            $query->where('tag', 'LIKE', '%' . $tagFilter . '%');
        }

        $questions = $query->paginate($perPage)->appends([
            'per_page' => $perPage,
            'subject' => $subjectFilter,
            'tag' => $tagFilter
        ]);

        $subjects = Subject::orderBy('name')->get();
        
        // Get unique tags for filter dropdown
        $tags = Question::whereNotNull('tag')
                       ->distinct()
                       ->pluck('tag')
                       ->filter()
                       ->sort()
                       ->values();

        return view('admin.questions.index', compact('questions', 'subjects', 'tags'));
    }
    public function create()
    {
        $subjects = Subject::orderBy('name')->get();
        return view('admin.questions.create', compact('subjects'));
    }
     public function show(Question $question)
    {
        $question->load('subject', 'options', 'explanation');
        return view('admin.questions.show', compact('question'));
    }
    public function edit(Question $question)
    {
        $subjects = Subject::orderBy('name')->get();
        $question->load('options', 'explanation');
        return view('admin.questions.edit', compact('question', 'subjects'));
    }

    /**
     * Menyimpan soal baru (redirect).
     */
   public function store(Request $request)
    {
        // ✅ VALIDASI LENGKAP
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'tag' => 'nullable|string|max:100', // Validasi untuk tag
            'content' => 'required|string',
            'question_image' => 'nullable|image|max:2048',

            'options' => 'required|array|min:2',
            'options.*.text' => 'nullable|string',
            'options.*.score' => 'required|numeric|min:0',
            'options.*.image' => 'nullable|image|max:2048',

            'explanation' => 'nullable|string',
            'explanation_image' => 'nullable|image|max:2048',
        ]);

        try {
            DB::transaction(function () use ($request, $validated) {

                // === Simpan gambar pertanyaan (jika ada)
                $questionImagePath = null;
                if ($request->hasFile('question_image')) {
                    $file = $request->file('question_image');
                    $destinationPath = public_path('storage/questions');
                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0775, true);
                    }
                    $filename = uniqid() . '_' . $file->getClientOriginalName();
                    $file->move($destinationPath, $filename);
                    $questionImagePath = 'questions/' . $filename;
                }

                // === Simpan data pertanyaan utama
                $question = Question::create([
                    'subject_id' => $validated['subject_id'],
                    'tag' => $validated['tag'] ?? null, // Simpan tag
                    'content' => $validated['content'],
                    'image' => $questionImagePath,
                ]);

                // === Simpan pembahasan (jika ada)
                $explanationImagePath = null;
                if ($request->hasFile('explanation_image')) {
                    $file = $request->file('explanation_image');
                    $destinationPath = public_path('storage/explanations');
                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0775, true);
                    }
                    $filename = uniqid() . '_' . $file->getClientOriginalName();
                    $file->move($destinationPath, $filename);
                    $explanationImagePath = 'explanations/' . $filename;
                }

                if (!empty($validated['explanation']) || $explanationImagePath) {
                    $question->explanation()->create([
                        'content' => $validated['explanation'] ?? null,
                        'image' => $explanationImagePath,
                    ]);
                }

                // === Simpan opsi jawaban
                foreach ($validated['options'] as $index => $optionData) {
                    if (!empty($optionData['text'])) {
                        $optionImagePath = null;

                        if ($request->hasFile("options.{$index}.image")) {
                            $file = $request->file("options.{$index}.image");
                            $destinationPath = public_path('storage/options');
                            if (!file_exists($destinationPath)) {
                                mkdir($destinationPath, 0775, true);
                            }
                            $filename = uniqid() . '_' . $file->getClientOriginalName();
                            $file->move($destinationPath, $filename);
                            $optionImagePath = 'options/' . $filename;
                        }

                        $question->options()->create([
                            'content' => $optionData['text'],
                            'score' => $optionData['score'],
                            'image' => $optionImagePath,
                        ]);
                    }
                }
            });

            return redirect()
                ->route('admin.questions.index')
                ->with('success', 'Soal baru berhasil ditambahkan.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan soal: ' . $e->getMessage());
        }
    }

public function update(Request $request, Question $question)
{
    $validated = $request->validate([
        'subject_id' => 'required|exists:subjects,id',
        'tag' => 'nullable|string|max:100', // Validasi untuk tag
        'content' => 'required|string',
        'question_image' => 'nullable|image|max:2048',
        'remove_question_image' => 'nullable|boolean',

        'options' => 'required|array|min:2',
        'options.*.id' => 'nullable|integer',
        'options.*.text' => 'nullable|string',
        'options.*.score' => 'required|integer|min:0',
        'options.*.image' => 'nullable|image|max:2048',
        'options.*.remove_image' => 'nullable|boolean',

        'explanation' => 'nullable|string',
        'explanation_image' => 'nullable|image|max:2048',
        'remove_explanation_image' => 'nullable|boolean',
    ]);

    DB::transaction(function () use ($request, $validated, $question) {

        /* ======================================================
           🔹 BAGIAN 1 — UPDATE GAMBAR & DATA PERTANYAAN
        ====================================================== */
        $questionImagePath = $question->image;

        if ($request->hasFile('question_image')) {
            // Hapus lama
            if ($question->image && file_exists(public_path('storage/' . $question->image))) {
                unlink(public_path('storage/' . $question->image));
            }

            // Simpan baru
            $file = $request->file('question_image');
            $destinationPath = public_path('storage/questions');
            if (!file_exists($destinationPath)) mkdir($destinationPath, 0775, true);
            $filename = uniqid() . '_' . $file->getClientOriginalName();
            $file->move($destinationPath, $filename);
            $questionImagePath = 'questions/' . $filename;
        } elseif ($request->input('remove_question_image')) {
            if ($question->image && file_exists(public_path('storage/' . $question->image))) {
                unlink(public_path('storage/' . $question->image));
            }
            $questionImagePath = null;
        }

        $question->update([
            'subject_id' => $validated['subject_id'],
            'tag' => $validated['tag'] ?? null, // Update tag
            'content' => $validated['content'],
            'image' => $questionImagePath,
        ]);


        /* ======================================================
           🔹 BAGIAN 2 — UPDATE / HAPUS / TAMBAH OPSI
        ====================================================== */
        $existingOptionIds = $question->options->pluck('id')->toArray();

        foreach ($validated['options'] as $index => $optionData) {
            $optionId = $optionData['id'] ?? null;
            $optionText = $optionData['text'] ?? null;

            // === CASE 1: OPSI LAMA ===
            if ($optionId && in_array($optionId, $existingOptionIds)) {
                $option = $question->options()->find($optionId);
                if ($option) {
                    // Jika kosong -> hapus
                    if (empty($optionText) && !$request->hasFile("options.{$index}.image")) {
                        if ($option->image && file_exists(public_path('storage/' . $option->image))) {
                            unlink(public_path('storage/' . $option->image));
                        }
                        $option->delete();
                        continue;
                    }

                    // Update gambar
                    $optionImagePath = $option->image;

                    if ($request->hasFile("options.{$index}.image")) {
                        if ($option->image && file_exists(public_path('storage/' . $option->image))) {
                            unlink(public_path('storage/' . $option->image));
                        }

                        $file = $request->file("options.{$index}.image");
                        $destinationPath = public_path('storage/options');
                        if (!file_exists($destinationPath)) mkdir($destinationPath, 0775, true);
                        $filename = uniqid() . '_' . $file->getClientOriginalName();
                        $file->move($destinationPath, $filename);
                        $optionImagePath = 'options/' . $filename;
                    } elseif ($request->input("options.{$index}.remove_image")) {
                        if ($option->image && file_exists(public_path('storage/' . $option->image))) {
                            unlink(public_path('storage/' . $option->image));
                        }
                        $optionImagePath = null;
                    }

                    $option->update([
                        'content' => $optionText,
                        'score' => $optionData['score'],
                        'image' => $optionImagePath,
                    ]);
                }
            }

            // === CASE 2: OPSI BARU ===
            elseif (empty($optionId) && (!empty($optionText) || $request->hasFile("options.{$index}.image"))) {
                $optionImagePath = null;
                if ($request->hasFile("options.{$index}.image")) {
                    $file = $request->file("options.{$index}.image");
                    $destinationPath = public_path('storage/options');
                    if (!file_exists($destinationPath)) mkdir($destinationPath, 0775, true);
                    $filename = uniqid() . '_' . $file->getClientOriginalName();
                    $file->move($destinationPath, $filename);
                    $optionImagePath = 'options/' . $filename;
                }

                $question->options()->create([
                    'content' => $optionText,
                    'score' => $optionData['score'],
                    'image' => $optionImagePath,
                ]);
            }
        }


        /* ======================================================
           🔹 BAGIAN 3 — PEMBAHASAN
        ====================================================== */
        $explanation = $question->explanation;
        $explanationImagePath = $explanation->image ?? null;

        if ($request->hasFile('explanation_image')) {
            if ($explanationImagePath && file_exists(public_path('storage/' . $explanationImagePath))) {
                unlink(public_path('storage/' . $explanationImagePath));
            }

            $file = $request->file('explanation_image');
            $destinationPath = public_path('storage/explanations');
            if (!file_exists($destinationPath)) mkdir($destinationPath, 0775, true);
            $filename = uniqid() . '_' . $file->getClientOriginalName();
            $file->move($destinationPath, $filename);
            $explanationImagePath = 'explanations/' . $filename;
        } elseif ($request->input('remove_explanation_image')) {
            if ($explanationImagePath && file_exists(public_path('storage/' . $explanationImagePath))) {
                unlink(public_path('storage/' . $explanationImagePath));
            }
            $explanationImagePath = null;
        }

        if (!empty($validated['explanation']) || $explanationImagePath) {
            $question->explanation()->updateOrCreate(
                ['question_id' => $question->id],
                [
                    'content' => $validated['explanation'] ?? null,
                    'image' => $explanationImagePath,
                ]
            );
        } elseif ($explanation) {
            if ($explanation->image && file_exists(public_path('storage/' . $explanation->image))) {
                unlink(public_path('storage/' . $explanation->image));
            }
            $explanation->delete();
        }
    });

    return redirect()
        ->route('admin.questions.index')
        ->with('success', 'Soal berhasil diperbarui.');
}



    /**
     * Upload gambar untuk TinyMCE editor (AJAX)
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048|dimensions:min_width=50,min_height=50,max_width=4000,max_height=4000', // Max 2MB
        ]);

        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $destinationPath = public_path('storage/editor-images');
                
                // Buat folder jika belum ada
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0775, true);
                }
                
                // Generate unique filename
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($destinationPath, $filename);
                
                // Return URL untuk TinyMCE
                $imageUrl = asset('storage/editor-images/' . $filename);
                
                return response()->json([
                    'location' => $imageUrl
                ]);
            }
            
            return response()->json(['error' => 'No file uploaded'], 400);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus soal (redirect).
     */
    public function destroy(Question $question)
    {
         try {
            DB::transaction(function () use ($question) {
                // (MODIFIKASI) Hapus file dari public/storage
                $questionImagePath = $question->image ? public_path('storage/' . $question->image) : null;
                if ($questionImagePath && File::exists($questionImagePath)) { File::delete($questionImagePath); }

                $question->options->each(function ($option) {
                     $optionImagePath = $option->image ? public_path('storage/' . $option->image) : null;
                    if ($optionImagePath && File::exists($optionImagePath)) { File::delete($optionImagePath); }
                });

                if ($question->explanation) {
                    $explanationImagePath = $question->explanation->image ? public_path('storage/' . $question->explanation->image) : null;
                    if ($explanationImagePath && File::exists($explanationImagePath)) { File::delete($explanationImagePath); }
                }

                $question->delete(); // Hapus record soal
            });
            return redirect()->route('admin.questions.index')->with('success', 'Soal berhasil dihapus.');
        } catch (\Exception $e) {
             return redirect()->route('admin.questions.index')->with('error', 'Gagal menghapus soal: '.$e->getMessage());
        }
    }

    /**
     * Mengimpor soal dari file Excel.
     */
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls'
        ]);
        
        try {
            Excel::import(new QuestionsImport, $request->file('excel_file'));
            return redirect()->route('admin.questions.index')->with('success', 'Soal berhasil diimpor dari file Excel.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
             $failures = $e->failures();
             $errorMessages = [];
             foreach ($failures as $failure) {
                 $errorMessages[] = "Baris " . $failure->row() . ": " . implode(', ', $failure->errors());
             }
             return redirect()->route('admin.questions.index')->with('error', 'Validasi Excel Gagal: ' . implode(' | ', $errorMessages));
        } catch (\Exception $e) {
            return redirect()->route('admin.questions.index')->with('error', 'Terjadi kesalahan saat mengimpor file: ' . $e->getMessage());
        }
    }

    /**
     * Export questions to PDF
     */
    public function exportPdf(Request $request)
    {
        $request->validate([
            'subjects' => 'nullable|array',
            'subjects.*' => 'exists:subjects,id',
            'tags' => 'nullable|array',
            'include_answers' => 'nullable|boolean'
        ]);

        $subjectIds = $request->input('subjects', []);
        $tagFilters = $request->input('tags', []); // Format: subject_id:tag
        $includeAnswers = $request->has('include_answers');

        // Parse tags (format: "subject_id:tag_name")
        $parsedTags = [];
        foreach ($tagFilters as $tagFilter) {
            if (strpos($tagFilter, ':') !== false) {
                [$subjectId, $tagName] = explode(':', $tagFilter, 2);
                if (!isset($parsedTags[$subjectId])) {
                    $parsedTags[$subjectId] = [];
                }
                $parsedTags[$subjectId][] = $tagName;
            }
        }

        // Build query
        $query = Question::with(['subject', 'options', 'explanation']);

        // Filter by subjects and tags
        if (!empty($parsedTags)) {
            $query->where(function($q) use ($parsedTags) {
                foreach ($parsedTags as $subjectId => $tags) {
                    $q->orWhere(function($subQ) use ($subjectId, $tags) {
                        $subQ->where('subject_id', $subjectId)
                             ->whereIn('tag', $tags);
                    });
                }
            });
        } elseif (!empty($subjectIds)) {
            // If only subject selected without tags
            $query->whereIn('subject_id', $subjectIds);
        }

        $questions = $query->orderBy('subject_id')->orderBy('tag')->orderBy('id')->get();

        if ($questions->isEmpty()) {
            return redirect()->route('admin.questions.index')->with('error', 'Tidak ada soal yang sesuai dengan filter yang dipilih. Pastikan Anda memilih minimal 1 TAG untuk setiap mata pelajaran.');
        }

        // Get selected subjects for header
        $selectedSubjects = [];
        if (!empty($subjectIds)) {
            $selectedSubjects = Subject::whereIn('id', $subjectIds)->pluck('name')->toArray();
        } else {
            $selectedSubjects = $questions->pluck('subject.name')->unique()->values()->toArray();
        }

        // Load view and generate PDF
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('admin.questions.pdf', [
            'selectedSubjects' => $selectedSubjects,
            'includeAnswers' => $includeAnswers,
            'questions' => $questions
        ]);

        $pdf->setPaper('A4', 'portrait');
        
        $filename = 'Soal_' . str_replace(' ', '_', implode('_', array_slice($selectedSubjects, 0, 2))) . '_' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Bulk delete questions
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'question_ids' => 'required|json'
        ]);

        try {
            $questionIds = json_decode($request->question_ids, true);
            
            if (empty($questionIds) || !is_array($questionIds)) {
                return redirect()->route('admin.questions.index')->with('error', 'Tidak ada soal yang dipilih.');
            }

            $deletedCount = 0;

            DB::transaction(function () use ($questionIds, &$deletedCount) {
                $questions = Question::whereIn('id', $questionIds)->get();

                foreach ($questions as $question) {
                    // Hapus file gambar pertanyaan
                    $questionImagePath = $question->image ? public_path('storage/' . $question->image) : null;
                    if ($questionImagePath && File::exists($questionImagePath)) {
                        File::delete($questionImagePath);
                    }

                    // Hapus file gambar opsi
                    $question->options->each(function ($option) {
                        $optionImagePath = $option->image ? public_path('storage/' . $option->image) : null;
                        if ($optionImagePath && File::exists($optionImagePath)) {
                            File::delete($optionImagePath);
                        }
                    });

                    // Hapus file gambar pembahasan
                    if ($question->explanation) {
                        $explanationImagePath = $question->explanation->image ? public_path('storage/' . $question->explanation->image) : null;
                        if ($explanationImagePath && File::exists($explanationImagePath)) {
                            File::delete($explanationImagePath);
                        }
                    }

                    // Hapus soal (cascade akan hapus options dan explanation)
                    $question->delete();
                    $deletedCount++;
                }
            });

            return redirect()->route('admin.questions.index')->with('success', "{$deletedCount} soal berhasil dihapus.");
        } catch (\Exception $e) {
            return redirect()->route('admin.questions.index')->with('error', 'Gagal menghapus soal: ' . $e->getMessage());
        }
    }
}
