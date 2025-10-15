<?php
include "koneksi.php";

$id = "";
$nim = "";
$nama = "";
$tempat_lahir = "";
$tanggal_lahir = "";
$jenis_kelamin = "";
$hobi = [];
$agama = "";
$keterangan = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $nim = $data['nim'];
        $nama = $data['nama'];
        $tempat_lahir = $data['tempat_lahir'];
        $tanggal_lahir = $data['tanggal_lahir'];
        $jenis_kelamin = $data['jenis_kelamin'];
        $hobi = !empty($data['hobi']) ? explode(", ", $data['hobi']) : [];
        $agama = $data['agama'];
        $keterangan = $data['keterangan'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>FORM MAHASISWA</h1>
        <form method="post" action="proses.php">
            <input type="hidden" name="id" value="<?= $id ?>"/>
            <table>
                <tr><td>NIM</td><td>:</td><td><input type="text" name="nim" value="<?= $nim ?>" required/></td></tr>
                <tr><td>Nama</td><td>:</td><td><input type="text" name="nama" value="<?= $nama ?>" required/></td></tr>
                <tr><td>Tempat Lahir</td><td>:</td><td><input type="text" name="tempat_lahir" value="<?= $tempat_lahir ?>" required/></td></tr>
                <tr><td>Tanggal Lahir</td><td>:</td><td><input type="date" name="tanggal_lahir" value="<?= $tanggal_lahir ?>" required/></td></tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>:</td>
                    <td>
                        <input type="radio" name="jenis_kelamin" value="Laki-laki" <?= ($jenis_kelamin == "Laki-laki") ? "checked" : "" ?>/> Laki-laki
                        <input type="radio" name="jenis_kelamin" value="Perempuan" <?= ($jenis_kelamin == "Perempuan") ? "checked" : "" ?>/> Perempuan
                    </td>
                </tr>
                <tr>
                    <td>Hobi</td>
                    <td>:</td>
                    <td>
                        <input type="checkbox" name="hobi[]" value="Mengarang" <?= in_array("Mengarang", $hobi) ? "checked" : "" ?>/> Mengarang
                        <input type="checkbox" name="hobi[]" value="Catur" <?= in_array("Catur", $hobi) ? "checked" : "" ?>/> Catur
                        <input type="checkbox" name="hobi[]" value="Memprogram" <?= in_array("Memprogram", $hobi) ? "checked" : "" ?>/> Memprogram
                    </td>
                </tr>
                <tr><td>Agama</td><td>:</td><td>
                    <select name="agama">
                        <option value="Islam" <?= ($agama == "Islam") ? "selected" : "" ?>>Islam</option>
                        <option value="Kristen" <?= ($agama == "Kristen") ? "selected" : "" ?>>Kristen</option>
                        <option value="Hindu" <?= ($agama == "Hindu") ? "selected" : "" ?>>Hindu</option>
                        <option value="Buddha" <?= ($agama == "Buddha") ? "selected" : "" ?>>Buddha</option>
                    </select>
                </td></tr>
                <tr><td>Keterangan</td><td>:</td><td><textarea name="keterangan"><?= $keterangan ?></textarea></td></tr>
                <tr><td colspan="3" class="center"><input type="submit" name="simpan" value="SIMPAN"/></td></tr>
            </table>
        </form>
    </div>
</body>
</html>
