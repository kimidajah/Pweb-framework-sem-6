<?php include 'db.php'; ?>
<h2>Daftar Buku</h2>
<a href="tambah.php">+ Tambah Data</a>
<table border="1" cellpadding="5" cellspacing="0">
  <tr>
    <th>No</th>
    <th>Judul</th>
    <th>Pengarang</th>
    <th>Tanggal Rilis</th>
    <th>Jumlah Halaman</th>
    <th>Aksi</th>
  </tr>
  <?php
  $no = 1;
  $result = $koneksi->query("SELECT * FROM buku");
  while($row = $result->fetch_assoc()) {
    echo "<tr>
      <td>{$no}</td>
      <td>{$row['judul']}</td>
      <td>{$row['pengarang']}</td>
      <td>{$row['tanggal_rilis']}</td>
      <td>{$row['jumlah_halaman']}</td>
      <td>
        <a href='detail.php?id={$row['id']}'>Detail</a> |
        <a href='ubah.php?id={$row['id']}'>Ubah</a> |
        <a href='hapus.php?id={$row['id']}' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a>
      </td>
    </tr>";
    $no++;
  }
  ?>
</table>
