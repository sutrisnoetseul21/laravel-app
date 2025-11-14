<x-app-layout>

    @include('partials.home.header')

    <!-- STYLES LANGSUNG -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
        
        .prose-content {
            font-size: 1.05rem;
            line-height: 1.7;
            max-width: none;
        }
        .prose-content p { margin-bottom: 1rem; }
        .prose-content img { max-width: 100%; height: auto; border-radius: 0.5rem; margin-top: 0.5rem; margin-bottom: 0.5rem; }
        .prose-content ul, .prose-content ol { margin-left: 1.5rem; }
        
        .option-base {
            border-width: 2px;
            border-style: solid;
            border-color: transparent;
            transition: all 0.2s ease;
        }
        .option-correct {
            border-color: #10b981;
            background-color: #f0fdf4;
        }
        .option-wrong {
            border-color: #ef4444;
            background-color: #fef2f2;
        }
        .option-neutral {
             background-color: #f8fafc;
             border-color: #e5e7eb;
        }

        .explanation-box {
            background-color: #fefce8;
            border-left: 4px solid #eab308;
        }
        
        /* SIDEBAR STICKY */
        .exam-sidebar {
            position: -webkit-sticky;
            position: sticky;
            top: 1rem;
            align-self: flex-start;
            max-height: calc(100vh - 2rem);
            overflow-y: auto;
        }
        
        .exam-sidebar::-webkit-scrollbar { width: 6px; }
        .exam-sidebar::-webkit-scrollbar-thumb { 
            background: #9ca3af; 
            border-radius: 10px; 
        }
        .exam-sidebar::-webkit-scrollbar-track { 
            background: #f3f4f6; 
        }

        .question-nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        .question-nav-link:hover {
            transform: scale(1.05);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .subject-filter {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .subject-filter.active {
            background: #3b82f6 !important;
            color: white !important;
            box-shadow: 0 2px 6px rgba(59, 130, 246, 0.4);
        }
        .subject-filter:hover:not(.active) {
            background: #d1d5db !important;
        }

        .question-card, .question-nav-link {
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .question-card.hidden, .question-nav-link.hidden {
            display: none !important;
        }
    </style>

    <div class="container mx-auto px-4 sm:px-6 py-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">

            <!-- Konten Soal (Kiri) -->
            <div class="flex-1 lg:w-8/12">
                
                <!-- Header Card -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-200/75 p-4 sm:p-6 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 mb-2">Pembahasan: {{ $exam->title }}</h2>
                            <a href="{{ route('user.tryout.show', $exam->id) }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 transition-colors">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                Kembali ke Halaman Hasil
                            </a>
                        </div>
                        <div class="text-center md:text-right">
                            <p class="text-sm font-medium text-gray-500 mb-1">NILAI ANDA</p>
                            <span class="font-bold text-blue-600 text-4xl sm:text-5xl">{{ $testResult->score }}</span>
                        </div>
                    </div>
                </div>

                <!-- Questions Container -->
                <div id="questionsContainer">
                    @foreach($allQuestions as $index => $question)
                    <div id="soal-{{ $index + 1 }}" 
                         class="question-card bg-white rounded-xl shadow-lg border border-gray-200/75 mb-6 overflow-hidden" 
                         data-subject-id="{{ $question->subject_id ?? '0' }}" 
                         data-subject-name="{{ $question->subject->name ?? 'Umum' }}">
                        
                        <div class="flex items-center justify-between p-4 sm:p-5 bg-gray-50 border-b border-gray-200">
                            <p class="mb-0 text-base sm:text-lg font-semibold text-gray-800">Soal Nomor {{ $index + 1 }}</p>
                            <span class="bg-blue-100 text-blue-800 px-2 sm:px-3 py-1 rounded-full text-xs font-bold">{{ $question->subject->name ?? 'Umum' }}</span>
                        </div>
                        
                        <div class="p-4 sm:p-6">
                            <div class="prose-content mb-5">
                                {!! $question->content !!}
                                @if($question->image)
                                    <img src="{{ asset('storage/' . $question->image) }}" alt="Gambar Soal" class="mt-3 rounded-lg border border-gray-200">
                                @endif
                            </div>

                            <div class="answer-options mb-5 space-y-3">
                                @php
                                    $userAnswerId = $userAnswers[$question->id]['answer_id'] ?? null;
                                    $correctOptionId = null;
                                    $maxScore = 0;
                                    foreach($question->options as $opt) {
                                        if ($opt->score > $maxScore) {
                                            $maxScore = $opt->score;
                                            $correctOptionId = $opt->id;
                                        }
                                    }
                                @endphp

                                @foreach($question->options as $option)
                                @php
                                    $isUserAnswer = $option->id == $userAnswerId;
                                    $isCorrect = $option->id == $correctOptionId;
                                    $optionClass = 'option-neutral';
                                    if ($isUserAnswer && $isCorrect) $optionClass = 'option-correct';
                                    elseif ($isUserAnswer && !$isCorrect) $optionClass = 'option-wrong';
                                    elseif (!$isUserAnswer && $isCorrect) $optionClass = 'option-correct';
                                @endphp
                                <div class="border rounded-lg p-3 {{ $optionClass }} option-base">
                                    <div class="flex items-start gap-2">
                                        <span class="font-semibold mt-1 flex-shrink-0">{{ chr(64 + $loop->iteration) }}.</span>
                                        <div class="prose-content flex-1">
                                            {!! $option->content !!}
                                            @if($option->image)
                                                <img src="{{ asset('storage/' . $option->image) }}" alt="Gambar Opsi" class="mt-2 rounded border border-gray-200">
                                            @endif
                                        </div>
                                        @if($isCorrect)
                                            <span class="ml-auto bg-green-100 text-green-800 text-xs font-semibold px-2 py-0.5 rounded-full flex-shrink-0">Benar</span>
                                        @elseif($isUserAnswer)
                                             <span class="ml-auto bg-red-100 text-red-800 text-xs font-semibold px-2 py-0.5 rounded-full flex-shrink-0">Pilihan Anda</span>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            @if($question->explanation && (!empty($question->explanation->content) || $question->explanation->image))
                                <div class="explanation-box p-4 rounded-lg">
                                    <h4 class="font-semibold text-yellow-700 mb-2 flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                                        Pembahasan:
                                    </h4>
                                    <div class="prose-content text-sm">
                                        @if(!empty($question->explanation->content))
                                            {!! $question->explanation->content !!}
                                        @endif
                                        @if($question->explanation->image)
                                            <img src="{{ asset('storage/' . $question->explanation->image) }}" alt="Gambar Pembahasan" class="mt-2 rounded border border-gray-200">
                                        @endif
                                    </div>
                                </div>
                            @else
                                <p class="text-gray-500 text-sm italic flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Pembahasan untuk soal ini belum tersedia.
                                </p>
                            @endif  
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Sidebar Daftar Soal (Kanan) -->
            <div class="w-full lg:w-4/12">
                <div class="exam-sidebar bg-white rounded-xl shadow-lg border border-gray-200/75 p-4 sm:p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h5 class="font-bold text-gray-800">Daftar Soal</h5>
                        <span class="text-xs sm:text-sm font-semibold text-green-600">
                            <span id="displayedCount">{{ count($allQuestions) }}</span>/{{ count($allQuestions) }}
                        </span>
                    </div>
                    
                    <!-- Subject Filter Buttons -->
                    <div class="mb-4">
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Filter Mata Pelajaran:</label>
                        <div id="subjectFilters" class="flex flex-wrap gap-1.5">
                            <!-- Generated by JavaScript -->
                        </div>
                    </div>

                    <!-- Question Navigation Grid -->
                    <div id="questionNavigationContainer" class="grid grid-cols-5 gap-2">
                        @foreach($allQuestions as $index => $question)
                            @php
                                $userAnswerId = $userAnswers[$question->id]['answer_id'] ?? null;
                                $correctOptionId = null;
                                $maxScore = 0;
                                foreach($question->options as $opt) {
                                    if ($opt->score > $maxScore) {
                                        $maxScore = $opt->score;
                                        $correctOptionId = $opt->id;
                                    }
                                }

                                $isCorrect = ($userAnswerId == $correctOptionId);
                                $isAnswered = ($userAnswerId != null);
                                
                                $navClass = '';
                                if ($isAnswered && $isCorrect) {
                                    $navClass = 'bg-green-100 text-green-800 border-green-300 hover:bg-green-200';
                                } elseif ($isAnswered && !$isCorrect) {
                                    $navClass = 'bg-red-100 text-red-800 border-red-300 hover:bg-red-200';
                                } else {
                                    $navClass = 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-gray-300';
                                }
                            @endphp
                            <a href="#soal-{{ $index + 1 }}" 
                               class="question-nav-link flex items-center justify-center rounded-lg font-bold text-sm border w-10 h-10 transition-all {{ $navClass }}" 
                               data-subject-id="{{ $question->subject_id ?? '0' }}"
                               data-subject-name="{{ $question->subject->name ?? 'Umum' }}"
                               data-index="{{ $index }}">
                                {{ $index + 1 }}
                            </a>
                        @endforeach
                    </div>
                    
                    <hr class="my-4">
                    
                    <!-- Legend -->
                    <div class="space-y-2 text-xs sm:text-sm">
                        <h6 class="font-semibold text-gray-600 mb-2">Legenda:</h6>
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-green-100 border border-green-300 flex-shrink-0"></span>
                            <span>Jawaban Benar</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-red-100 border border-red-300 flex-shrink-0"></span>
                            <span>Jawaban Salah</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-gray-100 border border-gray-200 flex-shrink-0"></span>
                            <span>Tidak Dijawab</span>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    @include('partials.home.footer')

    <!-- JAVASCRIPT LANGSUNG DI SINI -->
    <script>
        (function() {
            'use strict';
            
            console.log('🚀 Review page script starting...');
            
            // Global variables
            window.currentFilter = 'all';
            window.subjects = [];

            // Kumpulkan subjects dari DOM
            function collectSubjects() {
                const questionCards = document.querySelectorAll('.question-card');
                const subjectSet = new Set();
                
                questionCards.forEach(card => {
                    const subjectName = card.dataset.subjectName;
                    if (subjectName) {
                        subjectSet.add(subjectName);
                    }
                });
                
                window.subjects = Array.from(subjectSet).sort();
                console.log('📚 Subjects found:', window.subjects);
            }

            // Singkat nama subject
            function getSubjectShortName(subject) {
                const words = subject.split(' ');
                if (words.length >= 2) {
                    return words.map(w => w.charAt(0).toUpperCase()).join('');
                }
                return subject.length > 12 ? subject.substring(0, 12) + '...' : subject;
            }

            // Buat tombol filter
            function createFilterButton(label, filterValue, isActive) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'subject-filter px-2.5 sm:px-3 py-1.5 rounded-lg text-xs font-semibold';
                
                if (isActive) {
                    btn.classList.add('active', 'bg-blue-600', 'text-white');
                } else {
                    btn.classList.add('bg-gray-200', 'text-gray-700');
                }
                
                btn.textContent = label;
                btn.onclick = function() {
                    window.filterBySubject(filterValue, this);
                };
                
                return btn;
            }

            // Buat semua tombol filter
            function createSubjectFilters() {
                const container = document.getElementById('subjectFilters');
                if (!container) {
                    console.error('❌ subjectFilters not found');
                    return;
                }

                container.innerHTML = '';

                // Tombol "Semua"
                const allBtn = createFilterButton('Semua', 'all', true);
                container.appendChild(allBtn);

                // Tombol per subject
                window.subjects.forEach(subject => {
                    const shortName = getSubjectShortName(subject);
                    const btn = createFilterButton(shortName, subject, false);
                    btn.title = subject;
                    container.appendChild(btn);
                });

                console.log('✅ Filter buttons created:', window.subjects.length + 1);
            }

            // Filter soal
            window.filterBySubject = function(subject, clickedButton) {
                console.log('🔍 Filtering by:', subject);
                window.currentFilter = subject;

                // Update button styles
                document.querySelectorAll('.subject-filter').forEach(btn => {
                    btn.classList.remove('active', 'bg-blue-600', 'text-white');
                    btn.classList.add('bg-gray-200', 'text-gray-700');
                });
                
                clickedButton.classList.add('active', 'bg-blue-600', 'text-white');
                clickedButton.classList.remove('bg-gray-200', 'text-gray-700');

                let visibleCount = 0;

                // Filter cards
                document.querySelectorAll('.question-card').forEach(card => {
                    const cardSubject = card.dataset.subjectName;
                    if (subject === 'all' || cardSubject === subject) {
                        card.style.display = 'block';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Filter navigation
                document.querySelectorAll('.question-nav-link').forEach(link => {
                    const linkSubject = link.dataset.subjectName;
                    if (subject === 'all' || linkSubject === subject) {
                        link.style.display = 'flex';
                    } else {
                        link.style.display = 'none';
                    }
                });

                // Update counter
                const counter = document.getElementById('displayedCount');
                if (counter) counter.textContent = visibleCount;

                console.log('✅ Showing:', visibleCount, 'questions');
            };

            // Setup smooth scroll
            function setupSmoothScroll() {
                document.querySelectorAll('.question-nav-link').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const targetId = this.getAttribute('href');
                        const target = document.querySelector(targetId);
                        
                        if (target && target.style.display !== 'none') {
                            const offset = 100;
                            const pos = target.getBoundingClientRect().top + window.pageYOffset - offset;
                            window.scrollTo({ top: pos, behavior: 'smooth' });
                        }
                    });
                });
                console.log('✅ Smooth scroll ready');
            }

            // Inisialisasi utama
            function initReviewPage() {
                console.log('🔧 Initializing...');
                collectSubjects();
                createSubjectFilters();
                setupSmoothScroll();
                console.log('✅ Initialization complete!');
            }

            // Jalankan saat DOM ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initReviewPage);
            } else {
                initReviewPage();
            }

            // Support Turbolinks & Livewire
            document.addEventListener('turbolinks:load', initReviewPage);
            document.addEventListener('livewire:load', initReviewPage);

        })();
    </script>

</x-app-layout>