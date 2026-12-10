<?php
// File: login.php
session_start();
require 'koneksi.php';

// ============================================================
// AUTO-FIX: Pastikan akun admin & pembeli selalu valid
// Blok ini jalan otomatis setiap kali login.php dibuka.
// Kalau hash rusak/salah, otomatis diperbaiki.
// ============================================================
$akun_wajib = [
    ['Administrator', 'admin@edumart.com',   'admin123',   'admin'],
    ['Budi Pembeli',  'pembeli@edumart.com', 'pembeli123', 'pembeli'],
];

foreach ($akun_wajib as $akun) {
    list($nama, $email, $pass_asli, $role) = $akun;
    $hash_benar = password_hash($pass_asli, PASSWORD_DEFAULT);

    // Cek apakah user ada
    $cek = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $cek->execute([$email]);
    $existing = $cek->fetch();

    if (!$existing) {
        // Belum ada → buat baru
        $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?,?,?,?)")
            ->execute([$nama, $email, $hash_benar, $role]);
    } else {
        // Sudah ada → cek apakah password-nya cocok dengan yang seharusnya
        if (!password_verify($pass_asli, $existing['password'])) {
            // Hash rusak → perbaiki
            $pdo->prepare("UPDATE users SET password = ?, nama = ?, role = ? WHERE email = ?")
                ->execute([$hash_benar, $nama, $role, $email]);
        }
    }
}
// ============================================================
// SELESAI AUTO-FIX
// ============================================================

