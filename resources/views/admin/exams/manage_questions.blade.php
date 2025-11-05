@extends('layouts.admin')
@section('title', 'Kelola Soal Ujian: ' . $exam->title)

@push('styles')
{{-- Style dari versi-35 --}}
<style>
    .question-card { transition: all 0.2s ease; }
    .question-card:hover { background-color: #f8fafc; }
    .checkbox-custom {
        appearance: none; width: 20px; height: 20px;
        border: 2px solid #d1d5db; border-radius: 4px;
        background-color: white; cursor: pointer; transition: all 0.2s ease;
    }
    .checkbox-custom:checked {
        background-color: #3b82f6; border-color: #3b82f6;
        background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3e%3cpath d='m13.854 3.646-7.5 7.5a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6 10.293l7.146-7.147a.5.5 0 0 1 .708.708z'/%3e%3c/svg%3e");
    }
    .checkbox-custom:hover { border-color: #3b82f6; }
    .category-header { background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); }
    .save-button { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); transition: all 0.3s ease; }
    .save-button:hover { transform: translateY(-1px); box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3); }
    .back-button:hover { background-color: #f3f4f6; }
    .selected-count { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
</style>
@endpush

@section('content')

{{-- (REVISI) Hitung total soal (tersedia + terpasang) untuk statistik --}}
@php
    $totalAvailableQuestions = $availableQuestions->count() + count($attachedQuestionIds);
    
    // (BARU) Pre-calculate counts for dropdown
    $subjectData = []; // Array untuk menyimpan data subject [id => ['count' => count, 'questions' => collection]]
    
    foreach ($subjects as $subject) {
        $attachedInSubject = $exam->questions->where('subject_id', $subject->id);
        $availableInSubject = $availableQuestions->where('subject_id', $subject->id);
        $allQuestionsForSubject = $attachedInSubject->merge($availableInSubject)->sortBy('id');
        $count = $allQuestionsForSubject->count();
        
        if ($count > 0) { // Hanya tambahkan jika subject punya soal
            $subjectData[$subject->id] = [
                'subject' => $subject,
                'count' => $count,
                'questions' => $allQuestionsForSubject
            ];
        }
    }
@endphp

<div class="max-w-6xl mx-auto">
    {{-- Header (dari versi-35) --}}
    <div class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-gray-900 mb-1">Kelola Soal: <span class="text-blue-600">{{ $exam->title }}</span></h1>
                    <a href="{{ route('admin.exams.show', $exam->id) }}" class="back-button flex items-center space-x-2 text-gray-600 hover:text-gray-800 transition-colors px-3 py-1 rounded-lg -ml-3 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        <span>Kembali ke Detail Ujian</span>
                    </a>
                </div>
                <div class="selected-count text-white px-4 py-2 rounded-lg font-semibold text-sm">
                    <span id="selected-count">0</span> soal dipilih
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="px-4 py-8">
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md" role="alert"><p>{{ session('success') }}</p></div>
        @endif

        {{-- Form Utama --}}
        <form action="{{ route('admin.exams.syncQuestions', $exam->id) }}" method="POST" id="question-form">
            @csrf
            
            {{-- Instructions --}}
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">...</svg>
                    <div>
                        <h3 class="font-medium text-blue-900 mb-1">Instruksi</h3>
                        <p class="text-blue-800 text-sm">Centang soal yang ingin dimasukkan ke dalam ujian ini. Soal yang sudah dipilih akan tercentang secara otomatis.</p>
                    </div>
                </div>
            </div>
            
            {{-- Category Selection (Dropdown Filter) --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">📂 Pilih Mata Pelajaran</h2>
                <div class="flex items-center space-x-4">
                    <label for="category-dropdown" class="text-sm font-medium text-gray-700 whitespace-nowrap">Tampilkan:</label>
                    <select id="category-dropdown" onchange="handleCategoryChange()" class="flex-1 max-w-md px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900 shadow-sm">
                        <option value="all">-- Tampilkan Semua Mata Pelajaran --</option>
                        
                        {{-- (REVISI) Loop dari $subjectData yang sudah dihitung --}}
                        @foreach ($subjectData as $id => $data)
                            <option value="subject-block-{{ $id }}">
                                {{ $data['subject']->examCategory->name ?? '' }} - {{ $data['subject']->name }} ({{ $data['count'] }} soal) {{-- <-- COUNT DITAMBAHKAN --}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Questions List (Looping berdasarkan Subject) --}}
            <div id="questions-container" class="space-y-6">
                {{-- (REVISI) Loop dari $subjectData --}}
                @forelse ($subjectData as $id => $data)
                    @php
                        $subject = $data['subject'];
                        $allQuestionsForSubject = $data['questions'];
                        $count = $data['count'];
                    @endphp

                    <div class="question-subject-block" id="subject-block-{{ $id }}">
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                            <div class="category-header px-6 py-3 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-lg font-semibold text-gray-800">{{ $subject->examCategory->name ?? '' }} - {{ $subject->name }}</h2>
                                    <span class="bg-gray-600 text-white text-xs px-3 py-1 rounded-full font-medium">{{ $count }} soal</span>
                                </div>
                            </div>
                            <div class="divide-y divide-gray-100 p-4">
                                @foreach ($allQuestionsForSubject as $question)
                                <div class="question-card px-2 py-3 flex items-center space-x-4">
                                    <input type="checkbox" class="checkbox-custom"
                                           name="questions[]"
                                           value="{{ $question->id }}"
                                           id="question-{{ $question->id }}"
                                           onchange="updateSelectedCount()"
                                           {{ in_array($question->id, $attachedQuestionIds) ? 'checked' : '' }}>
                                    <label for="question-{{ $question->id }}" class="flex-1 cursor-pointer">
                                        <div class="flex items-center space-x-3">
                                            <span class="text-gray-500 text-sm font-medium">#{{$question->id}}:</span>
                                            <span class="text-gray-800 text-sm" title="{{ strip_tags($question->content) }}">
                                                {{ Str::limit(strip_tags($question->content), 100) }}
                                            </span>
                                            @if ($question->image)
                                                 <span class="text-blue-500" title="Soal ini memiliki gambar">🖼️</span>
                                            @endif
                                        </div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <div class="max-w-md mx-auto">
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Soal Tidak Ditemukan</h3>
                            <p class="text-gray-600">Belum ada mata pelajaran atau soal yang dibuat.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Action Buttons & Summary (Sticky Footer) --}}
            <div class="sticky bottom-0 bg-white py-4 px-6 border-t border-gray-200 shadow-lg mt-8 -mx-6 -mb-6 rounded-t-lg">
                <div class="max-w-6xl mx-auto flex flex-col sm:flex-row gap-4 justify-between items-center">
                    {{-- Summary --}}
                    <div class="grid grid-cols-3 gap-3 text-center">
                         <div class="p-2 bg-blue-50 rounded-lg">
                            <div class="text-xl font-bold text-blue-600" id="total-available">{{ $totalAvailableQuestions }}</div>
                            <div class="text-xs text-blue-800">Total Soal</div>
                        </div>
                        <div class="p-2 bg-green-50 rounded-lg">
                            <div class="text-xl font-bold text-green-600" id="total-selected">0</div>
                            <div class="text-sm text-green-800">Dipilih</div>
                        </div>
                        <div class="p-2 bg-gray-50 rounded-lg">
                            <div class="text-xl font-bold text-gray-600" id="total-remaining">0</div>
                            <div class="text-sm text-gray-800">Tersisa</div>
                        </div>
                    </div>
                    {{-- Buttons --}}
                    <div class="flex gap-3 w-full sm:w-auto">
                        <button type="button" onclick="toggleSelectAll(false)" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors font-medium text-sm"> ❌ Batal Pilih </button>
                        <button type="button" onclick="toggleSelectAll(true)" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors font-medium text-sm"> ✅ Pilih Semua </button>
                    </div>
                    <button type="submit" class="save-button text-white px-6 py-3 rounded-lg font-semibold text-base shadow-lg w-full sm:w-auto">
                        💾 Simpan Pilihan Soal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // (REVISI) Ambil total soal dari variabel PHP
    const totalAvailable = {{ $totalAvailableQuestions }};
    let currentCategoryBlockId = 'all'; // Default 'all'

    // Fungsi untuk memfilter tampilan berdasarkan dropdown
    function handleCategoryChange() {
        const dropdown = document.getElementById('category-dropdown');
        currentCategoryBlockId = dropdown.value; // Simpan ID blok (e.g., 'subject-block-1' or 'all')
        
        const allSubjectBlocks = document.querySelectorAll('.question-subject-block');

        if (currentCategoryBlockId === 'all') {
            allSubjectBlocks.forEach(block => {
                block.classList.remove('hidden');
            });
        } else {
            allSubjectBlocks.forEach(block => {
                block.classList.add('hidden');
            });
            const selectedBlock = document.getElementById(currentCategoryBlockId);
            if (selectedBlock) {
                selectedBlock.classList.remove('hidden');
            }
        }
    }

    // Fungsi untuk update hitungan
    function updateSelectedCount() {
        const selectedCount = document.querySelectorAll('#question-form input[type="checkbox"]:checked').length;
        const remaining = totalAvailable - selectedCount;

        document.getElementById('selected-count').textContent = selectedCount;
        document.getElementById('total-selected').textContent = selectedCount;
        document.getElementById('total-remaining').textContent = remaining;
    }

    // Fungsi untuk Pilih Semua / Batal Pilih Semua
    function toggleSelectAll(shouldBeChecked) {
        let checkboxesToToggle;
        
        if (currentCategoryBlockId === 'all') {
            checkboxesToToggle = document.querySelectorAll('#question-form input[type="checkbox"]');
        } else {
            const selectedBlock = document.getElementById(currentCategoryBlockId);
            if (selectedBlock) {
                checkboxesToToggle = selectedBlock.querySelectorAll('input[type="checkbox"]');
            } else {
                checkboxesToToggle = [];
            }
        }
        checkboxesToToggle.forEach(checkbox => { checkbox.checked = shouldBeChecked; });
        updateSelectedCount(); // Update hitungan
    }

    // Panggil updateSelectedCount() saat halaman pertama kali dimuat
    document.addEventListener('DOMContentLoaded', function() {
        updateSelectedCount();
    });
</script>
@endpush