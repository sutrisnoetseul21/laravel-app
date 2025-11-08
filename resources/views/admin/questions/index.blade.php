@extends('layouts.admin')

@section('title', 'Daftar Soal')

@section('content')
<div class="max-w-7xl mx-auto" x-data="questionManager()">
    <!-- Header Section -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Daftar Soal</h1>
            <p class="text-gray-600">Kelola bank soal berdasarkan kategori dan mata pelajaran</p>
        </div>
        <div class="flex space-x-3">
            <button @click="openModal('pdf')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                <span>Cetak PDF</span>
            </button>
            <button @click="openModal('excel')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                </svg>
                <span>Import Excel</span>
            </button>
            <a href="{{ route('admin.questions.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Tambah Soal Manual</span>
            </a>
        </div>
    </div>

    <!-- Notifications -->
    @if (session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-4 rounded-lg shadow-sm" role="alert">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    @if (session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-4 rounded-lg shadow-sm" role="alert">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <p class="font-medium">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    <!-- Filter Section -->
    <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-lg border border-gray-200 p-6 mb-6">
        <div class="flex items-center mb-4">
            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg p-2 mr-3">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800">Filter & Pencarian</h3>
        </div>
        <form method="GET" action="{{ route('admin.questions.index') }}" class="space-y-4">
            <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-48">
                    <label for="filter-subject" class="block text-sm font-semibold text-gray-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        Mata Pelajaran
                    </label>
                    <select name="subject" id="filter-subject" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" onchange="this.form.submit()">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }} ({{ $subject->abbreviation }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-48">
                    <label for="filter-tag" class="block text-sm font-semibold text-gray-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        Tag
                    </label>
                    <input type="text" name="tag" id="filter-tag" value="{{ request('tag') }}" placeholder="Ketik tag soal..." class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                </div>
                <div class="flex-1 min-w-32">
                    <label for="per-page" class="block text-sm font-semibold text-gray-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                        Tampilkan
                    </label>
                    <select name="per_page" id="per-page" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" onchange="this.form.submit()">
                        <option value="10" {{ request('per_page', 15) == 10 ? 'selected' : '' }}>10 baris</option>
                        <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15 baris</option>
                        <option value="20" {{ request('per_page', 15) == 20 ? 'selected' : '' }}>20 baris</option>
                        <option value="30" {{ request('per_page', 15) == 30 ? 'selected' : '' }}>30 baris</option>
                        <option value="50" {{ request('per_page', 15) == 50 ? 'selected' : '' }}>50 baris</option>
                        <option value="100" {{ request('per_page', 15) == 100 ? 'selected' : '' }}>100 baris</option>
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-5 py-2.5 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all transform hover:scale-105 shadow-md flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span>Filter</span>
                    </button>
                    <a href="{{ route('admin.questions.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-5 py-2.5 rounded-lg hover:from-gray-600 hover:to-gray-700 transition-all transform hover:scale-105 shadow-md flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        <span>Reset</span>
                    </a>
                </div>
            </div>
            
            <!-- Filter Info -->
            @if(request()->hasAny(['subject', 'tag']))
            <div class="flex items-center space-x-2 text-sm bg-gradient-to-r from-blue-50 to-indigo-50 px-4 py-3 rounded-lg border border-blue-200">
                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-gray-700 font-semibold">Filter aktif:</span>
                @if(request('subject'))
                    @php
                        $selectedSubject = $subjects->find(request('subject'));
                    @endphp
                    <span class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-3 py-1 rounded-full flex items-center space-x-2 shadow-sm">
                        <span class="font-medium">{{ $selectedSubject->name ?? 'N/A' }}</span>
                        <a href="{{ route('admin.questions.index', array_filter(['tag' => request('tag'), 'per_page' => request('per_page')])) }}" class="ml-1 hover:text-blue-200 font-bold text-lg leading-none">×</a>
                    </span>
                @endif
                @if(request('tag'))
                    <span class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-3 py-1 rounded-full flex items-center space-x-2 shadow-sm">
                        <span class="font-medium">Tag: {{ request('tag') }}</span>
                        <a href="{{ route('admin.questions.index', array_filter(['subject' => request('subject'), 'per_page' => request('per_page')])) }}" class="ml-1 hover:text-green-200 font-bold text-lg leading-none">×</a>
                    </span>
                @endif
            </div>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <!-- Table Info & Bulk Actions -->
        <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100 border-b-2 border-gray-200">
            <div class="flex justify-between items-center">
                <div class="text-sm">
                    <span class="text-gray-600">Menampilkan </span>
                    <span class="font-bold text-indigo-600">{{ $questions->firstItem() ?? 0 }}</span> 
                    <span class="text-gray-600"> sampai </span>
                    <span class="font-bold text-indigo-600">{{ $questions->lastItem() ?? 0 }}</span> 
                    <span class="text-gray-600"> dari </span>
                    <span class="font-bold text-indigo-600">{{ $questions->total() }}</span> 
                    <span class="text-gray-600">soal</span>
                    @if(request()->hasAny(['subject', 'tag']))
                    <span class="inline-flex items-center ml-2 px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd"></path>
                        </svg>
                        Filter Aktif
                    </span>
                    @endif
                </div>
                
                <!-- Bulk Actions -->
                <div x-show="selectedQuestions.length > 0" x-cloak class="flex items-center space-x-3">
                    <span class="inline-flex items-center px-3 py-1.5 bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-700 text-sm font-bold rounded-lg">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span x-text="selectedQuestions.length"></span> dipilih
                    </span>
                    <button @click="openBulkDeleteModal()" class="bg-gradient-to-r from-red-600 to-red-700 text-white px-4 py-2 rounded-lg hover:from-red-700 hover:to-red-800 transition-all transform hover:scale-105 shadow-md flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        <span>Hapus Terpilih</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-max">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-600">
                    <tr>
                        <th class="px-6 py-4 text-left">
                            <input type="checkbox" @change="toggleAll($event)" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4 cursor-pointer">
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                            <div class="flex items-center space-x-1">
                                <span>#</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span>Pertanyaan</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                <span>Mata Pelajaran</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Tag</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                                </svg>
                                <span>Aksi</span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse ($questions as $index => $question)
                    <tr class="hover:bg-indigo-50 transition-colors duration-150" :class="{ 'bg-blue-50': selectedQuestions.includes({{ $question->id }}) }">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" value="{{ $question->id }}" @change="toggleQuestion({{ $question->id }})" :checked="selectedQuestions.includes({{ $question->id }})" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4 cursor-pointer">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white text-sm font-bold shadow-md">
                                {{ $questions->firstItem() + $index }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center text-white font-bold shadow-md mr-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="text-sm font-medium text-gray-900 line-clamp-2 max-w-md" title="{{ strip_tags($question->content) }}">
                                        {!! Str::limit(strip_tags($question->content), 80) !!}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $subjectColors = [
                                    'TWK' => 'from-blue-500 to-blue-600',
                                    'TIU' => 'from-green-500 to-emerald-600',
                                    'TKP' => 'from-purple-500 to-purple-600',
                                    'TEKNIS' => 'from-orange-500 to-red-600',
                                    'MANAJERIAL' => 'from-pink-500 to-rose-600',
                                    'SOSIOKULTURAL' => 'from-cyan-500 to-blue-600'
                                ];
                                $abbr = $question->subject->abbreviation ?? 'DEFAULT';
                                $colorClass = $subjectColors[$abbr] ?? 'from-gray-500 to-gray-600';
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r {{ $colorClass }} text-white shadow-md">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
                                </svg>
                                {{ $question->subject->abbreviation ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($question->tag)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-teal-500 to-cyan-600 text-white shadow-md">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $question->tag }}
                            </span>
                            @else
                            <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.questions.show', $question->id) }}" class="bg-gradient-to-r from-green-500 to-emerald-600 text-white p-2 rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all transform hover:scale-110 shadow-md" title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                                <a href="{{ route('admin.questions.edit', $question->id) }}" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-2 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all transform hover:scale-110 shadow-md" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                <button @click="openDeleteModal({{ $question->id }}, 'Soal #{{ $question->id }}')" class="bg-gradient-to-r from-red-500 to-red-600 text-white p-2 rounded-lg hover:from-red-600 hover:to-red-700 transition-all transform hover:scale-110 shadow-md" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-full w-20 h-20 flex items-center justify-center mb-4">
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-500 font-semibold mb-1">Tidak ada soal ditemukan</p>
                                <p class="text-gray-400 text-sm">Mulai dengan menambah soal baru atau import dari Excel</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $questions->links() }}
    </div>

    <!-- Modal Import Excel -->
    <div x-show="modals.excel" x-cloak class="fixed inset-0 z-50 overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay with blur -->
            <div @click="closeModal('excel')" class="fixed inset-0 bg-gray-500/75 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

            <!-- Center modal vertically -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal panel -->
            <div class="relative inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full z-10">
                <div class="bg-white px-6 pt-5 pb-4">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-800">Import Soal dari Excel</h3>
                        <button @click="closeModal('excel')" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Info Box -->
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-4 rounded">
                        <div class="flex">
                            <svg class="h-5 w-5 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-blue-800 mb-2">Format Template Terbaru:</p>
                                <ul class="text-xs text-blue-700 space-y-1">
                                    <li>✅ Gunakan <strong>NAMA MATA PELAJARAN lengkap</strong></li>
                                    <li>✅ Kolom <strong>TAG</strong> untuk mengelompokkan soal</li>
                                    <li>✅ <strong>SEMUA kolom opsi (A-E) dan skor WAJIB diisi</strong></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Warning Box -->
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-4 rounded">
                        <div class="flex">
                            <svg class="h-5 w-5 text-yellow-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <div class="ml-3">
                                <p class="text-xs font-semibold text-yellow-800 mb-1">⚠️ WAJIB Download Template Baru!</p>
                                <p class="text-xs text-yellow-700">Template sudah diupdate. Pastikan semua opsi dan skor terisi lengkap.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Subject List -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-4 max-h-48 overflow-y-auto">
                        <p class="text-xs font-semibold text-gray-700 mb-3">Nama Mata Pelajaran yang Bisa Digunakan:</p>
                        <div class="space-y-2">
                            <div class="flex items-center text-xs">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded font-semibold mr-2 w-24">TIU</span>
                                <span class="text-gray-600">Tes Intelegensi Umum</span>
                            </div>
                            <div class="flex items-center text-xs">
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded font-semibold mr-2 w-24">TWK</span>
                                <span class="text-gray-600">Tes Wawasan Kebangsaan</span>
                            </div>
                            <div class="flex items-center text-xs">
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded font-semibold mr-2 w-24">TKP</span>
                                <span class="text-gray-600">Tes Karakteristik Pribadi</span>
                            </div>
                            <div class="flex items-center text-xs">
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded font-semibold mr-2 w-24">TEKNIS</span>
                                <span class="text-gray-600">Kompetensi Teknis</span>
                            </div>
                            <p class="text-xs text-gray-500 italic mt-2">💡 Sistem akan otomatis mencocokkan nama</p>
                        </div>
                    </div>

                    <!-- Form -->
                    <form action="{{ route('admin.questions.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih File Excel</label>
                            <input type="file" name="excel_file" accept=".xlsx,.xls" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Format: .xlsx, .xls</p>
                        </div>

                        <div class="mb-6">
                            <a href="{{ asset('templates/template_soal.xlsx') }}" class="inline-flex items-center text-sm text-blue-600 hover:underline font-medium" download>
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Download Template Format Excel
                            </a>
                        </div>

                        <div class="flex space-x-3">
                            <button type="button" @click="closeModal('excel')" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
                                Batal
                            </button>
                            <button type="submit" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Cetak PDF -->
    <div x-show="modals.pdf" x-cloak class="fixed inset-0 z-50 overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay with blur -->
            <div @click="closeModal('pdf')" class="fixed inset-0 bg-gray-500/75 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

            <!-- Center modal vertically -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal panel -->
            <div class="relative inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full z-10">
                <form action="{{ route('admin.questions.export-pdf') }}" method="POST" target="_blank">
                    @csrf
                    <div class="bg-white px-6 pt-5 pb-4">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-800">Cetak Soal ke PDF</h3>
                            </div>
                            <button type="button" @click="closeModal('pdf')" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Info Box -->
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-lg">
                            <div class="flex">
                                <svg class="h-5 w-5 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <div class="ml-3">
                                    <p class="text-sm font-semibold text-blue-800 mb-2">Cara Memilih Soal:</p>
                                    <ul class="text-xs text-blue-700 space-y-1">
                                        <li>✅ <strong>Centang Mata Pelajaran</strong> yang ingin dicetak</li>
                                        <li>✅ Setelah centang mapel, <strong>centang minimal 1 TAG</strong> di bawahnya</li>
                                        <li>✅ Bisa pilih <strong>semua TAG</strong> dalam 1 mata pelajaran</li>
                                        <li>✅ Bisa pilih <strong>beberapa mata pelajaran</strong> sekaligus</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Options by Subject with Tags -->
                        <div class="space-y-4 max-h-96 overflow-y-auto">
                            @php
                                // Subjects with priority order
                                $subjectsPriority = [
                                    'Tes Wawasan Kebangsaan' => 1,
                                    'Tes Intelegensia Umum' => 2,
                                    'Tes Karakteristik Pribadi' => 3,
                                    'Tes Kompetensi Teknis' => 4,
                                    'Tes Kompetensi Manajerial' => 5,
                                    'Tes Kompetensi Sosial Kultural' => 6,
                                ];
                                
                                $subjects = App\Models\Subject::all()->sortBy(function($subject) use ($subjectsPriority) {
                                    return $subjectsPriority[$subject->name] ?? 999;
                                });
                                
                                // Get tags per subject
                                $tagsBySubject = [];
                                foreach($subjects as $subject) {
                                    $tags = App\Models\Question::where('subject_id', $subject->id)
                                        ->whereNotNull('tag')
                                        ->distinct()
                                        ->pluck('tag')
                                        ->filter()
                                        ->sort()
                                        ->values();
                                    if($tags->isNotEmpty()) {
                                        $tagsBySubject[$subject->id] = $tags;
                                    }
                                }
                            @endphp

                            @foreach($subjects as $subject)
                                @if(isset($tagsBySubject[$subject->id]))
                                <div class="border-2 border-gray-200 rounded-lg p-4 hover:border-blue-300 transition-colors">
                                    <!-- Subject Header -->
                                    <label class="flex items-center cursor-pointer mb-3 pb-3 border-b-2 border-gray-100">
                                        <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" 
                                               class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500"
                                               onchange="toggleSubjectTags(this, 'tags-{{ $subject->id }}')">
                                        <span class="ml-3 text-base font-bold text-gray-800">
                                            📚 {{ $subject->name }}
                                        </span>
                                    </label>
                                    
                                    <!-- Tags for this Subject -->
                                    <div id="tags-{{ $subject->id }}" class="ml-8 space-y-2 hidden">
                                        <p class="text-xs font-semibold text-gray-600 mb-2">Pilih TAG (minimal 1):</p>
                                        @foreach($tagsBySubject[$subject->id] as $tag)
                                        <label class="flex items-center p-2 hover:bg-gray-50 rounded cursor-pointer">
                                            <input type="checkbox" name="tags[]" value="{{ $subject->id }}:{{ $tag }}" 
                                                   class="w-4 h-4 text-purple-600 rounded focus:ring-purple-500 tag-checkbox-{{ $subject->id }}">
                                            <span class="ml-2 text-sm text-gray-700">🏷️ {{ $tag }}</span>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>

                        <script>
                        function toggleSubjectTags(checkbox, tagsId) {
                            const tagsDiv = document.getElementById(tagsId);
                            const subjectId = tagsId.replace('tags-', '');
                            const tagCheckboxes = document.querySelectorAll('.tag-checkbox-' + subjectId);
                            
                            if (checkbox.checked) {
                                tagsDiv.classList.remove('hidden');
                            } else {
                                tagsDiv.classList.add('hidden');
                                // Uncheck all tags when subject unchecked
                                tagCheckboxes.forEach(cb => cb.checked = false);
                            }
                        }
                        </script>

                        <!-- Include Answer Key -->
                        <div class="mt-6 bg-gradient-to-r from-green-50 to-emerald-50 p-4 rounded-lg border-2 border-green-200">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="include_answers" value="1" class="w-5 h-5 text-green-600 rounded focus:ring-green-500" checked>
                                <span class="ml-3 text-sm font-bold text-gray-800">
                                    <svg class="w-4 h-4 inline mr-1 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Cetak dengan Kunci Jawaban & Pembahasan
                                </span>
                            </label>
                            <p class="ml-8 text-xs text-gray-600 mt-1">Centang untuk mencetak soal beserta kunci jawaban dan pembahasannya</p>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="bg-gray-50 px-6 py-4 flex items-center justify-between">
                        <button type="button" @click="closeModal('pdf')" class="px-4 py-2 bg-white border-2 border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-semibold transition-colors">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-lg font-bold shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Cetak PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Delete -->
    <div x-show="modals.delete" x-cloak class="fixed inset-0 z-50 overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay with blur -->
            <div @click="closeModal('delete')" class="fixed inset-0 bg-gray-500/75 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

            <!-- Center modal vertically -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal panel -->
            <div class="relative inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full z-10">
                <div class="bg-white px-6 pt-5 pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Hapus Soal</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    Apakah Anda yakin ingin menghapus <strong x-text="deleteData.name"></strong>? Tindakan ini tidak dapat dibatalkan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-3 sm:flex sm:flex-row-reverse">
                    <form x-bind:action="`{{ url('admin/questions') }}/${deleteData.id}`" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Hapus
                        </button>
                    </form>
                    <button @click="closeModal('delete')" type="button" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Bulk Delete -->
    <div x-show="modals.bulkDelete" x-cloak class="fixed inset-0 z-50 overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay with blur -->
            <div @click="closeModal('bulkDelete')" class="fixed inset-0 bg-gray-500/75 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

            <!-- Center modal vertically -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal panel -->
            <div class="relative inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full z-10">
                <div class="bg-white px-6 pt-5 pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Hapus Soal Terpilih</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    Apakah Anda yakin ingin menghapus <strong><span x-text="selectedQuestions.length"></span> soal yang dipilih</strong>? Tindakan ini tidak dapat dibatalkan.
                                </p>
                                <div class="mt-3 bg-red-50 border border-red-200 rounded-lg p-3">
                                    <p class="text-xs text-red-700 font-semibold">⚠️ Peringatan:</p>
                                    <p class="text-xs text-red-600 mt-1">Semua soal yang dipilih akan dihapus permanen beserta opsi jawaban dan pembahasannya.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-3 sm:flex sm:flex-row-reverse">
                    <form action="{{ route('admin.questions.bulk-delete') }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="question_ids" :value="JSON.stringify(selectedQuestions)">
                        <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Hapus Semua
                        </button>
                    </form>
                    <button @click="closeModal('bulkDelete')" type="button" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function questionManager() {
        return {
            modals: {
                excel: false,
                pdf: false,
                delete: false,
                bulkDelete: false
            },
            deleteData: {
                id: null,
                name: ''
            },
            selectedQuestions: [],

            openModal(type) {
                this.modals[type] = true;
                document.body.style.overflow = 'hidden';
            },

            closeModal(type) {
                this.modals[type] = false;
                document.body.style.overflow = '';
                
                if (type === 'delete') {
                    this.deleteData = { id: null, name: '' };
                }
            },

            openDeleteModal(id, name) {
                this.deleteData = { id, name };
                this.openModal('delete');
            },

            openBulkDeleteModal() {
                if (this.selectedQuestions.length === 0) {
                    alert('Pilih minimal 1 soal untuk dihapus');
                    return;
                }
                this.openModal('bulkDelete');
            },

            toggleQuestion(id) {
                const index = this.selectedQuestions.indexOf(id);
                if (index > -1) {
                    this.selectedQuestions.splice(index, 1);
                } else {
                    this.selectedQuestions.push(id);
                }
            },

            toggleAll(event) {
                if (event.target.checked) {
                    // Select all questions on current page
                    this.selectedQuestions = [
                        @foreach($questions as $q)
                        {{ $q->id }},
                        @endforeach
                    ];
                } else {
                    this.selectedQuestions = [];
                }
            }
        }
    }
</script>

<style>
    [x-cloak] { display: none !important; }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
