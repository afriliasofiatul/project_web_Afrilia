<?php
session_start();
header('Content-Type: application/json');

try {
    // Hitung total item di keranjang dari session cart (bukan keranjang)
    $total_items = 0;
    
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total_items += $item['quantity'];
        }
    }
    
    echo json_encode([
        'success' => true,
        'total_items' => $total_items
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'total_items' => 0
    ]);
}
?>