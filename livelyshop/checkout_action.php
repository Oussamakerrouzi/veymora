<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    header('Location: checkout.php');
    exit;
}

$userId = isset($_SESSION['user_id']) ? (string)$_SESSION['user_id'] : 'guest';

$connection = get_db_connection();
$connection->begin_transaction();

try {
    $insert = $connection->prepare('INSERT INTO orders (product_id, quantity, user_id, timestamp) VALUES (?, ?, ?, NOW())');

    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $productId = (int)$productId;
        $quantity = (int)$quantity;
        if ($quantity <= 0) continue;
        // Validate product exists
        $product = fetch_product_by_id($productId);
        if (!$product) continue;

        $insert->bind_param('iis', $productId, $quantity, $userId);
        $insert->execute();
    }

    $insert->close();
    $connection->commit();

    // Clear cart after successful order
    $_SESSION['cart'] = [];

    header('Location: checkout.php?success=1');
    exit;
} catch (Throwable $e) {
    $connection->rollback();
    header('Location: checkout.php?error=' . urlencode('Order failed. Please try again.'));
    exit;
} finally {
    $connection->close();
}