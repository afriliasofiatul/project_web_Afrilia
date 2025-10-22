<?php
session_start();

header('Content-Type: application/json');

// DEBUG: Log the request
error_log("ADD-TO-CART REQUEST: " . json_encode($_POST));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metode tidak valid.']);
    exit;
}

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Product ID tidak valid: ' . $product_id]);
    exit;
}

// Inisialisasi cart jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// DUMMY PRODUCTS (ganti dengan database query kalau butuh)
$dummy_products = [
    1 => ['nama' => 'ICE COFFEE MOCHA', 'harga' => 20000, 'foto' => 'foto1.jpg'],
    2 => ['nama' => 'COFFEE WITH CREAM', 'harga' => 22000, 'foto' => 'foto2.jpg'],
    3 => ['nama' => 'ESPRESSO', 'harga' => 18000, 'foto' => 'foto3.jpg'],
    4 => ['nama' => 'CAPPUCCINO', 'harga' => 25000, 'foto' => 'foto4.jpg'],
];

if (!isset($dummy_products[$product_id])) {
    echo json_encode(['success' => false, 'message' => 'Produk ID ' . $product_id . ' tidak ditemukan.']);
    exit;
}

$product = $dummy_products[$product_id];

// Tambah atau update di cart
if (isset($_SESSION['cart'][$product_id])) {
    // Sudah ada, increment quantity
    $_SESSION['cart'][$product_id]['quantity']++;
} else {
    // Baru, tambah item baru
    $_SESSION['cart'][$product_id] = [
        'id' => $product_id,
        'nama' => $product['nama'],
        'harga' => $product['harga'],
        'foto' => $product['foto'],
        'quantity' => 1
    ];
}

// Hitung total items
$total_items = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_items += $item['quantity'];
}

// DEBUG: Log the session after update
error_log("SESSION CART AFTER ADD: " . json_encode($_SESSION['cart']));

echo json_encode([
    'success' => true,
    'message' => 'Produk berhasil ditambahkan!',
    'total_items' => $total_items,
    'cart_data' => $_SESSION['cart']
]);
?>