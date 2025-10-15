<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pelanggan</title>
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
        <li class="nav-item"><a class="nav-link active" aria-current="page" href="<?= site_url('pelanggan') ?>">Pelanggan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('penjualan') ?>">Penjualan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('laporan') ?>">Laporan</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Pelanggan</h2>
        <a href="<?= base_url('pelanggan/tambah') ?>" class="btn btn-primary">+ Tambah Pelanggan</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Telp</th>
                <th>Alamat</th>
                <th>Moto Hidup</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pelanggan as $i => $p): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= $p['nama'] ?></td>
                <td><?= $p['telp'] ?></td>
                <td><?= $p['alamat'] ?></td>
                <td><?= $p['telepon'] ?></td>
                <td>
                    <a href="<?= base_url('pelanggan/detail/' . $p['nopel']) ?>" class="btn btn-sm btn-info">Detail</a>
                    <a href="<?= base_url('pelanggan/edit/' . $p['nopel']) ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="<?= base_url('pelanggan/hapus/' . $p['nopel']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
