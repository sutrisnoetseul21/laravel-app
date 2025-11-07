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
            <p class="text-gray-600">Selamat datang di panel admin Bimbel Excellent</p>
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
                        <p class="text-sm font-medium text-gray-600">Menunggu Konfirmasi</p>
                        <p class="text-3xl font-bold text-orange-600">{{ number_format($stats['waitingConfirmation']) }}</p>
                        <p class="text-sm text-gray-500">Pesanan perlu diverifikasi</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- ====================================================== --}}
        {{-- BAGIAN BARU: PESANAN MENUNGGU KONFIRMASI (DETAIL) --}}
        {{-- ====================================================== --}}
        @if($stats['waitingConfirmation'] > 0)
        <div class="bg-gradient-to-br from-orange-50 to-yellow-50 rounded-xl shadow-lg p-6 mb-8 border-2 border-orange-300">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center shadow-md">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Pesanan Menunggu Konfirmasi</h3>
                        <p class="text-sm text-gray-600">User sudah upload bukti transfer, butuh verifikasi segera</p>
                    </div>
                </div>
                <div class="bg-orange-500 text-white px-5 py-2 rounded-full font-bold text-xl shadow-md">
                    {{ $waitingConfirmationOrders->count() }}
                </div>
            </div>

            @if($waitingConfirmationOrders->count() > 0)
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Order ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">User</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Paket</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Total</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Waktu Upload</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($waitingConfirmationOrders as $order)
                                    <tr class="hover:bg-orange-50 transition-colors">
                                        <td class="px-4 py-3">
                                            <span class="font-mono text-sm font-semibold text-gray-900">
                                                #{{ $order->id }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-2">
                                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                                    <span class="text-blue-600 font-semibold text-xs">
                                                        {{ strtoupper(substr($order->user->name ?? 'N/A', 0, 2)) }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-gray-800 text-sm">{{ $order->user->name ?? 'User Dihapus' }}</p>
                                                    <p class="text-xs text-gray-500">{{ $order->user->email ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-col gap-1">
                                                @foreach($order->items->take(2) as $item)
                                                    <span class="text-xs text-gray-700">
                                                        • {{ Str::limit($item->package->name ?? 'N/A', 30) }}
                                                    </span>
                                                @endforeach
                                                @if($order->items->count() > 2)
                                                    <span class="text-xs text-gray-500 italic">
                                                        +{{ $order->items->count() - 2 }} lainnya
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="font-bold text-orange-600">
                                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="text-sm">
                                                <p class="text-gray-700">{{ $order->updated_at->format('d M Y') }}</p>
                                                <p class="text-xs text-gray-500">{{ $order->updated_at->format('H:i') }} WIB</p>
                                                <p class="text-xs text-orange-600 font-semibold">
                                                    {{ $order->updated_at->diffForHumans() }}
                                                </p>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <a href="{{ route('admin.orders.show', $order->id) }}" 
                                               class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                Verifikasi
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between">
                    <p class="text-sm text-gray-600">
                        Menampilkan {{ $waitingConfirmationOrders->count() }} pesanan terbaru yang menunggu konfirmasi
                    </p>
                    <a href="{{ route('admin.orders.index') }}?status=waiting_confirmation" 
                       class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
                        <span>Lihat Semua Pesanan Menunggu</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            @else
                <div class="bg-white rounded-lg p-8 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="text-gray-600 font-medium">Tidak ada pesanan yang menunggu konfirmasi</p>
                    <p class="text-sm text-gray-500 mt-1">Semua pesanan sudah diproses 🎉</p>
                </div>
            @endif
        </div>
        @endif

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
            {{-- BAGIAN 3: JADWAL TES YANG SEDANG BERLANGSUNG (ONGOING) --}}
            {{-- ====================================================== --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Ujian Serentak Berlangsung</h3>
                <div class="space-y-3">
                    @forelse($todaySchedules as $schedule)
                        <div class="flex items-center justify-between p-3 border border-blue-200 bg-blue-50 rounded-lg">
                        <div class="flex items-center justify-between p-3 border border-blue-200 bg-blue-50 rounded-lg">
                            <div>
                                <p class="font-semibold text-blue-800">
                                    {{ $schedule->title }}
                                </p>
                                <p class="text-sm text-blue-600">
                                    {{ $schedule->start_time->format('d M Y, H:i') }} - {{ $schedule->end_time->format('d M Y, H:i') }} WIB
                                </p>
                                @if($schedule->start_time->isToday())
                                    <span class="text-xs text-blue-700 bg-blue-100 px-2 py-0.5 rounded-full mt-1 inline-block">
                                        Dimulai hari ini
                                    </span>
                                @else
                                    <span class="text-xs text-blue-700 bg-blue-100 px-2 py-0.5 rounded-full mt-1 inline-block">
                                        Sedang berlangsung
                                    </span>
                                @endif
                            </div>
                            <div class="text-white px-3 py-1 rounded-full text-xs font-semibold bg-blue-600">
                                Ongoing
                            </div>
                        </div>
                    @empty
                        <div class="p-3 text-center text-gray-500">
                            Tidak ada ujian serentak yang sedang berlangsung.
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
    // Pass chart data from Blade to JavaScript
    window.chartLabels = @json($salesChartData['labels']);
    window.chartData = @json($salesChartData['data']);
    
    // Initialize chart on page load
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof initSalesChart === 'function') {
            initSalesChart(window.chartLabels, window.chartData);
        }
    });
</script>
@endpush