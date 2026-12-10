<?php
// File: admin/kelola_nyop.php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit; }

// Proses Approve / Tolak
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $aksi = $_GET['aksi'] == 'terima' ? 'diterima' : 'ditolak';
    
    $pdo->prepare("UPDATE tawaran_nyop SET status = ? WHERE id = ?")->execute([$aksi, $id]);
    
    // Jika diterima, otomatis buat pesanan
    if ($aksi == 'diterima') {
        $stmt = $pdo->prepare("SELECT * FROM tawaran_nyop WHERE id = ?");
        $stmt->execute([$id]);
        $t = $stmt->fetch();
        
        $pdo->prepare("INSERT INTO pesanan (user_id, produk_id, qty, total_harga, tipe_pesanan, status) VALUES (?,?,1,?, 'nyop', 'sukses')")
            ->execute([$t['user_id'], $t['produk_id'], $t['harga_tawaran']]);
        // Kurangi stok
        $pdo->prepare("UPDATE produk SET stok = stok - 1 WHERE id = ?")->execute([$t['produk_id']]);
    }
    header("Location: kelola_nyop.php"); exit;
}

$tawaran = $pdo->query("SELECT n.*, pr.nama_produk, u.nama as nama_user FROM tawaran_nyop n JOIN produk pr ON n.produk_id = pr.id JOIN users u ON n.user_id = u.id ORDER BY n.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kelola Tawaran NYOP</title><link rel="stylesheet" href="../css/style.css">
<style>
    .container { max-width: 900px; margin: 30px auto; }
    table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 20px; }
    th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
    th { background: #FFC107; }
    .btn-terima { background: green; color: #fff; padding: 5px 10px; border-radius: 5px; text-decoration: none; }
    .btn-tolak { background: red; color: #fff; padding: 5px 10px; border-radius: 5px; text-decoration: none; }
</style></head>
<body>
    <div class="navbar"><h1>🛒 EduMart Admin</h1><a href="dashboard.php" style="color:#333; text-decoration:none; font-weight:bold;">← Dashboard</a></div>
    <div class="container">
        <h2>Daftar Tawaran Harga (NYOP)</h2>
        <table>
            <tr><th>Pembeli</th><th>Produk</th><th>Harga Tawaran</th><th>Status</th><th>Aksi</th></tr>
            <?php foreach($tawaran as $t): ?>
            <tr>
                <td><?= $t['nama_user']; ?></td>
                <td><?= $t['nama_produk']; ?></td>
                <td>Rp <?= number_format($t['harga_tawaran'], 0, ',', '.'); ?></td>
                <td><?= $t['status']; ?></td>
                <td>
                    <?php if($t['status'] == 'pending'): ?>
                        <a href="?aksi=terima&id=<?= $t['id']; ?>" class="btn-terima" onclick="return confirm('Terima tawaran ini?')">Terima</a>
                        <a href="?aksi=tolak&id=<?= $t['id']; ?>" class="btn-tolak" onclick="return confirm('Tolak tawaran ini?')">Tolak</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>