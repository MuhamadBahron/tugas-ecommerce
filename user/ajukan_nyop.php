<?php
// File: user/ajukan_nyop.php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user_id'])) { die("Harus login."); }

$user_id      = $_SESSION['user_id'];
$produk_id    = $_POST['produk_id'];
$harga_normal = $_POST['harga_normal'];
$harga_tawar  = $_POST['harga_tawaran'];

// Validasi: Tawaran tidak boleh >= harga normal
if ($harga_tawar >= $harga_normal) {
    die("Tawaran Anda harus lebih rendah dari harga normal! <a href='detail_produk.php?id=$produk_id&tipe=nyop'>Kembali</a>");
}

// Insert ke tabel tawaran_nyop
$stmt = $pdo->prepare("INSERT INTO tawaran_nyop (produk_id, user_id, harga_tawaran) VALUES (?, ?, ?)");
$stmt->execute([$produk_id, $user_id, $harga_tawar]);

echo "<script>alert('Tawaran berhasil diajukan! Menunggu persetujuan admin.'); window.location='riwayat.php';</script>";
?>