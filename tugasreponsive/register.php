<?php
session_start();
include 'koneksi.php';

 $error = '';
 $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $nomor_telepon = $_POST['nomor_telepon'];
    
    // Validasi
    if (empty($nama) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Semua field harus diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Cek email sudah terdaftar atau belum menggunakan prepared statement
        $check_email = $koneksi->prepare("SELECT Id_member FROM tb_member WHERE Email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $result = $check_email->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Email sudah terdaftar! Silakan login.';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert ke database dengan status 'active' menggunakan prepared statement
            $sql = "INSERT INTO tb_member (Nama_lengkap, Email, Password, Nomor_telepon, Status) 
                    VALUES (?, ?, ?, ?, 'active')";
            
            $stmt = $koneksi->prepare($sql);
            $stmt->bind_param("ssss", $nama, $email, $hashed_password, $nomor_telepon);
            
            if ($stmt->execute()) {
                $success = 'Registrasi berhasil! Silakan login.';
                // Redirect ke login setelah 2 detik
                header("refresh:2;url=login.php");
            } else {
                $error = 'Registrasi gagal: ' . $koneksi->error;
            }
            
            $stmt->close();
        }
        
        $check_email->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Member - StarCoffee</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .auth-container {
            max-width: 450px;
            margin: 100px auto 50px;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .auth-title {
            color: var(--title-color);
            font-size: 2rem;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .auth-subtitle {
            text-align: center;
            color: var(--text-color);
            margin-bottom: 30px;
            font-size: 0.9rem;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--title-color);
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        
        .form-group input:focus {
            border-color: var(--first-color);
            outline: none;
        }
        
        .form-group i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-color);
        }
        
        .input-wrapper {
            position: relative;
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
            transition: background 0.3s;
        }
        
        .btn-submit:hover {
            background: var(--first-color-alt);
        }
        
        .auth-links {
            text-align: center;
            margin-top: 20px;
            color: var(--text-color);
        }
        
        .auth-links a {
            color: var(--first-color);
            font-weight: 600;
            text-decoration: none;
        }
        
        .auth-links a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-error {
            background: #ffe5e5;
            color: #d63031;
            border-left: 4px solid #d63031;
        }
        
        .alert-success {
            background: #e5ffe5;
            color: #27ae60;
            border-left: 4px solid #27ae60;
        }
        
        .benefit-box {
            background: #f0f9ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid var(--first-color);
        }
        
        .benefit-box h4 {
            color: var(--first-color);
            margin-bottom: 10px;
            font-size: 1rem;
        }
        
        .benefit-box ul {
            list-style: none;
            padding: 0;
        }
        
        .benefit-box ul li {
            padding: 5px 0;
            color: var(--text-color);
            font-size: 0.9rem;
        }
        
        .benefit-box ul li i {
            color: var(--first-color);
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <header class="header" id="header">
        <nav class="nav container">
            <a href="index.php" class="nav__logo">STARCOFFEE</a>
        </nav>
    </header>

    <div class="auth-container">
        <h1 class="auth-title">Daftar Member</h1>
        <p class="auth-subtitle">Dapatkan diskon 10% untuk setiap pembelian!</p>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <div class="benefit-box">
            <h4><i class="fa-solid fa-gift"></i> Keuntungan Member:</h4>
            <ul>
                <li><i class="fa-solid fa-check"></i> Diskon 10% setiap pembelian</li>
                <li><i class="fa-solid fa-check"></i> Akses ke promo eksklusif</li>
                <li><i class="fa-solid fa-check"></i> Poin reward setiap transaksi</li>
            </ul>
        </div>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nama">Nama Lengkap *</label>
                <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required placeholder="contoh@email.com">
            </div>

            <div class="form-group">
                <label for="nomor_telepon">Nomor Telepon</label>
                <input type="tel" id="nomor_telepon" name="nomor_telepon" placeholder="081234567890">
            </div>

            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required placeholder="Minimal 6 karakter">
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password *</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="Ulangi password">
            </div>

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-user-plus"></i> Daftar Sekarang
            </button>
        </form>

        <div class="auth-links">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
        
        <div class="auth-links" style="margin-top: 10px;">
            <a href="index.php"><i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>