<?php
$host = "sql200.infinityfree.com"; // Ganti dengan hostname InfinityFree (misal: sql123.epizy.com)
$user = "if0_42248714";      // Ganti dengan username database InfinityFree (misal: epiz_123456)
$pass = "iIekcwgugf";          // Ganti dengan password database InfinityFree
$db   = "if0_42248714_untungin_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>