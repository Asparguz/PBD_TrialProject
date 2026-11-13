<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    // 1. Menampilkan semua data Master dari VIEW + Hasil FUNCTION
    public function index()
    {
        // Memanggil SQL VIEW (v_barang & v_satuan)
        $barang = DB::select('SELECT * FROM v_barang ORDER BY idbarang ASC');
        $satuan = DB::select('SELECT * FROM v_satuan WHERE status_satuan = "Aktif"');

        // Memanggil SQL FUNCTION (fn_jumlah_barang)
        // Sesuaikan parameter ('p', 'o' atau 'A', 'B') dengan data di tabel Anda
        $hasilFunction = DB::select('SELECT fn_jumlah_barang(?, ?) AS total', ['p', 'o']);
        $totalBarangTertentu = $hasilFunction[0]->total ?? 0;

        return view('barang.index', compact('barang', 'satuan', 'totalBarangTertentu'));
    }

    // 2. Memfilter barang menggunakan STORED PROCEDURE (sp_tabel)
    public function filter(Request $request)
    {
        $jenis1 = $request->input('jenis1', 'Pupuk');
        $jenis2 = $request->input('jenis2', 'Obat');

        // Memanggil STORED PROCEDURE menggunakan CALL
        $barang = DB::select('CALL sp_tabel(?, ?)', [$jenis1, $jenis2]);

        // Tetap ambil data satuan dan total untuk ditampilkan di halaman yang sama
        $satuan = DB::select('SELECT * FROM v_satuan WHERE status_satuan = "Aktif"');
        $hasilFunction = DB::select('SELECT fn_jumlah_barang(?, ?) AS total', ['p', 'o']);
        $totalBarangTertentu = $hasilFunction[0]->total ?? 0;

        return view('barang.index', compact('barang', 'satuan', 'totalBarangTertentu'));
    }

    // 3. Menyimpan barang baru (Otomatis menjalankan TRIGGER trigger_inputbrg)
    public function store(Request $request)
    {
        $request->validate([
            'jenis'    => 'required|max:1',
            'nama'     => 'required|string|max:100',
            'idsatuan' => 'required|integer',
            'harga'    => 'required|numeric',
        ]);

        // Kita TIDAK memasukkan idbarang dan status di sini,
        // karena TRIGGER 'trigger_inputbrg' di MySQL yang akan mengisinya otomatis!
        DB::insert('INSERT INTO barang (jenis, nama, idsatuan, harga) VALUES (?, ?, ?, ?)', [
            $request->jenis,
            $request->nama,
            $request->idsatuan,
            $request->harga
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan (ID & Status terisi otomatis lewat Trigger)!');
    }
}
