<x-app-layout>

    @include('partials.home.header')

    @push('styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .sidebar-link {
            transition: all 0.2s ease;
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }
        .sidebar-active-tailwind {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
    </style>
    @endpush

    <div class="container mx-auto px-6 py-8">
        <div class="flex flex-col md:flex-row min-h-screen">
            
            <!-- Sidebar Navigasi -->
            <aside class="w-full md:w-64 bg-white shadow-sm rounded-xl p-4 mb-6 md:mb-0 md:mr-6 flex-shrink-0 self-start sticky top-24">
                <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4 px-3">Menu Navigasi</h2>
                <nav class="space-y-1">
                    
                    <a href="{{ route('user.dashboard') }}" 
                       class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('user.dashboard') ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
                        <span class="w-5 h-5 text-base">📚</span>
                        <span class="font-medium text-sm">Paket Belajar Saya</span>
                    </a>

                    @if($showScheduledExamLink)
                        <a href="{{ route('user.dashboard') }}?section=tes-serentak" 
                           class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-lg hover:bg-gray-100 text-gray-700">
                            <span class="w-5 h-5 text-base">🎯</span>
                            <span class="font-medium text-sm">Ujian Online (Token)</span>
                            <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full ml-auto">Live</span>
                        </a>
                    @endif

                    <a href="{{ route('user.history') }}" 
                       class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('user.history') ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
                        <span class="w-5 h-5 text-base">📊</span>
                        <span class="font-medium text-sm">Riwayat Ujian</span>
                    </a>

                    <a href="{{ route('profile.index') }}" 
                       class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('profile.index') ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
                        <span class="w-5 h-5 text-base">👤</span>
                        <span class="font-medium text-sm">Profil Saya</span>
                    </a>

                    <a href="{{ route('logout') }}" 
                       class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-lg hover:bg-red-50 text-red-600"
                       onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                        <span class="w-5 h-5 text-base">🚪</span>
                        <span class="font-medium text-sm">Logout</span>
                    </a>
                    <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>

                </nav>
            </aside>

            <!-- Main Content -->
            <main class="flex-1">
                
                <!-- Header Section -->
                <div class="mb-6">
                    <div class="flex items-center space-x-3 mb-2">
                        <span class="text-3xl">📊</span>
                        <h1 class="text-2xl font-bold text-gray-800">Riwayat Ujian Saya</h1>
                    </div>
                    <p class="text-gray-600">Lihat semua hasil ujian yang pernah Anda kerjakan</p>
                </div>

                <!-- Search & Filter Bar -->
                <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
                    <form action="{{ route('user.history') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1">
                            <div class="relative">
                                <input type="text" 
                                       name="search" 
                                       value="{{ $search ?? '' }}"
                                       placeholder="Cari berdasarkan judul ujian..." 
                                       class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <span class="absolute left-3 top-3 text-gray-400">🔍</span>
                            </div>
                        </div>
                        
                        @if(isset($sortBy) && isset($sortDirection))
                            <input type="hidden" name="sort_by" value="{{ $sortBy }}">
                            <input type="hidden" name="sort_direction" value="{{ $sortDirection }}">
                        @endif
                        
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Cari
                        </button>

                        @if($search)
                            <a href="{{ route('user.history') }}" class="bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-300 transition-colors font-medium text-center">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Statistics Cards -->
                <div class="grid md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <span class="text-2xl">📝</span>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-gray-800">{{ $testHistory->total() }}</div>
                                <div class="text-sm text-gray-600">Total Ujian</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <span class="text-2xl">✅</span>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-gray-800">
                                    {{ $testHistory->where('status', 'completed')->count() }}
                                </div>
                                <div class="text-sm text-gray-600">Selesai</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <span class="text-2xl">📈</span>
                            </div>
                            <div>
                                @php
                                    $completedTests = $testHistory->whereIn('status', ['completed', 'timeout']);
                                    $avgScore = $completedTests->count() > 0 ? $completedTests->avg('score') : 0;
                                @endphp
                                <div class="text-2xl font-bold text-gray-800">{{ number_format($avgScore, 0) }}</div>
                                <div class="text-sm text-gray-600">Rata-rata Skor</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Results List -->
                <div class="space-y-4">
                    @forelse($testHistory as $result)
                        <div class="bg-white rounded-xl shadow-sm overflow-hidden card-hover">
                            <div class="p-5">
                                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                                    
                                    <!-- Left: Exam Info -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center space-x-3 mb-2">
                                            <h3 class="text-lg font-bold text-gray-800 truncate">
                                                {{ $result->exam->title ?? 'Ujian Dihapus' }}
                                            </h3>
                                            
                                            @if($result->scheduled_exam_id)
                                                <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-1 rounded-full whitespace-nowrap">
                                                    Tes Serentak
                                                </span>
                                            @else
                                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-1 rounded-full whitespace-nowrap">
                                                    Paket Mandiri
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600">
                                            <div class="flex items-center space-x-2">
                                                <span>📅</span>
                                                <span>{{ $result->created_at->format('d M Y, H:i') }}</span>
                                            </div>
                                            
                                            <div class="flex items-center space-x-2">
                                                <span>
                                                    @if($result->status == 'completed')
                                                        ✅
                                                    @elseif($result->status == 'timeout')
                                                        ⏰
                                                    @else
                                                        🔄
                                                    @endif
                                                </span>
                                                <span class="font-medium
                                                    @if($result->status == 'completed') text-green-600
                                                    @elseif($result->status == 'timeout') text-orange-600
                                                    @else text-blue-600 @endif">
                                                    {{ ucwords(str_replace('_', ' ', $result->status)) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Center: Score -->
                                    <div class="flex items-center space-x-6">
                                        @if($result->status == 'completed' || $result->status == 'timeout')
                                            <div class="text-center">
                                                <div class="text-xs text-gray-500 mb-1">Skor Akhir</div>
                                                <div class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                                                    {{ number_format($result->score, 0) }}
                                                </div>
                                            </div>
                                        @else
                                            <div class="text-center">
                                                <div class="text-xs text-gray-500 mb-1">Status</div>
                                                <div class="text-sm font-semibold text-gray-600">
                                                    Belum Selesai
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Right: Action Button -->
                                    <div class="flex-shrink-0">
                                        @if($result->status == 'completed' || $result->status == 'timeout')
                                            <a href="{{ route('tryout.pembahasan', $result->id) }}" 
                                               class="inline-flex items-center space-x-2 bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                                                <span>👁️</span>
                                                <span>Lihat Pembahasan</span>
                                            </a>
                                        @else
                                            <a href="{{ route('tryout.page', $result->id) }}" 
                                               class="inline-flex items-center space-x-2 bg-orange-500 text-white px-5 py-2.5 rounded-lg hover:bg-orange-600 transition-colors font-medium">
                                                <span>▶️</span>
                                                <span>Lanjutkan</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- Score Breakdown (if available) -->
                                @if(($result->status == 'completed' || $result->status == 'timeout') && $result->score_breakdown && is_array($result->score_breakdown) && count($result->score_breakdown) > 0)
                                    <div class="mt-4 pt-4 border-t border-gray-100">
                                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                                            @foreach($result->score_breakdown as $subject => $data)
                                                <div class="bg-gray-50 rounded-lg p-3 text-center">
                                                    <div class="text-xs text-gray-600 mb-1">{{ $subject }}</div>
                                                    <div class="text-lg font-bold text-blue-600">{{ $data['score'] ?? 0 }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                            <span class="text-6xl mb-4 block">📊</span>
                            @if($search)
                                <h3 class="text-xl font-bold text-gray-800 mb-2">Tidak Ada Hasil</h3>
                                <p class="text-gray-600 mb-6">Tidak ada ujian yang cocok dengan pencarian "{{ $search }}"</p>
                                <a href="{{ route('user.history') }}" class="bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition-colors font-semibold inline-block">
                                    Lihat Semua Riwayat
                                </a>
                            @else
                                <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Riwayat</h3>
                                <p class="text-gray-600 mb-6">Anda belum pernah mengerjakan ujian. Mulai belajar sekarang!</p>
                                <a href="{{ route('user.dashboard') }}" class="bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition-colors font-semibold inline-block">
                                    Lihat Paket Belajar
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($testHistory->hasPages())
                    <div class="mt-8">
                        {{ $testHistory->links() }}
                    </div>
                @endif

            </main>
        </div>
    </div>

    @include('partials.home.footer')

</x-app-layout>