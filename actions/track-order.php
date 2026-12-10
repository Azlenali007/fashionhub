<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
$order_number = $_POST['order_number'] ?? '';
header("Location: ../track-order.php?order_number=" . urlencode($order_number));
exit;
?>
