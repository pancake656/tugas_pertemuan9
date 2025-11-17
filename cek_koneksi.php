<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "Mencoba menghubungkan ke database...<br>";


$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "db_nets_bakery";

$koneksi = mysqli_connect($host, $user, $pass, $db);


if (!$koneksi) {
 
  die("KONEKSI GAGAL: " . mysqli_connect_error());
}


echo "KONEKSI BERHASIL!";
?>