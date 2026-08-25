<?php
require_once __DIR__ . '/../lang/config.php';

// CSRF Protection - Initialize session and generate token for all forms
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Language names for display
$language_names = [
    'en' => 'English',
    'nl' => 'Nederlands',
];
$current_lang = get_current_language();
$supported_langs = get_supported_languages();
?>

<nav class="navbar">
    <div class="nav-container">
        <a href="/index.php#top" class="nav-logo">
            <img src="/assets/images/onatrack_logo_cyan.png" alt="OnaTrack Logo">
        </a>

        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <ul class="nav-menu" id="navMenu">
            <li><a href="/index.php#product"><?= __('nav_product') ?></a></li>
            <li><a href="/index.php#app"><?= __('nav_app') ?></a></li>
            <li><a href="/index.php#performance"><?= __('nav_performance') ?></a></li>
            <li><a href="/index.php#data"><?= __('nav_data') ?></a></li>
            <li><a href="/index.php#faq"><?= __('nav_faq') ?></a></li>
            <li><a href="/index.php#interestForm" class="nav-cta"><?= __('nav_register_interest') ?></a></li>

            <li>
                <a href="/shop/cart.php" class="nav-cart-button">
                    &#128722;
                    <?php if (!empty($_SESSION['cart'])): ?>
                        <span class="cart-count">
                            <?= array_sum(array_column($_SESSION['cart'], 'qty')) ?>
                        </span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Language Selector -->
            <li class="nav-lang">
                <div class="lang-selector">
                    <?php foreach (get_supported_languages() as $lang_code): ?>
                        <a href="?lang=<?= $lang_code ?>"
                           class="lang-option <?= get_current_language() === $lang_code ? 'active' : '' ?>"
                           title="<?= htmlspecialchars($language_names[$lang_code] ?? $lang_code) ?>">
                            <?= htmlspecialchars(strtoupper($lang_code)) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </li>
        </ul>
    </div>
</nav>
