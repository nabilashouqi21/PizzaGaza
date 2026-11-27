<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

$current_page = basename($_SERVER['PHP_SELF']);
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Pizza Gaza</title>
    <link rel="stylesheet" href="assets/style.css">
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

        @media (max-width: 768px) {
            .navbar {
                padding: 16px 24px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="index.php" class="logo">
        <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Pizza Gaza Logo" onerror="this.style.display='none'">
        <span>Pizza Gaza</span>
    </a>

    <!-- NAVBAR MENU (SEJAJAR SECARA HORIZONTAL) -->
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

<div class="container">
    <h2 class="title"> Keranjang Belanja</h2>

    <?php if (empty($cart)): ?>
        <div class="alert">
            Keranjang kamu masih kosong.
        </div>
        <a href="menu.php" class="btn">🍕 Tambah Menu Pizza</a>
    <?php else: ?>
        <form action="update_cart.php" method="POST" id="cartForm">
            <table>
                <tr>
                    <th>Pizza</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>

                <?php foreach ($cart as $id => $jumlah): ?>
                    <?php
                    $id = intval($id);
                    $query = mysqli_query($conn, "SELECT * FROM menu WHERE id = $id");
                    $item = mysqli_fetch_assoc($query);

                    if (!$item) {
                        continue;
                    }

                    $harga = $item['harga'];
                    $subtotal = $harga * $jumlah; // Diperbaiki dengan tanda bintang (*)
                    $total += $subtotal;
                    ?>

                    <tr class="item-row">
                        <td><?= htmlspecialchars($item['nama']); ?></td>

                        <td>
                            Rp <span class="price-val"><?= number_format($harga, 0, ',', '.'); ?></span>
                            <input type="hidden" class="unit-price" value="<?= $harga; ?>">
                        </td>

                        <td>
                            <input
                                type="number"
                                name="jumlah[<?= $id; ?>]"
                                value="<?= $jumlah; ?>"
                                min="1"
                                class="qty-input"
                                style="width:70px; padding:8px;"
                            >
                        </td>

                        <td>
                            Rp <span class="subtotal-val"><?= number_format($subtotal, 0, ',', '.'); ?></span>
                        </td>

                        <td>
                            <a href="remove_cart.php?id=<?= $id; ?>" class="btn btn-danger">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <tr>
                    <td colspan="3">
                        <strong>TOTAL</strong>
                    </td>
                    <td colspan="2">
                        <strong class="price">
                            Rp <span id="total-val"><?= number_format($total, 0, ',', '.'); ?></span>
                        </strong>
                    </td>
                </tr>
            </table>

            <br>

            <!-- TOMBOL AKSI -->
            <a href="menu.php" class="btn" style="background-color: #ff9800; color: white;">
                🍕 Tambah Menu 
            </a>

            <a href="checkout.php" class="btn btn-success">
                💳 Checkout
            </a>
        </form>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const qtyInputs = document.querySelectorAll('.qty-input');

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }

    function updateCalculationsAndSession() {
        let total = 0;
        const rows = document.querySelectorAll('.item-row');
        const formData = new FormData();

        rows.forEach(function (row) {
            const price = parseFloat(row.querySelector('.unit-price').value) || 0;
            const qtyInput = row.querySelector('.qty-input');
            const qty = parseInt(qtyInput.value) || 0;
            const subtotal = price * qty; // Diperbaiki dengan tanda bintang (*)

            formData.append(qtyInput.name, qty);

            row.querySelector('.subtotal-val').textContent = formatRupiah(subtotal);
            total += subtotal;
        });

        const totalElement = document.getElementById('total-val');
        if (totalElement) {
            totalElement.textContent = formatRupiah(total);
        }

        fetch('update_cart.php', {
            method: 'POST',
            body: formData
        }).catch(error => console.error('Gagal memperbarui session:', error));
    }

    qtyInputs.forEach(function (input) {
        input.addEventListener('input', updateCalculationsAndSession);
        input.addEventListener('change', updateCalculationsAndSession);
    });
});
</script>

</body>
</html>