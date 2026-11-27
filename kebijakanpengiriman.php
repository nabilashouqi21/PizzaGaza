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
    <title>Kebijakan Pengiriman - Pizza Gaza</title>

    <link rel="stylesheet" href="assets/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .nav-menu a.active { color: #e53935 !important; font-weight: 700; }
        .policy-wrapper { max-width: 1050px; margin: 36px auto 55px; padding: 0 20px; font-family: 'Poppins', sans-serif; }
        .policy-hero { background: linear-gradient(120deg, #0d0d0d 0%, #1e1e1e 65%, #3b0d0c 100%); color: #ffffff; border-radius: 24px; padding: 36px 40px; margin-bottom: 24px; box-shadow: 0 14px 32px rgba(0, 0, 0, 0.14); }
        .policy-badge { display: inline-flex; align-items: center; gap: 8px; background: #e53935; color: #ffffff; font-size: 11px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; padding: 6px 14px; border-radius: 20px; margin-bottom: 14px; }
        .policy-hero h1 { font-family: 'Montserrat', sans-serif; font-size: 30px; font-weight: 900; line-height: 1.25; margin-bottom: 10px; text-transform: uppercase; }
        .policy-hero h1 span { color: #e53935; }
        .policy-hero p { font-size: 14px; line-height: 1.75; color: #e2e8f0; max-width: 740px; margin: 0; }
        .policy-card { background: #ffffff; border-radius: 20px; padding: 32px 36px; box-shadow: 0 10px 26px rgba(0, 0, 0, 0.06); border: 1px solid #f0f0f0; }
        .policy-section { padding-bottom: 20px; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; }
        .policy-section:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .policy-section h2 { font-family: 'Montserrat', sans-serif; font-size: 17px; font-weight: 800; color: #1e293b; margin-bottom: 10px; }
        .policy-section p, .policy-list li { font-size: 13.5px; line-height: 1.75; color: #475569; }
        .policy-list { list-style: none; padding: 0; margin: 8px 0 0; display: flex; flex-direction: column; gap: 8px; }
        .policy-list li { padding-left: 18px; position: relative; }
        .policy-list li::before { content: "▪"; color: #e53935; font-weight: bold; position: absolute; left: 0; top: 0; }
        .policy-actions { margin-top: 24px; padding-top: 18px; border-top: 1px solid #f1f5f9; display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-p-red { background: #e53935; color: #ffffff; padding: 10px 22px; border-radius: 25px; font-size: 13px; font-weight: 600; text-decoration: none; }
        .btn-p-light { background: #f1f5f9; color: #1e293b; padding: 10px 22px; border-radius: 25px; font-size: 13px; font-weight: 600; text-decoration: none; }

        .site-footer { background: linear-gradient(135deg, #121212 0%, #241111 100%); color: #e2e8f0; font-family: 'Poppins', sans-serif; margin-top: 50px; border-top: 3px solid #e53935; }
        .footer-container { max-width: 1050px; margin: 0 auto; padding: 42px 20px 28px; display: grid; grid-template-columns: 1.4fr 1fr 1.2fr 1.2fr; gap: 28px; }
        .footer-brand-name { font-family: 'Montserrat', sans-serif; font-size: 20px; font-weight: 900; color: #ffffff; display: flex; align-items: center; gap: 8px; margin-bottom: 6px; }
        .footer-tagline { font-size: 12.5px; font-weight: 600; color: #fca5a5; margin-bottom: 8px; }
        .footer-desc { font-size: 12.5px; line-height: 1.65; color: #cbd5e1; margin: 0; }
        .footer-col h4 { font-size: 14px; font-weight: 700; color: #ffffff; margin-bottom: 14px; }
        .footer-links, .footer-contact-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 9px; font-size: 12.5px; color: #cbd5e1; }
        .footer-links a, .footer-contact-list a { color: #cbd5e1; text-decoration: none; font-size: 13px; }
        .footer-links a:hover, .footer-contact-list a:hover { color: #ffffff; text-decoration: underline; }
        .footer-bottom { max-width: 1050px; margin: 0 auto; padding: 16px 20px 24px; border-top: 1px solid rgba(255, 255, 255, 0.12); text-align: center; font-size: 12px; color: #94a3b8; }
        @media (max-width: 820px) { .footer-container { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 768px) { .policy-hero { padding: 26px 22px; } .policy-hero h1 { font-size: 22px; } .policy-card { padding: 24px 20px; } }
        @media (max-width: 520px) { .footer-container { grid-template-columns: 1fr; } }
    </style>
</head>

<body>

<nav class="navbar">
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

<main class="policy-wrapper">
    <section class="policy-hero">
        <div class="policy-badge">Bantuan &amp; Kebijakan</div>
        <h1>KEBIJAKAN <span>PENGIRIMAN</span></h1>
        <p>Ketentuan proses pengantaran pesanan, kelengkapan alamat tujuan, dan pemantauan status pesanan pada layanan Pizza Gaza.</p>
    </section>

    <section class="policy-card">
        <div class="policy-section">
            <h2>1. Proses &amp; Estimasi Pengiriman</h2>
            <ul class="policy-list">
                <li>Pesanan disiapkan dan diproses sesuai antrean setelah transaksi terkonfirmasi.</li>
                <li>Estimasi waktu tiba bergantung pada jarak lokasi pengantaran, kepadatan antrean, kondisi jalan, dan cuaca.</li>
            </ul>
        </div>

        <div class="policy-section">
            <h2>2. Alamat &amp; Kontak Penerima</h2>
            <ul class="policy-list">
                <li>Pastikan alamat lengkap, patokan lokasi, serta nomor telepon aktif sudah benar sebelum melakukan pemesanan.</li>
                <li>Keterlambatan atau kendala pengantaran akibat alamat kurang lengkap atau penerima sulit dihubungi berada di luar tanggung jawab pengantaran.</li>
            </ul>
        </div>

        <div class="policy-section">
            <h2>3. Pemantauan Status &amp; Bantuan</h2>
            <p>
                Anda dapat memantau status pesanan melalui menu <strong>Pesanan Saya</strong> atau menghubungi tim kami lewat menu <strong>Bantuan</strong> bila memerlukan pendampingan.
            </p>
        </div>

        <div class="policy-actions">
            <a href="pesanan.php" class="btn-p-red">Cek Pesanan Saya</a>
            <a href="chat.php" class="btn-p-light">Hubungi Bantuan</a>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="footer-container">
        <div>
            <div class="footer-brand-name">🍕 Pizza Gaza</div>
            <div class="footer-tagline">Hangat &amp; Lumer Setiap Hari</div>
            <p class="footer-desc">Nikmati kelezatan pizza hangat dengan topping pilihan untuk setiap momen spesialmu.</p>
        </div>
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
        <div class="footer-col">
            <h4>Bantuan &amp; Kebijakan</h4>
            <ul class="footer-links">
                <li><a href="syaratketentuan.php">Syarat &amp; Ketentuan</a></li>
                <li><a href="kebijakanprivasi.php">Kebijakan Privasi</a></li>
                <li><a href="kebijakanpengiriman.php">Kebijakan Pengiriman</a></li>
                <li><a href="kebijakanpembatalan.php">Kebijakan Pembatalan</a></li>
            </ul>
        </div>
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
    <div class="footer-bottom">© <?= date('Y'); ?> Pizza Gaza. All Rights Reserved.</div>
</footer>

</body>
</html>