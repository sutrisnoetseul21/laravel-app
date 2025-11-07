{{-- Kita butuh Alpine.js untuk dropdown. Tambahkan x-data --}}
<header x-data="{ open: false }" class="bg-white shadow-md sticky top-0 z-50 border-b border-gray-200">
    <nav class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            
            {{-- Logo --}}
            <div class="flex items-center space-x-2">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    <img src="{{ asset('images/logo-excellent1.png') }}" alt="Bimbel Excellent" class="h-12 w-auto transition-transform duration-300 group-hover:scale-110">
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent group-hover:from-indigo-600 group-hover:to-purple-600 transition-all duration-300">Bimbel Excellent</span>
                </a>
            </div>
            
            {{-- Menu Navigasi Utama (Diberi Logika) --}}
            <div class="hidden md:flex items-center space-x-2">
                @guest
                    {{-- Menu untuk PENGUNJUNG --}}
                    <a href="{{ route('home') }}#beranda" class="relative px-4 py-2 text-gray-700 font-medium group overflow-hidden rounded-lg">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">Beranda</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-lg"></span>
                    </a>
                    <a href="{{ route('home') }}#keunggulan" class="relative px-4 py-2 text-gray-700 font-medium group overflow-hidden rounded-lg">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">Keunggulan</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-lg"></span>
                    </a>
                    <a href="{{ route('packages.index.public') }}" class="relative px-4 py-2 text-gray-700 font-medium group overflow-hidden rounded-lg">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">Paket Belajar</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-lg"></span>
                    </a>
                    <a href="{{ route('home') }}#artikel" class="relative px-4 py-2 text-gray-700 font-medium group overflow-hidden rounded-lg">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">Artikel</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-lg"></span>
                    </a>
                    <a href="{{ route('home') }}#testimoni" class="relative px-4 py-2 text-gray-700 font-medium group overflow-hidden rounded-lg">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">Testimoni</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-lg"></span>
                    </a>
                    <a href="{{ route('home') }}#faq" class="relative px-4 py-2 text-gray-700 font-medium group overflow-hidden rounded-lg">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">FAQ</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-lg"></span>
                    </a>
                @else
                    {{-- Menu untuk USER LOGIN --}}
                    <a href="{{ route('packages.index.public') }}" class="relative px-4 py-2 text-gray-700 font-medium group overflow-hidden rounded-lg">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">Beranda</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-lg"></span>
                    </a>
                    <a href="{{ route('packages.index.public') }}" class="relative px-4 py-2 text-gray-700 font-medium group overflow-hidden rounded-lg">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">Paket Belajar</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-lg"></span>
                    </a>
                    <a href="{{ route('user.dashboard') }}?section=tes-serentak" class="relative px-4 py-2 text-gray-700 font-medium group overflow-hidden rounded-lg">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Ujian Online
                        </span>
                        <span class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-lg"></span>
                    </a>
                    <a href="{{ route('cart.index') }}" class="relative px-4 py-2 text-gray-700 font-medium group overflow-hidden rounded-lg">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">Keranjang</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-lg"></span>
                    </a>
                    <a href="{{ route('user.dashboard') }}" class="relative px-4 py-2 text-gray-700 font-medium group overflow-hidden rounded-lg">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">Paket Saya</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-lg"></span>
                    </a>
                @endguest
            </div>
            
            {{-- Tombol Kanan (Diberi Logika) --}}
            <div class="flex items-center space-x-4">
                @guest
                    {{-- Tombol untuk PENGUNJUNG --}}
                    <a href="{{ route('login') }}" class="relative px-6 py-2.5 border-2 border-blue-600 text-blue-600 rounded-lg font-semibold overflow-hidden group">
                        <span class="relative z-10 group-hover:text-white transition-colors duration-300">Masuk</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></span>
                    </a>
                    <a href="{{ route('register') }}" class="relative px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg font-semibold overflow-hidden group shadow-md hover:shadow-xl transition-shadow duration-300">
                        <span class="relative z-10">Daftar</span>
                        <span class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></span>
                    </a>
                @else
                    {{-- Dropdown untuk USER LOGIN --}}
                    <div class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-2.5 rounded-lg font-semibold shadow-md hover:shadow-xl hover:from-indigo-600 hover:to-purple-600 transition-all duration-300 group">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Halo, {{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform scale-95"
                             x-transition:enter-end="opacity-100 transform scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 transform scale-100"
                             x-transition:leave-end="opacity-0 transform scale-95"
                             class="absolute right-0 mt-3 w-64 bg-white rounded-xl shadow-2xl py-2 border border-gray-200 z-50"
                             style="display: none;">

                            @if(Auth::user()->role == 'admin')
                                <a class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200 group" href="{{ route('admin.dashboard') }}">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="font-medium group-hover:text-blue-600">Panel Admin</span>
                                </a>
                                <div class="border-t border-gray-100 my-1"></div>
                            @endif
                            
                            <a class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200 group" href="{{ route('user.dashboard') }}">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <span class="font-medium group-hover:text-blue-600">Paket Belajar Saya</span>
                            </a>
                            <a class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 transition-all duration-200 group" href="{{ route('user.dashboard') }}?section=tes-serentak">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span class="font-medium group-hover:text-purple-600">Ujian Online</span>
                            </a>
                            <a class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gradient-to-r hover:from-green-50 hover:to-emerald-50 transition-all duration-200 group" href="{{ route('cart.index') }}">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span class="font-medium group-hover:text-green-600">Keranjang Saya</span>
                            </a>
                            <a class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 transition-all duration-200 group" href="{{ route('profile.index') }}">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span class="font-medium group-hover:text-indigo-600">Profil</span>
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            
                            {{-- =============================================== --}}
                            {{-- !! PERBAIKAN DI SINI !! --}}
                            {{-- =============================================== --}}
                            
                            {{-- 1. Ganti 'onclick' menjadi '@click.prevent' --}}
                            <a class="flex items-center gap-3 px-4 py-3 text-sm text-red-600 hover:bg-gradient-to-r hover:from-red-50 hover:to-pink-50 transition-all duration-200 group font-medium" href="{{ route('logout') }}"
                               @click.prevent="$refs.logoutForm.submit()">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span class="font-semibold">Logout</span>
                            </a>
                            {{-- 2. Ganti 'id' menjadi 'x-ref' --}}
                            <form x-ref="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>
                            {{-- =============================================== --}}
                            {{-- AKHIR PERBAIKAN --}}
                            {{-- =============================================== --}}
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </nav>
</header>