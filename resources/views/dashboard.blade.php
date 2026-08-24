@extends('layouts.app')

@section('content')
<div class="space-y-6 text-slate-100">

    {{-- SEARCH & HEADER --}}
    <div class="flex items-center justify-between gap-4">
        <div class="relative flex-1">
            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </span>
            <input type="text" placeholder="Cari transaksi, produk, atau laporan..." class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-slate-800 border border-slate-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm text-slate-100 placeholder:text-slate-500">
        </div>

        <div class="flex items-center gap-2">
            <button class="p-3 bg-slate-800 border border-slate-700 rounded-2xl shadow-sm text-slate-300 hover:text-purple-400 transition-colors relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v1.341C7.67 7.165 6 9.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-purple-500 rounded-full border-2 border-slate-800"></span>
            </button>
        </div>
    </div>

    {{-- GRID UTAMA --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- KOLOM KIRI (KONTEN UTAMA) --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- STATISTIK CARDS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                {{-- CARD TOTAL PENJUALAN --}}
                <div class="bg-gradient-to-br from-purple-600 via-indigo-600 to-blue-700 rounded-3xl p-6 shadow-xl shadow-purple-900/20 border border-purple-400/20 relative overflow-hidden text-white">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-purple-200 uppercase tracking-wider">Total Penjualan Hari Ini</p>
                            <h3 class="text-3xl font-black mt-2 text-white">
                                Rp {{ number_format($todaySales ?? 0, 0, ',', '.') }}
                            </h3>
                        </div>
                        <div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-md text-white flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <div class="mt-6 flex items-center gap-2 text-xs text-purple-100">
                        <span class="px-2.5 py-1 rounded-full bg-white/20 backdrop-blur-md font-bold text-white">Real-time</span>
                        <span>Akumulasi transaksi berhasil</span>
                    </div>
                </div>

                {{-- CARD TRANSAKSI HARI INI --}}
                <div class="bg-gradient-to-br from-emerald-600 to-teal-700 rounded-3xl p-6 shadow-xl shadow-emerald-900/20 border border-emerald-400/20 relative overflow-hidden text-white">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-emerald-200 uppercase tracking-wider">Transaksi Hari Ini</p>
                            <h3 class="text-3xl font-black mt-2 text-white">
                                {{ number_format($todayTransactions ?? 0, 0, ',', '.') }}
                            </h3>
                        </div>
                        <div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-md text-white flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                    </div>
                    <div class="mt-6 flex items-center gap-2 text-xs text-emerald-100">
                        <span class="px-2.5 py-1 rounded-full bg-white/20 backdrop-blur-md font-bold text-white">Completed</span>
                        <span>Jumlah pesanan terverifikasi</span>
                    </div>
                </div>

            </div>

            {{-- GRAFIK PERFORMA (DIPERBAIKI MENGGUNAKAN $chartTotals & $chartLabels) --}}
            <div class="bg-slate-800 rounded-3xl p-6 shadow-xl border border-slate-700/60">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-white text-base">Grafik Penjualan</h3>
                        <p class="text-xs text-slate-400">Tren penjualan 7 hari terakhir</p>
                    </div>
                    <span class="text-xs font-bold text-purple-300 bg-purple-900/60 border border-purple-500/30 px-3 py-1 rounded-full">
                        7 Hari
                    </span>
                </div>

                <div class="h-48 w-full flex items-end justify-between gap-2 pt-4 px-2">
                    @php
                        $totals = $chartTotals ?? [];
                        $labels = $chartLabels ?? [];
                        $maxSales = !empty($totals) ? max($totals) : 0;
                        if ($maxSales <= 0) {
                            $maxSales = 1;
                        }
                    @endphp

                    @if(!empty($totals))
                        @foreach($totals as $index => $total)
                            @php
                                $height = ($total / $maxSales) * 100;
                                if ($total > 0 && $height < 8) {
                                    $height = 8;
                                }
                            @endphp

                            <div class="flex-1 h-full flex flex-col justify-end items-center group">
                                <div class="mb-1 text-[10px] font-bold text-purple-300 opacity-0 group-hover:opacity-100 transition whitespace-nowrap">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </div>

                                <div class="w-full max-w-[45px] bg-gradient-to-t from-indigo-600 to-purple-500 hover:from-indigo-500 hover:to-purple-400 rounded-t-xl transition-all duration-300 shadow-md shadow-purple-900/30"
                                     style="height: {{ $height }}%;">
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="w-full h-full flex items-center justify-center text-xs text-slate-500">
                            Data grafik tidak tersedia
                        </div>
                    @endif
                </div>

                @if(!empty($labels))
                    <div class="flex justify-between text-[11px] text-slate-300 font-bold mt-3 px-1">
                        @foreach($labels as $label)
                            <span class="flex-1 text-center">{{ explode(' ', $label)[0] ?? $label }}</span>
                        @endforeach
                    </div>

                    <div class="flex justify-between text-[9px] text-slate-500 mt-1 px-1">
                        @foreach($labels as $label)
                            <span class="flex-1 text-center">{{ explode(' ', $label)[1] ?? '' }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- PRODUK TERLARIS --}}
            <div class="bg-slate-800 rounded-3xl p-6 shadow-xl border border-slate-700/60">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-white text-base">Produk Terlaris</h3>
                    <span class="text-xs font-semibold text-slate-400">Bulan Ini</span>
                </div>

                <div class="space-y-3">
                    @forelse($topProducts ?? [] as $index => $item)
                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-700/40 border border-slate-700/60 hover:bg-slate-700/70 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-purple-900/50 text-purple-300 border border-purple-500/30 font-extrabold text-xs flex items-center justify-center shrink-0">
                                    #{{ $index + 1 }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-100 text-sm leading-tight">
                                        {{ $item->product->name ?? 'Produk tidak ditemukan' }}
                                    </h4>
                                    <p class="text-xs text-slate-400 mt-0.5">SKU: {{ $item->product->sku ?? '-' }}</p>
                                </div>
                            </div>
                            <span class="text-xs font-black text-purple-300 bg-purple-900/60 border border-purple-500/30 px-3 py-1.5 rounded-xl">
                                {{ number_format($item->total_qty, 0, ',', '.') }} pcs
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada data penjualan.</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN (PROFIL & AKSES CEPAT) --}}
        <div class="lg:col-span-4 space-y-6">

            {{-- PROFILE CARD --}}
            <div class="bg-slate-800 rounded-3xl p-6 shadow-xl border border-slate-700/60 text-center">
                <div class="relative w-20 h-20 mx-auto mb-3">
                    <div class="w-full h-full rounded-full bg-gradient-to-tr from-purple-600 to-indigo-600 p-1 shadow-lg shadow-purple-500/20">
                        <div class="w-full h-full bg-slate-800 rounded-full flex items-center justify-center text-2xl">
                            👨‍💼
                        </div>
                    </div>
                    <span class="absolute bottom-0 right-0 w-4 h-4 bg-emerald-500 border-2 border-slate-800 rounded-full"></span>
                </div>
                <h3 class="font-bold text-white text-base">{{ Auth::user()->name ?? 'Kasir / Admin' }}</h3>
                <p class="text-xs text-slate-400">Administrator Utama</p>

                <div class="mt-4 pt-4 border-t border-slate-700/60 grid grid-cols-2 gap-2">
                    <div class="bg-slate-700/30 p-2.5 rounded-2xl text-center border border-slate-700/50">
                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Status</span>
                        <span class="text-xs font-bold text-emerald-400">Aktif</span>
                    </div>
                    <div class="bg-slate-700/30 p-2.5 rounded-2xl text-center border border-slate-700/50">
                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Role</span>
                        <span class="text-xs font-bold text-purple-400">{{ Auth::user()->role->name ?? 'Superadmin' }}</span>
                    </div>
                </div>
            </div>

            {{-- QUICK ACTIONS --}}
            <div class="bg-slate-800 rounded-3xl p-6 shadow-xl border border-slate-700/60 space-y-3">
                <h3 class="font-bold text-white text-sm mb-2">Akses Cepat</h3>

                <a href="{{ route('products.index') }}" class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-700/30 hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 text-slate-200 hover:text-white transition-all group border border-slate-700/50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-purple-900/50 border border-purple-500/30 text-purple-300 group-hover:bg-white/20 group-hover:border-transparent group-hover:text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <span class="font-bold text-xs">Kelola Produk</span>
                    </div>
                    <svg class="w-4 h-4 text-slate-500 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <a href="{{ route('categories.index') }}" class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-700/30 hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 text-slate-200 hover:text-white transition-all group border border-slate-700/50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-900/50 border border-indigo-500/30 text-indigo-300 group-hover:bg-white/20 group-hover:border-transparent group-hover:text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                        </div>
                        <span class="font-bold text-xs">Kelola Kategori</span>
                    </div>
                    <svg class="w-4 h-4 text-slate-500 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

        </div>

    </div>

</div>
@endsection