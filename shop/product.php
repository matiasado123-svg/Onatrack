<?php


require 'db.php';


if (session_status() === PHP_SESSION_NONE) {


    session_start();


}





// Include language config


require_once __DIR__ . '/../lang/config.php';





// Use prepared statement to prevent SQL injection
$stmt = $pdo->prepare("SELECT * FROM products WHERE active = 1 LIMIT 1");
$stmt->execute();


$product = $stmt->fetch();


?>





<!DOCTYPE html>


<html lang="<?= get_current_language() ?>">


<head>


    <meta charset="UTF-8">


    <title><?= htmlspecialchars($product['name']) ?> – OnaTrack</title>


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





    <?php if (!empty($product['image'])): ?>


        <div class="product-image-block">


            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">


        </div>


    <?php endif; ?>





    <h1 class="page-title"><?= htmlspecialchars($product['name']) ?></h1>





    <p class="page-text">


      <?= nl2br(htmlspecialchars($product['description'])) ?>


    </p>





    <p class="product-price">


      &euro;<?= number_format($product['price'], 2, ',', '.') ?>


    </p>





    <div class="shop-actions">


      <a class="shop-button" href="add-to-cart.php?id=<?= $product['id'] ?>"><?= __('add_to_cart') ?></a>


      <a class="shop-button" href="cart.php"><?= __('cart') ?></a>


    </div>





  </div>





  <div class="whats-included">


      <h2><?= __('whats_included') ?></h2>


      <ul>


          <li>Onatrack GPS Datalogger</li>


          <li>USB-C charging cable</li>


          <li>Mounting plate + adhesive</li>


          <li>Quick start guide</li>


          <li>1-year warranty</li>


      </ul>


  </div>





  <div class="tech-specs">


      <h2><?= __('tech_specs') ?></h2>


      <table>


          <tr><td><?= __('logging_rate') ?></td><td>25 Hz</td></tr>


          <tr><td><?= __('battery_life') ?></td><td>20 hours</td></tr>


          <tr><td><?= __('charging') ?></td><td>USB C (no fast charge)</td></tr>


          <tr><td><?= __('connectivity') ?></td><td>WiFi/BLE</td></tr>


      </table>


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


