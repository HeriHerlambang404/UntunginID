<?php 
session_start();
include 'koneksi.php'; 

// Proteksi Ketat
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location.href='index.php';</script>";
    exit();
}

$page = $_GET['page'] ?? 'laporan';

// === LOGIKA PROSES CRUD (Satu File) ===

// 1. Tambah Produk
if (isset($_POST['tambah_produk'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = $_POST['harga'];
    $ikon = mysqli_real_escape_string($conn, $_POST['ikon']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    mysqli_query($conn, "INSERT INTO produk (nama, kategori, harga, ikon, deskripsi) VALUES ('$nama', '$kategori', '$harga', '$ikon', '$deskripsi')");
    echo "<script>alert('Produk berhasil ditambahkan!'); window.location.href='admin.php?page=katalog';</script>";
}

// 2. Edit Produk
if (isset($_POST['edit_produk'])) {
    $id = $_POST['id_produk'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = $_POST['harga'];
    $ikon = mysqli_real_escape_string($conn, $_POST['ikon']);
    
    mysqli_query($conn, "UPDATE produk SET nama='$nama', kategori='$kategori', harga='$harga', ikon='$ikon' WHERE id='$id'");
    echo "<script>alert('Produk berhasil diupdate!'); window.location.href='admin.php?page=katalog';</script>";
}

// 3. Hapus Produk
if (isset($_POST['hapus_produk'])) {
    $id = $_POST['hapus_id_produk'];
    mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");
    echo "<script>alert('Produk berhasil dihapus!'); window.location.href='admin.php?page=katalog';</script>";
}

// 4. Edit Pengguna
if (isset($_POST['edit_user'])) {
    $id = $_POST['id_user'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $role = $_POST['role'];
    
    mysqli_query($conn, "UPDATE users SET nama='$nama', role='$role' WHERE id='$id'");
    echo "<script>alert('Data pengguna diupdate!'); window.location.href='admin.php?page=pengguna';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Kendali Admin - Untungin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Styling Khusus Modal/Popup di Admin */
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6); z-index: 1000; justify-content: center; align-items: center;
        }
        .modal-box {
            background: #fff; padding: 30px; border-radius: 12px; width: 100%; max-width: 500px;
            position: relative; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .modal-box h3 { margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .close-btn {
            position: absolute; top: 20px; right: 20px; background: none; border: none;
            font-size: 1.5rem; cursor: pointer; color: #888;
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9rem; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="admin-layout">
    <div class="sidebar">
        <h3>● Untungin Admin</h3>
        <a href="?page=laporan" class="<?= $page == 'laporan' ? 'active' : '' ?>">📊 Laporan Penjualan</a>
        <a href="?page=pengguna" class="<?= $page == 'pengguna' ? 'active' : '' ?>">👥 Kelola Pengguna</a>
        <a href="?page=katalog" class="<?= $page == 'katalog' ? 'active' : '' ?>">📦 Kelola Katalog</a>
        <a href="index.php" style="color: #ff6b6b; margin-top: 50px;">⬅ Kembali ke Web</a>
    </div>

    <div class="main-content">
        
        <?php if($page == 'laporan'): ?>
            <h2 style="margin-bottom: 5px;">Laporan Penjualan</h2>
            <table class="admin-table">
                <thead>
                    <tr><th>ID Transaksi</th><th>Pelanggan</th><th>Produk</th><th>Tanggal</th><th>Total</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php
                    $q_trx = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY tanggal DESC");
                    while($row = mysqli_fetch_assoc($q_trx)) {
                        echo "<tr>
                                <td><strong>#{$row['id']}</strong></td>
                                <td>" . htmlspecialchars($row['nama_pelanggan']) . "</td>
                                <td>{$row['nama_produk']}</td>
                                <td>{$row['tanggal']}</td>
                                <td>Rp " . number_format($row['total'], 0, ',', '.') . "</td>
                                <td><span style='color:green; font-weight:bold;'>{$row['status']}</span></td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>

        <?php elseif($page == 'pengguna'): ?>
            <h2 style="margin-bottom: 5px;">Kelola Data Pengguna</h2>
            <table class="admin-table">
                <thead>
                    <tr><th>ID</th><th>Nama Lengkap</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php
                    $q_user = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
                    while($row = mysqli_fetch_assoc($q_user)) {
                    ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= strtoupper($row['role']) ?></td>
                            <td>
                                <button class="btn-action" style="background:#f1c40f; color:#000;" 
                                        onclick="bukaModalEditUser('<?= $row['id'] ?>', '<?= addslashes($row['nama']) ?>', '<?= $row['role'] ?>')">
                                    Edit
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        <?php elseif($page == 'katalog'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2>Kelola Katalog Produk</h2>
                <button class="btn btn-primary" onclick="document.getElementById('modalTambahProduk').style.display='flex'">+ Tambah Produk</button>
            </div>
            
            <table class="admin-table">
                <thead>
                    <tr><th>Ikon</th><th>Nama Aplikasi</th><th>Kategori</th><th>Harga</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php
                    $q_produk = mysqli_query($conn, "SELECT * FROM produk");
                    while($row = mysqli_fetch_assoc($q_produk)) {
                    ?>
                        <tr>
                            <td style="font-size: 1.5rem; text-align: center;"><?= $row['ikon'] ?></td>
                            <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                            <td><?= htmlspecialchars($row['kategori']) ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td>
                                <button class="btn-action" style="background:#f1c40f; color:#000;" 
                                        onclick="bukaModalEditProduk('<?= $row['id'] ?>', '<?= addslashes($row['nama']) ?>', '<?= addslashes($row['kategori']) ?>', '<?= $row['harga'] ?>', '<?= $row['ikon'] ?>')">
                                    Edit
                                </button>
                                <button class="btn-action" style="background:#e74c3c;" 
                                        onclick="bukaModalHapusProduk('<?= $row['id'] ?>', '<?= addslashes($row['nama']) ?>')">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>
</div>

<div id="modalTambahProduk" class="modal-overlay">
    <div class="modal-box">
        <button class="close-btn" onclick="tutupModal('modalTambahProduk')">&times;</button>
        <h3>Tambah Produk Baru</h3>
        <form method="POST" action="">
            <div class="form-group"><label>Nama Aplikasi</label><input type="text" name="nama" required></div>
            <div class="form-group"><label>Kategori</label><input type="text" name="kategori" required></div>
            <div class="form-group"><label>Harga Per Bulan (Angka)</label><input type="number" name="harga" required></div>
            <div class="form-group"><label>Ikon (Emoji)</label><input type="text" name="ikon" required placeholder="Contoh: 💻"></div>
            <div class="form-group"><label>Deskripsi Singkat</label><textarea name="deskripsi" required rows="3"></textarea></div>
            <button type="submit" name="tambah_produk" class="btn btn-primary" style="width: 100%;">Simpan Produk</button>
        </form>
    </div>
</div>

<div id="modalEditProduk" class="modal-overlay">
    <div class="modal-box">
        <button class="close-btn" onclick="tutupModal('modalEditProduk')">&times;</button>
        <h3>Edit Data Produk</h3>
        <form method="POST" action="">
            <input type="hidden" name="id_produk" id="edit_id_produk">
            <div class="form-group"><label>Nama Aplikasi</label><input type="text" name="nama" id="edit_nama_produk" required></div>
            <div class="form-group"><label>Kategori</label><input type="text" name="kategori" id="edit_kategori_produk" required></div>
            <div class="form-group"><label>Harga Per Bulan (Angka)</label><input type="number" name="harga" id="edit_harga_produk" required></div>
            <div class="form-group"><label>Ikon (Emoji)</label><input type="text" name="ikon" id="edit_ikon_produk" required></div>
            <button type="submit" name="edit_produk" class="btn btn-primary" style="width: 100%;">Update Produk</button>
        </form>
    </div>
</div>

<div id="modalHapusProduk" class="modal-overlay">
    <div class="modal-box" style="text-align: center; max-width: 400px;">
        <button class="close-btn" onclick="tutupModal('modalHapusProduk')">&times;</button>
        <h3 style="border: none; color: #e74c3c;">Konfirmasi Hapus</h3>
        <p style="margin-bottom: 20px;">Apakah Anda yakin ingin menghapus aplikasi <strong id="nama_produk_hapus"></strong>?</p>
        <form method="POST" action="">
            <input type="hidden" name="hapus_id_produk" id="hapus_id_produk">
            <button type="submit" name="hapus_produk" class="btn btn-primary" style="background: #e74c3c; width: 100%;">Ya, Hapus Sekarang</button>
        </form>
    </div>
</div>

<div id="modalEditUser" class="modal-overlay">
    <div class="modal-box">
        <button class="close-btn" onclick="tutupModal('modalEditUser')">&times;</button>
        <h3>Edit Role Pengguna</h3>
        <form method="POST" action="">
            <input type="hidden" name="id_user" id="edit_id_user">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" id="edit_nama_user" required>
            </div>
            <div class="form-group">
                <label>Level Akses (Role)</label>
                <select name="role" id="edit_role_user">
                    <option value="user">User Biasa</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <button type="submit" name="edit_user" class="btn btn-primary" style="width: 100%;">Update Pengguna</button>
        </form>
    </div>
</div>

<script>
    function tutupModal(id) {
        document.getElementById(id).style.display = 'none';
    }

    // Fungsi isi form Edit Produk
    function bukaModalEditProduk(id, nama, kategori, harga, ikon) {
        document.getElementById('edit_id_produk').value = id;
        document.getElementById('edit_nama_produk').value = nama;
        document.getElementById('edit_kategori_produk').value = kategori;
        document.getElementById('edit_harga_produk').value = harga;
        document.getElementById('edit_ikon_produk').value = ikon;
        document.getElementById('modalEditProduk').style.display = 'flex';
    }

    // Fungsi isi form Hapus Produk
    function bukaModalHapusProduk(id, nama) {
        document.getElementById('hapus_id_produk').value = id;
        document.getElementById('nama_produk_hapus').innerText = nama;
        document.getElementById('modalHapusProduk').style.display = 'flex';
    }

    // Fungsi isi form Edit Pengguna
    function bukaModalEditUser(id, nama, role) {
        document.getElementById('edit_id_user').value = id;
        document.getElementById('edit_nama_user').value = nama;
        document.getElementById('edit_role_user').value = role;
        document.getElementById('modalEditUser').style.display = 'flex';
    }
</script>

</body>
</html>