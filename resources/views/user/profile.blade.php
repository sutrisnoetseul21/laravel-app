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
        .tab-btn {
            transition: all 0.2s ease;
        }
        .tab-active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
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

                    @if(isset($showScheduledExamLink) && $showScheduledExamLink)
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
                
                <!-- Header Profile -->
                <div class="bg-white rounded-xl shadow-sm p-8 mb-6">
                    <div class="flex items-center space-x-6">
                        <div class="flex-shrink-0">
                            <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white text-3xl font-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ Auth::user()->name }}</h1>
                            <p class="text-gray-600">{{ Auth::user()->email }}</p>
                            @if(Auth::user()->no_hp)
                                <p class="text-sm text-gray-500 mt-1">📱 {{ Auth::user()->no_hp }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <!-- Tab Navigation -->
                    <div class="border-b border-gray-200 px-6">
                        <nav class="flex space-x-2">
                            <button onclick="switchTab('edit')" 
                                    id="tab-edit-btn"
                                    class="tab-btn px-6 py-3 font-medium rounded-t-lg flex items-center space-x-2 tab-active">
                                <span>📝</span>
                                <span>Edit Profil</span>
                            </button>
                            <button onclick="switchTab('password')" 
                                    id="tab-password-btn"
                                    class="tab-btn px-6 py-3 font-medium rounded-t-lg flex items-center space-x-2 text-gray-600 hover:bg-gray-100">
                                <span>🔒</span>
                                <span>Ubah Password</span>
                            </button>
                        </nav>
                    </div>

                    <!-- Tab Content -->
                    <div class="p-8">
                        
                        <!-- Edit Profil Tab -->
                        <div id="tab-edit" class="tab-content">
                            @if(session('success_profile'))
                                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded">
                                    <div class="flex items-center">
                                        <span class="text-green-500 text-xl mr-3">✅</span>
                                        <p class="text-green-700">{{ session('success_profile') }}</p>
                                    </div>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('profile.update.profile') }}" class="space-y-6">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                    <input type="text" 
                                           name="name" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           value="{{ old('name', $user->name) }}" 
                                           required>
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                                    <input type="email" 
                                           class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-lg cursor-not-allowed"
                                           value="{{ $user->email }}" 
                                           disabled
                                           readonly>
                                    <p class="mt-1 text-xs text-gray-500">📧 Email tidak dapat diubah</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor HP/WhatsApp</label>
                                    <input type="text" 
                                           name="no_hp" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           value="{{ old('no_hp', $user->no_hp) }}"
                                           placeholder="08xxxxxxxxxx">
                                    @error('no_hp')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                                    <textarea name="alamat" 
                                              rows="4" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                              placeholder="Masukkan alamat lengkap Anda...">{{ old('alamat', $user->alamat) }}</textarea>
                                    @error('alamat')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" 
                                            class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-blue-800 transition-all shadow-md hover:shadow-lg flex items-center space-x-2">
                                        <span>💾</span>
                                        <span>Simpan Perubahan</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Ubah Password Tab -->
                        <div id="tab-password" class="tab-content hidden">
                            @if(session('success_password'))
                                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded">
                                    <div class="flex items-center">
                                        <span class="text-green-500 text-xl mr-3">✅</span>
                                        <p class="text-green-700">{{ session('success_password') }}</p>
                                    </div>
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                                    <div class="flex items-center">
                                        <span class="text-red-500 text-xl mr-3">⚠️</span>
                                        <p class="text-red-700">{{ session('error') }}</p>
                                    </div>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('profile.update.password') }}" class="space-y-6">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password Lama</label>
                                    <input type="password" 
                                           name="current_password" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="Masukkan password lama Anda"
                                           required>
                                    @error('current_password')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                    <input type="password" 
                                           name="new_password" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="Masukkan password baru (minimal 8 karakter)"
                                           required>
                                    @error('new_password')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                                    <input type="password" 
                                           name="new_password_confirmation" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="Ketik ulang password baru"
                                           required>
                                </div>

                                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                                    <div class="flex">
                                        <span class="text-blue-500 text-xl mr-3">ℹ️</span>
                                        <div class="text-sm text-blue-700">
                                            <p class="font-semibold mb-1">Tips Password Aman:</p>
                                            <ul class="list-disc list-inside space-y-1">
                                                <li>Minimal 8 karakter</li>
                                                <li>Kombinasi huruf besar, kecil, angka</li>
                                                <li>Hindari informasi pribadi yang mudah ditebak</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" 
                                            class="bg-gradient-to-r from-green-600 to-green-700 text-white px-8 py-3 rounded-lg font-semibold hover:from-green-700 hover:to-green-800 transition-all shadow-md hover:shadow-lg flex items-center space-x-2">
                                        <span>🔑</span>
                                        <span>Ubah Password</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

            </main>
        </div>
    </div>

    @include('partials.home.footer')

    <!-- Tab Switching Script -->
    <script>
        function switchTab(tabName) {
            // Hide all tab contents
            const allTabs = document.querySelectorAll('.tab-content');
            allTabs.forEach(tab => {
                tab.classList.add('hidden');
            });

            // Remove active class from all buttons
            const allButtons = document.querySelectorAll('.tab-btn');
            allButtons.forEach(btn => {
                btn.classList.remove('tab-active');
                btn.classList.add('text-gray-600', 'hover:bg-gray-100');
            });

            // Show selected tab
            const selectedTab = document.getElementById('tab-' + tabName);
            if (selectedTab) {
                selectedTab.classList.remove('hidden');
            }

            // Add active class to selected button
            const selectedButton = document.getElementById('tab-' + tabName + '-btn');
            if (selectedButton) {
                selectedButton.classList.add('tab-active');
                selectedButton.classList.remove('text-gray-600', 'hover:bg-gray-100');
            }
        }

        // Show edit tab by default on page load
        document.addEventListener('DOMContentLoaded', function() {
            switchTab('edit');
        });
    </script>

</x-app-layout>