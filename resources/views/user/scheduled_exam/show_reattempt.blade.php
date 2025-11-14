<x-app-layout>

    @include('partials.home.header')

    @push('styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }
        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.15);
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
    @endpush

    <div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">
            
            <!-- Header -->
            <div class="mb-8">
                <a href="{{ route('user.dashboard') }}?section=tes-serentak" 
                   class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors mb-4 text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-1">Hasil Tes Serentak</h1>
                        <p class="text-gray-600">{{ $scheduledExam->title }}</p>
                    </div>
                    @if($sessionStatus == 'ongoing')
                        <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold flex items-center">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                            Sesi Aktif
                        </span>
                    @endif
                </div>
            </div>

            @if($latestResult)
            <!-- Main Result Card -->
            <div class="bg-white rounded-2xl card-shadow overflow-hidden mb-6">
                
                <!-- Score Header -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-12 text-center text-white">
                    <div class="text-sm font-medium opacity-90 mb-2">Skor Pengerjaan Terakhir</div>
                    <div class="text-7xl font-bold mb-2">{{ number_format($latestResult->score, 0) }}</div>
                    @if($latestResult->finished_at)
                        <div class="text-sm opacity-90">{{ $latestResult->finished_at->format('d M Y, H:i') }}</div>
                    @endif
                </div>

                <!-- Stats Grid - 4 COLUMNS IN ONE ROW -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-gray-200">
                    
                    <!-- Peringkat -->
                    <div class="bg-white p-6 text-center hover:bg-gray-50 transition-colors">
                        <div class="text-4xl mb-2">🏆</div>
                        <div class="text-3xl font-bold text-gray-900 mb-1">{{ $currentUserRank ?? 'N/A' }}</div>
                        <div class="text-xs text-gray-600">dari {{ $totalParticipants ?? '0' }} peserta</div>
                        <div class="text-xs text-gray-500 mt-1 font-semibold">Peringkat</div>
                    </div>

                    <!-- Status -->
                    <div class="bg-white p-6 text-center hover:bg-gray-50 transition-colors">
                        <div class="text-4xl mb-2">
                            @if($latestResult->status == 'completed') ✅
                            @elseif($latestResult->status == 'timeout') ⏰
                            @else 🔄
                            @endif
                        </div>
                        <div class="text-lg font-semibold text-gray-900 mb-1 capitalize">
                            {{ $latestResult->status == 'completed' ? 'Selesai' : ($latestResult->status == 'timeout' ? 'Timeout' : 'Ongoing') }}
                        </div>
                        @if($latestResult->started_at && $latestResult->finished_at)
                            @php
                                $duration = $latestResult->started_at->diffInMinutes($latestResult->finished_at);
                            @endphp
                            <div class="text-xs text-gray-600">{{ $duration }} menit</div>
                        @endif
                        <div class="text-xs text-gray-500 mt-1 font-semibold">Status</div>
                    </div>

                    <!-- Total Percobaan -->
                    <div class="bg-white p-6 text-center hover:bg-gray-50 transition-colors">
                        <div class="text-4xl mb-2">📝</div>
                        <div class="text-3xl font-bold text-gray-900 mb-1">{{ $history->count() }}</div>
                        <div class="text-xs text-gray-600">kali pengerjaan</div>
                        <div class="text-xs text-gray-500 mt-1 font-semibold">Total Percobaan</div>
                    </div>

                    <!-- Skor Terbaik -->
                    <div class="bg-white p-6 text-center hover:bg-gray-50 transition-colors">
                        <div class="text-4xl mb-2">⭐</div>
                        <div class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($history->max('score'), 0) }}</div>
                        <div class="text-xs text-gray-600">dari semua percobaan</div>
                        <div class="text-xs text-gray-500 mt-1 font-semibold">Skor Terbaik</div>
                    </div>

                </div>

                <!-- Score Breakdown - SIMPLIFIED -->
                @if($latestResult->score_breakdown && is_array($latestResult->score_breakdown) && count($latestResult->score_breakdown) > 0)
                <div class="px-8 py-6 bg-gray-50 border-t border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4 uppercase tracking-wide flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Rincian Skor per Mapel
                    </h3>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @foreach($latestResult->score_breakdown as $subject => $data)
                        <div class="bg-white rounded-xl p-5 border-2 border-gray-200 hover:border-blue-400 transition-all shadow-sm hover:shadow-md">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-lg flex items-center justify-center text-white font-bold text-lg shadow-md">
                                        {{ strtoupper(substr($subject, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm">{{ $subject }}</h4>
                                        <p class="text-xs text-gray-500">Mata Pelajaran</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="text-center">
                                    <div class="text-3xl font-bold gradient-text">{{ $data['score'] ?? 0 }}</div>
                                    <div class="text-xs text-gray-500 mt-1">Total Skor</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="px-8 py-6 bg-white border-t border-gray-100">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ ($latestResult->status == 'completed' || $latestResult->status == 'timeout') ? route('tryout.pembahasan', $latestResult->id) : '#' }}"
                           class="flex-1 text-center px-6 py-3 rounded-xl font-semibold transition-all
                           {{ ($latestResult->status == 'completed' || $latestResult->status == 'timeout')
                               ? 'bg-blue-600 text-white hover:bg-blue-700 shadow-md hover:shadow-lg'
                               : 'bg-gray-200 text-gray-400 cursor-not-allowed' }}">
                            👁️ Lihat Pembahasan Lengkap
                        </a>

                        <form action="{{ route('scheduled_exam.start_new_attempt', $scheduledExam->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="{{ $sessionStatus == 'ongoing' ? 'submit' : 'button' }}"
                                class="w-full px-6 py-3 rounded-xl font-semibold transition-all
                                {{ $sessionStatus == 'ongoing' 
                                    ? 'bg-green-600 text-white hover:bg-green-700 shadow-md hover:shadow-lg' 
                                    : 'bg-gray-200 text-gray-400 cursor-not-allowed' }}"
                                {{ $sessionStatus != 'ongoing' ? 'disabled' : '' }}>
                                🔄 Kerjakan Ulang Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Daftar Semua Peserta -->
            @if(isset($allParticipants) && $allParticipants->count() > 0)
            <div class="bg-white rounded-2xl card-shadow overflow-hidden mb-6">
                <div class="px-8 py-6 bg-gradient-to-r from-purple-600 to-blue-600 text-white">
                    <h3 class="text-xl font-bold flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        Daftar Peringkat Peserta ({{ $allParticipants->count() }} Peserta)
                    </h3>
                    <p class="text-sm text-white/80 mt-1">Urutan berdasarkan skor tertinggi</p>
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b-2 border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider w-24">Peringkat</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nama</th>
                                @if(isset($allParticipants[0]['score_breakdown']) && is_array($allParticipants[0]['score_breakdown']))
                                    @foreach(array_keys($allParticipants[0]['score_breakdown']) as $subject)
                                        <th class="px-4 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">{{ $subject }}</th>
                                    @endforeach
                                @endif
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider bg-blue-50">Total Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach($allParticipants as $participant)
                            <tr class="hover:bg-blue-50 transition-colors {{ $participant['user_id'] == Auth::id() ? 'bg-yellow-50 hover:bg-yellow-100' : '' }}">
                                <!-- Peringkat -->
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex items-center justify-center">
                                        @if($participant['rank'] == 1)
                                            <span class="text-3xl">🥇</span>
                                        @elseif($participant['rank'] == 2)
                                            <span class="text-3xl">🥈</span>
                                        @elseif($participant['rank'] == 3)
                                            <span class="text-3xl">🥉</span>
                                        @else
                                            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                                                <span class="text-gray-700 font-bold">{{ $participant['rank'] }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <!-- Nama -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                            {{ strtoupper(substr($participant['name'], 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900">{{ $participant['name'] }}</div>
                                            @if($participant['user_id'] == Auth::id())
                                                <span class="text-xs text-yellow-600 font-semibold">👤 Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Skor per Mapel -->
                                @if($participant['score_breakdown'] && is_array($participant['score_breakdown']))
                                    @foreach($participant['score_breakdown'] as $subject => $data)
                                        <td class="px-4 py-4 text-center">
                                            <span class="inline-flex items-center justify-center w-12 h-12 rounded-lg bg-blue-100 text-blue-700 font-bold text-lg">
                                                {{ $data['score'] ?? 0 }}
                                            </span>
                                        </td>
                                    @endforeach
                                @endif

                                <!-- Total Nilai -->
                                <td class="px-6 py-4 text-center bg-blue-50">
                                    <div class="text-2xl font-bold gradient-text">{{ number_format($participant['score'], 0) }}</div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="md:hidden divide-y divide-gray-100">
                    @foreach($allParticipants as $participant)
                    <div class="p-5 {{ $participant['user_id'] == Auth::id() ? 'bg-yellow-50' : 'bg-white' }}">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                @if($participant['rank'] <= 3)
                                    <div class="text-3xl">
                                        @if($participant['rank'] == 1) 🥇
                                        @elseif($participant['rank'] == 2) 🥈
                                        @else 🥉
                                        @endif
                                    </div>
                                @else
                                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-700 font-bold">
                                        {{ $participant['rank'] }}
                                    </div>
                                @endif
                                <div>
                                    <div class="font-bold text-gray-900">{{ $participant['name'] }}</div>
                                    @if($participant['user_id'] == Auth::id())
                                        <span class="text-xs text-yellow-600 font-semibold">👤 Anda</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-gray-500 mb-1">Total</div>
                                <div class="text-2xl font-bold gradient-text">{{ number_format($participant['score'], 0) }}</div>
                            </div>
                        </div>

                        <!-- Skor per Mapel -->
                        @if($participant['score_breakdown'] && is_array($participant['score_breakdown']))
                            <div class="grid grid-cols-3 gap-3 pt-3 border-t border-gray-200">
                                @foreach($participant['score_breakdown'] as $subject => $data)
                                    <div class="text-center bg-gray-50 rounded-lg p-3">
                                        <div class="text-xs text-gray-600 mb-1">{{ $subject }}</div>
                                        <div class="text-xl font-bold text-blue-600">{{ $data['score'] ?? 0 }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            @endif

            <!-- History List -->
            @if($history->count() > 1)
            <div class="bg-white rounded-2xl card-shadow overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <span class="mr-2">📚</span>
                        Riwayat Semua Percobaan
                    </h3>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($history as $index => $attempt)
                    <div class="px-8 py-5 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                    #{{ $history->count() - $index }}
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">Percobaan ke-{{ $history->count() - $index }}</div>
                                    <div class="text-sm text-gray-500">{{ $attempt->created_at->format('d M Y, H:i') }}</div>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-6">
                                <div class="text-right">
                                    <div class="text-sm text-gray-500">Skor</div>
                                    <div class="text-xl font-bold gradient-text">{{ number_format($attempt->score, 0) }}</div>
                                </div>
                                
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $attempt->status == 'completed' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $attempt->status == 'timeout' ? 'bg-orange-100 text-orange-700' : '' }}
                                    {{ $attempt->status == 'ongoing' ? 'bg-blue-100 text-blue-700' : '' }}">
                                    {{ ucwords($attempt->status) }}
                                </span>
                                
                                @if($attempt->status == 'completed' || $attempt->status == 'timeout')
                                <a href="{{ route('tryout.pembahasan', $attempt->id) }}" 
                                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                                    👁️ Lihat
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>

    @include('partials.home.footer')

</x-app-layout>