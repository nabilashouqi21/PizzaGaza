<?php
// 1. Panggil config.php dari folder utama
include '../config.php';

// 2. Jalankan session secara aman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek autentikasi admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil data item keranjang pelanggan yang tersimpan (jika ada di database) atau tampilkan ringkasan pesanan masuk
$query_orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Keranjang & Pesanan - Pizza Gaza Admin</title>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR STYLES */
        .sidebar {
            width: 260px;
            background-color: #1a1d24;
            color: #a0a5b1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 25px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #2a2e39;
        }

        .sidebar-brand img {
            height: 38px;
            width: auto;
        }

        .sidebar-brand div strong {
            color: #ffffff;
            font-size: 18px;
            display: block;
        }

        .sidebar-brand div span {
            font-size: 11px;
            color: #888;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 10px;
            flex: 1;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 18px;
            color: #a0a5b1;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover,
        .sidebar-menu li.active a {
            background-color: #e53935;
            color: #ffffff;
        }

        .sidebar-logout {
            padding: 20px 10px;
            border-top: 1px solid #2a2e39;
        }

        .sidebar-logout a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 18px;
            color: #ef5350;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        /* MAIN CONTENT STYLES */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }

        /* TOPBAR STYLES */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar-title h2 {
            font-size: 24px;
            color: #111;
            margin-bottom: 4px;
        }

        .topbar-title p {
            font-size: 13px;
            color: #777;
        }

        .topbar-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #ffffff;
            padding: 8px 16px;
            border-radius: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .topbar-profile .avatar {
            width: 32px;
            height: 32px;
            background-color: #e53935;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        /* PANEL & TABLE STYLES */
        .panel {
            background: #ffffff;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .panel-header h3 {
            font-size: 18px;
            color: #222;
        }

        .table-custom {
            width: 100%;
            border-collapse: collapse;
        }

        .table-custom th,
        .table-custom td {
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
            border-bottom: 1px solid #f0f0f0;
        }

        .table-custom th {
            background-color: #f9fafb;
            color: #666;
            font-weight: 600;
        }

        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-pending { background-color: #fff8e1; color: #f57f17; }
        .badge-proses { background-color: #e3f2fd; color: #1e88e5; }
        .badge-selesai { background-color: #e8f5e9; color: #388e3c; }

        .btn-detail {
            background-color: #e53935;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .btn-detail:hover {
            background-color: #b71c1c;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div>
            <div class="sidebar-brand">
                <img src="../assets/logo_pizza_gaza.png" alt="Logo Pizza Gaza" onerror="this.style.display='none'">
                <div>
                    <strong>Pizza Gaza</strong>
                    <span>Admin Panel</span>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li><a href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
                <li><a href="menu.php"><i class="fa-solid fa-pizza-slice"></i> Kelola Menu</a></li>
                <li class="active"><a href="keranjang.php"><i class="fa-solid fa-cart-shopping"></i> Keranjang</a></li>
                <li><a href="pesanan.php"><i class="fa-solid fa-box"></i> Pesanan</a></li>
                <li><a href="laporan_penjualan.php"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan Penjualan</a></li>
                <li><a href="edit_ulasan.php"><i class="fa-solid fa-star"></i> Rating &amp; Ulasan</a></li>
                <li><a href="kelola_artikel.php"><i class="fa-solid fa-newspaper"></i> Blog &amp; Artikel</a></li>
                <li><a href="chat.php"><i class="fa-solid fa-comments"></i> Chat Bantuan</a></li>
                <li><a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> Website</a></li>
            </ul>
        </div>

        <div class="sidebar-logout">
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-title">
                <h2>Kelola Keranjang & Pesanan 🛒</h2>
                <p>Memantau transaksi dan keranjang belanja pelanggan secara realtime.</p>
            </div>
            <div class="topbar-profile">
                <div class="avatar">A</div>
                <span style="font-size: 14px; font-weight: 600;">Admin</span>
            </div>
        </header>

        <!-- CONTENT PANEL -->
        <section class="panel">
            <div class="panel-header">
                <h3>Daftar Pesanan & Keranjang Checkout</h3>
            </div>

            <table class="table-custom">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Nomor HP</th>
                        <th>Metode Pembayaran</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($query_orders && mysqli_num_rows($query_orders) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query_orders)): 
                            $status_db = trim($row['status'] ?? '');
                            if (empty($status_db)) {
                                $status_db = 'pending';
                            }
                            
                            $st = strtolower($status_db);
                            $badgeClass = 'badge-pending';
                            if (strpos($st, 'selesai') !== false) $badgeClass = 'badge-selesai';
                            if (strpos($st, 'proses') !== false || strpos($st, 'kirim') !== false) $badgeClass = 'badge-proses';
                        ?>
                            <tr>
                                <td><strong>#<?= $row['id']; ?></strong></td>
                                <td><?= htmlspecialchars($row['nama_pelanggan'] ?? 'Pelanggan'); ?></td>
                                <td><?= htmlspecialchars($row['no_hp'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['metode_pembayaran'] ?? '-'); ?></td>
                                <td><strong>Rp <?= number_format($row['total'] ?? 0, 0, ',', '.'); ?></strong></td>
                                <td>
                                    <span class="badge-status <?= $badgeClass; ?>">
                                        <?= htmlspecialchars(ucfirst($status_db)); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="pesanan.php?id=<?= $row['id']; ?>" class="btn-detail">Lihat Pesanan</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #888; padding: 25px;">Belum ada pesanan dalam keranjang checkout.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>

</body>
</html>