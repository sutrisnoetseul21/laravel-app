{{-- (BARU) Menggunakan layout Blade Component --}}
<x-app-layout>

    {{-- (BARU) Memanggil Header --}}
    @include('partials.home.header')

    @push('styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
    </style>
    @endpush

    <section class="py-8 bg-gray-50 min-h-screen">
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
                                <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-blue-600">Keranjang</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <span class="mx-2 text-gray-400">/</span>
                                <span class="text-blue-600 font-medium">Konfirmasi Checkout</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Konfirmasi Checkout</h1>
                <p class="text-gray-600">Periksa kembali pesanan Anda sebelum melanjutkan pembayaran</p>
            </div>

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="grid lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                                    <span class="mr-3">📦</span>
                                    Item Pesanan
                                </h2>
                                {{-- Data dinamis --}}
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm font-semibold">{{ $cartItems->count() }} Paket</span>
                            </div>

                            @foreach($cartItems as $item)
                            <div class="border border-gray-200 rounded-lg p-4 mb-4 card-hover">
                                <div class="flex items-start space-x-4">
                                    <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                         <img src="{{ $item->package->thumbnail ? asset('storage/' . $item->package->thumbnail) : 'https://via.placeholder.com/100' }}" alt="{{ $item->package->title }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-start mb-2">
                                            <div>
                                                <h3 class="font-semibold text-gray-800">{{ $item->package->title }}</h3>
                                                <p class="text-sm text-gray-600">{{ $item->package->category->name ?? 'Kategori' }}</p>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-sm text-gray-500 line-through">Rp {{ number_format($item->package->original_price, 0, ',', '.') }}</div>
                                                <div class="text-lg font-bold text-blue-600">Rp {{ number_format($item->package->sale_price, 0, ',', '.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            <div class="pt-4 border-t border-gray-200">
                                <a href="{{ route('cart.index') }}" class="text-blue-600 hover:text-blue-700 font-medium flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    Kembali ke Keranjang
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                            <h3 class="text-xl font-bold text-gray-800 mb-6">Ringkasan Pembayaran</h3>
                            
                            <div class="space-y-3 mb-6">
                                @foreach($cartItems as $item)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 truncate pr-4" title="{{ $item->package->title }}">{{ $item->package->title }}</span>
                                    <span class="text-gray-800 font-medium">Rp {{ number_format($item->package->sale_price, 0, ',', '.') }}</span>
                                </div>
                                @endforeach
                            </div>

                            <div class="border-t border-gray-200 pt-4 space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal ({{ $cartItems->count() }} paket)</span>
                                    <span class="text-gray-800 font-medium">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                
                                <div class="flex justify-between text-sm bg-yellow-50 p-3 rounded-lg border border-yellow-200">
                                    <div>
                                        <span class="text-gray-800 font-medium">Kode Unik</span>
                                        <div class="text-xs text-gray-500 mt-1">Untuk verifikasi otomatis</div>
                                    </div>
                                    <span class="text-gray-800 font-bold">Rp {{ number_format($uniqueCode, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-4 mt-4">
                                <div class="flex justify-between items-center mb-6">
                                    <span class="text-lg font-semibold text-gray-800">Total Pembayaran</span>
                                    <span class="text-2xl font-bold text-blue-600" id="totalPrice">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                                </div>

                                {{-- (PENTING) Hidden input untuk dikirim ke Controller --}}
                                <input type="hidden" name="total_amount" value="{{ $totalAmount }}">
                                <input type="hidden" name="unique_code" value="{{ $uniqueCode }}">

                                <button 
                                    type="submit"
                                    class="w-full bg-blue-600 text-white py-4 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg mb-3"
                                >
                                    Konfirmasi & Buat Pesanan
                                </button>

                                <div class="text-center text-sm text-gray-500">
                                    <div class="flex items-center justify-center space-x-1 mb-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                        </svg>
                                        <span>Pembayaran 100% Aman</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <h4 class="font-semibold text-gray-800 mb-3">Catatan Penting:</h4>
                                <ul class="space-y-2 text-sm text-gray-600">
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2 mt-0.5">•</span>
                                        <span>Mohon transfer <strong>sesuai nominal</strong> total pembayaran (termasuk kode unik).</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2 mt-0.5">•</span>
                                        <span>Pesanan akan dibuat dengan status "Menunggu Pembayaran" setelah Anda klik tombol di atas.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </form> {{-- Akhir Form --}}
        </div>
    </section>

    {{-- (BARU) Memanggil Footer --}}
    @include('partials.home.footer')

</x-app-layout>