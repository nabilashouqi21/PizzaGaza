<?php
include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek autentikasi admin
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Deteksi nama kolom tabel `orders` agar aman
$cols_orders = [];
$q_cols = mysqli_query($conn, "SHOW COLUMNS FROM orders");
if ($q_cols) {
    while ($c = mysqli_fetch_assoc($q_cols)) {
        $cols_orders[] = $c['Field'];
    }
}

$col_id       = in_array('id', $cols_orders) ? 'id' : (in_array('id_order', $cols_orders) ? 'id_order' : 'id');
$col_nama     = in_array('nama_pelanggan', $cols_orders) ? 'nama_pelanggan' : (in_array('nama', $cols_orders) ? 'nama' : '');
$col_hp       = in_array('no_hp', $cols_orders) ? 'no_hp' : '';
$col_alamat   = in_array('alamat', $cols_orders) ? 'alamat' : '';
$col_total    = in_array('total', $cols_orders) ? 'total' : (in_array('total_harga', $cols_orders) ? 'total_harga' : 'total');
$col_status   = in_array('status', $cols_orders) ? 'status' : '';
$col_tanggal  = in_array('created_at', $cols_orders) ? 'created_at' : (in_array('tanggal', $cols_orders) ? 'tanggal' : '');

// Filter input
$tgl_mulai    = trim($_GET['tgl_mulai'] ?? date('Y-m-01'));
$tgl_selesai  = trim($_GET['tgl_selesai'] ?? date('Y-m-d'));
$status_filter = trim($_GET['status'] ?? 'Semua');
$export_type  = trim($_GET['export'] ?? '');

$valid_statuses = ['Semua', 'Pending', 'Diproses', 'Dikirim', 'Selesai', 'Batal'];
if (!in_array($status_filter, $valid_statuses)) {
    $status_filter = 'Semua';
}

// Susun query dengan filter tanggal & status
$where_sql = [];
$params    = [];
$types     = "";

if ($col_tanggal !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_mulai)) {
    $where_sql[] = "DATE(`$col_tanggal`) >= ?";
    $params[] = $tgl_mulai;
    $types .= "s";
}

if ($col_tanggal !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_selesai)) {
    $where_sql[] = "DATE(`$col_tanggal`) <= ?";
    $params[] = $tgl_selesai;
    $types .= "s";
}

if ($col_status !== '' && $status_filter !== 'Semua') {
    $where_sql[] = "LOWER(`$col_status`) = LOWER(?)";
    $params[] = $status_filter;
    $types .= "s";
}

$sql_laporan = "SELECT * FROM orders";
if (!empty($where_sql)) {
    $sql_laporan .= " WHERE " . implode(" AND ", $where_sql);
}
$sql_laporan .= " ORDER BY `$col_id` DESC";

$rows_laporan = [];
if (!empty($params)) {
    $stmt = mysqli_prepare($conn, $sql_laporan);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res) {
            while ($r = mysqli_fetch_assoc($res)) {
                $rows_laporan[] = $r;
            }
        }
        mysqli_stmt_close($stmt);
    }
} else {
    $res = mysqli_query($conn, $sql_laporan);
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $rows_laporan[] = $r;
        }
    }
}

// Hitung ringkasan laporan
$total_transaksi  = count($rows_laporan);
$pendapatan_kotor = 0;
$pendapatan_bersih = 0; // Tidak termasuk status 'Batal'
$pesanan_selesai  = 0;
$pesanan_batal    = 0;

foreach ($rows_laporan as $item) {
    $nominal = (int) ($item[$col_total] ?? 0);
    $st_low  = strtolower(trim((string) ($item[$col_status] ?? 'pending')));

    $pendapatan_kotor += $nominal;
    if ($st_low === 'batal') {
        $pesanan_batal++;
    } else {
        $pendapatan_bersih += $nominal;
    }
    if ($st_low === 'selesai') {
        $pesanan_selesai++;
    }
}

$rata_rata_order = $total_transaksi > 0 ? round($pendapatan_bersih / max(1, ($total_transaksi - $pesanan_batal))) : 0;

