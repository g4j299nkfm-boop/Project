<?php
require "includes/backend.php";
include "catalogue.php";
$user = current_user();
$publicUser = null;
if ($user) { $publicUser = array("name"=>$user["name"],"email"=>$user["email"],"role"=>$user["role"]); }
// JSON encoding is required by the unchanged JavaScript UI.
$catalogueJSON = json_encode($catalogue, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE);
if ($catalogueJSON == false) { $catalogueJSON = "[]"; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0b0f14">
  <meta name="description" content="VELOR — practical tech, made easier. Browse electronics, find your match, build your setup and compare products side by side.">
  <title>VELOR — Tech made easier</title>
  <link rel="icon" href="assets/logos/velor-mark.svg" type="image/svg+xml">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet" href="css/styles.css?v=100">
<link rel="stylesheet" href="css/home.css?v=100">
<link rel="stylesheet" href="css/footer.css?v=100">
<link rel="stylesheet" href="css/shop.css?v=100">
<link rel="stylesheet" href="css/product.css?v=100">
<link rel="stylesheet" href="css/setup.css?v=100">
<link rel="stylesheet" href="css/techmatch.css?v=100">
<link rel="stylesheet" href="css/battle.css?v=100">
<link rel="stylesheet" href="css/about.css?v=100">
<link rel="stylesheet" href="css/auth.css?v=100">
<link rel="stylesheet" href="css/admin.css?=100">
<link rel="stylesheet" href="css/account.css?=100">

















  <script>const PRODUCTS = <?php echo $catalogueJSON; ?>; const SERVER_USER = <?php echo json_encode($publicUser, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>; const CSRF = <?php echo json_encode(token()); ?>;</script>
 <script src="js/app.js?v=100" defer></script>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header">
    <div class="wrap header-inner">
      <a class="brand" href="#home" data-route="home" aria-label="VELOR — back to home">
        <img src="assets/logos/velor-logo-white.svg" alt="VELOR" width="150" height="30">
      </a>

      <button class="icon-button menu-toggle" id="menuToggle" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mainNav">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>

     <nav class="main-nav d-lg-flex gap-3" id="mainNav">
    <a class="nav-link" href="#home" data-route="home">Home</a>
    <a class="nav-link" href="#shop" data-route="shop">Shop</a>
    <a class="nav-link" href="#techmatch" data-route="techmatch">TechMatch</a>
    <a class="nav-link" href="#setup" data-route="setup">Build Your Setup</a>
    <a class="nav-link" href="#battle" data-route="battle">Tech Battle</a>
    <a class="nav-link" href="#about" data-route="about">About Us</a>
</nav>

      <div class="header-actions">
        <button class="icon-button" data-route="account" aria-label="Open your account">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4.5 20c.6-4 3.1-6 7.5-6s6.9 2 7.5 6"/></svg>
        </button>
        <button class="icon-button cart-button" data-route="cart" aria-label="Open shopping cart">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.7a2 2 0 0 0 1.9-1.5L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
          <span class="cart-count" id="cartCount" aria-hidden="true">0</span>
          <span class="sr-only" id="cartCountLabel">0 items in cart</span>
        </button>
      </div>
    </div>
  </header>

  <?php if (!$usingDatabase): ?>
    <div class="wrap" role="alert" style="padding:12px 16px;margin-top:14px;border:1px solid #b98b44;border-radius:8px;background:#3b2a14;color:#ffe1aa;">
      MySQL data is unavailable. Check the database connection and import.
      <?php echo htmlspecialchars($db_error, ENT_QUOTES, 'UTF-8'); ?>
      Check <code>db.php</code> and import <code>Velora.sql</code> into the correct database.
    </div>
  <?php endif; ?>
  <main id="main" class="wrap page-shell" tabindex="-1"></main>

  <footer class="site-footer">
    <div class="wrap footer-grid">
      <div class="footer-brand">
        <img src="assets/logos/velor-logo-white.svg" alt="VELOR" width="130" height="26">
        <p>Good tech. Clear choices. Better everyday setups.</p>
      </div>
      <nav aria-label="Footer — explore">
        <strong>Explore</strong>
        <a href="#shop" data-route="shop">Shop</a>
        <a href="#techmatch" data-route="techmatch">TechMatch</a>
        <a href="#setup" data-route="setup">Build Your Setup</a>
        <a href="#battle" data-route="battle">Tech Battle</a>
      </nav>
      <nav aria-label="Footer — help">
        <strong>Help</strong>
        <a href="#about" data-route="about">About VELOR</a>
        <a href="#account" data-route="account">My account</a>
        <a href="#orders" data-route="orders">My orders</a>
        <a href="#admin" data-route="admin">Admin dashboard</a>
      </nav>
      <div>
        <strong>Stay in the loop</strong>
        <p>Picks and practical tech tips, once in a while.</p>
        <form id="newsletterForm" class="newsletter">
          <label class="sr-only" for="newsletterEmail">Email address</label>
          <input id="newsletterEmail" type="email" placeholder="you@example.com" required>
          <button class="button button-small" type="submit">Join</button>
        </form>
      </div>
    </div>
    <div class="wrap footer-bottom">
      <span>© <span id="year"></span> VELOR · Student project</span>
      <span>Prices in EGP · Demo only — no real purchases or payments</span>
    </div>
  </footer>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>
