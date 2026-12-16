<?php
// koneksi.php
$host = "localhost";
$user = "root";     // Default XAMPP / Laragon
$pass = "";         // Kosongkan jika tidak ada password
$db   = "luminas_clash";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Pengecekan koneksi
if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>