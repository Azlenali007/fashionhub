<?php
$page_title = "Order Details - FashionHub";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();
$items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items->execute([$id]);
$order_items = $items->fetchAll();
?>
<div class="flex-grow flex flex-col">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <div class="p-8 max-w-3xl">
        <h1 class="text-3xl font-bold mb-6">Order #<?php echo htmlspecialchars($order['order_number'] ?? ''); ?></h1>
        <div class="bg-gray-900 p-8 rounded-3xl border border-gray-800 space-y-4">
            <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['customer_name'] ?? ''); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone'] ?? ''); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars(($order['address'] ?? '') . ', ' . ($order['city'] ?? '') . ' - ' . ($order['pincode'] ?? '')); ?></p>
            <p><strong>Total Amount:</strong> <?php echo format_price($order['total_amount'] ?? 0); ?></p>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
