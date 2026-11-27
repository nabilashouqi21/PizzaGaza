<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

$error = "";
$success = "";

if (isset($_POST['register'])) {

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($password !== $konfirmasi) {

        $error = "Konfirmasi password tidak sama.";

    } else {

        $nama = mysqli_real_escape_string($conn, $nama);
        $email = mysqli_real_escape_string($conn, $email);

        $cek = mysqli_query(
            $conn,
            "SELECT id FROM users WHERE email='$email'"
        );

        if (mysqli_num_rows($cek) > 0) {

            $error = "Email sudah terdaftar.";

        } else {

            /*
             * Untuk project belajar.
             * password_hash lebih aman daripada MD5.
             */
            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $query = mysqli_query(
                $conn,
                "INSERT INTO users
                (nama, email, password, role)
                VALUES
                ('$nama', '$email', '$password_hash', 'user')"
            );

            if ($query) {

                $success =
                    "Pendaftaran berhasil. Silakan login.";

            } else {

                $error =
                    "Pendaftaran gagal: " .
                    mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Pizza Gaza</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f6f8;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar Styling */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 15px 40px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .navbar .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .navbar .logo img {
            height: 38px;
            width: auto;
            object-fit: contain;
        }

        .navbar .logo span {
            font-weight: bold;
            font-size: 20px;
            color: #e53935;
        }

        .nav-menu a {
            text-decoration: none;
            color: #333;
            margin-left: 20px;
            font-weight: 500;
        }

        .nav-menu a:hover {
            color: #e53935;
        }

        /* Layout Kartu Register Split */
        .main-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .register-card {
            display: flex;
            width: 100%;
            max-width: 850px;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        /* Panel Kiri - Background MERAH dengan Logo Lingkaran */
        .left-panel {
            flex: 1;
            background-color: #e53935;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #ffffff;
        }

        .logo-wrapper {
            background-color: #ffffff;
            width: 170px;
            height: 170px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .logo-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .left-panel h2 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .left-panel p {
            font-size: 13px;
            opacity: 0.9;
        }

        /* Panel Kanan - Form Registrasi */
        .right-panel {
            flex: 1.2;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-panel h1 {
            font-size: 28px;
            color: #1a1a1a;
            margin-bottom: 6px;
        }

        .right-panel .subtitle {
            font-size: 14px;
            color: #777;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background-color: #f9fafb;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            border-color: #2e7d32;
            background-color: #ffffff;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #2e7d32;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: #1b5e20;
        }

        .login-text {
            text-align: center;
            margin-top: 16px;
            font-size: 14px;
            color: #666;
        }

        .login-text a {
            color: #2e7d32;
            text-decoration: none;
            font-weight: 600;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 15px;
            border: 1px solid #ffcdd2;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 15px;
            border: 1px solid #c8e6c9;
        }

        @media (max-width: 768px) {
            .register-card {
                flex-direction: column;
            }
            .left-panel {
                padding: 30px;
            }
            .right-panel {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="index.php" class="logo">
        <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Logo Pizza Gaza" onerror="this.style.display='none'">
        <span>Pizza Gaza</span>
    </a>

    <div class="nav-menu">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="cart.php">🛒 Keranjang</a>
    </div>
</nav>

<div class="main-container">
    <div class="register-card">
        <!-- Panel Kiri (Latar Belakang Merah + Logo Lingkaran) -->
        <div class="left-panel">
            <div class="logo-wrapper">
                <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Logo Pizza Gaza" onerror="this.src='https://via.placeholder.com/150'">
            </div>
            <h2>Pizza Gaza</h2>
            <p>Restoran Pizza Pilihan Utama</p>
        </div>

        <!-- Panel Kanan (Form Buat Akun) -->
        <div class="right-panel">
            <h1>Buat Akun</h1>
            <p class="subtitle">Silakan isi data untuk mendaftar.</p>

            <?php if (!empty($error)): ?>
                <div class="alert-error">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert-success">
                    <?= htmlspecialchars($success); ?>
                    <br><br>
                    <a href="login.php" style="color:#2e7d32; font-weight:bold;">Login sekarang</a>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="konfirmasi" placeholder="Ulangi password" minlength="6" required>
                </div>

                <button type="submit" name="register" class="btn-submit">
                    Daftar
                </button>

                <p class="login-text">
                    Sudah punya akun? <a href="login.php">Login</a>
                </p>
            </form>
        </div>
    </div>
</div>

</body>
</html>