<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

$user_id = $_SESSION['user_id'] ?? $_SESSION['id_user'] ?? $_SESSION['user']['id'] ?? $_SESSION['user']['user_id'] ?? null;

if (!$user_id) {
    header("Location: login.php");
    exit();
}

// Proses pembatalan pesanan oleh pelanggan (hanya jika status masih Pending)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batalkan_pesanan'])) {
    $order_batal_id = intval($_POST['order_id'] ?? 0);

    if ($order_batal_id > 0) {
        $cek = mysqli_query($conn, "SELECT id, user_id, status FROM orders WHERE id = $order_batal_id LIMIT 1");
        $data_ord = $cek ? mysqli_fetch_assoc($cek) : null;

        if ($data_ord && (string)($data_ord['user_id'] ?? '') === (string)$user_id) {
            $st_now = strtolower(trim((string)($data_ord['status'] ?? 'pending')));
            if ($st_now === '' || $st_now === 'pending') {
                mysqli_query($conn, "UPDATE orders SET status = 'Batal' WHERE id = $order_batal_id");
            }
        }
    }

    header("Location: pesanan.php?lacak=" . $order_batal_id . "#pelacakan");
    exit();
}

$query = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY id DESC");

$orders_list = [];
if ($query && mysqli_num_rows($query) > 0) {
    while ($r = mysqli_fetch_assoc($query)) {
        $orders_list[] = $r;
    }
}

$daftar_tahap = [
    1 => [
        'judul' => 'Pesanan Diterima',
        'ket'   => 'Pesanan sudah masuk dan menunggu diproses dapur.'
    ],
    2 => [
        'judul' => 'Sedang Diproses',
        'ket'   => 'Pizza sedang disiapkan dan dipanggang hangat.'
    ],
    3 => [
        'judul' => 'Sedang Diantar',
        'ket'   => 'Pesanan sedang dalam perjalanan ke alamatmu.'
    ],
    4 => [
        'judul' => 'Selesai',
        'ket'   => 'Pesanan telah diterima dan selesai.'
    ]
];

function peta_tahap_order($status_teks) {
    $s = strtolower(trim((string) $status_teks));
    if (strpos($s, 'batal') !== false) return 0;
    if (strpos($s, 'selesai') !== false || strpos($s, 'done') !== false) return 4;
    if (strpos($s, 'kirim') !== false || strpos($s, 'antar') !== false) return 3;
    if (strpos($s, 'proses') !== false || strpos($s, 'panggang') !== false || strpos($s, 'masak') !== false) return 2;
    return 1;
}

function kelas_badge_order($status_teks) {
    $s = strtolower(trim((string) $status_teks));
    if (strpos($s, 'batal') !== false) return 'badge-batal';
    if (strpos($s, 'selesai') !== false || strpos($s, 'done') !== false) return 'badge-selesai';
    if (strpos($s, 'kirim') !== false || strpos($s, 'antar') !== false) return 'badge-dikirim';
    if (strpos($s, 'proses') !== false || strpos($s, 'panggang') !== false || strpos($s, 'masak') !== false) return 'badge-diproses';
    return 'badge-pending';
}

$lacak_id = isset($_GET['lacak']) ? intval($_GET['lacak']) : 0;
$selected_order = $orders_list[0] ?? null;

