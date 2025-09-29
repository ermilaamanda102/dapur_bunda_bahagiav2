<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM menu WHERE id_menu=$id"));
$kategori = mysqli_query($koneksi,"SELECT * FROM kategori");

if (isset($_POST['update'])) {
    $nama = $_POST['nama_menu'];
    $kategori_id = $_POST['id_kategori'];
    $harga = $_POST['harga_menu'];
    $stok = $_POST['stok_menu'];

    // jika update gambar
    if ($_FILES['gambar_menu']['name']) {
        $gambar = "images/menu/" . basename($_FILES['gambar_menu']['name']);
        move_uploaded_file($_FILES['gambar_menu']['tmp_name'], "../".$gambar);
        mysqli_query($koneksi,"UPDATE menu SET nama_menu='$nama', id_kategori='$kategori_id', harga_menu='$harga', stok_menu='$stok', gambar_menu='$gambar' WHERE id_menu=$id");
    } else {
        mysqli_query($koneksi,"UPDATE menu SET nama_menu='$nama', id_kategori='$kategori_id', harga_menu='$harga', stok_menu='$stok' WHERE id_menu=$id");
    }
    header("Location: menu_update.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Menu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Edit Menu</h3>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Nama Menu</label>
      <input type="text" name="nama_menu" value="<?= $data['nama_menu'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Kategori</label>
      <select name="id_kategori" class="form-control" required>
        <?php while ($row = mysqli_fetch_assoc($kategori)) { ?>
        <option value="<?= $row['id_kategori'] ?>" <?= $row['id_kategori']==$data['id_kategori']?'selected':'' ?>>
          <?= $row['nama_kategori'] ?>
        </option>
        <?php } ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Harga</label>
      <input type="number" name="harga_menu" value="<?= $data['harga_menu'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stok_menu" value="<?= $data['stok_menu'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Gambar</label><br>
      <?php if ($data['gambar_menu']) { ?>
        <img src="../<?= $data['gambar_menu'] ?>" width="80" class="mb-2">
      <?php } ?>
      <input type="file" name="gambar_menu" class="form-control">
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="menu_update.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
