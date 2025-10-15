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
    <h3 class="text-center">Ubah Data Pelanggan</h3>
    <form method="post" action="<?= base_url('pelanggan/simpan_ubah/' . $pelanggan['nopel']) ?>">
        <!-- CSRF Token -->
        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>" />

        <div class="form-group">
            <label for="nopel">Kode Pelanggan</label>
            <input type="text" name="nopel" id="nopel" class="form-control" value="<?= $pelanggan['nopel'] ?>" required>
        </div>
        <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control" value="<?= $pelanggan['nama'] ?>" required>
        </div>
        <div class="form-group">
            <label for="telp">Telepon</label>
            <input type="text" name="telp" id="telp" class="form-control" value="<?= $pelanggan['telp'] ?>" required>
        </div>
        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control" required><?= $pelanggan['alamat'] ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
        <a href="<?= base_url('pelanggan') ?>" class="btn btn-secondary mt-3">Batal</a>
    </form>
</div>

<!-- Bootstrap JS (Opsional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
