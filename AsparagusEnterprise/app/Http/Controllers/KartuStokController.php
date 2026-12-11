<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index(Request $request)
    {
        $idbarang = $request->query('idbarang');
        $idbarangParam = ($idbarang !== null && $idbarang !== '') ? (int) $idbarang : null;

        $rekapStok = DB::select('CALL `sp_stok_barang`(?)', [$idbarangParam]);

        $riwayatKartuStok = DB::table('kartu_stok as ks')
            ->join('barang as b', 'b.idbarang', '=', 'ks.idbarang')
            ->select(
                'ks.idkartu_stok',
                'ks.jenis_transaksi',
                'ks.masuk',
                'ks.keluar',
                'ks.stock',
                'ks.created_at',
                'ks.idtransaksi',
                'ks.idbarang',
                'b.nama as nama_barang'
            )
            ->when($idbarangParam, fn ($q) => $q->where('ks.idbarang', $idbarangParam))
            ->orderByDesc('ks.idkartu_stok')
            ->get();

        $stokTunggal = null;
        if ($idbarangParam) {
            $stokTunggal = DB::selectOne(
                'SELECT `fn_stok_barang`(?) AS `stok`',
                [$idbarangParam]
            )->stok ?? 0;
        }

        $barang = DB::select('SELECT * FROM v_barang ORDER BY idbarang ASC');

        return view('kartu_stok.index', compact(
            'rekapStok',
            'riwayatKartuStok',
            'stokTunggal',
            'idbarangParam',
            'barang'
        ));
    }
}
