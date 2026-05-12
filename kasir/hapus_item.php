<?php
session_start();

$key = (int) $_GET['key'];
unset($_SESSION['cart'][$key]);

header("Location: index.php");
