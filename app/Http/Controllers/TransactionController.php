<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Halaman kasir / POS
     */
    public function index(Request $request)
    {
        // Ambil filter dari URL
        $categoryId = $request->category_id;
        $search = $request->search;

        // Ambil semua kategori
        $categories = Category::orderBy('name')->get();

        // Ambil semua produk aktif
        // Produk dengan stok 0 tetap ditampilkan
        $products = Product::with('category')
            ->where('is_active', 1)

            // Filter kategori jika dipilih
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })

            // Filter pencarian jika ada
            ->when($search, function ($query) use ($search) {
                $query->where(
                    'name',
                    'like',
                    '%' . $search . '%'
                );
            })

            ->orderBy('name')
            ->get();

        return view('transactions.index', compact(
            'products',
            'categories',
            'categoryId',
            'search'
        ));
    }

    /**
     * Halaman tambah transaksi
     */
    public function create()
    {
        return redirect()->route('transactions.index');
    }

    /**
     * Simpan transaksi
     */
    public function store(Request $request)
    {
        // Validasi data dari keranjang
        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                'exists:customers,id'
            ],

            'paid_amount' => [
                'required',
                'numeric',
                'min:0'
            ],

            'payment_method' => [
                'required',
                'string',
                'max:20'
            ],

            'items' => [
                'required',
                'array',
                'min:1'
            ],

            'items.*.product_id' => [
                'required',
                'exists:products,id'
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1'
            ],
        ]);

        try {

            $transaction = DB::transaction(function () use ($validated) {

                $total = 0;

                /*
                |--------------------------------------------------------------------------
                | CEK PRODUK DAN HITUNG TOTAL
                |--------------------------------------------------------------------------
                */

                foreach ($validated['items'] as $item) {

                    $product = Product::lockForUpdate()
                        ->findOrFail($item['product_id']);

                    // Validasi stok di sisi server
                    if ($product->stock < $item['quantity']) {

                        throw new \Exception(
                            "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}"
                        );
                    }

                    $subtotal =
                        $product->sell_price *
                        $item['quantity'];

                    $total += $subtotal;
                }

                /*
                |--------------------------------------------------------------------------
                | CEK PEMBAYARAN
                |--------------------------------------------------------------------------
                */

                if ($validated['paid_amount'] < $total) {

                    throw new \Exception(
                        'Jumlah pembayaran tidak boleh kurang dari total transaksi.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | BUAT TRANSAKSI
                |--------------------------------------------------------------------------
                */

                $transaction = Transaction::create([

                    'invoice_number' =>
                        $this->generateInvoiceNumber(),

                    'user_id' =>
                        auth()->id(),

                    'customer_id' =>
                        $validated['customer_id'] ?? null,

                    'total_amount' =>
                        $total,

                    'discount' =>
                        0,

                    'tax' =>
                        0,

                    'paid_amount' =>
                        $validated['paid_amount'],

                    'change_amount' =>
                        $validated['paid_amount'] - $total,

                    'payment_method' =>
                        $validated['payment_method'],

                    'status' =>
                        'completed',
                ]);

                /*
                |--------------------------------------------------------------------------
                | SIMPAN DETAIL TRANSAKSI + KURANGI STOK
                |--------------------------------------------------------------------------
                */

                foreach ($validated['items'] as $item) {

                    $product = Product::lockForUpdate()
                        ->findOrFail($item['product_id']);

                    $subtotal =
                        $product->sell_price *
                        $item['quantity'];

                    // Simpan detail transaksi
                    $transaction->items()->create([

                        'product_id' =>
                            $product->id,

                        'price' =>
                            $product->sell_price,

                        'quantity' =>
                            $item['quantity'],

                        'subtotal' =>
                            $subtotal,
                    ]);

                    // Catat pergerakan stok
                    $product->stockMovements()->create([

                        'type' =>
                            'out',

                        'quantity' =>
                            $item['quantity'],

                        'reference_type' =>
                            Transaction::class,

                        'reference_id' =>
                            $transaction->id,

                        'note' =>
                            'Penjualan ' .
                            $transaction->invoice_number,
                    ]);

                    // Kurangi stok sesuai jumlah yang dibeli
                    $product->decrement(
                        'stock',
                        $item['quantity']
                    );
                }

                return $transaction;
            });

            /*
            |--------------------------------------------------------------------------
            | TRANSAKSI BERHASIL
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route(
                    'transactions.show',
                    $transaction
                )
                ->with(
                    'success',
                    'Transaksi berhasil disimpan.'
                );

        } catch (\Exception $e) {

            /*
            |--------------------------------------------------------------------------
            | JIKA TRANSAKSI GAGAL
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route('transactions.index')
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    /**
     * Tampilkan struk
     */
    public function show(Transaction $transaction)
    {
        $transaction->load([
            'items.product',
            'user',
            'customer'
        ]);

        return view(
            'transactions.show',
            compact('transaction')
        );
    }

    /**
     * Edit transaksi
     */
    public function edit(Transaction $transaction)
    {
        return redirect()->route('transactions.index');
    }

    /**
     * Update transaksi
     */
    public function update(
        Request $request,
        Transaction $transaction
    ) {
        return redirect()->route('transactions.index');
    }

    /**
     * Hapus transaksi
     */
    public function destroy(Transaction $transaction)
    {
        return redirect()->route('transactions.index');
    }

    /**
     * Generate nomor invoice
     */
    private function generateInvoiceNumber()
    {
        $date = now()->format('Ymd');

        $lastTransaction =
            Transaction::latest('id')->first();

        $number = $lastTransaction
            ? $lastTransaction->id + 1
            : 1;

        return 'INV-' .
            $date .
            '-' .
            str_pad(
                $number,
                4,
                '0',
                STR_PAD_LEFT
            );
    }
}