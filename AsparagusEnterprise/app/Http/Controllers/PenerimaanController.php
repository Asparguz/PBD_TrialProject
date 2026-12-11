<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index(Request $request)
    {
        $selectedId = $request->query('idpenerimaan');

        $daftarPenerimaan = DB::table('penerimaan as pn')
            ->leftJoin('pengadaan as pg', 'pg.idpengadaan', '=', 'pn.idpengadaan')
            ->select(
                'pn.idpenerimaan',
                'pn.status',
                'pn.idpengadaan',
                'pg.total_nilai'
            )
            ->orderByDesc('pn.idpenerimaan')
            ->get();

        if (!$selectedId && $daftarPenerimaan->isNotEmpty()) {
            $selectedId = $daftarPenerimaan->first()->idpenerimaan;
        }

        $detailPenerimaan = [];
        if ($selectedId) {
            $detailPenerimaan = DB::table('detail_penerimaan as dp')
                ->join('barang as b', 'b.idbarang', '=', 'dp.barang_idbarang')
                ->select(
                    'dp.iddetail_penerimaan',
                    'dp.idpenerimaan',
                    'dp.barang_idbarang',
                    'b.nama as nama_barang',
                    'dp.jumlah_terima',
                    'dp.harga_satuan_terima',
                    'dp.sub_total_terima'
                )
                ->where('dp.idpenerimaan', (int) $selectedId)
                ->orderByDesc('dp.iddetail_penerimaan')
                ->get();
        }

        $pengadaan = DB::table('pengadaan')->orderByDesc('idpengadaan')->get();
        $barang = DB::select('SELECT * FROM v_barang ORDER BY idbarang ASC');

        return view('penerimaan.index', compact(
            'daftarPenerimaan',
            'detailPenerimaan',
            'pengadaan',
            'barang',
            'selectedId'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idpengadaan' => ['required', 'integer', 'exists:pengadaan,idpengadaan'],
            'status'      => ['nullable', 'string', 'max:1'],
        ]);

        $iduser = session('user.iduser') ?? 1;
        $status = $validated['status'] ?? '1';

        try {
            $idpenerimaan = DB::table('penerimaan')->insertGetId([
                'status'      => $status,
                'idpengadaan' => $validated['idpengadaan'],
                'iduser'      => $iduser,
            ]);

            return redirect()
                ->route('penerimaan.index', ['idpenerimaan' => $idpenerimaan])
                ->with('success', "Header penerimaan #{$idpenerimaan} berhasil dibuat.");
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal membuat penerimaan: ' . $e->getMessage());
        }
    }

    public function tambahDetail(Request $request, int|string $idpenerimaan)
    {
        $idpenerimaan = (int) $idpenerimaan;

        $validated = $request->validate([
            'barang_idbarang'     => ['required', 'integer', 'exists:barang,idbarang'],
            'jumlah_terima'       => ['required', 'integer', 'min:1'],
            'harga_satuan_terima' => ['required', 'integer', 'min:0'],
        ]);

        $subtotal = DB::selectOne(
            'SELECT `fn_hitung_subtotal`(?, ?) AS `subtotal`',
            [$validated['jumlah_terima'], $validated['harga_satuan_terima']]
        )->subtotal ?? 0;

        try {
            DB::table('detail_penerimaan')->insert([
                'idpenerimaan'        => $idpenerimaan,
                'barang_idbarang'     => $validated['barang_idbarang'],
                'jumlah_terima'       => $validated['jumlah_terima'],
                'harga_satuan_terima' => $validated['harga_satuan_terima'],
                'sub_total_terima'    => $subtotal,
            ]);

            return redirect()
                ->route('penerimaan.index', ['idpenerimaan' => $idpenerimaan])
                ->with('success', 'Detail penerimaan tersimpan & stok otomatis bertambah lewat Trigger.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('penerimaan.index', ['idpenerimaan' => $idpenerimaan])
                ->withInput()
                ->with('error', 'Gagal menambah detail penerimaan: ' . $e->getMessage());
        }
    }
}
