<?php
/**
 * Place Order Action (COD Only with Database Transactions)
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = sanitize($_POST['customer_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $pincode = sanitize($_POST['pincode'] ?? '');
    $order_notes = sanitize($_POST['order_notes'] ?? '');

    $session_id = session_id();
    $customer_id = $_SESSION['customer_id'] ?? null;

    if ($customer_id) {
        $cart_stmt = $pdo->prepare("SELECT id FROM carts WHERE customer_id = ?");
        $cart_stmt->execute([$customer_id]);
    } else {
        $cart_stmt = $pdo->prepare("SELECT id FROM carts WHERE session_id = ?");
        $cart_stmt->execute([$session_id]);
    }
    $cart = $cart_stmt->fetch();

    if (!$cart) {
        header("Location: ../cart.php");
        exit;
    }

    $items_stmt = $pdo->prepare("
        SELECT ci.*, p.id as prod_id, p.name, p.selling_price, p.buying_price 
        FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id 
        WHERE ci.cart_id = ?
    ");
    $items_stmt->execute([$cart['id']]);
    $cart_items = $items_stmt->fetchAll();

    if (empty($cart_items)) {
        header("Location: ../cart.php");
        exit;
    }

    $total_amount = 0;
    foreach ($cart_items as $item) {
        $total_amount += $item['selling_price'] * $item['quantity'];
    }

    $order_number = generate_order_number();

    try {
        $pdo->beginTransaction();

        $order_stmt = $pdo->prepare("
            INSERT INTO orders (order_number, customer_id, customer_name, phone, address, city, state, pincode, order_notes, total_amount, payment_method, order_status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'COD', 'Pending')
        ");
        $order_stmt->execute([$order_number, $customer_id, $customer_name, $phone, $address, $city, $state, $pincode, $order_notes, $total_amount]);
        $order_id = $pdo->lastInsertId();

        $item_stmt = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, product_name, price, buying_cost, quantity)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        foreach ($cart_items as $item) {
            $item_stmt->execute([$order_id, $item['prod_id'], $item['name'], $item['selling_price'], $item['buying_price'], $item['quantity']]);
        }

        // Clear cart
        $pdo->prepare("DELETE FROM cart_items WHERE cart_id = ?")->execute([$cart['id']]);

        $pdo->commit();

        header("Location: ../order-success.php?order_number=" . $order_number);
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Order placement failed: " . $e->getMessage());
    }
}
?>
