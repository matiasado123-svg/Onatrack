<?php
// Webshop temporarily disabled
header('Location: /index.php');
exit;


session_start();

$id = $_POST['id'];
$qty = (int)$_POST['qty'];

if ($qty > 0) {
    $_SESSION['cart'][$id]['qty'] = $qty;
}

header('Location: cart.php');
exit;
