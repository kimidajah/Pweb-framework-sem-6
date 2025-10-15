<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Manajemen Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Menambahkan latar belakang yang konsisten untuk seluruh halaman */
        body {
            background-color: #f8f9fa; /* Gunakan warna latar belakang sesuai kebutuhan */
            margin-bottom: 0;
        }
        .container {
            background-color: #ffffff; /* Latar belakang putih untuk konten */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        footer {
            background-color: #343a40; /* Latar belakang footer */
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Manajemen Penjualan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('barang') ?>">Barang</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('pelanggan') ?>">Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('penjualan') ?>">Penjualan</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="<?= site_url('laporan') ?>">Laporan</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">
        <h2>Laporan Manajemen Penjualan</h2>
        <div class="row">
            <div class="col-12">
                <div class="list-group">
                    <a href="<?= site_url('laporan/about') ?>" class="list-group-item list-group-item-action">
                        About Us
                    </a>
                    <a href="<?= site_url('laporan/contact') ?>" class="list-group-item list-group-item-action">
                        Contact Us
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        Copyright &amp; Other Information
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        &copy; <?= date('Y') ?> Manajemen Penjualan - All Rights Reserved
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
