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

        {{-- ====================================================== --}}
        {{-- BAGIAN 1: STATS CARDS (DINAMIS) --}}
        {{-- ====================================================== --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stat-card bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Paket Terjual</p>
                        <p class="text-3xl font-bold text-blue-600">{{ number_format($stats['totalPackagesSold']) }}</p>
                        <p class="text-sm text-gray-500">Total penjualan lunas</p>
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
                        <p class="text-3xl font-bold text-green-600">{{ number_format($stats['totalUsers']) }}</p>
                        <p class="text-sm text-gray-500">Akun terdaftar</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">👥</span>
                    </div>
                </div>
            </div>

            <div class="stat-card bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Ujian Berlangsung</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $stats['activeExams'] }}</p>
                        <p class="text-sm text-gray-500">Status "Ongoing"</p>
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
                        <p class="text-3xl font-bold text-orange-600">Rp {{ number_format($stats['revenueMonth'] / 1000000, 1, ',', '.') }} Jt</p>
                        <p class="text-sm text-gray-500">{{ now()->format('F Y') }}</p>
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
                    {{-- Anda perlu passing data $salesChartData ke JS Anda --}}
                    <canvas id="salesChart" class="w-full h-full"></canvas>
                </div>
            </div>

            {{-- ====================================================== --}}
            {{-- BAGIAN 2: PESANAN TERBARU (DINAMIS) --}}
            {{-- ====================================================== --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Pesanan Terbaru</h3>
                <div class="space-y-4">
                    @forelse($recentOrders as $order)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    {{-- Ambil 2 huruf depan nama user --}}
                                    <span class="text-blue-600 font-semibold text-sm">
                                        {{ strtoupper(substr($order->user->name ?? 'N/A', 0, 2)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $order->user->name ?? 'User Dihapus' }}</p>
                                    <p class="text-sm text-gray-600">{{ $order->items->count() }} Paket</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold 
                                    @if($order->status == 'paid') text-green-600
                                    @elseif($order->status == 'waiting_payment') text-orange-600
                                    @else text-gray-600 @endif">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </p>
                                <p class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="p-3 text-center text-gray-500">
                            Belum ada pesanan terbaru.
                        </div>
                    @endforelse
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.orders.index') }}" class="w-full block text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm font-semibold">
                        Lihat Semua Pesanan
                    </a>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            {{-- ====================================================== --}}
            {{-- BAGIAN 3: JADWAL TES HARI INI (DINAMIS) --}}
            {{-- ====================================================== --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Jadwal Tes Hari Ini</h3>
                <div class="space-y-3">
                    @forelse($todaySchedules as $schedule)
                        <div class="flex items-center justify-between p-3 border 
                            @if($schedule->status == 'ongoing') border-blue-200 bg-blue-50
                            @elseif($schedule->status == 'pending') border-green-200 bg-green-50
                            @elseif($schedule->status == 'completed') border-gray-200 bg-gray-50
                            @endif rounded-lg">
                            <div>
                                <p class="font-semibold 
                                    @if($schedule->status == 'ongoing') text-blue-800
                                    @elseif($schedule->status == 'pending') text-green-800
                                    @else text-gray-800 @endif">
                                    {{ $schedule->title }}
                                </p>
                                <p class="text-sm 
                                    @if($schedule->status == 'ongoing') text-blue-600
                                    @elseif($schedule->status == 'pending') text-green-600
                                    @else text-gray-600 @endif">
                                    {{ $schedule->start_time->format('H:i') }} - {{ $schedule->end_time->format('H:i') }} WIB
                                </p>
                            </div>
                            <div class="text-white px-3 py-1 rounded-full text-xs font-semibold
                                @if($schedule->status == 'ongoing') bg-blue-600
                                @elseif($schedule->status == 'pending') bg-green-600
                                @elseif($schedule->status == 'completed') bg-gray-500
                                @endif">
                                {{ ucfirst($schedule->status) }}
                            </div>
                        </div>
                    @empty
                        <div class="p-3 text-center text-gray-500">
                            Tidak ada jadwal tes hari ini.
                        </div>
                    @endforelse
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

@push('scripts')
<script>
    // Anda perlu meneruskan data chart dari Blade ke JavaScript di sini
    // Contoh jika menggunakan admin.js
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof initSalesChart === 'function') {
            const chartData = @json($salesChartData);
            initSalesChart(chartData.labels, chartData.data);
        }
    });
</script>
@endpush