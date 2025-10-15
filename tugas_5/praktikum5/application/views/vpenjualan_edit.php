<!-- Link Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Aplikasi Toko</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('barang') ?>">Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('pelanggan') ?>">Pelanggan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('penjualan') ?>">Penjualan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('laporan') ?>">Laporan</a></li>
      </ul>
    </div>
  </div>
</nav>
<br>

<!-- Konten -->
<div class="container">
  <h3 class="text-center">EDIT DATA PENJUALAN</h3>

  <form method="post" action="<?= base_url('penjualan/simpan_edit') ?>">
    <!-- Data Penjualan -->
    <table class="table">
      <tr>
        <td>No Nota</td>
        <td>:</td>
        <td>
          <?= $mpenjualan['nonota'] ?>
          <input type="hidden" name="nonota" value="<?= $mpenjualan['nonota'] ?>">
        </td>
      </tr>
      <tr>
        <td>Pelanggan</td>
        <td>:</td>
        <td><?= $mpenjualan['pelanggan'] ?></td>
      </tr>
      <tr>
        <td>Tanggal</td>
        <td>:</td>
        <td><?= $mpenjualan['tanggal'] ?></td>
      </tr>
      <tr>
        <td>Total Item</td>
        <td>:</td>
        <td id="itemCount"><?= $mpenjualan['totalitem'] ?></td>
      </tr>
      <tr>
        <td>Total Harga</td>
        <td>:</td>
        <td id="total"><?= $mpenjualan['totalharga'] ?></td>
      </tr>
    </table>

    <input type="hidden" name="totalitem" id="totalitem" value="<?= $mpenjualan['totalitem'] ?>">
    <input type="hidden" name="totalharga" id="totalharga" value="<?= $mpenjualan['totalharga'] ?>">

    <!-- Daftar Barang -->
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Kode Barang</th>
          <th>Nama Barang</th>
          <th>Harga Satuan</th>
          <th>Jumlah</th>
          <th>Sub Total</th>
        </tr>
      </thead>
      <tbody id="barangTable">
        <?php $no = 1; $total = 0; ?>
        <?php foreach ($dpenjualan as $jual): ?>
          <tr>
            <td><?= $no ?></td>
            <td>
              <input type="hidden" name="kdbrg[]" value="<?= $jual['kdbrg'] ?>">
              <?= $jual['kdbrg'] ?>
            </td>
            <td><?= $jual['nmbrg'] ?></td>
            <td>
              <input type="hidden" name="harga[]" value="<?= $jual['hargasat'] ?>">
              <?= $jual['hargasat'] ?>
            </td>
            <td>
              <input type="number" name="jumlah[]" value="<?= $jual['jumlah'] ?>" min="1" class="form-control" onchange="hitungUlang()">
            </td>
            <td class="subtotal"><?= $jual['subtotal'] ?></td>
          </tr>
          <?php $no++; $total += $jual['subtotal']; ?>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- Buttons -->
    <div class="text-center">
      <input type="submit" name="simpan" value="SIMPAN" class="btn btn-primary">
      <input type="submit" name="batal" value="BATAL" class="btn btn-secondary">
    </div>
  </form>
</div>

<!-- Bootstrap JS (Opsional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function hitungUlang() {
    const rows = document.querySelectorAll("#barangTable tr");
    let totalItem = 0;
    let totalHarga = 0;

    rows.forEach((row, i) => {
        const jumlahInput = row.querySelector("input[name='jumlah[]']");
        const hargaInput = row.querySelector("input[name='harga[]']");
        const subtotalCell = row.querySelector(".subtotal");

        const jumlah = parseInt(jumlahInput.value) || 0;
        const harga = parseInt(hargaInput.value) || 0;
        const subtotal = jumlah * harga;

        subtotalCell.textContent = subtotal;

        totalItem += jumlah;
        totalHarga += subtotal;
    });

    document.getElementById("totalitem").value = totalItem;
    document.getElementById("totalharga").value = totalHarga;
    document.getElementById("itemCount").innerText = totalItem;
    document.getElementById("total").innerText = totalHarga;
}
</script>
