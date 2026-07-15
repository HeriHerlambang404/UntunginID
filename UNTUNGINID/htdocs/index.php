<?php 
session_start();
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Untungin - Solusi Aplikasi Keuangan Bisnis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">● Untungin</a>
    <div class="nav-center">
        <a href="#produk">Produk</a>
        <a href="#fitur">Fitur</a>
        <a href="#tentang">Tentang</a>
    </div>
    <div class="nav-right">
        <?php if(isset($_SESSION['user_id'])): ?>
            <span style="font-weight: 500; color: #555;">Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></span>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="admin.php" class="btn btn-outline">Dashboard Admin</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-primary" style="background: #dc3545;">Keluar</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-outline">Masuk</a>
            <a href="register.php" class="btn btn-primary">Daftar gratis</a>
        <?php endif; ?>
    </div>
</nav>

<section id="produk" class="section-container">
    <h2>Katalog Aplikasi</h2>
    <p style="color: #666;">Pilih sistem aplikasi keuangan terbaik yang siap melesatkan bisnis Anda.</p>
    
    <div class="grid-container">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM produk");
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <div class="card">
            <div class="card-icon"><?= $row['ikon'] ?></div>
            <h3 style="font-size: 1.25rem;"><?= htmlspecialchars($row['nama']) ?></h3>
            <p>⭐⭐⭐⭐⭐</p>
            <p style="color: #666; font-size: 0.9rem; min-height: 60px; line-height: 1.5;"><?= htmlspecialchars($row['deskripsi']) ?></p>
            <div class="card-footer">
                <span style="font-size: 1.15rem; font-weight: bold;">Rp <?= number_format($row['harga'], 0, ',', '.') ?><small style="font-weight: normal; color: #888; font-size: 0.8rem;">/bln</small></span>
                <a href="checkout.php?id=<?= $row['id'] ?>" class="btn btn-primary">Beli</a>
            </div>
        </div>
        <?php } ?>
    </div>
</section>

<section id="fitur" class="section-container" style="background: #fff; border-top: 1px solid #eee;">
    <h2>Fitur Unggulan</h2>
    <p style="color: #666;">Keuntungan utama menggunakan ekosistem aplikasi keuangan di Untungin.</p>
    <div class="grid-container">
        <div class="card">
            <div class="card-icon">🚀</div>
            <h4 style="margin-bottom: 10px;">Instan & Siap Pakai</h4>
            <p style="color: #666; font-size: 0.9rem; line-height: 1.5;">Proses checkout kilat, aplikasi langsung siap diunduh dan digunakan tanpa instalasi server berbelit.</p>
        </div>
        <div class="card">
            <div class="card-icon">🔒</div>
            <h4 style="margin-bottom: 10px;">Enkripsi Data Aman</h4>
            <p style="color: #666; font-size: 0.9rem; line-height: 1.5;">Seluruh data transaksi dan pembukuan dilindungi dengan standar keamanan end-to-end cloud server.</p>
        </div>
        <div class="card">
            <div class="card-icon">💳</div>
            <h4 style="margin-bottom: 10px;">Simulasi Pembayaran QRIS</h4>
            <p style="color: #666; font-size: 0.9rem; line-height: 1.5;">Metode gerbang otomatis terintegrasi. Cukup scan kode QR, sistem otomatis memverifikasi instan.</p>
        </div>
    </div>
</section>

<section id="tentang" class="section-container" style="background: #fdfdfd; border-top: 1px solid #eee; text-align: center; padding-bottom: 80px;">
    <h2 style="font-size: 2.5rem; margin-bottom: 20px;">Mengenal <span style="color: #111;">Untungin</span></h2>
    <p style="color: #666; max-width: 800px; margin: 0 auto; line-height: 1.8; font-size: 1.1rem;">
        <strong>Untungin</strong> hadir sebagai mitra teknologi terbaik untuk bisnis Anda. Kami adalah perusahaan penyedia perangkat lunak manajemen keuangan terpadu yang didesain khusus agar ringan, cepat, dan mudah dipahami oleh siapa saja.
    </p>
    <p style="color: #666; max-width: 800px; margin: 20px auto 0; line-height: 1.8; font-size: 1.1rem;">
        Visi kami adalah mendigitalisasi UMKM dan perusahaan berkembang di seluruh Indonesia melalui otomatisasi pencatatan kasir, sistem penggajian (payroll), dan pembukuan komprehensif. Bersama Untungin, kelola keuangan nggak perlu pusing lagi!
    </p>
</section>

</body>
</html>