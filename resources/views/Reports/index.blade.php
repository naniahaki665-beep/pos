@extends('layouts.app')

@section('content')
<div class="space-y-6 text-slate-100">

    {{-- HEADER & FORM FILTER TANGGAL --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-slate-800 p-6 rounded-3xl border border-slate-700/60 shadow-xl">
        <div>
            <h1 class="text-2xl font-black text-white">Laporan Penjualan</h1>
            <p class="text-xs text-slate-400 mt-1">Rekapitulasi transaksi berdasarkan rentang tanggal yang dipilih.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 print:hidden">
            {{-- FORM FILTER YANG SUDAH DIPERBAIKI AGAR BISA DIKLIK --}}
            <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2 bg-slate-900/80 border border-slate-700 rounded-2xl px-3 py-2 text-xs relative">
                    <span class="text-slate-400 font-bold">Dari:</span>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="bg-transparent text-white border-none focus:outline-none text-xs cursor-pointer relative z-10">
                </div>
                <div class="flex items-center gap-2 bg-slate-900/80 border border-slate-700 rounded-2xl px-3 py-2 text-xs relative">
                    <span class="text-slate-400 font-bold">Sampai:</span>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="bg-transparent text-white border-none focus:outline-none text-xs cursor-pointer relative z-10">
                </div>
                <button type="submit" class="bg-purple-600 hover:bg-purple-500 text-white font-bold px-4 py-2.5 rounded-2xl text-xs transition shadow-md cursor-pointer">
                    Filter
                </button>
            </form>

            {{-- TOMBOL CETAK LAPORAN --}}
            <button onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-4 py-2.5 rounded-2xl text-xs transition shadow-md shadow-emerald-900/30 flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- SUMMARY STATISTIK CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="bg-gradient-to-br from-purple-600 via-indigo-600 to-blue-700 rounded-3xl p-6 shadow-xl border border-purple-400/20 text-white print:border-slate-300 print:text-black">
            <p class="text-xs font-bold text-purple-200 print:text-slate-600 uppercase tracking-wider">Total Omzet Penjualan</p>
            <h3 class="text-3xl font-black mt-2">
                Rp {{ number_format($totalSales, 0, ',', '.') }}
            </h3>
            <p class="text-[11px] text-purple-200/80 print:text-slate-500 mt-3">Total nominal pendapatan pada periode ini.</p>
        </div>

        <div class="bg-gradient-to-br from-emerald-600 to-teal-700 rounded-3xl p-6 shadow-xl border border-emerald-400/20 text-white print:border-slate-300 print:text-black">
            <p class="text-xs font-bold text-emerald-200 print:text-slate-600 uppercase tracking-wider">Jumlah Transaksi Selesai</p>
            <h3 class="text-3xl font-black mt-2">
                {{ number_format($totalTransactions, 0, ',', '.') }} Transaksi
            </h3>
            <p class="text-[11px] text-emerald-100/80 print:text-slate-500 mt-3">Jumlah nota sukses terverifikasi.</p>
        </div>
    </div>

    {{-- GRAFIK PENJUALAN HARIAN --}}
    <div class="bg-slate-800 rounded-3xl p-6 shadow-xl border border-slate-700/60 print:bg-white print:border-slate-300">
        <h3 class="font-bold text-white print:text-black text-base mb-4">Grafik Penjualan Harian</h3>
        <div class="h-64 w-full">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    {{-- PRODUK TERLARIS --}}
    <div class="bg-slate-800 rounded-3xl p-6 shadow-xl border border-slate-700/60 print:bg-white print:border-slate-300">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-white print:text-black text-base">Produk Terlaris</h3>
            <span class="text-xs text-slate-400">Berdasarkan Filter Tanggal</span>
        </div>

        <div class="space-y-3">
            @forelse($topProducts as $index => $item)
                <div class="bg-slate-900/60 border border-slate-700/50 rounded-2xl p-4 flex items-center justify-between transition hover:border-purple-500/50">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-purple-600/20 border border-purple-500/30 text-purple-400 font-black flex items-center justify-center text-sm">
                            #{{ $index + 1 }}
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-sm">{{ $item->product->name ?? 'Produk Dihapus' }}</h4>
                            <p class="text-xs text-slate-400 mt-0.5">SKU: {{ $item->product->sku ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="bg-purple-950/60 border border-purple-500/30 px-3 py-1.5 rounded-xl text-purple-300 font-bold text-xs">
                        {{ number_format($item->total_qty) }} pcs
                    </div>
                </div>
            @empty
                <div class="text-center py-6 text-slate-500 text-xs">
                    Belum ada data produk terjual pada rentang tanggal ini.
                </div>
            @endforelse
        </div>
    </div>

    {{-- TABEL DATA TRANSAKSI --}}
    <div class="bg-slate-800 rounded-3xl p-6 shadow-xl border border-slate-700/60 print:bg-white print:border-slate-300">
        <h3 class="font-bold text-white print:text-black text-base mb-4">Rincian Transaksi</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300 print:text-black">
                <thead class="bg-slate-700/50 print:bg-slate-100 text-slate-200 print:text-slate-800 uppercase text-[11px] font-bold">
                    <tr>
                        <th class="p-4 rounded-l-xl">No. Transaksi</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Detail Produk</th>
                        <th class="p-4">Total Bayar</th>
                        <th class="p-4 rounded-r-xl">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 print:divide-slate-200">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-700/30 transition-colors">
                            <td class="p-4 font-bold text-purple-300 print:text-slate-900">#{{ $trx->invoice_number ?? $trx->id }}</td>
                            <td class="p-4 text-xs text-slate-400 print:text-slate-600">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                            <td class="p-4 text-xs">
                                <ul class="list-disc list-inside space-y-1 text-slate-300 print:text-slate-800">
                                    @foreach($trx->items as $item)
                                        <li>{{ $item->product->name ?? 'Produk' }} ({{ $item->quantity }}x)</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="p-4 font-bold text-white print:text-slate-900">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-900/60 text-emerald-300 border border-emerald-500/30 print:border-emerald-600 print:text-emerald-700">
                                    Completed
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-500 text-xs">
                                Tidak ada transaksi ditemukan pada periode tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- SCRIPT STYLING KHUSUS CETAK/PRINT --}}
<style>
    @media print {
        aside, nav, .print\:hidden {
            display: none !important;
        }
        body {
            background-color: white !important;
            color: black !important;
        }
        main, div {
            box-shadow: none !important;
        }
    }
</style>

{{-- SCRIPT CHART.JS UNTUK MENAMPILKAN GRAFIK --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('salesChart').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Total Penjualan (Rp)',
                    data: {!! json_encode($chartTotals) !!},
                    backgroundColor: '#a855f7',
                    hoverBackgroundColor: '#c084fc',
                    borderRadius: 8,
                    maxBarThickness: 50
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#94a3b8' }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { 
                            color: '#94a3b8',
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection