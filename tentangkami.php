<?php
include 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Pizza Gaza</title>

    <link rel="stylesheet" href="assets/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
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

        .navbar .logo span {
            font-size: 22px;
            font-weight: 700;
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

        .about-wrapper {
            max-width: 1050px;
            margin: 36px auto 55px;
            padding: 0 20px;
            font-family: 'Poppins', sans-serif;
        }

        .about-hero {
            background: linear-gradient(120deg, #0d0d0d 0%, #1e1e1e 65%, #3b0d0c 100%);
            color: #ffffff;
            border-radius: 24px;
            padding: 38px 40px;
            margin-bottom: 24px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.14);
        }

        .about-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #e53935;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 20px;
            margin-bottom: 14px;
        }

        .about-hero h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 30px;
            font-weight: 900;
            line-height: 1.25;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .about-hero h1 span {
            color: #e53935;
        }

        .about-hero p {
            font-size: 14px;
            line-height: 1.75;
            color: #e2e8f0;
            max-width: 740px;
            margin: 0;
        }

        .about-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 32px 36px;
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
            margin-bottom: 24px;
        }

        .about-card h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 19px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 12px;
        }

        .about-card p {
            font-size: 14px;
            line-height: 1.8;
            color: #475569;
            margin-bottom: 14px;
        }

        .about-card p:last-child {
            margin-bottom: 0;
        }

        .about-values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-top: 18px;
        }

        .about-value-box {
            background: #fafafa;
            border: 1px solid #f1f5f9;
            border-left: 4px solid #e53935;
            border-radius: 14px;
            padding: 18px;
        }

        .about-value-box h3 {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .about-value-box p {
            font-size: 13px;
            line-height: 1.65;
            color: #64748b;
            margin: 0;
        }

        /* TAMBAHAN CSS: VISI & MISI */
        .about-vm-section {
            margin-top: 26px;
            padding-top: 24px;
            border-top: 1px solid #f1f5f9;
        }

        .about-vm-grid {
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: 18px;
            margin-top: 14px;
        }

        .about-vm-box {
            background: #fff8f8;
            border: 1px solid #fee2e2;
            border-top: 4px solid #e53935;
            border-radius: 14px;
            padding: 20px;
        }

        .about-vm-box h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            font-weight: 800;
            color: #e53935;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .about-vm-box p {
            font-size: 13.5px;
            line-height: 1.7;
            color: #475569;
            margin: 0;
        }

        .about-vm-list {
            margin: 0;
            padding-left: 18px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .about-vm-list li {
            font-size: 13.5px;
            line-height: 1.65;
            color: #475569;
        }

        .about-actions {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-a-red {
            background: #e53935;
            color: #ffffff;
            padding: 10px 22px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .btn-a-red:hover {
            background: #c62828;
        }

        .btn-a-light {
            background: #f1f5f9;
            color: #1e293b;
            padding: 10px 22px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .btn-a-light:hover {
            background: #e2e8f0;
        }

        /* CSS Footer 4 Kolom Pizza Gaza */
        .site-footer {
            background: linear-gradient(135deg, #121212 0%, #241111 100%);
            color: #e2e8f0;
            font-family: 'Poppins', sans-serif;
            margin-top: 50px;
            border-top: 3px solid #e53935;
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
            .navbar {
                padding: 16px 24px;
            }
            .about-hero {
                padding: 26px 22px;
            }
            .about-hero h1 {
                font-size: 22px;
            }
            .about-card {
                padding: 24px 20px;
            }
            .about-vm-grid {
                grid-template-columns: 1fr;
            }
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
    <a href="index.php" class="logo" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
        <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Logo Pizza Gaza" style="height: 40px; width: auto;" onerror="this.style.display='none'">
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

        <?php if (isset($_SESSION['user']) || isset($_SESSION['user_id'])): ?>
            <a href="pesanan.php" class="<?= ($current_page == 'pesanan.php') ? 'active' : ''; ?>">Pesanan Saya</a>
            <a href="profile.php" class="<?= ($current_page == 'profile.php') ? 'active' : ''; ?>">Profile</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="<?= ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a>
        <?php endif; ?>
    </div>
</nav>

<main class="about-wrapper">

    <section class="about-hero">
        <div class="about-badge">Profil Brand</div>
        <h1>TENTANG <span>PIZZA GAZA</span></h1>
        <p>
            Hangat &amp; Lumer Setiap Hari — kami hadir menyajikan pilihan pizza dengan adonan lembut, topping berlimpah, dan layanan pemesanan yang praktis untuk menemani berbagai momen spesial Anda.
        </p>
    </section>

    <section class="about-card">
        <h2>Cerita &amp; Komitmen Kami</h2>
        <p>
            <strong>Pizza Gaza</strong> diracik dengan perhatian pada kualitas bahan, keseimbangan rasa, serta tekstur yang tetap nikmat saat disantap sendiri, bersama keluarga, maupun saat kumpul bersama teman.
        </p>
        <p>
            Melalui website dan dashboard pelanggan ini, kami mempermudah Anda menelusuri menu, mengecek promo spesial, mengelola keranjang, memantau pesanan, hingga menghubungi layanan bantuan secara langsung.
        </p>

        <div class="about-values-grid">
            <div class="about-value-box">
                <h3>Rasa Hangat &amp; Lumer</h3>
                <p>Dipanggang dan disiapkan dengan komposisi pas agar kelezatan topping serta kejunya terasa maksimal.</p>
            </div>
            <div class="about-value-box">
                <h3>Pilihan Variatif</h3>
                <p>Menghadirkan beragam varian rasa dan promo menarik untuk kebutuhan santap santai hingga acara ramai-ramai.</p>
            </div>
            <div class="about-value-box">
                <h3>Pemesanan Praktis</h3>
                <p>Alur pemesanan terintegrasi mulai dari pilih menu, keranjang, status pesanan, hingga bantuan pelanggan.</p>
            </div>
        </div>

        <!-- TAMBAHAN HTML: VISI & MISI -->
        <div class="about-vm-section">
            <h2>Visi &amp; Misi Kami</h2>
            <div class="about-vm-grid">
                <div class="about-vm-box">
                    <h3>Visi</h3>
                    <p>
                        Menjadi brand pizza pilihan utama yang dikenal melalui kelezatan cita rasa hangat dan lumer, kualitas bahan terbaik, serta kemudahan layanan pemesanan digital untuk setiap momen kebersamaan pelanggan.
                    </p>
                </div>
                <div class="about-vm-box">
                    <h3>Misi</h3>
                    <ul class="about-vm-list">
                        <li>Menyajikan pizza berkualitas tinggi dengan adonan lembut, topping melimpah, dan proses pemanggangan yang konsisten.</li>
                        <li>Menghadirkan inovasi varian menu dan penawaran promo menarik yang terjangkau bagi semua kalangan.</li>
                        <li>Memberikan pengalaman pemesanan online yang cepat, transparan, dan responsif terhadap kebutuhan pelanggan.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="about-actions">
            <a href="menu.php" class="btn-a-red">Jelajahi Menu</a>
            <a href="chat.php" class="btn-a-light">Hubungi Bantuan</a>
        </div>

        <!-- LOKASI TOKO / MAPS -->
        <div class="about-vm-section">
            <h2>Lokasi Outlet Kami</h2>
            <p style="margin-bottom: 14px;">
                Kunjungi atau cek titik lokasi outlet kami di <strong>Jl. Al Baidho No. 36, Lubang Buaya, Kec. Cipayung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta</strong>.
            </p>
            <div style="border-radius: 14px; overflow: hidden; border: 1px solid #f1f5f9;">
                <iframe
                    src="https://www.google.com/maps?q=Jl.+Al+Baidho+No.+36,+Lubang+Buaya,+Cipayung,+Jakarta+Timur&output=embed"
                    width="100%"
                    height="280"
                    style="border:0; display:block;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

</main>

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