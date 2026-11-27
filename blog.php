<?php
include 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

$selected_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$selected_slug = trim($_GET['slug'] ?? '');
$selected_category = $_GET['kategori'] ?? 'Semua';

$articles = [];

// Ambil data artikel dari database (tabel `artikel`)
$sql_artikel = "SELECT * FROM artikel ORDER BY tanggal DESC, id_artikel DESC";
$res_artikel = mysqli_query($conn, $sql_artikel);

if ($res_artikel) {
    while ($row = mysqli_fetch_assoc($res_artikel)) {
        $id_art = (int) $row['id_artikel'];
        $judul_art = $row['judul'] ?? '';
        $kategori_art = $row['kategori'] ?? 'Tips & Kuliner';
        $isi_penuh = $row['isi'] ?? '';
        $gambar_art = !empty($row['gambar'])
            ? 'assets/img/artikel/' . $row['gambar']
            : 'https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=900&auto=format&fit=crop';

        $slug_art = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $judul_art), '-')) . '-' . $id_art;

        $paragraphs = preg_split("/\r\n|\n|\r/", trim($isi_penuh));
        $paragraphs = array_values(array_filter($paragraphs, function ($p) {
            return trim($p) !== '';
        }));
        if (empty($paragraphs)) {
            $paragraphs = [$isi_penuh];
        }

        $kata = str_word_count(strip_tags($isi_penuh));
        $menit_baca = max(1, (int) ceil($kata / 180)) . ' menit baca';

        $articles[] = [
            'id' => $id_art,
            'slug' => $slug_art,
            'title' => $judul_art,
            'category' => $kategori_art,
            'date' => !empty($row['tanggal']) ? date('d F Y', strtotime($row['tanggal'])) : date('d F Y'),
            'read_time' => $menit_baca,
            'image' => $gambar_art,
            'excerpt' => mb_strimwidth(strip_tags($isi_penuh), 0, 145, '...'),
            'content' => $paragraphs
        ];
    }
}

// Data FAQ untuk bagian Pertanyaan Umum di halaman Blog
$faqs = [
    [
        'question' => 'Bagaimana cara memesan pizza di website Pizza Gaza?',
        'answer' => 'Buka halaman Menu atau Promo, pilih pizza yang diinginkan, masukkan ke Keranjang, lalu ikuti alur checkout dan pantau statusnya di Pesanan Saya.'
    ],
    [
        'question' => 'Bagaimana cara mengetahui stok menu masih tersedia atau habis?',
        'answer' => 'Informasi ketersediaan stok ditampilkan langsung pada kartu menu maupun halaman detail produk sebelum Anda memasukkan item ke keranjang.'
    ],
    [
        'question' => 'Bagaimana cara menghangatkan pizza jika sudah sempat dingin?',
        'answer' => 'Panaskan di atas teflon anti lengket dengan api kecil tertutup atau oven sebentar hingga kejunya kembali lumer tanpa membuat pinggiran adonan terlalu keras.'
    ],
    [
        'question' => 'Ke mana saya harus menghubungi jika ada kendala pesanan?',
        'answer' => 'Anda dapat membuka menu Bantuan (chat) di navigasi atau menghubungi kontak resmi Pizza Gaza yang tercantum di bagian footer.'
    ]
];

$detail_article = null;

if ($selected_id > 0 || $selected_slug !== '') {
    foreach ($articles as $art) {
        if (($selected_id > 0 && $art['id'] === $selected_id) || ($selected_slug !== '' && $art['slug'] === $selected_slug)) {
            $detail_article = $art;
            break;
        }
    }
}

