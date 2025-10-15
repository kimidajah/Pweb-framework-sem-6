<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff0f5; /* lavenderblush */
        }
        .navbar {
            background-color: #e83e8c !important; /* pinkish */
        }
        .btn-pink {
            background-color: #e83e8c;
            color: white;
        }
        .btn-pink:hover {
            background-color: #d63384;
        }
        textarea, input[type="text"] {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>


    <div class="container">
        <h2 class="mb-4"><?= isset($pelanggan) ? 'Edit' : 'Tambah' ?> Pelanggan</h2>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= isset($pelanggan) ? $pelanggan['nama'] : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Telp</label>
                <input type="text" name="telp" class="form-control" value="<?= isset($pelanggan) ? $pelanggan['telp'] : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control"><?= isset($pelanggan) ? $pelanggan['alamat'] : '' ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Moto Hidup (Opsional)</label>
                <input type="text" name="telepon" class="form-control" value="<?= isset($pelanggan) ? $pelanggan['telepon'] : '' ?>">
            </div>
            <button type="submit" class="btn btn-pink">Simpan</button>
            <a href="<?= base_url('pelanggan') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
