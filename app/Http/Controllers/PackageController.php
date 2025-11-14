<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; // <-- (BARU) Tambahkan Request
use App\Models\Package;
use App\Models\PackageCategory; // <-- (BARU) Tambahkan Kategori

class PackageController extends Controller
{
    /**
     * Menampilkan halaman daftar paket (dengan filter).
     */
    public function index(Request $request) // <-- (BARU) Tambahkan Request $request
    {
        // (BARU) Ambil kategori untuk tombol filter
        $categories = PackageCategory::orderBy('name')->get();

        // (REVISI) Gunakan query builder untuk filter
        $query = Package::where('status', 'published')->with('category', 'exams');

        // (BARU) Logika Filter Kategori
        if ($request->filled('category')) {
            // Asumsi kategori Anda punya 'slug'
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // (BARU) Logika Filter Pencarian
        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        // (REVISI) Ambil hasil yang sudah difilter + Paginasi
        $packages = $query->latest()->paginate(9)->withQueryString(); // withQueryString() agar filter tetap ada saat ganti halaman

        // (REVISI) Kirim 'packages' dan 'categories'
        return view('packages.index', compact('packages', 'categories'));
    }

    /**
     * Menampilkan halaman detail paket (sudah benar dari file Anda).
     */
    public function show($slug)
    {
        $package = Package::where('slug', $slug)
                            ->where('status', 'published')
                            ->with(['exams.questions.subject']) // Load exams dengan questions dan subject
                            ->firstOrFail(); 

        // (REVISI) Logika baru untuk status kepemilikan
        $ownershipStatus = 'not_owned'; // Default jika user tidak login
        $isInCart = false;

        if (auth()->check()) {
            $user = auth()->user();
            $isInCart = $user->carts()->where('package_id', $package->id)->exists();
            
            // Cek status kepemilikan secara detail
            $ownership = $user->packages()->where('package_id', $package->id)->first();

            if ($ownership) {
                // User punya paket, cek apakah expired
                $isExpired = $ownership->pivot->expires_at && \Carbon\Carbon::parse($ownership->pivot->expires_at)->isPast();
                
                // Set statusnya: 'expired' or 'active'
                $ownershipStatus = $isExpired ? 'expired' : 'active';
            }
        }
        // AKHIR REVISI

        $recommendedPackages = Package::where('status', 'published')
                                      ->where('id', '!=', $package->id)
                                      ->latest()
                                      ->take(4)
                                      ->get();

        return view('packages.show', compact(
            'package', 
            'ownershipStatus', // <--- Kirim variabel baru ini
            'isInCart', 
            'recommendedPackages'
        ));
    }
}