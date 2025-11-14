<?php

namespace App\Http\Controllers;

use App\Models\Article; // Kita tetap menggunakan model Article
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Menampilkan halaman yang berisi SEMUA artikel (dengan paginasi).
     */
    public function index()
    {
        // Ambil semua artikel yang statusnya 'published', urutkan dari yang terbaru
        $articles = Article::with('user')
            ->where('status', 'published')
            ->latest()
            ->paginate(10); // 10 artikel per halaman

        // Kirim data ke view 'articles.index'
        return view('articles.index', compact('articles'));
    }

    /**
     * Menampilkan SATU artikel secara detail berdasarkan slug-nya.
     */
    public function show($slug)
    {
        // Cari artikel berdasarkan slug, jika tidak ada, tampilkan error 404
        $article = Article::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Increment views count
        $article->incrementViews();

        // Kirim data ke view 'articles.show'
        return view('articles.show', compact('article'));
    }
}