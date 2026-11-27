<?php
include 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION['wishlist_pizza_gaza']) || !is_array($_SESSION['wishlist_pizza_gaza'])) {
    $_SESSION['wishlist_pizza_gaza'] = [];
}

$wishlist_notice = '';

// Tambah / hapus / kosongkan item wishlist via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wishlist_action'])) {
    $action  = $_POST['wishlist_action'];
    $menu_id = intval($_POST['id'] ?? 0);

    if ($action === 'add' && $menu_id > 0) {
        $cek = mysqli_query($conn, "SELECT id FROM menu WHERE id = $menu_id LIMIT 1");
        if ($cek && mysqli_num_rows($cek) > 0) {
            if (!in_array($menu_id, $_SESSION['wishlist_pizza_gaza'], true)) {
                $_SESSION['wishlist_pizza_gaza'][] = $menu_id;
                $wishlist_notice = 'Menu berhasil ditambahkan ke Wishlist.';
            } else {
                $wishlist_notice = 'Menu ini sudah ada di Wishlist Anda.';
            }
        }
    } elseif ($action === 'remove' && $menu_id > 0) {
        $_SESSION['wishlist_pizza_gaza'] = array_values(array_filter(
            $_SESSION['wishlist_pizza_gaza'],
            fn($item_id) => intval($item_id) !== $menu_id
        ));
        $wishlist_notice = 'Menu dihapus dari Wishlist.';
    } elseif ($action === 'clear') {
        $_SESSION['wishlist_pizza_gaza'] = [];
        $wishlist_notice = 'Semua item Wishlist telah dikosongkan.';
    }
}

// Ambil data menu yang tersimpan di wishlist
$wishlist_items = [];
$ids = array_values(array_unique(array_map('intval', $_SESSION['wishlist_pizza_gaza'])));
$ids = array_filter($ids, fn($id) => $id > 0);

if (!empty($ids)) {
    $id_list = implode(',', $ids);
    $res_wishlist = mysqli_query($conn, "SELECT * FROM menu WHERE id IN ($id_list) ORDER BY id DESC");
    if ($res_wishlist) {
        while ($row = mysqli_fetch_assoc($res_wishlist)) {
            $wishlist_items[] = $row;
        }
    }
}

