@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    
    {{-- Modern Header Section --}}
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-2 tracking-tight">
            📊 Dashboard Admin
        </h1>
        <p class="text-gray-600 text-sm md:text-base flex items-center">
            <svg class="w-4 h-4 mr-2 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            Selamat datang di panel admin Bimbel Excellent
        </p>
    </div>

    {{-- Modern Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Total Paket Terjual --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500 to-blue-600 opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <span class="text-3xl">📦</span>
                    </div>
                    <svg class="w-6 h-6 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Paket Terjual</p>
                <p class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($stats['totalPackagesSold']) }}</p>
                <p class="text-xs text-gray-500">Total penjualan lunas</p>
            </div>
        </div>

        {{-- Total Pengguna --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-500 to-green-600 opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <span class="text-3xl">👥</span>
                    </div>
                    <svg class="w-6 h-6 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Pengguna</p>
                <p class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($stats['totalUsers']) }}</p>
                <p class="text-xs text-gray-500">Akun terdaftar</p>
            </div>
        </div>

        {{-- Ujian Berlangsung --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500 to-purple-600 opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <span class="text-3xl">📝</span>
                    </div>
                    <svg class="w-6 h-6 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Ujian Berlangsung</p>
                <p class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['activeExams'] }}</p>
                <p class="text-xs text-gray-500">Status "Ongoing"</p>
            </div>
        </div>

        {{-- Menunggu Konfirmasi --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-500 to-orange-600 opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <svg class="w-6 h-6 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Menunggu Konfirmasi</p>
                <p class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($stats['waitingConfirmation']) }}</p>
                <p class="text-xs text-gray-500">Pesanan perlu diverifikasi</p>
            </div>
        </div>
    </div>


    {{-- Pesanan Menunggu Konfirmasi --}}
    @if($stats['waitingConfirmation'] > 0)
    <div class="bg-gradient-to-br from-orange-50 to-red-50 rounded-2xl shadow-lg p-6 mb-8 border-2 border-orange-200">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center shadow-md">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">⚠️ Pesanan Menunggu Konfirmasi</h3>
                    <p class="text-sm text-gray-600">User sudah upload bukti transfer, butuh verifikasi segera</p>
                </div>
            </div>
            <div class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-5 py-2 rounded-full font-bold text-xl shadow-lg">
                {{ $waitingConfirmationOrders->count() }}
            </div>
        </div>

        @if($waitingConfirmationOrders->count() > 0)
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-orange-500 to-red-500 text-white">
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                    <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    Order ID
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                    <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    User
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                    <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                                    </svg>
                                    Paket
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                    <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                                    </svg>
                                    Total
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                    <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                    </svg>
                                    Waktu Upload
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">
                                    <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                    </svg>
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($waitingConfirmationOrders as $order)
                                <tr class="hover:bg-orange-50 transition-all duration-200">
                                    <td class="px-6 py-4">
                                        <span class="font-mono text-sm font-bold text-gray-900 bg-gray-100 px-3 py-1 rounded-lg">
                                            #{{ $order->id }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-full flex items-center justify-center flex-shrink-0">
                                                <span class="text-white font-bold text-sm">
                                                    {{ strtoupper(substr($order->user->name ?? 'N/A', 0, 2)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900 text-sm">{{ $order->user->name ?? 'User Dihapus' }}</p>
                                                <p class="text-xs text-gray-500">{{ $order->user->email ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col gap-1">
                                            @foreach($order->items->take(2) as $item)
                                                <span class="text-xs text-gray-700 font-medium">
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
                                    <td class="px-6 py-4">
                                        <span class="font-bold text-orange-600 text-sm">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm">
                                            <p class="text-gray-900 font-medium">{{ $order->updated_at->format('d M Y') }}</p>
                                            <p class="text-xs text-gray-500">{{ $order->updated_at->format('H:i') }} WIB</p>
                                            <p class="text-xs text-orange-600 font-semibold mt-1">
                                                {{ $order->updated_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" 
                                           class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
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

            <div class="mt-6 flex items-center justify-between">
                <p class="text-sm text-gray-700 font-medium">
                    Menampilkan {{ $waitingConfirmationOrders->count() }} pesanan terbaru yang menunggu konfirmasi
                </p>
                <a href="{{ route('admin.orders.index') }}?status=waiting_confirmation" 
                   class="bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white px-6 py-3 rounded-lg text-sm font-semibold transition-all duration-200 shadow-md hover:shadow-lg flex items-center gap-2 transform hover:scale-105">
                    <span>Lihat Semua Pesanan Menunggu</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        @else
            <div class="bg-white rounded-xl p-8 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-green-400 to-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-gray-700 font-semibold text-lg mb-1">Tidak ada pesanan yang menunggu konfirmasi</p>
                <p class="text-sm text-gray-500">Semua pesanan sudah diproses 🎉</p>
            </div>
        @endif
    </div>
    @endif

    {{-- Chart Penjualan & Pesanan Terbaru --}}
    <div class="grid lg:grid-cols-2 gap-6 mb-8">
        {{-- Penjualan Paket Chart --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Penjualan Paket (7 Hari Terakhir)</h3>
            </div>
            <div class="chart-container">
                <canvas id="salesChart" class="w-full h-full"></canvas>
            </div>
        </div>

        {{-- Pesanan Terbaru --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Pesanan Terbaru</h3>
            </div>
            <div class="space-y-3">
                @forelse($recentOrders as $order)
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl border border-gray-200 hover:shadow-md transition-all duration-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-bold text-sm">
                                    {{ strtoupper(substr($order->user->name ?? 'N/A', 0, 2)) }}
                                </span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $order->user->name ?? 'User Dihapus' }}</p>
                                <p class="text-sm text-gray-600">{{ $order->items->count() }} Paket</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-sm
                                @if($order->status == 'paid') text-green-600
                                @elseif($order->status == 'waiting_payment') text-orange-600
                                @else text-gray-600 @endif">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                        <p class="text-gray-500 font-medium">Belum ada pesanan terbaru</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.orders.index') }}" 
                   class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-green-500 to-emerald-500 text-white py-3 rounded-xl hover:from-green-600 hover:to-emerald-600 transition-all duration-200 font-semibold shadow-md hover:shadow-lg transform hover:scale-105">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    Lihat Semua Pesanan
                </a>
            </div>
        </div>
    </div>

    {{-- Ujian Serentak & Aksi Cepat (Kanan-Kiri Layout) --}}
    <div class="grid lg:grid-cols-2 gap-6">
        {{-- Ujian Serentak Berlangsung --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mr-3">
                        <span class="text-2xl">⏰</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Ujian Serentak Berlangsung</h3>
                </div>
                <a href="{{ route('admin.test-results.index') }}" 
                   class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center gap-1">
                    Lihat Hasil
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <div class="space-y-3">
                @forelse($todaySchedules as $schedule)
                    <a href="{{ route('admin.test-results.index') }}" 
                       class="block p-4 border-2 border-blue-200 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl hover:shadow-md transition-all duration-200 hover:border-blue-300">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="font-bold text-blue-900 mb-1">
                                    {{ $schedule->title }}
                                </p>
                                <p class="text-sm text-blue-700 mb-2">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $schedule->start_time->format('d M Y, H:i') }} - {{ $schedule->end_time->format('H:i') }} WIB
                                </p>
                                @if($schedule->start_time->isToday())
                                    <span class="inline-flex items-center text-xs text-blue-800 bg-blue-200 px-3 py-1 rounded-full font-semibold">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                        Dimulai hari ini
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-xs text-green-800 bg-green-200 px-3 py-1 rounded-full font-semibold">
                                        <svg class="w-3 h-3 mr-1 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Sedang berlangsung
                                    </span>
                                @endif
                            </div>
                            <div class="ml-3">
                                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-md">
                                    LIVE
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-gray-500 font-medium">Tidak ada ujian serentak yang sedang berlangsung</p>
                        <p class="text-sm text-gray-400 mt-1">Semua ujian sudah selesai atau belum dijadwalkan</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Aksi Cepat --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">⚡ Aksi Cepat</h3>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('admin.questions.create') }}" 
                   class="p-5 border-2 border-blue-200 rounded-xl hover:bg-blue-50 hover:border-blue-300 transition-all duration-200 text-center group hover:shadow-md">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">📝</div>
                    <div class="text-sm font-bold text-gray-800">Tambah Soal</div>
                    <div class="text-xs text-gray-500 mt-1">Buat soal baru</div>
                </a>
                <a href="{{ route('admin.packages.create') }}" 
                   class="p-5 border-2 border-green-200 rounded-xl hover:bg-green-50 hover:border-green-300 transition-all duration-200 text-center group hover:shadow-md">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">📦</div>
                    <div class="text-sm font-bold text-gray-800">Buat Paket</div>
                    <div class="text-xs text-gray-500 mt-1">Paket tryout baru</div>
                </a>
                <a href="{{ route('admin.scheduled-exams.create') }}" 
                   class="p-5 border-2 border-purple-200 rounded-xl hover:bg-purple-50 hover:border-purple-300 transition-all duration-200 text-center group hover:shadow-md">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">⏰</div>
                    <div class="text-sm font-bold text-gray-800">Jadwal Tes</div>
                    <div class="text-xs text-gray-500 mt-1">Tes serentak baru</div>
                </a>
                <a href="{{ route('admin.users.index') }}" 
                   class="p-5 border-2 border-orange-200 rounded-xl hover:bg-orange-50 hover:border-orange-300 transition-all duration-200 text-center group hover:shadow-md">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">👥</div>
                    <div class="text-sm font-bold text-gray-800">Kelola User</div>
                    <div class="text-xs text-gray-500 mt-1">Manajemen pengguna</div>
                </a>
            </div>
        </div>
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