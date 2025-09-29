<?php
include 'koneksi.php';

$id_menu = $_GET['id'];
$jumlah = $_GET['jumlah'] ?? 1;

// Cek apakah menu sudah ada di keranjang
$cek = mysqli_query($koneksi, "SELECT * FROM keranjang WHERE id_menu=$id_menu");
if(mysqli_num_rows($cek) > 0){
    // Update jumlah
    mysqli_query($koneksi, "UPDATE keranjang SET jumlah = jumlah + $jumlah WHERE id_menu=$id_menu");
} else {
    // Insert baru
    mysqli_query($koneksi, "INSERT INTO keranjang (id_menu, jumlah) VALUES ($id_menu, $jumlah)");
}

echo "success";
?>
