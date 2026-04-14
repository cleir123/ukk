<?php
include 'config.php';

if (isset($_POST['register'])) {
    $nis = $_POST['nis'];
    $kelas = $_POST['kelas'];

    $cek = mysqli_query($conn, "SELECT * FROM Siswa WHERE nis='$nis'");
    
    if (mysqli_num_rows($cek) > 0) {
        $error = "NIS sudah terdaftar!";
    } else {
        mysqli_query($conn, "INSERT INTO Siswa (nis, kelas) VALUES ('$nis','$kelas')");
        echo "<script>alert('Register berhasil!'); window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register Siswa</title>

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

/* Container */
.container {
    width: 350px;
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
    color: #38bdf8;
}

/* Input */
input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.08);
    color: #fff;
}

/* Placeholder */
input::placeholder {
    color: #cbd5f5;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border-radius: 10px;
    border: none;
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

<div class="container">
    <h2>Register Siswa</h2>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="number" name="nis" placeholder="Masukkan NIS" required>
        <input type="text" name="kelas" placeholder="Masukkan Kelas" required>
        <button name="register">Daftar</button>
    </form>

    <a href="login.php">Sudah punya akun? Login</a>
</div>

</body>
</html>