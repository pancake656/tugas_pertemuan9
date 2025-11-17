<?php
// Tampilkan semua error
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "Mencoba menghubungkan ke database...<br>";

// ----------------------------------------------------
// Kode dari koneksi.php kita masukkan ke sini untuk tes
$host = "localhost";
$user = "root";
$pass = ""; // Biarkan kosong jika Anda tidak ingat mengatur password
$db   = "db_nets_bakery";

$koneksi = mysqli_connect($host, $user, $pass, $db);
// ----------------------------------------------------

if (!$koneksi) {
  // Jika gagal, tampilkan pesan error dengan jelas
  die("KONEKSI GAGAL: " . mysqli_connect_error());
}

// Jika berhasil
echo "KONEKSI BERHASIL!";
?>