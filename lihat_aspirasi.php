<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin']) && !isset($_SESSION['siswa'])) {
    header("Location: login.php");
}

if (isset($_SESSION['admin'])) {
    $query = mysqli_query($conn, "
        SELECT ia.*, k.ket_kategori, a.status, a.feedback
        FROM Input_Aspirasi ia
        LEFT JOIN Kategori k ON ia.id_kategori = k.id_kategori
        LEFT JOIN Aspirasi a ON ia.id_kategori = a.id_kategori
    ");
} else {
    $nis = $_SESSION['siswa'];
    $query = mysqli_query($conn, "
        SELECT ia.*, k.ket_kategori, a.status, a.feedback
        FROM Input_Aspirasi ia
        LEFT JOIN Kategori k ON ia.id_kategori = k.id_kategori
        LEFT JOIN Aspirasi a ON ia.id_kategori = a.id_kategori
        WHERE ia.nis='$nis'
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Aspirasi</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #020617, #0f172a);
    color: #e5e7eb;
    padding: 40px;
}

/* Container */
.container {
    max-width: 1000px;
    margin: auto;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(20px);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.6);
}

/* Title */
h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #38bdf8;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 10px;
}

/* Header */
th {
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: #000;
    padding: 12px;
    font-size: 14px;
}

/* Cell */
td {
    padding: 10px;
    text-align: center;
    background: rgba(255,255,255,0.05);
}

/* Zebra */
tr:nth-child(even) td {
    background: rgba(255,255,255,0.08);
}

/* Hover */
tr:hover td {
    background: rgba(56, 189, 248, 0.2);
}

/* Status badge */
.status {
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
}

.menunggu {
    background: #facc15;
    color: #000;
}

.proses {
    background: #38bdf8;
    color: #000;
}

.selesai {
    background: #22c55e;
    color: #000;
}

/* Button link */
a.button {
    padding: 6px 10px;
    border-radius: 6px;
    background: #facc15;
    color: #000;
    text-decoration: none;
    font-size: 12px;
}

a.button:hover {
    background: #eab308;
}

/* Back link */
.back {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #38bdf8;
    text-decoration: none;
}
</style>

</head>
<body>

<div class="container">
<h2>Data Aspirasi</h2>

<table>
<tr>
<th>ID</th>
<th>NIS</th>
<th>Kategori</th>
<th>Lokasi</th>
<th>Keterangan</th>
<th>Waktu</th>
<th>Status</th>
<th>Feedback</th>
<?php if (isset($_SESSION['admin'])) echo "<th>Aksi</th>"; ?>
</tr>

<?php while ($d = mysqli_fetch_assoc($query)) { 

    // Status styling
    $status = $d['status'] ?? 'Menunggu';
    $class = 'menunggu';

    if ($status == 'Proses') $class = 'proses';
    if ($status == 'Selesai') $class = 'selesai';
?>

<tr>
<td><?= $d['id_pelaporan'] ?></td>
<td><?= $d['nis'] ?></td>
<td><?= $d['ket_kategori'] ?? '-' ?></td>
<td><?= $d['lokasi'] ?></td>
<td><?= $d['ket'] ?></td>
<td><?= date('d-m-Y H:i:s') ?></td>

<td>
<span class="status <?= $class ?>">
<?= $status ?>
</span>
</td>

<td><?= $d['feedback'] ?? '-' ?></td>

<?php if (isset($_SESSION['admin'])): ?>
<td>
<a class="button" href="update_status.php?id=<?= $d['id_kategori'] ?>">Update</a>
</td>
<?php endif; ?>

</tr>
<?php } ?>

</table>

<a class="back" href="<?= isset($_SESSION['admin']) ? 'dashboard_admin.php' : 'dashboard_siswa.php' ?>">
← Kembali
</a>

</div>

</body>
</html>