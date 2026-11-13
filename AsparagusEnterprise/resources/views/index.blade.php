<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Barang - Asparagus Enterprise</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <h2 class="mb-4">Manajemen Barang (View, SP, Function & Trigger)</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Info dari SQL FUNCTION -->
    <div class="alert alert-info">
        <strong>Hasil SQL Function <code>fn_jumlah_barang('p', 'o')</code>:</strong>
        Terdapat <strong>{{ $totalBarangTertentu }}</strong> barang dengan jenis Pupuk & Obat.
    </div>

    <div class="row">
        <!-- Form Tambah Barang (Uji TRIGGER) -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">Tambah Barang (Uji Trigger)</div>
                <div class="card-body">
                    <form action="{{ route('barang.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Nama Barang</label>
                            <input type="text" name="nama" class="form-control" required placeholder="Contoh: Pupuk Urea">
                        </div>
                        <div class="mb-3">
                            <label>Jenis Barang</label>
                            <select name="jenis" class="form-select" required>
                                <option value="p">Pupuk (p)</option>
                                <option value="o">Obat (o)</option>
                                <option value="b">Benih (b)</option>
                                <option value="a">Alat Tulis (a)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Satuan (Dari v_satuan)</label>
                            <select name="idsatuan" class="form-select" required>
                                @foreach($satuan as $s)
                                    <option value="{{ $s->idsatuan }}">{{ $s->nama_satuan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Harga</label>
                            <input type="number" name="harga" class="form-control" required placeholder="15000">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan (Tanpa Input ID)</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Data Barang (Dari VIEW & STORED PROCEDURE) -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span>Data dari <code>v_barang</code> / <code>sp_tabel</code></span>
                    <a href="{{ route('barang.index') }}" class="btn btn-sm btn-secondary">Reset Filter</a>
                </div>
                <div class="card-body">
                    <!-- Form Filter menggunakan STORED PROCEDURE -->
                    <form action="{{ route('barang.filter') }}" method="GET" class="row g-2 mb-3">
                        <div class="col-auto">
                            <input type="text" name="jenis1" class="form-control form-control-sm" placeholder="Jenis 1 (mis: Pupuk)" value="{{ request('jenis1', 'Pupuk') }}">
                        </div>
                        <div class="col-auto">
                            <input type="text" name="jenis2" class="form-control form-control-sm" placeholder="Jenis 2 (mis: Obat)" value="{{ request('jenis2', 'Obat') }}">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-warning">Panggil SP (sp_tabel)</button>
                        </div>
                    </form>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Barang</th>
                                <th>Jenis</th>
                                <th>Satuan</th>
                                <th>Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barang as $b)
                                <tr>
                                    <td>{{ $b->idbarang }}</td>
                                    <td>{{ $b->nama_barang }}</td>
                                    <td>{{ $b->jenis_barang }}</td>
                                    <td>{{ $b->nama_satuan }}</td>
                                    <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $b->status_barang == 'Aktif' ? 'bg-success' : 'bg-danger' }}">
                                            {{ $b->status_barang }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Data belum tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
