{{-- resources/views/admin/partials/sidebar.blade.php --}}

<div class="w-64 bg-white shadow-lg">
    <div class="p-4">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Admin Panel</h2>
        
        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}" 
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">📊</span>
                    <span class="font-medium">Dashboard</span>
                </div>
            </a>

            {{-- Tambahkan 'active' jika salah satu route di dalamnya aktif --}}
            <div class="sidebar-item p-3 rounded-lg cursor-pointer {{ request()->routeIs('admin.exam-categories.*', 'admin.subjects.*', 'admin.questions.*') ? 'active' : '' }}" 
                 onclick="toggleSubmenu('bank-soal')">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-lg">📚</span>
                        <span class="font-medium">Bank Soal</span>
                    </div>
                    <svg id="bank-soal-icon" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
            {{-- Tambahkan 'open' jika route di dalamnya aktif agar submenu terbuka --}}
            <div id="bank-soal-submenu" 
                 class="submenu ml-6 space-y-1 {{ request()->routeIs('admin.exam-categories.*', 'admin.subjects.*', 'admin.questions.*') ? 'open' : '' }}">
                
                {{-- (MODIFIKASI) Link ke route yang benar + highlight --}}
                <a href="{{ route('admin.exam-categories.index') }}" 
                   class="p-2 text-sm text-gray-600 hover:text-blue-600 cursor-pointer block {{ request()->routeIs('admin.exam-categories.*') ? 'font-bold text-blue-600' : '' }}">
                   • Kategori Ujian
                </a>
                
                <a href="{{ route('admin.subjects.index') }}" 
                   class="p-2 text-sm text-gray-600 hover:text-blue-600 cursor-pointer block {{ request()->routeIs('admin.subjects.*') ? 'font-bold text-blue-600' : '' }}">
                   • Mata Pelajaran
                </a>
                
                <a href="{{ route('admin.questions.index') }}" 
                   class="p-2 text-sm text-gray-600 hover:text-blue-600 cursor-pointer block {{ request()->routeIs('admin.questions.*') ? 'font-bold text-blue-600' : '' }}">
                   • Daftar Soal
                </a>
            </div>

            <div class="sidebar-item p-3 rounded-lg cursor-pointer {{ request()->routeIs('admin.package-categories.*', 'admin.packages.*') ? 'active' : '' }}" 
                 onclick="toggleSubmenu('manajemen-paket')">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-lg">📦</span>
                        <span class="font-medium">Manajemen Paket</span>
                    </div>
                    <svg id="manajemen-paket-icon" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
            <div id="manajemen-paket-submenu" 
                 class="submenu ml-6 space-y-1 {{ request()->routeIs('admin.package-categories.*', 'admin.packages.*') ? 'open' : '' }}">
                
                <a href="{{ route('admin.package-categories.index') }}" 
                   class="p-2 text-sm text-gray-600 hover:text-blue-600 cursor-pointer block {{ request()->routeIs('admin.package-categories.*') ? 'font-bold text-blue-600' : '' }}">
                   • Kategori Paket
                </a>
                
                <a href="{{ route('admin.packages.index') }}" 
                   class="p-2 text-sm text-gray-600 hover:text-blue-600 cursor-pointer block {{ request()->routeIs('admin.packages.*') ? 'font-bold text-blue-600' : '' }}">
                   • Semua Paket
                </a>
            </div>

            <a href="{{ route('admin.exams.index') }}" 
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.exams.*') ? 'active' : '' }}">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">📝</span>
                    <span class="font-medium">Manajemen Ujian</span>
                </div>
            </a>

            <div class="sidebar-item p-3 rounded-lg cursor-pointer {{ request()->routeIs('admin.scheduled-exams.*', 'admin.test-results.*') ? 'active' : '' }}" 
                 onclick="toggleSubmenu('tes-serentak')">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-lg">⏰</span>
                        <span class="font-medium">Tes Serentak</span>
                    </div>
                    <svg id="tes-serentak-icon" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
            <div id="tes-serentak-submenu" 
                 class="submenu ml-6 space-y-1 {{ request()->routeIs('admin.scheduled-exams.*', 'admin.test-results.*') ? 'open' : '' }}">
                
                <a href="{{ route('admin.scheduled-exams.index') }}" 
                   class="p-2 text-sm text-gray-600 hover:text-blue-600 cursor-pointer block {{ request()->routeIs('admin.scheduled-exams.*') ? 'font-bold text-blue-600' : '' }}">
                   • Jadwal Tes & Token
                </a>
                
                <a href="{{ route('admin.test-results.index') }}" 
                   class="p-2 text-sm text-gray-600 hover:text-blue-600 cursor-pointer block {{ request()->routeIs('admin.test-results.*') ? 'font-bold text-blue-600' : '' }}">
                   • Hasil & Peringkat
                </a>
            </div>

            <a href="{{ route('admin.orders.index') }}" 
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">🛒</span>
                    <span class="font-medium">Manajemen Pesanan</span>
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}" 
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">👥</span>
                    <span class="font-medium">Manajemen Pengguna</span>
                </div>
            </a>

            <a href="{{ route('admin.groups.index') }}" 
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.groups.*') ? 'active' : '' }}">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">👨‍👩‍👧‍👦</span>
                    <span class="font-medium">Manajemen Group</span>
                </div>
            </a>

            <a href="{{ route('admin.articles.index') }}" 
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">📰</span>
                    <span class="font-medium">Manajemen Artikel</span>
                </div>
            </a>

            <form method="POST" action="{{ route('admin.logout') }}" 
                  class="sidebar-item p-3 rounded-lg cursor-pointer text-red-600 hover:bg-red-50">
                @csrf
                <button type="submit" class="flex items-center space-x-3 w-full">
                    <span class="text-lg">🚪</span>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </nav>
    </div>
</div>