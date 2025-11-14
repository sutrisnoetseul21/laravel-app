<x-app-layout>

    @include('partials.home.header')

    @push('styles')
    <style>
        .card-main {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .rank-badge {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .rank-1 {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            color: #7c5d00;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.5);
        }

        .rank-2 {
            background: linear-gradient(135deg, #c0c0c0 0%, #e8e8e8 100%);
            color: #4a4a4a;
            box-shadow: 0 4px 15px rgba(192, 192, 192, 0.5);
        }

        .rank-3 {
            background: linear-gradient(135deg, #cd7f32 0%, #e09856 100%);
            color: #5c3a1a;
            box-shadow: 0 4px 15px rgba(205, 127, 50, 0.5);
        }

        .rank-normal {
            background: linear-gradient(135deg, #e5e7eb 0%, #f3f4f6 100%);
            color: #6b7280;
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
    </style>
    @endpush

    <!-- Gradient Background Section -->
    <div class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen py-8">
        <div class="container mx-auto px-4">
            
            <div class="max-w-5xl mx-auto">
                <!-- Header Card -->
                <div class="card-main p-6 mb-6 animate-fade-in-up">
                    <div class="flex items-center justify-between mb-6">
                        <a href="{{ route('user.tryout.show', $exam->id) }}" 
                           class="inline-flex items-center px-5 py-2.5 bg-white border-2 border-gray-200 rounded-xl hover:border-indigo-300 hover:bg-indigo-50 transition-all text-gray-700 hover:text-indigo-600 font-semibold shadow-sm hover:shadow-md">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Kembali ke Hasil
                        </a>
                    </div>

                    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="text-center md:text-left">
                            <div class="flex items-center justify-center md:justify-start gap-3 mb-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <h1 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">{{ $exam->title }}</h1>
                            </div>
                            <p class="text-gray-600 flex items-center justify-center md:justify-start gap-2">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Ranking Peserta (Berdasarkan Pengerjaan Pertama)
                            </p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm font-bold text-gray-500 mb-2 uppercase tracking-wide">Nilai Anda</p>
                            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-4 rounded-2xl shadow-xl">
                                <span class="font-bold text-5xl">{{ $currentUserFirstAttempt->score }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ranking Badge Card -->
                <div class="card-main p-8 mb-6 animate-fade-in-up" style="animation-delay: 0.1s;">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="flex items-center gap-6">
                            @php
                                $rankClass = 'rank-normal';
                                $trophyIcon = '';
                                if ($currentUserRank == 1) {
                                    $rankClass = 'rank-1';
                                    $trophyIcon = '<svg class="w-12 h-12 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
                                } elseif ($currentUserRank == 2) {
                                    $rankClass = 'rank-2';
                                    $trophyIcon = '<svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
                                } elseif ($currentUserRank == 3) {
                                    $rankClass = 'rank-3';
                                    $trophyIcon = '<svg class="w-12 h-12 text-orange-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
                                } else {
                                    $trophyIcon = '<svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>';
                                }
                            @endphp
                            <div class="rank-badge {{ $rankClass }}">
                                {{ $currentUserRank }}
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-semibold uppercase tracking-wide mb-1">Peringkat Anda</p>
                                <p class="text-2xl font-bold text-gray-800">Rank {{ $currentUserRank }} <span class="text-gray-400">dari</span> {{ $totalParticipants }} <span class="text-gray-500">Peserta</span></p>
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            {!! $trophyIcon !!}
                        </div>
                    </div>

                    @if($currentUserRank <= 3)
                    <div class="mt-6 bg-gradient-to-r from-yellow-50 to-orange-50 border-2 border-yellow-300 rounded-xl p-5 text-center shadow-md">
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <p class="text-yellow-800 font-bold text-xl">
                                Selamat! Anda berada di peringkat {{ $currentUserRank }} besar!
                            </p>
                            <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Rincian Nilai Card -->
                <div class="card-main p-8 animate-fade-in-up" style="animation-delay: 0.2s;">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        Rincian Nilai per Mata Pelajaran
                    </h3>
                    
                    @if($currentUserFirstAttempt->score_breakdown)
                        <div class="grid gap-4">
                            @php 
                                $counter = 1;
                                $colorSchemes = [
                                    ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'badge-from' => 'from-blue-500', 'badge-to' => 'to-blue-600', 'border' => 'border-blue-300'],
                                    ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'badge-from' => 'from-green-500', 'badge-to' => 'to-green-600', 'border' => 'border-green-300'],
                                    ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'badge-from' => 'from-purple-500', 'badge-to' => 'to-purple-600', 'border' => 'border-purple-300'],
                                    ['bg' => 'bg-pink-100', 'text' => 'text-pink-700', 'badge-from' => 'from-pink-500', 'badge-to' => 'to-pink-600', 'border' => 'border-pink-300'],
                                    ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-700', 'badge-from' => 'from-indigo-500', 'badge-to' => 'to-indigo-600', 'border' => 'border-indigo-300'],
                                    ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'badge-from' => 'from-yellow-500', 'badge-to' => 'to-yellow-600', 'border' => 'border-yellow-300'],
                                ];
                            @endphp
                            @foreach($currentUserFirstAttempt->score_breakdown as $pelajaran => $skor)
                            @php
                                $colorIndex = ($counter - 1) % count($colorSchemes);
                                $colors = $colorSchemes[$colorIndex];
                            @endphp
                            <div class="flex items-center justify-between p-5 bg-white rounded-xl border-2 border-gray-200 hover:{{ $colors['border'] }} hover:shadow-lg transition-all duration-300">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl {{ $colors['bg'] }} {{ $colors['text'] }} flex items-center justify-center font-bold text-lg shadow-sm">
                                        {{ $counter++ }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-lg">{{ $pelajaran }}</p>
                                        <p class="text-sm text-gray-500 font-medium">Mata Pelajaran</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="bg-gradient-to-r {{ $colors['badge-from'] }} {{ $colors['badge-to'] }} text-white px-8 py-3 rounded-xl font-bold text-2xl shadow-lg">
                                        {{ $skor['score'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl p-12 text-center">
                            <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-gray-500 text-lg font-medium">Data rincian skor belum tersedia</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @include('partials.home.footer')

</x-app-layout>