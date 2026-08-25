<?php
require 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include language config
require_once __DIR__ . '/../lang/config.php';

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="<?= get_current_language() ?>">
<head>
    <meta charset="UTF-8">
    <title><?= __('payment_success') ?> – OnaTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/style.css?v=3">
</head>
<body id="top">

<?php include 'header.php'; ?>

<main>
<section class="page-section">
    <div class="page-section-content">

        <h1 class="page-title" style="color:#22d3ee;"><?= __('thank_you') ?></h1>

        <?php if ($order && $order['status'] === 'paid'): ?>

            <p class="page-text">
                <?= __('thank_you') ?> <strong>#<?= $order['id'] ?></strong> <?= strtolower(__('order_confirmed')) ?>.
            </p>

            <div style="font-size:4rem; margin:2rem 0; color:#22d3ee;">
                &#10004;
            </div>

        <?php elseif ($order): ?>

            <p class="page-text">
                <?= __('order') ?> <strong>#<?= $order['id'] ?></strong> <?= __('is_being_processed') ?><br>
                <?= __('payment_confirmation_may_take_moment') ?>
            </p>

        <?php else: ?>

            <p class="page-text">
                <?= __('order_not_found') ?>
                <?= __('order_error_contact_support') ?>
            </p>

        <?php endif; ?>

        <div class="shop-actions" style="margin-top:3rem;">
            <a class="shop-button" href="/index.php"><?= __('back_to_home') ?></a>
            <a class="shop-button" href="/shop/product.php"><?= __('view_product') ?></a>
        </div>

    </div>
</section>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
