<!DOCTYPE html>
<html>
<head>
    <title>Kirim Email dengan PHPMailer</title>
</head>
<body>
    <h2>Form Kirim Email via Gmail SMTP</h2>
    <form method="post" action="kirim.php">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email Tujuan:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Subjek:</label><br>
        <input type="text" name="subjek" required><br><br>

        <label>Pesan:</label><br>
        <textarea name="pesan" rows="6" cols="40" required></textarea><br><br>

        <button type="submit" name="kirim">Kirim</button>
    </form>
</body>
</html>
