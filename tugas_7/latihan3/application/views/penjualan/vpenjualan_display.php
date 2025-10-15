<!-- Link Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ini adalah tempelan  -->
 <div class="w3-bar w3-border w3-light-grey w3-card-4">
        <a href="#" class="w3-bar-item w3-blue w3-button">Home</a>
        <?php if($this->session->userdata('access')=='Administrator'){ ?>
            <a href="#" class="w3-bar-item w3-button">Daftar Dosen</a>
            <a href="#" class="w3-bar-item w3-button">Daftar Mahasiswa</a>
            <a href="#" class="w3-bar-item w3-button">Daftar Mata Kuliah</a>
        <?php } if($this->session->userdata('access')=='Dosen'){ ?>
            <a href="#" class="w3-bar-item w3-button">Daftar Mahasiswa</a>
        <?php } if($this->session->userdata('access')=='Mahasiswa'){ ?>
            <a href="#" class="w3-bar-item w3-button">Daftar Mata Kuliah</a>
        <?php }; ?>
        <a href="<?php echo site_url('login/logout');?>" class="w3-bar-item w3-button w3-red w3-right">Keluar</a>
    </div>
    <div class="w3-container">
        <h1>Hai <?php echo $this->session->userdata('name'); ?></h1>
        <h3>Ini adalah halaman untuk  <?php echo $this->session->userdata('access'); ?></h3>
    </div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Aplikasi Toko</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('barang') ?>">Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('pelanggan') ?>">Pelanggan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('penjualan') ?>">Penjualan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('laporan') ?>">Laporan</a></li>
      </ul>
    </div>
  </div>
</nav>
<br>

<!-- Konten -->
<div class="container">
  <h3 class="text-center">DATA PENJUALAN</h3>

  <!-- Detail Penjualan -->
  <table class="table table-bordered">
    <tr><td>No Nota</td><td>:</td><td><?=$mpenjualan['nonota']?></td></tr>
    <tr><td>Pelanggan</td><td>:</td><td><?=$mpenjualan['pelanggan']?></td></tr>
    <tr><td>Tanggal</td><td>:</td><td><?=$mpenjualan['tanggal']?></td></tr>
    <tr><td>Total Item</td><td>:</td><td><?=$mpenjualan['totalitem']?></td></tr>
    <tr><td>Total Harga</td><td>:</td><td id='total'><?=$mpenjualan['totalharga']?></td></tr>
  </table>
  
  <!-- Daftar Barang -->
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Harga Satuan</th>
        <th>Jumlah</th>
        <th>Sub Total</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; ?>
      <?php $total = 0; ?>
      <?php foreach ($dpenjualan as $jual) : ?>
        <tr>
          <td><?=$no?></td>
          <td><?=$jual['kdbrg']?></td>
          <td><?=$jual['nmbrg']?></td>
          <td><?=$jual['hargasat']?></td>
          <td><?=$jual['jumlah']?></td>
          <td><?=$jual['subtotal']?></td>
        </tr>
        <?php $no++; ?>
        <?php $total = $total + $jual['subtotal']; ?>
      <?php endforeach; ?>
      <?php print("<script>total.innerHTML = ".$total.";</script>"); ?>
    </tbody>
  </table>
  
  <a href="<?= base_url('penjualan')?>" class="btn btn-secondary">Kembali</a>
</div>

<!-- Bootstrap JS (Opsional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
