<?php 
session_start();
include 'koneksi.php'; 

// Proteksi: Wajib login sebelum melakukan checkout
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu untuk melanjutkan pembelian!'); window.location.href='login.php';</script>";
    exit();
}

$id_produk = $_GET['id'] ?? 1; 
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id = '$id_produk'");
$produk = mysqli_fetch_assoc($query);

if (!$produk) {
    die("Produk tidak ditemukan.");
}

$ppn = $produk['harga'] * 0.11;
$total = $produk['harga'] + $ppn;

$is_success = false;

// Tangkap proses verifikasi pembayaran sukses dari JS
if (isset($_GET['proses']) && $_GET['proses'] == 'sukses') {
    $id_trx = "TRX-" . rand(1000, 9999);
    $nama_pelanggan = mysqli_real_escape_string($conn, $_SESSION['nama']);
    $nama_produk = mysqli_real_escape_string($conn, $produk['nama']);
    $tanggal = date('Y-m-d');
    
    // Catat ke database
    $insert = mysqli_query($conn, "INSERT INTO transaksi (id, nama_pelanggan, nama_produk, tanggal, total, status) VALUES ('$id_trx', '$nama_pelanggan', '$nama_produk', '$tanggal', '$total', 'Sukses')");
    
    if($insert) {
        // Ubah flag menjadi true untuk menampilkan halaman sukses
        $is_success = true;
    } else {
        echo "<script>alert('Gagal mencatat transaksi.'); window.location.href='index.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout Sistem - Untungin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-box { max-width: 600px; margin: 60px auto; background: #fff; padding: 35px; border-radius: 12px; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.95rem; }
        #qris-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); align-items: center; justify-content: center; z-index: 200; }
        .modal-box { background: #fff; padding: 35px; border-radius: 12px; text-align: center; width: 320px; }
        .success-icon { font-size: 4rem; color: #27ae60; margin-bottom: 15px; }
    </style>
</head>
<body>

<?php if ($is_success): ?>
    <div class="checkout-box" style="text-align: center;">
        <div class="success-icon">✅</div>
        <h2 style="margin-bottom: 10px; color: #111;">Pembayaran Berhasil!</h2>
        <p style="color: #666; margin-bottom: 25px;">Terima kasih, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>. Transaksi Anda untuk <strong><?= htmlspecialchars($produk['nama']) ?></strong> telah sukses dikonfirmasi.</p>
        
        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px dashed #ccc; margin-bottom: 25px;">
            <p style="font-size: 0.9rem; color: #555; margin-bottom: 15px;">Aplikasi Anda sudah siap. Silakan unduh melalui tautan aman di bawah ini:</p>
            <a href="https://drive.google.com/drive/folders/1fwfPWYKTw9Zce92LdIBGxf0zes-FJ-0E?usp=drive_link" target="_blank" class="btn btn-primary" style="padding: 15px 30px; font-size: 1.1rem; text-decoration: none; display: inline-block;">
                ⬇️ Download Aplikasi Sekarang
            </a>
        </div>
        
        <a href="index.php" style="color: #888; text-decoration: underline; font-size: 0.9rem;">Kembali ke Halaman Utama</a>
    </div>

<?php else: ?>
    <div class="checkout-box">
        <h2 style="margin-bottom: 20px;">Detail Pembayaran</h2>
        <p style="color:#777; font-size:0.9rem; margin-bottom:15px;">Pelanggan: <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></p>
        <hr style="border: 0; border-top: 1px solid #eee; margin-bottom: 20px;">
        
        <div class="row">
            <span><strong><?= htmlspecialchars($produk['nama']) ?></strong> (Lisensi 1 Bulan)</span>
            <span>Rp <?= number_format($produk['harga'], 0, ',', '.') ?></span>
        </div>
        <div class="row" style="color: #666;">
            <span>Pajak PPN (11%)</span>
            <span>Rp <?= number_format($ppn, 0, ',', '.') ?></span>
        </div>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <div class="row" style="font-size: 1.25rem; font-weight: bold;">
            <span>Total Pembayaran</span>
            <span style="color: #111;">Rp <?= number_format($total, 0, ',', '.') ?></span>
        </div>

        <button onclick="bukaQRIS()" class="btn btn-primary" style="width: 100%; margin-top: 25px; padding: 14px; font-size: 1rem;">Bayar via QRIS Instan</button>
        <a href="index.php" style="display: block; text-align: center; margin-top: 15px; color: #999; font-size: 0.9rem;">Batalkan Pesanan</a>
    </div>

    <div id="qris-modal">
        <div class="modal-box">
            <h3 style="font-size: 1.2rem;">Simulasi Kode QRIS</h3>
            <p style="color: #666; font-size: 0.85rem; margin-top: 5px;">Silakan arahkan aplikasi scanner Anda</p>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=UntunginSimulasiPembayaranSukses" alt="QRIS" style="margin: 20px 0; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">
            <p id="status-text" style="font-weight: 500; color: #e67e22;">Menunggu Pemindaian...</p>
        </div>
    </div>

    <script>
    function bukaQRIS() {
        document.getElementById('qris-modal').style.display = 'flex';
        let countdown = 5;
        let statusText = document.getElementById('status-text');
        
        let timer = setInterval(() => {
            countdown--;
            statusText.innerHTML = `Memverifikasi Pembayaran... (${countdown}s)`;
            
            if (countdown <= 0) {
                clearInterval(timer);
                statusText.innerHTML = '<strong style="color: green;">Pembayaran Terkonfirmasi!</strong>';
                setTimeout(() => {
                    // Redirect ke halaman yang sama dengan parameter proses=sukses untuk memunculkan link download
                    window.location.href = 'checkout.php?id=<?= $id_produk ?>&proses=sukses'; 
                }, 800);
            }
        }, 1000);
    }
    </script>
<?php endif; ?>

</body>
</html>