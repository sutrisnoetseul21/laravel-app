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
            
            // Hitung pesanan menunggu konfirmasi
            'waitingConfirmation' => Order::where('status', 'waiting_confirmation')->count(),
        ];

        // 2. Data untuk Pesanan Terbaru (Ambil 5 terbaru)
        $recentOrders = Order::with('user', 'items') // Ambil relasi user dan items
                            ->latest()
                            ->take(5)
                            ->get();

        // 2b. Data untuk Pesanan Menunggu Konfirmasi
        $waitingConfirmationOrders = Order::with('user', 'items')
                            ->where('status', 'waiting_confirmation')
                            ->latest()
                            ->take(10) // Ambil 10 terbaru
                            ->get();

        // 3. Data untuk Jadwal Tes Hari Ini - Tes Serentak yang sedang ongoing
        // Menampilkan ujian serentak yang:
        // - Status ongoing (sedang berlangsung)
        // - Start time hari ini ATAU masih berlangsung (end_time >= sekarang)
        $todaySchedules = ScheduledExam::where('status', 'ongoing')
                                     ->where(function($query) {
                                         $query->whereDate('start_time', Carbon::today())
                                               ->orWhere(function($q) {
                                                   // Atau ujian yang dimulai sebelumnya tapi masih berlangsung
                                                   $q->where('start_time', '<=', Carbon::now())
                                                     ->where('end_time', '>=', Carbon::now());
                                               });
                                     })
                                     ->orderBy('start_time', 'asc')
                                     ->get();
        
        // 4. Data Chart Penjualan 7 Hari Terakhir
        $salesChartData = $this->getSalesChartData();

        // Kirim semua data ke view
        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'waitingConfirmationOrders',
            'todaySchedules',
            'salesChartData'
        ));
    }

    /**
     * Mengambil data penjualan 7 hari terakhir untuk chart
     */
    private function getSalesChartData()
    {
        $labels = [];
        $data = [];
        
        // Looping 7 hari terakhir (dari 6 hari lalu sampai hari ini)
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            
            // Format label hari (Sen, Sel, Rab, dst)
            $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            $labels[] = $dayNames[$date->dayOfWeek];
            
            // Hitung jumlah paket terjual pada tanggal tersebut
            $salesCount = DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->whereDate('orders.created_at', $date->toDateString())
                ->where('orders.status', 'paid')
                ->count();
            
            $data[] = $salesCount;
        }
        
        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
}