<?php
include '../config.php';

// Memastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek autentikasi session
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: menu.php");
    exit;
}

$id = intval($_GET['id']);

// Query perbaikan: Memeriksa berdasarkan id menu
$result = mysqli_query($conn, "SELECT * FROM menu WHERE id = $id");
$menu = mysqli_fetch_assoc($result);

if (!$menu) {
    die("Menu tidak ditemukan.");
}

$error = "";

if (isset($_POST['update'])) {

    $nama_menu = trim($_POST['nama_menu']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = intval($_POST['harga']);

    if (empty($nama_menu) || empty($deskripsi) || $harga <= 0) {
        $error = "Semua data harus diisi dengan benar.";
    } else {

        $nama_menu = mysqli_real_escape_string($conn, $nama_menu);
        $deskripsi = mysqli_real_escape_string($conn, $deskripsi);

        // Jika tidak mengganti foto
        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] == UPLOAD_ERR_NO_FILE) {

            $query = mysqli_query(
                $conn,
                "UPDATE menu SET
                    nama_menu = '$nama_menu',
                    deskripsi = '$deskripsi',
                    harga = $harga
                 WHERE id = $id"
            );

        } else {

            $namaFile   = $_FILES['foto']['name'];
            $tmpFile    = $_FILES['foto']['tmp_name'];
            $ukuranFile = $_FILES['foto']['size'];

            $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ext, $allowed)) {
                $error = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
                $query = false;
            } elseif ($ukuranFile > 5 * 1024 * 1024) {
                $error = "Ukuran foto maksimal 5 MB.";
                $query = false;
            } else {

                $namaFotoBaru = uniqid('pizza_') . '.' . $ext;
                $folderUpload = __DIR__ . '/../assets/img/';

                if (!is_dir($folderUpload)) {
                    mkdir($folderUpload, 0777, true);
                }

                if (move_uploaded_file($tmpFile, $folderUpload . $namaFotoBaru)) {

                    // Hapus foto lama jika ada
                    if (!empty($menu['foto'])) {
                        $fotoLama = $folderUpload . $menu['foto'];
                        if (file_exists($fotoLama)) {
                            unlink($fotoLama);
                        }
                    }

                    $namaFotoBaru = mysqli_real_escape_string($conn, $namaFotoBaru);

                    $query = mysqli_query(
                        $conn,
                        "UPDATE menu SET
                            nama_menu = '$nama_menu',
                            deskripsi = '$deskripsi',
                            harga = $harga,
                            foto = '$namaFotoBaru'
                         WHERE id = $id"
                    );

                } else {
                    $error = "Gagal mengupload foto.";
                    $query = false;
                }
            }
        }

        if ($query) {
            header("Location: menu.php");
            exit;
        } elseif ($error == "") {
            $error = "Gagal mengubah menu: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pizza - PizzaKu</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<nav class="navbar">
    <div class="logo">
        🍕 PizzaKu Admin
    </div>
    <div class="nav-menu">
        <a href="index.php">Dashboard</a>
        <a href="menu.php">Menu</a>
        <a href="pesanan.php">Pesanan</a>
    </div>
</nav>

<div class="container" style="max-width:700px">
    <h1>✏️ Edit Pizza</h1>
    <br>

    <?php if ($error): ?>
        <div class="alert">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Nama Pizza</label>
            <input 
                type="text" 
                name="nama_menu" 
                value="<?= htmlspecialchars($menu['nama_menu'] ?? ''); ?>" 
                required
            >
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea 
                name="deskripsi" 
                rows="5" 
                required
            ><?= htmlspecialchars($menu['deskripsi'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input 
                type="number" 
                name="harga" 
                value="<?= $menu['harga'] ?? 0; ?>" 
                min="1" 
                required
            >
        </div>

        <?php if (!empty($menu['foto'])): ?>
            <div class="form-group">
                <label>Foto Saat Ini</label>
                <br>
                <img 
                    src="../assets/img/<?= htmlspecialchars($menu['foto']); ?>" 
                    style="width:200px; height:150px; object-fit:cover; border-radius:12px; margin-top:10px;"
                >
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label>Ganti Foto</label>
            <input 
                type="file" 
                name="foto" 
                accept="image/jpeg,image/png,image/webp"
            >
            <small>Kosongkan jika tidak ingin mengganti foto.</small>
        </div>

        <button type="submit" name="update" class="btn btn-success">
            💾 Simpan Perubahan
        </button>

        <a href="menu.php" class="btn btn-dark">
            Kembali
        </a>

    </form>
</div>

</body>
</html>