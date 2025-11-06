<x-app-layout>

    @include('partials.home.header')

    @push('styles')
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

        .trophy-icon {
            font-size: 2rem;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }
    </style>
    @endpush

    <div class="py-8 min-h-screen">
        <div class="container mx-auto px-4">
            
            <div class="max-w-5xl mx-auto">
                <!-- Header Card -->
                <div class="card-main p-6 mb-6 animate-fade-in-up">
                    <div class="flex items-center justify-between mb-6">
                        <a href="{{ route('user.tryout.show', $exam->id) }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-100 rounded-lg hover:bg-gray-200 transition-all text-gray-700 hover:text-blue-600 font-medium">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Kembali ke Hasil
                        </a>
                    </div>

                    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="text-center md:text-left">
                            <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $exam->title }}</h1>
                            <p class="text-gray-600 flex items-center justify-center md:justify-start gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Ranking Peserta (Berdasarkan Pengerjaan Pertama)
                            </p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm font-medium text-gray-500 mb-1">NILAI ANDA</p>
                            <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-4 rounded-xl shadow-lg">
                                <span class="font-bold text-5xl">{{ $currentUserFirstAttempt->score }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ranking Badge Card -->
                <div class="card-main p-6 mb-6 animate-fade-in-up" style="animation-delay: 0.1s;">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="flex items-center gap-4">
                            @php
                                $rankClass = 'rank-normal';
                                $trophyIcon = '🏅';
                                if ($currentUserRank == 1) {
                                    $rankClass = 'rank-1';
                                    $trophyIcon = '🏆';
                                } elseif ($currentUserRank == 2) {
                                    $rankClass = 'rank-2';
                                    $trophyIcon = '🥈';
                                } elseif ($currentUserRank == 3) {
                                    $rankClass = 'rank-3';
                                    $trophyIcon = '🥉';
                                }
                            @endphp
                            <div class="rank-badge {{ $rankClass }}">
                                {{ $currentUserRank }}
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium">Peringkat Anda</p>
                                <p class="text-2xl font-bold text-gray-800">Rank {{ $currentUserRank }} dari {{ $totalParticipants }} Peserta</p>
                            </div>
                        </div>
                        <div class="trophy-icon">{{ $trophyIcon }}</div>
                    </div>

                    @if($currentUserRank <= 3)
                    <div class="mt-4 bg-gradient-to-r from-yellow-50 to-orange-50 border-2 border-yellow-300 rounded-lg p-4 text-center">
                        <p class="text-yellow-800 font-bold text-lg">
                            🎉 Selamat! Anda berada di peringkat {{ $currentUserRank }} besar! 🎉
                        </p>
                    </div>
                    @endif
                </div>

                <!-- Rincian Nilai Card -->
                <div class="card-main p-6 animate-fade-in-up" style="animation-delay: 0.2s;">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Rincian Nilai per Mata Pelajaran
                    </h3>
                    
                    @if($currentUserFirstAttempt->score_breakdown)
                        <div class="grid gap-4">
                            @php 
                                $counter = 1;
                                $colorSchemes = [
                                    ['bg' => 'bg-blue-100', 'text' => 'text-blue-600', 'badge-from' => 'from-blue-500', 'badge-to' => 'to-blue-600', 'border' => 'border-blue-300'],
                                    ['bg' => 'bg-green-100', 'text' => 'text-green-600', 'badge-from' => 'from-green-500', 'badge-to' => 'to-green-600', 'border' => 'border-green-300'],
                                    ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'badge-from' => 'from-purple-500', 'badge-to' => 'to-purple-600', 'border' => 'border-purple-300'],
                                    ['bg' => 'bg-pink-100', 'text' => 'text-pink-600', 'badge-from' => 'from-pink-500', 'badge-to' => 'to-pink-600', 'border' => 'border-pink-300'],
                                    ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-600', 'badge-from' => 'from-indigo-500', 'badge-to' => 'to-indigo-600', 'border' => 'border-indigo-300'],
                                    ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-600', 'badge-from' => 'from-yellow-500', 'badge-to' => 'to-yellow-600', 'border' => 'border-yellow-300'],
                                ];
                            @endphp
                            @foreach($currentUserFirstAttempt->score_breakdown as $pelajaran => $skor)
                            @php
                                $colorIndex = ($counter - 1) % count($colorSchemes);
                                $colors = $colorSchemes[$colorIndex];
                            @endphp
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-lg border-2 border-gray-200 hover:{{ $colors['border'] }} transition-all">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full {{ $colors['bg'] }} {{ $colors['text'] }} flex items-center justify-center font-bold">
                                        {{ $counter++ }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 text-lg">{{ $pelajaran }}</p>
                                        <p class="text-sm text-gray-500">Mata Pelajaran</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="bg-gradient-to-r {{ $colors['badge-from'] }} {{ $colors['badge-to'] }} text-white px-6 py-2 rounded-lg font-bold text-2xl shadow-md">
                                        {{ $skor['score'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-gray-500 text-lg">Data rincian skor belum tersedia</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @include('partials.home.footer')

</x-app-layout>