<?php
// File: user/proses_beli.php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user_id'])) { die("Harus login."); }

$user_id  = $_SESSION['user_id'];
$produk_id = $_POST['produk_id'];
$qty       = $_POST['qty'];
$harga     = $_POST['harga'];
$tipe      = $_POST['tipe'];
$total     = $harga * $qty;

// 1. Insert ke tabel pesanan
$stmt = $pdo->prepare("INSERT INTO pesanan (user_id, produk_id, qty, total_harga, tipe_pesanan, status) VALUES (?, ?, ?, ?, ?, 'sukses')");
$stmt->execute([$user_id, $produk_id, $qty, $total, $tipe]);

// 2. Kurangi stok produk
$stmt_stok = $pdo->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");
$stmt_stok->execute([$qty, $produk_id]);

// 3. Jika Group Buying, tambah peserta
if ($tipe == 'group' && isset($_POST['grup_id'])) {
    $grup_id = $_POST['grup_id'];
    $stmt_g = $pdo->prepare("UPDATE grup_patungan SET peserta_saat_ini = peserta_saat_ini + 1 WHERE id = ?");
    $stmt_g->execute([$grup_id]);

    // Cek apakah target terpenuhi
    $stmt_cek = $pdo->prepare("SELECT * FROM grup_patungan WHERE id = ?");
    $stmt_cek->execute([$grup_id]);
    $grup = $stmt_cek->fetch();
    
    if ($grup['peserta_saat_ini'] >= $grup['min_peserta']) {
        $pdo->prepare("UPDATE grup_patungan SET status = 'tutup' WHERE id = ?")->execute([$grup_id]);
    }
}

// Redirect ke riwayat
header("Location: riwayat.php?sukses=1");
exit;
?>