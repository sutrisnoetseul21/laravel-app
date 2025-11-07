<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubjectController extends Controller {

    public function index() {
        $subjects = Subject::orderBy('priority', 'asc')->orderBy('name', 'asc')->get();
        return view('admin.subjects.index', compact('subjects'));
    }

    public function store(Request $request) {
        // Validasi manual untuk AJAX
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'abbreviation' => 'nullable|string|max:10',
            'priority' => 'nullable|integer|min:1',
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
        // Kita gunakan 'edit' untuk mengambil data JSON
        return response()->json($subject);
    }

    public function update(Request $request, Subject $subject) {
        // Validasi manual untuk AJAX
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'abbreviation' => 'nullable|string|max:10',
            'priority' => 'nullable|integer|min:1',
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