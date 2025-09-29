<?php
$host = "localhost";
$user = "root";     // default XAMPP
$pass = "";         // default password kosong
$db   = "dapur_bunda_bahagiav2";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
