<?php
// File: admin/kelola_produk.php
session_start();
require_once '../koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit; }

// Proses Hapus
if (isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM produk WHERE id = ?")->execute([$_GET['hapus']]);
    header("Location: kelola_produk.php"); exit;
}

// Proses Tambah
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $desk = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $gambar = $_POST['gambar'];
    $jenis = $_POST['jenis'];

    $pdo->prepare("INSERT INTO produk (nama_produk, deskripsi, harga_normal, stok, gambar, jenis_penjualan) VALUES (?,?,?,?,?,?)")
        ->execute([$nama, $desk, $harga, $stok, $gambar, $jenis]);
    header("Location: kelola_produk.php"); exit;
}

$produk = $pdo->query("SELECT * FROM produk ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kelola Produk</title><link rel="stylesheet" href="../css/style.css">
<style>
    .container { max-width: 900px; margin: 30px auto; }
    table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 20px; }
    th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
    th { background: #FFC107; }
    input, select { padding: 8px; border: 1px solid #ddd; border-radius: 6px; width: 100%; margin-bottom: 10px; }
    .btn-submit { background: #FF9800; color: #fff; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
</style></head>
<body>
    <div class="navbar"><h1>🛒 EduMart Admin</h1><a href="dashboard.php" style="color:#333; text-decoration:none; font-weight:bold;">← Dashboard</a></div>
    <div class="container">
        <h2>Tambah Produk Baru</h2>
        <form method="POST" style="background:#fff; padding:20px; border-radius:12px;">
            <input type="text" name="nama" placeholder="Nama Produk" required>
            <input type="text" name="deskripsi" placeholder="Deskripsi" required>
            <input type="number" name="harga" placeholder="Harga Normal" required>
            <input type="number" name="stok" placeholder="Stok" required>
            <input type="text" name="gambar" placeholder="Nama File Gambar (misal: kaos.jpg)" required>
            <select name="jenis">
                <option value="direct">Direct Marketing (Harga Normal)</option>
                <option value="group">Group Purchasing (Patungan)</option>
                <option value="nyop">NYOP (Tawar Harga)</option>
            </select>
            <button type="submit" class="btn-submit">Tambah Produk</button>
        </form>

        <h2 style="margin-top:30px;">Daftar Produk</h2>
        <table>
            <tr><th>Nama</th><th>Harga</th><th>Stok</th><th>Jenis</th><th>Aksi</th></tr>
            <?php foreach($produk as $p): ?>
            <tr>
                <td><?= $p['nama_produk']; ?></td>
                <td>Rp <?= number_format($p['harga_normal'], 0, ',', '.'); ?></td>
                <td><?= $p['stok']; ?></td>
                <td><?= $p['jenis_penjualan']; ?></td>
                <td><a href="?hapus=<?= $p['id']; ?>" onclick="return confirm('Hapus produk ini?')" style="color:red;">Hapus</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>