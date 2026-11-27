<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config.php';

// Cek login admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$selected_user_id = $_GET['user_id'] ?? null;

// Proses kirim balasan chat oleh admin (100% aman tanpa kolom tanggal)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pesan']) && $selected_user_id) {
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    if (!empty(trim($pesan))) {
        @mysqli_query($conn, "INSERT INTO chats (user_id, pesan, sender) VALUES ('$selected_user_id', '$pesan', 'admin')");
        header("Location: pesan_admin.php?user_id=" . $selected_user_id);
        exit();
    }
}

// Ambil daftar user langsung dari tabel users (Dijamin bebas error kolom tanggal)
$list_user = mysqli_query($conn, "SELECT id, nama FROM users");

// Ambil percakapan berdasarkan user yang dipilih
$chats = null;
if ($selected_user_id) {
    $chats = mysqli_query($conn, "SELECT * FROM chats WHERE user_id = '$selected_user_id' ORDER BY id ASC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Chat - Pizza Gaza</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f4f6f9; display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 260px; background: #1a1d24; color: #a0a5b1; display: flex; flex-direction: column; justify-content: space-between; height: 100vh; position: fixed; }
        .sidebar-brand { padding: 25px 20px; color: #fff; font-size: 18px; font-weight: bold; border-bottom: 1px solid #2a2e39; }
        .sidebar-menu { list-style: none; padding: 20px 10px; flex: 1; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 12px; padding: 12px 18px; color: #a0a5b1; text-decoration: none; border-radius: 8px; font-size: 14px; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background: #e53935; color: #fff; }
        .main { margin-left: 260px; flex: 1; display: flex; flex-direction: column; height: 100vh; padding: 25px; }
        .chat-container { display: flex; background: #fff; border-radius: 12px; flex: 1; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee; }
        .user-list { width: 280px; background: #fafafa; border-right: 1px solid #eee; overflow-y: auto; }
        .user-item { padding: 15px 20px; border-bottom: 1px solid #f0f0f0; text-decoration: none; color: #333; display: block; font-size: 14px; }
        .user-item:hover, .user-item.active { background: #ffebee; color: #e53935; font-weight: bold; }
        .chat-box { flex: 1; display: flex; flex-direction: column; background: #fdfaf9; }
        .chat-header { background: #e53935; color: #fff; padding: 15px 20px; font-weight: bold; }
        .chat-messages { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; }
        .bubble { max-width: 60%; padding: 10px 15px; border-radius: 10px; font-size: 14px; }
        .bubble.admin { background: #e53935; color: #fff; align-self: flex-end; }
        .bubble.user, .bubble.pelanggan { background: #fff; color: #333; align-self: flex-start; border: 1px solid #ddd; }
        .chat-form { padding: 15px; background: #fff; border-top: 1px solid #eee; display: flex; gap: 10px; }
        .chat-form input { flex: 1; padding: 10px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; }
        .chat-form button { background: #e53935; color: #fff; border: none; padding: 0 20px; border-radius: 6px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand">Pizza Gaza Admin</div>
        <ul class="sidebar-menu">
            <li><a href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="menu.php"><i class="fa-solid fa-pizza-slice"></i> Kelola Menu</a></li>
            <li><a href="pesanan.php"><i class="fa-solid fa-box"></i> Pesanan</a></li>
            <li class="active"><a href="pesan_admin.php"><i class="fa-solid fa-comments"></i> Chat Bantuan</a></li>
        </ul>
        <div style="padding: 20px;"><a href="../logout.php" style="color: #ef5350; text-decoration: none;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></div>
    </aside>

    <div class="main">
        <h2>Live Chat Bantuan Pelanggan</h2>
        <p style="color: #777; font-size: 13px; margin-bottom: 20px;">Kelola dan balas pesan masuk dari pelanggan.</p>

        <div class="chat-container">
            <div class="user-list">
                <div style="padding: 15px 20px; font-weight: bold; background: #f1f3f5; font-size: 14px;">Daftar Pelanggan</div>
                <?php if ($list_user && mysqli_num_rows($list_user) > 0): ?>
                    <?php while($u = mysqli_fetch_assoc($list_user)): ?>
                        <a href="pesan_admin.php?user_id=<?= $u['id']; ?>" class="user-item <?= ($selected_user_id == $u['id']) ? 'active' : ''; ?>">
                            👤 <?= htmlspecialchars($u['nama']); ?>
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="padding: 20px; text-align: center; color: #777; font-size: 13px;">Belum ada pelanggan.</p>
                <?php endif; ?>
            </div>

            <div class="chat-box">
                <?php if ($selected_user_id): ?>
                    <div class="chat-header">Percakapan dengan Pelanggan ID #<?= $selected_user_id; ?></div>
                    <div class="chat-messages" id="boxChat">
                        <?php if ($chats && mysqli_num_rows($chats) > 0): ?>
                            <?php while($c = mysqli_fetch_assoc($chats)): 
                                $sender = strtolower($c['sender'] ?? $c['pengirim'] ?? 'user');
                                $cls = ($sender == 'admin') ? 'admin' : 'user';
                            ?>
                                <div class="bubble <?= $cls; ?>"><?= htmlspecialchars($c['pesan']); ?></div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p style="text-align: center; color: #888; margin: auto;">Belum ada pesan. Mulai kirim pesan di bawah!</p>
                        <?php endif; ?>
                    </div>
                    <form method="POST" class="chat-form">
                        <input type="text" name="pesan" placeholder="Ketik balasan..." required autocomplete="off">
                        <button type="submit">Kirim</button>
                    </form>
                <?php else: ?>
                    <div style="margin: auto; text-align: center; color: #777;">
                        <i class="fa-solid fa-comments" style="font-size: 40px; color: #e53935; margin-bottom: 10px;"></i>
                        <p>Pilih salah satu pelanggan di sebelah kiri untuk melihat chat.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        const box = document.getElementById('boxChat');
        if(box) box.scrollTop = box.scrollHeight;
    </script>
</body>
</html>