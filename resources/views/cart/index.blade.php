{{-- (BARU) Menggunakan layout Blade Component --}}
<x-app-layout>

    {{-- (BARU) Memanggil Header --}}
    @include('partials.home.header')

    <section class="py-8 bg-gray-50 min-h-screen" x-data="{ deleteItem: null }">
        <div class="container mx-auto px-6">
            <div class="mb-6">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="/" class="text-gray-700 hover:text-blue-600">Beranda</a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <span class="mx-2 text-gray-400">/</span>
                                <span class="text-blue-600 font-medium">Keranjang Belanja</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
            
            {{-- Alert sukses/error --}}
            @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-sm" role="alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-sm" role="alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('error') }}
                </div>
            </div>
            @endif


            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                                <svg class="w-7 h-7 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                Keranjang Belanja
                            </h2>
                            <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $cartItems->count() }} Paket
                            </span>
                        </div>

                        @forelse($cartItems as $item)
                        <div class="border border-gray-200 rounded-lg p-4 mb-4 hover:shadow-md transition-all duration-300">
                            <div class="flex items-start space-x-4">
                                <div class="w-20 h-20 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    @if($item->package->thumbnail)
                                    <img src="{{ asset('storage/' . $item->package->thumbnail) }}" alt="{{ $item->package->title }}" class="w-full h-full object-cover">
                                    @else
                                    <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-800 mb-1">{{ $item->package->title }}</h3>
                                            <p class="text-sm text-gray-600 mb-2">{{ Str::limit($item->package->short_description, 80) }}</p>
                                            <span class="inline-block bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs font-medium">
                                                {{ $item->package->category->name ?? 'Kategori' }}
                                            </span>
                                        </div>
                                        <button @click="deleteItem = {{ $item->id }}" class="text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition-colors" title="Hapus dari keranjang">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-100">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm text-gray-500 line-through">
                                                Rp {{ number_format($item->package->original_price, 0, ',', '.') }}
                                            </span>
                                            <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs font-semibold">
                                                {{ $item->package->discount_percentage }}% OFF
                                            </span>
                                        </div>
                                        <div class="text-lg font-bold text-blue-600">
                                            Rp {{ number_format($item->package->sale_price, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Delete Modal --}}
                            <div x-show="deleteItem === {{ $item->id }}" x-cloak class="fixed inset-0 z-50 overflow-y-auto" x-transition>
                                <div class="flex items-center justify-center min-h-screen px-4">
                                    <div @click="deleteItem = null" class="fixed inset-0 bg-gray-500/75 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
                                    
                                    <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full p-6 z-10">
                                        <div class="text-center">
                                            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Hapus dari Keranjang?</h3>
                                            <p class="text-sm text-gray-500 mb-6">
                                                Apakah Anda yakin ingin menghapus <strong>{{ $item->package->title }}</strong> dari keranjang?
                                            </p>
                                        </div>

                                        <div class="flex space-x-3">
                                            <button @click="deleteItem = null" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors font-medium">
                                                Batal
                                            </button>
                                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="flex-1">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition-colors font-medium">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12">
                            <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <p class="text-gray-500 text-lg font-medium">Keranjang belanja Anda masih kosong</p>
                            <p class="text-gray-400 text-sm mt-1">Mulai tambahkan paket belajar favorit Anda!</p>
                        </div>
                        @endforelse

                        @if($cartItems->isNotEmpty())
                        <div class="pt-4 border-t border-gray-200 mt-4">
                            <a href="{{ route('packages.index.public') }}" class="text-blue-600 hover:text-blue-700 font-medium inline-flex items-center group">
                                <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Lanjut Belanja
                            </a>
                        </div>
                        @endif
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                            <svg class="w-6 h-6 mr-3 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Pesanan Menunggu Pembayaran
                        </h2>

                        @forelse($pendingOrders as $order)
                        <div class="border border-orange-200 bg-orange-50 rounded-lg p-4 mb-4 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 mb-1">
                                        <span class="text-sm font-semibold text-gray-700">{{ $order->invoice_number }}</span>
                                        @if($order->status == 'waiting_payment')
                                        <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded-full text-xs font-semibold">Menunggu Pembayaran</span>
                                        @elseif($order->status == 'waiting_confirmation')
                                        <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full text-xs font-semibold">Menunggu Konfirmasi</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-bold text-gray-900">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </div>
                                    <p class="text-sm text-gray-600">{{ $order->items_count ?? $order->items->count() }} Paket</p>
                                </div>
                            </div>
                            
                            <div class="flex space-x-3 mt-4">
                                @if($order->paymentProof)
                                <a href="{{ route('order.show', $order) }}" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors font-medium text-sm text-center inline-flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Bukti Terkirim
                                </a>
                                @else
                                <a href="{{ route('order.show', $order) }}" class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm text-center">
                                    Lanjutkan Pembayaran
                                </a>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-gray-500">Tidak ada pesanan yang menunggu pembayaran</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <div class="lg:col-span-1">
                    @if($cartItems->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Ringkasan Pesanan</h3>
                        
                        <div class="space-y-3 mb-6 max-h-64 overflow-y-auto">
                            @foreach($cartItems as $item)
                            <div class="flex justify-between text-sm pb-3 border-b border-gray-100 last:border-0">
                                <span class="text-gray-600 truncate pr-4" title="{{ $item->package->title }}">
                                    {{ Str::limit($item->package->title, 30) }}
                                </span>
                                <span class="text-gray-800 font-medium whitespace-nowrap">
                                    Rp {{ number_format($item->package->sale_price, 0, ',', '.') }}
                                </span>
                            </div>
                            @endforeach
                        </div>

                        <div class="border-t border-gray-200 pt-4 space-y-3">
                            <div class="flex justify-between text-gray-700">
                                <span class="font-medium">Subtotal ({{ $cartItems->count() }} paket)</span>
                                <span class="font-semibold">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>

                            <div class="bg-blue-50 rounded-lg p-3 text-xs text-blue-700">
                                <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                Kode unik akan ditambahkan di halaman checkout
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <div class="flex justify-between items-center mb-6">
                                <span class="text-lg font-bold text-gray-800">Total</span>
                                <span class="text-2xl font-bold text-blue-600">
                                    Rp {{ number_format($totalPrice, 0, ',', '.') }}
                                </span>
                            </div>

                            <a href="{{ route('checkout.index') }}" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 font-semibold text-lg mb-3 block text-center shadow-lg hover:shadow-xl">
                                Lanjut ke Pembayaran
                            </a>

                            <div class="text-center text-sm text-gray-500 mt-4">
                                <div class="flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    <span class="font-medium">Pembayaran 100% Aman</span>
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