<?php
session_start();
include '../config.php'; // Sesuaikan jika nama file koneksi kamu '../koneksi.php'

$status = $_GET['status'] ?? '';
$upload_dir = '../assets/img/artikel/';

// Buat folder upload otomatis jika belum ada
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// 1. PROSES TAMBAH ARTIKEL
if (isset($_POST['tambah_artikel'])) {
    $judul    = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? 'Tips & Kuliner');
    $isi      = trim($_POST['isi'] ?? '');
    $penulis  = $_SESSION['nama'] ?? 'Admin Pizza Gaza';
    $nama_gambar = '';

    // Upload gambar jika ada
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $nama_gambar = 'artikel_' . time() . '_' . rand(100, 999) . '.' . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $nama_gambar);
        }
    }

    if ($judul !== '' && $isi !== '') {
        $stmt = mysqli_prepare($conn, "INSERT INTO artikel (judul, kategori, gambar, isi, penulis) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $judul, $kategori, $nama_gambar, $isi, $penulis);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: kelola_artikel.php?status=" . ($ok ? "added" : "error"));
        exit;
    }

    header("Location: kelola_artikel.php?status=invalid");
    exit;
}

// 2. PROSES SIMPAN EDIT ARTIKEL
if (isset($_POST['simpan_edit'])) {
    $id_artikel  = (int) ($_POST['id_artikel'] ?? 0);
    $judul       = trim($_POST['judul'] ?? '');
    $kategori    = trim($_POST['kategori'] ?? 'Tips & Kuliner');
    $isi         = trim($_POST['isi'] ?? '');
    $gambar_lama = $_POST['gambar_lama'] ?? '';
    $nama_gambar = $gambar_lama;

    // Jika upload gambar baru, ganti gambar lama
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $nama_gambar = 'artikel_' . time() . '_' . rand(100, 999) . '.' . $ext;
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $nama_gambar)) {
                if ($gambar_lama !== '' && file_exists($upload_dir . $gambar_lama)) {
                    unlink($upload_dir . $gambar_lama);
                }
            }
        }
    }

    if ($id_artikel > 0 && $judul !== '' && $isi !== '') {
        $stmt = mysqli_prepare($conn, "UPDATE artikel SET judul = ?, kategori = ?, gambar = ?, isi = ? WHERE id_artikel = ?");
        mysqli_stmt_bind_param($stmt, "ssssi", $judul, $kategori, $nama_gambar, $isi, $id_artikel);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: kelola_artikel.php?status=" . ($ok ? "updated" : "error"));
        exit;
    }

    header("Location: kelola_artikel.php?status=invalid");
    exit;
}

// 3. PROSES HAPUS ARTIKEL
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    if ($id_hapus > 0) {
        // Ambil nama gambar dulu untuk dihapus dari folder
        $q_img = mysqli_query($conn, "SELECT gambar FROM artikel WHERE id_artikel = $id_hapus LIMIT 1");
        if ($q_img && $row_img = mysqli_fetch_assoc($q_img)) {
            if (!empty($row_img['gambar']) && file_exists($upload_dir . $row_img['gambar'])) {
                unlink($upload_dir . $row_img['gambar']);
            }
        }

        $stmt = mysqli_prepare($conn, "DELETE FROM artikel WHERE id_artikel = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_hapus);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: kelola_artikel.php?status=" . ($ok ? "deleted" : "error"));
        exit;
    }
}

// 4. AMBIL DATA UNTUK MODE EDIT (jika tombol Edit diklik)
$data_edit = null;
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    if ($id_edit > 0) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM artikel WHERE id_artikel = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $id_edit);
        mysqli_stmt_execute($stmt);
        $res_edit = mysqli_stmt_get_result($stmt);
        if ($res_edit && mysqli_num_rows($res_edit) > 0) {
            $data_edit = mysqli_fetch_assoc($res_edit);
        }
        mysqli_stmt_close($stmt);
    }
}

