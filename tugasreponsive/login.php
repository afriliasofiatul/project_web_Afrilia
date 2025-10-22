<?php
// Memulai session untuk menyimpan data login
session_start();

// Menghubungkan ke file koneksi database
include 'koneksi.php';

// Inisialisasi variabel untuk pesan error
 $error = '';

// Cek apakah form disubmit dengan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validasi input sederhana
    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi!';
    } else {
        // --- PEMBAHARUAN: Menggunakan Prepared Statements untuk keamanan ---
        // Ini mencegah SQL Injection
        $sql = "SELECT Id_member, Nama_lengkap, Email, Password, Status FROM tb_member WHERE Email = ?";
        
        // Menyiapkan statement
        $stmt = $koneksi->prepare($sql);
        
        // Mengikat parameter email ke statement
        $stmt->bind_param("s", $email);
        
        // Menjalankan query
        $stmt->execute();
        
        // Mendapatkan hasil query
        $result = $stmt->get_result();

        // Cek apakah email ditemukan di database
        if ($result->num_rows === 1) {
            // Ambil data member
            $member = $result->fetch_assoc();

            // --- PEMBAHARUAN: Pengecekan status akun lebih jelas ---
            // Pastikan akun dalam keadaan aktif
            if ($member['Status'] === 'active') {
                
                // Verifikasi password yang dimasukkan dengan hash di database
                if (password_verify($password, $member['Password'])) {
                    // Jika password benar, set session
                    $_SESSION['member_id'] = $member['Id_member'];
                    $_SESSION['member_name'] = $member['Nama_lengkap'];
                    $_SESSION['member_email'] = $member['Email'];
                    $_SESSION['is_member'] = true;
                    
                    // Redirect ke halaman utama setelah login berhasil
                    header('Location: index.php');
                    exit; // Penting untuk menghentikan eksekusi script
                } else {
                    // Jika password salah
                    $error = 'Password yang Anda masukkan salah!';
                }
            } else {
                // Jika akun tidak aktif
                $error = 'Akun Anda belum aktif. Silakan hubungi admin atau verifikasi email Anda.';
            }
        } else {
            // Jika email tidak ditemukan di database
            $error = 'Email tidak terdaftar!';
        }

        // Tutup statement
        $stmt->close();
    }
}

// Tutup koneksi database
 $koneksi->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Member - StarCoffee</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        /* CSS tidak berubah, saya biarkan seperti aslinya */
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
        
        .member-badge {
            background: linear-gradient(135deg, var(--first-color), var(--first-color-alt));
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .member-badge i {
            font-size: 3rem;
            margin-bottom: 10px;
        }
        
        .member-badge h3 {
            margin: 0;
            font-size: 1.2rem;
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
        <div class="member-badge">
            <i class="fa-solid fa-crown"></i>
            <h3>Member Login</h3>
            <p style="font-size: 0.9rem; margin: 5px 0 0 0;">Dapatkan diskon 10% setiap pembelian</p>
        </div>
        
        <h1 class="auth-title">Selamat Datang!</h1>
        <p class="auth-subtitle">Login untuk menikmati keuntungan member</p>
        
        <!-- Tampilkan pesan error jika ada -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="contoh@email.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Masukkan password">
            </div>

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </button>
        </form>

        <div class="auth-links">
            Belum punya akun? <a href="register.php">Daftar sekarang</a>
        </div>
        
        <div class="auth-links" style="margin-top: 10px;">
            <a href="index.php"><i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>