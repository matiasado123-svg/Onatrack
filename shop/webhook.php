<?php
require 'db.php';
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

$mollie = new \Mollie\Api\MollieApiClient();
$mollieApiKey = defined('MOLLIE_API_KEY') ? MOLLIE_API_KEY : null;
if (!$mollieApiKey) {
    error_log('Mollie API key not configured in config.php');
    http_response_code(500);
    exit;
}
$mollie->setApiKey($mollieApiKey);

if (!isset($_POST['id'])) {
    http_response_code(400);
    exit;
}

$payment = $mollie->payments->get($_POST["id"]);

$stmt = $pdo->prepare("SELECT id FROM orders WHERE mollie_payment_id = ?");
$stmt->execute([$payment->id]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    exit;
}

if ($payment->isPaid()) {
    $stmt = $pdo->prepare("UPDATE orders SET status = 'paid' WHERE id = ?");
    $stmt->execute([$order['id']]);
} elseif ($payment->isFailed() || $payment->isExpired()) {
    $stmt = $pdo->prepare("UPDATE orders SET status = 'failed' WHERE id = ?");
    $stmt->execute([$order['id']]);
}

http_response_code(200);
