@extends('layouts.admin')
@section('title', 'Semua Paket Belajar')

@push('styles')
<style>
    .modal.hidden { opacity: 0; pointer-events: none; }
    .modal { transition: opacity 0.3s ease-out; }
    .modal-content.scale-95 { transform: scale(0.95); }
    .modal-content { transition: transform 0.2s ease-out; }
    
    /* Gradient backgrounds */
    .gradient-blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .gradient-green { background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); }
    .gradient-orange { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    .gradient-purple { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
    
    /* Hover effects */
    .card-hover { transition: all 0.3s ease; }
    .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
    
    /* Status badges with glow */
    .status-published { background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3); }
    .status-draft { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3); }
    
    /* Category badges */
    .cat-badge { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    .cat-badge-cpns { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); color: #1e40af; }
    .cat-badge-pppk { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #065f46; }
    .cat-badge-default { background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); color: #4b5563; }
    
    /* Action buttons */
    .action-btn { transition: all 0.2s ease; }
    .action-btn:hover { transform: scale(1.1); }
    
    /* Image hover effect */
    .img-hover { transition: all 0.3s ease; overflow: hidden; }
    .img-hover img { transition: all 0.3s ease; }
    .img-hover:hover img { transform: scale(1.1); }
    
    /* Table row hover */
    .table-row-hover { transition: all 0.2s ease; }
    .table-row-hover:hover { background: linear-gradient(90deg, #f9fafb 0%, #ffffff 100%); }
    
    /* Price styling */
    .price-tag { background: linear-gradient(135deg, #10b981 0%, #059669 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    
    /* Stats card animation */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    .stat-icon { animation: float 3s ease-in-out infinite; }
    
    /* Modern scrollbar */
    .custom-scrollbar::-webkit-scrollbar { width: 8px; height: 8px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Header Section with Modern Design --}}
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-2 tracking-tight">
                    📦 Paket Belajar
                </h1>
                <p class="text-gray-600 text-sm md:text-base flex items-center">
                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    Kelola semua paket soal dan template ujian
                </p>
            </div>
            <a href="{{ route('admin.packages.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>Tambah Paket Baru</span>
            </a>
        </div>
    </div>

    {{-- Modern Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Total Packages --}}
        <div class="card-hover bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative">
            <div class="absolute top-0 right-0 w-32 h-32 gradient-blue opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 gradient-blue rounded-2xl flex items-center justify-center shadow-lg stat-icon">
                        <span class="text-3xl">📦</span>
                    </div>
                    <svg class="w-6 h-6 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Paket</p>
                <p id="total-packages" class="text-3xl font-bold text-gray-900">0</p>
            </div>
        </div>

        {{-- Published Packages --}}
        <div class="card-hover bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative">
            <div class="absolute top-0 right-0 w-32 h-32 gradient-green opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 gradient-green rounded-2xl flex items-center justify-center shadow-lg stat-icon" style="animation-delay: 0.5s;">
                        <span class="text-3xl">✅</span>
                    </div>
                    <svg class="w-6 h-6 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Paket Published</p>
                <p id="published-packages" class="text-3xl font-bold text-green-600">0</p>
            </div>
        </div>

        {{-- Draft Packages --}}
        <div class="card-hover bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative">
            <div class="absolute top-0 right-0 w-32 h-32 gradient-orange opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 gradient-orange rounded-2xl flex items-center justify-center shadow-lg stat-icon" style="animation-delay: 1s;">
                        <span class="text-3xl">⏳</span>
                    </div>
                    <svg class="w-6 h-6 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Paket Draft</p>
                <p id="draft-packages" class="text-3xl font-bold text-orange-600">0</p>
            </div>
        </div>

        {{-- Categories --}}
        <div class="card-hover bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative">
            <div class="absolute top-0 right-0 w-32 h-32 gradient-purple opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 gradient-purple rounded-2xl flex items-center justify-center shadow-lg stat-icon" style="animation-delay: 1.5s;">
                        <span class="text-3xl">🎯</span>
                    </div>
                    <svg class="w-6 h-6 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Kategori</p>
                <p id="total-categories" class="text-3xl font-bold text-purple-600">0</p>
            </div>
        </div>
    </div>

    {{-- Alert Notifications --}}
    @if (session('success'))
        <div class="mb-6 bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-500 p-4 rounded-lg shadow-sm animate-pulse" role="alert">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif
    
    @if (session('error'))
        <div class="mb-6 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 p-4 rounded-lg shadow-sm animate-pulse" role="alert">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p class="text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- Modern Table Card --}}
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        
        {{-- Table Header --}}
        <div class="bg-gradient-to-r from-gray-50 to-white border-b border-gray-200 px-6 py-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                    </svg>
                    Daftar Paket
                </h2>
                <span class="text-sm text-gray-500 font-medium">Total: <span id="table-count" class="text-blue-600 font-bold">{{ $packages->total() }}</span></span>
            </div>
        </div>

        {{-- Responsive Table --}}
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full min-w-[1024px]">
                <thead>
                    <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Thumbnail</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Judul Paket</th>
                        
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Template Ujian</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Masa Berlaku</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="package-table-body">
                    @forelse ($packages as $pkg)
                        <tr class="table-row-hover package-row" data-status="{{ $pkg->status }}">
                            <td class="px-6 py-5 whitespace-nowrap">
                                <span class="text-sm font-bold text-gray-700 bg-gray-100 px-3 py-1 rounded-full">
                                    {{ ($packages->currentPage() - 1) * $packages->perPage() + $loop->iteration }}
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <div class="img-hover rounded-xl overflow-hidden shadow-md border-2 border-gray-200 w-20 h-14">
                                    <img src="{{ $pkg->thumbnail ? asset('storage/' . $pkg->thumbnail) : 'https://placehold.co/80x56/EFEFEF/AAAAAA?text=No+Image' }}" 
                                        alt="{{ $pkg->title }}" 
                                        class="w-full h-full object-cover">
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex items-start">
                                    <div>
                                        <p class="text-sm font-bold text-gray-900 mb-1">{{ $pkg->title }}</p>
                                        <p class="text-xs text-gray-500 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                            </svg>
                                            ID: #{{ $pkg->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- 🔹 Lebar kolom ujian diseragamkan -->
                            <td class="px-6 py-5 w-1/5">
                                <div class="max-w-sm">
                                    <ul class="list-disc list-inside text-xs text-gray-700 space-y-1">
                                        {{-- Loop data dari relasi 'exams' (jamak) --}}
                                        @forelse($pkg->exams as $exam)
                                            <li class="truncate" title="{{ $exam->title }}">
                                                {{ $exam->title }}
                                            </li>
                                        @empty
                                            <li>-</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </td>

                            <td class="px-6 py-5 whitespace-nowrap text-center">
                                @if($pkg->validity_days)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 shadow-sm">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $pkg->validity_days }} hari
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700 shadow-sm">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                        Selamanya
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="text-lg font-bold price-tag">
                                        Rp{{ number_format($pkg->sale_price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </td>

                            <!-- 🔹 Status dengan warna teks lebih gelap -->
                            <td class="px-6 py-5 whitespace-nowrap text-center">
                                @if(in_array(strtolower($pkg->status), ['published', 'aktif']))
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-800 shadow-sm">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Published
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 shadow-sm">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('admin.packages.edit', $pkg->id) }}" 
                                    class="action-btn group bg-gradient-to-br from-blue-500 to-blue-600 text-white p-2.5 rounded-xl hover:from-blue-600 hover:to-blue-700 shadow-md hover:shadow-lg" 
                                    title="Edit Paket">
                                        <svg class="w-4 h-4 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    <button onclick="openDeletePackageModal({{ $pkg->id }}, '{{ addslashes($pkg->title) }}')" 
                                            class="action-btn group bg-gradient-to-br from-red-500 to-red-600 text-white p-2.5 rounded-xl hover:from-red-600 hover:to-red-700 shadow-md hover:shadow-lg" 
                                            title="Hapus Paket">
                                        <svg class="w-4 h-4 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="package-empty-row">
                            <td colspan="9" class="text-center py-16">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-24 h-24 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                    <p class="text-gray-500 text-lg font-semibold mb-2">Tidak Ada Paket</p>
                                    <p class="text-gray-400 text-sm">Belum ada paket belajar yang dibuat</p>
                                    <a href="{{ route('admin.packages.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        Buat Paket Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

        </div>
        
        {{-- Modern Pagination --}}
        <div class="bg-gradient-to-r from-gray-50 to-white border-t border-gray-200 px-6 py-4">
            {{ $packages->links() }}
        </div>
    </div>
</div>

{{-- Modern Delete Modal --}}
<div id="delete-package-modal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4">
    <div id="delete-package-modal-content" class="relative bg-white rounded-3xl shadow-2xl max-w-md w-full mx-4 scale-95 opacity-0 transition-all duration-300 overflow-hidden">
        
        {{-- Gradient Header --}}
        <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-red-500 via-pink-500 to-red-500"></div>
        
        <div class="p-8">
            {{-- Icon --}}
            <div class="flex items-center justify-center w-16 h-16 mx-auto bg-gradient-to-br from-red-100 to-red-200 rounded-2xl mb-5 shadow-lg">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            
            {{-- Content --}}
            <h3 class="text-2xl font-bold text-gray-900 text-center mb-3">Hapus Paket?</h3>
            <p class="text-sm text-gray-600 text-center mb-2">
                Anda akan menghapus paket:
            </p>
            <p class="text-center mb-6">
                <span id="delete-package-name" class="font-bold text-gray-900 bg-gray-100 px-4 py-2 rounded-lg inline-block"></span>
            </p>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-red-500 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-xs text-red-800 font-medium">Tindakan ini tidak dapat dibatalkan. Semua data terkait akan dihapus permanen.</p>
                </div>
            </div>
            
            {{-- Actions --}}
            <form id="delete-package-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="button" onclick="closeDeletePackageModal()" class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-300 transition-all duration-200 font-semibold shadow-md hover:shadow-lg transform hover:scale-105">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-gradient-to-r from-red-600 to-red-700 text-white px-6 py-3 rounded-xl hover:from-red-700 hover:to-red-800 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Hapus Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Data untuk statistik
    const allPackages = @json($allPackagesForJs ?? []);
    const categoriesMap = @json($categories ?? []);
    
    // Update statistik dengan animasi
    function updateStats() {
        const stats = {
            total: allPackages.length,
            published: allPackages.filter(p => {
                const status = (p.status || '').toLowerCase();
                return status === 'published' || status === 'aktif';
            }).length,
            draft: allPackages.filter(p => (p.status || '').toLowerCase() === 'draft').length,
            categories: Object.keys(categoriesMap).length
        };

        animateValue('total-packages', 0, stats.total, 1000);
        animateValue('published-packages', 0, stats.published, 1200);
        animateValue('draft-packages', 0, stats.draft, 1400);
        animateValue('total-categories', 0, stats.categories, 1600);
    }

    // Animasi angka
    function animateValue(id, start, end, duration) {
        const element = document.getElementById(id);
        if (!element) return;
        
        const range = end - start;
        const increment = range / (duration / 16);
        let current = start;
        
        const timer = setInterval(() => {
            current += increment;
            if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
                current = end;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current);
        }, 16);
    }

    // Modal functions dengan animasi smooth
    function openDeletePackageModal(id, name) {
        const deleteModal = document.getElementById('delete-package-modal');
        const deleteForm = document.getElementById('delete-package-form');
        const deletePackageName = document.getElementById('delete-package-name');
        const content = document.getElementById('delete-package-modal-content');
        
        if (deletePackageName) deletePackageName.textContent = name;
        if (deleteForm) deleteForm.action = `/admin/packages/${id}`;
        
        if (deleteModal && content) {
            deleteModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            setTimeout(() => {
                deleteModal.style.opacity = '1';
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }
    }

    function closeDeletePackageModal() {
        const deleteModal = document.getElementById('delete-package-modal');
        const content = document.getElementById('delete-package-modal-content');
        
        if (deleteModal && content) {
            deleteModal.style.opacity = '0';
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                deleteModal.classList.add('hidden');
                document.body.style.overflow = '';
            }, 300);
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateStats();
        
        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    });

    // Close modal on outside click
    window.addEventListener('click', function(event) {
        const deleteModalEl = document.getElementById('delete-package-modal');
        if (event.target === deleteModalEl) {
            closeDeletePackageModal();
        }
    });

    // Close modal on ESC key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeDeletePackageModal();
        }
    });
</script>
@endpush