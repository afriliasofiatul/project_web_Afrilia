<?php
session_start();
include 'koneksi.php';

// Cek apakah ada cart
if (empty($_SESSION['cart'])) {
    header('Location: checkout.php');
    exit;
}

// Hitung total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['harga'] * $item['quantity'];
}
$tax = $total * 0.1;
$grand_total = $total + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - StarCoffee</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .payment-container {
            max-width: 600px;
            margin: 100px auto 50px;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .payment-title {
            color: var(--title-color);
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--title-color);
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--first-color);
            box-shadow: 0 0 5px rgba(212, 165, 116, 0.3);
        }

        .order-summary {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        .summary-row:last-child {
            border-bottom: none;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--first-color);
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: var(--first-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: var(--first-color-alt);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: var(--first-color);
            text-decoration: none;
            font-weight: 600;
        }

        .error-message {
            background: #ffe5e5;
            color: #d63031;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
        }

        .error-message.show {
            display: block;
        }
    </style>
</head>
<body>
    <header class="header" id="header">
        <nav class="nav container">
            <a href="index.php" class="nav__logo">STARCOFFEE</a>
        </nav>
    </header>

    <div class="payment-container">
        <h1 class="payment-title">Data Pembayaran</h1>

        <div class="order-summary">
            <h3 style="margin-bottom: 15px; color: var(--title-color);">Ringkasan Pesanan</h3>
            <div class="summary-row">
                <span>Subtotal</span>
                <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
            </div>
            <div class="summary-row">
                <span>Pajak (10%)</span>
                <span>Rp <?php echo number_format($tax, 0, ',', '.'); ?></span>
            </div>
            <div class="summary-row">
                <span>Total</span>
                <span>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></span>
            </div>
        </div>

        <div class="error-message" id="error-msg"></div>

        <form id="payment-form" method="POST" action="process-payment.php">
            <div class="form-group">
                <label for="nama_pelanggan">Nama Lengkap *</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" required placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required placeholder="Masukkan email">
            </div>

            <div class="form-group">
                <label for="nomor_telepon">Nomor Telepon *</label>
                <input type="tel" id="nomor_telepon" name="nomor_telepon" required placeholder="Contoh: 081234567890">
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap *</label>
                <input type="text" id="alamat" name="alamat" required placeholder="Masukkan alamat lengkap">
            </div>

            <input type="hidden" name="total_harga" value="<?php echo $grand_total; ?>">

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-check"></i> Lanjut ke Struk
            </button>

            <a href="checkout.php" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Checkout
            </a>
        </form>
    </div>

    <script>
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const nama = document.getElementById('nama_pelanggan').value.trim();
            const email = document.getElementById('email').value.trim();
            const telp = document.getElementById('nomor_telepon').value.trim();
            const alamat = document.getElementById('alamat').value.trim();
            const errorMsg = document.getElementById('error-msg');

            // Validasi
            if (!nama || !email || !telp || !alamat) {
                errorMsg.textContent = 'Semua field harus diisi!';
                errorMsg.classList.add('show');
                return;
            }

            if (!/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/.test(email)) {
                errorMsg.textContent = 'Email tidak valid!';
                errorMsg.classList.add('show');
                return;
            }

            if (!/^\d{10,13}$/.test(telp)) {
                errorMsg.textContent = 'Nomor telepon harus 10-13 digit!';
                errorMsg.classList.add('show');
                return;
            }

            errorMsg.classList.remove('show');
            this.submit();
        });
    </script>
</body>
</html>