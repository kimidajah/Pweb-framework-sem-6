<?php
// Data array
$data = [
    ["no" => 1, "nama" => "Hilman", "nim" => "1012001", "hobi" => "Bersepeda", "makanan" => "Nasi Goreng"],
    ["no" => 2, "nama" => "Siti", "nim" => "1012002", "hobi" => "Membaca", "makanan" => "Sate Ayam"],
    ["no" => 3, "nama" => "Andi", "nim" => "1012003", "hobi" => "Memasak", "makanan" => "Bakso"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tabel Hobi dan Makanan</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Tabel Hobi dan Makanan Kesukaan</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Hobi</th>
                <th>Makanan Kesukaan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
            <tr>
                <td><?= $row["no"]; ?></td>
                <td><?= $row["nama"]; ?></td>
                <td><?= $row["nim"]; ?></td>
                <td><?= $row["hobi"]; ?></td>
                <td><?= $row["makanan"]; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
