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
        .content-section {
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }
        .content-section.active {
            display: block;
            opacity: 1;
        }
    </style>
    @endpush

    <div class="container mx-auto px-6 py-8">
        <div class="flex flex-col md:flex-row min-h-screen">
            
            <aside class="w-full md:w-64 bg-white shadow-sm rounded-xl p-4 mb-6 md:mb-0 md:mr-6 flex-shrink-0 self-start sticky top-24">
                <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4 px-3">Menu Navigasi</h2>
                <nav class="space-y-1">
                    
                    <a href="#" data-section="paket" 
                       class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ !request()->has('section') || request()->get('section') == 'paket' ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
                        <span class="w-5 h-5 text-base">📚</span>
                        <span class="font-medium text-sm">Paket Belajar Saya</span>
                    </a>

                    @if($showScheduledExamLink)
                        <a href="#" data-section="tes-serentak" 
                           class="sidebar-link flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->get('section') == 'tes-serentak' ? 'sidebar-active-tailwind' : 'hover:bg-gray-100 text-gray-700' }}">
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

            <main class="flex-1">
                
                <!-- SECTION: PAKET BELAJAR SAYA -->
                <div id="paket-content" class="content-section {{ !request()->has('section') || request()->get('section') == 'paket' ? 'active' : '' }}">
                    <div class="mb-6">
                        <div class="flex items-center space-x-3 mb-2">
                            <span class="text-3xl">📚</span>
                            <h1 class="text-2xl font-bold text-gray-800">Paket Belajar Saya</h1>
                        </div>
                        <p class="text-gray-600">Kelola dan akses semua paket belajar yang sudah Anda beli</p>
                    </div>

                    <div class="grid md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <span class="text-2xl">📚</span>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-gray-800">{{ $myPackages->count() }}</div>
                                    <div class="text-sm text-gray-600">Paket Aktif</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <span class="text-2xl">✅</span>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-gray-800">-</div>
                                    <div class="text-sm text-gray-600">Progress Rata-rata</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                    <span class="text-2xl">⏰</span>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-gray-800">-</div>
                                    <div class="text-sm text-gray-600">Hari Tersisa</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @forelse($myPackages as $package)
                            @php
                                $expires_at = $package->pivot->expires_at;
                                $isExpired = $expires_at && \Carbon\Carbon::parse($expires_at)->isPast();
                                $daysRemaining = $expires_at ? ceil(\Carbon\Carbon::now()->floatDiffInDays($expires_at, false)) : null;
                            @endphp

                            <div class="bg-white rounded-xl shadow-sm overflow-hidden card-hover p-4">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4">
                                    
                                    <div class="flex-shrink-0 w-full sm:w-32 h-32 sm:h-20 mb-4 sm:mb-0">
                                        <img src="{{ $package->thumbnail ? asset('storage/' . $package->thumbnail) : 'https://via.placeholder.com/150' }}" 
                                             alt="{{ $package->title }}" class="w-full h-full object-cover rounded-lg">
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center space-x-3 mb-1">
                                            <h3 class="text-lg font-bold text-gray-800 truncate">{{ $package->title }}</h3>
                                            @if($isExpired)
                                                <span class="bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded-full">Expired</span>
                                            @else
                                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">Aktif</span>
                                            @endif
                                        </div>
                                        <p class="text-sm text-gray-500 mb-2 truncate">{{ $package->short_description }}</p>
                                        <div class="text-xs text-gray-600">
                                            <span class="font-medium">Total Ujian:</span> {{ $package->exams->count() }} | 
                                            <span class="font-medium">Berlaku hingga:</span>
                                            @if($isExpired)
                                                {{ \Carbon\Carbon::parse($expires_at)->format('d M Y') }}
                                            @elseif($daysRemaining !== null)
                                                {{ \Carbon\Carbon::parse($expires_at)->format('d M Y') }} ({{ $daysRemaining }} hari lagi)
                                            @else
                                                Selamanya
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex-shrink-0 w-full sm:w-auto mt-4 sm:mt-0">
                                        @if($isExpired)
                                            <a href="{{ route('packages.show', $package->slug) }}" class="w-full sm:w-auto block text-center bg-gray-400 text-white py-2.5 px-5 rounded-lg font-semibold text-sm">
                                                Beli Lagi
                                            </a>
                                        @else
                                            <a href="{{ route('user.package.show', $package->id) }}" class="w-full sm:w-auto block text-center bg-blue-600 text-white py-2.5 px-5 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-sm">
                                                Buka Paket
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white rounded-xl shadow-sm p-8 text-center">
                                <span class="text-6xl mb-4 block">📦</span>
                                <h3 class="text-xl font-bold text-gray-800 mb-2">Anda Belum Memiliki Paket</h3>
                                <p class="text-gray-600 mb-6">Semua paket yang Anda beli akan muncul di sini.</p>
                                <a href="{{ route('packages.index.public') }}" class="bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                                    Lihat Daftar Paket
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- SECTION: TES SERENTAK (TOKEN) -->
                @if($showScheduledExamLink)
                <div id="tes-serentak-content" class="content-section {{ request()->get('section') == 'tes-serentak' ? 'active' : '' }}">
                    <div class="mb-6">
                        <div class="flex items-center space-x-3 mb-2">
                            <span class="text-3xl">🎯</span>
                            <h1 class="text-2xl font-bold text-gray-800">Ujian Online (Token) Live</h1>
                        </div>
                        <p class="text-gray-600">Ikuti ujian online dengan sistem token live</p>
                    </div>

                    <!-- Hero Section -->
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl shadow-lg p-8 mb-8 text-white">
                        <div class="flex flex-col md:flex-row items-center justify-between">
                            <div class="mb-6 md:mb-0 flex-1">
                                <h2 class="text-3xl font-bold mb-3">Dashboard Ujian Online</h2>
                                <p class="text-blue-100 text-lg mb-3">Sistem ujian online menggunakan token yang akan diberikan melalui grup peserta tes bimbel. Ujian dapat dilakukan secara online baik tatap muka maupun via daring.</p>
                                <div class="bg-white/20 backdrop-blur-sm rounded-lg p-3 inline-block">
                                    <p class="text-sm text-white">
                                        <span class="font-bold">ℹ️ Info:</span> Fitur ini terpisah dari paket belajar. Token ujian diberikan langsung oleh instruktur untuk sesi ujian khusus.
                                    </p>
                                </div>
                            </div>
                            <div class="bg-white/20 backdrop-blur-sm rounded-full p-8 flex-shrink-0">
                                <span class="text-6xl">🎯</span>
                            </div>
                        </div>
                    </div>

                    <!-- Info Cards -->
                    <div class="grid md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span class="text-2xl">📱</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-2">Token Via Grup</h3>
                                    <p class="text-sm text-gray-600">Token ujian diberikan oleh instruktur melalui grup peserta tes bimbel WhatsApp/Telegram</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span class="text-2xl">🌐</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-2">Online & Tatap Muka</h3>
                                    <p class="text-sm text-gray-600">Ujian dapat dilakukan secara daring atau tatap muka sesuai jadwal</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-500">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span class="text-2xl">⏰</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-2">Waktu Terbatas</h3>
                                    <p class="text-sm text-gray-600">Setiap ujian memiliki batas waktu tertentu sesuai jadwal sesi</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Token Entry Form -->
                    <div class="bg-white rounded-xl shadow-lg p-8">
                        <div class="max-w-2xl mx-auto">
                            <div class="text-center mb-8">
                                <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-100 rounded-full mb-4">
                                    <span class="text-4xl">🔐</span>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-800 mb-2">Masukkan Token Ujian</h2>
                                <p class="text-gray-600">Token ujian diberikan oleh instruktur sebelum sesi ujian dimulai</p>
                            </div>

                            @if(session('error'))
                                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                                    <div class="flex items-center">
                                        <span class="text-red-500 text-xl mr-3">⚠️</span>
                                        <p class="text-red-700">{{ session('error') }}</p>
                                    </div>
                                </div>
                            @endif

                            @if(session('warning'))
                                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded">
                                    <div class="flex items-center">
                                        <span class="text-yellow-500 text-xl mr-3">⚠️</span>
                                        <p class="text-yellow-700">{{ session('warning') }}</p>
                                    </div>
                                </div>
                            @endif

                            <form action="{{ route('scheduled_exam.verify') }}" method="POST" class="space-y-6">
                                @csrf
                                <div>
                                    <label for="token" class="block text-sm font-medium text-gray-700 mb-2">Token Ujian</label>
                                    <input type="text"
                                           class="w-full px-4 py-4 text-center text-2xl font-bold uppercase tracking-widest border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('token') border-red-500 @enderror"
                                           id="token" name="token"
                                           value="{{ old('token', session('attempted_token')) }}"
                                           maxlength="6"
                                           placeholder="XXXXXX"
                                           required>
                                    @error('token')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white py-4 px-6 rounded-lg font-bold text-lg shadow-lg transition-all transform hover:scale-105">
                                    🚀 Mulai Ujian Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif

            </main>
        </div>
    </div>

    @include('partials.home.footer')

    <script>
        // Script untuk switching section dengan scroll ke atas
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('.sidebar-link[data-section]');
            const contentSections = document.querySelectorAll('.content-section');

            sidebarLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetSection = this.getAttribute('data-section');
                    
                    // Remove active class from all links
                    sidebarLinks.forEach(l => {
                        l.classList.remove('sidebar-active-tailwind');
                        l.classList.add('hover:bg-gray-100', 'text-gray-700');
                    });
                    
                    // Add active class to clicked link
                    this.classList.add('sidebar-active-tailwind');
                    this.classList.remove('hover:bg-gray-100', 'text-gray-700');
                    
                    // Hide all content sections dengan animasi fade
                    contentSections.forEach(section => {
                        section.style.display = 'none';
                        section.classList.remove('active');
                    });
                    
                    // Show target section dengan animasi fade
                    const targetElement = document.getElementById(targetSection + '-content');
                    targetElement.style.display = 'block';
                    targetElement.classList.add('active');
                    
                    // Scroll ke atas konten
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                    
                    // Update URL without reload
                    const newUrl = new URL(window.location);
                    newUrl.searchParams.set('section', targetSection);
                    history.pushState(null, '', newUrl);
                });
            });

            // Handle browser back/forward button
            window.addEventListener('popstate', function() {
                const urlParams = new URLSearchParams(window.location.search);
                const section = urlParams.get('section') || 'paket';
                
                // Trigger click pada menu yang sesuai
                const targetLink = document.querySelector(`.sidebar-link[data-section="${section}"]`);
                if (targetLink) {
                    targetLink.click();
                }
            });

            // Set initial state based on URL
            const urlParams = new URLSearchParams(window.location.search);
            const initialSection = urlParams.get('section') || 'paket';
            if (initialSection) {
                const targetLink = document.querySelector(`.sidebar-link[data-section="${initialSection}"]`);
                if (targetLink) {
                    // Simulate click to activate the section
                    targetLink.click();
                }
            }
        });
    </script>

</x-app-layout>