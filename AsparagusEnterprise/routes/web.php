<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\KartuStokController;
use App\Http\Middleware\CekLoginUser;

Route::get('/', function () {
    return session()->has('user')
        ? redirect()->route('barang.index')
        : redirect()->route('login');
});

// Auth (Login & Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman yang dilindungi Login
Route::middleware([CekLoginUser::class])->group(function () {
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/filter', [BarangController::class, 'filter'])->name('barang.filter');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');

    Route::get('/pengadaan', [PengadaanController::class, 'index'])->name('pengadaan.index');
    Route::post('/pengadaan', [PengadaanController::class, 'store'])->name('pengadaan.store');
    Route::post('/pengadaan/{idpengadaan}/detail', [PengadaanController::class, 'tambahDetail'])->name('pengadaan.detail.store');

    Route::get('/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
    Route::post('/penerimaan', [PenerimaanController::class, 'store'])->name('penerimaan.store');
    Route::post('/penerimaan/{idpenerimaan}/detail', [PenerimaanController::class, 'tambahDetail'])->name('penerimaan.detail.store');

    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::post('/penjualan/{idpenjualan}/detail', [PenjualanController::class, 'tambahDetail'])->name('penjualan.detail.store');

    Route::get('/kartu-stok', [KartuStokController::class, 'index'])->name('kartu_stok.index');
});
