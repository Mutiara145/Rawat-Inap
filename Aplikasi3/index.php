<?php
require 'db_config.php';
$message = '';

if (isset($_GET['msg'])) {
    $message = urldecode($_GET['msg']);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $scroll_anchor = "#patient-list";

    if (isset($_POST['create'])) {
        // Create Pasien Baru
        $name = ucwords(strtolower($_POST['name']));
        $diagnosa = ucwords(strtolower($_POST['diagnosa']));
        $masuk = $_POST['masuk'];
        $daysAdmitted = (int) $_POST['days'];

        $progress = 'kurang baik';
        $alergi = 'Tidak ada';

        $admissionDate = new DateTime($masuk);
        $dischargeDate = clone $admissionDate;
        $dischargeDate->add(new DateInterval('P' . $daysAdmitted . 'D'));
        $keluar = $dischargeDate->format('Y-m-d');

        $stmt_max = $pdo->query("SELECT MAX(id) AS max_id FROM patients");
        $maxIdResult = $stmt_max->fetch(PDO::FETCH_ASSOC);
        $nextId = ($maxIdResult['max_id'] !== null) ? $maxIdResult['max_id'] + 1 : 1;

        // insert
        $stmt = $pdo->prepare("INSERT INTO patients (id, name, diagnosa, masuk, keluar, days, perkembangan, alergi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nextId, $name, $diagnosa, $masuk, $keluar, $daysAdmitted, $progress, $alergi]);
        $message = "Pasien atas nama <b>{$name}</b> berhasil didaftarkan";

        header("Location: index.php?msg=" . urlencode($message) . $scroll_anchor);
        exit;

    } elseif (isset($_POST['update_combined'])) {
        $id = $_POST['id'];
        $new_progress = trim($_POST['perkembangan']);
        $new_alergi = trim($_POST['alergi']);
        $additionalDays = (int) $_POST['days'];
        $messages = [];
        $updates_made = false;

        $stmt_patient = $pdo->prepare("SELECT name, masuk, days FROM patients WHERE id = ?");
        $stmt_patient->execute([$id]);
        $patient = $stmt_patient->fetch(PDO::FETCH_ASSOC);

        $patient_name = $patient['name'];
        $currentDays = (int) $patient['days'];
        $currentMasuk = $patient['masuk'];

        // 1. Update Perkembangan
        if (!empty($new_progress)) {
            $stmt = $pdo->prepare("UPDATE patients SET perkembangan = ? WHERE id = ?");
            $stmt->execute([$new_progress, $id]);
            $messages[] = "- Perkembangan pasien: <b>{$new_progress}</b>.";
            $updates_made = true;
        }

        // 2. Update Alergi
        if (!empty($new_alergi)) {
            $stmt = $pdo->prepare("UPDATE patients SET alergi = ? WHERE id = ?");
            $stmt->execute([$new_alergi, $id]);
            $messages[] = "- Alergi pasien: <b>{$new_alergi}</b>.";
            $updates_made = true;
        }

        // 3. Update Hari Rawat
        if ($additionalDays > 0) {
            $updatedDays = $currentDays + $additionalDays;

            $admissionDate = new DateTime($currentMasuk);
            $dischargeDate = clone $admissionDate;
            $dischargeDate->add(new DateInterval('P' . $updatedDays . 'D'));
            $keluarBaru = $dischargeDate->format('Y-m-d');

            $stmt = $pdo->prepare("UPDATE patients SET days = ?, keluar = ? WHERE id = ?");
            $stmt->execute([$updatedDays, $keluarBaru, $id]);
            $messages[] = "- Masa rawat ditambah <b>{$additionalDays} hari</b>. Total hari: <b>{$updatedDays} hari</b>.";
            $updates_made = true;

        }

        //pesan bahwa keseluruhan data telah diupdate
        if ($updates_made) {
            $final_message = "Update Pasien <b>{$patient_name}</b> Berhasil:<br>" . implode('<br>', $messages);
            header("Location: index.php?msg=" . urlencode($final_message) . $scroll_anchor);
            exit;
        } else {
            $message = "Tidak ada perubahan yang dilakukan pada pasien <b>{$patient_name}</b>. Silakan isi minimal satu kolom update.";
            header("Location: index.php?msg=" . urlencode($message) . $scroll_anchor);
            exit;
        }

    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];

        $stmt_name = $pdo->prepare("SELECT name FROM patients WHERE id = ?");
        $stmt_name->execute([$id]);
        $patient_name = $stmt_name->fetchColumn();

        //delete
        $stmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Pasien atas nama {$patient_name} sudah pulang";

        $pdo->exec("ALTER TABLE patients MODIFY id INT NOT NULL");
        $pdo->exec("SET @new_id = 0;");
        $pdo->exec("UPDATE patients SET id = (@new_id := @new_id + 1) ORDER BY id");
        $stmt_max = $pdo->query("SELECT MAX(id) AS max_id FROM patients");
        $maxIdResult = $stmt_max->fetch(PDO::FETCH_ASSOC);
        $nextAutoIncrement = ($maxIdResult['max_id'] !== null) ? $maxIdResult['max_id'] + 1 : 1;

        $pdo->exec("ALTER TABLE patients AUTO_INCREMENT = $nextAutoIncrement");

        header("Location: index.php?msg=" . urlencode($message) . $scroll_anchor);
        exit;
    }
}

