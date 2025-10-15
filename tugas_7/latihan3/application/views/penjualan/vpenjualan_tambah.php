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
  <h3 class="text-center">INPUT DATA PENJUALAN BARU</h3>

  <form method="post" action="<?= base_url('penjualan/simpan_tambah') ?>">
    <table class="table">
      <tr>
        <td>No Nota</td>
        <td>:</td>
        <td><input name="nonota" type="text" class="form-control" required></td>
      </tr>
      <tr>
  <td>Pelanggan</td>
  <td>:</td>
  <td>
    <select name="pelanggan" class="form-select" required>
      <option value="">-- Pilih Pelanggan --</option>
      <?php foreach ($pelanggan as $plg) : ?>
        <option value="<?= $plg['nopel'] ?>"><?= $plg['nopel'] ?> - <?= $plg['nama'] ?></option>
      <?php endforeach; ?>
    </select>
  </td>
</tr>

      <tr>
        <td>Tanggal</td>
        <td>:</td>
        <td><input name="tanggal" type="date" class="form-control" required></td>
      </tr>
      <tr>
        <td>Total Item</td>
        <td>:</td>
        <td><input id="totitem" name="totalitem" type="number" class="form-control" value="0" readonly></td>
      </tr>
      <tr>
        <td>Total Harga</td>
        <td>:</td>
        <td><input id="totharga" name="totalharga" type="number" class="form-control" value="0" readonly></td>
      </tr>
    </table>

    <br>
    <table class="table">
      <tr>
        <td>Kode dan Nama Barang</td>
        <td>Harga Satuan</td>
        <td>Jumlah</td>
      </tr>
      <tr>
        <td>
          <select onchange="updateHarga()" id="brg" class="form-select">
            <option value="0|0|0">Pilih Barang</option>
            <?php foreach ($barang as $dbrg) : ?>
            <option value="<?= $dbrg['kdbrg'] ?>|<?= $dbrg['nmbrg'] ?>|<?= $dbrg['hargasat'] ?>">
              <?= $dbrg['kdbrg'] ?> - <?= $dbrg['nmbrg'] ?>
            </option>
            <?php endforeach; ?>
          </select>
        </td>
        <td><input id="harga" type="number" class="form-control" readonly /></td>
        <td><input id="jumlah" type="number" class="form-control" /></td>
        <td><button type="button" class="btn btn-primary" onclick="tambahBarang()">Tambah</button></td>
      </tr>
    </table>

    <table id="myTable" class="table table-bordered table-striped" align="center">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Kode Barang</th>
          <th>Nama Barang</th>
          <th>Harga</th>
          <th>Jumlah</th>
          <th>Sub Total</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>

    <br>
    <div class="text-center">
      <input type="submit" name="simpan" value="SIMPAN" class="btn btn-success">
      <input type="reset" value="BATAL" class="btn btn-secondary">
    </div>
  </form>
</div>

<!-- Bootstrap JS (Opsional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
let i = 1;

function updateHarga() {
    const val = document.getElementById("brg").value.split("|");
    document.getElementById("harga").value = val[2];
}

function tambahBarang() {
    const table = document.getElementById("myTable").getElementsByTagName('tbody')[0];
    const val = document.getElementById("brg").value.split("|");
    const harga = parseInt(document.getElementById("harga").value);
    const jumlah = parseInt(document.getElementById("jumlah").value);
    const subtotal = harga * jumlah;

    if (val[0] == "0" || isNaN(jumlah) || jumlah <= 0) {
        alert("Pilih barang dan masukkan jumlah yang valid!");
        return;
    }

    const row = table.insertRow();
    row.innerHTML = `<td>${i}</td>
                     <td>${val[0]}<input type="hidden" name="kdbrg[]" value="${val[0]}"></td>
                     <td>${val[1]}</td>
                     <td>${harga}</td>
                     <td>${jumlah}<input type="hidden" name="jumlah[]" value="${jumlah}"></td>
                     <td>${subtotal}</td>`;

    document.getElementById("totitem").value = parseInt(document.getElementById("totitem").value) + jumlah;
    document.getElementById("totharga").value = parseInt(document.getElementById("totharga").value) + subtotal;
    i++;
}
</script>
