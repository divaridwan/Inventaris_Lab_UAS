<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('barang', BarangController::class);
    Route::resource('kategori', KategoriController::class);

    Route::get('/lokasi/create', [LokasiController::class, 'create'])->name('lokasi.create');
    Route::resource('lokasi', LokasiController::class)->except(['create']);

    Route::resource('peminjaman', PeminjamanController::class);
});

require __DIR__.'/auth.php';
