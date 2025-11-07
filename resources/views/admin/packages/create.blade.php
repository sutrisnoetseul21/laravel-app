@extends('layouts.admin')
@section('title', 'Tambah Paket Belajar Baru')

@push('styles')
<style>
    /* Gradient backgrounds */
    .gradient-blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .gradient-green { background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); }
    .gradient-purple { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
    
    /* Card hover effects */
    .form-section { 
        transition: all 0.3s ease; 
        position: relative;
        overflow: hidden;
    }
    .form-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, transparent, currentColor, transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .form-section:hover::before { opacity: 1; }
    .form-section:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.15); }
    
    /* Input focus effects */
    .modern-input:focus {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
    }
    
    /* Image preview styling */
    .image-preview-container {
        transition: all 0.3s ease;
        position: relative;
        border: 2px dashed #d1d5db;
        border-radius: 12px;
        padding: 1rem;
        background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
    }
    .image-preview-container:hover {
        border-color: #a855f7;
        background: linear-gradient(135deg, #faf5ff 0%, #ffffff 100%);
    }
    .image-preview img {
        max-height: 200px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    .image-preview img:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }
    
    /* File input custom styling */
    .custom-file-input {
        position: relative;
        cursor: pointer;
    }
    .custom-file-input input[type="file"] {
        opacity: 0;
        position: absolute;
        cursor: pointer;
    }
    .file-upload-button {
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
        color: white;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(168, 85, 247, 0.3);
    }
    .file-upload-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(168, 85, 247, 0.4);
    }
    
    /* Required asterisk animation */
    @keyframes pulse-red {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    .text-red-500 {
        animation: pulse-red 2s ease-in-out infinite;
    }
    
    /* Button effects */
    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }
    
    /* Section icons animation */
    .section-icon {
        animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(5deg); }
    }
    
    /* Alert styling */
    .modern-alert {
        animation: slideInDown 0.5s ease-out;
    }
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Custom Scrollbar for Exam List */
    .custom-scrollbar::-webkit-scrollbar {
        width: 8px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 10px;
        border: 2px solid #f1f5f9;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
    }
    
    /* Checkbox animation */
    .exam-checkbox:checked {
        animation: checkboxPop 0.3s ease;
    }
    @keyframes checkboxPop {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }
    
    /* Smooth fade for exam items */
    .exam-item {
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Modern Header with Breadcrumb --}}
    <div class="mb-8">
        <nav class="flex mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li class="inline-flex items-center">
                    <a href="{{ route('admin.packages.index') }}" class="inline-flex items-center text-sm font-medium text-gray-900 hover:text-blue-600 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                        Paket Belajar
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="ml-2 text-sm font-medium text-gray-700">Tambah Baru</span>
                    </div>
                </li>
            </ol>
        </nav>
        
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-2 tracking-tight flex items-center">
                    <span class="section-icon mr-3 text-4xl">📦</span>
                    Tambah Paket Belajar
                </h1>
                <p class="text-gray-600 text-sm md:text-base flex items-center">
                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    Lengkapi informasi paket belajar untuk siswa
                </p>
            </div>
        </div>
    </div>

    {{-- Error Alerts --}}
    @if ($errors->any())
        <div class="modern-alert bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-xl p-5 mb-6 shadow-lg" role="alert">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="font-bold text-red-800 mb-2">Terjadi Kesalahan:</p>
                    <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif
    
    @if (session('error'))
        <div class="modern-alert bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-xl p-5 mb-6 shadow-lg" role="alert">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p class="font-medium text-red-700">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- Main Form --}}
    <form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        {{-- Section 1: Informasi Dasar --}}
        <div class="form-section bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden" style="color: #667eea;">
            <div class="bg-gradient-to-r from-blue-50 via-indigo-50 to-purple-50 border-b border-gray-200 px-6 py-4">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <span class="section-icon text-3xl mr-3">📋</span>
                    Informasi Dasar
                </h2>
                <p class="text-sm text-gray-600 mt-1">Detail utama paket belajar</p>
            </div>
            
            <div class="p-6 space-y-5">
                {{-- Judul & Kategori --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul Paket <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            </div>
                            <input type="text" id="title" name="title" value="{{ old('title') }}" required 
                                   class="modern-input w-full pl-10 pr-4 py-3 border {{ $errors->has('title') ? 'border-red-500' : 'border-gray-300' }} rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                   placeholder="Contoh: Paket SKD CPNS 2024">
                        </div>
                        @error('title')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                    </div>
                    
                    <div>
                        <label for="package_category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Kategori Paket <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            </div>
                            <select id="package_category_id" name="package_category_id" required 
                                    class="modern-input w-full pl-10 pr-4 py-3 border {{ $errors->has('package_category_id') ? 'border-red-500' : 'border-gray-300' }} rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all appearance-none bg-white">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat) 
                                    <option value="{{ $cat->id }}" {{ old('package_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option> 
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                        @error('package_category_id')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Template Ujian --}}
                {{-- TAMBAHKAN BLOK INI --}}
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-sm font-semibold text-gray-700 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Pilih Template Ujian
                            <span class="ml-2 text-xs text-gray-500 font-normal">(Boleh lebih dari satu)</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <span id="selected-count" class="text-xs font-bold text-white bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-1.5 rounded-full shadow-md">
                                <span id="count-number">0</span> Terpilih
                            </span>
                        </div>
                    </div>
                    
                    {{-- Search Box dengan design modern --}}
                    <div class="mb-3">
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input type="text" id="exam-search" 
                                   class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all placeholder-gray-400 hover:border-gray-300"
                                   placeholder="🔍 Ketik untuk mencari ujian...">
                        </div>
                    </div>

                    {{-- Action Buttons dengan design modern --}}
                    <div class="flex items-center gap-2 mb-3 p-3 bg-gradient-to-r from-gray-50 to-blue-50 rounded-lg border border-gray-200">
                        <button type="button" id="select-all-exams" 
                                class="flex items-center gap-1.5 text-xs px-4 py-2 bg-white text-blue-700 rounded-lg hover:bg-blue-700 hover:text-white transition-all font-semibold border border-blue-200 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Pilih Semua
                        </button>
                        <button type="button" id="deselect-all-exams" 
                                class="flex items-center gap-1.5 text-xs px-4 py-2 bg-white text-gray-700 rounded-lg hover:bg-red-500 hover:text-white transition-all font-semibold border border-gray-200 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Hapus Semua
                        </button>
                        <div class="ml-auto flex items-center gap-1.5 text-xs text-gray-600 font-medium bg-white px-3 py-1.5 rounded-lg border border-gray-200">
                            <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span id="visible-count">{{ count($exams) }}</span> Tersedia
                        </div>
                    </div>
                    
                    {{-- List Container dengan design modern --}}
                    <div id="exam-list-container" class="max-h-72 overflow-y-auto rounded-xl border-2 border-gray-200 bg-gradient-to-br from-white to-gray-50 shadow-inner custom-scrollbar">
                        <div class="p-4 space-y-2">
                            @forelse($exams as $exam)
                                <label class="exam-item flex items-center space-x-3 cursor-pointer group p-3 rounded-lg transition-all border-2 border-transparent hover:border-blue-300 hover:bg-blue-50 hover:shadow-md" data-title="{{ strtolower($exam->title) }}">
                                    <div class="relative">
                                        <input type="checkbox" name="exams[]" value="{{ $exam->id }}"
                                            class="exam-checkbox form-checkbox h-5 w-5 text-blue-600 border-2 border-gray-300 rounded focus:ring-2 focus:ring-blue-500 transition-all cursor-pointer"
                                            {{ in_array($exam->id, old('exams', [])) ? 'checked' : '' }}
                                        >
                                        <div class="absolute inset-0 rounded border-2 border-blue-500 scale-0 group-hover:scale-110 transition-transform pointer-events-none"></div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm font-semibold text-gray-800 group-hover:text-blue-700 transition-colors truncate">
                                                {{ $exam->title }}
                                            </span>
                                            <span class="ml-2 inline-flex items-center gap-1 text-xs font-medium text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full group-hover:bg-blue-100 group-hover:text-blue-700 transition-colors flex-shrink-0">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                {{ $exam->questions_count ?? $exam->questions->count() }} Soal
                                            </span>
                                        </div>
                                    </div>
                                </label>
                            @empty
                                <div class="text-center py-12">
                                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p class="text-sm text-gray-500 font-medium">Belum ada template ujian</p>
                                    <p class="text-xs text-gray-400 mt-1">Silakan buat di Manajemen Ujian terlebih dahulu</p>
                                </div>
                            @endforelse
                            <div id="no-results-message" class="text-center py-12 hidden">
                                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <p class="text-sm text-gray-500 font-medium">Tidak ada ujian yang sesuai</p>
                                <p class="text-xs text-gray-400 mt-1">Coba kata kunci pencarian lain</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi Singkat --}}
                <div>
                    <label for="short_description" class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi Singkat
                    </label>
                    <textarea id="short_description" name="short_description" rows="3" 
                              class="modern-input w-full px-4 py-3 border {{ $errors->has('short_description') ? 'border-red-500' : 'border-gray-300' }} rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none" 
                              placeholder="Ringkasan singkat tentang paket ini (maks 500 karakter)">{{ old('short_description') }}</textarea>
                    @error('short_description')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

                {{-- Deskripsi Panjang --}}
                <div>
                    <label for="long_description" class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi Lengkap
                    </label>
                    <textarea id="long_description" name="long_description" rows="5" 
                              class="modern-input w-full px-4 py-3 border {{ $errors->has('long_description') ? 'border-red-500' : 'border-gray-300' }} rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none" 
                              placeholder="Deskripsi detail tentang isi paket, manfaat, dan fitur-fitur yang ada...">{{ old('long_description') }}</textarea>
                    @error('long_description')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

                {{-- Status & Validity --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                            Status Publikasi <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <select id="status" name="status" required 
                                    class="modern-input w-full pl-10 pr-4 py-3 border {{ $errors->has('status') ? 'border-red-500' : 'border-gray-300' }} rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all appearance-none bg-white">
                                <option value="Draft" {{ old('status', 'Draft') == 'Draft' ? 'selected' : '' }}>Draft</option>
                                <option value="Published" {{ old('status') == 'Published' ? 'selected' : '' }}>Published</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                        @error('status')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                    </div>
                    
                    <div>
                        <label for="validity_days" class="block text-sm font-semibold text-gray-700 mb-2">
                            Masa Berlaku (Hari)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="number" id="validity_days" name="validity_days" value="{{ old('validity_days') }}" min="1" 
                                   class="modern-input w-full pl-10 pr-4 py-3 border {{ $errors->has('validity_days') ? 'border-red-500' : 'border-gray-300' }} rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                                   placeholder="Kosongkan untuk akses selamanya">
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Kosongkan jika paket berlaku selamanya</p>
                        @error('validity_days')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 2: Informasi Harga --}}
        <div class="form-section bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden" style="color: #84fab0;">
            <div class="bg-gradient-to-r from-green-50 via-emerald-50 to-teal-50 border-b border-gray-200 px-6 py-4">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <span class="section-icon text-3xl mr-3">💰</span>
                    Informasi Harga
                </h2>
                <p class="text-sm text-gray-600 mt-1">Tentukan harga paket belajar</p>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="original_price" class="block text-sm font-semibold text-gray-700 mb-2">
                            Harga Asli (Rp) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-medium">Rp</span>
                            </div>
                            <input type="number" id="original_price" name="original_price" value="{{ old('original_price', 0) }}" min="0" required 
                                   class="modern-input w-full pl-12 pr-4 py-3 border {{ $errors->has('original_price') ? 'border-red-500' : 'border-gray-300' }} rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" 
                                   placeholder="0">
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Harga sebelum diskon</p>
                        @error('original_price')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                    </div>
                    
                    <div>
                        <label for="sale_price" class="block text-sm font-semibold text-gray-700 mb-2">
                            Harga Jual (Rp) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-medium">Rp</span>
                            </div>
                            <input type="number" id="sale_price" name="sale_price" value="{{ old('sale_price', 0) }}" min="0" required 
                                   class="modern-input w-full pl-12 pr-4 py-3 border {{ $errors->has('sale_price') ? 'border-red-500' : 'border-gray-300' }} rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" 
                                   placeholder="0">
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Harga yang dibayar siswa</p>
                        @error('sale_price')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                    </div>
                </div>
                
                {{-- Price Preview --}}
                <div class="mt-5 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-600 mb-1">Preview Harga:</p>
                            <div class="flex items-baseline space-x-3">
                                <span id="preview-original" class="text-lg text-gray-400 line-through">Rp 0</span>
                                <span id="preview-sale" class="text-2xl font-bold text-green-600">Rp 0</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-medium text-gray-600 mb-1">Diskon:</p>
                            <span id="preview-discount" class="inline-block px-3 py-1 bg-red-500 text-white text-sm font-bold rounded-full">0%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 3: Gambar/Thumbnail --}}
        <div class="form-section bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden" style="color: #a8edea;">
            <div class="bg-gradient-to-r from-purple-50 via-pink-50 to-purple-50 border-b border-gray-200 px-6 py-4">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <span class="section-icon text-3xl mr-3">🖼️</span>
                    Gambar Paket (Thumbnail)
                </h2>
                <p class="text-sm text-gray-600 mt-1">Upload gambar untuk menarik perhatian siswa</p>
            </div>
            
            <div class="p-6">
                <div class="image-preview-container">
                    <div class="text-center">
                        <label for="thumbnail" class="cursor-pointer">
                            <div class="file-upload-button inline-flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                Pilih Gambar
                            </div>
                            <input type="file" id="thumbnail" name="thumbnail" accept="image/*" onchange="previewImage(this, 'thumbnail_preview')" class="hidden">
                        </label>
                        <p class="text-xs text-gray-500 mt-3">Format: JPG, PNG, GIF • Maksimal: 2MB • Rekomendasi: 800x600px</p>
                    </div>
                    
                    @error('thumbnail')
                        <p class="text-red-500 text-xs mt-3 text-center flex items-center justify-center">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                    
                    {{-- Preview Container --}}
                    <div id="thumbnail_preview" class="mt-5 hidden">
                        <div class="text-center">
                            <p class="text-sm font-semibold text-gray-700 mb-3 flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                </svg>
                                Preview Gambar
                            </p>
                            <div class="image-preview inline-block">
                                <img class="max-w-full h-auto rounded-xl border-4 border-purple-200" alt="Preview Thumbnail">
                            </div>
                            <button type="button" onclick="clearImage('thumbnail', 'thumbnail_preview')" class="mt-4 inline-flex items-center px-4 py-2 bg-red-100 text-red-700 text-sm font-medium rounded-lg hover:bg-red-200 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Hapus Gambar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <div class="flex flex-col sm:flex-row items-center justify-between space-y-3 sm:space-y-0 sm:space-x-4">
                <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">Pastikan semua data sudah benar</span>
                </div>
                <div class="flex items-center space-x-3 w-full sm:w-auto">
                    <a href="{{ route('admin.packages.index') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-300 transition-all duration-200 shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Batal
                    </a>
                    <button type="submit" class="flex-1 sm:flex-none inline-flex items-center justify-center px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Paket
                    </button>

                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Preview image function
    function previewImage(input, previewId) {
        const previewContainer = document.getElementById(previewId);
        const previewImg = previewContainer ? previewContainer.querySelector('img') : null;
        
        if (!previewContainer || !previewImg) return;

        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Validate file size (2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 2MB.');
                input.value = '';
                return;
            }
            
            // Validate file type
            if (!file.type.match('image.*')) {
                alert('File harus berupa gambar!');
                input.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) { 
                previewImg.src = e.target.result; 
                previewContainer.classList.remove('hidden');
                
                // Add animation
                previewContainer.style.animation = 'slideInUp 0.5s ease-out';
            }
            reader.readAsDataURL(file);
        } else {
            previewImg.src = ''; 
            previewContainer.classList.add('hidden');
        }
    }
    
    // Clear image function
    function clearImage(inputId, previewId) {
        const input = document.getElementById(inputId);
        const previewContainer = document.getElementById(previewId);
        
        if (input) input.value = '';
        if (previewContainer) {
            previewContainer.classList.add('hidden');
            const img = previewContainer.querySelector('img');
            if (img) img.src = '';
        }
    }
    
    // Price preview calculator
    function updatePricePreview() {
        const originalPrice = parseFloat(document.getElementById('original_price').value) || 0;
        const salePrice = parseFloat(document.getElementById('sale_price').value) || 0;
        
        // Update preview text
        document.getElementById('preview-original').textContent = 'Rp ' + originalPrice.toLocaleString('id-ID');
        document.getElementById('preview-sale').textContent = 'Rp ' + salePrice.toLocaleString('id-ID');
        
        // Calculate discount
        let discount = 0;
        if (originalPrice > 0 && salePrice < originalPrice) {
            discount = Math.round(((originalPrice - salePrice) / originalPrice) * 100);
        }
        document.getElementById('preview-discount').textContent = discount + '%';
    }
    
    // Auto-hide alerts
    document.addEventListener('DOMContentLoaded', function() {
        // Price preview listeners
        const originalPriceInput = document.getElementById('original_price');
        const salePriceInput = document.getElementById('sale_price');
        
        if (originalPriceInput) {
            originalPriceInput.addEventListener('input', updatePricePreview);
            originalPriceInput.addEventListener('change', updatePricePreview);
        }
        
        if (salePriceInput) {
            salePriceInput.addEventListener('input', updatePricePreview);
            salePriceInput.addEventListener('change', updatePricePreview);
        }
        
        // Initial preview update
        updatePricePreview();
        
        // Auto-hide error alerts after 10 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.modern-alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 500);
            });
        }, 10000);
    });
    
    // Form validation before submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const salePrice = parseFloat(document.getElementById('sale_price').value) || 0;
        const originalPrice = parseFloat(document.getElementById('original_price').value) || 0;
        
        if (salePrice > originalPrice) {
            e.preventDefault();
            alert('Harga jual tidak boleh lebih besar dari harga asli!');
            return false;
        }
    });

    // ====== EXAM FILTER & SELECTION SCRIPT ======
    const searchInput = document.getElementById('exam-search');
    const examItems = document.querySelectorAll('.exam-item');
    const examCheckboxes = document.querySelectorAll('.exam-checkbox');
    const selectAllBtn = document.getElementById('select-all-exams');
    const deselectAllBtn = document.getElementById('deselect-all-exams');
    const countNumber = document.getElementById('count-number');
    const visibleCount = document.getElementById('visible-count');
    const noResultsMessage = document.getElementById('no-results-message');

    // Update counter
    function updateCounter() {
        const checkedCount = document.querySelectorAll('.exam-checkbox:checked').length;
        countNumber.textContent = checkedCount;
    }

    // Update visible count
    function updateVisibleCount() {
        const visibleItems = Array.from(examItems).filter(item => item.style.display !== 'none').length;
        visibleCount.textContent = visibleItems;
        
        // Show/hide no results message
        if (visibleItems === 0 && examItems.length > 0) {
            noResultsMessage.classList.remove('hidden');
        } else {
            noResultsMessage.classList.add('hidden');
        }
    }

    // Search/Filter functionality
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            examItems.forEach(item => {
                const title = item.getAttribute('data-title');
                if (title.includes(searchTerm)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
            
            updateVisibleCount();
        });
    }

    // Select All functionality
    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function() {
            examItems.forEach(item => {
                if (item.style.display !== 'none') {
                    const checkbox = item.querySelector('.exam-checkbox');
                    if (checkbox) checkbox.checked = true;
                }
            });
            updateCounter();
        });
    }

    // Deselect All functionality
    if (deselectAllBtn) {
        deselectAllBtn.addEventListener('click', function() {
            examCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            updateCounter();
        });
    }

    // Update counter when checkboxes change
    examCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateCounter);
    });

    // Initial counter update
    updateCounter();
    updateVisibleCount();
</script>
@endpush