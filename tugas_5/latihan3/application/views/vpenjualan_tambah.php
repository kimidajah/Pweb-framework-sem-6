<center>
    <br>
    <h3>INPUT DATA PENJUALAN BARU</h3>
    <br>
    <form method="post" action="<?= base_url('penjualan/simpan_tambah') ?>">
        <table>
            <tr>
                <td>No Nota</td>
                <td>:</td>
                <td><input name="nonota" type="text" required></td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td>:</td>
                <td><input name="pelanggan" type="text" required></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td><input name="tanggal" type="date" required></td>
            </tr>
            <tr>
                <td>Total Item</td>
                <td>:</td>
                <td><input id="totitem" name="totalitem" type="number" value="0" readonly></td>
            </tr>
            <tr>
                <td>Total Harga</td>
                <td>:</td>
                <td><input id="totharga" name="totalharga" type="number" value="0" readonly></td>
            </tr>
        </table>

        <br>
        <table>
            <tr>
                <td>Kode dan Nama Barang</td>
                <td>Harga Satuan</td>
                <td>Jumlah</td>
            </tr>
            <tr>
                <td>
                    <select onchange="updateHarga()" id="brg">
                        <option value="0|0|0">Pilih Barang</option>
                        <?php foreach ($barang as $dbrg) : ?>
                        <option value="<?= $dbrg['kdbrg'] ?>|<?= $dbrg['nmbrg'] ?>|<?= $dbrg['hargasat'] ?>">
                            <?= $dbrg['kdbrg'] ?> - <?= $dbrg['nmbrg'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td><input id="harga" type="number" readonly /></td>
                <td><input id="jumlah" type="number" /></td>
                <td><button type="button" onclick="tambahBarang()">Tambah</button></td>
            </tr>
        </table>

        <table id="myTable" border="1" align="center">
            <thead>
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
        <input type="submit" name="simpan" value="SIMPAN">
        <input type="reset" value="BATAL">
    </form>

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