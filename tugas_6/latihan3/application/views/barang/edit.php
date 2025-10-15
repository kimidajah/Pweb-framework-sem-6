<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h3>Edit Barang</h3>
        <form action="<?= site_url('barang/simpan_edit') ?>" method="post">
            <div class="mb-3">
                <label for="kdbrg" class="form-label">Kode Barang</label>
                <input type="text" name="kdbrg" class="form-control" value="<?= $barang['kdbrg'] ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="nmbrg" class="form-label">Nama Barang</label>
                <input type="text" name="nmbrg" class="form-control" value="<?= $barang['nmbrg'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="hargasat" class="form-label">Harga Satuan</label>
                <input type="text" name="hargasat" class="form-control" value="<?= $barang['hargasat'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" value="<?= $barang['jumlah'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" value="<?= $barang['stok'] ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?= site_url('barang') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
