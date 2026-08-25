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
$total = 0;

foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
?>
<!DOCTYPE html>
<html lang="<?= get_current_language() ?>">
<head>
    <meta charset="UTF-8">
    <title>OnaTrack – <?= __('your_cart') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="/css/style.css?v=3">
    <script>
    function updateQty(id, change) {
        const input = document.getElementById('qty-' + id);
        let qty = parseInt(input.value) + change;
        if (qty < 1) qty = 1;
        input.value = qty;
        input.form.submit();
        
        // Disable minus button if qty is 1
        const minusBtn = document.getElementById('minus-' + id);
        if (minusBtn) {
            minusBtn.disabled = qty <= 1;
        }
    }
    
    function updateQtyFromInput(id) {
        const input = document.getElementById('qty-' + id);
        let qty = parseInt(input.value);
        if (isNaN(qty) || qty < 1) qty = 1;
        input.value = qty;
        
        // Disable minus button if qty is 1
        const minusBtn = document.getElementById('minus-' + id);
        if (minusBtn) {
            minusBtn.disabled = qty <= 1;
        }
        
        input.form.submit();
    }
    </script>
</head>
<body id="top">

<?php include 'header.php'; ?>

<main>
<section class="page-section cart-page">
    <div class="page-section-content">
    <div class="cart-container">

        <?php if (empty($cart)): ?>

            <p class="cart-total"><?= __('cart_empty') ?></p>

            <div class="cart-actions">
                <a class="shop-button" href="product.php"><?= __('back_to_product') ?></a>
            </div>

        <?php else: ?>

            <table class="shop-table">
                <thead>
                    <tr>
                        <th colspan="5" class="cart-box-title"><?= __('your_cart') ?></th>
                    </tr>
                    <tr>
                        <th class="left"><?= __('product') ?></th>
                        <th class="left"><?= __('price') ?></th>
                        <th class="left"><?= __('quantity') ?></th>
                        <th class="left"><?= __('total') ?></th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($cart as $item): ?>
                        <tr>
                            <td data-label="<?= __('product') ?>"><?= htmlspecialchars($item['name']) ?></td>
                            <td data-label="<?= __('price') ?>">&euro;<?= number_format($item['price'], 2, ',', '.') ?></td>

                            <td data-label="<?= __('quantity') ?>">
                                <form action="update-qty.php" method="post">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <div class="qty-container">
                                        <button type="button" class="qty-btn" id="minus-<?= $item['id'] ?>" onclick="updateQty(<?= $item['id'] ?>, -1)" <?= $item['qty'] <= 1 ? 'disabled' : '' ?>>-</button>
                                        <input type="text" class="qty-input" name="qty" value="<?= $item['qty'] ?>" id="qty-<?= $item['id'] ?>" onchange="updateQtyFromInput(<?= $item['id'] ?>)">
                                        <button type="button" class="qty-btn" onclick="updateQty(<?= $item['id'] ?>, 1)">+</button>
                                    </div>
                                </form>
                            </td>

                            <td data-label="<?= __('total') ?>">&euro;<?= number_format($item['price'] * $item['qty'], 2, ',', '.') ?></td>

                            <td>
                                <a class="remove-btn" href="remove-from-cart.php?id=<?= $item['id'] ?>"><?= __('remove') ?></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="5" class="checkout-row">
                            <a class="checkout-inside-btn" href="checkout.php"><?= __('proceed_to_checkout') ?></a>
                        </td>
                    </tr>
                </tfoot>

            </table>

        <?php endif; ?>

    </div> <!-- cart-container -->
    </div> <!-- page-section-content -->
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
