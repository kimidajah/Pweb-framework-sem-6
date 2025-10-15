<h2>Daftar Buku</h2>
<a href="<?php echo site_url('buku/tambah'); ?>">Tambah Data</a>
<table border="1" cellpadding="5">
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Pengarang</th>
        <th>Tanggal Rilis</th>
        <th>Jumlah Halaman</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; foreach ($buku as $b) : ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $b->judul; ?></td>
        <td><?php echo $b->pengarang; ?></td>
        <td><?php echo $b->tanggal_rilis; ?></td>
        <td><?php echo $b->jumlah_halaman; ?></td>
        <td>
            <a href="<?php echo site_url('buku/detail/'.$b->id); ?>">Detail</a> |
            <a href="<?php echo site_url('buku/ubah/'.$b->id); ?>">Ubah</a> |
            <a href="<?php echo site_url('buku/hapus/'.$b->id); ?>" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
