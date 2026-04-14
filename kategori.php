<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}

if (isset($_POST['tambah'])) {
    $id = $_POST['id'];
    $ket = $_POST['ket'];

    mysqli_query($conn, "INSERT INTO Kategori VALUES ('$id','$ket')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Kategori</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@500;700&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Background */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0f172a, #020617);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #e5e7eb;
}

/* Container */
.container {
    width: 500px;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.6);
    border: 1px solid rgba(255,255,255,0.1);
    animation: fadeIn 0.8s ease;
}

/* Title */
h2 {
    text-align: center;
    margin-bottom: 20px;
    font-family: 'Playfair Display', serif;
    color: #facc15;
}

/* Form */
input {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.08);
    color: #fff;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #facc15, #eab308);
    color: #000;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.03);
    box-shadow: 0 8px 20px rgba(250, 204, 21, 0.4);
}

/* Divider */
hr {
    margin: 20px 0;
    border: 0;
    height: 1px;
    background: rgba(255,255,255,0.1);
}

/* Table modern */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    overflow: hidden;
    border-radius: 10px;
}

/* Header */
th {
    background: linear-gradient(135deg, #facc15, #eab308);
    color: #000;
    padding: 10px;
}

/* Data */
td {
    padding: 10px;
    text-align: center;
    background: rgba(255,255,255,0.05);
}

/* Zebra effect */
tr:nth-child(even) td {
    background: rgba(255,255,255,0.08);
}

/* Hover table */
tr:hover td {
    background: rgba(250, 204, 21, 0.2);
}

/* Link */
a {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #facc15;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Animasi */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

</head>
<body>

<div class="container">
    <h2>Kelola Kategori</h2>

    <form method="POST">
        <input type="number" name="id" placeholder="ID Kategori" required>
        <input type="text" name="ket" placeholder="Nama Kategori" required>
        <button name="tambah">Tambah Kategori</button>
    </form>

    <hr>

    <table>
        <tr>
            <th>ID</th>
            <th>Kategori</th>
        </tr>

        <?php
        $q = mysqli_query($conn, "SELECT * FROM Kategori");
        while ($d = mysqli_fetch_assoc($q)) {
            echo "<tr>
                <td>".$d['id_kategori']."</td>
                <td>".$d['ket_kategori']."</td>
            </tr>";
        }
        ?>
    </table>

    <a href="dashboard_admin.php">← Kembali ke Dashboard</a>
</div>

</body>
</html>