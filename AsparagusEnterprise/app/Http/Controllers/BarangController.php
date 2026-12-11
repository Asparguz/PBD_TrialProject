<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index()
    {
        $barang = DB::select('SELECT * FROM v_barang ORDER BY idbarang ASC');

        return view('barang.index', array_merge(
            ['barang' => $barang],
            $this->dataPendukung()
        ));
    }

    public function filter(Request $request)
    {
        $jenis1 = $request->input('jenis1', 'Pupuk');
        $jenis2 = $request->input('jenis2', 'Obat');

        $barang = DB::select('CALL sp_tabel(?, ?)', [$jenis1, $jenis2]);

        return view('barang.index', array_merge(
            ['barang' => $barang],
            $this->dataPendukung()
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis'    => 'required|string|max:1',
            'nama'     => 'required|string|max:45',
            'idsatuan' => 'required|integer|exists:satuan,idsatuan',
            'harga'    => 'required|integer|min:0',
            'status'   => 'nullable|in:0,1',
        ]);

        // idbarang otomatis dari AUTO_INCREMENT; status default 1 (Aktif) jika tidak dikirim dari form
        $status = $validated['status'] ?? 1;

        try {
            DB::insert(
                'INSERT INTO barang (jenis, nama, idsatuan, harga, status) VALUES (?, ?, ?, ?, ?)',
                [
                    strtolower($validated['jenis']),
                    $validated['nama'],
                    $validated['idsatuan'],
                    $validated['harga'],
                    $status,
                ]
            );

            return redirect()
                ->route('barang.index')
                ->with('success', 'Barang berhasil ditambahkan!');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan barang: ' . $e->getMessage());
        }
    }

    private function dataPendukung(): array
    {
        $satuan = DB::select('SELECT * FROM v_satuan WHERE status_satuan = "Aktif" ORDER BY idsatuan ASC');
        $hasilFunction = DB::select('SELECT fn_jumlah_barang(?, ?) AS total', ['p', 'o']);
        $totalBarangTertentu = $hasilFunction[0]->total ?? 0;

        return compact('satuan', 'totalBarangTertentu');
    }
}
