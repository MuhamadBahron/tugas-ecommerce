<?php
// File: user/detail_produk.php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$id   = $_GET['id'] ?? 0;
$tipe = $_GET['tipe'] ?? 'direct';

$stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch();

if (!$produk) { die("Produk tidak ditemukan."); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produk['nama_produk']); ?> - EduMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body { background:#F7F8FC; color:#333; }

        /* Navbar */
        .navbar {
            background:#fff; padding:16px 60px;
            display:flex; justify-content:space-between; align-items:center;
            box-shadow:0 2px 20px rgba(0,0,0,0.06);
            position: sticky; top:0; z-index:100;
        }
        .navbar .logo { font-size:24px; font-weight:800; color:#FF9800; }
        .navbar .logo span { color:#333; }
        .navbar a.back {
            color:#555; text-decoration:none; font-weight:500; font-size:14px;
            display:flex; align-items:center; gap:6px; transition: color 0.2s;
        }
        .navbar a.back:hover { color:#FF9800; }

        /* Detail Layout */
        .detail-container {
            max-width: 1050px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        /* Gambar Besar */
        .gambar-box {
            background:#fff;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 8px 30px rgba(0,0,0,0.08);
            position: relative;
        }
        .gambar-box img {
            width:100%;
            height:450px;
            object-fit:cover;
            display:block;
        }
        .badge-detail {
            position: absolute;
            top: 18px;
            left: 18px;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .badge-detail.direct { background:#4CAF50; }
        .badge-detail.group { background:#FF9800; }
        .badge-detail.nyop { background:#9C27B0; }

        /* Info Panel */
        .info-box {
            background:#fff;
            border-radius:20px;
            padding:35px;
            box-shadow:0 8px 30px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
        }
        .info-box h1 {
            font-size:26px;
            font-weight: 700;
            margin-bottom:10px;
            color:#222;
        }
        .info-box .deskripsi {
            font-size:14px;
            color:#777;
            line-height:1.7;
            margin-bottom:20px;
        }
        .harga-block {
            background:#FFF8E1;
            border-left: 5px solid #FF9800;
            padding: 18px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        .harga-block .label {
            font-size: 12px;
            color:#888;
            text-transform: uppercase;
            letter-spacing:0.5px;
            font-weight: 600;
        }
        .harga-block .nominal {
            font-size: 30px;
            font-weight: 800;
            color:#E53935;
            margin-top: 4px;
        }
        .harga-block .nominal-coret {
            font-size: 14px;
            color:#aaa;
            text-decoration: line-through;
        }

        /* Form */
        .form-action {
            margin-top: auto;
        }
        .form-group { margin-bottom: 18px; }
        .form-group label {
            display:block;
            font-size:13px;
            font-weight:600;
            color:#555;
            margin-bottom:8px;
        }
        .form-group input {
            width:100%;
            padding: 13px 15px;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            background:#fafafa;
        }
        .form-group input:focus {
            outline:none;
            border-color:#FF9800;
            background:#fff;
            box-shadow: 0 0 0 4px rgba(255,152,0,0.12);
        }

        .btn-submit {
            width:100%;
            padding: 15px;
            border-radius: 12px;
            border:none;
            font-size:15px;
            font-weight:700;
            cursor:pointer;
            transition: all 0.3s;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:10px;
        }
        .btn-submit:hover { transform: translateY(-2px); }
        .btn-direct { background:#4CAF50; }
        .btn-direct:hover { background:#388E3C; box-shadow: 0 10px 25px rgba(76,175,80,0.35); }
        .btn-group { background:#FF9800; }
        .btn-group:hover { background:#F57C00; box-shadow: 0 10px 25px rgba(255,152,0,0.35); }
        .btn-nyop { background:#9C27B0; }
        .btn-nyop:hover { background:#7B1FA2; box-shadow: 0 10px 25px rgba(156,39,176,0.35); }

        .info-grup {
            background:#FFF3E0;
            border-radius:10px;
            padding:15px;
            margin-bottom:18px;
            font-size:13px;
            color:#E65100;
        }
        .info-grup strong { color:#E65100; }

        .alert-info {
            background:#F3E5F5;
            border-left: 4px solid #9C27B0;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 13px;
            color: #6A1B9A;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        @media (max-width: 800px) {
            .navbar { padding: 14px 20px; }
            .detail-container { grid-template-columns: 1fr; gap: 20px; margin: 20px auto; }
            .gambar-box img { height: 300px; }
            .info-box { padding: 25px; }
            .info-box h1 { font-size: 20px; }
            .harga-block .nominal { font-size: 24px; }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="logo">🛒 <span>Edu</span>Mart</div>
        <a href="../index.php" class="back"><i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog</a>
    </div>

    <div class="detail-container">
        
        <!-- GAMBAR PRODUK -->
        <div class="gambar-box">
            <?php if($produk['jenis_penjualan'] == 'direct'): ?>
                <span class="badge-detail direct">Harga Normal</span>
            <?php elseif($produk['jenis_penjualan'] == 'group'): ?>
                <span class="badge-detail group">🔥 Patungan</span>
            <?php else: ?>
                <span class="badge-detail nyop">💸 Bisa Nego</span>
            <?php endif; ?>

            <img src="<?= htmlspecialchars($produk['gambar']); ?>" 
                 alt="<?= htmlspecialchars($produk['nama_produk']); ?>"
                 onerror="this.src='https://via.placeholder.com/600x450/FFE0B2/FF9800?text=No+Image';">
        </div>

        <!-- INFO & FORM -->
        <div class="info-box">
            <h1><?= htmlspecialchars($produk['nama_produk']); ?></h1>
            <p class="deskripsi"><?= htmlspecialchars($produk['deskripsi']); ?></p>

            <div class="harga-block">
                <?php if($tipe == 'group'): ?>
                    <?php
                        $stmt_g = $pdo->prepare("SELECT * FROM grup_patungan WHERE produk_id = ? AND status = 'buka' LIMIT 1");
                        $stmt_g->execute([$produk['id']]);
                        $grup = $stmt_g->fetch();
                    ?>
                    <?php if($grup): ?>
                        <div class="label">Harga Normal</div>
                        <div class="nominal-coret">Rp <?= number_format($produk['harga_normal'], 0, ',', '.'); ?></div>
                        <div class="label" style="margin-top:10px;">Harga Patungan</div>
                        <div class="nominal">Rp <?= number_format($grup['harga_grup'], 0, ',', '.'); ?></div>
                    <?php else: ?>
                        <div class="label">Harga</div>
                        <div class="nominal">Rp <?= number_format($produk['harga_normal'], 0, ',', '.'); ?></div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="label">Harga</div>
                    <div class="nominal">Rp <?= number_format($produk['harga_normal'], 0, ',', '.'); ?></div>
                <?php endif; ?>
            </div>

            <?php if($tipe == 'direct'): ?>
                <form action="proses_beli.php" method="POST" class="form-action">
                    <input type="hidden" name="produk_id" value="<?= $produk['id']; ?>">
                    <input type="hidden" name="tipe" value="direct">
                    <input type="hidden" name="harga" value="<?= $produk['harga_normal']; ?>">
                    <div class="form-group">
                        <label><i class="fa-solid fa-box"></i> Jumlah Beli (Stok: <?= $produk['stok']; ?>)</label>
                        <input type="number" name="qty" value="1" min="1" max="<?= $produk['stok']; ?>" required>
                    </div>
                    <button type="submit" class="btn-submit btn-direct">
                        <i class="fa-solid fa-cart-shopping"></i> Beli Sekarang
                    </button>
                </form>

            <?php elseif($tipe == 'group'): ?>
                <?php if($grup): ?>
                    <div class="info-grup">
                        <i class="fa-solid fa-users"></i> <strong><?= $grup['peserta_saat_ini']; ?>/<?= $grup['min_peserta']; ?> orang</strong> sudah ikut patungan. Ajak temanmu!
                    </div>
                    <form action="proses_beli.php" method="POST" class="form-action">
                        <input type="hidden" name="produk_id" value="<?= $produk['id']; ?>">
                        <input type="hidden" name="grup_id" value="<?= $grup['id']; ?>">
                        <input type="hidden" name="tipe" value="group">
                        <input type="hidden" name="harga" value="<?= $grup['harga_grup']; ?>">
                        <div class="form-group">
                            <label><i class="fa-solid fa-box"></i> Jumlah Beli</label>
                            <input type="number" name="qty" value="1" min="1" max="<?= $produk['stok']; ?>" required>
                        </div>
                        <button type="submit" class="btn-submit btn-group">
                            <i class="fa-solid fa-users"></i> Ikut Patungan
                        </button>
                    </form>
                <?php else: ?>
                    <div class="alert-info">
                        <i class="fa-solid fa-circle-info"></i> Grup patungan untuk produk ini sudah ditutup.
                    </div>
                <?php endif; ?>

            <?php elseif($tipe == 'nyop'): ?>
                <div class="alert-info">
                    <i class="fa-solid fa-lightbulb"></i> Masukkan harga tawaranmu! Harus di bawah <b>Rp <?= number_format($produk['harga_normal'], 0, ',', '.'); ?></b>. Admin akan meninjau tawaranmu.
                </div>
                <form action="ajukan_nyop.php" method="POST" class="form-action">
                    <input type="hidden" name="produk_id" value="<?= $produk['id']; ?>">
                    <input type="hidden" name="harga_normal" value="<?= $produk['harga_normal']; ?>">
                    <div class="form-group">
                        <label><i class="fa-solid fa-hand-holding-dollar"></i> Harga Tawaran (Rp)</label>
                        <input type="number" name="harga_tawaran" 
                               min="1" 
                               max="<?= $produk['harga_normal'] - 1; ?>" 
                               placeholder="Contoh: 250000" required>
                    </div>
                    <button type="submit" class="btn-submit btn-nyop">
                        <i class="fa-solid fa-paper-plane"></i> Ajukan Tawaran
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>