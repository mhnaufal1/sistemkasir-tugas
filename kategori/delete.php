<?php
session_start();
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('kategori');
require_once '../config/database.php';

$id=(int)$_GET['id'];
mysqli_query($connection,"DELETE FROM kategori WHERE id_kategori=$id");
header("Location: index.php");
