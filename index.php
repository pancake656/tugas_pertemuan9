<?php
// Tampilkan semua error
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'koneksi.php'; 

$keyword = ""; // Default keyword kosong

// Logika Search (mencari berdasarkan 'keyword' dari form)
$query = "SELECT * FROM produk";
if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']); // Amankan keyword
    $query = "SELECT * FROM produk 
              WHERE nama_produk LIKE '%$keyword%' 
              OR kategori LIKE '%$keyword%' 
              OR deskripsi LIKE '%$keyword%'";
}

// Menambahkan ORDER BY untuk mengurutkan berdasarkan tanggal terbaru (Sesuai PDF Tugas)
$query .= " ORDER BY tanggal_input DESC";

$result = mysqli_query($koneksi, $query);

?>
<!doctype html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Net's Bakery | Data Produk</title>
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
                  src="dist/assets/img/foto_profil.jpg"
                  class="user-image rounded-circle shadow"
                  alt="foto profil"
                />
                <span class="d-none d-md-inline">Nadiyah Syahidah Almas</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img
                    src="dist/assets/img/foto_profil.jpg"
                    class="rounded-circle shadow"
                    alt="foto profil"
                  />
                  <p>
                    Nadiyah Syahidah Almas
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
            <span class="brand-text fw-light">Pertemuan 9</span>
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
                    <a href="index.php" class="nav-link active"> 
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
                <h3 class="mb-3">Data Produk (Net's Bakery)</h3>
                <a href="tambah_data.php">
                  <button class="btn-sm btn btn-primary">Tambah Data</button>
                </a>
              </div>
              <div class="col-sm-6 d-flex flex-column align-items-end">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Data Produk</li>
                </ol>
                
                <form class="mt-2" action="index.php" method="GET">
                  <div class="input-group">
                    <input 
                      type="text" 
                      class="form-control" 
                      name="keyword" 
                      placeholder="Cari produk..."
                      value="<?= htmlspecialchars($keyword); ?>"
                    >
                    <button class="btn btn-primary" type="submit">
                      <i class="bi bi-search"></i> Cari
                    </button>
                  </div>
                </form>
              </div>
            </div>
            </div>
          </div>
        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col">
                <table class="table table-striped table-hover table-bordered">
                  <thead class="table-dark">
                    <tr>
                      <th>No.</th>
                      <th>ID Produk</th>
                      <th>Nama Produk</th>
                      <th>Deskripsi</th>
                      <th>Harga</th>
                      <th>Stok</th>
                      <th>Gambar</th>
                      <th>Kategori</th>
                      <th>Tanggal Input</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><?= $row['id_produk']; ?></td>
                      <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                      <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                      <td>Rp <?= number_format($row['harga']); ?></td>
                      <td><?= $row['stok']; ?></td>
                      <td>
                        <?php if(!empty($row['gambar']) && file_exists("uploads/" . $row['gambar'])): ?>
                          <img src="uploads/<?= $row['gambar']; ?>" alt="<?= htmlspecialchars($row['nama_produk']); ?>" width="100">
                        <?php else: ?>
                          (Tidak ada gambar)
                        <?php endif; ?>
                      </td>
                      <td><?= htmlspecialchars($row['kategori']); ?></td>
                      <td><?= date('d-m-Y', strtotime($row['tanggal_input'])); ?></td>
                      <td>
                        <a href="edit_data.php?id=<?= $row['id_produk']; ?>" class="btn btn-success btn-sm">Edit</a>
                        <a href="hapus_data.php?id=<?= $row['id_produk']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                      </td>
                    </tr>
                    <?php endwhile; ?>

                    <?php if (mysqli_num_rows($result) == 0): ?>
                      <tr>
                        <td colspan="10" class="text-center">Data tidak ditemukan.</td>
                      </tr>
                    <?php endif; ?>

                  </tbody>
                </table>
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