<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // 1. (Opsional tapi disarankan) Hapus file gambar dari folder
    $query_select = "SELECT gambar FROM produk WHERE id_produk = $id";
    $result = mysqli_query($koneksi, $query_select);
    $data = mysqli_fetch_assoc($result);
    $gambar_lama = $data['gambar'];

    if (!empty($gambar_lama) && file_exists("uploads/" . $gambar_lama)) {
        unlink("uploads/" . $gambar_lama);
    }

    // 2. Hapus data dari database
    $query_delete = "DELETE FROM produk WHERE id_produk = $id";
    
    if (mysqli_query($koneksi, $query_delete)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='index.php';</script>";
    }
} else {
    // Redirect jika tidak ada ID
    header('Location: index.php');
}
?>