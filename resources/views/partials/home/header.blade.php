{{-- Kita butuh Alpine.js untuk dropdown. Tambahkan x-data --}}
<header x-data="{ open: false }" class="bg-white shadow-sm sticky top-0 z-50">
    <nav class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            
            {{-- Logo --}}
            <div class="flex items-center space-x-2">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">A</span>
                    </div>
                    <span class="text-xl font-bold text-gray-800">ASN Academy</span>
                </a>
            </div>
            
            {{-- Menu Navigasi Utama (Diberi Logika) --}}
            <div class="hidden md:flex items-center space-x-8">
                @guest
                    {{-- Menu untuk PENGUNJUNG --}}
                    <a href="{{ route('home') }}#beranda" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Beranda</a>
                    <a href="{{ route('home') }}#keunggulan" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Keunggulan</a>
                    <a href="{{ route('packages.index.public') }}" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Paket Belajar</a>
                    <a href="{{ route('home') }}#artikel" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Artikel</a>
                    <a href="{{ route('home') }}#testimoni" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Testimoni</a>
                    <a href="{{ route('home') }}#faq" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">FAQ</a>
                @else
                    {{-- Menu untuk USER LOGIN --}}
                    <a class="text-gray-700 hover:text-blue-600 font-medium transition-colors" href="{{ route('packages.index.public') }}">Beranda</a>
                    <a class="text-gray-700 hover:text-blue-600 font-medium transition-colors" href="{{ route('cart.index') }}">Keranjang</a>
                    <a class="text-gray-700 hover:text-blue-600 font-medium transition-colors" href="{{ route('user.dashboard') }}">Paket Belajar Saya</a>
                @endguest
            </div>
            
            {{-- Tombol Kanan (Diberi Logika) --}}
            <div class="flex items-center space-x-4">
                @guest
                    {{-- Tombol untuk PENGUNJUNG --}}
                    <a href="{{ route('login') }}" class="border border-blue-600 text-blue-600 px-6 py-2 rounded-lg hover:bg-blue-600 hover:text-white transition-colors font-medium">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        Daftar
                    </a>
                @else
                    {{-- Dropdown untuk USER LOGIN --}}
                    <div class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            <span>Halo, {{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition
                             class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg py-1 border border-gray-200 z-50"
                             style="display: none;">

                            @if(Auth::user()->role == 'admin')
                                <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" href="{{ route('admin.dashboard') }}">
                                    Panel Admin
                                </a>
                                <div class="border-t border-gray-100 my-1"></div>
                            @endif
                            
                            <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" href="{{ route('user.dashboard') }}">Paket Belajar Saya</a>
                            <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" href="{{ route('cart.index') }}">Keranjang Saya</a>
                            <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" href="{{ route('profile.index') }}">Profil</a>
                            <div class="border-t border-gray-100 my-1"></div>
                            
                            {{-- =============================================== --}}
                            {{-- !! PERBAIKAN DI SINI !! --}}
                            {{-- =============================================== --}}
                            
                            {{-- 1. Ganti 'onclick' menjadi '@click.prevent' --}}
                            <a class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50" href="{{ route('logout') }}"
                               @click.prevent="$refs.logoutForm.submit()">
                                Logout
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