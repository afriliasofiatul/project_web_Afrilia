<?php
session_start();
include 'koneksi.php';

// Ambil data cart dari session
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$cartItems = [];
$totalPrice = 0;

if (!empty($cart)) {
    foreach ($cart as $product_id => $cartData) {
        $sql = "SELECT Id_produk, Nama_produk, Harga, foto FROM tb_produk WHERE Id_produk = ?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $quantity = $cartData['quantity'] ?? 1;
            $subtotal = $row['Harga'] * $quantity;

            $cartItems[] = [
                'id' => $product_id,
                'name' => $row['Nama_produk'],
                'price' => $row['Harga'],
                'quantity' => $quantity,
                'subtotal' => $subtotal,
                'foto' => $row['foto']
            ];

            $totalPrice += $subtotal;
        }
    }
}

// Hitung diskon member
$discount = 0;
$discount_percentage = 0;
if (isset($_SESSION['is_member']) && $_SESSION['is_member']) {
    $discount_percentage = 10;
    $discount = $totalPrice * ($discount_percentage / 100);
}

$totalAfterDiscount = $totalPrice - $discount;
$tax = $totalAfterDiscount * 0.1;
$grandTotal = $totalAfterDiscount + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - StarCoffee</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .checkout-container {
            max-width: 1200px;
            margin: 100px auto 50px;
            padding: 20px;
            background-color: var(--body-white-color);
            border-radius: 10px;
        }
        
        .checkout-title {
            color: var(--title-color);
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .checkout-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        
        .cart-items-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
        }
        
        .cart-item-row {
            display: flex;
            align-items: center;
            gap: 20px;
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--title-color);
            margin-bottom: 5px;
        }
        
        .item-price {
            color: var(--first-color);
            font-weight: 500;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .qty-btn {
            width: 30px;
            height: 30px;
            border: none;
            background: var(--first-color);
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .qty-btn:hover {
            background: var(--first-color-alt);
        }
        
        .qty-display {
            width: 40px;
            text-align: center;
            font-weight: 600;
        }
        
        .item-subtotal {
            font-weight: 600;
            color: var(--title-color);
            min-width: 120px;
            text-align: right;
        }
        
        .remove-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .remove-btn:hover {
            background: #c0392b;
        }
        
        .order-summary {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            height: fit-content;
        }
        
        .summary-title {
            font-size: 1.5rem;
            color: var(--title-color);
            margin-bottom: 20px;
            font-weight: 600;
        }

        .member-badge-checkout {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            padding: 12px 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        .member-badge-checkout i {
            margin-right: 8px;
            font-size: 1.2rem;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }

        .discount-row {
            color: #27ae60;
            font-weight: 600;
            background: #e8f8f5;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .discount-amount {
            color: #27ae60;
        }
        
        .summary-row:last-child {
            border-bottom: none;
            padding-top: 15px;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--title-color);
        }
        
        .checkout-btn {
            width: 100%;
            padding: 15px;
            background: var(--first-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
        }
        
        .checkout-btn:hover {
            background: var(--first-color-alt);
        }
        
        .empty-cart {
            text-align: center;
            padding: 50px;
            color: var(--text-color);
        }
        
        .continue-shopping {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 30px;
            background: var(--first-color);
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .non-member-info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
            text-align: center;
        }

        .non-member-info a {
            color: var(--first-color);
            font-weight: 600;
            text-decoration: underline;
        }
        
        @media screen and (max-width: 768px) {
            .checkout-content {
                grid-template-columns: 1fr;
            }
            
            .cart-item-row {
                flex-wrap: wrap;
            }
            
            .item-subtotal {
                width: 100%;
                text-align: left;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <!--==================== HEADER ====================-->
    <header class="header" id="header">
        <nav class="nav container">
            <a href="index.php" class="nav__logo">STARCOFFEE</a>
            
            <!-- Member Status -->
            <?php if (isset($_SESSION['is_member']) && $_SESSION['is_member']): ?>
                <div class="header-member-badge">
                    <i class="ri-vip-crown-fill"></i>
                    <span><?php echo htmlspecialchars($_SESSION['member_name']); ?></span>
                </div>
            <?php endif; ?>
            
            <div class="cart-icon">
                <i class="fa-solid fa-cart-shopping"></i>
                <span><?php echo array_sum(array_map(function($item) { return $item['quantity']; }, $cart)); ?></span>
            </div>
        </nav>
    </header>

    <div class="checkout-container">
        <h1 class="checkout-title">Checkout</h1>
        
        <?php if (empty($cartItems)): ?>
            <div class="empty-cart">
                <i class="fa-solid fa-cart-shopping" style="font-size: 4rem; color: #ccc;"></i>
                <h2>Keranjang Anda Kosong</h2>
                <p>Silakan tambahkan produk ke keranjang terlebih dahulu</p>
                <a href="index.php#products" class="continue-shopping">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <div class="checkout-content">
                <div class="cart-items-section">
                    <h2 class="summary-title">Item Pesanan</h2>
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item-row" data-product-id="<?php echo $item['id']; ?>">
                            <img src="assets/img/<?php echo htmlspecialchars($item['foto']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                 class="item-image">
                            
                            <div class="item-details">
                                <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                <div class="item-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                            </div>
                            
                            <div class="quantity-controls">
                                <button class="qty-btn decrease-qty" data-id="<?php echo $item['id']; ?>">-</button>
                                <span class="qty-display"><?php echo $item['quantity']; ?></span>
                                <button class="qty-btn increase-qty" data-id="<?php echo $item['id']; ?>">+</button>
                            </div>
                            
                            <div class="item-subtotal">
                                Rp <span class="subtotal-value"><?php echo number_format($item['subtotal'], 0, ',', '.'); ?></span>
                            </div>
                            
                            <button class="remove-btn" data-id="<?php echo $item['id']; ?>">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-summary">
                    <h3 class="summary-title">Ringkasan Pesanan</h3>
                    
                    <?php if (isset($_SESSION['is_member']) && $_SESSION['is_member']): ?>
                        <div class="member-badge-checkout">
                            <i class="fa-solid fa-crown"></i>
                            <span>Member Discount Active!</span>
                        </div>
                    <?php else: ?>
                        <div class="non-member-info">
                            <i class="fa-solid fa-info-circle"></i>
                            <p style="margin: 5px 0;">Belum jadi member? <a href="register.php">Daftar sekarang</a> dan dapatkan diskon 10%!</p>
                        </div>
                    <?php endif; ?>
                    
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal">Rp <?php echo number_format($totalPrice, 0, ',', '.'); ?></span>
                    </div>
                    
                    <?php if ($discount > 0): ?>
                        <div class="discount-row">
                            <div style="display: flex; justify-content: space-between;">
                                <span><i class="fa-solid fa-tag"></i> Diskon Member (<?php echo $discount_percentage; ?>%)</span>
                                <span class="discount-amount">- Rp <?php echo number_format($discount, 0, ',', '.'); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="summary-row">
                        <span>Pajak (10%)</span>
                        <span id="tax">Rp <?php echo number_format($tax, 0, ',', '.'); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Total</span>
                        <span id="total">Rp <?php echo number_format($grandTotal, 0, ',', '.'); ?></span>
                    </div>
                    
                    <a href="payment.php">
                        <button class="checkout-btn">
                            <i class="fa-solid fa-check"></i> Proses Pembayaran
                        </button>
                    </a>
                    
                    <a href="index.php#products" class="continue-shopping" style="display: block; text-align: center; margin-top: 15px; background: transparent; color: var(--first-color);">
                        <i class="fa-solid fa-arrow-left"></i> Lanjut Belanja
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function updateTotals() {
            let subtotal = 0;
            
            $('.cart-item-row').each(function() {
                const qty = parseInt($(this).find('.qty-display').text());
                const priceText = $(this).find('.item-price').text();
                const price = parseInt(priceText.replace(/\D/g, ''));
                const itemSubtotal = qty * price;
                subtotal += itemSubtotal;
                
                $(this).find('.subtotal-value').text(itemSubtotal.toLocaleString('id-ID'));
            });
            
            // Hitung diskon member (jika ada)
            const isMember = <?php echo (isset($_SESSION['is_member']) && $_SESSION['is_member']) ? 'true' : 'false'; ?>;
            let discount = 0;
            if (isMember) {
                discount = subtotal * 0.1; // 10% discount
            }
            
            const totalAfterDiscount = subtotal - discount;
            const tax = totalAfterDiscount * 0.1;
            const total = totalAfterDiscount + tax;
            
            $('#subtotal').text('Rp ' + subtotal.toLocaleString('id-ID'));
            
            if (isMember) {
                $('.discount-amount').text('- Rp ' + discount.toLocaleString('id-ID'));
            }
            
            $('#tax').text('Rp ' + tax.toLocaleString('id-ID'));
            $('#total').text('Rp ' + total.toLocaleString('id-ID'));
        }
        
        $('.increase-qty').on('click', function() {
            const productId = $(this).data('id');
            const qtyDisplay = $(this).siblings('.qty-display');
            const currentQty = parseInt(qtyDisplay.text());
            
            $.ajax({
                url: 'update-cart.php',
                method: 'POST',
                data: { product_id: productId, action: 'increase' },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        qtyDisplay.text(currentQty + 1);
                        updateTotals();
                        $('.cart-icon span').text(response.cart_count);
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(err) {
                    console.error('AJAX error:', err);
                }
            });
        });
        
        $('.decrease-qty').on('click', function() {
            const productId = $(this).data('id');
            const qtyDisplay = $(this).siblings('.qty-display');
            const currentQty = parseInt(qtyDisplay.text());
            
            if (currentQty > 1) {
                $.ajax({
                    url: 'update-cart.php',
                    method: 'POST',
                    data: { product_id: productId, action: 'decrease' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            qtyDisplay.text(currentQty - 1);
                            updateTotals();
                            $('.cart-icon span').text(response.cart_count);
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(err) {
                        console.error('AJAX error:', err);
                    }
                });
            }
        });
        
        $('.remove-btn').on('click', function() {
            const productId = $(this).data('id');
            const itemRow = $(this).closest('.cart-item-row');
            
            if (confirm('Apakah Anda yakin ingin menghapus item ini?')) {
                $.ajax({
                    url: 'update-cart.php',
                    method: 'POST',
                    data: { product_id: productId, action: 'remove' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            itemRow.fadeOut(300, function() {
                                $(this).remove();
                                updateTotals();
                                $('.cart-icon span').text(response.cart_count);
                                
                                if (response.cart_count === 0) {
                                    location.reload();
                                }
                            });
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(err) {
                        console.error('AJAX error:', err);
                    }
                });
            }
        });
    </script>
</body>
</html>