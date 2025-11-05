@extends('admin.layouts.admin')
@section('title', 'Manajemen Pesanan')

{{-- (BARU) Tambahkan style Tailwind & Font ke layout Anda --}}
{{-- Anda bisa meletakkan ini di <head> layout utama jika belum ada --}}
@push('styles')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    /* Reset style dasar agar Tailwind bekerja baik (jika layout Anda masih Bootstrap) */
    /* Jika layout Anda sudah full Tailwind, ini bisa dihapus */
    body {
        font-family: 'Inter', sans-serif;
    }
    .table-row {
        transition: all 0.2s ease;
    }
    .table-row:hover {
        background-color: #f8fafc;
    }
    .action-btn {
        transition: all 0.2s ease;
    }
    .action-btn:hover {
        transform: scale(1.05);
    }
    .status-badge {
        transition: all 0.2s ease;
    }
    /* Hapus 'container' bootstrap jika ada */
    .container {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
</style>
@endpush

@section('content')
{{-- (BARU) Menggunakan wrapper Tailwind, bukan 'container' Bootstrap --}}
<div class="bg-gray-50 p-6">
    <div class="max-w-7xl mx-auto">
        
        {{-- Header Section --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">💳 Manajemen Pesanan</h1>
            <p class="text-gray-600">Kelola invoice pesanan dan verifikasi pembayaran</p>
        </div>

        {{-- (BARU) Menampilkan notifikasi 'success' dari controller --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 shadow-sm" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-sm" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        {{-- (BARU) Statistics Cards (Data dari $stats) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            {{-- Total Pesanan --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center"><span class="text-2xl">📋</span></div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Pesanan</p>
                        <p id="total-orders" class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                    </div>
                </div>
            </div>
            {{-- Sudah Bayar --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center"><span class="text-2xl">✅</span></div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Sudah Bayar</p>
                        <p id="paid-orders" class="text-2xl font-bold text-green-600">{{ $stats['paid'] }}</p>
                    </div>
                </div>
            </div>
            {{-- Menunggu Pembayaran --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center"><span class="text-2xl">⏳</span></div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Menunggu Bayar</p>
                        <p id="waiting-payment" class="text-2xl font-bold text-yellow-600">{{ $stats['waiting_payment'] }}</p>
                    </div>
                </div>
            </div>
            {{-- Menunggu Konfirmasi --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center"><span class="text-2xl">🔍</span></div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Menunggu Konfirmasi</p>
                        <p id="waiting-confirmation" class="text-2xl font-bold text-orange-600">{{ $stats['waiting_confirmation'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- (BARU) Filter Section (dibuat jadi form GET ke server) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
            <form action="{{ route('admin.orders.index') }}" method="GET">
                <div class="flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-[200px]">
                        <label for="filter-status" class="block text-sm font-medium text-gray-700 mb-2">Filter Status</label>
                        <select name="status" id="filter-status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Status</option>
                            <option value="waiting_confirmation" @if(request('status') == 'waiting_confirmation') selected @endif>Waiting Confirmation</option>
                            <option value="paid" @if(request('status') == 'paid') selected @endif>Sudah Bayar</option>
                            <option value="waiting_payment" @if(request('status') == 'waiting_payment') selected @endif>Waiting Payment</option>
                            {{-- Tambahkan status lain jika perlu, misal 'cancelled' --}}
                        </select>
                    </div>
                    {{-- (Note: Filter tanggal & search belum ada di backend, jadi saya sembunyikan dulu) --}}
                    {{-- <div class="flex-1 min-w-[200px]">
                        <label for="filter-date" class="block text-sm font-medium text-gray-700 mb-2">Filter Tanggal</label>
                        <input type="date" name="date" id="filter-date" value="{{ request('date') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label for="search-order" class="block text-sm font-medium text-gray-700 mb-2">Cari Pesanan</label>
                        <input type="text" name="search" id="search-order" value="{{ request('search') }}" placeholder="Cari invoice atau nama user..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div> --}}
                    <div class="flex items-end">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"> Filter </button>
                        <a href="{{ route('admin.orders.index') }}" class="ml-2 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors"> Reset </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- (BARU) Orders Table (Looping data $orders dari Laravel) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Pesan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="orders-table-body">
                        @forelse($orders as $order)
                            {{-- (BARU) Helper untuk warna badge --}}
                            @php
                                $statusConfig = [
                                    'waiting_confirmation' => 'bg-orange-100 text-orange-800',
                                    'paid' => 'bg-green-100 text-green-800',
                                    'waiting_payment' => 'bg-yellow-100 text-yellow-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    'default' => 'bg-gray-100 text-gray-800'
                                ];
                                $badgeColor = $statusConfig[$order->status] ?? $statusConfig['default'];
                                $statusText = str_replace('_', ' ', $order->status); // Ubah waiting_confirmation jadi waiting confirmation
                            @endphp
                            <tr class="table-row">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $order->invoice_number }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $order->user->name ?? 'User Dihapus' }}</div>
                                    <div class="text-sm text-gray-500">{{ $order->user->email ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full status-badge {{ $badgeColor }} capitalize">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    {{-- (PENTING) Link ke halaman 'show' yang sudah ada --}}
                                    <a href="{{ route('admin.orders.show', $order->id) }}" 
                                       class="action-btn bg-blue-100 text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-200 transition-colors flex items-center space-x-1" 
                                       title="Lihat & Verifikasi">
                                        <span>🧾</span>
                                        <span>Lihat & Verifikasi</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <p class="font-medium">Tidak ada pesanan yang ditemukan</p>
                                        @if(request('status'))
                                            <p class="text-sm">Coba reset filter Anda.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- (BARU) Tampilkan Pagination Links --}}
            {{-- Pastikan Anda sudah publish view paginasi Tailwind: --}}
            {{-- php artisan vendor:publish --tag=laravel-pagination --}}
            <div class="p-4 bg-white border-t border-gray-200">
                {{ $orders->withQueryString()->links() }} 
            </div>
        </div>
    </div>
</div>
@endsection