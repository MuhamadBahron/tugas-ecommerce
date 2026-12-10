<?php
// File: index.php
session_start();
require 'koneksi.php';

// Query dengan error handling
$produk_list = [];
try {
    $stmt = $pdo->query("SELECT * FROM produk ORDER BY id DESC");
    $produk_list = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error query produk: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduMart - Belanja Hemat & Seru!</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body { background:#F7F8FC; color:#333; }
        .navbar { background:#fff; padding:16px 60px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 20px rgba(0,0,0,0.06); position: sticky; top:0; z-index:100; }
        .navbar .logo { font-size:24px; font-weight:800; color:#FF9800; }
        .navbar .logo span { color:#333; }
        .navbar .search-box { flex: 1; max-width: 450px; margin: 0 40px; position: relative; }
        .navbar .search-box input { width: 100%; padding: 11px 20px 11px 45px; border: 2px solid #f0f0f0; border-radius: 50px; font-size: 14px; background: #F7F8FC; transition: all 0.3s; }
        .navbar .search-box input:focus { outline: none; border-color: #FF9800; background: #fff; }
        .navbar .search-box i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #FF9800; }
        .navbar .nav-links { display: flex; align-items: center; gap: 18px; }
        .navbar .nav-links a { text-decoration: none; color: #555; font-weight: 500; font-size: 14px; display: flex; align-items: center; gap: 6px; transition: color 0.2s; }
        .navbar .nav-links a:hover { color: #FF9800; }
        .navbar .nav-links .btn-admin { background: #FF9800; color: #fff !important; padding: 9px 18px; border-radius: 50px; font-weight: 600; }
        .navbar .nav-links .btn-admin:hover { background: #F57C00; }
        .user-greeting { font-size: 14px; color: #555; font-weight: 500; }
        .user-greeting b { color: #FF9800; }
        .hero { margin: 30px 60px; background: linear-gradient(135deg, #FF9800 0%, #F57C00 60%, #E65100 100%); border-radius: 24px; padding: 50px 60px; color: #fff; display: flex; justify-content: space-between; align-items: center; position: relative; overflow: hidden; box-shadow: 0 20px 50px rgba(255, 152, 0, 0.35); }
        .hero::before { content: ''; position: absolute; width: 350px; height: 350px; background: rgba(255,255,255,0.1); border-radius: 50%; top: -120px; right: -80px; }
        .hero::after { content: ''; position: absolute; width: 200px; height: 200px; background: rgba(255,255,255,0.08); border-radius: 50%; bottom: -80px; left: 30%; }
        .hero-text { position: relative; z-index: 2; max-width: 600px; }
        .hero-text h1 { font-size: 38px; font-weight: 800; line-height: 1.2; margin-bottom: 14px; }
        .hero-text p { font-size: 15px; opacity: 0.95; margin-bottom: 22px; line-height: 1.6; }
        .hero-badges { display: flex; gap: 12px; flex-wrap: wrap; }
        .hero-badges span { background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 50px; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 6px; backdrop-filter: blur(10px); }
        .hero-illustration { position: relative; z-index: 2; font-size: 120px; opacity: 0.9; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin: 40px 60px 20px; }
        .section-header h2 { font-size: 24px; font-weight: 700; color: #333; display: flex; align-items: center; gap: 10px; }
        .section-header h2::before { content: ''; width: 5px; height: 26px; background: #FF9800; border-radius: 5px; }
        .section-header p { font-size: 14px; color: #888; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 25px; margin: 0 60px 60px; }
        .card { background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06); transition: all 0.3s ease; position: relative; display: flex; flex-direction: column; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 18px 40px rgba(255, 152, 0, 0.18); }
        .card-img { width: 100%; height: 200px; object-fit: cover; background: #f5f5f5; }
        .badge { position: absolute; top: 14px; left: 14px; padding: 6px 14px; border-radius: 50px; font-size: 11px; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .badge.direct { background: #4CAF50; }
        .badge.group { background: #FF9800; }
        .badge.nyop { background: #9C27B0; }
        .card-body { padding: 18px; flex: 1; display: flex; flex-direction: column; }
        .card-body h3 { font-size: 16px; font-weight: 600; margin-bottom: 6px; color: #222; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
        .card-body .desc { font-size: 12px; color: #999; margin-bottom: 12px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5; }
        .price-block { margin-bottom: 14px; }
        .harga-normal { color: #aaa; text-decoration: line-through; font-size: 13px; }
        .harga-utama { color: #E53935; font-size: 20px; font-weight: 800; }
        .price-label { font-size: 11px; color: #999; margin-bottom: 2px; }
        .progress-wrap { margin-bottom: 10px; }
        .progress-container { width: 100%; background: #f0f0f0; border-radius: 50px; height: 8px; overflow: hidden; }
        .progress-bar { height: 8px; background: linear-gradient(90deg, #FF9800, #F57C00); border-radius: 50px; transition: width 0.4s; }
        .progress-info { display: flex; justify-content: space-between; font-size: 11px; color: #888; margin-top: 5px; }
        .btn { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 12px; border-radius: 10px; font-weight: 600; font-size: 14px; text-decoration: none; transition: all 0.25s; margin-top: auto; border: none; cursor: pointer; }
        .btn-beli { background: #4CAF50; color: #fff; }
        .btn-beli:hover { background: #388E3C; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(76,175,80,0.35); }
        .btn-patungan { background: #FF9800; color: #fff; }
        .btn-patungan:hover { background: #F57C00; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(255,152,0,0.35); }
        .btn-nyop { background: #9C27B0; color: #fff; }
        .btn-nyop:hover { background: #7B1FA2; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(156,39,176,0.35); }
        .btn-disabled { background: #ddd; color: #999; cursor: not-allowed; }
        .footer { background: #1E293B; color: #94A3B8; text-align: center; padding: 30px; font-size: 13px; }
        .footer b { color: #FF9800; }
        .empty-state { grid-column: 1/-1; text-align:center; padding:60px 20px; color:#999; background:#fff; border-radius:18px; }
        .empty-state i { font-size:50px; margin-bottom:15px; color:#ddd; }
        .debug-box { background:#FFF3E0; border:2px dashed #FF9800; padding:15px; margin:20px 60px; border-radius:10px; font-size:13px; color:#E65100; }
        @media (max-width: 900px) {
            .navbar { padding: 14px 20px; flex-wrap: wrap; gap: 10px; }
            .navbar .search-box { order: 3; margin: 10px 0 0; max-width: 100%; width: 100%; }
            .hero { margin: 20px; padding: 35px 25px; flex-direction: column; text-align: center; }
            .hero-text h1 { font-size: 26px; }
            .hero-illustration { display: none; }
            .hero-badges { justify-content: center; }
            .section-header { margin: 30px 20px 16px; flex-direction: column; align-items: flex-start; gap: 6px; }
            .product-grid { margin: 0 20px 40px; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 14px; }
            .card-img { height: 140px; }
            .card-body { padding: 12px; }
            .card-body h3 { font-size: 14px; }
            .harga-utama { font-size: 16px; }
            .btn { padding: 10px; font-size: 12px; }
            .debug-box { margin: 20px; }
        }
    </style>
</head>
<body>

    <!-- DEBUG: Tampilkan jumlah produk -->
    <?php if (count($produk_list) == 0): ?>
    <div class="debug-box">
        <b>⚠️ DEBUG:</b> Tidak ada produk di database. 
        Total baris = <b><?= count($produk_list); ?></b>. 
        Silakan jalankan INSERT produk di phpMyAdmin, atau cek apakah tabel `produk` benar-benar ada.
    </div>
    <?php endif; ?>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">🛒 <span>Edu</span>Mart</div>
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Cari produk impianmu...">
        </div>
        <div class="nav-links">
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="user-greeting">Halo, <b><?= $_SESSION['nama']; ?></b> 👋</span>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin/dashboard.php" class="btn-admin"><i class="fa-solid fa-gauge"></i> Dashboard</a>
                <?php else: ?>
                    <a href="user/riwayat.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
                <?php endif; ?>
                <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            <?php else: ?>
                <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
                <a href="register.php" class="btn-admin"><i class="fa-solid fa-user-plus"></i> Daftar</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- HERO -->
    <div class="hero">
        <div class="hero-text">
            <h1>Belanja Hemat,<br>Bisa Patungan & Nego!</h1>
            <p>Pengalaman belanja baru dengan 3 cara: harga normal, patungan bareng teman, atau tawar harga sesukamu. Semua ada di EduMart!</p>
            <div class="hero-badges">
                <span><i class="fa-solid fa-tags"></i> Harga Normal</span>
                <span><i class="fa-solid fa-users"></i> Group Buying</span>
                <span><i class="fa-solid fa-hand-holding-dollar"></i> Name Your Price</span>
            </div>
        </div>
        <div class="hero-illustration">🛍️</div>
    </div>

    <!-- SECTION TITLE -->
    <div class="section-header">
        <h2>Katalog Produk</h2>
        <p><?= count($produk_list); ?> produk tersedia</p>
    </div>

    <!-- PRODUCT GRID -->
    <div class="product-grid">
        <?php if (count($produk_list) > 0): ?>
            <?php foreach($produk_list as $p): ?>
                <div class="card">
                    <?php if($p['jenis_penjualan'] == 'direct'): ?>
                        <span class="badge direct">Harga Normal</span>
                    <?php elseif($p['jenis_penjualan'] == 'group'): ?>
                        <span class="badge group">🔥 Patungan</span>
                    <?php else: ?>
                        <span class="badge nyop">💸 Bisa Nego</span>
                    <?php endif; ?>

                    <img src="<?= htmlspecialchars($p['gambar']); ?>" 
                         alt="<?= htmlspecialchars($p['nama_produk']); ?>" 
                         class="card-img"
                         onerror="this.src='https://via.placeholder.com/500x300/FFE0B2/FF9800?text=No+Image';">

                    <div class="card-body">
                        <h3><?= htmlspecialchars($p['nama_produk']); ?></h3>
                        <p class="desc"><?= htmlspecialchars($p['deskripsi']); ?></p>

                        <?php if($p['jenis_penjualan'] == 'group'): ?>
                            <?php
                                $stmt_g = $pdo->prepare("SELECT * FROM grup_patungan WHERE produk_id = ? AND status = 'buka' LIMIT 1");
                                $stmt_g->execute([$p['id']]);
                                $grup = $stmt_g->fetch();
                            ?>
                            <?php if($grup): ?>
                                <div class="price-block">
                                    <div class="price-label">Harga Normal</div>
                                    <div class="harga-normal">Rp <?= number_format($p['harga_normal'], 0, ',', '.'); ?></div>
                                    <div class="price-label" style="margin-top:6px;">Harga Patungan</div>
                                    <div class="harga-utama">Rp <?= number_format($grup['harga_grup'], 0, ',', '.'); ?></div>
                                </div>
                                <?php
                                    $persen = ($grup['peserta_saat_ini'] / $grup['min_peserta']) * 100;
                                    if ($persen > 100) $persen = 100;
                                ?>
                                <div class="progress-wrap">
                                    <div class="progress-container">
                                        <div class="progress-bar" style="width: <?= $persen; ?>%;"></div>
                                    </div>
                                    <div class="progress-info">
                                        <span><i class="fa-solid fa-users"></i> <?= $grup['peserta_saat_ini']; ?>/<?= $grup['min_peserta']; ?> orang</span>
                                        <span><?= round($persen); ?>%</span>
                                    </div>
                                </div>
                                <a href="user/detail_produk.php?id=<?= $p['id']; ?>&tipe=group" class="btn btn-patungan">
                                    <i class="fa-solid fa-users"></i> Ikut Patungan
                                </a>
                            <?php else: ?>
                                <div class="price-block">
                                    <div class="harga-utama">Rp <?= number_format($p['harga_normal'], 0, ',', '.'); ?></div>
                                </div>
                                <a href="#" class="btn btn-disabled"><i class="fa-solid fa-lock"></i> Grup Ditutup</a>
                            <?php endif; ?>

                        <?php elseif($p['jenis_penjualan'] == 'nyop'): ?>
                            <div class="price-block">
                                <div class="price-label">Harga Normal</div>
                                <div class="harga-normal">Rp <?= number_format($p['harga_normal'], 0, ',', '.'); ?></div>
                                <div class="price-label" style="margin-top:6px; color:#9C27B0;">Tawar Sendiri!</div>
                                <div class="harga-utama" style="color:#9C27B0;">Nego Bebas 🤝</div>
                            </div>
                            <a href="user/detail_produk.php?id=<?= $p['id']; ?>&tipe=nyop" class="btn btn-nyop">
                                <i class="fa-solid fa-hand-holding-dollar"></i> Ajukan Tawaran
                            </a>

                        <?php else: ?>
                            <div class="price-block">
                                <div class="price-label">Harga</div>
                                <div class="harga-utama">Rp <?= number_format($p['harga_normal'], 0, ',', '.'); ?></div>
                            </div>
                            <a href="user/detail_produk.php?id=<?= $p['id']; ?>&tipe=direct" class="btn btn-beli">
                                <i class="fa-solid fa-cart-shopping"></i> Beli Sekarang
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa-solid fa-box-open"></i>
                <h3>Belum Ada Produk</h3>
                <p>Database produk masih kosong. Silakan tambahkan produk lewat phpMyAdmin atau dashboard admin.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        © <?= date('Y'); ?> <b>EduMart</b> — Tugas Akhir eCommerce B2C. Dibuat dengan ❤️ untuk pembelajaran.
    </div>

</body>
</html>