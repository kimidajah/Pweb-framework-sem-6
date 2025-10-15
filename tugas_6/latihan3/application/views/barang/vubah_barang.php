<!-- Link Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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
    <h3 class="text-center">Ubah Barang</h3>
    <form method="post" action="<?= base_url('barang/simpan_ubah/' . $barang['kdbrg']) ?>">
        <!-- CSRF Token -->
        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>" />

        <div class="form-group">
            <label for="kdbrg">Kode Barang</label>
            <input type="text" name="kdbrg" id="kdbrg" class="form-control" value="<?= $barang['kdbrg'] ?>" required>
        </div>

        <div class="form-group">
            <label for="nmbrg">Nama Barang</label>
            <input type="text" name="nmbrg" id="nmbrg" class="form-control" value="<?= $barang['nmbrg'] ?>" required>
        </div>

        <div class="form-group">
            <label for="hargasat">Harga Satuan</label>
            <input type="number" name="hargasat" id="hargasat" class="form-control" value="<?= $barang['hargasat'] ?>" required>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?= base_url('barang') ?>" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<!-- Bootstrap JS (Opsional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
