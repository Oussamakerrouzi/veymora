<?php
declare(strict_types=1);

$pageTitle = 'Your Cart — LivelyShop';
require_once __DIR__ . '/header.php';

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
<h2 class="section-title">Your Shopping Cart</h2>
<div class="cart">
  <?php if (empty($items)): ?>
    <p>Your cart is empty. <a href="index.php">Continue shopping</a>.</p>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Total</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td class="flex gap-2" style="align-items:center">
              <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width:64px;height:64px;object-fit:cover;border-radius:10px;">
              <div>
                <div style="font-weight:700;"><?php echo htmlspecialchars($item['name']); ?></div>
                <div style="color:#9aa0c6; font-size:12px;">Category: <?php echo htmlspecialchars($item['category']); ?></div>
              </div>
            </td>
            <td>$<?php echo number_format($item['price'], 2); ?></td>
            <td>
              <form action="cart_action.php" method="POST" class="flex gap-2">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="product_id" value="<?php echo (int)$item['id']; ?>">
                <input class="quantity-input" type="number" name="quantity" min="0" step="1" value="<?php echo (int)$item['qty']; ?>">
                <button class="btn btn--ghost" type="submit">Update</button>
              </form>
            </td>
            <td>$<?php echo number_format($item['line_total'], 2); ?></td>
            <td>
              <form action="cart_action.php" method="POST">
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="product_id" value="<?php echo (int)$item['id']; ?>">
                <button class="btn btn--ghost" type="submit">Remove</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="cart-summary">
      <form action="cart_action.php" method="POST">
        <input type="hidden" name="action" value="clear">
        <button class="btn btn--ghost" type="submit">Clear Cart</button>
      </form>
      <div>
        <strong>Grand Total:</strong> $<?php echo number_format($total, 2); ?>
      </div>
    </div>

    <div class="mt-4">
      <a class="btn btn--primary" href="checkout.php">Proceed to Checkout →</a>
    </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>