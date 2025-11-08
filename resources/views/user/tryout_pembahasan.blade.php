<x-app-layout>
    @include('partials.home.header')

    @push('styles')
    <style>
        [x-cloak] {
            display: none !important;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar for sidebar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: linear-gradient(to bottom, #f3f4f6, #e5e7eb);
            border-radius: 10px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 10px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
        }

        /* Smooth transitions */
        * {
            transition-property: background-color, border-color, color, fill, stroke, opacity, box-shadow, transform;
            transition-duration: 200ms;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Fade in animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
    </style>
    @endpush

    <div class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen py-8" x-data="{
        activeFilter: 'all',
        currentQuestion: {{ $currentIndex }},
        showScrollTop: false
    }" @scroll.window="showScrollTop = window.pageYOffset > 300">
        <div class="container mx-auto px-4 max-w-7xl">
            <!-- Header Card dengan Design Baru -->
            <div class="bg-white rounded-2xl shadow-xl shadow-indigo-100 p-6 mb-8 border border-indigo-100" 
                 x-data="{ showInfo: false }"
                 x-intersect="$el.classList.add('animate-fade-in')">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('user.tryout.show', $exam->id) }}" 
                           class="group p-3 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 hover:from-indigo-500 hover:to-purple-600 transition-all duration-300 shadow-md hover:shadow-lg">
                            <svg class="w-6 h-6 text-gray-700 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                                Pembahasan: {{ $exam->title }}
                            </h1>
                            <div class="flex items-center gap-3 mt-2">
                                <span class="flex items-center gap-1.5 text-sm text-gray-600">
                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    {{ $allQuestions->count() }} Soal
                                </span>
                                <button @click="showInfo = !showInfo" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">
                                    <span x-show="!showInfo">Lihat Detail</span>
                                    <span x-show="showInfo" x-cloak>Sembunyikan</span>
                                </button>
                            </div>
                            <div x-show="showInfo" x-cloak x-transition class="mt-3 text-sm text-gray-600 bg-indigo-50 rounded-lg p-3">
                                Review semua jawaban Anda dan pelajari pembahasan lengkap untuk setiap soal.
                            </div>
                        </div>
                    </div>
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl blur opacity-25 group-hover:opacity-40 transition-opacity"></div>
                        <div class="relative text-center bg-gradient-to-br from-indigo-50 to-purple-50 rounded-xl px-8 py-4 border-2 border-white shadow-lg">
                            <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-1">Nilai Anda</p>
                            <div class="flex items-center gap-2">
                                <svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <span class="font-black bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent text-5xl">
                                    {{ $testResult->score }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Questions List -->
                <div class="flex-1 min-w-0 space-y-6">
                    @foreach($allQuestions as $index => $question)
                    @php
                        $userAnswerId = $userAnswers[$question->id]['answer_id'] ?? null;
                        $correctOptionId = null; $maxScore = 0;
                        foreach($question->options as $opt) { if ($opt->score > $maxScore) { $maxScore = $opt->score; $correctOptionId = $opt->id; } }
                        $isCorrectAnswer = $userAnswerId == $correctOptionId && $userAnswerId !== null;
                    @endphp
                    <div class="bg-white rounded-2xl shadow-lg shadow-gray-200 hover:shadow-xl hover:shadow-indigo-100 p-6 lg:p-8 border border-gray-100 transition-all duration-300" 
                         id="question-{{ $index }}" 
                         data-subject-id="{{ $question->subject_id ?? '0' }}"
                         x-data="{ showExplanation: true }">
                        
                        <!-- Question Header -->
                        <div class="flex items-start justify-between mb-6 pb-6 border-b-2 border-gradient-to-r from-indigo-200 to-purple-200">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold text-lg shadow-lg">
                                        {{ $index + 1 }}
                                    </div>
                                    <div>
                                        <h2 class="text-xl lg:text-2xl font-bold text-gray-800">Soal Nomor {{ $index + 1 }}</h2>
                                        @if($question->subject)
                                            <span class="inline-flex items-center gap-1.5 mt-1 bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-md">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
                                                </svg>
                                                {{ $question->subject->abbreviation ?? $question->subject->name }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <!-- Status Badge -->
                            <div class="flex-shrink-0">
                                @if($isCorrectAnswer)
                                    <div class="flex items-center gap-2 bg-green-50 border-2 border-green-500 text-green-700 px-4 py-2 rounded-xl font-bold shadow-sm">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm">Benar</span>
                                    </div>
                                @elseif($userAnswerId !== null)
                                    <div class="flex items-center gap-2 bg-red-50 border-2 border-red-500 text-red-700 px-4 py-2 rounded-xl font-bold shadow-sm">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm">Salah</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2 bg-gray-50 border-2 border-gray-400 text-gray-600 px-4 py-2 rounded-xl font-bold shadow-sm">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 000 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm">Kosong</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Question Content -->
                        <div class="prose prose-sm lg:prose-base max-w-none mb-6 text-gray-700 leading-relaxed">
                            {!! safe_html($question->content) !!}
                            @if($question->image)
                                <img src="{{ asset('storage/' . $question->image) }}" alt="Gambar Soal" class="rounded-xl border-2 border-indigo-200 max-w-full h-auto mt-4 shadow-md hover:shadow-xl transition-shadow">
                            @endif
                        </div>

                        <!-- Options -->
                        <div class="space-y-3 mb-6">
                            @foreach($question->options as $option)
                            @php
                                $isUserAnswer = $option->id == $userAnswerId;
                                $isCorrect = $option->id == $correctOptionId;
                            @endphp
                            <div class="group relative rounded-xl p-4 transition-all duration-300 border-2
                                @if($isUserAnswer && $isCorrect) border-green-400 bg-gradient-to-r from-green-50 to-emerald-50 shadow-md shadow-green-100
                                @elseif($isUserAnswer && !$isCorrect) border-red-400 bg-gradient-to-r from-red-50 to-pink-50 shadow-md shadow-red-100
                                @elseif(!$isUserAnswer && $isCorrect) border-green-400 bg-gradient-to-r from-green-50 to-emerald-50 shadow-md shadow-green-100
                                @else border-gray-200 bg-gray-50 hover:bg-gray-100 hover:border-gray-300
                                @endif">
                                <div class="flex items-start gap-4">
                                    <!-- Option Letter -->
                                    <div class="flex-shrink-0 w-10 h-10 rounded-xl flex items-center justify-center font-bold text-lg shadow-sm
                                        @if($isCorrect) bg-gradient-to-br from-green-500 to-emerald-600 text-white
                                        @elseif($isUserAnswer) bg-gradient-to-br from-red-500 to-pink-600 text-white
                                        @else bg-gradient-to-br from-gray-200 to-gray-300 text-gray-700
                                        @endif">
                                        {{ chr(64 + $loop->iteration) }}
                                    </div>
                                    
                                    <!-- Option Content -->
                                    <div class="flex-1 min-w-0">
                                        <div class="prose prose-sm max-w-none text-gray-800">{!! safe_html($option->content) !!}</div>
                                        @if($option->image)
                                            <img src="{{ asset('storage/' . $option->image) }}" alt="Gambar Opsi" class="rounded-lg border border-gray-300 max-w-full h-auto mt-3 shadow-sm">
                                        @endif
                                    </div>
                                    
                                    <!-- Badge -->
                                    @if($isCorrect)
                                        <span class="flex-shrink-0 flex items-center gap-1.5 bg-green-100 text-green-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm border border-green-200">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Benar
                                        </span>
                                    @elseif($isUserAnswer)
                                        <span class="flex-shrink-0 flex items-center gap-1.5 bg-red-100 text-red-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm border border-red-200">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                            Anda
                                        </span>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Explanation Section -->
                        @if($question->explanation && (!empty($question->explanation->content) || $question->explanation->image))
                            <div class="mt-6">
                                <button @click="showExplanation = !showExplanation" 
                                        class="flex items-center justify-between w-full bg-gradient-to-r from-amber-50 to-yellow-50 hover:from-amber-100 hover:to-yellow-100 border-l-4 border-amber-500 p-4 rounded-xl transition-all group">
                                    <div class="flex items-center gap-3">
                                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-yellow-500 text-white shadow-md">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                            </svg>
                                        </div>
                                        <h4 class="font-bold text-amber-900 text-lg">Pembahasan Lengkap</h4>
                                    </div>
                                    <svg class="w-6 h-6 text-amber-700 transition-transform duration-200" :class="{ 'rotate-180': !showExplanation }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <div x-show="showExplanation" x-transition x-cloak class="mt-3 bg-gradient-to-br from-amber-50 to-yellow-50 border border-amber-200 rounded-xl p-6 shadow-inner">
                                    <div class="prose prose-sm max-w-none text-gray-800">
                                        @if(!empty($question->explanation->content)){!! safe_html($question->explanation->content) !!}@endif
                                        @if($question->explanation->image)
                                            <img src="{{ asset('storage/' . $question->explanation->image) }}" alt="Gambar Pembahasan" class="rounded-xl border-2 border-amber-300 max-w-full h-auto mt-4 shadow-md">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="bg-gradient-to-br from-gray-50 to-slate-50 border-2 border-dashed border-gray-300 rounded-xl p-6 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 text-sm font-medium">Pembahasan untuk soal ini belum tersedia</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>

                <!-- Sidebar Navigation -->
                <div class="w-full lg:w-80 lg:shrink-0" x-data="{ activeFilter: 'all' }">
                    <div class="sticky top-20 bg-white rounded-2xl shadow-xl shadow-indigo-100 p-6 max-h-[calc(100vh-6rem)] overflow-y-auto z-20 sidebar-scroll border border-indigo-100">
                        <!-- Title -->
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-gradient-to-r from-indigo-200 to-purple-200">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-800 text-xl">Navigasi Soal</h3>
                        </div>

                        <!-- Stats Summary -->
                        @php
                            $correctCount = 0; $wrongCount = 0; $unansweredCount = 0;
                            foreach($allQuestions as $q) {
                                $userAns = $userAnswers[$q->id]['answer_id'] ?? null; $correctOpt = null; $maxSc = 0;
                                foreach($q->options as $o) { if ($o->score > $maxSc) { $maxSc = $o->score; $correctOpt = $o->id; } }
                                if ($userAns === null) $unansweredCount++; elseif ($userAns == $correctOpt) $correctCount++; else $wrongCount++;
                            }
                        @endphp
                        <div class="grid grid-cols-3 gap-3 mb-6">
                            <div class="relative group">
                                <div class="absolute -inset-0.5 bg-gradient-to-br from-green-400 to-emerald-600 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity"></div>
                                <div class="relative bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-3 text-center border border-green-200 shadow-sm">
                                    <div class="font-black text-green-600 text-2xl">{{ $correctCount }}</div>
                                    <div class="text-gray-600 text-xs font-semibold mt-1">Benar</div>
                                </div>
                            </div>
                            <div class="relative group">
                                <div class="absolute -inset-0.5 bg-gradient-to-br from-red-400 to-pink-600 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity"></div>
                                <div class="relative bg-gradient-to-br from-red-50 to-pink-50 rounded-xl p-3 text-center border border-red-200 shadow-sm">
                                    <div class="font-black text-red-600 text-2xl">{{ $wrongCount }}</div>
                                    <div class="text-gray-600 text-xs font-semibold mt-1">Salah</div>
                                </div>
                            </div>
                            <div class="relative group">
                                <div class="absolute -inset-0.5 bg-gradient-to-br from-gray-300 to-gray-500 rounded-xl blur opacity-20 group-hover:opacity-30 transition-opacity"></div>
                                <div class="relative bg-gradient-to-br from-gray-50 to-slate-50 rounded-xl p-3 text-center border border-gray-300 shadow-sm">
                                    <div class="font-black text-gray-600 text-2xl">{{ $unansweredCount }}</div>
                                    <div class="text-gray-600 text-xs font-semibold mt-1">Kosong</div>
                                </div>
                            </div>
                        </div>

                        <!-- Subject Filter -->
                        @if($subjects->count() > 1)
                        <div class="mb-6 pb-5 border-b border-gray-200">
                            <div class="flex items-center gap-2 mb-3">
                                <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd"></path>
                                </svg>
                                <p class="text-sm font-bold text-gray-700">Filter Mata Pelajaran:</p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button @click="filterBySubject('all'); activeFilter = 'all'" 
                                        :class="activeFilter === 'all' ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                                        class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200">
                                    Semua
                                </button>
                                @foreach($subjects as $subject)
                                    <button @click="filterBySubject('{{ $subject->id }}'); activeFilter = '{{ $subject->id }}'" 
                                            :class="activeFilter === '{{ $subject->id }}' ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                                            class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200"
                                            title="{{ $subject->name }}">
                                        {{ $subject->abbreviation ?? $subject->name }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Question Palette -->
                        <div>
                            <div class="flex items-center gap-2 mb-4">
                                <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"></path>
                                </svg>
                                <p class="text-sm font-bold text-gray-700">Nomor Soal:</p>
                            </div>
                            <div class="grid grid-cols-5 gap-2 mb-5" id="questionPalette">
                                @foreach($allQuestions as $index => $question)
                                @php
                                    $userAnswerId = $userAnswers[$question->id]['answer_id'] ?? null;
                                    $correctOptionId = null; $maxScore = 0;
                                    foreach($question->options as $opt) { if ($opt->score > $maxScore) { $maxScore = $opt->score; $correctOptionId = $opt->id; } }
                                    $isCorrect = $userAnswerId == $correctOptionId;
                                    $isAnswered = $userAnswerId !== null;
                                @endphp
                                <button onclick="scrollToQuestion({{ $index }})" 
                                        data-subject-id="{{ $question->subject_id ?? '0' }}" 
                                        data-question-index="{{ $index }}"
                                        class="relative group w-12 h-12 rounded-xl flex items-center justify-center font-bold text-sm transition-all duration-200 hover:scale-110 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                        @if($isAnswered && $isCorrect) bg-gradient-to-br from-green-500 to-emerald-600 text-white shadow-md shadow-green-200
                                        @elseif($isAnswered && !$isCorrect) bg-gradient-to-br from-red-500 to-pink-600 text-white shadow-md shadow-red-200
                                        @else bg-white border-2 border-gray-300 text-gray-600 hover:border-indigo-400
                                        @endif">
                                    {{ $index + 1 }}
                                    @if($isAnswered && $isCorrect)
                                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-yellow-400 rounded-full border-2 border-white flex items-center justify-center">
                                            <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Legend -->
                        <div class="pt-5 border-t border-gray-200">
                            <p class="text-xs font-bold text-gray-600 mb-3 uppercase tracking-wide">Keterangan:</p>
                            <div class="space-y-3">
                                <div class="flex items-center gap-3 group">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 shadow-sm flex-shrink-0"></div>
                                    <span class="text-sm text-gray-700 font-medium">Jawaban Benar</span>
                                </div>
                                <div class="flex items-center gap-3 group">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-red-500 to-pink-600 shadow-sm flex-shrink-0"></div>
                                    <span class="text-sm text-gray-700 font-medium">Jawaban Salah</span>
                                </div>
                                <div class="flex items-center gap-3 group">
                                    <div class="w-9 h-9 rounded-xl bg-white border-2 border-gray-300 shadow-sm flex-shrink-0"></div>
                                    <span class="text-sm text-gray-700 font-medium">Tidak Dijawab</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scroll to Top Button -->
            <button @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                    x-show="showScrollTop"
                    x-transition
                    x-cloak
                    class="fixed bottom-8 right-8 w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-full shadow-2xl shadow-indigo-300 hover:shadow-indigo-400 hover:scale-110 transition-all duration-300 flex items-center justify-center z-50 group">
                <svg class="w-6 h-6 group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                </svg>
        </div>

    <script>
        function scrollToQuestion(index) {
            const el = document.getElementById('question-' + index);
            if (el) {
                const yOffset = -120;
                const y = el.getBoundingClientRect().top + window.pageYOffset + yOffset;
                window.scrollTo({ top: y, behavior: 'smooth' });
                setTimeout(() => updateActiveQuestion(index), 100);
            }
        }

        function updateActiveQuestion(index) {
            // Remove ring effect from all buttons
            const buttons = document.querySelectorAll('#questionPalette button');
            buttons.forEach(btn => {
                btn.classList.remove('ring-4', 'ring-indigo-300', 'scale-110');
                if (parseInt(btn.dataset.questionIndex) === index) {
                    btn.classList.add('ring-4', 'ring-indigo-300', 'scale-110');
                }
            });
        }

        function filterBySubject(subjectId) {
            const questions = document.querySelectorAll('[id^="question-"]');
            const navButtons = document.querySelectorAll('#questionPalette button');
            
            questions.forEach(q => {
                if (subjectId === 'all' || q.dataset.subjectId === subjectId) {
                    q.style.display = 'block';
                    q.classList.add('animate-fade-in');
                } else {
                    q.style.display = 'none';
                }
            });
            
            navButtons.forEach(btn => {
                if (subjectId === 'all' || btn.dataset.subjectId === subjectId) {
                    btn.style.display = 'flex';
                } else {
                    btn.style.display = 'none';
                }
            });
        }

        // Auto-update active question on scroll
        let scrollTimeout;
        window.addEventListener('scroll', function() {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(() => {
                const questions = document.querySelectorAll('[id^="question-"]');
                let currentIndex = 0;
                
                questions.forEach((q, index) => {
                    const rect = q.getBoundingClientRect();
                    if (rect.top >= 0 && rect.top <= 400) {
                        currentIndex = index;
                    }
                });
                
                updateActiveQuestion(currentIndex);
            }, 100);
        });

        // Initial scroll to question if specified
        document.addEventListener('DOMContentLoaded', function() {
            const initialIndex = {{ $currentIndex }};
            if (initialIndex > 0) {
                setTimeout(() => scrollToQuestion(initialIndex), 800);
            }
        });
    </script>

    @include('partials.home.footer')
</x-app-layout>
