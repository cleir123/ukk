<?php
session_start();
include 'config.php';

if (isset($_POST['login_admin'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM Admin WHERE Username='$u' AND password='$p'");
    if (mysqli_fetch_assoc($q)) {
        $_SESSION['admin'] = $u;
        header("Location: dashboard_admin.php");
    } else {
        $error = "Login Admin gagal!";
    }
}

if (isset($_POST['login_siswa'])) {
    $nis = $_POST['nis'];

    $q = mysqli_query($conn, "SELECT * FROM Siswa WHERE nis='$nis'");
    if (mysqli_fetch_assoc($q)) {
        $_SESSION['siswa'] = $nis;
        header("Location: dashboard_siswa.php");
    } else {
        $error = "Login Siswa gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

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
    background: linear-gradient(135deg, #020617, #0f172a);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
}

/* Wrapper */
.wrapper {
    display: flex;
    gap: 20px;
}

/* Card */
.card {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(20px);
    padding: 30px;
    border-radius: 15px;
    width: 300px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.6);
    border: 1px solid rgba(255,255,255,0.1);
    animation: fadeIn 0.8s ease;
}

/* Title utama */
.main-title {
    text-align: center;
    margin-bottom: 20px;
    font-family: 'Playfair Display', serif;
    color: #38bdf8;
}

/* Subtitle */
h3 {
    margin-bottom: 15px;
    text-align: center;
}

/* Input */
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
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}

/* Admin button (gold) */
.admin-btn {
    background: linear-gradient(135deg, #facc15, #eab308);
    color: #000;
}

.admin-btn:hover {
    box-shadow: 0 8px 20px rgba(250, 204, 21, 0.4);
    transform: scale(1.03);
}

/* Siswa button (blue) */
.siswa-btn {
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: #000;
}

.siswa-btn:hover {
    box-shadow: 0 8px 20px rgba(56, 189, 248, 0.4);
    transform: scale(1.03);
}

/* Error */
.error {
    text-align: center;
    color: #f87171;
    margin-bottom: 10px;
}

/* Link */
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

<div>
    <h2 class="main-title">Sistem Aspirasi</h2>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

    <div class="wrapper">

        <!-- Admin -->
        <div class="card">
            <h3>Login Admin</h3>
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button class="admin-btn" name="login_admin">Login</button>
            </form>
        </div>

        <!-- Siswa -->
        <div class="card">
            <h3>Login Siswa</h3>
            <form method="POST">
                <input type="number" name="nis" placeholder="Masukkan NIS" required>
                <button class="siswa-btn" name="login_siswa">Login</button>
            </form>

            <a href="register.php">Daftar Siswa</a>
        </div>

    </div>
</div>

</body>
</html>