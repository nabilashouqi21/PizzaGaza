<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

$current_page = basename($_SERVER['PHP_SELF']);

// CEK LOGIN PELANGGAN
$user_id = $_SESSION['user_id']
    ?? $_SESSION['id_user']
    ?? $_SESSION['user']['id']
    ?? null;

if (!$user_id) {
    header("Location: login.php");
    exit();
}

// PROSES KIRIM PESAN PELANGGAN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pesan'])) {

    $pesan = trim($_POST['pesan']);

    if ($pesan !== '') {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO chats (user_id, pesan, pengirim, sender)
             VALUES (?, ?, 'pelanggan', 'pelanggan')"
        );

        mysqli_stmt_bind_param($stmt, "is", $user_id, $pesan);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: chat.php");
    exit();
}

// AMBIL RIWAYAT CHAT
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM chats
     WHERE user_id = ?
     ORDER BY created_at ASC, id ASC"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$chats = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Live Chat Bantuan - Pizza Gaza</title>

<link rel="stylesheet" href="assets/style.css">

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f5f5f5;
    font-family: 'Segoe UI', Arial, sans-serif;
}

/* NAVBAR FULL SEPERTI HALAMAN LAINNYA */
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

.navbar .logo img {
    height: 40px;
    width: auto;
    object-fit: contain;
}

.navbar .logo span {
    font-weight: bold;
    font-size: 22px;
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

/* CHAT CONTAINER */
.chat-container {
    max-width: 950px;
    width: 92%;
    margin: 35px auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    height: 70vh;
    min-height: 400px;
    overflow: hidden;
}

/* HEADER */
.chat-header {
    padding: 18px 20px;
    background: #e53935;
    color: white;
    font-size: 17px;
    font-weight: bold;
}

/* AREA PESAN */
.chat-messages {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
    background: #fff;
}

/* BUBBLE CHAT */
.bubble {
    max-width: 70%;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 14px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

/* PESAN PELANGGAN KANAN */
.bubble.pelanggan {
    background: #e53935;
    color: white;
    align-self: flex-end;
    border-bottom-right-radius: 3px;
}

/* PESAN ADMIN KIRI */
.bubble.admin {
    background: #eeeeee;
    color: #333;
    align-self: flex-start;
    border-bottom-left-radius: 3px;
}

/* WAKTU */
.chat-time {
    display: block;
    margin-top: 6px;
    font-size: 10px;
    opacity: 0.7;
}

/* CHAT KOSONG */
.empty-chat {
    text-align: center;
    color: #888;
    margin: auto;
    font-size: 14px;
}

/* FORM INPUT */
.chat-input-form {
    padding: 15px;
    background: white;
    border-top: 1px solid #eee;
    display: flex;
    gap: 10px;
}

.chat-input-form input {
    flex: 1;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
}

.chat-input-form input:focus {
    border-color: #e53935;
}

.chat-input-form button {
    background: #e53935;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}

.chat-input-form button:hover {
    background: #c62828;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .navbar {
        flex-direction: column;
        gap: 15px;
        padding: 16px 24px;
    }

    .nav-menu {
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .chat-container {
        height: 75vh;
        margin: 20px auto;
    }

    .bubble {
        max-width: 85%;
    }
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php" class="logo">
        <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Pizza Gaza Logo" onerror="this.style.display='none'">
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

        <?php if (isset($_SESSION['user']) || isset($_SESSION['user_id']) || isset($_SESSION['id_user'])): ?>
            <a href="pesanan.php" class="<?= ($current_page == 'pesanan.php') ? 'active' : ''; ?>">Pesanan Saya</a>
            <a href="profile.php" class="<?= ($current_page == 'profile.php') ? 'active' : ''; ?>">Profile</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="<?= ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a>
        <?php endif; ?>
    </div>
</nav>

<!-- LIVE CHAT -->
<div class="chat-container">

    <div class="chat-header">
         Live Chat Bantuan - Pizza Gaza
    </div>

    <div class="chat-messages" id="chatBox">

        <?php if ($chats && mysqli_num_rows($chats) > 0): ?>

            <?php while ($c = mysqli_fetch_assoc($chats)): ?>

                <?php
                // MEMBEDAKAN PESAN ADMIN DAN PELANGGAN
                $pengirim = strtolower(trim($c['sender'] ?? ''));

                // Fallback untuk data lama
                if ($pengirim === '') {
                    $pengirim = strtolower(trim($c['pengirim'] ?? ''));
                }

                $jenis = ($pengirim === 'admin')
                    ? 'admin'
                    : 'pelanggan';
                ?>

                <div class="bubble <?= $jenis; ?>">

                    <?= htmlspecialchars($c['pesan']); ?>

                    <small class="chat-time">

                        <?= !empty($c['created_at'])
                            ? date('H:i', strtotime($c['created_at']))
                            : ''; ?>

                    </small>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty-chat">
                Belum ada percakapan.<br>
                Silakan kirim pesan kepada admin Pizza Gaza.
            </div>

        <?php endif; ?>

    </div>

    <!-- FORM KIRIM PESAN -->
    <form method="POST" class="chat-input-form">

        <input
            type="text"
            name="pesan"
            placeholder="Ketik pesan atau pertanyaan..."
            autocomplete="off"
            required
        >

        <button type="submit">
            Kirim
        </button>

    </form>

</div>

<script>

// OTOMATIS SCROLL KE PESAN TERAKHIR
const chatBox = document.getElementById('chatBox');

if (chatBox) {
    chatBox.scrollTop = chatBox.scrollHeight;
}

</script>

</body>
</html>