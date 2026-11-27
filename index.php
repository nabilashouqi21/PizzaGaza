<?php
include 'config.php';

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['wishlist_pizza_gaza']) || !is_array($_SESSION['wishlist_pizza_gaza'])) {
    $_SESSION['wishlist_pizza_gaza'] = [];
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM menu ORDER BY id DESC LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Gaza - Toko Pizza</title>

    <link rel="stylesheet" href="assets/style.css">
    
    <!-- Google Fonts untuk Tampilan Estetik -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800;900&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /* CSS untuk Navigasi Menu Aktif (Warna Merah) */
        .nav-menu a.active {
            color: #e53935 !important;
            font-weight: 700;
        }

        /* CSS Tambahan Khusus Hero Banner Modern */
        .hero-banner-container {
            max-width: 1050px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .hero-banner {
            position: relative;
            width: 100%;
            height: 380px;
            border-radius: 24px;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 40px 50px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            background-color: #0d0d0d;
        }

        .banner-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(13,13,13,0.95) 0%, rgba(13,13,13,0.75) 45%, rgba(13,13,13,0.2) 100%), 
                        url('https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=1200&auto=format&fit=crop') center right / cover no-repeat;
            z-index: 1;
        }

        .banner-content {
            position: relative;
            z-index: 2;
            max-width: 520px;
            color: #ffffff;
        }

        .badge-promo {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #e53935;
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            font-family: 'Poppins', sans-serif;
            letter-spacing: 1.5px;
            padding: 6px 14px;
            border-radius: 20px;
            margin-bottom: 18px;
            text-transform: uppercase;
        }

        .badge-promo .dot {
            width: 6px;
            height: 6px;
            background-color: #ffffff;
            border-radius: 50%;
        }

        /* FONT HERO BANNER BARU - ESTETIK, RAPI & MODERN */
        .banner-title {
            font-size: 35px;
            font-weight: 900;
            line-height: 1.25;
            letter-spacing: 0.5px;
            color: #ffffff;
            margin-bottom: 14px;
            font-family: 'Montserrat', sans-serif;
            text-transform: uppercase;
        }

        .banner-title span {
            color: #e53935;
            display: block;
        }

        .banner-subtitle {
            font-size: 14px;
            color: #dddddd;
            margin-bottom: 25px;
            font-weight: 400;
            font-family: 'Poppins', sans-serif;
        }

        .btn-order-now {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background-color: #e53935;
            color: #ffffff;
            padding: 12px 26px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            box-shadow: 0 6px 18px rgba(229, 57, 53, 0.4);
        }

        .btn-order-now:hover {
            background-color: #c62828;
            transform: translateY(-2px);
        }

        .arrow-icon {
            background: #ffffff;
            color: #e53935;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        .banner-branding {
            position: absolute;
            top: 30px;
            right: 40px;
            z-index: 3;
            background: rgba(255, 255, 255, 0.95);
            padding: 8px 16px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .brand-box-logo {
            height: 35px;
            width: auto;
            object-fit: contain;
        }

        /* Tombol Ikon Love Wishlist di Kartu Menu Favorit */
        .home-card-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-top: 10px;
        }

        .home-card-actions .btn {
            flex: 1;
            margin-top: 0;
            text-align: center;
        }

        .btn-home-wishlist {
            width: 38px;
            height: 38px;
            background-color: #fff5f5;
            color: #e53935;
            border: 1px solid #ffcdd2;
            border-radius: 10px;
            font-size: 18px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .btn-home-wishlist:hover,
        .btn-home-wishlist.saved {
            background-color: #e53935;
            color: #ffffff;
            border-color: #e53935;
        }

        /* CSS Footer 4 Kolom Pizza Gaza */
        .site-footer {
            background: linear-gradient(135deg, #121212 0%, #241111 100%);
            color: #e2e8f0;
            font-family: 'Poppins', sans-serif;
            margin-top: 50px;
        }

        .footer-container {
            max-width: 1050px;
            margin: 0 auto;
            padding: 42px 20px 28px;
            display: grid;
            grid-template-columns: 1.4fr 1fr 1.2fr 1.2fr;
            gap: 28px;
        }

        .footer-brand-name {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 900;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .footer-tagline {
            font-size: 12.5px;
            font-weight: 600;
            color: #fca5a5;
            margin-bottom: 8px;
        }

        .footer-desc {
            font-size: 12.5px;
            line-height: 1.65;
            color: #cbd5e1;
            margin: 0;
        }

        .footer-col h4 {
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 14px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .footer-links a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13px;
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .footer-contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 12.5px;
            line-height: 1.5;
            color: #cbd5e1;
        }

        .footer-contact-list a {
            color: #cbd5e1;
            text-decoration: none;
        }

        .footer-contact-list a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .footer-bottom {
            max-width: 1050px;
            margin: 0 auto;
            padding: 16px 20px 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }

        @media (max-width: 820px) {
            .footer-container {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .hero-banner { height: auto; min-height: 320px; padding: 30px 25px; }
            .banner-title { font-size: 26px; }
            .banner-branding { top: 20px; right: 20px; padding: 6px 12px; }
            .brand-box-logo { height: 26px; }
        }

        @media (max-width: 520px) {
            .footer-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
<nav class="navbar">

    <?php 
    // Mendeteksi halaman yang sedang aktif saat ini secara dinamis
    $current_page = basename($_SERVER['PHP_SELF']); 
    ?>

    <a href="index.php" class="logo" style="display: flex; align-items: center; gap: 8px; text-decoration: none;">
        <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Logo Pizza Gaza" style="height: 35px; width: auto;" onerror="this.style.display='none'">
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
        <a href="cart.php" class="<?= ($current_page == 'cart.php' || $current_page == 'keranjang.php') ? 'active' : ''; ?>"> Keranjang</a>
        
        <!-- Menu Bantuan / Chat dipindah sejajar di sebelah Keranjang -->
        <a href="chat.php" class="<?= ($current_page == 'chat.php' || $current_page == 'bantuan.php') ? 'active' : ''; ?>"> Bantuan</a>

        <?php if (isset($_SESSION['user']) || isset($_SESSION['user_id'])): ?>
            <a href="pesanan.php" class="<?= ($current_page == 'pesanan.php') ? 'active' : ''; ?>">Pesanan Saya</a>
            <a href="profile.php" class="<?= ($current_page == 'profile.php') ? 'active' : ''; ?>">Profile</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="<?= ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a>
        <?php endif; ?>
    </div>

</nav>

<!-- HERO BANNER PROMO MODERN -->
<div class="hero-banner-container">
    <div class="hero-banner">
        <div class="banner-bg"></div>
        
        <div class="banner-content">
            <div class="badge-promo">
                <span class="dot"></span> CITA RASA UTAMA
            </div>
            
            <h1 class="banner-title">
                SATU GIGITAN.
                <span>SEJUTA KEBAHAGIAAN.</span>
            </h1>
            
            <p class="banner-subtitle">
                Keju lumer hangat yang selalu berhasil membawa keceriaan di meja makan.
            </p>

            <div class="banner-action">
                <a href="menu.php" class="btn-order-now">
                    Pilih Menu <span class="arrow-icon">➔</span>
                </a>
            </div>
        </div>

    </div>
</div>

<div class="container">

    <h2 class="title">
        Menu Favorit
    </h2>

    <div class="products">

        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <?php
            $id_favorit    = intval($row['id'] ?? $row['id_menu'] ?? 0);
            $is_wishlisted = in_array($id_favorit, $_SESSION['wishlist_pizza_gaza'], true);
            ?>

            <div class="card">

                <div class="card-image">

    <?php
    $gambar = trim($row['gambar'] ?? '');

    $gambar_url = "assets/img/" . $gambar;
    $gambar_file = __DIR__ . "/assets/img/" . $gambar;
    ?>

    <?php if ($gambar !== "" && file_exists($gambar_file)): ?>

        <img
            src="<?= htmlspecialchars($gambar_url); ?>"
            alt="<?= htmlspecialchars($row['nama']); ?>"
        >

    <?php else: ?>

        <div class="no-image">
            🍕
        </div>

    <?php endif; ?>

</div>

                <div class="card-body">

                    <h3>
                        <?= htmlspecialchars($row['nama']); ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($row['deskripsi']); ?>
                    </p>

                    <div class="price">
                        <?= rupiah($row['harga']); ?>
                    </div>

                    <!-- TAMBAHAN TAMPILAN STOK PRODUK -->
                    <div class="stock-info" style="margin: 8px 0; font-size: 13px; font-weight: 600;">
                        <?php if (isset($row['stok']) && $row['stok'] > 0): ?>
                            <span style="color: #2e7d32; background: #e8f5e9; padding: 4px 10px; border-radius: 12px; display: inline-block;">
                                📦 Stok: <?= $row['stok']; ?>
                            </span>
                        <?php else: ?>
                            <span style="color: #c62828; background: #ffebee; padding: 4px 10px; border-radius: 12px; display: inline-block;">
                                ❌ Stok Habis
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="home-card-actions">
                        <a
                            href="detail.php?id=<?= $id_favorit; ?>"
                            class="btn"
                        >
                            Lihat Detail
                        </a>

                        <form method="POST" action="wishlist.php" style="margin: 0;">
                            <input type="hidden" name="wishlist_action" value="add">
                            <input type="hidden" name="id" value="<?= $id_favorit; ?>">
                            <button
                                type="submit"
                                class="btn-home-wishlist <?= $is_wishlisted ? 'saved' : ''; ?>"
                                title="<?= $is_wishlisted ? 'Sudah difavoritkan' : 'Favoritkan'; ?>"
                                aria-label="<?= $is_wishlisted ? 'Sudah difavoritkan' : 'Favoritkan'; ?>"
                            >
                                <?= $is_wishlisted ? '♥' : '♡'; ?>
                            </button>
                        </form>
                    </div>

                </div>

            </div>

        <?php endwhile; ?>

    </div>

</div>

<footer class="site-footer">
    <div class="footer-container">

        <!-- Kolom 1: Brand & Deskripsi -->
        <div>
            <div class="footer-brand-name">🍕 Pizza Gaza</div>
            <div class="footer-tagline">Hangat &amp; Lumer Setiap Hari</div>
            <p class="footer-desc">
                Nikmati kelezatan pizza hangat dengan topping pilihan untuk setiap momen spesialmu.
            </p>
        </div>

        <!-- Kolom 2: Informasi -->
        <div class="footer-col">
            <h4>Informasi</h4>
            <ul class="footer-links">
                <li><a href="tentangkami.php">Tentang Kami</a></li>
                <li><a href="blog.php">Blog &amp; Berita</a></li>
                <li><a href="blog.php#faq">FAQ</a></li>
                <li><a href="menu.php">Menu Pizza</a></li>
                <li><a href="promo.php">Promo Spesial</a></li>
            </ul>
        </div>

        <!-- Kolom 3: Bantuan & Kebijakan -->
        <div class="footer-col">
            <h4>Bantuan &amp; Kebijakan</h4>
            <ul class="footer-links">
                <li><a href="syaratketentuan.php">Syarat &amp; Ketentuan</a></li>
                <li><a href="kebijakanprivasi.php">Kebijakan Privasi</a></li>
                <li><a href="kebijakanpengiriman.php">Kebijakan Pengiriman</a></li>
                <li><a href="kebijakanpembatalan.php">Kebijakan Pembatalan</a></li>
            </ul>
        </div>

        <!-- Kolom 4: Hubungi Kami -->
        <div class="footer-col">
            <h4>Hubungi Kami</h4>
            <ul class="footer-contact-list">
                <li>📍 Jl. Al Baidho  No. 36, Lubang Buaya, kec. Cipayung, Kota. Jakarta Timur, Daerah Khusus ibukota jakarta</li>
                <li>✉️ <a href="mailto:pizzagaza@gmail.com">pizzagaza@gmail.com</a></li>
                <li>📞 087772269130</li>
                <li>💬 <a href="chat.php">Customer Service Pizza Gaza</a></li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        © <?= date('Y'); ?> Pizza Gaza. All Rights Reserved.
    </div>
</footer>

</body>
</html>