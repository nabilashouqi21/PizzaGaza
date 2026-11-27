<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Menjalankan query dengan penanganan error agar tidak fatal error jika tabel belum ada
$query = @mysqli_query($conn, "SELECT * FROM promo ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo Menarik - Pizza Gaza</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            gap: 16px;
        }

        .navbar .logo {
            display: flex;
            align-items: center;
            gap: 8px;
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
            font-size: 15px;
            font-weight: 500;
            white-space: nowrap;
            transition: color 0.2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #e53935 !important;
            font-weight: 700;
        }

        /* CONTAINER */
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .page-header h2 {
            font-size: 28px;
            color: #e53935;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #666;
            font-size: 15px;
        }

        /* GRID PROMO */
        .promo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            align-items: stretch;
        }

        .promo-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            border: 1px solid #ffcdd2;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .promo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(229, 57, 53, 0.15);
        }

        /* KOTAK MERAH DISAMAKAN TINGGINYA AGAR SEJAJAR */
        .promo-header {
            background-color: #e53935;
            color: white;
            height: 175px;
            padding: 36px 18px 18px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .promo-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #2e7d32;
            color: white;
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: bold;
            line-height: 1.2;
        }

        .promo-header h3 {
            font-size: 17px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 8px;
        }

        .promo-header .diskon {
            font-size: 26px;
            font-weight: 800;
            line-height: 1.2;
        }

        .promo-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .promo-desc {
            font-size: 14px;
            color: #555;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .voucher-box {
            background-color: #f9fafb;
            border: 2px dashed #e53935;
            border-radius: 8px;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .voucher-code {
            font-weight: bold;
            font-size: 16px;
            color: #333;
            letter-spacing: 1px;
        }

        .btn-copy {
            background-color: #2e7d32;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-copy:hover {
            background-color: #1b5e20;
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            background: white;
            border-radius: 12px;
            color: #777;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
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

        @media (max-width: 520px) {
            .footer-container {
                grid-template-columns: 1fr;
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
        <div class="page-header">
            <h2>🔥 Promo Spesial Hari Ini</h2>
            <p>Gunakan kode voucher di bawah ini saat checkout untuk mendapatkan potongan harga spesial!</p>
        </div>

        <div class="promo-grid">
            <?php if ($query && mysqli_num_rows($query) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($query)): ?>
                    <div class="promo-card">
                        <div class="promo-header">
                            <span class="promo-badge">AKTIF</span>
                            <h3><?= htmlspecialchars($row['nama_promo'] ?? 'Promo Spesial'); ?></h3>
                            <div class="diskon">DISKON <?= htmlspecialchars($row['diskon'] ?? '0'); ?>%</div>
                        </div>
                        <div class="promo-body">
                            <p class="promo-desc">
                                <?= htmlspecialchars($row['deskripsi'] ?? 'Nikmati potongan harga spesial untuk pembelian menu favoritmu di Pizza Gaza.'); ?>
                            </p>
                            <div class="voucher-box">
                                <span class="voucher-code" id="code-<?= $row['id']; ?>"><?= htmlspecialchars($row['kode_promo'] ?? 'GAZA2026'); ?></span>
                                <button class="btn-copy" onclick="copyVoucher('code-<?= $row['id']; ?>')">
                                    <i class="fa-regular fa-copy"></i> Salin
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <!-- Dummy Promo (Ditampilkan jika database promo belum diisi) -->
                <div class="promo-card">
                    <div class="promo-header">
                        <span class="promo-badge">SPESIAL</span>
                        <h3>Promo Hemat Pelanggan</h3>
                        <div class="diskon">DISKON 20%</div>
                    </div>
                    <div class="promo-body">
                        <p class="promo-desc">Dapatkan potongan harga 20% untuk semua pembelian varian Pizza Gaza.</p>
                        <div class="voucher-box">
                            <span class="voucher-code" id="code-1">PIZZAGAZA20</span>
                            <button class="btn-copy" onclick="copyVoucher('code-1')">
                                <i class="fa-regular fa-copy"></i> Salin
                            </button>
                        </div>
                    </div>
                </div>

                <div class="promo-card">
                    <div class="promo-header">
                        <span class="promo-badge">TERBATAS</span>
                        <h3>Promo Pengguna Baru</h3>
                        <div class="diskon">POTONGAN Rp 15.000</div>
                    </div>
                    <div class="promo-body">
                        <p class="promo-desc">Khusus transaksi pertama pelanggan setia Pizza Gaza. Tanpa minimal pembelian.</p>
                        <div class="voucher-box">
                            <span class="voucher-code" id="code-2">HEMAT15K</span>
                            <button class="btn-copy" onclick="copyVoucher('code-2')">
                                <i class="fa-regular fa-copy"></i> Salin
                            </button>
                        </div>
                    </div>
                </div>

                <div class="promo-card">
                    <div class="promo-header">
                        <span class="promo-badge">TANGGAL KEMBAR</span>
                        <h3>Promo Tanggal Kembar</h3>
                        <div class="diskon">DISKON 25%</div>
                    </div>
                    <div class="promo-body">
                        <p class="promo-desc">Spesial tanggal kembar! Nikmati potongan 25% untuk pembelian pizza favoritmu.</p>
                        <div class="voucher-box">
                            <span class="voucher-code" id="code-3">GAZAKEMBAR</span>
                            <button class="btn-copy" onclick="copyVoucher('code-3')">
                                <i class="fa-regular fa-copy"></i> Salin
                            </button>
                        </div>
                    </div>
                </div>

                <div class="promo-card">
                    <div class="promo-header">
                        <span class="promo-badge">ANNIVERSARY</span>
                        <h3>Promo Ulang Tahun Pizza Gaza</h3>
                        <div class="diskon">POTONGAN Rp 25.000</div>
                    </div>
                    <div class="promo-body">
                        <p class="promo-desc">Rayakan ulang tahun Pizza Gaza dengan potongan spesial Rp 25.000 saat checkout.</p>
                        <div class="voucher-box">
                            <span class="voucher-code" id="code-4">BDAYGAZA</span>
                            <button class="btn-copy" onclick="copyVoucher('code-4')">
                                <i class="fa-regular fa-copy"></i> Salin
                            </button>
                        </div>
                    </div>
                </div>

                <div class="promo-card">
                    <div class="promo-header">
                        <span class="promo-badge">PAYDAY</span>
                        <h3>Promo Gajian Spesial</h3>
                        <div class="diskon">POTONGAN Rp 20.000</div>
                    </div>
                    <div class="promo-body">
                        <p class="promo-desc">Rayakan waktu gajian dengan potongan spesial Rp 20.000 untuk menu favorit pilihanmu.</p>
                        <div class="voucher-box">
                            <span class="voucher-code" id="code-5">GAJIANGAZA</span>
                            <button class="btn-copy" onclick="copyVoucher('code-5')">
                                <i class="fa-regular fa-copy"></i> Salin
                            </button>
                        </div>
                    </div>
                </div>

                <div class="promo-card">
                    <div class="promo-header">
                        <span class="promo-badge">DUO</span>
                        <h3>Promo Paket Berdua</h3>
                        <div class="diskon">DISKON 15%</div>
                    </div>
                    <div class="promo-body">
                        <p class="promo-desc">Lebih hemat untuk santap berdua dengan potongan 15% untuk pembelian paket pilihan.</p>
                        <div class="voucher-box">
                            <span class="voucher-code" id="code-6">DUOGAZA</span>
                            <button class="btn-copy" onclick="copyVoucher('code-6')">
                                <i class="fa-regular fa-copy"></i> Salin
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function copyVoucher(elementId) {
            const codeText = document.getElementById(elementId).innerText;
            navigator.clipboard.writeText(codeText).then(() => {
                alert('Kode voucher "' + codeText + '" berhasil disalin!');
            }).catch(err => {
                console.error('Gagal menyalin: ', err);
            });
        }
    </script>
</body>

</html>