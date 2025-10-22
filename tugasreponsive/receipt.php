<?php
session_start();

// Cek apakah ada order data
if (empty($_SESSION['order_data'])) {
    header('Location: index.php');
    exit;
}

 $order = $_SESSION['order_data'];
 $order['is_member'] = $order['is_member'] ?? false;
 $cart = $order['cart'];
 $subtotal = 0;

foreach ($cart as $item) {
    $subtotal += $item['harga'] * $item['quantity'];
}

// Cek membership
$is_member = !empty($order['is_member']);

// Hitung diskon otomatis
$discount = $is_member ? $subtotal * 0.10 : 0;

// Hitung total
$is_member = !empty($order['is_member']);
$discount = $is_member ? $subtotal * 0.10 : 0;
$totalAfterDiscount = $subtotal - $discount;
$tax = $totalAfterDiscount * 0.10;
$total = $totalAfterDiscount + $tax;


// --- PERUBAAN DIMULAI DI SINI ---
// Set nilai default untuk 'is_member' dan 'member_name' untuk menghindari warning "Undefined array key"
// Jika 'is_member' tidak ada di array $order, maka nilainya akan dianggap false.
// Jika 'member_name' tidak ada, maka nilainya akan dianggap 'Member'.
 $is_member = $order['is_member'] ?? false;
 $member_name = $order['member_name'] ?? 'Member';
