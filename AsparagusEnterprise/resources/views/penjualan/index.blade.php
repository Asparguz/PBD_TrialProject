<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penjualan - Asparagus Enterprise</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include resource_path('views/partials/navbar.blade.php'); ?>

<div class="container pb-4">
    <h3 class="mb-4">Penjualan Barang <small class="text-muted fs-6">(Function & Trigger Stok)</small></h3>

    <?php if (session('success')): ?>
        <div class="alert alert-success"><?= session('success') ?></div>
    <?php endif; ?>

    <?php if (session('error')): ?>
        <div class="alert alert-danger"><?= session('error') ?></div>
    <?php endif; ?>

    <?php if (isset($errors) && $errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors->all() as $err): ?>
                    <li><?= $err ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">1. Buat Header Penjualan</div>
                <div class="card-body">
                    <form action="<?= route('penjualan.store') ?>" method="POST">
                        <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                        <div class="mb-3">
                            <label class="form-label">Margin Penjualan</label>
                            <select name="idmargin_penjualan" class="form-select" required>
                                <?php foreach ($margin as $m): ?>
                                    <option value="<?= $m->idmargin_penjualan ?>">Margin #<?= $m->idmargin_penjualan ?> (<?= $m->persen ?>%)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Buat Penjualan</button>
                    </form>
                </div>
            </div>

            <?php if ($selectedId): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">2. Tambah Detail Penjualan #<?= $selectedId ?></div>
                    <div class="card-body">
                        <form action="<?= route('penjualan.detail.store', ['idpenjualan' => $selectedId]) ?>" method="POST">
                            <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                            <div class="mb-3">
                                <label class="form-label">Barang</label>
                                <select name="idbarang" class="form-select" required>
                                    <?php foreach ($barang as $b): ?>
                                        <option value="<?= $b->idbarang ?>"><?= $b->nama_barang ?> (<?= $b->nama_satuan ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jumlah Terjual</label>
                                <input type="number" name="jumlah" class="form-control" min="1" required value="<?= old('jumlah', 2) ?>">
                            </div>
                            <small class="text-muted d-block mb-3">
                                Harga jual dihitung otomatis via <code>fn_hitung_harga_jual</code>; stok dicek & dipotong otomatis via Trigger.
                            </small>
                            <button type="submit" class="btn btn-warning w-100">Simpan Penjualan</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">Daftar Penjualan</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-sm align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Margin</th>
                                <th>Subtotal</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($daftarPenjualan) > 0): ?>
                                <?php foreach ($daftarPenjualan as $pj): ?>
                                    <tr class="<?= (int) $selectedId === (int) $pj->idpenjualan ? 'table-primary' : '' ?>">
                                        <td>#<?= $pj->idpenjualan ?></td>
                                        <td><?= $pj->persen_margin ?? '-' ?>%</td>
                                        <td>Rp <?= number_format($pj->subtotal_nilai ?? 0, 0, ',', '.') ?></td>
                                        <td><strong>Rp <?= number_format($pj->total_nilai ?? 0, 0, ',', '.') ?></strong></td>
                                        <td>
                                            <a href="<?= route('penjualan.index', ['idpenjualan' => $pj->idpenjualan]) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center">Belum ada data penjualan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">Detail Item Penjualan <?= $selectedId ? '#' . $selectedId : '' ?></div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-sm align-middle">
                        <thead>
                            <tr>
                                <th>ID Detail</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($detailPenjualan) > 0): ?>
                                <?php foreach ($detailPenjualan as $dpj): ?>
                                    <tr>
                                        <td><?= $dpj->iddetail_penjualan ?></td>
                                        <td><?= $dpj->nama_barang ?></td>
                                        <td><?= $dpj->jumlah ?></td>
                                        <td>Rp <?= number_format($dpj->harga_satuan, 0, ',', '.') ?></td>
                                        <td>Rp <?= number_format($dpj->subtotal, 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center">Belum ada detail item pada penjualan ini.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
