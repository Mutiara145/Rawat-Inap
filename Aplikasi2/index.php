<?php

session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: ../Aplikasi4/login.php");
    exit;
}

require 'cANDo.php';
require '../Aplikasi3/db_config.php';

//Namespace
use UASPemWeb2\Person;
use UASPemWeb2\Patient;

$searchTerm = $_GET['search_name'] ?? '';
$patient = null;
$message = '';

if (!empty($searchTerm)) {
    $stmt = $pdo->prepare("SELECT name, diagnosa, perkembangan, alergi, masuk, keluar FROM patients WHERE name LIKE :search LIMIT 1");
    $stmt->execute([':search' => '%' . $searchTerm . '%']);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $patient = new Patient(
            $row['name'],
            $row['diagnosa'],
            $row['perkembangan'],
            $row['alergi'] ?? 'Tidak ada',
            $row['masuk'],
            $row['keluar']
        );
        $message = "Data pasien <b style='color: magenta'>" . htmlspecialchars($searchTerm) . "</b> ditemukan";
    } else {
        $patient = new Patient('Tidak ada', 'Tidak ada', 'Belum ada', 'Tidak ada', 'Tidak ada', null);
        $message = "Pasien dengan nama <b style='color: blue'>" . htmlspecialchars($searchTerm) . " </b>tidak ditemukan di database.";
    }

} else {
    $stmt = $pdo->query("SELECT name, diagnosa, perkembangan, alergi, masuk, keluar FROM patients LIMIT 1");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $patient = new Patient(
            $row['name'],
            $row['diagnosa'],
            $row['perkembangan'],
            $row['alergi'] ?? 'Tidak ada',
            $row['masuk'],
            $row['keluar']
        );
        $message = "Menampilkan data pasien <b>pertama</b> di database. Silakan gunakan fitur pencarian.";
    } else {
        $patient = new Patient('Tidak ada', 'Tidak ada', 'Belum ada', 'Tidak ada', 'Tidak ada', null);
        $message = "Database pasien <b style='color: red'>kosong</b>.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Manajemen Pasien</title>
    <link rel="stylesheet" href="assets/styleAplikasi2.css">
</head>

<body>
    <div class="container">
        <h1>Pencarian dan Data Pasien</h1>

        <form method="GET" class="search-form">
            <input type="text" name="search_name" placeholder="Cari Nama Pasien..."
                value="<?php echo htmlspecialchars($searchTerm); ?>" required>
            <button type="submit">Cari Pasien</button>
        </form>

        <div class="message">
            <?php echo $message; ?>
        </div>

        <hr>

        <h2>Detail Pasien</h2>
        <p><strong>Nama Pasien:</strong> <?php echo htmlspecialchars($patient->getName()); ?></p>
        <p><strong>Penyakit Pasien:</strong> <?php echo htmlspecialchars($patient->getDiagnosis()); ?></p>
        <p><strong>Tanggal Masuk:</strong> <?php echo htmlspecialchars($patient->getAdmissionDate()); ?></p>
        <p><strong>Lama Hari Dirawat:</strong> <?php echo htmlspecialchars($patient->getDaysAdmitted()); ?></p>
        <p><strong>Tanggal Keluar:</strong>
            <?php echo htmlspecialchars($patient->getDischargeDate() ?? 'Tidak ada'); ?></p>
        <p><strong>Nama Kamar:</strong> <?php echo htmlspecialchars($patient->getRoomName()); ?></p>
        <p><strong>Perkembangan:</strong> <?php echo htmlspecialchars($patient->getProgress()); ?></p>
        <p><strong>Alergi:</strong> <?php echo htmlspecialchars($patient->getAllergy()); ?></p>

        <a href="../Aplikasi4/dashboard.php">Kembali ke Dashboard</a><br>
    </div>
</body>

</html>