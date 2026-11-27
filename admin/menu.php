<?php
include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$success = "";
$error = "";

// PROSES EDIT MENU
if (isset($_POST['update_menu'])) {
    $id        = intval($_POST['id']);
    $nama      = mysqli_real_escape_string($conn, trim($_POST['nama_menu']));
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $harga     = intval($_POST['harga']);
    $stok      = intval($_POST['stok']);
    $ukuran    = mysqli_real_escape_string($conn, trim($_POST['ukuran']));

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        $namaFile   = $_FILES['foto']['name'];
        $tmpFile    = $_FILES['foto']['tmp_name'];
        $ext        = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
        $namaFotoBaru = uniqid('pizza_') . '.' . $ext;
        
        move_uploaded_file($tmpFile, __DIR__ . '/../assets/img/' . $namaFotoBaru);
        
        $query = "UPDATE menu SET nama='$nama', deskripsi='$deskripsi', harga=$harga, stok=$stok, ukuran='$ukuran', gambar='$namaFotoBaru' WHERE id=$id";
    } else {
        $query = "UPDATE menu SET nama='$nama', deskripsi='$deskripsi', harga=$harga, stok=$stok, ukuran='$ukuran' WHERE id=$id";
    }

    if (mysqli_query($conn, $query)) {
        $success = "Menu berhasil diperbarui!";
    } else {
        $error = "Gagal memperbarui menu: " . mysqli_error($conn);
    }
}

