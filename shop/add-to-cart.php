<?php
// Webshop temporarily disabled
header('Location: /index.php');
exit;


session_start();
require 'db.php';

// Detect AJAX mode
$isAjax = isset($_GET['ajax']);

// Ensure cart array exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND active = 1");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    if ($isAjax) {
        echo json_encode(["success" => false, "error" => "Product not found"]);
        exit;
    }
    die('Product not found.');
}

// If product not yet in cart, create entry
if (!isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] = [
        'id'    => $product['id'],
        'name'  => $product['name'],
        'price' => (float)$product['price'],
        'qty'   => 0,
    ];
}

// Increase quantity
$_SESSION['cart'][$id]['qty']++;

// AJAX response
if ($isAjax) {
    echo json_encode([
        "success" => true,
        "cart_count" => array_sum(array_column($_SESSION['cart'], 'qty'))
    ]);
    exit;
}

// Normal redirect
header('Location: cart.php');
exit;
