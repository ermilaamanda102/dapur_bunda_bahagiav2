<?php
include 'koneksi.php';

// Ambil kategori dari URL
$kategoriDipilih = isset($_GET['kategori']) ? $_GET['kategori'] : '';

// Ambil query pencarian
$q = isset($_GET['q']) ? $_GET['q'] : '';

// Ambil semua kategori
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");

// Query menu dengan JOIN kategori
$sql = "SELECT menu.*, kategori.nama_kategori 
        FROM menu 
        JOIN kategori ON menu.id_kategori = kategori.id_kategori 
        WHERE 1=1";

// Filter kategori jika ada
if ($kategoriDipilih != '') {
    $kategoriDipilih = mysqli_real_escape_string($koneksi, $kategoriDipilih);
    $sql .= " AND menu.id_kategori = '$kategoriDipilih'";
}

// Filter pencarian
if ($q != '') {
    $q = mysqli_real_escape_string($koneksi, $q);
    $sql .= " AND menu.nama_menu LIKE '%$q%'";
}

$menu = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dapur Bunda Bahagia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <style>
    body { background:#fff; }
    .navbar { background:#d98c8c; }
    .menu-card { background:#e6dada; border-radius:8px; padding:10px; text-align:center; }
    .menu-card img { width:100%; height:200px; object-fit:cover; border-radius:8px; } /* ukuran gambar diperbesar */
    .btn-plus { background:#4CAF50; color:white; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; margin:auto; cursor:pointer; }
    .kategori-btn { background:#d98c8c; color:white; border:none; padding:6px 15px; border-radius:20px; margin:5px; text-decoration:none; }
    .kategori-btn.active, .kategori-btn:hover { background:#c76a6a; }
    .bills-btn { background:#5cb85c; color:white; border:none; padding:10px 25px; border-radius:20px; text-decoration:none; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      <img src="logo.png" alt="Dapur Bunda Bahagia Logo" width="170" height="auto"> 
    </a>
    <a href="admin/admin_login.php" class="text-white ms-auto">Login Admin</a> 
  </div>
</nav>

<div class="container mt-3">
  <h3 class="fw-bold">Daftar Menu</h3>

  <form method="GET" class="my-3">
    <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategoriDipilih) ?>">
    <input type="text" name="q" class="form-control" placeholder="Cari Menu" value="<?= htmlspecialchars($q) ?>">
  </form>

  <div class="mb-3">
    <a href="index.php" class="kategori-btn <?= $kategoriDipilih==''?'active':'' ?>">Semua</a>
    <?php while($k = mysqli_fetch_assoc($kategori)){ ?>
      <a href="index.php?kategori=<?= $k['id_kategori'] ?>" 
         class="kategori-btn <?= $kategoriDipilih==$k['id_kategori']?'active':'' ?>">
        <?= $k['nama_kategori'] ?>
      </a>
    <?php } ?>
  </div>

  <div class="row g-3">
    <?php if (mysqli_num_rows($menu) > 0) { ?>
      <?php while($m = mysqli_fetch_assoc($menu)){ ?>
      <div class="col-6 col-md-3">
        <div class="menu-card">
          <?php 
            $gambar = !empty($m['gambar_menu']) ? $m['gambar_menu'] : "img/".strtolower(str_replace(' ','_',$m['nama_menu'])).".jpg";
          ?>
          <img src="<?= $gambar ?>" alt="<?= htmlspecialchars($m['nama_menu']) ?>">
          <p class="fw-bold mt-2"><?= htmlspecialchars($m['nama_menu']) ?></p>
          <p class="text-muted small"><?= htmlspecialchars($m['nama_kategori']) ?></p>
          <p>Rp. <?= number_format($m['harga_menu'],0,',','.') ?></p>
          <div class="btn-plus"
              onclick="showModal(
                <?= $m['id_menu'] ?>,
                '<?= htmlspecialchars($m['nama_menu'], ENT_QUOTES) ?>',
                <?= $m['harga_menu'] ?>,
                <?= $m['stok_menu'] ?>,
                '<?= $gambar ?>'
              )">
            <i class="bi bi-plus-lg"></i>
          </div>
        </div>
      </div>
      <?php } ?>
    <?php } else { ?>
      <div class="col-12 text-center">
        <p>Tidak ada menu ditemukan.</p>
      </div>
    <?php } ?>
  </div>

  <div class="text-center my-4">
    <a href="keranjang.php" class="bills-btn">Bills</a>
  </div>
</div>

<div class="modal fade" id="menuModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="background:#d98c8c;color:#fff;">
      <div class="modal-header">
        <h5 class="modal-title" id="menuNama"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="menuImg" src="" class="img-fluid rounded mb-2" style="max-height:250px">
        <h4>Rp. <span id="menuHarga"></span></h4>
        <p>Stok: <span id="menuStok"></span></p>
        <label>Jumlah</label>
        <div class="input-group justify-content-center mb-3">
          <button class="btn btn-light" onclick="ubahJumlah(-1)">-</button>
          <input type="text" id="jumlah" value="1" readonly class="form-control text-center" style="max-width:60px;">
          <button class="btn btn-light" onclick="ubahJumlah(1)">+</button>
        </div>
        <button class="btn btn-success" onclick="masukkanKeranjang()">Masukkan Keranjang</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let pilihMenu = {};

function showModal(id, nama, harga, stok, img){
  pilihMenu = {id, nama, harga, stok, img};
  document.getElementById('menuNama').innerText = nama;
  document.getElementById('menuHarga').innerText = harga.toLocaleString();
  document.getElementById('menuStok').innerText = stok;
  document.getElementById('menuImg').src = img;
  document.getElementById('jumlah').value = 1;
  var modal = new bootstrap.Modal(document.getElementById('menuModal'));
  modal.show();
}

function ubahJumlah(n){
  let j = parseInt(document.getElementById('jumlah').value);
  j += n;
  if(j<1) j=1;
  if(j>pilihMenu.stok) j=pilihMenu.stok;
  document.getElementById('jumlah').value = j;
}

function masukkanKeranjang(){
  let jumlah = parseInt(document.getElementById('jumlah').value);
  fetch("tambah_keranjang.php?id="+pilihMenu.id+"&jumlah="+jumlah)
  .then(res=>res.text())
  .then(res=>{
    Swal.fire("Sukses","Ditambahkan ke keranjang","success");
    bootstrap.Modal.getInstance(document.getElementById('menuModal')).hide();
  });
}
</script>

</body>
</html>