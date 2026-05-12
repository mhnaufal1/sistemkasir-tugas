<?php
session_start();
require_once '../config/database.php';

$id_barang = (int) $_POST['id_barang'];
$qty = (int) $_POST['qty'];

$q = mysqli_query($connection, "SELECT * FROM barang WHERE id=$id_barang");
$b = mysqli_fetch_assoc($q);

$item = [
    'id_barang' => $b['id_barang'],
    'nama' => $b['nama_barang'],
    'harga' => $b['harga'],
    'qty' => $qty,
    'subtotal' => $b['harga'] * $qty
];

$_SESSION['cart'][] = $item;

header("Location: index.php");

if ($b['stok'] < $qty) {
    die("Stok tidak mencukupi");
}
    