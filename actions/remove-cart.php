<?php
/**
 * Remove Cart Item Action
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart_item_id = intval($_POST['cart_item_id'] ?? 0);
    if ($cart_item_id > 0) {
        $pdo->prepare("DELETE FROM cart_items WHERE id = ?")->execute([$cart_item_id]);
    }
}

header("Location: " . BASE_URL . "/cart.php");
exit;
?>
