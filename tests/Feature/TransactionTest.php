<?php

use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengurangi stok produk setelah transaksi berhasil', function () {

    // Buat role kasir
    $role = Role::firstOrCreate([
        'name' => 'kasir',
    ]);

    // Buat user kasir
    $kasir = User::factory()->create([
        'role_id' => $role->id,
    ]);

    // Buat produk dengan stok awal 10
    $product = Product::factory()->create([
        'stock' => 10,
        'sell_price' => 10000,
        'is_active' => true,
    ]);

    // Lakukan transaksi membeli 3 produk
    $response = $this->actingAs($kasir)->post(
        route('transactions.store'),
        [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 3,
                ],
            ],
            'paid_amount' => 30000,
            'payment_method' => 'cash',
        ]
    );

    // Transaksi berhasil redirect ke halaman struk
    $response->assertRedirect();

    // Pastikan stok berkurang dari 10 menjadi 7
    expect($product->fresh()->stock)->toBe(7);
});


it('menolak transaksi jika stok tidak mencukupi', function () {

    // Buat role kasir
    $role = Role::firstOrCreate([
        'name' => 'kasir',
    ]);

    // Buat user kasir
    $kasir = User::factory()->create([
        'role_id' => $role->id,
    ]);

    // Buat produk dengan stok hanya 2
    $product = Product::factory()->create([
        'stock' => 2,
        'sell_price' => 10000,
        'is_active' => true,
    ]);

    // Coba membeli 5 produk
    $response = $this->actingAs($kasir)->post(
        route('transactions.store'),
        [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 5,
                ],
            ],
            'paid_amount' => 50000,
            'payment_method' => 'cash',
        ]
    );

    // Transaksi gagal dan kembali ke halaman kasir
    $response->assertRedirect(
        route('transactions.index')
    );

    // Pastikan stok tetap 2
    expect($product->fresh()->stock)->toBe(2);

    // Pastikan transaksi tidak dibuat
    expect(Transaction::count())->toBe(0);
});