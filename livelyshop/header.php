<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 'guest_' . bin2hex(random_bytes(4));
}

$pageTitle = isset($pageTitle) ? $pageTitle : 'LivelyShop - Colorful Mini Store';
$cartCount = get_cart_count();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body class="page">
  <div class="page__progress"></div>
  <header class="site-header">
    <div class="container header__content">
      <a class="brand" href="index.php"><span class="brand__logo">🛍️</span> <span class="brand__name">LivelyShop</span></a>
      <nav class="nav">
        <a class="nav__link" href="index.php">Home</a>
        <a class="nav__link" href="#" id="wishlistOpen">Wishlist <span class="badge" id="wishlistCount">0</span></a>
        <a class="nav__link" href="cart.php">Cart <span class="badge" id="cartCount"><?php echo (int)$cartCount; ?></span></a>
        <a class="nav__cta" href="checkout.php">Checkout</a>
      </nav>
    </div>
  </header>
  <main class="site-main container fade-in">
    <div id="toast" class="toast" aria-live="polite" aria-atomic="true"></div>
    <div id="wishlistPanel" class="wishlist-panel" aria-hidden="true">
      <div class="wishlist-panel__header">
        <h3>Wishlist</h3>
        <button id="wishlistClose" class="icon-button" aria-label="Close wishlist">✖</button>
      </div>
      <div id="wishlistItems" class="wishlist-panel__items"></div>
    </div>
    <div id="overlay" class="overlay"></div>