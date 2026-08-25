<?php
// Webshop temporarily disabled
header('Location: /index.php');
exit;


require 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include language config
require_once __DIR__ . '/../lang/config.php';

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    // Empty cart fallback
    ?>
    <!DOCTYPE html>
    <html lang="<?= get_current_language() ?>">
    <head>
        <meta charset="UTF-8">
        <title><?= __('checkout') ?> – OnaTrack</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="/css/style.css?v=3">
    </head>
    <body id="top">

    <?php include 'header.php'; ?>

    <main>
    <section class="page-section">
        <div class="page-section-content">
            <h1 class="page-title"><?= __('cart_empty') ?></h1>
            <a class="shop-button" href="product.php"><?= __('back_to_product') ?></a>
        </div>
    </section>
    </main>

    <?php include 'footer.php'; ?>
    <script>
// Hamburger menu functionality
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('navMenu');

if (hamburger && navMenu) {
  hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
  });

  // Close menu when clicking on a link
  const navLinks = document.querySelectorAll('.nav-menu a');
  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      hamburger.classList.remove('active');
      navMenu.classList.remove('active');
    });
  });

  // Close menu when clicking outside
  document.addEventListener('click', (e) => {
    if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
      hamburger.classList.remove('active');
      navMenu.classList.remove('active');
    }
  });
}
</script>
    </body>
    </html>
    <?php
    exit;
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
?>

<!DOCTYPE html>
<html lang="<?= get_current_language() ?>">
<head>
    <meta charset="UTF-8">
    <title><?= __('checkout') ?> – OnaTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/css/style.css?v=3">
</head>
<body id="top">

<?php include 'header.php'; ?>

<main>
<section class="page-section checkout-page">
  <div class="page-section-content">

    <form action="create-payment.php" method="post" class="checkout-box">

        <h2 class="checkout-title"><?= __('checkout_title') ?></h2>

        <div class="checkout-fields">
            <label><?= __('email') ?></label>
            <input type="email" name="email" required>

            <label><?= __('full_name') ?></label>
            <input type="text" name="fullname" required>

            <label><?= __('address') ?></label>
            <input type="text" name="address" required>

            <label><?= __('city') ?></label>
            <input type="text" name="city" required>

            <label><?= __('postal_code') ?></label>
            <input type="text" name="postal" required>

            <label><?= __('country') ?></label>
            <select name="country" required>
                <option value=""><?= __('select_country') ?></option>
                <option value="Belgium"><?= __('Belgium') ?></option>
                <option value="Netherlands"><?= __('Netherlands') ?></option>
                <option value="France"><?= __('France') ?></option>
            </select>
        </div>

        <div class="checkout-summary">
            <h3><?= __('order_summary') ?></h3>

            <?php foreach ($cart as $item): ?>
                <div class="summary-item">
                    <span><?= htmlspecialchars(($item['qty'] > 1 ? $item['qty'] . ' x ' : '') . $item['name']) ?></span>
                    <span>&euro;<?= number_format($item['price'] * $item['qty'], 2, ',', '.') ?></span>
                </div>
            <?php endforeach; ?>

            <div class="summary-total">
                <span><?= __('total') ?>:</span>
                <span>&euro;<?= number_format($total, 2, ',', '.') ?></span>
            </div>
        </div>

        <button class="checkout-pay-btn" type="submit">
            <?= __('complete_payment') ?>
        </button>

    </form>

  </div>
</section>
</main>

<?php include 'footer.php'; ?>

<script>
// Hamburger menu functionality
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('navMenu');

if (hamburger && navMenu) {
  hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
  });

  // Close menu when clicking on a link
  const navLinks = document.querySelectorAll('.nav-menu a');
  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      hamburger.classList.remove('active');
      navMenu.classList.remove('active');
    });
  });

  // Close menu when clicking outside
  document.addEventListener('click', (e) => {
    if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
      hamburger.classList.remove('active');
      navMenu.classList.remove('active');
    }
  });
}
</script>

</body>
</html>
