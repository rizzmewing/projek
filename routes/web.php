<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Produk & Customer
    Route::resource('products', ProductController::class);
    Route::resource('customers', CustomerController::class);

    // Kasir (Transaksi)
    Route::get('/kasir', [TransactionController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/add', [TransactionController::class, 'store'])->name('kasir.store');
    Route::get('/pembayaran/{id}', [TransactionController::class, 'payment'])->name('kasir.payment');
    Route::post('/pembayaran/{id}', [TransactionController::class, 'processPayment'])->name('kasir.processPayment');

    // Laporan
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [ReportController::class, 'exportPdf'])->name('laporan.pdf');
});

require __DIR__.'/auth.php';
