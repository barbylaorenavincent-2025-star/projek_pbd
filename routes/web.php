<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KartuStokController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\MarginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/login', [AuthController::class, 'form']);
Route::post('/login', [AuthController::class, 'proses']);
Route::post('/logout', [AuthController::class, 'keluar']);

Route::get('/dashboard', [DashboardController::class, 'index']);

// Data Barang
Route::get('/barang', [BarangController::class, 'index']);
Route::get('/barang/tambah', [BarangController::class, 'create']);
Route::post('/barang/simpan', [BarangController::class, 'store']);
Route::get('/barang/{id}/edit', [BarangController::class, 'edit']);
Route::post('/barang/{id}/ubah', [BarangController::class, 'update']);
Route::post('/barang/{id}/hapus', [BarangController::class, 'destroy']);

// Pengadaan
Route::get('/pengadaan', [PengadaanController::class, 'index']);
Route::get('/pengadaan/tambah', [PengadaanController::class, 'create']);
Route::post('/pengadaan/simpan', [PengadaanController::class, 'store']);
Route::get('/pengadaan/{id}', [PengadaanController::class, 'show']);

// Penerimaan
Route::get('/penerimaan', [PenerimaanController::class, 'index']);
Route::post('/penerimaan/{idpengadaan}/setujui', [PenerimaanController::class, 'setujui']);
Route::get('/penerimaan/{idpengadaan}/terima', [PenerimaanController::class, 'formTerima']);
Route::post('/penerimaan/{idpengadaan}/terima', [PenerimaanController::class, 'terima']);
Route::get('/penerimaan/{id}', [PenerimaanController::class, 'show']);

// Penjualan
Route::get('/penjualan', [PenjualanController::class, 'index']);
Route::get('/penjualan/tambah', [PenjualanController::class, 'create']);
Route::post('/penjualan/simpan', [PenjualanController::class, 'store']);
Route::get('/penjualan/{id}', [PenjualanController::class, 'show']);

// Kartu Stok
Route::get('/kartu-stok', [KartuStokController::class, 'index']);

// Margin Penjualan
Route::get('/margin', [MarginController::class, 'index']);
Route::post('/margin/{id}/aktifkan', [MarginController::class, 'aktifkan']);
