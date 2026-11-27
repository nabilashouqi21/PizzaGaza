<?php
include 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_GET['id'])) {
    header("Location: menu.php");
    exit;
}

$id = intval($_GET['id']);

$query = mysqli_query(
    $conn,
    "SELECT * FROM menu WHERE id = $id"
);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Pizza tidak ditemukan.");
}

$harga_dasar   = intval($data['harga']);
$id_user_login = isset($_SESSION['user']['id']) ? intval($_SESSION['user']['id']) : (isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null);
$nama_default  = $_SESSION['user']['nama'] ?? $_SESSION['nama'] ?? '';

$review_notice = '';
$review_error  = '';

if (isset($_GET['ulasan']) && $_GET['ulasan'] === 'sukses') {
    $review_notice = 'Terima kasih! Rating dan ulasan Anda berhasil ditambahkan.';
}

// Proses kirim ulasan baru ke tabel `ulasan`
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_ulasan'])) {
    $nama_pengulas  = trim($_POST['nama_pengulas'] ?? '');
    $rating_input   = intval($_POST['rating'] ?? 5);
    $komentar_input = trim($_POST['komentar'] ?? '');

    if ($rating_input < 1 || $rating_input > 5) {
        $rating_input = 5;
    }

    if ($nama_pengulas !== '' && $komentar_input !== '') {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO ulasan (id_menu, id_user, nama_pelanggan, rating, komentar) VALUES (?, ?, ?, ?, ?)"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "iisis", $id, $id_user_login, $nama_pengulas, $rating_input, $komentar_input);
            $berhasil = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($berhasil) {
                header("Location: detail.php?id=" . $id . "&ulasan=sukses#ulasan");
                exit;
            }
        }
        $review_error = 'Gagal menyimpan ulasan ke database.';
    } else {
        $review_error = 'Nama dan ulasan wajib diisi.';
    }
}

// Ambil ulasan untuk menu ini dari database
$daftar_ulasan = [];
$stmt_list = mysqli_prepare(
    $conn,
    "SELECT nama_pelanggan, rating, komentar, tanggal FROM ulasan WHERE id_menu = ? ORDER BY id_ulasan DESC"
);
if ($stmt_list) {
    mysqli_stmt_bind_param($stmt_list, "i", $id);
    mysqli_stmt_execute($stmt_list);
    $res_list = mysqli_stmt_get_result($stmt_list);
    if ($res_list) {
        while ($row_u = mysqli_fetch_assoc($res_list)) {
            $daftar_ulasan[] = [
                'nama'     => $row_u['nama_pelanggan'] ?: 'Pelanggan',
                'rating'   => intval($row_u['rating'] ?? 5),
                'komentar' => $row_u['komentar'] ?? '',
                'tanggal'  => !empty($row_u['tanggal']) ? date('d M Y', strtotime($row_u['tanggal'])) : date('d M Y')
            ];
        }
    }
    mysqli_stmt_close($stmt_list);
}

