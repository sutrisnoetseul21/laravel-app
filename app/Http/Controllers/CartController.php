<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Package; //
use Illuminate\Support\Facades\Auth;

class CartController extends Controller {
    // Menampilkan halaman keranjang
   // Menampilkan halaman keranjang
    public function index() {
        $user = Auth::user(); // Kita panggil user dulu
        $cartItems = $user->carts()->with('package')->get(); // Ambil item + data paketnya
        $totalPrice = $cartItems->sum(function($item) {
            return $item->package->sale_price;
        });

        // (BARU) Ambil pesanan yang masih menunggu pembayaran atau konfirmasi
        $pendingOrders = $user->orders()
                             ->with('paymentProof') // Load relasi payment proof
                             ->whereIn('status', ['waiting_payment', 'waiting_confirmation'])
                             ->orderBy('created_at', 'desc')
                             ->get();

        // (DIUBAH) Kirim $pendingOrders ke view
        return view('cart.index', compact('cartItems', 'totalPrice', 'pendingOrders'));
    }

    // Menambah item ke keranjang
    public function store(Request $request) {
        $request->validate(['package_id' => 'required|exists:packages,id']);

        $user = Auth::user();
        $packageId = $request->package_id;

        // 1. Cek dulu, apakah user sudah punya paket ini?
        $ownership = $user->packages()->where('package_id', $packageId)->first();

            if ($ownership) {
                // User punya paket, cek apakah expired
                $isExpired = $ownership->pivot->expires_at && \Carbon\Carbon::parse($ownership->pivot->expires_at)->isPast();

                if (!$isExpired) {
                    // Jika BELUM expired, baru tampilkan error
                    return back()->with('error', 'Anda sudah memiliki paket ini (masih aktif).');
                }
                // Jika sudah expired, biarkan kode lanjut ke langkah #2 untuk membeli lagi.
            }

            // 2. Tambah ke keranjang (firstOrCreate akan mencegah duplikat)
            Cart::firstOrCreate(
                ['user_id' => $user->id, 'package_id' => $packageId]
            );

        return redirect()->route('cart.index')->with('success', 'Paket berhasil ditambahkan ke keranjang.');
    }

    // Menghapus item dari keranjang
    public function destroy(Cart $cart) {
        // Pastikan user hanya bisa hapus keranjang miliknya sendiri
        if ($cart->user_id != Auth::id()) {
            return back()->with('error', 'Aksi tidak diizinkan.');
        }
        $cart->delete();
        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}