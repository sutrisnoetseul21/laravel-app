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

                <!-- Stats Grid - SIMPLIFIED -->
                <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-y lg:divide-y-0 divide-gray-100">
                    
                    <!-- Peringkat -->
                    <div class="p-6 text-center">
                        <div class="text-3xl mb-2">🏆</div>
                        <div class="text-2xl font-bold text-gray-900 mb-1">{{ $currentUserRank ?? 'N/A' }}</div>
                        <div class="text-xs text-gray-600">dari {{ $totalParticipants ?? '0' }} peserta</div>
                        <div class="text-xs text-gray-500 mt-1">Peringkat</div>
                    </div>

                    <!-- Status -->
                    <div class="p-6 text-center">
                        <div class="text-3xl mb-2">
                            @if($latestResult->status == 'completed') ✅
                            @elseif($latestResult->status == 'timeout') ⏰
                            @else 🔄
                            @endif
                        </div>
                        <div class="text-lg font-semibold text-gray-900 mb-1 capitalize">
                            {{ ucwords(str_replace('_', ' ', $latestResult->status)) }}
                        </div>
                        @if($latestResult->started_at && $latestResult->finished_at)
                            @php
                                $duration = $latestResult->started_at->diffInMinutes($latestResult->finished_at);
                            @endphp
                            <div class="text-xs text-gray-600">Durasi: {{ $duration }} menit</div>
                        @endif
                        <div class="text-xs text-gray-500 mt-1">Status</div>
                    </div>

                    <!-- Total Percobaan -->
                    <div class="p-6 text-center">
                        <div class="text-3xl mb-2">📝</div>
                        <div class="text-2xl font-bold text-gray-900 mb-1">{{ $history->count() }}x</div>
                        <div class="text-xs text-gray-600">Pengerjaan</div>
                        <div class="text-xs text-gray-500 mt-1">Total Percobaan</div>
                    </div>

                    <!-- Skor Terbaik -->
                    <div class="p-6 text-center">
                        <div class="text-3xl mb-2">⭐</div>
                        <div class="text-2xl font-bold text-gray-900 mb-1">{{ number_format($history->max('score'), 0) }}</div>
                        <div class="text-xs text-gray-600">Dari semua percobaan</div>
                        <div class="text-xs text-gray-500 mt-1">Skor Terbaik</div>
                    </div>

                </div>

                <!-- Score Breakdown -->
                @if($latestResult->score_breakdown && is_array($latestResult->score_breakdown) && count($latestResult->score_breakdown) > 0)
                <div class="px-8 py-6 bg-gray-50 border-t border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4 uppercase tracking-wide">Rincian Skor</h3>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($latestResult->score_breakdown as $subject => $data)
                        <div class="bg-white rounded-lg p-4 border border-gray-200">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">{{ $subject }}</span>
                                <span class="text-xl font-bold gradient-text">{{ $data['score'] ?? 0 }}</span>
                            </div>
                            @if(isset($data['correct']) && isset($data['total']))
                            <div class="mt-2 flex items-center justify-between text-xs text-gray-500">
                                <span>{{ $data['correct'] ?? 0 }}/{{ $data['total'] ?? 0 }} benar</span>
                                <span class="font-semibold">
                                    {{ $data['total'] > 0 ? number_format(($data['correct'] / $data['total']) * 100, 0) : 0 }}%
                                </span>
                            </div>
                            @endif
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