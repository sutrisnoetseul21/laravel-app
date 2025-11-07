{{-- (BARU) Menggunakan layout Blade Component --}}
<x-app-layout>

    {{-- (BARU) Memanggil Header --}}
    @include('partials.home.header')

    <section class="py-8 bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen" x-data="{ deleteItem: null }">
        <div class="container mx-auto px-6">
            {{-- Breadcrumb Navigation --}}
            <div class="flex items-center space-x-3 mb-8">
                <a href="/" class="inline-flex items-center text-gray-600 hover:text-indigo-600 transition-colors duration-200 group">
                    <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="font-medium">Beranda</span>
                </a>
                <span class="text-gray-400">/</span>
                <h1 class="text-lg font-semibold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Keranjang Belanja</h1>
            </div>
            
            
            {{-- Alert sukses/error --}}
            @if(session('success'))
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-700 p-4 rounded-xl mb-6 shadow-lg" role="alert" x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-green-700 hover:text-green-900">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl mb-6 shadow-lg" role="alert" x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-semibold">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-red-700 hover:text-red-900">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
            @endif
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                    Keranjang Belanja
                                </h2>
                            </div>
                            <span class="bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-700 px-4 py-2 rounded-full text-sm font-bold border border-indigo-200">
                                {{ $cartItems->count() }} Paket
                            </span>
                        </div>

                        @forelse($cartItems as $item)
                        <div class="group border-2 border-gray-200 rounded-2xl p-6 mb-5 hover:shadow-2xl hover:border-indigo-300 transition-all duration-300 transform hover:scale-[1.02] bg-gradient-to-br from-white to-gray-50">
                            <div class="flex items-start space-x-5">
                                <div class="w-24 h-24 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl flex items-center justify-center flex-shrink-0 overflow-hidden shadow-md group-hover:shadow-xl transition-shadow">
                                    @if($item->package->thumbnail)
                                    <img src="{{ asset('storage/' . $item->package->thumbnail) }}" alt="{{ $item->package->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                    @else
                                    <svg class="w-12 h-12 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex-1">
                                            <h3 class="font-bold text-gray-900 mb-2 text-lg group-hover:text-indigo-600 transition-colors">{{ $item->package->title }}</h3>
                                            <p class="text-sm text-gray-600 mb-3 leading-relaxed">{{ Str::limit($item->package->short_description, 100) }}</p>
                                            <span class="inline-flex items-center bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-700 px-3 py-1.5 rounded-full text-xs font-bold border border-indigo-200">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                                </svg>
                                                {{ $item->package->category->name ?? 'Kategori' }}
                                            </span>
                                        </div>
                                        <button @click="deleteItem = {{ $item->id }}" class="text-red-500 hover:text-white hover:bg-red-500 p-2.5 rounded-xl transition-all duration-200 ml-4 border-2 border-transparent hover:border-red-500 group" title="Hapus dari keranjang">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-200">
                                        <div class="flex items-center space-x-3">
                                            <span class="text-sm text-gray-500 line-through">
                                                Rp {{ number_format($item->package->original_price, 0, ',', '.') }}
                                            </span>
                                            <span class="bg-gradient-to-r from-pink-500 to-red-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-md">
                                                {{ $item->package->discount_percentage }}% OFF
                                            </span>
                                        </div>
                                        <div class="text-2xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                            Rp {{ number_format($item->package->sale_price, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Delete Modal --}}
                            <div x-show="deleteItem === {{ $item->id }}" x-cloak class="fixed inset-0 z-50 overflow-y-auto" x-transition>
                                <div class="flex items-center justify-center min-h-screen px-4">
                                    <div @click="deleteItem = null" class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
                                    
                                    <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 z-10 transform transition-all">
                                        <div class="text-center">
                                            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-gradient-to-br from-red-100 to-pink-100 mb-5 border-4 border-red-50">
                                                <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Hapus dari Keranjang?</h3>
                                            <p class="text-sm text-gray-600 mb-8 leading-relaxed">
                                                Apakah Anda yakin ingin menghapus <strong class="text-gray-900">{{ $item->package->title }}</strong> dari keranjang?
                                            </p>
                                        </div>

                                        <div class="flex space-x-4">
                                            <button @click="deleteItem = null" class="flex-1 bg-gray-200 text-gray-800 py-3 px-6 rounded-xl hover:bg-gray-300 transition-all duration-200 font-semibold shadow-md hover:shadow-lg">
                                                Batal
                                            </button>
                                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="flex-1">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-pink-600 text-white py-3 px-6 rounded-xl hover:from-red-700 hover:to-pink-700 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-16">
                            <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">Keranjang Belanja Kosong</h3>
                            <p class="text-gray-500 text-base mb-8">Mulai tambahkan paket belajar favorit Anda!</p>
                            <a href="{{ route('packages.index.public') }}" class="inline-flex items-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 px-8 rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Jelajahi Paket Belajar
                            </a>
                        </div>
                        @endforelse

                        @if($cartItems->isNotEmpty())
                        <div class="pt-6 border-t-2 border-gray-200 mt-6">
                            <a href="{{ route('packages.index.public') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-semibold group transition-colors">
                                <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Lanjut Belanja
                            </a>
                        </div>
                        @endif
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">
                                Pesanan Menunggu Pembayaran
                            </h2>
                        </div>

                        @forelse($pendingOrders as $order)
                        <div class="border-2 border-orange-200 bg-gradient-to-br from-orange-50 to-yellow-50 rounded-2xl p-6 mb-5 hover:shadow-xl transition-all duration-300 transform hover:scale-[1.02]">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2 mb-2">
                                        <span class="text-sm font-bold text-gray-900">{{ $order->invoice_number }}</span>
                                        @if($order->status == 'waiting_payment')
                                        <span class="bg-gradient-to-r from-orange-100 to-yellow-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold border border-orange-300">
                                            ⏳ Menunggu Pembayaran
                                        </span>
                                        @elseif($order->status == 'waiting_confirmation')
                                        <span class="bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold border border-indigo-300">
                                            ⏳ Menunggu Konfirmasi
                                        </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-extrabold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1">{{ $order->items_count ?? $order->items->count() }} Paket</p>
                                </div>
                            </div>
                            
                            <div class="flex space-x-3 mt-5">
                                @if($order->paymentProof)
                                <a href="{{ route('order.show', $order) }}" class="flex-1 bg-gradient-to-r from-green-600 to-emerald-600 text-white py-3 px-4 rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all duration-200 font-semibold text-sm text-center inline-flex items-center justify-center shadow-lg hover:shadow-xl transform hover:scale-105">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Bukti Terkirim
                                </a>
                                @else
                                <a href="{{ route('order.show', $order) }}" class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 px-4 rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 font-semibold text-sm text-center shadow-lg hover:shadow-xl transform hover:scale-105">
                                    Lanjutkan Pembayaran
                                </a>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12">
                            <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center">
                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <p class="text-gray-500 font-medium">Tidak ada pesanan yang menunggu pembayaran</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <div class="lg:col-span-1">
                    @if($cartItems->isNotEmpty())
                    <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 p-8 sticky top-24">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900">Ringkasan Pesanan</h3>
                        </div>
                        
                        <div class="space-y-3 mb-6 max-h-64 overflow-y-auto pr-2">
                            @foreach($cartItems as $item)
                            <div class="flex justify-between text-sm pb-3 border-b border-gray-100 last:border-0">
                                <span class="text-gray-700 truncate pr-4 font-medium" title="{{ $item->package->title }}">
                                    {{ Str::limit($item->package->title, 30) }}
                                </span>
                                <span class="text-gray-900 font-bold whitespace-nowrap">
                                    Rp {{ number_format($item->package->sale_price, 0, ',', '.') }}
                                </span>
                            </div>
                            @endforeach
                        </div>

                        <div class="border-t-2 border-gray-200 pt-4 space-y-3">
                            <div class="flex justify-between text-gray-700">
                                <span class="font-semibold">Subtotal ({{ $cartItems->count() }} paket)</span>
                                <span class="font-bold text-gray-900">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>

                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 text-xs text-indigo-700 border border-indigo-200">
                                <svg class="w-5 h-5 inline mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <span class="font-semibold">Kode unik akan ditambahkan di halaman checkout</span>
                            </div>
                        </div>

                        <div class="border-t-2 border-gray-200 pt-6 mt-6">
                            <div class="flex justify-between items-center mb-8">
                                <span class="text-xl font-bold text-gray-800">Total</span>
                                <span class="text-3xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                    Rp {{ number_format($totalPrice, 0, ',', '.') }}
                                </span>
                            </div>

                            <a href="{{ route('checkout.index') }}" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 font-bold text-lg mb-4 block text-center shadow-lg hover:shadow-2xl transform hover:scale-105">
                                <svg class="w-6 h-6 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Lanjut ke Pembayaran
                            </a>

                            <div class="text-center text-sm mt-6">
                                <div class="flex items-center justify-center space-x-2 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-3 border border-green-200">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    <span class="font-bold text-green-700">Pembayaran 100% Aman</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @include('partials.home.footer')

    @push('styles')
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @endpush
</x-app-layout>