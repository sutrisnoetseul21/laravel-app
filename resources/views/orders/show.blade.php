<x-app-layout>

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
        /* Kustomisasi untuk file upload */
        .file-preview { display: none; }
        .file-preview.show { display: block; }
        .upload-area.hidden { display: none; }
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
                                <span class="text-blue-600 font-medium">Detail Pesanan</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>

            {{-- Alert notifikasi dari Laravel --}}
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


            <div class="max-w-4xl mx-auto space-y-6">
                
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="text-center mb-6">
                        
                        @if($order->status == 'waiting_payment')
                            <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-3xl">📄</span>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Pesanan Dibuat</h2>
                            <div class="flex items-center justify-center space-x-2">
                                <span class="w-3 h-3 bg-orange-400 rounded-full animate-pulse"></span>
                                <span class="text-orange-600 font-semibold">Menunggu Pembayaran</span>
                            </div>
                        @elseif($order->status == 'waiting_confirmation')
                            <div class="w-20 h-20 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-3xl">🔍</span>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Bukti Terkirim</h2>
                            <div class="flex items-center justify-center space-x-2">
                                <span class="w-3 h-3 bg-indigo-400 rounded-full animate-pulse"></span>
                                <span class="text-indigo-600 font-semibold">Menunggu Konfirmasi Admin</span>
                            </div>
                        @elseif($order->status == 'paid')
                            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-3xl">✅</span>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Pembayaran Berhasil</h2>
                            <span class="text-green-600 font-semibold">Pesanan Lunas</span>
                        @elseif($order->status == 'rejected')
                             <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-3xl">❌</span>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Pembayaran Ditolak</h2>
                            <span class="text-red-600 font-semibold">Silakan Upload Ulang</span>
                        @endif
                        
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-4">
                            <div class="text-sm text-blue-600 mb-1">Kode Invoice</div>
                            <div class="text-2xl font-bold text-blue-800">{{ $order->invoice_number }}</div>
                        </div>
                    </div>
                </div>

                @if($order->status == 'paid')
                <div class="bg-white rounded-xl shadow-sm p-6 text-center">
                    <p class="text-lg text-gray-700 mb-4">Paket belajar Anda telah aktif!</p>
                    <a href="{{ route('user.dashboard') }}" class="bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                        Mulai Belajar
                    </a>
                </div>
                @endif

                @if($order->status == 'rejected' && $order->paymentProof)
                <div class="bg-white rounded-xl shadow-sm p-6">
                     <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-start space-x-3">
                            <span class="text-red-600 text-xl">⚠️</span>
                            <div>
                                <h4 class="font-semibold text-red-800 mb-2">Alasan Penolakan:</h4>
                                <p class="text-red-700 text-sm">
                                    {{ $order->paymentProof->admin_notes ?? 'Silakan upload ulang bukti pembayaran yang valid.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($order->status != 'paid')
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <span class="mr-3">📋</span>
                            Ringkasan Pesanan
                        </h3>
                        
                        <div class="space-y-3 mb-6">
                            @php $subtotal = 0; @endphp
                            @foreach($order->items as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 truncate pr-4" title="{{ $item->package->title }}">{{ $item->package->title }}</span>
                                <span class="text-gray-800">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                            </div>
                            @php $subtotal += $item->price; @endphp
                            @endforeach
                        </div>

                        <div class="border-t border-gray-200 pt-4 space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal ({{ $order->items->count() }} paket)</span>
                                <span class="text-gray-800">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm bg-yellow-50 p-3 rounded-lg border border-yellow-200">
                                <span class="text-gray-800 font-medium">Kode Unik</span>
                                <span class="text-gray-800 font-bold" id="uniqueCode">Rp {{ number_format($order->unique_code, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-semibold text-gray-800">Total Pembayaran</span>
                                <span class="text-2xl font-bold text-blue-600" id="totalPrice">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    @if(in_array($order->status, ['waiting_payment', 'rejected']))
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <span class="mr-3">💳</span>
                                Instruksi Pembayaran
                            </h3>
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                                <p class="text-yellow-700 text-sm">
                                    Silakan lakukan pembayaran dengan menyertakan <strong>seluruh total termasuk kode unik</strong> 
                                    untuk memudahkan proses verifikasi.
                                </p>
                            </div>
                            <div class="space-y-4">
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <h4 class="font-semibold text-gray-800">Bank BCA: 1234567890 (a.n. Bimbel Excellent)</h4>
                                </div>
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <h4 class="font-semibold text-gray-800">Bank Mandiri: 0987654321 (a.n. Bimbel Excellent)</h4>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <span class="mr-3">📤</span>
                                Upload Bukti Pembayaran
                            </h3>
                            
                            <form action="{{ route('order.uploadProof', $order) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-6">
                                    <label for="payment_proof_image" class="block text-sm font-medium text-gray-700 mb-2">
                                        File Bukti Transfer <span class="text-red-500">*</span>
                                    </label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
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
                                            <div class="text-4xl text-gray-400 mb-2">📁</div>
                                            <p class="text-gray-600 mb-1">Klik untuk upload</p>
                                            <p class="text-sm text-gray-500">PNG, JPG maksimal 2MB</p>
                                        </div>
                                        <div id="filePreview" class="file-preview">
                                            <div class="flex items-center justify-center space-x-3">
                                                <span class="text-green-500 text-2xl">✅</span>
                                                <div>
                                                    <p class="font-medium text-gray-800" id="fileName"></p>
                                                    <p class="text-sm text-gray-500" id="fileSize"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @error('payment_proof_image')
                                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button 
                                    type="submit" 
                                    class="w-full bg-blue-600 text-white py-4 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg"
                                >
                                    Konfirmasi Pembayaran
                                </button>
                            </form>
                            {{-- !! TOMBOL BATALKAN PESANAN DITAMBAHKAN DI SINI !! --}}
                            @if($order->status == 'waiting_payment')
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <p class="text-sm text-center text-gray-500 mb-2">Tidak jadi memesan?</p>
                                
                                {{-- Form untuk tombol Batal --}}
                                <form action="{{ route('order.cancel', $order) }}" method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Aksi ini tidak dapat diurungkan.');">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 transition-colors font-semibold text-base">
                                        Batalkan Pesanan
                                    </button>
                                </form>
                            </div>
                            @endif
                            {{-- !! AKHIR BLOK TOMBOL BATAL !! --}}
                        </div>
                    @endif 

                    @if($order->status == 'waiting_confirmation')
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                            <span class="mr-3">📤</span>
                            Bukti Pembayaran Terkirim
                        </h3>
                        <p class="text-gray-600 mb-4">Tim kami akan memverifikasi pembayaran Anda dalam 1x24 jam. Terima kasih telah menunggu.</p>
                        
                        @if($order->paymentProof)
                        <div class="bg-gray-50 rounded-lg p-4 mb-4">
                            <p class="text-sm text-gray-600 mb-2">Bukti pembayaran yang Anda upload:</p>
                            <img src="{{ asset('storage/' . $order->paymentProof->proof_image_path) }}" 
                                 alt="Bukti Bayar" 
                                 class="w-full max-w-sm mx-auto rounded-lg shadow-md border cursor-pointer hover:opacity-90"
                                 onclick="window.open(this.src, '_blank')">
                            <p class="text-xs text-gray-500 text-center mt-2">Klik gambar untuk memperbesar</p>
                        </div>
                        
                        {{-- Form Update Bukti Pembayaran --}}
                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <p class="text-sm text-gray-600 mb-3">Salah upload? Anda bisa mengganti bukti pembayaran:</p>
                            <form action="{{ route('order.uploadProof', $order) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-4">
                                    <label for="payment_proof_image_update" class="block text-sm font-medium text-gray-700 mb-2">
                                        Upload Bukti Baru <span class="text-red-500">*</span>
                                    </label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition-colors">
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
                                            <div class="text-3xl text-gray-400 mb-1">📁</div>
                                            <p class="text-sm text-gray-600 mb-1">Klik untuk upload bukti baru</p>
                                            <p class="text-xs text-gray-500">PNG, JPG maksimal 2MB</p>
                                        </div>
                                        <div id="filePreviewUpdate" class="file-preview">
                                            <div class="flex items-center justify-center space-x-3">
                                                <span class="text-green-500 text-2xl">✅</span>
                                                <div>
                                                    <p class="font-medium text-gray-800 text-sm" id="fileNameUpdate"></p>
                                                    <p class="text-xs text-gray-500" id="fileSizeUpdate"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @error('payment_proof_image')
                                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button 
                                    type="submit" 
                                    class="w-full bg-orange-600 text-white py-3 rounded-lg hover:bg-orange-700 transition-colors font-semibold"
                                >
                                    🔄 Update Bukti Pembayaran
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