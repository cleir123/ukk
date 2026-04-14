<?php
session_start();
include 'config.php';

if (!isset($_SESSION['siswa'])) {
    header("Location: login.php");
}

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $nis = $_SESSION['siswa'];
    $kategori = $_POST['kategori'];
    $lokasi = $_POST['lokasi'];
    $ket = $_POST['ket'];

    mysqli_query($conn, "INSERT INTO Input_Aspirasi 
    VALUES ('$id','$nis','$kategori','$lokasi','$ket')");

    echo "<script>alert('Berhasil!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Input Aspirasi</title>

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
    background: linear-gradient(135deg, #020617, #0f172a);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #e5e7eb;
}

/* Container */
.container {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    padding: 40px;
    border-radius: 16px;
    width: 400px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.6);
    border: 1px solid rgba(255,255,255,0.1);
    animation: fadeIn 0.8s ease;
}

/* Title */
h2 {
    text-align: center;
    margin-bottom: 25px;
    font-family: 'Playfair Display', serif;
    color: #38bdf8;
}

/* Input & select */
input, select {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.08);
    color: #fff;
    font-size: 14px;
}

/* Placeholder color */
input::placeholder {
    color: #cbd5f5;
}

/* Dropdown option (biar kebaca) */
select option {
    color: #000;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: #000;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.03);
    box-shadow: 0 8px 20px rgba(56, 189, 248, 0.4);
}

/* Link kembali */
a {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #38bdf8;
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
    <h2>Input Aspirasi</h2>

    <form method="POST">
        <input type="number" name="id" placeholder="ID Pelaporan" required>

        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <?php
            $q = mysqli_query($conn, "SELECT * FROM Kategori");
            while ($k = mysqli_fetch_assoc($q)) {
                echo "<option value='".$k['id_kategori']."'>".$k['ket_kategori']."</option>";
            }
            ?>
        </select>

        <input type="text" name="lokasi" placeholder="Lokasi" required>
        <input type="text" name="ket" placeholder="Keterangan" required>

        <button name="submit">Kirim Aspirasi</button>
    </form>

    <a href="dashboard_siswa.php">← Kembali ke Dashboard</a>
</div>

</body>
</html>