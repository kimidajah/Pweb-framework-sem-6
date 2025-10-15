<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="styleForIndex.css">
</head>
<body>
    <div class="container">
        <h1>DATA MAHASISWA</h1>
        <a href="form.php" class="button">[+] Tambah Mahasiswa</a>
        <br><br>
        <div class="card-container">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM mahasiswa");
            while ($data = mysqli_fetch_assoc($query)) {
                echo "<div class='id-card'>
                        <div class='card-header'>
                            <span class='rating'>ID: {$data['id']}</span>
                            <span class='position'>{$data['nim']}</span>
                        </div>
                        <div class='card-body'>
                            <img src='avatar.png' class='profile-pic' alt='Profile Picture'>
                            <h3>{$data['nama']}</h3>
                            <p><strong>TTL:</strong> {$data['tempat_lahir']}, {$data['tanggal_lahir']}</p>
                            <p><strong>Jenis Kelamin:</strong> {$data['jenis_kelamin']}</p>
                            <p><strong>Hobi:</strong> {$data['hobi']}</p>
                            <p><strong>Agama:</strong> {$data['agama']}</p>
                            <p><strong>Keterangan:</strong> {$data['keterangan']}</p>
                        </div>
                        <div class='card-footer'>
                            <a href='form.php?id={$data['id']}' class='button small'>Edit</a>
                            <a href='proses.php?hapus={$data['id']}' class='button small' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                        </div>
                    </div>";
            }
            ?>
        </div>
    </div>
</body>
</html>
