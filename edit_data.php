<?php
// Tampilkan semua error
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'koneksi.php';

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = $_GET['id']; 

// Ambil data lama dari database
$query_select = "SELECT * FROM produk WHERE id_produk = $id";
$result_select = mysqli_query($koneksi, $query_select);
$data = mysqli_fetch_assoc($result_select);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// Cek jika form update disubmit
if (isset($_POST['update'])) {

    // Amankan string
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $desc = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);

    // Variabel non-string
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $tanggal = $_POST['tanggal_input'];
    $gambar_lama = $_POST['gambar_lama']; 

    // Cek apakah user upload gambar baru
    if ($_FILES['gambar']['name'] != "") {
        // Jika upload gambar baru
        $gambar = $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $folder = "uploads/";
        move_uploaded_file($tmp_name, $folder . $gambar);
        $gambar_escaped = mysqli_real_escape_string($koneksi, $gambar);
        
        if (file_exists($folder . $gambar_lama) && $gambar_lama != "") {
            unlink($folder . $gambar_lama);
        }
    } else {
        // Jika tidak upload gambar baru
        $gambar_escaped = mysqli_real_escape_string($koneksi, $gambar_lama);
    }

    $query_update = "UPDATE produk SET 
                        nama_produk = '$nama', 
                        deskripsi = '$desc', 
                        harga = '$harga', 
                        stok = '$stok', 
                        gambar = '$gambar_escaped', 
                        kategori = '$kategori', 
                        tanggal_input = '$tanggal'
                     WHERE id_produk = $id";

    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data! Error: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Net's Bakery | Edit Produk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS. Fully accessible with WCAG 2.1 AA compliance."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel, WCAG compliant"
    />
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="dist/css/adminlte.css" as="style" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media='all'"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="dist/css/adminlte.min.css" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
      integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4="
      crossorigin="anonymous"
    />
  </head>
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="index.php" class="nav-link">Home</a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="#" class="nav-link">Contact</a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="bi bi-search"></i>
              </a>
            </li>
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                  src="dist/assets/img/user2-160x160.jpg"
                  class="user-image rounded-circle shadow"
                  alt="User Image"
                />
                <span class="d-none d-md-inline">Nadiyah</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img
                    src="dist/assets/img/user2-160x160.jpg"
                    class="rounded-circle shadow"
                    alt="User Image"
                  />
                  <p>
                    Nadiyah - Net's Bakery
                    <small>Member since 2025</small>
                  </p>
                </li>
                <li class="user-footer">
                  <a href="profile.php" class="btn btn-default btn-flat">Profile</a>
                  <a href="logout.php" class="btn btn-default btn-flat float-end">Sign out</a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="index.php" class="brand-link">
            <img
              src="dist/assets/img/AdminLTELogo.png"
              alt="AdminLTE Logo"
              class="brand-image opacity-75 shadow"
            />
            <span class="brand-text fw-light">Net's Bakery</span>
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >
              <li class="nav-item menu-open">
                <a href="#" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>
                    Data Master
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="index.php" class="nav-link"> 
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Data Produk</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Data Kategori</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-header">AUTENTIKASI</li>
              <li class="nav-item">
                <a href="logout.php" class="nav-link"> <i class="nav-icon bi bi-palette"></i>
                  <p>Sign Out</p>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-3">Edit Data Produk (ID: <?= $data['id_produk']; ?>)</h3>
              </div>
              <div class="col-sm-6 d-flex flex-column align-items-end">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                  <li class="breadcrumb-item"><a href="index.php">Data Produk</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12">
                <div class="card card-warning"> 
                  <div class="card-header">
                    <h3 class="card-title">Formulir Edit Produk</h3>
                  </div>
                  <form action="edit_data.php?id=<?= $id; ?>" method="POST" enctype="multipart/form-data">
                    
                    <input type="hidden" name="gambar_lama" value="<?= $data['gambar']; ?>">

                    <div class="card-body">

                      <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="<?= htmlspecialchars($data['nama_produk']); ?>" required>
                      </div>

                      <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                      </div>
                      
                      <div class="row">
                        <div class="col-sm-6">
                           <div class="mb-3">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" id="harga" name="harga" value="<?= $data['harga']; ?>" required>
                          </div>
                        </div>
                         <div class="col-sm-6">
                           <div class="mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" class="form-control" id="stok" name="stok" value="<?= $data['stok']; ?>" required>
                          </div>
                        </div>
                      </div>

                      <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="kategori" name="kategori" value="<?= htmlspecialchars($data['kategori']); ?>" placeholder="Contoh: Makanan / Minuman">
                      </div>

                      <div class="mb-3">
                        <label for="tanggal_input" class="form-label">Tanggal Input</label>
                        <input type="date" class="form-control" id="tanggal_input" name="tanggal_input" value="<?= $data['tanggal_input']; ?>" required>
                      </div>

                      <div class="mb-3">
                        <label>Gambar Saat Ini:</label><br>
                        <?php if(!empty($data['gambar']) && file_exists("uploads/" . $data['gambar'])): ?>
                          <img src="uploads/<?= $data['gambar']; ?>" width="150" alt="Gambar Produk">
                        <?php else: ?>
                          <p>(Tidak ada gambar)</p>
                        <?php endif; ?>
                      </div>

                      <div class="mb-3">
                        <label for="gambar" class="form-label">Ganti Gambar (biarkan kosong jika tidak ingin ganti)</label>
                        <input class="form-control" type="file" id="gambar" name="gambar">
                      </div>

                    </div>
                    <div class="card-footer">
                      <button type="submit" name="update" class="btn btn-warning">Update Data</button>
                      <a href="index.php" class="btn btn-secondary">Batal</a>
                    </div>
                  </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </main>
      <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Tugas Pertemuan 9</div>
        <strong>
          Copyright &copy; 2025&nbsp;
          <a href="index.php" class="text-decoration-none">Net's Bakery</a>.
        </strong>
      </footer>
      </div>
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <script src="dist/js/adminlte.js"></script>
    
  </body>
  </html>