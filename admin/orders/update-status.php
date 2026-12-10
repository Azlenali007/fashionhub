<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id'] ?? 0);
    $status = sanitize($_POST['status'] ?? '');
    if ($order_id && $status) {
        $pdo->prepare("UPDATE orders SET order_status = ? WHERE id = ?")->execute([$status, $order_id]);
    }
}
header("Location: index.php");
exit;
?>
