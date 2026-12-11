<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penerimaan Barang - Asparagus Enterprise</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include resource_path('views/partials/navbar.blade.php'); ?>

<div class="container pb-4">
    <h3 class="mb-4">Penerimaan Barang <small class="text-muted fs-6">(Trigger: <code>trg_detail_penerimaan_after_insert</code>)</small></h3>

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
                <div class="card-header bg-primary text-white">1. Buat Header Penerimaan</div>
                <div class="card-body">
                    <form action="<?= route('penerimaan.store') ?>" method="POST">
                        <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                        <div class="mb-3">
                            <label class="form-label">Referensi Pengadaan</label>
                            <select name="idpengadaan" class="form-select" required>
                                <?php foreach ($pengadaan as $pg): ?>
                                    <option value="<?= $pg->idpengadaan ?>">
                                        Pengadaan #<?= $pg->idpengadaan ?> (Total: Rp <?= number_format($pg->total_nilai ?? 0, 0, ',', '.') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <input type="text" name="status" class="form-control" maxlength="1" value="<?= old('status', '1') ?>">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Buat Penerimaan</button>
                    </form>
                </div>
            </div>

            <?php if ($selectedId): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">2. Tambah Detail Penerimaan #<?= $selectedId ?></div>
                    <div class="card-body">
                        <form action="<?= route('penerimaan.detail.store', ['idpenerimaan' => $selectedId]) ?>" method="POST">
                            <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                            <div class="mb-3">
                                <label class="form-label">Barang</label>
                                <select name="barang_idbarang" class="form-select" required>
                                    <?php foreach ($barang as $b): ?>
                                        <option value="<?= $b->idbarang ?>"><?= $b->nama_barang ?> (<?= $b->nama_satuan ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jumlah Terima</label>
                                <input type="number" name="jumlah_terima" class="form-control" min="1" required value="<?= old('jumlah_terima', 10) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Harga Satuan Terima</label>
                                <input type="number" name="harga_satuan_terima" class="form-control" min="0" required value="<?= old('harga_satuan_terima', 385000) ?>">
                            </div>
                            <button type="submit" class="btn btn-success w-100">Simpan (Memicu Trigger Stok)</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">Daftar Penerimaan</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-sm align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ID Pengadaan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($daftarPenerimaan) > 0): ?>
                                <?php foreach ($daftarPenerimaan as $pn): ?>
                                    <tr class="<?= (int) $selectedId === (int) $pn->idpenerimaan ? 'table-primary' : '' ?>">
                                        <td>#<?= $pn->idpenerimaan ?></td>
                                        <td>#<?= $pn->idpengadaan ?></td>
                                        <td><?= $pn->status ?></td>
                                        <td>
                                            <a href="<?= route('penerimaan.index', ['idpenerimaan' => $pn->idpenerimaan]) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center">Belum ada data penerimaan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">Detail Item Penerimaan <?= $selectedId ? '#' . $selectedId : '' ?></div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-sm align-middle">
                        <thead>
                            <tr>
                                <th>ID Detail</th>
                                <th>Barang</th>
                                <th>Jumlah Terima</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($detailPenerimaan) > 0): ?>
                                <?php foreach ($detailPenerimaan as $dp): ?>
                                    <tr>
                                        <td><?= $dp->iddetail_penerimaan ?></td>
                                        <td><?= $dp->nama_barang ?></td>
                                        <td><?= $dp->jumlah_terima ?></td>
                                        <td>Rp <?= number_format($dp->harga_satuan_terima, 0, ',', '.') ?></td>
                                        <td>Rp <?= number_format($dp->sub_total_terima, 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center">Belum ada detail item pada penerimaan ini.</td></tr>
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
