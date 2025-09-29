<?php
session_start();
include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$transaksi = mysqli_query($koneksi,"SELECT * FROM transaksi ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Transaksi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; font-family: Arial, sans-serif; }
    .navbar-custom { background-color: #d98c8c; }
    .btn-danger { background-color: #b04141; border: none; }
    .btn-danger:hover { background-color: #8c2f2f; }
    .btn-success { background-color: #4CAF50; border: none; }
    .btn-success:hover { background-color: #3e8e41; }
    .btn-dashboard { background-color: #6c757d; border: none; }
    .btn-dashboard:hover { background-color: #5a6268; }
    .card { border-radius: 10px; box-shadow: 0 3px 6px rgba(0,0,0,0.1); }
    .card-header { background-color: #d98c8c; color: white; font-weight: bold; }
    .table thead { background-color: #d98c8c; color: white; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-custom">
  <div class="container-fluid">
    <span class="navbar-brand text-white fw-bold">Dapur Bunda Bahagia - Admin</span>
    <div>
      <a href="dashboard.php" class="btn btn-dashboard btn-sm text-white">Dashboard</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">

  <!-- Card Daftar Transaksi -->
  <div class="card">
    <div class="card-header">Daftar Transaksi</div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Total</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while($t = mysqli_fetch_assoc($transaksi)): ?>
            <tr>
              <td><?= $t['id_transaksi'] ?></td>
              <td>Rp <?= number_format($t['total_bayar'],0,',','.') ?></td>
              <td><?= $t['tanggal'] ?></td>
              <td><?= ucfirst($t['status']) ?></td>
              <td>
                <a href="transaksi_update.php?id=<?= $t['id_transaksi'] ?>&status=sukses" 
                   class="btn btn-success btn-sm">Sukses</a>
                <a href="transaksi_update.php?id=<?= $t['id_transaksi'] ?>&status=batal" 
                   class="btn btn-danger btn-sm">Batal</a>
              </td>
            </tr>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($transaksi) == 0): ?>
              <tr>
                <td colspan="5">Belum ada transaksi</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
