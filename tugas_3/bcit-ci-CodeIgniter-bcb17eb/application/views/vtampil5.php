<?php
function konversi($huruf){
  switch($huruf){
    case 'A': return 4;
    case 'B': return 3;
    case 'C': return 2;
    case 'D': return 1;
    default: return 0;
  }
}

foreach($daftar as $mhs){
  echo "<b>Daftar Nilai</b><br>";
  echo "NIM : {$mhs['nim']}<br>";
  echo "Nama : {$mhs['nama']}<br>";
  echo "Nilai<br>";
  echo "<table border=1>";
  echo "<tr><th>No</th><th>Nama MK</th><th>SKS</th><th>Nilai</th></tr>";
  
  $total_nilai = 0;
  $total_sks = 0;

  // Algoritma
  $konv = konversi($mhs["nilai_algo"]);
  $sks = $mhs["sks_algo"];
  $total_nilai += $konv * $sks;
  $total_sks += $sks;
  echo "<tr><td>1</td><td>Algoritma</td><td>{$sks}</td><td>{$mhs['nilai_algo']}</td></tr>";

  // Pem Web
  $konv = konversi($mhs["nilai_pweb"]);
  $sks = $mhs["sks_pweb"];
  $total_nilai += $konv * $sks;
  $total_sks += $sks;
  echo "<tr><td>2</td><td>Pem Web</td><td>{$sks}</td><td>{$mhs['nilai_pweb']}</td></tr>";

  // Peng Citra
  $konv = konversi($mhs["nilai_pcd"]);
  $sks = $mhs["sks_pcd"];
  $total_nilai += $konv * $sks;
  $total_sks += $sks;
  echo "<tr><td>3</td><td>Peng Citra</td><td>{$sks}</td><td>{$mhs['nilai_pcd']}</td></tr>";

  $ip = number_format($total_nilai / $total_sks, 2);

  echo "</table>";
  echo "-----------------------------------<br>";
  echo "IP: {$ip}<br><br>";
}
?>
