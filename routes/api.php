<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\PeminjamanController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\LokasiController;

// Login - Boleh tanpa token
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Semua di bawah ini WAJIB login (pakai token)
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // BARANG
    Route::get('/barangs', [BarangController::class, 'index']);
    Route::get('/barangs/{barang}', [BarangController::class, 'show']);
    Route::post('/barangs', [BarangController::class, 'store']);
    Route::put('/barangs/{barang}', [BarangController::class, 'update']);
    Route::delete('/barangs/{barang}', [BarangController::class, 'destroy']);

    // KATEGORI & LOKASI
    Route::get('/kategoris', [KategoriController::class, 'index']);
    Route::get('/lokasis', [LokasiController::class, 'index']);

    // PEMINJAMAN
    Route::get('/peminjaman', [PeminjamanController::class, 'index']);
    Route::post('/peminjaman', [PeminjamanController::class, 'store']);
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show']);
    Route::post('/peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve']);
    Route::post('/peminjaman/{peminjaman}/tolak', [PeminjamanController::class, 'tolak']);
    Route::post('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan']);
});