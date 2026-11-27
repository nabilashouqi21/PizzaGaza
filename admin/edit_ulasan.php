<?php
include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek autentikasi admin (konsisten dengan admin/index.php)
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$status = $_GET['status'] ?? '';
$filter_rating = isset($_GET['rating']) ? (int) $_GET['rating'] : 0;
$cari_keyword = trim($_GET['q'] ?? '');

// Deteksi nama kolom pada tabel `ulasan` agar aman jika ada variasi nama kolom
$cols_ulasan = [];
$q_cols = mysqli_query($conn, "SHOW COLUMNS FROM ulasan");
if ($q_cols) {
    while ($c = mysqli_fetch_assoc($q_cols)) {
        $cols_ulasan[] = $c['Field'];
    }
}

$col_id = in_array('id_ulasan', $cols_ulasan) ? 'id_ulasan' : (in_array('id', $cols_ulasan) ? 'id' : 'id_ulasan');
$col_menu = in_array('id_menu', $cols_ulasan) ? 'id_menu' : (in_array('menu_id', $cols_ulasan) ? 'menu_id' : 'id_menu');
$col_user = in_array('id_user', $cols_ulasan) ? 'id_user' : (in_array('user_id', $cols_ulasan) ? 'user_id' : '');
$col_rating = in_array('rating', $cols_ulasan) ? 'rating' : (in_array('bintang', $cols_ulasan) ? 'bintang' : 'rating');
$col_komentar = in_array('komentar', $cols_ulasan) ? 'komentar' : (in_array('ulasan', $cols_ulasan) ? 'ulasan' : 'komentar');
$col_tanggal = in_array('tanggal', $cols_ulasan) ? 'tanggal' : (in_array('created_at', $cols_ulasan) ? 'created_at' : '');
$col_nama_pelanggan = in_array('nama_pelanggan', $cols_ulasan) ? 'nama_pelanggan' : (in_array('nama', $cols_ulasan) ? 'nama' : '');

// Deteksi nama kolom pada tabel `menu`
$cols_menu = [];
$q_mcols = mysqli_query($conn, "SHOW COLUMNS FROM menu");
if ($q_mcols) {
    while ($mc = mysqli_fetch_assoc($q_mcols)) {
        $cols_menu[] = $mc['Field'];
    }
}
$mcol_id = in_array('id_menu', $cols_menu) ? 'id_menu' : (in_array('id', $cols_menu) ? 'id' : 'id_menu');
$mcol_nama = in_array('nama_menu', $cols_menu) ? 'nama_menu' : (in_array('nama', $cols_menu) ? 'nama' : 'nama_menu');

// 1. PROSES HAPUS ULASAN
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    if ($id_hapus > 0) {
        $stmt = mysqli_prepare($conn, "DELETE FROM ulasan WHERE `$col_id` = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id_hapus);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: edit_ulasan.php?status=" . ($ok ? "deleted" : "error"));
            exit;
        }
    }
    header("Location: edit_ulasan.php?status=error");
    exit;
}

// 2. PROSES SIMPAN EDIT ULASAN
if (isset($_POST['simpan_edit'])) {
    $id_edit = (int) ($_POST['id_ulasan'] ?? 0);
    $rating_baru = (int) ($_POST['rating'] ?? 0);
    $komentar_baru = trim($_POST['komentar'] ?? '');

    if ($id_edit > 0 && $rating_baru >= 1 && $rating_baru <= 5 && $komentar_baru !== '') {
        $stmt = mysqli_prepare($conn, "UPDATE ulasan SET `$col_rating` = ?, `$col_komentar` = ? WHERE `$col_id` = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "isi", $rating_baru, $komentar_baru, $id_edit);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: edit_ulasan.php?status=" . ($ok ? "updated" : "error"));
            exit;
        }
    }
    header("Location: edit_ulasan.php?status=invalid");
    exit;
}

