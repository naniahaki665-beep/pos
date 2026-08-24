@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-slate-50 py-8">

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">

            <div>

                <h1 class="text-2xl font-bold text-slate-800">
                    Detail Transaksi
                </h1>

                <p class="text-slate-500 mt-1">
                    {{ $transaction->invoice_number }}
                </p>

            </div>


            <div class="flex gap-3">

                <a
                    href="{{ route('transactions.index') }}"
                    class="px-4 py-2 rounded-xl bg-white border border-slate-200
                           text-slate-700 hover:bg-slate-100 transition"
                >
                    ← Kembali
                </a>

                <button
                    onclick="window.print()"
                    class="px-4 py-2 rounded-xl
                           bg-gradient-to-r from-blue-600 to-purple-600
                           text-white font-semibold shadow"
                >
                    🖨 Cetak
                </button>

            </div>

        </div>


        {{-- STRUK --}}
        <div class="bg-white rounded-3xl shadow-lg border border-slate-100 overflow-hidden">

            {{-- HEADER STRUK --}}
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-8 text-white">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>

                        <div class="flex items-center gap-3">

                            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl">
                                🛍️
                            </div>

                            <div>

                                <h2 class="text-2xl font-bold">
                                    POS SYSTEM
                                </h2>

                                <p class="text-blue-100 text-sm">
                                    Struk Pembelian
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="sm:text-right">

                        <p class="text-sm text-blue-100">
                            Invoice
                        </p>

                        <p class="font-bold text-lg">
                            {{ $transaction->invoice_number }}
                        </p>

                    </div>

                </div>

            </div>


            <div class="p-6 sm:p-8">

                {{-- INFORMASI --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pb-6 border-b border-slate-100">

                    <div>

                        <p class="text-xs uppercase tracking-wide text-slate-400">
                            Tanggal
                        </p>

                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $transaction->created_at->format('d F Y') }}
                        </p>

                    </div>


                    <div>

                        <p class="text-xs uppercase tracking-wide text-slate-400">
                            Waktu
                        </p>

                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $transaction->created_at->format('H:i') }}
                        </p>

                    </div>


                    <div>

                        <p class="text-xs uppercase tracking-wide text-slate-400">
                            Kasir
                        </p>

                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $transaction->user->name ?? '-' }}
                        </p>

                    </div>

                </div>


                {{-- ITEM --}}
                <div class="py-6">

                    <h3 class="font-bold text-slate-800 mb-4">
                        Detail Produk
                    </h3>


                    <div class="space-y-4">

                        @foreach($transaction->items as $item)

                            <div class="flex items-center justify-between gap-4 pb-4 border-b border-slate-100">

                                <div class="flex-1">

                                    <p class="font-semibold text-slate-800">
                                        {{ $item->product->name ?? 'Produk' }}
                                    </p>

                                    <p class="text-sm text-slate-500 mt-1">

                                        {{ $item->quantity }}
                                        ×
                                        Rp {{ number_format($item->price, 0, ',', '.') }}

                                    </p>

                                </div>


                                <div class="text-right">

                                    <p class="font-bold text-slate-800">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>


                {{-- RINGKASAN --}}
                <div class="border-t border-slate-200 pt-6">

                    <div class="space-y-3">

                        <div class="flex justify-between text-slate-600">

                            <span>
                                Subtotal
                            </span>

                            <span>
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </span>

                        </div>


                        <div class="flex justify-between text-slate-600">

                            <span>
                                Pembayaran
                            </span>

                            <span>
                                {{ ucfirst($transaction->payment_method) }}
                            </span>

                        </div>


                        <div class="flex justify-between text-slate-600">

                            <span>
                                Uang Dibayar
                            </span>

                            <span>
                                Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                            </span>

                        </div>


                        <div class="flex justify-between text-green-600">

                            <span>
                                Kembalian
                            </span>

                            <span class="font-semibold">
                                Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}
                            </span>

                        </div>


                        <div class="flex justify-between items-center pt-4 mt-4 border-t border-dashed border-slate-300">

                            <span class="text-lg font-bold text-slate-800">
                                TOTAL
                            </span>

                            <span class="text-2xl font-bold text-blue-600">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </span>

                        </div>

                    </div>

                </div>


                {{-- STATUS --}}
                <div class="mt-6 p-4 rounded-xl bg-green-50 border border-green-100">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                            ✓
                        </div>

                        <div>

                            <p class="font-bold text-green-700">
                                Transaksi Berhasil
                            </p>

                            <p class="text-sm text-green-600">
                                Terima kasih telah melakukan transaksi.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <p class="text-center text-sm text-slate-400 mt-6">
            © {{ date('Y') }} POS System — Terima kasih 🙏
        </p>

    </div>

</div>


{{-- PRINT STYLE --}}
<style>

@media print {

    body {
        background: white !important;
    }

    nav,
    header,
    aside,
    button,
    a {
        display: none !important;
    }

    .min-h-screen {
        min-height: 0 !important;
        padding: 0 !important;
    }

    .shadow-lg {
        box-shadow: none !important;
    }

}

</style>

@endsection