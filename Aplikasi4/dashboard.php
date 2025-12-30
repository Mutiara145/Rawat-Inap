<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

require '../Aplikasi3/db_config.php';

//otorisasi ketika berhasil login
$pengenal = $_SESSION['pengenal'];
$stmt = $pdo->prepare("SELECT nama FROM users WHERE pengenal = ?");
$stmt->execute([$pengenal]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: login.php");
    exit;
}

$nama = $user['nama'] ?? 'Pengguna';

$role = '';
if (strpos($pengenal, 'S') === 0) {
    $role = 'Staff';
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Rawat Inap</title>
    <link rel="stylesheet" href="assets/styleAplikasi4.css">
</head>

<body>
    <div class="container">
        <h1>Dashboard Sistem Rawat Inap</h1>
        <p>Selamat datang, <?php echo $nama; ?><?php if ($role)
               echo " - $role"; ?>!</p>

        <?php if ($role == 'Staff'): ?>
            <ul>
                <li><a href="../Aplikasi1/index.php">Manajemen Kamar</a></li>
                <li><a href="../Aplikasi2/index.php">Manajemen Pasien</a></li>
                <li><a href="../Aplikasi3/index.php">Pendaftaran Pasien</a></li>
            </ul>

            <p>Fitur: Manajemen Kamar, Manajemen Pasien, Pendaftaran Pasien.</p>
        <?php endif; ?>

        <a href="login.php?logout=1">Logout</a>
    </div>
</body>

</html>