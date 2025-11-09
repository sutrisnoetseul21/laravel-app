<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class PackageController extends Controller
{
    public function index()
    {
        // (REVISI) Ganti with('exam') -> with('exams')
        $packages = Package::with('category', 'exams')->latest()->paginate(10);
        $categories = PackageCategory::orderBy('name')->pluck('name', 'id');
        
        // (REVISI) Hapus 'exam_id' dan ganti 'exam' -> 'exams'
        $allPackagesForJs = Package::select('id', 'title', 'package_category_id', 'sale_price', 'status', 'thumbnail', 'short_description')
                            ->with('category:id,name', 'exams:id,title') // <-- REVISI DI SINI
                            ->latest()
                            ->get();
                            
        return view('admin.packages.index', compact('packages', 'categories', 'allPackagesForJs'));
    }

    public function create()
    {
        $categories = PackageCategory::all();
        $exams = Exam::orderBy('title')->get(); 
        return view('admin.packages.create', compact('categories', 'exams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:packages',
            'package_category_id' => 'required|exists:package_categories,id',
            // 'exam_id' => 'required|exists:exams,id', // <-- HAPUS VALIDASI INI
            'short_description' => 'nullable|string|max:500',
            'long_description' => 'nullable|string',
            'original_price' => 'required|integer|min:0',
            'sale_price' => 'required|integer|min:0|lte:original_price',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048|dimensions:min_width=200,min_height=200,max_width=4000,max_height=4000',
            'status' => 'required|in:Published,Draft',
            'validity_days' => 'nullable|integer|min:1',
            'exams' => 'nullable|array', 
            'exams.*' => 'exists:exams,id'
        ]);

        // ... (Logika file upload, slug, dan diskon Anda sudah benar)
        $slug = Str::slug($validated['title']);
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail'); $folder = 'packages'; $destinationPath = public_path('storage/' . $folder); $filename = uniqid() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            if (!File::isDirectory($destinationPath)) File::makeDirectory($destinationPath, 0775, true, true);
            $file->move($destinationPath, $filename); $thumbnailPath = $folder . '/' . $filename;
        }
        $discount = 0;
        if ($validated['original_price'] > 0 && $validated['sale_price'] < $validated['original_price']) { $discount = round((($validated['original_price'] - $validated['sale_price']) / $validated['original_price']) * 100); }


        $package = Package::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'package_category_id' => $validated['package_category_id'],
            // 'exam_id' => $validated['exam_id'], // <-- HAPUS FIELD INI
            'short_description' => $validated['short_description'],
            'long_description' => $validated['long_description'],
            'original_price' => $validated['original_price'],
            'sale_price' => $validated['sale_price'],
            'discount_percentage' => $discount,
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
            'validity_days' => $validated['validity_days'] ?? null,
        ]);
        
        // Kode ini sekarang akan BERHASIL karena $package->exams() sudah ada di Model
        $package->exams()->sync($request->input('exams', [])); 
        
        return redirect()->route('admin.packages.index')->with('success', 'Paket belajar berhasil ditambahkan!');
    }

    public function edit(Package $package)
    {
        $categories = PackageCategory::orderBy('name')->get();
        $exams = Exam::orderBy('title')->get();
        $attachedExamIds = $package->exams()->pluck('id')->toArray();
        return view('admin.packages.edit', compact('package', 'categories', 'exams', 'attachedExamIds'));
    }

    public function update(Request $request, Package $package)
    {
         $validated = $request->validate([
            'title' => 'required|string|max:255|unique:packages,title,' . $package->id,
            'package_category_id' => 'required|exists:package_categories,id',
            // 'exam_id' => 'required|exists:exams,id', // <-- HAPUS VALIDASI INI
            'short_description' => 'nullable|string|max:500',
            'long_description' => 'nullable|string',
            'original_price' => 'required|integer|min:0',
            'sale_price' => 'required|integer|min:0|lte:original_price',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048|dimensions:min_width=200,min_height=200,max_width=4000,max_height=4000',
            'remove_thumbnail' => 'nullable|boolean',
            'status' => 'required|in:Published,Draft',
            'validity_days' => 'nullable|integer|min:1',
            'exams' => 'nullable|array',
            'exams.*' => 'exists:exams,id'
        ]);
         
        // ... (Logika file upload, slug, dan diskon Anda sudah benar) ...
         $slug = Str::slug($validated['title']);
         $thumbnailPath = $package->thumbnail;
         $oldThumbnailPathAbs = $thumbnailPath ? public_path('storage/' . $thumbnailPath) : null;
         if ($request->hasFile('thumbnail')) { if ($oldThumbnailPathAbs && File::exists($oldThumbnailPathAbs)) File::delete($oldThumbnailPathAbs); $file = $request->file('thumbnail'); $folder = 'packages'; $destinationPath = public_path('storage/' . $folder); $filename = uniqid() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension(); if (!File::isDirectory($destinationPath)) File::makeDirectory($destinationPath, 0775, true, true); $file->move($destinationPath, $filename); $thumbnailPath = $folder . '/' . $filename; }
         elseif ($request->input('remove_thumbnail') && $thumbnailPath) { if ($oldThumbnailPathAbs && File::exists($oldThumbnailPathAbs)) File::delete($oldThumbnailPathAbs); $thumbnailPath = null; }
         $discount = 0;
         if ($validated['original_price'] > 0 && $validated['sale_price'] < $validated['original_price']) { $discount = round((($validated['original_price'] - $validated['sale_price']) / $validated['original_price']) * 100); }


         $package->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'package_category_id' => $validated['package_category_id'],
            // 'exam_id' => $validated['exam_id'], // <-- HAPUS FIELD INI
            'short_description' => $validated['short_description'],
            'long_description' => $validated['long_description'],
            'original_price' => $validated['original_price'],
            'sale_price' => $validated['sale_price'],
            'discount_percentage' => $discount,
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
            'validity_days' => $validated['validity_days'] ?? null,
         ]);
         
        $package->exams()->sync($request->input('exams', []));
        return redirect()->route('admin.packages.index')->with('success', 'Paket belajar berhasil diperbarui!');
    }

    public function destroy(Package $package)
    {
        try {
            $thumbnailPathAbs = $package->thumbnail ? public_path('storage/' . $package->thumbnail) : null;
            if ($thumbnailPathAbs && File::exists($thumbnailPathAbs)) { File::delete($thumbnailPathAbs); }
            $package->delete();
            
            // Support AJAX request
            if (request()->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Paket belajar berhasil dihapus!']);
            }
            
            return redirect()->route('admin.packages.index')->with('success', 'Paket belajar berhasil dihapus!');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Gagal menghapus paket: ' . $e->getMessage()], 500);
            }
            return redirect()->route('admin.packages.index')->with('error', 'Gagal menghapus paket.');
        }
    }

    /**
     * Show test results for all exams in this package
     */
    public function showResults(Package $package)
    {
        // Load package dengan exams dan test results
        $package->load(['exams.testResults' => function($query) {
            $query->with('user')
                  ->orderBy('score', 'desc')
                  ->orderBy('created_at', 'asc');
        }]);

        return view('admin.packages.results', compact('package'));
    }
}