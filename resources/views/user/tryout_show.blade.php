<x-app-layout>

    @include('partials.home.header')

    <section class="py-8 bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row gap-6">
            
            <!-- Sidebar Navigasi -->
            <aside class="w-full md:w-64 flex-shrink-0 self-start sticky top-24">
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mr-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </div>
                        <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Menu Dashboard</h2>
                    </div>
                    <nav class="space-y-2">
                        <a href="{{ route('user.dashboard') }}" 
                           class="group flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 {{ (request()->routeIs('user.dashboard') || request()->routeIs('user.package.show') || request()->routeIs('user.tryout.show')) ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 text-gray-700' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span class="font-semibold text-sm">Paket Belajar</span>
                        </a>

                        @if($showScheduledExamLink)
                            <a href="{{ route('user.dashboard') }}?section=tes-serentak" 
                               class="group flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 text-gray-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="font-semibold text-sm flex-1">Ujian Online</span>
                                <span class="bg-blue-500 text-white text-xs font-bold px-2 py-1 rounded-full animate-pulse shadow-lg">Live</span>
                            </a>
                        @endif

                        <a href="{{ route('user.history') }}" 
                           class="group flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('user.history') ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 text-gray-700' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span class="font-semibold text-sm">Riwayat Ujian</span>
                        </a>

                        <a href="{{ route('profile.index') }}" 
                           class="group flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('profile.index') ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 text-gray-700' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="font-semibold text-sm">Profil Saya</span>
                        </a>

                        <div class="border-t-2 border-gray-100 my-3"></div>

                        <a href="{{ route('logout') }}" 
                           class="group flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 hover:bg-gradient-to-r hover:from-red-50 hover:to-pink-50 text-red-600"
                           onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span class="font-semibold text-sm">Logout</span>
                        </a>
                        <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1">
                
                <!-- Exam Header -->
                <div class="bg-white rounded-2xl shadow-lg p-8 mb-6 border border-gray-100">
                    <div class="flex items-start space-x-4">
                        <a href="{{ $exam->packages->first() ? route('user.package.show', $exam->packages->first()->id) : route('user.dashboard') }}" 
                           class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center hover:from-gray-200 hover:to-gray-300 transition-all duration-200 group">
                            <svg class="w-6 h-6 text-gray-600 group-hover:text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <div class="flex-1">
                            <h1 class="text-3xl font-bold text-gray-900 mb-3">{{ $exam->title }}</h1>
                            <div class="flex flex-wrap gap-4 text-gray-600">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="font-semibold">{{ $exam->duration }} Menit</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span class="font-semibold">{{ $exam->questions_count }} Soal</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Alert Sukses --}}
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 p-4 mb-6 rounded-xl shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-green-800 font-semibold">{{ session('success') }}</p>
                            </div>
                            <button @click="show = false" class="text-green-600 hover:text-green-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif
                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-500 p-4 mb-6 rounded-xl shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-red-800 font-semibold">{{ session('error') }}</p>
                            </div>
                            <button @click="show = false" class="text-red-600 hover:text-red-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif

                {{-- TAMPILAN JIKA USER SUDAH PERNAH MENGERJAKAN --}}
                @if($latestAttempt)
                    
                    <!-- Score Card -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 mb-6 overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-6">
                            <h3 class="text-white text-lg font-semibold mb-1">Nilai Terbaru Anda</h3>
                            <p class="text-indigo-100 text-sm">Hasil ujian terakhir yang telah Anda kerjakan</p>
                        </div>
                        <div class="p-8">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                                <div class="text-center md:text-left">
                                    <div class="inline-flex items-center justify-center w-32 h-32 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-full shadow-2xl mb-3">
                                        <span class="text-5xl font-bold text-white">{{ number_format($latestAttempt->score, 0) }}</span>
                                    </div>
                                    <p class="text-gray-600 text-sm">Dari 100 poin maksimal</p>
                                </div>
                                <div class="flex flex-col gap-3">
                                    <a href="{{ route('tryout.pembahasan', $latestAttempt->id) }}" 
                                       class="flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-50 to-indigo-50 text-indigo-700 font-bold rounded-xl hover:from-blue-100 hover:to-indigo-100 transition-all duration-200 border-2 border-indigo-200">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        Lihat Pembahasan
                                    </a>
                                    <a href="{{ route('tryout.ranking', $exam->id) }}" 
                                       class="flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-50 to-indigo-50 text-indigo-700 font-bold rounded-xl hover:from-blue-100 hover:to-indigo-100 transition-all duration-200 border-2 border-indigo-200">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                        </svg>
                                        Lihat Ranking
                                    </a>
                                    <form action="{{ route('tryout.start', $exam->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full flex items-center justify-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl hover:from-indigo-700 hover:to-purple-700 hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                            </svg>
                                            Ulangi Ujian
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- History Tabs -->
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Riwayat Pengerjaan</h3>
                    <div x-data="{ tab: 'terbaru' }">
                        <div class="bg-white rounded-2xl shadow-lg p-2 mb-6 inline-flex gap-2 border border-gray-100">
                            <button @click="tab = 'terbaru'" 
                                    :class="{ 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-md': tab === 'terbaru' }" 
                                    class="px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-200"
                                    :class="tab !== 'terbaru' ? 'text-gray-600 hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50' : ''">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Nilai Terbaru
                            </button>
                            @if($firstAttempt && $latestAttempt->id != $firstAttempt->id)
                            <button @click="tab = 'pertama'" 
                                    :class="{ 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-md': tab === 'pertama' }" 
                                    class="px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-200"
                                    :class="tab !== 'pertama' ? 'text-gray-600 hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50' : ''">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                Nilai Pertama
                            </button>
                            @endif
                        </div>
                        
                        <div x-show="tab === 'terbaru'">
                            @include('user.partials.score_card', ['title' => 'Nilai Terbaru', 'attempt' => $latestAttempt])
                        </div>
                        
                        @if($firstAttempt && $latestAttempt->id != $firstAttempt->id)
                        <div x-show="tab === 'pertama'" style="display: none;">
                             @include('user.partials.score_card', ['title' => 'Nilai Pertama', 'attempt' => $firstAttempt])
                        </div>
                        @endif
                    </div>

                {{-- TAMPILAN JIKA USER BELUM PERNAH MENGERJAKAN --}}
                @else
                    
                    <!-- Preparation Card -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden mb-8">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-white text-xl font-bold">Persiapan Tryout</h3>
                                    <p class="text-indigo-100 text-sm">Pastikan Anda siap sebelum memulai</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-8">
                            <ul class="space-y-4">
                                <li class="flex items-start">
                                    <div class="flex-shrink-0 w-6 h-6 bg-gradient-to-br from-green-500 to-emerald-500 text-white rounded-full flex items-center justify-center mr-3 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-700 flex-1">Pastikan mengerjakan di waktu senggang dan tempat kondusif.</p>
                                </li>
                                <li class="flex items-start">
                                    <div class="flex-shrink-0 w-6 h-6 bg-gradient-to-br from-green-500 to-emerald-500 text-white rounded-full flex items-center justify-center mr-3 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-700 flex-1">Pastikan jaringan internet stabil.</p>
                                </li>
                                <li class="flex items-start">
                                    <div class="flex-shrink-0 w-6 h-6 bg-gradient-to-br from-green-500 to-emerald-500 text-white rounded-full flex items-center justify-center mr-3 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-700 flex-1">Siapkan alat tulis dan kertas buram jika diperlukan.</p>
                                </li>
                                <li class="flex items-start">
                                    <div class="flex-shrink-0 w-6 h-6 bg-gradient-to-br from-green-500 to-emerald-500 text-white rounded-full flex items-center justify-center mr-3 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-700 flex-1">Jangan berpindah device (HP/Laptop) selama pengerjaan.</p>
                                </li>
                                <li class="flex items-start">
                                    <div class="flex-shrink-0 w-6 h-6 bg-gradient-to-br from-green-500 to-emerald-500 text-white rounded-full flex items-center justify-center mr-3 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-700 flex-1">Pastikan klik tombol <span class="font-bold text-indigo-600">Akhiri Ujian</span> jika sudah selesai.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Start Button -->
                    <div class="text-center">
                        <form action="{{ route('tryout.start', $exam->id) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="inline-flex items-center px-10 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold text-lg rounded-xl hover:from-indigo-700 hover:to-purple-700 hover:shadow-2xl transform hover:scale-105 transition-all duration-200 shadow-lg">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Mulai Kerjakan Sekarang
                            </button>
                        </form>
                    </div>

                @endif
            </main>
        </div>
    </div>
    </section>

    @include('partials.home.footer')

</x-app-layout>