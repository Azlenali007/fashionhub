<?php
/**
 * Add to Cart Action
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    $session_id = session_id();
    $customer_id = $_SESSION['customer_id'] ?? null;

    if ($product_id > 0) {
        // Find or create cart
        if ($customer_id) {
            $stmt = $pdo->prepare("SELECT id FROM carts WHERE customer_id = ?");
            $stmt->execute([$customer_id]);
        } else {
            $stmt = $pdo->prepare("SELECT id FROM carts WHERE session_id = ?");
            $stmt->execute([$session_id]);
        }
        $cart = $stmt->fetch();

        if (!$cart) {
            $cart_stmt = $pdo->prepare("INSERT INTO carts (customer_id, session_id) VALUES (?, ?)");
            $cart_stmt->execute([$customer_id, $session_id]);
            $cart_id = $pdo->lastInsertId();
        } else {
            $cart_id = $cart['id'];
        }

        // Check if item exists in cart
        $item_stmt = $pdo->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?");
        $item_stmt->execute([$cart_id, $product_id]);
        $existing = $item_stmt->fetch();

        if ($existing) {
            $new_qty = $existing['quantity'] + $quantity;
            $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?")->execute([$new_qty, $existing['id']]);
        } else {
            $pdo->prepare("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, ?)")->execute([$cart_id, $product_id, $quantity]);
        }
    }
}

header("Location: " . BASE_URL . "/cart.php");
exit;
?>
