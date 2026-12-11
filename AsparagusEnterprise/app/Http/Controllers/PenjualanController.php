<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $selectedId = $request->query('idpenjualan');

        $daftarPenjualan = DB::table('penjualan as pj')
            ->leftJoin('margin_penjualan as mp', 'mp.idmargin_penjualan', '=', 'pj.idmargin_penjualan')
            ->select(
                'pj.idpenjualan',
                'pj.created_at',
                'pj.subtotal_nilai',
                'pj.ppn',
                'pj.total_nilai',
                'pj.idmargin_penjualan',
                'mp.persen as persen_margin'
            )
            ->orderByDesc('pj.idpenjualan')
            ->get();

        if (!$selectedId && $daftarPenjualan->isNotEmpty()) {
            $selectedId = $daftarPenjualan->first()->idpenjualan;
        }

        $detailPenjualan = [];
        if ($selectedId) {
            $detailPenjualan = DB::table('detail_penjualan as dpj')
                ->join('barang as b', 'b.idbarang', '=', 'dpj.idbarang')
                ->select(
                    'dpj.iddetail_penjualan',
                    'dpj.penjualan_idpenjualan',
                    'dpj.idbarang',
                    'b.nama as nama_barang',
                    'dpj.jumlah',
                    'dpj.harga_satuan',
                    'dpj.subtotal'
                )
                ->where('dpj.penjualan_idpenjualan', (int) $selectedId)
                ->orderByDesc('dpj.iddetail_penjualan')
                ->get();
        }

        $barang = DB::select('SELECT * FROM v_barang ORDER BY idbarang ASC');
        $margin = DB::table('margin_penjualan')->orderByDesc('idmargin_penjualan')->get();

        return view('penjualan.index', compact(
            'daftarPenjualan',
            'detailPenjualan',
            'barang',
            'margin',
            'selectedId'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idmargin_penjualan' => ['required', 'integer', 'exists:margin_penjualan,idmargin_penjualan'],
        ]);

        $iduser = session('user.iduser') ?? 1;

        try {
            $idpenjualan = DB::table('penjualan')->insertGetId([
                'subtotal_nilai'     => 0,
                'ppn'                => 0,
                'total_nilai'        => 0,
                'iduser'             => $iduser,
                'idmargin_penjualan' => $validated['idmargin_penjualan'],
            ]);

            return redirect()
                ->route('penjualan.index', ['idpenjualan' => $idpenjualan])
                ->with('success', "Header penjualan #{$idpenjualan} berhasil dibuat.");
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal membuat penjualan: ' . $e->getMessage());
        }
    }

    public function tambahDetail(Request $request, int|string $idpenjualan)
    {
        $idpenjualan = (int) $idpenjualan;

        $validated = $request->validate([
            'idbarang' => ['required', 'integer', 'exists:barang,idbarang'],
            'jumlah'   => ['required', 'integer', 'min:1'],
        ]);

        $penjualanHeader = DB::table('penjualan')
            ->where('idpenjualan', $idpenjualan)
            ->first();

        if (!$penjualanHeader) {
            return redirect()
                ->route('penjualan.index')
                ->with('error', 'Data header penjualan tidak ditemukan.');
        }

        $idmargin = $penjualanHeader->idmargin_penjualan;

        $hargaSatuan = DB::selectOne(
            'SELECT `fn_hitung_harga_jual`(?, ?) AS `harga_jual`',
            [$validated['idbarang'], $idmargin]
        )->harga_jual ?? 0;

        $subtotal = DB::selectOne(
            'SELECT `fn_hitung_subtotal`(?, ?) AS `subtotal`',
            [$validated['jumlah'], $hargaSatuan]
        )->subtotal ?? 0;

        try {
            DB::table('detail_penjualan')->insert([
                'harga_satuan'          => $hargaSatuan,
                'jumlah'                => $validated['jumlah'],
                'subtotal'              => $subtotal,
                'penjualan_idpenjualan' => $idpenjualan,
                'idbarang'              => $validated['idbarang'],
            ]);

            return redirect()
                ->route('penjualan.index', ['idpenjualan' => $idpenjualan])
                ->with('success', 'Item penjualan berhasil disimpan & stok otomatis terpotong lewat Trigger.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('penjualan.index', ['idpenjualan' => $idpenjualan])
                ->withInput()
                ->with('error', 'Gagal menyimpan penjualan: ' . $e->getMessage());
        }
    }
}
