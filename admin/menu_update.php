<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

include __DIR__ . '/../koneksi.php';

// Ambil kategori
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");

// Mapping kategori otomatis
function tentukanKategori($nama, $koneksi) {
    $nama = strtolower($nama);
    if (strpos($nama, "nasi goreng spesial") !== false || strpos($nama, "nasi ayam bakar madu") !== false) {
        $row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_kategori FROM kategori WHERE nama_kategori='Menu Utama'"));
        return $row ? $row['id_kategori'] : null;
    } elseif (strpos($nama, "tahu chrispy") !== false) {
        $row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_kategori FROM kategori WHERE nama_kategori='Appetizer'"));
        return $row ? $row['id_kategori'] : null;
    } elseif (strpos($nama, "jus alpukat") !== false || strpos($nama, "es teh manis") !== false) {
        $row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_kategori FROM kategori WHERE nama_kategori='Minuman'"));
        return $row ? $row['id_kategori'] : null;
    }
    return null; // fallback manual
}

// Tambah menu
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $kategori_id = tentukanKategori($nama, $koneksi);
    if (!$kategori_id) {
        $kategori_id = $_POST['id_kategori']; // fallback manual
    }

    // Hapus titik dari harga (biar aman)
    $harga = str_replace('.', '', $_POST['harga_menu']);
    $stok = $_POST['stok_menu'];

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

    mysqli_query($koneksi, "INSERT INTO menu (nama_menu,id_kategori,harga_menu,stok_menu,gambar_menu) 
        VALUES ('$nama','$kategori_id','$harga','$stok','$gambar')");
}

// Edit menu
if (isset($_POST['edit'])) {
    $id = $_POST['id_menu'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $kategori_id = tentukanKategori($nama, $koneksi);
    if (!$kategori_id) {
        $kategori_id = $_POST['id_kategori']; // fallback manual
    }

    // Hapus titik dari harga
    $harga = str_replace('.', '', $_POST['harga_menu']);
    $stok = $_POST['stok_menu'];

    $gambar_sql = "";
    if (!empty($_FILES['gambar_menu']['name'])) {
        $targetDir = __DIR__ . "/../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['gambar_menu']['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['gambar_menu']['tmp_name'], $targetFile)) {
            $gambar_sql = ", gambar_menu='uploads/$fileName'";
        }
    }

    mysqli_query($koneksi, "UPDATE menu SET nama_menu='$nama', id_kategori='$kategori_id', 
        harga_menu='$harga', stok_menu='$stok' $gambar_sql WHERE id_menu='$id'");
}

// Hapus menu
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM menu WHERE id_menu='$id'");
}

// Ambil daftar menu
$daftar_menu = mysqli_query($koneksi, 
    "SELECT menu.id_menu, menu.nama_menu, kategori.nama_kategori, menu.harga_menu, menu.stok_menu, menu.gambar_menu, menu.id_kategori 
     FROM menu JOIN kategori ON menu.id_kategori=kategori.id_kategori 
     ORDER BY menu.id_menu DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Menu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f8f9fa; font-family: Arial, sans-serif; }
.navbar-custom { background-color: #d98c8c; }
.btn-danger { background-color: #b04141; border: none; }
.btn-danger:hover { background-color: #8c2f2f; }
.btn-secondary { border: none; }
.btn-secondary:hover { background-color: #a6a6a6; }
.card { border-radius: 10px; box-shadow: 0 3px 6px rgba(0,0,0,0.1); }
.card-header { background-color: #d98c8c; color: white; font-weight: bold; }
.form-control:focus { border-color: #d98c8c; box-shadow: 0 0 5px rgba(217, 140, 140, 0.5); }
.btn-primary { background-color: #d98c8c; border: none; }
.btn-primary:hover { background-color: #b76a6a; }
.table thead { background-color: #d98c8c; color: white; }
</style>
</head>
<body>

<nav class="navbar navbar-custom">
  <div class="container-fluid">
    <span class="navbar-brand text-white fw-bold">Dapur Bunda Bahagia - Admin</span>
    <div>
      <a href="dashboard.php" class="btn btn-secondary btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">

  <!-- Tambah Menu -->
  <div class="card mb-4">
    <div class="card-header">Tambah Menu Baru</div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <div class="mb-3"><label>Nama Menu</label><input type="text" name="nama_menu" class="form-control" required></div>
        <div class="mb-3"><label>Kategori (jika tidak otomatis)</label>
          <select name="id_kategori" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            <?php mysqli_data_seek($kategori,0); while($row = mysqli_fetch_assoc($kategori)) { ?>
              <option value="<?= $row['id_kategori'] ?>"><?= htmlspecialchars($row['nama_kategori']) ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="mb-3"><label>Harga (Rp)</label>
          <input type="text" name="harga_menu" class="form-control" placeholder="Contoh: 15000 atau 15.000" required>
        </div>
        <div class="mb-3"><label>Stok</label><input type="number" name="stok_menu" class="form-control" required></div>
        <div class="mb-3"><label>Gambar Menu</label><input type="file" name="gambar_menu" class="form-control"></div>
        <div class="text-end">
          <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Daftar Menu -->
  <div class="card">
    <div class="card-header">Daftar Menu</div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
          <thead>
            <tr>
              <th>No</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Gambar</th><th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $no = 1; 
            while($row=mysqli_fetch_assoc($daftar_menu)){ ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['nama_menu']) ?></td>
              <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
              <td>Rp <?= number_format($row['harga_menu'],0,',','.') ?></td>
              <td><?= $row['stok_menu'] ?></td>
              <td>
                <?php if($row['gambar_menu']){ ?>
                  <img src="../<?= $row['gambar_menu'] ?>" width="70">
                <?php } else echo "-"; ?>
              </td>
              <td>
                <!-- Edit Modal Trigger -->
                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit<?= $row['id_menu'] ?>">Edit</button>
                <a href="?hapus=<?= $row['id_menu'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus menu ini?')">Hapus</a>

                <!-- Edit Modal -->
                <div class="modal fade" id="edit<?= $row['id_menu'] ?>" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog">
                    <form method="post" enctype="multipart/form-data">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Edit Menu</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <input type="hidden" name="id_menu" value="<?= $row['id_menu'] ?>">
                          <div class="mb-3"><label>Nama Menu</label>
                            <input type="text" name="nama_menu" value="<?= htmlspecialchars($row['nama_menu']) ?>" class="form-control" required>
                          </div>
                          <div class="mb-3"><label>Kategori (jika tidak otomatis)</label>
                            <select name="id_kategori" class="form-select" required>
                              <?php mysqli_data_seek($kategori,0); while($k=mysqli_fetch_assoc($kategori)){ ?>
                                <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori']==$row['id_kategori']?'selected':'' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="mb-3"><label>Harga</label>
                            <input type="text" name="harga_menu" value="<?= number_format($row['harga_menu'],0,',','.') ?>" class="form-control" required>
                          </div>
                          <div class="mb-3"><label>Stok</label>
                            <input type="number" name="stok_menu" value="<?= $row['stok_menu'] ?>" class="form-control" required>
                          </div>
                          <div class="mb-3"><label>Gambar Menu</label>
                            <input type="file" name="gambar_menu" class="form-control">
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                          <button type="submit" name="edit" class="btn btn-primary">Simpan</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>

              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
