<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamCategory; // (Atau 'use App\ExamCategory;', sesuaikan dengan milik Anda)
use Illuminate\Http\Request;

// --- PASTIKAN DUA BARIS INI ADA ---
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class ExamCategoryController extends Controller {
    
    public function index() {
        $categories = ExamCategory::orderBy('name')->get(); 
        
        // (FIX) Menggunakan underscore
        return view('admin.exam_categories.index', compact('categories'));
    }

    public function create() {
        // (FIX) Menggunakan underscore
        return view('admin.exam_categories.create');
    }

    public function store(Request $request) {
        
        // Kita gunakan Validator manual agar bisa kirim respon JSON
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:exam_categories',
            'description' => 'nullable|string',
        ]);

        // Jika validasi gagal
        if ($validator->fails()) {
            // Kirim balasan JSON berisi daftar error
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Jika validasi sukses, buat data
        ExamCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description ?? null 
        ]);
        
        // Kirim balasan JSON sukses
        return response()->json(['success' => 'Kategori berhasil dibuat.']);
    }

public function show(ExamCategory $examCategory)
    {
        // Kembalikan data kategori sebagai JSON
        return response()->json($examCategory);
    }

 public function edit(ExamCategory $examCategory) {
        // (MODIFIKASI) Kembalikan data sebagai JSON
        // Variabel $examCategory otomatis diisi oleh Laravel
        return response()->json($examCategory);
    }

public function update(Request $request, ExamCategory $examCategory) {
        // Validasi manual untuk respon JSON
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:exam_categories,name,'.$examCategory->id,
            'description' => 'nullable|string', 
        ]);

        // Jika validasi gagal
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Jika validasi sukses, update data
        $examCategory->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description ?? null
        ]);
        
        // Kirim respon sukses
        return response()->json(['success' => 'Kategori berhasil diperbarui.']);
    }

    public function destroy(ExamCategory $examCategory) {
        try { 
            $examCategory->delete();
            return redirect()->route('admin.exam-categories.index')->with('success', 'Kategori berhasil dihapus.');
        } catch (\Exception $e) { 
            return back()->with('error', 'Gagal menghapus: Kategori mungkin masih digunakan.'); 
        }
    }
}