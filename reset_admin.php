<?php
// File: reset_admin.php
require 'koneksi.php';

$pdo->exec("DELETE FROM users");
$pdo->exec("ALTER TABLE users AUTO_INCREMENT = 1");

$hash_admin   = password_hash('admin123', PASSWORD_DEFAULT);
$hash_pembeli = password_hash('pembeli123', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->execute(['Administrator', 'admin@edumart.com', $hash_admin, 'admin']);
$stmt->execute(['Budi Pembeli', 'pembeli@edumart.com', $hash_pembeli, 'pembeli']);

echo "<h2>✅ BERHASIL! Akun dibuat ulang.</h2>";
echo "<p>Admin: admin@edumart.com / admin123</p>";
echo "<p>Pembeli: pembeli@edumart.com / pembeli123</p>";
echo "<p><a href='login.php'>→ Login Sekarang</a></p>";
echo "<p style='color:red;'><b>Hapus file ini setelah selesai!</b></p>";
?>