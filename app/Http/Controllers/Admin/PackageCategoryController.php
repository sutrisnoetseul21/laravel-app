<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackageCategory; // Pastikan namespace Model benar
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageCategoryController extends Controller
{
    /**
     * Menampilkan daftar semua kategori paket.
     */
    public function index()
    {
        // Urutkan berdasarkan nama
        $packageCategories = PackageCategory::orderBy('name')->get();
        // Gunakan path view dengan underscore sesuai file controller Anda
        return view('admin.package_categories.index', compact('packageCategories'));
    }

    /**
     * Menampilkan form untuk membuat kategori paket baru.
     */
    public function create()
    {
        // Gunakan path view dengan underscore
        return view('admin.package_categories.create');
    }

    /**
     * Menyimpan kategori paket baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:package_categories,name',
            'description' => 'nullable|string',
        ]);

        $category = PackageCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'],
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'category' => $category]);
        }

        return redirect()->route('admin.package-categories.index')->with('success', 'Kategori paket berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit kategori paket.
     */
    public function edit(PackageCategory $packageCategory) // Route Model Binding
    {
        if (request()->expectsJson()) {
            return response()->json($packageCategory);
        }
        // Gunakan path view dengan underscore
        return view('admin.package_categories.edit', compact('packageCategory'));
    }

    /**
     * Memperbarui kategori paket di database.
     */
    public function update(Request $request, PackageCategory $packageCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:package_categories,name,' . $packageCategory->id,
            'description' => 'nullable|string',
        ]);

        $packageCategory->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'],
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'category' => $packageCategory]);
        }

        return redirect()->route('admin.package-categories.index')->with('success', 'Kategori paket berhasil diperbarui!');
    }

    /**
     * Menghapus kategori paket dari database.
     */
    public function destroy(PackageCategory $packageCategory)
    {
        // Tambahkan try-catch untuk penanganan error jika kategori masih terpakai
        try {
            // Cek relasi ke Paket (jika ada)
            // if ($packageCategory->packages()->exists()) {
            //     return redirect()->route('admin.package-categories.index')->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh paket.');
            // }
            $packageCategory->delete();
            
            if (request()->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Kategori paket berhasil dihapus!']);
            }
            
            return redirect()->route('admin.package-categories.index')->with('success', 'Kategori paket berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            // Tangani error foreign key constraint (jika ada relasi)
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Gagal menghapus kategori. Pastikan tidak ada paket yang menggunakan kategori ini.'], 422);
            }
            return redirect()->route('admin.package-categories.index')->with('error', 'Gagal menghapus kategori. Pastikan tidak ada paket yang menggunakan kategori ini.');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Gagal menghapus kategori.'], 500);
            }
            return redirect()->route('admin.package-categories.index')->with('error', 'Gagal menghapus kategori.');
        }
    }
}