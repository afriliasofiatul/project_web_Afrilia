<?php
$host = "localhost";      // Ganti jika hostname berbeda
$user = "root";           // Ganti sesuai user MySQL
$pass = "";               // Ganti sesuai password MySQL
$db   = "db_chofeeshop";        // Nama database

// Membuat koneksi
$koneksi = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
