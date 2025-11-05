<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\ExamCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; // <-- (PENTING) Tambahkan ini

class SubjectController extends Controller {

    public function index() {
        $subjects = Subject::with('examCategory')->latest()->get();
        $categories = ExamCategory::orderBy('name')->get(); // (BARU) Kirim kategori untuk modal
        
        return view('admin.subjects.index', compact('subjects', 'categories'));
    }

    // create() sudah tidak dipakai, diganti modal
    // public function create() { ... }

    public function store(Request $request) {
        // (MODIFIKASI) Validasi manual untuk AJAX
        $validator = Validator::make($request->all(), [
            'exam_category_id' => 'required|exists:exam_categories,id',
            'name' => 'required|string|max:255',
            'abbreviation' => 'nullable|string|max:10',
            'passing_grade' => 'nullable|integer|min:0',
        ]);

        // Kirim error jika validasi gagal
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        Subject::create($validator->validated());
        
        // Kirim respon sukses
        return response()->json(['success' => 'Mata pelajaran berhasil dibuat.']);
    }

    public function edit(Subject $subject) {
        // (MODIFIKASI) Kita gunakan 'edit' untuk mengambil data JSON
        // Laravel otomatis memuat $subject berdasarkan ID
        return response()->json($subject);
    }

    public function update(Request $request, Subject $subject) {
        // (MODIFIKASI) Validasi manual untuk AJAX
        $validator = Validator::make($request->all(), [
            'exam_category_id' => 'required|exists:exam_categories,id',
            'name' => 'required|string|max:255',
            'abbreviation' => 'nullable|string|max:10',
            'passing_grade' => 'nullable|integer|min:0',
        ]);

        // Kirim error jika validasi gagal
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $subject->update($validator->validated());
        
        // Kirim respon sukses
        return response()->json(['success' => 'Mata pelajaran berhasil diperbarui.']);
    }

    public function destroy(Subject $subject) {
        try { 
            $subject->delete();
             return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran berhasil dihapus.');
        } catch (\Exception $e) { 
            return back()->with('error', 'Gagal menghapus: Mata pelajaran mungkin masih digunakan oleh soal.'); 
        }
    }
}