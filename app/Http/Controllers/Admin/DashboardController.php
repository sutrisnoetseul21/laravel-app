<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\ScheduledExam;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin dengan data dinamis.
     */
    public function index()
    {
        // 1. Data untuk Kartu Statistik (Stats Cards)
        $stats = [
            'totalUsers' => User::where('role', 'user')->count(),
            'activeExams' => ScheduledExam::where('status', 'ongoing')->count(),
            
            // Hitung total paket terjual dari order_items yang sudah lunas
            'totalPackagesSold' => DB::table('order_items')
                                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                                ->where('orders.status', 'paid')
                                ->count(),
            
            // Hitung pendapatan bulan ini
            'revenueMonth' => Order::where('status', 'paid')
                                ->whereYear('created_at', now()->year)
                                ->whereMonth('created_at', now()->month)
                                ->sum('total_amount'),
        ];

        // 2. Data untuk Pesanan Terbaru (Ambil 5 terbaru)
        $recentOrders = Order::with('user', 'items') // Ambil relasi user dan items
                            ->latest()
                            ->take(5)
                            ->get();

        // 3. Data untuk Jadwal Tes Hari Ini
        $todaySchedules = ScheduledExam::whereDate('start_time', Carbon::today())
                                     ->orderBy('start_time', 'asc') // Urutkan dari yang paling pagi
                                     ->get();
        
        // 4. (Opsional) Data untuk Chart (Contoh sederhana)
        // Ini bisa Anda kembangkan lebih lanjut nanti
        $salesChartData = [
            'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            'data' => [12, 19, 3, 5, 2, 3, 10], // Ganti dengan data penjualan asli
        ];

        // Kirim semua data ke view
        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'todaySchedules',
            'salesChartData'
        ));
    }
}