// Export ke Excel (.xls) jika parameter ?export=excel diakses
if ($export_type === 'excel') {
    $filename = "laporan_penjualan_pizza_gaza_" . $tgl_mulai . "_sd_" . $tgl_selesai . ".xls";
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=\"" . $filename . "\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "<table border='1'>";
    echo "<tr><th colspan='7' style='font-size:14px;'>LAPORAN PENJUALAN PIZZA GAZA (" . htmlspecialchars($tgl_mulai) . " s/d " . htmlspecialchars($tgl_selesai) . ")</th></tr>";
    echo "<tr>
            <th>No</th>
            <th>ID Pesanan</th>
            <th>Pelanggan</th>
            <th>No. HP</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Total (Rp)</th>
          </tr>";

    $no = 1;
    foreach ($rows_laporan as $r) {
        $id_ord  = (int) ($r[$col_id] ?? 0);
        $nm_plg  = htmlspecialchars($col_nama !== '' ? ($r[$col_nama] ?? 'Pelanggan') : 'Pelanggan');
        $hp_plg  = htmlspecialchars($col_hp !== '' ? ($r[$col_hp] ?? '-') : '-');
        $st_ord  = htmlspecialchars($col_status !== '' ? ($r[$col_status] ?? 'Pending') : 'Pending');
        $tgl_ord = htmlspecialchars(($col_tanggal !== '' && !empty($r[$col_tanggal])) ? date('Y-m-d H:i', strtotime($r[$col_tanggal])) : '-');
        $tot_ord = (int) ($r[$col_total] ?? 0);

        echo "<tr>
                <td>{$no}</td>
                <td>#{$id_ord}</td>
                <td>{$nm_plg}</td>
                <td>{$hp_plg}</td>
                <td>{$st_ord}</td>
                <td>{$tgl_ord}</td>
                <td>{$tot_ord}</td>
              </tr>";
        $no++;
    }

    echo "<tr>
            <td colspan='6'><strong>Total Pendapatan (Non-Batal)</strong></td>
            <td><strong>{$pendapatan_bersih}</strong></td>
          </tr>";
    echo "</table>";
    exit;
}

