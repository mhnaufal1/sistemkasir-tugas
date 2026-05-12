<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('kategori');
require_once '../config/database.php';

$id=(int)$_GET['id'];
$data=mysqli_fetch_assoc(mysqli_query($connection,"SELECT * FROM kategori WHERE id_kategori=$id"));

if($_POST){
    $nama=sanitize($_POST['nama_kategori']);
    mysqli_query($connection,"UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori=$id");
    header("Location: index.php"); exit;
}
?>
