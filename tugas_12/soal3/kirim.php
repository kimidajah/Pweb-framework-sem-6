<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // autoload dari Composer

if (isset($_POST['kirim'])) {
    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $subjek = $_POST['subjek'];
    $pesan  = $_POST['pesan'];

    $mail = new PHPMailer(true);

    try {
        // Konfigurasi SMTP Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'alucard142368@gmail.com';         // GANTI
        $mail->Password   = 'gbac zgxi ewfm heqq';   // GANTI (lihat penjelasan bawah)
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Pengirim & Penerima
        $mail->setFrom('akunmu@gmail.com', 'Web Anda');
        $mail->addAddress($email, $nama); 

        // Konten
        $mail->isHTML(true);
        $mail->Subject = $subjek;
        $mail->Body    = nl2br($pesan);
        $mail->AltBody = $pesan;

        $mail->send();
        echo "Email berhasil dikirim ke $email";
    } catch (Exception $e) {
        echo "Gagal kirim email. Error: {$mail->ErrorInfo}";
    }
}
?>
