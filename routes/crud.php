<?php

use Illuminate\Support\Facades\Route;

// Owner-only routes (full access to all data management)
Route::middleware(['auth', 'owner'])->group(function () {
    Route::resource('kategori', App\Http\Controllers\KategoriController::class)->except('show');
    Route::resource('menu', App\Http\Controllers\MenuController::class)->except('show');
    Route::resource('supplier', App\Http\Controllers\SupplierController::class)->except('show');
    Route::resource('bahan', App\Http\Controllers\BahanController::class)->except('show');
    Route::resource('jabatan', App\Http\Controllers\JabatanController::class)->except('show');
    Route::resource('karyawan', App\Http\Controllers\KaryawanController::class)->except('show');
});

// Kasir routes (can view data but not manage master data)
Route::middleware('auth')->group(function () {
    Route::resource('pelanggan', App\Http\Controllers\PelangganController::class)->except('show');
});
