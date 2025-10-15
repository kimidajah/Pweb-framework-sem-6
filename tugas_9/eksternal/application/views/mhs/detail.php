<?php
include APPPATH . 'views/fragment/header.php';
include APPPATH . 'views/fragment/menu.php';
?>

<h1>Detail Mahasiswa</h1>

<div class="mb-2">
    <label>NIM</label>
    <div class="form-control"><?= $nim ?></div>
</div>
<div class="mb-2">
    <label>Nama</label>
    <div class="form-control"><?= $nama ?></div>
</div>
<div class="mb-2">
    <label>Program Studi</label>
    <div class="form-control"><?= $jurusan ?></div>
</div>
<div class="mb-2">
    <label>Jenis Kelamin</label>
    <div class="form-control"><?= $jk == 'L' ? 'Laki-laki' : 'Perempuan' ?></div>
</div>

<a class="btn btn-secondary" href="<?= base_url('mhs') ?>">Kembali</a>

<?php
include APPPATH . 'views/fragment/footer.php';
?>
