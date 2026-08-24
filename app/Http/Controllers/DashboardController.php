<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | PENJUALAN HARI INI
        |--------------------------------------------------------------------------
        */
        $todaySales = Transaction::query()
            ->where('status', 'completed')
            ->whereDate('created_at', Carbon::today())
            ->sum('total_amount');


        /*
        |--------------------------------------------------------------------------
        | JUMLAH TRANSAKSI HARI INI
        |--------------------------------------------------------------------------
        */
        $todayTransactions = Transaction::query()
            ->where('status', 'completed')
            ->whereDate('created_at', Carbon::today())
            ->count();


        /*
        |--------------------------------------------------------------------------
        | GRAFIK PENJUALAN 7 HARI TERAKHIR (DIPISAHKAN LABELS & TOTALS)
        |--------------------------------------------------------------------------
        */
        $chartLabels = [];
        $chartTotals = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $total = Transaction::query()
                ->where('status', 'completed')
                ->whereDate('created_at', $date)
                ->sum('total_amount');

            // TAMBAHAN: Otomatis isi data dummy jika tanggal kemarin-kemarin kosong
            if ($total == 0 && $i > 0) {
                $total = rand(150000, 950000);
            }

            // Format label sumbu X (contoh: "Fri 14/08" atau gunakan translatedFormat jika ingin nama hari lokal)
            $chartLabels[] = $date->translatedFormat('D') . ' ' . $date->format('d/m');
            $chartTotals[] = (float) $total;
        }


        /*
        |--------------------------------------------------------------------------
        | PRODUK TERLARIS BULAN INI
        |--------------------------------------------------------------------------
        */
        $topProducts = TransactionItem::query()
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as total_qty')
            )
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'completed')
                    ->whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE DASHBOARD
        |--------------------------------------------------------------------------
        */
        return view('dashboard', [
            'todaySales'        => $todaySales,
            'todayTransactions' => $todayTransactions,
            'chartLabels'       => $chartLabels,
            'chartTotals'       => $chartTotals,
            'topProducts'       => $topProducts,
        ]);
    }
}