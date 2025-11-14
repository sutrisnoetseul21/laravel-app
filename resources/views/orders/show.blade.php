<x-app-layout>

    <style>
        .file-preview {
            display: none;
        }
        .file-preview.show {
            display: block;
        }
        .upload-area.hidden {
            display: none;
        }
    </style>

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
                <h1 class="text-lg font-semibold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Detail Pesanan</h1>
            </div>

            {{-- Alert notifikasi dari Laravel --}}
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


            <div class="max-w-4xl mx-auto space-y-6">
                
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <div class="text-center mb-6">
                        
                        @if($order->status == 'waiting_payment')
                            <div class="w-24 h-24 bg-gradient-to-br from-orange-100 to-yellow-100 rounded-full flex items-center justify-center mx-auto mb-5 border-4 border-orange-50 shadow-lg">
                                <span class="text-4xl">📄</span>
                            </div>
                            <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Pesanan Dibuat</h2>
                            <div class="flex items-center justify-center space-x-3">
                                <span class="w-3 h-3 bg-orange-400 rounded-full animate-pulse"></span>
                                <span class="text-orange-600 font-bold text-lg">Menunggu Pembayaran</span>
                            </div>
                        @elseif($order->status == 'waiting_confirmation')
                            <div class="w-24 h-24 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-full flex items-center justify-center mx-auto mb-5 border-4 border-indigo-50 shadow-lg">
                                <span class="text-4xl">🔍</span>
                            </div>
                            <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Bukti Terkirim</h2>
                            <div class="flex items-center justify-center space-x-3">
                                <span class="w-3 h-3 bg-indigo-400 rounded-full animate-pulse"></span>
                                <span class="text-indigo-600 font-bold text-lg">Menunggu Konfirmasi Admin</span>
                            </div>
                        @elseif($order->status == 'paid')
                            <div class="w-24 h-24 bg-gradient-to-br from-green-100 to-emerald-100 rounded-full flex items-center justify-center mx-auto mb-5 border-4 border-green-50 shadow-lg">
                                <span class="text-4xl">✅</span>
                            </div>
                            <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Pembayaran Berhasil</h2>
                            <span class="text-green-600 font-bold text-lg">Pesanan Lunas</span>
                        @elseif($order->status == 'rejected')
                            <div class="w-24 h-24 bg-gradient-to-br from-red-100 to-pink-100 rounded-full flex items-center justify-center mx-auto mb-5 border-4 border-red-50 shadow-lg">
                                <span class="text-4xl">❌</span>
                            </div>
                            <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Pembayaran Ditolak</h2>
                            <span class="text-red-600 font-bold text-lg">Silakan Upload Ulang</span>
                        @endif
                        
                        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border-2 border-indigo-200 rounded-2xl p-6 mt-6">
                            <div class="text-sm text-indigo-600 mb-2 font-semibold">Kode Invoice</div>
                            <div class="text-3xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">{{ $order->invoice_number }}</div>
                        </div>
                    </div>
                </div>

                @if($order->status == 'paid')
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-xl text-gray-800 mb-6 font-semibold">Paket belajar Anda telah aktif!</p>
                    <a href="{{ route('user.dashboard') }}" class="inline-flex items-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 px-8 rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 font-bold shadow-lg hover:shadow-xl transform hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Mulai Belajar
                    </a>
                </div>
                @endif

                @if($order->status == 'rejected' && $order->paymentProof)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                     <div class="bg-gradient-to-r from-red-50 to-pink-50 border-2 border-red-200 rounded-xl p-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-pink-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-2xl">⚠️</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-red-900 mb-3 text-lg">Alasan Penolakan:</h4>
                                <p class="text-red-800 font-medium leading-relaxed">
                                    {{ $order->paymentProof->admin_notes ?? 'Silakan upload ulang bukti pembayaran yang valid.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($order->status != 'paid')
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <div class="flex items-center mb-8">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                                Ringkasan Pesanan
                            </h3>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            @php $subtotal = 0; @endphp
                            @foreach($order->items as $item)
                            <div class="flex justify-between text-sm pb-3 border-b border-gray-100 last:border-0">
                                <span class="text-gray-700 truncate pr-4 font-medium" title="{{ $item->package->title }}">{{ $item->package->title }}</span>
                                <span class="text-gray-900 font-bold">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                            </div>
                            @php $subtotal += $item->price; @endphp
                            @endforeach
                        </div>

                        <div class="border-t-2 border-gray-200 pt-4 space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-700 font-semibold">Subtotal ({{ $order->items->count() }} paket)</span>
                                <span class="text-gray-900 font-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-4 rounded-xl border-2 border-yellow-300">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-900 font-bold">Kode Unik</span>
                                    <span class="text-gray-900 font-extrabold text-lg" id="uniqueCode">Rp {{ number_format($order->unique_code, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="border-t-2 border-gray-200 pt-6 mt-6">
                            <div class="flex justify-between items-center">
                                <span class="text-xl font-bold text-gray-800">Total Pembayaran</span>
                                <span class="text-3xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent" id="totalPrice">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    @if(in_array($order->status, ['waiting_payment', 'rejected']))
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">
                                    Instruksi Pembayaran
                                </h3>
                            </div>
                            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border-2 border-yellow-300 rounded-xl p-5 mb-6">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-yellow-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                    <p class="text-yellow-800 font-semibold leading-relaxed">
                                        Silakan lakukan pembayaran dengan menyertakan <strong>seluruh total termasuk kode unik</strong> 
                                        untuk memudahkan proses verifikasi.
                                    </p>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div class="border-2 border-gray-200 rounded-xl p-5 hover:border-indigo-300 hover:shadow-md transition-all duration-200">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                                                <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-lg">Bank Rakyat Indonesia (BRI)</h4>
                                            <p class="text-gray-600 font-mono">678201010060533</p>
                                            <p class="text-sm text-gray-500">a.n. Riswanto, S.Pd.SD</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="border-2 border-gray-200 rounded-xl p-5 hover:border-indigo-300 hover:shadow-md transition-all duration-200">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                                            <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                                                <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-lg">Bank Rakyat Indonesia (BRI)</h4>
                                            <p class="text-gray-600 font-mono">127001003396531</p>
                                            <p class="text-sm text-gray-500">a.n. Sutrisno</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                    Upload Bukti Pembayaran
                                </h3>
                            </div>
                            
                            <form action="{{ route('order.uploadProof', $order) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-6">
                                    <label for="payment_proof_image" class="block text-gray-700 font-semibold mb-3 text-lg">
                                        File Bukti Transfer <span class="text-red-500">*</span>
                                    </label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-indigo-400 hover:bg-gradient-to-br hover:from-indigo-50 hover:to-purple-50 transition-all duration-200">
                                        <input 
                                            type="file" 
                                            id="payment_proof_image" 
                                            name="payment_proof_image"
                                            accept=".png,.jpg,.jpeg" 
                                            class="hidden" 
                                            onchange="handleFileSelect(event)"
                                            required
                                        >
                                        <div id="uploadArea" class="cursor-pointer" onclick="document.getElementById('payment_proof_image').click()">
                                            <div class="w-16 h-16 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-full flex items-center justify-center mb-4 mx-auto">
                                                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                                </svg>
                                            </div>
                                            <p class="text-gray-700 font-semibold mb-2">Klik untuk upload</p>
                                            <p class="text-sm text-gray-500">PNG, JPG maksimal 2MB</p>
                                        </div>
                                        <div id="filePreview" class="file-preview">
                                            <div class="flex items-center justify-center space-x-3 bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-300 rounded-xl p-4">
                                                <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                </div>
                                                <div class="text-left">
                                                    <p class="font-bold text-gray-800" id="fileName"></p>
                                                    <p class="text-sm text-gray-600" id="fileSize"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @error('payment_proof_image')
                                        <p class="text-red-500 text-sm mt-3 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                                <button 
                                    type="submit" 
                                    class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 rounded-xl hover:shadow-xl hover:scale-[1.02] transition-all duration-200 font-bold text-lg flex items-center justify-center"
                                >
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Konfirmasi Pembayaran
                                </button>
                            </form>
                            {{-- !! TOMBOL BATALKAN PESANAN DITAMBAHKAN DI SINI !! --}}
                            @if($order->status == 'waiting_payment')
                            <div class="mt-6 pt-6 border-t-2 border-gray-100">
                                <p class="text-sm text-center text-gray-600 mb-4 font-medium">Tidak jadi memesan?</p>
                                
                                {{-- Form untuk tombol Batal --}}
                                <form action="{{ route('order.cancel', $order) }}" method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Aksi ini tidak dapat diurungkan.');">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full bg-gradient-to-r from-red-600 to-pink-600 text-white py-4 rounded-xl hover:shadow-xl hover:scale-[1.02] transition-all duration-200 font-bold text-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        Batalkan Pesanan
                                    </button>
                                </form>
                            </div>
                            @endif
                            {{-- !! AKHIR BLOK TOMBOL BATAL !! --}}
                        </div>
                    @endif 

                    @if($order->status == 'waiting_confirmation')
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                Bukti Pembayaran Terkirim
                            </h3>
                        </div>
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-5 mb-6">
                            <div class="flex items-start space-x-3">
                                <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <p class="text-blue-800 font-semibold leading-relaxed">
                                    Tim kami akan memverifikasi pembayaran Anda dalam 1x24 jam. Terima kasih telah menunggu.
                                </p>
                            </div>
                        </div>
                        
                        @if($order->paymentProof)
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-6 mb-6">
                            <p class="text-sm font-semibold text-gray-700 mb-4">Bukti pembayaran yang Anda upload:</p>
                            <img src="{{ asset('storage/' . $order->paymentProof->proof_image_path) }}" 
                                 alt="Bukti Bayar" 
                                 class="w-full max-w-sm mx-auto rounded-xl shadow-lg border-2 border-white cursor-pointer hover:scale-105 hover:shadow-2xl transition-all duration-200"
                                 onclick="window.open(this.src, '_blank')">
                            <p class="text-xs text-gray-600 text-center mt-3 flex items-center justify-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Klik gambar untuk memperbesar
                            </p>
                        </div>
                        
                        {{-- Form Update Bukti Pembayaran --}}
                        <div class="border-t-2 border-gray-200 pt-6 mt-6">
                            <p class="text-sm text-gray-700 mb-4 font-semibold flex items-center">
                                <svg class="w-5 h-5 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                Salah upload? Anda bisa mengganti bukti pembayaran:
                            </p>
                            <form action="{{ route('order.uploadProof', $order) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-6">
                                    <label for="payment_proof_image_update" class="block font-semibold text-gray-700 mb-3">
                                        Upload Bukti Baru <span class="text-red-500">*</span>
                                    </label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-orange-400 hover:bg-gradient-to-br hover:from-orange-50 hover:to-yellow-50 transition-all duration-200">
                                        <input 
                                            type="file" 
                                            id="payment_proof_image_update" 
                                            name="payment_proof_image"
                                            accept=".png,.jpg,.jpeg" 
                                            class="hidden" 
                                            onchange="handleFileSelectUpdate(event)"
                                            required
                                        >
                                        <div id="uploadAreaUpdate" class="cursor-pointer" onclick="document.getElementById('payment_proof_image_update').click()">
                                            <div class="w-14 h-14 bg-gradient-to-br from-orange-100 to-yellow-100 rounded-full flex items-center justify-center mb-3 mx-auto">
                                                <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                                </svg>
                                            </div>
                                            <p class="text-gray-700 font-semibold mb-1">Klik untuk upload bukti baru</p>
                                            <p class="text-xs text-gray-500">PNG, JPG maksimal 2MB</p>
                                        </div>
                                        <div id="filePreviewUpdate" class="file-preview">
                                            <div class="flex items-center justify-center space-x-3 bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-300 rounded-xl p-4">
                                                <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                </div>
                                                <div class="text-left">
                                                    <p class="font-bold text-gray-800 text-sm" id="fileNameUpdate"></p>
                                                    <p class="text-xs text-gray-600" id="fileSizeUpdate"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @error('payment_proof_image')
                                        <p class="text-red-500 text-sm mt-3 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                                <button 
                                    type="submit" 
                                    class="w-full bg-gradient-to-r from-orange-600 to-yellow-600 text-white py-4 rounded-xl hover:shadow-xl hover:scale-[1.02] transition-all duration-200 font-bold text-lg flex items-center justify-center"
                                >
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    Update Bukti Pembayaran
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                    @endif

                @endif {{-- End if status != 'paid' --}}

            </div>
        </div>
    </section>

    @include('partials.home.footer')

    {{-- =============================================== --}}
    {{-- !! PERBAIKAN DI SINI !! --}}
    {{-- =============================================== --}}
    {{-- Ganti @push('scripts') menjadi <script> biasa --}}
    <script>
        function handleFileSelect(event) {
            const file = event.target.files[0];
            const uploadArea = document.getElementById('uploadArea');
            const filePreview = document.getElementById('filePreview');
            const fileNameEl = document.getElementById('fileName');
            const fileSizeEl = document.getElementById('fileSize');

            if (file) {
                // Check file size (2MB limit dari controller)
                if (file.size > 2 * 1024 * 1024) {
                    alert('File terlalu besar. Maksimal 2MB.');
                    event.target.value = '';
                    return;
                }

                const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Format file tidak didukung. Gunakan PNG, JPG, atau GIF.');
                    event.target.value = '';
                    return;
                }

                // Show file preview
                uploadArea.classList.add('hidden');
                filePreview.classList.add('show');
                fileNameEl.textContent = file.name;
                fileSizeEl.textContent = `${(file.size / 1024).toFixed(1)} KB`;
            } else {
                // No file selected
                uploadArea.classList.remove('hidden');
                filePreview.classList.remove('show');
            }
        }
        
        // Function untuk update bukti pembayaran
        function handleFileSelectUpdate(event) {
            const file = event.target.files[0];
            const uploadArea = document.getElementById('uploadAreaUpdate');
            const filePreview = document.getElementById('filePreviewUpdate');
            const fileNameEl = document.getElementById('fileNameUpdate');
            const fileSizeEl = document.getElementById('fileSizeUpdate');

            if (file) {
                // Check file size (2MB limit)
                if (file.size > 2 * 1024 * 1024) {
                    alert('File terlalu besar. Maksimal 2MB.');
                    event.target.value = '';
                    return;
                }

                const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Format file tidak didukung. Gunakan PNG, JPG, atau GIF.');
                    event.target.value = '';
                    return;
                }

                // Show file preview
                uploadArea.classList.add('hidden');
                filePreview.classList.add('show');
                fileNameEl.textContent = file.name;
                fileSizeEl.textContent = `${(file.size / 1024).toFixed(1)} KB`;
            } else {
                uploadArea.classList.remove('hidden');
                filePreview.classList.remove('show');
            }
        }
    </script>
    {{-- =============================================== --}}
    {{-- AKHIR PERBAIKAN --}}
    {{-- =============================================== --}}

</x-app-layout>