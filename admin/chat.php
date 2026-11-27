<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config.php';

if (!isset($conn)) {
    die("Koneksi database gagal.");
}

$selected_user_id = isset($_GET['user_id'])
    ? (int) $_GET['user_id']
    : null;

// PROSES ADMIN MEMBALAS PESAN
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['balas_pesan']) &&
    $selected_user_id
) {
    $balasan = trim($_POST['balasan']);

    if ($balasan !== '') {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO chats (user_id, sender, pesan)
             VALUES (?, 'admin', ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "is",
            $selected_user_id,
            $balasan
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: chat.php?user_id=" . $selected_user_id);
        exit();
    }
}

// MENGAMBIL DAFTAR PELANGGAN
$users_query = mysqli_query(
    $conn,
    "SELECT u.id, u.nama, u.email
     FROM users u
     INNER JOIN chats c ON c.user_id = u.id
     GROUP BY u.id, u.nama, u.email
     ORDER BY MAX(c.id) DESC"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Live Chat Admin - Pizza Gaza</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
rel="stylesheet">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background: #f4f6f9;
    display: flex;
    height: 100vh;
    overflow: hidden;
    color: #333;
}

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

/* MAIN */

.admin-main {
    margin-left: 260px;
    flex: 1;
    display: flex;
    height: 100vh;
    padding: 20px;
    gap: 20px;
    min-width: 0;
}

/* DAFTAR PELANGGAN */

.user-list-card {
    width: 320px;
    min-width: 260px;
    background: white;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
}

.user-list-header {
    padding: 20px;
    font-size: 16px;
    font-weight: 700;
    border-bottom: 1px solid #edf2f7;
}

.user-items {
    overflow-y: auto;
    flex: 1;
}

.user-item {
    padding: 15px 20px;
    border-bottom: 1px solid #f7fafc;
    text-decoration: none;
    display: block;
    color: #2d3748;
}

.user-item:hover,
.user-item.active {
    background: #fff5f5;
    border-left: 4px solid #e53935;
}

.user-item .name {
    font-weight: 600;
    font-size: 14px;
}

.user-item .email {
    font-size: 12px;
    color: #718096;
}

/* RUANG CHAT */

.chat-box-card {
    flex: 1;
    min-width: 0;
    background: white;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
}

.chat-header {
    padding: 20px;
    background: white;
    border-bottom: 1px solid #edf2f7;
    font-weight: 600;
    font-size: 15px;
}

/* ISI CHAT */

.chat-body {
    padding: 25px;
    flex: 1;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 15px;
    background: #fafbfc;
}

.message {
    max-width: 65%;
    min-width: 65px;
    padding: 12px 16px 8px;
    border-radius: 14px;
    font-size: 14px;
    line-height: 1.5;
    word-wrap: break-word;
}

/* PESAN PELANGGAN DI KIRI */

.message.user {
    background: #eeeeee;
    color: #333;
    align-self: flex-start;
    border-bottom-left-radius: 4px;
}

/* PESAN ADMIN DI KANAN */

.message.admin {
    background: #e53935;
    color: white;
    align-self: flex-end;
    border-bottom-right-radius: 4px;
}

/* JAM PESAN */

.message-time {
    display: block;
    font-size: 10px;
    margin-top: 5px;
    text-align: right;
}

.message.user .message-time {
    color: #888;
}

.message.admin .message-time {
    color: #ffe0e0;
}

/* FORM KIRIM PESAN */

.chat-footer {
    padding: 15px 20px;
    background: white;
    border-top: 1px solid #edf2f7;
    display: flex;
    gap: 12px;
}

.chat-footer input {
    flex: 1;
    padding: 12px 18px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    outline: none;
    font-size: 14px;
}

.chat-footer input:focus {
    border-color: #e53935;
}

.chat-footer button {
    background: #e53935;
    color: white;
    border: none;
    padding: 0 24px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
}

.chat-footer button:hover {
    background: #c62828;
}

/* BELUM MEMILIH CHAT */

.no-chat-selected {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
    color: #a0aec0;
    flex-direction: column;
    gap: 12px;
    text-align: center;
    padding: 20px;
}

@media (max-width: 768px) {
    .sidebar {
        width: 65px;
    }

    .sidebar-brand div,
    .sidebar-menu a,
    .sidebar-logout a {
        font-size: 0;
    }

    .admin-main {
        margin-left: 65px;
        padding: 10px;
        gap: 10px;
    }

    .user-list-card {
        width: 110px;
        min-width: 110px;
    }

    .message {
        max-width: 85%;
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
            <li><a href="edit_ulasan.php"><i class="fa-solid fa-star"></i> Rating &amp; Ulasan</a></li>
            <li><a href="kelola_artikel.php"><i class="fa-solid fa-newspaper"></i> Blog &amp; Artikel</a></li>
            <li class="active"><a href="chat.php"><i class="fa-solid fa-comments"></i> Chat Bantuan</a></li>
            <li><a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> Website</a></li>
        </ul>
    </div>

    <div class="sidebar-logout">
        <a href="../logout.php">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>

</aside>

<!-- KONTEN UTAMA -->

<div class="admin-main">

    <!-- DAFTAR PELANGGAN -->

    <div class="user-list-card">

        <div class="user-list-header">
            <i class="fa-solid fa-users" style="color:#e53935;"></i>
            Daftar Pesan Masuk
        </div>

        <div class="user-items">

            <?php if ($users_query && mysqli_num_rows($users_query) > 0): ?>

                <?php while ($u = mysqli_fetch_assoc($users_query)): ?>

                    <a href="chat.php?user_id=<?= (int)$u['id']; ?>"
                       class="user-item <?= ($selected_user_id == $u['id']) ? 'active' : ''; ?>">

                        <div class="name">
                            <?= htmlspecialchars($u['nama']); ?>
                        </div>

                        <div class="email">
                            <?= htmlspecialchars($u['email']); ?>
                        </div>

                    </a>

                <?php endwhile; ?>

            <?php else: ?>

                <div style="padding:25px;text-align:center;color:#999;">
                    Belum ada pesan pelanggan.
                </div>

            <?php endif; ?>

        </div>

    </div>

    <!-- RUANG CHAT -->

    <div class="chat-box-card">

        <?php if ($selected_user_id):

            $u_info_q = mysqli_query(
                $conn,
                "SELECT nama FROM users WHERE id = $selected_user_id LIMIT 1"
            );

            $u_info = mysqli_fetch_assoc($u_info_q);

            $chats = mysqli_query(
                $conn,
                "SELECT * FROM chats
                 WHERE user_id = $selected_user_id
                 ORDER BY id ASC"
            );
        ?>

            <div class="chat-header">
                <i class="fa-solid fa-circle-user"
                   style="color:#e53935;"></i>

                Percakapan dengan:
                <strong>
                    <?= htmlspecialchars($u_info['nama'] ?? 'Pelanggan'); ?>
                </strong>
            </div>

            <div class="chat-body" id="adminChatBody">

                <?php if ($chats && mysqli_num_rows($chats) > 0): ?>

                    <?php while ($c = mysqli_fetch_assoc($chats)): ?>

                        <?php
                        // Membedakan pesan admin dan pelanggan
                        $pengirim = (
                            ($c['sender'] ?? '') === 'admin' ||
                            ($c['pengirim'] ?? '') === 'admin'
                        ) ? 'admin' : 'user';

                        // Mengambil jam dari created_at
                        $jam = !empty($c['created_at'])
                            ? date('H:i', strtotime($c['created_at']))
                            : '';
                        ?>

                        <div class="message <?= $pengirim; ?>">

                            <div class="message-text">
                                <?= htmlspecialchars($c['pesan'] ?? ''); ?>
                            </div>

                            <span class="message-time">
                                <?= htmlspecialchars($jam); ?>
                            </span>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div style="text-align:center;color:#999;">
                        Belum ada riwayat chat.
                    </div>

                <?php endif; ?>

            </div>

            <!-- FORM BALASAN ADMIN -->

            <form method="POST" class="chat-footer">

                <input
                    type="text"
                    name="balasan"
                    placeholder="Ketik balasan untuk pelanggan..."
                    required
                    autocomplete="off"
                >

                <button type="submit" name="balas_pesan">
                    <i class="fa-solid fa-paper-plane"></i>
                    Kirim
                </button>

            </form>

            <script>
                const chatBody = document.getElementById('adminChatBody');

                if (chatBody) {
                    chatBody.scrollTop = chatBody.scrollHeight;
                }
            </script>

        <?php else: ?>

            <div class="no-chat-selected">

                <i class="fa-solid fa-comments"
                   style="font-size:48px;color:#cbd5e0;"></i>

                <p>
                    Pilih salah satu pelanggan di sebelah kiri
                    untuk membaca dan membalas pesan bantuan.
                </p>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>