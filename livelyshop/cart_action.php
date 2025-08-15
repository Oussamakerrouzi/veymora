<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

$action = isset($_POST['action']) ? (string)$_POST['action'] : '';
$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? max(0, (int)$_POST['quantity']) : 0;

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function respond($success, $message = '', $extra = []) {
    global $isAjax;
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(array_merge(['success' => (bool)$success, 'message' => $message, 'cartCount' => get_cart_count()], $extra));
        exit;
    } else {
        $dest = 'cart.php';
        if (!$success) {
            $dest .= '?error=' . urlencode($message);
        }
        header('Location: ' . $dest);
        exit;
    }
}

switch ($action) {
    case 'add':
        if ($productId <= 0) {
            respond(false, 'Invalid product.');
        }
        $product = fetch_product_by_id($productId);
        if (!$product) {
            respond(false, 'Product not found.');
        }
        $addQty = max(1, $quantity ?: 1);
        if (!isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] = 0;
        }
        $_SESSION['cart'][$productId] += $addQty;
        respond(true, 'Added to cart.');
        break;

    case 'update':
        if ($productId <= 0) {
            respond(false, 'Invalid product.');
        }
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
            respond(true, 'Removed from cart.');
        } else {
            $_SESSION['cart'][$productId] = $quantity;
            respond(true, 'Quantity updated.');
        }
        break;

    case 'remove':
        if ($productId <= 0) {
            respond(false, 'Invalid product.');
        }
        unset($_SESSION['cart'][$productId]);
        respond(true, 'Removed from cart.');
        break;

    case 'clear':
        $_SESSION['cart'] = [];
        respond(true, 'Cart cleared.');
        break;

    default:
        respond(false, 'Unknown action.');
}