$result = mysqli_query($conn, "SELECT * FROM menu ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Pizza Gaza Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; background-color: #f4f6f9; min-height: 100vh; color: #333; }

        /* SIDEBAR */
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

        /* KONTEN UTAMA */
        .main-content { margin-left: 260px; flex-grow: 1; padding: 25px 35px; }
        .top-nav { display: flex; justify-content: flex-end; align-items: center; margin-bottom: 25px; }
        .user-badge { background: #fff; padding: 6px 16px; border-radius: 20px; font-weight: bold; font-size: 13px; box-shadow: 0 2px 6px rgba(0,0,0,0.03); display: flex; align-items: center; gap: 8px; }
        .user-avatar { background: #e53935; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; }

        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .header-section h2 { font-size: 22px; font-weight: 700; color: #111; }
        .header-section p { color: #666; font-size: 13px; margin-top: 4px; }
        .btn-tambah { background-color: #e53935; color: white; padding: 10px 18px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 13px; box-shadow: 0 3px 8px rgba(229, 57, 53, 0.3); }

        /* GRID KARTU MENU */
        .pizza-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 20px; }
        .pizza-card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.04); display: flex; flex-direction: column; justify-content: space-between; }
        .pizza-img { width: 100%; height: 160px; background-color: #000; overflow: hidden; }
        .pizza-img img { width: 100%; height: 100%; object-fit: cover; }
        .pizza-info { padding: 15px; text-align: center; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .pizza-title { font-size: 15px; font-weight: bold; color: #222; margin-bottom: 4px; text-transform: capitalize; }
        .pizza-desc { font-size: 12px; color: #777; margin-bottom: 12px; line-height: 1.4; }
        
        .badge-container { display: flex; justify-content: center; gap: 6px; margin-bottom: 8px; flex-wrap: wrap; }
        .stok-badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; background-color: #e8f5e9; color: #2e7d32; }
        .stok-badge.empty { background-color: #ffebee; color: #c62828; }
        .ukuran-badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; background-color: #e3f2fd; color: #1565c0; }
        
        .pizza-price { font-weight: bold; color: #e53935; font-size: 15px; margin-bottom: 12px; }

        .card-actions { display: flex; gap: 8px; }
        .btn-action { padding: 8px; border-radius: 6px; border: none; font-size: 12px; font-weight: bold; flex: 1; text-align: center; cursor: pointer; text-decoration: none; }
        .btn-edit { background-color: #ff9800; color: white; }
        .btn-delete { background-color: #e53935; color: white; }

        /* MODAL EDIT */
        .modal { display: none; position: fixed; z-index: 200; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; }
        .modal-content { background: white; padding: 25px; border-radius: 12px; width: 100%; max-width: 450px; position: relative; }
        .modal-header { font-size: 18px; font-weight: bold; margin-bottom: 15px; color: #111; }
        .close-btn { position: absolute; right: 20px; top: 20px; font-size: 18px; cursor: pointer; color: #888; }
        .form-group { margin-bottom: 12px; text-align: left; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 4px; color: #444; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 13px; outline: none; }
        .btn-save { width: 100%; background-color: #e53935; color: white; border: none; padding: 10px; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 10px; }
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
                <li class="active"><a href="menu.php"><i class="fa-solid fa-pizza-slice"></i> Kelola Menu</a></li>
                <li><a href="keranjang.php"><i class="fa-solid fa-cart-shopping"></i> Keranjang</a></li>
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

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-nav">
            <div class="user-badge">
                <span class="user-avatar">A</span>
                Administrator
            </div>
        </div>

        <div class="header-section">
            <div>
                <h2>Kelola Menu Pizza</h2>
                <p>Daftar menu pizza, ukuran, dan jumlah stok yang tersedia di sistem.</p>
            </div>
            <a href="tambah_menu.php" class="btn-tambah">+ Tambah Pizza Baru</a>
        </div>

        <?php if (!empty($success)): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;"><?= $success; ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;"><?= $error; ?></div>
        <?php endif; ?>

        <!-- Grid Menu Pizza -->
        <div class="pizza-grid">
            <?php while ($row = mysqli_fetch_assoc($result)): 
                $nama   = $row['nama'] ?? $row['nama_menu'] ?? 'Pizza';
                $foto   = $row['gambar'] ?? $row['foto'] ?? 'default.jpg';
                $stok   = $row['stok'] ?? 0;
                $ukuran = $row['ukuran'] ?? 'Regular';
            ?>
                <div class="pizza-card">
                    <div class="pizza-img">
                        <img src="../assets/img/<?= htmlspecialchars($foto); ?>" onerror="this.src='https://via.placeholder.com/230x160?text=Pizza+Gaza';">
                    </div>
                    <div class="pizza-info">
                        <div>
                            <div class="pizza-title"><?= htmlspecialchars($nama); ?></div>
                            <div class="pizza-desc"><?= htmlspecialchars(substr($row['deskripsi'] ?? '', 0, 45)) . '...'; ?></div>
                        </div>
                        <div>
                            <div class="badge-container">
                                <span class="ukuran-badge">📏 <?= htmlspecialchars($ukuran); ?></span>
                                <?php if ($stok > 0): ?>
                                    <span class="stok-badge">📦 Stok: <?= $stok; ?></span>
                                <?php else: ?>
                                    <span class="stok-badge empty">❌ Habis</span>
                                <?php endif; ?>
                            </div>

                            <div class="pizza-price">Rp <?= number_format($row['harga'] ?? 0, 0, ',', '.'); ?></div>
                            
                            <div class="card-actions">
                                <button type="button" class="btn-action btn-edit" onclick="openEditModal(<?= htmlspecialchars(json_encode($row)); ?>)">✏️ Edit</button>
                                <a href="hapus_menu.php?id=<?= $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Hapus menu ini?')">🗑️ Hapus</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- MODAL POP-UP EDIT DENGAN HARGA OTOMATIS -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeEditModal()">&times;</span>
            <div class="modal-header">✏️ Edit Pizza & Harga Otomatis</div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-group">
                    <label>Nama Pizza</label>
                    <input type="text" name="nama_menu" id="edit_nama" required>
                </div>

                <div class="form-group">
                    <label>Ukuran Pizza</label>
                    <select name="ukuran" id="edit_ukuran" required onchange="hitungHargaOtomatis()">
                        <option value="Small">Small (-Rp 10.000)</option>
                        <option value="Medium">Medium (+Rp 15.000)</option>
                        <option value="Large">Large (+Rp 30.000)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label>Harga (Rp) <small style="color:#e53935;">*Menyesuaikan otomatis</small></label>
                    <input type="number" name="harga" id="edit_harga" min="1" required oninput="perbaruiHargaDasar(this.value)">
                </div>

                <div class="form-group">
                    <label>Jumlah Stok</label>
                    <input type="number" name="stok" id="edit_stok" min="0" required>
                </div>

                <div class="form-group">
                    <label>Ganti Foto (Opsional)</label>
                    <input type="file" name="foto" accept="image/*">
                </div>

                <button type="submit" name="update_menu" class="btn-save">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <script>
        let hargaDasarMaster = 0; // Menyimpan patokan harga dasar

        function openEditModal(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nama').value = data.nama || data.nama_menu || '';
            document.getElementById('edit_ukuran').value = data.ukuran || 'Small';
            document.getElementById('edit_deskripsi').value = data.deskripsi || '';
            
            let hargaSekarang = parseInt(data.harga) || 0;
            document.getElementById('edit_harga').value = hargaSekarang;
            document.getElementById('edit_stok').value = data.stok || 0;

            let ukuranAktif = document.getElementById('edit_ukuran').value;
            hargaDasarMaster = hitungKembaliHargaDasar(hargaSekarang, ukuranAktif);

            document.getElementById('editModal').style.display = 'flex';
        }

        function hitungKembaliHargaDasar(harga, ukuran) {
            if (ukuran === 'Small') return harga + 10000;
            if (ukuran === 'Medium') return harga - 15000;
            if (ukuran === 'Large') return harga - 30000;
            return harga;
        }

        function perbaruiHargaDasar(val) {
            let nilai = parseInt(val) || 0;
            let ukuranAktif = document.getElementById('edit_ukuran').value;
            hargaDasarMaster = hitungKembaliHargaDasar(nilai, ukuranAktif);
        }

        function hitungHargaOtomatis() {
            let ukuranBaru = document.getElementById('edit_ukuran').value;
            let inputHarga = document.getElementById('edit_harga');
            
            if (hargaDasarMaster <= 0) {
                hargaDasarMaster = parseInt(inputHarga.value) || 50000;
            }

            let hargaTarget = hargaDasarMaster;
            if (ukuranBaru === 'Small') hargaTarget = hargaDasarMaster - 10000;
            else if (ukuranBaru === 'Medium') hargaTarget = hargaDasarMaster + 15000;
            else if (ukuranBaru === 'Large') hargaTarget = hargaDasarMaster + 30000;

            inputHarga.value = hargaTarget > 0 ? hargaTarget : 10000;
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        window.onclick = function(event) {
            var modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeEditModal();
            }
        }
    </script>
</body>
</html>