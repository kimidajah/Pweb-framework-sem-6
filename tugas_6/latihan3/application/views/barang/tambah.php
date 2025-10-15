<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Manajemen Penjualan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('barang') ?>">Barang</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('pelanggan') ?>">Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('penjualan') ?>">Penjualan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Laporan</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h3>Tambah Barang</h3>
        <form action="<?= site_url('barang/simpan_tambah') ?>" method="post">
            <div class="mb-3">
                <label for="kdbrg" class="form-label">Kode Barang</label>
                <input type="text" name="kdbrg" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="nmbrg" class="form-label">Nama Barang</label>
                <input type="text" name="nmbrg" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="hargasat" class="form-label">Harga Satuan</label>
                <input type="number" name="hargasat" class="form-control" step="0.01" required>
            </div>
            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('barang') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
