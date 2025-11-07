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
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-lg" role="alert">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
    </div>
    @endif

    @if (session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-lg" role="alert">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
    </div>
    @endif

    <!-- Filter Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('admin.questions.index') }}" class="space-y-4">
            <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-48">
                    <label for="filter-subject" class="block text-sm font-medium text-gray-700 mb-2">Filter Mata Pelajaran</label>
                    <select name="subject" id="filter-subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="this.form.submit()">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }} ({{ $subject->abbreviation }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-48">
                    <label for="filter-tag" class="block text-sm font-medium text-gray-700 mb-2">Filter Tag</label>
                    <input type="text" name="tag" id="filter-tag" value="{{ request('tag') }}" placeholder="Ketik tag soal..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex-1 min-w-32">
                    <label for="per-page" class="block text-sm font-medium text-gray-700 mb-2">Tampilkan</label>
                    <select name="per_page" id="per-page" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="this.form.submit()">
                        <option value="10" {{ request('per_page', 15) == 10 ? 'selected' : '' }}>10 baris</option>
                        <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15 baris</option>
                        <option value="20" {{ request('per_page', 15) == 20 ? 'selected' : '' }}>20 baris</option>
                        <option value="30" {{ request('per_page', 15) == 30 ? 'selected' : '' }}>30 baris</option>
                        <option value="50" {{ request('per_page', 15) == 50 ? 'selected' : '' }}>50 baris</option>
                        <option value="100" {{ request('per_page', 15) == 100 ? 'selected' : '' }}>100 baris</option>
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span>Filter</span>
                    </button>
                    <a href="{{ route('admin.questions.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        <span>Reset</span>
                    </a>
                </div>
            </div>
            
            <!-- Filter Info -->
            @if(request()->hasAny(['subject', 'tag']))
            <div class="flex items-center space-x-2 text-sm">
                <span class="text-gray-600">Filter aktif:</span>
                @if(request('subject'))
                    @php
                        $selectedSubject = $subjects->find(request('subject'));
                    @endphp
                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full flex items-center space-x-1">
                        <span>{{ $selectedSubject->name ?? 'N/A' }}</span>
                        <a href="{{ route('admin.questions.index', array_filter(['tag' => request('tag'), 'per_page' => request('per_page')])) }}" class="ml-1 hover:text-blue-900">×</a>
                    </span>
                @endif
                @if(request('tag'))
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full flex items-center space-x-1">
                        <span>Tag: {{ request('tag') }}</span>
                        <a href="{{ route('admin.questions.index', array_filter(['subject' => request('subject'), 'per_page' => request('per_page')])) }}" class="ml-1 hover:text-green-900">×</a>
                    </span>
                @endif
            </div>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Table Info & Bulk Actions -->
        <div class="px-6 py-3 bg-gray-50 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-600">
                    Menampilkan <span class="font-semibold">{{ $questions->firstItem() ?? 0 }}</span> 
                    sampai <span class="font-semibold">{{ $questions->lastItem() ?? 0 }}</span> 
                    dari <span class="font-semibold">{{ $questions->total() }}</span> soal
                    @if(request()->hasAny(['subject', 'tag']))
                    <span class="text-blue-600 font-medium ml-2">(Hasil filter)</span>
                    @endif
                </div>
                
                <!-- Bulk Actions -->
                <div x-show="selectedQuestions.length > 0" x-cloak class="flex items-center space-x-3">
                    <span class="text-sm font-medium text-gray-700">
                        <span x-text="selectedQuestions.length"></span> soal dipilih
                    </span>
                    <button @click="openBulkDeleteModal()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        <span>Hapus Terpilih</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left">
                            <input type="checkbox" @change="toggleAll($event)" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pertanyaan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tag</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($questions as $index => $question)
                    <tr class="hover:bg-gray-50 transition-colors" :class="{ 'bg-blue-50': selectedQuestions.includes({{ $question->id }}) }">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" value="{{ $question->id }}" @change="toggleQuestion({{ $question->id }})" :checked="selectedQuestions.includes({{ $question->id }})" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $questions->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 line-clamp-2 max-w-xs" title="{{ strip_tags($question->content) }}">
                                {!! Str::limit(strip_tags($question->content), 60) !!}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $question->subject->name ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($question->tag)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ $question->tag }}</span>
                            @else
                            <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.questions.show', $question->id) }}" class="bg-green-100 text-green-600 p-2 rounded-lg hover:bg-green-200 transition-colors" title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                                <a href="{{ route('admin.questions.edit', $question->id) }}" class="bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-200 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                <button @click="openDeleteModal({{ $question->id }}, 'Soal #{{ $question->id }}')" class="bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-200 transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="text-gray-500 font-medium">Tidak ada soal</p>
                                <p class="text-gray-400 text-sm mt-1">Mulai dengan menambah soal baru atau import dari Excel</p>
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
