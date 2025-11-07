{{-- (BARU) Menggunakan layout Blade Component --}}
<x-app-layout>

    {{-- (BARU) Memanggil Header --}}
    @include('partials.home.header')

    <section class="py-8 bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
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
                <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-indigo-600 transition-colors font-medium">Keranjang</a>
                <span class="text-gray-400">/</span>
                <h1 class="text-lg font-semibold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Konfirmasi Checkout</h1>
            </div>

            <div class="text-center mb-10">
                <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-5 shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h1 class="text-4xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-3">Konfirmasi Checkout</h1>
                <p class="text-gray-600 text-lg">Periksa kembali pesanan Anda sebelum melanjutkan pembayaran</p>
            </div>

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="grid lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                            <div class="flex items-center justify-between mb-8">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mr-4">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                    <h2 class="text-3xl font-extrabold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                                        Item Pesanan
                                    </h2>
                                </div>
                                {{-- Data dinamis --}}
                                <span class="bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-700 px-4 py-2 rounded-full text-sm font-bold border border-blue-200">{{ $cartItems->count() }} Paket</span>
                            </div>

                            @foreach($cartItems as $item)
                            <div class="group border-2 border-gray-200 rounded-2xl p-6 mb-5 hover:shadow-xl hover:border-indigo-300 transition-all duration-300 transform hover:scale-[1.02] bg-gradient-to-br from-white to-gray-50">
                                <div class="flex items-start space-x-5">
                                    <div class="w-20 h-20 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl flex items-center justify-center flex-shrink-0 overflow-hidden shadow-md group-hover:shadow-xl transition-shadow">
                                         <img src="{{ $item->package->thumbnail ? asset('storage/' . $item->package->thumbnail) : 'https://via.placeholder.com/100' }}" alt="{{ $item->package->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-start mb-3">
                                            <div class="flex-1">
                                                <h3 class="font-bold text-gray-900 mb-2 text-lg group-hover:text-indigo-600 transition-colors">{{ $item->package->title }}</h3>
                                                <span class="inline-flex items-center bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-700 px-3 py-1.5 rounded-full text-xs font-bold border border-indigo-200">
                                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                                    </svg>
                                                    {{ $item->package->category->name ?? 'Kategori' }}
                                                </span>
                                            </div>
                                            <div class="text-right ml-4">
                                                <div class="text-sm text-gray-500 line-through mb-1">Rp {{ number_format($item->package->original_price, 0, ',', '.') }}</div>
                                                <div class="text-2xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Rp {{ number_format($item->package->sale_price, 0, ',', '.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            <div class="pt-6 border-t-2 border-gray-200 mt-6">
                                <a href="{{ route('cart.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-semibold group transition-colors">
                                    <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    Kembali ke Keranjang
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 p-8 sticky top-24">
                            <div class="flex items-center mb-8">
                                <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mr-3">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900">Ringkasan Pembayaran</h3>
                            </div>
                            
                            <div class="space-y-3 mb-6 max-h-64 overflow-y-auto pr-2">
                                @foreach($cartItems as $item)
                                <div class="flex justify-between text-sm pb-3 border-b border-gray-100 last:border-0">
                                    <span class="text-gray-700 truncate pr-4 font-medium" title="{{ $item->package->title }}">{{ $item->package->title }}</span>
                                    <span class="text-gray-900 font-bold whitespace-nowrap">Rp {{ number_format($item->package->sale_price, 0, ',', '.') }}</span>
                                </div>
                                @endforeach
                            </div>

                            <div class="border-t-2 border-gray-200 pt-4 space-y-3">
                                <div class="flex justify-between text-gray-700">
                                    <span class="font-semibold">Subtotal ({{ $cartItems->count() }} paket)</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                
                                <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-4 rounded-xl border-2 border-yellow-300">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <span class="text-gray-900 font-bold flex items-center">
                                                <svg class="w-5 h-5 mr-2 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                                </svg>
                                                Kode Unik
                                            </span>
                                            <div class="text-xs text-gray-600 mt-1">Untuk verifikasi otomatis</div>
                                        </div>
                                        <span class="text-gray-900 font-extrabold text-lg">Rp {{ number_format($uniqueCode, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t-2 border-gray-200 pt-6 mt-6">
                                <div class="flex justify-between items-center mb-8">
                                    <span class="text-xl font-bold text-gray-800">Total Pembayaran</span>
                                    <span class="text-3xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent" id="totalPrice">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                                </div>

                                {{-- (PENTING) Hidden input untuk dikirim ke Controller --}}
                                <input type="hidden" name="total_amount" value="{{ $totalAmount }}">
                                <input type="hidden" name="unique_code" value="{{ $uniqueCode }}">

                                <button 
                                    type="submit"
                                    class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 font-bold text-lg mb-4 shadow-lg hover:shadow-2xl transform hover:scale-105"
                                >
                                    <svg class="w-6 h-6 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Konfirmasi & Buat Pesanan
                                </button>

                                <div class="text-center text-sm">
                                    <div class="flex items-center justify-center space-x-2 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-3 border border-green-200">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                        <span class="font-bold text-green-700">Pembayaran 100% Aman</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 pt-6 border-t-2 border-gray-200">
                                <h4 class="font-bold text-gray-900 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Catatan Penting:
                                </h4>
                                <ul class="space-y-3 text-sm text-gray-700">
                                    <li class="flex items-start">
                                        <span class="text-indigo-500 mr-2 mt-0.5 font-bold">•</span>
                                        <span>Mohon transfer <strong class="text-gray-900">sesuai nominal</strong> total pembayaran (termasuk kode unik).</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-indigo-500 mr-2 mt-0.5 font-bold">•</span>
                                        <span>Pesanan akan dibuat dengan status <strong class="text-orange-600">"Menunggu Pembayaran"</strong> setelah Anda klik tombol di atas.</span>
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