// 5. AMBIL SEMUA DAFTAR ARTIKEL
$query_artikel = mysqli_query($conn, "SELECT * FROM artikel ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Blog & Artikel - Pizza Gaza Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            background: #f4f6f9;
            color: #222;
            min-height: 100vh;
        }

        /* Sidebar */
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

        /* Main Content */
        .main {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 28px 32px;
        }

        .page-header { margin-bottom: 22px; }
        .page-header h1 { font-size: 24px; color: #111827; }
        .page-header p { font-size: 14px; color: #6b7280; margin-top: 4px; }

        .card {
            background: #fff;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            margin-bottom: 24px;
        }

        .card h3 {
            font-size: 17px;
            color: #111827;
            margin-bottom: 16px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 16px;
            margin-bottom: 14px;
        }

        .form-group { margin-bottom: 14px; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        input[type="text"], select, textarea, input[type="file"] {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
            background: #fff;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
            line-height: 1.5;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-primary { background: #e53935; color: #fff; padding: 10px 18px; }
        .btn-primary:hover { background: #c62828; }

        .btn-edit { background: #e0f2fe; color: #0369a1; }
        .btn-edit:hover { background: #0284c7; color: #fff; }

        .btn-del { background: #fee2e2; color: #dc2626; }
        .btn-del:hover { background: #dc2626; color: #fff; }

        .btn-cancel { background: #e5e7eb; color: #374151; padding: 10px 18px; }

        table { width: 100%; border-collapse: collapse; }
        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            font-size: 12px;
            text-transform: uppercase;
            color: #6b7280;
            letter-spacing: 0.4px;
        }

        .thumb-artikel {
            width: 72px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .badge-kat {
            background: #fef3c7;
            color: #b45309;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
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
                <li><a href="edit_ulasan.php"><i class="fa-solid fa-star"></i> Rating &amp; Ulasan</a></li>
                <li class="active"><a href="kelola_artikel.php"><i class="fa-solid fa-newspaper"></i> Blog &amp; Artikel</a></li>
                <li><a href="chat.php"><i class="fa-solid fa-comments"></i> Chat Bantuan</a></li>
                <li><a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> Website</a></li>
            </ul>
        </div>

        <div class="sidebar-logout">
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">
        <div class="page-header">
            <h1>Kelola Blog & Artikel</h1>
            <p>Tambah, perbarui, atau hapus artikel kuliner, promo, dan berita untuk halaman Blog pelanggan.</p>
        </div>

        <?php if ($status === 'added'): ?>
            <div class="alert alert-success">Artikel baru berhasil diterbitkan!</div>
        <?php elseif ($status === 'updated'): ?>
            <div class="alert alert-success">Perubahan artikel berhasil disimpan!</div>
        <?php elseif ($status === 'deleted'): ?>
            <div class="alert alert-success">Artikel berhasil dihapus.</div>
        <?php elseif ($status === 'invalid'): ?>
            <div class="alert alert-danger">Judul dan isi artikel wajib diisi.</div>
        <?php elseif ($status === 'error'): ?>
            <div class="alert alert-danger">Terjadi kesalahan saat memproses artikel.</div>
        <?php endif; ?>

        <!-- FORM TAMBAH / EDIT ARTIKEL (Otomatis menyesuaikan mode) -->
        <div class="card" style="<?= $data_edit ? 'border-left: 4px solid #0284c7;' : 'border-left: 4px solid #e53935;'; ?>">
            <h3>
                <?= $data_edit ? 'Edit Artikel: ' . htmlspecialchars($data_edit['judul']) : 'Tambah Artikel Baru'; ?>
            </h3>

            <form method="POST" action="kelola_artikel.php" enctype="multipart/form-data">
                <?php if ($data_edit): ?>
                    <input type="hidden" name="id_artikel" value="<?= (int) $data_edit['id_artikel']; ?>">
                    <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($data_edit['gambar'] ?? ''); ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Judul Artikel *</label>
                        <input type="text" name="judul" placeholder="Contoh: Rahasia Adonan Pizza Renyah di Luar Lembut di Dalam"
                               value="<?= htmlspecialchars($data_edit['judul'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <?php $kat_aktif = $data_edit['kategori'] ?? 'Tips & Kuliner'; ?>
                        <select name="kategori">
                            <option value="Tips & Kuliner" <?= $kat_aktif === 'Tips & Kuliner' ? 'selected' : ''; ?>>Tips & Kuliner</option>
                            <option value="Cerita Menu" <?= $kat_aktif === 'Cerita Menu' ? 'selected' : ''; ?>>Cerita Menu</option>
                            <option value="Berita Toko" <?= $kat_aktif === 'Berita Toko' ? 'selected' : ''; ?>>Berita Toko</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Gambar Sampul (JPG, PNG, WEBP) <?= $data_edit ? '— Kosongkan jika tidak ingin mengganti gambar' : ''; ?></label>
                    <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                    <?php if (!empty($data_edit['gambar'])): ?>
                        <div style="margin-top: 8px; display: flex; align-items: center; gap: 10px;">
                            <img src="../assets/img/artikel/<?= htmlspecialchars($data_edit['gambar']); ?>" class="thumb-artikel" alt="Preview">
                            <span style="font-size: 12px; color: #6b7280;">Gambar saat ini</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Isi Artikel *</label>
                    <textarea name="isi" placeholder="Tulis isi lengkap artikel di sini..." required><?= htmlspecialchars($data_edit['isi'] ?? ''); ?></textarea>
                </div>

                <?php if ($data_edit): ?>
                    <button type="submit" name="simpan_edit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="kelola_artikel.php" class="btn btn-cancel">Batal Edit</a>
                <?php else: ?>
                    <button type="submit" name="tambah_artikel" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Terbitkan Artikel
                    </button>
                <?php endif; ?>
            </form>
        </div>

        <!-- DAFTAR ARTIKEL -->
        <div class="card">
            <h3>Daftar Artikel Terbit</h3>
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Judul & Cuplikan</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($query_artikel && mysqli_num_rows($query_artikel) > 0): ?>
                        <?php while ($art = mysqli_fetch_assoc($query_artikel)): ?>
                        <tr>
                            <td>
                                <?php if (!empty($art['gambar'])): ?>
                                    <img src="../assets/img/artikel/<?= htmlspecialchars($art['gambar']); ?>" class="thumb-artikel" alt="Thumb">
                                <?php else: ?>
                                    <div class="thumb-artikel" style="display:flex;align-items:center;justify-content:center;background:#f3f4f6;color:#9ca3af;font-size:11px;">No Img</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($art['judul']); ?></strong>
                                <p style="font-size: 12px; color: #6b7280; margin-top: 4px;">
                                    <?= htmlspecialchars(mb_strimwidth(strip_tags($art['isi']), 0, 95, '...')); ?>
                                </p>
                            </td>
                            <td><span class="badge-kat"><?= htmlspecialchars($art['kategori']); ?></span></td>
                            <td style="font-size: 13px; color: #6b7280;">
                                <?= date('d/m/Y', strtotime($art['tanggal'])); ?>
                            </td>
                            <td>
                                <a href="kelola_artikel.php?edit=<?= (int) $art['id_artikel']; ?>" class="btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="kelola_artikel.php?hapus=<?= (int) $art['id_artikel']; ?>"
                                   class="btn btn-del"
                                   onclick="return confirm('Yakin ingin menghapus artikel ini?');">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #6b7280; padding: 24px;">
                                Belum ada artikel. Silakan tulis artikel pertama kamu di form atas!
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>