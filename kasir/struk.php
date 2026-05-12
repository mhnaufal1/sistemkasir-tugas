<?php
require_once '../config/database.php';

$id = (int) $_GET['id'];

/* Ambil transaksi */
$trx = mysqli_fetch_assoc(mysqli_query($connection, "
    SELECT t.*, u.username, m.nama_metode
    FROM transaksi t
    JOIN users u ON t.id_user = u.id
    JOIN metode_pembayaran m ON t.id_metode = m.id_metode
    WHERE t.id_transaksi = $id
"));

if (!$trx) {
    die("Transaksi tidak ditemukan");
}

/* Ambil detail */
$detail = mysqli_query($connection, "
    SELECT d.*, b.nama_barang
    FROM transaksi_detail d
    JOIN barang b ON d.id_barang = b.id
    WHERE d.id_transaksi = $id
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Struk Kasir</title>
<style>
body {
    font-family: monospace;
    background: #fff;
}
.struk {
    width: 280px;
    margin: auto;
}
.center {
    text-align: center;
}
hr {
    border: none;
    border-top: 1px dashed #000;
}
.item {
    display: flex;
    justify-content: space-between;
}
.small {
    font-size: 12px;
}
.total {
    font-weight: bold;
}
@media print {
    body {
        margin: 0;
    }
}
</style>
</head>

<body onload="window.print()">

<div class="struk">

    <div class="center">
        <strong>KASIRMART</strong><br>
        <span class="small">Aplikasi Kasir</span>
    </div>

    <hr>

    <div class="small">
        No : <?= $trx['id_transaksi'] ?><br>
        Tgl: <?= date('d/m/Y H:i', strtotime($trx['tanggal'])) ?><br>
        Kasir: <?= htmlspecialchars($trx['username']) ?><br>
        Bayar: <?= htmlspecialchars($trx['nama_metode']) ?>
    </div>

    <hr>

    <?php while ($d = mysqli_fetch_assoc($detail)): ?>
        <div class="small">
            <?= htmlspecialchars($d['nama_barang']) ?><br>
            <div class="item">
                <span><?= $d['qty'] ?> x <?= number_format($d['harga'],0,',','.') ?></span>
                <span><?= number_format($d['subtotal'],0,',','.') ?></span>
            </div>
        </div>
    <?php endwhile; ?>

    <hr>

    <div class="item total">
        <span>TOTAL</span>
        <span><?= number_format($trx['total'],0,',','.') ?></span>
    </div>

    <div class="item small">
        <span>BAYAR</span>
        <span><?= number_format($trx['bayar'],0,',','.') ?></span>
    </div>

    <div class="item small">
        <span>KEMBALI</span>
        <span><?= number_format($trx['kembalian'],0,',','.') ?></span>
    </div>

    <hr>

    <div class="center small">
        Terima kasih<br>
        Barang yang sudah dibeli<br>
        tidak dapat dikembalikan
    </div>

</div>

</body>
</html>
