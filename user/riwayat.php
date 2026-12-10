<?php
// File: user/riwayat.php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit; }
$user_id = $_SESSION['user_id'];

// Ambil riwayat pesanan
$stmt_p = $pdo->prepare("SELECT p.*, pr.nama_produk FROM pesanan p JOIN produk pr ON p.produk_id = pr.id WHERE p.user_id = ? ORDER BY p.id DESC");
$stmt_p->execute([$user_id]);
$pesanan = $stmt_p->fetchAll();

// Ambil riwayat tawaran
$stmt_n = $pdo->prepare("SELECT n.*, pr.nama_produk FROM tawaran_nyop n JOIN produk pr ON n.produk_id = pr.id WHERE n.user_id = ? ORDER BY n.id DESC");
$stmt_n->execute([$user_id]);
$tawaran = $stmt_n->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat - EduMart</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; margin-bottom: 30px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #FFC107; color: #333; }
        .container { max-width: 900px; margin: 30px auto; }
        h2 { color: #FF9800; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="navbar"><h1>🛒 EduMart</h1><a href="../index.php" style="color:#333; text-decoration:none; font-weight:bold;">← Kembali Belanja</a></div>
    <div class="container">
        <?php if(isset($_GET['sukses'])): ?><p style="color:green; font-weight:bold;">✅ Transaksi Berhasil!</p><?php endif; ?>

        <h2>Riwayat Pembelian</h2>
        <table>
            <tr><th>Produk</th><th>Qty</th><th>Total</th><th>Tipe</th><th>Status</th></tr>
            <?php foreach($pesanan as $p): ?>
            <tr>
                <td><?= $p['nama_produk']; ?></td>
                <td><?= $p['qty']; ?></td>
                <td>Rp <?= number_format($p['total_harga'], 0, ',', '.'); ?></td>
                <td><?= strtoupper($p['tipe_pesanan']); ?></td>
                <td><span style="color:green; font-weight:bold;"><?= $p['status']; ?></span></td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($pesanan)): ?><tr><td colspan="5" style="text-align:center;">Belum ada pembelian.</td></tr><?php endif; ?>
        </table>

        <h2>Riwayat Tawaran (NYOP)</h2>
        <table>
            <tr><th>Produk</th><th>Harga Tawaran</th><th>Status</th></tr>
            <?php foreach($tawaran as $t): ?>
            <tr>
                <td><?= $t['nama_produk']; ?></td>
                <td>Rp <?= number_format($t['harga_tawaran'], 0, ',', '.'); ?></td>
                <td>
                    <?php if($t['status'] == 'pending'): ?><span style="color:orange; font-weight:bold;">Pending</span>
                    <?php elseif($t['status'] == 'diterima'): ?><span style="color:green; font-weight:bold;">Diterima</span>
                    <?php else: ?><span style="color:red; font-weight:bold;">Ditolak</span><?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($tawaran)): ?><tr><td colspan="3" style="text-align:center;">Belum ada tawaran.</td></tr><?php endif; ?>
        </table>
    </div>
</body>
</html>