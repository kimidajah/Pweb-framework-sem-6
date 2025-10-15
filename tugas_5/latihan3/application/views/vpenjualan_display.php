<center>
<br>
DATA PENJUALAN<br><br>
<table>
	<tr><td>No Nota</td><td>:</td><td><?=$mpenjualan['nonota']?></td></tr>
	<tr><td>Pelanggan</td><td>:</td><td><?=$mpenjualan['pelanggan']?></td></tr>
	<tr><td>Tanggal</td><td>:</td><td><?=$mpenjualan['tanggal']?></td></tr>
	<tr><td>Total Item</td><td>:</td><td><?=$mpenjualan['totalitem']?></td></tr>
	<tr><td>Total Harga</td><td>:</td><td id='total'><?=$mpenjualan['totalharga']?></td></tr>
</table>
<br>
<table align='center' border=1>
 <thead>
    DAFTAR BARANG
   <tr><th>No</th>
       <th>Kode Barang</th>
       <th>Nama Barang</th>
       <th>Harga Satuan</th>
       <th>Jumlah</th>
       <th>Sub Total</th>
   </tr>
 </thead>
 <tbody>
   <?php $no = 1;?>
   <?php $total = 0;?>
   <?php foreach ($dpenjualan as $jual) : ?>
     <tr>
     <td><?=$no?></td>
     <td><?=$jual['kdbrg']?></td>
     <td><?=$jual['nmbrg']?></td>
     <td><?=$jual['hargasat']?></td>
     <td><?=$jual['jumlah']?></td>
     <td><?=$jual['subtotal']?></td>
     </tr>
     <?php $no++;?>
     <?php $total=$total+$jual['subtotal'];?>
   <?php endforeach; ?>
   <?php print("<script>total.innerHTML = ".$total.";</script>"); ?>
 </tbody>
</table>
<a href="<?= base_url('penjualan')?>">Kembali</a>
