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
    .save-button { background-color: #3b82f6 !important; transition: all 0.3s ease; }
    .save-button:hover { background-color: #2563eb !important; transform: translateY(-1px); box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3); }
    .back-button:hover { background-color: #f3f4f6; }
    .selected-count { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    
    /* Drag and Drop Styles */
    .draggable-item {
        cursor: move;
        transition: all 0.2s ease;
    }
    .draggable-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .dragging {
        opacity: 0.5;
        transform: rotate(2deg);
    }
    .drag-over {
        border-top: 3px solid #3b82f6 !important;
    }
    .drag-handle {
        cursor: grab;
        color: #9ca3af;
        transition: color 0.2s ease;
    }
    .drag-handle:hover {
        color: #3b82f6;
    }
    .drag-handle:active {
        cursor: grabbing;
    }
    .order-badge {
        min-width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
    }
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
                    <a href="{{ route('admin.exams.index') }}" class="back-button flex items-center space-x-2 text-gray-600 hover:text-gray-800 transition-colors px-3 py-1 rounded-lg -ml-3 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        <span>Kembali ke Daftar Ujian</span>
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
        <form action="{{ route('admin.exams.syncQuestions', $exam->id) }}" method="POST" id="question-form" onsubmit="return handleFormSubmit()">
            @csrf
            
            <!-- Hidden input to store subject orders (JSON: {subject_id: [question_ids]}) -->
            <input type="hidden" name="subject_orders" id="subject-orders-input" value="">
            
            {{-- Instructions --}}
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-4 mb-4">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                    </svg>
                    <div class="flex-1">
                        <h3 class="font-medium text-blue-900 mb-1">🎯 Kelola Soal & Urutan</h3>
                        <ul class="text-blue-800 text-sm space-y-1">
                            <li>✓ Centang soal yang ingin dimasukkan ke dalam ujian</li>
                            <li>✓ Soal akan dikelompokkan berdasarkan mata pelajaran</li>
                            <li>✓ Urutan mata pelajaran ditentukan oleh <strong>prioritas</strong> di master subject</li>
                            <li>✓ Drag & drop soal untuk mengatur urutan <strong>di dalam setiap mata pelajaran</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            {{-- Search and Filters --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">� Cari & Filter Soal</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- Search Bar --}}
                    <div class="md:col-span-1">
                        <label for="search-input" class="block text-sm font-medium text-gray-700 mb-2">Cari Soal</label>
                        <input type="text" 
                               id="search-input" 
                               placeholder="Ketik untuk mencari soal..." 
                               onkeyup="applyFilters()"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900 shadow-sm">
                    </div>
                    
                    {{-- Filter Mata Pelajaran --}}
                    <div class="md:col-span-1">
                        <label for="subject-filter" class="block text-sm font-medium text-gray-700 mb-2">Mata Pelajaran</label>
                        <select id="subject-filter" 
                                onchange="applyFilters()" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900 shadow-sm">
                            <option value="all">-- Semua Mata Pelajaran --</option>
                            @foreach ($subjectData as $id => $data)
                                <option value="{{ $id }}">{{ $data['subject']->name }} ({{ $data['count'] }} soal)</option>
                            @endforeach
                        </select>
                    </div>
                    
                    {{-- Filter Tag --}}
                    <div class="md:col-span-1">
                        <label for="tag-filter" class="block text-sm font-medium text-gray-700 mb-2">Tag</label>
                        <select id="tag-filter" 
                                onchange="applyFilters()" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900 shadow-sm">
                            <option value="all">-- Semua Tag --</option>
                            @php
                                // Collect all unique tags
                                $allTags = [];
                                foreach ($subjectData as $data) {
                                    foreach ($data['questions'] as $q) {
                                        if (!empty($q->tag) && !in_array($q->tag, $allTags)) {
                                            $allTags[] = $q->tag;
                                        }
                                    }
                                }
                                sort($allTags);
                            @endphp
                            @foreach ($allTags as $tag)
                                <option value="{{ $tag }}">{{ $tag }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                {{-- Clear Filters Button --}}
                <div class="mt-4 flex justify-end">
                    <button type="button" 
                            onclick="clearAllFilters()" 
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium text-sm">
                        🔄 Reset Filter
                    </button>
                </div>
                
                {{-- Results Info --}}
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <p class="text-sm text-gray-600">
                        Menampilkan <span id="visible-count" class="font-bold text-blue-600">0</span> dari <span id="total-questions" class="font-bold text-gray-900">{{ $totalAvailableQuestions }}</span> soal
                    </p>
                </div>
            </div>

            {{-- Selected Questions Order Manager (Per Subject) --}}
            <div id="selected-questions-manager" class="space-y-4 mb-6" style="display: none;">
                <!-- Will be populated by JavaScript with boxes per subject -->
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
                                    <h2 class="text-lg font-semibold text-gray-800">{{ $subject->name }}</h2>
                                    <span class="bg-gray-600 text-white text-xs px-3 py-1 rounded-full font-medium">{{ $count }} soal</span>
                                </div>
                            </div>
                            <div class="divide-y divide-gray-100 p-4">
                                @foreach ($allQuestionsForSubject as $question)
                                <div class="question-card px-2 py-3 flex items-center space-x-4"
                                     data-question-id="{{ $question->id }}"
                                     data-subject-id="{{ $question->subject_id }}"
                                     data-tag="{{ $question->tag ?? '' }}"
                                     data-content="{{ strtolower(strip_tags($question->content)) }}">
                                    <input type="checkbox" class="checkbox-custom question-checkbox"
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
                                            @if ($question->tag)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                    🏷️ {{ $question->tag }}
                                                </span>
                                            @endif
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
                    <button type="submit" 
                            class="px-6 py-3 rounded-lg font-semibold text-base shadow-lg w-full sm:w-auto transition-all"
                            style="background-color: #3b82f6 !important; color: white !important;"
                            onmouseover="this.style.backgroundColor='#2563eb'"
                            onmouseout="this.style.backgroundColor='#3b82f6'">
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

    // Fungsi untuk apply semua filter
    function applyFilters() {
        const searchTerm = document.getElementById('search-input').value.toLowerCase();
        const selectedSubject = document.getElementById('subject-filter').value;
        const selectedTag = document.getElementById('tag-filter').value;
        
        const allQuestionCards = document.querySelectorAll('.question-card');
        const allSubjectBlocks = document.querySelectorAll('.question-subject-block');
        
        let visibleCount = 0;
        
        // Hide all subject blocks first
        allSubjectBlocks.forEach(block => {
            block.classList.add('hidden');
        });
        
        // Filter questions
        allQuestionCards.forEach(card => {
            const questionContent = card.getAttribute('data-content') || '';
            const questionSubjectId = card.getAttribute('data-subject-id');
            const questionTag = card.getAttribute('data-tag') || '';
            
            let shouldShow = true;
            
            // Apply search filter
            if (searchTerm && !questionContent.includes(searchTerm)) {
                shouldShow = false;
            }
            
            // Apply subject filter
            if (selectedSubject !== 'all' && questionSubjectId !== selectedSubject) {
                shouldShow = false;
            }
            
            // Apply tag filter
            if (selectedTag !== 'all' && questionTag !== selectedTag) {
                shouldShow = false;
            }
            
            // Show/hide question card
            if (shouldShow) {
                card.classList.remove('hidden');
                visibleCount++;
                
                // Show parent subject block
                const parentBlock = card.closest('.question-subject-block');
                if (parentBlock) {
                    parentBlock.classList.remove('hidden');
                }
            } else {
                card.classList.add('hidden');
            }
        });
        
        // Update visible count
        document.getElementById('visible-count').textContent = visibleCount;
        
        // Hide empty subject blocks
        allSubjectBlocks.forEach(block => {
            const visibleCards = block.querySelectorAll('.question-card:not(.hidden)');
            if (visibleCards.length === 0) {
                block.classList.add('hidden');
            }
        });
    }
    
    // Fungsi untuk clear semua filter
    function clearAllFilters() {
        document.getElementById('search-input').value = '';
        document.getElementById('subject-filter').value = 'all';
        document.getElementById('tag-filter').value = 'all';
        applyFilters();
    }

    // Fungsi untuk update hitungan
    function updateSelectedCount() {
        // Only count visible checkboxes
        const visibleCheckboxes = document.querySelectorAll('.question-checkbox:not(.hidden)');
        const allCheckboxes = document.querySelectorAll('.question-checkbox');
        
        let selectedCount = 0;
        allCheckboxes.forEach(cb => {
            // Check parent card visibility
            const parentCard = cb.closest('.question-card');
            if (cb.checked) {
                selectedCount++;
            }
        });
        
        const remaining = totalAvailable - selectedCount;

        document.getElementById('selected-count').textContent = selectedCount;
        document.getElementById('total-selected').textContent = selectedCount;
        document.getElementById('total-remaining').textContent = remaining;
        
        // Update ordered questions list
        updateOrderedQuestions();
    }

    // Fungsi untuk update daftar soal yang terorder (per subject)
    function updateOrderedQuestions() {
        const allCheckboxes = document.querySelectorAll('.question-checkbox');
        const manager = document.getElementById('selected-questions-manager');
        
        // Get subjects data from PHP
        const subjects = @json($subjects);
        
        // Get all checked questions grouped by subject
        let questionsBySubject = {};
        let totalSelected = 0;
        
        allCheckboxes.forEach(cb => {
            if (cb.checked) {
                totalSelected++;
                const card = cb.closest('.question-card');
                const questionId = card.dataset.questionId;
                const subjectId = card.dataset.subjectId;
                const content = card.querySelector('label .text-gray-800').textContent.trim();
                
                if (!questionsBySubject[subjectId]) {
                    questionsBySubject[subjectId] = [];
                }
                
                // Check if question already has order from previous state
                const existingBox = manager.querySelector(`[data-subject-id="${subjectId}"]`);
                const existingItem = existingBox ? existingBox.querySelector(`[data-question-id="${questionId}"]`) : null;
                const currentOrder = existingItem ? parseInt(existingItem.dataset.order) : questionsBySubject[subjectId].length + 1;
                
                questionsBySubject[subjectId].push({
                    id: questionId,
                    content: content,
                    order: currentOrder
                });
            }
        });
        
        // Update count in header
        document.getElementById('ordered-count').textContent = totalSelected;
        
        // Show/hide manager
        if (totalSelected > 0) {
            manager.style.display = 'block';
            
            // Build HTML for each subject
            let html = '';
            
            subjects.forEach((subject, subjectIndex) => {
                const subjectQuestions = questionsBySubject[subject.id];
                
                if (!subjectQuestions || subjectQuestions.length === 0) {
                    return; // Skip subjects with no selected questions
                }
                
                // Sort by order
                subjectQuestions.sort((a, b) => a.order - b.order);
                
                // Determine color based on subject index
                const colors = [
                    { header: 'from-purple-500 to-purple-600', badge: 'bg-purple-500' },
                    { header: 'from-indigo-500 to-indigo-600', badge: 'bg-indigo-500' },
                    { header: 'from-blue-500 to-blue-600', badge: 'bg-blue-500' },
                    { header: 'from-green-500 to-green-600', badge: 'bg-green-500' },
                    { header: 'from-yellow-500 to-yellow-600', badge: 'bg-yellow-500' },
                    { header: 'from-red-500 to-red-600', badge: 'bg-red-500' }
                ];
                const color = colors[subjectIndex % colors.length];
                
                html += `
                    <div class="bg-white rounded-lg shadow-sm border-2 border-gray-200 overflow-hidden" data-subject-id="${subject.id}">
                        <div class="bg-gradient-to-r ${color.header} px-6 py-3 border-b border-gray-300">
                            <div class="flex items-center justify-between">
                                <h2 class="text-lg font-semibold text-white flex items-center">
                                    <span class="bg-white/20 px-2 py-1 rounded text-sm mr-2">#${subjectIndex + 1}</span>
                                    ${subject.name}
                                    <span class="ml-2 text-sm opacity-90">(${subject.abbreviation || ''})</span>
                                </h2>
                                <div class="flex items-center space-x-2">
                                    <span class="bg-white/20 px-3 py-1 rounded-full text-white text-sm font-semibold">
                                        Prioritas: ${subject.priority || 999}
                                    </span>
                                    <span class="text-white text-sm">
                                        ${subjectQuestions.length} soal • 🔄 Drag untuk atur urutan
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 space-y-2 min-h-[80px] subject-questions-container" data-subject-id="${subject.id}">
                            ${subjectQuestions.map((q, index) => `
                                <div class="draggable-item bg-white border border-gray-200 rounded-lg p-3 flex items-center space-x-3 hover:shadow-md"
                                     draggable="true"
                                     data-question-id="${q.id}"
                                     data-order="${index + 1}">
                                    <div class="drag-handle flex-shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path>
                                        </svg>
                                    </div>
                                    <div class="order-badge ${color.badge} text-white rounded-lg flex-shrink-0">
                                        ${index + 1}
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-sm font-medium text-gray-900">${q.content}</div>
                                        <div class="text-xs text-gray-500 mt-1">ID: ${q.id}</div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `;
            });
            
            manager.innerHTML = html;
            
            // Initialize drag and drop for all containers
            initDragAndDrop();
        } else {
            manager.style.display = 'none';
        }
    }
    
    // Initialize drag and drop functionality
    let draggedItem = null;
    
    function initDragAndDrop() {
        const items = document.querySelectorAll('.draggable-item');
        
        items.forEach(item => {
            item.addEventListener('dragstart', handleDragStart);
            item.addEventListener('dragover', handleDragOver);
            item.addEventListener('drop', handleDrop);
            item.addEventListener('dragend', handleDragEnd);
        });
    }
    
    function handleDragStart(e) {
        draggedItem = this;
        this.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/html', this.innerHTML);
    }
    
    function handleDragOver(e) {
        if (e.preventDefault) {
            e.preventDefault();
        }
        e.dataTransfer.dropEffect = 'move';
        
        // Only allow drop within same subject container
        const draggedContainer = draggedItem.closest('.subject-questions-container');
        const targetContainer = this.closest('.subject-questions-container');
        
        if (draggedContainer === targetContainer && draggedItem !== this) {
            this.classList.add('drag-over');
        }
        
        return false;
    }
    
    function handleDrop(e) {
        if (e.stopPropagation) {
            e.stopPropagation();
        }
        
        this.classList.remove('drag-over');
        
        // Only allow drop within same subject container
        const draggedContainer = draggedItem.closest('.subject-questions-container');
        const targetContainer = this.closest('.subject-questions-container');
        
        if (draggedContainer === targetContainer && draggedItem !== this) {
            // Get parent list
            const list = this.parentNode;
            const allItems = Array.from(list.children);
            const draggedIndex = allItems.indexOf(draggedItem);
            const targetIndex = allItems.indexOf(this);
            
            // Reorder
            if (draggedIndex < targetIndex) {
                this.parentNode.insertBefore(draggedItem, this.nextSibling);
            } else {
                this.parentNode.insertBefore(draggedItem, this);
            }
            
            // Update order numbers for this container
            updateOrderNumbersForContainer(draggedContainer);
        }
        
        return false;
    }
    
    function handleDragEnd(e) {
        this.classList.remove('dragging');
        
        // Remove drag-over class from all items
        document.querySelectorAll('.draggable-item').forEach(item => {
            item.classList.remove('drag-over');
        });
    }
    
    function updateOrderNumbersForContainer(container) {
        const items = container.querySelectorAll('.draggable-item');
        items.forEach((item, index) => {
            item.dataset.order = index + 1;
            item.querySelector('.order-badge').textContent = index + 1;
        });
    }
    
    // Handle form submit - save order per subject to hidden input
    function handleFormSubmit() {
        const containers = document.querySelectorAll('.subject-questions-container');
        const subjectOrders = {};
        
        containers.forEach(container => {
            const subjectId = container.dataset.subjectId;
            const items = container.querySelectorAll('.draggable-item');
            const questionIds = Array.from(items).map(item => item.dataset.questionId);
            
            if (questionIds.length > 0) {
                subjectOrders[subjectId] = questionIds;
            }
        });
        
        // Save to hidden input as JSON
        document.getElementById('subject-orders-input').value = JSON.stringify(subjectOrders);
        
        return true; // Allow form submission
    }

    // Fungsi untuk Pilih Semua / Batal Pilih Semua (only visible questions)
    function toggleSelectAll(shouldBeChecked) {
        const visibleCheckboxes = document.querySelectorAll('.question-card:not(.hidden) .question-checkbox');
        
        visibleCheckboxes.forEach(checkbox => { 
            checkbox.checked = shouldBeChecked; 
        });
        
        updateSelectedCount(); // Update hitungan
    }

    // Panggil updateSelectedCount() dan applyFilters() saat halaman pertama kali dimuat
    document.addEventListener('DOMContentLoaded', function() {
        applyFilters(); // Initialize filter and count visible questions
        updateSelectedCount();
    });
</script>
@endpush