// --- PERUBAEAN SELESAI ---
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - StarCoffee</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f5f5;
            padding: 20px;
            font-family: 'Courier New', monospace;
        }

        .receipt-container {
            max-width: 450px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .thermal-receipt {
            width: 280px;
            margin: 0 auto;
            padding: 20px 10px;
            text-align: center;
            font-size: 12px;
            line-height: 1.6;
            border: 2px dashed #333;
            background: white;
        }

        .receipt-header {
            margin-bottom: 15px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .receipt-header h1 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .receipt-header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .member-badge-receipt {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            padding: 8px;
            border-radius: 5px;
            margin: 10px 0;
            font-weight: bold;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .receipt-number {
            font-weight: bold;
            margin: 10px 0;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        .receipt-info {
            text-align: left;
            margin-bottom: 15px;
            font-size: 10px;
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
            word-break: break-word;
        }

        .info-label {
            flex: 0 0 60px;
            font-weight: bold;
        }

        .info-value {
            flex: 1;
            text-align: right;
            padding-left: 10px;
        }

        .receipt-items {
            text-align: left;
            margin-bottom: 15px;
            border-bottom: 1px dashed #333;
            padding-bottom: 10px;
            font-size: 10px;
        }

        .items-header {
            font-weight: bold;
            margin-bottom: 8px;
            border-bottom: 1px solid #333;
            padding-bottom: 5px;
            display: flex;
            justify-content: space-between;
            gap: 5px;
        }

        .items-header span:first-child {
            flex: 1;
        }

        .items-header span:nth-child(2) {
            width: 25px;
            text-align: center;
        }

        .items-header span:last-child {
            width: 60px;
            text-align: right;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            gap: 5px;
            margin-bottom: 4px;
        }

        .item-name {
            flex: 1;
            text-align: left;
        }

        .item-qty {
            width: 25px;
            text-align: center;
        }

        .item-subtotal {
            width: 60px;
            text-align: right;
        }

        .item-price-note {
            font-size: 9px;
            color: #666;
            text-align: left;
            margin-bottom: 3px;
            margin-left: 5px;
        }

        .receipt-total {
            text-align: right;
            margin-bottom: 15px;
            font-size: 10px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        .discount-row {
            background: #e8f8f5;
            color: #27ae60;
            padding: 5px;
            border-radius: 3px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .total-row.grand-total {
            font-weight: bold;
            font-size: 12px;
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
            padding: 8px 0;
            margin: 8px 0;
        }

        .receipt-footer {
            text-align: center;
            font-size: 9px;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px dashed #333;
            line-height: 1.5;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-print {
            background: #d4a574;
            color: white;
        }

        .btn-print:hover {
            background: #c4955f;
        }

        .btn-home {
            background: #868e96;
            color: white;
            text-decoration: none;
            display: inline-block;
        }

        .btn-home:hover {
            background: #748293;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .button-group {
                display: none !important;
            }
            
            .receipt-container {
                box-shadow: none;
                margin: 0;
                padding: 0;
                max-width: 100%;
            }

            .thermal-receipt {
                border: none;
                width: 80mm;
            }

            @page {
                size: 80mm auto;
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="thermal-receipt">
            <!-- HEADER -->
            <div class="receipt-header">
                <h1>STARCOFFEE</h1>
                <p>Toko Kopi Berkualitas</p>
                <p>Terima Kasih!</p>
            </div>

            <!-- MEMBER BADGE (jika member) -->
            <?php if ($is_member): ?>
                <div class="member-badge-receipt">
                    <i class="fa-solid fa-crown"></i>
                    <span>MEMBER: <?php echo strtoupper(substr($member_name, 0, 15)); ?></span>
                </div>
            <?php endif; ?>

            <!-- NOMOR & TANGGAL -->
            <div class="receipt-number">
                NO: <?php echo str_pad($order['id_pembayaran'], 6, '0', STR_PAD_LEFT); ?>
            </div>

            <!-- INFO PELANGGAN -->
            <div class="receipt-info">
                <div class="info-row">
                    <span class="info-label">Tgl:</span>
                    <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($order['tanggal_pembayaran'])); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nama:</span>
                    <span class="info-value"><?php echo htmlspecialchars(substr($order['nama_pelanggan'], 0, 20)); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Telp:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['nomor_telepon']); ?></span>
                </div>
            </div>

            <!-- ITEM PESANAN -->
            <div class="receipt-items">
                <div class="items-header">
                    <span>Produk</span>
                    <span>Qty</span>
                    <span>Harga</span>
                </div>

                <?php foreach ($cart as $item): ?>
                    <div class="item-row">
                        <span class="item-name"><?php echo htmlspecialchars(substr($item['nama'], 0, 18)); ?></span>
                        <span class="item-qty">x<?php echo $item['quantity']; ?></span>
                        <span class="item-subtotal">Rp <?php echo number_format($item['harga'] * $item['quantity'], 0, '.', ','); ?></span>
                    </div>
                    <div class="item-price-note">
                        @ Rp <?php echo number_format($item['harga'], 0, '.', ','); ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- TOTAL -->
            <div class="receipt-total">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>Rp <?php echo number_format($subtotal, 0, '.', ','); ?></span>
                </div>
                
                <?php if ($discount > 0): ?>
                    <div class="total-row discount-row">
                        <span>Diskon Member 10%:</span>
                        <span>- Rp <?php echo number_format($discount, 0, '.', ','); ?></span>
                    </div>
                <?php endif; ?>
                
                <div class="total-row">
                    <span>Pajak 10%:</span>
                    <span>Rp <?php echo number_format($tax, 0, '.', ','); ?></span>
                </div>
                <div class="total-row grand-total">
                    <span>TOTAL</span>
                    <span>Rp <?php echo number_format($total, 0, '.', ','); ?></span>
                </div>
                
                <?php if ($discount > 0): ?>
                    <div style="margin-top: 10px; font-size: 9px; color: #27ae60; font-weight: bold;">
                        ★ Anda hemat Rp <?php echo number_format($discount, 0, '.', ','); ?> ★
                    </div>
                <?php endif; ?>
            </div>

            <!-- FOOTER -->
            <div class="receipt-footer">
                <p>══════════════════════</p>
                <p>Terima kasih telah berbelanja!</p>
                <?php if (!$is_member): ?>
                    <p style="margin-top: 8px; color: #e67e22; font-weight: bold;">
                        Daftar member & dapatkan diskon 10%!
                    </p>
                <?php else: ?>
                    <p style="margin-top: 8px; color: #27ae60; font-weight: bold;">
                        Terima kasih Member setia kami!
                    </p>
                <?php endif; ?>
                <p>Selamat menikmati kopi Anda</p>
                <p>Datang lagi yaa.. </p>
                <p style="margin-top: 8px; font-size: 8px;">
                    <?php echo date('d/m/Y H:i:s'); ?>
                </p>
            </div>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="button-group">
            <button class="btn btn-print" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Cetak Struk
            </button>
            <a href="index.php" class="btn btn-home">
                <i class="fa-solid fa-home"></i> Kembali
            </a>
        </div>
    </div>
</body>
</html>