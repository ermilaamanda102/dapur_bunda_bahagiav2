<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['nota'])) {
    header("Location: index.php");
    exit;
}
$id_transaksi = $_SESSION['nota'];
$metode = $_SESSION['metode'];

$transaksi = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi='$id_transaksi'");
$t = mysqli_fetch_assoc($transaksi);
$detail = mysqli_query($koneksi, "SELECT detail_transaksi.*, menu.nama_menu, menu.harga_menu 
    FROM detail_transaksi 
    LEFT JOIN menu ON detail_transaksi.id_menu=menu.id_menu 
    WHERE id_transaksi='$id_transaksi'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Nota Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f8f9fa; font-family: monospace; }
.struk {
    width: 350px;
    margin: 20px auto;
    background: white;
    padding: 20px;
    border: 1px dashed #000;
}
.struk h3 {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 10px;
}
.line {
    border-top: 1px dashed #000;
    margin: 5px 0;
}
.table-struk {
    width: 100%;
    font-size: 14px;
}
.table-struk th, .table-struk td {
    padding: 3px 0;
}
.total {
    font-weight: bold;
    font-size: 16px;
    text-align: right;
}
.footer {
    text-align: center;
    margin-top: 10px;
    font-size: 12px;
}
</style>
</head>
<body>
<div class="struk">
    <h3>DAPUR BUNDA BAHAGIA</h3>
    <p style="text-align:center;">Jl. Contoh No.123<br>Telp: 0812-3456-7890</p>
    <div class="line"></div>
    <p>No. Transaksi: <?= $id_transaksi ?><br>
    Tanggal: <?= date("d/m/Y H:i", strtotime($t['tanggal'])) ?><br>
    Metode: <?= strtoupper($metode) ?></p>
    <div class="line"></div>

    <table class="table-struk">
        <tr>
            <th style="text-align:left;">Menu</th>
            <th style="text-align:right;">Harga</th>
            <th style="text-align:center;">Qty</th>
            <th style="text-align:right;">Subtotal</th>
        </tr>
        <?php $total=0; while($d=mysqli_fetch_assoc($detail)){ 
            $subtotal=$d['harga_menu']*$d['jumlah']; $total+=$subtotal; ?>
        <tr>
            <td><?= $d['nama_menu'] ?></td>
            <td style="text-align:right;"><?= number_format($d['harga_menu'],0,',','.') ?></td>
            <td style="text-align:center;"><?= $d['jumlah'] ?></td>
            <td style="text-align:right;"><?= number_format($subtotal,0,',','.') ?></td>
        </tr>
        <?php } ?>
    </table>
    <div class="line"></div>
    <p class="total">TOTAL: Rp <?= number_format($total,0,',','.') ?></p>
    <div class="line"></div>

    <?php if($metode=='tunai'){ ?>
        <p class="text-success text-center">Silakan bayar di kasir.</p>
    <?php } else { ?>
        <p class="text-info text-center">Scan QRIS untuk bayar:</p>
        <div style="text-align:center;">
            <img src="https://api.qrserver.com/v1/create-qr-code/?data=transaksi<?= $id_transaksi ?>&size=120x120" alt="QRIS">
        </div>
        <p class="text-center" id="status">Status: Pending</p>
        <script>
        setTimeout(()=>{ document.getElementById('status').innerText='Status: Sukses'; },5000);
        </script>
    <?php } ?>

    <div class="footer">
        ~ Terima Kasih ~<br>
        Semoga Hari Anda Menyenangkan
    </div>
</div>

<div style="text-align:center;">
    <a href="index.php" class="btn btn-primary mt-3">Kembali ke Menu</a>
</div>
</body>
</html>
