<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        // Statistik dasar
        $totalProducts = DB::table('produk')->count();
        $totalMembers = DB::table('user')->where('role', 'pembeli')->count();
        $totalPoints = (int) DB::table('user')->where('role', 'pembeli')->sum('total_poin');

        $totalRevenue = DB::table('pesanan')
            ->where('status_pesanan', 'selesai')
            ->sum('total_harga');

        // ✅ Filter bulan & tahun (default: bulan & tahun sekarang)
        $filterBulan = (int) $request->input('bulan', now()->month);
        $filterTahun = (int) $request->input('tahun', now()->year);

        if ($filterBulan < 1 || $filterBulan > 12) {
            $filterBulan = now()->month;
        }

        // Daftar tahun untuk dropdown (dari tahun data pertama s/d sekarang)
        $tahunAwal = DB::table('pesanan')->whereNotNull('created_at')->min('created_at');
        $tahunMulai = $tahunAwal ? Carbon::parse($tahunAwal)->year : now()->year - 3;
        $daftarTahun = range(now()->year, max($tahunMulai, now()->year - 5));

        // Validasi tahun agar tidak liar
        if (!in_array($filterTahun, $daftarTahun)) {
            $filterTahun = now()->year;
        }

        // ✅ Data chart: per minggu dalam bulan terpilih
        $chartData = $this->getMonthlyWeeklySalesData($filterTahun, $filterBulan);

        return view('pages.admin.dashboard', compact(
            'totalProducts',
            'totalMembers',
            'totalPoints',
            'totalRevenue',
            'chartData',
            'filterBulan',
            'filterTahun',
            'daftarTahun'
        ));
    }

    /**
     * Bangun data mingguan untuk satu bulan tertentu.
     * Minggu 1 = tgl 1-7, Minggu 2 = tgl 8-14, dst (minggu terakhir menyesuaikan panjang bulan).
     */
    private function getMonthlyWeeklySalesData(int $year, int $month): array
    {
        $start = Carbon::create($year, $month, 1, 0, 0, 0);
        $end = $start->copy()->endOfMonth();

        $labels = [];
        $weeks = [];
        $revenue = [];
        $orders = [];

        $weekStart = $start->copy();
        $nomor = 1;

        while ($weekStart->lte($end)) {
            $weekEnd = $weekStart->copy()->addDays(6);
            if ($weekEnd->gt($end)) {
                $weekEnd = $end->copy();
            }

            $weekRevenue = DB::table('pesanan')
                ->where('status_pesanan', 'selesai')
                ->whereBetween('created_at', [$weekStart->copy()->startOfDay(), $weekEnd->copy()->endOfDay()])
                ->sum('total_harga');

            $weekOrders = DB::table('pesanan')
                ->where('status_pesanan', 'selesai')
                ->whereBetween('created_at', [$weekStart->copy()->startOfDay(), $weekEnd->copy()->endOfDay()])
                ->count();

            $labels[] = 'Minggu ' . $nomor;
            $weeks[] = $weekStart->format('d') . '–' . $weekEnd->format('d M Y');
            $revenue[] = (int) $weekRevenue;
            $orders[] = $weekOrders;

            $weekStart = $weekEnd->copy()->addDay()->startOfDay();
            $nomor++;
        }

        return compact('labels', 'weeks', 'revenue', 'orders');
    }
}