{{-- resources/views/admin/partials/header.blade.php --}}
<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="px-6 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-lg">A</span>
                </div>
                <span class="text-xl font-bold text-gray-800">ASN Academy</span>
            </div>

            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        {{-- Ganti dengan data user yg login --}}
                        <span class="text-blue-600 font-semibold text-sm">AB</span>
                    </div>
                    <div class="text-right">
                        {{-- Ganti dengan data user yg login --}}
                        <div class="font-semibold text-gray-800">Admin Bimbel</div>
                        <div class="text-sm text-gray-500">Administrator</div>
                    </div>
                </div>
                
                <div class="border-l border-gray-300 pl-4">
                    {{-- 
                      Kita bisa menggunakan fungsi JS logout() atau form POST ke route logout.
                      Disarankan menggunakan form untuk keamanan (CSRF).
                    --}}
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors text-sm font-semibold">
                            Logout
                        </button>
                    </form>
                    
                    {{-- Tombol logout versi JS (jika Anda lebih suka) --}}
                    {{-- <button onclick="logout()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors text-sm font-semibold">
                        Logout
                    </button> --}}
                </div>
            </div>
        </div>
    </div>
</header>