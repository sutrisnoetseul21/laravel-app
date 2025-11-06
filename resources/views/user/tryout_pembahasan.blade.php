<x-app-layout>
    @include('partials.home.header')

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            box-sizing: border-box; 
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        .card-main {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .option-card {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .option-correct {
            border-color: #10b981;
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        }
        
        .option-wrong {
            border-color: #ef4444;
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        }
        
        .option-neutral {
            background: #f8fafc;
            border-color: #e5e7eb;
        }

        .explanation-box {
            background: linear-gradient(135deg, #fefce8 0%, #fef3c7 100%);
            border-left: 4px solid #eab308;
        }

        .question-number {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .question-number:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .number-answered {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .number-wrong {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .number-current {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }

        .number-unanswered {
            background: white;
            border: 2px solid #d1d5db;
            color: #6b7280;
        }

        .subject-filter {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .subject-filter.active {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out;
        }

        .prose-content {
            font-size: 1.05rem;
            line-height: 1.7;
        }
        .prose-content p { margin-bottom: 1rem; }
        .prose-content img { max-width: 100%; height: auto; border-radius: 0.5rem; margin: 1rem 0; }
        .prose-content ul, .prose-content ol { margin-left: 1.5rem; margin-bottom: 1rem; }
    </style>

    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="card-main p-4 mb-6">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('user.tryout.show', $exam->id) }}" 
                       class="p-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Pembahasan: {{ $exam->title }}</h1>
                        <p class="text-sm text-gray-600">{{ $allQuestions->count() }} Soal</p>
                    </div>
                </div>
                <div class="text-center">
                    <p class="text-sm font-medium text-gray-500">NILAI ANDA</p>
                    <span class="font-bold text-blue-600 text-3xl">{{ $testResult->score }}</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Main Content - Question -->
            <div class="flex-1">
                <div class="card-main p-6 animate-fade-in-up">
                    <!-- Question Header -->
                    <div class="flex items-center justify-between mb-6 pb-4 border-b-2 border-gray-200">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Soal Nomor {{ $currentIndex + 1 }}</h2>
                            @if($currentQuestion->subject)
                                <span class="inline-block mt-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white px-4 py-1 rounded-full text-sm font-semibold">
                                    {{ $currentQuestion->subject->abbreviation ?? $currentQuestion->subject->name }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Question Content -->
                    <div class="prose-content mb-6">
                        {!! safe_html($currentQuestion->content) !!}
                        @if($currentQuestion->image)
                            <img src="{{ asset('storage/' . $currentQuestion->image) }}" alt="Gambar Soal" class="rounded-lg border-2 border-gray-200">
                        @endif
                    </div>

                    <!-- Options -->
                    <div class="space-y-3 mb-6">
                        @php
                            $userAnswerId = $userAnswers[$currentQuestion->id]['answer_id'] ?? null;
                            $correctOptionId = null;
                            $maxScore = 0;
                            foreach($currentQuestion->options as $opt) {
                                if ($opt->score > $maxScore) {
                                    $maxScore = $opt->score;
                                    $correctOptionId = $opt->id;
                                }
                            }
                        @endphp

                        @foreach($currentQuestion->options as $option)
                        @php
                            $isUserAnswer = $option->id == $userAnswerId;
                            $isCorrect = $option->id == $correctOptionId;
                            $optionClass = 'option-neutral';
                            if ($isUserAnswer && $isCorrect) $optionClass = 'option-correct';
                            elseif ($isUserAnswer && !$isCorrect) $optionClass = 'option-wrong';
                            elseif (!$isUserAnswer && $isCorrect) $optionClass = 'option-correct';
                        @endphp
                        <div class="option-card {{ $optionClass }} rounded-lg p-4">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full {{ $isCorrect ? 'bg-green-600' : ($isUserAnswer ? 'bg-red-600' : 'bg-gray-300') }} text-white flex items-center justify-center font-bold">
                                    {{ chr(64 + $loop->iteration) }}
                                </div>
                                <div class="flex-1 prose-content">
                                    {!! safe_html($option->content) !!}
                                    @if($option->image)
                                        <img src="{{ asset('storage/' . $option->image) }}" alt="Gambar Opsi" class="rounded border-2 border-gray-200">
                                    @endif
                                </div>
                                @if($isCorrect)
                                    <span class="flex-shrink-0 bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">✓ Jawaban Benar</span>
                                @elseif($isUserAnswer)
                                    <span class="flex-shrink-0 bg-red-100 text-red-800 text-xs font-bold px-3 py-1 rounded-full">✗ Jawaban Anda</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Explanation -->
                    @if($currentQuestion->explanation && (!empty($currentQuestion->explanation->content) || $currentQuestion->explanation->image))
                        <div class="explanation-box p-5 rounded-lg">
                            <h4 class="font-bold text-yellow-800 mb-3 flex items-center gap-2 text-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                                Pembahasan:
                            </h4>
                            <div class="prose-content">
                                @if(!empty($currentQuestion->explanation->content))
                                    {!! safe_html($currentQuestion->explanation->content) !!}
                                @endif
                                @if($currentQuestion->explanation->image)
                                    <img src="{{ asset('storage/' . $currentQuestion->explanation->image) }}" alt="Gambar Pembahasan" class="rounded border-2 border-gray-200">
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                            <p class="text-gray-500 text-sm flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Pembahasan untuk soal ini belum tersedia.
                            </p>
                        </div>
                    @endif

                    <!-- Navigation Buttons -->
                    <div class="flex items-center justify-between mt-6 pt-6 border-t-2 border-gray-200">
                        @if($currentIndex > 0)
                            <a href="{{ route('tryout.pembahasan', ['testResult' => $testResult->id, 'soal' => $currentIndex - 1]) }}" 
                               class="px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-lg font-semibold hover:from-gray-600 hover:to-gray-700 transition-all shadow-lg">
                                ← Soal Sebelumnya
                            </a>
                        @else
                            <div></div>
                        @endif

                        @if($currentIndex < $allQuestions->count() - 1)
                            <a href="{{ route('tryout.pembahasan', ['testResult' => $testResult->id, 'soal' => $currentIndex + 1]) }}" 
                               class="px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-600 hover:to-purple-700 transition-all shadow-lg">
                                Soal Selanjutnya →
                            </a>
                        @else
                            <div></div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar - Question Palette -->
            <div class="lg:w-80">
                <div class="card-main p-5 sticky top-4">
                    <h3 class="font-bold text-gray-800 mb-4 text-lg">Daftar Soal</h3>

                    <!-- Subject Filter -->
                    @if($subjects->count() > 1)
                    <div class="mb-4">
                        <p class="text-sm font-semibold text-gray-600 mb-2">Filter Mapel:</p>
                        <div class="flex flex-wrap gap-2">
                            <button onclick="filterBySubject('all')" 
                                    class="subject-filter active px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-700">
                                Semua
                            </button>
                            @foreach($subjects as $subject)
                                <button onclick="filterBySubject('{{ $subject->id }}')" 
                                        class="subject-filter px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-700"
                                        title="{{ $subject->name }}">
                                    {{ $subject->abbreviation ?? $subject->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Question Numbers Grid -->
                    <div class="grid grid-cols-5 gap-2" id="questionPalette">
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
                            $isCorrect = $userAnswerId == $correctOptionId;
                            $isAnswered = $userAnswerId !== null;
                            
                            if ($index == $currentIndex) {
                                $numberClass = 'number-current';
                            } elseif ($isAnswered && $isCorrect) {
                                $numberClass = 'number-answered';
                            } elseif ($isAnswered && !$isCorrect) {
                                $numberClass = 'number-wrong';
                            } else {
                                $numberClass = 'number-unanswered';
                            }
                        @endphp
                        <a href="{{ route('tryout.pembahasan', ['testResult' => $testResult->id, 'soal' => $index]) }}" 
                           class="question-number {{ $numberClass }}" 
                           data-subject-id="{{ $question->subject_id ?? '0' }}">
                            {{ $index + 1 }}
                        </a>
                        @endforeach
                    </div>

                    <!-- Legend -->
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <p class="text-xs font-semibold text-gray-600 mb-3">Keterangan:</p>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 number-answered rounded"></div>
                                <span class="text-gray-700">Jawaban Benar</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 number-wrong rounded"></div>
                                <span class="text-gray-700">Jawaban Salah</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 number-unanswered rounded"></div>
                                <span class="text-gray-700">Tidak Dijawab</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 number-current rounded"></div>
                                <span class="text-gray-700">Soal Saat Ini</span>
                            </div>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        @php
                            $correctCount = 0;
                            $wrongCount = 0;
                            $unansweredCount = 0;
                            
                            foreach($allQuestions as $q) {
                                $userAns = $userAnswers[$q->id]['answer_id'] ?? null;
                                $correctOpt = null;
                                $maxSc = 0;
                                foreach($q->options as $o) {
                                    if ($o->score > $maxSc) {
                                        $maxSc = $o->score;
                                        $correctOpt = $o->id;
                                    }
                                }
                                if ($userAns === null) {
                                    $unansweredCount++;
                                } elseif ($userAns == $correctOpt) {
                                    $correctCount++;
                                } else {
                                    $wrongCount++;
                                }
                            }
                        @endphp
                        <div class="grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="bg-green-50 rounded p-2">
                                <div class="font-bold text-green-600 text-lg">{{ $correctCount }}</div>
                                <div class="text-gray-600">Benar</div>
                            </div>
                            <div class="bg-red-50 rounded p-2">
                                <div class="font-bold text-red-600 text-lg">{{ $wrongCount }}</div>
                                <div class="text-gray-600">Salah</div>
                            </div>
                            <div class="bg-gray-50 rounded p-2">
                                <div class="font-bold text-gray-600 text-lg">{{ $unansweredCount }}</div>
                                <div class="text-gray-600">Kosong</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterBySubject(subjectId) {
            const buttons = document.querySelectorAll('.subject-filter');
            const questions = document.querySelectorAll('.question-number');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            questions.forEach(q => {
                if (subjectId === 'all' || q.dataset.subjectId === subjectId) {
                    q.style.display = 'flex';
                } else {
                    q.style.display = 'none';
                }
            });
        }
    </script>

    @include('partials.home.footer')
</x-app-layout>
