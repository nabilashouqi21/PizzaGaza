<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id <= 0) {
    header("Location: index.php");
    exit;
}

// Proses jika tombol 'Saya Sudah Bayar' diklik via AJAX
if (isset($_POST['ajax_confirm'])) {
    mysqli_query($conn, "UPDATE orders SET status = 'Lunas' WHERE id = $order_id");
    echo "success";
    exit;
}

// Ambil data pesanan dari database
$query = mysqli_query($conn, "SELECT * FROM orders WHERE id = $order_id");
$order = mysqli_fetch_assoc($query);

if (!$order) {
    header("Location: index.php");
    exit;
}

$metode = $order['metode_pembayaran'] ?? 'Transfer Bank';

// Deteksi Pembayaran COD
$is_cod = (stripos($metode, 'cod') !== false || stripos($metode, 'tempat') !== false);

// Deteksi Pembayaran Transfer Bank / Virtual Account
$is_bank = (stripos($metode, 'transfer') !== false || stripos($metode, 'bca') !== false || stripos($metode, 'mandiri') !== false || stripos($metode, 'bri') !== false || stripos($metode, 'bni') !== false);

// Cek apakah status pesanan Lunas
$is_paid = (strtolower($order['status']) === 'lunas');

// Tampilan berhasil HANYA jika COD atau sudah dibayar/LUNAS
// Jika Transfer Bank dan belum dibayar (Pending), maka WAJIB tampilkan Virtual Account lebih dulu
$show_success = ($is_paid || ($is_cod && !$is_bank));

// Informasi Bank & Nomor VA
$bank_code = "BCA";
$bank_bg = "#0056a3";
$no_va = "8800 0895 0179 8704";

if (stripos($metode, 'mandiri') !== false) {
    $bank_code = "MANDIRI";
    $bank_bg = "#0d47a1";
    $no_va = "896 0895 0179 8704";
} elseif (stripos($metode, 'bri') !== false) {
    $bank_code = "BRI";
    $bank_bg = "#00529c";
    $no_va = "8801 0895 0179 8704";
} elseif (stripos($metode, 'bni') !== false) {
    $bank_code = "BNI";
    $bank_bg = "#f15a24";
    $no_va = "8802 0895 0179 8704";
}

