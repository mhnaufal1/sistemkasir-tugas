<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();

require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('supplier');
require_once '../config/database.php';

$id = (int) $_GET['id'];

mysqli_query(
    $connection,
    "DELETE FROM supplier WHERE id_supplier = $id"
);

header("Location: index.php");
exit;
