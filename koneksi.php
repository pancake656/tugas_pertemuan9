<?php
$host = "localhost";
$user = "root"; // Default username XAMPP
$pass = "";     // Default password XAMPP
$db   = "db_nets_bakery";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>