<?php
session_start();
include 'koneksi.php';

// Ambil data dari form payment.php
 $nama_pelanggan = $_POST['nama_pelanggan'] ?? '';
 $email = $_POST['email'] ?? '';
 $nomor_telepon = $_POST['nomor_telepon'] ?? '';
 $alamat = $_POST['alamat'] ?? '';
 $total_harga = (float)($_POST['total_harga'] ?? 0);

// --- 1. INSERT ke tb_pelanggan (Menggunakan Prepared Statement) ---
 $sql_pelanggan = "INSERT INTO tb_pelanggan (Nama_pelanggan, Email, Nomor_telepon, Alamat) VALUES (?, ?, ?, ?)";
 $stmt_pelanggan = $koneksi->prepare($sql_pelanggan);

// "ssss" berarti keempat parameter adalah string (s)
 $stmt_pelanggan->bind_param("ssss", $nama_pelanggan, $email, $nomor_telepon, $alamat);

if (!$stmt_pelanggan->execute()) {
    die("Error insert pelanggan: " . $stmt_pelanggan->error);
}

// Ambil ID pelanggan yang baru dibuat
 $id_pelanggan = $stmt_pelanggan->insert_id;
 $stmt_pelanggan->close();

// --- 2. INSERT ke tb_pesanan (Menggunakan Prepared Statement) ---
 $tanggal_pesanan = date('Y-m-d H:i:s');
 $status_pesanan = 'Selesai';

 $sql_pesanan = "INSERT INTO tb_pesanan (Id_pelanggan, Tanggal_pemesanan, Total_jumlah_pembayaran, Status) VALUES (?, ?, ?, ?)";
 $stmt_pesanan = $koneksi->prepare($sql_pesanan);

// "isds" berarti: i=integer, s=string, d=double/decimal, s=string
 $stmt_pesanan->bind_param("isds", $id_pelanggan, $tanggal_pesanan, $total_harga, $status_pesanan);

if (!$stmt_pesanan->execute()) {
    die("Error insert pesanan: " . $stmt_pesanan->error);
}

// Ambil ID pesanan yang baru dibuat
 $id_pesanan = $stmt_pesanan->insert_id;
 $stmt_pesanan->close();

// --- 3. INSERT ke tb_pembayaran (Menggunakan Prepared Statement) ---
 $metode_pembayaran = 'Y'; // ENUM: 'Y' atau 'N'
 $tanggal_pembayaran = date('Y-m-d H:i:s');

 $sql_pembayaran = "INSERT INTO tb_pembayaran (Id_pesanan, Tanggal_pembayaran, Metode_pembayaran, Jumlah_yang_dibayarkan) VALUES (?, ?, ?, ?)";
 $stmt_pembayaran = $koneksi->prepare($sql_pembayaran);

// "issd" berarti: i=integer, s=string, s=string, d=double/decimal
 $stmt_pembayaran->bind_param("issd", $id_pesanan, $tanggal_pembayaran, $metode_pembayaran, $total_harga);

if (!$stmt_pembayaran->execute()) {
    die("Error insert pembayaran: " . $stmt_pembayaran->error);
}

// Ambil ID pembayaran yang baru dibuat
 $is_member = isset($_POST['is_member']) ? true : false;
 $discount = $is_member ? ($total_harga * 0.10) : 0;
 $total_setelah_diskon = $total_harga - $discount;
 $id_pembayaran = $stmt_pembayaran->insert_id;
 $stmt_pembayaran->close();

// Simpan data ke session untuk receipt
$_SESSION['order_data'] = [
    'id_pembayaran' => $id_pembayaran,
    'id_pesanan' => $id_pesanan,
    'id_pelanggan' => $id_pelanggan,
    'nama_pelanggan' => $nama_pelanggan,
    'email' => $email,
    'nomor_telepon' => $nomor_telepon,
    'alamat' => $alamat,
    'total_harga' => $total_setelah_diskon,
    'tanggal_pembayaran' => $tanggal_pembayaran,
    'cart' => $_SESSION['cart'] ?? [],
    'is_member' => $is_member,
    'discount' => $discount
];

// Hapus cart
unset($_SESSION['cart']);

// Redirect ke receipt
header('Location: receipt.php');
exit;
?>