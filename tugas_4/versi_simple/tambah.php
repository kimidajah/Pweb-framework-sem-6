<?php include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $judul = $_POST['judul'];
  $isbn = $_POST['isbn'];
  $pengarang = $_POST['pengarang'];
  $tanggal_rilis = $_POST['tanggal_rilis'];
  $jumlah_halaman = $_POST['jumlah_halaman'];
  $sinopsis = $_POST['sinopsis'];

  $gambar = $_FILES['gambar']['name'];
  $tmp = $_FILES['gambar']['tmp_name'];
  move_uploaded_file($tmp, "uploads/".$gambar);

  $sql = "INSERT INTO buku (isbn, judul, pengarang, tanggal_rilis, jumlah_halaman, sinopsis, gambar)
          VALUES ('$isbn', '$judul', '$pengarang', '$tanggal_rilis', '$jumlah_halaman', '$sinopsis', '$gambar')";
  $koneksi->query($sql);
  header("Location: index.php");
}
?>

<h2>Tambah Buku</h2>
<form method="post" enctype="multipart/form-data">
  Judul: <input type="text" name="judul"><br>
  ISBN: <input type="text" name="isbn"><br>
  Pengarang: <input type="text" name="pengarang"><br>
  Tanggal Rilis: <input type="date" name="tanggal_rilis"><br>
  Jumlah Halaman: <input type="number" name="jumlah_halaman"><br>
  Sinopsis:<br><textarea name="sinopsis"></textarea><br>
  Gambar: <input type="file" name="gambar"><br>
  <button type="submit">Simpan</button>
</form>
<a href="index.php">Kembali</a>