function format_rupiah_wishlist($angka) {
    if (function_exists('rupiah')) {
        return rupiah($angka);
    }
    return 'Rp ' . number_format(intval($angka), 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist - Pizza Gaza</title>

    <link rel="stylesheet" href="assets/style.css">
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

        .wishlist-wrapper {
            max-width: 1050px;
            margin: 36px auto 55px;
            padding: 0 20px;
            font-family: 'Poppins', sans-serif;
        }

        .wishlist-hero {
            background: linear-gradient(120deg, #0d0d0d 0%, #1e1e1e 65%, #3b0d0c 100%);
            color: #ffffff;
            border-radius: 24px;
            padding: 34px 38px;
            margin-bottom: 24px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.14);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
        }

        .wishlist-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e53935;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            padding: 5px 13px;
            border-radius: 20px;
            margin-bottom: 10px;
        }

        .wishlist-hero h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            font-weight: 900;
            margin: 0 0 8px;
            text-transform: uppercase;
        }

        .wishlist-hero h1 span {
            color: #e53935;
        }

        .wishlist-hero p {
            font-size: 13.5px;
            color: #e2e8f0;
            margin: 0;
            max-width: 620px;
        }

        .wishlist-count-pill {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 12px 18px;
            border-radius: 16px;
            text-align: center;
            min-width: 120px;
        }

        .wishlist-count-num {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 900;
            color: #fca5a5;
            line-height: 1.1;
        }

        .wishlist-count-label {
            font-size: 12px;
            color: #cbd5e1;
        }

        .wishlist-notice {
            background: #e8f5e9;
            color: #1b5e20;
            border: 1px solid #a5d6a7;
            border-radius: 14px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .wishlist-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .wishlist-toolbar h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 19px;
            font-weight: 800;
            color: #1e293b;
            margin: 0;
        }

        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 22px;
        }

        .wl-card {
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.06);
            border: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
        }

        .wl-thumb {
            width: 100%;
            height: 190px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .wl-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .wl-body {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
            gap: 10px;
        }

        .wl-title {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .wl-desc {
            font-size: 13px;
            line-height: 1.6;
            color: #64748b;
            margin: 0;
            flex: 1;
        }

        .wl-price {
            font-size: 16px;
            font-weight: 700;
            color: #e53935;
        }

        .wl-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            padding-top: 8px;
            border-top: 1px solid #f1f5f9;
        }

        .btn-wl-red {
            background: #e53935;
            color: #ffffff;
            border: none;
            border-radius: 20px;
            padding: 8px 15px;
            font-size: 12.5px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 1;
        }

        .btn-wl-red:hover {
            background: #c62828;
        }

        .btn-wl-light {
            background: #f1f5f9;
            color: #1e293b;
            border: none;
            border-radius: 20px;
            padding: 8px 14px;
            font-size: 12.5px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-wl-light:hover {
            background: #e2e8f0;
        }

        .wl-empty {
            background: #ffffff;
            border-radius: 20px;
            padding: 44px 24px;
            text-align: center;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
        }

        .wl-empty h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 19px;
            font-weight: 800;
            color: #1e293b;
            margin: 0 0 8px;
        }

        .wl-empty p {
            font-size: 13.5px;
            color: #64748b;
            margin: 0 0 20px;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 16px 24px;
            }
            .wishlist-hero {
                padding: 26px 22px;
            }
            .wishlist-hero h1 {
                font-size: 22px;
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

<main class="wishlist-wrapper">
    <section class="wishlist-hero">
        <div>
            <div class="wishlist-badge">♡ Daftar Favorit</div>
            <h1>WISHLIST <span>PIZZA GAZA</span></h1>
            <p>Simpan pizza pilihanmu terlebih dahulu agar mudah dipesan kapan saja saat ingin santap hangat &amp; lumer.</p>
        </div>

        <div class="wishlist-count-pill">
            <div class="wishlist-count-num"><?= count($wishlist_items); ?></div>
            <div class="wishlist-count-label">Menu Tersimpan</div>
        </div>
    </section>

    <?php if ($wishlist_notice !== ''): ?>
        <div class="wishlist-notice">
            <span><?= htmlspecialchars($wishlist_notice); ?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($wishlist_items)): ?>
        <div class="wishlist-toolbar">
            <h2>Menu di Wishlist Kamu</h2>
            <form method="POST" action="wishlist.php" style="margin: 0;">
                <input type="hidden" name="wishlist_action" value="clear">
                <button type="submit" class="btn-wl-light">Kosongkan Wishlist</button>
            </form>
        </div>

        <div class="wishlist-grid">
            <?php foreach ($wishlist_items as $item): ?>
                <?php
                $gambar      = trim($item['gambar'] ?? '');
                $gambar_url  = "assets/img/" . $gambar;
                $gambar_file = __DIR__ . "/assets/img/" . $gambar;
                ?>
                <div class="wl-card">
                    <div class="wl-thumb">
                        <?php if ($gambar !== '' && file_exists($gambar_file)): ?>
                            <img src="<?= htmlspecialchars($gambar_url); ?>" alt="<?= htmlspecialchars($item['nama']); ?>">
                        <?php else: ?>
                            <div style="font-size: 64px;">🍕</div>
                        <?php endif; ?>
                    </div>

                    <div class="wl-body">
                        <h3 class="wl-title"><?= htmlspecialchars($item['nama']); ?></h3>
                        <p class="wl-desc"><?= htmlspecialchars($item['deskripsi'] ?? ''); ?></p>
                        <div class="wl-price"><?= format_rupiah_wishlist($item['harga'] ?? 0); ?></div>

                        <div class="wl-actions">
                            <a href="detail.php?id=<?= intval($item['id']); ?>" class="btn-wl-red">Pilih Ukuran &amp; Beli</a>

                            <form method="POST" action="wishlist.php" style="margin: 0;">
                                <input type="hidden" name="wishlist_action" value="remove">
                                <input type="hidden" name="id" value="<?= intval($item['id']); ?>">
                                <button type="submit" class="btn-wl-light" title="Hapus dari Wishlist">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="wl-empty">
            <h3>Wishlist Kamu Masih Kosong</h3>
            <p>Belum ada menu yang disimpan. Jelajahi daftar menu Pizza Gaza dan simpan favoritmu di sini.</p>
            <a href="menu.php" class="btn-wl-red" style="flex: initial; padding: 11px 24px; border-radius: 25px;">Jelajahi Menu</a>
        </div>
    <?php endif; ?>
</main>

</body>
</html>