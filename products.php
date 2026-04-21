<?php

require("config/orders.php");
session_start();
$products = display();
$brandList = ["DOCKER","SYM","REEF","ATLAS","PHOENIX"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Motocycle Al Baraka</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
a { text-decoration: none; color: white; }
a:hover { color: #ffc107; text-decoration: underline; }
.card-img-top { height: 200px; object-fit: contain; background: #f8f9fa; }
</style>
</head>
<body>

<!-- Navbar -->
<header class="navbar navbar-dark bg-dark shadow-sm">
  <div class="container d-flex justify-content-between">
    <a href="index.php" class="navbar-brand d-flex align-items-center">
      <img src="photos/workPlace/logo.png" alt="Logo" width="200" height="100" class="me-2">
      <strong>Motocycle Al Baraka</strong>
    </a>
    <nav class="navbar-nav flex-row">
      <a class="nav-link px-2" href="index.php">Home</a>
      <a class="nav-link px-2" href="#contact">Contact</a>
      <a class="nav-link px-2" href="admin/login.php">Login</a>
    </nav>
  </div>
</header>

<!-- Filters + Products -->
<main class="album py-5 bg-light">
  <div class="container">
    <div class="row">
      <!-- Sidebar Filters -->
      <div class="col-md-3">
        <div class="card mb-3 p-2">
          <h5>Filter by Brand</h5>
          <form method="get">
            <select name="brand" class="form-select mb-2">
              <option value="">All Brands</option>
              <?php foreach($brandList as $b): ?>
                <option value="<?= $b ?>" <?= (isset($_GET['brand']) && $_GET['brand']==$b)?"selected":"" ?>><?= $b ?></option>
              <?php endforeach; ?>
            </select>
            <h5>Max Price (MAD)</h5>
            <input type="number" name="max_price" class="form-control mb-2" value="<?= $_GET['max_price'] ?? '' ?>" placeholder="No limit">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
          </form>
        </div>
      </div>

      <!-- Products Grid -->
      <div class="col-md-9">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
          <?php
          $filtered = $products;
          if (isset($_GET['brand']) && $_GET['brand'] != '') {
              $filtered = array_filter($filtered, fn($p)=>strcasecmp($p->brand, $_GET['brand'])==0);
          }
          if (isset($_GET['max_price']) && $_GET['max_price'] != '') {
              $max = (float)$_GET['max_price'];
              $filtered = array_filter($filtered, fn($p)=>$p->price <= $max);
          }

          if(!empty($filtered)):
            foreach($filtered as $product):
          ?>
          <div class="col">
            <div class="card shadow-sm">
              <img src="<?= htmlspecialchars($product->image) ?>" class="card-img-top" alt="<?= htmlspecialchars($product->name) ?>">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?= htmlspecialchars($product->name) ?></h5>
                <p class="card-text"><?= mb_substr($product->description, 0, 60) ?>...</p>
                <p class="card-text"><strong><?= htmlspecialchars($product->price) ?> MAD</strong></p>

                <!-- Add to cart -->
                <form method="post" action="cart.php" class="mt-auto">
                  <input type="hidden" name="id" value="<?= $product->id ?>">
                  <input type="hidden" name="name" value="<?= htmlspecialchars($product->name) ?>">
                  <input type="hidden" name="price" value="<?= htmlspecialchars($product->price) ?>">
                  <input type="number" name="quantity" value="1" min="1" class="form-control mb-2">
                  <button type="submit" name="add_to_cart" class="btn btn-primary w-100">Add to Cart</button>
                </form>

                <!-- Direct WhatsApp order -->
                <?php
                $wa_number = "212661117309"; // WhatsApp number
                $wa_text = "Hello! I want to order:\n";
                $wa_text .= $product->name . " x 1\n";
                $wa_text .= "Price: " . $product->price . " MAD";
                $wa_link = "https://wa.me/$wa_number?text=" . urlencode($wa_text);
                ?>
                <a href="<?= $wa_link ?>" target="_blank" class="btn btn-success mt-2 w-100">Order on WhatsApp</a>

              </div>
            </div>
          </div>
          <?php
            endforeach;
          else:
          ?>
          <p class="text-center text-muted">Aucun produit disponible pour ces filtres.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Footer -->
<footer class="footer" id="contact">
  <iframe id="maps" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3395.3026828576817!2d-8.055032124641212!3d31.68029233922396!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xdafeb0fdae464dd%3A0xa98ac01846b77ad2!2sMoto%20Al%20Baraka!5e0!3m2!1sen!2sma!4v1754681204348!5m2!1sen!2sma" loading="lazy"></iframe>
  <p>Contact us: albaraka@example.com | +212 661-117309</p>
  <div class="social-media">
    <a href="https://www.facebook.com/profile.php?id=100009440633465&locale=fr_FR" target="_blank">Facebook</a>
    <a href="https://www.instagram.com/moto_al_baraka/" target="_blank">Instagram</a>
  </div>
  <p>&copy; 2025 Motocycle Al Baraka</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
