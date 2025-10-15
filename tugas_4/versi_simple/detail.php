<?php include 'db.php';
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM buku WHERE id=$id")->fetch_assoc();
?>

<h2>Detail Buku</h2>
<p><strong>Judul:</strong> <?= $data['judul'] ?></p>
<p><strong>ISBN:</strong> <?= $data['isbn'] ?></p>
<p><strong>Pengarang:</strong> <?= $data['pengarang'] ?></p>
<p><strong>Tanggal Rilis:</strong> <?= $data['tanggal_rilis'] ?></p>
<p><strong>Jumlah Halaman:</strong> <?= $data['jumlah_halaman'] ?></p>
<p><strong>Sinopsis:</strong> <?= $data['sinopsis'] ?></p>
<p><strong>Gambar:</strong> <img src="uploads/<?= $data['gambar'] ?>" width="100"></p>
<a href="index.php">Kembali</a>
