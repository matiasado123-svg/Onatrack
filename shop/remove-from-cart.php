<?php
// Webshop temporarily disabled
header('Location: /index.php');
exit;


session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

header('Location: cart.php');
exit;
