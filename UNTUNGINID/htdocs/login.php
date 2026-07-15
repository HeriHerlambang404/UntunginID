<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') header("Location: admin.php");
    else header("Location: index.php");
    exit();
}

$error = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    
    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk ke Akun - Untungin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <h2 style="text-align: center; margin-bottom: 25px; font-weight: bold;">● Untungin</h2>
    
    <?php if($error) echo "<div class='alert'>$error</div>"; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Alamat Email</label>
            <input type="email" name="email" required placeholder="nama@email.com">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="••••••••">
        </div>
        <button type="submit" name="login" class="btn btn-primary" style="width: 100%; padding: 12px; margin-bottom: 15px;">Masuk Sekarang</button>
        
        <p style="text-align: center; font-size: 0.9rem; color: #666;">Belum punya akun? <a href="index.php" style="color: #111; font-weight: bold;">Kembali & Daftar</a></p>
        

    </form>
</div>

</body>
</html>