$nama_admin = $_SESSION['user']['nama'] ?? 'Administrator';
$export_excel_url = "laporan_penjualan.php?tgl_mulai=" . urlencode($tgl_mulai)
    . "&tgl_selesai=" . urlencode($tgl_selesai)
    . "&status=" . urlencode($status_filter)
    . "&export=excel";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Admin Pizza Gaza</title>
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

        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 16px;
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

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-export {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-excel {
            background: #16a34a;
            color: #ffffff;
        }

        .btn-excel:hover {
            background: #15803d;
        }

        .btn-pdf {
            background: #e53935;
            color: #ffffff;
        }

        .btn-pdf:hover {
            background: #c62828;
        }

        .topbar-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            padding: 7px 14px;
            border-radius: 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .topbar-profile .avatar {
            width: 30px;
            height: 30px;
            background-color: #e53935;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 13px;
        }

        .filter-card {
            background: #ffffff;
            padding: 18px 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            margin-bottom: 22px;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: flex-end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-size: 12px;
            font-weight: 600;
            color: #555;
        }

        .filter-group input,
        .filter-group select {
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13.5px;
            background: #fff;
        }

        .btn-filter {
            background: #1a1d24;
            color: #fff;
            padding: 9px 16px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-filter:hover {
            background: #333844;
        }

        .btn-reset {
            background: #eef2f6;
            color: #374151;
            padding: 9px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #ffffff;
            padding: 18px 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .icon-green { background: #dcfce7; color: #16a34a; }
        .icon-blue  { background: #dbeafe; color: #2563eb; }
        .icon-amber { background: #fef3c7; color: #d97706; }
        .icon-red   { background: #fee2e2; color: #dc2626; }

        .stat-info h3 {
            font-size: 11.5px;
            color: #777;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .stat-info p {
            font-size: 18px;
            font-weight: 700;
            color: #111;
        }

        .table-card {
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
            padding: 13px 16px;
            font-size: 13.5px;
            font-weight: 600;
        }

        .table-custom td {
            padding: 13px 16px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13.5px;
            color: #444;
        }

        .table-custom tr:last-child td {
            border-bottom: none;
        }

        .badge-status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .st-selesai  { background: #dcfce7; color: #166534; }
        .st-diproses { background: #fef3c7; color: #92400e; }
        .st-dikirim  { background: #dbeafe; color: #1e40af; }
        .st-pending  { background: #f3f4f6; color: #374151; }
        .st-batal    { background: #fee2e2; color: #991b1b; }

        .print-only-header {
            display: none;
        }

        @media print {
            .sidebar,
            .topbar-actions,
            .filter-card {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                display: block !important;
            }
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            .print-only-header {
                display: block !important;
                margin-bottom: 16px;
                padding-bottom: 10px;
                border-bottom: 2px solid #e53935;
            }
            .table-custom th {
                background-color: #222 !important;
                color: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            body {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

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
                <li><a href="pesanan.php"><i class="fa-solid fa-box"></i> Pesanan</a></li>
                <li class="active"><a href="laporan_penjualan.php"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan Penjualan</a></li>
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

    <main class="main-content">
        <div class="print-only-header">
            <h2>Laporan Penjualan Pizza Gaza</h2>
            <p>Periode: <?= htmlspecialchars($tgl_mulai); ?> s/d <?= htmlspecialchars($tgl_selesai); ?> | Status: <?= htmlspecialchars($status_filter); ?></p>
        </div>

        <header class="topbar">
            <div class="topbar-title">
                <h2>Laporan Penjualan</h2>
                <p>Rekap pendapatan, jumlah transaksi, dan ekspor laporan ke Excel atau PDF.</p>
            </div>

            <div class="topbar-actions">
                <a href="<?= htmlspecialchars($export_excel_url); ?>" class="btn-export btn-excel">
                    <i class="fa-solid fa-file-excel"></i> Download Excel
                </a>
                <button type="button" onclick="window.print()" class="btn-export btn-pdf">
                    <i class="fa-solid fa-file-pdf"></i> Download PDF
                </button>
                <div class="topbar-profile">
                    <div class="avatar"><?= strtoupper(substr($nama_admin, 0, 1)); ?></div>
                    <span style="font-size: 13.5px; font-weight: 600;"><?= htmlspecialchars($nama_admin); ?></span>
                </div>
            </div>
        </header>

        <!-- FILTER PERIODE & STATUS -->
        <section class="filter-card">
            <form method="GET" action="laporan_penjualan.php" class="filter-form">
                <div class="filter-group">
                    <label for="tgl_mulai">Dari Tanggal</label>
                    <input type="date" id="tgl_mulai" name="tgl_mulai" value="<?= htmlspecialchars($tgl_mulai); ?>">
                </div>

                <div class="filter-group">
                    <label for="tgl_selesai">Sampai Tanggal</label>
                    <input type="date" id="tgl_selesai" name="tgl_selesai" value="<?= htmlspecialchars($tgl_selesai); ?>">
                </div>

                <div class="filter-group">
                    <label for="status">Status Pesanan</label>
                    <select id="status" name="status">
                        <?php foreach ($valid_statuses as $st): ?>
                            <option value="<?= htmlspecialchars($st); ?>" <?= ($status_filter === $st) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($st); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn-filter">
                    <i class="fa-solid fa-filter"></i> Terapkan
                </button>
                <a href="laporan_penjualan.php" class="btn-reset">Reset</a>
            </form>
        </section>

        <!-- RINGKASAN ANGKA -->
        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fa-solid fa-money-bill-wave"></i></div>
                <div class="stat-info">
                    <h3>Pendapatan (Non-Batal)</h3>
                    <p>Rp <?= number_format($pendapatan_bersih, 0, ',', '.'); ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fa-solid fa-receipt"></i></div>
                <div class="stat-info">
                    <h3>Total Transaksi</h3>
                    <p><?= $total_transaksi; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-amber"><i class="fa-solid fa-check-circle"></i></div>
                <div class="stat-info">
                    <h3>Pesanan Selesai</h3>
                    <p><?= $pesanan_selesai; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-red"><i class="fa-solid fa-chart-pie"></i></div>
                <div class="stat-info">
                    <h3>Rata-Rata Order</h3>
                    <p>Rp <?= number_format($rata_rata_order, 0, ',', '.'); ?></p>
                </div>
            </div>
        </section>

        <!-- TABEL RINCIAN TRANSAKSI -->
        <section class="table-card">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($rows_laporan)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($rows_laporan as $r): ?>
                            <?php
                                $id_ord  = (int) ($r[$col_id] ?? 0);
                                $nm_plg  = $col_nama !== '' ? ($r[$col_nama] ?? 'Pelanggan') : 'Pelanggan';
                                $hp_plg  = $col_hp !== '' ? ($r[$col_hp] ?? '-') : '-';
                                $st_raw  = $col_status !== '' ? ($r[$col_status] ?? 'Pending') : 'Pending';
                                $st_low  = strtolower(trim((string) $st_raw));
                                $tgl_ord = ($col_tanggal !== '' && !empty($r[$col_tanggal])) ? date('d/m/Y H:i', strtotime($r[$col_tanggal])) : '-';
                                $tot_ord = (int) ($r[$col_total] ?? 0);

                                $badge_class = 'st-pending';
                                if ($st_low === 'selesai') $badge_class = 'st-selesai';
                                elseif ($st_low === 'diproses') $badge_class = 'st-diproses';
                                elseif ($st_low === 'dikirim') $badge_class = 'st-dikirim';
                                elseif ($st_low === 'batal') $badge_class = 'st-batal';
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong>#<?= $id_ord; ?></strong></td>
                                <td><?= htmlspecialchars($nm_plg); ?></td>
                                <td><?= htmlspecialchars($hp_plg); ?></td>
                                <td><span class="badge-status <?= $badge_class; ?>"><?= htmlspecialchars($st_raw); ?></span></td>
                                <td><?= htmlspecialchars($tgl_ord); ?></td>
                                <td><strong>Rp <?= number_format($tot_ord, 0, ',', '.'); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr style="background:#f9fafb; font-weight:700;">
                            <td colspan="6" style="text-align:right;">Total Pendapatan (Non-Batal):</td>
                            <td style="color:#16a34a;">Rp <?= number_format($pendapatan_bersih, 0, ',', '.'); ?></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center; padding:28px; color:#888;">
                                Tidak ada data pesanan pada rentang tanggal atau status yang dipilih.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>

</body>
</html>