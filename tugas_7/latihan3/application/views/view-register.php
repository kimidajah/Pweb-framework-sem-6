<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css"> 
</head>
<body>
    <br>
    <div class="w3-container">
        <div class="w3-row">
            <div class="w3-col" style="width:30%"><p></p></div>
            <div class="w3-col" style="width:40%">
                <div class="w3-card-4">
                    <div class="w3-container w3-green">
                        <h2>Form Registrasi</h2>
                    </div>
<form class="w3-container" method="POST" action="<?php echo site_url('login/register_action');?>">
    <p>      
        <label class="w3-text-green"><b>Nama</b></label>
        <input class="w3-input w3-border w3-sand" name="name" type="text" required>
    </p>
    <p>      
        <label class="w3-text-green"><b>Email</b></label>
        <input class="w3-input w3-border w3-sand" name="email" type="email" required>
    </p>
    <p>
        <label class="w3-text-green"><b>Role / Akses</b></label>
        <select class="w3-select w3-border w3-sand" name="role" required>
            <option value="" disabled selected>Pilih Akses</option>
            <option value="1">Administrator</option>
            <option value="2">Dosen</option>
            <option value="3">Mahasiswa</option>
        </select>
    </p>
    <p>      
        <label class="w3-text-green"><b>Password</b></label>
        <input class="w3-input w3-border w3-sand" name="pass" type="password" required>
    </p>
    <p>      
        <label class="w3-text-green"><b>Konfirmasi Password</b></label>
        <input class="w3-input w3-border w3-sand" name="confirm" type="password" required>
    </p>
    <p>
        <button class="w3-btn w3-green">Daftar</button>
        <a class="w3-btn w3-gray" href="<?php echo site_url('login');?>">Kembali</a>
    </p>
</form>

                </div>
                <div class="w3-panel w3-green w3-display-container">
                    <?php echo $this->session->flashdata('msg');?>
                </div>                  
            </div>
            <div class="w3-col" style="width:30%"><p></p></div>
        </div>
    </div>
</body>
</html>