if ($lacak_id > 0 && !empty($orders_list)) {
    foreach ($orders_list as $ord) {
        if (intval($ord['id'] ?? 0) === $lacak_id) {
            $selected_order = $ord;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Pizza Gaza</title>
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
            font-size: 15px;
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
            font-weight: bold;
            font-size: 22px;
            color: #e53935;
            white-space: nowrap;
        }
        .navbar .logo img {
            height: 40px;
            width: auto;
            object-fit: contain;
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
            font-weight: 500;
            font-size: 15px;
            white-space: nowrap;
            transition: color 0.2s;
        }
        .nav-menu a:hover,
        .nav-menu a.active {
            color: #e53935 !important;
            font-weight: 700;
        }
        .container {
            max-width: 1120px;
            margin: 44px auto;
            padding: 0 24px;
        }
        .page-header {
            margin-bottom: 24px;
        }
        .page-header h2 {
            font-size: 26px;
        }
        .tracker-box {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px 26px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
            margin-bottom: 28px;
            border-left: 5px solid #e53935;
        }
        .tracker-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }
        .tracker-top h3 {
            font-size: 20px;
            margin-bottom: 4px;
        }
        .tracker-top span {
            font-size: 14px;
            color: #555;
        }
        .tracker-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .tracker-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }
        .step-card {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 15px;
        }
        .step-card.active-step {
            background: #fff5f5;
            border-color: #ffcdd2;
        }
        .step-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            font-size: 13px;
            font-weight: 700;
            background: #e5e7eb;
            color: #4b5563;
            margin-bottom: 8px;
        }
        .step-card.active-step .step-num {
            background: #e53935;
            color: #ffffff;
        }
        .step-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .step-desc {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.45;
        }
        .cancel-note {
            background: #f8d7da;
            color: #721c24;
            padding: 13px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
        }
        .table-responsive {
            background: #ffffff;
            border-radius: 14px;
            overflow-x: auto;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        th {
            background-color: #e53935;
            color: #ffffff;
            padding: 16px 20px;
            font-size: 15px;
        }
        td {
            padding: 16px 20px;
            border-bottom: 1px solid #eee;
            font-size: 15px;
            vertical-align: middle;
        }
        .badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            white-space: nowrap;
        }
        .badge-pending { background-color: #fff3cd; color: #856404; }
        .badge-diproses { background-color: #cce5ff; color: #004085; }
        .badge-dikirim { background-color: #d1ecf1; color: #0c5460; }
        .badge-selesai { background-color: #d4edda; color: #155724; }
        .badge-batal { background-color: #f8d7da; color: #721c24; }
        .aksi-group {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }
        .btn-lacak {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #e53935;
            color: #ffffff;
            padding: 8px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            cursor: pointer;
            position: relative;
            z-index: 10;
            pointer-events: auto;
        }
        .btn-lacak:hover {
            background-color: #b71c1c;
        }
        .btn-refresh {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 8px 14px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            cursor: pointer;
        }
        .btn-refresh:hover {
            background-color: #e2e8f0;
        }
        .btn-batal {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 8px 14px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            cursor: pointer;
        }
        .btn-batal:hover {
            background-color: #fecaca;
        }
        @media (max-width: 768px) {
            .navbar {
                padding: 16px 24px;
            }
            .tracker-steps {
                grid-template-columns: 1fr 1fr;
            }
        }
        @media (max-width: 520px) {
            .tracker-steps {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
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
            <a href="pesanan.php" class="<?= ($current_page == 'pesanan.php') ? 'active' : ''; ?>">Pesanan Saya</a>
            <a href="profile.php" class="<?= ($current_page == 'profile.php') ? 'active' : ''; ?>">Profile</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>📦 Riwayat &amp; Pelacakan Pesanan Saya</h2>
        </div>

        <?php if (!empty($orders_list)): ?>
            <?php
            $raw_status = trim((string) ($selected_order['status'] ?? ''));
            $status_tampil = $raw_status !== '' ? ucfirst($raw_status) : 'Pending';
            $tahap_aktif = peta_tahap_order($status_tampil);
            $badge_aktif = kelas_badge_order($status_tampil);
            $id_aktif = intval($selected_order['id'] ?? 0);
            ?>
            <section class="tracker-box" id="pelacakan">
                <div class="tracker-top">
                    <div>
                        <h3>Pelacakan Pesanan #<?= $id_aktif; ?></h3>
                        <span>
                            Tanggal: <?= date('d M Y, H:i', strtotime($selected_order['created_at'] ?? 'now')); ?>
                            &bull; Total: Rp <?= number_format($selected_order['total'] ?? $selected_order['total_harga'] ?? 0, 0, ',', '.'); ?>
                        </span>
                    </div>
                    <div class="tracker-actions">
                        <span class="badge <?= $badge_aktif; ?>">Status: <?= htmlspecialchars($status_tampil); ?></span>
                        <a href="pesanan.php?lacak=<?= $id_aktif; ?>#pelacakan" class="btn-refresh">Segarkan</a>
                        <?php if (strtolower(trim($status_tampil)) === 'pending'): ?>
                            <form method="POST" style="display:inline; margin:0;" onsubmit="return confirm('Yakin ingin membatalkan pesanan #<?= $id_aktif; ?>?');">
                                <input type="hidden" name="order_id" value="<?= $id_aktif; ?>">
                                <button type="submit" name="batalkan_pesanan" value="1" class="btn-batal">Batalkan</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($tahap_aktif === 0): ?>
                    <div class="cancel-note">Pesanan ini telah dibatalkan.</div>
                <?php else: ?>
                    <div class="tracker-steps">
                        <?php foreach ($daftar_tahap as $no_tahap => $info_tahap): ?>
                            <?php $sudah_lewat = ($no_tahap <= $tahap_aktif); ?>
                            <div class="step-card <?= $sudah_lewat ? 'active-step' : ''; ?>">
                                <div class="step-num"><?= $sudah_lewat ? '✓' : $no_tahap; ?></div>
                                <div class="step-title"><?= htmlspecialchars($info_tahap['judul']); ?></div>
                                <div class="step-desc"><?= htmlspecialchars($info_tahap['ket']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Tanggal</th>
                            <th>Metode Pembayaran</th>
                            <th>Total Bayar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders_list as $row):
                            $row_id = intval($row['id'] ?? 0);
                            $row_st = trim((string) ($row['status'] ?? ''));
                            $row_label = $row_st !== '' ? ucfirst($row_st) : 'Pending';
                            $row_badge = kelas_badge_order($row_label);
                        ?>
                            <tr>
                                <td><strong>#<?= $row_id; ?></strong></td>
                                <td><?= date('d M Y, H:i', strtotime($row['created_at'] ?? 'now')); ?></td>
                                <td><?= htmlspecialchars($row['metode_pembayaran'] ?? '-'); ?></td>
                                <td><strong>Rp <?= number_format($row['total'] ?? $row['total_harga'] ?? 0, 0, ',', '.'); ?></strong></td>
                                <td><span class="badge <?= $row_badge; ?>"><?= htmlspecialchars($row_label); ?></span></td>
                                <td>
                                    <div class="aksi-group">
                                        <a href="pesanan.php?lacak=<?= $row_id; ?>#pelacakan" class="btn-lacak">Lacak</a>
                                        <?php if (strtolower(trim($row_label)) === 'pending'): ?>
                                            <form method="POST" style="display:inline; margin:0;" onsubmit="return confirm('Yakin ingin membatalkan pesanan #<?= $row_id; ?>?');">
                                                <input type="hidden" name="order_id" value="<?= $row_id; ?>">
                                                <button type="submit" name="batalkan_pesanan" value="1" class="btn-batal">Batalkan</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding:40px; background:#fff; border-radius:12px;">
                <p style="margin-bottom:14px; color:#666;">Kamu belum memiliki riwayat pesanan saat ini.</p>
                <a href="menu.php" class="btn-lacak">Pesan Pizza Sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>