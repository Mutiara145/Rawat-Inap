<?php
session_start();
require '../Aplikasi3/db_config.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no = trim($_POST['no']);
    $nama = trim($_POST['nama']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if (empty($no) || empty($nama) || empty($password) || empty($confirmPassword)) {
        $message = "Semua field wajib diisi!";
    } elseif ($password !== $confirmPassword) {
        $message = "Password dan konfirmasi password tidak cocok!";
    } elseif (strlen($password) < 5) {
        $message = "Password minimal 5 karakter!";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE pengenal = ?");
        $stmt->execute([$no]);
        if ($stmt->fetch()) {
            $message = "No. pegawai sudah digunakan!";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (pengenal, nama, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$no, $nama, $hashedPassword])) {
                $message = "Registrasi berhasil! Silakan login.";
                header("refresh:2;url=login.php");
            } else {
                $message = "Terjadi kesalahan saat registrasi.";
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Registrasi Sistem Rawat Inap</title>
        <link rel="stylesheet" href="assets/styleAplikasi4.css">
</head>

<body>
    <div class="container">
        <h1>Registrasi Akun</h1>
        <?php if ($message)
            echo "<p class='message'>$message</p>"; ?>
        <form method="POST">
            <label>No.Pengenal:</label>
            <input type="text" name="no" placeholder="Staff => S00?" required>
            <label>Nama Lengkap:</label>
            <input type="text" name="nama" placeholder="Masukkan nama lengkap anda" required>
            <label>Password:</label>
            <input type="password" name="password" placeholder="Angka, huruf, ataupun kombinasi keduanya" required>
            <label>Konfirmasi Password:</label>
            <input type="password" name="confirm_password" placeholder="Masukkan kembali password anda " required>
            <button type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</body>

</html>