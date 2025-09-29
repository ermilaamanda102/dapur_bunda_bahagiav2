<?php
session_start();
include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Default periode = bulanan
$periode = isset($_GET['periode']) ? $_GET['periode'] : 'bulanan';

$totalKeseluruhan = 0;
$dataLaporan = [];

// Query berdasarkan periode
if($periode == 'harian') {
    $laporan = mysqli_query($koneksi, "
        SELECT DATE(tanggal) as tanggal, SUM(total_bayar) as total 
        FROM transaksi 
        WHERE status='sukses' 
        GROUP BY tanggal
        ORDER BY tanggal DESC
    ");
    while($row = mysqli_fetch_assoc($laporan)){
        $totalKeseluruhan += $row['total'];
        $dataLaporan[] = $row;
    }
} elseif($periode == 'mingguan') {
    $laporan = mysqli_query($koneksi, "
        SELECT YEAR(tanggal) as tahun, WEEK(tanggal,1) as minggu, SUM(total_bayar) as total 
        FROM transaksi 
        WHERE status='sukses' 
        GROUP BY tahun, minggu
        ORDER BY tahun DESC, minggu DESC
    ");
    while($row = mysqli_fetch_assoc($laporan)){
        $totalKeseluruhan += $row['total'];
        $dataLaporan[] = $row;
    }
} else { // bulanan
    $laporan = mysqli_query($koneksi, "
        SELECT DATE_FORMAT(tanggal,'%Y-%m') as bulan, SUM(total_bayar) as total 
        FROM transaksi 
        WHERE status='sukses' 
        GROUP BY bulan
        ORDER BY bulan DESC
    ");
    while($row = mysqli_fetch_assoc($laporan)){
        $totalKeseluruhan += $row['total'];
        $dataLaporan[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f8f9fa; font-family: Arial, sans-serif; }
.navbar-custom { background-color: #d98c8c; }
.btn-danger { background-color: #b04141; border: none; }
.btn-danger:hover { background-color: #8c2f2f; }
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

  <!-- Pilih Periode -->
  <div class="card mb-3">
    <div class="card-header">Pilih Periode Laporan</div>
    <div class="card-body">
      <form method="get">
        <div class="row g-3 align-items-center">
          <div class="col-auto">
            <select name="periode" class="form-select" onchange="this.form.submit()">
              <option value="harian" <?= $periode=='harian'?'selected':'' ?>>Harian</option>
              <option value="mingguan" <?= $periode=='mingguan'?'selected':'' ?>>Mingguan</option>
              <option value="bulanan" <?= $periode=='bulanan'?'selected':'' ?>>Bulanan</option>
            </select>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Card Laporan -->
  <div class="card">
    <div class="card-header">Laporan Penjualan <?= ucfirst($periode) ?></div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
          <thead>
            <tr>
              <th>No</th>
              <?php if($periode=='harian'): ?>
                <th>Tanggal</th>
              <?php elseif($periode=='mingguan'): ?>
                <th>Tahun</th><th>Minggu</th>
              <?php else: ?>
                <th>Bulan</th>
              <?php endif; ?>
              <th>Total Pendapatan</th>
            </tr>
          </thead>
          <tbody>
            <?php if(!empty($dataLaporan)): $no=1; ?>
              <?php foreach($dataLaporan as $l): ?>
              <tr>
                <td><?= $no++ ?></td>
                <?php if($periode=='harian'): ?>
                  <td><?= $l['tanggal'] ?></td>
                <?php elseif($periode=='mingguan'): ?>
                  <td><?= $l['tahun'] ?></td>
                  <td><?= $l['minggu'] ?></td>
                <?php else: ?>
                  <td><?= $l['bulan'] ?></td>
                <?php endif; ?>
                <td>Rp <?= number_format($l['total'],0,',','.') ?></td>
              </tr>
              <?php endforeach; ?>
              <tr>
                <th colspan="<?= $periode=='mingguan'?3:2 ?>">Total Keseluruhan</th>
                <th>Rp <?= number_format($totalKeseluruhan,0,',','.') ?></th>
              </tr>
            <?php else: ?>
              <tr>
                <td colspan="<?= $periode=='mingguan'?4:3 ?>">Belum ada transaksi sukses</td>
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
