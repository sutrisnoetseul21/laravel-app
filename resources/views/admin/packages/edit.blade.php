@extends('layouts.admin')
@section('title', 'Edit Paket Belajar')

@push('styles')
<style>
    .image-preview img { max-height: 120px; border-radius: 8px; }
    .existing-image img { max-height: 100px; border-radius: 8px; }
    .section-card {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    .section-card:hover {
        box-shadow: 0 8px 16px rgba(0,0,0,0.08);
        transform: translateX(4px);
    }
    .section-card.blue { border-left-color: #3b82f6; }
    .section-card.green { border-left-color: #10b981; }
    .section-card.purple { border-left-color: #8b5cf6; }
    .section-card.orange { border-left-color: #f59e0b; }
    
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
<div class="max-w-5xl mx-auto px-4 py-6">
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center justify-between mb-2">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Paket Belajar</h1>
                <p class="text-sm text-gray-600 mt-1">{{ $package->title }}</p>
            </div>
            <a href="{{ route('admin.packages.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors text-sm font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
        </div>
    </div>

    {{-- Error Handling --}}
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-lg shadow-sm" role="alert">
            <div class="flex items-center mb-2">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <p class="font-bold">Terjadi Kesalahan:</p>
            </div>
            <ul class="list-disc list-inside ml-7 space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-lg shadow-sm" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

     <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <form action="{{ route('admin.packages.update', $package->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="p-8 space-y-6">
                {{-- Informasi Dasar --}}
                 <div class="section-card blue bg-blue-50 rounded-xl p-6 border border-blue-200">
                      <h4 class="text-xl font-bold text-blue-900 mb-4 flex items-center">
                          <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                          </svg>
                          Informasi Dasar
                      </h4>
                      
                      {{-- Grid Judul & Kategori --}}
                      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
                           <div>
                                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Judul Paket <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="title" name="title" value="{{ old('title', $package->title) }}" required 
                                       class="w-full px-4 py-2.5 border {{ $errors->has('title') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="Masukkan judul paket...">
                                @error('title')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                           </div>
                           <div>
                                <label for="package_category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Kategori <span class="text-red-500">*</span>
                                </label>
                                <select id="package_category_id" name="package_category_id" required 
                                        class="w-full px-4 py-2.5 border {{ $errors->has('package_category_id') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $cat) 
                                        <option value="{{ $cat->id }}" {{ old('package_category_id', $package->package_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('package_category_id')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                           </div>
                      </div>

                      {{-- Template Ujian --}}
                    <div class="mb-5">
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
                                                {{ in_array($exam->id, old('exams', $attachedExamIds ?? [])) ? 'checked' : '' }}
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
                      <div class="mb-5">
                           <label for="short_description" class="block text-sm font-semibold text-gray-700 mb-2">
                               Deskripsi Singkat
                           </label>
                           <textarea id="short_description" name="short_description" rows="2" 
                                     class="w-full px-4 py-3 border {{ $errors->has('short_description') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                                     placeholder="Tulis deskripsi singkat...">{{ old('short_description', $package->short_description) }}</textarea>
                           @error('short_description')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                      </div>
                      
                      {{-- Deskripsi Panjang --}}
                      <div class="mb-5">
                           <label for="long_description" class="block text-sm font-semibold text-gray-700 mb-2">
                               Deskripsi Panjang
                           </label>
                           <textarea id="long_description" name="long_description" rows="4" 
                                     class="w-full px-4 py-3 border {{ $errors->has('long_description') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                                     placeholder="Tulis deskripsi lengkap paket...">{{ old('long_description', $package->long_description) }}</textarea>
                           @error('long_description')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                      </div>

                      {{-- Status & Validity --}}
                      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                           <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select id="status" name="status" required 
                                        class="w-full px-4 py-2.5 border {{ $errors->has('status') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="Draft" {{ old('status', $package->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="Published" {{ old('status', $package->status) == 'Published' ? 'selected' : '' }}>Published</option>
                                </select>
                                @error('status')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                           </div>
                           <div>
                                <label for="validity_days" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Masa Berlaku <span class="text-gray-500 text-xs">(Hari)</span>
                                </label>
                                <input type="number" id="validity_days" name="validity_days" value="{{ old('validity_days', $package->validity_days) }}" min="1" 
                                       class="w-full px-4 py-2.5 border {{ $errors->has('validity_days') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                       placeholder="Kosongkan jika selamanya">
                                @error('validity_days')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                           </div>
                      </div>
                 </div>

                {{-- Informasi Harga (Green Box) --}}
                <div class="section-card green bg-green-50 p-6 rounded-xl mb-6">
                     <h4 class="text-xl font-bold text-green-900 mb-4 flex items-center">
                         <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                         </svg>
                         Informasi Harga
                     </h4>
                     <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                          <div>
                               <label for="original_price" class="block text-sm font-semibold text-gray-700 mb-2">
                                   Harga Asli <span class="text-red-500">*</span>
                               </label>
                               <div class="relative">
                                   <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">Rp</span>
                                   <input type="number" id="original_price" name="original_price" value="{{ old('original_price', $package->original_price) }}" min="0" required 
                                          class="w-full pl-12 pr-4 py-2.5 border {{ $errors->has('original_price') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                          placeholder="0">
                               </div>
                               @error('original_price')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                          </div>
                          <div>
                               <label for="sale_price" class="block text-sm font-semibold text-gray-700 mb-2">
                                   Harga Jual <span class="text-red-500">*</span>
                               </label>
                               <div class="relative">
                                   <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">Rp</span>
                                   <input type="number" id="sale_price" name="sale_price" value="{{ old('sale_price', $package->sale_price) }}" min="0" required 
                                          class="w-full pl-12 pr-4 py-2.5 border {{ $errors->has('sale_price') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                          placeholder="0">
                               </div>
                               @error('sale_price')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                          </div>
                     </div>
                </div>

                {{-- Gambar Paket (Purple Box) --}}
                <div class="section-card purple bg-purple-50 p-6 rounded-xl mb-6">
                    <h4 class="text-xl font-bold text-purple-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Gambar Paket (Thumbnail)
                    </h4>
                    
                     @if ($package->thumbnail)
                        <div id="existing_thumbnail" class="mb-4 p-4 bg-white rounded-lg border border-purple-200">
                            <p class="text-sm font-semibold text-gray-700 mb-2">Gambar Saat Ini:</p>
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <img src="{{ asset('storage/' . $package->thumbnail) }}" alt="Thumbnail" 
                                         class="border-2 border-purple-200 rounded-lg max-w-[120px] h-auto shadow-sm">
                                </div>
                                <div class="flex items-center">
                                    <input class="form-checkbox h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500" 
                                           type="checkbox" name="remove_thumbnail" id="remove_thumbnail" value="1">
                                    <label class="ml-2 text-sm text-red-600 font-medium cursor-pointer" for="remove_thumbnail">
                                        Hapus gambar ini
                                    </label>
                                </div>
                            </div>
                        </div>
                     @endif
                     
                    <div>
                        <label for="thumbnail" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ $package->thumbnail ? 'Ganti Gambar' : 'Upload Gambar' }}
                        </label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" onchange="previewImage(this, 'thumbnail_preview')" 
                               class="w-full px-3 py-2 border {{ $errors->has('thumbnail') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm 
                                      file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:font-semibold 
                                      file:bg-purple-100 file:text-purple-700 hover:file:bg-purple-200 file:cursor-pointer
                                      focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.</p>
                        @error('thumbnail')<p class="text-red-500 text-xs mt-1.5 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                        <div id="thumbnail_preview" class="mt-3 hidden p-3 bg-white rounded-lg border border-purple-200">
                            <p class="text-xs font-semibold text-gray-600 mb-2">Preview Gambar Baru:</p>
                            <img class="max-w-[150px] h-auto rounded-lg border-2 border-purple-200 shadow-sm" alt="Preview Baru">
                        </div>
                    </div>
                </div>
            </div> {{-- end p-6 --}}
            
            {{-- Tombol Aksi --}}
            <div class="px-8 py-5 bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200 flex items-center justify-between rounded-b-2xl">
                <div class="flex items-center space-x-3">
                    <button type="submit" class="flex items-center px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 active:bg-blue-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update Paket
                    </button>
                    <a href="{{ route('admin.packages.index') }}" class="flex items-center px-6 py-2.5 bg-white text-gray-700 rounded-lg hover:bg-gray-100 border border-gray-300 transition-all text-sm font-semibold">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Batal
                    </a>
                </div>
                <div class="text-xs text-gray-500">
                    <span class="text-red-500">*</span> Wajib diisi
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
{{-- Script Preview Gambar untuk halaman edit --}}
<script>
    function previewImage(input, previewId) {
        const previewContainer = document.getElementById(previewId);
        const previewImg = previewContainer ? previewContainer.querySelector('img') : null;
        if (!previewContainer || !previewImg) return;
        const existingImageEl = document.getElementById('existing_thumbnail'); // ID spesifik untuk gambar lama

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewContainer.classList.remove('hidden');
                if(existingImageEl) existingImageEl.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            previewImg.src = '';
            previewContainer.classList.add('hidden');
            if(existingImageEl) existingImageEl.style.display = '';
        }
    }

    // Listener ke checkbox hapus
    const removeCheckbox = document.getElementById('remove_thumbnail');
    if (removeCheckbox) {
        removeCheckbox.addEventListener('change', function() {
            const existingImageEl = document.getElementById('existing_thumbnail');
            const fileInput = document.getElementById('thumbnail');
            const previewContainer = document.getElementById('thumbnail_preview');

            if (existingImageEl) {
                existingImageEl.style.display = this.checked ? 'none' : '';
            }
             if(this.checked) {
                 if(fileInput) fileInput.value = '';
                 if(previewContainer) {
                     previewContainer.classList.add('hidden');
                     const previewImg = previewContainer.querySelector('img');
                     if(previewImg) previewImg.src = '';
                 }
             }
        });
    }

    // ====== EXAM FILTER & SELECTION SCRIPT ======
    document.addEventListener('DOMContentLoaded', function() {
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
    });
</script>
@endpush