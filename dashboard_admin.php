<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin</title>

<style>
/* Import font elegan */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@500;700&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Background mewah */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0f172a, #020617);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #e5e7eb;
}

/* Container utama */
.container {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    padding: 40px;
    border-radius: 16px;
    width: 350px;
    text-align: center;
    box-shadow: 0 10px 40px rgba(0,0,0,0.6);
    border: 1px solid rgba(255,255,255,0.1);
    animation: fadeIn 0.8s ease;
}

/* Judul elegan */
h2 {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    margin-bottom: 30px;
    color: #facc15;
    letter-spacing: 1px;
}

/* Link jadi tombol */
a {
    display: block;
    text-decoration: none;
    margin: 10px 0;
    padding: 12px;
    border-radius: 10px;
    font-weight: 500;
    color: #fff;
    background: linear-gradient(135deg, #1e293b, #0f172a);
    border: 1px solid rgba(255,255,255,0.1);
    transition: all 0.3s ease;
}

/* Hover efek premium */
a:hover {
    background: linear-gradient(135deg, #facc15, #eab308);
    color: #000;
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 8px 20px rgba(250, 204, 21, 0.4);
}

/* Tombol logout beda warna */
a:last-child {
    background: linear-gradient(135deg, #7f1d1d, #450a0a);
}

a:last-child:hover {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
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
    <h2>Dashboard Admin</h2>

    <a href="lihat_aspirasi.php">Lihat Semua Aspirasi</a>
    <a href="kategori.php">Kelola Kategori</a>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>