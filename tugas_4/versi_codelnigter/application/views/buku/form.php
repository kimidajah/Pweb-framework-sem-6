<h2>Form Buku</h2>
<form method="post" enctype="multipart/form-data">
    <label>ISBN:</label><br>
    <input type="text" name="isbn" value="<?php echo isset($buku) ? $buku->isbn : ''; ?>"><br>

    <label>Judul:</label><br>
    <input type="text" name="judul" value="<?php echo isset($buku) ? $buku->judul : ''; ?>"><br>

    <label>Pengarang:</label><br>
    <input type="text" name="pengarang" value="<?php echo isset($buku) ? $buku->pengarang : ''; ?>"><br>

    <label>Tanggal Rilis:</label><br>
    <input type="date" name="tanggal_rilis" value="<?php echo isset($buku) ? $buku->tanggal_rilis : ''; ?>"><br>

    <label>Jumlah Halaman:</label><br>
    <input type="number" name="jumlah_halaman" value="<?php echo isset($buku) ? $buku->jumlah_halaman : ''; ?>"><br>

    <label>Sinopsis:</label><br>
    <textarea name="sinopsis"><?php echo isset($buku) ? $buku->sinopsis : ''; ?></textarea><br>

    <label>Upload Gambar:</label><br>
    <input type="file" name="gambar"><br>

    <?php if (isset($buku) && $buku->gambar): ?>
        <p>Gambar saat ini: <img src="<?php echo base_url('uploads/'.$buku->gambar); ?>" width="100"></p>
    <?php endif; ?>

    <br>
    <button type="submit">Simpan</button>
</form>
