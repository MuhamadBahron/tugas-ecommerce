<?php
// File: admin/dashboard.php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php"); exit;
}

// Hitung statistik
$total_produk = $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$total_pesanan = $pdo->query("SELECT COUNT(*) FROM pesanan")->fetchColumn();
$total_nyop_pending = $pdo->query("SELECT COUNT(*) FROM tawaran_nyop WHERE status = 'pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - EduMart</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .container { max-width: 1000px; margin: 30px auto; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #fff; padding: 20px; border-radius: 12px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #FFC107; }
        .stat-card h3 { font-size: 32px; color: #FF9800; }
        .stat-card p { color: #666; }
        .menu-admin a { display: inline-block; background: #FFC107; color: #333; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-right: 10px; }
    </style>
</head>
<body>
    <div class="navbar"><h1>🛒 EduMart Admin</h1><a href="../logout.php" style="color:#333; text-decoration:none; font-weight:bold;">Logout</a></div>
    <div class="container">
        <h2 style="color:#FF9800; margin-bottom:20px;">Dashboard Admin</h2>
        <div class="stats">
            <div class="stat-card"><h3><?= $total_produk; ?></h3><p>Total Produk</p></div>
            <div class="stat-card"><h3><?= $total_pesanan; ?></h3><p>Total Pesanan</p></div>
            <div class="stat-card"><h3><?= $total_nyop_pending; ?></h3><p>Tawaran Menunggu</p></div>
        </div>
        <div class="menu-admin">
            <a href="kelola_produk.php">📦 Kelola Produk</a>
            <a href="kelola_nyop.php">💸 Kelola Tawaran NYOP</a>
        </div>
    </div>
</body>
</html>