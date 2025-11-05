<?php

namespace App\Http\Controllers;

use App\Models\Article; // Pastikan ini ada
use App\Models\Package; // Pastikan ini ada
use Illuminate\Http\Request;


class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama (homepage).
     */
    public function index()
    {
        // 1. Ambil paket yang statusnya 'published'
        $packages = Package::where('status', 'published')
                           ->latest()
                           ->take(3) // <-- UBAH DI SINI
                           ->get();

        // 2. Ambil 3 artikel terbaru yang statusnya 'published'
        $articles = Article::where('status', 'published') //
                           ->latest()
                           ->take(3) // Ambil 3 artikel terbaru untuk promo
                           ->get();

        // 3. Kirim KEDUA variabel ke view 'home'
        return view('home', [
            'packages' => $packages,
            'articles' => $articles, // <-- (REVISI) Pastikan ini tidak dikomentari
        ]);
    }
}