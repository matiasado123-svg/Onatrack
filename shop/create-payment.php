<?php
// Webshop temporarily disabled
header('Location: /index.php');
exit;


require 'db.php';
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';
require __DIR__ . '/email.php';
session_start();

// Include language config
require_once __DIR__ . '/../lang/config.php';

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header('Location: product.php');
    exit;
}

// Get customer details from POST
$email = $_POST['email'] ?? '';
$fullname = $_POST['fullname'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$postal = $_POST['postal'] ?? '';
$country = $_POST['country'] ?? '';

// Validate required fields
if (!$email || !$fullname || !$address || !$city || !$postal || !$country) {
    error_log('Missing required customer details in checkout');
    header('Location: checkout.php');
    exit;
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

$mollie = new \Mollie\Api\MollieApiClient();
$mollieApiKey = defined('MOLLIE_API_KEY') ? MOLLIE_API_KEY : null;
if (!$mollieApiKey) {
    error_log('Mollie API key not configured in config.php');
    http_response_code(500);
    die('Payment service unavailable. Please try again later.');
}
$mollie->setApiKey($mollieApiKey);

// create order with customer details
$stmt = $pdo->prepare("INSERT INTO orders (session_id, total_amount, status, customer_email, customer_name, customer_address, customer_city, customer_postal, customer_country) VALUES (?, ?, 'pending', ?, ?, ?, ?, ?, ?)");
$stmt->execute([session_id(), $total, $email, $fullname, $address, $city, $postal, $country]);
$orderId = $pdo->lastInsertId();

// order items
foreach ($cart as $item) {
    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_each) VALUES (?, ?, ?, ?)");
    $stmt->execute([$orderId, $item['id'], $item['qty'], $item['price']]);
}

// Send order confirmation email
$language = get_current_language();
send_order_confirmation_email($email, $fullname, $orderId, $cart, number_format($total, 2, ',', '.'), $language);

// Mollie payment
$payment = $mollie->payments->create([
    "amount" => [
        "currency" => "EUR",
        "value" => number_format($total, 2, '.', ''),
    ],
    "description" => "Order #$orderId",
    "redirectUrl" => "https://onatrack.eu/shop/success.php?order_id=$orderId",
    "webhookUrl"  => "https://onatrack.eu/shop/webhook.php",
]);

$stmt = $pdo->prepare("UPDATE orders SET mollie_payment_id = ? WHERE id = ?");
$stmt->execute([$payment->id, $orderId]);

header("Location: " . $payment->getCheckoutUrl());
exit;
