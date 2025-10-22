<?php
session_start();

// Hapus semua session member
unset($_SESSION['member_id']);
unset($_SESSION['member_name']);
unset($_SESSION['member_email']);
unset($_SESSION['is_member']);

// Redirect ke halaman utama
header('Location: index.php');
exit;
?>