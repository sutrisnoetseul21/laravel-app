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
                                <span class="text-blue-600 font-medium">Keranjang Belanja</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
            
            {{-- Alert sukses/error --}}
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


            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                                <span class="mr-3">🛒</span>
                                Keranjang Belanja
                            </h2>
                            {{-- Tampilkan jumlah item dinamis --}}
                            <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm font-semibold">{{ $cartItems->count() }} Paket</span>
                        </div>

                        @forelse($cartItems as $item)
                        <div class="border border-gray-200 rounded-lg p-4 mb-4 card-hover">
                            <div class="flex items-start space-x-4">
                                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    <img src="{{ $item->package->thumbnail ? asset('storage/' . $item->package->thumbnail) : 'https://via.placeholder.com/100' }}" alt="{{ $item->package->title }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h3 class="font-semibold text-gray-800">{{ $item->package->title }}</h3>
                                            <p class="text-sm text-gray-600">{{ Str::limit($item->package->short_description, 60) }}</p>
                                            <span class="inline-block bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs font-medium mt-1">{{ $item->package->category->name ?? 'Kategori' }}</span>
                                        </div>
                                        {{-- (REVISI) Tombol Hapus menjadi form --}}
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 p-1" title="Hapus item">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm text-gray-500 line-through">Rp {{ number_format($item->package->original_price, 0, ',', '.') }}</span>
                                            <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs font-semibold">{{ $item->package->discount_percentage }}% OFF</span>
                                        </div>
                                        <div class="text-lg font-bold text-blue-600">Rp {{ number_format($item->package->sale_price, 0, ',', '.') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <div class="text-gray-400 text-4xl mb-3">🛒</div>
                            <p class="text-gray-500">Keranjang belanja Anda masih kosong.</p>
                        </div>
                        @endforelse

                        <div class="pt-4 border-t border-gray-200">
                            <a href="{{ route('packages.index.public') }}" class="text-blue-600 hover:text-blue-700 font-medium flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Lanjut Belanja
                            </a>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                            <span class="mr-3">⏳</span>
                            Pesanan Menunggu Pembayaran
                        </h2>

                        @forelse($pendingOrders as $order)
                        <div class="border border-orange-200 bg-orange-50 rounded-lg p-4 mb-4">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 mb-1">
                                        <span class="text-sm font-medium text-gray-600">{{ $order->invoice_number }}</span>
                                        {{-- Badge Status Dinamis --}}
                                        @if($order->status == 'waiting_payment')
                                            <span class="bg-orange-100 text-orange-600 px-2 py-1 rounded text-xs font-semibold">Menunggu Pembayaran</span>
                                        @elseif($order->status == 'waiting_confirmation')
                                            <span class="bg-indigo-100 text-indigo-600 px-2 py-1 rounded text-xs font-semibold">Menunggu Konfirmasi</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-500">Dibuat: {{ $order->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-bold text-gray-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                                    <p class="text-sm text-gray-500">{{ $order->items_count ?? $order->items->count() }} Paket</p>
                                </div>
                            </div>
                            
                            {{-- (REVISI) Conditional tombol berdasarkan payment proof --}}
                            <div class="flex space-x-3">
                                @if($order->paymentProof)
                                    {{-- Jika sudah upload bukti pembayaran --}}
                                    <a href="{{ route('order.show', $order) }}" 
                                       class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors font-medium text-sm text-center flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Cek Bukti Pembayaran
                                    </a>
                                @else
                                    {{-- Jika belum upload bukti pembayaran --}}
                                    <a href="{{ route('order.show', $order) }}" 
                                       class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm text-center">
                                        Lanjutkan Pembayaran
                                    </a>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <div class="text-gray-400 text-4xl mb-3">📋</div>
                            <p class="text-gray-500">Tidak ada pesanan yang menunggu pembayaran</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <div class="lg:col-span-1">
                    {{-- (REVISI) Tampilkan box ini HANYA jika keranjang ada isinya --}}
                    @if($cartItems->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Ringkasan Pesanan</h3>
                        
                        <div class="space-y-3 mb-6">
                            @foreach($cartItems as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 truncate pr-4" title="{{ $item->package->title }}">{{ $item->package->title }}</span>
                                <span class="text-gray-800 font-medium">Rp {{ number_format($item->package->sale_price, 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                        </div>

                        <div class="border-t border-gray-200 pt-4 space-y-3">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal ({{ $cartItems->count() }} paket)</span>
                                <span class="font-medium">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>

                            <div class="text-xs text-gray-400 text-center pt-2">
                                Kode unik dan PPN (jika ada) akan ditambahkan di halaman checkout.
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <div class="flex justify-between items-center mb-6">
                                <span class="text-lg font-semibold text-gray-800">Total</span>
                                <span class="text-2xl font-bold text-blue-600" id="totalPrice">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>

                            <a href="{{ route('checkout.index') }}" 
                                class="w-full bg-blue-600 text-white py-4 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg mb-3 block text-center"
                            >
                                Lanjut ke Pembayaran
                            </a>

                            <div class="text-center text-sm text-gray-500">
                                <div class="flex items-center justify-center space-x-1 mb-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    <span>Pembayaran 100% Aman</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- (BARU) Memanggil Footer --}}
    @include('partials.home.footer')

    {{-- (PENTING) Hapus semua JavaScript statis dari versi3, karena logika sudah ditangani Laravel --}}

</x-app-layout>