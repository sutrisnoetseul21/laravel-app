<x-app-layout>

    <style>
        .content-section {
            display: none;
        }
        .content-section.active {
            display: block;
        }
    </style>

    @include('partials.home.header')

    <div class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen py-8">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row gap-6">
                
                <!-- Sidebar Navigation -->
                <aside class="w-full md:w-64 bg-white shadow-lg rounded-2xl p-6 flex-shrink-0 self-start sticky top-24 border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mr-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </div>
                        <h2 class="text-lg font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Menu</h2>
                    </div>
                    <nav class="space-y-2">
                        
                        <a href="#" data-section="paket" 
                           class="sidebar-link group flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 {{ !request()->has('section') || request()->get('section') == 'paket' ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 text-gray-700' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span class="font-semibold text-sm">Paket Belajar</span>
                        </a>

                        @if($showScheduledExamLink)
                            <a href="#" data-section="tes-serentak" 
                               class="sidebar-link group flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->get('section') == 'tes-serentak' ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 text-gray-700' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="font-semibold text-sm flex-1">Ujian Online</span>
                                <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full animate-pulse">Live</span>
                            </a>
                        @endif

                        <a href="{{ route('user.history') }}" 
                           class="sidebar-link group flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('user.history') ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 text-gray-700' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span class="font-semibold text-sm">Riwayat Ujian</span>
                        </a>

                        <a href="{{ route('profile.index') }}" 
                           class="sidebar-link group flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('profile.index') ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 text-gray-700' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="font-semibold text-sm">Profil Saya</span>
                        </a>

                        <div class="border-t-2 border-gray-100 my-3"></div>

                        <a href="{{ route('logout') }}" 
                           class="sidebar-link group flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 hover:bg-gradient-to-r hover:from-red-50 hover:to-pink-50 text-red-600"
                           onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span class="font-semibold text-sm">Logout</span>
                        </a>
                        <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>

                    </nav>
                </aside>

                <!-- Main Content -->
                <main class="flex-1">
                
                <!-- SECTION: PAKET BELAJAR SAYA -->
                <div id="paket-content" class="content-section {{ !request()->has('section') || request()->get('section') == 'paket' ? 'active' : '' }}">
                    <!-- Header Section -->
                    <div class="mb-8">
                        <div class="flex items-center mb-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-1">Paket Belajar Saya</h1>
                                <p class="text-gray-600 text-lg">Kelola dan akses semua paket belajar yang sudah Anda beli</p>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="grid md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-blue-700 bg-clip-text text-transparent">{{ $myPackages->count() }}</div>
                                    <div class="text-sm text-gray-600 font-medium">Paket Aktif</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-3xl font-bold bg-gradient-to-r from-green-600 to-emerald-700 bg-clip-text text-transparent">-</div>
                                    <div class="text-sm text-gray-600 font-medium">Progress</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-yellow-600 rounded-xl flex items-center justify-center shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-3xl font-bold bg-gradient-to-r from-orange-600 to-yellow-700 bg-clip-text text-transparent">-</div>
                                    <div class="text-sm text-gray-600 font-medium">Hari Tersisa</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Package List -->
                    <div class="space-y-5">
                        @forelse($myPackages as $package)
                            @php
                                $expires_at = $package->pivot->expires_at;
                                $isExpired = $expires_at && \Carbon\Carbon::parse($expires_at)->isPast();
                                $daysRemaining = $expires_at ? ceil(\Carbon\Carbon::now()->floatDiffInDays($expires_at, false)) : null;
                            @endphp

                            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-200 hover:scale-[1.01] border border-gray-100">
                                <div class="p-6">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-6">
                                        
                                        <!-- Thumbnail -->
                                        <div class="flex-shrink-0 w-full sm:w-40 h-40 sm:h-28">
                                            <img src="{{ $package->thumbnail ? asset('storage/' . $package->thumbnail) : 'https://via.placeholder.com/150' }}" 
                                                 alt="{{ $package->title }}" 
                                                 class="w-full h-full object-cover rounded-xl shadow-md border-2 border-gray-100">
                                        </div>

                                        <!-- Package Info -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-start justify-between mb-3">
                                                <div class="flex-1 min-w-0 mr-3">
                                                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $package->title }}</h3>
                                                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $package->short_description }}</p>
                                                </div>
                                                @if($isExpired)
                                                    <span class="flex-shrink-0 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-md">Expired</span>
                                                @else
                                                    <span class="flex-shrink-0 bg-gradient-to-r from-green-500 to-emerald-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-md">Aktif</span>
                                                @endif
                                            </div>
                                            
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-4">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                    <span class="font-semibold">{{ $package->exams->count() }} Ujian</span>
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1.5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                    <span class="font-semibold">
                                                        @if($isExpired)
                                                            Berakhir: {{ \Carbon\Carbon::parse($expires_at)->format('d M Y') }}
                                                        @elseif($daysRemaining !== null)
                                                            {{ \Carbon\Carbon::parse($expires_at)->format('d M Y') }} <span class="text-orange-600">({{ $daysRemaining }} hari lagi)</span>
                                                        @else
                                                            <span class="text-green-600">Selamanya</span>
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Action Button -->
                                            <div>
                                                @if($isExpired)
                                                    <a href="{{ route('packages.show', $package->slug) }}" 
                                                       class="inline-flex items-center bg-gradient-to-r from-gray-500 to-gray-600 text-white py-2.5 px-6 rounded-xl font-bold text-sm shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-200">
                                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                        </svg>
                                                        Beli Lagi
                                                    </a>
                                                @else
                                                    <a href="{{ route('user.package.show', $package->id) }}" 
                                                       class="inline-flex items-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-2.5 px-6 rounded-xl font-bold text-sm shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-200">
                                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                        </svg>
                                                        Buka Paket
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white rounded-2xl shadow-lg p-12 text-center border border-gray-100">
                                <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-800 mb-3">Anda Belum Memiliki Paket</h3>
                                <p class="text-gray-600 mb-8 text-lg">Semua paket yang Anda beli akan muncul di sini.</p>
                                <a href="{{ route('packages.index.public') }}" 
                                   class="inline-flex items-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 px-8 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-200">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    Lihat Daftar Paket
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- SECTION: TES SERENTAK (TOKEN) -->
                @if($showScheduledExamLink)
                <div id="tes-serentak-content" class="content-section {{ request()->get('section') == 'tes-serentak' ? 'active' : '' }}">
                    <!-- Header Section -->
                    <div class="mb-8">
                        <div class="flex items-center mb-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent mb-1">Ujian Online (Token) Live</h1>
                                <p class="text-gray-600 text-lg">Ikuti ujian online dengan sistem token live</p>
                            </div>
                        </div>
                    </div>

                    <!-- Hero Banner -->
                    <div class="bg-gradient-to-r from-green-500 via-emerald-500 to-teal-500 rounded-2xl shadow-xl p-8 mb-8 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-32 -mt-32"></div>
                        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-24 -mb-24"></div>
                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                            <div class="flex-1">
                                <div class="inline-flex items-center bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 mb-4">
                                    <span class="w-2 h-2 bg-red-500 rounded-full mr-2 animate-pulse"></span>
                                    <span class="text-sm font-bold">Live Sekarang</span>
                                </div>
                                <h2 class="text-3xl font-bold mb-3">Dashboard Ujian Online</h2>
                                <p class="text-green-100 text-lg mb-4 leading-relaxed">
                                    Sistem ujian online menggunakan token yang akan diberikan melalui grup peserta tes bimbel. 
                                    Ujian dapat dilakukan secara online baik tatap muka maupun via daring.
                                </p>
                                <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4 inline-block">
                                    <p class="text-sm text-white flex items-start">
                                        <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                        <span><strong>Info:</strong> Fitur ini terpisah dari paket belajar. Token ujian diberikan langsung oleh instruktur untuk sesi ujian khusus.</span>
                                    </p>
                                </div>
                            </div>
                            <div class="flex-shrink-0 bg-white/20 backdrop-blur-sm rounded-2xl p-8 shadow-lg">
                                <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Info Cards -->
                    <div class="grid md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition-shadow duration-200">
                            <div class="flex items-start gap-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-2 text-lg">Token Via Grup</h3>
                                    <p class="text-sm text-gray-600 leading-relaxed">Token ujian diberikan oleh instruktur melalui grup peserta tes bimbel WhatsApp/Telegram</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-shadow duration-200">
                            <div class="flex items-start gap-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-2 text-lg">Online & Tatap Muka</h3>
                                    <p class="text-sm text-gray-600 leading-relaxed">Ujian dapat dilakukan secara daring atau tatap muka sesuai jadwal</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-orange-500 hover:shadow-xl transition-shadow duration-200">
                            <div class="flex items-start gap-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-yellow-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-2 text-lg">Waktu Terbatas</h3>
                                    <p class="text-sm text-gray-600 leading-relaxed">Setiap ujian memiliki batas waktu tertentu sesuai jadwal sesi</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Token Entry Form -->
                    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                        <div class="max-w-2xl mx-auto">
                            <div class="text-center mb-8">
                                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl mb-4 shadow-lg">
                                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <h2 class="text-2xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent mb-2">Masukkan Token Ujian</h2>
                                <p class="text-gray-600 text-lg">Token ujian diberikan oleh instruktur sebelum sesi ujian dimulai</p>
                            </div>

                            <!-- Alert Messages with Alpine.js -->
                            @if(session('error'))
                                <div class="bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-500 p-5 mb-6 rounded-xl" 
                                     x-data="{ show: true }" 
                                     x-show="show" 
                                     x-transition>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <svg class="w-6 h-6 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                            </svg>
                                            <p class="text-red-700 font-semibold">{{ session('error') }}</p>
                                        </div>
                                        <button @click="show = false" class="text-red-500 hover:text-red-700">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endif

                            @if(session('warning'))
                                <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border-l-4 border-yellow-500 p-5 mb-6 rounded-xl" 
                                     x-data="{ show: true }" 
                                     x-show="show" 
                                     x-transition>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <svg class="w-6 h-6 text-yellow-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            <p class="text-yellow-700 font-semibold">{{ session('warning') }}</p>
                                        </div>
                                        <button @click="show = false" class="text-yellow-500 hover:text-yellow-700">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endif

                            <form action="{{ route('scheduled_exam.verify') }}" method="POST" class="space-y-6">
                                @csrf
                                <div>
                                    <label for="token" class="block text-sm font-bold text-gray-700 mb-3">Token Ujian (6 karakter)</label>
                                    <input type="text"
                                           class="w-full px-6 py-5 text-center text-2xl font-bold uppercase tracking-[0.5em] border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-green-500/50 focus:border-green-500 transition-all duration-200 @error('token') border-red-500 @enderror"
                                           id="token" name="token"
                                           value="{{ old('token', session('attempted_token')) }}"
                                           maxlength="6"
                                           placeholder="XXXXXX"
                                           required>
                                    @error('token')
                                        <p class="mt-3 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white py-5 px-6 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all duration-200 flex items-center justify-center">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    Mulai Ujian Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif

            </main>
        </div>
    </div>
    </div>

    @include('partials.home.footer')

    <script>
        // Alpine.js-style section switching with smooth animations
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('.sidebar-link[data-section]');
            const contentSections = document.querySelectorAll('.content-section');

            sidebarLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetSection = this.getAttribute('data-section');
                    
                    // Update sidebar active state
                    sidebarLinks.forEach(l => {
                        l.classList.remove('bg-gradient-to-r', 'from-indigo-600', 'to-purple-600', 'text-white', 'shadow-lg');
                        l.classList.add('hover:bg-gradient-to-r', 'hover:from-indigo-50', 'hover:to-purple-50', 'text-gray-700');
                    });
                    
                    this.classList.add('bg-gradient-to-r', 'from-indigo-600', 'to-purple-600', 'text-white', 'shadow-lg');
                    this.classList.remove('hover:bg-gradient-to-r', 'hover:from-indigo-50', 'hover:to-purple-50', 'text-gray-700');
                    
                    // Hide all sections
                    contentSections.forEach(section => {
                        section.classList.remove('active');
                    });
                    
                    // Show target section
                    const targetElement = document.getElementById(targetSection + '-content');
                    if (targetElement) {
                        targetElement.classList.add('active');
                    }
                    
                    // Smooth scroll to top
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                    
                    // Update URL
                    const newUrl = new URL(window.location);
                    newUrl.searchParams.set('section', targetSection);
                    history.pushState(null, '', newUrl);
                });
            });

            // Handle browser back/forward
            window.addEventListener('popstate', function() {
                const urlParams = new URLSearchParams(window.location.search);
                const section = urlParams.get('section') || 'paket';
                const targetLink = document.querySelector(`.sidebar-link[data-section="${section}"]`);
                if (targetLink) {
                    targetLink.click();
                }
            });
        });
    </script>

</x-app-layout>