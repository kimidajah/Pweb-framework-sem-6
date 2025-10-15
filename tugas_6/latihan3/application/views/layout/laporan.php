<!DOCTYPE html>
<html>
<head>
    <title><?= isset($title) ? $title : 'Laporan' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <?php if (isset($content)) $this->load->view($content); ?>
    </div>

    <div class="container">
        <?php $this->load->view('layout/footer'); ?>
    </div>
</body>
</html>
