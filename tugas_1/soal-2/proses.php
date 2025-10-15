<?php
include "koneksi.php";

// Tambah atau Edit Data
if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";
    $agama = $_POST['agama'];
    $keterangan = $_POST['keterangan'];

    if ($id) {
        $query = "UPDATE mahasiswa SET nim='$nim', nama='$nama', tempat_lahir='$tempat_lahir', tanggal_lahir='$tanggal_lahir', jenis_kelamin='$jenis_kelamin', hobi='$hobi', agama='$agama', keterangan='$keterangan' WHERE id='$id'";
    } else {
        $query = "INSERT INTO mahasiswa (nim, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, hobi, agama, keterangan) VALUES ('$nim', '$nama', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$hobi', '$agama', '$keterangan')";
    }

    mysqli_query($conn, $query);
    header("Location: index.php");
}

// Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");
    header("Location: index.php");
}
?>
