<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}
$id = $_GET['id'];
mysqli_query($koneksi,"DELETE FROM menu WHERE id_menu=$id");
header("Location: menu_list.php");
