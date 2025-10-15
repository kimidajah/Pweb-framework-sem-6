<!-- Link Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">

 <!-- style -->
  <style>
        /* Custom styles to enhance the navbar */
        .navbar-brand {
            font-weight: 600;
            padding: 0.5rem 0;
        }
        
        .nav-item {
            margin: 0 0.25rem;
        }
        
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }
        
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .nav-link.active {
            background-color: #0d6efd;
            color: white !important;
        }
        
        .navbar-dark {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            background: linear-gradient(to right, #212529, #343a40) !important;
        }
        
        @media (max-width: 991.98px) {
            .nav-item {
                margin: 0.25rem 0;
            }
        }
    </style>

<!-- popup -->
<?php if ($this->session->flashdata('welcome')): ?>
<script>
    alert("<?php echo $this->session->flashdata('welcome'); ?>");
</script>
<?php endif; ?>
 

<!-- Navbar -->
 <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-shop me-2" viewBox="0 0 16 16">
                    <path d="M2.97 1.35A1 1 0 0 1 3.73 1h8.54a1 1 0 0 1 .76.35l2.609 3.044A1.5 1.5 0 0 1 16 5.37v.255a2.375 2.375 0 0 1-4.25 1.458A2.371 2.371 0 0 1 9.875 8 2.37 2.37 0 0 1 8 7.083 2.37 2.37 0 0 1 6.125 8a2.37 2.37 0 0 1-1.875-.917A2.375 2.375 0 0 1 0 5.625V5.37a1.5 1.5 0 0 1 .361-.976l2.61-3.045zm1.78 4.275a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 1 0 2.75 0V5.37a.5.5 0 0 0-.12-.325L12.27 2H3.73L1.12 5.045A.5.5 0 0 0 1 5.37v.255a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0zM1.5 8.5A.5.5 0 0 1 2 9v6h1v-5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v5h6V9a.5.5 0 0 1 1 0v6h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1V9a.5.5 0 0 1 .5-.5zM4 15h3v-5H4v5zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-3zm3 0h-2v3h2v-3z"/>
                </svg>
                Manajemen Penjualan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('barang') ?>">
                            <i class="bi bi-box me-1"></i>Barang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('pelanggan') ?>">
                            <i class="bi bi-people me-1"></i>Pelanggan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= base_url('penjualan') ?>">
                            <i class="bi bi-cart me-1"></i>Penjualan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('laporan') ?>">
                            <i class="bi bi-file-earmark-text me-1"></i>Laporan
                        </a>
                    </li>
                </ul>
                <div class="d-flex">
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i><?php echo strtolower($this->session->userdata('name') . ' - ' . $this->session->userdata('access')); ?>


                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="<?php echo site_url('login/change_password'); ?>">
                                <i class="bi bi-key me-2"></i>Ganti Password
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo site_url('login/logout'); ?>">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>
<br>

<!-- Konten -->
<div class="container">
  <h3 class="text-center">DAFTAR PENJUALAN</h3>
  <table class="table table-bordered table-striped">
    <thead class="table-dark text-center">
      <tr>
        <th>No</th>
        <th>No Nota</th>
        <th>ID Pelanggan</th>
        <th>Tanggal</th>
        <th>Total Item</th>
        <th>Total Harga</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1;?>
      <?php foreach ($daftar as $jual) : ?>
        <tr>
          <td class="text-center"><?=$no?></td>
          <td><?=$jual['nonota']?></td>
          <td><?=$jual['pelanggan']?></td>
          <td><?=$jual['tanggal']?></td>
          <td class="text-center"><?=$jual['totalitem']?></td>
          <td>Rp<?=number_format($jual['totalharga'], 0, ',', '.')?></td>
          <td class="text-center">
            <a class="btn btn-sm btn-info" href="<?= base_url('penjualan/display/'.$jual['nonota'])?>">Detail</a>
            <a class="btn btn-sm btn-warning" href="<?= base_url('penjualan/edit/'.$jual['nonota'])?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="<?= base_url('penjualan/hapus/' . $jual['nonota']); ?>" 
               onclick="return confirm('Yakin hapus data ini?')">Delete</a>
          </td>
        </tr>
        <?php $no++;?>
      <?php endforeach; ?>
    </tbody>
  </table>

  <a href="<?= base_url('penjualan/tambah')?>" class="btn btn-primary">Tambah Penjualan</a>

  <!-- Bootstrap 5.3.0 JS Bundle with Popper -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
</div>
