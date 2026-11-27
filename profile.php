<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Ambil ID pelanggan dari session
$user_id = $_SESSION['user_id'] ?? $_SESSION['id_user'] ?? $_SESSION['user']['id'] ?? $_SESSION['user']['user_id'] ?? null;

// Jika belum login, arahkan ke login
if (!$user_id) {
    header("Location: login.php");
    exit();
}

// Ambil data pelanggan dari database
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id' LIMIT 1");
$user = mysqli_fetch_assoc($query);

// Jika data session ada tapi query tidak menemukan data, pakai data dari session
if (!$user && isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Pizza Gaza</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #fdf8f5;
            color: #333;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 40px;
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            gap: 16px;
        }

        .navbar .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            white-space: nowrap;
        }

        .navbar .logo img {
            height: 40px;
            width: auto;
            object-fit: contain;
        }

        .navbar .logo span {
            font-weight: bold;
            font-size: 22px;
            color: #e53935;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #333;
            font-size: 15px !important;
            font-weight: 500;
            white-space: nowrap;
            transition: color 0.2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #e53935 !important;
            font-weight: 700;
        }

        /* CONTAINER UTAMA */
        .container {
            max-width: 650px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .profile-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .profile-header {
            background-color: #e53935;
            color: white;
            padding: 35px 20px;
            text-align: center;
        }

        .avatar-wrapper {
            width: 90px;
            height: 90px;
            background-color: #ffffff;
            color: #e53935;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 40px;
            margin: 0 auto 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .profile-header h2 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .profile-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .profile-body {
            padding: 30px;
        }

        .info-group {
            display: flex;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-group:last-child {
            border-bottom: none;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background-color: #ffebee;
            color: #e53935;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 16px;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .info-content {
            flex-grow: 1;
        }

        .info-label {
            font-size: 12px;
            color: #888;
            margin-bottom: 2px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 15px;
            color: #333;
            font-weight: 600;
        }

        .profile-footer {
            padding: 0 30px 30px;
            display: flex;
            gap: 12px;
        }

        .btn-action {
            flex: 1;
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-order {
            background-color: #e53935;
            color: white;
        }

        .btn-order:hover {
            background-color: #b71c1c;
        }

        .btn-logout {
            background-color: #f5f5f5;
            color: #d32f2f;
            border: 1px solid #ffcdd2;
        }

        .btn-logout:hover {
            background-color: #ffebee;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 16px 24px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR HEADER -->
    <nav class="navbar">
        <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
        <a href="index.php" class="logo">
            <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Logo Pizza Gaza" onerror="this.style.display='none'">
            <span>Pizza Gaza</span>
        </a>

        <div class="nav-menu">
            <a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
            <a href="menu.php" class="<?= ($current_page == 'menu.php') ? 'active' : ''; ?>">Menu</a>
            <a href="promo.php" class="<?= ($current_page == 'promo.php') ? 'active' : ''; ?>">Promo</a>
            <a href="tentangkami.php" class="<?= ($current_page == 'tentangkami.php') ? 'active' : ''; ?>">Tentang Kami</a>
            <a href="blog.php" class="<?= ($current_page == 'blog.php') ? 'active' : ''; ?>">Blog</a>
            <a href="wishlist.php" class="<?= ($current_page == 'wishlist.php') ? 'active' : ''; ?>">Wishlist</a>
            <a href="syaratketentuan.php" class="<?= ($current_page == 'syaratketentuan.php') ? 'active' : ''; ?>">Syarat &amp; Ketentuan</a>
            <a href="cart.php" class="<?= ($current_page == 'cart.php' || $current_page == 'keranjang.php') ? 'active' : ''; ?>">Keranjang</a>
            <a href="chat.php" class="<?= ($current_page == 'chat.php' || $current_page == 'bantuan.php') ? 'active' : ''; ?>">Bantuan</a>

            <?php if (isset($_SESSION['user']) || isset($_SESSION['user_id']) || isset($_SESSION['id_user'])): ?>
                <a href="pesanan.php" class="<?= ($current_page == 'pesanan.php') ? 'active' : ''; ?>">Pesanan Saya</a>
                <a href="profile.php" class="<?= ($current_page == 'profile.php') ? 'active' : ''; ?>">Profile</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php" class="<?= ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- CONTENT UTAMA -->
    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="avatar-wrapper">
                    <i class="fa-solid fa-user"></i>
                </div>
                <h2><?= htmlspecialchars($user['nama'] ?? $user['nama_lengkap'] ?? 'Pelanggan Setia'); ?></h2>
                <p><i class="fa-solid fa-shield-halved"></i> Pelanggan Pizza Gaza</p>
            </div>

            <div class="profile-body">
                <div class="info-group">
                    <div class="info-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?= htmlspecialchars($user['email'] ?? 'Tidak ada data'); ?></div>
                    </div>
                </div>

                <div class="info-group">
                    <div class="info-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Nomor Telepon / HP</div>
                        <div class="info-value"><?= htmlspecialchars($user['telepon'] ?? $user['no_hp'] ?? $user['hp'] ?? 'Belum diisi'); ?></div>
                    </div>
                </div>

                <div class="info-group">
                    <div class="info-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Alamat Pengiriman</div>
                        <div class="info-value"><?= htmlspecialchars($user['alamat'] ?? 'Belum diisi'); ?></div>
                    </div>
                </div>
            </div>

            <div class="profile-footer">
                <a href="edit_profile.php" class="btn-action btn-order" style="background-color: #2e7d32;">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Profil
                </a>
                <a href="pesanan.php" class="btn-action btn-order">
                    <i class="fa-solid fa-receipt"></i> Pesanan
                </a>
                <a href="logout.php" class="btn-action btn-logout">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
    </div>

</body>

</html>