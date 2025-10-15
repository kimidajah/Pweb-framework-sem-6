<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h3 class="mb-4">Detail Pelanggan</h3>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?= $pelanggan['nama'] ?></h5>
                <p class="card-text"><strong>Alamat:</strong> <?= $pelanggan['alamat'] ?></p>
                <p class="card-text"><strong>Telepon:</strong> <?= $pelanggan['telepon'] ?></p>
                <p class="card-text"><strong>Telp:</strong> <?= $pelanggan['telp'] ?></p>
            </div>
        </div>
        <a href="<?= site_url('pelanggan') ?>" class="btn btn-secondary mt-3">Kembali</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
