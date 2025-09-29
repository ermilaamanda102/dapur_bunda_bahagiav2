<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { background: #f8f9fa; font-family: Arial, sans-serif; }
    .navbar-custom { background-color: #d98c8c; display: flex; align-items: center; justify-content: space-between; }
    .navbar-brand img { height: 40px; margin-right: 10px; vertical-align: middle; }
    .btn-danger { background-color: #b04141; border: none; }
    .btn-danger:hover { background-color: #8c2f2f; }
    .feature-card {
      background-color: #f2e6e6;
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      transition: 0.3s;
      cursor: pointer;
    }
    .feature-card:hover { background-color: #e6cccc; transform: translateY(-5px); }
    .feature-card i { font-size: 40px; color: #b04141; margin-bottom: 10px; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-custom">
  <div class="container-fluid d-flex align-items-center">
    <a class="navbar-brand text-white d-flex align-items-center" href="#">
      <!-- Logo -->
      <img src="../img/logo.png" alt="Logo Dapur Bunda Bahagia">
      <span class="fw-bold">Admin</span>
    </a>
    <div>
      <button class="btn btn-danger btn-sm" onclick="confirmLogout()">Logout</button>
    </div>
  </div>
</nav>

<!-- Konten -->
<div class="container mt-5">
  <h3 class="fw-bold">Selamat datang, <?= $_SESSION['admin'] ?>!</h3>
  <p class="mb-4">Silahkan pilih menu untuk mulai mengelola sistem.</p>

  <div class="row g-4">
    <!-- Kelola Menu -->
    <div class="col-md-4">
      <a href="menu_update.php" style="text-decoration:none; color:inherit;">
        <div class="feature-card">
          <i class="fas fa-list"></i>
          <h5 class="fw-bold">Kelola Menu</h5>
          <p>Tambah, edit, hapus menu makanan dan minuman.</p>
        </div>
      </a>
    </div>

    <!-- Transaksi -->
    <div class="col-md-4">
      <a href="transaksi.php" style="text-decoration:none; color:inherit;">
        <div class="feature-card">
          <i class="fas fa-dollar-sign"></i>
          <h5 class="fw-bold">Transaksi</h5>
          <p>Lihat dan kelola transaksi pemesanan dan pembayaran.</p>
        </div>
      </a>
    </div>

    <!-- Laporan Penjualan -->
    <div class="col-md-4">
      <a href="laporan.php" style="text-decoration:none; color:inherit;">
        <div class="feature-card">
          <i class="fas fa-file-alt"></i>
          <h5 class="fw-bold">Laporan Penjualan</h5>
          <p>Laporan penjualan mingguan dan bulanan.</p>
        </div>
      </a>
    </div>
  </div>
</div>

<script>
function confirmLogout() {
  Swal.fire({
    title: 'Yakin ingin logout?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, Logout!',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = 'logout.php';
    }
  })
}
</script>

</body>
</html>
