<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3 class="mb-4">Detail Barang</h3>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title"><?= $barang['nmbrg']; ?></h5>
            <p class="card-text"><strong>Kode Barang:</strong> <?= $barang['kdbrg']; ?></p>
            <p class="card-text"><strong>Harga Satuan:</strong> Rp<?= number_format($barang['hargasat'], 0, ',', '.'); ?></p>

            <a href="<?= base_url('barang'); ?>" class="btn btn-secondary">Kembali</a>
            
        </div>
    </div>
</div>
</body>
</html>
