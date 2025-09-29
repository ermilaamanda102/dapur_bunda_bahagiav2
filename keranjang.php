<?php
session_start();
include 'koneksi.php';

// =============================
// Hapus item dari keranjang
// =============================
if (isset($_GET['hapus'])) {
    $id_keranjang = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_keranjang = $id_keranjang");
    header("Location: keranjang.php");
    exit;
}

// =============================
// Ambil semua item di keranjang
// =============================
$keranjang = mysqli_query($koneksi, "
    SELECT k.id_keranjang, m.id_menu, m.nama_menu, m.harga_menu, m.gambar_menu, k.jumlah 
    FROM keranjang k 
    JOIN menu m ON k.id_menu = m.id_menu
");

$data_keranjang = [];
$total = 0;
while ($row = mysqli_fetch_assoc($keranjang)) {
    $row['subtotal'] = $row['harga_menu'] * $row['jumlah'];
    $total += $row['subtotal'];
    $data_keranjang[] = $row;
}

// =============================
// Jika Checkout diklik
// =============================
if (isset($_POST['checkout'])) {
    $metode = $_POST['metode'];
    $no_meja = intval($_POST['no_meja']); // Ambil nomor meja

    // Insert ke tabel transaksi (pakai no_meja)
    mysqli_query($koneksi, "INSERT INTO transaksi (id_pelanggan, total_bayar, tanggal, metode, status, no_meja) 
    VALUES (1, $total, NOW(), '$metode', 'pending', $no_meja)");
    $id_transaksi = mysqli_insert_id($koneksi);

    // Insert ke detail_transaksi
    foreach ($data_keranjang as $item) {
        mysqli_query($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_menu, jumlah) 
        VALUES ($id_transaksi, {$item['id_menu']}, {$item['jumlah']})");
    }

    // Kosongkan keranjang
    mysqli_query($koneksi, "DELETE FROM keranjang");

    // Set session untuk nota
    $_SESSION['nota'] = $id_transaksi;
    $_SESSION['metode'] = $metode;
    $_SESSION['no_meja'] = $no_meja;

    // Redirect ke nota.php
    header("Location: nota.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keranjang Saya - Dapur Bunda Bahagia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background:#f8f9fa; }
.navbar { background:#d98c8c; }
.card { background:#fff3f3; border-radius:12px; padding:20px; margin-bottom:15px; }
.item-row { display:flex; align-items:center; justify-content:space-between; padding:10px 0; border-bottom:1px solid #ddd; }
.item-row:last-child { border-bottom:none; }
.item-info { display:flex; align-items:center; flex:1; }
.item-info img { width:70px; height:70px; object-fit:cover; border-radius:10px; margin-right:15px; }
.qty-input { width:70px; text-align:center; }
.checkout-btn { background:#4CAF50; color:white; border:none; padding:12px; border-radius:10px; font-size:16px; }
.total-box { font-size:18px; font-weight:bold; text-align:right; margin-top:10px; }
.delete-btn { color:#dc3545; font-size:20px; text-decoration:none; margin-left:15px; }
.delete-btn:hover { color:#a71d2a; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      <img src="logo.png" alt="Dapur Bunda Bahagia Logo" width="170" height="auto"> 
    </a>
  </div>
</nav>

<div class="container mt-4">
<h3 class="fw-bold mb-4">Keranjang Saya</h3>

<?php if (count($data_keranjang) > 0) { ?>
<form method="POST">
<div class="card">
  <?php foreach ($data_keranjang as $item) { ?>
  <div class="item-row">
    <div class="item-info">
      <?php 
        $gambar = !empty($item['gambar_menu']) ? $item['gambar_menu'] : "img/".strtolower(str_replace(' ','_',$item['nama_menu'])).".jpg";
      ?>
      <img src="<?= $gambar ?>" alt="<?= htmlspecialchars($item['nama_menu']) ?>">
      <div>
        <p class="fw-bold mb-1"><?= htmlspecialchars($item['nama_menu']) ?></p>
        <p class="mb-0">Rp <?= number_format($item['harga_menu'], 0, ',', '.') ?></p>
      </div>
    </div>
    <div class="d-flex align-items-center">
      <input type="number" name="jumlah[<?= $item['id_keranjang'] ?>]" class="form-control qty-input" 
             value="<?= $item['jumlah'] ?>" min="1">
      <a href="keranjang.php?hapus=<?= $item['id_keranjang'] ?>" class="delete-btn" 
         onclick="return confirm('Yakin hapus menu ini dari keranjang?')">
         <i class="bi bi-trash"></i>
      </a>
    </div>
  </div>
  <?php } ?>

  <div class="total-box">
    Total: Rp <?= number_format($total, 0, ',', '.') ?>
  </div>

  <!-- Input nomor meja -->
  <div class="mt-3">
    <label class="fw-bold">Nomor Meja</label>
    <input type="number" name="nomor_meja" class="form-control" placeholder="Masukkan nomor meja" required>
  </div>

  <div class="mt-4">
    <label class="fw-bold">Metode Pembayaran</label><br>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="metode" value="tunai" checked>
      <label class="form-check-label">Tunai</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="metode" value="qris">
      <label class="form-check-label">QRIS</label>
    </div>
  </div>

  <button type="submit" name="checkout" class="checkout-btn w-100 mt-4">Checkout</button>
  <!-- Tombol kembali ke menu -->
  <a href="index.php" class="btn btn-secondary w-100 mt-2">Kembali ke Menu</a>
</div>
</form>
<?php } else { ?>
<p class="text-center fw-bold">Keranjang masih kosong.</p>
<a href="index.php" class="btn btn-primary w-100">Kembali ke Menu</a>
<?php } ?>

</div>
</body>
</html>
