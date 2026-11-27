<?php
include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek autentikasi admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$allowed_map = [
    'pending'  => 'Pending',
    'diproses' => 'Diproses',
    'dikirim'  => 'Dikirim',
    'selesai'  => 'Selesai',
    'batal'    => 'Batal'
];

$tahap_label_map = [
    'pending'  => 'Tahap 1: Pesanan Diterima',
    'diproses' => 'Tahap 2: Sedang Dipanggang',
    'dikirim'  => 'Tahap 3: Sedang Diantar',
    'selesai'  => 'Tahap 4: Selesai',
    'batal'    => 'Dibatalkan'
];

// Update Status Pesanan ke tabel orders
if (isset($_POST['update_status'])) {
    $order_id     = intval($_POST['order_id'] ?? 0);
    $status_input = strtolower(trim((string) ($_POST['status'] ?? 'pending')));
    $status_clean = $allowed_map[$status_input] ?? 'Pending';

    if ($order_id > 0) {
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "si", $status_clean, $order_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    header("Location: pesanan.php?updated=1");
    exit;
}

// Ambil semua data pesanan dari tabel orders
$query = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Pelanggan - Admin Pizza Gaza</title>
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

        /* SIDEBAR GELAP */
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

        /* MAIN CONTENT AREA */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }

        /* TOPBAR PROFIL */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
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

        .alert-updated {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        /* KARTU TABEL PESANAN */
        .card-table {
            background: #ffffff;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        }

        .table-custom {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .table-custom th {
            background-color: #e53935;
            color: #ffffff;
            padding: 14px 18px;
            font-size: 14px;
            font-weight: 600;
        }

        .table-custom td {
            padding: 14px 18px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
            color: #444;
        }

        .table-custom tr:last-child td {
            border-bottom: none;
        }

        /* SELECT STATUS DROPDOWN */
        .select-status {
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid #cccccc;
            font-size: 13px;
            background-color: #ffffff;
            cursor: pointer;
            outline: none;
        }

        .select-status:focus {
            border-color: #e53935;
        }

        .status-stage-hint {
            display: block;
            margin-top: 4px;
            font-size: 11.5px;
            color: #6b7280;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR GELAP -->
    <aside class="sidebar">
        <div>
            <div class="sidebar-brand">
                <img src="../assets/logo_pizza_gaza.png" alt="Logo" onerror="this.style.display='none'">
                <div>
                    <strong>Pizza Gaza</strong>
                    <span>Admin Panel</span>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li><a href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
                <li><a href="menu.php"><i class="fa-solid fa-pizza-slice"></i> Kelola Menu</a></li>
                <li><a href="keranjang.php"><i class="fa-solid fa-cart-shopping"></i> Keranjang</a></li>
                <li class="active"><a href="pesanan.php"><i class="fa-solid fa-box"></i> Pesanan</a></li>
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
        <!-- TOPBAR HEADER -->
        <header class="topbar">
            <div class="topbar-title">
                <h2>📦 Kelola Pesanan Pelanggan</h2>
                <p>Pantau dan perbarui status pesanan masuk secara realtime.</p>
            </div>
            <div class="topbar-profile">
                <div class="avatar">A</div>
                <span style="font-size: 14px; font-weight: 600;"><?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Administrator'); ?></span>
            </div>
        </header>

        <?php if (isset($_GET['updated'])): ?>
            <div class="alert-updated">Status pesanan berhasil diperbarui dan tersinkron ke pelacakan pelanggan.</div>
        <?php endif; ?>

        <!-- TABEL KELOLA PESANAN -->
        <div class="card-table">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Catatan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($query && mysqli_num_rows($query) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <?php
                            $current_status_low = strtolower(trim($row['status'] ?? 'pending'));
                            if (!isset($tahap_label_map[$current_status_low])) {
                                $current_status_low = 'pending';
                            }
                            ?>
                            <tr>
                                <td><strong>#<?= intval($row['id']); ?></strong></td>
                                <td><?= htmlspecialchars($row['nama_pelanggan'] ?? $row['nama'] ?? 'Pelanggan'); ?></td>
                                <td><?= htmlspecialchars($row['no_hp'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['alamat'] ?? '-'); ?></td>

                                <!-- ISI DATA CATATAN -->
                                <td>
                                    <?php if (!empty($row['catatan'])): ?>
                                        <span style="background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500;">
                                            <?= htmlspecialchars($row['catatan']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #a0aec0; font-size: 12px; font-style: italic;">Tidak ada</span>
                                    <?php endif; ?>
                                </td>

                                <td><strong>Rp <?= number_format($row['total'] ?? $row['total_harga'] ?? 0, 0, ',', '.'); ?></strong></td>
                                <td>
                                    <form method="POST" style="margin: 0;">
                                        <input type="hidden" name="order_id" value="<?= intval($row['id']); ?>">
                                        <select name="status" class="select-status" onchange="this.form.submit()">
                                            <option value="Pending" <?= ($current_status_low === 'pending') ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Diproses" <?= ($current_status_low === 'diproses') ? 'selected' : ''; ?>>Diproses</option>
                                            <option value="Dikirim" <?= ($current_status_low === 'dikirim') ? 'selected' : ''; ?>>Dikirim</option>
                                            <option value="Selesai" <?= ($current_status_low === 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                                            <option value="Batal" <?= ($current_status_low === 'batal') ? 'selected' : ''; ?>>Batal</option>
                                        </select>
                                        <span class="status-stage-hint"><?= htmlspecialchars($tahap_label_map[$current_status_low]); ?></span>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td><?= date('Y-m-d H:i:s', strtotime($row['created_at'] ?? 'now')); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 30px; color: #888;">Belum ada pesanan pelanggan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>

</html>