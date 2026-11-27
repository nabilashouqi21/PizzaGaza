<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

$user_id = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null;

if (!$user_id) {
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// Proses simpan data saat tombol submit diklik
if (isset($_POST['update_profile'])) {
    $nama = trim($_POST['nama']);
    $telepon = trim($_POST['telepon']);
    $alamat = trim($_POST['alamat']);

    $nama = mysqli_real_escape_string($conn, $nama);
    $telepon = mysqli_real_escape_string($conn, $telepon);
    $alamat = mysqli_real_escape_string($conn, $alamat);

    $update = mysqli_query($conn, "UPDATE users SET nama='$nama', telepon='$telepon', alamat='$alamat' WHERE id='$user_id'");

    if ($update) {
        $success = "Profil berhasil diperbarui!";
        // Perbarui data session
        if (isset($_SESSION['user'])) {
            $_SESSION['user']['nama'] = $nama;
            $_SESSION['user']['telepon'] = $telepon;
            $_SESSION['user']['alamat'] = $alamat;
        }
    } else {
        $error = "Gagal memperbarui profil. Pastikan kolom 'telepon' dan 'alamat' sudah ada di tabel users.";
    }
}

// Ambil data terbaru
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id' LIMIT 1");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Pizza Gaza</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #fdf8f5; color: #333; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 15px 40px; background-color: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar .logo { display: flex; align-items: center; gap: 8px; text-decoration: none; }
        .navbar .logo img { height: 38px; width: auto; }
        .navbar .logo span { font-weight: bold; font-size: 20px; color: #e53935; }
        .nav-menu a { text-decoration: none; color: #333; margin-left: 20px; font-weight: 500; }
        .container { max-width: 550px; margin: 40px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .card h2 { color: #e53935; margin-bottom: 20px; font-size: 22px; text-align: center; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: #444; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px 14px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px; outline: none; }
        .form-group input:focus, .form-group textarea:focus { border-color: #e53935; }
        .btn-submit { width: 100%; background: #e53935; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 15px; }
        .btn-submit:hover { background: #b71c1c; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">
        <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Logo" onerror="this.style.display='none'">
        <span>Pizza Gaza</span>
    </a>
    <div class="nav-menu">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="cart.php"> Keranjang</a>
        <a href="profile.php">Profile</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2> Edit Profil Saya</h2>

        <?php if (!empty($success)): ?>
            <div class="alert-success"><?= $success; ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert-error"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($user['nama'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Nomor Telepon / HP</label>
                <input type="text" name="telepon" placeholder="Contoh: 08123456789" value="<?= htmlspecialchars($user['telepon'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Alamat Pengiriman</label>
                <textarea name="alamat" rows="4" placeholder="Masukkan alamat lengkap pengiriman..." required><?= htmlspecialchars($user['alamat'] ?? ''); ?></textarea>
            </div>

            <button type="submit" name="update_profile" class="btn-submit">Simpan Perubahan</button>
            <a href="profile.php" class="btn-back">Kembali ke Profil</a>
        </form>
    </div>
</div>

</body>
</html>