<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController; // 1. Ditambahkan di sini

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Route yang bisa diakses user yang sudah login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Laporan Penjualan (2. Ditambahkan di sini)
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | CRUD Produk
    |--------------------------------------------------------------------------
    */
    Route::resource('products', ProductController::class);

    /*
    |--------------------------------------------------------------------------
    | CRUD Kategori
    |--------------------------------------------------------------------------
    */
    Route::resource('categories', CategoryController::class);

    /*
    |--------------------------------------------------------------------------
    | Modul Transaksi Kasir (POS)
    |--------------------------------------------------------------------------
    */
    Route::resource('transactions', TransactionController::class);

});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Halaman Tambahan
|--------------------------------------------------------------------------
*/

Route::get('/produk', function () {
    return view('produk');
})->name('produk');

Route::get('/kategori', function () {
    return view('kategori');
})->name('kategori');