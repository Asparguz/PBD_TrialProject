<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Stok - Asparagus Enterprise</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include resource_path('views/partials/navbar.blade.php'); ?>

<div class="container pb-4">
    <h3 class="mb-4">Kartu Stok & Rekap Barang <small class="text-muted fs-6">(SP: <code>sp_stok_barang</code>)</small></h3>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="<?= route('kartu_stok.index') ?>" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <select name="idbarang" class="form-select">
                        <option value="">-- Semua Barang --</option>
                        <?php foreach ($barang as $b): ?>
                            <option value="<?= $b->idbarang ?>" <?= (string) $idbarangParam === (string) $b->idbarang ? 'selected' : '' ?>>
                                <?= $b->nama_barang ?> (<?= $b->nama_satuan ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-dark">Terapkan Filter</button>
                    <a href="<?= route('kartu_stok.index') ?>" class="btn btn-outline-secondary">Reset</a>
                </div>
                <?php if (!is_null($stokTunggal)): ?>
                    <div class="col-md-4 text-md-end">
                        <span class="badge bg-info text-dark fs-6">
                            Stok Barang (via <code>fn_stok_barang</code>): <?= $stokTunggal ?>
                        </span>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">Rekap Stok Barang</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-sm align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Total Masuk</th>
                        <th>Total Keluar</th>
                        <th>Total Retur</th>
                        <th>Stok Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($rekapStok) > 0): ?>
                        <?php foreach ($rekapStok as $r): ?>
                            <tr>
                                <td><?= $r->idbarang ?></td>
                                <td><?= $r->nama_barang ?></td>
                                <td><?= $r->nama_satuan ?></td>
                                <td><?= $r->total_masuk ?></td>
                                <td><?= $r->total_keluar ?></td>
                                <td><?= $r->total_retur ?></td>
                                <td><strong><?= $r->stok_akhir ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">Data stok tidak tersedia.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">Riwayat Mutasi Kartu Stok</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-sm align-middle">
                <thead>
                    <tr>
                        <th>ID Mutasi</th>
                        <th>Jenis</th>
                        <th>Barang</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Saldo Stok</th>
                        <th>ID Transaksi</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($riwayatKartuStok) > 0): ?>
                        <?php foreach ($riwayatKartuStok as $ks): ?>
                            <tr>
                                <td><?= $ks->idkartu_stok ?></td>
                                <td>
                                    <span class="badge <?= $ks->jenis_transaksi === 'P' ? 'bg-success' : 'bg-danger' ?>">
                                        <?= $ks->jenis_transaksi === 'P' ? 'P (Masuk)' : 'K (Keluar)' ?>
                                    </span>
                                </td>
                                <td><?= $ks->nama_barang ?></td>
                                <td><?= $ks->masuk ?></td>
                                <td><?= $ks->keluar ?></td>
                                <td><strong><?= $ks->stock ?></strong></td>
                                <td>#<?= $ks->idtransaksi ?></td>
                                <td><?= $ks->created_at ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center">Belum ada riwayat mutasi kartu stok.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
