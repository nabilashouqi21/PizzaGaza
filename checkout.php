<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

/*
 * Pastikan user sudah login.
 */
if (!isset($_SESSION['user'])) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header("Location: login.php");
    exit();
}

// Cek ketersediaan keranjang (mendukung $_SESSION['cart'] atau $_SESSION['keranjang'])
$cart_key = isset($_SESSION['cart']) ? 'cart' : (isset($_SESSION['keranjang']) ? 'keranjang' : null);

if (!$cart_key || empty($_SESSION[$cart_key])) {
    header("Location: menu.php");
    exit();
}

$cart = $_SESSION[$cart_key];
$total = 0;

/*
 * Hitung total keranjang.
 */
foreach ($cart as $id => $jumlah) {
    $id = intval($id);
    $query = mysqli_query($conn, "SELECT harga FROM menu WHERE id=$id");
    $item = mysqli_fetch_assoc($query);

    if ($item) {
        $total += $item['harga'] * $jumlah;
    }
}

$error = "";

/*
 * Proses checkout.
 */
if (isset($_POST['checkout'])) {
    $nama = trim($_POST['nama']);
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);
    $catatan = trim($_POST['catatan']); // <-- MENANGKAP INPUT CATATAN
    $metode_pengiriman = trim($_POST['metode_pengiriman']);
    $metode_pembayaran_raw = trim($_POST['metode_pembayaran']);

    if (empty($nama) || empty($no_hp) || empty($alamat) || empty($metode_pengiriman) || empty($metode_pembayaran_raw)) {
        $error = "Semua data harus diisi.";
    } else {
        $nama = mysqli_real_escape_string($conn, $nama);
        $no_hp = mysqli_real_escape_string($conn, $no_hp);
        $alamat = mysqli_real_escape_string($conn, $alamat);
        $catatan = mysqli_real_escape_string($conn, $catatan); // <-- ESCAPE CATATAN
        
        // Menggabungkan pembayaran dan pengiriman
        $metode_pembayaran = mysqli_real_escape_string($conn, $metode_pembayaran_raw . " - " . $metode_pengiriman);
        $user_id = intval($_SESSION['user']['id'] ?? $_SESSION['user']['id_user'] ?? 1);

        $total_final = floatval($_POST['total_final'] ?? $total);
        $kode_promo = trim($_POST['kode_promo'] ?? '');

        if (!empty($kode_promo)) {
            $alamat .= " (Promo: " . mysqli_real_escape_string($conn, $kode_promo) . ")";
        }

        /*
         * Simpan pesanan utama ke tabel orders (Ditambahkan kolom catatan)
         */
        $query = mysqli_query(
            $conn,
            "INSERT INTO orders (user_id, nama_pelanggan, alamat, no_hp, total, status, metode_pembayaran, catatan) 
             VALUES ($user_id, '$nama', '$alamat', '$no_hp', $total_final, 'Pending', '$metode_pembayaran', '$catatan')"
        );

        if (!$query) {
            die("Gagal membuat pesanan: " . mysqli_error($conn));
        }

        /*
         * Ambil ID pesanan.
         */
        $order_id = mysqli_insert_id($conn);

        /*
         * Simpan setiap item ke order_items & potong stok menu
         */
        foreach ($cart as $id => $jumlah) {
            $id = intval($id);
            $jumlah = intval($jumlah);

            $query = mysqli_query($conn, "SELECT harga FROM menu WHERE id=$id");
            $item = mysqli_fetch_assoc($query);

            if ($item) {
                $harga = intval($item['harga']);

                mysqli_query(
                    $conn,
                    "INSERT INTO order_items (order_id, menu_id, jumlah, harga) 
                     VALUES ($order_id, $id, $jumlah, $harga)"
                );

                // Potong stok pizza di database
                mysqli_query($conn, "UPDATE menu SET stok = stok - $jumlah WHERE id = $id AND stok >= $jumlah");
            }
        }

        /*
         * Kosongkan keranjang.
         */
        unset($_SESSION[$cart_key]);

        /*
         * Arahkan ke halaman berhasil.
         */
        header("Location: order_success.php?id=$order_id");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Pizza Gaza</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<nav class="navbar">
    <div class="logo">
        <a href="index.php" style="display: flex; align-items: center; text-decoration: none; color: inherit;">
            <img src="assets/img/logo_pizza_gaza.jpg.png" alt="Pizza Gaza Logo" style="height: 38px; width: auto; object-fit: contain;" onerror="this.style.display='none'">
            <span style="font-weight: bold; font-size: 20px; color: #e53935; margin-left: 8px;">Pizza Gaza</span>
        </a>
    </div>

    <div class="nav-menu">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="cart.php">🛒 Keranjang</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="container" style="max-width:700px; margin: 40px auto; padding: 20px;">

    <h2 class="title" style="margin-bottom: 20px;">🧾 Checkout</h2>

    <?php if ($error): ?>
        <div class="alert" style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group" style="margin-bottom: 15px;">
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama"
                value="<?= htmlspecialchars($_SESSION['user']['nama'] ?? $_SESSION['user']['name'] ?? ''); ?>"
                required
                style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;"
            >
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label>Nomor HP</label>
            <input
                type="text"
                name="no_hp"
                value="<?= htmlspecialchars($_SESSION['user']['no_hp'] ?? $_SESSION['user']['telepon'] ?? ''); ?>"
                placeholder="08123456789"
                required
                style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;"
            >
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label>Alamat Pengiriman</label>
            <textarea
                name="alamat"
                rows="4"
                placeholder="Masukkan alamat lengkap..."
                required
                style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;"
            ><?= htmlspecialchars($_SESSION['user']['alamat'] ?? ''); ?></textarea>
        </div>

        <!-- KOLOM CATATAN PESANAN (BARU) -->
        <div class="form-group" style="margin-bottom: 15px;">
            <label>Catatan Pesanan (Opsional)</label>
            <textarea
                name="catatan"
                rows="2"
                placeholder="Contoh: Jangan pakai bawang, saus dipisah, pedas sedang..."
                style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;"
            ></textarea>
        </div>

        <!-- PILIHAN PENGIRIMAN INSTAN DENGAN ONGKIR -->
        <div class="form-group" style="margin-bottom: 15px;">
            <label>Metode Pengiriman (Instant)</label>
            <select name="metode_pengiriman" id="selectPengiriman" onchange="hitungTotal()" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; font-size: 16px;">
                <option value="" data-ongkir="0">-- Pilih Kurir Instant --</option>
                <option value="Instant - GoSend (Rp 15.000)" data-ongkir="15000">🛵 Instant - GoSend (+Rp 15.000)</option>
                <option value="Instant - GrabExpress (Rp 12.000)" data-ongkir="12000">🛵 Instant - GrabExpress (+Rp 12.000)</option>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; font-size: 16px;">
                <option value="">-- Pilih Metode Pembayaran --</option>
                <option value="COD (Bayar di Tempat)">💵 COD (Bayar di Tempat)</option>
                <optgroup label="💳 Transfer Bank / Debit">
                    <option value="Transfer Mandiri">Bank Mandiri</option>
                    <option value="Transfer BCA">Bank BCA</option>
                    <option value="Transfer BRI">Bank BRI</option>
                    <option value="Transfer BNI">Bank BNI</option>
                </optgroup>
            </select>
        </div>

        <!-- INPUT KODE PROMO -->
        <div class="form-group" style="margin-bottom: 20px;">
            <label>Kode Promo / Voucher Diskon </label>
            <div style="display: flex; gap: 10px; margin-top: 5px;">
                <input type="text" name="kode_promo" id="kodePromoInput" placeholder="Masukkan Kode Promo" style="flex: 1; padding: 10px; border-radius: 5px; border: 1px solid #ccc; font-size: 15px; text-transform: uppercase;">
                <button type="button" onclick="cekPromo()" style="background-color: #1a1d24; color: #fff; border: none; padding: 0 18px; border-radius: 5px; font-weight: bold; cursor: pointer;">Gunakan</button>
            </div>
            <div id="promoNotice" style="font-size: 13px; margin-top: 6px; font-weight: 600;"></div>
        </div>
        
        <!-- HIDDEN INPUT TOTAL AKHIR -->
        <input type="hidden" name="total_final" id="inputTotalFinal" value="<?= $total; ?>">

        <!-- KOTAK TOTAL PEMBAYARAN -->
        <div style="background:#fff3cd; padding:20px; border-radius:10px; margin-bottom:20px;">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span style="font-size:16px; color:#555;">Subtotal:</span>
                <span style="font-size:16px; font-weight:bold;">Rp <?= number_format($total, 0, ',', '.'); ?></span>
            </div>
            
            <div id="boxOngkir" style="display: none; justify-content: space-between; color: #2e7d32; font-weight: bold; margin-top: 5px; font-size: 15px;">
                <span>Ongkos Kirim:</span>
                <span>+ Rp <span id="textOngkir">0</span></span>
            </div>

            <div id="boxDiskon" style="display: none; justify-content: space-between; color: #c62828; font-weight: bold; margin-top: 5px; font-size: 15px;">
                <span>Diskon Promo:</span>
                <span>- Rp <span id="textDiskon">0</span></span>
            </div>

            <hr style="margin: 10px 0; border: 0; border-top: 1px dashed #ccc;">

            <h3 style="margin-bottom: 5px;">Total Pembayaran</h3>
            <div class="price" style="font-size:28px" id="displayTotal">
                Rp <?= number_format($total, 0, ',', '.'); ?>
            </div>
        </div>

        <button type="submit" name="checkout" class="btn btn-success" style="width: 100%; padding: 14px; background-color: #2e7d32; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer;">
            Buat Pesanan
        </button>

    </form>

</div>

<!-- SCRIPT PROMO & ONGKIR REALTIME -->
<script>
    const subtotalAwal = <?= $total; ?>;
    let diskon = 0;
    let ongkir = 0;

    const daftarPromo = {
        'PIZZAGAZA20': { tipe: 'persen', nilai: 20, ket: 'Diskon 20%' },
        'PIZZAGAZA10': { tipe: 'persen', nilai: 10, ket: 'Diskon 10%' },
        'HEMAT15K': { tipe: 'nominal', nilai: 15000, ket: 'Potongan Rp 15.000' },
        'HEMAT20K': { tipe: 'nominal', nilai: 20000, ket: 'Potongan Rp 20.000' }
    };

    function hitungTotal() {
        const selectPengiriman = document.getElementById('selectPengiriman');
        const optionSelected = selectPengiriman.options[selectPengiriman.selectedIndex];
        ongkir = parseFloat(optionSelected.getAttribute('data-ongkir')) || 0;

        const boxOngkir = document.getElementById('boxOngkir');
        const textOngkir = document.getElementById('textOngkir');

        if (ongkir > 0) {
            boxOngkir.style.display = 'flex';
            textOngkir.innerText = formatRupiah(ongkir);
        } else {
            boxOngkir.style.display = 'none';
        }

        kalkulasiAkhir();
    }

    function cekPromo() {
        const kode = document.getElementById('kodePromoInput').value.trim().toUpperCase();
        const notice = document.getElementById('promoNotice');
        const boxDiskon = document.getElementById('boxDiskon');
        const textDiskon = document.getElementById('textDiskon');

        if (kode === '') {
            notice.style.color = '#c62828';
            notice.innerText = 'Masukkan kode promo terlebih dahulu.';
            return;
        }

        if (daftarPromo[kode]) {
            const p = daftarPromo[kode];
            
            if (p.tipe === 'persen') {
                diskon = (subtotalAwal * p.nilai) / 100;
            } else {
                diskon = p.nilai;
            }

            if (diskon > subtotalAwal) diskon = subtotalAwal;

            boxDiskon.style.display = 'flex';
            textDiskon.innerText = formatRupiah(diskon);

            notice.style.color = '#2e7d32';
            notice.innerText = 'Berhasil! ' + p.ket + ' berhasil digunakan.';
        } else {
            diskon = 0;
            boxDiskon.style.display = 'none';

            notice.style.color = '#c62828';
            notice.innerText = 'Kode promo tidak valid atau sudah tidak berlaku.';
        }

        kalkulasiAkhir();
    }

    function kalkulasiAkhir() {
        const displayTotal = document.getElementById('displayTotal');
        const inputTotalFinal = document.getElementById('inputTotalFinal');

        let totalAkhir = subtotalAwal + ongkir - diskon;
        if (totalAkhir < 0) totalAkhir = 0;

        displayTotal.innerText = 'Rp ' + formatRupiah(totalAkhir);
        inputTotalFinal.value = totalAkhir;
    }

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }
</script>

</body>
</html>