$filtered_articles = array_filter($articles, function ($art) use ($selected_category) {
    if ($selected_category === 'Semua') {
        return true;
    }
    return strcasecmp(trim($art['category']), trim($selected_category)) === 0;
});
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $detail_article ? htmlspecialchars($detail_article['title']) . ' - ' : 'Blog & Artikel - '; ?>Pizza Gaza</title>

    <link rel="stylesheet" href="assets/style.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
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
            white-space: nowrap;
        }

        .navbar .logo span {
            font-size: 22px;
            font-weight: 700;
            color: #e53935;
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
            font-size: 15px !important;
            font-weight: 500;
            white-space: nowrap;
            transition: color 0.2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #e53935 !important;
            font-weight: 700;
        }

        .blog-wrapper {
            max-width: 1050px;
            margin: 36px auto 55px;
            padding: 0 20px;
            font-family: 'Poppins', sans-serif;
        }

        .blog-hero {
            background: linear-gradient(120deg, #0d0d0d 0%, #1e1e1e 65%, #3b0d0c 100%);
            color: #ffffff;
            border-radius: 24px;
            padding: 36px 40px;
            margin-bottom: 24px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.14);
        }

        .blog-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #e53935;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 20px;
            margin-bottom: 14px;
        }

        .blog-hero h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 30px;
            font-weight: 900;
            line-height: 1.25;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .blog-hero h1 span {
            color: #e53935;
        }

        .blog-hero p {
            font-size: 14px;
            line-height: 1.75;
            color: #e2e8f0;
            max-width: 720px;
            margin: 0;
        }

        /* Filter Kategori */
        .filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .filter-btn {
            padding: 8px 18px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            background: #ffffff;
            color: #334155;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #e53935;
            color: #ffffff;
            border-color: #e53935;
        }

        /* Grid Daftar Artikel */
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .blog-card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
            display: flex;
            flex-direction: column;
        }

        .blog-thumb {
            width: 100%;
            height: 185px;
            object-fit: cover;
            object-position: center;
            background: #f3f4f6;
            display: block;
        }

        .blog-body {
            padding: 22px 24px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .blog-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 10px;
        }

        .blog-cat {
            background: #ffebee;
            color: #e53935;
            font-weight: 700;
            font-size: 11px;
            padding: 3px 10px;
            border-radius: 12px;
        }

        .blog-body h2 {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.45;
            margin-bottom: 10px;
        }

        .blog-body p {
            font-size: 13.5px;
            line-height: 1.65;
            color: #475569;
            margin-bottom: 18px;
            flex: 1;
        }

        .btn-read {
            display: inline-block;
            align-self: flex-start;
            background: #e53935;
            color: #ffffff;
            padding: 9px 18px;
            border-radius: 25px;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .btn-read:hover {
            background: #c62828;
        }

        .empty-blog {
            grid-column: 1 / -1;
            background: #ffffff;
            border-radius: 20px;
            padding: 36px 24px;
            text-align: center;
            color: #64748b;
            border: 1px solid #f0f0f0;
        }

        /* Halaman Detail Artikel */
        .article-detail-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 32px 36px;
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
        }

        .article-cover {
            width: 100%;
            max-height: 360px;
            object-fit: cover;
            border-radius: 16px;
            margin-bottom: 22px;
        }

        .article-detail-card h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 900;
            color: #1e293b;
            line-height: 1.35;
            margin-bottom: 12px;
        }

        .article-content p {
            font-size: 14.5px;
            line-height: 1.85;
            color: #334155;
            margin-bottom: 16px;
        }

        .article-footer-actions {
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-back {
            background: #f1f5f9;
            color: #1e293b;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #e2e8f0;
        }

        /* Bagian FAQ di Blog */
        .faq-section {
            margin-top: 38px;
            background: #ffffff;
            border-radius: 20px;
            padding: 30px 34px;
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
        }

        .faq-header {
            margin-bottom: 18px;
        }

        .faq-tag {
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

        .faq-header h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .faq-header p {
            font-size: 13px;
            color: #64748b;
            margin: 0;
        }

        .faq-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .faq-item {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #fafafa;
            overflow: hidden;
        }

        .faq-item summary {
            list-style: none;
            cursor: pointer;
            padding: 15px 18px;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-item summary::after {
            content: "+";
            font-size: 18px;
            font-weight: 700;
            color: #e53935;
            flex-shrink: 0;
        }

        .faq-item[open] summary::after {
            content: "−";
        }

        .faq-item[open] summary {
            background: #fff5f5;
            color: #b91c1c;
            border-bottom: 1px solid #fee2e2;
        }

        .faq-answer {
            padding: 14px 18px 16px;
            font-size: 13.5px;
            line-height: 1.75;
            color: #475569;
            background: #ffffff;
            margin: 0;
        }

        /* CSS Footer 4 Kolom Pizza Gaza */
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

        @media (max-width: 900px) {
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 820px) {
            .footer-container {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 16px 24px;
            }
            .blog-hero {
                padding: 26px 22px;
            }
            .blog-hero h1 {
                font-size: 22px;
            }
            .article-detail-card,
            .faq-section {
                padding: 22px 18px;
            }
            .article-detail-card h1 {
                font-size: 19px;
            }
        }

        @media (max-width: 600px) {
            .blog-grid {
                grid-template-columns: 1fr;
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
    <a href="index.php" class="logo" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
        <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Logo Pizza Gaza" style="height: 40px; width: auto;" onerror="this.style.display='none'">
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

        <?php if (isset($_SESSION['user']) || isset($_SESSION['user_id'])): ?>
            <a href="pesanan.php" class="<?= ($current_page == 'pesanan.php') ? 'active' : ''; ?>">Pesanan Saya</a>
            <a href="profile.php" class="<?= ($current_page == 'profile.php') ? 'active' : ''; ?>">Profile</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="<?= ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a>
        <?php endif; ?>
    </div>
</nav>

<main class="blog-wrapper">

    <section class="blog-hero">
        <div class="blog-badge">Blog &amp; Artikel</div>
        <h1>CERITA, TIPS &amp; <span>INFO TERKINI</span></h1>
        <p>
            Temukan tips menikmati pizza tetap hangat, rekomendasi pilihan rasa untuk kumpul seru, serta panduan praktis seputar layanan dan promo Pizza Gaza.
        </p>
    </section>

    <?php if ($detail_article): ?>

        <!-- Mode Baca Artikel Lengkap -->
        <article class="article-detail-card">
            <img
                src="<?= htmlspecialchars($detail_article['image']); ?>"
                alt="<?= htmlspecialchars($detail_article['title']); ?>"
                class="article-cover"
                onerror="this.style.display='none'"
            >

            <div class="blog-meta">
                <span class="blog-cat"><?= htmlspecialchars($detail_article['category']); ?></span>
                <span><?= htmlspecialchars($detail_article['date']); ?> • <?= htmlspecialchars($detail_article['read_time']); ?></span>
            </div>

            <h1><?= htmlspecialchars($detail_article['title']); ?></h1>

            <div class="article-content">
                <?php foreach ($detail_article['content'] as $paragraph): ?>
                    <p><?= htmlspecialchars($paragraph); ?></p>
                <?php endforeach; ?>
            </div>

            <div class="article-footer-actions">
                <a href="blog.php" class="btn-back">← Kembali ke Daftar Artikel</a>
                <a href="menu.php" class="btn-read">Lihat Menu Pizza</a>
            </div>
        </article>

    <?php else: ?>

        <!-- Filter Kategori -->
        <?php $categories = ['Semua', 'Tips & Kuliner', 'Cerita Menu', 'Berita Toko']; ?>
        <div class="filter-bar">
            <?php foreach ($categories as $cat): ?>
                <a
                    href="blog.php?kategori=<?= urlencode($cat); ?>"
                    class="filter-btn <?= (strcasecmp($selected_category, $cat) === 0) ? 'active' : ''; ?>"
                >
                    <?= htmlspecialchars($cat); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Daftar Artikel -->
        <div class="blog-grid">
            <?php if (!empty($filtered_articles)): ?>
                <?php foreach ($filtered_articles as $art): ?>
                    <article class="blog-card">
                        <img
                            src="<?= htmlspecialchars($art['image']); ?>"
                            alt="<?= htmlspecialchars($art['title']); ?>"
                            class="blog-thumb"
                            onerror="this.style.display='none'"
                        >
                        <div class="blog-body">
                            <div class="blog-meta">
                                <span class="blog-cat"><?= htmlspecialchars($art['category']); ?></span>
                                <span><?= htmlspecialchars($art['date']); ?></span>
                            </div>
                            <h2><?= htmlspecialchars($art['title']); ?></h2>
                            <p><?= htmlspecialchars($art['excerpt']); ?></p>
                            <a href="blog.php?id=<?= (int) $art['id']; ?>&slug=<?= urlencode($art['slug']); ?>" class="btn-read">Baca Artikel</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-blog">
                    Belum ada artikel yang diterbitkan untuk kategori ini.
                </div>
            <?php endif; ?>
        </div>

    <?php endif; ?>

    <!-- Bagian FAQ di Blog -->
    <section class="faq-section" id="faq">
        <div class="faq-header">
            <span class="faq-tag">FAQ</span>
            <h2>Pertanyaan Umum</h2>
            <p>Jawaban singkat seputar pemesanan, stok menu, dan tips penyajian pizza.</p>
        </div>

        <div class="faq-list">
            <?php foreach ($faqs as $faq): ?>
                <details class="faq-item">
                    <summary><?= htmlspecialchars($faq['question']); ?></summary>
                    <p class="faq-answer"><?= htmlspecialchars($faq['answer']); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

</main>

<footer class="site-footer">
    <div class="footer-container">

        <!-- Kolom 1: Brand & Deskripsi -->
        <div>
            <div class="footer-brand-name">🍕 Pizza Gaza</div>
            <div class="footer-tagline">Hangat &amp; Lumer Setiap Hari</div>
            <p class="footer-desc">
                Nikmati kelezatan pizza hangat dengan topping pilihan untuk setiap momen spesialmu.
            </p>
        </div>

        <!-- Kolom 2: Informasi -->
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

        <!-- Kolom 3: Bantuan & Kebijakan -->
        <div class="footer-col">
            <h4>Bantuan &amp; Kebijakan</h4>
            <ul class="footer-links">
                <li><a href="syaratketentuan.php">Syarat &amp; Ketentuan</a></li>
                <li><a href="kebijakanprivasi.php">Kebijakan Privasi</a></li>
                <li><a href="kebijakan-pengiriman.php">Kebijakan Pengiriman</a></li>
                <li><a href="kebijakan-pembatalan.php">Kebijakan Pembatalan</a></li>
            </ul>
        </div>

        <!-- Kolom 4: Hubungi Kami -->
        <div class="footer-col">
            <h4>Hubungi Kami</h4>
            <ul class="footer-contact-list">
                <li>📍 Jl. Al Baidho  No. 36, Lubang Buaya, kec. Cipayung, Kota. Jakarta Timur, Daerah Khusus ibukota jakarta</li>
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

</body>
</html>