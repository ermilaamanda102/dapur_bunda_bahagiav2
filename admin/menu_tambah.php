<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

include __DIR__ . '/../koneksi.php';

// Jika form disubmit
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $harga = (int)$_POST['harga_menu'];
    $stok = (int)$_POST['stok_menu'];

    // Tentukan kategori otomatis
    $nama_lower = strtolower($nama);
    if (strpos($nama_lower, 'nasi') !== false || strpos($nama_lower, 'ayam') !== false) {
        $id_kategori = 1; // ID kategori Menu Utama
    } elseif (strpos($nama_lower, 'tahu') !== false) {
        $id_kategori = 2; // ID kategori Appetizer
    } elseif (strpos($nama_lower, 'jus') !== false || strpos($nama_lower, 'es') !== false) {
        $id_kategori = 3; // ID kategori Minuman
    } else {
        $id_kategori = 1; // default ke Menu Utama
    }

    // Upload gambar
    $gambar = '';
    if (!empty($_FILES['gambar_menu']['name'])) {
        $targetDir = __DIR__ . "/../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['gambar_menu']['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['gambar_menu']['tmp_name'], $targetFile)) {
            $gambar = "uploads/" . $fileName;
        }
    }

    // Insert menu ke database
    $query = "INSERT INTO menu (id_kategori, nama_menu, harga_menu, stok_menu, gambar_menu) 
              VALUES ('$id_kategori', '$nama', '$harga', '$stok', '$gambar')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: menu_list.php?success=1");
        exit;
    } else {
        $error = "Gagal menyimpan menu: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Menu - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <div class="card">
    <div class="card-header bg-primary text-white">Tambah Menu Baru</div>
    <div class="card-body">
      <?php if (!empty($error)) { ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php } ?>
      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Nama Menu</label>
          <input type="text" name="nama_menu" class="form-control" required>
          <small class="text-muted">Kategori akan dipilih otomatis berdasarkan nama menu.</small>
        </div>
        <div class="mb-3">
          <label class="form-label">Harga (Rp)</label>
          <input type="number" name="harga_menu" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Stok</label>
          <input type="number" name="stok_menu" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Gambar Menu</label>
          <input type="file" name="gambar_menu" class="form-control">
        </div>
        <div class="text-end">
          <a href="menu_list.php" class="btn btn-secondary">Batal</a>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
