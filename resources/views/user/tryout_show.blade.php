<x-app-layout>

    @include('partials.home.header')

    @push('styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            box-sizing: border-box; 
            font-family: 'Inter', sans-serif;
            background-color: #e5e7eb;
        }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .sidebar-link { transition: all 0.2s ease; padding-top: 0.5rem; padding-bottom: 0.5rem; }
        .sidebar-active-tailwind { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4); }
        .tab-button { transition: all 0.3s ease; }
        .tab-button.active { border-color: #3b82f6; color: #3b82f6; background-color: #eff6ff; }
        .card-enhanced {
            background: white;
            border: 2px solid #e5e7eb;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .card-enhanced:hover {
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
        }
    </style>
    @endpush

    <div class="container mx-auto px-6 py-8">
        <div class="flex flex-col md:flex-row">
            
                    <aside class="w-full md:w-64 bg-white shadow-lg rounded-xl p-3 mb-6 md:mb-0 md:mr-6 border-2 border-gray-200 card-enhanced self-start">
                <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3 px-2">Menu Navigasi</h2>
                <nav class="space-y-0.5">
                    <a href="{{ route('user.dashboard') }}" 
                       class="sidebar-link flex items-center space-x-3 px-2 py-2 rounded-lg 
                              {{ (request()->routeIs('user.dashboard') || request()->routeIs('user.package.show') || request()->routeIs('user.tryout.show')) ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
                        {{-- (REVISI) Kita tandai aktif juga jika sedang di 'user.tryout.show' --}}
                        <span class="w-5 h-5 text-base">📚</span>
                        <span class="font-medium text-sm">Paket Belajar Saya</span>
                    </a>
                    @if($showScheduledExamLink)
                        <a href="{{ route('scheduled_exam.entry') }}" 
                           class="sidebar-link flex items-center space-x-3 px-2 py-2 rounded-lg 
                                  {{ request()->routeIs('scheduled_exam.entry') ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
                            <span class="w-5 h-5 text-base">🎯</span>
                            <span class="font-medium text-sm">Ujian Online (Token)</span>
                            <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full ml-auto">Live</span>
                        </a>
                    @endif
                    <a href="{{ route('user.history') }}" 
                       class="sidebar-link flex items-center space-x-3 px-2 py-2 rounded-lg 
                              {{ request()->routeIs('user.history') ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
                        <span class="w-5 h-5 text-base">📊</span>
                        <span class="font-medium text-sm">Riwayat Ujian</span>
                    </a>
                    <a href="{{ route('profile.index') }}" 
                       class="sidebar-link flex items-center space-x-3 px-2 py-2 rounded-lg 
                              {{ request()->routeIs('profile.index') ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
                        <span class="w-5 h-5 text-base">👤</span>
                        <span class="font-medium text-sm">Profil Saya</span>
                    </a>
                    <a href="{{ route('logout') }}" 
                       class="sidebar-link flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-red-50 text-red-600"
                       onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                        <span class="w-5 h-5 text-base">🚪</span>
                        <span class="font-medium text-sm">Logout</span>
                    </a>
                    <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                </nav>
            </aside>

            <main class="flex-1">
                
                <div class="flex items-center mb-6">
                    {{-- (REVISI) Tombol kembali ini mengarah ke user.package.show, TAPI butuh $package->id --}}
                    {{-- Kita asumsikan $exam->packages->first() adalah paketnya --}}
                    <a href="{{ $exam->packages->first() ? route('user.package.show', $exam->packages->first()->id) : route('user.dashboard') }}" 
                       class="p-2 rounded-full bg-white shadow-md border-2 border-gray-200 text-gray-600 hover:bg-gray-50 mr-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800 mb-1">{{ $exam->title }}</h1>
                        <p class="text-gray-600">{{ $exam->duration }} Menit • {{ $exam->questions_count }} Soal</p>
                    </div>
                </div>

                {{-- Alert Sukses --}}
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 shadow-sm" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-sm" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                {{-- TAMPILAN JIKA USER SUDAH PERNAH MENGERJAKAN --}}
                @if($latestAttempt)
                    
                    <div class="bg-white rounded-xl shadow-lg border-2 border-gray-200 mb-6 card-enhanced">
                        <div class="p-6">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                <div class="mb-4 md:mb-0 text-center md:text-left">
                                    <h6 class="text-gray-500 uppercase text-sm tracking-wider">Nilai Terbaru Anda</h6>
                                    <div class="text-6xl font-bold text-blue-600">{{ number_format($latestAttempt->score, 0) }}</div>
                                </div>
                                <div class="flex flex-col sm:flex-row gap-3">
                                    <a href="{{ route('tryout.pembahasan', $latestAttempt->id) }}" class="w-full sm:w-auto text-center bg-blue-100 text-blue-700 py-3 px-5 rounded-lg hover:bg-blue-200 transition-colors font-semibold">
                                        Lihat Pembahasan
                                    </a>
                                    <a href="{{ route('tryout.ranking', $exam->id) }}" class="w-full sm:w-auto text-center bg-blue-100 text-blue-700 py-3 px-5 rounded-lg hover:bg-blue-200 transition-colors font-semibold">
                                        Lihat Ranking
                                    </a>
                                    <form action="{{ route('tryout.start', $exam->id) }}" method="POST" class="w-full sm:w-auto">
                                        @csrf
                                        <button type="submit" class="w-full text-center bg-blue-600 text-white py-3 px-5 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                                            Ulangi Ujian
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-gray-800 mt-8 mb-4">Riwayat Pengerjaan</h3>
                    <div x-data="{ tab: 'terbaru' }">
                        <div class="flex border-b border-gray-200 mb-4">
                            <button @click="tab = 'terbaru'" :class="{ 'active border-b-2 font-semibold text-blue-600 border-blue-600': tab === 'terbaru' }" class="tab-button px-6 py-3 text-gray-500 hover:text-gray-800">
                                Nilai Terbaru
                            </button>
                            @if($firstAttempt && $latestAttempt->id != $firstAttempt->id)
                            <button @click="tab = 'pertama'" :class="{ 'active border-b-2 font-semibold text-blue-600 border-blue-600': tab === 'pertama' }" class="tab-button px-6 py-3 text-gray-500 hover:text-gray-800">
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
                    
                    <div class="bg-white rounded-xl shadow-lg border-2 border-gray-200 mb-6 card-enhanced">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-4">Persiapan Tryout</h3>
                            <ul class="space-y-3 text-gray-700">
                                <li class="flex items-center"><span class="w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs mr-3">✓</span> Pastikan mengerjakan di waktu senggang dan tempat kondusif.</li>
                                <li class="flex items-center"><span class="w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs mr-3">✓</span> Pastikan jaringan internet stabil.</li>
                                <li class="flex items-center"><span class="w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs mr-3">✓</span> Siapkan alat tulis dan kertas buram jika diperlukan.</li>
                                <li class="flex items-center"><span class="w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs mr-3">✓</span> Jangan berpindah device (HP/Laptop) selama pengerjaan.</li>
                                <li class="flex items-center"><span class="w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs mr-3">✓</span> Pastikan klik tombol <b>Akhiri Ujian</b> jika sudah selesai.</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="text-center mt-6">
                        <form action="{{ route('tryout.start', $exam->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-blue-600 text-white py-4 px-8 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg">
                                Mulai Kerjakan
                            </button>
                        </form>
                    </div>

                @endif
            </main>
        </div>
    </div>

    @include('partials.home.footer')

</x-app-layout>