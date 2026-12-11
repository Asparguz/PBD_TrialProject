<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index(Request $request)
    {
        $selectedId = $request->query('idpengadaan');

        $daftarPengadaan = DB::table('pengadaan as p')
            ->leftJoin('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
            ->select(
                'p.idpengadaan',
                'p.timestamp',
                'p.status',
                'p.subtotal_nilai',
                'p.ppn',
                'p.total_nilai',
                'v.nama_vendor'
            )
            ->orderByDesc('p.idpengadaan')
            ->get();

        if (!$selectedId && $daftarPengadaan->isNotEmpty()) {
            $selectedId = $daftarPengadaan->first()->idpengadaan;
        }

        $detailPengadaan = [];
        if ($selectedId) {
            $detailPengadaan = DB::table('detail_pengadaan as dp')
                ->join('barang as b', 'b.idbarang', '=', 'dp.idbarang')
                ->select(
                    'dp.iddetail_pengadaan',
                    'dp.idpengadaan',
                    'dp.idbarang',
                    'b.nama as nama_barang',
                    'dp.jumlah',
                    'dp.harga_satuan',
                    'dp.sub_total'
                )
                ->where('dp.idpengadaan', (int) $selectedId)
                ->orderByDesc('dp.iddetail_pengadaan')
                ->get();
        }

        $barang = DB::select('SELECT * FROM v_barang ORDER BY idbarang ASC');
        $vendor = DB::table('vendor')->orderBy('idvendor')->get();

        return view('pengadaan.index', compact(
            'daftarPengadaan',
            'detailPengadaan',
            'barang',
            'vendor',
            'selectedId'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_idvendor' => ['required', 'integer', 'exists:vendor,idvendor'],
            'status'          => ['nullable', 'string', 'max:1'],
        ]);

        $iduser = session('user.iduser') ?? 1;
        $status = $validated['status'] ?? '0';

        try {
            $idpengadaan = DB::table('pengadaan')->insertGetId([
                'user_iduser'     => $iduser,
                'status'          => $status,
                'vendor_idvendor' => $validated['vendor_idvendor'],
                'subtotal_nilai'  => 0,
                'ppn'             => 0,
                'total_nilai'     => 0,
            ]);

            return redirect()
                ->route('pengadaan.index', ['idpengadaan' => $idpengadaan])
                ->with('success', "Header pengadaan #{$idpengadaan} berhasil dibuat.");
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal membuat pengadaan: ' . $e->getMessage());
        }
    }

    public function tambahDetail(Request $request, int|string $idpengadaan)
    {
        $idpengadaan = (int) $idpengadaan;

        $validated = $request->validate([
            'idbarang'     => ['required', 'integer', 'exists:barang,idbarang'],
            'jumlah'       => ['required', 'integer', 'min:1'],
            'harga_satuan' => ['required', 'integer', 'min:0'],
            'persen_ppn'   => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $persenPpn = $validated['persen_ppn'] ?? 11;

        $previewSubtotal = DB::selectOne(
            'SELECT `fn_hitung_subtotal`(?, ?) AS `subtotal`',
            [$validated['jumlah'], $validated['harga_satuan']]
        )->subtotal ?? 0;

        $previewPpn = DB::selectOne(
            'SELECT `fn_hitung_ppn`(?, ?) AS `ppn`',
            [$previewSubtotal, $persenPpn]
        )->ppn ?? 0;

        try {
            DB::statement(
                'CALL `sp_tambah_detail_pengadaan`(?, ?, ?, ?, ?)',
                [
                    $idpengadaan,
                    $validated['idbarang'],
                    $validated['jumlah'],
                    $validated['harga_satuan'],
                    $persenPpn,
                ]
            );

            return redirect()
                ->route('pengadaan.index', ['idpengadaan' => $idpengadaan])
                ->with('success', "Detail ditambahkan (subtotal item: {$previewSubtotal}, estimasi PPN: {$previewPpn}).");
        } catch (\Throwable $e) {
            return redirect()
                ->route('pengadaan.index', ['idpengadaan' => $idpengadaan])
                ->withInput()
                ->with('error', 'Gagal menambah detail pengadaan: ' . $e->getMessage());
        }
    }
}
