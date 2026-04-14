<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}

$id_kategori = $_GET['id'];

if (isset($_POST['update'])) {
    $status = $_POST['status'];
    $feedback = $_POST['feedback'];

    $cek = mysqli_query($conn, "SELECT * FROM Aspirasi WHERE id_kategori='$id_kategori'");

    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($conn, "UPDATE Aspirasi 
            SET status='$status', feedback='$feedback' 
            WHERE id_kategori='$id_kategori'");
    } else {
        mysqli_query($conn, "INSERT INTO Aspirasi 
            (id_aspirasi, status, id_kategori, feedback) 
            VALUES ('".rand(1,99999)."','$status','$id_kategori','$feedback')");
    }

    echo "<script>alert('Berhasil diupdate!'); window.location='lihat_aspirasi.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Status</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@600&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Background */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0f172a, #020617);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
}

/* Container */
.container {
    width: 400px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(20px);
    padding: 30px;
    border-radius: 15px;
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

/* Label */
label {
    font-size: 14px;
    margin-top: 10px;
    display: block;
}

/* Select & textarea */
select, textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.08);
    color: #fff;
}

/* Option */
select option {
    color: #000;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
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

/* Status preview */
.status-preview {
    margin-top: 10px;
    padding: 8px;
    border-radius: 8px;
    text-align: center;
    font-weight: 600;
}

/* Warna status */
.menunggu { background: #facc15; color: #000; }
.proses { background: #38bdf8; color: #000; }
.selesai { background: #22c55e; color: #000; }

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

<script>
function updatePreview() {
    const status = document.getElementById("status").value;
    const preview = document.getElementById("preview");

    preview.className = "status-preview";

    if (status === "Menunggu") preview.classList.add("menunggu");
    if (status === "Proses") preview.classList.add("proses");
    if (status === "Selesai") preview.classList.add("selesai");

    preview.innerText = status;
}
</script>

</head>
<body>

<div class="container">
    <h2>Update Status Aspirasi</h2>

    <form method="POST">
        <label>Status</label>
        <select name="status" id="status" onchange="updatePreview()" required>
            <option value="Menunggu">Menunggu</option>
            <option value="Proses">Proses</option>
            <option value="Selesai">Selesai</option>
        </select>

        <div id="preview" class="status-preview menunggu">Menunggu</div>

        <label>Feedback</label>
        <textarea name="feedback" placeholder="Tulis feedback (angka)..." required></textarea>

        <button name="update">Update</button>
    </form>

    <a href="lihat_aspirasi.php">← Kembali</a>
</div>

</body>
</html>