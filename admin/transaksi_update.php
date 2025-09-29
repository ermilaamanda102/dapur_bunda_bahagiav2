<?php
session_start();
include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Validasi input
if(isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id']; // pakai type cast ke int untuk keamanan
    $status = $_GET['status'];

    // Hanya izinkan status tertentu
    if(in_array($status, ['sukses','batal'])) {
        $query = "UPDATE transaksi SET status='$status' WHERE id_transaksi=$id";
        if(!mysqli_query($koneksi, $query)){
            echo "<div class='alert alert-danger'>Error update: " . mysqli_error($koneksi) . "</div>";
            exit;
        }
    }
}

// Kembali ke halaman transaksi
header("Location: transaksi.php");
exit;
