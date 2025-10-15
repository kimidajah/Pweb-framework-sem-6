<?php include 'db.php';
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM buku WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $judul = $_POST['judul'];
  $isbn = $_POST['isbn'];
  $pengarang = $_POST['pengarang'];
  $tanggal_rilis = $_POST['tanggal_rilis'];
  $jumlah_halaman = $_POST['jumlah_halaman'];
  $sinopsis = $_POST['sinopsis'];

  $gambar = $_FILES['gambar']['name'];
  if ($gambar != "") {
    $tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp, "uploads/".$gambar);
  } else {
    $gambar = $data['gambar'];
  }

  $sql = "UPDATE buku SET isbn='$isbn', judul='$judul', pengarang='$pengarang',
          tanggal_rilis='$tanggal_rilis', jumlah_halaman='$jumlah_halaman',
          sinopsis='$sinopsis', gambar='$gambar' WHERE id=$id";
  $koneksi->query($sql);
  header("Location: index.php");
}
?>

<h2>Ubah Buku</h2>
<form method="post" enctype="multipart/form-data">
  Judul: <input type="text" name="judul" value="<?= $data['judul'] ?>"><br>
  ISBN: <input type="text" name="isbn" value="<?= $data['isbn'] ?>"><br>
  Pengarang: <input type="text" name="pengarang" value="<?= $data['pengarang'] ?>"><br>
  Tanggal Rilis: <input type="date" name="tanggal_rilis" value="<?= $data['tanggal_rilis'] ?>"><br>
  Jumlah Halaman: <input type="number" name="jumlah_halaman" value="<?= $data['jumlah_halaman'] ?>"><br>
  Sinopsis:<br><textarea name="sinopsis"><?= $data['sinopsis'] ?></textarea><br>
  Gambar: <input type="file" name="gambar"><br>
  <button type="submit">Simpan</button>
</form>
<a href="index.php">Kembali</a>
