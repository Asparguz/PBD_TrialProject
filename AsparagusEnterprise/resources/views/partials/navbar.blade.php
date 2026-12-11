<?php
    $currentUser = session('user');
    $currentRoute = request()->route()?->getName() ?? '';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= route('barang.index') ?>">
            <span class="badge bg-success">AE</span>
            <span>Asparagus Enterprise</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($currentRoute, 'barang.') ? 'active fw-semibold' : '' ?>" href="<?= route('barang.index') ?>">
                        Master Barang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($currentRoute, 'pengadaan.') ? 'active fw-semibold' : '' ?>" href="<?= route('pengadaan.index') ?>">
                        Pengadaan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($currentRoute, 'penerimaan.') ? 'active fw-semibold' : '' ?>" href="<?= route('penerimaan.index') ?>">
                        Penerimaan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($currentRoute, 'penjualan.') ? 'active fw-semibold' : '' ?>" href="<?= route('penjualan.index') ?>">
                        Penjualan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($currentRoute, 'kartu_stok.') ? 'active fw-semibold' : '' ?>" href="<?= route('kartu_stok.index') ?>">
                        Kartu Stok
                    </a>
                </li>
            </ul>

            <?php if ($currentUser): ?>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-light small text-end">
                        <div class="fw-semibold"><?= htmlspecialchars($currentUser['username']) ?></div>
                        <span class="badge bg-secondary"><?= htmlspecialchars($currentUser['nama_role']) ?></span>
                    </div>
                    <form action="<?= route('logout') ?>" method="POST" class="m-0">
                        <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>
