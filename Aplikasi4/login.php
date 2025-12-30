<?php
session_start();
require '../Aplikasi3/db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no = $_POST['no'];
    $password = $_POST['password'];

    // Otentikasi
    $stmt = $pdo->prepare("SELECT * FROM users WHERE pengenal = ?");
    $stmt->execute([$no]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['logged_in'] = true;
        $_SESSION['pengenal'] = $no;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "No.pengenal atau password salah!";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Sistem Rawat Inap</title>
    <link rel="stylesheet" href="assets/styleAplikasi4.css">
</head>

<body>
    <div class="container">
        <h1>Login Sistem Rawat Inap</h1>
        <?php if (isset($error))
            echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <label>No.Pengenal:</label>
            <input type="text" name="no" placeholder="Staff => S00?" required>
            <label>Password:</label>
            <input type="password" name="password" placeholder="Masukkan password yang benar" required>
            <button type="submit">Login</button>
        </form>
        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</body>

</html>