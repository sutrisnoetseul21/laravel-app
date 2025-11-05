@extends('admin.layouts.admin')
@section('title', 'Tambah Grup Baru')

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
                <h1 class="text-2xl font-bold text-gray-800 mb-1">Tambah Grup Baru</h1>
                <p class="text-gray-600">Membuat kategori grup baru untuk pengguna</p>
            </div>
            <a href="{{ route('admin.groups.index') }}" class="mt-3 md:mt-0 bg-white text-gray-700 px-4 py-2 rounded-lg shadow-sm border border-gray-300 hover:bg-gray-50 transition-colors text-sm font-medium">
                &larr; Kembali ke Daftar Grup
            </a>
        </div>

        {{-- Form Utama --}}
        <div class="max-w-2xl"> {{-- Batasi lebar form agar lebih rapi --}}
            <form action="{{ route('admin.groups.store') }}" method="POST">
                @csrf
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Detail Grup</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        {{-- Nama Grup --}}
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Grup</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" 
                                   placeholder="Contoh: CPNS 2025 Batch 1" required>
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        {{-- Deskripsi --}}
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat (Opsional)</label>
                            <textarea name="description" id="description" rows="4" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror"
                                      placeholder="Jelaskan sedikit tentang grup ini...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    {{-- Tombol Simpan --}}
                    <div class="bg-gray-50 p-4 rounded-b-xl flex justify-end">
                        <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Simpan Grup
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>
{{-- =============================================== --}}
{{-- !! PERBAIKAN DI SINI !! --}}
{{-- =============================================== --}}
@endsection