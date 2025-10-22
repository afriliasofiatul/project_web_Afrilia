<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Debug Cart</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
            background: #f5f5f5;
        }
        .debug-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #ff6b6b;
        }
        .debug-box h2 {
            margin-top: 0;
            color: #ff6b6b;
        }
        pre {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            border: 1px solid #ddd;
        }
        .success {
            border-left-color: #51cf66;
        }
        .success h2 {
            color: #51cf66;
        }
        .info {
            border-left-color: #4dabf7;
        }
        .info h2 {
            color: #4dabf7;
        }
        button {
            background: #4dabf7;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-right: 10px;
        }
        button:hover {
            background: #3787c9;
        }
        .clear-btn {
            background: #ff6b6b;
        }
        .clear-btn:hover {
            background: #d63031;
        }
    </style>
</head>
<body>
    <h1>🔍 Debug Cart Session</h1>

    <div class="debug-box info">
        <h2>Session ID</h2>
        <pre><?php echo session_id(); ?></pre>
    </div>

    <div class="debug-box <?php echo !empty($_SESSION['cart']) ? 'success' : ''; ?>">
        <h2>Isi $_SESSION['cart']</h2>
        <?php if (!empty($_SESSION['cart'])): ?>
            <pre><?php echo json_encode($_SESSION['cart'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
            <p><strong>Total Item:</strong> <?php echo array_sum(array_map(function($item) { return $item['quantity']; }, $_SESSION['cart'])); ?></p>
        <?php else: ?>
            <p style="color: #ff6b6b;"><strong>⚠️ KOSONG!</strong> Keranjang belum ada item</p>
        <?php endif; ?>
    </div>

    <div class="debug-box info">
        <h2>Isi $_SESSION['keranjang'] (jika ada)</h2>
        <?php if (!empty($_SESSION['keranjang'])): ?>
            <pre><?php echo json_encode($_SESSION['keranjang'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
        <?php else: ?>
            <p>Tidak ada (normal, ini buat backup)</p>
        <?php endif; ?>
    </div>

    <div class="debug-box info">
        <h2>Semua $_SESSION</h2>
        <pre><?php echo json_encode($_SESSION, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
    </div>

    <div style="margin-top: 30px;">
        <form method="POST" style="display: inline;">
            <input type="hidden" name="action" value="clear">
            <button type="submit" class="clear-btn">🗑️ Clear Cart</button>
        </form>
        
        <button onclick="location.reload()" style="background: #868e96;">🔄 Refresh</button>
        
        <a href="checkout.php"><button style="background: #51cf66; margin-left: 20px;">✅ Go to Checkout</button></a>
    </div>

    <?php
    // Handle clear cart
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'clear') {
        $_SESSION['cart'] = [];
        echo '<div class="debug-box success"><h2>✅ Cart Cleared!</h2><p>Refresh halaman...</p></div>';
    }
    ?>
</body>
</html>