$total_ulasan  = count($daftar_ulasan);
$total_bintang = 0;
foreach ($daftar_ulasan as $item) {
    $total_bintang += intval($item['rating'] ?? 5);
}
$rata_rata     = $total_ulasan > 0 ? round($total_bintang / $total_ulasan, 1) : 0;
$bintang_bulat = intval(round($rata_rata));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= htmlspecialchars($data['nama']); ?> - Pizza Gaza
    </title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .review-section {
            max-width: 1050px;
            margin: 30px auto 0;
            padding: 0 20px;
            font-family: 'Poppins', sans-serif;
        }

        .review-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 30px 34px;
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
        }

        .review-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            padding-bottom: 22px;
            margin-bottom: 24px;
            border-bottom: 1px solid #f1f5f9;
        }

        .review-tag {
            display: inline-block;
            background: #ffebee;
            color: #e53935;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 12px;
            margin-bottom: 8px;
        }

        .review-header h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
            margin: 0 0 4px;
        }

        .review-header p {
            font-size: 13px;
            color: #64748b;
            margin: 0;
        }

        .review-score-box {
            background: linear-gradient(135deg, #121212 0%, #241111 100%);
            color: #ffffff;
            padding: 16px 22px;
            border-radius: 16px;
            border-left: 4px solid #e53935;
            text-align: right;
            min-width: 170px;
        }

        .review-score-num {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            font-weight: 900;
            line-height: 1.1;
            color: #ffffff;
        }

        .review-score-num span {
            font-size: 14px;
            font-weight: 600;
            color: #fca5a5;
        }

        .review-stars {
            color: #fbbf24;
            font-size: 15px;
            letter-spacing: 1px;
            margin: 4px 0;
        }

        .review-count {
            font-size: 12px;
            color: #cbd5e1;
        }

        .review-form-box {
            background: #fafafa;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px 22px;
            margin-bottom: 24px;
        }

        .review-form-box h3 {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
            margin: 0 0 14px;
        }

        .star-input-group {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 6px;
            margin-bottom: 14px;
        }

        .star-input-group input {
            display: none;
        }

        .star-input-group label {
            font-size: 26px;
            color: #cbd5e1;
            cursor: pointer;
            transition: color 0.15s ease, transform 0.15s ease;
            line-height: 1;
        }

        .star-input-group label:hover,
        .star-input-group label:hover ~ label,
        .star-input-group input:checked ~ label {
            color: #fbbf24;
            transform: scale(1.06);
        }

        .review-field {
            margin-bottom: 12px;
        }

        .review-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .review-field input,
        .review-field textarea {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 10px 13px;
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
            color: #1e293b;
            background: #ffffff;
        }

        .review-field input:focus,
        .review-field textarea:focus {
            outline: none;
            border-color: #e53935;
        }

        .btn-review-submit {
            background: #e53935;
            color: #ffffff;
            border: none;
            border-radius: 25px;
            padding: 10px 22px;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .btn-review-submit:hover {
            background: #c62828;
        }

        .review-alert {
            background: #e8f5e9;
            color: #1b5e20;
            border: 1px solid #a5d6a7;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .review-alert-error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .review-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .review-item {
            border: 1px solid #f1f5f9;
            background: #fafafa;
            border-radius: 14px;
            padding: 16px 18px;
        }

        .review-item-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 6px;
        }

        .review-author {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
        }

        .review-date {
            font-size: 11.5px;
            color: #94a3b8;
        }

        .review-item-stars {
            color: #f59e0b;
            font-size: 13.5px;
            margin-bottom: 6px;
        }

        .review-comment {
            font-size: 13px;
            line-height: 1.7;
            color: #475569;
            margin: 0;
        }

        .site-footer {
            background: linear-gradient(135deg, #121212 0%, #241111 100%);
            color: #e2e8f0;
            font-family: 'Poppins', sans-serif;
            margin-top: 50px;
            border-top: 3px solid #e53935;
        }

        .footer-container {
            max-width: 1050px;
            margin: 0 auto;
            padding: 42px 20px 28px;
            display: grid;
            grid-template-columns: 1.4fr 1fr 1.2fr 1.2fr;
            gap: 28px;
        }

        .footer-brand-name {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 900;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .footer-tagline {
            font-size: 12.5px;
            font-weight: 600;
            color: #fca5a5;
            margin-bottom: 8px;
        }

        .footer-desc {
            font-size: 12.5px;
            line-height: 1.65;
            color: #cbd5e1;
            margin: 0;
        }

        .footer-col h4 {
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 14px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .footer-links a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13px;
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .footer-contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 12.5px;
            color: #cbd5e1;
        }

        .footer-contact-list a {
            color: #cbd5e1;
            text-decoration: none;
        }

        .footer-contact-list a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .footer-bottom {
            max-width: 1050px;
            margin: 0 auto;
            padding: 16px 20px 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }

        @media (max-width: 820px) {
            .footer-container {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .review-card {
                padding: 22px 18px;
            }
            .review-score-box {
                width: 100%;
                text-align: left;
            }
        }

        @media (max-width: 520px) {
            .footer-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="logo">
        <a href="index.php" style="display: flex; align-items: center; text-decoration: none; color: inherit;">
            <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Pizza Gaza Logo" style="height: 38px; width: auto; object-fit: contain;">
            <span style="font-weight: bold; font-size: 20px; color: #e53935; margin-left: 8px;">Pizza Gaza</span>
        </a>
    </div>

    <div class="nav-menu">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="cart.php"> Keranjang</a>
    </div>
</nav>

<div class="container" style="max-width: 480px; margin: 30px auto; padding: 0 15px;">
    <div class="card" style="background: white; border-radius: 16px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">

        <div class="card-image" style="width: 100%; height: 260px; display: flex; justify-content: center; align-items: center; border-radius: 12px; overflow: hidden; background-color: #f8f9fa; margin-bottom: 20px;">
            <?php if (!empty($data['gambar'])): ?>
                <img src="assets/img/<?= htmlspecialchars($data['gambar']); ?>" 
                     alt="<?= htmlspecialchars($data['nama']); ?>" 
                     style="width: 100%; height: 100%; object-fit: cover; display: block;">
            <?php else: ?>
                <div style="font-size: 80px; text-align: center; padding: 20px;">🍕</div>
            <?php endif; ?>
        </div>

        <div class="card-body">
            <h1 style="font-size: 24px; margin-bottom: 8px;">
                <?= htmlspecialchars($data['nama']); ?>
            </h1>

            <p style="color: #666; font-size: 14px; margin-bottom: 15px; line-height: 1.4;">
                <?= htmlspecialchars($data['deskripsi']); ?>
            </p>

            <div class="price" id="tampil_harga" style="font-size: 20px; font-weight: bold; color: #e53935; margin-bottom: 15px;">
                Rp <?= number_format($harga_dasar, 0, ',', '.'); ?>
            </div>

            <div style="margin-bottom: 15px; font-size: 14px; font-weight: 600;">
                <?php $stok = intval($data['stok'] ?? 0); ?>
                <?php if ($stok > 0): ?>
                    <span style="color: #2e7d32; background: #e8f5e9; padding: 6px 12px; border-radius: 12px; display: inline-block;">
                        📦 Stok Tersedia: <?= $stok; ?>
                    </span>
                <?php else: ?>
                    <span style="color: #c62828; background: #ffebee; padding: 6px 12px; border-radius: 12px; display: inline-block;">
                        ❌ Stok Habis
                    </span>
                <?php endif; ?>
            </div>

            <form action="add_cart.php" method="POST">
                <input type="hidden" name="id" value="<?= $data['id']; ?>">

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">
                        Pilih Ukuran Pizza
                    </label>
                    <select name="ukuran" id="pilih_ukuran" required style="width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; background: white;" onchange="hitungHargaOtomatis()">
                        <option value="Small" data-selisih="-10000">Small (-Rp 10.000)</option>
                        <option value="Medium" data-selisih="15000">Medium (+Rp 15.000)</option>
                        <option value="Large" data-selisih="30000">Large (+Rp 30.000)</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">
                        Jumlah Pizza
                    </label>
                    <input type="number" name="jumlah" value="1" min="1" required style="width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box;">
                </div>

                <div style="display: flex; gap: 10px; margin-top: 15px;">
                    <button type="submit" class="btn" style="flex: 1;">
                         Tambah ke Keranjang
                    </button>
                    <a href="menu.php" class="btn btn-dark">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<section class="review-section" id="ulasan">
    <div class="review-card">
        <div class="review-header">
            <div>
                <span class="review-tag">Rating &amp; Ulasan</span>
                <h2>Ulasan <?= htmlspecialchars($data['nama']); ?></h2>
                <p>Bagikan penilaianmu setelah menikmati menu ini di Pizza Gaza.</p>
            </div>

            <div class="review-score-box">
                <div class="review-score-num"><?= number_format($rata_rata, 1); ?> <span>/ 5.0</span></div>
                <div class="review-stars">
                    <?= str_repeat('★', $bintang_bulat) . str_repeat('☆', max(0, 5 - $bintang_bulat)); ?>
                </div>
                <div class="review-count"><?= $total_ulasan; ?> Ulasan Pelanggan</div>
            </div>
        </div>

        <div class="review-form-box">
            <h3>Tulis Ulasan Kamu</h3>

            <?php if ($review_notice !== ''): ?>
                <div class="review-alert"><?= htmlspecialchars($review_notice); ?></div>
            <?php endif; ?>

            <?php if ($review_error !== ''): ?>
                <div class="review-alert-error"><?= htmlspecialchars($review_error); ?></div>
            <?php endif; ?>

            <form method="POST" action="detail.php?id=<?= $id; ?>#ulasan">
                <div class="star-input-group" aria-label="Pilih rating 1 sampai 5 bintang">
                    <input type="radio" id="star5" name="rating" value="5" checked>
                    <label for="star5" title="5 Bintang">★</label>

                    <input type="radio" id="star4" name="rating" value="4">
                    <label for="star4" title="4 Bintang">★</label>

                    <input type="radio" id="star3" name="rating" value="3">
                    <label for="star3" title="3 Bintang">★</label>

                    <input type="radio" id="star2" name="rating" value="2">
                    <label for="star2" title="2 Bintang">★</label>

                    <input type="radio" id="star1" name="rating" value="1">
                    <label for="star1" title="1 Bintang">★</label>
                </div>

                <div class="review-field">
                    <label for="nama_pengulas">Nama</label>
                    <input
                        type="text"
                        id="nama_pengulas"
                        name="nama_pengulas"
                        placeholder="Masukkan nama Anda"
                        value="<?= htmlspecialchars($nama_default); ?>"
                        required
                    >
                </div>

                <div class="review-field">
                    <label for="komentar">Ulasan</label>
                    <textarea
                        id="komentar"
                        name="komentar"
                        rows="3"
                        placeholder="Ceritakan rasa, topping, atau kesanmu terhadap menu ini..."
                        required
                    ></textarea>
                </div>

                <button type="submit" name="kirim_ulasan" class="btn-review-submit">
                    Kirim Ulasan
                </button>
            </form>
        </div>

        <div class="review-list">
            <?php if (!empty($daftar_ulasan)): ?>
                <?php foreach ($daftar_ulasan as $ulasan): ?>
                    <?php $bintang = intval($ulasan['rating'] ?? 5); ?>
                    <div class="review-item">
                        <div class="review-item-top">
                            <span class="review-author"><?= htmlspecialchars($ulasan['nama']); ?></span>
                            <span class="review-date"><?= htmlspecialchars($ulasan['tanggal']); ?></span>
                        </div>
                        <div class="review-item-stars">
                            <?= str_repeat('★', $bintang) . str_repeat('☆', max(0, 5 - $bintang)); ?>
                        </div>
                        <p class="review-comment"><?= htmlspecialchars($ulasan['komentar']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="font-size: 13px; color: #64748b; margin: 0;">Belum ada ulasan untuk menu ini. Jadilah yang pertama memberi ulasan!</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer class="site-footer">
    <div class="footer-container">

        <div>
            <div class="footer-brand-name">🍕 Pizza Gaza</div>
            <div class="footer-tagline">Hangat &amp; Lumer Setiap Hari</div>
            <p class="footer-desc">
                Nikmati kelezatan pizza hangat dengan topping pilihan untuk setiap momen spesialmu.
            </p>
        </div>

        <div class="footer-col">
            <h4>Informasi</h4>
            <ul class="footer-links">
                <li><a href="tentangkami.php">Tentang Kami</a></li>
                <li><a href="blog.php">Blog &amp; Berita</a></li>
                <li><a href="blog.php#faq">FAQ</a></li>
                <li><a href="menu.php">Menu Pizza</a></li>
                <li><a href="promo.php">Promo Spesial</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Bantuan &amp; Kebijakan</h4>
            <ul class="footer-links">
                <li><a href="syaratketentuan.php">Syarat &amp; Ketentuan</a></li>
                <li><a href="kebijakanprivasi.php">Kebijakan Privasi</a></li>
                <li><a href="kebijakanpengiriman.php">Kebijakan Pengiriman</a></li>
                <li><a href="kebijakanpembatalan.php">Kebijakan Pembatalan</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Hubungi Kami</h4>
            <ul class="footer-contact-list">
                <li>✉️ <a href="mailto:pizzagaza@gmail.com">pizzagaza@gmail.com</a></li>
                <li>📞 087772269130</li>
                <li>💬 <a href="chat.php">Customer Service Pizza Gaza</a></li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        © <?= date('Y'); ?> Pizza Gaza. All Rights Reserved.
    </div>
</footer>

<script>
    const hargaDasar = <?= $harga_dasar; ?>;

    function hitungHargaOtomatis() {
        const select = document.getElementById('pilih_ukuran');
        const selectedOption = select.options[select.selectedIndex];
        const selisih = parseInt(selectedOption.getAttribute('data-selisih')) || 0;
        const hargaAkhir = hargaDasar + selisih;

        const formatRupiah = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(hargaAkhir);

        document.getElementById('tampil_harga').innerText = formatRupiah;
    }
</script>

</body>
</html>