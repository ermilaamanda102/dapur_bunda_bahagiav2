<?php
include 'koneksi.php';

$id = $_GET['id'];
$qty = $_GET['qty'];

if($qty < 1) $qty = 1;

mysqli_query($koneksi, "UPDATE keranjang SET jumlah=$qty WHERE id_keranjang=$id");
echo "success";
?>
