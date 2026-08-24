<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Set tanggal default (awal bulan berjalan s/d hari ini)
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', now()->toDateString());

        // Query transaksi + muat item & produk secara presisi
        $transactions = Transaction::where('status', 'completed')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->with(['items' => function($query) {
                $query->with('product');
            }])
            ->latest()
            ->get();

        // Ringkasan Laporan
        $totalSales        = $transactions->sum('total_amount');
        $totalTransactions = $transactions->count();

        // Data untuk Grafik Chart.js
        $chartData = Transaction::selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $chartLabels = $chartData->pluck('date');
        $chartTotals = $chartData->pluck('total');

        // Ambil Data Produk Terlaris Berdasarkan Rentang Tanggal
        $topProducts = TransactionItem::select('product_id', \DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('transaction', function($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                      ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_qty', 'DESC')
            ->take(5)
            ->get();

        return view('reports.index', compact(
            'transactions',
            'startDate',
            'endDate',
            'totalSales',
            'totalTransactions',
            'chartLabels',
            'chartTotals',
            'topProducts'
        ));
    }
}