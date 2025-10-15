<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h3 class="mb-4">Tambahhh Barang</h3>
        <form action="<?= site_url('barang/simpan_tambah') ?>" method="post">
            <div class="mb-3">
                <label for="nmbrg" class="form-label">Nama Barang</label>
                <input type="text" name="nmbrg" class="form-control" placeholder="Masukkan nama barang" required>
            </div>
            <div class="mb-3">
                <label for="hargasat" class="form-label">Harga Satuan</label>
                <input type="number" name="hargasat" class="form-control" step="0.01" placeholder="Masukkan harga satuan" required>
            </div>
            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" placeholder="Masukkan jumlah barang" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" placeholder="Masukkan stok barang" required>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= site_url('barang') ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
