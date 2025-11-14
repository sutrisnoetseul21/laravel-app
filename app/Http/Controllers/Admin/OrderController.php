<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- (PENTING) Untuk Transaksi Database
use App\Models\User; //
use App\Models\Package; //
use Carbon\Carbon; // <-- (PERBAIKAN) Tambahkan baris ini

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan.
     */
    public function index(Request $request)
    {
        // Ambil pesanan, urutkan dari yang paling butuh perhatian
        $query = Order::with('user')->latest();

        // (Opsional) Filter berdasarkan status
        // (Perbaikan: tambahkan '&& $request->status' agar nilai kosong tidak ikut terfilter)
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(20);

        // (BARU) Ambil data untuk stats cards
        $stats = [
            'total' => Order::count(),
            'paid' => Order::where('status', 'paid')->count(),
            'waiting_payment' => Order::where('status', 'waiting_payment')->count(),
            'waiting_confirmation' => Order::where('status', 'waiting_confirmation')->count(),
        ];

        // (BARU) Kirim stats dan orders ke view
        return view('admin.orders.index', compact('orders', 'stats'));
    }

    /**
     * Menampilkan detail pesanan untuk verifikasi.
     */
    public function show(Order $order)
    {
        // Ambil semua relasi terkait: user, items, paket di dalam items, dan bukti bayar
        $order->load('user', 'items.package', 'paymentProof');
        if ($order->status == 'paid' && $order->user) {
            $order->user->load('packages'); // 'packages' adalah relasi di model User
        }
        return view('admin.orders.show', compact('order'));
    }

    /**
     * (INI INTI-nya) Memproses Approve atau Reject
     */
public function verify(Request $request, Order $order)
    {
        // 1. Validasi (Sudah Benar)
        $request->validate([
            'action' => 'required|in:approve,reject',
            'admin_notes' => 'required_if:action,reject|string|nullable',
        ]);

        // 2. Cek Status (Sudah Benar)
        if ($order->status != 'waiting_confirmation' || !$order->paymentProof) {
            return back()->with('error', 'Status pesanan ini tidak valid untuk diverifikasi.');
        }

        // ===================================
        // == JIKA ADMIN KLIK "APPROVE" ==
        // ===================================
        if ($request->action == 'approve') {
            
            // (REVISI) Kita perlu memuat relasi 'items.package' di sini
            // karena $order ini adalah hasil fetch baru dari request,
            // tidak sama dengan $order di metode show()
            $order->load('items.package');
            
            DB::transaction(function () use ($order) {
                
                // 1. Update status Order (Sudah Benar)
                $order->status = 'paid'; // LUNAS
                $order->save();

                // 2. Update status Bukti Bayar (Sudah Benar)
                $order->paymentProof->status = 'approved';
                $order->paymentProof->save();

                // ==========================================================
                // 3. (REVISI LOGIKA) Berikan akses paket ke user
                // ==========================================================
                
                $packagesToSync = []; // Siapkan array kosong
                $now = Carbon::now(); // Ambil waktu saat ini

                // Loop setiap item (paket) dalam pesanan
                foreach ($order->items as $item) {
                    // Ambil durasi hari dari paket
                    $duration = $item->package->validity_days; 
                    
                    $expirationDate = null; // Default: null (berlaku selamanya)

                    // Jika durasi diset (misal: 3 hari)
                    if ($duration) {
                        // Hitung tanggal kedaluwarsa: Hari ini + durasi
                        $expirationDate = $now->copy()->addDays($duration);
                    }

                    // Buat array untuk data pivot
                    // Format: [package_id => ['kolom_pivot' => 'nilai']]
                    $packagesToSync[$item->package_id] = [
                        'expires_at' => $expirationDate
                    ];
                }
                
                // 'syncWithoutDetaching' akan menambahkan relasi baru
                // dengan data pivot 'expires_at' yang sudah kita siapkan.
                $order->user->packages()->syncWithoutDetaching($packagesToSync);
                // ==========================================================
                // AKHIR REVISI
                // ==========================================================

            });

            return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil disetujui. Paket telah diaktifkan untuk user.');
        }

        // ===================================
        // == JIKA ADMIN KLIK "REJECT" ==
        // ===================================
        if ($request->action == 'reject') {
            
            DB::transaction(function () use ($order, $request) {
                // 1. Update status Order (Kembali ke 'Menunggu Pembayaran')
                $order->status = 'waiting_payment'; // KEMBALI agar user bisa upload ulang
                $order->save();

                // 2. Update status Bukti Bayar
                $order->paymentProof->status = 'rejected';
                $order->paymentProof->admin_notes = $request->admin_notes; // Simpan catatan
                $order->paymentProof->save();

                // (PENTING) Di sini kita TIDAK menghapus file bukti bayarnya,
                // agar user bisa melihat apa yang salah.
            });

            return redirect()->route('admin.orders.index')->with('success', 'Pesanan ditolak dan telah dikembalikan ke user.');
        }

        return back()->with('error', 'Terjadi kesalahan.');
    }
}