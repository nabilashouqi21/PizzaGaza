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
    <title>Syarat &amp; Ketentuan - Pizza Gaza</title>

    <link rel="stylesheet" href="assets/style.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #fdf8f5;
            color: #333;
            margin: 0;
        }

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

        .terms-wrapper {
            max-width: 1050px;
            margin: 36px auto 55px;
            padding: 0 20px;
            font-family: 'Poppins', sans-serif;
        }

        .terms-hero {
            background: linear-gradient(120deg, #0d0d0d 0%, #1e1e1e 65%, #3b0d0c 100%);
            color: #ffffff;
            border-radius: 24px;
            padding: 36px 40px;
            margin-bottom: 24px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.14);
        }

        .terms-badge {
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

        .terms-hero h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 30px;
            font-weight: 900;
            line-height: 1.25;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .terms-hero h1 span {
            color: #e53935;
        }

        .terms-hero p {
            font-size: 14px;
            line-height: 1.75;
            color: #e2e8f0;
            max-width: 740px;
            margin: 0;
        }

        .terms-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 32px 36px;
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
        }

        .terms-updated {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 5px 12px;
            border-radius: 12px;
            margin-bottom: 22px;
        }

        .terms-section {
            padding-bottom: 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid #f1f5f9;
        }

        .terms-section:last-of-type {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .terms-section h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 17px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .terms-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #ffebee;
            color: #e53935;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .terms-section p {
            font-size: 13.5px;
            line-height: 1.8;
            color: #475569;
            margin-bottom: 10px;
        }

        .terms-section p:last-child {
            margin-bottom: 0;
        }

        .terms-list {
            list-style: none;
            padding: 0;
            margin: 8px 0 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .terms-list li {
            font-size: 13.5px;
            line-height: 1.7;
            color: #475569;
            padding-left: 18px;
            position: relative;
        }

        .terms-list li::before {
            content: "▪";
            color: #e53935;
            font-weight: bold;
            position: absolute;
            left: 0;
            top: 0;
        }

        /* Langkah Panduan Pemesanan */
        .order-steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-top: 12px;
        }

        .order-step-box {
            background: #fafafa;
            border: 1px solid #f1f5f9;
            border-left: 4px solid #e53935;
            border-radius: 12px;
            padding: 15px 16px;
        }

        .order-step-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            color: #e53935;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 4px;
        }

        .order-step-box h3 {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .order-step-box p {
            font-size: 12.5px;
            line-height: 1.6;
            color: #64748b;
            margin: 0;
        }

        .terms-actions {
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-terms-primary {
            background: #e53935;
            color: #ffffff;
            padding: 10px 22px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .btn-terms-primary:hover {
            background: #c62828;
        }

        .btn-terms-secondary {
            background: #f1f5f9;
            color: #1e293b;
            padding: 10px 22px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .btn-terms-secondary:hover {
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
            .terms-hero {
                padding: 26px 22px;
            }
            .terms-hero h1 {
                font-size: 22px;
            }
            .terms-card {
                padding: 24px 20px;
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

        <?php if (isset($_SESSION['user']) || isset($_SESSION['user_id']) || isset($_SESSION['id_user'])): ?>
            <a href="pesanan.php" class="<?= ($current_page == 'pesanan.php') ? 'active' : ''; ?>">Pesanan Saya</a>
            <a href="profile.php" class="<?= ($current_page == 'profile.php') ? 'active' : ''; ?>">Profile</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="<?= ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a>
        <?php endif; ?>
    </div>
</nav>

<main class="terms-wrapper">

    <section class="terms-hero">
        <div class="terms-badge">Informasi Layanan</div>
        <h1>SYARAT &amp; <span>KETENTUAN</span></h1>
        <p>
            Ketentuan penggunaan layanan web Pizza Gaza untuk pemesanan menu, penggunaan promo, pengelolaan akun pelanggan, serta layanan bantuan.
        </p>
    </section>

    <section class="terms-card">
        <span class="terms-updated">Terakhir diperbarui: <?= date('d M Y'); ?></span>

        <div class="terms-section">
            <h2><span class="terms-num">1</span> Ketentuan Umum</h2>
            <p>
                Dengan mengakses dan menggunakan situs maupun dashboard pelanggan Pizza Gaza, Anda menyetujui untuk mematuhi seluruh syarat dan ketentuan yang berlaku.
            </p>
            <ul class="terms-list">
                <li>Pelanggan wajib memberikan informasi yang akurat saat mendaftar akun, mengisi alamat pengiriman, atau melakukan pemesanan.</li>
                <li>Ketersediaan menu dan jumlah stok dapat berubah sewaktu-waktu sesuai kondisi operasional harian.</li>
            </ul>
        </div>

        <div class="terms-section">
            <h2><span class="terms-num">2</span> Pemesanan, Harga &amp; Promo</h2>
            <ul class="terms-list">
                <li>Harga menu yang tercantum pada halaman produk berlaku sesuai informasi yang tampil saat transaksi dilakukan.</li>
                <li>Promo atau potongan harga mengikuti syarat, periode, dan ketentuan masing-masing penawaran yang sedang aktif.</li>
                <li>Pesanan yang telah masuk akan diproses sesuai antrean dan status dapat dipantau melalui menu <strong>Pesanan Saya</strong>.</li>
            </ul>
        </div>

        <div class="terms-section">
            <h2><span class="terms-num">3</span> Panduan Pemesanan</h2>
            <p>
                Ikuti langkah praktis berikut untuk memesan pizza favorit Anda melalui layanan web Pizza Gaza:
            </p>
            <div class="order-steps-grid">
                <div class="order-step-box">
                    <span class="order-step-tag">Langkah 1</span>
                    <h3>Pilih Menu &amp; Promo</h3>
                    <p>Buka halaman Menu atau Promo, cek stok yang tersedia, lalu pilih pizza yang diinginkan.</p>
                </div>
                <div class="order-step-box">
                    <span class="order-step-tag">Langkah 2</span>
                    <h3>Atur Keranjang</h3>
                    <p>Periksa jumlah pesanan di menu Keranjang dan pastikan detail produk sudah sesuai.</p>
                </div>
                <div class="order-step-box">
                    <span class="order-step-tag">Langkah 3</span>
                    <h3>Konfirmasi &amp; Bayar</h3>
                    <p>Masuk ke akun jika diperlukan, lengkapi data pengiriman, lalu selesaikan pemesanan.</p>
                </div>
                <div class="order-step-box">
                    <span class="order-step-tag">Langkah 4</span>
                    <h3>Pantau Pesanan</h3>
                    <p>Cek status pesanan di Pesanan Saya atau hubungi Bantuan jika butuh pendampingan.</p>
                </div>
            </div>
        </div>

        <div class="terms-section">
            <h2><span class="terms-num">4</span> Akun Pelanggan &amp; Penggunaan Wajar</h2>
            <ul class="terms-list">
                <li>Pelanggan bertanggung jawab menjaga kerahasiaan informasi login akun masing-masing.</li>
                <li>Dilarang menggunakan layanan, keranjang belanja, atau fitur chat bantuan untuk tindakan yang mengganggu operasional maupun merugikan pihak lain.</li>
            </ul>
        </div>

        <div class="terms-section">
            <h2><span class="terms-num">5</span> Pengaduan &amp; Bantuan</h2>
            <p>
                Jika terjadi kendala pada pesanan, informasi produk, atau penggunaan akun, silakan hubungi tim kami melalui halaman <strong>Bantuan</strong> atau kontak resmi yang tercantum di bagian bawah halaman.
            </p>
            <p>
                Pizza Gaza berhak memperbarui isi Syarat &amp; Ketentuan ini sewaktu-waktu agar selaras dengan kebutuhan layanan.
            </p>
        </div>

        <div class="terms-actions">
            <a href="menu.php" class="btn-terms-primary">Mulai Pesan Menu</a>
            <a href="chat.php" class="btn-terms-secondary">Hubungi Bantuan</a>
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
                <li><a href="menu.php">Menu Pizza</a></li>
                <li><a href="promo.php">Promo Spesial</a></li>
            </ul>
        </div>

        <!-- Kolom 3: Bantuan & Kebijakan -->
        <div class="footer-col">
            <h4>Bantuan &amp; Kebijakan</h4>
            <ul class="footer-links">
                <li><a href="syaratketentuan.php">Syarat &amp; Ketentuan</a></li>
                <li><a href="kebijakan-privasi.php">Kebijakan Privasi</a></li>
                <li><a href="kebijakan-pengiriman.php">Kebijakan Pengiriman</a></li>
                <li><a href="kebijakan-pembatalan.php">Kebijakan Pembatalan</a></li>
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