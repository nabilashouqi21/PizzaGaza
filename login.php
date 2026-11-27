<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $email = mysqli_real_escape_string(
        $conn,
        $email
    );

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE email='$email'
         LIMIT 1"
    );

    if (mysqli_num_rows($query) == 1) {

        $user = mysqli_fetch_assoc($query);

        /*
         * User baru menggunakan password_hash().
         */

        if (
            password_verify(
                $password,
                $user['password']
            )
        ) {

            $_SESSION['user'] = $user;

            /*
             * Jika admin
             */

            if ($user['role'] === 'admin') {

                header(
                    "Location: admin/index.php"
                );

                exit;
            }

            /*
             * Jika pelanggan
             */

            header("Location: index.php");

            exit;

        } else {

            /*
             * Kompatibilitas dengan admin
             * lama yang masih menggunakan MD5.
             */

            if (
                md5($password) ===
                $user['password']
            ) {

                $_SESSION['user'] = $user;

                if ($user['role'] === 'admin') {

                    header(
                        "Location: admin/index.php"
                    );

                } else {

                    header(
                        "Location: index.php"
                    );
                }

                exit;

            } else {

                $error =
                    "Email atau password salah.";
            }
        }

    } else {

        $error =
            "Email atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Pizza Gaza</title>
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

        /* Layout Kartu Login Split */
        .main-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .login-card {
            display: flex;
            width: 100%;
            max-width: 850px;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        /* Panel Kiri - Background MERAH */
        .left-panel {
            flex: 1;
            background-color: #e53935; /* Warna Merah */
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

        /* Panel Kanan - Form Login */
        .right-panel {
            flex: 1.2;
            padding: 45px 40px;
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
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background-color: #f9fafb;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        /* Garis input berubah HIJAU saat diklik */
        .form-group input:focus {
            border-color: #2e7d32;
            background-color: #ffffff;
        }

        /* Tombol Masuk - Background HIJAU */
        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #2e7d32; /* Warna Hijau */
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

        .register-text {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }

        .register-text a {
            color: #2e7d32; /* Tautan warna Hijau */
            text-decoration: none;
            font-weight: 600;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px solid #ffcdd2;
        }

        @media (max-width: 768px) {
            .login-card {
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
    <div class="login-card">
        <!-- Panel Kiri (Latar Belakang Merah) -->
        <div class="left-panel">
            <div class="logo-wrapper">
                <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Logo Pizza Gaza" onerror="this.src='https://via.placeholder.com/150'">
            </div>
            <h2>Pizza Gaza</h2>
            <p>Restoran Pizza Pilihan Utama</p>
        </div>

        <!-- Panel Kanan (Elemen Hijau) -->
        <div class="right-panel">
            <h1>Masuk</h1>
            <p class="subtitle">Silakan masuk untuk melanjutkan.</p>

            <?php if (!empty($error)): ?>
                <div class="alert-error">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" name="login" class="btn-submit">
                    Masuk
                </button>

                <p class="register-text">
                    Belum punya akun? <a href="register.php">Daftar</a>
                </p>
            </form>
        </div>
    </div>
</div>

</body>
</html>