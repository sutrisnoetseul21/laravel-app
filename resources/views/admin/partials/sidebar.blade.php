{{-- resources/views/admin/partials/sidebar.blade.php --}}

<div class="bg-white shadow-lg transition-all duration-300 relative" 
     :class="sidebarOpen ? 'w-64' : 'w-20'"
     x-data="{ 
         bankSoal: {{ request()->routeIs('admin.subjects.*', 'admin.questions.*') ? 'true' : 'false' }},
         manajemenPaket: {{ request()->routeIs('admin.package-categories.*', 'admin.packages.*') ? 'true' : 'false' }},
         tesSerentak: {{ request()->routeIs('admin.scheduled-exams.*', 'admin.test-results.*') ? 'true' : 'false' }}
     }">
    
    {{-- Toggle Button --}}
    <button @click="sidebarOpen = !sidebarOpen"
            class="absolute -right-3 top-6 bg-indigo-600 text-white rounded-full p-1.5 shadow-lg hover:bg-indigo-700 transition-colors z-10">
        <svg class="w-4 h-4 transition-transform duration-300" 
             :class="sidebarOpen ? '' : 'rotate-180'"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
    </button>

    <div class="p-4">
        <h2 class="text-lg font-bold text-gray-800 mb-4 transition-opacity duration-300"
            :class="sidebarOpen ? 'opacity-100' : 'opacity-0'"
            x-show="sidebarOpen"
            x-transition>Admin Panel</h2>
        
        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}" 
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               :title="sidebarOpen ? '' : 'Dashboard'">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">📊</span>
                    <span class="font-medium transition-opacity duration-300"
                          :class="sidebarOpen ? 'opacity-100' : 'opacity-0'"
                          x-show="sidebarOpen"
                          x-transition>Dashboard</span>
                </div>
            </a>

            {{-- Bank Soal - Collapsible --}}
            <div class="sidebar-item p-3 rounded-lg cursor-pointer {{ request()->routeIs('admin.subjects.*', 'admin.questions.*') ? 'active' : '' }}" 
                 @click="if(sidebarOpen) bankSoal = !bankSoal"
                 :title="sidebarOpen ? '' : 'Bank Soal'">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-lg">📚</span>
                        <span class="font-medium transition-opacity duration-300"
                              :class="sidebarOpen ? 'opacity-100' : 'opacity-0'"
                              x-show="sidebarOpen"
                              x-transition>Bank Soal</span>
                    </div>
                    <svg class="w-4 h-4 transform transition-all duration-300" 
                         :class="[bankSoal ? 'rotate-180' : '', sidebarOpen ? 'opacity-100' : 'opacity-0']"
                         x-show="sidebarOpen"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
            <div x-show="bankSoal && sidebarOpen" 
                 x-transition
                 class="ml-6 space-y-1">
                
                {{-- (REMOVED) Kategori Ujian sudah tidak digunakan --}}
                {{-- <a href="{{ route('admin.exam-categories.index') }}" 
                   class="p-2 text-sm text-gray-600 hover:text-blue-600 cursor-pointer block {{ request()->routeIs('admin.exam-categories.*') ? 'font-bold text-blue-600' : '' }}">
                   • Kategori Ujian
                </a> --}}
                
                <a href="{{ route('admin.subjects.index') }}" 
                   class="p-2 text-sm text-gray-600 hover:text-blue-600 cursor-pointer block {{ request()->routeIs('admin.subjects.*') ? 'font-bold text-blue-600' : '' }}">
                   • Mata Pelajaran
                </a>
                
                <a href="{{ route('admin.questions.index') }}" 
                   class="p-2 text-sm text-gray-600 hover:text-blue-600 cursor-pointer block {{ request()->routeIs('admin.questions.*') ? 'font-bold text-blue-600' : '' }}">
                   • Daftar Soal
                </a>
            </div>

            {{-- Manajemen Paket - Collapsible --}}
            <div class="sidebar-item p-3 rounded-lg cursor-pointer {{ request()->routeIs('admin.package-categories.*', 'admin.packages.*') ? 'active' : '' }}" 
                 @click="if(sidebarOpen) manajemenPaket = !manajemenPaket"
                 :title="sidebarOpen ? '' : 'Manajemen Paket'">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-lg">📦</span>
                        <span class="font-medium transition-opacity duration-300"
                              :class="sidebarOpen ? 'opacity-100' : 'opacity-0'"
                              x-show="sidebarOpen"
                              x-transition>Manajemen Paket</span>
                    </div>
                    <svg class="w-4 h-4 transform transition-all duration-300" 
                         :class="[manajemenPaket ? 'rotate-180' : '', sidebarOpen ? 'opacity-100' : 'opacity-0']"
                         x-show="sidebarOpen"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
            <div x-show="manajemenPaket && sidebarOpen" 
                 x-transition
                 class="ml-6 space-y-1">
                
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
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.exams.*') ? 'active' : '' }}"
               :title="sidebarOpen ? '' : 'Manajemen Ujian'">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">📝</span>
                    <span class="font-medium transition-opacity duration-300"
                          :class="sidebarOpen ? 'opacity-100' : 'opacity-0'"
                          x-show="sidebarOpen"
                          x-transition>Manajemen Ujian</span>
                </div>
            </a>

            {{-- Tes Serentak - Collapsible --}}
            <div class="sidebar-item p-3 rounded-lg cursor-pointer {{ request()->routeIs('admin.scheduled-exams.*', 'admin.test-results.*') ? 'active' : '' }}" 
                 @click="if(sidebarOpen) tesSerentak = !tesSerentak"
                 :title="sidebarOpen ? '' : 'Tes Serentak'">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-lg">⏰</span>
                        <span class="font-medium transition-opacity duration-300"
                              :class="sidebarOpen ? 'opacity-100' : 'opacity-0'"
                              x-show="sidebarOpen"
                              x-transition>Tes Serentak</span>
                    </div>
                    <svg class="w-4 h-4 transform transition-all duration-300" 
                         :class="[tesSerentak ? 'rotate-180' : '', sidebarOpen ? 'opacity-100' : 'opacity-0']"
                         x-show="sidebarOpen"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
            <div x-show="tesSerentak && sidebarOpen" 
                 x-transition
                 class="ml-6 space-y-1">
                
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
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
               :title="sidebarOpen ? '' : 'Manajemen Pesanan'">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">🛒</span>
                    <span class="font-medium transition-opacity duration-300"
                          :class="sidebarOpen ? 'opacity-100' : 'opacity-0'"
                          x-show="sidebarOpen"
                          x-transition>Manajemen Pesanan</span>
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}" 
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
               :title="sidebarOpen ? '' : 'Manajemen Pengguna'">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">👥</span>
                    <span class="font-medium transition-opacity duration-300"
                          :class="sidebarOpen ? 'opacity-100' : 'opacity-0'"
                          x-show="sidebarOpen"
                          x-transition>Manajemen Pengguna</span>
                </div>
            </a>

            <a href="{{ route('admin.groups.index') }}" 
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.groups.*') ? 'active' : '' }}"
               :title="sidebarOpen ? '' : 'Manajemen Group'">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">👨‍👩‍👧‍👦</span>
                    <span class="font-medium transition-opacity duration-300"
                          :class="sidebarOpen ? 'opacity-100' : 'opacity-0'"
                          x-show="sidebarOpen"
                          x-transition>Manajemen Group</span>
                </div>
            </a>

            <a href="{{ route('admin.articles.index') }}" 
               class="sidebar-item p-3 rounded-lg cursor-pointer block {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}"
               :title="sidebarOpen ? '' : 'Manajemen Artikel'">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">📰</span>
                    <span class="font-medium transition-opacity duration-300"
                          :class="sidebarOpen ? 'opacity-100' : 'opacity-0'"
                          x-show="sidebarOpen"
                          x-transition>Manajemen Artikel</span>
                </div>
            </a>

            <form method="POST" action="{{ route('admin.logout') }}" 
                  class="sidebar-item p-3 rounded-lg cursor-pointer text-red-600 hover:bg-red-50"
                  :title="sidebarOpen ? '' : 'Logout'">
                @csrf
                <button type="submit" class="flex items-center space-x-3 w-full">
                    <span class="text-lg">🚪</span>
                    <span class="font-medium transition-opacity duration-300"
                          :class="sidebarOpen ? 'opacity-100' : 'opacity-0'"
                          x-show="sidebarOpen"
                          x-transition>Logout</span>
                </button>
            </form>
        </nav>
    </div>
</div>