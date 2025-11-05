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
        }
        .sidebar-active-tailwind {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .sidebar-link {
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }
    </style>
    @endpush

    <div class="container mx-auto px-6 py-8">
        <div class="flex flex-col md:flex-row min-h-screen">
            
            <aside class="w-full md:w-64 bg-white shadow-sm rounded-xl p-4 mb-6 md:mb-0 md:mr-6 flex-shrink-0 self-start sticky top-24">
                <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4 px-3">Menu Navigasi</h2>
                <nav class="space-y-1">
                    
                    <a href="{{ route('user.dashboard') }}" 
                       class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-lg 
                              {{ request()->routeIs('user.dashboard') || request()->routeIs('user.package.show') ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
                        {{-- (REVISI) Kita tandai aktif juga jika sedang di 'user.package.show' --}}
                        <span class="w-5 h-5 text-base">📚</span>
                        <span class="font-medium text-sm">Paket Belajar Saya</span>
                    </a>

                    @if($showScheduledExamLink)
                        <a href="{{ route('scheduled_exam.entry') }}" 
                           class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-lg 
                                  {{ request()->routeIs('scheduled_exam.entry') ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
                            <span class="w-5 h-5 text-base">🎯</span>
                            <span class="font-medium text-sm">Ujian Online (Token)</span>
                            <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full ml-auto">Live</span>
                        </a>
                    @endif

                    <a href="{{ route('user.history') }}" 
                       class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-lg 
                              {{ request()->routeIs('user.history') ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
                        <span class="w-5 h-5 text-base">📊</span>
                        <span class="font-medium text-sm">Riwayat Ujian</span>
                    </a>

                    <a href="{{ route('profile.index') }}" 
                       class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-lg 
                              {{ request()->routeIs('profile.index') ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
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

            <main class="flex-1">
                <div id="paket-content" class="content-section">
                    
                    <a href="{{ route('user.dashboard') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-blue-600 mb-4 transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        Kembali ke Paket Saya
                    </a>

                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $package->title }}</h1>
                        <p class="text-gray-600">{{ $package->short_description }}</p>
                    </div>

                    <div class="space-y-4">
                        
                        @forelse($package->exams as $exam)
                            <div class="bg-white rounded-xl shadow-sm overflow-hidden card-hover p-4">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4">
                                    
                                    <div class="flex-shrink-0 w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-4 sm:mb-0">
                                        <span class="text-3xl text-blue-600">🎯</span>
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-bold text-gray-800 truncate">{{ $exam->title }}</h3>
                                        <div class="text-sm text-gray-500 mt-1 flex flex-wrap gap-x-4 gap-y-1">
                                            <span>
                                                <span class="font-medium">Durasi:</span> {{ $exam->duration }} Menit
                                            </span>
                                            <span>
                                                <span class="font-medium">Soal:</span> {{ $exam->questions->count() }}
                                            </span>
                                            {{-- Anda bisa tambahkan Kategori Ujian jika ada relasinya --}}
                                        </div>
                                    </div>

                                    <div class="flex-shrink-0 w-full sm:w-auto mt-4 sm:mt-0">
                                        <a href="{{ route('user.tryout.show', $exam->id) }}" class="w-full sm:w-auto block text-center bg-blue-600 text-white py-2.5 px-6 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-sm">
                                            Lihat Ujian
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white rounded-xl shadow-sm p-8 text-center">
                                <span class="text-6xl mb-4 block">😢</span>
                                <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Ujian</h3>
                                <p class="text-gray-600">Admin belum menambahkan ujian (tryout) ke dalam paket ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </main>
        </div>
    </div>

    @include('partials.home.footer')

</x-app-layout>