<?php
declare(strict_types=1);

// Database connection and data helpers
// Update credentials if your XAMPP MySQL settings differ
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'livelyshop_db';

/**
 * Create and return a new MySQLi connection with utf8mb4 charset.
 */
function get_db_connection(): mysqli {
    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($connection->connect_error) {
        die('Database connection failed: ' . htmlspecialchars($connection->connect_error));
    }
    $connection->set_charset('utf8mb4');
    return $connection;
}

/**
 * Fetch a list of products.
 *
 * @param int $limit Number of products to fetch.
 * @return array<int, array<string, mixed>>
 */
function fetch_products(int $limit = 6): array {
    $connection = get_db_connection();
    $sql = 'SELECT id, name, category, price, image_url FROM products ORDER BY id ASC LIMIT ?';
    $statement = $connection->prepare($sql);
    $statement->bind_param('i', $limit);
    $statement->execute();
    $result = $statement->get_result();

    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    $statement->close();
    $connection->close();

    return $products;
}

/**
 * Fetch a single product by its identifier.
 *
 * @param int $productId The product identifier.
 * @return array<string, mixed>|null
 */
function fetch_product_by_id(int $productId): ?array {
    $connection = get_db_connection();
    $sql = 'SELECT id, name, category, price, image_url FROM products WHERE id = ? LIMIT 1';
    $statement = $connection->prepare($sql);
    $statement->bind_param('i', $productId);
    $statement->execute();
    $result = $statement->get_result();

    $product = $result->fetch_assoc() ?: null;

    $statement->close();
    $connection->close();

    return $product;
}

/**
 * Compute the total quantity of items stored in the session cart.
 *
 * @return int
 */
function get_cart_count(): int {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        return 0;
    }

    $count = 0;
    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $count += max(0, (int)$quantity);
    }
    return $count;
}