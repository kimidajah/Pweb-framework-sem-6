<!DOCTYPE html>
<html>
<head>
    <title>Daftar Barang</title>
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
                    <li class="nav-item"><a class="nav-link active" href="<?= site_url('barang') ?>">Barang</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('pelanggan') ?>">Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('penjualan') ?>">Penjualan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('laporan') ?>">Laporan</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Daftar Barang</h2>
        <a href="<?= base_url('barang/tambah') ?>" class="btn btn-primary mb-3">Tambah Barang</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($barang as $i => $b): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= $b['kdbrg'] ?></td>
                    <td><?= $b['nmbrg'] ?></td>
                    <td>Rp <?= number_format($b['hargasat'], 0, ',', '.') ?></td>
                    <td><?= $b['jumlah'] ?></td>
                    <td><?= $b['stok'] ?></td>
                    <td>
                        <a href="<?= base_url('barang/detail/'.$b['kdbrg']) ?>" class="btn btn-info btn-sm">Detail</a>
                        <a href="<?= base_url('barang/edit/'.$b['kdbrg']) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= base_url('barang/hapus/'.$b['kdbrg']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
