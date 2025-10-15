<?php
include APPPATH . 'views/fragment/header.php';
include APPPATH . 'views/fragment/menu.php';
?>

<h1>Daftar Mahasiswa</h1>
<div class="d-flex justify-content-end mb-2">
    <a class="btn btn-success btn-sm" href="<?= base_url("mhs/form") ?>">Tambah</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Jenis Kelamin</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($mhs as $data): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $data['nim'] ?></td>
            <td><?= $data['nama'] ?></td>
            <td><?= $data['jurusan'] ?></td>
            <td><?= $data['jk'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
            <td>
                <a class="btn btn-info btn-sm" href="<?= base_url("mhs/detail/{$data['nim']}") ?>">Detail</a>
                <a class="btn btn-warning btn-sm" href="<?= base_url("mhs/form/{$data['nim']}") ?>">Edit</a>
                <a class="btn btn-danger btn-sm" onclick="return confirm('menghapus data?')" href="<?= base_url("mhs/delete/{$data['nim']}") ?>">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
include APPPATH . 'views/fragment/footer.php';
?>
