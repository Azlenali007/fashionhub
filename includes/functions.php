<?php
/**
 * FashionHub Helper Functions
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/constants.php';

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function format_price($amount) {
    return CURRENCY . number_format($amount, 2);
}

function calculate_gross_margin($selling_price, $buying_price) {
    $margin = $selling_price - $buying_price;
    $percentage = $selling_price > 0 ? ($margin / $selling_price) * 100 : 0;
    return [
        'margin' => $margin,
        'percentage' => round($percentage, 2)
    ];
}

function generate_order_number() {
    return 'FH-' . mt_rand(100000, 999999);
}

function get_cart_count() {
    global $pdo;
    $session_id = session_id();
    $customer_id = $_SESSION['customer_id'] ?? null;

    if ($customer_id) {
        $stmt = $pdo->prepare("SELECT SUM(ci.quantity) as total FROM cart_items ci JOIN carts c ON ci.cart_id = c.id WHERE c.customer_id = ?");
        $stmt->execute([$customer_id]);
    } else {
        $stmt = $pdo->prepare("SELECT SUM(ci.quantity) as total FROM cart_items ci JOIN carts c ON ci.cart_id = c.id WHERE c.session_id = ?");
        $stmt->execute([$session_id]);
    }
    $res = $stmt->fetch();
    return $res['total'] ?? 0;
}
?>
