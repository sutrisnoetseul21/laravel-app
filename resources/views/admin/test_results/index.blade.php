@extends('layouts.admin')
@section('title', 'Hasil Tes & Peringkat')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Header Section with Modern Design --}}
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-2 tracking-tight">
                    📊 Hasil Tes & Peringkat
                </h1>
                <p class="text-gray-600 text-sm md:text-base flex items-center">
                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    Cari hasil tes serentak menggunakan Kode Unik Arsip
                </p>
            </div>
        </div>
    </div>

    {{-- Quick Info Cards - Kode Unik yang Tersedia --}}
    @php
        $recentScheduledExams = \App\Models\ScheduledExam::with('exam')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
    @endphp
    
    @if($recentScheduledExams->count() > 0)
    <div class="mb-6">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-bold text-gray-900 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                </svg>
                Quick Access - Kode Ujian Terbaru
            </h3>
            <a href="{{ route('admin.scheduled-exams.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium flex items-center">
                Lihat Semua
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($recentScheduledExams as $exam)
            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-xl p-4 border border-indigo-100 hover:shadow-lg transition-all duration-200 cursor-pointer"
                 onclick="document.getElementById('search_code').value='{{ $exam->unique_code }}'; document.getElementById('search_code').focus();">
                <div class="flex items-start justify-between mb-3">
                    <h4 class="font-bold text-gray-900 text-sm truncate flex-1" title="{{ $exam->title }}">
                        {{ Str::limit($exam->title, 40) }}
                    </h4>
                    <span class="ml-2 px-2 py-1 bg-white rounded-full text-xs font-semibold text-indigo-700 shadow-sm">
                        {{ $exam->token }}
                    </span>
                </div>
                <p class="text-xs text-gray-600 mb-3 truncate" title="{{ $exam->exam->title ?? 'N/A' }}">
                    📝 {{ Str::limit($exam->exam->title ?? 'N/A', 35) }}
                </p>
                <div class="flex items-center justify-between">
                    <code class="text-xs font-mono bg-white px-2 py-1 rounded text-indigo-700 shadow-sm">
                        {{ $exam->unique_code }}
                    </code>
                    <button class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">
                        Pilih →
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Modern Search Form --}}
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 mb-6">
        <form action="{{ route('admin.test-results.index') }}" method="GET">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-grow">
                    <label for="search_code" class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                        </svg>
                        Masukkan Kode Unik Ujian
                    </label>
                    <input type="text" 
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" 
                           id="search_code" 
                           name="search_code" 
                           value="{{ $searchCode ?? '' }}" 
                           placeholder="Contoh: TES-SKD-BATCH-1-2025" 
                           required>
                </div>
                <div class="flex-shrink-0 pt-0 sm:pt-8">
                    <button class="w-full sm:w-auto bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 text-sm font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center" type="submit">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Cari Hasil
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Notifikasi Error --}}
    @if (session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-lg shadow-sm">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- Notifikasi Success --}}
    @if (session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-lg shadow-sm">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- TAMPILKAN HASIL JIKA DITEMUKAN --}}
    @if($scheduledExam)
        
        {{-- Exam Info Header Card --}}
        <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl shadow-xl p-6 mb-6 text-white">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="mb-4 md:mb-0">
                    <div class="flex items-center mb-2">
                        <span class="text-3xl mr-3">📝</span>
                        <h2 class="text-2xl font-bold">{{ $scheduledExam->title }}</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-200" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                            </svg>
                            <div>
                                <p class="text-xs text-indigo-200">Template Ujian</p>
                                <p class="font-semibold">{{ Str::limit($scheduledExam->exam->title ?? 'N/A', 30) }}</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-200" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="text-xs text-indigo-200">Kode Unik</p>
                                <p class="font-mono font-bold">{{ $scheduledExam->unique_code }}</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-200" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"/>
                                <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"/>
                            </svg>
                            <div>
                                <p class="text-xs text-indigo-200">Token Peserta</p>
                                <p class="font-mono font-bold text-lg">🎫 {{ $scheduledExam->token }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('admin.test-results.export.excel', ['search_code' => $scheduledExam->unique_code]) }}" 
                       class="bg-white text-green-600 px-4 py-2 rounded-xl hover:bg-green-50 transition-all duration-200 flex items-center justify-center space-x-2 text-sm font-semibold shadow-lg">
                       <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                       <span>Excel</span>
                    </a>
                    <a href="{{ route('admin.test-results.export.pdf', ['search_code' => $scheduledExam->unique_code]) }}"
                       class="bg-white text-red-600 px-4 py-2 rounded-xl hover:bg-red-50 transition-all duration-200 flex items-center justify-center space-x-2 text-sm font-semibold shadow-lg">
                       <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                       <span>PDF</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Modern Table Card --}}
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            
            {{-- Live Monitoring Header --}}
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-b border-green-200 px-6 py-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div class="flex items-center gap-2 text-sm">
                        <div class="relative">
                            <span class="flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                            </span>
                        </div>
                        <span class="font-bold text-green-800">Live Monitoring Aktif</span>
                        <span class="text-green-600">• Auto-refresh setiap 10 detik</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <button id="toggleAutoRefresh" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-all shadow-md hover:shadow-lg">
                            ⏸ Pause
                        </button>
                        <button id="manualRefresh" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-all shadow-md hover:shadow-lg">
                            🔄 Refresh
                        </button>
                        <span id="lastUpdate" class="text-xs text-green-700 font-medium"></span>
                    </div>
                </div>
            </div>

            {{-- Table Header --}}
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Daftar Peringkat & Hasil
                    </h3>
                    <span class="text-sm text-indigo-100 font-medium">Total Peserta: <span class="text-white font-bold">{{ count($results) }}</span></span>
                </div>
            </div>
            
            {{-- Responsive Table --}}
            <div class="overflow-x-auto" id="resultsTable">
                <table class="w-full min-w-[1200px]">
                    <thead>
                        <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Peringkat</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Nama Peserta</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Nilai</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Aktivitas Terakhir</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Waktu Mulai</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Waktu Selesai</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($results as $index => $result)
                            <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-white transition-all duration-200" data-user-id="{{ $result->user_id }}">
                                <td class="px-6 py-5">
                                    @if($index < 3)
                                        <div class="flex items-center">
                                            <span class="text-2xl mr-2">
                                                @if($index == 0) 🥇
                                                @elseif($index == 1) 🥈
                                                @else 🥉
                                                @endif
                                            </span>
                                            <span class="font-bold text-gray-900">#{{ $index + 1 }}</span>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full font-bold text-gray-700 text-sm">
                                            {{ $index + 1 }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm shadow-lg">
                                            {{ strtoupper(substr($result->user->name ?? 'U', 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">{{ $result->user->name ?? 'User Dihapus' }}</p>
                                            <p class="text-xs text-gray-500">{{ $result->user->email ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <span class="score-value text-2xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">
                                            {{ number_format($result->score, 0) }}
                                        </span>
                                        @if($result->status == 'ongoing')
                                            <span class="mt-1 px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full animate-pulse">
                                                ● LIVE
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    @if($result->status == 'completed')
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-800 shadow-sm">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 shadow-sm">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                            </svg>
                                            Mengerjakan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center text-sm text-gray-700">
                                        <svg class="w-4 h-4 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $result->last_activity_at ? \Carbon\Carbon::parse($result->last_activity_at)->diffForHumans() : '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-700">
                                    {{ $result->started_at ? \Carbon\Carbon::parse($result->started_at)->isoFormat('DD MMM, HH:mm') : '-' }}
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-700">
                                    {{ $result->finished_at ? \Carbon\Carbon::parse($result->finished_at)->isoFormat('DD MMM, HH:mm') : 'Belum Selesai' }}
                                </td>
                                <td class="px-6 py-5 text-center">
                                    @if($result->status == 'ongoing')
                                        <form action="{{ route('admin.test-results.force-finish', $result->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menyelesaikan ujian peserta {{ $result->user->name ?? 'ini' }}?');">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-4 py-2 rounded-lg hover:from-orange-600 hover:to-red-600 transition-all duration-200 text-xs font-bold shadow-md hover:shadow-lg flex items-center space-x-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <span>Paksa Selesai</span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400 font-medium">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-16">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-24 h-24 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p class="text-gray-500 text-lg font-semibold mb-2">Belum Ada Peserta</p>
                                        <p class="text-gray-400 text-sm">Belum ada peserta yang mengikuti ujian ini</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
    
</div>
@endsection

@push('scripts')
<script>
    let autoRefreshEnabled = true;
    let refreshInterval = null;
    const searchCode = '{{ $searchCode ?? '' }}';
    
    // Update timestamp
    function updateTimestamp() {
        const now = new Date();
        const timestampEl = document.getElementById('lastUpdate');
        if (timestampEl) {
            timestampEl.textContent = '⏰ ' + now.toLocaleTimeString('id-ID');
        }
    }
    
    // Fetch dan update data tanpa reload halaman
    async function fetchLiveData() {
        if (!searchCode) return;
        
        try {
            const url = `{{ route('admin.test-results.index') }}?search_code=${encodeURIComponent(searchCode)}&ajax=1`;
            
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });
            
            if (!response.ok) throw new Error('Network response was not ok');
            
            const data = await response.json();
            updateTable(data.results);
            updateTimestamp();
            
        } catch (error) {
            console.error('Error fetching live data:', error);
        }
    }
    
    // Update tabel dengan data baru
    function updateTable(results) {
        const tbody = document.querySelector('#resultsTable tbody');
        if (!tbody) return;
        
        if (!results || results.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-16">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-24 h-24 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-gray-500 text-lg font-semibold mb-2">Belum Ada Peserta</p>
                            <p class="text-gray-400 text-sm">Belum ada peserta yang mengikuti ujian ini</p>
                        </div>
                    </td>
                </tr>`;
            return;
        }
        
        let html = '';
        results.forEach((result, index) => {
            const oldRow = tbody.querySelector(`tr[data-user-id="${result.user_id}"]`);
            let oldScore = 0;
            let scoreChanged = false;
            
            if (oldRow) {
                const scoreEl = oldRow.querySelector('.score-value');
                if (scoreEl) {
                    oldScore = parseFloat(scoreEl.textContent.replace(/[.,]/g, ''));
                }
            }
            
            const newScore = parseFloat(result.score);
            scoreChanged = oldScore !== newScore && oldScore !== 0;
            
            // Medal untuk top 3
            let rankHtml = '';
            if (index < 3) {
                const medals = ['🥇', '🥈', '🥉'];
                rankHtml = `
                    <div class="flex items-center">
                        <span class="text-2xl mr-2">${medals[index]}</span>
                        <span class="font-bold text-gray-900">#${index + 1}</span>
                    </div>`;
            } else {
                rankHtml = `<span class="inline-flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full font-bold text-gray-700 text-sm">${index + 1}</span>`;
            }
            
            html += `
                <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-white transition-all duration-200 ${scoreChanged ? 'bg-green-100' : ''}" data-user-id="${result.user_id}">
                    <td class="px-6 py-5">${rankHtml}</td>
                    <td class="px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm shadow-lg">
                                ${result.user_initials}
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">${result.user_name}</p>
                                <p class="text-xs text-gray-500">${result.user_email || '-'}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5 text-center">
                        <div class="inline-flex flex-col items-center">
                            <span class="score-value text-2xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent ${scoreChanged ? 'animate-pulse' : ''}">
                                ${result.score_formatted}
                            </span>
                            ${result.status === 'ongoing' ? '<span class="mt-1 px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full animate-pulse">● LIVE</span>' : ''}
                        </div>
                    </td>
                    <td class="px-6 py-5 text-center">
                        ${result.status === 'completed' 
                            ? '<span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-800 shadow-sm"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Selesai</span>'
                            : '<span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 shadow-sm"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>Mengerjakan</span>'}
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex items-center text-sm text-gray-700">
                            <svg class="w-4 h-4 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            ${result.last_activity_human || '-'}
                        </div>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-700">${result.started_at_formatted || '-'}</td>
                    <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-700">${result.finished_at_formatted || 'Belum Selesai'}</td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
        
        // Highlight yang berubah
        if (tbody.querySelectorAll('tr.bg-green-100').length > 0) {
            setTimeout(() => {
                tbody.querySelectorAll('tr.bg-green-100').forEach(row => {
                    row.classList.remove('bg-green-100');
                });
            }, 3000);
        }
    }
    
    // Start auto-refresh
    function startAutoRefresh() {
        if (refreshInterval) clearInterval(refreshInterval);
        refreshInterval = setInterval(fetchLiveData, 10000); // 10 detik
    }
    
    // Stop auto-refresh
    function stopAutoRefresh() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
            refreshInterval = null;
        }
    }
    
    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle auto-refresh button
        const toggleBtn = document.getElementById('toggleAutoRefresh');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                autoRefreshEnabled = !autoRefreshEnabled;
                
                if (autoRefreshEnabled) {
                    this.innerHTML = '⏸ Pause';
                    this.classList.remove('bg-gray-600', 'hover:bg-gray-700');
                    this.classList.add('bg-green-600', 'hover:bg-green-700');
                    startAutoRefresh();
                } else {
                    this.innerHTML = '▶ Resume';
                    this.classList.remove('bg-green-600', 'hover:bg-green-700');
                    this.classList.add('bg-gray-600', 'hover:bg-gray-700');
                    stopAutoRefresh();
                }
            });
        }
        
        // Manual refresh button
        const manualBtn = document.getElementById('manualRefresh');
        if (manualBtn) {
            manualBtn.addEventListener('click', function() {
                this.innerHTML = '⏳ Loading...';
                this.disabled = true;
                
                fetchLiveData().finally(() => {
                    setTimeout(() => {
                        this.innerHTML = '🔄 Refresh';
                        this.disabled = false;
                    }, 1000);
                });
            });
        }
        
        // Initialize
        if (searchCode) {
            updateTimestamp();
            startAutoRefresh();
        }
    });
</script>
@endpush