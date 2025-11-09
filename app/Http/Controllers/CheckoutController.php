<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // <-- (PENTING) Untuk transaksi
use Illuminate\Support\Str; // <-- (PENTING) Untuk invoice number
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentProof;
use App\Models\Package; //
use App\Models\User; //

class CheckoutController extends Controller
{
    /**
     * 1. Menampilkan halaman konfirmasi checkout.
     * Mengambil data dari keranjang (Cart).
     */
    public function index()
    {
        $user = Auth::user();
        $cartItems = $user->carts()->with('package')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        // Hitung total harga murni
        $subtotal = $cartItems->sum(function($item) {
            return $item->package->sale_price;
        });

        // Buat kode unik 3 digit (misal: 123)
        $uniqueCode = rand(100, 999);

        // Total yang HARUS dibayar
        $totalAmount = $subtotal + $uniqueCode;

        return view('checkout.index', compact('cartItems', 'subtotal', 'uniqueCode', 'totalAmount'));
    }

    /**
     * 2. Memproses pesanan (membuat Order).
     * Memindahkan data dari Cart ke Order & OrderItem.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $cartItems = $user->carts()->with('package')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong.');
        }

        // Ambil total dari request (yang sudah dihitung di halaman checkout)
        $totalAmount = $request->input('total_amount');
        $uniqueCode = $request->input('unique_code');

        // Gunakan DB Transaction, jika salah satu gagal, semua dibatalkan
        $order = DB::transaction(function () use ($user, $cartItems, $totalAmount, $uniqueCode) {
            
            // 1. Buat Order (Invoice)
            $order = Order::create([
                'user_id' => $user->id,
                'invoice_number' => 'INV-' . strtoupper(Str::random(6)) . time(),
                'total_amount' => $totalAmount,
                'unique_code' => $uniqueCode,
                'payment_method' => 'manual_transfer',
                'status' => 'waiting_payment', // Status: Menunggu Pembayaran
            ]);

            // 2. Pindahkan item dari Cart ke OrderItem
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'package_id' => $item->package_id,
                    'price' => $item->package->sale_price,
                ]);
            }

            // 3. Kosongkan Keranjang (Cart)
            $user->carts()->delete();

            return $order;
        });

        // 4. Arahkan user ke halaman instruksi pembayaran
        return redirect()->route('order.show', $order)->with('success', 'Pesanan Anda berhasil dibuat. Silakan lakukan pembayaran.');
    }

    /**
     * 3. Menampilkan halaman detail pesanan (Instruksi Bayar).
     */
    public function showOrder(Order $order)
    {
        // Pastikan user hanya bisa melihat order miliknya
        if ($order->user_id != Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        // Ambil data order beserta item dan bukti bayar (jika ada)
        $order->load('items.package', 'paymentProof');

        return view('orders.show', compact('order'));
    }

    /**
     * 4. Memproses upload bukti bayar.
     */
    public function uploadProof(Request $request, Order $order)
    {
        // Pastikan user hanya bisa upload ke order miliknya
        if ($order->user_id != Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        // Validasi file gambar
        $request->validate([
            'payment_proof_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048|dimensions:min_width=100,min_height=100,max_width=4000,max_height=4000', // Maks 2MB
        ]);

        // Cek apakah order masih menunggu pembayaran atau menunggu konfirmasi (untuk update)
        if (!in_array($order->status, ['waiting_payment', 'waiting_confirmation'])) {
             return back()->with('error', 'Status pesanan ini sudah berubah.');
        }

        // 1. Simpan gambar
        $path = $request->file('payment_proof_image')->store('payment_proofs', 'public');

        // 2. Cek apakah sudah ada payment proof sebelumnya
        $existingProof = $order->paymentProof;
        
        if ($existingProof) {
            // Update existing proof
            // Hapus file lama jika ada
            if ($existingProof->proof_image_path && \Storage::disk('public')->exists($existingProof->proof_image_path)) {
                \Storage::disk('public')->delete($existingProof->proof_image_path);
            }
            
            $existingProof->update([
                'proof_image_path' => $path,
                'status' => 'pending', // Reset status ke pending
                'admin_notes' => null, // Reset admin notes
            ]);
        } else {
            // Buat record baru
            PaymentProof::create([
                'order_id' => $order->id,
                'proof_image_path' => $path,
                'status' => 'pending',
            ]);
        }

        // 3. Update status Order
        $order->status = 'waiting_confirmation'; // Status: Menunggu Konfirmasi Admin
        $order->save();

        return back()->with('success', 'Bukti pembayaran berhasil di-upload. Admin akan segera memverifikasi.');
    }
    /**
     * 5. (BARU) Membatalkan pesanan oleh user.
     */
    public function cancelOrder(Order $order)
    {
        // 1. Pastikan user hanya bisa batalkan order miliknya
        if ($order->user_id != Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        // 2. Hanya boleh batalkan jika status 'waiting_payment'
        if ($order->status != 'waiting_payment') {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan (mungkin sudah dibayar atau sedang dikonfirmasi).');
        }

        // 3. Ubah status
        $order->status = 'cancelled';
        $order->save();

        // 4. Kembalikan ke halaman riwayat pesanan (jika ada) atau dashboard
        // Asumsi Anda punya halaman riwayat di 'user.history'
        // Jika tidak, ganti ke 'user.dashboard'
        return redirect()->route('user.history') 
                         ->with('success', 'Pesanan (Invoice: ' . $order->invoice_number . ') telah dibatalkan.');
    }
}