// Kalau sudah login, langsung redirect
if (isset($_SESSION['user_id'])) {
    header("Location: " . ($_SESSION['role'] == 'admin' ? "admin/dashboard.php" : "index.php"));
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $pesan = "Email dan password wajib diisi!";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            $pesan = "Email tidak terdaftar!";
        } elseif (!password_verify($password, $user['password'])) {
            $pesan = "Password salah!";
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EduMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body { min-height:100vh; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#FFF3E0 0%,#FFE0B2 50%,#FFCC80 100%); padding:20px; }
        .login-container { display:flex; width:100%; max-width:950px; min-height:620px; background:#fff; border-radius:24px; overflow:hidden; box-shadow:0 25px 60px rgba(255,152,0,0.25); }
        .brand-panel { flex:1; background:linear-gradient(160deg,#FF9800 0%,#FF6F00 100%); padding:50px 40px; color:#fff; display:flex; flex-direction:column; justify-content:center; position:relative; overflow:hidden; }
        .brand-panel::before { content:''; position:absolute; width:300px; height:300px; background:rgba(255,255,255,0.08); border-radius:50%; top:-100px; right:-100px; }
        .brand-panel::after { content:''; position:absolute; width:200px; height:200px; background:rgba(255,255,255,0.06); border-radius:50%; bottom:-80px; left:-60px; }
        .brand-logo { font-size:32px; font-weight:700; margin-bottom:25px; display:flex; align-items:center; gap:10px; position:relative; z-index:1; }
        .brand-panel h1 { font-size:34px; line-height:1.3; margin-bottom:20px; position:relative; z-index:1; }
        .brand-panel p { font-size:15px; line-height:1.7; opacity:0.92; margin-bottom:30px; position:relative; z-index:1; }
        .brand-features { list-style:none; position:relative; z-index:1; }
        .brand-features li { display:flex; align-items:center; gap:12px; margin-bottom:15px; font-size:14px; font-weight:500; }
        .brand-features li i { background:rgba(255,255,255,0.2); width:32px; height:32px; display:flex; align-items:center; justify-content:center; border-radius:8px; font-size:14px; }
        .form-panel { flex:1.1; padding:45px 40px; display:flex; flex-direction:column; justify-content:center; }
        .form-header { margin-bottom:25px; }
        .form-header h2 { font-size:26px; color:#333; font-weight:700; margin-bottom:6px; }
        .form-header p { font-size:14px; color:#888; }
        .form-group { margin-bottom:16px; position:relative; }
        .form-group label { display:block; font-size:13px; font-weight:600; color:#555; margin-bottom:7px; }
        .input-wrapper { position:relative; }
        .input-wrapper i { position:absolute; left:15px; top:50%; transform:translateY(-50%); color:#FF9800; font-size:15px; }
        .input-wrapper input { width:100%; padding:13px 15px 13px 45px; border:2px solid #eee; border-radius:10px; font-size:14px; transition:all 0.3s; background:#fafafa; }
        .input-wrapper input:focus { outline:none; border-color:#FF9800; background:#fff; box-shadow:0 0 0 4px rgba(255,152,0,0.12); }
        .btn-submit { width:100%; padding:14px; background:linear-gradient(135deg,#FF9800 0%,#F57C00 100%); color:#fff; border:none; border-radius:10px; font-size:15px; font-weight:600; cursor:pointer; margin-top:8px; transition:all 0.3s; display:flex; align-items:center; justify-content:center; gap:8px; }
        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 10px 20px rgba(255,152,0,0.35); }
        .alert { background:#FFEBEE; color:#C62828; padding:12px 15px; border-radius:10px; margin-bottom:18px; font-size:13px; display:flex; align-items:center; gap:8px; border-left:4px solid #C62828; }
        .divider { display:flex; align-items:center; gap:10px; margin:18px 0; color:#bbb; font-size:12px; }
        .divider::before,.divider::after { content:''; flex:1; height:1px; background:#eee; }
        .link-login { text-align:center; font-size:14px; color:#666; margin-bottom:15px; }
        .link-login a { color:#FF9800; font-weight:600; text-decoration:none; }
        .demo-box { background:#F3E5F5; border:2px dashed #9C27B0; border-radius:12px; padding:16px 18px; margin-top:15px; }
        .demo-box h4 { font-size:13px; color:#6A1B9A; margin-bottom:10px; display:flex; align-items:center; gap:8px; text-transform:uppercase; letter-spacing:0.5px; }
        .demo-box p { font-size:12px; color:#7B1FA2; margin-bottom:12px; line-height:1.5; }
        .demo-buttons { display:flex; gap:10px; flex-wrap:wrap; }
        .demo-btn { flex:1; min-width:140px; padding:10px 14px; border-radius:8px; border:none; font-size:12px; font-weight:600; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:6px; transition:all 0.25s; font-family:'Poppins',sans-serif; }
        .demo-btn.admin { background:#9C27B0; color:#fff; }
        .demo-btn.admin:hover { background:#7B1FA2; transform:translateY(-2px); }
        .demo-btn.pembeli { background:#FF9800; color:#fff; }
        .demo-btn.pembeli:hover { background:#F57C00; transform:translateY(-2px); }
        @media (max-width:768px) { .brand-panel { display:none; } .login-container { max-width:450px; min-height:auto; } .form-panel { padding:35px 25px; } }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="brand-panel">
            <div class="brand-logo">🛒 EduMart</div>
            <h1>Selamat<br>Datang Kembali!</h1>
            <p>Masuk untuk melanjutkan belanja hemat dan seru di EduMart.</p>
            <ul class="brand-features">
                <li><i class="fa-solid fa-bolt"></i> Checkout super cepat</li>
                <li><i class="fa-solid fa-clock-rotate-left"></i> Riwayat belanja tersimpan</li>
                <li><i class="fa-solid fa-percent"></i> Akses promo eksklusif</li>
            </ul>
        </div>
        <div class="form-panel">
            <div class="form-header">
                <h2>Masuk ke Akun</h2>
                <p>Silakan login untuk melanjutkan.</p>
            </div>

            <?php if($pesan): ?>
                <div class="alert"><i class="fa-solid fa-circle-exclamation"></i> <?= $pesan; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Email</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" id="inputEmail" required placeholder="contoh@email.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" id="inputPassword" required placeholder="Masukkan password">
                    </div>
                </div>
                <button type="submit" class="btn-submit"><i class="fa-solid fa-right-to-bracket"></i> Masuk</button>
            </form>

            <div class="divider">ATAU</div>
            <div class="link-login">Belum punya akun? <a href="register.php">Daftar di sini</a></div>

            <div class="demo-box">
                <h4><i class="fa-solid fa-flask"></i> Login Demo (Untuk Penguji)</h4>
                <p>Klik tombol di bawah untuk mengisi otomatis kredensial demo.</p>
                <div class="demo-buttons">
                    <button type="button" class="demo-btn admin" onclick="isiDemo('admin@edumart.com','admin123')">
                        <i class="fa-solid fa-user-shield"></i> Admin
                    </button>
                    <button type="button" class="demo-btn pembeli" onclick="isiDemo('pembeli@edumart.com','pembeli123')">
                        <i class="fa-solid fa-user"></i> Pembeli
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        function isiDemo(email, password) {
            document.getElementById('inputEmail').value = email;
            document.getElementById('inputPassword').value = password;
            document.getElementById('inputEmail').style.borderColor = '#9C27B0';
            document.getElementById('inputPassword').style.borderColor = '#9C27B0';
            setTimeout(() => {
                document.getElementById('inputEmail').style.borderColor = '#eee';
                document.getElementById('inputPassword').style.borderColor = '#eee';
            }, 1500);
        }
    </script>
</body>
</html>