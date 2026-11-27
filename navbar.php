<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 40px; background-color: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div class="logo">
        <a href="index.php" style="display: flex; align-items: center; text-decoration: none; color: inherit;">
            <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Pizza Gaza Logo" style="height: 38px; width: auto; object-fit: contain;" onerror="this.src='https://via.placeholder.com/38?text=🍕';">
            <span style="font-weight: bold; font-size: 20px; color: #e53935; margin-left: 8px;">Pizza Gaza</span>
        </a>
    </div>

    <!-- NAVBAR MENU (SEJAJAR HORIZONTAL) -->
    <div class="nav-menu" style="display: flex; align-items: center; gap: 20px;">
        <a href="index.php" style="text-decoration: none; font-weight: 500; <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'color: #e53935; font-weight: bold;' : 'color: #333;'; ?>">Home</a>
        <a href="menu.php" style="text-decoration: none; font-weight: 500; <?php echo (basename($_SERVER['PHP_SELF']) == 'menu.php') ? 'color: #e53935; font-weight: bold;' : 'color: #333;'; ?>">Menu</a>
        <a href="promo.php" style="text-decoration: none; font-weight: 500; <?php echo (basename($_SERVER['PHP_SELF']) == 'promo.php') ? 'color: #e53935; font-weight: bold;' : 'color: #333;'; ?>">Promo</a>
        <a href="cart.php" style="text-decoration: none; font-weight: 500; <?php echo (basename($_SERVER['PHP_SELF']) == 'cart.php') ? 'color: #e53935; font-weight: bold;' : 'color: #333;'; ?>">🛒 Keranjang</a>
        
        <!-- MENU CHAT / BANTUAN -->
        <a href="chat.php" style="text-decoration: none; font-weight: 500; <?php echo (basename($_SERVER['PHP_SELF']) == 'chat.php') ? 'color: #e53935; font-weight: bold;' : 'color: #333;'; ?>">💬 Bantuan</a>

        <?php if (isset($_SESSION['user']) || isset($_SESSION['user_id']) || isset($_SESSION['id_user'])): ?>
            <a href="pesanan.php" style="text-decoration: none; font-weight: 500; <?php echo (basename($_SERVER['PHP_SELF']) == 'pesanan.php') ? 'color: #e53935; font-weight: bold;' : 'color: #333;'; ?>">Pesanan Saya</a>
            <a href="profile.php" style="text-decoration: none; color: #333; font-weight: 500;">Profile</a>
            <a href="logout.php" style="text-decoration: none; color: #e53935; font-weight: 500;">Logout</a>
        <?php else: ?>
            <a href="login.php" style="text-decoration: none; color: #e53935; font-weight: 500;">Login</a>
        <?php endif; ?>
    </div>
</nav>