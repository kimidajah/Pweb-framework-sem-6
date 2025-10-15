<h2>Detail Buku</h2>
<p><strong>ISBN:</strong> <?php echo $buku->isbn; ?></p>
<p><strong>Judul:</strong> <?php echo $buku->judul; ?></p>
<p><strong>Pengarang:</strong> <?php echo $buku->pengarang; ?></p>
<p><strong>Tanggal Rilis:</strong> <?php echo $buku->tanggal_rilis; ?></p>
<p><strong>Jumlah Halaman:</strong> <?php echo $buku->jumlah_halaman; ?></p>
<p><strong>Sinopsis:</strong> <?php echo $buku->sinopsis; ?></p>
<p><strong>Gambar:</strong><br>
    <?php if ($buku->gambar): ?>
        <img src="<?php echo base_url('uploads/'.$buku->gambar); ?>" width="200">
    <?php else: ?>
        Tidak ada gambar
    <?php endif; ?>
</p>
<a href="<?php echo site_url('buku'); ?>">Kembali ke Daftar</a>
