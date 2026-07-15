<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung arahkan ke index (tanpa popup peringatan)
if (isset($_SESSION['role'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek apakah email sudah terdaftar di database
    $cek_email = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($cek_email) > 0) {
        $error = "Email sudah terdaftar! Silakan gunakan email lain.";
    } else {
        // Pendaftar baru otomatis mendapatkan role 'user'
        $query = mysqli_query($conn, "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password', 'user')");
        
        if ($query) {
            $success = "Pendaftaran berhasil! Silakan <a href='login.php'>Masuk di sini</a>.";
        } else {
            $error = "Gagal mendaftar. Terjadi kesalahan pada database.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - Untungin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <h2 style="text-align: center; margin-bottom: 25px; font-weight: bold;">● Untungin</h2>
    <p style="text-align: center; color: #666; margin-bottom: 20px;">Buat akun baru untuk mulai berlangganan aplikasi.</p>
    
    <?php if($error) echo "<div class='alert'>$error</div>"; ?>
    <?php if($success) echo "<div class='alert' style='background: #d4edda; color: #155724; border-color: #c3e6cb;'>$success</div>"; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required placeholder="Nama Anda">
        </div>
        <div class="form-group">
            <label>Alamat Email</label>
            <input type="email" name="email" required placeholder="nama@email.com">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="••••••••">
        </div>
        <button type="submit" name="register" class="btn btn-primary" style="width: 100%; padding: 12px; margin-bottom: 15px;">Daftar Sekarang</button>
        
        <p style="text-align: center; font-size: 0.9rem; color: #666;">Sudah punya akun? <a href="login.php" style="color: #111; font-weight: bold;">Masuk di sini</a></p>
    </form>
</div>

</body>
</html>