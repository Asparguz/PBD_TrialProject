<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengadaan - Asparagus Enterprise</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include resource_path('views/partials/navbar.blade.php'); ?>

<div class="container pb-4">
    <h3 class="mb-4">Pengadaan Barang <small class="text-muted fs-6">(SP: <code>sp_tambah_detail_pengadaan</code>)</small></h3>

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
                <div class="card-header bg-primary text-white">1. Buat Header Pengadaan</div>
                <div class="card-body">
                    <form action="<?= route('pengadaan.store') ?>" method="POST">
                        <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                        <div class="mb-3">
                            <label class="form-label">Vendor</label>
                            <select name="vendor_idvendor" class="form-select" required>
                                <?php foreach ($vendor as $v): ?>
                                    <option value="<?= $v->idvendor ?>"><?= $v->nama_vendor ?? ('Vendor #' . $v->idvendor) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="0">0 (Draft / Terbuka)</option>
                                <option value="1">1 (Selesai)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Buat Pengadaan</button>
                    </form>
                </div>
            </div>

            <?php if ($selectedId): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">2. Tambah Detail ke Pengadaan #<?= $selectedId ?></div>
                    <div class="card-body">
                        <form action="<?= route('pengadaan.detail.store', ['idpengadaan' => $selectedId]) ?>" method="POST">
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
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="jumlah" class="form-control" min="1" required value="<?= old('jumlah', 5) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Harga Satuan</label>
                                <input type="number" name="harga_satuan" class="form-control" min="0" required value="<?= old('harga_satuan', 385000) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">PPN (%)</label>
                                <input type="number" step="0.01" name="persen_ppn" class="form-control" min="0" max="100" value="<?= old('persen_ppn', 11) ?>">
                            </div>
                            <button type="submit" class="btn btn-success w-100">Simpan Detail (Via SP)</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">Daftar Pengadaan</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-sm align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Vendor</th>
                                <th>Status</th>
                                <th>Subtotal</th>
                                <th>PPN</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($daftarPengadaan) > 0): ?>
                                <?php foreach ($daftarPengadaan as $p): ?>
                                    <tr class="<?= (int) $selectedId === (int) $p->idpengadaan ? 'table-primary' : '' ?>">
                                        <td>#<?= $p->idpengadaan ?></td>
                                        <td><?= $p->nama_vendor ?? '-' ?></td>
                                        <td><?= $p->status ?></td>
                                        <td>Rp <?= number_format($p->subtotal_nilai ?? 0, 0, ',', '.') ?></td>
                                        <td>Rp <?= number_format($p->ppn ?? 0, 0, ',', '.') ?></td>
                                        <td><strong>Rp <?= number_format($p->total_nilai ?? 0, 0, ',', '.') ?></strong></td>
                                        <td>
                                            <a href="<?= route('pengadaan.index', ['idpengadaan' => $p->idpengadaan]) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center">Belum ada data pengadaan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">Detail Item Pengadaan <?= $selectedId ? '#' . $selectedId : '' ?></div>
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
                            <?php if (count($detailPengadaan) > 0): ?>
                                <?php foreach ($detailPengadaan as $dp): ?>
                                    <tr>
                                        <td><?= $dp->iddetail_pengadaan ?></td>
                                        <td><?= $dp->nama_barang ?></td>
                                        <td><?= $dp->jumlah ?></td>
                                        <td>Rp <?= number_format($dp->harga_satuan, 0, ',', '.') ?></td>
                                        <td>Rp <?= number_format($dp->sub_total, 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center">Belum ada detail item pada pengadaan ini.</td></tr>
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