session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: ../Aplikasi4/login.php");
    exit;
}

//search
$search_query = '';
$sql = "SELECT id, name, diagnosa, masuk, days, keluar, perkembangan, COALESCE(alergi, 'Tidak ada') AS alergi FROM patients";
$params = [];
$where_clauses = [];

if (isset($_GET['search_query']) && !empty(trim($_GET['search_query']))) {
    $search_query = trim($_GET['search_query']);

    $where_clauses[] = "name LIKE ?";
    $params[] = "%" . $search_query . "%";

    $where_clauses[] = "diagnosa LIKE ?";
    $params[] = "%" . $search_query . "%";

    $sql .= " WHERE (" . implode(" OR ", $where_clauses) . ")";
}

$sql .= " ORDER BY id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Pasien</title>
    <link rel="stylesheet" href="assets/styleAplikasi3.css?v=2.6">
</head>

<!-- From Pendaftaran -->

<body>
    <div class="container1">
        <h2>Pendaftaran Pasien Rawat Inap</h2>
        <form method="POST">
            <input type="hidden" name="create" value="1">
            <label>Nama Pasien:</label>
            <input type="text" id="name" name="name" placeholder="Masukkan nama pasien" required>
            <label>Diagnosa:</label>
            <input type="text" name="diagnosa" placeholder="Asma, Demam Berdarah, Diabetes, Patah Tulang, Pneumonia "
                required>
            <label>Tanggal Masuk:</label>
            <input type="date" name="masuk" required>
            <label>Hari Dirawat:</label>
            <input type="number" name="days" min="1" required placeholder="Misalnya: 7">

            <button type="submit">Daftar</button>
        </form>

        <br>
        <a href="../Aplikasi4/dashboard.php">Kembali ke Dashboard</a>
    </div>

    <hr>

    <div class="container" id="patient-list">
        <h1>Daftar Pasien</h1>
        <?php
        if ($message) {
            echo "<div class='success'>$message</div>";
        }
        ?>

        <div class="search-container">
            <form method="GET" action="index.php#patient-list" class="search-form-php">
                <input type="text" id="searchInput" name="search_query"
                    placeholder="Cari berdasarkan Nama atau Diagnosa..."
                    value="<?= htmlspecialchars($search_query); ?>">
                <button type="submit" class="search-button">Cari</button>
                <?php if (!empty($search_query)): ?>
                    <a href="index.php#patient-list" class="reset-button">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div style="overflow-x:auto;">
            <table id="patientTable" border="1px">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Diagnosa</th>
                        <th>Masuk</th>
                        <th>Hari</th>
                        <th>Keluar</th>
                        <th>Perkembangan</th>
                        <th>Alergi</th>
                        <th>Aksi & Update</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['diagnosa']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['masuk']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['days']) . " hari</td>";
                        echo "<td>" . htmlspecialchars($row['keluar']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['perkembangan']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['alergi']) . "</td>";

                        echo "<td class='action-cell-combined'>";

                        echo "<form method='POST' class='combined-update-form'>";
                        echo "<input type='hidden' name='id' value='" . $row['id'] . "'>";
                        echo "<input type='hidden' name='update_combined' value='1'>";

                        echo "<label>Perkembangan:</label>";
                        echo "<input type='text' name='perkembangan' placeholder='Kurang baik/Baik/Sangat baik.'>";

                        echo "<label>Alergi:</label>";
                        echo "<input type='text' name='alergi' placeholder='Jika terdapat alergi'>";

                        echo "<label>Tambah Hari:</label>";
                        echo "<input type='number' name='days' min='0' value='0'>";

                        echo "<button type='submit' class='main-update-btn'>Update Semua Info</button>";
                        echo "</form>";

                        echo "<form method='POST' style='margin-top: 10px;'>";
                        echo "<input type='hidden' name='id' value='" . $row['id'] . "'>";
                        echo "<button type='submit' name='delete' class='delete-btn'>Delete Pasien</button>";
                        echo "</form>";

                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php if ($no == 1 && !empty($search_query)): ?>
            <p style="text-align:center; margin-top:20px; color:#dc3545;">Tidak ada pasien dengan nama
                "<?= htmlspecialchars($search_query) ?>".</p>
        <?php endif; ?>
    </div>


</body>

</html>