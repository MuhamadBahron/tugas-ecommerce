<?php
// File: register.php
session_start();
require 'koneksi.php';

$pesan = "";
$sukses = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    // Validasi
    if (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter!";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Password dan Konfirmasi Password tidak cocok!";
    } else {
        $cek = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $cek->execute([$email]);
        
        if ($cek->rowCount() > 0) {
            $pesan = "Email sudah terdaftar! Silakan login.";
        } else {
            $hash_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'pembeli')");
            
            if ($stmt->execute([$nama, $email, $hash_password])) {
                $_SESSION['pesan_sukses'] = "Registrasi berhasil! Silakan login.";
                header("Location: login.php");
                exit;
            } else {
                $pesan = "Terjadi kesalahan saat mendaftar.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - EduMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 50%, #FFCC80 100%);
            padding: 20px;
        }

        .register-container {
            display: flex;
            width: 100%;
            max-width: 950px;
            min-height: 600px;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(255, 152, 0, 0.25);
        }

        /* ===== KIRI: BRANDING PANEL ===== */
        .brand-panel {
            flex: 1;
            background: linear-gradient(160deg, #FF9800 0%, #FF6F00 100%);
            padding: 50px 40px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }

        .brand-panel::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 50%;
            bottom: -80px;
            left: -60px;
        }

        .brand-logo {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .brand-panel h1 {
            font-size: 36px;
            line-height: 1.3;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .brand-panel p {
            font-size: 15px;
            line-height: 1.7;
            opacity: 0.92;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .brand-features {
            list-style: none;
            position: relative;
            z-index: 1;
        }

        .brand-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: 500;
        }

        .brand-features li i {
            background: rgba(255, 255, 255, 0.2);
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 14px;
        }

        /* ===== KANAN: FORM PANEL ===== */
        .form-panel {
            flex: 1.1;
            padding: 50px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 30px;
        }

        .form-header h2 {
            font-size: 26px;
            color: #333;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .form-header p {
            font-size: 14px;
            color: #888;
        }

        .form-group {
            margin-bottom: 18px;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #555;
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #FF9800;
            font-size: 15px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 13px 15px 13px 45px;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            background: #fafafa;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: #FF9800;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(255, 152, 0, 0.12);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 152, 0, 0.35);
        }

        .alert {
            background: #FFEBEE;
            color: #C62828;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-left: 4px solid #C62828;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 25px 0;
            color: #bbb;
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #eee;
        }

        .link-login {
            text-align: center;
            font-size: 14px;
            color: #666;
        }

        .link-login a {
            color: #FF9800;
            font-weight: 600;
            text-decoration: none;
        }

        .link-login a:hover {
            text-decoration: underline;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .brand-panel { display: none; }
            .register-container { max-width: 450px; min-height: auto; }
            .form-panel { padding: 40px 30px; }
        }
    </style>
</head>
<body>

    <div class="register-container">
        
        <!-- PANEL KIRI: BRANDING -->
        <div class="brand-panel">
            <div class="brand-logo">🛒 EduMart</div>
            <h1>Mulai Belanja<br>Cara Baru!</h1>
            <p>Bergabunglah dengan ribuan pembeli cerdas yang sudah merasakan pengalaman belanja hemat, seru, dan menguntungkan.</p>
            <ul class="brand-features">
                <li><i class="fa-solid fa-tags"></i> Harga normal & diskon menarik</li>
                <li><i class="fa-solid fa-users"></i> Patungan beli bareng teman</li>
                <li><i class="fa-solid fa-hand-holding-dollar"></i> Tawar harga sesukamu (NYOP)</li>
            </ul>
        </div>

        <!-- PANEL KANAN: FORM -->
        <div class="form-panel">
            <div class="form-header">
                <h2>Buat Akun Baru</h2>
                <p>Isi data di bawah untuk mulai berbelanja.</p>
            </div>

            <?php if($pesan): ?>
                <div class="alert">
                    <i class="fa-solid fa-circle-exclamation"></i> <?= $pesan; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="nama" required placeholder="Masukkan nama lengkap" value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" required placeholder="contoh@email.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" required placeholder="Minimal 6 karakter">
                    </div>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="konfirmasi" required placeholder="Ulangi password">
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-user-plus"></i> Daftar Sekarang
                </button>
            </form>

            <div class="divider">ATAU</div>

            <div class="link-login">
                Sudah punya akun? <a href="login.php">Masuk di sini</a>
            </div>
        </div>

    </div>

</body>
</html>