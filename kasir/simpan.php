<?php
ini_set('session.cookie_httponly',1);
ini_set('session.cookie_secure',0);
ini_set('session.use_strict_mode',1);
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once '../config/database.php';

/* Ambil cart */
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: index.php");
    exit;
}

/* Ambil data master */
$id_user = (int) $_SESSION['user_id'];
$id_metode = (int) $_POST['id_metode'];

/* Pelanggan boleh NULL */
$id_pelanggan = !empty($_POST['id_pelanggan'])
    ? (int) $_POST['id_pelanggan']
    : "NULL";

/* Hitung total */
$total = 0;
foreach ($cart as $item) {
    $total += $item['subtotal'];
}

/* ===============================
   SIMPAN MASTER (TRANSAKSI)
   =============================== */
$sqlTransaksi = "
    INSERT INTO transaksi
    (id_user, id_pelanggan, id_metode, total, bayar, kembalian)
    VALUES
    ($id_user, $id_pelanggan, $id_metode, $total, $total, 0)
";

if (!mysqli_query($connection, $sqlTransaksi)) {
    die("Gagal simpan transaksi: " . mysqli_error($connection));
}

$id_transaksi = mysqli_insert_id($connection);

/* ===============================
   SIMPAN DETAIL TRANSAKSI
   =============================== */
foreach ($cart as $item) {

    $id_barang = (int) $item['id_barang'];
    $qty = (int) $item['qty'];
    $harga = (int) $item['harga'];
    $subtotal = (int) $item['subtotal'];

    $sqlDetail = "
        INSERT INTO transaksi_detail
        (id_transaksi, id_barang, qty, harga, subtotal)
        VALUES
        ($id_transaksi, $id_barang, $qty, $harga, $subtotal)
    ";

    mysqli_query(
    $connection,
    "UPDATE barang
     SET stok = stok - {$item['qty']}
     WHERE id = {$item['id_barang']}"
);


    if (!mysqli_query($connection, $sqlDetail)) {
        die("Gagal simpan detail: " . mysqli_error($connection));
    }
}

/* Bersihkan cart */
unset($_SESSION['cart']);

/* Redirect */
header("Location: index.php");
exit;
