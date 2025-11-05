{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

{{-- Set Judul Halaman --}}
@section('title', 'Dashboard')

{{-- Isi Konten Halaman --}}
@section('content')

    {{-- 
      Div ini akan ditampilkan/disembunyikan oleh JS.
      Jika Anda beralih ke multi-halaman penuh, div ini tidak diperlukan.
    --}}
    <div id="dashboard-content">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-gray-600">Selamat datang di panel admin ASN Academy</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stat-card bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Paket Terjual</p>
                        <p class="text-3xl font-bold text-blue-600">1,247</p>
                        <p class="text-sm text-green-600">+12% dari bulan lalu</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">📦</span>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Pengguna</p>
                        <p class="text-3xl font-bold text-green-600">3,892</p>
                        <p class="text-sm text-green-600">+8% dari bulan lalu</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">👥</span>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Ujian Aktif</p>
                        <p class="text-3xl font-bold text-purple-600">24</p>
                        <p class="text-sm text-blue-600">3 jadwal hari ini</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">📝</span>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Pendapatan Bulan Ini</p>
                        <p class="text-3xl font-bold text-orange-600">Rp 45.2M</p>
                        <p class="text-sm text-green-600">+15% dari bulan lalu</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">💰</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Penjualan Paket (7 Hari Terakhir)</h3>
                <div class="chart-container">
                    {{-- Canvas ini akan digambar oleh admin.js --}}
                    <canvas id="salesChart" class="w-full h-full"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Pesanan Terbaru</h3>
                <div class="space-y-4">
                    {{-- Data ini sebaiknya di-loop dari controller --}}
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 font-semibold text-sm">JD</span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">John Doe</p>
                                <p class="text-sm text-gray-600">Paket SKD Premium</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-green-600">Rp 150.000</p>
                            <p class="text-xs text-gray-500">2 menit lalu</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <span class="text-green-600 font-semibold text-sm">SA</span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Sari Andini</p>
                                <p class="text-sm text-gray-600">Paket SKB Guru</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-green-600">Rp 200.000</p>
                            <p class="text-xs text-gray-500">5 menit lalu</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                <span class="text-purple-600 font-semibold text-sm">BP</span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Budi Pratama</p>
                                <p class="text-sm text-gray-600">Paket SKD Basic</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-green-600">Rp 75.000</p>
                            <p class="text-xs text-gray-500">10 menit lalu</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.orders.index') }}" class="w-full block text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm font-semibold">
                        Lihat Semua Pesanan
                    </a>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Jadwal Tes Hari Ini</h3>
                <div class="space-y-3">
                    {{-- Data ini sebaiknya di-loop dari controller --}}
                    <div class="flex items-center justify-between p-3 border border-blue-200 bg-blue-50 rounded-lg">
                        <div>
                            <p class="font-semibold text-blue-800">SKD Batch 1</p>
                            <p class="text-sm text-blue-600">09:00 - 11:00 WIB</p>
                            <p class="text-xs text-blue-500">45 peserta terdaftar</p>
                        </div>
                        <div class="bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                            Aktif
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-3 border border-green-200 bg-green-50 rounded-lg">
                        <div>
                            <p class="font-semibold text-green-800">SKB Guru Batch 2</p>
                            <p class="text-sm text-green-600">13:00 - 15:00 WIB</p>
                            <p class="text-xs text-green-500">32 peserta terdaftar</p>
                        </div>
                        <div class="bg-green-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                            Siap
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-3 border border-orange-200 bg-orange-50 rounded-lg">
                        <div>
                            <p class="font-semibold text-orange-800">Try Out SKD</p>
                            <p class="text-sm text-orange-600">19:00 - 21:00 WIB</p>
                            <p class="text-xs text-orange-500">128 peserta terdaftar</p>
                        </div>
                        <div class="bg-orange-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                            Menunggu
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Aksi Cepat</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.questions.create') }}" class="p-4 border border-blue-200 rounded-lg hover:bg-blue-50 transition-colors text-center">
                        <div class="text-2xl mb-2">📝</div>
                        <div class="text-sm font-semibold text-gray-800">Tambah Soal</div>
                    </a>
                    <a href="{{ route('admin.packages.create') }}" class="p-4 border border-green-200 rounded-lg hover:bg-green-50 transition-colors text-center">
                        <div class="text-2xl mb-2">📦</div>
                        <div class="text-sm font-semibold text-gray-800">Buat Paket</div>
                    </a>
                    <a href="{{ route('admin.scheduled-exams.create') }}" class="p-4 border border-purple-200 rounded-lg hover:bg-purple-50 transition-colors text-center">
                        <div class="text-2xl mb-2">⏰</div>
                        <div class="text-sm font-semibold text-gray-800">Jadwal Tes</div>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="p-4 border border-orange-200 rounded-lg hover:bg-orange-50 transition-colors text-center">
                        <div class="text-2xl mb-2">👥</div>
                        <div class="text-sm font-semibold text-gray-800">Kelola User</div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 
      Div ini untuk mengakomodasi JS 'showPage()' bawaan Anda.
      Di aplikasi Laravel sejati, ini akan menjadi halaman Blade terpisah.
    --}}
    <div id="other-content" class="hidden">
        <div class="bg-white rounded-xl shadow-sm p-8 text-center">
            <div class="text-6xl mb-4">🚧</div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Halaman Dalam Pengembangan</h2>
            <p class="text-gray-600 mb-4">Fitur ini sedang dalam tahap pengembangan dan akan segera tersedia.</p>
            <button onclick="showDashboard()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                Kembali ke Dashboard
            </button>
        </div>
    </div>

@endsection