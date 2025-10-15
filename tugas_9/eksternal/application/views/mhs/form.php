<?php
include APPPATH . 'views/fragment/header.php';
include APPPATH . 'views/fragment/menu.php';
?>

<h1><?= $nim ? 'Edit' : 'Tambah' ?> Mahasiswa</h1>

<form method="post" action="<?= base_url('mhs/save') ?>">
    <?php if ($nim): ?>
        <input type="hidden" name="is_edit" value="1">
    <?php endif; ?>
    
    <div class="mb-2">
        <label for="nim">NIM</label>
        <input type="text" name="nim" id="nim" class="form-control" value="<?= $nim ?>" <?= $nim ? 'readonly' : '' ?> required>
    </div>

    <div class="mb-2">
        <label for="nama">Nama</label>
        <input type="text" name="nama" id="nama" class="form-control" value="<?= $nama ?>" required>
    </div>

    <div class="mb-2">
        <label for="jurusan">Program Studi</label>
        <input type="text" name="jurusan" id="jurusan" class="form-control" value="<?= $jurusan ?>" required>
    </div>

    <div class="mb-2">
        <label for="jk">Jenis Kelamin</label>
        <select name="jk" id="jk" class="form-control" required>
            <option value="L" <?= $jk == 'L' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="P" <?= $jk == 'P' ? 'selected' : '' ?>>Perempuan</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary"><?= $nim ? 'Update' : 'Simpan' ?></button>
    <a href="<?= base_url('mhs') ?>" class="btn btn-secondary">Kembali</a>
</form>

<?php
include APPPATH . 'views/fragment/footer.php';
?>