// Menghitung Waktu Jatuh Tempo (24 jam dari created_at)
$created_at = isset($order['created_at']) ? strtotime($order['created_at']) : time();
$jatuh_tempo_timestamp = $created_at + (24 * 3600);
$tanggal_jatuh_tempo = date('j F Y, H:i', $jatuh_tempo_timestamp);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Pizza Gaza</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; margin: 0; padding: 0; }
        .payment-card { max-width: 480px; margin: 40px auto; background: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); padding: 24px; }
        .header-title { font-size: 20px; font-weight: bold; margin-bottom: 20px; color: #222; }
        .row-space { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .amount-text { color: #d32f2f; font-weight: bold; font-size: 18px; }
        .countdown { color: #d32f2f; font-weight: bold; font-size: 14px; }
        .due-date { color: #777; font-size: 12px; margin-top: 2px; }
        .bank-info { display: flex; align-items: center; gap: 10px; margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee; font-weight: 600; color: #333; }
        .bank-badge { color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .va-number { color: #d32f2f; font-size: 22px; font-weight: bold; letter-spacing: 0.5px; }
        .btn-copy { color: #00897b; background: none; border: none; font-size: 14px; font-weight: 600; cursor: pointer; }
        .instruction-box { margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee; font-size: 13px; color: #666; line-height: 1.5; }
        .btn-pay { width: 100%; background: #2e7d32; color: #fff; padding: 12px; border: none; border-radius: 6px; font-weight: bold; font-size: 15px; margin-top: 20px; cursor: pointer; transition: background 0.2s; }
        .btn-pay:hover { background: #1b5e20; }
        
        .success-card { text-align: center; padding: 10px 0; }
        .success-icon { width: 60px; height: 60px; background: #e8f5e9; color: #2e7d32; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 15px auto; }
        .success-title { font-size: 22px; color: #2e7d32; font-weight: bold; margin-bottom: 8px; }
        .success-desc { font-size: 14px; color: #666; margin-bottom: 25px; }
        .detail-box { background: #f9f9f9; border: 1px solid #eee; border-radius: 6px; padding: 15px; margin-bottom: 20px; text-align: left; }
        .btn-home { display: block; width: 100%; text-align: center; background: #d32f2f; color: #fff; padding: 12px 0; text-decoration: none; border-radius: 6px; font-weight: bold; box-sizing: border-box; }
    </style>
</head>
<body>

<div class="payment-card">

    <!-- TAMPILAN BERHASIL (Jika COD atau Sudah Klik 'Saya Sudah Bayar' / Status LUNAS) -->
    <div id="sectionSuccess" class="success-card" style="display: <?= $show_success ? 'block' : 'none'; ?>;">
        <div class="success-icon">✓</div>
        <div class="success-title">Pesanan Berhasil!</div>
        <div class="success-desc">
            <?php 
                if ($is_cod) {
                    echo "Pesanan kamu sedang diproses. Silakan siapkan uang tunai saat kurir tiba.";
                } else {
                    echo "Terima kasih, pembayaran kamu telah berhasil kami konfirmasi.";
                }
            ?>
        </div>

        <div class="detail-box">
            <div class="row-space">
                <span style="color: #666;">ID Pesanan</span>
                <strong>#<?= $order['id']; ?></strong>
            </div>
            <div class="row-space">
                <span style="color: #666;">Metode / Layanan</span>
                <strong><?= htmlspecialchars($metode); ?></strong>
            </div>
            <div class="row-space">
                <span style="color: #666;">Status Pesanan</span>
                <?php if ($is_cod): ?>
                    <span style="background: #fff3cd; color: #856404; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 12px;">PENDING (COD)</span>
                <?php else: ?>
                    <span style="background: #e8f5e9; color: #2e7d32; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 12px;">LUNAS</span>
                <?php endif; ?>
            </div>
            <div class="row-space" style="margin-bottom: 0; margin-top: 10px; padding-top: 10px; border-top: 1px dashed #ccc;">
                <strong>Total Pembayaran</strong>
                <strong class="amount-text"><?= rupiah($order['total']); ?></strong>
            </div>
        </div>

        <a href="index.php" class="btn-home">Kembali ke Beranda</a>
    </div>

    <!-- TAMPILAN VIRTUAL ACCOUNT (Ditampilkan Pertama Kali jika Transfer Bank) -->
    <div id="sectionVA" style="display: <?= !$show_success ? 'block' : 'none'; ?>;">
        <div class="header-title">Pembayaran</div>

        <div class="row-space">
            <span style="color: #666;">Total Pembayaran</span>
            <span class="amount-text"><?= rupiah($order['total']); ?></span>
        </div>

        <div class="row-space" style="align-items: flex-start; margin-top: 18px;">
            <span style="color: #666;">Bayar Dalam</span>
            <div style="text-align: right;">
                <div id="countdown" class="countdown">Menghitung...</div>
                <div class="due-date">Jatuh tempo <?= $tanggal_jatuh_tempo; ?></div>
            </div>
        </div>

        <div class="bank-info">
            <span class="bank-badge" style="background: <?= $bank_bg; ?>;"><?= $bank_code; ?></span>
            <?= htmlspecialchars($metode); ?>
        </div>

        <div style="color: #777; font-size: 12px; margin-top: 15px;">No. Rek/Virtual Account</div>
        <div class="row-space" style="margin-top: 4px;">
            <span id="vaNum" class="va-number"><?= $no_va; ?></span>
            <button type="button" class="btn-copy" onclick="copyVA()">Salin</button>
        </div>

        <div class="instruction-box">
            <p style="color: #00897b; font-weight: 500; margin-bottom: 8px;">
                Proses verifikasi kurang dari 10 menit setelah pembayaran berhasil
            </p>
            <p style="margin: 0;">
                Bayar pesanan ke Virtual Account di atas sebelum membuat pesanan kembali.
            </p>
        </div>

        <button type="button" id="btnSayaSudahBayar" class="btn-pay" onclick="prosesPembayaran()">
            Saya Sudah Bayar
        </button>
    </div>

</div>

<script>
    function copyVA() {
        const vaText = document.getElementById('vaNum').innerText.replace(/\s+/g, '');
        navigator.clipboard.writeText(vaText);
        alert('Nomor Virtual Account berhasil disalin!');
    }

    function prosesPembayaran() {
        const btn = document.getElementById('btnSayaSudahBayar');
        btn.innerHTML = 'Memproses...';
        btn.disabled = true;

        const formData = new FormData();
        formData.append('ajax_confirm', '1');

        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('sectionVA').style.display = 'none';
            document.getElementById('sectionSuccess').style.display = 'block';
        })
        .catch(error => {
            alert('Terjadi kesalahan, silakan coba lagi.');
            btn.innerHTML = '✓ Saya Sudah Bayar';
            btn.disabled = false;
        });
    }

    // COUNTDOWN TIMER REALTIME
    const targetTimestamp = <?= $jatuh_tempo_timestamp; ?> * 1000;

    function updateCountdown() {
        const now = new Date().getTime();
        const distance = targetTimestamp - now;

        const el = document.getElementById("countdown");
        if (!el) return;

        if (distance < 0) {
            el.innerHTML = "Waktu Pembayaran Habis";
            return;
        }

        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        el.innerHTML = hours + " jam " + minutes + " menit " + seconds + " detik";
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>

</body>
</html>