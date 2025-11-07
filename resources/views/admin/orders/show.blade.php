@extends('layouts.admin')
@section('title', 'Verifikasi Pesanan ' . $order->invoice_number)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Modern Header Section --}}
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-2 tracking-tight">
                    🧾 Verifikasi Pesanan
                </h1>
                <div class="flex items-center text-sm md:text-base">
                    <svg class="w-5 h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-gray-600">Invoice: </span>
                    <span class="font-mono font-bold text-indigo-600 ml-1">#{{ $order->invoice_number }}</span>
                </div>
            </div>
            <a href="{{ route('admin.orders.index') }}" 
               class="inline-flex items-center bg-white text-gray-700 px-6 py-3 rounded-xl shadow-md border border-gray-300 hover:bg-gray-50 hover:shadow-lg transition-all duration-200 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>
    </div>

    {{-- Error Notification --}}
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-lg shadow-sm">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif
    {{-- Modern Grid Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT COLUMN: Payment Proof --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                {{-- Header --}}
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Bukti Pembayaran
                    </h3>
                </div>
                
                <div class="p-6">
                    @if($order->paymentProof)
                        {{-- Display Image --}}
                        <a href="{{ asset('storage/' . $order->paymentProof->proof_image_path) }}" 
                           target="_blank" 
                           class="block border-4 border-gray-200 rounded-2xl overflow-hidden hover:border-indigo-500 transition-all duration-300 shadow-md hover:shadow-2xl">
                            <img src="{{ asset('storage/' . $order->paymentProof->proof_image_path) }}" 
                                 alt="Bukti Pembayaran" 
                                 class="w-full h-auto object-contain bg-gray-50" 
                                 style="max-height: 800px;">
                        </a>
                        
                        {{-- Verification Actions --}}
                        @if($order->status == 'waiting_confirmation')
                            <div class="mt-8 pt-6 border-t-2 border-gray-200">
                                <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl p-6 mb-6 border border-indigo-200">
                                    <h3 class="text-lg font-bold text-gray-900 mb-2 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                        Aksi Verifikasi
                                    </h3>
                                    <p class="text-sm text-gray-600">Pilih tindakan untuk memverifikasi bukti pembayaran</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    {{-- APPROVE Form --}}
                                    <form action="{{ route('admin.orders.verify', $order->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" 
                                                class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white py-4 px-6 rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-200 font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center"
                                                onclick="return confirm('Yakin ingin MENYETUJUI pembayaran ini?\n\nPaket akan langsung diaktifkan untuk user.')">
                                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            Setujui
                                        </button>
                                    </form>
                                    
                                    {{-- REJECT Button (opens modal) --}}
                                    <button type="button" 
                                            onclick="openRejectModal()" 
                                            class="w-full bg-gradient-to-r from-red-500 to-red-600 text-white py-4 px-6 rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-200 font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center">
                                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Tolak
                                    </button>
                                </div>
                            </div>
                        
                        {{-- Approved Status --}}
                        @elseif($order->paymentProof->status == 'approved')
                            <div class="mt-6 bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-300 rounded-xl p-6 shadow-md">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-lg font-bold text-green-800">✅ Pembayaran Disetujui</h4>
                                        <p class="text-sm text-green-700 mt-1">Pembayaran ini sudah diterima dan paket telah diaktifkan untuk user.</p>
                                    </div>
                                </div>
                            </div>
                        
                        {{-- Rejected Status --}}
                        @elseif($order->paymentProof->status == 'rejected')
                            <div class="mt-6 bg-gradient-to-r from-red-50 to-red-50 border-2 border-red-300 rounded-xl p-6 shadow-md">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-lg font-bold text-red-800">❌ Pembayaran Ditolak</h4>
                                        <div class="mt-3 bg-white rounded-lg p-4 border border-red-200">
                                            <p class="text-sm font-semibold text-gray-700">Alasan Penolakan:</p>
                                            <p class="text-sm text-gray-900 mt-1">{{ $order->paymentProof->admin_notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                    @else
                        {{-- No Proof Uploaded --}}
                        <div class="text-center py-16 px-6 bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl border-2 border-dashed border-gray-300">
                            <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Bukti Pembayaran</h3>
                            <p class="text-gray-500">User belum meng-upload bukti pembayaran untuk pesanan ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: Order Details --}}
        <div class="lg:col-span-1 space-y-6">
            {{-- Order Information Card --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                {{-- Header --}}
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Detail Pesanan
                    </h3>
                </div>

                <div class="p-6 space-y-5">
                    {{-- Status Badge --}}
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Status Pesanan</label>
                        @if($order->status == 'paid')
                            <span class="px-4 py-2 inline-flex items-center text-sm leading-5 font-bold rounded-xl bg-green-100 text-green-800 border-2 border-green-300">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Sudah Bayar
                            </span>
                        @elseif($order->status == 'waiting_payment')
                            <span class="px-4 py-2 inline-flex items-center text-sm leading-5 font-bold rounded-xl bg-yellow-100 text-yellow-800 border-2 border-yellow-300">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                </svg>
                                Menunggu Bayar
                            </span>
                        @elseif($order->status == 'waiting_confirmation')
                            <span class="px-4 py-2 inline-flex items-center text-sm leading-5 font-bold rounded-xl bg-orange-100 text-orange-800 border-2 border-orange-300">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Menunggu Konfirmasi
                            </span>
                        @else
                            <span class="px-4 py-2 inline-flex items-center text-sm leading-5 font-bold rounded-xl bg-gray-100 text-gray-800 border-2 border-gray-300">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        @endif
                    </div>

                    {{-- User Info --}}
                    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-xl p-4 border border-indigo-200">
                        <label class="block text-xs font-bold text-indigo-600 uppercase tracking-wider mb-3">Informasi Pengguna</label>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-lg mr-3 shadow-md">
                                {{ strtoupper(substr($order->user->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <div class="text-base font-bold text-gray-900">{{ $order->user->name ?? 'User Dihapus' }}</div>
                                <div class="text-sm text-gray-600 flex items-center mt-1">
                                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                    </svg>
                                    {{ $order->user->email ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Total Amount --}}
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-4 border border-green-200">
                        <label class="block text-xs font-bold text-green-600 uppercase tracking-wider mb-2">Total Transfer</label>
                        <div class="text-3xl font-extrabold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                    </div>
                    
                    <div class="border-t-2 border-gray-200 pt-5">
                        <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                            </svg>
                            Item yang Dibeli
                        </h4>
                        <ul class="space-y-3">
                            @foreach($order->items as $item)
                                @php
                                    $expirationDate = null;
                                    if ($order->status == 'paid' && $order->user && $order->user->packages) {
                                        $userPackage = $order->user->packages->firstWhere('id', $item->package_id);
                                        if ($userPackage) {
                                            $expirationDate = $userPackage->pivot->expires_at;
                                        }
                                    }
                                @endphp

                                <li class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-4 border border-gray-200 hover:border-indigo-300 transition-all duration-200 hover:shadow-md">
                                    <div class="flex justify-between items-start mb-2">
                                        <span class="text-sm font-bold text-gray-900 flex-1">{{ $item->package->title ?? 'Produk Dihapus' }}</span>
                                        <span class="text-sm font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent ml-2">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    
                                    @if($expirationDate)
                                        <div class="flex items-center text-xs text-green-700 font-semibold bg-green-50 px-3 py-1 rounded-lg border border-green-200">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Aktif s/d: {{ \Carbon\Carbon::parse($expirationDate)->format('d M Y, H:i') }}
                                        </div>
                                    @elseif($order->status == 'paid')
                                        <div class="flex items-center text-xs text-green-700 font-semibold bg-green-50 px-3 py-1 rounded-lg border border-green-200">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Aktif: Selamanya (Lifetime)
                                        </div>
                                    @elseif($order->status == 'waiting_confirmation')
                                        <div class="flex items-center text-xs text-orange-700 font-semibold bg-orange-50 px-3 py-1 rounded-lg border border-orange-200">
                                            <svg class="w-4 h-4 mr-1 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                            </svg>
                                            Menunggu verifikasi...
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modern Rejection Modal with Alpine.js --}}
<div x-data="{ showRejectModal: false }" 
     x-show="showRejectModal"
     x-cloak
     @keydown.escape.window="showRejectModal = false"
     class="fixed inset-0 z-50 flex items-center justify-center p-4"
     style="display: none;">
    
    {{-- Backdrop with blur --}}
    <div x-show="showRejectModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="showRejectModal = false"
         class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm"></div>

    {{-- Modal Content --}}
    <div x-show="showRejectModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform scale-90"
         x-transition:enter-end="opacity-100 transform scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform scale-100"
         x-transition:leave-end="opacity-0 transform scale-90"
         class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden">
        
        {{-- Modal Header --}}
        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-5">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Tolak Pembayaran
                </h3>
                <button @click="showRejectModal = false" 
                        class="text-white hover:text-red-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Form Content --}}
        <form action="{{ route('admin.orders.verify', $order->id) }}" method="POST" class="p-6">
            @csrf
            <input type="hidden" name="action" value="reject">
            
            <div class="mb-6">
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-4">
                    <p class="text-sm text-red-800">
                        <strong>Perhatian:</strong> Tindakan ini akan menolak bukti pembayaran. User dapat meng-upload ulang bukti pembayaran yang baru.
                    </p>
                </div>

                <label for="admin_notes" class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    Alasan Penolakan <span class="text-red-500">*</span>
                </label>
                <textarea class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all" 
                          id="admin_notes" 
                          name="admin_notes" 
                          rows="4" 
                          placeholder="Contoh: Jumlah transfer tidak sesuai, bukti transfer blur/tidak jelas, rekening tujuan salah, dll." 
                          required></textarea>
                <p class="text-xs text-gray-500 mt-2">Berikan penjelasan yang jelas agar user memahami alasan penolakan.</p>
            </div>

            <div class="flex gap-3">
                <button type="button" 
                        @click="showRejectModal = false"
                        class="flex-1 bg-gray-200 text-gray-800 py-3 px-4 rounded-xl hover:bg-gray-300 transition-all duration-200 font-semibold">
                    Batal
                </button>
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-red-500 to-red-600 text-white py-3 px-4 rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl">
                    Tolak Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal() {
        // Trigger Alpine.js data
        window.dispatchEvent(new CustomEvent('open-reject-modal'));
    }
    
    // Listen for the event
    document.addEventListener('alpine:init', () => {
        window.addEventListener('open-reject-modal', () => {
            // Find the Alpine component and set showRejectModal to true
            const modalElement = document.querySelector('[x-data]');
            if (modalElement && modalElement.__x) {
                modalElement.__x.$data.showRejectModal = true;
            }
        });
    });
</script>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection