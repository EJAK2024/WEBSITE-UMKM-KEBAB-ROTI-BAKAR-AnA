<?php

use App\Http\Controllers\KasirController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir');
    Route::post('/kasir/pesanan', [KasirController::class, 'store'])->name('kasir.pesanan.store');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::put('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.status');
    Route::get('/pesanan/{pesanan}/struk', [PesananController::class, 'struk'])->name('pesanan.struk');

    Route::get('/kitchen', [App\Http\Controllers\KitchenController::class, 'index'])->name('kitchen');
});