// 3. AMBIL DATA ULASAN YANG SEDANG DIEDIT
$data_edit = null;
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    if ($id_edit > 0) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM ulasan WHERE `$col_id` = ? LIMIT 1");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id_edit);
            mysqli_stmt_execute($stmt);
            $res_edit = mysqli_stmt_get_result($stmt);
            if ($res_edit && mysqli_num_rows($res_edit) > 0) {
                $row_e = mysqli_fetch_assoc($res_edit);
                $data_edit = [
                    'id' => (int) ($row_e[$col_id] ?? 0),
                    'rating' => (int) ($row_e[$col_rating] ?? 5),
                    'komentar' => (string) ($row_e[$col_komentar] ?? '')
                ];
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// 4. RINGKASAN RATING KESELURUHAN
$total_ulasan = 0;
$rata_rata_rating = 0.0;
$q_stat = mysqli_query($conn, "SELECT COUNT(*) AS jml, AVG(`$col_rating`) AS avg_r FROM ulasan");
if ($q_stat && $row_stat = mysqli_fetch_assoc($q_stat)) {
    $total_ulasan = (int) ($row_stat['jml'] ?? 0);
    $rata_rata_rating = $total_ulasan > 0 ? round((float) ($row_stat['avg_r'] ?? 0), 1) : 0.0;
}

// 5. RINGKASAN RATING PER MENU
$ringkasan_menu = [];
$sql_per_menu = "
    SELECT m.`$mcol_nama` AS nama_menu,
           COUNT(u.`$col_id`) AS jumlah_ulasan,
           AVG(u.`$col_rating`) AS rata_rating
    FROM ulasan u
    LEFT JOIN menu m ON u.`$col_menu` = m.`$mcol_id`
    GROUP BY u.`$col_menu`, m.`$mcol_nama`
    ORDER BY rata_rating DESC, jumlah_ulasan DESC
";
$q_per_menu = mysqli_query($conn, $sql_per_menu);
if ($q_per_menu) {
    while ($rm = mysqli_fetch_assoc($q_per_menu)) {
        $ringkasan_menu[] = [
            'nama_menu' => $rm['nama_menu'] ?: 'Menu Tidak Diketahui',
            'jumlah_ulasan' => (int) ($rm['jumlah_ulasan'] ?? 0),
            'rata_rating' => round((float) ($rm['rata_rating'] ?? 0), 1)
        ];
    }
}

// 6. AMBIL DAFTAR ULASAN (DENGAN FILTER RATING & PENCARIAN)
$join_users = "";
$select_pelanggan = "'' AS nama_pelanggan_join";
if ($col_user !== '') {
    $join_users = " LEFT JOIN users us ON u.`$col_user` = us.id ";
    $select_pelanggan = "us.nama AS nama_pelanggan_join";
}
$select_u_nama = $col_nama_pelanggan !== '' ? "u.`$col_nama_pelanggan` AS nama_pelanggan_ulasan," : "'' AS nama_pelanggan_ulasan,";
$select_tgl = $col_tanggal !== '' ? "u.`$col_tanggal` AS tgl_ulasan," : "NULL AS tgl_ulasan,";

$where_clauses = [];
$params = [];
$types = "";

if ($filter_rating >= 1 && $filter_rating <= 5) {
    $where_clauses[] = "u.`$col_rating` = ?";
    $params[] = $filter_rating;
    $types .= "i";
}

if ($cari_keyword !== '') {
    $like = "%" . $cari_keyword . "%";
    $where_clauses[] = "(u.`$col_komentar` LIKE ? OR m.`$mcol_nama` LIKE ?)";
    $params[] = $like;
    $params[] = $like;
    $types .= "ss";
}

$sql_daftar = "
    SELECT u.`$col_id` AS id_ulasan,
           u.`$col_rating` AS rating_val,
           u.`$col_komentar` AS komentar_val,
           $select_u_nama
           $select_tgl
           $select_pelanggan,
           m.`$mcol_nama` AS nama_menu
    FROM ulasan u
    LEFT JOIN menu m ON u.`$col_menu` = m.`$mcol_id`
    $join_users
";

if (!empty($where_clauses)) {
    $sql_daftar .= " WHERE " . implode(" AND ", $where_clauses);
}

$sql_daftar .= " ORDER BY u.`$col_id` DESC";

$daftar_ulasan = [];
if (!empty($params)) {
    $stmt_d = mysqli_prepare($conn, $sql_daftar);
    if ($stmt_d) {
        mysqli_stmt_bind_param($stmt_d, $types, ...$params);
        mysqli_stmt_execute($stmt_d);
        $res_d = mysqli_stmt_get_result($stmt_d);
        if ($res_d) {
            while ($r = mysqli_fetch_assoc($res_d)) {
                $daftar_ulasan[] = $r;
            }
        }
        mysqli_stmt_close($stmt_d);
    }
} else {
    $res_d = mysqli_query($conn, $sql_daftar);
    if ($res_d) {
        while ($r = mysqli_fetch_assoc($res_d)) {
            $daftar_ulasan[] = $r;
        }
    }
}

$nama_admin = $_SESSION['user']['nama'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rating & Ulasan - Pizza Gaza Admin</title>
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

        /* SIDEBAR (selaras dengan admin/index.php) */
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

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }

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
            gap: 12px;
            background: #ffffff;
            padding: 8px 16px;
            border-radius: 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .topbar-profile .avatar {
            width: 32px;
            height: 32px;
            background-color: #e53935;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-icon.amber { background: #fff8e1; color: #f59e0b; }
        .stat-icon.red { background: #ffebee; color: #e53935; }
        .stat-icon.blue { background: #e3f2fd; color: #2196f3; }

        .stat-info h3 {
            font-size: 12px;
            color: #888;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .stat-info p {
            font-size: 20px;
            font-weight: bold;
            color: #222;
        }

        .panel {
            background: #ffffff;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            margin-bottom: 24px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .panel-header h3 {
            font-size: 16px;
            color: #222;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success { background: #e8f5e9; color: #2e7d32; }
        .alert-danger { background: #ffebee; color: #c62828; }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        select, input[type="text"], textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
            background: #fff;
        }

        textarea {
            min-height: 95px;
            resize: vertical;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-primary { background: #e53935; color: #fff; padding: 10px 18px; }
        .btn-primary:hover { background: #c62828; }

        .btn-cancel { background: #e5e7eb; color: #374151; padding: 10px 16px; }
        .btn-cancel:hover { background: #d1d5db; }

        .btn-edit { background: #e3f2fd; color: #1976d2; }
        .btn-edit:hover { background: #1976d2; color: #fff; }

        .btn-del { background: #ffebee; color: #d32f2f; }
        .btn-del:hover { background: #d32f2f; color: #fff; }

        .filter-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-bottom: 18px;
        }

        .filter-pill {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            background: #f3f4f6;
            color: #374151;
        }

        .filter-pill.active, .filter-pill:hover {
            background: #e53935;
            color: #fff;
        }

        .search-box {
            display: flex;
            gap: 8px;
            margin-left: auto;
        }

        .search-box input {
            width: 220px;
            padding: 7px 12px;
            font-size: 13px;
        }

        .table-custom {
            width: 100%;
            border-collapse: collapse;
        }

        .table-custom th,
        .table-custom td {
            padding: 12px;
            text-align: left;
            font-size: 13.5px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: top;
        }

        .table-custom th {
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
        }

        .stars {
            color: #f59e0b;
            white-space: nowrap;
            font-size: 13px;
        }

        .menu-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
        }

        .menu-summary-card {
            background: #f9fafb;
            border: 1px solid #eef0f3;
            border-radius: 10px;
            padding: 14px;
        }

        .menu-summary-card h4 {
            font-size: 14px;
            color: #1f2937;
            margin-bottom: 6px;
        }

        .menu-summary-meta {
            font-size: 12.5px;
            color: #6b7280;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            .search-box {
                margin-left: 0;
                width: 100%;
            }
            .search-box input {
                flex: 1;
            }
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
                <li><a href="keranjang.php"><i class="fa-solid fa-cart-shopping"></i> Keranjang</a></li>
                <li><a href="pesanan.php"><i class="fa-solid fa-box"></i> Pesanan</a></li>
                <li><a href="laporan_penjualan.php"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan Penjualan</a></li>
                <li class="active"><a href="edit_ulasan.php"><i class="fa-solid fa-star"></i> Rating &amp; Ulasan</a></li>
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
        <header class="topbar">
            <div class="topbar-title">
                <h2>Rating &amp; Ulasan Pelanggan</h2>
                <p>Pantau rata-rata bintang menu, perbarui ulasan, atau hapus komentar tidak pantas.</p>
            </div>
            <div class="topbar-profile">
                <div class="avatar"><?= strtoupper(substr($nama_admin, 0, 1)); ?></div>
                <span style="font-size: 14px; font-weight: 600;"><?= htmlspecialchars($nama_admin); ?></span>
            </div>
        </header>

        <?php if ($status === 'updated'): ?>
            <div class="alert alert-success">Ulasan pelanggan berhasil diperbarui.</div>
        <?php elseif ($status === 'deleted'): ?>
            <div class="alert alert-success">Ulasan pelanggan berhasil dihapus.</div>
        <?php elseif ($status === 'invalid'): ?>
            <div class="alert alert-danger">Rating harus 1–5 bintang dan komentar tidak boleh kosong.</div>
        <?php elseif ($status === 'error'): ?>
            <div class="alert alert-danger">Terjadi kesalahan saat memproses data ulasan.</div>
        <?php endif; ?>

        <!-- RINGKASAN STATISTIK -->
        <section class="cards-grid">
            <div class="stat-card">
                <div class="stat-icon amber"><i class="fa-solid fa-star"></i></div>
                <div class="stat-info">
                    <h3>Rata-Rata Rating</h3>
                    <p><?= number_format($rata_rata_rating, 1); ?> / 5.0</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fa-solid fa-comment-dots"></i></div>
                <div class="stat-info">
                    <h3>Total Ulasan</h3>
                    <p><?= $total_ulasan; ?></p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="fa-solid fa-utensils"></i></div>
                <div class="stat-info">
                    <h3>Menu Terulas</h3>
                    <p><?= count($ringkasan_menu); ?></p>
                </div>
            </div>
        </section>

        <!-- FORM EDIT ULASAN (Tampil saat tombol Edit diklik) -->
        <?php if ($data_edit): ?>
            <section class="panel" style="border-left: 4px solid #e53935;">
                <div class="panel-header">
                    <h3>Edit Ulasan #<?= (int) $data_edit['id']; ?></h3>
                </div>
                <form method="POST" action="edit_ulasan.php">
                    <input type="hidden" name="id_ulasan" value="<?= (int) $data_edit['id']; ?>">

                    <div class="form-group">
                        <label>Rating (Bintang 1 - 5)</label>
                        <select name="rating" required>
                            <?php for ($b = 5; $b >= 1; $b--): ?>
                                <option value="<?= $b; ?>" <?= ($data_edit['rating'] === $b) ? 'selected' : ''; ?>>
                                    <?= $b; ?> Bintang
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Komentar Ulasan</label>
                        <textarea name="komentar" required><?= htmlspecialchars($data_edit['komentar']); ?></textarea>
                    </div>

                    <button type="submit" name="simpan_edit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                    <a href="edit_ulasan.php" class="btn btn-cancel">Batal</a>
                </form>
            </section>
        <?php endif; ?>

        <!-- RINGKASAN RATING PER MENU -->
        <section class="panel">
            <div class="panel-header">
                <h3>Ringkasan Rating per Menu</h3>
            </div>
            <?php if (!empty($ringkasan_menu)): ?>
                <div class="menu-summary-grid">
                    <?php foreach ($ringkasan_menu as $rm): ?>
                        <div class="menu-summary-card">
                            <h4><?= htmlspecialchars($rm['nama_menu']); ?></h4>
                            <div class="menu-summary-meta">
                                <span><i class="fa-solid fa-star" style="color:#f59e0b;"></i> <strong><?= number_format($rm['rata_rating'], 1); ?></strong> / 5.0</span>
                                <span><?= (int) $rm['jumlah_ulasan']; ?> ulasan</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="font-size: 13.5px; color: #777;">Belum ada data ulasan per menu.</p>
            <?php endif; ?>
        </section>

        <!-- DAFTAR ULASAN PELANGGAN -->
        <section class="panel">
            <div class="panel-header">
                <h3>Daftar Ulasan Masuk</h3>
            </div>

            <div class="filter-row">
                <a href="edit_ulasan.php<?= $cari_keyword !== '' ? '?q=' . urlencode($cari_keyword) : ''; ?>"
                   class="filter-pill <?= $filter_rating === 0 ? 'active' : ''; ?>">Semua Bintang</a>
                <?php for ($r = 5; $r >= 1; $r--): ?>
                    <a href="edit_ulasan.php?rating=<?= $r; ?><?= $cari_keyword !== '' ? '&q=' . urlencode($cari_keyword) : ''; ?>"
                       class="filter-pill <?= $filter_rating === $r ? 'active' : ''; ?>">
                        <?= $r; ?> ★
                    </a>
                <?php endfor; ?>

                <form method="GET" action="edit_ulasan.php" class="search-box">
                    <?php if ($filter_rating > 0): ?>
                        <input type="hidden" name="rating" value="<?= $filter_rating; ?>">
                    <?php endif; ?>
                    <input type="text" name="q" placeholder="Cari menu atau komentar..." value="<?= htmlspecialchars($cari_keyword); ?>">
                    <button type="submit" class="btn btn-primary" style="padding: 7px 14px;">Cari</button>
                </form>
            </div>

            <table class="table-custom">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Menu</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($daftar_ulasan)): ?>
                        <?php foreach ($daftar_ulasan as $u): ?>
                            <?php
                                $rating_val = max(1, min(5, (int) ($u['rating_val'] ?? 5)));
                                $pelanggan_tampil = trim((string) ($u['nama_pelanggan_ulasan'] ?? ''));
                                if ($pelanggan_tampil === '') {
                                    $pelanggan_tampil = trim((string) ($u['nama_pelanggan_join'] ?? ''));
                                }
                                if ($pelanggan_tampil === '') {
                                    $pelanggan_tampil = 'Pelanggan';
                                }
                            ?>
                            <tr>
                                <td><strong>#U<?= (int) $u['id_ulasan']; ?></strong></td>
                                <td><?= htmlspecialchars($pelanggan_tampil); ?></td>
                                <td><?= htmlspecialchars($u['nama_menu'] ?: 'Menu'); ?></td>
                                <td>
                                    <div class="stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="<?= $i <= $rating_val ? 'fa-solid' : 'fa-regular'; ?> fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars((string) ($u['komentar_val'] ?? '')); ?></td>
                                <td style="color:#6b7280; font-size:12.5px; white-space:nowrap;">
                                    <?= !empty($u['tgl_ulasan']) ? htmlspecialchars(date('d/m/Y', strtotime($u['tgl_ulasan']))) : '-'; ?>
                                </td>
                                <td style="white-space:nowrap;">
                                    <a href="edit_ulasan.php?edit=<?= (int) $u['id_ulasan']; ?>" class="btn btn-edit">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>
                                    <a href="edit_ulasan.php?hapus=<?= (int) $u['id_ulasan']; ?>"
                                       class="btn btn-del"
                                       onclick="return confirm('Yakin ingin menghapus ulasan ini?');">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center; color:#888; padding:24px;">
                                Belum ada ulasan yang cocok dengan filter saat ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>