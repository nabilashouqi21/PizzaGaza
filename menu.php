<?php
// 1. Sertakan file koneksi database
include 'config.php';

// 2. Cek session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['wishlist_pizza_gaza']) || !is_array($_SESSION['wishlist_pizza_gaza'])) {
    $_SESSION['wishlist_pizza_gaza'] = [];
}

// 3. Ambil kata kunci pencarian dari URL
$keyword = isset($_GET['cari']) ? trim($_GET['cari']) : '';

// 4. Query data menu pizza dari database
if (!empty($keyword)) {
    $searchTerm = "%{$keyword}%";
    $query = "SELECT * FROM menu WHERE nama_menu LIKE '$searchTerm' OR nama LIKE '$searchTerm' OR deskripsi LIKE '$searchTerm' ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        $result = mysqli_query($conn, "SELECT * FROM menu WHERE nama LIKE '$searchTerm' ORDER BY id DESC");
    }
} else {
    $result = mysqli_query($conn, "SELECT * FROM menu ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Pizza - Pizza Gaza</title>
    <!-- FontAwesome Icon untuk ikon pencarian -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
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
            padding: 20px 80px;
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            gap: 20px;
        }

        .navbar .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 23px;
            font-weight: bold;
            color: #d32f2f;
            text-decoration: none;
            white-space: nowrap;
        }

        .navbar .nav-links {
            display: flex;
            gap: 22px;
            list-style: none;
            align-items: center;
            flex-wrap: wrap;
        }

        .navbar .nav-links a {
            text-decoration: none;
            color: #444;
            font-size: 15px;
            font-weight: 500;
            white-space: nowrap;
            transition: color 0.3s;
        }

        .navbar .nav-links a:hover,
        .navbar .nav-links a.active {
            color: #d32f2f !important;
            font-weight: 700;
        }

        /* CONTAINER UTAMA */
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* JUDUL HALAMAN */
        .page-title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #222;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* SEARCH BAR */
        .search-container {
            display: flex;
            justify-content: center;
            margin-bottom: 35px;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 30px;
            padding: 6px 8px 6px 20px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
        }

        .search-box:focus-within {
            border-color: #d32f2f;
            box-shadow: 0 4px 15px rgba(211, 47, 47, 0.15);
        }

        .search-box i {
            color: #888;
            margin-right: 10px;
            font-size: 16px;
        }

        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 14px;
            background: transparent;
        }

        .search-box button {
            background-color: #d32f2f;
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .search-box button:hover {
            background-color: #b71c1c;
        }

        /* GRID PIZZA */
        .pizza-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        @media (max-width: 900px) {
            .pizza-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .navbar {
                padding: 18px 30px;
            }
        }

        @media (max-width: 600px) {
            .pizza-grid {
                grid-template-columns: 1fr;
            }
        }

        .pizza-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
        }

        .pizza-img-wrapper {
            background-color: #000000;
            height: 220px;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .pizza-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .pizza-info {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .pizza-title {
            font-size: 18px;
            font-weight: bold;
            color: #222;
            margin-bottom: 8px;
        }

        .pizza-desc {
            font-size: 13px;
            color: #777;
            line-height: 1.4;
            margin-bottom: 12px;
            flex-grow: 1;
        }

        .pizza-price {
            font-size: 16px;
            font-weight: bold;
            color: #d32f2f;
            margin-bottom: 10px;
        }

        .pizza-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-detail {
            flex: 1;
            background-color: #d32f2f;
            color: white;
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            transition: background 0.3s;
        }

        .btn-detail:hover {
            background-color: #b71c1c;
        }

        .btn-wishlist {
            width: 40px;
            height: 40px;
            background-color: #fff5f5;
            color: #d32f2f;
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

        .btn-wishlist:hover,
        .btn-wishlist.saved {
            background-color: #d32f2f;
            color: #ffffff;
            border-color: #d32f2f;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px 20px;
            background: #ffffff;
            border-radius: 12px;
            color: #666;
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
            <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Logo Pizza Gaza" style="height: 40px; width: auto;" onerror="this.style.display='none'">
            <span>Pizza Gaza</span>
        </a>
        <ul class="nav-links">
            <li><a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a></li>
            <li><a href="menu.php" class="<?= ($current_page == 'menu.php') ? 'active' : ''; ?>">Menu</a></li>
            <li><a href="promo.php" class="<?= ($current_page == 'promo.php') ? 'active' : ''; ?>">Promo</a></li>
            <li><a href="tentangkami.php" class="<?= ($current_page == 'tentangkami.php') ? 'active' : ''; ?>">Tentang Kami</a></li>
            <li><a href="blog.php" class="<?= ($current_page == 'blog.php') ? 'active' : ''; ?>">Blog</a></li>
            <li><a href="wishlist.php" class="<?= ($current_page == 'wishlist.php') ? 'active' : ''; ?>">Wishlist</a></li>
            <li><a href="syaratketentuan.php" class="<?= ($current_page == 'syaratketentuan.php') ? 'active' : ''; ?>">Syarat &amp; Ketentuan</a></li>
            <li><a href="cart.php" class="<?= ($current_page == 'cart.php' || $current_page == 'keranjang.php') ? 'active' : ''; ?>">Keranjang</a></li>
            <li><a href="chat.php" class="<?= ($current_page == 'chat.php' || $current_page == 'bantuan.php') ? 'active' : ''; ?>">Bantuan</a></li>

            <?php if (isset($_SESSION['user']) || isset($_SESSION['user_id']) || isset($_SESSION['id_user'])): ?>
                <li><a href="pesanan.php" class="<?= ($current_page == 'pesanan.php') ? 'active' : ''; ?>">Pesanan Saya</a></li>
                <li><a href="profile.php" class="<?= ($current_page == 'profile.php') ? 'active' : ''; ?>">Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="<?= ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- CONTENT UTAMA -->
    <div class="container">
        
        <!-- JUDUL HALAMAN -->
        <h2 class="page-title">
             Semua Menu Pizza
        </h2>

        <!-- FORM PENCARIAN (SEARCH BAR) -->
        <div class="search-container">
            <form action="" method="GET" class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="cari" placeholder="Cari pizza favoritmu..." value="<?= htmlspecialchars($keyword) ?>">
                <button type="submit">Cari</button>
            </form>
        </div>

        <!-- DAFTAR PIZZA GRID -->
        <div class="pizza-grid">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): 
                    $nama_pizza = $row['nama_menu'] ?? $row['nama'] ?? $row['nama_pizza'] ?? 'Menu Pizza';
                    $deskripsi  = $row['deskripsi'] ?? '';
                    $harga      = $row['harga'] ?? 0;
                    $gambar     = $row['foto'] ?? $row['gambar'] ?? $row['image'] ?? 'default.jpg';
                    $id_menu    = intval($row['id'] ?? $row['id_menu'] ?? 0);
                    $stok       = intval($row['stok'] ?? 0);
                    $is_wishlisted = in_array($id_menu, $_SESSION['wishlist_pizza_gaza'], true);
                ?>
                    <div class="pizza-card">
                        <div class="pizza-img-wrapper">
                            <img src="assets/img/<?= htmlspecialchars($gambar); ?>" 
                                 alt="<?= htmlspecialchars($nama_pizza); ?>"
                                 onerror="this.onerror=null; this.src='https://via.placeholder.com/300x220?text=Pizza';">
                        </div>
                        <div class="pizza-info">
                            <h3 class="pizza-title"><?= htmlspecialchars($nama_pizza); ?></h3>
                            <p class="pizza-desc"><?= htmlspecialchars($deskripsi); ?></p>
                            <div class="pizza-price">Rp <?= number_format($harga, 0, ',', '.'); ?></div>
                            
                            <!-- INDIKATOR STOK -->
                            <div style="margin-bottom: 12px; font-size: 13px; font-weight: 600;">
                                <?php if ($stok > 0): ?>
                                    <span style="color: #2e7d32; background: #e8f5e9; padding: 4px 10px; border-radius: 12px; display: inline-block;">
                                        📦 Stok: <?= $stok; ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #c62828; background: #ffebee; padding: 4px 10px; border-radius: 12px; display: inline-block;">
                                        ❌ Stok Habis
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="pizza-actions">
                                <a href="detail.php?id=<?= $id_menu; ?>" class="btn-detail">Lihat Detail</a>

                                <!-- Ikon Love saja -->
                                <form method="POST" action="wishlist.php" style="margin: 0;">
                                    <input type="hidden" name="wishlist_action" value="add">
                                    <input type="hidden" name="id" value="<?= $id_menu; ?>">
                                    <button
                                        type="submit"
                                        class="btn-wishlist <?= $is_wishlisted ? 'saved' : ''; ?>"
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
            <?php else: ?>
                <div class="empty-state">
                    <p>Pizza dengan kata kunci "<strong><?= htmlspecialchars($keyword) ?></strong>" tidak ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>



</body>
</html>