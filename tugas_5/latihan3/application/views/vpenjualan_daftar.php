<center>
<table align='center' border=1>
 <thead>
    DAFTAR PENJUALAN
   <tr><th>No</th>
       <th>No Nota</th>
       <th>Pelanggan</th>
       <th>Tanggal</th>
       <th>Total Item</th>
       <th>Total Harga</th>
       <th>Aksi</th>
   </tr>
 </thead>
 <tbody>
   <?php $no = 1;?>
   <?php foreach ($daftar as $jual) : ?>
     <tr>
     <td><?=$no?></td>
     <td><?=$jual['nonota']?></td>
     <td><?=$jual['pelanggan']?></td>
     <td><?=$jual['tanggal']?></td>
     <td><?=$jual['totalitem']?></td>
     <td><?=$jual['totalharga']?></td>
     <td>
       <a href="<?= base_url('penjualan/display/'.$jual['nonota'])?>">Detail </a>
       <a href="<?= base_url('penjualan/edit/'.$jual['nonota'])?>">Edit </a>
       <a href="<?= base_url('penjualan/hapus/' . $jual['nonota']); ?>" 
          onclick="return confirm('Yakin hapus data ini?')">Delete</a>
     </td>
     </tr>
     <?php $no++;?>
   <?php endforeach; ?>
 </tbody>
</table>
<br>
<a href="<?= base_url('penjualan/tambah')?>">Tambah</a>
