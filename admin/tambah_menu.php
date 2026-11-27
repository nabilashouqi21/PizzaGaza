<?php

include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$error = "";

if (isset($_POST['simpan'])) {

    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    $ukuran = trim($_POST['ukuran']); // Ambil data ukuran dari form

    // Cek data teks & ukuran
    if (
        empty($nama) ||
        empty($deskripsi) ||
        empty($ukuran) ||
        $harga <= 0
    ) {

        $error = "Semua data harus diisi dengan benar.";

    } elseif (
        !isset($_FILES['gambar']) ||
        $_FILES['gambar']['error'] !== UPLOAD_ERR_OK
    ) {

        $error = "Foto produk wajib diupload.";

    } else {

        // Ambil informasi file
        $namaFile = $_FILES['gambar']['name'];
        $tmpFile = $_FILES['gambar']['tmp_name'];
        $ukuranFile = $_FILES['gambar']['size'];

        // Ambil ekstensi
        $ext = strtolower(
            pathinfo($namaFile, PATHINFO_EXTENSION)
        );

        // Format yang diperbolehkan
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed)) {

            $error = "Format foto harus JPG, JPEG, PNG, atau WEBP.";

        } elseif ($ukuranFile > 5 * 1024 * 1024) {

            $error = "Ukuran foto maksimal 5 MB.";

        } else {

            // Buat nama file baru agar tidak bentrok
            $namaGambar = uniqid('pizza_') . '.' . $ext;

            // Folder tempat menyimpan gambar
            $folderUpload = __DIR__ . '/../assets/img/';

            // Buat folder jika belum ada
            if (!is_dir($folderUpload)) {
                mkdir($folderUpload, 0777, true);
            }

            // Pindahkan gambar
            if (move_uploaded_file(
                $tmpFile,
                $folderUpload . $namaGambar
            )) {

                // Escape data
                $nama = mysqli_real_escape_string($conn, $nama);
                $deskripsi = mysqli_real_escape_string($conn, $deskripsi);
                $ukuran = mysqli_real_escape_string($conn, $ukuran);
                $namaGambar = mysqli_real_escape_string($conn, $namaGambar);

                // Simpan ke database (sudah termasuk kolom ukuran dan harga spesifiknya)
                $query = mysqli_query(
                    $conn,
                    "INSERT INTO menu
                    (
                        nama,
                        deskripsi,
                        harga,
                        ukuran,
                        gambar,
                        stok
                    )
                    VALUES
                    (
                        '$nama',
                        '$deskripsi',
                        $harga,
                        '$ukuran',
                        '$namaGambar',
                        $stok
                    )"
                );

                if ($query) {

                    header("Location: menu.php");
                    exit;

                } else {

                    // Hapus gambar jika database gagal
                    unlink($folderUpload . $namaGambar);

                    $error =
                        "Gagal menambahkan menu: " .
                        mysqli_error($conn);
                }

            } else {

                $error = "Gagal mengupload foto.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Tambah Pizza - PizzaKu
    </title>

    <link
        rel="stylesheet"
        href="../assets/style.css"
    >

</head>

<body>


<nav class="navbar">

    <div class="logo">
        <a href="index.php" style="display: flex; align-items: center; text-decoration: none; color: inherit;">
            <img src="../assets/img/logo_pizza_gaza.jpg.png" alt="Pizza Gaza Logo" style="height: 38px; width: auto; object-fit: contain;" onerror="this.style.display='none'">
            <span style="font-weight: bold; font-size: 20px; color: #e53935; margin-left: 8px;">Pizza Gaza Admin</span>
        </a>
    </div>

    <div class="nav-menu">

        <a href="index.php">
            Dashboard
        </a>

        <a href="menu.php">
            Menu
        </a>

        <a href="pesanan.php">
            Pesanan
        </a>

    </div>

</nav>


<div
    class="container"
    style="max-width:700px"
>

    <h1>
        ➕ Tambah Pizza
    </h1>

    <br>


    <?php if ($error): ?>

        <div class="alert">

            <?= htmlspecialchars($error); ?>

        </div>

    <?php endif; ?>


    <form method="POST" enctype="multipart/form-data">


        <div class="form-group">

            <label>
                Nama Pizza
            </label>

            <input
                type="text"
                name="nama"
                placeholder="Contoh: Pizza beef"
                required
            >

        </div>

        <!-- Pilihan Ukuran Pizza -->
        <div class="form-group">
            <label>Ukuran Pizza</label>
            <select name="ukuran" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px;">
                <option value="Small">Small (Kecil)</option>
                <option value="Medium">Medium</option>
                <option value="Large">Large (Besar)</option>
            </select>
        </div>


        <div class="form-group">

            <label>
                Deskripsi
            </label>

            <textarea
                name="deskripsi"
                rows="5"
                placeholder="Deskripsi pizza..."
                required
            ></textarea>

        </div>


        <!-- Input Harga Sesuai Ukuran -->
        <div class="form-group">

            <label>
                Harga (Sesuai Ukuran yang Dipilih)
            </label>

            <input
                type="number"
                name="harga"
                placeholder="50000"
                min="1"
                required
            >

        </div>

        <div class="form-group">
            <label>Stok Produk</label>
            <input
                type="number"
                name="stok"
                placeholder="10"
                min="0"
                required
            >
        </div>

        <div class="form-group">
            <label for="gambar">Foto Produk</label>

            <input
                type="file"
                id="gambar"
                name="gambar"
                accept="image/jpeg,image/png,image/webp"
                required
            >
        </div>


        <button
            type="submit"
            name="simpan"
            class="btn btn-success"
        >
            💾 Simpan
        </button>


        <a
            href="menu.php"
            class="btn btn-dark"
        >
            Kembali
        </a>


    </form>

</div>


</body>

</html>