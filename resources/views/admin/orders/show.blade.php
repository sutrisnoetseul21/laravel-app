@extends('admin.layouts.admin')
@section('title', 'Verifikasi Pesanan ' . $order->invoice_number)

{{-- (BARU) Tambahkan style Tailwind & Font ke layout Anda --}}
@push('styles')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Inter', sans-serif;
    }
    /* Hapus 'container' bootstrap jika ada */
    .container {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    .modal-backdrop {
        backdrop-filter: blur(4px);
    }
</style>
@endpush

@section('content')
<div class="bg-gray-50 p-4 md:p-6 min-h-screen">
    <div class="max-w-7xl mx-auto">
        
        {{-- (BARU) Header Halaman & Tombol Kembali --}}
        <div class="mb-6 flex flex-col md:flex-row items-start md:items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-1">Verifikasi Pesanan</h1>
                <p class="text-gray-600">Invoice: <span class="font-medium text-blue-600">#{{ $order->invoice_number }}</span></p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="mt-3 md:mt-0 bg-white text-gray-700 px-4 py-2 rounded-lg shadow-sm border border-gray-300 hover:bg-gray-50 transition-colors text-sm font-medium">
                &larr; Kembali ke Daftar Pesanan
            </a>
        </div>

        {{-- (BARU) Menampilkan notifikasi 'error' dari controller --}}
        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg relative mb-6 shadow-sm" role="alert">
                <span class="block sm:inline font-medium">{{ session('error') }}</span>
            </div>
        @endif

        {{-- (BARU) Layout Grid 2 Kolom --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- KOLOM KIRI (LEBAR): BUKTI BAYAR & AKSI --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">🧾 Bukti Pembayaran</h3>
                    </div>
                    
                    <div class="p-6">
                        @if($order->paymentProof)
                            {{-- Tampilkan Gambar --}}

                            {{-- =============================================== --}}
                            {{-- !! PERBAIKAN DI SINI (BARIS 61 & 62) !! --}}
                            {{-- =============================================== --}}
                            <a href="{{ asset('storage/' . $order->paymentProof->proof_image_path) }}" target="_blank" class="block border-2 border-dashed border-gray-300 rounded-lg p-2 hover:border-blue-500 transition-colors">
                                <img src="{{ asset('storage/' . $order->paymentProof->proof_image_path) }}" alt="Bukti Pembayaran" class="w-full h-auto object-contain rounded-lg" style="max-height: 800px;">
                            </a>
                            
                            {{-- Tampilkan Aksi HANYA jika statusnya menunggu --}}
                            @if($order->status == 'waiting_confirmation')
                                <div class="mt-6 pt-6 border-t border-gray-200">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Verifikasi</h3>
                                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                                        
                                        {{-- FORM APPROVE --}}
                                        <form action="{{ route('admin.orders.verify', $order->id) }}" method="POST" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="action" value="approve">
                                            <button type="submit" class="w-full bg-green-600 text-white py-3 px-5 rounded-lg hover:bg-green-700 transition-colors font-medium text-base shadow-sm" onclick="return confirm('Yakin ingin MENYETUJUI pembayaran ini? Paket akan diaktifkan.')">
                                                <span class="text-lg">✅</span> Setujui (Approve)
                                            </button>
                                        </form>
                                        
                                        {{-- TOMBOL MODAL REJECT (BARU) --}}
                                        <button type="button" onclick="openRejectModal()" class="flex-1 w-full bg-red-600 text-white py-3 px-5 rounded-lg hover:bg-red-700 transition-colors font-medium text-base shadow-sm">
                                            <span class="text-lg">❌</span> Tolak (Reject)
                                        </button>
                                    </div>
                                </div>
                            
                            {{-- Status jika sudah disetujui --}}
                            @elseif($order->paymentProof->status == 'approved')
                                <div class="mt-6 bg-green-50 border border-green-300 text-green-800 p-4 rounded-lg">
                                    <strong class="font-semibold">Pembayaran ini sudah DITERIMA dan disetujui.</strong>
                                    <p class="text-sm">Paket untuk user telah diaktifkan.</p>
                                </div>
                            
                            {{-- Status jika sudah ditolak --}}
                            @elseif($order->paymentProof->status == 'rejected')
                                 <div class="mt-6 bg-red-50 border border-red-300 text-red-800 p-4 rounded-lg">
                                    <strong class="font-semibold">Pembayaran ini DITOLAK.</strong><br>
                                    <p class="mt-2 text-sm"><strong>Alasan:</strong> {{ $order->paymentProof->admin_notes }}</p>
                                 </div>
                            @endif

                        @else
                            {{-- Jika user belum upload --}}
                            <div class="text-center py-12 px-6 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                                <span class="text-5xl mb-3 block">📄</span>
                                <p class="text-lg font-medium text-gray-700">Belum Ada Bukti Pembayaran</p>
                                <p class="text-gray-500">User belum meng-upload bukti pembayaran untuk pesanan ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN (SEMPIT): DETAIL PESANAN --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">📋 Detail Pesanan</h3>
                    </div>
                    <div class="p-6 space-y-4">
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
                            $statusText = str_replace('_', ' ', $order->status);
                        @endphp
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Status</label>
                            <div class="text-gray-900 font-semibold capitalize">
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full status-badge {{ $badgeColor }}">
                                    {{ $statusText }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">User</label>
                            <div class="text-gray-900 font-semibold">{{ $order->user->name ?? 'User Dihapus' }}</div>
                            <div class="text-sm text-gray-500">{{ $order->user->email ?? '-' }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Total Transfer</label>
                            <div class="text-3xl font-bold text-blue-600">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </div>
                        </div>
                        
                        <hr class="pt-2">

                        <h4 class="text-base font-semibold text-gray-800">Item yang Dibeli:</h4>
                        <ul class="space-y-3">
                            {{-- (REVISI) Loop untuk menampilkan tanggal kedaluwarsa --}}
                            @foreach($order->items as $item)
                                @php
                                    $expirationDate = null;
                                    // Cek HANYA jika order sudah LUNAS dan data user-nya ada
                                    if ($order->status == 'paid' && $order->user && $order->user->packages) {
                                        
                                        // Cari paket ini di data langganan user
                                        $userPackage = $order->user->packages->firstWhere('id', $item->package_id);
                                        
                                        if ($userPackage) {
                                            $expirationDate = $userPackage->pivot->expires_at;
                                        }
                                    }
                                @endphp

                                {{-- Card Item --}}
                                <li class="block p-3 bg-gray-50 rounded-lg border border-gray-200">
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-gray-800 font-medium">{{ $item->package->title ?? 'Produk Dihapus' }}</span>
                                        <span class="text-gray-600 font-medium">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                    </div>
                                    
                                    {{-- (BARU) Tampilkan tanggal kedaluwarsa jika ada --}}
                                    @if($expirationDate)
                                        <div class="text-xs text-green-700 font-medium mt-1">
                                            Aktif s/d: {{ \Carbon\Carbon::parse($expirationDate)->format('d M Y, H:i') }}
                                        </div>
                                    @elseif($order->status == 'paid' && $userPackage && !$expirationDate)
                                         <div class="text-xs text-green-700 font-medium mt-1">
                                            Aktif: Selamanya (Lifetime)
                                        </div>
                                    @elseif($order->status == 'waiting_confirmation')
                                        <div class="text-xs text-orange-700 font-medium mt-1">
                                            Menunggu persetujuan...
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

{{-- (BARU) Modal Penolakan (Re-styled dengan Tailwind) --}}
<div id="rejection-modal" class="fixed inset-0 bg-black bg-opacity-50 modal-backdrop hidden flex items-center justify-center z-50 p-4">
   <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-xl transform transition-all">
      {{-- Form tetap sama, hanya styling diubah --}}
      <form action="{{ route('admin.orders.verify', $order->id) }}" method="POST">
          @csrf
          <input type="hidden" name="action" value="reject">
          
          <div class="text-center mb-4">
             <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4"><span class="text-red-600 text-3xl">❌</span>
             </div>
             <h3 class="text-xl font-bold text-gray-800 mb-2">Tolak Pembayaran</h3>
             <p class="text-gray-600">Berikan alasan penolakan pembayaran</p>
          </div>

          <div class="mb-4">
            <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan (Wajib Diisi):</label>
            <textarea class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" id="admin_notes" name="admin_notes" rows="3" placeholder="Contoh: Jumlah transfer tidak sesuai, bukti transfer blur/tidak jelas." required></textarea>
          </div>

          <div class="flex space-x-3">
            <button type="button" onclick="closeRejectModal()" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
                Batal
            </button>
            <button type="submit" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition-colors">
                Tolak Pembayaran
            </button>
          </div>
      </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const rejectionModal = document.getElementById('rejection-modal');

    function openRejectModal() {
        rejectionModal.classList.remove('hidden');
    }

    function closeRejectModal() {
        rejectionModal.classList.add('hidden');
    }

    // (Opsional) Tutup modal jika klik di luar area modal
    rejectionModal.addEventListener('click', function(event) {
        if (event.target === rejectionModal) {
            closeRejectModal();
        }
    });
</script>
@endpush