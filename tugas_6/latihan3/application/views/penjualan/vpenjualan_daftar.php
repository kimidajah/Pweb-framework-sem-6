<!-- Link Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Manajemen Penjualan</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('barang') ?>">Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('pelanggan') ?>">Pelanggan</a></li>
        <li class="nav-item"><a class="nav-link active" href="<?= base_url('penjualan') ?>">Penjualan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('laporan') ?>">Laporan</a></li>
      </ul>
    </div>
  </div>
</nav>
<br>

<!-- Konten -->
<div class="container">
  <h3 class="text-center">DAFTAR PENJUALAN</h3>
  <table class="table table-bordered table-striped">
    <thead class="table-dark text-center">
      <tr>
        <th>No</th>
        <th>No Nota</th>
        <th>ID Pelanggan</th>
        <th>Tanggal</th>
        <th>Total Item</th>
        <th>Total Harga</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1;?>
      <?php foreach ($daftar as $jual) : ?>
        <tr>
          <td class="text-center"><?=$no?></td>
          <td><?=$jual['nonota']?></td>
          <td><?=$jual['pelanggan']?></td>
          <td><?=$jual['tanggal']?></td>
          <td class="text-center"><?=$jual['totalitem']?></td>
          <td>Rp<?=number_format($jual['totalharga'], 0, ',', '.')?></td>
          <td class="text-center">
            <a class="btn btn-sm btn-info" href="<?= base_url('penjualan/display/'.$jual['nonota'])?>">Detail</a>
            <a class="btn btn-sm btn-warning" href="<?= base_url('penjualan/edit/'.$jual['nonota'])?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="<?= base_url('penjualan/hapus/' . $jual['nonota']); ?>" 
               onclick="return confirm('Yakin hapus data ini?')">Delete</a>
          </td>
        </tr>
        <?php $no++;?>
      <?php endforeach; ?>
    </tbody>
  </table>

  <a href="<?= base_url('penjualan/tambah')?>" class="btn btn-primary">Tambah Penjualan</a>
</div>
