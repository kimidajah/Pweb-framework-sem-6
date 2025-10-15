<?php
include "spreadsheetreader.php";
include "SpreadsheetReader_XLSX.php";
include "koneksi.php";

$data = new SpreadsheetReader('tes.xlsx');
$data->ChangeSheet(0);
$i = 0;

foreach ($data as $kolom) {
    if ($i > 0) { // Skip baris pertama (header)
        $nama = isset($kolom[0]) ? $kolom[0] : '';
        $alamat = isset($kolom[1]) ? $kolom[1] : '';
        $telepon = isset($kolom[2]) ? $kolom[2] : '';
        
        $koneksi->query("INSERT INTO pegawai VALUES('', '$nama', '$alamat', '$telepon')");
    }
    $i++;
}
echo "Import selesai.";
?>
