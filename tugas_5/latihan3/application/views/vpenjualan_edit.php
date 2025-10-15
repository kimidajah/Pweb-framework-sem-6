<form method='post' action="<?= base_url('penjualan/simpan_edit') ?>">
    <center>
        <br>
        DATA PENJUALAN<br><br>
        <table>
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
                <td id='total'><?= $mpenjualan['totalharga'] ?></td>
            </tr>
        </table>

        <input type="hidden" name="totalitem" id="totalitem" value="<?= $mpenjualan['totalitem'] ?>">
        <input type="hidden" name="totalharga" id="totalharga" value="<?= $mpenjualan['totalharga'] ?>">

        <br>
        <table align='center' border=1>
            <thead>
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
                        <input type="number" name="jumlah[]" value="<?= $jual['jumlah'] ?>" min="1"
                            onchange="hitungUlang()">
                    </td>
                    <td class="subtotal"><?= $jual['subtotal'] ?></td>
                </tr>
                <?php $no++; $total += $jual['subtotal']; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
        <br>
        <input type='submit' name='simpan' value='SIMPAN'>
        <input type='submit' name='batal' value='BATAL'>
</form>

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