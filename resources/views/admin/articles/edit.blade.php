@extends('admin.layouts.admin')
@section('title', 'Edit Artikel')

@push('styles')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Inter', sans-serif;
    }
    .container {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
</style>
@endpush

@section('content')
<div class="bg-gray-50 p-4 md:p-6 min-h-screen">
    <div class="max-w-7xl mx-auto">
        
        {{-- Header Halaman & Tombol Kembali --}}
        <div class="mb-6 flex flex-col md:flex-row items-start md:items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-1">Edit Artikel</h1>
                <p class="text-gray-600 truncate max-w-lg">Mengedit: {{ $article->title }}</p>
            </div>
            <a href="{{ route('admin.articles.index') }}" class="mt-3 md:mt-0 bg-white text-gray-700 px-4 py-2 rounded-lg shadow-sm border border-gray-300 hover:bg-gray-50 transition-colors text-sm font-medium">
                &larr; Kembali ke Daftar
            </a>
        </div>

        {{-- Notifikasi Error --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-sm" role="alert">
                <strong class="font-bold">Oops! Ada kesalahan.</strong>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Utama --}}
        <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') {{-- Penting untuk Update --}}
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- KOLOM KIRI (LEBAR): KONTEN ARTIKEL --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 space-y-4">
                            {{-- Judul --}}
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Artikel <span class="text-red-500">*</span></label>
                                <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror" required>
                                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Cuplikan/Excerpt --}}
                            <div>
                                <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">Cuplikan Singkat (Opsional)</label>
                                <textarea name="excerpt" id="excerpt" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('excerpt', $article->excerpt) }}</textarea>
                                <p class="text-xs text-gray-500 mt-1">Ringkasan singkat artikel (max 500 karakter).</p>
                            </div>

                            {{-- Isi Konten --}}
                            <div>
                                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Isi Artikel <span class="text-red-500">*</span></label>
                                <textarea name="content" id="content" rows="15" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('content') border-red-500 @enderror" required>{{ old('content', $article->content) }}</textarea>
                                @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN (SEMPIT): PENGATURAN --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Pengaturan</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            {{-- Status --}}
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                                <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    <option value="draft" {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>Published</option>
                                </select>
                            </div>

                            {{-- Thumbnail --}}
                            <div>
                                <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-1">Ganti Thumbnail</label>
                                <input type="file" name="thumbnail" id="thumbnail" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-lg p-2">
                                <p class="text-xs text-gray-500 mt-1">Max 2MB. Kosongkan jika tidak ingin diganti.</p>
                                @error('thumbnail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                                {{-- Preview Thumbnail Saat Ini --}}
                                @if ($article->thumbnail)
                                    <div class="mt-4">
                                        <p class="text-sm font-medium text-gray-700 mb-2">Thumbnail Saat Ini:</p>
                                        <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-auto rounded-lg shadow-sm border border-gray-200">
                                    </div>
                                @endif
                            </div>
                        </div>
                        {{-- Tombol Simpan --}}
                        <div class="bg-gray-50 p-4 rounded-b-xl flex justify-end">
                            <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                                Update Artikel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection