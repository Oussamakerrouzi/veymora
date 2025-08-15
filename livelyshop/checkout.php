<?php
declare(strict_types=1);

$pageTitle = 'Checkout — LivelyShop';
require_once __DIR__ . '/header.php';

$success = isset($_GET['success']) && $_GET['success'] === '1';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$items = [];
$total = 0.0;
foreach ($_SESSION['cart'] as $pid => $qty) {
    $pid = (int)$pid;
    $qty = (int)$qty;
    if ($qty <= 0) continue;
    $product = fetch_product_by_id($pid);
    if (!$product) continue;
    $lineTotal = (float)$product['price'] * $qty;
    $items[] = [
        'id' => $pid,
        'name' => $product['name'],
        'category' => $product['category'],
        'price' => (float)$product['price'],
        'image_url' => $product['image_url'],
        'qty' => $qty,
        'line_total' => $lineTotal,
    ];
    $total += $lineTotal;
}
?>
<h2 class="section-title">Checkout</h2>
<?php if ($success): ?>
  <p class="mt-3" style="color: #2ecc71; font-weight: 700;">Order placed successfully! 🎉 Your cart has been cleared.</p>
  <p><a href="index.php">Continue shopping</a></p>
<?php endif; ?>

<?php if (empty($items) && !$success): ?>
  <p>Your cart is empty. <a href="index.php">Add some products</a> first.</p>
<?php elseif (!$success): ?>
  <table class="table">
    <thead>
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $item): ?>
        <tr>
          <td class="flex gap-2" style="align-items:center">
            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width:56px;height:56px;object-fit:cover;border-radius:10px;">
            <div>
              <div style="font-weight:700;"><?php echo htmlspecialchars($item['name']); ?></div>
              <div style="color:#9aa0c6; font-size:12px;">Category: <?php echo htmlspecialchars($item['category']); ?></div>
            </div>
          </td>
          <td>$<?php echo number_format($item['price'], 2); ?></td>
          <td><?php echo (int)$item['qty']; ?></td>
          <td>$<?php echo number_format($item['line_total'], 2); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="cart-summary">
    <div></div>
    <div>
      <strong>Grand Total:</strong> $<?php echo number_format($total, 2); ?>
    </div>
  </div>

  <form class="mt-4" action="checkout_action.php" method="POST">
    <button class="btn btn--primary" type="submit">Place Order</button>
  </form>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>