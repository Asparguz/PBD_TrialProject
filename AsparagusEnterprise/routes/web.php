<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BarangController;

// Tes cepat: buka http://127.0.0.1:8000/cek di browser
Route::get('/cek', function () {
    $barang = DB::select('SELECT * FROM v_barang');
    return response()->json([
        'status' => 'Koneksi & View Berhasil!',
        'lokasi_view_seharusnya' => resource_path('views/barang/index.blade.php'),
        'apakah_file_view_ada' => file_exists(resource_path('views/barang/index.blade.php')),
        'ukuran_file_view_bytes' => file_exists(resource_path('views/barang/index.blade.php')) ? filesize(resource_path('views/barang/index.blade.php')) : 0,
        'jumlah_data_barang' => count($barang),
        'data_barang' => $barang
    ]);
});

Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
Route::get('/barang/filter', [BarangController::class, 'filter'])->name('barang.filter');
Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
