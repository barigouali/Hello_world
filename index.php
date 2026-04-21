<?php
require 'config/orders.php'; 
$products = displayIndex(); // Only show products marked for homepage
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Motocycle Al Baraka</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous"/>  
<link rel="stylesheet" href="style.css" />
</head>
<body>
<!-- Header -->
<header class="header">
  <div class="header-content">
    <a href="index.php" class="navbar-brand d-flex align-items-center">
      <img src="photos/workPlace/logo.png" alt="Logo" width="200" height="100" class="me-2">
    </a>
    <div class="logo">
      <h1>Motocycle Al<br>Baraka</h1>
    </div>
    <div class="nav-links">
      <a href="products.php">PRODUIT</a>
      <a href="#contact">CONTACT</a>
      <div class="dropdown">
        <button>BRANDS</button>
        <div class="dropdown-content">
          <?php
          $brandList = ["DOCKER","SYM","REEF","ATLAS","PHOENIX","ITALO","ITALIKA"];
          foreach($brandList as $b){
              echo '<a href="products.php?brand='.urlencode($b).'">'.$b.'</a>';
          }
          ?>
        </div>
      </div>
      <a href="cart.php">Cart</a>
    </div>
  </div>
</header>

<!-- Hero section -->
<main class="hero-section" id="HOME">
  <h2 id="wlc">Bienvenue</h2>
  <section id="products-button" class="products-button">
    <a href="products.php">Nos produits</a>
  </section>
</main>

<!-- Brands Carousel -->
<section class="hero-brand-container">
  <div class="hero-brand">
    <button id="left-arrow" class="brand-arrow">&larr;</button>

    <!-- Logos injected by JS -->
    <div id="brand-container" class="brand-logos"></div>

    <button id="right-arrow" class="brand-arrow">&rarr;</button>
  </div>
</section>



<!-- Products Showcase -->
<section class="about">
  <h2 id="intro">Nos Meilleure produits :</h2>
  <div class="showcase">
    <?php if(!empty($products)): ?>
      <?php foreach($products as $p): ?>
      <div class="prd">
        <h3><?= htmlspecialchars($p->name) ?></h3>
        <a href="products.php?brand=<?= urlencode($p->brand) ?>">
          <img src="<?= htmlspecialchars($p->image) ?>" alt="<?= htmlspecialchars($p->name) ?>"/>
        </a>
      </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-center text-muted">Aucun produit disponible pour le moment.</p>
    <?php endif; ?>
  </div>
</section>

<!-- Footer -->
<footer class="footer" id="contact">
  <iframe id="maps" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3395.3026828576817!2d-8.055032124641212!3d31.68029233922396!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xdafeb0fdae464dd%3A0xa98ac01846b77ad2!2sMoto%20Al%20Baraka!5e0!3m2!1sen!2sma!4v1754681204348!5m2!1sen!2sma" loading="lazy"></iframe>
  <p>Contact us: albaraka@example.com | +212 661-117309</p>
  <div class="social-media">
    <a href="https://www.facebook.com/profile.php?id=100009440633465&locale=fr_FR" target="_blank">Facebook</a>
    <a href="https://www.instagram.com/moto_al_baraka/" target="_blank">Instagram</a>
  </div>
  <p>&copy; 2025 Motocycle Al Baraka</p>
        <a href="admin/login.php">LOGIN</a>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="script.js"></script>
</body>
</html>
    