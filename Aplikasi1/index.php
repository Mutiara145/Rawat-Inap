<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: ../Aplikasi4/login.php");
    exit;
}

require '../Aplikasi3/db_config.php';

// FUNCTION DATETIME
date_default_timezone_set("Asia/Jakarta");
$currentDateTime = date('Y-m-d H:i:s');

$stmt = $pdo->query("SELECT name, diagnosa AS disease FROM patients");
$patients = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $patients[] = $row;
}

// ARRAY FUNCTION BUILT IN
if (!empty($patients)) {
    usort($patients, function ($a, $b) {
        return strcmp($a['name'], $b['name']);
    });

    $diseaseToRoom = [
        'Asma' => 'Melati',
        'Demam Berdarah' => 'Mawar',
        'Diabetes' => 'Anggrek',
        'Patah Tulang' => 'Merah',
        'Pneumonia' => 'Biru'
    ];

    $rooms = [
        'Melati' => ['capacity' => 100],
        'Mawar' => ['capacity' => 100],
        'Anggrek' => ['capacity' => 100],
        'Merah' => ['capacity' => 100],
        'Biru' => ['capacity' => 100]
    ];

    $roomCounts = [];
    array_walk($patients, function ($patient) use (&$roomCounts, $diseaseToRoom) {
        $room = $diseaseToRoom[$patient['disease']] ?? null;
        if ($room !== null) {
            if (!isset($roomCounts[$room])) {
                $roomCounts[$room] = 0;
            }
            $roomCounts[$room]++;
        }
    });

    $roomStatus = [];
    foreach ($rooms as $roomName => $details) {
        $occupied = $roomCounts[$roomName] ?? 0;
        $capacity = $details['capacity'];
        $empty = max(0, $capacity - $occupied);
        $roomStatus[$roomName] = [
            'capacity' => $capacity,
            'occupied' => $occupied,
            'empty' => $empty,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rawat Inap</title>
    <link rel="stylesheet" href="assets/styleAplikasi1.css">
</head>

<body>
    <div class="container">
        <h1>Daftar Rawat Inap Rumah Sakit</h1>
        <p><?php echo $currentDateTime; ?></p>
        <p>Jumlah Pasien: <?php echo count($patients); ?></p>

        <?php if (!empty($patients)): ?>
            <h2>Kondisi Kamar Rawat</h2>
            <table border="1" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th>Nama Kamar</th>
                        <th>Kapasitas Kamar</th>
                        <th>Jumlah Kamar Ditempati</th>
                        <th>Jumlah Kamar Kosong</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roomStatus as $roomName => $status): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($roomName); ?></td>
                            <td><?php echo htmlspecialchars($status['capacity']); ?></td>
                            <td><?php echo htmlspecialchars($status['occupied']); ?></td>
                            <td><?php echo htmlspecialchars($status['empty']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <a href="../Aplikasi4/dashboard.php">Kembali ke Dashboard</a>
    </div>
</body>

</html>