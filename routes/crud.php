<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::resource('kategori', App\Http\Controllers\KategoriController::class)->except('show');
    Route::resource('menu', App\Http\Controllers\MenuController::class)->except('show');
    Route::resource('supplier', App\Http\Controllers\SupplierController::class)->except('show');
    Route::resource('bahan', App\Http\Controllers\BahanController::class)->except('show');
    Route::resource('jabatan', App\Http\Controllers\JabatanController::class)->except('show');
    Route::resource('karyawan', App\Http\Controllers\KaryawanController::class)->except('show');
    Route::resource('pelanggan', App\Http\Controllers\PelangganController::class)->except('show');
});
