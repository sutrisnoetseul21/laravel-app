<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with('user')->latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $articles = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => Article::count(),
            'published' => Article::where('status', 'published')->count(),
            'draft' => Article::where('status', 'draft')->count(),
        ];

        return view('admin.articles.index', compact('articles', 'stats'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        
        // Debug: Log data yang masuk
        Log::info('Article Store Request:', [
            'all_data' => $request->all(),
            'has_file' => $request->hasFile('thumbnail'),
            'file_info' => $request->hasFile('thumbnail') ? $request->file('thumbnail')->getClientOriginalName() : 'no file'
        ]);

        // Validasi
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048|dimensions:min_width=200,min_height=200,max_width=4000,max_height=4000',
            'excerpt' => 'nullable|string|max:500',
            'status' => 'required|in:draft,published',
        ]);

        // Generate slug unik
        $slug = Str::slug($request->title, '-');
        $originalSlug = $slug;
        $count = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        // Handle upload thumbnail
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            try {
                $file = $request->file('thumbnail');
                
                // Log info file
                Log::info('Uploading thumbnail:', [
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType()
                ]);

                // Simpan dengan nama custom (opsional)
                $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $thumbnailPath = $file->storeAs('thumbnails', $fileName, 'public');
                
                Log::info('Thumbnail uploaded successfully:', ['path' => $thumbnailPath]);
            } catch (\Exception $e) {
                Log::error('Thumbnail upload failed:', ['error' => $e->getMessage()]);
                return back()->withErrors(['thumbnail' => 'Gagal mengupload gambar: ' . $e->getMessage()])->withInput();
            }
        }

        // Simpan artikel
        try {
            $article = Article::create([
                'title' => $request->title,
                'slug' => $slug,
                'thumbnail' => $thumbnailPath,
                'excerpt' => $request->excerpt,
                'content' => $request->content,
                'user_id' => Auth::id(),
                'status' => $request->status,
                'views' => 0,
            ]);

            Log::info('Article created successfully:', ['id' => $article->id]);

            return redirect()
                ->route('admin.articles.index')
                ->with('success', 'Artikel berhasil ditambahkan!');
        } catch (\Exception $e) {
            // Jika gagal simpan artikel, hapus thumbnail yang sudah diupload
            if ($thumbnailPath && Storage::disk('public')->exists($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }

            Log::error('Article creation failed:', ['error' => $e->getMessage()]);
            
            return back()
                ->withErrors(['error' => 'Gagal menyimpan artikel: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048|dimensions:min_width=200,min_height=200,max_width=4000,max_height=4000',
            'excerpt' => 'nullable|string|max:500',
            'status' => 'required|in:draft,published',
        ]);

        $slug = Str::slug($request->title, '-');
        $originalSlug = $slug;
        $count = 1;
        while (Article::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $thumbnailPath = $article->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $article->update([
            'title' => $request->title,
            'slug' => $slug,
            'thumbnail' => $thumbnailPath,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroy(Article $article)
    {
        if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus!');
    }
}