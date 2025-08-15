<?php
declare(strict_types=1);

$pageTitle = 'LivelyShop — Fresh Picks';
require_once __DIR__ . '/header.php';

$products = fetch_products(6);
?>
<section class="hero fade-in">
  <h1 class="hero__title">Colorful deals. Happy carts.</h1>
  <p class="hero__subtitle">Discover vibrant products and enjoy a lively shopping experience.</p>
  <a href="#products" class="btn btn--primary">Shop New Arrivals →</a>
</section>

<h2 id="products" class="section-title">Featured Products</h2>
<div class="product-grid">
  <?php foreach ($products as $p): ?>
    <article class="product-card fade-in" style="animation-delay: <?php echo ($p['id'] % 6) * 40; ?>ms">
      <div class="product-card__image">
        <img src="<?php echo htmlspecialchars($p['image_url']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
        <span class="product-card__category"><?php echo htmlspecialchars($p['category']); ?></span>
      </div>
      <div class="product-card__info">
        <h3 class="product-card__name"><?php echo htmlspecialchars($p['name']); ?></h3>
        <div class="flex justify-between">
          <span class="product-card__price">$<?php echo number_format((float)$p['price'], 2); ?></span>
        </div>
        <div class="product-card__actions">
          <button class="btn btn--primary btn-add-to-cart" data-product-id="<?php echo (int)$p['id']; ?>">Add to Cart</button>
          <button class="btn btn--ghost btn-wishlist"
                  data-product-id="<?php echo (int)$p['id']; ?>"
                  data-name="<?php echo htmlspecialchars($p['name']); ?>"
                  data-price="<?php echo number_format((float)$p['price'], 2, '.', ''); ?>"
                  data-image="<?php echo htmlspecialchars($p['image_url']); ?>">♡ Wishlist</button>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>